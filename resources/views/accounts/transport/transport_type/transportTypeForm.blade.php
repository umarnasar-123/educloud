@extends('layout.finance_main')
@section('title', 'Create Transport Type')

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

        #submit_form:hover {
            box-shadow: 0 3px 12px 0 #333F4F;
            transition: all 0.9s ease;
            font-weight: 600;
            background: #fff;
            color: #333F4F;
        }

        #submit_form {
            background: #333F4F;
        }

        .button {
            display: inline-block;
            text-align: center;
            vertical-align: middle;
            user-select: none;
            background-color: transparent;
            border: 1px solid transparent;
            padding: 0.375rem 0.75rem;
            font-size: .875rem;
            line-height: 1.5;
            border-radius: 0.25rem;
            transition: color .15s ease-in-out, background-color .15s ease-in-out, border-color .15s ease-in-out, box-shadow .15s ease-in-out;
            color: #fff;
            background-color: #333F4F;
            border-color: #333F4F;
        }

        .button:hover {
            background: #fff;
            color: #333F4F;
            /* color: #333F4F; */
            border: 2px solid #333F4F;
            box-shadow: 2px 5px 5px #333F4F;
            transition: all 0.9s ease;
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

                                {{-- <div class="form-btn">
                                    <ul class="d-flex justify-content-end">
                                        <li id="" class="btn mr-2 btn-primary"><a
                                                href="{{ route('bank.list') }}">View
                                                All</a></li>
                                    </ul>
                                </div> --}}

                                <div class="alert alert-danger" role="alert" id="duplicate_error" style="display: none;">
                                    Duplicate Data!
                                </div>

                                <div class="">

                                    <div class="nav nav-tabs" id="nav-tab" role="tablist"
                                        style="gap: 3px; display: grid !important; grid-template-columns: 1fr 1fr 1fr 1fr 1fr 1fr 1fr !important;  border-block-start: 2px solid #343a40; padding-top: 10px; padding-bottom: 2%;">
                                        {{-- <button class="nav-item nav-link active button" data-toggle="tab"
                                            href="#nav-home" role="tab" aria-controls="nav-home"
                                            aria-selected="true">Create New</button> --}}
                                        {{-- <button class="nav-item nav-link button" id=" nav-veiw-tab" data-toggle="tab" href="#nav-veiw"
                                            role="tab" aria-controls="nav-veiw" aria-selected="true">Save as Draft</button>
                                        <button id="saved_as" class="button nav-link button">Save as Draft</button> --}}

                                        <button class="button nav-link button" id="create_form">Create</button>
                                        <button class="button nav-link button" id="view_form">View All</button>
                                        {{-- <button class="button nav-link button" id="edit_form">Edit</button>
                                        <button class="button nav-link button" id="delete_form">Delete</button> --}}
                                        <button class="button nav-link button" id="print_form">Print</button>
                                        {{-- <button class="button nav-link button">Prepaid By</button>
                                        <button class="button nav-link button">Verified By</button> --}}
                                        <button class="button nav-link button" id="submit_form">Save</button>
                                    </div>

                                    <form class="form-box form pt-3" id="transport_type"
                                        action="{{ route('transportType.submit') }}" method="POST"
                                        enctype="multipart/form-data">
                                        @CSRF

                                        <div class="row mb-xl-n3">

                                            <div class="col-md-2">
                                                <div class="form-group mt-2" id="">
                                                    <label>Assign Company</label>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-group" id="">
                                                    {{-- <select name="assign_company" id="check_assign_company"
                                                    class="form-control form_wrapper select2" required>
                                                    <option value="" disabled selected>Select</option>
                                                    @foreach ($companies as $item)
                                                        <option value="{{ $item->company_code }}">
                                                            {{ $item->company_name . ' - (' . $item->company_code . ')' }}
                                                        </option>
                                                    @endforeach
                                                </select> --}}
                                                    <select name="assign_company" id="check_assign_company"
                                                        class="form-control form_wrapper select2" required>
                                                        <option value="" disabled selected>Select</option>
                                                        @foreach ($companies as $item)
                                                            <option value="{{ $item->company_code }}"
                                                                {{ old('assign_company') == $item->company_code ? 'selected' : '' }}>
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

                                            @php
                                                $comp = DB::table('acc_companies')
                                                    ->select('*')
                                                    ->where('company_code', $data_list[0]->assign_company)
                                                    ->first();
                                            @endphp

                                            <div class="col-md-4">
                                                <div class="form-group" id="">
                                                    <div class="input-group mb-3">
                                                        <input type="text" class="form-control company_name_check"
                                                            readonly id="company_title" placeholder="Company Name"
                                                            value="{{ $comp->company_name }}"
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
                                                    {{-- <select name="assign_head_of_transport" id="check_assign_head_of_transport"
                                                    class="form-control form_wrapper select2" required>
                                                    <option value="" disabled selected>Select</option>
                                                </select> --}}
                                                    <select name="assign_head_of_transport"
                                                        id="check_assign_head_of_transport"
                                                        class="form-control form_wrapper select2" required>
                                                        <option value="" disabled selected>Select</option>
                                                        @foreach ($head_of_transport as $item)
                                                            <option value="{{ $item->head_of_transport_code }}"
                                                                {{ old('assign_head_of_transport') == $item->head_of_transport_code ? 'selected' : '' }}>
                                                                {{ $item->head_of_transport_code . ' - (' . $item->head_of_transport_title . ')' }}
                                                            </option>
                                                        @endforeach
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

                                            @php
                                                $transport = DB::table('tr_head_of_transport')
                                                    ->select('*')
                                                    ->where(
                                                        'head_of_transport_code',
                                                        $data_list[0]->assign_head_of_transport,
                                                    )
                                                    ->first();
                                            @endphp

                                            <div class="col-md-4">
                                                <div class="form-group" id="">
                                                    <div class="input-group mb-3">
                                                        <input type="text" class="form-control" readonly
                                                            id="head_of_transport_title"
                                                            placeholder="Head Of Transport Name"
                                                            value="{{ $transport->head_of_transport_title }}"
                                                            style="border: 2px solid #000000 !important;">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row mb-xl-n3">

                                            <div class="col-md-2">
                                                <div class="form-group mt-2">
                                                    <label>Transport Type Code</label>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <div class="input-group mb-3">
                                                        <input type="text" class="form-control"
                                                            name="transport_type_code" id="check_transport_type_code"
                                                            value="{{ old('transport_type_code') }}"
                                                            placeholder="Transport Type Code">
                                                    </div>
                                                </div>
                                                @if ($errors->first('transport_type_code'))
                                                    <div class="text-danger">
                                                        {{ $errors->first('transport_type_code') }}
                                                    </div>
                                                @endif
                                            </div>

                                            <div class="col-md-2">
                                                <div class="form-group mt-2">
                                                    <label>Transport Type Title</label>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <div class="input-group mb-3">
                                                        <input type="text" class="form-control"
                                                            name="transport_type_title" id="check_transport_type_title"
                                                            value="{{ old('transport_type_title') }}"
                                                            placeholder="Transport Type Title">
                                                    </div>
                                                </div>
                                            </div>

                                        </div>

                                        {{-- <div class="submit-btn d-flex justify-content-between">
                                            <button id="submitBtn" type="submit"
                                                class="btn btn-success mr-2">Save</button>
                                        </div> --}}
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
                                                    <th>Transport Type Code</th>
                                                    <th>Transport Type Title</th>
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
                                                        <td>{{ $row->transport_type_code }}</td>
                                                        <td>{{ $row->transport_type_title }}</td>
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
            @if (session('form_submitted'))
                $(document).ready(function() {
                    $('select, input').prop('disabled', true);
                    $('#print_form').prop('disabled', false);
                    $('#submit_form').prop('disabled', true);
                });
            @endif

            $('#print_form').prop('disabled', true);

            $('#submit_form').click(function() {
                $('#transport_type').submit();
            })

            $('#view_form').click(function() {
                window.open("{{ route('transportType.list') }}", "_blank");
            });

            $('#create_form').click(function() {
                window.location.href = "{{ route('transportType.form') }}";
            });

            $('#print_form').click(function() {
                window.open("{{ route('transportType.pdf') }}", "_blank");
            });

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

                $('#check_transport_type_code').prop('disabled', true);
                $('#check_transport_type_title').prop('disabled', true);



                $("#check_assign_company").change(function(e) {

                    e.preventDefault();
                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

                    var check_assign_company = $('#check_assign_company').val();
                    var check_assign_head_of_transport = $('#check_assign_head_of_transport').val();
                    var check_transport_type_code = $('#check_transport_type_code').val();
                    var check_transport_type_title = $('#check_transport_type_title').val();


                    $.ajax({
                        url: "{{ url('/acc/transport/type/get-companytitlebyid') }}",
                        method: "POST",
                        data: {
                            'assign_company': check_assign_company,
                            'assign_head_of_transport': check_assign_head_of_transport,
                            'transport_type_code': check_transport_type_code,
                            'transport_type_title': check_transport_type_title,
                        },

                        success: function(data) {
                            $('#company_title').val(data.response.company_title);

                            $('#check_assign_head_of_transport').prop('disabled', false);
                            $('#head_of_transport_title').empty();

                            $('#check_assign_head_of_transport').html(data.response
                                .head_of_transport_dropdown_data);

                            if (data.response.duplicate_error == 1) {
                                $('#duplicate_error').show();
                                $('#submit_form').attr('disabled', true);
                            } else {
                                $('#duplicate_error').hide();
                                $('#submit_form').attr('disabled', false);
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
                    var check_transport_type_code = $('#check_transport_type_code').val();
                    var check_transport_type_title = $('#check_transport_type_title').val();


                    $.ajax({
                        url: "{{ url('/acc/transport/type/get-head_of_transporttitlebyid') }}",
                        method: "POST",
                        data: {
                            'assign_company': check_assign_company,
                            'assign_head_of_transport': check_assign_head_of_transport,
                            'transport_type_code': check_transport_type_code,
                            'transport_type_title': check_transport_type_title,
                        },

                        success: function(data) {
                            $('#head_of_transport_title').val(data.response
                                .head_of_transport_title);

                            $('#check_transport_type_code').prop('disabled', false);
                            $('#check_transport_type_title').prop('disabled', false);

                            $('#check_assign_head_of_transport').html(data.response
                                .head_of_transport_dropdown_data);

                            if (data.response.duplicate_error == 1) {
                                $('#duplicate_error').show();
                                $('#submit_form').attr('disabled', true);
                            } else {
                                $('#duplicate_error').hide();
                                $('#submit_form').attr('disabled', false);
                            }
                        }
                    });
                })


                $("#transport_type_code").on("keyup", function() {
                    checkduplicatedata();
                })

                $("#transport_type_title").on("keyup", function() {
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
                    var check_transport_type_code = $('#check_transport_type_code').val();
                    var check_transport_type_title = $('#check_transport_type_title').val();
                    l
                    $.ajax({
                        url: "{{ url('/acc/transport/type/checkduplicatedata_fortransportType') }}",
                        method: "POST",
                        data: {
                            'assign_company': check_assign_company,
                            'assign_head_of_transport': check_assign_head_of_transport,
                            'transport_type_code': check_transport_type_code,
                            'transport_type_title': check_transport_type_title,
                        },

                        success: function(data) {

                            if (data.response.duplicate_error == 1) {
                                $('#duplicate_error').show();
                                $('#submit_form').attr('disabled', true);
                            } else {
                                $('#duplicate_error').hide();
                                $('#submit_form').attr('disabled', false);
                            }
                        }
                    });
                }
                $(".alert-success").delay(2000).slideUp(300);
            });
        </script>

    @endsection
