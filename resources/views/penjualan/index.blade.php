@extends('layouts.app')
@section('title', 'Transaksi Penjualan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <form class="d-flex gap-2" method="GET">
        <input type="text" name="cari" value="{{ request('cari') }}" class="form-control form-control-sm" placeholder="Cari nama pelanggan...">
        <button class="btn btn-sm btn-outline-secondary">Cari</button>
    </form>
    <a href="{{ route('penjualan.create') }}" class="btn btn-sm btn-dark">+ Transaksi Baru</a>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-sm align-middle">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Pelanggan</th>
                    <th>Total</th>
                    <th>Pembayaran</th>
                    <th>Status</th>
                    <th style="width:160px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($penjualan as $item)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal_penjualan)->format('d-m-Y') }}</td>
                        <td>{{ $item->pelanggan->nama_pelanggan ?? '-' }}</td>
                        <td>Rp {{ number_format($item->total, 0, ',', '.') }}</td>
                        <td>{{ ucfirst($item->jenis_pembayaran) }}</td>
                        <td>
                            <span class="badge {{ $item->status_pembayaran === 'lunas' ? 'bg-success' : 'bg-secondary' }}">
                                {{ ucfirst($item->status_pembayaran) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('penjualan.show', $item) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                            <form action="{{ route('penjualan.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus transaksi ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted">Belum ada transaksi penjualan</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $penjualan->links() }}
    </div>
</div>
@endsection
