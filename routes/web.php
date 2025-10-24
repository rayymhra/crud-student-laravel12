<?php

use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('students.index');
});

Route::resource('students', StudentController::class);

// Additional routes for soft delete
Route::get('students/trashed', [StudentController::class, 'trashed'])
    ->name('students.trashed');
Route::get('students/restore/{id}', [StudentController::class, 'restore'])
    ->name('students.restore');
Route::delete('students/force-delete/{id}', [StudentController::class, 'forceDelete'])
    ->name('students.force-delete');
