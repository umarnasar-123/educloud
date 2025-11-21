<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAccBanksBranchesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('acc_banks_branches', function (Blueprint $table) {
            $table->id();
            $table->String('assign_company')->nullable();
            $table->String('assign_head_office')->nullable();
            $table->String('assign_country')->nullable();
            $table->String('assign_state')->nullable();
            $table->String('assign_city')->nullable();
            $table->String('zone_code')->nullable();
            $table->String('zone_title')->nullable();
            $table->bigInteger('bank_branch_code')->nullable();
            $table->string('bank_branch_title')->nullable();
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
        Schema::dropIfExists('acc_banks_branches');
    }
}
