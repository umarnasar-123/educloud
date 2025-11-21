<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAccBanksProfileTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('acc_banks_profile', function (Blueprint $table) {
            $table->id();
            $table->String('assign_bank')->nullable();
            // $table->String('bank_title')->nullable();
            $table->String('assign_company')->nullable();
            $table->String('assign_bank_branch')->nullable();
            $table->String('assign_country')->nullable();
            // $table->String('assign_province')->nullable();
            $table->String('assign_state')->nullable();
            $table->String('assign_city')->nullable();
            $table->String('bank_ntn_no')->nullable();
            $table->String('srb_no')->nullable();
            $table->String('gst_no')->nullable();
            $table->String('wboc_no')->nullable();
            $table->String('fax_no')->nullable();
            $table->bigInteger('mobile_no')->nullable();
            $table->bigInteger('head_office_phone')->nullable();
            $table->String('head_office_email')->nullable();
            $table->bigInteger('branch_phone')->nullable();
            $table->String('branch_address')->nullable();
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
        Schema::dropIfExists('acc_banks_profile');
    }
}
