@extends('layouts.app')
@section('title', 'Data Pemasok')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <form class="d-flex gap-2" method="GET">
        <input type="text" name="cari" value="{{ request('cari') }}" class="form-control form-control-sm" placeholder="Cari nama pemasok...">
        <button class="btn btn-sm btn-outline-secondary">Cari</button>
    </form>
    <a href="{{ route('pemasok.create') }}" class="btn btn-sm btn-dark">+ Tambah Pemasok</a>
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
                @forelse ($pemasok as $item)
                    <tr>
                        <td>{{ $item->nama_pemasok }}</td>
                        <td>{{ $item->alamat }}</td>
                        <td>{{ $item->no_telepon }}</td>
                        <td>
                            <a href="{{ route('pemasok.edit', $item) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                            <form action="{{ route('pemasok.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted">Belum ada data pemasok</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $pemasok->links() }}
    </div>
</div>
@endsection
