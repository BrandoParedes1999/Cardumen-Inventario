<x-guest-layout>
    <div class="bg-white rounded-2xl shadow-xl p-8 sm:p-10 w-full max-w-md">
        <h2 class="text-2xl font-semibold text-gray-800 text-center mb-6">Registro de Empleado</h2>

        <form method="POST" action="{{ route('register') }}" class="space-y-5">
            @csrf

            <!-- Nombre -->
            <div>
                <x-input-label for="nombre" :value="__('Nombre completo')" class="text-sm font-medium text-gray-700" />
                <x-text-input id="nombre" type="text" name="nombre" :value="old('nombre')" required autofocus
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-black focus:border-black"
                    placeholder="Juan Pérez" />
                <x-input-error :messages="$errors->get('nombre')" class="mt-1 text-sm text-red-600" />
            </div>

            <!-- Email -->
            <div>
                <x-input-label for="email" :value="__('Correo electrónico')" class="text-sm font-medium text-gray-700" />
                <x-text-input id="email" type="email" name="email" :value="old('email')" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-black focus:border-black"
                    placeholder="correo@ejemplo.com" />
                <x-input-error :messages="$errors->get('email')" class="mt-1 text-sm text-red-600" />
            </div>

            <!-- Área -->
            <div>
                <x-input-label for="area" :value="__('Área (opcional)')" class="text-sm font-medium text-gray-700" />
                <x-text-input id="area" type="text" name="area" :value="old('area')"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-black focus:border-black"
                    placeholder="Ej: Sistemas" />
                <x-input-error :messages="$errors->get('area')" class="mt-1 text-sm text-red-600" />
            </div>

            <!-- Puesto -->
            <div>
                <x-input-label for="puesto" :value="__('Puesto (opcional)')" class="text-sm font-medium text-gray-700" />
                <x-text-input id="puesto" type="text" name="puesto" :value="old('puesto')"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-black focus:border-black"
                    placeholder="Ej: Desarrollador" />
                <x-input-error :messages="$errors->get('puesto')" class="mt-1 text-sm text-red-600" />
            </div>

            <!-- Password -->
            <div>
                <x-input-label for="password" :value="__('Contraseña')" class="text-sm font-medium text-gray-700" />
                <x-text-input id="password" type="password" name="password" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-black focus:border-black"
                    placeholder="Mínimo 8 caracteres" />
                <x-input-error :messages="$errors->get('password')" class="mt-1 text-sm text-red-600" />
            </div>

            <!-- Confirm Password -->
            <div>
                <x-input-label for="password_confirmation" :value="__('Confirmar contraseña')" class="text-sm font-medium text-gray-700" />
                <x-text-input id="password_confirmation" type="password" name="password_confirmation" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-black focus:border-black"
                    placeholder="Repite la contraseña" />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1 text-sm text-red-600" />
            </div>

            <!-- Botón Registrarse -->
            <div>
                <button type="submit"
                    class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-black hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-black transition duration-200 uppercase tracking-wider">
                    Registrarse
                </button>
            </div>

            <!-- Link a login -->
            <p class="text-center text-sm text-gray-600">
                ¿Ya tienes cuenta?
                <a href="{{ route('login') }}" class="font-medium text-black hover:text-gray-800 transition">
                    Inicia sesión
                </a>
            </p>
        </form>
    </div>
</x-guest-layout>