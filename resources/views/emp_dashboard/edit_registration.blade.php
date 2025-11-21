@extends('layout.main')
@section('title','Employee Profile')

@section('main')
    <?php
    /*$emp_id=request('id');

    $date = \Carbon\Carbon::parse($emp->initial_joining_date);
    $now = \Carbon\Carbon::now();

    $diffDays = $date->diffInDays($now);
    $diffMonth = $date->diffInMonths($now);
    $diffYear = $date->diffInYears($now);*/
    ?>

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Employee Profile</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>

                    <li class="breadcrumb-item">Employee Profile</li>

                </ol>
            </div>
        </div>
    </div>

    <div class="row">
        {{--<div class="col-4">
            <div class="card">
                <div class="card-body" style="background: #fb9678;height: 242px;">
                    <h4 class="card-title" style="font-weight: 700;">{{ $emp->emp_name }}({{$emp->emp_status}})</h4>
                    @if($emp->father_name != null)<strong style="font-weight: 700;">Father Name:</strong> {{ $emp->father_name }}@endif <br>
                    @if( $emp->initial_joining_date != null )<strong style="font-weight: 700;">Initial Joining Date:</strong> {{ date('d-M-Y', strtotime($emp->initial_joining_date)) }} @endif<br>
                    @if( $emp->dob != null )<strong style="font-weight: 700;">DOB:</strong> {{ date('d-M-Y', strtotime($emp->dob)) }}@endif <br>
                    <strong style="font-weight: 700;">Service Period:</strong> Days: {{ $diffDays }} | Month: {{ $diffMonth }} | Year: {{ $diffYear }}<br>
                    <strong style="font-weight: 700;">Department:</strong> {{ $empDepartment->department_name }}<br>
                    <strong style="font-weight: 700;">Designation:</strong> {{ $empDesignation->designation }}<br>
                    <strong style="font-weight: 700;">Faculty:</strong> {{ $empFaculty->faculty }}<br>
                    <strong style="font-weight: 700;">Campus:</strong> {{ $empCampus->project }}<br>
                    <strong style="font-weight: 700;">Appointment nature:</strong> {{ $emp_appointment->appointment_nature }}
                </div>
            </div>
        </div>--}}

        {{--<div class="col-4">
            <div class="card">
                <div class="card-body" style="background: #ffdfd6;height: 242px;">
                    <h4 class="card-title">Search Employee</h4>

                    <form id="searchEmpForm" class="mt-4" method="post" action="{{route('search-emp')}}">
                        @csrf
                        <div class="form-group">

                            <input type="text" class="form-control" id="search" name="search" placeholder="Employee ID or Name" required>
                            <small id="emailHelp" class="form-text text-muted">Search Employee by name or by ID</small>
                            <div id="searchError" class="alert-danger"></div>
                        </div>
                        <button id="searchBtn" type="button" class="btn btn-dark">Search</button>
                    </form>
                </div>
            </div>
        </div>--}}
        {{--<div class="col-4">
            <div class="card">
                <div class="card-body" style="background: #d4f0fc;height: 242px;">

                    @if(file_exists( public_path('hr_emp_official_image/'.$emp_id.'.jpg') ))
                        <img src="{{asset('/public/hr_emp_official_image'.$emp_id.'.jpg')}}" width="25%">
                    @else
                        <img src="{{asset('/public/hr_emp_official_imageavatar.png')}}" width="25%">
                    @endif

                    <form class="mt-4" method="post" action="{{route('print-emp-breakdown')}}" target="_blank" style="float:right; padding-left:20px">
                        @csrf
                        <input type="hidden" name="emp_id" value="{{request()->route('id')}}">
                        <button type="submit" class="btn btn-dark"><i class="fas fa-address-card"></i> Salary Processing Report</button>
                    </form>

                    <form class="mt-4" method="post" action="{{route('activation-profile')}}" target="_blank" style="float:right; padding-left:20px; margin-top: -36px !important;">
                        @csrf
                        <input type="hidden" name="emp_id" value="{{request()->route('id')}}">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-address-card"></i> Profile Activation Report</button>
                    </form>
<br>

                    @if(file_exists( public_path('hr_emp_official_image/avatar.png') ))
                        <form class="mt-4" method="post" action="{{route('print-emp')}}" style="float:left;">
                            @csrf
                            <input type="hidden" name="emp_id" value="{{request()->route('id')}}">
                            <button type="submit" class="btn btn-success"><i class="fas fa-address-card"></i> Print Profile</button>
                        </form>
                        <form class="mt-4" method="post" action="{{route('hec-emp')}}" style="float:left; padding-left:20px">
                            @csrf
                            <input type="hidden" name="emp_id" value="{{request()->route('id')}}">
                            <button type="submit" class="btn btn-dark"><i class="fas fa-address-card"></i> Print HEC Profile</button>
                        </form>
                         @else
                        <h1 style="color: red;font-size: 20px;" >Image not found Please insert image! </h1>
                        <button class="btn btn-success"><i class="fas fa-address-card"></i> Print Profile</button>
                        <button class="btn btn-dark"><i class="fas fa-address-card"></i> Print HEC Profile</button>
                    @endif



                </div>
            </div>
        </div>--}}
        <div class="col-md-12">
            @if(session()->has('status'))
                <div class="alert alert-success">
                    {{ session()->get('status') }}
                </div>
            @endif

            @if(session()->has('errors'))
                <div class="alert alert-danger">
                    {{ session()->get('errors') }}
                </div>
            @endif
            <div class="card wizard-content">
                <div class="card-body" style="background: #bfffbf;">

                    <form action="{{route('update-emp')}}" id="empForm" class="validation-wizard wizard-circle" method="post" enctype="multipart/form-data">
                        <!-- Step 1 -->
                        @csrf()
                        <h6>Personal Information</h6>
                        <section>
                            <div class="row">
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wlastName2"> Emp ID : </label>
                                        <input type="text" class="form-control" id="" name="emp_id" readonly value="{{ $emp->emp_id }}">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wdate2">Machine ID : </label>
                                        <input type="text" class="form-control " id="" name="machine_id" readonly value="{{ $emp->machine_id }}">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Name Title : <span class="danger">*</span> </label>
                                        <select class="custom-select form-control required" id="" name="name_title">
                                            <option value="">--- Choose ---</option>
                                            @foreach ( $nTitle as $nt )
                                                <option value="{{ $nt->name_title_id }}" {{ ($nt->name_title_id == $emp->name_title_id) ? 'selected' : '' }}>{{ $nt->name_title }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wlastName2"> Employee Name : <span class="danger">*</span> </label>
                                        <input type="text" class="form-control required" id="" name="emp_name" value="{{ $emp->emp_name }}">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wlastName2">
                                            @if( $emp->marital_status == "Married" && $emp->gender == "Female" )
                                                Husband Name :
                                            @else
                                                Father Name :
                                            @endif
                                            <span class="danger">*</span> </label>
                                        <input type="text" class="form-control required" id="fatherName" name="fatherName" value="{{ $emp->father_name }}">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wdate2">Date of Birth : <span class="danger">*</span> </label>
                                        <input type="date" name="dob" class="form-control required" id="wdate2" value="{{ date('Y-m-d', strtotime($emp->dob)) }}">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wphoneNumber2">Employe NIC : <span class="danger">*</span> </label>
                                        <input type="text" name="emp_cnic" class="form-control required" id="" value="{{ $emp->nic }}">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wemailAddress2"> NIC Expiry Date : </label>
                                        <input type="date" name="cnic_exp_date" class="form-control" id="wdate2" value="{{ date('Y-m-d', strtotime($emp->nic_expiry_date)) }}">
                                    </div>
                                </div>
                                <div class="col-md-1">
                                    <div class="form-group">
                                        <label for="wlocation2">Religion : </label>
                                        <select class="custom-select form-control " id="religion" name="religion">
                                            <option value="">--- Choose ---</option>
                                            @if($emp->religion == "Islam")
                                                <option value="Islam" selected>Islam</option>
                                                <option value="Hinduism">Hinduism</option>
                                                <option value="Christianity">Christianity</option>
                                                <option value="Sikhism">Sikhism</option>
                                                <option value="Buddhism">Buddhism</option>
                                                <option value="Ahmadi">Ahmadi</option>
                                            @elseif($emp->religion == "Hinduism")
                                                <option value="Islam" >Islam</option>
                                                <option value="Hinduism" selected>Hinduism</option>
                                                <option value="Christianity">Christianity</option>
                                                <option value="Sikhism">Sikhism</option>
                                                <option value="Buddhism">Buddhism</option>
                                                <option value="Ahmadi">Ahmadi</option>
                                            @elseif($emp->religion == "Christianity")
                                                <option value="Islam" >Islam</option>
                                                <option value="Hinduism">Hinduism</option>
                                                <option value="Christianity" selected>Christianity</option>
                                                <option value="Sikhism">Sikhism</option>
                                                <option value="Buddhism">Buddhism</option>
                                                <option value="Ahmadi">Ahmadi</option>
                                            @elseif($emp->religion == "Sikhism")
                                                <option value="Islam" >Islam</option>
                                                <option value="Hinduism">Hinduism</option>
                                                <option value="Christianity">Christianity</option>
                                                <option value="Sikhism" selected>Sikhism</option>
                                                <option value="Buddhism">Buddhism</option>
                                                <option value="Ahmadi">Ahmadi</option>
                                            @elseif($emp->religion == "Buddhism")
                                                <option value="Islam" >Islam</option>
                                                <option value="Hinduism">Hinduism</option>
                                                <option value="Christianity">Christianity</option>
                                                <option value="Sikhism">Sikhism</option>
                                                <option value="Buddhism" selected>Buddhism</option>
                                                <option value="Ahmadi">Ahmadi</option>
                                            @elseif($emp->religion == "Ahmadi")
                                                <option value="Islam" >Islam</option>
                                                <option value="Hinduism">Hinduism</option>
                                                <option value="Christianity">Christianity</option>
                                                <option value="Sikhism">Sikhism</option>
                                                <option value="Buddhism">Buddhism</option>
                                                <option value="Ahmadi" selected>Ahmadi</option>
                                            @else
                                                <option value="Islam" selected>Islam</option>
                                                <option value="Hinduism">Hinduism</option>
                                                <option value="Christianity">Christianity</option>
                                                <option value="Sikhism">Sikhism</option>
                                                <option value="Buddhism">Buddhism</option>
                                                <option value="Ahmadi">Ahmadi</option>
                                            @endif

                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-1">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Gender : </label>
                                        <select class="custom-select form-control " id="" name="gender">
                                            <option value="">--- Choose ---</option>
                                            @if( $emp->gender == "Male" )
                                                <option value="Male" selected>Male</option>
                                                <option value="Female">Female</option>
                                            @elseif( $emp->gender == "Female" )
                                                <option value="Male">Male</option>
                                                <option value="Female" selected>Female</option>
                                            @else
                                                <option value="Male">Male</option>
                                                <option value="Female" >Female</option>
                                            @endif
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-1">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Marital Status : </label>
                                        <select class="custom-select form-control " id="" name="m_status">
                                            <option value="">--- Choose ---</option>
                                            @if( $emp->marital_status == "Single" )
                                                <option value="Single" selected>Single</option>
                                                <option value="Married">Married</option>
                                                <option value="Divorced">Divorced</option>
                                                <option value="Widow">Widow</option>
                                            @elseif( $emp->marital_status == "Married" )
                                                <option value="Single">Single</option>
                                                <option value="Married" selected>Married</option>
                                                <option value="Divorced">Divorced</option>
                                                <option value="Widow">Widow</option>
                                            @elseif( $emp->marital_status == "Divorced" )
                                                <option value="Single">Single</option>
                                                <option value="Married">Married</option>
                                                <option value="Divorced" selected>Divorced</option>
                                                <option value="Widow">Widow</option>
                                            @elseif( $emp->marital_status == "Widow" )
                                                <option value="Single">Single</option>
                                                <option value="Married">Married</option>
                                                <option value="Divorced">Divorced</option>
                                                <option value="Widow" selected>Widow</option>
                                            @else
                                                <option value="Single">Single</option>
                                                <option value="Married">Married</option>
                                                <option value="Divorced">Divorced</option>
                                                <option value="Widow">Widow</option>
                                            @endif
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-1">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Blood Group ID : </label>
                                        <select class="custom-select form-control " id="" name="blood_group">
                                            <option value="">--- Choose ---</option>
                                            @foreach ( $bGroup as $bg )
                                                <option value="{{ $bg->blood_group_id }}" {{ ($bg->blood_group_id == $emp->blood_group_id) ? 'selected' : '' }}>{{ $bg->blood_group }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-1">
                                    <div class="form-group">
                                        <label for="wdate2">Working Status</label>
                                        <select class="custom-select form-control " id="" name="working_status">
                                            <option value="">-Choose-</option>
                                            @if( $emp->working_status == "Working" )
                                                <option value="Working" selected>Working</option>
                                                <option value="Not Working">Not Working</option>
                                            @elseif( $emp->working_status == "Not Working" )
                                                <option value="Working">Working</option>
                                                <option value="Not Working" selected>Not Working</option>
                                            @else
                                                <option value="Working">Working</option>
                                                <option value="Not Working">Not Working</option>
                                            @endif
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-1">
                                    <div class="form-group">
                                        <label for="wdate2">Medical Plan : </label>
                                        <select class="custom-select form-control " id="medical_policy" name="medical_policy">
                                            <option value="">-Choose-</option>
                                            @if($emp->medical_policy == "Plan A")
                                                <option value="Plan A" selected>Plan A</option>
                                                <option value="Plan B">Plan B</option>
                                                <option value="Plan C">Plan C</option>
                                            @elseif($emp->medical_policy == "Plan B")
                                                <option value="Plan A">Plan A</option>
                                                <option value="Plan B" selected>Plan B</option>
                                                <option value="Plan C">Plan C</option>
                                            @elseif($emp->medical_policy == "Plan C")
                                                <option value="Plan A">Plan A</option>
                                                <option value="Plan B">Plan B</option>
                                                <option value="Plan C" selected>Plan C</option>
                                            @else
                                                <option value="Plan A">Plan A</option>
                                                <option value="Plan B">Plan B</option>
                                                <option value="Plan C">Plan C</option>
                                            @endif
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wdate2">Employee Cell No : <span class="danger">*</span> </label>
                                        <input type="number" class="form-control required" id="" name="emp_cell_no" value="{{ $emp->cell_no }}">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wdate2">House Phone No : </label>
                                        <input type="number" class="form-control " id="" name="house_phone" value="{{ $emp->house_phone_no }}">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wdate2">Official Email : </label>
                                        <input type="email" class="form-control " id="" name="official_email" value="{{ $emp->official_email }}">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wdate2">Personal Email : </label>
                                        <input type="email" class="form-control " id="" name="personal_email" value="{{ $emp->personal_email }}">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Retirement Date : </label>
                                        <input type="date" class="form-control" id="" name="retirement_date" @if( $emp->retirement_date != null ) value="{{ date('Y-m-d', strtotime($emp->retirement_date)) }}" @endif>
                                    </div>
                                </div>
                            </div>

                            <div class="row">

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Department : <span class="danger">*</span></label>
                                        <select class="form-control select2 custom-select required" id="dept" name="">
                                            <option value="">--- Choose ---</option>
                                            @foreach ( $departments as $depart )
                                                <option value="{{ $depart->department_id }}" {{ ($depart->department_id == $emp->department_id) ? 'selected' : '' }}>{{ $depart->department_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Designation : <span class="danger">*</span></label>
                                        <select class="select2 custom-select form-control required" id="" name="designation_id">
                                            <option value="">--- Choose ---</option>
                                            @foreach ( $designation as $desig )
                                                <option value="{{ $desig->designation_id }}" {{ ($desig->designation_id == $emp->designation_id) ? 'selected' : '' }}>{{ $desig->designation }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2"> HOD : <span class="danger">*</span></label>
                                        <select class="select2 custom-select form-control required" id="" name="hod">
                                            <option value="">--- Choose ---</option>
                                            @foreach ( $employees as $emps )
                                                <option value="{{$emps->emp_id}}" {{ ($emps->emp_id == $emp->hod) ? 'selected' : '' }}>{{$emps->emp_name}} - ({{$emps->emp_id}})</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                            </div>


                            <div class="row">


                            </div>


                            <div class="row">

                            </div>


                            <div class="row">

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Province : </label>
                                        <select class="select2 custom-select form-control " id="" name="province">
                                            <option value="">--- Choose ---</option>
                                            @foreach ( $province as $prov )
                                                <option value="{{ $prov->province_id }}" {{ ($prov->province_id == $emp->province_id) ? 'selected' : '' }}>{{ $prov->province }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2"> City : </label>
                                        <select class="select2 custom-select form-control " id="" name="city">
                                            <option value="">--- Choose ---</option>
                                            @foreach ( $city as $ci )
                                                <option value="{{ $ci->city_id }}" {{ ($ci->city_id == $emp->city_id) ? 'selected' : '' }}>{{ $ci->city }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Nationality : </label>
                                        <select class="select2 custom-select form-control " id="" name="nationality">
                                            <option value="">--- Choose ---</option>
                                            @foreach ( $nationality as $nat )
                                                <option value="{{ $nat->nationality_id }}" {{ ($nat->nationality_id == $emp->nationality_id) ? 'selected' : '' }}>{{ $nat->nationality }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                            </div>

                            <div class="row">


                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="wdate2">Permanent Address : </label>
                                        <input type="text" class="form-control " id="" name="p_address" value="{{ $emp->permanent_address }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Current Address : </label>
                                        <input type="text" class="form-control " id="" name="c_address" value="{{ $emp->current_address }}">
                                    </div>
                                </div>
                            </div>

                        </section>
                        <!-- Step 2 -->
                        <h6>Campus Information</h6>
                        <section>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2">Project / Campus : <span class="danger">*</span> </label>
                                        <select class="custom-select form-control required" id="" name="campus">
                                            <option value="">--- Choose ---</option>
                                            @foreach ( $projects as $campus )
                                                <option value="{{ $campus->project_id }}" {{ ($campus->project_id == $emp->project_id) ? 'selected' : '' }}>{{ $campus->project }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2">Faculty : <span class="danger">*</span> </label>
                                        <select class="custom-select form-control required" id="faculty" name="faculty">
                                            <option value="">--- Choose ---</option>
                                            @foreach ( $faculties as $fac )
                                                <option value="{{ $fac->faculty_id }}" {{ ($fac->faculty_id == $emp->faculty_id) ? 'selected' : '' }}>{{ $fac->faculty }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2">Institute : </label>
                                        <select class="custom-select form-control " id="institute_id" name="institute_id">
                                            <option value="">--- Choose ---</option>
                                            @foreach ( $faculty_institute as $fi )
                                                <option value="{{ $fi->institute_id }}" {{ ($fi->institute_id == $emp->institute_id) ? 'selected' : '' }}>{{ $fi->institute_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2">Department : </label>
                                        <select class="custom-select form-control " id="" name="department">
                                            <option value="">--- Choose ---</option>
                                            @foreach ( $departments as $depart )
                                                <option value="{{ $depart->department_id }}" {{ ($depart->department_id == $emp->department_id) ? 'selected' : '' }}>{{ $depart->department_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <!-- Step 3 -->
                        <h6>Designation Detail</h6>
                        <section>

<br><hr><br>

                            <table class="tablesaw table-striped table-hover table-bordered table no-wrap color-bordered-table inverse-bordered-table"
                                   data-tablesaw-mode="columntoggle" style="font-size: 12px;">
                                <thead>
                                <tr>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="persist" class="border">
                                        Designation</th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4" class="border">Designation Type
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col
                                        data-tablesaw-priority="3" class="border">Project / Campus</th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="2" class="border">Faculty
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="1" class="border">
                                        Department
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4" class="border">Joining
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4" class="border">Last Day
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4" class="border">Payscale
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4" class="border">Initial Status
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4" class="border">Current Status
                                    </th>
                                </tr>
                                </thead>
                                <tbody id="otherDesignation">
                                @foreach( $other_designation as $key => $value )
                                <tr>
                                    <td id="desig_{{$key}}" class="title">{{ $value->designation }}</td>
                                    <td id="dt_{{$key}}">{{ $value->designation_type }}</td>
                                    <td id="p_{{$key}}">{{ $value->project }}</td>
                                    <td id="f_{{$key}}">{{ $value->faculty }}</td>
                                    <td id="dn_{{$key}}">{{ $value->department_name }}</td>
                                    <td id="jd_{{$key}}">{{ date('d-M-y', strtotime($value->joining_date)) }}</td>
                                    <td id="lwd_{{$key}}">@if($value->last_working_date != null) {{ date('d-M-y', strtotime($value->last_working_date)) }} @endif</td>
                                    <td id="ps_{{$key}}">{{ $value->payscale }}</td>
                                    <td id="is_{{$key}}">{{ $value->initial_status }}</td>
                                    <td id="cs_{{$key}}">{{ $value->current_status }}</td>
                                </tr>
                                @endforeach
                                </tbody>
                            </table>

                        </section>
                        <!-- Step 4 -->
                        <h6>Qualification Detail</h6>
                        <section>
                            <!-- Ajax Qualification Detail Creation Form -->
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="card-header bg-info">
                                        <h4 class="mb-0 text-white">Add Qualification Detail</h4>
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" id="add_emp_qualification_emp_id" value="{{request()->route('id')}}">
                            <br>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2">Institute : </label>
                                        <input type="text" class="form-control " id="add_emp_qualification_institute" name="add_emp_qualification_institute" >
                                        <div id="add_emp_qualification_institute_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2">Qualification : </label>
                                        <select class="custom-select form-control " id="add_emp_qualification" name="add_emp_qualification">
                                            <option value="">--- Choose ---</option>
                                            @foreach ( $qualification as $qua )
                                                <option value="{{ $qua->qualification_id }}" >{{ $qua->qualification }}</option>
                                            @endforeach
                                        </select>
                                        <div id="add_emp_qualification_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2">Subject : </label>
                                        <select class="custom-select form-control " id="add_emp_qualification_subject" name="add_emp_qualification_subject">
                                            <option value="">--- Choose ---</option>
                                            @foreach ( $subject as $sub )
                                                <option value="{{ $sub->sub_id }}" >{{ $sub->sub_name }}</option>
                                            @endforeach
                                        </select>
                                        <div id="add_emp_qualification_subject_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2">Other Subject : </label>
                                        <input type="text" class="form-control " id="add_emp_qualification_other_subject" name="add_emp_qualification_other_subject" >
                                        <div id="add_emp_qualification_other_subject_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>

                            </div>

                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2">Period : </label>
                                        <input type="text" class="form-control " id="add_emp_qualification_period" name="add_emp_qualification_period" placeholder="Write period as 2002-2004" >
                                        <div id="add_emp_qualification_period_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2">Total Years : </label>
                                        <input type="text" class="form-control " id="add_emp_qualification_total_year" name="add_emp_qualification_total_year" >
                                        <div id="add_emp_qualification_total_year_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2">GPA / %age : </label>
                                        <input type="text" class="form-control " id="add_emp_qualification_gpa" name="add_emp_qualification_gpa" >
                                        <div id="add_emp_qualification_gpa_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <br>
                                        <input type="button" class="btn btn-lg btn-dark" id="add_emp_qualification_submit" name="addQualification" value="Add Qualification">
                                    </div>
                                </div>
                            </div>
                            <!-- Ajax Qualification Detail Creation Form -->
                            <br><hr><br>

                            <table class="tablesaw table-striped table-hover table-bordered table no-wrap color-bordered-table inverse-bordered-table"
                                   data-tablesaw-mode="columntoggle" style="font-size: 12px;">
                                <thead>
                                <tr>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="persist" class="border">
                                        Qualification</th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4" class="border">Subject
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col
                                        data-tablesaw-priority="3" class="border">Institute</th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="1" class="border">
                                        Period in Years
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4" class="border">Total Years
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4" class="border">GPA / %age
                                    </th>
                                </tr>
                                </thead>
                                <tbody id="otherQualification">
                                @foreach( $qualification_detail as $qd )
                                    <tr>
                                        <td class="title">{{ $qd->qualification }}</td>
                                        <td>{{ $qd->sub_name.' '.$qd->other_sub }}</td>
                                        <td>{{ $qd->institute }}</td>
                                        <td>{{ $qd->period }}</td>
                                        <td>{{ $qd->total_years }}</td>
                                        <td>{{ $qd->gpa_percentage }}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>

                        </section>

                        <!-- Step 6 -->
                        <h6>Experience Detail</h6>
                        <section>
                            <!-- Ajax Qualification Detail Creation Form -->
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="card-header bg-info">
                                        <h4 class="mb-0 text-white">Add Experience Detail</h4>
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" id="add_emp_experience_emp_id" value="{{request()->route('id')}}">
                            <br>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2">Institute / Organization : </label>
                                        <input type="text" class="form-control " id="add_emp_experience_institute" name="add_emp_experience_institute" >
                                        <div id="add_emp_experience_institute_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2">From Date : </label>
                                        <input type="date" class="form-control " id="add_emp_experience_from_date" name="add_emp_experience_from_date" >
                                        <div id="add_emp_experience_from_date_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2">To Date : </label>
                                        <input type="date" class="form-control " id="add_emp_experience_to_date" name="add_emp_experience_to_date" >
                                        <div id="add_emp_experience_to_date_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2">Nature Of Work : </label>
                                        <input type="text" class="form-control " id="add_emp_experience_nature_of_work" name="add_emp_experience_nature_of_work" >
                                        <div id="add_emp_experience_nature_of_work_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>

                            </div>

                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="wfirstName2">Position Held : </label>
                                        <input type="text" class="form-control " id="add_emp_experience_position_held" name="add_emp_experience_position_held" >
                                        <div id="add_emp_experience_position_held_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label for="wfirstName2">Reason For Leaving : </label>
                                        <input type="text" class="form-control " id="add_emp_experience_reason" name="add_emp_experience_reason" maxlength="200">
                                        <div id="add_emp_experience_reason_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <br>
                                        <input type="button" class="btn btn-lg btn-dark" id="add_emp_experience_submit" name="addExperience" value="Add Experience">
                                    </div>
                                </div>
                            </div>
                            <!-- Ajax Qualification Detail Creation Form -->
                            <br><hr><br>

                            <table class="tablesaw table-striped table-hover table-bordered table no-wrap color-bordered-table inverse-bordered-table"
                                   data-tablesaw-mode="columntoggle" style="font-size: 12px;">
                                <thead>
                                <tr>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="persist" class="border">
                                        Institute</th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4" class="border">From Date
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col
                                        data-tablesaw-priority="3" class="border">To Date</th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="1" class="border">
                                        Nature Of Work
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4" class="border">Position Held
                                    </th>
                                </tr>
                                </thead>
                                <tbody id="otherExperience">
                                @foreach( $experience_detail as $ed )
                                    <tr>
                                        <td class="title">{{ $ed->institute }}</td>
                                        <td>{{ date('d-M-y', strtotime($ed->from_date)) }}</td>
                                        <td>@if($ed->to_date != null) {{ date('d-M-y', strtotime($ed->to_date)) }} @endif</td>
                                        <td>{{ $ed->nature_of_work }}</td>
                                        <td>{{ $ed->position_held }}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>

                        </section>

                        <!-- Step 7 -->
                        <h6>Research & Publication</h6>
                        <section>
                            <!-- Ajax Qualification Detail Creation Form -->
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="card-header bg-info">
                                        <h4 class="mb-0 text-white">Add Research & Publication</h4>
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" id="add_emp_research_emp_id" value="{{request()->route('id')}}">
                            <br>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2">Title : </label>
                                        <input type="text" class="form-control " id="add_emp_research_title" name="add_emp_research_title" >
                                        <div id="add_emp_research_title_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2">Medium / Journal Name : </label>
                                        <input type="text" class="form-control " id="add_emp_research_medium" name="add_emp_research_medium" >
                                        <div id="add_emp_research_medium_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2">IL : </label>
                                        <select class="custom-select form-control " id="add_emp_research_il" name="add_emp_research_il">
                                            <option value="">--- Choose ---</option>
                                            <option value="International">International</option>
                                            <option value="Local">Local</option>
                                        </select>
                                        <div id="add_emp_research_il_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2">HEC Recognized : </label>
                                        <select class="custom-select form-control " id="add_emp_research_hec" name="add_emp_research_hec">
                                            <option value="">--- Choose ---</option>
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                        </select>
                                        <div id="add_emp_research_hec_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>

                            </div>

                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="wfirstName2">Impact Factor : </label>
                                        <input type="text" class="form-control " id="add_emp_research_factor" name="add_emp_research_factor" >
                                        <div id="add_emp_research_factor_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label for="wfirstName2">Publish Date : </label>
                                        <input type="date" class="form-control " id="add_emp_research_date" name="add_emp_research_date" >
                                        <div id="add_emp_research_date_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <br>
                                        <input type="button" class="btn btn-lg btn-dark" id="add_emp_research_submit" name="addResearch" value="Add Research & Publication">
                                    </div>
                                </div>
                            </div>
                            <!-- Ajax Qualification Detail Creation Form -->
                            <br><hr><br>

                            <table class="tablesaw table-striped table-hover table-bordered table no-wrap color-bordered-table inverse-bordered-table"
                                   data-tablesaw-mode="columntoggle" style="font-size: 12px;">
                                <thead>
                                <tr>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="persist" class="border">
                                        Title
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4" class="border">
                                        Medium / Journal Name
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col data-tablesaw-priority="3" class="border">
                                        IL
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="1" class="border">
                                        HEC Recognized
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4" class="border">
                                        Impact Factor
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4" class="border">
                                        Publish Date
                                    </th>
                                </tr>
                                </thead>
                                <tbody id="otherResearch">
                                @foreach( $research_detail as $rd )
                                    <tr>
                                        <td class="title">{{ $rd->title }}</td>
                                        <td>{{ $rd->medium_name }}</td>
                                        <td>{{ $rd->il }}</td>
                                        <td>{{ $rd->hec_recognized }}</td>
                                        <td>{{ $rd->impact_factor }}</td>
                                        <td>{{ date('d-M-y', strtotime($rd->publish_date)) }}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>

                        </section>

                        <!-- Step 8 -->
                        <h6>Honor and Awards</h6>
                        <section>
                            <!-- Ajax Qualification Detail Creation Form -->
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="card-header bg-info">
                                        <h4 class="mb-0 text-white">Add Awards</h4>
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" id="add_emp_award_emp_id" value="{{request()->route('id')}}">
                            <br>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="wfirstName2">Title : </label>
                                        <input type="text" class="form-control " id="add_emp_award_title" name="add_emp_award_title" >
                                        <div id="add_emp_award_title_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="wfirstName2">Institute : </label>
                                        <input type="text" class="form-control " id="add_emp_award_institute" name="add_emp_award_institute" >
                                        <div id="add_emp_award_institute_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="wfirstName2">Date Awarded : </label>
                                        <input type="date" class="form-control " id="add_emp_award_date" name="add_emp_award_date" >
                                        <div id="add_emp_award_date_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>

                            </div>

                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="wfirstName2">Valid Till : </label>
                                        <input type="date" class="form-control " id="add_emp_award_valid" name="add_emp_award_valid" >
                                        <div id="add_emp_award_valid_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <br>
                                        <input type="button" class="btn btn-lg btn-dark" id="add_emp_award_submit" name="addAward" value="Add Award">
                                    </div>
                                </div>
                                <div class="col-md-4"></div>
                            </div>
                            <!-- Ajax Qualification Detail Creation Form -->
                            <br><hr><br>

                            <table class="tablesaw table-striped table-hover table-bordered table no-wrap color-bordered-table inverse-bordered-table"
                                   data-tablesaw-mode="columntoggle" style="font-size: 12px;">
                                <thead>
                                <tr>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="persist" class="border">
                                        Title
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4" class="border">
                                        Institute
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col data-tablesaw-priority="3" class="border">
                                        Date Awarded
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="1" class="border">
                                        Valid Till
                                    </th>
                                </tr>
                                </thead>
                                <tbody id="otherAward">
                                @foreach( $award_detail as $ad )
                                    <tr>
                                        <td class="title">{{ $ad->title }}</td>
                                        <td>{{ $ad->institute }}</td>
                                        <td>@if( !empty($ad->date_awarded) ){{ date('d-M-y', strtotime($ad->date_awarded)) }}@endif</td>
                                        <td>@if($ad->valid_till != null) {{ date('d-M-y', strtotime($ad->valid_till)) }} @endif</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>

                        </section>

                        <h6>Memberships</h6>
                        <section>
                            <!-- Ajax Dependents Creation Form -->
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="card-header bg-info">
                                        <h4 class="mb-0 text-white">Add Memberships</h4>
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" id="add_memberships_emp_id" value="{{request()->route('id')}}">
                            <br>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="wfirstName2">Title : </label>
                                        <input type="text" class="form-control " id="add_memberships_title" name="add_memberships_title" >
                                        <div id="add_memberships_title_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Institute : </label>
                                        <input type="text" class="form-control " id="add_memberships_institute" name="add_memberships_institute" >
                                        <div id="add_memberships_institute_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Date Awarded : </label>
                                        <input type="date" class="form-control " id="add_memberships_date_awarded" name="add_memberships_date_awarded" >
                                        <div id="add_memberships_date_awarded_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Valid Till : </label>
                                        <input type="date" class="form-control " id="add_memberships_valid_till" name="add_memberships_valid_till" >
                                        <div id="add_memberships_valid_till_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <br>
                                        <input type="button" class="btn btn-lg btn-dark" id="add_memberships_submit" name="addMemberships" value="Add Memberships">
                                    </div>
                                </div>
                            </div>


                            <!-- Ajax Qualification Detail Creation Form -->
                            <br><hr><br>

                            <table class="tablesaw table-striped table-hover table-bordered table no-wrap color-bordered-table inverse-bordered-table"
                                   data-tablesaw-mode="columntoggle" style="font-size: 12px;">
                                <thead>
                                <tr>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4" class="border">
                                        Title
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col data-tablesaw-priority="3" class="border">
                                        Institute
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="1" class="border">
                                        Date Awarded
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="1" class="border">
                                        Valid Till
                                    </th>
                                </tr>
                                </thead>
                                <tbody id="otherMembership">
                                @foreach( $membership as $ms )
                                    @php
                                    if($ms->valid_till != null) {
                                    $ldate = date('d-M-y', strtotime($ms->valid_till));
                                    } else {
                                    $ldate = '';
                                    }
                                    @endphp

                                    <tr>
                                        <td class="title">{{ $ms->title }}</td>
                                        <td>{{ $ms->institute }}</td>
                                        <td>{{ date('d-M-y', strtotime($ms->data_awarded)) }}</td>
                                        <td>{{ $ldate }}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>

                        </section>

                        <!-- Step 9 -->
                        <h6>Dependents Detail</h6>
                        <section>
                            <!-- Ajax Dependents Creation Form -->
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="card-header bg-info">
                                        <h4 class="mb-0 text-white">Add Dependent</h4>
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" id="add_emp_dependent_emp_id" value="{{request()->route('id')}}">
                            <br>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="wfirstName2">Name : </label>
                                        <input type="text" class="form-control " id="add_emp_dependent_name" name="add_emp_dependent_name" >
                                        <div id="add_emp_dependent_name_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">DOB : </label>
                                        <input type="date" class="form-control " id="add_emp_dependent_dob" name="add_emp_dependent_dob" >
                                        <div id="add_emp_dependent_dob_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Gender : </label>
                                        <select class=" custom-select form-control " id="add_emp_dependent_gender" name="add_emp_dependent_gender">
                                            <option value="">--- Choose ---</option>
                                            <option value="Male">Male</option>
                                            <option value="Female">Female</option>
                                        </select>
                                        <div id="add_emp_dependent_gender_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Relation : </label>
                                        <input type="text" class="form-control " id="add_emp_dependent_relation" name="add_emp_dependent_relation" >
                                        <div id="add_emp_dependent_relation_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <br>
                                        <input type="button" class="btn btn-lg btn-dark" id="add_emp_dependent_submit" name="addDependent" value="Add Dependent">
                                    </div>
                                </div>
                            </div>


                            <!-- Ajax Qualification Detail Creation Form -->
                            <br><hr><br>

                            <table class="tablesaw table-striped table-hover table-bordered table no-wrap color-bordered-table inverse-bordered-table"
                                   data-tablesaw-mode="columntoggle" style="font-size: 12px;">
                                <thead>
                                <tr>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4" class="border">
                                        Name
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col data-tablesaw-priority="3" class="border">
                                        DOB
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="1" class="border">
                                        Gender
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="1" class="border">
                                        Relation
                                    </th>
                                </tr>
                                </thead>
                                <tbody id="otherDependent">
                                @foreach( $emp_dependent as $ed )
                                    <tr>
                                        <td class="title">{{ $ed->dependent_name }}</td>
                                        <td>{{ date('d-M-y', strtotime($ed->dependent_dob)) }}</td>
                                        <td>{{ $ed->dependent_gender }}</td>
                                        <td>{{ $ed->dependent_relation }}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>

                        </section>

                        <!-- Step 12 -->
                        <h6>Profile Completion</h6>
                        <section>
                            <!-- Ajax Qualification Detail Creation Form -->
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="card-header bg-info">
                                        <h4 class="mb-0 text-white">Profile Completion</h4>
                                    </div>
                                </div>
                            </div>
                            <br>
                            <div class="row">
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wdate2">Employee Status: </label>
                                        <select class="custom-select form-control " id="" name="emp_status">
                                            <option value="">--- Choose ---</option>
                                            @foreach ( $emp_status as $es )
                                                <option value="{{ $es }}" {{ ($es== $emp->emp_status) ? 'selected' : '' }}>{{ $es }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wdate2">Leaving Type: </label>
                                        <select class="custom-select form-control " id="" name="leaving_type_id">
                                            <option value="">--- Choose ---</option>
                                            @foreach ( $leaving_type as $lt )
                                                <option value="{{ $lt->leaving_type_id }}" {{ ($lt->leaving_type_id== $emp->leaving_type_id) ? 'selected' : '' }}>{{ $lt->leaving_type }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Leaving Date : </label>
                                        <input type="date" class="form-control" id="" name="leaving_date" @if( $emp->leaving_date != null ) value="{{ date('Y-m-d', strtotime($emp->leaving_date)) }}" @endif>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Leaving Reason : </label>
                                        <input type="text" class="form-control " id="" name="leaving_reason" value="{{ $emp->leaving_reason }}" maxlength="200">
                                    </div>
                                </div>

                                <div class="col-md-4"></div>
                            </div>
                            <!-- Ajax Qualification Detail Creation Form -->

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


    <script>
        $(document).ready(function() {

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
            enableAllSteps: 'true',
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
        });

        $("#designation_type").change(function () {
            var desigtype = $("#designation_type").val();
            var _token = $('meta[name="csrf-token"]').attr('content');

            $.ajax({
                url: "{{ route('get-desig') }}",
                type: "POST",
                data: {_token:_token, desigtype:desigtype},
                success: function (data) {
                    $("#desig").html(data);
                    //console.log(data);
                }
            });
        })

        //Add Employee Designation
        $("#add_emp_desig_submit").click(function (){

            var designation_type = $("#designation_type").val();
            var desig = $("#desig").val();
            var add_emp_desig_project = $("#add_emp_desig_project").val();
            var add_emp_desig_faculty = $("#add_emp_desig_faculty").val();
            var add_emp_desig_department = $("#add_emp_desig_department").val();
            var add_emp_desig_join_date = $("#add_emp_desig_join_date").val();
            var add_emp_desig_last_date = $("#add_emp_desig_last_date").val();
            var add_emp_desig_payscale = $("#add_emp_desig_payscale").val();
            var add_emp_desig_initial_status = $("#add_emp_desig_initial_status").val();
            var add_emp_desig_current_status = $("#add_emp_desig_current_status").val();
            var add_emp_desig_emp_id = $("#add_emp_desig_emp_id").val();

            var _token = $('meta[name="csrf-token"]').attr('content');


            if(designation_type == ""){
                $("#designation_type_msg").html('Select Designation type');
                return false;
            } else {
                $("#designation_type_msg").html('');
            }

            if(desig == ""){
                $("#desig_msg").html('Select Designation');
                return false;
            } else {
                $("#desig_msg").html('');
            }

            if(add_emp_desig_project == ""){
                $("#add_emp_desig_project_msg").html('Select Project / Campus');
                return false;
            } else {
                $("#add_emp_desig_project_msg").html('');
            }

            if(add_emp_desig_faculty == ""){
                $("#add_emp_desig_faculty_msg").html('Select Faculty');
                return false;
            } else {
                $("#add_emp_desig_faculty_msg").html('');
            }

            if(add_emp_desig_department == ""){
                $("#add_emp_desig_department_msg").html('Select Department');
                return false;
            } else {
                $("#add_emp_desig_department_msg").html('');
            }

            if(add_emp_desig_join_date == ""){
                $("#add_emp_desig_join_date_msg").html('Select Joining Date');
                return false;
            } else {
                $("#add_emp_desig_join_date_msg").html('');
            }

            if(add_emp_desig_payscale == ""){
                $("#add_emp_desig_payscale_msg").html('Insert Payscale');
                return false;
            } else {
                $("#add_emp_desig_payscale_msg").html('');
            }

            $('#add_emp_desig_submit').prop('disabled', true);

            $.ajax({
                url: "{{ route('add_emp_desig') }}",
                type: "POST",
                data: {_token:_token,
                        designation_type:designation_type,
                        desig:desig,
                        add_emp_desig_project:add_emp_desig_project,
                        add_emp_desig_faculty:add_emp_desig_faculty,
                        add_emp_desig_department:add_emp_desig_department,
                        add_emp_desig_join_date:add_emp_desig_join_date,
                        add_emp_desig_last_date:add_emp_desig_last_date,
                        add_emp_desig_payscale:add_emp_desig_payscale,
                        add_emp_desig_initial_status:add_emp_desig_initial_status,
                        add_emp_desig_current_status:add_emp_desig_current_status,
                        add_emp_desig_emp_id:add_emp_desig_emp_id},
                success: function (data) {
                    $("#otherDesignation").html(data);

                    $("#designation_type").val('');
                    $("#desig").val('');
                    $("#add_emp_desig_project").val('');
                    $("#add_emp_desig_faculty").val('');
                    $("#add_emp_desig_department").val('');
                    $("#add_emp_desig_join_date").val('');
                    $("#add_emp_desig_last_date").val('');
                    $("#add_emp_desig_payscale").val('');
                    $("#add_emp_desig_initial_status").val('');
                    $("#add_emp_desig_current_status").val('');

                    $('#add_emp_desig_submit').prop('disabled', false);
                }
            });

        });
        //Add Employee Designation Ends

        //Add Employee Qualification
        $("#add_emp_qualification_submit").click(function (){

            var add_emp_qualification_emp_id = $("#add_emp_qualification_emp_id").val();
            var add_emp_qualification_institute = $("#add_emp_qualification_institute").val();
            var add_emp_qualification = $("#add_emp_qualification").val();
            var add_emp_qualification_subject = $("#add_emp_qualification_subject").val();
            var add_emp_qualification_other_subject = $("#add_emp_qualification_other_subject").val();
            var add_emp_qualification_period = $("#add_emp_qualification_period").val();
            var add_emp_qualification_total_year = $("#add_emp_qualification_total_year").val();
            var add_emp_qualification_gpa = $("#add_emp_qualification_gpa").val();


            var _token = $('meta[name="csrf-token"]').attr('content');


            if(add_emp_qualification_institute == ""){
                $("#add_emp_qualification_institute_msg").html('Input Institute Name');
                return false;
            } else {
                $("#add_emp_qualification_institute_msg").html('');
            }

            if(add_emp_qualification == ""){
                $("#add_emp_qualification_msg").html('Select Qualification');
                return false;
            } else {
                $("#add_emp_qualification_msg").html('');
            }

            if(add_emp_qualification_subject == ""){
                $("#add_emp_qualification_subject_msg").html('Select Subject');
                return false;
            } else {
                $("#add_emp_qualification_subject_msg").html('');
            }

            if(add_emp_qualification_period == ""){
                $("#add_emp_qualification_period_msg").html('Input Time Duration');
                return false;
            } else {
                $("#add_emp_qualification_period_msg").html('');
            }

            $('#add_emp_qualification_submit').prop('disabled', true);

            $.ajax({
                url: "{{ route('add_emp_qualification') }}",
                type: "POST",
                data: {_token:_token,
                    add_emp_qualification_emp_id:add_emp_qualification_emp_id,
                    add_emp_qualification_institute:add_emp_qualification_institute,
                    add_emp_qualification:add_emp_qualification,
                    add_emp_qualification_subject:add_emp_qualification_subject,
                    add_emp_qualification_other_subject:add_emp_qualification_other_subject,
                    add_emp_qualification_period:add_emp_qualification_period,
                    add_emp_qualification_total_year:add_emp_qualification_total_year,
                    add_emp_qualification_gpa:add_emp_qualification_gpa},
                success: function (data) {
                    $("#otherQualification").html(data);

                    $("#add_emp_qualification_institute").val('');
                    $("#add_emp_qualification").val('');
                    $("#add_emp_qualification_subject").val('');
                    $("#add_emp_qualification_other_subject").val('');
                    $("#add_emp_qualification_period").val('');
                    $("#add_emp_qualification_total_year").val('');
                    $("#add_emp_qualification_gpa").val('');

                    $('#add_emp_qualification_submit').prop('disabled', false);
                }
            });

        });
        //Add Employee Qualification Ends

        //Add Employee Experience
        $("#add_emp_experience_submit").click(function (){

            var add_emp_experience_emp_id = $("#add_emp_experience_emp_id").val();
            var add_emp_experience_institute = $("#add_emp_experience_institute").val();
            var add_emp_experience_from_date = $("#add_emp_experience_from_date").val();
            var add_emp_experience_to_date = $("#add_emp_experience_to_date").val();
            var add_emp_experience_nature_of_work = $("#add_emp_experience_nature_of_work").val();
            var add_emp_experience_position_held = $("#add_emp_experience_position_held").val();
            var add_emp_experience_reason = $("#add_emp_experience_reason").val();


            var _token = $('meta[name="csrf-token"]').attr('content');


            if(add_emp_experience_institute == ""){
                $("#add_emp_experience_institute_msg").html('Input Institute / Organization Name');
                return false;
            } else {
                $("#add_emp_experience_institute_msg").html('');
            }

            if(add_emp_experience_from_date == ""){
                $("#add_emp_experience_from_date_msg").html('Select From Date');
                return false;
            } else {
                $("#add_emp_experience_from_date_msg").html('');
            }

            if(add_emp_experience_nature_of_work == ""){
                $("#add_emp_experience_nature_of_work_msg").html('Input Nature Of Work');
                return false;
            } else {
                $("#add_emp_experience_nature_of_work_msg").html('');
            }

            if(add_emp_experience_position_held == ""){
                $("#add_emp_experience_position_held_msg").html('Input Position Held');
                return false;
            } else {
                $("#add_emp_experience_position_held_msg").html('');
            }

            if(add_emp_experience_reason == ""){
                $("#add_emp_experience_reason_msg").html('Input Reason For Leaving');
                return false;
            } else {
                $("#add_emp_experience_reason_msg").html('');
            }

            $('#add_emp_experience_submit').prop('disabled', true);

            $.ajax({
                url: "{{ route('add_emp_experience') }}",
                type: "POST",
                data: {_token:_token,
                    add_emp_experience_emp_id:add_emp_experience_emp_id,
                    add_emp_experience_institute:add_emp_experience_institute,
                    add_emp_experience_from_date:add_emp_experience_from_date,
                    add_emp_experience_to_date:add_emp_experience_to_date,
                    add_emp_experience_nature_of_work:add_emp_experience_nature_of_work,
                    add_emp_experience_position_held:add_emp_experience_position_held,
                    add_emp_experience_reason:add_emp_experience_reason},
                success: function (data) {
                    $("#otherExperience").html(data);

                    $("#add_emp_experience_institute").val('');
                    $("#add_emp_experience_from_date").val('');
                    $("#add_emp_experience_to_date").val('');
                    $("#add_emp_experience_nature_of_work").val('');
                    $("#add_emp_experience_position_held").val('');
                    $("#add_emp_experience_reason").val('');

                    $('#add_emp_experience_submit').prop('disabled', false);
                }
            });

        });
        //Add Employee Experience Ends

        //Add Employee Research
        $("#add_emp_research_submit").click(function (){

            var add_emp_research_emp_id = $("#add_emp_research_emp_id").val();
            var add_emp_research_title = $("#add_emp_research_title").val();
            var add_emp_research_medium = $("#add_emp_research_medium").val();
            var add_emp_research_il = $("#add_emp_research_il").val();
            var add_emp_research_hec = $("#add_emp_research_hec").val();
            var add_emp_research_factor = $("#add_emp_research_factor").val();
            var add_emp_research_date = $("#add_emp_research_date").val();


            var _token = $('meta[name="csrf-token"]').attr('content');


            if(add_emp_research_title == ""){
                $("#add_emp_research_title_msg").html('Input Title');
                return false;
            } else {
                $("#add_emp_research_title_msg").html('');
            }

            if(add_emp_research_medium == ""){
                $("#add_emp_research_medium_msg").html('Input Medium / Journal Name');
                return false;
            } else {
                $("#add_emp_research_medium_msg").html('');
            }

            if(add_emp_research_il == ""){
                $("#add_emp_research_il_msg").html('Select IL');
                return false;
            } else {
                $("#add_emp_research_il_msg").html('');
            }

            if(add_emp_research_hec == ""){
                $("#add_emp_research_hec_msg").html('Select HEC Recognized');
                return false;
            } else {
                $("#add_emp_research_hec_msg").html('');
            }

            if(add_emp_research_factor == ""){
                $("#add_emp_research_factor_msg").html('Input Impact Factor');
                return false;
            } else {
                $("#add_emp_research_factor_msg").html('');
            }

            if(add_emp_research_date == ""){
                $("#add_emp_research_date_msg").html('Select Publish Date');
                return false;
            } else {
                $("#add_emp_research_date_msg").html('');
            }

            $('#add_emp_research_submit').prop('disabled', true);

            $.ajax({
                url: "{{ route('add_emp_research') }}",
                type: "POST",
                data: {_token:_token,
                    add_emp_research_emp_id:add_emp_research_emp_id,
                    add_emp_research_title:add_emp_research_title,
                    add_emp_research_medium:add_emp_research_medium,
                    add_emp_research_il:add_emp_research_il,
                    add_emp_research_hec:add_emp_research_hec,
                    add_emp_research_factor:add_emp_research_factor,
                    add_emp_research_date:add_emp_research_date},
                success: function (data) {
                    $("#otherResearch").html(data);

                    $("#add_emp_research_title").val('');
                    $("#add_emp_research_medium").val('');
                    $("#add_emp_research_il").val('');
                    $("#add_emp_research_hec").val('');
                    $("#add_emp_research_factor").val('');
                    $("#add_emp_research_date").val('');

                    $('#add_emp_research_submit').prop('disabled', false);
                }
            });

        });
        //Add Employee Research Ends

        //Add Employee Awards
        $("#add_emp_award_submit").click(function (){

            var add_emp_award_emp_id = $("#add_emp_award_emp_id").val();
            var add_emp_award_title = $("#add_emp_award_title").val();
            var add_emp_award_institute = $("#add_emp_award_institute").val();
            var add_emp_award_date = $("#add_emp_award_date").val();
            var add_emp_award_valid = $("#add_emp_award_valid").val();


            var _token = $('meta[name="csrf-token"]').attr('content');


            if(add_emp_award_title == ""){
                $("#add_emp_award_title_msg").html('Input Title');
                return false;
            } else {
                $("#add_emp_award_title_msg").html('');
            }

            if(add_emp_award_institute == ""){
                $("#add_emp_award_institute_msg").html('Input Institute Name');
                return false;
            } else {
                $("#add_emp_award_institute_msg").html('');
            }

            if(add_emp_award_date == ""){
                $("#add_emp_award_date_msg").html('Select awarded date');
                return false;
            } else {
                $("#add_emp_award_date_msg").html('');
            }


            $('#add_emp_award_submit').prop('disabled', true);

            $.ajax({
                url: "{{ route('add_emp_award') }}",
                type: "POST",
                data: {_token:_token,
                    add_emp_award_emp_id:add_emp_award_emp_id,
                    add_emp_award_title:add_emp_award_title,
                    add_emp_award_institute:add_emp_award_institute,
                    add_emp_award_date:add_emp_award_date,
                    add_emp_award_valid:add_emp_award_valid},
                success: function (data) {
                    $("#otherAward").html(data);

                    $("#add_emp_award_title").val('');
                    $("#add_emp_award_institute").val('');
                    $("#add_emp_award_date").val('');
                    $("#add_emp_award_valid").val('');

                    $('#add_emp_award_submit').prop('disabled', false);
                }
            });

        });
        //Add Employee Awards Ends

        //Add Employee Memberships
        $("#add_memberships_submit").click(function (){

            var add_memberships_emp_id = $("#add_memberships_emp_id").val();
            var add_memberships_title = $("#add_memberships_title").val();
            var add_memberships_institute = $("#add_memberships_institute").val();
            var add_memberships_date_awarded = $("#add_memberships_date_awarded").val();
            var add_memberships_valid_till = $("#add_memberships_valid_till").val();


            var _token = $('meta[name="csrf-token"]').attr('content');


            if(add_memberships_title == ""){
                $("#add_memberships_title_msg").html('Input Title');
                return false;
            } else {
                $("#add_memberships_title_msg").html('');
            }

            if(add_memberships_institute == ""){
                $("#add_memberships_institute_msg").html('Input Institute Name');
                return false;
            } else {
                $("#add_memberships_institute_msg").html('');
            }

            if(add_memberships_date_awarded == ""){
                $("#add_memberships_date_awarded_msg").html('Select awarded date');
                return false;
            } else {
                $("#add_memberships_date_awarded_msg").html('');
            }


            $('#add_memberships_submit').prop('disabled', true);

            $.ajax({
                url: "{{ route('add_emp_membership') }}",
                type: "POST",
                data: {_token:_token,
                    add_memberships_emp_id:add_memberships_emp_id,
                    add_memberships_title:add_memberships_title,
                    add_memberships_institute:add_memberships_institute,
                    add_memberships_date_awarded:add_memberships_date_awarded,
                    add_memberships_valid_till:add_memberships_valid_till},
                success: function (data) {
                    $("#otherMembership").html(data);

                    $("#add_memberships_title").val('');
                    $("#add_memberships_institute").val('');
                    $("#add_memberships_date_awarded").val('');
                    $("#add_memberships_valid_till").val('');

                    $('#add_memberships_submit').prop('disabled', false);
                }
            });

        });
        //Add Employee Memberships Ends

        //Add Employee Constant Allowance
        $("#add_emp_constant_btn").click(function (){

            var add_emp_constant_date = $("#add_emp_constant_date").val();
            var add_emp_constant_allowance = $("#add_emp_constant_allowance").val();
            var add_emp_constant_amount = $("#add_emp_constant_amount").val();
            var add_emp_award_emp_id = $("#add_emp_award_emp_id").val();


            var _token = $('meta[name="csrf-token"]').attr('content');


            if(add_emp_constant_date == ""){
                $("#add_emp_constant_date_msg").html('Choose Date');
                return false;
            } else {
                $("#add_emp_constant_date_msg").html('');
            }

            if(add_emp_constant_allowance == ""){
                $("#add_emp_constant_allowance_msg").html('Choose Allowance Type');
                return false;
            } else {
                $("#add_emp_constant_allowance_msg").html('');
            }

            if(add_emp_constant_amount == ""){
                $("#add_emp_constant_amount_msg").html('Input amount');
                return false;
            } else {
                $("#add_emp_constant_amount_msg").html('');
            }


            $('#add_emp_constant_btn').prop('disabled', true);

            $.ajax({
                url: "{{ route('add_emp_allowance') }}",
                type: "POST",
                data: {_token:_token,
                    add_emp_award_emp_id:add_emp_award_emp_id,
                    add_emp_constant_date:add_emp_constant_date,
                    add_emp_constant_allowance:add_emp_constant_allowance,
                    add_emp_constant_amount:add_emp_constant_amount},
                success: function (data) {
                    $("#otherConstant").html(data);

                    $("#add_emp_constant_date").val('');
                    $("#add_emp_constant_allowance").val('');
                    $("#add_emp_constant_amount").val('');

                    $('#add_emp_constant_btn').prop('disabled', false);
                }
            });

        });
        //Add Employee Constant Allowance

        //Add Employee Dependent
        $("#add_emp_dependent_submit").click(function (){

            var add_emp_dependent_emp_id = $("#add_emp_dependent_emp_id").val();
            var add_emp_dependent_name = $("#add_emp_dependent_name").val();
            var add_emp_dependent_dob = $("#add_emp_dependent_dob").val();
            var add_emp_dependent_gender = $("#add_emp_dependent_gender").val();
            var add_emp_dependent_relation = $("#add_emp_dependent_relation").val();


            var _token = $('meta[name="csrf-token"]').attr('content');


            if(add_emp_dependent_name == ""){
                $("#add_emp_dependent_name_msg").html('Input Dependent Name');
                return false;
            } else {
                $("#add_emp_dependent_name_msg").html('');
            }

            if(add_emp_dependent_dob == ""){
                $("#add_emp_dependent_dob_msg").html('Choose Dependent Date of Birth');
                return false;
            } else {
                $("#add_emp_dependent_dob_msg").html('');
            }

            if(add_emp_dependent_gender == ""){
                $("#add_emp_dependent_gender_msg").html('Choose Dependent Gender');
                return false;
            } else {
                $("#add_emp_dependent_gender_msg").html('');
            }

            if(add_emp_dependent_relation == ""){
                $("#add_emp_dependent_relation_msg").html('Input Relation with Dependent');
                return false;
            } else {
                $("#add_emp_dependent_relation_msg").html('');
            }

            $('#add_emp_dependent_submit').prop('disabled', true);

            $.ajax({
                url: "{{ route('add_emp_dependent') }}",
                type: "POST",
                data: {_token:_token,
                    add_emp_dependent_emp_id:add_emp_dependent_emp_id,
                    add_emp_dependent_name:add_emp_dependent_name,
                    add_emp_dependent_dob:add_emp_dependent_dob,
                    add_emp_dependent_gender:add_emp_dependent_gender,
                    add_emp_dependent_relation:add_emp_dependent_relation},
                success: function (data) {
                    $("#otherDependent").html(data);

                    $("#add_emp_dependent_name").val('');
                    $("#add_emp_dependent_dob").val('');
                    $("#add_emp_dependent_gender").val('');
                    $("#add_emp_dependent_relation").val('');

                    $('#add_emp_dependent_submit').prop('disabled', false);
                }
            });

        });
        //Add Employee Dependent

        //Add Employee Vaccination
        $("#add_emp_dose_submit").click(function (){

            var add_emp_dose_emp_id = $("#add_emp_dose_emp_id").val();
            var add_emp_dose = $("#add_emp_dose").val();
            var add_emp_dose_name = $("#add_emp_dose_name").val();
            var add_emp_dose_date = $("#add_emp_dose_date").val();

            var _token = $('meta[name="csrf-token"]').attr('content');


            if(add_emp_dose == ""){
                $("#add_emp_dose_msg").html('Choose Dose Number');
                return false;
            } else {
                $("#add_emp_dose_msg").html('');
            }

            if(add_emp_dose_name == ""){
                $("#add_emp_dose_name_msg").html('Input Dose Name');
                return false;
            } else {
                $("#add_emp_dose_name_msg").html('');
            }

            if(add_emp_dose_date == ""){
                $("#add_emp_dose_date_msg").html('Input Vaccination Date');
                return false;
            } else {
                $("#add_emp_dose_date_msg").html('');
            }

            $('#add_emp_dose_submit').prop('disabled', true);

            $.ajax({
                url: "{{ route('add_emp_vaccine') }}",
                type: "POST",
                data: {_token:_token,
                    add_emp_dose_emp_id:add_emp_dose_emp_id,
                    add_emp_dose:add_emp_dose,
                    add_emp_dose_name:add_emp_dose_name,
                    add_emp_dose_date:add_emp_dose_date},
                success: function (data) {
                    $("#otherVaccine").html(data);

                    $("#add_emp_dose").val('');
                    $("#add_emp_dose_name").val('');
                    $("#add_emp_dose_date").val('');

                    $('#add_emp_dose_submit').prop('disabled', false);
                }
            });

        });
        //Add Employee Vaccination

        $("#showAllowanceTable").click(function (){
            $("#allowanceTable").show();
        });

        $("#showDeductionTable").click(function (){
            $("#DeductionTable").show();
        });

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

        function editOtherDesig(recId, designationId){

            var jd_0 = $("#jd_"+recId).text();
            var lwd_0 = $("#lwd_"+recId).text();
            var ps_0 = $("#ps_"+recId).text();
            var is_0 = $("#is_"+recId).text();
            var cs_0 = $("#cs_"+recId).text();

            $("#desig_00").hide();
            $("#desig_01").hide();
            $("#desig_form_1").show();
            $("#desig_form_2").show();

            $("#desig_form_1").attr('data-designation-id', designationId);

            var mydate = new Date(jd_0);
            var month = ["01", "02", "03", "04", "05", "06",
                "07", "08", "09", "10", "11", "12"][mydate.getMonth()];
            var date = ["01", "02", "03", "04", "05", "06",
                "07", "08", "09", "10", "11", "12", "13", "14", "15", "16", "17", "18",
                "19", "20", "21", "22", "23", "24", "25", "26", "27", "28", "29", "30", "30", "31"][mydate.getDate()-1];
            var str = mydate.getFullYear()+'-'+month+'-'+date;



            //var add_emp_desig_join_date = document.getElementById("add_emp_desig_join_date").value = "2022-12-23";
            var update_emp_desig_join_date = document.getElementById("update_emp_desig_join_date").value = str;
            var update_emp_desig_last_date = $("#update_emp_desig_last_date").val(lwd_0);
            var update_emp_desig_payscale = $("#update_emp_desig_payscale").val(ps_0);
            var update_emp_desig_initial_status = $("#update_emp_desig_initial_status ").val(is_0);
            var update_emp_desig_current_status = $("#update_emp_desig_current_status").val(cs_0);

        }


        //Update Employee Designation
        $("#update_emp_desig_submit").click(function (){

            var update_emp_desig_last_date = $("#update_emp_desig_last_date").val();
            var update_emp_desig_initial_status = $("#update_emp_desig_initial_status").val();
            var update_emp_desig_current_status = $("#update_emp_desig_current_status").val();
            var add_emp_desig_emp_id = $("#add_emp_desig_emp_id").val();

            var ddi = $("#desig_form_1").attr('data-designation-id');

            var _token = $('meta[name="csrf-token"]').attr('content');


            $('#update_emp_desig_submit').prop('disabled', true);

            $.ajax({
                url: "{{ route('update_emp_desig') }}",
                type: "POST",
                data: {_token:_token,
                    update_emp_desig_last_date:update_emp_desig_last_date,
                    update_emp_desig_initial_status:update_emp_desig_initial_status,
                    update_emp_desig_current_status:update_emp_desig_current_status,
                    add_emp_desig_emp_id:add_emp_desig_emp_id,
                    ddi:ddi},
                success: function (data) {
                    $("#otherDesignation").html(data);

                    $('#update_emp_desig_submit').prop('disabled', false);

                    $("#desig_00").show();
                    $("#desig_01").show();
                    $("#desig_form_1").hide();
                    $("#desig_form_2").hide();

                }
            });

        });
        //Update Employee Designation Ends


        //Delete Constant Allowance
        function deleteAllowance(empId, aId){
            var empId = empId;
            var aId = aId;
            var _token = $('meta[name="csrf-token"]').attr('content');

            $.ajax({
                url: "{{ route('delete-allowance') }}",
                type: "POST",
                data: {_token:_token,
                    empId:empId,
                    aId:aId},
                success: function (data) {
                    alert('Allowance deleted successfully');
                }
            });
        }
        //Delete Constant Allowance


        //Add Deduction Allowance
        $("#add_emp_deduction_btn").click(function (){

            var add_emp_deduction = $("#add_emp_deduction").val();
            var add_emp_deduction_amount = $("#add_emp_deduction_amount").val();
            var add_emp_deduction_per = $("#add_emp_deduction_per").val();
            var add_emp_award_emp_id = $("#add_emp_award_emp_id").val();

            var _token = $('meta[name="csrf-token"]').attr('content');

            $.ajax({
                url: "{{ route('add_emp_deduction') }}",
                type: "POST",
                data: {_token:_token,
                    add_emp_award_emp_id:add_emp_award_emp_id,
                    add_emp_deduction:add_emp_deduction,
                    add_emp_deduction_amount:add_emp_deduction_amount,
                    add_emp_deduction_per:add_emp_deduction_per},
                success: function (data) {
                    $("#otherDeduction").html(data);

                    $("#add_emp_deduction").val('');
                    $("#add_emp_deduction_amount").val('');
                    $("#add_emp_deduction_per").val('');

                }
            });

        });
        //Add Deduction Allowance

        //Delete Deduction Allowance
        function deleteDeduction(empId, dId){
            var empId = empId;
            var dId = dId;
            var _token = $('meta[name="csrf-token"]').attr('content');

            $.ajax({
                url: "{{ route('delete-deduction') }}",
                type: "POST",
                data: {_token:_token,
                    empId:empId,
                    dId:dId},
                success: function (data) {
                    alert('Deduction deleted successfully');
                }
            });
        }
        //Delete Deduction Allowance
    </script>
@endsection
