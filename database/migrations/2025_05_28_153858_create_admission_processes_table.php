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
        Schema::create('admission_processes', function (Blueprint $table) {
            $table->id();
            $table->string('created_by');
            $table->string('application_id');
            $table->string('update_by_admin')->nullable();
            $table->string('fee_payment_proof')->nullable();
            $table->string('academic_documents')->nullable();
            $table->string('hod_approved')->nullable();
            $table->string('approval_letter')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admission_processes');
    }
};
