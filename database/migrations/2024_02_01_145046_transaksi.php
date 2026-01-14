<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement('
            CREATE VIEW transaksi_view AS
            SELECT
                orders.id AS idorder,
                orders.tglorder,
                orders.kodeorder,
                orders.status,
                orders.totalharga,
                orders.bayar,
                orders.kembali,
                order_details.jumlah,
                menus.id AS idmenu,
                menus.nama,
                menus.deskripsi,
                menus.harga,
                menus.stok,
                kategoris.id AS idkategori,
                kategoris.kategori AS kategori,
                users.id AS iduser,
                users.name AS user,
                users.email
            FROM
                orders
            JOIN order_details ON orders.id = order_details.idorder
            JOIN menus ON order_details.idmenu = menus.id
            JOIN kategoris ON menus.idkategori = kategoris.id
            JOIN users ON orders.iduser = users.id
        ');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement('DROP VIEW IF EXISTS transaksi_view');
    }
};
