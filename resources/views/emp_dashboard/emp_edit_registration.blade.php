@extends('layout.main')
@section('title','Employee Registration')

@section('style')
    <link href="{{ asset('public/assets/node_modules/select2/dist/css/select2.css') }}" rel="stylesheet">
@endsection

@section('main')
    <?php
    $emp_id = request('id');
    //dd($emp_id);

    $date = \Carbon\Carbon::parse($emp->initial_joining_date);
    $now = \Carbon\Carbon::now();

    $diffDays = $date->diffInDays($now);
    $diffMonth = $date->diffInMonths($now);
    $diffYear = $date->diffInYears($now);
    ?>
<style>

.employee-item {
            font-size: 14px;
            padding: 5px;
            color: #333;
        }

        .employee-item strong {
            font-weight: bold;
        }

        .employee-item span {
            color: #555;
        }
</style>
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

    <div class="card">
        <div class="card-body p-b-0">
            <div class="tab-content">
                <div class="tab-pane active" id="home7" role="tabpanel">
                    {{-- <div class="p-20"> --}}
                    <form id="searchEmpForm" class="mt-4" method="post" action="{{route('search-emp')}}">
                        @csrf
                        <div class="row">
                            <div class="col-md-8" style="margin-top: -28px;margin-bottom: 14px">

                                @if (isset($employee))
                                    <div style="width: 100%;">
                                        <div style="width: 12%; float: left; margin-right: 1%;">
                                            <img style="border: 2px solid #CCC; border-radius: 8px;"
                                            src="{{ file_exists(public_path('profile_images/' . $employee->emp_id . '.jpg')) ? url('public/profile_images/' . $employee->emp_id . '.jpg') : url('public/profile_images/dummy.jpg') }}"
                                            class="img-fluid">
                                        </div>
                                        <div style="overflow: hidden;">
                                            <div class="d-flex align-items-center">
                                                <div style="color: rgb(0 128 0); font-size: 25px; font-weight: 600;">
                                                    {{ $employee->emp_name ? $employee->emp_name . ' ' : '' }}
                                                    {{ $e_status }}

                                                    {{   (isset($employee->father_name) ?
                                                        str_replace(['w/o', 'W/o', 'wife of', 'W/O', 'S/O', 'D/O', 'D/o'], '', $employee->father_name) : '')}}
                                                </div>
                                            </div>
                                            <div style="color: rgb(0 128 0);font-weight: 400;">
                                                <b style="font-size: 16px;">{{ '(' . $employee->emp_id . ')' }}</b>
                                            </div>
                                            <div style="font-weight: 400; color: black;">
                                                <b style="font-size: 15px;">
{{--                                                    {{ isset($employee->designation->designation) ? $employee->designation->designation : '' }} {{(isset($employee->designation) ? '-' : '' )}}--}}

                                                    @if (isset($employee->emp_status))
                                                        {{ (isset($employee->emp_status) ? '(' :'' ) . $employee->emp_status . (isset($employee->emp_status) ? ')' :'' ) }}
                                                    @endif
                                                </b>
                                            </div>
                                            <div style="font-weight: 400; color: black; padding: 0px;">
                                                <b style="font-size: 15px;">
                                                    {{ $employee->project ? $employee->project->project . (isset($employee->faculty->faculty_short_name) ? ' -' :'' ) .(isset($employee->faculty->faculty_short_name) ? '(' :'' ) . (isset($employee->faculty->faculty_short_name) ? $employee->faculty->faculty_short_name :'' ) . (isset($employee->faculty->faculty_short_name) ? ')' :'' ).(isset($employee->department->department_name) ? '-' : '' ) : '' }}
                                                    @if (isset($employee->department->department_name))
                                                        {{ $employee->department->department_name }}
                                                    @endif
                                                </b>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                            </div>
                            <div class="col-md-4" style="margin-top: -11px">

                                <div class="form-group">

                                    <div class="input-group-prepend">

                                <span class="input-group-text" id="basic-addon33"><i class="ti-user"></i></span>

                                        {{--                                <input type="text" class="form-control" id="search" name="search" placeholder="Search Employee ID " required>--}}
                                        <select id="emp" name="search"
                                                class="select2 form-control custom-select "
                                                required>
                                            <option value="" selected disabled>Choose Employee</option>
                                            @foreach ( $empp as $row )
                                            <option value="{{ $row->emp_id }}"
                                                @if (request('emp_id') == $row->emp_id) selected @endif
                                                data-designation="{{ $row->designation }}"
                                                data-department="{{ $row->department_name }}">
                                                {{ $row->emp_name }} - ({{ $row->emp_id }})
                                            </option>
                                            @endforeach
                                        </select>
                                        <div id="searchError" class="alert-danger"></div>
                                        <button id="searchBtn" type="submit" class="btn btn-dark">Search</button>
                                    </div>

                                    <small id="emailHelp" class="form-text text-muted">Search Employee by ID</small>

                                </div>

                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    </div>


    <div class="row">
        <div class="col-6">
            <div class="card">
                <div class="card-body" style="background: #fb9678;height: 242px;">
                    <div style="margin-top: -10px;">
                        <h4 class="card-title" style="font-weight: 700;">{{ $emp->emp_name }}({{$emp->emp_status}})</h4>
                        @if($emp->father_name != null)
                            <strong style="font-weight: 700;">Father Name:</strong> {{ $emp->father_name }}
                        @endif <br>
                        @if( $emp->initial_joining_date != null )
                            <strong style="font-weight: 700;">Initial Joining
                                Date:</strong> {{ date('d-M-Y', strtotime($emp->initial_joining_date)) }}
                        @endif<br>
                        @if( $emp->dob != null )
                            <strong style="font-weight: 700;">DOB:</strong> {{ date('d-M-Y', strtotime($emp->dob)) }}
                        @endif <br>
                        <strong style="font-weight: 700;">Service Period:</strong> Days: {{ $diffDays }} |
                        Month: {{ $diffMonth }} | Year: {{ $diffYear }}<br>
                        <strong style="font-weight: 700;">Department:</strong> {{ $empDepartment->department_name }}<br>
                        <strong style="font-weight: 700;">Designation:</strong>
{{--                        @if(isset($empDesignation->designation)){{ $empDesignation->designation }}@endif--}}
                        {{$current_designation->designation}}
                        <br>
                        <strong style="font-weight: 700;">Faculty:</strong> {{ $empFaculty->faculty }}<br>
                        <strong style="font-weight: 700;">Campus:</strong> {{ $empCampus->project }}<br>
                        <strong style="font-weight: 700;">Appointment
                            nature:</strong> {{ $emp_appointment->appointment_nature }}
                    </div>
                </div>
            </div>
        </div>

        {{-- <div class="col-4">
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
        </div> --}}
        <div class="col-6">
            <div class="card">
                <div class="card-body" style="background: #d4f0fc;height: 242px;">
                    {{--                    <h4 class="card-title">Export Options</h4>--}}
                    {{-- @if(file_exists( public_path('hr_emp_official_image/'.$emp_id.'.jpg') ))
                        <img src="{{asset('hr_emp_official_image/'.$emp_id.'.jpg')}}" width="25%">
                    @else
                        <img src="{{asset('hr_emp_official_image/avatar.png')}}" width="25%">
                    @endif --}}
                    <div style="margin-top: -2px;">
                        <form class="" method="post" action="{{route('print-emp-breakdown')}}" target="_blank">
                            @csrf
                            <input type="hidden" name="emp_id" value="{{request()->route('id')}}">
                            <button type="submit" class="btn btn-dark"><i class="fas fa-address-card"></i> Salary
                                Processing Report
                            </button>
                        </form>
                        <br>
                        <div style="float: top;">
                            <form class="" method="post" action="{{route('activation-profile')}}" target="_blank">
                                @csrf
                                <input type="hidden" name="emp_id" value="{{request()->route('id')}}">
                                <button type="submit" class="btn btn-primary"><i class="fas fa-address-card"></i>
                                    Profile Activation Report
                                </button>
                            </form>
                        </div>
                        {{--                     @if(file_exists( public_path('hr_emp_official_image/'.$emp_id.'.jpg') ))--}}
                        @if(file_exists( public_path('hr_emp_official_image/avatar.png') ))
                            <form class="mt-4" method="post" action="{{route('print-emp')}}" target="_blank" style="float:left;">
                                @csrf
                                <input type="hidden" name="emp_id" value="{{request()->route('id')}}">
                                <button type="submit" class="btn btn-success"><i class="fas fa-address-card"></i> Print
                                    Profile
                                </button>
                            </form>
                            <div style="float: bottom;">
                                <form class="mt-4" method="post" action="{{route('hec-emp')}}" target="_blank"
                                      style="padding-left:20px">
                                    @csrf
                                    <input type="hidden" name="emp_id" value="{{request()->route('id')}}">
                                    <button type="submit" style="margin-top: 58px;margin-left: -123px;"
                                            class="btn btn-dark"><i class="fas fa-address-card"></i> Print HEC Profile
                                    </button>
                                </form>
                            </div>
                        @else
                            <h1 style="color: red;font-size: 20px;">Image not found Please insert image! </h1>
                            <button class="btn btn-success"><i class="fas fa-address-card"></i> Print Profile</button>
                            <button class="btn btn-dark"><i class="fas fa-address-card"></i> Print HEC Profile</button>
                        @endif


                    </div>

                </div>
            </div>
        </div>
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

            <div id="loadingIcon" style="position: fixed;padding: 0;margin: 0px auto;top: 0;left: 0;width: 100%;height: 100%;background: rgba(0, 0, 0, 0.5);z-index: 99; text-align: center; display: none">
                <img src="{{asset('/public/loading_icon/grey_style.gif')}}" width="10%" style="position: relative;top: 50%;-ms-transform: translateY(-50%);    transform: translateY(-50%);">
            </div>

            <div class="card wizard-content">
                <div class="card-body" style="background: #bfffbf;">
                    <!-- <h4 class="card-title">Step wizard with validation</h4>
                    <h6 class="card-subtitle">You can us the validation like what we did</h6> -->
                    <form action="{{route('update-emp')}}" id="empForm" class="validation-wizard wizard-circle"
                          method="post" enctype="multipart/form-data">
                        <!-- Step 1 -->
                        @csrf()
                        <h6>Personal Information</h6>
                        <section>
                            <div class="row">
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wlastName2"> Emp ID : </label>
                                        <input type="text" class="form-control" id="" name="emp_id" readonly
                                               value="{{ $emp->emp_id }}">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wdate2">Machine ID : </label>
                                        <input type="text" class="form-control " id="" name="machine_id" readonly
                                               value="{{ $emp->machine_id }}">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Name Title : <span class="danger">*</span> </label>
                                        <select class="custom-select form-control required" id="" name="name_title">
                                            <option value="">--- Choose ---</option>
                                            @foreach ( $nTitle as $nt )
                                                <option
                                                    value="{{ $nt->name_title_id }}" {{ ($nt->name_title_id == $emp->name_title_id) ? 'selected' : '' }}>{{ $nt->name_title }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wlastName2"> Employee Name : <span class="danger">*</span> </label>
                                        <input type="text" class="form-control required" id="" name="emp_name"
                                               value="{{ $emp->emp_name }}">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wlastName2">
                                            @if( ($emp->marital_status == "Married" || $emp->marital_status == "Widow") && $emp->gender == "Female" )
                                                Husband Name :
                                            @else
                                                Father Name :
                                            @endif
                                            <span class="danger">*</span> </label>
                                        <input type="text" class="form-control required" id="fatherName"
                                               name="fatherName" value="{{ $emp->father_name }}">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wdate2">Date of Birth : <span class="danger">*</span> </label>
                                        <input type="date" name="dob" class="form-control required" id="wdate2"
                                               value="{{ date('Y-m-d', strtotime($emp->dob)) }}">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wphoneNumber2">Employe NIC : <span class="danger">*</span> </label>
                                        <input type="text" name="emp_cnic" class="form-control required" id=""
                                               value="{{ $emp->nic }}">
                                    </div>
                                </div>
                                <div class="col-md-1">
                                    <div class="form-group">
                                        <label for="wemailAddress2"> NIC Life Time : </label>
                                        <input type="checkbox" name="nic_life_time" class="form-control" {{ ($emp->nic_life_time=='on') ? 'checked' : '' }}>
                                    </div>
                                </div>
                                <div class="col-md-1">
                                    <div class="form-group">
                                        <label for="wemailAddress2"> NIC Expiry Date : </label>
                                        <input type="date" name="cnic_exp_date" class="form-control" id="wdate2"
                                               value="{{ date('Y-m-d', strtotime($emp->nic_expiry_date)) }}">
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
                                                <option value="Islam">Islam</option>
                                                <option value="Hinduism" selected>Hinduism</option>
                                                <option value="Christianity">Christianity</option>
                                                <option value="Sikhism">Sikhism</option>
                                                <option value="Buddhism">Buddhism</option>
                                                <option value="Ahmadi">Ahmadi</option>
                                            @elseif($emp->religion == "Christianity")
                                                <option value="Islam">Islam</option>
                                                <option value="Hinduism">Hinduism</option>
                                                <option value="Christianity" selected>Christianity</option>
                                                <option value="Sikhism">Sikhism</option>
                                                <option value="Buddhism">Buddhism</option>
                                                <option value="Ahmadi">Ahmadi</option>
                                            @elseif($emp->religion == "Sikhism")
                                                <option value="Islam">Islam</option>
                                                <option value="Hinduism">Hinduism</option>
                                                <option value="Christianity">Christianity</option>
                                                <option value="Sikhism" selected>Sikhism</option>
                                                <option value="Buddhism">Buddhism</option>
                                                <option value="Ahmadi">Ahmadi</option>
                                            @elseif($emp->religion == "Buddhism")
                                                <option value="Islam">Islam</option>
                                                <option value="Hinduism">Hinduism</option>
                                                <option value="Christianity">Christianity</option>
                                                <option value="Sikhism">Sikhism</option>
                                                <option value="Buddhism" selected>Buddhism</option>
                                                <option value="Ahmadi">Ahmadi</option>
                                            @elseif($emp->religion == "Ahmadi")
                                                <option value="Islam">Islam</option>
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
                                                <option value="Female">Female</option>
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
                                                <option
                                                    value="{{ $bg->blood_group_id }}" {{ ($bg->blood_group_id == $emp->blood_group_id) ? 'selected' : '' }}>{{ $bg->blood_group }}</option>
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
                                        <select class="custom-select form-control " id="medical_policy"
                                                name="medical_policy">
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
                                        <input type="number" class="form-control required" id="" name="emp_cell_no"
                                               value="{{ $emp->cell_no }}">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wdate2">House Phone No : </label>
                                        <input type="number" class="form-control " id="" name="house_phone"
                                               value="{{ $emp->house_phone_no }}">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wdate2">Official Email : </label>
                                        <input type="email" class="form-control " id="" name="official_email"
                                               value="{{ $emp->official_email }}">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wdate2">Personal Email : </label>
                                        <input type="email" class="form-control " id="" name="personal_email"
                                               value="{{ $emp->personal_email }}">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Retirement Date : </label>
                                        <input type="date" class="form-control" id="" name="retirement_date"
                                               @if( $emp->retirement_date != null ) value="{{ date('Y-m-d', strtotime($emp->retirement_date)) }}" @endif>
                                    </div>
                                </div>
                            </div>

                            <div class="row">

                                {{--                                <div class="col-md-2">--}}
                                {{--                                    <div class="form-group">--}}
                                {{--                                        <label for="wfirstName2"> Confirmation Date : </label>--}}
                                {{--                                        <input type="date" class="form-control" id="" name="confirmation_date" @if( $emp->confirmation_date != null ) value="{{ date('Y-m-d', strtotime($emp->confirmation_date)) }}" @endif>--}}
                                {{--                                    </div>--}}
                                {{--                                </div>--}}


                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Department : <span class="danger">*</span></label>
                                        <select class="form-control select2 custom-select required" id="dept" name="">
                                            <option value="">--- Choose ---</option>
                                            @foreach ( $departments as $depart )
                                                <option
                                                    value="{{ $depart->department_id }}" {{ ($depart->department_id == $emp->department_id) ? 'selected' : '' }}>{{ $depart->department_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Designation : <span class="danger">*</span></label>
                                        <select class="select2 custom-select form-control required" id=""
                                                name="designation_id">
                                            <option value="">--- Choose ---</option>
                                            @foreach ( $designation as $desig )
                                                <option
                                                    value="{{ $desig->designation_id }}" {{ ($desig->designation_id == $emp->designation_id) ? 'selected' : '' }}>{{ $desig->designation }}</option>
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
                                                <option
                                                    value="{{$emps->emp_id}}" {{ ($emps->emp_id == $emp->hod) ? 'selected' : '' }}>{{$emps->emp_name}}
                                                    - ({{$emps->emp_id}})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-1">
                                    <div class="form-group">
                                        <label for="wemailAddress2"> Interest Bearing : </label>
                                        <input type="checkbox" name="interest_bearing" {{ ($emp->interest == 'Y') ? 'checked' : '' }} class="form-control">
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wemailAddress2"> Non-Interest Bearing : </label>
                                        <input type="checkbox" name="non_interest_bearing" {{ ($emp->interest == '') ? 'checked' : '' }} class="form-control">
                                    </div>
                                </div>

                            </div>


                            <div class="row">

                                {{--<div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Covid-19 Vaccination : </label>
                                        <select class="custom-select form-control "  name="vaccine">
                                            @if( $emp->vaccine == 'Y' )
                                                <option value="Y" selected>Yes</option>
                                                <option value="N">No</option>
                                                <option value="P">Pending</option>
                                            @elseif( $emp->vaccine == 'N' )
                                                <option value="Y">Yes</option>
                                                <option value="N" selected>No</option>
                                                <option value="P">Pending</option>
                                            @elseif( $emp->vaccine == 'P' )
                                                <option value="Y">Yes</option>
                                                <option value="N">No</option>
                                                <option value="P" selected>Pending</option>
                                            @else
                                                <option value="Y">Yes</option>
                                                <option value="N">No</option>
                                                <option value="P">Pending</option>
                                            @endif
                                        </select>
                                    </div>
                                </div>--}}
                            </div>


                            <div class="row">

                            </div>


                            <div class="row">

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Province : </label>
                                        <select class="select2 custom-select form-control " id="province" name="province">
                                            <option value="">--- Choose ---</option>
                                            @foreach ( $province as $prov )
                                                <option
                                                    value="{{ $prov->province_id }}" {{ ($prov->province_id == $emp->province_id) ? 'selected' : '' }}>{{ $prov->province }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2"> City : </label>
                                        <select class="select2 custom-select form-control " id="city" name="city">
                                            <option value="">--- Choose City ---</option>
                                            @php
                                                $cities = \DB::table('city')->select('*')->where('province_id',$emp->province_id)->orderBy('city', 'ASC')->get();
                                            @endphp
                                            @foreach ( $cities as $ci )
                                                <option
                                                    value="{{ $ci->city_id }}" {{ ($ci->city_id == $emp->city_id) ? 'selected' : '' }}>{{ $ci->city }}</option>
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
                                                <option
                                                    value="{{ $nat->nationality_id }}" {{ ($nat->nationality_id == $emp->nationality_id) ? 'selected' : '' }}>{{ $nat->nationality }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                            </div>

                            <div class="row">

                                {{--                                <div class="col-md-3">--}}
                                {{--                                    <div class="form-group">--}}
                                {{--                                        <label for="wfirstName2"> Confirm/Appoint Date : </label>--}}
                                {{--                                        <input type="date" class="form-control" id="" name="appointment_date" @if( $emp->appointment_date != null ) value="{{ date('Y-m-d', strtotime($emp->appointment_date)) }}" @endif>--}}
                                {{--                                    </div>--}}
                                {{--                                </div>--}}
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="wdate2">Permanent Address : </label>
                                        <input type="text" class="form-control " id="" name="p_address"
                                               value="{{ $emp->permanent_address }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Current Address : </label>
                                        <input type="text" class="form-control " id="" name="c_address"
                                               value="{{ $emp->current_address }}">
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
                                        <label for="wfirstName2">Project / Campus : <span class="danger">*</span>
                                        </label>
                                        <select class="custom-select form-control required" id="" name="campus">
                                            <option value="">--- Choose ---</option>
                                            @foreach ( $projects as $campus )
                                                <option
                                                    value="{{ $campus->project_id }}" {{ ($campus->project_id == $emp->project_id) ? 'selected' : '' }}>{{ $campus->project }}</option>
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
                                                <option
                                                    value="{{ $fac->faculty_id }}" {{ ($fac->faculty_id == $emp->faculty_id) ? 'selected' : '' }}>{{ $fac->faculty }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2">Institute : </label>
                                        <select class="custom-select form-control " id="institute_id"
                                                name="institute_id">
                                            <option value="">--- Choose ---</option>
                                            @foreach ( $faculty_institute as $fi )
                                                <option
                                                    value="{{ $fi->institute_id }}" {{ ($fi->institute_id == $emp->institute_id) ? 'selected' : '' }}>{{ $fi->institute_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2">Department : </label>
                                        <select class="custom-select form-control " id="department" name="department">
                                            <option value="">--- Choose Dept ---</option>
                                            {{--@foreach ( $departments as $depart )
                                                <option
                                                    value="{{ $depart->department_id }}" {{ ($depart->department_id == $emp->department_id) ? 'selected' : '' }}>{{ $depart->department_name }}</option>
                                            @endforeach--}}
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </section>

                        <!-- Step 3 -->
                        <h6>Designation Detail</h6>
                        <section>
                            <!-- Ajax Designation Detail Creation Form -->
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="card-header bg-info">
                                        <h4 class="mb-0 text-white">Add Designation Detail</h4>
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" id="add_emp_desig_emp_id" value="{{request()->route('id')}}">
                            <br>
                            <div id="desig_00" class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2">Designation Type : </label>
                                        <select class="custom-select form-control" id="designation_type"
                                                name="add_emp_designation_type">
                                            <option value="">--- Choose ---</option>
                                            <option value="Academic">Academic</option>
                                            <option value="Additional Charge">Additional Charge</option>
                                            <option value="Departmental">Departmental</option>
                                        </select>
                                        <div id="designation_type_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Designation : </label>
                                        <select class="custom-select form-control " id="desig" name="add_emp_desig">
                                            <option value="">--- Choose ---</option>
                                        </select>
                                        <div id="desig_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Project / Campus : </label>
                                        <select class="custom-select form-control" id="add_emp_desig_project"
                                                name="add_emp_desig_project">
                                            <option value="">--- Choose ---</option>
                                            @foreach ( $projects as $campus )
                                                <option
                                                    value="{{ $campus->project_id }}">{{ $campus->project }}</option>
                                            @endforeach
                                        </select>
                                        <div id="add_emp_desig_project_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Faculty : </label>
                                        <select class="custom-select form-control" id="add_emp_desig_faculty"
                                                name="add_emp_desig_faculty">
                                            <option value="">--- Choose ---</option>
                                            @foreach ( $faculties as $fac )
                                                <option
                                                    value="{{ $fac->faculty_id }}">{{ $fac->faculty_short_name }}</option>
                                            @endforeach
                                        </select>
                                        <div id="add_emp_desig_faculty_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2">Department : </label>
                                        <select class="custom-select form-control" id="add_emp_desig_department"
                                                name="add_emp_desig_department">
                                            <option value="">--- Choose ---</option>
                                            {{--@foreach ( $departments as $dep)
                                                <option
                                                    value="{{ $dep->department_id }}">{{ $dep->department_name }}</option>
                                            @endforeach--}}
                                        </select>
                                        <div id="add_emp_desig_department_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                            </div>

                            <div id="desig_01" class="row">
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Joining Date : </label>
                                        <input type="date" class="form-control " id="add_emp_desig_join_date"
                                               name="add_emp_desig_join_date">
                                        <div id="add_emp_desig_join_date_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Last Working Date : </label>
                                        <input type="date" class="form-control " id="add_emp_desig_last_date"
                                               name="add_emp_desig_last_date">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Payscale : </label>
                                        <input type="text" class="form-control " id="add_emp_desig_payscale"
                                               name="add_emp_desig_payscale">
                                        <div id="add_emp_desig_payscale_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Initial Status : </label>
                                        <select class="custom-select form-control" id="add_emp_desig_initial_status"
                                                name="add_emp_desig_initial_status">
                                            <option value="Y">Y</option>
                                            <option value="N">N</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Current Status : </label>
                                        <select class="custom-select form-control" id="add_emp_desig_current_status"
                                                name="add_emp_desig_current_status">
                                            <option value="Y">Y</option>
                                            <option value="N">N</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <br>
                                        <input type="button" class="btn btn-lg btn-dark" id="add_emp_desig_submit"
                                               name="addDesig" value="Add Designation">
                                    </div>
                                </div>
                            </div>


                            <!-- update Form -->
                            <div id="desig_form_1" class="row" style="display: none">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2">Designation Type : </label>
                                        <select class="custom-select form-control" id="update_designation_type"
                                                name="update_emp_designation_type">
                                            <option value="">--- Choose ---</option>
                                            <option value="Academic">Academic</option>
                                            <option value="Additional Charge">Additional Charge</option>
                                            <option value="Departmental">Departmental</option>
                                        </select>
                                        <div id="designation_type_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Designation : </label>
                                        <select class="custom-select form-control " id="update_desig" name="update_emp_desig">
                                            <option value="">--- Choose ---</option>
                                            @php
                                                $emp_desig = \DB::table('emp_designation')->select('designation_id', 'designation', 'designation_type')->get();
                                            @endphp
                                            @foreach ( $emp_desig as $ed )
                                                <option value="{{ $ed->designation_id }}">{{ $ed->designation }}</option>
                                            @endforeach
                                        </select>
                                        <div id="desig_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Project / Campus : </label>
                                        <select class="custom-select form-control" id="update_emp_desig_project"
                                                name="update_emp_desig_project">
                                            <option value="">--- Choose ---</option>
                                            @foreach ( $projects as $campus )
                                                <option
                                                    value="{{ $campus->project_id }}">{{ $campus->project }}</option>
                                            @endforeach
                                        </select>
                                        <div id="add_emp_desig_project_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Faculty : </label>
                                        <select class="custom-select form-control" id="update_emp_desig_faculty"
                                                name="update_emp_desig_faculty">
                                            <option value="">--- Choose ---</option>
                                            @foreach ( $faculties as $fac )
                                                <option
                                                    value="{{ $fac->faculty_id }}">{{ $fac->faculty_short_name }}</option>
                                            @endforeach
                                        </select>
                                        <div id="add_emp_desig_faculty_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2">Department : </label>
                                        <select class="custom-select form-control" id="update_emp_desig_department"
                                                name="update_emp_desig_department">
                                            <option value="">--- Choose ---</option>
                                            @foreach ( $departments as $dep)
                                                <option
                                                    value="{{ $dep->department_id }}">{{ $dep->department_name }}</option>
                                            @endforeach
                                        </select>
                                        <div id="add_emp_desig_department_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                            </div>

                            <div id="desig_form_2" class="row" style="display: none">
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Joining Date : </label>
                                        <input type="date" class="form-control " id="update_emp_desig_join_date"
                                               name="update_emp_desig_join_date">
                                        <div id="add_emp_desig_join_date_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Last Working Date : </label>
                                        <input type="date" class="form-control " id="update_emp_desig_last_date"
                                               name="update_emp_desig_last_date">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Payscale : </label>
                                        <input type="text" class="form-control " id="update_emp_desig_payscale"
                                               name="update_emp_desig_payscale">
                                        <div id="add_emp_desig_payscale_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Initial Status : </label>
                                        <select class="custom-select form-control" id="update_emp_desig_initial_status"
                                                name="update_emp_desig_initial_status">
                                            <option value="Y">Y</option>
                                            <option value="N">N</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Current Status : </label>
                                        <select class="custom-select form-control" id="update_emp_desig_current_status"
                                                name="update_emp_desig_current_status">
                                            <option value="Y">Y</option>
                                            <option value="N">N</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <br>
                                        <input type="button" class="btn btn-lg btn-dark" id="update_emp_desig_submit"
                                               name="updateDesig" value="Update Designation">
                                    </div>
                                </div>
                            </div>
                            <!-- update Form -->
                            <!-- Ajax Designation Detail Creation Form -->
                            <br>
                            <hr>
                            <br>

                            <table
                                class="tablesaw table-striped table-hover table-bordered table no-wrap color-bordered-table inverse-bordered-table"
                                data-tablesaw-mode="columntoggle" style="font-size: 12px;">
                                <thead>
                                <tr>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="persist"
                                        class="border">
                                        Designation
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4"
                                        class="border">Designation Type
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col
                                        data-tablesaw-priority="3" class="border">Project / Campus
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="2"
                                        class="border">Faculty
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="1"
                                        class="border">
                                        Department
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4"
                                        class="border">Joining
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4"
                                        class="border">Last Day
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4"
                                        class="border">Payscale
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4"
                                        class="border">Initial Status
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4"
                                        class="border">Current Status
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4"
                                        class="border">Action
                                    </th>
                                </tr>
                                </thead>
                                <tbody id="otherDesignation">
                                @foreach( $other_designation as $key => $value )
                                    <tr>
                                        <td class="title"><span id="desig_{{$key}}" style="display: none">{{ $value->designation_id }}</span>{{ $value->designation }}</td>
                                        <td id="dt_{{$key}}">{{ $value->designation_type }}</td>
                                        <td><span id="p_{{$key}}" style="display: none">{{ $value->project_id }}</span>{{ $value->project }}</td>
                                        <td><span id="f_{{$key}}" style="display: none">{{ $value->faculty_id }}</span>{{ $value->faculty }}</td>
                                        <td><span id="dn_{{$key}}" style="display: none">{{ $value->department_id }}</span>{{ $value->department_name }}</td>
                                        <td id="jd_{{$key}}">{{ date('d-M-y', strtotime($value->joining_date)) }}</td>
                                        <td id="lwd_{{$key}}">@if($value->last_working_date != null)
                                                {{ date('d-M-y', strtotime($value->last_working_date)) }}
                                            @endif</td>
                                        <td id="ps_{{$key}}">{{ $value->payscale }}</td>
                                        <td id="is_{{$key}}">{{ $value->initial_status }}</td>
                                        <td id="cs_{{$key}}">{{ $value->current_status }}</td>
                                        <td>
                                            <a href="javascript:"
                                               onclick="editOtherDesig({{$key}},{{$value->designation_id}});">
                                                Edit
                                            </a>
                                            &nbsp; | &nbsp;
                                            <a href="javascript:"
                                               onclick="deleteOtherDesig({{$key}},{{$value->designation_id}},{{$value->emp_id}});">Delete</a>
                                        </td>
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
                                        <input type="text" class="form-control " id="add_emp_qualification_institute"
                                               name="add_emp_qualification_institute">
                                        <div id="add_emp_qualification_institute_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2">Qualification : </label>
                                        <select class="custom-select form-control select2"  id="add_emp_qualification"
                                                name="add_emp_qualification">
                                            <option value="">--- Choose ---</option>
                                            @foreach ( $qualification as $qua )
                                                <option
                                                    value="{{ $qua->qualification_id }}">{{ $qua->qualification }}</option>
                                            @endforeach
                                        </select>
                                        <div id="add_emp_qualification_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2">Subject : </label>
                                        <select class="custom-select form-control " id="add_emp_qualification_subject"
                                                name="add_emp_qualification_subject">
                                            <option value="">--- Choose ---</option>
                                            @foreach ( $subject as $sub )
                                                <option value="{{ $sub->sub_id }}">{{ $sub->sub_name }}</option>
                                            @endforeach
                                        </select>
                                        <div id="add_emp_qualification_subject_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2">Other Subject : </label>
                                        <input type="text" class="form-control "
                                               id="add_emp_qualification_other_subject"
                                               name="add_emp_qualification_other_subject">
                                        <div id="add_emp_qualification_other_subject_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>

                            </div>

                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2">Period : </label>
                                        <input type="text" class="form-control " id="add_emp_qualification_period"
                                               name="add_emp_qualification_period">
                                        <div id="add_emp_qualification_period_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2">Total Years : </label>
                                        <input type="text" class="form-control " id="add_emp_qualification_total_year"
                                               name="add_emp_qualification_total_year">
                                        <div id="add_emp_qualification_total_year_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2">GPA / %age : </label>
                                        <input type="text" class="form-control " id="add_emp_qualification_gpa"
                                               name="add_emp_qualification_gpa">
                                        <div id="add_emp_qualification_gpa_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <br>
                                        <input type="button" class="btn btn-lg btn-dark"
                                               id="add_emp_qualification_submit" name="addQualification"
                                               value="Add Qualification">
                                    </div>
                                </div>
                            </div>
                            <!-- Ajax Qualification Detail Creation Form -->
                            <br>
                            <hr>
                            <br>

                            <table
                                class="tablesaw table-striped table-hover table-bordered table no-wrap color-bordered-table inverse-bordered-table"
                                data-tablesaw-mode="columntoggle" style="font-size: 12px;">
                                <thead>
                                <tr>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="persist"
                                        class="border">
                                        Qualification
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4"
                                        class="border">Subject
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col
                                        data-tablesaw-priority="3" class="border">Institute
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="1"
                                        class="border">
                                        Period in Years
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4"
                                        class="border">Total Years
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4"
                                        class="border">GPA / %age
                                    </th>
                                </tr>
                                </thead>
                                <tbody id="otherQualification">
                                @foreach( $qualification_detail as $qd )
                                    <tr>
                                        <td class="title">{{isset($qd->qualification) ? $qd->qualification : '-' }}</td>
                                        <td>{{ isset($qd->sub_name) ? $qd->sub_name : '-'.' '.isset($qd->other_sub) ? $qd->other_sub : '-' }}</td>
                                        <td>{{isset($qd->institute) ? $qd->institute : '-'}}</td>
                                        <td>{{isset($qd->period) ? $qd->period : '-' }}</td>
                                        <td>{{isset($qd->total_years) ? $qd->total_years : '-' }}</td>
                                        <td>{{isset($qd->gpa_percentage) ? $qd->gpa_percentage : '-'}}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>

                        </section>

                        <!-- Step 5 -->
                        <h6>Salary Information</h6>
                        <section>
                            <!-- Ajax Qualification Detail Creation Form -->
                            <div class="row">
                                <div class="col-md-1">
                                    <div class="form-group">
                                        <label for="wdate2">Appoint Nature:</label>
                                        <select class="custom-select form-control " id="" name="appointment_nature_id">
                                            <option value="">-Choose-</option>
                                            @foreach( $appointment_nature as $an )
                                                <option
                                                    value="{{ $an->appointment_nature_id }}" {{ ($an->appointment_nature_id == $emp->appointment_nature_id) ? 'selected' : '' }}>{{ $an->appointment_nature }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Category : </label>
                                        <select class="custom-select form-control " required id="" name="category">
                                            <option value="">--- Choose ---</option>
                                            @foreach( $category as $cat => $key )
                                                <option
                                                    value="{{ $cat }}" {{ ($cat == $emp->category) ? 'selected' : '' }}>{{ $key }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-1">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Type : </label>
                                        <select class="custom-select form-control " id="" name="type">
                                            <option value="">--- Choose ---</option>
                                            @if( $emp->type == 'Fulltime' )
                                                <option value="Fulltime" selected>Fulltime</option>
                                                <option value="Visiting">Visiting</option>
                                                <option value="Daily_Wages">Daily Wages</option>
                                                <option value="House_Officer">House Officer</option>
                                                <option value="FCPS">FCPS</option>
                                            @elseif( $emp->type == 'Visiting' )
                                                <option value="Fulltime">Fulltime</option>
                                                <option value="Visiting" selected>Visiting</option>
                                                <option value="Daily_Wages">Daily Wages</option>
                                                <option value="House_Officer">House Officer</option>
                                                <option value="FCPS">FCPS</option>
                                            @elseif( $emp->type == 'Daily_Wages' )
                                                <option value="Fulltime">Fulltime</option>
                                                <option value="Visiting">Visiting</option>
                                                <option value="Daily_Wages" selected>Daily Wages</option>
                                                <option value="House_Officer">House Officer</option>
                                                <option value="FCPS">FCPS</option>
                                            @elseif( $emp->type == 'House_Officer' )
                                                <option value="Fulltime">Fulltime</option>
                                                <option value="Visiting">Visiting</option>
                                                <option value="Daily_Wages">Daily Wages</option>
                                                <option value="House_Officer" selected>House Officer</option>
                                                <option value="FCPS">FCPS</option>
                                            @elseif( $emp->type == 'FCPS' )
                                                <option value="Fulltime">Fulltime</option>
                                                <option value="Visiting">Visiting</option>
                                                <option value="Daily_Wages">Daily Wages</option>
                                                <option value="House_Officer">House Officer</option>
                                                <option value="FCPS" selected>FCPS</option>
                                            @else
                                                <option value="Fulltime">Fulltime</option>
                                                <option value="Visiting">Visiting</option>
                                                <option value="Daily_Wages">Daily Wages</option>
                                                <option value="House_Officer">House Officer</option>
                                                <option value="FCPS">FCPS</option>
                                            @endif
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Initial Joining Date: </label>
                                        <input type="date" class="form-control " id="" name="initial_joining_date"
                                               @if( $emp->initial_joining_date != null ) value="{{ date('Y-m-d', strtotime($emp->initial_joining_date)) }}" @endif>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2"> From Date : </label>
                                        <input type="date" class="form-control " id="" name="from_date"
                                               @if( $emp->from_date != null ) value="{{ date('Y-m-d', strtotime($emp->from_date)) }}" @endif>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wdate2">To Date : </label>
                                        <input type="date" class="form-control " id="" name="to_date"
                                               @if( $emp->to_date != null ) value="{{ date('Y-m-d', strtotime($emp->to_date)) }}" @endif>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Appointment Date : </label>
                                        <input type="date" class="form-control" id="" name="appointment_date"
                                               @if( $emp->initial_joining_date != null ) value="{{ date('Y-m-d', strtotime($emp->initial_joining_date)) }}" @endif>
                                    </div>
                                </div>
                            </div>

                            <div class="row">

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2"> PF Type : </label>
                                        <select class="custom-select form-control " id="" name="pf_type">
                                            <option value="">--- Choose ---</option>
                                            @if( $emp->pf_type == 'Interest Free' )
                                                <option value="Interest Free" selected>Interest Free</option>
                                                <option value="Interest Bearing">Interest Bearing</option>
                                            @elseif( $emp->pf_type == 'Interest Bearing' )
                                                <option value="Interest Free">Interest Free</option>
                                                <option value="Interest Bearing" selected>Interest Bearing</option>
                                            @else
                                                <option value="Interest Free">Interest Free</option>
                                                <option value="Interest Bearing">Interest Bearing</option>
                                            @endif
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Transport Facility : </label>
                                        <select class="custom-select form-control " id="" name="transport">
                                            <option value="">--- Choose ---</option>
                                            @if( $emp->transport_facility == "Pick & Drop" )
                                                <option value="Pick & Drop" selected>Pick & Drop</option>
                                                <option value="Pick & Drop Allowance">Pick & Drop Allowance</option>
                                            @elseif( $emp->transport_facility == "Pick & Drop Allowance" )
                                                <option value="Pick & Drop">Pick & Drop</option>
                                                <option value="Pick & Drop Allowance" selected>Pick & Drop Allowance
                                                </option>
                                            @else
                                                <option value="Pick & Drop">Pick & Drop</option>
                                                <option value="Pick & Drop Allowance">Pick & Drop Allowance</option>
                                            @endif
                                        </select>
                                    </div>
                                </div>


                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Grade : </label>
                                        <select class="custom-select form-control " id="" name="grade">
                                            <option value="">--- Choose ---</option>
                                            @for( $i = 1; $i<=9; $i++ )
                                                <option
                                                    value="{{ $i }}" {{ ($i == $emp->grade) ? 'selected' : '' }}>{{ $i }}</option>
                                            @endfor
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Payscale : </label>
                                        <select class="custom-select form-control " id="" name="payscale">
                                            <option value="">--- Choose ---</option>
                                            @for( $b = 1; $b<=40; $b++ )
                                                <option
                                                    value="{{ $b }}" {{ ($b == $emp->payscale) ? 'selected' : '' }}>{{ $b }}</option>
                                            @endfor
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wdate2">Gross Salary : </label>
                                        <input type="text" class="form-control " id="" name="gross_salary"
                                               value="{{ $emp->gross_salary }}">
                                    </div>
                                </div>


                            </div>

                            <div class="row">

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Payment Mode: </label>
                                        <select class="custom-select form-control " id="" name="payment_mode">
                                            <option value="">--- Choose ---</option>
                                            @foreach( $payment_mode as $pm )
                                                <option
                                                    value="{{ $pm }}" {{ ($pm == $emp->payment_mode) ? 'selected' : '' }}>{{ $pm }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Account Type : </label>
                                        <select class="custom-select form-control " id="" name="account_type">
                                            <option value="">--- Choose ---</option>
                                            @if( $emp->account_type == 'CURRENT' )
                                                <option value="CURRENT" selected>CURRENT</option>
                                                <option value="PLS">PLS</option>
                                            @elseif( $emp->account_type == 'PLS' )
                                                <option value="CURRENT">CURRENT</option>
                                                <option value="PLS" selected>PLS</option>
                                            @else
                                                <option value="CURRENT">CURRENT</option>
                                                <option value="PLS">PLS</option>
                                            @endif
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Bank : </label>
                                        <select class="custom-select form-control " id="" name="bank_title">
                                            <option value="">--- Choose ---</option>
                                            @foreach( $bank as $item )
                                                <option
                                                    value="{{ $item->bank_code }}" {{ ($item->bank_code == $emp->bank_title) ? 'selected' : '' }}>{{ $item->bank_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Branch Code : </label>
                                        <input type="text" class="form-control " id="" name="branch_code"
                                               value="{{ $emp->branch_code }}">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="wdate2">Account No : </label>
                                        <input type="text" class="form-control " id="" name="account_no"
                                               value="{{ $emp->account_no }}">
                                    </div>
                                </div>
                            </div>
                            {{--<div class="row">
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
                                        <input type="text" class="form-control " id="add_emp_experience_reason" name="add_emp_experience_reason" >
                                        <div id="add_emp_experience_reason_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <br>
                                        <input type="button" class="btn btn-lg btn-dark" id="add_emp_experience_submit" name="addExperience" value="Add Experience">
                                    </div>
                                </div>
                            </div>--}}
                            <!-- Ajax Qualification Detail Creation Form -->
                            <br>
                            <hr>
                            <br>
                            @if($emp->category == 'Teaching' || $emp->category == 'Non Teaching')
                                <h4 class="card-title">Basic and Allowances</h4>
                                <table
                                    class="tablesaw table-striped table-hover table-bordered table no-wrap color-bordered-table inverse-bordered-table"
                                    data-tablesaw-mode="columntoggle" style="font-size: 12px;">
                                    <thead>
                                    <tr>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="persist"
                                            class="border">
                                            Allowance
                                        </th>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4"
                                            class="border">
                                            Issue Date
                                        </th>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col
                                            data-tablesaw-priority="3" class="border">
                                            Amount
                                        </th>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="1"
                                            class="border">
                                            Percentage
                                        </th>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4"
                                            class="border">
                                            Net Amount
                                        </th>
                                    </tr>
                                    </thead>
                                    <tbody id="otherBasic">
                                    <tr>
                                        <td>BASIC SALARY</td>
                                        <td></td>
                                        <td>{{ isset($salary->basic_salary)?number_format($salary->basic_salary,2):0.00 }}</td>
                                        <td></td>
                                        <td>{{ isset($salary->basic_salary)?number_format($salary->basic_salary,2):0.00  }}</td>
                                    </tr>
                                    <?php $allowances = 0;  ?>
                                    @foreach( $salary_allowance as $sa )

                                        <?php
                                        if (isset($salary->basic_salary)) {
                                            $allowances += $salary->basic_salary / 100 * $sa->per;
                                        }
                                        ?>

                                        @if($sa->allowance_name === 'NON PRACTICING' && $emp->faculty_id == 5 || $emp->faculty_id == 3)
                                            <tr>
                                                <td>{{$sa->allowance_name}}</td>
                                                <td></td>
                                                <td>{{number_format($sa->amount,2)}}</td>
                                                <td>{{$sa->per}}</td>
                                                <td>@if ($sa->amount == null)
                                                        {{number_format(round(isset($salary->basic_salary) ? $salary->basic_salary / 100 * $sa->per : ''), 2)}}
                                                    @else
                                                        {{number_format(round($sa->amount),2)}}
                                                    @endif</td>
                                            </tr>
                                        @elseif($sa->allowance_name != 'NON PRACTICING')
                                            <tr>
                                                <td>{{$sa->allowance_name}}</td>
                                                <td></td>
                                                <td>{{number_format($sa->amount,2)}}</td>
                                                <td>{{$sa->per}}</td>
                                                <td>@if ($sa->amount == null)
                                                        {{number_format(round(isset($salary->basic_salary) ? $salary->basic_salary / 100 * $sa->per : ''), 2)}}
                                                    @else
                                                        {{number_format(round($sa->amount),2)}}
                                                    @endif</td>
                                            </tr>
                                        @endif
                                    @endforeach
                                    @if($emp->name_title_id == 2 || $emp->name_title_id == 3 || $emp->name_title_id == 4 || $emp->name_title_id == 9)
                                        <tr>
                                            <td>PHD</td>
                                            <td></td>
                                            <td>{{number_format($salary_allowance_phd->amount,2)}}</td>
                                            <td></td>
                                            <td>{{number_format($salary_allowance_phd->amount,2)}}</td>
                                        </tr>
                                    @endif

                                    <tr>
                                        <td>OPPORTUNITY COST</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td>{{number_format($emp->gross_salary - $allowances - $salary->basic_salary,2)}}</td>
                                    </tr>
                                    <tr>
                                        <td style="font-weight: 700;">Total</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td style="font-weight: 700;">{{number_format($emp->gross_salary,2)}}
                                            {{--                                            @if($emp->name_title_id == 2 || $emp->name_title_id == 3 || $emp->name_title_id == 4 || $emp->name_title_id == 9)--}}
                                            {{--                                                {{number_format($totalSalary+$salary->basic_salary+$salary_allowance_phd->amount,2)}}--}}
                                            {{--                                            @else--}}
                                            {{--                                                {{number_format($totalSalary+$salary->basic_salary,2)}}--}}
                                            {{--                                            @endif--}}
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>

                                <br>
                                <h4 class="card-title">Constant Allowances</h4>
                                <table
                                    class="tablesaw table-striped table-hover table-bordered table no-wrap color-bordered-table warning-bordered-table"
                                    data-tablesaw-mode="columntoggle" style="font-size: 12px;">
                                    <thead>
                                    <tr>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="persist"
                                            class="border">
                                            Allowance
                                        </th>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4"
                                            class="border">
                                            Issue Date
                                        </th>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col
                                            data-tablesaw-priority="3" class="border">
                                            Amount
                                        </th>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="1"
                                            class="border">
                                            Per
                                        </th>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4"
                                            class="border">
                                            Net Amount
                                        </th>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4"
                                            class="border">
                                            Action
                                        </th>
                                    </tr>
                                    </thead>
                                    @foreach( $constant_allowance as $ca )
                                        <tr id="ca_{{$ca->allowance_id}}">
                                            <td>{{ $ca->allowance_name }}</td>
                                            <td>{{ date('d-M-y', strtotime($ca->issue_date)) }}</td>
                                            <td>{{ number_format($ca->amount,2) }}</td>
                                            <td>@if( $ca->per != null )
                                                    {{ $ca->per }}
                                                @endif</td>
                                            <td>{{ number_format($ca->net_amount,2) }}</td>
                                            <td>
                                                <a href="javascript:"
                                                   onclick="deleteAllowance({{request()->route('id')}}, {{$ca->allowance_id}});">Delete</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                    <tbody id="otherConstant">
                                    </tbody>
                                    <tr>
                                        <td style="font-weight: 700;">Total</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td style="font-weight: 700;">{{number_format($cAllowanceTotal,2)}}</td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td style="font-weight: 700;">Grand Total</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td id="sfded" style="font-weight: 700;">{{number_format($cAllowanceTotal + $emp->gross_salary,2)}}</td>
                                        <td></td>
                                    </tr>
                                </table>

                                <input type="button" class="btn btn-dark" id="showAllowanceTable"
                                       name="showAllowanceTable" value="Add Allowances" aria-invalid="false"
                                       style="float: right">

                                <table
                                    class="tablesaw table-striped table-hover table-bordered table no-wrap color-bordered-table muted-bordered-table"
                                    data-tablesaw-mode="columntoggle" id="allowanceTable"
                                    style="font-size: 12px; display: none">
                                    <thead>
                                    <tr>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="persist"
                                            class="border">
                                            Issue Date
                                        </th>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4"
                                            class="border">
                                            Allowance
                                        </th>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col
                                            data-tablesaw-priority="3" class="border">
                                            Amount
                                        </th>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="1"
                                            class="border">
                                            Action
                                        </th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr>
                                        <td>
                                            <input type="date" class="form-control " id="add_emp_constant_date"
                                                   name="add_emp_constant_date">
                                            <div id="add_emp_constant_date_msg" style="color: #FF0033;"></div>
                                        </td>
                                        <td>
                                            <select class="custom-select form-control " id="add_emp_constant_allowance"
                                                    name="add_emp_constant_allowance">
                                                <option value="">--- Choose ---</option>
                                                @foreach($emp_allowance as $ea)
                                                    <option
                                                        value="{{ $ea->allowance_id }}">{{ $ea->allowance_name }}</option>
                                                @endforeach
                                            </select>
                                            <div id="add_emp_constant_allowance_msg" style="color: #FF0033;"></div>
                                        </td>
                                        <td>
                                            <input type="number" class="form-control " id="add_emp_constant_amount"
                                                   name="add_emp_constant_amount">
                                            <div id="add_emp_constant_amount_msg" style="color: #FF0033;"></div>
                                        </td>
                                        <td>
                                            <input type="button" class="btn btn-info" id="add_emp_constant_btn"
                                                   name="add_emp_constant_btn" value="Add New Allowance"
                                                   aria-invalid="false">
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>

                                <br>
                                <h4 class="card-title">Deductions</h4>
                                <table
                                    class="tablesaw table-striped table-hover table-bordered table no-wrap color-bordered-table danger-bordered-table"
                                    data-tablesaw-mode="columntoggle" style="font-size: 12px;">
                                    <thead>
                                    <tr>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="persist"
                                            class="border">
                                            Deduction
                                        </th>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col
                                            data-tablesaw-priority="3" class="border">
                                            Amount
                                        </th>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="1"
                                            class="border">
                                            Per
                                        </th>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4"
                                            class="border">
                                            Net Amount
                                        </th>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4"
                                            class="border">
                                            Action
                                        </th>
                                    </tr>
                                    </thead>
                                    <tbody id="otherDeduction">
                                    @foreach($deduction as $deduct)
                                        <tr>
                                            <td>{{$deduct->deduction_name}}</td>
                                            <td></td>
                                            <td>{{$deduct->per}}</td>
                                            <td>{{ number_format(round($deduct->net_amount),2) }}</td>
                                            <td>
                                                <a href="javascript:"
                                                   onclick="deleteDeduction({{request()->route('id')}}, {{$deduct->deduction_id}});">Delete</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                    <tr>
                                        <td style="font-weight: 700;">Total</td>
                                        <td></td>
                                        <td></td>
                                        <td style="font-weight: 700;">{{ number_format(round($deductionTotal),2) }}</td>
                                        <td></td>
                                    </tr>
                                    </tbody>
                                </table>

                                <input type="button" class="btn btn-dark" id="showDeductionTable"
                                       name="showDeductionTable" value="Add Deduction" aria-invalid="false"
                                       style="float: right;">

                            @else
                                <h2 style="text-align: center">No Data Found</h2>
                            @endif

                            <table
                                class="tablesaw table-striped table-hover table-bordered table no-wrap color-bordered-table muted-bordered-table"
                                data-tablesaw-mode="columntoggle" id="DeductionTable"
                                style="font-size: 12px; display: none">
                                <thead>
                                <tr>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="persist"
                                        class="border">
                                        Deduction
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4"
                                        class="border">
                                        Amount
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col
                                        data-tablesaw-priority="3" class="border">
                                        Percent (%)
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="1"
                                        class="border">
                                        Action
                                    </th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <td>
                                        <select class="custom-select form-control " id="add_emp_deduction"
                                                name="add_emp_deduction">
                                            <option value="">--- Choose ---</option>
                                            <option value="1">Medical Insurance</option>
                                            <option value="2">Provident Fund</option>
                                        </select>
                                    </td>
                                    <td>
                                        <input type="number" class="form-control " id="add_emp_deduction_amount"
                                               name="add_emp_deduction_amount">
                                    </td>
                                    <td>
                                        <input type="number" class="form-control " id="add_emp_deduction_per"
                                               name="add_emp_deduction_per">
                                    </td>
                                    <td>
                                        <input type="button" class="btn btn-info" id="add_emp_deduction_btn"
                                               name="add_emp_deduction_btn" value="Add New Deduction"
                                               aria-invalid="false">
                                    </td>
                                </tr>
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
                                        <input type="text" class="form-control " id="add_emp_experience_institute"
                                               name="add_emp_experience_institute">
                                        <div id="add_emp_experience_institute_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2">From Date : </label>
                                        <input type="date" class="form-control " id="add_emp_experience_from_date"
                                               name="add_emp_experience_from_date">
                                        <div id="add_emp_experience_from_date_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2">To Date : </label>
                                        <input type="date" class="form-control " id="add_emp_experience_to_date"
                                               name="add_emp_experience_to_date">
                                        <div id="add_emp_experience_to_date_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2">Nature Of Work : </label>
                                        <input type="text" class="form-control " id="add_emp_experience_nature_of_work"
                                               name="add_emp_experience_nature_of_work">
                                        <div id="add_emp_experience_nature_of_work_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>

                            </div>

                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="wfirstName2">Position Held : </label>
                                        <input type="text" class="form-control " id="add_emp_experience_position_held"
                                               name="add_emp_experience_position_held">
                                        <div id="add_emp_experience_position_held_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label for="wfirstName2">Reason For Leaving : </label>
                                        <input type="text" class="form-control " id="add_emp_experience_reason"
                                               name="add_emp_experience_reason" maxlength="200">
                                        <div id="add_emp_experience_reason_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <br>
                                        <input type="button" class="btn btn-lg btn-dark" id="add_emp_experience_submit"
                                               name="addExperience" value="Add Experience">
                                    </div>
                                </div>
                            </div>
                            <!-- Ajax Qualification Detail Creation Form -->
                            <br>
                            <hr>
                            <br>

                            <table
                                class="tablesaw table-striped table-hover table-bordered table no-wrap color-bordered-table inverse-bordered-table"
                                data-tablesaw-mode="columntoggle" style="font-size: 12px;">
                                <thead>
                                <tr>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="persist"
                                        class="border">
                                        Institute
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4"
                                        class="border">From Date
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col
                                        data-tablesaw-priority="3" class="border">To Date
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="1"
                                        class="border">
                                        Nature Of Work
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4"
                                        class="border">Position Held
                                    </th>
                                </tr>
                                </thead>
                                <tbody id="otherExperience">
                                @foreach( $experience_detail as $ed )
                                    <tr>
                                        <td class="title">{{ $ed->institute }}</td>
                                        <td>{{ date('d-M-y', strtotime($ed->from_date)) }}</td>
                                        <td>@if($ed->to_date != null)
                                                {{ date('d-M-y', strtotime($ed->to_date)) }}
                                            @endif</td>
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
                                        <input type="text" class="form-control " id="add_emp_research_title"
                                               name="add_emp_research_title">
                                        <div id="add_emp_research_title_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2">Medium / Journal Name : </label>
                                        <input type="text" class="form-control " id="add_emp_research_medium"
                                               name="add_emp_research_medium">
                                        <div id="add_emp_research_medium_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2">IL : </label>
                                        <select class="custom-select form-control " id="add_emp_research_il"
                                                name="add_emp_research_il">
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
                                        <select class="custom-select form-control " id="add_emp_research_hec"
                                                name="add_emp_research_hec">
                                            <option value="">--- Choose ---</option>
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                        </select>
                                        <div id="add_emp_research_hec_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>

                            </div>

                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2">Impact Factor : </label>
                                        <input type="text" class="form-control " id="add_emp_research_factor"
                                               name="add_emp_research_factor">
                                        <div id="add_emp_research_factor_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2">Publish Date : </label>
                                        <input type="date" class="form-control " id="add_emp_research_date"
                                               name="add_emp_research_date">
                                        <div id="add_emp_research_date_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2">Author Number : </label>
                                        <select class="custom-select form-control " id="add_emp_research_an"
                                                name="add_emp_research_an">
                                            <option value="">--- Choose ---</option>
                                            <option value="1">1</option>
                                            <option value="2">2</option>
                                            <option value="3">3</option>
                                            <option value="4">4</option>
                                            <option value="5">5</option>
                                            <option value="6">6</option>
                                            <option value="7">7</option>
                                            <option value="Corresponding Author">Corresponding Author</option>
                                        </select>
                                        <div id="add_emp_research_an_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <br>
                                        <input type="button" class="btn btn-lg btn-dark" id="add_emp_research_submit"
                                               name="addResearch" value="Add Research & Publication">
                                    </div>
                                </div>
                            </div>
                            <!-- Ajax Qualification Detail Creation Form -->
                            <br>
                            <hr>
                            <br>

                            <table
                                class="tablesaw table-striped table-hover table-bordered table no-wrap color-bordered-table inverse-bordered-table"
                                data-tablesaw-mode="columntoggle" style="font-size: 12px;">
                                <thead>
                                <tr>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="persist"
                                        class="border">
                                        Title
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4"
                                        class="border">
                                        Medium / Journal Name
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col
                                        data-tablesaw-priority="3" class="border">
                                        IL
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="1"
                                        class="border">
                                        HEC Recognized
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4"
                                        class="border">
                                        Impact Factor
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4"
                                        class="border">
                                        Publish Date
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4"
                                        class="border">
                                        Author Number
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
                                        <td>{{ $rd->author_number }}</td>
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
                                        <input type="text" class="form-control " id="add_emp_award_title"
                                               name="add_emp_award_title">
                                        <div id="add_emp_award_title_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="wfirstName2">Institute : </label>
                                        <input type="text" class="form-control " id="add_emp_award_institute"
                                               name="add_emp_award_institute">
                                        <div id="add_emp_award_institute_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="wfirstName2">Date Awarded : </label>
                                        <input type="date" class="form-control " id="add_emp_award_date"
                                               name="add_emp_award_date">
                                        <div id="add_emp_award_date_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>

                            </div>

                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="wfirstName2">Valid Till : </label>
                                        <input type="date" class="form-control " id="add_emp_award_valid"
                                               name="add_emp_award_valid">
                                        <div id="add_emp_award_valid_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <br>
                                        <input type="button" class="btn btn-lg btn-dark" id="add_emp_award_submit"
                                               name="addAward" value="Add Award">
                                    </div>
                                </div>
                                <div class="col-md-4"></div>
                            </div>
                            <!-- Ajax Qualification Detail Creation Form -->
                            <br>
                            <hr>
                            <br>

                            <table
                                class="tablesaw table-striped table-hover table-bordered table no-wrap color-bordered-table inverse-bordered-table"
                                data-tablesaw-mode="columntoggle" style="font-size: 12px;">
                                <thead>
                                <tr>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="persist"
                                        class="border">
                                        Title
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4"
                                        class="border">
                                        Institute
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col
                                        data-tablesaw-priority="3" class="border">
                                        Date Awarded
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="1"
                                        class="border">
                                        Valid Till
                                    </th>
                                </tr>
                                </thead>
                                <tbody id="otherAward">
                                @foreach( $award_detail as $ad )
                                    <tr>
                                        <td class="title">{{ $ad->title }}</td>
                                        <td>{{ $ad->institute }}</td>
                                        <td>@if( !empty($ad->date_awarded) )
                                                {{ date('d-M-y', strtotime($ad->date_awarded)) }}
                                            @endif</td>
                                        <td>@if($ad->valid_till != null)
                                                {{ date('d-M-y', strtotime($ad->valid_till)) }}
                                            @endif</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>

                        </section>

                        <!-- Step 9 -->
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
                            <div id="membership_00" class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="wfirstName2">Title : </label>
                                        <input type="text" class="form-control " id="add_memberships_title"
                                               name="add_memberships_title">
                                        <div id="add_memberships_title_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Institute : </label>
                                        <input type="text" class="form-control " id="add_memberships_institute"
                                               name="add_memberships_institute">
                                        <div id="add_memberships_institute_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Date Awarded : </label>
                                        <input type="date" class="form-control " id="add_memberships_date_awarded"
                                               name="add_memberships_date_awarded">
                                        <div id="add_memberships_date_awarded_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Valid Till : </label>
                                        <input type="date" class="form-control " id="add_memberships_valid_till"
                                               name="add_memberships_valid_till">
                                        <div id="add_memberships_valid_till_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <br>
                                        <input type="button" class="btn btn-lg btn-dark" id="add_memberships_submit"
                                               name="addMemberships" value="Add Memberships">
                                    </div>
                                </div>
                            </div>

                            <!-- update Form -->
                            <div id="membership_form_1" class="row" style="display: none">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="wfirstName2">Title : </label>
                                        <input type="text" class="form-control " id="update_mTitle"
                                               name="update_mTitle">
                                        <div id="update_mTitle_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Institute : </label>
                                        <input type="text" class="form-control " id="update_mInstitute"
                                               name="update_mInstitute">
                                        <div id="update_mInstitute_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Date Awarded : </label>
                                        <input type="date" class="form-control " id="update_mDawarded"
                                               name="update_mDawarded">
                                        <div id="update_mDawarded_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Valid Till : </label>
                                        <input type="date" class="form-control " id="update_mValid"
                                               name="update_mValid">
                                        <div id="update_mValid_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <br>
                                        <input type="button" class="btn btn-lg btn-dark" id="update_mSubmit"
                                               name="update_mSubmit" value="Update Memberships">
                                    </div>
                                </div>
                            </div>

                            <!-- update Form -->
                            <!-- Ajax Qualification Detail Creation Form -->
                            <br>
                            <hr>
                            <br>

                            <table
                                class="tablesaw table-striped table-hover table-bordered table no-wrap color-bordered-table inverse-bordered-table"
                                data-tablesaw-mode="columntoggle" style="font-size: 12px;">
                                <thead>
                                <tr>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4"
                                        class="border">
                                        Title
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col
                                        data-tablesaw-priority="3" class="border">
                                        Institute
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="1"
                                        class="border">
                                        Date Awarded
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="1"
                                        class="border">
                                        Valid Till
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="1"
                                        class="border">
                                        Action
                                    </th>
                                </tr>
                                </thead>
                                <tbody id="otherMembership">
                                @foreach( $membership as $key => $ms )
                                    @php
                                        if($ms->valid_till != null) {
                                        $ldate = date('d-M-y', strtotime($ms->valid_till));
                                        } else {
                                        $ldate = '';
                                        }
                                    @endphp

                                    <tr>
                                        <td id="mTitle_{{$key}}" class="title">{{ $ms->title }}</td>
                                        <td id="mInstitute_{{$key}}">{{ $ms->institute }}</td>
                                        <td id="mDawarded_{{$key}}">{{ date('d-M-y', strtotime($ms->data_awarded)) }}</td>
                                        <td id="mValid_{{$key}}">{{ $ldate }}</td>
                                        <td>
                                            <a href="javascript:" onclick="editMembership({{$key}},'{{$ms->id}}');">
                                                Edit
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>

                        </section>

                        <!-- Step 10 -->
                        <h6>Supervision of Graduate Students</h6>
                        <section>
                            <!-- Ajax Dependents Creation Form -->
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="card-header bg-info">
                                        <h4 class="mb-0 text-white">Add Supervision</h4>
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" id="add_supervision_emp_id" value="{{request()->route('id')}}">
                            <br>
                            <div id="supervision_00" class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="wfirstName2">Title : </label>
                                        <input type="text" class="form-control " id="add_supervision_title"
                                               name="add_supervision_title">
                                        <div id="add_supervision_title_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Institute : </label>
                                        <input type="text" class="form-control " id="add_supervision_institute"
                                               name="add_supervision_institute">
                                        <div id="add_supervision_institute_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Date Supervised : </label>
                                        <input type="date" class="form-control " id="add_supervision_date_supervised"
                                               name="add_supervision_date_supervised">
                                        <div id="add_supervision_date_supervised_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Type : </label>
                                        <input type="text" class="form-control " id="add_supervision_type"
                                               name="add_supervision_type">
                                        <div id="add_supervision_type_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <br>
                                        <input type="button" class="btn btn-lg btn-dark" id="add_supervision_submit"
                                               name="addSupervision" value="Add Supervision">
                                    </div>
                                </div>
                            </div>

                            <!-- update Form -->
                            <div id="supervision_form_1" class="row" style="display: none">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="wfirstName2">Title : </label>
                                        <input type="text" class="form-control " id="update_sTitle"
                                               name="update_sTitle">
                                        <div id="update_sTitle_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Institute : </label>
                                        <input type="text" class="form-control " id="update_sInstitute"
                                               name="update_sInstitute">
                                        <div id="update_sInstitute_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Date Supervised : </label>
                                        <input type="date" class="form-control " id="update_sDsupervised"
                                               name="update_sDsupervised">
                                        <div id="update_sDsupervised_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Type : </label>
                                        <input type="text" class="form-control " id="update_sStype"
                                               name="update_sStype">
                                        <div id="update_sStype_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <br>
                                        <input type="button" class="btn btn-lg btn-dark" id="update_sSubmit"
                                               name="update_sSubmit" value="Update Supervision">
                                    </div>
                                </div>
                            </div>

                            <!-- update Form -->
                            <!-- Ajax Qualification Detail Creation Form -->
                            <br>
                            <hr>
                            <br>

                            <table
                                class="tablesaw table-striped table-hover table-bordered table no-wrap color-bordered-table inverse-bordered-table"
                                data-tablesaw-mode="columntoggle" style="font-size: 12px;">
                                <thead>
                                <tr>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4"
                                        class="border">
                                        Title
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col
                                        data-tablesaw-priority="3" class="border">
                                        Institute
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="1"
                                        class="border">
                                        Date Supervised
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="1"
                                        class="border">
                                        Student Type
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="1"
                                        class="border">
                                        Action
                                    </th>
                                </tr>
                                </thead>
                                <tbody id="otherSupervision">
                                @foreach( $supervision as $key => $ms )
                                    @php
                                        if($ms->date_supervised != null) {
                                        $ldate = date('d-M-y', strtotime($ms->date_supervised));
                                        } else {
                                        $ldate = '';
                                        }
                                    @endphp

                                    <tr>
                                        <td id="sTitle_{{$key}}" class="title">{{ $ms->title }}</td>
                                        <td id="sInstitute_{{$key}}">{{ $ms->institute }}</td>
                                        <td id="sDsupervised_{{$key}}">{{ $ldate }}</td>
                                        <td id="sStype_{{$key}}">{{ $ms->student_type }}</td>
                                        <td>
                                            <a href="javascript:" onclick="editSupervision({{$key}},'{{$ms->id}}');">
                                                Edit
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>

                        </section>

                        <!-- Step 11 -->
                        <h6>Service Activity</h6>
                        <section>
                            <!-- Ajax Dependents Creation Form -->
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="card-header bg-info">
                                        <h4 class="mb-0 text-white">Add Activity</h4>
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" id="add_activity_emp_id" value="{{request()->route('id')}}">
                            <br>
                            <div id="activity_00" class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="wfirstName2">Title : </label>
                                        <input type="text" class="form-control " id="add_activity_title"
                                               name="add_activity_title">
                                        <div id="add_activity_title_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Institute : </label>
                                        <input type="text" class="form-control " id="add_activity_institute"
                                               name="add_activity_institute">
                                        <div id="add_activity_institute_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Start Date : </label>
                                        <input type="date" class="form-control " id="add_activity_start_date"
                                               name="add_activity_start_date">
                                        <div id="add_activity_start_date_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">End Date : </label>
                                        <input type="date" class="form-control " id="add_activity_end_date"
                                               name="add_activity_end_date">
                                        <div id="add_activity_end_date_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <br>
                                        <input type="button" class="btn btn-lg btn-dark" id="add_activity_submit"
                                               name="addActivity" value="Add Activity">
                                    </div>
                                </div>
                            </div>

                            <!-- update Form -->
                            <div id="activity_form_1" class="row" style="display: none">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="wfirstName2">Title : </label>
                                        <input type="text" class="form-control " id="update_aTitle"
                                               name="update_aTitle">
                                        <div id="update_aTitle_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Institute : </label>
                                        <input type="text" class="form-control " id="update_aInstitute"
                                               name="update_aInstitute">
                                        <div id="update_aInstitute_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Start Date : </label>
                                        <input type="date" class="form-control " id="update_aSdate"
                                               name="update_aSdate">
                                        <div id="update_aSdate_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">End Date : </label>
                                        <input type="date" class="form-control " id="update_aEdate"
                                               name="update_aEdate">
                                        <div id="update_aEdate_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <br>
                                        <input type="button" class="btn btn-lg btn-dark" id="update_aSubmit"
                                               name="update_aSubmit" value="Update Activity">
                                    </div>
                                </div>
                            </div>

                            <!-- update Form -->
                            <!-- Ajax Qualification Detail Creation Form -->
                            <br>
                            <hr>
                            <br>

                            <table
                                class="tablesaw table-striped table-hover table-bordered table no-wrap color-bordered-table inverse-bordered-table"
                                data-tablesaw-mode="columntoggle" style="font-size: 12px;">
                                <thead>
                                <tr>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4"
                                        class="border">
                                        Title
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col
                                        data-tablesaw-priority="3" class="border">
                                        Institute
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="1"
                                        class="border">
                                        Start Date
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="1"
                                        class="border">
                                        End Date
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="1"
                                        class="border">
                                        Action
                                    </th>
                                </tr>
                                </thead>
                                <tbody id="otherActivity">
                                @foreach( $activity as $key => $ms )
                                    @php
                                        if($ms->start_date != null) {
                                        $ldate = date('d-M-y', strtotime($ms->start_date));
                                        } else {
                                        $ldate = '';
                                        }

                                        if($ms->end_date != null) {
                                        $eDate = date('d-M-y', strtotime($ms->end_date));
                                        } else {
                                        $eDate = '';
                                        }
                                    @endphp

                                    <tr>
                                        <td id="aTitle_{{$key}}" class="title">{{ $ms->title }}</td>
                                        <td id="aInstitute_{{$key}}">{{ $ms->institute }}</td>
                                        <td id="aSdate_{{$key}}">{{ $ldate }}</td>
                                        <td id="aEdate_{{$key}}">{{ $eDate }}</td>
                                        <td>
                                            <a href="javascript:" onclick="editActivity({{$key}},'{{$ms->id}}');">
                                                Edit
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>

                        </section>

                        <!-- Step 12 -->
                        <h6>Statement of Research Interest</h6>
                        <section>
                            <!-- Ajax Dependents Creation Form -->
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="card-header bg-info">
                                        <h4 class="mb-0 text-white">Add Interest</h4>
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" id="add_interest_emp_id" value="{{request()->route('id')}}">
                            <br>
                            <div id="interest_00" class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="wfirstName2">Para : </label>
                                        <input type="text" class="form-control " id="add_interest_para"
                                               name="add_interest_para">
                                        <div id="add_interest_para_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <br>
                                        <input type="button" class="btn btn-lg btn-dark" id="add_interest_submit"
                                               name="addInterest" value="Add Interest">
                                    </div>
                                </div>
                            </div>

                            <!-- update Form -->
                            <div id="interest_form_1" class="row" style="display: none">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="wfirstName2">Para : </label>
                                        <input type="text" class="form-control " id="update_iPara" name="update_iPara">
                                        <div id="update_iPara_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <br>
                                        <input type="button" class="btn btn-lg btn-dark" id="update_iSubmit"
                                               name="update_iSubmit" value="Update Interest">
                                    </div>
                                </div>
                            </div>

                            <!-- update Form -->
                            <!-- Ajax Qualification Detail Creation Form -->
                            <br>
                            <hr>
                            <br>

                            <table
                                class="tablesaw table-striped table-hover table-bordered table no-wrap color-bordered-table inverse-bordered-table"
                                data-tablesaw-mode="columntoggle" style="font-size: 12px;">
                                <thead>
                                <tr>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4"
                                        class="border">
                                        Para
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="1"
                                        class="border">
                                        Action
                                    </th>
                                </tr>
                                </thead>
                                <tbody id="otherInterest">
                                @foreach( $interest as $key => $ms )
                                    <tr>
                                        <td id="iPara_{{$key}}" class="title">{{ $ms->para }}</td>
                                        <td>
                                            <a href="javascript:" onclick="editInterest({{$key}},'{{$ms->id}}');">
                                                Edit
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>

                        </section>

                        <!-- Step 13 -->
                        <h6>Research grants and Contracts</h6>
                        <section>
                            <!-- Ajax Dependents Creation Form -->
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="card-header bg-info">
                                        <h4 class="mb-0 text-white">Add Research grants and Contracts</h4>
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" id="add_rgc_emp_id" value="{{request()->route('id')}}">
                            <br>
                            <div id="rgc_00" class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="wfirstName2">Title : </label>
                                        <input type="text" class="form-control " id="add_rgc_title"
                                               name="add_rgc_title">
                                        <div id="add_rgc_title_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Institute : </label>
                                        <input type="text" class="form-control " id="add_rgc_institute"
                                               name="add_rgc_institute">
                                        <div id="add_rgc_institute_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Start Date : </label>
                                        <input type="date" class="form-control " id="add_rgc_start_date"
                                               name="add_rgc_start_date">
                                        <div id="add_rgc_start_date_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Amount Awarded : </label>
                                        <input type="text" class="form-control " id="add_rgc_amount_awarded"
                                               name="add_rgc_amount_awarded">
                                        <div id="add_rgc_amount_awarded_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <br>
                                        <input type="button" class="btn btn-lg btn-dark" id="add_rgc_submit"
                                               name="addRgc" value="Add Research">
                                    </div>
                                </div>
                            </div>

                            <!-- update Form -->
                            <div id="rgc_form_1" class="row" style="display: none">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="wfirstName2">Title : </label>
                                        <input type="text" class="form-control " id="update_rgcTitle"
                                               name="update_rgcTitle">
                                        <div id="update_rgcTitle_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Institute : </label>
                                        <input type="text" class="form-control " id="update_rgcInstitute"
                                               name="update_rgcInstitute">
                                        <div id="update_rgcInstitute_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Start Date : </label>
                                        <input type="date" class="form-control " id="update_rgcSdate"
                                               name="update_rgcSdate">
                                        <div id="update_rgcSdate_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Amount Awarded : </label>
                                        <input type="text" class="form-control " id="update_rgcAawarded"
                                               name="update_rgcAawarded">
                                        <div id="update_rgcAawarded_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <br>
                                        <input type="button" class="btn btn-lg btn-dark" id="update_rgcSubmit"
                                               name="update_rgcSubmit" value="Update Research">
                                    </div>
                                </div>
                            </div>

                            <!-- update Form -->
                            <!-- Ajax Qualification Detail Creation Form -->
                            <br>
                            <hr>
                            <br>

                            <table
                                class="tablesaw table-striped table-hover table-bordered table no-wrap color-bordered-table inverse-bordered-table"
                                data-tablesaw-mode="columntoggle" style="font-size: 12px;">
                                <thead>
                                <tr>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4"
                                        class="border">
                                        Title
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col
                                        data-tablesaw-priority="3" class="border">
                                        Institute
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="1"
                                        class="border">
                                        Start Date
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="1"
                                        class="border">
                                        Amount Awarded
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="1"
                                        class="border">
                                        Action
                                    </th>
                                </tr>
                                </thead>
                                <tbody id="otherRgc">
                                @foreach( $rgc as $key => $ms )
                                    @php
                                        if($ms->start_date != null) {
                                        $ldate = date('d-M-y', strtotime($ms->start_date));
                                        } else {
                                        $ldate = '';
                                        }
                                    @endphp

                                    <tr>
                                        <td id="rgcTitle_{{$key}}" class="title">{{ $ms->title }}</td>
                                        <td id="rgcInstitute_{{$key}}">{{ $ms->institute }}</td>
                                        <td id="rgcSdate_{{$key}}">{{ $ldate }}</td>
                                        <td id="rgcAawarded_{{$key}}">{{ $ms->amount_awarded }}</td>
                                        <td>
                                            <a href="javascript:" onclick="editRgc({{$key}},'{{$ms->id}}');">
                                                Edit
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>

                        </section>

                        <!-- Step 14 -->
                        <h6>Creative Accomplishments</h6>
                        <section>
                            <!-- Ajax Dependents Creation Form -->
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="card-header bg-info">
                                        <h4 class="mb-0 text-white">Add Creative Accomplishments</h4>
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" id="add_accomplishments_emp_id" value="{{request()->route('id')}}">
                            <br>
                            <div id="accomplishments_00" class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="wfirstName2">Title : </label>
                                        <input type="text" class="form-control " id="add_accomplishments_title"
                                               name="add_accomplishments_title">
                                        <div id="add_accomplishments_title_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Institute : </label>
                                        <input type="text" class="form-control " id="add_accomplishments_institute"
                                               name="add_accomplishments_institute">
                                        <div id="add_accomplishments_institute_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Date of Accomplishments : </label>
                                        <input type="date" class="form-control " id="add_accomplishments_date"
                                               name="add_accomplishments_date">
                                        <div id="add_accomplishments_date_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <br>
                                        <input type="button" class="btn btn-lg btn-dark" id="add_accomplishments_submit"
                                               name="addAccomplishments" value="Add Accomplishments">
                                    </div>
                                </div>
                            </div>

                            <!-- update Form -->
                            <div id="accomplishments_form_1" class="row" style="display: none">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="wfirstName2">Title : </label>
                                        <input type="text" class="form-control " id="update_accomplishmentsTitle"
                                               name="update_accomplishmentsTitle">
                                        <div id="update_accomplishmentsTitle_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Institute : </label>
                                        <input type="text" class="form-control " id="update_accomplishmentsInstitute"
                                               name="update_accomplishmentsInstitute">
                                        <div id="update_accomplishmentsInstitute_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Date of Accomplishments : </label>
                                        <input type="date" class="form-control " id="update_accomplishmentsDate"
                                               name="update_accomplishmentsDate">
                                        <div id="update_accomplishmentsDate_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <br>
                                        <input type="button" class="btn btn-lg btn-dark"
                                               id="update_accomplishmentsSubmit" name="update_accomplishmentsSubmit"
                                               value="Update Accomplishments">
                                    </div>
                                </div>
                            </div>

                            <!-- update Form -->
                            <!-- Ajax Qualification Detail Creation Form -->
                            <br>
                            <hr>
                            <br>

                            <table
                                class="tablesaw table-striped table-hover table-bordered table no-wrap color-bordered-table inverse-bordered-table"
                                data-tablesaw-mode="columntoggle" style="font-size: 12px;">
                                <thead>
                                <tr>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4"
                                        class="border">
                                        Title
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col
                                        data-tablesaw-priority="3" class="border">
                                        Institute
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="1"
                                        class="border">
                                        Date of Accomplishments
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="1"
                                        class="border">
                                        Action
                                    </th>
                                </tr>
                                </thead>
                                <tbody id="otherAccomplishments">
                                @foreach( $accomplishments as $key => $ms )
                                    @php
                                        if($ms->date_of_accomplishment != null) {
                                        $ldate = date('d-M-y', strtotime($ms->date_of_accomplishment));
                                        } else {
                                        $ldate = '';
                                        }
                                    @endphp

                                    <tr>
                                        <td id="accomplishmentsTitle_{{$key}}" class="title">{{ $ms->title }}</td>
                                        <td id="accomplishmentsInstitute_{{$key}}">{{ $ms->institute }}</td>
                                        <td id="accomplishmentsDate_{{$key}}">{{ $ldate }}</td>
                                        <td>
                                            <a href="javascript:"
                                               onclick="editAccomplishments({{$key}},'{{$ms->id}}');">
                                                Edit
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>

                        </section>

                        <!-- Step 15 -->
                        <h6>Professional Presentations</h6>
                        <section>
                            <!-- Ajax Dependents Creation Form -->
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="card-header bg-info">
                                        <h4 class="mb-0 text-white">Add Presentations</h4>
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" id="add_presentation_emp_id" value="{{request()->route('id')}}">
                            <br>
                            <div id="presentation_00" class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="wfirstName2">Title : </label>
                                        <input type="text" class="form-control " id="add_presentation_title"
                                               name="add_presentation_title">
                                        <div id="add_presentation_title_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Institute : </label>
                                        <input type="text" class="form-control " id="add_presentation_institute"
                                               name="add_presentation_institute">
                                        <div id="add_presentation_institute_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Date of Presentation : </label>
                                        <input type="date" class="form-control " id="add_presentation_date"
                                               name="add_presentation_date">
                                        <div id="add_presentation_date_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <br>
                                        <input type="button" class="btn btn-lg btn-dark" id="add_presentation_submit"
                                               name="addPresentation" value="Add Presentation">
                                    </div>
                                </div>
                            </div>

                            <!-- update Form -->
                            <div id="presentation_form_1" class="row" style="display: none">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="wfirstName2">Title : </label>
                                        <input type="text" class="form-control " id="update_presentationTitle"
                                               name="update_presentationTitle">
                                        <div id="update_presentationTitle_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Institute : </label>
                                        <input type="text" class="form-control " id="update_presentationInstitute"
                                               name="update_presentationInstitute">
                                        <div id="update_presentationInstitute_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Date of Presentation : </label>
                                        <input type="date" class="form-control " id="update_presentationDate"
                                               name="update_presentationDate">
                                        <div id="update_presentationDate_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <br>
                                        <input type="button" class="btn btn-lg btn-dark" id="update_presentationSubmit"
                                               name="update_presentationSubmit" value="Update Presentation">
                                    </div>
                                </div>
                            </div>

                            <!-- update Form -->
                            <!-- Ajax Qualification Detail Creation Form -->
                            <br>
                            <hr>
                            <br>

                            <table
                                class="tablesaw table-striped table-hover table-bordered table no-wrap color-bordered-table inverse-bordered-table"
                                data-tablesaw-mode="columntoggle" style="font-size: 12px;">
                                <thead>
                                <tr>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4"
                                        class="border">
                                        Title
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col
                                        data-tablesaw-priority="3" class="border">
                                        Institute
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="1"
                                        class="border">
                                        Date of Presentation
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="1"
                                        class="border">
                                        Action
                                    </th>
                                </tr>
                                </thead>
                                <tbody id="otherPresentation">
                                @foreach( $presentation as $key => $ms )
                                    @php
                                        if($ms->date_presented != null) {
                                        $ldate = date('d-M-y', strtotime($ms->date_presented));
                                        } else {
                                        $ldate = '';
                                        }
                                    @endphp

                                    <tr>
                                        <td id="presentationTitle_{{$key}}" class="title">{{ $ms->title }}</td>
                                        <td id="presentationInstitute_{{$key}}">{{ $ms->institute }}</td>
                                        <td id="presentationDate_{{$key}}">{{ $ldate }}</td>
                                        <td>
                                            <a href="javascript:" onclick="editPresentation({{$key}},'{{$ms->id}}');">
                                                Edit
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>

                        </section>

                        <!-- Step 16 -->
                        <h6>Upload Documents</h6>
                        <section>
                            <!-- Ajax Qualification Detail Creation Form -->
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="card-header bg-info">
                                        <h4 class="mb-0 text-white">Add Documents</h4>
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" id="add_emp_document_emp_id" value="{{request()->route('id')}}">
                            <br>

                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2">Choose Document : </label>
                                        <input type="file" class="form-control " id="add_emp_document_upload"
                                               name="add_emp_document_upload">
                                        <div id="add_emp_document_upload_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <br>
                                        <input type="button" class="btn btn-lg btn-dark"
                                               id="add_emp_document_submit" name="addDocument"
                                               value="Add Document">
                                    </div>
                                </div>
                            </div>
                            <!-- Ajax Qualification Detail Creation Form -->
                            <br>
                            <hr>
                            <br>

                            <table
                                class="tablesaw table-striped table-hover table-bordered table no-wrap color-bordered-table inverse-bordered-table"
                                data-tablesaw-mode="columntoggle" style="font-size: 12px;">
                                <thead>
                                <tr>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="persist"
                                        class="border">
                                        Document
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4"
                                        class="border">Download
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4"
                                        class="border">Delete
                                    </th>
                                </tr>
                                </thead>
                                <tbody id="otherDocument">
                                @foreach( $emp_document as $qd )
                                    <tr>
                                        <td>{{$qd->name}}</td>
                                        <td>
                                            <a href="{{url('/public/hr_emp_document/'.$qd->emp_id.'/'.$qd->name)}}" target="_blank">
                                                Download
                                            </a>
                                        </td>
                                        <td>
                                            <a href="javascript:" onclick="deleteDocument();">
                                                Delete
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </section>

                        <!-- Step 17 -->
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
                                        <input type="text" class="form-control " id="add_emp_dependent_name"
                                               name="add_emp_dependent_name">
                                        <div id="add_emp_dependent_name_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">DOB : </label>
                                        <input type="date" class="form-control " id="add_emp_dependent_dob"
                                               name="add_emp_dependent_dob">
                                        <div id="add_emp_dependent_dob_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Gender : </label>
                                        <select class=" custom-select form-control " id="add_emp_dependent_gender"
                                                name="add_emp_dependent_gender">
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
                                        <input type="text" class="form-control " id="add_emp_dependent_relation"
                                               name="add_emp_dependent_relation">
                                        <div id="add_emp_dependent_relation_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <br>
                                        <input type="button" class="btn btn-lg btn-dark" id="add_emp_dependent_submit"
                                               name="addDependent" value="Add Dependent">
                                    </div>
                                </div>
                            </div>


                            <!-- Ajax Qualification Detail Creation Form -->
                            <br>
                            <hr>
                            <br>

                            <table
                                class="tablesaw table-striped table-hover table-bordered table no-wrap color-bordered-table inverse-bordered-table"
                                data-tablesaw-mode="columntoggle" style="font-size: 12px;">
                                <thead>
                                <tr>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4"
                                        class="border">
                                        Name
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col
                                        data-tablesaw-priority="3" class="border">
                                        DOB
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="1"
                                        class="border">
                                        Gender
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="1"
                                        class="border">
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

                        <!-- Step 18 -->
                        <h6>Vaccination Detail</h6>
                        <section>
                            <!-- Ajax Vaccination Detail Creation Form -->
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="card-header bg-info">
                                        <h4 class="mb-0 text-white">Add Vaccination</h4>
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" id="add_emp_dose_emp_id" value="{{request()->route('id')}}">
                            <br>
                            <div id="vd_create" class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2">Dose : </label>
                                        <select class=" custom-select form-control " id="add_emp_dose"
                                                name="add_emp_dose">
                                            <option value="">--- Choose ---</option>
                                            <option value="Dose #1">Dose #1</option>
                                            <option value="Dose #2">Dose #2</option>
                                            <option value="Booster #1">Booster #1</option>
                                            <option value="Booster #2">Booster #2</option>
                                        </select>
                                        <div id="add_emp_dose_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2">Name : </label>
                                        <input type="text" class="form-control " id="add_emp_dose_name"
                                               name="add_emp_dose_name">
                                        <div id="add_emp_dose_name_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2">Date : </label>
                                        <input type="date" class="form-control " id="add_emp_dose_date"
                                               name="add_emp_dose_date">
                                        <div id="add_emp_dose_date_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <br>
                                        <input type="button" class="btn btn-lg btn-dark" id="add_emp_dose_submit"
                                               name="addVaccine" value="Add Vaccine">
                                    </div>
                                </div>
                            </div>
                            <!-- Ajax Vaccination Detail Creation Form -->

                            <div id="vd_update" class="row" style="display: none">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2">Dose : </label>
                                        <select class=" custom-select form-control " id="update_emp_dose"
                                                name="update_emp_dose">
                                            <option value="">--- Choose ---</option>
                                            <option value="Dose #1">Dose #1</option>
                                            <option value="Dose #2">Dose #2</option>
                                            <option value="Booster #1">Booster #1</option>
                                            <option value="Booster #2">Booster #2</option>
                                        </select>
                                        <div id="update_emp_dose_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2">Name : </label>
                                        <input type="text" class="form-control " id="update_emp_dose_name"
                                               name="update_emp_dose_name">
                                        <div id="update_emp_dose_name_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2">Date : </label>
                                        <input type="date" class="form-control " id="update_emp_dose_date"
                                               name="update_emp_dose_date">
                                        <div id="update_emp_dose_date_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <br>
                                        <input type="button" class="btn btn-lg btn-dark" id="update_emp_dose_submit"
                                               name="updateVaccine" value="Update Vaccine">
                                        <input type="hidden" id="update_emp_rowid">
                                    </div>
                                </div>
                            </div>
                            <br>
                            <hr>
                            <br>

                            <table
                                class="tablesaw table-striped table-hover table-bordered table no-wrap color-bordered-table inverse-bordered-table"
                                data-tablesaw-mode="columntoggle" style="font-size: 12px;">
                                <thead>
                                <tr>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4"
                                        class="border">
                                        Dose
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col
                                        data-tablesaw-priority="3" class="border">
                                        Name
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="1"
                                        class="border">
                                        Date
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="1"
                                        class="border">
                                        Action
                                    </th>
                                </tr>
                                </thead>
                                <tbody id="otherVaccine">
                                @foreach( $emp_vaccination as $key => $ev )
                                    <tr>
                                        <td class="title" id="dose_no_{{$key}}">{{ $ev->emp_dose_no }}</td>
                                        <td id="dose_name_{{$key}}">{{ $ev->emp_dose_name }}</td>
                                        <td id="dose_date_{{$key}}">{{ date('d-M-y', strtotime($ev->emp_dose_date)) }}</td>
                                        <td>
                                            <a href="javascript:"
                                               onclick="editVaccination({{$key}},'{{$ev->emp_dose_no}}','{{$ev->id}}');">
                                                Edit
                                            </a>
                                            &nbsp; | &nbsp;
                                            <a href="javascript:"
                                               onclick="deleteVaccination({{$key}},'{{$ev->emp_dose_no}}',{{$ev->emp_id}},'{{$ev->id}}');">Delete</a>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>

                        </section>

                        <!-- Step 19 -->
                        <h6>Profile Picture</h6>
                        <section>
                            <!-- Ajax Qualification Detail Creation Form -->
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="card-header bg-info">
                                        <h4 class="mb-0 text-white">Add Picture</h4>
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" id="add_profile_picture_emp_id" value="{{request()->route('id')}}">
                            <br>

                            <div class="row">
                                <div class="col-md-8">
                                    <div class="form-group">
                                        <label for="wfirstName2">Profile Picture : </label>
                                        <input type="file" id="image-file" name="image_file" class="dropify"
                                               data-max-file-size="2M"/>
                                        <div id="add_profile_picture_msg" style="color:#ff0033"></div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <br>
                                        <input type="button" class="btn btn-lg btn-dark" id="add_profile_picture_submit"
                                               name="addPicture" value="Add Picture">
                                    </div>
                                </div>
                                <div class="col-md-4"></div>
                            </div>

                            <!-- Ajax Qualification Detail Creation Form -->

                        </section>

                        <!-- Step 20 -->
                        <h6>Deactivation</h6>
                        <section>
                            <!-- Ajax Qualification Detail Creation Form -->
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="card-header bg-info">
                                        <h4 class="mb-0 text-white">Deactivation Employee</h4>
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
                                                <option
                                                    value="{{ $es }}" {{ ($es== $emp->emp_status) ? 'selected' : '' }}>{{ $es }}</option>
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
                                                <option
                                                    value="{{ $lt->leaving_type_id }}" {{ ($lt->leaving_type_id== $emp->leaving_type_id) ? 'selected' : '' }}>{{ $lt->leaving_type }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Leaving Date : </label>
                                        <input type="date" class="form-control" id="" name="leaving_date"
                                               @if( $emp->leaving_date != null ) value="{{ date('Y-m-d', strtotime($emp->leaving_date)) }}" @endif>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Leaving Reason : </label>
                                        <input type="text" class="form-control " id="" name="leaving_reason"
                                               value="{{ $emp->leaving_reason }}" maxlength="200">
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

    <script src="{{ asset('public/assets/node_modules/select2/dist/js/select2.js') }}"></script>


    <script>
        $(document).ready(function () {




            $('#emp').select2({
                width: '100%',
                templateResult: formatEmployee,
                templateSelection: formatEmployeeSelection
            });

            function formatEmployee(employee) {
    if (!employee.id) {
        return employee.text;
    }

    var designation = $(employee.element).data('designation') || '';
    var department = $(employee.element).data('department') || '';

    var designationText = designation ? designation + ' - ' : '';
    var departmentText = department ? department : '';

    var $employee = $(
        '<div class="employee-item">' +
        '<strong>' + employee.text + '</strong><br>' +
        '<span>' + designationText + departmentText + '</span>' +
        '</div>'
    );

    return $employee;
}


            function formatEmployeeSelection(employee) {
                if (!employee.id) {
                    return employee.text;
                }
                return employee.text;
            }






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
                $("#empForm").submit();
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
                data: {_token: _token, desigtype: desigtype},
                success: function (data) {
                    $("#desig").html(data);
                    //console.log(data);
                }
            });
        })


        $("#update_designation_type").change(function () {
            var desigtype = $("#update_designation_type").val();
            var _token = $('meta[name="csrf-token"]').attr('content');

            $.ajax({
                url: "{{ route('get-desig') }}",
                type: "POST",
                data: {_token: _token, desigtype: desigtype},
                success: function (data) {
                    $("#update_desig").html(data);
                    //console.log(data);
                }
            });
        })

        //Add Employee Designation
        $("#add_emp_desig_submit").click(function () {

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


            if (designation_type == "") {
                $("#designation_type_msg").html('Select Designation type');
                return false;
            } else {
                $("#designation_type_msg").html('');
            }

            if (desig == "") {
                $("#desig_msg").html('Select Designation');
                return false;
            } else {
                $("#desig_msg").html('');
            }

            if (add_emp_desig_project == "") {
                $("#add_emp_desig_project_msg").html('Select Project / Campus');
                return false;
            } else {
                $("#add_emp_desig_project_msg").html('');
            }

            if (add_emp_desig_faculty == "") {
                $("#add_emp_desig_faculty_msg").html('Select Faculty');
                return false;
            } else {
                $("#add_emp_desig_faculty_msg").html('');
            }

            if (add_emp_desig_department == "") {
                $("#add_emp_desig_department_msg").html('Select Department');
                return false;
            } else {
                $("#add_emp_desig_department_msg").html('');
            }

            if (add_emp_desig_join_date == "") {
                $("#add_emp_desig_join_date_msg").html('Select Joining Date');
                return false;
            } else {
                $("#add_emp_desig_join_date_msg").html('');
            }

            if (add_emp_desig_payscale == "") {
                $("#add_emp_desig_payscale_msg").html('Insert Payscale');
                return false;
            } else {
                $("#add_emp_desig_payscale_msg").html('');
            }

            $('#add_emp_desig_submit').prop('disabled', true);

            $.ajax({
                url: "{{ route('add_emp_desig') }}",
                type: "POST",
                data: {
                    _token: _token,
                    designation_type: designation_type,
                    desig: desig,
                    add_emp_desig_project: add_emp_desig_project,
                    add_emp_desig_faculty: add_emp_desig_faculty,
                    add_emp_desig_department: add_emp_desig_department,
                    add_emp_desig_join_date: add_emp_desig_join_date,
                    add_emp_desig_last_date: add_emp_desig_last_date,
                    add_emp_desig_payscale: add_emp_desig_payscale,
                    add_emp_desig_initial_status: add_emp_desig_initial_status,
                    add_emp_desig_current_status: add_emp_desig_current_status,
                    add_emp_desig_emp_id: add_emp_desig_emp_id
                },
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
        $("#add_emp_qualification_submit").click(function () {

            var add_emp_qualification_emp_id = $("#add_emp_qualification_emp_id").val();
            var add_emp_qualification_institute = $("#add_emp_qualification_institute").val();
            var add_emp_qualification = $("#add_emp_qualification").val();
            var add_emp_qualification_subject = $("#add_emp_qualification_subject").val();
            var add_emp_qualification_other_subject = $("#add_emp_qualification_other_subject").val();
            var add_emp_qualification_period = $("#add_emp_qualification_period").val();
            var add_emp_qualification_total_year = $("#add_emp_qualification_total_year").val();
            var add_emp_qualification_gpa = $("#add_emp_qualification_gpa").val();


            var _token = $('meta[name="csrf-token"]').attr('content');


            if (add_emp_qualification_institute == "") {
                $("#add_emp_qualification_institute_msg").html('Input Institute Name');
                return false;
            } else {
                $("#add_emp_qualification_institute_msg").html('');
            }

            if (add_emp_qualification == "") {
                $("#add_emp_qualification_msg").html('Select Qualification');
                return false;
            } else {
                $("#add_emp_qualification_msg").html('');
            }

            if (add_emp_qualification_subject == "") {
                $("#add_emp_qualification_subject_msg").html('Select Subject');
                return false;
            } else {
                $("#add_emp_qualification_subject_msg").html('');
            }

            if (add_emp_qualification_period == "") {
                $("#add_emp_qualification_period_msg").html('Input Time Duration');
                return false;
            } else {
                $("#add_emp_qualification_period_msg").html('');
            }

            $('#add_emp_qualification_submit').prop('disabled', true);

            $.ajax({
                url: "{{ route('add_emp_qualification') }}",
                type: "POST",
                data: {
                    _token: _token,
                    add_emp_qualification_emp_id: add_emp_qualification_emp_id,
                    add_emp_qualification_institute: add_emp_qualification_institute,
                    add_emp_qualification: add_emp_qualification,
                    add_emp_qualification_subject: add_emp_qualification_subject,
                    add_emp_qualification_other_subject: add_emp_qualification_other_subject,
                    add_emp_qualification_period: add_emp_qualification_period,
                    add_emp_qualification_total_year: add_emp_qualification_total_year,
                    add_emp_qualification_gpa: add_emp_qualification_gpa
                },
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
        $("#add_emp_experience_submit").click(function () {

            var add_emp_experience_emp_id = $("#add_emp_experience_emp_id").val();
            var add_emp_experience_institute = $("#add_emp_experience_institute").val();
            var add_emp_experience_from_date = $("#add_emp_experience_from_date").val();
            var add_emp_experience_to_date = $("#add_emp_experience_to_date").val();
            var add_emp_experience_nature_of_work = $("#add_emp_experience_nature_of_work").val();
            var add_emp_experience_position_held = $("#add_emp_experience_position_held").val();
            var add_emp_experience_reason = $("#add_emp_experience_reason").val();


            var _token = $('meta[name="csrf-token"]').attr('content');


            if (add_emp_experience_institute == "") {
                $("#add_emp_experience_institute_msg").html('Input Institute / Organization Name');
                return false;
            } else {
                $("#add_emp_experience_institute_msg").html('');
            }

            if (add_emp_experience_from_date == "") {
                $("#add_emp_experience_from_date_msg").html('Select From Date');
                return false;
            } else {
                $("#add_emp_experience_from_date_msg").html('');
            }

            if (add_emp_experience_nature_of_work == "") {
                $("#add_emp_experience_nature_of_work_msg").html('Input Nature Of Work');
                return false;
            } else {
                $("#add_emp_experience_nature_of_work_msg").html('');
            }

            if (add_emp_experience_position_held == "") {
                $("#add_emp_experience_position_held_msg").html('Input Position Held');
                return false;
            } else {
                $("#add_emp_experience_position_held_msg").html('');
            }

            if (add_emp_experience_reason == "") {
                $("#add_emp_experience_reason_msg").html('Input Reason For Leaving');
                return false;
            } else {
                $("#add_emp_experience_reason_msg").html('');
            }

            $('#add_emp_experience_submit').prop('disabled', true);

            $.ajax({
                url: "{{ route('add_emp_experience') }}",
                type: "POST",
                data: {
                    _token: _token,
                    add_emp_experience_emp_id: add_emp_experience_emp_id,
                    add_emp_experience_institute: add_emp_experience_institute,
                    add_emp_experience_from_date: add_emp_experience_from_date,
                    add_emp_experience_to_date: add_emp_experience_to_date,
                    add_emp_experience_nature_of_work: add_emp_experience_nature_of_work,
                    add_emp_experience_position_held: add_emp_experience_position_held,
                    add_emp_experience_reason: add_emp_experience_reason
                },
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
        $("#add_emp_research_submit").click(function () {

            var add_emp_research_emp_id = $("#add_emp_research_emp_id").val();
            var add_emp_research_title = $("#add_emp_research_title").val();
            var add_emp_research_medium = $("#add_emp_research_medium").val();
            var add_emp_research_il = $("#add_emp_research_il").val();
            var add_emp_research_hec = $("#add_emp_research_hec").val();
            var add_emp_research_factor = $("#add_emp_research_factor").val();
            var add_emp_research_date = $("#add_emp_research_date").val();
            var add_emp_research_an = $("#add_emp_research_an").val();


            var _token = $('meta[name="csrf-token"]').attr('content');


            if (add_emp_research_title == "") {
                $("#add_emp_research_title_msg").html('Input Title');
                return false;
            } else {
                $("#add_emp_research_title_msg").html('');
            }

            if (add_emp_research_medium == "") {
                $("#add_emp_research_medium_msg").html('Input Medium / Journal Name');
                return false;
            } else {
                $("#add_emp_research_medium_msg").html('');
            }

            if (add_emp_research_il == "") {
                $("#add_emp_research_il_msg").html('Select IL');
                return false;
            } else {
                $("#add_emp_research_il_msg").html('');
            }

            if (add_emp_research_hec == "") {
                $("#add_emp_research_hec_msg").html('Select HEC Recognized');
                return false;
            } else {
                $("#add_emp_research_hec_msg").html('');
            }

            if (add_emp_research_factor == "") {
                $("#add_emp_research_factor_msg").html('Input Impact Factor');
                return false;
            } else {
                $("#add_emp_research_factor_msg").html('');
            }

            if (add_emp_research_date == "") {
                $("#add_emp_research_date_msg").html('Select Publish Date');
                return false;
            } else {
                $("#add_emp_research_date_msg").html('');
            }

            if (add_emp_research_an == "") {
                $("#add_emp_research_an_msg").html('Select Author Number');
                return false;
            } else {
                $("#add_emp_research_an_msg").html('');
            }

            $('#add_emp_research_submit').prop('disabled', true);

            $.ajax({
                url: "{{ route('add_emp_research') }}",
                type: "POST",
                data: {
                    _token: _token,
                    add_emp_research_emp_id: add_emp_research_emp_id,
                    add_emp_research_title: add_emp_research_title,
                    add_emp_research_medium: add_emp_research_medium,
                    add_emp_research_il: add_emp_research_il,
                    add_emp_research_hec: add_emp_research_hec,
                    add_emp_research_factor: add_emp_research_factor,
                    add_emp_research_date: add_emp_research_date,
                    add_emp_research_an: add_emp_research_an
                },
                success: function (data) {
                    $("#otherResearch").html(data);

                    $("#add_emp_research_title").val('');
                    $("#add_emp_research_medium").val('');
                    $("#add_emp_research_il").val('');
                    $("#add_emp_research_hec").val('');
                    $("#add_emp_research_factor").val('');
                    $("#add_emp_research_date").val('');
                    $("#add_emp_research_an").val('');

                    $('#add_emp_research_submit').prop('disabled', false);
                }
            });

        });
        //Add Employee Research Ends

        //Add Employee Awards
        $("#add_emp_award_submit").click(function () {

            var add_emp_award_emp_id = $("#add_emp_award_emp_id").val();
            var add_emp_award_title = $("#add_emp_award_title").val();
            var add_emp_award_institute = $("#add_emp_award_institute").val();
            var add_emp_award_date = $("#add_emp_award_date").val();
            var add_emp_award_valid = $("#add_emp_award_valid").val();


            var _token = $('meta[name="csrf-token"]').attr('content');


            if (add_emp_award_title == "") {
                $("#add_emp_award_title_msg").html('Input Title');
                return false;
            } else {
                $("#add_emp_award_title_msg").html('');
            }

            if (add_emp_award_institute == "") {
                $("#add_emp_award_institute_msg").html('Input Institute Name');
                return false;
            } else {
                $("#add_emp_award_institute_msg").html('');
            }

            if (add_emp_award_date == "") {
                $("#add_emp_award_date_msg").html('Select awarded date');
                return false;
            } else {
                $("#add_emp_award_date_msg").html('');
            }


            $('#add_emp_award_submit').prop('disabled', true);

            $.ajax({
                url: "{{ route('add_emp_award') }}",
                type: "POST",
                data: {
                    _token: _token,
                    add_emp_award_emp_id: add_emp_award_emp_id,
                    add_emp_award_title: add_emp_award_title,
                    add_emp_award_institute: add_emp_award_institute,
                    add_emp_award_date: add_emp_award_date,
                    add_emp_award_valid: add_emp_award_valid
                },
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


        //Add Membership
        $("#add_memberships_submit").click(function () {

            var add_memberships_emp_id = $("#add_memberships_emp_id").val();
            var add_memberships_title = $("#add_memberships_title").val();
            var add_memberships_institute = $("#add_memberships_institute").val();
            var add_memberships_date_awarded = $("#add_memberships_date_awarded").val();
            var add_memberships_valid_till = $("#add_memberships_valid_till").val();


            var _token = $('meta[name="csrf-token"]').attr('content');


            if (add_memberships_title == "") {
                $("#add_memberships_title_msg").html('Input Title');
                return false;
            } else {
                $("#add_memberships_title_msg").html('');
            }

            if (add_memberships_institute == "") {
                $("#add_memberships_institute_msg").html('Input Institute Name');
                return false;
            } else {
                $("#add_memberships_institute_msg").html('');
            }

            if (add_memberships_date_awarded == "") {
                $("#add_memberships_date_awarded_msg").html('Select awarded date');
                return false;
            } else {
                $("#add_memberships_date_awarded_msg").html('');
            }


            $('#add_memberships_submit').prop('disabled', true);

            $.ajax({
                url: "{{ route('add_emp_membership') }}",
                type: "POST",
                data: {
                    _token: _token,
                    add_memberships_emp_id: add_memberships_emp_id,
                    add_memberships_title: add_memberships_title,
                    add_memberships_institute: add_memberships_institute,
                    add_memberships_date_awarded: add_memberships_date_awarded,
                    add_memberships_valid_till: add_memberships_valid_till
                },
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
        //Add Membership Ends


        //Add Supervision
        $("#add_supervision_submit").click(function () {

            var add_supervision_emp_id = $("#add_supervision_emp_id").val();
            var add_supervision_title = $("#add_supervision_title").val();
            var add_supervision_institute = $("#add_supervision_institute").val();
            var add_supervision_date_supervised = $("#add_supervision_date_supervised").val();
            var add_supervision_type = $("#add_supervision_type").val();


            var _token = $('meta[name="csrf-token"]').attr('content');


            if (add_supervision_title == "") {
                $("#add_supervision_title_msg").html('Input Title');
                return false;
            } else {
                $("#add_supervision_title_msg").html('');
            }

            if (add_supervision_institute == "") {
                $("#add_supervision_institute_msg").html('Input Institute Name');
                return false;
            } else {
                $("#add_supervision_institute_msg").html('');
            }

            if (add_supervision_date_supervised == "") {
                $("#add_supervision_date_supervised_msg").html('Select supervised date');
                return false;
            } else {
                $("#add_supervision_date_supervised_msg").html('');
            }

            if (add_supervision_type == "") {
                $("#add_supervision_type_msg").html('Input Type');
                return false;
            } else {
                $("#add_supervision_type_msg").html('');
            }


            $('#add_supervision_submit').prop('disabled', true);

            $.ajax({
                url: "{{ route('add_emp_supervision') }}",
                type: "POST",
                data: {
                    _token: _token,
                    add_supervision_title: add_supervision_title,
                    add_supervision_institute: add_supervision_institute,
                    add_supervision_date_supervised: add_supervision_date_supervised,
                    add_supervision_type: add_supervision_type,
                    add_supervision_emp_id: add_supervision_emp_id
                },
                success: function (data) {
                    $("#otherSupervision").html(data);

                    $("#add_supervision_title").val('');
                    $("#add_supervision_institute").val('');
                    $("#add_supervision_date_supervised").val('');
                    $("#add_supervision_type").val('');

                    $('#add_supervision_submit').prop('disabled', false);
                }
            });

        });
        //Add Supervision Ends


        //Add Activity
        $("#add_activity_submit").click(function () {

            var add_activity_emp_id = $("#add_activity_emp_id").val();
            var add_activity_title = $("#add_activity_title").val();
            var add_activity_institute = $("#add_activity_institute").val();
            var add_activity_start_date = $("#add_activity_start_date").val();
            var add_activity_end_date = $("#add_activity_end_date").val();


            var _token = $('meta[name="csrf-token"]').attr('content');


            if (add_activity_title == "") {
                $("#add_activity_title_msg").html('Input Title');
                return false;
            } else {
                $("#add_activity_title_msg").html('');
            }

            if (add_activity_institute == "") {
                $("#add_activity_institute_msg").html('Input Institute Name');
                return false;
            } else {
                $("#add_activity_institute_msg").html('');
            }

            if (add_activity_start_date == "") {
                $("#add_activity_start_date_msg").html('Select Start date');
                return false;
            } else {
                $("#add_activity_start_date_msg").html('');
            }

            $('#add_activity_submit').prop('disabled', true);

            $.ajax({
                url: "{{ route('add_emp_activity') }}",
                type: "POST",
                data: {
                    _token: _token,
                    add_activity_title: add_activity_title,
                    add_activity_institute: add_activity_institute,
                    add_activity_start_date: add_activity_start_date,
                    add_activity_end_date: add_activity_end_date,
                    add_activity_emp_id: add_activity_emp_id
                },
                success: function (data) {
                    $("#otherActivity").html(data);

                    $("#add_activity_title").val('');
                    $("#add_activity_institute").val('');
                    $("#add_activity_start_date").val('');
                    $("#add_activity_end_date").val('');

                    $('#add_activity_submit').prop('disabled', false);
                }
            });

        });
        //Add Activity Ends


        //Add Interest
        $("#add_interest_submit").click(function () {

            var add_interest_emp_id = $("#add_interest_emp_id").val();
            var add_interest_para = $("#add_interest_para").val();

            var _token = $('meta[name="csrf-token"]').attr('content');

            if (add_interest_para == "") {
                $("#add_interest_para_msg").html('Input Para');
                return false;
            } else {
                $("#add_interest_para_msg").html('');
            }


            $('#add_interest_submit').prop('disabled', true);

            $.ajax({
                url: "{{ route('add_emp_interest') }}",
                type: "POST",
                data: {
                    _token: _token,
                    add_interest_emp_id: add_interest_emp_id,
                    add_interest_para: add_interest_para
                },
                success: function (data) {

                    if (data != 'No Data') {
                        $("#otherInterest").html(data);

                        $("#add_interest_para").val('');

                        $('#add_interest_submit').prop('disabled', false);
                    } else {
                        $("#add_interest_para_msg").html('You are allowed to post only one interest');
                    }

                }
            });

        });
        //Add Interest Ends


        //Add Rgc
        $("#add_rgc_submit").click(function () {

            var add_rgc_emp_id = $("#add_rgc_emp_id").val();
            var add_rgc_title = $("#add_rgc_title").val();
            var add_rgc_institute = $("#add_rgc_institute").val();
            var add_rgc_start_date = $("#add_rgc_start_date").val();
            var add_rgc_amount_awarded = $("#add_rgc_amount_awarded").val();


            var _token = $('meta[name="csrf-token"]').attr('content');


            if (add_rgc_title == "") {
                $("#add_rgc_title_msg").html('Input Title');
                return false;
            } else {
                $("#add_rgc_title_msg").html('');
            }

            if (add_rgc_institute == "") {
                $("#add_rgc_institute_msg").html('Input Institute Name');
                return false;
            } else {
                $("#add_rgc_institute_msg").html('');
            }

            if (add_rgc_start_date == "") {
                $("#add_rgc_start_date_msg").html('Select Start date');
                return false;
            } else {
                $("#add_rgc_start_date_msg").html('');
            }

            if (add_rgc_amount_awarded == "") {
                $("#add_rgc_amount_awarded_msg").html('Select Start date');
                return false;
            } else {
                $("#add_rgc_amount_awarded_msg").html('');
            }

            $('#add_rgc_submit').prop('disabled', true);

            $.ajax({
                url: "{{ route('add_emp_rgc') }}",
                type: "POST",
                data: {
                    _token: _token,
                    add_rgc_title: add_rgc_title,
                    add_rgc_institute: add_rgc_institute,
                    add_rgc_start_date: add_rgc_start_date,
                    add_rgc_amount_awarded: add_rgc_amount_awarded,
                    add_rgc_emp_id: add_rgc_emp_id
                },
                success: function (data) {
                    $("#otherRgc").html(data);

                    $("#add_rgc_title").val('');
                    $("#add_rgc_institute").val('');
                    $("#add_rgc_start_date").val('');
                    $("#add_rgc_amount_awarded").val('');

                    $('#add_rgc_submit').prop('disabled', false);
                }
            });

        });
        //Add Rgc Ends


        //Add Creative Accomplishments
        $("#add_accomplishments_submit").click(function () {

            var add_accomplishments_emp_id = $("#add_accomplishments_emp_id").val();
            var add_accomplishments_title = $("#add_accomplishments_title").val();
            var add_accomplishments_institute = $("#add_accomplishments_institute").val();
            var add_accomplishments_date = $("#add_accomplishments_date").val();

            var _token = $('meta[name="csrf-token"]').attr('content');


            if (add_accomplishments_title == "") {
                $("#add_accomplishments_title_msg").html('Input Title');
                return false;
            } else {
                $("#add_accomplishments_title_msg").html('');
            }

            if (add_accomplishments_institute == "") {
                $("#add_accomplishments_institute_msg").html('Input Institute Name');
                return false;
            } else {
                $("#add_accomplishments_institute_msg").html('');
            }

            if (add_rgc_start_date == "") {
                $("#add_rgc_start_date_msg").html('Select Start date');
                return false;
            } else {
                $("#add_rgc_start_date_msg").html('');
            }

            if (add_accomplishments_date == "") {
                $("#add_accomplishments_date_msg").html('Select Accomplishment date');
                return false;
            } else {
                $("#add_accomplishments_date_msg").html('');
            }

            $('#add_accomplishments_submit').prop('disabled', true);

            $.ajax({
                url: "{{ route('add_emp_accomplishment') }}",
                type: "POST",
                data: {
                    _token: _token,
                    add_accomplishments_title: add_accomplishments_title,
                    add_accomplishments_institute: add_accomplishments_institute,
                    add_accomplishments_date: add_accomplishments_date,
                    add_accomplishments_emp_id: add_accomplishments_emp_id
                },
                success: function (data) {
                    $("#otherAccomplishments").html(data);

                    $("#add_accomplishments_title").val('');
                    $("#add_accomplishments_institute").val('');
                    $("#add_accomplishments_date").val('');

                    $('#add_accomplishments_submit').prop('disabled', false);
                }
            });

        });
        //Add Creative Accomplishments Ends


        //Add Presentations
        $("#add_presentation_submit").click(function () {

            var add_presentation_emp_id = $("#add_presentation_emp_id").val();
            var add_presentation_title = $("#add_presentation_title").val();
            var add_presentation_institute = $("#add_presentation_institute").val();
            var add_presentation_date = $("#add_presentation_date").val();

            var _token = $('meta[name="csrf-token"]').attr('content');


            if (add_presentation_title == "") {
                $("#add_presentation_title_msg").html('Input Title');
                return false;
            } else {
                $("#add_presentation_title_msg").html('');
            }

            if (add_presentation_institute == "") {
                $("#add_presentation_institute_msg").html('Input Institute Name');
                return false;
            } else {
                $("#add_presentation_institute_msg").html('');
            }

            if (add_presentation_date == "") {
                $("#add_presentation_date_msg").html('Select Start date');
                return false;
            } else {
                $("#add_presentation_date_msg").html('');
            }


            $('#add_presentation_submit').prop('disabled', true);

            $.ajax({
                url: "{{ route('add_emp_presentation') }}",
                type: "POST",
                data: {
                    _token: _token,
                    add_presentation_title: add_presentation_title,
                    add_presentation_institute: add_presentation_institute,
                    add_presentation_date: add_presentation_date,
                    add_presentation_emp_id: add_presentation_emp_id
                },
                success: function (data) {
                    $("#otherPresentation").html(data);

                    $("#add_presentation_title").val('');
                    $("#add_presentation_institute").val('');
                    $("#add_presentation_date").val('');

                    $('#add_presentation_submit').prop('disabled', false);
                }
            });

        });
        //Add Presentations Ends


        //Add Employee Constant Allowance
        $("#add_emp_constant_btn").click(function () {

            var add_emp_constant_date = $("#add_emp_constant_date").val();
            var add_emp_constant_allowance = $("#add_emp_constant_allowance").val();
            var add_emp_constant_amount = $("#add_emp_constant_amount").val();
            var add_emp_award_emp_id = $("#add_emp_award_emp_id").val();


            var _token = $('meta[name="csrf-token"]').attr('content');


            if (add_emp_constant_date == "") {
                $("#add_emp_constant_date_msg").html('Choose Date');
                return false;
            } else {
                $("#add_emp_constant_date_msg").html('');
            }

            if (add_emp_constant_allowance == "") {
                $("#add_emp_constant_allowance_msg").html('Choose Allowance Type');
                return false;
            } else {
                $("#add_emp_constant_allowance_msg").html('');
            }

            if (add_emp_constant_amount == "") {
                $("#add_emp_constant_amount_msg").html('Input amount');
                return false;
            } else {
                $("#add_emp_constant_amount_msg").html('');
            }


            $('#add_emp_constant_btn').prop('disabled', true);

            $.ajax({
                url: "{{ route('add_emp_allowance') }}",
                type: "POST",
                data: {
                    _token: _token,
                    add_emp_award_emp_id: add_emp_award_emp_id,
                    add_emp_constant_date: add_emp_constant_date,
                    add_emp_constant_allowance: add_emp_constant_allowance,
                    add_emp_constant_amount: add_emp_constant_amount
                },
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
        $("#add_emp_dependent_submit").click(function () {

            var add_emp_dependent_emp_id = $("#add_emp_dependent_emp_id").val();
            var add_emp_dependent_name = $("#add_emp_dependent_name").val();
            var add_emp_dependent_dob = $("#add_emp_dependent_dob").val();
            var add_emp_dependent_gender = $("#add_emp_dependent_gender").val();
            var add_emp_dependent_relation = $("#add_emp_dependent_relation").val();


            var _token = $('meta[name="csrf-token"]').attr('content');


            if (add_emp_dependent_name == "") {
                $("#add_emp_dependent_name_msg").html('Input Dependent Name');
                return false;
            } else {
                $("#add_emp_dependent_name_msg").html('');
            }

            if (add_emp_dependent_dob == "") {
                $("#add_emp_dependent_dob_msg").html('Choose Dependent Date of Birth');
                return false;
            } else {
                $("#add_emp_dependent_dob_msg").html('');
            }

            if (add_emp_dependent_gender == "") {
                $("#add_emp_dependent_gender_msg").html('Choose Dependent Gender');
                return false;
            } else {
                $("#add_emp_dependent_gender_msg").html('');
            }

            if (add_emp_dependent_relation == "") {
                $("#add_emp_dependent_relation_msg").html('Input Relation with Dependent');
                return false;
            } else {
                $("#add_emp_dependent_relation_msg").html('');
            }

            $('#add_emp_dependent_submit').prop('disabled', true);

            $.ajax({
                url: "{{ route('add_emp_dependent') }}",
                type: "POST",
                data: {
                    _token: _token,
                    add_emp_dependent_emp_id: add_emp_dependent_emp_id,
                    add_emp_dependent_name: add_emp_dependent_name,
                    add_emp_dependent_dob: add_emp_dependent_dob,
                    add_emp_dependent_gender: add_emp_dependent_gender,
                    add_emp_dependent_relation: add_emp_dependent_relation
                },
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
        $("#add_emp_dose_submit").click(function () {

            var add_emp_dose_emp_id = $("#add_emp_dose_emp_id").val();
            var add_emp_dose = $("#add_emp_dose").val();
            var add_emp_dose_name = $("#add_emp_dose_name").val();
            var add_emp_dose_date = $("#add_emp_dose_date").val();

            var _token = $('meta[name="csrf-token"]').attr('content');


            if (add_emp_dose == "") {
                $("#add_emp_dose_msg").html('Choose Dose Number');
                return false;
            } else {
                $("#add_emp_dose_msg").html('');
            }

            if (add_emp_dose_name == "") {
                $("#add_emp_dose_name_msg").html('Input Dose Name');
                return false;
            } else {
                $("#add_emp_dose_name_msg").html('');
            }

            if (add_emp_dose_date == "") {
                $("#add_emp_dose_date_msg").html('Input Vaccination Date');
                return false;
            } else {
                $("#add_emp_dose_date_msg").html('');
            }

            $('#add_emp_dose_submit').prop('disabled', true);

            $.ajax({
                url: "{{ route('add_emp_vaccine') }}",
                type: "POST",
                data: {
                    _token: _token,
                    add_emp_dose_emp_id: add_emp_dose_emp_id,
                    add_emp_dose: add_emp_dose,
                    add_emp_dose_name: add_emp_dose_name,
                    add_emp_dose_date: add_emp_dose_date
                },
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

        $("#showAllowanceTable").click(function () {
            $("#allowanceTable").show();
        });

        $("#showDeductionTable").click(function () {
            $("#DeductionTable").show();
        });

        $("#searchBtn").click(function () {
            var searchInput = $("#search").val();

            if (searchInput.length > 2) {
                $("#searchEmpForm").submit();
            } else {
                $("#searchError").html('Type minimum 3 characters.');
            }
        });

        $("#faculty").change(function () {
            var faculty_id = $("#faculty").val();
            var _token = $('meta[name="csrf-token"]').attr('content');

            $.ajax({
                url: "{{ route('get_emp_institute') }}",
                type: "POST",
                data: {
                    _token: _token,
                    faculty_id: faculty_id
                },
                success: function (data) {
                    $("#institute_id").html(data[0]);
                    $("#department").html(data[1]);
                }
            });
        });


        $("#province").change(function () {
            var province_id = $("#province").val();
            var _token = $('meta[name="csrf-token"]').attr('content');

            $.ajax({
                url: "{{ route('get_emp_city') }}",
                type: "POST",
                data: {
                    _token: _token,
                    province_id: province_id
                },
                success: function (data) {
                    $("#city").html(data);
                }
            });
        });



        $("#add_emp_desig_faculty").change(function () {
            var faculty_id = $("#add_emp_desig_faculty").val();
            var _token = $('meta[name="csrf-token"]').attr('content');

            $.ajax({
                url: "{{ route('get_emp_institute') }}",
                type: "POST",
                data: {
                    _token: _token,
                    faculty_id: faculty_id
                },
                success: function (data) {
                    //$("#institute_id").html(data[0]);
                    $("#add_emp_desig_department").html(data[1]);
                }
            });
        });


        $("#update_emp_desig_faculty").change(function () {
            var faculty_id = $("#update_emp_desig_faculty").val();
            var _token = $('meta[name="csrf-token"]').attr('content');

            $.ajax({
                url: "{{ route('get_emp_institute') }}",
                type: "POST",
                data: {
                    _token: _token,
                    faculty_id: faculty_id
                },
                success: function (data) {
                    //$("#institute_id").html(data[0]);
                    $("#update_emp_desig_department").html(data[1]);
                }
            });
        });


        function editOtherDesig(recId, designationId) {

            var desig_0 = $("#desig_" + recId).text();
            var dt_0 = $("#dt_" + recId).text();
            var p_0 = $("#p_" + recId).text();
            var f_0 = $("#f_" + recId).text();
            var dn_0 = $("#dn_" + recId).text();
            var jd_0 = $("#jd_" + recId).text();
            var lwd_0 = $("#lwd_" + recId).text();
            var ps_0 = $("#ps_" + recId).text();
            var is_0 = $("#is_" + recId).text();
            var cs_0 = $("#cs_" + recId).text();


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
                "19", "20", "21", "22", "23", "24", "25", "26", "27", "28", "29", "30", "31"][mydate.getDate() - 1];
            var str = mydate.getFullYear() + '-' + month + '-' + date;


            //var add_emp_desig_join_date = document.getElementById("add_emp_desig_join_date").value = "2022-12-23";
            var update_emp_desig_join_date = document.getElementById("update_emp_desig_join_date").value = str;
            var update_emp_desig_last_date = $("#update_emp_desig_last_date").val(lwd_0);
            var update_emp_desig_payscale = $("#update_emp_desig_payscale").val(ps_0);
            var update_emp_desig_initial_status = $("#update_emp_desig_initial_status ").val(is_0);
            var update_emp_desig_current_status = $("#update_emp_desig_current_status").val(cs_0);


            var update_designation_type = $("#update_designation_type").val(dt_0);
            var update_desig = $('#update_desig').val(desig_0);
            var update_emp_desig_project = $('#update_emp_desig_project').val(p_0);
            var update_emp_desig_faculty = $('#update_emp_desig_faculty').val(f_0);
            var update_emp_desig_department = $('#update_emp_desig_department').val(dn_0);

        }


        function editMembership(recId, membershipId) {

            var mTitle = $("#mTitle_" + recId).text();
            var mInstitute = $("#mInstitute_" + recId).text();
            var mDawarded = $("#mDawarded_" + recId).text();
            var mValid = $("#mValid_" + recId).text();

            $("#membership_00").hide();
            $("#membership_form_1").show();

            $("#membership_form_1").attr('data-membership-id', membershipId);

            var mydate = new Date(mDawarded);
            var month = ["01", "02", "03", "04", "05", "06",
                "07", "08", "09", "10", "11", "12"][mydate.getMonth()];
            var date = ["01", "02", "03", "04", "05", "06",
                "07", "08", "09", "10", "11", "12", "13", "14", "15", "16", "17", "18",
                "19", "20", "21", "22", "23", "24", "25", "26", "27", "28", "29", "30", "31"][mydate.getDate() - 1];
            var str = mydate.getFullYear() + '-' + month + '-' + date;


            //Valid Till
            var mydateValid = new Date(mValid);
            var monthValid = ["01", "02", "03", "04", "05", "06",
                "07", "08", "09", "10", "11", "12"][mydateValid.getMonth()];
            var dateValid = ["01", "02", "03", "04", "05", "06",
                "07", "08", "09", "10", "11", "12", "13", "14", "15", "16", "17", "18",
                "19", "20", "21", "22", "23", "24", "25", "26", "27", "28", "29", "30", "31"][mydateValid.getDate() - 1];
            var strValid = mydateValid.getFullYear() + '-' + monthValid + '-' + dateValid;


            //var add_emp_desig_join_date = document.getElementById("add_emp_desig_join_date").value = "2022-12-23";
            var update_mDawarded = document.getElementById("update_mDawarded").value = str;
            var update_mValid = $("#update_mValid").val(strValid);
            var update_mInstitute = $("#update_mInstitute").val(mInstitute);
            var update_mTitle = $("#update_mTitle").val(mTitle);

        }


        //Update Membership
        $("#update_mSubmit").click(function () {

            var update_mTitle = $("#update_mTitle").val();
            var update_mInstitute = $("#update_mInstitute").val();
            var update_mDawarded = $("#update_mDawarded").val();
            var update_mValid = $("#update_mValid").val();
            var add_memberships_emp_id = $("#add_memberships_emp_id").val();

            var ddi = $("#membership_form_1").attr('data-membership-id');

            var _token = $('meta[name="csrf-token"]').attr('content');


            $('#update_mSubmit').prop('disabled', true);

            $.ajax({
                url: "{{ route('update_emp_membership') }}",
                type: "POST",
                data: {
                    _token: _token,
                    update_mTitle: update_mTitle,
                    update_mInstitute: update_mInstitute,
                    update_mDawarded: update_mDawarded,
                    update_mValid: update_mValid,
                    add_memberships_emp_id: add_memberships_emp_id,
                    ddi: ddi
                },
                success: function (data) {
                    $("#otherMembership").html(data);

                    $('#update_mSubmit').prop('disabled', false);

                    $("#membership_00").show();
                    $("#membership_form_1").hide();

                }
            });

        });
        //Update Membership Ends


        //Update Employee Designation
        $("#update_emp_desig_submit").click(function () {

            var update_emp_desig_last_date = $("#update_emp_desig_last_date").val();
            var update_emp_desig_initial_status = $("#update_emp_desig_initial_status").val();
            var update_emp_desig_current_status = $("#update_emp_desig_current_status").val();
            var add_emp_desig_emp_id = $("#add_emp_desig_emp_id").val();
            var update_designation_type = $("#update_designation_type").val();
            var update_desig = $("#update_desig").val();
            var update_emp_desig_project = $("#update_emp_desig_project").val();
            var update_emp_desig_faculty = $("#update_emp_desig_faculty").val();
            var update_emp_desig_department = $("#update_emp_desig_department").val();
            var update_emp_desig_join_date = $("#update_emp_desig_join_date").val();
            var update_emp_desig_payscale = $("#update_emp_desig_payscale").val();

            var ddi = $("#desig_form_1").attr('data-designation-id');

            var _token = $('meta[name="csrf-token"]').attr('content');


            $('#update_emp_desig_submit').prop('disabled', true);

            $.ajax({
                url: "{{ route('update_emp_desig') }}",
                type: "POST",
                data: {
                    _token: _token,
                    update_emp_desig_last_date: update_emp_desig_last_date,
                    update_emp_desig_initial_status: update_emp_desig_initial_status,
                    update_emp_desig_current_status: update_emp_desig_current_status,
                    add_emp_desig_emp_id: add_emp_desig_emp_id,
                    update_designation_type: update_designation_type,
                    update_desig: update_desig,
                    update_emp_desig_project: update_emp_desig_project,
                    update_emp_desig_faculty: update_emp_desig_faculty,
                    update_emp_desig_department: update_emp_desig_department,
                    update_emp_desig_join_date: update_emp_desig_join_date,
                    update_emp_desig_payscale: update_emp_desig_payscale,
                    ddi: ddi
                },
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


        function editSupervision(recId, supervisionId) {

            var sTitle = $("#sTitle_" + recId).text();
            var sInstitute = $("#sInstitute_" + recId).text();
            var sDsupervised = $("#sDsupervised_" + recId).text();
            var sStype = $("#sStype_" + recId).text();

            $("#supervision_00").hide();
            $("#supervision_form_1").show();

            $("#supervision_form_1").attr('data-supervision-id', supervisionId);

            var mydate = new Date(sDsupervised);
            var month = ["01", "02", "03", "04", "05", "06",
                "07", "08", "09", "10", "11", "12"][mydate.getMonth()];
            var date = ["01", "02", "03", "04", "05", "06",
                "07", "08", "09", "10", "11", "12", "13", "14", "15", "16", "17", "18",
                "19", "20", "21", "22", "23", "24", "25", "26", "27", "28", "29", "30", "31"][mydate.getDate() - 1];
            var str = mydate.getFullYear() + '-' + month + '-' + date;


            //var add_emp_desig_join_date = document.getElementById("add_emp_desig_join_date").value = "2022-12-23";
            var update_sDsupervised = document.getElementById("update_sDsupervised").value = str;
            var update_sStype = $("#update_sStype").val(sStype);
            var update_sInstitute = $("#update_sInstitute").val(sInstitute);
            var update_sTitle = $("#update_sTitle").val(sTitle);

        }


        //Update Supervision
        $("#update_sSubmit").click(function () {

            var update_sTitle = $("#update_sTitle").val();
            var update_sInstitute = $("#update_sInstitute").val();
            var update_sDsupervised = $("#update_sDsupervised").val();
            var update_sStype = $("#update_sStype").val();
            var add_supervision_emp_id = $("#add_supervision_emp_id").val();

            var ddi = $("#supervision_form_1").attr('data-supervision-id');

            var _token = $('meta[name="csrf-token"]').attr('content');


            $('#update_sSubmit').prop('disabled', true);

            $.ajax({
                url: "{{ route('update_emp_supervision') }}",
                type: "POST",
                data: {
                    _token: _token,
                    update_sTitle: update_sTitle,
                    update_sInstitute: update_sInstitute,
                    update_sDsupervised: update_sDsupervised,
                    update_sStype: update_sStype,
                    add_supervision_emp_id: add_supervision_emp_id,
                    ddi: ddi
                },
                success: function (data) {
                    $("#otherSupervision").html(data);

                    $('#update_sSubmit').prop('disabled', false);

                    $("#supervision_00").show();
                    $("#supervision_form_1").hide();

                }
            });

        });

        //Update Supervision Ends


        function editActivity(recId, activityId) {

            var aTitle = $("#aTitle_" + recId).text();
            var aInstitute = $("#aInstitute_" + recId).text();
            var aSdate = $("#aSdate_" + recId).text();
            var aEdate = $("#aEdate_" + recId).text();

            $("#activity_00").hide();
            $("#activity_form_1").show();

            $("#activity_form_1").attr('data-activity-id', activityId);

            var mydate = new Date(aSdate);
            var month = ["01", "02", "03", "04", "05", "06",
                "07", "08", "09", "10", "11", "12"][mydate.getMonth()];
            var date = ["01", "02", "03", "04", "05", "06",
                "07", "08", "09", "10", "11", "12", "13", "14", "15", "16", "17", "18",
                "19", "20", "21", "22", "23", "24", "25", "26", "27", "28", "29", "30", "31"][mydate.getDate() - 1];
            var str = mydate.getFullYear() + '-' + month + '-' + date;


            var myEdate = new Date(aEdate);
            var Emonth = ["01", "02", "03", "04", "05", "06",
                "07", "08", "09", "10", "11", "12"][myEdate.getMonth()];
            var Edate = ["01", "02", "03", "04", "05", "06",
                "07", "08", "09", "10", "11", "12", "13", "14", "15", "16", "17", "18",
                "19", "20", "21", "22", "23", "24", "25", "26", "27", "28", "29", "30", "31"][myEdate.getDate() - 1];
            var Estr = myEdate.getFullYear() + '-' + Emonth + '-' + Edate;


            //var add_emp_desig_join_date = document.getElementById("add_emp_desig_join_date").value = "2022-12-23";
            var update_aSdate = document.getElementById("update_aSdate").value = str;
            var update_aEdate = document.getElementById("update_aEdate").value = Estr;
            var update_aInstitute = $("#update_aInstitute").val(aInstitute);
            var update_aTitle = $("#update_aTitle").val(aTitle);

        }


        //Update Activity
        $("#update_aSubmit").click(function () {

            var update_aTitle = $("#update_aTitle").val();
            var update_aInstitute = $("#update_aInstitute").val();
            var update_aSdate = $("#update_aSdate").val();
            var update_aEdate = $("#update_aEdate").val();
            var add_activity_emp_id = $("#add_activity_emp_id").val();

            var ddi = $("#activity_form_1").attr('data-activity-id');

            var _token = $('meta[name="csrf-token"]').attr('content');


            $('#update_aSubmit').prop('disabled', true);

            $.ajax({
                url: "{{ route('update_emp_activity') }}",
                type: "POST",
                data: {
                    _token: _token,
                    update_aTitle: update_aTitle,
                    update_aInstitute: update_aInstitute,
                    update_aSdate: update_aSdate,
                    update_aEdate: update_aEdate,
                    add_activity_emp_id: add_activity_emp_id,
                    ddi: ddi
                },
                success: function (data) {
                    $("#otherActivity").html(data);

                    $('#update_aSubmit').prop('disabled', false);

                    $("#activity_00").show();
                    $("#activity_form_1").hide();

                }
            });

        });

        //Update Activity Ends


        function editInterest(recId, interestId) {

            var iPara = $("#iPara_" + recId).text();

            $("#interest_00").hide();
            $("#interest_form_1").show();

            $("#interest_form_1").attr('data-interest-id', interestId);

            var update_iPara = $("#update_iPara").val(iPara);

        }


        //Update Interest
        $("#update_iSubmit").click(function () {

            var update_iPara = $("#update_iPara").val();
            var add_interest_emp_id = $("#add_interest_emp_id").val();

            var ddi = $("#interest_form_1").attr('data-interest-id');

            var _token = $('meta[name="csrf-token"]').attr('content');


            $('#update_iSubmit').prop('disabled', true);

            $.ajax({
                url: "{{ route('update_emp_interest') }}",
                type: "POST",
                data: {
                    _token: _token,
                    update_iPara: update_iPara,
                    add_interest_emp_id: add_interest_emp_id,
                    ddi: ddi
                },
                success: function (data) {
                    $("#otherInterest").html(data);

                    $('#update_iSubmit').prop('disabled', false);

                    $("#interest_00").show();
                    $("#interest_form_1").hide();

                }
            });

        });

        //Update Interest Ends


        function editRgc(recId, rgcId) {

            var rgcTitle = $("#rgcTitle_" + recId).text();
            var rgcInstitute = $("#rgcInstitute_" + recId).text();
            var rgcSdate = $("#rgcSdate_" + recId).text();
            var rgcAawarded = $("#rgcAawarded_" + recId).text();

            $("#rgc_00").hide();
            $("#rgc_form_1").show();

            $("#rgc_form_1").attr('data-rgc-id', rgcId);

            var mydate = new Date(rgcSdate);
            var month = ["01", "02", "03", "04", "05", "06",
                "07", "08", "09", "10", "11", "12"][mydate.getMonth()];
            var date = ["01", "02", "03", "04", "05", "06",
                "07", "08", "09", "10", "11", "12", "13", "14", "15", "16", "17", "18",
                "19", "20", "21", "22", "23", "24", "25", "26", "27", "28", "29", "30", "31"][mydate.getDate() - 1];
            var str = mydate.getFullYear() + '-' + month + '-' + date;


            //var add_emp_desig_join_date = document.getElementById("add_emp_desig_join_date").value = "2022-12-23";
            var update_rgcSdate = document.getElementById("update_rgcSdate").value = str;
            var update_rgcAawarded = $("#update_rgcAawarded").val(rgcAawarded);
            var update_rgcInstitute = $("#update_rgcInstitute").val(rgcInstitute);
            var update_rgcTitle = $("#update_rgcTitle").val(rgcTitle);

        }


        //Update Rgc
        $("#update_rgcSubmit").click(function () {

            var update_rgcTitle = $("#update_rgcTitle").val();
            var update_rgcInstitute = $("#update_rgcInstitute").val();
            var update_rgcSdate = $("#update_rgcSdate").val();
            var update_rgcAawarded = $("#update_rgcAawarded").val();
            var add_rgc_emp_id = $("#add_rgc_emp_id").val();

            var ddi = $("#rgc_form_1").attr('data-rgc-id');

            var _token = $('meta[name="csrf-token"]').attr('content');


            $('#update_rgcSubmit').prop('disabled', true);

            $.ajax({
                url: "{{ route('update_emp_rgc') }}",
                type: "POST",
                data: {
                    _token: _token,
                    update_rgcTitle: update_rgcTitle,
                    update_rgcInstitute: update_rgcInstitute,
                    update_rgcSdate: update_rgcSdate,
                    update_rgcAawarded: update_rgcAawarded,
                    add_rgc_emp_id: add_rgc_emp_id,
                    ddi: ddi
                },
                success: function (data) {
                    $("#otherRgc").html(data);

                    $('#update_rgcSubmit').prop('disabled', false);

                    $("#rgc_00").show();
                    $("#rgc_form_1").hide();

                }
            });

        });

        //Update Rgc Ends


        function editAccomplishments(recId, accId) {

            var accomplishmentsTitle = $("#accomplishmentsTitle_" + recId).text();
            var accomplishmentsInstitute = $("#accomplishmentsInstitute_" + recId).text();
            var accomplishmentsDate = $("#accomplishmentsDate_" + recId).text();

            $("#accomplishments_00").hide();
            $("#accomplishments_form_1").show();

            $("#accomplishments_form_1").attr('data-accomplishments-id', accId);

            var mydate = new Date(accomplishmentsDate);
            var month = ["01", "02", "03", "04", "05", "06",
                "07", "08", "09", "10", "11", "12"][mydate.getMonth()];
            var date = ["01", "02", "03", "04", "05", "06",
                "07", "08", "09", "10", "11", "12", "13", "14", "15", "16", "17", "18",
                "19", "20", "21", "22", "23", "24", "25", "26", "27", "28", "29", "30", "31"][mydate.getDate() - 1];
            var str = mydate.getFullYear() + '-' + month + '-' + date;


            //var add_emp_desig_join_date = document.getElementById("add_emp_desig_join_date").value = "2022-12-23";
            var update_accomplishmentsDate = document.getElementById("update_accomplishmentsDate").value = str;
            var update_accomplishmentsInstitute = $("#update_accomplishmentsInstitute").val(accomplishmentsInstitute);
            var update_accomplishmentsTitle = $("#update_accomplishmentsTitle").val(accomplishmentsTitle);

        }


        //Update Creative Accomplishments
        $("#update_accomplishmentsSubmit").click(function () {

            var update_accomplishmentsTitle = $("#update_accomplishmentsTitle").val();
            var update_accomplishmentsInstitute = $("#update_accomplishmentsInstitute").val();
            var update_accomplishmentsDate = $("#update_accomplishmentsDate").val();
            var add_accomplishments_emp_id = $("#add_accomplishments_emp_id").val();

            var ddi = $("#accomplishments_form_1").attr('data-accomplishments-id');

            var _token = $('meta[name="csrf-token"]').attr('content');


            $('#update_accomplishmentsSubmit').prop('disabled', true);

            $.ajax({
                url: "{{ route('update_emp_accomplishment') }}",
                type: "POST",
                data: {
                    _token: _token,
                    update_accomplishmentsTitle: update_accomplishmentsTitle,
                    update_accomplishmentsInstitute: update_accomplishmentsInstitute,
                    update_accomplishmentsDate: update_accomplishmentsDate,
                    add_accomplishments_emp_id: add_accomplishments_emp_id,
                    ddi: ddi
                },
                success: function (data) {
                    $("#otherAccomplishments").html(data);

                    $('#update_accomplishmentsSubmit').prop('disabled', false);

                    $("#accomplishments_00").show();
                    $("#accomplishments_form_1").hide();

                }
            });

        });

        //Update Creative Accomplishments Ends


        function editPresentation(recId, presentationId) {

            var presentationTitle = $("#presentationTitle_" + recId).text();
            var presentationInstitute = $("#presentationInstitute_" + recId).text();
            var presentationDate = $("#presentationDate_" + recId).text();

            $("#presentation_00").hide();
            $("#presentation_form_1").show();

            $("#presentation_form_1").attr('data-presentation-id', presentationId);

            var mydate = new Date(presentationDate);
            var month = ["01", "02", "03", "04", "05", "06",
                "07", "08", "09", "10", "11", "12"][mydate.getMonth()];
            var date = ["01", "02", "03", "04", "05", "06",
                "07", "08", "09", "10", "11", "12", "13", "14", "15", "16", "17", "18",
                "19", "20", "21", "22", "23", "24", "25", "26", "27", "28", "29", "30", "31"][mydate.getDate() - 1];
            var str = mydate.getFullYear() + '-' + month + '-' + date;


            //var add_emp_desig_join_date = document.getElementById("add_emp_desig_join_date").value = "2022-12-23";
            var update_presentationDate = document.getElementById("update_presentationDate").value = str;
            var update_presentationInstitute = $("#update_presentationInstitute").val(presentationInstitute);
            var update_presentationTitle = $("#update_presentationTitle").val(presentationTitle);

        }


        //Update Creative Accomplishments
        $("#update_presentationSubmit").click(function () {

            var update_presentationTitle = $("#update_presentationTitle").val();
            var update_presentationInstitute = $("#update_presentationInstitute").val();
            var update_presentationDate = $("#update_presentationDate").val();
            var add_presentation_emp_id = $("#add_presentation_emp_id").val();

            var ddi = $("#presentation_form_1").attr('data-presentation-id');

            var _token = $('meta[name="csrf-token"]').attr('content');


            $('#update_presentationSubmit').prop('disabled', true);

            $.ajax({
                url: "{{ route('update_emp_presentation') }}",
                type: "POST",
                data: {
                    _token: _token,
                    update_presentationTitle: update_presentationTitle,
                    update_presentationInstitute: update_presentationInstitute,
                    update_presentationDate: update_presentationDate,
                    add_presentation_emp_id: add_presentation_emp_id,
                    ddi: ddi
                },
                success: function (data) {
                    $("#otherPresentation").html(data);

                    $('#update_presentationSubmit').prop('disabled', false);

                    $("#presentation_00").show();
                    $("#presentation_form_1").hide();

                }
            });

        });
        //Update Creative Accomplishments Ends


        //Delete Constant Allowance
        function deleteAllowance(empId, aId) {
            var empId = empId;
            var aId = aId;
            var _token = $('meta[name="csrf-token"]').attr('content');

            $.ajax({
                url: "{{ route('delete-allowance') }}",
                type: "POST",
                data: {
                    _token: _token,
                    empId: empId,
                    aId: aId
                },
                success: function (data) {
                    alert('Allowance deleted successfully');
                }
            });
        }

        //Delete Constant Allowance


        //Add Deduction Allowance
        $("#add_emp_deduction_btn").click(function () {

            var add_emp_deduction = $("#add_emp_deduction").val();
            //var add_emp_deduction_amount = $("#add_emp_deduction_amount").val();
            var add_emp_deduction_amount = $("#sfded").text();
            var add_emp_deduction_per = $("#add_emp_deduction_per").val();
            var add_emp_award_emp_id = $("#add_emp_award_emp_id").val();

            var _token = $('meta[name="csrf-token"]').attr('content');

            $.ajax({
                url: "{{ route('add_emp_deduction') }}",
                type: "POST",
                data: {
                    _token: _token,
                    add_emp_award_emp_id: add_emp_award_emp_id,
                    add_emp_deduction: add_emp_deduction,
                    add_emp_deduction_amount: add_emp_deduction_amount,
                    add_emp_deduction_per: add_emp_deduction_per
                },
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
        function deleteDeduction(empId, dId) {
            var empId = empId;
            var dId = dId;
            var _token = $('meta[name="csrf-token"]').attr('content');

            $.ajax({
                url: "{{ route('delete-deduction') }}",
                type: "POST",
                data: {
                    _token: _token,
                    empId: empId,
                    dId: dId
                },
                success: function (data) {
                    alert('Deduction deleted successfully');
                }
            });
        }
        //Delete Deduction Allowance


        //Delete Other Designation
        function deleteOtherDesig(recId, desigId, empId) {
            var recId = recId;
            var desigId = desigId;
            var empId = empId;
            var _token = $('meta[name="csrf-token"]').attr('content');

            $.ajax({
                url: "{{ route('delete-other-designation') }}",
                type: "POST",
                data: {
                    _token: _token,
                    empId: empId,
                    desigId: desigId,
                    recId:recId
                },
                success: function (data) {
                    alert('Designation deleted successfully');
                }
            });
        }
        //Delete Other Designation



        function editVaccination(recId, doseName, rowId) {

            var dose_no = $("#dose_no_" + recId).text();
            var dose_name = $("#dose_name_" + recId).text();
            var dose_date = $("#dose_date_" + recId).text();

            $("#vd_create").hide();
            $("#vd_update").show();

            var mydate = new Date(dose_date);
            var month = ["01", "02", "03", "04", "05", "06",
                "07", "08", "09", "10", "11", "12"][mydate.getMonth()];
            var date = ["01", "02", "03", "04", "05", "06",
                "07", "08", "09", "10", "11", "12", "13", "14", "15", "16", "17", "18",
                "19", "20", "21", "22", "23", "24", "25", "26", "27", "28", "29", "30", "31"][mydate.getDate() - 1];
            var str = mydate.getFullYear() + '-' + month + '-' + date;


            //var add_emp_desig_join_date = document.getElementById("add_emp_desig_join_date").value = "2022-12-23";
            var update_emp_desig_join_date = document.getElementById("update_emp_dose_date").value = str;
            var update_emp_dose = $("#update_emp_dose").val(dose_no);
            var update_emp_dose_name = $("#update_emp_dose_name").val(dose_name);
            var update_emp_rowid = $("#update_emp_rowid").val(rowId);

        }


        //Update Employee Vaccine
        $("#update_emp_dose_submit").click(function () {

            var update_emp_dose = $("#update_emp_dose").val();
            var update_emp_dose_name = $("#update_emp_dose_name").val();
            var update_emp_dose_date = $("#update_emp_dose_date").val();
            var add_emp_dose_emp_id = $("#add_emp_dose_emp_id").val();
            var update_emp_rowid = $("#update_emp_rowid").val();

            var _token = $('meta[name="csrf-token"]').attr('content');

            //$('#update_emp_dose_submit').prop('disabled', true);

            $.ajax({
                url: "{{ route('update_emp_vaccine') }}",
                type: "POST",
                data: {
                    _token: _token,
                    update_emp_dose: update_emp_dose,
                    update_emp_dose_name: update_emp_dose_name,
                    update_emp_dose_date: update_emp_dose_date,
                    add_emp_dose_emp_id: add_emp_dose_emp_id,
                    update_emp_rowid:update_emp_rowid
                },
                success: function (data) {
                    $("#otherVaccine").html(data);

                    //$('#update_emp_dose_submit').prop('disabled', false);

                    $("#vd_create").show();
                    $("#vd_update").hide();

                }
            });

        });

        //Update Employee Vaccine Ends


        $('#add_profile_picture_submit').click(function(e) {
            e.preventDefault();

            const formData = new FormData();
            const imageFile = $('#image-file')[0].files[0];
            const empId = $("#add_profile_picture_emp_id").val();

            if (imageFile) {
                formData.append('image_file', imageFile);
                formData.append('emp_id', empId);

                // Get CSRF token from meta tag
                const csrfToken = $('meta[name="csrf-token"]').attr('content');

                $.ajax({
                    url: "{{ route('upload-emp-profile-image') }}", // Replace with your Laravel route
                    type: 'POST',
                    data: formData,
                    cache: false,
                    contentType: false,
                    processData: false,
                    headers: {
                        'X-CSRF-TOKEN': csrfToken // Include CSRF token in the request headers
                    },
                    success: function(response) {
                        //console.log(response);
                        // Handle successful upload (e.g., display success message, update preview)
                        alert('Image uploaded successfully!');
                    },
                    error: function(error) {
                        // Handle errors (e.g., display error message)
                        //console.error(error);
                        alert('Error uploading image!');
                    }
                });
            } else {
                alert('Please select an image to upload.');
            }
        });


        //Document upload
        $('#add_emp_document_submit').click(function(e) {
            e.preventDefault();

            $("#loadingIcon").show();


            const formData = new FormData();
            const imageFile = $('#add_emp_document_upload')[0].files[0];
            const empId = $("#add_emp_document_emp_id").val();

            if (imageFile) {
                formData.append('add_emp_document_upload', imageFile);
                formData.append('add_emp_document_emp_id', empId);

                // Get CSRF token from meta tag
                const csrfToken = $('meta[name="csrf-token"]').attr('content');

                $.ajax({
                    url: "{{ route('upload-emp-profile-document') }}", // Replace with your Laravel route
                    type: 'POST',
                    data: formData,
                    cache: false,
                    contentType: false,
                    processData: false,
                    headers: {
                        'X-CSRF-TOKEN': csrfToken // Include CSRF token in the request headers
                    },
                    success: function(response) {
                        //console.log(response);
                        // Handle successful upload (e.g., display success message, update preview)
                        $("#otherDocument").html(response.data);
                        $("#loadingIcon").hide();
                        alert('Document uploaded successfully!');
                    },
                    error: function(error) {
                        // Handle errors (e.g., display error message)
                        //console.error(error);
                        $("#loadingIcon").hide();
                        alert('Error uploading document!');
                    }
                });
            } else {
                alert('Please select document to upload.');
            }
        });
    </script>
@endsection
