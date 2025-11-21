<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Collection & Disbursements</title>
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
            font-size: 9px;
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
            font-size: 12px;
        }

        .sub-subtitle {
            font-weight: 300;
            font-size: 11px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            align-items: center;
            justify-content: center;
            margin-left: 5px;
            margin-top: 10px;
            font-size: 10px;
        }

        .info-grid div {
            text-align: left;
            margin-top: 15px;
            font-size: 10px;
        }

        .info-grid div:last-child {
            margin-top: 25px;
            font-size: 10px;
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
            font-size: 9px;
        }

        .table-container td {
            border: 1px solid black;
            padding: 3px;
            font-size: 12px;
        }

        .table-container tfoot th {
            border: 2px solid black;
            font-size: 9px;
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
            font-size: 9px;
        }

        .remarks-p {
            border: 1px solid #000;
            padding: 10px;
            font-size: 9px;
            margin-top: 5px;
        }

        .border {
            border: 1px solid #000;
        }
    </style>
</head>

<body>
    <br>
    <br>
    <br>
    <div class="logo">

        @php
            $userutl = 'https://ums.hamdard.edu.pk/public/assets/images/logo-top.png';
            $headers = @get_headers($userutl);
            if (!$headers || strpos($headers[0], '404') !== false) {
                $userutl = 'http://localhost/public/assets/images/logo-top.png';
            }
            $bud = DB::table('acc_financial_year')->where('financial_year_code', $budget_year)->first();
        @endphp

        <!-- <img src="{{ $userutl }}" height="80px" width="80px" /> -->
    </div>

    <div class="title">
        <div class="title-bar" style="text-align: left !important">
            <strong style="font-size: 14px;">HAMDARD UNIVERSITY KARACHI</strong>
            <br>
            <strong style="font-size: 14px;">{{ $institute_name }}</strong>
            <br>
            <strong style="font-size: 14px;">BUDGET ( {{ $bud->financial_year }} )</strong>
            <br>
            <strong style="font-size: 14px;">SUMMARY OF SALARY AND ALLOWANCES</strong>
            <br>
            <br>

        </div>
        <div class="title1" style="margin-top:0px">
            <div>
                <span style="float:right;position:fixed;font-size: 14px;"><strong>(Rs. in '000)</span>
                <br>
                <br>
            </div>
        </div>
        <div class="border"></div>
    </div>
    <br>
    <br>

    @php
        // Function to fetch data from proposed_annual_budget_salaries_items table
        function fetchData($category, $institute_id, $budget_year)
        {
            return DB::select(
                "
        SELECT 
            COUNT(*) AS total_emp,
            SUM(a.annual_gross_salary) AS annual_gross_salary,
            SUM(a.total_increment) AS increment_1
        FROM proposed_annual_budget_salaries_items a
        JOIN employees e ON a.emp_id = e.emp_id
        WHERE a.pabs_id IN (
            SELECT id 
            FROM proposed_annual_budget_salaries 
            WHERE institute_code = ? AND budget_year = ?
        ) 
        AND e.category = ?
        ",
                [$institute_id, $budget_year, $category],
            );
        }

        // Function to fetch data from proposed_annual_budget_vacant_items table
        function fetchDataVacant($nature_position, $institute_id, $budget_year)
        {
            return DB::select(
                "
        SELECT 
            SUM(no_of_position) AS total_emp,
            SUM(a.total_annua_budget) AS total_annua_budget
        FROM proposed_annual_budget_vacant_items a
        WHERE a.pabvp_id IN (
            SELECT id 
            FROM proposed_annual_budget_vacant 
            WHERE institute_code = ? AND budget_year = ?
        )
        AND a.nature_position = ?
        ",
                [$institute_id, $budget_year, $nature_position],
            );
        }

        // Fetch data for Teaching - Existing
        $pabs_listing_teaching = fetchData('Teaching', $r_institute_id, $bud->financial_year);

        // Fetch data for Teaching - Vacant & Promotion Case
        $pabs_listing_teaching_v = fetchDataVacant('Teaching', $r_institute_id, $bud->financial_year);

        // Fetch data for Non Teaching - Existing
        $pabs_listing_non_teaching = fetchData('Non Teaching', $r_institute_id, $bud->financial_year);

        // Fetch data for Non Teaching - Vacant & Promotion Case
        $pabs_listing_non_teaching_v = fetchDataVacant('Non Teaching', $r_institute_id, $bud->financial_year);

        // Fetch data from annual_budget_other_emp and annual_budget_other_emp_items tables
        $paboe = DB::table('annual_budget_other_emp')
            ->where('institute_code', $r_institute_id)
            ->where('budget_year', $bud->financial_year)
            ->first();

        $items = [];
        $a1 = 0;
        $a2 = 0;

        if ($paboe) {
            $items = DB::table('annual_budget_other_emp_items as paboei')
                ->select('designation')
                ->selectRaw('sum(no_of_new_intake) as item_count, SUM(budget_income) as total_income')
                ->where('paboei.paboe_id', $paboe->id)
                ->groupBy('designation')
                ->get();

            foreach ($items as $item) {
                $a1 += $item->item_count;
                $a2 += round($item->total_income / 1000);
            }
        }

        // Calculate increment total
        $increment_total =
            round($pabs_listing_teaching[0]->increment_1 * 12 + $pabs_listing_non_teaching[0]->increment_1 * 12) / 1000;

        // Calculate subtotal (C)
        $subtotal_C = $a2 + $increment_total;

        // Calculate total amounts
        $total_amount_emp =
            $a1 +
            (isset($pabs_listing_teaching[0]->total_emp) ? $pabs_listing_teaching[0]->total_emp : 0) +
            (isset($pabs_listing_non_teaching_v[0]->total_emp) ? $pabs_listing_non_teaching_v[0]->total_emp : 0) +
            (isset($pabs_listing_non_teaching[0]->total_emp) ? $pabs_listing_non_teaching[0]->total_emp : 0) +
            (isset($pabs_listing_teaching_v[0]->total_emp) ? $pabs_listing_teaching_v[0]->total_emp : 0);

        $total_amount_budget =
            $a2 +
            (isset($pabs_listing_teaching[0]->annual_gross_salary)
                ? round($pabs_listing_teaching[0]->annual_gross_salary / 1000)
                : 0) +
            (isset($pabs_listing_non_teaching_v[0]->total_annua_budget)
                ? round($pabs_listing_non_teaching_v[0]->total_annua_budget / 1000)
                : 0) +
            (isset($pabs_listing_non_teaching[0]->annual_gross_salary)
                ? round($pabs_listing_non_teaching[0]->annual_gross_salary / 1000)
                : 0) +
            (isset($pabs_listing_teaching_v[0]->total_annua_budget)
                ? round($pabs_listing_teaching_v[0]->total_annua_budget / 1000)
                : 0);
    @endphp

    <table class="table-container">
        <thead>
            <tr>
                <th style="text-align: center;font-weight:600;font-size: 15px;">Description</th>
                <th style="font-weight:600;font-size: 15px;">No. of Employees</th>
                <th style="font-weight:600;font-size: 15px;">Amount</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="text-align: left;">Total Teaching - Existing</td>
                <td>{{ isset($pabs_listing_teaching[0]->total_emp) && $pabs_listing_teaching[0]->total_emp > 0 ? number_format($pabs_listing_teaching[0]->total_emp) : '-' }}
                </td>
                <td>{{ isset($pabs_listing_teaching[0]->annual_gross_salary) ? number_format(round($pabs_listing_teaching[0]->annual_gross_salary / 1000) - round(($pabs_listing_teaching[0]->increment_1 * 12) / 1000)) : '-' }}
                </td>
            </tr>
            <tr>
                <td style="text-align: left;">Total Teaching - New Hiring & Promotion Case</td>
                <td>{{ isset($pabs_listing_teaching_v[0]->total_emp) && $pabs_listing_teaching_v[0]->total_emp > 0 ? number_format($pabs_listing_teaching_v[0]->total_emp) : '-' }}
                </td>
                <td>{{ isset($pabs_listing_teaching_v[0]->total_annua_budget) && $pabs_listing_teaching_v[0]->total_annua_budget > 0 ? number_format(round($pabs_listing_teaching_v[0]->total_annua_budget / 1000)) : '-' }}
                </td>
            </tr>
            <tr>
                <td style="font-weight:600;">Sub Total (A)</td>
                <td style="font-weight:600;">
                    {{ (isset($pabs_listing_teaching[0]->total_emp) && $pabs_listing_teaching[0]->total_emp > 0
                        ? $pabs_listing_teaching[0]->total_emp
                        : 0) +
                        (isset($pabs_listing_teaching_v[0]->total_emp) && $pabs_listing_teaching_v[0]->total_emp > 0
                            ? $pabs_listing_teaching_v[0]->total_emp
                            : 0) }}
                </td>
                <td style="font-weight:600;">
                    {{ number_format(
                        (isset($pabs_listing_teaching[0]->annual_gross_salary)
                            ? round($pabs_listing_teaching[0]->annual_gross_salary / 1000) -
                                round(($pabs_listing_teaching[0]->increment_1 * 12) / 1000)
                            : 0) +
                            (isset($pabs_listing_teaching_v[0]->total_annua_budget)
                                ? round($pabs_listing_teaching_v[0]->total_annua_budget / 1000)
                                : 0),
                    ) }}
                </td>
            </tr>
            <tr style="background-color: slategray">
                <td colspan="3"> &nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td style="text-align: left;">Total Non Teaching - Existing</td>
                <td>{{ isset($pabs_listing_non_teaching[0]->total_emp) && $pabs_listing_non_teaching[0]->total_emp > 0 ? number_format($pabs_listing_non_teaching[0]->total_emp) : '-' }}
                </td>
                <td>{{ isset($pabs_listing_non_teaching[0]->annual_gross_salary) ? number_format(round(($pabs_listing_non_teaching[0]->annual_gross_salary - $pabs_listing_non_teaching[0]->increment_1 * 12) / 1000)) : '-' }}
                </td>
            </tr>
            <tr>
                <td style="text-align: left;">Total Non Teaching - New Hiring & Promotion Case</td>
                <td>{{ isset($pabs_listing_non_teaching_v[0]->total_emp) && $pabs_listing_non_teaching_v[0]->total_emp > 0 ? number_format($pabs_listing_non_teaching_v[0]->total_emp) : '-' }}
                </td>
                <td>{{ isset($pabs_listing_non_teaching_v[0]->total_annua_budget) && $pabs_listing_non_teaching_v[0]->total_annua_budget > 0 ? number_format(round($pabs_listing_non_teaching_v[0]->total_annua_budget / 1000)) : '-' }}
                </td>
            </tr>
            <tr>
                <td style="font-weight:600;">Sub Total (B)</td>
                <td style="font-weight:600;">
                    {{ (isset($pabs_listing_non_teaching[0]->total_emp) && $pabs_listing_non_teaching[0]->total_emp > 0
                        ? $pabs_listing_non_teaching[0]->total_emp
                        : 0) +
                        (isset($pabs_listing_non_teaching_v[0]->total_emp) && $pabs_listing_non_teaching_v[0]->total_emp > 0
                            ? $pabs_listing_non_teaching_v[0]->total_emp
                            : 0) }}
                </td>
                <td style="font-weight:600;">
                    {{ number_format(
                        (isset($pabs_listing_non_teaching[0]->annual_gross_salary)
                            ? round($pabs_listing_non_teaching[0]->annual_gross_salary / 1000) -
                                round(($pabs_listing_non_teaching[0]->increment_1 * 12) / 1000)
                            : 0) +
                            (isset($pabs_listing_non_teaching_v[0]->total_annua_budget)
                                ? round($pabs_listing_non_teaching_v[0]->total_annua_budget / 1000)
                                : 0),
                    ) }}
                </td>
            </tr>
            <tr style="background-color: slategray">
                <td colspan="3"> &nbsp;&nbsp;&nbsp;</td>
            </tr>
            @if (isset($items))
                @foreach ($items as $index => $item)
                    <tr>
                        <td style="text-align: left;">{{ $item->designation }}</td>
                        <td>{{ isset($item->item_count) && $item->item_count > 0 ? number_format($item->item_count) : '-' }}
                        </td>
                        <td>{{ isset($item->total_income) && $item->total_income > 0 ? number_format(round($item->total_income / 1000)) : '-' }}
                        </td>
                    </tr>
                @endforeach
            @endif
            <tr>
                <td style="text-align: left;">Increment</td>
                <td>-</td>
                <td>{{ isset($increment_total) && $increment_total > 0 ? number_format(round($increment_total)) : '-' }}
                </td>
            </tr>
            <tr>
                <td style="font-weight:600;">Sub Total (C)</td>
                <td style="font-weight:600;">{{ isset($a1) && $a1 > 0 ? number_format($a1) : '-' }}</td>
                <td style="font-weight:600;">
                    {{ isset($subtotal_C) && $subtotal_C > 0 ? number_format($subtotal_C) : '-' }}</td>
            </tr>
            <tr>
                <td style="font-weight:600;text-align: left">Total Amount</td>
                <td style="font-weight:600;">
                    {{ isset($total_amount_emp) && $total_amount_emp > 0 ? number_format($total_amount_emp) : '-' }}
                </td>
                <td style="font-weight:600;">
                    {{ isset($total_amount_budget) && $total_amount_budget > 0 ? number_format($total_amount_budget) : '-' }}
                </td>
            </tr>
        </tbody>


    </table>


</body>

</html>
