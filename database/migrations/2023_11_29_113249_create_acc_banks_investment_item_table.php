<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAccBanksInvestmentItemTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('acc_banks_investment_item', function (Blueprint $table) {
            $table->id();
            $table->String('assign_company')->nullable();
            $table->String('assign_investment')->nullable();
            $table->String('assign_investment_type')->nullable();
            $table->String('assign_investment_group')->nullable();
            $table->String('assign_investment_group_class')->nullable();
            $table->String('assign_investment_gl')->nullable();
            $table->String('investment_title')->nullable();
            $table->String('investment_detail')->nullable();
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
        Schema::dropIfExists('acc_banks_investment_item');
    }
}
