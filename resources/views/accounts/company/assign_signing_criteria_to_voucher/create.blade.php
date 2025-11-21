@extends('layout.finance_main')
@section('title', 'Assign Signing Criteria To Voucher/Document')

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
            <h4 class="text-themecolor">Create Measurement Of Unit Code</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('authorizationforvouchersigning-list') }}">Measurement Of Unit Code Listing</a></li>
                    <li class="breadcrumb-item active">Create Measurement Of Unit Code</li>
                </ol>
            </div>
        </div>
    </div> --}}

    <div class="row row mt-lg-n3">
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
                                        <h4>Finance Management System</h4>
                                        <h4>Hamdard University</h4>
                                        <h4>Assign Signing Criteria To Voucher / Document</h4>
                                    </div>
                                </div>

                                <div class="form-btn">
                                    <ul class="d-flex justify-content-end">
                                        <li id="" class="btn mr-2 btn-primary"><a
                                                href="{{ route('assignsigningcriteriatovoucher-list') }}">View All</a></li>
                                        {{-- <li id="submitBtn" class="btn mr-2 btn-primary"><a href="#">Update</a></li> --}}
                                    </ul>
                                </div>

                                <div class="alert alert-danger" role="alert" id="duplicate_error" style="display: none;">
                                    Duplicate Data!
                                </div>

                                <form class="form-box form pt-3" action="{{ route('assignsigningcriteriatovoucher-store') }}" method="POST"
                                    enctype="multipart/form-data">
                                    @csrf

                                    <div class="row mb-xl-n3">

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Company Code</label>
                                            </div>
                                        </div>
                                        @php
                                        $company_list=DB::table('acc_companies')->get();
                                    @endphp
                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <select name="assign_company" id="check_company_code"
                                                    class="form-control select2" required>
                                                    <option value="" disabled selected>Select</option>
                                                    @foreach ($company_list as $item)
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
                                                <label>Company Title</label>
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
                                                <label>Select Voucher / Document</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <select name="voucher_code" id="check_voucher_code"
                                                    class="form-control select2" required>
                                                    <option value="" disabled selected>Select</option>
                                                </select>
                                            </div>

                                            @if ($errors->first('voucher_code'))
                                                <div class="text-danger">
                                                    {{ $errors->first('voucher_code') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Voucher / Document Title</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" readonly
                                                        id="v_title" placeholder="Voucher / Document Title"
                                                        style="border: 2px solid #000000 !important;">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mb-xl-n3">

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Select Signing Criteria</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <select name="signing_criteria_code" id="check_signing_criteria_code"
                                                    class="form-control select2" required>
                                                    <option value="" disabled selected>Select</option>
                                                </select>
                                            </div>

                                            @if ($errors->first('signing_criteria_code'))
                                                <div class="text-danger">
                                                    {{ $errors->first('signing_criteria_code') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Signing Criteria Title</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" readonly
                                                        id="sc_title" placeholder="Signing Criteria Title"
                                                        style="border: 2px solid #000000 !important;">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mb-xl-n3">

                                        <div class="col-md-2">
                                            <div class="form-group mt-2">
                                                <label>Set Signing Step</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="input-group mb-3">
                                                    <input type="number" minlength="1" min="1" class="form-control" name="signing_step"
                                                        id="check_signing_step" placeholder="Signing Step" required>
                                    
                                                </div>
                                            </div>
                                            @if ($errors->first('signing_step'))
                                                <div class="text-danger">
                                                    {{ $errors->first('signing_step') }}
                                                </div>
                                            @endif
                                        </div>

                                    

                                    </div>

                                    <div class="submit-btn d-flex justify-content-between">
                                        <button id="submitBtn" type="submit" class="btn btn-success mr-2">Save</button>
                                        {{-- <button id="submitBtn" class="btn btn-success mr-2">
                                            <a style="color: #fff;" href="{{ route('bank.list') }}">Listing</a>
                                        </button> --}}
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
                                                <th>Company Code</th>
                                                <th>Voucher/Document</th>
                                                <th>Signing Criteria</th>
                                                <th>Signing Step</th>
                                                <th>Created at</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                            @foreach ($data_acc as $key => $row)
                                                <tr>
                                                    <td>{{ ++$key }}</td>
                                                    <td>{{ $row->assign_company }}</td>
                                                    <td>{{ $row->voucher_code }} ({{$row->voucher_name}})</td>
                                                    <td>{{ $row->signing_criteria_code }} ({{$row->signing_criteria}})</td>
                                                    <td>{{ $row->signing_step }}</td>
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
    <script>
        //Get Company title by code and check duplicate
   
        $("#check_company_code").change(function (e) { 
         e.preventDefault();
         $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var company_code = $('#check_company_code').val();
            var voucher_code = $('#check_voucher_code').val();
            var signing_criteria_code = $('#check_signing_criteria_code').val();
            var signing_step = $('#check_signing_step').val();
            $.ajax({
                url: "{{url('/acc/assignsigningcriteriatovoucher/get-companytitlebyid')}}",
                method: "POST",
                data: {
                    'company_code':company_code,
                    'voucher_code':voucher_code,
                    'signing_criteria_code':signing_criteria_code,
                    'signing_step':signing_step,
                },
                success: function (data) {
                $('#company_title').val(data.response.company_title);
                $('#v_title').val('');
                $('#sc_title').val('');
                $("#check_voucher_code").html(data.response.voucher_dropdown);
                $("#check_signing_criteria_code").html(data.response.signing_criteria_dropdown);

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

        $("#check_voucher_code").change(function (e) { 
         e.preventDefault();
         $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var company_code = $('#check_company_code').val();
            var voucher_code = $('#check_voucher_code').val();
            var signing_criteria_code = $('#check_signing_criteria_code').val();
            var signing_step = $('#check_signing_step').val();
            $.ajax({
                url: "{{url('/acc/assignsigningcriteriatovoucher/get-vttitlebyid')}}",
                method: "POST",
                data: {
                    'company_code':company_code,
                    'voucher_code':voucher_code,
                    'signing_criteria_code':signing_criteria_code,
                    'signing_step':signing_step,
                },
                success: function (data) {
                    $('#v_title').val(data.response.voucher_title);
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


        //Get Head of Item title by id and check duplicate
        $("#check_signing_criteria_code").change(function (e) { 
         e.preventDefault();
         $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var company_code = $('#check_company_code').val();
            var voucher_code = $('#check_voucher_code').val();
            var signing_criteria_code = $('#check_signing_criteria_code').val();
            var signing_step = $('#check_signing_step').val();
            $.ajax({
                url: "{{url('/acc/assignsigningcriteriatovoucher/get-signingcriteriatitlebyid')}}",
                method: "POST",
                data: {
                    'company_code':company_code,
                    'voucher_code':voucher_code,
                    'signing_criteria_code':signing_criteria_code,
                    'signing_step':signing_step,
                },
                success: function (data) {
                $('#sc_title').val(data.response.signing_criteria_title);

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


    $("#check_signing_step").on("keyup",function (){
        checkduplicatedata();
    })


    function checkduplicatedata(){
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
            var company_code = $('#check_company_code').val();
            var voucher_code = $('#check_voucher_code').val();
            var signing_criteria_code = $('#check_signing_criteria_code').val();
            var signing_step = $('#check_signing_step').val();
        $.ajax({
            url: "{{url('/acc/assignsigningcriteriatovoucher/check-duplicate-data')}}",
            method: "POST",
            data: {
                    'company_code':company_code,
                    'voucher_code':voucher_code,
                    'signing_criteria_code':signing_criteria_code,
                    'signing_step':signing_step,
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
@endsection