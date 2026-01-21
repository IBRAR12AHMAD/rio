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
        Schema::create('meeting_create', function (Blueprint $table) {
            $table->id();
            $table->string('meeting_title');
            $table->unsignedBigInteger('student_application_id');
            $table->unsignedBigInteger('exam_created_id');
            $table->string('interviewer_email');
            $table->string('student_email');
            $table->dateTime('start_time');
            $table->dateTime('end_time');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('meeting_create');
    }
};
