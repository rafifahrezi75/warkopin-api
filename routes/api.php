<?php

use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\KasirController;
use App\Http\Controllers\Api\RegisterController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\KategoriController;
use App\Http\Controllers\Api\LoginController;
use App\Http\Controllers\Api\LogoutController;
use App\Http\Controllers\Api\MenuController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\OrderDetailController;
use App\Http\Controllers\Api\PendapatanController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::post('/login', LoginController::class)->name('login');
Route::post('/logout', LogoutController::class)->name('logout');

Route::post('/registerotp',[UserController::class,'sendregisterotp']);
Route::post('/registerverifyotp',[UserController::class,'registerverifyotp']);
Route::post('/sendotpforgotpassword',[UserController::class,'sendotpforgotpassword']);
Route::post('/otpforgotpassword',[UserController::class,'otpforgotpassword']);


Route::group(['middleware' => 'jwt.auth'], function () {

    Route::post('/register', RegisterController::class)->name('register');
    Route::delete('/hapuskasir/{id}', [UserController::class, 'hapusKasir']); 

    Route::get('/indexuser',[UserController::class,'index']);
    Route::get('/getkasir',[UserController::class,'getKasir']);
    Route::get('/getuser',[UserController::class,'getUser']);

    Route::get('/pesanantuntas',[OrderController::class,'pesananTuntas']);
    Route::get('/pesananbelum',[OrderController::class,'pesananBelum']);

    Route::get('/getbykategori/{id}',[MenuController::class,'getByKategori']);
    Route::post('/tambahstok/{id}', [MenuController::class, 'updateStok']);

    // Route yang memerlukan autentikasi JWT
    Route::apiResource('/kategoris', KategoriController::class);
    Route::apiResource('/menus', MenuController::class);

    Route::post('/updatemenunofoto/{id}', [MenuController::class, 'updateNoFotoMenu']);
    Route::post('/updatemenu/{id}', [MenuController::class, 'updateMenu']);

    Route::apiResource('/carts', CartController::class);
    Route::apiResource('/orders', OrderController::class);
    Route::apiResource('/orderdetails', OrderDetailController::class);

    // Rute untuk menambahkan produk ke keranjang
    Route::post('/cart/add/{id}', [CartController::class, 'addToCart']);

    // Rute untuk tambah dan kurang jumlah
    Route::post('/cart/tambahjumlah/{id}', [CartController::class, 'tambahJumlah']);
    Route::post('/cart/kurangjumlah/{id}', [CartController::class, 'kurangJumlah']);

    // Rute untuk menghapus item dari keranjang user
    Route::delete('/cart/remove/{id}', [CartController::class, 'removeFromCart']); 

    // Rute untuk membersihkan seluruh keranjang belanja user
    Route::delete('/cart/clear/{id}', [CartController::class, 'clearCart']);

    // Rute untuk menampilkan isi keranjang user
    Route::get('/cart/show/{id}', [CartController::class, 'showCart']);
    Route::get('/cart/sumharga/{id}', [CartController::class, 'sumCartHarga']);

    // Rute untuk menambahkan order menu
    Route::post('/ordermenu/{id}', [OrderController::class, 'orderMenu']);

    // Rute untuk menampilkan history order sesuai akun user
    Route::get('/historyordertuntas/{id}', [OrderController::class, 'historyOrderTuntas']);
    Route::get('/historyorderbelum/{id}', [OrderController::class, 'historyOrderBelum']);

    // Rute untuk menampilkan order detail sesuai idorder
    Route::get('/orderdetail/show/{id}', [OrderDetailController::class, 'showOrderDetail']);

    Route::get('/kasir/{id}', [KasirController::class, 'showOrder']);

    Route::post('/kasir/{id}', [KasirController::class, 'updateHarga']);

    Route::get('/pendapatan',[PendapatanController::class,'index']);

    Route::post('/pendapatandetail',[PendapatanController::class,'pendapatanDetail']);

    Route::get('/transaksi',[KasirController::class,'getTransaksi']);

    Route::post('/transaksitgl',[KasirController::class,'getTransaksiTgl']);

    Route::post('/transaksiuser',[KasirController::class,'getTransaksiUser']);

    Route::post('/transaksiuseridorder',[KasirController::class,'getTransaksiUserIdOrder']);
});

Route::middleware('auth:api')->get('/user', function (Request $request) {

    return $request->user();
});
