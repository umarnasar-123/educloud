<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Proposed Annual Budget Top Salaries Of Employees</title>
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
            // $get_date = DB::table('proposed_annual_budget_salaries')->where('id', $pabs[0]->id)->first();
            $bud = DB::table('acc_financial_year')->where('financial_year_code', $budget_year)->first();

        @endphp

    </div>

    <div class="title">
        <div class="title-bar">
            <strong>BUDGET MANAGEMENT SYSTEM</strong>
            <br>
            <span class="subtitle">HAMDARD UNIVERSITY KARACHI</span>
            <br>
            <span class="sub-subtitle">Proposed Annual Budget Top Salaries Of Employees</span>
            <span style="font-size: 12px;font-weight: 600">For The Year ( {{ $bud->financial_year }} )</span>
        </div>

        <div class="border"></div>
    </div>

    {{-- <div class="title1" style="margin-top:10px">
        <div>

            <span>
                <strong>PABS No: </strong> {{ $pabs[0]->id }}
            </span>
            <span style="float:right;position:fixed"><strong>Date:
                </strong>{{ date('d-F-Y', strtotime($get_date->date)) }}</span>
            <br>
        </div>
    </div> --}}

    <div class="title1">
        <div>
            <span><strong>Company: </strong>HU - HAMDARD UNIVERSITY</span>
            <span style="float:right;position:fixed"><strong>Print Date & Time:
                </strong>{{ date('y-m-d h:i:s') }}</span>
            <br>
        </div>
    </div>

    {{-- <div class="title1">
        <div>
            <span><strong>Institute:</strong> {{ $pabs[0]->institute }}</span>
            @if ($pabs[0]->institute == 'ADMINISTRATION')
                <span style="float:right;position:fixed"><strong>Department: </strong>{{ $pabs[0]->department }}</span>
            @endif

            <br>
        </div>
    </div>

    <div class="title1">
        <div>
            <span><strong>Budget Type: </strong> {{ $pabs[0]->budget_type }}</span>
            <span style="float:right;position:fixed"><strong>By: </strong>{{ auth()->user()->emp_name }} -
                {{ auth()->user()->emp_id }}</span>
        </div>
    </div> --}}

    @php

        // $pabs_listing_teaching = DB::select(
        //     "SELECT *
//     FROM proposed_annual_budget_salaries_items a
//          WHERE pabs_id='" .
        //         $pabs[0]->id .
        //         "' and (SELECT category FROM employees WHERE emp_id=a.emp_id)='Teaching'
//          ORDER BY grade desc",
        // );

        // $pabs_listing_non_teaching = DB::select(
        //     "SELECT *
//      FROM proposed_annual_budget_salaries_items a
//          WHERE pabs_id='" .
        //         $pabs[0]->id .
        //         "' and (SELECT category FROM employees WHERE emp_id=a.emp_id)='Non Teaching'
//          ORDER BY grade desc",
        // );

        // $items = DB::table('annual_budget_other_emp_items')
        //     ->select('designation')
        //     ->groupBy('designation')
        //     ->orderby('designation', 'asc')
        //     ->get();
        $items = DB::table('annual_budget_other_emp_items')
            ->select('designation')
            ->whereIn('paboe_id', function ($query) use ($bud) {
                $query->select('id')->from('annual_budget_other_emp')->where('budget_year', $bud->financial_year);
            })
            ->groupBy('designation')
            ->orderBy('designation', 'asc')
            ->get();
    @endphp

    <table class="table-container">
        <thead>
            <tr>
                <th colspan="3" style="background-color: #ffffff;color:white;font-size: 12px;"></th>
                <th colspan="4" style="background-color: #333f4f;color:white;font-size: 12px;">Teaching</th>
                <th colspan="4" style="background-color: #333f4f;color:white;font-size: 12px;">Non Teaching</th>
                <th colspan="{{ count($items) + 1 }}"
                    style="background-color: #333f4f;color:white;font-size: 12px;text-align: right">(Rs. '000)</th>
            </tr>
            <tr>
                <th>S.No.</th>
                <th>Faculty</th>
                <th>Total</th>
                <th>No</th>
                <th>Existing</th>
                <th>No</th>
                <th>New Hiring</th>
                <th>No</th>
                <th>Existing</th>
                <th>No</th>
                <th>New Hiring</th>
                @php
                    $grand_total_income = [];
                @endphp
                @foreach ($items as $item)
                    @php
                        $grand_total_income[$item->designation] = 0;
                    @endphp
                    <th>{{ $item->designation }}</th>
                @endforeach

                <th>Annual Increment</th>

            </tr>
        </thead>

        @php
            $total_teaching_existing = 0;
            $total_teaching_exist_no = 0;
            $total_non_teaching_exist_no = 0;
            $total_teaching_vacant_no = 0;
            $total_non_teaching_vacant_no = 0;
            $total_teaching_vacant = 0;
            $total_non_teaching_existing = 0;
            $total_non_teaching_vacant = 0;
            $total_increment = 0;
            $total_amount = 0;
            $total_gross_salary = 0;
            $total_teaching_exist = 0;
            $total_after_increment = 0;
            $other_total = 0;
            $total = 0;
        @endphp
        <tbody>

            @foreach ($institute as $key => $item)
                @php

                    $r_institute_id = $item->institute_code;
                    $pabs_listing_teaching = DB::select(
                        "SELECT count(*) as total_emp,sum(a.annual_gross_salary) as annual_gross_salary,sum(a.total_increment) as increment_1
                FROM proposed_annual_budget_salaries_items a
                WHERE a.pabs_id in (select id from proposed_annual_budget_salaries where institute_code='" .
                            $r_institute_id .
                            "' and budget_year='" .
                            $bud->financial_year .
                            "') and (SELECT category FROM employees WHERE emp_id=a.emp_id)='Teaching'",
                    );

                    $pabs_listing_non_teaching = DB::select(
                        "SELECT count(*) as total_emp,sum(a.annual_gross_salary) as annual_gross_salary,sum(a.total_increment) as increment_1
                FROM proposed_annual_budget_salaries_items a
                WHERE a.pabs_id in (select id from proposed_annual_budget_salaries where institute_code='" .
                            $r_institute_id .
                            "' and budget_year='" .
                            $bud->financial_year .
                            "') and (SELECT category FROM employees WHERE emp_id=a.emp_id)='Non Teaching'",
                    );

                    $pabs_listing_teaching_v = DB::select(
                        "SELECT sum(no_of_position) as total_emp,sum(a.total_annua_budget) as total_annua_budget
                FROM proposed_annual_budget_vacant_items a
                WHERE a.pabvp_id in (select id from proposed_annual_budget_vacant where institute_code='" .
                            $r_institute_id .
                            "' and budget_year='" .
                            $bud->financial_year .
                            "') and a.nature_position='Teaching'",
                    );

                    $pabs_listing_non_teaching_v = DB::select(
                        "SELECT sum(no_of_position) as total_emp,sum(a.total_annua_budget) as total_annua_budget
                FROM proposed_annual_budget_vacant_items a
                WHERE a.pabvp_id in (select id from proposed_annual_budget_vacant where institute_code='" .
                            $r_institute_id .
                            "' and budget_year='" .
                            $bud->financial_year .
                            "') and a.nature_position='Non Teaching'",
                    );

                    // Sum the values for the current institute

                    // $teaching_existing = $teaching_existing = isset($teaching_existing)
                    //     ? number_format($teaching_existing, 0)
                    //     : 0;

                    $non_teaching_vacant_no = isset($pabs_listing_non_teaching_v[0]->total_emp)
                        ? $pabs_listing_non_teaching_v[0]->total_emp
                        : 0;

                    $teaching_vacant_no = isset($pabs_listing_teaching_v[0]->total_emp)
                        ? $pabs_listing_teaching_v[0]->total_emp
                        : 0;

                    $teaching_exist_no = isset($pabs_listing_teaching[0]->total_emp)
                        ? $pabs_listing_teaching[0]->total_emp
                        : 0;

                    $non_teaching_exist_no = isset($pabs_listing_non_teaching[0]->total_emp)
                        ? $pabs_listing_non_teaching[0]->total_emp
                        : 0;

                    $teaching_existing = isset($pabs_listing_teaching[0]->annual_gross_salary)
                        ? round($pabs_listing_teaching[0]->annual_gross_salary / 1000) -
                            round(($pabs_listing_teaching[0]->increment_1 * 12) / 1000)
                        : 0;
                    $teaching_vacant = isset($pabs_listing_teaching_v[0]->total_annua_budget)
                        ? round($pabs_listing_teaching_v[0]->total_annua_budget / 1000)
                        : 0;
                    $non_teaching_existing = isset($pabs_listing_non_teaching[0]->annual_gross_salary)
                        ? round($pabs_listing_non_teaching[0]->annual_gross_salary / 1000) -
                            round(($pabs_listing_non_teaching[0]->increment_1 * 12) / 1000)
                        : 0;
                    $non_teaching_vacant = isset($pabs_listing_non_teaching_v[0]->total_annua_budget)
                        ? round($pabs_listing_non_teaching_v[0]->total_annua_budget / 1000)
                        : 0;
                    $increment =
                        (isset($pabs_listing_teaching[0]->increment_1)
                            ? round(($pabs_listing_teaching[0]->increment_1 * 12) / 1000)
                            : 0) +
                        (isset($pabs_listing_non_teaching[0]->increment_1)
                            ? round(($pabs_listing_non_teaching[0]->increment_1 * 12) / 1000)
                            : 0);

                    // $total =
                    //     $teaching_existing +
                    //     $teaching_vacant +
                    //     $non_teaching_existing +
                    //     $non_teaching_vacant +
                    //     $increment +
                    //     $other_total;
                    // Accumulate the Sums
                    $total_non_teaching_vacant_no += $non_teaching_vacant_no;
                    $total_teaching_exist_no += $teaching_exist_no;
                    $total_teaching_existing += $teaching_existing;
                    $total_non_teaching_exist_no += $non_teaching_exist_no;
                    $total_teaching_vacant_no += $teaching_vacant_no;
                    $total_teaching_vacant += $teaching_vacant;
                    $total_non_teaching_existing += $non_teaching_existing;
                    $total_non_teaching_vacant += $non_teaching_vacant;
                    $total_increment += $increment;
                @endphp

                {{-- Total Income  --}}
                @php
                    $paboe = DB::table('annual_budget_other_emp')
                        ->where('institute_code', $r_institute_id)
                        ->where('budget_year', $bud->financial_year)
                        ->first();
                    $other_total = 0;
                @endphp

                @foreach ($items as $item4)
                    @php
                        if (isset($paboe)) {
                            $items_2 = DB::table('annual_budget_other_emp_items as paboei')
                                ->select('designation')
                                ->selectRaw(
                                    'sum(no_of_new_intake) as item_count, SUM(budget_income) as total_budget_income',
                                )
                                ->where('paboei.paboe_id', $paboe->id)
                                ->where('designation', $item4->designation)
                                ->groupBy('designation')
                                ->get();
                            if ($items_2->isEmpty()) {
                                $total_income = 0;
                            } else {
                                $total_income = $items_2[0]->total_budget_income;
                            }
                        } else {
                            $total_income = 0;
                        }
                    @endphp

                    @if ($total_income != 0)
                        @php
                            $other_total += $total_income / 1000;
                        @endphp
                    @endif
                @endforeach
                {{-- Total Income  --}}

                @php
                    $total +=
                        $teaching_existing +
                        $teaching_vacant +
                        $non_teaching_existing +
                        $non_teaching_vacant +
                        $increment +
                        $other_total;
                @endphp
                <tr>

                    <td>{{ ++$key }}</td>
                    <td style="text-align: left;">{{ $item->institute_name }}</td>
                    <td>{{ number_format($teaching_existing + $teaching_vacant + $non_teaching_existing + $non_teaching_vacant + $increment + $other_total, 0, '.', ',') }}
                    </td>
                    <td>{{ isset($pabs_listing_teaching[0]->total_emp) ? ($pabs_listing_teaching[0]->total_emp > 0 ? number_format($pabs_listing_teaching[0]->total_emp, 0, '.', ',') : '-') : '' }}
                    </td>
                    <td>{{ isset($teaching_existing) ? ($teaching_existing > 0 ? number_format($teaching_existing, 0, '.', ',') : '-') : '' }}
                    </td>
                    <td>{{ isset($pabs_listing_teaching_v[0]->total_emp) ? ($pabs_listing_teaching_v[0]->total_emp > 0 ? number_format($pabs_listing_teaching_v[0]->total_emp, 0, '.', ',') : '-') : '' }}
                    </td>
                    <td>{{ isset($teaching_vacant) ? ($teaching_vacant > 0 ? number_format((float) $teaching_vacant, 0, '.', ',') : '-') : '' }}
                    </td>
                    <td>{{ isset($pabs_listing_non_teaching[0]->total_emp) ? ($pabs_listing_non_teaching[0]->total_emp > 0 ? number_format($pabs_listing_non_teaching[0]->total_emp, 0, '.', ',') : '-') : '' }}
                    </td>
                    <td>{{ isset($non_teaching_existing) ? ($non_teaching_existing > 0 ? number_format((float) $non_teaching_existing, 0, '.', ',') : '-') : '' }}
                    </td>
                    <td>{{ isset($pabs_listing_non_teaching_v[0]->total_emp) ? ($pabs_listing_non_teaching_v[0]->total_emp > 0 ? number_format($pabs_listing_non_teaching_v[0]->total_emp, 0, '.', ',') : '-') : '' }}
                    </td>
                    <td>{{ isset($non_teaching_vacant) ? ($non_teaching_vacant > 0 ? number_format((float) $non_teaching_vacant, 0, '.', ',') : '-') : '' }}
                    </td>



                    @php
                        $paboe = DB::table('annual_budget_other_emp')
                            ->where('institute_code', $r_institute_id)
                            ->where('budget_year', $bud->financial_year)
                            ->first();
                    @endphp
                    @foreach ($items as $item)
                        @php
                            if (isset($paboe)) {
                                $items_2 = DB::table('annual_budget_other_emp_items as paboei')
                                    ->select('designation')
                                    ->selectRaw(
                                        'sum(no_of_new_intake) as item_count, SUM(budget_income) as total_budget_income',
                                    )
                                    ->where('paboei.paboe_id', $paboe->id)
                                    ->where('designation', $item->designation)
                                    ->groupBy('designation')
                                    ->get();
                                if ($items_2->isEmpty()) {
                                    $total_income = 0;
                                } else {
                                    // dd($items_2);
                                    $total_income = $items_2[0]->total_budget_income;
                                }
                            } else {
                                $total_income = 0;
                            }
                        @endphp
                        <td>

                            @if ($total_income != 0)
                                {{ isset($total_income) ? ($total_income > 0 ? number_format($total_income / 1000, 0, '.', ',') : '-') : '' }}


                                @php
                                    $g_val = $total_income / 1000;
                                    $grand_total_income[$item->designation] += $g_val;
                                @endphp
                            @else
                                -
                            @endif

                        </td>
                    @endforeach
                    <td>{{ isset($increment) ? ($increment > 0 ? number_format((float) $increment, 0, '.', ',') : '-') : '-' }}

                    </td>
                </tr>
            @endforeach

            <tr style="background-color: #333f4f;">
                <td style="color: white;font-weight: 700;">Total</td>
                <td></td>
                <td style="color: white;font-weight: 700;">
                    {{ number_format($total, 0, '.', ',') }}</td>
                <td style="color: white;font-weight: 700;">
                    {{ number_format($total_teaching_exist_no, 0, '.', ',') }}</td>
                <td style="color: white;font-weight: 700;">
                    {{ number_format($total_teaching_existing, 0, '.', ',') }}</td>
                <td style="color: white;font-weight: 700;">
                    {{ number_format($total_teaching_vacant_no, 0, '.', ',') }}</td>
                <td style="color: white;font-weight: 700;">
                    {{ number_format($total_teaching_vacant, 0, '.', ',') }}</td>
                <td style="color: white;font-weight: 700;">
                    {{ number_format($total_non_teaching_exist_no, 0, '.', ',') }}</td>
                <td style="color: white;font-weight: 700;">
                    {{ number_format($total_non_teaching_existing, 0, '.', ',') }}</td>
                <td style="color: white;font-weight: 700;">
                    {{ number_format($total_non_teaching_vacant_no, 0, '.', ',') }}</td>
                <td style="color: white;font-weight: 700;">
                    {{ number_format($total_non_teaching_vacant, 0, '.', ',') }}</td>
                @foreach ($items as $item)
                    <td style="color: white;font-weight: 700;">
                        {{ number_format($grand_total_income[$item->designation]) }}</td>
                @endforeach
                <td style="color: white;font-weight: 700;">{{ number_format($total_increment, 0, '.', ',') }}
                </td>
            </tr>

        </tbody>
    </table>
    <br>


    <table class="table-container_2">

        <thead>
            <tr style="background-color: #333f4f;">
                <td style="color: white;font-weight: 700;text-align:center;font-size:14px;" colspan="4">
                    Details Summary:
                </td>
            </tr>
            <tr style="background-color: #333f4f;">
                <td style="color: white;font-weight: 700;">Staff</td>
                <td></td>
                <td style="color: white;font-weight: 700;">No</td>
                <td style="color: white;font-weight: 700;">Amount</td>
                </td>
            </tr>

            <tr>
                <th style="border-bottom: 1px solid black;">Existing</th>
                <th style="border-bottom: 1px solid black;">Teaching</th>
                <th style="border-bottom: 1px solid black;">{{ number_format($total_teaching_exist_no) }}</th>
                <th style="border-bottom: 1px solid black;">{{ number_format($total_teaching_existing) }}</th>
            </tr>

            <tr>
                <th>Vacant</th>
                <th style="border-bottom: 1px solid black;">Teaching</th>
                <th style="border-bottom: 1px solid black;">
                    {{ $total_teaching_vacant_no }}</th>
                <th style="border-bottom: 1px solid black;">
                    {{ number_format($total_teaching_vacant) }}</th>
            </tr>

            <tr>
                <th style="border-bottom: 1px solid black;">Existing</th>
                <th style="border-bottom: 1px solid black;">Non Teaching</th>
                <th style="border-bottom: 1px solid black;">
                    {{ $total_non_teaching_exist_no }}
                </th>
                <th style="border-top: 1px solid black;border-bottom: 1px solid black;">
                    {{ number_format($total_non_teaching_existing) }}
                </th>
            </tr>

            <tr>
                <th style="border-top: 1px solid black;border-bottom: 1px solid black;">Vacant
                </th>
                <th style="border-bottom: 1px solid black;">Non Teaching</th>
                <th style="border-top: 1px solid black;border-bottom: 1px solid black;">
                    {{ $total_non_teaching_vacant_no }}
                </th>
                <th style="border-top: 1px solid black;border-bottom: 1px solid black;">
                    {{ number_format($total_non_teaching_vacant) }}
                </th>
            </tr>

            <tr>
                <th style="border-top: 1px solid black;"></th>
                <th style="border-top: 1px solid black;"></th>
            </tr>

        </thead>

        <tr style="background-color: #333f4f;">
            <td></td>
            <td style="color: white;font-weight: 700;">Sub Total</td>
            <td style="color: white;font-weight: 700;">
                {{ $total_teaching_exist_no + $total_non_teaching_exist_no + $total_non_teaching_vacant_no + $total_teaching_vacant_no }}
            </td>
            <td style="color: white;font-weight: 700;">
                {{ number_format($total_teaching_existing + $total_non_teaching_existing + $total_non_teaching_vacant + $total_teaching_vacant) }}
            </td>
        </tr>
    </table>


    <table class="table-container_2">
        <thead>
            @php
                $b_total = 0;
            @endphp
            @foreach ($items as $item)
                <tr>
                    <th style="border-top: 1px solid black;border-bottom: 1px solid black;">{{ $item->designation }}
                    </th>
                    <th style="border-bottom: 1px solid black;">&nbsp;&nbsp;</th>

                    <th style="border-top: 1px solid black;border-bottom: 1px solid black;">
                        {{ number_format($grand_total_income[$item->designation]) }}</th>
                    @php
                        $b_total += $grand_total_income[$item->designation];
                    @endphp
                </tr>
            @endforeach
            <tr>
                <th style="border-top: 1px solid black;border-bottom: 1px solid black;">Annual Increment
                </th>
                <th style="border-bottom: 1px solid black;"> &nbsp;</th>

                <th style="border-top: 1px solid black;border-bottom: 1px solid black;">
                    {{ number_format($total_increment, 0, '.', ',') }}</th>
            </tr>

            <tr>
                <th style="border-top: 1px solid black;"></th>
                <th style="border-top: 1px solid black;"></th>
                <th style="border-top: 1px solid black;"></th>
            </tr>
        </thead>

        <tr style="background-color: #333f4f;">
            <td style="color: white;font-weight: 700;">Sub Total</td>
            <td style="color: white;font-weight: 700;"></td>
            <td style="color: white;font-weight: 700;">{{ number_format($b_total + $total_increment) }}</td>

        </tr>


        <tr style="background-color: #333f4f;">
            <td style="color: white;font-weight: 700;">Grand Total</td>
            <td style="color: white;font-weight: 700;">
                {{ $total_teaching_exist_no + $total_non_teaching_exist_no + $total_non_teaching_vacant_no + $total_teaching_vacant_no }}
            </td>
            <td style="color: white;font-weight: 700;">
                {{ number_format($b_total + $total_increment + $total_teaching_existing + $total_non_teaching_existing + $total_non_teaching_vacant + $total_teaching_vacant) }}
            </td>
        </tr>

    </table>

</body>

</html>
