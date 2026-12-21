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
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
                        // 書いた人。ユーザーが消えたら、その人のレビューも消える
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            // レビューの対象の授業
            $table->foreignId('course_id')->constrained();
            // レビューの本文
            $table->text('body');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
