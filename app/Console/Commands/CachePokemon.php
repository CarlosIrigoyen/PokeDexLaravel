<?php

namespace App\Console\Commands;

use App\Services\PokeApiService;
use Illuminate\Console\Command;

class CachePokemon extends Command
{
    protected $signature = 'pokemon:cache {--all : Cache all Pokémon} {--pages=5 : Number of pages to cache}';
    protected $description = 'Cache Pokémon data from PokeAPI';

    public function handle(PokeApiService $pokeApi)
    {
        $pages = $this->option('all') ? 50 : (int)$this->option('pages');
        $limit = 20;
        
        $this->info("Caching {$pages} pages of Pokémon data...");
        
        $bar = $this->output->createProgressBar($pages);
        
        for ($page = 1; $page <= $pages; $page++) {
            $offset = ($page - 1) * $limit;
            $pokeApi->getPokemons($limit, $offset);
            $bar->advance();
        }
        
        $bar->finish();
        $this->newLine();
        $this->info("Pokémon data cached successfully!");
    }
}