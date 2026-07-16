@extends('layouts.app')
@section('title', 'Tambah Pemasok')

@section('content')
<div class="card" style="max-width: 600px;">
    <div class="card-body">
        <form method="POST" action="{{ route('pemasok.store') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">Nama Pemasok</label>
                <input type="text" name="nama_pemasok" value="{{ old('nama_pemasok') }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" class="form-control" rows="2">{{ old('alamat') }}</textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">No. Telepon</label>
                <input type="text" name="no_telepon" value="{{ old('no_telepon') }}" class="form-control">
            </div>
            <button class="btn btn-dark">Simpan</button>
            <a href="{{ route('pemasok.index') }}" class="btn btn-outline-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
