<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login()
    {
        if (Auth::check()) {
            return back();
        }
        return view('pages.auth.login');
    }

    public function authenticate(Request $request)
    {
        if (Auth::check()) {
            return back();
        }

        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required' => 'Email harus diisi',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password harus diisi',
        ]);

        if (Auth::attempt($credentials)) {

            $request->session()->regenerate();
            $userStatus = Auth::user()->status;

            if ($userStatus == 'submitted') {
                $this->_logout($request);
                return back()->withErrors(['email' => 'Akun Anda belum disetujui oleh admin.',]);
            } else if ($userStatus == 'rejected') {
                $this->_logout($request);
                return back()->withErrors(['email' => 'Akun Anda ditolak oleh admin.',]);
            }

            return redirect()->intended('dashboard');
        }

        return back()->withErrors([
            'email' => 'Terjadi kesalahan, silakan coba lagi.',
        ])->onlyInput('email');
    }

    public function registerView()
    {
        return view('pages.auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'name.required' => 'Nama harus diisi',
            'email.required' => 'Email harus diisi',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password harus diisi',
        ]);

        $user = new User();
        $user->name = $request->input('name');
        $user->email = $request->input('email');
        $user->password = Hash::make($request->input('password'));
        $user->role_id = 2; // Assuming 2 is the role ID for residents 
        $user->saveOrFail();

        return redirect('/')->with('success', 'Akun Anda berhasil dibuat. Silakan tunggu persetujuan dari admin.');
    }

    public function _logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }

    public function logout(Request $request)
    {

        if (!Auth::check()) {
            return redirect('/');
        }
        $this->_logout($request);
        return redirect('/');
    }
}
