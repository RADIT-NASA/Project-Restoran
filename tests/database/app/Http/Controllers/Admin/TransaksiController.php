<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    /**
     * Tampilkan semua history transaksi
     */
    public function index()
    {
        // Ambil semua transaksi, urutkan dari yang terbaru
        $transaksi = Transaksi::orderBy('created_at', 'desc')->get();
        
        return view('admin.history', compact('transaksi'));
    }

    /**
     * Hapus history transaksi tertentu
     */
    public function destroy($id)
    {
        try {
            $transaksi = Transaksi::findOrFail($id);
            $transaksi->delete();

            return response()->json([
                'success' => true,
                'message' => 'History berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus history: ' . $e->getMessage()
            ], 500);
        }
    }
}