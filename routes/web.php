<?php

use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });



Route::get('/', function () {
    return view('student.create');
});

Route::get('/student/create',[StudentController::class,'create'])->name('student.create');

Route::post('/student/store',[StudentController::class,'store'])->name('student.store');
Route::get('/student/show',[StudentController::class,'show'])->name('student.show');
Route::get('/student/{student}',[StudentController::class,'viewStudent'])->name('student.viewDetails');
Route::get('/student/edit/{student}',[StudentController::class,'editStudent'])->name('student.editDetails');
Route::put('/student/update/{student}',[StudentController::class,'updateStudent'])->name('student.updateDetails');
Route::delete('/student/delete/{student}',[StudentController::class,'destroy'])->name('student.delete');