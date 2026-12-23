<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tags', function (Blueprint $table) {
            $table->id();
            // タグ名（同じ名前のタグは作れない）
            $table->string('name')->unique();
            $table->timestamps();
        });

        // 授業とタグをつなぐ中間テーブル（どの授業に、どのタグが付いているか）
        Schema::create('course_tag', function (Blueprint $table) {
            // 授業が消えたら、その授業の紐付けも消える
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            // タグが消えたら、そのタグの紐付けも消える
            $table->foreignId('tag_id')->constrained()->cascadeOnDelete();
            // 同じ授業に同じタグを2回付けられないように、2つの列の組を主キーにする
            $table->primary(['course_id', 'tag_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // 先に中間テーブルを消す（tags を参照しているので、tags より先に消さないとエラーになる）
        Schema::dropIfExists('course_tag');
        Schema::dropIfExists('tags');
    }
};