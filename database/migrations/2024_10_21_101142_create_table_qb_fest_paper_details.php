<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableQbFestPaperDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('qb_fest_paper_details', function (Blueprint $table) {
            $table->id();
            $table->string('clo', 20)->nullable();
            $table->bigInteger('qb_fest_paper_id'); // NUMBER(10,0) for USER_ID
            for ($i=1; $i <=3 ; $i++) {
                $table->string('difficulty_index_'.$i, 20)->nullable();
                $table->string('q_mark_'.$i, 20)->nullable();
            }
            $table->string('clo_row_total_marks', 20)->nullable();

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
        Schema::dropIfExists('qb_fest_paper_details');
    }
}
