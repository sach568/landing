<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\FormSubmissionApiController;

Route::apiResource('form-submissions', FormSubmissionApiController::class);