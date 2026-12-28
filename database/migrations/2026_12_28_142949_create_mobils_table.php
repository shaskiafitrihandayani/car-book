<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('table_mobil', function (Blueprint $table) {
            $table->increments('id_mobil');
            $table->string('nama_mobil', 100);
            $table->string('merk', 50);
            $table->integer('harga_sewa');
            $table->string('gambar', 255);
            $table->string('status', 20)->default('Tersedia');
            $table->string('transmisi', 50)->nullable()->default('Automatic');
            $table->string('kapasitas', 50)->nullable()->default('2 Kursi');
            $table->string('bahan_bakar', 50)->nullable()->default('Pertamax Turbo');
            $table->string('jarak_tempuh', 50)->nullable()->default('12.000 KM');
            $table->string('kapasitas_mesin', 50)->nullable()->default('3.800 cc Twin-Turbo');
            $table->string('tenaga_maksimal', 50)->nullable()->default('580 HP');
            $table->string('tahun_produksi', 10)->nullable()->default('2023');
            $table->string('warna', 50)->nullable()->default('Hitam Metalik');
            $table->text('deskripsi')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('table_mobil');
    }
};