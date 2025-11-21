<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAccChartOfAccountAssignToHeadsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('acc_chart_of_account_assign_to_heads', function (Blueprint $table) {
            $table->id();
            $table->String('head_chart_of_acc_id')->nullable();
            $table->String('assign_company')->nullable();
            $table->String('assign_chart_of_acc_id')->nullable();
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
        Schema::dropIfExists('acc_chart_of_account_assign_to_heads');
    }
}
