<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAnnualBudgetOfExtStdItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('annual_budget_of_ext_std_items', function (Blueprint $table) {
            $table->id();
            $table->string('pabes_id')->nullable();
            $table->string('program')->nullable();
            $table->string('semester')->nullable();
            $table->string('degree_duration_year')->nullable();
            $table->string('class_offer_type')->nullable();
            $table->string('fee_fall')->nullable();
            $table->string('fee_spring')->nullable();
            $table->string('exist_std_fall')->nullable();
            $table->string('exist_std_spring')->nullable();
            $table->string('total_fee_fall')->nullable();
            $table->string('total_fee_spring')->nullable();
            $table->string('total')->nullable();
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
        Schema::dropIfExists('annual_budget_of_ext_std_items');
    }
}
