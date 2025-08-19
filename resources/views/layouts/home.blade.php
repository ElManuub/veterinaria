<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title')</title>
  {{--Icons--}}
  <link rel="icon" href="/images-inicio/suma-title.png" type="image-x-icon">
  {{--Styles--}}
  <link rel="stylesheet" href="/nosotros.css">
  <!--<link rel="stylesheet" href="/e-comerce-styles.css">-->
  {{--Tailwind--}}
  @vite('resources/css/app.css')
  {{--Fonts--}}
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap">

</head>

<body>
  <!--Navigation-->
  <header class="navegation-vet mt-0">
    <x-nav-veterinaria />
    <a href="{{ route('cart.list') }}" class="flex items-center">
      <svg class="w-8 h-8" fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor">
        <path d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
      </svg>
      {{ Cart::getTotalQuantity()}}
    </a>
  </header>
  <!--principal page -->

  @yield('content')

  <!--Footer-->
  <footer>
    <div class="container">
      <p>2024 Veterinaria PONCE. Todos los derechos reservados.</p>
    </div>
  </footer>
</body>

</html>