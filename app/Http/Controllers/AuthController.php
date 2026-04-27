<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\LogSistema;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|min:6',
        ], [
            'email.required'    => 'El correo es obligatorio.',
            'email.email'       => 'Ingresa un correo válido.',
            'password.required' => 'La contraseña es obligatoria.',
            'password.min'      => 'La contraseña debe tener al menos 6 caracteres.',
        ]);

        $credenciales = $request->only('email', 'password');

        if (Auth::attempt($credenciales, $request->boolean('remember'))) {
            $usuario = Auth::user();

            if ($usuario->estado === 'inactivo') {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Tu cuenta está desactivada. Contacta al administrador.',
                ]);
            }

            $request->session()->regenerate();

            LogSistema::registrar(
                'login',
                'users',
                $usuario->id,
                'Ingreso al sistema desde ' . $request->ip()
            );

            return redirect()->route('dashboard');
        }

        return back()->withErrors([
            'email' => 'Correo o contraseña incorrectos.',
        ])->withInput($request->only('email'));
    }

    public function logout(Request $request)
    {
        $usuario = Auth::user();

        LogSistema::registrar(
            'logout',
            'users',
            $usuario->id,
            'Salida del sistema'
        );

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}