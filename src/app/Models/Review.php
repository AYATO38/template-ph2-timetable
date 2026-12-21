<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    // create() でまとめて保存してよい列
    protected $fillable = [
        'user_id',
        'course_id',
        'body',
    ];

    // このレビューを書いた人
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // このレビューの対象の授業
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }
}
