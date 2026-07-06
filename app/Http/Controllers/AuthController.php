<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Menampilkan halaman Login
    public function login()
    {
        return view('login');
    }

    // Menampilkan halaman Register
    public function register()
    {
        return view('register');
    }

    // Proses Register
    public function prosesRegister(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:255|unique:users,username',
            'email'    => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        User::create([
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);

        return redirect('/login')->with('success', 'Registration successful! Please login.');
    }

    // Proses Login
    public function prosesLogin(Request $request)
    {
        $user = User::where('username', $request->username)->first();

        if ($user && Hash::check($request->password, $user->password)) {

            session([
                'logged_in' => true,
                'username' => $user->username
            ]);

            return redirect('/dashboard');
        }

        return back()->with('error', 'Wrong username or password.');
    }

    // Logout
    public function logout()
    {
        session()->flush();

        return redirect('/login');
    }
}