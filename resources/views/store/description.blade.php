@extends('layouts.home')

@section('title', 'Detalle de Producto')


@section('content')
<div class="py-9">
    <br><br><br>
    <!-- Product section-->
    <section class="py-9 w-11/12 lg:w-10/12 mx-auto">
      <div class="container mx-auto py-9 my-5 px-4 lg:px-5 bg-white shadow-md rounded-md">
          <form action="{{ route('cart.store') }}" method="POST" class="flex flex-col lg:flex-row lg:space-x-5 items-center">
          @csrf
            <input type="hidden" name="product_name" value="{{ $products['product_name'] }}">
            <input type="hidden" name="description" value="{{ $products['description'] }}">
            <input type="hidden" name="price" value="{{ $products['price'] }}">
            <input type="hidden" name="quantity" value="1"> <!-- Default quantity as 1 -->
            <input type="hidden" name="image" value="{{ $products['image'] }}">
            <input type="hidden" value="{{ $products['id'] }}" name="id">
              <div class="lg:w-1/2 xl:w-2/3">
                  <img class="w-full mb-5 lg:mb-0 rounded-md" src="{{ $products['image'] }}" alt="Product Image" />
              </div>
              <div class="lg:w-1/2 xl:w-1/3 xl:h-1/3 text-center">
                  <div class="text-sm mb-1 text-gray-600"><strong>SKU: </strong>{{$products['id']}}</div>
                  <h1 class="text-3xl font-bold mb-4">{{ $products['product_name'] }}</h1>
                  <div class="text-xl mb-5 text-gray-800">
                      <span class="ml-2"><strong>Precio: </strong>${{ $products['price'] }}</span>
                  </div>
                  <p class="leading-relaxed mb-4 text-gray-700"><strong>Descripción: </strong>{{ $products['description'] }}</p>
                  <p class="leading-relaxed mb-4 text-gray-700"><strong>Disponibilidad: </strong>{{ $products['stock'] }}</p>
                  <div class="flex flex-col sm:flex-row items-center mt-4 text-md">
                      <input class="text-center border rounded mr-3 py-2 px-2 w-1/2 sm:w-32 mb-2 sm:mb-0" id="inputQuantity" name="quantity" type="number" value="1" />
                      <input type="hidden" name="product_id" value="{{ $products['id'] }}" />
                      <button type="submit" class="bg-sky-500 hover:bg-sky-700 px-5 py-2 text-sm leading-5 rounded-full font-semibold text-white">
                          <i class="bi bi-cart-fill mr-1"></i>
                          Agregar al carrito
                      </button>
                  </div>
              </div>
          </form>
      </div>
    </section>

   <!-- Related items section-->
    <section class="py-5 bg-gray-100">
        <div class="container mx-auto mt-5 px-4 lg:px-5">
            <h2 class="text-2xl font-bold mb-4">Productos Relacionados</h2>
            <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-4">
                <!-- Repeated Product card with Sale badge -->
                @for ($i = 0; $i < 4; $i++)
                    @if(isset($allProducts[$i]))
                        <div class="relative bg-white shadow-md rounded-md overflow-hidden">
                            <!-- Product image-->
                            <img class="w-full hover:scale-105 cursor-pointer" src="{{ $allProducts[$i]->image }}" alt="Product Image" />
                            <!-- ID -->
                            <div class="text-sm py-1 mb-1 text-center text-gray-600">ID: {{$allProducts[$i]->id}}</div>
                            <!-- Product details-->
                            <div class="p-1 text-center">
                                <!-- Product name-->
                                <h5 class="font-bold">{{ $allProducts[$i]->product_name }}</h5>
                                <!-- Product price-->
                                <p class="pb-2"> ${{ $allProducts[$i]->price }}</p>
                            </div>
                            <!-- Product actions-->
                            <div class="p-4 pt-0 text-center">
                                <a class="bg-sky-500 hover:bg-sky-700 px-5 py-2 text-sm leading-5 rounded-full font-semibold text-white" href="#">Agregar al carrito</a>
                            </div>
                        </div>
                    @endif
                @endfor
            </div>
        </div>
    </section>


</div>
@endsection