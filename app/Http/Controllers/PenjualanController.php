<?php

namespace App\Http\Controllers;

use App\Models\DetailPenjualan;
use App\Models\Pelanggan;
use App\Models\Produk;
use App\Models\TransaksiPenjualan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facadesa\DB;

class PenjualanController extends Controller
{
    public function index(Request $request)
    {
        $penjualan = TransaksiPenjualan::with(['pelanggan', 'user'])
            ->when($request->cari, function ($query, $cari) {
                $query->whereHas('pelanggan', function ($q) use ($cari) {
                    $q->where('nama_pelanggan', 'like', "%{$cari}%");
                });
            })
            ->latest('tanggal_penjualan')
            ->paginate(10)
            ->withQueryString();

        return view('penjualan.index', compact('penjualan'));
    }

    public function create()
    {
        $pelanggan = Pelanggan::orderBy('nama_pelanggan')->get();
        $produk = Produk::orderBy('nama_produk')->get();

        return view('penjualan.create', compact('pelanggan', 'produk'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_pelanggan' => ['required', 'exists:pelanggan,id_pelanggan'],
            'tanggal_penjualan' => ['required', 'date'],
            'jenis_pembayaran' => ['required', 'in:tunai,tempo'],
            'id_produk' => ['required', 'array', 'min:1'],
            'id_produk.*' => ['required', 'exists:produk,id_produk'],
            'jumlah' => ['required', 'array', 'min:1'],
            'jumlah.*' => ['required', 'integer', 'min:1'],
        ]);

        DB::transaction(function () use ($data) {
            $total = 0;
            $items = [];

            foreach ($data['id_produk'] as $index => $idProduk) {
                $produk = Produk::findOrFail($idProduk);
                $jumlah = (int) $data['jumlah'][$index];

                if ($produk->stok < $jumlah) {
                    abort(422, "Stok produk {$produk->nama_produk} tidak mencukupi.");
                }

                $subtotal = $produk->harga_satuan * $jumlah;
                $total += $subtotal;

                $items[] = [
                    'id_produk' => $idProduk,
                    'jumlah' => $jumlah,
                    'subtotal' => $subtotal,
                ];
            }

            $penjualan = TransaksiPenjualan::create([
                'id_user' => Auth::id(),
                'id_pelanggan' => $data['id_pelanggan'],
                'tanggal_penjualan' => $data['tanggal_penjualan'],
                'total' => $total,
                'jenis_pembayaran' => $data['jenis_pembayaran'],
                'status_pembayaran' => $data['jenis_pembayaran'] === 'tunai' ? 'lunas' : 'belum',
            ]);

            foreach ($items as $item) {
                $penjualan->detail()->create($item);
                Produk::where('id_produk', $item['id_produk'])->decrement('stok', $item['jumlah']);
            }
        });

        return redirect()->route('penjualan.index')->with('sukses', 'Transaksi penjualan berhasil disimpan.');
    }

    public function show(TransaksiPenjualan $penjualan)
    {
        $penjualan->load(['pelanggan', 'user', 'detail.produk']);

        return view('penjualan.show', compact('penjualan'));
    }

    public function destroy(TransaksiPenjualan $penjualan)
    {
        DB::transaction(function () use ($penjualan) {
            foreach ($penjualan->detail as $detail) {
                Produk::where('id_produk', $detail->id_produk)->increment('stok', $detail->jumlah);
            }
            $penjualan->delete();
        });

        return redirect()->route('penjualan.index')->with('sukses', 'Transaksi penjualan berhasil dihapus.');
    }
}
