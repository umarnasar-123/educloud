@extends('layout.main')
@section('title','Request For Payment Of Other Remuneration')

@section('main')


    <style>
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

        .Btn:hover {
            box-shadow: 0 3px 12px 0 #333F4F;
            transition: all 0.9s ease;
            font-weight: 600;
            background: #fff;
            color: #333F4F;
        }

        .Btn {
            background: #333F4F;
        }
    </style>



    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Post Payroll Into History</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">HR Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="#">Request For Payment Of Other Remuneration</a></li>
                    {{--                    <li class="breadcrumb-item active">HR Add New Post Payroll</li>--}}
                </ol>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12 ">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">HR Add New Post Payroll</h4>
                    <div class="nav nav-tabs" id="nav-tab" role="tablist"
                         style="gap: 3px; display: grid !important; grid-template-columns: 1fr 1fr 1fr 1fr 1fr 1fr 1fr !important;  border-block-start: 2px solid #343a40; padding-top: 10px; padding-bottom: 2%;">
                        <button class="btn Btn btn-tumblr" type="button" id="create_form">Create
                            New</button>
                        <button class="btn Btn btn-tumblr" type="submit" name="submit_type" id="save"
                                value="save">Save</button>
                        <button type="submit" class="btn Btn btn-tumblr" name="submit_type" value="save_as_draft">Save as
                            Draft</button>
                        <button type="button" id="print" class="btn Btn btn-tumblr" disabled>Print</button>
                        <button id="view" class="btn Btn btn-tumblr">Listing</button>
                        <button id="form" class="btn Btn btn-tumblr">Form</button>
                    </div>
                    {{-- <h5 class="card-subtitle">made with bootstrap elements</h5> --}}
                    <form class="form pt-3" method="POST" action="#">
                        @CSRF
                        <div class="row align-items-center">
                            <div class="form-group col-md-4">
                                <label>Company</label>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                    </div>
                                    {{-- <input type="text" name="designation_id" value="{{$id}}" readonly required class="form-control" placeholder="Designation ID" aria-label="Username" aria-describedby="basic-addon11"> --}}
                                    <select name="assign_company" id="check_assign_company"
                                            class="form-control form_wrapper select2" required>
                                        <option value="" disabled selected>Select Company</option>
                                        @foreach ($companies as $item)
                                            <option value="{{ $item->company_code }}">
                                                {{ $item->company_name . ' - (' . $item->company_code . ')' }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            @if ($errors->first('company_code'))
                                <div class="text-danger">
                                    {{ $errors->first('company_code') }}
                                </div>
                            @endif
                            <div class="form-group col-md-3">
                                <label>Paid Month</label>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                    </div>
                                    <input type="date" name="paid_month" id="paid_month" minlength="5"
                                           maxlength="30" required class="form-control" placeholder="Paid Month">
                                </div>
                            </div>
                            @if ($errors->first('paid_month'))
                                <div class="text-danger">
                                    {{ $errors->first('paid_month') }}
                                </div>
                            @endif
                            <div class="form-group col-md-3">
                                <label>Posting Date</label>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                    </div>
                                    <input type="date" name="posting_date" id="posting_date" minlength="5"
                                           maxlength="30" required class="form-control" placeholder="Posting Date">
                                </div>
                            </div>
                            @if ($errors->first('posting_date'))
                                <div class="text-danger">
                                    {{ $errors->first('posting_date') }}
                                </div>
                            @endif

                            <div class="form-group col-md-2">
                                <button type="submit" class="btn btn-success mr-2">Load Data</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>

    <div class="card show_table">

        <div class="card-body">
            <h4 class="card-title"></h4>
            <h6 class="card-subtitle"></h6>
            <div class="table-responsive scrollitm-t-40">
                <table id="example23" class="display nowrap text-center table table-hover table-striped table-bordered"
                       cellspacing="0" width="100%">

                    <thead>
                    <tr>
                        <th>S.No.</th>
                        <th>Emp Code</th>
                        <th>Employee Name</th>
                        <th>Designation</th>
                        <th>Grade</th>
                        <th>Institute</th>
                        <th>Department</th>
                        <th>Other Remurartion Type</th>
                        <th>Basic</th>
                        <th>House Rent</th>
                    </tr>
                    </thead>

                    <tbody>

                    {{-- @php
                        $count = 1;
                        $total_amount = 0;
                    @endphp --}}

                    {{-- @foreach ($pettycashvouchers as $key => $item)
                        @php
                            $total_amount += $item->total_amount;
                        @endphp

                        <tr>
                            <td> {{ $loop->iteration }}</td>
                            <td>{{ $item->pcv_no }}</td>
                            <td>{{ $item->company_name }} - {{ $item->company_code }}</td>
                            <td>{{ $item->project_name }} - {{ $item->project_code }}</td>
                            <td>{{ $item->institute_name }} - {{ $item->institute_code }}</td>
                            <td>{{ $item->items }}</td>
                            <td>{{ $item->total_amount }}</td>
                            @php
                                $count++;
                            @endphp
                        </tr>
                    @endforeach --}}

                    </tbody>

                    {{-- <tfoot style=" color: white; background: #333F4F;">
                        <tr>
                            <th colspan="6">Total</th>
                            <th>{{ $total_amount }}</th>
                        </tr>
                    </tfoot> --}}

                </table>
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
    </script>

@endsection
