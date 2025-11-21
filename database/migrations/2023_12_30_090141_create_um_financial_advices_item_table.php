<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUmFinancialAdvicesItemTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('um_financial_advices_item', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('ufa_id');
            $table->foreign('ufa_id')->references('id')->on('um_financial_advices')->onDelete('cascade');
            $table->String('department_id')->nullable();
            $table->String('consumer_no')->nullable();
            $table->String('measurement_unit')->nullable();
            $table->String('total_qty')->nullable();
            $table->String('price_per_unit')->nullable();
            $table->String('total_unit_amount')->nullable();
            $table->String('other_charges')->nullable();
            $table->String('adv_income_tax')->nullable();
            $table->String('total_bill_amount')->nullable();
            $table->String('upload_file')->nullable();
            $table->String('status')->nullable()->default('Active');
            $table->String('created_by')->nullable();
            $table->String('updated_by')->nullable();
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
        Schema::dropIfExists('um_financial_advices_item');
    }
}
