<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('barang', function (Blueprint $table) {

            $table->id();

            $table->string('kode_barang')->unique();

            $table->string('nama_barang');

            $table->foreignId('kategori_id')
                  ->constrained('kategori')
                  ->cascadeOnUpdate()
                  ->restrictOnDelete();

            $table->foreignId('lokasi_id')
                  ->constrained('lokasi')
                  ->cascadeOnUpdate()
                  ->restrictOnDelete();

            $table->integer('stok')->default(0);

            $table->enum('kondisi', [
                'Baik',
                'Rusak',
                'Maintenance'
            ])->default('Baik');

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barang');
    }
};