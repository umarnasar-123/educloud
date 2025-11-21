<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAccGlAccountsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('acc_gl_accounts', function (Blueprint $table) {
            $table->id();
            $table->String('company')->nullable();
            $table->String('chart_of_acc_id')->nullable();
            $table->String('report_head_title')->nullable();
            $table->String('report_class')->nullable();
            $table->String('p_head_acc')->nullable();
            $table->String('assign_head_acc')->nullable();
            $table->String('head_acc_type')->nullable();
            $table->String('group_acc_is_bs')->nullable();
            $table->String('group_acc_cash_flow')->nullable();
            $table->String('group_acc_budgeting')->nullable();
            $table->String('gl_acc')->nullable();
            $table->String('acc_type')->nullable();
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
        Schema::dropIfExists('acc_gl_accounts');
    }
}
