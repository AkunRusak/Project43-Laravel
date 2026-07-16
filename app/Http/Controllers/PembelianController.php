<?php

namespace App\Http\Controllers;

use App\Models\Pemasok;
use App\Models\Produk;
use App\Models\TransaksiPembelian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PembelianController extends Controller
{
    public function index(Request $request)
    {
        $pembelian = TransaksiPembelian::with(['pemasok', 'user'])
            ->when($request->cari, function ($query, $cari) {
                $query->whereHas('pemasok', function ($q) use ($cari) {
                    $q->where('nama_pemasok', 'like', "%{$cari}%");
                });
            })
            ->latest('tanggal_pembelian')
            ->paginate(10)
            ->withQueryString();

        return view('pembelian.index', compact('pembelian'));
    }

    public function create()
    {
        $pemasok = Pemasok::orderBy('nama_pemasok')->get();
        $produk = Produk::orderBy('nama_produk')->get();

        return view('pembelian.create', compact('pemasok', 'produk'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_pemasok' => ['required', 'exists:pemasok,id_pemasok'],
            'tanggal_pembelian' => ['required', 'date'],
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
                $subtotal = $produk->harga_satuan * $jumlah;
                $total += $subtotal;

                $items[] = [
                    'id_produk' => $idProduk,
                    'jumlah' => $jumlah,
                    'subtotal' => $subtotal,
                ];
            }

            $pembelian = TransaksiPembelian::create([
                'id_user' => Auth::id(),
                'id_pemasok' => $data['id_pemasok'],
                'tanggal_pembelian' => $data['tanggal_pembelian'],
                'total' => $total,
                'jenis_pembayaran' => $data['jenis_pembayaran'],
                'status_pembayaran' => $data['jenis_pembayaran'] === 'tunai' ? 'lunas' : 'belum',
            ]);

            foreach ($items as $item) {
                $pembelian->detail()->create($item);
                Produk::where('id_produk', $item['id_produk'])->increment('stok', $item['jumlah']);
            }
        });

        return redirect()->route('pembelian.index')->with('sukses', 'Transaksi pembelian berhasil disimpan.');
    }

    public function show(TransaksiPembelian $pembelian)
    {
        $pembelian->load(['pemasok', 'user', 'detail.produk']);

        return view('pembelian.show', compact('pembelian'));
    }

    public function destroy(TransaksiPembelian $pembelian)
    {
        DB::transaction(function () use ($pembelian) {
            foreach ($pembelian->detail as $detail) {
                Produk::where('id_produk', $detail->id_produk)->decrement('stok', $detail->jumlah);
            }
            $pembelian->delete();
        });

        return redirect()->route('pembelian.index')->with('sukses', 'Transaksi pembelian berhasil dihapus.');
    }
}
