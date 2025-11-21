<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAccGroupAccountsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('acc_group_accounts', function (Blueprint $table) {
            $table->id();
            $table->String('company')->nullable();
            $table->String('chart_of_acc_id')->nullable();
            $table->String('assign_head_acc')->nullable();
            $table->String('group_acc_code')->nullable();
            $table->String('group_acc')->nullable();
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
        Schema::dropIfExists('acc_group_accounts');
    }
}
