<?php
// <?php
use Carbon\Carbon;
?>
@extends('layout.main')
@section('title', 'Hostel Related Reports')

<style>
    .hostel-card label {
        font-weight: 600;
    }

    .card {
        border: 1px solid #00c282;
        font: message-box;
        box-shadow: 0 0 5px #00c282;
    }

    .bestSellerRgt {
        float: left !important;
        color: #fff !important;
        background: #f5821e !important;
        padding: 0px 20px 0px 4px !important;
        margin-top: 0px !important;
        position: relative !important;
    }

    .bestSellerRgt:after {
        content: '';
        width: 0;
        height: 0;
        top: 0;
        position: absolute;
        right: 0;
        border-right: 13px solid #fff;
        border-top: 13px solid transparent;
        border-bottom: 13px solid transparent;
    }
</style>

@section('main')
    <div class="container-fluid" style="background-color: white;margin-top: -10px;">
        <div class="row page-titles">
            <div class="col-md-6 align-self-center">
                <h4 class="text-themecolor">@yield('title')</h4>
            </div>
            <div class="col-md-6 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">

                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ url('transport_related') }}">@yield('title')</a></li>
                        {{-- <li class="breadcrumb-item"> --}}
                        {{-- Transport Dr Balance Reports</li> --}}
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <br>
    <div class="row">
        <div class="col-12">
            @if (session()->has('success'))
                <div class="alert alert-success">
                    {{ session()->get('success') }}
                </div>
            @endif

            @if (session()->has('errors'))
                <div class="alert alert-danger">
                    {{ session()->get('errors') }}
                </div>
            @endif
        </div>
    </div>

    <div class="row">

        <div class="col-12">

            <div class="card hostel-card">
                <div class="card-body" style="background:white;">
                    <!-- <h4 class="card-title">Search Studente</h4> -->

                    <form action="{{ url('/hostel/active/students') }}" id=""
                        class="validation-wizard wizard-circle" method="get" enctype="multipart/form-data">
                        @csrf
                        <div class="row">

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">HOSTEL PROJECT NAME </label>

                                    {{-- <input type="text" style="min-width: 300px;" readonly class="form-control"  value="MC" name="prpject_short_name" id="prpject_short_name"  /> --}}
                                    <select class=" custom-select form-control select2" required id=""
                                        name="searchsprojectname">

                                        <option value="">--------- Choose Hostel Project ------</option>
                                        @foreach ($projects as $project)
                                            <option value="{{ $project->project_id }}">{{ $project->project }}</option>
                                        @endforeach
                                    </select>
                                    <div id="searchError" class="alert-danger"></div>

                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">HOSTEL NAME </label>

                                    <select class=" custom-select form-control select2" required id=""
                                        name="searchshosportname">

                                        <option value="">--------- Choose Hostel---------</option>
                                        @foreach ($hostels_types as $hostels_type)
                                            <option value="{{ $hostels_type->hostel_id }}">{{ $hostels_type->hostel_name }}
                                            </option>
                                        @endforeach
                                    </select>

                                    <div id="searchError" class="alert-danger"></div>

                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">FACULTY </label>

                                    {{-- <input type="text" style="min-width: 300px;" class="form-control"  value="" name="fee_amount" id="fee_amount"  /> --}}
                                    <select class=" custom-select form-control select2" id="searchstransportfaculty"
                                        name="searchstransportfaculty">

                                        <option value="">--------- Choose Faculty ---------</option>
                                        @foreach ($faculties as $transport)
                                            <option value="{{ $transport->faculty_id }}">{{ $transport->faculty }}</option>
                                        @endforeach
                                    </select>
                                    <div id="searchError" class="alert-danger"></div>

                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">FROM </label>
                                    <input type="date" style="min-width: 300px;" class="form-control" name="from_date"
                                        id="from_date" />
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">TO </label>
                                    <input type="date" style="min-width: 300px;" class="form-control" name="to_date"
                                        id="to_date" />
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>

                        </div>

                        <div class="row">
                            <div class="col-md-4"></div>
                            &nbsp;&nbsp; <input type="submit" class="btn btn-success" name="blnc_actv_std"
                                value="Hostel Balances Active Students">
                            &nbsp;&nbsp;<input type="submit" class="btn btn-info" name="blnc_actv_std"
                                value="Hostel Dr Balances Students">
                            {{-- &nbsp;&nbsp;<input type="submit" class="btn btn-info"  name="blnc_actv_std" value="Hostel Dr Balances With Pic"> --}}
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>


@endsection
@section('script')
    <script>
        {{-- function GetDoctor($obj) { --}}
        {{-- // console.log($obj.getAttribute('data-row_id')) --}}
        {{-- // var row_id = $obj.getAttribute('data-row_id'); --}}
        {{-- var department_id  =$obj.value; --}}
        {{-- console.log(department_id) --}}
        {{-- $.ajax({ --}}
        {{-- type: "POST", --}}
        {{-- url: '{{route("get_department")}}', --}}
        {{-- headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')}, --}}
        {{-- data: {department_id:department_id}, --}}
        {{-- success: function (response) { --}}
        {{-- console.log(response); --}}
        {{-- console.log(response.response); --}}
        {{-- $('#doctor_id').val(response.response.data.emp_id); --}}

        {{-- // --}}
        {{-- // }) --}}

        {{-- } --}}
        {{-- }); --}}

        {{-- } --}}
        $(document).on('change', '#search-button', function() {
            $.ajax({
                type: "POST",
                url: '{{ route('get_department') }}',
                data: $('#department_id').serialize(),
                success: function(response) {
                    var html = 'response';
                    console.log(html);
                    // console.log(response.data.data.emp_id);
                    $("#doctor_id").empty();
                    $("#doctor_id").append("<option value='0'>- select -</option>");
                    $.each(response.response.data, function(i, v) {
                        console.log(v.emp_id);
                        console.log(html);
                        $("#doctor_id").append("<option value='" + v.emp_id + "'>" + v
                            .emp_name + "</option>");
                    })
                }
            });
        });
    </script>
@endsection
