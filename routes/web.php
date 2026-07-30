<?php

use App\Http\Controllers\Classrooms\ClassroomController;
use App\Http\Controllers\Levels\LevelController;
use App\Http\Controllers\Grades\GradeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Teacher\TeacherController;
use App\Livewire\Parent\Index;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::group([
    'prefix' => LaravelLocalization::setLocale(),
    'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localeViewPath','auth', 'verified'],
], function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Grades routes
    Route::get('grades/{grade}/levels', [GradeController::class, 'getLevels'])->name('grades.levels');
    Route::apiResource('grades', GradeController::class)->except(['show']);
    Route::get('grades/search', [GradeController::class, 'search'])->name('grades.search');

    // Levels routes
    Route::get('levels/search', [LevelController::class, 'search'])->name('levels.search');
    Route::delete('levels/delete-all-selected', [LevelController::class, 'deleteAllSelected'])->name('levels.deleteAllSelected');
    Route::resource('levels', LevelController::class)->except(['show']);

    // Classrooms routes
    Route::get('classrooms/search', [ClassroomController::class, 'search'])->name('classrooms.search');
    Route::delete('classrooms/delete-all-selected', [ClassroomController::class, 'deleteAllSelected'])->name('classrooms.deleteAllSelected');
    Route::resource('classrooms', ClassroomController::class)->except(['show']);

    // My Parents routes
    Route::get('my-parents', Index::class)->name('my-parents');

    // Teachers routes
    Route::get('teachers/search', [TeacherController::class, 'search'])->name('teachers.search');
    Route::delete('teachers/delete-all-selected', [TeacherController::class, 'deleteAllSelected'])->name('teachers.deleteAllSelected');
    Route::resource('teachers', TeacherController::class);
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/clear-session', function () {
    session()->flush();

    return 'Session cleared';
});

require __DIR__.'/auth.php';
