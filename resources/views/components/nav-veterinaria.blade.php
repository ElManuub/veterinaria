<div class="container-nav text-center">
    <x-application-logo type="principal"/>
    <nav class="navegacion mt-4">
        <ul class="">
            @if(Route::has('login'))
            <div>
               <li><a href="{{ url('/') }}">Inicio</a></li>
               <li><a href="{{ url('/nosotros') }}">Acerca De Nosotros</a></li>
                @auth
                <li><a href="{{ url('/dashboard') }}">{{auth()->user()->name}}</a></li>
                @else
                <li><a href="{{ route('login') }}">Iniciar Sesión</a></li>
                @if(Route::has('register'))
                <li><a href="{{ route('register') }}">Registrarse</a></li>
                @endif
                @endauth
            </div>
            @endif
        </ul>
    </nav>
</div>