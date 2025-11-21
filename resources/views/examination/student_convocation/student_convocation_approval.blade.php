@extends('layout.main')
@section('title', 'Student Convocation Approval')

@section('main')
    <?php
    $userinfo = Session::get('userinfo');

    $userid = $userinfo->emp_id;
    $user_name = $userinfo->emp_name;
    $gender = $userinfo->gender;

    $age = new DateTime($userinfo->initial_joining_date);
    $now = new DateTime();
    $interval = $now->diff($age);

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
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>

                    <li class="breadcrumb-item active">Update Student Flag</li>
                </ol>
            </div>
        </div>
    </div>

    <div id="loadingIcon"
         style="position: fixed;padding: 0;margin: 0px auto;top: 0;left: 0;width: 100%;height: 100%;background: rgba(0, 0, 0, 0.5);z-index: 99; text-align: center; display: none">
        <img src="{{ asset('/public/loading_icon/grey_style.gif') }}" width="10%"
             style="position: relative;top: 50%;-ms-transform: translateY(-50%);    transform: translateY(-50%);">
    </div>

    <div class="row">
        <div class="col-md-12">

            @if (session()->has('status'))
                <div class="alert alert-success">
                    {{ session()->get('status') }}
                </div>
            @endif

            @if (session()->has('errors'))
                <div class="alert alert-danger">
                    {{ session()->get('errors') }}
                </div>
            @endif

            <div class="card">

                <div class="card-body p-b-0">
                    {{--                    <h4 class="card-title">Search Result</h4> --}}

                    <div id="content" class="table-responsive m-t-40">
                        <table id="example23" class="display nowrap table table-hover table-striped table-bordered"
                               cellspacing="0" width="100%">
                            <thead class="bg-success text-white">
                            <tr>
                                <th><strong>Action</strong></th>
                                <th><strong>Batch ID</strong></th>
                                <th><strong>Student ID</strong></th>
                                <th><strong>Program Name</strong></th>
                                <th><strong>Batch</strong></th>
                            </tr>
                            </thead>
                            <tbody id="content">
                            @foreach ($data as $row)
                                @if ( ($row->dean_id == $userid && $row->dean_status == 'Pending') || ($row->controller_id == $userid && $row->controller_status == 'Pending') || ($row->vc_id == $userid && $row->vc_status == 'Pending') )
                                <tr>
                                    <td>
                                        @if ( ($row->dean_id == $userid && $row->dean_status == 'Pending') || ($row->controller_id == $userid && $row->controller_status == 'Pending') || ($row->vc_id == $userid && $row->vc_status == 'Pending') )
                                        <button type="button" class="btn btn-sm btn-clr"
                                                onclick="viewResult(this)">View</button>
                                        @endif

                                        {{-- @if ($row->dean_emp_id == $userid)
                                        <button class="btn btn-success btn-sm" onclick="resultApprovalDean(this);"><i class="fa fa-check"></i></button>
                                        <button class="btn btn-danger btn-sm" onclick="resultRejectDean(this);"><i class="fa fa-times"></i></button>
                                    @elseif($row->registrar_emp_id == $userid)
                                        <button class="btn btn-success btn-sm" onclick="resultApprovalRegistrar(this);"><i class="fa fa-check"></i></button>
                                        <button class="btn btn-danger btn-sm" onclick="resultRejectRegistrar(this);"><i class="fa fa-times"></i></button>
                                    @endif --}}
                                    </td>
                                    <td>{{$row->batch_id}}</td>
                                    <td>{{ $row->student_id }}</td>
                                    <td>{{ $row->program_name }}</td>
                                    <td>{{ $row->class_code }}</td>
                                </tr>
                                @endif
                            @endforeach
                            </tbody>
                        </table>
                    </div>

                </div>

            </div>


            <!-- Modal -->
            <div class="modal bs-example-modal-lg" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" style="display: none;">
                <div class="modal-dialog modal-xl">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title" id="myLargeModalLabel">Tabulation Approval</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                        </div>
                        <div class="modal-body">Content</div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger waves-effect text-left" data-dismiss="modal">Close</button>
                        </div>
                    </div>
                    <!-- /.modal-content -->
                </div>
                <!-- /.modal-dialog -->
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



        $("#submitBtn").on('click', function() {
            var batch = $("#batch").val();
            var _token = $('meta[name="csrf-token"]').attr('content');

            $("#loadingIcon").show();

            $.ajax({
                url: "{{ route('student-convocation-approval-search') }}",
                type: "POST",
                data: {
                    _token: _token,
                    batch: batch
                },
                success: function(data) {
                    $("#content").html(data);

                    $("#loadingIcon").hide();

                }
            });
        });

        function tabulationApprovalDean(button) {
            // Find the row the button is in
            var row = button.closest('tr');

            // Get all buttons in the row
            var buttons = row.querySelectorAll('button');

            // Get all the <td> elements in the row
            var cells = row.getElementsByTagName('td');

            // Get the third <td> (index 2, since indices start at 0)
            var thirdCell = cells[2].textContent;

            var emp_id = '{{ $userid }}';
            var _token = $('meta[name="csrf-token"]').attr('content');

            $("#loadingIcon").show();

            $.ajax({
                url: "{{ route('student-convocation-approval-post-dean') }}",
                type: "POST",
                data: {
                    _token: _token,
                    thirdCell: thirdCell,
                    emp_id: emp_id
                },
                success: function(data) {

                    if (data == 'Y') {
                        // Hide the button that triggered the action
                        buttons.forEach(function(btn) {
                            btn.style.display = 'none';
                        });
                    }

                    $("#loadingIcon").hide();
                }
            });
        }

        function tabulationRejectDean(button) {
            // Find the row the button is in
            var row = button.closest('tr');

            // Get all buttons in the row
            var buttons = row.querySelectorAll('button');

            // Get all the <td> elements in the row
            var cells = row.getElementsByTagName('td');

            // Get the third <td> (index 2, since indices start at 0)
            var thirdCell = cells[2].textContent;

            var emp_id = '{{ $userid }}';
            var _token = $('meta[name="csrf-token"]').attr('content');

            $("#loadingIcon").show();

            $.ajax({
                url: "{{ route('student-convocation-reject-post-dean') }}",
                type: "POST",
                data: {
                    _token: _token,
                    thirdCell: thirdCell,
                    emp_id: emp_id
                },
                success: function(data) {

                    if (data == 'Y') {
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


        function tabulationApprovalController(button) {
            // Find the row the button is in
            var row = button.closest('tr');

            // Get all buttons in the row
            var buttons = row.querySelectorAll('button');

            // Get all the <td> elements in the row
            var cells = row.getElementsByTagName('td');

            // Get the third <td> (index 2, since indices start at 0)
            var thirdCell = cells[2].textContent;

            var emp_id = '{{ $userid }}';
            var _token = $('meta[name="csrf-token"]').attr('content');

            $("#loadingIcon").show();

            $.ajax({
                url: "{{ route('student-convocation-approval-post-controller') }}",
                type: "POST",
                data: {
                    _token: _token,
                    thirdCell: thirdCell,
                    emp_id: emp_id
                },
                success: function(data) {

                    if (data == 'Y') {
                        // Hide the button that triggered the action
                        buttons.forEach(function(btn) {
                            btn.style.display = 'none';
                        });
                    }

                    $("#loadingIcon").hide();
                }
            });
        }


        function tabulationRejectController(button) {
            // Find the row the button is in
            var row = button.closest('tr');

            // Get all buttons in the row
            var buttons = row.querySelectorAll('button');

            // Get all the <td> elements in the row
            var cells = row.getElementsByTagName('td');

            // Get the third <td> (index 2, since indices start at 0)
            var thirdCell = cells[2].textContent;

            var emp_id = '{{ $userid }}';
            var _token = $('meta[name="csrf-token"]').attr('content');

            $("#loadingIcon").show();

            $.ajax({
                url: "{{ route('student-convocation-reject-post-controller') }}",
                type: "POST",
                data: {
                    _token: _token,
                    thirdCell: thirdCell,
                    emp_id: emp_id
                },
                success: function(data) {

                    if (data == 'Y') {
                        // Hide the button that triggered the action
                        buttons.forEach(function(btn) {
                            btn.style.display = 'none';
                        });
                    }

                    $("#loadingIcon").hide();
                }
            });
        }


        function tabulationApprovalVc(button) {
            // Find the row the button is in
            var row = button.closest('tr');

            // Get all buttons in the row
            var buttons = row.querySelectorAll('button');

            // Get all the <td> elements in the row
            var cells = row.getElementsByTagName('td');

            // Get the third <td> (index 2, since indices start at 0)
            var thirdCell = cells[2].textContent;

            var emp_id = '{{ $userid }}';
            var _token = $('meta[name="csrf-token"]').attr('content');

            $("#loadingIcon").show();

            $.ajax({
                url: "{{ route('student-convocation-approval-post-vc') }}",
                type: "POST",
                data: {
                    _token: _token,
                    thirdCell: thirdCell,
                    emp_id: emp_id
                },
                success: function(data) {

                    if (data == 'Y') {
                        // Hide the button that triggered the action
                        buttons.forEach(function(btn) {
                            btn.style.display = 'none';
                        });
                    }

                    $("#loadingIcon").hide();
                }
            });
        }


        function tabulationRejectVc(button) {
            // Find the row the button is in
            var row = button.closest('tr');

            // Get all buttons in the row
            var buttons = row.querySelectorAll('button');

            // Get all the <td> elements in the row
            var cells = row.getElementsByTagName('td');

            // Get the third <td> (index 2, since indices start at 0)
            var thirdCell = cells[2].textContent;

            var emp_id = '{{ $userid }}';
            var _token = $('meta[name="csrf-token"]').attr('content');

            $("#loadingIcon").show();

            $.ajax({
                url: "{{ route('student-convocation-reject-post-vc') }}",
                type: "POST",
                data: {
                    _token: _token,
                    thirdCell: thirdCell,
                    emp_id: emp_id
                },
                success: function(data) {

                    if (data == 'Y') {
                        // Hide the button that triggered the action
                        buttons.forEach(function(btn) {
                            btn.style.display = 'none';
                        });
                    }

                    $("#loadingIcon").hide();
                }
            });
        }


        function viewResult(button) {

            $(".modal-body").html();

            // Find the row the button is in
            var row = button.closest('tr');

            // Get all buttons in the row
            var buttons = row.querySelectorAll('button');

            // Get all the <td> elements in the row
            var cells = row.getElementsByTagName('td');

            // Get the third <td> (index 2, since indices start at 0)
            var student_id = cells[2].textContent;
            //var course_id = cells[3].textContent;
            var class_code = cells[3].textContent;
            var batch = cells[1].textContent;


            var emp_id = '{{ $userid }}';
            var _token = $('meta[name="csrf-token"]').attr('content');

            $.ajax({
                url: "{{ route('tabulation-sheet-approval-single-student') }}",
                type: "POST",
                data: {
                    _token: _token,
                    student_id: student_id,
                    class_code: class_code,
                    emp_id: emp_id,
                    batch: batch
                },
                success: function(data) {
                    $(".modal-body").html(data);
                    $("#exampleModal").modal('show');
                }
            });
        }
    </script>

@endsection
