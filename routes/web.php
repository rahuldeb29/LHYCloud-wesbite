<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'pages.home')->name('home');

Route::view('/pricing', 'pages.pricing')->name('pricing');

Route::get('/products/{slug}', function (string $slug) {
    $page = config("lhycloud_pages.products.$slug") ?? abort(404);

    return view('pages.product', ['page' => $page, 'slug' => $slug]);
})->whereIn('slug', array_keys(config('lhycloud_pages.products')))->name('product');

Route::get('/solutions/{slug}', function (string $slug) {
    $page = config("lhycloud_pages.solutions.$slug") ?? abort(404);

    return view('pages.solution', ['page' => $page, 'slug' => $slug]);
})->whereIn('slug', array_keys(config('lhycloud_pages.solutions')))->name('solution');
