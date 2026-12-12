<?php

use Illuminate\Support\Facades\Route;

// Halaman Login SIAKAD
Route::get('/', function () {
    return view('login');
});
