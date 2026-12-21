<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TimetableEntry extends Model
{
    // create() でまとめて保存してよい列
    protected $fillable = [
        'course_id',
        'user_id',
    ];

    // この時間割の行が指している授業（1つの行は、授業を1つだけ指す）
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    // この時間割の行の持ち主（1つの行は、ユーザー1人のもの）
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
