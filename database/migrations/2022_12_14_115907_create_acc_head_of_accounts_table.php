<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAccHeadOfAccountsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('acc_head_of_accounts', function (Blueprint $table) {
            $table->id();
            $table->String('assign_company')->nullable();
            $table->String('chart_of_acc_id')->nullable();
            $table->String('head_acc_code')->nullable();
            $table->String('head_acc')->nullable();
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
        Schema::dropIfExists('acc_head_of_accounts');
    }
}
