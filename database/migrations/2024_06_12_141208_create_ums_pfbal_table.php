<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUmsPfbalTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ums_pfbal', function (Blueprint $table) {
            $table->id();
            $table->string('EMP_CODE')->nullable();
            $table->string('LOAN')->nullable();
            $table->string('TYPE')->nullable();
            $table->string('TLOAN')->nullable();
            $table->string('INST')->nullable();
            $table->string('TMONTH')->nullable();
            $table->string('SDATE')->nullable();
            $table->string('EDATE')->nullable();
            $table->string('CLEARED')->nullable();
            $table->string('REMARKS')->nullable();
            $table->string('GURANTER_CODE')->nullable();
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
        Schema::dropIfExists('ums_pfbal');
    }
}
