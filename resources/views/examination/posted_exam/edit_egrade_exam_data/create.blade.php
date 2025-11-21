<?php
// <?php
use Carbon\Carbon;
?>
@extends('layout.main')
@section('title','Edit E-Grade Exam Data ')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Edit E-Grade Exam Data </h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item">Edit E-Grade Exam Data </li>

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

                    <form action="#" id="" class="validation-wizard wizard-circle" method="post" enctype="multipart/form-data">
                        @csrf

                        <div class="row">



                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">COURSE TITLE </label>
                                    <select class="custom-select form-control" name="faculty_id" id="faculty_id">
                                        <option value="">--- Choose ---</option>
                                        @foreach($data as $key => $row)
                                            <option value="{{$row->course_id}}">{{$row->course_title}}</option>
                                        @endforeach
                                    </select>

                                    <div id="searchError" class="alert-danger"></div>

                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">OFFER TYPE </label>

                                    <input type="text"  class="form-control"  value="" name="total_marks" id="total_marks"  />

                                    <div id="searchError" class="alert-danger"></div>

                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">SEMESTER ID  </label>
                                    <input type="text"  class="form-control" name="transaction_date" id="transaction_date' + "/>
                                </div>
                            </div>
                            {{--                            <div class="col-md-3">--}}
                            {{--                                <div class="form-group">--}}
                            {{--                                    <label for="exampleInputEmail1">ENTRY DATE  </label>--}}
                            {{--                                    <input type="hidden" style="min-width: 300px;" class="form-control" name="other_grade" id="other_grade" value="E"/>--}}
                            {{--                                </div>--}}
                            {{--                            </div>--}}
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">EXAM DATE  </label>
                                    <input type="date"  class="form-control" name="other_grade" id="other_grade" value="E"/>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">OBTAINED   </label>
                                    <input type="text"  class="form-control" name="other_grade" id="other_grade" value="E"/>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">TOTAL   </label>
                                    <input type="text"  class="form-control" name="other_grade" id="other_grade" value="E"/>
                                </div>
                            </div>
                            <div class="form-group">
                                <br>
                                <input type="submit"  class=" btn btn-primary form-control" value="submit">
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

