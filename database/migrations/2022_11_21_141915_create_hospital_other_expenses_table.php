<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHospitalOtherExpensesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hospital_other_expenses', function (Blueprint $table) {
            $table->id();
            $table->integer('expense_amount',false);
            $table->string('expense_name');
            $table->string('expense_description');
            $table->enum('ttransaction_status', ['paid','unpaid'])->default('unpaid');
            $table->date('transaction_date');
            $table->integer('tranaction_id',false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('hospital_other_expenses');
    }
}
