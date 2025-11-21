@extends('layout.main')
@section('title', 'Create Collage Student')

@section('main')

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
            margin-left: 21px;
        }
        .select2 .selection{
            font-size: 12px;
            font-weight: 400;
        }
        .select2-results__option{
            font-size: 12px;
            font-weight: 400;
        }

        /* *** WIZARD *** */
        #empForm-t-0 .step,#empForm-t-1 .step,#empForm-t-2 .step,#empForm-t-3 .step,#empForm-t-4 .step,#empForm-t-5 .step,#empForm-t-6 .step{
            text-indent: -9999px;
            line-height: 0; /* Collapse the original line */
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
            content: 'Student Fee Package';
            text-indent: 0;
            display: block;
            line-height: initial;
        }

        #empForm-t-6 .step:after {
            content: 'Today Enrolled Students List';
            text-indent: 0;
            display: block;
            line-height: initial;
        }


        .wizard-content .wizard.wizard-circle>.steps .step {
            width: 195px;
            font-weight: 500;
            height: 39px;
            line-height: 7px !important;
            border: 3px solid #F3F3F3;
            font-size: 0.8rem;
            border-radius: unset;
        }
        .steps ul{
            margin-left: -73px!important;
        }
        /* *** WIZARD *** */

    </style>
    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item">Create Collage Student</li>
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
                                <h4 class="card-title heading-blue">Create Collage Student</h4>
                            </td>
                            <td align="right">
                                {{-- <button class="t-Button t-Button--icon t-Button--iconLeft t-Button--link t-Button--hot"
                                    type="button" id="B89589118338654234">
                                    <span class="fa fa-file" aria-hidden="true"></span>
                                    <span class="t-Button-label">Clear To Enroll New Student</span>
                                </button> --}}
                                <a href="{{ url('/studentcenter/profile/create') }}" class="btn btn-primary mb-2">
                                    <span class="fa fa-file" aria-hidden="true"></span>
                                    <span class="t-Button-label">Clear To Enroll New Student</span>
                                </a>
                            </td>
                        </tr>
                        </tbody>
                    </table>
                    <div class="row m-2 pt-4">
{{--                        <div class="col-md-2">--}}
{{--                            <div class="form-group">--}}
{{--                                <label for="wlastName2">Search Inquiry ID</label>--}}
{{--                                <form action="{{ url('studentcenter/profile/create') }}" method="GET">--}}
{{--                                    <input type="text" class="form-control inquiry_id_check keyupupperinput" id="search"--}}
{{--                                           name="search" required value="{{ isset($search_iquiry_id) ? $search_iquiry_id : '' }}">--}}
{{--                                </form>--}}
{{--                            </div>--}}
{{--                        </div>--}}
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="wlastName2">Year <span class="requiredstarcolor">*</span></label>
                                <input type="text" class="form-control required year_check keyupupperinput"
                                       id="year" name="year" value="{{ date('Y') }}">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="wlastName2">Student ID</label>
                                <input type="text" class="form-control std_id_check" id="search" name="search"
                                       disabled>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="wlastName2">Status</label>
                                <input type="text" class="form-control" id="search" name="search" value="Active"
                                       readonly style="color: red;font-weight: 600;">
                            </div>
                        </div>
{{--                        @if(isset($_GET['search']) && $_GET['search'])--}}
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="wlastName2">Project</label>
                                    @php
                                        $emp_id = Auth::user()->emp_id;
                                        // $projects_list=DB::table('projects')->where('project_status','Active')->get();
                                        $projects_list=DB::select("select project,project_id
                                        from projects
                                        where project_id in (select project_id from table(populate_projects('$emp_id')))
                                        order by project_id");

                                       // dd($inquiry_data);
                                    @endphp

                                    <select class="form-control project_check onchangeupperinput getprogrambyprojectid select2" id="search" name="search">
                                        <option value="">Select</option>
                                        @foreach ($projects_list as $item)
                                            <option value="{{ $item->project_id }}">{{ $item->project }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
{{--                        @endif--}}
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="wlastName2">Program</label>
                                <select class="form-control program_check onchangeupperinput getsemesterclassbyprogramid select2" id="search2" name="search2">
                                    <option value="" selected>Select</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="wlastName2">Semester/Class</label>
                                <select class="form-control semester_class_check onchangeupperinput getclasscodebysemesterclassid select2" id="search3"
                                        name="search">
                                    <option value="" selected>Select</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="wlastName2">Class Code (Package Req to Show) <span
                                        class="requiredstarcolor">*</span></label>
                                <select class="form-control required class_code_check onchangeupperinput showclasscodes select2" id="search4"
                                        name="search">
                                    <option value="" selected>Select</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-12">
            <div class="card wizard-content">
                <div class="card-body" style="background: #fff;">
                    <form action="{{ route('college-profile-store') }}" id="empForm" class="validation-wizard wizard-circle"
                          method="post" enctype="multipart/form-data">
                        @csrf

                        <!-- Step 1 -->
                        <h6></h6>
                        <section>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="wlastName2">Student Name <span
                                                class="requiredstarcolor">*</span></label>
                                        <input type="text" class="form-control required check_validation_upper_inputs"
                                               id="" name="student_name" value="{{ isset($data->student_name) ? $data->student_name : '' }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="wdate2">Father Name <span class="requiredstarcolor">*</span></label>
                                        <input type="text" class="form-control required check_validation_upper_inputs"
                                               id="" name="father_name" value="{{ isset($data->father_name) ? $data->father_name : '' }}">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Admission Date <span
                                                class="requiredstarcolor">*</span></label>
                                        <input type="date" class="form-control required check_validation_upper_inputs"
                                               id="" name="admission_date" value="{{ date('Y-m-d') }}">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wlastName2">Date of Birth</label>
                                        <input type="date" class="form-control check_validation_upper_inputs"
                                               id="" name="dob" value="{{ isset($data->dob) ? date('Y-m-d', strtotime($data->dob)) : '' }}">
                                    </div>
                                </div>
                                <div class="col-md-2">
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
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Enrollment No</label>
                                        <input type="text" class="form-control check_validation_upper_inputs"
                                               id="" name="reg_no">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">GR No</label>
                                        <input type="text" class="form-control check_validation_upper_inputs"
                                               id="" name="gr_no">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Student Passport No</label>
                                        <input type="text" class="form-control check_validation_upper_inputs"
                                               id="" name="student_passport_no">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Office Phone No</label>
                                        <input type="text" class="form-control check_validation_upper_inputs"
                                               id="" name="office_phone_no">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">House Phone No</label>
                                        <input type="text" class="form-control check_validation_upper_inputs"
                                               id="" name="house_phone_no" value="{{ isset($data->house_phone_no) ? $data->house_phone_no : '' }}">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Fax No</label>
                                        <input type="text" class="form-control check_validation_upper_inputs"
                                               id="" name="fax_no">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Student Cell No <span
                                                class="requiredstarcolor">*</span></label>
                                        <input type="text" class="form-control required check_validation_upper_inputs"
                                               id="" name="student_cell_no" value="{{ isset($data->student_cell_no) ? $data->student_cell_no : '' }}">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Student Nic</label>
                                        <input type="text" class="form-control check_validation_upper_inputs"
                                               id="" name="student_nic" maxlength="16" value="{{ isset($data->student_nic) ? $data->student_nic : '' }}">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Student Email</label>
                                        <input type="email" class="form-control check_validation_upper_inputs"
                                               id="" name="student_email" value="{{ isset($data->student_email) ? $data->student_email : '' }}">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Father Cell No</label>
                                        <input type="text" class="form-control check_validation_upper_inputs"
                                               id="" name="father_cell_no" value="{{ isset($data->father_cell_no) ? $data->father_cell_no : '' }}">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Father Nic</label>
                                        <input type="text" class="form-control check_validation_upper_inputs"
                                               id="" name="father_nic" maxlength="16" value="{{ isset($data->father_nic) ? $data->father_nic : '' }}">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Father Email</label>
                                        <input type="email" class="form-control check_validation_upper_inputs"
                                               id="" name="father_email" value="{{ isset($data->father_email) ? $data->father_email : '' }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="wfirstName2">Permanent Address <span
                                                class="requiredstarcolor">*</span></label>
                                        <input type="text" class="form-control check_validation_upper_inputs required"
                                               id="" name="permanent_address" value="{{ isset($data->permanent_address) ? $data->permanent_address : '' }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="wfirstName2">Current Address</label>
                                        <input type="text" class="form-control check_validation_upper_inputs"
                                               id="" name="current_address" value="{{ isset($data->current_address) ? $data->current_address : '' }}">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="reference">Reference</label>
                                        <input type="text" class="form-control check_validation_upper_inputs"
                                               id="" name="reference">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wlastName2" id="fatherName">College Monthly Fee<span
                                                class="requiredstarcolor">*</span></label>
                                                <input type="text" class="form-control check_validation_upper_inputs required"
                                                id="" name="clg_monthly_fee">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2">Entry by</label>
                                        @php
                                            $userprofile = session()->get('userinfo');
                                            $cur_userid = $userprofile->emp_id;
                                            $cur_username = $userprofile->emp_name;
                                        @endphp
                                        <input type="text" class="form-control " id="" name=""
                                               value="{{ $cur_username }}" readonly>
                                        <input type="hidden" name="entry_user" value="{{ $cur_userid }}">
                                        <input type="hidden" name="entry_date" id=""
                                               value="{{ date('Y-m-d') }}">
                                    </div>
                                </div>
                                {{-- Upper Inputs Values  --}}
                                <input type="hidden" id="inquiry_id_data_show" name="inquiry_id">
                                <input type="hidden" id="year_data_show" name="year" value="{{ date('Y') }}">
                                <input type="hidden" id="project_data_show" name="PROJECT_ID">
                                <input type="hidden" id="program_data_show" name="">
                                <input type="hidden" id="semester_class_data_show" name="">
                                <input type="hidden" id="class_code_data_show" name="class_code_id">
                                <input type="hidden" name="status" value="Active">
                                {{-- Upper Inputs Values  --}}
                            </div>

                        </section>
                        <!-- Step 2 -->
                        <h6></h6>
                        <section>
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
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Blood Group ID </label>
                                        <select name="blood_group_id" id="blood_group_id" class="form-control">
                                            <option value="">Select</option>
                                            <option value="1">A+</option>
                                            <option value="2">A -</option>
                                            <option value="3">O +</option>
                                            <option value="4">O -</option>
                                            <option value="5">B +</option>
                                            <option value="6">B -</option>
                                            <option value="7">AB +</option>
                                            <option value="8">AB -</option>
                                            <option value="9">N/A</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Marital Status</label>
                                        <select class="custom-select form-control" id="marital_status"
                                                name="marital_status">
                                            <option value="Single" selected>Single</option>
                                            <option value="Married">Married</option>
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
                                <div class="col-md-2">
                                    <div class="form-group">
                                        @php
                                            $country_list=DB::table('nationality')->get();
                                        @endphp
                                        <label for="wfirstName2">Nationality</label>
                                        <select class="custom-select form-control" id="nationality" name="nationality">
                                            <option value="">Select</option>
                                            @foreach ($country_list as $item)
                                                <option value="{{ $item->nationality }}">{{ $item->nationality }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Specialization</label>
                                        <select class="custom-select form-control" id="specialization_id"
                                                name="specialization_id">
                                            <option value="">Select</option>
                                            <option value="5">Power Systems</option>
                                            <option value="4">Software Engineering</option>
                                            <option value="1">Marketing</option>
                                            <option value="2">Finance</option>
                                            <option value="3">HRM</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Section</label>
                                        <select class="custom-select form-control" id="section"
                                                name="section">
                                            <option value="">Select</option>
                                            <option value="A">A</option>
                                            <option value="B">B</option>
                                            <option value="C">C</option>
                                            <option value="D">D</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Roll No / Seat No</label>
                                        <input type="text" name="roll_no" id="" class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2">Father Occupation</label>
                                        <input type="text" name="father_occupation" id="father_occupation"
                                               class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2">Father Work Place</label>
                                        <input type="text" name="father_workplace" id="father_workplace"
                                               class="form-control">
                                    </div>
                                </div>
                            </div>
                        </section>
                        <!-- Step 3 -->
                        <h6></h6>
                        <section>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2">Guardian Name</label>
                                        <input type="text" name="guardian_name" id="guardian_name"
                                               class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2">Relation With Guardian</label>
                                        <input type="text" name="relation_with_guardian" id="relation_with_guardian"
                                               class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Guardian Cell No</label>
                                        <input type="text" class="form-control" id="guardian_cell_no"
                                               name="guardian_cell_no">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Guardian Email</label>
                                        <input type="email" class="form-control" id="guardian_email"
                                               name="guardian_email">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Guardian Nic</label>
                                        <input type="text" class="form-control" id="guardian_nic"
                                               name="guardian_nic" maxlength="16">
                                    </div>
                                </div>
                            </div>
                        </section>
                        <!-- Step 4 -->
                        <h6></h6>
                        <section>
                            <div class="row">

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Admission Type</label>
                                        <select class="custom-select form-control" id="admission_type"
                                                name="admission_type">
                                            <option value="Merit" selected="selected">Merit</option>
                                            <option value="Self Finance">Self Finance</option>
                                            <option value="Sponsor">Sponsor</option>
                                            <option value="Donation">Donation</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Admission Status</label>
                                        <select class="custom-select form-control" id="admission_status"
                                                name="admission_status">
                                            <option value="Confirmed" selected="selected">Confirmed</option>
                                            <option value="Provisional">Provisional</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Academic Status</label>
                                        <select class="custom-select form-control" id="academic_status"
                                                name="academic_status">
                                            <option value="Regular" selected="selected">Regular</option>
                                            <option value="Repeater">Repeater</option>
                                            <option value="Hold">Hold</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-1">
                                    <div class="form-group">
                                        <label for="wfirstName2">Country </label>
                                        <select class="custom-select form-control" id="country_status"
                                                name="country_status">
                                            <option value="Pakistan" selected="selected">Pakistan</option>
                                            <option value="Foreign">Foreign</option>
                                            <option value="Saudi">Saudi</option>
                                            <option value="Saudi-SF">Saudi-SF</option>
                                            <option value="Afghan">Afghan</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-1">
                                    <div class="form-group">
                                        <label for="wfirstName2">Currency</label>
                                        <select class="custom-select form-control" id="ledger_currency"
                                                name="ledger_currency">
                                            <option value="Rs" selected="selected">Rs</option>
                                            <option value="$">$</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Entry Test Per</label>
                                        <input type="text" class="form-control" id="entry_test_per"
                                               name="entry_test_per">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Entry Test Date</label>
                                        <input type="date" class="form-control" id="entry_test_date"
                                               name="entry_test_date">
                                    </div>
                                </div>
                            </div>
                        </section>
                        <!-- Step 5 -->
                        <h6></h6>
                        <section>
                            <div class="row">
                                <div class="col-md-4">
                                    <span>no data found</span>
                                </div>
                            </div>
                        </section>
                        <!-- Step 6 -->
                        <h6></h6>
                        <section>
                            <div class="row">
                                <div class="col-md-4">
                                    <span>no data found</span>
                                </div>
                            </div>
                        </section>
                        <!-- Step 7 -->
                        <h6></h6>
                        <section>
                            <div class="row">
                                <div class="col-md-12">
                                    @if (!$today_enroll_std->isEmpty())
                                        <div class="t-Region-bodyWrap">
                                            <div class="t-Region-body">
                                                <div id="report_106550621964351734_catch">
                                                    <div class="t-Report t-Report--stretch t-Report--staticRowColors t-Report--rowHighlight"
                                                         id="report_R106550621964351734"
                                                         data-region-id="R106550621964351734">
                                                        <div class="t-Report-wrap">
                                                            <div class="t-Report-tableWrap">
                                                                <table class="t-Report-report" aria-label="Student Courses and related attendance percentage" style="margin-bottom: 14px;">
                                                                    <thead>
                                                                    <tr>

                                                                        <th style="background:#f8f9fa;color:black;"
                                                                            class="t-Report-colHead" align="left"
                                                                            id="OFFER_NO_000">Student Id</th>
                                                                        <th style="background:#f8f9fa;color:black;"
                                                                            class="t-Report-colHead" align="left"
                                                                            id="COURSE_TITLE_000">Student Name</th>
                                                                        <th style="background:#f8f9fa;color:black;"
                                                                            class="t-Report-colHead"
                                                                            id="CREDIT_HRS_000">Father Name
                                                                        </th>
                                                                        <th style="background:#f8f9fa;color:black;"
                                                                            class="t-Report-colHead" align="left"
                                                                            id="PRINT_000">Class Code</th>
                                                                        <th style="background:#f8f9fa;color:black;text-align: center;"
                                                                            class="t-Report-colHead" align="right"
                                                                            id="ATTEND_PERCENTAGE_000">Program</th>
                                                                        <th style="background:#f8f9fa;color:black;text-align: center;"
                                                                            class="t-Report-colHead" align="left"
                                                                            id="LECTURER_000">Project</th>
                                                                    </tr>
                                                                    </thead>
                                                                    <tbody>

                                                                    @forelse ($today_enroll_std as $item)
                                                                        <tr>

                                                                            <td class="t-Report-cell" headers="OFFER_NO_000">
                                                                                {{ $item->student_id }}
                                                                            </td>
                                                                            <td class="t-Report-cell" headers="COURSE_TITLE_000">
                                                                                <span style="color:#THE_COLOR#;">{{ $item->student_name }}</span>
                                                                            </td>
                                                                            <td class="t-Report-cell" headers="CREDIT_HRS_000">
                                                                                {{ $item->father_name }}
                                                                            </td>
                                                                            <td class="t-Report-cell" headers="PRINT_000">
                                                                                @php
                                                                                    $get_std_program_project_class_code=DB::table('students_enrollment_report')->where('student_id',$item->student_id)->first();
                                                                                @endphp
                                                                                {{ $get_std_program_project_class_code->class_code }}
                                                                            </td>
                                                                            <td class="t-Report-cell" align="center" headers="LECTURER_000">
                                                                                <span style="color:#THE_COLOR#;">
                                                                                    {{ $get_std_program_project_class_code->program_short_name }}
                                                                                </span>
                                                                            </td>
                                                                            <td class="t-Report-cell" align="center" headers="ATTEND_PERCENTAGE_000">
                                                                                <span style="color:#THE_COLOR#;">
                                                                                    {{ $get_std_program_project_class_code->project }}
                                                                                </span>
                                                                            </td>
                                                                        </tr>

                                                                    @empty
                                                                    @endforelse

                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    @else
                                        <span style="margin-left: 40px;">You did not enrolled any student today</span>
                                    @endif
                                </div>
                            </div>
                        </section>
                    </form>
                </div>
            </div>
        </div>
    </div>
    {{-- </form> --}}

@endsection


@section('script')
    <script src="{{ asset('public/assets/node_modules/wizard/jquery.steps.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/wizard/jquery.validate.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/sweetalert2/dist/sweetalert2.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/dropify/dist/js/dropify.min.js') }}"></script>

    <script src="{{ asset('public/assets/node_modules/inputmask/dist/min/jquery.inputmask.bundle.min.js') }}"></script>

    <script>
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

        // $("#faculty").change(function (){
        //    var faculty_id = $("#faculty").val();
        //    var _token = $('meta[name="csrf-token"]').attr('content');

        //     $.ajax({
        //         url: "{{ route('get_emp_institute') }}",
        //         type: "POST",
        //         data: {_token:_token,
        //             faculty_id:faculty_id},
        //         success: function (data) {
        //             $("#institute_id").html(data);
        //         }
        //     });
        // });

        // $("#nameTitle").change(function (){
        //     var selectedValue = $(this).val();

        //     var husbandName = 'Husband Name : <span class="danger">*</span>';
        //     var FatherName = 'Father Name : <span class="danger">*</span>';

        //     if( selectedValue == 7 ){
        //         $("#fatherName").html(FatherName);
        //     } else if( selectedValue == 8 ){
        //         $("#fatherName").html(husbandName);
        //     } else {
        //         $("#fatherName").html(FatherName);
        //     }
        // });

        // Check Validation

        $(document).ready(function() {

            // $('.check_validation_upper_inputs').attr('disabled', true);
            // $('.actions ul li a').addClass('buttondisabled');


            $('.keyupupperinput').keyup(function(e) {
                $('.program_check').html('')
                // var inquiry_id_data = $('.inquiry_id_check').val();
                // $('#inquiry_id_data_show').val(inquiry_id_data);

                var year_data = $('.year_check').val();
                $('#year_data_show').val(year_data);

                var project_data = $('.project_check').val();
                $('#project_data_show').val(project_data);

                var program_data = $('.program_check').val();
                $('#program_data_show').val(program_data);

                var semester_class_data = $('.semester_class_check').val();
                $('#semester_class_data_show').val(semester_class_data);

                var class_code_data = $('.class_code_check').val();
                $('#class_code_data_show').val(class_code_data);

                if (!$('.year_check').val() || !$('.program_check')
                    .val() || !$('.project_check').val() || !$('.semester_class_check').val() || !$(
                    '.class_code_check').val()) {
                    // $('.check_validation_upper_inputs').attr('disabled', true);
                    // $('.actions ul li a').addClass('buttondisabled');
                } else {
                    // $('.check_validation_upper_inputs').attr('disabled', false);
                    // $('.actions ul li a').removeClass('buttondisabled');
                }
            });

            $('.onchangeupperinput').change(function(e) {
                e.preventDefault();
                // var inquiry_id_data = $('.inquiry_id_check').val();
                // $('#inquiry_id_data_show').val(inquiry_id_data);

                var year_data = $('.year_check').val();
                $('#year_data_show').val(year_data);

                var project_data = $('.project_check').val();
                $('#project_data_show').val(project_data);

                var program_data = $('.program_check').val();
                $('#program_data_show').val(program_data);

                var semester_class_data = $('.semester_class_check').val();
                $('#semester_class_data_show').val(semester_class_data);

                var class_code_data = $('.class_code_check').val();
                $('#class_code_data_show').val(class_code_data);

                if (!$('.year_check').val() || !$('.program_check')
                    .val() || !$('.project_check').val() || !$('.semester_class_check').val() || !$(
                    '.class_code_check').val()) {
                    // $('.check_validation_upper_inputs').attr('disabled', true);
                    // $('.actions ul li a').addClass('buttondisabled');
                } else {
                    // $('.check_validation_upper_inputs').attr('disabled', false);
                    // $('.actions ul li a').removeClass('buttondisabled');
                }
            });
        });

        $(document).ready(function(){
            $(".alert-success").delay(2000).slideUp(300);
        });
    </script>

    {{-- Ajax  Start--}}
    <script type="text/javascript">
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $(document).ready(function () {
            //Get Get Program by projectid

            $('.getprogrambyprojectid').on('change',function(e) {
                var project_id = $(this).val();
                $.ajax({
                    url:"{{ route('get-program-by-projectid') }}",
                    type:"POST",
                    data: {
                        project_id: project_id
                    },
                    success:function (data) {
                        $('.getsemesterclassbyprogramid').empty();
                        $('.getclasscodebysemesterclassid').empty();
                        $('.showclasscodes').empty();
                        $('.getsemesterclassbyprogramid').append('<option value="">Select</option>');
                        $('.getclasscodebysemesterclassid').append('<option value="">Select</option>');
                        $('.showclasscodes').append('<option value="">Select</option>');
                        $.each(data.programs_list,function(index,programs){
                            $('.getsemesterclassbyprogramid').append('<option value="'+programs.program_id+'">'+programs.program_short_name+'</option>');
                        })
                    }
                })
            });

            // Get Semester Class By programid
            $('.getsemesterclassbyprogramid').on('change',function(e) {
                var program_id = $(this).val();
                var project_id = $('.getprogrambyprojectid').val();
                $.ajax({
                    url:"{{ route('get-semesterclass-by-programid') }}",
                    type:"POST",
                    data: {
                        project_id: project_id,
                        program_id: program_id
                    },
                    success:function (data) {
                        $('.getclasscodebysemesterclassid').empty();
                        $('.showclasscodes').empty();
                        $('.getclasscodebysemesterclassid').append('<option value="">Select</option>');
                        $('.showclasscodes').append('<option value="">Select</option>');
                        $.each(data.semesters_list,function(index,semesters){
                            $('.getclasscodebysemesterclassid').append('<option value="'+semesters.semester_id+'">'+semesters.semester_name+'</option>');
                        })
                    }
                })
            });

            // Get Class Code By SemesterClass
            $('.getclasscodebysemesterclassid').on('change',function(e) {

                var project_id = $('.getprogrambyprojectid').val();
                var program_id = $('.getsemesterclassbyprogramid').val();
                var semester_id = $(this).val();

                $.ajax({
                    url:"{{ route('get-classcode-by-semesterclass') }}",
                    type:"POST",
                    data: {
                        project_id: project_id,
                        program_id: program_id,
                        semester_id: semester_id
                    },
                    success:function (data) {
                        $('.showclasscodes').empty();
                        $('.showclasscodes').append('<option value="">Select</option>');
                        $.each(data.classcodes_list,function(index,classcodes){
                            $('.showclasscodes').append('<option value="'+classcodes.class_code_id+'">'+classcodes.class_code+'</option>');
                        })
                    }
                })
            });
        });
    </script>
    {{-- Ajax  End--}}

    <script>
        $('.class_code_check').change(function (e) {
            e.preventDefault();
            var class_code_data = $(this).val();
            $('#class_code_data_show').val(class_code_data);
        });

        $('.validation-wizard').submit(function(event) {
            event.preventDefault();

            // var inquiry_id_data = $('.inquiry_id_check').val();
            // $('#inquiry_id_data_show').val(inquiry_id_data);

            var year_data = $('.year_check').val();
            $('#year_data_show').val(year_data);

            var project_data = $('.project_check').val();
            $('#project_data_show').val(project_data);

            var program_data = $('.program_check').val();
            $('#program_data_show').val(program_data);

            var semester_class_data = $('.semester_class_check').val();
            $('#semester_class_data_show').val(semester_class_data);

            var class_code_data = $('.class_code_check').val();
            $('#class_code_data_show').val(class_code_data);

            if (!$('.year_check').val() || !$('.program_check')
                .val() || !$('.project_check').val() || !$('.semester_class_check').val() || !$(
                '.class_code_check').val()) {
                alert('Please provide the following required information: Student Project, Program, Semester/Class, and Class Code. We cannot proceed with your request until all required fields are provided. Thank you.');
            } else {
                var form = $('.validation-wizard')[0];
                form.submit();
            }

        });
    </script>
@endsection
