<?php

use App\Http\Controllers\Web\Admin\DashboardController;
use App\Http\Controllers\Web\Admin\DayOffController;
use App\Http\Controllers\Web\Admin\ServiceController;
use App\Http\Controllers\Web\Admin\SpecialistController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('services', ServiceController::class)->except('show');

        Route::get('specialists', [SpecialistController::class, 'index'])->name('specialists.index');
        Route::get('specialists/{specialist}', [SpecialistController::class, 'show'])->name('specialists.show');

        Route::get('days-off', [DayOffController::class, 'index'])->name('days-off.index');
        Route::post('days-off', [DayOffController::class, 'store'])->name('days-off.store');
        Route::delete('days-off/{dayOff}', [DayOffController::class, 'destroy'])->name('days-off.destroy');
    });
