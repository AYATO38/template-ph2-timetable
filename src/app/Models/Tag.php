<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Tag extends Model
{
    // create() / firstOrCreate() でまとめて保存してよい列
    protected $fillable = [
        'name',
    ];

    // このタグが付いている授業（1つのタグが、いくつもの授業に付く）
    // 中間テーブルは course_tag（Laravel の決まりどおりの名前なので省略できる）
    public function courses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class);
    }
}