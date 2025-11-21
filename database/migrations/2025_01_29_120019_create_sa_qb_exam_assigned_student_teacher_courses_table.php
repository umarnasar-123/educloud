<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSaQbExamAssignedStudentTeacherCoursesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sa_qb_exam_assigned_student_teacher_courses', function (Blueprint $table) {
            $table->id();
            $table->integer('student_id')->nullable();
            $table->integer('teacher_id')->nullable();
            $table->integer('semester_id')->nullable();
            $table->integer('project_id')->nullable();
            $table->integer('faculty_id')->nullable();
            $table->integer('program_id')->nullable();
            $table->integer('offer_no');
            $table->string('status', 20);
            $table->integer('entry_user');
            $table->integer('updated_by_user')->nullable();
            $table->integer('offer_id');
            $table->integer('base_offer_id');
            $table->integer('class_code_id');
            $table->integer('course_id');
            $table->integer('base_course_id');
            $table->string('student_exam_room', 250)->nullable();
            $table->string('mid_attendance_status', 10);
            $table->string('final_attendance_status', 10);
            $table->string('mid_admitcard_status', 10);
            $table->integer('mid_admitcard_user')->nullable();
            $table->integer('final_admitcard_user')->nullable();
            $table->boolean('mid_admitcard_verify')->default(false);
            $table->boolean('final_admitcard_verify')->default(false);
            $table->boolean('student_hide_show_status')->default(0)->nullable();
            $table->boolean('teacher_hide_show_status')->default(0)->nullable();
            $table->boolean('exam_final_hide_show_status')->default(1)->nullable();
            $table->timestamp('Edit_time')->nullable();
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
        Schema::dropIfExists('sa_qb_exam_assigned_student_teacher_courses');
    }
}
