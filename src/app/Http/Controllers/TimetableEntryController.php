<?php

namespace App\Http\Controllers;

use App\Models\TimetableEntry;
use Illuminate\Http\Request;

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

    public function index()
    {
        // 登録済みの授業を、曜日順 → 同じ曜日の中では時限順に並べて取り出す
        $entries = TimetableEntry::orderBy('day')
            ->orderBy('period')
            ->get();

        return view('entries.index', [
            'entries' => $entries,
            'dayNames' => self::DAY_NAMES,
        ]);
    }

    // 授業を登録するフォームを表示する
    public function create()
    {
        return view('entries.create', [
            'dayNames' => self::DAY_NAMES,
        ]);
    }

    // フォームから送られた授業を保存し、一覧ページに戻る
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'day' => 'required|integer|between:1,5',
            'period' => 'required|integer|between:1,6',
        ], [
            'title.required' => '授業名を入力してください',
            'day.required' => '曜日は1〜5で入力してください',
            'day.integer' => '曜日は1〜5で入力してください',
            'day.between' => '曜日は1〜5で入力してください',
            'period.required' => '時限は1〜6で入力してください',
            'period.integer' => '時限は1〜6で入力してください',
            'period.between' => '時限は1〜6で入力してください',
        ]);

        // 同じ曜日・時限にすでに授業があれば、メッセージを付けてフォームに戻す
        $exists = TimetableEntry::where('day', $request->day)
            ->where('period', $request->period)
            ->exists();
        if ($exists) {
            return back()
                ->withErrors(['day' => 'その曜日・時限にはすでに授業が登録されています'])
                ->withInput();
        }

        TimetableEntry::create($request->only(['day', 'period', 'title', 'room']));

        return redirect('/entries');
    }
    // 授業を編集するフォームを表示する
    public function edit($id)
    {
        $entry = TimetableEntry::findOrFail($id);

        return view('entries.edit', [
            'entry' => $entry,
            'dayNames' => self::DAY_NAMES,
        ]);
    }

    // 編集フォームから送られた授業名と教室を保存し、一覧ページに戻る
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
        ], [
            'title.required' => '授業名を入力してください',
        ]);

        $entry = TimetableEntry::findOrFail($id);
        $entry->update($request->only(['title', 'room']));

        return redirect('/entries');
    }

    // 授業を1件だけ削除し、一覧ページに戻る
    public function destroy($id)
    {
        $entry = TimetableEntry::findOrFail($id);
        $entry->delete();

        return redirect('/entries');
    }
}