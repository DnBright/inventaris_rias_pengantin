<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_transaksi', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('transaksi_id')
                ->constrained('transaksi')
                ->cascadeOnDelete();
            $table->foreignId('barang_id')
                ->constrained('barang')
                ->restrictOnDelete();
            $table->unsignedBigInteger('harga_sewa')->default(0);
            $table->timestamps();

            $table->unique(['transaksi_id', 'barang_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_transaksi');
    }
};
