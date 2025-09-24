<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ModulesController;

Route::get('/', [ModulesController::class, 'index'])->name('login');


Route::prefix('registration')->group(function () {
    Route::get('/', [ModulesController::class, 'registration'])->name('registration');
    Route::get('/individual', [ModulesController::class, 'individual_registration'])->name('individual-registration');
    Route::get('/authorized', [ModulesController::class, 'authorized_registration'])->name('authorized-registration');
    Route::get('/company', [ModulesController::class, 'company_registration'])->name('company-registration');
}); 
Route::get('/dashboard', [ModulesController::class, 'dashboard'])->name('dashboard');
Route::prefix('application')->group(function () {
    Route::get('/tc', [ModulesController::class, 'tc_application'])->name('tc-application');
    Route::get('/accepted', [ModulesController::class, 'accepted_application'])->name('accepted-application');
    Route::get('/on-going', [ModulesController::class, 'on_going_application'])->name('on-going-application');
    Route::get('/pending', [ModulesController::class, 'pending_application'])->name('pending-application');
    Route::get('/cancelled', [ModulesController::class, 'cancelled_application'])->name('cancelled-application');
});