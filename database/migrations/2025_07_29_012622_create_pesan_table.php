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
        Schema::create('pesan', function (Blueprint $table) {
            $table->id();
            $table->string('penerima', 50);
            $table->string('pengirim', 50);
            $table->string('judul_pesan', 50);
            $table->text('isi_pesan');
            $table->enum('status', ['terkirim', 'dibaca', 'draft'])->default('terkirim', 50);
            $table->date('tanggal_kirim', 50);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pesan');
    }
};
