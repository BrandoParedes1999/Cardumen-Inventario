<x-guest-layout>

{{-- Fuentes + estilos del módulo de login --}}
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/bootstrap.css') }}">

<div class="card">

    {{-- Left panel --}}
    <div class="panel">
        <img src="{{ asset('img/logo.jpeg') }}" alt="Logo" class="logo">
        <h1>Sistema de<br>Inventario</h1>
        <p>Gestión eficiente y segura<br>de tus activos.</p>
        <ul class="features">
            <li>Control de inventario</li>
            <li>Generación de QR</li>
            <li>Accesibilidad total</li>
        </ul>
    </div>

    {{-- Right panel --}}
    <div class="form-side">
        <h2>Bienvenido</h2>
        <p class="subtitle">Ingresa tus credenciales para continuar</p>

        @if (session('status'))
            <div class="alert">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="field">
                <label for="email">Usuario</label>
                <input type="text" id="email" name="email" value="{{ old('email') }}"
                       class="{{ $errors->has('email') ? 'is-invalid' : '' }}" required autofocus>
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="field">
                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password"
                       class="{{ $errors->has('password') ? 'is-invalid' : '' }}" required>
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="row-check">
                <label>
                    <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                    Recordarme
                </label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}">¿Olvidaste tu contraseña?</a>
                @endif
            </div>

            <button type="submit" class="btn">Iniciar Sesión</button>
        </form>
    </div>

</div>

</x-guest-layout>