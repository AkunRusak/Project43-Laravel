<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksi_pembelian', function (Blueprint $table) {
            $table->id('id_pembelian');
            $table->foreignId('id_user')->constrained('users', 'id_user');
            $table->foreignId('id_pemasok')->constrained('pemasok', 'id_pemasok');
            $table->date('tanggal_pembelian');
            $table->decimal('total', 15, 2)->default(0);
            $table->enum('jenis_pembayaran', ['tunai', 'tempo']);
            $table->enum('status_pembayaran', ['lunas', 'belum'])->default('belum');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi_pembelian');
    }
};
