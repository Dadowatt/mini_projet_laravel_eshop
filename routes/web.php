<?php

use App\Http\Controllers\CategorieController;
use App\Http\Controllers\ProduitController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::resource('categories', CategorieController::class)->parameters([
    'categories'=> 'categorie'
]);
Route::resource('produits', ProduitController::class);
