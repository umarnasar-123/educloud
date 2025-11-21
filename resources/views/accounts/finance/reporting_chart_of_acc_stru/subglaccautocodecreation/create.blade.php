@extends('layout.finance_main')
@section('title', 'Create Sub GL Account Coding Range For Auto Code Creation')

@section('main')
    <style>
        .close {
            float: right;
            font-size: 21px;
            font-weight: bold;
            line-height: 1;
            color: #000;
            text-shadow: 0 1px 0 #fff;
            opacity: .2;
        }

        .close:hover,
        .close:focus {
            color: #000;
            text-decoration: none;
            cursor: pointer;
            opacity: .5;
        }

        button.close {
            padding: 0;
            cursor: pointer;
            background: transparent;
            border: 0;
            -webkit-appearance: none;
        }

        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border: 1px solid transparent;
            border-radius: 4px;
        }

        .alert h4 {
            margin-top: 0;
            color: inherit;
        }

        .alert .alert-link {
            font-weight: bold;
        }

        .alert>p,
        .alert>ul {
            margin-bottom: 0;
        }

        .alert>p+p {
            margin-top: 5px;
        }

        .alert-dismissable {
            padding-right: 35px;
        }

        .alert-dismissable .close {
            position: relative;
            top: -2px;
            right: -21px;
            color: inherit;
        }

        .alert-danger {
            background-color: #f2dede;
            border-color: #ebccd1;
            color: #a94442;
        }

        .alert-danger hr {
            border-top-color: #e4b9c0;
        }

        .alert-danger .alert-link {
            color: #843534;
        }

        .alert {
            border-radius: 0;
            -webkit-border-radius: 0;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.11);
        }

        .alert .sign {
            font-size: 20px;
            vertical-align: middle;
            margin-right: 5px;
            text-align: center;
            width: 25px;
            display: inline-block;
        }

        .alert-warning {
            background-color: #fcf8e3;
            border-color: #f1daab;
            color: #c09853;
        }

        .alert-danger {
            background-color: #f2dede;
            border-color: #e0b1b8;
            color: #b94a48;
        }

        .alert-white {
            background-image: linear-gradient(to bottom, #FFFFFF, #F9F9F9);
            border-top-color: #d8d8d8;
            border-bottom-color: #bdbdbd;
            border-left-color: #cacaca;
            border-right-color: #cacaca;
            color: #404040;
            padding-left: 61px;
            position: relative;
        }

        .alert-white .icon {
            text-align: center;
            width: 45px;
            height: 100%;
            position: absolute;
            top: -1px;
            left: -1px;
            border: 1px solid #bdbdbd;
        }

        .alert-white .icon:after {
            -webkit-transform: rotate(45deg);
            -moz-transform: rotate(45deg);
            -ms-transform: rotate(45deg);
            -o-transform: rotate(45deg);
            -webkit-transform: rotate(45deg);
            display: block;
            content: '';
            width: 10px;
            height: 10px;
            border: 1px solid #bdbdbd;
            position: absolute;
            border-left: 0;
            border-bottom: 0;
            top: 50%;
            right: -6px;
            margin-top: -5px;
            background: #fff;
        }

        .alert-white.rounded {
            border-radius: 3px;
            -webkit-border-radius: 3px;
        }

        .alert-white.rounded .icon {
            border-radius: 3px 0 0 3px;
            -webkit-border-radius: 3px 0 0 3px;
        }

        .alert-white .icon i {
            font-size: 20px;
            color: #FFF;
            left: 12px;
            margin-top: -10px;
            position: absolute;
            top: 50%;
        }

        .alert-white.alert-danger .icon,
        .alert-white.alert-danger .icon:after {
            border-color: #ca452e;
            background: #da4932;
        }

        .alert-white.alert-info .icon,
        .alert-white.alert-info .icon:after {
            border-color: #3a8ace;
            background: #4d90fd;
        }

        .alert-white.alert-warning .icon,
        .alert-white.alert-warning .icon:after {
            border-color: #d68000;
            background: #fc9700;
        }

        .alert-white.alert-success .icon,
        .alert-white.alert-success .icon:after {
            border-color: #54a754;
            background: #60c060;
        }

        .error_color {
            color: red;
        }
    </style>
    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Create Sub GL Account Coding Range For Auto Code Creation</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active"><a href="{{ route('subglaccautocodecreation-list') }}">List</a></li>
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

            {{-- NEW ERROR  --}}
            @if (session()->has('data_errors'))
                @php
                    $error_data = session()->get('data_errors');
                @endphp
                <div class='content'>
                    <div class="alert alert-danger alert-white rounded">
                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                        <div class="icon"><i class="fa fa-times-circle"></i></div>
                        <strong><b>Error! Already Status Active :</b></strong> <br>
                        <strong>Company:</strong> <span class="error_color">{{ $error_data['company_code'] }}
                            ({{ $error_data['company_title'] }})</span> <br>
                        <strong>Head Account Type:</strong> <span
                            class="error_color">{{ $error_data['head_acc_type_code'] }}({{ $error_data['head_acc_type_title'] }})
                        </span> <br>
                        <strong>Range From:</strong> <span class="error_color">{{ $error_data['range_from'] }}</span> <br>
                        <strong>Range To:</strong> <span class="error_color">{{ $error_data['range_to'] }}</span> <br>
                        <span style="color: red;font-weight: 500;">If You Want to Change Coding Range First Deactive</span>
                        <a href="{{ route('subglaccautocodecreation-edit') }}?id={{ base64_encode($error_data['id']) }}">Click
                            here to Deactive</a>
                    </div>
                </div>
            @endif
            {{-- NEW ERROR  --}}

            <div class="card">

                <div class="card-body p-b-0">
                    <!-- Tab panes -->
                    <div class="tab-content">
                        <div class="tab-pane active" role="tabpanel">
                            <div class="p-20">
                                <div class="alert alert-danger" role="alert" id="duplicate_error" style="display: none;">
                                    Duplicate Data!
                                </div>
                                <form class="form pt-3" method="post" enctype="multipart/form-data"
                                    action="{{ route('subglaccautocodecreation-store') }}">
                                    @CSRF
                                    <div class="row">
                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Select Company Code</label>
                                                <div class="input-group mb-3">
                                                    @php
                                                        $company_list = DB::table('acc_companies')->get();
                                                    @endphp
                                                    <select name="company" id="check_company_code"
                                                        class="form-control select2" required>
                                                        <option value="">Select</option>
                                                        @foreach ($company_list as $item)
                                                            <option value="{{ $item->company_code }}">
                                                                {{ $item->company_code . ' (' . $item->company_name . ')' }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="text-danger" id="company_code_error"></div>
                                                @if ($errors->first('company'))
                                                    <div class="text-danger">
                                                        {{ $errors->first('company') }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Company Title</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" id="company_title" class="form-control" disabled>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Chart Of Account ID</label>
                                                <div class="input-group mb-3">
                                                    {{-- <input type="text" id="chart_of_acc_id_show" class="form-control" disabled> --}}
                                                    {{-- <input type="hidden" name="chart_of_acc_id" id="check_chart_of_acc_id" class="form-control"> --}}
                                                    <select name="chart_of_acc_id" id="check_chart_of_acc_id"
                                                        class="form-control getchartofaccbycompanyid select2" required>
                                                        <option value="" selected>Select</option>
                                                    </select>
                                                    @if ($errors->first('chart_of_acc_id'))
                                                        <div class="text-danger">
                                                            {{ $errors->first('chart_of_acc_id') }}
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Chart Of Account Title</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" id="chart_of_acc_title_show" class="form-control"
                                                        disabled>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group" id="">
                                                <label>Select Account Type Code</label>
                                                <div class="input-group mb-3">
                                                    
                                                    <select name="head_acc_type" id="check_head_acc_type"
                                                        class="form-control select2" required>
                                                        <option value="">Select</option>
                                                        
                                                    </select>
                                                </div>
                                                <div class="text-danger" id="head_acc_type_acc_error"></div>
                                                @if ($errors->first('head_acc_type'))
                                                    <div class="text-danger">
                                                        {{ $errors->first('head_acc_type') }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group" id="">
                                                <label>Account Type</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" id="head_acc_type_code" class="form-control"
                                                        disabled>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <label>Sub GL Code Range From</label>
                                            <div class="input-group mb-3">
                                                <input type="text" class="form-control" name="range_from"
                                                    id="check_range_from" placeholder="From" required>
                                                @if ($errors->first('range_from'))
                                                    <div class="text-danger">
                                                        {{ $errors->first('range_from') }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <label>Sub GL Code Range To</label>
                                            <div class="input-group mb-3">
                                                <input type="text" class="form-control" name="range_to"
                                                    id="check_range_to" placeholder="To" required>
                                                @if ($errors->first('range_to'))
                                                    <div class="text-danger">
                                                        {{ $errors->first('range_to') }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                        <input type="hidden" value="Active" name="status">

                                        {{-- <div class="col-md-2">
                                            <div class="form-group" id="">
                                                <label>Status</label>
                                                <input type="checkbox" class="form-control" id="status" name="status"
                                                    value="Active" style="margin-left:-47px">
                                            </div>
                                        </div> --}}
                                    </div> <!-- Row -->

                                    <button id="submitBtn" type="submit" class="btn btn-success mr-2">Submit</button>
                                </form>
                            </div>
                            <table id="example23" class="display nowrap table table-hover table-striped table-bordered"
                                cellspacing="0" width="100%">
                                <thead>
                                    <tr>
                                        <th>SNO</th>
                                        <th>Company Code</th>
                                        <th>Chart Of Account</th>
                                        <th>Account Type Code</th>
                                        <th>Sub GL Code Range From</th>
                                        <th>Sub GL Code Range To</th>
                                        <th>Created at</th>
                                        <th>Status</th>
                                        {{-- <th>Edit</th> --}}
                                    </tr>
                                </thead>
                                <tbody>

                                    @foreach ($data_list as $key => $data)
                                        <tr>
                                            <td>{{ ++$key }}</td>
                                            <td>
                                                {{ $data->company }}
                                                {{-- @php
                                    $get_company_title=DB::select("select * from acc_companies where company_code='".$data->company."'");
                                    if ($get_company_title) {
                                        $company_title=$get_company_title[0]->company_name;
                                    } else {
                                        $company_title="";
                                    }
                                    @endphp
                                    {{$company_title}} --}}
                                            </td>
                                            <td>({{ $data->chart_of_acc_id }}) {{ $data->acc_title }}</td>
                                            <td>({{ $data->head_acc_type }}) {{ $data->head_of_acc_type }}</td>
                                            <td>{{ $data->range_from }}</td>
                                            <td>{{ $data->range_to }}</td>
                                            <td>{{ $data->created_at }}</td>
                                            <td>{{ $data->status }}</td>
                                            {{-- <td><a href="{{route('glaccautocodecreation-edit')}}?id={{base64_encode($data->id)}}" class="btn btn-primary">Edit</a></td> --}}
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

@endsection

@section('script')
    <script>
        //Get Company title by code and check duplicate

        $("#check_company_code").change(function(e) {
            e.preventDefault();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var company_code = $(this).val();
            var head_acc_type = $('#check_head_acc_type').val();
            var range_from = $('#check_range_from').val();
            var range_to = $('#check_range_to').val();
            var chart_of_acc_id = $('#check_chart_of_acc_id').val();

            $.ajax({
                url: "{{ url('/acc/subglaccautocodecreation/get-companytitlebyid') }}",
                method: "POST",
                data: {
                    'company_code': company_code,
                    'head_acc_type': head_acc_type,
                    'range_from': range_from,
                    'range_to': range_to,
                    'chart_of_acc_id': chart_of_acc_id,
                },
                success: function(data) {
                    $('#company_title').val(data.response.company_title);
                    $('.getchartofaccbycompanyid').empty();
                    $('#chart_of_acc_title_show').val('');
                    $('.getchartofaccbycompanyid').append('<option value="">Select</option>');
                    $.each(data.response.assign_chart_of_acc_to_company_list, function(index,
                        chartofaccs) {
                        $('.getchartofaccbycompanyid').append('<option value="' + chartofaccs
                            .acc_id + '">' + chartofaccs.acc_id + ' (' + chartofaccs
                            .acc_title + ')' + '</option>');
                    })
                    $("#check_head_acc_type").html(data.response.headacctype_dropdown);
                    $('#head_acc_type_code').val('');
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


        //Get Chart of Account title by id and check duplicate
        $("#check_chart_of_acc_id").change(function(e) {
            e.preventDefault();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var company_code = $(this).val();
            var head_acc_type = $('#check_head_acc_type').val();
            var range_from = $('#check_range_from').val();
            var range_to = $('#check_range_to').val();
            var chart_of_acc_id = $('#check_chart_of_acc_id').val();
            $.ajax({
                url: "{{ url('/acc/subglaccautocodecreation/get-chartofacctitlebyid') }}",
                method: "POST",
                data: {
                    'company_code': company_code,
                    'head_acc_type': head_acc_type,
                    'range_from': range_from,
                    'range_to': range_to,
                    'chart_of_acc_id': chart_of_acc_id,
                },
                success: function(data) {
                    $('#chart_of_acc_title_show').val(data.response.chartof_acc_title);
                    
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

        //Get Head Account Type by code and check duplicate
        $("#check_head_acc_type").change(function(e) {
            e.preventDefault();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var company_code = $('#check_company_code').val();
            var head_acc_type = $('#check_head_acc_type').val();
            var range_from = $('#check_range_from').val();
            var range_to = $('#check_range_to').val();
            var chart_of_acc_id = $('#check_chart_of_acc_id').val();

            $.ajax({
                url: "{{ url('/acc/subglaccautocodecreation/get-headacctypedata') }}",
                method: "POST",
                data: {
                    'company_code': company_code,
                    'head_acc_type': head_acc_type,
                    'range_from': range_from,
                    'range_to': range_to,
                    'chart_of_acc_id': chart_of_acc_id,
                },
                success: function(data) {
                    $('#head_acc_type_code').val(data.response.headofacctype_code);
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

        $('#check_range_from').keyup(function(e) {
            checkduplicatedata();
        });

        $('#check_range_to').keyup(function(e) {
            checkduplicatedata();
        });

        function checkduplicatedata() {

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var company_code = $('#check_company_code').val();
            var head_acc_type = $('#check_head_acc_type').val();
            var range_from = $('#check_range_from').val();
            var range_to = $('#check_range_to').val();
            var chart_of_acc_id = $('#check_chart_of_acc_id').val();

            $.ajax({
                url: "{{ url('/acc/subglaccautocodecreation/check-duplicatedata') }}",
                method: "POST",
                data: {
                    'company_code': company_code,
                    'head_acc_type': head_acc_type,
                    'range_from': range_from,
                    'range_to': range_to,
                    'chart_of_acc_id': chart_of_acc_id,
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
