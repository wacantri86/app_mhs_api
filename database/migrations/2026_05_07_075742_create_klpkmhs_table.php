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
        Schema::create('klpkmhs', function (Blueprint $table) {
            $table->id();
            $table->string('nama_klp');
            $table->enum('kategori', ['2', '3', '4']); // jumlah anggota per kelompok
            $table->json('anggota'); // simpan array NIM mahasiswa
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('klpkmhs');
    }
};
