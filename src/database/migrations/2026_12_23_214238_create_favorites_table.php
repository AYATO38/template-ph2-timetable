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
        Schema::create('favorites', function (Blueprint $table) {
            // 気になるに入れた人。ユーザーが消えたら、その人の「気になる」も消える
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            // 気になる授業。授業が消えたら、その授業の「気になる」も消える
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            // 同じ人が同じ授業を2回「気になる」に入れられないように、2つの列の組を主キーにする
            $table->primary(['user_id', 'course_id']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('favorites');
    }
};
