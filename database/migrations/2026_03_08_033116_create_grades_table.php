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
            $table->decimal('value',10,2);
            $table->enum('exam_type',['quiz','exam','midterm','final']);
            $table->date('exam_date');
            $table->foreignId('student_id')
            ->constrained()
            ->restrictOnDelete();

            $table->foreignId('subject_id')
            ->constrained()
            ->restrictOnDelete();

            $table->timestamps();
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
