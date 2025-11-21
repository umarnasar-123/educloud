@extends('layout.finance_main')
@section('title', 'Create Utility Type')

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
            @if (session()->has('success'))
                <div class="alert alert-success">
                    {{ session()->get('success') }}
                </div>
            @endif
            <div class="card">

                <div class="card-body p-b-0">
                    <!-- Tab panes -->
                    <div class="tab-content">
                        <div class="tab-pane active" id="home7" role="tabpanel">
                            <div>

                                <div class="form-head mb-2 text-center">
                                    <div class="white-box p-1">
                                        <h4>Utility Management System</h4>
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
                                                href="{{ route('u_type.list') }}">View
                                                All</a></li>
                                        {{-- <li id="submitBtn" class="btn mr-2 btn-primary"><a href="#">Update</a></li> --}}
                                    </ul>
                                </div>

                                <div class="alert alert-danger" role="alert" id="duplicate_error" style="display: none;">
                                    Duplicate Data!
                                </div>

                                <form class="form-box form pt-3" action="{{ route('u_type.submit') }}" method="POST"
                                    enctype="multipart/form-data">
                                    @csrf

                                    <div class="row mb-xl-n3">

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Company Code</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <select name="assign_company" id="check_assign_company"
                                                    class="form-control form_wrapper select2" required>
                                                    <option value="" disabled selected>Select</option>
                                                    @foreach ($companies as $item)
                                                        <option value="{{ $item->company_code }}">
                                                            {{ $item->company_code . ' (' . $item->company_name . ')' }}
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
                                                    <input type="text" class="form-control" readonly id="company_title"
                                                        placeholder="Company Name"
                                                        style="border: 2px solid #000000 !important;">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mb-xl-n3">

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Head of Utility Code</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <select name="assign_utility_head" id="check_assign_utility_head"
                                                    class="form-control form_wrapper select2" required>
                                                    <option value="" selected>Select</option>
                                                </select>
                                            </div>

                                            @if ($errors->first('assign_utility_head'))
                                                <div class="text-danger">
                                                    {{ $errors->first('assign_utility_head') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Utility Head Name</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" readonly
                                                        id="utility_head_title" placeholder="Utility Head Name"
                                                        style="border: 2px solid #000000 !important;">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mb-xl-n3">

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Utility Group Code</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <select name="assign_utility_group" id="check_assign_utility_group"
                                                    class="form-control form_wrapper select2" required>
                                                    <option value="" selected>Select</option>
                                                </select>
                                            </div>

                                            @if ($errors->first('assign_utility_group'))
                                                <div class="text-danger">
                                                    {{ $errors->first('assign_utility_group') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Utility Group Name</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" readonly
                                                        id="utility_group_title" placeholder="Utility Group Name"
                                                        style="border: 2px solid #000000 !important;">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mb-xl-n3">

                                        <div class="col-md-2">
                                            <div class="form-group mt-2">
                                                <label>Utility Type Code</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="utility_type_code"
                                                        id="check_utility_type_code" placeholder="Utility Type Code">
                                                </div>
                                            </div>
                                            @if ($errors->first('utility_type_code'))
                                                <div class="text-danger">
                                                    {{ $errors->first('utility_type_code') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group mt-2">
                                                <label>Utility Type Name</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="utility_type_name"
                                                        id="check_utility_type_name" placeholder="Utility Type Name">
                                                </div>
                                            </div>
                                            @if ($errors->first('utility_type_name'))
                                                <div class="text-danger">
                                                    {{ $errors->first('utility_type_name') }}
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
                                                <th>Company Name</th>
                                                <th>Utility Head</th>
                                                <th>Utility Group</th>
                                                <th>Utility Type Code</th>
                                                <th>Utility Type Name</th>
                                                <th>Created at</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                            @foreach ($data_list as $key => $row)
                                                <tr>
                                                    <td>{{ ++$key }}</td>
                                                    <td>{{ $row->assign_company }}</td>
                                                    <td>{{ $row->assign_utility_head }} ( {{ $row->hou_title }} ) </td>
                                                    <td>{{ $row->assign_utility_group }} ( {{ $row->utility_group_name }}
                                                        )</td>
                                                    <td>{{ $row->utility_type_code }}</td>
                                                    <td>{{ $row->utility_type_name }}</td>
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
        });


        $('#check_utility_code').prop('disabled', true);
        $('#utility_head_title').prop('disabled', true);

        $('#check_u_type_code').prop('disabled', true);
        $('#check_u_type_title').prop('disabled', true);



        $("#check_assign_company").change(function(e) {

            e.preventDefault();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var check_assign_company = $('#check_assign_company').val();
            var check_assign_utility_head = $('#check_assign_utility_head').val();
            var check_assign_utility_group = $('#check_assign_utility_group').val();
            var check_utility_type_code = $('#check_utility_type_code').val();
            var check_utility_type_name = $('#check_utility_type_name').val();

            $.ajax({
                url: "{{ url('acc/utility/type/get-companytitlebyid') }}",
                method: "POST",
                data: {
                    'assign_company': check_assign_company,
                    'assign_utility_head': check_assign_utility_head,
                    'assign_utility_group': check_assign_utility_group,
                    'utility_type_code': check_utility_type_code,
                    'utility_type_name': check_utility_type_name,
                },

                success: function(data) {

                    $('#company_title').val(data.response.company_title);

                    $('#check_utility_code').prop('disabled', false);
                    $('#utility_head_title').empty();

                    $('#check_assign_utility_head').html(data.response.head_of_utility_dropdown);
                    $('#utility_head_title').val(data.response.utility_head_title);
                    $('#check_assign_utility_group').html(data.response.utility_group_dropdown);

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


        $("#check_assign_utility_head").change(function(e) {
            e.preventDefault();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var check_assign_company = $('#check_assign_company').val();
            var check_assign_utility_head = $('#check_assign_utility_head').val();
            var check_assign_utility_group = $('#check_assign_utility_group').val();
            var check_utility_type_code = $('#check_utility_type_code').val();
            var check_utility_type_name = $('#check_utility_type_name').val();

            // alert(e);
            // return false;
            $.ajax({
                url: "{{ route('getutilityheadbyid-u_type') }}",
                method: "POST",
                data: {
                    'assign_company': check_assign_company,
                    'assign_utility_head': check_assign_utility_head,
                    'assign_utility_group': check_assign_utility_group,
                    'utility_type_code': check_utility_type_code,
                    'utility_type_name': check_utility_type_name,

                },


                success: function(data) {

                    $('#utility_head_title').val(data.response.utility_head_title);

                    $('#check_u_type_code').prop('disabled', false);
                    $('#check_u_type_title').prop('disabled', false);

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

        $("#check_assign_utility_group").change(function(e) {
            e.preventDefault();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var check_assign_company = $('#check_assign_company').val();
            var check_assign_utility_head = $('#check_assign_utility_head').val();
            var check_assign_utility_group = $('#check_assign_utility_group').val();
            var check_utility_type_code = $('#check_utility_type_code').val();
            var check_utility_type_name = $('#check_utility_type_name').val();

            // alert(e);
            // return false;
            $.ajax({
                url: "{{ route('getutilitygroupbyid_u_type') }}",
                method: "POST",
                data: {
                    'assign_company': check_assign_company,
                    'assign_utility_head': check_assign_utility_head,
                    'assign_utility_group': check_assign_utility_group,
                    'utility_type_code': check_utility_type_code,
                    'utility_type_name': check_utility_type_name,

                },


                success: function(data) {

                    $('#utility_group_title').val(data.response.utility_group_title);


                    $('#check_u_type_code').prop('disabled', false);
                    $('#check_u_type_title').prop('disabled', false);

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


        $("#check_utility_type_code").on("keyup", function() {
            checkduplicatedata();
        })

        $("#check_utility_type_name").on("keyup", function() {
            checkduplicatedata();
        })


        function checkduplicatedata() {

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var check_assign_company = $('#check_assign_company').val();
            var check_assign_utility_head = $('#check_assign_utility_head').val();
            var check_assign_utility_group = $('#check_assign_utility_group').val();
            var check_utility_type_code = $('#check_utility_type_code').val();
            var check_utility_type_name = $('#check_utility_type_name').val();


            $.ajax({
                url: "{{ url('/acc/utility/type/checkduplicatedatatypecode') }}",
                method: "POST",
                data: {
                    'assign_company': check_assign_company,
                    'assign_utility_head': check_assign_utility_head,
                    'assign_utility_group': check_assign_utility_group,
                    'utility_type_code': check_utility_type_code,
                    'utility_type_name': check_utility_type_name,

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
