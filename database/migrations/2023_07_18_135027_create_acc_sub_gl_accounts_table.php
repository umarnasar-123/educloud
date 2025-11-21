<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAccSubGlAccountsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('acc_sub_gl_accounts', function (Blueprint $table) {
            $table->id();
            $table->String('company')->nullable();
            $table->String('chart_of_acc_id')->nullable();
            $table->String('head_acc_type')->nullable();
            $table->String('gl_acc')->nullable();
            $table->String('group_acc_budgeting')->nullable();
            $table->String('gl_acc_nature_code')->nullable();
            $table->String('sub_gl_acc_code')->nullable();
            $table->String('sub_gl_acc')->nullable();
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
        Schema::dropIfExists('acc_sub_gl_accounts');
    }
}
