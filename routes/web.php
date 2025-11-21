<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BPVController;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\AdvancePayment;
use App\Http\Controllers\Api\ACLController;
use App\Http\Controllers\PettyCashController;
use App\Http\Controllers\AnnualBudgetController;
use App\Http\Controllers\PurchaseQuoteController;
use App\Http\Controllers\StudentRefundController;
use App\Http\Controllers\Vendor\VendorController;
use App\Http\Controllers\EmployeeDetailsController;
use App\Http\Controllers\Qbank\SubSubjectController;
use App\Http\Controllers\Academia\ACLCheckController;
use App\Http\Controllers\Academia\Admissions\Dashboard;
use App\Http\Controllers\Qbank\PaperManagementController;
use App\Http\Controllers\SuperAdmin\superadminController;
//use App\Http\Controllers\Api\ACLController;
use App\Http\Controllers\Qbank\ModuleManagementController;
use App\Http\Controllers\Qbank\ResultManagementController;
use App\Http\Controllers\Accounts\StdTransactionController;
use App\Http\Controllers\Accounts\Utility\UtilityController;
use App\Http\Controllers\Qbank\QuestionManagementController;
use App\Http\Controllers\Academia\Programs\ProgramController;
//use App\Http\Controllers\PurchaseRequest\PurchaseRequestController;
use App\Http\Controllers\EmployeePayrollAttendanceController;
use App\Http\Controllers\Academia\Programs\SemesterController;
use App\Http\Controllers\Qbank\KyobResultManagementController;
use App\Http\Controllers\WebWarehouseAddProductUnitController;
use App\Http\Controllers\Accounts\BankReconciliationController;
use App\Http\Controllers\Accounts\Transport\TransportController;
use App\Http\Controllers\Qbank\QuestionManagementFESTController;
use App\Http\Controllers\StudentCenter\StudentAccountController;
use App\Http\Controllers\StudentCenter\StudentReportsController;
use App\Http\Controllers\WebWarehouseAddProductVendorController;
use App\Http\Controllers\Accounts\FinanceManagement\TaxController;
use App\Http\Controllers\Examination\ExamSchedule\TimeTableController;
use App\Http\Controllers\Academia\Programs\ProgramAccessToUserController;
use App\Http\Controllers\Academia\Programs\ProgramAccessToProjectController;
use App\Http\Controllers\Accounts\FinanceManagement\financialYearController;
use App\Http\Controllers\Accounts\PurchaseRequest\PurchaseRequestController;
use App\Http\Controllers\Academia\Programs\ProgramEligibilityCriteriaController;

use App\Http\Controllers\Academia\Batches\BatchCoursePlan\BatchCoursePlanController;
use App\Http\Controllers\Academia\Batches\BatchDefinition\BatchDefinitionController;
use App\Http\Controllers\Academia\Batches\BatchPromotions\BatchPromotionsController;
use App\Http\Controllers\Academia\Batches\BatchesClassCodeGrade\BatchesClassCodeGradeController;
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



Route::get('/test/run', 'Test\RunController@testRun')->name('test-run');
Route::get('/getIP/run', 'Test\RunController@getIP')->name('getIP');
Route::get('/test/image', 'Test\RunController@test_page')->name('test-page');
Route::post('/test/image/insert', 'Test\RunController@insertFile')->name('test-image');
Route::get('/test/get/file', 'Test\RunController@getFile')->name('test-get');
Route::get('/test/tcpdf', 'Test\RunController@testTcpdf')->name('test-tcpdf');
Route::get('/test/payroll/data---', 'Test\RunController@payrollData')->name('test-payroll');

Route::get('/test/run/check', 'Test\RunController@checkEL')->name('test-run-check');
Route::get('/test/run/problem', 'Test\RunController@elProblem')->name('test-run-problem');
Route::get('/test/report', 'Test\RunController@testReport')->name('test-report');
Route::get('/test/problem', 'Test\RunController@problem')->name('test-problem');

Route::post('/test/upload', 'Test\RunController@store')->name('test-upload');
Route::get('/retrieve/{id}', 'Test\RunController@retrieve')->name('retrieve');


//Use Only
Route::get('/convocation2024', 'EmpDashboardController@convocation2024')->name('convocation2024-guest');

Route::get('/', 'UsersController@login')->name('login');
Route::get('/refresh-captcha', 'UsersController@refreshCaptcha')->name('login.refreshCaptcha');


Route::get('/login', 'UsersController@login')->name('login_u');
Route::post('/attemptLogin', 'UsersController@attemptLogin')->name('attempt_Login');



//Verify
Route::post('/verifyLogin', 'UsersController@verifyLogin')->name('verify_Login');
Route::post('/otp', 'UsersController@otp')->name('otp-code');
Route::get('/att/alert', 'AttAlertController@AttAlert')->name('att-alert');
Route::post('/std_attemptLogin', 'College\ClgStudentLoginController@stdAttemptLogin')->name('std_attemptLogin');
Route::get('/college', 'College\ClgStudentLoginController@stdLogin')->name('college');



//Convocation Student Login
Route::get('/convocation', 'Convocation\ConvocationController@studentLogin')->name('convocation-login');

Route::get('/degree/dashboard', 'DegreeAward\DegreeAwardController@StudentLoginCheck')
    ->name('degree-login-attempt');
Route::get('/degree/award', 'DegreeAward\DegreeAwardController@studentLogin')->name('degree-login');
Route::post('/convocation/login/post', 'Convocation\ConvocationController@StudentLoginCheck')
    ->name('convocation-login-attempt');

Route::get('/convocation/dashboard', 'Convocation\ConvocationController@convocation_dashboard')
    ->name('convocation-dashboard');
Route::get('/convo/req/voucher/{id}/{type}', 'Convocation\ConvocationController@convo_req_vouchers_show')
    ->name('convo-req-voucher');

Route::post('/convocation/save', 'Convocation\ConvocationController@guest_add')
    ->name('convocation-save');

Route::get('/convocation/pdf', 'Convocation\ConvocationController@convocation_card')
    ->name('convocation-pdf');

Route::get('/success/page', 'Convocation\ConvocationController@successPage')->name('success-page');
Route::post('/ums_hamdard/public/ord/transactionMode', 'Convocation\ConvocationController@glcot');
Route::get('/image/f-questions/{questionbyImageId}', [QuestionManagementFESTController::class, 'generateQuestionImagetoPDF'])->name('fest-questions-generate-image-to-pdf');
Route::get('/generate-pdf-imge-card', [QuestionManagementFESTController::class, 'generate_pdf_image_card'])->name('generate-pdf-imge-card');


//Unregistered Student List
Route::get('/unreg/std/list', 'Scheduling\RegistrationStatisticsController@ ')->name('unreg-std-list');



Route::group(['middleware' => ['web', 'employees', \App\Http\Middleware\UmsLogRequest::class]], function () {

    Route::middleware('aclon-middleware')->group(function () {

        Route::get('/uqfg/register', 'EmpDashboardController@uqfg_register')->name('uqfg.get.register');


        Route::post('/uqfg/register', 'EmpDashboardController@uqfg_storeSecret')->name('uqfg.post.register');


        Route::get('/uqfg/verify', 'EmpDashboardController@uqfg_showVerifyForm')->name('uqfg.verify');
        Route::post('/uqfg/verify', 'EmpDashboardController@uqfg_verifyCode')->name('uqfg.post.verify');
    });

    Route::middleware(['aclon-middleware', 'ufq'])->group(function () {


        //SUPER ADMIN START************************
        Route::get('/university/management/dashboard', 'SuperAdmin\superadminController@superAdminDashboard')->name('super-admin-dashboard');


        //ADMISSION
        Route::get('/HU/admission/dashboard', 'SuperAdmin\Admission\AdmissionDashboardController@admissionDashboard')->name('hu-admission-dashboard');
        Route::get('/HU/hr/dashboard', 'SuperAdmin\Hr\HrDashboardController@hrDashboard')->name('hu-hr-dashboard');

        //SUPER ADMIN END**************************


        Route::get('/complaint/create', 'ComplaintManagement\ComplaintManagementController@complaint_create')->name('complaint-create');
        Route::get('/complaint/usercomplainhistory/{id}', 'ComplaintManagement\ComplaintManagementController@userComphistory')->name('user-complain-history');
        Route::get('/complaint/list', 'ComplaintManagement\ComplaintManagementController@complaint_list')->name('complaint_list');
        Route::post('/complaint/userMesg', 'ComplaintManagement\ComplaintManagementController@userMesg')->name('userMesg');
        Route::post('/complaint/store', 'ComplaintManagement\ComplaintManagementController@complaint_create_store')->name('complaint-stores');


        //Examination

        // **Unofficial Transcript**
        Route::get('/examination/studentexam/unofficial-transcript-view', 'Examination\ExaminationController@unofficialTranscriptView')->name('examination-unofficial-transcript-view');
        Route::get('/examination/studentexam/unofficial-transcript/breakup/view', 'Examination\ExaminationController@unofficialTranscriptbreakupView')->name('examination-unofficial-transcript-breakup-view');
        Route::get('/examination/offer/details', 'Examination\ExaminationController@getOfferDetails')->name('examination-offer-details');
        Route::get('/examination/studentexam/unofficial-transcript-list', 'Examination\ExaminationController@unofficialTranscript')->name('examination-unofficial-transcript-list');
        Route::get('/examination/studentexam/unofficial-transcript-report-pdf/{id}', 'Examination\ExaminationController@unofficial_assessment_report_pdf')->name('examination-unofficial-transcript-report-pdf');
        Route::get('/examination/studentexam/exam-assessment-report-pdf/{id}', 'Examination\ExaminationController@exam_assessment_report_pdf')->name('examination-exam-assessment-report-pdf');











        Route::get('/printt/obe/sheet', 'Examination\ExaminationController@printObeSheet')->name('/printt/obe/sheet');
        Route::post('/printt/non/obe/sheet', 'Examination\ExaminationController@printnonObeSheet')->name('print-non-obe');
        Route::get('/exam/result/submission', 'Examination\ExaminationController@index')->name('/exam/result/submission');
        Route::post('/exam/result/submission/show', 'Examination\ExaminationController@getResultSheet')->name('/exam/result/submission/show');
        Route::get('/session/type/list', 'Examination\ExamSessionTypeController@index')->name('session/type/list');
        Route::get('/session/type/create', 'Examination\ExamSessionTypeController@create')->name('session/type/create');
        Route::post('/session/type/store', 'Examination\ExamSessionTypeController@store')->name('session/type/store');
        Route::get('/mutiple/exam/posting', 'Examination\MultipleExamPostingController@index')->name('/mutiple/exam/posting');
        Route::post('/mutiple/exam/posting/show', 'Examination\MultipleExamPostingController@getMulptipleExamPosting')->name('/mutiple/exam/posting/show');
        Route::post('/mutiple/exam/posting/complete', 'Examination\MultipleExamPostingController@multiplePosting')->name('exam-posting-completed');
        Route::get('/single/exam/posting', 'Examination\SingleExamPostingController@index')->name('/single/exam/posting');
        Route::get('/single/exam/posting/show', 'Examination\SingleExamPostingController@exam_posting_result')->name('exam-posting-show');
        Route::post('/single/exam/posting/completed', 'Examination\SingleExamPostingController@singlePosting')->name('single-posting-completed');
        Route::get('/sheet_to/pending/status', 'Examination\CompletedPendingSheetController@index')->name('/sheet_to/pending/status');
        Route::post('/sheet_to/pending/status/result', 'Examination\CompletedPendingSheetController@result')->name('sheet-status-result');

        //Student for Exam Modification
        Route::get('/student/for/exam/modification', 'Examination\ExaminationController@studentForExamModification')->name('student-for-exam-modification');


        //submitted-to-completed
        Route::post('/result/submitted-to-completed/post', 'Examination\CompletedPendingSheetController@submittedToCompletedPost')->name('submitted-to-completed-post');
        Route::post('/sheet_to/pending/status/completed', 'Examination\CompletedPendingSheetController@completedSheet')->name('sheet-complete-result');
        Route::get('/posted_sheet_to/pending/status', 'Examination\PostedPendingSheetController@index')->name('/posted_sheet_to/pending/status');
        Route::post('/posted_sheet_to/pending/status/result', 'Examination\PostedPendingSheetController@result')->name('status-result');
        Route::post('/posted_sheet_to/pending/status/completed', 'Examination\PostedPendingSheetController@postedSheetPending')->name('posted-sheet-result');
        Route::get('/edit/sessional/examsheet', 'Examination\EditSessionalExamSheetController@index')->name('/edit/sessional/examsheet');
        Route::get('/get/sessional/examsheet', 'Examination\EditSessionalExamSheetController@editPostedSessionalExamList')->name('get-sessional-examsheet');
        Route::get('/edit/previous/exam/data', 'Examination\EditSessionalExamSheetController@index')->name('/edit/previous/exam/data');
        Route::get('/edit/egrade/exam/data', 'Examination\EditEGradeExamDataController@index')->name('/edit/egrade/exam/data');
        Route::get('/create/egrade/exam/data', 'Examination\EditEGradeExamDataController@create')->name('/create/egrade/exam/data');
        Route::get('/get/egrade/exam/data', 'Examination\EditEGradeExamDataController@getEgradeExamData')->name('/get/egrade/exam/data');
        Route::get('/get/coursewise/exam/data', 'Examination\EditCourseWiseExamDataController@getCouseWiseExamData')->name('/get/coursewise/exam/data');
        Route::get('/coursewise/exam/data/list', 'Examination\EditCourseWiseExamDataController@index')->name('/coursewise/exam/data/list');
        Route::get('/coursewise/exam/data/create', 'Examination\EditCourseWiseExamDataController@create')->name('/coursewise/exam/data/list');
        Route::get('/add_edit/offer/type', 'Examination\AddEditOfferType@index')->name('/add_edit/offer/type');
        Route::get('/get/offer/type', 'Examination\AddEditOfferType@getOfferExamData')->name('/get/offer/type');
        Route::get('/elective/course/list', 'Examination\ElectiveCoursesController@index')->name('/elective/course/list');
        Route::get('/get/elective/course', 'Examination\ElectiveCoursesController@getElectiveCourseSem')->name('/get/elective/course');
        Route::get('/get/igrade/course', 'Examination\SetIGradeCoursesController@getIgradeExamData')->name('get-igrade-course');
        Route::get('/igrade/course/list', 'Examination\SetIGradeCoursesController@index')->name('igrade-course-list');
        Route::get('/get/multiple/exam', 'Examination\MultipleExamPostingController@getMulptipleExamPosting')->name('/get/multiple/exam');
        Route::get('/add/edit/exam', 'Examination\PostedExamManagement\EditPreviousExamDataController@index')->name('/add/edit/exam');
        Route::get('/get/previous/exam/data', 'Examination\EditPreviousExamDataController@getPreviousExamData')->name('get-previous-exam-data');
        Route::post('/add/edit/result', 'Examination\PostedExamManagement\EditPreviousExamDataController@search_result')->name('previous-result-exam');
        Route::post('/add/previous/exam/data', 'Examination\PostedExamManagement\EditPreviousExamDataController@addPreviousExamData')->name('add-previous-exam-data');
        Route::get('/add/edit/egrade', 'Examination\PostedExamManagement\EgradeExamDataController@create')->name('egrade-exam');
        Route::get('/add/egrade/exam', 'Examination\PostedExamManagement\EgradeExamDataController@new_data')->name('enter-egrade-exam');
        Route::get('/add/edit/egrade/result', 'Examination\PostedExamManagement\EgradeExamDataController@index')->name('egrade-exam-result');
        Route::get('/add/exam/data', 'Examination\PostedExamManagement\EditExamDataController@create')->name('add-exam-data');
        Route::get('/add/exam/data/result', 'Examination\PostedExamManagement\EditExamDataController@result')->name('exam-data-result');
        Route::post('/add/new/exam/data', 'Examination\PostedExamManagement\EditExamDataController@addNewExamData')->name('add-new-exam-data');
        Route::get('/edit/exam/data', 'Examination\PostedExamManagement\EditExamDataController@editExamData')->name('edit-exam-data');
        Route::post('/update/new/exam/data', 'Examination\PostedExamManagement\EditExamDataController@updateExamData')->name('update-new-exam-data');
        Route::get('/add/offer/type', 'Examination\PostedExamManagement\EditOfferTypeController@create')->name('add-offer-data');
        Route::get('/add/offer/type/result', 'Examination\PostedExamManagement\EditOfferTypeController@result')->name('offer-data-result');
        Route::get('/edit/offer/type', 'Examination\PostedExamManagement\EditOfferTypeController@editOfferType')->name('edit-offer-data');
        Route::post('/update/offer/type', 'Examination\PostedExamManagement\EditOfferTypeController@updateOfferType')->name('update-offer-data');
        Route::get('/set/elective/course', 'Examination\PostedExamManagement\ElectiveCorseController@create')->name('add-exam-data-1');
        //    Route::post('/set/elective/course/result','Examination\PostedExamManagement\ElectiveCorseController@result')->name('exam-data-results');
        Route::get('/temp/not/show', 'Examination\PostedExamManagement\TemporaryNotResultController@create')->name('show-temp-data');
        Route::post('/add/temp/not/show', 'Examination\PostedExamManagement\TemporaryNotResultController@addTemporaryShowingResult')->name('add-show-temp-data');
        Route::post('/store/temp/not/show', 'Examination\PostedExamManagement\TemporaryNotResultController@storeTemporaryResult')->name('store-show-temp-data');
        Route::get('/delete/temp/not/show', 'Examination\PostedExamManagement\TemporaryNotResultController@deleteTemporaryResult')->name('delete-show-temp-data');
        Route::post('/update/temp/not/show', 'Examination\PostedExamManagement\TemporaryNotResultController@updateTemporaryResult')->name('update-show-temp-data');
        Route::get('/set/elective/course/result', 'Examination\PostedExamManagement\ElectiveCorseController@result')->name('elective-exam-data-results');
        Route::get('/edit/elective/course/result', 'Examination\PostedExamManagement\ElectiveCorseController@editElectiveCourse')->name('edit-elective-exam-data-results');
        Route::post('/update/elective/course/result', 'Examination\PostedExamManagement\ElectiveCorseController@updateElectiveSemester')->name('update-elective-exam-data-results');
        Route::get('/withheld/students', 'Examination\PostedExamManagement\WithHeldStudentController@create')->name('withheld-studnets');
        Route::get('/add/withheld/students', 'Examination\PostedExamManagement\WithHeldStudentController@addWitheheldResult')->name('add-withheld-studnets');
        Route::post('/store/withheld/students', 'Examination\PostedExamManagement\WithHeldStudentController@storeWithheldstudent')->name('store-withheld-studnets');
        Route::get('/delete/withheld/students', 'Examination\PostedExamManagement\WithHeldStudentController@deleteWithHeld')->name('delete-withheld-students');
        Route::post('/update/withheld/students', 'Examination\PostedExamManagement\WithHeldStudentController@updateWithheld')->name('update-withheld-students');
        Route::get('/papercoe/status', 'Examination\ExamSchedule\ExamDownloadController@create')->name('paper-coe-status');
        Route::get('/papercoe/result', 'Examination\ExamSchedule\ExamDownloadController@result')->name('paper-coe-result');

        Route::get('/passout/list', 'Examination\PostedExamManagement\StudentPassOutController@index')->name('passout-list');

        //PAPER DOWNLOAD OTP
        Route::post('/paper/download/otp/modal', 'Examination\ExamSchedule\ExamDownloadController@paperDownLoadOTPModal')->name('paper-download-otp');
        Route::post('/paper/download/otp/generate', 'Examination\ExamSchedule\ExamDownloadController@paperDownLoadOTPgenerate')->name('paper-download-otp-generate');
        // Route::get('/papersubmit/record', 'Examination\ExamSchedule\PaperSubmissionController@create')->name('paper-record-status');
        // Route::get('/papersubmit/result', 'Examination\ExamSchedule\PaperSubmissionController@result')->name('paper-record-result');
        Route::get('/timetable/generate', 'Examination\ExamSchedule\TimeTableController@create')->name('time-table-generate');
        Route::get('/timetable/result', 'Examination\ExamSchedule\TimeTableController@result')->name('time-table-result');
        Route::get('/timetable/exam/lab/report/{emp_id}/{course_id}/{offer_no}', [TimeTableController::class, 'examTimetTableLabReport'])->name('exam-time-table-lab-report');
        Route::get('/timetable/exam/theory/report/{emp_id}/{course_id}/{offer_no}', [TimeTableController::class, 'examTimetTableTheoryReport'])->name('exam-time-table-theory-report');
        Route::get('/timetable/exam-date/{exam_id}', [TimeTableController::class, 'examDateReport'])->name('time-table-exam-date-report');
        Route::get('/timetable/exam-student-clash/{exam_id}/{exam_date}', [TimeTableController::class, 'examStudentClash'])->name('clash');
        Route::get('/timetable/inner/{exam_id}', [TimeTableController::class, 'examTimeTableInner'])->name('time-table-inner');
        Route::get('/timetable/inner/create/{exam_id}', [TimeTableController::class, 'examTimeTableInnerCreate'])->name('time-table-inner-create');
        Route::post('/timetable/inner/submit', [TimeTableController::class, 'examTimeTableInnerCreateSubmit'])->name('time-table-inner-create-submit');
        Route::get('/timetable/inner/edit/{exam_id}/{session_no}/{offer_no}', [TimeTableController::class, 'examTimeTableInnerEdit'])->name('time-table-inner-edit');
        Route::post('/timetable/inner/edit/save', [TimeTableController::class, 'examTimeTableInnerEditSave'])->name('time-table-inner-edit-save');
        Route::get('/find-exam-sessions', [TimeTableController::class, 'examFindSessions'])->name('examFindSessions');
        Route::post('/transfer-offer', [TimeTableController::class, 'transferOffer'])->name('transfer.offer');

        Route::get('/timetable/exam-adjust/{exam_id}', [TimeTableController::class, 'examAdjustReport'])->name('time-table-exam-adjust-report');
        Route::get('/timetable/exam-room-plan/{exam_id}', [TimeTableController::class, 'examRoomPlanReport'])->name('time-table-exam-room-plan-report');
        Route::get('/timetable/fetch', [TimeTableController::class, 'FetchexamRoomPlanReport'])->name('time-table-fetch-exam-room-plan-report');
        Route::post('/timetable/exam-room-plan/reset/{offer_id}', [TimeTableController::class, 'examRoomPlanReset'])->name('time-table-exam-room-plan-reset');
        Route::post('/timetable/exam-room-plan/reset-selected', [TimeTableController::class, 'examRoomPlanResetSelected'])->name('time-table-exam-room-plan-reset-selected');
        Route::post('/timetable/assign-student-exam-room', [TimeTableController::class, 'examAssignStudentRoom'])->name('time-table-exam-assign-student-room');
        Route::get('/timetable/exam-report/{exam_id}', [TimeTableController::class, 'examReport'])->name('time-table-exam-report');
        Route::get('/timetable/exam-report/teacher-wsie/{exam_id}', [TimeTableController::class, 'examReportTeacherWise'])->name('time-table-exam-report-teacher-wise');
        Route::get('/timetable/exam-report/date-wsie/{exam_id}', [TimeTableController::class, 'examReportdateWise'])->name('time-table-exam-report-date-wise');
        Route::post('/timetable/exam-date/update', [TimeTableController::class, 'examDateUpdate'])->name('time-table-exam-date-update');
        Route::get('/timetable/print/student/attendance', [TimeTableController::class, 'examPrintStudentAttendance'])->name('exam-print-student-attendance');

        Route::get('/new/timetable/generate', 'Examination\ExamSchedule\TimeTableController@addNewTiemTable')->name('new-time-table-generate');
        Route::post('/add/timetable/header', 'Examination\ExamSchedule\TimeTableController@storeNewExamHeader')->name('add-time-table-header');
        Route::get('/edit/timetable/header', 'Examination\ExamSchedule\TimeTableController@editExamHeader')->name('edit-time-table-header');
        Route::post('/delete/timetable/header', 'Examination\ExamSchedule\TimeTableController@deleteExamHeader')->name('delete-time-table-header');
        Route::post('/delete/timetable/header/child', 'Examination\ExamSchedule\TimeTableController@deleteExamHeaderChild')->name('delete-time-table-header-child');
        Route::post('/update/timetable/header', 'Examination\ExamSchedule\TimeTableController@updateExamHeader')->name('update-time-table-header');
        Route::get('/onlinepaper/generate', 'Examination\ExamSchedule\OnlinePaperController@create')->name('time-table-generate-1');
        Route::get('/add/new/schedule', 'Examination\ExamSchedule\OnlinePaperController@addNewSchedule')->name('add-new-schedule');
        Route::post('/store/new/schedule', 'Examination\ExamSchedule\OnlinePaperController@storeNewSchedule')->name('store-new-schedule');
        Route::post('/update/new/schedule/', 'Examination\ExamSchedule\OnlinePaperController@updateSchedule')->name('update-new-schedule');
        Route::get('/paperprint/generate', 'Examination\ExamSchedule\OnlineScheduleController@create')->name('paper-print-generate');

        Route::post('/paperprint/generatess', 'Examination\ExamSchedule\OnlineScheduleController@result')->name('paper-print-result');
        Route::get('/paperprint/generatess/getSessionData', 'Examination\ExamSchedule\OnlineScheduleController@getSessionData')->name('paper-print-get-session-data');
        Route::get('/examattendancesheet/pdf/{exam_id}/{session_no}', 'Examination\ExamSchedule\OnlineScheduleController@examAttendanceReport')->name('pdf-examattendancesheet');

        Route::get('/offered/courses/report', 'Examination\PostedExamManagement\EditPreviousExamDataController@offered_courses')->name('offered-courses');
        Route::post('/get/courses/department', 'Examination\PostedExamManagement\EditPreviousExamDataController@getCourseDepartment')->name('get-courses-department');
        Route::post('/get/courses/program', 'Examination\PostedExamManagement\EditPreviousExamDataController@getCourseProgram')->name('get-courses-program');
        Route::post('/offered/courses/result', 'Examination\PostedExamManagement\EditPreviousExamDataController@offered_result')->name('offered-courses-result');
        Route::get('/offered/courses/pdf', 'Examination\PostedExamManagement\EditPreviousExamDataController@offered_course_result')->name('offered-courses-pdf');
        Route::get('/passout/students', 'Examination\PassoutListController@index')->name('passout-students');
        Route::get('/e-grade-exam-entry-view', 'StudentCenter\StudentExamController@egradeExamEntry')->name('e-grade-exam-entry-view');


        //Examination department alumni data verification
        Route::get('/alumni/data/verification/list', 'Examination\ExaminationController@alumniDataVerificationList')->name('alumni-data-verification-list');
        Route::get('/std/degree/back-side/{id}', 'Examination\ExaminationController@stdDegreeBackSide')->name('std-degree-backside');
        //Route::get('/std/degree/front-side/print/{enrollment_no}', 'Examination\ExaminationController@stdDegreeFrontSidePDF')->name('std-degree-frontside-PDF');
        Route::post('/std/degree/front-side/print', 'Examination\ExaminationController@stdDegreeFrontSidePDF')->name('std-degree-frontside-PDF');
        Route::get('/std/degree/back-side/print/{enrollment_no}', 'Examination\ExaminationController@stdDegreeBackSidePDF')->name('std-degree-backside-PDF');

        //OLD CMS 550 MACHINE
        Route::get('/student/convocation', 'Examination\ExaminationController@studentConvocation')->name('student-convocation');
        Route::post('/student/convocation/batch', 'Examination\ExaminationController@studentConvocationBatch')->name('student-convocation-batch');
        Route::post('/student/convocation/search', 'Examination\ExaminationController@studentConvocationSearch')->name('student-convocation-search');
        Route::post('/student/convocation/data/update', 'Examination\ExaminationController@studentConvocationDataUpdate')->name('student-convocation-data-update');

        //OLD CMS GUEST LIST
        Route::get('/student/guest/list', 'Examination\ExaminationController@studentGuestList')->name('student-guest-list');

        //Old Student DMC
        Route::get('/student/DMC', 'Examination\ExaminationController@oldStudentDMC')->name('student-dmc');
        Route::post('/student/DMC/ajax/data', 'Examination\ExaminationController@oldStudentDMCAjax')->name('student-dmc-ajax');
        Route::get('/student/DMC/Unofficial/Combine/Sample2/{student_id}', 'Examination\ExaminationController@oldReportSample2')->name('old-report-sample2');
        Route::get('/student/academic/history-as-per/curriculum/{student_id}', 'Examination\ExaminationController@studentAcademicHistoryAsPerCurriculum')->name('student-academic-history-as-per-curriculum');


        //Tabulation
        Route::post('/tabulation/report/approved', 'Examination\ExaminationController@approvedTabulationReportPDF')->name('approved-tabulation-report');
        Route::post('/tabulation/report/pending', 'Examination\ExaminationController@pendingTabulationReportPDF')->name('pending-tabulation-report');

        //STUDENT CARD VEFIFICATION LINK
        Route::get('/card/verification/data/{enrollment_no}', 'StudentCenter\StudentProfileController@stdCardVerificationDataUrl')->name('std-card-verification-data-url');


        //Tabulation Approval
        Route::get('/student/convocation/approval', 'Examination\ExaminationController@studentConvocationApproval')->name('student-convocation-approval');
        Route::get('/student/convocation/approved', 'Examination\ExaminationController@studentConvocationApproved')->name('student-convocation-approved');
        Route::post('/tabulation/sheet/approval/single/student', 'Examination\ExaminationController@tabulationSheetApprovalSingleStudent')->name('tabulation-sheet-approval-single-student');


        //Examination Admit card restrication
        Route::get('/att/restriction/admit-card', 'Examination\ExaminationController@attRestricationAdmitCard')->name('att-restriction-admit-card');


        //AJAX
        Route::post('/att/restriction/admit-card/post', 'Examination\ExaminationController@attRestricationAdmitCardPost')->name('att-restriction-admit-card-post');
        Route::post('/att/restriction/admit-card/data/post', 'Examination\ExaminationController@attRestricationAdmitCardDataPost')->name('att-restriction-admit-card-data-post');

        Route::post('/student/convocation/approval/search', 'Examination\ExaminationController@studentConvocationApprovalSearch')->name('student-convocation-approval-search');
        Route::post('/student/convocation/approval/post/dean', 'Examination\ExaminationController@studentConvocationApprovalPostDean')->name('student-convocation-approval-post-dean');
        Route::post('/student/convocation/reject/post/dean', 'Examination\ExaminationController@studentConvocationRejectPostDean')->name('student-convocation-reject-post-dean');
        Route::post('/student/convocation/approval/post/controller', 'Examination\ExaminationController@studentConvocationApprovalPostController')->name('student-convocation-approval-post-controller');
        Route::post('/student/convocation/reject/post/controller', 'Examination\ExaminationController@studentConvocationRejectPostController')->name('student-convocation-reject-post-controller');
        Route::post('/student/convocation/approval/post/vc', 'Examination\ExaminationController@studentConvocationApprovalPostVc')->name('student-convocation-approval-post-vc');
        Route::post('/student/convocation/reject/post/vc', 'Examination\ExaminationController@studentConvocationRejectPostVc')->name('student-convocation-reject-post-vc');

        //Attainment
        //Required Attainment Per
        Route::get('/req/attainment/per', 'Examination\ExaminationController@reqAttainmentPer')->name('req-attainment-per');
        Route::post('/req/attainment/per/post', 'Examination\ExaminationController@reqAttainmentPerPost')->name('req-attainment-per-post');


        //Offered Courses Attainment Sheets
        Route::get('/offered/courses/attainment/sheets', 'Examination\ExaminationController@offered_courses_attainment_sheets')->name('offered-courses-attainment-sheets');
        Route::post('/offered/courses/program', 'Examination\ExaminationController@offered_courses_program')->name('offered-courses-program');
        Route::post('/offered/courses/attainment/sheet/data', 'Examination\ExaminationController@offered_courses_attainment_sheet_data')->name('offered-courses-attainment-sheet-data');


        // PLO Attainment Reports
        Route::get('/plo/attainment/reports', 'Examination\ExaminationController@ploAttainmentReports')->name('plo-attainment-reports');
        Route::get('/course/plo/attainment/reports/{offer_type}/{project}/{faculty}/{dept}/{prog}', 'Examination\ExaminationController@courseWisePLOAttainmentReports')->name('course-wise-plo-attainment-reports');
        Route::get('/student/plo/attainment/reports/{offer_type}/{project}/{faculty}/{dept}/{prog}', 'Examination\ExaminationController@studentPLOAttainmentReports')->name('student-wise-plo-attainment-reports');
        Route::get('/student/course/eva/statistic/report/{offer_type}/{project}/{faculty}/{prog}', 'Examination\ExaminationController@studentCourseEvaStatisticReport')->name('student-course-eva-statistic-report');

        Route::get('get-program-data', 'Examination\ExaminationController@getprogramData')->name('get-program-data');

        Route::get('/get-batches-by-program', 'Examination\ExaminationController@get_batches_by_program')->name('get.batches.by.program');

        // Route::get('/dynamic-report', [ExaminationController::class, 'generateReport']);
        Route::get('/report-viewer', 'Examination\ExaminationController@reportViewer')->name('student-course-eva-statistic-report-reportViewer');

        //Examination Scroll
        Route::get('/examination/scroll', 'Examination\ExaminationController@examinationScroll')->name('examination-scroll');
        Route::post('/examination/degree/scroll', 'Examination\ExaminationController@examinationDegreeScroll')->name('degree-scroll-report');




        //Individual Student Convocation
        Route::get('/individual/student/convocation/', 'Examination\ExaminationController@individualStudentConvocation')->name('individual-student-convocation');
        Route::post('/individual/student/convocation/search', 'Examination\ExaminationController@individualStudentConvocationSearch')->name('individual-student-convocation-search');


        Route::get('/posted/sessional/exam/sheet', 'Examination\ExaminationController@postedSessionalExamSheet')->name('posted-sessional-exam-sheet');
        Route::post('/posted/sessional/exam/sheet/search', 'Examination\ExaminationController@postedSessionalExamSheetSearch')->name('posted-sessional-exam-sheet-search');
        Route::post('/posted/sessional/exam/sheet/update', 'Examination\ExaminationController@postedSessionalExamSheetUpdate')->name('posted-sessional-exam-sheet-update');
        Route::get('/posted/sessional/exam/sheet/approval', 'Examination\ExaminationController@postedSessionalExamSheetApproval')->name('posted-sessional-exam-sheet-approval');
        Route::post('/posted/sessional/exam/sheet/approval/single/student', 'Examination\ExaminationController@postedSessionalExamSheetApprovalSingleStudent')->name('posted-sessional-exam-sheet-approval-single-student');
        Route::post('/posted/sessional/exam/sheet/approval/dean', 'Examination\ExaminationController@postedSessionalExamSheetApprovalDean')->name('posted-sessional-exam-sheet-approval-dean');
        Route::post('/posted/sessional/exam/sheet/reject/dean', 'Examination\ExaminationController@postedSessionalExamSheetRejectDean')->name('posted-sessional-exam-sheet-reject-dean');
        Route::post('/posted/sessional/exam/sheet/approval/registrar', 'Examination\ExaminationController@postedSessionalExamSheetApprovalRegistrar')->name('posted-sessional-exam-sheet-approval-registrar');
        Route::post('/posted/sessional/exam/sheet/reject/registrar', 'Examination\ExaminationController@postedSessionalExamSheetRejectRegistrar')->name('posted-sessional-exam-sheet-reject-registrar');





        //DEAN MARKS ENTRY FORM
        Route::get('/add/sessional/exam/dean', 'Examination\ExaminationController@addSessionalExamDean')->name('add-sessional-exam-dean');
        Route::post('/add/sessional/exam/sheet/search', 'Examination\ExaminationController@addSessionalExamSheetSearch')->name('add-sessional-exam-sheet-search');
        Route::post('/add/sessional/exam/sheet/update', 'Examination\ExaminationController@addSessionalExamSheetUpdate')->name('add-sessional-exam-sheet-update');
        Route::get('/add/sessional/exam/sheet/approval', 'Examination\ExaminationController@addSessionalExamSheetApproval')->name('add-sessional-exam-sheet-approval');
        Route::post('/add/sessional/exam/sheet/approval/single/student', 'Examination\ExaminationController@addSessionalExamSheetApprovalSingleStudent')->name('add-sessional-exam-sheet-approval-single-student');

        Route::post('/posted/sessional/exam/sheet/approval/controller', 'Examination\ExaminationController@postedSessionalExamSheetApprovalController')->name('posted-sessional-exam-sheet-approval-controller');
        Route::post('/posted/sessional/exam/sheet/reject/controller', 'Examination\ExaminationController@postedSessionalExamSheetRejectController')->name('posted-sessional-exam-sheet-reject-controller');
        //DEAN MARKS ENTRY FORM


        Route::get('/student/transactions/update-insert', 'Accounts\OldAccountsController@studentTranUpdateInsert')->name('std-tran-update-insert');
        Route::get('/student/transactions/voucher-details', 'Accounts\OldAccountsController@studentTranVoucherDetails')->name('std-tran-voucher-details');


        Route::get('/emp/rights/approval', 'generalReportController@empRightsApproval')->name('emp-rights-approval');
        Route::post('/emp/rights/approval/registrar', 'generalReportController@empRightsApprovalRegistrar')->name('emp-rights-approval-registrar');


        Route::get('/posted/sessional/exam/sheet/view', 'Examination\ExaminationController@postedSessionalExamSheetView')->name('posted-sessional-exam-sheet-view');
        Route::get('/tabulation/sheet/view', 'Examination\ExaminationController@tabulationSheetView')->name('tabulation-sheet-view');
        Route::get('/tabulation/sheet/approved/view', 'Examination\ExaminationController@tabulationSheetApprovedView')->name('tabulation-sheet-approved-view');

        //OLD CMS 500 MACHINE


        //TEACHER PORTAL TAB ONLY SHOW ON TEACHER ID
        //************Online Paper Submission Question*************************
        Route::get('/onlinepaper/submission', 'Examination\OnlinePaper\OnlinePaperController@index')->name('online-paper');
        Route::post('/onlinepaper/submission/result', 'Examination\OnlinePaper\OnlinePaperController@onlinePaperSubmission')->name('online-paper-submission');
        Route::post('/onlinepaper/delete', 'Examination\OnlinePaper\OnlinePaperController@deletePaper')->name('online-paper-delete');
        Route::post('/onlinepaper/download', 'Examination\OnlinePaper\OnlinePaperController@downloadPaper')->name('online-paper-download');


        //*************Enter Student Attendaance********************************
        Route::get('/enter/student/attendances', 'Examination\OnlinePaper\StudentAttendanceController@index')->name('online-attendances');
        Route::get('/view/attendance', 'Examination\OnlinePaper\StudentAttendanceController@newAttendance')->name('enter_attendace');
        Route::post('/record/attendance', 'Examination\OnlinePaper\StudentAttendanceController@recordAttendance')->name('record_attendace');
        Route::get('/get/reg/std/in/course', 'Examination\OnlinePaper\StudentAttendanceController@getRegStdInCourse')->name('get-reg-std-in-course');
        Route::post('/record/attendance/barcode', 'Examination\OnlinePaper\StudentAttendanceController@recordAttendanceBarcode')->name('record_attendace_barcode');

        Route::post('/std/att/absent/present', 'Examination\OnlinePaper\StudentAttendanceController@stdAttAbsentPresent')->name('std-att-absent-present');
        Route::post('/student/attendance/report/details', 'Examination\OnlinePaper\StudentAttendanceController@studentAttendanceDetailReport')->name('show-attendance-student');
        Route::post('/student/attendance/report/details/weekly', 'Examination\OnlinePaper\StudentAttendanceController@studentAttendanceDetailReportWeekly')->name('show-attendance-student-weekly');
        //Route::post('/edit/record/attendance','Examination\OnlinePaper\StudentAttendanceController@editRecordAttendance')->name('edit_record_attendace');
        Route::get('/edit/record/attendance/{offer_no}/{atten_date}/{occurance}', 'Examination\OnlinePaper\StudentAttendanceController@editRecordAttendance')->name('edit_record_attendace');
        Route::post('/mark/absent', 'Examination\OnlinePaper\StudentAttendanceController@absentAllStudent')->name('mark_absent');
        Route::post('/mark/present', 'Examination\OnlinePaper\StudentAttendanceController@presentAllStudent')->name('mark_present');
        Route::post('/mark/attendance', 'Examination\OnlinePaper\StudentAttendanceController@mark_student_attendance')->name('mark-students-attendance');


        //Test Attendance Report
        Route::get('/std/att/test', 'Examination\OnlinePaper\StudentAttendanceController@testAttendanceReport')->name('std-att-test');


        //OPEN ATTENDANCE
        Route::get('/attendance/open', 'Examination\OnlinePaper\StudentAttendanceController@attendanceOpen')->name('attendance-open');
        Route::get('/attendance/open/project', 'Examination\OnlinePaper\StudentAttendanceController@attendanceOpenProject')->name('attendance-open-project');
        Route::post('/attendance/open/project/save', 'Examination\OnlinePaper\StudentAttendanceController@attendanceOpenProjectSave')->name('attendance-open-project-save');
        Route::get('/attendance/open/faculty', 'Examination\OnlinePaper\StudentAttendanceController@attendanceOpenFaculty')->name('attendance-open-faculty');
        Route::post('/attendance/open/faculty/save', 'Examination\OnlinePaper\StudentAttendanceController@attendanceOpenFacultySave')->name('attendance-open-faculty-save');
        Route::get('/attendance/open/offer_type', 'Examination\OnlinePaper\StudentAttendanceController@attendanceOpenOfferType')->name('attendance-open-offer-type');
        Route::post('/attendance/open/offer_type/save', 'Examination\OnlinePaper\StudentAttendanceController@attendanceOpenOfferTypeSave')->name('attendance-open-offer-type-save');
        Route::get('/attendance/open/individual', 'Examination\OnlinePaper\StudentAttendanceController@attendanceOpenIndividual')->name('attendance-open-individual');
        Route::post('/attendance/open/individual/save', 'Examination\OnlinePaper\StudentAttendanceController@attendanceOpenIndividualSave')->name('attendance-open-individual-save');


        //OPEN ATTENDANCE
        //****************Enter Students Exam************************************
        Route::get('/enter/student/exam', 'Examination\OnlinePaper\StudentExamController@index')->name('online-exams');
        Route::post('/enter/student/exam/copy/exam/set', 'Examination\OnlinePaper\StudentExamController@copy_exam_set')->name('copy-exam-set');
        Route::post('/enter/student/exam/result', 'Examination\OnlinePaper\StudentExamController@result')->name('online-exam-result');
        Route::post('/enter/student/assesment/type', 'Examination\OnlinePaper\StudentExamController@assesment_type')->name('assesment_types');
        Route::post('/enter/student/assesment/type/post', 'Examination\OnlinePaper\StudentExamController@assesment_typePost')->name('assesment_types-post');
        Route::get('/enter/student/exam/assessment-type-row-get', 'Examination\OnlinePaper\StudentExamController@assessment_type_row_get')->name('assessment-type-row-get');
        Route::get('/change/teacher/offer', 'Examination\OnlinePaper\StudentExamController@teacherOfferApplied')->name('applied-teacher-offer');
        Route::post('/change/teacher/result', 'Examination\OnlinePaper\StudentExamController@teacherOfferAppliedUpdate')->name('change-teacher-offer');
        Route::get('/cqi/form/{course_id}/{offer_no}', 'Examination\OnlinePaper\StudentExamController@cqiForm')->name('cqi-form');
        Route::post('/cqi/form/post', 'Examination\OnlinePaper\StudentExamController@cqiFormPost')->name('cqi-form-post');
        Route::post('/clo/plo/submit', 'Examination\OnlinePaper\StudentExamController@cloPloPost')->name('clo-plo-post');
        Route::post('/enter/student/assessment/type/row/delete', 'Examination\OnlinePaper\StudentExamController@assessment_type_row_delete')->name('assessment-type-row-delete');
        Route::get('/enter/student/exam/assessment-type/delete', 'Examination\OnlinePaper\StudentExamController@assessment_type_delete')->name('assessment-type-delete');
        Route::post('/enter/student/current/exam/result', 'Examination\OnlinePaper\StudentExamController@currentResult')->name('online-current-exam-result');
        Route::post('/get/course/faculty/', 'Examination\OnlinePaper\StudentExamController@getCourseFaculty')->name('get-course-faculty');

        //*************Print Start****************************************************
        Route::get('/print/non/obe/sheet/{offer_no}/{course_id}/{offer_type}', 'Examination\OnlinePaper\StudentExamController@printNonObeSheet')->name('print-non-obe-sheet');
        Route::get('/print/non/obe/sheet/summary/{offer_no}/{course_id}/{offer_type}', 'Examination\OnlinePaper\StudentExamController@printNonObeSheetSummary')->name('print-non-obe-sheet-summary');
        Route::get('/print/obe/sheet/A4size/{offer_no}/{course_id}/{offer_type}', 'Examination\OnlinePaper\StudentExamController@printObeSheetA4size1')->name('print-obe-sheet-a4size');
        Route::get('/print/obe/sheet/legal/size/{offer_no}/{course_id}/{offer_type}', 'Examination\OnlinePaper\StudentExamController@printObeSheetLegalSize')->name('print-obe-sheet-legal-size');
        Route::get('/print/CQI/form/{offer_no}/{course_id}/{offer_type}', 'Examination\OnlinePaper\StudentExamController@printCQIForm')->name('print-cqi-form');
        Route::get('/print/course/profile/{offer_no}/{course_id}/{offer_type}', 'Examination\OnlinePaper\StudentExamController@printCourseProfile')->name('print-course-profile');
        Route::get('/printPrevious/non/obe/sheet/{offer_no}/{course_id}/{offer_type}', 'Examination\OnlinePaper\StudentExamController@printPreviousNonObeSheet')->name('printPrevious-non-obe-sheet');
        Route::get('/printPrevious/obe/sheet/A4size/{offer_no}/{course_id}/{offer_type}', 'Examination\OnlinePaper\StudentExamController@printPreviousObeSheetA4size')->name('printPrevious-obe-sheet-a4size');
        Route::get('/printPrevious/CQI/form/{offer_no}/{course_id}/{offer_type}', 'Examination\OnlinePaper\StudentExamController@printPreviousCQIForm')->name('printPrevious-cqi-form');
        Route::get('/printPrevious/course/profile/{offer_no}/{course_id}/{offer_type}', 'Examination\OnlinePaper\StudentExamController@printPreviousCourseProfile')->name('printPrevious-course-profile');

        //**************Print End*****************************************************


        //****************Teacher Classes Sessions********************************
        Route::get('/classes/teacher/taught', 'Examination\OnlinePaper\ClassesTaughtController@index')->name('teacher-classes-taught');
        Route::get('/classes/teacher/schedule', 'Examination\OnlinePaper\ClassesScheduleController@index')->name('teacher-classes-schedule');
        Route::get('/teacher/exam/schedule', 'Examination\OnlinePaper\ExamScheduleController@index')->name('teacher-exam-schedule');
        Route::get('/managing/course/content', 'Examination\OnlinePaper\ManagingCourseController@index')->name('manage-course-content');
        Route::post('/managing/course/content/post', 'Examination\OnlinePaper\ManagingCourseController@courseContentPost')->name('manage-course-content-post');
        Route::any('/course/outline/post', 'Examination\OnlinePaper\ManagingCourseController@courseOutlinePost')->name('course-outline-post');
        Route::post('/course/id/post', 'Examination\OnlinePaper\ManagingCourseController@courseIdPost')->name('course-id-post');
        Route::get('/course/report/post', 'Examination\OnlinePaper\ManagingCourseController@courseReportPost')->name('course-report-post');
        Route::post('/course/learning/outcomes', 'Examination\OnlinePaper\ManagingCourseController@courseLearningOutcomes')->name('course-learning-outcomes');
        Route::post('/course/learning/outcomes/store', 'Examination\OnlinePaper\ManagingCourseController@courseLearningOutcomesStore')->name('course-learning-outcomes-store');
        Route::post('/course/learning/outcomes/delete', 'Examination\OnlinePaper\ManagingCourseController@courseLearningOutcomesDelete')->name('course-learning-outcomes-delete');
        Route::post('/course/copo/mapping', 'Examination\OnlinePaper\ManagingCourseController@courseCoPoMapping')->name('course-copo-mapping');
        Route::post('/course/copo/mapping/store', 'Examination\OnlinePaper\ManagingCourseController@courseCoPoMappingStore')->name('course-copo-mapping-store');

        Route::get('/paper/percentage/view', 'Examination\PostedExamManagement\PaperPercentInYearController@index')->name('paper-percentage-view');
        Route::post('/get/program/percentage', 'Examination\PostedExamManagement\PaperPercentInYearController@getPercentProgram')->name('get-program-percentage');
        Route::post('/get/batch/percentage', 'Examination\PostedExamManagement\PaperPercentInYearController@getPercentBatch')->name('get-batch-percentage');
        Route::get('/passing/percentage/list', 'Examination\PostedExamManagement\PaperPercentInYearController@getPaperPassingPercentList')->name('passing-percentage-list');
        Route::get('/passing/list/view', 'Examination\PostedExamManagement\PassoutListController@index')->name('passing-list-view');
        Route::get('/passing/list', 'Examination\PostedExamManagement\PassoutListController@notYetPassoutList')->name('passing-list');


        //Waqar Routes
        Route::get('/offered/courses/result/summary', 'Examination\PostedExamManagement\PaperPercentInYearController@offeredCoursesResultSummary')->name('offered_courses_result_summary');
        Route::get('/offered/courses/result/passing/percentage', 'Examination\PostedExamManagement\PaperPercentInYearController@offeredCoursesResultPassingPercentage')->name('offered_courses_result_passing_percentage');
        Route::get('/offered/courses/result/details', 'Examination\PostedExamManagement\PaperPercentInYearController@offeredCoursesResultDetails')->name('offered_courses_result_details');
        Route::get('/offered/courses/grades/courses', 'Examination\PostedExamManagement\PaperPercentInYearController@offeredCoursesGradesCourses')->name('offered_courses_grades_courses');

        Route::get('/add/student/exam/{offer_no}', 'Examination\OnlinePaper\StudentExamController@addStudentExam')->name('add-student-exams');
        Route::post('/add/student/exam/marks', 'Examination\OnlinePaper\StudentExamController@addStudentExamMarks')->name('add-student-exam-marks');
        Route::get('/exam/entry/form', 'Examination\OnlinePaper\StudentExamController@examEntryForm')->name('exams-entry-form');
        Route::post('/exam/entry/marks/list/delete', 'Examination\OnlinePaper\StudentExamController@examEntryMarksDelete')->name('exams-entry-marks-delete');
        Route::post('/enter/student/marks/obtained', 'Examination\OnlinePaper\StudentExamController@enterStudentMarksObtained')->name('enter-student-marks-obtained');

        Route::post('/get/passing/batch', 'Examination\PostedExamManagement\PassoutListController@getPassBatch')->name('get-passing-batch');
        Route::get('/printing/transcript/view', 'Examination\PostedExamManagement\PrintingTranscriptController@printingTranscriptView')->name('printing-transcript-view');
        Route::get('/printing/transcript/data', 'Examination\PostedExamManagement\PrintingTranscriptController@studentTranscriptData')->name('printing-transcript-data');
        Route::get('/passout/date/change', 'Examination\PostedExamManagement\PrintingTranscriptController@updatePassingDate')->name('passout-date-change');


        //Examination AJAX
        Route::post('markabsent', 'Examination\OnlinePaper\StudentAttendanceController@absentStudents')->name('mark_absent');
        Route::post('markpresent', 'Examination\OnlinePaper\StudentAttendanceController@presentStudents')->name('mark_present');
        Route::post('updateattendance', 'Examination\OnlinePaper\StudentAttendanceController@updateattendance')->name('mark_attendance');
        Route::post('getexamprogram', 'Examination\ExaminationController@getexamprogram')->name('getexamprogram');
        Route::post('getexamdept', 'Examination\PostedExamManagement\EditPreviousExamDataController@getexamdept')->name('getexamdept');
        Route::post('getexamprg', 'Examination\PostedExamManagement\EditPreviousExamDataController@getexamprg')->name('getexamprg');
        Route::post('getfacultyprg', 'Examination\PassoutListController@getfacultyprg')->name('getfacultyprg');
        Route::post('getexambatch', 'Examination\PostedExamManagement\EditPreviousExamDataController@getexambatch')->name('getexambatch');
        Route::post('getexamcourse', 'Examination\PostedExamManagement\EditPreviousExamDataController@getexamcourse')->name('getexamcourse');
        Route::post('markdelete', 'Examination\OnlinePaper\StudentAttendanceController@deleteStudents')->name('mark_delete');


        //College
        //**************************College Crud Routes****************************************************
        Route::get('/convocation/statistics', 'Convocation\ConvocationController@ConvocationCountDashboard')->name('convocation-statistics');
        Route::get('/convocation/statistics/report', 'Convocation\ConvocationController@convoStatisticsCMS')->name('convocation-statistics-cms');
        Route::post('/convo/project/wise', 'Convocation\ConvocationController@convoProjectWise')->name('convo-project-wise');
        Route::get('/convocation/attend/student/list/{id}', 'Convocation\ConvocationController@totalStdConvoListKarachi')->name('total-std-attend-convo-list-karachi');
        Route::get('/convocation/report', 'Convocation\ConvocationController@ConvocationReport')->name('convocation-report');
        Route::get('/convocation/report/postion', 'Convocation\ConvocationController@ConvocationReportPosition')->name('convocation-report-position');
        Route::get('/convocation/report/module/pdf', 'Convocation\ConvocationController@convocation_report')
            ->name('convocation-report-pdf');
        Route::get('/convocation/report/position/pdf', 'Convocation\ConvocationController@convocation_position_report')
            ->name('convocation-report-postion-pdf');
        Route::post('/convocation/report/result', 'Convocation\ConvocationController@ConvocationReportResult')->name('convocation-result');
        Route::post('/convocation/report/position/result', 'Convocation\ConvocationController@ConvocationReportPositionResult')->name('convocation-position-result');
        Route::post('/getprogramss', 'Convocation\ConvocationController@getprogramm')->name('getprogramss');

        Route::get('/college_dashboard', 'College\ClgStudentLoginController@collegeDashboard')->name('college_dashboard');
        Route::get('/college/course/evaluation', 'College\CourseEvaluationController@courseEvaluation')->name('college_course_evaluation');
        Route::get('/college/course/evaluation/form/{course_id}/{course_title}/{emp_id}/{lecturer}/{offer_no}/{offer_id}', 'College\CourseEvaluationController@course_evaluation_form')->name('college_course_evaluation_form');
        Route::post('/college/course/evaluation/form/store', 'College\CourseEvaluationController@course_evaluation_form_store')->name('college_course_evaluation_form_store');

        Route::get('/college/teacher/evaluation', 'College\TeacherEvaluationController@teacherEvaluation')->name('college_teacher_evaluation');
        Route::get('/college/teacher/evaluation/form/{course_id}/{course_title}/{emp_id}/{lecturer}/{offer_no}/{offer_id}', 'College\TeacherEvaluationController@teacher_evaluation_form')->name('college_teacher_evaluation_form');
        Route::post('/college/teacher/evaluation/form/store', 'College\TeacherEvaluationController@teacher_evaluation_form_store')->name('college_teacher_evaluation_form_store');

        Route::get('/std_dashboard', 'College\StdDashboardController@create')->name('college');
        Route::get('/clg_std_attendance', 'College\StdDashboardController@student_attendance')->name('clg_std_attendance');
        Route::get('/clg_attendance_list', 'College\StdDashboardController@student_attendance_list')->name('clg_attendance_list');
        Route::get('/get_class_attendance ', 'College\StdDashboardController@getAttendance')->name('get_class_attendance');
        Route::get('/college/report', 'College\ClgReportController@index')->name('/college/report');
        Route::get('/college/report/search', 'College\ClgReportController@searchreport')->name('/college/report/search');
        Route::get('/clg_student_list', 'College\StdDashboardController@index')->name('clg-student-list');
        Route::get('/clg_student_list/not-active', 'College\StdDashboardController@notActive')->name('clg-student-list-not-active');
        Route::get('/clg_student/first_year', 'College\StdDashboardController@firstYear')->name('clg-first-year');
        Route::get('/clg_student/second_year', 'College\StdDashboardController@secondYear')->name('clg-second-year');
        Route::get('/clg_all_student_list', 'College\StdDashboardController@clgAllStd')->name('clg-all-std-list');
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


        //waleed college
        Route::get('/clg_student/profile/create', 'College\StdDashboardController@clgProfileCreate')->name('clg-profile-create');
        Route::post('/clg_student/profile/store', 'College\StdDashboardController@college_profile_store')->name('college-profile-store');
        Route::get('/clg_student/profile/view', 'College\StdDashboardController@college_profile_view')->name('clg-profile-view');
        Route::post('/clg_student/profile/update', 'College\StdDashboardController@college_profile_update')->name('clg-profile-update');


        //Monthly Fee Package
        Route::get('/clg_student_monthly_fee_package', 'College\StdDashboardController@clgStdMonthlyFeePackage')->name('clg-student-monthly-fee-package');
        Route::post('/clg_student_monthly_fee_package_apply', 'College\StdDashboardController@clgStdMonthlyFeePackageApply')->name('clg-student-monthly-fee-package-apply');


        //All Vouchers Generate
        Route::get('/clg_monthly_std_all_fee_vouchers_generate', 'College\StdDashboardController@clgStdMonthlyFeeAllVouchersGenerate')->name('clg-student-monthly-fee-all-vouchers-generate');
        Route::post('/clg_monthly_std_all_fee_vouchers_generate_post', 'College\StdDashboardController@clgStdMonthlyFeeAllVouchersGeneratePost')->name('clg-student-monthly-fee-all-vouchers-generate-post');
        Route::get('/clg_monthly_std_all_fee_vouchers_pdf', 'College\StdDashboardController@clgStdMonthlyFeeAllVouchersPdf')->name('clg-student-monthly-fee-all-vouchers-pdf');
        Route::post('/clg_monthly_std_all_fee_vouchers_pdf_post', 'College\StdDashboardController@clgStdMonthlyFeeAllVouchersPdfPost')->name('clg-student-monthly-fee-all-vouchers-pdf-post');


        //**************************College CRud Routes End ****************************************************
        Route::post('/getpercenttype', 'College\ClgStdFeeController@getpercenttype')->name('getpercenttype');
        Route::post('/get_student', 'College\ClgStdFeeController@getStudent')->name('get_student');
        Route::post('/storerecurring', 'College\ClgStdFeeController@storerecurring')->name('storerecurring');
        Route::get('/get_class_student', 'College\StdDashboardController@getClasses')->name('get_class_student');
        Route::get('/get_student_program_wise ', 'College\ClgStdFeeController@getStudentProgramWise')->name('get_student_program_wise');
        Route::get('/get_exam_head', 'College\ClgExamRecordController@getExamHead')->name('get_exam_head');
        Route::get('/get_class_programs', 'College\StdDashboardController@getPrograms')->name('get_class_programs');
        Route::get('/get_marks_programs', 'College\StdDashboardController@student_marks')->name('get_marks_programs');
        Route::post('/get_fee_amount', 'College\ClgStdFeeController@getAmount')->name('get_fee_amount');
        Route::post('/get_fee_percetage', 'College\ClgStdFeeController@getPercentage')->name('get_fee_percetage');

        Route::get('/clg_std_fee_pdf/{voucher_no}', 'College\ClgStdFeeController@feePdf')->name('clg_std_fee_pdf/{id}');
        Route::get('/clg_fee_details/{id}', 'College\ClgStdFeeController@getFeeDetails')->name('clg_fee_details/{id}');
        Route::get('/clg_fee_detail_edit/{voucher_no}', 'College\ClgStdFeeController@getFeeDetailsedit')->name('clg_fee_detail_edit/{id}');
        Route::get('/clg_fee_detail_delete/{id}', 'College\ClgStdFeeController@Voucherdelete')->name('clg_fee_detail_delete');
        Route::post('/getFeeDetailseditstore', 'College\ClgStdFeeController@getFeeDetailseditstore')->name('getFeeDetailseditstore');
        Route::get('/createrecurringvoucher', 'College\ClgStdFeeController@recurringfees')->name('createrecurringvoucher');
        Route::get('/clg_print_voucher/{id}', 'College\ClgStdFeeController@printPdf')->name('clg_print_voucher/{id}');

        //************************College End *******************************************


        //HOSTEL
        Route::get('hostel/std_registrtion', 'Hostel\HostelRegistrationController@index')->name('hostel/std_registrtion');
        Route::get('hostel/student/create/{id}', 'Hostel\HostelRegistrationController@create')->name('hostel//student/create/{id}');
        Route::post('hostel/student/registrtion', 'Hostel\HostelRegistrationController@store')->name('hostel/student/registrtion');
        Route::post('hostel/student/fee/package', 'Hostel\HostelRegistrationController@hostel_student_fee_package')->name('hostel_student_fee_package');
        Route::get('hostel/get_std_status', 'Hostel\HostelRegistrationController@getHostelStatus')->name('hostel/get_std_status');
        Route::get('/hostel/index', 'Hostel\HostelController@index')->name('/hostel/index');
        Route::get('/hostel/create', 'Hostel\HostelController@create')->name('/hostel/create');
        Route::post('/hostel/store', 'Hostel\HostelController@store')->name('/hostel/store');
        Route::get('/hostel/drop/form/{id}', 'Hostel\HostelRegistrationController@dropView')->name('/hostel/drop/form/{id}');
        Route::get('/hostel/apply_monthly_package', 'Hostel\ApplyMonthlyPackageController@index')->name('/hostel/apply_monthly_package');
        Route::post('/hostel/hostel_packge', 'Hostel\ApplyMonthlyPackageController@MonthlyApplyPackage')->name('/hostel/hostel_packge');
        Route::post('/hostel/drop/reason', 'Hostel\HostelRegistrationController@dropHostel')->name('/hostel/drop/reason');
        Route::get('/hostel/related', 'Hostel\HostelRelatedReportsController@index')->name('/hostel/related');
        Route::get('/hostel/active/students', 'Hostel\HostelRelatedReportsController@getHosteActiveStudents')->name('/hostel/active/students');
        Route::get('/hostel/voucher', 'Hostel\HostelVoucherController@index')->name('/hostel/voucher');
        Route::get('/hostel/voucher/history', 'Hostel\HostelVoucherController@getStudentHostelHistory')->name('/hostel/voucher/history');


        //  Apply Hostel Late Fee
        Route::get('hostel/apply/late/fee', 'Hostel\HostelApplyLatePackageController@index')->name('hostel-apply-late-fee');
        Route::post('hostel/apply/late/fee/post', 'Hostel\HostelApplyLatePackageController@hostel_apply_late_package')->name('hostel-apply-late-fee-post');

        //HOSTEL END

        //HOSTEL ROOM
        Route::get('/hostelroom/index', 'Hostel\HostelController@hostel_room_index')->name('/hostelroom/index');
        Route::get('/hostelroom/index/result', 'Hostel\HostelController@hostel_room_index_result')->name('/hostelroom/index/result');
        Route::get('/hostelroom/create', 'Hostel\HostelController@hostel_room_create')->name('hostelroom.create');
        Route::post('/hostelroom/create/store', 'Hostel\HostelController@hostel_room_store')->name('hostelroom.store');
        //HOSTEL ROOM END


        // *********************************TRansport Route*****************************************************************

        Route::get('/print_all_std_voucher', 'Transport\TransportAllStudentVoucherController@printAllStudentVoucher')->name('print_all_std_voucher');
        Route::get('/buswise_collection', 'Transport\BusWiseMonthlyController@index')->name('buswise_collection');
        Route::get('/get_transport_active_student', 'Transport\ActiveStudentAddressController@getStudentAddress')->name('get_transport_active_student');
        Route::get('/get_buswise_collection', 'Transport\BusWiseMonthlyController@getBuswiseCollection')->name('get-buswise-collection');
        Route::get('/get/defaulter/student', 'Transport\ActiveStudentAddressController@get_defaulter_student')->name('get-defaulter-student');
        Route::get('/create_transport', 'Transport\TransportController@create')->name('create_transport');
        Route::post('/save_transport', 'Transport\TransportController@store')->name('save_transport');
        Route::get('/transport_list', 'Transport\TransportController@index')->name('transport_list');
        Route::get('/edit_transport/{id}', 'Transport\TransportController@edit')->name('/edit_transport/{id}');
        Route::post('/update_transport/{id}', 'Transport\TransportController@update')->name('update_transport/{id}');
        Route::get('/create_transport_station', 'Transport\TransportStationController@create')->name('create_transport_station');
        Route::post('/save_transport_station', 'Transport\TransportStationController@store')->name('save_transport_station');
        Route::get('/transport_station_list', 'Transport\TransportStationController@index')->name('transport-station-list');
        Route::get('/edit_transport_station/{id}', 'Transport\TransportStationController@edit')->name('/edit_transport_station/{id}');
        Route::post('/update_transport_station/{id}', 'Transport\TransportStationController@update')->name('update_transport_station/{id}');
        Route::get('/get_student_search', 'Transport\TransportStudentSearchController@getStudentSearch')->name('/get_student_search');
        Route::get('/get_student_id_wise', 'Transport\TransportStudentSearchController@index')->name('get-student-id-wise');
        Route::get('/edit_student/{id}', 'Transport\TransportRegisterController@edit')->name('/edit_student/{id}');
        Route::post('/register_student_transport', 'Transport\TransportRegisterController@update')->name('register_student_transport');
        Route::get('/transport_related', 'Transport\TransportRelatedController@index')->name('/transport_related');
        Route::get('/transport_active_student', 'Transport\TransportRelatedController@getActiveStudent')->name('/transport_active_student');
        Route::get('/transport_outstanding', 'Transport\TransportOutstandingController@index')->name('/transport_outstanding');
        Route::get('/to_drop_student/{id}', 'Transport\TransportDropController@edit')->name('/to_drop_student/{id}');
        Route::post('/drop_student', 'Transport\TransportDropController@update')->name('drop_student');
        Route::get('/voucher_history/{id}', 'Transport\TransportBankVoucherHistoryController@edit')->name('/voucher_history/{id}');
        Route::get('/get_std_voucher', 'Transport\TransportBankVoucherHistoryController@index')->name('/get_std_voucher');
        Route::get('/student_voucher_history', 'Transport\TransportBankVoucherHistoryController@getStudentSearch')->name('/student_voucher_history');
        Route::post('/new_student_voucher', 'Transport\TransportBankVoucherHistoryController@generateNewStdVoucher')->name('new_student_voucher');
        Route::get('/transport_post_voucher', 'Transport\TransportBankVoucherHistoryController@getPostingWindow')->name('/transport_post_voucher');
        Route::get('/late_fee', 'Transport\TransportApplyLatePackageController@index')->name('late_fee');
        Route::get('/late_fee/getfaculty', 'Transport\TransportApplyLatePackageController@get_faculty')->name('late_fee-get-faculty');
        Route::post('/late_fee/store', 'Transport\TransportApplyLatePackageController@store')->name('late_fee-store');
        Route::get('/post_transport_voucher', 'Transport\TransportBankVoucherHistoryController@postTransportVoucher')->name('post_transport_voucher');
        Route::get('/get_std_voucher_history', 'Transport\TransportBankVoucherHistoryController@getVoucherHistory')->name('/get_std_voucher_history');
        Route::get('/trannsport_apply_package', 'Transport\TransportApplyPackage@index')->name('/trannsport_apply_package');
        Route::post('/apply_package', 'Transport\TransportApplyPackage@TransportApplyPackage')->name('apply_package');
        Route::get('/trannsport_all_std_voucher', 'Transport\TransportAllStudentVoucherController@index')->name('/trannsport_all_std_voucher');
        Route::get('/get_std_transport_history', 'Transport\TransportAllStudentVoucherController@getStudentTransportHistory')->name('/get_std_transport_history');
        Route::get('/generate_all_student_voucher', 'Transport\TransportAllStudentVoucherController@generateAllStudentVoucher')->name('generate_all_student_voucher');
        Route::post('/update_voucher', 'Transport\TransportAllStudentVoucherController@updateVoucher')->name('update_voucher');
        Route::get('/transport/get-capacity', 'Transport\TransportRegisterController@getCapacity')->name('get-capacity');
        Route::get('/transport/registered/get-transport-list', 'Transport\TransportRegisterController@transportListAgainstStudent')->name('get-transport-list');
        Route::get('/transport/registered/get-station-list', 'Transport\TransportRegisterController@transportStationListAgainstStudent')->name('get-station-list');
        Route::get('/transport/registered/transportt-summarize-report', 'Transport\TransportRegisterController@transportSummarizeReport')->name('transportt-summarize-report');


        //Emergency Transport
        Route::get('/transport/req/locationamount/list', 'Transport\TransportController@transport_req_locationamountList')->name('transport-req-locationamount-list');
        Route::get('/transport/req/locationamount/create', 'Transport\TransportController@transport_req_locationamountCreate')->name('transport-req-locationamount-create');
        Route::post('/transport/req/locationamount/store', 'Transport\TransportController@transport_req_locationamountStore')->name('transport-req-locationamount-store');
        Route::get('/transport/req/locationamount/edit', 'Transport\TransportController@transport_req_locationamountEdit')->name('transport-req-locationamount-edit');
        Route::post('/transport/req/locationamount/update', 'Transport\TransportController@transport_req_locationamountUpdate')->name('transport-req-locationamount-update');

        // ************************************TRansport Route End****************************************************************


        //Dashboard
        Route::get('/dashboard', 'EmpDashboardController@index')->name('dashboard');


        //Family Details
        Route::get('/family/details/list', 'EmpDashboardController@familyDetailsList')->name('family-details-list');
        Route::get('/family/details/list/form', 'EmpDashboardController@familyDetailsListForm')->name('family-details-list-form');
        Route::post('/family/details/list/form/post', 'EmpDashboardController@familyDetailsListFormSubmit')->name('family-details-list-form-submit');
        Route::get('/hr/family/insurance/details/list', 'EmpDashboardController@hrFamilyDetailsList')->name('hr-family-details-list');


        //Leave
        Route::get('/leave/listing', 'EmpLeaveController@index')->name('leave-listing');
        Route::get('/add/leave', 'EmpLeaveController@leaveForm')->name('add-leave');
        Route::post('/save/leave', 'EmpLeaveController@saveLeave')->name('save-leave');
        Route::get('/clg_std_report/{id}', 'College\StdDashboardController@getStudentReport')->name('/clg_std_report/{id}');


        //Employee Leave Report
        Route::get('/emp/leave/report', 'EmployeeLeaveReportController@index')->name('emp-leave-report');
        Route::post('/getfaculty', 'EmployeeLeaveReportController@getfaculty')->name('getfaculty');
        Route::post('/searchreport', 'EmployeeLeaveReportController@searchreport')->name('searchreport');
        Route::get('/emp/leave/report/consolidated', 'EmployeeLeaveReportController@index1')->name('emp-leave-report-consolidated');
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
        Route::get('/actual/admission/report', 'Academia\OnlineAdmission\OnlineAdmissionController@actualAdmissionReport')->name('actual-admission-report');

        //    ******************************Applicant List*******************************************************************

        Route::get('/acdemia/onlineadmission/admiission-applicant-list', 'Academia\OnlineAdmission\OnlineAdmissionController@addmissionAplicantList')->name('admiission-applicant-list');

        //    ****************************Admission Forms******************************************************************
        Route::get('/acdemia/onlineadmission/admiission-form-list', 'Academia\OnlineAdmission\OnlineAdmissionController@admissionFormList')->name('admiission-form-list');
        Route::post('/acdemia/onlineadmission/edit-admiission-form-list', 'Academia\OnlineAdmission\OnlineAdmissionController@editVoucherDetails')->name('edit-admiission-form-list');
        Route::post('/acdemia/onlineadmission/offer/letter/amount/update', 'Academia\OnlineAdmission\OnlineAdmissionController@offer_letter_amount_update')->name('offer-letter-amount-update');
        Route::get('/acdemia/onlineadmission/admiission-form-list-pdf', 'Academia\OnlineAdmission\OnlineAdmissionController@formListPdf')->name('admiission-form-list-pdf');
        Route::get('/acdemia/onlineadmission/edit-applicant-info', 'Academia\OnlineAdmission\OnlineAdmissionController@editApplicantInfo')->name('edit-applicant-info');
        Route::post('/acdemia/onlineadmission/update-applicant-password', 'Academia\OnlineAdmission\OnlineAdmissionController@updateApplicantPassword')->name('update-applicant-password');
        Route::post('/acdemia/onlineadmission/update-general-info', 'Academia\OnlineAdmission\OnlineAdmissionController@updateApplicantGeneralInfo')->name('update-general-info');
        Route::post('/acdemia/onlineadmission/update-applicant-qualifications', 'Academia\OnlineAdmission\OnlineAdmissionController@updateApplicantQualification')->name('update-applicant-qualifications');
        Route::post('/acdemia/onlineadmission/update-program-prefrences', 'Academia\OnlineAdmission\OnlineAdmissionController@updateApplicantProgramPrefrences')->name('update-program-prefrences');
        Route::get('/acdemia/onlineadmission/search-applicant-form-list', 'Academia\OnlineAdmission\OnlineAdmissionController@searchApplicant')->name('search-applicant-form-list');
        Route::get('/acdemia/onlineadmission/search-applicant-form-export', 'Academia\OnlineAdmission\OnlineAdmissionController@exportAdmissionForm')->name('search-applicant-form-export');
        Route::get('/acdemia/onlineadmission/admission-froms-get-search', 'Academia\OnlineAdmission\OnlineAdmissionController@customSearchApplicant')->name('admission-froms-get-search');
        Route::get('/acdemia/onlineadmission/edit-applicant-info/print/voucher/{id}', 'Academia\OnlineAdmission\OnlineAdmissionController@editApplicantInfoPrintVoucher')->name('edit-applicant-print-voucher');


        //Student Offer Letter
        Route::get('/acdemia/onlineadmission/offer/letter', 'Academia\OnlineAdmission\OnlineAdmissionController@studentOfferLetter')->name('student-offer-letter');

        //**********************Courses****************************************
        Route::get('/courses/list/', 'Academia\Course\CoursesController@coursesList')->name('courses-list');
        Route::get('/courses/create/', 'Academia\Course\CoursesController@coursesCreate')->name('courses-create');
        Route::post('/courses/create/post', 'Academia\Course\CoursesController@coursesCreatePost')->name('courses-create-post');
        Route::get('/course/edit/{id}', 'Academia\Course\CoursesController@coursesEdit')->name('courses-edit');
        Route::get('/course/delete/{id}', 'Academia\Course\CoursesController@deleteCourses')->name('courses-delete');
        Route::post('/course/edit/post/{id}', 'Academia\Course\CoursesController@coursesEditPost')->name('courses-edit-post');
        Route::get('/delete/course/prereq/', 'Academia\Course\CoursesController@deletePreReq')->name('delete-courses-prereq');
        Route::post('/course/add/pre/req', 'Academia\Course\CoursesController@coursesAddPreReq')->name('courses-add-pre-req-post');
        Route::post('/course/update/course/objective', 'Academia\Course\CoursesController@updateCourseObjective')->name('courses-update-course-objective');
        Route::post('/courses/auto/suggesstion/post', 'Academia\Course\CoursesController@coursesCreateSuggestPost')->name('courses-auto-suggest-post');
        Route::post('/courses/create/outcome', 'Academia\Course\CoursesController@createOutcome')->name('courses-create-outcome');
        Route::post('/courses/edit/outcome', 'Academia\Course\CoursesController@updateOutcome')->name('courses-edit-outcome');
        Route::post('/courses/update/po', 'Academia\Course\CoursesController@updatePo')->name('courses-update-po');


        //**************************Admission Statistics**************************************************************************
        Route::get('/acdemia/onlineadmission/admiission-statistics-view', 'Academia\OnlineAdmission\OnlineAdmissionController@admission_statistics_view')->name('admiission-statistics-view');
        Route::get('/acdemia/onlineadmission/admiission-statistics-list', 'Academia\OnlineAdmission\OnlineAdmissionController@getByOfferNo')->name('admiission-statistics-list');
        Route::get('/acdemia/onlineadmission/admiission-students-against-program', 'Academia\OnlineAdmission\OnlineAdmissionController@studentsAgainstProgramId')->name('admiission-students-against-program');
        Route::get('/acdemia/onlineadmission/admiission-students-against-program-paid', 'Academia\OnlineAdmission\OnlineAdmissionController@studentsAgainstProgramIdPaid')->name('admiission-students-against-program-paid');
        Route::get('/acdemia/onlineadmission/admiission-students-against-program-paid-faculty', 'Academia\OnlineAdmission\OnlineAdmissionController@studentsAgainstProgramIdPaid_faculty')->name('admiission-students-against-program-paid-faculty');
        Route::get('/acdemia/onlineadmission/admiission-students-against-program-paid-project', 'Academia\OnlineAdmission\OnlineAdmissionController@studentsAgainstProgramIdPaid_project')->name('admiission-students-against-program-paid-project');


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
        Route::get('/acdemia/onlineadmission/settings/admission-in', 'Academia\OnlineAdmission\OnlineAdmissionSettingController@onlineAdmissionIn')->name('admission-in');
        Route::post('/acdemia/onlineadmission/settings/store-admission-offer-type', 'Academia\OnlineAdmission\OnlineAdmissionSettingController@storeNewAdmissionOfferType')->name('store-admission-offer-type');
        Route::get('/acdemia/onlineadmission/settings/program-eligibility-view', 'Academia\OnlineAdmission\OnlineAdmissionSettingController@programEligibilityView')->name('program-eligibility-view');
        Route::get('academia/onlineadmission/settings/program-eligibility-list', 'Academia\OnlineAdmission\OnlineAdmissionSettingController@programEligibilityList')->name('program-eligibility-list');
        Route::post('academia/onlineadmission/settings/program-eligibility-edit', 'Academia\OnlineAdmission\OnlineAdmissionSettingController@programEligibilityEdit')->name('program-eligibility-edit');
        Route::get('/acdemia/onlineadmission/settings/admissions-guidelines-view', 'Academia\OnlineAdmission\OnlineAdmissionSettingController@admissionGuidelineView')->name('admissions-guidelines-view');
        Route::post('/acdemia/onlineadmission/settings/admissions-guidelines-store', 'Academia\OnlineAdmission\OnlineAdmissionSettingController@addAdmiionGuide')->name('admissions-guidelines-store');
        Route::get('/acdemia/onlineadmission/settings/admissions-contacts-view', 'Academia\OnlineAdmission\OnlineAdmissionSettingController@admissionOfficeContactsView')->name('admissions-contacts-view');
        Route::post('/acdemia/onlineadmission/settings/admissions-contacts-store', 'Academia\OnlineAdmission\OnlineAdmissionSettingController@admissionOfficeContactsStore')->name('admissions-contacts-store');
        Route::get('/acdemia/onlineadmission/settings/dates-times-view', 'Academia\OnlineAdmission\OnlineAdmissionSettingController@testDatesTimesView')->name('dates-times-view');
        Route::get('/acdemia/onlineadmission/settings/dates-times-get', 'Academia\OnlineAdmission\OnlineAdmissionSettingController@getTestAndTime')->name('dates-times-get');
        Route::post('/acdemia/onlineadmission/settings/dates-times-store', 'Academia\OnlineAdmission\OnlineAdmissionSettingController@storeTestAndTime')->name('dates-times-store');
        Route::get('/acdemia/onlineadmission/settings/online-admissions-view', 'Academia\OnlineAdmission\OnlineAdmissionSettingController@onlineAdmissionProgramView')->name('online-admissions-view');
        Route::get('/acdemia/onlineadmission/settings/online-admissions-program', 'Academia\OnlineAdmission\OnlineAdmissionSettingController@onlineAdmissionProgram')->name('online-admissions-program');
        Route::post('/acdemia/onlineadmission/settings/store-online-admissions-program1', 'Academia\OnlineAdmission\OnlineAdmissionSettingController@storeOnlineAdmissionProgram')->name('store-online-admissions-program1');
        Route::get('/acdemia/onlineadmission/settings/delete-online-admissions-program1', 'Academia\OnlineAdmission\OnlineAdmissionSettingController@deleteOnlineAdmissionProgram')->name('delete-online-admissions-program1');
        Route::post('/acdemia/onlineadmission/settings/delete', 'Academia\OnlineAdmission\OnlineAdmissionSettingController@onlineAdmissionProgramDelete')->name('online-admissions-program-delete');


        //    ************************Online Admission Report Sesttings  End***************************************

        //PROGRAM NAMES
        Route::get('/program/name/report', 'Academia\Programs\ProgramController@programNameReport')->name('program-name-report');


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

        //EMPLOYEE INDIVISUAL TIMING Faculty Wise
        Route::get('/empindindvtiming/faculty/wise', 'EmpIndTimingController@empTimingFacultyWise')->name('emp-timing-faculty-wise');
        Route::get('/searchempind/faculty/wise', 'EmpIndTimingController@searchEmpTimingFacultyWise')->name('search-emp-timing-faculty-wise');
        Route::post('/empindindvtiming_update/faculty/wise/{id}', 'EmpIndTimingController@updateEmpTimingFacultyWise')->name('/empdefaulttiming_update/faculty/wise/{id}');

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

        //Q-Bank Routes

        //Modules Route
        Route::get('/modules/list', [ModuleManagementController::class, 'index'])->name('modules-index');
        Route::get('/create/module/', [ModuleManagementController::class, 'create'])->name('modules-create');
        Route::post('/create/module/post', [ModuleManagementController::class, 'store'])->name('modules-create-post');
        Route::get('/edit/module/{id}', [ModuleManagementController::class, 'edit'])->name('modules-edit');
        Route::post('/edit/module/post/{id}', [ModuleManagementController::class, 'update'])->name('modules-update-post');
        Route::post('/add/module/subject/{id}', [ModuleManagementController::class, 'addSubject'])->name('modules-add-subject');
        Route::get('/edit/subject/{mod_id}/{id}', [ModuleManagementController::class, 'editSubject'])->name('module-subject-edit');
        Route::post('/edit/subject/post/{mod_id}/{id}', [ModuleManagementController::class, 'updateSubject'])->name('subject-update-post');
        // get OfferNo SA==============
        Route::post('/get/offer-no', [ModuleManagementController::class, 'getOfferNoByPorgramId'])->name('getOfferNoByPorgramId');


        //Add Marks to subjects
        Route::get('subjects/marks', [ModuleManagementController::class, 'subjectMarks'])->name('subjects-marks');
        Route::post('save/or/edit/subjects/marks', [ModuleManagementController::class, 'subjectMarksAddOrEdit'])->name('save-or-edit-subjects-marks');


        Route::get('/sub/subjects/list', [SubSubjectController::class, 'index'])->name('sub-subjects-list');
        Route::get('/sub/subjects/create', [SubSubjectController::class, 'create'])->name('sub-subjects-create');
        Route::post('/sub/subjects/store', [SubSubjectController::class, 'store'])->name('sub-subjects-store');
        Route::get('/sub/subjects/edit/{id}', [SubSubjectController::class, 'edit'])->name('sub-subjects-edit');
        Route::post('/sub/subjects/update/{id}', [SubSubjectController::class, 'update'])->name('sub-subjects-update');

        //Questions Route FESt
        Route::get('/no/access/denied', [QuestionManagementFESTController::class, 'error_access_denied'])->name('qb_no_error_access_denied');

        Route::get('/dkMgU2FoYWIga2UgbGV5ZSBxdWVzdGlvbiBjb3VudCBraSBzY3JlZW4-View', [QuestionManagementFESTController::class, 'bankpaymentforfinanceUserView'])->name('bankpaymentforfinanceUser.bankpaymentforfinanceUserView');
        Route::get('/dkMgU2FoYWIga2UgbGV5ZSBxdWVzdGlvbiBjb3VudCBraSBzY3JlZW4', [QuestionManagementFESTController::class, 'bankpaymentforfinanceUser'])->name('bankpaymentforfinanceUser.bankpaymentforfinanceUser');
        Route::post('/store-fingerprint', [QuestionManagementFESTController::class, 'fpsave'])->name('store-fingerprint');

        Route::get('/enter/f-questions', [QuestionManagementFESTController::class, 'festOfferNoListByTeacher'])->name('fest-questions-offerNo-list-by-teacher');
        Route::get('/f-questions/list/by/t/{offer_no}', [QuestionManagementFESTController::class, 'fest_questions_list_by_teacher'])->name('fest-questions-list-by-teacher');
        Route::get('/f-question/create/{offer_no}', [QuestionManagementFESTController::class, 'create'])->name('fest-questions-create');
        Route::post('/create/f-question/post', [QuestionManagementFESTController::class, 'store'])->name('fest-questions-create-post');
        Route::get('/f-questions/list', [QuestionManagementFESTController::class, 'index'])->name('fest-questions-index');
        // fest hierarchy system start
        Route::get('/f-questions/insert-hierarchy', [QuestionManagementFESTController::class, 'insertHierarchyWithMultipleLevels'])->name('fest-questions-insertHierarchyWithMultipleLevels');
        Route::get('/f-questions/hierarchy/list', [QuestionManagementFESTController::class, 'get_qb_hierarchy'])->name('fest-questions-get_qb_hierarchy');
        Route::post('/f-questions/qbank-multiple-hierarchy-update', [QuestionManagementFESTController::class, 'qbank_multiple_hierarchy_update'])->name('fest-questions-qbank-multiple-hierarchy-update');
        Route::post('/f-questions/qbank-single-hierarchy-update', [QuestionManagementFESTController::class, 'qbank_single_hierarchy_update'])->name('fest-questions-qbank-single-hierarchy-update');
        Route::get('/f-questions/offerno_list_by_cource/list', [QuestionManagementFESTController::class, 'fest_offerno_list_by_program'])->name('fest-questions-fest-offerno-list-by-program');

        // fest hierarchy system end
        // fest fop hierarchy system start
        Route::get('/f-questions/fop/hierarchy/list', [QuestionManagementFESTController::class, 'get_fop_hierarchy'])->name('fest-questions-get_fop_hierarchy');
        Route::get('/f-questions/fop/offerno_list_by_cource/list', [QuestionManagementFESTController::class, 'fop_offerno_list_by_cource_program'])->name('fest-questions-fop-offerno-list-by-cource-program');

        // fest end hierarchy system start
        Route::get('/f-questions/list-for-approval/list/{offerno}', [QuestionManagementFESTController::class, 'question_list_for_approval'])->name('fest-questions-question-list-for-approval');
        Route::post('/f-questions/fest-questions-qbank-update-fest-question-status', [QuestionManagementFESTController::class, 'updateFestQuestionStatus'])->name('fest-questions-qbank-update-fest-question-status');
        Route::post('/f-questions/fest-questions-qbank-update-fest-question-multiple-status', [QuestionManagementFESTController::class, 'updateFestQuestionMultipleStatus'])->name('fest-questions-qbank-update-fest-question-multiple-status');

        // duplication questions fop and all

        // import subjective paper q-bank start
        Route::get('/f-question/import/subjective/f/{offer_no}', [QuestionManagementFESTController::class, 'importQuestionsSubjective'])->name('f-questions-import-f-subjective');

        Route::post('/f-question/import/subjective/f/upload', [QuestionManagementFESTController::class, 'importQuestionsPostSubjective'])->name('f-questions-import-upload-f-subjective');

        // import subjective paper q-bank end
        Route::get('/f-question/import/f/{offer_no}', [QuestionManagementFESTController::class, 'importQuestionsFest'])->name('f-questions-import-fest');

        Route::post('/f-question/import/f/upload', [QuestionManagementFESTController::class, 'importQuestionsPostFest'])->name('f-questions-import-upload-fest');
        Route::get('/f-question/editFest/{id}', [QuestionManagementFESTController::class, 'editFest'])->name('f-questions-edit-fest');
        Route::post('/f-question/updateFest', [QuestionManagementFESTController::class, 'updateFest'])->name('f-questions-update-fest');
        Route::post('/f-question/deleteFestQuestion', [QuestionManagementFESTController::class, 'deleteFestQuestion'])->name('f-questions-delete-fest');
        Route::post('/f-question/deleteMultipleFestQuestion', [QuestionManagementFESTController::class, 'deleteMultipleFestQuestion'])->name('f-questions-multiple-delete-fest');
        Route::get('/f-question/paper_List_FHMS', [QuestionManagementFESTController::class, 'creat_List_FHMS'])->name('f-questions-delete-paper_List_FHMS');
        Route::get('/f-question/creatFHMS', [QuestionManagementFESTController::class, 'creatFHMS'])->name('f-questions-delete-creatFHMS');
        Route::post('/f-question/creatFHMS_post', [QuestionManagementFESTController::class, 'creatFHMS_post'])->name('f-questions-delete-creatFHMS-post');
        Route::get('/papers/paperDownload_FHMS/{id}', [QuestionManagementFESTController::class, 'paperDownload_FHMS'])->name('paper-paperDownload_FHMS');


        // ====================================  fop subjective paper start =====================================
        Route::get('/f-questions/subjective/list/by/t/{offer_no}', [QuestionManagementFESTController::class, 'facultyOfPharmacy_subjective_questions_list_by_teacher'])->name('subjectve-fop-questions-list-by-teacher');
        Route::get('/f-question/create/f/subjective/{offer_no}', [QuestionManagementFESTController::class, 'facultyOfPharmacy_subjective_create'])->name('fest-questions-subjective-create');
        Route::post('/f-question/create/post/f/subjective', [QuestionManagementFESTController::class, 'facultyOfPharmacy_subjective_store'])->name('fop-questions-subjective-create-post');

        // ==================================== fop subjective paper end
        // qb-questions-Count
        Route::get('/f-question/count/OfferNo/t', [QuestionManagementFESTController::class, 'qbQuestionCountByOfferNoAndTeacher'])->name('f-question-count-OfferNo-teacher-offer_type');
        Route::get('/q-bank/q-count/dkMgU2FoYWIga2UgbGV5ZSBxdWVzdGlvbiBjb3VudCBraSBzY3JlZW4=', [QuestionManagementFESTController::class, 'vsSahabQuestionCountCourseAndTeacherWise'])->name('vC-Sahab-QuestionCount-Course-TeacherWise');

        // ============= Chairman screen============

        Route::get('/f-question/paper/list/cs/Y2hhaXJtZW5zY3JlZW4=', [QuestionManagementFESTController::class, 'festChairmanScreenPaperList'])->name('f-questions-paper-list-fest-chairman-screen');
        // ============= Chairman screen============
        // fest paper create

        // =============examination screen============

        Route::middleware(['auth', 'a.i.ps'])->group(function () {

            Route::get('encrypt/old/questions', [QuestionManagementFESTController::class, 'oldQBQ'])->name('question-oldQBQ');

            Route::get('encrypt/olddec/questions', [QuestionManagementFESTController::class, 'oldQBQD'])->name('question-oldQBQD');
            Route::get('questions/f/viewer/start', [QuestionManagementFESTController::class, 'fest_questions_list_viewer_hod_by_view'])->name('question.fest_questions_list_viewer_hod_by_view');
            Route::get('questions/f/viewer/screen', [QuestionManagementFESTController::class, 'fest_questions_list_viewer_hod_by'])->name('question.fest_questions_list_viewer_hod_by_filter');
            Route::post('/questions/f/hod-update-question-status', [QuestionManagementFESTController::class, 'updateStatus_Hod_by'])->name('qb-question-Hod-update_status');
            Route::post('/questions/f/hod-update-question-bulk-status', [QuestionManagementFESTController::class, 'bulkUpdateStatus'])->name('qb-question-Hod-bulk_update_status');
            Route::get('/f-questions/list-for-duplication-question-reviews/list/by/cousrse', [QuestionManagementFESTController::class, 'groupDuplicateQuestionsFacultyOfPharmacyAndAll'])->name('fest-questions-groupDuplicate-questions-faculties-all');
            Route::post('/questions/f/hod-update-question-duplicated-status', [QuestionManagementFESTController::class, 'update_duplicate_status_Hod_by'])->name('qb-question_update_duplicate_status_Hod_by_status');
        });
        Route::get('/f-question/paper/list/p/ZG93bmxvYWQvZXhhbWluYXRpb24v', [QuestionManagementFESTController::class, 'festExaminationPaperList'])->name('f-questions-paper-list-fest-examination');
        Route::get('/f-question/paper/list/fop/ZG93bmxvYWQvZXhhbWluYXRpb24vZmFjdWx0eU9mUGhhcm1hY3k=', [QuestionManagementFESTController::class, 'facultyOfPharmacyExaminationPaperList'])->name('f-questions-paper-list-fop-examination');

        Route::get('/f-question/paper/list/subjective/fop/ZG93bmxvYWQvZXhhbWluYXRpb24vZmFjdWx0eU9mUGhhcm1hY3k=', [QuestionManagementFESTController::class, 'facultyOfPharmacyExaminationSubjectivePaperList'])->name('f-questions-paper-list-fop-examination-subjective');

        // =============examination screen============

        Route::get('/f-question/paper/list/p/{offer_no}', [QuestionManagementFESTController::class, 'festPaperList'])->name('f-questions-paper-list-fest');
        Route::get('/f-question/paper/create/cp/{offer_no}', [QuestionManagementFESTController::class, 'festPaperCreate'])->name('f-questions-paper-create-fest');
        Route::post('/f-question/paper/create-post/cp', [QuestionManagementFESTController::class, 'festPaperCreatePost'])->name('f-questions-paper-create-post-fest');
        Route::get('/f-question/papers/download/fd/{id}', [QuestionManagementFESTController::class, 'festPaperDownload'])->name('paper-fest-Paper-Download');
        // Route::post('/f-question/question/fest/{randomString}', [QuestionManagementFESTController::class, 'questions_qBank_fest_paper_see'])->name('f-questions-qBank-fest-paper-see');
        Route::post('/fest/{randomString}', [QuestionManagementFESTController::class, 'questions_qBank_fest_paper_see'])->name('f-questions-qBank-fest-paper-see');


        // Faculty of Pharmacy fop paper create start

        // objective paper start

        Route::get('/f-question/paper/list/fop/{offer_no}', [QuestionManagementFESTController::class, 'facultyOfPharmacyPaperList'])->name('f-questions-paper-list-fop');
        Route::get('/f-question/paper/create/fop/{offer_no}', [QuestionManagementFESTController::class, 'facultyOfPharmacyPaperCreate'])->name('f-questions-paper-create-fop');
        Route::post('/f-question/paper/create-post/fop', [QuestionManagementFESTController::class, 'facultyOfPharmacyPaperCreatePost'])->name('f-questions-paper-create-post-fop');
        // objective paper start

        // subjective paper start
        Route::get('/f-question/paper/list/subjective/f/{offer_no}', [QuestionManagementFESTController::class, 'facultyOfPharmacySubjectivePaperList'])->name('f-questions-paper-list-fop-subjective');
        Route::get('/f-question/paper/create/subjective/f/{offer_no}', [QuestionManagementFESTController::class, 'facultyOfPharmacySubjectivePaperCreate'])->name('f-questions-paper-create-fop-subjective');
        Route::post('/f-question/paper/create-post/subjective/f', [QuestionManagementFESTController::class, 'facultyOfPharmacySubjectivePaperCreatePost'])->name('f-questions-paper-create-post-fop-subjective');

        // subjective paper end

        Route::get('/f-question/edit/fop/sub/{id}', [QuestionManagementFESTController::class, 'facultyOfPharmacy_subjective_edit'])->name('f-questions-edit-subjective-fop');
        Route::post('/f-question/update/fop/post', [QuestionManagementFESTController::class, 'facultyOfPharmacy_subjective_update'])->name('f-questions-update-subjective-fop-post');

        Route::post('/f-question/deleteFopQuestion/subjective', [QuestionManagementFESTController::class, 'facultyOfPharmacyDeleteQuestion'])->name('f-questions-delete-subjective-fop');
        Route::post('/f-question/deleteMultipleFopQuestion/subjective', [QuestionManagementFESTController::class, 'facultyOfPharmacyDeleteMultipleQuestion'])->name('f-questions-multiple-delete-subjective-fop');

        Route::get('/f-question/papers/download/fopd/{id}', [QuestionManagementFESTController::class, 'facultyOfPharmacyPaperDownload'])->name('paper-fop-Paper-Download');
        Route::get('/f-question/papers/download/fopd/subjective/{id}', [QuestionManagementFESTController::class, 'facultyOfPharmacySubjectivePaperDownload'])->name('paper-fop-Paper-subjective-Download');
        Route::get('/f-question/papers/download/fopd/subjective/Urdu/{id}', [QuestionManagementFESTController::class, 'facultyOfPharmacySubjectivePaperDownloadUrdu'])->name('paper-fop-Paper-subjective-DownloadUrdu');

        // Faculty of Pharmacy subject paper start
        Route::get('/sub-module/{id}/MmZhZ29vbGdl/c2V0dXBRcg==', [QuestionManagementFESTController::class, 'sub_modules'])->name('sub_modules.MmZhZ29vbGdl.set');
        Route::post('/fydnwclue', [QuestionManagementFESTController::class, 'fy_dnwclue'])->name('fy.dnwclue');

        Route::get('/c2V0dXAtMmZh', [QuestionManagementFESTController::class, 'setup2FA'])->name('2fa.setup'); //setup-2fa
        Route::post('/ZW5hYmxlLTJmYQ==', [QuestionManagementFESTController::class, 'enable2FA'])->name('2fa.enable'); //enable-2fa

        Route::get('/dmVyaWZ5LW90cA==', [QuestionManagementFESTController::class, 'showOtpForm'])->name('otp.form'); //verify-otp
        Route::post('/dmVyaWZ5LW90cA==', [QuestionManagementFESTController::class, 'verifyOtp'])->name('otp.verify'); // verify-otp


        Route::get('/c2V0dXAtMmZh/fg', [QuestionManagementFESTController::class, 'setup2FA_fg'])->name('2fa.setup_fg'); //setup-2fa
        Route::post('/ZW5hYmxlLTJmYQ==/fg', [QuestionManagementFESTController::class, 'enable2FA_fg'])->name('2fa.enable_fg'); //enable-2fa

        Route::get('/dmVyaWZ5LW90cA==/fg', [QuestionManagementFESTController::class, 'showOtpForm_fg'])->name('otp.form_fg'); //verify-otp
        Route::post('/dmVyaWZ5LW90cA==/fg', [QuestionManagementFESTController::class, 'verifyOtp_fg'])->name('otp.verify_fg'); // verify-otp


        Route::get('/c2V0dXAtMmZh/sb', [QuestionManagementFESTController::class, 'setup2FA_sub'])->name('2fa.setup_sub'); //setup-2fa
        Route::post('/ZW5hYmxlLTJmYQ==/sb', [QuestionManagementFESTController::class, 'enable2FA_sub'])->name('2fa.enable_sub'); //enable-2fa

        Route::get('/dmVyaWZ5LW90cA==/sb', [QuestionManagementFESTController::class, 'showOtpForm_sub'])->name('otp.form_sub'); //verify-otp
        Route::post('/dmVyaWZ5LW90cA==/sb', [QuestionManagementFESTController::class, 'verifyOtp_sub'])->name('otp.verify_sub'); // verify-otp


        Route::get('/dmVyaWZ5LW90cA==/ru', [QuestionManagementFESTController::class, 'showOtpForm_sub_urdu'])->name('otp.form_sub_urdu'); //verify-otp
        Route::post('/dmVyaWZ5LW90cA==/ru', [QuestionManagementFESTController::class, 'verifyOtp_sub_urdu'])->name('otp.verify_sub_urdu'); // verify-otp
        // Faculty of Pharmacy subject paper end


        // =====================================================
        Route::get('/c2V0dXAtMmZh/tp', [QuestionManagementFESTController::class, 'setup2FA_tp'])->name('2fa.setup_tp'); //setup-2fa
        Route::post('/ZW5hYmxlLTJmYQ==/tp', [QuestionManagementFESTController::class, 'enable2FA_tp'])->name('2fa.enable_tp'); //enable-2fa

        Route::get('/dmVyaWZ5LW90cA==/tp', [QuestionManagementFESTController::class, 'showOtpForm_tp'])->name('otp.form_tp'); //verify-otp
        Route::post('/dmVyaWZ5LW90cA==/tp', [QuestionManagementFESTController::class, 'verifyOtp_tp'])->name('otp.verify_tp'); // verify-otp


        // =====================================================
        // ============================ get dental  topic with pdf f-q-bank =====================
        Route::get('/f-question/dental/dental/topic/code/{offer_no}', [QuestionManagementFESTController::class, 'dental_topic_code_with_offer_no'])->name('dental-topic-code-with-offer-no');

        // ============================ get dental  topic with pdf f-q-bank =====================


        // Faculty of Pharmacy fop paper create end


        // =========================================== SA Kyob result work teacher start ===================================
        Route::get('/qBank/teacher-courses', [KyobResultManagementController::class, 'getKyobTeacherCourses'])->name('get-kyob-teacher-courses');
        Route::get('/qBank/students-m-by-course/{course_id}', [KyobResultManagementController::class, 'getKyobStudentsGradeByCourse'])->name('get-kyob-students-grade-by-course');
        Route::post('/qBank/create-user', [KyobResultManagementController::class, 'createMoodleUser'])->name('create-moodle-user');

        // =========================================== SA Kyob result work teacher end =====================================


        //========================= delete action of q-bank for system depart start ====================================
        Route::get('/f-question/qbank/delete/action/list', [QuestionManagementFESTController::class, 'qbank_deleted_action_list'])->name('q_bank_deleted_action_list_fop');
        Route::get('/f-question/qbank/delete/action/list/paper/fetch', [QuestionManagementFESTController::class, 'q_bank_data_fetcht_list_for_delete'])->name('q_bank_data_fetcht_list_for_delete');
        Route::post('/f-question/qbank/delete/action/list/paper/delete', [QuestionManagementFESTController::class, 'q_bank_data_fetcht_list_for_deletion'])->name('q_bank_data_fetcht_list_for_deletion');


        //========================= delete action of q-bank for system depart start ====================================
        Route::get('/L2VtcGxveWVlL2Jsb2NrL2xpc3Q=/{slug}', [QuestionManagementFESTController::class, 'emp_block_List'])->name('get_employee_block_list');
        Route::post('/employees/block-toggle', [QuestionManagementFESTController::class, 'blockToggle'])
            ->name('employee.block.toggle');
        Route::post('/employees/multi-toggle', [QuestionManagementFESTController::class, 'blockMultiToggle'])->name('emp-ublk-multiple');




        // Route::get('/employee/block/list', 'QuestionManagementFESTController@emp_block_List')->name('get_employee_block_list');

        //========================= export with offer number action of q-bank for system depart start ===================================

        Route::get('/f-question/qbank/export', [QuestionManagementFESTController::class, 'expoter_screen_qbnk_list'])->name('expoter_screen_qbnk_list');
        Route::get('/f-question/qbank/export-data-qb_data/{offer_no}', [QuestionManagementFESTController::class, 'exportDataQB_bankdata'])->name('exportDataQB_bankdata');
        Route::get('/f-question/qbank/download-export/{offer_no}', [QuestionManagementFESTController::class, 'downloadExport'])->name('downloadExport');
        //========================= export with offer number action of q-bank for system depart end ===================================

        // =========================================== SA Kyob Replica Exam work  start =====================================
        Route::get('/qbank/assigned/courses/', [QuestionManagementFESTController::class, 'qbank_exam_assigned_courses_lis'])->name('qbank_exam_assigned_courses_lis');
        Route::get('/qbank/assigned/courses/generate/quiz/{studnt_id}/{offer_no}', [QuestionManagementFESTController::class, 'generate_qbank_quiz_sa'])->name('qbank_exam_generate_qbank_quiz_sa');
        Route::post('/qbank/assigned/courses/save-answer', [QuestionManagementFESTController::class, 'qbank_quiz_sa_saveAnswer'])->name('qbank_exam_attempt_save_answer');
        Route::get('/qbank/assigned/courses/report/quiz/{quiz_id}', [QuestionManagementFESTController::class, 'qbank_quiz_sa_generate_detailed_report'])->name('qbank_exam_qbank_quiz_sa_generate_detailed_report_sa');

        // =========================================== SA Kyob Replica Exam work  end =====================================

        //Questions Route
        Route::get('/questions/list', [QuestionManagementController::class, 'index'])->name('questions-index');
        Route::get('/question/create', [QuestionManagementController::class, 'create'])->name('questions-create');
        Route::post('/create/question/post', [QuestionManagementController::class, 'store'])->name('questions-create-post');
        Route::get('/question/edit/{id}', [QuestionManagementController::class, 'edit'])->name('questions-edit');
        Route::post('/question/update/{id}', [QuestionManagementController::class, 'update'])->name('questions-edit-post');
        Route::get('/question/delete/{id}', [QuestionManagementController::class, 'delete'])->name('question-delete');
        Route::get('import/questions', [QuestionManagementController::class, 'importQuestions'])->name('import-questions');
        Route::post('import/questions/post', [QuestionManagementController::class, 'importQuestionsPost'])->name('import-questions-post');


        //Review Question Route
        Route::get('review/questions', [QuestionManagementController::class, 'reviewQuestions'])->name('review-questions');
        Route::get('review/question/edit/{id}', [QuestionManagementController::class, 'reviewEdit'])->name('review-questions-edit');
        Route::post('review/question/update/{id}', [QuestionManagementController::class, 'reviewUpdate'])->name('review-questions-edit-post');


        //Paper Routes
        Route::get('/papers/list', [PaperManagementController::class, 'index'])->name('paper-index');
        Route::get('/paper/create', [PaperManagementController::class, 'create'])->name('paper-create');
        Route::post('/paper/create/post', [PaperManagementController::class, 'store'])->name('paper-create-post');
        Route::get('/papers/download/{id}', [PaperManagementController::class, 'paperDownload'])->name('paper-download');


        //Q-bank Result Module
        Route::get('/qbank/upload/result', [ResultManagementController::class, 'importMarks'])->name('q-bank-upload-result');
        Route::get('/qbank/view/students/result/marks', [ResultManagementController::class, 'ViewImportMarks'])->name('q-bank-students-result-veiw');
        Route::get('/qbank/get/students-by-offerNo', [ResultManagementController::class, 'getStudentsbyOfferNo'])->name('getStudentsbyOfferNo');
        Route::post('/qbank/upload/result/post', [ResultManagementController::class, 'importMarksPost'])->name('q-bank-upload-result-post');
        Route::post('/qbank/getSubSubjectbyCourseId/post', [ResultManagementController::class, 'getSubSubjectbyCourseId'])->name('getSubSubjectbyCourseId');
        Route::get('/qbank/result', [ResultManagementController::class, 'index'])->name('q-bank-result');
        Route::get('/qbank/subjects/result', [ResultManagementController::class, 'subject_result'])->name('q-bank-result-subject');
        // teacher upload ospe marks route
        Route::post('/qbank/result/store', [ResultManagementController::class, 'storeOrUpdate'])->name('q-bank-result-store');
        Route::post('/qbank/exam/dept/result/store', [ResultManagementController::class, 'examDeptStoreOrUpdate'])->name('q-bank-exam-dep-result-store');
        Route::post('/qbank/rejection/result/qbank/marks', [ResultManagementController::class, 'rejectionsResultQbankMarks'])->name('q-bank-rejection-result-qbank-marks');
        Route::post('/qbank/approval/result/qbank/marks', [ResultManagementController::class, 'approvalsResultQbankMarks'])->name('q-bank-approval-result-qbank-marks');


        //Ajax Request
        Route::post('/get/modules', [QuestionManagementController::class, 'getModules'])->name('getModules');
        Route::post('/get/subjects', [QuestionManagementController::class, 'getSubjects'])->name('getSubjects');
        Route::post('/fetch/sub/subjects', [ModuleManagementController::class, 'fetchSubSubjects'])->name('fetch-sub-subjects');
        Route::post('/get/subject', [QuestionManagementController::class, 'getSubject'])->name('getSubject');
        //  sa


        // routes/web.php
        Route::post('/questions-multiple-archive', [QuestionManagementController::class, 'questionMultipleArchive'])->name('questions-multiple-archive');

        // =============== question duplication =================
        Route::get('/questions-duplication/faculty-list', [QuestionManagementController::class, 'getFaculty'])->name('question-duplication-faculty-list');
        Route::get('/questions-duplication/question-list-employee-by-id/{id}', [QuestionManagementController::class, 'questionListEmployeeById'])->name('question-duplication-list-employee-by-id');
        Route::post('/question-duplication-updateStatus', [QuestionManagementController::class, 'questionDuplicationUpdateStatus'])->name('question-duplication-updateStatus');
        Route::get('/dulicationAndUniqueUpdate', [QuestionManagementController::class, 'dulicationAndUniqueUpdate'])->name('dulicationAndUniqueUpdate');
        Route::get('/dulicationAndUniqueScanQuestion', [QuestionManagementController::class, 'dulicationAndUniqueScanQuestion'])->name('dulicationAndUniqueScanQuestion');
        Route::post('/duplicate-questions-multiple-archive', [QuestionManagementController::class, 'duplicateQuestionmultipleArchive'])->name('duplicate-questions-multiple-archive');
        // =============== upload teacher question  =================
        Route::get('/q-bank/offer-no/list', [QuestionManagementController::class, 'qbank_offerno_list'])->name('qbank_offerno_list');
        Route::get('/q-bank/offer-no/create/{offer_no}', [QuestionManagementController::class, 'qbank_offerno_list_create'])->name('qbank_offerno_list_create');
        Route::post('/q-bank/offer-no/create/post', [QuestionManagementController::class, 'qbank_offerno_list_post'])->name('qbank_offerno_list_post');
        Route::post('/q-bank/offer-no/get/subjects/', [QuestionManagementController::class, 'getSubjectsbyOfferno'])->name('getSubjectsbyOfferno');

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
        Route::get('/accounts/heirarchy', [superadminController::class, 'heirarchy'])->name('heirarchy');
        Route::get('/logs', [superadminController::class, 'logs'])->name('logs');

        Route::post('/hierachy/get', [superadminController::class, 'heirarchyGet'])->name('heirarchyGet');
        // Route::post('/hierachy/get', [superadminController::class, 'heirarchyGet'])->name('heirarchyGet');
        Route::post('/hierachy/update', [superadminController::class, 'heirarchyUpdate'])->name('heirarchyUpdate');


        //Admin PROCUREMENT Assign Quota
        Route::get('/indent/quota/list', 'ProcurementQuotaController@indentQuotaDept')->name('indent-quota-dept');
        Route::get('/indent/quota/list/add', 'ProcurementQuotaController@create')->name('indent-quota-create');
        Route::get('/indent/getProducts', 'ProcurementQuotaController@getProducts')->name('getProducts');
        Route::post('/indent/quota/store', 'ProcurementQuotaController@store')->name('indent-quota-store');
        Route::get('/indent/quota/view/{id}', 'ProcurementQuotaController@view')->name('indent-quota-view');
        Route::get('/indent/quota/edit/{id}', 'ProcurementQuotaController@edit')->name('indent-quota-edit');
        Route::post('/indent/quota/update', 'ProcurementQuotaController@update')->name('indent-quota-update');


        // Purchase Request route
        Route::get('/purchase/request/list', [PurchaseRequestController::class, 'index'])->name('pur_req_list');
        Route::post('/purchase/req/generate', [PurchaseRequestController::class, 'store'])->name('pur_req_store');
        Route::get('/purchase/request/edit/{id}', [PurchaseRequestController::class, 'edit'])->name('pur_req_edit');
        Route::post('/purchase/request/notes/', [PurchaseRequestController::class, 'noteStore'])->name('noteStore');
        Route::post('/purchase/request/dean/recom', [PurchaseRequestController::class, 'deanRecom'])->name('deanRecom');
        Route::post('/purchase/request/purchase/committee/approval', [PurchaseRequestController::class, 'pcApproval'])->name('pcApproval');
        Route::post('/purchase/request/finance/approval', [PurchaseRequestController::class, 'finApproval'])->name('finApproval');
        Route::post('/purchase/request/purchase/approve', [PurchaseRequestController::class, 'purchaseApprove'])->name('purchaseApprove');
        Route::post('/purchase/request/admin/approve', [PurchaseRequestController::class, 'adminApprove'])->name('adminApprove');


        //User PROCUREMENT
        Route::get('/user/indent/list', 'ProcurementUser\ProcurementUserController@indentList')->name('indent-list-user');
        Route::get('/user/indent/list/{id}', 'ProcurementUser\ProcurementUserController@getAssignedQuota')->name('indent-assign-quota');
        //    Route::get('/user/indent/print/{id}', 'ProcurementController@printPdf')->name('indent.print');
        Route::get('/user/indent/form', 'ProcurementUser\ProcurementUserController@indentFormView')->name('indent-user-form-view');
        Route::post('/user/indent/store', 'ProcurementUser\ProcurementUserController@store')->name('indentuser.store');
        Route::get('/user/indent/form/edit/{id}', 'ProcurementUser\ProcurementUserController@editIndentFormView')->name('indent-user-form-edit');


        //Vendor Registration
        Route::get('/vendors/list', [VendorController::class, 'index'])->name('vendors-list');
        Route::get('/vendors/create', [VendorController::class, 'create'])->name('vendor-create');
        Route::post('/vendors/store', [VendorController::class, 'store'])->name('vendor-store');
        Route::post('/vendors/edit/{id}', [VendorController::class, 'edit'])->name('vendor-edit');


        //WAREHOUSE PRODUCT
        Route::get('/product/list', 'WearhouseProductsController@productList')->name('ad-product-list');
        Route::get('/add/product/', 'WearhouseProductsController@addProductFormView')->name('ad-add-new-product');
        Route::post('/product/store', 'WearhouseProductsController@store')->name('product.store');
        Route::get('/product/edit', 'WearhouseProductsController@edit')->name('edit-product');
        Route::match(['put', 'patch'], '/product/{product}', 'WearhouseProductsController@update')->name('product.update');
        Route::post('/product/stock/add', 'WearhouseProductsController@product_stock_add')->name('ad-product-stock');


        //WAREHOUSE VENDOR
        Route::get('/vendor/list', 'WebWarehouseAddProductVendorController@index')->name('vendor-list');
        Route::get('/add/vendor/', 'WebWarehouseAddProductVendorController@create')->name('ad-add-new-vendor');
        Route::post('/vendor/store', 'WebWarehouseAddProductVendorController@store')->name('vendor.store');
        Route::get('/vendor/edit', 'WebWarehouseAddProductVendorController@edit')->name('edit-vendor');
        Route::match(['put', 'patch'], '/vendor/{product}', 'WebWarehouseAddProductVendorController@update')->name('vendor.update');


        //WAREHOUSE unit
        Route::get('/unit/list', 'WebWarehouseAddProductUnitController@index')->name('unit-list');
        Route::get('/add/unit/', 'WebWarehouseAddProductUnitController@create')->name('ad-add-new-unit');
        Route::post('/unit/store', 'WebWarehouseAddProductUnitController@store')->name('unit.store');
        Route::get('/unit/edit', 'WebWarehouseAddProductUnitController@edit')->name('edit-unit');
        Route::match(['put', 'patch'], '/unit/{unit}', 'WebWarehouseAddProductUnitController@update')->name('unit.update');


        //Ajax request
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
        Route::post('/get/emp/city', 'EmpDashboardController@getEmpCity')->name('get_emp_city');
        Route::post('/update/emp/leave/status', 'HodTeamLeavesController@hodTeamLeaveStatusUpdate')->name('update_emp_leave_status');
        Route::post('/update/emp/leave/status/ajax', 'HodTeamLeavesController@hodTeamLeaveStatusUpdateAjax')->name('update_emp_leave_status_ajax');
        Route::post('/update/emp/self/leave/status/ajax', 'HodTeamLeavesController@hodTeamSelfLeaveStatusUpdateAjax')->name('update_emp_self_leave_status_ajax');
        Route::post('/add/emp/hierarchy/row', 'HrHierarchyController@hrHierarchyAddEmpHierarchyRow')->name('add-emp-hierarchy-row');
        Route::post('/get/emp/hierarchy', 'HrHierarchyController@hrHierarchyGetEmpHierarchy')->name('get-emp-hierarchy');
        Route::post('/get/dept/emp', 'HrHierarchyController@hrHierarchyGetDeptEmp')->name('get-dept-emp');
        Route::post('/delete/allowance', 'EmpDashboardController@deleteEmpAllowance')->name('delete-allowance');
        Route::post('/add/emp/deduction', 'EmpDashboardController@addEmpDeduction')->name('add_emp_deduction');
        Route::post('/delete/deduction', 'EmpDashboardController@deleteEmpDeduction')->name('delete-deduction');
        Route::post('/add/result/hierarchy/row', 'HrHierarchyController@addResultHierarchyRow')->name('add-result-hierarchy-row');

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

        Route::get('/emp/official/leaves/allowed', 'HodTeamLeavesController@EmpOfficialLeavesAllowed')->name('hod-emp-official-leaves-allowed');
        Route::post('/emp/official/leaves/allowed/submit', 'HodTeamLeavesController@empOfficialLeavesSubmit')->name('hod-emp-official-leaves-submit');

        Route::post('/delete/other/designation', 'EmpDashboardController@deleteEmpOtherDesignation')->name('delete-other-designation');

        Route::post('/update/emp/vaccine', 'EmpDashboardController@updateEmpVaccine')->name('update_emp_vaccine');

        Route::post('/upload/emp/profile/image', 'EmpDashboardController@uploadEmpProfileImage')->name('upload-emp-profile-image');
        Route::post('/upload/emp/profile/document', 'EmpDashboardController@uploadEmpProfileDocument')->name('upload-emp-profile-document');




        //**************************************HOD ALL ROUTES START**************************************
        Route::get('/hod/team/list', 'HodTeamController@hodTeamList')->name('hod-team');
        Route::get('/hod/team/leaves', 'HodTeamLeavesController@hodTeamLeaveList')->name('hod-team-leaves');
        Route::get('/hod/team/approved/leaves', 'HodTeamLeavesController@hodTeamApprovedLeaveList')->name('hod-team-approved-leaves');
        Route::get('/hod/team/rejected/leaves', 'HodTeamLeavesController@hodTeamRejectedLeaveList')->name('hod-team-rejected-leaves');
        Route::get('/hod/team/leaves/status/update', 'HodTeamLeavesController@hodTeamLeaveStatusUpdate')->name('hod-team-leaves-status-update');

        Route::get('/submitted/exam', 'SubmittedExamController@examList')->name('exam-list');
        Route::get('/submitted/exam/approved/list', 'SubmittedExamController@examApprovedList')->name('exam-approved-list');
        Route::get('/print/non/obe/sheet/result/approval/{offer_no}/{course_id}/{offer_type}', 'SubmittedExamController@printNonObeSheetResultApproval')->name('print-non-obe-sheet-result-approval');

        Route::post('/hod/approve/all/leaves', 'HodTeamLeavesController@hodApproveAllLeaves')->name('hod-team-approved-all-leaves');

        //*************************************HOD END**************************************

        //**************************************SYSTEM DEPARTMENT**************************************
        Route::get('/emp/num/list', 'SystemDeptController@empNumList')->name('emp-num-list');
        Route::get('/student/num/list', 'SystemDeptController@studentNumList')->name('student-num-list');

        //EMPLOYEE PASSWORD RESET

        //    Route::get('/password/update/student', 'SystemDeptController@passwordUpdateStudent')->name('password-update-student');
        //    Route::Post('/std/pwd/search', 'SystemDeptController@stdSearchPost')->name('std-emp-search');
        //    Route::Post('/password/update/student', 'SystemDeptController@passwordUpdateStudents')->name('passwordUpdateStudents');
        //    Route::Post('/emp/search', 'SystemDeptController@empSearchPost')->name('emp-search');
        //    Route::Post('/password/update/others', 'SystemDeptController@passwordUpdateOthers')->name('password-update-others');
        //    Route::get('/password/update/others', 'SystemDeptController@passwordUpdateOtherr')->name('password-update-other');
        //    Route::get('/password/update/others', 'SystemDeptController@passwordUpdateOther');


        //EMPLOYEE PASSWORD UPDATE
        Route::get('/password/update/student', 'SystemDeptController@passwordUpdateStudent')->name('password-update-student');
        Route::Post('/std/pwd/search', 'SystemDeptController@stdSearchPost')->name('std-emp-search');
        Route::Post('/password/update/student', 'SystemDeptController@passwordUpdateStudents')->name('passwordUpdateStudents');
        Route::Post('/emp/search', 'SystemDeptController@empSearchPost')->name('emp-search');
        Route::Post('/password/update/other', 'SystemDeptController@passwordUpdateOther')->name('password-update-others');
        Route::get('/password/update/others', 'SystemDeptController@passwordUpdateOtherr')->name('password-update-other');
        Route::post('/otp/by/pass/post', 'SystemDeptController@otpByPassPost')->name('otp-by-pass-post');


        //SEARCH EMP PROFILE
        Route::get('/search/emp/profile', 'ProfileController@searchEmpProfile')->name('search-emp-profile');
        Route::post('/fetch/emp/profile', 'ProfileController@fetchEmpProfile')->name('fetch-emp-profile');


        //Wifi Registration
        Route::get('/wifi/registration', 'WifiRegistrationController@WifiView')->name('wifi-registration');
        Route::post('/wifi/registration/post', 'WifiRegistrationController@WifiPost')->name('wifi.reg.post');


        //Ajax
        Route::get('/delete/selected/rows', 'WifiRegistrationController@deleteSelectedRows')->name('delete.selected.rows');
        Route::post('/check/duplicate/mac', 'WifiRegistrationController@checkDuplicateMac')->name('check.duplicate.mac');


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

        Route::post('/update/submitted/exam/status', 'SubmittedExamController@examStatusUpdate')->name('update_submitted_exam_status');
        //Route::post('/update/emp/leave/status/ajax', 'HodTeamLeavesController@hodTeamLeaveStatusUpdateAjax')->name('update_emp_leave_status_ajax');


        //**************************************SYSTEM DEPARTMENT END**************************************

        //EMPLOYEE CREATION
        Route::get('/create/employee', 'EmpDashboardController@createEmp')->name('create-employee');
        Route::post('/getProjectAndFaculty', 'EmpDashboardController@getProjectAndFaculty')->name('getProjectAndFaculty');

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


        Route::get('/employee/appraisal/hrlisting', 'HrAppraisalController@hrAppraisalListing')->name('employee-hr-appraisal-listing');
        Route::get('/employee/appraisal/level1/evaluation/print/{id}', 'HrAppraisalController@Level1_EvaluationPrint')->name('hr-appraisal-level1-evaluation-print');
        Route::get('/employee/appraisal/level2/evaluation/print/{id}', 'HrAppraisalController@Level2_EvaluationPrint')->name('hr-appraisal-level2-evaluation-print');
        //    *********************APPRAISAL-NON-TEACHING STAFF*******************************************************
        Route::get('/employee/appraisal', 'HrAppraisalController@hrAppraisal')->name('employee-appraisal');
        Route::post('/employee/appraisal/post', 'HrAppraisalController@hrAppraisalPost')->name('employee-appraisal-post');
        Route::get('/appraisal/list', 'HrAppraisalController@Appraisal_Filled_List')->name('appraisal-filled-list');
        Route::get('/appraisal/list/level2', 'HrAppraisalController@level2AppraisalList')->name('level2-appraisal-filled-list');
        Route::get('/hod/team/appraisal/list', 'HrAppraisalController@hodteamAppraisalList')->name('hod-team-appraisal-list');
        Route::get('/hod/appraisal/{id}', 'HrAppraisalController@hodAppraisal')->name('hod-appraisal');
        Route::post('/hod/appraisal/post', 'HrAppraisalController@hodAppraisalPost')->name('hod-appraisal-post');
        Route::get('/next/superior', 'HrAppraisalController@superiorRatings')->name('next-superior');
        Route::get('/employee/appraisal/print/{id}', 'HrAppraisalController@AppraisalPrint')->name('appraisal-print');
        Route::get('/employee/teaching/appraisal/print/{id}', 'HrAppraisalController@AppraisalTeachingPrint')->name('appraisal-teaching-print');

        //     **********************************TEACHING STAFF*************************************************************************
        Route::get('/instructions/filling/par', 'HrAppraisalController@instructionsFillingPar')->name('employee-appraisal-teaching');
        Route::post('/employee/teaching/appraisal/post', 'HrAppraisalController@hrTeachingAppraisalPost')->name('employee-teaching-appraisal-post');
        Route::get('/employee/appraisal/review/{id}', 'HrAppraisalController@AppraisalReview')->name('employee-appraisal-review');
        Route::post('/employee/appraisal/review/post', 'HrAppraisalController@level2AppraisalPost')->name('employee-appraisal-review-post');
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
        Route::get('/attendance/sheet/hamdard/college/pdf', 'HrReportsController@hamdardcollegePdf')->name('hamdard-college-pdf');
        Route::get('/attendance/sheet/naimat/begum/pdf', 'HrReportsController@naimatBegumPdf')->name('naimat-begum-pdf');
        Route::get('/attendance/sheet/taj/pdf', 'HrReportsController@tajPdf')->name('taj-pdf');
        Route::get('/attendance/sheet/college', 'HrReportsController@college_attendance')->name('college-att');
        Route::post('/attendance/sheet/college/pdf', 'HrReportsController@college_attendance_Pdf')->name('college-att-pdf');
        Route::get('/attendance/sheet/dailywages', 'HrReportsController@dailyWages')->name('daily-wages');
        Route::post('/attendance/sheet/dailywages/pdf', 'HrReportsController@dailyWagesPdf')->name('daily-wages-pdf');


        //*******************EMPLOYEE Course Request******************************************************
        Route::get('/emp/course/request/listing', 'EmpDashboardController@courseRequestListing')->name('emp-course-request-listing');
        Route::get('/emp/course/request/pdf', 'EmpDashboardController@courseRequestPDF')->name('emp-course-request-pdf');
        Route::get('/emp/course/request', 'EmpDashboardController@courseRequest')->name('emp-course-request');
        Route::post('/emp/course/request/submit', 'EmpDashboardController@courseRequestSubmit')->name('emp-course-request-submit');
        Route::get('/emp/course/req/list', 'EmpDashboardController@courseReqSelfList')->name('emp-course-req-self-list');
        Route::get('/emp/course/request/approval/listing', 'EmpDashboardController@courseRequestApprovalListing')->name('emp-course-request-approval-listing');
        Route::post('/emp/course/req/post/', 'EmpDashboardController@courseReqPost')->name('emp-course-req-approval-post');


        //    ****************************PAYMENT START**************************************

        Route::get('/payment/success', 'Payment\PaymentsController@success')->name('success');

        //    ****************************PAYMENT END****************************************

        //Route::group(['middleware' =>['web' ,'hr-portal']],function(){
        // Route::group(['middleware' => ['permission:HR & Payroll-list']], function () {


        //HUMAN RESOURCE
        Route::get('/hr/dashboard', 'HrDashboardController@hrDashboard')->name('hr-dashboard');


        //SANDWICH
        Route::get('/sandwich', 'HrDashboardController@sandwich')->name('sandwich');


        //ALL DEPARTMENTS LIST
        Route::get('/hr/all/dept', 'HrAllDepartmentController@hrAllDeptList')->name('hr-dept-list');


        //ALL DEPARTMENTS WISE EMPLOYEES DETAILS
        Route::get('/hr/all/dept/wise/emp', 'HrAllDepartmentController@allEmp')->name('hr-dept-all-emp');


        //LEAVE BALANCE FORM
        Route::get('/hr/all/dept/wise/emp/leaves/{id}', 'HrAllDepartmentController@allEmpLeaves')->name('hr-dept-all-emp-leaves');
        Route::post('/hr/all/dept/wise/emp/leaves/add', 'HrAllDepartmentController@allEmpLeavesSave')->name('hr-dept-all-emp-leaves-save');


        //HR SETTINGS
        //HR DESIGNATIONS
        Route::get('/hr/settings/desig/list', 'HrSettingsController@designationList')->name('hr-settings-list-desig');
        Route::get('/hr/settings/desig/add', 'HrSettingsController@addDesignation')->name('hr-settings-add-desig');
        Route::POST('/hr/settings/desig/add/post', 'HrSettingsController@addDesignationPost')->name('hr-settings-add-desig-post');
        Route::get('/hr/settings/desig/update', 'HrSettingsController@designationEdit')->name('hr-settings-edit-desig');
        Route::POST('/hr/settings/desig/update/post', 'HrSettingsController@designationUpdatePost')->name('hr-settings-update-desig-post');


        //HR BLOOD GROUP
        Route::get('/hr/settings/blood/group/list', 'HrSettingsController@bloodGroupList')->name('hr-settings-list-blood-group');
        Route::get('/hr/settings/blood/group/add', 'HrSettingsController@addBloodGrp')->name('hr-settings-add-blood-grp');
        Route::POST('/hr/settings/add/blood/post', 'HrSettingsController@addBloodGrpPost')->name('hr-settings-add-blood-post');
        Route::get('/hr/settings/blood/update', 'HrSettingsController@bloodEdit')->name('hr-settings-edit-blood');
        Route::POST('/hr/settings/blood/update/post', 'HrSettingsController@bloodUpdatePost')->name('hr-settings-update-blood-post');


        //HR QUALIFICATION
        Route::get('/hr/settings/qualification/list', 'HrSettingsController@qualificationList')->name('hr-settings-list-qualification');
        Route::get('/hr/settings/qualification/add', 'HrSettingsController@addQualification')->name('hr-settings-add-qualification');
        Route::POST('/hr/settings/add/qualification/post', 'HrSettingsController@addqualificationPost')->name('hr-settings-add-qualification-post');
        Route::get('/hr/settings/qualification/update', 'HrSettingsController@qualificationEdit')->name('hr-settings-edit-qualification');
        Route::POST('/hr/settings/update/qualification/post', 'HrSettingsController@updatequalificationPost')->name('hr-settings-update-qualification-post');


        //HR QUALIFICATION SUBJECT
        Route::get('/hr/settings/qualification/subject/list', 'HrSettingsController@qualificationSubjectList')->name('hr-settings-list-qualification-subject');
        Route::get('/hr/settings/qualification/subject/add', 'HrSettingsController@qualificationSubjectAdd')->name('hr-settings-add-qualification-subject');
        Route::POST('/hr/settings/qualification/subject/add/post', 'HrSettingsController@qualificationSubjectAddPost')->name('hr-settings-add-qualification-subject-post');
        Route::get('/hr/settings/qualification/subject/edit', 'HrSettingsController@qualificationSubjectEdit')->name('hr-settings-edit-qualification-subject');
        Route::POST('/hr/settings/qualification/subject/update/post', 'HrSettingsController@qualificationSubjectUpdatePost')->name('hr-settings-update-qualification-subject-post');


        //HR NATIONALITY
        Route::get('/hr/settings/nationality/list', 'HrSettingsController@nationalityList')->name('hr-settings-list-nationality');
        Route::get('/hr/settings/nationality/add', 'HrSettingsController@nationalityAdd')->name('hr-settings-add-nationality');
        Route::POST('/hr/settings/nationality/add/post', 'HrSettingsController@nationalityAddPost')->name('hr-settings-add-nationality-post');


        //HR PROVINCES
        Route::get('/hr/settings/provinces/list', 'HrSettingsController@provincesList')->name('hr-settings-list-provinces');
        Route::get('/hr/settings/provinces/add', 'HrSettingsController@provincesAdd')->name('hr-settings-add-provinces');
        Route::POST('/hr/settings/provinces/add/post', 'HrSettingsController@provincesAddPost')->name('hr-settings-add-provinces-post');
        Route::get('/hr/settings/provinces/edit', 'HrSettingsController@provincesEdit')->name('hr-settings-edit-provinces');
        Route::POST('/hr/settings/update/provinces/post', 'HrSettingsController@updateProvincesPost')->name('hr-settings-update-provinces-post');


        //HR CITIES
        Route::get('/hr/settings/cities/list', 'HrSettingsController@citiesList')->name('hr-settings-list-cities');
        Route::get('/hr/settings/cities/add', 'HrSettingsController@citiesAdd')->name('hr-settings-add-cities');
        Route::POST('/hr/settings/cities/add/post', 'HrSettingsController@citiesAddPost')->name('hr-settings-add-cities-post');
        Route::get('/hr/settings/cities/edit', 'HrSettingsController@citiesEdit')->name('hr-settings-edit-cities');
        Route::POST('/hr/settings/update/provinces/city', 'HrSettingsController@updateCityPost')->name('hr-settings-update-city-post');


        //HR EMPLOYEE MANAGEMENT
        //HR EMP JOB OFFER
        Route::get('/hr/emp/activenonactive/list', 'HrEmployeeManagementController@active_nonactive_emp_list')->name('hr-emp-active-nonactive-emp-list');
        Route::get('/hr/emp/activenonactive/get/dept/projectid', 'HrEmployeeManagementController@get_dept_by_projectid')->name('hr-emp-active-nonactive-emp-getdeptbyprojectid');
        Route::get('/hr/emp/activenonactive/get/filter/emp/list', 'HrEmployeeManagementController@get_filter_emp_list')->name('hr-emp-get-filter-emp-list');


        //EMPLOYEE ACCESS IN MULTIPLE CAMPUS
        Route::get('/hr/multiple/employee', 'HrEmployeeManagementController@employeeMutipleCampus')->name('hr-multiple-employee');
        Route::get('/hr/multiple/employee/list', 'HrEmployeeManagementController@getEmpMultipleCampus')->name('hr-multiple-employee-list');
        Route::post('/hr/multiple/employee/store', 'HrEmployeeManagementController@storeMultipleemployee')->name('hr-multiple-employee-store');
        Route::get('/hr/multiple/employee/faculty', 'HrEmployeeManagementController@employeeMutipleFaculty')->name('hr-multiple-employee-faculty');
        Route::get('/hr/multiple/employee/faculty/list', 'HrEmployeeManagementController@getEmpMultipleCampusFaculty')->name('hr-multiple-employee-faculty-list');
        Route::post('/hr/multiple/employee/faculty/store', 'HrEmployeeManagementController@storeMultipleemployeeFaculty')->name('hr-multiple-employee-faculty-store');
        Route::delete('/programs/{emp_id}/{project_id}', 'HrEmployeeManagementController@destroy')->name('hrmultipleemployeefaculty.destroy');
        Route::delete('/programs/faculty/{emp_id}/{faculty_id}', 'HrEmployeeManagementController@destroy_2')->name('hrmultipleemployeefaculty_2.destroy_2');


        //EMP NAME TITLES
        Route::get('/hr/emp/management/title/list', 'HrEmployeeManagementController@titleList')->name('hr-emp-management-title-list');
        Route::get('/hr/emp/management/title/add', 'HrEmployeeManagementController@titleAdd')->name('hr-emp-management-title-add');
        Route::POST('/hr/emp/management/title/add/post', 'HrEmployeeManagementController@titleAddPost')->name('hr-emp-management-title-add-post');
        Route::get('/hr/emp/management/title/edit', 'HrEmployeeManagementController@titleEdit')->name('hr-emp-management-title-edit');
        Route::POST('/hr/emp/management/title/update/post', 'HrEmployeeManagementController@titleUpdatePost')->name('hr-emp-management-title-update-post');


        //HR EMP JOB OFFER
        Route::get('/hr/emp/job/offer/list', 'HrEmployeeManagementController@jobOfferList')->name('hr-emp-job-offer-list');
        Route::get('/hr/emp/job/offer/add', 'HrEmployeeManagementController@jobOfferAdd')->name('hr-emp-job-offer-add');

        //HR EMP APPOINTMENT TITLES
        Route::get('/hr/emp/management/appointment/list', 'HrEmployeeManagementController@appointmentList')->name('hr-emp-management-appointment-list');

        //HR NOTIFICATIONS
        //HEADLINE
        Route::get('/hr/headline/list', 'HrNotificationsController@hrHeadlineList')->name('hr-headline-list');
        Route::get('/hr/headline/add', 'HrNotificationsController@hrHeadlineAdd')->name('hr-headline-add');
        Route::post('/hr/headline/add/post', 'HrNotificationsController@hrHeadlineAddPost')->name('hr-headline-add-post');
        Route::get('/hr/headline/active', 'HrNotificationsController@hrHeadlineActive')->name('hr-headline-active');
        Route::get('/hr/headline/not/active', 'HrNotificationsController@hrHeadlineNotActive')->name('hr-headline-not-active');


        //HR PUSH NOTIFICATIONS
        Route::get('/hr/notification/list', 'HrNotificationsController@hrNotificationList')->name('hr-notification-list');
        Route::get('/hr/notification/add', 'HrNotificationsController@hrNotificationAdd')->name('hr-notification-add');
        Route::post('/hr/notification/add/post', 'HrNotificationsController@hrNotificationAddPost')->name('hr-notification-add-post');


        //AJAX
        Route::get('/notification', 'HrNotificationsController@notificationsAjax')->name('notification');
        Route::get('/all/notification', 'HrNotificationsController@allNotifications')->name('all-notification');


        //NOTIFICATION MODAL
        Route::post('/accept/notification', 'HrNotificationsController@acceptNotification')->name('accept_notification');


        //HR SUMMER VACATION
        Route::get('/hr/sv/list', 'SummerVacationController@svList')->name('hr-sv-list');
        Route::get('/hr/sv/create', 'SummerVacationController@svCreate')->name('hr-sv-create');
        Route::post('/hr/sv/save', 'SummerVacationController@svSave')->name('hr-sv-save');

        //GRAPHS
        //GENDER WISE DETAILS
        Route::get('/hr/gender/wise/details', 'HrDashboardController@genderWise')->name('hr-gender-wise');


        //RELIGION WISE EMPLOYEES
        Route::get('/hr/religion/wise/details', 'HrDashboardController@religionWise')->name('hr-religion-wise');


        //VACCINE STATUS
        Route::get('/hr/vaccine/status', 'HrDashboardController@vaccineStatusWise')->name('hr-vaccine-status-wise');

        //CAMPUS HUMAN RESOURCE


        //CAMPUS Dashboard
        Route::get('/hr/campus', 'HrCampusDashboardController@hrChampusDashboard')->name('hr-champus-dashboard');

        //Graphs


        //CAMPUS GENDER WISE DETAILS
        Route::get('/hr/campus/gender/wise/details', 'HrCampusDashboardController@genderWise')->name('hr-campus-gender-wise');


        //CAMPUS RELIGION WISE EMPLOYEES
        Route::get('/hr/campus/religion/wise/details', 'HrCampusDashboardController@religionWise')->name('hr-campus-religion-wise');


        //CAMPUS VACCINE
        Route::get('/hr/campus/vaccine/emp/details', 'HrCampusDashboardController@vaccineStatus')->name('hr-campus-vaccine-status');


        //CAMPUS WISE LEFT EMP
        Route::get('/hr/campus/emp/join/details', 'HrCampusDashboardController@joinEmpDetails')->name('hr-campus-emp-join');


        //EMPLOYEE CREATION
        Route::get('/create/employee', 'EmpDashboardController@createEmp')->name('create-employee');
        Route::post('/save/employee', 'EmpDashboardController@saveEmp')->name('save-emp');
        Route::get('/edit/employee/{id}', 'EmpDashboardController@editEmp')->name('edit-emp');
        Route::post('/update/employee', 'EmpDashboardController@updateEmp')->name('update-emp');
        Route::post('/search/employee', 'EmpDashboardController@searchEmp')->name('search-emp');
        Route::post('/print/employee', 'EmpDashboardController@tcEmpProfile')->name('print-emp');
        Route::get('/employee/contract/expire', 'EmpDashboardController@empContractExpire')->name('emp-contract-expire');
        Route::get('/employee/cnic/expire', 'EmpDashboardController@empCnicExpire')->name('emp-cnic-expire');
        //Route::get('/autocomplete/search', 'EmpDashboardController@autocompleteSearch')->name('search-emp');


        //HR ALL LEAVES LIST
        Route::get('/hr/all/emp/leaves', 'HrAllLeavesController@hrAllEmpLeaves')->name('hr-all-emp-leaves');
        Route::get('/hr/emp/leaves/all', 'HrAllLeavesController@hrAllEmpLeaveslisting')->name('hr-emp-leaves-all');


        //HR ALL EMP DATA
        Route::get('/hr/all/emp/data', 'HrAllLeavesController@hrAllData')->name('hr-all-emp-data');


        //LEAVE BALANCE ADJUSTMENT
        Route::get('/hr/leave/adjustment', 'HrAllLeavesController@hrLeaveAdjustment')->name('hr-leave-adjustment');


        //HR HOLIDAYS
        Route::get('/hr/holidays/list', 'HrHolidaysController@hrHolidaysList')->name('hr-holidays-list');
        Route::get('/hr/holidays/add', 'HrHolidaysController@hrHolidaysAdd')->name('hr-holiday-add');
        Route::POST('/hr/holidays/add/post', 'HrHolidaysController@hrHolidaysAddPost')->name('hr-holiday-add-post');
        Route::get('/hr/holidays/edit', 'HrHolidaysController@hrHolidaysEdit')->name('hr-holiday-edit');
        Route::post('/hr/holidays/edit/post', 'HrHolidaysController@hrHolidaysEditPost')->name('hr-holiday-edit-post');


        //HR EMP HIERARCHY
        Route::get('/hr/emp/hierarchy/list', 'HrHierarchyController@hrEmpHierarchyList')->name('hr-emp-hierarchy-list');
        Route::get('/hr/emp/hierarchy', 'HrHierarchyController@hrEmpHierarchy')->name('hr-emp-hierarchy');
        Route::get('/hr/emp/level', 'HrHierarchyController@hrEmpLevel')->name('hr-emp-level');
        Route::post('/hr/emp/hierarchy/create', 'HrHierarchyController@hrEmpHierarchyCreate')->name('hr-emp-hierarchy-create');
        Route::get('/hr/emp/hierarchy/edit/{id}', 'HrHierarchyController@hrEmpHierarchyEdit')->name('hr-emp-hierarchy-edit');
        Route::post('/hr/emp/hierarchy/update', 'HrHierarchyController@hrEmpHierarchyUpdate')->name('hr-emp-hierarchy-update');
        Route::post('/hr/emp/level/update', 'HrHierarchyController@hrEmpLevelUpdate')->name('hr-emp-level-update');


        // HR REPORTS
        Route::any('/summarized/report', 'HrReportsController@/acc/financial-reporting/balance-sheet/summarized-notes/report')->name('summarized-report');
        Route::get('/individual/report', 'HrReportsController@individualReport')->name('individual-report');
        Route::post('/individual/attendance/search/{id}', 'HrReportsController@individualAttendanceSearch')->name('search-individual-attendance');
        Route::any('/sandwich/report', 'SandwichController@sandwichReport')->name('sandwich-report');
        Route::any('/sandwich/report/project/wise', 'SandwichController@sandwichReportProjectWise')->name('sandwich-report-project-wise');
        Route::any('/individual/leaves', 'HrReportsController@individualLeaves')->name('individual-leaves');
        Route::any('/individual/leaves/{id}/{year}', 'HrReportsController@individualLeavesDetail')->name('individual-leave-detail');
        Route::any('/summarized/report/project/wise', 'HrReportsController@summarizedReportOnlyProject')->name('summarized-report-project-wise');
        Route::get('/change/individual/emp/attendance', 'HrReportsController@changeIndividualEmpAtt')->name('change-individual-emp-att');
        Route::post('/change/individual/emp/attendance/post', 'HrReportsController@changeIndividualEmpAttPost')->name('change-individual-emp-att-post');
        Route::post('/change/individual/emp/attendance/update/post', 'HrReportsController@changeIndividualEmpAttUpdatePost')->name('change-individual-emp-att-update-post');
        Route::any('/summarized/report/type/wise', 'HrReportsController@summarizedReportOnlyType')->name('summarized-report-type-wise');
        Route::any('/summarized/report/att/exemption', 'HrReportsController@summarizedReportOnlyAttExemption')->name('summarized-report-att-exemption');

        Route::any('/summarized/report/only/absent', 'HrReportsController@summarizedReportOnlyAbsent')->name('summarized-report-only-absent');
        Route::any('/summarized/report/only/absentAjax', 'HrReportsController@summarizedReportOnlyAbsentAjax')->name('summarized-report-only-absent-ajax');

        Route::get('/emp/leave/balance/request', 'HrReportsController@empLeaveBalanceRequest')->name('emp-leave-balance-request');
        Route::get('/emp/leave/balance', 'HrReportsController@empLeaveBalance')->name('emp-leave-balance');


        Route::get('/individual/time/report', 'HrReportsController@individualTimeReport')->name('individual-time-report');
        Route::post('/individual/attendance/time/search', 'HrReportsController@individualAttendanceTimeSearch')->name('search-individual-attendance-time');


        Route::get('/time/report', 'HrReportsController@timeReport')->name('time-report');
        Route::post('/time/search', 'HrReportsController@timeSearch')->name('search-time');

        Route::any('/posted/data/project/wise', 'HrReportsController@postedDataProjectWise')->name('posted-data-project-wise');
        Route::any('/get/posted/data/project/wise', 'HrReportsController@getPostedDataProjectWise')->name('get-posted-data-project-wise');
        Route::post('/get/posted/data/project/wise/post', 'HrReportsController@getPostedDataProjectWisePost')->name('get-posted-data-project-wise-post');
        Route::get('/emp/payroll/done/process', 'HrReportsController@emp_payroll_done_process')->name('emp_payroll_done_process');


        Route::get('/post/other/remuneration/form', 'PayrollProcess\PayrollProcessController@postOtherRemunerationForm')->name('post-other-remuneration-form');
        Route::post('/post/other/remuneration/form/post', 'PayrollProcess\PayrollProcessController@postOtherRemunerationFormPost')->name('post-other-remuneration-form-post');
        Route::get('/process_for_increment', 'PayrollProcess\PayrollProcessController@processForIncrement')->name('process-for-increment');
        Route::get('/req/for-payment-of-other-remuneration', 'PayrollProcess\PayrollProcessController@reqForPaymentOfOtherRemuneration')->name('req-for-payment-of-other-remuneration');
        Route::get('/payroll-check', 'PayrollProcess\PayrollProcessController@payrollCheckEdit')->name('payroll-check-edit');
        Route::post('/payroll-check-post', 'PayrollProcess\PayrollProcessController@payrollCheckEditPost')->name('payroll-check-edit-post');
        Route::post('/payroll-check-post-update', 'PayrollProcess\PayrollProcessController@payrollCheckEditPostUpdate')->name('payroll-check-edit-post-update');


        //ADVANCE SALARY
        Route::get('/request/for-loan-salary', 'PayrollProcess\PayrollProcessController@reqForloanSalary')->name('req-for-loan-salary');
        Route::post('/request/for-loan-salary/submit', 'PayrollProcess\PayrollProcessController@reqForloanSalarySubmit')->name('req-for-loan-submit');


        Route::get('/print/payroll/sheet', 'PayrollProcess\PayrollProcessController@printPayrollSheet')->name('print-payroll-sheet');


        // REQUEST LOAN
        // Route::get('/request/for-loan', 'PayrollProcess\PayrollProcessController@reqForLoan')->name('req-for-loan');
        // Route::post('/request/for-loan/submit', 'PayrollProcess\PayrollProcessController@reqForLoanSubmit')->name('req-for-loan-submit');

        // REQUEST FOR SUPP , VISITING
        Route::get('/request/for-supp-payment', 'PayrollProcess\PayrollProcessController@reqForSupp')->name('req-for-supp');
        Route::post('/request/for-supp-payment/submit', 'PayrollProcess\PayrollProcessController@reqForSuppSubmit')->name('req-for-supp-submit');

        //PAYROLL FORMS
        Route::post('/supp/sal/list/ajax', 'PayrollProcess\PayrollProcessController@supp_sal_listAjax')->name('supp_sal_list_ajax');


        Route::get('/supp/sal/form', 'PayrollProcess\PayrollProcessController@supp_sal_form')->name('supp_sal_form');
        Route::post('/supp/sal/form-post', 'PayrollProcess\PayrollProcessController@supp_sal_form_post')->name('supp_sal_form-post');
        Route::post('/supp/sal/form-post-save', 'PayrollProcess\PayrollProcessController@supp_sal_form_postSave')->name('supp_sal_form-postSave');
        //EXCEL UPLOAD SUPPLEMENTRY
        Route::get('/supp/sal/excel/upload', 'PayrollProcess\PayrollProcessController@supp_sal_ExcelUpload')->name('supp_sal_excelupload');
        Route::post('/supp/sal/excel-upload-post', 'PayrollProcess\PayrollProcessController@supp_sal_ExcelUploadPost')->name('supp_sal_excelupload-post');


        Route::get('/emp/leave/insert/form', 'PayrollProcess\PayrollProcessController@emp_leave_insert_form')->name('emp_leave_insert_form');
        Route::post('/emp/leave/insert/form/faculty', 'PayrollProcess\PayrollProcessController@emp_leave_insert_form_faculty')->name('emp-leave-insert-form-faculty');
        Route::post('/emp/leave/insert/form/save', 'PayrollProcess\PayrollProcessController@emp_leave_insert_form_faculty_save')->name('emp-leave-insert-form-faculty-save');


        Route::get('/emp/other/deduction/form', 'PayrollProcess\PayrollProcessController@emp_other_deduction_form')->name('emp_other_deduction_form');
        Route::post('/emp/other/deduction/form/save', 'PayrollProcess\PayrollProcessController@emp_other_deduction_form_save')->name('emp-other-deduction-form-save');

        Route::get('/emp/loan/adjustment/form', 'PayrollProcess\PayrollProcessController@emp_loan_adjustment_form')->name('emp_loan_adjustment_form');
        Route::post('/emp/loan/adjustment/form/save', 'PayrollProcess\PayrollProcessController@emp_loan_adjustment_form_save')->name('emp-loan-adjustment-form-save');


        Route::get('/emp/loan/process', 'PayrollProcess\PayrollProcessController@emp_loan_process')->name('emp-loan-process');


        Route::get('/emp/payroll/information/form', 'PayrollProcess\PayrollProcessController@emp_payroll_information_form')->name('emp_payroll_information_form');

        Route::get('/advance/loan/form', 'PayrollProcess\PayrollProcessController@advance_loan_form')->name('advance_loan_form');


        Route::post('/emp/payroll/information/form/post', 'PayrollProcess\PayrollProcessController@emp_payroll_information_form_post')->name('emp-payroll-information-form-post');


        // REQUEST LOAN PURCHASE ITEMS
        Route::get('/request/for-loan-purchase-items', 'PayrollProcess\PayrollProcessController@reqForLoanPurchaseItems')->name('req-for-loan-purchase-items');


        // REQUEST FOR PROVIDENT FUND LOAN
        Route::get('/request/for-provident-fund-loan', 'PayrollProcess\PayrollProcessController@reqForProvidentFundLoan')->name('req-for-provident-fund-loan');


        //***************PAYROLL REPORTS ********************************
        Route::get('/payroll/all/reports', 'PayrollProcess\PayrollProcessController@payrollAllReports')->name('payroll_all_reports');
        Route::post('/cash/list/report', 'PayrollProcess\PayrollProcessController@cashListReport')->name('cash_list_report');
        Route::post('/cheque/list/report', 'PayrollProcess\PayrollProcessController@chequeListReport')->name('cheque_list_report');
        Route::post('/bank/list/report', 'PayrollProcess\PayrollProcessController@bankListReport')->name('bank_list_report');
        Route::post('/adv-sal/PF/report', 'PayrollProcess\PayrollProcessController@advSalaryPFReport')->name('adv_sal_pf_report');
        Route::post('/adv-sal/guaranter-details/report', 'PayrollProcess\PayrollProcessController@advSalaryGuaranterDetailsReport')->name('adv_sal_guaranter-details_report');
        Route::post('/history/individual/emp', 'PayrollProcess\PayrollProcessController@historyIndividualEmp')->name('history-indiv-emp');
        Route::post('/history-of-salary/individual/emp', 'PayrollProcess\PayrollProcessController@historyOfSalaryIndividualEmp')->name('history-of-salary-indivisual-emp');
        Route::post('detail/grosspay/incomeTax', 'PayrollProcess\PayrollProcessController@detailGrosspayIncomeTax')->name('detail_grosspay_incomeTax');
        Route::post('detail/Emp/Emoluments/IncomeTaxDed', 'PayrollProcess\PayrollProcessController@detailEmpEmolumentsIncomeTaxDed')->name('detail_EmpEmoluments_IncomeTaxDed');
        Route::post('income/Tax/List', 'PayrollProcess\PayrollProcessController@incomeTaxList')->name('incomeTax_List');

        //*************PAYROLL REPORTS ********************************




        Route::get('/all/emp/attendance', 'HrReportsController@allEmpAttendance')->name('all-emp-attendance');
        Route::post('/all/emp/attendance/submit', 'HrReportsController@allEmpAttendanceSubmit')->name('all-emp-attendance-submit');

        //Route::get('/attendance/sheet/naimat/begum','HrReportsController@naimatBegumReport')->name('naimat-begum-report');

        //Waqar Test
        Route::any('/summarized/report/project/wiseAjax', 'HrReportsController@summarizedReportOnlyProjectAjax')->name('summarized-report-project-wise-ajax');
        Route::any('/hr/emp/all/leaves', 'HrAllLeavesController@waqarAllEmpLeaves')->name('all-leaves');
        Route::any('/hr/all/emp/leaves/ajax', 'HrAllLeavesController@waqarAllEmpLeavesAjax')->name('all-leaves-ajax');


        Route::any('/data/process/project/wise', 'HrReportsController@dataProcessProjectWise')->name('data-process-project-wise');


        // });

        /*accounts routes goes here*/
        // Route::group(['middleware' => ['permission:Accounts-list']], function () {

        //EXCEL IMPORT JV


        //EXCEL IMPORT

        Route::get('/importExportView', 'Accounts\ExcelController@importExportView')->name('importExportView');
        Route::post('/importTransection', 'Accounts\ExcelController@import')->name('importTransection');
        Route::get('/export', 'Accounts\ExcelController@export')->name('export');

        //EXCEL TRANSACTION IMPORT PAYROLL JV
        Route::get('/importView', 'Accounts\ExcelController@importView')->name('import-view');
        Route::post('/importTransaction', 'Accounts\ExcelController@importTransaction')->name('import-transaction');
        Route::get('/exportTransaction', 'Accounts\ExcelController@exportTransaction')->name('export-transaction');



        //UMS TAX RECORD EXCEL IMPORT

        Route::get('/umsTaxRecordListing', 'UmsTaxRecordController@umsTaxRecordListing')->name('ums-tax-record-listing');
        Route::get('/importExportTaxView', 'UmsTaxRecordController@importExportTaxView')->name('importExportTaxView');
        Route::post('/importTax', 'UmsTaxRecordController@importTax')->name('import-tax');
        Route::get('/edit/tax/record/{id}', 'UmsTaxRecordController@editTaxRecord')->name('edit-tax-record');
        Route::post('/importTaxUpdate', 'UmsTaxRecordController@importTaxUpdate')->name('import-tax-update');
        Route::get('/view/tax/certificate/{id}', 'UmsTaxRecordController@viewTaxCertificate')->name('view-tax-certificate');
        Route::post('/get/faculty/tax', 'UmsTaxRecordController@getFacultyTax')->name('get-faculty-tax');
        Route::post('/get/department/tax', 'UmsTaxRecordController@getDepartmentTax')->name('get-department-tax');



        Route::get('/chart/of/acc', 'Accounts\ChartofaccController@chartOfAccList')->name('chart-of-acc');

        Route::post('/sub/chart/of/acc', 'Accounts\ChartofaccController@subChartOfAccList')->name('sub-chart-of-acc');
        Route::post('/sub/chart/of/acc/details', 'Accounts\ChartofaccController@subChartOfAccDetails')->name('sub-chart-of-acc-details');

        //MAIN CHART OF ACCOUNT
        Route::get('/add/modify/main/heads', 'Accounts\ChartofaccController@addModifyMainHeads')->name('add-modify-main-heads');
        Route::post('/add/modify/main/heads/post', 'Accounts\ChartofaccController@addModifyMainHeadsPost')->name('add-modify-main-heads-post');

        //SUB CHART OF ACCOUNT
        Route::get('/add/modify/sub/heads', 'Accounts\ChartofaccController@addModifySubHeads')->name('add-modify-sub-heads');
        Route::post('/add/modify/sub/heads/post', 'Accounts\ChartofaccController@addModifySubHeadsPost')->name('add-modify-sub-heads-post');

        //MAP IS BS
        Route::get('/map/is/bs/list', 'Accounts\ChartofaccController@mapIsBsList')->name('map-is-bs');

        //ORGANIZATIONS
        Route::get('/organizations/list', 'Accounts\ChartofaccController@organizationsList')->name('organizations');
        //Route::get('/institute/list', 'Accounts\ChartofaccController@instituteList')->name('institutes');
        //Route::get('/departments/list', 'Accounts\ChartofaccController@deptList')->name('acc-department');
        //OPERATING UNITS / PROJECTS / CAMPUS
        Route::get('/list/operating/units/', 'Accounts\ChartofaccController@ListOperatingUnit')->name('operating-units');
        //FACULTIES
        Route::get('/list/faculty', 'Accounts\ChartofaccController@ListFaculty')->name('list-faculty');
        //ORGANIZATIONS
        Route::get('/organizations/list', 'Accounts\ChartofaccController@organizationsList')->name('organizations');
        Route::get('/add/organization', 'Accounts\ChartofaccController@organizationForm')->name('add-organization');
        Route::post('/save/organization', 'Accounts\ChartofaccController@saveOrganization')->name('save-organization');

        Route::get('/edit/organization/{id}', 'Accounts\ChartofaccController@organizationEditForm')->name('edit-organization');
        Route::post('/update/organization', 'Accounts\ChartofaccController@organizationUpdate')->name('update-organization');

        //INSTITUTE / ChartofaccController -- Dimension
        Route::get('/list/institute', 'Accounts\ChartofaccController@instituteList')->name('institute');
        Route::get('/create/institute/', 'Accounts\ChartofaccController@createInstitute')->name('create-institutes');
        Route::get('/institute/edit', 'Accounts\ChartofaccController@editInstitute')->name('edit-institutes');
        Route::post('/institute/create/post', 'Accounts\ChartofaccController@createInstitutePost')->name('create-institutes-post');
        Route::post('/institute/edit/post', 'Accounts\ChartofaccController@editInstitutePost')->name('edit-institutes-post');


        //INSTITUTE / CompanyController
        Route::get('/list/institutes', 'Accounts\Company\CompanyController@instituteList')->name('institutes');
        Route::get('/institutes/create', 'Accounts\Company\CompanyController@createInstitute')->name('create-institute');
        Route::get('/institutes/edit', 'Accounts\Company\CompanyController@editInstitute')->name('edit-institute');
        Route::post('/institutes/create/post', 'Accounts\Company\CompanyController@createInstitutePost')->name('create-institute-post');
        Route::post('/institutes/edit/post', 'Accounts\Company\CompanyController@editInstitutePost')->name('edit-institute-post');


        //DEPARTMENT / ChartofaccController -- Dimension
        Route::get('/department/list', 'Accounts\ChartofaccController@deptList')->name('acc-department');
        Route::get('/create/department', 'Accounts\ChartofaccController@createDept')->name('department-create');
        Route::get('/edit/department', 'Accounts\ChartofaccController@editDept')->name('edit-department');


        //OPERATING UNITS / PROJECTS / CAMPUS / CompanyController
        Route::get('/list/operating/unit/', 'Accounts\Company\CompanyController@ListOperatingUnit')->name('operating-unit');
        Route::get('/operating/unit/create', 'Accounts\Company\CompanyController@createOperatingUnit')->name('operating-unit-create');
        Route::post('/operating/unit/save', 'Accounts\Company\CompanyController@saveOperatingUnit')->name('operating-unit-save');
        Route::get('/operating/unit/edit/{id}', 'Accounts\Company\CompanyController@editOperatingUnit')->name('operating-unit-edit');
        Route::post('/operating/unit/update', 'Accounts\Company\CompanyController@updateOperatingUnit')->name('operating-unit-update');

        //AJAX
        Route::post('/operating/unit/check/code', 'Accounts\Company\CompanyController@operatingUnitCheckCode')->name('operating-unit-check-code');
        Route::post('/operating/unit/check/name', 'Accounts\Company\CompanyController@operatingUnitCheckName')->name('operating-unit-check-name');

        //OPERATING UNITS / PROJECTS / CAMPUS
        Route::get('/list/ounit/', 'Accounts\ChartofaccController@ListOperatingUnit')->name('operating-units');
        Route::get('/ounit/create', 'Accounts\ChartofaccController@createOperatingUnit')->name('operating-units-create');
        Route::post('/ounit/save', 'Accounts\ChartofaccController@saveOperatingUnit')->name('operating-units-save');
        Route::get('/ounit/edit/{id}', 'Accounts\ChartofaccController@editOperatingUnit')->name('operating-units-edit');
        Route::post('/ounit/update', 'Accounts\ChartofaccController@updateOperatingUnit')->name('operating-units-update');



        //OPERATING UNITS / PROJECTS / CAMPUS -- Dimension
        /*Route::get('/list/dimension/ounit/','Accounts\ChartofaccController@ListOperatingUnit')->name('operating-unit');
    Route::get('/dimension/ounit/create','Accounts\ChartofaccController@createOperatingUnit')->name('operating-unit-create');
    Route::post('/dimension/ounit/save','Accounts\ChartofaccController@saveOperatingUnit')->name('operating-unit-save');
    Route::get('/dimension/ounit/edit/{id}','Accounts\ChartofaccController@editOperatingUnit')->name('operating-unit-edit');
    Route::post('/dimension/ounit/update','Accounts\ChartofaccController@updateOperatingUnit')->name('operating-unit-update');*/


        //Facilities -- Dimension
        Route::get('/list/faculties', 'Accounts\ChartofaccController@ListFaculty')->name('list-faculties');

        Route::get('/create/faculties', 'Accounts\ChartofaccController@createFaculty')->name('create-faculties');
        Route::post('/faculties/create/post', 'Accounts\ChartofaccController@createFacultyPost')->name('create-faculties-post');

        Route::get('/faculties/edit', 'Accounts\ChartofaccController@editFaculty')->name('edit-faculties');
        Route::post('/faculties/edit/post', 'Accounts\ChartofaccController@editFacultyPost')->name('edit-faculties-post');

        //AJAX
        // Route::post('/faculty/check/code','Accounts\ChartofaccController@facultyCheckCode')->name('faculty-check-code');

        //Facilities
        Route::get('/list/faculty', 'Accounts\Company\CompanyController@ListFaculty')->name('list-faculty');

        Route::get('/faculty/create', 'Accounts\Company\CompanyController@createFaculty')->name('create-faculty');
        Route::post('/faculty/create/post', 'Accounts\Company\CompanyController@createFacultyPost')->name('create-faculty-post');

        Route::get('/faculty/edit', 'Accounts\Company\CompanyController@editFaculty')->name('edit-faculty');
        Route::post('/faculty/edit/post', 'Accounts\Company\CompanyController@editFacultyPost')->name('edit-faculty-post');

        //AJAX
        Route::post('/faculty/check/code', 'Accounts\Company\CompanyController@facultyCheckCode')->name('faculty-check-code');
        Route::post('/faculty/check/name', 'Accounts\Company\CompanyController@facultyCheckName')->name('faculty-check-name');

        //Transaction Vouchers
        //University Vehicles
        Route::get('/list/vehicles', 'Accounts\TransactionVouchersController@listVehicles')->name('list-vehicles');
        Route::get('/add/vehicle', 'Accounts\TransactionVouchersController@addVehicle')->name('add-vehicle');
        Route::post('/save/vehicle', 'Accounts\TransactionVouchersController@saveVehicle')->name('save-vehicle');
        Route::get('/add/vehicle/maintenance', 'Accounts\TransactionVouchersController@addVehicleMaintenance')->name('add-vehicle-maintenance');
        Route::post('/save/vehicle/maintenance', 'Accounts\TransactionVouchersController@saveVehicleMaintenance')->name('save-vehicle-maintenance');
        Route::post('/vehicle/maintenance/report', 'Accounts\TransactionVouchersController@vehicleMaintenanceReport')->name('vehicle-maintenance-report');
        Route::post('/vehicle/maintenance/detail/report', 'Accounts\TransactionVouchersController@vehicleMaintenanceDetailReport')->name('vehicle-maintenance-detail-report');

        //Link Payment Voucher to Party JV
        Route::get('/link/payment/voucher', 'Accounts\TransactionVouchersController@linkPaymentVoucher')->name('link-payment-voucher');
        Route::post('/party/list', 'Accounts\TransactionVouchersController@partyList')->name('party-list');

        //Bank Payment Vouchers
        Route::get('/bank/payment/vouchers', 'Accounts\TransactionVouchersController@transactionVouchers')->name('bank_payment_vouchers');

        //JV
        Route::get('/jv/vouchers', 'Accounts\TransactionVouchersController@jvVouchers')->name('jv_vouchers');

        //Company
        Route::get('/company/list', 'Accounts\Company\CompanyController@companyList')->name('company-list');
        Route::get('/company/form', 'Accounts\Company\CompanyController@companyForm')->name('company-form');
        Route::post('/company/create', 'Accounts\Company\CompanyController@createCompany')->name('create-company');
        Route::get('/company/edit/{id}', 'Accounts\Company\CompanyController@editCompany')->name('edit-company');
        Route::post('/company/update', 'Accounts\Company\CompanyController@updateCompany')->name('update-company');
        Route::get('/company/profile/{id}', 'Accounts\Company\CompanyController@companyProfile')->name('company-profile');


        //Companies
        Route::get('/companies/list', 'Accounts\Company\CompanyController@companiesList')->name('companies-list');
        Route::get('/companies/form', 'Accounts\Company\CompanyController@companiesForm')->name('companies-form');
        Route::post('/companies/create', 'Accounts\Company\CompanyController@createCompanies')->name('create-companies');
        Route::get('/companies/edit/{id}', 'Accounts\Company\CompanyController@companiesEdit')->name('companies-edit');
        Route::post('/companies/update', 'Accounts\Company\CompanyController@updateCompanies')->name('update-companies');


        //Company Type
        Route::get('/company/type/list', 'Accounts\Company\CompanyController@companyTypeList')->name('company-type-list');
        Route::get('/company/type/form', 'Accounts\Company\CompanyController@companyTypeForm')->name('company-type-form');
        Route::post('/company/type/create', 'Accounts\Company\CompanyController@createCompanyType')->name('create-company-type');
        Route::get('/company/type/edit/{id}', 'Accounts\Company\CompanyController@companyTypeEdit')->name('company-type-edit');
        Route::post('/company/type/update', 'Accounts\Company\CompanyController@updateCompanyType')->name('update-company-type');

        //Department Group
        Route::get('/dept/group/list', 'Accounts\Company\CompanyController@deptGroupList')->name('dept-group-list');
        Route::get('/dept/group/form', 'Accounts\Company\CompanyController@deptGroupForm')->name('dept-group-form');
        Route::get('/dept/group/edit', 'Accounts\Company\CompanyController@deptGroupEdit')->name('dept-group-edit');
        Route::post('/dept/group/post', 'Accounts\Company\CompanyController@deptGroupPost')->name('dept-group-post');
        Route::post('/dept/group/edit/post', 'Accounts\Company\CompanyController@deptGroupEditPost')->name('dept-group-edit-post');

        //Department
        Route::get('/dept/list', 'Accounts\Company\CompanyController@deptList')->name('dept-list');
        Route::get('/dept/form', 'Accounts\Company\CompanyController@deptForm')->name('dept-form');
        Route::get('/dept/edit', 'Accounts\Company\CompanyController@deptEdit')->name('dept-edit');
        Route::post('/dept/post', 'Accounts\Company\CompanyController@deptPost')->name('dept-post');
        Route::post('/dept/edit/post', 'Accounts\Company\CompanyController@deptEditPost')->name('dept-edit-post');

        Route::post('/acc/dept/check-name', 'Accounts\Company\CompanyController@deptNameCheck')->name('dept-name-check');

        //Program
        Route::get('/program/list', 'Accounts\Company\CompanyController@programList')->name('finance-program-list');
        Route::get('/program/form', 'Accounts\Company\CompanyController@programForm')->name('program-form');
        Route::get('/program/edit', 'Accounts\Company\CompanyController@programEdit')->name('program-edit');
        Route::post('/program/post', 'Accounts\Company\CompanyController@programPost')->name('program-post');
        Route::post('/program/edit/post', 'Accounts\Company\CompanyController@programEditPost')->name('program-edit-post');


        //Voucher Type
        Route::get('/vt/list', 'Accounts\Company\CompanyController@vtList')->name('vt-list');
        Route::get('/vt/form', 'Accounts\Company\CompanyController@vtForm')->name('vt-form');
        Route::get('/vt/edit', 'Accounts\Company\CompanyController@vtEdit')->name('vt-edit');
        Route::post('/vt/post', 'Accounts\Company\CompanyController@vtPost')->name('vt-post');
        Route::post('/vt/edit/post', 'Accounts\Company\CompanyController@vtEditPost')->name('vt-edit-post');


        //Assign Number Range to Voucher Type For Auto Creation Voucher ID
        Route::get('/acc/vt/assignnumberrange/list', 'Accounts\Company\CompanyController@vt_assignnumberrangeList')->name('vt_assignnumberrange-list');
        Route::get('/acc/vt/assignnumberrange/create', 'Accounts\Company\CompanyController@vt_assignnumberrangeCreate')->name('vt_assignnumberrange-create');
        Route::post('/acc/vt/assignnumberrange/store', 'Accounts\Company\CompanyController@vt_assignnumberrangeStore')->name('vt_assignnumberrange-store');
        Route::get('/acc/vt/assignnumberrange/edit', 'Accounts\Company\CompanyController@vt_assignnumberrangeEdit')->name('vt_assignnumberrange-edit');
        Route::post('/acc/vt/assignnumberrange/update', 'Accounts\Company\CompanyController@vt_assignnumberrangeUpdate')->name('vt_assignnumberrange-update');
        Route::post('/acc/vt/assignnumberrange/get-companytitlebyid', 'Accounts\Company\CompanyController@getcompanytitlebyid_forvt_assignnumberrange')->name('get-companytitlebyid_forvt_assignnumberrange');
        Route::post('/acc/vt/assignnumberrange/get-financialyeartitlebyid', 'Accounts\Company\CompanyController@getfinancialyeartitlebyid_forvt_assignnumberrange')->name('get-financialyeartitlebyid_forvt_assignnumberrange');
        Route::post('/acc/vt/assignnumberrange/get-vouchertypetitlebyid', 'Accounts\Company\CompanyController@getvouchertypetitlebyid_forvt_assignnumberrange')->name('get-vouchertypetitlebyid_forvt_assignnumberrange');
        Route::post('/acc/vt/assignnumberrange/check-duplicatedata', 'Accounts\Company\CompanyController@checkduplicatedata_forvt_assignnumberrange')->name('check-duplicatedata_forvt_assignnumberrange');


        //Receivable Control Acc
        Route::get('/acc/receivable/control', 'Accounts\ChartofaccController@receviableControllAcc')->name('receivable_control_acc');

        //Company Nature
        Route::get('/acc/company/nature/create', 'Accounts\Company\CompanyController@companyNature')->name('company-nature');

        //Ajax
        Route::post('/acc/company/name', 'Accounts\Company\CompanyController@companyName')->name('company-name');
        Route::get('/acc/get/company/name', 'Accounts\Company\CompanyController@get_companyName')->name('get-company-name');


        //Ajax
        Route::post('/acc/company/code/check', 'Accounts\Company\CompanyController@companyCodeNaturePost')->name('company-code-check');
        Route::post('/acc/company/nature/post', 'Accounts\Company\CompanyController@companyNaturePost')->name('company-nature-post');
        Route::get('/acc/company/nature/list', 'Accounts\Company\CompanyController@companyNatureList')->name('company-nature-list');
        Route::get('/acc/company/nature/edit', 'Accounts\Company\CompanyController@companyNatureEdit')->name('company-nature-edit');
        Route::post('/acc/company/nature/edit/post', 'Accounts\Company\CompanyController@companyNatureEditPost')->name('company-nature-edit-post');
        Route::post('/acc/company/country/name', 'Accounts\Company\CompanyController@companyCountryName')->name('company-country-name');
        Route::post('/acc/province/check-code', 'Accounts\Company\CompanyController@companyProvinceCode')->name('company-province-code');
        Route::post('/acc/province/check-name', 'Accounts\Company\CompanyController@companyProvinceName')->name('company-province-name');
        Route::post('/acc/company/city/name', 'Accounts\Company\CompanyController@companyCityName')->name('company-city-name');
        Route::post('/acc/city/check-code', 'Accounts\Company\CompanyController@companyCityCode')->name('company-city-code');
        Route::post('/acc/city/check-name', 'Accounts\Company\CompanyController@companyCityNameCheck')->name('company-city-name-check');
        Route::post('/acc/ou/check-code', 'Accounts\Company\CompanyController@companyOunitCode')->name('company-ou-code');
        Route::post('/acc/ou/check-name', 'Accounts\Company\CompanyController@companyOunitName')->name('company-ou-name');
        Route::post('/acc/company/institute/name', 'Accounts\Company\CompanyController@companyInstituteName')->name('company-institute-name');
        Route::post('/acc/institute/check-code', 'Accounts\Company\CompanyController@companyInstituteCode')->name('company-institute-code');
        Route::post('/acc/institute/check-name', 'Accounts\Company\CompanyController@companyInstituteNameCheck')->name('company-institute-name');
        Route::post('/acc/companies/name', 'Accounts\Company\CompanyController@companiesName')->name('companies-name');
        Route::post('/acc/faculty/name', 'Accounts\Company\CompanyController@companyFacultyName')->name('company-faculty-name');
        Route::post('/acc/dg/check-code', 'Accounts\Company\CompanyController@companyDgCode')->name('company-dg-code');
        Route::post('/acc/dg/check-name', 'Accounts\Company\CompanyController@companyDgName')->name('company-dg-name');
        Route::post('/acc/dg/name', 'Accounts\Company\CompanyController@companyDgNames')->name('company-dg-names');
        Route::post('/acc/dept/check-code', 'Accounts\Company\CompanyController@companyDeptCheckCode')->name('company-dept-code-check');
        Route::post('/acc/type/check-code', 'Accounts\Company\CompanyController@companyTypeCheckCode')->name('company-type-code-check');
        Route::post('/acc/type/check-name', 'Accounts\Company\CompanyController@companyTypeCheckName')->name('company-type-name-check');
        Route::post('/acc/institute/project/check-code', 'Accounts\Company\CompanyController@companyInstituteProjectCheckCode')->name('company-institute-project-code-check');
        Route::post('/acc/institute/faculty/check-code', 'Accounts\Company\CompanyController@companyInstituteFacultyCheckCode')->name('company-institute-faculty-code-check');
        Route::post('/acc/dept-group/check-code', 'Accounts\Company\CompanyController@companyDepartmentCheckCode')->name('company-dept-group-code-check');
        Route::post('/acc/program/check-code', 'Accounts\Company\CompanyController@companyProgramCheckCode')->name('company-program-code-check');
        Route::post('/acc/program/check-name', 'Accounts\Company\CompanyController@companyProgramCheckName')->name('company-program-name-check');


        //Ajax
        Route::post('/acc/company/nature/check-code', 'Accounts\Company\CompanyController@natureCheckCode')->name('nature-check-code');
        Route::post('/acc/company/nature/check-name', 'Accounts\Company\CompanyController@natureCheckName')->name('nature-check-name');
        Route::get('/acdemia/onlineadmission/applicant-list', 'Academia\OnlineAdmissionController@applicantList')->name('applicant-list');


        //Currency
        Route::get('/acc/currency/list', 'Accounts\Company\CompanyController@currencyList')->name('currency-list');
        Route::get('/acc/currency/create', 'Accounts\Company\CompanyController@currencyCreate')->name('currency-create');
        Route::post('/acc/currency/create/post', 'Accounts\Company\CompanyController@currencyCreatePost')->name('currency-create-post');
        Route::get('/acc/currency/edit', 'Accounts\Company\CompanyController@currencyEdit')->name('currency-edit');
        Route::post('/acc/currency/edit/post', 'Accounts\Company\CompanyController@currencyEditPost')->name('currency-edit-post');


        //Ajax
        Route::post('/acc/currency/check-code', 'Accounts\Company\CompanyController@currencyCheckCode')->name('currency-check-code');
        Route::post('/acc/currency/check-name', 'Accounts\Company\CompanyController@currencyCheckName')->name('currency-check-name');
        Route::post('/acc/country/check-code', 'Accounts\Company\CompanyController@countryCheckCode')->name('country-check-code');
        Route::post('/acc/country/check-name', 'Accounts\Company\CompanyController@countryCheckName')->name('country-check-name');

        //Country
        Route::get('/acc/country/list', 'Accounts\Company\CompanyController@countryList')->name('country-list');
        Route::get('/acc/country/create', 'Accounts\Company\CompanyController@countryCreate')->name('country-create');
        Route::post('/acc/country/create/post', 'Accounts\Company\CompanyController@countryCreatePost')->name('country-create-post');
        Route::get('/acc/country/edit', 'Accounts\Company\CompanyController@countryEdit')->name('country-edit');
        Route::post('/acc/country/edit/post', 'Accounts\Company\CompanyController@countryEditPost')->name('country-edit-post');

        //Province
        Route::get('/acc/province/list', 'Accounts\Company\CompanyController@provinceList')->name('province-list');
        Route::get('/acc/province/create', 'Accounts\Company\CompanyController@provinceCreate')->name('province-create');
        Route::post('/acc/province/create/post', 'Accounts\Company\CompanyController@provinceCreatePost')->name('province-create-post');
        Route::get('/acc/province/edit', 'Accounts\Company\CompanyController@provinceEdit')->name('province-edit');
        Route::post('/acc/province/edit/post', 'Accounts\Company\CompanyController@provinceEditPost')->name('province-edit-post');

        //City
        Route::get('/acc/city/list', 'Accounts\Company\CompanyController@cityList')->name('city-list');
        Route::get('/acc/city/create', 'Accounts\Company\CompanyController@cityCreate')->name('city-create');
        Route::post('/acc/city/create/post', 'Accounts\Company\CompanyController@cityCreatePost')->name('city-create-post');
        Route::get('/acc/city/edit', 'Accounts\Company\CompanyController@cityEdit')->name('city-edit');
        Route::post('/acc/city/edit/post', 'Accounts\Company\CompanyController@cityEditPost')->name('city-edit-post');


        //Create Authorization For Voucher Signing

        Route::get('/acc/authorizationforvouchersigning/list', 'Accounts\Company\CompanyController@authorizationforvouchersigningList')->name('authorizationforvouchersigning-list');
        Route::get('/acc/authorizationforvouchersigning/create', 'Accounts\Company\CompanyController@authorizationforvouchersigningCreate')->name('authorizationforvouchersigning-create');
        Route::post('/acc/authorizationforvouchersigning/store', 'Accounts\Company\CompanyController@authorizationforvouchersigningStore')->name('authorizationforvouchersigning-store');
        Route::get('/acc/authorizationforvouchersigning/edit', 'Accounts\Company\CompanyController@authorizationforvouchersigningEdit')->name('authorizationforvouchersigning-edit');
        Route::post('/acc/authorizationforvouchersigning/update', 'Accounts\Company\CompanyController@authorizationforvouchersigningUpdate')->name('authorizationforvouchersigning-update');
        Route::post('/acc/authorizationforvouchersigning/get-companytitlebyid', 'Accounts\Company\CompanyController@get_companytitlebyid_forauthorizationforvouchersigning')->name('get-companytitlebyid_forauthorizationforvouchersigning');
        Route::post('/acc/authorizationforvouchersigning/check-authorizationforvouchersigningdata', 'Accounts\Company\CompanyController@checkduplicate_forauthorizationforvouchersigning')->name('check-authorizationforvouchersigningdata');


        // Create Signing Criteria

        Route::get('/acc/documentprocessingandsigningprocedure/list', 'Accounts\Company\CompanyController@documentprocessingandsigningprocedureList')->name('documentprocessingandsigningprocedure-list');
        Route::get('/acc/documentprocessingandsigningprocedure/create', 'Accounts\Company\CompanyController@documentprocessingandsigningprocedureCreate')->name('documentprocessingandsigningprocedure-create');
        Route::post('/acc/documentprocessingandsigningprocedure/store', 'Accounts\Company\CompanyController@documentprocessingandsigningprocedureStore')->name('documentprocessingandsigningprocedure-store');

        //   Route::get('/acc/documentprocessingandsigningprocedure/edit', 'Accounts\Company\CompanyController@documentprocessingandsigningprocedureEdit')->name('documentprocessingandsigningprocedure-edit');
        //   Route::post('/acc/documentprocessingandsigningprocedure/update', 'Accounts\Company\CompanyController@documentprocessingandsigningprocedureUpdate')->name('documentprocessingandsigningprocedure-update');

        Route::post('/acc/documentprocessingandsigningprocedure/get-companytitlebyid', 'Accounts\Company\CompanyController@getcompanytitlebyid_fordocumentprocessingandsigningprocedure')->name('get-companytitlebyid_fordocumentprocessingandsigningprocedure');
        Route::post('/acc/documentprocessingandsigningprocedure/get-authorizationtitlebyid', 'Accounts\Company\CompanyController@authorizationtitlebyid_fordocumentprocessingandsigningprocedure')->name('get-authorizationtitle_fordocumentprocessingandsigningprocedure');
        Route::post('/acc/documentprocessingandsigningprocedure/check-duplicate-data', 'Accounts\Company\CompanyController@check_documentprocessingandsigningproceduredata')->name('check-duplicate_documentprocessingandsigningproceduredata');

        //Create Voucher / Document
        Route::get('/acc/createvoucher/list', 'Accounts\Company\CompanyController@createvoucherList')->name('createvoucher-list');

        Route::get('/acc/createvoucher/create', 'Accounts\Company\CompanyController@createvoucherCreate')->name('createvoucher-create');

        Route::post('/acc/createvoucher/store', 'Accounts\Company\CompanyController@createvoucherStore')->name('createvoucher-store');

        //   Route::get('/acc/createvoucher/edit', 'Accounts\Company\CompanyController@createvoucherEdit')->name('createvoucher-edit');

        //   Route::post('/acc/createvoucher/update', 'Accounts\Company\CompanyController@createvoucherUpdate')->name('createvoucher-update');


        Route::post('/acc/createvoucher/get-companytitlebyid', 'Accounts\Company\CompanyController@getcompanytitlebyid_forcreatevoucher')->name('get-companytitlebyid_forcreatevoucher');

        Route::post('/acc/createvoucher/get-vttitlebyid', 'Accounts\Company\CompanyController@vttitlebyid_forcreatevoucher')->name('get-vttitle_forcreatevoucher');

        Route::post('/acc/createvoucher/check-duplicate-data', 'Accounts\Company\CompanyController@check_createvoucherdata')->name('check-duplicate_createvoucherdata');

        // Assign Signing Criteria To Voucher/Document
        Route::get('/acc/assignsigningcriteriatovoucher/list', 'Accounts\Company\CompanyController@assignsigningcriteriatovoucherList')->name('assignsigningcriteriatovoucher-list');
        Route::get('/acc/assignsigningcriteriatovoucher/create', 'Accounts\Company\CompanyController@assignsigningcriteriatovoucherCreate')->name('assignsigningcriteriatovoucher-create');
        Route::post('/acc/assignsigningcriteriatovoucher/store', 'Accounts\Company\CompanyController@assignsigningcriteriatovoucherStore')->name('assignsigningcriteriatovoucher-store');

        //   Route::get('/acc/assignsigningcriteriatovoucher/edit', 'Accounts\Company\CompanyController@assignsigningcriteriatovoucherEdit')->name('assignsigningcriteriatovoucher-edit');
        //   Route::post('/acc/assignsigningcriteriatovoucher/update', 'Accounts\Company\CompanyController@assignsigningcriteriatovoucherUpdate')->name('assignsigningcriteriatovoucher-update');

        Route::post('/acc/assignsigningcriteriatovoucher/get-companytitlebyid', 'Accounts\Company\CompanyController@getcompanytitlebyid_forassignsigningcriteriatovoucher')->name('get-companytitlebyid_forassignsigningcriteriatovoucher');
        Route::post('/acc/assignsigningcriteriatovoucher/get-vttitlebyid', 'Accounts\Company\CompanyController@vttitlebyid_forassignsigningcriteriatovoucher')->name('get-vttitle_forassignsigningcriteriatovoucher');
        Route::post('/acc/assignsigningcriteriatovoucher/get-signingcriteriatitlebyid', 'Accounts\Company\CompanyController@signingcriteriatitlebyid_forassignsigningcriteriatovoucher')->name('get-signingcriteria_forassignsigningcriteriatovoucher');
        Route::post('/acc/assignsigningcriteriatovoucher/check-duplicate-data', 'Accounts\Company\CompanyController@check_assignsigningcriteriatovoucherdata')->name('check-duplicate_assignsigningcriteriatovoucherdata');




        // **************************************** PettyCash Start **************************************** //





        Route::get('/acc/pettycash/voucher/create', [PettyCashController::class, 'pettyCashVoucherCreate'])->name('pettyCashVoucher-create');
        Route::post('/acc/pettycash/voucher/store', [PettyCashController::class, 'pettyCashVoucherStore'])->name('pettyCashVoucher-store');
        Route::get('/acc/pettycash/voucher/print/{id}', [PettyCashController::class, 'pettyCashVoucherPrint'])->name('pettyCashVoucher-print');
        Route::get('/acc/pettycash/voucher/list', [PettyCashController::class, 'pettyCashVoucherlist'])->name('pettyCashVoucher-list');
        Route::get('/acc/pettycash/voucher/edit/{id}', [PettyCashController::class, 'pettyCashVoucheredit'])->name('pettyCashVoucher-edit');
        Route::post('/acc/pettycash/voucher/update', [PettyCashController::class, 'pettyCashVoucherUpdate'])->name('pettyCashVoucher-Update');
        Route::get('/acc/pettycash/approval', [PettyCashController::class, 'pettyCashVoucherApproval'])->name('pettyCashVoucher-Approval');
        Route::get('/acc/pettycash/list', [PettyCashController::class, 'pettyCashVoucherApplist'])->name('pettyCashVoucherApplist');

        Route::post('/acc/pettycash/approval/submit', [PettyCashController::class, 'pettyCashVoucherApprovalSubmit'])->name('pettyCashVoucher-ApprovalSubmit');

        //Reimbursement Advice
        Route::get('/acc/pettycash/reimbursementadvice/create', [PettyCashController::class, 'pettyCashReimbursementAdviceCreate'])->name('pettyCashReimbursementAdvice-create');
        Route::post('/acc/pettycash/reimbursementadvice/getData', [PettyCashController::class, 'pettyCashReimbursementAdviceGetData'])->name('pettyCashReimbursementAdvice-getData');
        Route::post('/acc/pettycash/reimbursementadvice/getEmployeeBankDetails', [PettyCashController::class, 'GetEmployeeBankDetails'])->name('pettyCashReimbursementAdvice-getEmployeeBankDetails');
        Route::post('/acc/pettycash/reimbursementadvice/store', [PettyCashController::class, 'pettyCashReimbursementAdviceStore'])->name('pettyCashReimbursementAdvice-store');
        Route::get('/acc/pettycash/reimbursementadvice/pdf/{id}', [PettyCashController::class, 'pettyCashReimbursementAdvicePdf'])->name('pettyCashReimbursementAdvice-pdf');
        Route::post('/acc/pettycash/reimbursementadvice/getdocs', [PettyCashController::class, 'getDocs'])->name('getDocs');

        Route::post('/advance/getdocs', [PettyCashController::class, 'getDocsAdv'])->name('getDocsAdv');
        Route::get('/pettycash/finance/isl', [PettyCashController::class, 'pettycashisl'])->name('pettycashisl');

        //Register
        Route::get('/acc/pettycash/register/create', [PettyCashController::class, 'pettyCashRegisterCreate'])->name('pettyCashRegister-create');

        Route::post('/acc/pettycash/register/getData', [PettyCashController::class, 'pettyCashRegisterGetData'])->name('pettyCashRegister-getData');
        Route::post('/acc/pettycash/mergepdf', [PettyCashController::class, 'MergePDF'])->name('pettyCashRegister-MergePDF');
        Route::get('/acc/pettycash/pdf/{id}', [PettyCashController::class, 'pettyCashRegisterPdf'])->name('pettyCashRegister-pdf');
        Route::get('/acc/pettycash/mergepdf/{id}', [PettyCashController::class, 'MergePDFALL'])->name('pettyCashRegister-MergePDFALL');


        //Journal Vocher
        Route::get('/acc/pettycash/journalvoucher/create', [PettyCashController::class, 'JournalVoucherCreate'])->name('JournalVoucher-create');
        Route::post('/acc/pettycash/journalvoucher/getData', [PettyCashController::class, 'JournalVouchergetData'])->name('JournalVoucher-getData');
        Route::post('/acc/pettycash/journalvoucher/store', [PettyCashController::class, 'JournalVoucherStore'])->name('JournalVoucher-store');
        Route::get('/acc/pettycash/journalvoucher/pdf/{id}', [PettyCashController::class, 'JournalVoucherPdf'])->name('JournalVoucher-pdf');
        Route::get('/acc/journalvoucher/approval', [PettyCashController::class, 'approvalofJV'])->name('approvalofJV');
        Route::post('/acc/journalvoucher/change/multiple/status', [PettyCashController::class, 'changeMultipleStatus'])->name('changeMultipleStatus');


        // assign / link sub gl of banks for auto selection and payment
        Route::get('/acc/assign/subglforvoucher', [PettyCashController::class, 'SubGlForVoucher'])->name('SubGlForVoucher');
        Route::post('/acc/assign/subglforvoucher/update', [PettyCashController::class, 'SubGlForVoucherUpdate'])->name('SubGlForVoucher-Update');
        Route::post('/acc/getvouchers', [PettyCashController::class, 'SubGlForGetVoucher'])->name('SubGlForVoucher-GetVoucher');
        Route::post('/acc/updatebank', [PettyCashController::class, 'SubGlForUpdateBank'])->name('SubGlForVoucher-UpdateBank');

        //Bank Payment
        Route::get('/acc/bankpayment/voucher', [BPVController::class, 'index'])->name('BankPaymentVoucher-index');
        Route::post('/acc/bankpayment/getData', [BPVController::class, 'getData'])->name('BankPaymentVoucher-getData');
        Route::post('/acc/bankpayment/store', [BPVController::class, 'store'])->name('BankPaymentVoucher-Store');
        Route::post('/acc/bankpayment/uploadexcel', [BPVController::class, 'UploadExcelforPayment'])->name('UploadExcelforPayment');
        Route::get('/acc/bankpayment/uploadexcelform', [BPVController::class, 'UploadExcelforPaymentForm'])->name('UploadExcelforPaymentForm');
        Route::get('download-empty-excel', [BPVController::class, 'downloadEmptyExcel'])->name('download.empty.excel');
        Route::get('/acc/bankpayment/pdf/{id}', [BPVController::class, 'BankPaymentVoucherPdf'])->name('BankPaymentVoucher-pdf');
        Route::get('/acc/bankpayment/approval', [BPVController::class, 'approvalofBPV'])->name('approvalofBPV');
        Route::post('/acc/bankpayment/change/multiple/status', [BPVController::class, 'changeMultipleStatus'])->name('changeMultipleStatus');
        Route::get('/acc/bankpayment/all_pdf/{id}', [BPVController::class, 'BankPaymentVoucherAllPdf'])->name('BankPaymentVoucherAllPdf');
        Route::post('/bankpayment/getdocs', [BPVController::class, 'getDocs'])->name('BPV.getDocs');
        Route::get('/acc/edit/voucher/{id}', [BPVController::class, 'edit'])->name('voucher-edit');
        Route::post('/acc/update/voucher', [BPVController::class, 'update'])->name('voucher-update');
        Route::get('general_ledger', [BPVController::class, 'general_ledger'])->name('general_ledger');
        Route::post('delete-vouchers', [BPVController::class, 'deleteVouchers'])->name('delete-vouchers');
        Route::get('/testing-panel', [BankReconciliationController::class, 'index'])->name('testing.panel');
        Route::post('/testing-panel/run', [BankReconciliationController::class, 'testingQuery'])->name('testing.panel.run');

        //advance adjustment
        Route::get('/advance/adjustment', [BPVController::class, 'AdvanceAdjustment'])->name('AdvanceAdjustment');
        Route::post('/advance/adjustment/getData', [BPVController::class, 'AdvanceAdjustmentgetData'])->name('AdvanceAdjustmentgetData');





        //Letter Of Indent
        Route::post('/letter/indent/getinstitutebyproject', 'WebWarehouseAddProductStockController@get_institutebyproject_dropdown')->name('letter-ofIndent-getinstitutebyproject-dropdown');
        Route::post('/letter/indent/getdeptbyfaculty', 'WebWarehouseAddProductStockController@get_deptbyfaculty_dropdown')->name('letter-ofIndent-getdeptbyfaculty-dropdown');
        Route::post('/letter/indent/getfacultybyinstitute', 'WebWarehouseAddProductStockController@get_facultybyinstitute_dropdown')->name('letter-ofIndent-getfacultybyinstitute-dropdown');
        Route::post('/letter/indent/group-acc/by-company', 'WebWarehouseAddProductStockController@getGroupAccountsByCompany')->name('letter-ofIndent-getGroupAccountsByCompany');
        Route::post('/letter/indent/detail-expense-acc/by-group-acc', 'WebWarehouseAddProductStockController@getDetailExpenseAccounts')->name('letter-ofIndent-getDetailExpenseAccounts');

        //Event Notification
        Route::get('/event/notification', 'SystemDeptController@eventNotification')->name('event-notification');
        Route::post('/event/notification/submit', 'SystemDeptController@eventNotificationStore')->name('event-notification-store');
        Route::get('/notifications/event', 'SystemDeptController@getNotifications')->name('get-notifications');
        Route::post('/mark-all-notifications-as-read', 'SystemDeptController@markAllNotificationsAsRead')->name('mark-all-notifications-as-read');
        Route::post('/set-notification-action', 'SystemDeptController@setNotificationAction')->name('set-notification-action');

        //Event Notification
        // Route::get('/event/notification', 'SystemDeptController@eventNotification')->name('event-notification');
        // Route::post('/event/notification/submit', 'SystemDeptController@eventNotificationStore')->name('event-notification-store');
        // Route::get('/notifications/event', 'SystemDeptController@getNotifications')->name('get-notifications');
        // Route::post('/mark-all-notifications-as-read', 'SystemDeptController@markAllNotificationsAsRead')->name('mark-all-notifications-as-read');
        // Route::post('/set-notification-action', 'SystemDeptController@setNotificationAction')->name('set-notification-action');



        // **************************************** PettyCash End **************************************** //



        // **************************************** Bank Reconciliation Start **************************************** //


        // Create Bank Code //
        Route::get('/list/bank/code', [BankReconciliationController::class, 'bankList'])->name('bank.list');
        Route::get('/form/bank/code', [BankReconciliationController::class, 'bankForm'])->name('bank.form');
        Route::get('/edit/bank/code', [BankReconciliationController::class, 'bankEdit'])->name('bank.edit');
        Route::post('/submit/bank/code', [BankReconciliationController::class, 'bankSubmit'])->name('bank.submit');
        Route::post('/submit/bank/update', [BankReconciliationController::class, 'bankUpdate'])->name('bank.update');
        Route::post('/acc/banks/bankcode/get-companytitlebyid', 'Accounts\BankReconciliationController@getcompanytitlebyid_forbank')->name('getcompanytitlebyid-forbank');
        Route::post('/acc/banks/bankcode/checkduplicatedatabankcode', 'Accounts\BankReconciliationController@checkduplicatedata_forbank')->name('checkduplicatedata-forbank');


        // Create Bank Head Office //
        Route::get('/list/bank-head-office', [BankReconciliationController::class, 'bankHeadOfficeList'])->name('bankHeadOffice.list');
        Route::get('/form/bank-head-office', [BankReconciliationController::class, 'bankHeadOfficeForm'])->name('bankHeadOffice.form');
        Route::get('/edit/bank-head-office', [BankReconciliationController::class, 'bankHeadOfficeEdit'])->name('bankHeadOffice.edit');
        Route::post('/submit/bank-head-office', [BankReconciliationController::class, 'bankHeadOfficeSubmit'])->name('bankHeadOffice.submit');
        Route::get('/update/bank-head-office', [BankReconciliationController::class, 'bankHeadOfficeUpdate'])->name('bankHeadOffice.update');
        Route::post('/acc/banks/bankheadoffice/get-companytitlebyid', [BankReconciliationController::class, 'getcompanytitlebyid_forbankheadoffice'])->name('getcompanytitlebyid-forbankheadoffice');
        Route::post('/acc/banks/bankheadoffice/get-banktitlebyid', [BankReconciliationController::class, 'getbanktitlebyid_forbankheadoffice'])->name('getbanktitlebyid-forbankheadoffice');
        Route::post('/acc/banks/bankheadoffice/get-countrytitlebyid', [BankReconciliationController::class, 'getcountrytitlebyid_forbankheadoffice'])->name('getcountrytitlebyid-forbankheadoffice');
        Route::post('/acc/banks/bankheadoffice/get-statetitlebyid', [BankReconciliationController::class, 'getstatetitlebyid_forbankheadoffice'])->name('getstatetitlebyid-forbankheadoffice');
        Route::post('/acc/banks/bankheadoffice/get-citytitlebyid', [BankReconciliationController::class, 'getcitytitlebyid_forbankheadoffice'])->name('getcitytitlebyid-forbankheadoffice');
        Route::post('/acc/banks/bankheadoffice/checkduplicatedatabankheadoffice', [BankReconciliationController::class, 'checkduplicatedata_forbankheadoffice'])->name('checkduplicatedata-forbankheadoffice');


        // Create Bank Branch //
        Route::get('/list/bank-branch', [BankReconciliationController::class, 'bankBranchList'])->name('bankBranch.list');
        Route::get('/form/bank-branch', [BankReconciliationController::class, 'bankBranchForm'])->name('bankBranch.form');
        Route::get('/edit/bank-branch', [BankReconciliationController::class, 'bankBranchEdit'])->name('bankBranch.edit');
        Route::post('/submit/bank-branch', [BankReconciliationController::class, 'bankBranchSubmit'])->name('bankBranch.submit');
        Route::post('/acc/banks/bankbranch/get-companytitlebyid', [BankReconciliationController::class, 'getcompanytitlebyid_forbankbranch'])->name('getcompanytitlebyid-forbankbranch');
        Route::post('/acc/banks/bankbranch/get-headofficebyid', [BankReconciliationController::class, 'getheadofficebyid_forbankbranch'])->name('getheadofficebyid-forbankbranch');
        Route::post('/acc/banks/bankbranch/get-countrytitlebyid', [BankReconciliationController::class, 'getcountrytitlebyid_forbankbranch'])->name('getcountrytitlebyid-forbankbranch');
        Route::post('/acc/banks/bankbranch/get-statetitlebyid', [BankReconciliationController::class, 'getstatetitlebyid_forbankbranch'])->name('getstatetitlebyid-forbankbranch');
        Route::post('/acc/banks/bankbranch/get-citytitlebyid', [BankReconciliationController::class, 'getcitytitlebyid_forbankbranch'])->name('getcitytitlebyid-forbankbranch');
        Route::post('/acc/banks/bankbranch/checkduplicatedatabankbranch', [BankReconciliationController::class, 'checkduplicatedata_forbankbranch'])->name('checkduplicatedata-forbankbranch');


        // Create Bank Account Nature //
        Route::get('/list/bank-nature', [BankReconciliationController::class, 'bankNatureList'])->name('bankNature.list');
        Route::get('/form/bank-nature', [BankReconciliationController::class, 'bankNatureForm'])->name('bankNature.form');
        Route::get('/edit/bank-nature', [BankReconciliationController::class, 'bankNatureEdit'])->name('bankNature.edit');
        Route::post('/submit/bank-nature', [BankReconciliationController::class, 'bankNatureSubmit'])->name('bankNature.submit');
        Route::post('/acc/banks/banknature/get-companytitlebyid', [BankReconciliationController::class, 'getcompanytitlebyid_forbanknature'])->name('getcompanytitlebyid-forbanknature');
        Route::post('/acc/banks/banknature/get-banktitlebyid', [BankReconciliationController::class, 'banktitlebyid_forbanknature'])->name('banktitlebyid-forbanknature');
        Route::post('/acc/banks/banknature/checkduplicatedatabanknature', [BankReconciliationController::class, 'checkduplicatedata_forbanknature'])->name('checkduplicatedata-forbanknature');


        // Create Bank Account Status //
        Route::get('/list/bank-account-status', [BankReconciliationController::class, 'bankAccountStatusList'])->name('bankAccountStatus.list');
        Route::get('/form/bank-account-status', [BankReconciliationController::class, 'bankAccountStatusForm'])->name('bankAccountStatus.form');
        Route::get('/edit/bank-account-status', [BankReconciliationController::class, 'bankAccountStatusEdit'])->name('bankAccountStatus.edit');
        Route::post('/submit/bank-account-status', [BankReconciliationController::class, 'bankAccountStatusSubmit'])->name('bankAccountStatus.submit');
        Route::post('/acc/banks/bank-account-status/get-companytitlebyid', [BankReconciliationController::class, 'getcompanytitlebyid_forbankaccountstatus'])->name('getcompanytitlebyid-foraccountstatus');
        Route::post('/acc/banks/bank-account-status/get-banktitlebyid', [BankReconciliationController::class, 'getbanktitlebyid_forbankaccountstatus'])->name('getbanktitlebyid-forbankaccountstatus');
        Route::post('/acc/banks/bank-account-status/checkduplicatedatabankaccountstatus', [BankReconciliationController::class, 'checkduplicatedata_forbankaccountstatus'])->name('checkduplicatedata-forbankaccountstatus');


        // Create Bank Profile //
        Route::get('/list/bank-profile', [BankReconciliationController::class, 'bankProfileList'])->name('bankProfile.list');
        Route::get('/form/bank-profile', [BankReconciliationController::class, 'bankProfileForm'])->name('bankProfile.form');
        Route::get('/edit/bank-profile', [BankReconciliationController::class, 'bankProfileEdit'])->name('bankProfile.edit');
        Route::post('/submit/bank-profile', [BankReconciliationController::class, 'bankProfileSubmit'])->name('bankProfile.submit');
        Route::post('/acc/banks/bank-profile/get-companytitlebyid', [BankReconciliationController::class, 'getcompanytitlebyid_forbankprofile'])->name('getcompanytitlebyid-forbankprofile');
        // Route::post('/acc/banks/bank-profile/get-banktitlebyid', [BankReconciliationController::class, 'getbanktitlebyid_forbankprofile'])->name('getbanktitlebyid-forbankprofile');
        Route::post('/acc/banks/bank-profile/get-bankbranchtitlebyid', [BankReconciliationController::class, 'getbankbranchtitlebyid_forbankprofile'])->name('getbankbranchtitlebyid-forbankprofile');
        Route::post('/acc/banks/bank-profile/get-countrytitlebyid', [BankReconciliationController::class, 'getcountrytitlebyid_forbankprofile'])->name('getcountrytitlebyid-forbankprofile');
        Route::post('/acc/banks/bank-profile/get-statetitlebyid', [BankReconciliationController::class, 'getstatetitlebyid_forbankprofile'])->name('getstatetitlebyid-forbankprofile');
        Route::post('/acc/banks/bank-profile/get-citytitlebyid', [BankReconciliationController::class, 'getcitytitlebyid_forbankprofile'])->name('getcitytitlebyid-forbankprofile');
        Route::post('/acc/banks/bank-profile/checkduplicatedatabankprofile', [BankReconciliationController::class, 'checkduplicatedata_forbankprofile'])->name('checkduplicatedata-forbankprofile');


        // Create Bank Accounts //
        Route::get('/list/bank-accounts', [BankReconciliationController::class, 'bankAccountsList'])->name('bankAccounts.list');
        Route::get('/form/bank-accounts', [BankReconciliationController::class, 'bankAccountsForm'])->name('bankAccounts.form');
        Route::get('/edit/bank-accounts', [BankReconciliationController::class, 'bankAccountsEdit'])->name('bankAccounts.edit');
        Route::post('/submit/bank-accounts', [BankReconciliationController::class, 'bankAccountsSubmit'])->name('bankAccounts.submit');
        Route::post('/acc/banks/bank-accounts/get-companytitlebyid', [BankReconciliationController::class, 'getcompanytitlebyid_forbankaccounts'])->name('getcompanytitlebyid-forbankaccounts');
        Route::post('/acc/banks/bank-accounts/get-bankbranchtitlebyid', [BankReconciliationController::class, 'getbankbranchtitlebyid_forbankaccounts'])->name('getbankbranchtitlebyid-forbankaccounts');
        Route::post('/acc/banks/bank-accounts/get-banknaturetitlebyid', [BankReconciliationController::class, 'getbanknaturetitlebyid_forbankaccounts'])->name('getbanknaturetitlebyid-forbankaccounts');
        Route::post('/acc/banks/bank-accounts/get-countrytitlebyid', [BankReconciliationController::class, 'getcountrytitlebyid_forbankaccounts'])->name('getcountrytitlebyid-forbankaccounts');
        Route::post('/acc/banks/bank-accounts/get-statetitlebyid', [BankReconciliationController::class, 'getstatetitlebyid_forbankaccounts'])->name('getstatetitlebyid-forbankaccounts');
        Route::post('/acc/banks/bank-accounts/get-citytitlebyid', [BankReconciliationController::class, 'getcitytitlebyid_forbankaccounts'])->name('getcitytitlebyid-forbankaccounts');
        Route::post('/acc/banks/bank-accounts/checkduplicatedatabankprofile', [BankReconciliationController::class, 'checkduplicatedata_forbankaccounts'])->name('checkduplicatedata-forbankaccounts');

        // Create Bank Instrument Types //
        Route::get('/list/bank-instrument/types', [BankReconciliationController::class, 'bankInstrumentTypeList'])->name('bankInstrumentType.list');
        Route::get('/form/bank-instrument/types', [BankReconciliationController::class, 'bankInstrumentTypeForm'])->name('bankInstrumentType.form');
        Route::get('/edit/bank-instrument/types', [BankReconciliationController::class, 'bankInstrumentTypeEdit'])->name('bankInstrumentType.edit');
        Route::post('/submit/bank-instrument/types', [BankReconciliationController::class, 'bankInstrumentTypeSubmit'])->name('bankInstrumentType.submit');
        Route::post('/acc/banks/bank-instrument/types/get-companytitlebyid', [BankReconciliationController::class, 'getcompanytitlebyid_forbankinstrumentypes'])->name('getcompanytitlebyid-forbankinstrumentypes');
        Route::post('/acc/banks/bank-instrument/types/get-banktitlebyid', [BankReconciliationController::class, 'getbanktitlebyid_forbankinstrumenttypes'])->name('getbanktitlebyid-forbankinstrumentypes');
        Route::post('/acc/banks/bank-instrument/types/checkduplicatedatabankprofile', [BankReconciliationController::class, 'checkduplicatedata_forbankinstrumenttypes'])->name('checkduplicatedata-forbankinstrumentypes');


        // Create Bank Instrument Lots //
        Route::get('/list/bank-instrument/lot', [BankReconciliationController::class, 'bankInstrumentLotList'])->name('bankInstrumentLot.list');
        Route::get('/form/bank-instrument/lot', [BankReconciliationController::class, 'bankInstrumentLotForm'])->name('bankInstrumentLot.form');
        Route::get('/edit/bank-instrument/lot', [BankReconciliationController::class, 'bankInstrumentLotEdit'])->name('bankInstrumentLot.edit');
        Route::post('/submit/bank-instrument/lot', [BankReconciliationController::class, 'bankInstrumentLotSubmit'])->name('bankInstrumentLot.submit');
        Route::post('/acc/banks/bank-instrument/lot/get-companytitlebyid', [BankReconciliationController::class, 'getcompanytitlebyid_forbankinstrumentlot'])->name('getcompanytitlebyid-forbankinstrumentlot');
        Route::post('/acc/banks/bank-instrument/lot/get-bankbranchtitlebyid', [BankReconciliationController::class, 'getbankbranchtitlebyid_forbankinstrumentlot'])->name('getbankbranchtitlebyid-forbankinstrumentlot');
        Route::post('/acc/banks/bank-instrument/lot/get-banktitlebyid', [BankReconciliationController::class, 'getbanktitlebyid_forbankinstrumentlot'])->name('getbanktitlebyid-forbankinstrumentlot');
        Route::post('/acc/banks/bank-instrument/lot/get-instrumenttypetitlebyid', [BankReconciliationController::class, 'getinstrumenttypetitlebyid_forbankinstrumenttype'])->name('getbanktitlebyid-forbankinstrumenttype');
        Route::post('/acc/banks/bank-instrument/lot/get-gltitlebyid', [BankReconciliationController::class, 'getgltitlebyid_forbankinstrumenttype'])->name('getgltitlebyid-forbankinstrumenttype');
        Route::post('/acc/banks/bank-instrument/lot/checkduplicatedatabankinstrumentlot', [BankReconciliationController::class, 'checkduplicatedata_forbankinstrumentlot'])->name('checkduplicatedata-forbankinstrumentlot');


        // Create Bank Instrument Cancellation //
        Route::get('/list/bank-instrument/cancellation', [BankReconciliationController::class, 'bankInstrumentCancelList'])->name('bankInstrumentCancel.list');
        Route::get('/form/bank-instrument/cancellation', [BankReconciliationController::class, 'bankInstrumentCancelForm'])->name('bankInstrumentCancel.form');
        Route::get('/edit/bank-instrument/cancellation', [BankReconciliationController::class, 'bankInstrumentCancelEdit'])->name('bankInstrumentCancel.edit');
        Route::post('/submit/bank-instrument/cancellation', [BankReconciliationController::class, 'bankInstrumentCancelSubmit'])->name('bankInstrumentCancel.submit');
        Route::post('/acc/banks/bank-instrument/cancellation/get-companytitlebyid', [BankReconciliationController::class, 'getcompanytitlebyid_forbankinstrumentcancel'])->name('getcompanytitlebyid-forbankinstrumentcancel');
        Route::post('/acc/banks/bank-instrument/cancellation/get-banktitlebyid', [BankReconciliationController::class, 'getbanktitlebyid_forbankinstrumentcancel'])->name('getbanktitlebyid-forbankinstrumentcancel');
        Route::post('/acc/banks/bank-instrument/cancellation/checkduplicatedatabankinstrumentcancel', [BankReconciliationController::class, 'checkduplicatedata_forbankinstrumentcancel'])->name('checkduplicatedata-forbankinstrumentcancel');


        // Create Bank Instrument //
        Route::get('/list/bank-instrument', [BankReconciliationController::class, 'bankInstrumentList'])->name('bankInstrument.list');
        Route::get('/form/bank-instrument', [BankReconciliationController::class, 'bankInstrumentForm'])->name('bankInstrument.form');
        Route::get('/edit/bank-instrument', [BankReconciliationController::class, 'bankInstrumentEdit'])->name('bankInstrument.edit');
        Route::post('/submit/bank-instrument', [BankReconciliationController::class, 'bankInstrumentSubmit'])->name('bankInstrument.submit');
        Route::post('/acc/banks/bank-instrument/get-companytitlebyid', [BankReconciliationController::class, 'getcompanytitlebyid_forbankinstrument'])->name('getcompanytitlebyid-forbankinstrument');
        Route::post('/acc/banks/bank-instrument/get-bankbranchtitlebyid', [BankReconciliationController::class, 'getbankbranchtitlebyid_forbankinstrument'])->name('getbankbranchtitlebyid-forbankinstrument');
        Route::post('/acc/banks/bank-instrument/get-banktitlebyid', [BankReconciliationController::class, 'getbanktitlebyid_forbankinstrument'])->name('getbanktitlebyid-forbankinstrument');
        Route::post('/acc/banks/bank-instrument/get-banktinstrumentitlebyid', [BankReconciliationController::class, 'getbanktinstrumentitlebyid_forbankinstrument'])->name('banktinstrumentitlebyid-forbankinstrument');
        Route::post('/acc/banks/bank-instrument/get-banktinstrumentcanceltitlebyid', [BankReconciliationController::class, 'getbanktinstrumentcanceltitlebyid_forbankinstrument'])->name('banktinstrumentcanceltitlebyid-forbankinstrument');
        Route::post('/acc/banks/bank-instrument/get-banktinstrumentlotstitlebyid', [BankReconciliationController::class, 'getbanktinstrumentlotstitlebyid_forbankinstrument'])->name('banktinstrumentlotstitlebyid-forbankinstrument');
        Route::post('/acc/banks/bank-instrument/checkduplicatedatabankinstrument', [BankReconciliationController::class, 'checkduplicatedata_forbankinstrument'])->name('checkduplicatedata-forbankinstrument');


        // Create Bank Statement //
        // Route::get('/list/bank-statement', [BankReconciliationController::class, 'bankStatementList'])->name('bankStatement.list');
        // Route::get('/form/bank-statement', [BankReconciliationController::class, 'bankStatementForm'])->name('bankStatement.form');
        Route::post('/acc/bank/bank-statement/upload-file', [BankReconciliationController::class, 'bankStatementFileUpload'])->name('bankStatement.file');
        Route::get('/acc/bank/bank-statement/report', [BankReconciliationController::class, 'bankStatementReport'])->name('bankStatement.report');
        Route::post('/acc/banks/bank-statement/get-bankaccountbyid', [BankReconciliationController::class, 'getbankaccountbyid_forbankstatement'])->name('getbankaccountbyid-forbankstatement');
        Route::post('/acc/banks/bank-statement/get-bankglbyid', [BankReconciliationController::class, 'getbankglbyid_forbankstatement'])->name('getbankglbyid-forbankstatement');
        Route::get('/acc/banks/bank-statement/export/', [BankReconciliationController::class, 'BankStatementexport'])->name('bankStatement.export');


        // Create Bank Reconciliation Manuall //
        // Route::get('/list/bank-reconciliation/manual', [BankReconciliationController::class, 'bankReconciliationList'])->name('bankReconciliation.list');
        // Route::get('/form/bank-reconciliation/manual', [BankReconciliationController::class, 'bankReconciliationForm'])->name('bankReconciliation.form');
        // Route::get('/edit/bank-reconciliation/manual', [BankReconciliationController::class, 'bankReconciliationEdit'])->name('bankReconciliation.edit');
        Route::post('/submit/bank-reconciliation/manual', [BankReconciliationController::class, 'bankReconciliationSubmit'])->name('bankReconciliation.submit');
        Route::get('/acc/bank/bank-reconciliation/manual/report', [BankReconciliationController::class, 'bankReconciliationReport'])->name('bankReconciliation.report');
        Route::post('/acc/banks/bank-reconciliation/get-bankaccountbyid', [BankReconciliationController::class, 'getbankaccountbyid_forbankmaualreconciliation'])->name('getbankaccountbyid-forbankmaualreconciliation');
        Route::post('/acc/banks/bank-reconciliation/get-bankglbyid', [BankReconciliationController::class, 'getbankglbyid_forbankmaualreconciliation'])->name('getbankglbyid-forbankmaualreconciliation');
        Route::get('/acc/bank/bank-reconciliation/manual/unclearsearch/{id}/{transaction_type}/{sub_gl_account}/{from_date}/{to_date}/{r_comp_code}/{r_assign_bank_branch}/{r_assign_bank}/{sub_gl_title}', [BankReconciliationController::class, 'unclearSearchReport'])->name('unclearSearchReport.report');
        Route::get('/acc/bank/bank-reconciliation/manual/clearsearch/{id}/{transaction_type}/{sub_gl_account}/{from_date}/{to_date}/{r_comp_code}/{r_assign_bank_branch}/{r_assign_bank}/{sub_gl_title}', [BankReconciliationController::class, 'clearSearchReport'])->name('clearSearchReport.report');
        Route::get('/acc/bank/bank-reconciliation/manual/clearinstrumentsearch/{id}/{transaction_type}/{r_instrument_no}', [BankReconciliationController::class, 'clearinstrumentSearchReport'])->name('clearinstrumentSearchReport.report');
        Route::get('/acc/bank/bank-reconciliation/manual/unclearinstrumentsearch/{id}/{transaction_type}/{r_instrument_no}', [BankReconciliationController::class, 'unclearinstrumentSearchReport'])->name('clearinstrumentSearchReport.report');

        Route::get('/acc/bank/bank-reconciliation/manual/search', [BankReconciliationController::class, 'searchbankReconciliation'])->name('bankReconciliation.serach');
        Route::get('/acc/bank/bank-reconciliation/manual/instrumentupdate', [BankReconciliationController::class, 'bankReconciliationInstrumentUpdate'])->name('bankReconciliationInstrumentUpdate.serach');
        // Route::get('/acc/bank/bank-reconciliation/manual/bankmanualupdate', [BankReconciliationController::class, 'bankReconciliationBankManualUpdate'])->name('BankManual.update');


        // Create Bank Reconciliation Auto //
        // Route::get('/list/bank-reconciliation/auto', [BankReconciliationController::class, 'bankReconciliationAutoList'])->name('bankReconciliationAuto.list');
        // Route::get('/form/bank-reconciliation/auto', [BankReconciliationController::class, 'bankReconciliationAutoForm'])->name('bankReconciliationAuto.form');
        // Route::get('/edit/bank-reconciliation/auto', [BankReconciliationController::class, 'bankReconciliationAutoEdit'])->name('bankReconciliationAuto.edit');
        Route::get('/acc/bank/bank-reconciliation/auto/report', [BankReconciliationController::class, 'bankReconciliationAutoReport'])->name('bankReconciliationAuto.report');
        Route::get('/acc/bank/bank-reconciliation/auto/search', [BankReconciliationController::class, 'searchbankReconciliationAuto'])->name('bankReconciliationAuto.serach');
        Route::post('/acc/banks/bank-reconciliation/auto/get-bankaccountbyid', [BankReconciliationController::class, 'getbankaccountbyid_forbankmaualreconciliationauto'])->name('getbankaccountbyid-forbankmaualreconciliationauto');
        Route::post('/acc/banks/bank-reconciliation/auto/get-bankglbyid', [BankReconciliationController::class, 'getbankglbyid_forbankmaualreconciliationauto'])->name('getbankglbyid-forbankmaualreconciliationauto');
        Route::get('/acc/bank/bank-reconciliation/auto/unclearsearch/{id}/{transaction_type}/{sub_gl_account}/{from_date}/{to_date}/{r_comp_code}/{r_assign_bank_branch}/{r_assign_bank}/{sub_gl_title}', [BankReconciliationController::class, 'unclearSearchAutoReport'])->name('unclearSearchAutoReport.report');
        Route::get('/acc/bank/bank-reconciliation/auto/clearsearch/{id}/{transaction_type}/{sub_gl_account}/{from_date}/{to_date}/{r_comp_code}/{r_assign_bank_branch}/{r_assign_bank}/{sub_gl_title}', [BankReconciliationController::class, 'clearSearchAutoReport'])->name('clearSearchAutoReport.report');
        Route::get('/acc/bank/bank-reconciliation/auto/unclearinstrumentsearch/{id}/{transaction_type}/{r_instrument_no}', [BankReconciliationController::class, 'unclearinstrumentSearchAutoReport'])->name('unclearinstrumentSearchAutoReport.report');
        Route::get('/acc/bank/bank-reconciliation/auto/clearinstrumentsearch/{id}/{transaction_type}/{r_instrument_no}', [BankReconciliationController::class, 'clearinstrumentSearchAutoReport'])->name('clearinstrumentSearchAutoReport.report');
        Route::get('/acc/bank/bank-reconciliation/auto/instrumentupdate', [BankReconciliationController::class, 'bankReconciliationAutoInstrumentUpdate'])->name('bankReconciliationAutoInstrumentUpdate.serach');


        // Create Bank Investment //
        Route::get('/list/bank-investment', [BankReconciliationController::class, 'bankInvestmentList'])->name('bankInvestment.list');
        Route::get('/form/bank-investment', [BankReconciliationController::class, 'bankInvestmentForm'])->name('bankInvestment.form');
        Route::get('/edit/bank-investment', [BankReconciliationController::class, 'bankInvestmentEdit'])->name('bankInvestment.edit');
        Route::post('/submit/bank-investment', [BankReconciliationController::class, 'bankInvestmentSubmit'])->name('bankInvestment.submit');
        Route::post('/acc/banks/bank-investment/get-companytitlebyid', [BankReconciliationController::class, 'getcompanytitlebyid_forbankinvestment'])->name('getcompanytitlebyid-forbankinvestment');
        Route::post('/acc/banks/bank-investment/checkduplicatedatabankinvestment', [BankReconciliationController::class, 'checkduplicatedata_forbankinvestment'])->name('checkduplicatedata-forbankinvestment');


        // Create Bank Investment Type //
        Route::get('/list/bank-investment/type', [BankReconciliationController::class, 'bankInvestmentTypeList'])->name('bankInvestmentType.list');
        Route::get('/form/bank-investment/type', [BankReconciliationController::class, 'bankInvestmentTypeForm'])->name('bankInvestmentType.form');
        Route::get('/edit/bank-investment/type', [BankReconciliationController::class, 'bankInvestmentTypeEdit'])->name('bankInvestmentType.edit');
        Route::post('/submit/bank-investment/type', [BankReconciliationController::class, 'bankInvestmentTypeSubmit'])->name('bankInvestmentType.submit');
        Route::post('/acc/banks/bank-investment/type/get-companytitlebyid', [BankReconciliationController::class, 'getcompanytitlebyid_forbankinvestmenttype'])->name('getcompanytitlebyid-forbankinvestmenttype');
        Route::post('/acc/banks/bank-investment/type/get-investmenttitlebyid', [BankReconciliationController::class, 'getinvestmenttitlebyid_forbankinvestmenttype'])->name('getinvestmenttitlebyid-forbankinvestmenttype');
        Route::post('/acc/banks/bank-investment/type/checkduplicatedatabankinvestmenttype', [BankReconciliationController::class, 'checkduplicatedata_forbankinvestmenttype'])->name('checkduplicatedata-forbankinvestmenttype');


        // Create Bank Investment Group //
        Route::get('/list/bank-investment/group', [BankReconciliationController::class, 'bankInvestmentGroupList'])->name('bankInvestmentGroup.list');
        Route::get('/form/bank-investment/group', [BankReconciliationController::class, 'bankInvestmentGroupForm'])->name('bankInvestmentGroup.form');
        Route::get('/edit/bank-investment/group', [BankReconciliationController::class, 'bankInvestmentGroupEdit'])->name('bankInvestmentGroup.edit');
        Route::post('/submit/bank-investment/group', [BankReconciliationController::class, 'bankInvestmentGroupSubmit'])->name('bankInvestmentGroup.submit');
        Route::post('/acc/banks/bank-investment/group/get-companytitlebyid', [BankReconciliationController::class, 'getcompanytitlebyid_forbankinvestmentgroup'])->name('getcompanytitlebyid-forbankinvestmentgroup');
        Route::post('/acc/banks/bank-investment/group/get-investmenttitlebyid', [BankReconciliationController::class, 'getinvestmenttitlebyid_forbankinvestmentgroup'])->name('getinvestmenttitlebyid-forbankinvestmentgroup');
        Route::post('/acc/banks/bank-investment/group/get-investmenttypetitlebyid', [BankReconciliationController::class, 'getinvestmenttypetitlebyid_forbankinvestmentgroup'])->name('getinvestmenttypetitlebyid-forbankinvestmentgroup');
        Route::post('/acc/banks/bank-investment/group/checkduplicatedatabankinvestmentgroup', [BankReconciliationController::class, 'checkduplicatedata_forbankinvestmentgroup'])->name('checkduplicatedata-forbankinvestmentgroup');


        // Create Bank Investment Group Class//
        Route::get('/list/bank-investment/group-class', [BankReconciliationController::class, 'bankInvestmentGroupClassList'])->name('bankInvestmentGroupClass.list');
        Route::get('/form/bank-investment/group-class', [BankReconciliationController::class, 'bankInvestmentGroupClassForm'])->name('bankInvestmentGroupClass.form');
        Route::get('/edit/bank-investment/group-class', [BankReconciliationController::class, 'bankInvestmentGroupClassEdit'])->name('bankInvestmentGroupClass.edit');
        Route::post('/submit/bank-investment/group-class', [BankReconciliationController::class, 'bankInvestmentGroupClassSubmit'])->name('bankInvestmentGroupClass.submit');
        Route::post('/acc/banks/bank-investment/group-class/get-companytitlebyid', [BankReconciliationController::class, 'getcompanytitlebyid_forbankinvestmentgroupclass'])->name('getcompanytitlebyid-forbankinvestmentgroupclass');
        Route::post('/acc/banks/bank-investment/group-class/get-investmenttitlebyid', [BankReconciliationController::class, 'getinvestmenttitlebyid_forbankinvestmentgroupclass'])->name('getinvestmenttitlebyid-forbankinvestmentgroupclass');
        Route::post('/acc/banks/bank-investment/group-class/get-investmenttypetitlebyid', [BankReconciliationController::class, 'getinvestmenttypetitlebyid_forbankinvestmentgroupclass'])->name('getinvestmenttypetitlebyid-forbankinvestmentgroupclass');
        Route::post('/acc/banks/bank-investment/group-class/get-investmentgrouptitlebyid', [BankReconciliationController::class, 'getinvestmentgrouptitlebyid_forbankinvestmentgroupclass'])->name('getinvestmentgrouptitlebyid-forbankinvestmentgroupclass');
        Route::post('/acc/banks/bank-investment/group-class/checkduplicatedatabankinvestmentgroupclass', [BankReconciliationController::class, 'checkduplicatedata_forbankinvestmentgroupclass'])->name('checkduplicatedata-forbankinvestmentgroupclass');


        // Create Bank Investment Item//
        Route::get('/list/bank-investment/item', [BankReconciliationController::class, 'bankInvestmentItemList'])->name('bankInvestmentItem.list');
        Route::get('/form/bank-investment/item', [BankReconciliationController::class, 'bankInvestmentItemForm'])->name('bankInvestmentItem.form');
        Route::get('/edit/bank-investment/item', [BankReconciliationController::class, 'bankInvestmentItemEdit'])->name('bankInvestmentItem.edit');
        Route::post('/submit/bank-investment/item', [BankReconciliationController::class, 'bankInvestmentItemSubmit'])->name('bankInvestmentItem.submit');
        Route::post('/acc/banks/bank-investment/item/get-companytitlebyid', [BankReconciliationController::class, 'getcompanytitlebyid_forbankinvestmentitem'])->name('getcompanytitlebyid-forbankinvestmentitem');
        Route::post('/acc/banks/bank-investment/item/get-investmenttitlebyid', [BankReconciliationController::class, 'getinvestmenttitlebyid_forbankinvestmentitem'])->name('getinvestmenttitlebyid-forbankinvestmentitem');
        Route::post('/acc/banks/bank-investment/item/get-investmenttypetitlebyid', [BankReconciliationController::class, 'getinvestmenttypetitlebyid_forbankinvestmentitem'])->name('getinvestmenttypetitlebyid-forbankinvestmentitem');
        Route::post('/acc/banks/bank-investment/item/get-investmentgrouptitlebyid', [BankReconciliationController::class, 'getinvestmentgrouptitlebyid_forbankinvestmentitem'])->name('getinvestmentgrouptitlebyid-forbankinvestmentitem');
        Route::post('/acc/banks/bank-investment/item/get-investmentgroupclasstitlebyid', [BankReconciliationController::class, 'getinvestmentgroupclasstitlebyid_forbankinvestmentitem'])->name('getinvestmentgroupclasstitlebyid-forbankinvestmentitem');
        Route::post('/acc/banks/bank-investment/item/get-investmentgltitlebyid', [BankReconciliationController::class, 'getinvestmentgltitlebyid_forbankinvestmentitem'])->name('getinvestmentgltitlebyid-forbankinvestmentitem');
        Route::post('/acc/banks/bank-investment/item/checkduplicatedatabankinvestmentitem', [BankReconciliationController::class, 'checkduplicatedata_forbankinvestmentitem'])->name('checkduplicatedata-forbankinvestmentitem');




        // ******************************************** Bank Reconciliation End ******************************************** //






        // ******************************************** Utility Management System Start ******************************************** //





        // Create Head of Utility //
        Route::get('/list/utility/head/code', [UtilityController::class, 'u_headList'])->name('u_head.list');
        Route::get('/form/utility/head/code', [UtilityController::class, 'u_headForm'])->name('u_head.form');
        Route::post('/submit/utility/head/code', [UtilityController::class, 'u_headSubmit'])->name('u_head.submit');
        Route::post('/acc/utility/head/get-companytitlebyid', [UtilityController::class, 'getcompanytitlebyid_u_head'])->name('getcompanytitlebyid-u_head');
        Route::post('/acc/utility/head/checkduplicatedatabankcode', [UtilityController::class, 'checkduplicatedata_u_head'])->name('checkduplicatedata-u_head');


        // Create Utility Type //
        Route::get('/list/utility/type', [UtilityController::class, 'typeList'])->name('u_type.list');
        Route::get('/form/utility/type', [UtilityController::class, 'typeForm'])->name('u_type.form');
        Route::post('/submit/utility/type', [UtilityController::class, 'u_typeSubmit'])->name('u_type.submit');
        Route::post('/acc/utility/type/get-companytitlebyid', [UtilityController::class, 'getcompanytitlebyid_u_type'])->name('getcompanytitlebyid.utype');
        Route::post('/acc/utility/type/get-utilityheadbyid', [UtilityController::class, 'getutilityheadbyid_u_type'])->name('getutilityheadbyid-u_type');
        Route::post('/acc/utility/type/get-utilitygroupbyid', [UtilityController::class, 'getutilitygroupbyid_u_type'])->name('getutilitygroupbyid_u_type');
        Route::post('/acc/utility/type/checkduplicatedatatypecode', [UtilityController::class, 'checkduplicatedata_u_type'])->name('checkduplicatedata-u_type');


        // Create Utility Group //
        Route::get('/list/utility/group', [UtilityController::class, 'utilityGroupList'])->name('utilityGroup.list');
        Route::get('/form/utility/group', [UtilityController::class, 'utilityGroupForm'])->name('utilityGroup.form');
        Route::post('/submit/utility/group', [UtilityController::class, 'utilityGroupSubmit'])->name('utilityGroup.submit');
        Route::post('/acc/utility/group/get-companytitlebyid', [UtilityController::class, 'getcompanytitlebyid_forutilitygroup'])->name('getcompanytitlebyid-forutilitygroup');
        Route::post('/acc/utility/group/get-utilityheadbyid', [UtilityController::class, 'getutilityheadbyid_forutilitygroup'])->name('getutilityheadbyid-forutilitygroup');
        Route::post('/acc/utility/group/get-utilitytypebyid', [UtilityController::class, 'getutilitytypebyid_forutilitygroup'])->name('getutilitytypebyid-forutilitygroup');
        Route::post('/acc/utility/group/checkduplicatedatautilitygroup', [UtilityController::class, 'checkduplicatedata_for_utilitygroup'])->name('checkduplicatedata_for_utilitygroup');


        // Create Assign Item And Vendor Account To Utility Type //
        Route::get('/list/assign-item/vendor-account', [UtilityController::class, 'assignItemVendorAccList'])->name('assignItemVendorAccList.list');
        Route::get('/form/assign-item/vendor-account', [UtilityController::class, 'assignItemVendorAccForm'])->name('assignItemVendorAccList.form');
        Route::post('/submit/assign-item/assign-item/vendor-account', [UtilityController::class, 'assignItemVendorAccSubmit'])->name('assignItemVendor.submit');
        Route::post('/acc/assign-item/get-companytitlebyid', [UtilityController::class, 'getcompanytitlebyid_ass_item_vendor_acc'])->name('getcompanytitlebyid-assignItemVendorAcc');
        Route::post('/acc/assign-item/get-utilityheadbyid', [UtilityController::class, 'getheadtitlebyid_ass_item_vendor_acc'])->name('getutilityheadbyid_ass_item_vendor_acc');
        Route::post('/acc/assign-item/get-utilitytypebyid', [UtilityController::class, 'getutilitytypetitlebyid_ass_item_vendor_acc'])->name('getutilitytypetitlebyid_ass_item_vendor_acc');
        Route::post('/acc/assign-item/get-assignsubglbyid', [UtilityController::class, 'getassignsubglbyid_ass_item_vendor_acc'])->name('getassignsubglbyid_ass_item_vendor_acc');
        Route::post('/acc/assign-item/get-assignvendorbyid', [UtilityController::class, 'getassignvendorbyid_ass_item_vendor_acc'])->name('getassignvendorbyid_ass_item_vendor_acc');
        Route::post('/acc/assign-item/checkduplicatedatatypecode', [UtilityController::class, 'checkduplicatedata_u_type'])->name('checkduplicatedata-assignItemVendorAccList');


        // Create Assign Consumer Number To Cost Center //
        Route::get('/list/assign-consumer/cost-center', [UtilityController::class, 'assignConsumerCostCenterList'])->name('assignConsumerCostCenter.list');
        Route::get('/form/assign-consumer/cost-center', [UtilityController::class, 'assignConsumerCostCenterForm'])->name('assignConsumerCostCenter.form');
        Route::get('/edit/assign-consumer/cost-center', [UtilityController::class, 'assignConsumerCostCenterEdit'])->name('assignConsumerCostCenter.edit');
        Route::post('/update/assign-consumer/cost-center', [UtilityController::class, 'assignConsumerCostCenterUpdate'])->name('assignConsumerCostCenter.update');
        Route::post('/submit/assign-consumer/cost-center', [UtilityController::class, 'assignConsumerCostCenterSubmit'])->name('assignConsumerCostCenter.submit');

        Route::post('/acc/assign-consumer/cost-center/get-companytitlebyid', [UtilityController::class, 'getcompanytitlebyid_for_consumerno_costcenter'])->name('getcompanytitlebyid_for_consumerno_costcenter');
        Route::post('/acc/assign-consumer/cost-center/get-projecttitlebyid', [UtilityController::class, 'getprojecttitlebyid_for_consumerno_costcenter'])->name('getprojecttitlebyid_for_consumerno_costcenter');
        Route::post('/acc/assign-consumer/cost-center/get-facultytitlebyid', [UtilityController::class, 'getfacultytitlebyid_for_consumerno_costcenter'])->name('getfacultytitlebyid_for_consumerno_costcenter');
        Route::post('/acc/assign-consumer/cost-center/get-institutetitlebyid', [UtilityController::class, 'getinstitutetitlebyid_for_consumerno_costcenter'])->name('getinstitutetitlebyid_for_consumerno_costcenter');
        Route::post('/acc/assign-consumer/cost-center/get-departmenttitlebyid', [UtilityController::class, 'getdepartmenttitlebyid_for_consumerno_costcenter'])->name('getdepartmenttitlebyid_for_consumerno_costcenter');
        Route::post('/acc/assign-consumer/cost-center/get-headtitlebyid', [UtilityController::class, 'getheadtitlebyid_for_consumerno_costcenter'])->name('getheadtitlebyid_for_consumerno_costcenter');
        Route::post('/acc/assign-consumer/cost-center/get-utilitygroupbyid', [UtilityController::class, 'getutilitygroupbyid_for_consumerno_costcenter'])->name('getutilitygroupbyid_for_consumerno_costcenter');
        Route::post('/acc/assign-consumer/cost-center/get-utilitytitlebyid', [UtilityController::class, 'getutilitytitlebyid_for_consumerno_costcenter'])->name('getutilitytitlebyid_for_consumerno_costcenter');
        Route::post('/acc/assign-consumer/cost-center/get-consumertitlebyid', [UtilityController::class, 'getconsumertitlebyid_for_consumerno_costcenter'])->name('getconsumertitlebyid_for_consumerno_costcenter');
        Route::post('/acc/assign-consumer/cost-center/checkduplicatedataassign-consumer', [UtilityController::class, 'checkduplicatedata_for_assign_consumer'])->name('checkduplicatedata_assign_consumer');

        // Cost Center Report //
        Route::get('/report/assign-consumer/cost-center', [UtilityController::class, 'assignConsumerCostCenterReport'])->name('assignConsumerCostCenter.report');
        Route::post('/company/assign-consumer/cost-center', [UtilityController::class, 'assignConsumerCostCenterCompany'])->name('assignConsumerCostCenter.company');
        Route::get('/pdf/assign-consumer/cost-center', [UtilityController::class, 'assignConsumerCostCenterPDF'])->name('assignConsumerCostCenter.pdf');
        Route::post('/getinstitutebyproject/assign-consumer/cost-center', [UtilityController::class, 'get_getinstitutebyproject_forcostcenter'])->name('assignConsumerCostCenter.getinstitute');
        Route::post('/getdeptbyfaculty/assign-consumer/cost-center', [UtilityController::class, 'get_getdeptbyfaculty_forcostcenter'])->name('assignConsumerCostCenter.getdepartment');
        // Route::post('/getinstitutetitlebyid/assign-consumer/cost-center', [UtilityController::class, 'getinstitutetitlebyid_forcostcenter'])->name('getinstitutetitlebyid_for_consumerno_costcenter');
        // Route::post('/assign-consumer/cost-center/getpackagename/{projectCode}', [UtilityController::class, 'getProjectName'])->name('assignConsumerCostCenter.getpackagename');





        //Create Consumer Number
        Route::get('/list/consumer/number', [UtilityController::class, 'consumerNmuberAccList'])->name('consumerNumber.list');
        Route::get('/form/consumer/number', [UtilityController::class, 'consumerNumberAccForm'])->name('consumerNumber.form');
        Route::post('/submit/consumer/number', [UtilityController::class, 'CunsumerNoSubmit'])->name('consumerNumber.submit');
        Route::post('/acc/consumer/type/get-companytitlebyid', [UtilityController::class, 'getcompanytitlebyid_for_consumer_no'])->name('getcompanytitlebyid-forConsumerNo');
        Route::post('/acc/consumer/number/get-headtitlebyid', [UtilityController::class, 'getheadtitlebyid_for_consumer_no'])->name('getheadtitlebyid-forConsumerNo');
        Route::post('/acc/consumer/number/get-utilitygrouptitlebyid', [UtilityController::class, 'getutilitygrouptitlebyid_for_consumer_no'])->name('getutilitygrouptitlebyid-forConsumerNo');
        Route::post('/acc/consumer/number/get-utilitytypetitlebyid', [UtilityController::class, 'getutilitytypetitlebyid_for_consumer_no'])->name('getutilitytypetitlebyid-forConsumerNo');
        Route::post('/acc/utility/type/get-checkAssignSubGlAccCodebyId', [UtilityController::class, 'checkAssignSubGlAccCodebyId'])->name('checkAssignSubGlAccCodebyId');
        Route::post('/acc/utility/type/getutilityVendorCodeById', [UtilityController::class, 'getutilityVendorCodeById'])->name('getutilityVendor-Code-By-Id');
        Route::post('/acc/consumer/number/checkduplicatedatabankcode', [UtilityController::class, 'checkduplicatedata_for_consumer_no'])->name('checkduplicatedata-for_consumer_no');


        // Utility Financial Advice //
        Route::get('/list/utility_financial_advice', [UtilityController::class, 'UtilityFinancialAdviceList'])->name('UtilityFinancialAdvice.List');
        Route::get('/form/utility_financial_advice', [UtilityController::class, 'UtilityFinancialAdviceForm'])->name('UtilityFinancialAdvice.form');
        // Route::get('/report/utility_financial_advice', [UtilityController::class, 'UtilityFinancialAdviceReport'])->name('UtilityFinancialAdvice.report');
        Route::post('/acc/utility_financial_advice/get-getconsumerbyid_for_financial_advice', [UtilityController::class, 'getconsumerbyid_for_financial_advice'])->name('getconsumerbyid-forfinancial_advice');
        Route::get('/view-bill/utility_financial_advice', [UtilityController::class, 'UtilityFinancialAdviceViewBill'])->name('UtilityFinancialAdvice.viewbill');
        Route::post('/submit/utility_financial_advice', [UtilityController::class, 'UtilityFinancialAdviceSubmit'])->name('UtilityFinancialAdvice.submit');


        // Utility Register //
        Route::get('/list/utility_register', [UtilityController::class, 'utilityRegisterList'])->name('utilityRegister.List');
        Route::get('/form/utility_register', [UtilityController::class, 'utilityRegisterForm'])->name('utilityRegister.form');
        Route::get('/view-bill/utility_register/{ufa_id}', [UtilityController::class, 'utilityRegisterViewBill'])->name('utilityRegister.viewbill');
        Route::post('/acc/utility_register/get-accounttitlebyid', [UtilityController::class, 'getaccounttitlebyidforregiter'])->name('utilityRegister.company');
        Route::post('/acc/utility_register/mergepdf', [UtilityController::class, 'MergeBillPDF'])->name('utilityRegister.MergeBillPDF');






        // **************************************** Utility Management System End **************************************** //







        // **************************************** Transport Management System Start **************************************** //




        // Head Of Transport //
        Route::get('/list/head_of_transport/code', [TransportController::class, 'headofTransportList'])->name('headofTransport.list');
        Route::get('/form/head_of_transport/code', [TransportController::class, 'headofTransportForm'])->name('headofTransport.form');
        Route::get('/pdf/head_of_transport/code', [TransportController::class, 'headofTransportPDF'])->name('headofTransport.pdf');
        Route::get('/edit/head_of_transport/code', [TransportController::class, 'headofTransportEdit'])->name('headofTransport.edit');
        Route::post('/submit/head_of_transport/code', [TransportController::class, 'headofTransportSubmit'])->name('headofTransport.submit');
        Route::post('/acc/head_of_transport/code/get-companytitlebyid', [TransportController::class, 'getcompanytitlebyid_forheadofTransport'])->name('getcompanytitlebyid_forheadofTransport');
        Route::post('/acc/head_of_transport/code/checkduplicatedata_forheadofTransport', [TransportController::class, 'checkduplicatedata_forheadofTransport'])->name('checkduplicatedata-for_headofTransport');


        // Transport Type //
        Route::get('/list/transport/type', [TransportController::class, 'transportTypeList'])->name('transportType.list');
        Route::get('/form/transport/type', [TransportController::class, 'transportTypeForm'])->name('transportType.form');
        Route::get('/pdf/transport/type', [TransportController::class, 'transportTypePDF'])->name('transportType.pdf');
        Route::get('/edit/transport/type', [TransportController::class, 'transportTypeEdit'])->name('transportType.edit');
        Route::post('/submit/transport/type', [TransportController::class, 'transportTypeSubmit'])->name('transportType.submit');
        Route::post('/acc/transport/type/get-companytitlebyid', [TransportController::class, 'getcompanytitlebyid_fortransportType'])->name('getcompanytitlebyid_fortransportType');
        Route::post('/acc/transport/type/get-head_of_transporttitlebyid', [TransportController::class, 'gethead_of_transporttitlebyid_fortransportType'])->name('gethead_of_transporttitlebyid_fortransportType');
        Route::post('/acc/transport/type/checkduplicatedata_fortransportType', [TransportController::class, 'checkduplicatedata_fortransportType'])->name('checkduplicatedata-for_transportType');


        // Transport Nature //
        Route::get('/list/transport/nature', [TransportController::class, 'transportNatureList'])->name('transportNature.list');
        Route::get('/form/transport/nature', [TransportController::class, 'transportNatureForm'])->name('transportNature.form');
        Route::get('/edit/transport/nature', [TransportController::class, 'transportNatureEdit'])->name('transportNature.edit');
        Route::post('/submit/transport/nature', [TransportController::class, 'transportNatureSubmit'])->name('transportNature.submit');
        Route::post('/acc/transport/nature/get-companytitlebyid', [TransportController::class, 'getcompanytitlebyid_fortransportNature'])->name('getcompanytitlebyid_fortransportNature');
        Route::post('/acc/transport/nature/get-head_of_transporttitlebyid', [TransportController::class, 'gethead_of_transporttitlebyid_fortransportNature'])->name('gethead_of_transporttitlebyid_fortransportNature');
        Route::post('/acc/transport/nature/checkduplicatedata_fortransportNature', [TransportController::class, 'checkduplicatedata_fortransportNature'])->name('checkduplicatedata-for_transportNature');


        // Route Number //
        Route::get('/list/route/number', [TransportController::class, 'routeNumberList'])->name('routeNumber.list');
        Route::get('/form/route/number', [TransportController::class, 'routeNumberForm'])->name('routeNumber.form');
        Route::get('/edit/route/number', [TransportController::class, 'routeNumberEdit'])->name('routeNumber.edit');
        Route::post('/submit/route/number', [TransportController::class, 'routeNumberSubmit'])->name('routeNumber.submit');
        Route::post('/acc/route/number/get-companytitlebyid', [TransportController::class, 'getcompanytitlebyid_forroutetNumber'])->name('getcompanytitlebyid_forrouteNumber');
        Route::post('/acc/route/number/get-head_of_transporttitlebyid', [TransportController::class, 'gethead_of_transporttitlebyid_forrouteNumber'])->name('gethead_of_transporttitlebyid_forrouteNumber');
        Route::post('/acc/route/number/get-transporttypetitlebyid', [TransportController::class, 'gettransporttypetitlebyid_forrouteNumber'])->name('gettransporttypetitlebyid_forrouteNumber');
        Route::post('/acc/route/number/checkduplicatedata_forrouteNumber', [TransportController::class, 'checkduplicatedata_forrouteNumber'])->name('checkduplicatedata-for_routeNumber');


        // Maintain Route //
        Route::get('/list/maintain/route', [TransportController::class, 'maintainRouteList'])->name('maintainRoute.list');
        Route::get('/form/maintain/route', [TransportController::class, 'maintainRouteForm'])->name('maintainRoute.form');
        Route::get('/edit/maintain/route', [TransportController::class, 'maintainRouteEdit'])->name('maintainRoute.edit');
        Route::post('/submit/maintain/route', [TransportController::class, 'maintainRouteSubmit'])->name('maintainRoute.submit');
        Route::post('/acc/maintain/route/get-companytitlebyid', [TransportController::class, 'getcompanytitlebyid_formaintainRoute'])->name('getcompanytitlebyid_formaintainRoute');
        Route::post('/acc/maintain/route/get-head_of_transporttitlebyid', [TransportController::class, 'gethead_of_transporttitlebyid_formaintainRoute'])->name('gethead_of_transporttitlebyid_formaintainRoute');
        Route::post('/acc/maintain/route/checkduplicatedata_formaintainRoute', [TransportController::class, 'checkduplicatedata_formaintainRoute'])->name('checkduplicatedata-for_maintainRoute');


        // Assign Route Number //
        Route::get('/list/assign_route_number/to', [TransportController::class, 'assignRouteNumberList'])->name('assignRouteNumber.list');
        Route::get('/form/assign_route_number/to', [TransportController::class, 'assignRouteNumberForm'])->name('assignRouteNumber.form');
        Route::get('/edit/assign_route_number/to', [TransportController::class, 'assignRouteNumberEdit'])->name('assignRouteNumber.edit');
        Route::post('/submit/assign_route_number/to', [TransportController::class, 'assignRouteNumberSubmit'])->name('assignRouteNumber.submit');
        Route::post('/acc/assign_route_number/to/get-companytitlebyid', [TransportController::class, 'getcompanytitlebyid_forassignRouteNumber'])->name('getcompanytitlebyid_forassignRouteNumber');
        Route::post('/acc/assign_route_number/to/get-head_of_transporttitlebyid', [TransportController::class, 'gethead_of_transporttitlebyid_forassignRouteNumber'])->name('gethead_of_transporttitlebyid_forassignRouteNumber');
        Route::post('/acc/assign_route_number/to/get-route_numbertitlebyid', [TransportController::class, 'getroute_numbertitlebyid_forassignRouteNumber'])->name('getroute_numbertitlebyid_forassignRouteNumber');
        Route::post('/acc/assign_route_number/to/get-transport_typetitlebyid', [TransportController::class, 'gettransport_typetitlebyid_forassignRouteNumber'])->name('gettransport_typetitlebyid_forassignRouteNumber');
        Route::post('/acc/assign_route_number/to/get-transport_naturetitlebyid', [TransportController::class, 'gettransport_naturetitlebyid_forassignRouteNumber'])->name('gettransport_naturetitlebyid_forassignRouteNumber');
        Route::post('/acc/assign_route_number/to/checkduplicatedata_forassignRouteNumber', [TransportController::class, 'checkduplicatedata_forassignRouteNumber'])->name('checkduplicatedata-for_assignRouteNumber');


        // Maintain Vehicle List With Vehicle Details //
        Route::get('/list/maintain_vehicle', [TransportController::class, 'maintainVehicleList'])->name('maintainVehicle.list');
        Route::get('/form/maintain_vehicle', [TransportController::class, 'maintainVehicleForm'])->name('maintainVehicle.form');
        Route::get('/edit/maintain_vehicle', [TransportController::class, 'maintainVehicleEdit'])->name('maintainVehicle.edit');
        Route::post('/submit/maintain_vehicle', [TransportController::class, 'maintainVehicleSubmit'])->name('maintainVehicle.submit');
        Route::post('/acc/maintain_vehicle/get-companytitlebyid', [TransportController::class, 'getcompanytitlebyid_formaintainVehicle'])->name('getcompanytitlebyid_formaintainVehicle');
        Route::post('/acc/maintain_vehicle/to/get-head_of_transporttitlebyid', [TransportController::class, 'gethead_of_transporttitlebyid_formaintainVehicle'])->name('gethead_of_transporttitlebyid_formaintainVehicle');
        Route::post('/acc/maintain_vehicle/get-route_numbertitlebyid', [TransportController::class, 'getroute_numbertitlebyid_formaintainVehicle'])->name('getroute_numbertitlebyid_formaintainVehicle');
        Route::post('/acc/maintain_vehicle/get-transport_typetitlebyid', [TransportController::class, 'gettransport_typetitlebyid_formaintainVehicle'])->name('gettransport_typetitlebyid_formaintainVehicle');
        Route::post('/acc/maintain_vehicle/get-transport_naturetitlebyid', [TransportController::class, 'gettransport_naturetitlebyid_formaintainVehicle'])->name('gettransport_naturetitlebyid_formaintainVehicle');
        Route::post('/acc/maintain_vehicle/checkduplicatedata_formaintainVehicle', [TransportController::class, 'checkduplicatedata_formaintainVehicle'])->name('checkduplicatedata-for_maintainVehicle');


        // Assign Employees Grade To Allow Vehicles //
        Route::get('/list/assign_employees_grade_vehicle', [TransportController::class, 'assignEmployeesGradeVehicleList'])->name('assignEmployeesGradeVehicle.list');
        Route::get('/form/assign_employees_grade_vehicle', [TransportController::class, 'assignEmployeesGradeVehicleForm'])->name('assignEmployeesGradeVehicle.form');
        Route::get('/edit/assign_employees_grade_vehicle', [TransportController::class, 'assignEmployeesGradeVehicleEdit'])->name('assignEmployeesGradeVehicle.edit');
        Route::post('/submit/assign_employees_grade_vehicle', [TransportController::class, 'assignEmployeesGradeVehicleSubmit'])->name('assignEmployeesGradeVehicle.submit');
        Route::post('/acc/assign_employees_grade_vehicle/get-companytitlebyid', [TransportController::class, 'getcompanytitlebyid_forassignEmployeesGradeVehicle'])->name('getcompanytitlebyid_forassignEmployeesGradeVehicle');
        Route::post('/acc/assign_employees_grade_vehicle/to/get-head_of_transporttitlebyid', [TransportController::class, 'gethead_of_transporttitlebyid_forassignEmployeesGradeVehicle'])->name('gethead_of_transporttitlebyid_forassignEmployeesGradeVehicle');
        Route::post('/acc/assign_employees_grade_vehicle/get-route_numbertitlebyid', [TransportController::class, 'getroute_numbertitlebyid_forassignEmployeesGradeVehicle'])->name('getroute_numbertitlebyid_forassignEmployeesGradeVehicle');
        Route::post('/acc/assign_employees_grade_vehicle/get-transport_typetitlebyid', [TransportController::class, 'gettransport_typetitlebyid_forassignEmployeesGradeVehicle'])->name('gettransport_typetitlebyid_forassignEmployeesGradeVehicle');
        Route::post('/acc/assign_employees_grade_vehicle/get-transport_naturetitlebyid', [TransportController::class, 'gettransport_naturetitlebyid_forassignEmployeesGradeVehicle'])->name('gettransport_naturetitlebyid_forassignEmployeesGradeVehicle');
        Route::post('/acc/assign_employees_grade_vehicle/checkduplicatedata_forassignEmployeesGradeVehicle', [TransportController::class, 'checkduplicatedata_forassignEmployeesGradeVehicle'])->name('checkduplicatedata-for_assignEmployeesGradeVehicle');


        // Set Staff In Vehicles For Pick & Drop //
        Route::get('/list/set_staff_vehicle_pick_drop', [TransportController::class, 'setStaffVehicleList'])->name('assignEmployeesGradeVehicle.list');
        Route::get('/form/set_staff_vehicle_pick_drop', [TransportController::class, 'setStaffVehicleForm'])->name('assignEmployeesGradeVehicle.form');
        Route::get('/edit/set_staff_vehicle_pick_drop', [TransportController::class, 'setStaffVehicleEdit'])->name('assignEmployeesGradeVehicle.edit');
        Route::post('/submit/set_staff_vehicle_pick_drop', [TransportController::class, 'setStaffVehicleSubmit'])->name('assignEmployeesGradeVehicle.submit');
        Route::post('/acc/set_staff_vehicle_pick_drop/get-companytitlebyid', [TransportController::class, 'getcompanytitlebyid_forsetStaffVehicle'])->name('getcompanytitlebyid_forsetStaffVehicle');
        Route::post('/acc/set_staff_vehicle_pick_drop/get-transport_typetitlebyid', [TransportController::class, 'gettransport_typetitlebyid_forsetStaffVehicle'])->name('gettransport_typetitlebyid_forsetStaffVehicle');
        Route::post('/acc/set_staff_vehicle_pick_drop/get-transport_naturetitlebyid', [TransportController::class, 'gettransport_naturetitlebyid_forsetStaffVehicle'])->name('gettransport_naturetitlebyid_forsetStaffVehicle');
        Route::post('/acc/set_staff_vehicle_pick_drop/get-route_numbertitlebyid', [TransportController::class, 'getroute_numbertitlebyid_forsetStaffVehicle'])->name('getroute_numbertitlebyid_forsetStaffVehicle');
        Route::post('/acc/set_staff_vehicle_pick_drop/get-employee_numbertitlebyid', [TransportController::class, 'getemployee_numbertitlebyid_forsetStaffVehicle'])->name('getemployee_numbertitlebyid_forsetStaffVehicle');
        Route::post('/acc/set_staff_vehicle_pick_drop/checkduplicatedata_forsetStaffVehicle', [TransportController::class, 'checkduplicatedata_forsetStaffVehicle'])->name('checkduplicatedata-for_setStaffVehicle');


        // Create Transport Agreement //
        Route::get('/list/transport_agreement', [TransportController::class, 'transportAgreementList'])->name('transportAgreement.list');
        Route::get('/form/transport_agreement', [TransportController::class, 'transportAgreementForm'])->name('transportAgreement.form');
        Route::get('/edit/transport_agreement', [TransportController::class, 'transportAgreementEdit'])->name('transportAgreement.edit');
        Route::post('/submit/transport_agreement', [TransportController::class, 'transportAgreementSubmit'])->name('transportAgreement.submit');
        Route::post('/acc/transport_agreement/get-companytitlebyid', [TransportController::class, 'getcompanytitlebyid_fortransportAgreement'])->name('getcompanytitlebyid_fortransportAgreement');
        Route::post('/acc/transport_agreement/get-head_of_transporttitlebyid', [TransportController::class, 'gethead_of_transporttitlebyid_fortransportAgreement'])->name('gethead_of_transporttitlebyid_fortransportAgreement');
        Route::post('/acc/transport_agreement/get-transport_typetitlebyid', [TransportController::class, 'gettransport_typetitlebyid_fortransportAgreement'])->name('gettransport_typetitlebyid_fortransportAgreement');
        Route::post('/acc/transport_agreement/get-transport_naturetitlebyid', [TransportController::class, 'gettransport_naturetitlebyid_fortransportAgreement'])->name('gettransport_naturetitlebyid_fortransportAgreement');
        Route::post('/acc/transport_agreement/checkduplicatedata_fortransportAgreement', [TransportController::class, 'checkduplicatedata_fortransportAgreement'])->name('checkduplicatedata-for_transportAgreement');


        // Add Vehicle Into Agreement //
        Route::get('/list/vehicle_agreement', [TransportController::class, 'vehicleAgreementList'])->name('vehicleAgreement.list');
        Route::get('/form/vehicle_agreement', [TransportController::class, 'vehicleAgreementForm'])->name('vehicleAgreement.form');
        Route::get('/edit/vehicle_agreement', [TransportController::class, 'vehicleAgreementEdit'])->name('vehicleAgreement.edit');
        Route::post('/submit/vehicle_agreement', [TransportController::class, 'vehicleAgreementSubmit'])->name('vehicleAgreement.submit');
        Route::post('/acc/vehicle_agreement/get-companytitlebyid', [TransportController::class, 'getcompanytitlebyid_forvehicleAgreement'])->name('getcompanytitlebyid_forvehicleAgreement');
        Route::post('/acc/vehicle_agreement/get-head_of_transporttitlebyid', [TransportController::class, 'gethead_of_transporttitlebyid_forvehicleAgreement'])->name('gethead_of_transporttitlebyid_forvehicleAgreement');
        Route::post('/acc/vehicle_agreement/get-transport_typetitlebyid', [TransportController::class, 'gettransport_typetitlebyid_forvehicleAgreement'])->name('gettransport_typetitlebyid_forvehicleAgreement');
        Route::post('/acc/vehicle_agreement/get-transport_naturetitlebyid', [TransportController::class, 'gettransport_naturetitlebyid_forvehicleAgreement'])->name('gettransport_naturetitlebyid_forvehicleAgreement');
        Route::post('/acc/vehicle_agreement/checkduplicatedata_forvehicleAgreement', [TransportController::class, 'checkduplicatedata_forvehicleAgreement'])->name('checkduplicatedata-for_vehicleAgreement');




        // **************************************** Transport Management System End **************************************** //





        //*****Finance Management*******

        // Report Extra
        Route::get('/finance/student/report', 'Accounts\ReportsController@finance_student_report')->name('finance-student-report');

        Route::get('/income/schedule/education', 'Accounts\ReportsController@incomeScheduleEducation')->name('income-schedule-education');
        Route::get('/income/schedule/education/getData', 'Accounts\ReportsController@incomeScheduleEducationGetData')->name('get-data-income-schedule-education');

        Route::get('/income/schedule/transport', 'Accounts\ReportsController@incomeScheduleTransport')->name('income-schedule-transport');
        Route::get('/income/schedule/transport/getData', 'Accounts\ReportsController@incomeScheduleTransportGetData')->name('get-data-income-schedule-transport');

        Route::get('/income/schedule/hostel', 'Accounts\ReportsController@incomeScheduleHostel')->name('income-schedule-hostel');
        Route::get('/income/schedule/hostel/getData', 'Accounts\ReportsController@incomeScheduleHostelGetData')->name('get-data-income-schedule-hostel');


        Route::get('/Scheduling/classmonitoring/print/stu/attendence', 'Scheduling\ClassMonitoringController@index')->name('classMonitoring.index');
        Route::post('/Scheduling/classmonitoring/print/stu/attendence/deptInput', 'Scheduling\ClassMonitoringController@ajaxForDeptInput')->name('prn-att-dept-input');
        Route::post('/Scheduling/classmonitoring/print/stu/attendence/prgmInput', 'Scheduling\ClassMonitoringController@ajaxForPrgmInput')->name('prn-att-prgm-input');
        Route::post('/Scheduling/classmonitoring/print/stu/attendence/SemInput', 'Scheduling\ClassMonitoringController@ajaxForSemInput')->name('prn-att-sem-input');
        Route::post('/Scheduling/classmonitoring/print/stu/attendence/ClassCode', 'Scheduling\ClassMonitoringController@ajaxForSClassCodeInput')->name('prn-att-classcode-input');
        Route::get('/Scheduling/classmonitoring/print/stu/attendence/data/pdf', 'Scheduling\ClassMonitoringController@prnStuDataPdf')->name('prn-std-data-Pdf');




        // View
        Route::get('/finance/view/search/post', 'Accounts\FinanceManagement\financeController@finance_view_search_post')->name('finance-view-search-post');


        //Head Chart of Accountant
        Route::get('/acc/head/chart/list', 'Accounts\FinanceManagement\financeController@accHeadChartList')->name('head-chart-list');
        // Route::get('/acc/head/chart/create','Accounts\FinanceManagement\financeController@accHeadChartCreate')->name('head-chart-create');
        // Route::post('/acc/head/chart/store','Accounts\FinanceManagement\financeController@accHeadChartStore')->name('head-chart-store');
        Route::post('/acc/head/chart/check-headaccountid', 'Accounts\FinanceManagement\financeController@checkheadacctitle')->name('head-chart-account-check-headaccountid');
        Route::get('/acc/head/chart/edit', 'Accounts\FinanceManagement\financeController@accHeadChartEdit')->name('head-chart-edit');
        Route::post('/acc/head/chart/update', 'Accounts\FinanceManagement\financeController@accHeadChartUpdate')->name('head-chart-update');
        Route::post('/acc/head/chart/check-headaccountidtitle', 'Accounts\FinanceManagement\financeController@checkheadaccidtitle')->name('head-chart-account-check-headaccountidtitle');


        //Chart of Accountant
        Route::get('/acc/chart/list', 'Accounts\FinanceManagement\financeController@accChartList')->name('chart-list');
        Route::get('/acc/chart/create', 'Accounts\FinanceManagement\financeController@accChartCreate')->name('chart-create');
        Route::post('/acc/chart/store', 'Accounts\FinanceManagement\financeController@accChartStore')->name('chart-store');
        Route::get('/acc/chart/edit', 'Accounts\FinanceManagement\financeController@accChartEdit')->name('chart-edit');
        Route::post('/acc/chart/update', 'Accounts\FinanceManagement\financeController@accChartUpdate')->name('chart-update');
        Route::post('/acc/chart/check-accountidtitle', 'Accounts\FinanceManagement\financeController@checkaccidtitle')->name('chart-account-check-accountidtitle');

        //inventory Management
        //head
        Route::get('/inventory/head', 'InvertoryController@headForm')->name('inventory-head-form');
        Route::post('/inventory/head/store', 'InvertoryController@headStore')->name('inventory-head-store');
        //group
        Route::get('/inventory/group', 'InvertoryController@groupForm')->name('inventory-group-form');
        Route::post('/inventory/group/store', 'InvertoryController@groupStore')->name('inventory-group-store');
        //type
        Route::get('/inventory/type', 'InvertoryController@typeForm')->name('inventory-type-form');
        Route::post('/inventory/type/store', 'InvertoryController@typeStore')->name('inventory-type-store');
        //store requistion
        Route::get('/inventory/store/requisition', 'InvertoryController@storeRequisitionForm')->name('store-requisition-form');
        Route::post('/inventory/store/requisition/store', 'InvertoryController@storeRequisitionStore')->name('store-requisition-store');
        Route::post('/inventory/store/requisition/detail', 'InvertoryController@storeRequisitionDetail')->name('store-requisition-detail');
        Route::get('/inventory/store/requisition/print/{id}', 'InvertoryController@storeRequisitionPrint')->name('store-requisition-print');
        //item issuance
        // Route::get('/inventory/item/issuance', 'InvertoryController@itemIssuance')->name('item-issuance-form');
        Route::get('/inventory/item/issuance', 'InvertoryController@itemIssuance')->name('item-issuance-form');
        Route::post('/inventory/getDataFromGRN', 'InvertoryController@getDataFromGRN')->name('item-get-grn');
        Route::post('/inventory/item/issuance/store', 'InvertoryController@itemIssuancenStore')->name('item-issuance-store');
        Route::get('/inventory/item/issuance/print/{id}', 'InvertoryController@itemIssuancenPrint')->name('item-issuance-print');
        //Assign Chart of Account to Company
        Route::get('/acc/assigntocompany/list', 'Accounts\FinanceManagement\financeController@assigntocompanyList')->name('assigntocompany-list');
        Route::get('/acc/assigntocompany/create', 'Accounts\FinanceManagement\financeController@assigntocompanyCreate')->name('assigntocompany-create');
        Route::post('/acc/assigntocompany/store', 'Accounts\FinanceManagement\financeController@assigntocompanyStore')->name('assigntocompany-store');
        Route::get('/acc/assigntocompany/edit', 'Accounts\FinanceManagement\financeController@assigntocompanyEdit')->name('assigntocompany-edit');
        Route::post('/acc/assigntocompany/update', 'Accounts\FinanceManagement\financeController@assigntocompanyUpdate')->name('assigntocompany-update');
        Route::post('/acc/assigntocompany/get-companytitlebyid', 'Accounts\FinanceManagement\financeController@getcompanytitlebyid')->name('get-companytitlebyid');
        Route::post('/acc/assigntocompany/get-accounttitlebyid', 'Accounts\FinanceManagement\financeController@getaccounttitlebyid')->name('get-accounttitlebyid');

        // Inventory Setup

        // WAREHOUSES
        Route::get('/acc/warehouses/create', 'InvertoryController@warehouseCreate')->name('warehouse-create');
        Route::get('/acc/warehouses/ajax', 'InvertoryController@warehouseAjax')->name('warehouse-ajax');
        Route::post('/acc/warehouses/store', 'InvertoryController@warehouseStore')->name('warehouse-store');
        Route::get('/acc/warehouse/edit/{warehouse_id}', 'InvertoryController@warehouseEdit')->name('warehouse-edit');
        Route::post('/acc/warehouse/update', 'InvertoryController@warehouseUpdate')->name('warehouse-update');

        //WAREHOUSES ACCESSIBLE TO USER

        Route::get('/acc/warehousesaccessibletouser/list', 'InvertoryController@warehousesaccessibletouserCreate')->name('warehousesaccessibletouser-create');
        // Route::get('/acc/warehousesaccessibletouser/ajax', 'InvertoryController@warehousesaccessibletouserAjax')->name('warehousesaccessibletouser-ajax');
        // Route::post('/acc/warehousesaccessibletouser/store', 'InvertoryController@warehousesaccessibletouserStore')->name('warehousesaccessibletouser-store');
        // Route::get('/acc/warehousesaccessibletouser/edit/{warehouse_id}', 'InvertoryController@warehousesaccessibletouserEdit')->name('warehousesaccessibletouser-edit');
        // Route::post('/acc/warehousesaccessibletouser/update', 'InvertoryController@warehousesaccessibletouserUpdate')->name('warehousesaccessibletouser-update');

        //Products

        Route::get('/acc/products/create', 'InvertoryController@ProductsCreate')->name('products-create');
        Route::post('/acc/products/store', 'InvertoryController@ProductsStore')->name('products-store');
        Route::get('/acc/products/ajax', 'InvertoryController@ProductsAjax')->name('products-ajax');

        Route::get('/acc/products/edit/{product_id}', 'InvertoryController@productEdit')->name('products-edit');
        Route::post('/acc/products/update', 'InvertoryController@productUpdate')->name('products-update');


        // Purchase Invoice
        Route::get('/acc/purchaseinvoice/create', 'InvertoryController@purchaseInvoice')->name('purchaseinvoice-create');
        Route::post('/acc/purchaseinvoice/store', 'InvertoryController@storePurchaseInvoice')->name('purchaseinvoice-store');
        Route::get('/acc/purchase-vouchers/ajax', 'InvertoryController@purchaseInvoiceAjax')->name('purchaseinvoice-ajax');
        Route::post('/acc/purchaseinvoiceproduct/store', 'InvertoryController@storePurchaseInvoiceProducts')->name('purchaseinvoiceproduct-store');
        Route::post('/acc/purchaseinvoiceproduct/update', 'InvertoryController@updatePurchaseInvoiceProducts')->name('purchaseinvoiceproduct-update');
        Route::post('/acc/purchaseinvoice/delete-purchase', 'InvertoryController@deletePurchase')->name('purchaseinvoice-delete');
        Route::get('/acc/purchaseinvoiceproduct/get-purchase-details', 'InvertoryController@fetchProducts')->name('purchaseinvoiceproduct-fetchproduct');
        Route::get('/acc/purchaseinvoice/pdf/{id}', 'InvertoryController@purchaseInvoicePdf')->name('purchaseinvoice-pdf');

        Route::get('/purchaseinvoiceproduct-getproducts', 'InvertoryController@getProductsForPurchaseInvoice')->name('purchaseinvoiceproduct-getproducts');
        Route::post('/acc/purchaseinvoice/delete-selected-products', 'InvertoryController@deleteProducts')->name('purchaseinvoice-deleteproduct');


        // Sale Invoice
        Route::get('/acc/saleinvoice/create', 'InvertoryController@saleInvoice')->name('saleinvoice-create');
        Route::post('/acc/saleinvoice/store', 'InvertoryController@storeSaleInvoice')->name('saleinvoice-store');
        Route::get('/acc/saleinvoice/ajax', 'InvertoryController@saleInvoiceAjax')->name('saleinvoice-ajax');
        Route::post('/acc/saleinvoiceproduct/store', 'InvertoryController@storeSaleInvoiceProducts')->name('saleinvoiceproduct-store');
        Route::post('/acc/saleinvoiceproduct/delete-sale', 'InvertoryController@deleteSaleInvoice')->name('saleinvoice-delete');
        Route::get('/acc/saleinvoiceproduct/get-sale-details', 'InvertoryController@fetchProductsForSale')->name('saleinvoiceproduct-fetchproductforsale');
        Route::post('/acc/saleinvoiceproduct/delete-selected-products', 'InvertoryController@deleteSelectedProducts')->name('saleinvoiceproduct-deleeteproduct');
        Route::get('/acc/saleinvoice/pdf/{id}', 'InvertoryController@saleInvoicePdf')->name('saleinvoice-pdf');
        Route::get('/acc/saleinvoiceproduct/get-products', 'InvertoryController@getProducts')->name('saleinvoiceproduct-getproducts');


        //Stock

        Route::get('/acc/stockreport', 'InvertoryController@stockSummary')->name('stocksummary-create');


        //Assign Chart of Account to head
        Route::get('/acc/assigntohead/list', 'Accounts\FinanceManagement\financeController@assigntoheadList')->name('assigntohead-list');
        Route::get('/acc/assigntohead/create', 'Accounts\FinanceManagement\financeController@assigntoheadCreate')->name('assigntohead-create');
        Route::post('/acc/assigntohead/store', 'Accounts\FinanceManagement\financeController@assigntoheadStore')->name('assigntohead-store');
        Route::get('/acc/assigntohead/edit', 'Accounts\FinanceManagement\financeController@assigntoheadEdit')->name('assigntohead-edit');
        Route::post('/acc/assigntohead/update', 'Accounts\FinanceManagement\financeController@assigntoheadUpdate')->name('assigntohead-update');
        Route::post('/acc/assigntohead/get-companytitlebyid', 'Accounts\FinanceManagement\financeController@getcompanytitlebyid_forhead')->name('get-companytitlebyid_forhead');
        Route::post('/acc/assigntohead/get-accounttitlebyid', 'Accounts\FinanceManagement\financeController@getaccounttitlebyid_forhead')->name('get-accounttitlebyid_forhead');
        Route::post('/acc/assigntohead/get-headaccounttitlebyid', 'Accounts\FinanceManagement\financeController@getheadaccounttitlebyid_forhead')->name('get-headaccounttitlebyid_forhead');


        //Report Head Title
        Route::get('/acc/reportheadtitle/list', 'Accounts\FinanceManagement\financeController@reportheadtitleList')->name('reportheadtitle-list');
        Route::get('/acc/reportheadtitle/create', 'Accounts\FinanceManagement\financeController@reportheadtitleCreate')->name('reportheadtitle-create');
        Route::post('/acc/reportheadtitle/store', 'Accounts\FinanceManagement\financeController@reportheadtitleStore')->name('reportheadtitle-store');
        Route::get('/acc/reportheadtitle/edit', 'Accounts\FinanceManagement\financeController@reportheadtitleEdit')->name('reportheadtitle-edit');
        Route::post('/acc/reportheadtitle/update', 'Accounts\FinanceManagement\financeController@reportheadtitleUpdate')->name('reportheadtitle-update');
        Route::post('/acc/reportheadtitle/get-companytitlebyid', 'Accounts\FinanceManagement\financeController@getcompanytitlebyid_forreportheadtitle')->name('get-companytitlebyid_forreportheadtitle');
        Route::post('/acc/reportheadtitle/check-reportheadtitledata', 'Accounts\FinanceManagement\financeController@check_reportheadtitledata')->name('check-reportheadtitledata');


        //Create Report Class
        Route::get('/acc/reportclass/list', 'Accounts\FinanceManagement\financeController@reportclassList')->name('reportclass-list');
        Route::get('/acc/reportclass/create', 'Accounts\FinanceManagement\financeController@reportclassCreate')->name('reportclass-create');
        Route::post('/acc/reportclass/store', 'Accounts\FinanceManagement\financeController@reportclassStore')->name('reportclass-store');
        Route::get('/acc/reportclass/edit', 'Accounts\FinanceManagement\financeController@reportclassEdit')->name('reportclass-edit');
        Route::post('/acc/reportclass/update', 'Accounts\FinanceManagement\financeController@reportclassUpdate')->name('reportclass-update');
        Route::post('/acc/reportclass/get-companytitlebyid', 'Accounts\FinanceManagement\financeController@getcompanytitlebyid_forreportclass')->name('get-companytitlebyid_forreportclass');
        Route::post('/acc/reportclass/get-reportheadtitlebyid', 'Accounts\FinanceManagement\financeController@getreportheadtitlebyid_forreportclass')->name('get-reportheadtitlebyid_forreportclass');
        Route::post('/acc/reportclass/check-reportclassdata', 'Accounts\FinanceManagement\financeController@check_reportclassdata')->name('check-reportclassdata');


        //Create Particulars For Report Class
        Route::get('/acc/particularsforreportclass/list', 'Accounts\FinanceManagement\financeController@particularsforreportclassList')->name('particularsforreportclass-list');
        Route::get('/acc/particularsforreportclass/create', 'Accounts\FinanceManagement\financeController@particularsforreportclassCreate')->name('particularsforreportclass-create');
        Route::post('/acc/particularsforreportclass/store', 'Accounts\FinanceManagement\financeController@particularsforreportclassStore')->name('particularsforreportclass-store');
        Route::get('/acc/particularsforreportclass/edit', 'Accounts\FinanceManagement\financeController@particularsforreportclassEdit')->name('particularsforreportclass-edit');
        Route::post('/acc/particularsforreportclass/update', 'Accounts\FinanceManagement\financeController@particularsforreportclassUpdate')->name('particularsforreportclass-update');
        Route::post('/acc/particularsforreportclass/get-companytitlebyid', 'Accounts\FinanceManagement\financeController@getcompanytitlebyid_forparticularsforreportclass')->name('get-companytitlebyid_forparticularsforreportclass');
        Route::post('/acc/particularsforreportclass/check-particularsforreportclassdata', 'Accounts\FinanceManagement\financeController@check_particularsforreportclassdata')->name('check-particularsforreportclassdata');


        //Assign Particulars To Report Class
        Route::get('/acc/assignparticularstoreportclass/list', 'Accounts\FinanceManagement\financeController@assignparticularstoreportclassList')->name('assignparticularstoreportclass-list');
        Route::get('/acc/assignparticularstoreportclass/create', 'Accounts\FinanceManagement\financeController@assignparticularstoreportclassCreate')->name('assignparticularstoreportclass-create');
        Route::post('/acc/assignparticularstoreportclass/store', 'Accounts\FinanceManagement\financeController@assignparticularstoreportclassStore')->name('assignparticularstoreportclass-store');
        Route::get('/acc/assignparticularstoreportclass/edit', 'Accounts\FinanceManagement\financeController@assignparticularstoreportclassEdit')->name('assignparticularstoreportclass-edit');
        Route::post('/acc/assignparticularstoreportclass/update', 'Accounts\FinanceManagement\financeController@assignparticularstoreportclassUpdate')->name('assignparticularstoreportclass-update');
        Route::post('/acc/assignparticularstoreportclass/get-companytitlebyid', 'Accounts\FinanceManagement\financeController@getcompanytitlebyid_forassignparticularstoreportclass')->name('get-companytitlebyid_forassignparticularstoreportclass');
        Route::post('/acc/assignparticularstoreportclass/get-reportclassdata', 'Accounts\FinanceManagement\financeController@getreportclassdata_forassignparticularstoreportclass')->name('get-reportclassdata_forassignparticularstoreportclass');
        Route::post('/acc/assignparticularstoreportclass/get-asignparticularsdata', 'Accounts\FinanceManagement\financeController@getasignparticularsdata_forassignparticularstoreportclass')->name('get-asignparticularsdata_forassignparticularstoreportclass');
        //  Route::post('/acc/assignparticularstoreportclass/check-assign_particulars','Accounts\FinanceManagement\financeController@checkassign_particulars_forassignparticularstoreportclass')->name('check-assign_particulars_forassignparticularstoreportclass');


        //Create Head of Account
        Route::get('/acc/headofaccount/list', 'Accounts\FinanceManagement\financeController@headofaccountList')->name('headofaccount-list');
        Route::get('/acc/headofaccount/create', 'Accounts\FinanceManagement\financeController@headofaccountCreate')->name('headofaccount-create');
        Route::post('/acc/headofaccount/store', 'Accounts\FinanceManagement\financeController@headofaccountStore')->name('headofaccount-store');
        Route::get('/acc/headofaccount/edit', 'Accounts\FinanceManagement\financeController@headofaccountEdit')->name('headofaccount-edit');
        Route::post('/acc/headofaccount/update', 'Accounts\FinanceManagement\financeController@headofaccountUpdate')->name('headofaccount-update');
        Route::post('/acc/headofaccount/get-companytitlebyid', 'Accounts\FinanceManagement\financeController@getcompanytitlebyid_forheadofaccount')->name('get-companytitlebyid_forheadofaccount');
        Route::post('/acc/headofaccount/get-accounttitlebyid', 'Accounts\FinanceManagement\financeController@getaccounttitlebyid_forheadofaccount')->name('get-accounttitlebyid_forheadofaccount');
        Route::post('/acc/headofaccount/check-duplicatedata', 'Accounts\FinanceManagement\financeController@checkduplicate_forheadofaccount')->name('check-duplicatedata_forheadofaccount');


        //Assign Head Of Accounts To Report Head & Class
        Route::get('/acc/assignheadacctorhc/list', 'Accounts\FinanceManagement\financeController@assignheadacctorhcList')->name('assignheadacctorhc-list');
        Route::get('/acc/assignheadacctorhc/create', 'Accounts\FinanceManagement\financeController@assignheadacctorhcCreate')->name('assignheadacctorhc-create');
        Route::post('/acc/assignheadacctorhc/store', 'Accounts\FinanceManagement\financeController@assignheadacctorhcStore')->name('assignheadacctorhc-store');
        Route::get('/acc/assignheadacctorhc/edit', 'Accounts\FinanceManagement\financeController@assignheadacctorhcEdit')->name('assignheadacctorhc-edit');
        Route::post('/acc/assignheadacctorhc/update', 'Accounts\FinanceManagement\financeController@assignheadacctorhcUpdate')->name('assignheadacctorhc-update');
        Route::post('/acc/assignheadacctorhc/get-companytitlebyid', 'Accounts\FinanceManagement\financeController@getcompanytitlebyid_forassignheadacctorhc')->name('get-companytitlebyid_forassignheadacctorhc');
        Route::post('/acc/assignheadacctorhc/get-reportheadtitledata', 'Accounts\FinanceManagement\financeController@getreportheadtitledata_forassignheadacctorhc')->name('get-reportheadtitle_forassignheadacctorhc');
        Route::post('/acc/assignheadacctorhc/get-reportclassdata', 'Accounts\FinanceManagement\financeController@getreportclassdata_forassignheadacctorhc')->name('get-reportclassdata_forassignheadacctorhc');
        Route::post('/acc/assignheadacctorhc/get-headofaccdata', 'Accounts\FinanceManagement\financeController@getheadofaccdata_forassignheadacctorhc')->name('get-headofaccdata_forassignheadacctorhc');


        //Head Of Accounts Type
        Route::get('/acc/headofacctype/list', 'Accounts\FinanceManagement\financeController@headofacctypeList')->name('headofacctype-list');
        Route::get('/acc/headofacctype/create', 'Accounts\FinanceManagement\financeController@headofacctypeCreate')->name('headofacctype-create');
        Route::post('/acc/headofacctype/store', 'Accounts\FinanceManagement\financeController@headofacctypeStore')->name('headofacctype-store');
        Route::get('/acc/headofacctype/edit', 'Accounts\FinanceManagement\financeController@headofacctypeEdit')->name('headofacctype-edit');
        Route::post('/acc/headofacctype/update', 'Accounts\FinanceManagement\financeController@headofacctypeUpdate')->name('headofacctype-update');
        Route::post('/acc/headofacctype/get-companytitlebyid', 'Accounts\FinanceManagement\financeController@getcompanytitlebyid_forheadofacctype')->name('get-companytitlebyid_forheadofacctype');
        Route::post('/acc/headofacctype/get-headofaccdata', 'Accounts\FinanceManagement\financeController@getheadofaccdata_forheadofacctype')->name('get-headofaccdata_forheadofacctype');
        Route::post('/acc/headofacctype/check-duplicatedata', 'Accounts\FinanceManagement\financeController@checkduplicatedata_forheadofacctype')->name('check-duplicatedata_forheadofacctype');


        //Assign Accounts Type To Report Head & Class
        Route::get('/acc/assignacctypetorhc/list', 'Accounts\FinanceManagement\financeController@assignacctypetorhcList')->name('assignacctypetorhc-list');
        Route::get('/acc/assignacctypetorhc/create', 'Accounts\FinanceManagement\financeController@assignacctypetorhcCreate')->name('assignacctypetorhc-create');
        Route::post('/acc/assignacctypetorhc/store', 'Accounts\FinanceManagement\financeController@assignacctypetorhcStore')->name('assignacctypetorhc-store');
        Route::get('/acc/assignacctypetorhc/edit', 'Accounts\FinanceManagement\financeController@assignacctypetorhcEdit')->name('assignacctypetorhc-edit');
        Route::post('/acc/assignacctypetorhc/update', 'Accounts\FinanceManagement\financeController@assignacctypetorhcUpdate')->name('assignacctypetorhc-update');
        Route::post('/acc/assignacctypetorhc/get-companytitlebyid', 'Accounts\FinanceManagement\financeController@getcompanytitlebyid_forassignacctypetorhc')->name('get-companytitlebyid_forassignacctypetorhc');
        Route::post('/acc/assignacctypetorhc/get-reportheadtitledata', 'Accounts\FinanceManagement\financeController@getreportheadtitledata_forassignacctypetorhc')->name('get-reportheadtitle_forassignacctypetorhc');
        Route::post('/acc/assignacctypetorhc/get-reportclassdata', 'Accounts\FinanceManagement\financeController@getreportclassdata_forassignacctypetorhc')->name('get-reportclassdata_forassignacctypetorhc');
        Route::post('/acc/assignacctypetorhc/get-headofaccdata', 'Accounts\FinanceManagement\financeController@getheadofaccdata_forassignacctypetorhc')->name('get-headofaccdata_forassignacctypetorhc');
        Route::post('/acc/assignacctypetorhc/get-headacctypedata', 'Accounts\FinanceManagement\financeController@getheadacctypedata_forassignacctypetorhc')->name('get-headacctypedata_forassignacctypetorhc');


        //Group Accounts
        Route::get('/acc/groupaccounts/list', 'Accounts\FinanceManagement\financeController@groupaccountsList')->name('groupaccounts-list');
        Route::get('/acc/groupaccounts/create', 'Accounts\FinanceManagement\financeController@groupaccountsCreate')->name('groupaccounts-create');
        Route::post('/acc/groupaccounts/store', 'Accounts\FinanceManagement\financeController@groupaccountsStore')->name('groupaccounts-store');
        Route::get('/acc/groupaccounts/edit', 'Accounts\FinanceManagement\financeController@groupaccountsEdit')->name('groupaccounts-edit');
        Route::post('/acc/groupaccounts/update', 'Accounts\FinanceManagement\financeController@groupaccountsUpdate')->name('groupaccounts-update');
        Route::post('/acc/groupaccounts/get-accounttitlebyid', 'Accounts\FinanceManagement\financeController@getaccounttitlebyid_forgroupaccounts')->name('get-accounttitlebyid_forgroupaccounts');
        Route::post('/acc/groupaccounts/get-companytitlebyid', 'Accounts\FinanceManagement\financeController@getcompanytitlebyid_forgroupaccounts')->name('get-companytitlebyid_forgroupaccounts');
        Route::post('/acc/groupaccounts/get-headofaccdata', 'Accounts\FinanceManagement\financeController@getheadofaccdata_forgroupaccounts')->name('get-headofaccdata_forgroupaccounts');
        Route::post('/acc/groupaccounts/check-duplicatedata', 'Accounts\FinanceManagement\financeController@checkduplicatedata_forgroupaccounts')->name('check-duplicatedata_forgroupaccounts');


        //Assign Group Account To Account Type
        Route::get('/acc/assigngroupacctoacctype/list', 'Accounts\FinanceManagement\financeController@assigngroupacctoacctypeList')->name('assigngroupacctoacctype-list');
        Route::get('/acc/assigngroupacctoacctype/create', 'Accounts\FinanceManagement\financeController@assigngroupacctoacctypeCreate')->name('assigngroupacctoacctype-create');
        Route::post('/acc/assigngroupacctoacctype/store', 'Accounts\FinanceManagement\financeController@assigngroupacctoacctypeStore')->name('assigngroupacctoacctype-store');
        Route::get('/acc/assigngroupacctoacctype/edit', 'Accounts\FinanceManagement\financeController@assigngroupacctoacctypeEdit')->name('assigngroupacctoacctype-edit');
        Route::post('/acc/assigngroupacctoacctype/update', 'Accounts\FinanceManagement\financeController@assigngroupacctoacctypeUpdate')->name('assigngroupacctoacctype-update');
        Route::post('/acc/assigngroupacctoacctype/get-companytitlebyid', 'Accounts\FinanceManagement\financeController@getcompanytitlebyid_forassigngroupacctoacctype')->name('get-companytitlebyid_forassigngroupacctoacctype');
        Route::post('/acc/assigngroupacctoacctype/get-reportheadtitledata', 'Accounts\FinanceManagement\financeController@getreportheadtitledata_forassigngroupacctoacctype')->name('get-reportheadtitle_forassigngroupacctoacctype');
        Route::post('/acc/assigngroupacctoacctype/get-reportclassdata', 'Accounts\FinanceManagement\financeController@getreportclassdata_forassigngroupacctoacctype')->name('get-reportclassdata_forassigngroupacctoacctype');
        Route::post('/acc/assigngroupacctoacctype/get-headofaccdata', 'Accounts\FinanceManagement\financeController@getheadofaccdata_forassigngroupacctoacctype')->name('get-headofaccdata_forassigngroupacctoacctype');
        Route::post('/acc/assigngroupacctoacctype/get-headacctypedata', 'Accounts\FinanceManagement\financeController@getheadacctypedata_forassigngroupacctoacctype')->name('get-headacctypedata_forassigngroupacctoacctype');
        Route::post('/acc/assigngroupacctoacctype/get-groupaccdata', 'Accounts\FinanceManagement\financeController@getgroupaccdata_forassigngroupacctoacctype')->name('get-groupaccdata_forassigngroupacctoacctype');


        //Create Gl Accounts Nature
        Route::get('/acc/glaccnature/list', 'Accounts\FinanceManagement\financeController@glaccnatureList')->name('glaccnature-list');
        Route::get('/acc/glaccnature/create', 'Accounts\FinanceManagement\financeController@glaccnatureCreate')->name('glaccnature-create');
        Route::post('/acc/glaccnature/store', 'Accounts\FinanceManagement\financeController@glaccnatureStore')->name('glaccnature-store');
        Route::get('/acc/glaccnature/edit', 'Accounts\FinanceManagement\financeController@glaccnatureEdit')->name('glaccnature-edit');
        Route::post('/acc/glaccnature/update', 'Accounts\FinanceManagement\financeController@glaccnatureUpdate')->name('glaccnature-update');
        Route::post('/acc/glaccnature/get-companytitlebyid', 'Accounts\FinanceManagement\financeController@getcompanytitlebyid_forglaccnature')->name('get-companytitlebyid_forglaccnature');
        Route::post('/acc/glaccnature/get-chartofacctitlebyid', 'Accounts\FinanceManagement\financeController@getchartofacctitlebyid_forglaccnature')->name('get-chartofacctitlebyid_forglaccnature');
        Route::post('/acc/glaccnature/check-duplicatedata', 'Accounts\FinanceManagement\financeController@checkduplicatedata_forglaccnature')->name('check-duplicatedata_forglaccnature');


        //Create Gl Account Coding Range For Auto Code Creation
        Route::get('/acc/glaccautocodecreation/list', 'Accounts\FinanceManagement\financeController@glaccautocodecreationList')->name('glaccautocodecreation-list');
        Route::get('/acc/glaccautocodecreation/create', 'Accounts\FinanceManagement\financeController@glaccautocodecreationCreate')->name('glaccautocodecreation-create');
        Route::post('/acc/glaccautocodecreation/store', 'Accounts\FinanceManagement\financeController@glaccautocodecreationStore')->name('glaccautocodecreation-store');
        Route::get('/acc/glaccautocodecreation/edit', 'Accounts\FinanceManagement\financeController@glaccautocodecreationEdit')->name('glaccautocodecreation-edit');
        Route::post('/acc/glaccautocodecreation/update', 'Accounts\FinanceManagement\financeController@glaccautocodecreationUpdate')->name('glaccautocodecreation-update');
        Route::post('/acc/glaccautocodecreation/get-companytitlebyid', 'Accounts\FinanceManagement\financeController@getcompanytitlebyid_forglaccautocodecreation')->name('get-companytitlebyid_forglaccautocodecreation');
        Route::post('/acc/glaccautocodecreation/get-headacctypedata', 'Accounts\FinanceManagement\financeController@getheadacctypedata_forglaccautocodecreation')->name('get-headacctypedata_forglaccautocodecreation');
        Route::post('/acc/glaccautocodecreation/check-duplicatedata', 'Accounts\FinanceManagement\financeController@checkduplicatedata_forglaccautocodecreation')->name('check-duplicatedata_forglaccautocodecreation');


        //Proposed Annual Budget Salaries
        Route::get('/acc/proposedannualbudget/salaries/create', [AnnualBudgetController::class, 'proposedAnnualBudgetSalariesCreate'])->name('proposedannualbudgetsalaries-create');
        Route::get('/acc/proposedannualbudget/salaries/fetch_data/{id}', [AnnualBudgetController::class, 'proposedAnnualBudgetSalariesFetchData'])->name('proposedannualbudgetsalaries-fetch');
        Route::get('/acc/proposedannualbudget/salaries/edit/{id}', [AnnualBudgetController::class, 'proposedAnnualBudgetSalariesEdit'])->name('proposedannualbudgetsalaries-edit');
        Route::post('/acc/proposedannualbudget/salaries/update/{pabs_id}', [AnnualBudgetController::class, 'proposedAnnualBudgetSalariesUpdate'])->name('proposedannualbudgetsalaries-update');
        Route::post('/acc/proposedannualbudget/salaries/store', [AnnualBudgetController::class, 'proposedAnnualBudgetSalariedStore'])->name('proposedannualbudgetsalaries-store');
        Route::post('/acc/proposedannualbudget/salaries/fetch', [AnnualBudgetController::class, 'proposedAnnualBudgetSalariesFetch'])->name('proposedannualbudgetsalaries-fetch');
        Route::get('/acc/proposedannualbudget/salaries/pdf/{id}', [AnnualBudgetController::class, 'proposedAnnualBudgetSalariesPdf'])->name('proposedannualbudgetsalaries.pdf');
        Route::get('/acc/proposedannualbudget/salaries/inner/{id}', [AnnualBudgetController::class, 'proposedAnnualBudgetSalariesInner'])->name('proposedannualbudgetsalaries-inner');


        // Route::post('/acc/proposedannualbudget/salaries/store', 'AnnualBudgetController@proposedAnnualBudgetSalariedStore')->name('proposedannualbudgetsalaries-store');
        // Route::post('/acc/proposedannualbudget/salaries/fetch', 'AnnualBudgetController@proposedAnnualBudgetSalariesFetch')->name('proposedannualbudgetsalaries-fetch');
        // Route::get('/acc/proposedannualbudget/salaries/pdf/{id}', 'AnnualBudgetController@proposedAnnualBudgetSalariesPdf')->name('proposedannualbudgetsalaries.pdf');
        // Route::get('/acc/proposedannualbudget/salaries/inner/{id}', 'AnnualBudgetController@proposedAnnualBudgetSalariesInner')->name('proposedannualbudgetsalaries-inner');


        //Proposed Annual Budget Other Income
        Route::get('/acc/proposedannualbudget/other-income/create', [AnnualBudgetController::class, 'proposedAnnualBudgetOtherIncomeCreate'])->name('proposedannualbudgetotherincome-create');
        Route::get('/acc/proposedannualbudget/other-income/edit/{id}', [AnnualBudgetController::class, 'proposedAnnualBudgetOtherIncomeEdit'])->name('proposedannualbudgetotherincome-edit');
        Route::post('/acc/proposedannualbudget/other-income/update/{paboi_id}', [AnnualBudgetController::class, 'proposedAnnualBudgetOtherIncomeUpdate'])->name('proposedannualbudgetotherincome-update');
        Route::post('/acc/proposedannualbudget/other-income/store', [AnnualBudgetController::class, 'proposedAnnualBudgetOtherIncomeStore'])->name('proposedannualbudgetotherincome-store');
        Route::post('/acc/proposedannualbudget/other-income/approval', [AnnualBudgetController::class, 'proposedAnnualBudgetOtherIncomeApproval'])->name('proposedannualbudgetotherincome-approval');
        Route::get('/acc/proposedannualbudget/other-income/submit/{id}', [AnnualBudgetController::class, 'proposedAnnualBudgetOtherIncomeSubmit'])->name('proposedannualbudgetotherincome-submit');
        Route::get('/acc/proposedannualbudget/other-income/pdf/{id}', [AnnualBudgetController::class, 'proposedAnnualBudgetOtherIncomePdf'])->name('proposedannualbudgetotherincome-pdf');
        Route::get('/acc/proposedannualbudget/other-income/deleterow', [AnnualBudgetController::class, 'proposedAnnualBudgetOtherIncomeDeleterow'])->name('proposedannualbudgetotherincome-deleterow');


        //Proposed Annual Budget Other Fee Income
        Route::get('/acc/proposedannualbudget/other-fee-income/create', [AnnualBudgetController::class, 'proposedAnnualBudgetOtherFeeIncomeCreate'])->name('proposedannualbudgetotherfeeincome-create');
        Route::get('/acc/proposedannualbudget/other-fee-income/edit/{id}', [AnnualBudgetController::class, 'proposedAnnualBudgetOtherFeeIncomeEdit'])->name('proposedannualbudgetotherfeeincome-edit');
        Route::post('/acc/proposedannualbudget/other-fee-income/update/{pabofi_id}', [AnnualBudgetController::class, 'proposedAnnualBudgetOtherFeeIncomeUpdate'])->name('proposedannualbudgetotherfeeincome-update');
        Route::post('/acc/proposedannualbudget/other-fee-income/store', [AnnualBudgetController::class, 'proposedAnnualBudgetOtherFeeIncomeStore'])->name('proposedannualbudgetotherfeeincome-store');
        Route::post('/acc/proposedannualbudget/other-fee-income/approval', [AnnualBudgetController::class, 'proposedAnnualBudgetOtherFeeIncomeApproval'])->name('proposedannualbudgetotherfeeincome-approval');
        Route::get('/acc/proposedannualbudget/other-fee-income/getstds', [AnnualBudgetController::class, 'proposedAnnualBudgetOtherFeeIncome_getstds'])->name('proposedannualbudgetotherfeeincome-getstds');
        Route::get('/acc/proposedannualbudget/other-fee-income/pdf/{id}', [AnnualBudgetController::class, 'proposedAnnualBudgetOtherFeeIncomePdf'])->name('proposedannualbudgetotherfeeincome-pdf');
        Route::get('/acc/proposedannualbudget/other-fee-income/deleterow', [AnnualBudgetController::class, 'proposedAnnualBudgetOtherFeeIncomeDeleterow'])->name('proposedannualbudgetotherfeeincome-deleterow');


        //Proposed Annual Budget Vacant
        Route::get('/acc/proposedannualbudget/vacant/create', [AnnualBudgetController::class, 'proposedAnnualBudgetVacantCreate'])->name('proposedannualbudgetvacant-create');
        Route::get('/acc/proposedannualbudget/vacant/edit/{id}', [AnnualBudgetController::class, 'proposedAnnualBudgetVacantEdit'])->name('proposedannualbudgetvacant-edit');
        Route::post('/acc/proposedannualbudget/vacant/update/{pabvp_id}', [AnnualBudgetController::class, 'proposedAnnualBudgetVacantUpdate'])->name('proposedannualbudgetvacant-update');
        Route::post('/acc/proposedannualbudget/vacant/store', [AnnualBudgetController::class, 'proposedAnnualBudgetVacantStore'])->name('proposedannualbudgetvacant-store');
        Route::get('/acc/proposedannualbudget/vacant/pdf/{id}', [AnnualBudgetController::class, 'proposedAnnualBudgetVacantPdf'])->name('proposedannualbudgetvacant-pdf');
        Route::get('/acc/proposedannualbudget/vacant/deleterow', [AnnualBudgetController::class, 'proposedAnnualBudgetVacantDeleterow'])->name('proposedannualbudgetvacant-deleterow');


        //Proposed Annual Budget Existing Students
        Route::get('/acc/proposedannualbudget/exist-students/create', [AnnualBudgetController::class, 'proposedAnnualBudgetExistStudentCreate'])->name('proposedannualbudgetexiststudents-create');
        Route::get('/acc/proposedannualbudget/exist-students/submit/{id}', [AnnualBudgetController::class, 'proposedAnnualBudgetExistStudentSubmit'])->name('proposedannualbudgetexiststudents-submit');
        Route::get('/acc/proposedannualbudget/exist-students/edit/{id}/{institute_code}', [AnnualBudgetController::class, 'proposedAnnualBudgetExistStudentEdit'])->name('proposedannualbudgetexiststudents-edit');
        Route::post('/acc/proposedannualbudget/exist-students/update/{pabvp_id}', [AnnualBudgetController::class, 'proposedAnnualBudgetExistStudentUpdate'])->name('proposedannualbudgetexiststudents-update');
        Route::post('/acc/proposedannualbudget/exist-students/store', [AnnualBudgetController::class, 'proposedAnnualBudgetExistStudentStore'])->name('proposedannualbudgetexiststudents-store');
        Route::get('/acc/proposedannualbudget/exist-students/pdf/{id}', [AnnualBudgetController::class, 'proposedAnnualBudgetExistStudentPdf'])->name('proposedannualbudgetexiststudents-pdf');
        // Route::get('/acc/proposedannualbudget/exist-students/getstudtents', 'AnnualBudgetController@proposedAnnualBudgetVacantGetStudents')->name('proposedannualbudgetexiststudents-getstudents');
        Route::get('/acc/proposedannualbudget/exist-students/getstudtents', [AnnualBudgetController::class, 'proposedAnnualBudgetVacantGetStudents'])->name('proposedannualbudgetexiststudents-getstudents');
        // Route::get('/acc/proposedannualbudget/exist-students/getprogramssemester', 'AnnualBudgetController@getProgramsSemester')->name('getProgramsSemester');
        Route::get('/acc/proposedannualbudget/exist-students/getprogramssemester', [AnnualBudgetController::class, 'getProgramsSemester'])->name('getProgramsSemester');
        Route::get('/acc/proposedannualbudget/exist-students/appendrownadmission', [AnnualBudgetController::class, 'appendrow_forfeenewadmission'])->name('proposedannualbudgetexiststudents-appendrownadmission');
        Route::get('/acc/proposedannualbudget/exist-students/editappendrownadmission', [AnnualBudgetController::class, 'editappendrow_forfeenewadmission'])->name('proposedannualbudgetexiststudents-editappendrownadmission');
        Route::get('/acc/proposedannualbudget/exist-students/deleterow', [AnnualBudgetController::class, 'proposedAnnualBudgetExistStudentDeleterow'])->name('proposedannualbudgetexiststudents-deleterow');


        //Proposed Annual Budget Epmloyee Institute
        Route::get('/acc/proposedannualbudget/employee/institute', [AnnualBudgetController::class, 'AnnualBudgetEmployeeInstitute'])->name('proposedannualbudgetempinstitute-create');
        Route::post('/acc/proposedannualbudget/employee/institute/assign', [AnnualBudgetController::class, 'AnnualBudgetEmployeeAssignInstitute'])->name('proposedannualbudgetempinstitute-assign');
        Route::post('/acc/proposedannualbudget/employee/institute/delete', [AnnualBudgetController::class, 'AnnualBudgetEmployeeDeleteInstitute'])->name('proposedannualbudgetempinstitute-delete');
        Route::get('/acc/proposedannualbudget/get-employee-institutes/{emp_id}', [AnnualBudgetController::class, 'GetEmployeeInstitutes'])->name('proposedannualbudgetempinstitute.get');
        Route::get('/employee-institutes/assigned/institute', [AnnualBudgetController::class, 'AnnualBudgetEmployeeAssignedInstitute'])->name('proposedannualbudgetempinstitute-assigned');


        //Proposed Annual Budget Epmloyee Department
        Route::get('/acc/proposedannualbudget/employee/department', [AnnualBudgetController::class, 'AnnualBudgetEmployeeDepartment'])->name('proposedannualbudgetempdepartment-create');
        Route::post('/acc/proposedannualbudget/employee/department/assign', [AnnualBudgetController::class, 'AnnualBudgetEmployeeAssignDepartment'])->name('proposedannualbudgetempdepartment-assign');
        Route::post('/acc/proposedannualbudget/employee/department/delete', [AnnualBudgetController::class, 'AnnualBudgetEmployeeDeleteDepartment'])->name('proposedannualbudgetempdepartment-delete');
        Route::get('/acc/proposedannualbudget/get-employee-department/{emp_id}', [AnnualBudgetController::class, 'GetEmployeeDepartment'])->name('proposedannualbudgetempdepartment.get');
        Route::get('/employee-institutes/assigned/department', [AnnualBudgetController::class, 'AnnualBudgetEmployeeAssignedDepartment'])->name('proposedannualbudgetempdepartment-assigned');


        //Student Transactions Update
        Route::get('/std-transaction', [StdTransactionController::class, 'stdTransaction'])->name('stdtransaction');
        Route::post('/std-get-transaction-records', [StdTransactionController::class, 'stdgetRecordByttransaction'])->name('std-get-transaction-records');
        Route::get('/std-get-transaction-record/details/{transaction_id}', [StdTransactionController::class, 'stdgetRecordByttransactionByDetails'])->name('std-get-transaction-records-by-details');
        Route::post('/submit-transaction', [StdTransactionController::class, 'submitTransaction'])->name('submitTransaction');
        Route::post('/update-transaction-date', [StdTransactionController::class, 'updateTransactionDate'])->name('updateTransactionDate');
        Route::post('/transaction-detail/delete', [StdTransactionController::class, 'deleteTransactionRows'])->name('deleteTransactionRows');


        //Batch Wise Fee Package
        Route::get('/fee-package', [StdTransactionController::class, 'feePackage'])->name('feePackage');
        Route::post('get-fee-package-records', [StdTransactionController::class, 'GetFeePackageRecords'])->name('GetFeePackageRecords');
        Route::get('/get-fee-package-records/details/{class_code_id}', [StdTransactionController::class, 'GetFeePackageRecordsDetails'])->name('GetFeePackageRecordsDetails');
        Route::post('/submit-fee-package-records', [StdTransactionController::class, 'submitFeePackageRecords'])->name('submitFeePackageRecords');
        Route::post('/fee-package-records/delete', [StdTransactionController::class, 'deleteFeePackageRecordsRows'])->name('deleteFeePackageRecordsRows');
        Route::post('/submit-fee-package-records/attachment', [StdTransactionController::class, 'submitFeePackageRecordsAttachment'])->name('submit-fee-package-attachment');


        //Student Details Voucher
        Route::get('/student_details_vocher', [StdTransactionController::class, 'studentDetailsVocher'])->name('studentDetailsVocher');
        Route::post('/student_details_vocher_pdf', [StdTransactionController::class, 'studentDetailsVocherPdf'])->name('studentDetailsVocherPdf');


        //Routine
        Route::get('/acc/transaction-routine', [AnnualBudgetController::class, 'transactionRoutine'])->name('transactionRoutine');
        Route::get('/acc/transaction-routine/delete', [AnnualBudgetController::class, 'transactionRoutineDelete'])->name('transactionRoutineDelete');
        Route::get('/acc/transaction-routine/insert', [AnnualBudgetController::class, 'transactionRoutineInsert'])->name('transactionRoutineInsert');


        //Employee Payroll Attendance
        Route::get('/employee/payroll/attendance', [EmployeePayrollAttendanceController::class, 'employeePayrollAttendance'])->name('employeePayrollAttendance');
        Route::post('/employee/payroll/attendance/run', [EmployeePayrollAttendanceController::class, 'employeePayrollAttendanceRun'])->name('employeePayrollAttendanceRun');


        // StudentReceivalbeReports
        Route::get('/student-receivable/reports', [StudentReportsController::class, 'studentReceivableReports'])->name('studentReceivableReports');
        Route::get('/student-receivable/reports/pdf', [StudentReportsController::class, 'studentReceivableReportspdf'])->name('studentReceivableReportspdf');
        Route::post('/getstdprogram', [StudentReportsController::class, 'getstdprogram'])->name('getstdprogram');
        Route::post('/getstdclasscode', [StudentReportsController::class, 'getstdclasscode'])->name('getstdclasscode');


        // HostelReports
        Route::get('/student-hostel/reports', [StudentReportsController::class, 'studentHostelReports'])->name('studentHostelReports');
        Route::get('/student-hostel/reports/pdf', [StudentReportsController::class, 'studentHostelReportspdf'])->name('studentHostelReportspdf');


        // Route::get('/student-hostel/reports', 'StudentCenter\StudentReportsController@studentHostelReports')->name('studentHostelReports');
        // Route::get('/student-hostel/reports/pdf', 'StudentCenter\StudentReportsController@studentHostelReportspdf')->name('studentHostelReportspdf');


        //Proposed Annual Budget For Students Transport Fee Income
        Route::get('/acc/proposedannualbudget/students-transport/create', [AnnualBudgetController::class, 'proposedAnnualBudgetStudentsTransportCreate'])->name('proposedannualbudgetstudentstransport-create');
        Route::get('/acc/proposedannualbudget/students-transport/edit/{id}', [AnnualBudgetController::class, 'proposedAnnualBudgetStudentsTransportEdit'])->name('proposedannualbudgetstudentstransport-edit');
        Route::post('/acc/proposedannualbudget/students-transport/update/{pabst_id}', [AnnualBudgetController::class, 'proposedAnnualBudgetStudentsTransportUpdate'])->name('proposedannualbudgetstudentstransport-update');
        Route::get('/acc/proposedannualbudget/students-transport/appendrowstudentstransport', [AnnualBudgetController::class, 'appendrow_forappendrowstudentstransport'])->name('proposedannualbudgetstudentstransport-appendrowstudentstransport');
        Route::get('/acc/proposedannualbudget/students-transport/editrowstudentstransport', [AnnualBudgetController::class, 'appendrow_foreditrowstudentstransport'])->name('proposedannualbudgetstudentstransport-editrowstudentstransport');
        Route::get('/acc/proposedannualbudget/students-transport/getstds', [AnnualBudgetController::class, 'proposedAnnualBudgetStudentsTransport_getstds'])->name('proposedannualbudgetstudentstransport-getstds');
        Route::post('/acc/proposedannualbudget/students-transport/store', [AnnualBudgetController::class, 'proposedAnnualBudgetStudentsTransportStore'])->name('proposedannualbudgetstudentstransport-store');
        Route::get('/acc/proposedannualbudget/students-transport/pdf/{id}', [AnnualBudgetController::class, 'proposedAnnualBudgetStudentsTransportPdf'])->name('proposedannualbudgetstudentstransport-pdf');
        Route::get('/acc/proposedannualbudget/students-transport/deleterow', [AnnualBudgetController::class, 'proposedAnnualBudgetStudentsTransportDeleterow'])->name('proposedannualbudgetstudentstransport-deleterow');


        //Proposed Annual Budget For Other Employee
        Route::get('/acc/proposedannualbudget/other-emp/create', [AnnualBudgetController::class, 'proposedAnnualBudgetOtherEmpCreate'])->name('proposedannualbudgetotheremp-create');
        Route::get('/acc/proposedannualbudget/other-emp/edit/{id}', [AnnualBudgetController::class, 'proposedAnnualBudgetOtherEmpEdit'])->name('proposedannualbudgetotheremp-edit');
        Route::post('/acc/proposedannualbudget/other-emp/update/{paboi_id}', [AnnualBudgetController::class, 'proposedAnnualBudgetOtherEmpUpdate'])->name('proposedannualbudgetotheremp-update');
        Route::post('/acc/proposedannualbudget/other-emp/store', [AnnualBudgetController::class, 'proposedAnnualBudgetOtherEmpStore'])->name('proposedannualbudgetotheremp-store');
        Route::get('/acc/proposedannualbudget/other-emp/getstds', [AnnualBudgetController::class, 'proposedAnnualBudgetOtherEmp_getstds'])->name('proposedannualbudgetotheremp-getstds');
        Route::get('/acc/proposedannualbudget/other-emp/pdf/{id}', [AnnualBudgetController::class, 'proposedAnnualBudgetOtherEmpPdf'])->name('proposedannualbudgetotheremp-pdf');
        Route::get('/acc/proposedannualbudget/other-emp/deleterow', [AnnualBudgetController::class, 'proposedAnnualBudgetOtherEmpDeleterow'])->name('proposedannualbudgetotheremp-deleterow');


        // Employee Details
        Route::get('/employee-details', [EmployeeDetailsController::class, 'emptdetails'])->name('emptdetails');
        Route::post('/get-employee-rights', [EmployeeDetailsController::class, 'getEmployeeRights'])->name('emprights');
        Route::post('/get-employee-attendance', [EmployeeDetailsController::class, 'getEmployeeAttendance'])->name('empattendance');
        Route::get('/student-details', [EmployeeDetailsController::class, 'stddetails'])->name('stddetails');


        // Hr Employee Payroll Information
        Route::get('/employee-payroll/information', [EmployeeDetailsController::class, 'emppayrollInfo'])->name('emppayrollInfo');
        Route::post('/update-employee-payroll', [EmployeeDetailsController::class, 'updatePayrollinformation'])->name('employee.updatePayrollinformation');

        Route::get('/employee-payroll/edit', [EmployeeDetailsController::class, 'emppayrollEdit'])->name('emppayrollEdit');
        Route::post('/employee-payroll/update', [EmployeeDetailsController::class, 'updatePayrollUpdate'])->name('employee.updatePayrollUpdate');

        Route::get('/gl-employee-info-payroll/edit', [EmployeeDetailsController::class, 'glEmpInfoPayrollEdit'])->name('gl-employee-info-payroll-edit');
        Route::post('/gl-employee-info-payroll/update', [EmployeeDetailsController::class, 'glEmpInfoPayrollUpdate'])->name('employee.glEmpInfoPayrollUpdate');


        Route::get('/gl-employee-payroll-history', [EmployeeDetailsController::class, 'glEmpPayrollHistory'])->name('gl-employee-payroll-history');
        Route::get('/gl-employee-info-history/getdata', [EmployeeDetailsController::class, 'glEmpPayrollHistorygetdata'])->name('employee.glEmpPayrollHistorygetdata');

        Route::get('/gl-employee-info-history/edit/{payroll_date}/{emp_code}', [EmployeeDetailsController::class, 'glEmpPayrollHistoryEdit'])->name('employee.glEmpPayrollHistoryEdit');
        Route::post('/gl-employee-info-history/update', [EmployeeDetailsController::class, 'glEmpPayrollHistoryUpdate'])->name('employee.glEmpPayrollHistoryUpdate');
        Route::get('/savexml', [EmployeeDetailsController::class, 'saveXML'])->name('savexml');


        Route::get('/gl-employee-payroll-month-history', [EmployeeDetailsController::class, 'glEmpPayrollMonthHistory'])->name('glEmpInfoPayrollMonthHistoryEdit');
        Route::get('/gl-employee-info-month-history/getdata', [EmployeeDetailsController::class, 'glEmpPayrollMonthHistorygetdata'])->name('employee.glEmpPayrollMonthHistorygetdata');


        //Proposed Annual Budget For Students Hostel Fee Income
        Route::get('/acc/proposedannualbudget/students-hostel/create', [AnnualBudgetController::class, 'proposedAnnualBudgetStudentsHostelCreate'])->name('proposedannualbudgetstudentshostel-create');
        Route::get('/acc/proposedannualbudget/students-hostel/edit/{id}', [AnnualBudgetController::class, 'proposedAnnualBudgetStudentsHostelEdit'])->name('proposedannualbudgetstudentshostel-edit');
        Route::post('/acc/proposedannualbudget/students-hostel/update/{pabsh_id}', [AnnualBudgetController::class, 'proposedAnnualBudgetStudentsHostelUpdate'])->name('proposedannualbudgetstudentshostel-update');
        Route::get('/acc/proposedannualbudget/students/hostel/getstds', [AnnualBudgetController::class, 'proposedAnnualBudgetStudentsHostel_getstds'])->name('proposedannualbudgetstudents-hostel-getstds');
        Route::post('/acc/proposedannualbudget/students/hostel/store', [AnnualBudgetController::class, 'proposedAnnualBudgetStudentsHostelStore'])->name('proposedannualbudgetstudents-hostel-store');
        Route::get('/acc/proposedannualbudget/students-hostel/pdf/{id}', [AnnualBudgetController::class, 'proposedAnnualBudgetStudentsHostelPdf'])->name('proposedannualbudgetstudentshostel-pdf');
        Route::get('/acc/proposedannualbudget/students-hostel/deleterow', [AnnualBudgetController::class, 'proposedAnnualBudgetStudentsHostelDeleterow'])->name('proposedannualbudgetstudentshostel-deleterow');


        //Proposed Annual Budget Statement
        Route::get('/acc/proposedannualbudget/statement/create', [AnnualBudgetController::class, 'proposedAnnualBudgetStatementCreate'])->name('proposedannualbudgetstatement-create');
        Route::post('/acc/proposedannualbudget/statement/store', [AnnualBudgetController::class, 'proposedAnnualBudgetStatementStore'])->name('proposedannualbudgetstatement-store');
        Route::get('/acc/proposedannualbudget/statement/pdf', [AnnualBudgetController::class, 'proposedAnnualBudgetStatementPdf'])->name('proposedannualbudgetstatement-pdf');


        //Proposed Annual Budget
        Route::get('/acc/proposedannualbudget/create', [AnnualBudgetController::class, 'proposedAnnualBudgetCreate'])->name('proposedannualbudget-create');
        Route::post('/acc/proposedannualbudget/store', [AnnualBudgetController::class, 'proposedAnnualBudgetStore'])->name('proposedannualbudget-store');
        Route::post('/acc/proposedannualbudget/lastYear', [AnnualBudgetController::class, 'lastYearProposedAnnualBudget'])->name('proposedannualbudget-lastyear');
        Route::get('/acc/proposedannualbudget/listing', [AnnualBudgetController::class, 'proposedAnnualBudgetlisting'])->name('proposedannualbudget-listing');
        Route::post('/acc/proposedannualbudget/approval', [AnnualBudgetController::class, 'proposedAnnualBudgetApproval'])->name('proposedannualbudget-approval');
        // Route::get('/proposed-annual-budget/approval-refresh', [AnnualBudgetController::class, 'proposedAnnualBudgetApprovalRefresh'])->name('proposedannualbudget.approval-refresh');
        Route::get('/acc/proposedannualbudget/draft/listing', [AnnualBudgetController::class, 'proposedAnnualBudgetDraftlisting'])->name('proposedannualbudget-draftlisting');
        Route::post('/acc/proposedannualbudget/draft/listing/search', [AnnualBudgetController::class, 'proposedAnnualBudgetDraftlistingSearch'])->name('proposedannualbudget-draftlisting-search');
        Route::get('/acc/proposedannualbudget/edit/{id}', [AnnualBudgetController::class, 'proposedAnnualBudgetEdit'])->name('proposedannualbudget-edit');
        Route::get('/acc/proposedannualbudget/submit/{id}', [AnnualBudgetController::class, 'proposedAnnualBudgetSubmit'])->name('proposedannualbudget-submit');
        Route::get('/acc/proposedannualbudget/salaries/submit/{id}', [AnnualBudgetController::class, 'proposedAnnualBudgetsalariesSubmit'])->name('proposedannualbudget-salaries-submit');
        Route::get('/acc/proposedannualbudget/vacant/salaries/submit/{id}', [AnnualBudgetController::class, 'proposedAnnualBudgetvacantsalariesSubmit'])->name('proposedannualbudget-vacant-salaries-submit');
        Route::get('/acc/proposedannualbudget/otheremp/submit/{id}', [AnnualBudgetController::class, 'proposedAnnualBudgetotherempSubmit'])->name('proposedannualbudget-otheremp-submit');
        Route::post('/acc/proposedannualbudget/update/{pab_id}', [AnnualBudgetController::class, 'proposedAnnualBudgetUpdate'])->name('proposedannualbudget-update');
        Route::get('/acc/proposedannualbudget/inner/{id}', [AnnualBudgetController::class, 'proposedAnnualBudgetInner'])->name('proposedannualbudget-inner');
        Route::get('/acc/proposedannualbudget/pdf/{id}', [AnnualBudgetController::class, 'proposedAnnualBudgetPdf'])->name('proposedAnnualBudget.pdf');
        Route::get('/acc/proposedannualbudget/getbprojectitembybgroupacc', [AnnualBudgetController::class, 'proposedAnnualBudget_getbprojectitembybgroupacc'])->name('proposedannualbudget-getbprojectitembybgroupacc');
        Route::get('/acc/proposedannualbudget/getbprojectitemtitlebycode', [AnnualBudgetController::class, 'proposedAnnualBudget_getbprojectitemtitlebycode'])->name('proposedannualbudget-getbprojectitemtitlebycode');


        //Other Operating Income Report
        Route::get('/acc/other-operating-income/report', [AnnualBudgetController::class, 'Other_operating_income_report'])->name('other_operating_income-report');
        Route::post('/acc/other-operating-income/report/store', [AnnualBudgetController::class, 'Other_operating_income_store'])->name('other_operating_income-store');
        Route::get('/acc/other-operating-income/report/pdf', [AnnualBudgetController::class, 'Other_operating_income_pdf'])->name('other_operating_income-pdf');


        //Other Non Operating Income Report
        Route::get('/acc/other-non-operating-income/report', [AnnualBudgetController::class, 'Other_non_operating_income_report'])->name('other_non_operating_income-report');
        Route::post('/acc/other-non-operating-income/report/store', [AnnualBudgetController::class, 'Other_non_operating_income_store'])->name('other_non_operating_income-store');
        Route::get('/acc/other-non-operating-income/report/delete/{id}', [AnnualBudgetController::class, 'Other_non_operating_income_delete'])->name('other_non_operating_income-delete');
        Route::get('/acc/other-non-operating-income/report/pdf', [AnnualBudgetController::class, 'Other_non_operating_income_pdf'])->name('other_non_operating_income-pdf');
        Route::get('/acc/other-non-operating-income/report/top_pdf', [AnnualBudgetController::class, 'Other_non_operating_income_top_pdf'])->name('other_non_operating_income-top-pdf');


        // **************************************** Locked Financial Year Start **************************************** //


        Route::get('/acc/lock_financial_year', [financialYearController::class, 'lockFinancialYearForm'])->name('lockFinancialYear.form');
        Route::post('/acc/lock_financial_year/submit', [financialYearController::class, 'lockFinancialYearSubmit'])->name('lockFinancialYear.submit');


        // **************************************** Locked Financial Year End **************************************** //


        //Draft
        Route::get('/acc/draftannualbudget/create', 'AnnualBudgetController@draftAnnualBudgetCreate')->name('draftannualbudget-create');
        Route::post('/acc/draftannualbudget/getdata', 'AnnualBudgetController@draftAnnualBudgetGetData')->name('draftannualbudget-getdata');
        Route::post('/acc/draftannualbudget/store', 'AnnualBudgetController@draftAnnualBudgetStore')->name('draftannualbudget-store');


        //Approved
        Route::get('/acc/approvedannualbudget/create', 'AnnualBudgetController@approvedAnnualBudgetCreate')->name('Approvedannualbudget-create');
        Route::post('/acc/approvedannualbudget/getdata', 'AnnualBudgetController@approvedAnnualBudgetGetData')->name('Approvedannualbudget-getdata');
        Route::post('/acc/approvedannualbudget/store', 'AnnualBudgetController@approvedAnnualBudgetStore')->name('Approvedannualbudget-store');


        // Budge Admission Report
        Route::get('/acc/budge-admission/report', [AnnualBudgetController::class, 'BudgetAdmissionCreate'])->name('budgetadmission-create');
        Route::post('/acc/budge-admission/report/store', [AnnualBudgetController::class, 'BudgetAdmissionStore'])->name('budgetadmission-store');
        Route::get('/acc/budge-admission/report/report/pdf', [AnnualBudgetController::class, 'BudgetAdmissionPdf'])->name('budgetadmission-pdf');
        Route::get('/acc/budge-admission/report/report/top/pdf', [AnnualBudgetController::class, 'BudgetAdmissionTopPdf'])->name('budgetadmissiontop-pdf');


        // Collection & Disbursements
        Route::get('/acc/collectiondisbursements/report', 'AnnualBudgetController@collectiondisbursements_report')->name('collectiondisbursements-report');
        Route::get('/acc/collectiondisbursements/editheadwise/report', 'AnnualBudgetController@collectiondisbursements_report_editheadwise')->name('collectiondisbursements-report-editheadwise');
        Route::get('/acc/collectiondisbursements/report/6month/pdf', 'AnnualBudgetController@collectiondisbursements_report_6month_pdf')->name('collectiondisbursements-report-6month-pdf');
        Route::get('/acc/collectiondisbursements/report/pdf', 'AnnualBudgetController@collectiondisbursements_report_pdf')->name('collectiondisbursements-report-pdf');
        Route::get('/acc/collectiondisbursements/report/twoyear/pdf', 'AnnualBudgetController@collectiondisbursements_twoyear_report_pdf')->name('collectiondisbursements-report-twoyear-pdf');
        Route::get('/acc/collectiondisbursements/report/twoyear/top/pdf', 'AnnualBudgetController@collectiondisbursements_twoyear_top_report_pdf')->name('collectiondisbursements-report-twoyear-top-pdf');
        Route::post('/acc/collectiondisbursements/report/store', 'AnnualBudgetController@collectiondisbursementsreport_store')->name('collectiondisbursementsreport-store');
        Route::post('/acc/collectiondisbursements/report/editheadwise/store', 'AnnualBudgetController@collectiondisbursementsreport_editheadwise_store')->name('collectiondisbursementsreport-editheadwise-store');
        Route::get('/acc/collectiondisbursements/report/top/pdf', 'AnnualBudgetController@collectiondisbursements_report_top_pdf')->name('collectiondisbursements-report-top-pdf');
        Route::get('/acc/collectiondisbursements/report/top/6month/pdf', 'AnnualBudgetController@collectiondisbursements_report_top_6month_pdf')->name('collectiondisbursements-report-top-6month-pdf');



        // Annual Budget Performance $ Budget Projection
        Route::get('/acc/annual-budget-performance/report', [AnnualBudgetController::class, 'AnnualBudgetPerformanceReport'])->name('AnnualBudgetPerformanceReport');




        // Route::get('/acc/salaries/report', 'AnnualBudgetController@salaries_report')->name('salaries-report');
        // Route::get('/acc/salaries/report/pdf', 'AnnualBudgetController@salaries_report_pdf')->name('salaries-report-pdf');
        // Route::get('/acc/proposedannualbudget/salaries-top-report/pdf', 'AnnualBudgetController@proposedAnnualBudgetSalariesTopReportPdf')->name('proposedannualbudgetopsalaries.pdf');
        Route::get('/acc/salaries/report', [AnnualBudgetController::class, 'salaries_report'])->name('salaries-report');
        Route::get('/acc/salaries/report/pdf', [AnnualBudgetController::class, 'salaries_report_pdf'])->name('salaries-report-pdf');
        Route::get('/acc/proposedannualbudget/salaries-top-report/pdf', [AnnualBudgetController::class, 'proposedAnnualBudgetSalariesTopReportPdf'])->name('proposedannualbudgetopsalaries.pdf');


        //Proposed Annual Capital Expenditure Budget Performance
        Route::get('/acc/budget-performance/create', [AnnualBudgetController::class, 'BudgetPerformanceCreate'])->name('budgetperformace-create');
        Route::post('/acc/budget-performance/store', [AnnualBudgetController::class, 'BudgetPerformanceStore'])->name('budgetperformace-store');
        Route::get('/acc/budget-performance/pdf', [AnnualBudgetController::class, 'BudgetPerformancePdf'])->name('budgetperformace-pdf');
        Route::get('/acc/budget-performance/perf/projection/pdf', [AnnualBudgetController::class, 'BudgetPerformance_projection_Pdf'])->name('budgetperformace-perf-projection-pdf');


        //Budget Collection Upload
        Route::get('/acc/collection-upload/create', [AnnualBudgetController::class, 'CollectionUploadCreate'])->name('collectionupload-create');
        Route::post('/acc/collection-upload/upload-file', [AnnualBudgetController::class, 'BudgetPerformanceUpload'])->name('budgetperformance.upload');


        Route::get('/acc/collection-upload/upload-file/download-excel/{file_type}', [AnnualBudgetController::class, 'collectionuploaddownloadExcel'])->name('collection-upload.download.excel');

        //Create Sub Gl Account Coding Range For Auto Code Creation
        Route::get('/acc/subglaccautocodecreation/list', 'Accounts\FinanceManagement\financeController@subglaccautocodecreationList')->name('subglaccautocodecreation-list');
        Route::get('/acc/subglaccautocodecreation/create', 'Accounts\FinanceManagement\financeController@subglaccautocodecreationCreate')->name('subglaccautocodecreation-create');
        Route::post('/acc/subglaccautocodecreation/store', 'Accounts\FinanceManagement\financeController@subglaccautocodecreationStore')->name('subglaccautocodecreation-store');
        Route::get('/acc/subglaccautocodecreation/edit', 'Accounts\FinanceManagement\financeController@subglaccautocodecreationEdit')->name('subglaccautocodecreation-edit');
        Route::post('/acc/subglaccautocodecreation/update', 'Accounts\FinanceManagement\financeController@subglaccautocodecreationUpdate')->name('subglaccautocodecreation-update');
        Route::post('/acc/subglaccautocodecreation/get-companytitlebyid', 'Accounts\FinanceManagement\financeController@getcompanytitlebyid_forsubglaccautocodecreation')->name('get-companytitlebyid_forsubglaccautocodecreation');
        Route::post('/acc/subglaccautocodecreation/get-chartofacctitlebyid', 'Accounts\FinanceManagement\financeController@getchartofacctitlebyid_forsubglaccautocodecreation')->name('get-chartofacctitlebyid_forsubglaccautocodecreation');
        Route::post('/acc/subglaccautocodecreation/get-headacctypedata', 'Accounts\FinanceManagement\financeController@getheadacctypedata_forsubglaccautocodecreation')->name('get-headacctypedata_forsubglaccautocodecreation');
        Route::post('/acc/subglaccautocodecreation/check-duplicatedata', 'Accounts\FinanceManagement\financeController@checkduplicatedata_forsubglaccautocodecreation')->name('check-duplicatedata_forsubglaccautocodecreation');


        //Assign Number Range To Department For Auto Code Creation ID
        Route::get('/acc/assignnorangedeptacodec/list', 'Accounts\FinanceManagement\financeController@assignnorangedeptacodecList')->name('assignnorangedeptacodec-list');
        Route::get('/acc/assignnorangedeptacodec/create', 'Accounts\FinanceManagement\financeController@assignnorangedeptacodecCreate')->name('assignnorangedeptacodec-create');
        Route::post('/acc/assignnorangedeptacodec/store', 'Accounts\FinanceManagement\financeController@assignnorangedeptacodecStore')->name('assignnorangedeptacodec-store');
        Route::get('/acc/assignnorangedeptacodec/edit', 'Accounts\FinanceManagement\financeController@assignnorangedeptacodecEdit')->name('assignnorangedeptacodec-edit');
        Route::post('/acc/assignnorangedeptacodec/update', 'Accounts\FinanceManagement\financeController@assignnorangedeptacodecUpdate')->name('assignnorangedeptacodec-update');
        Route::post('/acc/assignnorangedeptacodec/get-companytitlebyid', 'Accounts\FinanceManagement\financeController@getcompanytitlebyid_forassignnorangedeptacodec')->name('get-companytitlebyid_forassignnorangedeptacodec');
        Route::post('/acc/assignnorangedeptacodec/get-faculty_functionalarea', 'Accounts\FinanceManagement\financeController@getfacultyfunctionalareadata_forassignnorangedeptacodec')->name('get-facultyfunctionalareadata_forassignnorangedeptacodec');
        Route::post('/acc/assignnorangedeptacodec/check-duplicatedata', 'Accounts\FinanceManagement\financeController@checkduplicatedata_forassignnorangedeptacodec')->name('check-duplicatedata_forassignnorangedeptacodec');

        //Assign Number Range To Group of Department For Auto Code Creation ID
        Route::get('/acc/assignnorangegroupdeptacodec/list', 'Accounts\FinanceManagement\financeController@assignnorangegroupdeptacodecList')->name('assignnorangegroupdeptacodec-list');
        Route::get('/acc/assignnorangegroupdeptacodec/create', 'Accounts\FinanceManagement\financeController@assignnorangegroupdeptacodecCreate')->name('assignnorangegroupdeptacodec-create');
        Route::post('/acc/assignnorangegroupdeptacodec/store', 'Accounts\FinanceManagement\financeController@assignnorangegroupdeptacodecStore')->name('assignnorangegroupdeptacodec-store');
        Route::get('/acc/assignnorangegroupdeptacodec/edit', 'Accounts\FinanceManagement\financeController@assignnorangegroupdeptacodecEdit')->name('assignnorangegroupdeptacodec-edit');
        Route::post('/acc/assignnorangegroupdeptacodec/update', 'Accounts\FinanceManagement\financeController@assignnorangegroupdeptacodecUpdate')->name('assignnorangegroupdeptacodec-update');
        Route::post('/acc/assignnorangegroupdeptacodec/get-companytitlebyid', 'Accounts\FinanceManagement\financeController@getcompanytitlebyid_forassignnorangegroupdeptacodec')->name('get-companytitlebyid_forassignnorangegroupdeptacodec');
        Route::post('/acc/assignnorangegroupdeptacodec/get-faculty_functionalarea', 'Accounts\FinanceManagement\financeController@getfacultyfunctionalareadata_forassignnorangegroupdeptacodec')->name('get-facultyfunctionalareadata_forassignnorangegroupdeptacodec');
        Route::post('/acc/assignnorangegroupdeptacodec/check-duplicatedata', 'Accounts\FinanceManagement\financeController@checkduplicatedata_forassignnorangegroupdeptacodec')->name('check-duplicatedata_forassignnorangegroupdeptacodec');


        //Create GL Accounts
        Route::get('/acc/glaccounts/list', 'Accounts\FinanceManagement\financeController@glaccountsList')->name('glaccounts-list');
        Route::get('/acc/glaccounts/report', 'Accounts\FinanceManagement\financeController@glaccountsreport')->name('glaccounts-report');
        Route::get('/acc/glaccounts/report/pdf', 'Accounts\FinanceManagement\financeController@glaccountsreport_pdf')->name('glaccounts-report-pdf');
        Route::get('/acc/glaccounts/create', 'Accounts\FinanceManagement\financeController@glaccountsCreate')->name('glaccounts-create');
        Route::post('/acc/glaccounts/store', 'Accounts\FinanceManagement\financeController@glaccountsStore')->name('glaccounts-store');
        Route::get('/acc/glaccounts/edit', 'Accounts\FinanceManagement\financeController@glaccountsEdit')->name('glaccounts-edit');
        Route::post('/acc/glaccounts/update', 'Accounts\FinanceManagement\financeController@glaccountsUpdate')->name('glaccounts-update');
        Route::post('/acc/glaccounts/get-companytitlebyid', 'Accounts\FinanceManagement\financeController@getcompanytitlebyid_forglaccounts')->name('get-companytitlebyid_forglaccounts');
        Route::post('/acc/glaccounts/get-chartofacctitlebyid', 'Accounts\FinanceManagement\financeController@getchartofacctitlebyid_forglaccounts')->name('get-chartofacctitlebyid_forglaccounts');
        Route::post('/acc/glaccounts/get-reportheadtitledata', 'Accounts\FinanceManagement\financeController@getreportheadtitledata_forglaccounts')->name('get-reportheadtitledata_forglaccounts');
        Route::post('/acc/glaccounts/get-reportclassdata', 'Accounts\FinanceManagement\financeController@getreportclassdata_forglaccounts')->name('get-reportclassdata_forglaccounts');
        Route::post('/acc/glaccounts/get-pheadaccdata', 'Accounts\FinanceManagement\financeController@getpheadaccdata_forglaccounts')->name('get-pheadaccdata_forglaccounts');
        Route::post('/acc/glaccounts/get-headofaccdata', 'Accounts\FinanceManagement\financeController@getheadofaccdata_forglaccounts')->name('get-headofaccdata_forglaccounts');
        Route::post('/acc/glaccounts/get-headacctypedata', 'Accounts\FinanceManagement\financeController@getheadacctypedata_forglaccounts')->name('get-headacctypedata_forglaccounts');
        Route::post('/acc/glaccounts/get-glaccdata', 'Accounts\FinanceManagement\financeController@getglaccdata_forglaccounts')->name('get-glaccdata_forglaccounts');
        Route::post('/acc/glaccounts/get-groupaccforisbs', 'Accounts\FinanceManagement\financeController@getgroupaccforisbsdata_forglaccounts')->name('get-groupaccforisbsdata_forglaccounts');
        Route::post('/acc/glaccounts/get-glaccnature', 'Accounts\FinanceManagement\financeController@getglaccnature_forglaccounts')->name('get-glaccnature_forglaccounts');


        //Create Sub GL Accounts
        Route::get('/acc/subglaccounts/list', 'Accounts\FinanceManagement\financeController@subglaccountsList')->name('subglaccounts-list');
        Route::get('/acc/subglaccounts/report', 'Accounts\FinanceManagement\financeController@subglaccountsreport')->name('subglaccounts-report');
        Route::get('/acc/subglaccounts/report/pdf', 'Accounts\FinanceManagement\financeController@subglaccountsreport_pdf')->name('subglaccounts-report-pdf');
        Route::get('/acc/subglaccounts/create', 'Accounts\FinanceManagement\financeController@subglaccountsCreate')->name('subglaccounts-create');
        Route::post('/acc/subglaccounts/store', 'Accounts\FinanceManagement\financeController@subglaccountsStore')->name('subglaccounts-store');

        Route::get('/acc/subglaccounts/edit', 'Accounts\FinanceManagement\financeController@subglaccountsEdit')->name('subglaccounts-edit');
        Route::post('/acc/subglaccounts/update', 'Accounts\FinanceManagement\financeController@subglaccountsUpdate')->name('subglaccounts-update');

        Route::post('/acc/subglaccounts/sub-accbyaccid', 'Accounts\FinanceManagement\financeController@getsubaccbyaccid_forsubglaccounts')->name('get-subaccbyaccid_forsubglaccounts');
        Route::post('/acc/subglaccounts/get-companytitlebyid', 'Accounts\FinanceManagement\financeController@getcompanytitlebyid_forsubglaccounts')->name('get-companytitlebyid_forsubglaccounts');
        Route::post('/acc/subglaccounts/get-chartofacctitlebyid', 'Accounts\FinanceManagement\financeController@getchartofacctitlebyid_forsubglaccounts')->name('get-chartofacctitlebyid_forsubglaccounts');
        Route::post('/acc/subglaccounts/get-headacctypedata', 'Accounts\FinanceManagement\financeController@getheadacctypedata_forsubglaccounts')->name('get-headacctypedata_forsubglaccounts');
        Route::post('/acc/subglaccounts/get-glaccdata', 'Accounts\FinanceManagement\financeController@getglaccdata_forsubglaccounts')->name('get-glaccdata_forsubglaccounts');
        Route::post('/acc/subglaccounts/get-subglaccdata', 'Accounts\FinanceManagement\financeController@getsubglaccdata_forsubglaccounts')->name('get-subglaccdata_forsubglaccounts');
        Route::post('/acc/subglaccounts/get-glaccnature', 'Accounts\FinanceManagement\financeController@getglaccnature_forsubglaccounts')->name('get-glaccnature_forsubglaccounts');
        Route::post('/acc/subglaccounts/get-groupaccforbudgeting', 'Accounts\FinanceManagement\financeController@getgroupaccforbudgetingdata_forsubglaccounts')->name('get-groupaccforbudgetingdata_forsubglaccounts');



        //Assign GL Accounts To Report & Chart Of Account Structures ***Backend Pending***
        Route::get('/acc/assignglacctorchartacc/list', 'Accounts\FinanceManagement\financeController@assignglacctorchartaccList')->name('assignglacctorchartacc-list');
        Route::get('/acc/assignglacctorchartacc/create', 'Accounts\FinanceManagement\financeController@assignglacctorchartaccCreate')->name('assignglacctorchartacc-create');
        Route::post('/acc/assignglacctorchartacc/store', 'Accounts\FinanceManagement\financeController@assignglacctorchartaccStore')->name('assignglacctorchartacc-store');

        Route::get('/acc/assignglacctorchartacc/edit', 'Accounts\FinanceManagement\financeController@assignglacctorchartaccEdit')->name('assignglacctorchartacc-edit');
        Route::post('/acc/assignglacctorchartacc/update', 'Accounts\FinanceManagement\financeController@assignglacctorchartaccUpdate')->name('assignglacctorchartacc-update');

        Route::post('/acc/assignglacctorchartacc/get-companytitlebyid', 'Accounts\FinanceManagement\financeController@getcompanytitlebyid_forassignglacctorchartacc')->name('get-companytitlebyid_forassignglacctorchartacc');

        Route::post('/acc/assignglacctorchartacc/get-chartofacctitlebyid', 'Accounts\FinanceManagement\financeController@getchartofacctitlebyid_forassignglacctorchartacc')->name('get-chartofacctitlebyid_forassignglacctorchartacc');

        Route::post('/acc/assignglacctorchartacc/get-reportheadtitledata', 'Accounts\FinanceManagement\financeController@getreportheadtitledata_forassignglacctorchartacc')->name('get-reportheadtitle_forassignglacctorchartacc');
        Route::post('/acc/assignglacctorchartacc/get-reportclassdata', 'Accounts\FinanceManagement\financeController@getreportclassdata_forassignglacctorchartacc')->name('get-reportclassdata_forassignglacctorchartacc');
        Route::post('/acc/assignglacctorchartacc/get-headofaccdata', 'Accounts\FinanceManagement\financeController@getheadofaccdata_forassignglacctorchartacc')->name('get-headofaccdata_forassignglacctorchartacc');
        Route::post('/acc/assignglacctorchartacc/get-headacctypedata', 'Accounts\FinanceManagement\financeController@getheadacctypedata_forassignglacctorchartacc')->name('get-headacctypedata_forassignglacctorchartacc');
        Route::post('/acc/assignglacctorchartacc/get-groupaccdata', 'Accounts\FinanceManagement\financeController@getgroupaccdata_forassignglacctorchartacc')->name('get-groupaccdata_forassignglacctorchartacc');
        Route::post('/acc/assignglacctorchartacc/get-pheadaccdata', 'Accounts\FinanceManagement\financeController@getpheadaccdata_forassignglacctorchartacc')->name('get-pheadaccdata_forassignglacctorchartacc');
        Route::post('/acc/assignglacctorchartacc/get-glaccdata', 'Accounts\FinanceManagement\financeController@getglaccdata_forassignglacctorchartacc')->name('get-glaccdata_forassignglacctorchartacc');


        //Financial Year
        Route::get('/acc/financialyear/list', 'Accounts\FinanceManagement\financialYearController@financial_yearList')->name('financial_year-list');
        Route::get('/acc/financialyear/create', 'Accounts\FinanceManagement\financialYearController@financial_yearCreate')->name('financial_year-create');
        Route::post('/acc/financialyear/store', 'Accounts\FinanceManagement\financialYearController@financial_yearStore')->name('financial_year-store');

        Route::get('/acc/financialyear/edit', 'Accounts\FinanceManagement\financialYearController@financial_yearEdit')->name('financial_year-edit');
        Route::post('/acc/financialyear/update', 'Accounts\FinanceManagement\financialYearController@financial_yearUpdate')->name('financial_year-update');

        Route::post('/acc/financialyear/get-companytitlebyid', 'Accounts\FinanceManagement\financialYearController@getcompanytitlebyid_forfinancial_year')->name('get-companytitlebyid_forfinancial_year');
        Route::post('/acc/financialyear/check-duplicatedata', 'Accounts\FinanceManagement\financialYearController@checkduplicatedata_forfinancial_year')->name('check-duplicatedata_forfinancial_year');


        //Financial Year Close/Open
        Route::get('/acc/financialyear/copen/list', 'Accounts\FinanceManagement\financialYearController@close_open_financial_yearList')->name('close_open_financial_year-list');
        Route::get('/acc/financialyear/copen/create', 'Accounts\FinanceManagement\financialYearController@close_open_financial_yearCreate')->name('close_open_financial_year-create');
        Route::post('/acc/financialyear/copen/store', 'Accounts\FinanceManagement\financialYearController@close_open_financial_yearStore')->name('close_open_financial_year-store');

        Route::get('/acc/financialyear/copen/edit', 'Accounts\FinanceManagement\financialYearController@close_open_financial_yearEdit')->name('close_open_financial_year-edit');
        Route::post('/acc/financialyear/copen/update', 'Accounts\FinanceManagement\financialYearController@close_open_financial_yearUpdate')->name('close_open_financial_year-update');

        Route::post('/acc/financialyear/copen/get-companytitlebyid', 'Accounts\FinanceManagement\financialYearController@getcompanytitlebyid_forclose_open_financial_year')->name('get-companytitlebyid_forclose_open_financial_year');
        Route::post('/acc/financialyear/copen/get-financialyeartitlebyid', 'Accounts\FinanceManagement\financialYearController@getfinancialyeartitlebyid_forclose_open_financial_year')->name('get-financialyeartitlebyid_forclose_open_financial_year');

        //Month Range Financial Year
        Route::get('/acc/financialyear/monthrange/list', 'Accounts\FinanceManagement\financialYearController@monthrange_financial_yearList')->name('month_range_financial_year-list');
        Route::get('/acc/financialyear/monthrange/create', 'Accounts\FinanceManagement\financialYearController@monthrange_financial_yearCreate')->name('month_range_financial_year-create');
        Route::post('/acc/financialyear/monthrange/store', 'Accounts\FinanceManagement\financialYearController@monthrange_financial_yearStore')->name('month_range_financial_year-store');

        Route::get('/acc/financialyear/monthrange/edit', 'Accounts\FinanceManagement\financialYearController@monthrange_financial_yearEdit')->name('month_range_financial_year-edit');
        Route::post('/acc/financialyear/monthrange/update', 'Accounts\FinanceManagement\financialYearController@monthrange_financial_yearUpdate')->name('month_range_financial_year-update');

        Route::post('/acc/financialyear/monthrange/get-companytitlebyid', 'Accounts\FinanceManagement\financialYearController@getcompanytitlebyid_formonthrange_financial_year')->name('get-companytitlebyid_formonth_range_financial_year');
        Route::post('/acc/financialyear/monthrange/get-financialyeartitlebyid', 'Accounts\FinanceManagement\financialYearController@getfinancialyeartitlebyid_formonthrange_financial_year')->name('get-financialyeartitlebyid_formonth_range_financial_year');
        Route::post('/acc/financialyear/monthrange/check-duplicatedata', 'Accounts\FinanceManagement\financialYearController@checkduplicatedata_formonthrange_financial_year')->name('check-duplicatedata_formonth_range_financial_year');

        /*
|--------------------------------------------------------------------------
| Finance Reports START
|--------------------------------------------------------------------------
*/
        // Tax Report

        Route::get('/acc/tax/reports', [TaxController::class, 'tax_reports'])->name('taxReports');
        Route::get('/acc_transactions_report', [TaxController::class, 'index'])->name('transactions.index');
        Route::get('/acc_transactions_report/data', [TaxController::class, 'getTransactions'])->name('transactions.data');
        Route::post('/acc_transactions_report/psidupdate', [TaxController::class, 'psidupdate'])->name('psid.update');


        Route::get('/acc/reports/gl-reports', 'Accounts\FinanceManagement\financeReportsController@gl_reports')->name('acc-reports-gl-reports');
        Route::post('/acc/reports/getsubgl', 'Accounts\FinanceManagement\financeReportsController@get_sub_gl_dropdown')->name('acc-reports-get-sub-gl-dropdown');
        Route::post('/acc/reports/getinstitutebyproject', 'Accounts\FinanceManagement\financeReportsController@get_getinstitutebyproject_dropdown')->name('acc-reports-getinstitutebyproject-dropdown');
        Route::post('/acc/reports/getdeptbyfaculty', 'Accounts\FinanceManagement\financeReportsController@get_getdeptbyfaculty_dropdown')->name('acc-reports-getdeptbyfaculty-dropdown');

        Route::post('gl_report_ajax', 'Accounts\FinanceManagement\financeReportsController@gl_report_ajax')->name('gl_report_ajax');


        // PDF
        Route::get('/acc/reports/gl-report/pdf', 'Accounts\FinanceManagement\financeReportsController@gl_reports_pdf')->name('gl-reports-pdf');


        // Account Trial Balance for CFY
        Route::get('/acc/reports/financial/statements', 'Accounts\FinanceManagement\financeReportsController@financial_statements_reports')->name('acc-reports-financial-statements-reports');
        Route::get('/acc/reports/trialbalance/cfy', 'Accounts\FinanceManagement\financeReportsController@account_trial_balance_sample_for_cfy_pdf')->name('acc-reports-trialbalance-cfy');

        Route::post('/get-gl-report-data', 'Accounts\FinanceManagement\financeReportsController@getGlReportData')->name('get-gl-report-data');

        Route::get('/acc/reports/withholdingsales/taxon-services/report', 'Accounts\FinanceManagement\financeReportsController@withholding_sales_taxon_services_report')->name('acc-reports-withholding-sales-taxon-services-report');
        Route::post('/acc/reports/withholdingsales/taxon-services/submit', 'Accounts\FinanceManagement\financeReportsController@withholding_sales_taxon_services_submit')->name('acc-reports-withholding-sales-taxon-services-submit');
        Route::get('/acc/reports/sales/taxon-services/report', 'Accounts\FinanceManagement\financeReportsController@sales_taxon_services_report')->name('acc-reports-sales-taxon-services-report');
        Route::post('/acc/reports/sales/taxon-services/submit', 'Accounts\FinanceManagement\financeReportsController@sales_taxon_services_submit')->name('acc-reports-sales-taxon-services-submit');
        /*
|--------------------------------------------------------------------------
| Finance Reports END
|--------------------------------------------------------------------------
*/

        //Create Head Budgeting Account
        Route::get('/acc/headofbudgetingaccount/create', 'Accounts\FinanceManagement\financebudgetingController@headofbudgetingaccountCreate')->name('headofbudgetingaccount-create');
        Route::post('/acc/headofbudgetingaccount/store', 'Accounts\FinanceManagement\financebudgetingController@headofbudgetingaccountStore')->name('headofbudgetingaccount-store');
        Route::get('/acc/headofbudgetingaccount/list', 'Accounts\FinanceManagement\financebudgetingController@headofbudgetingaccountList')->name('headofbudgetingaccount-list');

        Route::get('/acc/headofbudgetingaccount/edit', 'Accounts\FinanceManagement\financebudgetingController@headofbudgetingaccountEdit')->name('headofbudgetingaccount-edit');
        Route::post('/acc/headofbudgetingaccount/update', 'Accounts\FinanceManagement\financebudgetingController@headofbudgetingaccountUpdate')->name('headofbudgetingaccount-update');
        //Create Head Budgeting Account AJAX
        Route::post('/acc/headofbudgetingaccount/get-companytitlebyid', 'Accounts\FinanceManagement\financebudgetingController@getcompanytitlebyid_forheadofbudgetingaccount')->name('get-companytitlebyid_forheadofbudgetingaccount');
        Route::post('/acc/headofbudgetingaccount/check-duplicatedata', 'Accounts\FinanceManagement\financebudgetingController@checkduplicate_forheadofbudgetingaccount')->name('check-duplicatedata_forheadofbudgetingaccount');


        // BUDGET ACCOUNT TYPE
        Route::get('/acc/budgetaccounttype/create', 'Accounts\FinanceManagement\financebudgetingController@budgetaccounttypeCreate')->name('budgetaccounttype-create');
        Route::post('/acc/budgetaccounttype/store', 'Accounts\FinanceManagement\financebudgetingController@budgetaccounttypeStore')->name('budgetaccounttype-store');
        Route::get('/acc/budgetaccounttype/list', 'Accounts\FinanceManagement\financebudgetingController@budgetaccounttypeList')->name('budgetaccounttype-list');

        Route::get('/acc/budgetaccounttype/edit', 'Accounts\FinanceManagement\financebudgetingController@budgetaccounttypeEdit')->name('budgetaccounttype-edit');
        Route::post('/acc/budgetaccounttype/update', 'Accounts\FinanceManagement\financebudgetingController@budgetaccounttypeUpdate')->name('budgetaccounttype-update');


        //Create BUDGET ACCOUNT TYPE AJAX
        Route::post('/acc/budgetaccounttype/get-companytitlebyid', 'Accounts\FinanceManagement\financebudgetingController@getcompanytitlebyid_forbudgetaccounttype')->name('get-companytitlebyid_forbudgetaccounttype');
        Route::post('/acc/budgetaccounttype/get-accounttitlebyid', 'Accounts\FinanceManagement\financebudgetingController@getaccounttitlebyid_forbudgetaccounttype')->name('get-accounttitlebyid_forbudgetaccounttype');
        Route::post('/acc/budgetaccounttype/check-duplicatedata', 'Accounts\FinanceManagement\financebudgetingController@checkduplicate_forbudgetaccounttype')->name('check-duplicatedata_forbudgetaccounttype');

        //ASSIGN BUDGET ACCOUNT TYPE TO HEAD OF ACCOUNT, REPORT HEAD & CLASS
        Route::get('/acc/budgetaccounttypetoheadofaccount/create', 'Accounts\FinanceManagement\financebudgetingController@budgetaccounttypetoheadofaccountCreate')->name('budgetaccounttypetoheadofaccount-create');
        Route::post('/acc/budgetaccounttypetoheadofaccount/store', 'Accounts\FinanceManagement\financebudgetingController@budgetaccounttypetoheadofaccountStore')->name('budgetaccounttypetoheadofaccount-store');
        Route::get('/acc/budgetaccounttypetoheadofaccount/list', 'Accounts\FinanceManagement\financebudgetingController@budgetaccounttypetoheadofaccountList')->name('budgetaccounttypetoheadofaccount-list');

        Route::get('/acc/budgetaccounttypetoheadofaccount/edit', 'Accounts\FinanceManagement\financebudgetingController@budgetaccounttypetoheadofaccountEdit')->name('budgetaccounttypetoheadofaccount-edit');
        Route::post('/acc/budgetaccounttypetoheadofaccount/update', 'Accounts\FinanceManagement\financebudgetingController@budgetaccounttypetoheadofaccountUpdate')->name('budgetaccounttypetoheadofaccount-update');

        //Ajax
        Route::post('/acc/budgetaccounttypetoheadofaccount/get-companytitlebyid', 'Accounts\FinanceManagement\financebudgetingController@getcompanytitlebyid_forbudgetaccounttypetoheadofaccount')->name('get-companytitlebyid_forbudgetaccounttypetoheadofaccount');
        Route::post('/acc/budgetaccounttypetoheadofaccount/get-budgetheaddatabyid', 'Accounts\FinanceManagement\financebudgetingController@getbudgetheaddatabyid_forbudgetaccounttypetoheadofaccount')->name('get-budgetheaddatabyid_forbudgetaccounttypetoheadofaccount');
        Route::post('/acc/budgetaccounttypetoheadofaccount/get-budgetacctypedatabyid', 'Accounts\FinanceManagement\financebudgetingController@getbudgetacctypedatabyid_forbudgetaccounttypetoheadofaccount')->name('get-budgetacctypedatabyid_forbudgetaccounttypetoheadofaccount');
        Route::post('/acc/budgetaccounttypetoheadofaccount/check-duplicatedata', 'Accounts\FinanceManagement\financebudgetingController@checkduplicatedata_forbudgetaccounttypetoheadofaccount')->name('check-duplicatedata_forbudgetaccounttypetoheadofaccount');


        //BUDGET GROUP ACCOUNTS
        Route::get('/acc/budgetgroupaccount/create', 'Accounts\FinanceManagement\financebudgetingController@budgetgroupaccountCreate')->name('budgetgroupaccount-create');
        Route::post('/acc/budgetgroupaccount/store', 'Accounts\FinanceManagement\financebudgetingController@budgetgroupaccountStore')->name('budgetgroupaccount-store');
        Route::get('/acc/budgetgroupaccount/list', 'Accounts\FinanceManagement\financebudgetingController@budgetgroupaccountList')->name('budgetgroupaccount-list');

        Route::get('/acc/budgetgroupaccount/edit', 'Accounts\FinanceManagement\financebudgetingController@budgetgroupaccountEdit')->name('budgetgroupaccount-edit');
        Route::post('/acc/budgetgroupaccount/update', 'Accounts\FinanceManagement\financebudgetingController@budgetgroupaccountUpdate')->name('budgetgroupaccount-update');

        //AJAX
        Route::post('/acc/budgetgroupaccount/get-companytitlebyid', 'Accounts\FinanceManagement\financebudgetingController@getcompanytitlebyid_forbudgetgroupaccount')->name('get-companytitlebyid_forbudgetgroupaccount');
        Route::post('/acc/budgetgroupaccount/get-reportheadtitledatabyid', 'Accounts\FinanceManagement\financebudgetingController@getreportheadtitledatabyid_forbudgetgroupaccount')->name('get-reportheadtitledatabyid_forbudgetgroupaccount');
        Route::post('/acc/budgetgroupaccount/get-reportclassdatabyid', 'Accounts\FinanceManagement\financebudgetingController@getreportclassdatabyid_forbudgetgroupaccount')->name('get-reportclassdatabyid_forbudgetgroupaccount');
        Route::post('/acc/budgetgroupaccount/get-pheadaccdatabyid', 'Accounts\FinanceManagement\financebudgetingController@getpheadaccdatabyid_forbudgetgroupaccount')->name('get-pheadaccdatabyid_forbudgetgroupaccount');
        Route::post('/acc/budgetgroupaccount/get-budgetheaddatabyid', 'Accounts\FinanceManagement\financebudgetingController@getbudgetheaddatabyid_forbudgetgroupaccount')->name('get-budgetheaddatabyid_forbudgetgroupaccount');
        Route::post('/acc/budgetgroupaccount/get-budgetacctypedatabyid', 'Accounts\FinanceManagement\financebudgetingController@getbudgetacctypedatabyid_forbudgetgroupaccount')->name('get-budgetacctypedatabyid_forbudgetgroupaccount');

        Route::post('/acc/budgetgroupaccount/check-duplicatedata', 'Accounts\FinanceManagement\financebudgetingController@checkduplicatedata_forbudgetgroupaccount')->name('check-duplicatedata_forbudgetgroupaccount');


        //BUDGET GROUP ACCOUNT TO BUDGET HEAD & ACCOUNT TYPE

        Route::get('/acc/budgetgroupaccounttobudgetheadandaccounttype/create', 'Accounts\FinanceManagement\financebudgetingController@budgetgroupaccounttobudgetheadandaccounttypeCreate')->name('budgetgroupaccounttobudgetheadandaccounttype-create');
        Route::post('/acc/budgetgroupaccounttobudgetheadandaccounttype/store', 'Accounts\FinanceManagement\financebudgetingController@budgetgroupaccounttobudgetheadandaccounttypeStore')->name('budgetgroupaccounttobudgetheadandaccounttype-store');
        Route::get('/acc/budgetgroupaccounttobudgetheadandaccounttype/list', 'Accounts\FinanceManagement\financebudgetingController@budgetgroupaccounttobudgetheadandaccounttypeList')->name('budgetgroupaccounttobudgetheadandaccounttype-list');

        Route::get('/acc/budgetgroupaccounttobudgetheadandaccounttype/edit', 'Accounts\FinanceManagement\financebudgetingController@budgetgroupaccounttobudgetheadandaccounttypeEdit')->name('budgetgroupaccounttobudgetheadandaccounttype-edit');
        Route::post('/acc/budgetgroupaccounttobudgetheadandaccounttype/update', 'Accounts\FinanceManagement\financebudgetingController@budgetgroupaccounttobudgetheadandaccounttypeUpdate')->name('budgetgroupaccounttobudgetheadandaccounttype-update');


        //AJAX
        Route::post('/acc/budgetgroupaccounttobudgetheadandaccounttype/get-companytitlebyid', 'Accounts\FinanceManagement\financebudgetingController@getcompanytitlebyid_forbudgetgroupaccounttobudgetheadandaccounttype')->name('get-companytitlebyid_forbudgetgroupaccounttobudgetheadandaccounttype');
        Route::post('/acc/budgetgroupaccounttobudgetheadandaccounttype/get-reportheadtitledatabyid', 'Accounts\FinanceManagement\financebudgetingController@getreportheadtitledatabyid_forbudgetgroupaccounttobudgetheadandaccounttype')->name('get-reportheadtitledatabyid_forbudgetgroupaccounttobudgetheadandaccounttype');
        Route::post('/acc/budgetgroupaccounttobudgetheadandaccounttype/get-reportclassdatabyid', 'Accounts\FinanceManagement\financebudgetingController@getreportclassdatabyid_forbudgetgroupaccounttobudgetheadandaccounttype')->name('get-reportclassdatabyid_forbudgetgroupaccounttobudgetheadandaccounttype');
        Route::post('/acc/budgetgroupaccounttobudgetheadandaccounttype/get-pheadaccdatabyid', 'Accounts\FinanceManagement\financebudgetingController@getpheadaccdatabyid_forbudgetgroupaccounttobudgetheadandaccounttype')->name('get-pheadaccdatabyid_forbudgetgroupaccounttobudgetheadandaccounttype');
        Route::post('/acc/budgetgroupaccounttobudgetheadandaccounttype/get-budgetheaddatabyid', 'Accounts\FinanceManagement\financebudgetingController@getbudgetheaddatabyid_forbudgetgroupaccounttobudgetheadandaccounttype')->name('get-budgetheaddatabyid_forbudgetgroupaccounttobudgetheadandaccounttype');
        Route::post('/acc/budgetgroupaccounttobudgetheadandaccounttype/get-budgetacctypedatabyid', 'Accounts\FinanceManagement\financebudgetingController@getbudgetacctypedatabyid_forbudgetgroupaccounttobudgetheadandaccounttype')->name('get-budgetacctypedatabyid_forbudgetgroupaccounttobudgetheadandaccounttype');
        Route::post('/acc/budgetgroupaccounttobudgetheadandaccounttype/get-budgetgroupaccdatabyid', 'Accounts\FinanceManagement\financebudgetingController@getbudgetgroupaccdatabyid_forbudgetgroupaccounttobudgetheadandaccounttype')->name('get-budgetgroupaccdatabyid_forbudgetgroupaccounttobudgetheadandaccounttype');
        Route::post('/acc/budgetgroupaccounttobudgetheadandaccounttype/check-duplicatedata', 'Accounts\FinanceManagement\financebudgetingController@checkduplicatedata_forbudgetgroupaccounttobudgetheadandaccounttype')->name('check-duplicatedata_forbudgetgroupaccounttobudgetheadandaccounttype');


        //SUB GL ACCOUNTS TO BUDGET GROUP ACCOUNT
        Route::get('/acc/subglaccounttobudgetgroupaccount/create', 'Accounts\FinanceManagement\financebudgetingController@subglaccounttobudgetgroupaccountCreate')->name('subglaccounttobudgetgroupaccount-create');
        Route::post('/acc/subglaccounttobudgetgroupaccount/store', 'Accounts\FinanceManagement\financebudgetingController@subglaccounttobudgetgroupaccountStore')->name('subglaccounttobudgetgroupaccount-store');
        Route::get('/acc/subglaccounttobudgetgroupaccount/list', 'Accounts\FinanceManagement\financebudgetingController@subglaccounttobudgetgroupaccountList')->name('subglaccounttobudgetgroupaccount-list');

        Route::get('/acc/subglaccounttobudgetgroupaccount/edit', 'Accounts\FinanceManagement\financebudgetingController@subglaccounttobudgetgroupaccountEdit')->name('subglaccounttobudgetgroupaccount-edit');
        Route::post('/acc/subglaccounttobudgetgroupaccount/update', 'Accounts\FinanceManagement\financebudgetingController@subglaccounttobudgetgroupaccountUpdate')->name('subglaccounttobudgetgroupaccount-update');

        //AJAX
        Route::post('/acc/subglaccounttobudgetgroupaccount/get-companytitlebyid', 'Accounts\FinanceManagement\financebudgetingController@getcompanytitlebyid_forsubglaccounttobudgetgroupaccount')->name('get-companytitlebyid_forsubglaccounttobudgetgroupaccount');
        Route::post('/acc/subglaccounttobudgetgroupaccount/get-reportheadtitledatabyid', 'Accounts\FinanceManagement\financebudgetingController@getreportheadtitledatabyid_forsubglaccounttobudgetgroupaccount')->name('get-reportheadtitledatabyid_forsubglaccounttobudgetgroupaccount');
        Route::post('/acc/subglaccounttobudgetgroupaccount/get-reportclassdatabyid', 'Accounts\FinanceManagement\financebudgetingController@getreportclassdatabyid_forsubglaccounttobudgetgroupaccount')->name('get-reportclassdatabyid_forsubglaccounttobudgetgroupaccount');
        Route::post('/acc/subglaccounttobudgetgroupaccount/get-pheadaccdatabyid', 'Accounts\FinanceManagement\financebudgetingController@getpheadaccdatabyid_forsubglaccounttobudgetgroupaccount')->name('get-pheadaccdatabyid_forsubglaccounttobudgetgroupaccount');
        Route::post('/acc/subglaccounttobudgetgroupaccount/get-budgetheaddatabyid', 'Accounts\FinanceManagement\financebudgetingController@getbudgetheaddatabyid_forsubglaccounttobudgetgroupaccount')->name('get-budgetheaddatabyid_forsubglaccounttobudgetgroupaccount');
        Route::post('/acc/subglaccounttobudgetgroupaccount/get-budgetacctypedatabyid', 'Accounts\FinanceManagement\financebudgetingController@getbudgetacctypedatabyid_forsubglaccounttobudgetgroupaccount')->name('get-budgetacctypedatabyid_forsubglaccounttobudgetgroupaccount');
        Route::post('/acc/subglaccounttobudgetgroupaccount/get-budgetgroupaccdatabyid', 'Accounts\FinanceManagement\financebudgetingController@getbudgetgroupaccdatabyid_forsubglaccounttobudgetgroupaccount')->name('get-budgetgroupaccdatabyid_forsubglaccounttobudgetgroupaccount');
        Route::post('/acc/subglaccounttobudgetgroupaccount/get-subglaccdatabyid', 'Accounts\FinanceManagement\financebudgetingController@getsubglaccdatabyid_forsubglaccounttobudgetgroupaccount')->name('get-subglaccdatabyid_forsubglaccounttobudgetgroupaccount');
        Route::post('/acc/subglaccounttobudgetgroupaccount/check-duplicatedata', 'Accounts\FinanceManagement\financebudgetingController@checkduplicatedata_forsubglaccounttobudgetgroupaccount')->name('check-duplicatedata_forsubglaccounttobudgetgroupaccount');

        // });
        // ** Account Payable START **

        //ASSIGN CODE RANGE TO HEAD OF ITEMS

        Route::get('/acc/payable/assigncoderangetoheadofitems/list', 'Accounts\FinanceManagement\AccountPayableController@assigncoderangetoheadofitemList')->name('assigncoderangetoheadofitems-list');
        Route::get('/acc/payable/assigncoderangetoheadofitems/create', 'Accounts\FinanceManagement\AccountPayableController@assigncoderangetoheadofitemCreate')->name('assigncoderangetoheadofitems-create');
        Route::post('/acc/payable/assigncoderangetoheadofitems/store', 'Accounts\FinanceManagement\AccountPayableController@assigncoderangetoheadofitemStore')->name('assigncoderangetoheadofitems-store');

        //   Route::get('/acc/assigncoderangetoheadofitems/edit','Accounts\FinanceManagement\AccountPayableController@assigncoderangetoheadofitemEdit')->name('assigncoderangetoheadofitems-edit');
        //   Route::post('/acc/assigncoderangetoheadofitems/update','Accounts\FinanceManagement\AccountPayableController@assigncoderangetoheadofitemUpdate')->name('assigncoderangetoheadofitems-update');
        //Ajax

        Route::post('/acc/assigncoderangetoheadofitems/get-companytitlebyid', 'Accounts\FinanceManagement\AccountPayableController@getcompanytitlebyid_forassigncoderangetoheadofitems')->name('get-companytitlebyid_forassigncoderangetoheadofitems');
        Route::post('/acc/assigncoderangetoheadofitems/get-headofitemtypedata', 'Accounts\FinanceManagement\AccountPayableController@getheadofitemtypedata_forassigncoderangetoheadofitems')->name('get-headofitemtypedata_forassigncoderangetoheadofitems');


        Route::post('/acc/assigncoderangetoheadofitems/check-duplicatedata', 'Accounts\FinanceManagement\AccountPayableController@checkduplicatedata_forassigncoderangetoheadofitems')->name('check-duplicatedata_forassigncoderangetoheadofitems');

        //ASSIGN CODE RANGE TO GROUP OF ITEMS

        Route::get('/acc/payable/assigncoderangetogroupofitems/list', 'Accounts\FinanceManagement\AccountPayableController@assigncoderangetogroupofitemList')->name('assigncoderangetogroupofitem-list');
        Route::get('/acc/payable/assigncoderangetogroupofitems/create', 'Accounts\FinanceManagement\AccountPayableController@assigncoderangetogroupofitemCreate')->name('assigncoderangetogroupofitem-create');
        Route::post('/acc/payable/assigncoderangetogroupofitems/store', 'Accounts\FinanceManagement\AccountPayableController@assigncoderangetogroupofitemStore')->name('assigncoderangetogroupofitem-store');

        //   Route::get('/acc/assigncoderangetogroupofitems/edit','Accounts\FinanceManagement\AccountPayableController@assigncoderangetogroupofitemEdit')->name('assigncoderangetogroupofitem-edit');
        //   Route::post('/acc/assigncoderangetogroupofitems/update','Accounts\FinanceManagement\AccountPayableController@assigncoderangetogroupofitemUpdate')->name('assigncoderangetogroupofitem-update');
        //Ajax

        Route::post('/acc/assigncoderangetogroupofitems/get-companytitlebyid', 'Accounts\FinanceManagement\AccountPayableController@getcompanytitlebyid_forassigncoderangetogroupofitem')->name('get-companytitlebyid_forassigncoderangetogroupofitem');
        Route::post('/acc/assigncoderangetogroupofitems/get-groupofitemtypedata', 'Accounts\FinanceManagement\AccountPayableController@getheadofitemtypedata_forassigncoderangetogroupofitem')->name('get-groupofitemtypedata_forassigncoderangetogroupofitem');
        Route::post('/acc/assigncoderangetogroupofitems/check-duplicatedata', 'Accounts\FinanceManagement\AccountPayableController@checkduplicatedata_forassigncoderangetogroupofitems')->name('check-duplicatedata_forassigncoderangetogroupofitem');


        //ASSIGN CODE RANGE TO FIXED ASSETS ITEMS

        Route::get('/acc/payable/assigncoderangetofixedassetsitems/list', 'Accounts\FinanceManagement\AccountPayableController@assigncoderangetofixedassetsitemsList')->name('assigncoderangetofixedassetsitems-list');
        Route::get('/acc/payable/assigncoderangetofixedassetsitems/create', 'Accounts\FinanceManagement\AccountPayableController@assigncoderangetofixedassetsitemsCreate')->name('assigncoderangetofixedassetsitems-create');
        Route::post('/acc/payable/assigncoderangetofixedassetsitems/store', 'Accounts\FinanceManagement\AccountPayableController@assigncoderangetofixedassetsitemsStore')->name('assigncoderangetofixedassetsitems-store');

        Route::get('/acc/assigncoderangetofixedassetsitems/edit', 'Accounts\FinanceManagement\AccountPayableController@assigncoderangetofixedassetsitemsEdit')->name('assigncoderangetofixedassetsitems-edit');
        Route::post('/acc/assigncoderangetofixedassetsitems/update', 'Accounts\FinanceManagement\AccountPayableController@assigncoderangetofixedassetsitemsUpdate')->name('assigncoderangetofixedassetsitems-update');
        //Ajax

        Route::post('/acc/assigncoderangetofixedassetsitems/get-companytitlebyid', 'Accounts\FinanceManagement\AccountPayableController@getcompanytitlebyid_forassigncoderangetofixedassetsitems')->name('get-companytitlebyid_forassigncoderangetofixedassetsitems');
        Route::post('/acc/assigncoderangetofixedassetsitems/get-headofitemtypedata', 'Accounts\FinanceManagement\AccountPayableController@getheadofitemtypedata_forassigncoderangetofixedassetsitems')->name('get-headofitemtypedata_forassigncoderangetofixedassetsitems');
        Route::post('/acc/assigncoderangetofixedassetsitems/get-subglaccdata', 'Accounts\FinanceManagement\AccountPayableController@getsubglaccdata_forassigncoderangetofixedassetsitems')->name('get-subglaccdata_forassigncoderangetofixedassetsitems');
        Route::post('/acc/assigncoderangetofixedassetsitems/check-duplicatedata', 'Accounts\FinanceManagement\AccountPayableController@checkduplicatedata_forassigncoderangetofixedassetsitems')->name('check-duplicatedata_forassigncoderangetofixedassetsitems');

        //ASSIGN CODE RANGE TO OPERATING ITEMS

        Route::get('/acc/payable/assigncoderangetooperatingitems/list', 'Accounts\FinanceManagement\AccountPayableController@assigncoderangetooperatingitemsList')->name('assigncoderangetooperatingitems-list');
        Route::get('/acc/payable/assigncoderangetooperatingitems/create', 'Accounts\FinanceManagement\AccountPayableController@assigncoderangetooperatingitemsCreate')->name('assigncoderangetooperatingitems-create');
        Route::post('/acc/payable/assigncoderangetooperatingitems/store', 'Accounts\FinanceManagement\AccountPayableController@assigncoderangetooperatingitemsStore')->name('assigncoderangetooperatingitems-store');
        //Ajax
        Route::post('/acc/assigncoderangetooperatingitems/get-companytitlebyid', 'Accounts\FinanceManagement\AccountPayableController@getcompanytitlebyid_forassigncoderangetooperatingitems')->name('get-companytitlebyid_forassigncoderangetooperatingitems');
        Route::post('/acc/assigncoderangetooperatingitems/get-headofitemtypedata', 'Accounts\FinanceManagement\AccountPayableController@getheadofitemtypedata_forassigncoderangetooperatingitems')->name('get-headofitemtypedata_forassigncoderangetooperatingitems');
        Route::post('/acc/assigncoderangetooperatingitems/check-duplicatedata', 'Accounts\FinanceManagement\AccountPayableController@checkduplicatedata_forassigncoderangetooperatingitems')->name('check-duplicatedata_forassigncoderangetooperatingitems');


        // Create Head Of Item
        Route::get('/acc/payable/headofitems/list', 'Accounts\FinanceManagement\AccountPayableController@headofitemsList')->name('headofitems-list');
        Route::get('/acc/payable/headofitems/create', 'Accounts\FinanceManagement\AccountPayableController@headofitemsCreate')->name('headofitems-create');
        Route::post('/acc/payable/headofitems/store', 'Accounts\FinanceManagement\AccountPayableController@headofitemsStore')->name('headofitems-store');

        Route::get('/acc/payable/headofitems/edit', 'Accounts\FinanceManagement\AccountPayableController@headofitemsEdit')->name('headofitems-edit');
        Route::post('/acc/payable/headofitems/update', 'Accounts\FinanceManagement\AccountPayableController@headofitemsUpdate')->name('headofitems-update');

        Route::post('/acc/payable/headofitems/get-companytitlebyid', 'Accounts\FinanceManagement\AccountPayableController@getcompanytitlebyid_forheadofitems')->name('get-companytitlebyid_forheadofitems');
        Route::post('/acc/payable/headofitems/check-headofitemsdata', 'Accounts\FinanceManagement\AccountPayableController@check_headofitemsdata')->name('check-headofitemsdata');

        // Create Head Of Item Type
        Route::get('/acc/payable/headofitemstype/list', 'Accounts\FinanceManagement\AccountPayableController@headofitemstypeList')->name('headofitemstype-list');
        Route::get('/acc/payable/headofitemstype/create', 'Accounts\FinanceManagement\AccountPayableController@headofitemstypeCreate')->name('headofitemstype-create');
        Route::post('/acc/payable/headofitemstype/store', 'Accounts\FinanceManagement\AccountPayableController@headofitemstypeStore')->name('headofitemstype-store');

        Route::get('/acc/payable/headofitemstype/edit', 'Accounts\FinanceManagement\AccountPayableController@headofitemstypeEdit')->name('headofitemstype-edit');
        Route::post('/acc/payable/headofitemstype/update', 'Accounts\FinanceManagement\AccountPayableController@headofitemstypeUpdate')->name('headofitemstype-update');

        Route::post('/acc/payable/headofitemstype/get-companytitlebyid', 'Accounts\FinanceManagement\AccountPayableController@getcompanytitlebyid_forheadofitemstype')->name('get-companytitlebyid_forheadofitemstype');
        Route::post('/acc/payable/headofitemstype/get-headofitemtitlebyid', 'Accounts\FinanceManagement\AccountPayableController@getheadofitemtitlebyid_forheadofitemstype')->name('get-headofitemtitlebyid_forheadofitemstype');
        Route::post('/acc/payable/headofitemstype/check-headofitemstypedata', 'Accounts\FinanceManagement\AccountPayableController@check_headofitemstypedata')->name('check-headofitemstypedata');


        // Create Group Of Items
        Route::get('/acc/payable/groupofitems/list', 'Accounts\FinanceManagement\AccountPayableController@groupofitemsList')->name('groupofitems-list');
        Route::get('/acc/payable/groupofitems/create', 'Accounts\FinanceManagement\AccountPayableController@groupofitemsCreate')->name('groupofitems-create');
        Route::post('/acc/payable/groupofitems/store', 'Accounts\FinanceManagement\AccountPayableController@groupofitemsStore')->name('groupofitems-store');
        Route::get('/acc/payable/groupofitems/edit', 'Accounts\FinanceManagement\AccountPayableController@groupofitemsEdit')->name('groupofitems-edit');
        Route::post('/acc/payable/groupofitems/update', 'Accounts\FinanceManagement\AccountPayableController@groupofitemsUpdate')->name('groupofitems-update');
        Route::post('/acc/payable/groupofitems/get-companytitlebyid', 'Accounts\FinanceManagement\AccountPayableController@getcompanytitlebyid_forgroupofitems')->name('get-companytitlebyid_forgroupofitems');
        Route::post('/acc/payable/groupofitems/get-headofitemtitlebyid', 'Accounts\FinanceManagement\AccountPayableController@getheadofitemtitlebyid_forgroupofitems')->name('get-headofitemtitlebyid_forgroupofitems');
        Route::post('/acc/payable/groupofitems/get-headofitemtypetitlebyid', 'Accounts\FinanceManagement\AccountPayableController@getheadofitemtypetitlebyid_forgroupofitems')->name('get-headofitemtypetitlebyid_forgroupofitems');
        Route::post('/acc/payable/groupofitems/check-groupofitemsdata', 'Accounts\FinanceManagement\AccountPayableController@check_groupofitemsdata')->name('check-groupofitemsdata');


        // Create Items
        Route::get('/acc/payable/items/list', 'Accounts\FinanceManagement\AccountPayableController@itemsList')->name('items-list');
        Route::get('/acc/payable/items/create', 'Accounts\FinanceManagement\AccountPayableController@itemsCreate')->name('items-create');
        Route::post('/acc/payable/items/store', 'Accounts\FinanceManagement\AccountPayableController@itemsStore')->name('items-store');
        Route::get('/acc/payable/items/edit', 'Accounts\FinanceManagement\AccountPayableController@itemEdit')->name('items-edit');
        Route::post('/acc/payable/items/update', 'Accounts\FinanceManagement\AccountPayableController@itemUpdate')->name('items-update');


        Route::post('/acc/payable/items/get-companytitlebyid', 'Accounts\FinanceManagement\AccountPayableController@getcompanytitlebyid_foritems')->name('get-companytitlebyid_foritems');
        Route::post('/acc/payable/items/get-subglacctitlebyid', 'Accounts\FinanceManagement\AccountPayableController@getsubglacctitlebyid_foritems')->name('get-subglacctitlebyid_foritems');
        Route::post('/acc/payable/items/get-headofitemtitlebyid', 'Accounts\FinanceManagement\AccountPayableController@getheadofitemtitlebyid_foritems')->name('get-headofitemtitlebyid_foritems');
        Route::post('/acc/payable/items/get-headofitemtypetitlebyid', 'Accounts\FinanceManagement\AccountPayableController@getheadofitemtypetitlebyid_foritems')->name('get-headofitemtypetitlebyid_foritems');
        Route::post('/acc/payable/items/check-itemsdata', 'Accounts\FinanceManagement\AccountPayableController@check_itemsdata')->name('check-itemsdata');


        //ITEM REQUISITION
        Route::get('/acc/payable/itemrequisition/create', 'Accounts\FinanceManagement\AccountPayableController@itemRequisition')->name('itemrequisition-create');
        Route::post('/acc/payable/itemrequisition/store', 'Accounts\FinanceManagement\AccountPayableController@submitItemRequisition')->name('itemrequisition-store');
        Route::get('/acc/payable/itemrequisition/listing', 'Accounts\FinanceManagement\AccountPayableController@itemRequisitionListing')->name('itemrequisition-listing');
        Route::post('/acc/payable/itemrequisition/reject', 'Accounts\FinanceManagement\AccountPayableController@rejectItem')->name('item-reject');
        Route::post('/acc/payable/itemrequisition/revert', 'Accounts\FinanceManagement\AccountPayableController@revertItem')->name('item-revert');
        Route::post('/check-itemrequisitiondata', 'Accounts\FinanceManagement\AccountPayableController@check_itemrequisitiondata')->name('check-itemrequisitiondata');
        Route::get('/acc/payable/itemrequisition/store/listing', 'Accounts\FinanceManagement\AccountPayableController@itemRequisitionStoreListing')->name('itemrequisition-store-listing');
        Route::post('/acc/payable/itemrequisition/store/submit', 'Accounts\FinanceManagement\AccountPayableController@submitStoreItemRequisition')->name('itemrequisition-storesubmit');
        Route::get('/check-new-entries', 'Accounts\FinanceManagement\AccountPayableController@checkNewEntries')->name('checkNewEntries');
        Route::get('/check-for-updates', 'Accounts\FinanceManagement\AccountPayableController@checkForUpdates')->name('check-for-updates');
        Route::post('/update/group/item', 'Accounts\FinanceManagement\AccountPayableController@UpdateGroupOfItem')->name('upd-group-item');


        //ITEMS MAPPING FOR FORMS
        Route::get('/acc/payable/itemsmappingforforms/list', 'Accounts\FinanceManagement\AccountPayableController@assignitemstoformsList')->name('items-mapping-form');
        Route::post('change/status', 'Accounts\FinanceManagement\AccountPayableController@changeFlag')->name('change-flag');


        // Route::get('/acc/payable/items/list', 'Accounts\FinanceManagement\AccountPayableController@itemsList')->name('items-list');
        // Route::get('/acc/payable/items/create', 'Accounts\FinanceManagement\AccountPayableController@itemsCreate')->name('items-create');
        // Route::post('/acc/payable/items/store', 'Accounts\FinanceManagement\AccountPayableController@itemsStore')->name('items-store');
        // Route::get('/acc/payable/items/edit/{id}', 'Accounts\FinanceManagement\AccountPayableController@itemsEdit')->name('items-edit');

        // Route::post('/acc/payable/items/get-companytitlebyid', 'Accounts\FinanceManagement\AccountPayableController@getcompanytitlebyid_foritems')->name('get-companytitlebyid_foritems');
        // Route::post('/acc/payable/items/get-subglacctitlebyid', 'Accounts\FinanceManagement\AccountPayableController@getsubglacctitlebyid_foritems')->name('get-subglacctitlebyid_foritems');
        // Route::post('/acc/payable/items/get-headofitemtitlebyid', 'Accounts\FinanceManagement\AccountPayableController@getheadofitemtitlebyid_foritems')->name('get-headofitemtitlebyid_foritems');
        // Route::post('/acc/payable/items/get-headofitemtypetitlebyid', 'Accounts\FinanceManagement\AccountPayableController@getheadofitemtypetitlebyid_foritems')->name('get-headofitemtypetitlebyid_foritems');
        // Route::post('/acc/payable/items/get-groupofitemtitlebyid', 'Accounts\FinanceManagement\AccountPayableController@getgroupofitemtitlebyid_foritems')->name('get-groupofitemtitlebyid_foritems');
        // Route::post('/acc/payable/items/get-uomtitlebyid', 'Accounts\FinanceManagement\AccountPayableController@getuomtitlebyid_foritems')->name('get-uomtitlebyid_foritems');
        // Route::post('/acc/payable/items/check-itemsdata', 'Accounts\FinanceManagement\AccountPayableController@check_itemsdata')->name('check-itemsdata');


        // ****VENDORS****

        // ASSIGN CODE RANGE TO VENDORS

        Route::get('/acc/vendor/assigncoderangetovendors/list', 'Accounts\FinanceManagement\AccountVendorController@assigncoderangetovendorsList')->name('assigncoderangetovendors-list');
        Route::get('/acc/vendor/assigncoderangetovendors/create', 'Accounts\FinanceManagement\AccountVendorController@assigncoderangetovendorsCreate')->name('assigncoderangetovendors-create');
        Route::post('/acc/vendor/assigncoderangetovendors/store', 'Accounts\FinanceManagement\AccountVendorController@assigncoderangetovendorsStore')->name('assigncoderangetovendors-store');


        //Ajax
        Route::post('/acc/assigncoderangetovendors/get-companytitlebyid', 'Accounts\FinanceManagement\AccountVendorController@getcompanytitlebyid_forassigncoderangetovendors')->name('get-companytitlebyid_forassigncoderangetovendors');
        Route::post('/acc/assigncoderangetovendors/check-duplicatedata', 'Accounts\FinanceManagement\AccountVendorController@checkduplicatedata_forassigncoderangetovendors')->name('check-duplicatedata_forassigncoderangetovendors');


        //CREATE HEAD OF VENDOR
        Route::get('/acc/payable/itemsmappingforforms/list', 'Accounts\FinanceManagement\AccountPayableController@assignitemstoformsList')->name('items-mapping-form');
        Route::post('change/pcv/status', 'Accounts\FinanceManagement\AccountPayableController@changePCVFlag')->name('change-pcv-flag');

        Route::get('/acc/vendor/createheadofvendor/list', 'Accounts\FinanceManagement\AccountVendorController@createheadofvendorList')->name('createheadofvendor-list');
        Route::get('/acc/vendor/createheadofvendor/create', 'Accounts\FinanceManagement\AccountVendorController@createheadofvendorCreate')->name('createheadofvendor-create');
        Route::post('/acc/vendor/createheadofvendor/store', 'Accounts\FinanceManagement\AccountVendorController@createheadofvendorStore')->name('createheadofvendor-store');


        //Ajax
        Route::post('/acc/createheadofvendor/get-companytitlebyid', 'Accounts\FinanceManagement\AccountVendorController@getcompanytitlebyid_forcreateheadofvendor')->name('get-companytitlebyid_forcreateheadofvendor');
        Route::post('/acc/createheadofvendor/check-duplicatedata', 'Accounts\FinanceManagement\AccountVendorController@checkduplicatedata_forcreateheadofvendor')->name('check-duplicatedata_forcreateheadofvendor');

        //CREATE GROUP OF VENDOR
        Route::get('/acc/vendor/creategroupofvendor/list', 'Accounts\FinanceManagement\AccountVendorController@creategroupofvendorList')->name('creategroupofvendor-list');
        Route::get('/acc/vendor/creategroupofvendor/create', 'Accounts\FinanceManagement\AccountVendorController@creategroupofvendorCreate')->name('creategroupofvendor-create');
        Route::post('/acc/vendor/creategroupofvendor/store', 'Accounts\FinanceManagement\AccountVendorController@creategroupofvendorStore')->name('creategroupofvendor-store');


        //Ajax
        Route::post('/acc/creategroupofvendor/get-companytitlebyid', 'Accounts\FinanceManagement\AccountVendorController@getcompanytitlebyid_forcreategroupofvendor')->name('get-companytitlebyid_forcreategroupofvendor');
        Route::post('/acc/creategroupofvendor/get-headofvendordata', 'Accounts\FinanceManagement\AccountVendorController@getheadofvendordata_forcreategroupofvendor')->name('get-headofvendordata_forcreategroupofvendor');
        Route::post('/acc/creategroupofvendor/check-duplicatedata', 'Accounts\FinanceManagement\AccountVendorController@checkduplicatedata_forcreategroupofvendor')->name('check-duplicatedata_forcreategroupofvendor');


        //CREATE VENDOR TYPE
        Route::get('/acc/vendor/createvendortype/list', 'Accounts\FinanceManagement\AccountVendorController@createvendortypeList')->name('createvendortype-list');
        Route::get('/acc/vendor/createvendortype/create', 'Accounts\FinanceManagement\AccountVendorController@createvendortypeCreate')->name('createvendortype-create');
        Route::post('/acc/vendor/createvendortype/store', 'Accounts\FinanceManagement\AccountVendorController@createvendortypeStore')->name('createvendortype-store');
        //Ajax
        Route::post('/acc/createvendortype/get-companytitlebyid', 'Accounts\FinanceManagement\AccountVendorController@getcompanytitlebyid_forcreatevendortype')->name('get-companytitlebyid_forcreatevendortype');
        Route::post('/acc/createvendortype/get-headofvendordata', 'Accounts\FinanceManagement\AccountVendorController@getheadofvendordata_forcreatevendortype')->name('get-headofvendordata_forcreatevendortype');
        Route::post('/acc/createvendortype/get-groupofvendordata', 'Accounts\FinanceManagement\AccountVendorController@getgroupofvendordata_forcreatevendortype')->name('get-groupofvendordata_forcreatevendortype');
        Route::post('/acc/createvendortype/check-duplicatedata', 'Accounts\FinanceManagement\AccountVendorController@checkduplicatedata_forcreatevendortype')->name('check-duplicatedata_forcreatevendortype');


        //CREATE BUSINESS CLASS OF VENDOR
        Route::get('/acc/vendor/createbusinessclassofvendor/list', 'Accounts\FinanceManagement\AccountVendorController@createbusinessclassofvendorList')->name('createbusinessclassofvendor-list');
        Route::get('/acc/vendor/createbusinessclassofvendor/create', 'Accounts\FinanceManagement\AccountVendorController@createbusinessclassofvendorCreate')->name('createbusinessclassofvendor-create');
        Route::post('/acc/vendor/createbusinessclassofvendor/store', 'Accounts\FinanceManagement\AccountVendorController@createbusinessclassofvendorStore')->name('createbusinessclassofvendor-store');


        //Ajax
        Route::post('/acc/createbusinessclassofvendor/get-companytitlebyid', 'Accounts\FinanceManagement\AccountVendorController@getcompanytitlebyid_forcreatebusinessclassofvendor')->name('get-companytitlebyid_forcreatebusinessclassofvendor');
        Route::post('/acc/createbusinessclassofvendor/get-headofvendordata', 'Accounts\FinanceManagement\AccountVendorController@getheadofvendordata_forcreatebusinessclassofvendor')->name('get-headofvendordata_forcreatebusinessclassofvendor');
        Route::post('/acc/createbusinessclassofvendor/get-groupofvendordata', 'Accounts\FinanceManagement\AccountVendorController@getgroupofvendordata_forcreatebusinessclassofvendor')->name('get-groupofvendordata_forcreatebusinessclassofvendor');
        Route::post('/acc/createbusinessclassofvendor/get-vendortypedata', 'Accounts\FinanceManagement\AccountVendorController@getvendortypedata_forcreatebusinessclassofvendor')->name('get-vendortypedata_forcreatebusinessclassofvendor');
        Route::post('/acc/createbusinessclassofvendor/check-duplicatedata', 'Accounts\FinanceManagement\AccountVendorController@checkduplicatedata_forcreatebusinessclassofvendor')->name('check-duplicatedata_forcreatebusinessclassofvendor');


        //REQUEST TO CREATE VENDORS
        Route::get('/acc/vendor/requesttocreatevendors/list', 'Accounts\FinanceManagement\AccountVendorController@requesttocreatevendorsList')->name('requesttocreatevendors-list');
        Route::get('/acc/vendor/requesttocreatevendors/create', 'Accounts\FinanceManagement\AccountVendorController@requesttocreatevendorsCreate')->name('requesttocreatevendors-create');
        Route::post('/acc/vendor/requesttocreatevendors/store', 'Accounts\FinanceManagement\AccountVendorController@requesttocreatevendorsStore')->name('requesttocreatevendors-store');


        //Ajax
        Route::post('/acc/requesttocreatevendors/get-companytitlebyid', 'Accounts\FinanceManagement\AccountVendorController@getcompanytitlebyid_forrequesttocreatevendors')->name('get-companytitlebyid_forrequesttocreatevendors');
        Route::post('/acc/requesttocreatevendors/get-headofvendordata', 'Accounts\FinanceManagement\AccountVendorController@getheadofvendordata_forrequesttocreatevendors')->name('get-headofvendordata_forrequesttocreatevendors');
        Route::post('/acc/requesttocreatevendors/get-groupofvendordata', 'Accounts\FinanceManagement\AccountVendorController@getgroupofvendordata_forrequesttocreatevendors')->name('get-groupofvendordata_forrequesttocreatevendors');
        Route::post('/acc/requesttocreatevendors/get-vendortypedata', 'Accounts\FinanceManagement\AccountVendorController@getvendortypedata_forrequesttocreatevendors')->name('get-vendortypedata_forrequesttocreatevendors');
        Route::post('/acc/requesttocreatevendors/get-vendorbusinessclassdata', 'Accounts\FinanceManagement\AccountVendorController@getvendorbusinessclassdata_forrequesttocreatevendors')->name('get-vendorbusinessclassdata_forrequesttocreatevendors');
        Route::post('/acc/requesttocreatevendors/get-bankdata', 'Accounts\FinanceManagement\AccountVendorController@getbankdata_forrequesttocreatevendors')->name('get-bankdata_forrequesttocreatevendors');
        Route::post('/acc/requesttocreatevendors/check-duplicatedata', 'Accounts\FinanceManagement\AccountVendorController@checkduplicatedata_forrequesttocreatevendors')->name('check-duplicatedata_forrequesttocreatevendors');


        //CREATE VENDORS & PROFILE
        Route::get('/acc/vendor/createvendorsandprofile/list', 'Accounts\FinanceManagement\AccountVendorController@createvendorsandprofileList')->name('createvendorsandprofile-list');
        Route::get('/acc/vendor/createvendorsandprofile/create', 'Accounts\FinanceManagement\AccountVendorController@createvendorsandprofileCreate')->name('createvendorsandprofile-create');
        Route::post('/acc/vendor/createvendorsandprofile/store', 'Accounts\FinanceManagement\AccountVendorController@createvendorsandprofileStore')->name('createvendorsandprofile-store');
        Route::get('/acc/vendor/createvendorsandprofile/edit', 'Accounts\FinanceManagement\AccountVendorController@createvendorsandprofileEdit')->name('createvendorsandprofile-edit');
        Route::post('/acc/vendor/createvendorsandprofile/update', 'Accounts\FinanceManagement\AccountVendorController@createvendorsandprofileUpdate')->name('createvendorsandprofile-update');


        //Ajax
        Route::post('/acc/createvendorsandprofile/get-companytitlebyid', 'Accounts\FinanceManagement\AccountVendorController@getcompanytitlebyid_forcreatevendorsandprofile')->name('get-companytitlebyid_forcreatevendorsandprofile');
        Route::post('/acc/createvendorsandprofile/get-bankheadofficetitlebyid', 'Accounts\FinanceManagement\AccountVendorController@getheadofbank')->name('get-headofbank');
        Route::post('/acc/createvendorsandprofile/get-headofvendordata', 'Accounts\FinanceManagement\AccountVendorController@getheadofvendordata_forcreatevendorsandprofile')->name('get-headofvendordata_forcreatevendorsandprofile');
        Route::post('/acc/createvendorsandprofile/get-groupofvendordata', 'Accounts\FinanceManagement\AccountVendorController@getgroupofvendordata_forcreatevendorsandprofile')->name('get-groupofvendordata_forcreatevendorsandprofile');
        Route::post('/acc/createvendorsandprofile/get-vendortypedata', 'Accounts\FinanceManagement\AccountVendorController@getvendortypedata_forcreatevendorsandprofile')->name('get-vendortypedata_forcreatevendorsandprofile');
        Route::post('/acc/createvendorsandprofile/get-vendorbusinessclassdata', 'Accounts\FinanceManagement\AccountVendorController@getvendorbusinessclassdata_forcreatevendorsandprofile')->name('get-vendorbusinessclassdata_forcreatevendorsandprofile');
        Route::post('/acc/createvendorsandprofile/get-bankdata', 'Accounts\FinanceManagement\AccountVendorController@getbankdata_forcreatevendorsandprofile')->name('get-bankdata_forcreatevendorsandprofile');
        Route::post('/acc/createvendorsandprofile/get-subglaccdata', 'Accounts\FinanceManagement\AccountVendorController@getsubglaccdata_forcreatevendorsandprofile')->name('get-subglaccdata_forcreatevendorsandprofile');
        Route::post('/acc/createvendorsandprofile/check-duplicatedata', 'Accounts\FinanceManagement\AccountVendorController@checkduplicatedata_forcreatevendorsandprofile')->name('check-duplicatedata_forcreatevendorsandprofile');


        // Active Tax Payer List FBR Income Tax
        Route::get('/acc/vendor/activetaxpayerfbrincometax/create', 'Accounts\FinanceManagement\AccountVendorController@activetaxpayerFBRincometaxCreate')->name('activetaxpayerFBRincometax-create');
        Route::post('/acc/vendor/activetaxpayerfbrincometax/store', 'Accounts\FinanceManagement\AccountVendorController@activetaxpayerFBRincometaxStore')->name('activetaxpayerFBRincometax-store');


        // **VENDOR REPORTS**vendor_account_statement_report_ajax
        Route::get('/acc/vendor/vendor-account-statement/report', 'Accounts\FinanceManagement\AccountVendorController@vendor_account_statement_report')->name('vendor-account-statement-report');
        Route::post('/acc/vendor/vendor-account-statement/report/ajax', 'Accounts\FinanceManagement\AccountVendorController@vendor_account_statement_report_ajax')->name('vendor_account_statement_report_ajax');
        Route::get('/acc/vendor/vendor-balance/report', 'Accounts\FinanceManagement\AccountVendorController@vendor_balance_report')->name('vendor-balance-report');


        // PDF
        Route::get('/acc/vendor/vendor-account-statement/report/pdf', 'Accounts\FinanceManagement\AccountVendorController@vendor_account_statement_report_pdf')->name('vendor-account-statement-report-pdf');
        Route::get('/acc/vendor/vendor-balance/report/pdf', 'Accounts\FinanceManagement\AccountVendorController@vendor_balance_report_pdf')->name('vendor-account-balance-report-pdf');


        // Income Statement
        Route::get('/acc/financial-reporting/income-statement/report', 'Accounts\FinanceManagement\FinancialReportingController@income_statement_report')->name('financial-reporting-income-statement-report');


        // Income Statement Annexures / Notes
        Route::get('/acc/financial-reporting/income-statement/annexures-notes/report', 'Accounts\FinanceManagement\FinancialReportingController@income_statement_annexures_notes_report')->name('financial-reporting-income-statement-annexures-notes-report');


        //Purchase Management System

        //LETTER_OF_INDENT
        Route::get('/letter/indent', 'WebWarehouseAddProductStockController@index')->name('pur-letter-ofIndent');
        Route::get('/letter/indent/append-row', 'WebWarehouseAddProductStockController@append_row_letter_ofIndent')->name('append-row-letter-ofIndent');
        Route::post('/letter/indent/getinstitutebyproject', 'WebWarehouseAddProductStockController@get_institutebyproject_dropdown')->name('letter-ofIndent-getinstitutebyproject-dropdown');
        Route::post('/letter/indent/getdeptbyfaculty', 'WebWarehouseAddProductStockController@get_deptbyfaculty_dropdown')->name('letter-ofIndent-getdeptbyfaculty-dropdown');
        Route::post('/letter/indent/getfacultybyinstitute', 'WebWarehouseAddProductStockController@get_facultybyinstitute_dropdown')->name('letter-ofIndent-getfacultybyinstitute-dropdown');
        Route::post('/letter/indent/group-acc/by-company', 'WebWarehouseAddProductStockController@getGroupAccountsByCompany')->name('letter-ofIndent-getGroupAccountsByCompany');
        Route::post('/letter/indent/detail-expense-acc/by-group-acc', 'WebWarehouseAddProductStockController@getDetailExpenseAccounts')->name('letter-ofIndent-getDetailExpenseAccounts');
        Route::post('/letter/indent/items/by-group-acc', 'WebWarehouseAddProductStockController@getItemsByGroupAccCode')->name('letter-ofIndent-getItemsByGroupAccCode');
        Route::post('/letter/indent/getUnitCode/by-item', 'WebWarehouseAddProductStockController@getMeasurementUnitCode')->name('letter-ofIndent-getMeasurementUnitCode');
        Route::get('/letter/indent/get-approval-status', 'WebWarehouseAddProductStockController@getApprovalStatus')->name('letter-ofIndent-get-approval-status');
        Route::post('/letter/indent/submit-indent', 'WebWarehouseAddProductStockController@submitIndent')->name('submit-loi');
        Route::post('/letter/indent/admin/revertloi', 'WebWarehouseAddProductStockController@revertAdminLoi')->name('revert-admin-loi');

        //Edit Loi
        Route::get('/letter/indent/edit', 'WebWarehouseAddProductStockController@letterOfIndentEdit')->name('loi-edit');
        Route::get('/letter/indent/store/list', 'WebWarehouseAddProductStockController@letterOfIndentStoreList')->name('loi-store-list');

        Route::get('/letter/indent/list', 'WebWarehouseAddProductStockController@letterOfIndentList')->name('loi-list');
        Route::get('/letter/indent/listing', 'WebWarehouseAddProductStockController@letterOfIndentListing')->name('loi-listing');
        Route::get('/letter/indent/pdf/{id}', 'WebWarehouseAddProductStockController@letterOfIndentPdf')->name('pdf-loi');
        Route::get('/letter/indent/approval', 'WebWarehouseAddProductStockController@approvalLoi')->name('approval-loi');
        Route::post('/letter/indent/approval/update', 'WebWarehouseAddProductStockController@loiApprovalUpdate')->name('loi-approval-update');
        Route::get('/letter/indent/approval/hod', 'PurchaseQuoteController@loiApprovalHod')->name('loiApprovalHod');
        Route::post('/letter/indent/hierarchy/approval', 'PurchaseQuoteController@loiHierarchyApproval')->name('loiHierarchyApproval');
        Route::get('/letter/indent/listing/remarks', 'WebWarehouseAddProductStockController@letterOfIndentListing_remarks')->name('loi-listing-remarks');
        Route::get('/letter/indent/remarks', 'WebWarehouseAddProductStockController@approvalLoi')->name('remarks-loi');
        Route::post('/tracking/live', 'WebWarehouseAddProductStockController@tracking')->name('tracking-live');
        Route::get('/indent/close', 'WebWarehouseAddProductStockController@close_indent')->name('indent-close');
        Route::post('/indent/close/submit', 'WebWarehouseAddProductStockController@close_indent_submit')->name('close-indent-submit');
        Route::get('/purchase_dashboard', 'PurchaseQuoteController@purchase_dashboard')->name('purchase_dashboard');

        Route::get('/letter/indent/itemandgllist', 'WebWarehouseAddProductStockController@itemAndGlList')->name('itemandgl-list');
        Route::get('trackingofloi', 'WebWarehouseAddProductStockController@trackingofloi')->name('trackingofloi');
        Route::post('trackLoi', 'WebWarehouseAddProductStockController@trackLoi')->name('tracking-live');



        //REQUEST FOR PURCHASE
        Route::get('/requestforpurchase', 'WebWarehouseAddProductStockController@rfp')->name('rfp');
        Route::post('/fetch-data-by-loi-no', 'WebWarehouseAddProductStockController@fetchDataByLoiNo')->name('fetchDataByLoiNo');
        Route::post('/request/for/purchase/submit', 'WebWarehouseAddProductStockController@submitRequestPurchase')->name('request-purchase');
        Route::get('/get-request-for-purchase-data', 'WebWarehouseAddProductStockController@getRequestForPurchaseData')->name('get-request-for-purchase-data');
        Route::post('/get-details-for-loi-no', 'WebWarehouseAddProductStockController@getDetailsForLOINo')->name('get-details-for-loi-no');

        Route::get('/requestforpurchase/list', 'WebWarehouseAddProductStockController@requestForPurchaseList')->name('rfp-list');
        Route::get('/requestforpurchase/pdf/{id}', 'WebWarehouseAddProductStockController@requestForPurchasePdf')->name('pdf-rfp');


        //REQUEST FOR QUOTATION

        // Route::get('/requestforquotation', 'WebWarehouseAddProductStockController@rfq')->name('rfp');
        Route::get('/requestforquotation', [PurchaseRequestController::class, 'rfq'])->name('rfquo');
        Route::get('/requestforquotation/list', [PurchaseRequestController::class, 'rfqList'])->name('rfp.list');
        Route::post('/fetch-data-by-rfp-no', [PurchaseRequestController::class, 'fetchDataByRFPNo'])->name('fetchDataByRFPNo');
        Route::post('/request/quotation/submit', [PurchaseRequestController::class, 'submitRequestQuotation'])->name('rfq.submit');
        Route::post('/fetch-data-by-quotation', [PurchaseRequestController::class, 'fetchDataByRFQ'])->name('fetchDataByPurchase');
        Route::get('/request/for/quotation/pdf/{id}', [PurchaseRequestController::class, 'RequestQuotationpdf'])->name('pdf-rfq');
        Route::get('/request/for/quotation/vendor/pdf/{id}', [PurchaseRequestController::class, 'RequestQuotationVendorpdf'])->name('pdf-rfq-vendor');
        Route::post('/quotation/detail-expense-acc/by-group-acc', [PurchaseRequestController::class, 'getDetailExpenseAccounts'])->name('purchase-getDetailExpenseAccounts');
        Route::post('/purchase/group-acc/by-company/', [PurchaseRequestController::class, 'get_gl_acc'])->name('letter-ofIndent-getGroupAccountsByCompany');

        Route::post('/get-request-for-quotation-data', [PurchaseRequestController::class, 'getRequestForQuotationData'])->name('get-request-for-quotation-data');
        Route::post('/get-details-for-rfq', [PurchaseRequestController::class, 'getDetailsForRFQ'])->name('get-details-for-rfq');


        //REQUEST FOR QUOTATION VENDOR
        Route::get('vendor/quotation', [PurchaseQuoteController::class, 'rfqVendor'])->name('rfq.vendor');
        Route::get('vendor/quotation/delete/{id}/{rfq}', [PurchaseQuoteController::class, 'rfqVendorDelete'])->name('rfqVendorDelete');
        Route::post('/request/quotation/detail', [PurchaseQuoteController::class, 'RequestQuotationDetail'])->name('RequestQuotationDetail');
        Route::post('/request/for/quotation/submit', [PurchaseQuoteController::class, 'submitVendorQuotation'])->name('rfqv.submit');
        Route::get('/vendor/quotation/print/{id}', [PurchaseQuoteController::class, 'VendorQuotationPrint'])->name('VendorQuotationPrint');


        //Comparative Statement
        Route::get('/accounts/reports', [PurchaseQuoteController::class, 'ReportsAccounts'])->name('ReportsAccounts');
        Route::get('/purchase/reports', [PurchaseQuoteController::class, 'ReportsPurchase'])->name('ReportsPurchase');
        Route::post('/purchase/reports/generate', [PurchaseQuoteController::class, 'ReportsPurchaseGenerate'])->name('ReportsPurchaseGenerate');
        Route::post('/item/ledger', [PurchaseQuoteController::class, 'ItemLedger'])->name('ItemLedger');
        Route::post('/report/vendor/statement', [PurchaseQuoteController::class, 'vendor_statement'])->name('vendor_statement');

        //Income Schedule
        Route::get('acc/revenue/reports', 'Accounts\FinanceManagement\financeReportsController@ReportsRevenue')->name('ReportsRevenue');





        Route::get('purchase/comparative/statement', [PurchaseQuoteController::class, 'ComparativeStatement'])->name('ComparativeStatement');
        Route::post('/comparative/statement/detail', [PurchaseQuoteController::class, 'ComparativeStatementDetail'])->name('ComparativeStatementDetail');
        Route::post('/comparative/statement/store', [PurchaseQuoteController::class, 'ComparativeStatementStore'])->name('ComparativeStatementStore');
        Route::get('/comparative/statement/print/{id}', [PurchaseQuoteController::class, 'ComparativeStatementPrint'])->name('ComparativeStatementPrint');
        Route::get('comparative/statement/approval', [PurchaseQuoteController::class, 'ComparativeStatementApproval'])->name('ComparativeStatementApproval');
        Route::get('comparative/statement/approve/{id}/{step}', [PurchaseQuoteController::class, 'ComparativeStatementStepApprove'])->name('ComparativeStatementStepApprove');
        Route::get('comparative/statement/action/{id}/{step}/{action}/{remark}', [PurchaseQuoteController::class, 'CSStepApproveAction'])->name('CSStepApproveAction');


        //STUDENT REFUND
        Route::get('refund_types', [StudentRefundController::class, 'index'])->name('refund_types.index');
        Route::get('refund_types/form/{id?}', [StudentRefundController::class, 'form'])->name('refund_types.form');
        Route::post('refund_types/save/{id?}', [StudentRefundController::class, 'save'])->name('refund_types.save');
        Route::delete('refund_types/{id}', [StudentRefundController::class, 'destroy'])->name('refund_types.destroy');
        Route::get('refund_types_assign_subgl', [StudentRefundController::class, 'assign_subgl_index'])->name('refund_types_assign_subgl.index');
        Route::get('refund_types_assign_subgl/form/{id?}/{r_id?}', [StudentRefundController::class, 'assign_subgl_form'])->name('refund_types_assign_subgl.form');
        Route::post('refund_types_assign_subgl/save/{id?}/{r_id?}', [StudentRefundController::class, 'assign_subgl_save'])->name('refund_types_assign_subgl.save');
        // Route::delete('refund_types/{id}', [StudentRefundController::class, 'destroy'])->name('refund_types.destroy');

        Route::get('student_refund_voucher', [StudentRefundController::class, 'student_refund_voucher_index'])->name('student_refund_voucher.index');
        Route::post('student_refund_voucher_get', [StudentRefundController::class, 'student_refund_voucher_get'])->name('student_refund_voucher.get');
        Route::post('student_refund_voucher_store', [StudentRefundController::class, 'student_refund_voucher_store'])->name('student_refund_voucher.store');

        Route::get('student_bank_voucher', [StudentRefundController::class, 'student_bank_voucher_index'])->name('student_bank_voucher.index');
        Route::post('student_bank_voucher_get', [StudentRefundController::class, 'student_bank_voucher_get'])->name('student_bank_voucher.get');
        Route::post('student_bank_voucher_store', [StudentRefundController::class, 'student_bank_voucher_store'])->name('student_bank_voucher.store');


        //REQUEST FOR PURCHASE ORDER
        Route::get('/purchase_order', [PurchaseRequestController::class, 'rpo'])->name('rpo');
        Route::get('/run', [PurchaseRequestController::class, 'run'])->name('run');

        Route::post('/purchase_order/submit', [PurchaseRequestController::class, 'submitRequestPurchaseOrder'])->name('rpo.submit');
        Route::post('/request/cs/detail', [PurchaseRequestController::class, 'RequestCSDetail'])->name('RequestCSDetail');
        Route::get('/purchase_order/print/{id}/{type}', [PurchaseRequestController::class, 'PurchaseOrderPrint'])->name('PurchaseOrderPrint');
        Route::get('/purchase_order/view/{id}', [PurchaseRequestController::class, 'PurchaseOrderView'])->name('PurchaseOrderView');

        Route::post('/import', [PurchaseQuoteController::class, 'import'])->name('import');
        Route::get('/excelimport', [PurchaseQuoteController::class, 'excelimport'])->name('excelimport');
        Route::get('/print-card/{id}', [PurchaseQuoteController::class, 'printCard'])->name('print.card');

        //GOODS RECEIVED NOTE //STORE
        Route::get('/goodsreceivednote', 'WebWarehouseAddProductStockController@grn')->name('goodsreceivednote');
        Route::post('/get-vendorcompany-dropdown', 'WebWarehouseAddProductStockController@get_vendorcompany_dropdown')->name('get_vendorcompany_dropdown');
        Route::post('/goods/received/notes/fetch-po', 'WebWarehouseAddProductStockController@fetchPoforGrn')->name('fetch-po-for-grn');
        Route::post('/goods/received/notes/submit', 'WebWarehouseAddProductStockController@submitGoodsReceivedNote')->name('submit-grn');
        Route::get('/goods/received/notes/pdf/{id}', 'WebWarehouseAddProductStockController@GoodsReceivedNotePdf')->name('pdf-grn');
        // Route::get('/acc/pettycash/voucher/print/{id}', [PettyCashController::class, 'pettyCashVoucherPrint'])->name('pettyCashVoucher-print');

        //REQUEST FOR ADVANCE PAYMENT TO VENDOR //BANK
        Route::get('/advance/apporval', 'BPVController@ApprovalofRAPV')->name('advance-approval');
        Route::post('/advance/change/multiple/status', [BPVController::class, 'changeMultipleStatusRapv'])->name('changeMultipleStatusRapv');
        Route::get('/addcheques/{id}', [BPVController::class, 'addchequeNo'])->name('addchequeNo');
        Route::post('/storecheque', [BPVController::class, 'storecheque'])->name('storecheque');
        Route::get('/paymentreport', [BPVController::class, 'paymentreport'])->name('paymentreport');
        Route::get('/payment_report_pdf', [BPVController::class, 'payment_report_pdf'])->name('payment_report_pdf');

        Route::get('/requestforadvancepaymenttovendor', 'WebWarehouseAddProductStockController@request_for_advance_payment_to_vendor')->name('request-for-advance-payment-to-vendor');
        Route::post('/requestforadvancepaymenttovendor/fetch-po', 'WebWarehouseAddProductStockController@fetchPoforRapv')->name('fetch-po-for-rapv');
        Route::get('/get-vendor-info', 'WebWarehouseAddProductStockController@getVendorInfo')->name('get_vendor_info');
        Route::post('/requestfor/advance/paymenttovendor/submit', 'WebWarehouseAddProductStockController@submitRequestforAdvancePaymentoVendor')->name('submit-rapv');
        Route::get('/requestfor/advance/paymenttovendor/pdf/{id}', 'WebWarehouseAddProductStockController@RequestforAdvancePaymentoVendorPdf')->name('pdf-rapv');


        //FINANCIAL ADVICE
        Route::get('/createfinancialadvice', 'WebWarehouseAddProductStockController@fa')->name('createfinancialadvice');
        Route::get('/pdf/financialadvice/{id}', 'WebWarehouseAddProductStockController@financialadvicepdf')->name('financialadvice.pdf');
        Route::post('/fetch-data-by-grn-no', 'WebWarehouseAddProductStockController@fetchDatabyGRN')->name('fetchDataByGrnNo');
        Route::post('/fa/pdf-merger', 'WebWarehouseAddProductStockController@MergePDF_FA')->name('fa-pdf_merger');
        Route::post('/createfinancialadvice/submit', 'WebWarehouseAddProductStockController@submitFinancialAdvice')->name('submit-fa');
        Route::post('/financial/getdocs', 'WebWarehouseAddProductStockController@getDocs')->name('getDocs');
        Route::post('/vendorinvoice/getdocs', 'WebWarehouseAddProductStockController@getDocsvi')->name('getDocsvi');

        //Manual
        Route::get('/createmanualfinancialadvice', 'ManualTransactionController@manualFinancialAdvice')->name('manual-fa');
        Route::post('/createmanualfinancialadvice/submit', 'ManualTransactionController@manualFinancialAdviceStore')->name('manual-fa-store');
        Route::get('/editmanualfinancialadvice/{id}', 'ManualTransactionController@editManualFinancialAdvice')->name('edit-manual-fa');
        Route::get('/manualfaapproval', 'ManualTransactionController@ManualFAApproval')->name('ManualFAApproval');
        Route::post('/acc/fa/change/multiple/status', 'ManualTransactionController@changeMultipleStatus')->name('changeMultipleStatusfa');

        Route::get('/get-info', 'PurchaseQuoteController@querybulider')->name('query-builder');
        Route::post('/get-info/execute', 'PurchaseQuoteController@execute')->name('query-builder-execute');
        Route::get('/get-info/tables', 'PurchaseQuoteController@getAllTables')->name('query-builder-tables');

        //VENDOR INVOICE
        Route::get('/createvendorinvoice', 'WebWarehouseAddProductStockController@vi')->name('createvendorinvoice');
        Route::get('/vendorinvocie/listing', 'WebWarehouseAddProductStockController@vi_listing')->name('lisitngvendorinvoice');
        Route::get('/vendorinvocie/approval', 'WebWarehouseAddProductStockController@approvalofVI')->name('approvalofVI');
        Route::post('/vendorinvocie/change/multiple/status', 'WebWarehouseAddProductStockController@changeMultipleStatus')->name('changeMultipleStatusVI');
        Route::get('/upload/fbr/status', 'Vendor\VendorController@upload_fbr_status')->name('upload_fbr_status');
        Route::post('/upload/fbr/status/excel', 'Vendor\VendorController@upload_fbr_status_excel')->name('uploadfbractive');
        Route::post('/add/fbr/status', 'Vendor\VendorController@add_fbr_status')->name('addfbractive');
        Route::get('/fbr/srb/activetaxpayerlist', 'Vendor\VendorController@fbr_srb_activepayerlist')->name('srb-fbr-activetaxpayer-list');


        //Manual JV-BPV
        Route::get('/acc/manual/jv-bpv/create', 'ManualTransactionController@Manual_jv_create')->name('manual-jv-bpv-create');
        Route::get('/get-students', 'ManualTransactionController@getStudents')->name('get-student-for-manualjv');
        Route::get('/acc/bankreceipt/pdf/{id}', 'ManualTransactionController@BankReceiptVoucherPdf')->name('BankReceiptVoucher-pdf');

        Route::post('/acc/manual/jv-bpv/store', 'ManualTransactionController@store_manual')->name('manual-jv-bpv-post');
        Route::get('/acc/manual/jv-bpv/append/row', 'ManualTransactionController@AppendRow')->name('manual-jv-bpv-appendrow');

        Route::get('/acc/manual/jv-bpv/append/row', 'ManualTransactionController@AppendRow')->name('manual-jv-bpv-appendrow');
        Route::get('/transaction', 'ManualTransactionController@all_trans')->name('transaction');
        Route::get('/get-transactions', 'ManualTransactionController@getTransactions1')->name('get.transactions');
        Route::get('/transaction/delete/{id}', 'ManualTransactionController@transaction_delete')->name('transaction-delete');
        Route::get('/transaction/cms', 'ManualTransactionController@all_trans_cms')->name('transaction-cms');
        Route::get('/transaction/{id}', 'ManualTransactionController@show')->name('transaction-show');
        Route::get('/transactions/report', 'ManualTransactionController@index')->name('transactions.index');
        Route::get('/transactions/data', 'ManualTransactionController@getTransactions')->name('transactions.data');
        Route::get('/document/recieved', 'ManualTransactionController@documentRecieved')->name('documentRecieved');
        Route::post('/upload_additional_docs', 'ManualTransactionController@upload_additional_docs')->name('upload_additional_docs');
        Route::post('/remove_additional_docs', 'ManualTransactionController@remove_additional_docs')->name('remove_additional_docs');
        Route::get('/fetch-detail-accounts', 'ManualTransactionController@fetchAccounts')->name('fetch.accounts');

        Route::get('/attendance-report', 'QbankMbbsAttendance@index')->name('attendance-report');
        Route::post('/attendance-export', 'QbankMbbsAttendance@export')->name('attendance.export');

        Route::get('/medalaward/form/{id}', 'MedalAwardController@index')->name('MedalAward.index');
        Route::get('/medalaward/list', 'MedalAwardController@list')->name('MedalAward.list');

        Route::post('/submit-achievement', 'MedalAwardController@submitAchievement')->name('submit.achievement');

        // Route::get('/get-comapanycode', 'WebWarehouseAddProductStockController@CompanyCodes')->name('fetchCompanyCodes');
        Route::post('/fetch-data-by-fa-no', 'WebWarehouseAddProductStockController@fetchDatabyFA')->name('fetchDataByFaNo');
        Route::post('/reject-fa', 'WebWarehouseAddProductStockController@RejectFA')->name('reject-fa');
        Route::get('/delete-fa/{id}', 'WebWarehouseAddProductStockController@DeleteFA')->name('delete.fa');


        Route::post('/vi/pdf-merger', 'WebWarehouseAddProductStockController@MergePDF_VI')->name('vi-pdf_merger');
        Route::post('/createvendorinvoice/submit', 'WebWarehouseAddProductStockController@InsertVendorInvoice1')->name('submit-vi');
        Route::get('/pdf/vendorinvoice/{id}', 'WebWarehouseAddProductStockController@vendorInvociePrint')->name('vendorInvociePrint');


        //ALL MAIN DASHBOARD HERE
        Route::get('/main/dashboard', [\App\Http\Controllers\MainDashboard\main_dashboardController::class, 'mainDashboard'])->name('main-dashboard');
        Route::get('/sub/dashboard', [\App\Http\Controllers\MainDashboard\main_dashboardController::class, 'mainDashboard'])->name('sub-dashboard');

        Route::get('/acc/financial-reporting/income-statement/annexures-notes/report', 'Accounts\FinanceManagement\FinancialReportingController@income_statement_annexures_notes_report')->name('financial-reporting-income-statement-annexures-notes-report');
        // Pdf
        Route::get('/acc/financial-reporting/income-statement/annexures-notes/report/gl/pdf', 'Accounts\FinanceManagement\FinancialReportingController@income_statement_annexures_notes_report_gl_pdf')->name('financial-reporting-income-statement-annexures-notes-report-gl-pdf');
        Route::get('/acc/financial-reporting/income-statement/annexures-notes/report/sub/gl/pdf', 'Accounts\FinanceManagement\FinancialReportingController@income_statement_annexures_notes_report_sub_gl_pdf')->name('financial-reporting-income-statement-annexures-notes-report-sub-gl-pdf');


        /*
        |--------------------------------------------------------------------------
        |                          VISITING FACULTY
        |--------------------------------------------------------------------------
        */
        //ticket generation
        Route::get('ticket/chat/{ticket_no}', 'TicketController@getchat')->name('getchat');


        //VISITING TEACHER TYPE
        Route::get('/acc/visitingteachertype/create', 'VisitingFacultyAccountsController@visitingteachertypeCreate')->name('visiting-teacher-type-create');
        Route::post('/acc/visitingteachertype/store', 'VisitingFacultyAccountsController@visitingteachertypeStore')->name('visiting-teacher-type-store');
        Route::get('/acc/visitingteachertype/list', 'VisitingFacultyAccountsController@visitingteachertypeList')->name('visiting-teacher-type-list');
        Route::get('/acc/visitingteachertype/edit', 'VisitingFacultyAccountsController@visitingteachertypeEdit')->name('visiting-teacher-type-edit');
        Route::post('/acc/visitingteachertype/update', 'VisitingFacultyAccountsController@visitingteachertypeUpdate')->name('visiting-teacher-type-update');
        Route::post('/acc/visitingteachertype/get-companytitlebyid', 'VisitingFacultyAccountsController@getcompanytitlebyid_forvisitingteachertype')->name('get-companytitlebyid_forvisitingteachertype');
        Route::post('/acc/visitingteachertype/check-duplicatedata', 'VisitingFacultyAccountsController@checkduplicatedata_forvisitingteachertype')->name('check-duplicatedata_forvisitingteachertype');

        //ASSIGN SUB GL TO VISITING TEACHER TYPE
        Route::get('/acc/assignsubgltovisitingteachertype/create', 'VisitingFacultyAccountsController@assignsubgltovisitingteachertypeCreate')->name('assign-sub-gl-to-visiting-teacher-type-create');
        Route::post('/acc/assignsubgltovisitingteachertype/store', 'VisitingFacultyAccountsController@assignsubgltovisitingteachertypeStore')->name('assign-sub-gl-to-visiting-teacher-type-store');
        Route::get('/acc/assignsubgltovisitingteachertype/list', 'VisitingFacultyAccountsController@assignsubgltovisitingteachertypeList')->name('assign-sub-gl-to-visiting-teacher-type-list');
        Route::get('/acc/assignsubgltovisitingteachertype/edit', 'VisitingFacultyAccountsController@assignsubgltovisitingteachertypeEdit')->name('assign-sub-gl-to-visiting-teacher-type-edit');
        Route::post('/acc/assignsubgltovisitingteachertype/update', 'VisitingFacultyAccountsController@assignsubgltovisitingteachertypeUpdate')->name('assign-sub-gl-to-visiting-teacher-type-update');
        Route::post('/acc/assignsubgltovisitingteachertype/get-companytitlebyid', 'VisitingFacultyAccountsController@getcompanytitlebyid_forassignsubgltovisitingteachertype')->name('get-companytitlebyid_forassignsubgltovisitingteachertype');
        Route::post('/acc/assignsubgltovisitingteachertype/check-duplicatedata', 'VisitingFacultyAccountsController@checkduplicatedata_forassignsubgltovisitingteachertype')->name('check-duplicatedata_forassignsubgltovisitingteachertype');


        //VISITING CONVEYANCE ALLOWANCE
        Route::get('/visitingconveyanceallowance/create', 'VisitingFacultyAccountsController@visitingconveyanceallowanceCreate')->name('visiting-conveyance-allowance-create');
        Route::post('/visitingconveyanceallowance/store', 'VisitingFacultyAccountsController@visitingconveyanceallowanceStore')->name('visiting-conveyance-allowance-store');

        //Ajax
        Route::post('/vfca/status/update', 'VisitingFacultyAccountsController@updateVfcaStatus')->name('vfca-status-update');

        //VISITING AND PERMANENT FACULTY INDUCTION
        Route::get('/visiting/permanent/faculty/induction', 'VisitingFacultyAccountsController@vpfi')->name('visiting-permanent-faculty-induction');

        //REQUEST FOR VISITING & PERMANENT FACULTY PAYMENT
        Route::get('/request_for_visiting_and_permanent_faculty_payment', 'VisitingFacultyAccountsController@rfvfp')->name('request-for-visiting-and-permanent-faculty-payment');
        Route::get('/std/att/absent/present/for/rfvfp/{offer_no}', 'VisitingFacultyAccountsController@stdAttAbsentPresentForRfvfp')->name('std-att-absent-present-for-rfvfp');
        Route::get('/print/non/obe/sheet/for/rfvfp/{offer_no}/{course_id}/{offer_type}', 'VisitingFacultyAccountsController@printNonObeSheetForRfvfp')->name('print-non-obe-sheet-for-rfvfp');
        Route::post('/fetch-data-by-rfvfp-no', 'VisitingFacultyAccountsController@fetchRecordsForRFVFP')->name('fetchDataForRFVFP');


        //Advacne Payment For Procurement

        Route::prefix('acc')->middleware('auth')->group(function () {
            // Display form and listing
            Route::get('advance-payment-for-procurement/create', [AdvancePayment::class, 'create'])->name('advance_payment.create');
            Route::get('/advance-payment-for-procurement/apporval', [AdvancePayment::class, 'approval'])->name('advance_payment.approval');
            // Store data
            Route::post('advance-payment-for-procurement/store', [AdvancePayment::class, 'store'])->name('advance_payment.store');
            // Update data
            Route::post('advance-payment-for-procurement/{id}', [AdvancePayment::class, 'update'])->name('advance_payment.update');
            // Fetch single data for editing
            Route::get('advance-payment-for-procurement/{id}/edit', [AdvancePayment::class, 'edit'])->name('advance_payment.edit');
            // Fetch listin
            Route::get('advance-payment-for-procurement/listing', [AdvancePayment::class, 'listing'])->name('advance_payment.list');
            Route::get('advance-payment-for-procurement/print/{id}', [AdvancePayment::class, 'print'])->name('advance_payment.print');
            Route::post('/advance-payment-for-procurement/change/multiple/status', [AdvancePayment::class, 'changeMultipleStatus'])->name('advance_payment.changeMultipleStatus');
            Route::get('advance-adjustment/create', [AdvancePayment::class, 'Adjustmentcreate'])->name('advance_adjustment.create');
            Route::get('/advance-payment/rfap-select', [AdvancePayment::class, 'getRfapList'])->name('advance_payment.rfap_select');
            Route::get('/advance-payment/get-by-rfap', [AdvancePayment::class, 'getByRfap'])->name('advance_payment.get_by_rfap');
            Route::post('advance-payment/store', [AdvancePayment::class, 'Adjustmentstore'])->name('advance_adjustment.store');

            //ADVANCE REIMBURSEMENT
            Route::get('advancereimbursement', 'AdvancePayment@advanceReimbursement')->name('advance-reimbursement');
            Route::post('advancereimbursement/store', 'AdvancePayment@advanceReimbursementStore')->name('advance-reimbursement-store');
            Route::get('advancereimbursement/approval', 'AdvancePayment@advanceReimbursementApproval')->name('advance-reimbursement-approval');
            Route::post('advancereimbursement/approval/status', 'AdvancePayment@advanceReimbursementStatusUpdate')->name('update-advance-reimbursement-approval-status');

            Route::post('get/emp/info/foradvancereimbursement', 'AdvancePayment@getEmpInfoForadvancereimbursement')->name('get-emp-info-foradvancereimbursement');
        });

        Route::get('/advancereimbursement/pdf/{id}', 'AdvancePayment@advanceReimbursementPdf')->name('pdf-rfr');

        // Income Statement Summarized / Notes
        Route::get('/acc/financial-reporting/income-statement/summarized-notes/report', 'Accounts\FinanceManagement\FinancialReportingController@income_statement_summarized_notes_report')->name('financial-reporting-income-statement-summarized-notes-report');


        // Pdf
        Route::get('/acc/financial-reporting/income-statement/summarized-notes/report/pdf', 'Accounts\FinanceManagement\FinancialReportingController@income_statement_summarized_notes_report_pdf')->name('financial-reporting-income-statement-summarized-notes-report-pdf');


        // Budget Income Statement
        Route::get('/acc/financial-reporting/budget/income-statement/summarized-notes/report', 'Accounts\FinanceManagement\FinancialReportingController@budget_income_statement_summarized_notes_report')->name('financial-reporting-budget-income-statement-summarized-notes-report');


        // Pdf
        Route::get('/acc/financial-reporting/budget/income-statement/summarized-notes/report/pdf', 'Accounts\FinanceManagement\FinancialReportingController@budget_income_statement_summarized_notes_report_pdf')->name('financial-reporting-budget-income-statement-summarized-notes-report-pdf');


        // Balance Sheet Annexures / Notes
        Route::get('/acc/financial-reporting/balance-sheet/annexures-notes/report', 'Accounts\FinanceManagement\FinancialReportingController@balance_sheet_annexures_notes_report')->name('financial-reporting-balance-sheet-annexures-notes-report');
        Route::get('/acc/financial-reporting/balance-sheet/annexures-notes/report/pdf', 'Accounts\FinanceManagement\FinancialReportingController@balance_sheet_annexures_notes_report_pdf')->name('financial-reporting-balance-sheet-annexures-notes-report-pdf');
        Route::get('/acc/financial-reporting/balance-sheet/annexures-notes/report/excel', 'Accounts\FinanceManagement\FinancialReportingController@balance_sheet_annexures_notes_report_excel')->name('financial-reporting-balance-sheet-annexures-notes-report-excel');


        // Pdf
        Route::get('/acc/financial-reporting/balance-sheet/annexures-notes/report/gl/pdf', 'Accounts\FinanceManagement\FinancialReportingController@balance_sheet_annexures_notes_report_gl_pdf')->name('financial-reporting-balance-sheet-annexures-notes-report-gl-pdf');
        Route::get('/acc/financial-reporting/balance-sheet/annexures-notes/report/sub/gl/pdf', 'Accounts\FinanceManagement\FinancialReportingController@balance_sheet_annexures_notes_report_sub_gl_pdf')->name('financial-reporting-balance-sheet-annexures-notes-report-sub-gl-pdf');


        // Balance Statement Summarized / Notes
        Route::get('/acc/financial-reporting/balance-sheet/summarized-notes/report', 'Accounts\FinanceManagement\FinancialReportingController@balance_sheet_summarized_notes_report')->name('financial-reporting-balance-statement-summarized-notes-report');


        // Pdf
        Route::get('/acc/financial-reporting/balance-sheet/summarized-notes/report/pdf', 'Accounts\FinanceManagement\FinancialReportingController@balance_sheet_summarized_notes_report_pdf')->name('financial-reporting-balance-statement-summarized-notes-report-pdf');
        /* accounts routes goes here */

        /*

|--------------------------------------------------------------------------
|                          Student Center Start
|--------------------------------------------------------------------------
*/
        // Route::group(['middleware' => ['permission:Student Center-list']], function () {
        // Route::middleware('aclon-middleware')->group(function () {
        // });

        //**Student Profile**

        Route::get('/studentcenter/profile/view', 'StudentCenter\StudentProfileController@profile_view')->name('profile-view');

        Route::post('/studentcenter/profile/session/filter/clear', 'StudentCenter\StudentProfileController@session_filter_clear')->name('session-filter-clear');

        Route::post('/studentcenter/profile/update', 'StudentCenter\StudentProfileController@profile_update')->name('profile-update');
        Route::get('/studentcenter/profile/delete/attachments', 'StudentCenter\StudentProfileController@profile_attachment_delete')->name('profile-attachment-delete');

        Route::get('/all/student/data/search1', 'StudentCenter\StudentProfileController@allStdDataSearch')->name('all-std-data-search1');
        Route::get('/all/student/data/search', 'StudentCenter\StudentProfileController@allStdDataSearchscreen')->name('all-student-data-search');
        Route::get('/get-column-filters', 'StudentCenter\StudentProfileController@getColumnFilters')->name('get-column-filters');

        Route::get('/student/search/by_name_code_id', 'StudentCenter\StudentProfileController@nameCodeId')->name('student-search-name-code-id');
        Route::get('/student/search/by_name_code_id/card', 'StudentCenter\StudentProfileController@nameCodeId_card')->name('student-search-name-code-id-card');

        Route::get('/all/student/export', 'StudentCenter\StudentProfileController@exportAllStudent')->name('export-all-student');


        // **New Student Enorllment**

        Route::get('/studentcenter/profile/create', 'StudentCenter\StudentProfileController@profile_create')->name('profile-create');
        Route::post('/studentcenter/profile/store', 'StudentCenter\StudentProfileController@profile_store')->name('profile-store');


        // Profile Created Success
        Route::get('/studentcenter/profile/created-success', 'StudentCenter\StudentProfileController@profile_created_success')->name('profile-created-success');
        Route::post('/studentcenter/profile/created-success-store', 'StudentCenter\StudentProfileController@profile_created_success_store')->name('profile-created-success-store');

        // Profile Created Success


        // Student Academic Details
        Route::get('/studentcenter/profile/academic-details', 'StudentCenter\StudentProfileController@academic_details')->name('student-academic-details');
        Route::post('/studentcenter/profile/academic-details/store', 'StudentCenter\StudentProfileController@academic_details_store')->name('student-academic-details-store');
        Route::get('/studentcenter/profile/academic-details/add-qualification-row-get', 'StudentCenter\StudentProfileController@academic_details_add_qualification_row_get')->name('student-academic-details-add-qualification-row-get');


        //Student Profile Verification
        Route::get('/student/profile/verification', 'StudentCenter\StudentProfileController@studentProfileVerify')->name('student-profile-verify');
        Route::post('/std/profile/verification/faculty/status', 'StudentCenter\StudentProfileController@studentProfileVerifyFacultytatus')->name('std-profile-verify_faculty_status');
        Route::post('/std/profile/verification/acad/status', 'StudentCenter\StudentProfileController@studentProfileVerifyAcadtatus')->name('std-profile-verify_acad_status');


        // Ajax
        Route::post('/studentcenter/profile/getprogrambyprojectid', 'StudentCenter\StudentProfileController@get_program_by_projectid')->name('get-program-by-projectid');
        Route::post('/studentcenter/profile/getsemesterclassbyprogramid', 'StudentCenter\StudentProfileController@get_semesterclass_by_programid')->name('get-semesterclass-by-programid');
        Route::post('/studentcenter/profile/getclasscodebysemesterclass', 'StudentCenter\StudentProfileController@get_classcode_by_semesterclass')->name('get-classcode-by-semesterclass');


        //**Print Enrollment Report**
        Route::get('/studentcenter/enrollment/form', 'StudentCenter\StudentProfileController@std_enrollment_form')->name('student-enrollment-form');
        Route::get('/studentcenter/enrollment/pdf/{id}', 'StudentCenter\StudentProfileController@std_enrollment_pdf')->name('student-enrollment-form-pdf');


        //**Edit Student Picture**
        Route::get('/studentcenter/picture/edit', 'StudentCenter\StudentProfileController@edit_student_picture')->name('edit-student-picture');
        Route::post('/studentcenter/picture/update', 'StudentCenter\StudentProfileController@update_student_picture')->name('update-student-picture');


        //**Student Deactivation**
        Route::get('/studentcenter/deactivation', 'StudentCenter\StudentProfileController@deactivation')->name('student-deactivation');
        Route::post('/studentcenter/deactivation/store', 'StudentCenter\StudentProfileController@deactivation_store')->name('student-deactivation-store');
        Route::post('/studentcenter/deactivation/substatus/store', 'StudentCenter\StudentProfileController@deactivation_substatus_store')->name('student-deactivation-substatus-store');


        // Ajax
        Route::post('/studentcenter/deactivation/getsubstatusbystatus', 'StudentCenter\StudentProfileController@get_sub_status_by_status')->name('get-sub-status-by-status');
        Route::post('/studentcenter/deactivation/getsubstatusbystatus-foraddsubstatus', 'StudentCenter\StudentProfileController@get_sub_status_by_status_foraddsubstatus')->name('get-sub-status-by-status-foraddsubstatus');


        //**Student Transfer**
        Route::get('/studentcenter/transfer', 'StudentCenter\StudentProfileController@transfer')->name('student-transfer');
        Route::post('/studentcenter/transfer/store', 'StudentCenter\StudentProfileController@transfer_store')->name('student-transfer-store');


        // Issuing Student Card **Pending**
        Route::get('/studentcenter/issuingcard', 'StudentCenter\StudentProfileController@issuingcard')->name('student-issuingcard');
        Route::post('/studentcenter/issuingcard/store', 'StudentCenter\StudentProfileController@issuingcard_store')->name('student-issuingcard-store');
        Route::get('/studentcenter/std-card-list', 'StudentCenter\StudentProfileController@stdCardList')->name('student-card-list');
        Route::get('/studentcenter/std-card-search', 'StudentCenter\StudentProfileController@stdCardSearch')->name('student-card-search');
        Route::post('/studentcenter/std-card-search-post', 'StudentCenter\StudentProfileController@stdCardSearchPost')->name('student-card-search-post');
        Route::get('/studentcenter/std-card-print/{id}', 'StudentCenter\StudentProfileController@stdCardPostPrint')->name('student-card-post-print');
        Route::post('/studentcenter/std-card-rfid-post', 'StudentCenter\StudentProfileController@stdCardRFIDPost')->name('student-card-rfid-post');


        // **Student Complete Removal**
        Route::get('/studentcenter/complete-profile-removal', 'StudentCenter\StudentProfileController@complete_profile_removal')->name('student-complete-profile-removal');
        Route::post('/studentcenter/complete-profile-removal/store', 'StudentCenter\StudentProfileController@complete_profile_removal_store')->name('student-complete-profile-removal-store');


        // **Change Student Password**
        Route::get('/studentcenter/changeloginpassword', 'StudentCenter\StudentProfileController@changeloginpassword')->name('student-changeloginpassword');
        Route::post('/studentcenter/changeloginpassword/store', 'StudentCenter\StudentProfileController@changeloginpassword_store')->name('student-changeloginpassword-store');


        //  Student Hostel Management
        Route::get('/studentcenter/hostelmanagement', 'StudentCenter\StudentProfileController@hostelmanagement')->name('student-hostelmanagement');
        Route::post('/studentcenter/hostelmanagement/store', 'StudentCenter\StudentProfileController@hostelmanagement_store')->name('student-hostelmanagement-store');


        // Ajax
        Route::get('/studentcenter/hostelmanagement/getroomnobyhostelid', 'StudentCenter\StudentProfileController@get_roomno_by_hostelid')->name('get-roomno-by-hostelid');


        //  Student Transport Management
        Route::get('/studentcenter/transportmanagement', 'StudentCenter\StudentProfileController@transportmanagement')->name('student-transportmanagement');
        Route::post('/studentcenter/transportmanagement/store', 'StudentCenter\StudentProfileController@transportmanagement_store')->name('student-transportmanagement-store');


        //Manage Student Certificate
        Route::get('/studentcenter/manage/std/certificate', 'StudentCenter\StudentProfileController@manage_std_certificate')->name('studentcenter-manage-std-certificate');
        Route::post('/studentcenter/manage/std/certificate/store', 'StudentCenter\StudentProfileController@manage_std_certificate_store')->name('studentcenter-manage-std-certificate-store');

        // PDF

        Route::get('/studentcenter/manage/std/certificate/{id}/{certificate_name}/{certificate_id}', 'StudentCenter\StudentProfileController@manage_std_certificate_pdf')->name('studentcenter-manage-std-certificate-pdf');


        //***********STUDENT COURSE REGISTRATION**************************


        // Student Curriculum
        Route::get('/studentcenter/student/curriculum', 'StudentCenter\StudentCourcesRegistrationController@index')->name('studentcenter/student/curriculum');
        Route::get('/studentcenter/student/curriculum_list', 'StudentCenter\StudentCourcesRegistrationController@studentCurriculum')->name('studentcenter/student/curriculum_list');

        // All Registered Courses
        Route::get('/studentcenter/registered/courses', 'StudentCenter\StudentCourcesRegistrationController@registeredCoursesList')->name('studentcenter/registered/courses');
        Route::get('/studentcenter/registered/courses_list', 'StudentCenter\StudentCourcesRegistrationController@registeredCourses')->name('studentcenter/registered/courses_list');
        Route::get('/studentcenter/registered/courses_view', 'StudentCenter\StudentCourcesRegistrationController@registeredCoursesView')->name('studentcenter/registered/courses_view');
        Route::get('/studentcenter/student/semester/start', 'StudentCenter\StudentCourcesRegistrationController@studentSemesterStarts')->name('/studentcenter/student/semester/start');

        // Route::get('/studentcenter/course/registration','StudentCenter\StudentCourcesRegistrationController@coreseRegistrationView')->name('studentcenter/course/registration');

        // Remove Course Registration

        Route::get('/studentcenter/remove/course_view', 'StudentCenter\StudentCourcesRegistrationController@removeCourseList')->name('studentcenter/remove/course_view');
        Route::get('/studentcenter/remove/course_list', 'StudentCenter\StudentCourcesRegistrationController@removeRegisteredCourseList')->name('studentcenter/remove/course_list');
        Route::get('/studentcenter/remove/registered_course', 'StudentCenter\StudentCourcesRegistrationController@removeRegisteredCourse')->name('studentcenter/remove/registered_course');
        Route::post('/studentcenter/remove/registered_course/docs', 'StudentCenter\StudentCourcesRegistrationController@removeRegisteredCoursedocs')->name('studentcenter/remove/registered_course/docs');


        // Change Offer No / Section
        Route::get('/studentcenter/change/offeno_view', 'StudentCenter\StudentCourcesRegistrationController@changeOfferNo')->name('studentcenter/change/offeno_view');
        Route::get('/studentcenter/change/offeno_list', 'StudentCenter\StudentCourcesRegistrationController@changeOfferNoList')->name('studentcenter/change/offeno_list');
        Route::get('/studentcenter/get/offeno', 'StudentCenter\StudentCourcesRegistrationController@getOfferNo')->name('studentcenter/get/offeno');
        Route::post('/studentcenter/update/offeno', 'StudentCenter\StudentCourcesRegistrationController@updateOfferNo')->name('studentcenter/update/offeno');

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
        Route::get('/studentcenter/course/registration', 'StudentCenter\StudentCourcesRegistrationController@preCourseRegistration')->name('/studentcenter/course/registration');
        Route::get('/studentcenter/course/registration/mbbs/bds', 'StudentCenter\StudentCourcesRegistrationController@preCourseRegistration_mbbs_bds')->name('studentcenter-course-registration-mbbs-bds');
        Route::get('/studentcenter/course/registration/failure', 'StudentCenter\StudentCourcesRegistrationController@preCourseRegistration_failure')->name('/studentcenter/course/registration/failure');
        Route::get('/studentcenter/course/registration/unattempted', 'StudentCenter\StudentCourcesRegistrationController@preCourseRegistration_unattempted')->name('/studentcenter/course/registration/unattempted');
        Route::get('/studentcenter/course/registration/improvement', 'StudentCenter\StudentCourcesRegistrationController@preCourseRegistration_improvement')->name('/studentcenter/course/registration/improvement');
        Route::get('/studentcenter/course/registration/igrade', 'StudentCenter\StudentCourcesRegistrationController@preCourseRegistration_igrade')->name('/studentcenter/course/registration/igrade');
        Route::get('/studentcenter/course/registration/go/course/registration/{id}', 'StudentCenter\StudentCourcesRegistrationController@go_for_course_registration')->name('/studentcenter/course/registration/go/course/registration');

        // Route::post('/go/course/registration/store', 'StudentCenter\StudentCourcesRegistrationController@go_for_course_registration_store')->name('/go/course/registration/store');

        Route::post('/go/course/registration/delete', 'StudentCenter\StudentCourcesRegistrationController@go_for_course_registration_delete')->name('/go/course/registration/delete');


        // Go For Equivalency Course Registration
        Route::get('/studentcenter/course/registration/go/equivalency/course/registration/{id}', 'StudentCenter\StudentCourcesRegistrationController@go_for_equivalency_course_registration')->name('/studentcenter/course/registration/go/equivalency/course/registration');
        Route::get('/studentcenter/course/registration/go/equivalency/register/course/now/{id}', 'StudentCenter\StudentCourcesRegistrationController@go_for_equivalency_register_course_now')->name('/studentcenter/course/registration/go/equivalency/register/course/now');


        // Equivalency Store
        Route::post('/studentcenter/equivalency/course/registration/store', 'StudentCenter\StudentCourcesRegistrationController@equivalency_course_registration_store')->name('studentcenter-course-registration-equivalency-store');
        Route::post('/go/course/registration/store', 'StudentCenter\StudentCourcesRegistrationController@go_for_course_registration_store')->name('/go/course/registration/store');
        Route::post('/go/course/registration/store/igrade', 'StudentCenter\StudentCourcesRegistrationController@go_for_course_registration_store_igrade')->name('/go/course/registration/store/igrade');
        Route::post('/go/course/registration/delete', 'StudentCenter\StudentCourcesRegistrationController@go_for_course_registration_delete')->name('/go/course/registration/delete');


        //******Student Accounts******
        //Student Concession
        Route::get('/std/concession/report', 'StudentCenter\StudentAccountController@stdConcessionReportView')->name('std-concession-report-view');
        Route::post('/std/concession/report/post', 'StudentCenter\StudentAccountController@stdConcessionReportPost')->name('std-concession-report-post');


        // Installment
        Route::get('/fee/installment', 'StudentCenter\StudentAccountController@feeInstallment')->name('fee-installment');
        Route::post('/fee/installment/post', 'StudentCenter\StudentAccountController@feeInstallment_post')->name('fee-installment-post');
        Route::post('/students_installment/update_delete', 'StudentCenter\StudentAccountController@updateDelete')->name('students_installment.update_delete');
        Route::get('/fetch-installment-history', 'StudentCenter\StudentAccountController@fetchInstallmentHistory')->name('fetch-installment-history');

        // Concession

        Route::get('/student-concession-fee', [StudentAccountController::class, 'stdfeePackage'])->name('student-concession-fee');
        Route::post('/student_fees/store', [StudentAccountController::class, 'store'])->name('student_fees.store');
        Route::get('/student_fees/{transaction_id}/edit/{student_id}', [StudentAccountController::class, 'edit'])->name('student_fees.edit');
        Route::post('/student_fees/update/{transactionId}', [StudentAccountController::class, 'update'])->name('student_fees.update');
        Route::get('/student_fees/delete/{transaction_id}/{student_id}', [StudentAccountController::class, 'destroy'])
            ->name('student_fees.destroy');

        Route::get('/studentcenter/accounts/fee', 'StudentCenter\StudentAccountController@fee_account')->name('student-fee-account');
        Route::get('/studentcenter/accounts/fee/finance', 'StudentCenter\StudentAccountController@fee_account_finance')->name('student-fee-account-finance');
        Route::get('/studentcenter/accounts/fee/refresh/from/batch/{id}', 'StudentCenter\StudentAccountController@fee_account_refresh_from_batch')->name('student-fee-account-refresh-from-batch');
        Route::post('/studentcenter/accounts/fee/edit-package-modal/store', 'StudentCenter\StudentAccountController@edit_pkg_modal_store_forfee_account')->name('edit-pkg-modal-store');
        Route::post('/studentcenter/accounts/fee/extrafee-package-modal/store', 'StudentCenter\StudentAccountController@extrafee_pkg_modal_store_forfee_account')->name('extrafee-pkg-modal-store');
        Route::delete('studentcenter/accounts/fee/extrafee-package/DeleteAll', 'StudentCenter\StudentAccountController@extrafee_pkg_deleteall_forfee_account')->name('extrafee-pkg-deleteall-row');
        Route::delete('studentcenter/accounts/fee/fee-package/DeleteAll', 'StudentCenter\StudentAccountController@fee_pkg_deleteall_forfee_account')->name('fee-pkg-deleteall-row');


        // Ajax
        Route::post('/studentcenter/accounts/fee/getsemesterfeebysemesterid-foreditpkg', 'StudentCenter\StudentAccountController@get_semester_fee_by_semester_id_foreditpkg')->name('get-semester-fee-by-semesterid-foreditpkg');
        Route::post('/studentcenter/accounts/fee/appendrow-foreditpkg', 'StudentCenter\StudentAccountController@appendrow_foreditpkg')->name('append-row-foreditpkg');
        Route::post('/studentcenter/accounts/fee/appendrow-forextrafeepkg', 'StudentCenter\StudentAccountController@appendrow_forextrafeepkg')->name('append-row-forextrafeepkg');


        // Per Paper / CrHr Fee
        Route::get('/studentcenter/accounts/perpaper/crhrfee', 'StudentCenter\StudentAccountController@perpaper_crhrfee')->name('student-perpaper-crhrfee-account');
        Route::post('/studentcenter/accounts/perpaper/crhrfee/store', 'StudentCenter\StudentAccountController@perpaper_crhrfee_store')->name('student-perpaper-crhrfee-store-account');


        //  Registered Courses Fee
        Route::get('/studentcenter/accounts/reg-cources-fee', 'StudentCenter\StudentAccountController@reg_cources_fee')->name('student-change-reg-cources-fee');
        Route::post('/studentcenter/accounts/reg-cources-fee/store', 'StudentCenter\StudentAccountController@reg_cources_fee_store')->name('student-change-reg-cources-fee-store');


        //  Student Hostel Account
        Route::get('/studentcenter/accounts/hostel', 'StudentCenter\StudentAccountController@hostel_account')->name('student-hostel-account');


        //  Student Transport Account
        Route::get('/studentcenter/accounts/transport', 'StudentCenter\StudentAccountController@transport_account')->name('student-transport-account');
        Route::post('/studentcenter/accounts/transport/update/fee', 'StudentCenter\StudentAccountController@transport_account_update_fee')->name('student-transport-account-update-fee');
        Route::post('/studentcenter/accounts/transport/update/fee/extra', 'StudentCenter\StudentAccountController@transport_account_update_fee_extra')->name('student-transport-account-update-fee-extra');
        Route::post('/studentcenter/accounts/transport/delete/fee', 'StudentCenter\StudentAccountController@transport_account_deleteRecords')->name('student-transport-account-delete-fee');
        Route::post('/studentcenter/accounts/transport/delete/fee/extra', 'StudentCenter\StudentAccountController@transport_account_deleteRecords_extra')->name('student-transport-account-delete-fee-extra');
        Route::post('/studentcenter/accounts/hostel/update/fee', 'StudentCenter\StudentAccountController@hostel_account_update_fee')->name('student-hostel-account-update-fee');
        Route::post('/studentcenter/accounts/hostel/update/fee/extra', 'StudentCenter\StudentAccountController@hostel_account_update_fee_extra')->name('student-hostel-account-update-fee-extra');
        Route::post('/studentcenter/accounts/hostel/delete/fee', 'StudentCenter\StudentAccountController@hostel_account_deleteRecords')->name('student-hostel-account-delete-fee');
        Route::post('/studentcenter/accounts/hostel/delete/fee/extra', 'StudentCenter\StudentAccountController@hostel_account_deleteRecords_extra')->name('student-hostel-account-delete-fee-extra');


        //  Student Ledger
        Route::get('/studentcenter/accounts/ledger', 'StudentCenter\StudentAccountController@student_ledger')->name('student-ledger-account');

        //  Student Transport Account

        // Route::get('/studentcenter/accounts/transport','StudentCenter\StudentAccountController@transport_account')->name('student-transport-account');

        //  Student Ledger

        // Route::get('/studentcenter/accounts/ledger','StudentCenter\StudentAccountController@student_ledger')->name('student-ledger-account');

        //  Student Transport Account

        Route::get('/studentcenter/accounts/transport', 'StudentCenter\StudentAccountController@transport_account')->name('student-transport-account');

        //  Student Ledger

        // Route::get('/studentcenter/accounts/ledger', 'StudentCenter\StudentAccountController@student_ledger')->name('student-ledger-account');

        //Issuing Transport Voucher

        // Route::get('/studentcenter/vouchers/issuing-transport-vouchers', 'StudentCenter\StudentVouchersController@issuing_transport_vouchers')->name('issuing-transport-vouchers');

        Route::get('/studentcenter/vouchers/issuing-std-transport-vouchers-data', 'StudentCenter\StudentVouchersController@issueAllStdTransport')->name('issuing-std-transport-vouchers-data');

        Route::post('/studentcenter/vouchers/add-extra-transport-package-fee', 'StudentCenter\StudentVouchersController@extraTransportPackageFee')->name('add-extra-transport-package-fee');

        //    Route::get('/studentcenter/vouchers/genrate-voucher-extra-transport-package-view','StudentCenter\StudentVouchersController@generateVoucherExtraPackage')->name('genrate-voucher-extra-transport-package');

        //    Route::get('/studentcenter/vouchers/extra-transport-package-view','StudentCenter\StudentVouchersController@extraTransportPackageView')->name('extra-transport-package-view');

        Route::post('/studentcenter/vouchers/extra-transport-package-store', 'StudentCenter\StudentVouchersController@extraTransportPackage')->name('extra-transport-package-store');

        // **PDF**


        // Fee
        Route::get('/studentcenter/accounts/ledger/fee-ledger-pdf/{id}', 'StudentCenter\StudentAccountController@student_ledger_pdf_fee_ledger')->name('student-ledger-account-pdf-fee-ledger');
        Route::get('/studentcenter/accounts/ledger/fee-ledger-pdf/sd/{id}', 'StudentCenter\StudentAccountController@student_ledger_sd_pdf_fee_ledger')->name('student-ledger-account-sd-pdf-fee-ledger');


        // Hostel
        Route::get('/studentcenter/accounts/ledger/hostel/fee-ledger-pdf/{id}', 'StudentCenter\StudentAccountController@student_ledger_pdf_hostel_fee_ledger')->name('student-ledger-account-pdf-hostel-fee-ledger');
        Route::get('/studentcenter/accounts/ledger/hostel/fee-ledger-pdf/sd/{id}', 'StudentCenter\StudentAccountController@student_ledger_sd_pdf_hostel_fee_ledger')->name('student-ledger-account-sd-pdf-hostel-fee-ledger');



        // Transport
        Route::get('/studentcenter/accounts/ledger/transport/fee-ledger-pdf/{id}', 'StudentCenter\StudentAccountController@student_ledger_pdf_transport_fee_ledger')->name('student-ledger-account-pdf-transport-fee-ledger');
        Route::get('/studentcenter/accounts/ledger/transport/fee-ledger-pdf/sd/{id}', 'StudentCenter\StudentAccountController@student_ledger_sd_pdf_transport_fee_ledger')->name('student-ledger-account-sd-pdf-transport-fee-ledger');

        //**Issuing Vouchers**



        //Issuing Fee Voucher
        Route::get('/studentcenter/vouchers/issuing-fee-vouchers', 'StudentCenter\StudentVouchersController@issuing_fee_vouchers')->name('issuing-fee-vouchers');
        Route::post('/studentcenter/vouchers/issuing-student-fee-voucher-apply-changes', 'StudentCenter\StudentVouchersController@issuing_student_fee_voucher_apply_changes')->name('issuing-student-fee-voucher-apply-changes');
        Route::get('/studentcenter/vouchers/issuing-student-fee-voucher/delete/rows', 'StudentCenter\StudentVouchersController@delete_fee_voucher_rows')->name('issuing-student-fee-voucher-delete-rows');
        Route::get('/studentcenter/vouchers/issuing-std-fee-data', 'StudentCenter\StudentVouchersController@issueAllStdFee')->name('issuing-std-fee-data');
        Route::post('/studentcenter/vouchers/add-extra-fee-package', 'StudentCenter\StudentVouchersController@addExtraFeePackage')->name('add-extra-fee-package');
        Route::post('/studentcenter/vouchers/add-fee-package', 'StudentCenter\StudentVouchersController@addFeePackage')->name('add-fee-package');
        Route::post('/studentcenter/vouchers/issuing-fee-student-voucher', 'StudentCenter\StudentVouchersController@generateStdFeeVoucher')->name('issuing-fee-student-voucher');


        //Issuing Hostel Voucher
        Route::get('/studentcenter/vouchers/issuing-hostel-vouchers', 'StudentCenter\StudentVouchersController@issuing_hostel_vouchers')->name('issuing-hostel-vouchers');
        Route::post('/studentcenter/vouchers/add-hostel-extra-fee-package', 'StudentCenter\StudentVouchersController@addHostelExtraFeePackage')->name('add-hostel-extra-fee-package');
        Route::post('/studentcenter/vouchers/add-hostel-fee-package', 'StudentCenter\StudentVouchersController@addHostelFeePackage')->name('add-hostel-fee-package');
        Route::post('/studentcenter/vouchers/issuing-student-hostel-voucher-apply-changes', 'StudentCenter\StudentVouchersController@issuing_student_hostel_voucher_apply_changes')->name('issuing-student-hostel-voucher-apply-changes');
        Route::get('/studentcenter/vouchers/issuing-hostel-student-data', 'StudentCenter\StudentVouchersController@issueAllStdHostel')->name('issuing-hostel-student-data');
        Route::post('/studentcenter/vouchers/issuing-hostel-student-voucher', 'StudentCenter\StudentVouchersController@generateStdHostelVoucher')->name('issuing-hostel-student-voucher');


        //Issuing Transport Voucher
        Route::get('/studentcenter/vouchers/issuing-transport-vouchers', 'StudentCenter\StudentVouchersController@issuing_transport_vouchers')->name('issuing-transport-vouchers');
        // Route::get('/studentcenter/vouchers/issuing-std-transport-vouchers-data', 'StudentCenter\StudentVouchersController@issueAllStdTransport')->name('issuing-std-transport-vouchers-data');
        Route::post('/studentcenter/vouchers/issuing-student-transport-voucher-apply-changes', 'StudentCenter\StudentVouchersController@issuing_student_transport_voucher_apply_changes')->name('issuing-student-transport-voucher-apply-changes');


        //  Change Pending Vouchers Amount
        Route::get('/studentcenter/vouchers/change-pending-amount', 'StudentCenter\StudentVouchersController@voucher_change_pending_amount')->name('voucher_change_pending_amount');
        Route::get('/studentcenter/vouchers/get_pending_voucher_record', 'StudentCenter\StudentVouchersController@getPendingVoucherRecord')->name('get_pending_voucher_record');
        Route::get('/studentcenter/vouchers/update_pending_voucher_record', 'StudentCenter\StudentVouchersController@changeVoucherAmount')->name('update_pending_voucher_record');
        Route::post('/calculate-tax', 'StudentCenter\StudentVouchersController@calculateTax')->name('calculate.tax');


        //   Issuing General Voucher
        Route::get('/studentcenter/vouchers/issuing-general-vouchers', 'StudentCenter\StudentVouchersController@issuing_general_vouchers')->name('issuing-general-vouchers');
        Route::get('/studentcenter/vouchers/general-voucher-list', 'StudentCenter\StudentVouchersController@generalVoucherList')->name('general-voucher-list');
        Route::post('/studentcenter/vouchers/getbank', 'StudentCenter\StudentVouchersController@getBank')->name('getbank');
        Route::post('/studentcenter/vouchers/general-voucher-store', 'StudentCenter\StudentVouchersController@generalVoucherStore')->name('general-voucher-store');
        Route::get('/studentcenter/vouchers/searchstudents', 'StudentCenter\StudentVouchersController@getStudents')->name('general-voucher-getStudents');


        // Voucher Show
        Route::get('/studentcenter/vouchers/{id}/{type}', 'StudentCenter\StudentVouchersController@studentcenter_vouchers_show')->name('studentcenter-vouchers-show');


        // POSTING VOUCHERS
        Route::get('/vouchers/posting/create', 'StudentCenter\StudentVouchersController@std_voucher_posting_create')->name('std-voucher-posting-create');
        Route::post('/studentcenter/vouchers/posting/store', 'StudentCenter\StudentVouchersController@std_voucher_posting_store')->name('std-voucher-posting-store');
        Route::get('/studentcenter/admission/vouchers/posting/create', 'StudentCenter\StudentVouchersController@std_admission_voucher_posting_create')->name('std-admission-voucher-posting-create');
        Route::post('/studentcenter/admission/vouchers/posting/store', 'StudentCenter\StudentVouchersController@std_admission_voucher_posting_store')->name('std-admission-voucher-posting-store');

        //******Grant Permission******


        // Allow l Grade
        //    Route::get('/studentcenter/grantpermission/allow-l-grade','StudentCenter\StudentGrantPermissionController@allow_l_grade')->name('student-allow-l-grade');


        // Allow W Grade
        //    Route::get('/studentcenter/grantpermission/allow-w-grade','StudentCenter\StudentGrantPermissionController@allow_w_grade')->name('student-allow-w-grade');


        // Balance Limit Permission
        Route::get('/studentcenter/grantpermission/view', 'StudentCenter\StudentGrantPermissionController@balanceLimitView')->name('student-grantpermission-view');
        Route::get('/studentcenter/grantpermission/offer_type', 'StudentCenter\StudentGrantPermissionController@balanceStudentDatan')->name('student-grantpermission-offertype');
        Route::post('/studentcenter/grantpermission/insert', 'StudentCenter\StudentGrantPermissionController@balanceLimitPermission')->name('student-grantpermission-blnc-insert');


        // PreReq Limit Permission
        Route::get('/studentcenter/grantpermission/prereq_view', 'StudentCenter\StudentGrantPermissionController@prereqLimitPermissionView')->name('student-grantpermission-prereq-view');
        Route::get('/studentcenter/grantpermission/pre_byofferno', 'StudentCenter\StudentGrantPermissionController@prereqLimitByOfferNo')->name('student-grantpermission-prereq-byofferno');



        Route::get('/studentcenter/voucher/view', 'StudentCenter\StudentGrantPermissionController@voucherview')->name('std-voucher-view');
        Route::post('/studentcenter/voucher/view/search', 'StudentCenter\StudentGrantPermissionController@voucherSearch')->name('std-voucher-search');
        Route::post('/studentcenter/voucher/view/update', 'StudentCenter\StudentGrantPermissionController@voucherUpdate')->name('std-voucher-update');


        Route::get('/studentcenter/grantpermission/blnc_limit_delete', 'StudentCenter\StudentGrantPermissionController@deleteBalanceLimitPermission')->name('sfc-balance-delete');
        Route::post('/studentcenter/grantpermission/prereq_insert', 'StudentCenter\StudentGrantPermissionController@prereqLimitPermission')->name('student-grantpermission-prereq_insert');
        Route::get('/studentcenter/grantpermission/prereq_delete', 'StudentCenter\StudentGrantPermissionController@deletePreRequisite')->name('sfc-prereq-delete');


        // TimeClash Limit Permission
        Route::get('/studentcenter/grantpermission/timelimit_view', 'StudentCenter\StudentGrantPermissionController@timeClashLimitView')->name('student-grantpermission-timelimit-view');
        Route::get('/studentcenter/grantpermission/timelimit_offerno', 'StudentCenter\StudentGrantPermissionController@timeClasByOfferNo')->name('student-grantpermission-timelimit-offerno');


        // Route::match(['get', 'post'], '/students-grantpermission/form', 'StudentCenter\StudentGrantPermissionController@form')->name('students-grantpermission.form');
        // Route::put('/students-grantpermission/update/{student_id}/{offer_no}', 'StudentCenter\StudentGrantPermissionController@update')->name('students-grantpermission.update');


        Route::post('/studentcenter/grantpermission/cashlimit_insert', 'StudentCenter\StudentGrantPermissionController@timeClasLimitInsert')->name('student-grantpermission-cashlimit_insert');
        Route::get('/studentcenter/grantpermission/cashlimit_delete', 'StudentCenter\StudentGrantPermissionController@deleteCashLimit')->name('sfc-cashlimit-delete');


        // Freez Student Semester
        Route::get('/studentcenter/grantpermission/freeze_semester_view', 'StudentCenter\StudentGrantPermissionController@freezeStudentSemesterView')->name('student-grantpermission-freezesemester-view');
        Route::get('/studentcenter/grantpermission/freeze_semester_offerno', 'StudentCenter\StudentGrantPermissionController@freezeSemesterByOfferNo')->name('student-grantpermission-freezesemester-offerno');
        Route::post('/studentcenter/grantpermission/freeze_semester_insert', 'StudentCenter\StudentGrantPermissionController@FreezeSemesterInsert')->name('student-grantpermission-freezesemester-insert');
        Route::get('/studentcenter/grantpermission/delete_freeze_semester', 'StudentCenter\StudentGrantPermissionController@deletdeleteFreezeSemestere')->name('sfc-freeze-semester-delete');
        Route::post('/check-existing-limit', 'StudentCenter\StudentGrantPermissionController@checkExistingLimit')->name('check-existing-limit');


        // Allow I Grade
        Route::get('/studentcenter/grantpermission/allow_i_grade_view', 'StudentCenter\StudentGrantPermissionController@allowIGrade')->name('student-grantpermission-allow_i_grade_view');
        Route::get('/studentcenter/grantpermission/allow_i_grade_list', 'StudentCenter\StudentGrantPermissionController@allowIGradeListing')->name('student-grantpermission-allow_i_grade_list');
        Route::get('/studentcenter/grantpermission/allow_i_grade_delete', 'StudentCenter\StudentGrantPermissionController@allowIGradeDelete')->name('student-grantpermission-allow_i_grade_delete');
        Route::post('/studentcenter/grantpermission/allow_i_grade_add/{offer_no}', 'StudentCenter\StudentGrantPermissionController@allowIGradeAdd')->name('allow_i_grade_add');


        // Allow W Grade
        Route::get('/studentcenter/grantpermission/allow_w_grade_view', 'StudentCenter\StudentGrantPermissionController@allowWGrade')->name('student-grantpermission-allow_w_grade_view');
        Route::get('/studentcenter/grantpermission/allow_w_grade_list', 'StudentCenter\StudentGrantPermissionController@alloWGradeList')->name('student-grantpermission-allow_w_grade_list');
        Route::get('/studentcenter/grantpermission/allow_w_grade_delete', 'StudentCenter\StudentGrantPermissionController@allowWGradeDelete')->name('student-grantpermission-allow_w_grade_delete');
        Route::post('/studentcenter/grantpermission/allow_w_grade_add/{offer_no}', 'StudentCenter\StudentGrantPermissionController@alloWGradeAdd')->name('allow_w_grade_add');


        //******Cources Registration******


        // Student Curriculum
        // Route::get('/studentcenter/courcesregistration/student-curriculum','StudentCenter\StudentCourcesRegistrationController@student_curriculum')->name('student-student-curriculum');


        // All Registered Courses
        // Route::get('/studentcenter/courcesregistration/all-registered-cources','StudentCenter\StudentCourcesRegistrationController@all_registered_cources')->name('all-registered-cources');


        // Change Offer No/Section
        // Route::get('/studentcenter/courcesregistration/change-offerno-section','StudentCenter\StudentCourcesRegistrationController@change_std_offerno_section')->name('change-std-offerno-section');


        //******Student Attendance******


        // View Student Attendance
        Route::get('/studentcenter/studentattendance/view', 'StudentCenter\StudentAttendanceController@view_student_attendance')->name('view-student-attendance');
        Route::get('/studentcenter/studentattendance/list', 'StudentCenter\StudentAttendanceController@student_attendance_list')->name('student-attendance-list');


        // Ajax
        Route::get('/studentcenter/studentattendance/attendance/detail', 'StudentCenter\StudentAttendanceController@appendrow_forattendancedetail')->name('studentcenter-studentattendance-attendance-detail');


        // Pdf
        Route::get('/studentcenter/attendance/view/pdf/{id}/{bi}', 'StudentCenter\StudentAttendanceController@student_attendance_view_pdf')->name('student-attendance-view-pdf');


        // Edit Student Attendance
        Route::get('/studentcenter/studentattendance/edit', 'StudentCenter\StudentAttendanceController@edit_student_attendance')->name('edit-student-attendance');
        Route::get('/studentcenter/studentattendance/edit_view', 'StudentCenter\StudentAttendanceController@edit_student_attedance_view')->name('edit-attendance-view');
        Route::get('/studentcenter/editstudentattendance/by_offerno', 'StudentCenter\StudentAttendanceController@edit_attendance_by_offerno')->name('edit-attendance-offerno');
        Route::post('/studentcenter/update/studentattendance', 'StudentCenter\StudentAttendanceController@updateStudentAttendance')->name('studentcenter/update/studentattendance');
        Route::get('/studentcenter/delete/studentattendance', 'StudentCenter\StudentAttendanceController@deleteStudentAttendance')->name('studentcenter/delete/studentattendance');


        //**Student Exams**


        // Manual Exam Entry
        Route::get('/studentcenter/studentexam/manual-exam-entry', 'StudentCenter\StudentExamController@manual_exam_entry')->name('manual-exam-entry');
        Route::get('/studentcenter/studentexam/manual-exam-list', 'StudentCenter\StudentExamController@manualExamList')->name('manual-exam-list');
        Route::get('/studentcenter/studentexam/manual-exam-edit', 'StudentCenter\StudentExamController@editManualExam')->name('manual-edit-exam');
        Route::post('/studentcenter/studentexam/manual-exam-update', 'StudentCenter\StudentExamController@updateManualExams')->name('manual-update-exam');
        Route::get('/studentcenter/studentexam/add-manual-exam', 'StudentCenter\StudentExamController@addManualExam')->name('add-manual-exam');
        Route::post('/studentcenter/studentexam/store-manual-exam', 'StudentCenter\StudentExamController@storeManualExam')->name('store-manual-exam');
        Route::get('/studentcenter/studentexam/manual-exam-delete', 'StudentCenter\StudentExamController@deleteManualExam')->name('manual-exam-delete');


        // I-Grade Exam Entry
        Route::get('/studentcenter/studentexam/l-grade-exam-entry-view', 'StudentCenter\StudentExamController@igradeExamView')->name('l-grade-exam-entry-view');
        Route::get('/studentcenter/studentexam/l-grade-exam-entry-list', 'StudentCenter\StudentExamController@igradeExamList')->name('l-grade-exam-entry-list');
        Route::get('/studentcenter/studentexam/l-grade-exam-entry-edit', 'StudentCenter\StudentExamController@editIGradeExamEntry')->name('l-grade-exam-entry-edit');
        Route::post('/studentcenter/studentexam/l-grade-exam-entry-update', 'StudentCenter\StudentExamController@updateIGradeExamEntry')->name('l-grade-exam-entry-update');


        // **X-Grade Exam Entry**
        Route::get('/studentcenter/studentexam/x-grade-exam-entry-view', 'StudentCenter\StudentExamController@xgradeExamView')->name('x-grade-exam-entry-view');
        Route::get('/studentcenter/studentexam/x-grade-exam-entry-list', 'StudentCenter\StudentExamController@xgradeExamList')->name('x-grade-exam-entry-list');
        Route::get('/studentcenter/studentexam/x-grade-exam-entry-edit', 'StudentCenter\StudentExamController@editXgradeCancelExam')->name('x-grade-exam-entry-edit');
        Route::post('/studentcenter/studentexam/x-grade-exam-entry-update', 'StudentCenter\StudentExamController@updateXGradeExam')->name('x-grade-exam-entry-update');


        //E-Grade Exam Entry
        Route::get('/studentcenter/studentexam/e-grade-exam-entry-view', 'StudentCenter\StudentExamController@egradeExamEntry')->name('e-grade-exam-entry-view');
        Route::get('/studentcenter/studentexam/e-grade-exam-entry-list', 'StudentCenter\StudentExamController@egradeExamList')->name('e-grade-exam-entry-list');
        Route::get('/studentcenter/studentexam/e-grade-exam-entry-edit', 'StudentCenter\StudentExamController@editEgradeExam')->name('e-grade-exam-entry-edit');
        Route::post('/studentcenter/studentexam/e-grade-exam-entry-update', 'StudentCenter\StudentExamController@updateEGradeExam')->name('e-grade-exam-entry-update');
        Route::get('/studentcenter/studentexam/e-grade-exam-entry-create', 'StudentCenter\StudentExamController@createEGradeEntry')->name('e-grade-exam-entry-create');
        Route::post('/studentcenter/studentexam/e-grade-exam-entry-store', 'StudentCenter\StudentExamController@storeEgradeExamEntry')->name('e-grade-exam-entry-store');
        Route::delete('/studentcenter/studentexam/e-grade-exam-entry-delete', 'StudentCenter\StudentExamController@destroyEgradeExamEntry')->name('egrade-exam-entry.destroy');


        // Additional Grade Exam
        Route::get('/studentcenter/studentexam/additional-grade-view', 'StudentCenter\StudentExamController@additionalGrdeView')->name('additional-grade-view');
        Route::get('/studentcenter/studentexam/additional-grade-list', 'StudentCenter\StudentExamController@additionalGradeList')->name('additional-grade-list');
        Route::get('/studentcenter/studentexam/additional-grade-edit', 'StudentCenter\StudentExamController@editAdditionalGrade')->name('additional-grade-edit');
        Route::post('/studentcenter/studentexam/additional-grade-update', 'StudentCenter\StudentExamController@updateAdditionalGrade')->name('additional-grade-update');


        // **Unofficial Transcript**
        Route::get('/studentcenter/studentexam/unofficial-transcript-view', 'StudentCenter\StudentExamController@unofficialTranscriptView')->name('unofficial-transcript-view');
        Route::get('/studentcenter/studentexam/unofficial-transcript/breakup/view', 'StudentCenter\StudentExamController@unofficialTranscriptbreakupView')->name('unofficial-transcript-breakup-view');
        Route::get('/offer/details', 'StudentCenter\StudentExamController@getOfferDetails')->name('offer.details');
        Route::get('/studentcenter/studentexam/unofficial-transcript-list', 'StudentCenter\StudentExamController@unofficialTranscript')->name('unofficial-transcript-list');
        Route::get('/studentcenter/studentexam/unofficial-transcript-report-pdf/{id}', 'StudentCenter\StudentExamController@unofficial_assessment_report_pdf')->name('unofficial-transcript-report-pdf');
        Route::get('/studentcenter/studentexam/exam-assessment-report-pdf/{id}', 'StudentCenter\StudentExamController@exam_assessment_report_pdf')->name('exam-assessment-report-pdf');

        Route::get('/examination/studentsemestermodification', 'Examination\OnlinePaper\StudentExamController@semesterModification')->name('student-semester-modification');
        Route::get('/examination/studentsemestermodification/result', 'Examination\OnlinePaper\StudentExamController@semesterModificationResult')->name('student-semester-modification-result');
        Route::get('/edit/studentsemestermodification', 'Examination\OnlinePaper\StudentExamController@editStudentSemesterModification')->name('edit-semester-modification-result');
        Route::post('/update/studentsemestermodification', 'Examination\OnlinePaper\StudentExamController@updateStudentSemesterModification')->name('update-semester-modification-result');


        Route::get('/studentcenter/studentexam/midterm-admitcard-view', 'StudentCenter\StudentExamController@midtermAdmitcardView')->name('midterm-admitcard-view');
        Route::get('/studentcenter/studentexam/midterm-admitcard', 'StudentCenter\StudentExamController@midtermAdmitcard')->name('midterm-admitcard');
        Route::get('/studentcenter/studentexam/midterm-admitcard/issue/{base_offer_id}/{sid}', 'StudentCenter\StudentExamController@midtermAdmitcard_issue')->name('midterm-admitcard-issue');
        Route::get('/studentcenter/studentexam/midterm-admitcard/cancel/{base_offer_id}/{sid}', 'StudentCenter\StudentExamController@midtermAdmitcard_cancel')->name('midterm-admitcard-cancel');


        // PDF
        Route::get('/studentcenter/studentexam/midterm/admitcart/pdf/{base_offer_id}/{exam_id}/{sid}', 'StudentCenter\StudentExamController@midterm_admitcard_pdf')->name('studentcenter-studentexam-midterm-admitcart-pdf');


        // **Final Term Admit Card**
        Route::get('/studentcenter/studentexam/finalterm-admitcard-view', 'StudentCenter\StudentExamController@finalTermAdmitCardView')->name('finalterm-admitcard-view');
        Route::get('/studentcenter/studentexam/finalterm-admitcard', 'StudentCenter\StudentExamController@finaltermAdmintCard')->name('finalterm-admitcard');
        Route::get('/studentcenter/studentexam/finalterm-admitcard/issue/{base_offer_id}/{sid}', 'StudentCenter\StudentExamController@finaltermAdmitcard_issue')->name('finalterm-admitcard-issue');
        Route::get('/studentcenter/studentexam/finalterm-admitcard/cancel/{base_offer_id}/{sid}', 'StudentCenter\StudentExamController@finaltermAdmitcard_cancel')->name('finalterm-admitcard-cancel');


        // PDF
        Route::get('/studentcenter/studentexam/finalterm/admitcart/pdf/{base_offer_id}/{exam_id}/{sid}', 'StudentCenter\StudentExamController@finalterm_admitcard_pdf')->name('studentcenter-studentexam-finalterm-admitcart-pdf');


        // OBE Dashboard
        Route::get('/studentcenter/studentexam/obe-dashboard-view', 'StudentCenter\StudentExamController@obeDashboarrdView')->name('obe-dashboard-view');
        Route::get('/studentcenter/studentexam/obe-dashboard-list', 'StudentCenter\StudentExamController@obeDashboardList')->name('obe-dashboard-list');
        Route::get('/studentcenter/studentexam/obe-activity-wise', 'StudentCenter\StudentExamController@ploAttainmentActivityWise')->name('obe-activity-wise');
        Route::get('/studentcenter/studentexam/obe/detail', 'StudentCenter\StudentExamController@appendrow_forobedetail')->name('studentcenter-studentexam-obe-detail');


        //Student Offer Letter
        Route::get('/student/offer/letter', 'StudentCenter\StudentCourcesRegistrationController@studentOfferLetter')->name('student-offer-letter');
        // });


        // ****ACL OLD NEW START ****
        Route::get('/acl/oldnew/assign-rights-to-user/create', 'AclON\AclONController@create')->name('acl-oldnew-assign-rights-to-user-create');


        //Ajax
        Route::get('/search-employees', 'AclON\AclONController@searchEmployees')->name('emp-search-modal');
        //Route::get('/get-dept-emp', 'AclON\AclONController@getDeptEmp')->name('get-dept-emp');


        Route::get('/acl/oldnew/assign-rights-to-user/store', 'AclON\AclONController@store')->name('acl-oldnew-assign-rights-to-user-store');
        Route::get('/acl/oldnew/assign-rights-to-user/delete', 'AclON\AclONController@delete')->name('acl-oldnew-assign-rights-to-user-delete');
        Route::get('/acl/oldnew/assign-rights-to-user/update-checkboxes', 'AclON\AclONController@update_checkboxes')->name('acl-oldnew-assign-rights-to-user-update-checkboxes');
        // Route::get('/acl/oldnew/assign-rights-to-user/store/{page_no}/{emp_id}','AclON\AclONController@store')->name('acl-oldnew-assign-rights-to-user-store');


        // Ajax
        Route::get('/acl/oldnew/assign-rights-to-user/create/getdata', 'AclON\AclONController@get_submudle_by_module_id')->name('acl-oldnew-assign-rights-to-user-create-getdata');
        Route::get('/acl/oldnew/assign-rights-to-user/create/getdata/forpermisson', 'AclON\AclONController@get_permisson_by_pageno')->name('acl-oldnew-assign-rights-to-user-create-forpermisson');


        // Role
        Route::get('roles', 'AclON\RoleController@index')->name('roles.index');
        Route::post('roles', 'AclON\RoleController@store_role')->name('roles.store');
        Route::put('roles/{role}', 'AclON\RoleController@update')->name('roles.update');
        Route::delete('roles/{role}', 'AclON\RoleController@destroy')->name('roles.destroy');


        // Permission
        Route::get('roles/{role}/permissions/assign', 'AclON\RoleController@showAssignPermissions')->name('roles.permissions.assign');

        // Route::post('roles/{role}/permissions/assign', 'AclON\RoleController@assignPermissions')->name('roles.permissions.assign');
        Route::post('roles/{role}/permissions/detach', 'AclON\RoleController@detachPermissions')->name('roles.permissions.detach');

        Route::get('/acl/oldnew/assign-rights-to-role/store', 'AclON\RoleController@store')->name('acl-oldnew-assign-rights-to-role-store');
        Route::get('/acl/oldnew/assign-rights-to-role/delete', 'AclON\RoleController@delete')->name('acl-oldnew-assign-rights-to-role-delete');
        Route::get('/acl/oldnew/assign-rights-to-role/update-checkboxes', 'AclON\RoleController@update_checkboxes')->name('acl-oldnew-assign-rights-to-role-update-checkboxes');


        // Ajax
        Route::get('/acl/oldnew/assign-rights-to-role/create/getdata', 'AclON\RoleController@get_submudle_by_module_id')->name('acl-oldnew-assign-rights-to-role-create-getdata');
        Route::get('/acl/oldnew/assign-rights-to-role/create/getdata/forpermisson', 'AclON\RoleController@get_permisson_by_pageno')->name('acl-oldnew-assign-rights-to-role-create-forpermisson');


        // Create Rights
        Route::get('rights/create', 'AclON\RoleController@create_rights')->name('rights.create');
        Route::get('rights/list', 'AclON\RoleController@list_rights')->name('rights.list');
        Route::get('rights/edit/{id}', 'AclON\RoleController@edit_rights')->name('rights.edit');
        Route::post('rights/update', 'AclON\RoleController@update_rights')->name('rights.update');
        Route::post('rights/module/store', 'AclON\RoleController@module_rights_store')->name('module.rights.store');
        Route::post('rights/sub/module/store', 'AclON\RoleController@sub_module_rights_store')->name('sub.module.rights.store');
        Route::post('rights/inner/sub/module/store', 'AclON\RoleController@inner_sub_module_rights_store')->name('inner.sub.module.rights.store');
        Route::post('rights/url/module/store', 'AclON\RoleController@url_module_rights_store')->name('url.module.rights.store');


        // GET PAGE RIGHTS
        Route::get('/page/rights/get', 'AclON\AclONController@page_rights_get')->name('page-rights-get');
        Route::get('/page/rights/delete', 'AclON\AclONController@page_rights_delete')->name('page-rights-delete');
        Route::get('/page/rights/role/delete', 'AclON\AclONController@page_rights_role_delete')->name('page-rights-role-delete');
        Route::get('/page/rights/get/role/user', 'AclON\AclONController@page_rights_get_role_user')->name('page-rights-get-role-user');

        // ***ACL OLD NEW END***


        // });


        // **Update All Student Fee Package START**
        Route::get('/accounts/updateallstd/fee-package', 'StudentCenter\StudentFeeUpdateController@update_all_std_fee')->name('studentcenter-account-update-all-std-fee-package');
        Route::get('/updateallstd/fee-package/get-list', 'StudentCenter\StudentFeeUpdateController@update_all_std_fee_getlist')->name('update-all-std-fee-package-get-list');
        Route::get('/updateallstd/fee-package/update', 'StudentCenter\StudentFeeUpdateController@update_all_std_fee_update')->name('update-all-std-fee-package-update');


        // **Per Crhr All Student Fee Update START**
        Route::get('/accounts/updateallstd/per-crhr-feeupdate', 'StudentCenter\StudentFeeUpdateController@per_crhr_all_std_fee')->name('studentcenter-account-update-all-std-percrhr-fee');
        Route::get('/updateallstd/fee-package/per-crhr-update', 'StudentCenter\StudentFeeUpdateController@per_crhr_all_std_fee_update')->name('per_crhr-all-std-fee-update');


        // Update CrHr Fee
        Route::get('/accounts/updateallstd/crhr/fee-package', 'StudentCenter\StudentFeeUpdateController@update_all_std_crhr_fee')->name('studentcenter-account-update-all-std-crhr-fee-package');
        Route::get('/updateallstd/fee-package/crhr/get-list', 'StudentCenter\StudentFeeUpdateController@update_all_std_crhr_fee_getlist')->name('update-all-std-crhr-fee-package-get-list');
        Route::get('/updateallstd/fee-package/crhr/update', 'StudentCenter\StudentFeeUpdateController@update_all_std_crhr_fee_update')->name('update-all-std-crhr-fee-package-update');


        // **Update All Student Fee Package END**


        /*
    |--------------------------------------------------------------------------
    |                          Student Center End
    |--------------------------------------------------------------------------
    */

        /*gate entry routes*/
        // Route::group(['middleware' => ['permission:gate-entry-list']], function () {

        Route::GET('/gate/entry/list', 'GatePass\GatePassController@GateEntryList')->name('gate-entry-list');
        Route::GET('/gate/entry/create', 'GatePass\GatePassController@GatePassInCreate')->name('gate-entry-create');
        Route::POST('/gate/entry/create/post', 'GatePass\GatePassController@GatePassInCreatePost')->name('gate-entry-create-post');
        Route::post('/gate/entry/edit', 'GatePass\GatePassController@edit')->name('gate-entry-edit');
        Route::get('/gate/entry/pass/print', 'GatePass\GatePassController@gateEntryPassPrint')->name('gate-entry-pass-print');
        Route::get('/security/create', 'SecurityPass\SecurityPassController@create')->name('security-pass-create');
        Route::post('/security/store', 'SecurityPass\SecurityPassController@store')->name('security-pass-store');
        Route::get('/security/list', 'SecurityPass\SecurityPassController@index')->name('security-pass-list');
        // });
        /*gate entry routes end*/

        /*  Complaint Management  */
        // Route::group(['middleware' => ['permission:complaint-management-list']], function () {

        Route::get('/complaint/type/list', 'ComplaintManagement\ComplaintManagementController@complaintType')->name('complaint-type');
        Route::post('/complainttypes', 'ComplaintManagement\ComplaintManagementController@gettypes')->name('complainttypes');
        Route::post('/complaint/type/store', 'ComplaintManagement\ComplaintManagementController@store')->name('complaint-store');
        Route::get('/complaint/type/create', 'ComplaintManagement\ComplaintManagementController@complaintTypeCreate')->name('complaint-type-create');
        Route::get('/complaint/type/edit', 'ComplaintManagement\ComplaintManagementController@complaintTypeEdit')->name('complaint-type-edit');
        Route::post('/complaint/type/edit/post', 'ComplaintManagement\ComplaintManagementController@complaintTypeEditPost')->name('complaint-type-edit-post');

        //complaint Agent List
        Route::get('/complaint/agent/list', 'ComplaintManagement\ComplaintManagementController@complaintAgentList')->name('complaint-agent-list');
        Route::post('/complaint/agent/list/ajax', 'ComplaintManagement\ComplaintManagementController@complaintAgentListAjax')->name('complaint-agent-list-ajax');
        Route::get('/complaint/agent/create/form', 'ComplaintManagement\ComplaintManagementController@createComplainAgent')->name('complaint-agent-create');
        Route::post('/complaint/agent/store', 'ComplaintManagement\ComplaintManagementController@storeComplainAgent')->name('complaint-agent-store');
        Route::get('/complaint/agent/edit/{id}', 'ComplaintManagement\ComplaintManagementController@complaintAgentEdit')->name('complaint-agent-edit');


        //Complaint Approval Authorities
        Route::get('/complaint/approval/authorities', 'ComplaintManagement\ComplaintManagementController@complaintApprovalAuthorities')->name('complaint-approval-authorities');
        Route::post('/complaint/approval/authorities/ajax', 'ComplaintManagement\ComplaintManagementController@complaintApprovalAuthoritiesAjax')->name('complaint-approval-authorities-ajax');
        Route::get('/complaints/statistics', 'ComplaintManagement\ComplaintManagementController@complaintsStatistics')->name('complaints-statistics');
        Route::get('/complainttypes', 'ComplaintManagement\ComplaintManagementController@gettypes')->name('complainttypes');
        Route::post('complaint/tickets/transfer/chat/store', 'ComplaintManagement\ComplaintManagementController@complaint_transfer_chat_store')->name('complaint-transfer-chat-store');
        Route::get('complaint/tickets', 'ComplaintManagement\ComplaintManagementController@complaint_tickets')->name('complaint_tickets');
        Route::get('complaint/tickets/agents', 'ComplaintManagement\ComplaintManagementController@complaint_tickets_agent')->name('complaint_tickets_agent');
        Route::post('complaint/tickets/transfer/store', 'ComplaintManagement\ComplaintManagementController@complaint_transfer_store')->name('complaint-transfer-store');
        Route::get('/complaints/searchComplian', 'ComplaintManagement\ComplaintManagementController@searchComplian')->name('searchComplian');
        Route::get('/complaints/getActionHistory', 'ComplaintManagement\ComplaintManagementController@getActionHistory')->name('getActionHistory');
        Route::get('/complaints/getCampusName', 'ComplaintManagement\ComplaintManagementController@getCampusName')->name('getCampusName');
        Route::get('/complaints/getAgents', 'ComplaintManagement\ComplaintManagementController@getAgents')->name('getAgents');
        Route::post('/complaints/approveRequest', 'ComplaintManagement\ComplaintManagementController@approveRequest')->name('approveRequest');
        Route::post('/complaints/resolveRequest', 'ComplaintManagement\ComplaintManagementController@resolveRequest')->name('resolveRequest');
        //Route::get('/complaints/statistics','ComplaintManagement\ComplaintManagementController@complaintsStatistics')->name('complaints-statistics');
        //        Route::get('/complaint/create','ComplaintManagement\ComplaintManagementController@complaint_create')->name('complaint-type-create');
        Route::get('/complaint/usercomplainhistory/{id}', 'ComplaintManagement\ComplaintManagementController@userComphistory')->name('user-complain-history');
        Route::get('/complaint/list', 'ComplaintManagement\ComplaintManagementController@complaint_list')->name('complaint_list');
        Route::post('/complaint/userMesg', 'ComplaintManagement\ComplaintManagementController@userMesg')->name('userMesg');
        Route::post('/complaint/store', 'ComplaintManagement\ComplaintManagementController@complaint_create_store')->name('complaint-stores');
        Route::get('/tickets/export-all', 'ComplaintManagement\ComplaintManagementController@exportAllTickets')->name('tickets.exportAll');
        Route::post('/tickets/bulk-transfer', 'ComplaintManagement\ComplaintManagementController@bulkTransfer')->name('tickets.bulkTransfer');
        // });
        Route::post('/tickets/transfer', 'ComplaintManagement\ComplaintManagementController@transfer')->name('tickets.transfer');
        // Route::group(['middleware' => ['permission:Dental-list']], function () {
        //Dental

        // PATIENT MEDICAL HISTORY FROM

        Route::get('/dental/patient_medical_history', 'Dental\PatientDashboardController@patientMedicalHistoryForm')->name('dental-patient-medical-history');

        Route::get('/dental/patient_medical_history/list', 'Dental\PatientDashboardController@patientMedicalHistoryList')->name('dental-patient-medical-history-list');
        Route::post('/dental/patient_medical_history/post', 'Dental\PatientDashboardController@patientMedicalHistoryStore')->name('dental-patient-medical-history-post');
        //Ajax
        Route::post('/get_doctor/for_dentalpatient', 'Dental\PatientDashboardController@getDoctor')->name('get-doctor-for-dental-patient');
        Route::get('/get-patients/for_dentalpatient', 'Dental\PatientDashboardController@getPatients')->name('get-patient-for-dental-patient');
        Route::post('/check-patientduplicationdata', 'Dental\PatientDashboardController@check_patientduplication')->name('check-patient-duplication');


        //LIBRARY LISTING

        Route::get('/library/list', 'WebWarehouseAddProductUnitController@libraryBooksList')->name('library-list');

        //Appointment
        Route::get('/appointment/form', 'Dental\AppointmentController@create')->name('appointment.form');
        Route::post('/appointment/store', 'Dental\AppointmentController@store')->name('appointment.store');
        Route::get('/appointment/list', 'Dental\AppointmentController@list')->name('appointment-list');
        Route::get('/appointment/edit', 'Dental\AppointmentController@edit')->name('appointment.edit');
        Route::post('/appointment/edit/store/{id}', 'Dental\AppointmentController@editstore')->name('appointment.edit.store');
        Route::get('/appointment/print', 'Dental\AppointmentController@print')->name('appointment-print');


        //Appointment ajax
        Route::post('/appointment/confirm', 'Dental\AppointmentController@confirmAppointment')->name('appoint.confirm');
        Route::post('/appointment/cancel', 'Dental\AppointmentController@cancelAppointment')->name('appoint.cancel');
        Route::post('/get_depart', 'Dental\AppointmentController@getDepartment')->name('get_depart');
        Route::post('/checktime/slots', 'Dental\AppointmentController@ChecktimeSlotsAjax')->name('check.timeslot');
        Route::post('/search-appointment', 'Dental\AppointmentController@searchAppointment')->name('search-appointment');
        //end appointment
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
        Route::post('/get_ptient_detail_waqar', 'Dental\PatientDashboardController@getPatientWaqar')->name('get_ptient_detail_waqar');
        Route::get('/get_ptient_detail_view', 'Dental\PatientDashboardController@index')->name('get_ptient_detail_view');
        Route::post('/get_department', 'Dental\HopistalPatientController@getDepartment')->name('get_department');
        Route::get('/collection_reports', 'Dental\CollectionReportController@index')->name('collection_report');
        Route::get('/get_date', 'Dental\CollectionReportController@getDate')->name('get_date');
        Route::get('/getDentalReport/{id}', 'Dental\HospitalClosingRecordController@getDentalReport')->name('getDentalReport');
        Route::get('/get_transactions', 'Dental\TransactionController@index')->name('get_transactions');
        Route::get('/get_transaction_detail', 'Dental\TransactionController@getTransaction')->name('get_transaction_detail');
        Route::post('/update_transaction_detail', 'Dental\TransactionController@update')->name('update_transaction_detail');
        Route::get('/delete_transaction_detail', 'Dental\TransactionController@delete')->name('delete_transaction_detail');
        Route::get('/get_transaction_report/{id}', 'Dental\TransactionController@getTransactionReport')->name('get_transaction_report/{id}');
        Route::get('get_assigned_treatment', 'Dental\HopistalTreatmentDepartmentController@getAssignedTreatment')->name('get_assigned_treatment');
        Route::get('/new_assigned_treatment/{id}/{id2}', 'Dental\HopistalTreatmentDepartmentController@assignedNewTreatment')->name('new_assigned_treatment/{id}/{id2}');
        Route::get('delete_assigned_treatment/{id}/{id2}', 'Dental\HopistalTreatmentDepartmentController@deleteAssignedTreatment')->name('delete_assigned_treatment/{id}/{id2}');
        Route::get('create_patient_treatment/{id}', 'Dental\PatientDashboardController@createTreatment')->name('create_patient_treatment/{id}');
        Route::post('/store_patient_treatment', 'Dental\PatientDashboardController@storeTreatment')->name('store_patient_treatment');
        Route::post('/get_treatment_amount', 'Dental\PatientDashboardController@getTreamenttAmount')->name('get_treatment_amount');
        Route::get('create_other_expense', 'Dental\OtherExpenseController@create')->name('create_other_expense');
        Route::get('/partial_treatment_payment/{id}', 'Dental\PatientDashboardController@PartialTreatment')->name('partial_treatment_payment/{id}');
        Route::get('/edit_treatment/{id}', 'Dental\PatientDashboardController@edit')->name('edit_treatment/{id}');
        Route::post('/update_cancel_patient_treatment', 'Dental\PatientDashboardController@Cancel')->name('update_cancel_patient_treatment');
        Route::post('/update_patient_treatment', 'Dental\PatientDashboardController@update')->name('update_patient_treatment');
        Route::post('/save_other_expense', 'Dental\OtherExpenseController@store')->name('save_other_expense');
        Route::get('/pay_now/{id}', 'Dental\PatientDashboardController@payNow')->name('pay_now/{id}');
        Route::get('create_closing_record', 'Dental\HospitalClosingRecordController@create')->name('create_closing_record');
        Route::post('store_closing_record', 'Dental\HospitalClosingRecordController@store')->name('store_closing_record');
        Route::get('/old/patients/record', 'Dental\PatientDashboardController@search_old_patient')->name('/old/patients/record');
        Route::post('/old/patients/record/show', 'Dental\PatientDashboardController@search_old_patient_result')->name('/old/patients/record/show');


        //CHECK UNIQUE NIC AJAX
        Route::post('/check_unique_nic', 'Dental\HopistalPatientController@checkUniNIC')->name('check_unique_nic');
        Route::post('/dental_save_hospital_patient_form', 'Dental\HopistalPatientController@patientCreateForm')->name('dental_save_hospital_patient_form');


        // });
        // Route::group(['middleware' => ['permission:oric-menu-list']], function () {
        Route::get('/new/submission', 'Oric\OricdataController@newSubmission')->name('new-submissionnew-submission');
        Route::post('/oric/new/submission/post', 'Oric\OricdataController@oricNewSubmissionPost')->name('oric-new-submission-post');
        Route::get('/submission/list', 'Oric\OricdataController@newSubmissionList')->name('submission-details');
        Route::get('/oric/all/submissions/details', 'Oric\OricdataController@allSubmissionDetails')->name('oric-all-submission-details');
        Route::get('/oric/all/submissions/details/view/{id}/{research_type}/{emp_id}', 'Oric\OricdataController@allSubmissionDetailsViewReport')->name('oric-all-submission-details-view-report');
        Route::get('/general/oric/list', 'Oric\OricdataController@generalOricList')->name('general-oric-list');

        //    //SUB COMMITTEE APPROVAL MODAL
        //    Route::post('/oric/sub/committee/remarks/post','Oric\OricdataController@oricSubCommitteeRemarksPost')->name('oric-sub-committee-remarks-post');
        //    //MAIN COMMITTEE APPROVAL MODAL
        //    Route::post('/oric/main/committee/remarks/post','Oric\OricdataController@oricMainCommitteeRemarksPost')->name('oric-main-committee-remarks-post');
        //Old data oric start

        Route::get('/oric/approval/old-data', 'Oric\OricdataController@oricApprovalOld')->name('oric-approval-old-data');
        Route::get('/oric/approved/data', 'Oric\OricdataController@oricApprovedDataHod')->name('oric-approved-data-hod');
        Route::get('/oric/approval/pending/data/{category}', 'Oric\OricdataController@oricApprovelPendingData')->name('oric-approvel-pending-data');

        //        Route::get('/oric/approval/old-data', 'Oric\OricdataController@oricApprovalOldData')->name('oric-approval-old-data');


        //Old data oric end
        Route::get('/oric/approval', 'Oric\OricdataController@oricApproval')->name('oric-approval');
        Route::post('/oric/approval/status/update', 'Oric\OricdataController@oricApprovalStatusUpdate')->name('oric-approval-status-update');
        Route::get('/oric/approval/reporting', 'Oric\OricdataController@oricReporting')->name('oric-reporting');
        Route::get('/oric/approved/level2', 'Oric\OricdataController@deanApprovedLevel2')->name('oric-level_2');
        Route::get('/oric/edit/{id}', 'Oric\OricdataController@oricEditForm')->name('oric-edit-from');
        Route::post('/oric/edit/post', 'Oric\OricdataController@oricEditFormPost')->name('oric-edit-from-post');


        //ORIC HIERARCHY LIST
        Route::get('/oric/hierarchy/list', 'Oric\OricHierarchyController@oricHierarchyList')->name('oric-hierarchy-list');
        //ORIC HIERARCHY CREATE FORM
        Route::get('/oric/hierarchy/create', 'Oric\OricHierarchyController@oricHierarchyCreate')->name('oric-hierarchy-create');
        //ORIC HIERARCHY CREATE FORM POST
        Route::post('/oric/emp/hierarchy/create/post', 'Oric\OricHierarchyController@oricEmpHierarchyCreatePost')->name('oric-emp-hierarchy-create-post');


        //HEAD OF TAXATION
        Route::get('/acc/headoftaxation/list', 'Accounts\FinanceManagement\TaxController@headoftaxationList')->name('headoftaxation-list');
        Route::get('/acc/headoftaxation/create', 'Accounts\FinanceManagement\TaxController@headoftaxationCreate')->name('headoftaxation-create');
        Route::post('/acc/headoftaxation/store', 'Accounts\FinanceManagement\TaxController@headoftaxationStore')->name('headoftaxation-store');
        Route::get('/acc/headoftaxation/edit', 'Accounts\FinanceManagement\TaxController@headoftaxationEdit')->name('headoftaxation-edit');
        Route::post('/acc/headoftaxation/update', 'Accounts\FinanceManagement\TaxController@headoftaxationUpdate')->name('headoftaxation-update');
        Route::post('/acc/headoftaxation/get-companytitlebyid', 'Accounts\FinanceManagement\TaxController@get_companytitlebyid_forheadoftaxation')->name('get-companytitlebyid_forheadoftaxation');
        Route::post('/acc/headoftaxation/check-headoftaxationdata', 'Accounts\FinanceManagement\TaxController@checkduplicate_forheadoftaxation')->name('check-headoftaxationdata');


        //TYPE OF TAXATION
        Route::get('/acc/typeoftaxation/list', 'Accounts\FinanceManagement\TaxController@typeoftaxationList')->name('typeoftaxation-list');
        Route::get('/acc/typeoftaxation/create', 'Accounts\FinanceManagement\TaxController@typeoftaxationCreate')->name('typeoftaxation-create');
        Route::post('/acc/typeoftaxation/store', 'Accounts\FinanceManagement\TaxController@typeoftaxationStore')->name('typeoftaxation-store');
        Route::get('/acc/typeoftaxation/edit', 'Accounts\FinanceManagement\TaxController@typeoftaxationEdit')->name('typeoftaxation-edit');
        Route::post('/acc/typeoftaxation/update', 'Accounts\FinanceManagement\TaxController@typeoftaxationUpdate')->name('typeoftaxation-update');
        Route::post('/acc/typeoftaxation/get-companytitlebyid', 'Accounts\FinanceManagement\TaxController@get_companytitlebyid_fortypeoftaxation')->name('get-companytitlebyid_fortypeoftaxation');
        Route::post('/acc/typeoftaxation/get-headoftaxationtitlebyid', 'Accounts\FinanceManagement\TaxController@get_headoftaxationtitlebyid_fortypeoftaxation')->name('get-headoftaxationtitlebyid_fortypeoftaxation');
        Route::post('/acc/typeoftaxation/check-typeoftaxationdata', 'Accounts\FinanceManagement\TaxController@checkduplicate_fortypeoftaxation')->name('check-typeoftaxationdata');


        //HEAD OF TAX SECTION
        Route::get('/acc/headoftaxsection/list', 'Accounts\FinanceManagement\TaxController@headoftaxsectionList')->name('headoftaxsection-list');
        Route::get('/acc/headoftaxsection/create', 'Accounts\FinanceManagement\TaxController@headoftaxsectionCreate')->name('headoftaxsection-create');
        Route::post('/acc/headoftaxsection/store', 'Accounts\FinanceManagement\TaxController@headoftaxsectionStore')->name('headoftaxsection-store');
        Route::get('/acc/headoftaxsection/edit', 'Accounts\FinanceManagement\TaxController@headoftaxsectionEdit')->name('headoftaxsection-edit');
        Route::post('/acc/headoftaxsection/update', 'Accounts\FinanceManagement\TaxController@headoftaxsectionUpdate')->name('headoftaxsection-update');
        Route::post('/acc/headoftaxsection/get-companytitlebyid', 'Accounts\FinanceManagement\TaxController@get_companytitlebyid_forheadoftaxsection')->name('get-companytitlebyid_forheadoftaxsection');
        Route::post('/acc/headoftaxsection/get-headoftaxationtitlebyid', 'Accounts\FinanceManagement\TaxController@get_headoftaxationtitlebyid_forheadoftaxsection')->name('get-headoftaxationtitlebyid_forheadoftaxsection');
        Route::post('/acc/headoftaxsection/get-typeoftaxationtitlebyid', 'Accounts\FinanceManagement\TaxController@get_typeoftaxationtitlebyid_forheadoftaxsection')->name('get-typeoftaxationtitlebyid_forheadoftaxsection');
        Route::post('/acc/headoftaxsection/check-headoftaxsectiondata', 'Accounts\FinanceManagement\TaxController@checkduplicate_forheadoftaxsection')->name('check-headoftaxsectiondata');

        //TAX SECTION
        Route::get('/acc/taxsection/list', 'Accounts\FinanceManagement\TaxController@taxsectionList')->name('taxsection-list');
        Route::get('/acc/taxsection/create', 'Accounts\FinanceManagement\TaxController@taxsectionCreate')->name('taxsection-create');
        Route::post('/acc/taxsection/store', 'Accounts\FinanceManagement\TaxController@taxsectionStore')->name('taxsection-store');
        Route::get('/acc/taxsection/edit', 'Accounts\FinanceManagement\TaxController@taxsectionEdit')->name('taxsection-edit');
        Route::post('/acc/taxsection/update', 'Accounts\FinanceManagement\TaxController@taxsectionUpdate')->name('taxsection-update');
        Route::post('/acc/taxsection/get-companytitlebyid', 'Accounts\FinanceManagement\TaxController@get_companytitlebyid_fortaxsection')->name('get-companytitlebyid_fortaxsection');
        Route::post('/acc/taxsection/get-headoftaxationtitlebyid', 'Accounts\FinanceManagement\TaxController@get_headoftaxationtitlebyid_fortaxsection')->name('get-headoftaxationtitlebyid_fortaxsection');
        Route::post('/acc/taxsection/get-typeoftaxationtitlebyid', 'Accounts\FinanceManagement\TaxController@get_typeoftaxationtitlebyid_fortaxsection')->name('get-typeoftaxationtitlebyid_fortaxsection');
        Route::post('/acc/taxsection/get-headofsectiontitlebyid', 'Accounts\FinanceManagement\TaxController@get_headofsectiontitlebyid_fortaxsection')->name('get-headofsectiontitlebyid_fortaxsection');
        Route::post('/acc/taxsection/check-taxsectiondata', 'Accounts\FinanceManagement\TaxController@checkduplicate_fortaxsection')->name('check-taxsectiondata');


        //TAX NATURE
        Route::get('/acc/taxnature/list', 'Accounts\FinanceManagement\TaxController@taxnatureList')->name('taxnature-list');
        Route::get('/acc/taxnature/create', 'Accounts\FinanceManagement\TaxController@taxnatureCreate')->name('taxnature-create');
        Route::post('/acc/taxnature/store', 'Accounts\FinanceManagement\TaxController@taxnatureStore')->name('taxnature-store');
        Route::get('/acc/taxnature/edit', 'Accounts\FinanceManagement\TaxController@taxnatureEdit')->name('taxnature-edit');
        Route::post('/acc/taxnature/update', 'Accounts\FinanceManagement\TaxController@taxnatureUpdate')->name('taxnature-update');
        Route::post('/acc/taxnature/get-companytitlebyid', 'Accounts\FinanceManagement\TaxController@get_companytitlebyid_fortaxnature')->name('get-companytitlebyid_fortaxnature');
        Route::post('/acc/taxnature/get-headoftaxationtitlebyid', 'Accounts\FinanceManagement\TaxController@get_headoftaxationtitlebyid_fortaxnature')->name('get-headoftaxationtitlebyid_fortaxnature');
        Route::post('/acc/taxnature/get-typeoftaxationtitlebyid', 'Accounts\FinanceManagement\TaxController@get_typeoftaxationtitlebyid_fortaxnature')->name('get-typeoftaxationtitlebyid_fortaxnature');
        Route::post('/acc/taxnature/check-taxnaturedata', 'Accounts\FinanceManagement\TaxController@checkduplicate_fortaxnature')->name('check-taxnaturedata');


        //TAX PAYER STATUS
        Route::get('/acc/taxpayerstatus/list', 'Accounts\FinanceManagement\TaxController@taxpayerstatusList')->name('taxpayerstatus-list');
        Route::get('/acc/taxpayerstatus/create', 'Accounts\FinanceManagement\TaxController@taxpayerstatusCreate')->name('taxpayerstatus-create');
        Route::post('/acc/taxpayerstatus/store', 'Accounts\FinanceManagement\TaxController@taxpayerstatusStore')->name('taxpayerstatus-store');
        Route::get('/acc/taxpayerstatus/edit', 'Accounts\FinanceManagement\TaxController@taxpayerstatusEdit')->name('taxpayerstatus-edit');
        Route::post('/acc/taxpayerstatus/update', 'Accounts\FinanceManagement\TaxController@taxpayerstatusUpdate')->name('taxpayerstatus-update');
        Route::post('/acc/taxpayerstatus/get-companytitlebyid', 'Accounts\FinanceManagement\TaxController@get_companytitlebyid_fortaxpayerstatus')->name('get-companytitlebyid_fortaxpayerstatus');
        Route::post('/acc/taxpayerstatus/get-headoftaxationtitlebyid', 'Accounts\FinanceManagement\TaxController@get_headoftaxationtitlebyid_fortaxpayerstatus')->name('get-headoftaxationtitlebyid_fortaxpayerstatus');
        Route::post('/acc/taxpayerstatus/check-taxpayerstatusdata', 'Accounts\FinanceManagement\TaxController@checkduplicate_fortaxpayerstatus')->name('check-taxpayerstatusdata');


        //WITHHOLDING TAX RATE
        Route::get('/acc/withholdingtaxrate/create', 'Accounts\FinanceManagement\TaxController@withholdingtaxrateCreate')->name('withholdingtaxrate-create');
        Route::get('/acc/withholdingtaxrate/inner/{id}', 'Accounts\FinanceManagement\TaxController@withholdingtaxrateInner')->name('withholdingtaxrate-inner');
        // Route::get('/acc/withholdingtaxrate/append-row', 'Accounts\FinanceManagement\TaxController@withholdingtaxrate_appendrow')->name('append-row-withholdingtaxrate');
        Route::post('/acc/withholdingtaxrate/submit', 'Accounts\FinanceManagement\TaxController@submitwithholdingtaxrate')->name('submit-wtr');
        Route::post('withholdingtaxrate/status/', 'Accounts\FinanceManagement\TaxController@changeWTRStatus')->name('withholdingtaxrate.status');
        Route::get('/withholdingtaxrate/pdf/{id}', 'Accounts\FinanceManagement\TaxController@withholdingtaxratePdf')->name('withholdingtaxrate.pdf');


        //ASSIGN WITHHOLDING TAX RATE TO SUD GL ACCOUNT
        Route::get('/acc/assignwithholdingtaxratetosubglacc/create', 'Accounts\FinanceManagement\TaxController@assignwithholdingtaxratetosubglaccCreate')->name('assignwithholdingtaxratetosubglacc-create');
        Route::post('/acc/assignwithholdingtaxratetosubglacc/submit', 'Accounts\FinanceManagement\TaxController@submitassignwithholdingtaxratetosubglacc')->name('submit-assign_wtr_to_subglacc');
        Route::get('/acc/assignwithholdingtaxratetosubglacc/inner/{id}', 'Accounts\FinanceManagement\TaxController@assignwithholdingtaxratetosubglaccInner')->name('assignwithholdingtaxratetosubglacc-inner');
        Route::post('assignwithholdingtaxratetosubglacc/status/', 'Accounts\FinanceManagement\TaxController@changeassignWTRtoSubglaccStatus')->name('assignwithholdingtaxratetosubglacc-status');
        Route::get('/assignwithholdingtaxratetosubglacc/pdf/{id}', 'Accounts\FinanceManagement\TaxController@assignwithholdingtaxratetosubglaccPdf')->name('pdf-assignwithholdingtaxratetosubglacc');


        //ORIC CHANGE HIERARCHY LEVEL
        Route::get('/oric/emp/level/form', 'Oric\OricHierarchyController@oricEmpLevelForm')->name('oric-emp-level-form');
        Route::post('/oric/emp/level/update', 'Oric\OricHierarchyController@oricEmpLevelUpdate')->name('oric-emp-level-update');


        //AJAX ORIC ROW ADD CREATE
        Route::post('/oric/add/emp/hierarchy/row', 'Oric\OricHierarchyController@oricHierarchyAddEmpHierarchyRow')->name('oric-add-emp-hierarchy-row');


        //*********************FRC********************
        Route::get('/frc/new/submission', 'Oric\frc\FrcController@frcSubmission')->name('frc-submission');
        Route::post('/frc/new/submission/post', 'Oric\frc\FrcController@frcNewSubmissionPost')->name('frc-new-submission-post');
        Route::get('/frc/submission/list', 'Oric\frc\FrcController@frcNewSubmissionList')->name('frc-submission-details');

        //EDIT FORM
        Route::get('/frc/edit/{id}', 'Oric\frc\FrcController@oricEditForm')->name('frc-edit-from');
        Route::post('/frc/edit/post', 'Oric\frc\FrcController@oricEditFormPost')->name('frc-edit-from-post');

        //APPROVAL
        Route::get('/frc/approval', 'Oric\frc\FrcController@frcApproval')->name('frc-approval');
        Route::post('/frc/approval/status/update', 'Oric\frc\FrcController@frcApprovalStatusUpdate')->name('frc-approval-status-update');
        //*********************FRC END*************
        // });


        /*academia routes goes here*/
        // Route::group(['middleware' => ['permission:Academia-list']], function () {

        //ACL campus
        Route::get('/campus/defination/list', [\App\Http\Controllers\Academia\Campuses\CampusDefinationController::class, 'index'])->name('campus.defination-list');
        Route::get('/campus/defination/create', [\App\Http\Controllers\Academia\Campuses\CampusDefinationController::class, 'create'])->name('campus.defination.create');
        Route::post('/campus/defination/store', [\App\Http\Controllers\Academia\Campuses\CampusDefinationController::class, 'store'])->name('campus.defination.store');
        Route::get('/campus/defination/edit/{id}', [\App\Http\Controllers\Academia\Campuses\CampusDefinationController::class, 'edit'])->name('campus.defination.edit');
        Route::match(['put', 'patch'], '/campus/defination/{campus_defination}', 'CampusDefinationController@update')->name('campus.defination.update');
        Route::get('/campus/access_to_users/list', [\App\Http\Controllers\Academia\Campuses\CampusAccessToUsersController::class, 'index'])->name('campus.access_to_users-list');
        Route::get('/campus/access_to_users/create', [\App\Http\Controllers\Academia\Campuses\CampusAccessToUsersController::class, 'create'])->name('campus.access_to_users.create');


        /*Ajax*/
        Route::get('/campus/access_to_users/getUserPermissions', [\App\Http\Controllers\Academia\Campuses\CampusAccessToUsersController::class, 'getUserPermissions'])->name('assign.campus.to.user.getUserPermissions');
        Route::post('/campus/access_to_users/assignPermissionsToUser', [\App\Http\Controllers\Academia\Campuses\CampusAccessToUsersController::class, 'assignPermissionsToUser'])->name('assign.campus.to.user.assignPermissionsToUser');
        Route::post('/campus/access_to_users/store', [\App\Http\Controllers\Academia\Campuses\CampusAccessToUsersController::class, 'store'])->name('assign.campus.to.user.store');
        //ACL campus


        //ACL faculities
        Route::get('/faculities/list', [\App\Http\Controllers\Academia\Faculities\FaculitiesController::class, 'index'])->name('faculities-list');
        Route::get('/faculties/create', [\App\Http\Controllers\Academia\Faculities\FaculitiesController::class, 'create'])->name('faculties.create');
        Route::post('/faculties/store', [\App\Http\Controllers\Academia\Faculities\FaculitiesController::class, 'store'])->name('faculties.store');
        Route::get('/faculties/edit/{id}', [\App\Http\Controllers\Academia\Faculities\FaculitiesController::class, 'edit'])->name('faculties.edit');
        Route::match(['put', 'patch'], '/faculties/{faculties}', [\App\Http\Controllers\Academia\Faculities\FaculitiesController::class, 'update'])->name('faculties.update');

        Route::get('/faculities/access_to_users/list', [\App\Http\Controllers\Academia\Faculities\FaculitiesAccessToUsersController::class, 'index'])->name('faculities.access_to_users-list');
        Route::get('/faculities/access_to_users/create', [\App\Http\Controllers\Academia\Faculities\FaculitiesAccessToUsersController::class, 'create'])->name('faculities.access_to_users.create');


        /*Ajax*/
        Route::get('/faculities/access_to_users/getUserPermissions', [\App\Http\Controllers\Academia\Faculities\FaculitiesAccessToUsersController::class, 'getUserPermissions'])->name('assign.faculities.to.user.getUserPermissions');
        Route::post('/faculities/access_to_users/assignPermissionsToUser', [\App\Http\Controllers\Academia\Faculities\FaculitiesAccessToUsersController::class, 'assignPermissionsToUser'])->name('assign.faculities.to.user.assignPermissionsToUser');
        Route::post('/faculities/access_to_users/store', [\App\Http\Controllers\Academia\Faculities\FaculitiesAccessToUsersController::class, 'store'])->name('assign.faculities.to.user.store');


        //ACL faculities
        Route::get('/program/access/project', [ProgramAccessToProjectController::class, 'index'])->name('programaccess.index');
        Route::post('/programs/getProgramsByProject', [ProgramAccessToProjectController::class, 'getProgramsByProject'])->name('getProgramsByProject');
        Route::post('/programs/getProgramByFaculty', [ProgramAccessToProjectController::class, 'getProgramByFaculty'])->name('get-programs-by-faculty');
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
        Route::get('tot/add/this/year', [Dashboard::class, 'totAddThisYear'])->name('tot_add_this_year');
        Route::get('/faculty/wise/admissions', [Dashboard::class, 'faculty_wise_admissions'])->name('faculty-wise-admissions');


        // Global function for dropdown
        Route::get('/fetch/assigned/project', [ACLController::class, 'getProjects'])->name('fetch-assigned-project');
        Route::get('/fetch/assigned/faculties', [ACLController::class, 'getFaculties'])->name('fetch-assigned-faculties');
        Route::get('/fetch/assigned/programs', [ACLController::class, 'getPrograms'])->name('fetch-assigned-programs');

        //        Route::get('/oric/approval/reporting', 'Oric\OricdataController@oricReporting')->name('oric-reporting');
        //Acl Check

        Route::get('/Acl/Check', [ACLCheckController::class, 'index'])->name('acl-check');


        //ACL Semester
        Route::get('/semester/list', [SemesterController::class, 'index'])->name('semester-list');
        Route::get('/semester/create', [SemesterController::class, 'create'])->name('semester-create');
        Route::post('/semester/store', [SemesterController::class, 'store'])->name('semester-store');
        Route::get('/semester/edit/{id}', [SemesterController::class, 'edit'])->name('semester-edit');
        Route::post('/semester/update/{id}', [SemesterController::class, 'update'])->name('semester-update');


        //ACL Programs
        Route::get('/programs/list', [ProgramController::class, 'index'])->name('program-list');
        Route::get('/program/create', [ProgramController::class, 'create'])->name('program-create');
        Route::post('/program/store', [ProgramController::class, 'store'])->name('program-store');
        Route::get('/program/delete/{id}', [ProgramController::class, 'delete'])->name('program-delete');
        Route::get('/program/edit/{id}', [ProgramController::class, 'edit'])->name('program-edit');
        Route::post('/program/update/{id}', [ProgramController::class, 'update'])->name('program-update');


        //ACL Programs Semester
        Route::get('/semester/access/programs', [SemesterController::class, 'semesterAccessProgram'])->name('program-access-program');
        Route::post('/semester/access/AssignedAndNotSemester/', [SemesterController::class, 'AssignedAndNotSemester'])->name('AssignedAndNotSemester');
        Route::post('/semester/access/assign', [SemesterController::class, 'assignProgramSemester'])->name('assignProgramSemester');
        Route::post('/semester/access/delete', [SemesterController::class, 'deleteProgramSemester'])->name('deleteProgramSemester');
        Route::post('/semester/get/program', [SemesterController::class, 'getmprg'])->name('get-semester-program');

        //Program Eligiblity Criteria

        Route::get('program/eligibility/criteria', [ProgramEligibilityCriteriaController::class, 'ProgramEligibilityCriteria'])->name('program-eligibility-criteria');
        //    Route::get('program/eligibility/fetchSubAndQal', [ProgramEligibilityCriteriaController::class,'fetchSubAndQal'])->name('fetchSubAndQal');
        Route::post('get/program/eligibility/criteria', [ProgramEligibilityCriteriaController::class, 'getEligibilityCriteria'])->name('getEligibilityCriteria');
        Route::post('delete/program/eligibility/criteria', [ProgramEligibilityCriteriaController::class, 'delete'])->name('deleteEligibilityCriteria');
        Route::post('update/program/eligibility/criteria', [ProgramEligibilityCriteriaController::class, 'update'])->name('updateEligibilityCriteria');

        //Acl Batch


        // Batches Definition
        Route::get('/batch/definition/list', [BatchDefinitionController::class, 'index'])->name('batch-definition-list');
        Route::get('/batch/definition/create', [BatchDefinitionController::class, 'create'])->name('batch-definition-create');
        Route::post('/batch/definition/store', [BatchDefinitionController::class, 'store'])->name('batch-definition-store');
        Route::get('/batch/definition/edit', [BatchDefinitionController::class, 'edit'])->name('batch-definition-edit');
        Route::post('/update/batch/grade', [BatchDefinitionController::class, 'updateBatchFrade'])->name('update-batch-grade');
        Route::post('/add/batch/grade', [BatchDefinitionController::class, 'addBatchGrade'])->name('add-batch-grade');
        Route::post('/update/class/code', [BatchDefinitionController::class, 'updateClassCode'])->name('update-class-code');
        Route::get('/delete/batch/grade/criteria', [BatchDefinitionController::class, 'deleteGradeCriteria'])->name('delete-batch-grade-criteria');
        Route::post('/delete/update/grade/criteria', [BatchDefinitionController::class, 'deleteUpdatedSelected'])->name('delete-uadate-grade-criteria');
        Route::post('/add/new/grade/criteria', [BatchDefinitionController::class, 'addNewGadeCriteria'])->name('add-new-grade-criteria');
        Route::post('/refresh/batch/courses/criteria', [BatchDefinitionController::class, 'refreshCourses'])->name('refresh-batch-courses');
        Route::post('/refresh/batch/grade/criteria', [BatchDefinitionController::class, 'refreshGradeCriteria'])->name('refresh-grade-criteria');

        Route::post('/get/dept/list', [BatchDefinitionController::class, 'getDpt'])->name('getDptList');
        Route::post('/get/program/list', [BatchDefinitionController::class, 'getPrgList'])->name('getPrgList');
        Route::post('/get/semester/list', [BatchDefinitionController::class, 'getSemList'])->name('getSemList');
        Route::post('/get/classCode/list', [BatchDefinitionController::class, 'getClassCode'])->name('getClassCode');


        // Batches Course Plan
        Route::get('/batch/course/plan', [BatchCoursePlanController::class, 'index'])->name('batch-course-plan');
        Route::post('/batch/class/code/grade/criteria/store/', [BatchCoursePlanController::class, 'store_data'])->name('batch-grade-store');
        Route::post('/batch/course/plan/store', [BatchCoursePlanController::class, 'store'])->name('batch-course-plan-store');
        Route::post('/delete/batch/assigned/course', [BatchCoursePlanController::class, 'dltBatchAssignedCourse'])->name('delAssinedCourse');


        // Batches Class Codes Grade Criteria
        Route::get('/batch/class/code/grade/criteria', [BatchesClassCodeGradeController::class, 'index'])->name('batch-grade-index');
        Route::get('/batch/class/code/grade/criteria/edit/{id}', [BatchesClassCodeGradeController::class, 'edit'])->name('batch-grade-edit');
        Route::post('/batch/class/code/grade/criteria/update/{id}', [BatchesClassCodeGradeController::class, 'update'])->name('batch-grade-update');


        //Batch Promotions
        Route::get('/batch/promotion', [BatchPromotionsController::class, 'index'])->name('batch-promotion');
        Route::post('/batch/promotion/faculty', [BatchPromotionsController::class, 'getProFaculty'])->name('batchpromotion-faculty');
        Route::post('update/semester/batch/promotion', [BatchPromotionsController::class, 'updateSemester'])->name('updateSemester');
        Route::post('update/class/status/batch/promotion', [BatchPromotionsController::class, 'updateClassStatus'])->name('updateClassStatus');


        //ACL Departments
        Route::get('/departments/list', [\App\Http\Controllers\Academia\Departments\DepartmentsController::class, 'index'])->name('departments-list');
        Route::get('/departments/create', [\App\Http\Controllers\Academia\Departments\DepartmentsController::class, 'create'])->name('departments.create');
        Route::post('/departments/store', [\App\Http\Controllers\Academia\Departments\DepartmentsController::class, 'store'])->name('departments.store');
        Route::get('/departments/edit/{id}', [\App\Http\Controllers\Academia\Departments\DepartmentsController::class, 'edit'])->name('departments.edit');
        Route::match(['put', 'patch'], '/departments/{departments}', [\App\Http\Controllers\Academia\Departments\DepartmentsController::class, 'update'])->name('departments.update');
        Route::get('/departments/access_to_users/list', [\App\Http\Controllers\Academia\Departments\DepartmentsAccessToUsersController::class, 'index'])->name('departments.access_to_users-list');
        Route::get('/departments/access_to_users/create', [\App\Http\Controllers\Academia\Departments\DepartmentsAccessToUsersController::class, 'create'])->name('departments.access_to_users.create');


        /*ajax*/
        Route::post('/acl/faculty/getInstitute', [\App\Http\Controllers\Academia\Faculities\FaculitiesController::class, 'getInstitute'])->name('acl.faculty.getInstitute');

        Route::get('/departments/access_to_users/getUserPermissions', [\App\Http\Controllers\Academia\Departments\DepartmentsAccessToUsersController::class, 'getUserPermissions'])->name('assign.departments.to.user.getUserPermissions');
        Route::post('/departments/access_to_users/assignPermissionsToUser', [\App\Http\Controllers\Academia\Departments\DepartmentsAccessToUsersController::class, 'assignPermissionsToUser'])->name('assign.departments.to.user.assignPermissionsToUser');
        Route::post('/departments/access_to_users/store', [\App\Http\Controllers\Academia\Departments\DepartmentsAccessToUsersController::class, 'store'])->name('assign.departments.to.user.store');

        //ACL Departments


        //ACL faculty Institutes
        Route::get('/institute/list', [\App\Http\Controllers\Academia\Faculities\FacultyInstitutesController::class, 'index'])->name('institute-list');
        Route::get('/institute/create', [\App\Http\Controllers\Academia\Faculities\FacultyInstitutesController::class, 'create'])->name('institute.create');
        Route::post('/institute/store', [\App\Http\Controllers\Academia\Faculities\FacultyInstitutesController::class, 'store'])->name('institute.store');
        Route::get('/institute/edit/{id}', [\App\Http\Controllers\Academia\Faculities\FacultyInstitutesController::class, 'edit'])->name('institute.edit');
        Route::match(['put', 'patch'], '/institute/{institute}', [\App\Http\Controllers\Academia\Faculities\FacultyInstitutesController::class, 'update'])->name('institute.update');

        //ACL faculty Institutes
        // });

        // Route::group(['middleware' => ['permission:QEC-list']], function () {


        // Faculty Course Review
        Route::get('/faculty/course/review', 'Qec\QecController@faculty_course_review')->name('faculty-course-review');
        Route::get('/faculty/course/review/form/{offer_id}/{offer_no}/{course_id}/{course_title}', 'Qec\QecController@faculty_course_review_form')->name('faculty-course-review-form');
        Route::post('/faculty/course/review/form/store', 'Qec\QecController@faculty_course_review_store')->name('faculty-course-review-store');
        Route::get('/faculty/course/review/view/{offer_id}/{offer_no}/{course_id}/{course_title}', 'Qec\QecController@faculty_course_review_view')->name('faculty-course-review-view');
        Route::post('/faculty/course/review/form/update', 'Qec\QecController@faculty_course_review_update')->name('faculty-course-review-update');
        Route::get('/faculty/course/review/print/view/{project}/{faculty}/{offer_no}/{offer_id}', 'Qec\QecController@faculty_course_review_print')->name('faculty-course-review-print');


        //QEC PROGRESS REVIEW
        Route::get('/list/progress/review', 'Qec\QecController@listProgressReview')->name('list-progress-review');
        Route::get('/add/review', 'Qec\QecController@addReview')->name('add-review');
        Route::post('/save/review', 'Qec\QecController@saveReview')->name('save-review');
        Route::get('/edit/review/{id}', 'Qec\QecController@editReview')->name('edit-review');
        Route::post('/update/review', 'Qec\QecController@updateReview')->name('update-review');

        // ***Progress Review Report***


        // Project Wise Report
        Route::get('/progress/review/report', 'Qec\QecController@progress_review_report')->name('progress-review-report');


        // Faculty Wise Report
        Route::get('/progress/review/faculty/report', 'Qec\QecController@progress_review_faculty_report')->name('progress-review-faculty-report');


        //QEC COURSE EVALUATION PARAMETERS
        Route::get('/course/evaluation/parameters', 'Qec\QecController@courseEvaluationParameters')->name('course-evaluation-parameters');
        Route::get('/add/course/evaluation/parameters', 'Qec\QecController@addCourseEvaluationParameters')->name('add-course-evaluation-parameters');
        Route::post('/save/course/evaluation/parameters', 'Qec\QecController@saveCourseEvaluationParameters')->name('save-course-evaluation-parameters');

        Route::get('/edit/course/evaluation/parameters/{rowid}', 'Qec\QecController@editCourseEvaluationParameters')->name('edit-course-evaluation-parameters');
        Route::post('/update/course/evaluation/parameters', 'Qec\QecController@updateCourseEvaluationParameters')->name('update-course-evaluation-parameters');

        Route::get('/teacher/evaluation/parameters', 'Qec\QecController@teacherEvaluationParameters')->name('teacher-evaluation-parameters');
        Route::get('/edit/teacher/evaluation/parameters/{rowid}', 'Qec\QecController@editTeacherEvaluationParameters')->name('edit-teacher-evaluation-parameters');
        Route::post('/update/teacher/evaluation/parameters', 'Qec\QecController@updateTeacherEvaluationParameters')->name('update-teacher-evaluation-parameters');

        Route::get('/add/teacher/evaluation/parameters', 'Qec\QecController@addTeacherEvaluationParameters')->name('add-teacher-evaluation-parameters');
        Route::post('/save/teacher/evaluation/parameters', 'Qec\QecController@saveTeacherEvaluationParameters')->name('save-teacher-evaluation-parameters');


        //Cumulative Teacher Evaluation
        Route::get('/teacher/evaluation/cumulative/report', 'Qec\QecController@cumulativeTeacherEvaluationParameters')->name('teacher-evaluation-parameters-cumulative');
        Route::post('/teacher/evaluation/cumulative/report/post', 'Qec\QecController@cumulativeTeacherEvaluationParametersPost')->name('teacher-evaluation-parameters-cumulative-post');


        //cumulative student evaluation
        Route::get('/student/evaluation/cumulative/report', 'Qec\QecController@cumulativeStudentEvaluationParameters')->name('student-evaluation-parameters-cumulative');
        Route::post('/student/evaluation/cumulative/report/post', 'Qec\QecController@cumulativeStudentEvaluationParametersPost')->name('student-evaluation-parameters-cumulative-post');
        Route::get('/student/evaluation/status', 'Qec\QecController@studentEvaluationStatus')->name('student-evaluation-status');
        Route::post('/student/evaluation/status/check', 'Qec\QecController@studentEvaluationStatusCheck')->name('student-evaluation-status-check');
        Route::get('/student/evaluation/report', 'Qec\QecController@studentEvaluationReport')->name('student-evaluation-report');
        Route::post('/student/evaluation/report/check', 'Qec\QecController@studentEvaluationReportCheck')->name('student-evaluation-report-check');


        //OLD Evaluation Reports
        Route::get('/evaluation/report', 'Qec\QecController@oldCMSEvaluationReport')->name('old-cms-evaluation-report');
        Route::post('/evaluation/report/programAjax', 'Qec\QecController@oldCMSEvaluationProgramAjax')->name('old-cms-evaluation-programAjax');
        Route::get('/evaluation/report/program/statistics/{project_id}/{faculty_id}/{offer_type}/{prog}', 'Qec\QecController@oldCMSEvaluationProgramStatistics')->name('old-cms-evaluation-program-statistics');

        Route::get('/student/scroll', 'Examination\ExaminationController@studentScroll')->name('student-scroll');
        Route::post('/student/scroll/save', 'Examination\ExaminationController@studentScrollSave')->name('student-scroll-save');

        Route::post('/student/evaluation/program/check', 'Qec\QecController@studentEvaluationProgramCheck')->name('student-evaluation-program-check');
        Route::get('/student/evaluation/ce/download/{offer_no}/{reg_std}/{offer_type}/{project}/{faculty}/{program}', 'Qec\QecController@studentEvaluationCeDownload')->name('student-evaluation-ce-download');
        Route::get('/student/evaluation/te/download/{offer_no}/{reg_std}/{offer_type}/{project}/{faculty}/{program}', 'Qec\QecController@studentEvaluationTeDownload')->name('student-evaluation-te-download');

        Route::get('/teacher/evaluation/report/program/statistics/{project_id}/{faculty_id}/{offer_type}/{prog}', 'Qec\QecController@oldCMSTeacherEvaluationProgramStatistics')->name('old-cms-teacher-evaluation-program-statistics');
        Route::get('/teacher/evaluation/report/student/statistics/{project_id}/{faculty_id}/{offer_type}/{prog}', 'Qec\QecController@oldCMSTeacherEvaluationStudentStatistics')->name('old-cms-teacher-evaluation-student-statistics');
        Route::get('/alumini/survey/report/{project_id}/{faculty_id}/{offer_type}/{prog}', 'Qec\QecController@oldCMSAluminiSurveyReport')->name('old-cms-alumini-survey-report');
        Route::get('/student/eva/graph/{project_id}/{faculty_id}/{offer_type}/{prog}', 'Qec\QecController@oldCMSStudentEvaGraph')->name('old-cms-student-eva-graph');
        Route::get('/student/alumni/parameters', 'Qec\QecController@studentAlumniParameters')->name('student-alumni-parameters');
        Route::get('/add/student/alumni/parameters', 'Qec\QecController@addStudentAlumniParameters')->name('add-student-alumni-parameters');
        Route::post('/save/student/alumni/parameters', 'Qec\QecController@saveStudentAlumniParameters')->name('save-student-alumni-parameters');
        Route::get('/edit/student/alumni/parameters/{rowid}', 'Qec\QecController@editStudentAlumniParameters')->name('edit-student-alumni-parameters');
        Route::post('/update/student/alumni/parameters', 'Qec\QecController@updateStudentAlumniParameters')->name('update-student-alumni-parameters');
        Route::get('/student/alumni/parameters/report', 'Qec\QecController@studentAlumniParametersReport')->name('student-alumni-parameters-report');
        Route::post('/student/alumni/parameters/report/ajax', 'Qec\QecController@studentAlumniParametersReportAjax')->name('student-alumni-parameters-report-ajax');
        Route::get('/graduating/survey/parameters', 'Qec\QecController@graduatingSurveyParameters')->name('graduating-survey-parameters');
        Route::get('/add/graduating/survey/parameters', 'Qec\QecController@addGraduatingSurveyParameters')->name('add-graduating-survey-parameters');
        Route::post('/save/graduating/survey/parameters', 'Qec\QecController@saveGraduatingSurveyParameters')->name('save-graduating-survey-parameters');
        Route::get('/edit/graduating/survey/parameters/{rowid}', 'Qec\QecController@editGraduatingSurveyParameters')->name('edit-graduating-survey-parameters');
        Route::post('/update/graduating/survey/parameters', 'Qec\QecController@updateGraduatingSurveyParameters')->name('update-graduating-survey-parameters');
        Route::get('/graduating/survey/parameters/report', 'Qec\QecController@graduatingSurveyParametersReport')->name('graduating-survey-parameters-report');
        Route::post('/graduating/survey/parameters/report/ajax', 'Qec\QecController@graduatingSurveyParametersReportAjax')->name('graduating-survey-parameters-report-ajax');
        Route::get('/graduating/survey/parameters/report/download/{sId}', 'Qec\QecController@graduatingSurveyParametersReportDownload')->name('graduating-survey-parameters-report-download');
        Route::post('/faculty/course/review/report/program', 'Qec\QecController@facultyCourseReviewReportProgram')->name('faculty-course-review-program');
        Route::get('/faculty/course/review/report', 'Qec\QecController@facultyCourseReviewReport')->name('faculty-course-review-report');
        Route::post('/faculty/course/review/report/ajax', 'Qec\QecController@facultyCourseReviewReportAjax')->name('faculty-course-review-report-ajax');
        Route::get('/faculty/course/review/report/download/{project}/{offer_no}/{offer_id}', 'Qec\QecController@facultyCourseReviewReportDownload')->name('faculty-course-review-report-download');
        Route::get('/faculty/survey/parameters', 'Qec\QecController@facultySurveyParameters')->name('faculty-survey-parameters');
        Route::get('/add/faculty/survey/parameters', 'Qec\QecController@addFacultySurveyParameters')->name('add-faculty-survey-parameters');
        Route::post('/save/faculty/survey/parameters', 'Qec\QecController@saveFacultySurveyParameters')->name('save-faculty-survey-parameters');
        Route::get('/edit/faculty/survey/parameters/{rowid}', 'Qec\QecController@editFacultySurveyParameters')->name('edit-faculty-survey-parameters');
        Route::post('/update/faculty/survey/parameters', 'Qec\QecController@updateFacultySurveyParameters')->name('update-faculty-survey-parameters');
        Route::get('/faculty/survey/report', 'Qec\QecController@facultySurveyReport')->name('faculty-survey-report');
        Route::post('/faculty/survey/report/ajax', 'Qec\QecController@facultySurveyReportAjax')->name('faculty-survey-report-ajax');
        Route::get('/faculty/survey/report/download/{project}/{year}/{emp_id}', 'Qec\QecController@facultySurveyReportDownload')->name('faculty-survey-report-download');
        Route::any('/ce/te/report', 'Qec\QecController@ctTeReport')->name('ce-te-report');
        Route::post('/ce/te/report/post', 'Qec\QecController@ctTeReportPost')->name('ce-te-report-post');

        // ***Progress Review Report***


        // Project Wise Report
        Route::get('/progress/review/report', 'Qec\QecController@progress_review_report')->name('progress-review-report');


        // Faculty Wise Report
        Route::get('/progress/review/faculty/report', 'Qec\QecController@progress_review_faculty_report')->name('progress-review-faculty-report');
        // });


        //PAYSLIP
        Route::get('/emp/payslip', 'PayslipController@empPayslip')->name('emp-payslip');
        Route::post('/emp/payslip/view', 'PayslipController@empPayslipView')->name('emp-payslip-view');
        Route::get('/EditPayrollTransaction/{month}', 'PayslipController@EditPayrollTransaction')->name('EditPayrollTransaction');
        Route::get('/PayrollHistroyToTransaction/{month}', 'PayslipController@payrollHistorytoTransaction')->name('payrollHistorytoTransaction');
        Route::get('/PayrollJV', 'PayslipController@PayrollJV')->name('PayrollJV');
        Route::get('/EditPayrollJV', 'PayslipController@EditPayrollJV')->name('EditPayrollJV');
        Route::post('/import-excel', 'PayslipController@importexcelcnic');


        // Route::group(['middleware' => ['permission:Scheduling-list']], function () {
        Route::get('/credit/hours/limit', 'Scheduling\ScheduleController@creditHoursLimit')->name('credit-hours-limit');
        Route::post('/save/credit/hours/limit', 'Scheduling\ScheduleController@saveCreditHoursLimit')->name('save-credit-hours-limit');
        Route::get('course/credit/hours/limit', 'Scheduling\ScheduleController@courseCreditHoursLimit')->name('course-credit-hours-limit');
        Route::get('save/course/credit/hours/limit', 'Scheduling\ScheduleController@saveCourseCreditHoursLimit')->name('save-course-credit-hours-limit');
        Route::get('update/course/credit/hours/limit', 'Scheduling\ScheduleController@updateCourseCreditHoursLimit')->name('update-course-credit-hours-limit');
        Route::get('delete/course/credit/hours/limit', 'Scheduling\ScheduleController@deleteCourseCreditHoursLimit')->name('delete-course-credit-hours-limit');


        //Ajax Request
        Route::get('get/programs/for/cr_limit', 'Scheduling\ScheduleController@getPrograms')->name('get-programs-credit-hours');
        Route::get('get/programs/semesters/for/cr_limit', 'Scheduling\ScheduleController@getProgramSemester')->name('get-programs-semesters-credit-hours');
        Route::get('get/all/semesters', 'Scheduling\ScheduleController@getAllSemesters')->name('get-all-semesters');

        Route::get('/balance/limit', 'Scheduling\ScheduleController@balanceLimit')->name('balance-limit');
        Route::post('/save/balance/limit', 'Scheduling\ScheduleController@saveBalanceLimit')->name('save-balance-limit');

        Route::get('/cgpa/limit', 'Scheduling\ScheduleController@cgpaLimit')->name('cgpa-limit');
        Route::post('/save/cgpa/limit', 'Scheduling\ScheduleController@saveCgpaLimit')->name('save-cgpa-limit');

        Route::get('/upcoming/courses', 'Scheduling\ScheduleController@upcomingCourses')->name('upcoming-courses');
        Route::post('/upcoming/courses/program', 'Scheduling\ScheduleController@upcomingCoursesProgram')->name('upcoming-courses-program');
        Route::post('/save/upcoming/courses/program', 'Scheduling\ScheduleController@saveUpcomingCoursesProgram')->name('save-upcoming-courses-program');

        Route::get('/offering/courses', 'Scheduling\ScheduleController@offeringCourses')->name('offering-courses');
        Route::get('/get/offered/courses', 'Scheduling\ScheduleController@getOfferedCoursees')->name('get-offered-courses');
        Route::post('/offering/courses/dept', 'Scheduling\ScheduleController@offeringCoursesDept')->name('offering-courses-dept');
        Route::post('/save/offering/courses', 'Scheduling\ScheduleController@saveOfferingCourses')->name('save-offering-courses');

        Route::get('/offer/new/program', 'Scheduling\ScheduleController@offerNewProgram')->name('offer-new-program');
        Route::post('/offer/program', 'Scheduling\ScheduleController@offerProgram')->name('offer-program');
        Route::post('/save/offer/program', 'Scheduling\ScheduleController@saveOfferProgram')->name('save-offer-program');

        Route::get('/edit/offer/program/{id}', 'Scheduling\ScheduleController@editOfferProgram')->name('edit-offer-program');
        Route::get('delete/offered/courses/offerid/{id}', 'Scheduling\ScheduleController@deleteOfferProgram')->name('delete-offer-program');
        Route::post('/update/offer/program', 'Scheduling\ScheduleController@updateOfferProgram')->name('update-offer-program');

        Route::get('/offered/program/statistics', 'Scheduling\ScheduleController@offeredProgramStatistics')->name('offered-program-statistics');
        Route::get('/offered/program/statistics/auto/reg/course', 'Scheduling\ScheduleController@auto_register_courses')->name('offered-auto-register-courses');
        Route::post('/delete-selected-course', 'Scheduling\ScheduleController@deleteSelected')->name('delete-selected-course');
        Route::post('/exam/emp/hierarchy/create', 'Scheduling\ScheduleController@examEmpHierarchyCreate')->name('exam-emp-hierarchy-create');

        Route::post('/get/course/by/semester', 'Scheduling\ScheduleController@getCourseBysemester')->name('get-course-by-semester');
        Route::post('/add/batch/courses', 'Scheduling\ScheduleController@addBatchcourses')->name('add-batch-courses');
        Route::post('/add/whole/semester/courses', 'Scheduling\ScheduleController@addWholeSemesterCourses')->name('add-whole-semester-courses');
        Route::post('/std/in/courses', 'Scheduling\ScheduleController@studentInCourses')->name('std-in-courses');
        Route::post('/update/offered/program/statistics', 'Scheduling\ScheduleController@updateOfferedProgramStatistics')->name('update-offered-program-statistics');

        Route::get('/batch/course/add/{project_id}/{program_id}/{offer_id}', 'Scheduling\ScheduleController@batch_course_add')->name('batch-course-add');

        Route::get('/find/offered/courses', 'Scheduling\ScheduleController@findOfferedCourses')->name('find-offered-courses');
        Route::post('/search/offered/courses', 'Scheduling\ScheduleController@searchOfferedCourses')->name('search-offered-courses');

        Route::any('/find/clash/in/offer_no', 'Scheduling\ScheduleController@findClashInOfferNo')->name('find-clash-in-offer-no');

        Route::any('/schedule/makeup/class', 'Scheduling\ScheduleController@scheduleMakeupClass')->name('schedule-makeup-class');
        Route::post('/add/makeup/class', 'Scheduling\ScheduleController@addMakeupClass')->name('add-makeup-class');

        Route::get('/print/monitoring/sheet', 'Scheduling\ScheduleController@printMonitoringSheet')->name('print-monitoring-sheet');
        Route::post('/show/monitoring/sheet', 'Scheduling\ScheduleController@showMonitoringSheet')->name('show-monitoring-sheet');
        Route::get('/print/monitoring/sheet/pdf-report/{teacher}/{project}/{offer_type}/{day}/{time}/{type}/{faculty}/{room}', 'Scheduling\ScheduleController@printReportPdfMonitoringSheet')->name('print-monitoring-sheet-report-pdf');

        Route::get('/print/report/monitoring/sheet/{offer_no}/{course_id}/{offer_type}/{day}/{time}', 'Examination\OnlinePaper\StudentExamController@printMonitoringSheetReport')->name('print-monitoring-sheet-report');

        Route::get('/save/monitoring/sheet', 'Scheduling\ScheduleController@saveMonitoringSheet')->name('save-monitoring-sheet');
        Route::post('/show/saved/monitoring/sheet', 'Scheduling\ScheduleController@showSavedMonitoringSheet')->name('show-saved-monitoring-sheet');

        Route::get('/teacher/monitoring/sheet', 'Scheduling\ScheduleController@teacherMonitoringSheet')->name('teacher-monitoring-sheet');
        Route::post('/show/teacher/monitoring/sheet', 'Scheduling\ScheduleController@showTeacherMonitoringSheet')->name('show-teacher-monitoring-sheet');

        Route::get('/teacher/monitoring/sheet/std_att/{offer_no}', 'Scheduling\ScheduleController@teacherMonitoringSheetStdAtt')->name('teacher-monitoring-sheet-2');

        Route::get('/enter/student/attendance', 'Scheduling\ScheduleController@enterStudentAttendance')->name('enter-student-attendance');
        Route::post('/show/enter/student/attendance', 'Scheduling\ScheduleController@showEnterStudentAttendance')->name('show-enter-student-attendance');
        Route::post('/update/enter/student/attendance', 'Scheduling\ScheduleController@updateEnterStudentAttendance')->name('update-enter-student-attendance');

        Route::get('/teacher/load', 'Scheduling\ScheduleController@teacherLoad')->name('teacher-load');
        Route::post('/show/teacher/load', 'Scheduling\ScheduleController@showTeacherLoad')->name('show-teacher-load');

        Route::post('/add/timetable', 'Scheduling\ScheduleController@addTimeTable')->name('add-timetable');
        Route::get('/delete/timetable', 'Scheduling\ScheduleController@deleteAssignedTimetable')->name('delete-timetable');
        Route::post('/edit/timetable', 'Scheduling\ScheduleController@editAssignedTimetable')->name('edit-timetable');
        Route::post('/save/timetable', 'Scheduling\ScheduleController@saveTimeTable')->name('save-timetable');

        Route::get('/exam/timetable', 'Scheduling\ScheduleController@examTimeTable')->name('exam-timetable');
        Route::get('/save/exam/timetable', 'Scheduling\ScheduleController@saveExamTimeTable')->name('save-exam-timetable');
        Route::get('/lab/attendance', 'Scheduling\ScheduleController@labAttendance')->name('lab-attendance');
        Route::get('/lab/student/attendance/{id}/{offer_no}/{course_id}', 'Scheduling\ScheduleController@labStudentAttendance')->name('lab-student-attendance');
        Route::get('/edit/{exam_id}', 'Scheduling\ScheduleController@editExamTimeTable')->name('edit-exam-time-table');
        Route::post('/update/exam', 'Scheduling\ScheduleController@updateExamTimeTable')->name('update-exam-time-table');

        Route::get('/edit/specific/exam/{exam_id}', 'Scheduling\ScheduleController@editSpecificExam')->name('edit-specific-exam');
        Route::get('/view/specific/exam/{row_id}', 'Scheduling\ScheduleController@viewSpecificExam')->name('view-specific-exam');
        Route::post('/update/specific/exam', 'Scheduling\ScheduleController@updateSpecificExam')->name('update-specific-exam');

        Route::get('/edit/exam/date/{exam_id}', 'Scheduling\ScheduleController@examDate')->name('edit-exam-date');

        Route::get('/exam/room/plan/{exam_id}', 'Scheduling\ScheduleController@roomPlan')->name('exam-room-plan');
        Route::post('/remaining/offer/no', 'Scheduling\ScheduleController@remainingOfferNo')->name('remaining-offer-no');

        Route::get('/exam/batch/report/{project}/{faculty}/{offer_type}/{exam_id}/{offer_id}', 'Scheduling\ScheduleController@examBatchReport')->name('exam-batch-report');
        Route::post('/exam/batches', 'Scheduling\ScheduleController@examBatches')->name('exam-batches-ajax');

        Route::post('/exam/attendance/sheet/with/picture', 'Scheduling\ScheduleController@examAttendanceSheetWithPicture')->name('exam-attendance-sheet-with-picture');
        Route::post('/exam/attendance/sheet/without/picture', 'Scheduling\ScheduleController@examAttendanceSheetWithoutPicture')->name('exam-attendance-sheet-without-picture');
        Route::post('/exam/seating/plan/single/page', 'Scheduling\ScheduleController@examSeatingPlanSinglePage')->name('exam-seating-plan-single-page');
        Route::post('/exam/seating/plan/continue/pages/hcmd', 'Scheduling\ScheduleController@examSeatingPlanContinuePagesHcmd')->name('exam-seating-plan-continue-pages-hcmd');
        Route::post('/print/exam/timetable/date/wise', 'Scheduling\ScheduleController@printExamTimetableDateWise')->name('print-exam-timetable-date-wise');
        Route::post('/print/exam/timetable/teacher/wise', 'Scheduling\ScheduleController@printExamTimetableTeacherWise')->name('print-exam-timetable-teacher-wise');

        Route::get('/degree/title', 'Examination\ExaminationController@degreeTitle')->name('degree-title');
        Route::get('/add/degree/title', 'Examination\ExaminationController@addDegreeTitle')->name('add-degree-title');
        Route::post('/save/degree/title', 'Examination\ExaminationController@saveDegreeTitle')->name('save-degree-title');
        Route::get('/edit/degree/title/{id}', 'Examination\ExaminationController@editDegreeTitle')->name('edit-degree-title');
        Route::post('/update/degree/title', 'Examination\ExaminationController@updateDegreeTitle')->name('update-degree-title');

        Route::get('/std/information/form', 'Examination\ExaminationController@stdInformationForm')->name('std-information-form');
        Route::post('/view/std/information/form', 'Examination\ExaminationController@viewStdInformationForm')->name('view-std-information-form');


        //Clearance Form Start Here
        Route::get('/clearance/list', 'Clearance\ClearanceController@show')->name('clearance.show');
        Route::get('/clearance/form', 'Clearance\ClearanceController@index')->name('clearance-form');
        Route::get('/clearance/view/{id}', 'Clearance\ClearanceController@showFormData')->name('clearance.view');
        Route::post('/clearance/submit', 'Clearance\ClearanceController@store')->name('clearance.store');


        //For Levels
        Route::get('/hr/clearance/hierarcy', 'Clearance\ClearanceController@showClearanceLevel')->name('clearance.hr.list');
        Route::get('/hr/opened/clearance/list', 'Clearance\ClearanceController@openedClearanceList')->name('clearance.opened.list');
        Route::get('/hr/approved/clearance/list', 'Clearance\ClearanceController@hrGetClearanceApproved')->name('hr.clearance.approved');
        Route::get('/hr/clearance/create', 'Clearance\ClearanceController@createLevelForm')->name('clearance.hr.create');
        Route::post('/hr/clearance/employees', 'Clearance\ClearanceController@ajaxGetEmployees')->name('clearance.employee');
        Route::post('/hr/clearance/submit', 'Clearance\ClearanceController@storeEmployeeLevel')->name('clearance.hr.store');
        Route::get('/hod/clearance/level', 'Clearance\ClearanceController@updateStatusClearance')->name('clearance.hod.list');
        Route::get('/hod/clearance/cleared', 'Clearance\ClearanceController@getHodClearedAndNotClearedList')->name('clearance.hod.cleared');
        Route::post('/hod/clearance/update', 'Clearance\ClearanceController@updateHodClearanceAjax')->name('clearance.hod.update');
        Route::post('/hod/clearance/status', 'Clearance\ClearanceController@updateStatusHodClearance')->name('clearance.hod.status');
        //Clearance Form End Here


        //Resignation Form Start Here
        Route::get('/resignation', 'Resign\ResignationController@index')->name('resign.index');
        Route::get('/resignation/list', 'Resign\ResignationController@show')->name('resign.show');
        Route::post('/resignation/submit', 'Resign\ResignationController@store')->name('resign.store');


        //For Levels
        Route::get('/resigned/list', 'Resign\ResignLevelsController@resignListLevels')->name('resigned.list');
        Route::get('hr/approval/resign/list', 'Resign\ResignLevelsController@resignListApproved')->name('resigned.approved');
        Route::post('/resigned/status', 'Resign\ResignLevelsController@resignStatusUpdate')->name('resign.update');
        Route::get('/hod/resign/approved', 'Resign\ResignLevelsController@hodApprovedAndRejectedResign')->name('resign.hod.approved');

        //Resignation Form End Here


        //Registration Statistics
        Route::get('/active/students/list', 'Scheduling\RegistrationStatisticsController@activeStudentList')->name('active-student-list');
        Route::get('/active/or/dropout/students/list', 'Scheduling\RegistrationStatisticsController@activeOrDropoutStudentList')->name('active-or-dropout-student-list');


        //AUTO PROGRAMS
        Route::get('/first/semester/auto/reg', 'Scheduling\RegistrationStatisticsController@firstSemAutoReg')->name('first-sem-auto');


        //Registration AJAX
        Route::post('/get/program', 'Scheduling\RegistrationStatisticsController@getprogram')->name('getprogram');
        Route::post('/get/offer/type', 'Scheduling\RegistrationStatisticsController@getOfferType')->name('get-offer-type');
        Route::post('/get/offer/type/list/data', 'Scheduling\RegistrationStatisticsController@getOfferTypePostListData')->name('get-offer-type-list-data');


        //Route::post('/first/semester/auto/reg/post','Scheduling\RegistrationStatisticsController@firstSemAutoRegPost')->name('first-sem-auto-post');
        Route::get('/reg/std/student/list', 'Scheduling\RegistrationStatisticsController@regStdList')->name('reg-std-list');
        Route::post('/reg/std/list/post', 'Scheduling\RegistrationStatisticsController@regStdListPost')->name('reg-std-list-post');


        //simple post
        Route::get('/reg/std/list/data/post', 'Scheduling\RegistrationStatisticsController@regStdListDataPost')->name('reg-std-list-data-post');
        //        === Registered Students Summary Program Wise ===
        Route::get('/reg/std/summary', 'Scheduling\RegistrationStatisticsController@regStdSummary')->name('reg-std-summary');


        //AJAX
        Route::post('/reg/std/summary/post', 'Scheduling\RegistrationStatisticsController@regStdSummaryPost')->name('reg-std-summary-post');


        // Registered Student List Courses Wise
        Route::get('/reg/std/student/course/list', 'Scheduling\RegistrationStatisticsController@regStd_courseList')->name('reg-std-course-list');
        Route::get('/reg/std/list/data/courses/post', 'Scheduling\RegistrationStatisticsController@regStdListData_coursesPost')->name('reg-std-list-data-courses-post');

        //Ajax
        Route::post('/unreg/std/list/dept/post', 'Scheduling\RegistrationStatisticsController@unRegStdListDeptPost')->name('unreg-std-list-dept-post');
        Route::post('/offer/prg/post', 'Scheduling\RegistrationStatisticsController@offerProgramPost')->name('offer-prg-post');
        Route::post('/unreg/std/list/post', 'Scheduling\RegistrationStatisticsController@unRegStdPost')->name('unreg-std-post');
        Route::get('/faculty/wise/teacher/session', 'Scheduling\ScheduleController@facultyWiseTeacherSession')->name('faculty-wise-teacher-session');
        Route::post('/faculty/wise/teacher/session/report', 'Scheduling\ScheduleController@facultyWiseTeacherSessionReport')->name('faculty-wise-teacher-session-report');
        // });

        //Registered & Unregistered Students

        Route::prefix('registered/unregistered')->group(function () {
            Route::get('/students', 'Scheduling\RegistrationStatisticsController@registeredUnregisteredStudents')->name('registered-unregistered-students');
            Route::post('/students/post', 'Scheduling\RegistrationStatisticsController@registeredUnregisteredStudentsPost')->name('registered-unregistered-students-data-post');
            Route::get('/students/reports', 'Scheduling\RegistrationStatisticsController@registeredUnregisteredStudentsReports')->name('registered-unregistered-students-reports');
        });

        //Total Registered Students
        Route::get('/total/registered/students/list', 'Scheduling\RegistrationStatisticsController@totalRegisteredStudent')->name('total-registered-students-old');
        Route::get('/total/registered/students/post', 'Scheduling\RegistrationStatisticsController@totalRegisteredStudentPost')->name('total-registered-students-post');
        Route::post('/get/program/total-registere-students-list', 'Scheduling\RegistrationStatisticsController@getProgramForTotalRegisteredStudent')->name('get-program-total-registered-students');



        // Route::get('/reg/std/list/data/post', 'Scheduling\RegistrationStatisticsController@regStdListDataPost')->name('reg-std-list-data-post');

        //BASAR
        Route::get('/open/basar', 'Basar\BasarController@openBasar')->name('open-basar');
        Route::post('/save/open/basar', 'Basar\BasarController@saveOpenBasar')->name('save-open-basar');
        Route::get('/basar/listing', 'Basar\BasarController@basarListing')->name('basar-listing');
        Route::get('/create/basar', 'Basar\BasarController@createBasar')->name('create-basar');
        Route::post('/save/basar', 'Basar\BasarController@saveBasar')->name('save-basar');
        Route::get('/edit/basar/{id}', 'Basar\BasarController@editBasar')->name('edit-basar');
        Route::post('/update/basar', 'Basar\BasarController@updateBasar')->name('update-basar');


        //BASAR TOPICS
        Route::get('/BASR/topics', 'Basar\BasarController@basarTopics')->name('basar-topics');
        Route::post('/BASR/topics/post', 'Basar\BasarController@basarTopicsPost')->name('basar-topics-post');
        //Route::get('/BASR/topics/list', 'Basar\BasarController@basarTopicsList')->name('basar-topics-list');

        Route::get('/BASR/topics/list', 'Basar\BasarController@basarTopicsList')->name('basar-topics-list');
        Route::get('/BASR/topics/checker', 'Basar\BasarController@basarTopicsChecker')->name('basar-topics-checker');
        Route::get('/BASR/seacrh/topics', 'Basar\BasarController@basarTopicsSearch')->name('search-basar-topics');


        //BOS
        Route::get('/bos/listing', 'Bos\BosController@bosListing')->name('bos-listing');
        Route::get('/create/bos', 'Bos\BosController@createBos')->name('create-bos');
        Route::get('/edit/saved/bos/{id}', 'Bos\BosController@editBos')->name('edit-saved-bos');
        Route::post('/create/bos/store', 'Bos\BosController@createBosStore')->name('create-bos-store');
        Route::post('/edit/bos/store', 'Bos\BosController@editBosStore')->name('edit-bos-store');
        Route::get('/create/bos/agenda/item', 'Bos\BosController@createBosAgendaItem')->name('create-bos-agenda-item');
        Route::post('/create/bos/agenda/item/store', 'Bos\BosController@createBosAgendaItemStore')->name('create-bos-agenda-item-store');
        Route::get('/edit/bos/agenda/item/{id}', 'Bos\BosController@editBosAgendaItem')->name('edit-bos-agenda-item');
        Route::post('/edit/bos/agenda/item/store', 'Bos\BosController@editBosAgendaItemStore')->name('edit-bos-agenda-item-store');
        //        Route::get('/bos/agenda/item/delete', 'Bos\BosController@deleteBosAgendaItem')->name('delete-bos-agenda-item');
        Route::get('/bos/agenda/item/listing', 'Bos\BosController@bosAgendaItemListing')->name('bos-agenda-item-listing');
        Route::get('/bos/agenda/item/listing/fetch', 'Bos\BosController@bosAgendaItemListingFetch')->name('bos-agenda-item-listing-fetch');
        Route::post('/bos/agenda/item/search', 'Bos\BosController@bosAgendaItemSearch')->name('bos-agenda-item-search');
        Route::get('/bos/mom/item/listing', 'Bos\BosController@bosMomListing')->name('bos-mom-item-listing');
        Route::post('/create/bos/mom/item', 'Bos\BosController@createBosMomItem')->name('create-bos-mom-item');
        Route::post('/create/bos/mom/item/store', 'Bos\BosController@createBosMomItemStore')->name('create-bos-mom-item-store');
        Route::post('/bos/final/item', 'Bos\BosController@bosFinalItem')->name('bos-final-item');
        Route::get('/create/bos/mom/hf', 'Bos\BosController@createBosMomHF')->name('create-bos-mom-hf');


        //BOS REPORTS
        Route::post('/bos/agenda/report/', 'Bos\BosController@BOSAgendaReport')->name('bos-agenda-report');
        Route::post('/bos/mom/report/', 'Bos\BosController@BOSMOMReport')->name('bos-mom-report');


        //BOF
        Route::get('/bof/listing', 'Bos\BosController@bofListing')->name('bof-listing');
        Route::get('/create/bof', 'Bos\BosController@createBof')->name('create-bof');
        Route::post('/create/bof/store', 'Bos\BosController@createBofStore')->name('create-bof-store');
        Route::get('/create/bof/agenda/item', 'Bos\BosController@createBofAgendaItem')->name('create-bof-agenda-item');
        Route::post('/create/bof/agenda/item/store', 'Bos\BosController@createBofAgendaItemStore')->name('create-bof-agenda-item-store');
        Route::get('/bof/agenda/item/listing', 'Bos\BosController@bofAgendaItemListing')->name('bof-agenda-item-listing');
        Route::get('/bof/agenda/item/listing/fetch', 'Bos\BosController@bofAgendaItemListingFetch')->name('bof-agenda-item-listing-fetch');
        Route::post('/bof/agenda/item/search', 'Bos\BosController@bofAgendaItemSearch')->name('bof-agenda-item-search');
        Route::get('/bof/mom/item/listing', 'Bos\BosController@bofMomListing')->name('bof-mom-item-listing');
        Route::post('/create/bof/mom/item', 'Bos\BosController@createBofMomItem')->name('create-bof-mom-item');
        Route::post('/create/bof/mom/item/store', 'Bos\BosController@createBofMomItemStore')->name('create-bof-mom-item-store');
        Route::post('/bof/final/item', 'Bos\BosController@bofFinalItem')->name('bof-final-item');


        //BOF REPORTS
        Route::post('/bof/agenda/report/', 'Bos\BosController@BOFAgendaReport')->name('bof-agenda-report');
        Route::post('/bof/mom/report/', 'Bos\BosController@BOFMOMReport')->name('bof-mom-report');


        //ACM
        Route::get('/acm/listing', 'Bos\BosController@acmListing')->name('acm-listing');
        Route::get('/create/acm', 'Bos\BosController@createAcm')->name('create-acm');
        Route::post('/create/acm/store', 'Bos\BosController@createAcmStore')->name('create-acm-store');
        Route::get('/create/acm/agenda/item', 'Bos\BosController@createAcmAgendaItem')->name('create-acm-agenda-item');
        Route::post('/create/acm/agenda/item/store', 'Bos\BosController@createAcmAgendaItemStore')->name('create-acm-agenda-item-store');
        Route::get('/acm/agenda/item/listing', 'Bos\BosController@acmAgendaItemListing')->name('acm-agenda-item-listing');
        Route::get('/acm/agenda/item/listing/fetch', 'Bos\BosController@acmAgendaItemListingFetch')->name('acm-agenda-item-listing-fetch');
        Route::post('/acm/agenda/item/search', 'Bos\BosController@acmAgendaItemSearch')->name('acm-agenda-item-search');
        Route::get('/acm/mom/item/listing', 'Bos\BosController@acmMomListing')->name('acm-mom-item-listing');
        Route::post('/create/acm/mom/item', 'Bos\BosController@createAcmMomItem')->name('create-acm-mom-item');
        Route::post('/create/acm/mom/item/store', 'Bos\BosController@createAcmMomItemStore')->name('create-acm-mom-item-store');
        Route::post('/acm/final/item', 'Bos\BosController@acmFinalItem')->name('acm-final-item');


        //ACM REPORTS
        Route::post('/acm/agenda/report/', 'Bos\BosController@acmAgendaReport')->name('acm-agenda-report');
        Route::post('/acm/mom/report/', 'Bos\BosController@acmMomReport')->name('acm-mom-report');


        //DRC
        Route::get('/drc/listing', 'Basar\BasarController@drcListing')->name('drc-listing');
        Route::get('/create/drc', 'Basar\BasarController@createDrc')->name('create-drc');
        Route::post('/create/drc/store', 'Basar\BasarController@createDrcStore')->name('create-drc-store');
        Route::get('/create/drc/agenda/item', 'Basar\BasarController@createDrcAgendaItem')->name('create-drc-agenda-item');
        Route::post('/create/drc/agenda/item/store', 'Basar\BasarController@createDrcAgendaItemStore')->name('create-drc-agenda-item-store');
        Route::get('/drc/agenda/item/listing', 'Basar\BasarController@drcAgendaItemListing')->name('drc-agenda-item-listing');
        Route::get('/drc/agenda/item/listing/fetch', 'Basar\BasarController@drcAgendaItemListingFetch')->name('drc-agenda-item-listing-fetch');
        Route::post('/drc/agenda/item/search', 'Basar\BasarController@drcAgendaItemSearch')->name('drc-agenda-item-search');
        Route::get('/drc/mom/item/listing', 'Basar\BasarController@drcMomListing')->name('drc-mom-item-listing');
        Route::post('/create/drc/mom/item', 'Basar\BasarController@createDrcMomItem')->name('create-drc-mom-item');
        Route::post('/create/drc/mom/item/store', 'Basar\BasarController@createDrcMomItemStore')->name('create-drc-mom-item-store');
        Route::post('/drc/final/item', 'Basar\BasarController@drcFinalItem')->name('drc-final-item');


        //DRC REPORTS
        Route::post('/drc/agenda/report/', 'Basar\BasarController@DRCAgendaReport')->name('drc-agenda-report');
        Route::post('/drc/mom/report/', 'Basar\BasarController@DRCMOMReport')->name('drc-mom-report');


        //FRC
        Route::get('/frc/listing', 'Basar\BasarController@frcListing')->name('frc-listing');
        Route::get('/create/frc', 'Basar\BasarController@createFrc')->name('create-frc');
        Route::post('/create/frc/store', 'Basar\BasarController@createFrcStore')->name('create-frc-store');
        Route::get('/create/frc/agenda/item', 'Basar\BasarController@createFrcAgendaItem')->name('create-frc-agenda-item');
        Route::post('/create/frc/agenda/item/store', 'Basar\BasarController@createFrcAgendaItemStore')->name('create-frc-agenda-item-store');
        Route::get('/frc/agenda/item/listing', 'Basar\BasarController@frcAgendaItemListing')->name('frc-agenda-item-listing');
        Route::get('/frc/agenda/item/listing/fetch', 'Basar\BasarController@frcAgendaItemListingFetch')->name('frc-agenda-item-listing-fetch');
        Route::post('/frc/agenda/item/search', 'Basar\BasarController@frcAgendaItemSearch')->name('frc-agenda-item-search');
        Route::get('/frc/mom/item/listing', 'Basar\BasarController@frcMomListing')->name('frc-mom-item-listing');
        Route::post('/create/frc/mom/item', 'Basar\BasarController@createFrcMomItem')->name('create-frc-mom-item');
        Route::post('/create/frc/mom/item/store', 'Basar\BasarController@createFrcMomItemStore')->name('create-frc-mom-item-store');
        Route::post('/frc/final/item', 'Basar\BasarController@frcFinalItem')->name('frc-final-item');


        //FRC REPORTS
        Route::post('/frc/agenda/report/', 'Basar\BasarController@FRCAgendaReport')->name('frc-agenda-report');
        Route::post('/frc/mom/report/', 'Basar\BasarController@FRCMOMReport')->name('frc-mom-report');


        //BASR
        Route::get('/basr/listing', 'Bos\BosController@basrListing')->name('basr-listing');
        Route::get('/create/basr', 'Bos\BosController@createBasr')->name('create-basr');
        Route::post('/create/basr/store', 'Bos\BosController@createBasrStore')->name('create-basr-store');
        Route::get('/create/basr/agenda/item', 'Bos\BosController@createBasrAgendaItem')->name('create-basr-agenda-item');
        Route::post('/create/basr/agenda/item/store', 'Bos\BosController@createBasrAgendaItemStore')->name('create-basr-agenda-item-store');
        Route::get('/basr/agenda/item/listing', 'Bos\BosController@basrAgendaItemListing')->name('basr-agenda-item-listing');
        Route::get('/basr/agenda/item/listing/fetch', 'Bos\BosController@basrAgendaItemListingFetch')->name('basr-agenda-item-listing-fetch');
        Route::post('/basr/agenda/item/search', 'Bos\BosController@basrAgendaItemSearch')->name('basr-agenda-item-search');
        Route::get('/basr/mom/item/listing', 'Bos\BosController@basrMomListing')->name('basr-mom-item-listing');
        Route::post('/create/basr/mom/item', 'Bos\BosController@createBasrMomItem')->name('create-basr-mom-item');
        Route::post('/create/basr/mom/item/store', 'Bos\BosController@createBasrMomItemStore')->name('create-basr-mom-item-store');
        Route::post('/basr/final/item', 'Bos\BosController@basrFinalItem')->name('basr-final-item');


        //BASR REPORTS
        Route::post('/basr/agenda/report/', 'Bos\BosController@basrAgendaReport')->name('basr-agenda-report');
        Route::post('/basr/mom/report/', 'Bos\BosController@basrMomReport')->name('basr-mom-report');
        Route::get('/att/api', 'generalReportController@att_api')->name('att-api');
        Route::post('/att/api/post', 'generalReportController@att_api_post')->name('att-api-post');


        //Admin Reports
        Route::get('/reg/std/program/wise', 'generalReportController@regStdProgramWise')->name('reg-std-program-wise');
        Route::post('/reg/std/program/wise/ajax', 'generalReportController@regStdProgramWiseAjax')->name('reg-std-program-wise-ajax');
        //Admin Reports


        //ACL Permission
        Route::get('/permissions', 'PermissionController@index')->name('acl-permissions-list');
        Route::get('/permissions/create', 'PermissionController@create')->name('permission.create');
        Route::post('/permissions/store', 'PermissionController@store')->name('permission.store');
        Route::get('/permissions/edit/{id}', 'PermissionController@edit')->name('permission.edit');
        //Route::post('/permissions/update','PermissionController@update')->name('permissions.update');
        Route::match(['put', 'patch'], '/permissions/{permission}', 'PermissionController@update')->name('permissions.update');


        // ACL Role
        Route::get('/role', 'RoleController@index')->name('acl-role-list');
        Route::get('/role/create', 'RoleController@create')->name('role.create');
        Route::post('/role/store', 'RoleController@store')->name('role.store');
        Route::get('/role/edit/{id}', 'RoleController@edit')->name('role.edit');
        Route::post('/role/update', 'RoleController@update')->name('role.update');
        Route::match(['put', 'patch'], '/role/{role}', 'RoleController@update')->name('role.update');


        //ACL Assign Roles
        Route::get('/assign/role', 'AssignRoleController@index')->name('acl-assign-role-list');
        Route::get('/assign/role/create', 'AssignRoleController@create')->name('assign.role.create');
        Route::post('/assign/role/store', 'AssignRoleController@store')->name('assign.role.store');
        Route::get('/assign/role/edit/{id}', 'AssignRoleController@edit')->name('assign.role.edit');
        Route::match(['put', 'patch'], '/assign/role/{role}', 'AssignRoleController@update')->name('assign.role.update');

        Route::get('/acl/assign-rights-to-user', 'AssignRightsToUsersController@index')->name('assign-rights-to-user');
        Route::get('/acl/assign-rights-to-user/create', 'AssignRightsToUsersController@create')->name('assign.rights.to.user.create');
        Route::post('/acl/assign-rights-to-user/store', 'AssignRightsToUsersController@store')->name('assign.rights.to.user.store');
        Route::get('/acl/assign-rights-to-user/getUserPermissions', 'AssignRightsToUsersController@getUserPermissions')->name('assign.rights.to.user.getUserPermissions');
        Route::post('/acl/assign-rights-to-user/getModule', 'AssignRightsToUsersController@getModule')->name('assign.rights.to.user.getModule');
        Route::post('/acl/assign-rights-to-user/getSubModule', 'AssignRightsToUsersController@getSubModule')->name('assign.rights.to.user.getSubModule');
        Route::post('/acl/assign-rights-to-user/assignPermissionsToUser', 'AssignRightsToUsersController@assignPermissionsToUser')->name('assign.rights.to.user.assignPermissionsToUser');


        //ACL Ajax get permissions by Role_Id
        Route::post('/assign/role/getRolePermission', 'AssignRoleController@getRolePermission')->name('assign.role.getRolePermission');
        Route::post('/assign/role/getRolePermission', 'AssignRoleController@getRolePermission')->name('assign.role.getRolePermission');


        //Menu Builder
        Route::get('/menu/builder', 'MenuBuilderController@index')->name('menu-builder-list');
        Route::get('/menu/builder/create', 'MenuBuilderController@create')->name('menu.builder.create');
        Route::post('/menu/builder/store', 'MenuBuilderController@store')->name('menu.builder.store');
        Route::get('/menu/builder/edit/{id}', 'MenuBuilderController@edit')->name('menu.builder.edit');
        //Route::match(['put', 'patch'],'/menu/builder/{menu}','MenuBuilderController@update')->name('menu.builder.update');
        Route::match(['put', 'patch'], '/menu/builder/{menu}', 'MenuBuilderController@update')->name('menu.builder.update');

        // Route::any('/find/clash/in/offer_no','Scheduling\ScheduleController@findClashInOfferNo')->name('find-clash-in-offer-no');
        // Route::get('/find/offered/courses','Scheduling\ScheduleController@findOfferedCourses')->name('find-offered-courses');

        Route::get('/compan/leave/', 'generalReportController@companLeave')->name('compan-leave');
        Route::get('/compan/check/expiry', 'generalReportController@companCheckExpiry')->name('compan-check-expiry');
        Route::get('/cnic/expiry', 'generalReportController@cnicExpiry')->name('cnic-expiry');
        Route::get('/contract/expiry', 'generalReportController@contractExpiry')->name('contract-expiry');

        //no route under this route please kindly watch carefully
        Route::get('/acc/pettycash/{id}/{step}', [PettyCashController::class, 'pettyCashStepApprove'])->name('pettyCash-StepApprove');
    });
});
Route::post('set_page_permission_session', 'MenuBuilderController@set_page_permission_session');
Route::get('get_page_permission_session', 'MenuBuilderController@get_page_permission_session');
Route::post('revole/permission', 'MenuBuilderController@revole_permission');

// Route::get('logout', function () {


//     session()->flush('userinfo');
//     session()->flush();
//     return redirect()->to('/');
// });


Route::get('/logout', 'UsersController@logout')->name('logout');

Route::get('logoutCollege', function () {
    session()->flush('userinfo');

    return redirect()->to('/college');
});

Route::get('logoutconvocationstudent', function () {
    session()->flush('userinfo');
    return redirect()->to('/convocation');
});
Route::get('logoutdegreestudent', function () {
    session()->flush('userinfo');
    return redirect()->to('/convocation');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');


// ***Login RESET PASSWORD***
Route::get('/reset/password', 'UsersController@resetPassword')->name('reset-password');
Route::post('/reset/password/post', 'UsersController@resetPasswordPost')->name('reset-password-post');
Route::get('/reset/password/verification/code/{id}/{otp}', 'UsersController@resetPasswordVerificationcode_id')->name('/std/reset/password/verification/code/id');
Route::post('/reset/password/store', 'UsersController@resetPasswordStore')->name('reset-password-store');
// ***Login RESET PASSWORD END**


//Route::get('/apply/leave/notification',function(){
//return view('pusher.apply_leave_noti');
//
//});
//Examination verification Link
Route::get('/verification/data/{enrollment_no}', 'Examination\ExaminationController@stdVerificationDataUrl')->name('std-verification-data-url');
//Route::get('/card/verification/data/{enrollment_no}', 'StudentCenter\StudentProfileController@stdCardVerificationDataUrl')->name('std-card-verification-data-url');


Route::get('/set/page/status', 'generalReportController@setPageStatus')->name('set-page-status');


Route::get('/abc', 'Test\RunController@testing')->name('/testing');
Route::post('/def', 'Test\RunController@def')->name('def');
//Route::middleware(['2fa'])->group(function () {
Route::get('/clear-cache', function () {
    $exitCode = Artisan::call('optimize:clear');
    // return what you want
});
//    Route::get('/dashboard', [UsersController::class, 'index'])->name('dashboard');
//
//    Route::post('/2fa', function () {
//
//        return redirect(route('dashboard'));
//
//    })->name('2fa');
//
//});



//Route::get('/complete-registration', [RegisterController::class, 'completeRegistration'])->name('complete.registration');
//Route::post('/apply/leave/noti/post',function(){
//
//    $name= request()->name;
//    event(new \App\Events\ApplyLeave($name));
//
//
//});
