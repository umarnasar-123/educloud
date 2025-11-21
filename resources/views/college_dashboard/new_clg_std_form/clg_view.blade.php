@extends('layout.main')
@section('title', 'Clg Student Profile')

@section('main')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

    <style>
        .requiredstarcolor {
            color: red;
        }

        .buttondisabled {
            pointer-events: none;
            cursor: default;
        }

        .heading-blue {
            /* border-bottom: 1px solid #CCC; */
            border-bottom: none;
            padding-bottom: 5px;
            margin-bottom: 5px;
            color: #020406;
            font-size: 20px;
            font-weight: 300 !important;
        }

        .wizard-content .wizard>.steps .step {
            background-color: #eee;
            color: #787676;
            display: inline-block;
            position: absolute;
            top: 0;
            left: 50%;
            margin-left: -24px;
            z-index: 10;
            text-align: center;
        }

        input:hover {
            background-color: white !important;
            border: 1px solid #0076df !important;
        }

        input:focus {
            background-color: white !important;
            border: 1px solid #0076df !important;
        }

        .t-Button {
            background-color: transparent;
            border: none;
            color: #0076df;
            font-size: 0.8rem;
            line-height: 1.6rem;
            padding: 0.1rem 0.6rem;
            font-weight: 500;
        }

        .t-Button:hover {
            text-decoration: underline;
        }

        Button:focus {
            outline: 0 !important;
        }

        .t-Report-cell,
        .t-Report-colHead {
            border: 1px solid #e6e6e6;
            padding: 8px 12px;
            font-size: 0.8rem;
        }

        .t-Report-colHead {
            border: 1px solid #e6e6e6;
            font-weight: 600;
            /* padding: 8px 52px; */
        }

        .t-Report-colHead2 {
            border: 1px solid #e6e6e6;
            padding: 8px 14px;
            font-weight: 500;
        }

        table {
            width: 100%;
        }

        .select2 .selection {
            font-size: 12px;
            font-weight: 400;
        }

        .select2-results__option {
            font-size: 12px;
            font-weight: 400;
        }

        /* *** WIZARD *** */
        #empForm-t-0 .step,
        #empForm-t-1 .step,
        #empForm-t-2 .step,
        #empForm-t-3 .step,
        #empForm-t-4 .step,
        #empForm-t-5 .step,
        #empForm-t-6 .step {
            text-indent: -9999px;
            line-height: 0;
            /* Collapse the original line */
        }

        #empForm-t-0 .step:after {
            content: 'General Info';
            text-indent: 0;
            display: block;
            line-height: initial;
        }

        #empForm-t-1 .step:after {
            content: 'Other Info';
            text-indent: 0;
            display: block;
            line-height: initial;
        }

        #empForm-t-2 .step:after {
            content: 'Guardian Info';
            text-indent: 0;
            display: block;
            line-height: initial;
        }

        #empForm-t-3 .step:after {
            content: 'Admission Status';
            text-indent: 0;
            display: block;
            line-height: initial;
        }

        #empForm-t-4 .step:after {
            content: 'Academic Detail';
            text-indent: 0;
            display: block;
            line-height: initial;
        }

        #empForm-t-5 .step:after {
            content: 'Student Scanned Documents';
            text-indent: 0;
            display: block;
            line-height: initial;
        }

        .wizard-content .wizard.wizard-circle>.steps .step {
            width: 218px;
            font-weight: 500;
            height: 39px;
            line-height: 7px !important;
            border: 3px solid #F3F3F3;
            font-size: 0.8rem;
            border-radius: unset;
        }

        .steps ul {
            margin-left: -73px !important;
        }

        /* *** WIZARD *** */
        .searchstudentclass {
            margin-bottom: 0px;
            margin-top: 19px;
            margin-left: 21px;
        }

        .t-Body-title {
            display: none;
            background: white;
            padding-top: 10px;
            padding-bottom: 2px;
            margin-top: 12px;
        }

        .profiledata {
            display: none;
        }

        .nostdrecord {
            color: red;
            font-size: 15px;
            padding: 11px;
            margin-left: 44px;
        }
        .viewonlystyle{
            font-weight: 700;
            font-weight: 700;
        }

        input.largerCheckbox {
            width: 19px;
            height: 19px;
        }
    </style>

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item">Clg Student Profile</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            @if (session()->has('status'))
                <div class="alert alert-success">
                    {{ session()->get('status') }}
                </div>
            @endif

            @if (session()->has('errors'))
                <div class="alert alert-danger">
                    {{ session()->get('errors') }}
                </div>
            @endif
        </div>
    </div>
    <div class="row">
        <div class="col-12">

            <div class="card">
                <div class="card-body" style="background: #eeeeee;">
                    <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                        <tbody>
                        <tr style="border-bottom: 1px solid #CCC;">
                            <td>
                                <h4 class="card-title heading-blue">Student Profile</h4>
                                <span style="text-align: justify;color: maroon;margin-top: -5px;">This page is used to
                                        edit student profile using General Info Updation and Crucial Info Updation
                                        Rights.</span>
                            </td>
                        </tr>
                        </tbody>
                    </table>
                    {{-- Student Info Form--}}
                    <form action="{{ route('clg-profile-view') }}" method="GET" id="std_main_search">
                        <input type="hidden" value="submitbtn" name="submitbtn">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group searchstudentclass">
                                    <input type="text" class="form-control inquiry_id_check keyupupperinput"
                                           id="search_student" name="search_student"  placeholder="Search Student by ID"
                                           value="{{ isset($student_id) ? $student_id : '' }}" autocomplete="off">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <button type="button"  class="btn btn-primary" id="btn_search_name_2"
                                        style="margin-top: 22px;">Search</button>
                            </div>

                        </div>
                    </form>
                    {{-- Student Info Form--}}

                    {{-- Student Info --}}
                    <div class="t-Body-title" id="t_Body_title" style="top: 88px;">
                        <div class="t-TabsRegion t-TabsRegion-mod--pill apex-tabs-region js-apex-region"
                             id="R1570039132247568055">
                            <table width="100%">
                                <tbody>
                                <tr>
                                    <td style="width:10%;">
                                        @php
                                            if (isset($student_id)) {
                                                $student_picture = DB::table('students_pictures')
                                                    ->where('student_id', $student_id)
                                                    ->first();
                                            }
                                        @endphp
                                        @if (isset($student_picture))

                                            <img src="data:image/png;base64,{{ chunk_split(base64_encode($student_picture->pic)) }}"
                                                 height="100" width="100"
                                                 style="border: 4px solid #CCC;-webkit-border-radius: 50%;">

                                        @else
                                            <img style="border: 4px solid #CCC; -moz-border-radius: 4px; -webkit-border-radius: 4px;"
                                                 src="http://cms.hamdard.edu.pk:8080/apex/r/erasoft/700/files/static/v40/blankpic.png"
                                                 height="85" width="85" alt="Student picture is missing"
                                                 title="Pic">
                                        @endif
                                    </td>
                                    <td>
                                        <table>
                                            <tbody>
                                            <tr>
                                                <td>
                                                    <div align="left" style="color:darkblue; font-size:25px;">
                                                        @if (isset($data->student_name))
                                                            <b>{{ $data->student_name }} S/D O
                                                                {{ $data->father_name }}</b>
                                                    </div>
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="color:maroon;padding:0px;">
                                                    @php
                                                        if (isset($data->class_code_id)) {
                                                            $get_class_code_data = DB::table('main_class_codes')
                                                                ->where('class_code_id', $data->class_code_id)
                                                                ->first();

                                                            if (isset($get_class_code_data)) {
                                                                $class_code_id = $get_class_code_data->class_code_id;
                                                                $class_code = $get_class_code_data->class_code;
                                                                $semester_id = $get_class_code_data->semester_id;
                                                                $project_id = $get_class_code_data->project_id;
                                                            } else {
                                                                $class_code = '';
                                                                $semester_id = '';
                                                                $class_code_id = '';
                                                            }
                                                            $get_semester = DB::table('semesters')
                                                                ->where('semester_id', $semester_id)
                                                                ->first();
                                                            $get_project = DB::table('projects')
                                                                ->where('project_id', $project_id)
                                                                ->first();
                                                        }
                                                    @endphp
                                                    <div align="left">
                                                        <b>{{ isset($class_code) ? $class_code : '' }}
                                                            @if (isset($get_semester))
                                                                ({{ $get_semester->semester_name }})
                                                            @else
                                                            @endif

                                                            @php
                                                                $get_faculty = DB::table('all_student_active_vl')
                                                                    ->where('student_id', $student_id)
                                                                    ->first();
                                                                if (isset($get_faculty)) {
                                                                    $faculty_id = $get_faculty->faculty_id;
                                                                    $get_faculty_data = DB::table('faculties')
                                                                        ->where('faculty_id', $faculty_id)
                                                                        ->first();
                                                                    $faculty_name = $get_faculty_data->faculty;
                                                                } else {
                                                                    $faculty_name = '';
                                                                }

                                                            @endphp

                                                            - {{ isset($class_code_id) ? $class_code_id : '' }} -
                                                            {{ isset($get_project->project) ? $get_project->project : '' }}
                                                            - {{ $faculty_name }}
                                                        </b>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="color:maroon;padding:0px;">
                                                    <div align="left">
                                                        <b>{{ isset($data->admission_status) ? $data->admission_status : '' }}
                                                            ({{ isset($data->status) ? $data->status : '' }})
                                                            Hostel
                                                            ({{ isset($data->hostel_status) ? $data->hostel_status : '' }}
                                                            {{ isset($data->hostel_dropped_date) ? date('d-M-Y', strtotime($data->hostel_dropped_date)) : '' }})
                                                            Transport
                                                            ({{ isset($data->transport_status) ? $data->transport_status : '' }}
                                                            {{ isset($data->transport_dropped_date) ? date('d-M-Y', strtotime($data->transport_dropped_date)) : '' }})</b>
                                                    </div>
                                                </td>
                                            </tr>
                                            </tbody>
                                        </table>
                                    </td>
                                </tr>
                                </tbody>
                            </table>

                            <div class="t-TabsRegion-items" style="min-height: 0px;">
                                <div class="apex-rds-slider">
                                    <div class="apex-rds-hover left" style="display: none;"><a> <span
                                                class="a-Icon icon-left-chevron"></span> </a></div>
                                    <div class="apex-rds-hover right" style="display: none;"><a> <span
                                                class="a-Icon icon-right-chevron"></span> </a></div>
                                </div>
                                <ul class="t-Tabs t-Tabs--pill a-Tabs" role="tablist"
                                    style="white-space: nowrap; overflow-x: hidden;"></ul>

                            </div>
                        </div>
                    </div>
                    {{-- Student Info --}}
                </div>
            </div>
        </div>

        {{-- No Record Error Message --}}
        @if (isset($show_all_view))
            @if ($show_all_view == false && $search_message == false)
                <div class="nostdrecord">
                    Student Not Found
                </div>
            @endif
        @endif
        {{-- No Record Error Message --}}

        <div class="col-md-12 profiledata">
            <div class="card wizard-content">
                <div class="card-body" style="background: #fff;">
                    <div class="row">
                        <div class="col-md-2 offset-10 text-center">
                            <button class="btn btn-dark profiledatasubmit" style="margin-left: 89px;">Apply Changes</button>
                        </div>
                    </div>
                    <form action="{{ route('clg-profile-update') }}" id="empForm" class="validation-wizard wizard-circle"
                          method="post" enctype="multipart/form-data">
                        @csrf

                        @if (isset($student_id))
                            <input type="hidden" name="student_id" value="{{ base64_encode($student_id) }}">
                        @endif

                        @php
                            // Permission Check
                            $userprofile = session()->get('userinfo');
                            $generalinfo_acl=DB::select("select count(*) as v_found from employee_rights where page_no in (8511) and emp_id='".$userprofile->emp_id."'");
                            $generalinfo_acl_role=DB::select("select count(*) as v_found from aclon_role_rights where page_no in (8511) and role_id='".Auth::user()->role_id."'");
                            $generalinfo_acl_admin=DB::select("select admin_user as v_admin_user  from employees where emp_id='".$userprofile->emp_id."'");
                            if ($generalinfo_acl_admin[0]->v_admin_user=='Y' || $generalinfo_acl[0]->v_found>=1 || $generalinfo_acl_role[0]->v_found>=1) {
                                $generalinfo_rights=true;
                            } else {
                                $generalinfo_rights=false;
                            }

                            $updateallinfo_acl=DB::select("select count(*) as v_found from employee_rights where page_no in (8512) and emp_id='".$userprofile->emp_id."'");
                            $updateallinfo_acl_role=DB::select("select count(*) as v_found from aclon_role_rights where page_no in (8512) and role_id='".Auth::user()->role_id."'");
                            $updateallinfo_acl_admin=DB::select("select admin_user as v_admin_user  from employees where emp_id='".$userprofile->emp_id."'");
                            if ($updateallinfo_acl_admin[0]->v_admin_user=='Y' || $updateallinfo_acl[0]->v_found>=1 || $updateallinfo_acl_role[0]->v_found>=1) {
                                $updateallinfo_rights=true;
                            } else {
                                $updateallinfo_rights=false;
                            }
                            // Permission Check
                        @endphp
                            <!-- Step 1 -->
                        <h6></h6>
                        <section>
                            <div class="row">
                                @if ($updateallinfo_rights==true && $generalinfo_rights==true && $edit_std_info==true)

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="wlastName2">Student Name<span
                                                    class="requiredstarcolor">*</span></label>
                                            <input type="text" class="form-control required check_validation_upper_inputs"
                                                   id="" name="student_name"
                                                   value="{{ isset($data->student_name) ? $data->student_name : '' }}">
                                        </div>
                                    </div>
                                @else
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="wlastName2">Student Name <span
                                                    class="requiredstarcolor">*</span></label>
                                            <p class="viewonlystyle">{{ isset($data->student_name) ? $data->student_name : '' }}</p>
                                        </div>
                                    </div>
                                @endif

                                @if ($updateallinfo_rights==true && $generalinfo_rights==true && $edit_std_info==true)

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="wdate2">Father Name <span class="requiredstarcolor">*</span></label>
                                            <input type="text" class="form-control required check_validation_upper_inputs"
                                                   id="" name="father_name"
                                                   value="{{ isset($data->father_name) ? $data->father_name : '' }}">
                                        </div>
                                    </div>
                                @else
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="wdate2">Father Name <span class="requiredstarcolor">*</span></label>
                                            <p class="viewonlystyle">{{ isset($data->father_name) ? $data->father_name : '' }}</p>
                                        </div>
                                    </div>
                                @endif
                                @if ($generalinfo_rights==true && $edit_std_info==true)
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="wfirstName2">Admission Date <span
                                                    class="requiredstarcolor">*</span></label>
                                            <input type="date" class="form-control check_validation_upper_inputs"
                                                   id="" name="admission_date"
                                                   value="{{ isset($data->admission_date) ? date('Y-m-d', strtotime($data->admission_date)) : '' }}">
                                        </div>
                                    </div>
                                @else
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="wfirstName2">Admission Date <span
                                                    class="requiredstarcolor">*</span></label>
                                            <p class="viewonlystyle">{{ isset($data->admission_date) ? date('Y-m-d', strtotime($data->admission_date)) : '' }}</p>
                                        </div>
                                    </div>
                                @endif

                                @if ($generalinfo_rights==true && $edit_std_info==true)
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="wlastName2">Date of Birth</label>
                                            <input type="date" class="form-control check_validation_upper_inputs"
                                                   id="" name="dob"
                                                   value="{{ isset($data->dob) ? date('Y-m-d', strtotime($data->dob)) : '' }}">
                                        </div>
                                    </div>
                                @else

                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="wlastName2">Date of Birth</label>
                                            <p class="viewonlystyle">{{ isset($data->dob) ? date('Y-m-d', strtotime($data->dob)) : '' }}</p>
                                        </div>
                                    </div>
                                @endif
                                @if ($generalinfo_rights==true && $edit_std_info==true)
                                    <div class="col-md-1">
                                        <div class="form-group">
                                            <label for="wlastName2" id="fatherName">Gender <span
                                                    class="requiredstarcolor">*</span></label>
                                            <select name="gender" id=""
                                                    class="form-control required check_validation_upper_inputs">
                                                <option value="">Select Gender</option>
                                                <option value="Male"
                                                        @if (isset($data->gender)) @if ($data->gender == 'Male') selected @endif
                                                    @endif>Male</option>
                                                <option value="Female"
                                                        @if (isset($data->gender)) @if ($data->gender == 'Female') selected @endif
                                                    @endif>Female</option>
                                            </select>
                                        </div>
                                    </div>
                                @else
                                    <div class="col-md-1">
                                        <div class="form-group">
                                            <label for="wlastName2" id="fatherName">Gender <span
                                                    class="requiredstarcolor">*</span></label>
                                            <p class="viewonlystyle">{{ isset($data->gender) ? $data->gender : '' }}</p>
                                        </div>
                                    </div>
                                @endif
                                {{-- @if ($updateallinfo_rights==true && $generalinfo_rights==true) --}}
                                @php
                                    use App\Models\User;
                                    $userRights_edit_enrolment_no = User::userhaspermission(10085);
                                @endphp
                                @if ($userRights_edit_enrolment_no==true && $edit_std_info==true)

                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="wfirstName2">Enrollment No</label>
                                            <input type="text" class="form-control check_validation_upper_inputs"
                                                   id="" name="reg_no" value="{{ isset($data->reg_no) ? $data->reg_no : '' }}">
                                        </div>
                                    </div>
                                @else
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="wfirstName2">Enrollment No</label>
                                            <p class="viewonlystyle">{{ isset($data->reg_no) ? $data->reg_no : '' }}</p>

                                        </div>
                                    </div>
                                @endif

                                @if ($generalinfo_rights==true && $edit_std_info==true)
                                    <div class="col-md-1">
                                        <div class="form-group">
                                            <label for="wfirstName2">GR No</label>
                                            <input type="text" class="form-control check_validation_upper_inputs"
                                                   id="" name="gr_no"
                                                   value="{{ isset($data->gr_no) ? $data->gr_no : '' }}">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="wfirstName2">Student Passport No</label>
                                            <input type="text" class="form-control check_validation_upper_inputs"
                                                   id="" name="student_passport_no"
                                                   value="{{ isset($data->student_passport_no) ? $data->student_passport_no : '' }}">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="wfirstName2">Office Phone No</label>
                                            <input type="text" class="form-control check_validation_upper_inputs"
                                                   id="" name="office_phone_no"
                                                   value="{{ isset($data->office_phone_no) ? $data->office_phone_no : '' }}">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="wfirstName2">House Phone No</label>
                                            <input type="text" class="form-control check_validation_upper_inputs"
                                                   id="" name="house_phone_no"
                                                   value="{{ isset($data->house_phone_no) ? $data->house_phone_no : '' }}">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="wfirstName2">Fax No</label>
                                            <input type="text" class="form-control check_validation_upper_inputs"
                                                   id="" name="fax_no"
                                                   value="{{ isset($data->fax_no) ? $data->fax_no : '' }}">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="wfirstName2">Student Cell No <span
                                                    class="requiredstarcolor">*</span></label>
                                            <input type="text" class="form-control required check_validation_upper_inputs"
                                                   id="" name="student_cell_no"
                                                   value="{{ isset($data->student_cell_no) ? $data->student_cell_no : '' }}">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="wfirstName2">Student Nic</label>
                                            <input type="text" class="form-control check_validation_upper_inputs"
                                                   id="" name="student_nic"
                                                   value="{{ isset($data->student_nic) ? $data->student_nic : '' }}" maxlength="16">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="wfirstName2">Student Email</label>
                                            <input type="text" class="form-control check_validation_upper_inputs"
                                                   id="" name="student_email"
                                                   value="{{ isset($data->student_email) ? $data->student_email : '' }}">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="wfirstName2">Father Cell No</label>
                                            <input type="text" class="form-control check_validation_upper_inputs"
                                                   id="" name="father_cell_no"
                                                   value="{{ isset($data->father_cell_no) ? $data->father_cell_no : '' }}">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="wfirstName2">Father Nic</label>
                                            <input type="text" class="form-control check_validation_upper_inputs"
                                                   id="" name="father_nic"
                                                   value="{{ isset($data->father_nic) ? $data->father_nic : '' }}" maxlength="16">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="wfirstName2">Father Email</label>
                                            <input type="text" class="form-control check_validation_upper_inputs"
                                                   id="" name="father_email"
                                                   value="{{ isset($data->father_email) ? $data->father_email : '' }}">
                                        </div>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="form-group">
                                            <label for="wfirstName2">Permanent Address <span
                                                    class="requiredstarcolor">*</span></label>
                                            <input type="text" class="form-control check_validation_upper_inputs required"
                                                   id="" name="permanent_address"
                                                   value="{{ isset($data->permanent_address) ? $data->permanent_address : '' }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="wfirstName2">Current Address</label>
                                            <input type="text" class="form-control check_validation_upper_inputs"
                                                   id="" name="current_address"
                                                   value="{{ isset($data->current_address) ? $data->current_address : '' }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="wfirstName2">Reference</label>
                                            <input type="text" class="form-control check_validation_upper_inputs"
                                                   id="" name="reference"
                                                   value="{{ isset($data->reference) ? $data->reference : '' }}">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="wfirstName2">Entry by</label>
                                            @php
                                                $userprofile = session()->get('userinfo');
                                                $cur_userid = $userprofile->emp_id;
                                                if (isset($data->entry_user)) {
                                                    $get_emp_info = DB::table('employees')
                                                        ->where('emp_id', $data->entry_user)
                                                        ->first();
                                                    $entry_emp_name = $get_emp_info->emp_name;
                                                    $entry_emp_id = $get_emp_info->emp_id;
                                                } else {
                                                    $entry_emp_name = '';
                                                    $entry_emp_id = '';
                                                }
                                            @endphp
                                            <input type="text" class="form-control " id="" name=""
                                                   value="{{ $entry_emp_id . ' (' . $entry_emp_name . ')' }}" readonly
                                                   style="color: red;
                                            border: none !important;
                                            background: white;width: 350px;">
                                        </div>
                                    </div>
                                @else
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="wfirstName2">GR No</label>
                                            <p class="viewonlystyle">{{ isset($data->gr_no) ? $data->gr_no : '' }}</p>
                                        </div>
                                    </div>

                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="wfirstName2">Student Passport No</label>
                                            <p class="viewonlystyle">{{ isset($data->student_passport_no) ? $data->student_passport_no : '' }}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="wfirstName2">Office Phone No</label>
                                            <p class="viewonlystyle">{{ isset($data->office_phone_no) ? $data->office_phone_no : '' }}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="wfirstName2">House Phone No</label>
                                            <p class="viewonlystyle">{{ isset($data->house_phone_no) ? $data->house_phone_no : '' }}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="wfirstName2">Fax No</label>
                                            <p class="viewonlystyle">{{ isset($data->fax_no) ? $data->fax_no : '' }}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="wfirstName2">Student Cell No <span
                                                    class="requiredstarcolor">*</span></label>
                                            <p class="viewonlystyle">{{ isset($data->student_cell_no) ? $data->student_cell_no : '' }}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="wfirstName2">Student Nic</label>
                                            <p class="viewonlystyle">{{ isset($data->student_nic) ? $data->student_nic : '' }}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="wfirstName2">Student Email</label>
                                            <p class="viewonlystyle">{{ isset($data->student_email) ? $data->student_email : '' }}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="wfirstName2">Father Cell No</label>
                                            <p class="viewonlystyle">{{ isset($data->father_cell_no) ? $data->father_cell_no : '' }}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="wfirstName2">Father Nic</label>
                                            <p class="viewonlystyle">{{ isset($data->father_nic) ? $data->father_nic : '' }}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="wfirstName2">Father Email</label>
                                            <p class="viewonlystyle">{{ isset($data->father_email) ? $data->father_email : '' }}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="form-group">
                                            <label for="wfirstName2">Permanent Address <span
                                                    class="requiredstarcolor">*</span></label>
                                            <p class="viewonlystyle">{{ isset($data->permanent_address) ? $data->permanent_address : '' }}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="wfirstName2">Current Address</label>
                                            <p class="viewonlystyle">{{ isset($data->current_address) ? $data->current_address : '' }}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="wfirstName2">Reference</label>
                                            <p class="viewonlystyle">{{ isset($data->reference) ? $data->reference : '' }}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="wfirstName2">Entry by</label>
                                            @php
                                                $userprofile = session()->get('userinfo');
                                                $cur_userid = $userprofile->emp_id;
                                                if (isset($data->entry_user)) {
                                                    $get_emp_info = DB::table('employees')
                                                        ->where('emp_id', $data->entry_user)
                                                        ->first();
                                                    $entry_emp_name = $get_emp_info->emp_name;
                                                    $entry_emp_id = $get_emp_info->emp_id;
                                                } else {
                                                    $entry_emp_name = '';
                                                    $entry_emp_id = '';
                                                }
                                            @endphp
                                            <input type="text" class="form-control " id="" name=""
                                                   value="{{ $entry_emp_id . ' (' . $entry_emp_name . ')' }}" readonly
                                                   style="color: red;
                                        border: none !important;
                                        background: white;width: 350px;">
                                        </div>
                                    </div>

                                @endif

                            </div>

                        </section>
                        <!-- Step 2 -->
                        <h6></h6>
                        <section>
                            @if ($generalinfo_rights==true && $edit_std_info==true)
                                <div class="row">
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="wlastName2" id="fatherName">Religion<span
                                                    class="requiredstarcolor">*</span></label>
                                            <select name="religion" id="" class="form-control">
                                                <option value="Muslim"
                                                        @if (isset($data->religion)) @if ($data->religion == 'Muslim') selected @endif
                                                    @endif>Muslim</option>
                                                <option value="Christian"
                                                        @if (isset($data->religion)) @if ($data->religion == 'Christian') selected @endif
                                                    @endif>Christian</option>
                                                <option value="Hindu"
                                                        @if (isset($data->religion)) @if ($data->religion == 'Hindu') selected @endif
                                                    @endif>Hindu</option>
                                                <option value="Non Muslim"
                                                        @if (isset($data->religion)) @if ($data->religion == 'Non Muslim') selected @endif
                                                    @endif>Non Muslim</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-1">
                                        <div class="form-group">
                                            <label for="disability">Disability</label>
                                            <select id="disability" name="disability" class="form-control">
                                                <option value="No"
                                                        @if (isset($data->disability)) @if ($data->disability == 'No') selected @endif
                                                    @endif>No</option>
                                                <option value="Yes"
                                                        @if (isset($data->disability)) @if ($data->disability == 'Yes') selected @endif
                                                    @endif>Yes</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-1">
                                        <div class="form-group">
                                            <label for="wfirstName2">Blood Grp ID</label>
                                            <select name="blood_group_id" id="blood_group_id" class="form-control">
                                                <option value="">Select</option>
                                                <option value="1"
                                                        @if (isset($data->blood_group_id)) @if ($data->blood_group_id == '1') selected @endif
                                                    @endif>A+</option>
                                                <option value="2"
                                                        @if (isset($data->blood_group_id)) @if ($data->blood_group_id == '2') selected @endif
                                                    @endif>A -</option>
                                                <option value="3"
                                                        @if (isset($data->blood_group_id)) @if ($data->blood_group_id == '3') selected @endif
                                                    @endif>O +</option>
                                                <option value="4"
                                                        @if (isset($data->blood_group_id)) @if ($data->blood_group_id == '4') selected @endif
                                                    @endif>O -</option>
                                                <option value="5"
                                                        @if (isset($data->blood_group_id)) @if ($data->blood_group_id == '5') selected @endif
                                                    @endif>B +</option>
                                                <option value="6"
                                                        @if (isset($data->blood_group_id)) @if ($data->blood_group_id == '6') selected @endif
                                                    @endif>B -</option>
                                                <option value="7"
                                                        @if (isset($data->blood_group_id)) @if ($data->blood_group_id == '7') selected @endif
                                                    @endif>AB +</option>
                                                <option value="8"
                                                        @if (isset($data->blood_group_id)) @if ($data->blood_group_id == '8') selected @endif
                                                    @endif>AB -</option>
                                                <option value="9"
                                                        @if (isset($data->blood_group_id)) @if ($data->blood_group_id == '9') selected @endif
                                                    @endif>N/A</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-1">
                                        <div class="form-group">
                                            <label for="wfirstName2">Marital Status</label>
                                            <select class="custom-select form-control" id="marital_status"
                                                    name="marital_status">
                                                <option value="Single"
                                                        @if (isset($data->marital_status)) @if ($data->marital_status == 'Single') selected @endif
                                                    @endif>Single</option>
                                                <option value="Married"
                                                        @if (isset($data->marital_status)) @if ($data->marital_status == 'Married') selected @endif
                                                    @endif>Married</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="wfirstName2">Domicile Id</label>
                                            <select class="custom-select form-control" id="domicile_id" name="domicile_id">

                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="wfirstName2">Zone City Id</label>
                                            <select class="custom-select form-control" id="zone_city_id" name="zone_city_id">

                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-1">
                                        <div class="form-group">
                                            @php
                                                $country_list=DB::table('nationality')->get();
                                            @endphp
                                            <label for="wfirstName2">Nationality</label>
                                            <select class="custom-select form-control" id="nationality" name="nationality">
                                                <option value="">Select</option>
                                                @foreach ($country_list as $item)
                                                    <option value="{{ $item->nationality }}"
                                                            @if (isset($data->nationality)) @if ($data->nationality == $item->nationality) selected @endif
                                                        @endif>{{ $item->nationality }}</option>
                                                @endforeach

                                                @if (isset($data->nationality))
                                                    @if ($data->nationality =="Pakistan")
                                                        <option value="Pakistan" selected>Pakistan</option>
                                                    @endif
                                                @endif

                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="wfirstName2">Specialization</label>
                                            <select class="custom-select form-control" id="specialization_id"
                                                    name="specialization_id">
                                                <option value="">Select</option>
                                                <option value="5"
                                                        @if (isset($data->specialization_id)) @if ($data->specialization_id == '5') selected @endif
                                                    @endif>Power Systems</option>
                                                <option value="4"
                                                        @if (isset($data->specialization_id)) @if ($data->specialization_id == '4') selected @endif
                                                    @endif>Software Engineering</option>
                                                <option value="1"
                                                        @if (isset($data->specialization_id)) @if ($data->specialization_id == '1') selected @endif
                                                    @endif>Marketing</option>
                                                <option value="2"
                                                        @if (isset($data->specialization_id)) @if ($data->specialization_id == '2') selected @endif
                                                    @endif>Finance</option>
                                                <option value="3"
                                                        @if (isset($data->specialization_id)) @if ($data->specialization_id == '3') selected @endif
                                                    @endif>HRM</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-1">
                                        <div class="form-group">
                                            <label for="wfirstName2">Section</label>
                                            <select class="custom-select form-control" id="section" name="section">
                                                <option value="">Select</option>
                                                <option value="A"
                                                        @if (isset($data->section)) @if ($data->section == 'A') selected @endif
                                                    @endif>A</option>
                                                <option value="B"
                                                        @if (isset($data->section)) @if ($data->section == 'B') selected @endif
                                                    @endif>B</option>
                                                <option value="C"
                                                        @if (isset($data->section)) @if ($data->section == 'C') selected @endif
                                                    @endif>C</option>
                                                <option value="D"
                                                        @if (isset($data->section)) @if ($data->section == 'D') selected @endif
                                                    @endif>D</option>
                                                <option value="E"
                                                        @if (isset($data->section)) @if ($data->section == 'E') selected @endif
                                                    @endif>E</option>
                                                <option value="F"
                                                        @if (isset($data->section)) @if ($data->section == 'F') selected @endif
                                                    @endif>F</option>
                                                <option value="G"
                                                        @if (isset($data->section)) @if ($data->section == 'G') selected @endif
                                                    @endif>G</option>
                                                <option value="H"
                                                        @if (isset($data->section)) @if ($data->section == 'H') selected @endif
                                                    @endif>H</option>
                                                <option value="I"
                                                        @if (isset($data->section)) @if ($data->section == 'I') selected @endif
                                                    @endif>I</option>
                                                <option value="J"
                                                        @if (isset($data->section)) @if ($data->section == 'J') selected @endif
                                                    @endif>J</option>
                                                <option value="A1"
                                                        @if (isset($data->section)) @if ($data->section == 'A1') selected @endif
                                                    @endif>A1</option>
                                                <option value="A2"
                                                        @if (isset($data->section)) @if ($data->section == 'A2') selected @endif
                                                    @endif>A2</option>
                                                <option value="B1"
                                                        @if (isset($data->section)) @if ($data->section == 'B1') selected @endif
                                                    @endif>B1</option>
                                                <option value="B2"
                                                        @if (isset($data->section)) @if ($data->section == 'B2') selected @endif
                                                    @endif>B2</option>
                                                <option value="C1"
                                                        @if (isset($data->section)) @if ($data->section == 'C1') selected @endif
                                                    @endif>C1</option>
                                                <option value="C2"
                                                        @if (isset($data->section)) @if ($data->section == 'C2') selected @endif
                                                    @endif>C2</option>
                                                <option value="D1"
                                                        @if (isset($data->section)) @if ($data->section == 'D1') selected @endif
                                                    @endif>D1</option>
                                                <option value="D2"
                                                        @if (isset($data->section)) @if ($data->section == 'D2') selected @endif
                                                    @endif>D2</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="wfirstName2">Roll No / Seat No</label>
                                            <input type="text" name="roll_no" id="" class="form-control"
                                                   value="{{ isset($data->roll_no) ? $data->roll_no : '' }}">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="wfirstName2">Father Occupation</label>
                                            <input type="text" name="father_occupation" id="father_occupation"
                                                   value="{{ isset($data->father_occupation) ? $data->father_occupation : '' }}"
                                                   class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="wfirstName2">Father Work Place</label>
                                            <input type="text" name="father_workplace" id="father_workplace"
                                                   value="{{ isset($data->father_workplace) ? $data->father_workplace : '' }}"
                                                   class="form-control">
                                        </div>
                                    </div>
                                </div>
                            @else
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="wlastName2" id="fatherName">Religion<span
                                                    class="requiredstarcolor">*</span></label>
                                            <p class="viewonlystyle">{{ isset($data->religion) ? $data->religion : '' }}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="disability">Disability</label>
                                            <p class="viewonlystyle">{{ isset($data->disability) ? $data->disability : '' }}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="wfirstName2">Blood Group ID</label>
                                            @if (isset($data->blood_group_id))
                                                @if ($data->blood_group_id == '1')
                                                    <p class="viewonlystyle">A+</p>
                                                @endif
                                                @if ($data->blood_group_id == '2')
                                                    <p class="viewonlystyle">A -</p>
                                                @endif
                                                @if ($data->blood_group_id == '3')
                                                    <p class="viewonlystyle">O +</p>
                                                @endif
                                                @if ($data->blood_group_id == '4')
                                                    <p class="viewonlystyle">O -</p>
                                                @endif
                                                @if ($data->blood_group_id == '5')
                                                    <p class="viewonlystyle">B +</p>
                                                @endif
                                                @if ($data->blood_group_id == '6')
                                                    <p class="viewonlystyle">B -</p>
                                                @endif
                                                @if ($data->blood_group_id == '7')
                                                    <p class="viewonlystyle">AB +</p>
                                                @endif
                                                @if ($data->blood_group_id == '8')
                                                    <p class="viewonlystyle">AB -</p>
                                                @endif

                                                @if ($data->blood_group_id == '9')
                                                    <p class="viewonlystyle">N/A</p>
                                                @endif

                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="wfirstName2">Marital Status</label>
                                            <p class="viewonlystyle">{{ isset($data->marital_status) ? $data->marital_status : '' }}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="wfirstName2">Domicile Id</label>
                                            {{-- <select class="custom-select form-control" id="domicile_id" name="domicile_id">
                                            </select> --}}
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="wfirstName2">Zone City Id</label>
                                            {{-- <select class="custom-select form-control" id="zone_city_id" name="zone_city_id">
                                            </select> --}}
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="wfirstName2">Nationality</label>
                                            <p class="viewonlystyle">{{ isset($data->nationality) ? $data->nationality : '' }}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="wfirstName2">Specialization</label>
                                            @if (isset($data->specialization_id))

                                                @if ($data->specialization_id == '5')
                                                    <p class="viewonlystyle">Power Systems</p>
                                                @endif
                                                @if ($data->specialization_id == '4')
                                                    <p class="viewonlystyle">Software Engineering</p>
                                                @endif
                                                @if ($data->specialization_id == '1')
                                                    <p class="viewonlystyle">Marketing</p>
                                                @endif
                                                @if ($data->specialization_id == '2')
                                                    <p class="viewonlystyle">Finance</p>
                                                @endif
                                                @if ($data->specialization_id == '3')
                                                    <p class="viewonlystyle">HRM</p>
                                                @endif
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="wfirstName2">Section</label>
                                            <p class="viewonlystyle">{{ isset($data->section) ? $data->section : '' }}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="wfirstName2">Roll No / Seat No</label>
                                            <p class="viewonlystyle">{{ isset($data->roll_no) ? $data->roll_no : '' }}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="wfirstName2">Father Occupation</label>
                                            <p class="viewonlystyle">{{ isset($data->father_occupation) ? $data->father_occupation : '' }}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="wfirstName2">Father Work Place</label>
                                            <p class="viewonlystyle">{{ isset($data->father_workplace) ? $data->father_workplace : '' }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </section>
                        <!-- Step 3 -->
                        <h6></h6>
                        <section>
                            @if ($generalinfo_rights==true && $edit_std_info==true)

                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="wfirstName2">Guardian Name</label>
                                            <input type="text" name="guardian_name" id="guardian_name"
                                                   value="{{ isset($data->guardian_name) ? $data->guardian_name : '' }}"
                                                   class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="wfirstName2">Relation With Guardian</label>
                                            <input type="text" name="relation_with_guardian" id="relation_with_guardian"
                                                   value="{{ isset($data->relation_with_guardian) ? $data->relation_with_guardian : '' }}"
                                                   class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="wfirstName2">Filer / Non Filer</label>
                                            <select id="filer_non_filer" name="filer_non_filer" class="form-control">
                                                <option value="ATL"
                                                        @if (isset($data->filer_non_filer)) @if ($data->filer_non_filer == 'ATL') selected @endif
                                                    @endif>ATL</option>
                                                <option value="Non ATL"
                                                        @if (isset($data->filer_non_filer)) @if ($data->filer_non_filer == 'Non ATL') selected @endif
                                                    @endif>Non ATL</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="wfirstName2">Guardian Cell No</label>
                                            <input type="text" class="form-control" id="guardian_cell_no" maxlength="11"
                                                   value="{{ isset($data->guardian_cell_no) ? $data->guardian_cell_no : '' }}"
                                                   name="guardian_cell_no">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="wfirstName2">Guardian Email</label>
                                            <input type="text" class="form-control" id="guardian_email"
                                                   value="{{ isset($data->guardian_email) ? $data->guardian_email : '' }}"
                                                   name="guardian_email">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="wfirstName2">Guardian Nic</label>
                                            <input type="text" class="form-control" id="guardian_nic"
                                                   value="{{ isset($data->guardian_nic) ? $data->guardian_nic : '' }}"
                                                   name="guardian_nic" maxlength="16">
                                        </div>
                                    </div>
                                </div>
                            @else
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="wfirstName2">Guardian Name</label>
                                            <p class="viewonlystyle">{{ isset($data->guardian_name) ? $data->guardian_name : '' }}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="wfirstName2">Relation With Guardian</label>
                                            <p class="viewonlystyle">{{ isset($data->relation_with_guardian) ? $data->relation_with_guardian : '' }}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="wfirstName2">Filer / Non Filer</label>
                                            <p class="viewonlystyle">{{ isset($data->filer_non_filer) ? $data->filer_non_filer : '' }}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="wfirstName2">Guardian Cell No</label>
                                            <p class="viewonlystyle">{{ isset($data->guardian_cell_no) ? $data->guardian_cell_no : '' }}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="wfirstName2">Guardian Email</label>
                                            <p class="viewonlystyle">{{ isset($data->guardian_email) ? $data->guardian_email : '' }}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="wfirstName2">Guardian Nic</label>
                                            <p class="viewonlystyle">{{ isset($data->guardian_nic) ? $data->guardian_nic : '' }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </section>
                        <!-- Step 4 -->
                        @php
                            // Declare
                            // v_found number(2);
                            // v_admin_user varchar2(10);
                            // Begin
                            // select count(*) into v_found from employee_rights where page_no in (8514) and emp_id=:app_user;
                            // select admin_user into v_admin_user  from employees where emp_id=:app_user;
                            // if v_admin_user='Y' or v_found>=1 then
                            //     return(false);
                            // else
                            //     return(true);
                            // end if;
                            // end;
                             // Permission Check
                             $userprofile = session()->get('userinfo');
                            $admissionstatus_acl=DB::select("select count(*) as v_found from employee_rights where page_no in (8514) and emp_id='".$userprofile->emp_id."'");
                            $admissionstatus_acl_role=DB::select("select count(*) as v_found from aclon_role_rights where page_no in (8514) and role_id='".Auth::user()->role_id."'");
                            $admissionstatus_acl_admin=DB::select("select admin_user as v_admin_user  from employees where emp_id='".$userprofile->emp_id."'");
                            if ($admissionstatus_acl_admin[0]->v_admin_user=='Y' || $admissionstatus_acl[0]->v_found>=1 || $admissionstatus_acl_role[0]->v_found>=1) {
                                $admissionstatus_rights=true;
                            } else {
                                $admissionstatus_rights=false;
                            }
                            // Permission Check
                        @endphp
                        <h6></h6>
                        <section>
                            @if ($admissionstatus_rights==true && $edit_std_info==true)

                                <div class="row">

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="wfirstName2">Admission Type</label>
                                            <select class="custom-select form-control" id="admission_type"
                                                    name="admission_type">
                                                <option value="Merit"
                                                        @if (isset($data->admission_type)) @if ($data->admission_type == 'Merit') selected @endif
                                                    @endif>Merit</option>
                                                <option value="Self Finance"
                                                        @if (isset($data->admission_type)) @if ($data->admission_type == 'Self Finance') selected @endif
                                                    @endif>Self Finance</option>
                                                <option value="Sponsor"
                                                        @if (isset($data->admission_type)) @if ($data->admission_type == 'Sponsor') selected @endif
                                                    @endif>Sponsor</option>
                                                <option value="Donation"
                                                        @if (isset($data->admission_type)) @if ($data->admission_type == 'Donation') selected @endif
                                                    @endif>Donation</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="wfirstName2">Admission Status</label>
                                            <select class="custom-select form-control" id="admission_status"
                                                    name="admission_status">
                                                <option value="Confirmed"
                                                        @if (isset($data->admission_status)) @if ($data->admission_status == 'Confirmed') selected @endif
                                                    @endif>Confirmed</option>
                                                <option value="Provisional"
                                                        @if (isset($data->admission_status)) @if ($data->admission_status == 'Provisional') selected @endif
                                                    @endif>Provisional</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="wfirstName2">Academic Status</label>
                                            <select class="custom-select form-control" id="academic_status"
                                                    name="academic_status">
                                                <option value="Regular"
                                                        @if (isset($data->academic_status)) @if ($data->academic_status == 'Regular') selected @endif
                                                    @endif>Regular</option>
                                                <option value="Repeater"
                                                        @if (isset($data->academic_status)) @if ($data->academic_status == 'Repeater') selected @endif
                                                    @endif>Repeater</option>
                                                <option value="Hold"
                                                        @if (isset($data->academic_status)) @if ($data->academic_status == 'Hold') selected @endif
                                                    @endif>Hold</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="wfirstName2">Country Status</label>
                                            <select class="custom-select form-control" id="country_status"
                                                    name="country_status">
                                                <option value="Pakistan"
                                                        @if (isset($data->country_status)) @if ($data->country_status == 'Pakistan') selected @endif
                                                    @endif>Pakistan</option>
                                                <option value="Foreign"
                                                        @if (isset($data->country_status)) @if ($data->country_status == 'Foreign') selected @endif
                                                    @endif>Foreign</option>
                                                <option value="Saudi"
                                                        @if (isset($data->country_status)) @if ($data->country_status == 'Saudi') selected @endif
                                                    @endif>Saudi</option>
                                                <option value="Saudi-SF"
                                                        @if (isset($data->country_status)) @if ($data->country_status == 'Saudi-SF') selected @endif
                                                    @endif>Saudi-SF</option>
                                                <option value="Afghan"
                                                        @if (isset($data->country_status)) @if ($data->country_status == 'Afghan') selected @endif
                                                    @endif>Afghan</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="wfirstName2">Ledger Currency</label>
                                            <select class="custom-select form-control" id="ledger_currency"
                                                    name="ledger_currency">
                                                <option value="Rs"
                                                        @if (isset($data->ledger_currency)) @if ($data->ledger_currency == 'Rs') selected @endif
                                                    @endif>Rs</option>
                                                <option value="$"
                                                        @if (isset($data->ledger_currency)) @if ($data->ledger_currency == "$") selected @endif
                                                    @endif>$</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="wfirstName2">Entry Test Per</label>
                                            <input type="text" class="form-control" id="entry_test_per"
                                                   value="{{ isset($data->entry_test_per) ? $data->entry_test_per : '' }}"
                                                   name="entry_test_per">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="wfirstName2">Entry Test Date</label>
                                            <input type="date" class="form-control" id="entry_test_date"
                                                   value="{{ isset($data->entry_test_date) ? date('Y-m-d', strtotime($data->entry_test_date)) : '' }}"
                                                   name="entry_test_date">
                                        </div>
                                    </div>
                                </div>
                            @else
                                <div class="row">

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="wfirstName2">Admission Type</label>
                                            <p class="viewonlystyle">{{ isset($data->admission_type) ? $data->admission_type : '' }}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="wfirstName2">Admission Status</label>
                                            <p class="viewonlystyle">{{ isset($data->admission_status) ? $data->admission_status : '' }}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="wfirstName2">Academic Status</label>
                                            <p class="viewonlystyle">{{ isset($data->academic_status) ? $data->academic_status : '' }}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="wfirstName2">Country Status</label>
                                            <p class="viewonlystyle">{{ isset($data->country_status) ? $data->country_status : '' }}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="wfirstName2">Ledger Currency</label>
                                            <p class="viewonlystyle">{{ isset($data->ledger_currency) ? $data->ledger_currency : '' }}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="wfirstName2">Entry Test Per</label>
                                            <p class="viewonlystyle">{{ isset($data->entry_test_per) ? $data->entry_test_per : '' }}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="wfirstName2">Entry Test Date</label>

                                            <p class="viewonlystyle">{{ isset($data->entry_test_date) ? date('Y-m-d', strtotime($data->entry_test_date)) : '' }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </section>
                        <!-- Step 5 -->
                        <h6></h6>
                        <section>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="t-Region-header">
                                        <div class="t-Region-headerItems t-Region-headerItems--title">
                                            <span class="t-Region-headerIcon"><span class="t-Icon "
                                                                                    aria-hidden="true"></span></span>
                                            <h2 class="t-Region-title" id="R118495986886790601_heading"
                                                style="font-size: 1.2rem;">Academic Detail
                                            </h2>
                                        </div>
                                    </div>
                                    <div class="t-Region-bodyWrap">
                                        <div class="t-Region-body">
                                            <div id="report_118495986886790601_catch">
                                                <div class="t-Report t-Report--stretch t-Report--altRowsDefault t-Report--rowHighlightOff"
                                                     id="report_R118495986886790601" data-region-id="R118495986886790601">
                                                    <div class="t-Report-wrap">
                                                        <div class="t-Report-tableWrap">
                                                            <table class="t-Report-report" aria-label="Academic Detail">
                                                                <thead>
                                                                <tr>
                                                                    <th style="background:#f8f9fa;color:black;"
                                                                        class="t-Report-colHead" align="left"
                                                                        id="SNO">Sno</th>
                                                                    <th style="background:#f8f9fa;color:black;"
                                                                        class="t-Report-colHead" align="left"
                                                                        id="QUALIFICATION">Qualification</th>
                                                                    <th style="background:#f8f9fa;color:black;"
                                                                        class="t-Report-colHead" align="left"
                                                                        id="SPECIALIZATION">Specialization</th>
                                                                    <th style="background:#f8f9fa;color:black;"
                                                                        class="t-Report-colHead" align="left"
                                                                        id="INSTITUTE">Institute</th>
                                                                    <th style="background:#f8f9fa;color:black;"
                                                                        class="t-Report-colHead" align="left"
                                                                        id="BOARD">Board/University</th>
                                                                    <th style="background:#f8f9fa;color:black;"
                                                                        class="t-Report-colHead" align="left"
                                                                        id="EXAM_ROLLNO">Exam Rollno</th>
                                                                    <th style="background:#f8f9fa;color:black;"
                                                                        class="t-Report-colHead" align="center"
                                                                        id="PASSING_YEAR">Passing Year</th>
                                                                    <th style="background:#f8f9fa;color:black;"
                                                                        class="t-Report-colHead" align="left"
                                                                        id="ANNUAL_SUPPLY">Annual Supply</th>
                                                                    <th style="background:#f8f9fa;color:black;"
                                                                        class="t-Report-colHead" align="right"
                                                                        id="OBTAINED_MARKS">Obtained Marks</th>
                                                                    <th style="background:#f8f9fa;color:black;"
                                                                        class="t-Report-colHead" align="center"
                                                                        id="TOTAL_MARKS">Total Marks</th>
                                                                    <th style="background:#f8f9fa;color:black;"
                                                                        class="t-Report-colHead" align="right"
                                                                        id="PER">%age</th>
                                                                    <th style="background:#f8f9fa;color:black;"
                                                                        class="t-Report-colHead" align="right"
                                                                        id="GPA">GPA</th>
                                                                </tr>
                                                                </thead>
                                                                <tbody>
                                                                @php
                                                                    if (isset($student_id)) {
                                                                        $student_academic_details_list = DB::table('student_academic_detail')
                                                                            ->where('student_id', $student_id)
                                                                            ->orderby('sno','asc')
                                                                            ->get();
                                                                    } else {
                                                                        $student_academic_details_list = [];
                                                                    }
                                                                @endphp

                                                                @forelse ($student_academic_details_list as $key=>$item)
                                                                    <tr>
                                                                        <td class="t-Report-cell" headers="SNO">
                                                                            {{ $item->sno }}</td>
                                                                        <td class="t-Report-cell"
                                                                            headers="QUALIFICATION">
                                                                            @php
                                                                                if (isset($item->eligibility_id)) {
                                                                                    $get_eligibility_data = DB::table('eligibility_crieteria')
                                                                                        ->where('eligibility_id', $item->eligibility_id)
                                                                                        ->first();
                                                                                    $eligibility = $get_eligibility_data->eligibility;
                                                                                } else {
                                                                                    $eligibility = '';
                                                                                }
                                                                            @endphp
                                                                            {{ $eligibility }}
                                                                        </td>
                                                                        <td class="t-Report-cell"
                                                                            headers="SPECIALIZATION">
                                                                            {{ $item->specialization }}
                                                                        </td>
                                                                        <td class="t-Report-cell" headers="INSTITUTE">
                                                                            {{ $item->institute }}
                                                                        </td>
                                                                        <td class="t-Report-cell" headers="BOARD">
                                                                            {{ $item->board }}</td>
                                                                        <td class="t-Report-cell"
                                                                            headers="EXAM_ROLLNO">
                                                                            {{ $item->exam_rollno }}
                                                                        </td>
                                                                        <td class="t-Report-cell" align="center"
                                                                            headers="PASSING_YEAR">
                                                                            {{ $item->passing_year }}</td>
                                                                        <td class="t-Report-cell"
                                                                            headers="ANNUAL_SUPPLY">
                                                                            {{ $item->annual_supply }}
                                                                        </td>
                                                                        <td class="t-Report-cell" align="right"
                                                                            headers="OBTAINED_MARKS">
                                                                            {{ $item->obtained_marks }}</td>
                                                                        <td class="t-Report-cell" align="right"
                                                                            headers="TOTAL_MARKS">
                                                                            {{ $item->total_marks }}</td>
                                                                        <td class="t-Report-cell" align="right"
                                                                            headers="PER">
                                                                            @php
                                                                                $std_per=($item->obtained_marks != 0 && $item->total_marks !=0) ? $item->obtained_marks / $item->total_marks * 100 : null;
                                                                            @endphp
                                                                            {{ ($std_per != 0) ? number_format($std_per, 2) : '' }}
                                                                        </td>
                                                                        <td class="t-Report-cell" align="right"
                                                                            headers="GPA"> {{ $item->gpa }}</td>
                                                                    </tr>
                                                                @empty

                                                                    <tr>
                                                                        <td colspan="11">No Record</td>
                                                                    </tr>
                                                                @endforelse
                                                                </tbody>
                                                            </table>
                                                            <br>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <table role="presentation" cellspacing="0" cellpadding="0" border="0"
                                                   width="100%">
                                                <tbody>
                                                <tr>
                                                    <td align="right">
                                                        @if (isset($student_id))
                                                            @php
                                                                $userprofile = session()->get('userinfo');
                                                                $academic_acl=DB::select("select count(*) as v_found from employee_rights where page_no in (8512,8513) and emp_id='".$userprofile->emp_id."'");
                                                                $academic_acl_role=DB::select("select count(*) as v_found from aclon_role_rights where page_no in (8512,8513) and role_id='".Auth::user()->role_id."'");
                                                                $academic_acl_admin=DB::select("select admin_user as v_admin_user  from employees where emp_id='".$userprofile->emp_id."'");
                                                                if ($academic_acl_admin[0]->v_admin_user=='Y' || $academic_acl[0]->v_found>=1 || $academic_acl_role[0]->v_found>=1) {
                                                                    $academic_rights=true;
                                                                } else {
                                                                    $academic_rights=false;
                                                                }
                                                            @endphp
                                                            {{-- {{ $academic_acl_admin[0]->v_admin_user , $academic_acl[0]->v_found}} --}}
                                                            @if ($academic_rights==true && $edit_std_info==true)
                                                                <a href="{{ route('student-academic-details') }}?id={{ base64_encode($student_id) }}"
                                                                   class="btn btn-primary"
                                                                   style="margin-bottom: 15px;">Add / Edit Academic
                                                                    Detail</a>
                                                            @endif
                                                        @endif
                                                    </td>
                                                </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <!-- Step 6 -->
                        <h6></h6>
                        <section>
                            <div class="row">
                                @php
                                    $std_degree_userRights = User::userhaspermission(10144);
                                @endphp
                                @if ($std_degree_userRights==true && $edit_std_info==true)
                                    <div class="col-md-4">
                                        @php
                                            if (isset($data->student_id)) {
                                                $std_degree_get=DB::table('students_enrollment')->where('student_id',$data->student_id)->first();
                                                $degree_list=DB::table('degree_title')->where('faculty_id',$data->faculty_id)->orderby('id','asc')->get();
                                            }else {
                                                $degree_list=[];
                                            }
                                        @endphp
                                        <label for="wfirstName2">Select Degree Title</label>
                                        <select class="custom-select form-control" id="degree_title_id" name="degree_title_id">
                                            <option value="">Select</option>
                                            @foreach ($degree_list as $item)
                                                <option value="{{ $item->id }}"
                                                        @if (isset($std_degree_get->degree_title_id)) @if ($std_degree_get->degree_title_id == $item->id) selected @endif
                                                    @endif>{{ $item->degree_title }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-8"></div>
                                @else
                                @endif
                                <div class="col-md-8">
                                    <div class="form-group">
                                        {{-- <label for="wfirstName2">Student Documents</label>
                                        <input type="file" class="form-control" id="student_documents"
                                            name="student_documents[]" multiple> --}}
                                        <div>
                                            @php
                                                $std_degree_add_userRights = User::userhaspermission(10148);
                                            @endphp
                                            @if ($std_degree_add_userRights==true && $edit_std_info==true)
                                                <label style="font-size: 14px;">
                                                    <span style='color:navy;font-weight:bold'>Attachment Instructions :</span>
                                                </label>
                                                <ul>
                                                    <li>
                                                        Allowed only files with extension (jpg, pdf, jpeg)
                                                    </li>
                                                    <li>
                                                        you can select files from different folders
                                                    </li>
                                                </ul>

                                                <input type="file" name="student_documents[]" id="" multiple
                                                       accept="image/*, application/pdf," style="border: none !important;">
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4"></div>
                                <div class="col-md-4">
                                    @php
                                        if (isset($data->student_id)) {
                                            $std_attachments_get=DB::table('students_enrollment')->where('student_id',$data->student_id)->first();
                                        }
                                    @endphp
                                    <table>
                                        <tbody>
                                        @php
                                            $std_attach_userRights = User::userhaspermission(10143);
                                        @endphp
                                        @if (isset($std_attachments_get->attachments) && isset($std_attachments_get))
                                            @php
                                                $attachments = json_decode($std_attachments_get->attachments);
                                                // var_dump($attachments);

                                            @endphp
                                            @if ($std_attach_userRights==true && $edit_std_info==true)
                                                <tr>
                                                    <td><a href="javascript:void(0)" style="margin-bottom: 15px;" class="btn-sm btn btn-danger pull-right" id="delete-selected">Delete</a></td>
                                                    <td></td>
                                                </tr>
                                            @endif

                                            <tr>
                                                <th>
                                                    @if ($std_attach_userRights==true && $edit_std_info==true)
                                                        <input type="checkbox" id="checkedAll" class="largerCheckbox">
                                                    @endif

                                                </th>
                                                <th>Attachment</th>
                                            </tr>
                                            @foreach ($attachments as $item)
                                                <tr>
                                                    @php
                                                        $extension = explode('.', $item);
                                                    @endphp
                                                    <td>
                                                        @if ($std_attach_userRights==true && $edit_std_info==true)
                                                            <input type="checkbox" class="delete-checkbox checkSingle largerCheckbox" value="{{ $item }}">
                                                        @endif
                                                    </td>
                                                    {{-- <input type="hidden" name="student_documents[]" value="{{ url('/').'/public/students/university/'.$student_id.'/'.$item }}"> --}}
                                                    @if (strcmp($extension[1], 'pdf') !== 0)
                                                        <td><a href="{{ url('/') . '/public/students/university/' . $student_id . '/' . $item }}"
                                                               target="_blank"><i class='fa fa-image'
                                                                                  style='font-size:48px;'></i></a></td>
                                                        <td>{{ $item }}</td>
                                                    @else
                                                        <td><a href="{{ url('/') . '/public/students/university/' . $student_id . '/' . $item }}"
                                                               target="_blank"><i class='fas fa-file-pdf'
                                                                                  style='font-size:48px;color:red'></i></a></td>
                                                        <td>{{ $item }}</td>
                                                    @endif


                                                </tr>
                                            @endforeach
                                        @endif


                                        </tbody>
                                    </table>
                                </div>

                            </div>
                        </section>

                    </form>
                </div>
            </div>
        </div>
    </div>
    {{-- </form> --}}







    {{--        <div class="modal bs-example-modal-lg modal_student_search" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" style="display: none;">--}}
    {{--            <div class="modal-dialog modal-xl">--}}
    {{--                <div class="modal-content">--}}
    {{--                    <div class="modal-header">--}}
    {{--                        <h4 class="modal-title" id="myLargeModalLabel"><b>Student Search ..........</b></h4>--}}
    {{--                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>--}}
    {{--                    </div>--}}

    {{--                    <div class="modal-body">--}}
    {{--                        <h4>Student Searching</h4>--}}
    {{--                        <p style="color:#800000">This page is used to search stuents for related task, and you can search only those students for which you have grant access.</p>--}}

    {{--                        <div class="row">--}}
    {{--                            <button class="btn btn-primary all_student_report">Report</button>--}}
    {{--                            <button class="btn btn-primary">Reset</button>--}}

    {{--                        </div>--}}

    {{--                        <div class="row">--}}
    {{--                            <div class="col-md-4">--}}
    {{--                                <div class="form-group">--}}
    {{--                                    <label class="control-label">Search Student by name,Class Code,ID</label>--}}
    {{--                                    <input type="text"  id="code_id_name" name="code_id_name" class="form-control" placeholder="Search Student by name,Class Code,ID">--}}
    {{--                                </div>--}}
    {{--                            </div>--}}
    {{--                            <div class="col-md-3">--}}
    {{--                                <div class="form-group">--}}
    {{--                                    <label class="control-label">Search Student by Father Name</label>--}}
    {{--                                    <input type="text" id="f_name" class="form-control" placeholder="Search Student by Father Name">--}}
    {{--                                </div>--}}
    {{--                            </div>--}}

    {{--                            <div class="col-md-3">--}}
    {{--                                <div class="form-group">--}}
    {{--                                    <label for="wfirstName2">Student Status </label>--}}
    {{--                                    <select class="custom-select form-control" id="status"--}}
    {{--                                            name="country_status">--}}
    {{--                                        <option value="" selected="selected">All</option>--}}
    {{--                                        <option value="Active">Active</option>--}}
    {{--                                        <option value="Non_Active">Non Active</option>--}}

    {{--                                    </select>--}}
    {{--                                </div>--}}
    {{--                            </div>--}}
    {{--                            <div class="col-md-2">--}}
    {{--                                <div class="m-t-25">--}}
    {{--                                <button class="btn btn-primary" id="filter_stud">Search</button>--}}
    {{--                                </div>--}}
    {{--                                </div>--}}
    {{--                        </div>--}}
    {{--                    </div>--}}

    {{--<div id="studentsContainer">--}}



    {{--</div>--}}

    {{--                    <div class="modal-footer">--}}
    {{--                        <button type="button" class="btn btn-danger waves-effect text-left" data-dismiss="modal">Close</button>--}}
    {{--                    </div>--}}
    {{--                </div>--}}
    {{--            </div>--}}
    {{--        </div>--}}

    {{--    <div class="modal bs-example-modal-lg modal_student_report" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" style="display: none;">--}}
    {{--        <div class="modal-dialog modal-xl">--}}
    {{--            <div class="modal-content">--}}
    {{--                <div class="modal-header">--}}
    {{--                    <h4 class="modal-title" id="myLargeModalLabel"><b>Student Search ..........</b></h4>--}}
    {{--                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>--}}
    {{--                </div>--}}
    {{--             --}}
    {{--                <div class="modal-footer">--}}
    {{--                    <button type="button" class="btn btn-danger waves-effect text-left" data-dismiss="modal">Close</button>--}}
    {{--                </div>--}}
    {{--            </div>--}}
    {{--        </div>--}}
    {{--    </div>--}}
    @php
        $conditions = [
        $updateallinfo_rights && $generalinfo_rights && $edit_std_info,
        $generalinfo_rights && $edit_std_info,
        $userRights_edit_enrolment_no && $edit_std_info,
        $admissionstatus_rights && $edit_std_info,
        $std_degree_userRights && $edit_std_info,
        $std_degree_add_userRights && $edit_std_info,
        $std_attach_userRights && $edit_std_info,
    ];
    $showButton = in_array(true, $conditions);
    @endphp
@endsection


@section('script')

    <script src="{{ asset('public/assets/node_modules/wizard/jquery.steps.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/wizard/jquery.validate.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/sweetalert2/dist/sweetalert2.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/dropify/dist/js/dropify.min.js') }}"></script>

    <script src="{{ asset('public/assets/node_modules/inputmask/dist/min/jquery.inputmask.bundle.min.js') }}"></script>

    @if($showButton)
        <script>
            $(document).ready(function() {
                $('.profiledatasubmit').show();
            });
        </script>
    @else
        <script>
            $(document).ready(function() {
                $('.profiledatasubmit').hide();
                $('[href="#finish"]').hide();
            });

        </script>
    @endif




    @if (isset($show_all_view))
        @if ($show_all_view == true)
            <script>
                $('.t-Body-title').show();
                $('.profiledata').show();
            </script>
        @endif
    @endif
    <script>
        $('#example23').DataTable({
            dom: 'Bfrtip',
            buttons: [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]
        });
        $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');


        $(document).ready(function() {

            $(".steps ul li:not(:first-child)").removeClass("disabled");
            $(".steps ul li:not(:first-child)").addClass("done");

            $(".international-inputmask").inputmask("+9(999)999-9999"),

                // Basic
                $('.dropify').dropify();

            //Disable previous days
            var dtToday = new Date();

            var month = dtToday.getMonth() + 1;
            var day = dtToday.getDate();
            var year = dtToday.getFullYear();
            if (month < 10)
                month = '0' + month.toString();
            if (day < 10)
                day = '0' + day.toString();

            var maxDate = year + '-' + month + '-' + day;

            //alert(maxDate);
            $('#startDate').attr('min', maxDate);
            $('#endDate').attr('min', maxDate);

        });

        var form = $(".validation-wizard").show();

        $(".validation-wizard").steps({
            headerTag: "h6",
            bodyTag: "section",
            transitionEffect: "fade",
            titleTemplate: '<span class="step">#index#</span> #title#',
            labels: {
                finish: "Submit"
            },
            onStepChanging: function(event, currentIndex, newIndex) {
                return currentIndex > newIndex || !(3 === newIndex && Number($("#age-2").val()) < 18) && (
                    currentIndex < newIndex && (form.find(".body:eq(" + newIndex + ") label.error")
                        .remove(), form.find(".body:eq(" + newIndex + ") .error").removeClass("error")),
                        form
                            .validate().settings.ignore = ":disabled,:hidden", form.valid())
            },
            onFinishing: function(event, currentIndex) {
                return form.validate().settings.ignore = ":disabled", form.valid()
            },
            onFinished: function(event, currentIndex) {
                //Swal.fire("Form Submitted!", "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed lorem erat eleifend ex semper, lobortis purus sed.");
                $("#empForm").submit();
            }
        }), $(".validation-wizard").validate({
            ignore: "input[type=hidden]",
            errorClass: "text-danger",
            successClass: "text-success",
            highlight: function(element, errorClass) {
                $(element).removeClass(errorClass)
            },
            unhighlight: function(element, errorClass) {
                $(element).removeClass(errorClass)
            },
            errorPlacement: function(error, element) {
                error.insertAfter(element)
            },
            rules: {
                email: {
                    email: !0
                }
            }
        })

        $("#searchBtn").click(function() {
            var searchInput = $("#search").val();

            if (searchInput.length > 2) {
                $("#searchEmpForm").submit();
            } else {
                $("#searchError").html('Type minimum 3 characters.');
            }
        });

        // Check Validation

        $(document).ready(function() {
            $(".alert-success").delay(2000).slideUp(300);
        });
    </script>
    @if (isset($_GET['academic_detail_tab']))
        <script>
            $(document).ready(function() {

                // setTimeout(function() {
                $("#empForm-t-4").click();
                // }, 100);

            });
        </script>
    @endif
    // Ajax  Start
    <script type="text/javascript">
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $(document).ready(function() {
            //Get Get Program by projectid

            $('.getprogrambyprojectid').on('change', function(e) {
                var project_id = $(this).val();
                $.ajax({
                    url: "{{ route('get-program-by-projectid') }}",
                    type: "POST",
                    data: {
                        project_id: project_id
                    },
                    success: function(data) {
                        $('.getsemesterclassbyprogramid').empty();
                        $('.getclasscodebysemesterclassid').empty();
                        $('.showclasscodes').empty();
                        $('.getsemesterclassbyprogramid').append(
                            '<option value="">Select</option>');
                        $('.getclasscodebysemesterclassid').append(
                            '<option value="">Select</option>');
                        $('.showclasscodes').append('<option value="">Select</option>');
                        $.each(data.programs_list, function(index, programs) {
                            $('.getsemesterclassbyprogramid').append('<option value="' +
                                programs.program_id + '">' + programs
                                    .program_short_name + '</option>');
                        })
                    }
                })
            });

            // Get Semester Class By programid
            $('.getsemesterclassbyprogramid').on('change', function(e) {
                var program_id = $(this).val();
                var project_id = $('.getprogrambyprojectid').val();
                $.ajax({
                    url: "{{ route('get-semesterclass-by-programid') }}",
                    type: "POST",
                    data: {
                        project_id: project_id,
                        program_id: program_id
                    },
                    success: function(data) {
                        $('.getclasscodebysemesterclassid').empty();
                        $('.showclasscodes').empty();
                        $('.getclasscodebysemesterclassid').append(
                            '<option value="">Select</option>');
                        $('.showclasscodes').append('<option value="">Select</option>');
                        $.each(data.semesters_list, function(index, semesters) {
                            $('.getclasscodebysemesterclassid').append(
                                '<option value="' + semesters.semester_id + '">' +
                                semesters.semester_name + '</option>');
                        })
                    }
                })
            });

            // Get Class Code By SemesterClass
            $('.getclasscodebysemesterclassid').on('change', function(e) {

                var project_id = $('.getprogrambyprojectid').val();
                var program_id = $('.getsemesterclassbyprogramid').val();
                var semester_id = $(this).val();

                $.ajax({
                    url: "{{ route('get-classcode-by-semesterclass') }}",
                    type: "POST",
                    data: {
                        project_id: project_id,
                        program_id: program_id,
                        semester_id: semester_id
                    },
                    success: function(data) {
                        $('.showclasscodes').empty();
                        $('.showclasscodes').append('<option value="">Select</option>');
                        $.each(data.classcodes_list, function(index, classcodes) {
                            $('.showclasscodes').append('<option value="' + classcodes
                                    .class_code_id + '">' + classcodes.class_code +
                                '</option>');
                        })
                    }
                })
            });
        });
    </script>

    {{-- // Ajax  End  --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <script>
        $(document).ready(function() {

            $("#checkedAll").change(function() {
                if (this.checked) {
                    $(".checkSingle").each(function() {
                        this.checked=true;
                    });
                } else {
                    $(".checkSingle").each(function() {
                        this.checked=false;
                    });
                }
            });

            $(".checkSingle").click(function () {
                if ($(this).is(":checked")) {
                    var isAllChecked = 0;

                    $(".checkSingle").each(function() {
                        if (!this.checked)
                            isAllChecked = 1;
                    });

                    if (isAllChecked == 0) {
                        $("#checkedAll").prop("checked", true);
                    }
                }
                else {
                    $("#checkedAll").prop("checked", false);
                }
            });
        });





        $('#delete-selected').click(function() {

            var student_id=$('#search_student').val();
            var selectedItems = [];
            $('.delete-checkbox:checked').each(function() {
                selectedItems.push($(this).val());
            });
            // Perform AJAX request to delete the selected items
            $.ajax({
                url: "{{ url('/studentcenter/profile/delete/attachments') }}",
                type: "GET",
                data: {
                    'selectedItems': selectedItems,
                    'student_id': student_id,
                },
                success: function(response) {
                    if (response.success) {
                        // Perform any necessary actions on success
                        // (e.g., remove the deleted items from the UI)
                        toastr.options = {
                            "showDuration": "300",
                            "hideDuration": "6000",
                            "timeOut": "9000",
                        }
                        toastr.error('Deleted Successfully.');
                        $('.delete-checkbox:checked').closest('tr').remove();
                    }
                    if (response.error) {
                        toastr.options = {
                            "showDuration": "300",
                            "hideDuration": "6000",
                            "timeOut": "9000",
                        }
                        toastr.error('First, check the attachment, and then press the delete button.');
                    }
                }
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            $(".profiledatasubmit").click(function(e) {
                e.preventDefault(); // Prevent the default button behavior (form submission)

                // Trigger form submission
                $("#empForm").submit();
            });
        });
    </script>

@endsection
