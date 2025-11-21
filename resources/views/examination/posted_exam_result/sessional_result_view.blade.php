@extends('layout.main')
@section('title','Posted Sessional Exam Status')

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
            <h4 class="text-themecolor">Posted Sessional Exam Status</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>

                    <li class="breadcrumb-item active">Posted Sessional Exam Status</li>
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
                    <h4 class="card-title"></h4>

                    <div id="content" class="table-responsive m-t-40">

                            <table id="example23"
                                   class="display nowrap table table-hover table-striped table-bordered"
                                   cellspacing="0" width="100%">
                                <thead>
                                <tr>
                                    <th>Action</th>
                                    <th>Entry User</th>
                                    <th>Dean Name</th>
                                    <th>Registrar Name</th>
                                    <th>Student ID</th>
                                    <th>Student Name</th>
                                    <th>Campus</th>
                                    <th>Program Name</th>
                                    <th>Course ID</th>
                                    <th>Offer No</th>
                                    <th>Offer Type</th>
                                    <th>Attachment</th>
                                </tr>
                                </thead>
                                <tbody id="content">
                                    @foreach($data as $row)
                                        <tr>
                                            <td>
                                                <button type="button" class="btn btn-sm btn-dark" onclick="viewResult(this)">View</button>
                                            </td>
                                            <td>{{$row->entry_user}}</td>
                                            <td>
                                                {{$row->dean_name}}
                                                @if($row->dean_status == 'Pending')

                                                    <div class=" label label-table label-warning">(Pending)</div>
                                                    @elseif($row->dean_status == 'Reject')
                                                    <div class=" label label-table label-danger">(Rejected)</div>

                                                @elseif($row->dean_status == 'Approved')

                                                    <div class=" label label-table label-success">(Approved)</div>
                                                @endif
                                            </td>
                                            <td>
                                                {{$row->registrar_name}}
                                                @if($row->registrar_status == 'Pending')
                                                    <div class=" label label-table label-warning"> (Pending)</div>
                                                @elseif($row->registrar_status == 'Reject')
                                                    <div class=" label label-table label-danger">(Rejected)</div>

                                                @elseif($row->registrar_status == 'Approved')

                                                    <div class=" label label-table label-success"> (Approved)</div>
                                                @endif
                                            </td>
                                            <td>{{$row->student_id}}</td>
                                            <td>{{$row->student_name}}</td>
                                            <td>{{$row->project}}</td>
                                            <td>{{$row->program_short_name}}</td>
                                            <td>{{$row->course_id}}</td>
                                            <td>{{$row->offer_no}}</td>
                                            <td>{{$row->class_offer_type}}</td>
                                            <td>
                                                <a href="{{url('/public/sessional_exam_approval/'.$row->document)}}" target="_blank">
                                                    {{$row->document}}
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                    </div>

                </div>

            </div>



                <!-- Modal -->
                <div class="modal fade" id="exampleModal" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">Marks Approval</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <p class="ml-3 mt-3">Marks highlighted in red have been updated.</p>
                            <div class="modal-body">

                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Modal -->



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
            var _token = $('meta[name="csrf-token"]').attr('content');

            $("#loadingIcon").show();

            $.ajax({
                url: "{{route('posted-sessional-exam-sheet-search')}}",
                type: "POST",
                data: {_token:_token,
                    student_id:student_id,
                    offer_no:offer_no},
                success: function (data) {
                    $("#content").html(data);

                    $("#loadingIcon").hide();

                }
            });

        });

        function viewResult(button){

            $(".modal-body").html();

            // Find the row the button is in
            var row = button.closest('tr');

            // Get all buttons in the row
            var buttons = row.querySelectorAll('button');

            // Get all the <td> elements in the row
            var cells = row.getElementsByTagName('td');

            // Get the third <td> (index 2, since indices start at 0)
            var student_id = cells[4].textContent;
            var course_id = cells[8].textContent;
            var offer_no = cells[9].textContent;


            var emp_id = '{{$userid}}';
            var _token = $('meta[name="csrf-token"]').attr('content');


            $.ajax({
                url: "{{route('posted-sessional-exam-sheet-approval-single-student')}}",
                type: "POST",
                data: {_token:_token,
                    student_id:student_id,
                    offer_no:offer_no,
                    course_id:course_id,
                emp_id:emp_id},
                success: function (data) {
                    $(".modal-body").html(data);
                    $("#exampleModal").modal('show');

                }
            });


        }


        function resultApprovalDean(button){
            // Find the row the button is in
            var row = button.closest('tr');

            // Get all buttons in the row
            var buttons = row.querySelectorAll('button');

            // Get all the <td> elements in the row
            var cells = row.getElementsByTagName('td');

            // Get the third <td> (index 2, since indices start at 0)
            var student_id = cells[4].textContent;
            var course_id = cells[8].textContent;
            var offer_no = cells[9].textContent;

            var emp_id = '{{$userid}}';
            var _token = $('meta[name="csrf-token"]').attr('content');

            $("#loadingIcon").show();

            $.ajax({
                url: "{{route('posted-sessional-exam-sheet-approval-dean')}}",
                type: "POST",
                data: {_token:_token,
                    student_id:student_id,
                    offer_no:offer_no,
                    course_id:course_id,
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


        function resultRejectDean(button){
            // Find the row the button is in
            var row = button.closest('tr');

            // Get all buttons in the row
            var buttons = row.querySelectorAll('button');

            // Get all the <td> elements in the row
            var cells = row.getElementsByTagName('td');

            // Get the third <td> (index 2, since indices start at 0)
            var student_id = cells[4].textContent;
            var course_id = cells[8].textContent;
            var offer_no = cells[9].textContent;

            var emp_id = '{{$userid}}';
            var _token = $('meta[name="csrf-token"]').attr('content');

            $("#loadingIcon").show();

            $.ajax({
                url: "{{route('posted-sessional-exam-sheet-reject-dean')}}",
                type: "POST",
                data: {_token:_token,
                    student_id:student_id,
                    offer_no:offer_no,
                    course_id:course_id,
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


        function resultApprovalRegistrar(button){
            // Find the row the button is in
            var row = button.closest('tr');

            // Get all buttons in the row
            var buttons = row.querySelectorAll('button');

            // Get all the <td> elements in the row
            var cells = row.getElementsByTagName('td');

            // Get the third <td> (index 2, since indices start at 0)
            var student_id = cells[4].textContent;
            var course_id = cells[8].textContent;
            var offer_no = cells[9].textContent;

            var emp_id = '{{$userid}}';
            var _token = $('meta[name="csrf-token"]').attr('content');

            $("#loadingIcon").show();

            $.ajax({
                url: "{{route('posted-sessional-exam-sheet-approval-registrar')}}",
                type: "POST",
                data: {_token:_token,
                    student_id:student_id,
                    offer_no:offer_no,
                    course_id:course_id,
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


        function resultRejectRegistrar(button){
            // Find the row the button is in
            var row = button.closest('tr');

            // Get all buttons in the row
            var buttons = row.querySelectorAll('button');

            // Get all the <td> elements in the row
            var cells = row.getElementsByTagName('td');

            // Get the third <td> (index 2, since indices start at 0)
            var student_id = cells[4].textContent;
            var course_id = cells[8].textContent;
            var offer_no = cells[9].textContent;

            var emp_id = '{{$userid}}';
            var _token = $('meta[name="csrf-token"]').attr('content');

            $("#loadingIcon").show();

            $.ajax({
                url: "{{route('posted-sessional-exam-sheet-reject-registrar')}}",
                type: "POST",
                data: {_token:_token,
                    student_id:student_id,
                    offer_no:offer_no,
                    course_id:course_id,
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
