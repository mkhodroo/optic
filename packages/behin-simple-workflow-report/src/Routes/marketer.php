<?php

use Behin\SimpleWorkflowReport\Controllers\Core\MarketersController;
use BehinInit\App\Http\Middleware\Access;
use Illuminate\Support\Facades\Route;

Route::name('marketers.')->prefix('marketers')->middleware(['web', 'auth'])->group(function () {
    Route::get('index', [MarketersController::class, 'index'])
        ->middleware(Access::class . ':گزارش بازاریابان')
        ->name('index');
    Route::post('store', [MarketersController::class, 'store'])
        ->middleware(Access::class . ':ثبت بازاریاب')
        ->name('store');
    Route::put('update/{marketer}', [MarketersController::class, 'update'])
        ->middleware(Access::class . ':ویرایش بازاریاب')
        ->name('update');
    Route::delete('delete/{marketer}', [MarketersController::class, 'destroy'])
        ->middleware(Access::class . ':حذف بازاریاب')
        ->name('destroy');
});
