@extends('layout.main')
@section('title', 'Student Fee Detail')

@section('main')
    <style>
        .tab {
            overflow: hidden;
            background-color: #f1f1f1;
        }

        .tab button {
            background-color: inherit;
            float: left;
            border: none;
            outline: none;
            cursor: pointer;
            padding: 3px 22px;
            transition: 0.3s;
            font-size: 14px;
            padding: 20px;
        }

        .card-title {
            color: #fff;
            background-color: #01c0c8;
            padding: 20px;
        }

        .pdfBadge {
            float: left !important;
            color: #fff !important;
            background: #00c282 !important;
            padding: 4px 20px 4px 10px !important;
            margin-top: 0px !important;
            position: relative !important;
        }

        .pdfBadge:after {
            content: '';
            width: 0;
            height: 0;
            top: 0;
            position: absolute;
            right: 0;
            border-right: 13px solid #fff;
            border-top: 13px solid transparent;
            border-bottom: 13px solid transparent;
        }

        .tab button:hover {
            color: #fff;
            background-color: #343a40;
            border: 1px solid #343a40;
            transition: 2s;
            box-shadow: 0 5px 10px rgb(0 194 146);
        }

        .tab button.active {
            border: 1px solid #343a40;
            border-bottom: 2px solid white;
            background-color: #343a40;
            color: white;
        }

        .tab button.active2 {
            border: 1px solid #343a40;
            border-bottom: 2px solid white;
            background-color: #343a40;
            color: white;
        }

        .tabcontent {
            display: none;
            padding: 6px 12px;
            border: 1px solid #ccc;
            border-top: none;
        }

        .card {
            border: 1px solid #00c282;
            font: message-box;
            box-shadow: 0 0 5px #00c282;
        }

        thead tr th {
            font-weight: 700 !important;
            font-size: 18px;
        }
    </style>

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">@yield('title')</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active"><a href="{{ url('/clg_std_fee_list') }}">Student Fee List</a></li>
                </ol>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-2 offset-10 text-right"><a href="{{ url('/clg_std_create_fee') }}"
                        class="btn btn-clr">Create New Voucher</a></div>
            </div>
            <h5>Student ID: <span class="badge badge-success" style="font-weight: 600">{{ $get_student_data->id }}</span>
            </h5>
            <h5>Student Name: <span style="font-weight: 600">{{ $get_student_data->name }}</span></h5>
            <h5>Father Name: <span style="font-weight: 600">{{ $get_student_data->f_name }}</span></h5>

            <div class="tab">
                <button class="tablinks active2" onclick="openCity(event, 'pending_balance_tab')">Pending Balances</button>
                <button class="tablinks" onclick="openCity(event, 'voucher_history_tab')">Student Vouchers</button>
            </div>

            <div id="pending_balance_tab" class="tabcontent">
                <h4 class="card-title mt-3">Pending Balances</h4>
                <hr>
                <div class="table-responsive m-t-40">
                    <table class="display nowrap table table-hover table-striped table-bordered" cellspacing="0"
                        width="100%">
                        <thead class="thead-dark">
                            <tr>
                                <th style="text-align: end;">Balance</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td style="font-weight: 600;text-align: end;">{{ $p_balance_total }}</td>
                            </tr>

                        </tbody>
                    </table>
                </div>
            </div>

            <div id="voucher_history_tab" class="tabcontent">
                <h4 class="card-title mt-3">Vouchers History</h4>
                <hr>

                <div class="table-responsive m-t-40">
                    <table class="display nowrap table table-hover table-striped table-bordered" cellspacing="0"
                        width="100%">

                        @foreach ($clg_std_fees as $key => $clg_std_fee)
                            <thead class="thead-dark">
                                <tr>
                                    <th>Entry Date</th>
                                    <th>Student Id</th>
                                    <th> Month</th>
                                    <th>Account</th>
                                    <th>Amount </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td colspan="4">
                                        <a class="pdfBadge"
                                            href="{{ url('clg_std_fee_pdf') }}/{{ $clg_std_fee->voucher_no }}">{{ $clg_std_fee->voucher_no }}
                                        </a>
                                    </td>
                                    <td>
                                        @php
                                            $get_v_status = DB::table('clg_student_outstandings')
                                                ->where('voucher_no', $clg_std_fee->voucher_no)
                                                ->first();
                                            if ($get_v_status->status == 'Y') {
                                                $edit_option_show = false;
                                            } else {
                                                $edit_option_show = true;
                                            }

                                        @endphp

                                        @if ($edit_option_show == true)
                                            <a href="{{ url('clg_fee_detail_edit') }}/{{ $clg_std_fee->voucher_no }}"
                                                class="btn btn-warning">Edit</a>


                                            @if ($userRights == true)
                                                <a href="{{ url('clg_fee_detail_delete') }}/{{ $clg_std_fee->voucher_no }}"
                                                    class="btn btn-danger">Delete</a>
                                            @endif
                                        @endif

                                    </td>
                                </tr>
                                @php
                                    $get_voucher_detail = DB::select(
                                        "select clg_student_outstandings.voucher_no,clg_student_outstandings.month,clg_student_outstandings.receive_outstanding,clg_student_outstandings.balance_amount,
                                        clg_student_outstandings.std_id,clg_student_outstandings.total_outstanding,clg_fee_structures.name,
                                        clg_student_outstandings.created_at,clg_student_outstandings.receive_outstanding
                                        from clg_student_outstandings
                                        inner join clg_fee_structures on clg_student_outstandings.fee_head_id = clg_fee_structures.id
                                        where clg_student_outstandings.voucher_no ='" .
                                            $clg_std_fee->voucher_no .
                                            "' order by clg_student_outstandings.id asc",
                                    );
                                    $total = 0;
                                    $rec_total = 0;
                                    // $bal_total = 0;
                                @endphp

                                @foreach ($get_voucher_detail as $item)
                                    <tr>
                                        <td>{{ Carbon\Carbon::parse($item->created_at)->format('d-M-Y') }}</td>
                                        <td>{{ $item->std_id }}</td>
                                        <td>{{ $item->month }}</td>
                                        <td>{{ $item->name }}</td>
                                        <td>{{ $item->total_outstanding }}</td>
                                        @php
                                            $total += $item->total_outstanding;
                                            if ($item->receive_outstanding != null) {
                                                $rec_total = $item->receive_outstanding;
                                            } else {
                                                $rec_total = 0;
                                            }
                                            // $bal_total = $item->balance_amount;
                                        @endphp
                                    </tr>
                                @endforeach

                                <tr class="bg-success">
                                    <td style="font-weight: 700;">Total</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td style="font-weight: 700;">{{ $total }}</td>
                                </tr>
                                <tr>
                                    <td colspan="5"><span style="font-weight: 700;color: #006ed0;">Total Amount:</span>
                                        <span class="badge badge-success"
                                            style="font-weight: 600;">{{ $total }}</span>
                                        <span style="font-weight: 700;color: #006ed0;">Received amount:</span>
                                        <span class="badge badge-success"
                                            style="font-weight: 600;">{{ $rec_total }}</span>
                                        <span style="font-weight: 700;color: #006ed0;">Balance
                                            Amount:</span>
                                        <span class="badge badge-danger text-white"
                                            style="color: red;font-weight: 600;">{{ $total - $rec_total }}</span>
                                    </td>
                                </tr>
                            </tbody>
                        @endforeach
                    </table>
                </div>
            </div>

        </div>
    </div>

@endsection

@section('script')

    <script src="{{ asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>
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
            // Setup - add a text input to each footer cell
            $('#example23 tfoot th').each(function() {
                var title = $(this).text();
                $(this).html('<input type="text" placeholder="Search ' + title + '" />');
            });

        });

        // responsive table
        $('#config-table').DataTable({
            responsive: true
        });
        $('#example23').DataTable({
            initComplete: function() {
                // Apply the search
                this.api()
                    .columns()
                    .every(function() {
                        var that = this;

                        $('input', this.footer()).on('keyup change clear', function() {
                            if (that.search() !== this.value) {
                                that.search(this.value).draw();
                            }
                        });
                    });
            },
            responsive: true,
            dom: 'Bfrtip',
            buttons: [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]
        });
        $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass(
            'btn btn-primary mr-1');


        $('#pending_balance_tab').show();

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
