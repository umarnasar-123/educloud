<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRefundTypesAssignSubglTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('refund_types_assign_subgl', function (Blueprint $table) {
            $table->integer('sub_gl_debit');
            $table->string('return_types_id');
            $table->integer('sub_gl_credit')->unique();
            $table->integer('sub_gl_bank')->unique();
            $table->softDeletes(); // To enable soft delete
            $table->timestamps();

            // Composite primary key
            $table->primary(['sub_gl_debit', 'return_types_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('refund_types_assign_subgl');
    }
}
