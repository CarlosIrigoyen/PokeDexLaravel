@extends('layouts.app')

@section('title', 'Pokédex')

@section('content')
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-800 mb-2">Pokédex</h1>
        <p class="text-gray-600">Explora todos los Pokémon disponibles</p>
    </div>
    <!-- Filtros -->
<div class="bg-white rounded-lg shadow p-6 mb-8">
    <h2 class="text-xl font-semibold mb-4">Filtrar por Tipo</h2>
    <div class="flex flex-wrap gap-2">
        @php
            $types = ['normal', 'fire', 'water', 'electric', 'grass', 'ice', 
                     'fighting', 'poison', 'ground', 'flying', 'psychic', 
                     'bug', 'rock', 'ghost', 'dark', 'dragon', 'steel', 'fairy'];
        @endphp
        
        @foreach($types as $type)
            <a href="{{ route('pokemon.byType', $type) }}" 
               class="px-4 py-2 rounded-full text-sm font-medium 
                      bg-gray-100 hover:bg-gray-200 text-gray-800 
                      transition-colors duration-200">
                {{ ucfirst($type) }}
            </a>
        @endforeach
    </div>
</div>

    <!-- Grid de Pokémon -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-6">
        @foreach($pokemons as $pokemon)
            <a href="{{ route('pokemon.show', $pokemon['id']) }}" 
               class="pokemon-card bg-white rounded-xl shadow-md overflow-hidden border border-gray-200">
                <div class="p-4">
                    <div class="flex justify-between items-start mb-2">
                        <span class="text-gray-500 text-sm font-semibold">#{{ str_pad($pokemon['id'], 3, '0', STR_PAD_LEFT) }}</span>
                        <i class="fas fa-heart text-red-300 hover:text-red-500"></i>
                    </div>
                    
                    <div class="flex justify-center mb-4">
                        <img src="{{ $pokemon['image'] }}" 
                             alt="{{ ucfirst($pokemon['name']) }}"
                             class="h-32 w-32 object-contain">
                    </div>
                    
                    <h3 class="text-center text-xl font-bold text-gray-800 capitalize mb-2">
                        {{ $pokemon['name'] }}
                    </h3>
                    
                    <div class="flex justify-center space-x-2">
                        <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-semibold">
                            Normal
                        </span>
                    </div>
                </div>
            </a>
        @endforeach
    </div>

    <!-- Paginación -->
    @if($totalPages > 1)
        <div class="flex justify-center items-center space-x-4 mt-12">
            @if($currentPage > 1)
                <a href="{{ route('pokemon.index', ['page' => $currentPage - 1]) }}"
                   class="bg-red-500 hover:bg-red-600 text-white px-6 py-3 rounded-lg font-semibold">
                    <i class="fas fa-chevron-left mr-2"></i> Anterior
                </a>
            @endif
            
            <span class="text-gray-700 font-medium">
                Página {{ $currentPage }} de {{ $totalPages }}
            </span>
            
            @if($currentPage < $totalPages)
                <a href="{{ route('pokemon.index', ['page' => $currentPage + 1]) }}"
                   class="bg-red-500 hover:bg-red-600 text-white px-6 py-3 rounded-lg font-semibold">
                    Siguiente <i class="fas fa-chevron-right ml-2"></i>
                </a>
            @endif
        </div>
    @endif

    <!-- Estadísticas -->
    <div class="mt-12 bg-white rounded-xl shadow p-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-4">Estadísticas de la Pokédex</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="text-center p-4 bg-red-50 rounded-lg">
                <div class="text-3xl font-bold text-red-600">{{ $totalPages * 20 }}</div>
                <div class="text-gray-600">Pokémon totales</div>
            </div>
            <div class="text-center p-4 bg-blue-50 rounded-lg">
                <div class="text-3xl font-bold text-blue-600">18</div>
                <div class="text-gray-600">Tipos diferentes</div>
            </div>
            <div class="text-center p-4 bg-green-50 rounded-lg">
                <div class="text-3xl font-bold text-green-600">9</div>
                <div class="text-gray-600">Generaciones</div>
            </div>
            <div class="text-center p-4 bg-yellow-50 rounded-lg">
                <div class="text-3xl font-bold text-yellow-600">{{ count($pokemons) }}</div>
                <div class="text-gray-600">Mostrados</div>
            </div>
        </div>
    </div>
@endsection