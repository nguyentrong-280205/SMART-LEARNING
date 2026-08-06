<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\LessonContentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| Profile
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});

/*
|--------------------------------------------------------------------------
| Subjects
|--------------------------------------------------------------------------
*/

// Ai đăng nhập cũng xem được danh sách
Route::middleware('auth')->group(function () {

    Route::get('/subjects', [SubjectController::class, 'index'])
        ->name('subjects.index');

    Route::get('/subjects/{subject}', [SubjectController::class, 'show'])
    ->whereNumber('subject')
    ->name('subjects.show');

});

/*
|--------------------------------------------------------------------------
| Lessons
|--------------------------------------------------------------------------
*/

// Chỉ Teacher/Admin được CRUD Lesson
Route::middleware(['auth', 'teacher'])->group(function () {

    Route::resource('lessons', LessonController::class)
        ->except([
            'index',
            'show',
        ]);

});

// Ai đăng nhập cũng xem được Lesson
Route::middleware('auth')->group(function () {

    Route::get('/lessons', [LessonController::class, 'index'])
        ->name('lessons.index');

    Route::get('/lessons/{lesson}', [LessonController::class, 'show'])
        ->whereNumber('lesson')
        ->name('lessons.show');

});
Route::middleware(['auth', 'teacher'])->group(function () {

    Route::get(
        '/lessons/{lesson}/contents/create',
        [LessonContentController::class, 'create']
    )->name('lessons.contents.create');

    Route::post(
        '/lessons/{lesson}/contents',
        [LessonContentController::class, 'store']
    )->name('lessons.contents.store');

});

Route::middleware(['auth', 'teacher'])->group(function () {

    Route::get(
        '/lessons/{lesson}/contents/{content}/edit',
        [LessonContentController::class, 'edit']
    )->name('lessons.contents.edit');

    Route::put(
        '/lessons/{lesson}/contents/{content}',
        [LessonContentController::class, 'update']
    )->name('lessons.contents.update');

    Route::delete(
        '/lessons/{lesson}/contents/{content}',
        [LessonContentController::class, 'destroy']
    )->name('lessons.contents.destroy');

});

// Chỉ Teacher hoặc Admin được CRUD
Route::middleware(['auth', 'teacher'])->group(function () {

    Route::get('/subjects/create', [SubjectController::class, 'create'])
        ->name('subjects.create');

    Route::post('/subjects', [SubjectController::class, 'store'])
        ->name('subjects.store');

    Route::get('/subjects/{subject}/edit', [SubjectController::class, 'edit'])
        ->name('subjects.edit');

    Route::put('/subjects/{subject}', [SubjectController::class, 'update'])
        ->name('subjects.update');

    Route::delete('/subjects/{subject}', [SubjectController::class, 'destroy'])
        ->name('subjects.destroy');

});

require __DIR__.'/auth.php';