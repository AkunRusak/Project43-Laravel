@extends('layouts.app')
@section('title', 'Detail Transaksi Pembelian')

@section('content')
<div class="card" style="max-width: 700px;">
    <div class="card-body">
        <p><strong>Pemasok:</strong> {{ $pembelian->pemasok->nama_pemasok ?? '-' }}</p>
        <p><strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($pembelian->tanggal_pembelian)->format('d-m-Y') }}</p>
        <p><strong>Dicatat oleh:</strong> {{ $pembelian->user->nama_user ?? '-' }}</p>
        <p><strong>Pembayaran:</strong> {{ ucfirst($pembelian->jenis_pembayaran) }} —
            <span class="badge {{ $pembelian->status_pembayaran === 'lunas' ? 'bg-success' : 'bg-secondary' }}">
                {{ ucfirst($pembelian->status_pembayaran) }}
            </span>
        </p>

        <table class="table table-sm">
            <thead>
                <tr><th>Produk</th><th>Jumlah</th><th>Subtotal</th></tr>
            </thead>
            <tbody>
                @foreach ($pembelian->detail as $d)
                    <tr>
                        <td>{{ $d->produk->nama_produk ?? '-' }}</td>
                        <td>{{ $d->jumlah }}</td>
                        <td>Rp {{ number_format($d->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr><th colspan="2">Total</th><th>Rp {{ number_format($pembelian->total, 0, ',', '.') }}</th></tr>
            </tfoot>
        </table>

        <a href="{{ route('pembelian.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </div>
</div>
@endsection
