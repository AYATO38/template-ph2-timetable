<?php

namespace App\Http\Controllers;
use App\Models\Course;
use App\Models\TimetableEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class TimetableEntryController extends Controller
{
    // 曜日の数字（day 列）を画面に出す文字に変換するための表
    private const DAY_NAMES = [
        1 => '月',
        2 => '火',
        3 => '水',
        4 => '木',
        5 => '金',
    ];

    public function index(Request $request)
    {
        // 授業もまとめて取ってくる。そのとき、授業ごとの受講者数も一緒に数える → $entry->course->students_count
        $entries = TimetableEntry::with(['course' => function ($query) {
            $query->withCount('students');
        }])
            ->join('courses', 'timetable_entries.course_id', '=', 'courses.id')
            ->where('timetable_entries.user_id', $request->user()->id)
            ->orderBy('courses.day')
            ->orderBy('courses.period')
            ->select('timetable_entries.*')
            ->get();

        return view('entries.index', [
            'entries' => $entries,
            'dayNames' => self::DAY_NAMES,
        ]);
    }

    // 授業を登録するフォームを表示する
    public function create()
    {
         // 選べる授業を、曜日順・時限順に並べて渡す
        $courses = Course::orderBy('day')->orderBy('period')->get();

        return view('entries.create', [
            'courses' => $courses,
            'dayNames' => self::DAY_NAMES,
        ]);
    }

    // フォームから送られた授業を保存し、一覧ページに戻る
    public function store(Request $request)
    {
        $request->validate([
            'course_id' => 'required|integer|exists:courses,id',
        ], [
            'course_id.required' => '授業を一覧から選んでください',
            'course_id.exists' => '授業を一覧から選んでください',
        ]);

        // 選んだ授業と同じ曜日・時限の授業が、すでに時間割にあればフォームに戻す
        $course = Course::find($request->course_id);
        $exists = TimetableEntry::join('courses', 'timetable_entries.course_id', '=', 'courses.id')
            ->where('courses.day', $course->day)
            ->where('courses.period', $course->period)
            ->where('timetable_entries.user_id', $request->user()->id)
            ->exists();
        if ($exists) {
            return back()
                ->withErrors(['course_id' => 'その曜日・時限にはすでに授業が登録されています'])
                ->withInput();
        }

        // ログインしている人の時間割として保存する（user_id はフォームから受け取らない）
        $request->user()->entries()->create(['course_id' => $course->id]);

        return redirect('/entries');
    }

    // 授業を1件だけ削除し、一覧ページに戻る
    public function destroy($id)
    {
        $entry = TimetableEntry::findOrFail($id);
        // 他人の時間割なら、ここで 403 Forbidden にして止める
        Gate::authorize('delete', $entry);
        $entry->delete();
        return redirect('/entries');
    }
}