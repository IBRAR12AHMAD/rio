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
        Schema::create('application_forms', function (Blueprint $table) {
                $table->id();
                $table->string('created_by')->nullable();
                $table->string('student_picture', 100)->nullable();
                $table->string('passport_number', 150)->nullable();
                $table->string('student_name', 150)->nullable();
                $table->string('father_name', 255)->nullable();
                $table->string('mother_name', 255)->nullable();
                $table->string('parent_cnic', 255)->nullable();
                $table->string('current_semester', 100)->nullable();
                $table->string('total_credit_hours', 100)->nullable();
                $table->string('latest_result', 100)->nullable();
                $table->string('nationality', 255)->nullable();
                $table->string('gender', 11)->nullable();
                $table->string('place_of_birth', 255)->nullable();
                $table->date('dob')->nullable();
                $table->string('disability_status', 11)->nullable();
                $table->mediumText('disability_description')->nullable();
                $table->string('country', 50)->nullable();
                $table->string('state', 255)->nullable();
                $table->string('city', 100)->nullable();
                $table->string('address', 150)->nullable();
                $table->string('university_email', 100)->nullable();
                $table->string('alternative_email', 255)->nullable();
                $table->string('fixed_phone', 255)->nullable();
                $table->string('gsm_phone', 255)->nullable();
                $table->string('gurdian_phone_number', 255)->nullable();
                $table->string('cont_person_name', 255)->nullable();
                $table->string('relation_to_applicant', 255)->nullable();
                $table->string('home_phone', 255)->nullable();
                $table->string('mobile_phone', 255)->nullable();
                $table->string('allergies', 255)->nullable();
                $table->string('chronic_diseases', 255)->nullable();
                $table->string('medications_use', 255)->nullable();
                $table->string('vaccination_date', 255)->nullable();
                $table->string('visit_date', 255)->nullable();
                $table->string('spent_operations', 255)->nullable();
                $table->string('psychological_support', 255)->nullable();
                $table->string('hand_preference', 255)->nullable();
                $table->mediumText('if_medical_conditions')->nullable();
                $table->string('pas_isu_date', 255)->nullable();
                $table->string('has_passport', 255)->nullable();
                $table->string('passport_receipt', 255)->nullable();
                $table->string('pas_exp_date', 255)->nullable();
                $table->string('country_of_issuance', 255)->nullable();
                $table->string('province_issuance', 255)->nullable();
                $table->string('embassy_visa', 255)->nullable();
                $table->string('cv', 255)->nullable();
                $table->string('matric_mark_sheet', 255)->nullable();
                $table->string('matric_certificate', 255)->nullable();
                $table->string('intermediate_mark_sheet', 255)->nullable();
                $table->string('passport', 255)->nullable();
                $table->string('photocopy_visa', 255)->nullable();
                $table->string('intermediate_mark_certificate', 255)->nullable();
                $table->string('transcript', 255)->nullable();
                $table->string('declaration', 255)->nullable();
                $table->string('bs_dmc', 255)->nullable();
                $table->string('bs_certificate', 255)->nullable();
                $table->string('cnic_front', 255)->nullable();
                $table->string('cnic_back', 255)->nullable();
                $table->mediumText('attestation_description')->nullable();
                $table->string('program_applying_for', 255)->nullable();
                $table->string('previous_educational_qualification', 255)->nullable();
                $table->string('last_institution_attended', 255)->nullable();
                $table->string('country_of_last_lnstitution', 255)->nullable();
                $table->string('native_language', 255)->nullable();
                $table->string('other_languages_spoken', 255)->nullable();
                $table->string('english_proficiency_level', 255)->nullable();
                $table->string('language_proficiency_test', 255)->nullable();
                $table->string('language_test_score', 255)->nullable();
                $table->string('accommodation_in_pak', 11)->nullable();
                $table->string('degree_level', 11)->nullable();
                $table->string('desired_faculty', 150)->nullable();
                $table->string('preferred_campus', 150)->nullable();
                $table->string('declaration_student_name', 100)->nullable();
                $table->string('declaration_student_signature', 100)->nullable();
                $table->date('declaration_date')->nullable();
                $table->mediumText('psychological_details')->nullable();
                $table->mediumText('accommodation_details')->nullable();
                $table->string('language_proficiency_letter', 255)->nullable();
                $table->string('statement_of_purpose', 155)->nullable();
                $table->string('recommendation_letter', 155)->nullable();
                $table->string('financial_proof', 155)->nullable();
                $table->string('health_insurance_document', 155)->nullable();
                $table->string('visa_Travel_document', 155)->nullable();
                $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('application_forms');
    }
};
