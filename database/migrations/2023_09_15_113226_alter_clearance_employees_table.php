<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterClearanceEmployeesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('clearance_employees', function (Blueprint $table) {
            
            $table->enum('level1',['P','A','R'])->nullable();
            $table->string('level1_remarks',255)->nullable();
            $table->date('level1_approval_date')->nullable();

            $table->enum('level2',['P','A','R'])->nullable();
            $table->string('level2_remarks',255)->nullable();
            $table->date('level2_approval_date')->nullable();

            $table->enum('level3',['P','A','R'])->nullable();
            $table->string('level3_remarks',255)->nullable();
            $table->date('level3_approval_date')->nullable();

            $table->enum('level4',['P','A','R'])->nullable();
            $table->string('level4_remarks',255)->nullable();
            $table->date('level4_approval_date')->nullable();

            $table->enum('level5',['P','A','R'])->nullable();
            $table->string('level5_remarks',255)->nullable();
            $table->date('level5_approval_date')->nullable();

            $table->enum('level6',['P','A','R'])->nullable();
            $table->string('level6_remarks',255)->nullable();
            $table->date('level6_approval_date')->nullable();

            $table->enum('level7',['P','A','R'])->nullable();
            $table->string('level7_remarks',255)->nullable();
            $table->date('level7_approval_date')->nullable();

            $table->enum('level8',['P','A','R'])->nullable();
            $table->string('level8_remarks',255)->nullable();
            $table->date('level8_approval_date')->nullable();

            $table->enum('level9',['P','A','R'])->nullable();
            $table->string('level9_remarks',255)->nullable();
            $table->date('level9_approval_date')->nullable();

            $table->enum('level10',['P','A','R'])->nullable();
            $table->string('level10_remarks',255)->nullable();
            $table->date('level10_approval_date')->nullable();
            
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('clearance_employees', function (Blueprint $table) {
            $table->dropColumn('level1');
            $table->dropColumn('level1_remarks');
            $table->dropColumn('level1_approval_date');
        });
    }
}
