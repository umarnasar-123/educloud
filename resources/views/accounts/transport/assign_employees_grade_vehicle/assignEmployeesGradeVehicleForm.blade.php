@extends('layout.finance_main')
@section('title', 'Assign Employees Grade To Allow Vehicles')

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
                                                <label>Head Of Transport</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <select name="assign_head_of_transport" id="check_assign_head_of_transport"
                                                    class="form-control form_wrapper select2" required>
                                                    <option value="" disabled selected>Select</option>
                                                </select>
                                            </div>

                                            @if ($errors->first('assign_head_of_transport'))
                                                <div class="text-danger">
                                                    {{ $errors->first('assign_head_of_transport') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Head Of Transport Name</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" readonly
                                                        id="head_of_transport_title" placeholder="Head Of Transport Name"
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
                                            <div class="form-group mt-2">
                                                <label>Route Details</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="route_details"
                                                        id="check_route_details" placeholder="Route Details">
                                                </div>
                                            </div>
                                            @if ($errors->first('route_details'))
                                                <div class="text-danger">
                                                    {{ $errors->first('route_details') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group mt-2">
                                                <label>Route Distance KM</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="route_distance_km"
                                                        id="check_route_distance_km" placeholder="Route Distance KM">
                                                </div>
                                            </div>
                                        </div>

                                    </div>

                                    <div class="row mb-xl-n3">

                                        <div class="col-md-2">
                                            <div class="form-group mt-2">
                                                <label>Title Of Vehicle</label>
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="title_of_vehicle"
                                                        id="check_title_of_vehicle" placeholder="Title Of Vehicle">
                                                </div>
                                            </div>
                                            @if ($errors->first('title_of_vehicle'))
                                                <div class="text-danger">
                                                    {{ $errors->first('title_of_vehicle') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group mt-2">
                                                <label>No. Of Seats</label>
                                            </div>
                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="no_of_seats"
                                                        id="check_no_of_seats" placeholder="No. Of Seats">
                                                </div>
                                            </div>
                                            @if ($errors->first('no_of_seats'))
                                                <div class="text-danger">
                                                    {{ $errors->first('no_of_seats') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-1">
                                            <div class="form-group mt-2">
                                                <label>Make</label>
                                            </div>
                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="make"
                                                        id="check_make" placeholder="Make">
                                                </div>
                                            </div>
                                            @if ($errors->first('make'))
                                                <div class="text-danger">
                                                    {{ $errors->first('make') }}
                                                </div>
                                            @endif
                                        </div>

                                    </div>

                                    <div class="row mb-xl-n3">

                                        <div class="col-md-2">
                                            <div class="form-group mt-2">
                                                <label>Model</label>
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="model"
                                                        id="check_model" placeholder="Model">
                                                </div>
                                            </div>
                                            @if ($errors->first('model'))
                                                <div class="text-danger">
                                                    {{ $errors->first('model') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group mt-2">
                                                <label>Chasis No.</label>
                                            </div>
                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="chasis_no"
                                                        id="check_chasis_no" placeholder="Chasis No.">
                                                </div>
                                            </div>
                                            @if ($errors->first('chasis_no'))
                                                <div class="text-danger">
                                                    {{ $errors->first('chasis_no') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-1">
                                            <div class="form-group mt-2">
                                                <label>Engine No.</label>
                                            </div>
                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="engine_no"
                                                        id="check_engine_no" placeholder="Engine No.">
                                                </div>
                                            </div>
                                            @if ($errors->first('engine_no'))
                                                <div class="text-danger">
                                                    {{ $errors->first('engine_no') }}
                                                </div>
                                            @endif
                                        </div>

                                    </div>

                                    <div class="row mb-xl-n3">

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Vehicle No.</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="vehicle_no"
                                                        id="check_vehicle_no" placeholder="Vehicle No.">
                                                </div>
                                            </div>
                                            @if ($errors->first('vehicle_no'))
                                                <div class="text-danger">
                                                    {{ $errors->first('vehicle_no') }}
                                                </div>
                                            @endif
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
                                            <div class="form-group mt-2">
                                                <label>Grade From</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <select name="assign_grade_from" id="check_assign_grade_from"
                                                    class="form-control form_wrapper select2" required>
                                                    <option value="" disabled selected>Select</option>
                                                </select>
                                            </div>

                                            @if ($errors->first('assign_grade_from'))
                                                <div class="text-danger">
                                                    {{ $errors->first('assign_grade_from') }}
                                                </div>
                                            @endif
                                        </div>


                                        <div class="col-md-2">
                                            <div class="form-group mt-2">
                                                <label>Grade To</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <select name="assign_grade_to" id="check_assign_grade_to"
                                                    class="form-control form_wrapper select2" required>
                                                    <option value="" disabled selected>Select</option>
                                                </select>
                                            </div>

                                            @if ($errors->first('assign_grade_to'))
                                                <div class="text-danger">
                                                    {{ $errors->first('assign_grade_to') }}
                                                </div>
                                            @endif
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
                                                <th>Head Of Transport</th>
                                                <th>Tranport Type</th>
                                                <th>Tranport Nature</th>
                                                <th>Route Details</th>
                                                <th>Route Distance KM</th>
                                                <th>Title Of Vehicle</th>
                                                <th>No. Of Seats</th>
                                                <th>Make</th>
                                                <th>Model</th>
                                                <th>Chasis No.</th>
                                                <th>Engine No.</th>
                                                <th>Vehicle No.</th>
                                                <th>Route No.</th>
                                                <th>Grade From</th>
                                                <th>Grade To</th>
                                                <th>Created at</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                            @foreach ($data_list as $key => $row)
                                                <tr>
                                                    <td>{{ ++$key }}</td>
                                                    <td>{{ $row->assign_company }}</td>
                                                    <td>{{ $row->assign_head_of_transport }} (
                                                        {{ $row->head_of_transport_title }} )</td>
                                                    <td>{{ $row->assign_transport_type }} (
                                                        {{ $row->transport_type_title }} )</td>
                                                    <td>{{ $row->assign_transport_nature }} (
                                                        {{ $row->transport_nature_title }} )</td>
                                                    <td>{{ $row->route_details }}</td>
                                                    <td>{{ $row->route_distance_km }}</td>
                                                    <td>{{ $row->title_of_vehicle }}</td>
                                                    <td>{{ $row->no_of_seats }}</td>
                                                    <td>{{ $row->make }}</td>
                                                    <td>{{ $row->model }}</td>
                                                    <td>{{ $row->chasis_no }}</td>
                                                    <td>{{ $row->engine_no }}</td>
                                                    <td>{{ $row->vehicle_no }}</td>
                                                    <td>{{ $row->assign_route_number }} ( {{ $row->route_title }} )</td>
                                                    <td>{{ $row->assign_grade_from }}</td>
                                                    <td>{{ $row->assign_grade_to }}</td>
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



            $('#check_assign_head_of_transport').prop('disabled', true);
            $('#head_of_transport_title').prop('disabled', true);

            $('#check_assign_route_number').prop('disabled', true);
            $('#route_number_title').prop('disabled', true);

            $('#check_assign_transport_type').prop('disabled', true);
            $('#transport_type_title').prop('disabled', true);

            $('#check_assign_transport_nature').prop('disabled', true);
            $('#transport_nature_title').prop('disabled', true);

            $('#check_route_details').prop('disabled', true);
            $('#check_route_distance_km').prop('disabled', true);
            $('#check_title_of_vehicle').prop('disabled', true);
            $('#check_no_of_seats').prop('disabled', true);
            $('#check_make').prop('disabled', true);
            $('#check_model').prop('disabled', true);
            $('#check_chasis_no').prop('disabled', true);
            $('#check_engine_no').prop('disabled', true);
            $('#check_vehicle_no').prop('disabled', true);

            $('#check_assign_route_number').prop('disabled', true);
            $('#route_number_title').prop('disabled', true);

            $('#check_assign_grade_from').prop('disabled', true);
            $('#check_assign_grade_to').prop('disabled', true);




            $("#check_assign_company").change(function(e) {

                e.preventDefault();
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                var check_assign_company = $('#check_assign_company').val();
                var check_assign_head_of_transport = $('#check_assign_head_of_transport').val();
                var check_assign_transport_type = $('#check_assign_transport_type').val();
                var check_assign_transport_nature = $('#check_assign_transport_nature').val();
                var check_route_details = $('#check_route_details').val();
                var check_route_distance_km = $('#check_route_distance_km').val();
                var check_title_of_vehicle = $('#check_title_of_vehicle').val();
                var check_no_of_seats = $('#check_no_of_seats').val();
                var check_make = $('#check_make').val();
                var check_model = $('#check_model').val();
                var check_chasis_no = $('#check_chasis_no').val();
                var check_engine_no = $('#check_engine_no').val();
                var check_vehicle_no = $('#check_vehicle_no').val();
                var check_assign_route_number = $('#check_assign_route_number').val();
                var check_assign_grade_from = $('#check_assign_grade_from').val();
                var check_assign_grade_to = $('#check_assign_grade_to').val();


                $.ajax({
                    url: "{{ url('/acc/assign_employees_grade_vehicle/get-companytitlebyid') }}",
                    method: "POST",
                    data: {
                        'assign_company': check_assign_company,
                        'assign_head_of_transport': check_assign_head_of_transport,
                        'assign_transport_type': check_assign_transport_type,
                        'assign_transport_nature': check_assign_transport_nature,
                        'route_details': check_route_details,
                        'route_distance_km': check_route_distance_km,
                        'title_of_vehicle': check_title_of_vehicle,
                        'no_of_seats': check_no_of_seats,
                        'make': check_make,
                        'model': check_model,
                        'chasis_no': check_chasis_no,
                        'engine_no': check_engine_no,
                        'vehicle_no': check_vehicle_no,
                        'assign_route_number': check_assign_route_number,
                        'assign_grade_from': check_assign_grade_from,
                        'assign_grade_to': check_assign_grade_to,
                    },

                    success: function(data) {
                        $('#company_title').val(data.response.company_title);

                        $('#check_assign_head_of_transport').prop('disabled', false);
                        $('#head_of_transport_title').empty();

                        $('#check_assign_head_of_transport').html(data.response
                            .head_of_transport_dropdown);

                        $('#check_assign_route_number').html(data.response
                            .route_number_dropdown);

                        $('#check_assign_transport_type').html(data.response
                            .transport_type_dropdown);

                        $('#check_assign_transport_nature').html(data.response
                            .transport_nature_dropdown);

                        $('#check_assign_grade_from').html(data.response
                            .grade_dropdown);

                        $('#check_assign_grade_to').html(data.response
                            .grade_dropdown);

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


            $("#check_assign_head_of_transport").change(function(e) {

                e.preventDefault();
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                var check_assign_company = $('#check_assign_company').val();
                var check_assign_head_of_transport = $('#check_assign_head_of_transport').val();
                var check_assign_transport_type = $('#check_assign_transport_type').val();
                var check_assign_transport_nature = $('#check_assign_transport_nature').val();
                var check_route_details = $('#check_route_details').val();
                var check_route_distance_km = $('#check_route_distance_km').val();
                var check_title_of_vehicle = $('#check_title_of_vehicle').val();
                var check_no_of_seats = $('#check_no_of_seats').val();
                var check_make = $('#check_make').val();
                var check_model = $('#check_model').val();
                var check_chasis_no = $('#check_chasis_no').val();
                var check_engine_no = $('#check_engine_no').val();
                var check_vehicle_no = $('#check_vehicle_no').val();
                var check_assign_route_number = $('#check_assign_route_number').val();
                var check_assign_grade_from = $('#check_assign_grade_from').val();
                var check_assign_grade_to = $('#check_assign_grade_to').val();


                $.ajax({
                    url: "{{ url('/acc/assign_employees_grade_vehicle/to/get-head_of_transporttitlebyid') }}",
                    method: "POST",
                    data: {
                        'assign_company': check_assign_company,
                        'assign_head_of_transport': check_assign_head_of_transport,
                        'assign_transport_type': check_assign_transport_type,
                        'assign_transport_nature': check_assign_transport_nature,
                        'route_details': check_route_details,
                        'route_distance_km': check_route_distance_km,
                        'title_of_vehicle': check_title_of_vehicle,
                        'no_of_seats': check_no_of_seats,
                        'make': check_make,
                        'model': check_model,
                        'chasis_no': check_chasis_no,
                        'engine_no': check_engine_no,
                        'vehicle_no': check_vehicle_no,
                        'assign_route_number': check_assign_route_number,
                        'assign_grade_from': check_assign_grade_from,
                        'assign_grade_to': check_assign_grade_to,
                    },

                    success: function(data) {
                        $('#head_of_transport_title').val(data.response
                            .head_of_transport_title);

                        $('#check_assign_transport_type').prop('disabled', false);
                        $('#transport_type_title').empty();

                        $('#check_assign_head_of_transport').html(data.response
                            .head_of_transport_dropdown_data);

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
                var check_assign_head_of_transport = $('#check_assign_head_of_transport').val();
                var check_assign_transport_type = $('#check_assign_transport_type').val();
                var check_assign_transport_nature = $('#check_assign_transport_nature').val();
                var check_route_details = $('#check_route_details').val();
                var check_route_distance_km = $('#check_route_distance_km').val();
                var check_title_of_vehicle = $('#check_title_of_vehicle').val();
                var check_no_of_seats = $('#check_no_of_seats').val();
                var check_make = $('#check_make').val();
                var check_model = $('#check_model').val();
                var check_chasis_no = $('#check_chasis_no').val();
                var check_engine_no = $('#check_engine_no').val();
                var check_vehicle_no = $('#check_vehicle_no').val();
                var check_assign_route_number = $('#check_assign_route_number').val();
                var check_assign_grade_from = $('#check_assign_grade_from').val();
                var check_assign_grade_to = $('#check_assign_grade_to').val();


                $.ajax({
                    url: "{{ url('/acc/assign_employees_grade_vehicle/get-route_numbertitlebyid') }}",
                    method: "POST",
                    data: {
                        'assign_company': check_assign_company,
                        'assign_head_of_transport': check_assign_head_of_transport,
                        'assign_transport_type': check_assign_transport_type,
                        'assign_transport_nature': check_assign_transport_nature,
                        'route_details': check_route_details,
                        'route_distance_km': check_route_distance_km,
                        'title_of_vehicle': check_title_of_vehicle,
                        'no_of_seats': check_no_of_seats,
                        'make': check_make,
                        'model': check_model,
                        'chasis_no': check_chasis_no,
                        'engine_no': check_engine_no,
                        'vehicle_no': check_vehicle_no,
                        'assign_route_number': check_assign_route_number,
                        'assign_grade_from': check_assign_grade_from,
                        'assign_grade_to': check_assign_grade_to,
                    },

                    success: function(data) {

                        $('#route_number_title').val(data.response.route_number_title);

                        $('#check_assign_transport_type').prop('disabled', false);
                        $('#transport_type_title').empty();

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
                var check_assign_head_of_transport = $('#check_assign_head_of_transport').val();
                var check_assign_transport_type = $('#check_assign_transport_type').val();
                var check_assign_transport_nature = $('#check_assign_transport_nature').val();
                var check_route_details = $('#check_route_details').val();
                var check_route_distance_km = $('#check_route_distance_km').val();
                var check_title_of_vehicle = $('#check_title_of_vehicle').val();
                var check_no_of_seats = $('#check_no_of_seats').val();
                var check_make = $('#check_make').val();
                var check_model = $('#check_model').val();
                var check_chasis_no = $('#check_chasis_no').val();
                var check_engine_no = $('#check_engine_no').val();
                var check_vehicle_no = $('#check_vehicle_no').val();
                var check_assign_route_number = $('#check_assign_route_number').val();
                var check_assign_grade_from = $('#check_assign_grade_from').val();
                var check_assign_grade_to = $('#check_assign_grade_to').val();


                $.ajax({
                    url: "{{ url('/acc/assign_employees_grade_vehicle/get-transport_typetitlebyid') }}",
                    method: "POST",
                    data: {
                        'assign_company': check_assign_company,
                        'assign_head_of_transport': check_assign_head_of_transport,
                        'assign_transport_type': check_assign_transport_type,
                        'assign_transport_nature': check_assign_transport_nature,
                        'route_details': check_route_details,
                        'route_distance_km': check_route_distance_km,
                        'title_of_vehicle': check_title_of_vehicle,
                        'no_of_seats': check_no_of_seats,
                        'make': check_make,
                        'model': check_model,
                        'chasis_no': check_chasis_no,
                        'engine_no': check_engine_no,
                        'vehicle_no': check_vehicle_no,
                        'assign_route_number': check_assign_route_number,
                        'assign_grade_from': check_assign_grade_from,
                        'assign_grade_to': check_assign_grade_to,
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
                var check_assign_head_of_transport = $('#check_assign_head_of_transport').val();
                var check_assign_transport_type = $('#check_assign_transport_type').val();
                var check_assign_transport_nature = $('#check_assign_transport_nature').val();
                var check_route_details = $('#check_route_details').val();
                var check_route_distance_km = $('#check_route_distance_km').val();
                var check_title_of_vehicle = $('#check_title_of_vehicle').val();
                var check_no_of_seats = $('#check_no_of_seats').val();
                var check_make = $('#check_make').val();
                var check_model = $('#check_model').val();
                var check_chasis_no = $('#check_chasis_no').val();
                var check_engine_no = $('#check_engine_no').val();
                var check_vehicle_no = $('#check_vehicle_no').val();
                var check_assign_route_number = $('#check_assign_route_number').val();
                var check_assign_grade_from = $('#check_assign_grade_from').val();
                var check_assign_grade_to = $('#check_assign_grade_to').val();


                $.ajax({
                    url: "{{ url('/acc/assign_employees_grade_vehicle/get-transport_naturetitlebyid') }}",
                    method: "POST",
                    data: {
                        'assign_company': check_assign_company,
                        'assign_head_of_transport': check_assign_head_of_transport,
                        'assign_transport_type': check_assign_transport_type,
                        'assign_transport_nature': check_assign_transport_nature,
                        'route_details': check_route_details,
                        'route_distance_km': check_route_distance_km,
                        'title_of_vehicle': check_title_of_vehicle,
                        'no_of_seats': check_no_of_seats,
                        'make': check_make,
                        'model': check_model,
                        'chasis_no': check_chasis_no,
                        'engine_no': check_engine_no,
                        'vehicle_no': check_vehicle_no,
                        'assign_route_number': check_assign_route_number,
                        'assign_grade_from': check_assign_grade_from,
                        'assign_grade_to': check_assign_grade_to,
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



            $("#check_make").on("keyup", function() {
                checkduplicatedata();
            })

            $("#check_model").on("keyup", function() {
                checkduplicatedata();
            })

            $("#check_chasis_no").on("keyup", function() {
                checkduplicatedata();
            })

            $("#check_engine_no").on("keyup", function() {
                checkduplicatedata();
            })

            $("#check_vehicle_no").on("keyup", function() {
                checkduplicatedata();
            })



            function checkduplicatedata() {

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                var check_assign_company = $('#check_assign_company').val();
                var check_assign_head_of_transport = $('#check_assign_head_of_transport').val();
                var check_assign_transport_type = $('#check_assign_transport_type').val();
                var check_assign_transport_nature = $('#check_assign_transport_nature').val();
                var check_route_details = $('#check_route_details').val();
                var check_route_distance_km = $('#check_route_distance_km').val();
                var check_title_of_vehicle = $('#check_title_of_vehicle').val();
                var check_no_of_seats = $('#check_no_of_seats').val();
                var check_make = $('#check_make').val();
                var check_model = $('#check_model').val();
                var check_chasis_no = $('#check_chasis_no').val();
                var check_engine_no = $('#check_engine_no').val();
                var check_vehicle_no = $('#check_vehicle_no').val();
                var check_assign_route_number = $('#check_assign_route_number').val();
                var check_grade_from = $('#check_grade_from').val();
                var check_grade_to = $('#check_grade_to').val();

                $.ajax({
                    url: "{{ url('/acc/assign_employees_grade_vehicle/checkduplicatedata_forassignEmployeesGradeVehicle') }}",
                    method: "POST",
                    data: {
                        'assign_company': check_assign_company,
                        'assign_head_of_transport': check_assign_head_of_transport,
                        'assign_transport_type': check_assign_transport_type,
                        'assign_transport_nature': check_assign_transport_nature,
                        'route_details': check_route_details,
                        'route_distance_km': check_route_distance_km,
                        'title_of_vehicle': check_title_of_vehicle,
                        'no_of_seats': check_no_of_seats,
                        'make': check_make,
                        'model': check_model,
                        'chasis_no': check_chasis_no,
                        'engine_no': check_engine_no,
                        'vehicle_no': check_vehicle_no,
                        'assign_route_number': check_assign_route_number,
                        'assign_grade_from': check_assign_grade_from,
                        'assign_grade_to': check_assign_grade_to,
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
