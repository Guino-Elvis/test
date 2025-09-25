<?php

use App\Livewire\Page\Escaner;
use App\Livewire\Page\EscanerDetalle;
use App\Livewire\Page\Welcome;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    // Route::get('/dashboard', function () {
    //     return view('dashboard');
    // })->name('dashboard');

    Route::get('/dashboard', Welcome::class)->name('dashboard');
    Route::get('/escaner', Escaner::class)->name('escaner');
    Route::get('/escaner-detalle/{id}', EscanerDetalle::class)->name('escaner-detalle');
});
