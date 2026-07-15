<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    /**
     * Menampilkan halaman register.
     */
    public function index()
    {
        return view('auth.register');
    }

    /**
     * Menyimpan data pelanggan baru.
     */
    public function store(RegisterRequest $request)
    {
        User::create([
            'name'               => $request->name,
            'email'              => $request->email,
            'password'           => Hash::make($request->password),
            'no_telp'            => $request->no_telp,
            'alamat'             => $request->alamat,
            'no_pelanggan_pdam'  => $request->no_pelanggan_pdam,
            'role'               => 'pelanggan',
        ]);

        return redirect()
            ->route('login')
            ->with('success', 'Registrasi berhasil. Silakan login.');
    }
}