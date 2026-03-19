<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hello', function () {
    return view('hello');
});

Route::get('/majors/dti', function () {
    return view('majors.dti');
});

Route::get('/product/toys', function () {
    return view('product.toys.page');
});

Route::get('/product/gifts', function () {
    return view('product.gifts.page');
});
