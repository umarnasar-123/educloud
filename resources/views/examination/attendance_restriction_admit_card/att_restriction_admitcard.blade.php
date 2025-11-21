@extends('layout.main')
@section('title','Attendance Restriction on Admit Card')

@section('main')

    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="container-fluid" style="background: white;margin-top: -10px;">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor" style="color: darkgreen;" ><b>Attendance Restriction on Admit Card</b></h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Attendance Restriction on Admit Card</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <div class="row" style="margin-top: 2rem;">
        <div class="col-12">
            @if(session()->has('success'))
                <div class="alert alert-success">
                    {{ session()->get('success') }}
                </div>
            @endif

            @if(session()->has('errors'))
                <div class="alert alert-danger">
                    {{ session()->get('errors') }}
                </div>
            @endif
        </div>

    </div>
    <div id="loadingIcon" style="position: fixed;padding: 0;margin: 0px auto;top: 0;left: 0;width: 100%;height: 100%;background: rgba(0, 0, 0, 0.5);z-index: 99; text-align: center; display: none">
        <img src="{{asset('/public/loading_icon/grey_style.gif')}}" width="10%" style="position: relative;top: 50%;-ms-transform: translateY(-50%);    transform: translateY(-50%);">
    </div>
    <div class="row">


        <div class="col-12">

            <div class="card">
                <div class="card-body" style="background: white;">
                    <!-- <h4 class="card-title">Search Studente</h4> -->
                    <h4 class="card-title">Attendance Restriction on Admit Card</h4>
                    <h6 style="color: #9a0c02;">Student is not allowed to set in specific papers if he/she does not meet the required attendance percentage mentioned here.<br>
                        In Admit Card and Exam Attendance Sheet the selected subjects for student is strikeout if attendance is below the required limit.<br>
                        Left the Required Attendance Per Column blank if attendance restrictions are not required.
                    </h6>
                    <hr>
                    <form action="#" id="search_rec" class="validation-wizard wizard-circle" method="get" enctype="multipart/form-data">
                        @csrf

                        <div class="row">

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Offer Type</label>
                                    <select class="custom-select form-control " required onchange="getPrograms();" name="offer_type" id="offer_type">
                                        <option value="">- Select -</option>
                                        @foreach($offer_type as $offer)
                                            <option value="{{$offer->type1}}">{{$offer->type1}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Project</label>
                                    <select class="custom-select form-control" required id="project_id" name="project">

                                        <option value="">--- Choose ---</option>
                                        @foreach($project as $projects)
                                            <option value="{{$projects->project_id}}">{{$projects->project}}</option>
                                        @endforeach

                                    </select>
                                    {{--                                    <input type="text" style="min-width: 300px;" class="form-control" name="treatment_name" id="treatment_name' + "/>--}}
                                    <div id="searchError" class="alert-danger"></div>

                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Faculty </label>
                                    <select class="custom-select form-control" required name="faculty" id="faculty_id">

                                        <option value="">--- Choose ---</option>
                                        @foreach($faculty as $faculty)
                                            <option value="{{$faculty->faculty_id}}">{{$faculty->faculty}}</option>
                                        @endforeach

                                    </select>
                                    {{--                                    <input type="text" style="min-width: 300px;" class="form-control" name="treatment_name" id="treatment_name' + "/>--}}
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>


                            <div class="col-md-2" style="margin-top: 1.7rem;">
                                <input type="button"  value="Submit" id="admitcard" class="btn btn-success">
                                {{--                                <input type="submit" id="search_rec" value="Search Record" class="btn btn-success">--}}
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
                                    <form action="{{url('save_std_attendance')}}" method="POST">
                                        @csrf
{{--                                                                                <input type="hidden" name="searchpatient" value="{{$searchpatient}}">--}}

{{--                                                                                <input type="hidden" name="searchedclass" value="{{$searchedclass}}">--}}
                                        <table id="example23"
                                               class="display nowrap table table-hover table-striped table-bordered"
                                               cellspacing="0" width="100%">
                                            <thead>


                                            <tr>

                                                <th>Offer ID</th>
                                                <th>Program</th>
                                                <th>Reg Start Date</th>
                                                <th>Reg End Date</th>
                                                <th>Evaluation Date</th>
                                                <th>Activity End Date</th>
                                                <th>Req Attendance Per</th>
                                                <th>Show Room In Admitcard</th>
                                                <th>Action</th>

                                            </tr>
                                            </thead>

                                            <tbody id="att_res">

                                            </tbody>
                                        </table>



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



@endsection

<?php
$startdate = date('Y/m/d', strtotime('-20 days'));
$prevous = date('Y-m-', strtotime("-1 months", strtotime($startdate))) . '-21';
$end = date('Y-m', strtotime("-0 months", strtotime($startdate))) . '-20';



$todate = date("dd-mm-yy");

//dd($todate);
?>
@section('script')
    <script src="{{asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js')}}"></script>
    <script src="{{asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js')}}"></script>
    <script src="{{asset('/public/assets/node_modules/popper/popper.min.js')}}"></script>
    <script src="{{asset('/public/assets/node_modules/bootstrap/dist/js/bootstrap.min.js')}}"></script>


    <script src="{{asset('public/assets/node_modules/popper/popper.min.js')}}"></script>
    <script src="{{asset('public/assets/node_modules/bootstrap/dist/js/bootstrap.min.js')}}"></script>
    <script src="{{asset('public/assets/node_modules/clockpicker/dist/jquery-clockpicker.min.js')}}"></script>

    <script src="{{asset('public/assets/node_modules/icheck/icheck.min.js')}}"></script>
    <script src="{{asset('public/assets/node_modules/icheck/icheck.init.js')}}"></script>

    <script src="{{asset('public/assets/node_modules/moment/moment.js')}}"></script>
    <script
        src="{{asset('public/assets/node_modules/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js')}}"></script>
    <!-- Clock Plugin JavaScript -->
    <script src="{{asset('public/assets/node_modules/clockpicker/dist/jquery-clockpicker.min.js')}}"></script>

    <!-- Date Picker Plugin JavaScript -->
    <script src="{{asset('public/assets/node_modules/bootstrap-datepicker/bootstrap-datepicker.min.js')}}"></script>
    <!-- Date range Plugin JavaScript -->
    <script src="{{asset('public/assets/node_modules/timepicker/bootstrap-timepicker.min.js')}}"></script>
    <script src="{{asset('public/assets/node_modules/bootstrap-daterangepicker/daterangepicker.js')}}"></script>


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
        $('#mdate').bootstrapMaterialDatePicker({weekStart: 0, time: false});
        $('#date-format').bootstrapMaterialDatePicker({format: 'dddd DD MMMM YYYY - HH:mm'});
        $('#min-date').bootstrapMaterialDatePicker({format: 'DD/MM/YYYY HH:mm', minDate: new Date()});

        $(document).ready(function () {

            {{--$('#otp_modal').on('click',function(){--}}

            {{--    $('.otp_modal').show();--}}


            {{--    $.ajaxSetup({--}}
            {{--        headers: {--}}
            {{--            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')--}}
            {{--        }--}}
            {{--    });--}}

            {{--    alert('otp');--}}
            {{--    $.ajax({--}}
            {{--        url: "{{ route('paper-download-otp-generate') }}",--}}
            {{--        type: "POST",--}}
            {{--        success: function (data) {--}}

            {{--        }--}}
            {{--    });--}}




            {{--})--}}


            // responsive table

            $('#example23').DataTable({
                responsive: true,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
        });

        $(document).ready(function () {
            {{--$(".singledate1").datepicker({--}}
            {{--    dateFormat: 'dd-mm-yy',--}}


            {{--}).datepicker("setDate", '<?=$prevous?>');--}}

            {{--$( ".singledate2" ).datepicker({ dateFormat: 'dd-mm-yy' }).datepicker("setDate", '<?=date("d-m-Y")?>');--}}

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


            }).find('input').change(function () {

            });

        });


        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        {{--function paperDownload(offer_no,course_title,offer_type,paper_type,url){--}}

        {{--    var href = url;--}}
        {{--    var pageName = 'Examination';--}}

        {{--    $.ajax({--}}
        {{--        type: "POST",--}}
        {{--        url: '{{route('online-paper-download')}}',--}}
        {{--        data: {href: href,offer_no: offer_no,course_title: course_title,offer_type: offer_type,paper_type: paper_type,pageName: pageName},--}}
        {{--        success: function (response) {--}}
        {{--            window.open(response,'_blank');--}}
        {{--        }--}}
        {{--    });--}}


        {{--}--}}

        $('#admitcard').on('click',function(){

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            //var emp_id = $("#emp_id").val();
            var offer_type = $("#offer_type").val();
            var project_id = $("#project_id").val();
            var faculty_id = $("#faculty_id").val();

            $("#loadingIcon").show();
            $.ajax({
                url: "{{ route('att-restriction-admit-card-post') }}",
                type: "POST",
                data: {
                    offer_type: offer_type,
                    project_id: project_id,
                    faculty_id: faculty_id,

                },
                success: function (data) {
                    $("#loadingIcon").hide();
                   $('#att_res').html(data);
                }
            });

        });


        function admitcardData(button){

            // Find the row the button is in
            var row = button.closest('tr');

            // Get all buttons in the row
            var buttons = row.querySelectorAll('button');

            // Get all the <td> elements in the row
            var cells = row.getElementsByTagName('td');

            // Get the third <td> (index 2, since indices start at 0)
            var offer_id = cells[0].textContent;
            var percentage = cells[6].querySelector('input');
            var percentage_value = percentage.value;
            var room = cells[7].querySelector('select');
            var show_room_value = room.value;
            var offer_type = $("#offer_type").val();
            var project_id = $("#project_id").val();
            var faculty_id = $("#faculty_id").val();

            $("#loadingIcon").show();

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });


            $.ajax({
                url: "{{ route('att-restriction-admit-card-data-post') }}",
                type: "POST",
                data: {
                    offer_id: offer_id,
                    percentage_value: percentage_value,
                    show_room_value: show_room_value,
                    offer_type: offer_type,
                    project_id: project_id,
                    faculty_id: faculty_id

                },
                success: function (data) {
                    $("#loadingIcon").hide();
                    $('#att_res').html(data);
                }
            });


        }





    </script>

@endsection
