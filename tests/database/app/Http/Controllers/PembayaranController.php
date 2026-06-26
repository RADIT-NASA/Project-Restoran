<?php
// @phpstan-ignore-file

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\Pesanan;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class PembayaranController extends Controller
{
    // Proses pembayaran dari halaman checkout
    public function proses(Request $request)
    {
        // Pastikan user login
        // @phpstan-ignore-next-line
        $user = auth()->user();
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Silakan login terlebih dahulu'
            ], 401);
        }

        $request->validate([
            'payment_method' => 'required|in:tunai,qris,transfer,kartu',
            'bukti_pembayaran' => 'nullable|image|max:5120', // Max 5MB, opsional
        ]);

        $paymentMethod = $request->input('payment_method');
        
        // Validasi: Transfer dan Kartu WAJIB upload bukti
        if (in_array($paymentMethod, ['transfer', 'kartu']) && !$request->hasFile('bukti_pembayaran')) {
            return response()->json([
                'success' => false,
                'message' => 'Bukti pembayaran wajib diupload untuk metode ' . strtoupper($paymentMethod)
            ], 400);
        }

        try {
            DB::beginTransaction();

            $userId = $user->id;

            // Ambil semua pesanan user dari database
            $pesananList = Pesanan::with('menu')
                ->where('user_id', $userId)
                ->get();

            if ($pesananList->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak ada pesanan'
                ], 400);
            }

            // Siapkan data items untuk JSON
            $items = [];
            $totalHarga = 0;

            foreach ($pesananList as $pesanan) {
                $subtotal = $pesanan->menu->harga * $pesanan->jumlah;
                $totalHarga += $subtotal;

                $items[] = [
                    'menu_id' => $pesanan->menu_id,
                    'nama_menu' => $pesanan->menu->nama,
                    'jumlah' => $pesanan->jumlah,
                    'harga' => $pesanan->menu->harga,
                    'subtotal' => $subtotal,
                ];
            }

            // Handle upload bukti pembayaran (hanya untuk Transfer/Kartu)
            $buktiPath = null;
            if ($request->hasFile('bukti_pembayaran')) {
                $file = $request->file('bukti_pembayaran');
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('images/bukti_pembayaran'), $filename);
                $buktiPath = $filename;
            }

            // Simpan transaksi
            $transaksi = Transaksi::create([
                'user_id' => $userId,
                'items' => json_encode($items),
                'total_harga' => $totalHarga,
                'metode_pembayaran' => $paymentMethod,
                'bukti_pembayaran' => $buktiPath,
                'status' => 'selesai',
            ]);

            // Hapus pesanan setelah transaksi berhasil
            Pesanan::where('user_id', $userId)->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Pembayaran berhasil diproses!',
                'transaksi_id' => $transaksi->id,
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Gagal memproses pembayaran: ' . $e->getMessage()
            ], 500);
        }
    }
}