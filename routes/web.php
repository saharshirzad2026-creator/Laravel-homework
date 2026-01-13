<?php

use App\Http\Controllers\StudentsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get("addData",[StudentsController::class, 'addData']);
Route::get("fetchData",[StudentsController::class, 'fetchData']);
Route::get("update", [StudentsController::class, 'update']);
Route::get("delete", [StudentsController::class, 'delete']);
Route::prefix('student')->controller(StudentsController::class)->group(function(){
    Route::get('/', 'fetchStudents');
    Route::view('add', 'Student.add');
    Route::post('create', 'create');
    Route::get("update/{id}", 'update');
    Route::put('edit/{id}', 'Edit');
    Route::delete('delete/{id}', 'destroy');
});

