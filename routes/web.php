<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// halaman awal
Route::get('/', function () {
    return redirect('/login');
});

// AUTH bawaan laravel (login, register, logout)
Auth::routes();

// redirect home ke dashboard
Route::get('/home', function () {
    return redirect()->route('dashboard');
})->middleware('auth')->name('home');


// ===============================
// SEMUA HARUS LOGIN
// ===============================
Route::middleware(['auth'])->group(function () {

    // Dashboard (admin & staff boleh akses)
    Route::get('/dashboard', 'DashboardController@index')
        ->name('dashboard');

    // ===============================
    // KHUSUS ADMIN
    // ===============================
    Route::middleware(['role:admin'])->group(function () {

        // PRINT PDF
        Route::get('member/print', 'MemberController@print')
            ->name('member.print');

        // CRUD
        Route::resource('perusahaan', 'PerusahaanController');
        Route::resource('membership-type', 'MembershipTypeController');
        Route::resource('member', 'MemberController');
        Route::resource('user', 'UserController');
    });

});