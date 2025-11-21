<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDentalPatientProfile extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('dental_patient_profile', function (Blueprint $table) {
            $table->id();
            $table->integer('record_no')->unique()->nullable(false);
            $table->string('date')->nullable();
            $table->string('patient_name');
            $table->string('gender')->nullable();
            $table->string('marital_status')->nullable();
            $table->integer('age')->nullable();
            $table->integer('no_of_children')->nullable();
            $table->string('educational_status')->nullable();
            $table->string('referred_by')->nullable();
            $table->string('contact_no')->nullable();
            $table->string('cnic_no')->nullable();
            $table->string('occupation')->nullable();
            $table->text('address')->nullable();
            $table->text('presenting_complaints')->nullable();
            $table->text('allergies')->nullable();
            $table->text('hospitalization_details')->nullable();
            $table->text('medications')->nullable();
            $table->text('family_medical_history')->nullable();
            $table->string('gutka_duration')->nullable();
            $table->string('gutka_frequency')->nullable();
            $table->string('smoking_duration')->nullable();
            $table->string('smoking_frequency')->nullable();
            $table->string('tobacco_duration')->nullable();
            $table->string('tobacco_frequency')->nullable();
            $table->string('chalia_duration')->nullable();
            $table->string('chalia_frequency')->nullable();
            $table->string('naswar_duration')->nullable();
            $table->string('naswar_frequency')->nullable();
            $table->string('alcohol_duration')->nullable();
            $table->string('alcohol_frequency')->nullable();
            $table->string('pan_duration')->nullable();
            $table->string('pan_frequency')->nullable();
            $table->string('pulse')->nullable();
            $table->string('bp')->nullable();
            $table->string('respiratory_rate')->nullable();
            $table->string('temperature')->nullable();
            $table->text('osf_description')->nullable();
            $table->text('ou_description')->nullable();
            $table->text('wp_description')->nullable();
            $table->string('name')->nullable();
            $table->string('reg_no')->nullable();
            for ($i = 11; $i <= 18; $i++) {
                $table->string("restoration_{$i}")->nullable();
                $table->string("dental_decay_{$i}")->nullable();
            }
            for ($i = 21; $i <= 28; $i++) {
                $table->string("restoration_{$i}")->nullable();
                $table->string("dental_decay_{$i}")->nullable();
            }
            for ($i = 31; $i <= 38; $i++) {
                $table->string("restoration_{$i}")->nullable();
                $table->string("dental_decay_{$i}")->nullable();
            }
            for ($i = 41; $i <= 48; $i++) {
                $table->string("restoration_{$i}")->nullable();
                $table->string("dental_decay_{$i}")->nullable();
            }

            for ($i = 51; $i <= 55; $i++) {
                $table->string("restoration_{$i}")->nullable();
                $table->string("dental_decay_{$i}")->nullable();
            }
            for ($i = 61; $i <= 65; $i++) {
                $table->string("restoration_{$i}")->nullable();
                $table->string("dental_decay_{$i}")->nullable();
            }
            for ($i = 81; $i <= 85; $i++) {
                $table->string("restoration_{$i}")->nullable();
                $table->string("dental_decay_{$i}")->nullable();
            }
            for ($i = 71; $i <= 75; $i++) {
                $table->string("restoration_{$i}")->nullable();
                $table->string("dental_decay_{$i}")->nullable();
            }
            $table->string('cpitn_17_16')->nullable();
            $table->string('cpitn_11')->nullable();
            $table->string('cpitn_26_27')->nullable();
            $table->string('cpitn_47_46')->nullable();
            $table->string('cpitn_31')->nullable();
            $table->string('cpitn_36_37')->nullable();
            $table->string('restorative_flag')->nullable('0');
            $table->string('oral_surgery_flag')->nullable('0');
            $table->string('crown_bridge_flag')->nullable('0');
            $table->string('periodontology_flag')->nullable('0');
            $table->string('prosthodontic_flag')->nullable('0');
            $table->string('orthodontics_flag')->nullable('0');
            $table->string('shortness_of_breath')->nullable('0');
            $table->string('racing_or_irregular_heartbeat')->nullable('0');
            $table->string('swollen_ankles')->nullable('0');
            $table->string('chest_pain_or_angina')->nullable('0');
            $table->string('high_blood_pressure')->nullable('0');
            $table->string('bleeding_disorders')->nullable('0');
            $table->string('hepatitis_b_or_c')->nullable('0');
            $table->string('reflux_or_heart_burn')->nullable('0');
            $table->string('indigestion')->nullable('0');
            $table->string('nausea_or_vomiting')->nullable('0');
            $table->string('bowel_problems')->nullable('0');
            $table->string('jaundice')->nullable('0');
            $table->string('kidney')->nullable('0');
            $table->string('prostate')->nullable('0');
            $table->string('pregnancy')->nullable('0');
            $table->string('nursing')->nullable('0');
            $table->string('fainting_or_dizzy')->nullable('0');
            $table->string('spells')->nullable('0');
            $table->string('epilepsy_or_seizures')->nullable('0');
            $table->string('neuralgia')->nullable('0');
            $table->string('stroke_or_tia')->nullable('0');
            $table->string('coughing_spells')->nullable('0');
            $table->string('asthma')->nullable('0');
            $table->string('tuberculosis')->nullable('0');
            $table->string('chronic_obstructive_airway_disease')->nullable('0');
            $table->string('diabetes')->nullable('0');
            $table->string('thyroid_disorders')->nullable('0');
            $table->string('adrenal_insufficiency')->nullable('0');
            $table->string('others')->nullable('0');
            $table->string('oral_submucous_fibrosis_flag')->nullable('0');
            $table->string('oral_ulceration_flag')->nullable('0');
            $table->string('white_patches_flag')->nullable('0');
            $table->string('created_at')->nullable();
            $table->string('updated_at')->nullable();
            $table->string('created_by')->nullable();
            $table->string('updated_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('dental_patient_profile');
    }
}
