<?php
// <?php
use Carbon\Carbon;
?>
@extends('layout.main')
@section('title','Add New Exam Session Type')

@section('main')
    <div class="container-fluid" style="background: white;margin-top: -10px;">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor" style="color: darkgreen;" ><b>Add New Exam Session Type</b></h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{route('session/type/list')}}">Session Type List</a></li>
                        <li class="breadcrumb-item active">Add New Exam Session Type</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <div class="row" style="margin-top: 2rem;">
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
                <div class="card-body" style="background: white;">
                    <!-- <h4 class="card-title">Search Studente</h4> -->
                    <h4 class="card-title" style="color: darkgreen;">Sessional Exam Types / Assessment Methods</h4>
                    <hr>
                    <h6 class="card-subtitle" style="color: #9a0c02;">Different exam types like Quiz, Assignment, Presentation, Group Discussion, VIVA, Mid and Final Exam etc are defined here.<br>
                        Teacher can use different combination of exam types for his/her course assessment.</h6>
                    <hr>
                    <form action="{{url('/session/type/store')}}" id="" class="validation-wizard wizard-circle" method="post" enctype="multipart/form-data">
                        @csrf

                        <div class="row">



                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">EXAM TITLE </label>

                                    <input type="text" style="min-width: 300px;" class="form-control"  value="" name="exam_title" id="exam_title"  />

                                    <div id="searchError" class="alert-danger"></div>

                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">TOTAL MARKS </label>

                                    <input type="text" style="min-width: 300px;" class="form-control"  value="" name="total_marks" id="total_marks"  />

                                    <div id="searchError" class="alert-danger"></div>

                                </div>
                            </div>
                            <!-- <div class="col-md-4">
                        <div class="form-group">
                        <label for="exampleInputEmail1">TRANSACTION DATE  </label>
                                    <input type="date" style="min-width: 300px;" class="form-control" name="transaction_date" id="transaction_date' + "/>
                        </div>
                        </div> -->

                        <div class="col-md-1">

                            <div class="form-group" style="margin-top: 0.5rem;">
                                <br>
                                <input style="background-color: #46c48b;" type="submit" class="form-control" value="submit">
                            </div>
                        </div>
                        </div>
                        <!-- <div class="row">
                        <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">EXPENSE DESCRIPTION </label>
                                        <input type="text" style="width:100%;height:100px;" class="form-control" name="expense_description" id="expens_description' + "/>
                                        <div id="searchError" class="alert-danger"></div>
                                    </div>
                                </div>
                        </div> -->

                        {{--                    </div>--}}



                        <!-- <div class="form-group">
                            <input type="submit" class="form-control" value="submit">
                        </div> -->
                    </form>

                </div>
            </div>
        </div>


    </div>


@endsection
@section('script')
    <script>
        {{--function GetDoctor($obj) {--}}
        {{--// console.log($obj.getAttribute('data-row_id'))--}}
        {{--// var row_id = $obj.getAttribute('data-row_id');--}}
        {{--var department_id  =$obj.value;--}}
        {{--console.log(department_id)--}}
        {{--$.ajax({--}}
        {{--type: "POST",--}}
        {{--url: '{{route("get_department")}}',--}}
        {{--headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},--}}
        {{--data: {department_id:department_id},--}}
        {{--success: function (response) {--}}
        {{--console.log(response);--}}
        {{--console.log(response.response);--}}
        {{--$('#doctor_id').val(response.response.data.emp_id);--}}

        {{--//--}}
        {{--// })--}}

        {{--}--}}
        {{--});--}}

        {{--}--}}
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

