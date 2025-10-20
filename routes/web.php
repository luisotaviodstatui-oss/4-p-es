<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProdutoController;

Route::get('/', function () {
    return view('welcome');
});


Route::post('/salvar/produto',[ProdutoController::class,'cadastraproduto'])->name('formulario_noticia_salvar');

Route::get('/cadastraproduto',[ProdutoController::class,'cadastraproduto'])->name('produto');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/principal', function () {
    return view('pagina_principal');
})->middleware(['auth', 'verified'])->name('pagina_principal');


require __DIR__.'/auth.php';
