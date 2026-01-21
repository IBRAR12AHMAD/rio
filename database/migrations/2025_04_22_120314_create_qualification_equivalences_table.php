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
        Schema::create('qualification_equivalences', function (Blueprint $table) {
            $table->id();
            $table->string('created_by');
            $table->string('application_id');
            $table->string('update_by_admin');
            $table->string('academic_level');
            $table->string('equivalence_certificate');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('qualification_equivalences');
    }
};
