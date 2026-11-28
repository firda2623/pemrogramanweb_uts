<?php

use App\Http\Controllers\MemberController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MemberController::class, 'index'])->name('home');
Route::view('/features', 'pages.features')->name('features');
Route::view('/about', 'pages.about')->name('about');
Route::resource('members', MemberController::class);
