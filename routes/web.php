<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LearningController;
use App\Http\Controllers\QuizController;

Route::get('/', [HomeController::class, 'index']);
Route::get('/select/{type}', [LearningController::class, 'select']);
Route::get('/learn/{type}', [LearningController::class, 'learn']);

Route::get('/quiz/{type}', [QuizController::class, 'index']);
Route::post('/quiz/{type}/result', [QuizController::class, 'result'])->name('quiz.result');

Route::get('/quiz/{type}/typing', [QuizController::class, 'typing']);
Route::post('/quiz/{type}/typing/result', [QuizController::class, 'typingResult'])->name('quiz.typing.result');

Route::get('/quiz/{type}/race', [QuizController::class, 'race']);
Route::post('/quiz/{type}/race/result', [QuizController::class, 'raceResult'])->name('quiz.race.result');