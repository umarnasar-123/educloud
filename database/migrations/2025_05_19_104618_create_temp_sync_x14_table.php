<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTempSyncX14Table extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('temp_sync_x14', function (Blueprint $table) {
            $table->id();
             $table->text('qids_json');
            $table->dateTime('click_time');
            $table->text('r_m_dindex_json');
            $table->integer('faculty_id');
            $table->integer('program_id');
            $table->integer('course_id');
            $table->integer('offer_no');
            $table->string('click_id');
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
        Schema::dropIfExists('temp_sync_x14');
    }
}
