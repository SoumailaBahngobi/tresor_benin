<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArtisteController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\OeuvreController;
// use App\Http\Controllers\CategoryController;

// use Illuminate\Support\Facades\Route;

Route::get('/', function () {return view('layouts.app');})->name('accueil.index');

// Routes pour les auteurs
Route::get('/artistes', [ArtisteController::class, 'index'])->name('artiste.index');
Route::get('/artistes/create', [ArtisteController::class, 'create'])->name('artiste.create');
Route::post('/artistes', [ArtisteController::class, 'store'])->name('artiste.store');
Route::get('/artistes/{artiste}', [ArtisteController::class, 'show'])->name('artiste.show');
Route::get('/artistes/{artiste}/edit', [ArtisteController::class, 'edit'])->name('artiste.edit');
Route::put('/artistes/{artiste}', [ArtisteController::class, 'update'])->name('artiste.update');
Route::delete('/artistes/{artiste}', [ArtisteController::class, 'destroy'])->name('artiste.destroy');


Route::get('/categories', [CategorieController::class, 'index'])->name('categorie.index');
Route::get('/categories/create', [CategorieController::class, 'create'])->name('categorie.create');
Route::post('/categories', [CategorieController::class, 'store'])->name('categorie.store');
Route::get('/categories/{categorie}', [CategorieController::class, 'show'])->name('categorie.show');
Route::get('/categories/{categorie}/edit', [CategorieController::class, 'edit'])->name('categorie.edit');
Route::put('/categories/{categorie}', [CategorieController::class, 'update'])->name('categorie.update');
Route::delete('/categories/{categorie}', [CategorieController::class, 'destroy'])->name('categorie.destroy');



Route::get('/oeuvre', [OeuvreController::class, 'index'])->name('oeuvre.index');
Route::get('/oeuvre/create', [OeuvreController::class, 'create'])->name('oeuvre.create');
Route::post('/oeuvre', [OeuvreController::class, 'store'])->name('oeuvre.store');
Route::get('/oeuvre/{oeuvre}', [OeuvreController::class, 'show'])->name('oeuvre.show');
Route::get('/oeuvre/{oeuvre}/edit', [OeuvreController::class, 'edit'])->name('oeuvre.edit');
Route::put('/oeuvre/{oeuvre}', [OeuvreController::class, 'update'])->name('oeuvre.update');
Route::delete('/oeuvre/{oeuvre}', [OeuvreController::class, 'destroy'])->name('oeuvre.destroy');
