<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('reservasis', function (Blueprint $table) {
        $table->id();
        // Menghubungkan ke user yang login (opsional, jika ingin melacak siapa yang pesan)
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        // Menyimpan informasi reservasi
        $table->string('nama_customer');
        $table->string('no_telepon');
        $table->date('tanggal_check_in');
        $table->date('tanggal_check_out');
        $table->unsignedBigInteger('kamar_id'); // Atau gunakan foreignId jika ada tabel kamars
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservasis');
    }
};
