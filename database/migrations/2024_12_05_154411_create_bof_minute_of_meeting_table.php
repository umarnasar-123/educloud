<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBofMinuteOfMeetingTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bof_minute_of_meeting', function (Blueprint $table) {
            $table->id();
            $table->String('bof_id')->nullable();
            $table->String('bof_agenda_id')->nullable();
            $table->String('discussion')->nullable();
            $table->String('resolution')->nullable();
            $table->String('send_to_acm')->nullable();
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
        Schema::dropIfExists('bof_minute_of_meeting');
    }
}
