<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      {{ __('Compras Realizadas') }}
    </h2>
  </x-slot>

  <div class="py-12">
    <div class="w-10/12 max-w-7xl mx-auto sm:px-6 lg:px-8">
      <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 text-gray-900">
          @if($compras->isEmpty())
            <p class="text-gray-500">No has realizado ninguna compra.</p>
          @else
            <table class="min-w-full bg-white border border-gray-300">
              <thead>
                <tr>
                  <th class="px-6 py-3 border-b border-gray-300 text-left text-sm leading-4 text-gray-700">Número de Orden</th>
                  <th class="px-6 py-3 border-b border-gray-300 text-left text-sm leading-4 text-gray-700">Fecha de Compra</th>
                  <th class="px-6 py-3 border-b border-gray-300 text-left text-sm leading-4 text-gray-700">Estado</th>
                </tr>
              </thead>
              <tbody>
                @foreach($compras as $compra)
                <tr>
                  <td class="px-6 py-4 border-b border-gray-300">{{ $compra->id }}</td>
                  <td class="px-6 py-4 border-b border-gray-300">{{ $compra->created_at->format('d-m-Y') }}</td>
                  <td class="px-6 py-4 border-b border-gray-300">{{ $compra->status }}</td>
                </tr>
                @endforeach
              </tbody>
            </table>
          @endif
        </div>
      </div>
    </div>
  </div>
</x-app-layout>
