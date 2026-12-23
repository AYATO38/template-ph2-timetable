<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // このユーザーの時間割の行（1人に、時間割の行がいくつもぶら下がる）
    public function entries(): HasMany
    {
        return $this->hasMany(TimetableEntry::class);
    }

    // このユーザーが書いたレビュー（1人に、レビューがいくつもぶら下がる）
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    // このユーザーが時間割に登録している授業（1人が、いくつもの授業を登録する）
    // Course の students() と同じ中間テーブルを、反対の向きからたどる
    // 3番目は「このユーザー」を指す列、4番目は「相手の授業」を指す列
    public function courses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class, 'timetable_entries', 'user_id', 'course_id')
            ->withTimestamps();
    }

    // このユーザーが「気になる」に入れている授業
    public function favoriteCourses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class, 'favorites')
            ->withTimestamps();
    }
}