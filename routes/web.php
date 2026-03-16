<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\ActivityController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('subjects', SubjectController::class);

Route::get('activities/create', [ActivityController::class, 'create'])->name('activities.create');
Route::post('activities/store', [ActivityController::class, 'store'])->name('activities.store');
Route::get('activities/{id}/edit', [ActivityController::class, 'edit'])->name('activities.edit');
Route::put('activities/{id}', [ActivityController::class, 'update'])->name('activities.update');
Route::delete('activities/{id}', [ActivityController::class, 'destroy'])->name('activities.destroy');
