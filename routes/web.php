<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
//middleware
use App\Http\Middleware\isUser;
use App\Http\Middleware\isAdmin;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('welcome');
});


//user route
//group routes that only user can access
Route::middleware(['auth', IsUser::class])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});

//admin dashboard
Route::prefix('admin')->middleware(['auth', isAdmin::class])->group(function () {
    //admin.logout
    Route::get('/logout', function () {
        Auth::logout();
        return redirect('/')->with('message', 'Logged out successfully');
    })->name('admin.logout');

    Route::get('/dashboard', function () {
        return view('admin.index');
    })->name('admin.dashboard');
});
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
