@extends('layout.main')
@section('title', 'Student All Registered Courses')

@section('main')

    <style>
        .profiledata,
        .t-Body-title {
            display: none;
        }

        .nostdrecord {
            color: red;
            font-size: 15px;
            padding: 11px;
            margin-left: 44px;
        }

        .color-table.primary-table thead th {
            background-color: #00c292;
            color: #fff;
            font-weight: 700;
        }

        td {
            font-weight: 500;
        }

        .std-card {
            color: #01c0c8;
            font-size: 28px;
            font-weight: 400;
        }

        .std-name {
            color: maroon;
            padding: 0px;
            font-size: 16px;
        }
    </style>
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->


    <div class="container-fluid">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor">@yield('title')</h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">@yield('title')
                        <li>
                    </ol>
                </div>
            </div>
        </div>

        {{-- ********************************new one ******************************************* --}}
        {{-- ****************************************new one************************************************************************                                --}}
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body" style="background: #eeeeee;">

                        {{-- Student Info Form --}}
                        <form action="{{ route('studentcenter/registered/courses_list') }}" method="GET">
                            <div class="row" style="margin-top: 22px;">
                                <div class="col-md-3">
                                    <div class="form-group searchstudentclass">
                                        <input type="text" class="form-control inquiry_id_check keyupupperinput"
                                               id="search_student" name="search_student" placeholder="Search Student by ID"
                                               value="{{ isset($student_id) ? $student_id : '' }}" autocomplete="off"
                                               pattern="^[0-9-( )]+$">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <button type="submit" name="submitbtn" value="submitbtn"
                                            class="btn btn-clr">Search</button>
                                </div>

                            </div>
                        </form>
                        {{-- Student Info Form --}}

                        {{-- Student Info --}}

                    </div>
                </div>
            </div>
        </div>



    </div>

    <div class="container-fluid">
    </div>
        {{--    ***************************************************************************************************** --}}
        @endsection

        <?php
        $startdate = date('Y/m/d', strtotime('-20 days'));
        $prevous = date('Y-m-', strtotime('-1 months', strtotime($startdate))) . '-21';
        $end = date('Y-m', strtotime('-0 months', strtotime($startdate))) . '-20';

        $todate = date('dd-mm-yy');

        //dd($todate);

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
            @if (isset($show_all_view))
                @if ($show_all_view == true)
                    <script>
                        $('.t-Body-title').show();
                        $('.profiledata').show();
                    </script>
                @endif
            @endif

            <script>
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
                        responsive: true,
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
