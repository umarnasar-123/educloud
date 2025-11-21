<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Design Recreation</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            overflow: hidden;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
         
            background-color: #f8f8f8;
        }

        .card {
            width: 2.125in;
            height: 3.375in;
            top: 3px;
            position: relative;
            border-top: 3px solid #018341;
            overflow: hidden;
            background-color: #fff;
        }

        .card::before {
            content: "";
            position: absolute;
            width: 100%;
            height: 415px;
            background-color: #000;
            z-index: 0;
            top: 80px;
            background-image: url('{{ asset("public/assets/bgcard.png") }}');
            background-repeat: no-repeat;
            background-size: cover;
        }

        .card .top:before {
            content: "";
            position: absolute;
            width: 170px;
            height: 50px;
            background: #018341;
            left: -90px;
            transform: rotate(25deg);
            top: 35px;
        }

        .card .top:after {
            content: "";
            position: absolute;
            width: 170px;
            height: 50px;
            background: #018341;
            right: -90px;
            transform: rotate(-25deg);
            top: 35px;
        }

        .card .avtar {
            width: 55px;
            height: 55px;
            background: #000;
            position: absolute;
            left: 0;
            right: 0;
            display: block;
            margin: 0 auto;
            border-radius: 50%;
            bottom: 110px;
            z-index: 2;
        }

        .drop {
            position: absolute;
            background-color: #fff;
            width: 65px;
            height: 65px;
            border-radius: 0% 100% 100% 100%;
            transform: rotate(45deg);
            z-index: 2;
            left: 0;
            right: 0;
            margin: 0 auto;
            bottom: -78px;
        }

        .card .content {
            margin-top: 82px;
            z-index: 2;
            position: relative;
        }

        .card .content .name {
            background: #018341;
            text-align: center;
            color: #fff;
            padding: 5px;
            font-weight: 600;
            z-index: 2;
        }

        .card .content .name h4 {
            font-size: 12px;
        }

        .card .content .faculty_name {
            background: #7ed957;
            text-align: center;
            color: #000;
            padding: 5px;
            font-weight: 600;
            z-index: 2;
            font-size: 12px;
        }

        .card .footer {
            background-color: #fff;
            padding: 2px;
            border-top: 2px solid #018341;
            text-align: center;
            position: absolute;
            bottom: 8px;
        }

        .card .footer img {
            width: 55%;
        }

        /* Print styles */
        @media print {
            body {
                background-color: #fff;
                display: flex;
                justify-content: center;
                align-items: center;
                background-size: cover !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                margin: 0;
            }

            .card {
                width: 2.125in;
                height: 3.375in;
                page-break-after: always;
                margin: 0;
                padding: 0;
            }

            @page {
                size: 2.125in 3.375in;
                margin: 0;
                padding: 0;
            }
        }
    </style>
</head>

<body>
    <div class="card">
        <div class="top" style="background-color: #fff; text-align: center; position: relative; padding-top: 10px;">
            <div class="logo">
                @php
                $url = url('/public/assets/Hamdard-University-Karachi.jpg');
             @endphp
             <img src="{{$url}}" alt=""
                 style="width: 45px;z-index: 1;position: relative;margin-left: -3px;">
            </div>
            <div class="drop"></div>
            <div class="avtar"></div>
        </div>

        <div class="content">
            <div class="name" style="background: #018341;">
                <h4>Tofa</h4>
            </div>
            <div class="faculty_name">
                <h6>Faculty of Pharmacy</h6>
            </div>
        </div>

        <div class="footer">
            @php
            $url = url('/public/assets/logo.png');
      @endphp
      <img src="{{$url }}" />
        </div>
    </div>
</body>

</html>
