@extends('layout.finance_main')
@section('title', 'Edit Item')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">@yield('title')</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active"><a href="{{ route('items-list') }}">List</a></li>
                </ol>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">

            <svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
                <symbol id="check-circle-fill" fill="currentColor" viewBox="0 0 16 16">
                    <path
                        d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z" />
                </symbol>
                <symbol id="info-fill" fill="currentColor" viewBox="0 0 16 16">
                    <path
                        d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm.93-9.412-1 4.705c-.07.34.029.533.304.533.194 0 .487-.07.686-.246l-.088.416c-.287.346-.92.598-1.465.598-.703 0-1.002-.422-.808-1.319l.738-3.468c.064-.293.006-.399-.287-.47l-.451-.081.082-.381 2.29-.287zM8 5.5a1 1 0 1 1 0-2 1 1 0 0 1 0 2z" />
                </symbol>
                <symbol id="exclamation-triangle-fill" fill="currentColor" viewBox="0 0 16 16">
                    <path
                        d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z" />
                </symbol>
            </svg>
            @if (session()->has('success'))
                <div class="alert alert-success d-flex align-items-center" role="alert">
                    <svg class="bi flex-shrink-0 me-2" style="width: 30px; height: 19px;" role="img"
                        aria-label="Success:">
                        <use xlink:href="#check-circle-fill" />
                    </svg>
                    {{ session()->get('success') }}
                </div>
            @endif

            {{-- @if (session()->has('errors'))
            <div class="alert alert-danger">
                {{ session()->get('errors') }}
            </div>
        @endif --}}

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
                                    action="{{ route('items-update') }}">
                                    @CSRF
                                    <input type="hidden" name="id" value="{{ $data->item_code }}">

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
                                                            <option value="{{ $item->company_code }}"
                                                                @if ($data->assign_company == $item->company_code) selected @endif>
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
                                                        $get_company_title = DB::select(
                                                            "select * from acc_companies where company_code='" .
                                                                $data->assign_company .
                                                                "'",
                                                        );
                                                        if ($get_company_title) {
                                                            $company_title = $get_company_title[0]->company_name;
                                                        } else {
                                                            $company_title = '';
                                                        }
                                                    @endphp
                                                    <input type="text" id="company_title" value="{{ $company_title }}"
                                                        class="form-control" disabled>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Select Sub Gl Account Code</label>
                                                <div class="input-group mb-3">
                                                    @php
                                                        $subgl_list = DB::table('acc_sub_gl_accounts')
                                                            ->where('company', $data->assign_company)
                                                            ->where('status', 'Active')
                                                            ->get();
                                                    @endphp
                                                    <select name="sub_gl_acc_code" id="check_sub_gl_acc_code"
                                                        class="form-control select2" required>
                                                        <option value="" disabled selected>Select Sub Gl Account
                                                        </option>
                                                        @foreach ($subgl_list as $item)
                                                            <option value="{{ $item->sub_gl_acc_code }}"
                                                                @if ($data->sub_gl_acc_code == $item->sub_gl_acc_code) selected @endif>
                                                                {{ $item->sub_gl_acc_code . ' (' . $item->sub_gl_acc . ')' }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                @if ($errors->first('sub_gl_acc_code'))
                                                    <div class="text-danger">
                                                        {{ $errors->first('sub_gl_acc_code') }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Sub Gl Account Title</label>
                                                <div class="input-group mb-3">
                                                    @php
                                                        $get_sub_gl_acc_code_title = DB::select(
                                                            "select * from acc_sub_gl_accounts where sub_gl_acc_code='" .
                                                                $data->sub_gl_acc_code .
                                                                "'",
                                                        );
                                                        if ($get_sub_gl_acc_code_title) {
                                                            $sub_gl_acc_title =
                                                                $get_sub_gl_acc_code_title[0]->sub_gl_acc;
                                                        } else {
                                                            $sub_gl_acc_title = '';
                                                        }
                                                    @endphp
                                                    <input type="text" id="sub_gl_title_show" class="form-control"
                                                        value="{{ $sub_gl_acc_title }}" disabled>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Select Head Of Item Code</label>
                                                <div class="input-group mb-3">
                                                    @php
                                                        $headofitem_list = DB::table('acc_head_of_items')
                                                            ->where('assign_company', $data->assign_company)
                                                            ->where('status', 'Active')
                                                            ->get();
                                                    @endphp
                                                    <select name="head_of_item_code" id=""
                                                        class="form-control select2" required>
                                                        <option value="" disabled selected>Select Head Of Item
                                                        </option>
                                                        @foreach ($headofitem_list as $item)
                                                            <option value="{{ $item->head_of_item_code }}"
                                                                @if ($data->head_of_item_code == $item->head_of_item_code) selected @endif>
                                                                {{ $item->head_of_item_code . ' (' . $item->head_of_item . ')' }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                @if ($errors->first('head_of_item_code'))
                                                    <div class="text-danger">
                                                        {{ $errors->first('head_of_item_code') }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Head Of Item Title</label>
                                                <div class="input-group mb-3">
                                                    @php
                                                        $get_head_of_item_code_title = DB::select(
                                                            "select * from acc_head_of_items where head_of_item_code='" .
                                                                $data->head_of_item_code .
                                                                "'",
                                                        );
                                                        if ($get_head_of_item_code_title) {
                                                            $head_of_item_title =
                                                                $get_head_of_item_code_title[0]->head_of_item;
                                                        } else {
                                                            $head_of_item_title = '';
                                                        }
                                                    @endphp
                                                    <input type="text" id="head_of_item_show" class="form-control"
                                                        value="{{ $head_of_item_title }}" disabled>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Select Head Of Item Type Code</label>
                                                <div class="input-group mb-3">
                                                    @php
                                                        $headofitemtype_list = DB::table('acc_head_of_items_type')
                                                            ->where('assign_company', $data->assign_company)
                                                            ->where('status', 'Active')
                                                            ->get();
                                                    @endphp
                                                    <select name="head_of_item_type_code" id="check_head_of_item_code"
                                                        class="form-control select2" required>
                                                        <option value="" disabled selected>Select Head Of Item Type
                                                        </option>
                                                        @foreach ($headofitemtype_list as $item)
                                                            <option value="{{ $item->head_of_item_type_code }}"
                                                                @if ($data->head_of_item_type_code == $item->head_of_item_type_code) selected @endif>
                                                                {{ $item->head_of_item_type_code . ' (' . $item->head_of_item_type . ')' }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                @if ($errors->first('head_of_item_type_code'))
                                                    <div class="text-danger">
                                                        {{ $errors->first('head_of_item_type_code') }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Head Of Item Type Title</label>
                                                <div class="input-group mb-3">
                                                    @php
                                                        $get_head_of_item_type_code_title = DB::select(
                                                            "select * from acc_head_of_items_type where head_of_item_type_code='" .
                                                                $data->head_of_item_type_code .
                                                                "'",
                                                        );
                                                        if ($get_head_of_item_type_code_title) {
                                                            $head_of_item_type_code_title =
                                                                $get_head_of_item_type_code_title[0]->head_of_item_type;
                                                        } else {
                                                            $head_of_item_type_code_title = '';
                                                        }
                                                    @endphp
                                                    <input type="text" id="head_of_item_type_show"
                                                        class="form-control" value="{{ $head_of_item_type_code_title }}"
                                                        disabled>
                                                </div>
                                            </div>
                                        </div>


                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Select Group Of Item Code</label>
                                                <div class="input-group mb-3">
                                                    @php
                                                        $group_of_item_code_list = DB::table('acc_group_of_items')
                                                            ->where('assign_company', $data->assign_company)
                                                            ->where('status', 'Active')
                                                            ->get();
                                                    @endphp
                                                    <select name="group_of_item_code" id="check_group_of_item_code"
                                                        class="form-control select2" required>
                                                        <option value="" disabled selected>Select Group Of Item
                                                        </option>
                                                        @foreach ($group_of_item_code_list as $item)
                                                            <option value="{{ $item->group_of_item_code }}"
                                                                @if ($data->group_of_item_code == $item->group_of_item_code) selected @endif>
                                                                {{ $item->group_of_item_code . ' (' . $item->group_of_item . ')' }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                @if ($errors->first('group_of_item_code'))
                                                    <div class="text-danger">
                                                        {{ $errors->first('group_of_item_code') }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Group Of Item Title</label>
                                                <div class="input-group mb-3">
                                                    @php
                                                        $get_group_of_item_code_title = DB::select(
                                                            "select * from acc_group_of_items where group_of_item_code='" .
                                                                $data->group_of_item_code .
                                                                "'",
                                                        );
                                                        if ($get_group_of_item_code_title) {
                                                            $group_of_item_title =
                                                                $get_group_of_item_code_title[0]->group_of_item;
                                                        } else {
                                                            $group_of_item_title = '';
                                                        }
                                                    @endphp
                                                    <input type="text" id="group_of_item_show" class="form-control"
                                                        value="{{ $group_of_item_title }}" disabled>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Measurement of Unit code</label>
                                                <div class="input-group mb-3">
                                                    @php
                                                        $measure = DB::table('acc_measurement_of_unit')
                                                            ->where('assign_company', $data->assign_company)
                                                            ->where('status', 'Active')
                                                            ->get();
                                                    @endphp
                                                    <select name="measurement_of_unit_code" id="measurement_of_unit_code"
                                                        class="form-control select2" required>
                                                        <option value="" disabled selected>Select </option>
                                                        @foreach ($measure as $item)
                                                            <option value="{{ $item->measurement_of_unit_code }}"
                                                                @if (strcasecmp($data->measurement_of_unit_code, $item->measurement_of_unit_code) === 0) selected @endif>
                                                                {{ $item->measurement_of_unit_code . ' (' . $item->measurement_of_unit . ')' }}
                                                            </option>
                                                        @endforeach
                                                    </select>

                                                </div>
                                                @if ($errors->first('measurement_of_unit_code'))
                                                    <div class="text-danger">
                                                        {{ $errors->first('measurement_of_unit_code') }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Items Code</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" name="item_code" id="check_item_code"
                                                        value="{{ $data->item_code }}" class="form-control" readonly
                                                        required>
                                                </div>
                                                @if ($errors->first('item_code'))
                                                    <div class="text-danger">
                                                        {{ $errors->first('item_code') }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Item</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" name="item" id="check_item"
                                                        class="form-control" value="{{ $data->item }}" required>
                                                </div>
                                                @if ($errors->first('item'))
                                                    <div class="text-danger">
                                                        {{ $errors->first('item') }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Open Qty</label>
                                                <div class="input-group mb-3">
                                                    <input type="number" name="open_qty" id="check_open_qty"
                                                        class="form-control" value="{{ $data->open_qty }}"
                                                        min="0">
                                                </div>
                                                @if ($errors->first('open_qty'))
                                                    <div class="text-danger">
                                                        {{ $errors->first('open_qty') }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Total Qty</label>
                                                <div class="input-group mb-3">
                                                    <input type="number" name="qty" id="check_total_qty"
                                                        class="form-control" value="{{ $data->qty }}" min="0">
                                                </div>
                                                @if ($errors->first('qty'))
                                                    <div class="text-danger">
                                                        {{ $errors->first('qty') }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group" id="">
                                                <label>Status</label>
                                                <input type="checkbox" class="form-control" id="status"
                                                    name="status" value="Active"
                                                    @if ($data->status == 'Active') checked @endif
                                                    style="margin-left:-47px">
                                            </div>
                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label>Inventory Flag</label>
                                                <input type="checkbox" class="form-control" id="inventoryFlag"
                                                    name="inventory_flag" value="Y"
                                                    @if ($data->inventory_flag == 'Y') checked @endif
                                                    style="margin-left:-47px">
                                            </div>
                                        </div>

                                    </div> <!-- Row -->

                                    <button id="submitBtn" type="submit" class="btn btn-success mr-2">Update</button>
                                    <a href="{{ route('items-list') }}" class="btn btn-success mr-2">back</a>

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
        document.getElementById('inventoryFlag').addEventListener('change', function() {
            this.value = this.checked ? 'Y' : 'N';
            // alert(this.value);
        });
        document.addEventListener("DOMContentLoaded", function() {
            var alertElement = document.getElementById('success-alert');

            if (alertElement) {
                setTimeout(function() {
                    $(alertElement).slideUp();
                }, 2000);
            }
        });

        document.addEventListener('DOMContentLoaded', (event) => {
            var openQtyInput = document.getElementById('check_open_qty');
            if (openQtyInput.value > 0) {
                openQtyInput.readOnly = true;
            }
        });
    </script>

@endsection
{{-- @section('script')
<script>
    //Get Company title by code and check duplicate
    $("#check_company_code").change(function (e) {
     e.preventDefault();
     $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        var company_code = $(this).val();
        var head_of_taxation_code = $('#check_head_of_taxation_code').val();
        var head_of_taxation = $('#check_head_of_taxation').val();
        $.ajax({
            url: "{{url('/acc/head_of_taxation/get-companytitlebyid')}}",
            method: "POST",
            data: {
                'company_code':company_code,
                'head_of_taxation_code':head_of_taxation_code,
                'head_of_taxation':head_of_taxation,
            },
            success: function (data) {
                $('#company_title').val(data.response.company_title);

                if(data.response.duplicate_error==1) {
                    $('#duplicate_error').show();
                    $('#submitBtn').attr('disabled',true);
                }else{
                    $('#duplicate_error').hide();
                    $('#submitBtn').attr('disabled',false);
                }
            }
        });
    })


    $('#check_head_of_taxation_code').keyup(function (e) {
        checkduplicatedata();
    });

    $('#check_head_of_taxation').keyup(function (e) {
        checkduplicatedata();
    });

    function checkduplicatedata() {

             $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        var company_code = $('#check_company_code').val();
        var head_of_taxation_code = $('#check_head_of_taxation_code').val();
        var head_of_taxation = $('#check_head_of_taxation').val();
        $.ajax({
            url: "{{url('/acc/head_of_taxation/check-head_of_taxationdata')}}",
            method: "POST",
            data: {
                'company_code':company_code,
                'head_of_taxation_code':head_of_taxation_code,
                'head_of_taxation':head_of_taxation,
            },
            success: function (data) {
                if(data.response.duplicate_error==1) {
                    $('#duplicate_error').show();
                    $('#submitBtn').attr('disabled',true);
                }else{
                    $('#duplicate_error').hide();
                    $('#submitBtn').attr('disabled',false);
                }
            }
        });
    }

    $(".alert-success").delay(2000).slideUp(300);
</script>
@endsection --}}
