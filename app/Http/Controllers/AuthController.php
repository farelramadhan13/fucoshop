<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function loginView() {
        return view('auth.login');
    }

    public function login(Request $request) {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if(Auth::attempt($credentials))
            return to_route('admin.index');

        return back()->withErrors([
            'email' => 'Email or password is incorrect.',
            'password' => 'Email or password is incorrect.',
        ])->withInput();
    }

    public function logout() {
        if(request()->isMethod('GET'))
            return abort(404);

        Auth::logout();
        return to_route('login');
    }
}
