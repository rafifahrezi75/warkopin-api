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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('iduser');
            $table->date('tglorder');
            $table->integer('kodeorder');
            $table->string('status');
            $table->integer('totalharga');
            $table->integer('bayar')->nullable();
            $table->integer('kembali')->nullable();
            $table->timestamps();

            // Foreign Key Untuk Join ke Table User
            $table->foreign('iduser')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
