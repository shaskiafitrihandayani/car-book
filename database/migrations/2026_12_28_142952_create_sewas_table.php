<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('table_sewa', function (Blueprint $table) {
            $table->increments('id_sewa');
            $table->string('username', 100);
            $table->integer('id_mobil');
            $table->string('nama_mobil', 100);
            $table->string('merk', 100);
            $table->string('gambar', 255);
            $table->string('paket_sewa', 100);
            $table->date('tanggal_mulai');
            $table->integer('total_harga');
            $table->string('metode_pembayaran', 50)->nullable()->default('Credit/Debit Card');
            $table->string('nama_pemesan', 100);
            $table->string('no_hp', 50);
            $table->string('status_sewa', 50)->nullable()->default('Dikonfirmasi');
            $table->timestamp('waktu_transaksi')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('table_sewa');
    }
};