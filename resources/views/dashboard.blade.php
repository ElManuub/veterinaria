<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Información de la cuenta') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="w-10/12 max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @php
                    $usuario = auth()->user();
                    @endphp
                    <ul class="space-y-4">
                        <li class="flex items-center">
                            <span class="font-bold text-gray-700 w-1/3">Nombre:</span>
                            <span class="text-gray-600">{{ $usuario->name.' '.$usuario->last_name}}</span>
                        </li>
                        <li class="flex items-center">
                            <span class="font-bold text-gray-700 w-1/3">Correo Electrónico:</span>
                            <span class="text-gray-600">{{ $usuario->email}}</span>
                        </li>
                        <li class="flex items-center">
                            <span class="font-bold text-gray-700 w-1/3">Número de Teléfono:</span>
                            <span class="text-gray-600">{{ $usuario->phone_number}}</span>
                        </li>
                        <li class="flex items-center">
                            <span class="font-bold text-gray-700 w-1/3">Dirección:</span>
                            <span class="text-gray-600">{{ $usuario->address}}</span>
                        </li>
                    </ul>
                </div>
                <a href="{{route('profile.edit')}}" class="m-5 my-5">
                <x-primary-button class="m-5">{{ __('Editar Información') }}</x-primary-button>
                </a>
                
            </div>
        </div>
    </div>
</x-app-layout>
