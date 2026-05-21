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
        // Mengubah nama tabel menjadi 'pets'
        Schema::create('pets', function (Blueprint $table) {
            $table->id();

            // Relasi ke tabel services (menggantikan prodis)
            $table->foreignId('service_id')
                ->constrained('services')      // Referensi ke tabel baru: services
                ->onDelete('restrict');        // Cegah hapus layanan jika masih ada hewan yang menggunakannya

            $table->string('pet_code', 20)->unique(); // Pengganti NIM
            $table->string('nama', 100);              // Nama Hewan
            $table->string('jenis_hewan', 50);        // Contoh: Kucing, Anjing, Kelinci
            $table->string('umur', 30);               // Pengganti angkatan (misal: "5 Bulan" atau "2 Tahun")

            // Mengubah enum status kampus menjadi status klinik/pet care
            $table->enum('status', ['Sehat', 'Rawat Inap', 'Dalam Perawatan', 'Observasi'])
                ->default('Sehat');

            $table->string('no_hp_pemilik', 20)->nullable(); // Kontak pemilik
            $table->text('alamat_pemilik')->nullable();      // Alamat pemilik
            $table->string('foto')->nullable();             // Foto hewan
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pets');
    }
};
