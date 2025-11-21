@extends('layout.main')
@section('title', 'Search Student')

@section('main')

    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->


    <div class="container-fluid">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor">Student Course Registration</h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Approved Batch Curriculum
                        <li>

                    </ol>
                </div>
            </div>
        </div>

        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <h4 class="card-title">Search Student</h4>
                            <form action="{{ url('studentcenter/student/curriculum_list') }}" method="get">
                                @csrf
                                <div class="row">


                                    <div class="col-md-11">
                                        <label>Student Id:</label>
                                        <input type="text" class="form-control col-md-1" name="searchstudents"
                                            pattern="^[0-9-( )]+$" id="searchstudents">
                                        <input type="submit" class="form-control col-md-1 btn "
                                            style="background: #03a9f3;color: white;" value="Search">
                                    </div>
                                </div>
                                <div class="row" style="margin-top: 2rem;">
                                    <div class="container-fluid">
                                        <p style="color:#62a1d2"> aaFollowing conditions must meet before student course
                                            registration.</p>
                                        <p style="margin-top:2rem;color:#62a1d2;">1- Student Account Balance must clear
                                            before registration.</p>
                                        <p style="color:#62a1d2">2- Registration No assigned to student from Registrar
                                            Office. i-e student all documents are ok and submitted in Admission Office.</p>

                                        @php
                                            if (isset($student_id)) {
                                                $check_condition_against_faculty = DB::table(
                                                    'students_enrollment_report',
                                                )
                                                    ->where('student_id', $student_id)
                                                    ->first();
                                            } else {
                                                $check_condition_against_faculty = [];
                                            }

                                        @endphp
                                        @if ($check_condition_against_faculty->faculty_id == 4)
                                            <p style="color:#62a1d2">3- Student Degree Completion Period (6 years for
                                                Bachelor Degree) is not yet expired.</p>
                                            <p style="color:#62a1d2">4- Student CGPA must meet minimum required limit like
                                                greater than 1.5 or 1.8 etc</p>
                                        @else
                                            <p style="color:#62a1d2">3- Student Degree Completion Period (7 years for
                                                Bachelor Degree) is not yet expired.</p>
                                            <p style="color:#62a1d2">4- Student CGPA must meet minimum required limit like
                                                greater than 2.0 etc</p>
                                        @endif

                                        <p style="color:#62a1d2">5- In case of 4 or more than 4 deficiency courses, student
                                            is not allowed to register new courses.</p>
                                    </div>

                                </div>
                            </form>

                        </div>

                    </div>

                </div>
            </div>
        </div>

    </div>
    </div>

    </div>

    </div>

    </div>

    </div>
    </div>
    </div>
    </div>
    <div class="container-fluid">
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
                // responsive table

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
