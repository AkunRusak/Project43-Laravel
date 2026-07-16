@extends('layouts.app')
@section('title', 'Catat Pembayaran')

@section('content')
<div class="card" style="max-width: 600px;">
    <div class="card-body">
        <form method="POST" action="{{ route('pembayaran.store') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">Jenis Transaksi</label>
                <select name="jenis_transaksi" id="jenis_transaksi" class="form-select" required>
                    <option value="">-- Pilih Jenis --</option>
                    <option value="penjualan">Penjualan (Piutang Pelanggan)</option>
                    <option value="pembelian">Pembelian (Hutang ke Pemasok)</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Transaksi</label>
                <select name="id_transaksi" class="form-select" required>
                    <option value="">-- Pilih Jenis Transaksi Dahulu --</option>
                    @foreach ($penjualanTempo as $t)
                        <option value="{{ $t->id_penjualan }}" data-jenis="penjualan">
                            #{{ $t->id_penjualan }} - {{ $t->pelanggan->nama_pelanggan ?? '-' }} (Sisa: Rp {{ number_format($t->total, 0, ',', '.') }})
                        </option>
                    @endforeach
                    @foreach ($pembelianTempo as $t)
                        <option value="{{ $t->id_pembelian }}" data-jenis="pembelian">
                            #{{ $t->id_pembelian }} - {{ $t->pemasok->nama_pemasok ?? '-' }} (Sisa: Rp {{ number_format($t->total, 0, ',', '.') }})
                        </option>
                    @endforeach
                </select>
                <small class="text-muted">Pastikan jenis transaksi sesuai dengan pilihan di atas.</small>
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal Pembayaran</label>
                <input type="date" name="tanggal_pembayaran" value="{{ date('Y-m-d') }}" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Jumlah Bayar</label>
                <input type="number" step="0.01" name="jumlah_bayar" class="form-control" required>
            </div>

            <button class="btn btn-dark">Simpan</button>
            <a href="{{ route('pembayaran.index') }}" class="btn btn-outline-secondary">Batal</a>
        </form>
    </div>
</div>

<script>
document.querySelector('select[name="id_transaksi"]').addEventListener('change', function () {
    const jenis = this.selectedOptions[0]?.dataset.jenis || '';
    document.getElementById('jenis_transaksi').value = jenis;
});
</script>
@endsection
