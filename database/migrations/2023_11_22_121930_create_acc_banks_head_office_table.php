<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAccBanksHeadOfficeTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('acc_banks_head_office', function (Blueprint $table) {
            $table->id();
            $table->String('assign_company')->nullable();
            $table->String('assign_bank')->nullable();
            $table->String('assign_country')->nullable();
            $table->String('assign_state')->nullable();
            $table->String('assign_city')->nullable();
            $table->String('head_office_code')->nullable();
            $table->string('head_office_title')->nullable();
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
        Schema::dropIfExists('acc_banks_head_office');
    }
}
