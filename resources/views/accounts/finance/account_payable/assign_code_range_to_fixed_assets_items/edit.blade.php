@extends('layout.finance_main')
@section('title', 'Edit Code Range Fixed Assets Items')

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
            <h4 class="text-themecolor">Edit Code Range Fixed Assets Items</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active"><a href="{{ route('assigncoderangetofixedassetsitems-list') }}">List</a></li>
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

             {{-- @if (session()->has('data_errors'))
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
                    <strong>Head Of Item Type:</strong> <span
                        class="error_color">{{ $error_data['head_of_item_type_code'] }}({{ $error_data['head_of_item_type_title'] }})
                    </span> <br>
                    <strong>Sub GL Account:</strong> <span
                    class="error_color">{{ $error_data['sub_gl_acc_code'] }}({{ $error_data['sub_gl_acc_title'] }})
                </span> <br>
                    <strong>Range From:</strong> <span class="error_color">{{ $error_data['range_from'] }}</span> <br>
                    <strong>Range To:</strong> <span class="error_color">{{ $error_data['range_to'] }}</span> <br>
                    <span style="color: red;font-weight: 500;">If You Want to Change Coding Range First Deactive</span>

                </div>
            </div>
         @endif --}}


            <div class="card">

                <div class="card-body p-b-0">
                    <div class="tab-content">
                        <div class="tab-pane active" role="tabpanel">
                            <div class="p-20">
                                <div class="alert alert-danger" role="alert" id="duplicate_error" style="display: none;">
                                    Duplicate Data!
                                </div>
                                <form class="form pt-3" method="post" enctype="multipart/form-data"
                                    action="{{ route('assigncoderangetofixedassetsitems-update') }}">
                                    @CSRF
                                    <input type="hidden" name="id" value="{{ base64_encode($data->id) }}">

                                    <div class="row">
                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Select Company Code</label>
                                                <div class="input-group mb-3">
                                                    @php
                                                        $company_list = DB::table('acc_companies')->get();
                                                    @endphp
                                                    <select name="assign_company" id="check_company_code"
                                                        class="form-control select2" required>
                                                        <option value="">Select</option>
                                                        @foreach ($company_list as $item)
                                                            <option value="{{ $item->company_code }}" @if ($data->assign_company==$item->company_code) selected @endif>
                                                                {{ $item->company_code . ' (' . $item->company_name . ')' }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="text-danger" id="company_code_error"></div>
                                                @if ($errors->first('assign_company'))
                                                    <div class="text-danger">
                                                        {{ $errors->first('assign_company') }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Company Title</label>
                                                <div class="input-group mb-3">
                                                    @php
                                                         $get_company_title=DB::select("select * from acc_companies where company_code='".$data->assign_company."'");
                                                        if ($get_company_title) {
                                                            $company_title=$get_company_title[0]->company_name;
                                                        } else {
                                                            $company_title="";
                                                        }
                                                    @endphp
                                                    <input type="text" id="company_title" class="form-control" value="{{ $company_title }}" disabled>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Select Head of Item Type Code</label>
                                                <div class="input-group mb-3">
                                                    @php
                                                    $get_headitemtype_by_companycode = DB::table('acc_head_of_items_type')->select('*')->where('assign_company',$data->assign_company)->get();
                                                    @endphp
                                                    <select name="head_of_item_type_code" id="check_head_item_type"
                                                        class="form-control select2" required>
                                                        <option value="">Select</option>
                                                        @foreach ($get_headitemtype_by_companycode as $item)
                                                            <option value="{{ $item->head_of_item_type_code }}" @if ($data->head_of_item_type_code==$item->head_of_item_type_code) selected @endif>
                                                                {{ $item->head_of_item_type_code . ' (' . $item->head_of_item_type . ')' }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="text-danger" id="head_acc_type_acc_error"></div>
                                                @if ($errors->first('head_of_item_type_code'))
                                                    <div class="text-danger">
                                                        {{ $errors->first('head_of_item_type_code') }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Head of Item Type Title</label>
                                                <div class="input-group mb-3">
                                                    @php
                                                         $get_headofitemtype_code=DB::select("select * from acc_head_of_items_type where head_of_item_type_code='".$data->head_of_item_type_code."'");
                                                        if ($get_headofitemtype_code) {
                                                            $headofitemtype_code=$get_headofitemtype_code[0]->head_of_item_type;
                                                        } else {
                                                            $headofitemtype_code="";
                                                        }
                                                    @endphp
                                                    <input type="text" id="head_item_type" class="form-control" value="{{ $headofitemtype_code }}" disabled>
                                                </div>
                                            </div>
                                        </div>\


                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Select Sub GL Account Code</label>
                                                <div class="input-group mb-3">
                                                    @php
                                                    $get_subglacc_by_companycode = DB::table('acc_sub_gl_accounts')->select('*')->where('company',$data->assign_company)->get();
                                                    @endphp
                                                    <select name="sub_gl_acc_code" id="check_sub_gl_acc_code"
                                                        class="form-control select2" required>
                                                        <option value="">Select</option>
                                                        @foreach ($get_subglacc_by_companycode as $item)
                                                            <option value="{{ $item->sub_gl_acc_code }}" @if ($data->sub_gl_acc_code==$item->sub_gl_acc_code) selected @endif>
                                                                {{ $item->sub_gl_acc_code . ' (' . $item->sub_gl_acc . ')' }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="text-danger" id="head_acc_type_acc_error"></div>
                                                @if ($errors->first('sub_gl_acc_code'))
                                                    <div class="text-danger">
                                                        {{ $errors->first('sub_gl_acc_code') }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Sub GL Account Title</label>
                                                <div class="input-group mb-3">
                                                    @php
                                                         $get_subglacc_code=DB::select("select * from acc_sub_gl_accounts where sub_gl_acc_code='".$data->sub_gl_acc_code."'");
                                                        if ($get_subglacc_code) {
                                                            $subglacc_code=$get_subglacc_code[0]->sub_gl_acc;
                                                        } else {
                                                            $subglacc_code="";
                                                        }
                                                    @endphp
                                                    <input type="text" id="sub_gl_acc_code_title" class="form-control" value="{{ $subglacc_code }}" disabled>
                                                </div>
                                            </div>
                                        </div>



                                        <div class="col-md-3">
                                            <label>Code Range From</label>
                                            <div class="input-group mb-3">
                                                <input type="text" class="form-control" name="range_from"
                                                    id="check_range_from" placeholder="From" value="{{ $data->range_from }}" required>
                                                @if ($errors->first('range_from'))
                                                    <div class="text-danger">
                                                        {{ $errors->first('range_from') }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <label>Code Range To</label>
                                            <div class="input-group mb-3">
                                                <input type="text" class="form-control" name="range_to"
                                                    id="check_range_to" placeholder="To" value="{{ $data->range_to }}" required>
                                                @if ($errors->first('range_to'))
                                                    <div class="text-danger">
                                                        {{ $errors->first('range_to') }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group" id="">
                                                <label>Status</label>
                                                <input type="checkbox" class="form-control" id="status" name="status"
                                                    value="Active" @if ($data->status == 'Active') checked @endif
                                                    style="margin-left:-47px">
                                            </div>
                                        </div>

                                    </div> <!-- Row -->

                                    <button id="submitBtn" type="submit" class="btn btn-success mr-2">Update</button>
                                </form>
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
    //Get Company title by code and check duplicate

    $("#check_company_code").change(function(e) {
        e.preventDefault();
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        var company_code = $(this).val();
        var head_of_item_type_code = $('#check_head_item_type').val();
        var sub_gl_acc_code = $('#check_sub_gl_acc_code').val();
        var range_from = $('#check_range_from').val();
        var range_to = $('#check_range_to').val();
        $.ajax({
            url: "{{ url('/acc/assigncoderangetofixedassetsitems/get-companytitlebyid') }}",
            method: "POST",
            data: {
                'company_code': company_code,
                'head_of_item_type_code': head_of_item_type_code,
                'sub_gl_acc_code': sub_gl_acc_code,
                'range_from': range_from,
                'range_to': range_to,
            },
            success: function(data) {
                $('#company_title').val(data.response.company_title);
                $("#check_head_item_type").html(data.response.headitemtype_dropdown);
                $("#check_sub_gl_acc_code").html(data.response.subglacc_dropdown);
                $('#head_item_type').val('');
                $('#sub_gl_acc_code_title').val('');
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


    //Get Head items Type by code and check duplicate
    $("#check_head_item_type").change(function(e) {
        e.preventDefault();
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        var company_code = $('#check_company_code').val();
        var head_of_item_type_code = $('#check_head_item_type').val();
        var sub_gl_acc_code = $('#check_sub_gl_acc_code').val();
        var range_from = $('#check_range_from').val();
        var range_to = $('#check_range_to').val();

        $.ajax({
            url: "{{ url('/acc/assigncoderangetofixedassetsitems/get-headofitemtypedata') }}",
            method: "POST",
            data: {
                'company_code': company_code,
                'head_of_item_type_code': head_of_item_type_code,
                'sub_gl_acc_code': sub_gl_acc_code,
                'range_from': range_from,
                'range_to': range_to,
            },
            success: function(data) {
                $('#head_item_type').val(data.response.headofitemtype_code);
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

     //Get Sub GL ACC by code and check duplicate
     $("#check_sub_gl_acc_code").change(function(e) {
        e.preventDefault();
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        var company_code = $('#check_company_code').val();
        var head_of_item_type_code = $('#check_head_item_type').val();
        var sub_gl_acc_code = $('#check_sub_gl_acc_code').val();
        var range_from = $('#check_range_from').val();
        var range_to = $('#check_range_to').val();

        $.ajax({
            url: "{{ url('/acc/assigncoderangetofixedassetsitems/get-subglaccdata') }}",
            method: "POST",
            data: {
                'company_code': company_code,
                'head_of_item_type_code': head_of_item_type_code,
                'sub_gl_acc_code': sub_gl_acc_code,
                'range_from': range_from,
                'range_to': range_to,
            },
            success: function(data) {
                $('#sub_gl_acc_code_title').val(data.response.subglacc_code);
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


    // $('#check_range_from').keyup(function(e) {
    //     checkduplicatedata();
    // });

    // $('#check_range_to').keyup(function(e) {
    //     checkduplicatedata();
    // });

    // function checkduplicatedata() {

    //     $.ajaxSetup({
    //         headers: {
    //             'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    //         }
    //     });
    //     var company_code = $('#check_company_code').val();
    //     var head_of_item_type_code = $('#check_head_item_type').val();
    //     var sub_gl_acc_code = $('#check_sub_gl_acc_code').val();
    //     var range_from = $('#check_range_from').val();
    //     var range_to = $('#check_range_to').val();
    //     $.ajax({
    //         url: "{{ url('/acc/assigncoderangetofixedassetsitems/check-duplicatedata') }}",
    //         method: "POST",
    //         data: {
    //             'company_code': company_code,
    //             'head_of_item_type_code': head_of_item_type_code,
    //             'sub_gl_acc_code': sub_gl_acc_code,
    //             'range_from': range_from,
    //             'range_to': range_to,
    //         },
    //         success: function(data) {
    //             if (data.response.duplicate_error == 1) {
    //                 $('#duplicate_error').show();
    //                 $('#submitBtn').attr('disabled', true);
    //             } else {
    //                 $('#duplicate_error').hide();
    //                 $('#submitBtn').attr('disabled', false);
    //             }
    //         }
    //     });
    // }
    $(".alert-success").delay(2000).slideUp(300);
</script>
@endsection