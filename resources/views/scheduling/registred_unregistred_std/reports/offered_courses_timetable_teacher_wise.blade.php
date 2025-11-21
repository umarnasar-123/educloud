<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>Registered Courses Timetable Teacher Wise</title>
    <style>
        * {
            margin: 4px;
            padding: 4px;
            box-sizing: border-box;
        }

        body {
            font-family: Helvetica, sans-serif;
            padding: 0 !important;

        }

        .table-container {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }


        .table-container th,
        .table-container td {
            border: 1px solid #000;
            padding: 5px;
            text-align: left;
        }

        .title-item {
            flex: 1;
            padding: 10px;
            text-align: center;
        }

        .title-item span {
            display: block;
        }


        .title-signature {
            display: table !important;
            width: 100% !important;
            justify-content: center !important;
            align-content: center !important;
            text-align: center !important;
        }

        .title-item {
            display: table-cell !important;
            padding: 10px !important;
        }

        .footer {
            margin-top: 20px !important;
            position: relative !important;
            bottom: 0 !important;
            left: 0 !important;
        }

        @media print {
            .last-page-only {
                page-break-before: always;
            }

            @page {
                .last-page-only {
                    display: none;
                }
            }

            @page :last {
                .last-page-only {
                    display: block;
                }
            }
        }

        .subtitle {
            font-weight: 300;
            font-size: 14px;
            display: block;
        }


        .border {
            border: 1px solid #000;
        }

        @page {
            margin: 20mm;
        }

        .page-number:after {
            content: counter(page);
        }

        .sub-subtitle {
            font-weight: 100;
            font-size: 13px;
            display: block;
        }

        .title1 {
            display: flex;
            justify-content: space-between;
            margin-top: 10px;
            font-size: 12px;
        }

        .print-info {
            margin-top: 10px;
            font-size: 13px;
            border: 2px dashed black;
            padding: 10px;
            display: inline-block;
            position: absolute;
        }

        /* Ensure it only appears on the first page */
        @media print {
            .print-info {
                position: fixed;
            }

            .first-page-only {
                page-break-before: avoid;
                page-break-after: always;
            }

            @page :first {
                .first-page-only {
                    display: block;
                }
            }

            @page {
                .first-page-only {
                    display: none;
                }
            }
        }

        @page {
            size: A4;
            margin: 20mm;
            counter-increment: page;

            @bottom-right {
                content: "Page " counter(page) " of " counter(pages);
            }
        }

        .header {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 100px;
            padding: 10px 20px;
            border-bottom: 1px solid #000;
            z-index: 1000;
        }
    </style>
</head>

<body>

    <div class="header">
        <table cellpadding="0" cellspacing="0"
            style="border-collapse: collapse; width: 100%; font-family: Arial, sans-serif;">
            <thead>

                <tr>
                    <td style="border: none; text-align: left; padding: 0; white-space: nowrap; vertical-align: top;">
                        <div class="logo" style="width: 100px; height: auto; display: inline-block;margin-left:-30px">
                            <img src="{{ $userutl }}" style="max-width: 100%; height: auto;" />
                        </div>
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                    </td>

                    <td style="border: none; text-align: left; padding: 0; white-space: nowrap; vertical-align: top;"
                        colspan="7">
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        <div style="display: inline-block; margin-top: 16px;margin-bottom: -18px;margin-left:-140px">
                            <strong style="font-size: 19px;">HAMDARD UNIVERSITY</strong><br>
                            <p style="font-size: 14px; ">
                                {{ $project }}<br>
                                {{ $faculty }}
                            </p>
                        </div>
                    </td>
                    <td style="text-align: right; border: none; white-space: nowrap; vertical-align: top;">
                        <div style="margin-top:26px;margin-left: 26px">

                            <p style="font-size: 13px; margin: 0;">{{ $dateTime }}</p>
                            <p style="font-size: 13px; margin: 0;"><b>Print By:</b>{{ Auth::user()->emp_name }}</p>
                        </div>
                    </td>
                </tr>
            </thead>
        </table>
    </div>
    <br>
    <br>
    <br>
    <br>
    <br>

@foreach ($groupedRegisteredCourses as $programName => $students)
    @php $serial = 1; @endphp

    <table class="table-container" style="margin-top: 20px;">
        <thead style="background:#e1e1e2;">
            <tr>
                <td colspan="7" style="text-align: left; font-weight: bold; font-size: 14px;">
                    {{ $programName }}
                </td>
            </tr>
            <tr>
                <th>Sno</th>
                <th>Offer No</th>
                <th>Course<br>ID</th>
                <th>Course<br>Code</th>
                <th>Course<br>Name</th>
                <th>Teacher<br>Name</th>
                <th>Reg<br>Student</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($students as $item)
                <tr>
                    <td>{{ $serial }}</td>
                    <td>{{ $item->offer_no }}</td>
                    <td>{{ $item->course_id }}</td>
                    <td>{{ $item->course_code }}</td>
                    <td>{{ $item->course_title }}</td>
                    <td>{{ $item->teacher }}</td>
                    <td>{{ $item->total_registered }}</td>
                </tr>
                @php $serial++; @endphp
            @endforeach
        </tbody>
    </table>

    <div style="border-bottom: 1px solid #000 !important; margin-top: -11px;"></div>
@endforeach

</body>

</html>
