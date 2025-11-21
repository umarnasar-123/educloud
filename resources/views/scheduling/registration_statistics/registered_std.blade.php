@extends('layout.main')
@section('title', 'Registered Students List')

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

    <div class="container-fluid" style="background: white;margin-top: -10px;">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor" style="color: darkgreen;"><b>@yield('title')</b></h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">@yield('title')</li>
                        {{-- <a type="button" href="{{route('batch-definition-create')}}" class="btn btn-info m-l-15"><i class="fa fa-plus-circle"></i>Add New Batch</a> --}}
                    </ol>
                </div>
            </div>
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

                            <form action="{{ route('reg-std-list-data-post') }}" id=""
                                class="validation-wizard wizard-circle" method="get" enctype="multipart/form-data">
                                @csrf
                                <div class="row">

                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="exampleInputEmail1">Search Offer Type</label>
                                            <select class="custom-select form-control select2" required name="offer_type">
                                                <option value="">--- Choose Offer Type ---</option>
                                                @foreach ($offer_type as $offer)
                                                    <option value="{{ $offer->a }}"
                                                        @if ($offer->a == $offer_type_input) selected @endif>
                                                        {{ $offer->a }}</option>
                                                    {{-- <option value="{{$offer->a}}" @if ($faculty_id == $offer->a) selected @endif >{{$offer->a}}</option> --}}
                                                @endforeach
                                            </select>
                                            <div id="searchError" class="alert-danger"></div>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Project </label>
                                            <select class="custom-select form-control select2" required name="project_id"
                                                id="project_id">
                                                <option value="">--- Choose Project ---</option>
                                                @foreach ($projects_list as $projects)
                                                    <option value="{{ $projects->project_id }}"
                                                        @if ($projects->project_id == $project_id_input) selected @endif>
                                                        {{ $projects->project }}</option>
                                                    {{-- <option value="{{$item->faculty_id}}" @if ($faculty_id == $item->faculty_id) selected @endif >{{$item->faculty}}</option> --}}
                                                @endforeach
                                            </select>
                                            {{-- <input type="text" style="min-width: 300px;" class="form-control" name="treatment_name" id="treatment_name' + "/> --}}
                                            <div id="searchError" class="alert-danger"></div>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="exampleInputEmail1">Faculty</label>
                                            <select class="custom-select form-control select2" required name="faculty_id"
                                                id="faculty_id">
                                                <option value=" ">--- Select Faculty ---</option>
                                                @foreach ($faculty as $faculty)
                                                    <option value="{{ $faculty->faculty_id }}"
                                                        @if ($faculty->faculty_id == $faculty_id_input) selected @endif>
                                                        {{ $faculty->faculty }}</option>
                                                    {{-- <option value="{{$item->faculty_id}}" @if ($faculty_id == $item->faculty_id) selected @endif >{{$item->faculty}}</option> --}}
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Department</label>
                                            <select class="custom-select form-control select2" name="dept"
                                                id="dept_data">
                                                <option value=" ">-- Select Department ---</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-1 m-t-30">
                                        <input type="submit" id="search" value="Search" class="btn btn-clr">
                                    </div>

                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="row-md-12" style="background-color: white;">
            {{--        <h4>Course Schedule</h4> --}}
            <hr>

            <div class="table-responsive m-t-40">
                <table id="example23" class="display nowrap table table-hover table-striped table-bordered" cellspacing="0"
                    width="100%">
                    <thead class="bg-success text-white">
                        <tr>
                            <th>S.No</th>
                            <th>Offer ID</th>
                            <th>Program</th>
                            <th>Student ID</th>
                            <th>Student Name</th>
                            <th>Father Name</th>
                            <th>DOB</th>
                            <th>Enroll.No</th>
                            <th>Admission Date</th>
                            <th>Class Code</th>
                            <th>Student Cell No</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if (!empty($reg_data))
                            @foreach ($reg_data as $key => $val)
                                <tr>
                                    <td>{{ ++$key }}</td>
                                    <td><span class="badge badge-cyan">{{ $val->offer_id }}</span></td>
                                    <td><span class="programBadge">{{ $val->program }}</span></td>
                                    <td><span class="badge badge-purple">{{ $val->student_id }}</span></td>
                                    <td>{{ $val->student_name }}</td>
                                    <td>  {{$val->father_name}}</td>
                                    <td>  {{date('d-M-Y',strtotime($val->dob))}}</td>
                                    <td>  {{$val->reg_no}}</td>
                                    <td>  {{date('d-M-Y',strtotime($val->admission_date))}}</td>

                                    <td>{{ $val->class_code }}</td>
                                    <td>
                                        <a href="tel:{{ $val->student_cell_no }}">{{ $val->student_cell_no }}
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection


@section('script')

    <script src="{{ asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>

    <!-- start - This is for export functionality only -->
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#example23').DataTable({
                dom: 'Bfrtip',
                order: [
                    [0, 'desc']
                ],
                responsive: true,
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass(
                'btn btn-primary mr-1');
        });

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $("#faculty_id").on('change', function() {

            // let offer_btn = $('#offer_btn').val();
            // let project_id = $('#project_id').val();
            let faculty_id = $('#faculty_id').val();

            $.ajax({
                type: "POST",
                url: '{{ route('reg-std-list-post') }}',
                data: {
                    // offer_btn: offer_btn,
                    //     project_id: project_id,
                    faculty_id: faculty_id
                },

                success: function(data) {
                    $("#dept_data").html(data);
                }
            });
        });
    </script>

@endsection
