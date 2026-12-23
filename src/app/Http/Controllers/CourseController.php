<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Tag;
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
        // 検索のキーワードは文字列だけ、タグは存在するタグの id だけを受け付ける
        $request->validate([
            'q' => 'nullable|string',
            'tag' => 'nullable|integer|exists:tags,id',
        ]);
        $q = $request->input('q');
        $tagId = $request->input('tag');
        $userId = $request->user()->id;

        // 授業ごとに問い合わせないように、関係するデータをまとめて取ってくる（Eager Loading）
        $courseQuery = Course::with([
            // 時間割の行は、ログインしている人のものだけ（「登録済み」を出すため）
            'entries' => function ($query) use ($userId) {
                $query->where('user_id', $userId);
            },
            // 授業に付いているタグ
            'tags',
        ])
            // 「気になる」に入れている人の数 → $course->favored_by_count
            ->withCount('favoredBy')
            // ログインしている人が「気になる」に入れているか → $course->is_favorite（true / false）
            ->withExists(['favoredBy as is_favorite' => function ($query) use ($userId) {
                $query->where('favorites.user_id', $userId);
            }]);

        // キーワードがあるときだけ、授業名か担当教員名にその文字を含む授業に絞る
        // where(function ...) で囲んで、「(授業名 OR 担当教員名) AND タグ」の順に組み立てる
        if ($q) {
            $courseQuery->where(function ($query) use ($q) {
                $query->where('name', 'like', '%' . $q . '%')
                    ->orWhere('teacher', 'like', '%' . $q . '%');
            });
        }

        // タグが選ばれているときだけ、そのタグが付いた授業に絞る
        if ($tagId) {
            $courseQuery->whereHas('tags', function ($query) use ($tagId) {
                $query->where('tags.id', $tagId);
            });
        }

        $courses = $courseQuery
            ->orderBy('day')
            ->orderBy('period')
            ->get();

        return view('courses.index', [
            'courses' => $courses,
            'q' => $q,
            'tags' => Tag::orderBy('id')->get(),
            'tagId' => $tagId,
            'dayNames' => self::DAY_NAMES,
        ]);
    }

    // 授業の詳細と、タグ・受講者・レビューを表示する
    public function show(Course $course)
    {
        // この授業のタグ
        $course->load('tags');

        // この授業を時間割に登録している学生（画面に出すのは名前だけなので、id と name だけ取る）
        $students = $course->students()
            ->orderBy('users.name')
            ->get(['users.id', 'users.name']);

        // レビューを新しい順に並べる。書いた人の名前も一緒に取ってくる
        $reviews = $course->reviews()
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('courses.show', [
            'course' => $course,
            'students' => $students,
            'reviews' => $reviews,
            'dayNames' => self::DAY_NAMES,
        ]);
    }
}