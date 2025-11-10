<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect('/dashboard');
        }
        return view('auth.login');
    }

    public function actionLogin(Request $request)
    {
         $request->validate ([
        'email' => 'required|string',
        'password'=>'required|string',

    ]);

        $data =[
        'email' => $request->email,
        'password'=>$request->password,

    ];
        if (Auth::attempt($data)) {
            return redirect('dashboard')->with('success', 'Login Berhasil!');
        } else {
        return back()->with('error', 'Login Gagal! Email atau Password salah');
    }
}

    public function actionLogout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Anda Berhasil Logout');
    }
}
