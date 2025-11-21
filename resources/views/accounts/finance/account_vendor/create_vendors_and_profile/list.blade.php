@extends('layout.finance_main')
@section('title', 'Create Vendors & Profile List')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">@yield('title')</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active"><a href="{{ route('createvendorsandprofile-list') }}">
                            {{-- Assigned Head Accounts Report Head & Class  --}}
                            Listing</a></li>
                </ol>
                <a href="{{ route('createvendorsandprofile-create') }}" class="btn btn-success  d-lg-block m-l-15">
                    <i class="fa fa-plus-circle"></i> Create</a>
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

                <div class="card-body">
                    <h4 class="card-title"></h4>
                    <h6 class="card-subtitle"></h6>
                    <div class="table-responsive m-t-40">
                        <table style="font-size:12px;padding:0px;color:black" id="example23"
                            class="display nowrap table table-hover table-striped table-bordered" cellspacing="0"
                            width="100%">
                            <thead>
                                <tr>
                                    <th>Edit</th>

                                    <th>Vendor ID</th>
                                    <th>Company Code</th>
                                    {{-- <th>Head of Vendor Code</th>
                                    <th>Group of Vendor Code</th>
                                    <th>Vendor Type Code</th> --}}
                                    <th>Vendor Company Name</th>
                                    <th>Name Of Owner</th>
                                    <th>Vendor Business Class Code</th>
                                    <th>Owners CNIC No</th>
                                    <th>Passport No</th>
                                    <th>NTN No</th>
                                    <th>FTN No</th>
                                    <th>GST No</th>
                                    <th>SST No</th>
                                    <th>WEBOC Registration No</th>
                                    <th>Office Phone No</th>
                                    <th>Mobile No</th>
                                    <th>Fax No</th>
                                    <th>Email Address</th>
                                    <th>Country</th>
                                    <th>Province</th>
                                    <th>City</th>
                                    <th>Address</th>
                                    <th>Other Information</th>
                                    <th>Bank Code</th>
                                    <th>IBAN No</th>
                                    <th>Bank Account No</th>
                                    {{-- <th>Sub GL Accounts</th> --}}
                                    <th>Created at</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>

                                @foreach ($data_list as $key => $data)
                                    <tr>
                                        <td><a href="{{ route('createvendorsandprofile-edit') }}?id={{ base64_encode($data->id) }}"
                                                class="btn btn-primary">Edit</a></td>

                                        <td>{{ $data->id }}</td>
                                        <td>
                                            {{ $data->company_name }}

                                        </td>
                                        {{-- <td>
                                            @php
                                                $get_headofvendor_type = DB::select(
                                                    "select * from acc_head_of_vendor where head_of_vendor_code='" .
                                                        $data->head_of_vendor_code .
                                                        "'",
                                                );
                                                if ($get_headofvendor_type) {
                                                    $head_vendor_title = $get_headofvendor_type[0]->head_of_vendor;
                                                } else {
                                                    $head_vendor_title = '';
                                                }
                                            @endphp
                                            ({{ $data->head_of_vendor_code }}) {{ $head_vendor_title }}
                                        </td> --}}
                                        {{-- <td>
                                            @php
                                                $get_groupofvendor_type = DB::select(
                                                    "select * from acc_group_of_vendor where group_of_vendor_code='" .
                                                        $data->group_of_vendor_code .
                                                        "'",
                                                );
                                                if ($get_groupofvendor_type) {
                                                    $group_vendor_title = $get_groupofvendor_type[0]->group_of_vendor;
                                                } else {
                                                    $group_vendor_title = '';
                                                }
                                            @endphp
                                            ({{ $data->group_of_vendor_code }}) {{ $group_vendor_title }}
                                        </td> --}}

                                        {{-- <td>
                                            @php
                                                $get_vendortypecode_type = DB::select(
                                                    "select * from acc_vendor_type where vendor_type_code='" .
                                                        $data->vendor_type_code .
                                                        "'",
                                                );
                                                if ($get_vendortypecode_type) {
                                                    $vendor_type_title = $get_vendortypecode_type[0]->vendor_type;
                                                } else {
                                                    $vendor_type_title = '';
                                                }
                                            @endphp
                                            ({{ $data->vendor_type_code }}) {{ $vendor_type_title }}
                                        </td> --}}

                                        
                                        <td>{{ $data->vendor_company_name }}</td>
                                        <td>{{ $data->owner_name }}</td>
                                        <td>
                                            @php
                                                $get_vendorbussines_type = DB::select(
                                                    "select * from acc_business_class_of_vendor where vendor_business_class_code='" .
                                                        $data->vendor_business_class_code .
                                                        "'",
                                                );
                                                if ($get_vendorbussines_type) {
                                                    $vendor_business_class_title =
                                                        $get_vendorbussines_type[0]->vendor_business_class;
                                                } else {
                                                    $vendor_business_class_title = '';
                                                }
                                            @endphp
                                             {{ $vendor_business_class_title }}
                                        </td>
                                        <td>{{ $data->owner_cnic_number }}</td>
                                        <td>{{ $data->passport_number }}</td>
                                        <td>{{ $data->ntn_number }}</td>
                                        <td>{{ $data->ftn_number }}</td>
                                        <td>{{ $data->gst_number }}</td>
                                        <td>{{ $data->sst_number }}</td>
                                        <td>{{ $data->weboc_registration_number }}</td>
                                        <td>{{ $data->office_phone_number }}</td>
                                        <td>{{ $data->mobile_number }}</td>
                                        <td>{{ $data->fax_number }}</td>
                                        <td>{{ $data->email_address }}</td>
                                        <td>{{ $data->country_name }}</td>
                                        <td>{{ $data->province_name }}</td>
                                        <td>{{ $data->city_name }}</td>
                                        <td>{{ $data->address }}</td>
                                        <td>{{ $data->other_information }}</td>
                                        <td>
                                            {{ $data->bank_title }}
                                        </td>
                                        <td>{{ $data->iban_number }}</td>
                                        <td>{{ $data->bank_acc_number }}</td>
                                        {{-- <td>
                                            @php
                                                $get_subglacc_type = DB::select(
                                                    "select * from acc_sub_gl_accounts where sub_gl_acc_code='" .
                                                        $data->sub_gl_acc_code .
                                                        "'",
                                                );
                                                if ($get_subglacc_type) {
                                                    $subglacc_title = $get_subglacc_type[0]->sub_gl_acc;
                                                } else {
                                                    $subglacc_title = '';
                                                }
                                            @endphp
                                            ({{ $data->sub_gl_acc_code }}) {{ $subglacc_title }}
                                        </td> --}}
                                        <td>{{ $data->created_at }}</td>
                                        <td>{{ $data->status }}</td>
                                        {{-- <td><a href="{{route('assigncoderangetoheadofitems-edit')}}?id={{base64_encode($data->id)}}" class="btn btn-primary">Edit</a></td> --}}
                                    </tr>
                                @endforeach

                            </tbody>
                        </table>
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

    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.6/css/jquery.dataTables.min.css">

    <!-- DataTables JS -->
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.6/js/jquery.dataTables.min.js">
    </script>

    <!-- DataTables Buttons CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.1.0/css/buttons.dataTables.min.css">

    <!-- DataTables Buttons JS -->
    <script type="text/javascript" charset="utf8"
        src="https://cdn.datatables.net/buttons/2.1.0/js/dataTables.buttons.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js">
    </script>
    <script type="text/javascript" charset="utf8"
        src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js">
    </script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.1.0/js/buttons.html5.min.js">
    </script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.1.0/js/buttons.print.min.js">
    </script>

    <script>
        $(document).ready(function() {
            // responsive table

            $('#example23').DataTable({
                ordering: false,
                dom: 'Blfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                initComplete: function() {
                let myArray = ["s" ,"Vendor ID", "Company Code", "Company Name", "Name Of Owner", "Vendor Business Class","Owners CNIC No", "Passport No",
                    "NTN No", "FTN No", "GST No", "SST No",
                    "WEBOC Registration No", "Office Phone No", "Mobile No" , "Fax No", "Email Address", "Country",
                    "Province", "City", "Address", "Other Information" , "Bank Code", "IBAN No", "Bank Account No",
                    "Created at", "Status"
                ];

                this.api().columns().every(function(index) {
                    // Skip columns 0 and 1
                    if (index === 0 || myArray[index] == 'Action') {
                        return;
                    }

                    function removeBrTags(inputText) {
                        return inputText.replace(/<br>/g, '');
                    }

                    let column = this;
                    let select = $('<select class="select2"><option value="">' + myArray[
                            index] + '</option></select>')
                        .appendTo($(column.header()).empty())
                        .on('change', function() {
                            let val = $.fn.dataTable.util.escapeRegex($(this).val());
                            let cleanedText = removeBrTags(val);
                            column
                                .search(cleanedText ? '^' + cleanedText + '$' : '',
                                    true, false)
                                .draw();
                        });

                    $('.select2').select2({
                        width: '100%'
                    });

                    column.data().unique().sort().each(function(d, j) {
                        select.append('<option value="' + d + '">' + d +
                            '</option>');
                    });
                });
            }
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass(
                'btn btn-primary mr-1'); 

              

           
        });
    </script>
@endsection
