@extends('layouts.app')

@section('title', $pokemon['name'] . ' - Laradex')

@section('content')
    <div class="max-w-6xl mx-auto">
        <!-- Botón de regreso -->
        <a href="{{ route('pokemon.index') }}" 
           class="inline-flex items-center text-red-600 hover:text-red-800 mb-6">
            <i class="fas fa-arrow-left mr-2"></i> Volver al Pokédex
        </a>

        <!-- Tarjeta del Pokémon -->
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <div class="md:flex">
                <!-- Columna izquierda: Imagen e información básica -->
                <div class="md:w-2/5 bg-gradient-to-b from-gray-50 to-gray-100 p-8">
                    <div class="text-center">
                        <span class="inline-block bg-red-100 text-red-800 px-4 py-1 rounded-full text-sm font-semibold mb-4">
                            #{{ str_pad($pokemon['id'], 3, '0', STR_PAD_LEFT) }}
                        </span>
                        
                        <h1 class="text-4xl font-bold text-gray-800 capitalize mb-2">
                            {{ $pokemon['name'] }}
                        </h1>
                        
                        <div class="flex justify-center space-x-3 mb-6">
                            @foreach($pokemon['types'] as $type)
                                <span class="type-badge type-{{ $type['name'] }} text-white capitalize">
                                    {{ $type['name'] }}
                                </span>
                            @endforeach
                        </div>
                        
                        <div class="flex justify-center mb-8">
                            <img src="{{ $pokemon['image'] }}" 
                                 alt="{{ $pokemon['name'] }}"
                                 class="h-64 w-64 object-contain">
                        </div>
                        
                        <!-- Botones de navegación -->
                        <div class="flex justify-between">
                            @if($pokemon['id'] > 1)
                                <a href="{{ route('pokemon.show', $pokemon['id'] - 1) }}"
                                   class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-6 py-2 rounded-lg font-semibold">
                                    <i class="fas fa-chevron-left mr-2"></i> #{{ str_pad($pokemon['id'] - 1, 3, '0', STR_PAD_LEFT) }}
                                </a>
                            @else
                                <div></div>
                            @endif
                            
                            @if($pokemon['id'] < 1000)
                                <a href="{{ route('pokemon.show', $pokemon['id'] + 1) }}"
                                   class="bg-red-500 hover:bg-red-600 text-white px-6 py-2 rounded-lg font-semibold">
                                    #{{ str_pad($pokemon['id'] + 1, 3, '0', STR_PAD_LEFT) }} <i class="fas fa-chevron-right ml-2"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
                
                <!-- Columna derecha: Detalles -->
                <div class="md:w-3/5 p-8">
                    <!-- Características básicas -->
                    <div class="grid grid-cols-2 gap-6 mb-8">
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <div class="text-blue-600 font-semibold mb-1">Altura</div>
                            <div class="text-2xl font-bold text-gray-800">{{ $pokemon['height'] }} m</div>
                        </div>
                        <div class="bg-green-50 p-4 rounded-lg">
                            <div class="text-green-600 font-semibold mb-1">Peso</div>
                            <div class="text-2xl font-bold text-gray-800">{{ $pokemon['weight'] }} kg</div>
                        </div>
                        <div class="bg-yellow-50 p-4 rounded-lg">
                            <div class="text-yellow-600 font-semibold mb-1">Experiencia Base</div>
                            <div class="text-2xl font-bold text-gray-800">{{ $pokemon['base_experience'] }}</div>
                        </div>
                        <div class="bg-purple-50 p-4 rounded-lg">
                            <div class="text-purple-600 font-semibold mb-1">Habilidades</div>
                            <div class="text-gray-800">
                                @foreach($pokemon['abilities'] as $ability)
                                    <span class="capitalize">{{ $ability['name'] }}</span>@if(!$loop->last), @endif
                                @endforeach
                            </div>
                        </div>
                    </div>
                    
                    <!-- Estadísticas -->
                    <div class="mb-8">
                        <h3 class="text-2xl font-bold text-gray-800 mb-4">Estadísticas Base</h3>
                        <div class="space-y-4">
                            @foreach($pokemon['stats'] as $stat)
                                <div>
                                    <div class="flex justify-between mb-1">
                                        <span class="font-semibold text-gray-700 capitalize">
                                            {{ str_replace('-', ' ', $stat['name']) }}
                                        </span>
                                        <span class="font-bold text-gray-800">{{ $stat['base_stat'] }}</span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-2.5">
                                        <div class="bg-red-500 h-2.5 rounded-full" 
                                             style="width: {{ min($stat['base_stat'], 100) }}%"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    
                    <!-- Movimientos -->
                    <div>
                        <h3 class="text-2xl font-bold text-gray-800 mb-4">Algunos Movimientos</h3>
                        <div class="flex flex-wrap gap-2">
                            @foreach($pokemon['moves'] as $move)
                                <span class="bg-gray-100 hover:bg-gray-200 text-gray-800 px-3 py-1 rounded-full text-sm capitalize">
                                    {{ str_replace('-', ' ', $move) }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Información adicional -->
        <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white p-6 rounded-xl shadow">
                <h3 class="text-xl font-bold text-gray-800 mb-4">Datos Curiosos</h3>
                <ul class="space-y-3">
                    <li class="flex items-start">
                        <i class="fas fa-star text-yellow-500 mt-1 mr-3"></i>
                        <span>Este Pokémon fue introducido en la {{ $pokemon['id'] <= 151 ? 'primera' : ($pokemon['id'] <= 251 ? 'segunda' : 'tercera') }} generación</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-bolt text-blue-500 mt-1 mr-3"></i>
                        <span>Su experiencia base es de {{ $pokemon['base_experience'] }} puntos</span>
                    </li>
                    @if($pokemon['height'] < 1)
                        <li class="flex items-start">
                            <i class="fas fa-ruler-vertical text-green-500 mt-1 mr-3"></i>
                            <span>Es uno de los Pokémon más pequeños</span>
                        </li>
                    @endif
                </ul>
            </div>
            
            <div class="bg-white p-6 rounded-xl shadow">
                <h3 class="text-xl font-bold text-gray-800 mb-4">Compartir</h3>
                <p class="text-gray-600 mb-4">Comparte este Pokémon con otros entrenadores:</p>
                <div class="flex space-x-4">
                    <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center">
                        <i class="fab fa-twitter mr-2"></i> Twitter
                    </button>
                    <button class="bg-blue-800 hover:bg-blue-900 text-white px-4 py-2 rounded-lg flex items-center">
                        <i class="fab fa-facebook mr-2"></i> Facebook
                    </button>
                    <button class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg flex items-center">
                        <i class="far fa-copy mr-2"></i> Copiar URL
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    // Copiar URL al portapapeles
    document.querySelectorAll('[class*="bg-red-500 hover:bg-red-600"]').forEach(button => {
        if (button.textContent.includes('Copiar URL')) {
            button.addEventListener('click', function() {
                const url = window.location.href;
                navigator.clipboard.writeText(url).then(() => {
                    const originalText = this.innerHTML;
                    this.innerHTML = '<i class="fas fa-check mr-2"></i> ¡Copiado!';
                    setTimeout(() => {
                        this.innerHTML = originalText;
                    }, 2000);
                });
            });
        }
    });
</script>
@endpush