@extends('layout.main')
@section('title', 'Paper Submission Details')

@section('main')

    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="container-fluid" style="background: white;margin-top: -10px;">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor" style="color: darkgreen;"><b>Paper Submission Details</b></h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Paper Submission Details</li>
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


        <div class="col-12">

            <div class="card">
                <div class="card-body" style="background: white;">
                    <!-- <h4 class="card-title">Search Studente</h4> -->
                    <h4 class="card-title">PAPER SUBMISSION DETAILS - Controller of Examination Only</h4>
                    <h6 style="color: #9a0c02;">This page shows the list of faculty members who have uploaded papers within
                        the given time frame set by Examination Department, Hamdard University.
                        <br> You can view each faculty stats by selecting the appropriate drop down.
                    </h6>
                    <hr>


                    <form action="{{ route('paper-coe-result') }}" id="search_rec" class="validation-wizard wizard-circle"
                        method="get" enctype="multipart/form-data">
                        @csrf

                        <div class="row">


                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Search Project</label>
                                    <select class="custom-select form-control" required id="offer_btn" name="project">

                                        <option value="">--- Choose ---</option>
                                        @foreach ($project as $projects)
                                            <option value="{{ $projects->project_id }}">{{ $projects->project }}</option>
                                        @endforeach

                                    </select>
                                    {{--                                    <input type="text" style="min-width: 300px;" class="form-control" name="treatment_name" id="treatment_name' + "/> --}}
                                    <div id="searchError" class="alert-danger"></div>

                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Faculty </label>
                                    <select class="custom-select form-control" required name="faculty" id="project_id">

                                        <option value="">--- Choose ---</option>
                                        @foreach ($faculty as $faculty)
                                            <option value="{{ $faculty->faculty_id }}">{{ $faculty->faculty }}</option>
                                        @endforeach

                                    </select>
                                    {{--                                    <input type="text" style="min-width: 300px;" class="form-control" name="treatment_name" id="treatment_name' + "/> --}}
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Offer Type</label>
                                    <select class="custom-select form-control" required onchange="getPrograms();"
                                        name="offer" id="faculty_id">
                                        <option value="">- Select -</option>
                                        @foreach ($offer_type as $offer)
                                            <option value="{{ $offer->type1 }}">{{ $offer->type1 }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Activity</label>
                                    <select class="custom-select form-control " required name="activity" id="activity">
                                        <option value="">- Select -</option>
                                        @foreach ($activity as $offer)
                                            <option value="{{ $offer->a }}">{{ $offer->a }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2" style="margin-top: 1.7rem;">
                                <input type="button" id="otp_modal" value="Search" class="btn btn-success">
                                {{--                                <input type="submit" id="search_rec" value="Search Record" class="btn btn-success"> --}}
                            </div>
                        </div>

                </div>
            </div>


        </div>

        </form>

    </div>
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">

                            <div class="card-body">
                                <h4 class="card-title"></h4>
                                <h6 class="card-subtitle"></h6>
                                <div class="table-responsive m-t-40">
                                    <form action="{{ url('save_std_attendance') }}" method="POST">
                                        @csrf
                                        {{--                                        <input type="hidden" name="searchpatient" value="{{$searchpatient}}"> --}}

                                        {{--                                        <input type="hidden" name="searchedclass" value="{{$searchedclass}}"> --}}
                                        <table id="example23"
                                            class="display nowrap table table-hover table-striped table-bordered"
                                            cellspacing="0" width="100%">
                                            <thead>


                                                <tr>
                                                    <th>S.No</th>
                                                    <th>Offer Type</th>
                                                    <th>Offer No</th>
                                                    <th>Course Title</th>
                                                    <th>Paper Type</th>
                                                    <th>Activity</th>
                                                    <th>Uploaded On Date</th>
                                                    <th>Download</th>
                                                    <th>Delete Paper</th>
                                                    <th>Teacher</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                @foreach ($offers as $key => $row)
                                                    <tr>
                                                        <td>{{ ++$key }}</td>
                                                        <td>{{ $row->offer_type }}</td>
                                                        <td>{{ $row->offer_no }}</td>
                                                        <td>{{ $row->course_title }}</td>
                                                        <td>{{ $row->paper_type }}</td>
                                                        <td>{{ $row->activity }}</td>
                                                        <td>{{ $row->uploaded_on_date }}</td>
                                                         <td>
                                                        @php
                                                            $pageNo = '10488';
                                                            $viewRight = 'Y';
                                                            $empId = auth()->user()->emp_id;

                                                            $employeeRight = DB::table('employee_rights')
                                                                ->where('page_no', $pageNo)
                                                                ->where('view_right', $viewRight)
                                                                ->where('emp_id', $empId)
                                                                ->first();
                                                        @endphp

                                                        @if (isset($employeeRight))
                                          
                                                            @php
                                                                $exist = DB::table('dn_tx_pr_twof')
                                                                    ->where('emp_id', Auth::user()->emp_id)
                                                                    ->where('status', '1')
                                                                    ->first();
                                                                // dd( $exist );
                                                            @endphp

                                                            @if ($exist)

                                                                <button type="button" onclick="submitInnerForm({{ $row->offer_no }}, '{{ $row->course_title }}', '{{ $row->offer_type }}', '{{ $row->paper_type }}', '{{ base64_encode($row->cname) }}')" class="btn btn-primary btn-sm">
    <i class="fa fa-download"></i> Download
</button>


                                                            @else
                                                                <a href="{{ route('2fa.setup_tp') }}"
                                                                    class="btn btn-primary btn-sm">Go to QR
                                                                    Scan First</a>
                                                            @endif
                                                        @else
                                                            <script>
                                                                window.location.href = '/no/access/denied'; // Redirect to a 404 page
                                                            </script>
                                                        @endif
                                                        </td>
                                                        <td>{{ $row->del }}</td>
                                                        <td>{{ $row->teacher }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                        {{--                                        <input type="submit" class="form-group btn btn-primary" value="Save Attendance"> --}}
                                    </form>
                                </div>
                            </div>
                        </div>

                        {{--                        *******************************Partials Payments****************************************************** --}}




                        {{--                       ************************************************************************ --}}
                    </div>

                </div>

            </div>

        </div>
    </div>
    </div>
    </div>






    <div id="myModal" class="modal otp_modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel">Enter OTP Here</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                </div>
                <div class="modal-body">
                    <div id="expired" style="display: none;" class="alert alert-danger">

                    </div>
                    <div class="form-group m-t-40">
                        <div class="col-xs-12">
                            <input class="form-control" name="otp_code" id="otp_code" type="number" required=""
                                autocomplete="" placeholder="One Time Password">
                        </div>
                    </div>
                    <div class="form-group text-center m-t-20">
                        <div class="col-xs-12">
                            <button class="btn btn-info btn-lg btn-block text-uppercase btn-rounded" id="verify_btn"
                                type="button">Verify
                            </button>
                        </div>
                    </div>
                </div>

                {{--                            <div class="modal-footer"> --}}
                {{--                                <button type="button" class="btn btn-info waves-effect" data-dismiss="modal">Close</button> --}}
                {{--                            </div> --}}
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    <!-- /.modal -->




    {{--                <!-- sample modal content --> --}}
    {{--                <div class="modal bs-example-modal-md otp_modal" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true" style="display: none;"> --}}
    {{--                    <div class="modal-dialog modal-sm"> --}}
    {{--                        <div class="modal-content"> --}}
    {{--                            <div class="modal-header"> --}}
    {{--                                <h4 class="modal-title" id="mySmallModalLabel">Enter OTP</h4> --}}
    {{--                                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button> --}}
    {{--                            </div> --}}
    {{--                            <div class="form-group m-t-40"> --}}
    {{--                                <div class="col-xs-12"> --}}
    {{--                                    <input class="form-control" name="exam_otp" id="exam_otp" type="number" required="" autocomplete="" --}}
    {{--                                           placeholder="OTP"> --}}
    {{--                                </div> --}}
    {{--                            </div> --}}


    {{--                        </div> --}}
    {{--                        <!-- /.modal-content --> --}}
    {{--                    </div> --}}
    {{--                    <!-- /.modal-dialog --> --}}
    {{--                </div> --}}
    {{--                <!-- /.modal --> --}}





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

            $('#otp_modal').on('click', function() {

                $('.otp_modal').show();

                var offer_btn = $("#offer_btn").val();
                var faculty = $("#project_id").val();
                var offer_type = $("#faculty_id").val();
                var activity = $("#activity").val();


                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                //alert('otp');
                $.ajax({
                    url: "{{ route('paper-download-otp-generate') }}",
                    type: "POST",
                    data: {
                        offer_btn: offer_btn,
                        faculty: faculty,
                        offer_type: offer_type,
                        activity: activity
                    },
                    success: function(data) {

                    }
                });




            })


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

            });

        });


        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

    

        $('#verify_btn').on('click', function() {

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            //var emp_id = $("#emp_id").val();
            var otp_code = $("#otp_code").val();



            $.ajax({
                url: "{{ route('paper-download-otp') }}",
                type: "POST",
                data: {
                    otp_code: otp_code,

                },
                success: function(data) {
                    console.log(data);
                    if (data == 'success') {

                        $('#search_rec').submit();

                    }
                    if (data == 'failed') {

                        $('#expired').html('Invalid OTP !');
                        $('#expired').show();
                    }

                }
            });




        });

        // $("#btn_loading").on('click',function (){
        //
        //     alert('loading');
        //     $("#summarize_loding").submit();
        //     $("#loading_2").show();
        //
        // })


        $(document).ready(function() {
            var logoutUrl = '{{ route('paper-coe-status') }}'; // Set your logout URL here
            var inactivityTime = 50000; // Set inactivity time in milliseconds (e.g., 60000 = 1 minute)
            var timeout;

            /*function resetTimeout() {
                clearTimeout(timeout);
                timeout = setTimeout(function () {
                    window.location.href = logoutUrl;  // Redirect to logout URL after inactivity
                }, inactivityTime);
            }*/

            /*$(document).on('mousemove keydown click', function () {
                // Check if the modal is not visible
                if (!$('.otp_modal').is(':visible')) {
                    resetTimeout();  // Reset the timer on user activity
                }
            });*/

            /*if($('.otp_modal').css('display') == 'none') {
                resetTimeout(); // Initialize the timeout when the page loads
            }*/
        });
    </script>
    
<script>
function submitInnerForm(offerNo, courseTitle, offerType, paperType, cname) {
    const form = document.createElement('form');
    form.method = 'GET';
    form.action = "{{ route('otp.form_tp') }}";
    form.target = '_blank';

    const fields = {
        offer_no: offerNo,
        course_title: courseTitle,
        offer_type: offerType,
        paper_type: paperType,
        cname: cname
    };

    for (const key in fields) {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = key;
        input.value = fields[key];
        form.appendChild(input);
    }

    document.body.appendChild(form);
    form.submit();
    document.body.removeChild(form);
}
</script>
@endsection
