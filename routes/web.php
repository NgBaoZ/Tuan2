<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QuizController;

Route::view('/', 'auth.login')->name('login');
Route::view('/login', 'auth.login')->name('login');
Route::view('/register', 'auth.register')->name('register');
Route::view('/index', 'quiz.index')->name('index');
Route::view('/quiz', 'quiz.r_quiz')->name('r_quiz');

Route::get('/quiz', [QuizController::class, 'showQuiz'])->name('quiz');
// Thêm route mới cho r_quiz
Route::get('/r_quiz', [QuizController::class, 'showQuiz'])->name('r_quiz');
Route::post('/r_quiz/submit', [QuizController::class, 'submitQuiz'])->name('r_quiz.submit');
Route::get('/quiz/result', [QuizController::class, 'showResult'])->name('quiz.result');