<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // Hardcode login
        if (
            $request->email === 'admin@dompetku.com' &&
            $request->password === 'admin'
        ) {
            session(['is_logged_in' => true]);
            return redirect('/');
        }

        return back()->with('error', 'Email atau password salah!');
    }
}
