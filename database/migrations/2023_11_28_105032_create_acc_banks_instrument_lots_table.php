<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAccBanksInstrumentLotsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('acc_banks_instrument_lots', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('assign_instrument_lots_id')->nullable();
            $table->String('assign_company')->nullable();
            $table->String('assign_bank_branch')->nullable();
            $table->String('assign_bank')->nullable();
            $table->String('assign_bank_iban_no')->nullable();
            $table->String('assign_bank_account')->nullable();
            $table->String('assign_instrument_type')->nullable();
            $table->String('assign_bank_range_from')->nullable();
            $table->String('assign_bank_range_to')->nullable();
            $table->String('assign_gl')->nullable();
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
        Schema::dropIfExists('acc_banks_instrument_lots');
    }
}
