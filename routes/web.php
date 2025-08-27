<?php

use App\Http\Controllers\fontendController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::controller(fontendController::class)->group(function(){
    Route::get('/', 'index')->name('home');
    Route::get('/about', 'about')->name('about');
    Route::get('/category', 'category')->name('category');
    Route::get('/category-create', 'create')->name('category.add');
    Route::post('/category-store', 'storeCategory')->name('category.store');
    Route::get('/category/{category}/edit', 'edit')->name('category.edit');
    Route::post('/category/{category}/update', 'update')->name('category.update');
});
