<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// halaman awal
Route::get('/', function () {
    return redirect('/login');
});

// auth bawaan laravel (login, register, logout)
Auth::routes();

// semua halaman admin harus login
Route::middleware(['auth'])->group(function () {

    // dashboard
    Route::get('/dashboard', 'DashboardController@index')->name('dashboard');

    // CRUD
    Route::resource('perusahaan', 'PerusahaanController');
    Route::resource('membership-type', 'MembershipTypeController');
    Route::resource('member', 'MemberController');
    Route::resource('user', 'UserController');

    // PRINT PDF (WAJIB DI ATAS resource member BIAR GA KEBACA SEBAGAI {id})
    Route::get('member/print', 'MemberController@print')->name('member.print');
});
Auth::routes();

Route::get('/home', 'HomeController@index')->name('home');
