<?php

use App\Http\Controllers\PokemonController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PokemonController::class, 'index'])->name('home');
Route::get('/pokemon', [PokemonController::class, 'index'])->name('pokemon.index');
Route::get('/pokemon/{id}', [PokemonController::class, 'show'])->name('pokemon.show');
Route::get('/search', [PokemonController::class, 'search'])->name('pokemon.search');
Route::get('/type/{type}', [PokemonController::class, 'byType'])->name('pokemon.byType');