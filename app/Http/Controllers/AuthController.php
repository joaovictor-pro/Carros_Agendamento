<?php

namespace App\Http\Controllers;

use App\Models\User;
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
            'login' => 'required',
            'password' => 'required',
        ]);

        $user = User::where('login', $request->login)
                    ->where('password', $request->password)
                    ->first();

        if (!$user) {
            return back()->withErrors(['login' => 'Credenciais inválidas']);
        }

        session(['user_id' => $user->id, 'user_name' => $user->name]);
        return redirect()->route('painel');
    }

    public function logout()
    {
        session()->flush();
        return redirect()->route('login');
    }
}