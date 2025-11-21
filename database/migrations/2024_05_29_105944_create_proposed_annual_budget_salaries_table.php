<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProposedAnnualBudgetSalariesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('proposed_annual_budget_salaries', function (Blueprint $table) {
            $table->id();
            $table->date('date')->nullable();
            $table->string('budget_year')->nullable();
            $table->integer('pabs_no')->nullable();
            $table->string('company_code')->nullable();
            $table->string('institute_code')->nullable();
            $table->string('department_code')->nullable();
            $table->string('budget_type')->nullable();
            $table->string('budget_group_acc')->nullable();
            $table->string('budget_item')->nullable();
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
        Schema::dropIfExists('proposed_annual_budget_salaries');
    }
}
