<?php

use Behin\SimpleWorkflowReport\Controllers\Core\MarketersController;
use BehinInit\App\Http\Middleware\Access;
use Illuminate\Support\Facades\Route;

Route::name('marketers.')->prefix('marketers')->middleware(['web', 'auth'])->group(function () {
    Route::get('index', [MarketersController::class, 'index'])
        ->middleware(Access::class . ':گزارش بازاریابان')
        ->name('index');
    Route::post('marketers', [MarketersController::class, 'store'])
        ->middleware(Access::class . ':ثبت بازاریاب')
        ->name('store');
});
