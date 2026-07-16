<?php

namespace App\Http\Controllers;

use App\Models\DetailPenjualan;
use App\Models\Pelanggan;
use App\Models\Pemasok;
use App\Models\Produk;
use App\Models\TransaksiPembelian;
use App\Models\TransaksiPenjualan;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProduk = Produk::count();
        $totalPelanggan = Pelanggan::count();
        $totalPemasok = Pemasok::count();
        $totalPenjualan = TransaksiPenjualan::count();
        $totalPembelian = TransaksiPembelian::count();
        $piutang = TransaksiPenjualan::where('status_pembayaran', 'belum')->sum('total');
        $hutang = TransaksiPembelian::where('status_pembayaran', 'belum')->sum('total');

        $penjualanTerbaru = TransaksiPenjualan::with('pelanggan')
            ->latest('tanggal_penjualan')
            ->take(5)
            ->get();

        return view('dashboard.index', compact(
            'totalProduk',
            'totalPelanggan',
            'totalPemasok',
            'totalPenjualan',
            'totalPembelian',
            'piutang',
            'hutang',
            'penjualanTerbaru'
        ));
    }
}
