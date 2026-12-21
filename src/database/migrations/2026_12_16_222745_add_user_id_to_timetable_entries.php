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
        Schema::table('timetable_entries', function (Blueprint $table) {
            // 「同じ授業は全体で1回」をやめて「1人につき1回」にする
            $table->dropUnique(['course_id']);
            // users.id を指す外部キー。ユーザーが消えたら、その人の時間割も一緒に消す
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unique(['user_id', 'course_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('timetable_entries', function (Blueprint $table) {
            $table->dropUnique(['user_id', 'course_id']);
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
            $table->unique('course_id');
        });
    }
};
