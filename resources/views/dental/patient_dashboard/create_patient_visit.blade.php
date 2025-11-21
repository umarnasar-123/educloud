<?php
// <?php
use Carbon\Carbon;
?>
@extends('layout.main')
@section('title','New Patient Visit ')

@section('main')
    <style>
        .radios {
            display: flex;
            gap: 10px;
            justify-content: center;
            align-items: center;
        }
        .radios label {
            display: flex;
            gap: 6px;
        }
    </style>

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Create New Patient Visit </h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>

                    <li class="breadcrumb-item">Create New Patient Visit </li>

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
                <div class="card-body" style="background: #cccccc9c;">
                    <!-- <h4 class="card-title">Search Studente</h4> -->

                    <form action="{{route('store_patient_visit')}}" id="department_id" class="validation-wizard wizard-circle" method="post" enctype="multipart/form-data">
                        @csrf

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Patient Id </label>
                                    <input type="text"     style="min-width: 300px;" class="form-control"  value="{{$ids}}" readonly name="patient_id" id="patient_id"  />
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Patient Viisit Id </label>
{{--                                    <input type="text" style="min-width: 300px;" class="form-control" name="patient_visit_id" id="patient_visit_id" onchange="calculateTotalAmount(this);" />--}}
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Visit Date </label>
                                    <input type="text"  style="min-width: 300px;" class="form-control"  readonly name="visitt_date" id="visitt_date" value="{{date('Y-m-d', time())}}"  />

{{--                                    <input type="hidden"     style="min-width: 300px;" class="form-control"  value="{{$hospital_patients->doctor_id}}" name="doctor_id" id="patiennt_id"  />--}}
                                    <input type="hidden"     style="min-width: 300px;" class="form-control"  value="{{$hospital_patients->department_id}}" name="department_id" id="patiennt_id"  />
                                    <input type="hidden"     style="min-width: 300px;" class="form-control"  value="{{$hospital_patients->entry_user}}" name="entry_user" id="patiennt_id"  />


                                    <div id="searchError" class="alert-danger"></div>

                                </div>
                            </div>
                        </div>
                        <div class="row">


                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Diagnosis/Remarks </label>
                                    <input type="text" style="min-width: 300px;" class="form-control" name="diagnosis" id="diagnosis" onchange="calculateTotalAmount(this);" />
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">DEPARTMENT  </label>
                                    {{--                                    <input type="text" style="min-width: 300px;" class="form-control" name="department_id" id="department_id' + $grid_row + '"/>--}}
                                    <select class="custom-select form-control" required id="search-button" name="department_id" >

                                        <option value="">--- Choose ---</option>
                                        @foreach($departments as $department)
                                            <option value="{{$department->department_id}}" >{{$department->department_name}}</option>
                                        @endforeach
                                    </select>
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>



                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">DOCTOR</label>
                                    {{--                                        <input type="text" style="min-width: 300px;" class="form-control" name="doctor_id" id="doctor_id' "/>--}}
                                    <select class=" custom-select form-control " id="doctor_id" name="doctor_id"
                                            required>


                                        {{--                                            @foreach($doctors as $doctor),--}}
                                        {{--                                                <option value="{{$doctor->emp_id}}"> {{$doctor->emp_name}}--}}
                                        {{--                                                </option>--}}
                                        {{--                                            @endforeach--}}
                                        <option value="0">- Select -</option>
                                    </select>
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>
                        </div>
                        <div class="row">


                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">SHIFT</label>
                                    <select class=" custom-select form-control " name="shift" id="shift">
                                        <option value="morning">Morning</option>
                                        <option value="evening">Evening</option>

                                    </select>
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">TIME  </label>
                                    <input type="text" style="min-width: 300px;" class="form-control" name="time" id="time"/>
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">RATE TYPE </label>
                                    <select class=" custom-select form-control " name="rate_type">
                                        <option value="regular">Regular</option>
                                        <option value="fast track">Fast Track</option>
                                        <option value="executive">Executive</option>

                                    </select>
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>

                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Entry User </label>
                                    <input type="text" style="min-width: 300px;" readonly class="form-control" name="entry_user" id="entry_user" value="{{$userprofile->emp_name}}"/>
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Entry Date </label>
                                    <input type="date" style="min-width: 300px;" class="form-control" readonly name="entry_date" id="entry_date" onchange="calculateRowTotal(this);"  value="{{date('Y-m-d', time())}}" />
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Entry Id </label>
                                    <input type="text" style="min-width: 300px;" class="form-control" readonly name="entry_id" id="entry_id" value="{{$userprofile->emp_id}}"/>
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <br><br>

                            <input type="submit" class="form-control" value="submit">
                        </div>

                </div>

                </form>

            </div>
        </div>
    </div>


    </div>


@endsection
@section('script')
    <script>
        function GetAmount($obj) {
            // console.log($obj.getAttribute('data-row_id'))
            // var row_id = $obj.getAttribute('data-row_id');
            var treatment_id  =$obj.value;
            // console.log(treatment_id)
            $.ajax({
                type: "POST",
                url: '{{route("get_treatment_amount")}}',
                headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                data: {treatment_id:treatment_id},
                success: function (response) {
                    $.each(response.response.data, function (i,v) {
                        console.log(v);
                        console.log('Testing');
                        console.log(v.treatment_id);
                        // $('#amount').val(v.regular_rate);
                        $('#rate').val(v.regular_rate);
                        $('#ratees').val(v.regular_rate);
                        $('#exeec').val(v.executive_rate);
                        $('#fasst').val(v.fasst);
                        // $('#rate').val(v.regular_rate);
                        $('#exec').val(v.fast_track_rate);
                        $('#fast').val(v.fast_track_rate);
                        // calculateRowTotal();

                    })

                    console.log(response.response.data.regular_rate);
                    console.log(response.response);
                }
            });
        }

    </script>
    <script>
        function calculateRateType($obj) {
            var amount = parseInt($('#ratees').val());
            // var percentage = parseInt($('#percentages_' ).val());
            console.log(amount);
            // var amounts =(amount * percentage)/100;
            // var total=amount - amounts;
            // var total_amount = parseFloat(total);
            $('#amount').val(amount);
            // $('#net').val(amount);
            // calculateTotal()
        }
        function calculateExecutiveRateType($obj) {
            var amount = parseInt($('#exeec').val());
            // var percentage = parseInt($('#percentages_' ).val());
            console.log(amount);
            // var amounts =(amount * percentage)/100;
            // var total=amount - amounts;
            // var total_amount = parseFloat(total);
            $('#amount').val(amount);
            // $('#net').val(amount);
            // calculateTotal()
        }
        function calculateFatRateType($obj) {
            var amount = parseInt($('#fasst').val());
            // var percentage = parseInt($('#percentages_' ).val());
            // console.log(amount);
            // var amounts =(amount * percentage)/100;
            // var total=amount - amounts;
            // var total_amount = parseFloat(total);
            $('#amount').val(amount);
            // $('#net').val(amount);
            // calculateTotal()
        }

        function calculateRowTotal($obj) {
            var amount = parseInt($('#t_amount').val());
            var percentage = parseInt($('#discount' ).val());
            var paid = parseInt($('#paid').val());
            console.log(paid);
            var amounts =(amount * percentage)/100;
            var total = amount - amounts;
            var remainings = total - paid;
            console.log(remainings);
            var total_amount = parseFloat(remainings);
            var t_amount= parseFloat(total);
            $('#net').val(t_amount);
            $('#balance').val(total_amount);
            // calculateTotal()

        }

        function calculateFatRateType($obj) {
            var amount = parseInt($('#fasst').val());
            // var percentage = parseInt($('#percentages_' ).val());
            // console.log(amount);
            // var amounts =(amount * percentage)/100;
            // var total=amount - amounts;
            // var total_amount = parseFloat(total);
            $('#amount').val(amount);

            // calculateTotal()
        }

        function calculateTotalAmount($obj) {
            var amount = parseInt($('#amount').val());
            var qty = parseInt($('#qty' ).val());
            // var paid = parseInt($('#paid').val());
            console.log(paid);
            var amounts =(amount * qty);
            // var total = amount - amounts;
            // var remainings = total - paid;
            // console.log(amounts);
            var total_amount = parseFloat(amounts);
            $('#t_amount').val(total_amount);
            // calculateTotal()
            // $('#net').val(total_amount);
        }
    </script>
    <script>
        $(document).on('change', '#search-button', function () {
            $.ajax({
                type: "POST",
                url: '{{route("get_department")}}',
                data: $('#department_id').serialize(),
                success: function (response) {
                    var html = 'response';
                    console.log(html);
                    // console.log(response.data.data.emp_id);
                    $("#doctor_id").empty();
                    $("#doctor_id").append("<option value='0'>- select -</option>");
                    $.each(response.response.data, function (i, v) {
                        console.log(v.emp_id);
                        console.log(html);
                        $("#doctor_id").append("<option value='"+v.emp_id+"'>"+v.emp_name+"</option>");
                    })
                }
            });
        });
    </script>
@endsection
