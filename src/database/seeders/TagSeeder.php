<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Tag;
use Illuminate\Database\Seeder;

class TagSeeder extends Seeder
{
    // タグ名と、そのタグを付ける授業の科目コード（課題の「タグのデータ」の表のとおり）
    private const TAGS = [
        '演習あり' => ['CS101', 'PG220', 'DS230', 'PG120', 'UX250', 'BZ120'],
        '少人数' => ['EN101', 'EN102', 'CN100', 'UX250', 'SE300'],
        '英語で実施' => ['EN101', 'EN102'],
        'レポート評価' => ['IE110', 'SO120', 'HI130', 'LI140', 'CA200', 'ART100'],
        '1年生向け' => ['CS101', 'EC100', 'IE110', 'EN101', 'PS100', 'LW110'],
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (self::TAGS as $name => $codes) {
            // 同じ名前のタグがあればそれを使い、なければ作る（2回実行しても増えない）
            $tag = Tag::firstOrCreate(['name' => $name]);

            // 科目コードから、授業の id を取ってくる
            $courseIds = Course::whereIn('code', $codes)->pluck('id');

            // まだ付いていない組み合わせだけを、中間テーブルに足す（すでにある組み合わせは足さない）
            $tag->courses()->syncWithoutDetaching($courseIds);
        }
    }
}