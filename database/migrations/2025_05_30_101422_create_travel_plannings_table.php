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
        Schema::create('travel_plannings', function (Blueprint $table) {
            $table->id();
            $table->string('created_by');
            $table->string('application_id');
            $table->string('update_by_admin')->nullable();
            $table->string('expected_travel_date')->nullable();
            $table->string('arriving_before_september')->nullable();
            $table->string('flight_booking')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('travel_plannings');
    }
};
