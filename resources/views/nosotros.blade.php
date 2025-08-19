@extends('layouts.home')

@section('title', 'Nosotros')

@section('content')
<br><br><br>
<main class="bg-gray-100 py-12 text-center">
  <section id="about" class="animated-section max-w-3xl mx-auto py-12">
    <div class="container py-5 px-5 bg-teal-500 rounded-lg shadow-lg text-white">
      <h2 class="text-3xl font-semibold mb-4">Acerca de Nosotros</h2>
      <p class="text-xl mb-6">Veterinaria Ponce</p>
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="bg-teal-700 p-4 rounded-lg cursor-pointer hover:bg-teal-600 transition">Misión</div>
        <div class="bg-teal-700 p-4 rounded-lg cursor-pointer hover:bg-teal-600 transition">Visión</div>
        <div class="bg-teal-700 p-4 rounded-lg cursor-pointer hover:bg-teal-600 transition">Valores</div>
      </div>
      <button class="bg-orange-500 text-white px-6 py-3 rounded-lg hover:bg-orange-600 transition">Conocer Más</button>
    </div>
  </section>

  <section id="contact" class="animated-section max-w-3xl mx-auto py-5">
    <div class="container bg-white rounded-lg shadow-lg p-6">
      <h2 class="text-3xl font-semibold mb-4">Contáctanos</h2>
      <p class="text-lg mb-6">No dudes en ponerte en contacto con nosotros:</p>
      <form class="space-y-4">
        <div>
          <label for="name" class="block text-gray-700 font-medium">Nombre:</label>
          <input type="text" id="name" name="name" required class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500">
        </div>
        <div>
          <label for="email" class="block text-gray-700 font-medium">Email:</label>
          <input type="email" id="email" name="email" required class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500">
        </div>
        <div>
          <label for="message" class="block text-gray-700 font-medium">Mensaje:</label>
          <textarea id="message" name="message" rows="4" required class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500"></textarea>
        </div>
        <button type="submit" class="bg-teal-500 text-white px-6 py-3 rounded-lg hover:bg-teal-600 transition">Enviar Mensaje</button>
      </form>
    </div>
  </section>
</main>
@endsection
