@extends('layouts.home')

@section('content')
<br><br><br><br>
<div class="mt-24 mx-auto p-6 bg-white rounded-lg shadow-lg max-w-4xl">
  <h1 class="text-3xl font-bold mb-6 text-gray-800">Información de la compra</h1>
  @if (session('status'))
    <h2 class="text-xl text-green-600 mb-4">{{ session('status') }}</h2>
  @endif
  <div class="bg-gray-100 p-4 rounded-lg mb-6">
    <ul class="space-y-4">
      <li><span class="font-semibold text-gray-700">Nombre:</span> {{ session('comprador')['first_name'] }} {{ session('comprador')['last_name'] }}</li>
      <li><span class="font-semibold text-gray-700">Email:</span> {{ session('comprador')['email'] }}</li>
      @if (isset(session('comprador')['shipping_address']))
        <li><span class="font-semibold text-gray-700">Dirección:</span> {{ session('comprador')['shipping_address']['line1'] }}, {{ session('comprador')['shipping_address']['line2'] }}</li>
        <li><span class="font-semibold text-gray-700">Estado:</span> {{ session('comprador')['shipping_address']['city'] }}, {{ session('comprador')['shipping_address']['state'] }}</li>
        <li><span class="font-semibold text-gray-700">Codigo Postal:</span> {{ session('comprador')['shipping_address']['postal_code'] }}</li>
      @endif
    </ul>
  </div>
  <h2 class="text-2xl font-bold mb-4 text-gray-800">Artículos del carrito:</h2>
  <div class="bg-gray-100 p-4 rounded-lg">
    <table class="min-w-full bg-white">
      <thead>
        <tr class="bg-sky-500 font-bold text-white">
          <th class="py-2 px-4 border-b">Artículo</th>
          <th class="py-2 px-4 border-b">Cantidad</th>
          <th class="py-2 px-4 border-b">Precio individual</th>
          <th class="py-2 px-4 border-b">Total</th>
        </tr>
      </thead>
      <tbody>
        @foreach (session('cartItems') as $item)
          <tr>
            <td class="py-2 px-4 border-b">{{ $item['name'] }}</td>
            <td class="py-2 px-4 border-b">{{ $item['quantity'] }}</td>
            <td class="py-2 px-4 border-b">{{ $item['price'] }} {{ session('monto')['currency'] }}</td>
            <td class="py-2 px-4 border-b">{{ number_format($item['quantity'] * $item['price'], 2) }} {{ session('monto')['currency'] }}</td>
          </tr>
        @endforeach
          <tr class="bg-sky-500">
              <td></td>
              <td></td>
              <td><span class="text-white font-semibold text-gray-700">Monto Total:</span></td>
              <td><span class="text-white font-semibold text-gray-700">{{ session('monto')['total'] }} {{ session('monto')['currency'] }}</span></td>
          </tr>
      </tbody>
    </table>
  </div>
  <h2 class="text-2xl py-5 font-bold mb-4 text-gray-800">Numero de Orden: {{session('num_order')}}</h2>
</div>

@endsection

