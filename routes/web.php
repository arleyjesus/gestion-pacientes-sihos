<?php

use Illuminate\Support\Facades\Route;

// Le decimos a Laravel que cuando alguien entre a la página principal (/), 
// muestre nuestro archivo pacientes.blade.php en lugar del 'welcome'
Route::get('/', function () {
    return view('pacientes');
});