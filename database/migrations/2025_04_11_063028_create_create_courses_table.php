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
        Schema::create('create_courses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('creator_id');
            $table->foreign('creator_id')->references('id')->on('user_infos')->onDelete('cascade');
            $table->string('title');
            $table->longText('description')->nullable();
            $table->integer('duration');
            $table->string('thumbnail');
            $table->boolean('check_badge')->default(false);
            $table->string('course_content')->nullable();
            $table->string('course_type')->default('Free');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('create_courses');
    }
};
