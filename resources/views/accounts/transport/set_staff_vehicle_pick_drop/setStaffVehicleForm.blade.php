@extends('layout.finance_main')
@section('title', 'Set Staff In Vehicles For Pick & Drop')

@section('main')

    <style>
        ::-webkit-scrollbar {
            width: 15px;
        }

        ::-webkit-scrollbar-track {
            box-shadow: inset 0 0 5px grey;
        }

        ::-webkit-scrollbar-thumb {
            background: #333f4f;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #333F4F;
        }

        .form-head {
            background: #333f4f;
            color: #fff;
            padding: 10px;
            border-radius: 10px;
        }

        .form-head h4 {
            font-weight: 500;
            line-height: 1;
        }

        .form-box {
            border: 3px solid #333F4F;
            padding: 15px;
            border-radius: 10px;
        }

        form.form-box.form.pt-3:hover {
            box-shadow: 5px 5px 5px #333F4F;
            transition: all 0.9s ease;
        }

        .white-box {
            border: 2px solid #fff;
            border-radius: 10px;
        }

        table thead tr th {
            background: #333f4f;
            color: #fff;
            position: sticky;
            top: 0;
            z-index: 1;
        }

        tbody tr td {
            border: 2px solid #333F4F !important;
        }

        tr td:nth-child(4) {
            text-align: left;
        }

        .form-box input:hover {
            box-shadow: 0 3px 12px 0 #333F4F;
            transition: all 0.9s ease;
            font-weight: 500;
            background: #fff;
            color: #333F4F;
        }

        .form-box input {
            border: 2px solid #333F4F !important;
            border-radius: 5px !important;
            background: #fff !important;
        }

        .select2-container {
            border: 2px solid #333F4F !important;
            border-radius: 5px !important;
        }

        .select2-container:hover {
            box-shadow: 0 3px 12px 0 #333F4F;
            transition: all 0.9s ease;
            font-weight: 500;
            background: #fff;
            border-radius: 5px;
            color: #333F4F;
        }

        #submitBtn:hover {
            box-shadow: 0 3px 12px 0 #333F4F;
            transition: all 0.9s ease;
            font-weight: 600;
            background: #fff;
            color: #333F4F;
        }

        #submitBtn {
            background: #333F4F;
        }
    </style>

    {{-- <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Create Bank Code</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('bank.list') }}">Bank Code Listing</a></li>
                    <li class="breadcrumb-item active">Create Bank Code</li>
                </ol>
            </div>
        </div>
    </div> --}}

    <div class="row row mt-lg-n5">
        <div class="col-md-12">

            <div class="card">

                <div class="card-body p-b-0">
                    <!-- Tab panes -->
                    <div class="tab-content">
                        <div class="tab-pane active" id="home7" role="tabpanel">
                            <div>
                                <div class="form-head mb-2 text-center">
                                    <div class="white-box p-1">
                                        <h4>Finance Management System</h4>
                                        <h4>Hamdard University</h4>
                                        <h4>@yield('title')</h4>
                                    </div>
                                </div>

                                @if (session()->has('success'))
                                    <div class="alert alert-success">
                                        {{ session()->get('success') }}
                                    </div>
                                @endif

                                <div class="form-btn">
                                    <ul class="d-flex justify-content-end">
                                        <li id="" class="btn mr-2 btn-primary"><a
                                                href="{{ route('bank.list') }}">View
                                                All</a></li>
                                        {{-- <li id="submitBtn" class="btn mr-2 btn-primary"><a href="#">Update</a></li> --}}
                                    </ul>
                                </div>

                                <div class="alert alert-danger" role="alert" id="duplicate_error" style="display: none;">
                                    Duplicate Data!
                                </div>

                                <form class="form-box form pt-3" action="{{ route('assignEmployeesGradeVehicle.submit') }}"
                                    method="POST" enctype="multipart/form-data">
                                    @CSRF

                                    <div class="row mb-xl-n3">

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Assign Company</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <select name="assign_company" id="check_assign_company"
                                                    class="form-control form_wrapper select2" required>
                                                    <option value="" disabled selected>Select</option>
                                                    @foreach ($companies as $item)
                                                        <option value="{{ $item->company_code }}">
                                                            {{ $item->company_name . ' - (' . $item->company_code . ')' }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            @if ($errors->first('assign_company'))
                                                <div class="text-danger">
                                                    {{ $errors->first('assign_company') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Company Name</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control company_name_check" readonly
                                                        id="company_title" placeholder="Company Name"
                                                        style="border: 2px solid #000000 !important;">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mb-xl-n3">

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Transport Type Code</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <select name="assign_transport_type" id="check_assign_transport_type"
                                                    class="form-control form_wrapper select2" required>
                                                    <option value="" disabled selected>Select</option>
                                                </select>
                                            </div>

                                            @if ($errors->first('assign_transport_type'))
                                                <div class="text-danger">
                                                    {{ $errors->first('assign_transport_type') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Transport Type Name</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" readonly
                                                        id="transport_type_title" placeholder="Transport Type Name"
                                                        style="border: 2px solid #000000 !important;">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mb-xl-n3">

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Transport Nature Code</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <select name="assign_transport_nature" id="check_assign_transport_nature"
                                                    class="form-control form_wrapper select2" required>
                                                    <option value="" disabled selected>Select</option>
                                                </select>
                                            </div>

                                            @if ($errors->first('assign_transport_nature'))
                                                <div class="text-danger">
                                                    {{ $errors->first('assign_transport_nature') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Transport Nature Name</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" readonly
                                                        id="transport_nature_title" placeholder="Transport Nature Name"
                                                        style="border: 2px solid #000000 !important;">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mb-xl-n3">

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Route Number Code</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <select name="assign_route_number" id="check_assign_route_number"
                                                    class="form-control form_wrapper select2" required>
                                                    <option value="" disabled selected>Select</option>
                                                </select>
                                            </div>

                                            @if ($errors->first('assign_route_number'))
                                                <div class="text-danger">
                                                    {{ $errors->first('assign_route_number') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Route Number Name</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" readonly
                                                        id="route_number_title" placeholder="Route Number Name"
                                                        style="border: 2px solid #000000 !important;">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mb-xl-n3">

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Employee Code</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <select name="assign_employee_number" id="check_assign_employee_number"
                                                    class="form-control form_wrapper select2" required>
                                                    <option value="" disabled selected>Select</option>
                                                </select>
                                            </div>

                                            @if ($errors->first('assign_employee_number'))
                                                <div class="text-danger">
                                                    {{ $errors->first('assign_employee_number') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-1">
                                            <div class="form-group mt-2" id="">
                                                <label>Name</label>
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group" id="">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" readonly
                                                        id="employee_number_title" placeholder="Employee Name"
                                                        style="border: 2px solid #000000 !important;">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-1">
                                            <div class="form-group mt-2" id="">
                                                <label>Grade</label>
                                            </div>
                                        </div>

                                        <div class="col-md-1">
                                            <div class="form-group" id="">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" readonly
                                                        id="employee_grade_title" placeholder="Grade"
                                                        style="border: 2px solid #000000 !important;">
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="submit-btn d-flex justify-content-between">
                                        <button id="submitBtn" type="submit" class="btn btn-success mr-2">Save</button>
                                    </div>
                                </form>
                            </div>

                            <div class="card-body p-b-0">
                                <div class="table-responsive scrollit m-t-20">
                                    <table id="example23"
                                        class="display nowrap text-center table table-hover table-striped table-bordered"
                                        cellspacing="0" width="100%">
                                        <thead>
                                            <tr>
                                                <th>SNO</th>
                                                <th>Company</th>
                                                <th>Tranport Type</th>
                                                <th>Tranport Nature</th>
                                                <th>Route No.</th>
                                                <th>Employee Name</th>
                                                <th>Grade</th>
                                                <th>Created at</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                            @foreach ($data_list as $key => $row)
                                                <tr>
                                                    <td>{{ ++$key }}</td>
                                                    <td>{{ $row->assign_company }}</td>
                                                    <td>{{ $row->assign_transport_type }} (
                                                        {{ $row->transport_type_title }} )</td>
                                                    <td>{{ $row->assign_transport_nature }} (
                                                        {{ $row->transport_nature_title }} )</td>
                                                    <td>{{ $row->assign_route_number }} ( {{ $row->route_title }} )</td>
                                                    <td>{{ $row->assign_employee_number }} ( {{ $row->emp_name }} )</td>
                                                    <td>{{ $row->grade }}</td>
                                                    <td>{{ $row->created_at }}</td>
                                                    <td>{{ $row->status }}</td>
                                                    {{-- <td><a href="{{route('chart-edit')}}?id={{base64_encode($row->id)}}" class="btn btn-primary">Edit</a></td> --}}
                                                </tr>
                                            @endforeach

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection


@section('script')

    <script src="{{ asset('assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>

    <script src="{{ asset('assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>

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



            $('#check_assign_transport_type').prop('disabled', true);
            $('#transport_type_title').prop('disabled', true);

            $('#check_assign_transport_nature').prop('disabled', true);
            $('#transport_nature_title').prop('disabled', true);

            $('#check_assign_route_number').prop('disabled', true);
            $('#route_number_title').prop('disabled', true);

            $('#check_assign_employee_number').prop('disabled', true);
            $('#employee_number_title').prop('disabled', true);



            $("#check_assign_company").change(function(e) {

                e.preventDefault();
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                var check_assign_company = $('#check_assign_company').val();
                var check_assign_transport_type = $('#check_assign_transport_type').val();
                var check_assign_transport_nature = $('#check_assign_transport_nature').val();
                var check_assign_route_number = $('#check_assign_route_number').val();
                var check_assign_employee_number = $('#check_assign_employee_number').val();

                $.ajax({
                    url: "{{ url('/acc/set_staff_vehicle_pick_drop/get-companytitlebyid') }}",
                    method: "POST",
                    data: {
                        'assign_company': check_assign_company,
                        'assign_transport_type': check_assign_transport_type,
                        'assign_transport_nature': check_assign_transport_nature,
                        'assign_route_number': check_assign_route_number,
                        'assign_employee_number': check_assign_employee_number,
                    },

                    success: function(data) {
                        $('#company_title').val(data.response.company_title);

                        $('#check_assign_transport_type').prop('disabled', false);
                        $('#transport_type_title').empty();



                        $('#check_assign_transport_type').html(data.response
                            .transport_type_dropdown);

                        $('#check_assign_transport_nature').html(data.response
                            .transport_nature_dropdown);

                        $('#check_assign_route_number').html(data.response
                            .route_number_dropdown);

                        $('#check_assign_employee_number').html(data.response
                            .employee_dropdown);


                        if (data.response.duplicate_error == 1) {
                            $('#duplicate_error').show();
                            $('#submitBtn').attr('disabled', true);
                        } else {
                            $('#duplicate_error').hide();
                            $('#submitBtn').attr('disabled', false);
                        }
                    }
                });
            })


            $("#check_assign_transport_type").change(function(e) {

                e.preventDefault();
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                var check_assign_company = $('#check_assign_company').val();
                var check_assign_transport_type = $('#check_assign_transport_type').val();
                var check_assign_transport_nature = $('#check_assign_transport_nature').val();
                var check_assign_route_number = $('#check_assign_route_number').val();
                var check_assign_employee_number = $('#check_assign_employee_number').val();


                $.ajax({
                    url: "{{ url('/acc/set_staff_vehicle_pick_drop/get-transport_typetitlebyid') }}",
                    method: "POST",
                    data: {
                        'assign_company': check_assign_company,
                        'assign_transport_type': check_assign_transport_type,
                        'assign_transport_nature': check_assign_transport_nature,
                        'assign_route_number': check_assign_route_number,
                        'assign_employee_number': check_assign_employee_number,
                    },

                    success: function(data) {

                        $('#transport_type_title').val(data.response.transport_type_title);

                        $('#check_assign_transport_nature').prop('disabled', false);
                        $('#transport_nature_title').empty();

                        if (data.response.duplicate_error == 1) {
                            $('#duplicate_error').show();
                            $('#submitBtn').attr('disabled', true);
                        } else {
                            $('#duplicate_error').hide();
                            $('#submitBtn').attr('disabled', false);
                        }
                    }
                });
            })

            $("#check_assign_transport_nature").change(function(e) {

                e.preventDefault();
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                var check_assign_company = $('#check_assign_company').val();
                var check_assign_transport_type = $('#check_assign_transport_type').val();
                var check_assign_transport_nature = $('#check_assign_transport_nature').val();
                var check_assign_route_number = $('#check_assign_route_number').val();
                var check_assign_employee_number = $('#check_assign_employee_number').val();

                $.ajax({
                    url: "{{ url('/acc/set_staff_vehicle_pick_drop/get-transport_naturetitlebyid') }}",
                    method: "POST",
                    data: {
                        'assign_company': check_assign_company,
                        'assign_transport_type': check_assign_transport_type,
                        'assign_transport_nature': check_assign_transport_nature,
                        'assign_route_number': check_assign_route_number,
                        'assign_employee_number': check_assign_employee_number,
                    },

                    success: function(data) {

                        $('#transport_nature_title').val(data.response.transport_nature_title);

                        $('#check_route_details').prop('disabled', false);
                        $('#check_route_distance_km').prop('disabled', false);
                        $('#check_title_of_vehicle').prop('disabled', false);
                        $('#check_no_of_seats').prop('disabled', false);
                        $('#check_make').prop('disabled', false);
                        $('#check_model').prop('disabled', false);
                        $('#check_chasis_no').prop('disabled', false);
                        $('#check_engine_no').prop('disabled', false);
                        $('#check_vehicle_no').prop('disabled', false);

                        $('#check_assign_route_number').prop('disabled', false);
                        $('#route_number_title').empty();

                        $('#check_assign_grade_from').prop('disabled', false);
                        $('#check_assign_grade_to').prop('disabled', false);

                        if (data.response.duplicate_error == 1) {
                            $('#duplicate_error').show();
                            $('#submitBtn').attr('disabled', true);
                        } else {
                            $('#duplicate_error').hide();
                            $('#submitBtn').attr('disabled', false);
                        }
                    }
                });
            })


            $("#check_assign_route_number").change(function(e) {

                e.preventDefault();
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                var check_assign_company = $('#check_assign_company').val();
                var check_assign_transport_type = $('#check_assign_transport_type').val();
                var check_assign_transport_nature = $('#check_assign_transport_nature').val();
                var check_assign_route_number = $('#check_assign_route_number').val();
                var check_assign_employee_number = $('#check_assign_employee_number').val();


                $.ajax({
                    url: "{{ url('/acc/set_staff_vehicle_pick_drop/get-route_numbertitlebyid') }}",
                    method: "POST",
                    data: {
                        'assign_company': check_assign_company,
                        'assign_transport_type': check_assign_transport_type,
                        'assign_transport_nature': check_assign_transport_nature,
                        'assign_route_number': check_assign_route_number,
                        'assign_employee_number': check_assign_employee_number,
                    },

                    success: function(data) {

                        $('#route_number_title').val(data.response.route_number_title);

                        $('#check_assign_employee_number').prop('disabled', false);
                        $('#employee_number_title').empty();

                        if (data.response.duplicate_error == 1) {
                            $('#duplicate_error').show();
                            $('#submitBtn').attr('disabled', true);
                        } else {
                            $('#duplicate_error').hide();
                            $('#submitBtn').attr('disabled', false);
                        }
                    }
                });
            })


            $("#check_assign_employee_number").change(function(e) {

                e.preventDefault();
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                var check_assign_company = $('#check_assign_company').val();
                var check_assign_transport_type = $('#check_assign_transport_type').val();
                var check_assign_transport_nature = $('#check_assign_transport_nature').val();
                var check_assign_route_number = $('#check_assign_route_number').val();
                var check_assign_employee_number = $('#check_assign_employee_number').val();


                $.ajax({
                    url: "{{ url('/acc/set_staff_vehicle_pick_drop/get-employee_numbertitlebyid') }}",
                    method: "POST",
                    data: {
                        'assign_company': check_assign_company,
                        'assign_transport_type': check_assign_transport_type,
                        'assign_transport_nature': check_assign_transport_nature,
                        'assign_route_number': check_assign_route_number,
                        'assign_employee_number': check_assign_employee_number,
                    },

                    success: function(data) {
                        $('#employee_number_title').val(data.response
                            .employee_number_title);

                        $('#employee_grade_title').val(data.response
                            .employee_grade_title);


                        if (data.response.duplicate_error == 1) {
                            $('#duplicate_error').show();
                            $('#submitBtn').attr('disabled', true);
                        } else {
                            $('#duplicate_error').hide();
                            $('#submitBtn').attr('disabled', false);
                        }
                    }
                });
            })



            $("#check_assign_route_number").on("keyup", function() {
                checkduplicatedata();
            })

            $("#check_assign_employee_number").on("keyup", function() {
                checkduplicatedata();
            })


            function checkduplicatedata() {

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                var check_assign_company = $('#check_assign_company').val();
                var check_assign_transport_type = $('#check_assign_transport_type').val();
                var check_assign_transport_nature = $('#check_assign_transport_nature').val();
                var check_assign_route_number = $('#check_assign_route_number').val();
                var check_assign_employee_number = $('#check_assign_employee_number').val();

                $.ajax({
                    url: "{{ url('/acc/set_staff_vehicle_pick_drop/checkduplicatedata_forsetStaffVehicle') }}",
                    method: "POST",
                    data: {
                        'assign_company': check_assign_company,
                        'assign_transport_type': check_assign_transport_type,
                        'assign_transport_nature': check_assign_transport_nature,
                        'assign_route_number': check_assign_route_number,
                        'assign_employee_number': check_assign_employee_number,
                    },

                    success: function(data) {

                        if (data.response.duplicate_error == 1) {
                            $('#duplicate_error').show();
                            $('#submitBtn').attr('disabled', true);
                        } else {
                            $('#duplicate_error').hide();
                            $('#submitBtn').attr('disabled', false);
                        }
                    }
                });
            }

            $(".alert-success").delay(2000).slideUp(300);
        });
    </script>

@endsection
