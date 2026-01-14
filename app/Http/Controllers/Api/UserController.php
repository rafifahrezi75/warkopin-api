<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Mail\SendEmail;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Cache;
use App\Http\Resources\ApiResource;
use App\Models\Order;
use Tymon\JWTAuth\Facades\JWTAuth;

class UserController extends Controller
{
    /**
     * index
     *
     * @return void
     */
    public function index()
    {
        //get all users
        $users = User::latest()->paginate(5);
        
        $response = $users;
        //return collection of users as a resource
        return new ApiResource(true, 'List Data User', $response);
    }

    /**
     * index
     *
     * @return void
     */
    public function getKasir()
    {
        //get all users
        $kasir = User::where('role', 'kasir')->get();
        //return collection of users as a resource
        return response()->json([
            'result' => $kasir,
        ]);
    }

    /**
     * index
     *
     * @return void
     */
    public function getUser()
    {
        //get all users
        $user = User::where('role', 'user')->get();
        //return collection of users as a resource
        return response()->json([
            'result' => $user,
        ]);
    }



    public function sendRegisterOtp(Request $request)
    {
        $email = $request->input('email');

        $otp = Str::random(6); // Generate a 6-digit OTP

        // Simpan OTP dalam cache dengan batasan waktu (misalnya, 5 menit)
        Cache::put('otp:' . $email, $otp, now()->addMinutes(5));

        // Kirim OTP ke pengguna melalui email
        Mail::to($email)->send(new SendEmail($otp)); // Anda perlu membuat template email OtpMail

        return response()->json(['message' => 'OTP telah dikirim melalui email']);
    }

    public function RegisterVerifyOtp(Request $request)
    {
        $email = $request->input('email');
        $userOtp = $request->input('otp');
    
        // Dapatkan OTP dari cache
        $storedOtp = Cache::get('otp:' . $email);
    
        if ($userOtp === $storedOtp) {
            // Verifikasi OTP berhasil
            $nama = $request->input('name'); // Gantilah 'nama' dengan nama input yang sesuai
            $password = bcrypt($request->input('password')); // Hash password
    
            // Tambahkan pengguna baru ke dalam model User
            User::create([
            'name' => $nama,
            'email' => $email,
            'password' => $password,
            'role' => "user"
            ]);
    
            return response()->json(['message' => 'OTP berhasil diverifikasi dan Data berhasil diinput']);
        } else {
            // OTP tidak cocok
            return response()->json(['message' => 'OTP tidak valid'], 401);
        }
    }

    public function sendOtpForgotPassword(Request $request)
    {
        $email = $request->input('email');

        // Cek apakah email ada dalam model User
        $user = User::where('email', $email)->first();

        if (!$user) {
            return response()->json(['message' => 'Email tidak ditemukan'], 404);
        }

        $otp = Str::random(6); // Generate a 6-digit OTP

        // Simpan OTP dalam cache dengan batasan waktu (misalnya, 5 menit)
        Cache::put('otp:' . $email, $otp, now()->addMinutes(5));

        // Kirim OTP ke pengguna melalui email
        Mail::to($user->email)->send(new SendEmail($otp)); // Anda perlu membuat template email OtpMail

        return response()->json(['message' => 'OTP telah dikirim melalui email']);
    }

    public function otpForgotPassword(Request $request)
    {
        $email = $request->input('email');
        $userOtp = $request->input('otp');

        // Dapatkan OTP dari cache
        $storedOtp = Cache::get('otp:' . $email);

        if ($userOtp === $storedOtp) {
        // OTP cocok, berikan akses ke pengguna
        // Lakukan pembaruan kata sandi pengguna
        $user = User::where('email', $email)->first();

        if ($user) {
            $newPassword = $request->input('new_password');
            $user->password = bcrypt($newPassword); // Menggunakan bcrypt untuk mengenkripsi kata sandi
            $user->save();
        } else {
            return response()->json(['message' => 'Pengguna tidak ditemukan'], 404);
        }

        return response()->json(['message' => 'OTP berhasil diverifikasi dan kata sandi diperbarui']);
        } else {
        // OTP tidak cocok
        return response()->json(['message' => 'OTP tidak valid'], 401);
        }
    }

    /**
     * destroy
     *
     * @param  mixed $user
     * @return void
     */
    public function hapusKasir($id)
    {

        //find kategori by ID
        $user = User::find($id);

        // Check if the kategori is associated with any Menu
        $order = Order::where('iduser', $id)->count();

        if ($order > 0) {
            return response()->json(['message' => 'User tidak dapat dihapus karena masih terkait dengan Order!']);
        }

        //delete kategori
        $user->delete();

        //return response
        return response()->json(['message' => 'User Berhasil Dihapus!']);
    }
}
