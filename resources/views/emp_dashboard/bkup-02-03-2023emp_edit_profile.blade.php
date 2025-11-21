@extends('layout.main')
@section('title','Employee Registration')

@section('main')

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
        <div class="col-12">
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
        </div>
    </div>

    <div class="row">


        <div class="col-12">

            <div class="card">
                <div class="card-body" style="background: #ffdfd6;">
                    <h4 class="card-title">Search Employee</h4>

                    <form id="searchEmpForm" class="mt-4" method="post" action="{{route('search-emp')}}">
                        @csrf
                        <div class="form-group">
                            {{--                            <label for="exampleInputEmail1">Employee ID</label>--}}
                            <input type="text" class="form-control" id="search" name="search" placeholder="Employee ID or Name" required>
                            <small id="emailHelp" class="form-text text-muted">Search Employee by name or by ID</small>
                            <div id="searchError" class="alert-danger"></div>
                        </div>
                        <button id="searchBtn" type="button" class="btn btn-dark">Search</button>
                    </form>
                </div>
            </div>

        </div>


        <div class="col-md-12">

            <div class="card wizard-content">
                <div class="card-body" style="background: #bfffbf;">
                    <!-- <h4 class="card-title">Step wizard with validation</h4>
                    <h6 class="card-subtitle">You can us the validation like what we did</h6> -->
                    <form action="{{route('save-emp')}}" id="empForm" class="validation-wizard wizard-circle" method="post" enctype="multipart/form-data">
                        <!-- Step 1 -->
                        @csrf()
                        <h6>Personal Information</h6>
                        <section>
                            <div class="row">
                                <div class="col-md-1">
                                    <div class="form-group">
                                        <label for="wlastName2"> Emp ID : </label>
                                        <input type="text" class="form-control" id="" name="emp_id" readonly>
                                    </div>
                                </div>
                                <div class="col-md-1">
                                    <div class="form-group">
                                        <label for="wdate2">Machine ID : </label>
                                        <input type="text" class="form-control " id="" name="machine_id" readonly>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Name Title : <span class="danger">*</span> </label>
                                        <select class="custom-select form-control required" id="nameTitle" name="name_title">
                                            <option value="">--- Choose ---</option>
                                            @foreach ( $nTitle as $nt )
                                            <option value="{{ $nt->name_title_id }}">{{ $nt->name_title }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="wlastName2"> Employee Name : <span class="danger">*</span> </label>
                                        <input type="text" class="form-control required" minlength="1"  maxlength="40" id="" name="emp_name">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wlastName2" id="fatherName"> Father Name : <span class="danger">*</span> </label>
                                        <input type="text" class="form-control required" minlength="1"  maxlength="40" id="fatherName" name="fatherName">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wdate2">Date of Birth : <span class="danger">*</span> </label>
                                        <input type="date" name="dob" class="form-control required" id="wdate2">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wphoneNumber2">Employe NIC : <span class="danger">*</span> </label>
                                        <input type="text" name="emp_cnic" minlength="1"  maxlength="15" class="form-control required" id="">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wemailAddress2"> NIC Expiry Date : </label>
                                        <input type="date" required name="cnic_exp_date" class="form-control" id="wdate2">
                                    </div>
                                </div>
                                <div class="col-md-1">
                                    <div class="form-group">
                                        <label for="wlocation2">Religion : </label>
                                        <select class="custom-select form-control " required id="religion" name="religion">
                                            <option value="">--- Choose ---</option>
                                            <option value="Islam" selected>Islam</option>
                                            <option value="Hinduism">Hinduism</option>
                                            <option value="Christianity">Christianity</option>
                                            <option value="Sikhism">Sikhism</option>
                                            <option value="Buddhism">Buddhism</option>
                                            <option value="Ahmadi">Ahmadi</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-1">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Gender : </label>
                                        <select class="custom-select form-control " required id="" name="gender">
                                            <option value="">-Choose-</option>
                                            <option value="Male">Male</option>
                                            <option value="Female">Female</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-1">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Marital Status: </label>
                                        <select class="custom-select form-control " required id="" name="m_status">
                                            <option value="">-Choose-</option>
                                            <option value="Single">Single</option>
                                            <option value="Married">Married</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-1">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Blood Group ID : </label>
                                        <select class="custom-select form-control " id="" name="blood_group">
                                            <option value="">-Choose-</option>
                                            @foreach ( $bGroup as $bg )
                                                <option value="{{ $bg->blood_group_id }}">{{ $bg->blood_group }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-1">
                                    <div class="form-group">
                                        <label for="wdate2">Medical Plan : </label>
                                        <select class="custom-select form-control " required id="medical_policy" name="medical_policy">
                                            <option value="">-Choose-</option>
                                            <option value="Plan A">Plan A</option>
                                            <option value="Plan B">Plan B</option>
                                            <option value="Plan C">Plan C</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-1">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Type : </label>
                                        <select class="custom-select form-control " required id="" name="type">
                                            <option value="">-Choose-</option>

                                            <option value="Fulltime">Fulltime</option>
                                            <option value="Visiting">Visiting</option>

                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wdate2">Employee Cell No : <span class="danger">*</span> </label>
                                        <input type="number" class="form-control required" minlength="1" maxlength="11"  name="emp_cell_no" im-insert="true">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wdate2">House Phone No : </label>
                                        <input type="number" class="form-control " minlength="1" maxlength="11" id="" name="house_phone">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wdate2">Official Email : </label>
                                        <input type="email" class="form-control " id="" name="official_email">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wdate2">Personal Email : </label>
                                        <input type="email" class="form-control " id="" name="personal_email">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Appointment Date : </label>
                                        <input type="date" class="form-control" id="" required name="appointment_date">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Confirmation Date : </label>
                                        <input type="date" class="form-control" id=""  name="confirmation_date">
                                    </div>
                                </div>
                                {{--<div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Retirement Date : </label>
                                        <input type="date" class="form-control" id="" name="retirement_date">
                                    </div>
                                </div>--}}
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wdate2">Employee Status : </label>
                                        <select class="custom-select form-control " required id="" name="emp_status">
                                            <option value="">--- Choose ---</option>
                                            <option value="Active" selected>Active</option>
                                            <option value="Resign">Resign</option>
                                            <option value="Left">Left</option>
                                            <option value="Release">Release</option>
                                            <option value="Retire">Retire</option>
                                            <option value="Terminated">Terminated</option>
                                            <option value="Death">Death</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wdate2">Working Status : </label>
                                        <select class="custom-select form-control "  id="" name="working_status">
                                            <option value="">-Choose-</option>
                                            <option value="Working" selected>Working</option>
                                            <option value="Not Working">Not Working</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Category : </label>
                                        <select class="custom-select form-control " required id="" name="category">
                                            <option value="">--- Choose ---</option>
                                            @foreach( $category as $cat => $key )
                                                <option value="{{ $cat }}" >{{ $key }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wdate2">Appointment Nature : </label>
                                        <select class="custom-select form-control " required id="" name="appointment_nature_id">
                                            <option value="">--- Choose ---</option>
                                            @foreach( $appointment_nature as $an )
                                                <option value="{{ $an->appointment_nature_id }}" >{{ $an->appointment_nature }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            {{--<div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Contract Start : </label>
                                        <input type="date" class="form-control" id="" name="contract_start">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Contract End : </label>
                                        <input type="date" class="form-control" id="" name="contract_end">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Increment Due Date : </label>
                                        <input type="date" class="form-control" id="" name="increment_due_date">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wdate2">Working Status : </label>
                                        <select class="custom-select form-control " id="" name="working_status">
                                            <option value="">--- Choose ---</option>
                                            <option value="Working" selected>Working</option>
                                            <option value="Not Working">Not Working</option>
                                        </select>
                                    </div>
                                </div>
                            </div>--}}

                            <div class="row">
{{--                                <div class="col-md-4">--}}
{{--                                    <div class="form-group">--}}
{{--                                        <label for="wfirstName2"> Leaving Date : </label>--}}
{{--                                        <input type="date" class="form-control" id="" name="leaving_date">--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                                <div class="col-md-4">--}}
{{--                                    <div class="form-group">--}}
{{--                                        <label for="wfirstName2"> Leaving Reason : </label>--}}
{{--                                        <input type="text" class="form-control " minlength="1" maxlength="50" id="" name="leaving_reason">--}}
{{--                                    </div>--}}
{{--                                </div>--}}


                            </div>


                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Department : <span class="danger">*</span></label>
                                        <select class="select2 custom-select form-control required" id="dept" name="">
                                            <option value="">--- Choose ---</option>
                                            @foreach ( $departments as $depart )
                                                <option value="{{ $depart->department_id }}">{{ $depart->department_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Designation : <span class="danger">*</span></label>
                                        <select class="select2 custom-select form-control required" id="" name="designation_id">
                                            <option value="">--- Choose ---</option>
                                            @foreach ( $designation as $desig )
                                                <option value="{{ $desig->designation_id }}">{{ $desig->designation }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="wfirstName2"> HOD : <span class="danger">*</span></label>
                                        <select class="select2 custom-select form-control required" id="" name="hod">
                                            <option value="">--- Choose ---</option>
                                            @foreach ( $employees as $emp )
                                                <option value="{{$emp->emp_id}}">{{$emp->emp_name}} - ({{$emp->emp_id}})</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                {{--<div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Covid-19 Vaccination : </label>
                                        <select class="select2 custom-select form-control "  name="vaccine">
                                            <option value="Y">Yes</option>
                                            <option value="N" selected>No</option>
                                            <option value="P">Pending</option>
                                        </select>
                                    </div>
                                </div>--}}
                            </div>


                            <div class="row">

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Province : </label>
                                        <select class="select2 custom-select form-control " required id="" name="province">
                                            <option value="">--- Choose ---</option>
                                            @foreach ( $province as $prov )
                                                <option value="{{ $prov->province_id }}" >{{ $prov->province }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2"> City : </label>
                                        <select class="select2 custom-select form-control " required id="" name="city">
                                            <option value="">--- Choose ---</option>
                                            @foreach ( $city as $ci )
                                                <option value="{{ $ci->city_id }}" >{{ $ci->city }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Nationality : </label>
                                        <select class="select2 custom-select form-control " required id="" name="nationality">
                                            <option value="">--- Choose ---</option>
                                            @foreach ( $nationality as $nat )
                                                <option value="{{ $nat->nationality_id }}" >{{ $nat->nationality }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>



{{--                            <div class="row">--}}
{{--                                <div class="col-md-4">--}}
{{--                                    <div class="form-group">--}}
{{--                                        <label for="wfirstName2">Initial Joining Date: </label>--}}
{{--                                        <input type="date" class="form-control " required id="" name="initial_joining_date" >--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                                <div class="col-md-4">--}}
{{--                                    <div class="form-group">--}}
{{--                                        <label for="wfirstName2"> From Date : </label>--}}
{{--                                        <input type="date" class="form-control " id="" name="from_date" >--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                                <div class="col-md-4">--}}
{{--                                    <div class="form-group">--}}
{{--                                        <label for="wdate2">To Date : </label>--}}
{{--                                        <input type="date" class="form-control " id="" name="to_date" >--}}
{{--                                    </div>--}}
{{--                                </div>--}}

{{--                            </div>--}}


{{--                            <div class="row">--}}
{{--                                <div class="col-md-4">--}}
{{--                                    <div class="form-group">--}}
{{--                                        <label for="wfirstName2"> PF Type : </label>--}}
{{--                                        <select class="custom-select form-control " id="" name="pf_type">--}}
{{--                                            <option value="">--- Choose ---</option>--}}

{{--                                                <option value="Interest Free">Interest Free</option>--}}
{{--                                                <option value="Interest Bearing">Interest Bearing</option>--}}

{{--                                        </select>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                                <div class="col-md-4">--}}
{{--                                    <div class="form-group">--}}
{{--                                        <label for="wfirstName2"> Transport Facility : </label>--}}
{{--                                        <select class="custom-select form-control " id="" name="transport">--}}
{{--                                            <option value="">--- Choose ---</option>--}}

{{--                                                <option value="Pick & Drop">Pick & Drop</option>--}}
{{--                                                <option value="Pick & Drop Allowance">Pick & Drop Allowance</option>--}}

{{--                                        </select>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                                <div class="col-md-4">--}}
{{--                                    <div class="form-group">--}}
{{--                                        <label for="wfirstName2">Last Qualification :</label>--}}
{{--                                        <select class="custom-select form-control" required id="" name="last_qualification">--}}
{{--                                            <option value="">--- Choose ---</option>--}}

{{--                                            <option value="middle">Middle</option>--}}
{{--                                            <option value="matric">Matriculation</option>--}}
{{--                                            <option value="intermediate">Intermediate</option>--}}
{{--                                            <option value="graduation">Graduation</option>--}}
{{--                                            <option value="master">Master's</option>--}}
{{--                                            <option value="mphil">M.Phil</option>--}}
{{--                                            <option value="phd">PHD</option>--}}

{{--                                        </select>--}}
{{--                                    </div>--}}
{{--                                </div>--}}

{{--                            </div>--}}


{{--                            <div class="row">--}}
{{--                                <div class="col-md-4">--}}
{{--                                    <div class="form-group">--}}
{{--                                        <label for="wfirstName2"> Grade : </label>--}}
{{--                                        <select class="custom-select form-control " required id="" name="grade">--}}
{{--                                            <option value="">--- Choose ---</option>--}}
{{--                                            @for( $i = 1; $i<=9; $i++ )--}}
{{--                                                <option value="{{ $i }}" >{{ $i }}</option>--}}
{{--                                            @endfor--}}
{{--                                        </select>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                                <div class="col-md-4">--}}
{{--                                    <div class="form-group">--}}
{{--                                        <label for="wfirstName2"> Payscale : </label>--}}
{{--                                        <select class="custom-select form-control " required id="" name="payscale">--}}
{{--                                            <option value="">--- Choose ---</option>--}}
{{--                                            @for( $b = 0; $b<=40; $b++ )--}}
{{--                                                <option value="{{ $b }}" >{{ $b }}</option>--}}
{{--                                            @endfor--}}
{{--                                        </select>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                                <div class="col-md-4">--}}
{{--                                    <div class="form-group">--}}
{{--                                        <label for="wdate2">Salary : </label>--}}
{{--                                        <input type="number"  class="form-control " id="" name="gross_salary">--}}
{{--                                    </div>--}}
{{--                                </div>--}}

{{--                            </div>--}}


{{--                            <div class="row">--}}
{{--                                <div class="col-md-6">--}}
{{--                                    <div class="form-group">--}}
{{--                                        <label for="wfirstName2"> Payment Mode: </label>--}}
{{--                                        <select class="custom-select form-control " id="" name="payment_mode">--}}
{{--                                            <option value="">--- Choose ---</option>--}}
{{--                                            @foreach( $payment_mode as $pm )--}}
{{--                                                <option value="{{ $pm }}" >{{ $pm }}</option>--}}
{{--                                            @endforeach--}}
{{--                                        </select>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                                <div class="col-md-6">--}}
{{--                                    <div class="form-group">--}}
{{--                                        <label for="wfirstName2"> Account Type : </label>--}}
{{--                                        <select class="custom-select form-control " id="" name="account_type">--}}
{{--                                            <option value="">--- Choose ---</option>--}}

{{--                                                <option value="CURRENT">CURRENT</option>--}}
{{--                                                <option value="PLS">PLS</option>--}}

{{--                                        </select>--}}
{{--                                    </div>--}}
{{--                                </div>--}}

{{--                            </div>--}}

{{--                            <div class="row">--}}
{{--                                <div class="col-md-4">--}}
{{--                                    <div class="form-group">--}}
{{--                                        <label for="wfirstName2"> Bank : </label>--}}
{{--                                        <select class="custom-select form-control " id="" name="bank_title">--}}
{{--                                            <option value="">--- Choose ---</option>--}}
{{--                                            @foreach( $bank as $item )--}}
{{--                                                <option value="{{ $item->bank_code }}" >{{ $item->bank_name }}</option>--}}
{{--                                            @endforeach--}}
{{--                                        </select>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                                <div class="col-md-4">--}}
{{--                                    <div class="form-group">--}}
{{--                                        <label for="wfirstName2"> Branch Code : </label>--}}
{{--                                        <input type="text" class="form-control " id="" name="branch_code" >--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                                <div class="col-md-4">--}}
{{--                                    <div class="form-group">--}}
{{--                                        <label for="wdate2">Account No : </label>--}}
{{--                                        <input type="text" class="form-control " id="" name="account_no" >--}}
{{--                                    </div>--}}
{{--                                </div>--}}

{{--                            </div>--}}


                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="wdate2">Permanent Address : </label>
                                        <input type="text" class="form-control " id="" name="p_address">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Current Address : </label>
                                        <input type="text" class="form-control " required id="" name="c_address">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Profile Picture : </label>
                                        <input type="file" id="input-file-max-fs" name="emp_picture" class="dropify" data-max-file-size="2M" />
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
                                            <option value="{{ $campus->project_id }}">{{ $campus->project }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2">Faculty : <span class="danger">*</span> </label>
                                        <select class=" custom-select form-control required" id="faculty" name="faculty">
                                            <option value="">--- Choose ---</option>
                                            @foreach ( $faculties as $fac )
                                            <option value="{{ $fac->faculty_id }}">{{ $fac->faculty }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2">Institute : </label>
                                        <select class=" custom-select form-control " required id="institute_id" name="institute_id">
                                            <option value="">--- Choose ---</option>

                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2">Department : </label>
                                        <select class=" custom-select form-control " required id="" name="department">
                                            <option value="">--- Choose ---</option>
                                            @foreach ( $departments as $depart )
                                            <option value="{{ $depart->department_id }}">{{ $depart->department_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <!-- Step 3 -->
                        <h6>Last Qualification</h6>
                        <section>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2">Qualification : </label>
                                        <select class="custom-select form-control " id="" name="qualification">
                                            <option value="">--- Choose ---</option>
                                            @foreach ( $qualification as $qua )
                                            <option value="{{ $qua->qualification_id }}">{{ $qua->qualification }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2">Subject : </label>
                                        <select class="custom-select form-control " id="" name="subject">
                                            <option value="">--- Choose ---</option>
                                            @foreach ( $subject as $sub )
                                            <option value="{{ $sub->sub_id }}">{{ $sub->sub_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2">Institute : </label>
                                        <input type="text" class="form-control " id="" name="institute">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2">GPA / Percentage : </label>
                                        <input type="text" class="form-control " minlength="1" maxlength="4" id="" name="gpa">
                                    </div>
                                </div>
                            </div>
                        </section>
                        <!-- Step 4 -->
                        <!-- <h6>Step 4</h6>
                        <section>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="behName1">Behaviour :</label>
                                        <input type="text" class="form-control required" id="behName1">
                                    </div>
                                    <div class="form-group">
                                        <label for="participants1">Confidance</label>
                                        <input type="text" class="form-control required" id="participants1">
                                    </div>
                                    <div class="form-group">
                                        <label for="participants1">Result</label>
                                        <select class="custom-select form-control required" id="participants1" name="location">
                                            <option value="">Select Result</option>
                                            <option value="Selected">Selected</option>
                                            <option value="Rejected">Rejected</option>
                                            <option value="Call Second-time">Call Second-time</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="decisions1">Comments</label>
                                        <textarea name="decisions" id="decisions1" rows="4" class="form-control"></textarea>
                                    </div>
                                    <div class="form-group">
                                        <label>Rate Interviwer :</label>
                                        <div class="c-inputs-stacked">
                                            <label class="inline custom-control custom-checkbox block">
                                                <input type="checkbox" class="custom-control-input"> <span class="custom-control-indicator"></span> <span class="custom-control-description ml-0">1 star</span> </label>
                                            <label class="inline custom-control custom-checkbox block">
                                                <input type="checkbox" class="custom-control-input"> <span class="custom-control-indicator"></span> <span class="custom-control-description ml-0">2 star</span> </label>
                                            <label class="inline custom-control custom-checkbox block">
                                                <input type="checkbox" class="custom-control-input"> <span class="custom-control-indicator"></span> <span class="custom-control-description ml-0">3 star</span> </label>
                                            <label class="inline custom-control custom-checkbox block">
                                                <input type="checkbox" class="custom-control-input"> <span class="custom-control-indicator"></span> <span class="custom-control-description ml-0">4 star</span> </label>
                                            <label class="inline custom-control custom-checkbox block">
                                                <input type="checkbox" class="custom-control-input"> <span class="custom-control-indicator"></span> <span class="custom-control-description ml-0">5 star</span> </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section> -->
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

    <script src="{{ asset('public/assets/node_modules/inputmask/dist/min/jquery.inputmask.bundle.min.js') }}"></script>

    <script>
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
