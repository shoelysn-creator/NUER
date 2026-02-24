<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

// Show all students
Route::get('/students', [StudentController::class, 'index'])->name('students.index');

// Show create student form
Route::get('/students/create', [StudentController::class, 'create'])->name('students.create');

// Store a new student
Route::post('/students', [StudentController::class, 'store'])->name('students.store');

// Show edit student form
Route::get('/students/{index}/edit', [StudentController::class, 'edit'])->name('students.edit');

// Update student
Route::post('/students/{index}/update', [StudentController::class, 'update'])->name('students.update');

// Delete student
Route::post('/students/{index}/delete', [StudentController::class, 'destroy'])->name('students.destroy');   