<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Payroll Report</title>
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
            font-size: 16px;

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
            /*font-size: 8.2px;*/
            font-weight: 700;
            text-align: center
        }

        ,
        .table-container td {
            border: 1px solid black;
            padding: 1px;
            /*font-size: 8.2px;*/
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
                <p style="font-size: 14px;">BANK SUMMARY As On 31-JUL-24</p>
            </div>


        </div>
        <div class="title-item" style="width: 40% ; text-align:center">

        </div>
        <div class="title-item" style="width: 20%;text-align:right">
            <div>
                <span class="subtitle">@php
                        echo $currentDateTime = date('D d M Y (h:i A)');
                    @endphp</span>


                <br>
                <br>
                <br>

            </div>
        </div>
    </div>

    <br>

    <table class="table-container" >
        <thead>
        <tr>
            <td colspan="2">Bank Name ABL</td>
        </tr>
        <tr>
            <th>Faculty Code</th>
            <th>Amount</th>
        </tr>
        </thead>
        <tbody>
            <tr>
                <td>BCC</td>
                <td>245,092</td>
            </tr>
            <tr>
                <td>CC</td>
                <td>245,092</td>
            </tr>
            <tr>
                <td>CS</td>
                <td>245,092</td>
            </tr>
            <tr>
                <td>HACEM</td>
                <td>245,092</td>
            </tr>
            <tr>
                <td>HIESSIC</td>
                <td>245,092</td>
            </tr>
            <tr>
                <td>HUBH</td>
                <td>245,092</td>
            </tr>
            <tr>
                <td>DPT</td>
                <td>245,092</td>
            </tr>
            <tr>
                <td>HIET</td>
                <td>245,092</td>
            </tr>
            <tr>
                <td>IC</td>
                <td>245,092</td>
            </tr>
            <tr>
                <td>HDH</td>
                <td>245,092</td>
            </tr>
            <tr>
                <td>HIMSMC</td>
                <td>245,092</td>
            </tr>
            <tr>
                <td>TRNS</td>
                <td>245,092</td>
            </tr>
            <tr>
                <td>HIITC</td>
                <td>245,092</td>
            </tr>
            <tr>
                <td>NBHUH</td>
                <td>245,092</td>
            </tr>
            <tr>
                <td>HIESS</td>
                <td>245,092</td>
            </tr>
            <tr>
                <td>FOP</td>
                <td>245,092</td>
            </tr>
            <tr>
                <td>HUH</td>
                <td>245,092</td>
            </tr>
            <tr>
                <td>HIC</td>
                <td>245,092</td>
            </tr>
            <tr>
                <td>HCM</td>
                <td>245,092</td>
            </tr>
            <tr>
                <td></td>
                <td>3,307,498</td>
            </tr>
        </tbody>
    </table>



    <table class="table-container" >
        <thead>
        <tr>
            <td colspan="2">Bank Name BAH KHI</td>
        </tr>
        <tr>
            <th>Faculty Code</th>
            <th>Amount</th>
        </tr>
        </thead>
        <tbody>
        <tr>
            <td>HDH</td>
            <td>245,092</td>
        </tr>
        <tr>
            <td>BUHL</td>
            <td>245,092</td>
        </tr>
        <tr>
            <td>FOP</td>
            <td>245,092</td>
        </tr>
        <tr>
            <td>HUSD</td>
            <td>245,092</td>
        </tr>
        <tr>
            <td>HACEM</td>
            <td>245,092</td>
        </tr>
        <tr>
            <td>HIESS</td>
            <td>245,092</td>
        </tr>
        <tr>
            <td>CS</td>
            <td>245,092</td>
        </tr>
        <tr>
            <td>HIETIC</td>
            <td>245,092</td>
        </tr>
        <tr>
            <td>HUNC</td>
            <td>245,092</td>
        </tr>
        <tr>
            <td>HIET</td>
            <td>245,092</td>
        </tr>
        <tr>
            <td>IC</td>
            <td>245,092</td>
        </tr>
        <tr>
            <td>HCM</td>
            <td>245,092</td>
        </tr>
        <tr>
            <td>HUGH</td>
            <td>245,092</td>
        </tr>
        <tr>
            <td>TRNS</td>
            <td>245,092</td>
        </tr>
        <tr>
            <td>HUBH</td>
            <td>245,092</td>
        </tr>
        <tr>
            <td>NBHUH</td>
            <td>245,092</td>
        </tr>
        <tr>
            <td>MSD</td>
            <td>245,092</td>
        </tr>
        <tr>
            <td>HIC</td>
            <td>245,092</td>
        </tr>
        <tr>
            <td>CC</td>
            <td>245,092</td>
        </tr>
        <tr>
            <td>HUH</td>
            <td>3,307,498</td>
        </tr>
        <tr>
            <td>DPT</td>
            <td>245,092</td>
        </tr>
        <tr>
            <td></td>
            <td>2,588,763</td>
        </tr>
        </tbody>
    </table>



    <table class="table-container" >
        <thead>
        <tr>
            <td colspan="2">Bank Name BALFALAH-ISD</td>
        </tr>
        <tr>
            <th>Faculty Code</th>
            <th>Amount</th>
        </tr>
        </thead>
        <tbody>
        <tr>
            <td>CS</td>
            <td>130,735</td>
        </tr>
        <tr>
            <td>HIMSIC</td>
            <td>16,925</td>
        </tr>
        <tr>
            <td>HUBH</td>
            <td>245,092</td>
        </tr>
        <tr>
            <td>BUHL</td>
            <td>245,092</td>
        </tr>
        <tr>
            <td>MSD</td>
            <td>245,092</td>
        </tr>
        <tr>
            <td>HUGH</td>
            <td>245,092</td>
        </tr>
        <tr>
            <td>BAGH</td>
            <td>245,092</td>
        </tr>
        <tr>
            <td>HUSD</td>
            <td>245,092</td>
        </tr>
        <tr>
            <td></td>
            <td>569,245</td>
        </tr>
        </tbody>
    </table>



    <table class="table-container" >
        <thead>
        <tr>
            <td colspan="2">Bank Name CASH</td>
        </tr>
        <tr>
            <th>Faculty Code</th>
            <th>Amount</th>
        </tr>
        </thead>
        <tbody>
        <tr>
            <td>HIET</td>
            <td>13,117</td>
        </tr>
        <tr>
            <td>CS</td>
            <td>16,925</td>
        </tr>
        <tr>
            <td>BAGH</td>
            <td>245,092</td>
        </tr>
        <tr>
            <td></td>
            <td>26,718</td>
        </tr>
        </tbody>
    </table>


    <table class="table-container" >
        <thead>
        <tr>
            <td colspan="2">Bank Name CHEQUE</td>
        </tr>
        <tr>
            <th>Faculty Code</th>
            <th>Amount</th>
        </tr>
        </thead>
        <tbody>
        <tr>
            <td>HIPSIC</td>
            <td>29,000</td>
        </tr>
        <tr>
            <td>HIET</td>
            <td>16,925</td>
        </tr>
        <tr>
            <td>CC</td>
            <td>245,092</td>
        </tr>
        <tr>
            <td>NBHUH</td>
            <td>26,718</td>
        </tr>
        <tr>
            <td></td>
            <td>205,499</td>
        </tr>
        </tbody>
    </table>




    <table class="table-container" >
        <thead>
        <tr>
            <td colspan="2">Bank Name MEEZAN-BANK</td>
        </tr>
        <tr>
            <th>Faculty Code</th>
            <th>Amount</th>
        </tr>
        </thead>
        <tbody>
        <tr>
            <td>HIET</td>
            <td>644,729</td>
        </tr>
        <tr>
            <td>HIESS</td>
            <td>16,925</td>
        </tr>
        <tr>
            <td>FOP</td>
            <td>245,092</td>
        </tr>
        <tr>
            <td>HDH</td>
            <td>26,718</td>
        </tr>
        <tr>
            <td>HMIIPH</td>
            <td>205,499</td>
        </tr>
        <tr>
            <td>HIITC</td>
            <td>205,499</td>
        </tr>
        <tr>
            <td>CC</td>
            <td>205,499</td>
        </tr>
        <tr>
            <td>HUSD</td>
            <td>205,499</td>
        </tr>
        <tr>
            <td>HUNC</td>
            <td>205,499</td>
        </tr>
        <tr>
            <td>HCM</td>
            <td>205,499</td>
        </tr>
        <tr>
            <td>RHCN</td>
            <td>205,499</td>
        </tr>
        <tr>
            <td>BUHL</td>
            <td>205,499</td>
        </tr>
        <tr>
            <td>HACEM</td>
            <td>205,499</td>
        </tr>
        <tr>
            <td>BAGH</td>
            <td>205,499</td>
        </tr>
        <tr>
            <td>HIMSMC</td>
            <td>205,499</td>
        </tr>
        <tr>
            <td>DPT</td>
            <td>93,063</td>
        </tr>
        <tr>
            <td>HUBH</td>
            <td>205,499</td>
        </tr>
        <tr>
            <td>HIC</td>
            <td>205,499</td>
        </tr>
        <tr>
            <td>NBHUH</td>
            <td>205,499</td>
        </tr>
        <tr>
            <td>BCC</td>
            <td>205,499</td>
        </tr>
        <tr>
            <td>HUH</td>
            <td>205,499</td>
        </tr>
        <tr>
            <td>CS</td>
            <td>205,499</td>
        </tr>
        <tr>
            <td>TRNS</td>
            <td>205,499</td>
        </tr>
        <tr>
            <td></td>
            <td>4,908,550</td>
        </tr>
        </tbody>
    </table>





    <table class="table-container" >
        <thead>
        <tr>
            <td colspan="2">Bank Name UBL</td>
        </tr>
        <tr>
            <th>Faculty Code</th>
            <th>Amount</th>
        </tr>
        </thead>
        <tbody>
        <tr>
            <td>HDH</td>
            <td>5,074,971</td>
        </tr>
        <tr>
            <td>DPT</td>
            <td>16,925</td>
        </tr>
        <tr>
            <td>HIETIC</td>
            <td>245,092</td>
        </tr>
        <tr>
            <td>TRNS</td>
            <td>26,718</td>
        </tr>
        <tr>
            <td>HSL</td>
            <td>205,499</td>
        </tr>
        <tr>
            <td>CC</td>
            <td>205,499</td>
        </tr>
        <tr>
            <td>MSD</td>
            <td>205,499</td>
        </tr>
        <tr>
            <td>FOP</td>
            <td>205,499</td>
        </tr>
        <tr>
            <td>HIMSIC</td>
            <td>205,499</td>
        </tr>
        <tr>
            <td>HIESSIC</td>
            <td>205,499</td>
        </tr>
        <tr>
            <td>HUBH</td>
            <td>205,499</td>
        </tr>
        <tr>
            <td>HIC</td>
            <td>205,499</td>
        </tr>
        <tr>
            <td>HIET</td>
            <td>205,499</td>
        </tr>
        <tr>
            <td>HUSD</td>
            <td>205,499</td>
        </tr>
        <tr>
            <td>HUGH</td>
            <td>205,499</td>
        </tr>
        <tr>
            <td>HMIIPH</td>
            <td>93,063</td>
        </tr>
        <tr>
            <td>HUH</td>
            <td>205,499</td>
        </tr>
        <tr>
            <td>BAGH</td>
            <td>205,499</td>
        </tr>
        <tr>
            <td>HIITC</td>
            <td>205,499</td>
        </tr>
        <tr>
            <td>RHCN</td>
            <td>205,499</td>
        </tr>
        <tr>
            <td>CS</td>
            <td>205,499</td>
        </tr>
        <tr>
            <td>BCC</td>
            <td>205,499</td>
        </tr>
        <tr>
            <td>BUHL</td>
            <td>205,499</td>
        </tr>
        <tr>
            <td>NBHUH</td>
            <td>4,908,550</td>
        </tr>
        <tr>
            <td>HACEMIC</td>
            <td>4,908,550</td>
        </tr>
        <tr>
            <td>HCM</td>
            <td>4,908,550</td>
        </tr>
        <tr>
            <td>HIESS</td>
            <td>4,908,550</td>
        </tr>
        <tr>
            <td>HACEM</td>
            <td>4,908,550</td>
        </tr>
        <tr>
            <td>DPTIC</td>
            <td>4,908,550</td>
        </tr>
        <tr>
            <td>HUNC</td>
            <td>4,908,550</td>
        </tr>


        <tr>
            <td>HIPSIC</td>
            <td>4,908,550</td>
        </tr>
        <tr>
            <td>IC</td>
            <td>4,908,550</td>
        </tr>
        <tr>
            <td>HIMSMC</td>
            <td>4,908,550</td>
        </tr>
        </tbody>
    </table>


</body>

</html>
