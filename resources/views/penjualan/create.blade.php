@extends('layouts.app')
@section('title', 'Transaksi Penjualan Baru')

@section('content')
<div class="card" style="max-width: 800px;">
    <div class="card-body">
        <form method="POST" action="{{ route('penjualan.store') }}">
            @csrf
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label">Pelanggan</label>
                    <select name="id_pelanggan" class="form-select" required>
                        <option value="">-- Pilih Pelanggan --</option>
                        @foreach ($pelanggan as $p)
                            <option value="{{ $p->id_pelanggan }}">{{ $p->nama_pelanggan }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tanggal</label>
                    <input type="date" name="tanggal_penjualan" value="{{ date('Y-m-d') }}" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Pembayaran</label>
                    <select name="jenis_pembayaran" class="form-select" required>
                        <option value="tunai">Tunai</option>
                        <option value="tempo">Tempo</option>
                    </select>
                </div>
            </div>

            <hr>
            <h6>Daftar Produk</h6>
            <div id="item-wrapper">
                <div class="row g-2 mb-2 item-row">
                    <div class="col-md-7">
                        <select name="id_produk[]" class="form-select" required>
                            <option value="">-- Pilih Produk --</option>
                            @foreach ($produk as $p)
                                <option value="{{ $p->id_produk }}">{{ $p->nama_produk }} (Rp {{ number_format($p->harga_satuan, 0, ',', '.') }} / stok {{ $p->stok }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <input type="number" name="jumlah[]" min="1" class="form-control" placeholder="Jumlah" required>
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-outline-danger w-100 hapus-baris">Hapus</button>
                    </div>
                </div>
            </div>
            <button type="button" id="tambah-baris" class="btn btn-sm btn-outline-secondary mb-3">+ Tambah Produk</button>

            <div>
                <button class="btn btn-dark">Simpan Transaksi</button>
                <a href="{{ route('penjualan.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('tambah-baris').addEventListener('click', function () {
    const wrapper = document.getElementById('item-wrapper');
    const clone = wrapper.querySelector('.item-row').cloneNode(true);
    clone.querySelectorAll('select, input').forEach(el => el.value = '');
    wrapper.appendChild(clone);
});

document.getElementById('item-wrapper').addEventListener('click', function (e) {
    if (e.target.classList.contains('hapus-baris')) {
        const rows = document.querySelectorAll('.item-row');
        if (rows.length > 1) {
            e.target.closest('.item-row').remove();
        }
    }
});
</script>
@endsection
