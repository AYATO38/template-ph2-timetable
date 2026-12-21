<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Review;
use Illuminate\Support\Facades\Gate;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    // 授業にレビューを投稿し、授業詳細ページに戻る
    public function store(Request $request, Course $course)
    {
        $request->validate([
            'body' => 'required|string|max:1000',
        ], [
            'body.required' => 'レビューを入力してください',
            'body.max' => 'レビューは1000文字以内で入力してください',
            'body.string' => 'レビューを入力してください',
        ]);

        // 書いた人はログインしている人にする（user_id はフォームから受け取らない）
        $request->user()->reviews()->create([
            'course_id' => $course->id,
            'body' => $request->body,
        ]);

        return redirect('/courses/' . $course->id);
    }

    // レビューを1件削除し、授業詳細ページに戻る
    public function destroy(Review $review)
    {
        // 他人のレビューなら、ここで 403 Forbidden にして止める
        Gate::authorize('delete', $review);

        $courseId = $review->course_id;
        $review->delete();

        return redirect('/courses/' . $courseId);
    }
}