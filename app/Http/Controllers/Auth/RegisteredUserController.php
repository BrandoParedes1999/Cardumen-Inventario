<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Empleado;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use App\Providers\RouteServiceProvider;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
public function store(Request $request)
{
    $request->validate([
        'nombre' => ['required', 'string', 'max:150'],
        'email' => ['required', 'string', 'email', 'max:150', 'unique:'.Empleado::class],
        'password' => ['required', 'confirmed', 'min:8'],
        'area' => ['nullable', 'string', 'max:100'], 
        'puesto' => ['nullable', 'string', 'max:100'],
    ]);

    $empleado = Empleado::create([
        'empresa_id' => 1, // Temporal, luego ajústalo según tu lógica
        'nombre' => $request->nombre,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'area' => $request->area,
        'puesto' => $request->puesto,
        'rol' => 'empleado', // Por defecto
        'estado' => 'activo',
    ]);

    event(new Registered($empleado));

    Auth::login($empleado);

    return redirect(RouteServiceProvider::HOME);
    }
}
