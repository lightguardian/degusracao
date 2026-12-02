<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FoodController;
use App\Http\Controllers\PetController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::redirect('/', '/dashboard');

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->name('register.store');
    Route::get('/login', [LoginController::class, 'login'])->name('login');
    Route::post('/login', [LoginController::class, 'authenticate'])->name('authenticate');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    /* USUÁRIO */

    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::controller(UserController::class)->group(function () {
        Route::prefix('/minha-conta/')->group(function () {
            Route::get('/editar/', 'edit')->name('users.edit');
            Route::put('/', 'update')->name('users.update');
            Route::delete('/', 'destroy')->name('users.destroy');
        });
    });


    /*     
        Group laravel exemplo:

        Route::controller(OrderController::class)->group(function () {
            Route::get('/orders/{id}', 'show');
            Route::post('/orders', 'store');
        }); 
    */
        
    /* PETS */

    Route::controller(PetController::class)->group(function () {
        Route::prefix('/meus-pets/')->group(function () {
            Route::get('/', 'index')->name('pets.index');
            Route::get('/cadastrar', 'create')->name('pets.create');
            Route::post('/', 'store')->name('pets.store');
            Route::get('/{pet}', 'show')->name('pets.show')->whereNumber('pet');
            Route::get('/editar/{pet}', 'edit')->name('pets.edit')->whereNumber('pet');
            Route::put('{pet}', 'update')->name('pets.update')->whereNumber('pet');
            Route::delete('{pet}', 'destroy')->name('pets.destroy')->whereNumber('pet');
        });
    });

    /* AVALIAÇÕES */

    Route::controller(ReviewController::class)->group(function () {
        Route::prefix('/avaliacoes/')->group(function () {
            Route::get('/', 'index')->name('reviews.index');
            Route::get('/comidas/{food?}', 'foodReviews')->name('reviews.food-reviews');
            Route::get('/cadastrar', 'create')->name('reviews.create');
            Route::post('/', 'store')->name('reviews.store');
            Route::get('/{review}', 'show')->name('reviews.show')->whereNumber('review');
            Route::get('/editar/{review}', 'edit')->name('reviews.edit')->whereNumber('review');
            Route::put('{review}', 'update')->name('reviews.update')->whereNumber('review');
            Route::delete('{review}', 'destroy')->name('reviews.destroy')->whereNumber('review');
        });
    });

    /* COMIDAS */

    Route::controller(FoodController::class)->group(function () {
        Route::prefix('/food/')->group(function () {
            Route::get('/', 'index')->name('foods.index');
            Route::get('/cadastrar', 'create')->name('foods.create');
            Route::post('/', 'store')->name('foods.store');
            Route::get('/{food}', 'show')->name('foods.show')->whereNumber('food');
            Route::get('/editar/{food}', 'edit')->name('foods.edit')->whereNumber('food');
            Route::put('{food}', 'update')->name('foods.update')->whereNumber('food');
            Route::delete('{food}', 'destroy')->name('foods.destroy')->whereNumber('food');
        });
    });

});