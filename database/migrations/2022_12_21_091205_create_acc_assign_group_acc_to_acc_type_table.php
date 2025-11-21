<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAccAssignGroupAccToAccTypeTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('acc_assign_group_acc_to_acc_type', function (Blueprint $table) {
            $table->id();
            $table->String('company')->nullable();
            $table->String('report_head_title')->nullable();
            $table->String('report_class')->nullable();
            $table->String('assign_head_acc')->nullable();
            $table->String('head_acc_type')->nullable();
            $table->String('assign_group_acc')->nullable();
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
        Schema::dropIfExists('acc_assign_group_acc_to_acc_type');
    }
}
