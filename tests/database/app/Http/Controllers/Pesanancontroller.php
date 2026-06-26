<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Menu;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PesananController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Ambil pesanan hanya milik user yang login
        $pesanan = Pesanan::with('menu')
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        $total = $pesanan->sum('total_harga');

        // Kalau request dari AJAX (JavaScript), return JSON
        if ($request->wantsJson()) {
            return response()->json([
                'pesanan' => $pesanan,
                'total' => $total
            ]);
        }

        // Kalau request biasa (buka halaman), return view
        return view('pesanan', compact('pesanan', 'total'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'menu_id' => 'required|exists:menu,id_menu',
            'jumlah' => 'required|integer|min:1'
        ]);

        // Ambil data menu
        $menu = Menu::find($request->menu_id);
        $total_harga = $menu->harga * $request->jumlah;

        // Cek apakah user sudah punya pesanan menu ini
        $existingPesanan = Pesanan::where('user_id', Auth::id())
            ->where('menu_id', $request->menu_id)
            ->first();

        if ($existingPesanan) {
            // Update jumlah dan total harga
            $existingPesanan->jumlah += $request->jumlah;
            $existingPesanan->total_harga = $existingPesanan->jumlah * $menu->harga;
            $existingPesanan->save();

            return response()->json([
                'success' => true,
                'message' => "Berhasil menambah {$menu->nama} ke pesanan",
                'pesanan' => $existingPesanan
            ]);
        } else {
            // Buat pesanan baru
            $pesanan = Pesanan::create([
                'user_id' => Auth::id(),
                'menu_id' => $request->menu_id,
                'jumlah' => $request->jumlah,
                'total_harga' => $total_harga,
                'status' => 'pending'
            ]);

            return response()->json([
                'success' => true,
                'message' => "Berhasil menambah {$menu->nama} ke pesanan",
                'pesanan' => $pesanan
            ]);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pesanan $pesanan)
    {
        // Pastikan pesanan milik user yang login
        if ($pesanan->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $request->validate([
            'action' => 'required|in:increment,decrement'
        ]);

        if ($request->action === 'increment') {
            $pesanan->jumlah += 1;
        } else {
            $pesanan->jumlah -= 1;

            // Hapus item jika jumlah menjadi 0 atau kurang
            if ($pesanan->jumlah <= 0) {
                $pesanan->delete();
                return response()->json([
                    'success' => true,
                    'message' => 'Item berhasil dihapus dari pesanan',
                    'deleted' => true
                ]);
            }
        }

        // Hitung ulang total harga
        $pesanan->total_harga = $pesanan->jumlah * $pesanan->menu->harga;
        $pesanan->save();

        return response()->json([
            'success' => true,
            'message' => 'Jumlah pesanan berhasil diupdate',
            'pesanan' => $pesanan
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pesanan $pesanan)
    {
        // Pastikan pesanan milik user yang login
        if ($pesanan->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $namaMenu = $pesanan->menu->nama;
        $pesanan->delete();

        return response()->json([
            'success' => true,
            'message' => "{$namaMenu} berhasil dihapus dari pesanan"
        ]);
    }

    /**
     * Clear all orders untuk user yang login.
     */
    public function clear()
    {
        $count = Pesanan::where('user_id', Auth::id())->count();
        Pesanan::where('user_id', Auth::id())->delete();

        return response()->json([
            'success' => true,
            'message' => "Berhasil menghapus {$count} item pesanan"
        ]);
    }

    /**
     * Get total amount for current user's orders.
     */
    public function getTotal()
    {
        $total = Pesanan::where('user_id', Auth::id())->sum('total_harga');

        return response()->json([
            'total' => $total,
            'formatted_total' => 'Rp ' + number_format($total, 0, ',', '.')
        ]);
    }

    /**
     * Process payment - SIMPAN KE TRANSAKSI
     */
    public function prosesPembayaran(Request $request)
    {
        // Validasi bukti pembayaran untuk metode digital
        $validationRules = [
            'payment_method' => 'required|in:tunai,qris,transfer,kartu'
        ];

        // FIXED: Wajib upload foto HANYA untuk Transfer dan Kartu (BUKAN QRIS!)
        if (in_array($request->payment_method, ['transfer', 'kartu'])) {
            $validationRules['bukti_pembayaran'] = 'required|image|mimes:jpeg,jpg,png,webp|max:5120';
        }

        $request->validate($validationRules);

        DB::beginTransaction();

        try {
            // Ambil semua pesanan pending user
            $pesananList = Pesanan::with('menu')
                ->where('user_id', Auth::id())
                ->where('status', 'pending')
                ->get();

            // Validasi ada pesanan
            if ($pesananList->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak ada pesanan untuk diproses'
                ], 400);
            }

            // Siapkan data items untuk disimpan ke transaksi
            $items = [];
            $totalHarga = 0;

            foreach ($pesananList as $pesanan) {
                $items[] = [
                    'menu_id' => $pesanan->menu_id,
                    'nama_menu' => $pesanan->menu->nama,
                    'jumlah' => $pesanan->jumlah,
                    'harga' => $pesanan->menu->harga,
                    'subtotal' => $pesanan->total_harga
                ];
                $totalHarga += $pesanan->total_harga;
            }

            // Handle upload bukti pembayaran (hanya untuk Transfer/Kartu)
            $buktiPembayaran = null;
            if ($request->hasFile('bukti_pembayaran')) {
                $file = $request->file('bukti_pembayaran');
                
                // Buat nama file unik dengan timestamp
                $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
                
                // Pastikan folder ada
                $uploadPath = public_path('images/bukti_pembayaran');
                if (!file_exists($uploadPath)) {
                    mkdir($uploadPath, 0755, true);
                }
                
                // Pindahkan file
                $file->move($uploadPath, $filename);
                
                // Simpan nama file
                $buktiPembayaran = $filename;
            }

            // Simpan ke tabel transaksi
            Transaksi::create([
                'items' => $items,
                'total_harga' => $totalHarga,
                'metode_pembayaran' => $request->payment_method,
                'bukti_pembayaran' => $buktiPembayaran, // NULL untuk QRIS & Tunai
                'status' => 'selesai'
            ]);

            // Hapus pesanan dari keranjang
            Pesanan::where('user_id', Auth::id())
                ->where('status', 'pending')
                ->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Pembayaran berhasil diproses',
                'total_dibayar' => $totalHarga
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