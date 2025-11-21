<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAccAssignSubGlAccBudgetGroupAccTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('acc_assign_sub_gl_acc_budget_group_acc', function (Blueprint $table) {
            $table->id();
            $table->String('company')->nullable();
            $table->String('report_head_title')->nullable();
            $table->String('report_class')->nullable();
            $table->String('particular_budget_head')->nullable();
            $table->String('budget_head_acc_code')->nullable();
            $table->String('budget_acc_type_code')->nullable();
            $table->String('budget_group_acc_code')->nullable();
            $table->String('sub_gl_acc_code')->nullable();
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
        Schema::dropIfExists('acc_assign_sub_gl_acc_budget_group_acc');
    }
}
