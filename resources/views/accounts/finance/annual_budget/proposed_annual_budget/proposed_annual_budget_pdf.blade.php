<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Proposed Annual Budget Capital & Other Expense</title>
    <style>
        /* Add your styles here */
        body {
            font-family: Arial, sans-serif;

        }

        .logo {
            position: absolute;
            margin-left: 10px;
            margin-top: -35px !important;
        }

        .title {
            display: flex;
            flex-direction: row;
            align-items: center;
            justify-content: center;
        }

        .title div {
            text-align: center;
            display: flex;
            flex-direction: column;
            margin-top: -2px;
        }

        .title strong {
            font-weight: 700;
        }

        .title1 {
            display: flex;
            justify-content: space-between;
            margin-top: 8px;
            font-size: 11px;
        }

        .title2 {
            justify-content: center;
            align-items: center;
            text-align: center;
            margin-top: 20px;
            /* font-size: 12px; */
        }

        .subtitle {
            font-weight: 300;
            font-size: 14px;
        }

        .sub-subtitle {
            font-weight: 300;
            font-size: 13px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            align-items: center;
            justify-content: center;
            margin-left: 5px;
            margin-top: 10px;
            font-size: 12px;
        }

        .info-grid div {
            text-align: left;
            margin-top: 15px;
            font-size: 12px;
        }

        .info-grid div:last-child {
            margin-top: 25px;
            font-size: 12px;
        }

        .table-container {
            /* border-collapse: collapse; */
            overflow: hidden;
            text-align: center;
            width: 100%;
            font-size: 10px;
            margin-top: 2px;
            margin-left: 2px;
            margin-right: 2px
        }

        .table-container th {
            border: 1px solid black;
            padding: 3px;
            font-size: 10px;
        }

        .table-container td {
            border: 1px solid black;
            padding: 3px;
            font-size: 10px;
        }

        .table-container tfoot th {
            border: 2px solid black;
            font-size: 10px;
        }

        .signature-container {
            display: flex;
            flex-direction: row;
            margin-top: 50px;
            /* justify-content: space-between;
        align-items: flex-end; */
            margin-left: 20px;
            margin-right: 20px;

            /* width: 80%; */
        }

        .signature {
            text-align: center;
            width: 30%;
        }

        .signature-name {
            /* font-size: 10px; */
            margin-top: 5px;
        }

        .remarks {
            margin-top: 20px;
            font-size: 10px;
        }

        .remarks-p {
            border: 1px solid #000;
            padding: 10px;
            font-size: 10px;
            margin-top: 5px;
        }

        .border {
            border: 1px solid #000;
        }
    </style>
</head>

<body>
    <div class="logo">
        @php
            $userutl = 'https://ums.hamdard.edu.pk/public/assets/images/logo-top.png';
            $headers = @get_headers($userutl);
            if (!$headers || strpos($headers[0], '404') !== false) {
                $userutl = 'http://localhost/public/assets/images/logo-top.png';
            }
            $get_date = DB::table('proposed_annual_budget')->where('id', $proposed_annual_budget_list[0]->id)->first();
        @endphp

        <img src="{{ $userutl }}" height="80px" width="80px" />
    </div>

    <div class="title">
        <div class="title-bar">
            <strong>BUDGET MANAGEMENT SYSTEM</strong>
            <br>
            <span class="subtitle">HAMDARD UNIVERSITY</span>
            <br>
            <span class="sub-subtitle">Proposed Annual Budget</span>
            <span style="font-size: 12px;font-weight: 600">For The Year ({{ $get_date->budget_year }})</span>
        </div>

        <div class="border"></div>
    </div>

    {{-- <div class="title1">
        <div>
            <span></span>
            <span style="float:right;position:fixed"><strong>Page: </strong> {{ 1 }}</span>
            <br>
        </div>
    </div> --}}

    <div class="title1" style="margin-top:10px">
        <div>

            <span>
                <strong>PABC No: </strong> {{ $proposed_annual_budget_list[0]->id }}
            </span>
            <span style="float:right;position:fixed"><strong>Date:
                </strong>{{ date('d-F-Y', strtotime($get_date->date)) }}</span>
            <br>
        </div>
    </div>

    {{-- <div class="title1">
        <div>
            <span><strong>Company: </strong>{{ $proposed_annual_budget_list[0]->company_code }} -
                {{ $proposed_annual_budget_list[0]->company_name }}</span>
            <span style="float:right;position:fixed"><strong>Print Date & Time:
                </strong>{{ date('y-m-d h:i:s') }}</span>
            <br>
        </div>
    </div> --}}
    {{-- <div class="title1">
        <div>
            <span><strong>Project:</strong> {{ $proposed_annual_budget_list[0]->project }}</span>
            <span style="float:right;position:fixed"><strong>By: </strong>{{ auth()->user()->emp_name }} -
                {{ auth()->user()->emp_id }}</span>
            <br>
        </div>
    </div> --}}
    {{-- <div class="title1">
        <div>
            <span><strong>Faculty:</strong> {{ $proposed_annual_budget_list[0]->faculty }}</span>
        </div>
    </div> --}}
    <div class="title1">
        <div>
            <span><strong>Institute:</strong> {{ $proposed_annual_budget_list[0]->institute }}</span>
            @if ($proposed_annual_budget_list[0]->institute == 'ADMINISTRATION')
                <span style="float:right;position:fixed"><strong>Department:
                    </strong>{{ $proposed_annual_budget_list[0]->department }}</span>
            @endif

            <br>
        </div>
    </div>
    <div class="title1">
        <div>
            <span><strong>Budget Group Account: </strong>{{ $proposed_annual_budget_list[0]->budget_group_acc }}</span>
            <span style="float:right;position:fixed"><strong>Budget Type:
                </strong>{{ $proposed_annual_budget_list[0]->budget_type }}</span>
            <br>
        </div>
    </div>
    {{-- @if (!empty($wtr->description))
        <div class="title1">
            <div>
                <span><strong>Descriptions:</strong> {{ $wtr->description }}</span>
            </div>
        </div>
    @endif --}}

    @php
        $proposed_annual_budget_inner_listing_new = DB::select(
            "SELECT
                 (SELECT department_name FROM acc_department WHERE department_code=a.department_code)
AS department,
                 (SELECT budget_group_acc FROM acc_budget_group_accounts WHERE budget_group_acc_code=a.budget_group_acc_code) AS budget_group_acc,
                 item_code,title_of_item,measurement_of_unit,quantity,per_qty_budget,total_budget_amount,specification_of_item,required_month,item_requirement
                 FROM proposed_annual_budget_items a
                 WHERE pab_id='" .
                $proposed_annual_budget_list[0]->id .
                "' and item_requirement='New'
                 ORDER BY id asc",
        );

        $proposed_annual_budget_inner_listing_replacement = DB::select(
            "SELECT
                 (SELECT department_name FROM acc_department WHERE department_code=a.department_code) AS department,
                 (SELECT budget_group_acc FROM acc_budget_group_accounts WHERE budget_group_acc_code=a.budget_group_acc_code) AS budget_group_acc,
                 item_code,title_of_item,measurement_of_unit,quantity,per_qty_budget,total_budget_amount,specification_of_item,required_month,item_requirement
                 FROM proposed_annual_budget_items a
                 WHERE pab_id='" .
                $proposed_annual_budget_list[0]->id .
                "' and item_requirement='Replacement'
                 ORDER BY id asc",
        );
    @endphp
    <table class="table-container">

        @if ($proposed_annual_budget_list[0]->budget_group_acc == 'FIXED ASSETS')


            <thead>
                <tr>
                    <th colspan="10" style="background-color: #333f4f;color:white;font-size: 12px;">Replacement</th>
                </tr>
                <tr>
                    <th>S.No.</th>
                    @if ($proposed_annual_budget_list[0]->institute != 'ADMINISTRATION')
                        <th>Department</th>
                    @endif
                    {{-- <th>Budget Group Account</th> --}}
                    <th>Item Code</th>
                    <th>Item</th>
                    <th>UOM</th>
                    <th>Quantity</th>
                    <th>Rate Per Qty</th>
                    <th>Total Budget Amount</th>
                    <th>Specification / Remarks</th>
                    <th>Required Month</th>
                    {{-- <th>Item Requirement</th> --}}
                </tr>
            </thead>
            <tbody>
                @php
                    $total_amount = 0;
                @endphp
                @foreach ($proposed_annual_budget_inner_listing_replacement as $key => $item)
                    @php
                        $total_amount += $item->total_budget_amount;
                    @endphp
                    <tr>
                        <td>{{ ++$key }}</td>
                        @if ($proposed_annual_budget_list[0]->institute != 'ADMINISTRATION')
                            <td>{{ $item->department }}</td>
                        @endif
                        {{-- <td>{{ $item->budget_group_acc }}</td> --}}
                        <td>{{ $item->item_code }}</td>
                        <td>{{ $item->title_of_item }}</td>
                        <td>{{ $item->measurement_of_unit }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td align="right">{{ number_format($item->per_qty_budget) }}</td>
                        <td align="right">{{ number_format($item->total_budget_amount) }}</td>
                        <td>{{ $item->specification_of_item }}</td>
                        <td>{{ date('F-Y', strtotime($item->required_month)) }}</td>
                        {{-- <td>{{ $item->item_requirement }}</td> --}}
                    </tr>
                @endforeach

                <tr style="background-color: #333f4f;">
                    <td style="color: white;font-weight: 700;"></td>
                    @if ($proposed_annual_budget_list[0]->institute != 'ADMINISTRATION')
                        <td></td>
                    @endif
                    {{-- <td></td> --}}
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td style="color: white;font-weight: 700;">{{ number_format($total_amount) }}</td>
                    <td></td>
                    <td></td>
                    {{-- <td></td> --}}
                </tr>
            </tbody>
            <thead>
                <tr>
                    <th colspan="10" style="background-color: #333f4f;color:white;font-size: 12px;">New</th>
                </tr>
                <tr>
                    <th>S.No.</th>
                    @if ($proposed_annual_budget_list[0]->institute != 'ADMINISTRATION')
                        <th>Department</th>
                    @endif
                    {{-- <th>Budget Group Account</th> --}}
                    <th>Item Code</th>
                    <th>Item</th>
                    <th>UOM</th>
                    <th>Quantity</th>
                    <th>Rate Per Qty</th>
                    <th>Total Budget Amount</th>
                    <th>Specification / Remarks</th>
                    <th>Required Month</th>
                    {{-- <th>Item Requirement</th> --}}
                </tr>
            </thead>
            <tbody>
                @php
                    $total_amount_1 = $total_amount;
                    $total_amount = 0;
                @endphp
                @foreach ($proposed_annual_budget_inner_listing_new as $key => $item)
                    @php
                        $total_amount += $item->total_budget_amount;
                    @endphp
                    <tr>
                        <td>{{ ++$key }}</td>
                        @if ($proposed_annual_budget_list[0]->institute != 'ADMINISTRATION')
                            <td align="left">{{ $item->department }}</td>
                        @endif
                        {{-- <td>{{ $item->budget_group_acc }}</td> --}}
                        <td>{{ $item->item_code }}</td>
                        <td align="left">{{ $item->title_of_item }}</td>
                        <td>{{ $item->measurement_of_unit }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td align="right">{{ number_format($item->per_qty_budget) }}</td>
                        <td align="right">{{ number_format($item->total_budget_amount) }}</td>
                        <td align="left">{{ $item->specification_of_item }}</td>
                        <td>{{ date('F-Y', strtotime($item->required_month)) }}</td>
                        {{-- <td>{{ $item->item_requirement }}</td> --}}
                    </tr>
                @endforeach

                <tr style="background-color: #333f4f;">
                    <td style="color: white;font-weight: 700;"></td>
                    @if ($proposed_annual_budget_list[0]->institute != 'ADMINISTRATION')
                        <td></td>
                    @endif
                    {{-- <td></td> --}}
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td style="color: white;font-weight: 700;">{{ number_format($total_amount) }}</td>
                    @php
                        $g_total_amount = $total_amount + $total_amount_1;
                    @endphp
                    <td></td>
                    <td></td>
                    {{-- <td></td> --}}
                </tr>

                <tr>
                    <td style="font-weight: 800;">Total</td>
                    @if ($proposed_annual_budget_list[0]->institute != 'ADMINISTRATION')
                        <td></td>
                    @endif
                    {{-- <td></td> --}}
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td style="font-weight: 800;">{{ number_format($g_total_amount) }}</td>
                    <td></td>
                    <td></td>
                    {{-- <td></td> --}}
                </tr>
            </tbody>
        @else
            <thead>
                <tr>
                    <th>S.No.</th>
                    @if ($proposed_annual_budget_list[0]->institute != 'ADMINISTRATION')
                        <th>Department</th>
                    @endif
                    {{-- <th>Budget Group Account</th> --}}
                    <th>Item Code</th>
                    <th>Item</th>
                    <th>UOM</th>
                    <th>Quantity</th>
                    <th>Rate Per Qty</th>
                    <th>Total Budget Amount</th>
                    <th>Specification / Remarks</th>
                    <th>Required Month</th>
                    {{-- <th>Item Requirement</th> --}}
                </tr>
            </thead>
            <tbody>
                @php
                    $total_amount = 0;
                @endphp
                @foreach ($proposed_annual_budget_inner_listing as $key => $item)
                    @php
                        $total_amount += $item->total_budget_amount;
                    @endphp
                    <tr>
                        <td>{{ ++$key }}</td>
                        @if ($proposed_annual_budget_list[0]->institute != 'ADMINISTRATION')
                            <td align="left">{{ $item->department }}</td>
                        @endif
                        {{-- <td>{{ $item->budget_group_acc }}</td> --}}
                        <td>{{ $item->item_code }}</td>
                        <td>{{ $item->title_of_item }}</td>
                        <td>{{ $item->measurement_of_unit }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td align="right">{{ number_format($item->per_qty_budget) }}</td>
                        <td align="right">{{ number_format($item->total_budget_amount) }}</td>
                        <td>{{ $item->specification_of_item }}</td>
                        <td>{{ date('F-Y', strtotime($item->required_month)) }}</td>
                        {{-- <td>{{ $item->item_requirement }}</td> --}}
                    </tr>
                @endforeach

                <tr style="background-color: #333f4f;">
                    <td style="color: white;font-weight: 700;">Total</td>
                    @if ($proposed_annual_budget_list[0]->institute != 'ADMINISTRATION')
                        <td></td>
                    @endif
                    {{-- <td></td> --}}
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td style="color: white;font-weight: 700;">{{ number_format($total_amount) }}</td>
                    <td></td>
                    <td></td>
                    {{-- <td></td> --}}
                </tr>
            </tbody>
        @endif
    </table>

    <div class="signature-container">
        <div class="title2">
            <span>_________________ </span>
            <span style="margin-left:57px">_________________ </span>
            <span style="margin-left:57px">_________________</span>
        </div>

        <div class="title2">
            <span style="margin-left:20px;font-size: 13px;">Prepared by</span>
            <span style="margin-left:127px;font-size: 13px;">Verified by</span>
            <span style="margin-left:120px;font-size: 13px;">Approved by HOD</span>
        </div>

    </div>

    {{-- <div class="signature-container">
        <div class="title2">
            <span>_________________ </span>
            <span style="margin-left:57px">_________________ </span>
            <span style="margin-left:57px">_________________</span>
        </div>

        <div class="title2">
            <span style="margin-left:40px">Prepaid by</span>
            <span style="margin-left:127px">Verified by</span>
            <span style="margin-left:120px">Approved by HOD</span>
        </div>
    </div> --}}

</body>

</html>
