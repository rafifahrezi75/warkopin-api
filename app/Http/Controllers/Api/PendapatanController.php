<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ApiResource;
use App\Models\Order;
use App\Models\Pendapatan;
use Illuminate\Http\Request;

class PendapatanController extends Controller
{
    /**
     * index
     *
     * @return void
     */
    public function index()
    {
        //get all pendapatan
        $pendapatan = Pendapatan::latest()->get();

        //return collection of menus as a resource
        return response()->json([
            'result' => $pendapatan,
        ]);
    }

    /**
     * index
     *
     * @return void
     */
    public function pendapatanDetail(Request $request)
    {
        //get all pendapatan
        $orders = Order::with('user')->where('tglorder', $request->tglpendapatan)->get();

        $groupedOrders = $orders->groupBy('iduser');

        // Inisialisasi array untuk menyimpan hasil
        $totalHargaPerUser = [];

        // Iterasi setiap grup dan hitung total harga
        foreach ($groupedOrders as $iduser => $userOrders) {
            $totalHarga = $userOrders->sum('totalharga');
            $jumlahOrder = $userOrders->count();

             // Ambil nama pengguna dari relasi User
            $username = $userOrders->first()->user->name;
            $role = $userOrders->first()->user->role;
            
            // Simpan hasil ke dalam array
            $totalHargaPerUser[] = [
                'iduser' => $iduser,
                'username' => $username,
                'role' => $role,
                'jumlah_order' => $jumlahOrder,
                'totalharga' => $totalHarga,
            ];
        }

        //return collection of menus as a resource
        return response()->json(['result' => $totalHargaPerUser]);
    }
}
