<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProposedAnnualBudgetTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('proposed_annual_budget', function (Blueprint $table) {
            $table->id();
            $table->string('pab_no')->nullable();
            $table->string('budget_year')->nullable();
            $table->date('date')->nullable();
            $table->string('company_code')->nullable();
            $table->string('faculty_code')->nullable();
            $table->string('project_code')->nullable();
            $table->string('department_code')->nullable();
            $table->string('budget_type_code')->nullable();
            $table->string('budget_group_acc_code')->nullable();
            $table->string('total_amount')->nullable();

            $table->string('saved_as')->nullable();
            $table->integer('items')->nullable();
            $table->tinyInteger('is_active')->nullable();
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
        Schema::dropIfExists('proposed_annual_budget');
    }
}
