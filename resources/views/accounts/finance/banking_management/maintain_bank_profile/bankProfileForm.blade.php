@extends('layout.finance_main')
@section('title', 'Create Maintain Bank Profile')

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
            <h4 class="text-themecolor">Create Maintain Bank Profile</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('bankProfile.list') }}">Bank Maintain Bank Profile</a></li>
                    <li class="breadcrumb-item active">Create Maintain Bank Profile</li>
                </ol>
            </div>
        </div>
    </div> --}}

    <div class="row row mt-lg-n5">
        <div class="col-md-12">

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
                                                href="{{ route('bankProfile.list') }}">View
                                                All</a></li>
                                    </ul>
                                </div>

                                <div class="alert alert-danger" role="alert" id="duplicate_error" style="display: none;">
                                    Duplicate Data!
                                </div>

                                <form class="form-box form pt-3" action="{{ route('bankProfile.submit') }}" method="POST"
                                    enctype="multipart/form-data">
                                    @CSRF

                                    <div class="row mb-xl-n3">

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Bank Profile ID</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                {{-- <select name="assign_bank" id=""
                                                    class="form-control select2" required>
                                                    <option value="" disabled selected>Select</option>
                                                    @foreach ($banks as $item)
                                                        <option value="{{ $item->bank_code }}">
                                                            {{ $item->bank_code . ' (' . $item->bank_title . ')' }}
                                                        </option>
                                                    @endforeach
                                                </select> --}}
                                                <input type="text" class="form-control" name="assign_bank"
                                                    id="check_assign_bank" placeholder="Bank Profile ID">
                                            </div>

                                            @if ($errors->first('assign_bank'))
                                                <div class="text-danger">
                                                    {{ $errors->first('assign_bank') }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="row mb-xl-n3">

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Company Code</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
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

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Company Name</label>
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
                                                <label>Bank Branch Code</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <select name="assign_bank_branch" id="check_assign_bank_branch"
                                                    class="form-control select2" required>
                                                    <option value="" disabled selected>Select</option>
                                                </select>
                                            </div>

                                            @if ($errors->first('assign_bank_branch'))
                                                <div class="text-danger">
                                                    {{ $errors->first('assign_bank_branch') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Bank Branch Name</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" readonly
                                                        id="bank_branch_title" name="bank_branch_title"
                                                        placeholder="Bank Branch Name"
                                                        style="border: 2px solid #000000 !important;">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mb-xl-n3">

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Country Code</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <select name="assign_country" id="check_country_code"
                                                    class="form-control select2" required>
                                                    <option value="" disabled selected>Select</option>
                                                </select>
                                            </div>

                                            @if ($errors->first('assign_country'))
                                                <div class="text-danger">
                                                    {{ $errors->first('assign_country') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Country Code Name</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" readonly
                                                        id="country_title" placeholder="Country Code Name"
                                                        placeholder="Country Code Name"
                                                        style="border: 2px solid #000000 !important;">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mb-xl-n3">

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Province / Sate Code</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <select name="assign_state" id="check_state_code"
                                                    class="form-control select2" required>
                                                    <option value="" disabled selected>Select</option>
                                                </select>
                                            </div>

                                            @if ($errors->first('assign_state'))
                                                <div class="text-danger">
                                                    {{ $errors->first('assign_state') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Province / Sate Name</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" readonly id="state_title"
                                                        placeholder="Province / Sate Name"
                                                        style="border: 2px solid #000000 !important;">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mb-xl-n3">

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>City Code List</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <select name="assign_city" id="check_city_code"
                                                    class="form-control select2" required>
                                                    <option value="" disabled selected>Select</option>
                                                </select>
                                            </div>

                                            @if ($errors->first('assign_city'))
                                                <div class="text-danger">
                                                    {{ $errors->first('assign_city') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>City Code Name</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" readonly id="city_title"
                                                        name="city_title" placeholder="City Code Name"
                                                        style="border: 2px solid #000000 !important;">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mb-xl-n3">

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Bank NTN No.</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="bank_ntn_no"
                                                        id="check_bank_ntn_no" placeholder="Bank NTN No.">
                                                </div>
                                            </div>
                                            @if ($errors->first('bank_ntn_no'))
                                                <div class="text-danger">
                                                    {{ $errors->first('bank_ntn_no') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>SRB Registration No.</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="srb_no"
                                                        id="check_srb_no" placeholder="SRB Registration No.">
                                                </div>
                                            </div>
                                            @if ($errors->first('srb_no'))
                                                <div class="text-danger">
                                                    {{ $errors->first('srb_no') }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="row mb-xl-n3">

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>GST No.</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="gst_no"
                                                        id="check_gst_no" placeholder="GST No.">
                                                </div>
                                            </div>
                                            @if ($errors->first('gst_no'))
                                                <div class="text-danger">
                                                    {{ $errors->first('gst_no') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>WBOC No.</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="wboc_no"
                                                        id="check_wboc_no" placeholder="WBOC No.">
                                                </div>
                                            </div>
                                            @if ($errors->first('wboc_no'))
                                                <div class="text-danger">
                                                    {{ $errors->first('wboc_no') }}
                                                </div>
                                            @endif
                                        </div>

                                    </div>

                                    <div class="row mb-xl-n3">

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Mobile No.</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="mobile_no"
                                                        id="check_mobile_no" placeholder="Mobile No.">
                                                </div>
                                            </div>
                                            @if ($errors->first('mobile_no'))
                                                <div class="text-danger">
                                                    {{ $errors->first('mobile_no') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Branch Phone No.</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="branch_phone"
                                                        id="check_branch_phone" placeholder="Branch Phone No.">
                                                </div>
                                            </div>
                                            @if ($errors->first('branch_phone'))
                                                <div class="text-danger">
                                                    {{ $errors->first('branch_phone') }}
                                                </div>
                                            @endif
                                        </div>

                                    </div>

                                    <div class="row mb-xl-n3">

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Head Office Phone</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="head_office_phone"
                                                        id="check_head_office_phone" placeholder="Head Office Phone">
                                                </div>
                                            </div>
                                            @if ($errors->first('head_office_phone'))
                                                <div class="text-danger">
                                                    {{ $errors->first('head_office_phone') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Fax No.</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="fax_no"
                                                        id="check_fax_no" placeholder="Fax No.">
                                                </div>
                                            </div>
                                            @if ($errors->first('fax_no'))
                                                <div class="text-danger">
                                                    {{ $errors->first('fax_no') }}
                                                </div>
                                            @endif
                                        </div>

                                    </div>

                                    <div class="row mb-xl-n3">

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Branch Address</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="branch_address"
                                                        id="check_branch_address" placeholder="Branch Address">
                                                </div>
                                            </div>
                                            @if ($errors->first('branch_address'))
                                                <div class="text-danger">
                                                    {{-- {{ $errors->first('head_office_address') }} --}}
                                                    {{ $errors->first('branch_address') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Head Office Email</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="head_office_email"
                                                        id="check_head_office_email" placeholder="Head Office Email">
                                                </div>
                                            </div>
                                            @if ($errors->first('head_office_email'))
                                                <div class="text-danger">
                                                    {{ $errors->first('head_office_email') }}
                                                </div>
                                            @endif
                                        </div>

                                    </div>

                                    <button id="submitBtn" type="submit" class="btn btn-success mr-2">Save</button>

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
                                                <th>Bank ID</th>
                                                {{-- <th>Bank Title</th> --}}
                                                <th>Company</th>
                                                <th>Bank Branches</th>
                                                <th>Country</th>
                                                <th>Province / State</th>
                                                <th>City</th>
                                                <th>Branch Address</th>
                                                <th>Bank BTN</th>
                                                <th>GST No</th>
                                                <th>SRB Registration</th>
                                                <th>WBOC No</th>
                                                <th>Mobile No</th>
                                                <th>Head Office Phone</th>
                                                <th>Head Office Email</th>
                                                <th>Branch Phone</th>
                                                <th>Status</th>
                                                <th>Created At</th>
                                                {{-- <th>Action</th> --}}
                                            </tr>
                                        </thead>
                                        <tbody>

                                            @foreach ($data_list as $key => $row)
                                                <tr>
                                                    <td>{{ ++$key }}</td>
                                                    <td>{{ $row->assign_bank }}</td>
                                                    {{-- <td>{{ $row->bank_title }}</td> --}}
                                                    <td>{{ $row->assign_company }}</td>
                                                    <td>{{ $row->assign_bank_branch }} </td>
                                                    <td>{{ $row->assign_country }}</td>
                                                    <td>{{ $row->assign_state }}</td>
                                                    <td>{{ $row->assign_city }}</td>
                                                    <td>{{ $row->branch_address }}</td>
                                                    <td>{{ $row->bank_ntn_no }}</td>
                                                    <td>{{ $row->gst_no }}</td>
                                                    <td>{{ $row->srb_no }}</td>
                                                    <td>{{ $row->wboc_no }}</td>
                                                    <td>{{ $row->mobile_no }}</td>
                                                    <td>{{ $row->head_office_phone }}</td>
                                                    <td>{{ $row->head_office_email }}</td>
                                                    <td>{{ $row->branch_phone }}</td>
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



        $('#check_assign_bank_branch').prop('disabled', true);
        $('#bank_branch_title').prop('disabled', true);

        $('#check_country_code').prop('disabled', true);
        $('#country_title').prop('disabled', true);

        $('#check_state_code').prop('disabled', true);
        $('#state_title').prop('disabled', true);

        $('#check_city_code').prop('disabled', true);
        $('#city_title').prop('disabled', true);




        $("#check_company_code").change(function(e) {

            e.preventDefault();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var assign_bank = $('#check_assign_bank').val();
            // var bank_title = $('#check_bank_title').val();
            var assign_company = $('#check_company_code').val();
            var assign_bank_branch = $('#check_assign_bank_branch').val();
            var assign_country = $('#check_country_code').val();
            var assign_state = $('#check_state_code').val();
            var assign_city = $('#check_city_code').val();
            var bank_ntn_no = $('#check_bank_ntn_no').val();
            var srb_no = $('#check_srb_no').val();
            var gst_no = $('#check_gst_no').val();
            var wboc_no = $('#check_wboc_no').val();
            var fax_no = $('#check_fax_no').val();
            var mobile_no = $('#check_mobile_no').val();
            var head_office_phone = $('#check_head_office_phone').val();
            var head_office_email = $('#check_head_office_email').val();
            var branch_phone = $('#check_branch_phone').val();
            var branch_address = $('#check_branch_address').val();

            $.ajax({
                url: "{{ url('/acc/banks/bank-profile/get-companytitlebyid') }}",
                method: "POST",
                data: {
                    'assign_bank': assign_bank,
                    // 'bank_title': bank_title,
                    'assign_company': assign_company,
                    'assign_bank_branch': assign_bank_branch,
                    'assign_country': assign_country,
                    'assign_state': assign_state,
                    'assign_city': assign_city,
                    'bank_ntn_no': bank_ntn_no,
                    'srb_no': srb_no,
                    'gst_no': gst_no,
                    'wboc_no': wboc_no,
                    'fax_no': fax_no,
                    'mobile_no': mobile_no,
                    'head_office_phone': head_office_phone,
                    'head_office_email': head_office_email,
                    'branch_phone': branch_phone,
                    'branch_address': branch_address,
                },

                success: function(data) {
                    $('#company_title').val(data.response.company_title);

                    $('#check_assign_bank_branch').prop('disabled', false);
                    $('#bank_branch_title').empty();

                    // $('#check_assign_bank').html(data.response.banks_dropdown);
                    $('#check_assign_bank_branch').html(data.response.bankbranches_dropdown);
                    $('#check_country_code').html(data.response.country_dropdown);
                    $('#check_state_code').html(data.response.state_dropdown);
                    $('#check_city_code').html(data.response.city_dropdown);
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


        $("#check_assign_bank_branch").change(function(e) {

            e.preventDefault();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var assign_bank = $('#check_assign_bank').val();
            // var bank_title = $('#check_bank_title').val();
            var assign_company = $('#check_company_code').val();
            var assign_bank_branch = $('#check_assign_bank_branch').val();
            var assign_country = $('#check_country_code').val();
            var assign_state = $('#check_state_code').val();
            var assign_city = $('#check_city_code').val();
            var bank_ntn_no = $('#check_bank_ntn_no').val();
            var srb_no = $('#check_srb_no').val();
            var gst_no = $('#check_gst_no').val();
            var wboc_no = $('#check_wboc_no').val();
            var fax_no = $('#check_fax_no').val();
            var mobile_no = $('#check_mobile_no').val();
            var head_office_phone = $('#check_head_office_phone').val();
            var head_office_email = $('#check_head_office_email').val();
            var branch_phone = $('#check_branch_phone').val();
            var branch_address = $('#check_branch_address').val();

            $.ajax({
                url: "{{ url('/acc/banks/bank-profile/get-bankbranchtitlebyid') }}",
                method: "POST",
                data: {
                    'assign_bank': assign_bank,
                    // 'bank_title': bank_title,
                    'assign_company': assign_company,
                    'assign_bank_branch': assign_bank_branch,
                    'assign_country': assign_country,
                    'assign_state': assign_state,
                    'assign_city': assign_city,
                    'bank_ntn_no': bank_ntn_no,
                    'srb_no': srb_no,
                    'gst_no': gst_no,
                    'wboc_no': wboc_no,
                    'fax_no': fax_no,
                    'mobile_no': mobile_no,
                    'head_office_phone': head_office_phone,
                    'head_office_email': head_office_email,
                    'branch_phone': branch_phone,
                    'branch_address': branch_address,
                },

                success: function(data) {
                    $('#bank_branch_title').val(data.response.bank_branch_title);

                    $('#check_country_code').prop('disabled', false);
                    $('#country_title').empty();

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

        $("#check_country_code").change(function(e) {

            e.preventDefault();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var assign_bank = $('#check_assign_bank').val();
            // var bank_title = $('#check_bank_title').val();
            var assign_company = $('#check_company_code').val();
            var assign_bank_branch = $('#check_assign_bank_branch').val();
            var assign_country = $('#check_country_code').val();
            var assign_state = $('#check_state_code').val();
            var assign_city = $('#check_city_code').val();
            var bank_ntn_no = $('#check_bank_ntn_no').val();
            var srb_no = $('#check_srb_no').val();
            var gst_no = $('#check_gst_no').val();
            var wboc_no = $('#check_wboc_no').val();
            var fax_no = $('#check_fax_no').val();
            var mobile_no = $('#check_mobile_no').val();
            var head_office_phone = $('#check_head_office_phone').val();
            var head_office_email = $('#check_head_office_email').val();
            var branch_phone = $('#check_branch_phone').val();
            var branch_address = $('#check_branch_address').val();

            $.ajax({
                url: "{{ url('/acc/banks/bank-profile/get-countrytitlebyid') }}",
                method: "POST",
                data: {
                    'assign_bank': assign_bank,
                    // 'bank_title': bank_title,
                    'assign_company': assign_company,
                    'assign_bank_branch': assign_bank_branch,
                    'assign_country': assign_country,
                    'assign_state': assign_state,
                    'assign_city': assign_city,
                    'bank_ntn_no': bank_ntn_no,
                    'srb_no': srb_no,
                    'gst_no': gst_no,
                    'wboc_no': wboc_no,
                    'fax_no': fax_no,
                    'mobile_no': mobile_no,
                    'head_office_phone': head_office_phone,
                    'head_office_email': head_office_email,
                    'branch_phone': branch_phone,
                    'branch_address': branch_address,
                },

                success: function(data) {
                    $('#country_title').val(data.response.country_title);

                    $('#check_state_code').prop('disabled', false);
                    $('#state_title').empty();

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


        $("#check_state_code").change(function(e) {

            e.preventDefault();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var assign_bank = $('#check_assign_bank').val();
            // var bank_title = $('#check_bank_title').val();
            var assign_company = $('#check_company_code').val();
            var assign_bank_branch = $('#check_assign_bank_branch').val();
            var assign_country = $('#check_country_code').val();
            var assign_state = $('#check_state_code').val();
            var assign_city = $('#check_city_code').val();
            var bank_ntn_no = $('#check_bank_ntn_no').val();
            var srb_no = $('#check_srb_no').val();
            var gst_no = $('#check_gst_no').val();
            var wboc_no = $('#check_wboc_no').val();
            var fax_no = $('#check_fax_no').val();
            var mobile_no = $('#check_mobile_no').val();
            var head_office_phone = $('#check_head_office_phone').val();
            var head_office_email = $('#check_head_office_email').val();
            var branch_phone = $('#check_branch_phone').val();
            var branch_address = $('#check_branch_address').val();

            $.ajax({
                url: "{{ url('/acc/banks/bank-profile/get-statetitlebyid') }}",
                method: "POST",
                data: {
                    'assign_bank': assign_bank,
                    // 'bank_title': bank_title,
                    'assign_company': assign_company,
                    'assign_bank_branch': assign_bank_branch,
                    'assign_country': assign_country,
                    'assign_state': assign_state,
                    'assign_city': assign_city,
                    'bank_ntn_no': bank_ntn_no,
                    'srb_no': srb_no,
                    'gst_no': gst_no,
                    'wboc_no': wboc_no,
                    'fax_no': fax_no,
                    'mobile_no': mobile_no,
                    'head_office_phone': head_office_phone,
                    'head_office_email': head_office_email,
                    'branch_phone': branch_phone,
                    'branch_address': branch_address,
                },

                success: function(data) {
                    $('#state_title').val(data.response.state_title);

                    $('#check_city_code').prop('disabled', false);
                    $('#city_title').empty();

                    $('#check_city_code').html(data.response.city_dropdown);
                    $('#city_title').val(data.response.city_title);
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


        $("#check_city_code").change(function(e) {

            e.preventDefault();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var assign_bank = $('#check_assign_bank').val();
            // var bank_title = $('#check_bank_title').val();
            var assign_company = $('#check_company_code').val();
            var assign_bank_branch = $('#check_assign_bank_branch').val();
            var assign_country = $('#check_country_code').val();
            var assign_state = $('#check_state_code').val();
            var assign_city = $('#check_city_code').val();
            var bank_ntn_no = $('#check_bank_ntn_no').val();
            var srb_no = $('#check_srb_no').val();
            var gst_no = $('#check_gst_no').val();
            var wboc_no = $('#check_wboc_no').val();
            var fax_no = $('#check_fax_no').val();
            var mobile_no = $('#check_mobile_no').val();
            var head_office_phone = $('#check_head_office_phone').val();
            var head_office_email = $('#check_head_office_email').val();
            var branch_phone = $('#check_branch_phone').val();
            var branch_address = $('#check_branch_address').val();

            $.ajax({
                url: "{{ url('/acc/banks/bank-profile/get-citytitlebyid') }}",
                method: "POST",
                data: {
                    'assign_bank': assign_bank,
                    // 'bank_title': bank_title,
                    'assign_company': assign_company,
                    'assign_bank_branch': assign_bank_branch,
                    'assign_country': assign_country,
                    'assign_state': assign_state,
                    'assign_city': assign_city,
                    'bank_ntn_no': bank_ntn_no,
                    'srb_no': srb_no,
                    'gst_no': gst_no,
                    'wboc_no': wboc_no,
                    'fax_no': fax_no,
                    'mobile_no': mobile_no,
                    'head_office_phone': head_office_phone,
                    'head_office_email': head_office_email,
                    'branch_phone': branch_phone,
                    'branch_address': branch_address,
                },

                success: function(data) {
                    $('#city_title').val(data.response.city_title);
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


        $("#check_bank_ntn_no").on("keyup", function() {
            checkduplicatedata();
        })

        $("#check_srb_no").on("keyup", function() {
            checkduplicatedata();
        })

        $("#check_mobile_no").on("keyup", function() {
            checkduplicatedata();
        })

        $("#check_head_office_email").on("keyup", function() {
            checkduplicatedata();
        })

        $("#check_head_office_address").on("keyup", function() {
            checkduplicatedata();
        })

        $("#check_head_office_phone").on("keyup", function() {
            checkduplicatedata();
        })

        $("#check_gst_no").on("keyup", function() {
            checkduplicatedata();
        })

        $("#check_wboc_no").on("keyup", function() {
            checkduplicatedata();
        })

        $("#check_fax_no").on("keyup", function() {
            checkduplicatedata();
        })


        function checkduplicatedata() {

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var assign_bank = $('#check_assign_bank').val();
            // var bank_title = $('#check_bank_title').val();
            var assign_company = $('#check_company_code').val();
            var assign_bank_branch = $('#check_assign_bank_branch').val();
            var assign_country = $('#check_country_code').val();
            var assign_state = $('#check_state_code').val();
            var assign_city = $('#check_city_code').val();
            var bank_ntn_no = $('#check_bank_ntn_no').val();
            var srb_no = $('#check_srb_no').val();
            var gst_no = $('#check_gst_no').val();
            var wboc_no = $('#check_wboc_no').val();
            var fax_no = $('#check_fax_no').val();
            var mobile_no = $('#check_mobile_no').val();
            var head_office_phone = $('#check_head_office_phone').val();
            var head_office_email = $('#check_head_office_email').val();
            var branch_phone = $('#check_branch_phone').val();
            var branch_address = $('#check_branch_address').val();

            $.ajax({
                url: "{{ url('/acc/banks/bank-profile/checkduplicatedatabankprofile') }}",
                method: "POST",
                data: {
                    'assign_bank': assign_bank,
                    // 'bank_title': bank_title,
                    'assign_company': assign_company,
                    'assign_bank_branch': assign_bank_branch,
                    'assign_country': assign_country,
                    'assign_state': assign_state,
                    'assign_city': assign_city,
                    'bank_ntn_no': bank_ntn_no,
                    'srb_no': srb_no,
                    'gst_no': gst_no,
                    'wboc_no': wboc_no,
                    'fax_no': fax_no,
                    'mobile_no': mobile_no,
                    'head_office_phone': head_office_phone,
                    'head_office_email': head_office_email,
                    'branch_phone': branch_phone,
                    'branch_address': branch_address,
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
