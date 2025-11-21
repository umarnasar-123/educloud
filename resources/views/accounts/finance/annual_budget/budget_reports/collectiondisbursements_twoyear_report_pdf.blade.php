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

        <div class="title-bar" style="text-align:left;">
            <br>
            <br>
            <br>
            <span class="subtitle">HAMDARD UNIVERSITY <br>
                @php
                $institute = DB::table('acc_institute')->where('institute_code', $report->institute_code)->first();
           @endphp
           {{ $institute->institute_name }}
            </span>
            <br>
            <span class="sub-subtitle">BUDGET PERFORMANCE-2023-24 & BUDGET PROJECTION 2024-25</span>
            <br>
            <span style="font-size: 12px;font-weight: 600">
                Collection & Disbursements

            </span>
        </div>

        <div style="text-align: right;font-size:12px;"> Rs. in '000</div>
    </div>
    @php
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
                <th>
                    &nbsp;&nbsp;2023-24
                    <br>
                    &nbsp;&nbsp; Budget  </th>
                <th> 2023-24
                    <br>
                    Actual
                    </th>
                    <th>2023-24
                    <br>Budget <br>Utilization %</th>
                    <th>
                        &nbsp;&nbsp;&nbsp;&nbsp;2024-25
                        <br>
                        &nbsp; &nbsp;&nbsp;&nbsp;Budget </th>
                        <th>Increase
                            <br>
                            /(Decrease)<br>%</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td style="text-align: left;font-size:11px !important;">Total Income</td>
                <td class="other_expenses_projected" style="text-align: right;" id="other_expenses_budget_ext010">
                    {{ $report->total_income_budget != 0 ? number_format($report->total_income_budget / 1000) : '-' }}
                </td>
                <td class="other_expenses_projected" style="text-align: right;" id="other_expenses_actual_ext010">
                    {{ $report->total_income_actual_projected != 0 ? number_format($report->total_income_actual_projected / 1000) : '-' }}
                </td>
                <td>
                    {{ $report->total_income_budget != 0 ? number_format($report->total_income_actual_projected / $report->total_income_budget * 100) . '%' : '-' }}
                </td>
                <td class="other_expenses_projected" style="text-align: right;" id="other_expenses_budget_ext010">
                    {{ $report_2->total_income_budget != 0 ? number_format($report_2->total_income_budget / 1000) : '-' }}
                </td>
                <td>
                    @php
                    if ($report->total_income_actual_projected != 0) {
                        $f_1 = ($report_2->total_income_budget - $report->total_income_actual_projected) / $report->total_income_actual_projected * 100;
                    }
                    @endphp
                    {{ $report->total_income_budget != 0 ? number_format($f_1) . '%' : '-' }}
                </td>
            </tr>

            <tr>
                <td style="text-align: left;font-size:11px !important;">(a) Salary <br>
                    Salaries and Allowances - Existing <br>
                    Salaries and Allowances - New Hiring <br>
                    Visiting Faculty/Trainee/HU P.F.
                </td>
                <td class="other_expenses_projected" style="text-align: right;" id="other_expenses_budget_ext01">
                    <br>
                    {{ $report->salaries_allowances_existing_budget != 0 ? number_format($report->salaries_allowances_existing_budget / 1000) : '-' }} <br>
                    {{ $report->salaries_allowances_vacant_budget != 0 ? number_format($report->salaries_allowances_vacant_budget / 1000) : '-' }} <br>
                    {{ $report->salaries_allowances_other_budget != 0 ? number_format($report->salaries_allowances_other_budget / 1000) : '-' }}
                </td>
                <td class="other_expenses_projected" style="text-align: right;" id="other_expenses_actual_ext01">
                    <br>
                    {{ $report->salaries_allowances_existing_actual_projected != 0 ? number_format($report->salaries_allowances_existing_actual_projected / 1000) : '-' }} <br>
                    {{ $report->salaries_allowances_vacant_actual_projected != 0 ? number_format($report->salaries_allowances_vacant_actual_projected / 1000) : '-' }} <br>
                    {{ $report->salaries_allowances_other_actual_projected != 0 ? number_format($report->salaries_allowances_other_actual_projected / 1000) : '-' }}
                </td>
                <td class="other_expenses_projected" row_index="ext01" id="other_expenses_actual_ext01">
                    <br>
                    {{ ($report->salaries_allowances_existing_actual_projected != 0 && $report->salaries_allowances_existing_budget != 0) ? number_format($report->salaries_allowances_existing_actual_projected / $report->salaries_allowances_existing_budget * 100) . '%' : '-' }} <br>
                    {{ ($report->salaries_allowances_vacant_actual_projected != 0 && $report->salaries_allowances_vacant_budget != 0) ? number_format($report->salaries_allowances_vacant_actual_projected / $report->salaries_allowances_vacant_budget * 100) . '%' : '-' }} <br>
                    {{ ($report->salaries_allowances_other_actual_projected != 0 && $report->salaries_allowances_other_budget != 0) ? number_format($report->salaries_allowances_other_actual_projected / $report->salaries_allowances_other_budget * 100) . '%' : '-' }}
                </td>
                <td class="other_expenses_projected" style="text-align: right;" id="other_expenses_budget_ext01">
                    <br>
                    {{ $report_2->salaries_allowances_existing_budget != 0 ? number_format($report_2->salaries_allowances_existing_budget / 1000) : '-' }} <br>
                    {{ $report_2->salaries_allowances_vacant_budget != 0 ? number_format($report_2->salaries_allowances_vacant_budget / 1000) : '-' }} <br>
                    {{ $report_2->salaries_allowances_other_budget != 0 ? number_format($report_2->salaries_allowances_other_budget / 1000) : '-' }}
                </td>
                <td class="other_expenses_projected" row_index="ext01" id="other_expenses_actual_ext01">
                    <br> 
                    {{ ($report_2->salaries_allowances_existing_budget != 0 && $report->salaries_allowances_existing_actual_projected != 0) ? number_format(($report_2->salaries_allowances_existing_budget - $report->salaries_allowances_existing_actual_projected) / (float)$report_2->salaries_allowances_existing_budget * 100) . '%' : '-' }} <br>
                    {{ ($report_2->salaries_allowances_vacant_budget != 0 && $report->salaries_allowances_vacant_actual_projected != 0) ? number_format(($report_2->salaries_allowances_vacant_budget - $report->salaries_allowances_vacant_actual_projected) / $report->salaries_allowances_vacant_actual_projected * 100) . '%' : '-' }} <br>
                    {{ ($report_2->salaries_allowances_other_budget != 0 && $report->salaries_allowances_other_actual_projected != 0) ? number_format(($report_2->salaries_allowances_other_budget - $report->salaries_allowances_other_actual_projected) / $report->salaries_allowances_other_actual_projected * 100) . '%' : '-' }}
                </td>
            </tr>

            <tr style="background-color: #333f4f;">
                <td style="color: white; font-weight: 700; text-align: right;">Total Salaries (a)</td>
                <td id="total10" style="color: white; font-weight: 700; text-align: right;">
                    @php
                        $existing_budget = $report->salaries_allowances_existing_budget / 1000;
                        $vacant_budget = $report->salaries_allowances_vacant_budget / 1000;
                        $other_budget = $report->salaries_allowances_other_budget / 1000;

                        // Convert to float and sum them up
                        $total_budget = floatval($existing_budget) + floatval($vacant_budget) + floatval($other_budget);
                        $rounded_budget_s = round($total_budget);
                        echo $rounded_budget_s != 0 ? number_format($rounded_budget_s) : '-';
                    @endphp
                </td>
                <td id="total13" style="color: white; font-weight: 700; text-align: right;">
                    @php
                        $existing_actual_projected = $report->salaries_allowances_existing_actual_projected / 1000;
                        $vacant_actual_projected = $report->salaries_allowances_vacant_actual_projected / 1000;
                        $other_actual_projected = $report->salaries_allowances_other_actual_projected / 1000;

                        // Convert to float and sum up actual and projected values
                        $total_actual_projected =
                            floatval($existing_actual_projected) +
                            floatval($vacant_actual_projected) +
                            floatval($other_actual_projected);
                        $rounded_budget_ac_pro_1 = round($total_actual_projected);
                        echo $rounded_budget_ac_pro_1 != 0 ? number_format($rounded_budget_ac_pro_1) : '-';
                    @endphp
                </td>
                <td id="total13" style="color: white; font-weight: 700; text-align: center;">
                    {{ $rounded_budget_s != 0 ? number_format($rounded_budget_ac_pro_1 / $rounded_budget_s * 100) . '%' : '-' }}
                </td>
                <td id="total10" style="color: white; font-weight: 700; text-align: right;">
                    @php
                        $existing_budget = $report_2->salaries_allowances_existing_budget / 1000;
                        $vacant_budget = $report_2->salaries_allowances_vacant_budget / 1000;
                        $other_budget = $report_2->salaries_allowances_other_budget / 1000;

                        // Convert to float and sum them up
                        $total_budget_2 = floatval($existing_budget) + floatval($vacant_budget) + floatval($other_budget);
                        $rounded_budget_s_2 = round($total_budget_2);
                        echo $rounded_budget_s_2 != 0 ? number_format($rounded_budget_s_2) : '-';
                    @endphp
                </td>
                <td id="total13" style="color: white; font-weight: 700; text-align: center;">
                    {{ $rounded_budget_s != 0 ? number_format(($rounded_budget_s_2 - $rounded_budget_ac_pro_1) / $rounded_budget_ac_pro_1 * 100) . '%' : '-' }}
                </td>
            </tr>


            <tr>
                <td style="text-align: left" colspan="7">(b) Other Expenses</td>
            </tr>



            @php
    $totalBudget = 0;
    $totalActual = 0;
    $totalBudget2 = 0;
    $totalActual2 = 0;
    // $maxLength = max($reportItems->count(), $reportItems_2->count());
@endphp
@foreach ($reportItems as $key => $item)


    <tr>
            @php
                $lowercaseString = strtolower($item->other_expenses_detail_group_acc);
                $formattedString = ucwords($lowercaseString);
            @endphp
            <td style="text-align: left">{{ ++$key }}.
                {{ $formattedString }}
            </td>
            <td class="other_expenses_budget"
                style="text-align: right;">
                {{ $item->budget_previous_year != 0 ? number_format($item->budget_previous_year / 1000) : '-' }}
            </td>
            <td class="other_expenses_actual"
                style="text-align: right;">
                {{ $item->actual_projected_previous_year != 0 ? number_format($item->actual_projected_previous_year / 1000) : '-' }}
            </td>
            <td>
                {{ ($item->actual_projected_previous_year != 0 && $item->budget_previous_year != 0)
                    ? number_format($item->actual_projected_previous_year / $item->budget_previous_year * 100) . '%'
                    : '-' }}
            </td>

            @php
                $totalBudget += $item->budget_previous_year / 1000;
                $totalActualProjected += $item->actual_projected_previous_year / 1000;
            @endphp



            <td class="other_expenses_budget" style="text-align: right;">
                {{ $item->budget_next_year != 0 ? number_format($item->budget_next_year / 1000) : '-' }}
            </td>
            @php
                $totalBudget2 += $item->budget_next_year / 1000;
            @endphp


        @if (isset($item->budget_next_year) && $item->budget_next_year != 0
            && isset($item->actual_projected_previous_year) && $item->actual_projected_previous_year != 0)
            <td>
                {{ number_format(($item->budget_next_year - $item->actual_projected_previous_year) / $item->actual_projected_previous_year * 100) . '%' }}
            </td>
        @else

            <td>-</td>
        @endif

    </tr>
    @endforeach

<tr style="background-color: #333f4f;">
    <td style="font-weight:bold;text-align: right;color: white;">Total Other Expenses (b)</td>
    <td id="total2" style="font-weight:bold;text-align: right;color: white;">
        {{ $totalBudget != 0 ? number_format(round($totalBudget)) : '0' }}
    </td>
    <td id="total3" style="font-weight:bold;text-align: right;color: white;">
        {{ $totalActualProjected != 0 ? number_format(round($totalActualProjected)) : '0' }}
    </td>
    <td id="total3" style="font-weight:bold;text-align: center;color: white;">
        {{ $totalBudget != 0 ? number_format($totalActualProjected / $totalBudget * 100) . '%' : '-' }}
    </td>
    <td id="total2" style="font-weight:bold;text-align: right;color: white;">
        {{ $totalBudget2 != 0 ? number_format(round($totalBudget2)) : '0' }}
    </td>
    <td id="total3" style="font-weight:bold;text-align: center;color: white;">
        {{ $totalBudget != 0 ? number_format(($totalBudget2 - $totalActualProjected) / $totalActualProjected * 100) . '%' : '-' }}
    </td>
</tr>

<tr>
    <td style="font-weight:bold;text-align: right">Total Expenses (a + b)</td>
    <td id="total18" style="font-weight:bold;text-align: right;">
        @php
            $total_budget += $totalBudget;
            $rounded_budget_bgt = round($total_budget);
            echo $rounded_budget_bgt != 0 ? number_format($rounded_budget_bgt) : '0';
        @endphp
    </td>
    <td id="total19" style="font-weight:bold;text-align: right;">
        @php
            $total_actual_projected += $totalActualProjected;
            $rounded_budget_ac_proj = round($total_actual_projected);
            echo $rounded_budget_ac_proj != 0 ? number_format($rounded_budget_ac_proj) : '0';
        @endphp
    </td>
    <td id="total19" style="font-weight:bold;text-align: center;">
        {{ $rounded_budget_bgt != 0 ? number_format($rounded_budget_ac_proj / $rounded_budget_bgt * 100) . '%' : '-' }}
    </td>
    <td id="total18" style="font-weight:bold;text-align: right;">
        @php
            $total_budget_2 += $totalBudget2;
            $rounded_budget_bgt_2 = round($total_budget_2);
            echo $rounded_budget_bgt_2 != 0 ? number_format($rounded_budget_bgt_2) : '0';
        @endphp
    </td>
    <td id="total19" style="font-weight:bold;text-align: center;">
        {{ $rounded_budget_bgt != 0 ? number_format(($rounded_budget_bgt_2 - $rounded_budget_ac_proj) / $rounded_budget_ac_proj * 100) . '%' : '-' }}
    </td>
</tr>

<tr>
    @php
        $totalIncomeBudget = $report->total_income_budget / 1000;
        $totalIncomeBudget_2 = $report_2->total_income_budget / 1000;
        $totalIncomeActualProjected = $report->total_income_actual_projected / 1000;
    @endphp
    <td style="font-weight:bold;text-align: right">Surplus / Deficit</td>
    <td id="total190" style="font-weight:bold;text-align: right">
        {{ $totalIncomeBudget != 0 ? number_format(round($totalIncomeBudget - $total_budget)) : '-' }}
    </td>
    <td id="total200" style="font-weight:bold;text-align: right">
        {{ $totalIncomeActualProjected != 0 ? number_format(round($totalIncomeActualProjected - $total_actual_projected)) : '-' }}
    </td>
    <td id="total200" style="font-weight:bold;text-align: center">
        @php
            $uti_f = $totalIncomeActualProjected - $total_actual_projected;
            $uti_f_2 = $totalIncomeBudget - $total_budget;
        @endphp
        {{ $uti_f_2 != 0 ? number_format($uti_f / $uti_f_2 * 100) . '%' : '-' }}
    </td>
    <td id="total190" style="font-weight:bold;text-align: right">
        {{ $totalIncomeBudget_2 != 0 ? number_format(round($totalIncomeBudget_2 - $total_budget_2)) : '-' }}
    </td>
    <td id="total200" style="font-weight:bold;text-align: center">
        @php
            $my_n_f = $totalIncomeBudget_2 - $total_budget_2;
        @endphp
        {{ $uti_f_2 != 0 ? number_format(($my_n_f - $uti_f_2) / $uti_f_2 * 100) . '%' : '-' }}
    </td>
</tr>

        </tbody>
    </table>
</body>
</html>
