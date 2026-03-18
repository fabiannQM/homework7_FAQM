<?php

use App\Http\Controllers\EvaluableActivityController;
use App\Http\Controllers\SubjectController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('subjects.index');
});

Route::resource('subjects', SubjectController::class);
Route::resource('subjects.evaluables', EvaluableActivityController::class)->shallow()->only(['store', 'edit', 'update', 'destroy']);
