<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\TransaksiPembelian;
use App\Models\TransaksiPenjualan;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    public function index()
    {
        $pembayaran = Pembayaran::latest('tanggal_pembayaran')->paginate(10);

        return view('pembayaran.index', compact('pembayaran'));
    }

    public function create()
    {
        $penjualanTempo = TransaksiPenjualan::with('pelanggan')
            ->where('jenis_pembayaran', 'tempo')
            ->where('status_pembayaran', 'belum')
            ->get();

        $pembelianTempo = TransaksiPembelian::with('pemasok')
            ->where('jenis_pembayaran', 'tempo')
            ->where('status_pembayaran', 'belum')
            ->get();

        return view('pembayaran.create', compact('penjualanTempo', 'pembelianTempo'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'jenis_transaksi' => ['required', 'in:penjualan,pembelian'],
            'id_transaksi' => ['required', 'integer'],
            'tanggal_pembayaran' => ['required', 'date'],
            'jumlah_bayar' => ['required', 'numeric', 'min:1'],
        ]);

        if ($data['jenis_transaksi'] === 'penjualan') {
            $transaksi = TransaksiPenjualan::findOrFail($data['id_transaksi']);
        } else {
            $transaksi = TransaksiPembelian::findOrFail($data['id_transaksi']);
        }

        $sudahDibayar = Pembayaran::where('id_transaksi', $data['id_transaksi'])
            ->where('jenis_transaksi', $data['jenis_transaksi'])
            ->sum('jumlah_bayar');

        $sisa = $transaksi->total - $sudahDibayar - $data['jumlah_bayar'];
        $sisa = max($sisa, 0);

        Pembayaran::create([
            'id_transaksi' => $data['id_transaksi'],
            'jenis_transaksi' => $data['jenis_transaksi'],
            'tanggal_pembayaran' => $data['tanggal_pembayaran'],
            'jumlah_bayar' => $data['jumlah_bayar'],
            'sisa_pembayaran' => $sisa,
        ]);

        if ($sisa <= 0) {
            $transaksi->update(['status_pembayaran' => 'lunas']);
        }

        return redirect()->route('pembayaran.index')->with('sukses', 'Pembayaran berhasil dicatat.');
    }
}
