<?php

namespace App\Http\Controllers;

use App\Services\PokeApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class PokemonController extends Controller
{
    protected $pokeApi;

    public function __construct(PokeApiService $pokeApi)
    {
        $this->pokeApi = $pokeApi;
    }

    /**
     * Mostrar lista de Pokémon
     */
    public function index(Request $request)
    {
        $page = $request->get('page', 1);
        $limit = 20;
        $offset = ($page - 1) * $limit;

        $pokemons = $this->pokeApi->getPokemons($limit, $offset);
        
        return view('pokemon.index', [
            'pokemons' => $pokemons['results'] ?? [],
            'currentPage' => $page,
            'totalPages' => isset($pokemons['count']) ? ceil($pokemons['count'] / $limit) : 1,
            'hasNext' => !empty($pokemons['next']),
            'hasPrevious' => !empty($pokemons['previous']),
        ]);
    }

    /**
     * Mostrar detalles de un Pokémon
     */
    public function show($id)
    {
        $pokemon = $this->pokeApi->getPokemon($id);
        
        if (!$pokemon) {
            abort(404, 'Pokémon no encontrado');
        }
        
        return view('pokemon.show', compact('pokemon'));
    }

    /**
     * Buscar Pokémon
     */
    public function search(Request $request)
    {
        $query = $request->get('q');
        
        if (!$query) {
            return redirect()->route('pokemon.index');
        }
        
        $pokemon = $this->pokeApi->searchPokemon(strtolower($query));
        
        if ($pokemon) {
            return redirect()->route('pokemon.show', $pokemon['id']);
        }
        
        return redirect()->route('pokemon.index')
            ->with('error', 'No se encontró ningún Pokémon con ese nombre');
    }

    /**
     * Mostrar Pokémon por tipo (VERSIÓN SIMPLIFICADA Y FUNCIONAL)
     */
    public function byType($type)
    {
        try {
            // Usamos Cache::remember correctamente (con facade importado)
            $cacheKey = "pokemon_type_{$type}";
            
            $pokemons = Cache::remember($cacheKey, 3600, function () use ($type) {
                // Solo obtenemos la lista básica de Pokémon por tipo
                $response = Http::get("https://pokeapi.co/api/v2/type/{$type}");
                
                if ($response->successful()) {
                    $data = $response->json();
                    
                    // Tomamos solo los primeros 12 Pokémon para no sobrecargar
                    $limitedPokemon = array_slice($data['pokemon'] ?? [], 0, 12);
                    
                    $pokemonList = [];
                    
                    foreach ($limitedPokemon as $pokemon) {
                        $pokemonId = $this->extractPokemonIdFromUrl($pokemon['pokemon']['url']);
                        
                        $pokemonList[] = [
                            'id' => $pokemonId,
                            'name' => $pokemon['pokemon']['name'],
                            'image' => "https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/{$pokemonId}.png",
                        ];
                    }
                    
                    return $pokemonList;
                }
                
                return [];
            });
            
            return view('pokemon.by-type', [
                'type' => $type,
                'pokemons' => $pokemons
            ]);
            
        } catch (\Exception $e) {
            // En caso de error, mostrar vista básica
            return view('pokemon.by-type', [
                'type' => $type,
                'pokemons' => [],
                'error' => 'No se pudo cargar la información de tipos en este momento.'
            ]);
        }
    }

    /**
     * Extraer ID de Pokémon desde la URL
     */
    private function extractPokemonIdFromUrl($url)
    {
        $parts = explode('/', rtrim($url, '/'));
        return end($parts);
    }
}