
<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\RegisteredUserController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');

    Route::post('register/step-1', [RegisteredUserController::class, 'storeStep1'])->name('register.step1');
    Route::get('register/step-2', [RegisteredUserController::class, 'step2'])->name('register.step2');
    Route::post('register/step-2', [RegisteredUserController::class, 'storeStep2'])->name('register.step2.store');

    Route::get('register/step-3', [RegisteredUserController::class, 'step3'])->name('register.step3');
    Route::post('register/step-3', [RegisteredUserController::class, 'storeStep3'])->name('register.step3.store');

    Route::get('register/step-4', [RegisteredUserController::class, 'step4'])->name('register.step4');
    Route::post('register/step-4', [RegisteredUserController::class, 'storeStep4'])->name('register.step4.store');

    Route::get('register/step-5', [RegisteredUserController::class, 'step5'])->name('register.step5');
    Route::post('register', [RegisteredUserController::class, 'store'])->name('register.store');

    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);


});

Route::middleware('auth')->group(function () {

    Route::put('password', [PasswordController::class, 'update'])
        ->name('password.update');

    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');
});
