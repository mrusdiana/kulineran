<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\RecipeController;
use Illuminate\Support\Facades\Route;

Route::get('/register', [AuthController::class,  'showRegister'])->name('register');
Route::post('/register', [AuthController::class,  'register']);
Route::get('/login', [AuthController::class,  'showLogin'])->name('login');
Route::post('/login', [AuthController::class,  'login']);
Route::get('/', [RecipeController::class, 'index'])->name('recipes.index');

Route::middleware('auth')->group(function() {
    Route::get('/recipes/create', [RecipeController::class, 'create'])->name('recipes.create');
    Route::post('/recipes', [RecipeController::class, 'store'])->name('recipes.store');
    Route::get('/recipes/{recipe}/edit', [RecipeController::class, 'edit'])->name('recipes.edit');
    Route::put('/recipes/{recipe}', [RecipeController::class, 'update'])->name('recipes.update');
    Route::delete('/recipes/{recipe}', [RecipeController::class, 'destroy'])->name('recipes.delete');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

Route::get('/recipes/{recipe}', [RecipeController::class, 'show'])->name('recipes.show');