<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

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
}