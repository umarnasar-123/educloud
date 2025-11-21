@extends('layout.finance_main')
@section('title', 'CREATE WITHHOLDING TAX RATE')

@section('main')

    <style>
        div#ui-datepicker-div {
            width: 350px;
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

        .Btn {
            background: #333F4F;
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

        div#ui-datepicker-div {
            width: 350px;
        }

        .t-Region-headerItems--title h2 {
            border-bottom-right-radius: 0 !important;
            border-bottom-left-radius: 0 !important;
            border-bottom: 1px solid rgba(0, 0, 0, .075);
            width: 100%;
            font-size: 1.0rem;
            font-weight: 500;
            line-height: 2.4rem;
            display: flex;
            align-items: center;
        }

        .font-weight-bold {
            font-weight: 600 !important;
        }

        label.mb-0.font-weight-bold {
            font-size: 16px;
        }

        .col-md-1 {
            padding-bottom: 6px;
            border-bottom: 1px solid #edf1f5;
        }

        .col-sm-1 {
            padding-bottom: 6px;
            border-bottom: 1px solid #edf1f5;
        }

        .col-md-3 {
            padding-bottom: 4px;
        }

        .col-sm-3 {
            padding-bottom: 4px;
        }

        .col-md-8 {
            margin-left: -9px;
            padding-left: 0px;
            padding-bottom: 4.3px;
        }

        .col-md-5 {
            margin-left: -9px;
            padding-left: 0px;
            padding-bottom: 4.3px;
        }

        .row-with-shadow {
            box-shadow: 6px 12px 6px rgba(0, 0, 0, 0.1);
        }

        .form-input {
            width: 85%;
        }

        .form-control:disabled,
        .form-control[readonly] {
            opacity: 1 !important;
            padding-bottom: 6px !important;
            text-align: left;

        }

        .select2 {
            text-align: center;
            width: 100% !important;
            min-width: 200px;
            max-width: 100% !important;
        }

        .button {
            display: inline-block;
            text-align: center;
            vertical-align: middle;
            user-select: none;
            background-color: transparent;
            border: 1px solid transparent;
            padding: 0.375rem 0.75rem;
            font-size: .875rem;
            line-height: 1.5;
            border-radius: 0.25rem;
            transition: color .15s ease-in-out, background-color .15s ease-in-out, border-color .15s ease-in-out, box-shadow .15s ease-in-out;
            color: #fff;
            background-color: #03a9f3;
            border-color: #03a9f3;
        }

        th {
            background-color: #333f4f !important;

        }

        .th {
            font-weight: 600 !important;
        }

        .td {
            font-weight: 600 !important;

        }

        input#selectAllCheckbox {
            background: white;
        }

        input#input20 {
            width: 100px !important;
        }

        input#result0 {
            width: 100px !important;
        }

        /* Image styles */
        #fileViewer img {
            width: 100%;
            height: auto;
            max-height: 80vh;
            object-fit: contain;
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

        .white-box {
            border: 2px solid #fff;
            border-radius: 10px;
        }

        .fixed-header .page-wrapper,
        .fixed-layout .page-wrapper {
            padding-top: 17px !important;
        }

        .expened-text {
            min-width: 200px;
            display: block;
            width: 100%;
            padding: 0.375rem 0.75rem;
            font-size: 1rem;
            line-height: 1.5;
            color: #495057;
            background-color: #fff;
            background-clip: padding-box;
            border: 1px solid #ced4da;
            border-radius: 0.25rem;
            transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        }

        .expened-text:focus {
            border-color: #80bdff;
            outline: 0;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }

        .fileItem {
            display: grid;
            grid-template-columns: auto auto;
            align-items: center;
            border: 1px solid #ccc;
            border-radius: 5px;
            padding: 5px 10px;
            margin-bottom: 5px;
        }

        .form-control:disabled,
        .form-control[readonly] {
            opacity: 1 !important;
            padding-bottom: 6px !important;
            text-align: center;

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

        .table thead tr th {
            font-size: 12px;
        }

        tbody tr td {
            font-size: 12px;
        }

        .btn-clr {
            background-color: #333f4f;
        }

        .btn-clr:hover {
            color: #333f4f;
            background: #fff;
            border: 1px solid #333f4f;
            transition: 0.8s;
            -webkit-transition-duration: 0.4s;
            transition-duration: 0.4s;
            box-shadow: 0 12px 16px 0 rgba(0, 0, 0, 0.24), 0 17px 50px 0 rgba(0, 0, 0, 0.19);
        }
    </style>

    <div class="card">

        <div class="card-body">
            <div>
                <div class="form-head mb-2 text-center">
                    <div class="white-box p-1">
                        <h4>Tax Management System</h4>
                        <h4 id="comp_title"></h4>
                        <h4>Create Withholding Tax Rate</h4>
                    </div>
                </div>
            </div>

            {{-- container --}}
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

                    @if ($errors->any())
                        <div class="alert alert-danger d-flex align-items-center" role="alert">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li><svg class="bi flex-shrink-0 me-2" style="margin-top: -2px;" width="23px"
                                            height="16px" role="img" aria-label="Danger:">
                                            <use xlink:href="#exclamation-triangle-fill" />
                                        </svg>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>

    <div class="card show_table">

        <div align="right">
            <button type="button" class="btn btn-cyan btn-clr" id="addBtn">Add Tax Rate</button>
        </div>

        {{-- <div class="card-body add">
            <h4 class="card-title"></h4>
            <h6 class="card-subtitle"></h6>
            <div class="table-responsive  scrollitm-t-40">
                <table id="" class="display nowrap text-center table table-hover table-striped table-bordered"
                    cellspacing="0" width="100%">

                    <thead>
                        <tr>
                            <th>S.No.</th>
                            <th>Sub GL Account</th>
                            <th>Tax Year</th>
                            <th>Tax Items</th>
                            <th>Vendor Type Code</th>
                            <th>Tax Payer Status</th>
                            <th>Tax Nature</th>
                            <th>Tax Section</th>
                            <th>Tax Code</th>
                            <th>Tax Rate</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>


                    </tbody>
                    <tfoot style="color: white;background: #16365c;">
                        <tr>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                        </tr>
                    </tfoot>

                </table>
            </div>
        </div> --}}


        <div class="card-body list">
            <h4 class="card-title"></h4>
            <h6 class="card-subtitle"></h6>
            <div class="table-responsive  scrollitm-t-40">
                <table id="example23" class="display nowrap text-center table table-hover table-striped table-bordered"
                    cellspacing="0" width="100%">

                    <thead>
                        <tr>
                            <th>S.No.</th>
                            <th>Sub GL Account</th>
                            <th>Tax Year</th>
                            <th>Tax Items</th>
                            <th>Vendor Type Code</th>
                            <th>Tax Payer Status</th>
                            <th>Tax Nature</th>
                            <th>Head Of Tax Section</th>
                            <th>Tax Section</th>
                            <th>Tax Code</th>
                            <th>Tax Rate</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @php
                            $count = 1;
                            // $total_amount = 0;
                        @endphp

                        @foreach ($wtr as $key => $item)
                            @php
                                // $total_amount += $item->total_amount;
                            @endphp

                            {{-- {{ dd($item) }} --}}

                            <tr>
                
                                <td>
                                    {{ $loop->iteration }}
                                </td>
                                <td>{{ $item->sub_gl_acc_code }} @if(isset($item->sub_gl_acc_code))
                                    - ({{ $item->sub_gl_acc_name }})
                                @endif </td>
                                <td>{{ $item->tax_year }}</td>
                                <td>{{ $item->tax_item }}</td>
                                <td>{{ $item->vendor_type_code }}  @if(isset($item->vendor_type_code))
                                    - ({{ $item->vendor_type_name }})
                                @endif</td>
                                <td>{{ $item->tax_payer_status_code }} @if(isset($item->tax_payer_status_code))
                                    - ({{ $item->tax_payer_status_name }})
                                @endif </td>
                                <td>{{ $item->tax_nature_code }}  @if(isset($item->tax_nature_code))
                                    - ({{ $item->tax_nature_name }})
                                @endif </td>
                                <td>{{ $item->head_of_tax_section }}  @if(isset($item->head_of_tax_section))
                                    - ({{ $item->head_of_tax_section_name }})
                                @endif  </td>
                                <td>{{ $item->tax_section_code }}  @if(isset($item->tax_section_code))
                                    - ({{ $item->tax_section_name }})
                                @endif </td>
                                <td>{{ $item->tax_code }}</td>
                                <td>{{ $item->tax_rate }}</td>
                                <td class="status_td">
                                    @if ($item->status == 'Active')
                                        <span style="font-size: 11px; font-weight: 600;"
                                            class="badge badge-success">{{ $item->status }}</span>
                                    @else
                                        <span style="font-size: 11px; font-weight: 600;"
                                            class="badge badge-danger">{{ $item->status }}</span>
                                    @endif
                                </td>

                                <td>
                                    <select style="width: 110px;" class="status_select form-control"
                                        data-id="{{ $item->id }}">

                                        <option value="Active" {{ $item->status == 'Active' ? 'selected' : '' }}>
                                            Active
                                        </option>

                                        <option value="Inactive"
                                            {{ $item->status == 'Inactive' ? 'selected' : '' }}>
                                            Inactive
                                        </option>

                                    </select>
                                </td>
                            </tr>
                        @endforeach

                    </tbody>

                </table>
            </div>
        </div>
    </div>

@endsection


@section('script')
    {{-- <script src="{{ asset('assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script> --}}
    <!-- start - This is for export functionality only -->
    {{-- <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script> --}}

    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- select2 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0/js/select2.min.js"></script>


    <script>
        $(document).ready(function() {

            // $('.list').show();
            // $('.add').hide();
            // $('#addBtn').text('Add Tax Rate');

            // const handleAddTaxRateButtonClick = () => {
            //     $("#addBtn").click(function() {
            //         if ($('#addBtn').text() === 'Add Tax Rate') {
            //             $('.list').hide();
            //             $('.add').show();
            //             $('#addBtn').text('Listing');
            //         } else {
            //             $('.add').hide();
            //             $('.list').show();
            //             $('#addBtn').text('Add Tax Rate');
            //         }
            //     });
            // };

            // handleAddTaxRateButtonClick();

            $('#addBtn').click(function() {
            window.location.href = "{{ route('withholdingtaxrate-create') }}";
        });


            // $(".status_select").change(function() {
            //     var selectedValue = $(this).val();
            //     var TaxId = $(this).data('id');

            //     var statusTd = $(this).closest('tr').find('.status_td');

            //     $.ajax({
            //         url: '{{ route('withholdingtaxrate.status') }}',
            //         method: 'POST',
            //         headers: {
            //             'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            //         },
            //         data: {
            //             TaxId: TaxId,
            //             selectedValue: selectedValue,
            //         },
            //         success: function(response) {
            //             // Remove the existing span element
            //             statusTd.empty();

            //             // Create a new span element with appropriate classes and text
            //             var badgeClass = selectedValue === 'Active' ? 'badge-success' :
            //                 'badge-danger';
            //             var badgeText = selectedValue;
            //             var newBadge = $('<span>', {
            //                 class: 'badge ' + badgeClass,
            //                 text: badgeText,
            //                 style: 'font-size: 10px; font-weight: 600;'
            //             });

            //             // Append the new span element to the statusTd
            //             statusTd.append(newBadge);

            //             console.log('Updated Successfully');
            //         },
            //         error: function(xhr, status, error) {
            //             console.error('Error occurred');
            //         }
            //     });
            // });

            $(".status_select").change(function() {
                var selectedValue = $(this).val();
                var TaxId = $(this).data('id');

                var statusTd = $(this).closest('tr').find('.status_td');

                $.ajax({
                    url: '{{ route('withholdingtaxrate.status') }}',
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        TaxId: TaxId,
                        selectedValue: selectedValue,
                    },
                    success: function(response) {
                        console.log(response);
                        // Remove the existing span element
                        statusTd.empty();

                        // Create a new span element with appropriate classes and text
                        var badgeClass = selectedValue === 'Active' ? 'badge-success' :
                            'badge-danger';
                        var badgeText = selectedValue;
                        var newBadge = $('<span>', {
                            class: 'badge ' + badgeClass,
                            text: badgeText,
                            style: 'font-size: 11px; font-weight: 600;'
                        });

                        // Append the new span element to the statusTd
                        statusTd.append(newBadge);
                        // Show SweetAlert2 success message
                        Swal.fire({
                            icon: 'success',
                            title: 'Status Changed Successfully',
                            text: 'Status ' + selectedValue + ' successfully.'
                        });
                        console.log('Updated Successfully');
                    },
                    error: function(xhr, status, error) {
                        // Show SweetAlert2 error message
                        Swal.fire({
                            icon: 'error',
                            title: 'Error Occurred!',
                            text: 'Error occurred while changing status: ' + error
                        });

                        console.error('Error occurred:', error);
                    }
                });
            });
        
                   // responsive table

            $('#example23').DataTable({
                responsive: false,
                // dom: 'Bfrtip',
                // buttons: [
                //     'copy', 'csv', 'excel', 'pdf', 'print'
                // ]
            });
            // $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass(
            //     'btn btn-primary mr-1');
        });
    </script>


@endsection
