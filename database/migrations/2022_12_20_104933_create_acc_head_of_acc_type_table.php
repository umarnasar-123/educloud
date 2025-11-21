<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAccHeadOfAccTypeTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('acc_head_of_acc_type', function (Blueprint $table) {
            $table->id();
            $table->String('company')->nullable();
            $table->String('head_of_acc')->nullable();
            $table->String('head_of_acc_type_code')->nullable();
            $table->String('head_of_acc_type')->nullable();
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
        Schema::dropIfExists('acc_head_of_acc_type');
    }
}
