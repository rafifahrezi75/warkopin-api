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
        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            $table->string('image');
            $table->string('nama');
            $table->unsignedBigInteger('idkategori');
            $table->integer('harga');
            $table->integer('stok');
            $table->text('deskripsi');
            $table->timestamps();

            // Foreign Key Untuk Join ke Table Kategori
            $table->foreign('idkategori')->references('id')->on('kategoris');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menus');
    }
};
