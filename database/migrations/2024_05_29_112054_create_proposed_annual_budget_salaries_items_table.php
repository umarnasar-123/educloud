<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProposedAnnualBudgetSalariesItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('proposed_annual_budget_salaries_items', function (Blueprint $table) {
            $table->id();
            $table->string('pabs_id')->nullable();
            $table->string('emp_id')->nullable();
            $table->string('emp_name')->nullable();
            $table->string('grade')->nullable();
            $table->string('designation_id')->nullable();
            $table->string('department_id')->nullable();
            $table->string('gross_salary')->nullable();
            $table->string('increment_rate')->nullable();
            $table->string('total_increment')->nullable();
            $table->string('after_increment')->nullable();
            $table->string('annual_gross_salary')->nullable();
            $table->string('remarks')->nullable();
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
        Schema::dropIfExists('proposed_annual_budget_salaries_items');
    }
}
