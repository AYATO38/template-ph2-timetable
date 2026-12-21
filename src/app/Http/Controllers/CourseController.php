<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    // 曜日の数字を画面に出す文字に変換するための表
    private const DAY_NAMES = [
        1 => '月',
        2 => '火',
        3 => '水',
        4 => '木',
        5 => '金',
    ];

    // すべての授業を、曜日順・時限順に一覧で表示する
    public function index(Request $request)
    {
        // with('entries') で、時間割の行もまとめて取ってくる（授業ごとに問い合わせないため）
        // 時間割の行は、ログインしている人のものだけを取ってくる
        $userId = $request->user()->id;
        $courses = Course::with(['entries' => function ($query) use ($userId) {
            $query->where('user_id', $userId);
        }])
            ->orderBy('day')
            ->orderBy('period')
            ->get();

        return view('courses.index', [
            'courses' => $courses,
            'dayNames' => self::DAY_NAMES,
        ]);
    }
}