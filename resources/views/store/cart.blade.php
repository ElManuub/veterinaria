@extends('layouts.home')

@section('title', 'Carrito')

@section('content')
<br><br><br><br><br>
<main class="py-12">
  <div class="container mx-auto px-4">
    <div class="bg-white shadow-lg rounded-lg p-6">
      @if ($message = Session::get('success'))
      <div class="p-4 mb-6 bg-sky-400 text-white rounded">
        <p>{{ $message }}</p>
      </div>
      @elseif ($message = Session::get('error'))
      <div class="p-4 mb-6 bg-red-400 text-white rounded">
        <p>{{ $message }}</p>
      </div>
      @endif
      <h3 class="text-3xl font-bold mb-6">Listado de Productos</h3>
      <div class="overflow-x-auto">
        <table class="w-full text-sm lg:text-base">
          <!-- header -->
          <thead>
            <tr class="bg-gray-200 border-b">
              <th class="py-2 px-4 text-left">Imagen</th>
              <th class="py-2 px-4 text-left">Nombre</th>
              <th class="py-2 px-4 text-left">
                <span class="lg:hidden" title="Quantity">Qtd</span>
                <span class="hidden lg:inline">Cantidad</span>
              </th>
              <th class="py-2 px-4 text-right">Precio</th>
              <th class="py-2 px-4 text-right">Eliminar</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($cartItems as $item)
            <tr class="border-b">
              <!-- image -->
              <td class="py-4 px-4">
                <a href="#">
                  <img src="{{ $item->attributes->image }}" class="w-20 h-20 object-cover rounded" alt="producto">
                </a>
              </td>
              <!-- product name -->
              <td class="py-4 px-4">
                <a href="#">
                  <p class="text-gray-700">{{ $item->name }}</p>
                </a>
              </td>
              <td class="py-4 px-4">
                <div class="flex items-center justify-center">
                  <form action="{{ route('cart.update') }}" method="POST">
                    @csrf
                    <input type="hidden" name="id" value="{{ $item->id }}">
                    <input type="number" name="quantity" value="{{ $item->quantity }}" class="w-16 text-center border rounded" min="1" />
                    <button type="submit" class="ml-2 px-3 py-1 bg-blue-500 text-white rounded">Actualizar</button>
                  </form>
                </div>
              </td>
              <td class="py-4 px-4 text-right">
                <span class="font-medium">${{ $item->price }}</span>
              </td>
              <td class="py-4 px-4 text-right">
                <form action="{{ route('cart.remove') }}" method="POST">
                  @csrf
                  <input type="hidden" name="id" value="{{ $item->id }}">
                  <button class="px-3 py-1 bg-red-600 text-white rounded">Eliminar</button>
                </form>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
        <div class="mt-6 flex justify-end items-center gap-5">
          @php
           $total = Cart::getTotal(); 
           $iva = bcdiv((Cart::getTotal() * .16), '1', 2);
          @endphp
          <!-- Vaciar el carrito -->
          <form action="{{ route('cart.clear') }}" method="POST">
            @csrf
            <button class="px-6 py-2 bg-red-500 text-white rounded hover:bg-red-600">Vaciar el Carrito</button>
          </form>
          <!--Paypal-->
          <form action="{{ route('paypal.pay') }}" method="POST">
            @csrf
            <button class="px-6 py-2 bg-blue-500 text-white rounded hover:bg-blue-800">Pagar con Paypal</button>
            <input value="{{ $total + $iva }}" type="hidden" name="amount"> 
          </form>
          <!--Total-->
          <div class="text-lg">
            <ul>
              <li><span>Sub Total: $</span> {{$total}}</li>
              <li><span>IVA: $</span> {{$iva}}</li>
              <li><span>Total: $</span> {{ $total + $iva }}</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>
@endsection