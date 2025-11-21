<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQbAnswersFestTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('qb_answers_fest', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('q_id'); // NUMBER(10,0) for Q_ID
            $table->string('opt1', 255); // VARCHAR2(255 BYTE) for OPT1
            $table->string('opt1_status', 255); // VARCHAR2(255 BYTE) for OPT1_STATUS
            $table->string('opt2', 255); // VARCHAR2(255 BYTE) for OPT2
            $table->string('opt2_status', 255); // VARCHAR2(255 BYTE) for OPT2_STATUS
            $table->string('opt3', 255); // VARCHAR2(255 BYTE) for OPT3
            $table->string('opt3_status', 255); // VARCHAR2(255 BYTE) for OPT3_STATUS
            $table->string('opt4', 255); // VARCHAR2(255 BYTE) for OPT4
            $table->string('opt4_status', 255); // VARCHAR2(255 BYTE) for OPT4_STATUS
            $table->string('opt5', 255)->nullable(); // VARCHAR2(255 BYTE) for OPT5
            $table->string('opt5_status', 255)->nullable(); // VARCHAR2(255 BYTE) for OPT5_STATUS
            $table->timestamp('created_at')->nullable(); // TIMESTAMP(6) for CREATED_AT
            $table->timestamp('updated_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('qb_answers_fest');
    }
}
