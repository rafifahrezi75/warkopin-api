<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ApiResource;
use App\Models\Cart;
use App\Models\Order;
use App\Models\Pendapatan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class KasirController extends Controller
{
    /**
     * show
     *
     * @param  mixed $order
     * @return void
     */
    public function showOrder($id)
    {
        //find order by ID
        $order = Order::where('id', $id)->with('user')->get();

        //return single order as a resource
        return new ApiResource(true, 'Detail Data Order!', $order);
    }

    /**
     * update
     *
     * @param  mixed $request
     * @param  mixed $order
     * @return void
     */
    public function updateHarga(Request $request, $id)
    {

        //find order by ID
        $order = Order::find($id);

        // Jika status pesanan sudah "tuntas", kembalikan error
        if ($order->status === 'tuntas') {
            return response()->json(['message' => 'Pesanan sudah dalam status tuntas.'], 422);
        }

        $tanggalHariIni = Carbon::now()->toDateString();

        $pendapatanhariini = Pendapatan::where('tglpendapatan', $tanggalHariIni)->first();

        if ($pendapatanhariini) {
            // Jika data sudah ada, update totalpendapatan
            $pendapatanhariini->update([
                'totalpendapatan' => $pendapatanhariini->totalpendapatan + $order->totalharga,
            ]);
        } else {
            // Jika data belum ada, buat data baru
            Pendapatan::create([
                'tglpendapatan' => $tanggalHariIni,
                'totalpendapatan' => $order->totalharga,
            ]);
        }

        //define validation rules
        $validator = Validator::make($request->all(), [
            'bayar'     => 'required',
        ]);

        //check if validation fails
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $order->update([
            'status'   => 'tuntas',
            'bayar'   => $request->bayar,
            'kembali'   => $request->bayar - $order->totalharga,
        ]);

        //return response
        return new ApiResource(true, 'Data Order Berhasil Diubah!', $order);
    }

    public function getTransaksi()
    {
        $transaksi = DB::table('transaksi_view')->get();

        return response()->json([
            'success' => true,
            'data' => $transaksi,
        ], 200);
    }

    public function getTransaksiTgl(Request $request)
    {
        $request->validate([
            'tglFrom'     => 'required|date',
            'tglTo'     => 'required|date|after_or_equal:tglFrom',
        ]);

        $tglFrom = $request->input('tglFrom');
        $tglTo = $request->input('tglTo');

        $transaksiTgl = DB::table('transaksi_view')->whereBetween('tglorder', [$tglFrom, $tglTo])->get();

        if ($transaksiTgl->isEmpty()) {
            return response()->json([
                'success' => true,
                'message' => 'Tidak ada transaksi dalam rentang tanggal yang diminta.',
                'data' => [],
            ], 200);
        }

        return response()->json([
            'success' => true,
            'message' => 'Data Transaksi Sesuai Tanggal',
            'data' => $transaksiTgl,
        ], 200);
    }

    public function getTransaksiUser(Request $request)
    {
        $request->validate([
            'iduser'     => 'required|numeric'
        ]);

        $iduser = $request->input('iduser');

        $transaksiUser = DB::table('transaksi_view')->where('iduser', $iduser)->get();

        if ($transaksiUser->isEmpty()) {
            return response()->json([
                'success' => true,
                'message' => 'Tidak ada transaksi User yang diminta.',
                'data' => [],
            ], 200);
        }

        return response()->json([
            'success' => true,
            'message' => 'Data Transaksi Sesuai User',
            'data' => $transaksiUser,
        ], 200);
    }

    public function getTransaksiUserIdOrder(Request $request)
    {
        $request->validate([
            'iduser'     => 'required|numeric',
            'idorder'     => 'required|numeric'
        ]);

        $iduser = $request->input('iduser');
        $idorder = $request->input('idorder');

        $transaksiUserIdOrder = DB::table('transaksi_view')->where('iduser', $iduser)->where('idorder', $idorder)->get();

        if ($transaksiUserIdOrder->isEmpty()) {
            return response()->json([
                'success' => true,
                'message' => 'Tidak ada transaksi User yang diminta.',
                'data' => [],
            ], 200);
        }

        return response()->json([
            'success' => true,
            'message' => 'Data Transaksi Sesuai User dan Id Order',
            'data' => $transaksiUserIdOrder,
        ], 200);
    }

}