<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Proposed Annual Budget Salaries Of Employees</title>
    <style>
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
        }

        .subtitle {
            font-weight: 300;
            font-size: 14px;
        }

        .sub-subtitle {
            font-weight: 300;
            font-size: 15px;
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

        .table-container_2 {
            overflow: hidden;
            text-align: center;
            width: 50%;
            font-size: 10px;
            margin-top: 2px;
            margin-left: 2px;
            margin-right: 2px
        }

        .table-container_2 th {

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
            margin-left: 20px;
            margin-right: 20px;
        }

        .signature {
            text-align: center;
            width: 30%;
        }

        .signature-name {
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

        .badge-danger {
            margin: 2px;
            padding: 3px;
            color: #fff;
            background-color: #e46a76;
        }

        .badge-success {
            margin: 2px;
            padding: 3px;
            color: #fff;
            background-color: #00c292;
            border-radius: 4px;
        }

        .badge-cyan {
            margin: 2px;
            padding: 3px;
            color: #fff;
            background-color: #01c0c8;
            border-radius: 4px;
            font-size: 12px;
        }

        .designBadge {
            float: left !important;
            color: #fff !important;
            background: #f5821e !important;
            padding: 4px 20px 4px 4px !important;
            margin-top: 0px !important;
            position: relative !important;
            font-size: 14px;
        }

        .designBadge:after {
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
            $get_date = DB::table('proposed_annual_budget_salaries')->where('id', $pabs[0]->id)->first();

        @endphp

        {{-- <img src="{{ $userutl }}" height="80px" width="80px"/> --}}
    </div>

    <div class="title">
        <div class="title-bar">
            <strong>BUDGET MANAGEMENT SYSTEM</strong>
            <br>
            <span class="subtitle">HAMDARD UNIVERSITY</span>
            <br>
            <span class="sub-subtitle">Proposed Annual Budget Salaries Of Employees</span>
            <span style="font-size: 12px;font-weight: 600">For The Year ({{ $get_date->budget_year }})</span>
        </div>

        <div class="border"></div>
    </div>

    <div class="title1" style="margin-top:10px">
        <div>

            <span>
                <strong>PABS No: </strong> <span class="badge-cyan fa-1p"> {{ $pabs[0]->id }}</span>
            </span>
            <span style="float:right;position:fixed"><strong>Date:
                </strong>{{ date('d-F-Y', strtotime($get_date->date)) }}</span>
            <br>
        </div>
    </div>

    <div class="title1">
        <div>
            <span><strong>Company: </strong>{{ $pabs[0]->company_code }} - {{ $pabs[0]->company_name }}</span>
            <span style="float:right;position:fixed"><strong>Print Date & Time:
                </strong>{{ date('y-m-d h:i:s') }}</span>
            <br>
        </div>
    </div>

    <div class="title1">
        <div>
            <span><strong>Institute:</strong> {{ $pabs[0]->institute }}</span>
            @if (isset($pabs[0]->department))
                <span style="float:right;position:fixed"><strong>Department: </strong>{{ $pabs[0]->department }}</span>
            @endif

            <br>
        </div>
    </div>

    <div class="title1">
        <div>
            <span><strong>Budget Group Account: </strong>{{ $pabs[0]->budget_group_acc }}</span>
            {{-- <span style="float:right;position:fixed"><strong>Budget Type: </strong>{{ $pabs[0]->budget_type }}</span> --}}
            <br>
        </div>
    </div>

    <div class="title1">
        <div>
            <span><strong>Budget Type: </strong> {{ $pabs[0]->budget_type }}</span>
            <span style="float:right;position:fixed"><strong>By: </strong>{{ auth()->user()->emp_name }} -
                {{ auth()->user()->emp_id }}</span>
        </div>
    </div>

    @php

        $pabs_listing_teaching = DB::select(
            "SELECT *
            FROM proposed_annual_budget_salaries_items a
                 WHERE pabs_id='" .
                $pabs[0]->id .
                "' and (SELECT category FROM employees WHERE emp_id=a.emp_id)='Teaching'
                 ORDER BY grade desc",
        );

        $pabs_listing_non_teaching = DB::select(
            "SELECT *
             FROM proposed_annual_budget_salaries_items a
                 WHERE pabs_id='" .
                $pabs[0]->id .
                "' and (SELECT category FROM employees WHERE emp_id=a.emp_id)='Non Teaching'
                 ORDER BY grade desc",
        );

    @endphp

    <table class="table-container">
        <thead>
            <tr>
                <th colspan="12" style="background-color: #333f4f;color:white;font-size: 12px;">Teaching</th>
            </tr>
            <tr>
                <th>S.No.</th>
                {{-- <th>PABS ID</th> --}}
                <th>ID</th>
                <th>Employee Name</th>
                <th>Grade</th>
                <th>Designation</th>
                <th>Monthly Gross Salary</th>
                <th>Increment Rate</th>
                <th>Total Increment</th>
                <th>After Increment</th>
                <th>Annual Gross Salary</th>
                <th>Remarks</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @php
                $total_amount = 0;
                $total_increment_n = 0;
                $total_gross_salary = 0;
                $total_after_increment = 0;
            @endphp
            @forelse ($pabs_listing_teaching as $key => $item)
                @php
                    $total_amount += $item->annual_gross_salary;
                    $total_increment_n += $item->total_increment;
                    $total_gross_salary += $item->gross_salary;
                    $total_after_increment += $item->after_increment;

                    $designation_name = $item->designation_id
                        ? DB::table('emp_designation')
                            ->where('designation_id', (int) $item->designation_id)
                            ->value('designation')
                        : '';
                    $get_emp = DB::table('employees')->where('emp_id', (int) $item->emp_id)->first();
                @endphp
                <tr>
                    <td>{{ ++$key }}</td>
                    {{-- <td>{{ $item->pabs_id }}</td> --}}
                    <td>{{ $item->emp_id }}</td>
                    <td style="text-align: left;">{{ $get_emp->emp_name ?? 'N/A' }}</td>
                    <td>{{ $item->grade }}</td>
                    <td style="text-align: left;">{{ $designation_name ?? '-' }}</td>
                    <td style="text-align: right;">{{ $item->gross_salary ? number_format($item->gross_salary) : '-' }}
                    </td>
                    <td>{{ $item->increment_rate }}%</td>
                    <td style="text-align: right;">
                        {{ $item->total_increment ? number_format($item->total_increment) : '-' }}</td>
                    <td style="text-align: right;">
                        {{ $item->after_increment ? number_format($item->after_increment) : '-' }}</td>
                    <td style="text-align: right;">
                        {{ $item->annual_gross_salary ? number_format($item->annual_gross_salary) : '-' }}</td>
                    <td>{{ $item->remarks ?? '-' }}</td>
                    <td class="status">
                        @if ($item->status == 'Active')
                            <span style="font-size: 11px; font-weight: 600;"
                                class="badge badge-success">{{ $item->status }}</span>
                        @else
                            <span style="font-size: 11px; font-weight: 600;"
                                class="badge badge-danger">{{ $item->status }}</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="12">No data found</td>
                </tr>
            @endforelse
            <tr style="background-color: #333f4f;">
                <td style="color: white;font-weight: 700;"></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td style="color: white;font-weight: 700;text-align:right">
                    {{ $total_gross_salary ? number_format($total_gross_salary) : '-' }}</td>
                <td></td>
                <td style="color: white;font-weight: 700;text-align:right">
                    {{ $total_increment_n ? number_format($total_increment_n) : '-' }}</td>
                <td style="color: white;font-weight: 700;text-align:right">
                    {{ $total_after_increment ? number_format($total_after_increment) : '-' }}</td>
                <td style="color: white;font-weight: 700;text-align:right">
                    {{ $total_amount ? number_format($total_amount) : '-' }}</td>
                <td></td>
                <td></td>
            </tr>
        </tbody>
    </table>


    <table class="table-container">
        <thead>
            <tr>
                <th colspan="12" style="background-color: #333f4f;color:white;font-size: 12px;">Non Teaching</th>
            </tr>
            <tr>
                <th>S.No.</th>
                {{-- <th>PABS ID</th> --}}
                <th>ID</th>
                <th>Employee Name</th>
                <th>Grade</th>
                <th>Designation</th>
                <th>Monthly Gross Salary</th>
                <th>Increment Rate</th>
                <th>Total Increment</th>
                <th>After Increment</th>
                <th>Annual Gross Salary</th>
                <th>Remarks</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @php
                $total_amount_1 = $total_amount;
                $total_amount = 0;
                $total_increment_n_1 = 0;
                $total_after_increment_1 = 0;
                $total_gross_salary_1 = 0;
            @endphp
            @forelse ($pabs_listing_non_teaching as $key => $item)
                @php
                    $total_amount += $item->annual_gross_salary;
                    $total_increment_n_1 += $item->total_increment;
                    $total_after_increment_1 += $item->after_increment;
                    $total_gross_salary_1 += $item->gross_salary;

                    $designation_name = $item->designation_id
                        ? DB::table('emp_designation')
                            ->where('designation_id', (int) $item->designation_id)
                            ->value('designation')
                        : '';
                    $get_emp = DB::table('employees')->where('emp_id', (int) $item->emp_id)->first();
                @endphp
                <tr>
                    <td>{{ ++$key }}</td>
                    {{-- <td>{{ $item->pabs_id }}</td> --}}
                    <td>{{ $item->emp_id }}</td>
                    <td style="text-align: left;">{{ $get_emp->emp_name ?? 'N/A' }}</td>
                    <td>{{ $item->grade }}</td>
                    <td style="text-align: left;">{{ $designation_name ?? '-' }}</td>
                    <td style="text-align: right;">{{ $item->gross_salary ? number_format($item->gross_salary) : '-' }}
                    </td>
                    <td>{{ $item->increment_rate }}%</td>
                    <td style="text-align: right;">
                        {{ $item->total_increment ? number_format($item->total_increment) : '-' }}</td>
                    <td style="text-align: right;">
                        {{ $item->after_increment ? number_format($item->after_increment) : '-' }}</td>
                    <td style="text-align: right;">
                        {{ $item->annual_gross_salary ? number_format($item->annual_gross_salary) : '-' }}</td>
                    <td>{{ $item->remarks ?? '-' }}</td>
                    <td class="status">
                        @if ($item->status == 'Active')
                            <span style="font-size: 11px; font-weight: 600;"
                                class="badge badge-success">{{ $item->status }}</span>
                        @else
                            <span style="font-size: 11px; font-weight: 600;"
                                class="badge badge-danger">{{ $item->status }}</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="12">No data found</td>
                </tr>
            @endforelse
            <tr style="background-color: #333f4f;">
                <td style="color: white;font-weight: 700;"></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td style="color: white;font-weight: 700;text-align:right">
                    {{ $total_gross_salary_1 ? number_format($total_gross_salary_1) : '-' }}</td>
                @php
                    $g_total_amount = $total_amount + $total_amount_1;
                    $g_total_increment_n = $total_increment_n + $total_increment_n_1;
                    $g_total_gross_salary = $total_gross_salary + $total_gross_salary_1;
                    $g_total_after_increment = $total_after_increment + $total_after_increment_1;
                @endphp
                <td></td>
                <td style="color: white;font-weight: 700;text-align:right">
                    {{ $total_increment_n_1 ? number_format($total_increment_n_1) : '-' }}</td>
                <td style="color: white;font-weight: 700;text-align:right">
                    {{ $total_after_increment_1 ? number_format($total_after_increment_1) : '-' }}</td>
                <td style="color: white;font-weight: 700;text-align:right">
                    {{ $total_amount ? number_format($total_amount) : '-' }}</td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td style="font-weight: 700;">Grand Total</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td style="font-weight: 700;text-align:right">
                    {{ $g_total_gross_salary ? number_format($g_total_gross_salary) : '-' }}</td>
                <td></td>
                <td style="font-weight: 700;text-align:right">
                    {{ $g_total_increment_n ? number_format($g_total_increment_n) : '-' }}</td>
                <td style="font-weight: 700;text-align:right">
                    {{ $g_total_after_increment ? number_format($g_total_after_increment) : '-' }}</td>
                <td style="font-weight: 700;text-align:right">
                    {{ $g_total_amount ? number_format($g_total_amount) : '-' }}</td>
                <td></td>
                <td></td>
            </tr>
        </tbody>
    </table>


    <table class="table-container_2">
        <thead>
            <tr>
                <th style="border-bottom: 1px solid black;">
                    Total No. of Teaching Staff
                </th>
                <th style="border-bottom: 1px solid black;">
                    {{ count($pabs_listing_teaching) > 0 ? count($pabs_listing_teaching) : '-' }}
                </th>
            </tr>
            <tr>
                <th style="border-top: 1px solid black; border-bottom: 1px solid black;">
                    Total No. of Non Teaching Staff
                </th>
                <th style="border-top: 1px solid black; border-bottom: 1px solid black;">
                    {{ count($pabs_listing_non_teaching) > 0 ? count($pabs_listing_non_teaching) : '-' }}
                </th>
            </tr>
            <tr>
                <th style="border-top: 1px solid black; border-bottom: 1px solid black;">
                    Total No. of Staff
                </th>
                <th style="border-top: 1px solid black; border-bottom: 1px solid black;">
                    {{ count($pabs_listing_non_teaching) + count($pabs_listing_teaching) > 0 ? count($pabs_listing_non_teaching) + count($pabs_listing_teaching) : '-' }}
                </th>
            </tr>
            <tr>
                <th style="border-top: 1px solid black;"></th>
                <th style="border-top: 1px solid black;"></th>
            </tr>
        </thead>
    </table>


</body>

</html>
