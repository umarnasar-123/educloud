@extends('layout.finance_main')
@section('title', 'Edit Bank Investment Type')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Create Bank Investment Type</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('bankInvestmentType.list') }}">Bank Investment Type</a>
                    </li>
                    <li class="breadcrumb-item active">Create Bank Investment Type</li>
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

                <div class="card-body p-b-0">
                    <!-- Tab panes -->
                    <div class="tab-content">
                        <div class="tab-pane active" id="home7" role="tabpanel">
                            <div class="p-20">

                                <div class="alert alert-danger" role="alert" id="duplicate_error" style="display: none;">
                                    Duplicate Data!
                                </div>

                                <form class="form pt-3" action="{{ route('bankInvestmentType.submit') }}" method="POST"
                                    enctype="multipart/form-data">
                                    @CSRF
                                    <div class="row">

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Company Code List</label>
                                                <select name="assign_company" id="check_company_code"
                                                    class="form-control select2" required>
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

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Company Name</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control company_name_check" readonly
                                                        id="company_title" placeholder="Company Name">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Investment Company Code List</label>
                                                <select name="assign_investment" id="check_assign_investment"
                                                    class="form-control select2" required>
                                                    <option value="" disabled selected>Select</option>
                                                    {{-- @foreach ($investments as $item)
                                                        <option value="{{ $item->investment_code }}">
                                                            {{ $item->investment_code . ' (' . $item->investment_title . ')' }}
                                                        </option>
                                                    @endforeach --}}
                                                </select>
                                            </div>

                                            @if ($errors->first('assign_company'))
                                                <div class="text-danger">
                                                    {{ $errors->first('assign_company') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Investment Company Name</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control company_name_check" readonly
                                                        id="investment_title" placeholder="Investment Company Name">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group">
                                                <label>Investment Type Code</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="investment_type_code"
                                                        id="check_investment_type_code" placeholder="Investment Type Code">
                                                </div>
                                            </div>
                                            @if ($errors->first('investment_type_code'))
                                                <div class="text-danger">
                                                    {{ $errors->first('investment_type_code') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group">
                                                <label>Investment Type Title</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="investment_type_title"
                                                        id="check_investment_type_title" placeholder="Bank Type Title">
                                                </div>
                                            </div>
                                            @if ($errors->first('investment_type_title'))
                                                <div class="text-danger">
                                                    {{ $errors->first('investment_type_title') }}
                                                </div>
                                            @endif
                                        </div>

                                    </div>
                                    <button id="submitBtn" type="submit" class="btn btn-success mr-2">Submit</button>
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
                                                <th>Investment Company</th>
                                                <th>Investment Type Code</th>
                                                <th>Investment Type Title</th>
                                                <th>Status</th>
                                                <th>Created At</th>
                                                {{-- <th>Action</th> --}}
                                            </tr>
                                        </thead>
                                        <tbody>

                                            @foreach ($data_list as $key => $row)
                                                <tr>
                                                    <td>{{ ++$key }}</td>
                                                    <td>{{ $row->assign_company }}</td>
                                                    <td>{{ $row->assign_investment }} ( {{ $row->investment_title }} )
                                                    </td>
                                                    <td>{{ $row->investment_type_code }}</td>
                                                    <td>{{ $row->investment_type_title }}</td>
                                                    <td>{{ $row->status }}</td>
                                                    <td>{{ $row->created_at }}</td>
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

    <script>
        $("#check_company_code").change(function(e) {

            e.preventDefault();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var assign_company = $('#check_company_code').val();
            var assign_investment = $('#check_assign_investment').val();
            var investment_type_code = $('#check_investment_type_code').val();
            var investment_type_title = $('#check_investment_type_title').val();

            $.ajax({
                url: "{{ url('/acc/banks/bank-investment/type/get-companytitlebyid') }}",
                method: "POST",
                data: {
                    'assign_company': assign_company,
                    'assign_investment': assign_investment,
                    'investment_type_code': investment_type_code,
                    'investment_type_title': investment_type_title,
                },

                success: function(data) {
                    $('#company_title').val(data.response.company_title);
                    $('#check_assign_investment').html(data.response.investments_dropdown);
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

        $("#check_assign_investment").change(function(e) {

            e.preventDefault();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var assign_company = $('#check_company_code').val();
            var assign_investment = $('#check_assign_investment').val();
            var investment_type_code = $('#check_investment_type_code').val();
            var investment_type_title = $('#check_investment_type_title').val();

            $.ajax({
                url: "{{ url('/acc/banks/bank-investment/type/get-investmenttitlebyid') }}",
                method: "POST",
                data: {
                    'assign_company': assign_company,
                    'assign_investment': assign_investment,
                    'investment_type_code': investment_type_code,
                    'investment_type_title': investment_type_title,
                },

                success: function(data) {
                    $('#investment_title').val(data.response.investment_title);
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


        $("#check_investment_type_code").on("keyup", function() {
            checkduplicatedata();
        })

        $("#check_investment_type_title").on("keyup", function() {
            checkduplicatedata();
        })

        function checkduplicatedata() {

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var assign_company = $('#check_company_code').val();
            var assign_investment = $('#check_assign_investment').val();
            var investment_type_code = $('#check_investment_type_code').val();
            var investment_type_title = $('#check_investment_type_title').val();

            $.ajax({
                url: "{{ url('/acc/banks/bank-investment/type/checkduplicatedatabankinvestmenttype') }}",
                method: "POST",
                data: {
                    'assign_company': assign_company,
                    'assign_investment': assign_investment,
                    'investment_type_code': investment_type_code,
                    'investment_type_title': investment_type_title,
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
