@extends('layout.main')
@section('title', 'Exam Time Table Edit')

@php
    use Carbon\Carbon;
@endphp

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

    {{-- <div class="row" style="margin-top: 2rem;">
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
    </div> --}}

    <div class="row mt-5">

        <div class="col-12">

            <div class="card">

                <div class="card-body" style="background: white;">
                    <div class="table-responsive">
                        <button onclick="window.history.back()" class="btn btn-clrs btn-sm">Back</button>

                        <form id="exam_time_table_edit" class="form pt-3">
                            @csrf
                            <input type="hidden" name="exam_id" value="{{ $rows->exam_id }}">
                            <input type="hidden" name="row_id" value="{{ $rows->row_id }}">

                            <h4>Exam ID: <span class="badge badge-cyan">{{ $exam_id }}</span></h4>

                            <div class="row mb-2 align-items-center border pt-0 py-2 rounded"
                                style="border-bottom: 10px solid #00c292 !important;">
                                <div class="col-md-12">
                                    <h6 class="mb-2 border-bottom py-3 px-2 mt-0 text-white rounded-top"
                                        style="background-color: #00c292;font-weight:600;font-size:16px;">@yield('title')
                                    </h6>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="from_date" class="form-control-label">Session No</label>
                                        <div class="input-group mb-3">
                                            <input type="text" class="form-control date" name="session_no"
                                                value="{{ $rows->session_no }}">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="offer_no" class="form-control-label">Offer No.</label>
                                        <div class="input-group mb-3">
                                            <input type="text" class="form-control date" name="offer_no"
                                                value="{{ $rows->offer_no }}" readonly>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Course Id</label>
                                        <input class="form-control" type="text" name="course_id" id="course_id"
                                            value="{{ $rows->course_id }}" readonly>
                                    </div>
                                </div>

                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Course Title</label>
                                        <input class="form-control" type="text" name="course_title" id="course_title"
                                            value="{{ $rows->course_title }}" readonly>
                                    </div>
                                </div>

                                {{-- <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="exam_date">Exam Date</label>
                                        <input class="form-control" type="date" name="exam_date" id="exam_date"
                                            value="{{ date('Y-m-d', strtotime($rows->exam_date)) }}">
                                    </div>
                                </div> --}}


                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="exam_date">Exam Date</label>
                                        {{-- <input class="form-control" type="date" name="exam_date" id="exam_date"
                                            value="{{ isset($rows->exam_date) ? date('Y-m-d', strtotime($rows->exam_date)) : date('Y-m-d') }}"> --}}
                                        <input class="form-control" type="date" name="exam_date" id="exam_date"
                                            value="{{ isset($rows->exam_date) && !empty($rows->exam_date) ? date('Y-m-d', strtotime($rows->exam_date)) : '' }}">
                                        <button class="btn btn-sm btn-danger mt-2" type="button"
                                            onclick="document.getElementById('exam_date').value = '';">Clear Date </button>

                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="exam_time">Exam Time (From - To)</label>
                                        <input class="form-control" type="text" name="exam_time" id="exam_time"
                                            value="{{ $rows->exam_time }}" required>
                                    </div>
                                </div>

                                {{-- <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="exam_time">Exam Time (From - To)</label>
                                        <input class="form-control" type="text" name="exam_time" id="exam_time"
                                            value="{{ $rows->exam_time }}" placeholder="HH:MM - HH:MM">
                                    </div>
                                </div> --}}

                                <div class="col-md-1">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Program</label>
                                        <input class="form-control" type="text" name="program_id" id="program_id"
                                            value="{{ $rows->program_id }}" readonly disabled>
                                    </div>
                                </div>

                                {{-- <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Employee</label>
                                        <select class="custom-select select2 form-control" required name="employees"
                                            id="employees">
                                            <option value="">--- Select Employees ---</option>
                                            @foreach ($employees as $employee)
                                                <option value="{{ $employee->emp_id }}"
                                                    {{ isset($rows->emp_id) && $rows->emp_id == $employee->emp_id ? 'selected' : '' }}>
                                                    {{ $employee->emp_name }} - ( {{ $employee->emp_id }} )
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div> --}}

                                <div class="col-md-1">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Room No</label>
                                        <input type="text" class="form-control" name="room_no" id="room_no"
                                            value="{{ $rows->room_no }}">
                                    </div>
                                </div>

                                <div class="col-md-1 mt-4">
                                    <div class="form-group">
                                        <button type="submit" id="save" name="submitbtn" value="1"
                                            class="btn btn-clr">
                                            Save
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

@endsection

<?php
$startdate = date('Y/m/d', strtotime('-20 days'));
$prevous = date('Y-m-', strtotime('-1 months', strtotime($startdate))) . '-21';
$end = date('Y-m', strtotime('-0 months', strtotime($startdate))) . '-20';

$todate = date('dd-mm-yy');

?>
@section('script')
    <script src="{{ asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('/public/assets/node_modules/popper/popper.min.js') }}"></script>
    <script src="{{ asset('/public/assets/node_modules/bootstrap/dist/js/bootstrap.min.js') }}"></script>

    <script src="{{ asset('public/assets/node_modules/popper/popper.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/bootstrap/dist/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/clockpicker/dist/jquery-clockpicker.min.js') }}"></script>

    <script src="{{ asset('public/assets/node_modules/icheck/icheck.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/icheck/icheck.init.js') }}"></script>

    <script src="{{ asset('public/assets/node_modules/moment/moment.js') }}"></script>
    <script
        src="{{ asset('public/assets/node_modules/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js') }}">
    </script>
    <!-- Clock Plugin JavaScript -->
    <script src="{{ asset('public/assets/node_modules/clockpicker/dist/jquery-clockpicker.min.js') }}"></script>

    <!-- Date Picker Plugin JavaScript -->
    <script src="{{ asset('public/assets/node_modules/bootstrap-datepicker/bootstrap-datepicker.min.js') }}"></script>
    <!-- Date range Plugin JavaScript -->
    <script src="{{ asset('public/assets/node_modules/timepicker/bootstrap-timepicker.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/bootstrap-daterangepicker/daterangepicker.js') }}"></script>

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
        $(document).ready(function() {
            // $('#exam_time_table_edit').submit(function(e) {
            //     e.preventDefault(); // Default form submit rokna

            //     Swal.fire({
            //         title: "Are you sure?",
            //         text: "You want to save the data!",
            //         icon: "warning",
            //         showCancelButton: true,
            //         confirmButtonColor: "#3085d6",
            //         cancelButtonColor: "#d33",
            //         confirmButtonText: "Yes, save it!"
            //     }).then((result) => {
            //         if (result.isConfirmed) {
            //             var formData = new FormData(this);

            //             $.ajax({
            //                 url: "{{ route('time-table-inner-edit-save') }}",
            //                 type: "POST",
            //                 data: formData,
            //                 processData: false,
            //                 contentType: false,
            //                 headers: {
            //                     'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
            //                         'content') // CSRF Token agar required ho
            //                 },
            //                 success: function(response) {
            //                     if (response.success) {
            //                         Swal.fire("Saved!", response.message, "success");

            //                         // Form ke andar sirf updated fields reload karna
            //                         $.ajax({
            //                             url: window.location.href,
            //                             success: function(data) {
            //                                 let updatedForm = $(data).find(
            //                                         "#exam_time_table_edit")
            //                                     .html();
            //                                 $("#exam_time_table_edit").html(
            //                                     updatedForm);
            //                             }
            //                         });
            //                     } else {
            //                         Swal.fire("Error!", response.message, "error");
            //                     }
            //                 },
            //                 error: function(xhr) {
            //                     Swal.fire("Error!", "Something went wrong!", "error");
            //                 }
            //             });
            //         }
            //     });
            // });

            $('#exam_time_table_edit').submit(function(e) {
                e.preventDefault(); // Default form submit rokna

                Swal.fire({
                    title: "Are you sure?",
                    text: "You want to save the data!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Yes, save it!"
                }).then((result) => {
                    if (result.isConfirmed) {
                        var formData = new FormData(this);

                        $.ajax({
                            url: "{{ route('time-table-inner-edit-save') }}",
                            type: "POST",
                            data: formData,
                            processData: false,
                            contentType: false,
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                                    'content') // CSRF Token agar required ho
                            },
                            success: function(response) {
                                if (response.success) {
                                    // Success message ko div ke andar dikhana
                                    $(".alert-success")
                                        .remove(); // Pehle se koi success message ho to remove karo
                                    $(".col-12").prepend(
                                        `<div style="" class="alert alert-success">${response.message}</div>`
                                    );

                                    // Form ke andar sirf updated fields reload karna
                                    $.ajax({
                                        url: window.location.href,
                                        success: function(data) {
                                            let updatedForm = $(data).find(
                                                    "#exam_time_table_edit")
                                                .html();
                                            $("#exam_time_table_edit").html(
                                                updatedForm);
                                        }
                                    });
                                } else {
                                    Swal.fire("Error!", response.message, "error");
                                }
                            },
                            error: function(xhr) {
                                Swal.fire("Error!", "Something went wrong!", "error");
                            }
                        });
                    }
                });
            });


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
            $('#courseReport').DataTable({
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
