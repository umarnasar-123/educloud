<?php
// <?php
use Carbon\Carbon;
?>
@extends('layout.main')
@section('title', 'Student List')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">@yield('title')</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('clg_dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">@yield('title')</li>
                    <a href="{{ route('college') }}" class="btn btn-success m-l-15"><i class="fa fa-plus-circle"></i>Add New
                        Student </a>

                </ol>
            </div>
        </div>
    </div>


    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-3">
                    <a href="{{ route('clg-all-std-list') }}" class="btn btn-success m-l-15">All Active/In-Active Students
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="{{ route('clg-first-year') }}" class="btn btn-info m-l-15">All Active First Year </a>
                </div>
                <div class="col-md-3">
                    <a href="{{ route('clg-second-year') }}" class="btn btn-primary m-l-15">All Active Second Year </a>
                </div>
                <div class="col-md-3">
                    <a href="{{ route('clg-student-list-not-active') }}" class="btn btn-danger m-l-15">All Not-Active
                        Student </a>
                </div>
            </div>

            <h4 class="card-title m-t-20"> All Active Students List</h4>
            <div class="table-responsive m-t-40">

                <table id="myTable" class="table table-bordered table-striped">

                    <thead>
                        <tr>
                            <th>Id</th>
                            <th>GR No</th>
                            <th>Name</th>
                            <th>Father Name</th>
                            <th>Enrollment Year</th>
                            <th>Program</th>
                            <th>Religion</th>
                            <th>Nationality</th>
                            <th>Last Board</th>
                            <th>Guardian</th>
                            <th>Class</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($student as $key => $students)
                            <tr>
                                <td><a href="{{ url('clg_std_report') }}/{{ $students->id }}">{{ $students->id }} </a></td>
                                <td>{{ $students->gr_no }}</td>
                                <td>{{ $students->name }}</td>
                                <td>{{ $students->f_name }}</td>
                                <td>{{ $students->enrolment_year }}</td>
                                <td>{{ $students['program']->name }}</td>

                                <td>{{ $students->religion }}</td>
                                <td>{{ $students->nationality }}</td>
                                <td>{{ $students->last_board }}</td>
                                <td>{{ $students->guardian }}</td>
                                <td>{{ $students->class }}</td>
                                <td>
                                    @if ($students->status == 'N')
                                        <button class='btn btn-danger'>Non Active</button>
                                    @else
                                        <button class="btn btn-success">Active</button>
                                    @endif
                                </td>
                                <td>
                                    <a class="btn btn-clr" href="{{ url('clg_edit_student') }}/{{ $students->id }} ">
                                        Edit
                                    </a>&nbsp;&nbsp;&nbsp;
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection

@section('script')

    <script src="{{ asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
    <!-- end - This is for export functionality only -->
    <script>
        // $(document).ready(function () {
        //     // Setup - add a text input to each footer cell
        //     $('#example23 tfoot th').each(function () {
        //         var title = $(this).text();
        //         $(this).html('<input type="text" placeholder="Search ' + title + '" />');
        //     });
        //
        // });


        $(document).ready(function() {

            $('#myTable').DataTable({
                dom: 'Bfrtip',
                order: [
                    [0, 'desc']
                ],
                responsive: true,
                "pageLength": 20,
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass(
                'btn btn-primary mr-1');
        });


        // $(document).ready(function() {
        //     // responsive table
        //     // $('#config-table').DataTable({
        //     //     responsive: true
        //     // });
        //     // $('#example23').DataTable({
        //     //     initComplete: function () {
        //     //         // Apply the search
        //     //         this.api()
        //     //             .columns()
        //     //             .every(function () {
        //     //                 var that = this;
        //     //
        //     //                 $('input', this.footer()).on('keyup change clear', function () {
        //     //                     if (that.search() !== this.value) {
        //     //                         that.search(this.value).draw();
        //     //                     }
        //     //                 });
        //     //             });
        //     //     },
        //     //     responsive: true,
        //     //     dom: 'Bfrtip',
        //     //     buttons: [
        //     //         'copy', 'csv', 'excel', 'pdf', 'print'
        //     //     ]
        //     // });
        //     // $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
        // });
    </script>
@endsection
