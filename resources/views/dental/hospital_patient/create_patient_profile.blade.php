<?php
// <?php
use Carbon\Carbon;
?>
@extends('layout.main')
@section('title','Dental Hospital Treatment')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Create Patient Profile</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>

                    <li class="breadcrumb-item">Create Patient Profile</li>

                </ol>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">

            <div class="alert alert-success" style="display: none;" id="msg"></div>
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
        <div class="col-md-4">

            <div class="card">

                <div class="card-body">
                    <h4 class="card-title"></h4>
                    <h6 class="card-subtitle"></h6>
                    <div class="table-responsive m-t-40">
                        <table id="example238"
                               class="display nowrap table table-hover table-striped table-bordered"
                               cellspacing="0" width="100%">
                            <thead>
                            <tr>
                                <th>transaction id</th>

                                <th>Patient id</th>
                                <th>Patient Name</th>


                            </tr>
                            </thead>
                            <tbody class="already_assign_tbody">

                            @foreach ( $data as $row )
                                <tr>
                                   <td> <a href="{{url('get_transaction_report')}}/{{ $row->transaction_id }}" target="_blank" >{{ $row->transaction_id }}</a></td>
                                    <td>{{ $row->patient_id}}</td>
                                    <td>{{ $row->name}}</td>
                                </tr>
                            @endforeach

                            </tbody>
                        </table>
                    </div>
                </div>

            </div>




        </div>
        <div class="col-8">

            <div class="card">
                <div class="card-body" style="background: #cccccc9c;">
                    <!-- <h4 class="card-title">Search Studente</h4> -->

{{--                    action="{{route('dental_save_hospital_patient')}}"--}}

                    <form  id="pati_profile_create" class="validation-wizard wizard-circle" method="post" enctype="multipart/form-data">
                        @csrf

                        <div class="row">

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">PATIENT ID </label>

                                    {{--                                    <input type="text" style="min-width: 300px;" class="form-control" readonly value="{{$tesla}}" name="patient_id" id="patient_id"  />--}}

                                    <div id="searchError" class="alert-danger"></div>

                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">PATIENT NAME <span style="color: red">*</span></label>

                                    <input type="text" class="form-control" required value="" name="name" id="name"  />

                                    <div id="searchError" class="alert-danger"></div>

                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">FATHER/HUSBAND NAME <span style="color: red">*</span></label>
                                    <input type="text"class="form-control" name="fname" id="fname"/>
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">OLD REG NO  </label>
                                    <input type="text"  class="form-control" name="old_no" id="old_no"/>
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>

                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">PATIENT CELL NO </label>
                                    <input type="text" class="form-control" pattern="[0-9]{11}" name="cell_no" id="cell_no" placeholder="Please enter an 11-digit number." maxlength="11" title="Please enter an 11-digit number."  />
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">PHONE NO  </label>
                                    <input type="text" class="form-control" pattern="[0-9]{11}" maxlength="11" placeholder="Please enter an 11-digit number" name="phone_no" id="phone_no"/>
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">GENDER <span style="color: red">*</span> </label>
                                    <select class="custom-select form-control" id="gender" required  name="gender" >

                                        <option value="">--- Choose ---</option>
                                        <option value="Female">Female</option>
                                        <option value="Male">Male</option>
                                    </select>
                                    {{--                                    <input type="text" style="min-width: 300px;" class="form-control" name="gender" id="gender' + "/>--}}
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">PATIENT CNIC(without dash) </label>
                                    <input type="text" class="form-control nicno_input"  maxlength="13" name="nic_no" id="nic_no" />
                                    <div id="nic_check" class="alert-danger"> </div>
                                </div>
                            </div>



                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">DATE OF BIRTH </label>
                                    <input type="date"class="form-control" name="dob" id="dob"/>
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">ADDRESS   </label>
                                    <input type="text" class="form-control" name="address" id="address"/>
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">DIAGNOSIS / REMARKS</label>
                                    <input type="text"  class="form-control" name="diagnosis" id="diagnosis"/>
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">DEPARTMENT NAME</label>
                                    <input type="text"  readonly class="form-control" required value="" name="dept_name" id="dept_name"/>
                                    <input type="hidden"  readonly class="form-control" value="" name="dept_id" id="dept_id"/>
                                    <div id="dept_name" class="alert-danger"></div>
                                </div>
                            </div>

                        </div>
                        <div class="row">


                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">DOCTOR NAME <span style="color: red">*</span></label>
                                    {{--                                        <input type="text" style="min-width: 300px;" class="form-control" name="doctor_id" id="doctor_id' "/>--}}
{{--                                    <select class=" custom-select form-control " id="doctor_id" name="doctor_id">--}}
                                    <select class=" custom-select form-control select2" required   id="doctor_id" name="doctor_id">
                                        <option value="">- Select -</option>
                                @foreach($all_active_emp as $emp)
                                    <option value="{{$emp->emp_id}}"> {{$emp->emp_name}}({{$emp->emp_id}})</option>
                                @endforeach
{{--                                        <option value="0">- Select -</option>--}}
                                    </select>
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">SHIFT</label>
                                    <select class=" custom-select form-control " name="shift" id="shift">
                                        <option value="Morning">Morning</option>
                                        <option value="Evening">Evening</option>

                                    </select>
                                    </select>
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">TIME  </label>
                                    <input type="text" class="form-control" name="time" id="time"/>
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">RATE TYPE </label>
                                    <select class=" custom-select form-control " name="rate_type" id="rate_type">
                                        <option value="Regular">Regular</option>
                                        <option value="Fast Track">Fast Track</option>
                                        <option value="Executive">Executive</option>

                                    </select>
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>

                        </div>



                        <div class="form-group">
                            <input type="submit" class="form-control btn btn-primary" value="submit">
                        </div>
                    </form>


                        <div class="loader"></div>



                    <style>
                        .loader {
                            border: 16px solid #f3f3f3; /* Light grey */
                            border-top: 16px solid #3498db; /* Blue */
                            border-radius: 50%;
                            width: 120px;
                            height: 120px;
                            animation: spin 2s linear infinite;
                            display: none;
                        }

                        @keyframes spin {
                            0% { transform: rotate(0deg); }
                            100% { transform: rotate(360deg); }
                        }
                    </style>

                </div>
            </div>
        </div>
    </div>
    <div class="row">





    </div>


@endsection
@section('script')
    <script>
        $(document).ready(function () {
            // responsive table

            $('#example238').DataTable({
                order:[1,'desc'],
                responsive: true,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
        });

$(document).on('change', '#doctor_id', function () {

    $.ajax({
        headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
        type: "POST",
        url: '{{route("get_department")}}',
        data: $('#doctor_id').serialize(),
        success: function (response) {

            $('#dept_name').val(response.dept_name);
            $('#dept_id').val(response.dept_id);

        },
        error: function (xhr, status, error) {
            console.error('AJAX Error: ' + status + error);
        }
    });



});


        $(document).ready(function() {

            $('#nic_no').on('keyup', function() {
                var nicInput = $(this).val();

                checkNICUnique(nicInput);
            });



            function checkNICUnique(nic) {
                $.ajax({
                    url: '{{route("check_unique_nic")}}',
                    headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                    type: 'POST',
                    data: { nic: nic },
                    dataType: 'json',
                    success: function(response) {

                        if (response==='exist') {
                            $('#nic_check').text('Already Exist.');
                            $('#nic_check').addClass('alert-danger');
                            // $('input#nic_no').css('border', '3px solid #f44444 !important;');
                            document.getElementById('nic_no').style.setProperty('border', '3px solid #f44444', 'important');


                        } else {
                            $('#nic_check').text('');
                            $('#nic_check').removeClass('alert-danger');
                            document.getElementById('nic_no').style.setProperty('border', '3px solid #87ff87', 'important');

                            // $('#nic_check').addClass('alert-success');
                        }
                    },
                    error: function() {
                        $('#nic_check').text('Error checking NIC uniqueness.');
                    }
                });
            }
        });




        $(document).ready(function() {
            var table = $('#example238').DataTable();
            $('#pati_profile_create').on('submit', function(e) {
                e.preventDefault();
                var nameInput = $('#name').val();
                var fnameInput = $('#fname').val();
                var old_noInput = $('#old_no').val();
                var cell_noInput = $('#cell_no').val();
                var phone_noInput = $('#phone_no').val();
                var genderInput = $('#gender').val();
                var nic_noInput = $('#nic_no').val();
                var dobInput = $('#dob').val();
                var addressInput = $('#address').val();
                var diagnosisInput = $('#diagnosis').val();
                var dept_nameInput = $('#dept_id').val();
                var doctor_idInput = $('#doctor_id').val();
                var shiftInput = $('#shift').val();
                var timeInput = $('#time').val();
                var rate_typeInput = $('#rate_type').val();



                //alert(nameInput);
                form(nameInput,fnameInput,old_noInput,cell_noInput,phone_noInput,genderInput,nic_noInput,dobInput,addressInput,diagnosisInput,dept_nameInput,doctor_idInput,shiftInput,timeInput,rate_typeInput);
                $('.loader').show();
                $(this).css('opacity','0.5');
                $(this).css('pointer-events','none');
            });

            function form(nameInput,fnameInput,old_noInput,cell_noInput,phone_noInput,genderInput,nic_noInput,dobInput,addressInput,diagnosisInput,dept_nameInput,doctor_idInput,shiftInput,timeInput,rate_typeInput) {
                $.ajax({
                    url: '{{route('dental_save_hospital_patient_form')}}',
                    headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                    type: 'POST',
                    data: {
                        name: nameInput,
                        fname: fnameInput,
                        old_no: old_noInput,
                        cell_no: cell_noInput,
                        phone_no:phone_noInput,
                        gender: genderInput,
                        nic_no: nic_noInput,
                        dob:dobInput,
                        address: addressInput,
                        diagnosis: diagnosisInput,
                        dept_id: dept_nameInput,
                        doctor_id: doctor_idInput,
                        shift: shiftInput,
                        time: timeInput,
                        rate_type: rate_typeInput

                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success===200) {
                            $('#msg').show();
                            $('#msg').text('Patient Profile Created Successfully.');
                            $('#msg').removeClass('alert-danger');
                            $('#msg').addClass('alert-success');
                            table.clear().draw();
                                $('.already_assign_tbody').append(response.itemRow);
                                table.rows.add($(response.itemRow)).draw();
                            jQuery('#pati_profile_create')[0].reset();
                            setTimeout(function(){ $('#msg').hide(); $('#nic_check').hide();}, 3000);
                            document.getElementById('nic_no').style.setProperty('border', '3px solid black', 'important');

                            $('.loader').hide();
                            $('#pati_profile_create').css('opacity','1');
                            $('#pati_profile_create').css('pointer-events','unset');

                        } else {

                            $('#msg').show();
                            $('#msg').text('Patient Profile Not Created.');

                        }


                    },
                    error: function(ex) {
                        // console.log(ex);
                        // $('#nic_check').text('ABC');
                    }
                });
            }
        });


</script>
@endsection

