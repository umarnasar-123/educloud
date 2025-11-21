<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAccAssignNoRangeVtAutoVoucheridTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('acc_assign_no_range_vt_auto_voucherid', function (Blueprint $table) {
            $table->id();
            $table->String('company_code')->nullable();
            $table->String('voucher_code')->nullable();
            $table->String('range_from')->nullable();
            $table->String('range_to')->nullable();
            $table->String('financial_year_code')->nullable();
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
        Schema::dropIfExists('acc_assign_no_range_vt_auto_voucherid');
    }
}
