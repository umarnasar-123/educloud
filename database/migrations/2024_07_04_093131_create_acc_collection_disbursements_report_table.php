<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAccCollectionDisbursementsReportTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('acc_collection_disbursements_report', function (Blueprint $table) {
            $table->id();
            $table->date('date')->nullable();
            $table->string('budget_year')->nullable();
            $table->string('audited_year')->nullable();
            $table->string('company_code')->nullable();
            $table->string('institute_code')->nullable();
            $table->string('department_code')->nullable();
           // Total Income Fields
        $table->string('total_income_audited')->nullable();
        $table->string('total_income_budget')->nullable();
        $table->string('total_income_actual')->nullable();
        $table->string('total_income_projected')->nullable();
        $table->string('total_income_actual_projected')->nullable();
        $table->string('total_income_surplus')->nullable();
        $table->string('total_income_utilized')->nullable();
        $table->string('total_income_page_no')->nullable();

        // Salaries and Allowances Fields
        $table->integer('salaries_allowances_existing_audited')->nullable();
        $table->integer('salaries_allowances_vacant_audited')->nullable();
        $table->integer('salaries_allowances_other_audited')->nullable();

        $table->integer('salaries_allowances_existing_budget')->nullable();
        $table->integer('salaries_allowances_vacant_budget')->nullable();
        $table->integer('salaries_allowances_other_budget')->nullable();

        $table->string('salaries_allowances_existing_actual')->nullable();
        $table->string('salaries_allowances_vacant_actual')->nullable();
        $table->string('salaries_allowances_other_actual')->nullable();

        $table->integer('salaries_allowances_existing_projected')->nullable();
        $table->integer('salaries_allowances_vacant_projected')->nullable();
        $table->integer('salaries_allowances_other_projected')->nullable();

        $table->integer('salaries_allowances_existing_actual_projected')->nullable();
        $table->integer('salaries_allowances_vacant_actual_projected')->nullable();
        $table->integer('salaries_allowances_other_actual_projected')->nullable();

        $table->integer('salaries_allowances_existing_surplus')->nullable();
        $table->integer('salaries_allowances_vacant_surplus')->nullable();
        $table->integer('salaries_allowances_other_surplus')->nullable();

        $table->string('salaries_allowances_existing_utilized')->nullable();
        $table->string('salaries_allowances_vacant_utilized')->nullable();
        $table->string('salaries_allowances_other_utilized')->nullable();

        $table->string('salaries_allowances_existing_page_no')->nullable();
        $table->string('salaries_allowances_vacant_page_no')->nullable();
        $table->string('salaries_allowances_other_page_no')->nullable();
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
        Schema::dropIfExists('acc_collection_disbursements_report');
    }
}
