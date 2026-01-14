<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('order_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('idorder');
            $table->unsignedBigInteger('idmenu');
            $table->integer('jumlah');
            $table->integer('hargapenjualan');
            $table->timestamps();

            // Foreign Key Untuk Join ke Table Menu
            $table->foreign('idmenu')->references('id')->on('menus')->onDelete('cascade');

            // Foreign Key Untuk Join ke Table Order
            $table->foreign('idorder')->references('id')->on('orders')->onDelete('cascade');
        });

        // Trigger kurang_stok
        DB::unprepared('
            CREATE TRIGGER kurang_stok BEFORE INSERT ON order_details
            FOR EACH ROW UPDATE menus SET stok = stok - NEW.jumlah
            WHERE id = NEW.idmenu
        ');

        // Trigger kurang_total
        DB::unprepared('
            CREATE TRIGGER kurang_total AFTER DELETE ON order_details
            FOR EACH ROW UPDATE orders SET totalharga = totalharga - (OLD.hargapenjualan * OLD.jumlah)
            WHERE id = OLD.idorder
        ');

        // Trigger tambah_stok
        DB::unprepared('
            CREATE TRIGGER tambah_stok BEFORE DELETE ON order_details
            FOR EACH ROW UPDATE menus SET stok = stok + OLD.jumlah
            WHERE id = OLD.idmenu
        ');

        // Trigger tambah_total
        DB::unprepared('
            CREATE TRIGGER tambah_total AFTER INSERT ON order_details
            FOR EACH ROW UPDATE orders SET totalharga = totalharga + (NEW.hargapenjualan * NEW.jumlah)
            WHERE id = NEW.idorder
        ');

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_details');
    }
};
