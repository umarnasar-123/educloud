<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Collection & Disbursements</title>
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
    </style>
</head>

<body>
    <div class="logo">

        {{-- @php
            $userutl = url('/public/assets/images/favicon.png');
        @endphp --}}

        {{-- <img src="{{ $userutl }}" height="80px" width="80px" /> --}}
    </div>

    @php
        $get_budget_year_name = DB::table('acc_financial_year')
            ->where('FINANCIAL_YEAR', $report->budget_year)
            ->first();
        $get_budget_year_name_1 = $get_budget_year_name->financial_year;
        if ($report->budget_year=="2023-24") {
            $head_t_show="Actual";
        }else {
            $head_t_show="Budgeted";
        }
    @endphp

    <div class="title">

        <div class="title-bar" style="text-align: left;">
            <span class="subtitle">HAMDARD UNIVERSITY</span>
            <br>
            <span class="sub-subtitle"></span>
            <span style="font-size: 12px;font-weight: 600">
                @php
                $institute = DB::table('acc_institute')->where('institute_code', $report->institute_code)->first();
           @endphp
           {{ $institute->institute_name }}
                <br>
                Collection & Disbursements {{ $head_t_show }} For The Year ({{ $get_budget_year_name_1 }}) 
           
            </span>
        </div>

        <div style="text-align: right;font-size:12px;"> Rs. in '000</div>
    </div>


    @php
    $totalAudited = 0;
    $totalBudget = 0;
    $totalActual = 0;
    $totalProjected = 0;
    $totalActualProjected = 0;
    $totalSurplus = 0;
@endphp
    <table class="table-container">

        <thead>
            <tr>
                <th>Details</th>
                <th>Audited <br>
                    
                    2023-2024</th>
                <th>Budget &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<br> {{ $get_budget_year_name_1 }}</th>
                <th>Actual  {{ date('d-M-y', strtotime($report->from_date)) }} <br> to
                    {{ date('d-M-Y', strtotime($report->to_date)) }}</th>
                <th>Projected</th>
                <th>Actual + Projected</th>
                <th>Surplus / (Deficit)</th>
                <th>Budget <br> Utilization In %</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td style="text-align: left; font-size: 11px !important;">Total Income</td>
                <td class="other_expenses_projected" style="text-align: right;" id="other_expenses_budget_ext010">
                    {{ $report->total_income_audited != 0 ? number_format($report->total_income_audited / 1000) : '-' }}
                </td>
                <td class="other_expenses_projected" style="text-align: right;" id="other_expenses_budget_ext010">
                    {{ $report->total_income_budget != 0 ? number_format($report->total_income_budget / 1000) : '-' }}
                </td>
                <td class="other_expenses_projected" style="text-align: right;" id="other_expenses_actual_ext010">
                    {{ $report->total_income_actual != 0 ? number_format($report->total_income_actual / 1000) : '-' }}
                </td>
                <td class="other_expenses_projected" style="text-align: right;" id="other_expenses_projected_ext010">
                    {{ $report->total_income_projected != 0 ? number_format($report->total_income_projected / 1000) : '-' }}
                </td>
                <td style="text-align: right;" id="other_expenses_actual_projected_ext010">
                    {{ $report->total_income_actual_projected != 0 ? number_format($report->total_income_actual_projected / 1000) : '-' }}
                </td>
                <td style="text-align: right;" id="other_expenses_surplus_ext010">
                    {{ ($report->total_income_actual_projected - $report->total_income_budget) != 0 ? number_format(($report->total_income_actual_projected - $report->total_income_budget) / 1000) : '-' }}
                    {{-- {{ ($report->total_income_actual_projected - $report->total_income_budget) != 0 ? number_format(($report->total_income_budget - $report->total_income_actual_projected) / 1000) : '-' }} --}}
                </td>
                <td row_index="ext010" id="other_expenses_utilized">
                    {{ $report->total_income_utilized != 0 ? $report->total_income_utilized : '-' }}
                </td>
            </tr>
            

            <tr>
                <td style="text-align: left; font-size: 11px !important;" class="other_expenses_projected">
                    (a) Salary <br>
                    Salaries and Allowances - Existing <br>
                    Salaries and Allowances - New Hiring <br>
                    Visiting Faculty/Trainee/HU P.F.
                </td>
                <td class="other_expenses_projected" style="text-align: right;" id="other_expenses_budget_ext01">
                    <br>
                    {{ $report->salaries_allowances_existing_audited != 0 ? number_format($report->salaries_allowances_existing_audited / 1000) : '-' }} <br>
                    {{ $report->salaries_allowances_vacant_audited != 0 ? number_format($report->salaries_allowances_vacant_audited / 1000) : '-' }} <br>
                    {{ $report->salaries_allowances_other_audited != 0 ? number_format($report->salaries_allowances_other_audited / 1000) : '-' }}
                </td>
                <td class="other_expenses_projected" style="text-align: right;" id="other_expenses_budget_ext01">
                    <br>
                    {{ $report->salaries_allowances_existing_budget != 0 ? number_format($report->salaries_allowances_existing_budget / 1000) : '-' }} <br>
                    {{ $report->salaries_allowances_vacant_budget != 0 ? number_format($report->salaries_allowances_vacant_budget / 1000) : '-' }} <br>
                    {{ $report->salaries_allowances_other_budget != 0 ? number_format($report->salaries_allowances_other_budget / 1000) : '-' }}
                </td>
                <td class="other_expenses_projected" style="text-align: right;" id="other_expenses_actual_ext01">
                    <br>
                    {{ $report->salaries_allowances_existing_actual != 0 ? number_format($report->salaries_allowances_existing_actual / 1000) : '-' }} <br>
                    {{ $report->salaries_allowances_vacant_actual != 0 ? number_format($report->salaries_allowances_vacant_actual / 1000) : '-' }} <br>
                    {{ $report->salaries_allowances_other_actual != 0 ? number_format($report->salaries_allowances_other_actual / 1000) : '-' }}
                </td>
                <td style="text-align: right;" id="other_expenses_projected_ext01">
                    <br>
                    {{ $report->salaries_allowances_existing_projected != 0 ? number_format($report->salaries_allowances_existing_projected / 1000) : '-' }} <br>
                    {{ $report->salaries_allowances_vacant_projected != 0 ? number_format($report->salaries_allowances_vacant_projected / 1000) : '-' }} <br>
                    {{ $report->salaries_allowances_other_projected != 0 ? number_format($report->salaries_allowances_other_projected / 1000) : '-' }}
                </td>
                <td id="other_expenses_actual_projected_ext01" style="text-align: right;" readonly>
                    <br>
                    {{ $report->salaries_allowances_existing_actual_projected != 0 ? number_format($report->salaries_allowances_existing_actual_projected / 1000) : '-' }} <br>
                    {{ $report->salaries_allowances_vacant_actual_projected != 0 ? number_format($report->salaries_allowances_vacant_actual_projected / 1000) : '-' }} <br>
                    {{ $report->salaries_allowances_other_actual_projected != 0 ? number_format($report->salaries_allowances_other_actual_projected / 1000) : '-' }}
                </td>
                <td id="other_expenses_surplus_ext01" style="text-align: right;">
                    <br>
                    {{ $report->salaries_allowances_existing_surplus != 0 ? number_format($report->salaries_allowances_existing_surplus / 1000) : '-' }} <br>
                    {{ $report->salaries_allowances_vacant_surplus != 0 ? number_format($report->salaries_allowances_vacant_surplus / 1000) : '-' }} <br>
                    {{ $report->salaries_allowances_other_surplus != 0 ? number_format($report->salaries_allowances_other_surplus / 1000) : '-' }}
                </td>
                <td id="other_expenses_utilized_ext01" readonly>
                    <br>
                    @if ($report->salaries_allowances_existing_actual_projected != 0 && $report->salaries_allowances_existing_budget != 0)
                        {{ number_format(($report->salaries_allowances_existing_actual_projected / $report->salaries_allowances_existing_budget) * 100) }}%
                    @else
                        0%
                    @endif
                    <br>
                    @if ($report->salaries_allowances_vacant_actual_projected != 0 && $report->salaries_allowances_vacant_budget != 0)
                        {{ number_format(($report->salaries_allowances_vacant_actual_projected / $report->salaries_allowances_vacant_budget) * 100) }}%
                    @else
                        0%
                    @endif
                    <br>
                    @if ($report->salaries_allowances_other_actual_projected != 0 && $report->salaries_allowances_other_budget != 0)
                        {{ number_format(($report->salaries_allowances_other_actual_projected / $report->salaries_allowances_other_budget) * 100) }}%
                    @else
                        0%
                    @endif
                </td>
            </tr>
            


            <tr style="background-color: #333f4f;">
                <td style="color: white; font-weight: 700; text-align: right;">Total Salaries (a)</td>
                

                <td id="total10" style="color: white; font-weight: 700; text-align: right;">
                    @php
                        $existing_audited = $report->salaries_allowances_existing_audited / 1000;
                        $vacant_audited = $report->salaries_allowances_vacant_audited / 1000;
                        $other_audited = $report->salaries_allowances_other_audited / 1000;
            
                        $total_audited = floatval($existing_audited) + floatval($vacant_audited) + floatval($other_audited);
                        $rounded_audited_s = round($total_audited);
            
                        echo $total_audited != 0 ? number_format($rounded_audited_s) : '-';
                    @endphp
                </td>

                <td id="total10" style="color: white; font-weight: 700; text-align: right;">
                    @php
                        $existing_budget = $report->salaries_allowances_existing_budget / 1000;
                        $vacant_budget = $report->salaries_allowances_vacant_budget / 1000;
                        $other_budget = $report->salaries_allowances_other_budget / 1000;
            
                        $total_budget = floatval($existing_budget) + floatval($vacant_budget) + floatval($other_budget);
                        $rounded_budget_s = round($total_budget);
            
                        echo $total_budget != 0 ? number_format($rounded_budget_s) : '-';
                    @endphp
                </td>
            
                <td id="total11" style="color: white; font-weight: 700; text-align: right;">
                    @php
                        $existing_actual = $report->salaries_allowances_existing_actual / 1000;
                        $vacant_actual = $report->salaries_allowances_vacant_actual / 1000;
                        $other_actual = $report->salaries_allowances_other_actual / 1000;
            
                        $total_actual = floatval($existing_actual) + floatval($vacant_actual) + floatval($other_actual);
                        $rounded_budget_actual = round($total_actual);
            
                        echo $total_actual != 0 ? number_format($rounded_budget_actual) : '-';
                    @endphp
                </td>
            
                <td id="total12" style="color: white; font-weight: 700; text-align: right;">
                    @php
                        $existing_projected = $report->salaries_allowances_existing_projected / 1000;
                        $vacant_projected = $report->salaries_allowances_vacant_projected / 1000;
                        $other_projected = $report->salaries_allowances_other_projected / 1000;
            
                        $total_projected = floatval($existing_projected) + floatval($vacant_projected) + floatval($other_projected);
                        $rounded_budget = round($total_projected);
            
                        echo $total_projected != 0 ? number_format($rounded_budget) : '-';
                    @endphp
                </td>
            
                <td id="total13" style="color: white; font-weight: 700; text-align: right;">
                    @php
                        $existing_actual_projected = $report->salaries_allowances_existing_actual_projected / 1000;
                        $vacant_actual_projected = $report->salaries_allowances_vacant_actual_projected / 1000;
                        $other_actual_projected = $report->salaries_allowances_other_actual_projected / 1000;
            
                        $total_actual_projected = floatval($existing_actual_projected) + floatval($vacant_actual_projected) + floatval($other_actual_projected);
                        $rounded_budget_ac_pro_1 = round($total_actual_projected);
            
                        echo $total_actual_projected != 0 ? number_format($rounded_budget_ac_pro_1) : '-';
                    @endphp
                </td>
            
                <td id="total14" style="color: white; font-weight: 700; text-align: right;">
                    @php
                        $existing_surplus = $report->salaries_allowances_existing_surplus / 1000;
                        $vacant_surplus = $report->salaries_allowances_vacant_surplus / 1000;
                        $other_surplus = $report->salaries_allowances_other_surplus / 1000;
            
                        $total_surplus = floatval($existing_surplus) + floatval($vacant_surplus) + floatval($other_surplus);
                        $rounded_budget = round($total_surplus); // Use $total_surplus instead of $total_actual_projected
            
                        echo $total_surplus != 0 ? number_format($rounded_budget) : '-';
            
                        $per_fromula = ($rounded_budget_s != 0) ? ($rounded_budget_ac_pro_1 / $rounded_budget_s) * 100 : 0;
                    @endphp
                </td>
            
                <td id="total15" style="color: white; font-weight: 700; text-align: center;">
                    {{ $per_fromula != 0 ? number_format($per_fromula) . '%' : '0%' }}
                </td>
            </tr>
            

            <tr>
                <td style="text-align: left" colspan="7">(b) Other Expenses</td>
            </tr>

            

            @foreach ($reportItems as $key => $item)
            <tr>

                @php
                $lowercaseString = strtolower($item->other_expenses_detail_group_acc);
                $formattedString = ucwords($lowercaseString);
            @endphp

                <td style="text-align: left; font-size: 9px !important;">
                    {{ ++$key }}. {{ $formattedString }}
                </td>
            
                <td style="text-align: right;" id="other_expenses_budget_{{ $key }}" row_index="{{ $key }}">
                    {{ $item->other_expenses_audited != 0 ? number_format($item->other_expenses_audited / 1000) : '-' }}
                </td>

                <td style="text-align: right;" id="other_expenses_budget_{{ $key }}" row_index="{{ $key }}">
                    {{ $item->other_expenses_budget != 0 ? number_format($item->other_expenses_budget / 1000) : '-' }}
                </td>
            
                <td style="text-align: right;" id="other_expenses_actual_{{ $key }}" row_index="{{ $key }}">
                    {{ $item->other_expenses_actual != 0 ? number_format($item->other_expenses_actual / 1000) : '-' }}
                </td>
            
                <td id="other_expenses_projected_{{ $key }}" style="text-align: right;">
                    {{ $item->other_expenses_projected != 0 ? number_format($item->other_expenses_projected / 1000) : '-' }}
                </td>
            
                <td style="text-align: right;" id="other_expenses_actual_projected_{{ $key }}" row_index="{{ $key }}" readonly>
                    {{ $item->other_expenses_actual_projected != 0 ? number_format($item->other_expenses_actual_projected / 1000) : '-' }}
                </td>
            
                <td id="other_expenses_surplus_{{ $key }}" style="text-align: right;" readonly>
                    {{ $item->other_expenses_surplus != 0 ? number_format($item->other_expenses_surplus / 1000) : '-' }}
                </td>
            
                <td id="other_expenses_utilized_{{ $key }}" row_index="{{ $key }}" readonly>
                    {{ $item->other_expenses_utilized != 0 ? $item->other_expenses_utilized : '-' }}
                </td>
            </tr>
            

                @php
                    $totalAudited += $item->other_expenses_audited / 1000;
                    $totalBudget += $item->other_expenses_budget / 1000;
                    $totalActual += $item->other_expenses_actual / 1000;
                    $totalProjected += $item->other_expenses_projected / 1000;
                    $totalActualProjected += $item->other_expenses_actual_projected / 1000;
                    $totalSurplus += $item->other_expenses_surplus / 1000;
                @endphp
            @endforeach

            <tr style="background-color: #333f4f;">
                <td style="font-weight: bold; text-align: right; color: white;">Total Other Expenses (b)</td>
                <td id="total2" style="font-weight: bold; text-align: right; color: white;">
                    {{ $totalAudited != 0 ? number_format(round($totalAudited)) : '-' }}
                </td>
                <td id="total2" style="font-weight: bold; text-align: right; color: white;">
                    {{ $totalBudget != 0 ? number_format(round($totalBudget)) : '-' }}
                </td>
                <td id="total3" style="font-weight: bold; text-align: right; color: white;">
                    {{ $totalActual != 0 ? number_format(round($totalActual)) : '-' }}
                </td>
                <td id="total4" style="font-weight: bold; text-align: right; color: white;">
                    {{ $totalProjected != 0 ? number_format(round($totalProjected)) : '-' }}
                </td>
                <td id="total5" style="font-weight: bold; text-align: right; color: white;">
                    {{ $totalActualProjected != 0 ? number_format(round($totalActualProjected)) : '-' }}
                </td>
                <td id="total6" style="font-weight: bold; text-align: right; color: white;">
                    {{ $totalSurplus != 0 ? number_format(round($totalSurplus)) : '-' }}
                </td>
                <td id="total7" style="font-weight: bold; text-align: center; color: white;">
                    {{ $totalBudget != 0 ? number_format(round($totalActualProjected / $totalBudget * 100)) . '%' : '0%' }}
                </td>
            </tr>
            
            <tr>
                <td style="font-weight: bold; text-align: right;">Total Expenses (a + b)</td>
                <td id="total18" style="font-weight: bold; text-align: right;">
                    @php
                        $total_budget += $totalBudget;
                        $rounded_budget_bgt = round($total_budget);
                        echo $total_budget != 0 ? number_format($rounded_budget_bgt) : '-';
                    @endphp
                </td>
                <td id="total18" style="font-weight: bold; text-align: right;">
                    @php
                        $total_audited += $totalAudited;
                        $rounded_audited_bgt = round($total_audited);
                        echo $total_audited != 0 ? number_format($rounded_audited_bgt) : '-';
                    @endphp
                </td>
                <td id="total19" style="font-weight: bold; text-align: right;">
                    @php
                        $total_actual += $totalActual;
                        $rounded_budget = round($total_actual);
                        echo $total_actual != 0 ? number_format($rounded_budget) : '-';
                    @endphp
                </td>
                <td id="total20" style="font-weight: bold; text-align: right;">
                    @php
                        $total_projected += $totalProjected;
                        $rounded_budget = round($total_projected);
                        echo $total_projected != 0 ? number_format($rounded_budget) : '-';
                    @endphp
                </td>
                <td id="total21" style="font-weight: bold; text-align: right;">
                    @php
                        $total_actual_projected += $totalActualProjected;
                        $rounded_budget_ac_pro = round($total_actual_projected);
                        echo $total_actual_projected != 0 ? number_format($rounded_budget_ac_pro) : '-';
                    @endphp
                </td>
                <td id="total22" style="font-weight: bold; text-align: right;">
                    @php
                        $total_surplus += $totalSurplus;
                        $rounded_budget = round($total_surplus);
                        echo $total_surplus != 0 ? number_format($rounded_budget) : '-';
                    @endphp
                </td>
                <td id="total23" style="font-weight: bold; text-align: center;">
                    {{ $rounded_budget_bgt != 0 ? number_format(round($rounded_budget_ac_pro / $rounded_budget_bgt * 100)) . '%' : '0%' }}
                </td>
            </tr>
            
            <tr>
                @php
                    $totalIncomeAudited = $report->total_income_audited / 1000;
                    $totalIncomeBudget = $report->total_income_budget / 1000;
                    $totalIncomeActual = $report->total_income_actual / 1000;
                    $totalIncomeProjected = $report->total_income_projected / 1000;
                    $totalIncomeActualProjected = $report->total_income_actual_projected / 1000;
                    $totalIncomeSurplus = ($report->total_income_actual_projected - $report->total_income_budget) / 1000;
                    $percent_formula_bgt = $totalIncomeBudget - $total_budget;
                    $percent_formula_ac_prj = $totalIncomeActualProjected - $total_actual_projected;
                @endphp
            
                <td style="font-weight: bold; text-align: right;">Surplus / Deficit</td>
                <td id="total190" style="font-weight: bold; text-align: right;">
                    {{ $totalIncomeAudited != 0 ? number_format(round($totalIncomeAudited - $total_audited)) : '-' }}
                </td>
                <td id="total190" style="font-weight: bold; text-align: right;">
                    {{ $totalIncomeBudget != 0 ? number_format(round($totalIncomeBudget - $total_budget)) : '-' }}
                </td>
                <td id="total200" style="font-weight: bold; text-align: right;">
                    {{ $totalIncomeActual != 0 ? number_format(round($totalIncomeActual - $total_actual)) : '-' }}
                </td>
                <td id="total210" style="font-weight: bold; text-align: right;">
                    {{ $totalIncomeProjected != 0 ? number_format(round($totalIncomeProjected - $total_projected)) : '-' }}
                </td>
                <td id="total220" style="font-weight: bold; text-align: right;">
                    {{ $totalIncomeActualProjected != 0 ? number_format(round($totalIncomeActualProjected - $total_actual_projected)) : '-' }}
                </td>
                <td id="total230" style="font-weight: bold; text-align: right;">
                    {{ $totalIncomeSurplus != 0 ? number_format(round($totalIncomeSurplus + $total_surplus)) : '-' }}
                </td>
                <td style="font-weight: bold; text-align: center;">
                    {{ $percent_formula_bgt != 0 ? number_format($percent_formula_ac_prj / $percent_formula_bgt * 100) . '%' : '0%' }}
                </td>
            </tr>
            
        </tbody>
    </table>
    
</body>
{{-- <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script> --}}


</html>
