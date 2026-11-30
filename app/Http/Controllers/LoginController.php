<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        $pageTitle = 'Login';

        return view('auth.login', ['pageTitle' => $pageTitle]);
    }

    public function authenticate(Request $request)
    {
        $messages = [
            'required' => ':Attribute harus diisi.',
        ];

        $credentials = $request->validate([
            'email' => 'required|string',
            'password' => 'required',
        ], $messages);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended(route('home'));
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

public function logout(Request $request)
{
    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login');
}

}
