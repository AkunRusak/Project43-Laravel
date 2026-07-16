@extends('layouts.app')
@section('title', 'Ubah Produk')

@section('content')
<div class="card" style="max-width: 600px;">
    <div class="card-body">
        <form method="POST" action="{{ route('produk.update', $produk) }}">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label">Nama Produk</label>
                <input type="text" name="nama_produk" value="{{ old('nama_produk', $produk->nama_produk) }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Harga Satuan</label>
                <input type="number" step="0.01" name="harga_satuan" value="{{ old('harga_satuan', $produk->harga_satuan) }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Stok</label>
                <input type="number" name="stok" value="{{ old('stok', $produk->stok) }}" class="form-control" required>
            </div>
            <button class="btn btn-dark">Perbarui</button>
            <a href="{{ route('produk.index') }}" class="btn btn-outline-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
