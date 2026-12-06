<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('barang', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('kategori_id')
                ->constrained('kategori_barang')
                ->restrictOnDelete();
            $table->string('kode_barang', 50)->unique();
            $table->string('nama_barang', 150);
            $table->string('qr_code', 100)->unique();
            $table->string('kondisi', 30)->default('baik');
            $table->string('status', 30)->default('tersedia')->index();
            $table->unsignedBigInteger('harga_sewa')->default(0);
            $table->string('foto')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barang');
    }
};
