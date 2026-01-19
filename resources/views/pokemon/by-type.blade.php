@extends('layouts.app')

@section('title', 'Pokémon de Tipo ' . ucfirst($type))

@section('content')
<div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
    <!-- Header -->
    <div class="mb-8 text-center">
        <h1 class="text-4xl font-bold text-gray-800 mb-4">
            Pokémon de Tipo: 
            <span class="capitalize text-{{ $type }}-600">{{ $type }}</span>
        </h1>
        <p class="text-gray-600">
            Explorando Pokémon del tipo {{ $type }}
        </p>
    </div>

    <!-- Botón de volver -->
    <div class="mb-6">
        <a href="{{ route('pokemon.index') }}" 
           class="inline-flex items-center text-blue-600 hover:text-blue-800">
            <i class="fas fa-arrow-left mr-2"></i> Volver a todos los Pokémon
        </a>
    </div>

    <!-- Grid de Pokémon -->
    @if(isset($pokemons) && count($pokemons) > 0)
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4 mb-8">
            @foreach($pokemons as $pokemon)
                <a href="{{ route('pokemon.show', $pokemon['id']) }}" 
                   class="bg-white rounded-lg shadow hover:shadow-lg transition-shadow duration-300">
                    <div class="p-4 text-center">
                        <div class="mb-2">
                            @if(isset($pokemon['image']))
                                <img src="{{ $pokemon['image'] }}" 
                                     alt="{{ $pokemon['name'] }}"
                                     class="mx-auto h-24 w-24 object-contain">
                            @elseif(isset($pokemon['id']))
                                <img src="https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/{{ $pokemon['id'] }}.png" 
                                     alt="{{ $pokemon['name'] }}"
                                     class="mx-auto h-24 w-24 object-contain">
                            @else
                                <div class="h-24 w-24 mx-auto bg-gray-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-paw text-gray-300"></i>
                                </div>
                            @endif
                        </div>
                        <h3 class="font-bold text-gray-800 capitalize">{{ $pokemon['name'] }}</h3>
                        <p class="text-gray-500 text-sm">#{{ $pokemon['id'] ?? '??' }}</p>
                        
                        <!-- Mostrar tipos -->
                        @if(isset($pokemon['types']) && count($pokemon['types']) > 0)
                            <div class="mt-2 flex flex-wrap justify-center gap-1">
                                @foreach($pokemon['types'] as $typeItem)
                                    <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-800">
                                        {{ is_array($typeItem) ? $typeItem['name'] : $typeItem }}
                                    </span>
                                @endforeach
                            </div>
                        @elseif(isset($type))
                            <div class="mt-2">
                                <span class="px-2 py-1 text-xs rounded-full bg-{{ $type }}-100 text-{{ $type }}-800">
                                    {{ ucfirst($type) }}
                                </span>
                            </div>
                        @endif
                    </div>
                </a>
            @endforeach
        </div>
    @else
        <!-- Mensaje si no hay Pokémon -->
        <div class="bg-white rounded-xl shadow p-8 text-center">
            <div class="mb-4">
                <i class="fas fa-search text-gray-300 text-6xl"></i>
            </div>
            <h3 class="text-2xl font-bold text-gray-700 mb-2">
                @if(isset($error))
                    {{ $error }}
                @else
                    No se encontraron Pokémon
                @endif
            </h3>
            <p class="text-gray-600 mb-6">
                No hay Pokémon disponibles para el tipo "{{ $type }}" o aún no está implementado.
            </p>
            <a href="{{ route('pokemon.index') }}" 
               class="inline-block bg-red-500 hover:bg-red-600 text-white font-semibold py-3 px-6 rounded-lg">
                <i class="fas fa-list mr-2"></i> Ver todos los Pokémon
            </a>
        </div>
    @endif

    <!-- Información del tipo -->
    <div class="mt-8 bg-white rounded-xl shadow p-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-4">Acerca del tipo {{ $type }}</h2>
        <div class="grid md:grid-cols-2 gap-6">
            <div>
                <h3 class="font-semibold text-gray-700 mb-2">Características:</h3>
                <ul class="space-y-2 text-gray-600">
                    <li class="flex items-start">
                        <i class="fas fa-star text-yellow-500 mt-1 mr-2"></i>
                        <span>Tipo elemental: {{ ucfirst($type) }}</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-bolt text-blue-500 mt-1 mr-2"></i>
                        <span>Se muestra como ejemplo de filtrado por tipos</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-database text-green-500 mt-1 mr-2"></i>
                        <span>Total Pokémon mostrados: {{ count($pokemons ?? []) }}</span>
                    </li>
                </ul>
            </div>
            <div>
                <h3 class="font-semibold text-gray-700 mb-2">Tipos populares:</h3>
                <div class="flex flex-wrap gap-2">
                    @foreach(['fire', 'water', 'grass', 'electric', 'psychic', 'dragon', 'normal', 'bug'] as $popularType)
                        <a href="{{ route('pokemon.byType', $popularType) }}" 
                           class="px-3 py-1 rounded-full text-sm font-medium 
                                  @if($popularType === $type) 
                                    bg-{{ $popularType }}-600 text-white 
                                  @else 
                                    bg-{{ $popularType }}-100 text-{{ $popularType }}-800 hover:bg-{{ $popularType }}-200 
                                  @endif">
                            {{ ucfirst($popularType) }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    /* Colores para tipos Pokémon - Versión segura */
    .text-normal-600 { color: #737373; }
    .bg-normal-100 { background-color: #f5f5f5; }
    .bg-normal-600 { background-color: #737373; }
    
    .text-fire-600 { color: #dc2626; }
    .bg-fire-100 { background-color: #fee2e2; }
    .bg-fire-600 { background-color: #dc2626; }
    
    .text-water-600 { color: #2563eb; }
    .bg-water-100 { background-color: #dbeafe; }
    .bg-water-600 { background-color: #2563eb; }
    
    .text-grass-600 { color: #16a34a; }
    .bg-grass-100 { background-color: #dcfce7; }
    .bg-grass-600 { background-color: #16a34a; }
    
    .text-electric-600 { color: #ca8a04; }
    .bg-electric-100 { background-color: #fef9c3; }
    .bg-electric-600 { background-color: #ca8a04; }
    
    .text-psychic-600 { color: #9333ea; }
    .bg-psychic-100 { background-color: #f3e8ff; }
    .bg-psychic-600 { background-color: #9333ea; }
    
    .text-dragon-600 { color: #7c3aed; }
    .bg-dragon-100 { background-color: #ede9fe; }
    .bg-dragon-600 { background-color: #7c3aed; }
    
    .text-bug-600 { color: #65a30d; }
    .bg-bug-100 { background-color: #ecfccb; }
    .bg-bug-600 { background-color: #65a30d; }
</style>
@endpush