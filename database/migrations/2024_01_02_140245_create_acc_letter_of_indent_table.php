<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAccLetterOfIndentTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('acc_letter_of_indent', function (Blueprint $table) {
            $table->id();
            $table->String('loi_no')->nullable();
            $table->date('date')->nullable();
            $table->String('budget_year')->nullable();
            $table->String('budget_status_by_total_cost')->nullable();
            $table->String('budget_short_by_rs')->nullable();
            $table->String('company_code')->nullable();
            $table->String('project_id')->nullable();
            $table->String('institute_id')->nullable();
            $table->String('faculty_id')->nullable();
            $table->String('group_acc_id')->nullable();
            $table->String('gl_acc_id')->nullable();
            $table->String('description')->nullable();
            $table->String('department_id')->nullable();
            $table->String('item_code')->nullable();
            $table->String('fixed_assets_tag_no')->nullable();
            $table->String('measurement_of_unit_code')->nullable();
            $table->String('total_qty')->nullable();
            $table->String('required_qty')->nullable();
            $table->String('brand')->nullable();
            $table->String('item_specification')->nullable();
            $table->String('price_of_last_item_purchased')->nullable();
            $table->String('total_cost_by_last_item_purchased')->nullable();
            $table->String('budget_available')->nullable();
            $table->String('budget_status_by_item')->nullable();
            $table->String('verification_by_store')->nullable();
            $table->String('admin_approval_status_code')->nullable();
            $table->String('reject_reason')->nullable();
            $table->String('remarks_of_store')->nullable();
            $table->String('remarks_of_tech_dept')->nullable();
            $table->String('remarks_of_admin')->nullable();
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
        Schema::dropIfExists('acc_letter_of_indent');
    }
}
