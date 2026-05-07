<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');

Route::prefix('user')->name('user.')->group(function () {
    Route::get('/login', [UserController::class, 'login'])->name('login');
    Route::post('/login', [UserController::class, 'login_demo'])->name('login.submit');
    Route::get('/signup', [UserController::class, 'signup'])->name('signup');
    Route::post('/signup', [UserController::class, 'signup_demo'])->name('signup.submit');
    Route::post('/logout', [UserController::class, 'logout'])->name('logout');

    Route::middleware(['auth', 'role:student'])->group(function () {
        Route::get('/dashboard', [QuizController::class, 'user_quizzes'])->name('dashboard');
        Route::get('/quizzes', [QuizController::class, 'user_quizzes'])->name('quizzes');
        Route::get('/profile', [QuizController::class, 'user_profile'])->name('profile');
        Route::get('/quiz/{quiz_id}/attempt', [QuizController::class, 'attempt_quiz'])->name('quiz.attempt');
        Route::post('/quiz/{quiz_id}/attempt', [QuizController::class, 'submit_quiz'])->name('quiz.submit');
        Route::get('/attempts/{attempt}', [QuizController::class, 'show_attempt_result'])->name('attempts.show');
    });
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::view('/login', 'admin_login')->name('login');
    Route::post('/login', [AdminController::class, 'admin_login'])->name('login.submit');
    Route::post('/logout', [AdminController::class, 'logout'])->name('logout');

    Route::middleware(['auth', 'role:admin'])->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/users', [AdminController::class, 'users'])->name('users');
        Route::view('/create_quiz', 'admin_create_quiz')->name('quiz.create');
        Route::post('/create_quiz', [QuizController::class, 'create_quiz'])->name('quiz.store');
        Route::get('/quizzes', [QuizController::class, 'get_quizzes'])->name('quizzes');
        Route::get('/quiz/{quiz_id}/edit', [QuizController::class, 'edit_quiz'])->name('quiz.edit');
        Route::patch('/quiz/{quiz_id}/edit', [QuizController::class, 'update_quiz'])->name('quiz.update');
        Route::patch('/quiz/{quiz_id}/status', [QuizController::class, 'update_status'])->name('quiz.status');
        Route::delete('/quiz/{quiz_id}/delete', [QuizController::class, 'delete_quiz'])->name('quiz.delete');
        Route::get('/quiz/{quiz_id}/add_questions', [QuestionController::class, 'create_questions'])->name('quiz.questions.create');
        Route::post('/quiz/{quiz_id}/add_questions', [QuestionController::class, 'store_questions'])->name('quiz.questions.store');
        Route::get('/quiz/{quiz_id}/questions', [QuestionController::class, 'get_questions'])->name('quiz.questions');
        Route::get('/quiz/{quiz_id}/results', [QuizController::class, 'quiz_results'])->name('quiz.results');
        Route::get('/quiz/{quiz_id}/results/export', [QuizController::class, 'export_quiz_results'])->name('quiz.results.export');
        Route::get('/question/{question_id}/edit', [QuestionController::class, 'edit_question'])->name('question.edit');
        Route::post('/question/{question_id}/edit', [QuestionController::class, 'update_question'])->name('question.update');
        Route::delete('/question/{question_id}/delete', [QuestionController::class, 'delete_question'])->name('question.delete');
    });
});
