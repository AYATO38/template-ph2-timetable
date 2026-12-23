<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TimetableController;
use App\Http\Controllers\TimetableEntryController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\FavoriteController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/timetable', [TimetableController::class, 'index']);

// ユーザー登録・ログイン・ログアウト
Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);
// ログインしていない人を移す先として、'login' という名前を付けておく
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

// ここから下は、ログインしている人だけが使える（していなければ /login に移る）
Route::middleware('auth')->group(function () {
    // 自分で登録した授業の一覧
    Route::get('/entries', [TimetableEntryController::class, 'index']);

    // 授業を登録するフォームと、その送信先
    Route::get('/entries/create', [TimetableEntryController::class, 'create']);
    Route::post('/entries', [TimetableEntryController::class, 'store']);
    Route::delete('/entries/{id}', [TimetableEntryController::class, 'destroy']);

    // 大学のすべての授業の一覧（ここから時間割に登録できる）
    Route::get('/courses', [CourseController::class, 'index']);

    // 授業の詳細（レビューの一覧と投稿フォーム）と、レビューの送信先
    Route::get('/courses/{course}', [CourseController::class, 'show']);
    Route::post('/courses/{course}/reviews', [ReviewController::class, 'store']);
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy']);

    // 授業を「気になる」に入れる・外す
    Route::post('/courses/{course}/favorite', [FavoriteController::class, 'store']);
    Route::delete('/courses/{course}/favorite', [FavoriteController::class, 'destroy']);
});