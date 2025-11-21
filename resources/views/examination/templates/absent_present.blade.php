<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Report</title>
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
            display: table;
            width: 100%;
        }


        .title1 {
            display: flex;
            justify-content: space-between;
            margin-top: 10px
        }

        .title2 {
            justify-content: center;
            align-items: center;
            text-align: center;
            margin-top: 20px
        }

        .headtitle {
            font-size: 14px;

            font-weight: 700;
        }
        .subtitle {
            font-size: 11px;
            padding: 0px;
            margin: 0px;
            font-weight: 300;
        }
        .info-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            align-items: center;
            justify-content: center;
            margin-left: 5px;
            margin-top: 10px;
        }

        .info-grid div {
            text-align: left;
            margin-top: 15px;
        }

        .info-grid div:last-child {
            margin-top: 25px;
        }

        .table-container {
            /* border-collapse: collapse; */
            width: 100%;
            /* margin-top: 25px; */
        }

        .table-container th {
            border: 2px solid black;
            background-color: #3e9d713b;
            padding: 1px;
            font-size: 8.2px;
            font-weight: 700;
            text-align: center
        }

        ,
        .table-container td {
            border: 1px solid black;
            padding: 1px;
            font-size: 8.2px;
            text-align: center;
            white-space: nowrap;
            /* Prevent text from wrapping */
        }

        .table-container tfoot th {
            border: 2px solid black;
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
            font-size: 12px;
            margin-top: 5px;
        }
        .title-item {

            display: table-cell;
            /* border: 1px solid #000; */
            padding: 10px;
        }
    </style>
</head>

<body>
    <div class="logo">
        @php
            $userutl = url('http://ums.hamdard.edu.pk/public/assets/images/favicon.png');
        @endphp
        <img src="{{ $userutl }}" height="80px" width="80px" />
    </div>
    <div class="title">
        <div class="title-item" style="width: 8%">
        </div>
        <div class="title-item" style="width: 27%">
            <div>
                <strong class="headtitle">HAMDARD UNIVERSITY</strong>

                <p class="subtitle">{{$programs->project}}</p>

                <p class="subtitle">{{$programs->faculty}}</p>


            </div>


        </div>
        <div class="title-item" style="width: 40% ; text-align:center">
            <div>
                <strong class="headtitle">{{$programs->course_code}} {{$programs->course_title}}</strong>

                <br>
                <span class="subtitle">By</span>
                <br>
                <span class="headtitle">{{$programs->teacher}} </span>
            </div>

        </div>
        <div class="title-item" style="width: 20%;text-align:right">
            <div>
                <span class="subtitle">@php
                    echo $currentDateTime = date('D d M Y (h:i A)');
                @endphp</span>


                <br>
                <span class="headtitle">Offer no: {{$programs->offer_no}} </span>
                <br>
                <span class="subtitle">From the Desk of {{auth()->user()->emp_name}}</span>
            </div>
        </div>
    </div>
    <br>
    <span style="margin-top:10px; ttext-align:center !important" class="headtitle">Student Attendance Sheet ( {{$programs->offer_type}} )</span>

    {!! $pcv !!}
@php
    $count =1;
@endphp
<span style="margin-top:10px; ttext-align:center !important" class="headtitle">Student Attendance Percentage ( {{$programs->offer_type}} )</span>

    <table class="table-container" >
        <thead>
            <tr>
                <th style="font-size:12px !important; padding :5px">SNO</th>
                <th style="font-size:12px !important; padding :5px">Student ID</th>
                <th style='font-size:12px !important;padding :5px;text-align:left !important'>Student Name</th>
                <th style='font-size:12px !important; color : red'>A</th>
                <th style='font-size:12px !important;'>P</th>
                <th style='font-size:12px !important;'>Att %</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($percentage as $item)
                <tr>
                    <td style="font-size:12px !important; ">{{$count}}</td>
                    <td style="font-size:12px !important; font-weight:700 ">{{$item['id']}}</td>
                    <td  style='font-size:12px !important;text-align:left !important; font-weight:700'>{{$item['name']}}</td>
                    <td style='font-size:12px !important;color : red'>{{$item['A']}}</td>
                    <td style='font-size:12px !important;'>{{$item['P']}}</td>
                    <td style='font-size:12px !important;'>{{$item['per']}}%</td>
                    @php
                        $count++;
                    @endphp
                </tr>
            @endforeach
        </tbody>
    </table>



</body>

</html>
