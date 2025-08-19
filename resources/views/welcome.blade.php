@extends('layouts.home')

@section('title', 'VetPonce')
@section('content')

<div style="height: 180px;"></div>
@if ($message = Session::get('success'))
      <div class="p-2 mb-6 bg-sky-400 text-white mx-auto w-1/2 rounded text-center">
        <p>{{ $message }}</p>
      </div>
      @endif
<div>
    <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-4 justify-center w-10/12 mx-auto">
    
            @foreach ($products as $product)
            <div class="col mb-5">
                <div class="card h-full shadow-lg">
                    {{--description--}}
                    <form action="{{ route('description') }}" method="GET">
                        @csrf
                        <!-- Product image-->
                        <button type="submit" class="hover:scale-105 overflow-hidden">
                            <img class="card-img-top w-96 h-52 overflow-hidden" src="{{ asset($product->image) }}" alt="Product Image" />
                        </button>
                        <!-- Description content-->
                        <input type="hidden" name="product_name" value="{{ $product->product_name }}">
                        <input type="hidden" name="description" value="{{ $product->description }}">
                        <input type="hidden" name="price" value="{{ $product->price }}">
                        <input type="hidden" name="quantity" value="1">
                        <input type="hidden" name="image" value="{{ $product->image }}">
                        <input type="hidden" value="{{ $product->id }}" name="id">
                        <input type="hidden" value="{{ $product->stock }}" name="stock">
                    </form>
                    {{-- car --}}
                    <form action="{{ route('cart.store') }}" method="POST">
                        @csrf
                        <!-- Product details-->
                        <div class="card-body p-4">
                            <div class="">
                                <!-- Product name-->
                                <h5 class="font-bold">{{ $product->product_name }}</h5>
                                <!-- Hidden fields to send product data -->
                                <input type="hidden" name="product_name" value="{{ $product->product_name }}">
                                <input type="hidden" name="description" value="{{ $product->description }}">
                                <input type="hidden" name="price" value="{{ $product->price }}">
                                <input type="hidden" name="quantity" value="1"> <!-- Default quantity as 1 -->
                                <input type="hidden" name="image" value="{{ $product->image }}">
                                <input type="hidden" value="{{ $product->id }}" name="id">
                                <!-- Stock -->
                                <p><strong>Stock:</strong>{{ $product->stock }}</p>
                                <!-- Product price-->
                                <p><strong>Precio:</strong> ${{ $product->price }}</p>
                            </div>
                        </div>
                        <!-- Product actions-->
                        <div class="card-footer p-4 pt-0 border-t-0 bg-transparent">
                            <div class="text-center">
                                <button type="submit" class="bg-sky-500 hover:bg-sky-700 px-5 py-2 text-sm leading-5 rounded-full font-semibold text-white">Agregar al Carrito</button>
                            </div>
                        </div>
                    </form>
    
                </div>
            </div>
            @endforeach
            @if ($allProducts)
            
                @foreach ($allProducts as $product)
                <div class="col mb-5">
                    <div class="card h-full shadow-lg overflow-hidden">
                        {{--description--}}
                        <form action="{{ route('description') }}" method="GET">
                            @csrf
                            <!-- Product image-->
                            <button type="submit" class="hover:scale-105 overflow-hidden">
                                <img class="card-img-top w-96 h-52 overflow-hidden" src="{{ asset($product->image) }}" alt="Product Image" />
                            </button>
                            <!-- Description content-->
                            <input type="hidden" name="product_name" value="{{ $product->product_name }}">
                            <input type="hidden" name="description" value="{{ $product->description }}">
                            <input type="hidden" name="price" value="{{ $product->price }}">
                            <input type="hidden" name="quantity" value="1">
                            <input type="hidden" name="image" value="{{ $product->image }}">
                            <input type="hidden" value="{{ $product->id }}" name="id">
                            <input type="hidden" value="{{ $product->stock }}" name="stock">
                        </form>
                        {{-- car --}}
                        <form action="{{ route('cart.store') }}" method="POST">
                            @csrf
                            <!-- Product details-->
                            <div class="card-body p-4">
                                <div class="">
                                    <!-- Product name-->
                                    <h5 class="font-bold">{{ $product->product_name }}</h5>
                                    <!-- Hidden fields to send product data -->
                                    <input type="hidden" name="product_name" value="{{ $product->product_name }}">
                                    <input type="hidden" name="description" value="{{ $product->description }}">
                                    <input type="hidden" name="price" value="{{ $product->price }}">
                                    <input type="hidden" name="quantity" value="1"> <!-- Default quantity as 1 -->
                                    <input type="hidden" name="image" value="{{ $product->image }}">
                                    <input type="hidden" value="{{ $product->id }}" name="id">
                                    <!-- Stock -->
                                    <p><strong>Stock:</strong>{{ $product->stock }}</p>
                                    <!-- Product price-->
                                    <p><strong>Precio:</strong> ${{ $product->price }}</p>
                                </div>
                            </div>
                            <!-- Product actions-->
                            <div class="card-footer p-4 pt-0 border-t-0 bg-transparent">
                                <div class="text-center">
                                    <button type="submit" class="bg-sky-500 hover:bg-sky-700 px-5 py-2 text-sm leading-5 rounded-full font-semibold text-white">Agregar al Carrito</button>
                                </div>
                            </div>
                        </form>
                        
                    </div>
                </div>
                @endforeach
            @endif
       
            
            
        </div>

        <!-- Pagination-->
        <div>
        {{--links() nos ayuda a generar los enlaces de navegación para las páginas.--}}

    </div>
</div>

@endsection