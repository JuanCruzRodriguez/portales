<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function show()
    {
        return view('auth.login');
    }

    public function process(Request $request)
    {
        $credentials = $request->only(['email', 'password']);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return to_route('home')
                ->with('feedback.message', 'Bienvenido de nuevo!');
        }

        return back(fallback: route('auth.login.show'))
            ->withInput()
            ->with('feedback.message', 'Los datos ingresados no coinciden con ningún registro')
            ->with('feedback.type', 'danger');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route('auth.login.show')
            ->with('feedback.message', 'Sesión cerrada con éxito');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function processRegister(Request $request)
    {
        $request->validate([
            'name' => 'required|min:2',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed'
        ]);

        $user = \App\Models\User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'role' => 'user'
        ]);

        Auth::login($user);

        return redirect()->route('home')
            ->with('feedback.message', 'Registro exitoso, bienvenido ' . $user->name);
    }
}
