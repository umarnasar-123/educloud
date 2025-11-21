<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHospitalClosingRecordsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hospital_closing_records', function (Blueprint $table) {
            $table->id();
            $table->integer('c_one',false);
            $table->integer('c_two',false);
            $table->integer('c_five',false);
            $table->integer('n_twenty',false);
            $table->integer('n_ten',false);
            $table->integer('n_fifty',false);
            $table->integer('n_seventy_five',false);
            $table->integer('n_hundred',false);
            $table->integer('n_five_hundred',false);
            $table->integer('n_thousand',false);
            $table->integer('n_five_thousand',false);
            $table->date('closing_date');
            $table->string('closing_sum');
            $table->string('entry_user');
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
        Schema::dropIfExists('hospital_closing_records');
    }
}
