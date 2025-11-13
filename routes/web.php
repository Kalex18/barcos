<?php
use App\Http\Controllers\boat\boatController;
use App\Http\Controllers\companyController;
use App\Http\Controllers\departamentController;
use App\Http\Controllers\loginController;
use App\Http\Controllers\menuController;
use App\Http\Controllers\userController;

use Illuminate\Support\Facades\Route;






Route::get('login', [loginController::class, 'index'])->name('login');
Route::group(['middleware' => 'auth'], function () {


    Route::get('/', function () {
        return view('livewire.index');
    });

    route::resource('users', userController::class);
    route::resource('companies', companyController::class);
    route::resource('menus', menuController::class);

    route::resource('boats', boatController::class);
    route::resource('departaments', departamentController::class);

});







