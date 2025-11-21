<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUmFinancialAdvicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('um_financial_advices', function (Blueprint $table) {
            $table->id();
            $table->String('ufa_no')->nullable();
            $table->date('billing_month')->nullable();
            $table->date('posting_date')->nullable();
            $table->String('assign_company')->nullable();
            $table->String('assign_project')->nullable();
            $table->String('assign_faculty')->nullable();
            $table->String('assign_institute')->nullable();
            $table->String('assign_utility_type')->nullable();
            $table->String('descriptions')->nullable();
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
        Schema::dropIfExists('um_financial_advices');
    }
}
