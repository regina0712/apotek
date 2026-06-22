<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            $user = Auth::user();
            return $this->redirectBasedOnRole($user)->with('success', 'Selamat datang kembali, ' . $user->name . '!');
        }

        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'alamat' => 'required|string|max:255',
            'kota' => 'required|string|max:100',
            'telpon' => 'required|string|max:20',
        ]);

        DB::beginTransaction();
        try {
            // Create user
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'pelanggan',
            ]);

            // Auto-generate KdPelanggan: PEL-0001, etc.
            $count = Pelanggan::count() + 1;
            $kdPelanggan = sprintf('PEL-%04d', $count);
            // Ensure uniqueness
            while (Pelanggan::where('KdPelanggan', $kdPelanggan)->exists()) {
                $count++;
                $kdPelanggan = sprintf('PEL-%04d', $count);
            }

            // Create pelanggan profile
            Pelanggan::create([
                'KdPelanggan' => $kdPelanggan,
                'NmPelanggan' => $request->name,
                'Alamat' => $request->alamat,
                'Kota' => $request->kota,
                'Telpon' => $request->telpon,
                'user_id' => $user->id,
            ]);

            DB::commit();

            Auth::login($user);

            return redirect()->route('pelanggan.dashboard')->with('success', 'Registrasi berhasil! Selamat datang.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan saat registrasi. Silakan coba lagi.')->withInput();
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'Anda telah berhasil logout.');
    }

    protected function redirectBasedOnRole($user)
    {
        if ($user->role === 'admin') {
            return redirect()->intended(route('admin.dashboard'));
        } elseif ($user->role === 'apoteker') {
            return redirect()->intended(route('apoteker.dashboard'));
        } else {
            return redirect()->intended(route('pelanggan.dashboard'));
        }
    }
}
