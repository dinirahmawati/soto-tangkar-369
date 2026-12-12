<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminMenuController;
use App\Http\Controllers\AdminArtikelController;
use App\Http\Controllers\ArtikelController;


Route::get('/', function () {
    return view('index');
});
Route::get('/profil', function () {
    return view('profil');
});
Route::get('/tentang', function () {
    return view('tentang');
});
Route::get('/menu', [MenuController::class, 'index'])
->name('menu.index');

Route::get('/artikel', [ArtikelController::class, 'index'])
    ->name('artikel.index');

Route::get('/artikel/{slug}', [ArtikelController::class, 'show'])
    ->name('artikel.show');

route::get('/cabang', function () {
    return view('cabang');
});
Route::get('/kontak', function () {
    return view('kontak');
});
// LOGIN ADMIN
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])
    ->name('admin.login');

Route::post('/admin/login', [AdminAuthController::class, 'login'])
    ->name('admin.login.process');

// DASHBOARD ADMIN
Route::middleware('admin')->prefix('admin')->group(function () {

    Route::get('/dashboard', [AdminAuthController::class, 'dashboard'])
        ->name('admin.dashboard');

    Route::post('/logout', [AdminAuthController::class, 'logout'])
        ->name('admin.logout');

});
Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {

    Route::get('/menus', [AdminMenuController::class, 'index'])
        ->name('menus.index');

    Route::get('/menus/create', [AdminMenuController::class, 'create'])
        ->name('menus.create');

    Route::post('/menus', [AdminMenuController::class, 'store'])
        ->name('menus.store');

    Route::get('/menus/{id}/edit', [AdminMenuController::class, 'edit'])
        ->name('menus.edit');

    Route::put('/menus/{id}', [AdminMenuController::class, 'update'])
        ->name('menus.update');

    Route::delete('/menus/{id}', [AdminMenuController::class, 'destroy'])
        ->name('menus.destroy');

Route::get('/menus/pdf', [AdminMenuController::class, 'pdf'])
    ->name('menus.pdf');

    Route::get('/artikels', [AdminArtikelController::class, 'index'])
    ->name('artikels.index');

Route::get('/artikels/create', [AdminArtikelController::class, 'create'])
    ->name('artikels.create');

Route::post('/artikels', [AdminArtikelController::class, 'store'])
    ->name('artikels.store');

Route::get('/artikels/{id}/edit', [AdminArtikelController::class, 'edit'])
    ->name('artikels.edit');

Route::put('/artikels/{id}', [AdminArtikelController::class, 'update'])
    ->name('artikels.update');

Route::delete('/artikels/{id}', [AdminArtikelController::class, 'destroy'])
    ->name('artikels.destroy');
});