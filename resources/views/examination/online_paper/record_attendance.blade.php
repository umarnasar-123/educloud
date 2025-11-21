<?php
// <?php
use Carbon\Carbon;
?>

@extends('layout.main')
@section('title', 'Add New Attendance')

@section('main')

    <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
        <div class="modal-dialog" role="document">
            <div class="modal-content">

                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <!-- Popup Content -->
                    <p>Attendance Mark Succesfully</p>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <!-- Additional buttons or actions if needed -->
                </div>

            </div>
        </div>
    </div>

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">@yield('title')</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item">@yield('title')</li>

                </ol>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            {{--            @if ($success) --}}
            {{--                <div class="alert alert-success"> --}}
            {{--                    {{$success}} --}}
            {{--                </div> --}}
            {{--            @endif --}}

            {{--            @if ($errors) --}}
            {{--                <div class="alert alert-danger"> --}}
            {{--                    {{ $errors}} --}}
            {{--                </div> --}}
            {{--            @endif --}}
        </div>
    </div>

    <div class="row">
        {{--        <img id="loader" src="{{url('/public/assets/images/loader_gif.gif')}}" alt=""> --}}

        <div class="col-12">

            <div class="card">
                <div class="card-body" style="background: white;">
                    <h2>
                        {{ $course_title->course_title }}
                    </h2>
                    <div class="row">
                        <div class="col-md-8">
                            <h6>To Enter New Attendance put the Attendance Date and Class/Occurrence and Sessions/Hourse and
                                press the Record New Attendance Now Button.
                            </h6>
                            <h6>Click on already enter attendance date link to view or modify existing Attendance.</h6>
                            <hr>
                        </div>

                        <div class="col-md-4">

                            <form method="POST" action="{{ route('record_attendace_barcode') }}" target="_blank">
                                @csrf
                                <input type="hidden" name="offer_id" value="{{ $course_title->offer_id }}">
                                <input type="hidden" name="offer_no" value="{{ $offer_no }}">
                                <input type="hidden" name="teacher_id" value="{{ $course_title->emp_id }}">
                                <input type="hidden" name="course_id" value="{{ $course_title->course_id }}">
                                <input type="hidden" name="occurance" value="{{ $result[0]->occurance }}">
                                <input type="hidden" name="session" value="{{ $result[0]->sessions }}">
                                <input type="hidden" name="room_name" value="{{ $result[0]->room_id }}">
                                <button type="submit" class="btn btn-primary">Generate QR Code For Attendance</button>

                            </form>

                        </div>
                    </div>
                    <h4>Enter New Attendance</h4>
                    {{-- <div class="alert alert-success" id="success-alert">
                        <button type="button" class="close" data-dismiss="alert">x</button>
                        <strong>Success! </strong> Attendance Status change successfully.
                    </div>
                    <br> --}}
                    <hr>

                    <div class="row">
                        <div class="col-md-2">
                            <input type="hidden" value="{{ $offer_no }}" id="offer_no" name="offer_no">
                            <input type="hidden" value="{{ $dates }}" id="dates" name="dates">
                            <input type="hidden" value="{{ $occurance }}" id="occurance" name="occurance">
                            <input type="hidden" value="{{ $course_title->emp_id }}" id="emp_id" name="emp_id">
                            <button class="col-md-8 btn btn-danger" onclick="allStudentDelete();">Delete All</button>
                        </div>
                        <div class="col-md-2">
                            <input type="hidden" value="{{ $offer_no }}" id="offer_no" name="offer_no">
                            <input type="hidden" value="{{ $dates }}" id="dates" name="dates">
                            <input type="hidden" value="{{ $occurance }}" id="occurance" name="occurance">
                            {{--                        <button class="col-md-8 btn btn-outline-danger" onclick="allStudentAbsent();">Mark All Absent</button> --}}
                            <button id="markAbsent" class="col-md-8 btn btn-outline-danger">Mark All Absent</button>
                        </div>
                        <div class="col-md-2">
                            {{--                        <button class="col-md-8 btn btn-outline-success" onclick="allStudentPresent();">Mark All Present</button> --}}
                            <button id="markPresent" class="col-md-8 btn btn-outline-success">Mark All Present</button>
                        </div>
                    </div>
                    <hr>
                    <!-- <h4 class="card-title">Search Studente</h4> -->
                    <div class="row">
                        <div class="col-md-12">
                            <div style="background-color: #105B2F;height: 45px;">

                                <p style="color: transparent;height: 0px;">as</p>
                                <p style="color: white;margin-left:5px;">
                                    Already Entered Attendance
                                </p>
                            </div>
                            <input type="hidden" name="role_id" id="" value="">

                            <form method="post" action="{{ route('mark-students-attendance') }}">
                                @csrf

                                <input type="hidden" name="offer_no" value="{{ decrypt(request('offer_no')) }}">
                                <div class="table-responsive">
                                    <table class="table color-bordered-table success-bordered-table">
                                        <thead>
                                            <tr>
                                                {{-- <th><input type="checkbox" id="checkedAll"></th> --}}
                                                <th>Sno</th>
                                                <th>Student ID</th>
                                                <th>Student Name</th>
                                                <th>Attendance date</th>
                                                <th>Hrs</th>
                                                <th>Occurance</th>
                                                <th>Balance</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tr>
                                            @php $i = 1; @endphp
                                            @if (count($result))
                                                @foreach ($result as $key => $val)

                                                    {{-- <td><input type="checkbox" class="checkSingle"></td> --}}
                                                    <td>{{ ++$key }}</td>
                                                    <td>{{ $val->student_id }}</td>
                                                    <td>{{ $val->student_name }}</td>
                                                    <td>{{ date('d-m-Y', strtotime($val->attendance_date)) }}</td>
                                                    <td>1</td>
                                                    <td>{{ $val->occurance }}</td>
                                                    <td>{{ $val->balance_amt }}</td>

                                                    <td>
                                                        {{-- <select class="custom-select form-control" onchange="updateAttendance(this);" id="project_{{++$key}}" name="attendance[]" data-rowid="{{$val->row_id}}"> --}}
                                                        <select class="custom-select form-control"
                                                            name="attendance[{{ $i }}][att]"
                                                            data-rowid="{{ $val->row_id }}">
                                                            <option value="">N/A</option>
                                                            <option value="P"
                                                                {{ $val->attendance_status == 'P' ? "selected='true'" : '' }}>
                                                                Present</option>
                                                            <option value="A"
                                                                {{ $val->attendance_status == 'A' ? "selected='true'" : '' }}>
                                                                Absent</option>
                                                        </select>
                                                        <input type="hidden"
                                                            name="attendance[{{ $i }}][rowId]"
                                                            value="{{ $val->row_id }}">
                                                        <input type="hidden"
                                                            name="attendance[{{ $i }}][offer_no]"
                                                            value="{{ decrypt(request('offer_no')) }}">
                                                        <input type="hidden"
                                                            name="attendance[{{ $i }}][student_id]"
                                                            value="{{ $val->student_id }}">
                                                        <input type="hidden"
                                                            name="attendance[{{ $i }}][att_date]"
                                                            value="{{ date('d-M-y', strtotime($val->attendance_date)) }}">
                                                    </td>
                                        </tr>
                                        @php $i++; @endphp
                                        @endforeach
                                    @else
                                        <div>
                                            <h2>No Data Found</h2>
                                        </div>
                                        @endif

                                        </tbody>

                                    </table>

                                </div>
                                <button class="btn btn-primary" name="submit">Apply Changes</button>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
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
        $('#loader').hide();
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        /*$(document).ready(function() {
            $("#checkedAll").change(function() {
                if (this.checked) {
                    $(".checkSingle").each(function() {
                        this.checked=true;
                    });
                } else {
                    $(".checkSingle").each(function() {
                        this.checked=false;
                    });
                }
            });

            $(".checkSingle").click(function () {
                if ($(this).is(":checked")) {
                    var isAllChecked = 0;

                    $(".checkSingle").each(function() {
                        if (!this.checked)
                            isAllChecked = 1;
                    });

                    if (isAllChecked == 0) {
                        $("#checkedAll").prop("checked", true);
                    }
                }
                else {
                    $("#checkedAll").prop("checked", false);
                }
            });
        });*/
        // $("#success-alert").hide();

        /*function updateAttendance(selectElement) {
            // console.log();
            $('#program').html('');
            var rowId = $(selectElement).data('rowid');
            var attendanceStatus = $(selectElement).val();

            $option = '<option selected disabled>-- Select Module --</option>';
            $.ajax({
                type: "POST",
                url: '{{-- route('mark_attendance') --}}',
                data: {rowId: rowId,project: attendanceStatus},
                success: function (response) {
                    var html = '';
                    // console.log(html);
                    // $('#myModal').modal('show');



                        $("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
                            $("#success-alert").slideUp(500);
                        });

                    // console.log(response.data.data.emp_id);
                    $("#project").empty();
                    $("#project").append("<option value=''>- select -</option>");
                    $.each(response.response.data, function (i, v) {

                        // console.log(v.attendance_status);
                        // console.log(i);
                        // console.log(html);

                        if(v.attendance_status == 'A'){
                           $("#project_"+(++i)).val(v.attendance_status);

                        }
                    })
                }
            });
        }*/

        function allStudentDelete() {

            $('#program').html('');
            let offer_no = $('#offer_no').val();
            let dates = $('#dates').val();
            let occurance1 = $('#occurance').val();
            let emp_id = $('#emp_id').val();

            $.ajax({
                type: "POST",
                url: '{{ route('mark_delete') }}',
                data: {
                    offer_no: offer_no,
                    dates: dates,
                    occurance: occurance1,
                    emp_id: emp_id
                },
                success: function(response) {
                    window.location = '{{ route('online-attendances') }}';
                }
            });
        }

        /*function allStudentAbsent() {
            // console.log();
            $('#program').html('');
            let offer_no = $('#offer_no').val();
            let dates = $('#dates').val();
            let occurance1 = $('#occurance').val();

            $option = '<option selected disabled>-- Select Module --</option>';
            $.ajax({
                type: "POST",
                url: '{{-- route('mark_absent') --}}',
                data: {offer_no: offer_no,dates: dates,occurance: occurance1},
                success: function (response) {
                    var html = '';
                    // console.log(html);
                    $('#myModal').modal('show');
                    // console.log(html);
                    // console.log(response.data.data.emp_id);
                    $("#project").empty();
                    $("#project").append("<option value=''>- select -</option>");
                    $.each(response.response.data, function (i, v) {
                        // console.log(v.attendance_status);
                        // console.log(i);
                        // console.log(html);

                        if(v.attendance_status == 'A'){
                           $("#project_"+(++i)).val(v.attendance_status);

                        }

                    })
                }
            });
        }*/
        /*function allStudentPresent() {
            // console.log();
            $('#program').html('');
            let offer_no = $('#offer_no').val();
            let dates = $('#dates').val();
            let occurance1 = $('#occurance').val();

            $option = '<option selected disabled>-- Select Module --</option>';
            $.ajax({
                type: "POST",
                url: '{{-- route('mark_present') --}}',
                data: {offer_no: offer_no,dates: dates,occurance: occurance1},
                success: function (response) {
                    var html = '';
                    // console.log(html);
                    // console.log(html);
                    $('#myModal').modal('show');
                    // console.log(response.data.data.emp_id);
                    $("#project").empty();
                    $("#project").append("<option value=''>- select -</option>");
                    $.each(response.response.data, function (i, v) {
                        // console.log(v.attendance_status);
                        // console.log(i);
                        // console.log(html);

                        if(v.attendance_status == 'P'){
                            let val = $("#project_"+(++i)).val(v.attendance_status);

                        }
                    })
                }
            });
        }*/
        function getDept() {
            // console.log();
            $('#program').html('');
            let faculty_id = $('#faculty_id').val();

            $option = '<option selected disabled>-- Select Module --</option>';
            $.ajax({
                type: "POST",
                url: '{{ route('getexamdept') }}',
                data: {
                    faculty_id: faculty_id
                },

                success: function(response) {
                    $('#loader').hide();
                    var html = '';
                    // console.log(html);
                    // console.log(response.data.data.emp_id);
                    $("#department").empty();
                    $("#department").append("<option value=''>- select -</option>");
                    $.each(response.response.data, function(i, v) {
                        console.log(v.offer_id);
                        console.log(html);
                        $("#department").append("<option value='" + v.department_id + "'>" + v
                            .department_name + "</option>");
                    })
                }
            });
        }

        function getPrg() {
            $('#program').html('');
            let department = $('#department').val();
            console.log(department);
            $option = '<option selected disabled>-- Select Module --</option>';
            $.ajax({
                type: "POST",
                url: '{{ route('getexamprg') }}',
                data: {
                    department: department
                },
                success: function(response) {
                    var html = '';
                    // console.log(html);
                    // console.log(response.data.data.emp_id);
                    $("#programs").empty();
                    $("#programs").append("<option value=''>- select -</option>");

                    $.each(response.response.data, function(i, v) {
                        console.log(v.program_id);
                        console.log(html);
                        $("#programs").append("<option value='" + v.program_id + "'>" + v
                            .program_short_name + "</option>");
                    })
                }
            });
        }

        function getFclty() {
            $('#programs').html('');
            let faculty_id = $('#programs').val();
            console.log(faculty_id);
            $option = '<option selected disabled>-- Select Module --</option>';
            $.ajax({
                type: "POST",
                url: '{{ route('getfacultyprg') }}',
                data: {
                    faculty_id: faculty_id
                },
                success: function(response) {
                    var html = '';
                    console.log(response);
                    $("#programs").empty();
                    $("#programs").append("<option value=''>- select -</option>");
                    $.each(response.response.data, function(i, v) {
                        console.log(v.program_id);
                        console.log(html);
                        $("#programs").append("<option value='" + v.program_id + "'>" + v
                            .program_short_name + "</option>");
                    })
                }
            });
        }

        function getexambatch() {
            let program = $('#programs').val();
            let project_id = $('#project_id').val();

            $option = '<option selected disabled>-- Select Module --</option>';
            $.ajax({
                type: "POST",
                url: '{{ route('getexambatch') }}',
                data: {
                    program: program,
                    project_id: project_id
                },
                success: function(response) {
                    var html = '';
                    $("#batch").empty();
                    $("#batch").append("<option value=''>- select -</option>");

                    $.each(response.response.data, function(i, v) {
                        console.log(v.program_id);
                        console.log(html);
                        $("#batch").append("<option value='" + v.class_code_id + "'>" + v.class_code +
                            "</option>");
                    })
                }
            });
        }

        function getexamcourse() {
            let batch = $('#batch').val();
            $.ajax({
                type: "POST",
                url: '{{ route('getexamcourse') }}',
                data: {
                    batch: batch
                },
                success: function(response) {
                    var html = '';
                    $("#course").empty();
                    $("#course").append("<option value=''>- select -</option>");
                    $.each(response.response.data, function(i, v) {
                        console.log(v.program_id);
                        console.log(html);
                        $("#course").append("<option value='" + v.course_id + "'>" + v.course_title +
                            "</option>");
                    })
                }
            });
        }

        function GetAmount($obj) {
            // console.log($obj.getAttribute('data-row_id'))
            // var row_id = $obj.getAttribute('data-row_id');
            var treatment_id = $obj.value;
            console.log(treatment_id)
            $.ajax({
                type: "POST",
                url: '{{ route('get_treatment_amount') }}',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    treatment_id: treatment_id
                },
                success: function(response) {
                    $("#sel_user").empty();
                    $("#sel_user").append("<option value='0'>- select -</option>");
                    $.each(response.response.data, function(i, v) {
                        console.log(v);
                        console.log('Testing');
                        console.log(v.treatment_id);
                        $("#sel_user").append("<option value='Regular' data-num=" + v.regular_rate +
                            " >Regular Rate " + v.regular_rate + "</option>");
                        $("#sel_user").append("<option value='Executive' data-num=" + v.executive_rate +
                            ">Executive Rate " + v.executive_rate + "</option>");
                        $("#sel_user").append("<option value='Fast Track' data-num=" + v
                            .fast_track_rate + ">Fast Track Rate " + v.fast_track_rate + "</option>"
                        );
                        // $('#amount').val(v.regular_rate);
                        $('#rate').val(v.regular_rate);
                        $('#ratees').val(v.regular_rate);
                        $('#exeec').val(v.executive_rate);
                        $('#fasst').val(v.fasst);
                        // $('#rate').val(v.regular_rate);
                        $('#exec').val(v.fast_track_rate);
                        $('#fast').val(v.fast_track_rate);
                        // calculateRowTotal();

                    })

                    console.log(response.response.data.regular_rate);
                    console.log(response.response);
                }
            });
        }
    </script>
    <script>
        function calculateRateType($obj) {
            var amount = parseInt($('#ratees').val());
            // var percentage = parseInt($('#percentages_' ).val());
            console.log(amount);
            // var amounts =(amount * percentage)/100;
            // var total=amount - amounts;
            // var total_amount = parseFloat(total);
            $('#amount').val(amount);
            // $('#net').val(amount);
            // calculateTotal()
        }

        function calculateExecutiveRateType($obj) {
            var amount = parseInt($('#exeec').val());
            // var percentage = parseInt($('#percentages_' ).val());
            console.log(amount);
            // var amounts =(amount * percentage)/100;
            // var total=amount - amounts;
            // var total_amount = parseFloat(total);
            $('#amount').val(amount);
            // $('#net').val(amount);
            // calculateTotal()
        }

        function calculateFatRateType($obj) {
            var amount = parseInt($('#fasst').val());
            // var percentage = parseInt($('#percentages_' ).val());
            // console.log(amount);
            // var amounts =(amount * percentage)/100;
            // var total=amount - amounts;
            // var total_amount = parseFloat(total);
            $('#amount').val(amount);
            // $('#net').val(amount);
            // calculateTotal()
        }

        function calculateRowTotal($obj) {
            var amount = parseInt($('#t_amount').val());
            var percentage = parseInt($('#discount').val());
            var paid = parseInt($('#paid').val());
            console.log(paid);
            var amounts = (amount * percentage) / 100;
            var total = amount - amounts;
            var remainings = total - paid;
            console.log(remainings);
            var total_amount = parseFloat(remainings);
            var t_amount = parseFloat(total);
            $('#net').val(t_amount);
            $('#balance').val(total_amount);
            // calculateTotal()
        }

        function calculateFatRateType($obj) {
            var amount = parseInt($('#fasst').val());
            // var percentage = parseInt($('#percentages_' ).val());
            // console.log(amount);
            // var amounts =(amount * percentage)/100;
            // var total=amount - amounts;
            // var total_amount = parseFloat(total);
            $('#amount').val(amount);
            // calculateTotal()
        }

        function calculateTotalAmount($obj) {
            var amount = parseInt($('#amount').val());
            var qty = parseInt($('#qty').val());
            // var paid = parseInt($('#paid').val());
            console.log(paid);
            var amounts = (amount * qty);
            // var total = amount - amounts;
            // var remainings = total - paid;
            // console.log(amounts);
            var total_amount = parseFloat(amounts);
            $('#t_amount').val(total_amount);
            // calculateTotal()
            // $('#net').val(total_amount);
        }
        $(document).ready(function() {
            // responsive table

            $('#example23').DataTable({
                responsive: true,
                dom: 'Bfrtip',
                order: [10, 'asc'],
                paging: false,
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass(
                'btn btn-primary mr-1');
        });

        $("#markAbsent").click(function() {
            $('select').val('A').change();
            //$('select').prop('selectedIndex', 2)
        });

        $("#markPresent").click(function() {
            $('select').val('P').change();
            //$('select').prop('selectedIndex', 1)
        });
    </script>
@endsection
