<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::get('/', function () {
    return redirect()->route('student.index');
});

Route::resource('student', StudentController::class);
Route::get('/student/{student}/detail', [StudentController::class, 'show'])->name('student.show');
