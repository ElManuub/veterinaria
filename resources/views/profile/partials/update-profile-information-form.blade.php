<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900 ">
            {{ __('Informacíon de tu Perfil') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600 ">
            {{ __("Actualiza la información de tu perfil y tu correo.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="POST" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
    @csrf
    @method('patch')

    <!-- Actualizar Nombre -->
    <div>
        <x-input-label for="name" :value="__('Nombre')" />
        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
        <x-input-error class="mt-2" :messages="$errors->get('name')" />
    </div>

    <!-- Actualizar Apellido -->
    <div>
        <x-input-label for="last_name" :value="__('Apellido')" />
        <x-text-input id="last_name" name="last_name" type="text" class="mt-1 block w-full" :value="old('last_name', $user->last_name)"/>
        <x-input-error class="mt-2" :messages="$errors->get('last_name')" />
    </div>

    <!-- Actualizar Teléfono -->
    <div>
        <x-input-label for="phone_number" :value="__('Teléfono')" />
        <x-text-input id="phone_number" name="phone_number" type="number" class="mt-1 block w-full" :value="old('phone_number', $user->phone_number)"/>
        <x-input-error class="mt-2" :messages="$errors->get('phone_number')" />
    </div>

    <!-- Actualizar Dirección -->
    <div>
        <x-input-label for="address" :value="__('Dirección')" />
        <x-text-input id="address" name="address" type="text" class="mt-1 block w-full" :value="old('address', $user->address)"/>
        <x-input-error class="mt-2" :messages="$errors->get('address')" />
    </div>

    <!-- Actualizar Correo -->
    <div>
        <x-input-label for="email" :value="__('Correo Electrónico')" />
        <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required />
        <x-input-error class="mt-2" :messages="$errors->get('email')" />

        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && !$user->hasVerifiedEmail())
            <div>
                <p class="text-sm mt-2 text-gray-800">
                    {{ __('Tu dirección de correo electrónico no está verificada.') }}

                    <button form="send-verification" class="underline text-sm text-gray-600 hover:text-gray-900">
                        {{ __('Haz clic aquí para reenviar la verificación.') }}
                    </button>
                </p>

                @if (session('status') === 'verification-link-sent')
                    <p class="mt-2 font-medium text-sm text-green-600">
                        {{ __('Se ha enviado una nueva verificación a tu correo.') }}
                    </p>
                @endif
            </div>
        @endif
    </div>

    <div class="flex items-center gap-4">
        <x-primary-button>{{ __('Guardar') }}</x-primary-button>

        @if (session('status') === 'profile-updated')
            <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)" class="text-sm text-gray-600">
                {{ __('Perfil actualizado.') }}
            </p>
        @endif
    </div>
</form>

</section>
