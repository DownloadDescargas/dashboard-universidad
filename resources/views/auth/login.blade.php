<x-guest-layout>
    <div x-data="{ showLogin: true }" class="w-full">
        
        <div class="flex bg-gray-200 p-1 rounded-lg mb-6">
            <button @click="showLogin = true" :class="{ 'bg-white shadow text-slate-800': showLogin, 'text-gray-500 hover:text-gray-700': !showLogin }" class="w-1/2 py-2 text-sm font-bold rounded-md transition-all focus:outline-none">
                Iniciar Sesión
            </button>
            <button @click="showLogin = false" :class="{ 'bg-white shadow text-slate-800': !showLogin, 'text-gray-500 hover:text-gray-700': showLogin }" class="w-1/2 py-2 text-sm font-bold rounded-md transition-all focus:outline-none">
                Registrarse
            </button>
        </div>

        <div x-show="showLogin" x-transition.opacity.duration.300ms>
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div>
                    <x-input-label for="login_email" :value="__('Correo Electrónico')" />
                    <x-text-input id="login_email" class="block mt-1 w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm" type="email" name="email" :value="old('email')" required autofocus />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <x-input-label for="login_password" :value="__('Contraseña')" />
                    <x-text-input id="login_password" class="block mt-1 w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm" type="password" name="password" required />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div class="flex items-center justify-end mt-6">
                    <x-primary-button class="w-full justify-center bg-blue-600 hover:bg-blue-700 py-3">
                        {{ __('Ingresar al Panel') }}
                    </x-primary-button>
                </div>
            </form>
        </div>

        <div x-show="!showLogin" x-transition.opacity.duration.300ms style="display: none;">
            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div>
                    <x-input-label for="name" :value="__('Nombre Completo')" />
                    <x-text-input id="name" class="block mt-1 w-full border-gray-300 focus:border-green-500 focus:ring-green-500 rounded-md shadow-sm" type="text" name="name" :value="old('name')" required />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <x-input-label for="email" :value="__('Correo Electrónico')" />
                    <x-text-input id="email" class="block mt-1 w-full border-gray-300 focus:border-green-500 focus:ring-green-500 rounded-md shadow-sm" type="email" name="email" :value="old('email')" required />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div class="grid grid-cols-2 gap-4 mt-4">
                    <div>
                        <x-input-label for="password" :value="__('Contraseña')" />
                        <x-text-input id="password" class="block mt-1 w-full border-gray-300 focus:border-green-500 focus:ring-green-500 rounded-md shadow-sm" type="password" name="password" required />
                    </div>
                    <div>
                        <x-input-label for="password_confirmation" :value="__('Confirmar')" />
                        <x-text-input id="password_confirmation" class="block mt-1 w-full border-gray-300 focus:border-green-500 focus:ring-green-500 rounded-md shadow-sm" type="password" name="password_confirmation" required />
                    </div>
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-2" />

                <div class="mt-4">
                    <x-input-label for="role" :value="__('Tipo de Cuenta')" />
                    <select id="role" name="role" class="block mt-1 w-full border-gray-300 focus:border-green-500 focus:ring-green-500 rounded-md shadow-sm" required>
                        <option value="user">Usuario Normal (Solo lectura)</option>
                        <option value="admin">Administrador (Control total)</option>
                    </select>
                </div>

                <div class="flex items-center justify-end mt-6">
                    <x-primary-button class="w-full justify-center bg-green-600 hover:bg-green-700 py-3">
                        {{ __('Crear Cuenta') }}
                    </x-primary-button>
                </div>
            </form>
        </div>

    </div>
</x-guest-layout>