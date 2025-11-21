@extends('layout.finance_main')
@section('title', 'Add Vehicle Into Agreement')

@section('main')

    <style>
        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0, 0, 0, 0.8);
        }

        .modal-content {
            margin: 5% auto;
            width: 80%;
            max-width: 800px;
            background-color: #fefefe;
            padding: 20px;
            position: relative;
        }

        .close {
            position: absolute;
            top: 2px;
            right: 4px;
            color: #333F4F;
            font-size: 25px;
            font-weight: bold;
            cursor: pointer;
        }

        #fileViewer iframe {
            width: 100%;
            height: auto;
            max-height: 80vh;
            object-fit: contain;
        }

        ::-webkit-scrollbar {
            width: 15px;
        }

        ::-webkit-scrollbar-track {
            box-shadow: inset 0 0 5px grey;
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
            <h4 class="text-themecolor">Create Bank Code</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('bank.list') }}">Bank Code Listing</a></li>
                    <li class="breadcrumb-item active">Create Bank Code</li>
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

                                <div id="fileModal" class="modal">
                                    <div class="modal-content">
                                        <span class="close" onclick="closeModal()">&times;</span>
                                        <div id="fileViewer"></div>
                                    </div>
                                </div>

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

                                <div class="form-btn">
                                    <ul class="d-flex justify-content-end">
                                        <li id="" class="btn mr-2 btn-primary"><a
                                                href="{{ route('bank.list') }}">View
                                                All</a></li>
                                        {{-- <li id="submitBtn" class="btn mr-2 btn-primary"><a href="#">Update</a></li> --}}
                                    </ul>
                                </div>

                                <div class="alert alert-danger" role="alert" id="duplicate_error" style="display: none;">
                                    Duplicate Data!
                                </div>

                                <form class="form-box form pt-3" action="{{ route('transportAgreement.submit') }}"
                                    method="POST" enctype="multipart/form-data">
                                    @CSRF

                                    <div class="row mb-xl-n3">

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Assign Company</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <select name="assign_company" id="check_assign_company"
                                                    class="form-control form_wrapper select2" required>
                                                    <option value="" disabled selected>Select</option>
                                                    @foreach ($companies as $item)
                                                        <option value="{{ $item->company_code }}">
                                                            {{ $item->company_name . ' - (' . $item->company_code . ')' }}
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
                                                <label>Head Of Transport</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <select name="assign_head_of_transport" id="check_assign_head_of_transport"
                                                    class="form-control form_wrapper select2" required>
                                                    <option value="" disabled selected>Select</option>
                                                </select>
                                            </div>

                                            @if ($errors->first('assign_head_of_transport'))
                                                <div class="text-danger">
                                                    {{ $errors->first('assign_head_of_transport') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Head Of Transport Name</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" readonly
                                                        id="head_of_transport_title" placeholder="Head Of Transport Name"
                                                        style="border: 2px solid #000000 !important;">
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="row mb-xl-n3">

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Transport Type Code</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <select name="assign_transport_type" id="check_assign_transport_type"
                                                    class="form-control form_wrapper select2" required>
                                                    <option value="" disabled selected>Select</option>
                                                </select>
                                            </div>

                                            @if ($errors->first('assign_transport_type'))
                                                <div class="text-danger">
                                                    {{ $errors->first('assign_transport_type') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Transport Type Name</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" readonly
                                                        id="transport_type_title" placeholder="Transport Type Name"
                                                        style="border: 2px solid #000000 !important;">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mb-xl-n3">

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Transport Nature Code</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <select name="assign_transport_nature" id="check_assign_transport_nature"
                                                    class="form-control form_wrapper select2" required>
                                                    <option value="" disabled selected>Select</option>
                                                </select>
                                            </div>

                                            @if ($errors->first('assign_transport_nature'))
                                                <div class="text-danger">
                                                    {{ $errors->first('assign_transport_nature') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Transport Nature Name</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" readonly
                                                        id="transport_nature_title" placeholder="Transport Nature Name"
                                                        style="border: 2px solid #000000 !important;">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mb-xl-n3">

                                        <div class="col-md-2">
                                            <div class="form-group mt-2">
                                                <label>Start Date Of Agreement</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="input-group mb-3">
                                                    <input type="date" class="form-control"
                                                        name="start_date_agreement" id="check_start_date_agreement"
                                                        placeholder="Start Date Of Agreement">
                                                </div>
                                            </div>
                                            @if ($errors->first('start_date_agreement'))
                                                <div class="text-danger">
                                                    {{ $errors->first('start_date_agreement') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group mt-2">
                                                <label>Expiry Date Of Agreement</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="input-group mb-3">
                                                    <input type="date" class="form-control"
                                                        name="expiry_date_agreement" id="check_expiry_date_agreement"
                                                        placeholder="Expiry Date Of Agreement">
                                                </div>
                                            </div>
                                            @if ($errors->first('expiry_date_agreement'))
                                                <div class="text-danger">
                                                    {{ $errors->first('expiry_date_agreement') }}
                                                </div>
                                            @endif
                                        </div>

                                    </div>

                                    <div class="row mb-xl-n3">

                                        <div class="col-md-2">
                                            <div class="form-group mt-2">
                                                <label>Assign Sub GL Expense</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control"
                                                        name="assign_sub_gl_expense" id="check_assign_sub_gl_expense"
                                                        placeholder="Assign Sub GL Expense Account">
                                                </div>
                                            </div>
                                            @if ($errors->first('assign_sub_gl_expense'))
                                                <div class="text-danger">
                                                    {{ $errors->first('assign_sub_gl_expense') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group mt-2">
                                                <label>Assign Vendor Account</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control"
                                                        name="assign_vendor_account" id="check_assign_vendor_account"
                                                        placeholder="Assign Vendor Account">
                                                </div>
                                            </div>
                                            @if ($errors->first('assign_vendor_account'))
                                                <div class="text-danger">
                                                    {{ $errors->first('assign_vendor_account') }}
                                                </div>
                                            @endif
                                        </div>

                                    </div>


                                    <div class="row mb-xl-n3">

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Approved Agreement</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="input-group mb-3">
                                                    <input type="file" class="form-control" name="upload_agreement"
                                                        id="check_upload_agreement" placeholder="Approved Agreement"
                                                        accept="application/pdf">
                                                </div>
                                            </div>
                                            @if ($errors->first('upload_agreement'))
                                                <div class="text-danger">
                                                    {{ $errors->first('upload_agreement') }}
                                                </div>
                                            @endif
                                        </div>

                                    </div>

                                    <div class="submit-btn d-flex justify-content-between">
                                        <button id="submitBtn" type="submit" class="btn btn-success mr-2">Save</button>
                                    </div>
                                </form>
                            </div>

                            <div class="card-body p-b-0">
                                <div class="table-responsive scrollit m-t-20">
                                    @php
                                        $files = [];
                                    @endphp
                                    <table id="example23"
                                        class="display nowrap text-center table table-hover table-striped table-bordered"
                                        cellspacing="0" width="100%">
                                        <thead>
                                            <tr>
                                                <th>SNO</th>
                                                <th>Company</th>
                                                <th>Head Of Transport</th>
                                                <th>Tranport Type</th>
                                                <th>Tranport Nature</th>
                                                <th>Start Date Of Agreement</th>
                                                <th>Expiry Date Of Agreement</th>
                                                <th>Sub GL Expense Account</th>
                                                <th>Vendor Account</th>
                                                <th>Approved Agreement</th>
                                                <th>Created at</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                            @foreach ($data_list as $key => $row)
                                                <tr>
                                                    <td>{{ ++$key }}</td>
                                                    <td>{{ $row->assign_company }}</td>
                                                    <td>{{ $row->assign_head_of_transport }} (
                                                        {{ $row->head_of_transport_title }} )</td>
                                                    <td>{{ $row->assign_transport_type }} (
                                                        {{ $row->transport_type_title }} )</td>
                                                    <td>{{ $row->assign_transport_nature }} (
                                                        {{ $row->transport_nature_title }} )</td>
                                                    <td>{{ $row->start_date_agreement }}</td>
                                                    <td>{{ $row->expiry_date_agreement }}</td>
                                                    <td>{{ $row->assign_sub_gl_expense }}</td>
                                                    <td>{{ $row->assign_vendor_account }}</td>
                                                    <td>
                                                        @if ($row->upload_agreement)
                                                            <a style="font-size: 10px" href="#myDataTable"
                                                                class="button btn btn-instagram mr-2"
                                                                onclick="viewBill('{{ $row->upload_agreement }}')">View</a>
                                                        @else
                                                            <span class="text-muted">No Agreement Uploaded</span>
                                                        @endif
                                                    </td>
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


    <script>
        let selectedFile = [];

        function viewBill(asset) {

            const fileModal = document.getElementById('fileModal');
            const fileViewer = document.getElementById('fileViewer');
            const baseUrl = "{{ asset('/public/transport/transport_agreement') }}" || 0;
            const fileUrl = `${baseUrl}/${asset}` || '1.dd';

            if (asset.endsWith('.pdf')) {
                // Open PDF in new tab
                window.open(fileUrl, '_blank');
                return; // Exit function for PDF files
            } else {
                alert('File type not supported. Please select a PDF file.');
                return; // Exit function for unsupported file types
            }

            fileModal.style.display = 'block';
        }


        function openModal(file) {
            // document.getElementById("fileViewer").innerHTML = '<iframe src="' + fileUrl +
            //     '" width="100%" height="100%"></iframe>';

            // // Show the modal
            // document.getElementById("fileModal").style.display = "block";
            const modal = document.getElementById('fileModal');
            const fileViewer = document.getElementById('fileViewer');
            const urlSegments = file.split("/");

            // Get the last segment (which is the filename with extension)
            const fileName = urlSegments[urlSegments.length - 1];
            // const fileName = selectedFile[rowIndex];
            // alert(fileName)
            // const baseUrl = "{{ asset('/public/petty_cash/voucher') }}";
            // const fileUrl = `${baseUrl}/${fileName}`;
            const fileUrl = file

            if (fileName.endsWith('.jpg') || fileName.endsWith('.jpeg')) {
                // Open image in modal
                fileViewer.innerHTML = `<img src="${fileUrl}" alt="Image">`;
                modal.style.display = 'block';

            } else if (fileName.endsWith('.pdf')) {
                // Open image in modal
                window.open(fileUrl, '_blank');

            } else {
                fileViewer.innerHTML = `<h3>no file attached</h3>`;
                modal.style.display = 'block';
            }
        }

        function closeModal() {
            const fileModal = document.getElementById('fileModal');
            fileModal.style.display = 'none';
        }
    </script>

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



            $('#check_assign_head_of_transport').prop('disabled', true);
            $('#head_of_transport_title').prop('disabled', true);

            $('#check_assign_transport_type').prop('disabled', true);
            $('#transport_type_title').prop('disabled', true);

            $('#check_assign_transport_nature').prop('disabled', true);
            $('#transport_nature_title').prop('disabled', true);

            $('#check_start_date_agreement').prop('disabled', true);
            $('#check_expiry_date_agreement').prop('disabled', true);
            $('#check_assign_sub_gl_expense').prop('disabled', true);
            $('#check_assign_vendor_account').prop('disabled', true);
            $('#check_upload_agreement').prop('disabled', true);



            $("#check_assign_company").change(function(e) {

                e.preventDefault();
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                var check_assign_company = $('#check_assign_company').val();
                var check_assign_head_of_transport = $('#check_assign_head_of_transport').val();
                var check_assign_transport_type = $('#check_assign_transport_type').val();
                var check_assign_transport_nature = $('#check_assign_transport_nature').val();
                var check_start_date_agreement = $('#check_start_date_agreement').val();
                var check_expiry_date_agreement = $('#check_expiry_date_agreement').val();
                var check_assign_sub_gl_expense = $('#check_assign_sub_gl_expense').val();
                var check_assign_vendor_account = $('#check_assign_vendor_account').val();
                var check_upload_agreement = $('#check_upload_agreement').val();

                $.ajax({
                    url: "{{ url('/acc/vehicle_agreement/get-companytitlebyid') }}",
                    method: "POST",
                    data: {
                        'assign_company': check_assign_company,
                        'assign_head_of_transport': check_assign_head_of_transport,
                        'assign_transport_type': check_assign_transport_type,
                        'assign_transport_nature': check_assign_transport_nature,
                        'start_date_agreement': check_start_date_agreement,
                        'expiry_date_agreement': check_expiry_date_agreement,
                        'assign_sub_gl_expense': check_assign_sub_gl_expense,
                        'assign_vendor_account': check_assign_vendor_account,
                        'upload_agreement': check_upload_agreement,
                    },

                    success: function(data) {
                        $('#company_title').val(data.response.company_title);

                        $('#check_assign_head_of_transport').prop('disabled', false);
                        $('#head_of_transport_title').empty();

                        $('#check_assign_head_of_transport').html(data.response
                            .head_of_transport_dropdown);

                        $('#check_assign_route_number').html(data.response
                            .route_number_dropdown);

                        $('#check_assign_transport_type').html(data.response
                            .transport_type_dropdown);

                        $('#check_assign_transport_nature').html(data.response
                            .transport_nature_dropdown);

                        $('#check_assign_grade_from').html(data.response
                            .grade_dropdown);

                        $('#check_assign_grade_to').html(data.response
                            .grade_dropdown);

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


            $("#check_assign_head_of_transport").change(function(e) {

                e.preventDefault();
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                var check_assign_company = $('#check_assign_company').val();
                var check_assign_head_of_transport = $('#check_assign_head_of_transport').val();
                var check_assign_transport_type = $('#check_assign_transport_type').val();
                var check_assign_transport_nature = $('#check_assign_transport_nature').val();
                var check_start_date_agreement = $('#check_start_date_agreement').val();
                var check_expiry_date_agreement = $('#check_expiry_date_agreement').val();
                var check_assign_sub_gl_expense = $('#check_assign_sub_gl_expense').val();
                var check_assign_vendor_account = $('#check_assign_vendor_account').val();
                var check_upload_agreement = $('#check_upload_agreement').val();


                $.ajax({
                    url: "{{ url('/acc/vehicle_agreement/get-head_of_transporttitlebyid') }}",
                    method: "POST",
                    data: {
                        'assign_company': check_assign_company,
                        'assign_head_of_transport': check_assign_head_of_transport,
                        'assign_transport_type': check_assign_transport_type,
                        'assign_transport_nature': check_assign_transport_nature,
                        'start_date_agreement': check_start_date_agreement,
                        'expiry_date_agreement': check_expiry_date_agreement,
                        'assign_sub_gl_expense': check_assign_sub_gl_expense,
                        'assign_vendor_account': check_assign_vendor_account,
                        'upload_agreement': check_upload_agreement,
                    },

                    success: function(data) {
                        $('#head_of_transport_title').val(data.response
                            .head_of_transport_title);

                        $('#check_assign_transport_type').prop('disabled', false);
                        $('#transport_type_title').empty();

                        $('#check_assign_head_of_transport').html(data.response
                            .head_of_transport_dropdown_data);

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



            $("#check_assign_transport_type").change(function(e) {

                e.preventDefault();
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                var check_assign_company = $('#check_assign_company').val();
                var check_assign_head_of_transport = $('#check_assign_head_of_transport').val();
                var check_assign_transport_type = $('#check_assign_transport_type').val();
                var check_assign_transport_nature = $('#check_assign_transport_nature').val();
                var check_start_date_agreement = $('#check_start_date_agreement').val();
                var check_expiry_date_agreement = $('#check_expiry_date_agreement').val();
                var check_assign_sub_gl_expense = $('#check_assign_sub_gl_expense').val();
                var check_assign_vendor_account = $('#check_assign_vendor_account').val();
                var check_upload_agreement = $('#check_upload_agreement').val();


                $.ajax({
                    url: "{{ url('/acc/vehicle_agreement/get-transport_typetitlebyid') }}",
                    method: "POST",
                    data: {
                        'assign_company': check_assign_company,
                        'assign_head_of_transport': check_assign_head_of_transport,
                        'assign_transport_type': check_assign_transport_type,
                        'assign_transport_nature': check_assign_transport_nature,
                        'start_date_agreement': check_start_date_agreement,
                        'expiry_date_agreement': check_expiry_date_agreement,
                        'assign_sub_gl_expense': check_assign_sub_gl_expense,
                        'assign_vendor_account': check_assign_vendor_account,
                        'upload_agreement': check_upload_agreement,
                    },

                    success: function(data) {

                        $('#transport_type_title').val(data.response.transport_type_title);

                        $('#check_assign_transport_nature').prop('disabled', false);
                        $('#transport_nature_title').empty();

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


            $("#check_assign_transport_nature").change(function(e) {

                e.preventDefault();
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                var check_assign_company = $('#check_assign_company').val();
                var check_assign_head_of_transport = $('#check_assign_head_of_transport').val();
                var check_assign_transport_type = $('#check_assign_transport_type').val();
                var check_assign_transport_nature = $('#check_assign_transport_nature').val();
                var check_start_date_agreement = $('#check_start_date_agreement').val();
                var check_expiry_date_agreement = $('#check_expiry_date_agreement').val();
                var check_assign_sub_gl_expense = $('#check_assign_sub_gl_expense').val();
                var check_assign_vendor_account = $('#check_assign_vendor_account').val();
                var check_upload_agreement = $('#check_upload_agreement').val();


                $.ajax({
                    url: "{{ url('/acc/vehicle_agreement/get-transport_naturetitlebyid') }}",
                    method: "POST",
                    data: {
                        'assign_company': check_assign_company,
                        'assign_head_of_transport': check_assign_head_of_transport,
                        'assign_transport_type': check_assign_transport_type,
                        'assign_transport_nature': check_assign_transport_nature,
                        'start_date_agreement': check_start_date_agreement,
                        'expiry_date_agreement': check_expiry_date_agreement,
                        'assign_sub_gl_expense': check_assign_sub_gl_expense,
                        'assign_vendor_account': check_assign_vendor_account,
                        'upload_agreement': check_upload_agreement,
                    },

                    success: function(data) {

                        $('#transport_nature_title').val(data.response.transport_nature_title);

                        $('#check_route_details').prop('disabled', false);
                        $('#check_route_distance_km').prop('disabled', false);
                        $('#check_title_of_vehicle').prop('disabled', false);
                        $('#check_no_of_seats').prop('disabled', false);
                        $('#check_make').prop('disabled', false);
                        $('#check_model').prop('disabled', false);
                        $('#check_chasis_no').prop('disabled', false);
                        $('#check_engine_no').prop('disabled', false);
                        $('#check_vehicle_no').prop('disabled', false);


                        $('#check_start_date_agreement').prop('disabled', false);
                        $('#check_expiry_date_agreement').prop('disabled', false);
                        $('#check_assign_sub_gl_expense').prop('disabled', false);
                        $('#check_assign_vendor_account').prop('disabled', false);
                        $('#check_upload_agreement').prop('disabled', false);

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



            $("#check_make").on("keyup", function() {
                checkduplicatedata();
            })

            $("#check_model").on("keyup", function() {
                checkduplicatedata();
            })

            $("#check_chasis_no").on("keyup", function() {
                checkduplicatedata();
            })

            $("#check_engine_no").on("keyup", function() {
                checkduplicatedata();
            })

            $("#check_vehicle_no").on("keyup", function() {
                checkduplicatedata();
            })



            function checkduplicatedata() {

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                var check_assign_company = $('#check_assign_company').val();
                var check_assign_head_of_transport = $('#check_assign_head_of_transport').val();
                var check_assign_transport_type = $('#check_assign_transport_type').val();
                var check_assign_transport_nature = $('#check_assign_transport_nature').val();
                var check_start_date_agreement = $('#check_start_date_agreement').val();
                var check_expiry_date_agreement = $('#check_expiry_date_agreement').val();
                var check_assign_sub_gl_expense = $('#check_assign_sub_gl_expense').val();
                var check_assign_vendor_account = $('#check_assign_vendor_account').val();
                var check_upload_agreement = $('#check_upload_agreement').val();

                $.ajax({
                    url: "{{ url('/acc/vehicle_agreement/checkduplicatedata_forvehicleAgreement') }}",
                    method: "POST",
                    data: {
                        'assign_company': check_assign_company,
                        'assign_head_of_transport': check_assign_head_of_transport,
                        'assign_transport_type': check_assign_transport_type,
                        'assign_transport_nature': check_assign_transport_nature,
                        'start_date_agreement': check_start_date_agreement,
                        'expiry_date_agreement': check_expiry_date_agreement,
                        'assign_sub_gl_expense': check_assign_sub_gl_expense,
                        'assign_vendor_account': check_assign_vendor_account,
                        'upload_agreement': check_upload_agreement,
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
        });
    </script>

@endsection
