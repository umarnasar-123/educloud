<?php
// <?php
use Carbon\Carbon;
?>
@extends('layout.main')
@section('title','Studente Registration')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Student Registration</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>

                    <li class="breadcrumb-item">Studente Registration</li>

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

            <div class="card">
{{--                <div class="card-body" style="background: #cccccc9c;">--}}
                    <!-- <h4 class="card-title">Search Studente</h4> -->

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
            </div>

        </div>


        <div class="col-md-12">

            <div class="card wizard-content">
                <div class="card-body" style="background: #dee2e6;">
                    <!-- <h4 class="card-title">Step wizard with validation</h4>
                    <h6 class="card-subtitle">You can us the validation like what we did</h6> -->
                    <form action="{{route('save_std')}}" id="empForm" class="validation-wizard wizard-circle" method="post" enctype="multipart/form-data">
                        <!-- Step 1 -->
                        @csrf()
                        <h6>Student Personal Information</h6>
                        <section>
                            <div class="row">


                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wlastName2"> Name <span style="font-size: 12px;color: #ff0000;">(As per Birth Certificate / B-Form / School Leaving Certificate) *</span> </label>
                                        <input type="text" class="form-control required" minlength="1"  maxlength="40" id="" name="name" pattern="[a-zA-Z'-'\s]*">
                                        @if ($errors->has('name'))
                                                        <div class="alert alert-danger" role="name">
                                                            <h4 class="alert-heading"> {{ $errors->first('name') }}</h4>
                                                        </div>
                                                    @endif
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wlastName2" id="f_name"> Father's Name <span style="font-size: 12px;color: #ff0000;"> (As per Birth Certificate / B-Form) *</span> </label>
                                        <input type="text" class="form-control required" minlength="1"  maxlength="40" id="f_name" name="f_name" pattern="[a-zA-Z'-'\s]*">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wlastName2" id="guardian"> Guardian's Name (If Applicable) <span class="danger">*</span> </label>

                                        <input type="text" class="form-control " minlength="1"  maxlength="40" id="guardian" name="guardian" pattern="[a-zA-Z'-'\s]*">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wlastName2" id="guardian"> Student Type <span class="danger">*</span> </label>
                                        <select class="custom-select form-control " required id="std_type" name="std_type">

                                            <option value="">--- Choose ---</option>
                                            @foreach($std_types as $std_type)
                                                <option value="{{$std_type->id}}" >{{$std_type->name}}</option>
                                            @endforeach
                                            {{--                                            <option value="3">3</option>--}}
                                            {{--                                            <option value="4">4</option>--}}
                                            {{--                                            <option value="5">5</option>--}}
                                        </select>
{{--                                        <input type="text" class="form-control " minlength="1"  maxlength="40" id="std_type" name="std_type" >--}}
                                    </div>
                                </div>

                                <div class="col-md-1">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Gr Number <span class="danger">*</span> </label>
                                        <select class="custom-select form-control "  id="" name="gr_no" required>
                                            <option value="">-Choose-</option>
                                            <option value="PE">PE</option>
                                            <option value="PM">PM</option>
                                            <option value="SG">SG</option>
                                            <option value="CS">CS</option>
                                            <option value="COMM">COMM</option>
                                        </select>
                                    </div>
                                </div>


                            </div>

                            <!-- ****************************************************************** -->
                            <div class="row">

                                <div class="col-md-1">
                                    <div class="form-group">
                                        <label for="wlocation2" id="religion">Religion <span class="danger">*</span> </label>
                                        <input type="text" class="form-control required" minlength="1"  maxlength="40" id="religion" name="religion" pattern="[a-zA-Z'-'\s]*">
                                    </div>
                                </div>
                                <div class="col-md-1">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Nationality <span class="danger">*</span> </label>
                                        <input type="text" class="form-control required" minlength="1"  maxlength="40" id="nationality" name="nationality" pattern="[a-zA-Z'-'\s]*">
                                    </div>
                                </div>
                                <div class="col-md-1">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Blood Group ID <span class="danger">*</span> </label>
                                        <input type="text" class="form-control required" minlength="1"  maxlength="40" id="blood_group" name="blood_group">
                                    </div>
                                </div>
                                <div class="col-md-1">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Gender <span class="danger">*</span> </label>
                                        <select class="custom-select form-control "  id="" name="gender" required>
                                            <option value="">-Choose-</option>
                                            <option value="male">Male</option>
                                            <option value="female">Female</option>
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
                                            echo '<option value='.$test.'>'.$test.'</option>';
                                        }
                                        echo "</select>";
                                        ?>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wlocation2">Program <span class="danger">*</span> </label>
                                        <select class="custom-select form-control " required id="program_id" name="program_id">

                                            <option value="">--- Choose ---</option>
                                            @foreach($programs as $program)
                                                <option value="{{$program->id}}" >{{$program->name}}</option>
                                            @endforeach
                                            {{--                                            <option value="3">3</option>--}}
                                            {{--                                            <option value="4">4</option>--}}
                                            {{--                                            <option value="5">5</option>--}}
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-1">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Class <span class="danger">*</span> </label>
                                        {{--                                        <input type="text" class="form-control required" id="class" name="class">--}}
                                        <select class="custom-select form-control " required id="class" name="class">

                                            <option value="">-Choose-</option>
                                            @foreach($classes as $class)
                                                <option value="{{$class->id}}" >{{$class->class}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wdate2">Date of Birth : <span class="danger">*</span> </label>
                                        <input type="date" name="dob" class="form-control required" id="date_text">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Password <span class="danger">*</span> </label>
                                        <input class="form-control" name="password" type="password" required="" placeholder="Password">
                                    </div>
                                </div>
                            </div>
                            <!-- ****************************************************************** -->
                            <!-- **************************************************************** -->

                            <!-- **************************************************************** -->
                            <h3 style="text-align:center;">Previous Qualification</h3>
                            <!-- ****************************************************************** -->
                            <div class="row">

                                 <div class="col-md-4">
                                     <div class="form-group">
                                         <label for="wlocation2" id="last_class">Last Class <span class="danger">*</span> </label>
                                         <input type="text" class="form-control required" minlength="1"  maxlength="40" id="last_class" name="last_class">
                                     </div>
                                 </div>
                                 <div class="col-md-4">
                                     <div class="form-group">
                                         <label for="wfirstName2"> Division <span class="danger">*</span> </label>
                                         <input type="text" class="form-control required" minlength="1"  maxlength="40" id="division" name="division">
                                     </div>
                                 </div>
                                 <div class="col-md-4">
                                     <div class="form-group">
                                         <label for="wfirstName2">Marks <span class="danger">*</span></label>
                                         <input type="number" class="form-control required" minlength="1"  maxlength="40" id="marks" name="marks">
                                     </div>
                                 </div>

                                </div>
                             <!-- ****************************************************************** -->
                            <!-- ****************************************************************** -->
                            <div class="row">
                            <div class="col-md-4">
                                     <div class="form-group">
                                         <label for="wfirstName2"> Last School Attented <span class="danger">*</span> </label>
                                         <input type="text" class="form-control required" minlength="1"  maxlength="40" id="last_sch_attended" name="last_sch_attended" required>
                                     </div>
                                 </div>

                                 <div class="col-md-4">
                                     <div class="form-group">
                                         <label for="wfirstName2"> Last Board Attended <span class="danger">*</span> </label>
                                         <select class="custom-select form-control " required id="" name="last_board">
                                             <option value="">--- Choose ---</option>
                                             <option value="Karachi">Karachi</option>
                                             <option value="Agha khan">Agha khan</option>
                                             <option value="Cambridge">Cambridge</option>
                                             <option value="Other">Other</option>
                                         </select>
                                     </div>
                                 </div>
                                 <div class="col-md-4">
                                     <div class="form-group">
                                         <label for="wfirstName2"> Year of Passing <span class="danger">*</span> </label>
                                         <input type="text" class="form-control required" minlength="1"  maxlength="40" id="last_pass_year" name="last_pass_year" required>
{{--                                         <select class="custom-select form-control " required id="" name="last_pass_year">--}}
{{--                                             <option value="">--- Choose ---</option>--}}
{{--                                             <option value="0">0</option>--}}
{{--                                             <option value="1">1</option>--}}
{{--                                             <option value="2">2</option>--}}
{{--                                             <option value="3">3</option>--}}
{{--                                         </select>--}}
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
                        <h3 style="text-align:center;">FATHER INFORMATION /  GUARDIAN'S INFORMATION</h3>
                        <div class="row">
                            <div class="col-md-3">
                                     <div class="form-group">
                                         <label for="wfirstName2"> NAME <span class="danger">*</span> </label>
                                         <input type="text" class="form-control required" minlength="1"  maxlength="30" id="ff_name" name="ff_name" pattern="[a-zA-Z'-'\s]*">
                                         @if ($errors->has('name'))
                                                        <div class="alert alert-danger" role="name">
                                                            <h4 class="alert-heading"> {{ $errors->first('name') }}</h4>
                                                        </div>
                                                    @endif
                                     </div>

                                 </div>
                                 <div class="col-md-3">
                                     <div class="form-group">
                                         <label for="wfirstName2"> OCCUPATION <span class="danger">*</span> </label>
                                         <input type="text" class="form-control required" minlength="1"  maxlength="30" id="f_occupation" name="f_occupation">
                                     </div>
                                 </div>
                                 <div class="col-md-3">
                                     <div class="form-group">
                                         <label for="wfirstName2"> QUALIFICATION : </label>
                                         <input type="text" class="form-control required" minlength="1"  maxlength="30" id="f_qualification" name="f_qualification">
                                     </div>
                                 </div>
                                 <div class="col-md-3">
                                     <div class="form-group">
                                         <label for="wfirstName2"> ADDRESS <span class="danger">*</span> </label>
                                         <input type="text" class="form-control required " minlength="1"  maxlength="30" id="f_address" name="f_address" >
                                     </div>
                                 </div>


                        </div>
                            <!-- ******************************************************************************************** -->
                        <div class="row">
                            <div class="col-md-3">
                                     <div class="form-group">
                                         <label for="wfirstName2"> CELL NO <span class="danger">*</span> </label>
                                         <input type="text" class="form-control required" minlength="1"  maxlength="30" id="f_phone" name="f_phone" required>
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
                                         <input type="text" class="form-control required" minlength="1"  maxlength="30" id="f_tel_res" name="f_tel_res" pattern="[0-9]{3}-[0-9]{2}-[0-9]{3}">
                                     </div>
                                 </div>
                                 <div class="col-md-3">
                                     <div class="form-group">
                                         <label for="wfirstName2"> TEL NO (Office) : </label>
                                         <input type="text" class="form-control required" minlength="1"  maxlength="30" id="f_tel_office" name="f_tel_office" pattern="[0-9]{3}-[0-9]{2}-[0-9]{3}">
                                     </div>
                                 </div>
                                 <div class="col-md-3">
                                     <div class="form-group">
                                         <label for="wfirstName2"> E-MAIL : </label>
                                         <input type="email" class="form-control required" minlength="1"  maxlength="40" id="f_email" name="f_email">
                                         @if ($errors->has('email'))
                                                        <div class="alert alert-danger" role="email">
                                                            <h4 class="alert-heading"> {{ $errors->first('email') }}</h4>
                                                        </div>
                                                    @endif
                                     </div>
                                 </div>
                        </div>
                        <h3 style="text-align:center;">Mother INFORMATION</h3>
                            <div class="row">
                            <div class="col-md-3">
                                     <div class="form-group">
                                         <label for="wfirstName2"> NAME <span class="danger">*</span> </label>
                                         <input type="text" class="form-control required" minlength="1"  maxlength="30" id="m_name" name="m_name"  pattern="[a-zA-Z'-'\s]*" required>
                                     </div>
                                 </div>
                                 <div class="col-md-3">
                                     <div class="form-group">
                                         <label for="wfirstName2"> OCCUPATION <span class="danger">*</span> </label>
                                         <input type="text" class="form-control required" minlength="1"  maxlength="30" id="m_occupation" name="m_occupation">
                                     </div>
                                 </div>
                                 <div class="col-md-3">
                                     <div class="form-group">
                                         <label for="wfirstName2"> QUALIFICATION :<span class="danger">*</span> </label>
                                         <input type="text" class="form-control required" minlength="1"  maxlength="30" id="m_qualification" name="m_qualification">
                                     </div>
                                 </div>
                                 <div class="col-md-3">
                                     <div class="form-group">
                                         <label for="wfirstName2"> ADDRESS <span class="danger">*</span> <span class="danger">*</span> </label>
                                         <input type="text" class="form-control required" minlength="1"  maxlength="30" id="m_address" name="m_address" required>
                                     </div>
                                 </div>


                        </div>
                            <!-- ******************************************************************************************** -->
                    <div class="row">
                        <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2"> CELL NO  <span class="danger">*</span><span class="danger">*</span> </label>
                                        <input type="text" class="form-control required" minlength="1"  maxlength="30" id="m_phone" name="m_phone" required>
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
                                        <input type="text" class="form-control required" minlength="1"  maxlength="30" id="m_tel_res" name="m_tel_res" pattern="[0-9]{3}-[0-9]{2}-[0-9]{3}">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2"> TEL NO (Office)  </label>
                                        <input type="text" class="form-control required" minlength="1"  maxlength="30" id="m_tel_office" name="m_tel_office" pattern="[0-9]{3}-[0-9]{2}-[0-9]{3}">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2"> E-MAIL  </label>
                                        <input type="email" class="form-control required" minlength="1"  maxlength="40" id="m_email" name="m_email">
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
                                            <tr id="grid_row_1" data-row_id="1">
                                                <td>
                                                    <a onclick="removeRow(this);" title="Remove" style="height:30px"
                                                       class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a>
                                                    <!-- <a id="btnAddGrid" title="Add" style="height:30px" class="btn btn-xs btn-success" href="javascript:void(0);"><i data-feather="plus"></i></a> -->
                                                </td>
                                                <td>
                                                    <input style="min-width: 300px;" type="text" class="form-control "
                                                           name="student_detail[1][s_name]"
                                                           id="student_detail_description_1" pattern="[a-zA-Z'-'\s]*"/>
                                                </td>
                                                <td>
                                                    <input style="min-width: 100px;" type="date"
                                                           class="form-control fpDecimal"
                                                           name="student_detail[1][s_dob]"
                                                           id="student_detail_rate_1" value=""/>
                                                </td>
                                                <td>
                                                                                             <select class="custom-select form-control " required id="student_detail_rate_1" name="student_detail[1][s_class]"->
                                                                                                 <option value="">--- Choose ---</option>
                                                                                                 <option value="firstyear">XI</option>
                                                                                                 <option value="secondyear">XII</option>
                                                                                             </select>

                                                </td>


                                                <td>
                                                    <a onclick="removeRow(this);" title="Remove" style="height:30px"
                                                       class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a>
                                                    <!-- <a id="btnAddGrid" title="Add" style="height:30px" class="btn btn-xs btn-success" href="javascript:void(0);"><i data-feather="plus"></i></a> -->
                                                </td>
                                            </tr>
                                            </tbody>
                                            <tfoot>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>


{{--                            ***************************************************************--}}
{{--                            <div class="row">--}}
{{--                            <div class="col-md-4">--}}
{{--                                     <div class="form-group">--}}
{{--                                         <label for="wfirstName2"> NAME : </label>--}}
{{--                                         <input type="text" class="form-control required" minlength="1"  maxlength="40" id="name" name="name">--}}
{{--                                     </div>--}}
{{--                                 </div>--}}
{{--                                 <div class="col-md-4">--}}
{{--                                    <div class="form-group">--}}
{{--                                        <label for="wdate2">DATE OF Birth : <span class="danger">*</span> </label>--}}
{{--                                        <input type="date" name="dob" class="form-control required" id="wdate2">--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                                 <div class="col-md-4">--}}
{{--                                    <div class="form-group">--}}
{{--                                        <label for="wdate2">CLASS: <span class="danger">*</span> </label>--}}
{{--                                        <input type="date" name="dob" class="form-control required" id="wdate2">--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            </div>--}}
                            <!-- <h3 style="text-align:center;">CHECK LIST</h3> -->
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
                                        <td style="text-align:center;"><input style="text-align:center;"  type="checkbox" name="doc[]" value="B_Form" />&nbsp;</td>
                                    </tr>
                                    <tr>
                                    <td>2</td>
                                    <td colspan="25">School Leaving Certificate from previous institution (In Original)</td>
                                    <td style="text-align:center;"><input style="text-align:center;"  type="checkbox" name="doc[]" value="Sch_leaving_certificate" />&nbsp;</td>
                                    </tr>
                                    <tr>
                                    <td>3</td>
                                    <td colspan="25">Copies of Class IX/X Marksheet & Admit Card  </td>
                                    <td style="text-align:center;"><input style="text-align:center;" type="checkbox" name="doc[]" value="marksheets" />&nbsp;</td>
                                    </tr>
                                    <tr>
                                    <td>4</td>
                                    <td colspan="25">Copy Of Computerized CNIC of FAther / Guardian  </td>
                                    <td style="text-align:center;"><input style="text-align:center;" type="checkbox" name="doc[]" value="f_cnic" />&nbsp;</td>
                                    </tr>
                                    <tr>
                                    <td>5</td>
                                    <td colspan="25">04 Passport Size Photographs  </td>
                                    <td style="text-align:center;"><input style="text-align:center;" type="checkbox" name="doc[]" value="pictures" />&nbsp;</td>
                                    </tr>
                                    <tr>
                                    <td>6</td>
                                    <td colspan="25">Equivslenccy Certificate in case of O Level students</td>
                                    <td style="text-align:center;"><input style="text-align:center;" type="checkbox" name="doc[]" value="o_level_certificate" />&nbsp;</td>
                                    </tr>
                                    <tr>
                                    <td>7</td>
                                    <td colspan="25">Migration Permission Certificate in case Passed SSC l/ll from other than Karachi Board"/td>
                                    <td style="text-align:center;"><input style="text-align:center;" type="checkbox" name="doc[]" value="migration_certificate" />&nbsp;</td>
                                    </tr>
                                </table>

                            </div>
                            <br><br>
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
            $html += '<input type="text" style="min-width: 300px;" class="form-control" name="student_detail[' + $grid_row + '][name]" id="student_detail_description_' + $grid_row + '"/>';
            $html += '</td>';
            $html += '<td>';
            $html += '<input style="min-width: 100px;" onchange="calculateRowTotal(this);"  type="text" class="form-control fpDecimal" name="student_detail[' + $grid_row + '][dob]" id="student_detail_rate_' + $grid_row + '" value="" />';
            $html += '</td>';
            $html += '<td>';
            $html += '<input  style="min-width: 100px;" type="text" class="form-control fPDecimal" name="student_detail[' + $grid_row + '][check]" id="student_detail_qty_' + $grid_row + '" value="" />';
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
