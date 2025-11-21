<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProposedAnnualBudgetVacantItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('proposed_annual_budget_vacant_items', function (Blueprint $table) {
            $table->id();
            $table->string('pabvp_id')->nullable();
            $table->string('department_id')->nullable();
            $table->string('required_position')->nullable();
            $table->string('grade')->nullable();
            $table->string('nature_position')->nullable();
            $table->string('month_salary')->nullable();
            $table->string('no_of_position')->nullable();
            $table->string('budget_month')->nullable();
            $table->string('total_annua_budget')->nullable();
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
        Schema::dropIfExists('proposed_annual_budget_vacant_items');
    }
}
