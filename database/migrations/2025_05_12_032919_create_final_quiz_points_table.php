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
        Schema::create('final_quiz_points', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('learner_id');
            $table->foreign('learner_id')->references('id')->on('user_infos')->onDelete('cascade');
            $table->unsignedBigInteger('course_id');
            $table->foreign('course_id')->references('id')->on('create_courses')->onDelete('cascade');
            $table->integer('total_points');
            $table->boolean('elegible_for_certificate')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('final_quiz_points');
    }
};
