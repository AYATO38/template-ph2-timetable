<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    // 授業を「気になる」に入れて、元のページに戻る
    public function store(Request $request, Course $course)
    {
        try {
            // まだ入っていないときだけ、中間テーブルに足す（すでに入っていれば何もしない）
            $request->user()->favoriteCourses()->syncWithoutDetaching([$course->id]);
        } catch (UniqueConstraintViolationException $e) {
            // ほぼ同時に2回押されて、もう一方が先に入れていた場合。すでに入っているので、何もしなくてよい
        }

        return back();
    }

    // 授業を「気になる」から外して、元のページに戻る
    public function destroy(Request $request, Course $course)
    {
        // 入っていなければ、何も消えないだけ（エラーにはならない）
        $request->user()->favoriteCourses()->detach($course->id);

        return back();
    }
}