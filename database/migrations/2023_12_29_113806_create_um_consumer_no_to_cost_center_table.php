<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUmConsumerNoToCostCenterTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('um_consumer_no_to_cost_center', function (Blueprint $table) {
            $table->id();
            $table->String('assign_company')->nullable();
            $table->string('assign_project')->nullable();
            $table->string('assign_faculty')->nullable();
            $table->string('assign_institute')->nullable();
            $table->string('assign_department')->nullable();
            $table->string('assign_head_utility')->nullable();
            $table->string('assign_utility_group')->nullable();
            $table->string('assign_utility_type')->nullable();
            $table->string('assign_consumer')->nullable();
            $table->string('account_id')->nullable();
            $table->String('status')->nullable()->default('Active');
            $table->String('created_by')->nullable();
            $table->String('updated_by')->nullable();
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
        Schema::dropIfExists('um_consumer_no_to_cost_center');
    }
}
