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
        // Buat tabel 'galleries'
        Schema::create('galleries', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->text('keterangan')->nullable();
            $table->string('lokasi')->nullable();
            $table->foreignId('post_id')->nullable()->constrained()->onDelete('set null');
            $table->timestamps();
        });

        // Buat tabel 'fotos'
        Schema::create('fotos', function (Blueprint $table) {
            $table->id();
            $table->string('file'); // Untuk menyimpan path file gambar
            $table->string('judul')->nullable();
            $table->text('keterangan')->nullable();
            
            // Foreign key yang menghubungkan ke tabel 'galleries'
            $table->foreignId('gallery_id')->constrained()->onDelete('cascade');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Hapus tabel 'fotos' terlebih dahulu karena ada foreign key
        Schema::dropIfExists('fotos');
        Schema::dropIfExists('galleries');
    }
};