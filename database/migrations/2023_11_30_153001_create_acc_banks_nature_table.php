<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAccBanksNatureTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('acc_banks_nature', function (Blueprint $table) {
            $table->id();
            $table->String('assign_company')->nullable();
            $table->string('assign_bank_code')->nullable();
            $table->string('bank_nature_code')->nullable();
            $table->string('bank_nature_name')->nullable();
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
        Schema::dropIfExists('acc_banks_nature');
    }
}
