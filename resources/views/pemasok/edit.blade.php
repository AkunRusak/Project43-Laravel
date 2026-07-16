@extends('layouts.app')
@section('title', 'Ubah Pemasok')

@section('content')
<div class="card" style="max-width: 600px;">
    <div class="card-body">
        <form method="POST" action="{{ route('pemasok.update', $pemasok) }}">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label">Nama Pemasok</label>
                <input type="text" name="nama_pemasok" value="{{ old('nama_pemasok', $pemasok->nama_pemasok) }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" class="form-control" rows="2">{{ old('alamat', $pemasok->alamat) }}</textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">No. Telepon</label>
                <input type="text" name="no_telepon" value="{{ old('no_telepon', $pemasok->no_telepon) }}" class="form-control">
            </div>
            <button class="btn btn-dark">Perbarui</button>
            <a href="{{ route('pemasok.index') }}" class="btn btn-outline-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
