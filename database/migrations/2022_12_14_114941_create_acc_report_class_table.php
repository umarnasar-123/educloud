<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAccReportClassTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('acc_report_class', function (Blueprint $table) {
            $table->id();
            $table->String('assign_company')->nullable();
            $table->String('assign_head_title')->nullable();
            $table->String('define_class_code')->nullable();
            $table->String('define_class')->nullable();
            $table->String('status')->nullable()->default('Y');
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
        Schema::dropIfExists('acc_report_class');
    }
}
