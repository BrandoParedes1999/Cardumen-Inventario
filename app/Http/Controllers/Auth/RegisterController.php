<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Empleado;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:150',
            'email' => 'required|string|email|max:150|unique:empleados',
            'password' => 'required|string|min:8|confirmed',
            'area' => 'nullable|string|max:100',
            'puesto' => 'nullable|string|max:100',
        ]);

        // Asignar empresa_id = 1 (la primera empresa). Esto debe ajustarse a tu lógica.
        // Podrías tener una empresa por defecto o pedirla en el registro.
        $empleado = Empleado::create([
            'empresa_id' => 1, // Ajusta según necesites
            'nombre' => $data['nombre'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'area' => $data['area'] ?? null,
            'puesto' => $data['puesto'] ?? null,
            'rol' => 'empleado', // Por defecto
            'estado' => 'activo',
        ]);

        Auth::login($empleado);

        return redirect()->intended('/dashboard');
    }
}