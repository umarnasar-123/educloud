<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Budgeted Admission Reports</title>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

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
            font-size: 10px;
        }

        .title2 {
            justify-content: center;
            align-items: center;
            text-align: center;
            margin-top: 20px;
        }

        .subtitle {
            font-weight: 300;
            font-size: 13px;
        }

        .sub-subtitle {
            font-weight: 300;
            font-size: 12px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            align-items: center;
            justify-content: center;
            margin-left: 5px;
            margin-top: 10px;
            font-size: 11px;
        }

        .info-grid div {
            text-align: left;
            margin-top: 15px;
            font-size: 11px;
        }

        .info-grid div:last-child {
            margin-top: 25px;
            font-size: 11px;
        }

        .table-container {
            overflow: hidden;
            text-align: center;
            width: 100%;
            margin-top: 2px;
            margin-left: 2px;
            margin-right: 2px
        }

        .table-container th {
            border: 1px solid black;
            padding: 3px;
            font-size: 11px;
        }

        .table-container td {
            border: 1px solid black;
            padding: 3px;
            font-size: 10px;
        }

        .table-container tfoot th {
            border: 2px solid black;
            font-size: 11px;
        }

        .table-container thead {
            font-size: 11px;
            background: #333f4f;
            color: #fff;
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
            font-size: 11px;
        }

        .remarks-p {
            border: 1px solid #000;
            padding: 10px;
            font-size: 11px;
            margin-top: 5px;
        }

        .border {
            border: 1px solid #000;
        }

        .title-bar {
            text-align: left !important;
        }

        .text-nowrap {
            white-space: nowrap !important;
        }
    </style>
</head>

<body>

    {{-- <div class="logo">
        @php
            $userutl = url('/public/assets/images/favicon.png');
        @endphp
        <img src="{{ $userutl }}" height="80px" width="80px" />
    </div> --}}

    <div class="title">
        <div class="title-bar">
            <span class="subtitle">HAMDARD UNIVERSITY</span>
            <br>
            <span class="sub-subtitle">Budgeted Admission Reports</span>
            <span style="font-size: 12px;font-weight: 600">For The Year ( {{ $budget_year }} )</span>
        </div>

        <div class="title-bar">
            <span class="sub-subtitle">Institute:</span>
            <span style="font-size: 12px;font-weight: 600">{{ $institute_name->institute_name }} (
                {{ $institute_name->institute_code }} )</span>
        </div>

        <div style="text-align: right;font-size:12px;"> Rs. in '000</div>
    </div>

    {{-- <div class="title1" style="margin-top:0px">
        <div>
            <span style="float:right;position:fixed"><strong>Print Date & Time:
                </strong>{{ date('y-m-d h:i:s') }}</span>
            <br>
        </div>
    </div> --}}

    <table class="table-container">

        <thead>
            <tr>
                <th class="text-nowrap">Programs</th>
                <th class="text-nowrap">Budget Fall</th>
                <th class="text-nowrap">Budget Spring</th>
                <th class="text-nowrap">Budget Admission</th>
                <th class="text-nowrap">Actual Fall</th>
                <th class="text-nowrap">Projected Spring</th>
                <th class="text-nowrap">Actual & Projected</th>
                <th class="text-nowrap">Increase</th>
                <th class="text-nowrap">Decrease</th>
                <th class="text-nowrap">Fee Fall</th>
                <th class="text-nowrap">Fee Spring</th>
                <th class="text-nowrap">Spring 1st Semester</th>
                <th class="text-nowrap">Total</th>
                <th class="text-nowrap">Surplus Fall</th>
                <th class="text-nowrap">Surplus Spring</th>
                {{-- <th>Budget Admission &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<br> {{ $budget_year }}</th> --}}
            </tr>
        </thead>

        <tbody>
            @php
                $totalBudgetFall = 0;
                $totalBudgetSpring = 0;
                $totalBudgetAdmisssion = 0;
                $totalActualFall = 0;
                $totalProjectedSpring = 0;
                $totalActualProjected = 0;
                $totalIncrease = 0;
                $totalDecrease = 0;
                $totalFeeFall = 0;
                $totalFeeSpring = 0;
                $totalSpring1stSemester = 0;
                $totalAmount = 0;
                $totalSurplusFall = 0;
                $totalSurplusSpring = 0;
            @endphp

            @foreach ($reportItems as $key => $item)
                <tr>
                    <td style="text-align: left; font-size: 9px !important;">
                        {{ ++$key }}. {{ $item->programs }}
                    </td>
                    <td class="budget_fall" style="text-align: right;">
                        {{ $item->budget_fall != 0 ? number_format($item->budget_fall) : '-' }}
                    </td>
                    <td class="budget_spring" style="text-align: right;">
                        {{ $item->budget_spring != 0 ? number_format($item->budget_spring) : '-' }}
                    </td>
                    <td class="budget_admission" style="text-align: right;">
                        {{ $item->budget_admission != 0 ? number_format($item->budget_admission) : '-' }}
                    </td>
                    <td class="actual_fall" style="text-align: right;">
                        {{ $item->actual_fall != 0 ? number_format($item->actual_fall) : '-' }}
                    </td>
                    <td class="projected_spring" style="text-align: right;">
                        {{ $item->projected_spring != 0 ? number_format($item->projected_spring) : '-' }}
                    </td>
                    <td class="actual_projected" style="text-align: right;">
                        {{ $item->actual_projected != 0 ? number_format($item->actual_projected) : '-' }}
                    </td>
                    <td class="increase" style="text-align: right;">
                        {{ $item->increase != 0 ? number_format($item->increase) : '-' }}
                    </td>
                    <td class="decrease" style="text-align: right;">
                        {{ $item->decrease != 0 ? number_format($item->decrease) : '-' }}
                    </td>
                    <td class="fee_fall" style="text-align: right;">
                        {{ $item->fee_fall != 0 ? number_format($item->fee_fall) : '-' }}
                    </td>
                    <td class="fee_spring" style="text-align: right;">
                        {{ $item->fee_spring != 0 ? number_format($item->fee_spring) : '-' }}
                    </td>
                    <td class="spring_1st_semester" style="text-align: right;">
                        {{ $item->spring_1st_semester != 0 ? number_format($item->spring_1st_semester) : '-' }}
                    </td>
                    <td class="total" style="text-align: right;">
                        {{ $item->total != 0 ? number_format($item->total) : '-' }}
                    </td>
                    <td class="surplus_fall" style="text-align: right;">
                        {{ $item->surplus_fall != 0 ? number_format($item->surplus_fall) : '-' }}
                    </td>
                    <td class="surplus_spring" style="text-align: right;">
                        {{ $item->surplus_spring != 0 ? number_format($item->surplus_spring) : '-' }}
                    </td>
                </tr>

                @php
                    $totalBudgetFall += $item->budget_fall;
                    $totalBudgetSpring += $item->budget_spring;
                    $totalBudgetAdmisssion += $item->budget_admission;
                    $totalActualFall += $item->actual_fall;
                    $totalProjectedSpring += $item->projected_spring;
                    $totalActualProjected += $item->actual_projected;
                    $totalIncrease += $item->increase;
                    $totalDecrease += $item->decrease;
                    $totalFeeFall += $item->fee_fall;
                    $totalFeeSpring += $item->fee_spring;
                    $totalSpring1stSemester += $item->spring_1st_semester;
                    $totalAmount += $item->total;
                    $totalSurplusFall += $item->surplus_fall;
                    $totalSurplusSpring += $item->surplus_spring;
                @endphp
            @endforeach

        </tbody>

        <tfoot>
            <tr style="background-color: #333f4f;">
                <td style="font-weight:bold;text-align: right;color: white;">Total</td>
                <td id="" style="font-weight:bold;text-align:left;color: white;">{{ $totalBudgetFall }}
                </td>
                <td id="" style="font-weight:bold;text-align:left;color: white;">{{ $totalBudgetSpring }}
                </td>
                <td id="" style="font-weight:bold;text-align:left;color: white;">{{ $totalBudgetAdmisssion }}
                </td>
                <td id="" style="font-weight:bold;text-align:left;color: white;">{{ $totalActualFall }}
                </td>
                <td id="" style="font-weight:bold;text-align:left;color: white;">{{ $totalProjectedSpring }}
                </td>
                <td id="" style="font-weight:bold;text-align:left;color: white;">{{ $totalActualProjected }}
                </td>
                <td id="" style="font-weight:bold;text-align:left;color: white;">{{ $totalIncrease }}
                </td>
                <td id="" style="font-weight:bold;text-align:left;color: white;">{{ $totalDecrease }}
                </td>
                <td id="" style="font-weight:bold;text-align:left;color: white;">{{ $totalFeeFall }}
                </td>
                <td id="" style="font-weight:bold;text-align:left;color: white;">{{ $totalFeeSpring }}
                </td>
                <td id="" style="font-weight:bold;text-align:left;color: white;">{{ $totalSpring1stSemester }}
                </td>
                <td id="" style="font-weight:bold;text-align:left;color: white;">{{ $totalAmount }}
                </td>
                <td id="" style="font-weight:bold;text-align:left;color: white;">{{ $totalSurplusFall }}
                </td>
                <td id="" style="font-weight:bold;text-align:left;color: white;">{{ $totalSurplusSpring }}
                </td>
            </tr>
        </tfoot>
    </table>
</body>

</html>
