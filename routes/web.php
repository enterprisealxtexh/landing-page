<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing-kit::home');
})->name('landing-kit.home');
