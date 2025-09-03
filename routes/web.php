<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// membuat route home dan laravel
Route::get('/home', function () {
    return view('home');
});
Route::get('/laravel', function () {
    return view('laravel');
});
