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

        .insbadge {
            float: left !important;
            font-size: 10px;
            border-radius: 3px;
            color: #fff !important;
            background: #00c282 !important;
            padding: 6px !important;
            margin-top: 0px !important;
            position: relative !important;
        }

        /* .insbadge:after {
            content: '';
            width: 0;
            height: 0;
            top: 0;
            position: absolute;
            right: 0;
            border-right: 13px solid #fff;
            border-top: 13px solid transparent;
            border-bottom: 13px solid transparent;
        } */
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
        {{-- <div class="title-bar">
            <span class="sub-subtitle">Institute:</span>
            <span style="font-size: 12px;font-weight: 600">{{ $institute_name->institute_name }} (
                {{ $institute_name->institute_code }} )</span>
        </div> --}}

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
                <th class="text-nowrap">S.No</th>
                <th class="text-nowrap">Institute</th>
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
                $totalInstitute = 0;
                $totalPrograms = 0;
                $totalBudgetFall = 0;
                $totalBudgetSpring = 0;
                $totalBudgetAdmission = 0;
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

                // $reportItems = DB::table('annual_budget_admissions_items')->where('paba_id', $item->id)->get();

            @endphp

            @php
                // Pehle sare records ek hi query me fetch kar lo
                $reportItems = DB::table('annual_budget_admissions_items')->get()->groupBy('paba_id');
            @endphp

            @foreach ($reports as $key => $item)
                @php
                    $items = $reportItems[$item->id] ?? collect(); // Related records ko collect karo

                    // Extracting values as a single string using implode()
                    $programs = $items->pluck('programs')->filter()->implode('<br>');
                    $budgetFall = $items->pluck('budget_fall')->filter()->implode('<br>');
                    $budgetSpring = $items->pluck('budget_spring')->filter()->implode('<br>');
                    $budgetAdmission = $items->pluck('budget_admission')->filter()->implode('<br>');
                    $actualFall = $items->pluck('actual_fall')->filter()->implode('<br>');
                    $projectedSpring = $items->pluck('projected_spring')->filter()->implode('<br>');
                    $actualProjected = $items->pluck('actual_projected')->filter()->implode('<br>');
                    $increase = $items->pluck('increase')->filter()->implode('<br>');
                    $decrease = $items->pluck('decrease')->filter()->implode('<br>');
                    $feeFall = $items->pluck('fee_fall')->filter()->implode('<br>');
                    $feeSpring = $items->pluck('fee_spring')->filter()->implode('<br>');
                    $Spring1stSemester = $items->pluck('spring_1st_semester')->filter()->implode('<br>');
                    $total = $items->pluck('total')->filter()->implode('<br>');
                    $SurplusFall = $items->pluck('surplus_fall')->filter()->implode('<br>');
                    $SurplusSpring = $items->pluck('surplus_spring')->filter()->implode('<br>');

                    // Total Budget Calculation
                    $totalInstitute += $items->pluck('institute_code')->groupBy('institute_code')->count();
                    $totalPrograms += $items->pluck('programs')->count();
                    $totalBudgetFall += $items->sum('budget_fall');
                    $totalBudgetSpring += $items->sum('budget_spring');
                    $totalBudgetAdmission += $items->sum('budget_admission');
                    $totalActualFall += $items->sum('actual_fall');
                    $totalProjectedSpring += $items->sum('projected_spring');
                    $totalActualProjected += $items->sum('actual_projected');
                    $totalIncrease += $items->sum('increase');
                    $totalDecrease += $items->sum('decrease');
                    $totalFeeFall += $items->sum('fee_fall');
                    $totalFeeSpring += $items->sum('fee_spring');
                    $totalSpring1stSemester += $items->sum('spring_1st_semester');
                    $totalAmount += $items->sum('total');
                    $totalSurplusFall += $items->sum('surplus_fall');
                    $totalSurplusSpring += $items->sum('surplus_spring');
                @endphp
                <tr>
                    <td style="text-align: left; font-size: 9px !important;">
                        {{ $key + 1 }}
                    </td>
                    <td style="text-align: left; font-size: 9px !important;">
                        <span class="insbadge">{{ $items->first()->institute_code ?? '' }}</span>
                    </td>
                    <td class="programs" style="text-align: right;">
                        {!! $programs !!}
                    </td>
                    <td class="budget_fall" style="text-align: right;">
                        {!! $budgetFall !!}
                    </td>
                    <td class="budget_spring" style="text-align: right;">
                        {!! $budgetSpring !!}
                    </td>
                    <td class="budget_admission" style="text-align: right;">
                        {!! $budgetAdmission !!}
                    </td>
                    <td class="budget_admission" style="text-align: right;">
                        {!! $actualFall !!}
                    </td>
                    <td class="budget_admission" style="text-align: right;">
                        {!! $projectedSpring !!}
                    </td>
                    <td class="budget_admission" style="text-align: right;">
                        {!! $actualProjected !!}
                    </td>
                    <td class="budget_admission" style="text-align: right;">
                        {!! $increase !!}
                    </td>
                    <td class="budget_admission" style="text-align: right;">
                        {!! $decrease !!}
                    </td>
                    <td class="budget_admission" style="text-align: right;">
                        {!! $feeFall !!}
                    </td>
                    <td class="budget_admission" style="text-align: right;">
                        {!! $feeSpring !!}
                    </td>
                    <td class="budget_admission" style="text-align: right;">
                        {!! $Spring1stSemester !!}
                    </td>
                    <td class="budget_admission" style="text-align: right;">
                        {!! $total !!}
                    </td>
                    <td class="budget_admission" style="text-align: right;">
                        {!! $SurplusFall !!}
                    </td>
                    <td class="budget_admission" style="text-align: right;">
                        {!! $SurplusSpring !!}
                    </td>
                </tr>

                @php
                    $maxPrograms = DB::table('annual_budget_admissions_items')
                        ->where('institute_code', $item->institute_code)
                        ->count();

                    $maxBudgetFall = DB::table('annual_budget_admissions_items')
                        ->where('institute_code', $item->institute_code)
                        ->sum('budget_fall');

                    $maxBudgetSpirng = DB::table('annual_budget_admissions_items')
                        ->where('institute_code', $item->institute_code)
                        ->sum('budget_spring');

                    $maxBudgetAdmission = DB::table('annual_budget_admissions_items')
                        ->where('institute_code', $item->institute_code)
                        ->sum('budget_admission');

                    $maxActualFall = DB::table('annual_budget_admissions_items')
                        ->where('institute_code', $item->institute_code)
                        ->sum('actual_fall');

                    $maxProjectedSpring = DB::table('annual_budget_admissions_items')
                        ->where('institute_code', $item->institute_code)
                        ->sum('projected_spring');

                    $maxActualProjected = DB::table('annual_budget_admissions_items')
                        ->where('institute_code', $item->institute_code)
                        ->sum('actuaL_projected');

                    $maxIncrease = DB::table('annual_budget_admissions_items')
                        ->where('institute_code', $item->institute_code)
                        ->sum('increase');

                    $maxDecrease = DB::table('annual_budget_admissions_items')
                        ->where('institute_code', $item->institute_code)
                        ->sum('Decrease');

                    $maxFeeFall = DB::table('annual_budget_admissions_items')
                        ->where('institute_code', $item->institute_code)
                        ->sum('fee_fall');

                    $maxFeeSpring = DB::table('annual_budget_admissions_items')
                        ->where('institute_code', $item->institute_code)
                        ->sum('fee_spring');

                    $maxSpring1stSemester = DB::table('annual_budget_admissions_items')
                        ->where('institute_code', $item->institute_code)
                        ->sum('spring_1st_semester');

                    $maxTotal = DB::table('annual_budget_admissions_items')
                        ->where('institute_code', $item->institute_code)
                        ->sum('total');

                    $maxSurplusFall = DB::table('annual_budget_admissions_items')
                        ->where('institute_code', $item->institute_code)
                        ->sum('surplus_fall');

                    $maxSurplusSpring = DB::table('annual_budget_admissions_items')
                        ->where('institute_code', $item->institute_code)
                        ->sum('surplus_spring');

                @endphp

                <tr style="background-color: #000;color:#fff ;font-weight:bold;text-align:right;color: white;">
                    <td></td>
                    <td></td>
                    <td>{{ $maxPrograms }}</td>
                    <td>{{ $maxBudgetFall }}</td>
                    <td>{{ $maxBudgetSpirng }}</td>
                    <td>{{ $maxBudgetAdmission }}</td>
                    <td>{{ $maxActualFall }}</td>
                    <td>{{ $maxProjectedSpring }}</td>
                    <td>{{ $maxActualProjected }}</td>
                    <td>{{ $maxIncrease }}</td>
                    <td>{{ $maxDecrease }}</td>
                    <td>{{ $maxFeeFall }}</td>
                    <td>{{ $maxFeeSpring }}</td>
                    <td>{{ $maxSpring1stSemester }}</td>
                    <td>{{ $maxTotal }}</td>
                    <td>{{ $maxSurplusFall }}</td>
                    <td>{{ $maxSurplusSpring }}</td>
                </tr>
            @endforeach


            {{-- @foreach ($reports as $key => $item)
                @php
                    $reportItems = DB::table('annual_budget_admissions_items')->where('paba_id', $item->id)->get();
                @endphp
                <tr>
                    <td style="text-align: left; font-size: 9px !important;">
                        {{ ++$key }}. {{ $reportItems->first()->institute_code ?? '' }}
                    </td>
                    <td class="programs" id="programs{{ $key }}" style="text-align: right;">
                        {{ 'P' ?? '' }}
                    </td>
                    <td class="budget_fall" id="budget_fall{{ $key }}" style="text-align: right;">
                        @foreach ($reportItems as $innerItem)
                            {{ $innerItem->budget_fall ?? '' }}<br>
                            @php
                                $totalBudgetFall += $innerItem->budget_fall;
                            @endphp
                        @endforeach
                    </td>
                    <td class="budget_spring" id="budget_spring{{ $key }}" style="text-align: right;">
                        @foreach ($reportItems as $innerItem)
                            {{ $innerItem->budget_spring ?? '' }}<br>
                            @php
                                $totalBudgetSpring += $innerItem->budget_spring;
                            @endphp
                        @endforeach
                    </td>
                    <td class="budget_admission" id="budget_admission{{ $key }}" style="text-align: right;">
                        @foreach ($reportItems as $innerItem)
                            {{ $innerItem->budget_admission ?? '' }}<br>
                            @php
                                $totalBudgetAdmission += $innerItem->budget_admission;
                            @endphp
                        @endforeach
                    </td>
                    <td class="actual_fall" id="actual_fall{{ $key }}" style="text-align: right;">
                        @foreach ($reportItems as $innerItem)
                            {{ $innerItem->actual_fall ?? '' }}<br>
                            @php
                                $totalActualFall += $innerItem->actual_fall;
                            @endphp
                        @endforeach
                    </td>
                    <td class="projected_spring" id="projected_spring{{ $key }}" style="text-align: right;">
                        @foreach ($reportItems as $innerItem)
                            {{ $innerItem->projected_spring ?? '' }}<br>
                            @php
                                $totalProjectedSpring += $innerItem->projected_spring;
                            @endphp
                        @endforeach
                    </td>
                    <td class="actual_projected" id="actual_projected{{ $key }}" style="text-align: right;">
                        @foreach ($reportItems as $innerItem)
                            {{ $innerItem->actual_projected ?? '' }}<br>
                            @php
                                $totalActualProjected += $innerItem->actual_projected;
                            @endphp
                        @endforeach
                    </td>
                    <td class="increase" id="increase{{ $key }}" style="text-align: right;">
                        @foreach ($reportItems as $innerItem)
                            {{ $innerItem->increase ?? '' }}<br>
                            @php
                                $totalIncrease += $innerItem->increase;
                            @endphp
                        @endforeach
                    </td>
                    <td class="decrease" id="decrease{{ $key }}" style="text-align: right;">
                        @foreach ($reportItems as $innerItem)
                            {{ $innerItem->decrease ?? '' }}<br>
                            @php
                                $totalDecrease += $innerItem->decrease;
                            @endphp
                        @endforeach
                    </td>
                    <td class="fee_fall" id="fee_fall{{ $key }}" style="text-align: right;">
                        @foreach ($reportItems as $innerItem)
                            {{ $innerItem->fee_fall ?? '' }}<br>
                            @php
                                $totalFeeFall += $innerItem->fee_fall;
                            @endphp
                        @endforeach
                    </td>
                    <td class="fee_spring" id="fee_spring{{ $key }}" style="text-align: right;">
                        @foreach ($reportItems as $innerItem)
                            {{ $innerItem->fee_spring ?? '' }}<br>
                            @php
                                $totalFeeSpring += $innerItem->fee_spring;
                            @endphp
                        @endforeach
                    </td>
                    <td class="spring_1st_semester" id="spring_1st_semester{{ $key }}"
                        style="text-align: right;">
                        @foreach ($reportItems as $innerItem)
                            {{ $innerItem->spring_1st_semester ?? '' }}<br>
                            @php
                                $totalSpring1stSemester += $innerItem->spring_1st_semester;
                            @endphp
                        @endforeach
                    </td>
                    <td class="total" id="total{{ $key }}" style="text-align: right;">
                        @foreach ($reportItems as $innerItem)
                            {{ $innerItem->total ?? '' }}<br>
                            @php
                                $totalAmount += $innerItem->total;
                            @endphp
                        @endforeach
                    </td>
                    <td class="surplus_fall" id="surplus_fall{{ $key }}" style="text-align: right;">
                        @foreach ($reportItems as $innerItem)
                            {{ $innerItem->surplus_fall ?? '' }}<br>
                            @php
                                $totalSurplusFall += $innerItem->surplus_fall;
                            @endphp
                        @endforeach
                    </td>
                    <td class="surplus_spring" id="surplus_spring{{ $key }}" style="text-align: right;">
                        @foreach ($reportItems as $innerItem)
                            {{ $innerItem->surplus_spring ?? '' }}<br>
                            @php
                                $totalSurplusSpring += $innerItem->surplus_spring;
                            @endphp
                        @endforeach
                    </td>
                </tr>
            @endforeach --}}

        </tbody>

        <tfoot>
            <tr style="background-color: #333f4f;">
                <td style="font-weight:bold;text-align: right;color: white;">Total</td>
                <td id="" style="font-weight:bold;text-align:right;color: white;">{{ $totalInstitute }}
                </td>
                <td id="" style="font-weight:bold;text-align:right;color: white;">{{ $totalPrograms }}
                </td>
                <td id="" style="font-weight:bold;text-align:right;color: white;">{{ $totalBudgetFall }}
                </td>
                <td id="" style="font-weight:bold;text-align:right;color: white;">{{ $totalBudgetSpring }}
                </td>
                <td id="" style="font-weight:bold;text-align:right;color: white;">{{ $totalBudgetAdmission }}
                </td>
                <td id="" style="font-weight:bold;text-align:right;color: white;">{{ $totalActualFall }}
                </td>
                <td id="" style="font-weight:bold;text-align:right;color: white;">{{ $totalProjectedSpring }}
                </td>
                <td id="" style="font-weight:bold;text-align:right;color: white;">{{ $totalActualProjected }}
                </td>
                <td id="" style="font-weight:bold;text-align:right;color: white;">{{ $totalIncrease }}
                </td>
                <td id="" style="font-weight:bold;text-align:right;color: white;">{{ $totalDecrease }}
                </td>
                <td id="" style="font-weight:bold;text-align:right;color: white;">{{ $totalFeeFall }}
                </td>
                <td id="" style="font-weight:bold;text-align:right;color: white;">{{ $totalFeeSpring }}
                </td>
                <td id="" style="font-weight:bold;text-align:right;color: white;">
                    {{ $totalSpring1stSemester }}
                </td>
                <td id="" style="font-weight:bold;text-align:right;color: white;">{{ $totalAmount }}
                </td>
                <td id="" style="font-weight:bold;text-align:right;color: white;">{{ $totalSurplusFall }}
                </td>
                <td id="" style="font-weight:bold;text-align:right;color: white;">{{ $totalSurplusSpring }}
                </td>
            </tr>
        </tfoot>
    </table>
</body>

</html>
