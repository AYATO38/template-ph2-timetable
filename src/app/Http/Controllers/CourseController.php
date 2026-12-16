<?php

namespace App\Http\Controllers;

use App\Models\Course;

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
    public function index()
    {
        // with('entries') で、時間割の行もまとめて取ってくる（授業ごとに問い合わせないため）
        $courses = Course::with('entries')
            ->orderBy('day')
            ->orderBy('period')
            ->get();

        return view('courses.index', [
            'courses' => $courses,
            'dayNames' => self::DAY_NAMES,
        ]);
    }
}