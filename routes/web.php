<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\LessonContentController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| Profile
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Subjects
|--------------------------------------------------------------------------
*/

// Mọi user đăng nhập đều được xem danh sách và chi tiết Môn học
Route::middleware('auth')->group(function () {
    Route::get('/subjects', [SubjectController::class, 'index'])->name('subjects.index');
    Route::get('/subjects/{subject}', [SubjectController::class, 'show'])
        ->whereNumber('subject')
        ->name('subjects.show');
});

// Chỉ Teacher hoặc Admin được CRUD Môn học
Route::middleware(['auth', 'teacher'])->group(function () {
    Route::get('/subjects/create', [SubjectController::class, 'create'])->name('subjects.create');
    Route::post('/subjects', [SubjectController::class, 'store'])->name('subjects.store');
    Route::get('/subjects/{subject}/edit', [SubjectController::class, 'edit'])
        ->whereNumber('subject')
        ->name('subjects.edit');
    Route::put('/subjects/{subject}', [SubjectController::class, 'update'])
        ->whereNumber('subject')
        ->name('subjects.update');
    Route::delete('/subjects/{subject}', [SubjectController::class, 'destroy'])
        ->whereNumber('subject')
        ->name('subjects.destroy');
});

/*
|--------------------------------------------------------------------------
| Lessons
|--------------------------------------------------------------------------
*/

// Mọi user đăng nhập đều được xem danh sách và chi tiết Bài học
Route::middleware('auth')->group(function () {
    Route::get('/lessons', [LessonController::class, 'index'])->name('lessons.index');
    Route::get('/lessons/{lesson}', [LessonController::class, 'show'])
        ->whereNumber('lesson')
        ->name('lessons.show');
});

// Chỉ Teacher hoặc Admin được CRUD Bài học & Nội dung bài học
Route::middleware(['auth', 'teacher'])->group(function () {
    Route::get('/lessons/create', [LessonController::class, 'create'])->name('lessons.create');
    Route::post('/lessons', [LessonController::class, 'store'])->name('lessons.store');
    Route::get('/lessons/{lesson}/edit', [LessonController::class, 'edit'])
        ->whereNumber('lesson')
        ->name('lessons.edit');
    Route::put('/lessons/{lesson}', [LessonController::class, 'update'])
        ->whereNumber('lesson')
        ->name('lessons.update');
    Route::delete('/lessons/{lesson}', [LessonController::class, 'destroy'])
        ->whereNumber('lesson')
        ->name('lessons.destroy');

    // Lesson Contents CRUD
    Route::get('/lessons/{lesson}/contents/create', [LessonContentController::class, 'create'])
        ->whereNumber('lesson')
        ->name('lessons.contents.create');
    Route::post('/lessons/{lesson}/contents', [LessonContentController::class, 'store'])
        ->whereNumber('lesson')
        ->name('lessons.contents.store');
    Route::get('/lessons/{lesson}/contents/{content}/edit', [LessonContentController::class, 'edit'])
        ->whereNumber('lesson')
        ->whereNumber('content')
        ->name('lessons.contents.edit');
    Route::put('/lessons/{lesson}/contents/{content}', [LessonContentController::class, 'update'])
        ->whereNumber('lesson')
        ->whereNumber('content')
        ->name('lessons.contents.update');
    Route::delete('/lessons/{lesson}/contents/{content}', [LessonContentController::class, 'destroy'])
        ->whereNumber('lesson')
        ->whereNumber('content')
        ->name('lessons.contents.destroy');

    // Quizzes & Questions
    Route::resource('quizzes', \App\Http\Controllers\QuizController::class)->except(['index', 'show']);
    Route::resource('questions', \App\Http\Controllers\QuestionController::class)->except(['index', 'show']);

    // Decks & Flashcards
    Route::resource('decks', \App\Http\Controllers\DeckController::class)->except(['index', 'show']);
    Route::resource('flashcards', \App\Http\Controllers\FlashcardController::class)->except(['index', 'show']);
});

/*
|--------------------------------------------------------------------------
| Enrollments
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    // Student đăng ký / hủy đăng ký
    Route::post('/subjects/{subject}/enroll', [\App\Http\Controllers\EnrollmentController::class, 'store'])->name('enrollments.store');
    Route::delete('/enrollments/{enrollment}', [\App\Http\Controllers\EnrollmentController::class, 'destroy'])->name('enrollments.destroy');

    // Learning (Student)
    Route::middleware(['student'])->prefix('learning')->name('learning.')->group(function () {
        Route::get('/my-courses', [\App\Http\Controllers\StudentLearningController::class, 'myCourses'])->name('my-courses');
        Route::get('/subjects/{subject}', [\App\Http\Controllers\StudentLearningController::class, 'showSubject'])->name('subjects.show');
        Route::get('/lessons/{lesson}', [\App\Http\Controllers\StudentLearningController::class, 'showLesson'])->name('lessons.show');
        Route::post('/lessons/{lesson}/ping', [\App\Http\Controllers\StudentLearningController::class, 'ping'])->name('lessons.ping');
        Route::post('/lessons/{lesson}/complete', [\App\Http\Controllers\StudentLearningController::class, 'completeLesson'])->name('lessons.complete');
        
        // Quiz & Leaderboard
        Route::get('/quizzes/{quiz}', [\App\Http\Controllers\StudentLearningController::class, 'showQuiz'])->name('quizzes.show');
        Route::post('/quizzes/{quiz}/submit', [\App\Http\Controllers\StudentLearningController::class, 'submitQuiz'])->name('quizzes.submit');
        
        // Flashcard Deck
        Route::get('/decks/{deck}', [\App\Http\Controllers\StudentLearningController::class, 'showDeck'])->name('decks.show');
        Route::post('/flashcards/{flashcard}/review', [\App\Http\Controllers\StudentLearningController::class, 'reviewFlashcard'])->name('flashcards.review');

        Route::get('/leaderboard', [\App\Http\Controllers\LeaderboardController::class, 'index'])->name('leaderboard');
    });
});

Route::middleware(['auth', 'teacher'])->group(function () {
    // Teacher/Admin quản lý enrollments
    Route::get('/enrollments', [\App\Http\Controllers\EnrollmentController::class, 'index'])->name('enrollments.index');
    Route::patch('/enrollments/{enrollment}/approve', [\App\Http\Controllers\EnrollmentController::class, 'approve'])->name('enrollments.approve');
    Route::patch('/enrollments/{enrollment}/reject', [\App\Http\Controllers\EnrollmentController::class, 'reject'])->name('enrollments.reject');
});

/*
|--------------------------------------------------------------------------
| Admin — Quản lý người dùng
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('users', AdminUserController::class)
        ->except(['show']);
});

require __DIR__.'/auth.php';