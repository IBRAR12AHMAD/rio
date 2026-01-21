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
        Schema::create('visa_document_checklists', function (Blueprint $table) {
            $table->id();
            $table->string('created_by');
            $table->string('application_id');
            $table->string('update_by_admin')->nullable();
            $table->string('checklist_files')->nullable();
            $table->string('checklistitems')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visa_document_checklists');
    }
};
