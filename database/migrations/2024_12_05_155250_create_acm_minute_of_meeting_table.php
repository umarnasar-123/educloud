<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAcmMinuteOfMeetingTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('acm_minute_of_meeting', function (Blueprint $table) {
            $table->id();
            $table->String('acm_id')->nullable();
            $table->String('acm_agenda_id')->nullable();
            $table->String('discussion')->nullable();
            $table->String('resolution')->nullable();
            $table->String('created_by')->nullable();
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
        Schema::dropIfExists('acm_minute_of_meeting');
    }
}
