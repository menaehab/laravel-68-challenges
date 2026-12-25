<?php

use App\Http\Controllers\LessonController;
use App\Http\Controllers\TutorController;
use Illuminate\Support\Facades\Route;

Route::post('/tutors', [TutorController::class, 'store']);
Route::put('/tutors/{tutor}', [TutorController::class, 'update']);
Route::post('/tutors/{tutor}/lessons', [LessonController::class, 'store']);
