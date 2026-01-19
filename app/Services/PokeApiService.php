<?php

namespace App\Services;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Cache;

class PokeApiService
{
    protected $client;
    protected $baseUrl = 'https://pokeapi.co/api/v2/';

    public function __construct()
    {
        $this->client = new Client([
            'base_uri' => $this->baseUrl,
            'timeout'  => 10.0,
        ]);
    }

    /**
     * Obtener lista de Pokémon con paginación
     */
    public function getPokemons($limit = 20, $offset = 0)
    {
        $cacheKey = "pokemons_{$limit}_{$offset}";
        
        return Cache::remember($cacheKey, 3600, function () use ($limit, $offset) {
            $response = $this->client->get("pokemon?limit={$limit}&offset={$offset}");
            $data = json_decode($response->getBody(), true);
            
            // Mejorar datos con información adicional
            $pokemons = collect($data['results'])->map(function ($pokemon) {
                $id = $this->extractIdFromUrl($pokemon['url']);
                return [
                    'id' => $id,
                    'name' => $pokemon['name'],
                    'image' => $this->getPokemonImage($id),
                    'url' => $pokemon['url']
                ];
            });
            
            return [
                'results' => $pokemons,
                'count' => $data['count'],
                'next' => $data['next'],
                'previous' => $data['previous']
            ];
        });
    }

    /**
     * Obtener detalles de un Pokémon específico
     */
    public function getPokemon($identifier)
    {
        $cacheKey = "pokemon_{$identifier}";
        
        return Cache::remember($cacheKey, 3600, function () use ($identifier) {
            try {
                $response = $this->client->get("pokemon/{$identifier}");
                $data = json_decode($response->getBody(), true);
                
                return $this->formatPokemonData($data);
            } catch (\Exception $e) {
                return null;
            }
        });
    }

    /**
     * Buscar Pokémon por nombre
     */
    public function searchPokemon($query)
    {
        $cacheKey = "search_{$query}";
        
        return Cache::remember($cacheKey, 3600, function () use ($query) {
            try {
                $response = $this->client->get("pokemon/{$query}");
                $data = json_decode($response->getBody(), true);
                
                return $this->formatPokemonData($data);
            } catch (\Exception $e) {
                return null;
            }
        });
    }

    /**
     * Obtener tipos de Pokémon
     */
    public function getTypes()
    {
        $cacheKey = 'pokemon_types';
        
        return Cache::remember($cacheKey, 86400, function () {
            $response = $this->client->get('type');
            $data = json_decode($response->getBody(), true);
            
            return collect($data['results'])->map(function ($type) {
                $id = $this->extractIdFromUrl($type['url']);
                return [
                    'id' => $id,
                    'name' => $type['name'],
                    'url' => $type['url']
                ];
            });
        });
    }

    /**
     * Formatear datos del Pokémon
     */
    private function formatPokemonData($data)
    {
        return [
            'id' => $data['id'],
            'name' => ucfirst($data['name']),
            'base_experience' => $data['base_experience'],
            'height' => $data['height'] / 10, // Convertir a metros
            'weight' => $data['weight'] / 10, // Convertir a kg
            'image' => $data['sprites']['other']['official-artwork']['front_default'] 
                       ?? $data['sprites']['front_default'],
            'types' => collect($data['types'])->map(function ($type) {
                return [
                    'name' => $type['type']['name'],
                    'url' => $type['type']['url']
                ];
            }),
            'abilities' => collect($data['abilities'])->map(function ($ability) {
                return [
                    'name' => $ability['ability']['name'],
                    'is_hidden' => $ability['is_hidden']
                ];
            }),
            'stats' => collect($data['stats'])->map(function ($stat) {
                return [
                    'name' => $stat['stat']['name'],
                    'base_stat' => $stat['base_stat']
                ];
            }),
            'moves' => collect($data['moves'])->take(10)->map(function ($move) {
                return $move['move']['name'];
            }),
            'species_url' => $data['species']['url'],
        ];
    }

    /**
     * Extraer ID de la URL
     */
    private function extractIdFromUrl($url)
    {
        $parts = explode('/', rtrim($url, '/'));
        return end($parts);
    }

    /**
     * Obtener URL de la imagen del Pokémon
     */
    private function getPokemonImage($id)
    {
        return "https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/official-artwork/{$id}.png";
    }
}