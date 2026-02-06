<!DOCTYPE html>
<html  lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Devstagram</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-200 ">
     <header class="p-5 border-spacing-x-0.5 bg-white shadow">
           <div class="container mx-auto flex justify-between items-center">
                <h1 class="text-3xl font-black">
                Devstagram
                </h1>    
                
                @auth
                    <nav>
                    <a class="font-bold text-gray-600 text-sm">
                        Hola: 
                        <span class="font-normal">{{ auth()->user()->name }}</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                    <button type="submit" class="font-bold uppercase text-gray-600 text-sm">
                        Cerrar sesion
                    </button>
                    </form>
                    </nav>
                @endauth

                @guest
                    <nav>
                    <a class="font-bold uppercase text-gray-600 text-sm" href="{{ route('login') }}">Login</a>
                    <a class="font-bold uppercase text-gray-600 text-sm" href="{{ route('register') }}">Crear cuenta</a>
                    </nav>
                @endguest
                
                
            </div> 
     </header>

     <main class="container mx-auto mt-10">
        <h2 class="font-black text-center text-3xl mb-10">
            @yield('titulo')
        </h2>
        @yield('contenido')
     </main>

     <footer class="text-center p-5 text-gray-500 font-bold uppercase mt-10">
        Devstagram - todos los derechos reservados {{now()->year}}
     </footer>

</body>
</html>