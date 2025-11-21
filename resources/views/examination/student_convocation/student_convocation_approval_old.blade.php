@extends('layout.main')
@section('title','Student Convocation Approval')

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
                                                <option value="{{$p->program_id}}" type="number">{{$p->program_name}}</option>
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


        $("#submitBtn").on('click',function (){
            var batch = $("#batch").val();
            var _token = $('meta[name="csrf-token"]').attr('content');

            $("#loadingIcon").show();

            $.ajax({
                url: "{{route('student-convocation-approval-search')}}",
                type: "POST",
                data: {_token:_token,
                    batch:batch},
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

@endsection
