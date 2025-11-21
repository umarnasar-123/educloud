<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRequestForQuotationTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('request_for_quotation', function (Blueprint $table) {
            $table->id();
            $table->date('date')->nullable();
            $table->String('assign_company')->nullable();
            // $table->String('assign_project')->nullable();
            // $table->string('assign_faculty')->nullable();
            // $table->string('assign_institute')->nullable();
            $table->string('assign_group_acc')->nullable();
            $table->string('description')->nullable();
            $table->String('status')->nullable()->default('Active');
            $table->String('created_by')->nullable();
            $table->String('updated_by')->nullable();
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
        Schema::dropIfExists('request_for_quotation');
    }
}
