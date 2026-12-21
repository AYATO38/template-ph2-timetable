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
        $courseQuery = Course::with(['entries' => function ($query) use ($userId) {
            $query->where('user_id', $userId);
        }]);

        // キーワードがあるときだけ、授業名か担当教員名にその文字を含む授業に絞る
        // 値は ? （プレースホルダー）で別に渡されるので、' を入れても SQL の命令にはならない
                // 検索のキーワードは、文字列のときだけ受け付ける（配列などは弾く）
        $request->validate(['q' => 'nullable|string']);
        $q = $request->input('q');
        if ($q) {
            $courseQuery->where('name', 'like', '%' . $q . '%')
                ->orWhere('teacher', 'like', '%' . $q . '%');
        }

        $courses = $courseQuery
            ->orderBy('day')
            ->orderBy('period')
            ->get();

        return view('courses.index', [
            'courses' => $courses,
            'q' => $q,
            'dayNames' => self::DAY_NAMES,
        ]);
    }

    // 授業の詳細と、その授業のレビューを表示する
    public function show(Course $course)
    {
        // レビューを新しい順に並べる。書いた人の名前も一緒に取ってくる
        $reviews = $course->reviews()
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('courses.show', [
            'course' => $course,
            'reviews' => $reviews,
            'dayNames' => self::DAY_NAMES,
        ]);
    }
}