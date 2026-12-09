<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    #show login page
    public function show()
    {
        return view('login');
    }

    #check email and password
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
           if (auth()->user()->role === 'admin') {
                return redirect('/admin');
            } else {
                return redirect('/judge');
            }
        }

        return back()->withErrors(['email' => 'Wrong email or password.']);
    }

    #log out
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        return redirect('/login');
    }
}