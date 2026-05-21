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
        Schema::create('prodis', function (Blueprint $table) {
            $table->id();
            $table->string('kode_prodi', 10)->unique();
            $table->string('nama_prodi', 100);
            $table->enum('jenjang', ['D3', 'S1', 'S2', 'S3'])->default('S1');
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->timestamps();<?php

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
        // Mengubah nama tabel menjadi 'services'
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('kode_layanan', 10)->unique(); // Contoh: SRV-01
            $table->string('nama_layanan', 100);          // Contoh: Grooming Kutu & Jamur
            $table->decimal('tarif_dasar', 10, 2)->default(0); // Pengganti jenjang, menggunakan tipe data decimal untuk uang
            $table->text('deskripsi')->nullable();        // Penjelasan singkat layanan
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prodis');
    }
};
