@extends('layout.main')
@section('title', 'Exam Time Table')

<style>
    .card {
        border: 1px solid #00c282;
        font: message-box;
        box-shadow: 0 0 5px #00c282;
    }

    .offerBadge {
        float: left !important;
        color: #fff !important;
        background: #f5821e !important;
        padding: 4px 20px 4px 4px !important;
        margin-top: 0px !important;
        position: relative !important;
        font-size: 14px;
    }

    .offerBadge:after {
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

    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->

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
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row" style="margin-top: 2rem;">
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

        <div class="col-md-12">
            <div class="card">

                <div class="card-body" style="background: white;">
                    <div class="table-responsive">

                        @if ($examTimetable->isNotEmpty())
                            <a href="{{ route('time-table-inner-create', ['exam_id' => $examTimetable->first()->exam_id]) }}"
                                class="btn btn-clr">Create New</a>
                        @endif


                        <table id="courseReport" class="display nowrap table table-hover table-striped table-bordered"
                            cellspacing="0" width="100%">
                            <thead class="bg-success text-white">
                                <tr>
                                    <th class="text-nowrap">S.No</th>
                                    <th class="text-nowrap">Exam ID</th>
                                    <th class="text-nowrap">Session No.</th>
                                    <th class="text-nowrap">Offer No.</th>
                                    <th class="text-nowrap">Offer Batch</th>
                                    <th class="text-nowrap">Course ID</th>
                                    <th class="text-nowrap">Course Title</th>
                                    <th class="text-nowrap">Section</th>
                                    <th class="text-nowrap">Exam Date</th>
                                    <th class="text-nowrap">Entry User</th>
                                    <th class="text-nowrap">Exam Time</th>
                                    <th class="text-nowrap">Program</th>
                                    {{-- <th class="text-nowrap">Emp</th> --}}
                                    <th class="text-nowrap">Edit By</th>
                                    <th class="text-nowrap">Room</th>
                                    <th class="text-nowrap">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($examTimetable as $key => $reports)
                                    <tr>
                                        <td class="text-nowrap">{{ ++$key }}</td>
                                        <td class="text-nowrap">{{ $reports->exam_id }}</td>
                                        <td class="text-nowrap">{{ $reports->session_no }}</td>
                                        <td class="text-nowrap">
                                            <span class="badge badge-cyan">{{ $reports->offer_no }}</span>
                                        </td>
                                        <td class="text-nowrap">{{ $reports->class_code ?? '' }}</td>
                                        <td class="text-nowrap"><span class="offerBadge">{{ $reports->course_id }}</span>
                                        </td>
                                        <td class="text-nowrap">{{ $reports->course_title }}</td>
                                        <td class="text-nowrap">{{ $reports->section ?? '' }}</td>
                                        <td class="text-nowrap">
                                            {{ isset($reports->exam_date) ? date('d-M-Y', strtotime($reports->exam_date)) : '' }}
                                        </td>
                                        <td class="text-nowrap">{{ $reports->entry_user }}</td>
                                        <td class="text-nowrap">{{ $reports->exam_time }}</td>
                                        <td class="text-nowrap">{{ $reports->program_id }}</td>
                                        <td class="text-nowrap">{{ $reports->emp_id }}</td>
                                        <td class="text-nowrap">{{ $reports->room_no }}</td>
                                        <td class="text-nowrap">
                                            <a class="btn btn-sm btn-clr"
                                                href="{{ route('time-table-inner-edit', ['exam_id' => $reports->exam_id, 'session_no' => $reports->session_no, 'offer_no' => $reports->offer_no]) }}">
                                                Edit
                                            </a>
                                            <a class="btn btn-sm btn-danger delete-exam-child" href="#"
                                                data-id="{{ $reports->exam_id }}">Delete
                                            </a>

                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

<?php
$startdate = date('Y/m/d', strtotime('-20 days'));
$prevous = date('Y-m-', strtotime('-1 months', strtotime($startdate))) . '-21';
$end = date('Y-m', strtotime('-0 months', strtotime($startdate))) . '-20';

$todate = date('dd-mm-yy');

?>
@section('script')
    <script src="{{ asset('assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>

    <!-- start - This is for export functionality only -->
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Include select2 CSS and JS files -->
    {{-- <link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script> --}}
    <!-- start - This is for export functionality only -->
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
    <script src="https://cdn.datatables.net/searchbuilder/1.6.0/js/dataTables.searchBuilder.min.js"></script>
    <script src="https://cdn.datatables.net/datetime/1.5.1/js/dataTables.dateTime.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.colVis.min.js"></script>


    <script>
        $(document).on('click', '.delete-exam-child', function(e) {
            e.preventDefault();

            let examId = $(this).data('id'); // Get exam_id from button
            let url = "{{ route('delete-time-table-header-child') }}"; // Route ka URL

            if (confirm('Are you sure you want to delete this exam?')) {
                $.ajax({
                    url: url,
                    type: "POST",
                    data: {
                        exam_id: examId,
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(response) {
                        if (response.success) {
                            alert(response.message);
                            location.reload(); // Page reload karein ya row delete karein
                        } else {
                            alert('Failed to delete exam');
                        }
                    },
                    error: function() {
                        alert('Error occurred. Try again!');
                    }
                });
            }
        });

        $('#courseReport').DataTable({
            ordering: true,
            dom: 'Blfrtip',
            // buttons: [{
            //     extend: 'colvis',
            //     collectionLayout: 'dt-button-collection fixed columns',
            //     collectionTitle: 'Column visibility control'
            // }],

            language: {
                searchBuilder: {
                    title: {
                        0: 'Filter',
                        _: 'Filter (%d)'
                    }
                },
                // dom: 'Bfrtip',
            },
            columnDefs: [{
                // searchBuilderTitle: 'Job',
                // targets: [1]
            }],

            initComplete: function() {
                let myArray = ["S.No", "Exam ID", "Session No.", "Offer No.", 'Offer Batch', 'Course ID',
                    'Course Title', 'Section', 'Exam Date', 'Entry User', 'Exam Time', 'Program', 'Edit By',
                    'Room', 'Action'
                ];
                let lastIndex = -1;
                this.api().columns().every(function(index) {

                    if (myArray[index] == 'Action' || index == 14) {
                        return;
                    }

                    function removeBrTags(inputText) {
                        return inputText.replace(/<br>/g, '');
                    }
                    let column = this;
                    let select = $('<select class="select2"><option value="">' + myArray[
                            index] + '</option></select>')
                        .appendTo($(column.header()).empty())
                        .on('change', function() {
                            let val = $.fn.dataTable.util.escapeRegex(
                                $(this).val()
                            );
                            var cleanedText = removeBrTags(val);
                            column
                                .search(cleanedText ? '^' + cleanedText + '$' : '',
                                    true, false)
                                .draw();
                        });
                    $('.select2').select2({
                        width: '100%'
                    });

                    column.data().unique().sort().each(function(d, j) {
                        select.append('<option value="' + d + '">' + d +
                            '</option>')
                    });
                });
            }
        });

        // MAterial Date picker
        $('#mdate').bootstrapMaterialDatePicker({
            weekStart: 0,
            time: false
        });
        $('#date-format').bootstrapMaterialDatePicker({
            format: 'dddd DD MMMM YYYY - HH:mm'
        });
        $('#min-date').bootstrapMaterialDatePicker({
            format: 'DD/MM/YYYY HH:mm',
            minDate: new Date()
        });

        $(document).ready(function() {
            $('#example23').DataTable({
                responsive: false,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });

            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass(
                'btn btn-primary mr-1');
        });

        $(document).ready(function() {
            $('#courseReport1').DataTable({
                responsive: false,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });

            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass(
                'btn btn-primary mr-1');
        });


        $(document).ready(function() {
            $('#example24').DataTable({
                responsive: false,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });

            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass(
                'btn btn-primary mr-1');
        });


        $(document).ready(function() {
            {{-- $(".singledate1").datepicker({ --}}
            {{--    dateFormat: 'dd-mm-yy', --}}

            {{-- }).datepicker("setDate", '<?= $prevous ?>'); --}}

            {{-- $( ".singledate2" ).datepicker({ dateFormat: 'dd-mm-yy' }).datepicker("setDate", '<?= date('d-m-Y') ?>'); --}}

            $('.singledate1').daterangepicker({
                singleDatePicker: true,
                showDropdowns: true,
                dateFormat: 'mm/dd/yy'
            });

            $('.singledate2').daterangepicker({
                singleDatePicker: true,
                showDropdowns: true
            });

            $('.clockpicker').clockpicker({
                donetext: 'Done',
            }).find('input').change(function() {
                console.log(this.value);
            });
        });


        // $("#btn_loading").on('click',function (){
        //
        //     alert('loading');
        //     $("#summarize_loding").submit();
        //     $("#loading_2").show();
        //
        // })
    </script>

@endsection
