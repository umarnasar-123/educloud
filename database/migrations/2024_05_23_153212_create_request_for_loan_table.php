<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRequestForLoanTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('request_for_loan', function (Blueprint $table) {
            $table->id();
            $table->date('date')->nullable();
            $table->date('posting_date')->nullable();
            $table->string('company_code')->nullable();
            $table->string('emp_id')->nullable();
            $table->string('designation_id')->nullable();
            $table->string('institute_id')->nullable();
            $table->string('grade_id')->nullable();
            $table->string('job_nature_id')->nullable();
            $table->string('gross_salary')->nullable();
            $table->string('net_salary')->nullable();
            $table->string('pre_loan_balance')->nullable();
            $table->string('loan_required')->nullable();
            $table->string('no_of_installment')->nullable();
            $table->string('monthly_installment')->nullable();
            $table->string('gua_emp_id_1')->nullable();
            $table->string('job_nature_id_1')->nullable();
            $table->string('gra_balance_1')->nullable();
            $table->string('gua_emp_id_2')->nullable();
            $table->string('job_nature_id_2')->nullable();
            $table->string('gra_balance_2')->nullable();
            $table->string('apply_loan')->nullable();
            $table->string('loan_approved')->nullable();
            $table->string('status')->nullable()->default('Active');
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('request_for_loan');
    }
}
