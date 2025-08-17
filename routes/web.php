<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\DriveController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::name('user.')->middleware('guest:web')->group(function () {
    Route::get('/login', [UserController::class,  'loginPage'])->name('loginPage');
    Route::post('/login', [UserController::class, 'login'])->name('login');


    Route::get('/register', [UserController::class,  'registerPage'])->name('registerPage');
    Route::post('/register', [UserController::class, 'store'])->name('store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [UserController::class, 'logut'])->name('user.logout');


     Route::prefix('profile')->name('profile.')->group(function(){
        Route::get('', [UserController::class, 'show'])->name('show');
        Route::post('/name/{user}', [UserController::class, 'updateName'])->name('updateName');
        Route::post('/email/{user}', [UserController::class, 'updateEmail'])->name('updateEmail');
        Route::post('/password/{user}', [UserController::class, 'updatePassword'])->name('updatePassword');

    });


    Route::prefix('drive')->name('drive.')->group(function () {
        Route::get('', [DriveController::class, 'index'])->name('index');
        Route::get('personal-fils', [DriveController::class, 'personalFiles'])->name('personalFiles');
        Route::get('/create', [DriveController::class, 'create'])->name('create')->middleware('teacher');
        Route::get('/edit/{drive}', [DriveController::class, 'edit'])->name('edit')->middleware('teacher');
        Route::get('/destroy/{drive}', [DriveController::class, 'destroy'])->name('destroy')->middleware('teacher');
        Route::get('/show/{drive}', [DriveController::class, 'show'])->name('show');

        Route::post('/store', [DriveController::class, 'store'])->name('store')->middleware('teacher');
        Route::get('/destroy/{drive}', [DriveController::class, 'destroy'])->name('destroy')->middleware('teacher');
        Route::post('/update/{drive}', [DriveController::class, 'update'])->name('update')->middleware('teacher');
        Route::get('/destroy/{drive}', [DriveController::class, 'destroy'])->name('destroy')->middleware('teacher')->middleware('teacher');

        Route::get('/status/{drive}', [DriveController::class, 'status'])->name('status');
        Route::get('/download/{drive}', [DriveController::class, 'download'])->name('download');
    });
});

Route::prefix('admin')->name('admin.')->group(function(){
    Route::get('login',[AdminController::class,'loginPage'])->name('loginPage');
    Route::get('create',[AdminController::class,'create'])->name('create');

    Route::post('store',[AdminController::class,'store'])->name('store');
    Route::post('/login', [AdminController::class, 'login'])->name('login');

    Route::middleware('auth:admin')->group(function(){
         Route::post('logout', [UserController::class, 'logut'])->name('logout');
        Route::get('dashboard',[AdminController::class,'dashboard'])->name('dashboard');
        Route::get('users',[AdminController::class,'usersIndex'])->name('userslist');

    });
});
