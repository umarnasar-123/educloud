<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Assign Withholding Tax Rate To Sub GL Accounts</title>
    <style>
        /* Add your styles here */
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
            /* font-size: 12px; */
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
            /* border-collapse: collapse; */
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
    </style>
</head>

<body>
    <div class="logo">
        @php
            $userutl = url('/public/assets/images/favicon.png');
        @endphp

        <img src="{{ $userutl }}" height="80px" width="80px" />
    </div>

    <div class="title">
        <div class="title-bar">
            <strong>TAX MANAGEMENT SYSTEM</strong>
            <br>
            <span class="subtitle">HAMDARD UNIVERSITY</span>
            <br>
            <span class="sub-subtitle">Assign Withholding Tax Rate To Sub GL Accounts</span>
        </div>

        <div class="border">

        </div>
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
                $inputDate = $expWtr->created_at;

                $cleanedDate = preg_replace('/\.\d+/', '', $inputDate); 
                $cleanedDate = str_replace([' AM', ' PM'], '', $cleanedDate); 

                try {
                    $dateTime = new DateTime($cleanedDate);
                    $formattedDateTime = $dateTime->format('d-M-Y H:i:s');
                } catch (Exception $e) {
                    $formattedDateTime = 'Invalid date';
                }
                $date = date('d-m-y h:i:s');
            @endphp

            <span>
                {{-- <strong>GRN No:</strong> {{ $grn->grn_no }} --}}
            </span>
            <span style="float:right;position:fixed">
                <strong>Date: </strong>{{ $formattedDateTime }}
            </span>
            <br>

        </div>
    </div>

    <div class="title1">
        <div>
            <span><strong>Company:</strong> {{ $expWtr->company_name }} - {{ $expWtr->company_code }}</span>
            <span style="float:right;position:fixed"><strong>Print Date & Time: </strong>{{ $date }}</span>
            <br>
        </div>
    </div>

    <div class="title1">
        <div>
            <span><strong>Head Of Taxation:</strong> {{ $expWtr->head_of_taxation_name }} -
                {{ $expWtr->head_of_taxation_code }}</span>
            <span style="float:right;position:fixed"><strong>By: </strong>{{ $expWtr->emp_name }} -
                {{ $expWtr->emp_id }}</span>
            <br>
        </div>
    </div>

    <div class="title1">
        <div>
            <span><strong>Type Of Taxation:</strong> {{ $expWtr->type_of_taxation_name }} -
                {{ $expWtr->type_of_taxation_code }}</span>
        </div>
    </div>

    <table class="table-container">
        <thead>
            <tr>
                <th>S.No.</th>
                <th>Sub GL Account</th>
                <th>Tax Year</th>
                <th>Head Of Tax Section</th>
                <th>Status</th>
                {{-- <th>Tax Code</th>
                <th>Tax Rate</th> --}}
            </tr>
        </thead>
        <tbody>
            {{-- {{ dd($expWtr) }} --}}
            @foreach ($expWtr->items as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->sub_gl_acc_code }} @isset($item->sub_gl_acc_name)
                            -({{ $item->sub_gl_acc_name }})
                        @endisset
                    </td>
                    <td>
                        @isset($item->tax_year)
                            {{ $item->tax_year }}
                        @endisset
                    </td>
                    <td>{{ $item->head_of_tax_section }} @isset($item->head_of_tax_section_name)
                            -({{ $item->head_of_tax_section_name }})
                        @endisset
                    </td>
                    <td>{{ $item->wtr_dtl_status }}</td>
                    {{--  <td>{{ $item->tax_rate }}</td> --}}
                </tr>
            @endforeach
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


</body>

</html>
