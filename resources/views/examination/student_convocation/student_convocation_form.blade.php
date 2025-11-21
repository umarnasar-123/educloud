@extends('layout.main')
@section('title','Update Student Flag')

@section('main')

    <style>
    #submitBtnReport:hover, #submitReport:hover {
        background-color: #23272b !important; /* Slightly darker on hover */
    }
</style>

    <?php
    $userinfo = Session::get('userinfo');

    $userid=$userinfo->emp_id;
    $user_name=$userinfo->emp_name;
    $gender = $userinfo->gender;
    //dd($userinfo);

    $age=new DateTime($userinfo->initial_joining_date);
    $now=new DateTime();
    $interval=$now->diff($age);
//dd($interval);

    $sysdate = Carbon\Carbon::now();
    $current_date = $sysdate->format('d/m/Y');
    ?>
    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Update Student Flag</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>

                    <li class="breadcrumb-item active">Update Student Flag</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">

            @if(session()->has('status'))
                <div class="alert alert-success">
                    {{ session()->get('status') }}
                </div>
            @endif

            @if(session()->has('errors'))
                <div class="alert alert-danger">
                    {{ session()->get('errors') }}
                </div>
            @endif

            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Student Convocation</h4>
                    <h6 class="card-subtitle">Search Criteria</h6>

                    <form class="form pt-3" method="post" enctype="multipart/form-data">
                        @CSRF
                        <div class="row">

                            <div class="col-md-4" >
                                <div class="form-group">
                                    <label class="control-label">Program</label>
                                    <select id="program_name" name="program_name" class="form-control custom-select select2" required>
                                        <option value="">Choose Program</option>
                                        @foreach( $program as $p )
                                            <option value="{{$p->return_value}}" type="number">{{$p->display_value}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-2" >
                                <div class="form-group" id="">
                                    <label>Search Batch</label>
                                    <select id="batch" name="batch" class="form-control custom-select select2" required>
                                        <option value="">Choose Batch</option>
                                    </select>
                                </div>
                            </div>


                            <div class="col-md-2" >
                                <div class="form-group">
                                    <label>Convocation Year</label>
                                    <select id="convo_year" name="convo_year" class="form-control custom-select select2" required>
                                        <option value="">Choose Year</option>
                                        @foreach( $year as $y )
                                            <option value="{{$y->return_value}}" type="number">{{$y->display_value}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>


                            <div class="col-md-2" >
                                <div class="form-group">
                                    <label>Sign</label>
                                    <select id="sign_value" name="sign_value" class="form-control custom-select select2" required>
                                        <option value="N">No</option>
                                        <option value="Y">Yes</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-2" >
                                <div class="form-group">
                                    <label>Student ID</label>
                                    <input type="text" name="std_id" id="std_id" class="form-control">
                                </div>
                            </div>

                        </div> <!-- Row -->

                        <button id="submitBtn" type="button" class="btn btn-success mr-2">Search Students</button>
                    </form>
<br>
                   <!-- Approved Tabulation Form -->
<form name="tabulationForm" id="tabulationForm" method="post" action="{{ route('approved-tabulation-report') }}" target="_blank" style="display: inline-block; margin-right: 10px;">
    @csrf
    <input type="hidden" name="class_code" id="a_class_code">
    <input type="hidden" name="cyear" id="a_cyear">
    <input type="hidden" name="single_std_id" id="a_single_std_id">
    
    <button id="submitBtnReport" type="submit" 
        style="background-color: #343a40; color: #fff; border: none; padding: 10px 20px; border-radius: 6px; font-size: 14px; font-weight: 600; cursor: pointer; transition: background-color 0.3s;">
        Approved Tabulation Sheet
    </button>
</form>

<!-- Pending Tabulation Form -->
<form name="pendingTabulationForm" id="pendingTabulationForm" method="post" action="{{ route('pending-tabulation-report') }}" target="_blank" style="display: inline-block;">
    @csrf
    <input type="hidden" name="class_code" id="p_class_code">
    <input type="hidden" name="cyear" id="p_cyear">
    <input type="hidden" name="single_std_id" id="p_single_std_id">
    
    <button id="submitReport" type="submit" 
        style="background-color: #343a40; color: #fff; border: none; padding: 10px 20px; border-radius: 6px; font-size: 14px; font-weight: 600; cursor: pointer; transition: background-color 0.3s;">
        Pending Tabulation Sheet
    </button>
</form>

                </div>
            </div>



            <div class="card">

                <div class="card-body p-b-0">
                    <h4 class="card-title">Search Result</h4>

                    <div class="table-responsive m-t-40">
                        <form method="post" action="{{route('student-convocation-data-update')}}">
                            @csrf

                        <table id="example23"
                               class="display nowrap table table-hover table-striped table-bordered"
                               cellspacing="0" width="100%">
                            <thead>
                            <tr>
                                <th><input type="checkbox" id="checkAll"></th>
                                <th><strong>Class Code <br> Id</strong></th>
                                <th><strong>Student <br> Id</strong></th>
                                <th><strong>Student Name</strong></th>
                                <th><strong>Father Name</strong></th>

                                <th><strong>Reg No</strong></th>
                                <th><strong>Admission <br>Status</strong></th>
                                <th><strong>Roll <br>No</strong></th>
                                <th><strong>Status</strong></th>

                                <th><strong>Tabular <br>Flag</strong></th>
                                <th><strong>Class Code</strong></th>
                                <th><strong>Convocation Id</strong></th>
                                <th><strong>Credit <br>Hours</strong></th>
                                <th><strong>Total Credit <br>Hours</strong></th>
                                <th><strong>Tabular Flag <br>Sign</strong></th>
                            </tr>
                            </thead>
                            <tbody id="content">

                            </tbody>
                        </table>
                            <button type="button" id="submitData" class="btn btn-warning waves-effect text-left">Submit Now</button>
                        </form>
                    </div>

                </div>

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
    <!-- end - This is for export functionality only -->

    <script>
        $('#example23').DataTable({
            responsive: false,
            dom: 'Bfrtip',
            order: true,
            paging: false,
            buttons: [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]
        });
        $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');

        $("#program_name").on('change',function(){
            var record_id = $(this).val();
            var _token = $('meta[name="csrf-token"]').attr('content');

            $.ajax({
                url: "{{route('student-convocation-batch')}}",
                type: "POST",
                data: {_token:_token,
                    record_id:record_id},
                success: function (data) {
                    $("#batch").html(data);
                }
            });
        });

        $("#submitBtn").on('click',function (){
            var batch = $("#batch").val();
            var _token = $('meta[name="csrf-token"]').attr('content');

            var dataTable = $('#example23').DataTable();
            // Destroy the DataTable instance
            dataTable.destroy();
            $("#content").html('<p style="text-align: center"><img src="{{asset('/public/loading_icon/Loading_2.gif')}}" width="50" ></p>');

            $.ajax({
                url: "{{route('student-convocation-search')}}",
                type: "POST",
                data: {_token:_token,
                    batch:batch},
                success: function (data) {
                    $("#content").html(data);
                    $(".alert-success").html('Record updated successfully');

                    $('#example23').DataTable({
                        responsive: false,
                        dom: 'Bfrtip',
                        order: true,
                        paging: false,
                        buttons: [
                            'copy', 'csv', 'excel', 'pdf', 'print'
                        ]
                    });
                    $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
                }
            });

        });


        $(document).ready(function(){

            $("#submitBtnReport").on('click', function (){
                var batch = $("#batch").val();
                var convo_year = $("#convo_year").val();
                var std_id = $("#std_id").val();

                $("#a_class_code").val(batch);
                $("#a_cyear").val(convo_year);
                $("#a_single_std_id").val(std_id);
            })

            $("#submitReport").on('click', function (){
                var batch = $("#batch").val();
                var convo_year = $("#convo_year").val();
                var std_id = $("#std_id").val();

                $("#p_class_code").val(batch);
                $("#p_cyear").val(convo_year);
                $("#p_single_std_id").val(std_id);
            })


            $("#submitData").on('click', function (){

                var program_name = $("#program_name").val();
                var batch = $("#batch").val();

                // Get all checked checkboxes
                var checkedRows = $('#example23 input.checkItem:checked').closest('tr');

                // Initialize an array to store the data
                var dataArray = [];

                // Loop through the checked rows and gather the data
                checkedRows.each(function() {
                    // Get the selected value of the dropdowns and inputs in the current row
                    var tabular_flag = $(this).find('select.tabular_flag').val();
                    var convocation_id = $(this).find('select.convocation_id').val();
                    var tabular_flag_sign = $(this).find('select.tabular_flag_sign').val();
                    var selected_student_id = $(this).find('input.selected_student_id').val();

                    // Create an object with the values
                    var rowData = {
                        tabular_flag: tabular_flag,
                        convocation_id: convocation_id,
                        tabular_flag_sign: tabular_flag_sign,
                        selected_student_id: selected_student_id,
                        program_name: program_name,
                        batch: batch
                    };

                    // Push the object to the array
                    dataArray.push(rowData);

                    // Log the selected value and the row's content
                    /*console.log("Selected Value tabular_flag: " + tabular_flag);
                    console.log("Selected Value convocation_id: " + convocation_id);
                    console.log("Selected Value tabular_flag_sign: " + tabular_flag_sign);
                    console.log("Selected Value selected_student_id: " + selected_student_id);
                    console.log("Row Content: " + $(this).text());*/
                });

                // Log the entire array
                //console.log("Data Array: ", dataArray);

                var batch = $("#batch").val();
                var convo_year = $("#convo_year").val();

                var _token = $('meta[name="csrf-token"]').attr('content');

                var dataTable = $('#example23').DataTable();
                // Destroy the DataTable instance
                dataTable.destroy();

                $.ajax({
                    url: "{{route('student-convocation-data-update')}}",
                    type: "POST",
                    data: {_token:_token,
                        batch:batch,
                        record:dataArray},
                    success: function (data) {
                        $("#content").html(data);
                        $(".alert-success").html('Record updated successfully');

                        $('#example23').DataTable({
                            responsive: false,
                            dom: 'Bfrtip',
                            order: true,
                            paging: false,
                            buttons: [
                                'copy', 'csv', 'excel', 'pdf', 'print'
                            ]
                        });
                        $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
                    }
                });

                // You can also use the dataArray in your form submission or any other operation
                // $("#tabulationForm").submit();
            });
        });



        $('#checkAll').click(function() {
            $('.checkItem').prop('checked', this.checked);
        });

        $('.checkItem').click(function() {
            if (!$(this).prop('checked')) {
                $('#checkAll').prop('checked', false);
            }

            if ($('.checkItem:checked').length === $('.checkItem').length) {
                $('#checkAll').prop('checked', true);
            }
        });


        /*$("#submitData").on('click',function (){
            var batch = $("#batch").val();
            var convo_year = $("#convo_year").val();
            var _token = $('meta[name="csrf-token"]').attr('content');

            $.ajax({
                url: "{ {route('tabulation-report')}}",
                type: "GET",
                data: {_token:_token,
                    batch:batch,
                    convo_year:convo_year},
                success: function (data) {
                    //window.
                }
            });

        });*/


       /* $("#tabulationSheet").on('click',function (){
            var batch = $("#batch").val();
            var convo_year = $("#convo_year").val();
            var _token = $('meta[name="csrf-token"]').attr('content');

            $.ajax({
                url: "{ {route('tabulation-report')}}",
                type: "GET",
                data: {_token:_token,
                    batch:batch,
                    convo_year:convo_year},
                success: function (data) {
                    window.
                }
            });

        });*/

    </script>

@endsection
