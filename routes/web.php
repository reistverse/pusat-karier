<?php
use App\Http\Controllers\{AdminController, AuthController, PublicController};
use App\Http\Middleware\EnsureModuleAccess;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'home'])->name('home');
Route::view('/login', 'login')->middleware('guest')->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', EnsureModuleAccess::class])->prefix('admin/{module}')->name('admin.')
    ->controller(AdminController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'form')->name('create');
        Route::post('/', 'save')->name('store');
        Route::get('/{id}/edit', 'form')->whereNumber('id')->name('edit');
        Route::put('/{id}', 'save')->whereNumber('id')->name('update');
        Route::delete('/{id}', 'destroy')->whereNumber('id')->name('destroy');
    });

Route::get('/{page}', [PublicController::class, 'list'])->whereIn('page', ['berita', 'pengumuman', 'lowongan', 'alumni'])->name('list');
Route::get('/{page}/{slug}', [PublicController::class, 'show'])->whereIn('page', ['berita', 'pengumuman', 'lowongan'])->name('show');
