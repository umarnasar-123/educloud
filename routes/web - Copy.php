<?php

use App\Http\Controllers\Academia\ACLCheckController;
use App\Http\Controllers\Academia\Admissions\Dashboard;
use App\Http\Controllers\Academia\Batches\BatchCoursePlan\BatchCoursePlanController;
use App\Http\Controllers\Academia\Batches\BatchDefinition\BatchDefinitionController;
use App\Http\Controllers\Academia\Batches\BatchesClassCodeGrade\BatchesClassCodeGradeController;
use App\Http\Controllers\Academia\Batches\BatchPromotions\BatchPromotionsController;
use App\Http\Controllers\Academia\Programs\ProgramAccessToProjectController;
use App\Http\Controllers\Academia\Programs\ProgramAccessToUserController;
use App\Http\Controllers\Academia\Programs\ProgramController;
use App\Http\Controllers\Academia\Programs\ProgramEligibilityCriteriaController;
use App\Http\Controllers\Academia\Programs\SemesterController;
use App\Http\Controllers\Api\ACLController;
use App\Http\Controllers\PurchaseRequest\PurchaseRequestController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebWarehouseAddProductVendorController;
use App\Http\Controllers\WebWarehouseAddProductUnitController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

//Route::get('/', function () {
//    return view('welcome');
//});
Route::get('/login', function () {
    return view('login.login');
});
Route::get('/test/run','Test\RunController@testRun')->name('test-run');
Route::get('/test/run/check','Test\RunController@checkEL')->name('test-run-check');
Route::get('/test/run/problem','Test\RunController@elProblem')->name('test-run-problem');





Route::get('/','UsersController@login')->name('login');
Route::get('/login','UsersController@login')->name('login');
Route::post('/attemptLogin','UsersController@attemptLogin')->name('attempt_Login');

Route::get('/att/alert', 'AttAlertController@AttAlert')->name('att-alert');
Route::post('/std_attemptLogin', 'College\ClgStudentLoginController@stdAttemptLogin')->name('std_attemptLogin');
Route::get('/clg_std_login', 'College\ClgStudentLoginController@stdLogin')->name('clg_std_login');
Route::get('/convocation', 'Convocation\ConvocationController@studentLogin')->name('convocation-login');
Route::get('/degree/dashboard', 'DegreeAward\DegreeAwardController@StudentLoginCheck')
    ->name('degree-login-attempt');
Route::get('/degree/award', 'DegreeAward\DegreeAwardController@studentLogin')->name('degree-login');
Route::get('/convocation/dashboard', 'Convocation\ConvocationController@StudentLoginCheck')
    ->name('convocation-login-attempt');
Route::post('/convocation/save', 'Convocation\ConvocationController@guest_add')
    ->name('convocation-save');
Route::get('/convocation/pdf', 'Convocation\ConvocationController@convocation_card')
    ->name('convocation-pdf');
Route::post('/ums_hamdard/public/ord/transactionMode', 'Convocation\ConvocationController@glcot');

Route::group(['middleware' => ['web', 'employees']], function () {

    //SUPER ADMIN START************************
    Route::get('/university/management/dashboard','SuperAdmin\superadminController@superAdminDashboard')->name('super-admin-dashboard');

    //ADMISSION
    Route::get('/HU/admission/dashboard','SuperAdmin\Admission\AdmissionDashboardController@admissionDashboard')->name('hu-admission-dashboard');
    Route::get('/HU/hr/dashboard','SuperAdmin\Hr\HrDashboardController@hrDashboard')->name('hu-hr-dashboard');

    //SUPER ADMIN END**************************


    Route::get('/complaint/create','ComplaintManagement\ComplaintManagementController@complaint_create')->name('complaint-type-create');
    Route::get('/complaint/usercomplainhistory/{id}','ComplaintManagement\ComplaintManagementController@userComphistory')->name('user-complain-history');
    Route::get('/complaint/list','ComplaintManagement\ComplaintManagementController@complaint_list')->name('complaint_list');
    Route::post('/complaint/userMesg','ComplaintManagement\ComplaintManagementController@userMesg')->name('userMesg');
    Route::post('/complaint/store','ComplaintManagement\ComplaintManagementController@complaint_create_store')->name('complaint-stores');

    //Examination
    Route::get('/printt/obe/sheet','Examination\ExaminationController@printObeSheet')->name('/printt/obe/sheet');
    Route::post('/printt/non/obe/sheet','Examination\ExaminationController@printnonObeSheet')->name('print-non-obe');
    Route::get('/exam/result/submission', 'Examination\ExaminationController@index')->name('/exam/result/submission');
    Route::post('/exam/result/submission/show', 'Examination\ExaminationController@getResultSheet')->name('/exam/result/submission/show');
    Route::get('/session/type/list', 'Examination\ExamSessionTypeController@index')->name('session/type/list');
    Route::get('/session/type/create', 'Examination\ExamSessionTypeController@create')->name('session/type/create');
    Route::post('/session/type/store', 'Examination\ExamSessionTypeController@store')->name('session/type/store');
    Route::get('/mutiple/exam/posting','Examination\MultipleExamPostingController@index')->name('/mutiple/exam/posting');
    Route::post('/mutiple/exam/posting/show','Examination\MultipleExamPostingController@getMulptipleExamPosting')->name('/mutiple/exam/posting/show');
    Route::post('/mutiple/exam/posting/complete','Examination\MultipleExamPostingController@multiplePosting')->name('exam-posting-completed');
    Route::get('/single/exam/posting','Examination\SingleExamPostingController@index')->name('/single/exam/posting');
    Route::post('/single/exam/posting/show','Examination\SingleExamPostingController@exam_posting_result')->name('exam-posting-show');
    Route::post('/single/exam/posting/completed','Examination\SingleExamPostingController@singlePosting')->name('single-posting-completed');
    Route::get('/sheet_to/pending/status','Examination\CompletedPendingSheetController@index')->name('/sheet_to/pending/status');
    Route::post('/sheet_to/pending/status/result','Examination\CompletedPendingSheetController@result')->name('sheet-status-result');
    Route::post('/sheet_to/pending/status/completed','Examination\CompletedPendingSheetController@completedSheet')->name('sheet-complete-result');
    Route::get('/posted_sheet_to/pending/status','Examination\PostedPendingSheetController@index')->name('/posted_sheet_to/pending/status');
    Route::post('/posted_sheet_to/pending/status/result','Examination\PostedPendingSheetController@result')->name('status-result');
    Route::post('/posted_sheet_to/pending/status/completed','Examination\PostedPendingSheetController@postedSheetPending')->name('posted-sheet-result');
    Route::get('/edit/sessional/examsheet','Examination\EditSessionalExamSheetController@index')->name('/edit/sessional/examsheet');
    Route::get('/edit/previous/exam/data','Examination\EditSessionalExamSheetController@index')->name('/edit/previous/exam/data');
    Route::get('/edit/egrade/exam/data','Examination\EditEGradeExamDataController@index')->name('/edit/egrade/exam/data');
    Route::get('/create/egrade/exam/data','Examination\EditEGradeExamDataController@create')->name('/create/egrade/exam/data');
    Route::get('/get/egrade/exam/data','Examination\EditEGradeExamDataController@getEgradeExamData')->name('/get/egrade/exam/data');
    Route::get('/get/coursewise/exam/data','Examination\EditCourseWiseExamDataController@getCouseWiseExamData')->name('/get/coursewise/exam/data');
    Route::get('/coursewise/exam/data/list','Examination\EditCourseWiseExamDataController@index')->name('/coursewise/exam/data/list');
    Route::get('/coursewise/exam/data/create','Examination\EditCourseWiseExamDataController@create')->name('/coursewise/exam/data/list');
    Route::get('/add_edit/offer/type','Examination\AddEditOfferType@index')->name('/add_edit/offer/type');
    Route::get('/get/offer/type','Examination\AddEditOfferType@getOfferExamData')->name('/get/offer/type');
    Route::get('/elective/course/list','Examination\ElectiveCoursesController@index')->name('/elective/course/list');
    Route::get('/get/elective/course','Examination\ElectiveCoursesController@getElectiveCourseSem')->name('/get/elective/course');
    Route::get('/get/igrade/course','Examination\SetIGradeCoursesController@getIgradeExamData')->name('/get/igrade/course');
    Route::get('/igrade/course/list','Examination\SetIGradeCoursesController@index')->name('/igrade/course/list');
    Route::get('/get/multiple/exam','Examination\MultipleExamPostingController@getMulptipleExamPosting')->name('/get/multiple/exam');
    Route::get('/add/edit/exam','Examination\PostedExamManagement\EditPreviousExamDataController@index')->name('/add/edit/exam');
    Route::post('/add/edit/result','Examination\PostedExamManagement\EditPreviousExamDataController@search_result')->name('previous-result-exam');
    Route::get('/add/edit/egrade','Examination\PostedExamManagement\EgradeExamDataController@create')->name('egrade-exam');
    Route::get('/add/egrade/exam','Examination\PostedExamManagement\EgradeExamDataController@new_data')->name('enter-egrade-exam');
    Route::post('/add/edit/egrade/result','Examination\PostedExamManagement\EgradeExamDataController@index')->name('egrade-exam-result');
    Route::get('/add/exam/data','Examination\PostedExamManagement\EditExamDataController@create')->name('add-exam-data');
    Route::post('/add/exam/data/result','Examination\PostedExamManagement\EditExamDataController@result')->name('exam-data-result');
    Route::get('/add/offer/type','Examination\PostedExamManagement\EditOfferTypeController@create')->name('add-offer-data');
    Route::post('/add/offer/type/result','Examination\PostedExamManagement\EditOfferTypeController@result')->name('offer-data-result');
    Route::get('/set/elective/course','Examination\PostedExamManagement\ElectiveCorseController@create')->name('add-exam-data');
    Route::post('/set/elective/course/result','Examination\PostedExamManagement\ElectiveCorseController@result')->name('exam-data-results');
    Route::get('/temp/not/show','Examination\PostedExamManagement\TemporaryNotResultController@create')->name('show-temp-data');
    Route::post('/set/elective/course/result','Examination\PostedExamManagement\ElectiveCorseController@result')->name('exam-data-results');
    Route::get('/withheld/students','Examination\PostedExamManagement\WithHeldStudentController@create')->name('withheld-studnets');
    Route::get('/papercoe/status','Examination\ExamSchedule\ExamDownloadController@create')->name('paper-coe-status');
    Route::post('/papercoe/result','Examination\ExamSchedule\ExamDownloadController@result')->name('paper-coe-result');
    Route::get('/papersubmit/record','Examination\ExamSchedule\PaperSubmissionController@create')->name('paper-record-status');
    Route::post('/papersubmit/result','Examination\ExamSchedule\PaperSubmissionController@result')->name('paper-record-result');
    Route::get('/timetable/generate','Examination\ExamSchedule\TimeTableController@create')->name('time-table-generate');
    Route::post('/timetable/result','Examination\ExamSchedule\TimeTableController@result')->name('time-table-result');
    Route::get('/onlinepaper/generate','Examination\ExamSchedule\OnlinePaperController@create')->name('time-table-generate');
    Route::get('/paperprint/generate','Examination\ExamSchedule\OnlineScheduleController@create')->name('paper-print-generate');
    Route::post('/paperprint/generatess','Examination\ExamSchedule\OnlineScheduleController@result')->name('paper-print-result');
    Route::get('/offered/courses/report','Examination\PostedExamManagement\EditPreviousExamDataController@offered_courses')->name('offered-courses');
    Route::post('/offered/courses/result','Examination\PostedExamManagement\EditPreviousExamDataController@offered_result')->name('offered-courses-result');
    Route::get('/offered/courses/pdf','Examination\PostedExamManagement\EditPreviousExamDataController@offered_course_result')->name('offered-courses-pdf');
    Route::get('/passout/students','Examination\PassoutListController@index')->name('passout-students');
    Route::get('/e-grade-exam-entry-view','StudentCenter\StudentExamController@egradeExamEntry')->name('e-grade-exam-entry-view');
    Route::get('/onlinepaper/submission','Examination\OnlinePaper\OnlinePaperController@index')->name('online-paper');
    Route::post('/onlinepaper/submission/result','Examination\OnlinePaper\OnlinePaperController@result')->name('online-paper-result');
    Route::post('/onlinepaper/delete','Examination\OnlinePaper\OnlinePaperController@deletePaper')->name('online-paper-delete');
    Route::get('/enter/student/attendances','Examination\OnlinePaper\StudentAttendanceController@index')->name('online-attendances');
    Route::get('/view/attendance','Examination\OnlinePaper\StudentAttendanceController@newAttendance')->name('enter_attendace');
    Route::post('/record/attendance','Examination\OnlinePaper\StudentAttendanceController@recordAttendance')->name('record_attendace');
    Route::post('/student/attendance/report/details','Examination\OnlinePaper\StudentAttendanceController@studentAttendanceDetailReport')->name('show-attendance-student');
    Route::post('edit/record/attendance','Examination\OnlinePaper\StudentAttendanceController@editRecordAttendance')->name('edit_record_attendace');
    Route::post('/mark/absent','Examination\OnlinePaper\StudentAttendanceController@absentAllStudent')->name('mark_absent');
    Route::post('/mark/present','Examination\OnlinePaper\StudentAttendanceController@presentAllStudent')->name('mark_present');
    Route::get('/enter/student/exam','Examination\OnlinePaper\StudentExamController@index')->name('online-exams');
    Route::post('/enter/student/exam/result','Examination\OnlinePaper\StudentExamController@result')->name('online-exam-result');
    Route::post('/enter/student/assesment/type','Examination\OnlinePaper\StudentExamController@assesment_type')->name('assesment_types');
    Route::get('/change/teacher/offer','Examination\OnlinePaper\StudentExamController@teacherOfferApplied')->name('applied-teacher-offer');
    Route::post('/change/teacher/result','Examination\OnlinePaper\StudentExamController@teacherOfferAppliedUpdate')->name('change-teacher-offer');
    Route::get('/classes/teacher/taught','Examination\OnlinePaper\ClassesTaughtController@index')->name('teacher-classes-taught');
    Route::get('/classes/teacher/schedule','Examination\OnlinePaper\ClassesScheduleController@index')->name('teacher-classes-schedule');
    Route::get('/teacher/exam/schedule','Examination\OnlinePaper\ExamScheduleController@index')->name('teacher-exam-schedule');
    Route::get('/managing/course/content','Examination\OnlinePaper\ManagingCourseController@index')->name('manage-course-content');

    //Examination AJAX
    Route::post('markabsent','Examination\OnlinePaper\StudentAttendanceController@absentStudents')->name('mark_absent');
    Route::post('markpresent','Examination\OnlinePaper\StudentAttendanceController@presentStudents')->name('mark_present');
    Route::post('updateattendance','Examination\OnlinePaper\StudentAttendanceController@updateattendance')->name('mark_attendance');
    Route::post('getexamprogram','Examination\ExaminationController@getexamprogram')->name('getexamprogram');
    Route::post('getexamdept','Examination\PostedExamManagement\EditPreviousExamDataController@getexamdept')->name('getexamdept');
    Route::post('getexamprg','Examination\PostedExamManagement\EditPreviousExamDataController@getexamprg')->name('getexamprg');
    Route::post('getfacultyprg','Examination\PassoutListController@getfacultyprg')->name('getfacultyprg');
    Route::post('getexambatch','Examination\PostedExamManagement\EditPreviousExamDataController@getexambatch')->name('getexambatch');
    Route::post('getexamcourse','Examination\PostedExamManagement\EditPreviousExamDataController@getexamcourse')->name('getexamcourse');



    //College
//**************************College CRud Routes****************************************************
    Route::get('/convocation/statistics','Convocation\ConvocationController@ConvocationCountDashboard')->name('convocation-statistics');
    Route::get('/convocation/report','Convocation\ConvocationController@ConvocationReport')->name('convocation-report');
    Route::get('/convocation/report/postion','Convocation\ConvocationController@ConvocationReportPosition')->name('convocation-report-position');
    Route::get('/convocation/report/module/pdf','Convocation\ConvocationController@convocation_report')
        ->name('convocation-report-pdf');
    Route::get('/convocation/report/position/pdf','Convocation\ConvocationController@convocation_position_report')
        ->name('convocation-report-postion-pdf');
    Route::post('/convocation/report/result','Convocation\ConvocationController@ConvocationReportResult')->name('convocation-result');
    Route::post('/convocation/report/position/result','Convocation\ConvocationController@ConvocationReportPositionResult')->name('convocation-position-result');
    Route::post('/getprogramss', 'Convocation\ConvocationController@getprogramm')->name('getprogramss');
    Route::get('/std_dashboard', 'College\StdDashboardController@create')->name('college');
    Route::get('/clg_std_attendance', 'College\StdDashboardController@student_attendance')->name('clg_std_attendance');
    Route::get('/clg_attendance_list', 'College\StdDashboardController@student_attendance_list')->name('clg_attendance_list');
    Route::get('/get_class_attendance ', 'College\StdDashboardController@getAttendance')->name('get_class_attendance');
    Route::get('/college/report', 'College\ClgReportController@index')->name('/college/report');
    Route::get('/college/report/search', 'College\ClgReportController@searchreport')->name('/college/report/search');
    Route::get('/clg_student_list', 'College\StdDashboardController@index')->name('clg-student-list');
    Route::get('/clg_edit_student/{id}', 'College\StdDashboardController@edit')->name('/clg_edit_student/{id}');
    Route::post('/save_std', 'College\StdDashboardController@store')->name('save_std');
    Route::post('/clg_update_std/{id}', 'College\StdDashboardController@update')->name('/clg_update_std/{id}');
    Route::get('/create_program', 'College\ClgStdProgramController@create')->name('create_program');
    Route::get('/clg_program_list', 'College\ClgStdProgramController@index')->name('clg_program_list');
    Route::post('/update_program/{id}', 'College\ClgStdProgramController@update')->name('/update_program/{id}');
    Route::get('/edit_program/{id}', 'College\ClgStdProgramController@edit')->name('/edit_program/{id}');
    Route::post('/save_program', 'College\ClgStdProgramController@store')->name('save_program');
    Route::get('/delete_program/{id}', 'College\ClgStdProgramController@destroy')->name('/delete_program/{id}');
    Route::get('/clg_create_fee', 'College\ClgFeeController@create')->name('clg_create_fee');
    Route::get('/clg_std_delete/{id}', 'College\StdDashboardController@destroy')->name('clg_std_delete/{id}');
    Route::post('/clg_save_fee', 'College\ClgFeeController@store')->name('clg_save_fee');
    Route::get('/clg_edit_fee_structure/{id}', 'College\ClgFeeController@edit')->name('/clg_edit_fee_structure/{id}');
    Route::post('/clg_update_fee/{id}', 'College\ClgFeeController@update')->name('/clg_update_fee/{id}');
    Route::get('/clg_fee_list', 'College\ClgFeeController@index')->name('clg_fee_list');
    Route::get('/clg_std_create_fee', 'College\ClgStdFeeController@create')->name('clg_std_create_fee');
    Route::post('/clg_std_save_fee', 'College\ClgStdFeeController@store')->name('clg_std_save_fee');
    Route::get('/clg_edit_std_fee/{id}', 'College\ClgStdFeeController@edit')->name('/clg_edit_std_fee/{id}');
    Route::post('/clg_update_std_fee/{id}', 'College\ClgStdFeeController@update')->name('/clg_update_std_fee/{id}');
    Route::get('/clg_std_fee_list', 'College\ClgStdFeeController@index')->name('clg_std_fee_list');
    Route::get('/clg_std_type_create', 'College\ClgStdTypeController@create')->name('clg_std_type_create');
    Route::post('/save_std_type', 'College\ClgStdTypeController@store')->name('save_std_type');
    Route::get('/clg_edit_std_type/{id}', 'College\ClgStdTypeController@edit')->name('/clg_edit_std_type/{id}');
    Route::get('/clg_std_type_list', 'College\ClgStdTypeController@index')->name('clg_std_type_list');
    Route::post('/clg_update_std_type/{id}', 'College\ClgStdTypeController@update')->name('/clg_update_std_type/{id}');
    Route::get('/clg_dashboard', 'College\ClgDashboardController@clgDashboard')->name('clg_dashboard');
    Route::post('/save_std_attendance', 'College\StdDashboardController@storeAttendance')->name('save_std_attendance');
    Route::post('/save_exam_record', 'College\ClgExamRecordController@storeResult')->name('save_exam_record');
    Route::post('/save_std_result', 'College\StdDashboardController@storeMarks')->name('save_std_result');
    Route::get('/clg_create_sub', 'College\ClgSubController@create')->name('/clg_create_sub');
    Route::post('/clg_save_sub', 'College\ClgSubController@store')->name('/clg_save_sub');
    Route::get('/clg_sub_list', 'College\ClgSubController@index')->name('/clg_sub_list');
    Route::get('/clg_exam_head_list', 'College\ClgExamHeadController@index')->name('/clg_exam_head_list');
    Route::get('/clg_create_exam_head', 'College\ClgExamHeadController@create')->name('/clg_create_exam_head');
    Route::post('/clg_save_exam_head', 'College\ClgExamHeadController@store')->name('/clg_save_exam_head');
    Route::get('/clg_exam_marks_list', 'College\ClgExamMarkController@index')->name('/clg_exam_marks_list');
    Route::get('/clg_create_exam_marks', 'College\ClgExamMarkController@create')->name('/clg_create_exam_marks');
    Route::post('/clg_save_exam_marks', 'College\ClgExamMarkController@store')->name('/clg_save_exam_marks');
    Route::get('/clg_exam_marks_list', 'College\ClgExamMarkController@index')->name('/clg_exam_marks_list');
    Route::get('/clg_create_exam_marks', 'College\ClgExamMarkController@create')->name('/clg_create_exam_marks');
    Route::post('/clg_save_exam_marks', 'College\ClgExamMarkController@store')->name('/clg_save_exam_marks');
    Route::get('/clg_exam_records_list', 'College\ClgExamRecordController@index')->name('/clg_exam_records_list');
    Route::get('/clg_create_exam_records', 'College\ClgExamRecordController@create')->name('/clg_create_exam_records');
    Route::post('/clg_save_exam_records', 'College\ClgExamRecordController@store')->name('/clg_save_exam_records');
//**************************College CRud Routes End ****************************************************
    Route::post('/getpercenttype', 'College\ClgStdFeeController@getpercenttype')->name('getpercenttype');
    Route::post('/get_student', 'College\ClgStdFeeController@getStudent')->name('get_student');
    Route::post('/storerecurring', 'College\ClgStdFeeController@storerecurring')->name('storerecurring');
    Route::get('/get_class_student ', 'College\StdDashboardController@getClasses')->name('get_class_student');
    Route::get('/get_student_program_wise ', 'College\ClgStdFeeController@getStudentProgramWise')->name('get_student_program_wise');
    Route::get('/get_exam_head ', 'College\ClgExamRecordController@getExamHead')->name('get_exam_head');
    Route::get('/get_class_programs ', 'College\StdDashboardController@getPrograms')->name('get_class_programs');
    Route::get('/get_marks_programs ', 'College\StdDashboardController@student_marks')->name('get_marks_programs');
    Route::post('/get_fee_amount', 'College\ClgStdFeeController@getAmount')->name('get_fee_amount');
    Route::post('/get_fee_percetage', 'College\ClgStdFeeController@getPercentage')->name('get_fee_percetage');

    Route::get('/clg_std_fee_pdf/{id}', 'College\ClgStdFeeController@feePdf')->name('clg_std_fee_pdf/{id}');
    Route::get('/clg_fee_details/{id}', 'College\ClgStdFeeController@getFeeDetails')->name('clg_fee_details/{id}');
    Route::get('/clg_fee_detail_edit/{id}', 'College\ClgStdFeeController@getFeeDetailsedit')->name('clg_fee_detail_edit/{id}');
    Route::post('/getFeeDetailseditstore', 'College\ClgStdFeeController@getFeeDetailseditstore')->name('getFeeDetailseditstore');
    Route::get('/createrecurringvoucher', 'College\ClgStdFeeController@recurringfees')->name('createrecurringvoucher');
    Route::get('/clg_print_voucher/{id}', 'College\ClgStdFeeController@printPdf')->name('clg_print_voucher/{id}');

//************************College End *******************************************

    //HOSTEL
    Route::get('hostel/std_registrtion','Hostel\HostelRegistrationController@index')->name('hostel/std_registrtion');
    Route::get('hostel/student/create/{id}','Hostel\HostelRegistrationController@create')->name('hostel//student/create/{id}');
    Route::post('hostel/student/registrtion','Hostel\HostelRegistrationController@store')->name('hostel/student/registrtion');
    Route::get('hostel/get_std_status','Hostel\HostelRegistrationController@getHostelStatus')->name('hostel/get_std_status');
    Route::get('/hostel/index','Hostel\HostelController@index')->name('/hostel/index');
    Route::get('/hostel/create','Hostel\HostelController@create')->name('/hostel/create');
    Route::post('/hostel/store','Hostel\HostelController@store')->name('/hostel/store');
    Route::get('/hostel/drop/form/{id}','Hostel\HostelRegistrationController@dropView')->name('/hostel/drop/form/{id}');
    Route::get('/hostel/apply_monthly_package','Hostel\ApplyMonthlyPackageController@index')->name('/hostel/apply_monthly_package');
    Route::post('/hostel/hostel_packge','Hostel\ApplyMonthlyPackageController@MonthlyApplyPackage')->name('/hostel/hostel_packge');
    Route::post('/hostel/drop/reason','Hostel\HostelRegistrationController@dropHostel')->name('/hostel/drop/reason');
    Route::get('/hostel/related','Hostel\HostelRelatedReportsController@index')->name('/hostel/related');
     Route::get('/hostel/active/students','Hostel\HostelRelatedReportsController@getHosteActiveStudents')->name('/hostel/active/students');
     Route::get('/hostel/voucher','Hostel\HostelVoucherController@index')->name('/hostel/voucher');
     Route::get('/hostel/voucher/history','Hostel\HostelVoucherController@getStudentHostelHistory')->name('/hostel/voucher/history');
     //HOSTEL END

    //HOSTEL ROOM
    Route::get('/hostelroom/index','Hostel\HostelController@hostel_room_index')->name('/hostelroom/index');
    Route::get('/hostelroom/index/result','Hostel\HostelController@hostel_room_index_result')->name('/hostelroom/index/result');
    Route::get('/hostelroom/create','Hostel\HostelController@hostel_room_create')->name('hostelroom.create');
    Route::post('/hostelroom/create/store','Hostel\HostelController@hostel_room_store')->name('hostelroom.store');

    //HOSTEL ROOM END


    // *********************************TRansport Route*****************************************************************
    Route::get('/print_all_std_voucher','Transport\TransportAllStudentVoucherController@printAllStudentVoucher')->name('print_all_std_voucher');
    Route::get('/buswise_collection','Transport\BusWiseMonthlyController@index')->name('buswise_collection');
    Route::get('/get_transport_active_student','Transport\ActiveStudentAddressController@getStudentAddress')->name('get_transport_active_student');
Route::get('/create_transport','Transport\TransportController@create')->name('create_transport');
Route::post('/save_transport','Transport\TransportController@store')->name('save_transport');
    Route::get('/transport_list','Transport\TransportController@index')->name('transport_list');
Route::get('/edit_transport/{id}','Transport\TransportController@edit')->name('/edit_transport/{id}');
Route::post('/update_transport/{id}','Transport\TransportController@update')->name('update_transport/{id}');
Route::get('/create_transport_station','Transport\TransportStationController@create')->name('create_transport_station');
Route::post('/save_transport_station','Transport\TransportStationController@store')->name('save_transport_station');
Route::get('/transport_station_list','Transport\TransportStationController@index')->name('transport_station_list');
Route::get('/edit_transport_station/{id}','Transport\TransportStationController@edit')->name('/edit_transport_station/{id}');
Route::post('/update_transport_station/{id}','Transport\TransportStationController@update')->name('update_transport_station/{id}');
Route::get('/get_student_search','Transport\TransportStudentSearchController@getStudentSearch')->name('/get_student_search');
Route::get('/get_student_id_wise','Transport\TransportStudentSearchController@index')->name('get-student-id-wise');
Route::get('/edit_student/{id}','Transport\TransportRegisterController@edit')->name('/edit_student/{id}');
Route::post('/register_student_transport','Transport\TransportRegisterController@update')->name('register_student_transport');
Route::get('/transport_related','Transport\TransportRelatedController@index')->name('/transport_related');
Route::get('/transport_active_student','Transport\TransportRelatedController@getActiveStudent')->name('/transport_active_student');
Route::get('/transport_outstanding','Transport\TransportOutstandingController@index')->name('/transport_outstanding');
Route::get('/to_drop_student/{id}','Transport\TransportDropController@edit')->name('/to_drop_student/{id}');
Route::post('/drop_student','Transport\TransportDropController@update')->name('drop_student');
Route::get('/voucher_history/{id}','Transport\TransportBankVoucherHistoryController@edit')->name('/voucher_history/{id}');
Route::get('/get_std_voucher','Transport\TransportBankVoucherHistoryController@index')->name('/get_std_voucher');
Route::get('/student_voucher_history','Transport\TransportBankVoucherHistoryController@getStudentSearch')->name('/student_voucher_history');
Route::post('/new_student_voucher','Transport\TransportBankVoucherHistoryController@generateNewStdVoucher')->name('new_student_voucher');
Route::get('/transport_post_voucher','Transport\TransportBankVoucherHistoryController@getPostingWindow')->name('/transport_post_voucher');
    Route::get('/late_fee','Transport\TransportApplyLatePackageController@index')->name('late_fee');
Route::get('/post_transport_voucher','Transport\TransportBankVoucherHistoryController@postTransportVoucher')->name('post_transport_voucher');
Route::get('/get_std_voucher_history','Transport\TransportBankVoucherHistoryController@getVoucherHistory')->name('/get_std_voucher_history');
Route::get('/trannsport_apply_package','Transport\TransportApplyPackage@index')->name('/trannsport_apply_package');
Route::post('/apply_package','Transport\TransportApplyPackageTransportApplyPackage@TransportApplyPackage')->name('apply_package');
Route::get('/trannsport_all_std_voucher','Transport\TransportAllStudentVoucherController@index')->name('/trannsport_all_std_voucher');
Route::get('/get_std_transport_history','Transport\TransportAllStudentVoucherController@getStudentTransportHistory')->name('/get_std_transport_history');
Route::get('/generate_all_student_voucher','Transport\TransportAllStudentVoucherController@generateAllStudentVoucher')->name('generate_all_student_voucher');
Route::post('/update_voucher','Transport\TransportAllStudentVoucherController@updateVoucher')->name('update_voucher');
     Route::get('/transport/get-capacity','Transport\TransportRegisterController@getCapacity')->name('get-capacity');
    Route::get('/transport/registered/get-transport-list','Transport\TransportRegisterController@transportListAgainstStudent')->name('get-transport-list');
    Route::get('/transport/registered/get-station-list','Transport\TransportRegisterController@transportStationListAgainstStudent')->name('get-station-list');
     Route::get('/transport/registered/transportt-summarize-report','Transport\TransportRegisterController@transportSummarizeReport')->name('transportt-summarize-report');
    // ************************************TRansport Route End****************************************************************




    //DASHBOARD
    Route::get('/dashboard', 'EmpDashboardController@index')->name('dashboard');


    //LEAVE
    Route::get('/leave/listing', 'EmpLeaveController@index')->name('leave-listing');
    Route::get('/add/leave', 'EmpLeaveController@leaveForm')->name('add-leave');
    Route::post('/save/leave', 'EmpLeaveController@saveLeave')->name('save-leave');

    Route::get('/clg_std_report/{id}', 'College\StdDashboardController@getStudentReport')->name('/clg_std_report/{id}');

    //EMPLOYEE LEAVE REPORT
    Route::get('/emp/leave/report', 'EmployeeLeaveReportController@index')->name('emp-leave-report');
    Route::post('/getfaculty', 'EmployeeLeaveReportController@getfaculty')->name('getfaculty');
    Route::post('/searchreport', 'EmployeeLeaveReportController@searchreport')->name('searchreport');
    Route::get('/emp/leave/report/consolidated','EmployeeLeaveReportController@index1')->name('emp-leave-report');
    Route::post('/searchreport1', 'EmployeeLeaveReportController@searchreport1')->name('searchreport1');



    //Academia Projects
    Route::get('/project/index', 'ProjectController@index')->name('project-index');
    Route::get('/project/create', 'ProjectController@create')->name('project-create');
//*******************Acdemia Online Admission Report************************************************************************
//    ************************************Manual Entry URls************************************************************
     Route::get('/acdemia/onlineadmission/admiission-manual-entry', 'Academia\OnlineAdmission\OnlineAdmissionController@manualAdmissionEntryGeneralInfo')->name('admiission-manual-entry');
     Route::post('/acdemia/onlineadmission/store-admiission-manual-entry', 'Academia\OnlineAdmission\OnlineAdmissionController@storeManualAdmissionEntryGeneralInfo')->name('store-admiission-manual-entry');
     Route::post('/acdemia/onlineadmission/get-program-faculty', 'Academia\OnlineAdmission\OnlineAdmissionController@getfaculty')->name('get-program-faculty');
     Route::post('/acdemia/onlineadmission/get-applicant-programs', 'Academia\OnlineAdmission\OnlineAdmissionController@getApplicantProgram')->name('get-applicant-programs');
    Route::post('/acdemia/onlineadmission/store-program-prefrences', 'Academia\OnlineAdmission\OnlineAdmissionController@storeApplicantProgramPrefrences')->name('store-program-prefrences');
    Route::post('/acdemia/onlineadmission/store-applicant-qualifications', 'Academia\OnlineAdmission\OnlineAdmissionController@storeApplicantQualification')->name('store-applicant-qualifications');

//    ******************************Applicant List*******************************************************************
    Route::get('/acdemia/onlineadmission/admiission-applicant-list', 'Academia\OnlineAdmission\OnlineAdmissionController@addmissionAplicantList')->name('admiission-applicant-list');
//    ****************************Admission Forms******************************************************************
    Route::get('/acdemia/onlineadmission/admiission-form-list', 'Academia\OnlineAdmission\OnlineAdmissionController@admissionFormList')->name('admiission-form-list');
     Route::get('/acdemia/onlineadmission/admiission-form-list-pdf', 'Academia\OnlineAdmission\OnlineAdmissionController@formListPdf')->name('admiission-form-list-pdf');
     Route::get('/acdemia/onlineadmission/edit-applicant-info', 'Academia\OnlineAdmission\OnlineAdmissionController@editApplicantInfo')->name('edit-applicant-info');
    Route::post('/acdemia/onlineadmission/update-applicant-password', 'Academia\OnlineAdmission\OnlineAdmissionController@updateApplicantPassword')->name('update-applicant-password');
    Route::post('/acdemia/onlineadmission/update-general-info', 'Academia\OnlineAdmission\OnlineAdmissionController@updateApplicantGeneralInfo')->name('update-general-info');
    Route::post('/acdemia/onlineadmission/update-applicant-qualifications', 'Academia\OnlineAdmission\OnlineAdmissionController@updateApplicantQualification')->name('update-applicant-qualifications');
    Route::post('/acdemia/onlineadmission/update-program-prefrences', 'Academia\OnlineAdmission\OnlineAdmissionController@updateApplicantProgramPrefrences')->name('update-program-prefrences');

    //Student Offer Letter
    Route::get('/acdemia/onlineadmission/offer/letter','Academia\OnlineAdmission\OnlineAdmissionController@studentOfferLetter')->name('student-offer-letter');

    //**********************Courses****************************************
    Route::get('/courses/list/','Academia\Course\CoursesController@coursesList')->name('courses-list');
    Route::get('/courses/create/','Academia\Course\CoursesController@coursesCreate')->name('courses-create');
    Route::post('/courses/create/post','Academia\Course\CoursesController@coursesCreatePost')->name('courses-create-post');
    Route::post('/courses/auto/suggesstion/post','Academia\Course\CoursesController@coursesCreateSuggestPost')->name('courses-auto-suggest-post');

    //********************************************************************
//**************************Admission Statistics**************************************************************************
    Route::get('/acdemia/onlineadmission/admiission-statistics-view', 'Academia\OnlineAdmission\OnlineAdmissionController@admission_statistics_view')->name('admiission-statistics-view');
    Route::get('/acdemia/onlineadmission/admiission-statistics-list', 'Academia\OnlineAdmission\OnlineAdmissionController@getByOfferNo')->name('admiission-statistics-list');

//    *****************************Admission Follow-Up**************************************************************
    Route::post('/acdemia/onlineadmission/addnew-follow-up', 'Academia\OnlineAdmission\OnlineAdmissionController@storeFollowUp')->name('addnew-follow-up');
    Route::get('/acdemia/onlineadmission/admiission-follow-up', 'Academia\OnlineAdmission\OnlineAdmissionController@admissionFollowUp')->name('admiission-follow-up');
    Route::get('/acdemia/onlineadmission/edit-follow-up-info', 'Academia\OnlineAdmission\OnlineAdmissionController@editFollowUp')->name('edit-follow-up-info');
//    ********************Admission Batch Report******************************************************************
//    Route::get('/acdemia/onlineadmission/applicant-pdf/{id}', 'Academia\OnlineAdmission\OnlineAdmissionController@applicant_Pdf')->name('applicant-pdf');
    Route::get('/acdemia/onlineadmission/batch-admission-report-view', 'Academia\OnlineAdmission\OnlineAdmissionController@batchAdmissionReportsView')->name('batch-admission-report-view');
    Route::get('/acdemia/onlineadmission/batch-admission-report', 'Academia\OnlineAdmission\OnlineAdmissionController@batchAdmissionReports')->name('batch-admission-report');

//    ***************************Admission Without Payment***********************************************************
     Route::get('/acdemia/onlineadmission/admission-without-payment-view', 'Academia\OnlineAdmission\OnlineAdmissionController@admissionWitoutPaymentView')->name('admission-without-payment-view');
     Route::get('/acdemia/onlineadmission/admission-without-payment', 'Academia\OnlineAdmission\OnlineAdmissionController@admissionWitoutPayment')->name('admission-without-payment');
    Route::get('/acdemia/onlineadmission/edit-admission-without-payment', 'Academia\OnlineAdmission\OnlineAdmissionController@admissionWitoutPaymentEdit')->name('edit-admission-without-payment');

//    *********************************Online Admission Report End***********************************************************************
//    **************************Online Admission Report Settings******************************************************************
     Route::get('/acdemia/onlineadmission/settings/admission-in','Academia\OnlineAdmission\OnlineAdmissionSettingController@onlineAdmissionIn')->name('admission-in');
     Route::post('/acdemia/onlineadmission/settings/store-admission-offer-type','Academia\OnlineAdmission\OnlineAdmissionSettingController@storeNewAdmissionOfferType')->name('store-admission-offer-type');
     Route::get('/acdemia/onlineadmission/settings/program-eligibility-view','Academia\OnlineAdmission\OnlineAdmissionSettingController@programEligibilityView')->name('program-eligibility-view');
    Route::get('academia/onlineadmission/settings/program-eligibility-list','Academia\OnlineAdmission\OnlineAdmissionSettingController@programEligibilityList')->name('program-eligibility-list');
    Route::post('academia/onlineadmission/settings/program-eligibility-edit','Academia\OnlineAdmission\OnlineAdmissionSettingController@programEligibilityEdit')->name('program-eligibility-edit');
    Route::get('/acdemia/onlineadmission/settings/admissions-guidelines-view','Academia\OnlineAdmission\OnlineAdmissionSettingController@admissionGuidelineView')->name('admissions-guidelines-view');
    Route::post('/acdemia/onlineadmission/settings/admissions-guidelines-store','Academia\OnlineAdmission\OnlineAdmissionSettingController@addAdmiionGuide')->name('admissions-guidelines-store');
    Route::get('/acdemia/onlineadmission/settings/admissions-contacts-view','Academia\OnlineAdmission\OnlineAdmissionSettingController@admissionOfficeContactsView')->name('admissions-contacts-view');
    Route::post('/acdemia/onlineadmission/settings/admissions-contacts-store','Academia\OnlineAdmission\OnlineAdmissionSettingController@admissionOfficeContactsStore')->name('admissions-contacts-store');
    Route::get('/acdemia/onlineadmission/settings/dates-times-view','Academia\OnlineAdmission\OnlineAdmissionSettingController@testDatesTimesView')->name('dates-times-view');
    Route::get('/acdemia/onlineadmission/settings/dates-times-get','Academia\OnlineAdmission\OnlineAdmissionSettingController@getTestAndTime')->name('dates-times-get');
    Route::post('/acdemia/onlineadmission/settings/dates-times-store','Academia\OnlineAdmission\OnlineAdmissionSettingController@storeTestAndTime')->name('dates-times-store');
    Route::get('/acdemia/onlineadmission/settings/online-admissions-view','Academia\OnlineAdmission\OnlineAdmissionSettingController@onlineAdmissionProgramView')->name('online-admissions-view');
    Route::get('/acdemia/onlineadmission/settings/online-admissions-program','Academia\OnlineAdmission\OnlineAdmissionSettingController@onlineAdmissionProgram')->name('online-admissions-program');
    Route::post('/acdemia/onlineadmission/settings/store-online-admissions-program1','Academia\OnlineAdmission\OnlineAdmissionSettingController@storeOnlineAdmissionProgram')->name('store-online-admissions-program1');
    Route::get('/acdemia/onlineadmission/settings/delete-online-admissions-program1','Academia\OnlineAdmission\OnlineAdmissionSettingController@deleteOnlineAdmissionProgram')->name('delete-online-admissions-program1');

//    ************************Online Admission Report Sesttings  End***************************************

    //ASSIGN IP ADDRESS
    Route::get('/assingipaddress/index', 'AssignIpAddressController@index')->name('assign-ipaddress-index');
    Route::get('/assingipaddress/create', 'AssignIpAddressController@create')->name('assign-ipaddress-create');
    Route::post('/getemployee', 'AssignIpAddressController@getemployee')->name('getemployee');
    Route::post('/assingipaddress/save', 'AssignIpAddressController@store')->name('assingipaddress-save');

    //Ip Address Registration
    Route::get('/ipaddress/create', 'IpAddressController@create')->name('ipaddress-create');
    Route::post('/ipaddress/save', 'IpAddressController@store')->name('ipaddress-save');
    Route::get('/ipaddress_edit/{id}', 'IpAddressController@edit')->name('/ipaddress_edit/{id}');
    Route::get('/ipaddress/index', 'IpAddressController@index')->name('ipaddress-index');
    Route::post('/ipaddress_update/{id}', 'IpAddressController@update')->name('ipaddress_update/{id}');
    Route::delete('/ip_address/{id}', 'IpAddressController@destroy')->name('ipaddress.destroy');

    //EMPLOYEE DEFAULT TIMING
    Route::get('/empdefaulttiming/index', 'EmpDefaultTimingController@index')->name('emp-default-timing');
    Route::get('/empdefaulttiming_edit/{id}', 'EmpDefaultTimingController@edit')->name('/empdefaulttiming_edit/{id}');
    Route::post('/empdefaulttiming_update/{id}', 'EmpDefaultTimingController@update')->name('/empdefaulttiming_update/{id}');

    //EMPLOYEE INDIVISUAL TIMING
    Route::get('/empindindvtiming/index', 'EmpIndTimingController@index')->name('emp-indivisual-timing');
    Route::get('/empindindvtiming_edit/{id}', 'EmpIndTimingController@edit')->name('/empdefaulttiming_edit/{id}');
    Route::post('/empindindvtiming_update/{id}', 'EmpIndTimingController@update')->name('/empdefaulttiming_update/{id}');
    Route::get('/searchempind', 'EmpIndTimingController@searchempind')->name('searchempind');

    //OTHERS LEAVE
    Route::any('/others/leaves', 'OthersLeaveController@index')->name('others-leaves');
    Route::post('/save/others/leave', 'OthersLeaveController@saveOthersLeave')->name('save-others-leave');

    //MY PROFILE
    Route::get('/my/profile', 'ProfileController@index')->name('my-profile');
    Route::post('/update/image', 'ProfileController@image')->name('image_update');
    //PASSWORD UPDATE
    Route::post('/my/update/password', 'ProfileController@updatePassword')->name('update-password');

    //ATTENDANCE SHEET
    Route::get('/attendance/sheet', 'AttendanceSheetController@attendanceSheet')->name('attendance-sheet');
    Route::get('/attendance/sheet/pdf', 'AttendanceSheetController@attendanceSheetLastMonth')->name('attendance-Sheet-Last-Month');
    Route::post('/attendance/search/post', 'AttendanceSheetController@attendanceSheetSearchPost')->name('search-attendance-post');


    //ORGANOGRAM
    Route::get('/emp/organogram/{id}', 'OrganogramController@organogram')->name('emp-organogram');
    Route::post('/ajax/organogram', 'OrganogramController@organogramAjax')->name('ajax-organogram');


    // //PROCUREMENT
    // Route::get('/indent/list', 'ProcurementController@indentList')->name('indent-list');
    // Route::get('/indent/print/{id}', 'ProcurementController@printPdf')->name('indent.print');
    // Route::get('/indent/form', 'ProcurementController@indentFormView')->name('indent-form-view');
    // Route::post('/indent/store', 'ProcurementController@store')->name('indent.store');

    //Admin PROCUREMENT
    Route::get('/indent/list', 'ProcurementAdmin\ProcurementController@indentList')->name('indent-list');
    Route::get('/indent/request/edit/{id}', 'ProcurementAdmin\ProcurementController@indentEdit')->name('indent-list-edit');

    Route::get('/indent/print/{id}', 'ProcurementAdmin\ProcurementController@printPdf')->name('indent.print');
    Route::get('/indent/form', 'ProcurementAdmin\ProcurementController@indentFormView')->name('indent-form-view');
    Route::post('/indent/store', 'ProcurementAdmin\ProcurementController@store')->name('indent.store');
    Route::get('/indent/edit', 'ProcurementAdmin\ProcurementController@edit')->name('indent.edit');
    Route::post('/indent/update', 'ProcurementAdmin\ProcurementController@update')->name('indent.update');
    Route::get('/indent/getAssignQuota', 'ProcurementAdmin\ProcurementController@getAssignQuota')->name('indent.getAssignQuota');

    //Admin PROCUREMENT Assign Quota
    Route::get('/indent/quota/list', 'ProcurementQuotaController@indentQuotaDept')->name('indent-quota-dept');
    Route::get('/indent/quota/list/add', 'ProcurementQuotaController@create')->name('indent-quota-create');
    Route::get('/indent/getProducts', 'ProcurementQuotaController@getProducts')->name('getProducts');
    Route::post('/indent/quota/store', 'ProcurementQuotaController@store')->name('indent-quota-store');
    Route::get('/indent/quota/view/{id}', 'ProcurementQuotaController@view')->name('indent-quota-view');
    Route::get('/indent/quota/edit/{id}', 'ProcurementQuotaController@edit')->name('indent-quota-edit');
    Route::post('/indent/quota/update', 'ProcurementQuotaController@update')->name('indent-quota-update');


    // Purchase Request route
    Route::get('/purchase/request/list', [PurchaseRequestController::class,'index'])->name('pur_req_list');
    Route::post('/purchase/req/generate', [PurchaseRequestController::class,'store'])->name('pur_req_store');
    Route::get('/purchase/request/edit/{id}', [PurchaseRequestController::class,'edit'])->name('pur_req_edit');
    Route::post('/purchase/request/notes/', [PurchaseRequestController::class,'noteStore'])->name('noteStore');
    Route::post('/purchase/request/dean/recom', [PurchaseRequestController::class,'deanRecom'])->name('deanRecom');
    Route::post('/purchase/request/purchase/committee/approval', [PurchaseRequestController::class,'pcApproval'])->name('pcApproval');
    Route::post('/purchase/request/finance/approval', [PurchaseRequestController::class,'finApproval'])->name('finApproval');
    Route::post('/purchase/request/purchase/approve', [PurchaseRequestController::class,'purchaseApprove'])->name('purchaseApprove');


    //User PROCUREMENT
    Route::get('/user/indent/list', 'ProcurementUser\ProcurementUserController@indentList')->name('indent-list-user');
    Route::get('/user/indent/list/{id}', 'ProcurementUser\ProcurementUserController@getAssignedQuota')->name('indent-assign-quota');
//    Route::get('/user/indent/print/{id}', 'ProcurementController@printPdf')->name('indent.print');
    Route::get('/user/indent/form', 'ProcurementUser\ProcurementUserController@indentFormView')->name('indent-user-form-view');
    Route::post('/user/indent/store', 'ProcurementUser\ProcurementUserController@store')->name('indentuser.store');

    //WEARHOUSE PRODUCT
    Route::get('/product/list', 'WearhouseProductsController@productList')->name('ad-product-list');
    Route::get('/add/product/', 'WearhouseProductsController@addProductFormView')->name('ad-add-new-product');
    Route::post('/product/store', 'WearhouseProductsController@store')->name('product.store');
    Route::get('/product/edit', 'WearhouseProductsController@edit')->name('edit-product');
    Route::match(['put', 'patch'], '/product/{product}', 'WearhouseProductsController@update')->name('product.update');
    Route::post('/product/stock/add', 'WearhouseProductsController@product_stock_add')->name('ad-product-stock');


    //WEARHOUSE VENDOR
    Route::get('/vendor/list', 'WebWarehouseAddProductVendorController@index')->name('vendor-list');
    Route::get('/add/vendor/', 'WebWarehouseAddProductVendorController@create')->name('ad-add-new-vendor');
    Route::post('/vendor/store', 'WebWarehouseAddProductVendorController@store')->name('vendor.store');
    Route::get('/vendor/edit', 'WebWarehouseAddProductVendorController@edit')->name('edit-vendor');
    Route::match(['put', 'patch'], '/vendor/{product}', 'WebWarehouseAddProductVendorController@update')->name('vendor.update');

    //WEARHOUSE unit
    Route::get('/unit/list', 'WebWarehouseAddProductUnitController@index')->name('unit-list');
    Route::get('/add/unit/', 'WebWarehouseAddProductUnitController@create')->name('ad-add-new-unit');
    Route::post('/unit/store', 'WebWarehouseAddProductUnitController@store')->name('unit.store');
    Route::get('/unit/edit', 'WebWarehouseAddProductUnitController@edit')->name('edit-unit');
    Route::match(['put', 'patch'], '/unit/{unit}', 'WebWarehouseAddProductUnitController@update')->name('unit.update');

    //ajax request
    Route::post('/product/getProductByCode', 'WearhouseProductsController@getProductByCode')->name('product.getProductByCode');
    Route::post('/product/getProductById', 'WearhouseProductsController@getProductById')->name('product.getProductById');
    Route::get('/product/QSProduct', 'WearhouseProductsController@QSProduct')->name('product.QSProduct');
    Route::get('/product/QuickSearchProduct', 'WearhouseProductsController@QuickSearchProduct')->name('product.QuickSearchProduct');
    Route::post('/employee/getEmployeeByDept', 'UsersController@getEmployeeByDept')->name('employee.getEmployeeByDept');
    Route::post('/employee/getEmployee', 'UsersController@getEmployee')->name('employee.getEmployee');
    Route::post('/add/emp/designation', 'EmpDashboardController@addDesignationEmp')->name('add_emp_desig');
    Route::post('/update/emp/designation', 'EmpDashboardController@updateDesignationEmp')->name('update_emp_desig');
    Route::post('/add/emp/qualification', 'EmpDashboardController@addQualificationEmp')->name('add_emp_qualification');
    Route::post('/add/emp/experience', 'EmpDashboardController@addExperienceEmp')->name('add_emp_experience');
    Route::post('/add/emp/research', 'EmpDashboardController@addResearchEmp')->name('add_emp_research');
    Route::post('/add/emp/award', 'EmpDashboardController@addAwardEmp')->name('add_emp_award');
    Route::post('/add/emp/allowance', 'EmpDashboardController@addAllowanceEmp')->name('add_emp_allowance');
    Route::post('/add/emp/dependent', 'EmpDashboardController@addDependentEmp')->name('add_emp_dependent');
    Route::post('/add/emp/vaccine', 'EmpDashboardController@addVaccineEmp')->name('add_emp_vaccine');
    Route::post('/get/emp/institute', 'EmpDashboardController@getEmpInstitute')->name('get_emp_institute');
    Route::post('/update/emp/leave/status', 'HodTeamLeavesController@hodTeamLeaveStatusUpdate')->name('update_emp_leave_status');
    Route::post('/update/emp/leave/status/ajax', 'HodTeamLeavesController@hodTeamLeaveStatusUpdateAjax')->name('update_emp_leave_status_ajax');
    Route::post('/update/emp/self/leave/status/ajax', 'HodTeamLeavesController@hodTeamSelfLeaveStatusUpdateAjax')->name('update_emp_self_leave_status_ajax');
    Route::post('/add/emp/hierarchy/row', 'HrHierarchyController@hrHierarchyAddEmpHierarchyRow')->name('add-emp-hierarchy-row');
    Route::post('/get/emp/hierarchy', 'HrHierarchyController@hrHierarchyGetEmpHierarchy')->name('get-emp-hierarchy');
    Route::post('/get/dept/emp', 'HrHierarchyController@hrHierarchyGetDeptEmp')->name('get-dept-emp');
    Route::post('/delete/allowance', 'EmpDashboardController@deleteEmpAllowance')->name('delete-allowance');
    Route::post('/add/emp/deduction', 'EmpDashboardController@addEmpDeduction')->name('add_emp_deduction');
    Route::post('/delete/deduction', 'EmpDashboardController@deleteEmpDeduction')->name('delete-deduction');

    Route::any('/hod/all/emp/leaves', 'HodTeamLeavesController@hodAllEmpLeaveslisting')->name('hod-all-emp-leaves');
    Route::post('/delete/emp/leave', 'HodTeamLeavesController@hodTeamLeaveDelete')->name('delete_emp_leave');

    Route::post('/add/emp/membership', 'EmpDashboardController@addMembershipEmp')->name('add_emp_membership');
    Route::post('/update/emp/membership', 'EmpDashboardController@updateMembershipEmp')->name('update_emp_membership');

    Route::post('/add/emp/supervision', 'EmpDashboardController@addSupervisionEmp')->name('add_emp_supervision');
    Route::post('/update/emp/supervision', 'EmpDashboardController@updateSupervisionEmp')->name('update_emp_supervision');

    Route::post('/add/emp/activity', 'EmpDashboardController@addActivityEmp')->name('add_emp_activity');
    Route::post('/update/emp/activity', 'EmpDashboardController@updateActivityEmp')->name('update_emp_activity');

    Route::post('/add/emp/interest', 'EmpDashboardController@addInterestEmp')->name('add_emp_interest');
    Route::post('/update/emp/interest', 'EmpDashboardController@updateInterestEmp')->name('update_emp_interest');

    Route::post('/add/emp/rgc', 'EmpDashboardController@addRgcEmp')->name('add_emp_rgc');
    Route::post('/update/emp/rgc', 'EmpDashboardController@updateRgcEmp')->name('update_emp_rgc');

    Route::post('/add/emp/accomplishment', 'EmpDashboardController@addAccomplishmentEmp')->name('add_emp_accomplishment');
    Route::post('/update/emp/accomplishment', 'EmpDashboardController@updateAccomplishmentEmp')->name('update_emp_accomplishment');

    Route::post('/add/emp/presentation', 'EmpDashboardController@addPresentationEmp')->name('add_emp_presentation');
    Route::post('/update/emp/presentation', 'EmpDashboardController@updatePresentationEmp')->name('update_emp_presentation');


    Route::get('/all/emp/official/leaves', 'HodTeamLeavesController@allEmpOfficialLeaveslisting')->name('hod-all-emp-official-leaves');
    Route::post('/emp/official/leaves', 'HodTeamLeavesController@empOfficialLeaveslisting')->name('hod-emp-official-leaves');

    //**************************************HOD ALL ROUTES START**************************************
    Route::get('/hod/team/list', 'HodTeamController@hodTeamList')->name('hod-team');
    Route::get('/hod/team/leaves', 'HodTeamLeavesController@hodTeamLeaveList')->name('hod-team-leaves');
    Route::get('/hod/team/approved/leaves', 'HodTeamLeavesController@hodTeamApprovedLeaveList')->name('hod-team-approved-leaves');
    Route::get('/hod/team/rejected/leaves', 'HodTeamLeavesController@hodTeamRejectedLeaveList')->name('hod-team-rejected-leaves');
    Route::get('/hod/team/leaves/status/update', 'HodTeamLeavesController@hodTeamLeaveStatusUpdate')->name('hod-team-leaves-status-update');
    //*************************************HOD END**************************************

    //**************************************SYSTEM DEPARTMENT**************************************
    Route::get('/emp/num/list', 'SystemDeptController@empNumList')->name('emp-num-list');
    Route::get('/student/num/list', 'SystemDeptController@studentNumList')->name('student-num-list');
    //EMPLOYEE PASSWORD RESET
    Route::get('/password/update/others', 'SystemDeptController@passwordUpdateOther')->name('password-update-other');
    Route::get('/password/update/student', 'SystemDeptController@passwordUpdateStudent')->name('password-update-other');
    Route::Post('/emp/search', 'SystemDeptController@empSearchPost')->name('emp-search');
    Route::Post('/std/pwd/search', 'SystemDeptController@stdSearchPost')->name('std-emp-search');
    Route::Post('/password/update/others', 'SystemDeptController@passwordUpdateOthers')->name('passwordUpdateOthers');
    Route::Post('/password/update/student', 'SystemDeptController@passwordUpdateStudents')->name('passwordUpdateStudents');
    //SMS ALERT
    Route::get('/sms/alert', 'SystemDeptController@smsAlert')->name('sms-alert');
    Route::Post('/sms/alert/post', 'SystemDeptController@smsAlertPost')->name('sms-alert-post');
    Route::get('/sms/alert/for/month', 'SystemDeptController@smsAlertForMonth')->name('sms-alert-for-month');
    Route::post('/sms/alert/for/month/post', 'SystemDeptController@smsAlertForMonthPost')->name('sms-alert-for-month-post');
    //NETWORK DEPT
    //Missing email
    Route::get('/missing/email/list', 'SystemDeptController@missingEmailList')->name('missing-email-list');
    Route::get('/missing/email/update/{id}', 'SystemDeptController@missingEmailform')->name('missing-email-form');
    Route::post('/missing/email/update/post', 'SystemDeptController@missingEmailformPost')->name('missing-email-form-post');
    //ALl Emails
    Route::get('/all/email/list/{id}', 'SystemDeptController@allEmailList')->name('all-email-list');
    Route::post('/email/update/post', 'SystemDeptController@emailformPost')->name('email-form-post');



//**************************************SYSTEM DEPARTMENT END**************************************

    //EMPLOYEE CREATION
    Route::get('/create/employee', 'EmpDashboardController@createEmp')->name('create-employee');
    Route::get('/edit/employee', 'EmpDashboardController@edtEmp')->name('edit-employee');
    Route::post('/save/employee', 'EmpDashboardController@saveEmp')->name('save-emp');
    Route::get('/edit/employee/{id}', 'EmpDashboardController@editEmp')->name('edit-emp');
    Route::post('/update/employee', 'EmpDashboardController@updateEmp')->name('update-emp');
    Route::post('/print/employee', 'EmpDashboardController@tcEmpProfile')->name('print-emp');
    Route::post('/print/employee/breakdown', 'EmpDashboardController@EmpBreakdownProfile')->name('print-emp-breakdown');
    Route::post('/hec/employee', 'EmpDashboardController@tcEmpHec')->name('hec-emp');
    Route::post('/get/designation', 'EmpDashboardController@designationEmp')->name('get-desig');
    Route::post('/activation/profile', 'EmpDashboardController@activationProfile')->name('activation-profile');


    //Route::get('/activation/profile', 'EmpDashboardController@activationProfile')->name('activation-profile');

    Route::get('/edit/emp/profile', 'EmpDashboardController@editEmpProfile')->name('edit-emp-profile');
    Route::post('/update/emp/profile', 'EmpDashboardController@updateEmpProfile')->name('update-emp-profile');

    Route::post('/lock/emp/profile', 'EmpDashboardController@lockEmpProfile')->name('lock-emp-profile');


    //Route::get('/autocomplete/search', 'EmpDashboardController@autocompleteSearch')->name('search-emp');

//    *********************APPRAISAL-NON-TEACHING STAFF*******************************************************
    Route::get('/employee/appraisal', 'HrAppraisalController@hrAppraisal')->name('employee-appraisal');
    Route::post('/employee/appraisal/post', 'HrAppraisalController@hrAppraisalPost')->name('employee-appraisal-post');

    Route::get('/hod/team/appraisal/list', 'HrAppraisalController@hodteamAppraisalList')->name('hod-team-appraisal-list');


    Route::get('/hod/appraisal', 'HrAppraisalController@hodAppraisal')->name('hod-appraisal');
    Route::post('/hod/appraisal/post', 'HrAppraisalController@hodAppraisalPost')->name('hod-appraisal-post');

     Route::get('/next/superior', 'HrAppraisalController@superiorRatings')->name('next-superior');

//     **********************************TEACHING STAFF*************************************************************************
     Route::get('/instructions/filling/par', 'HrAppraisalController@instructionsFillingPar')->name('instructions-filling-par');
     Route::get('/teaching/hod/appraisal', 'HrAppraisalController@teachinHodAppraisal')->name('teaching-hod-appraisal');
    Route::get('/teaching/next/superior', 'HrAppraisalController@teachingSuperiorRatings')->name('teaching-next-superior');
    //SEARCH EMPLOYEES
    Route::post('/search/employee', 'EmpDashboardController@searchEmp')->name('search-emp');
    Route::get('/search/result/', 'EmpDashboardController@searchResultEmp')->name('search-result');
    Route::get('/print/employee/report/{id}', 'EmpDashboardController@tcEmpSearchProfileReport')->name('print-emp-report');

    //PHONE BOOK
    Route::get('/phone/ext', 'PhonebookController@phoneExt')->name('phone-ext');

    //HR POLICIES
    Route::get('/hr/policies/list', 'HrPloiciesController@policiesList')->name('hr-policies-list');

    //DEAN FACULTY LIST WITH LEAVE BALANCES
    Route::get('/dean/faculty/list', 'EmpLeaveController@deanFacultyList')->name('dean-faculty-list');
    //NAIMAT BEGUM ALL EMPLOYEES ATTENDANCE
    Route::get('/attendance/sheet/naimat/begum/pdf','HrReportsController@naimatBegumPdf')->name('naimat-begum-pdf');



//    ****************************PAYMENT START**************************************



    Route::get('/payment/success','Payment\PaymentsController@success')->name('success');






//    ****************************PAYMENT END****************************************


//Route::group(['middleware' =>['web' ,'hr-portal']],function(){
Route::group(['middleware' => ['permission:HR & Payroll-list']], function () {
    //HUMAN RESOURCE
    Route::get('/hr/dashboard','HrDashboardController@hrDashboard')->name('hr-dashboard');

    //SANDWICH
    Route::get('/sandwich','HrDashboardController@sandwich')->name('sandwich');

    //ALL DEPARTMENTS LIST
    Route::get('/hr/all/dept','HrAllDepartmentController@hrAllDeptList')->name('hr-dept-list');
    //ALL DEPARTMENTS WISE EMPLOYEES DETAILS
    Route::get('/hr/all/dept/wise/emp','HrAllDepartmentController@allEmp')->name('hr-dept-all-emp');
    //

    //LEAVE BALANCE FORM
    Route::get('/hr/all/dept/wise/emp/leaves/{id}','HrAllDepartmentController@allEmpLeaves')->name('hr-dept-all-emp-leaves');

    Route::post('/hr/all/dept/wise/emp/leaves/add','HrAllDepartmentController@allEmpLeavesSave')->name('hr-dept-all-emp-leaves-save');

    //HR SETTINGS
    //HR DESIGNATIONS
    Route::get('/hr/settings/desig/list','HrSettingsController@designationList')->name('hr-settings-list-desig');
    Route::get('/hr/settings/desig/add','HrSettingsController@addDesignation')->name('hr-settings-add-desig');
    Route::POST('/hr/settings/desig/add/post','HrSettingsController@addDesignationPost')->name('hr-settings-add-desig-post');
    Route::get('/hr/settings/desig/update','HrSettingsController@designationEdit')->name('hr-settings-edit-desig');
    Route::POST('/hr/settings/desig/update/post','HrSettingsController@designationUpdatePost')->name('hr-settings-update-desig-post');

    //HR BLOOD GROUP
    Route::get('/hr/settings/blood/group/list','HrSettingsController@bloodGroupList')->name('hr-settings-list-blood-group');
    Route::get('/hr/settings/blood/group/add','HrSettingsController@addBloodGrp')->name('hr-settings-add-blood-grp');
    Route::POST('/hr/settings/add/blood/post','HrSettingsController@addBloodGrpPost')->name('hr-settings-add-blood-post');
    Route::get('/hr/settings/blood/update','HrSettingsController@bloodEdit')->name('hr-settings-edit-blood');
    Route::POST('/hr/settings/blood/update/post','HrSettingsController@bloodUpdatePost')->name('hr-settings-update-blood-post');

    //HR QUALIFICATION
    Route::get('/hr/settings/qualification/list','HrSettingsController@qualificationList')->name('hr-settings-list-qualification');
    Route::get('/hr/settings/qualification/add','HrSettingsController@addQualification')->name('hr-settings-add-qualification');
    Route::POST('/hr/settings/add/qualification/post','HrSettingsController@addqualificationPost')->name('hr-settings-add-qualification-post');
    Route::get('/hr/settings/qualification/update','HrSettingsController@qualificationEdit')->name('hr-settings-edit-qualification');
    Route::POST('/hr/settings/update/qualification/post','HrSettingsController@updatequalificationPost')->name('hr-settings-update-qualification-post');

    //HR QUALIFICATION SUBJECT
    Route::get('/hr/settings/qualification/subject/list','HrSettingsController@qualificationSubjectList')->name('hr-settings-list-qualification-subject');
    Route::get('/hr/settings/qualification/subject/add','HrSettingsController@qualificationSubjectAdd')->name('hr-settings-add-qualification-subject');
    Route::POST('/hr/settings/qualification/subject/add/post','HrSettingsController@qualificationSubjectAddPost')->name('hr-settings-add-qualification-subject-post');
    Route::get('/hr/settings/qualification/subject/edit','HrSettingsController@qualificationSubjectEdit')->name('hr-settings-edit-qualification-subject');
    Route::POST('/hr/settings/qualification/subject/update/post','HrSettingsController@qualificationSubjectUpdatePost')->name('hr-settings-update-qualification-subject-post');

    //HR NATIONALITY
    Route::get('/hr/settings/nationality/list','HrSettingsController@nationalityList')->name('hr-settings-list-nationality');
    Route::get('/hr/settings/nationality/add','HrSettingsController@nationalityAdd')->name('hr-settings-add-nationality');
    Route::POST('/hr/settings/nationality/add/post','HrSettingsController@nationalityAddPost')->name('hr-settings-add-nationality-post');

    //HR PROVINCES
    Route::get('/hr/settings/provinces/list','HrSettingsController@provincesList')->name('hr-settings-list-provinces');
    Route::get('/hr/settings/provinces/add','HrSettingsController@provincesAdd')->name('hr-settings-add-provinces');
    Route::POST('/hr/settings/provinces/add/post','HrSettingsController@provincesAddPost')->name('hr-settings-add-provinces-post');
    Route::get('/hr/settings/provinces/edit','HrSettingsController@provincesEdit')->name('hr-settings-edit-provinces');
    Route::POST('/hr/settings/update/provinces/post','HrSettingsController@updateProvincesPost')->name('hr-settings-update-provinces-post');

    //HR CITIES
    Route::get('/hr/settings/cities/list','HrSettingsController@citiesList')->name('hr-settings-list-cities');
    Route::get('/hr/settings/cities/add','HrSettingsController@citiesAdd')->name('hr-settings-add-cities');
    Route::POST('/hr/settings/cities/add/post','HrSettingsController@citiesAddPost')->name('hr-settings-add-cities-post');
    Route::get('/hr/settings/cities/edit','HrSettingsController@citiesEdit')->name('hr-settings-edit-cities');
    Route::POST('/hr/settings/update/provinces/city','HrSettingsController@updateCityPost')->name('hr-settings-update-city-post');


    //HR EMPLOYEE MANAGEMENT
    //EMP NAME TITLES
    Route::get('/hr/emp/management/title/list','HrEmployeeManagementController@titleList')->name('hr-emp-management-title-list');
    Route::get('/hr/emp/management/title/add','HrEmployeeManagementController@titleAdd')->name('hr-emp-management-title-add');
    Route::POST('/hr/emp/management/title/add/post','HrEmployeeManagementController@titleAddPost')->name('hr-emp-management-title-add-post');
    Route::get('/hr/emp/management/title/edit','HrEmployeeManagementController@titleEdit')->name('hr-emp-management-title-edit');
    Route::POST('/hr/emp/management/title/update/post','HrEmployeeManagementController@titleUpdatePost')->name('hr-emp-management-title-update-post');
    //HR EMP JOB OFFER
    Route::get('/hr/emp/job/offer/list','HrEmployeeManagementController@jobOfferList')->name('hr-emp-job-offer-list');
    Route::get('/hr/emp/job/offer/add','HrEmployeeManagementController@jobOfferAdd')->name('hr-emp-job-offer-add');

    //HR EMP APPOINTMENT TITLES
    Route::get('/hr/emp/management/appointment/list','HrEmployeeManagementController@appointmentList')->name('hr-emp-management-appointment-list');

    //HR NOTIFICATIONS
    //HEADLINE
    Route::get('/hr/headline/list','HrNotificationsController@hrHeadlineList')->name('hr-headline-list');
    Route::get('/hr/headline/add','HrNotificationsController@hrHeadlineAdd')->name('hr-headline-add');
    Route::post('/hr/headline/add/post','HrNotificationsController@hrHeadlineAddPost')->name('hr-headline-add-post');

    Route::get('/hr/headline/active','HrNotificationsController@hrHeadlineActive')->name('hr-headline-active');
    Route::get('/hr/headline/not/active','HrNotificationsController@hrHeadlineNotActive')->name('hr-headline-not-active');

    //HR PUSH NOTIFICATIONS
    Route::get('/hr/notification/list','HrNotificationsController@hrNotificationList')->name('hr-notification-list');
    Route::get('/hr/notification/add','HrNotificationsController@hrNotificationAdd')->name('hr-notification-add');
    Route::post('/hr/notification/add/post','HrNotificationsController@hrNotificationAddPost')->name('hr-notification-add-post');
    //AJAX
    Route::get('/notification','HrNotificationsController@notificationsAjax')->name('notification');
    Route::get('/all/notification','HrNotificationsController@allNotifications')->name('all-notification');
    //NOTIFICATION MODAL
    Route::post('/accept/notification','HrNotificationsController@acceptNotification')->name('accept_notification');


    //HR SUMMER VACATION
    Route::get('/hr/sv/list','SummerVacationController@svList')->name('hr-sv-list');
    Route::get('/hr/sv/create','SummerVacationController@svCreate')->name('hr-sv-create');
    Route::post('/hr/sv/save','SummerVacationController@svSave')->name('hr-sv-save');

    //GRAPHS
    //GENDER WISE DETAILS
    Route::get('/hr/gender/wise/details','HrDashboardController@genderWise')->name('hr-gender-wise');
    //RELIGION WISE EMPLOYEES
    Route::get('/hr/religion/wise/details','HrDashboardController@religionWise')->name('hr-religion-wise');
    //VACCINE STATUS
    Route::get('/hr/vaccine/status','HrDashboardController@vaccineStatusWise')->name('hr-vaccine-status-wise');


    //CAMPUS HUMAN RESOURCE
    //CAMPUS Dashboard
    Route::get('/hr/campus','HrCampusDashboardController@hrChampusDashboard')->name('hr-champus-dashboard');

    //Graphs
    //CAMPUS GENDER WISE DETAILS
    Route::get('/hr/campus/gender/wise/details','HrCampusDashboardController@genderWise')->name('hr-campus-gender-wise');
    //CAMPUS RELIGION WISE EMPLOYEES
    Route::get('/hr/campus/religion/wise/details','HrCampusDashboardController@religionWise')->name('hr-campus-religion-wise');
    //CAMPUS VACCINE
    Route::get('/hr/campus/vaccine/emp/details','HrCampusDashboardController@vaccineStatus')->name('hr-campus-vaccine-status');
    //CAMPUS WISE LEFT EMP
    Route::get('/hr/campus/emp/join/details','HrCampusDashboardController@joinEmpDetails')->name('hr-campus-emp-join');

    //EMPLOYEE CREATION
    Route::get('/create/employee','EmpDashboardController@createEmp')->name('create-employee');
    Route::post('/save/employee','EmpDashboardController@saveEmp')->name('save-emp');
    Route::get('/edit/employee/{id}','EmpDashboardController@editEmp')->name('edit-emp');
    Route::post('/update/employee','EmpDashboardController@updateEmp')->name('update-emp');
    Route::post('/search/employee','EmpDashboardController@searchEmp')->name('search-emp');
    Route::post('/print/employee','EmpDashboardController@tcEmpProfile')->name('print-emp');
    //Route::get('/autocomplete/search', 'EmpDashboardController@autocompleteSearch')->name('search-emp');

    //HR ALL LEAVES LIST
    Route::get('/hr/all/emp/leaves','HrAllLeavesController@hrAllEmpLeaves')->name('hr-all-emp-leaves');
    Route::get('/hr/emp/leaves/all','HrAllLeavesController@hrAllEmpLeaveslisting')->name('hr-emp-leaves-all');

    //HR ALL EMP DATA
    Route::get('/hr/all/emp/data','HrAllLeavesController@hrAllData')->name('hr-all-emp-data');


    //LEAVE BALANCE ADJUSTMENT
    Route::get('/hr/leave/adjustment','HrAllLeavesController@hrLeaveAdjustment')->name('hr-leave-adjustment');


    //HR HOLIDAYS
    Route::get('/hr/holidays/list','HrHolidaysController@hrHolidaysList')->name('hr-holidays-list');
    Route::get('/hr/holidays/add','HrHolidaysController@hrHolidaysAdd')->name('hr-holiday-add');
    Route::POST('/hr/holidays/add/post','HrHolidaysController@hrHolidaysAddPost')->name('hr-holiday-add-post');
    Route::get('/hr/holidays/edit','HrHolidaysController@hrHolidaysEdit')->name('hr-holiday-edit');
    Route::post('/hr/holidays/edit/post','HrHolidaysController@hrHolidaysEditPost')->name('hr-holiday-edit-post');

    //HR EMP HIERARCHY
    Route::get('/hr/emp/hierarchy/list','HrHierarchyController@hrEmpHierarchyList')->name('hr-emp-hierarchy-list');
    Route::get('/hr/emp/hierarchy','HrHierarchyController@hrEmpHierarchy')->name('hr-emp-hierarchy');
    Route::get('/hr/emp/level','HrHierarchyController@hrEmpLevel')->name('hr-emp-level');
    Route::post('/hr/emp/hierarchy/create','HrHierarchyController@hrEmpHierarchyCreate')->name('hr-emp-hierarchy-create');
    Route::get('/hr/emp/hierarchy/edit/{id}','HrHierarchyController@hrEmpHierarchyEdit')->name('hr-emp-hierarchy-edit');
    Route::post('/hr/emp/hierarchy/update','HrHierarchyController@hrEmpHierarchyUpdate')->name('hr-emp-hierarchy-update');
    Route::post('/hr/emp/level/update','HrHierarchyController@hrEmpLevelUpdate')->name('hr-emp-level-update');



    //HR REPORTS
    Route::any('/summarized/report','HrReportsController@summarizedReport')->name('summarized-report');
    Route::get('/individual/report','HrReportsController@individualReport')->name('individual-report');
    Route::post('/individual/attendance/search','HrReportsController@individualAttendanceSearch')->name('search-individual-attendance');
    Route::any('/sandwich/report','SandwichController@sandwichReport')->name('sandwich-report');
    Route::any('/sandwich/report/project/wise','SandwichController@sandwichReportProjectWise')->name('sandwich-report-project-wise');
    Route::any('/individual/leaves','HrReportsController@individualLeaves')->name('individual-leaves');
    Route::any('/individual/leaves/{id}/{year}','HrReportsController@individualLeavesDetail')->name('individual-leave-detail');
    Route::any('/summarized/report/project/wise','HrReportsController@summarizedReportOnlyProject')->name('summarized-report-project-wise');
    Route::get('/change/individual/emp/attendance','HrReportsController@changeIndividualEmpAtt')->name('change-individual-emp-att');
    Route::post('/change/individual/emp/attendance/post','HrReportsController@changeIndividualEmpAttPost')->name('change-individual-emp-att-post');
    Route::post('/change/individual/emp/attendance/update/post','HrReportsController@changeIndividualEmpAttUpdatePost')->name('change-individual-emp-att-update-post');
    Route::any('/summarized/report/type/wise','HrReportsController@summarizedReportOnlyType')->name('summarized-report-type-wise');
    Route::any('/summarized/report/att/exemption','HrReportsController@summarizedReportOnlyAttExemption')->name('summarized-report-att-exemption');

    //Route::get('/attendance/sheet/naimat/begum','HrReportsController@naimatBegumReport')->name('naimat-begum-report');

    //Waqar Test
    Route::any('/summarized/report/project/wiseAjax','HrReportsController@summarizedReportOnlyProjectAjax')->name('summarized-report-project-wise-ajax');
    Route::any('/hr/emp/all/leaves', 'HrAllLeavesController@waqarAllEmpLeaves')->name('all-leaves');
    Route::any('/hr/all/emp/leaves/ajax', 'HrAllLeavesController@waqarAllEmpLeavesAjax')->name('all-leaves-ajax');
});

/*accounts routes goes here*/
Route::group(['middleware' => ['permission:Accounts-list']], function () {

    //EXCEL IMPORT JV


    //EXCEL IMPORT

    Route::get('/importExportView', 'Accounts\ExcelController@importExportView')->name('importExportView');
    Route::post('/import', 'Accounts\ExcelController@import')->name('import');
    Route::get('/export', 'Accounts\ExcelController@export')->name('export');

    //EXCEL TRANSACTION IMPORT PAYROLL JV
    Route::get('/importView', 'Accounts\ExcelController@importView')->name('import-view');
    Route::post('/importTransaction', 'Accounts\ExcelController@importTransaction')->name('import-transaction');
    Route::get('/exportTransaction', 'Accounts\ExcelController@exportTransaction')->name('export-transaction');


    Route::get('/chart/of/acc','Accounts\ChartofaccController@chartOfAccList')->name('chart-of-acc');

    Route::post('/sub/chart/of/acc','Accounts\ChartofaccController@subChartOfAccList')->name('sub-chart-of-acc');
    Route::post('/sub/chart/of/acc/details','Accounts\ChartofaccController@subChartOfAccDetails')->name('sub-chart-of-acc-details');
    //MAIN CHART OF ACCOUNT
    Route::get('/add/modify/main/heads','Accounts\ChartofaccController@addModifyMainHeads')->name('add-modify-main-heads');
    Route::post('/add/modify/main/heads/post','Accounts\ChartofaccController@addModifyMainHeadsPost')->name('add-modify-main-heads-post');
    //SUB CHART OF ACCOUNT
    Route::get('/add/modify/sub/heads','Accounts\ChartofaccController@addModifySubHeads')->name('add-modify-sub-heads');
    Route::post('/add/modify/sub/heads/post','Accounts\ChartofaccController@addModifySubHeadsPost')->name('add-modify-sub-heads-post');

    //MAP IS BS
    Route::get('/map/is/bs/list','Accounts\ChartofaccController@mapIsBsList')->name('map-is-bs');


        //ORGANIZATIONS
        Route::get('/organizations/list', 'Accounts\ChartofaccController@organizationsList')->name('organizations');
        //Route::get('/institute/list', 'Accounts\ChartofaccController@instituteList')->name('institutes');
        //Route::get('/departments/list', 'Accounts\ChartofaccController@deptList')->name('acc-department');
        //OPERATING UNITS / PROJECTS / CAMPUS
        Route::get('/list/operating/units/', 'Accounts\ChartofaccController@ListOperatingUnit')->name('operating-units');
        //FACULTIES
        Route::get('/list/faculty', 'Accounts\ChartofaccController@ListFaculty')->name('list-faculty');
    //ORGANIZATIONS
    Route::get('/organizations/list','Accounts\ChartofaccController@organizationsList')->name('organizations');
    Route::get('/add/organization','Accounts\ChartofaccController@organizationForm')->name('add-organization');
    Route::post('/save/organization','Accounts\ChartofaccController@saveOrganization')->name('save-organization');

    Route::get('/edit/organization/{id}','Accounts\ChartofaccController@organizationEditForm')->name('edit-organization');
    Route::post('/update/organization','Accounts\ChartofaccController@organizationUpdate')->name('update-organization');

    //INSTITUTE / ChartofaccController -- Dimension
    Route::get('/list/institute','Accounts\ChartofaccController@instituteList')->name('institute');
    Route::get('/create/institute/','Accounts\ChartofaccController@createInstitute')->name('create-institutes');
    Route::get('/institute/edit','Accounts\ChartofaccController@editInstitute')->name('edit-institutes');
    Route::post('/institute/create/post','Accounts\ChartofaccController@createInstitutePost')->name('create-institutes-post');
    Route::post('/institute/edit/post','Accounts\ChartofaccController@editInstitutePost')->name('edit-institutes-post');


    //INSTITUTE / CompanyController
    Route::get('/list/institutes','Accounts\Company\CompanyController@instituteList')->name('institutes');
    Route::get('/institutes/create','Accounts\Company\CompanyController@createInstitute')->name('create-institute');
    Route::get('/institutes/edit','Accounts\Company\CompanyController@editInstitute')->name('edit-institute');
    Route::post('/institutes/create/post','Accounts\Company\CompanyController@createInstitutePost')->name('create-institute-post');
    Route::post('/institutes/edit/post','Accounts\Company\CompanyController@editInstitutePost')->name('edit-institute-post');


    //DEPARTMENT / ChartofaccController -- Dimension
    Route::get('/department/list','Accounts\ChartofaccController@deptList')->name('acc-department');
    Route::get('/create/department','Accounts\ChartofaccController@createDept')->name('department-create');
    Route::get('/edit/department','Accounts\ChartofaccController@editDept')->name('edit-department');


    //OPERATING UNITS / PROJECTS / CAMPUS / CompanyController
    Route::get('/list/operating/unit/','Accounts\Company\CompanyController@ListOperatingUnit')->name('operating-unit');
    Route::get('/operating/unit/create','Accounts\Company\CompanyController@createOperatingUnit')->name('operating-unit-create');
    Route::post('/operating/unit/save','Accounts\Company\CompanyController@saveOperatingUnit')->name('operating-unit-save');
    Route::get('/operating/unit/edit/{id}','Accounts\Company\CompanyController@editOperatingUnit')->name('operating-unit-edit');
    Route::post('/operating/unit/update','Accounts\Company\CompanyController@updateOperatingUnit')->name('operating-unit-update');
    //AJAX
    Route::post('/operating/unit/check/code','Accounts\Company\CompanyController@operatingUnitCheckCode')->name('operating-unit-check-code');
    Route::post('/operating/unit/check/name','Accounts\Company\CompanyController@operatingUnitCheckName')->name('operating-unit-check-name');







    //OPERATING UNITS / PROJECTS / CAMPUS
    Route::get('/list/ounit/','Accounts\ChartofaccController@ListOperatingUnit')->name('operating-units');
    Route::get('/ounit/create','Accounts\ChartofaccController@createOperatingUnit')->name('operating-units-create');
    Route::post('/ounit/save','Accounts\ChartofaccController@saveOperatingUnit')->name('operating-units-save');
    Route::get('/ounit/edit/{id}','Accounts\ChartofaccController@editOperatingUnit')->name('operating-units-edit');
    Route::post('/ounit/update','Accounts\ChartofaccController@updateOperatingUnit')->name('operating-units-update');




    //OPERATING UNITS / PROJECTS / CAMPUS -- Dimension
    /*Route::get('/list/dimension/ounit/','Accounts\ChartofaccController@ListOperatingUnit')->name('operating-unit');
    Route::get('/dimension/ounit/create','Accounts\ChartofaccController@createOperatingUnit')->name('operating-unit-create');
    Route::post('/dimension/ounit/save','Accounts\ChartofaccController@saveOperatingUnit')->name('operating-unit-save');
    Route::get('/dimension/ounit/edit/{id}','Accounts\ChartofaccController@editOperatingUnit')->name('operating-unit-edit');
    Route::post('/dimension/ounit/update','Accounts\ChartofaccController@updateOperatingUnit')->name('operating-unit-update');*/


    //FACULTIES -- Dimension
    Route::get('/list/faculties','Accounts\ChartofaccController@ListFaculty')->name('list-faculties');

    Route::get('/create/faculties','Accounts\ChartofaccController@createFaculty')->name('create-faculties');
    Route::post('/faculties/create/post','Accounts\ChartofaccController@createFacultyPost')->name('create-faculties-post');

    Route::get('/faculties/edit','Accounts\ChartofaccController@editFaculty')->name('edit-faculties');
    Route::post('/faculties/edit/post','Accounts\ChartofaccController@editFacultyPost')->name('edit-faculties-post');

    //AJAX
   // Route::post('/faculty/check/code','Accounts\ChartofaccController@facultyCheckCode')->name('faculty-check-code');









    //FACULTIES
    Route::get('/list/faculty','Accounts\Company\CompanyController@ListFaculty')->name('list-faculty');

    Route::get('/faculty/create','Accounts\Company\CompanyController@createFaculty')->name('create-faculty');
    Route::post('/faculty/create/post','Accounts\Company\CompanyController@createFacultyPost')->name('create-faculty-post');

    Route::get('/faculty/edit','Accounts\Company\CompanyController@editFaculty')->name('edit-faculty');
    Route::post('/faculty/edit/post','Accounts\Company\CompanyController@editFacultyPost')->name('edit-faculty-post');

    //AJAX
    Route::post('/faculty/check/code','Accounts\Company\CompanyController@facultyCheckCode')->name('faculty-check-code');
    Route::post('/faculty/check/name','Accounts\Company\CompanyController@facultyCheckName')->name('faculty-check-name');




    //Transaction Vouchers
    //University Vehicles
    Route::get('/list/vehicles','Accounts\TransactionVouchersController@listVehicles')->name('list-vehicles');
    Route::get('/add/vehicle','Accounts\TransactionVouchersController@addVehicle')->name('add-vehicle');
    Route::post('/save/vehicle','Accounts\TransactionVouchersController@saveVehicle')->name('save-vehicle');
    Route::get('/add/vehicle/maintenance','Accounts\TransactionVouchersController@addVehicleMaintenance')->name('add-vehicle-maintenance');
    Route::post('/save/vehicle/maintenance','Accounts\TransactionVouchersController@saveVehicleMaintenance')->name('save-vehicle-maintenance');
    Route::post('/vehicle/maintenance/report','Accounts\TransactionVouchersController@vehicleMaintenanceReport')->name('vehicle-maintenance-report');
    Route::post('/vehicle/maintenance/detail/report','Accounts\TransactionVouchersController@vehicleMaintenanceDetailReport')->name('vehicle-maintenance-detail-report');


    //Link Payment Voucher to Party JV
    Route::get('/link/payment/voucher','Accounts\TransactionVouchersController@linkPaymentVoucher')->name('link-payment-voucher');
    Route::post('/party/list','Accounts\TransactionVouchersController@partyList')->name('party-list');


    //Bank Payment Vouchers
    Route::get('/bank/payment/vouchers','Accounts\TransactionVouchersController@transactionVouchers')->name('bank_payment_vouchers');


    //JV
    Route::get('/jv/vouchers','Accounts\TransactionVouchersController@jvVouchers')->name('jv_vouchers');


    //COMPANY
    Route::get('/company/list','Accounts\Company\CompanyController@companyList')->name('company-list');
    Route::get('/company/form','Accounts\Company\CompanyController@companyForm')->name('company-form');
    Route::post('/company/create','Accounts\Company\CompanyController@createCompany')->name('create-company');
    Route::get('/company/edit/{id}','Accounts\Company\CompanyController@editCompany')->name('edit-company');
    Route::post('/company/update','Accounts\Company\CompanyController@updateCompany')->name('update-company');
    Route::get('/company/profile/{id}','Accounts\Company\CompanyController@companyProfile')->name('company-profile');


    //COMPANIES
    Route::get('/companies/list','Accounts\Company\CompanyController@companiesList')->name('companies-list');
    Route::get('/companies/form','Accounts\Company\CompanyController@companiesForm')->name('companies-form');
    Route::post('/companies/create','Accounts\Company\CompanyController@createCompanies')->name('create-companies');
    Route::get('/companies/edit/{id}','Accounts\Company\CompanyController@companiesEdit')->name('companies-edit');
    Route::post('/companies/update','Accounts\Company\CompanyController@updateCompanies')->name('update-companies');


    //COMPANY TYPE
    Route::get('/company/type/list','Accounts\Company\CompanyController@companyTypeList')->name('company-type-list');
    Route::get('/company/type/form','Accounts\Company\CompanyController@companyTypeForm')->name('company-type-form');
    Route::post('/company/type/create','Accounts\Company\CompanyController@createCompanyType')->name('create-company-type');
    Route::get('/company/type/edit/{id}','Accounts\Company\CompanyController@companyTypeEdit')->name('company-type-edit');
    Route::post('/company/type/update','Accounts\Company\CompanyController@updateCompanyType')->name('update-company-type');

    //DEPARTMENT GROUP
    Route::get('/dept/group/list','Accounts\Company\CompanyController@deptGroupList')->name('dept-group-list');
    Route::get('/dept/group/form','Accounts\Company\CompanyController@deptGroupForm')->name('dept-group-form');
    Route::get('/dept/group/edit','Accounts\Company\CompanyController@deptGroupEdit')->name('dept-group-edit');
    Route::post('/dept/group/post','Accounts\Company\CompanyController@deptGroupPost')->name('dept-group-post');
    Route::post('/dept/group/edit/post','Accounts\Company\CompanyController@deptGroupEditPost')->name('dept-group-edit-post');



    //DEPARTMENT
    Route::get('/dept/list','Accounts\Company\CompanyController@deptList')->name('dept-list');
    Route::get('/dept/form','Accounts\Company\CompanyController@deptForm')->name('dept-form');
    Route::get('/dept/edit','Accounts\Company\CompanyController@deptEdit')->name('dept-edit');
    Route::post('/dept/post','Accounts\Company\CompanyController@deptPost')->name('dept-post');
    Route::post('/dept/edit/post','Accounts\Company\CompanyController@deptEditPost')->name('dept-edit-post');

    Route::post('/acc/dept/check-name','Accounts\Company\CompanyController@deptNameCheck')->name('dept-name-check');


    //PROGRAM
    Route::get('/program/list','Accounts\Company\CompanyController@programList')->name('program-list');
    Route::get('/program/form','Accounts\Company\CompanyController@programForm')->name('program-form');
    Route::get('/program/edit','Accounts\Company\CompanyController@programEdit')->name('program-edit');
    Route::post('/program/post','Accounts\Company\CompanyController@programPost')->name('program-post');
    Route::post('/program/edit/post','Accounts\Company\CompanyController@programEditPost')->name('program-edit-post');




    //VOUCHER TYPE
    Route::get('/vt/list','Accounts\Company\CompanyController@vtList')->name('vt-list');
    Route::get('/vt/form','Accounts\Company\CompanyController@vtForm')->name('vt-form');
    Route::get('/vt/edit','Accounts\Company\CompanyController@vtEdit')->name('vt-edit');
    Route::post('/vt/post','Accounts\Company\CompanyController@vtPost')->name('vt-post');
    Route::post('/vt/edit/post','Accounts\Company\CompanyController@vtEditPost')->name('vt-edit-post');



    //receivable_control_acc
    Route::get('/acc/receivable/control','Accounts\ChartofaccController@receviableControllAcc')->name('receivable_control_acc');


//    COMPANY NATURE
    Route::get('/acc/company/nature/create','Accounts\Company\CompanyController@companyNature')->name('company-nature');
//    AJAX
    Route::post('/acc/company/name','Accounts\Company\CompanyController@companyName')->name('company-name');
    //AJAX
    Route::post('/acc/company/code/check','Accounts\Company\CompanyController@companyCodeNaturePost')->name('company-code-check');

    Route::post('/acc/company/nature/post','Accounts\Company\CompanyController@companyNaturePost')->name('company-nature-post');
    Route::get('/acc/company/nature/list','Accounts\Company\CompanyController@companyNatureList')->name('company-nature-list');
    Route::get('/acc/company/nature/edit','Accounts\Company\CompanyController@companyNatureEdit')->name('company-nature-edit');
    Route::post('/acc/company/nature/edit/post','Accounts\Company\CompanyController@companyNatureEditPost')->name('company-nature-edit-post');

    Route::post('/acc/company/country/name','Accounts\Company\CompanyController@companyCountryName')->name('company-country-name');
    Route::post('/acc/province/check-code','Accounts\Company\CompanyController@companyProvinceCode')->name('company-province-code');
    Route::post('/acc/province/check-name','Accounts\Company\CompanyController@companyProvinceName')->name('company-province-name');
    Route::post('/acc/company/city/name','Accounts\Company\CompanyController@companyCityName')->name('company-city-name');
    Route::post('/acc/city/check-code','Accounts\Company\CompanyController@companyCityCode')->name('company-city-code');
    Route::post('/acc/city/check-name','Accounts\Company\CompanyController@companyCityNameCheck')->name('company-city-name-check');

    Route::post('/acc/ou/check-code','Accounts\Company\CompanyController@companyOunitCode')->name('company-ou-code');
    Route::post('/acc/ou/check-name','Accounts\Company\CompanyController@companyOunitName')->name('company-ou-name');
    Route::post('/acc/company/institute/name','Accounts\Company\CompanyController@companyInstituteName')->name('company-institute-name');
    Route::post('/acc/institute/check-code','Accounts\Company\CompanyController@companyInstituteCode')->name('company-institute-code');
    Route::post('/acc/institute/check-name','Accounts\Company\CompanyController@companyInstituteNameCheck')->name('company-institute-name');
    Route::post('/acc/companies/name','Accounts\Company\CompanyController@companiesName')->name('companies-name');
    Route::post('/acc/faculty/name','Accounts\Company\CompanyController@companyFacultyName')->name('company-faculty-name');
    Route::post('/acc/dg/check-code','Accounts\Company\CompanyController@companyDgCode')->name('company-dg-code');
    Route::post('/acc/dg/check-name','Accounts\Company\CompanyController@companyDgName')->name('company-dg-name');
    Route::post('/acc/dg/name','Accounts\Company\CompanyController@companyDgNames')->name('company-dg-names');
    Route::post('/acc/dept/check-code','Accounts\Company\CompanyController@companyDeptCheckCode')->name('company-dept-code-check');

    Route::post('/acc/type/check-code','Accounts\Company\CompanyController@companyTypeCheckCode')->name('company-type-code-check');
    Route::post('/acc/type/check-name','Accounts\Company\CompanyController@companyTypeCheckName')->name('company-type-name-check');
    Route::post('/acc/institute/project/check-code','Accounts\Company\CompanyController@companyInstituteProjectCheckCode')->name('company-institute-project-code-check');
    Route::post('/acc/institute/faculty/check-code','Accounts\Company\CompanyController@companyInstituteFacultyCheckCode')->name('company-institute-faculty-code-check');
    Route::post('/acc/dept-group/check-code','Accounts\Company\CompanyController@companyDepartmentCheckCode')->name('company-dept-group-code-check');

    Route::post('/acc/program/check-code','Accounts\Company\CompanyController@companyProgramCheckCode')->name('company-program-code-check');
    Route::post('/acc/program/check-name','Accounts\Company\CompanyController@companyProgramCheckName')->name('company-program-name-check');



//AJAX
    Route::post('/acc/company/nature/check-code','Accounts\Company\CompanyController@natureCheckCode')->name('nature-check-code');
    Route::post('/acc/company/nature/check-name','Accounts\Company\CompanyController@natureCheckName')->name('nature-check-name');

    Route::get('/acdemia/onlineadmission/applicant-list', 'Academia\OnlineAdmissionController@applicantList')->name('applicant-list');




    //Currency
    Route::get('/acc/currency/list','Accounts\Company\CompanyController@currencyList')->name('currency-list');

    Route::get('/acc/currency/create','Accounts\Company\CompanyController@currencyCreate')->name('currency-create');
    Route::post('/acc/currency/create/post','Accounts\Company\CompanyController@currencyCreatePost')->name('currency-create-post');

    Route::get('/acc/currency/edit','Accounts\Company\CompanyController@currencyEdit')->name('currency-edit');
    Route::post('/acc/currency/edit/post','Accounts\Company\CompanyController@currencyEditPost')->name('currency-edit-post');
    //AJAX
    Route::post('/acc/currency/check-code','Accounts\Company\CompanyController@currencyCheckCode')->name('currency-check-code');
    Route::post('/acc/currency/check-name','Accounts\Company\CompanyController@currencyCheckName')->name('currency-check-name');
    Route::post('/acc/country/check-code','Accounts\Company\CompanyController@countryCheckCode')->name('country-check-code');
    Route::post('/acc/country/check-name','Accounts\Company\CompanyController@countryCheckName')->name('country-check-name');


    //Country
    Route::get('/acc/country/list','Accounts\Company\CompanyController@countryList')->name('country-list');

    Route::get('/acc/country/create','Accounts\Company\CompanyController@countryCreate')->name('country-create');
    Route::post('/acc/country/create/post','Accounts\Company\CompanyController@countryCreatePost')->name('country-create-post');

    Route::get('/acc/country/edit','Accounts\Company\CompanyController@countryEdit')->name('country-edit');
    Route::post('/acc/country/edit/post','Accounts\Company\CompanyController@countryEditPost')->name('country-edit-post');

    //PROVINCE
    Route::get('/acc/province/list','Accounts\Company\CompanyController@provinceList')->name('province-list');

    Route::get('/acc/province/create','Accounts\Company\CompanyController@provinceCreate')->name('province-create');
    Route::post('/acc/province/create/post','Accounts\Company\CompanyController@provinceCreatePost')->name('province-create-post');

    Route::get('/acc/province/edit','Accounts\Company\CompanyController@provinceEdit')->name('province-edit');
    Route::post('/acc/province/edit/post','Accounts\Company\CompanyController@provinceEditPost')->name('province-edit-post');

    //CITY
    Route::get('/acc/city/list','Accounts\Company\CompanyController@cityList')->name('city-list');

    Route::get('/acc/city/create','Accounts\Company\CompanyController@cityCreate')->name('city-create');
    Route::post('/acc/city/create/post','Accounts\Company\CompanyController@cityCreatePost')->name('city-create-post');

    Route::get('/acc/city/edit','Accounts\Company\CompanyController@cityEdit')->name('city-edit');
    Route::post('/acc/city/edit/post','Accounts\Company\CompanyController@cityEditPost')->name('city-edit-post');


    //*****Finance Management*******

    // View
    Route::get('/finance/view/search/post','Accounts\FinanceManagement\financeController@finance_view_search_post')->name('finance-view-search-post');

    //
    Route::get('/finance/student/report','Accounts\ReportsController@finance_student_report')->name('finance-student-report');


    //Head Chart of Accountant

    Route::get('/acc/head/chart/list','Accounts\FinanceManagement\financeController@accHeadChartList')->name('head-chart-list');
    Route::get('/acc/head/chart/create','Accounts\FinanceManagement\financeController@accHeadChartCreate')->name('head-chart-create');
    Route::post('/acc/head/chart/store','Accounts\FinanceManagement\financeController@accHeadChartStore')->name('head-chart-store');



    Route::post('/acc/head/chart/check-headaccountid','Accounts\FinanceManagement\financeController@checkheadacctitle')->name('head-chart-account-check-headaccountid');

    Route::get('/acc/head/chart/edit','Accounts\FinanceManagement\financeController@accHeadChartEdit')->name('head-chart-edit');
    Route::post('/acc/head/chart/update','Accounts\FinanceManagement\financeController@accHeadChartUpdate')->name('head-chart-update');

    Route::post('/acc/head/chart/check-headaccountidtitle','Accounts\FinanceManagement\financeController@checkheadaccidtitle')->name('head-chart-account-check-headaccountidtitle');

    //Chart of Accountant
    Route::get('/acc/chart/list','Accounts\FinanceManagement\financeController@accChartList')->name('chart-list');
    Route::get('/acc/chart/create','Accounts\FinanceManagement\financeController@accChartCreate')->name('chart-create');
    Route::post('/acc/chart/store','Accounts\FinanceManagement\financeController@accChartStore')->name('chart-store');

    Route::get('/acc/chart/edit','Accounts\FinanceManagement\financeController@accChartEdit')->name('chart-edit');
    Route::post('/acc/chart/update','Accounts\FinanceManagement\financeController@accChartUpdate')->name('chart-update');

    Route::post('/acc/chart/check-accountidtitle','Accounts\FinanceManagement\financeController@checkaccidtitle')->name('chart-account-check-accountidtitle');

    //Assign Chart of Account to Company
    Route::get('/acc/assigntocompany/list','Accounts\FinanceManagement\financeController@assigntocompanyList')->name('assigntocompany-list');
    Route::get('/acc/assigntocompany/create','Accounts\FinanceManagement\financeController@assigntocompanyCreate')->name('assigntocompany-create');
    Route::post('/acc/assigntocompany/store','Accounts\FinanceManagement\financeController@assigntocompanyStore')->name('assigntocompany-store');

    Route::get('/acc/assigntocompany/edit','Accounts\FinanceManagement\financeController@assigntocompanyEdit')->name('assigntocompany-edit');
    Route::post('/acc/assigntocompany/update','Accounts\FinanceManagement\financeController@assigntocompanyUpdate')->name('assigntocompany-update');

    Route::post('/acc/assigntocompany/get-companytitlebyid','Accounts\FinanceManagement\financeController@getcompanytitlebyid')->name('get-companytitlebyid');
    Route::post('/acc/assigntocompany/get-accounttitlebyid','Accounts\FinanceManagement\financeController@getaccounttitlebyid')->name('get-accounttitlebyid');

    //Assign Chart of Account to head
    Route::get('/acc/assigntohead/list','Accounts\FinanceManagement\financeController@assigntoheadList')->name('assigntohead-list');
    Route::get('/acc/assigntohead/create','Accounts\FinanceManagement\financeController@assigntoheadCreate')->name('assigntohead-create');
    Route::post('/acc/assigntohead/store','Accounts\FinanceManagement\financeController@assigntoheadStore')->name('assigntohead-store');

    Route::get('/acc/assigntohead/edit','Accounts\FinanceManagement\financeController@assigntoheadEdit')->name('assigntohead-edit');
    Route::post('/acc/assigntohead/update','Accounts\FinanceManagement\financeController@assigntoheadUpdate')->name('assigntohead-update');

    Route::post('/acc/assigntohead/get-companytitlebyid','Accounts\FinanceManagement\financeController@getcompanytitlebyid_forhead')->name('get-companytitlebyid_forhead');
    Route::post('/acc/assigntohead/get-accounttitlebyid','Accounts\FinanceManagement\financeController@getaccounttitlebyid_forhead')->name('get-accounttitlebyid_forhead');
    Route::post('/acc/assigntohead/get-headaccounttitlebyid','Accounts\FinanceManagement\financeController@getheadaccounttitlebyid_forhead')->name('get-headaccounttitlebyid_forhead');

    //Report Head Title
    Route::get('/acc/reportheadtitle/list','Accounts\FinanceManagement\financeController@reportheadtitleList')->name('reportheadtitle-list');
    Route::get('/acc/reportheadtitle/create','Accounts\FinanceManagement\financeController@reportheadtitleCreate')->name('reportheadtitle-create');
    Route::post('/acc/reportheadtitle/store','Accounts\FinanceManagement\financeController@reportheadtitleStore')->name('reportheadtitle-store');

    Route::get('/acc/reportheadtitle/edit','Accounts\FinanceManagement\financeController@reportheadtitleEdit')->name('reportheadtitle-edit');
    Route::post('/acc/reportheadtitle/update','Accounts\FinanceManagement\financeController@reportheadtitleUpdate')->name('reportheadtitle-update');

    Route::post('/acc/reportheadtitle/get-companytitlebyid','Accounts\FinanceManagement\financeController@getcompanytitlebyid_forreportheadtitle')->name('get-companytitlebyid_forreportheadtitle');
    Route::post('/acc/reportheadtitle/check-reportheadtitledata','Accounts\FinanceManagement\financeController@check_reportheadtitledata')->name('check-reportheadtitledata');

    //Create Report Class
    Route::get('/acc/reportclass/list','Accounts\FinanceManagement\financeController@reportclassList')->name('reportclass-list');
    Route::get('/acc/reportclass/create','Accounts\FinanceManagement\financeController@reportclassCreate')->name('reportclass-create');
    Route::post('/acc/reportclass/store','Accounts\FinanceManagement\financeController@reportclassStore')->name('reportclass-store');

    Route::get('/acc/reportclass/edit','Accounts\FinanceManagement\financeController@reportclassEdit')->name('reportclass-edit');
    Route::post('/acc/reportclass/update','Accounts\FinanceManagement\financeController@reportclassUpdate')->name('reportclass-update');

    Route::post('/acc/reportclass/get-companytitlebyid','Accounts\FinanceManagement\financeController@getcompanytitlebyid_forreportclass')->name('get-companytitlebyid_forreportclass');
    Route::post('/acc/reportclass/get-reportheadtitlebyid','Accounts\FinanceManagement\financeController@getreportheadtitlebyid_forreportclass')->name('get-reportheadtitlebyid_forreportclass');
    Route::post('/acc/reportclass/check-reportclassdata','Accounts\FinanceManagement\financeController@check_reportclassdata')->name('check-reportclassdata');

    //Create Particulars For Report Class
    Route::get('/acc/particularsforreportclass/list','Accounts\FinanceManagement\financeController@particularsforreportclassList')->name('particularsforreportclass-list');
    Route::get('/acc/particularsforreportclass/create','Accounts\FinanceManagement\financeController@particularsforreportclassCreate')->name('particularsforreportclass-create');
    Route::post('/acc/particularsforreportclass/store','Accounts\FinanceManagement\financeController@particularsforreportclassStore')->name('particularsforreportclass-store');

    Route::get('/acc/particularsforreportclass/edit','Accounts\FinanceManagement\financeController@particularsforreportclassEdit')->name('particularsforreportclass-edit');
    Route::post('/acc/particularsforreportclass/update','Accounts\FinanceManagement\financeController@particularsforreportclassUpdate')->name('particularsforreportclass-update');


    Route::post('/acc/particularsforreportclass/get-companytitlebyid','Accounts\FinanceManagement\financeController@getcompanytitlebyid_forparticularsforreportclass')->name('get-companytitlebyid_forparticularsforreportclass');
    Route::post('/acc/particularsforreportclass/check-particularsforreportclassdata','Accounts\FinanceManagement\financeController@check_particularsforreportclassdata')->name('check-particularsforreportclassdata');

     //Assign Particulars To Report Class
     Route::get('/acc/assignparticularstoreportclass/list','Accounts\FinanceManagement\financeController@assignparticularstoreportclassList')->name('assignparticularstoreportclass-list');
     Route::get('/acc/assignparticularstoreportclass/create','Accounts\FinanceManagement\financeController@assignparticularstoreportclassCreate')->name('assignparticularstoreportclass-create');
     Route::post('/acc/assignparticularstoreportclass/store','Accounts\FinanceManagement\financeController@assignparticularstoreportclassStore')->name('assignparticularstoreportclass-store');

     Route::get('/acc/assignparticularstoreportclass/edit','Accounts\FinanceManagement\financeController@assignparticularstoreportclassEdit')->name('assignparticularstoreportclass-edit');
     Route::post('/acc/assignparticularstoreportclass/update','Accounts\FinanceManagement\financeController@assignparticularstoreportclassUpdate')->name('assignparticularstoreportclass-update');

     Route::post('/acc/assignparticularstoreportclass/get-companytitlebyid','Accounts\FinanceManagement\financeController@getcompanytitlebyid_forassignparticularstoreportclass')->name('get-companytitlebyid_forassignparticularstoreportclass');
     Route::post('/acc/assignparticularstoreportclass/get-reportclassdata','Accounts\FinanceManagement\financeController@getreportclassdata_forassignparticularstoreportclass')->name('get-reportclassdata_forassignparticularstoreportclass');
     Route::post('/acc/assignparticularstoreportclass/get-asignparticularsdata','Accounts\FinanceManagement\financeController@getasignparticularsdata_forassignparticularstoreportclass')->name('get-asignparticularsdata_forassignparticularstoreportclass');
    //  Route::post('/acc/assignparticularstoreportclass/check-assign_particulars','Accounts\FinanceManagement\financeController@checkassign_particulars_forassignparticularstoreportclass')->name('check-assign_particulars_forassignparticularstoreportclass');

     //Create Head of Account
    Route::get('/acc/headofaccount/list','Accounts\FinanceManagement\financeController@headofaccountList')->name('headofaccount-list');
    Route::get('/acc/headofaccount/create','Accounts\FinanceManagement\financeController@headofaccountCreate')->name('headofaccount-create');
    Route::post('/acc/headofaccount/store','Accounts\FinanceManagement\financeController@headofaccountStore')->name('headofaccount-store');

    Route::get('/acc/headofaccount/edit','Accounts\FinanceManagement\financeController@headofaccountEdit')->name('headofaccount-edit');
    Route::post('/acc/headofaccount/update','Accounts\FinanceManagement\financeController@headofaccountUpdate')->name('headofaccount-update');

    Route::post('/acc/headofaccount/get-companytitlebyid','Accounts\FinanceManagement\financeController@getcompanytitlebyid_forheadofaccount')->name('get-companytitlebyid_forheadofaccount');
    Route::post('/acc/headofaccount/get-accounttitlebyid','Accounts\FinanceManagement\financeController@getaccounttitlebyid_forheadofaccount')->name('get-accounttitlebyid_forheadofaccount');
    Route::post('/acc/headofaccount/check-duplicatedata','Accounts\FinanceManagement\financeController@checkduplicate_forheadofaccount')->name('check-duplicatedata_forheadofaccount');


     //Assign Head Of Accounts To Report Head & Class
     Route::get('/acc/assignheadacctorhc/list','Accounts\FinanceManagement\financeController@assignheadacctorhcList')->name('assignheadacctorhc-list');
     Route::get('/acc/assignheadacctorhc/create','Accounts\FinanceManagement\financeController@assignheadacctorhcCreate')->name('assignheadacctorhc-create');
     Route::post('/acc/assignheadacctorhc/store','Accounts\FinanceManagement\financeController@assignheadacctorhcStore')->name('assignheadacctorhc-store');

     Route::get('/acc/assignheadacctorhc/edit','Accounts\FinanceManagement\financeController@assignheadacctorhcEdit')->name('assignheadacctorhc-edit');
     Route::post('/acc/assignheadacctorhc/update','Accounts\FinanceManagement\financeController@assignheadacctorhcUpdate')->name('assignheadacctorhc-update');

     Route::post('/acc/assignheadacctorhc/get-companytitlebyid','Accounts\FinanceManagement\financeController@getcompanytitlebyid_forassignheadacctorhc')->name('get-companytitlebyid_forassignheadacctorhc');
     Route::post('/acc/assignheadacctorhc/get-reportheadtitledata','Accounts\FinanceManagement\financeController@getreportheadtitledata_forassignheadacctorhc')->name('get-reportheadtitle_forassignheadacctorhc');
     Route::post('/acc/assignheadacctorhc/get-reportclassdata','Accounts\FinanceManagement\financeController@getreportclassdata_forassignheadacctorhc')->name('get-reportclassdata_forassignheadacctorhc');
     Route::post('/acc/assignheadacctorhc/get-headofaccdata','Accounts\FinanceManagement\financeController@getheadofaccdata_forassignheadacctorhc')->name('get-headofaccdata_forassignheadacctorhc');

    //Head Of Accounts Type
    Route::get('/acc/headofacctype/list','Accounts\FinanceManagement\financeController@headofacctypeList')->name('headofacctype-list');
    Route::get('/acc/headofacctype/create','Accounts\FinanceManagement\financeController@headofacctypeCreate')->name('headofacctype-create');
    Route::post('/acc/headofacctype/store','Accounts\FinanceManagement\financeController@headofacctypeStore')->name('headofacctype-store');

    Route::get('/acc/headofacctype/edit','Accounts\FinanceManagement\financeController@headofacctypeEdit')->name('headofacctype-edit');
    Route::post('/acc/headofacctype/update','Accounts\FinanceManagement\financeController@headofacctypeUpdate')->name('headofacctype-update');


    Route::post('/acc/headofacctype/get-companytitlebyid','Accounts\FinanceManagement\financeController@getcompanytitlebyid_forheadofacctype')->name('get-companytitlebyid_forheadofacctype');
    Route::post('/acc/headofacctype/get-headofaccdata','Accounts\FinanceManagement\financeController@getheadofaccdata_forheadofacctype')->name('get-headofaccdata_forheadofacctype');
    Route::post('/acc/headofacctype/check-duplicatedata','Accounts\FinanceManagement\financeController@checkduplicatedata_forheadofacctype')->name('check-duplicatedata_forheadofacctype');

    //Assign Accounts Type To Report Head & Class

    Route::get('/acc/assignacctypetorhc/list','Accounts\FinanceManagement\financeController@assignacctypetorhcList')->name('assignacctypetorhc-list');
    Route::get('/acc/assignacctypetorhc/create','Accounts\FinanceManagement\financeController@assignacctypetorhcCreate')->name('assignacctypetorhc-create');
    Route::post('/acc/assignacctypetorhc/store','Accounts\FinanceManagement\financeController@assignacctypetorhcStore')->name('assignacctypetorhc-store');

    Route::get('/acc/assignacctypetorhc/edit','Accounts\FinanceManagement\financeController@assignacctypetorhcEdit')->name('assignacctypetorhc-edit');
    Route::post('/acc/assignacctypetorhc/update','Accounts\FinanceManagement\financeController@assignacctypetorhcUpdate')->name('assignacctypetorhc-update');

    Route::post('/acc/assignacctypetorhc/get-companytitlebyid','Accounts\FinanceManagement\financeController@getcompanytitlebyid_forassignacctypetorhc')->name('get-companytitlebyid_forassignacctypetorhc');
    Route::post('/acc/assignacctypetorhc/get-reportheadtitledata','Accounts\FinanceManagement\financeController@getreportheadtitledata_forassignacctypetorhc')->name('get-reportheadtitle_forassignacctypetorhc');
    Route::post('/acc/assignacctypetorhc/get-reportclassdata','Accounts\FinanceManagement\financeController@getreportclassdata_forassignacctypetorhc')->name('get-reportclassdata_forassignacctypetorhc');
    Route::post('/acc/assignacctypetorhc/get-headofaccdata','Accounts\FinanceManagement\financeController@getheadofaccdata_forassignacctypetorhc')->name('get-headofaccdata_forassignacctypetorhc');
    Route::post('/acc/assignacctypetorhc/get-headacctypedata','Accounts\FinanceManagement\financeController@getheadacctypedata_forassignacctypetorhc')->name('get-headacctypedata_forassignacctypetorhc');

    //Group Accounts

    Route::get('/acc/groupaccounts/list','Accounts\FinanceManagement\financeController@groupaccountsList')->name('groupaccounts-list');
    Route::get('/acc/groupaccounts/create','Accounts\FinanceManagement\financeController@groupaccountsCreate')->name('groupaccounts-create');
    Route::post('/acc/groupaccounts/store','Accounts\FinanceManagement\financeController@groupaccountsStore')->name('groupaccounts-store');

    Route::get('/acc/groupaccounts/edit','Accounts\FinanceManagement\financeController@groupaccountsEdit')->name('groupaccounts-edit');
    Route::post('/acc/groupaccounts/update','Accounts\FinanceManagement\financeController@groupaccountsUpdate')->name('groupaccounts-update');

    Route::post('/acc/groupaccounts/get-accounttitlebyid','Accounts\FinanceManagement\financeController@getaccounttitlebyid_forgroupaccounts')->name('get-accounttitlebyid_forgroupaccounts');
    Route::post('/acc/groupaccounts/get-companytitlebyid','Accounts\FinanceManagement\financeController@getcompanytitlebyid_forgroupaccounts')->name('get-companytitlebyid_forgroupaccounts');
    Route::post('/acc/groupaccounts/get-headofaccdata','Accounts\FinanceManagement\financeController@getheadofaccdata_forgroupaccounts')->name('get-headofaccdata_forgroupaccounts');
    Route::post('/acc/groupaccounts/check-duplicatedata','Accounts\FinanceManagement\financeController@checkduplicatedata_forgroupaccounts')->name('check-duplicatedata_forgroupaccounts');

    //Assign Group Account To Account Type

    Route::get('/acc/assigngroupacctoacctype/list','Accounts\FinanceManagement\financeController@assigngroupacctoacctypeList')->name('assigngroupacctoacctype-list');
    Route::get('/acc/assigngroupacctoacctype/create','Accounts\FinanceManagement\financeController@assigngroupacctoacctypeCreate')->name('assigngroupacctoacctype-create');
    Route::post('/acc/assigngroupacctoacctype/store','Accounts\FinanceManagement\financeController@assigngroupacctoacctypeStore')->name('assigngroupacctoacctype-store');

    Route::get('/acc/assigngroupacctoacctype/edit','Accounts\FinanceManagement\financeController@assigngroupacctoacctypeEdit')->name('assigngroupacctoacctype-edit');
    Route::post('/acc/assigngroupacctoacctype/update','Accounts\FinanceManagement\financeController@assigngroupacctoacctypeUpdate')->name('assigngroupacctoacctype-update');

    Route::post('/acc/assigngroupacctoacctype/get-companytitlebyid','Accounts\FinanceManagement\financeController@getcompanytitlebyid_forassigngroupacctoacctype')->name('get-companytitlebyid_forassigngroupacctoacctype');
    Route::post('/acc/assigngroupacctoacctype/get-reportheadtitledata','Accounts\FinanceManagement\financeController@getreportheadtitledata_forassigngroupacctoacctype')->name('get-reportheadtitle_forassigngroupacctoacctype');
    Route::post('/acc/assigngroupacctoacctype/get-reportclassdata','Accounts\FinanceManagement\financeController@getreportclassdata_forassigngroupacctoacctype')->name('get-reportclassdata_forassigngroupacctoacctype');
    Route::post('/acc/assigngroupacctoacctype/get-headofaccdata','Accounts\FinanceManagement\financeController@getheadofaccdata_forassigngroupacctoacctype')->name('get-headofaccdata_forassigngroupacctoacctype');
    Route::post('/acc/assigngroupacctoacctype/get-headacctypedata','Accounts\FinanceManagement\financeController@getheadacctypedata_forassigngroupacctoacctype')->name('get-headacctypedata_forassigngroupacctoacctype');
    Route::post('/acc/assigngroupacctoacctype/get-groupaccdata','Accounts\FinanceManagement\financeController@getgroupaccdata_forassigngroupacctoacctype')->name('get-groupaccdata_forassigngroupacctoacctype');

    //Create Gl Accounts Nature

    Route::get('/acc/glaccnature/list','Accounts\FinanceManagement\financeController@glaccnatureList')->name('glaccnature-list');
    Route::get('/acc/glaccnature/create','Accounts\FinanceManagement\financeController@glaccnatureCreate')->name('glaccnature-create');
    Route::post('/acc/glaccnature/store','Accounts\FinanceManagement\financeController@glaccnatureStore')->name('glaccnature-store');

    Route::get('/acc/glaccnature/edit','Accounts\FinanceManagement\financeController@glaccnatureEdit')->name('glaccnature-edit');
    Route::post('/acc/glaccnature/update','Accounts\FinanceManagement\financeController@glaccnatureUpdate')->name('glaccnature-update');

    Route::post('/acc/glaccnature/get-companytitlebyid','Accounts\FinanceManagement\financeController@getcompanytitlebyid_forglaccnature')->name('get-companytitlebyid_forglaccnature');
    Route::post('/acc/glaccnature/get-chartofacctitlebyid','Accounts\FinanceManagement\financeController@getchartofacctitlebyid_forglaccnature')->name('get-chartofacctitlebyid_forglaccnature');
    Route::post('/acc/glaccnature/check-duplicatedata','Accounts\FinanceManagement\financeController@checkduplicatedata_forglaccnature')->name('check-duplicatedata_forglaccnature');

    //Create Gl Account Coding Range For Auto Code Creation ***Backend Pending***

    Route::get('/acc/glaccautocodecreation/list','Accounts\FinanceManagement\financeController@glaccautocodecreationList')->name('glaccautocodecreation-list');
    Route::get('/acc/glaccautocodecreation/create','Accounts\FinanceManagement\financeController@glaccautocodecreationCreate')->name('glaccautocodecreation-create');
    Route::post('/acc/glaccautocodecreation/store','Accounts\FinanceManagement\financeController@glaccautocodecreationStore')->name('glaccautocodecreation-store');

    Route::get('/acc/glaccautocodecreation/edit','Accounts\FinanceManagement\financeController@glaccautocodecreationEdit')->name('glaccautocodecreation-edit');
    Route::post('/acc/glaccautocodecreation/update','Accounts\FinanceManagement\financeController@glaccautocodecreationUpdate')->name('glaccautocodecreation-update');

    Route::post('/acc/glaccautocodecreation/get-companytitlebyid','Accounts\FinanceManagement\financeController@getcompanytitlebyid_forglaccautocodecreation')->name('get-companytitlebyid_forglaccautocodecreation');
    Route::post('/acc/glaccautocodecreation/get-headacctypedata','Accounts\FinanceManagement\financeController@getheadacctypedata_forglaccautocodecreation')->name('get-headacctypedata_forglaccautocodecreation');


    Route::post('/acc/glaccautocodecreation/check-duplicatedata','Accounts\FinanceManagement\financeController@checkduplicatedata_forglaccautocodecreation')->name('check-duplicatedata_forglaccautocodecreation');

    //Assign Number Range To Department For Auto Code Creation ID

    Route::get('/acc/assignnorangedeptacodec/list','Accounts\FinanceManagement\financeController@assignnorangedeptacodecList')->name('assignnorangedeptacodec-list');
    Route::get('/acc/assignnorangedeptacodec/create','Accounts\FinanceManagement\financeController@assignnorangedeptacodecCreate')->name('assignnorangedeptacodec-create');
    Route::post('/acc/assignnorangedeptacodec/store','Accounts\FinanceManagement\financeController@assignnorangedeptacodecStore')->name('assignnorangedeptacodec-store');

    Route::get('/acc/assignnorangedeptacodec/edit','Accounts\FinanceManagement\financeController@assignnorangedeptacodecEdit')->name('assignnorangedeptacodec-edit');
    Route::post('/acc/assignnorangedeptacodec/update','Accounts\FinanceManagement\financeController@assignnorangedeptacodecUpdate')->name('assignnorangedeptacodec-update');

    Route::post('/acc/assignnorangedeptacodec/get-companytitlebyid','Accounts\FinanceManagement\financeController@getcompanytitlebyid_forassignnorangedeptacodec')->name('get-companytitlebyid_forassignnorangedeptacodec');
    Route::post('/acc/assignnorangedeptacodec/get-faculty_functionalarea','Accounts\FinanceManagement\financeController@getfacultyfunctionalareadata_forassignnorangedeptacodec')->name('get-facultyfunctionalareadata_forassignnorangedeptacodec');
    Route::post('/acc/assignnorangedeptacodec/check-duplicatedata','Accounts\FinanceManagement\financeController@checkduplicatedata_forassignnorangedeptacodec')->name('check-duplicatedata_forassignnorangedeptacodec');

    //Assign Number Range To Group of Department For Auto Code Creation ID

    Route::get('/acc/assignnorangegroupdeptacodec/list','Accounts\FinanceManagement\financeController@assignnorangegroupdeptacodecList')->name('assignnorangegroupdeptacodec-list');
    Route::get('/acc/assignnorangegroupdeptacodec/create','Accounts\FinanceManagement\financeController@assignnorangegroupdeptacodecCreate')->name('assignnorangegroupdeptacodec-create');
    Route::post('/acc/assignnorangegroupdeptacodec/store','Accounts\FinanceManagement\financeController@assignnorangegroupdeptacodecStore')->name('assignnorangegroupdeptacodec-store');

    Route::get('/acc/assignnorangegroupdeptacodec/edit','Accounts\FinanceManagement\financeController@assignnorangegroupdeptacodecEdit')->name('assignnorangegroupdeptacodec-edit');
    Route::post('/acc/assignnorangegroupdeptacodec/update','Accounts\FinanceManagement\financeController@assignnorangegroupdeptacodecUpdate')->name('assignnorangegroupdeptacodec-update');

    Route::post('/acc/assignnorangegroupdeptacodec/get-companytitlebyid','Accounts\FinanceManagement\financeController@getcompanytitlebyid_forassignnorangegroupdeptacodec')->name('get-companytitlebyid_forassignnorangegroupdeptacodec');
    Route::post('/acc/assignnorangegroupdeptacodec/get-faculty_functionalarea','Accounts\FinanceManagement\financeController@getfacultyfunctionalareadata_forassignnorangegroupdeptacodec')->name('get-facultyfunctionalareadata_forassignnorangegroupdeptacodec');
    Route::post('/acc/assignnorangegroupdeptacodec/check-duplicatedata','Accounts\FinanceManagement\financeController@checkduplicatedata_forassignnorangegroupdeptacodec')->name('check-duplicatedata_forassignnorangegroupdeptacodec');


    //Create GL Accounts


    Route::get('/acc/glaccounts/list','Accounts\FinanceManagement\financeController@glaccountsList')->name('glaccounts-list');
    Route::get('/acc/glaccounts/create','Accounts\FinanceManagement\financeController@glaccountsCreate')->name('glaccounts-create');
    Route::post('/acc/glaccounts/store','Accounts\FinanceManagement\financeController@glaccountsStore')->name('glaccounts-store');

    Route::get('/acc/glaccounts/edit','Accounts\FinanceManagement\financeController@glaccountsEdit')->name('glaccounts-edit');
    Route::post('/acc/glaccounts/update','Accounts\FinanceManagement\financeController@glaccountsUpdate')->name('glaccounts-update');

    Route::post('/acc/glaccounts/get-companytitlebyid','Accounts\FinanceManagement\financeController@getcompanytitlebyid_forglaccounts')->name('get-companytitlebyid_forglaccounts');
    Route::post('/acc/glaccounts/get-headofaccdata','Accounts\FinanceManagement\financeController@getheadofaccdata_forglaccounts')->name('get-headofaccdata_forglaccounts');
    Route::post('/acc/glaccounts/get-headacctypedata','Accounts\FinanceManagement\financeController@getheadacctypedata_forglaccounts')->name('get-headacctypedata_forglaccounts');
    Route::post('/acc/glaccounts/get-glaccdata','Accounts\FinanceManagement\financeController@getglaccdata_forglaccounts')->name('get-glaccdata_forglaccounts');

    //Assign GL Accounts To Report & Chart Of Account Structures ***Backend Pending***

    Route::get('/acc/assignglacctorchartacc/list','Accounts\FinanceManagement\financeController@assignglacctorchartaccList')->name('assignglacctorchartacc-list');
    Route::get('/acc/assignglacctorchartacc/create','Accounts\FinanceManagement\financeController@assignglacctorchartaccCreate')->name('assignglacctorchartacc-create');
    Route::post('/acc/assignglacctorchartacc/store','Accounts\FinanceManagement\financeController@assignglacctorchartaccStore')->name('assignglacctorchartacc-store');

    Route::get('/acc/assignglacctorchartacc/edit','Accounts\FinanceManagement\financeController@assignglacctorchartaccEdit')->name('assignglacctorchartacc-edit');
    Route::post('/acc/assignglacctorchartacc/update','Accounts\FinanceManagement\financeController@assignglacctorchartaccUpdate')->name('assignglacctorchartacc-update');

    Route::post('/acc/assignglacctorchartacc/get-companytitlebyid','Accounts\FinanceManagement\financeController@getcompanytitlebyid_forassignglacctorchartacc')->name('get-companytitlebyid_forassignglacctorchartacc');


    Route::post('/acc/assignglacctorchartacc/get-chartofacctitlebyid','Accounts\FinanceManagement\financeController@getchartofacctitlebyid_forassignglacctorchartacc')->name('get-chartofacctitlebyid_forassignglacctorchartacc');


    Route::post('/acc/assignglacctorchartacc/get-reportheadtitledata','Accounts\FinanceManagement\financeController@getreportheadtitledata_forassignglacctorchartacc')->name('get-reportheadtitle_forassignglacctorchartacc');
    Route::post('/acc/assignglacctorchartacc/get-reportclassdata','Accounts\FinanceManagement\financeController@getreportclassdata_forassignglacctorchartacc')->name('get-reportclassdata_forassignglacctorchartacc');
    Route::post('/acc/assignglacctorchartacc/get-headofaccdata','Accounts\FinanceManagement\financeController@getheadofaccdata_forassignglacctorchartacc')->name('get-headofaccdata_forassignglacctorchartacc');
    Route::post('/acc/assignglacctorchartacc/get-headacctypedata','Accounts\FinanceManagement\financeController@getheadacctypedata_forassignglacctorchartacc')->name('get-headacctypedata_forassignglacctorchartacc');
    Route::post('/acc/assignglacctorchartacc/get-groupaccdata','Accounts\FinanceManagement\financeController@getgroupaccdata_forassignglacctorchartacc')->name('get-groupaccdata_forassignglacctorchartacc');
    Route::post('/acc/assignglacctorchartacc/get-pheadaccdata','Accounts\FinanceManagement\financeController@getpheadaccdata_forassignglacctorchartacc')->name('get-pheadaccdata_forassignglacctorchartacc');
    Route::post('/acc/assignglacctorchartacc/get-glaccdata','Accounts\FinanceManagement\financeController@getglaccdata_forassignglacctorchartacc')->name('get-glaccdata_forassignglacctorchartacc');


});

/*accounts routes goes here*/

/*
|--------------------------------------------------------------------------
|                          Student Center Start
|--------------------------------------------------------------------------
*/
    Route::group(['middleware' => ['permission:Student Center-list']], function () {


//**Student Profile**

        Route::get('/studentcenter/profile/view','StudentCenter\StudentProfileController@profile_view')->name('profile-view');

        Route::post('/studentcenter/profile/update','StudentCenter\StudentProfileController@profile_update')->name('profile-update');



        // **New Student Enorllment**

        Route::get('/studentcenter/profile/create','StudentCenter\StudentProfileController@profile_create')->name('profile-create');

        Route::post('/studentcenter/profile/store','StudentCenter\StudentProfileController@profile_store')->name('profile-store');



        // Profile Created Success

        Route::get('/studentcenter/profile/created-success','StudentCenter\StudentProfileController@profile_created_success')->name('profile-created-success');

        Route::post('/studentcenter/profile/created-success-store','StudentCenter\StudentProfileController@profile_created_success_store')->name('profile-created-success-store');

        // Profile Created Success



        // Student Academic Details

        Route::get('/studentcenter/profile/academic-details','StudentCenter\StudentProfileController@academic_details')->name('student-academic-details');

        Route::post('/studentcenter/profile/academic-details/store','StudentCenter\StudentProfileController@academic_details_store')->name('student-academic-details-store');

        Route::get('/studentcenter/profile/academic-details/add-qualification-row-get','StudentCenter\StudentProfileController@academic_details_add_qualification_row_get')->name('student-academic-details-add-qualification-row-get');



        // Ajax

        Route::post('/studentcenter/profile/getprogrambyprojectid','StudentCenter\StudentProfileController@get_program_by_projectid')->name('get-program-by-projectid');

        Route::post('/studentcenter/profile/getsemesterclassbyprogramid','StudentCenter\StudentProfileController@get_semesterclass_by_programid')->name('get-semesterclass-by-programid');

        Route::post('/studentcenter/profile/getclasscodebysemesterclass','StudentCenter\StudentProfileController@get_classcode_by_semesterclass')->name('get-classcode-by-semesterclass');



        //**Print Enrollment Report**

        Route::get('/studentcenter/enrollment/form','StudentCenter\StudentProfileController@std_enrollment_form')->name('student-enrollment-form');

        Route::get('/studentcenter/enrollment/pdf/{id}','StudentCenter\StudentProfileController@std_enrollment_pdf')->name('student-enrollment-form-pdf');





        //**Edit Student Picture**

        Route::get('/studentcenter/picture/edit','StudentCenter\StudentProfileController@edit_student_picture')->name('edit-student-picture');

        Route::post('/studentcenter/picture/update','StudentCenter\StudentProfileController@update_student_picture')->name('update-student-picture');



        //**Student Deactivation**

        Route::get('/studentcenter/deactivation','StudentCenter\StudentProfileController@deactivation')->name('student-deactivation');

        Route::post('/studentcenter/deactivation/store','StudentCenter\StudentProfileController@deactivation_store')->name('student-deactivation-store');

        Route::post('/studentcenter/deactivation/substatus/store','StudentCenter\StudentProfileController@deactivation_substatus_store')->name('student-deactivation-substatus-store');



        // Ajax

        Route::post('/studentcenter/deactivation/getsubstatusbystatus','StudentCenter\StudentProfileController@get_sub_status_by_status')->name('get-sub-status-by-status');

        Route::post('/studentcenter/deactivation/getsubstatusbystatus-foraddsubstatus','StudentCenter\StudentProfileController@get_sub_status_by_status_foraddsubstatus')->name('get-sub-status-by-status-foraddsubstatus');



        //**Student Transfer**

        Route::get('/studentcenter/transfer','StudentCenter\StudentProfileController@transfer')->name('student-transfer');

        Route::post('/studentcenter/transfer/store','StudentCenter\StudentProfileController@transfer_store')->name('student-transfer-store');



        // Issuing Student Card **Pending**

        Route::get('/studentcenter/issuingcard','StudentCenter\StudentProfileController@issuingcard')->name('student-issuingcard');

        Route::post('/studentcenter/issuingcard/store','StudentCenter\StudentProfileController@issuingcard_store')->name('student-issuingcard-store');



        // **Student Complete Removal**

        Route::get('/studentcenter/complete-profile-removal','StudentCenter\StudentProfileController@complete_profile_removal')->name('student-complete-profile-removal');

        Route::post('/studentcenter/complete-profile-removal/store','StudentCenter\StudentProfileController@complete_profile_removal_store')->name('student-complete-profile-removal-store');



        // **Change Student Password**

        Route::get('/studentcenter/changeloginpassword','StudentCenter\StudentProfileController@changeloginpassword')->name('student-changeloginpassword');

        Route::post('/studentcenter/changeloginpassword/store','StudentCenter\StudentProfileController@changeloginpassword_store')->name('student-changeloginpassword-store');



        //  Student Hostel Management

        Route::get('/studentcenter/hostelmanagement','StudentCenter\StudentProfileController@hostelmanagement')->name('student-hostelmanagement');

        Route::post('/studentcenter/hostelmanagement/store','StudentCenter\StudentProfileController@hostelmanagement_store')->name('student-hostelmanagement-store');

        // Ajax

        Route::get('/studentcenter/hostelmanagement/getroomnobyhostelid','StudentCenter\StudentProfileController@get_roomno_by_hostelid')->name('get-roomno-by-hostelid');



        //  Student Transport Management

        Route::get('/studentcenter/transportmanagement','StudentCenter\StudentProfileController@transportmanagement')->name('student-transportmanagement');

        Route::post('/studentcenter/transportmanagement/store','StudentCenter\StudentProfileController@transportmanagement_store')->name('student-transportmanagement-store');



        //Manage Student Certificate

        Route::get('/studentcenter/manage/std/certificate','StudentCenter\StudentProfileController@manage_std_certificate')->name('studentcenter-manage-std-certificate');

        Route::post('/studentcenter/manage/std/certificate/store','StudentCenter\StudentProfileController@manage_std_certificate_store')->name('studentcenter-manage-std-certificate-store');



        // PDF

        Route::get('/studentcenter/manage/std/certificate/{id}/{certificate_name}/{certificate_id}','StudentCenter\StudentProfileController@manage_std_certificate_pdf')->name('studentcenter-manage-std-certificate-pdf');



        //***********STUDENT COURSE REGISTRATION**************************



        // Student Curriculum

        Route::get('/studentcenter/student/curriculum','StudentCenter\StudentCourcesRegistrationController@index')->name('studentcenter/student/curriculum');

        Route::get('/studentcenter/student/curriculum_list','StudentCenter\StudentCourcesRegistrationController@studentCurriculum')->name('studentcenter/student/curriculum_list');



        // All Registered Courses

        Route::get('/studentcenter/registered/courses','StudentCenter\StudentCourcesRegistrationController@registeredCoursesList')->name('studentcenter/registered/courses');

        Route::get('/studentcenter/registered/courses_list','StudentCenter\StudentCourcesRegistrationController@registeredCourses')->name('studentcenter/registered/courses_list');

        // Route::get('/studentcenter/course/registration','StudentCenter\StudentCourcesRegistrationController@coreseRegistrationView')->name('studentcenter/course/registration');



        // Remove Course Registration

        Route::get('/studentcenter/remove/course_view','StudentCenter\StudentCourcesRegistrationController@removeCourseList')->name('studentcenter/remove/course_view');

        Route::get('/studentcenter/remove/course_list','StudentCenter\StudentCourcesRegistrationController@removeRegisteredCourseList')->name('studentcenter/remove/course_list');

        Route::get('/studentcenter/remove/registered_course','StudentCenter\StudentCourcesRegistrationController@removeRegisteredCourse')->name('studentcenter/remove/registered_course');



        // Change Offer No / Section

        Route::get('/studentcenter/change/offeno_view','StudentCenter\StudentCourcesRegistrationController@changeOfferNo')->name('studentcenter/change/offeno_view');

        Route::get('/studentcenter/change/offeno_list','StudentCenter\StudentCourcesRegistrationController@changeOfferNoList')->name('studentcenter/change/offeno_list');

        Route::get('/studentcenter/get/offeno','StudentCenter\StudentCourcesRegistrationController@getOfferNo')->name('studentcenter/get/offeno');

        Route::post('/studentcenter/update/offeno','StudentCenter\StudentCourcesRegistrationController@updateOfferNo')->name('studentcenter/update/offeno');

        // Route::get('/studentcenter/student/curriculum','StudentCenter\StudentCourcesRegistrationController@index')->name('studentcenter/student/curriculum');

        // Route::get('/studentcenter/student/curriculum_list','StudentCenter\StudentCourcesRegistrationController@studentCurriculum')->name('studentcenter/student/curriculum_list');

        // Route::get('/studentcenter/registered/courses','StudentCenter\StudentCourcesRegistrationController@registeredCoursesList')->name('studentcenter/registered/courses');

        // Route::get('/studentcenter/registered/courses_list','StudentCenter\StudentCourcesRegistrationController@registeredCourses')->name('studentcenter/registered/courses_list');

        // // Route::get('/studentcenter/course/registration','StudentCenter\StudentCourcesRegistrationController@coreseRegistrationView')->name('studentcenter/course/registration');

        // Route::get('/studentcenter/remove/course_view','StudentCenter\StudentCourcesRegistrationController@removeCourseList')->name('studentcenter/remove/course_view');

        // Route::get('/studentcenter/remove/course_list','StudentCenter\StudentCourcesRegistrationController@removeRegisteredCourseList')->name('studentcenter/remove/course_list');

        // Route::get('/studentcenter/remove/registered_course','StudentCenter\StudentCourcesRegistrationController@removeRegisteredCourse')->name('studentcenter/remove/registered_course');

        // Route::get('/studentcenter/change/offeno_view','StudentCenter\StudentCourcesRegistrationController@changeOfferNo')->name('studentcenter/change/offeno_view');

        // Route::get('/studentcenter/change/offeno_list','StudentCenter\StudentCourcesRegistrationController@changeOfferNoList')->name('studentcenter/change/offeno_list');

        // Route::get('/studentcenter/get/offeno','StudentCenter\StudentCourcesRegistrationController@getOfferNo')->name('studentcenter/get/offeno');

        // Route::post('/studentcenter/update/offeno','StudentCenter\StudentCourcesRegistrationController@updateOfferNo')->name('studentcenter/update/offeno');



        // Register New Courses

        Route::get('/studentcenter/course/registration','StudentCenter\StudentCourcesRegistrationController@preCourseRegistration')->name('/studentcenter/course/registration');

        Route::get('/studentcenter/course/registration/go/course/registration/{id}','StudentCenter\StudentCourcesRegistrationController@go_for_course_registration')->name('/studentcenter/course/registration/go/course/registration');



        Route::post('/go/course/registration/store','StudentCenter\StudentCourcesRegistrationController@go_for_course_registration_store')->name('/go/course/registration/store');

        Route::post('/go/course/registration/delete','StudentCenter\StudentCourcesRegistrationController@go_for_course_registration_delete')->name('/go/course/registration/delete');



        // Go For Equivalency Course Registration

        Route::get('/studentcenter/course/registration/go/equivalency/course/registration/{id}','StudentCenter\StudentCourcesRegistrationController@go_for_equivalency_course_registration')->name('/studentcenter/course/registration/go/equivalency/course/registration');

        Route::get('/studentcenter/course/registration/go/equivalency/register/course/now/{id}','StudentCenter\StudentCourcesRegistrationController@go_for_equivalency_register_course_now')->name('/studentcenter/course/registration/go/equivalency/register/course/now');



        // Equivalency Store

        Route::post('/studentcenter/equivalency/course/registration/store','StudentCenter\StudentCourcesRegistrationController@equivalency_course_registration_store')->name('studentcenter-course-registration-equivalency-store');

        Route::post('/go/course/registration/store','StudentCenter\StudentCourcesRegistrationController@go_for_course_registration_store')->name('/go/course/registration/store');

        Route::post('/go/course/registration/delete','StudentCenter\StudentCourcesRegistrationController@go_for_course_registration_delete')->name('/go/course/registration/delete');



        //******Student Accounts******



        // Student Fee Account

        Route::get('/studentcenter/accounts/fee','StudentCenter\StudentAccountController@fee_account')->name('student-fee-account');

        Route::get('/studentcenter/accounts/fee/refresh/from/batch/{id}','StudentCenter\StudentAccountController@fee_account_refresh_from_batch')->name('student-fee-account-refresh-from-batch');



        Route::post('/studentcenter/accounts/fee/edit-package-modal/store','StudentCenter\StudentAccountController@edit_pkg_modal_store_forfee_account')->name('edit-pkg-modal-store');

        Route::post('/studentcenter/accounts/fee/extrafee-package-modal/store','StudentCenter\StudentAccountController@extrafee_pkg_modal_store_forfee_account')->name('extrafee-pkg-modal-store');



        Route::delete('studentcenter/accounts/fee/extrafee-package/DeleteAll', 'StudentCenter\StudentAccountController@extrafee_pkg_deleteall_forfee_account')->name('extrafee-pkg-deleteall-row');

        Route::delete('studentcenter/accounts/fee/fee-package/DeleteAll', 'StudentCenter\StudentAccountController@fee_pkg_deleteall_forfee_account')->name('fee-pkg-deleteall-row');



        // Ajax

        Route::post('/studentcenter/accounts/fee/getsemesterfeebysemesterid-foreditpkg','StudentCenter\StudentAccountController@get_semester_fee_by_semester_id_foreditpkg')->name('get-semester-fee-by-semesterid-foreditpkg');

        Route::post('/studentcenter/accounts/fee/appendrow-foreditpkg','StudentCenter\StudentAccountController@appendrow_foreditpkg')->name('append-row-foreditpkg');

        Route::post('/studentcenter/accounts/fee/appendrow-forextrafeepkg','StudentCenter\StudentAccountController@appendrow_forextrafeepkg')->name('append-row-forextrafeepkg');



        // Per Paper / CrHr Fee

        Route::get('/studentcenter/accounts/perpaper/crhrfee','StudentCenter\StudentAccountController@perpaper_crhrfee')->name('student-perpaper-crhrfee-account');

        Route::post('/studentcenter/accounts/perpaper/crhrfee/store','StudentCenter\StudentAccountController@perpaper_crhrfee_store')->name('student-perpaper-crhrfee-store-account');



        //  Registered Courses Fee

        Route::get('/studentcenter/accounts/reg-cources-fee','StudentCenter\StudentAccountController@reg_cources_fee')->name('student-change-reg-cources-fee');

        Route::post('/studentcenter/accounts/reg-cources-fee/store','StudentCenter\StudentAccountController@reg_cources_fee_store')->name('student-change-reg-cources-fee-store');



        //  Student Hostel Account

        Route::get('/studentcenter/accounts/hostel','StudentCenter\StudentAccountController@hostel_account')->name('student-hostel-account');





        //  Student Transport Account

        Route::get('/studentcenter/accounts/transport','StudentCenter\StudentAccountController@transport_account')->name('student-transport-account');



        //  Student Ledger

        Route::get('/studentcenter/accounts/ledger','StudentCenter\StudentAccountController@student_ledger')->name('student-ledger-account');



        //  Student Transport Account

        // Route::get('/studentcenter/accounts/transport','StudentCenter\StudentAccountController@transport_account')->name('student-transport-account');



        //  Student Ledger

        // Route::get('/studentcenter/accounts/ledger','StudentCenter\StudentAccountController@student_ledger')->name('student-ledger-account');

        //  Student Transport Account

        Route::get('/studentcenter/accounts/transport','StudentCenter\StudentAccountController@transport_account')->name('student-transport-account');



        //  Student Ledger

        Route::get('/studentcenter/accounts/ledger','StudentCenter\StudentAccountController@student_ledger')->name('student-ledger-account');



        //Issuing Transport Voucher

        Route::get('/studentcenter/vouchers/issuing-transport-vouchers','StudentCenter\StudentVouchersController@issuing_transport_vouchers')->name('issuing-transport-vouchers');

        Route::get('/studentcenter/vouchers/issuing-std-transport-vouchers-data','StudentCenter\StudentVouchersController@issueAllStdTransport')->name('issuing-std-transport-vouchers-data');

        Route::get('/studentcenter/vouchers/extra-transport-package-view','StudentCenter\StudentVouchersController@extraTransportPackageView')->name('extra-transport-package-view');

//    Route::get('/studentcenter/vouchers/genrate-voucher-extra-transport-package-view','StudentCenter\StudentVouchersController@generateVoucherExtraPackage')->name('genrate-voucher-extra-transport-package');

//    Route::get('/studentcenter/vouchers/extra-transport-package-view','StudentCenter\StudentVouchersController@extraTransportPackageView')->name('extra-transport-package-view');

        Route::post('/studentcenter/vouchers/extra-transport-package-store','StudentCenter\StudentVouchersController@extraTransportPackage')->name('extra-transport-package-store');



        // **PDF**



        // Fee

        Route::get('/studentcenter/accounts/ledger/fee-ledger-pdf/{id}','StudentCenter\StudentAccountController@student_ledger_pdf_fee_ledger')->name('student-ledger-account-pdf-fee-ledger');

        Route::get('/studentcenter/accounts/ledger/fee-ledger-pdf/sd/{id}','StudentCenter\StudentAccountController@student_ledger_sd_pdf_fee_ledger')->name('student-ledger-account-sd-pdf-fee-ledger');



        // Hostel

        Route::get('/studentcenter/accounts/ledger/hostel/fee-ledger-pdf/{id}','StudentCenter\StudentAccountController@student_ledger_pdf_hostel_fee_ledger')->name('student-ledger-account-pdf-hostel-fee-ledger');

        Route::get('/studentcenter/accounts/ledger/hostel/fee-ledger-pdf/sd/{id}','StudentCenter\StudentAccountController@student_ledger_sd_pdf_hostel_fee_ledger')->name('student-ledger-account-sd-pdf-hostel-fee-ledger');



        // Transport

        Route::get('/studentcenter/accounts/ledger/transport/fee-ledger-pdf/{id}','StudentCenter\StudentAccountController@student_ledger_pdf_transport_fee_ledger')->name('student-ledger-account-pdf-transport-fee-ledger');

        Route::get('/studentcenter/accounts/ledger/transport/fee-ledger-pdf/sd/{id}','StudentCenter\StudentAccountController@student_ledger_sd_pdf_transport_fee_ledger')->name('student-ledger-account-sd-pdf-transport-fee-ledger');





        //**Issuing Vouchers**



        //Issuing Fee Voucher

        Route::get('/studentcenter/vouchers/issuing-fee-vouchers','StudentCenter\StudentVouchersController@issuing_fee_vouchers')->name('issuing-fee-vouchers');

        Route::post('/studentcenter/vouchers/add-extra-fee-package','StudentCenter\StudentVouchersController@addExtraFeePackage')->name('add-extra-fee-package');

        Route::get('/studentcenter/vouchers/issuing-std-fee-data','StudentCenter\StudentVouchersController@issueAllStdFee')->name('issuing-std-fee-data');

        Route::post('/studentcenter/vouchers/issuing-fee-student-voucher','StudentCenter\StudentVouchersController@generateStdFeeVoucher')->name('issuing-fee-student-voucher');



        //Issuing Hostel Voucher

        Route::get('/studentcenter/vouchers/issuing-hostel-vouchers','StudentCenter\StudentVouchersController@issuing_hostel_vouchers')->name('issuing-hostel-vouchers');

        Route::post('/studentcenter/vouchers/add-hostel-extra-fee-package','StudentCenter\StudentVouchersController@addHostelExtraFeePackage')->name('add-hostel-extra-fee-package');

        Route::get('/studentcenter/vouchers/issuing-hostel-student-data','StudentCenter\StudentVouchersController@issueAllStdHostel')->name('issuing-hostel-student-data');

        Route::post('/studentcenter/vouchers/issuing-hostel-student-voucher','StudentCenter\StudentVouchersController@generateStdHostelVoucher')->name('issuing-hostel-student-voucher');



        //Issuing Transport Voucher

        Route::get('/studentcenter/vouchers/issuing-transport-vouchers','StudentCenter\StudentVouchersController@issuing_transport_vouchers')->name('issuing-transport-vouchers');

        Route::get('/studentcenter/vouchers/issuing-std-transport-vouchers-data','StudentCenter\StudentVouchersController@issueAllStdTransport')->name('issuing-std-transport-vouchers-data');





        //  Change Pending Vouchers Amount

        Route::get('/studentcenter/vouchers/change-pending-amount','StudentCenter\StudentVouchersController@voucher_change_pending_amount')->name('voucher_change_pending_amount');



        //   Issuing General Voucher

        Route::get('/studentcenter/vouchers/issuing-general-vouchers','StudentCenter\StudentVouchersController@issuing_general_vouchers')->name('issuing-general-vouchers');

        Route::get('/studentcenter/vouchers/general-voucher-list','StudentCenter\StudentVouchersController@generalVoucherList')->name('general-voucher-list');

        Route::post('/studentcenter/vouchers/getbank','StudentCenter\StudentVouchersController@getBank')->name('getbank');

        Route::post('/studentcenter/vouchers/general-voucher-store','StudentCenter\StudentVouchersController@generalVoucherStore')->name('general-voucher-store');



        //******Grant Permission******



        // Allow l Grade

//    Route::get('/studentcenter/grantpermission/allow-l-grade','StudentCenter\StudentGrantPermissionController@allow_l_grade')->name('student-allow-l-grade');



        // Allow W Grade

//    Route::get('/studentcenter/grantpermission/allow-w-grade','StudentCenter\StudentGrantPermissionController@allow_w_grade')->name('student-allow-w-grade');



        // Balance Limit Permission



        Route::get('/studentcenter/grantpermission/view','StudentCenter\StudentGrantPermissionController@balanceLimitView')->name('student-grantpermission-view');

        Route::get('/studentcenter/grantpermission/offer_type','StudentCenter\StudentGrantPermissionController@balanceStudentDatan')->name('student-grantpermission-offertype');

        Route::post('/studentcenter/grantpermission/insert','StudentCenter\StudentGrantPermissionController@balanceLimitPermission')->name('student-grantpermission-blnc-insert');



        // PreReq Limit Permission



        Route::get('/studentcenter/grantpermission/prereq_view','StudentCenter\StudentGrantPermissionController@prereqLimitPermissionView')->name('student-grantpermission-prereq-view');

        Route::get('/studentcenter/grantpermission/pre_byofferno','StudentCenter\StudentGrantPermissionController@prereqLimitByOfferNo')->name('student-grantpermission-prereq-byofferno');

        Route::get('/studentcenter/grantpermission/blnc_limit_delete','StudentCenter\StudentGrantPermissionController@deleteBalanceLimitPermission')->name('sfc-balance-delete');

        Route::post('/studentcenter/grantpermission/prereq_insert','StudentCenter\StudentGrantPermissionController@prereqLimitPermission')->name('student-grantpermission-prereq_insert');

        Route::get('/studentcenter/grantpermission/prereq_delete','StudentCenter\StudentGrantPermissionController@deletePreRequisite')->name('sfc-prereq-delete');



        // TimeClash Limit Permission



        Route::get('/studentcenter/grantpermission/timelimit_view','StudentCenter\StudentGrantPermissionController@timeClashLimitView')->name('student-grantpermission-timelimit-view');

        Route::get('/studentcenter/grantpermission/timelimit_offerno','StudentCenter\StudentGrantPermissionController@timeClasByOfferNo')->name('student-grantpermission-timelimit-offerno');

        Route::post('/studentcenter/grantpermission/cashlimit_insert','StudentCenter\StudentGrantPermissionController@timeClasLimitInsert')->name('student-grantpermission-cashlimit_insert');

        Route::get('/studentcenter/grantpermission/cashlimit_delete','StudentCenter\StudentGrantPermissionController@deleteCashLimit')->name('sfc-cashlimit-delete');



        // Freez Student Semester



        Route::get('/studentcenter/grantpermission/freeze_semester_view','StudentCenter\StudentGrantPermissionController@freezeStudentSemesterView')->name('student-grantpermission-freezesemester-view');

        Route::get('/studentcenter/grantpermission/freeze_semester_offerno','StudentCenter\StudentGrantPermissionController@freezeSemesterByOfferNo')->name('student-grantpermission-freezesemester-offerno');

        Route::post('/studentcenter/grantpermission/freeze_semester_insert','StudentCenter\StudentGrantPermissionController@FreezeSemesterInsert')->name('student-grantpermission-freezesemester-insert');

        Route::get('/studentcenter/grantpermission/delete_freeze_semester','StudentCenter\StudentGrantPermissionController@deletdeleteFreezeSemestere')->name('sfc-freeze-semester-delete');



        // Allow I Grade



        Route::get('/studentcenter/grantpermission/allow_i_grade_view','StudentCenter\StudentGrantPermissionController@allowIGrade')->name('student-grantpermission-allow_i_grade_view');

        Route::get('/studentcenter/grantpermission/allow_i_grade_list','StudentCenter\StudentGrantPermissionController@allowIGradeListing')->name('student-grantpermission-allow_i_grade_list');

        Route::get('/studentcenter/grantpermission/allow_i_grade_delete','StudentCenter\StudentGrantPermissionController@allowIGradeDelete')->name('student-grantpermission-allow_i_grade_delete');

        Route::post('/studentcenter/grantpermission/allow_i_grade_add/{offer_no}','StudentCenter\StudentGrantPermissionController@allowIGradeAdd')->name('allow_i_grade_add');



        // Allow W Grade



        Route::get('/studentcenter/grantpermission/allow_w_grade_view','StudentCenter\StudentGrantPermissionController@allowWGrade')->name('student-grantpermission-allow_w_grade_view');

        Route::get('/studentcenter/grantpermission/allow_w_grade_list','StudentCenter\StudentGrantPermissionController@alloWGradeList')->name('student-grantpermission-allow_w_grade_list');

        Route::get('/studentcenter/grantpermission/allow_w_grade_delete','StudentCenter\StudentGrantPermissionController@allowWGradeDelete')->name('student-grantpermission-allow_w_grade_delete');

        Route::post('/studentcenter/grantpermission/allow_w_grade_add/{offer_no}','StudentCenter\StudentGrantPermissionController@alloWGradeAdd')->name('allow_w_grade_add');



        //******Cources Registration******



        // Student Curriculum

        // Route::get('/studentcenter/courcesregistration/student-curriculum','StudentCenter\StudentCourcesRegistrationController@student_curriculum')->name('student-student-curriculum');



        // All Registered Courses

        // Route::get('/studentcenter/courcesregistration/all-registered-cources','StudentCenter\StudentCourcesRegistrationController@all_registered_cources')->name('all-registered-cources');



        // Change Offer No/Section

        // Route::get('/studentcenter/courcesregistration/change-offerno-section','StudentCenter\StudentCourcesRegistrationController@change_std_offerno_section')->name('change-std-offerno-section');



        //******Student Attendance******



        // View Student Attendance

        Route::get('/studentcenter/studentattendance/view','StudentCenter\StudentAttendanceController@view_student_attendance')->name('view-student-attendance');

        Route::get('/studentcenter/studentattendance/list','StudentCenter\StudentAttendanceController@student_attendance_list')->name('student-attendance-list');



        // Ajax

        Route::get('/studentcenter/studentattendance/attendance/detail','StudentCenter\StudentAttendanceController@appendrow_forattendancedetail')->name('studentcenter-studentattendance-attendance-detail');



        // pdf

        Route::get('/studentcenter/attendance/view/pdf/{id}/{bi}','StudentCenter\StudentAttendanceController@student_attendance_view_pdf')->name('student-attendance-view-pdf');





        // Edit Student Attendance

        Route::get('/studentcenter/studentattendance/edit','StudentCenter\StudentAttendanceController@edit_student_attendance')->name('edit-student-attendance');

        Route::get('/studentcenter/studentattendance/edit_view','StudentCenter\StudentAttendanceController@edit_student_attedance_view')->name('edit-attendance-view');

        Route::get('/studentcenter/editstudentattendance/by_offerno','StudentCenter\StudentAttendanceController@edit_attendance_by_offerno')->name('edit-attendance-offerno');

        Route::post('/studentcenter/update/studentattendance','StudentCenter\StudentAttendanceController@updateStudentAttendance')->name('studentcenter/update/studentattendance');

        Route::get('/studentcenter/delete/studentattendance','StudentCenter\StudentAttendanceController@deleteStudentAttendance')->name('studentcenter/delete/studentattendance');



        //**Student Exams**



        // Manual Exam Entry

        Route::get('/studentcenter/studentexam/manual-exam-entry','StudentCenter\StudentExamController@manual_exam_entry')->name('manual-exam-entry');

        Route::get('/studentcenter/studentexam/manual-exam-list','StudentCenter\StudentExamController@manualExamList')->name('manual-exam-list');

        Route::get('/studentcenter/studentexam/manual-exam-edit','StudentCenter\StudentExamController@editManualExam')->name('manual-edit-exam');

        Route::post('/studentcenter/studentexam/manual-exam-update','StudentCenter\StudentExamController@updateManualExams')->name('manual-update-exam');

        Route::get('/studentcenter/studentexam/add-manual-exam','StudentCenter\StudentExamController@addManualExam')->name('add-manual-exam');

        Route::post('/studentcenter/studentexam/store-manual-exam','StudentCenter\StudentExamController@storeManualExam')->name('store-manual-exam');

        Route::get('/studentcenter/studentexam/manual-exam-delete','StudentCenter\StudentExamController@deleteManualExam')->name('manual-exam-delete');

        // I-Grade Exam Entry

        Route::get('/studentcenter/studentexam/l-grade-exam-entry-view','StudentCenter\StudentExamController@igradeExamView')->name('l-grade-exam-entry-view');

        Route::get('/studentcenter/studentexam/l-grade-exam-entry-list','StudentCenter\StudentExamController@igradeExamList')->name('l-grade-exam-entry-list');

        Route::get('/studentcenter/studentexam/l-grade-exam-entry-edit','StudentCenter\StudentExamController@editIGradeExamEntry')->name('l-grade-exam-entry-edit');

        Route::post('/studentcenter/studentexam/l-grade-exam-entry-update','StudentCenter\StudentExamController@updateIGradeExamEntry')->name('l-grade-exam-entry-update');

        // **X-Grade Exam Entry**

        Route::get('/studentcenter/studentexam/x-grade-exam-entry-view','StudentCenter\StudentExamController@xgradeExamView')->name('x-grade-exam-entry-view');

        Route::get('/studentcenter/studentexam/x-grade-exam-entry-list','StudentCenter\StudentExamController@xgradeExamList')->name('x-grade-exam-entry-list');

        Route::get('/studentcenter/studentexam/x-grade-exam-entry-edit','StudentCenter\StudentExamController@editXgradeCancelExam')->name('x-grade-exam-entry-edit');

        Route::post('/studentcenter/studentexam/x-grade-exam-entry-update','StudentCenter\StudentExamController@updateXGradeExam')->name('x-grade-exam-entry-update');

        //E-Grade Exam Entry

        Route::get('/studentcenter/studentexam/e-grade-exam-entry-view','StudentCenter\StudentExamController@egradeExamEntry')->name('e-grade-exam-entry-view');

        Route::get('/studentcenter/studentexam/e-grade-exam-entry-list','StudentCenter\StudentExamController@egradeExamList')->name('e-grade-exam-entry-list');

        Route::get('/studentcenter/studentexam/e-grade-exam-entry-edit','StudentCenter\StudentExamController@editEgradeExam')->name('e-grade-exam-entry-edit');

        Route::post('/studentcenter/studentexam/e-grade-exam-entry-update','StudentCenter\StudentExamController@updateEGradeExam')->name('e-grade-exam-entry-update');

        Route::get('/studentcenter/studentexam/e-grade-exam-entry-create','StudentCenter\StudentExamController@createEGradeEntry')->name('e-grade-exam-entry-create');

        Route::post('/studentcenter/studentexam/e-grade-exam-entry-store','StudentCenter\StudentExamController@storeEgradeExamEntry')->name('e-grade-exam-entry-store');

        // Additional Grade Exam

        Route::get('/studentcenter/studentexam/additional-grade-view','StudentCenter\StudentExamController@additionalGrdeView')->name('additional-grade-view');

        Route::get('/studentcenter/studentexam/additional-grade-list','StudentCenter\StudentExamController@additionalGradeList')->name('additional-grade-list');

        Route::get('/studentcenter/studentexam/additional-grade-edit','StudentCenter\StudentExamController@editAdditionalGrade')->name('additional-grade-edit');

        Route::post('/studentcenter/studentexam/additional-grade-update','StudentCenter\StudentExamController@updateAdditionalGrade')->name('additional-grade-update');

        // **Unofficial Transcript**

        Route::get('/studentcenter/studentexam/unofficial-transcript-view','StudentCenter\StudentExamController@unofficialTranscriptView')->name('unofficial-transcript-view');

        Route::get('/studentcenter/studentexam/unofficial-transcript-list','StudentCenter\StudentExamController@unofficialTranscript')->name('unofficial-transcript-list');

        Route::get('/studentcenter/studentexam/unofficial-transcript-report-pdf/{id}','StudentCenter\StudentExamController@unofficial_assessment_report_pdf')->name('unofficial-transcript-report-pdf');

        Route::get('/studentcenter/studentexam/exam-assessment-report-pdf/{id}','StudentCenter\StudentExamController@exam_assessment_report_pdf')->name('exam-assessment-report-pdf');

        //** MidTerm AdmitCard**

        Route::get('/studentcenter/studentexam/midterm-admitcard-view','StudentCenter\StudentExamController@midtermAdmitcardView')->name('midterm-admitcard-view');

        Route::get('/studentcenter/studentexam/midterm-admitcard','StudentCenter\StudentExamController@midtermAdmitcard')->name('midterm-admitcard');



        Route::get('/studentcenter/studentexam/midterm-admitcard/issue/{base_offer_id}/{sid}','StudentCenter\StudentExamController@midtermAdmitcard_issue')->name('midterm-admitcard-issue');

        Route::get('/studentcenter/studentexam/midterm-admitcard/cancel/{base_offer_id}/{sid}','StudentCenter\StudentExamController@midtermAdmitcard_cancel')->name('midterm-admitcard-cancel');



        // PDF

        Route::get('/studentcenter/studentexam/midterm/admitcart/pdf/{base_offer_id}/{exam_id}/{sid}','StudentCenter\StudentExamController@midterm_admitcard_pdf')->name('studentcenter-studentexam-midterm-admitcart-pdf');



        // **FinlTerm AdmitCard**

        Route::get('/studentcenter/studentexam/finalterm-admitcard-view','StudentCenter\StudentExamController@finalTermAdmitCardView')->name('finalterm-admitcard-view');

        Route::get('/studentcenter/studentexam/finalterm-admitcard','StudentCenter\StudentExamController@finaltermAdmintCard')->name('finalterm-admitcard');



        Route::get('/studentcenter/studentexam/finalterm-admitcard/issue/{base_offer_id}/{sid}','StudentCenter\StudentExamController@finaltermAdmitcard_issue')->name('finalterm-admitcard-issue');

        Route::get('/studentcenter/studentexam/finalterm-admitcard/cancel/{base_offer_id}/{sid}','StudentCenter\StudentExamController@finaltermAdmitcard_cancel')->name('finalterm-admitcard-cancel');



        // PDF

        Route::get('/studentcenter/studentexam/finalterm/admitcart/pdf/{base_offer_id}/{exam_id}/{sid}','StudentCenter\StudentExamController@finalterm_admitcard_pdf')->name('studentcenter-studentexam-finalterm-admitcart-pdf');



        // OBE Dashboard

        Route::get('/studentcenter/studentexam/obe-dashboard-view','StudentCenter\StudentExamController@obeDashboarrdView')->name('obe-dashboard-view');

        Route::get('/studentcenter/studentexam/obe-dashboard-list','StudentCenter\StudentExamController@obeDashboardList')->name('obe-dashboard-list');

        Route::get('/studentcenter/studentexam/obe-activity-wise','StudentCenter\StudentExamController@ploAttainmentActivityWise')->name('obe-activity-wise');

        Route::get('/studentcenter/studentexam/obe/detail','StudentCenter\StudentExamController@appendrow_forobedetail')->name('studentcenter-studentexam-obe-detail');




    });


    // ****ACL OLD NEW START ****

    Route::get('/acl/oldnew/assign-rights-to-user/create','AssignRightsToUsersController@create')->name('acl-oldnew-assign-rights-to-user-create');

    // ***ACL OLD NEW END***







    /*
    |--------------------------------------------------------------------------
    |                          Student Center End
    |--------------------------------------------------------------------------
    */

    /*gate entry routes*/
    Route::group(['middleware' => ['permission:gate-entry-list']], function () {

      Route::GET('/gate/entry/list','GatePass\GatePassController@GateEntryList')->name('gate-entry-list');
      Route::GET('/gate/entry/create','GatePass\GatePassController@GatePassInCreate')->name('gate-entry-create');
      Route::POST('/gate/entry/create/post','GatePass\GatePassController@GatePassInCreatePost')->name('gate-entry-create-post');
      Route::post('/gate/entry/edit','GatePass\GatePassController@edit')->name('gate-entry-edit');
      Route::get('/gate/entry/pass/print','GatePass\GatePassController@gateEntryPassPrint')->name('gate-entry-pass-print');
      Route::get('/security/create','SecurityPass\SecurityPassController@create')->name('security-pass-create');
      Route::post('/security/store','SecurityPass\SecurityPassController@store')->name('security-pass-store');
       Route::get('/security/list','SecurityPass\SecurityPassController@index')->name('security-pass-list');
    });
    /*gate entry routes end*/

    /*  Complaint Management  */
    Route::group(['middleware' => ['permission:complaint-management-list']], function () {

        Route::get('/complaint/type/list','ComplaintManagement\ComplaintManagementController@complaintType')->name('complaint-type');
        Route::post('/complainttypes','ComplaintManagement\ComplaintManagementController@gettypes')->name('complainttypes');
        Route::post('/complaint/type/store','ComplaintManagement\ComplaintManagementController@store')->name('complaint-store');
        Route::get('/complaint/type/create','ComplaintManagement\ComplaintManagementController@complaintTypeCreate')->name('complaint-type-create');


        Route::get('/complaint/type/edit','ComplaintManagement\ComplaintManagementController@complaintTypeEdit')->name('complaint-type-edit');
        Route::post('/complaint/type/edit/post','ComplaintManagement\ComplaintManagementController@complaintTypeEditPost')->name('complaint-type-edit-post');

        //complaint agent list
        Route::get('/complaint/agent/list','ComplaintManagement\ComplaintManagementController@complaintAgentList')->name('complaint-agent-list');
        Route::post('/complaint/agent/list/ajax','ComplaintManagement\ComplaintManagementController@complaintAgentListAjax')->name('complaint-agent-list-ajax');
        Route::get('/complaint/agent/create/form','ComplaintManagement\ComplaintManagementController@createComplainAgent')->name('complaint-agent-create');
        Route::post('/complaint/agent/store','ComplaintManagement\ComplaintManagementController@storeComplainAgent')->name('complaint-agent-store');
        Route::get('/complaint/agent/edit/{id}','ComplaintManagement\ComplaintManagementController@complaintAgentEdit')->name('complaint-agent-edit');

        //Complaint Approval Authorities
        Route::get('/complaint/approval/authorities','ComplaintManagement\ComplaintManagementController@complaintApprovalAuthorities')->name('complaint-approval-authorities');
        Route::post('/complaint/approval/authorities/ajax','ComplaintManagement\ComplaintManagementController@complaintApprovalAuthoritiesAjax')->name('complaint-approval-authorities-ajax');
        Route::get('/complaints/statistics','ComplaintManagement\ComplaintManagementController@complaintsStatistics')->name('complaints-statistics');
        Route::get('/complaints/searchComplian','ComplaintManagement\ComplaintManagementController@searchComplian')->name('searchComplian');
        Route::get('/complaints/getActionHistory','ComplaintManagement\ComplaintManagementController@getActionHistory')->name('getActionHistory');
        Route::get('/complaints/getCampusName','ComplaintManagement\ComplaintManagementController@getCampusName')->name('getCampusName');
        Route::get('/complaints/getAgents','ComplaintManagement\ComplaintManagementController@getAgents')->name('getAgents');
        Route::post('/complaints/approveRequest','ComplaintManagement\ComplaintManagementController@approveRequest')->name('approveRequest');
        Route::post('/complaints/resolveRequest','ComplaintManagement\ComplaintManagementController@resolveRequest')->name('resolveRequest');
        //Route::get('/complaints/statistics','ComplaintManagement\ComplaintManagementController@complaintsStatistics')->name('complaints-statistics');
            Route::get('/complaint/create','ComplaintManagement\ComplaintManagementController@complaint_create')->name('complaint-type-create');
            Route::get('/complaint/usercomplainhistory/{id}','ComplaintManagement\ComplaintManagementController@userComphistory')->name('user-complain-history');
            Route::get('/complaint/list','ComplaintManagement\ComplaintManagementController@complaint_list')->name('complaint_list');
            Route::post('/complaint/userMesg','ComplaintManagement\ComplaintManagementController@userMesg')->name('userMesg');
        Route::post('/complaint/store','ComplaintManagement\ComplaintManagementController@complaint_create_store')->name('complaint-stores');




    });

    Route::group(['middleware' => ['permission:Dental-list']], function () {
        //Dental
        Route::get('/dental_create_hospital_treatment', 'Dental\DentalHopistalTreatmentController@create')->name('/dental_create_hospital_treatment');
        Route::post('/dental_save_hospital_treatment', 'Dental\DentalHopistalTreatmentController@store')->name('dental_save_hospital_treatment');
        Route::get('/dental_list_hospital_treatment', 'Dental\DentalHopistalTreatmentController@index')->name('/dental_list_hospital_treatment');
        Route::get('/dental_edit_hospital_treatment/{id}', 'Dental\DentalHopistalTreatmentController@edit')->name('/dental_edit_hospital_treatment');
        Route::post('/dental_update_hospital_treatment/{id}', 'Dental\DentalHopistalTreatmentController@update')->name('/dental_update_hospital_treatment');
        Route::get('/dental_hospital_treatment_department', 'Dental\HopistalTreatmentDepartmentController@index')->name('/dental_hospital_treatment_department');
        Route::get('/dental_create_patient_profile', 'Dental\HopistalPatientController@create')->name('/dental_create_patient_profile');
        Route::post('/dental_save_hospital_patient', 'Dental\HopistalPatientController@store')->name('dental_save_hospital_patient');
        Route::get('/dental_today_enrolled_patient', 'Dental\TodayEnrolledPatientController@index')->name('/dental_today_enrolled_patient');
        Route::get('/dental_edit_patient_profile/{id}', 'Dental\HopistalPatientController@edit')->name('/dental_edit_patient_profile');
        Route::post('/dental_update_hospital_patient', 'Dental\HopistalPatientController@update')->name('dental_update_hospital_patient');
        Route::get('/dental_list_patient_profile', 'Dental\HopistalPatientController@index')->name('/dental_list_patient_profile');
        Route::post('/dental_update_patient_profile/{id}', 'Dental\HopistalPatientController@update')->name('/dental_update_patient_profile');
        Route::get('/get_ptient_detail', 'Dental\PatientDashboardController@getPatient')->name('get_ptient_detail');
        Route::get('/get_ptient_detail_view', 'Dental\PatientDashboardController@index')->name('get_ptient_detail_view');
        Route::post('/get_department', 'Dental\HopistalPatientController@getDepartment')->name('get_department');
        Route::get('/collection_report', 'Dental\CollectionReportController@index')->name('collection_report');
        Route::get('/get_date', 'Dental\CollectionReportController@getDate')->name('get_date');
        Route::get('/getDentalReport/{id}', 'Dental\HospitalClosingRecordController@getDentalReport')->name('getDentalReport');
        Route::get('/get_transactions', 'Dental\TransactionController@index')->name('get_transactions');
        Route::get('/get_transaction_detail', 'Dental\TransactionController@getTransaction')->name('get_transaction_detail');
        Route::post('/update_transaction_detail', 'Dental\TransactionController@update')->name('update_transaction_detail');
        Route::get('/delete_transaction_detail', 'Dental\TransactionController@delete')->name('delete_transaction_detail');
        Route::get('/get_transaction_report/{id}', 'Dental\TransactionController@getTransactionReport')->name('get_transaction_report/{id}');
        Route::get('get_assigned_treatment','Dental\HopistalTreatmentDepartmentController@getAssignedTreatment')->name('get_assigned_treatment');
        Route::get('/new_assigned_treatment/{id}/{id2}','Dental\HopistalTreatmentDepartmentController@assignedNewTreatment')->name('new_assigned_treatment/{id}/{id2}');
        Route::get('delete_assigned_treatment/{id}/{id2}','Dental\HopistalTreatmentDepartmentController@deleteAssignedTreatment')->name('delete_assigned_treatment/{id}/{id2}');
        Route::get('create_patient_treatment/{id}', 'Dental\PatientDashboardController@createTreatment')->name('create_patient_treatment/{id}');
        Route::post('/store_patient_treatment', 'Dental\PatientDashboardController@storeTreatment')->name('store_patient_treatment');
        Route::post('/get_treatment_amount', 'Dental\PatientDashboardController@getTreamenttAmount')->name('get_treatment_amount');
        Route::get('create_other_expense', 'Dental\OtherExpenseController@create')->name('create_other_expense');
        Route::get('/partial_treatment_payment/{id}','Dental\PatientDashboardController@PartialTreatment')->name('partial_treatment_payment/{id}');
        Route::get('/edit_treatment/{id}','Dental\PatientDashboardController@edit')->name('edit_treatment/{id}');
        Route::post('/update_cancel_patient_treatment', 'Dental\PatientDashboardController@Cancel')->name('update_cancel_patient_treatment');
        Route::post('/update_patient_treatment', 'Dental\PatientDashboardController@update')->name('update_patient_treatment');
        Route::post('/save_other_expense', 'Dental\OtherExpenseController@store')->name('save_other_expense');
        Route::get('/pay_now/{id}', 'Dental\PatientDashboardController@payNow')->name('pay_now/{id}');
        Route::get('create_closing_record','Dental\HospitalClosingRecordController@create')->name('create_closing_record');
        Route::post('store_closing_record','Dental\HospitalClosingRecordController@store')->name('store_closing_record');
        Route::get('/old/patients/record','Dental\PatientDashboardController@search_old_patient')->name('/old/patients/record');
        Route::post('/old/patients/record/show','Dental\PatientDashboardController@search_old_patient_result')->name('/old/patients/record');




    });
Route::group(['middleware' => ['permission:oric-menu-list']], function () {
    Route::get('/new/submission','Oric\OricdataController@newSubmission')->name('new-submission');
    Route::post('/oric/new/submission/post','Oric\OricdataController@oricNewSubmissionPost')->name('oric-new-submission-post');
    Route::get('/submission/list','Oric\OricdataController@newSubmissionList')->name('submission-details');
    Route::get('/oric/all/submissions/details','Oric\OricdataController@allSubmissionDetails')->name('oric-all-submission-details');

    //SUB COMMITTEE APPROVAL MODAL
    Route::post('/oric/sub/committee/remarks/post','Oric\OricdataController@oricSubCommitteeRemarksPost')->name('oric-sub-committee-remarks-post');
    //MAIN COMMITTEE APPROVAL MODAL
    Route::post('/oric/main/committee/remarks/post','Oric\OricdataController@oricMainCommitteeRemarksPost')->name('oric-main-committee-remarks-post');

    Route::get('/oric/approval','Oric\OricdataController@oricApproval')->name('oric-approval');
    Route::post('/oric/approval/status/update','Oric\OricdataController@oricApprovalStatusUpdate')->name('oric-approval-status-update');

    Route::get('/oric/approval/reporting','Oric\OricdataController@oricReporting')->name('oric-reporting');

    Route::get('/oric/edit/{id}','Oric\OricdataController@oricEditForm')->name('oric-edit-from');
    Route::post('/oric/edit/post','Oric\OricdataController@oricEditFormPost')->name('oric-edit-from-post');


    //ORIC HIERARCHY LIST
    Route::get('/oric/hierarchy/list','Oric\OricHierarchyController@oricHierarchyList')->name('oric-hierarchy-list');
    //ORIC HIERARCHY CREATE FORM
    Route::get('/oric/hierarchy/create','Oric\OricHierarchyController@oricHierarchyCreate')->name('oric-hierarchy-create');
    //ORIC HIERARCHY CREATE FORM POST
    Route::post('/oric/emp/hierarchy/create/post','Oric\OricHierarchyController@oricEmpHierarchyCreatePost')->name('oric-emp-hierarchy-create-post');




        //ORIC CHANGE HIERARCHY LEVEL
    Route::get('/oric/emp/level/form','Oric\OricHierarchyController@oricEmpLevelForm')->name('oric-emp-level-form');

    Route::post('/oric/emp/level/update','Oric\OricHierarchyController@oricEmpLevelUpdate')->name('oric-emp-level-update');


    //AJAX ORIC ROW ADD CREATE
    Route::post('/oric/add/emp/hierarchy/row','Oric\OricHierarchyController@oricHierarchyAddEmpHierarchyRow')->name('oric-add-emp-hierarchy-row');


});



/*academia routes goes here*/
Route::group(['middleware' => ['permission:Academia-list']], function () {

    //ACL campus
    Route::get('/campus/defination/list', [\App\Http\Controllers\Academia\Campuses\CampusDefinationController::class, 'index'])->name('campus.defination-list');
    Route::get('/campus/defination/create', [\App\Http\Controllers\Academia\Campuses\CampusDefinationController::class, 'create'])->name('campus.defination.create');
    Route::post('/campus/defination/store', [\App\Http\Controllers\Academia\Campuses\CampusDefinationController::class, 'store'])->name('campus.defination.store');
    Route::get('/campus/defination/edit/{id}', [\App\Http\Controllers\Academia\Campuses\CampusDefinationController::class, 'edit'])->name('campus.defination.edit');
    Route::match(['put', 'patch'], '/campus/defination/{campus_defination}', 'CampusDefinationController@update')->name('campus.defination.update');

    Route::get('/campus/access_to_users/list', [\App\Http\Controllers\Academia\Campuses\CampusAccessToUsersController::class, 'index'])->name('campus.access_to_users-list');
    Route::get('/campus/access_to_users/create', [\App\Http\Controllers\Academia\Campuses\CampusAccessToUsersController::class, 'create'])->name('campus.access_to_users.create');

    /*ajax*/
    Route::get('/campus/access_to_users/getUserPermissions', [\App\Http\Controllers\Academia\Campuses\CampusAccessToUsersController::class, 'getUserPermissions'])->name('assign.campus.to.user.getUserPermissions');
    Route::post('/campus/access_to_users/assignPermissionsToUser', [\App\Http\Controllers\Academia\Campuses\CampusAccessToUsersController::class, 'assignPermissionsToUser'])->name('assign.campus.to.user.assignPermissionsToUser');
    Route::post('/campus/access_to_users/store', [\App\Http\Controllers\Academia\Campuses\CampusAccessToUsersController::class, 'store'])->name('assign.campus.to.user.store');
    //ACL campus

    //ACL faculities
    Route::get('/faculities/list', [\App\Http\Controllers\Academia\Faculities\FaculitiesController::class, 'index'])->name('faculities-list');
    Route::get('/faculties/create', [\App\Http\Controllers\Academia\Faculities\FaculitiesController::class, 'create'])->name('faculties.create');
    Route::post('/faculties/store', [\App\Http\Controllers\Academia\Faculities\FaculitiesController::class,'store'])->name('faculties.store');
    Route::get('/faculties/edit/{id}', [\App\Http\Controllers\Academia\Faculities\FaculitiesController::class,'edit'])->name('faculties.edit');
    Route::match(['put', 'patch'], '/faculties/{faculties}', [\App\Http\Controllers\Academia\Faculities\FaculitiesController::class,'update'])->name('faculties.update');

    Route::get('/faculities/access_to_users/list', [\App\Http\Controllers\Academia\Faculities\FaculitiesAccessToUsersController::class, 'index'])->name('faculities.access_to_users-list');
    Route::get('/faculities/access_to_users/create', [\App\Http\Controllers\Academia\Faculities\FaculitiesAccessToUsersController::class, 'create'])->name('faculities.access_to_users.create');

    /*ajax*/
    Route::get('/faculities/access_to_users/getUserPermissions', [\App\Http\Controllers\Academia\Faculities\FaculitiesAccessToUsersController::class, 'getUserPermissions'])->name('assign.faculities.to.user.getUserPermissions');
    Route::post('/faculities/access_to_users/assignPermissionsToUser', [\App\Http\Controllers\Academia\Faculities\FaculitiesAccessToUsersController::class, 'assignPermissionsToUser'])->name('assign.faculities.to.user.assignPermissionsToUser');
    Route::post('/faculities/access_to_users/store', [\App\Http\Controllers\Academia\Faculities\FaculitiesAccessToUsersController::class, 'store'])->name('assign.faculities.to.user.store');

    //ACL faculities

    Route::get('/program/access/project', [ProgramAccessToProjectController::class, 'index'])->name('programaccess.index');
    Route::post('/programs/getProgramsByProject', [ProgramAccessToProjectController::class, 'getProgramsByProject'])->name('getProgramsByProject');
    Route::post('/programs/getNotAssignedPrograms', [ProgramAccessToProjectController::class, 'getNotAssignedPrograms'])->name('getNotAssignedPrograms');
    Route::post('/programs/addProgram', [ProgramAccessToProjectController::class, 'addProgram'])->name('add-program');
    Route::post('/programs/deleteAssignedProgram', [ProgramAccessToProjectController::class, 'deleteAssignedProgram'])->name('deleteAssignedProgram');

    Route::get('/program/access/user', [ProgramAccessToUserController::class, 'index'])->name('program-access-user-index');
    Route::post('/programs/getProgramsByUser', [ProgramAccessToUserController::class, 'getProgramsByUser'])->name('getProgramsByUser');
    Route::post('/programs/addProgramToUser', [ProgramAccessToUserController::class, 'addProgramToUser'])->name('add-program-to-user');
    Route::post('/programs/deleteUserAssignedProgram', [ProgramAccessToUserController::class, 'deleteUserAssignedProgram'])->name('deleteUserAssignedProgram');

    Route::get('/student/record', [ProgramAccessToUserController::class, 'studentRecord'])->name('student-record');
    Route::get('/compare/student/record', [ProgramAccessToUserController::class, 'compareStudentRecord'])->name('compare-student-record');

    Route::get('/admission/dashboard', [Dashboard::class, 'index'])->name('admission-dashboard');
    Route::get('/faculty/wise/admissions', [Dashboard::class, 'faculty_wise_admissions'])->name('faculty-wise-admissions');


    // Global function for dropdown
    Route::get('/fetch/assigned/project', [ACLController::class, 'getProjects'])->name('fetch-assigned-project');
    Route::get('/fetch/assigned/faculties', [ACLController::class, 'getFaculties'])->name('fetch-assigned-faculties');
    Route::get('/fetch/assigned/programs', [ACLController::class, 'getPrograms'])->name('fetch-assigned-programs');


    //Acl Check

    Route::get('/Acl/Check', [ACLCheckController::class, 'index'])->name('acl-check');


    //ACL Semester
    Route::get('/semester/list', [SemesterController::class,'index'])->name('semester-list');
    Route::get('/semester/create', [SemesterController::class,'create'])->name('semester-create');
    Route::post('/semester/store', [SemesterController::class,'store'])->name('semester-store');
    Route::get('/semester/edit/{id}', [SemesterController::class,'edit'])->name('semester-edit');
    Route::post('/semester/update/{id}', [SemesterController::class,'update'])->name('semester-update');

    //ACL Programs
    Route::get('/programs/list', [ProgramController::class,'index'])->name('program-list');
    Route::get('/program/create', [ProgramController::class,'create'])->name('program-create');
    Route::post('/program/store', [ProgramController::class,'store'])->name('program-store');
    Route::get('/program/edit/{id}', [ProgramController::class,'edit'])->name('program-edit');
    Route::post('/program/update/{id}', [ProgramController::class,'update'])->name('program-update');

    //ACL Programs Semester
    Route::get('/semester/access/programs', [SemesterController::class,'semesterAccessProgram'])->name('program-access-program');
    Route::post('/semester/access/AssignedAndNotSemester/', [SemesterController::class,'AssignedAndNotSemester'])->name('AssignedAndNotSemester');
    Route::post('/semester/access/assign', [SemesterController::class,'assignProgramSemester'])->name('assignProgramSemester');
    Route::post('/semester/access/delete', [SemesterController::class,'deleteProgramSemester'])->name('deleteProgramSemester');

    //Program Eligiblity Criteria

    Route::get('program/eligibility/criteria', [ProgramEligibilityCriteriaController::class,'ProgramEligibilityCriteria'])->name('program-eligibility-criteria');
//    Route::get('program/eligibility/fetchSubAndQal', [ProgramEligibilityCriteriaController::class,'fetchSubAndQal'])->name('fetchSubAndQal');
    Route::post('get/program/eligibility/criteria', [ProgramEligibilityCriteriaController::class,'getEligibilityCriteria'])->name('getEligibilityCriteria');
    Route::post('delete/program/eligibility/criteria', [ProgramEligibilityCriteriaController::class,'delete'])->name('deleteEligibilityCriteria');
    Route::post('update/program/eligibility/criteria', [ProgramEligibilityCriteriaController::class,'update'])->name('updateEligibilityCriteria');

    //Acl Batch

    // Batches Definition
    Route::get('/batch/definition/list', [BatchDefinitionController::class,'index'])->name('batch-definition-list');
    Route::get('/batch/definition/create', [BatchDefinitionController::class,'create'])->name('batch-definition-create');
    Route::post('/batch/definition/store', [BatchDefinitionController::class,'store'])->name('batch-definition-store');
    Route::get('/batch/definition/edit/{id}', [BatchDefinitionController::class,'edit'])->name('batch-definition-edit');


    Route::post('/get/dept/list', [BatchDefinitionController::class,'getDpt'])->name('getDptList');
    Route::post('/get/program/list', [BatchDefinitionController::class,'getPrgList'])->name('getPrgList');
    Route::post('/get/semester/list', [BatchDefinitionController::class,'getSemList'])->name('getSemList');
    Route::post('/get/classCode/list', [BatchDefinitionController::class,'getClassCode'])->name('getClassCode');

    // Batches Course Plan
    Route::get('/batch/course/plan', [BatchCoursePlanController::class,'index'])->name('batch-course-plan');
    Route::post('/batch/course/plan/store', [BatchCoursePlanController::class,'store'])->name('batch-course-plan-store');
//    Route::get('/get/assign/batch/course/plan', [BatchCoursePlanController::class,'getAssignCoursePlan'])->name('getAssignCoursePlan');

    // Batches Class Codes Grade Criteria

    Route::get('/batch/class/code/grade/criteria', [BatchesClassCodeGradeController::class,'index'])->name('batch-grade-index');
    Route::get('/batch/class/code/grade/criteria/edit/{id}', [BatchesClassCodeGradeController::class,'edit'])->name('batch-grade-edit');
    Route::post('/batch/class/code/grade/criteria/update/{id}', [BatchesClassCodeGradeController::class,'update'])->name('batch-grade-update');

    //Batch Promotions
    Route::get('/batch/promotion', [BatchPromotionsController::class,'index'])->name('batch-promotion');
    Route::post('update/semester/batch/promotion', [BatchPromotionsController::class,'updateSemester'])->name('updateSemester');
    Route::post('update/class/status/batch/promotion', [BatchPromotionsController::class,'updateClassStatus'])->name('updateClassStatus');

    //ACL Departments
    Route::get('/departments/list', [\App\Http\Controllers\Academia\Departments\DepartmentsController::class,'index'])->name('departments-list');
    Route::get('/departments/create', [\App\Http\Controllers\Academia\Departments\DepartmentsController::class, 'create'])->name('departments.create');
    Route::post('/departments/store', [\App\Http\Controllers\Academia\Departments\DepartmentsController::class,'store'])->name('departments.store');
    Route::get('/departments/edit/{id}', [\App\Http\Controllers\Academia\Departments\DepartmentsController::class,'edit'])->name('departments.edit');
    Route::match(['put', 'patch'], '/departments/{departments}', [\App\Http\Controllers\Academia\Departments\DepartmentsController::class,'update'])->name('departments.update');

    Route::get('/departments/access_to_users/list', [\App\Http\Controllers\Academia\Departments\DepartmentsAccessToUsersController::class, 'index'])->name('departments.access_to_users-list');
    Route::get('/departments/access_to_users/create', [\App\Http\Controllers\Academia\Departments\DepartmentsAccessToUsersController::class, 'create'])->name('departments.access_to_users.create');

    /*ajax*/
    Route::post('/acl/faculty/getInstitute', [\App\Http\Controllers\Academia\Faculities\FaculitiesController::class, 'getInstitute'])->name('acl.faculty.getInstitute');


    Route::get('/departments/access_to_users/getUserPermissions', [\App\Http\Controllers\Academia\Departments\DepartmentsAccessToUsersController::class, 'getUserPermissions'])->name('assign.departments.to.user.getUserPermissions');
    Route::post('/departments/access_to_users/assignPermissionsToUser', [\App\Http\Controllers\Academia\Departments\DepartmentsAccessToUsersController::class, 'assignPermissionsToUser'])->name('assign.departments.to.user.assignPermissionsToUser');
    Route::post('/departments/access_to_users/store', [\App\Http\Controllers\Academia\Departments\DepartmentsAccessToUsersController::class, 'store'])->name('assign.departments.to.user.store');

    //ACL Departments

    //ACL faculty Institutes
    Route::get('/institute/list', [\App\Http\Controllers\Academia\Faculities\FacultyInstitutesController::class,'index'])->name('institute-list');
    Route::get('/institute/create', [\App\Http\Controllers\Academia\Faculities\FacultyInstitutesController::class, 'create'])->name('institute.create');
    Route::post('/institute/store', [\App\Http\Controllers\Academia\Faculities\FacultyInstitutesController::class,'store'])->name('institute.store');
    Route::get('/institute/edit/{id}', [\App\Http\Controllers\Academia\Faculities\FacultyInstitutesController::class,'edit'])->name('institute.edit');
    Route::match(['put', 'patch'], '/institute/{institute}', [\App\Http\Controllers\Academia\Faculities\FacultyInstitutesController::class,'update'])->name('institute.update');

    //ACL faculty Institutes
});

Route::group(['middleware' => ['permission:QEC-list']], function () {


    //QEC PROGRESS REVIEW
    Route::get('/list/progress/review','Qec\QecController@listProgressReview')->name('list-progress-review');
    Route::get('/add/review','Qec\QecController@addReview')->name('add-review');
    Route::post('/save/review','Qec\QecController@saveReview')->name('save-review');
    Route::get('/edit/review/{id}','Qec\QecController@editReview')->name('edit-review');
    Route::post('/update/review','Qec\QecController@updateReview')->name('update-review');


    //QEC COURSE EVALUATION PARAMETERS
    Route::get('/course/evaluation/parameters','Qec\QecController@courseEvaluationParameters')->name('course-evaluation-parameters');
    Route::get('/add/course/evaluation/parameters','Qec\QecController@addCourseEvaluationParameters')->name('add-course-evaluation-parameters');
    Route::post('/save/course/evaluation/parameters','Qec\QecController@saveCourseEvaluationParameters')->name('save-course-evaluation-parameters');


    Route::get('/edit/course/evaluation/parameters/{rowid}','Qec\QecController@editCourseEvaluationParameters')->name('edit-course-evaluation-parameters');
    Route::post('/update/course/evaluation/parameters','Qec\QecController@updateCourseEvaluationParameters')->name('update-course-evaluation-parameters');


    Route::get('/teacher/evaluation/parameters','Qec\QecController@teacherEvaluationParameters')->name('teacher-evaluation-parameters');
    Route::get('/edit/teacher/evaluation/parameters/{rowid}','Qec\QecController@editTeacherEvaluationParameters')->name('edit-teacher-evaluation-parameters');
    Route::post('/update/teacher/evaluation/parameters','Qec\QecController@updateTeacherEvaluationParameters')->name('update-teacher-evaluation-parameters');


    Route::get('/add/teacher/evaluation/parameters','Qec\QecController@addTeacherEvaluationParameters')->name('add-teacher-evaluation-parameters');
    Route::post('/save/teacher/evaluation/parameters','Qec\QecController@saveTeacherEvaluationParameters')->name('save-teacher-evaluation-parameters');




    Route::any('/ce/te/report','Qec\QecController@ctTeReport')->name('ce-te-report');
    Route::post('/ce/te/report/post','Qec\QecController@ctTeReportPost')->name('ce-te-report-post');


    // ***Progress Review Report***

    // Project Wise Report
    Route::get('/progress/review/report','Qec\QecController@progress_review_report')->name('progress-review-report');

    // Faculty Wise Report
    Route::get('/progress/review/faculty/report','Qec\QecController@progress_review_faculty_report')->name('progress-review-faculty-report');

});


    Route::group(['middleware' => ['permission:Scheduling-list']], function () {

        Route::get('/credit/hours/limit','Scheduling\ScheduleController@creditHoursLimit')->name('credit-hours-limit');
        Route::post('/save/credit/hours/limit','Scheduling\ScheduleController@saveCreditHoursLimit')->name('save-credit-hours-limit');

        Route::get('/balance/limit','Scheduling\ScheduleController@balanceLimit')->name('balance-limit');
        Route::post('/save/balance/limit','Scheduling\ScheduleController@saveBalanceLimit')->name('save-balance-limit');

        Route::get('/cgpa/limit','Scheduling\ScheduleController@cgpaLimit')->name('cgpa-limit');
        Route::post('/save/cgpa/limit','Scheduling\ScheduleController@saveCgpaLimit')->name('save-cgpa-limit');

        Route::get('/upcoming/courses','Scheduling\ScheduleController@upcomingCourses')->name('upcoming-courses');
        Route::post('/upcoming/courses/program','Scheduling\ScheduleController@upcomingCoursesProgram')->name('upcoming-courses-program');
        Route::post('/save/upcoming/courses/program','Scheduling\ScheduleController@saveUpcomingCoursesProgram')->name('save-upcoming-courses-program');

        Route::get('/offering/courses','Scheduling\ScheduleController@offeringCourses')->name('offering-courses');
        Route::post('/offering/courses/dept','Scheduling\ScheduleController@offeringCoursesDept')->name('offering-courses-dept');
        Route::post('/save/offering/courses','Scheduling\ScheduleController@saveOfferingCourses')->name('save-offering-courses');

        Route::get('/offer/new/program','Scheduling\ScheduleController@offerNewProgram')->name('offer-new-program');
        Route::post('/offer/program','Scheduling\ScheduleController@offerProgram')->name('offer-program');
        Route::post('/save/offer/program','Scheduling\ScheduleController@saveOfferProgram')->name('save-offer-program');

        Route::get('/edit/offer/program/{id}','Scheduling\ScheduleController@editOfferProgram')->name('edit-offer-program');
        Route::post('/update/offer/program','Scheduling\ScheduleController@updateOfferProgram')->name('update-offer-program');

        Route::get('/offered/program/statistics/{offer_id}','Scheduling\ScheduleController@offeredProgramStatistics')->name('offered-program-statistics');
        Route::post('/std/in/courses','Scheduling\ScheduleController@studentInCourses')->name('std-in-courses');
        Route::post('/update/offered/program/statistics','Scheduling\ScheduleController@updateOfferedProgramStatistics')->name('update-offered-program-statistics');

        Route::get('/find/offered/courses','Scheduling\ScheduleController@findOfferedCourses')->name('find-offered-courses');
        Route::post('/search/offered/courses','Scheduling\ScheduleController@searchOfferedCourses')->name('search-offered-courses');

        Route::any('/find/clash/in/offer_no','Scheduling\ScheduleController@findClashInOfferNo')->name('find-clash-in-offer-no');

        Route::any('/schedule/makeup/class','Scheduling\ScheduleController@scheduleMakeupClass')->name('schedule-makeup-class');
        Route::post('/add/makeup/class','Scheduling\ScheduleController@addMakeupClass')->name('add-makeup-class');

        Route::get('/print/monitoring/sheet','Scheduling\ScheduleController@printMonitoringSheet')->name('print-monitoring-sheet');
        Route::post('/show/monitoring/sheet','Scheduling\ScheduleController@showMonitoringSheet')->name('show-monitoring-sheet');

        Route::get('/save/monitoring/sheet','Scheduling\ScheduleController@saveMonitoringSheet')->name('save-monitoring-sheet');
        Route::post('/show/saved/monitoring/sheet','Scheduling\ScheduleController@showSavedMonitoringSheet')->name('show-saved-monitoring-sheet');

        Route::get('/teacher/monitoring/sheet','Scheduling\ScheduleController@teacherMonitoringSheet')->name('teacher-monitoring-sheet');
        Route::post('/show/teacher/monitoring/sheet','Scheduling\ScheduleController@showTeacherMonitoringSheet')->name('show-teacher-monitoring-sheet');

        Route::get('/teacher/monitoring/sheet/std_att/{offer_no}','Scheduling\ScheduleController@teacherMonitoringSheetStdAtt')->name('teacher-monitoring-sheet');

        Route::get('/enter/student/attendance','Scheduling\ScheduleController@enterStudentAttendance')->name('enter-student-attendance');
        Route::post('/show/enter/student/attendance','Scheduling\ScheduleController@showEnterStudentAttendance')->name('show-enter-student-attendance');
        Route::post('/update/enter/student/attendance','Scheduling\ScheduleController@updateEnterStudentAttendance')->name('update-enter-student-attendance');

        Route::get('/teacher/load','Scheduling\ScheduleController@teacherLoad')->name('teacher-load');
        Route::post('/show/teacher/load','Scheduling\ScheduleController@showTeacherLoad')->name('show-teacher-load');

        Route::post('/add/timetable','Scheduling\ScheduleController@addTimeTable')->name('add-timetable');
        Route::post('/save/timetable','Scheduling\ScheduleController@saveTimeTable')->name('save-timetable');







        Route::get('/exam/timetable','Scheduling\ScheduleController@examTimeTable')->name('exam-timetable');
        Route::get('/save/exam/timetable','Scheduling\ScheduleController@saveExamTimeTable')->name('save-exam-timetable');
        Route::get('/lab/attendance','Scheduling\ScheduleController@labAttendance')->name('lab-attendance');
        Route::get('/lab/student/attendance/{id}/{offer_no}/{course_id}','Scheduling\ScheduleController@labStudentAttendance')->name('lab-student-attendance');
        Route::get('/edit/{exam_id}','Scheduling\ScheduleController@editExamTimeTable')->name('edit-exam-time-table');
        Route::post('/update/exam','Scheduling\ScheduleController@updateExamTimeTable')->name('update-exam-time-table');

        Route::get('/edit/specific/exam/{exam_id}','Scheduling\ScheduleController@editSpecificExam')->name('edit-specific-exam');
        Route::get('/view/specific/exam/{row_id}','Scheduling\ScheduleController@viewSpecificExam')->name('view-specific-exam');
        Route::post('/update/specific/exam','Scheduling\ScheduleController@updateSpecificExam')->name('update-specific-exam');

        Route::get('/edit/exam/date/{exam_id}','Scheduling\ScheduleController@examDate')->name('edit-exam-date');

        Route::get('/exam/room/plan/{exam_id}','Scheduling\ScheduleController@roomPlan')->name('exam-room-plan');
        Route::post('/remaining/offer/no','Scheduling\ScheduleController@remainingOfferNo')->name('remaining-offer-no');

        Route::get('/exam/batch/report/{project}/{faculty}/{offer_type}/{exam_id}/{offer_id}','Scheduling\ScheduleController@examBatchReport')->name('exam-batch-report');
        Route::post('/exam/batches','Scheduling\ScheduleController@examBatches')->name('exam-batches-ajax');


        Route::post('/exam/attendance/sheet/with/picture','Scheduling\ScheduleController@examAttendanceSheetWithPicture')->name('exam-attendance-sheet-with-picture');
        Route::post('/exam/attendance/sheet/without/picture','Scheduling\ScheduleController@examAttendanceSheetWithoutPicture')->name('exam-attendance-sheet-without-picture');
        Route::post('/exam/seating/plan/single/page','Scheduling\ScheduleController@examSeatingPlanSinglePage')->name('exam-seating-plan-single-page');
        Route::post('/exam/seating/plan/continue/pages/hcmd','Scheduling\ScheduleController@examSeatingPlanContinuePagesHcmd')->name('exam-seating-plan-continue-pages-hcmd');
        Route::post('/print/exam/timetable/date/wise','Scheduling\ScheduleController@printExamTimetableDateWise')->name('print-exam-timetable-date-wise');
        Route::post('/print/exam/timetable/teacher/wise','Scheduling\ScheduleController@printExamTimetableTeacherWise')->name('print-exam-timetable-teacher-wise');

        //Registration Statistics
        Route::get('/active/students/list','Scheduling\RegistrationStatisticsController@activeStudentList')->name('active-student-list');


        //AUTO PROGRAMS
        Route::get('/first/semester/auto/reg','Scheduling\RegistrationStatisticsController@firstSemAutoReg')->name('first-sem-auto');
        //Registration AJAX
        Route::post('/get/program','Scheduling\RegistrationStatisticsController@getprogram')->name('getprogram');
        Route::post('/get/offer/type','Scheduling\RegistrationStatisticsController@getOfferType')->name('get-offer-type');
        Route::post('/get/offer/type/list/data','Scheduling\RegistrationStatisticsController@getOfferTypePostListData')->name('get-offer-type-list-data');



//        Route::post('/first/semester/auto/reg/post','Scheduling\RegistrationStatisticsController@firstSemAutoRegPost')->name('first-sem-auto-post');
        Route::get('/reg/std/student/list','Scheduling\RegistrationStatisticsController@regStdList')->name('reg-std-list');
        Route::post('/reg/std/list/post','Scheduling\RegistrationStatisticsController@regStdListPost')->name('reg-std-list-post');
        //simple post
        Route::post('/reg/std/list/data/post','Scheduling\RegistrationStatisticsController@regStdListDataPost')->name('reg-std-list-data-post');


        //        ===Registered Students Summary Program Wise=============
        Route::get('/reg/std/summary','Scheduling\RegistrationStatisticsController@regStdSummary')->name('reg-std-summary');
        //AJAX
        Route::post('/reg/std/summary/post','Scheduling\RegistrationStatisticsController@regStdSummaryPost')->name('reg-std-summary-post');

        //Unregistered student list
        Route::get('/unreg/std/list','Scheduling\RegistrationStatisticsController@unRegStd')->name('unreg-std-list');
        //ajax
        Route::post('/unreg/std/list/dept/post','Scheduling\RegistrationStatisticsController@unRegStdListDeptPost')->name('unreg-std-list-dept-post');
        Route::post('/offer/prg/post','Scheduling\RegistrationStatisticsController@offerProgramPost')->name('offer-prg-post');
        Route::post('/unreg/std/list/post','Scheduling\RegistrationStatisticsController@unRegStdPost')->name('unreg-std-post');



    });


//ACL Permission
Route::get('/permissions','PermissionController@index')->name('acl-permissions-list');
Route::get('/permissions/create','PermissionController@create')->name('permission.create');
Route::post('/permissions/store','PermissionController@store')->name('permission.store');
Route::get('/permissions/edit/{id}','PermissionController@edit')->name('permission.edit');
//Route::post('/permissions/update','PermissionController@update')->name('permissions.update');
Route::match(['put', 'patch'],'/permissions/{permission}','PermissionController@update')->name('permissions.update');

// ACL Role
Route::get('/role','RoleController@index')->name('acl-role-list');
Route::get('/role/create','RoleController@create')->name('role.create');
Route::post('/role/store','RoleController@store')->name('role.store');
Route::get('/role/edit/{id}','RoleController@edit')->name('role.edit');
Route::post('/role/update','RoleController@update')->name('role.update');
Route::match(['put', 'patch'],'/role/{role}','RoleController@update')->name('role.update');


//ACL Assign Roles
Route::get('/assign/role','AssignRoleController@index')->name('acl-assign-role-list');
Route::get('/assign/role/create','AssignRoleController@create')->name('assign.role.create');
Route::post('/assign/role/store','AssignRoleController@store')->name('assign.role.store');
Route::get('/assign/role/edit/{id}','AssignRoleController@edit')->name('assign.role.edit');
Route::match(['put', 'patch'],'/assign/role/{role}','AssignRoleController@update')->name('assign.role.update');

Route::get('/acl/assign-rights-to-user','AssignRightsToUsersController@index')->name('assign-rights-to-user');
Route::get('/acl/assign-rights-to-user/create','AssignRightsToUsersController@create')->name('assign.rights.to.user.create');
Route::post('/acl/assign-rights-to-user/store','AssignRightsToUsersController@store')->name('assign.rights.to.user.store');
Route::get('/acl/assign-rights-to-user/getUserPermissions','AssignRightsToUsersController@getUserPermissions')->name('assign.rights.to.user.getUserPermissions');
Route::post('/acl/assign-rights-to-user/getModule','AssignRightsToUsersController@getModule')->name('assign.rights.to.user.getModule');
Route::post('/acl/assign-rights-to-user/getSubModule','AssignRightsToUsersController@getSubModule')->name('assign.rights.to.user.getSubModule');
Route::post('/acl/assign-rights-to-user/assignPermissionsToUser','AssignRightsToUsersController@assignPermissionsToUser')->name('assign.rights.to.user.assignPermissionsToUser');


//ACL Ajax get permissions by Role_Id
Route::post('/assign/role/getRolePermission','AssignRoleController@getRolePermission')->name('assign.role.getRolePermission');
Route::post('/assign/role/getRolePermission','AssignRoleController@getRolePermission')->name('assign.role.getRolePermission');

//Menu Builder
Route::get('/menu/builder','MenuBuilderController@index')->name('menu-builder-list');
Route::get('/menu/builder/create','MenuBuilderController@create')->name('menu.builder.create');
Route::post('/menu/builder/store','MenuBuilderController@store')->name('menu.builder.store');
Route::get('/menu/builder/edit/{id}','MenuBuilderController@edit')->name('menu.builder.edit');
//Route::match(['put', 'patch'],'/menu/builder/{menu}','MenuBuilderController@update')->name('menu.builder.update');
Route::match(['put', 'patch'],'/menu/builder/{menu}','MenuBuilderController@update')->name('menu.builder.update');

});
Route::post('set_page_permission_session', 'MenuBuilderController@set_page_permission_session');
Route::get('get_page_permission_session', 'MenuBuilderController@get_page_permission_session');
Route::post('revole/permission', 'MenuBuilderController@revole_permission');

Route::get('logout', function(){
    session()->flush('userinfo');
    return redirect()->to('/');
});

Route::get('logoutconvocationstudent', function(){
    session()->flush('userinfo');
    return redirect()->to('/convocation');
});
Route::get('logoutdegreestudent', function(){
    session()->flush('userinfo');
    return redirect()->to('/degree/award');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');



// ***Login RESET PASSWORD***
Route::get('/reset/password','UsersController@resetPassword')->name('reset-password');
Route::post('/reset/password/post','UsersController@resetPasswordPost')->name('reset-password-post');
Route::get('/reset/password/verification/code/{id}/{otp}','UsersController@resetPasswordVerificationcode_id')->name('/std/reset/password/verification/code/id');
Route::post('/reset/password/store','UsersController@resetPasswordStore')->name('reset-password-store');
// ***Login RESET PASSWORD END***




//Route::get('/apply/leave/notification',function(){
//return view('pusher.apply_leave_noti');
//
//});


//Route::post('/apply/leave/noti/post',function(){
//
//    $name= request()->name;
//    event(new \App\Events\ApplyLeave($name));
//
//
//});
