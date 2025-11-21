@extends('layout.finance_main')
@section('title', 'Edit Bank Investment')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Create Bank Investment</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('bankInvestment.list') }}">Bank Investment</a>
                    </li>
                    <li class="breadcrumb-item active">Create Bank Investment</li>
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

                                <form class="form pt-3" action="{{ route('bankInvestment.submit') }}" method="POST"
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
                                            <div class="form-group">
                                                <label>Investment Code</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="investment_code"
                                                        id="check_investment_code" placeholder="Investment Code">
                                                </div>
                                            </div>
                                            @if ($errors->first('investment_code'))
                                                <div class="text-danger">
                                                    {{ $errors->first('investment_code') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group">
                                                <label>Investment Title</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="investment_title"
                                                        id="check_investment_title" placeholder="Bank Title">
                                                </div>
                                            </div>
                                            @if ($errors->first('investment_title'))
                                                <div class="text-danger">
                                                    {{ $errors->first('investment_title') }}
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
                                                <th>Investment Code</th>
                                                <th>Investment Title</th>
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
                                                    <td>{{ $row->investment_code }}</td>
                                                    <td>{{ $row->investment_title }}</td>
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
            var investment_code = $('#check_investment_code').val();
            var investment_title = $('#check_investment_title').val();

            $.ajax({
                url: "{{ url('/acc/banks/bank-investment/get-companytitlebyid') }}",
                method: "POST",
                data: {
                    'assign_company': assign_company,
                    'investment_code': investment_code,
                    'investment_title': investment_title,
                },

                success: function(data) {
                    $('#company_title').val(data.response.company_title);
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


        //Check Bank of Account ID
        $("#check_investment_code").on("keyup", function() {
            checkduplicatedata();
        })


        //Check Bank Chart of Account Title
        $("#check_investment_title").on("keyup", function() {
            checkduplicatedata();
        })

        function checkduplicatedata() {

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var assign_company = $('#check_company_code').val();
            var investment_code = $('#check_investment_code').val();
            var investment_title = $('#check_investment_title').val();

            $.ajax({
                url: "{{ url('/acc/banks/bank-investment/checkduplicatedatabankinvestment') }}",
                method: "POST",
                data: {
                    'assign_company': assign_company,
                    'investment_code': investment_code,
                    'investment_title': investment_title,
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
