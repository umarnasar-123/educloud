<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQbPaperFhmsPaperDetail extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('qb_paper_fhms_paper_detail', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('qb_fest_paper_id');
            $table->bigInteger('qb_questions_fhms_id');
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
        Schema::dropIfExists('qb_paper_fhms_paper_detail');
    }
}
