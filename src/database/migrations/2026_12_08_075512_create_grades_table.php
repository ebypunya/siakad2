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
        Schema::create('grades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('academic_period_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->string('course_name');
            $table->unsignedTinyInteger('sks');
            $table->enum('letter_grade', ['A', 'A-', 'B+', 'B', 'B-', 'C+', 'C', 'D', 'E']);
            $table->decimal('score', 5, 2)->nullable();
            $table->decimal('grade_point', 3, 2);
            $table->timestamps();
            $table->unique(['academic_period_id', 'student_id', 'course_name'], 'grades_academic_student_course_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('grades');
    }
};
