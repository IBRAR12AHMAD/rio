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
        Schema::create('examdepartments', function (Blueprint $table) {
            $table->id();
            $table->string('document_label')->nullable();
            $table->string('document_name')->nullable();
            $table->string('created_by_label')->nullable();
            $table->string('student_name')->nullable();
            $table->string('applicationform_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('examdepartments');
    }
};
