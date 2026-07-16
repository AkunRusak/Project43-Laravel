@extends('layouts.app')
@section('title', 'Data Pelanggan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <form class="d-flex gap-2" method="GET">
        <input type="text" name="cari" value="{{ request('cari') }}" class="form-control form-control-sm" placeholder="Cari nama pelanggan...">
        <button class="btn btn-sm btn-outline-secondary">Cari</button>
    </form>
    <a href="{{ route('pelanggan.create') }}" class="btn btn-sm btn-dark">+ Tambah Pelanggan</a>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-sm align-middle">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Alamat</th>
                    <th>No. Telepon</th>
                    <th style="width:140px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pelanggan as $item)
                    <tr>
                        <td>{{ $item->nama_pelanggan }}</td>
                        <td>{{ $item->alamat }}</td>
                        <td>{{ $item->no_telepon }}</td>
                        <td>
                            <a href="{{ route('pelanggan.edit', $item) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                            <form action="{{ route('pelanggan.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted">Belum ada data pelanggan</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $pelanggan->links() }}
    </div>
</div>
@endsection
