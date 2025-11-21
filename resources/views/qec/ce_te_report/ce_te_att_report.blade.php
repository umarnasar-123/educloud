@extends('layout.main')
@section('title','Student Evaluation Before Exam Report')

@section('main')

    @php
    $already_selected_value = 2022;
    $earliest_year = 1991;
    @endphp

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Student Evaluation Before Exam Report</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active">Report</li>
                    {{--                    <a href="{{route('gate-entry-create')}}" class="btn btn-info m-l-15"><i class="fa fa-plus-circle"></i>Add New Entry</a>--}}
                </ol>
            </div>
        </div>
    </div>

    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <h4 class="card-title">Summarized Employees Detail Report</h4>
                        <h6 class="card-subtitle">Search Month</h6>
                        <form method="POST" action="{{route('ce-te-report')}}" >
                            @csrf
                            {{--                            <form method="POST" action="{{route('search-attendance-post')}}">--}}
                            {{--                            <input type="hidden" name="id" value="{{$id}}">--}}
                            <div class="row">

                                <div class="col-md-2">
                                    <label>Offer Type:</label>
                                    <div class='input-group mb-3'>
                                        <select class="custom-select select2 form-control " id=""
                                                name="class_offer_type">
                                            <option value="">---Option---</option>
                                            <option value="Fall">Fall</option>
                                            <option value="Spring">Spring</option>
                                            <option value="Summer">Summer</option>

                                        </select>
                                    </div>

                                </div>

                                <div class="col-md-2">
                                    <label>Year:</label>
                                    <div class='input-group mb-3'>

                                        <select class="custom-select select2 form-control " id=""
                                                name="year">
                                            <option value="">---Option---</option>
                                            @foreach (range(date('Y'), $earliest_year) as $x)
                                                <option value="{{$x}}" {{$x === $already_selected_value ? ' selected="selected"' : ''}}>{{$x}}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                </div>
                                <div class="col-md-3">
                                    <label>Project:</label>
                                    <div class='input-group mb-3'>
                                        <select class="custom-select select2 form-control " id="project" name="project_id">
                                            <option value="">---Option---</option>

                                            @foreach ( $project as $campus )
                                                <option
                                                    value="{{ $campus->project_id }}">{{ $campus->project }} - ({{ $campus->project_id }})</option>
                                            @endforeach
                                        </select>
                                    </div>

                                </div>
                                <div class="col-md-3">
                                    <label>Faculty:</label>
                                    <div class='input-group mb-3'>
                                        <select class=" custom-select select2 form-control " id="faculty"
                                                name="faculty_id">
                                            <option value="">---Option---</option>

                                        @foreach ( $faculties as $fac )
                                            <option value="{{ $fac->faculty_id }}">{{ $fac->faculty }} - ({{ $fac->faculty_id }})</option>
                                        @endforeach
                                        </select>
                                    </div>
                                </div>
{{--                                <div class="col-md-3">--}}
{{--                                    <label>Department:</label>--}}
{{--                                    <div class='input-group mb-3'>--}}
{{--                                        <select class=" custom-select select2 form-control "  id="" name="department_id">--}}
{{--                                            <option value="">--- Choose ---</option>--}}

{{--                                        @foreach ( $departments as $depart )--}}
{{--                                            <option--}}
{{--                                                value="{{ $depart->department_id }}">{{ $depart->department_name }} - ({{ $depart->department_id }})</option>--}}
{{--                                        @endforeach--}}
{{--                                        </select>--}}
{{--                                    </div>--}}
{{--                                </div>--}}

                            </div>
                            <div class="row">


                                <div class="col-md-2">
                                    <div class='input-group' style="margin-top: 30px;">
                                                                             <input type="hidden" name="ceReport" value="ceReport">
                                        <button type="submit" name="submit" class="btn btn-info mb-2 d-lg-block m-l-15">
                                            <i class="fa fa-plus-circle"></i>Search
                                        </button>
                                    </div>
                                </div>

                            </div>
                        </form>
                    </div>

                </div>

            </div>
        </div>
    </div>
    @if(isset($programType))
    <div class="row">
        <div class="col-md-12">

            <div class="card">
                <div class="card-body">
                    <h4 class="card-title"></h4>
                    <h6 class="card-subtitle"></h6>
                    <div class="table-responsive m-t-40">
                        <table id="example23"
                               class="display nowrap table table-hover table-striped table-bordered"
                               cellspacing="0" width="100%">
                            <thead>
                            <tr>

                                <th>S.No</th>
                                <th>Roll NO</th>
                                <th>Student Name</th>
                                <th>CE</th>
                                <th>TE</th>
                                <th>Attendance</th>
                                <th>Fee</th>

                            </tr>
                            </thead>
                            <tbody>

                            @foreach( $programType as $key => $row)
                                <tr>
                                    <th>{{$key}}</th>
                                    <th>{{$row->student_id}}</th>
                                    <th>{{$row->student_name}}</th>
                                    <th>@if($row->cstatus == 'Completed') Yes @else No @endif</th>
                                    <th>-</th>
                                    <th>Attendance</th>
                                    <th>Fee</th>

                                </tr>
                            @endforeach

                            </tbody>
                        </table>
                    </div>
                </div>

            </div>


        </div>

    </div>

    @endif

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
    <!-- end - This is for export functionality only -->

    <script>
        $(document).ready(function () {
            // responsive table
            // $('#config-table').DataTable({
            //     responsive: true
            // });
            $('#example23').DataTable({
                dom: 'Bfrtip',
                order: [[0, 'desc']],
                responsive: true,
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
        });

        $(".btnreadmore_data").hide();

        $(".btnreadmore").click(function () {

            var readmorebtn = $(this).text();
            if (readmorebtn == 'Read more') {
                $(this).parent().find('span').show();
                $(this).text('Read less');
            } else {
                $(this).parent().find('span').hide();
                $(this).text('Read more');

            }

        })
    </script>
@endsection
