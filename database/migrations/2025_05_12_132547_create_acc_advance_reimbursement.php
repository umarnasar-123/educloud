<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAccAdvanceReimbursement extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('acc_advance_reimbursement', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('rfr_no')->unique();
            $table->string('posting_date');
            $table->string('company_code')->nullable();
            $table->unsignedBigInteger('emp_id')->nullable();
            $table->string('emp_name')->nullable();
            $table->string('bank_name')->nullable();
            $table->string('bank_account_no')->nullable();
            $table->string('iban_no')->nullable();
            $table->unsignedBigInteger('gl_acc_id')->nullable();
            $table->decimal('amount', 15, 2)->nullable(); 
            $table->text('description')->nullable();
            $table->string('all_documents')->nullable();
            $table->string('status')->default('Pending'); 
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->string('created_at')->nullable();
            $table->string('updated_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('acc_advance_reimbursement');
    }
}
