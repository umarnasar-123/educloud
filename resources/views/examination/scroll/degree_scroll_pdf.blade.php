<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>Examination Scroll</title>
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

        /* Hide on all pages except the first */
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
    </style>
</head>

<body>

@php $serial = 1; @endphp

@foreach ($degreeScrollGrouped as $programName => $students)
    <table class="table-container" style="margin-top: 20px;">
        <thead style="background:#e1e1e2;">
            <tr>
                <td colspan="{{ $action_type !== 'submitReport' ? 9 : 7 }}" style="text-align: center; font-weight: bold; font-size: 14px;">
                    {{ $programName }}
                </td>
            </tr>
            <tr>
                <th>S.No</th>
                <th>DS No.</th>
                <th>Student Id</th>
                <th>Enrollment No.</th>
                <th>Student Name</th>
                <th>Father Name</th>
                @if($action_type !== 'submitReport')
                    <th>Date of Birth</th>
                    <th>Passing Year</th>
                @endif
                <th>Remarks</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($students as $item)
                <tr>
                    <td>{{ $serial }}</td>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->student_id }}</td>
                    <td>{{ $item->reg_no }}</td>
                    <td>{{ $item->student_name }}</td>
                    <td>{{ $item->father_name }}</td>
                    @if($action_type !== 'submitReport')
                        <td>{{ $item->dob }}</td>
                        <td>{{ $item->posting_date }}</td>
                    @endif
                    <td>{{ $item->remarks }}</td>
                </tr>
                @php $serial++; @endphp
            @endforeach
        </tbody>
    </table>
    <div style="border-bottom: 1px solid #000 !important;margin-top: -11px"></div>
@endforeach

    <div class="footer last-page-only">
        <div class="title-signature">
            <div class="title-item">
                <span class="subtitle">&nbsp;&nbsp;&nbsp;</span>
                <br>
                <span class="subtitle">__________________________</span>
                <br>
                <span class="subtitle" style="margin-top: -25px"><b style="font-size:12px;">Controller of Examinations</b></span>
            </div>
            <div class="title-item">
                <span class="subtitle"> &nbsp;&nbsp;&nbsp;</span>
                <br>
                <span class="subtitle">__________________________</span>
                <br>
                <span class="subtitle" style="margin-top: -25px"><b style="font-size:12px;">Registrar</b></span>
            </div>
            <div class="title-item">
                <span class="subtitle"> &nbsp;&nbsp;&nbsp;</span>
                <br>
                <span class="subtitle">__________________________</span>
                <br>
                <span class="subtitle"style="margin-top: -25px"><b style="font-size:12px;">Vice Chancellor</b></span>
            </div>

            <div class="title-item">
                <span class="subtitle"> &nbsp;&nbsp;&nbsp;</span>
                <br>
                <span class="subtitle">__________________________</span>
                <br>
                <span class="subtitle" style="margin-top: -25px"><b style="font-size:12px;">Chancellor</b></span>
            </div>
        </div>
    </div>
</body>

</html>
