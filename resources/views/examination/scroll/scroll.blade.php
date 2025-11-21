@extends('layout.main')
@section('title', 'Examination Scroll')

@section('main')

    <style>
        #submitBtnReport:hover,
        #submitReport:hover {
            background-color: #23272b !important;
            /* Slightly darker on hover */
        }
    </style>

    <?php
    $userinfo = Session::get('userinfo');
    
    $userid = $userinfo->emp_id;
    $user_name = $userinfo->emp_name;
    $gender = $userinfo->gender;
    //dd($userinfo);
    
    $age = new DateTime($userinfo->initial_joining_date);
    $now = new DateTime();
    $interval = $now->diff($age);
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
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>

                    <li class="breadcrumb-item active">Examination Scroll</li>
                </ol>
            </div>
        </div>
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
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h4 class="card-title" style="width: 209px;">Examination Scroll</h4>
                            <h6 class="card-subtitle" style="width: 209px;">Search Criteria</h6>

                        </div>
                        <div class="col-md-6" style="text-align: -webkit-right;">

                            <div style="text-align: right;width: 127px;">
                                {{-- <button class="btn btn-success" type="button">Search Student</button> --}}
                            </div>

                        </div>

                    </div>

                    <form class="form pt-3" method="post" enctype="multipart/form-data">
                        @CSRF
                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Convocation Year</label>
                                    <select id="convo_year" name="convo_year" class="form-control custom-select select2"
                                        required>
                                        <option value="">Choose Year</option>
                                        @foreach ($year as $y)
                                            <option value="{{ $y->return_value }}" type="number">{{ $y->display_value }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="control-label">Fauclty</label>
                                    <select id="facultyName" name="faculty_name" class="form-control custom-select select2"
                                        onchange="appendProgramOptions(this)" required>
                                        <option value="">Choose Fauclty</option>
                                        @foreach ($fac as $f)
                                            <option value="{{ $f->r }}" type="number">{{ $f->d }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="control-label">Program</label>
                                    <select id="program_name" name="program_name" class="form-control custom-select select2"
                                        required>
                                        <option value="">Choose Program</option>
                                        {{-- @foreach ($program as $p)
                                            <option value="{{$p->return_value}}" type="number">{{$p->display_value}}</option>
                                        @endforeach --}}
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group" id="">
                                    <label>Scroll Status</label>
                                    <select id="scrollStatus" name="scroll_status"
                                        class="form-control custom-select select2" required>
                                        <option value="">Choose Scroll Status</option>
                                        @foreach ($ss as $s)
                                            <option value="{{ $s->r }}" type="number">{{ $s->d }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Project</label>
                                    <select id="projectName" name="project_name" class="form-control custom-select select2"
                                        required>
                                        <option value="">Choose Project</option>
                                        @foreach ($proj as $p)
                                            <option value="{{ $p->project_id }}" type="number">{{ $p->project }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="degree_print_date">Degree Print Date</label>
                                    <input type="text" id="degree_print_date" name="degree_print_date"
                                        class="form-control" placeholder="Select a date">
                                </div>
                            </div>


                        </div> <!-- Row -->

                        {{-- <button id="submitBtn" type="button" class="btn btn-success mr-2">Print Degree</button> --}}
                    </form>
                    <br>
                    <div class="d-flex justify-content-end align-items-center" style="gap: 7px;">


                        <form name="degreeScrollForm" id="degreeScrollForm" method="post"
                            action="{{ route('degree-scroll-report') }}" target="_blank" style="display: inline-block;">
                            @csrf
                            <input type="hidden" name="faculty_id" id="faculty_id">
                            <input type="hidden" name="convocation_id" id="convocation_id">
                            <input type="hidden" name="program_id" id="program_id">
                            <input type="hidden" name="project_id" id="project_id">
                            <input type="hidden" name="scroll_status" id="scroll_status">
                            <input type="hidden" name="action_type" id="action_type">

                            <button id="submitReport" type="submit"
                                style="background-color: #343a40; color: #fff; border: none; padding: 10px 20px; border-radius: 6px; font-size: 14px; font-weight: 600; cursor: pointer; transition: background-color 0.3s;">
                                Report
                            </button>

                            <button id="degreeScroll" type="submit"
                                style="background-color: #343a40; color: #fff; border: none; padding: 10px 20px; border-radius: 6px; font-size: 14px; font-weight: 600; cursor: pointer; transition: background-color 0.3s;">
                                Degree Scroll
                            </button>
                        </form>

                        {{-- <button id="submitBtnReport" type="submit"
                            style="background-color: #343a40; color: #fff; border: none; padding: 10px 20px; border-radius: 6px; font-size: 14px; font-weight: 600; cursor: pointer; transition: background-color 0.3s;">
                            Degree Scroll Position
                        </button>

                        <button id="submitBtnReport" type="submit"
                            style="background-color: #343a40; color: #fff; border: none; padding: 10px 20px; border-radius: 6px; font-size: 14px; font-weight: 600; cursor: pointer; transition: background-color 0.3s;">
                            Other Degree Scroll
                        </button>

                        <button id="submitBtnReport" type="submit"
                            style="background-color: #343a40; color: #fff; border: none; padding: 10px 20px; border-radius: 6px; font-size: 14px; font-weight: 600; cursor: pointer; transition: background-color 0.3s;">
                            Other Scroll
                        </button> --}}
                    </div>
                </div>
            </div>

            {{-- <div class="card">

                <div class="card-body p-b-0">
                    <h4 class="card-title">Search Result</h4>

                    <div class="table-responsive m-t-40">
                        <form method="post" action="{{ route('student-convocation-data-update') }}">
                            @csrf

                            <table id="example23" class="display nowrap table table-hover table-striped table-bordered"
                                cellspacing="0" width="100%">
                                <thead>
                                    <tr>
                                        <th><input type="checkbox" id="checkAll"></th>
                                        <th><strong>Display Student Id</strong></th>
                                        <th><strong>Student Name</strong></th>
                                        <th><strong>Father Name</strong></th>
                                        <th><strong>Degree Name</strong></th>
                                        <th><strong>Enrollment No</strong></th>
                                        <th><strong>Gender</strong></th>
                                        <th><strong>Dob</strong></th>
                                        <th><strong>Remarks</strong></th>
                                        <th><strong>Scroll Status</strong></th>
                                    </tr>
                                </thead>
                                <tbody id="content">

                                </tbody>
                            </table>
                            <button type="button" id="submitData" class="btn btn-warning waves-effect text-left">Submit
                                Now</button>
                        </form>
                    </div>

                </div>

            </div> --}}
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
    <!-- Flatpickr JS -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <!-- Flatpickr CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">


    <script>
        flatpickr("#degree_print_date", {
            dateFormat: "Y-m-d", // Format: 2025-05-14
            altInput: true,
            altFormat: "F j, Y", // Format: May 14, 2025
            allowInput: true,
            defaultDate: "today" // Auto-select today's date
        });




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

        var prog = @json($prog);


        function disableSelectOptions(selector) {
            $(selector).empty().append(`<option value="" selected>No data found</option>`);
        }

        function appendProgramOptions(selected) {
            var selectedValue = selected.value;
            // var rowIndex = selected.name.match(/\d+/)[0];

            if (selectedValue.length > 0) {
                var filteredprog = prog.filter(function(p) {
                    return p.faculty_id === selectedValue;
                });
                var selectElement = $(`[name="program_name"]`);
                selectElement.empty().append(`<option value="">Choose Program</option>`);

                $.each(filteredprog, function(index, p) {
                    selectElement.append(
                        `<option value="${p.return_value}">${p.display_value}</option>`
                    );
                });
            } else {
                disableSelectOptions(`[name="program_name"]`);
            }
        }

        $("#submitBtn").on('click', function() {
            var batch = $("#batch").val();
            var _token = $('meta[name="csrf-token"]').attr('content');

            var dataTable = $('#example23').DataTable();
            // Destroy the DataTable instance
            dataTable.destroy();
            $("#content").html(
                '<p style="text-align: center"><img src="{{ asset('/public/loading_icon/Loading_2.gif') }}" width="50" ></p>'
            );

            $.ajax({
                url: "{{ route('student-convocation-search') }}",
                type: "POST",
                data: {
                    _token: _token,
                    batch: batch
                },
                success: function(data) {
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
                    $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel')
                        .addClass('btn btn-primary mr-1');
                }
            });

        });


        $(document).ready(function() {

            $("#submitBtnReport").on('click', function() {
                var batch = $("#batch").val();
                var convo_year = $("#convo_year").val();
                var std_id = $("#std_id").val();

                $("#a_class_code").val(batch);
                $("#a_cyear").val(convo_year);
                $("#a_single_std_id").val(std_id);
            })

            $("#degreeScroll, #submitReport").on('click', function() {
                var convo_year = $("#convo_year").val();
                var faculty_id = $("#facultyName").val();
                var program_id = $("#program_name").val();
                var scroll_status = $("#scrollStatus").val();
                var project_id = $("#projectName").val();

                $("#convocation_id").val(convo_year);
                $("#faculty_id").val(faculty_id);
                $("#program_id").val(program_id);
                $("#project_id").val(project_id);
                $("#scroll_status").val(scroll_status);
            });

            $('#submitReport').click(function() {
                $('#action_type').val('submitReport');
            });

            $('#degreeScroll').click(function() {
                $('#action_type').val('degreeScroll');
            });



            $("#submitData").on('click', function() {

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
                    url: "{{ route('student-convocation-data-update') }}",
                    type: "POST",
                    data: {
                        _token: _token,
                        batch: batch,
                        record: dataArray
                    },
                    success: function(data) {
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
                        $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel')
                            .addClass('btn btn-primary mr-1');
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
