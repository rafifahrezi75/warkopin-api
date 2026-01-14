<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ApiResource;
use App\Models\Cart;
use App\Models\Menu;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * index
     *
     * @return void
     */
    public function index()
    {
        //get all cart
        $cart = Cart::latest()->with('menu.kategori', 'user')->paginate(100);

        //return collection of menus as a resource
        return new ApiResource(true, 'List Cart Menu', $cart);
    }

    // Fungsi lain yang mungkin Anda perlukan, seperti menampilkan keranjang belanja
    public function showCart($id)
    {
        $cart = Cart::where('iduser', $id)->with('menu.kategori', 'user')->latest()->get();

        return response()->json(['result' => $cart]);
    }

    public function sumCartHarga($id)
    {
        // Menggunakan where untuk menyaring hasil berdasarkan kondisi tertentu
        $cartHargaSum = Cart::where('iduser', $id)->sum('cartharga');

        return response()->json(['message' => $cartHargaSum]);
    }


    // Fungsi untuk menghapus item dari keranjang belanja
    public function removeFromCart($id)
    {
        //find cart by ID
        $cart = Cart::find($id);

        $cart->delete();

        return response()->json(['message' => 'Item berhasil dihapus dari keranjang']);
    }

    // Fungsi untuk membersihkan seluruh keranjang belanja
    public function clearCart($id)
    {
        // Mendapatkan semua item keranjang yang memenuhi kondisi
        $cartToDelete = Cart::where('iduser', $id)->get();

        // Menghapus setiap item satu per satu
        foreach ($cartToDelete as $item) {
            Cart::where('id', $item->id)->delete();
        }

        return response()->json(['message' => 'Keranjang belanja berhasil dikosongkan']);
    }

    public function addToCart(Request $request, $id)
    {
        // Mengambil informasi produk dari database
        $menu = Menu::find($id);

        // Memastikan produk ditemukan
        if (!$menu) {
            return response()->json(['message' => 'Produk tidak ditemukan'], 404);
        }

        // Memeriksa apakah produk sudah ada di keranjang
        $checkCart = Cart::where('idmenu', $id)->where('iduser', $request->iduser)->first();

        if ($checkCart) {

            // Memeriksa apakah produk sudah ada di keranjang
            $item = Cart::where('idmenu', $id)->where('iduser', $request->iduser)->first();
            $item->update([
                'jumlah' => $item->jumlah + 1,
                'cartharga' => ($item->jumlah + 1) * $menu->harga,
            ]);
        
            return response()->json(['message' => 'Jumlah produk di keranjang berhasil diperbarui']);
        }

        // Jika produk belum ada, tambahkan ke keranjang
        Cart::create([
            'iduser' => $request->iduser,
            'idmenu' => $menu->id,
            'cartharga' => $menu->harga,
            'hargajual' => $menu->harga,
            'jumlah' => 1,
        ]);

        return response()->json(['message' => 'Produk berhasil ditambahkan ke keranjang']);
    }

    public function tambahJumlah($id)
    {

        $cart = Cart::find($id);

        $menu = Menu::find($cart->idmenu);

        if ($cart->jumlah === $menu->stok) {
            return response()->json(['message' => 'Jumlah produk sudah mencapai batas di menu']);
        } else {
            $cart->update([
                'jumlah' => $cart->jumlah + 1,
                'cartharga' => ($cart->jumlah + 1) * $menu->harga,
            ]);
            return response()->json(['message' => 'Jumlah produk di keranjang berhasil ditambah']);
        }

    }

    public function kurangJumlah($id)
    {

        $cart = Cart::find($id);

        if ($cart->jumlah === 1) {
            return response()->json(['message' => 'Jumlah produk tidak dapat dikurangi lagi']);
        }

        $cart->update([
            'jumlah' => $cart->jumlah - 1,
            'cartharga' => ($cart->jumlah - 1) * $cart->hargajual,
        ]);
    
        return response()->json(['message' => 'Jumlah produk di keranjang berhasil dikurangi']);

    }
}
