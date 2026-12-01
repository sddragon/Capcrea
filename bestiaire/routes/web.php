<?php

use App\Http\Controllers\CreatureController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('accueil', ['titre' => 'Le Bestiaire']);
})->name('accueil');

// 7 routes : index, create, store, show, edit, update, destroy
Route::resource('creatures', CreatureController::class);
