@extends('layouts.app')
@section('title', 'Ubah Pelanggan')

@section('content')
<div class="card" style="max-width: 600px;">
    <div class="card-body">
        <form method="POST" action="{{ route('pelanggan.update', $pelanggan) }}">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label">Nama Pelanggan</label>
                <input type="text" name="nama_pelanggan" value="{{ old('nama_pelanggan', $pelanggan->nama_pelanggan) }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" class="form-control" rows="2">{{ old('alamat', $pelanggan->alamat) }}</textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">No. Telepon</label>
                <input type="text" name="no_telepon" value="{{ old('no_telepon', $pelanggan->no_telepon) }}" class="form-control">
            </div>
            <button class="btn btn-dark">Perbarui</button>
            <a href="{{ route('pelanggan.index') }}" class="btn btn-outline-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
