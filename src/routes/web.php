<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TimetableController;
use App\Http\Controllers\TimetableEntryController;
use App\Http\Controllers\CourseController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/timetable', [TimetableController::class, 'index']);

// 自分で登録した授業の一覧
Route::get('/entries', [TimetableEntryController::class, 'index']);

// 授業を登録するフォームと、その送信先
Route::get('/entries/create', [TimetableEntryController::class, 'create']);
Route::post('/entries', [TimetableEntryController::class, 'store']);
Route::delete('/entries/{id}', [TimetableEntryController::class, 'destroy']);

// 大学のすべての授業の一覧（ここから時間割に登録できる）
Route::get('/courses', [CourseController::class, 'index']);