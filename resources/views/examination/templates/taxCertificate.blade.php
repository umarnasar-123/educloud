<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Certificate of Collection or Deduction of Income Tax</title>
    <style>
        /* Add your styles here */
        body {
            font-family: Arial, sans-serif;

        }

        .logo {
            position: absolute;
            margin-left: -10px;
            margin-top: -20px;
        }

        .title {
            font-size: 11px;
        }

        .value {
            font-size: 12px;
        }

    </style>

</head>

<body>
<table style="margin: -25px 0px 0px -15px" border="0" width="100%">
    <tr>
        <td>
            @php
                $userutl = url('http://ums.hamdard.edu.pk/public/assets/images/favicon.png');
            @endphp
            <img src="{{ $userutl }}" height="80px" width="80px" />
        </td>
        <td>
            Certificate of Collection or Deduction of Income Tax
            <br>
            <span style="font-size: 12px;">Original / Duplicate</span>
        </td>
    </tr>
</table>

<table border="0" width="100%">
    <tr>
        <td class="title" colspan="5">&nbsp;</td>
    </tr>
    <tr>
        <td class="title" width="100">S. No.</td>
        <td class="value"><strong>{{$sno}}</strong></td>
        <td width="180"></td>
        <td class="title" style="text-align: right" >Date of Issue</td>
        <td class="value" style="text-align: right"><strong>{{$date}}</strong></td>
    </tr>
    <tr>
        <td class="title" colspan="2">Certificate that the sum of Rupees</td>
        <td class="value"><strong>{{$taxSum}}</strong></td>
        <td class="title" style="text-align: right"></td>
        <td class="value"></td>
    </tr>
    <tr>
        <td class="title" colspan="2"></td>
        <td class="value"><strong>{{$taxSumInWords}}</strong></td>
        <td class="title" style="text-align: right"></td>
        <td class="value"></td>
    </tr>
    <tr>
        <td class="title" colspan="2" width="280">on account of income tax has been collected/educted from</td>
        <td class="value"> <strong>{{$name}}</strong></td>
        <td class="title" style="text-align: right"></td>
        <td class="value"></td>
    </tr>
    <tr>
        <td class="title" colspan="2" width="280"></td>
        <td class="value"> <strong>{{$designation}}</strong></td>
        <td class="title" style="text-align: right"></td>
        <td class="value"></td>
    </tr>
    <tr>
        <td class="title" colspan="2" width="280"> Name and Address of the person from
            whom tax collected/deducted</td>
        <td class="value" colspan="3"> <strong>{{$address}}</strong></td>
    </tr>
    <tr>
        <td class="title" colspan="2" width="280"></td>
        <td class="value" colspan="3"> In case of an Individual, his/her name in full and in case of an association of
            persons/company, name and style of the association of persons/company</td>
    </tr>
    <tr>
        <td class="title" colspan="2"> having National Tax Number</td>
        <td class="value"></td>
        <td class="value" style="text-align: right" colspan="2"> (if any) and</td>
    </tr>
    <tr>
        <td class="title" colspan="2"> holder of CNIC No</td>
        <td class="value"> <strong>{{$cnic}}</strong></td>
        <td class="value" style="text-align: right" colspan="2"> (In case of an individual)</td>
    </tr>
    <tr>
        <td class="title" colspan="2"> on.</td>
        <td class="value"> <strong>various</strong></td>
        <td class="value" style="text-align: right" colspan="2"> (Date of collection / deduction)</td>
    </tr>
    <tr>
        <td class="title" colspan="2"> Or during the period</td>
        <td class="value"> <strong>{{$period}}</strong></td>
        <td class="value" style="text-align: right" colspan="2"> (Period of collection / deduction)</td>
    </tr>
    <tr>
        <td class="title" colspan="2"> under section</td>
        <td class="value"> <strong>{{$section}}</strong></td>
        <td class="value" style="text-align: right" colspan="2"> (Specify the section of Income Tax Ordinance,2001)</td>
    </tr>
    <tr>
        <td class="title" colspan="2"> On account of</td>
        <td class="value" width="200"> <strong>{{$onAccount}}</strong></td>
        <td class="value" style="text-align: right" colspan="2"> (specify nature)</td>
    </tr>
    <tr>
        <td class="title" colspan="2"> vide</td>
        <td class="value" width="200"> <strong>various</strong></td>
        <td class="value" style="text-align: right" colspan="2"> (Particular of Lc, Contract etc.)</td>
    </tr>
    <tr>
        <td class="title" colspan="2"> on the value / amount of Rupee</td>
        <td class="value" width="200"> <strong>{{$tax_salary}}</strong></td>
        <td class="value" style="text-align: right" colspan="2"> (Gross amount on which tax deducted/collected in figure)</td>
    </tr>
    <tr>
        <td class="title" colspan="5">&nbsp;</td>
    </tr>
    <tr>
        <td class="title" colspan="5">
            This is to further certify that the tax collected / deducted has been deposited in the Federal Government Account as per the
            following details:
        </td>
    </tr>
    <tr>
        <td class="title" colspan="5">&nbsp;</td>
    </tr>
    <tr>
        <td class="title" colspan="5">
            {!!$rec!!}
        </td>
    </tr>
    <tr>
        <td class="title" colspan="5">&nbsp;</td>
    </tr>
    <tr>
        <td class="value" colspan="5">
            Company / office etc. collecting/deducting the tax:
        </td>
    </tr>
    <tr>
        <td class="title">Name:</td>
        <td class="value" colspan="4">
            HAMDARD UNIVERSITY KARACHI
        </td>
    </tr>
    <tr>
        <td class="title">Address:</td>
        <td class="value" colspan="5">
            MADINAT AL HIKMAH, KARACHI 74600
        </td>
    </tr>
    <tr>
        <td class="title">NTN:</td>
        <td class="value" colspan="5">
            1506283-0
        </td>
    </tr>
    <tr>
        <td class="title" colspan="5">&nbsp;</td>
    </tr>
    <tr>
        <td colspan="5">
            <table border="0" width="100%" cellpadding="2" cellspacing="0">
                <tr>
                    <td class="title" width="40">Employee Code:</td>
                    <td class="value" width="40"><strong>{{$emp_code}}</strong></td>
                    <td class="title" width="40">Project:</td>
                    <td class="value" width="25"><strong>{{$project}}</strong></td>
                    <td class="title" width="40">Faculty:</td>
                    <td class="value" width="100"><strong>{{$faculty}}</strong></td>
                    <td class="title" width="50">&nbsp;&nbsp;Department:</td>
                    <td class="value" width="75"><strong>{{$department}}</strong></td>
                </tr>
            </table>
        </td>
    </tr>
    <tr>
        <td class="title" colspan="5">&nbsp;</td>
    </tr>
    <tr>
        <td class="title" colspan="5" style="text-align: center;">This is system generated document no signature required.</td>
    </tr>
</table>



</body>

</html>
