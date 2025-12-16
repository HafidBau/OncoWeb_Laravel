<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PostController; // Controlador
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Página de inicio: Redirigir al blog
Route::get('/', function () {
    return redirect()->route('blog.index');
});

// --- TUS RUTAS DEL BLOG ---
Route::get('/blog', [PostController::class, 'index'])->name('blog.index');
//Si el sistema busca 'dashboard', lo mandamos al blog
Route::get('/dashboard', function () {
    return redirect()->route('blog.index');
})->name('dashboard');

// Rutas protegidas (Solo si iniciaste sesión)
Route::middleware('auth')->group(function () {
    Route::get('/crear', [PostController::class, 'create'])->name('posts.create'); // Nueva ruta para el formulario
    Route::post('/guardar', [PostController::class, 'store'])->name('posts.store'); // Nueva ruta para guardar el post
    Route::delete('/borrar/{post}', [PostController::class, 'destroy'])->name('posts.destroy'); // Ruta para borrar un post
    
    // Rutas de perfil (Vienen con Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Rutas de autenticación (Login, Registro, etc.)
require __DIR__.'/auth.php';