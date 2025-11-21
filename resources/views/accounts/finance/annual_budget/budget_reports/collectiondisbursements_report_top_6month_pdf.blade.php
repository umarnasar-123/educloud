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
        .title-bar{
            text-align: left !important;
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
            <span class="sub-subtitle">Collection & Disbursements</span>
            <span style="font-size: 12px;font-weight: 600">For The Year ({{ $budget_year }})</span>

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
                <th>Details</th>
                <th>Audited <br> 2023-2024</th>
                <th>Budget &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<br> {{ $budget_year }}</th>
                <th>Actual</th>
                <th>Projected</th>
                <th>Actual + Projected</th>
                <th>Surplus / (Deficit)</th>
                <th>Budget <br> Utilization In %</th>
                <th>Page No.</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td style="text-align: left;font-size:11px !important;">Total Income</td>
                <td class="other_expenses_projected" style="text-align: right;" id="other_expenses_budget_ext010">
                    {{ $report[0]->total_income_audited != 0 ? number_format($report[0]->total_income_audited / 1000) : '-' }}
                </td>
                <td class="other_expenses_projected" style="text-align: right;" id="other_expenses_budget_ext010">
                    {{ $report[0]->total_income_budget != 0 ? number_format($report[0]->total_income_budget / 1000) : '-' }}
                </td>
                <td class="other_expenses_projected" style="text-align: right;" id="other_expenses_actual_ext010">
                    {{ $report[0]->total_income_actual != 0 ? number_format($report[0]->total_income_actual / 1000) : '-' }}
                </td>
                <td class="other_expenses_projected" style="text-align: right;" id="other_expenses_projected_ext010">
                    {{ $report[0]->total_income_projected != 0 ? number_format($report[0]->total_income_projected / 1000) : '-' }}
                </td>
                <td style="text-align: right;" id="other_expenses_actual_projected_ext010">
                    {{ $report[0]->total_income_actual_projected != 0 ? number_format($report[0]->total_income_actual_projected / 1000) : '-' }}
                </td>
                <td style="text-align: right;" id="other_expenses_surplus_ext010">
                    {{ ($report[0]->total_income_actual_projected - $report[0]->total_income_budget) != 0 ? number_format(($report[0]->total_income_actual_projected - $report[0]->total_income_budget) / 1000) : '-' }}
                </td>
                <td row_index="ext010" id="other_expenses_utilized">
                    @if ($report[0]->total_income_budget != 0)
                        {{ $report[0]->total_income_actual_projected != 0 ? number_format(($report[0]->total_income_actual_projected / $report[0]->total_income_budget) * 100) . '%' : '-' }}
                    @else
                        -
                    @endif
                </td>
                <td></td>
            </tr>
            
            <tr>
                <td style="text-align: left;font-size:11px !important;">(a) Salary <br>
                    Salaries and Allowances - Existing <br>
                    Salaries and Allowances - New Hiring <br>
                    Visiting Faculty/Trainee/HU P.F.
                </td>
                <td class="other_expenses_projected" style="text-align: right;" id="other_expenses_budget_ext01"><br>
                    {{ $report[0]->salaries_allowances_existing_audited != 0 ? number_format($report[0]->salaries_allowances_existing_audited / 1000) : '-' }} <br>
                    {{ $report[0]->salaries_allowances_vacant_audited != 0 ? number_format($report[0]->salaries_allowances_vacant_audited / 1000) : '-' }} <br>
                    {{ $report[0]->salaries_allowances_other_audited != 0 ? number_format($report[0]->salaries_allowances_other_audited / 1000) : '-' }}
                </td>
                <td class="other_expenses_projected" style="text-align: right;" id="other_expenses_budget_ext01"><br>
                    {{ $report[0]->salaries_allowances_existing_budget != 0 ? number_format($report[0]->salaries_allowances_existing_budget / 1000) : '-' }} <br>
                    {{ $report[0]->salaries_allowances_vacant_budget != 0 ? number_format($report[0]->salaries_allowances_vacant_budget / 1000) : '-' }} <br>
                    {{ $report[0]->salaries_allowances_other_budget != 0 ? number_format($report[0]->salaries_allowances_other_budget / 1000) : '-' }}
                </td>
                <td class="other_expenses_projected" style="text-align: right;" id="other_expenses_actual_ext01"><br>
                    {{ $report[0]->salaries_allowances_existing_actual != 0 ? number_format($report[0]->salaries_allowances_existing_actual / 1000) : '-' }} <br>
                    {{ $report[0]->salaries_allowances_vacant_actual != 0 ? number_format($report[0]->salaries_allowances_vacant_actual / 1000) : '-' }} <br>
                    {{ $report[0]->salaries_allowances_other_actual != 0 ? number_format($report[0]->salaries_allowances_other_actual / 1000) : '-' }}
                </td>
                <td style="text-align: right;" id="other_expenses_projected_ext01"><br>
                    {{ $report[0]->salaries_allowances_existing_projected != 0 ? number_format($report[0]->salaries_allowances_existing_projected / 1000) : '-' }} <br>
                    {{ $report[0]->salaries_allowances_vacant_projected != 0 ? number_format($report[0]->salaries_allowances_vacant_projected / 1000) : '-' }} <br>
                    {{ $report[0]->salaries_allowances_other_projected != 0 ? number_format($report[0]->salaries_allowances_other_projected / 1000) : '-' }}
                </td>
                <td id="other_expenses_actual_projected_ext01" style="text-align: right;"><br>
                    {{ $report[0]->salaries_allowances_existing_actual_projected != 0 ? number_format($report[0]->salaries_allowances_existing_actual_projected / 1000) : '-' }} <br>
                    {{ $report[0]->salaries_allowances_vacant_actual_projected != 0 ? number_format($report[0]->salaries_allowances_vacant_actual_projected / 1000) : '-' }} <br>
                    {{ $report[0]->salaries_allowances_other_actual_projected != 0 ? number_format($report[0]->salaries_allowances_other_actual_projected / 1000) : '-' }}
                </td>
                <td id="other_expenses_surplus_ext01" style="text-align: right;"><br>
                    {{ $report[0]->salaries_allowances_existing_surplus != 0 ? number_format($report[0]->salaries_allowances_existing_surplus / 1000) : '-' }} <br>
                    {{ $report[0]->salaries_allowances_vacant_surplus != 0 ? number_format($report[0]->salaries_allowances_vacant_surplus / 1000) : '-' }} <br>
                    {{ $report[0]->salaries_allowances_other_surplus != 0 ? number_format($report[0]->salaries_allowances_other_surplus / 1000) : '-' }}
                </td>
                <td id="other_expenses_utilized_ext01" readonly><br>
                    @if ($report[0]->salaries_allowances_existing_budget != 0)
                        {{ $report[0]->salaries_allowances_existing_actual_projected != 0 ? number_format(($report[0]->salaries_allowances_existing_actual_projected / $report[0]->salaries_allowances_existing_budget) * 100) . '%' : '-' }} <br>
                    @else 
                        - <br>
                    @endif
                    @if ($report[0]->salaries_allowances_vacant_budget != 0)
                        {{ $report[0]->salaries_allowances_vacant_actual_projected != 0 ? number_format(($report[0]->salaries_allowances_vacant_actual_projected / $report[0]->salaries_allowances_vacant_budget) * 100) . '%' : '-' }} <br>
                    @else 
                        - <br>
                    @endif
                    @if ($report[0]->salaries_allowances_other_budget != 0)
                        {{ $report[0]->salaries_allowances_other_actual_projected != 0 ? number_format(($report[0]->salaries_allowances_other_actual_projected / $report[0]->salaries_allowances_other_budget) * 100) . '%' : '-' }}
                    @else 
                        -
                    @endif
                </td>
                <td><br><br><br></td>
            </tr>
            
            <tr style="background-color: #333f4f;">
                <td style="color: white; font-weight: 700; text-align: right;">Total Salaries (a)</td>
                <td id="total10" style="color: white; font-weight: 700; text-align: right;">
                    @php
                        $existing_audited = $report[0]->salaries_allowances_existing_audited / 1000;
                        $vacant_audited = $report[0]->salaries_allowances_vacant_audited / 1000;
                        $other_audited = $report[0]->salaries_allowances_other_audited / 1000;
                        $total_audited = floatval($existing_audited) + floatval($vacant_audited) + floatval($other_audited);
                        echo $total_audited != 0 ? number_format(round($total_audited)) : '-';
                    @endphp
                </td>
                <td id="total10" style="color: white; font-weight: 700; text-align: right;">
                    @php
                        $existing_budget = $report[0]->salaries_allowances_existing_budget / 1000;
                        $vacant_budget = $report[0]->salaries_allowances_vacant_budget / 1000;
                        $other_budget = $report[0]->salaries_allowances_other_budget / 1000;
                        $total_budget = floatval($existing_budget) + floatval($vacant_budget) + floatval($other_budget);
                        echo $total_budget != 0 ? number_format(round($total_budget)) : '-';
                    @endphp
                </td>
                <td id="total11" style="color: white; font-weight: 700; text-align: right;">
                    @php
                        $existing_actual = $report[0]->salaries_allowances_existing_actual / 1000;
                        $vacant_actual = $report[0]->salaries_allowances_vacant_actual / 1000;
                        $other_actual = $report[0]->salaries_allowances_other_actual / 1000;
                        $total_actual = floatval($existing_actual) + floatval($vacant_actual) + floatval($other_actual);
                        echo $total_actual != 0 ? number_format(round($total_actual)) : '-';
                    @endphp
                </td>
                <td id="total12" style="color: white; font-weight: 700; text-align: right;">
                    @php
                        $existing_projected = $report[0]->salaries_allowances_existing_projected / 1000;
                        $vacant_projected = $report[0]->salaries_allowances_vacant_projected / 1000;
                        $other_projected = $report[0]->salaries_allowances_other_projected / 1000;
                        $total_projected = floatval($existing_projected) + floatval($vacant_projected) + floatval($other_projected);
                        echo $total_projected != 0 ? number_format(round($total_projected)) : '-';
                    @endphp
                </td>
                <td id="total13" style="color: white; font-weight: 700; text-align: right;">
                    @php
                        $existing_actual_projected = $report[0]->salaries_allowances_existing_actual_projected / 1000;
                        $vacant_actual_projected = $report[0]->salaries_allowances_vacant_actual_projected / 1000;
                        $other_actual_projected = $report[0]->salaries_allowances_other_actual_projected / 1000;
                        $total_actual_projected = floatval($existing_actual_projected) + floatval($vacant_actual_projected) + floatval($other_actual_projected);
                        echo $total_actual_projected != 0 ? number_format(round($total_actual_projected)) : '-';
                    @endphp
                </td>
                <td id="total14" style="color: white; font-weight: 700; text-align: right;">
                    @php
                        $existing_surplus = $report[0]->salaries_allowances_existing_surplus / 1000;
                        $vacant_surplus = $report[0]->salaries_allowances_vacant_surplus / 1000;
                        $other_surplus = $report[0]->salaries_allowances_other_surplus / 1000;
                        $total_surplus = floatval($existing_surplus) + floatval($vacant_surplus) + floatval($other_surplus);
                        echo $total_surplus != 0 ? number_format(round($total_surplus)) : '-';
                    @endphp
                </td>
                <td id="total15" style="color: white; font-weight: 700; text-align: center;">
                    {{ $total_budget != 0 ? number_format(round(($total_actual_projected / $total_budget) * 100)) . '%' : '-' }}
                </td>
                <td id="total16" style="color: white; font-weight: 700; text-align: left;"></td>
            </tr>
            

            <tr>
                <td style="text-align: left" colspan="9">(b) Other Expenses</td>
            </tr>

            @php
                $totalAudited = 0;
                $totalBudget = 0;
                $totalActual = 0;
                $totalProjected = 0;
                $totalActualProjected = 0;
                $totalSurplus = 0;
            @endphp

            @foreach ($reportItems as $key => $item)
            <tr>
                @php
                $lowercaseString = strtolower($item->other_expenses_detail_group_acc);
                $formattedString = ucwords($lowercaseString);
            @endphp

                <td style="text-align: left; font-size: 9px !important;">
                    {{ ++$key }}. {{ $formattedString }}
                </td>
                <td class="other_expenses_audited" id="other_expenses_audited_{{ $key }}" style="text-align: right;">
                    {{ $item->other_expenses_audited != 0 ? number_format($item->other_expenses_audited / 1000) : '-' }}
                </td>
                <td class="other_expenses_budget" id="other_expenses_budget_{{ $key }}" style="text-align: right;">
                    {{ $item->other_expenses_budget != 0 ? number_format($item->other_expenses_budget / 1000) : '-' }}
                </td>
                <td class="other_expenses_actual" id="other_expenses_actual_{{ $key }}" style="text-align: right;">
                    {{ $item->other_expenses_actual != 0 ? number_format($item->other_expenses_actual / 1000) : '-' }}
                </td>
                <td id="other_expenses_projected_{{ $key }}" style="text-align: right;">
                    {{ $item->other_expenses_projected != 0 ? number_format($item->other_expenses_projected / 1000) : '-' }}
                </td>
                <td class="other_expenses_actual_projected" id="other_expenses_actual_projected_{{ $key }}" style="text-align: right;" readonly>
                    {{ $item->other_expenses_actual_projected != 0 ? number_format($item->other_expenses_actual_projected / 1000) : '-' }}
                </td>
                <td id="other_expenses_surplus_{{ $key }}" style="text-align: right;" readonly>
                    {{ $item->other_expenses_surplus != 0 ? number_format($item->other_expenses_surplus / 1000) : '-' }}
                </td>
                <td id="other_expenses_utilized_{{ $key }}" row_index="{{ $key }}" readonly>
                    {{ $item->other_expenses_budget != 0 ? ($item->other_expenses_actual_projected != 0 ? number_format(($item->other_expenses_actual_projected / $item->other_expenses_budget) * 100) . '%' : '-') : '-' }}
                </td>
                <td></td>
            </tr>
            

                @php
                    // $totalAudited += $item->other_expenses_audited / 1000;
                    $totalAudited += $item->other_expenses_audited / 1000;
                    $totalBudget += $item->other_expenses_budget / 1000;
                    $totalActual += $item->other_expenses_actual / 1000;
                    $totalProjected += $item->other_expenses_projected / 1000;
                    $totalActualProjected += $item->other_expenses_actual_projected / 1000;
                    $totalSurplus += $item->other_expenses_surplus / 1000;
                @endphp
            @endforeach

            <tr style="background-color: #333f4f;">
                <td style="font-weight:bold;text-align: right;color: white;">Total Other Expenses (b)</td>
                <td id="total2" style="font-weight:bold;text-align: right;color: white;">
                    {{ $totalAudited != 0 ? number_format(round($totalAudited)) : '-' }}
                </td>
                <td id="total2" style="font-weight:bold;text-align: right;color: white;">
                    {{ $totalBudget != 0 ? number_format(round($totalBudget)) : '-' }}
                </td>
                <td id="total3" style="font-weight:bold;text-align: right;color: white;">
                    {{ $totalActual != 0 ? number_format(round($totalActual)) : '-' }}
                </td>
                <td id="total4" style="font-weight:bold;text-align: right;color: white;">
                    {{ $totalProjected != 0 ? number_format(round($totalProjected)) : '-' }}
                </td>
                <td id="total5" style="font-weight:bold;text-align: right;color: white;">
                    {{ $totalActualProjected != 0 ? number_format(round($totalActualProjected)) : '-' }}
                </td>
                <td id="total6" style="font-weight:bold;text-align: right;color: white;">
                    {{ $totalSurplus != 0 ? number_format(round($totalSurplus)) : '-' }}
                </td>
                <td id="total7" style="font-weight:bold;text-align: center;color: white;">
                    {{ $totalBudget != 0 ? number_format(($totalActualProjected / $totalBudget) * 100) . '%' : '-' }}
                </td>
                <td id="total8" style="font-weight:bold;text-align: center;color: white;"></td>
            </tr>
            
            <tr>
                <td style="font-weight:bold;text-align: right">Total Expenses (a + b)</td>
                <td id="total18" style="font-weight:bold;text-align: right;">
                    @php
                        $total_audited += $totalAudited;
                        $rounded_audited_bgt = round($total_audited);
                        echo $rounded_audited_bgt != 0 ? number_format($rounded_audited_bgt) : '-';
                    @endphp
                </td>
                <td id="total18" style="font-weight:bold;text-align: right;">
                    @php
                        $total_budget += $totalBudget;
                        $rounded_budget_bgt = round($total_budget);
                        echo $rounded_budget_bgt != 0 ? number_format($rounded_budget_bgt) : '-';
                    @endphp
                </td>
                <td id="total19" style="font-weight:bold;text-align: right;">
                    @php
                        $total_actual += $totalActual;
                        $rounded_budget = round($total_actual);
                        echo $rounded_budget != 0 ? number_format($rounded_budget) : '-';
                    @endphp
                </td>
                <td id="total20" style="font-weight:bold;text-align: right;">
                    @php
                        $total_projected += $totalProjected;
                        $rounded_budget = round($total_projected);
                        echo $rounded_budget != 0 ? number_format($rounded_budget) : '-';
                    @endphp
                </td>
                <td id="total21" style="font-weight:bold;text-align: right;">
                    @php
                        $total_actual_projected += $totalActualProjected;
                        $rounded_budget_ac_pro = round($total_actual_projected);
                        echo $rounded_budget_ac_pro != 0 ? number_format($rounded_budget_ac_pro) : '-';
                    @endphp
                </td>
                <td id="total22" style="font-weight:bold;text-align: right;">
                    @php
                        $total_surplus += $totalSurplus;
                        $rounded_budget = round($total_surplus);
                        echo $rounded_budget != 0 ? number_format($rounded_budget) : '-';
                    @endphp
                </td>
                <td id="total23" style="font-weight:bold;text-align: center;">
                    {{ $rounded_budget_bgt != 0 ? number_format($rounded_budget_ac_pro / $rounded_budget_bgt * 100) . '%' : '-' }}
                </td>
                <td id="total24" style="font-weight:bold;text-align: center;"></td>
            </tr>
            
            <tr>
                @php
                    $totalIncomeAudited = $report[0]->total_income_audited / 1000;
                    $totalIncomeBudget = $report[0]->total_income_budget / 1000;
                    $totalIncomeActual = $report[0]->total_income_actual / 1000;
                    $totalIncomeProjected = $report[0]->total_income_projected / 1000;
                    $totalIncomeActualProjected = $report[0]->total_income_actual_projected / 1000;
                    $totalIncomeSurplus = ($report[0]->total_income_actual_projected - $report[0]->total_income_budget) / 1000;
                @endphp
                <td style="font-weight:bold;text-align: right">Surplus / Deficit</td>
                <td id="total190" style="font-weight:bold;text-align: right">
                    {{ $total_audited != 0 ? number_format(round($totalIncomeAudited - $total_audited)) : '-' }}
                </td>
                <td id="total190" style="font-weight:bold;text-align: right">
                    {{ $total_budget != 0 ? number_format(round($totalIncomeBudget - $total_budget)) : '-' }}
                </td>
                <td id="total200" style="font-weight:bold;text-align: right">
                    {{ $total_actual != 0 ? number_format(round($totalIncomeActual - $total_actual)) : '-' }}
                </td>
                <td id="total210" style="font-weight:bold;text-align: right">
                    {{ $total_projected != 0 ? number_format(round($totalIncomeProjected - $total_projected)) : '-' }}
                </td>
                <td id="total220" style="font-weight:bold;text-align: right">
                    {{ $total_actual_projected != 0 ? number_format(round($totalIncomeActualProjected - $total_actual_projected)) : '-' }}
                </td>
                <td id="total230" style="font-weight:bold;text-align: right">
                    {{ $total_surplus != 0 ? number_format(round($totalIncomeSurplus + $total_surplus)) : '-' }}
                </td>
                <td style="font-weight:bold;text-align: center">
                    {{ $totalIncomeBudget != 0 ? ($totalIncomeActualProjected - $total_actual_projected != 0 ? number_format(($totalIncomeActualProjected - $total_actual_projected) / ($totalIncomeBudget - $total_budget) * 100) . '%' : '-') : '-' }}
                </td>
                <td style="font-weight:bold;text-align: center"></td>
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
            <span style="margin-left:20px;font-size: 13px;">Prepaid by</span>
            <span style="margin-left:127px;font-size: 13px;">Verified by</span>
            <span style="margin-left:120px;font-size: 13px;">Approved by HOD</span>
        </div>
    </div> --}}
</body>
{{-- <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script> --}}



</html>
