
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserLoginController;
use App\Http\Controllers\UserRegisterController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\UserLogoutController;
use App\Http\Controllers\UserPostController;
use App\Http\Middleware\AuthMiddleware;

// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/', [UserLoginController::class, 'index'])
        ->name('login.index');

    Route::post('/login/auth', [UserLoginController::class, 'auth'])
        ->name('login.auth');

    Route::get('/register', [UserRegisterController::class, 'index'])
        ->name('register.index');

    Route::post('/store', [UserRegisterController::class, 'store'])
        ->name('register.store');
});

// Protected routes
Route::middleware(AuthMiddleware::class)->group(function () {

    Route::get('/dashboard', [UserDashboardController::class, 'index'])
        ->name('dashboard.index');

    Route::post('/logout', [UserLogoutController::class, 'destroy'])
        ->name('logout.destroy');

    // Post management
    Route::get('/create/post', [UserPostController::class, 'create'])
        ->name('post.create');

    Route::post('/store/post', [UserPostController::class, 'store'])
        ->name('post.store');

    Route::get('/edit/post/{id}', [UserPostController::class, 'edit'])
        ->name('post.edit');

    Route::put('/update/post/{id}', [UserPostController::class, 'update'])
        ->name('post.update');

    Route::delete('/delete/post/{id}', [UserPostController::class, 'destroy'])
        ->name('post.destroy');

    // Location dropdown AJAX routes
    Route::get('/get-states/{id}', [UserRegisterController::class, 'getState'])
        ->name('get.state');

    Route::get('/get-city/{id}', [UserRegisterController::class, 'getCity'])
        ->name('get.city');
});
