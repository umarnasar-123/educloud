<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUmAssignItemAndVendorAccTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('um_assign_item_and_vendor_acc', function (Blueprint $table) {

            $table->id();
            $table->String('assign_company')->nullable();
            $table->String('assign_head_utility')->nullable();
            $table->String('assign_utility_type')->nullable();
            $table->String('assign_utility_group')->nullable();
            $table->string('assign_sub_gl_acc')->nullable();
            $table->string('assign_vendor_acc')->nullable();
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
        Schema::dropIfExists('um_assign_item_and_vendor_acc');
    }
}
