<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('artikel', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('gambar')->nullable(); // Consolidated from separate migration
            $table->string('slug')->unique();
            $table->text('isi');
            // Foreign key to pengguna
            $table->unsignedBigInteger('id_penulis');
            $table->foreign('id_penulis')->references('id')->on('pengguna')->onDelete('cascade');
            
            $table->enum('status', ['draft', 'review', 'publish'])->default('draft');
            $table->timestamp('tgl_publikasi')->nullable();
            
            $table->timestamp('dibuat_pada')->useCurrent();
            $table->timestamp('diubah_pada')->useCurrent()->useCurrentOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('artikel');
    }
};
