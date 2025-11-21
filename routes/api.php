<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


Route::group(['middleware' => 'api','prefix' => 'auth'], function ($router) {

    Route::post('login', 'AuthController@login');
    Route::get('user_profile','AuthController@user_profile' );
    Route::post('logout', 'AuthController@logout');
    Route::post('refresh', 'AuthController@refresh');
    Route::post('me', 'AuthController@me');
    Route::post('update_image_profile', 'AuthController@update_image_profile');
    Route::get('phone_book', 'AuthController@phone_book');
    Route::post('updatePassword', 'AuthController@updatePassword');
    Route::get('hr_policies', 'AuthController@hr_policies');
    Route::post('attendance_list', 'AuthController@attendance_list');
    Route::get('headline', 'AuthController@headline');
    Route::get('leavecategory', 'AuthController@leavecategory');
    Route::post('leavelist', 'AuthController@leavelist');
    Route::post('leaveapply', 'AuthController@saveLeave');
    Route::post('leavecount', 'AuthController@leavecount');
    Route::post('leavecount1', 'AuthController@leavecount1');
    Route::post('leave_hierarchy', 'AuthController@leave_hierarchy');
    Route::post('hodleavelist', 'AuthController@hodleavelist');
    Route::post('hodleavelistapproved', 'AuthController@hodTeamApprovedLeaveList');
    Route::post('hodleavelistrejected', 'AuthController@hodTeamApprovedLeaveList');
    Route::post('challan_enquiry', 'AuthController@student_bank_voucher');
    Route::post('challan_post', 'AuthController@student_bank_post_voucher');
});

//Route::post('/login','Api\LoginController@Login')->name('login');


//Route::get('party/list','Accounts\TransactionVouchersController@partyList')->name('api.party.search');

//CronJob
Route::get('earn/leave','Api\LeaveManagementController@earnedLeave')->name('earned-leave');
Route::post('test', 'AuthController@testing')->name('testing');

