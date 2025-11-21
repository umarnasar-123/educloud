@extends('layout.main')
@section('title', 'Print Students Attendence')

<style>
    .card {
        border: 1px solid #00c282;
        font: message-box;
        box-shadow: 0 0 5px #00c282;
    }

    .programBadge {
        float: left !important;
        color: #fff !important;
        background: #f5821e !important;
        padding: 2px 20px 2px 4px !important;
        margin-top: 0px !important;
        position: relative !important;
    }

    .programBadge:after {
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

<div class="row page-titles">
    <div class="col-md-6 align-self-center">
        <h4 class="text-themecolor">Print Student Attendence </h4>
    </div>
    <div class="col-md-6 align-self-center text-right">
        <div class="d-flex justify-content-end align-items-center">
            <ol class="breadcrumb">

                <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>

                <li class="breadcrumb-item active">Print Student Attendence </li>
            </ol>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-12">
        <svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
            <symbol id="check-circle-fill" fill="currentColor" viewBox="0 0 16 16">
                <path
                    d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z" />
            </symbol>
            <symbol id="info-fill" fill="currentColor" viewBox="0 0 16 16">
                <path
                    d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm.93-9.412-1 4.705c-.07.34.029.533.304.533.194 0 .487-.07.686-.246l-.088.416c-.287.346-.92.598-1.465.598-.703 0-1.002-.422-.808-1.319l.738-3.468c.064-.293.006-.399-.287-.47l-.451-.081.082-.381 2.29-.287zM8 5.5a1 1 0 1 1 0-2 1 1 0 0 1 0 2z" />
            </symbol>
            <symbol id="exclamation-triangle-fill" fill="currentColor" viewBox="0 0 16 16">
                <path
                    d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z" />
            </symbol>
        </svg>
        @if (session()->has('success'))
        <div class="alert alert-success d-flex align-items-center" role="alert">
            <svg class="bi flex-shrink-0 me-2" style="width: 30px; height: 19px;" role="img"
                aria-label="Success:">
                <use xlink:href="#check-circle-fill" />
            </svg>
            {{ session()->get('success') }}
        </div>
        @endif

        @if ($errors->any())
        <div class="alert alert-danger d-flex align-items-center" role="alert">
            <ul>
                @foreach ($errors->all() as $error)
                <li><svg class="bi flex-shrink-0 me-2" style="margin-top: -2px;" width="23px" height="16px"
                        role="img" aria-label="Danger:">
                        <use xlink:href="#exclamation-triangle-fill" />
                    </svg>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif
    </div>
</div>
<div class="row">
    <div class="col-md-12">

        <div class="card">
            <div class="card-body">
                <ol style="text-justify: auto;font-weight: 600;color: #800000">
                    <li>This page is used to view and download list of student registered in particular semester.</li>
                </ol>
                <div class="row">
                    <div class="col-md-12">

                        <form action="{{ route('prn-std-data-Pdf') }}" id=""
                            class="validation-wizard wizard-circle" method="get" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Search Offer Type</label>
                                        <select class="custom-select form-control select2" required name="offer_type">
                                            <option value="">--- Choose Offer Type ---</option>
                                            @foreach ($offer_type as $offer)
                                            <option value="{{ $offer->a }}"
                                                @if ($offer->a == $offer_type_input) selected @endif>
                                                {{ $offer->a }}
                                            </option>
                                            {{-- <option value="{{$offer->a}}" @if ($faculty_id == $offer->a) selected @endif >{{$offer->a}}</option> --}}
                                            @endforeach
                                        </select>
                                        <div id="searchError" class="alert-danger"></div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Project <span style="color: red;font-size:'20px';">*</span> </label>
                                        <select class="custom-select form-control select2" required name="project_id"
                                            id="project_id">
                                            <option value="">--- Choose Project ---</option>
                                            @foreach ($projects_list as $projects)
                                            <option value="{{ $projects->project_id }}"
                                                @if ($projects->project_id == $project_id_input) selected @endif>
                                                {{ $projects->project }}
                                            </option>
                                            {{-- <option value="{{$item->faculty_id}}" @if ($faculty_id == $item->faculty_id) selected @endif >{{$item->faculty}}</option> --}}
                                            @endforeach
                                        </select>
                                        {{-- <input type="text" style="min-width: 300px;" class="form-control" name="treatment_name" id="treatment_name' + "/> --}}
                                        <div id="searchError" class="alert-danger"></div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Faculty <span style="color: red;">*</span></label>
                                        <select class="custom-select form-control select2" required name="faculty_id"
                                            id="faculty_id">
                                            <option value=" ">--- Select Faculty ---</option>
                                            @foreach ($faculty as $faculty)
                                            <option value="{{ $faculty->faculty_id }}"
                                                @if ($faculty->faculty_id == $faculty_id_input) selected @endif>
                                                {{ $faculty->faculty }}
                                            </option>
                                            {{-- <option value="{{$item->faculty_id}}" @if ($faculty_id == $item->faculty_id) selected @endif >{{$item->faculty}}</option> --}}
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Department</label>
                                        <select class="custom-select form-control select2" name="dept"
                                            id="dept_id">
                                            <option value=" ">-- Select Department ---</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Program</label>
                                        <select class="custom-select form-control select2" name="program" id="program_id">
                                            <option value=" ">-- Select Program ---</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Semester</label>
                                        <select class="custom-select form-control select2" name="sem"
                                            id="sem_id">
                                            <option value=" ">-- Select Semester ---</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-1 m-t-30">
                                    <input type="submit" id="search" value="Print" class="btn btn-clr">
                                </div>

                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
@section('script')

<script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
<script>
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    // Fetch departments based on faculty selection
    $("#faculty_id").on('change', function() {


        let faculty_id = $('#faculty_id').val();

        $.ajax({
            type: "POST",
            url: "{{ route('prn-att-dept-input') }}",
            data: {
                // offer_btn: offer_btn,
                //     project_id: project_id,
                faculty_id: faculty_id
            },

            success: function(data) {
                $("#dept_id").html(data);
            }
        });
    });
    // Fetch programs based on department selection
    $("#dept_id").on('change', function() {
        let dept_id = $('#dept_id').val();
        // alert(dept_id);
        $.ajax({
            type: "POST",
            url: "{{ route('prn-att-prgm-input') }}",
            data: {
                dept_id: dept_id
            },
            success: function(data) {
                $("#program_id").html(data);
            }
        });
    });
    // Fetch programs based on department selection
    $("#program_id").on('change', function() {
        let program_id = $('#program_id').val();
        $.ajax({
            type: "POST",
            url: "{{ route('prn-att-sem-input') }}",
            data: {
                program_id: program_id
            },
            success: function(data) {
                $("#sem_id").html(data);
            }
        });
    });
</script>

@endsection