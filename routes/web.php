<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Auth::routes();

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', App\Http\Controllers\DashboardController::class)->name('dashboard');
    Route::resource('/domains', App\Http\Controllers\DomainController::class)->only(['store', 'destroy', 'update', 'edit']);
    Route::get('/plans', [App\Http\Controllers\PlanUserController::class, 'index'])->name('plans.index');
    Route::post('/plans', [App\Http\Controllers\PlanUserController::class, 'updatePlan'])->name('plans.updatePlan');

    Route::middleware('admin')->group(function () {
        Route::get('/users', [App\Http\Controllers\Admin\UserController::class, 'index'])->name('admin.users.index');
    });

});

Route::fallback(function () {
    abort(404);
});
