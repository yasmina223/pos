<?php

use App\Http\Controllers\Dashboard\ClientController;
use App\Http\Controllers\Dashboard\CategoryController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Dashboard\UserController;
use App\Http\Controllers\Dashboard\ProductController;
use App\Http\Controllers\Dashboard\Client\OrderController;
use App\Http\Controllers\Dashboard\OrdeerController;
use App\Models\Client;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use Illuminate\Support\Facades\Route;
use SebastianBergmann\CodeCoverage\Report\Html\Dashboard;

Route::group(
    [
        'prefix' => LaravelLocalization::setLocale(),
        'middleware' => [ 'localeSessionRedirect', 'localizationRedirect', 'localeViewPath' ]],function(){

            // Route::get('/login',[\App\Http\Controllers\Auth\LoginController::class,'showLoginForm'])->name('login');
            Route::prefix('dashboard')->name('dashboard.')->middleware(['auth'])->group(function(){


            Route::get('/',[DashboardController::class,'index'])->name('welcome');

            Route::resource('users',UserController::class);
            Route::resource('categories',CategoryController::class);
            Route::resource('products',ProductController::class);
            Route::resource('clients',ClientController::class);
            Route::resource('clients.orders',OrderController::class);
            Route::resource('orders',OrdeerController::class);
            Route::get('orders/{order}/products',[OrdeerController::class,'products'])->name('orders.products');

     });


    });
