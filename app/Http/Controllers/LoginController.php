<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Exception;

class LoginController extends Controller
{
    // Show the login form
    public function showLoginForm()
    {
        return view('login'); 
    }

    // Handle login request
    public function login(Request $request)
    {
        try {
            // Validasi input
            $credentials = $request->validate([
                'email' => 'required|email',
                'password' => 'required',
            ]);

            // Cek user ada nggak
            $user = User::where('email', $request->email)->first();
            if (!$user) {
                return back()->withErrors(['email' => 'Email belum terdaftar.'])->withInput();
            }

            // Cek password cocok nggak
            if (!Auth::attempt($credentials)) {
                return back()->withErrors(['password' => 'Password salah.'])->withInput();
            }

            // Kalau sukses
            return redirect()->intended('dashboard');

        } catch (Exception $e) {
            return back()->withErrors(['error' => 'Terjadi kesalahan sistem: ' . $e->getMessage()])->withInput();
        }
    }

    // Show the registration form
    public function showRegistrationForm()
    {
        return view('register');
    }

    // Handle registration request
    public function register(Request $request)
    { 
        try {
            // Validasi input
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users',
                'password' => 'required|string|min:8|confirmed',
            ]);

            if ($validator->fails()) {
                return back()->withErrors($validator)->withInput();
            }

            // Buat user baru
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);

            // Auto login
            Auth::login($user);

            return redirect()->intended('dashboard');
        } catch (Exception $e) {
            return back()->withErrors(['error' => 'Gagal registrasi: ' . $e->getMessage()])->withInput();
        }
    }

    // Handle logout request
    public function logout(Request $request)
    {
        Auth::logout();
        return redirect('/');
    }
}
