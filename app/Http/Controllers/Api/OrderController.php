<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ApiResource;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Pendapatan;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class OrderController extends Controller
{
    /**
     * index
     *
     * @return void
     */
    public function index()
    {
        //get all order
        $order = Order::with('user')
                ->where('status', 'tuntas')
                ->latest()
                ->get();


        //return collection of menus as a resource
        return response()->json([
            'result' => $order,
        ]);
    }

    /**
     * index
     *
     * @return void
     */
    public function pesananTuntas()
    {
        //get all order
        $order = Order::with('user')
                ->where('status', 'tuntas')
                ->latest()
                ->get();


        //return collection of menus as a resource
        return response()->json([
            'result' => $order,
        ]);
    }

    /**
     * index
     *
     * @return void
     */
    public function pesananBelum()
    {
        //get all order
        $order = Order::with('user')
                ->where('status', 'proses')
                ->latest()
                ->get();


        //return collection of menus as a resource
        return response()->json([
            'result' => $order,
        ]);
    }

    public function orderMenu($id) {

        $cartUser = Cart::where('iduser', $id)->get();

        $randomNumbers = rand(10000, 99999);

        $order = Order::create([
            'iduser'   => $id,
            'tglorder' => Carbon::now(),
            'kodeorder' => $randomNumbers,
            'status' => 'proses',
            'totalharga' => 0,
        ]);
        
        foreach ($cartUser as $item) {
            $orderItem = new OrderDetail();
            $orderItem->idorder = $order->id;
            $orderItem->idmenu = $item->idmenu;
            $orderItem->jumlah = $item->jumlah;
            $orderItem->hargapenjualan = $item->hargajual;
            $orderItem->save();
        }

        // Menghapus setiap item satu per satu
        foreach ($cartUser as $item) {
            Cart::where('id', $item->id)->delete();
        }

        return response()->json([
            'message' => 'Pesanan berhasil ditempatkan'
        ]);
    }

    public function historyOrderTuntas($id)
    {
        $order = Order::where('iduser', $id)->where('status', 'tuntas')->with('user')->get();

        return response()->json(['result' => $order]);
    }

    public function historyOrderBelum($id)
    {
        $order = Order::where('iduser', $id)->where('status', 'proses')->with('user')->get();

        return response()->json(['result' => $order]);
    }

}
