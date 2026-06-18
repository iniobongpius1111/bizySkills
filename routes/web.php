<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EnrollmentController;
Route::view('/', 'enrollment.index')->name('home');
Route::get('/enrollment',[EnrollmentController::class,'create'])->name('enrollment.create');
Route::post('/enrollment',[EnrollmentController::class,'store'])->name('enrollment.store');
Route::view('/success','enrollment.success')->name('enrollment.success');
