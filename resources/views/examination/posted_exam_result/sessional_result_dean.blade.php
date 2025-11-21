@extends('layout.main')
@section('title','Enter Sessional Exam Marks')

@section('main')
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
            <h4 class="text-themecolor">Enter Sessional Exam Marks</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>

                    <li class="breadcrumb-item active">Enter Sessional Exam Marks</li>
                </ol>
            </div>
        </div>
    </div>

    <div id="loadingIcon" style="position: fixed;padding: 0;margin: 0px auto;top: 0;left: 0;width: 100%;height: 100%;background: rgba(0, 0, 0, 0.5);z-index: 99; text-align: center; display: none">
        <img src="{{asset('/public/loading_icon/grey_style.gif')}}" width="10%" style="position: relative;top: 50%;-ms-transform: translateY(-50%);    transform: translateY(-50%);">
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
                        <h4 class="card-title">Posted Sessional Exam</h4>
                        <h6 class="card-subtitle">Search Criteria</h6>

                        <form class="form pt-3" method="post" enctype="multipart/form-data" >
                            @CSRF
                            <div class="row">
                                <input type="hidden" name="emp_id" id="emp_id" value="{{$userid}}">
                                <input type="hidden" name="project_id" id="project_id" value="{{$userinfo->project_id}}">

                                <div class="col-md-2" >
                                    <div class="form-group">
                                        <label class="control-label">Offer No</label>
                                        <input type="text" class="form-control" name="offer_no" id="offer_no" required>
                                    </div>
                                </div>

                                <div class="col-md-2" >
                                    <div class="form-group">
                                        <label class="control-label">Student ID</label>
                                        <input type="text" class="form-control" name="student_id" id="student_id" required>
                                    </div>
                                </div>

                                {{--<div class="col-md-2" >
                                    <div class="form-group">
                                        <label class="control-label">Activity Total Marks</label>
                                        <input type="text" class="form-control" name="total_marks" id="total_marks" required>
                                    </div>
                                </div>

                                <div class="col-md-2" >
                                    <div class="form-group">
                                        <label class="control-label">Activity Obtain Marks</label>
                                        <input type="text" class="form-control" name="obtain_marks" id="obtain_marks" required>
                                    </div>
                                </div>--}}

                            </div> <!-- Row -->

                            <button id="submitBtn" type="button" class="btn btn-success mr-2">Search Students</button>
                        </form>

                    </div>
                </div>

                <div class="card">

                    <div class="card-body p-b-0">
                        <h4 class="card-title">Search Result</h4>

                        <div id="content" class="table-responsive m-t-40">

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


        $("#submitBtn").on('click',function (){
            var student_id = $("#student_id").val();
            var offer_no = $("#offer_no").val();
            var total_marks = $("#total_marks").val();
            var obtain_marks = $("#obtain_marks").val();
            var emp_id = $("#emp_id").val();
            var project_id = $("#project_id").val();
            var _token = $('meta[name="csrf-token"]').attr('content');

            $("#loadingIcon").show();

            $.ajax({
                url: "{{route('add-sessional-exam-sheet-search')}}",
                type: "POST",
                data: {_token:_token,
                    student_id:student_id,
                    offer_no:offer_no,
                    total_marks:total_marks,
                    obtain_marks:obtain_marks,
                    emp_id:emp_id,
                    project_id:project_id},
                success: function (data) {
                    $("#content").html(data);

                    $("#loadingIcon").hide();

                }
            });

        });

        function tabulationApprovalDean(button){
            // Find the row the button is in
            var row = button.closest('tr');

            // Get all buttons in the row
            var buttons = row.querySelectorAll('button');

            // Get all the <td> elements in the row
            var cells = row.getElementsByTagName('td');

            // Get the third <td> (index 2, since indices start at 0)
            var thirdCell = cells[2].textContent;

            var emp_id = '{{$userid}}';
            var _token = $('meta[name="csrf-token"]').attr('content');

            $("#loadingIcon").show();

            $.ajax({
                url: "{{route('student-convocation-approval-post-dean')}}",
                type: "POST",
                data: {_token:_token,
                    thirdCell:thirdCell,
                    emp_id:emp_id},
                success: function (data) {

                    if(data == 'Y'){
                        // Hide the button that triggered the action
                        buttons.forEach(function(btn) {
                            btn.style.display = 'none';
                        });
                    }

                    $("#loadingIcon").hide();

                }
            });
        }

        function tabulationRejectDean(button){
            // Find the row the button is in
            var row = button.closest('tr');

            // Get all buttons in the row
            var buttons = row.querySelectorAll('button');

            // Get all the <td> elements in the row
            var cells = row.getElementsByTagName('td');

            // Get the third <td> (index 2, since indices start at 0)
            var thirdCell = cells[2].textContent;

            var emp_id = '{{$userid}}';
            var _token = $('meta[name="csrf-token"]').attr('content');

            $("#loadingIcon").show();

            $.ajax({
                url: "{{route('student-convocation-reject-post-dean')}}",
                type: "POST",
                data: {_token:_token,
                    thirdCell:thirdCell,
                    emp_id:emp_id},
                success: function (data) {

                    if(data == 'Y'){
                        // Hide the button that triggered the action
                        //$(button).hide();
                        if (data == 'Y') {
                            buttons.forEach(function(btn) {
                                btn.style.display = 'none';
                            });
                        }
                    }

                    $("#loadingIcon").hide();

                }
            });
        }


        function tabulationApprovalController(button){
            // Find the row the button is in
            var row = button.closest('tr');

            // Get all buttons in the row
            var buttons = row.querySelectorAll('button');

            // Get all the <td> elements in the row
            var cells = row.getElementsByTagName('td');

            // Get the third <td> (index 2, since indices start at 0)
            var thirdCell = cells[2].textContent;

            var emp_id = '{{$userid}}';
            var _token = $('meta[name="csrf-token"]').attr('content');

            $("#loadingIcon").show();

            $.ajax({
                url: "{{route('student-convocation-approval-post-controller')}}",
                type: "POST",
                data: {_token:_token,
                    thirdCell:thirdCell,
                    emp_id:emp_id},
                success: function (data) {

                    if(data == 'Y'){
                        // Hide the button that triggered the action
                        buttons.forEach(function(btn) {
                            btn.style.display = 'none';
                        });
                    }

                    $("#loadingIcon").hide();

                }
            });
        }


        function tabulationRejectController(button){
            // Find the row the button is in
            var row = button.closest('tr');

            // Get all buttons in the row
            var buttons = row.querySelectorAll('button');

            // Get all the <td> elements in the row
            var cells = row.getElementsByTagName('td');

            // Get the third <td> (index 2, since indices start at 0)
            var thirdCell = cells[2].textContent;

            var emp_id = '{{$userid}}';
            var _token = $('meta[name="csrf-token"]').attr('content');

            $("#loadingIcon").show();

            $.ajax({
                url: "{{route('student-convocation-reject-post-controller')}}",
                type: "POST",
                data: {_token:_token,
                    thirdCell:thirdCell,
                    emp_id:emp_id},
                success: function (data) {

                    if(data == 'Y'){
                        // Hide the button that triggered the action
                        buttons.forEach(function(btn) {
                            btn.style.display = 'none';
                        });
                    }

                    $("#loadingIcon").hide();

                }
            });
        }


        function tabulationApprovalVc(button){
            // Find the row the button is in
            var row = button.closest('tr');

            // Get all buttons in the row
            var buttons = row.querySelectorAll('button');

            // Get all the <td> elements in the row
            var cells = row.getElementsByTagName('td');

            // Get the third <td> (index 2, since indices start at 0)
            var thirdCell = cells[2].textContent;

            var emp_id = '{{$userid}}';
            var _token = $('meta[name="csrf-token"]').attr('content');

            $("#loadingIcon").show();

            $.ajax({
                url: "{{route('student-convocation-approval-post-vc')}}",
                type: "POST",
                data: {_token:_token,
                    thirdCell:thirdCell,
                    emp_id:emp_id},
                success: function (data) {

                    if(data == 'Y'){
                        // Hide the button that triggered the action
                        buttons.forEach(function(btn) {
                            btn.style.display = 'none';
                        });
                    }

                    $("#loadingIcon").hide();

                }
            });
        }


        function tabulationRejectVc(button){
            // Find the row the button is in
            var row = button.closest('tr');

            // Get all buttons in the row
            var buttons = row.querySelectorAll('button');

            // Get all the <td> elements in the row
            var cells = row.getElementsByTagName('td');

            // Get the third <td> (index 2, since indices start at 0)
            var thirdCell = cells[2].textContent;

            var emp_id = '{{$userid}}';
            var _token = $('meta[name="csrf-token"]').attr('content');

            $("#loadingIcon").show();

            $.ajax({
                url: "{{route('student-convocation-reject-post-vc')}}",
                type: "POST",
                data: {_token:_token,
                    thirdCell:thirdCell,
                    emp_id:emp_id},
                success: function (data) {

                    if(data == 'Y'){
                        // Hide the button that triggered the action
                        buttons.forEach(function(btn) {
                            btn.style.display = 'none';
                        });
                    }

                    $("#loadingIcon").hide();

                }
            });
        }

    </script>
<script>
    function validateMarks(input, totalMarks) {
        console.log('chal rha hai');

        if (parseFloat(input.value) > parseFloat(totalMarks)) {
            alert("Obtained marks cannot be greater than total marks.");
            input.value = totalMarks; // Reset to max allowable
        }
    }
</script>

@endsection
