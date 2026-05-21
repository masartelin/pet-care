<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Mengubah nama tabel menjadi 'appointments'
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();

            // Relasi ke tabel pets (menggantikan mahasiswas)
            $table->foreignId('pet_id')
                ->constrained('pets')
                ->onDelete('cascade'); // Jika data hewan dihapus, riwayat janji temu otomatis terhapus

            $table->string('nomor_antrean', 20);           // Contoh: ANT-001
            $table->date('tanggal_janji');                 // Tanggal kunjungan/reservasi
            $table->text('keluhan')->nullable();           // Alasan datang / gejala penyakit
            $table->decimal('biaya', 10, 2)->default(0);   // Total biaya penanganan keuangan
            $table->string('status_pembayaran', 20)->default('Belum Lunas'); // Contoh: Lunas / Belum Lunas
            $table->text('catatan_medis')->nullable();     // Hasil diagnosa dokter hewan & resep obat
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
