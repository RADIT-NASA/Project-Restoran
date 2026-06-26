<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LaporanController extends Controller
{
    /**
     * Display laporan penjualan
     */
    public function index(Request $request)
    {
        // Default filter: Hari Ini
        $filter = $request->get('filter', 'hari_ini');
        $startDate = null;
        $endDate = null;

        // Setup filter berdasarkan pilihan
        switch ($filter) {
            case 'hari_ini':
                $startDate = Carbon::today();
                $endDate = Carbon::today()->endOfDay();
                break;
            
            case 'kemarin':
                $startDate = Carbon::yesterday();
                $endDate = Carbon::yesterday()->endOfDay();
                break;
            
            case '7_hari':
                $startDate = Carbon::today()->subDays(6);
                $endDate = Carbon::today()->endOfDay();
                break;
            
            case 'bulan_ini':
                $startDate = Carbon::now()->startOfMonth();
                $endDate = Carbon::now()->endOfMonth();
                break;
            
            case 'custom':
                $startDate = $request->get('start_date') ? Carbon::parse($request->get('start_date')) : Carbon::today();
                $endDate = $request->get('end_date') ? Carbon::parse($request->get('end_date'))->endOfDay() : Carbon::today()->endOfDay();
                break;
            
            default:
                $startDate = Carbon::today();
                $endDate = Carbon::today()->endOfDay();
        }

        // Query transaksi berdasarkan tanggal
        $transaksi = Transaksi::whereBetween('created_at', [$startDate, $endDate])
            ->orderBy('created_at', 'desc')
            ->get();

        // Hitung statistik
        $totalPenjualan = $transaksi->sum('total_harga');
        $jumlahTransaksi = $transaksi->count();
        
        // Hitung menu terlaris
        $menuTerlaris = $this->getMenuTerlaris($transaksi);

        return view('admin.laporan', compact(
            'transaksi',
            'totalPenjualan',
            'jumlahTransaksi',
            'menuTerlaris',
            'filter',
            'startDate',
            'endDate'
        ));
    }

    /**
     * Hitung menu terlaris dari transaksi
     */
    private function getMenuTerlaris($transaksi)
    {
        $menuCount = [];

        foreach ($transaksi as $t) {
            foreach ($t->items as $item) {
                $namaMenu = $item['nama_menu'];
                if (!isset($menuCount[$namaMenu])) {
                    $menuCount[$namaMenu] = 0;
                }
                $menuCount[$namaMenu] += $item['jumlah'];
            }
        }

        if (empty($menuCount)) {
            return ['nama' => '-', 'jumlah' => 0];
        }

        arsort($menuCount);
        $topMenu = array_key_first($menuCount);

        return [
            'nama' => $topMenu,
            'jumlah' => $menuCount[$topMenu]
        ];
    }
}