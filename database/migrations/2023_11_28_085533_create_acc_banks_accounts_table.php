<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAccBanksAccountsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('acc_banks_accounts', function (Blueprint $table) {
            $table->id();
            $table->String('bank_id')->nullable();
            $table->String('bank_title')->nullable();
            $table->String('assign_bank_status')->nullable();
            $table->String('assign_company')->nullable();
            $table->String('assign_bank_branch')->nullable();
            $table->String('assign_country')->nullable();
            $table->String('assign_state')->nullable();
            $table->String('assign_city')->nullable();
            $table->dateTime('account_open_date')->nullable();
            $table->String('bank_iban_no')->nullable();
            $table->String('bank_branch_code')->nullable();
            $table->String('bank_account_no')->nullable();
            $table->String('bank_with_branch_code')->nullable();
            $table->string('currency_code')->nullable();
            $table->String('assign_bank_nature')->nullable();
            $table->String('assign_sub_gl')->nullable();
            $table->String('account_open_letter')->nullable();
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
        Schema::dropIfExists('acc_banks_accounts');
    }
}
