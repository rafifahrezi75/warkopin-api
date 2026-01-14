<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ApiResource;
use App\Models\Order;
use App\Models\OrderDetail;
use Illuminate\Http\Request;

class OrderDetailController extends Controller
{
    /**
     * index
     *
     * @return void
     */
    public function index()
    {
        //get all order detail
        $orderDetail = OrderDetail::latest()->with('menu.kategori')->get();

        //return collection of menus as a resource
        return new ApiResource(true, 'List Data Order Detail', $orderDetail);
    }

    public function showOrderDetail($id)
    {

        $orderDetail = OrderDetail::where('idorder', $id)->with('menu.kategori')->get();

        return response()->json([
            'result' => $orderDetail,
        ]);
    }
}
