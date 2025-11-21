<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFacultyInduction extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('faculty_induction', function (Blueprint $table) {
            $table->id();
            $table->string('date_of_induction')->nullable();
            $table->string('company_code')->nullable();
            $table->string('visiting_teacher_type_code')->nullable();
            $table->string('emp_id')->nullable();
            $table->string('emp_name')->nullable();
            $table->string('cnic_no')->nullable();
            $table->string('contact_no')->nullable();
            $table->string('email')->nullable();
            $table->string('permanent_address')->nullable();
            $table->string('current_address')->nullable();
            $table->string('qualification_id')->nullable();
            $table->string('title_of_bank_account')->nullable();
            $table->string('title_of_bank')->nullable();
            $table->string('iban_no')->nullable();
            $table->string('bank_account_no')->nullable();
            $table->string('documents')->nullable();
            $table->string('no_of_rates')->nullable();
            $table->tinyInteger('is_active')->nullable();
            $table->string('created_by')->nullable();
            $table->string('created_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('faculty_induction');
    }
}
