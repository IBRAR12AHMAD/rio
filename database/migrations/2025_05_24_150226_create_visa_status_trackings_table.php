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
        Schema::create('visa_status_trackings', function (Blueprint $table) {
            $table->id();
            $table->string('created_by');
            $table->string('application_id');
            $table->string('update_by_admin')->nullable();
            $table->string('country_id')->nullable();
            $table->string('visa_submission_date')->nullable();
            $table->string('visa_tracking_number')->nullable();
            $table->string('expected_travel_date')->nullable();
            $table->string('visa_received')->nullable();
            $table->string('visa_received_file')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visa_status_trackings');
    }
};
