@extends('layout.finance_main')
@section('title', 'Create Budget Account Type')
@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Create Budget Account Type</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active"><a href="{{route('budgetaccounttype-list')}}">Budget Account Type List</a></li>
                    <li class="breadcrumb-item">Create Budget Account Type</li>

                </ol>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">

            @if (session()->has('success'))
                <div class="alert alert-success d-flex align-items-center" role="alert">
                    <svg class="bi flex-shrink-0 me-2" style="width: 30px; height: 19px;" role="img"
                        aria-label="Success:">
                        <use xlink:href="#check-circle-fill" />
                    </svg>
                    {{ session()->get('success') }}
                </div>
            @endif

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
                                    action="{{ route('budgetaccounttype-store') }}">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <div class="form-floating mb-3">
                                                    <label for="floatingSelect">Select Company :</label>
                                                    @php
                                                        $company_list = DB::table('acc_companies')->get();
                                                    @endphp
                                                    <select name="assign_company" id="check_company_code"
                                                        class=" form-control select2"
                                                        aria-label="Floating label select example" required>
                                                        <option value="" disabled selected>Select Company</option>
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
                                                <div class="form-floating mb-3">
                                                    <label for="floatingSelect">Select Head Of Budget Account :</label>
                                                    <select name="head_budget_acc_code" id="check_head_budget_acc"
                                                        class="form-control select2"
                                                        aria-label="Floating label select example" required>
                                                        <option value="" disabled selected>Select</option>
                                                    </select>
                                                </div>
                                                @if ($errors->first('head_budget_acc_code'))
                                                    <div class="text-danger">
                                                        {{ $errors->first('head_budget_acc_code') }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Head Of Budget Account Title</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" id="head_budget_acc_title" class="form-control"
                                                        disabled>
                                                </div>
                                            </div>
                                            
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Define Budget Account Type Code</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" id="check_budget_acc_type_code"
                                                        name="budget_acc_type_code" class="form-control" required>
                                                </div>
                                                @if ($errors->first('budget_acc_type_code'))
                                                        <div class="text-danger">
                                                            {{ $errors->first('budget_acc_type_code') }}
                                                        </div>
                                                    @endif
                                            </div>
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Define Budget Account Type</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" id="check_budget_acc_type"
                                                        name="budget_acc_type" class="form-control" required>
                                                </div>
                                                @if ($errors->first('budget_acc_type'))
                                                        <div class="text-danger">
                                                            {{ $errors->first('budget_acc_type') }}
                                                        </div>
                                                    @endif
                                            </div>
                                        </div>

                                    </div> <!-- Row -->

                                    <button id="submitBtn" type="submit" class="btn btn-success mr-2">Submit</button>
                                </form>
                            </div>
                            <div class="table-responsive m-t-40">

                                <table id="example"
                                    class="display nowrap table table-hover table-striped table-bordered" cellspacing="0"
                                    width="100%">
                                    <thead>
                                        <tr>
                                            <th>Sno</th>
                                            <th>Assign Company</th>
                                            <th>Head Of Budget Account Code</th>
                                            <th>Budget Account Type Code</th>
                                            <th>Budget Account Type</th>
                                            <th>Created at</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                        @foreach ($data_acc as $key => $row)
                                            <tr>
                                                <td>{{ ++$key }}</td>
                                                <td>{{ $row->assign_company }}</td>
                                                <td>{{ $row->head_budget_acc_code }} ({{ $row->head_budget_acc }})</td>
                                                <td>{{ $row->budget_acc_type_code }}</td>
                                                <td>{{ $row->budget_acc_type }}</td>
                                                <td>{{ $row->created_at }}</td>
                                                <td>{{ $row->status }}</td>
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
@endsection

@section('script')
    <script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.5/js/dataTables.bootstrap5.min.js"></script>
    <script>
        new DataTable('#example');
    </script>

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
        var head_budget_acc = $('#check_head_budget_acc').val();
        var budget_acc_type_code = $('#check_budget_acc_type_code').val();
        var budget_acc_type = $('#check_budget_acc_type').val();
        $.ajax({
            url: "{{url('/acc/budgetaccounttype/get-companytitlebyid')}}",
            method: "POST",
            data: {
                'head_budget_acc':head_budget_acc,
                'company_code':company_code,
                'budget_acc_type_code':budget_acc_type_code,
                'budget_acc_type':budget_acc_type
            },
            success: function (data) {
                $('#company_title').val(data.response.company_title);
                $("#check_head_budget_acc").html(data.response.head_of_budget_acc_dropdown);
                $('#head_budget_acc_title').val('');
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

    //Get Account title by id and check duplicate
    $("#check_head_budget_acc").change(function (e) {
     e.preventDefault();
     $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        var head_budget_acc = $(this).val();
        var company_code = $('#check_company_code').val();
        var budget_acc_type_code = $('#check_budget_acc_type_code').val();
        var budget_acc_type = $('#check_budget_acc_type').val();
        $.ajax({
            url: "{{url('/acc/budgetaccounttype/get-accounttitlebyid')}}",
            method: "POST",
            data: {
                'head_budget_acc':head_budget_acc,
                'company_code':company_code,
                'budget_acc_type_code':budget_acc_type_code,
                'budget_acc_type':budget_acc_type,
            },
            success: function (data) {
                $('#head_budget_acc_title').val(data.response.head_budget_acc_title);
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

    $('#check_budget_acc_type_code').keyup(function (e) {
        checkduplicatedata();
    });

    $('#check_budget_acc_type').keyup(function (e) {
        checkduplicatedata();
    });

    function checkduplicatedata() {

             $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        var head_budget_acc = $('#check_head_budget_acc').val();
        var company_code = $('#check_company_code').val();
        var budget_acc_type_code = $('#check_budget_acc_type_code').val();
        var budget_acc_type = $('#check_budget_acc_type').val();
        $.ajax({
            url: "{{url('/acc/budgetaccounttype/check-duplicatedata')}}",
            method: "POST",
            data: {
                'head_budget_acc':head_budget_acc,
                'company_code':company_code,
                'budget_acc_type_code':budget_acc_type_code,
                'budget_acc_type':budget_acc_type,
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
