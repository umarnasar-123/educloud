<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAccHeadChartOfAccountsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('acc_head_chart_of_accounts', function (Blueprint $table) {
            $table->id();
            $table->String('acc_id')->nullable();
            $table->String('acc_title')->nullable();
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
        Schema::dropIfExists('acc_head_chart_of_accounts');
    }
}
