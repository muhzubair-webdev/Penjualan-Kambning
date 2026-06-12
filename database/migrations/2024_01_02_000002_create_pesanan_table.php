<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->datetime('tanggal_pesan');
            $table->decimal('total_harga', 15, 2);
            $table->enum('metode_pembayaran', ['cash', 'transfer']);
            $table->enum('status_pesanan', [
                'menunggu_pembayaran',
                'menunggu_validasi',
                'menunggu_diambil',
                'diproses',
                'selesai',
                'dibatalkan'
            ])->default('menunggu_pembayaran');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};
