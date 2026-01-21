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
        Schema::create('inboundprograms', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('program_code');
            $table->string('university_id');
            $table->string('department_id');
            $table->string('program_criteria');
            $table->Text('define_eligibility_criteria')->nullable();
            $table->string('status');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inboundprograms');
    }
};
