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
            font-size: 15px;
            font-weight: 700;
        }
        .subtitle {
            font-size: 13px;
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
            font-size: 5px;

            text-align: center;
        }


        .table-container td {
            border: 1px solid black;
            padding: 1px;
            font-size: 6px;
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
            font-size: 6px;
            margin-top: 5px;
        }
        .title-item {

            display: table-cell;
            /* border: 1px solid #000; */
            padding: 10px;
        }

        .footer {
            position: absolute;
            /* Fix the footer position */
            bottom: 0;
            /* Position at the bottom */
            left: 0;
            /* Align with left edge */
            /*margin: 20px;*/

        }
    </style>
</head>

<body>
<div class="logo">
    @php
     $userutl = 'https://ums.hamdard.edu.pk/public/assets/images/favicon.png';
$headers = @get_headers($userutl);
if (!$headers || strpos($headers[0], '404') !== false) {
    $userutl = 'http://localhost/public/assets/images/favicon.png';
}
        @endphp
    <img src="{{ $userutl }}" height="80px" width="80px" />
</div>
<div class="title">
    <div class="title-item" style="width: 8%">
    </div>
    <div class="title-item" style="width: 27%">
        <div>
            <strong class="headtitle">HAMDARD UNIVERSITY</strong>

{{--            <p class="subtitle">Main Campus</p>--}}

            <p class="subtitle">{{$faculty[0]->faculty}}</p>


        </div>


    </div>
    <div class="title-item" style="width: 40% ; text-align:center">
        <div>
            <strong class="headtitle">{{$prg_sht_nam[0]->prog_sht_name}} Final Results </strong>

            <br>
            <span class="headtitle">{{$session[0]->abc}} </span>
            <br>
            <span class="headtitle">Pending Tabulation Sheet {{$year[0]->display_value}} </span>
        </div>

    </div>
    <div class="title-item" style="width: 20%;text-align:right">
        <div>
                <span class="subtitle">
                     Print Date :
                    @php
                       echo $currentDateTime = date('D d M Y (h:i A)');
                    @endphp</span>


{{--            <br>--}}
{{--            <span class="headtitle">Offer no: 550000 </span>--}}
{{--            <br>--}}
            <span class="subtitle">From the Desk of {{auth()->user()->emp_name}}</span>
        </div>
    </div>

</div>


<br>
{{--<span style="margin-top:10px; ttext-align:center !important" class="headtitle">Student Attendance Sheet ( Spring-2024 )</span>--}}

{!! $pcv !!}


<div class="footer">
    <div class="title">

        <div class="title-item" style="width: 20%; text-align:center">
            <span class="subtitle">_______________________________</span>
            <br>
            <span class="subtitle">Dean</span>
        </div>
        <div class="title-item" style="width: 20%; text-align:center; padding-left: 300px; padding-right: 260px;">
            <span class="subtitle">__________________________________</span>
            <br>
            <span class="subtitle">Controller of Examination</span>
        </div>
        <div class="title-item" style="width: 20%; text-align:center">
            <span class="subtitle">__________________________________</span>
            <br>
            <span class="subtitle">Vice Chancellor</span>
        </div>

    </div>


</div>


</body>

</html>
