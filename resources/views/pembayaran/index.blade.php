@extends('layouts.app')
@section('title', 'Riwayat Pembayaran')

@section('content')
<div class="d-flex justify-content-end mb-3">
    <a href="{{ route('pembayaran.create') }}" class="btn btn-sm btn-dark">+ Catat Pembayaran</a>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-sm align-middle">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Jenis Transaksi</th>
                    <th>ID Transaksi</th>
                    <th>Jumlah Bayar</th>
                    <th>Sisa</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pembayaran as $item)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal_pembayaran)->format('d-m-Y') }}</td>
                        <td>{{ ucfirst($item->jenis_transaksi) }}</td>
                        <td>#{{ $item->id_transaksi }}</td>
                        <td>Rp {{ number_format($item->jumlah_bayar, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($item->sisa_pembayaran, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted">Belum ada pembayaran</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $pembayaran->links() }}
    </div>
</div>
@endsection
