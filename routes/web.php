<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PagesRender\PageController;
use App\Http\Controllers\AuthController;

// Route::get('/', function () {
//     return view('landing-page');
// })->name('index');

Route::controller(PageController::class)->group(function(){
    Route::get('/', 'renderIndex')->name('index');
    Route::get('/formulario/donaciones', 'renderFormularioDonaciones')->name('formulario/donaciones');
    Route::get('/login', 'renderLogin')->name('login');
    Route::get('/dashboard', 'renderDashboard')->name('dashboard');
});

Route::post('/login', [AuthController::class, 'login'])->name('loginForm');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');





