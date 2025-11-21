<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAccParticularsForReportClassTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('acc_particulars_for_report_class', function (Blueprint $table) {
            $table->id();
            $table->String('company')->nullable();
            $table->String('particulars_code')->nullable();
            $table->String('particulars_class')->nullable();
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
        Schema::dropIfExists('acc_particulars_for_report_class');
    }
}
