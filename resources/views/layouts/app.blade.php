<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laradex - @yield('title', 'Pokédex')</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        .pokemon-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .pokemon-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        .type-badge {
            @apply px-3 py-1 rounded-full text-xs font-semibold;
        }
        .type-normal { background-color: #A8A878; }
        .type-fire { background-color: #F08030; }
        .type-water { background-color: #6890F0; }
        .type-electric { background-color: #F8D030; }
        .type-grass { background-color: #78C850; }
        .type-ice { background-color: #98D8D8; }
        .type-fighting { background-color: #C03028; }
        .type-poison { background-color: #A040A0; }
        .type-ground { background-color: #E0C068; }
        .type-flying { background-color: #A890F0; }
        .type-psychic { background-color: #F85888; }
        .type-bug { background-color: #A8B820; }
        .type-rock { background-color: #B8A038; }
        .type-ghost { background-color: #705898; }
        .type-dark { background-color: #705848; }
        .type-dragon { background-color: #7038F8; }
        .type-steel { background-color: #B8B8D0; }
        .type-fairy { background-color: #EE99AC; }
    </style>
</head>
<body class="bg-gradient-to-b from-blue-50 to-gray-100 min-h-screen">
    <!-- Navbar -->
    <nav class="bg-gradient-to-r from-red-600 to-red-500 text-white shadow-lg">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <a href="{{ route('home') }}" class="flex items-center space-x-3">
                    <i class="fas fa-dragon text-2xl"></i>
                    <span class="text-2xl font-bold tracking-wider">LARADEX</span>
                </a>
                
                <div class="flex items-center space-x-4">
                    <form action="{{ route('pokemon.search') }}" method="GET" class="flex">
                        <input type="text" name="q" placeholder="Buscar Pokémon..." 
                               class="px-4 py-2 rounded-l-lg text-gray-800 focus:outline-none focus:ring-2 focus:ring-red-300">
                        <button type="submit" class="bg-red-700 hover:bg-red-800 px-4 py-2 rounded-r-lg">
                            <i class="fas fa-search"></i>
                        </button>
                    </form>
                    <a href="{{ route('pokemon.index') }}" class="hover:text-red-200">
                        <i class="fas fa-list mr-1"></i> Todos
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Contenido Principal -->
    <main class="container mx-auto px-4 py-8">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                {{ session('success') }}
            </div>
        @endif
        
        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                {{ session('error') }}
            </div>
        @endif
        
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-6 mt-12">
        <div class="container mx-auto px-4 text-center">
            <p class="mb-2">© {{ date('Y') }} Laradex - Una Pokédex creada con Laravel</p>
            <p class="text-gray-400 text-sm">
                Datos obtenidos de <a href="https://pokeapi.co/" class="text-red-300 hover:text-red-200">PokéAPI</a>
            </p>
            <div class="mt-4">
                <a href="#" class="text-gray-400 hover:text-white mx-2">
                    <i class="fab fa-github"></i>
                </a>
                <a href="#" class="text-gray-400 hover:text-white mx-2">
                    <i class="fab fa-twitter"></i>
                </a>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>