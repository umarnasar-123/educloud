@extends('layout.finance_main')
@section('title', 'Create Bank Head Office')

@section('main')

    <style>
        ::-webkit-scrollbar {
            width: 15px;
        }

        ::-webkit-scrollbar-track {
            box-shadow: inset 0 0 5px grey;
            /* border-radius: 10px; */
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
            /* box-shadow: 10px 10px 5px #333F4F; */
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
            /* border-radius: 10px !important; */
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
            <h4 class="text-themecolor">Create Bank Head Office</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('bankHeadOffice.list') }}">Bank Head Office Listing</a></li>
                    <li class="breadcrumb-item active">Create Bank Head Office</li>
                </ol>
            </div>
        </div>
    </div> --}}

    <div class="row mt-lg-n5">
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
                                                href="{{ route('bankHeadOffice.list') }}">View
                                                All</a></li>
                                        {{-- <li id="submitBtn" class="btn mr-2 btn-primary"><a href="#">Update</a></li> --}}
                                    </ul>
                                </div>

                                <div class="alert alert-danger" role="alert" id="duplicate_error" style="display: none;">
                                    Duplicate Data!
                                </div>

                                <form class="form-box form pt-3" action="{{ route('bankHeadOffice.submit') }}"
                                    method="POST" enctype="multipart/form-data">
                                    @CSRF

                                    <div class="row mb-xl-n3">

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Company Code</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <select name="assign_company" id="check_company_code"
                                                    class="form-control select2" required>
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
                                                <label>Bank Code</label>
                                            </div>
                                        </div>


                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <select name="assign_bank" id="check_bank_code" class="form-control select2"
                                                    required>
                                                    <option value="" disabled selected>Select</option>
                                                </select>
                                            </div>

                                            @if ($errors->first('assign_bank'))
                                                <div class="text-danger">
                                                    {{ $errors->first('assign_bank') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Bank Title</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" readonly id="bank_title"
                                                        placeholder="Bank Title"
                                                        style="border: 2px solid #000000 !important;">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mb-xl-n3">

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Country Code</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <select name="assign_country" id="check_country_code"
                                                    class="form-control select2" required>
                                                    <option value="" disabled selected>Select</option>
                                                </select>
                                            </div>

                                            @if ($errors->first('assign_country'))
                                                <div class="text-danger">
                                                    {{ $errors->first('assign_country') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Country Name</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" readonly id="country_title"
                                                        placeholder="Country Name"
                                                        style="border: 2px solid #000000 !important;">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mb-xl-n3">

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Province / Sate Code</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <select name="assign_state" id="check_state_code"
                                                    class="form-control select2" required>
                                                    <option value="" disabled selected>Select</option>
                                                </select>
                                            </div>

                                            @if ($errors->first('assign_state'))
                                                <div class="text-danger">
                                                    {{ $errors->first('assign_state') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Province / Sate Name</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" readonly id="state_title"
                                                        name="state_title" placeholder="Province / Sate Name"
                                                        style="border: 2px solid #000000 !important;">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mb-xl-n3">

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>City Code</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <select name="assign_city" id="check_city_code"
                                                    class="form-control select2" required>
                                                    <option value="" disabled selected>Select</option>
                                                </select>
                                            </div>

                                            @if ($errors->first('assign_city'))
                                                <div class="text-danger">
                                                    {{ $errors->first('assign_city') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>City Name</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" readonly id="city_title"
                                                        name="city_title" placeholder="City Name"
                                                        style="border: 2px solid #000000 !important;">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mb-xl-n3">

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Bank Head Office Code</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="head_office_code"
                                                        id="check_head_office_code" placeholder="Bank Head Office Code">
                                                </div>
                                            </div>
                                            @if ($errors->first('head_office_code'))
                                                <div class="text-danger">
                                                    {{ $errors->first('head_office_code') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Bank Head Office Title</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="head_office_title"
                                                        id="check_head_office_title" placeholder="Bank Head Office Title">
                                                </div>
                                            </div>
                                            @if ($errors->first('head_office_title'))
                                                <div class="text-danger">
                                                    {{ $errors->first('head_office_title') }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                    <button id="submitBtn" type="submit" class="btn btn-success mr-2">Save</button>
                                </form>
                            </div>

                            <div class="card-body p-b-0">
                                <div class="table-responsive m-t-40">
                                    <table id="example23"
                                        class="display nowrap table table-hover table-striped table-bordered"
                                        cellspacing="0" width="100%">
                                        <thead>
                                            <tr>
                                                <th>SNO</th>
                                                <th>Company</th>
                                                <th>Bank</th>
                                                <th>Head Office</th>
                                                <th>Head Office Title</th>
                                                <th>Country</th>
                                                <th>Province / State</th>
                                                <th>City Code</th>
                                                <th>Created At</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                            @foreach ($data_list as $key => $row)
                                                <tr>
                                                    <td>{{ ++$key }}</td>
                                                    <td>{{ $row->assign_company }}</td>
                                                    <td>{{ $row->assign_bank }} ( {{ $row->bank_title }} )</td>
                                                    <td>{{ $row->head_office_code }}</td>
                                                    <td>{{ $row->head_office_title }}</td>
                                                    <td>{{ $row->assign_country }} ( {{ $row->country_name }} )</td>
                                                    <td>{{ $row->assign_state }} ( {{ $row->province_name }} )</td>
                                                    <td>{{ $row->assign_city }} ( {{ $row->city_name }} )</td>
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
        });



        $('#check_bank_code').prop('disabled', true);
        $('#bank_title').prop('disabled', true);

        $('#check_country_code').prop('disabled', true);
        $('#country_title').prop('disabled', true);

        $('#check_state_code').prop('disabled', true);
        $('#state_title').prop('disabled', true);

        $('#check_city_code').prop('disabled', true);
        $('#city_title').prop('disabled', true);

        $('#check_head_office_code').prop('disabled', true);
        $('#check_head_office_title').prop('disabled', true);



        $("#check_company_code").change(function(e) {

            e.preventDefault();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var head_office_code = $('#check_head_office_code').val();
            var head_office_title = $('#check_head_office_title').val();
            var assign_company = $('#check_company_code').val();
            var assign_bank = $('#check_bank_code').val();
            var assign_country = $('#check_country_code').val();
            var assign_state = $('#check_state_code').val();
            var assign_city = $('#check_city_code').val();

            $.ajax({
                url: "{{ url('/acc/banks/bankheadoffice/get-companytitlebyid') }}",
                method: "POST",
                data: {
                    'assign_company': assign_company,
                    'head_office_code': head_office_code,
                    'head_office_title': head_office_title,
                    'assign_city': assign_city,
                    'assign_state': assign_state,
                    'assign_country': assign_country,
                    'assign_bank': assign_bank,
                },

                success: function(data) {
                    $('#company_title').val(data.response.company_title);

                    $('#check_bank_code').prop('disabled', false);
                    $('#bank_title').empty();

                    $('#check_bank_code').html(data.response.banks_dropdown);
                    $('#check_country_code').html(data.response.country_dropdown);
                    $('#check_state_code').html(data.response.state_dropdown);
                    $('#check_city_code').html(data.response.city_dropdown);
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

        $("#check_bank_code").change(function(e) {

            e.preventDefault();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var head_office_code = $('#check_head_office_code').val();
            var head_office_title = $('#check_head_office_title').val();
            var assign_company = $('#check_company_code').val();
            var assign_bank = $('#check_bank_code').val();
            var assign_country = $('#check_country_code').val();
            var assign_state = $('#check_state_code').val();
            var assign_city = $('#check_city_code').val();

            $.ajax({
                url: "{{ url('/acc/banks/bankheadoffice/get-banktitlebyid') }}",
                method: "POST",
                data: {
                    'assign_company': assign_company,
                    'head_office_code': head_office_code,
                    'head_office_title': head_office_title,
                    'assign_city': assign_city,
                    'assign_state': assign_state,
                    'assign_country': assign_country,
                    'assign_bank': assign_bank,
                },

                success: function(data) {
                    $('#bank_title').val(data.response.bank_title);

                    $('#check_country_code').prop('disabled', false);
                    $('#country_title').empty();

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

        $("#check_country_code").change(function(e) {

            e.preventDefault();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var head_office_code = $('#check_head_office_code').val();
            var head_office_title = $('#check_head_office_title').val();
            var assign_company = $('#check_company_code').val();
            var assign_bank = $('#check_bank_code').val();
            var assign_country = $('#check_country_code').val();
            var assign_state = $('#check_state_code').val();
            var assign_city = $('#check_city_code').val();

            $.ajax({
                url: "{{ url('/acc/banks/bankheadoffice/get-countrytitlebyid') }}",
                method: "POST",
                data: {
                    'assign_company': assign_company,
                    'head_office_code': head_office_code,
                    'head_office_title': head_office_title,
                    'assign_city': assign_city,
                    'assign_state': assign_state,
                    'assign_country': assign_country,
                    'assign_bank': assign_bank,
                },

                success: function(data) {
                    $('#country_title').val(data.response.country_title);

                    $('#check_state_code').prop('disabled', false);
                    $('#state_title').empty();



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

        $("#check_state_code").change(function(e) {

            e.preventDefault();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var head_office_code = $('#check_head_office_code').val();
            var head_office_title = $('#check_head_office_title').val();
            var assign_company = $('#check_company_code').val();
            var assign_bank = $('#check_bank_code').val();
            var assign_country = $('#check_country_code').val();
            var assign_state = $('#check_state_code').val();
            var assign_city = $('#check_city_code').val();

            $.ajax({
                url: "{{ url('/acc/banks/bankheadoffice/get-statetitlebyid') }}",
                method: "POST",
                data: {
                    'assign_company': assign_company,
                    'head_office_code': head_office_code,
                    'head_office_title': head_office_title,
                    'assign_city': assign_city,
                    'assign_state': assign_state,
                    'assign_country': assign_country,
                    'assign_bank': assign_bank,
                },

                success: function(data) {
                    $('#state_title').val(data.response.state_title);

                    $('#check_city_code').prop('disabled', false);
                    $('#city_title').empty();

                    $('#check_head_office_code').prop('disabled', false);
                    $('#check_head_office_title').prop('disabled', false);

                    $('#check_city_code').html(data.response.city_dropdown);
                    $('#city_title').val(data.response.city_title);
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

        $("#check_city_code").change(function(e) {

            e.preventDefault();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var head_office_code = $('#check_head_office_code').val();
            var head_office_title = $('#check_head_office_title').val();
            var assign_company = $('#check_company_code').val();
            var assign_bank = $('#check_bank_code').val();
            var assign_country = $('#check_country_code').val();
            var assign_state = $('#check_state_code').val();
            var assign_city = $('#check_city_code').val();

            $.ajax({
                url: "{{ url('/acc/banks/bankheadoffice/get-citytitlebyid') }}",
                method: "POST",
                data: {
                    'assign_company': assign_company,
                    'head_office_code': head_office_code,
                    'head_office_title': head_office_title,
                    'assign_city': assign_city,
                    'assign_state': assign_state,
                    'assign_country': assign_country,
                    'assign_bank': assign_bank,
                },

                success: function(data) {
                    $('#city_title').val(data.response.city_title);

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

        //Check Head Chart of Account ID
        $("#check_head_office_code").on("keyup", function() {
            checkduplicatedata();
        })


        //Check Head Chart of Account Title
        $("#check_head_office_title").on("keyup", function() {
            checkduplicatedata();
        })

        function checkduplicatedata() {

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var head_office_code = $('#check_head_office_code').val();
            var head_office_title = $('#check_head_office_title').val();
            var assign_company = $('#check_company_code').val();
            var assign_bank = $('#check_bank_code').val();
            var assign_country = $('#check_country_code').val();
            var assign_state = $('#check_state_code').val();
            var assign_city = $('#check_city_code').val();

            $.ajax({
                url: "{{ url('/acc/banks/bankheadoffice/checkduplicatedatabankheadoffice') }}",
                method: "POST",
                data: {
                    'assign_company': assign_company,
                    'head_office_code': head_office_code,
                    'head_office_title': head_office_title,
                    'assign_city': assign_city,
                    'assign_state': assign_state,
                    'assign_country': assign_country,
                    'assign_bank': assign_bank,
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
    </script>

@endsection
