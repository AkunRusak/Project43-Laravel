@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="row g-3">
    <div class="col-md-3">
        <div class="card"><div class="card-body">
            <div class="text-muted small">Total Produk</div>
            <div class="fs-3 fw-bold">{{ $totalProduk }}</div>
        </div></div>
    </div>
    <div class="col-md-3">
        <div class="card"><div class="card-body">
            <div class="text-muted small">Total Pelanggan</div>
            <div class="fs-3 fw-bold">{{ $totalPelanggan }}</div>
        </div></div>
    </div>
    <div class="col-md-3">
        <div class="card"><div class="card-body">
            <div class="text-muted small">Total Pemasok</div>
            <div class="fs-3 fw-bold">{{ $totalPemasok }}</div>
        </div></div>
    </div>
    <div class="col-md-3">
        <div class="card"><div class="card-body">
            <div class="text-muted small">Transaksi Penjualan</div>
            <div class="fs-3 fw-bold">{{ $totalPenjualan }}</div>
        </div></div>
    </div>
</div>

<div class="row g-3 mt-1">
    <div class="col-md-6">
        <div class="card"><div class="card-body">
            <div class="text-muted small">Piutang (Penjualan Belum Lunas)</div>
            <div class="fs-4 fw-bold text-danger">Rp {{ number_format($piutang, 0, ',', '.') }}</div>
        </div></div>
    </div>
    <div class="col-md-6">
        <div class="card"><div class="card-body">
            <div class="text-muted small">Hutang (Pembelian Belum Lunas)</div>
            <div class="fs-4 fw-bold text-warning">Rp {{ number_format($hutang, 0, ',', '.') }}</div>
        </div></div>
    </div>
</div>

<div class="card mt-3">
    <div class="card-body">
        <h6 class="mb-3">Transaksi Penjualan Terbaru</h6>
        <table class="table table-sm align-middle">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Pelanggan</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($penjualanTerbaru as $item)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal_penjualan)->format('d-m-Y') }}</td>
                        <td>{{ $item->pelanggan->nama_pelanggan ?? '-' }}</td>
                        <td>Rp {{ number_format($item->total, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge {{ $item->status_pembayaran === 'lunas' ? 'bg-success' : 'bg-secondary' }}">
                                {{ ucfirst($item->status_pembayaran) }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted">Belum ada transaksi</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
