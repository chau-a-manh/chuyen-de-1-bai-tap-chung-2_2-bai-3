<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\EnrollmentController;

Route::get('/', [EnrollmentController::class, 'index'])->name('enrollments.index');

// Routes thêm Data (Sinh viên, Môn học)
Route::get('/create-data', [EnrollmentController::class, 'createData'])->name('enrollments.create_data');
Route::post('/store-student', [EnrollmentController::class, 'storeStudent'])->name('enrollments.store_student');
Route::post('/store-course', [EnrollmentController::class, 'storeCourse'])->name('enrollments.store_course');

// Routes đăng ký môn học
Route::get('/create', [EnrollmentController::class, 'createEnrollment'])->name('enrollments.create');
Route::post('/store', [EnrollmentController::class, 'storeEnrollment'])->name('enrollments.store');
