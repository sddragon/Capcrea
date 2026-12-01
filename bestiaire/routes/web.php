<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CreatureController;

Route::get('/', function () {
    return view('accueil', ['titre' =>  'Le Bestiaire']);
})->name('accueil');


Route::get('/creatures', [App\Http\Controllers\CreatureController::class, 'index'])->name('creatures.index');
Route::get('/creatures/{creature}', [App\Http\Controllers\CreatureController::class, 'show'])->name('creatures.show');