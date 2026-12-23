<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Course extends Model
{
    // courses テーブルには created_at・updated_at がないので、日時を書き込まない
    public $timestamps = false;

    // この授業を登録している時間割の行（1つの授業に、時間割の行がいくつもぶら下がる）
    public function entries(): HasMany
    {
        return $this->hasMany(TimetableEntry::class);
    }

    // この授業についたレビュー（1つの授業に、レビューがいくつもぶら下がる）
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    // この授業に付いているタグ（1つの授業に、タグがいくつも付く）
    // 中間テーブル course_tag をたどる
    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }

    // この授業を時間割に登録している学生（1つの授業を、何人もの学生が登録する）
    // 中間テーブルは timetable_entries。決まりどおりの名前（course_user）ではないので、2番目の引数で名前を渡す
    // 3番目は「この授業」を指す列、4番目は「相手の学生」を指す列
    public function students(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'timetable_entries', 'course_id', 'user_id')
            ->withTimestamps();
    }

    // この授業を「気になる」に入れている学生
    // 中間テーブルは favorites。列名は決まりどおり（course_id・user_id）なので、テーブル名だけ渡す
    public function favoredBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'favorites')
            ->withTimestamps();
    }
}