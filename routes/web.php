<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JobController;
use Illuminate\Support\Facades\Session;

Route::get('/', [JobController::class, 'index'])->name('jobs.index');
Route::post('job/store', [JobController::class, 'store'])->name('jobs.store');
Route::put('job/{job}', [JobController::class, 'update'])->name('jobs.update');
Route::delete('job/{job}', [JobController::class, 'destroy'])->name('jobs.delete');

Route::get('change-lang/{lang}', function ($lang) {
    Session::put('locale', $lang);
    return redirect()->back();
})->name('change-language');