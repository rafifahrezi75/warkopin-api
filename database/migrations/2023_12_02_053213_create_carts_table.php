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
        Schema::create('carts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('iduser');
            $table->unsignedBigInteger('idmenu');
            $table->integer('jumlah');
            $table->integer('cartharga');
            $table->integer('hargajual');
            $table->timestamps();

            // Foreign Key Untuk Join ke Table Menu
            $table->foreign('idmenu')->references('id')->on('menus')->onDelete('cascade');

            // Foreign Key Untuk Join ke Table User
            $table->foreign('iduser')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('carts');
    }
};
