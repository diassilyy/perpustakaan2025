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
        Schema::create('buku', function (Blueprint $table) {
            $table->id();

            $table->string('judul')->default('judul_default', 125);
            $table->string('kategori')->default('Umum', 125);
            $table->string('penerbit')->default('penerbit_default', 125);
            $table->string('pengarang', 125);
            $table->string('tahun_terbit', 125);
            $table->integer('isbn')->unique();
            $table->integer('i_buku_baik');
            $table->integer('i_buku_rusak');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('buku');
    }
};
