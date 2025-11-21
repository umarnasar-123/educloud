@extends('layout.finance_main')
@section('title', 'Create Bank Item Of Investment')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Create Bank Item Of Investment</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('bankInvestmentItem.list') }}">Bank Item Of Investment</a>
                    </li>
                    <li class="breadcrumb-item active">Create Bank Item Of Investment</li>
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

                                <form class="form pt-3" action="{{ route('bankInvestmentItem.submit') }}" method="POST"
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
                                            <div class="form-group" id="">
                                                <label>Investment Type Code List</label>
                                                <select name="assign_investment_type" id="check_assign_investment_type"
                                                    class="form-control select2" required>
                                                    <option value="" disabled selected>Select</option>
                                                </select>
                                            </div>

                                            @if ($errors->first('assign_investment_type'))
                                                <div class="text-danger">
                                                    {{ $errors->first('assign_investment_type') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Investment Type Name</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" readonly
                                                        id="investment_type_title" placeholder="Investment Type Name">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Investment Group Code List</label>
                                                <select name="assign_investment_group" id="check_assign_investment_group"
                                                    class="form-control select2" required>
                                                    <option value="" disabled selected>Select</option>
                                                </select>
                                            </div>

                                            @if ($errors->first('assign_investment_group'))
                                                <div class="text-danger">
                                                    {{ $errors->first('assign_investment_group') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Investment Group Code Name</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" readonly
                                                        id="investments_group_title"
                                                        placeholder="Investment Group Code Name">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Investment Group Class Code List</label>
                                                <select name="assign_investment_group_class"
                                                    id="check_assign_investment_group_class" class="form-control select2"
                                                    required>
                                                    <option value="" disabled selected>Select</option>
                                                </select>
                                            </div>

                                            @if ($errors->first('assign_investment_group_class'))
                                                <div class="text-danger">
                                                    {{ $errors->first('assign_investment_group_class') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Investment Group Class Name</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" readonly
                                                        id="investment_group_class_title"
                                                        placeholder="Investment Group Class Name">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>GL Account Code List</label>
                                                <select name="assign_investment_gl" id="check_assign_investment_gl"
                                                    class="form-control select2" required>
                                                    <option value="" disabled selected>Select</option>
                                                </select>
                                            </div>

                                            @if ($errors->first('assign_investment_gl'))
                                                <div class="text-danger">
                                                    {{ $errors->first('assign_investment_gl') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>GL Account Name</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" readonly
                                                        id="assign_investment_gl_title" placeholder="GL Account Name">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Investment Title</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" required
                                                        id="check_investment_title" name="investment_title"
                                                        placeholder="Investment Title">
                                                </div>
                                            </div>
                                            @if ($errors->first('investment_title'))
                                                <div class="text-danger">
                                                    {{ $errors->first('investment_title') }}
                                                </div>
                                            @endif
                                        </div>

                                        {{-- <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Investment Details</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" required
                                                        id="check_investment_detail" name="investment_detail"
                                                        placeholder="Investment Details">
                                                </div>
                                            </div>
                                            @if ($errors->first('investment_detail'))
                                                <div class="text-danger">
                                                    {{ $errors->first('investment_detail') }}
                                                </div>
                                            @endif
                                        </div> --}}

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Investment Details</label>
                                                <div class="input-group mb-3">
                                                    <textarea class="form-control" name="investment_detail" id="check_investment_detail"
                                                        placeholder="Investment Details" cols="30" rows="4"></textarea>
                                                    {{-- <input type="text" class="form-control" required
                                                        id="check_investment_detail" name="investment_detail"
                                                        placeholder="Investment Details"> --}}
                                                </div>
                                            </div>
                                            @if ($errors->first('investment_detail'))
                                                <div class="text-danger">
                                                    {{ $errors->first('investment_detail') }}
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
                                                <th>Investment Type</th>
                                                <th>Investment Group</th>
                                                <th>Investment Group Class</th>
                                                <th>Investment GL</th>
                                                <th>Investment Title</th>
                                                <th>Investment Detail</th>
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
                                                    <td>{{ $row->assign_investment_type }} (
                                                        {{ $row->investment_type_title }} )</td>
                                                    <td>{{ $row->assign_investment_group }} (
                                                        {{ $row->investment_group_title }} )</td>
                                                    <td>{{ $row->assign_investment_group_class }} (
                                                        {{ $row->investment_group_class_title }} )</td>
                                                    <td>{{ $row->assign_investment_gl }} ( {{ $row->sub_gl_acc }} )</td>
                                                    <td>{{ $row->investment_title }}</td>
                                                    <td>{{ $row->investment_detail }}</td>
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
            var assign_investment_type = $('#check_assign_investment_type').val();
            var assign_investment_group = $('#check_assign_investment_group').val();
            var assign_investment_group_class = $('#check_assign_investment_group_class').val();
            var assign_investment_gl = $('#check_assign_investment_gl').val();
            var investment_title = $('#check_investment_title').val();
            var investment_detail = $('#check_investment_detail').val();

            $.ajax({
                url: "{{ url('/acc/banks/bank-investment/item/get-companytitlebyid') }}",
                method: "POST",
                data: {
                    'assign_company': assign_company,
                    'assign_investment': assign_investment,
                    'assign_investment_type': assign_investment_type,
                    'assign_investment_group': assign_investment_group,
                    'assign_investment_group_class': assign_investment_group_class,
                    'assign_investment_gl': assign_investment_gl,
                    'investment_title': investment_title,
                    'investment_detail': investment_detail,
                },

                success: function(data) {
                    $('#company_title').val(data.response.company_title);
                    $('#check_assign_investment').html(data.response.investments_dropdown);
                    $('#check_assign_investment_type').html(data.response.investments_type_title);
                    $('#check_assign_investment_group').html(data.response.investments_group_title);
                    $('#check_assign_investment_group_class').html(data.response
                        .investments_group_class_title);
                    $('#check_assign_investment_gl').html(data.response.assign_investment_gl);
                    $('#check_assign_investment_group_class').html(data.response
                        .investments_group_class_title);
                    // $('#check_investment_group_class_title').html(data.response
                    //     .investments_group_title);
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
            var assign_investment_type = $('#check_assign_investment_type').val();
            var assign_investment_group = $('#check_assign_investment_group').val();
            var assign_investment_group_class = $('#check_assign_investment_group_class').val();
            var assign_investment_gl = $('#check_assign_investment_gl').val();
            var investment_title = $('#check_investment_title').val();
            var investment_detail = $('#check_investment_detail').val();

            $.ajax({
                url: "{{ url('/acc/banks/bank-investment/item/get-investmenttitlebyid') }}",
                method: "POST",
                data: {
                    'assign_company': assign_company,
                    'assign_investment': assign_investment,
                    'assign_investment_type': assign_investment_type,
                    'assign_investment_group': assign_investment_group,
                    'assign_investment_group_class': assign_investment_group_class,
                    'assign_investment_gl': assign_investment_gl,
                    'investment_title': investment_title,
                    'investment_detail': investment_detail,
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

        $("#check_assign_investment_type").change(function(e) {

            e.preventDefault();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var assign_company = $('#check_company_code').val();
            var assign_investment = $('#check_assign_investment').val();
            var assign_investment_type = $('#check_assign_investment_type').val();
            var assign_investment_group = $('#check_assign_investment_group').val();
            var assign_investment_group_class = $('#check_assign_investment_group_class').val();
            var assign_investment_gl = $('#check_assign_investment_gl').val();
            var investment_title = $('#check_investment_title').val();
            var investment_detail = $('#check_investment_detail').val();

            $.ajax({
                url: "{{ url('/acc/banks/bank-investment/item/get-investmenttypetitlebyid') }}",
                method: "POST",
                data: {
                    'assign_company': assign_company,
                    'assign_investment': assign_investment,
                    'assign_investment_type': assign_investment_type,
                    'assign_investment_group': assign_investment_group,
                    'assign_investment_group_class': assign_investment_group_class,
                    'assign_investment_gl': assign_investment_gl,
                    'investment_title': investment_title,
                    'investment_detail': investment_detail,
                },

                success: function(data) {
                    $('#investment_type_title').val(data.response.investment_type_title);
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

        $("#check_assign_investment_group").change(function(e) {

            e.preventDefault();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var assign_company = $('#check_company_code').val();
            var assign_investment = $('#check_assign_investment').val();
            var assign_investment_type = $('#check_assign_investment_type').val();
            var assign_investment_group = $('#check_assign_investment_group').val();
            var assign_investment_group_class = $('#check_assign_investment_group_class').val();
            var assign_investment_gl = $('#check_assign_investment_gl').val();
            var investment_title = $('#check_investment_title').val();
            var investment_detail = $('#check_investment_detail').val();

            $.ajax({
                url: "{{ url('/acc/banks/bank-investment/item/get-investmentgrouptitlebyid') }}",
                method: "POST",
                data: {
                    'assign_company': assign_company,
                    'assign_investment': assign_investment,
                    'assign_investment_type': assign_investment_type,
                    'assign_investment_group': assign_investment_group,
                    'assign_investment_group_class': assign_investment_group_class,
                    'assign_investment_gl': assign_investment_gl,
                    'investment_title': investment_title,
                    'investment_detail': investment_detail,
                },

                success: function(data) {
                    $('#investments_group_title').val(data.response.investments_group_title);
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

        $("#check_assign_investment_group_class").change(function(e) {

            e.preventDefault();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var assign_company = $('#check_company_code').val();
            var assign_investment = $('#check_assign_investment').val();
            var assign_investment_type = $('#check_assign_investment_type').val();
            var assign_investment_group = $('#check_assign_investment_group').val();
            var assign_investment_group_class = $('#check_assign_investment_group_class').val();
            var assign_investment_gl = $('#check_assign_investment_gl').val();
            var investment_title = $('#check_investment_title').val();
            var investment_detail = $('#check_investment_detail').val();

            $.ajax({
                url: "{{ url('/acc/banks/bank-investment/item/get-investmentgroupclasstitlebyid') }}",
                method: "POST",
                data: {
                    'assign_company': assign_company,
                    'assign_investment': assign_investment,
                    'assign_investment_type': assign_investment_type,
                    'assign_investment_group': assign_investment_group,
                    'assign_investment_group_class': assign_investment_group_class,
                    'assign_investment_gl': assign_investment_gl,
                    'investment_title': investment_title,
                    'investment_detail': investment_detail,
                },

                success: function(data) {
                    $('#investment_group_class_title').val(data.response.investment_group_class_title);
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

        $("#check_assign_investment_gl").change(function(e) {

            e.preventDefault();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var assign_company = $('#check_company_code').val();
            var assign_investment = $('#check_assign_investment').val();
            var assign_investment_type = $('#check_assign_investment_type').val();
            var assign_investment_group = $('#check_assign_investment_group').val();
            var assign_investment_group_class = $('#check_assign_investment_group_class').val();
            var assign_investment_gl = $('#check_assign_investment_gl').val();
            var investment_title = $('#check_investment_title').val();
            var investment_detail = $('#check_investment_detail').val();

            $.ajax({
                url: "{{ url('/acc/banks/bank-investment/item/get-investmentgltitlebyid') }}",
                method: "POST",
                data: {
                    'assign_company': assign_company,
                    'assign_investment': assign_investment,
                    'assign_investment_type': assign_investment_type,
                    'assign_investment_group': assign_investment_group,
                    'assign_investment_group_class': assign_investment_group_class,
                    'assign_investment_gl': assign_investment_gl,
                    'investment_title': investment_title,
                    'investment_detail': investment_detail,
                },

                success: function(data) {
                    $('#assign_investment_gl_title').val(data.response.assign_investment_gl);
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


        $("#check_investment_title").on("keyup", function() {
            checkduplicatedata();
        })

        $("#check_investment_detail").on("keyup", function() {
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
            var assign_investment_type = $('#check_assign_investment_type').val();
            var assign_investment_group = $('#check_assign_investment_group').val();
            var assign_investment_group_class = $('#check_assign_investment_group_class').val();
            var assign_investment_gl = $('#check_assign_investment_gl').val();
            var investment_title = $('#check_investment_title').val();
            var investment_detail = $('#check_investment_detail').val();

            $.ajax({
                url: "{{ url('/acc/banks/bank-investment/item/checkduplicatedatabankinvestmentitem') }}",
                method: "POST",
                data: {
                    'assign_company': assign_company,
                    'assign_investment': assign_investment,
                    'assign_investment_type': assign_investment_type,
                    'assign_investment_group': assign_investment_group,
                    'assign_investment_group_class': assign_investment_group_class,
                    'assign_investment_gl': assign_investment_gl,
                    'investment_title': investment_title,
                    'investment_detail': investment_detail,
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
