<?php

use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('clientes', 'clientes')
    ->middleware(['auth', 'verified'])
    ->name('clientes');

Route::get('clientes/{cliente}', function (App\Models\Cliente $cliente) {
    return view('clientes.show', compact('cliente'));
})->middleware(['auth', 'verified'])->name('clientes.show');

Route::view('trabajadores', 'trabajadores')
    ->middleware(['auth', 'verified'])
    ->name('trabajadores');

Route::get('trabajadores/{trabajador}', function (App\Models\TrabajadorObra $trabajador) {
    return view('trabajadores.show', compact('trabajador'));
})->middleware(['auth', 'verified'])->name('trabajadores.show');

Route::view('vendedores', 'vendedores')
    ->middleware(['auth', 'verified'])
    ->name('vendedores');

Route::get('vendedores/{vendedor}', function (App\Models\Vendedor $vendedor) {
    return view('vendedores.show', compact('vendedor'));
})->middleware(['auth', 'verified'])->name('vendedores.show');

Route::view('proveedores', 'proveedores')
    ->middleware(['auth', 'verified'])
    ->name('proveedores');

Route::get('proveedores/{proveedor}', function (App\Models\Proveedor $proveedor) {
    return view('proveedores.show', compact('proveedor'));
})->middleware(['auth', 'verified'])->name('proveedores.show');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__.'/auth.php';
