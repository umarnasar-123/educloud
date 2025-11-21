<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAccBanksInstrumentTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('acc_banks_instrument', function (Blueprint $table) {
            $table->id();
            $table->String('bank_instrument_id')->nullable();
            $table->String('assign_company')->nullable();
            $table->String('assign_bank_branch')->nullable();
            $table->String('assign_bank')->nullable();
            $table->String('assign_instrument_type')->nullable();
            $table->String('assign_instrument_cancel_type')->nullable();
            $table->String('assign_instrument_lots')->nullable();
            $table->String('bank_instrument_no')->nullable();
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
        Schema::dropIfExists('acc_banks_instrument');
    }
}
