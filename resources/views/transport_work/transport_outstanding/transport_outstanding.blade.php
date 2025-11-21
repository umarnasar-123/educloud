<?php
// <?php
use Carbon\Carbon;
?>
@extends('layout.main')
@section('title','Add New Transport Station')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Add New Transport Station</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>

                    <li class="breadcrumb-item">Add New Transport Station</li>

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

                    <form action="{{route('save_transport_station')}}" id="" class="validation-wizard wizard-circle" method="post" enctype="multipart/form-data">
                        @csrf

                        <div class="row">


                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">TRANSPORT PROJECT NAME  </label>

                                    <input type="text" style="min-width: 300px;" class="form-control"  value="Main Campus" name="fee_amount" id="campus"  />

                                    <div id="searchError" class="alert-danger"></div>

                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">TRANSPORT NAME </label>

                                    <select class=" custom-select form-control select2" required id="t_name" name="transport_id" >

                                        <option value="">--- Choose ---</option>
                                        @foreach($transports as $transport)
                                            <option value="{{$transport->transport_id}}" >{{$transport->transport_name}}</option>
                                        @endforeach
                                    </select>

                                    <div id="searchError" class="alert-danger"></div>

                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">FACULTY </label>

                                    {{--                                    <input type="text" style="min-width: 300px;" class="form-control"  value="" name="fee_amount" id="fee_amount"  />--}}
                                    <select class=" custom-select form-control select2" required id="t_name" name="transport_id" >

                                        <option value="">--- Choose ---</option>
                                        @foreach($faculties as $transport)
                                            <option value="{{$transport->faculty_id}}" >{{$transport->faculty}}</option>
                                        @endforeach
                                    </select>
                                    <div id="searchError" class="alert-danger"></div>

                                </div>
                            </div>
                            <!-- <div class="col-md-4">
                        <div class="form-group">
                        <label for="exampleInputEmail1">TRANSACTION DATE  </label>
                                    <input type="date" style="min-width: 300px;" class="form-control" name="transaction_date" id="transaction_date' + "/>
                        </div>
                        </div> -->




                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">STATUS </label>

                                    {{--                                    <input type="text" style="min-width: 300px;" class="form-control"  value="" name="fee_amount" id="fee_amount"  />--}}
                                    <select class=" custom-select form-control select2" required id="t_name" name="status_id" >

                                        <option value="Active">Active</option>
                                            <option value="Left" >Left</option>
                                    </select>
                                    <div id="searchError" class="alert-danger"></div>

                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">TO DATE  </label>

                                    <input type="date" style="min-width: 300px;" class="form-control"  value="Main Campus" name="to_date" id="campus"  />

                                    <div id="searchError" class="alert-danger"></div>

                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">FROM DATE  </label>

                                    <input type="date" style="min-width: 300px;" class="form-control"  value="Main Campus" name="from_date" id="campus"  />

                                    <div id="searchError" class="alert-danger"></div>

                                </div>
                            </div>
                        </div>

{{--                </div>--}}
                        <div class="form-group">
                            <br>
                            <input type="submit" class="form-control" value="submit">
                        </div>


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

