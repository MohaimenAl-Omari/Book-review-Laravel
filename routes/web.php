<?php

use App\Http\Controllers\BookControllr;
use App\Http\Controllers\ReviewControllr;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('books.index');
});

Route::resource('books' , BookControllr::class)->only(['index' ,'show']);


Route::resource('books.reviews', ReviewControllr::class)
    ->scoped(['review' => 'book'])
    ->only(['create', 'store']);