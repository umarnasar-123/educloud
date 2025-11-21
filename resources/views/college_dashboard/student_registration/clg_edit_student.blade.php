<?php
use Carbon\Carbon;
?>
@extends('layout.main')
@section('title','Edit Student Registration')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Edit Student Registration</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>

                    <li class="breadcrumb-item">Edit Student Registration</li>

                </ol>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            @if(session()->has('success'))
                <div class="alert alert-success">
                    {{ session()->get('success') }}
                </div>
            @endif

            @if(session()->has('errors'))
                <div class="alert alert-danger">
                    {{ session()->get('errors') }}
                </div>
            @endif
        </div>
    </div>

    <div class="row">


        <div class="col-12">

{{--            <div class="card">--}}
{{--                <div class="card-body" style="background: #cccccc9c;">--}}
{{--                    <!-- <h4 class="card-title">Search Studente</h4> -->--}}

{{--                    <form id="searchEmpForm" class="mt-4" method="post" action="{{route('search-emp')}}">--}}
{{--                        @csrf--}}
{{--                        <div class="form-group">--}}
{{--                            --}}{{--                            <label for="exampleInputEmail1">Student ID</label>--}}
{{--                            <input type="text" class="form-control" id="search" name="search" placeholder="Student ID or Name" required>--}}
{{--                            <small id="emailHelp" class="form-text text-muted">Search Student by name or by ID</small>--}}
{{--                            <div id="searchError" class="alert-danger"></div>--}}
{{--                        </div>--}}
{{--                        <button id="searchBtn" type="button" class="btn btn-dark">Search</button>--}}
{{--                    </form>--}}
{{--                </div>--}}
{{--            </div>--}}

        </div>


        <div class="col-md-12">

            <div class="card wizard-content">
                <div class="card-body" style="background: #dee2e6;">
                    <!-- <h4 class="card-title">Step wizard with validation</h4>
                    <h6 class="card-subtitle">You can us the validation like what we did</h6> -->
                    <form action="{{url('clg_update_std')}}/{{$student->id}}" id="empForm" class="validation-wizard wizard-circle" method="post" enctype="multipart/form-data">
                        <!-- Step 1 -->
                        @csrf()
                        <h6>Student Personal Information</h6>
                        <section>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wlastName2"> Name <span style="font-size: 12px;color: #ff0000;">(As per Birth Certificate / B-Form / School Leaving Certificate)</span> <span class="danger">*</span> </label>
                                        <input type="text" class="form-control required" minlength="1"  maxlength="40" id="" name="name" pattern="[a-zA-Z'-'\s]*" value=" {{ $student->name }}" >
                                        @if ($errors->has('name'))
                                            <div class="alert alert-danger" role="name">
                                                <h4 class="alert-heading"> {{ $errors->first('name') }}</h4>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wlastName2" id="f_name"> Father's Name <span style="font-size: 12px;color: #ff0000;">(As per Birth Certificate / B-Form) *</span> </label>
                                        <input type="text" class="form-control required" minlength="1"  maxlength="40" id="f_name" name="f_name" pattern="[a-zA-Z'-'\s]*" value="{{$student->f_name}}">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wlastName2" id="guardian"> Guardian's Name (If Applicable) <span class="danger">*</span> </label>

                                        <input type="text" class="form-control " minlength="1"  maxlength="40" id="guardian" name="guardian" pattern="[a-zA-Z'-'\s]*"  value="{{$student->guardian}}">
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Gr Number <span class="danger">*</span> </label>
                                        {{--                                        <select class="custom-select form-control "  id="" name="gr_no" required>--}}
                                        {{--                                            <option value="">--- Choose ---</option>--}}
                                        {{--                                            <option value="PE" {{("PE" == $student->gr_no) ? "selected='true'":''}}>PE</option>--}}
                                        {{--                                            <option value="PM" {{("PM" == $student->gr_no) ? "selected='true'":''}}>PM</option>--}}
                                        {{--                                            <option value="SG" {{("SG" == $student->gr_no) ? "selected='true'":''}}>SG</option>--}}
                                        {{--                                            <option value="CS" {{("CS" == $student->gr_no) ? "selected='true'":''}}>CS</option>--}}
                                        {{--                                        </select>--}}

                                        <input type="text" class="form-control required"  id="gr_no" name="gr_no" value="{{$student->gr_no}}">
                                    </div>
                                </div>

                                <div class="col-md-1">
                                    <div class="form-group">
                                        <label for="wlocation2" id="religion">Religion <span class="danger">*</span> </label>
                                        <input type="text" class="form-control required" minlength="1"  maxlength="40" id="religion" name="religion" pattern="[a-zA-Z'-'\s]*" value="{{$student->religion}}">
                                    </div>
                                </div>
                            </div>

                            <!-- ****************************************************************** -->
                            <div class="row">


                                <div class="col-md-1">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Nationality <span class="danger">*</span> </label>
                                        <input type="text" class="form-control required" minlength="1"  maxlength="40" id="nationality" name="nationality" pattern="[a-zA-Z'-'\s]*" value="{{$student->nationality}}">
                                    </div>
                                </div>
                                <div class="col-md-1">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Blood Group ID <span class="danger">*</span> </label>
                                        <input type="text" class="form-control required" minlength="1"  maxlength="40" id="blood_group" name="blood_group" value="{{$student->blood_group}}">
                                    </div>
                                </div>
                                <div class="col-md-1">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Gender <span class="danger">*</span> </label>
                                        <select class="custom-select form-control " required id="" name="gender">
                                            <option value="">--- Choose ---</option>
                                            <option value="male"  {{("male" == $student->gender) ? "selected='true'":''}}>male</option>
                                            <option value="female"  {{("female" == $student->gender) ? "selected='true'":''}}>female</option>
                                        </select>
                                    </div>
                                </div>


                                <div class="col-md-1">
                                    <div class="form-group">
                                        <label for="wfirstName2">Status <span class="danger">*</span> </label>
                                        <select class="custom-select form-control " required id="" name="status">
                                            <option value="">--- Choose ---</option>
                                            <option value="Y"  {{("Y" == $student->status) ? "selected='true'":''}}>Active</option>
                                            <option value="N"  {{("N" == $student->status) ? "selected='true'":''}}>Non Active</option>
                                            <option value="PO"  {{("PO" == $student->status) ? "selected='true'":''}}>Passout</option>
                                            <option value="F"  {{("F" == $student->status) ? "selected='true'":''}}>Fail</option>
                                            <option value="C"  {{("C" == $student->status) ? "selected='true'":''}}>Cancel</option>
                                            <option value="L"  {{("L" == $student->status) ? "selected='true'":''}}>Left</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-1">
                                    <div class="form-group">
                                        <label for="wlastName2" id="guardian"> Student Type <span class="danger">*</span> </label>
                                        <input type="text" class="form-control " minlength="1"  maxlength="40" id="std_type" name="std_type" value="{{$student->std_type}}" >
                                    </div>
                                </div>
                                <div class="col-md-1">
                                    <div class="form-group">
                                        <label for="wlocation2">Program <span class="danger">*</span> </label>
                                        <select class="custom-select form-control " required id="program_id" name="program_id">
                                            <option value="">--- Choose ---</option>
                                            <option value="1"  {{("1" == $student->program_id) ? "selected='true'":''}}>1</option>

                                            <option value="2"  {{("2" == $student->program_id) ? "selected='true'":''}}>2</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Class <span class="danger">*</span> </label>
                                        {{--                                        <input type="text" class="form-control required" id="class" name="class">--}}
                                        <select class="custom-select form-control " required id="class" name="class">

                                            <option value="">--- Choose ---</option>
                                            @foreach($classes as $class)
                                                <option value="{{$class->id}}" {{($class->id == $student->class) ? "selected='true'":''}}>{{$class->class}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-1">
                                    <div class="form-group">
                                        <label for="enrolment_year">Year <span class="danger">*</span> </label>
                                        <?php
                                        echo "<select name='enrolment_year' class='custom-select form-control'  id='enrolment_year' required >";
                                        for($i=-5; $i <= 10; $i++){
                                            $test = date('Y', strtotime($i.'year'));
                                            echo '<option value='.$test.'  >'.$test.'</option>';
                                        }
                                        echo "</select>";
                                        ?>
                                    </div>
                            </div>
                            <!-- ****************************************************************** -->
                            <!-- **************************************************************** -->
{{--                            <div class="row">--}}



{{--                                </div>--}}
                                <!-- ******************************************************************************* -->
                                <!-- ******************************************************************************* -->

                                <div class="col-md-1">
                                    <div class="form-group">
                                        <label for="wdate2">Date of Birth : <span class="danger">*</span> </label>
                                        <input type="date" name="dob" class="form-control required" id="date_text"   value="{{ Carbon::parse($student->dob)->format('Y-m-d')}}" >
                                    </div>
                                </div>
{{--                                <div class="col-md-3">--}}
{{--                                    <div class="form-group">--}}
{{--                                        <label for="wdate2">Date of Birth in Words <span class="danger">*</span> </label>--}}
{{--                                        <!-- <p id="date_text"></p> -->--}}

{{--                                        <input type="text" name="dob" class="form-control required" id="wdate2"   >--}}
{{--                                    </div>--}}
{{--                                </div>--}}
                                <div class="col-md-1">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Roll No <span class="danger">*</span> </label>
                                        <input type="text" class="form-control required" minlength="1"  maxlength="40" id="roll_no" name="roll_no" pattern="[a-zA-Z'-'\s]*" value="{{$student->roll_no}}">
                                    </div>
                                </div>
                                <div class="col-md-1">
                                    <div class="form-group">
                                        <label for="wfirstName2">  Enrollment no <span class="danger">*</span> </label>
                                        <input type="text" class="form-control required" minlength="1"  maxlength="40" id="enrollment_no" name="enrollment_no" pattern="[a-zA-Z'-'\s]*" value="{{$student->enrollment_no}}">
                                    </div>
                                </div>

                            </div>
                            <!-- **************************************************************** -->
                            <h3 style="text-align:center;">Previous Qualification</h3>
                            <!-- ****************************************************************** -->
                            <div class="row">

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="wlocation2" id="last_class">Last Class <span class="danger">*</span> </label>
                                        <input type="text" class="form-control required" minlength="1"  maxlength="40" id="last_class" name="last_class" value="{{$student->last_class}}">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Division <span class="danger">*</span> </label>
                                        <input type="text" class="form-control required" minlength="1"  maxlength="40" id="division" name="division" value="{{$student->division}}">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="wfirstName2">Marks <span class="danger">*</span></label>
                                        <input type="number" class="form-control required" minlength="1"  maxlength="40" id="marks" name="marks" value="{{$student->marks}}">
                                    </div>
                                </div>

                            </div>
                            <!-- ****************************************************************** -->
                            <!-- ****************************************************************** -->
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Last School Attented <span class="danger">*</span> </label>
                                        <input type="text" class="form-control required" minlength="1"  maxlength="40" id="last_sch_attended" name="last_sch_attended" required value="{{$student->last_sch_attended}}">
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Last Board Attended <span class="danger">*</span> </label>
                                        <select class="custom-select form-control " required id="" name="last_board">
                                            <option value="">--- Choose ---</option>
                                            <option value="Karachi"  {{("Karachi" == $student->last_board) ? "selected='true'":''}}>Karachi</option>
                                            <option value="Cambridge"  {{("Cambridge" == $student->last_board) ? "selected='true'":''}}>Cambridge</option>
                                            <option value="Agha khan"  {{("Agha khan" == $student->last_board) ? "selected='true'":''}}>Agha khan</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Year of Passing <span class="danger">*</span> </label>
{{--                                        <select class="custom-select form-control " required id="" name="last_pass_year">--}}
{{--                                            <option value="">--- Choose ---</option>--}}
{{--                                            <option value="0"  {{("0" == $student->last_pass_year) ? "selected='true'":''}}>0</option>--}}
{{--                                            <option value="1"  {{("1" == $student->last_pass_year) ? "selected='true'":''}}>1</option>--}}
{{--                                            <option value="2"  {{("2" == $student->last_pass_year) ? "selected='true'":''}}>2</option>--}}
{{--                                        </select>--}}
                                        <input type="text" class="form-control required"  id="last_pass_year" name="last_pass_year" required value="{{$student->last_pass_year}}">
                                    </div>
                                </div>
                            </div>
                            <!-- ****************************************************************** -->
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Profile Picture : </label>
                                        <input type="file" id="input-file-max-fs" name="std_image" class="dropify" data-max-file-size="2M" />
                                    </div>
                                </div>
                            </div>

                        </section>
                        <!-- Step 2 -->
                        <h6>PARENTS'S /  GUARDIAN'S INFORMATION</h6>
                        <section>
                            <h3 style="text-align:center;">FATHER INFORMATION</h3>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2"> NAME <span class="danger">*</span> </label>
                                        <input type="text" class="form-control required" minlength="1"  maxlength="30" id="ff_name" name="ff_name" pattern="[a-zA-Z'-'\s]*" value=" {{ $father[0]->name }}" >
                                        @if ($errors->has('name'))
                                            <div class="alert alert-danger" role="name">
                                                <h4 class="alert-heading"> {{ $errors->first('name') }}</h4>
                                            </div>
                                        @endif
                                    </div>

                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2"> OCCUPATION <span class="danger">*</span> </label>$father
                                        <input type="text" class="form-control required" minlength="1"  maxlength="30" id="f_occupation" name="f_occupation" value="{{$father[0]->occupation}}">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2"> QUALIFICATION : </label>
                                        <input type="text" class="form-control required" minlength="1"  maxlength="30" id="f_qualification" name="f_qualification" value="{{$father[0]->qualification}}">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2"> ADDRESS <span class="danger">*</span> </label>
                                        <input type="text" class="form-control required " minlength="1"  maxlength="30" id="f_address" name="f_address"  value="{{$father[0]->address}}">
                                    </div>
                                </div>


                            </div>
                            <!-- ******************************************************************************************** -->
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2"> CELL NO <span class="danger">*</span> </label>
                                        <input type="text" class="form-control required" minlength="1"  maxlength="30" id="f_phone" name="f_phone" required value="{{  $father[0]->phone }}">
                                        @if ($errors->has('phone'))
                                            <div class="alert alert-danger" role="phone">
                                                <h4 class="alert-heading"> {{ $errors->first('phone') }}</h4>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2"> TEL NO (RES) : </label>
                                        <input type="text" class="form-control required" minlength="1"  maxlength="30" id="f_tel_res" name="f_tel_res" pattern="[0-9]{3}-[0-9]{2}-[0-9]{3}" value="{{ $father[0]->tel_res }}">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2"> TEL NO (Office) : </label>
                                        <input type="text" class="form-control required" minlength="1"  maxlength="30" id="f_tel_office" name="f_tel_office" pattern="[0-9]{3}-[0-9]{2}-[0-9]{3}" value="{{$father[0]->tel_office}}">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2"> E-MAIL : </label>
                                        <input type="email" class="form-control required" minlength="1"  maxlength="40" id="f_email" name="f_email" value="{{$father[0]->email}}">
                                    </div>
                                </div>
                            </div>
                            <h3 style="text-align:center;">Mother INFORMATION</h3>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2"> NAME <span class="danger">*</span> </label>
                                        <input type="text" class="form-control required" minlength="1"  maxlength="30" id="m_name" name="m_name"  pattern="[a-zA-Z'-'\s]*" required value="{{$mother[0]->name}}">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2"> OCCUPATION <span class="danger">*</span> </label>
                                        <input type="text" class="form-control required" minlength="1"  maxlength="30" id="m_occupation" name="m_occupation" value="{{$mother[0]->occupation}}">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2"> QUALIFICATION :<span class="danger">*</span> </label>
                                        <input type="text" class="form-control required" minlength="1"  maxlength="30" id="m_qualification" name="m_qualification" value="{{$mother[0]->qualification}}">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2"> ADDRESS <span class="danger">*</span> <span class="danger">*</span> </label>
                                        <input type="text" class="form-control required" minlength="1"  maxlength="30" id="m_address" name="m_address" required value="{{$mother[0]->address}}">
                                    </div>
                                </div>


                            </div>
                            <!-- ******************************************************************************************** -->
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2"> CELL NO  <span class="danger">*</span><span class="danger">*</span> </label>
                                        <input type="text" class="form-control required" minlength="1"  maxlength="30" id="m_phone" name="m_phone" required value="{{$mother[0]->phone}}">
                                        @if ($errors->has('phone'))
                                            <div class="alert alert-danger" role="phone">
                                                <h4 class="alert-heading"> {{ $errors->first('phone') }}</h4>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2"> TEL NO (RES)  </label>
                                        <input type="text" class="form-control required" minlength="1"  maxlength="30" id="m_tel_res" name="m_tel_res" pattern="[0-9]{3}-[0-9]{2}-[0-9]{3}" value="{{$mother[0]->tel_res}}">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2"> TEL NO (Office)  </label>
                                        <input type="text" class="form-control required" minlength="1"  maxlength="30" id="m_tel_office" name="m_tel_office" pattern="[0-9]{3}-[0-9]{2}-[0-9]{3}" value="{{$mother[0]->tel_office}}">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2"> E-MAIL  </label>
                                        <input type="email" class="form-control required" minlength="1"  maxlength="40" id="m_email" name="m_email" value="{{$mother[0]->email}}">

                                    </div>
                                </div>
                            </div>
                            <!-- ******************************************************************************************** -->
                        </section>
                        <!-- Step 3 -->
                        <h6>Particulars of Brothers And Sisters Studying In Hamdard Intermediate College</h6>
                        <section>
                            {{--                            *****************************************************************************--}}

                            <hr class="m-t-0 m-b-40">
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="table-responsive form-group">
                                        <table id="tblSaleInvoice" class="table table-striped table-bordered table-sm "
                                               style="text-align: center;">
                                            <thead>
                                            <tr align="center">
                                                <td style="width: 3px;"><a id="btnAddGrid" title="Add"
                                                                           class="btn btn-xs btn-success"
                                                                           href="javascript:void(0);">Add</a></td>
                                                <td style="width: 300px;">NAME</td>
                                                <td style="width: 300px;">Year</td>
                                                <td style="width: 120px;">Class</td>
                                                <td style="width: 3px;"><a id="btnAddGrid" title="Add"
                                                                           class="btn btn-xs btn-success" href="javascript:void(0);">
                                                        Add</a></td>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @foreach($sibling as $siblings)
                                            <tr id="grid_row_1" data-row_id="1">
                                                <td>
                                                    <a onclick="removeRow(this);" title="Remove" style="height:30px"
                                                       class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a>
                                                    <!-- <a id="btnAddGrid" title="Add" style="height:30px" class="btn btn-xs btn-success" href="javascript:void(0);"><i data-feather="plus"></i></a> -->
                                                </td>
                                                <td>
                                                    <input style="min-width: 300px;" type="text" class="form-control "
                                                           name="student_detail[1][s_name]"
                                                           id="student_detail_description_1" pattern="[a-zA-Z'-'\s]*" value="{{$siblings->name}}"/>
                                                    <input style="min-width: 300px;" type="hidden" class="form-control "
                                                           name="student_detail[1][id]"
                                                           id="student_detail_description_1" pattern="[a-zA-Z'-'\s]*" value="{{$siblings->id}}"/>
                                                </td>
                                                <td>
                                                    <input style="min-width: 100px;" type="date"
                                                           class="form-control fpDecimal"
                                                           name="student_detail[1][s_dob]"
                                                           id="student_detail_rate_1"    value="{{ Carbon::parse($siblings->dob)->format('Y-m-d')}}"/>
                                                </td>
                                                <td>
                                                    <input style="min-width: 100px;" type="text"
                                                           class="form-control fpDecimal"
                                                           name="student_detail[1][s_class]"
                                                           id="student_detail_rate_1" value="{{$siblings->class}}"/>
                                                </td>


                                                <td>
                                                    <a onclick="removeRow(this);" title="Remove" style="height:30px"
                                                       class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a>
                                                    <!-- <a id="btnAddGrid" title="Add" style="height:30px" class="btn btn-xs btn-success" href="javascript:void(0);"><i data-feather="plus"></i></a> -->
                                                </td>
                                            </tr>
                                            @endforeach
                                            </tbody>
                                            <tfoot>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <br>
                            <div class="row">
                                <table border=1 style="width:100%;">
                                    <tr>
                                        <th>S.No</th>
                                        <th style="text-align:center;" colspan="25">CHECK LIST</th>
                                        <th style="text-align:center;" >Please (Done)</th>
                                    </tr>
                                    <tr>
                                        <td style="text-align:center;">1</td>
                                        <td colspan="25">Copy of Birth Certificate / B-Form</td>
                                        <td style="text-align:center;"><input  name="doc[]"  style="text-align:center;"  type="checkbox" value="B_Form" {{in_array_r('B_Form',$document)?'checked':''}}/>&nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td colspan="25">School Leaving Certificate from previous institution (In Original)</td>
                                        <td style="text-align:center;"><input  name="doc[]"  style="text-align:center;"  type="checkbox" value="Sch_leaving_certificate"
                                                {{in_array_r('Sch_leaving_certificate',$document)?'checked':''}}/>&nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td colspan="25">Copies of Class IX/X Marksheet & Admit Card  </td>
                                        <td style="text-align:center;"><input type="checkbox" name="doc[]" id="doc_name" value="marksheets" {{in_array_r('marksheets',$document)?'checked':''}} ></td>
                                    </tr>
                                    <tr>
                                        <td>4</td>
                                        <td colspan="25">Copy Of Computerized CNIC of FAther / Guardian  </td>
                                        <td style="text-align:center;"><input  name="doc[]"  style="text-align:center;" type="checkbox"  value="f_cnic"
                                                {{in_array_r('f_cnic',$document)?'checked':''}}/>&nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td>5</td>
                                        <td colspan="25">04 Passport Size Photographs  </td>
                                        <td style="text-align:center;"><input  name="doc[]"  style="text-align:center;" type="checkbox"  value="pictures" {{in_array_r('pictures',$document)?'checked':''}} />&nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td>6</td>
                                        <td colspan="25">Equivslenccy Certificate in case of O Level students</td>

                                        <td style="text-align:center;"><input type="checkbox" name="doc[]" id="doc_name" value="o_level_certificate"
                                                {{in_array_r('o_level_certificate',$document)?'checked':''}} /></td>

                                    </tr>
                                    <tr>
                                        <td>7</td>
                                        <td colspan="25">Migration Permission Certificate in case Passed SSC l/ll from other than Karachi Board</td>
                                        <td style="text-align:center;"><input type="checkbox" name="doc[]" id="doc_name" value="migration_certificate"
                                                {{in_array_r('migration_certificate',$document)?'checked':''}}></td>
                                    </tr>
                                </table>

                            </div>
                            <br><br>
                        </section>

                    </form>
                </div>
            </div>
        </div>

    </div>


@endsection


@section('script')
    <script src="{{ asset('public/assets/node_modules/wizard/jquery.steps.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/wizard/jquery.validate.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/sweetalert2/dist/sweetalert2.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/dropify/dist/js/dropify.min.js') }}"></script>
    <script type="text/javascript" src="js/jquery-1.8.3.js"></script>
    <script type="text/javascript" src="js/jquery-ui-1.9.2.custom.js"></script>


    <script src="{{ asset('public/assets/node_modules/inputmask/dist/min/jquery.inputmask.bundle.min.js') }}"></script>
    <script>
        const d = new Date();
        let text = d.toString();
        document.getElementById("date_text").innerHTML = text;


    </script>
    <script>
        var $grid_row = size = jQuery('#tbl_posts >tbody >tr').length + 2;

        $(document).on('click', '#btnAddGrid', function () {
            $html = '';
            $html += '<tr id="grid_row_' + $grid_row + '" data-row_id="' + $grid_row + '">';
            $html += '<td><a onclick="removeRow(this);" title="Remove" class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a></td>';
            $html += '</td>';
            $html += '<td>';
            $html += '<input type="text" style="min-width: 300px;" class="form-control" name="student_detail[' + $grid_row + '][s_name]" id="student_detail_description_1' + $grid_row + '"/>';
            $html += '</td>';
            $html += '<td>';
            $html += '<input style="min-width: 100px;" onchange="calculateRowTotal(this);"  type="DATE" class="form-control fpDecimal" name="student_detail[' + $grid_row + '][s_dob]" id="student_detail_rate_' + $grid_row + '" value="" />';
            $html += '</td>';
            $html += '<td>';
            $html += '<input  style="min-width: 100px;" type="text" class="form-control fPDecimal" name="student_detail[' + $grid_row + '][s_class]" id="student_detail_qty_' + $grid_row + '" value="" />';
            $html += '</td>';

            $html += '</td>';
            $html += '<td><a onclick="removeRow(this);" title="Remove" class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a></td>';
            $html += '</tr>';

            $('#tblSaleInvoice tbody').append($html);
            setFieldFormat();
            $('#student_detail_product_id_' + $grid_row).select2({width: 'resolve'});
            $grid_row++;
        });

        function removeRow($obj) {
            //console.log($obj);
            var $row_id = $($obj).parent().parent().data('row_id');
            $('#grid_row_' + $row_id).remove();
            // calculateTotal();
        }


        $(document).ready(function() {

            $(".international-inputmask").inputmask("+9(999)999-9999"),

                // Basic
                $('.dropify').dropify();

            //Disable previous days
            var dtToday = new Date();

            var month = dtToday.getMonth() + 1;
            var day = dtToday.getDate();
            var year = dtToday.getFullYear();
            if(month < 10)
                month = '0' + month.toString();
            if(day < 10)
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
            onStepChanging: function (event, currentIndex, newIndex) {
                return currentIndex > newIndex || !(3 === newIndex && Number($("#age-2").val()) < 18) && (currentIndex < newIndex && (form.find(".body:eq(" + newIndex + ") label.error").remove(), form.find(".body:eq(" + newIndex + ") .error").removeClass("error")), form.validate().settings.ignore = ":disabled,:hidden", form.valid())
            },
            onFinishing: function (event, currentIndex) {
                return form.validate().settings.ignore = ":disabled", form.valid()
            },
            onFinished: function (event, currentIndex) {
                //Swal.fire("Form Submitted!", "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed lorem erat eleifend ex semper, lobortis purus sed.");
                $( "#empForm" ).submit();
            }
        }), $(".validation-wizard").validate({
            ignore: "input[type=hidden]",
            errorClass: "text-danger",
            successClass: "text-success",
            highlight: function (element, errorClass) {
                $(element).removeClass(errorClass)
            },
            unhighlight: function (element, errorClass) {
                $(element).removeClass(errorClass)
            },
            errorPlacement: function (error, element) {
                error.insertAfter(element)
            },
            rules: {
                email: {
                    email: !0
                }
            }
        })

        $("#searchBtn").click(function (){
            var searchInput = $("#search").val();

            if( searchInput.length > 2 ){
                $("#searchEmpForm").submit();
            } else {
                $("#searchError").html('Type minimum 3 characters.');
            }
        });

        $("#faculty").change(function (){
            var faculty_id = $("#faculty").val();
            var _token = $('meta[name="csrf-token"]').attr('content');

            $.ajax({
                url: "{{ route('get_emp_institute') }}",
                type: "POST",
                data: {_token:_token,
                    faculty_id:faculty_id},
                success: function (data) {
                    $("#institute_id").html(data);
                }
            });
        });

        $("#nameTitle").change(function (){
            var selectedValue = $(this).val();

            var husbandName = 'Husband Name : <span class="danger">*</span>';
            var FatherName = 'Father Name : <span class="danger">*</span>';

            if( selectedValue == 7 ){
                $("#fatherName").html(FatherName);
            } else if( selectedValue == 8 ){
                $("#fatherName").html(husbandName);
            } else {
                $("#fatherName").html(FatherName);
            }
        });

        {{--$("#dept").change(function (){--}}
        {{--    alert('aa');--}}
        {{--    var gh = $("#dept").val();--}}
        {{--    alert(gh);--}}

        {{--    return false;--}}
        {{--    var request = $.ajax({--}}
        {{--        url: "{{ url('/get/hod') }}",--}}
        {{--        type: "POST",--}}
        {{--        data: {id : menuId},--}}
        {{--        dataType: "html",--}}
        {{--        cache: false,--}}
        {{--        success: function(data){--}}
        {{--            //$("#resultarea").text(data);--}}
        {{--        }--}}
        {{--    });--}}
        {{--})--}}
    </script>
@endsection
