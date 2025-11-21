<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAccAssignChartOfAccountToCompanyTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('acc_assign_chart_of_account_to_company', function (Blueprint $table) {
            $table->id();
            $table->String('company_code')->nullable();
            $table->String('chart_of_acc_id')->nullable();
            $table->String('status')->nullable()->default('Y');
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
        Schema::dropIfExists('acc_assign_chart_of_account_to_company');
    }
}
