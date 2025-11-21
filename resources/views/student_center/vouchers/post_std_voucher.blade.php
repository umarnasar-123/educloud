@extends('layout.main')
@section('title', 'Post Issued Bank Vouchers')

@section('main')

    <style>
        /* Style the tab */
        .tab {
            overflow: hidden;
            /* border: 1px solid #ccc; */
            background-color: #f1f1f1;
        }

        /* Style the buttons inside the tab */
        .tab button {
            background-color: inherit;
            float: left;
            border: none;
            outline: none;
            cursor: pointer;
            padding: 3px 22px;
            transition: 0.3s;
            font-size: 14px;
        }

        /* Change background color of buttons on hover */
        .tab button:hover {
            color: #0076df;
        }

        /* Create an active/current tablink class */
        .tab button.active {
            border-bottom: 2px solid #006ed0;
            background-color: transparent;
            color: #006ed0;
            box-shadow: 0 0 0 1px #0076df inset;
        }

        .tab button.active2 {
            border: none;
            border-bottom: 2px solid #006ed0;
            background-color: transparent;
            color: #006ed0;
        }

        /* Style the tab content */
        .tabcontent {
            display: none;
            padding: 6px 12px;
            border: 1px solid #ccc;
            border-top: none;
        }

        .color-table.primary-table thead th {
            background-color: #343a40;
            color: #fff;
        }
    </style>
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Posting Issued Bank Vouchers</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Posting Issued Bank Vouchers</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-12">
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if(session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif
                </div>
            </div>
            <h4 class="card-title">Posting Issued Bank Vouchers</h4>
            <p style="color: maroon;font-weight: 400;">This page is used to post the issued bank voucher permanently in the
                database and confirm that the amount received in bank. <br>
                This page also provide the facility to search and find the status of issued bank voucher, that either the
                voucher is pending or posted one.</p>
        </div>
    </div>
    {{-- <div class="tab">
        <button class="tablinks active2" onclick="openCity(event, 'posting_by_bar_code')">Posting By Barcode</button>
        <button class="tablinks" onclick="openCity(event, 'kuickpay_received')">KuickPay Received</button>
    </div> --}}

    {{-- <div id="posting_by_bar_code" class="tabcontent"> --}}
        <div class="card">
            <div class="card-body" style="background: white">

                <div class="row mb-4">
                    <div class="col-md-4">
                        <b>Voucher Type</b> <br>
                        <span style="color: red">BR</span>
                    </div>
                    <div class="col-md-4">
                        <b>Entry Date</b> <br>
                        <span style="color: red">{{ date('d-F-Y') }}</span>
                    </div>
                    <div class="col-md-4">
                        <b>Transaction Date</b> <br>
                        @php
                            $currentDate = date('d-F-Y');
                            $previousDate = date('d-F-Y', strtotime($currentDate . ' -1 day'));
                        @endphp
                        <span style="font-weight: 600;">{{ $previousDate }}</span>
                    </div>
                    <div class="col-md-12 mt-3">
                        <br>
                        <form action="{{ url('/studentcenter/vouchers/posting/store') }}" method="POST">
                            @csrf
                                                        <div class="row">
                                                            <div class="col-md-2">
                                                                <b>Posting Type</b>
                                                        <select class="form-select form-control" id="posting_type" name="posting_type">
                                                            <option value="1">Other</option>
                                                            <option value="2">KuickPay</option>
                                                        </select>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <b>Voucher No</b>
                            <input type="number" class="form-control" name="voucher_no_posting_search" autofocus>
                                                            </div>
                                                        </div>
                            
                        </form>
                    </div>
                    <div class="col-md-6 mt-4">
                        
                    </div>
                </div>
                <h4 class="card-title">Voucher after Posting</h4>
                <hr>
                <div class="row">
                    <div class="col-12">
                        <div class="table-responsive">
                            <table class="table color-table primary-table">
                                <thead>
                                    <tr>
                                        <th>Transaction ID</th>
                                        <th>Sno</th>
                                        <th>Detail Narration</th>
                                        <th>Student ID </th>
                                        <th>Detail Account ID</th>
                                        <th>Account</th>
                                        <th>Dr</th>
                                        <th>Cr </th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @php
                                    $after_posting_dr_total=0;
                                    $after_posting_cr_total=0;
                                @endphp
                                @forelse ($voucher_after_posting as $item)
                                    <tr>
                                        <td>{{ $item->transaction_id }}</td>
                                        <td>{{ $item->sno }}</td>
                                        <td>{{ $item->detail_narration }}</td>
                                        <td>{{ $item->student_id }}</td>
                                        <td>{{ $item->detail_account_id }}</td>
                                        <td>{{ $item->account }}</td>
                                        <td>{{ $item->dr }}</td>
                                        <td>{{ $item->cr }}</td>
                                        @php
                                        $after_posting_dr_total+=$item->dr;
                                        $after_posting_cr_total+=$item->cr;
                                        @endphp
                                    </tr>
                                @empty
                                <tr>
                                    <td colspan="8">no data found</td>
                                </tr>
                                @endforelse

                                <tr>
                                    <td style="font-weight: 700;">Grand Total</td>
                                    <td colspan="5"></td>
                                    <td style="font-weight: 700;">{{ number_format($after_posting_dr_total) }}</td>
                                    <td style="font-weight: 700;">{{ number_format($after_posting_cr_total) }}</td>
                                </tr>
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <!-- row -->

        <div class="card">
            <div class="card-body" style="background: white">
                <h4 class="card-title">Search Voucher History</h4>
                <hr>
                <div class="row mb-4">
                    <div class="col-md-6 mt-3">
                        Voucher / Instrument No To Search
                        <br>
                        <form action="{{ url('/vouchers/posting/create') }}" method="get">
                            <input type="number" class="form-control" name="voucher_no_history_search" value="{{ isset($voucher_no_history_search) ? $voucher_no_history_search : '' }}">
                        </form>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="table-responsive">
                            <table class="table color-table primary-table">
                                <thead>
                                    <tr>
                                        <th>Sno</th>
                                        <th>Entry Date</th>
                                        <th>Voucher No</th>
                                        <th>Instrument No</th>
                                        <th>Issue Date</th>
                                        <th>Due Date </th>
                                        <th>Student ID</th>
                                        <th>Account </th>
                                        <th>Status</th>
                                        <th>Trans ID</th>
                                        <th>Trans Date</th>
                                        <th>Amount</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @php
                                        $history_total=0;
                                    @endphp
                                    @forelse ($voucher_history as $item)
                                        <tr>
                                            <td>{{ $item->sno }}</td>
                                            <td>{{ date('d-F-Y',strtotime($item->entry_date)) }}</td>
                                            <td>{{ $item->voucher_no }}</td>
                                            <td>{{ $item->instrument_no }}</td>
                                            <td>{{ date('d-F-Y',strtotime($item->issue_date)) }}</td>
                                            <td>{{ date('d-F-Y',strtotime($item->due_date)) }}</td>
                                            <td>{{ $item->student_id }}</td>
                                            <td>{{ $item->account }}</td>
                                            <td>{{ $item->status }}</td>
                                            <td>{{ $item->trans_id }}</td>
                                            <td>{{ isset($item->trans_date) ? date('d-F-Y',strtotime($item->trans_date)) : '' }}</td>
                                            <td>{{ number_format($item->amount) }}</td>
                                            @php
                                            $history_total+=$item->amount;
                                            @endphp
                                        </tr>
                                    @empty
                                    <tr>
                                        <td colspan="12">no data found</td>
                                    </tr>
                                    @endforelse

                                    <tr>
                                        <td style="font-weight: 700;">Total</td>
                                        <td colspan="10"></td>
                                        <td style="font-weight: 700;">{{ number_format($history_total) }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <!-- row -->
            </div>
        </div>
    {{-- </div> --}}


    {{-- <div id="kuickpay_received" class="tabcontent">
        <div class="card">
            <div class="card-body" style="background: white">
                <h4 class="card-title">KuickPay Received</h4>
                <hr>
                <div class="row">
                    <div class="col-12">
                        <div class="table-responsive">
                            <table class="table color-table primary-table">
                                <thead>
                                    <tr>
                                        <th>Sno</th>
                                        <th>Entry Date</th>
                                        <th>Voucher No</th>
                                        <th>Instrument No</th>
                                        <th>Bank Id</th>
                                        <th>Issue Date</th>
                                        <th>Due Date </th>
                                        <th>Student ID</th>
                                        <th>Detail Account Id</th>
                                        <th>Account </th>
                                        <th>Status</th>
                                        <th>Trans ID</th>
                                        <th>Trans Date</th>
                                        <th>Amount</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    {{-- @foreach ($voucher_history as $key => $row)
                                                    <tr>
                                                        <td>{{ \Carbon\Carbon::parse($row->entry_date)->format('j F, Y') }}</td>
                                                        <td>{{ $row->voucher_no }}</td>
                                                        <td>{{ \Carbon\Carbon::parse($row->issue_date)->format('j F, Y') }}</td>
                                                        <td>{{ \Carbon\Carbon::parse($row->due_date)->format('j F, Y') }}</td>
                                                        <td>{{ $row->student_id }}</td>
                                                        <td>{{ $row->ledger_type }}</td>
                                                        <td>{{ $row->status }}</td>
                                                        <td>{{ $row->amount }}</td>
                                                        <td>{{ $row->transaction_id ?? '--' }}</td>
                                                        <td>{{ \Carbon\Carbon::parse($row->transaction_date)->format('j F, Y') ?? '--' }}</td>
                                                    </tr>
                                                    @endforeach --}}
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
                <!-- row -->
            </div>
        </div>
    </div> --}}

@endsection

@section('script')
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
    <script>
        $('#posting_by_bar_code').show();

        function openCity(evt, cityName) {
            var i, tabcontent, tablinks;
            tabcontent = document.getElementsByClassName("tabcontent");
            for (i = 0; i < tabcontent.length; i++) {
                tabcontent[i].style.display = "none";
            }
            tablinks = document.getElementsByClassName("tablinks");
            for (i = 0; i < tablinks.length; i++) {
                tablinks[i].className = tablinks[i].className.replace(" active2", "");
                tablinks[i].className = tablinks[i].className.replace(" active", "");
            }
            document.getElementById(cityName).style.display = "block";
            evt.currentTarget.className += " active";
        }
    </script>
@endsection
