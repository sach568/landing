<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FormSubmissionController;

// Landing page route
Route::get('/', [FormSubmissionController::class, 'create'])->name('home');

// Form submission route
Route::post('/submit-form', [FormSubmissionController::class, 'store'])->name('submit.form');

// Dashboard routes
Route::get('/dashboard', [FormSubmissionController::class, 'index'])->name('dashboard');
Route::get('/submissions/{formSubmission}/edit', [FormSubmissionController::class, 'edit'])->name('submissions.edit');
Route::put('/submissions/{formSubmission}', [FormSubmissionController::class, 'update'])->name('submissions.update');
Route::delete('/submissions/{formSubmission}', [FormSubmissionController::class, 'destroy'])->name('submissions.destroy');