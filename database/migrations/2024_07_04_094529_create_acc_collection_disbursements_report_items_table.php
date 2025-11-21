<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAccCollectionDisbursementsReportItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('acc_collection_disbursements_report_items', function (Blueprint $table) {
            $table->id();
            $table->string('pabr_id')->nullable();
                   $table->string('other_expenses_detail_group_acc')->nullable();
                   $table->integer('other_expenses_audited')->nullable();
                   $table->integer('other_expenses_budget')->nullable();
                   $table->integer('other_expenses_actual')->nullable();
                   $table->integer('other_expenses_projected')->nullable();
                   $table->integer('other_expenses_actual_projected')->nullable();
                   $table->integer('other_expenses_surplus')->nullable();
                   $table->string('other_expenses_utilized')->nullable();
                   $table->string('other_expenses_page_no')->nullable();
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
        Schema::dropIfExists('acc_collection_disbursements_report_items');
    }
}
