<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksi', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();
            $table->foreignId('penyewa_id')
                ->constrained('penyewa')
                ->restrictOnDelete();
            $table->string('no_transaksi', 60)->unique();
            $table->date('tanggal_sewa')->index();
            $table->date('tanggal_jatuh_tempo')->index();
            $table->string('status', 30)->default('aktif')->index();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};
