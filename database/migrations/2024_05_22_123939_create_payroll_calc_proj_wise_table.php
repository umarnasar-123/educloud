<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class PayrollCalcProjWise extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('PayrollCalcProjWise', function (Blueprint $table) {
            $table->id();
            $table->string('emp_id')->nullable();
            $table->string('grade')->nullable();
            $table->string('exempt')->nullable();
            $table->string('emp_name')->nullable();
            $table->string('desig')->nullable();
            $table->string('depart')->nullable();
            $table->string('faculty')->nullable();
            $table->string('total_worked_days_present')->nullable();
            $table->string('total_worked_days')->nullable();
            $table->string('day_absent')->nullable();
            $table->string('extra_days')->nullable();
            $table->string('total_leave_applied')->nullable();
            $table->string('total_working_days')->nullable();
            $table->string('day_off')->nullable();
            $table->string('holiday')->nullable();
            $table->string('casual_leave')->nullable();
            $table->string('earned_leave')->nullable();
            $table->string('leave_wop')->nullable();
            $table->string('study_leave_wop')->nullable();
            $table->string('maternity_leave_wop')->nullable();
            $table->string('duty_leave')->nullable();
            $table->string('pending_leaves')->nullable();
            $table->string('total_days')->nullable();
            $table->string('gross_salary')->nullable();
            $table->string('per_day_salary')->nullable();
            $table->string('deduction')->nullable();
            $table->string('project_id')->nullable();
            $table->string('salary_month')->nullable();
            $table->string('ded_days')->nullable();
            $table->string('start_date')->nullable();
            $table->string('end_date')->nullable();
            $table->string('basic')->nullable();
            $table->string('medical')->nullable();
            $table->string('house_rent')->nullable();
            $table->string('utility')->nullable();
            $table->string('all_non_prac')->nullable();
            $table->string('all_orderly')->nullable();
            $table->string('all_enter')->nullable();
            $table->string('all_sen_post')->nullable();
            $table->string('all_other')->nullable();
            $table->string('all_phd')->nullable();
            $table->string('all_dear')->nullable();
            $table->string('opportunity')->nullable();
            $table->string('actual_gross')->nullable();
            $table->string('all_convey')->nullable();
            $table->string('transport_reimburs')->nullable();
            $table->string('all_transp')->nullable();
            $table->string('all_special_allowance')->nullable();
            $table->string('all_additional')->nullable();
            $table->string('all_other_fixed_allow')->nullable();
            $table->string('house_rent_reimburs')->nullable();
            $table->string('all_mphil')->nullable();
            $table->string('total_constant_allowances')->nullable();
            $table->string('gross')->nullable();
            $table->string('visiting')->nullable();
            $table->string('examination')->nullable();
            $table->string('house_officers')->nullable();
            $table->string('fcps')->nullable();
            $table->string('trainee')->nullable();
            $table->string('daily_wages')->nullable();
            $table->string('overtime')->nullable();
            $table->string('transport_allowance')->nullable();
            $table->string('all_supp')->nullable();
            $table->string('increment_arrears')->nullable();
            $table->string('gratuity')->nullable();
            $table->string('leave_encashment')->nullable();
            $table->string('other_allowances')->nullable();
            $table->string('total_gross_including_ot')->nullable();
            $table->string('ded_itax')->nullable();
            $table->string('pf_empcont')->nullable();
            $table->string('pf_loan_ded')->nullable();
            $table->string('of_other_ded')->nullable();
            $table->string('home_app')->nullable();
            $table->string('other_loan_ded')->nullable();
            $table->string('advance_sal')->nullable();
            $table->string('other_salary_ded')->nullable();
            $table->string('lwop')->nullable();
            $table->string('ded_pick_drop')->nullable();
            $table->string('educational_fee')->nullable();
            $table->string('others_ded')->nullable();
            $table->string('medical_insur')->nullable();
            $table->string('total_deductions')->nullable();
            $table->string('net_salary')->nullable();
            $table->string('updated_by')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('PayrollCalcProjWise');
    }
}
