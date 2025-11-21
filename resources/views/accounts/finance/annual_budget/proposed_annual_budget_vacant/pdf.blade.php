<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Proposed Annual Budget For New Hiring Positions</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        .logo {
            position: absolute;
            margin-left: 10px;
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
            margin-top: 15px;
        }

        .title strong {
            font-weight: 700;
        }

        .title1 {
            display: flex;
            justify-content: space-between;
            margin-top: 10px;
            font-size: 12px;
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
            overflow: hidden;
            text-align: center;
            width: 100%;
            font-size: 10px;
            margin-top: 15px;
            margin-left: 2px;
            margin-right: 2px
        }

        .table-container th {
            border: 1px solid black;
            padding: 5px;
            font-size: 10px;
        }

        .table-container td {
            border: 1px solid black;
            padding: 5px;
            font-size: 10px;
        }

        .table-container tfoot th {
            border: 2px solid black;
            font-size: 10px;
        }

        .signature-container {
            display: flex;
            flex-direction: row;
            margin-top: 100px;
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

        .footer {
            position: absolute;
            bottom: 0;
            left: 0;
            margin: 20px;
        }

        .title {
            display: table;
            width: 100%;
        }

        .title-item {
            display: table-cell;
            padding: 10px;
        }

        .subtitle {
            font-size: 11px;
            padding: 0px;
            margin: 0px;
            font-weight: 300;
        }

        .grid-container {
            display: table;
            width: 100%;
        }

        .grid-item {
            display: table-cell;
            border: 1px solid #000;
            padding: 10px;
        }

        .badge-danger {
            padding: 3px;
            color: #fff;
            background-color: #e46a76;
        }

        .badge-success {
            padding: 3px;
            color: #fff;
            background-color: #00c292;
            border-radius: 4px;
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
        @endphp

        {{-- <img src="{{ $userutl }}" height="80px" width="80px" /> --}}
    </div>

    <div class="title">
        <div class="title-bar">
            <strong>BUDGET MANAGEMENT SYSTEM</strong>
            <br>
            <span class="subtitle">HAMDARD UNIVERSITY</span>
            <br>
            <span class="sub-subtitle">Proposed Annual Budget For New Hiring Position</span>
        </div>

        <div class="border"></div>
    </div>

    <div class="title1">
        <div>
            <span></span>
            <span style="float:right;position:fixed"><strong>Page: </strong> {{ 1 }}</span>
            <br>
        </div>
    </div>

    <div class="title1" style="margin-top:10px">
        <div>
            @php
                $dateTime = new DateTime($pabvp->date);
                // Format date as desired (day-month-year)
                $formattedDate = $dateTime->format('d-M-Y');
                $date = date('y-m-d h:i:s');
            @endphp
            <span>
                <strong>PABVP No: </strong> {{ $pabvp->id }}
            </span>
            <span style="float:right;position:fixed"><strong>Date: </strong>{{ $formattedDate }}</span>
            <br>
        </div>
    </div>

    <div class="title1">
        <div>
            <span><strong>Company: </strong>{{ $pabvp->company_name }} - {{ $pabvp->company_code }}</span>
            <span style="float:right;position:fixed"><strong>Print Date & Time: </strong>{{ $date }}</span>
            <br>
        </div>
    </div>

    <div class="title1">
        <div>
            <span><strong>Institute: </strong>{{ $pabvp->institute_name }} - {{ $pabvp->institute_code }}</span>
            <span style="float:right;position:fixed"><strong>By: </strong>{{ $pabvp->emp_name }} -
                {{ $pabvp->emp_id }}</span>
            <br>
        </div>
    </div>


    @if (!empty($pabvp->department_code))
        <div class="title1">
            @php
                $get_dept_name = DB::table('acc_department')
                    ->where('department_code', $pabvp->department_code)
                    ->first();
            @endphp

            <div>
                <span><strong>Department: </strong>{{ $pabvp->department_code }} - @if (isset($get_dept_name))
                        {{ $get_dept_name->department_name }}
                    @endif
                </span>
                <br>
            </div>
        </div>
    @endif


    @php
        $pabvp_t = DB::table('proposed_annual_budget_vacant_items as pabvi')
            ->join('acc_department as ad', 'ad.department_code', '=', 'pabvi.department_id')
            ->where('pabvi.pabvp_id', $pabvp->id)
            ->where('pabvi.nature_position', 'Teaching')
            ->orderby('grade', 'desc')
            ->get();
    @endphp

    <table class="table-container">
        <thead>
            <tr>
                <th style="text-align: center" colspan="11">Teaching</th>
            </tr>
            <tr>
                <th>S.No.</th>
                <th>Department</th>
                <th>Required Position</th>
                <th>Grade</th>
                <th>Nature Position</th>
                <th>Month Salary</th>
                <th>No. Of Position</th>
                <th>No. Of Budget</th>
                <th>Total Annual Budget</th>
                <th>Remarks</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>

            @php
                $total_month_salary = 0;
                $t_total_annua_budget = 0;
                $no_of_position = 0;
            @endphp
            @forelse ($pabvp_t as $index => $item)
                @php
                    $total_month_salary += $item->month_salary;
                    $t_total_annua_budget += $item->total_annua_budget;
                    $no_of_position += $item->no_of_position;
                @endphp
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td style="text-align: left;">{{ $item->department_name ?? 'Null' }} -
                        {{ $item->department_id ?? 'Null' }}</td>
                    <td style="text-align: left;">{{ $item->required_position }}</td>
                    <td>{{ $item->grade }}</td>
                    <td>{{ $item->nature_position }}</td>
                    <td style="text-align: right;">
                        {{ $item->month_salary > 0 ? number_format($item->month_salary) : '-' }}
                    </td>
                    <td>
                        {{ $item->no_of_position > 0 ? $item->no_of_position : '-' }}
                    </td>
                    <td>
                        {{ $item->no_of_budget > 0 ? $item->no_of_budget : '-' }}
                    </td>
                    <td style="text-align: right;">
                        {{ $item->total_annua_budget > 0 ? number_format($item->total_annua_budget) : '-' }}
                    </td>
                    <td>
                        {{ $item->remarks ? $item->remarks : '-' }}
                    </td>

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
                    <td colspan="11">No data found</td>
                </tr>
            @endforelse

            <tr>
                <td style="font-weight: bold;">Total</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td style="font-weight: bold;text-align: right;">
                    {{ $total_month_salary > 0 ? number_format($total_month_salary) : '-' }}
                </td>
                <td style="font-weight: bold;">
                    {{ $no_of_position > 0 ? $no_of_position : '-' }}
                </td>
                <td></td>
                <td style="font-weight: bold;text-align: right;">
                    {{ $t_total_annua_budget > 0 ? number_format($t_total_annua_budget) : '-' }}
                </td>
                <td></td>
                <td></td>
            </tr>

        </tbody>
    </table>



    <table class="table-container">
        <thead>
            <tr>
                <th style="text-align: center" colspan="11">Non Teaching</th>
            </tr>
            <tr>
                <th>S.No.</th>
                <th>Department</th>
                <th>Required Position</th>
                <th>Grade</th>
                <th>Nature Position</th>
                <th>Month Salary</th>
                <th>No. Of Position</th>
                <th>No. Of Budget</th>
                <th>Total Annual Budget</th>
                <th>Remarks</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>

            @php
                $total_month_salary = 0;
                $t_total_annua_budget = 0;
                $no_of_position = 0;
            @endphp
            @forelse ($pabvp->items as $index => $item)
                @php
                    $total_month_salary += $item->month_salary;
                    $t_total_annua_budget += $item->total_annua_budget;
                    $no_of_position += $item->no_of_position;
                @endphp
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    {{-- <td>{{ $item->department_name }} - {{ $item->department_id }}</td> --}}
                    <td style="text-align: left;">{{ $item->department_name ?? 'Null' }} -
                        {{ $item->department_id ?? 'Null' }}</td>
                    <td style="text-align: left;">{{ $item->required_position }}</td>
                    <td>{{ $item->grade }}</td>
                    <td>{{ $item->nature_position }}</td>
                    <td style="text-align: right;">
                        {{ $item->month_salary > 0 ? number_format($item->month_salary) : '-' }}
                    </td>
                    <td>
                        {{ $item->no_of_position > 0 ? $item->no_of_position : '-' }}
                    </td>
                    <td>
                        {{ $item->no_of_budget > 0 ? $item->no_of_budget : '-' }}
                    </td>
                    <td style="text-align: right;">
                        {{ $item->total_annua_budget > 0 ? number_format($item->total_annua_budget) : '-' }}
                    </td>
                    <td>
                        {{ $item->remarks }}
                    </td>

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
                    <td colspan="11">No data found</td>
                </tr>
            @endforelse

            <tr>
                <td style="font-weight: bold;">Total</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td style="font-weight: bold;text-align: right;">
                    {{ $total_month_salary > 0 ? number_format($total_month_salary) : '-' }}
                </td>
                <td style="font-weight: bold;">
                    {{ $no_of_position > 0 ? $no_of_position : '-' }}
                </td>
                <td></td>
                <td style="font-weight: bold;text-align: right;">
                    {{ $t_total_annua_budget > 0 ? number_format($t_total_annua_budget) : '-' }}
                </td>
                <td></td>
                <td></td>
            </tr>

        </tbody>
    </table>

    {{-- <div class="signature-container">
        <div class="title2">

            <span>_________________ </span>
            <span style="margin-left:57px">_________________ </span>
            <span style="margin-left:57px">_________________</span>
        </div>
        <div class="title2">

            <span style="margin-left:40px">Prepared by</span>
            <span style="margin-left:127px">Verified by</span>
            <span style="margin-left:120px">Approved by HOD</span>
        </div>
    </div> --}}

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
