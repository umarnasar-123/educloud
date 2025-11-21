@extends('layout.finance_main')
@section('title', 'EDIT TAX SECTION')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Edit Tax Section</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active"><a href="{{ route('taxsection-list') }}">List</a></li>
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
                                    action="{{ route('taxsection-update') }}">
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
                                                <label>Select Head Of Taxation</label>
                                                <div class="input-group mb-3">
                                                    @php
                                                        $headoftaxation_list = DB::table('acc_head_of_taxation')
                                                            ->where('assign_company', $data->assign_company)
                                                            ->where('status', 'Active')
                                                            ->get();
                                                    @endphp
                                                    <select name="head_of_taxation_code" id="check_head_of_taxation_code"
                                                        class="form-control select2" required>
                                                        <option value="" disabled selected>Select Head Of Taxation</option>
                                                        @foreach ($headoftaxation_list as $item)
                                                            <option value="{{ $item->head_of_taxation_code }}"
                                                                @if ($data->head_of_taxation_code == $item->head_of_taxation_code) selected @endif>
                                                                {{ $item->head_of_taxation_code . ' (' . $item->head_of_taxation . ')' }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                @if ($errors->first('head_of_taxation_code'))
                                                    <div class="text-danger">
                                                        {{ $errors->first('head_of_taxation_code') }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Head Of Taxation Title</label>
                                                <div class="input-group mb-3">
                                                    @php
                                                        $get_headoftaxation_title = DB::select("select * from acc_head_of_taxation where head_of_taxation_code='" .$data->head_of_taxation_code ."'",);
                                                        if ($get_headoftaxation_title) {
                                                            $headoftaxation_title =
                                                                $get_headoftaxation_title[0]->head_of_taxation;
                                                        } else {
                                                            $headoftaxation_title = '';
                                                        }
                                                    @endphp
                                                    <input type="text" id="report_head_title_show" class="form-control"
                                                        value="{{ $headoftaxation_title }}" disabled>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Select Type Of Taxation</label>
                                                <div class="input-group mb-3">
                                                    @php
                                                        $typeoftaxation_list = DB::table('acc_type_of_taxation')
                                                            ->where('assign_company', $data->assign_company)
                                                            ->where('status', 'Active')
                                                            ->get();
                                                    @endphp
                                                    <select name="type_of_taxation_code" id="check_type_of_taxation_code"
                                                        class="form-control select2" required>
                                                        <option value="" disabled selected>Select Type Of Taxation</option>
                                                        @foreach ($typeoftaxation_list as $item)
                                                            <option value="{{ $item->type_of_taxation_code }}"
                                                                @if ($data->type_of_taxation_code == $item->type_of_taxation_code) selected @endif>
                                                                {{ $item->type_of_taxation_code . ' (' . $item->type_of_taxation . ')' }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                @if ($errors->first('type_of_taxation_code'))
                                                    <div class="text-danger">
                                                        {{ $errors->first('type_of_taxation_code') }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Type Of Taxation Title</label>
                                                <div class="input-group mb-3">
                                                    @php
                                                        $get_typeoftaxation_title = DB::select("select * from acc_type_of_taxation where type_of_taxation_code='" .$data->type_of_taxation_code ."'",);
                                                        if ($get_typeoftaxation_title) {
                                                            $typeoftaxation_title =
                                                                $get_typeoftaxation_title[0]->type_of_taxation;
                                                        } else {
                                                            $typeoftaxation_title = '';
                                                        }
                                                    @endphp
                                                    <input type="text" id="report_head_title_show" class="form-control"
                                                        value="{{ $typeoftaxation_title }}" disabled>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Select Head Of Tax Section</label>
                                                <div class="input-group mb-3">
                                                    @php
                                                        $headoftaxsection_list = DB::table('acc_head_of_tax_section')
                                                            ->where('assign_company', $data->assign_company)
                                                            ->where('status', 'Active')
                                                            ->get();
                                                    @endphp
                                                    <select name="head_of_tax_section_code" id="check_head_of_tax_section_code"
                                                        class="form-control select2" required>
                                                        <option value="" disabled selected>Select Head Of Tax Section</option>
                                                        @foreach ($headoftaxsection_list as $item)
                                                            <option value="{{ $item->head_of_tax_section_code }}"
                                                                @if ($data->head_of_tax_section_code == $item->head_of_tax_section_code) selected @endif>
                                                                {{ $item->head_of_tax_section_code . ' (' . $item->head_of_tax_section . ')' }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                @if ($errors->first('head_of_tax_section_code'))
                                                    <div class="text-danger">
                                                        {{ $errors->first('head_of_tax_section_code') }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Head Of Tax Section Title</label>
                                                <div class="input-group mb-3">
                                                    @php
                                                        $get_headoftaxsection_title = DB::select("select * from acc_head_of_tax_section where head_of_tax_section_code='" .$data->head_of_tax_section_code ."'",);
                                                        if ($get_headoftaxsection_title) {
                                                            $headoftaxsection_title =
                                                                $get_headoftaxsection_title[0]->head_of_tax_section;
                                                        } else {
                                                            $headoftaxsection_title = '';
                                                        }
                                                    @endphp
                                                    <input type="text" id="report_head_title_show" class="form-control"
                                                        value="{{ $headoftaxsection_title }}" disabled>
                                                </div>
                                            </div>
                                        </div>



                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Define Tax Section Code</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" name="tax_section_code"
                                                        id="check_tax_section_code"
                                                        value="{{ $data->tax_section_code }}" class="form-control"
                                                        disabled required>
                                                </div>
                                                @if ($errors->first('tax_section_code'))
                                                    <div class="text-danger">
                                                        {{ $errors->first('tax_section_code') }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Define Tax Section</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" name="tax_section"
                                                        id="check_tax_section" class="form-control"
                                                        value="{{ $data->tax_section }}" required>
                                                </div>
                                                @if ($errors->first('tax_section'))
                                                    <div class="text-danger">
                                                        {{ $errors->first('tax_section') }}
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
<script>

 // Wait for the DOM to be fully loaded
 document.addEventListener("DOMContentLoaded", function() {
        // Get the alert element
        var alertElement = document.getElementById('success-alert');

        // Show the alert for 2 seconds
        if (alertElement) {
            setTimeout(function() {
                // Slide up the alert after 2 seconds
                $(alertElement).slideUp();
            }, 2000);
        }
    });

</script>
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
