@extends('layouts.app')
@section('title', 'Detail Transaksi Penjualan')

@section('content')
<div class="card" style="max-width: 700px;">
    <div class="card-body">
        <p><strong>Pelanggan:</strong> {{ $penjualan->pelanggan->nama_pelanggan ?? '-' }}</p>
        <p><strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($penjualan->tanggal_penjualan)->format('d-m-Y') }}</p>
        <p><strong>Dicatat oleh:</strong> {{ $penjualan->user->nama_user ?? '-' }}</p>
        <p><strong>Pembayaran:</strong> {{ ucfirst($penjualan->jenis_pembayaran) }} —
            <span class="badge {{ $penjualan->status_pembayaran === 'lunas' ? 'bg-success' : 'bg-secondary' }}">
                {{ ucfirst($penjualan->status_pembayaran) }}
            </span>
        </p>

        <table class="table table-sm">
            <thead>
                <tr><th>Produk</th><th>Jumlah</th><th>Subtotal</th></tr>
            </thead>
            <tbody>
                @foreach ($penjualan->detail as $d)
                    <tr>
                        <td>{{ $d->produk->nama_produk ?? '-' }}</td>
                        <td>{{ $d->jumlah }}</td>
                        <td>Rp {{ number_format($d->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr><th colspan="2">Total</th><th>Rp {{ number_format($penjualan->total, 0, ',', '.') }}</th></tr>
            </tfoot>
        </table>

        <a href="{{ route('penjualan.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </div>
</div>
@endsection
