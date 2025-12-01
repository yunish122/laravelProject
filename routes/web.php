<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.homepage');
});

Route::get('/homepage',function(){
    return view('pages.homepage');
})->name('homepage');

Route::get('/profile',function(){
    return view('pages.profilepage');
})->name('profile');

Route::get('/settings',function(){
    return view('pages.settings');
})->name('settings');