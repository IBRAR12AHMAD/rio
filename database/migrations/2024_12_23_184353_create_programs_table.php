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
        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->string('prog_name');
            $table->string('dept_id')->nullable();
            $table->string('university_id')->nullable();
            $table->string('prog_code')->nullable();
            $table->string('cgpa')->default('0');
            $table->string('status')->default('1');
            $table->string('define_eligibility_criteria');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('programs');
    }
};
