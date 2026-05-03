<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('shopix');
});

Route::get('/header', function () {
    return view('header.header');
});

