<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQbFopPaperDetailsSubjectivesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('qb_fop_paper_details_subjectives', function (Blueprint $table) {
            $table->id();
            $table->string('clo', 20)->nullable();  // 'CLO'
            $table->unsignedBigInteger('qb_fest_paper_id')->nullable();  // 'QB_FEST_PAPER_ID'
            $table->string('difficulty_index_1', 20)->nullable();  // 'DIFFICULTY_INDEX_1'
            $table->string('q_mark_1', 20)->nullable();  // 'Q_MARK_1'
            $table->string('difficulty_index_2', 20)->nullable();  // 'DIFFICULTY_INDEX_2'
            $table->string('q_mark_2', 20)->nullable();  // 'Q_MARK_2'
            $table->string('difficulty_index_3', 20)->nullable();  // 'DIFFICULTY_INDEX_3'
            $table->string('q_mark_3', 20)->nullable();  // 'Q_MARK_3'
            $table->string('clo_row_total_marks', 20)->nullable();  // 'CLO_ROW_TOTAL_MARKS'
            $table->string('topic_name', 4000)->nullable();  // 'TOPIC_NAME'
            $table->string('offer_no', 255)->nullable();  // 'OFFER_NO'
            $table->string('fop_topic_ids', 255)->nullable();  // 'FOP_TOPIC_IDS'
            $table->string('fop_topic_wise_number_of_questions', 255)->nullable();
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
        Schema::dropIfExists('qb_fop_paper_details_subjectives');
    }
}
