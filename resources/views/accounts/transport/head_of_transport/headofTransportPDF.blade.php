<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Head Of Transport</title>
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
            margin-top: 10px
        }

        .title2 {
            justify-content: center;
            align-items: center;
            text-align: center;
            margin-top: 20px
        }

        .subtitle {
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
            border-collapse: collapse;
            width: 100%;
            margin-top: 15px;
            text-align: center;
        }

        .table-container th,
        .table-container td {
            border: 1px solid black;
            padding: 5px;
        }

        .table-container tfoot th {
            border: 2px solid black;
        }

        .signature-container {
            display: flex;
            flex-direction: row;
            margin-top: 100px;
            margin-left: 20px;
            margin-right: 20px;

        }

        .signature {
            text-align: center;
            width: 30%;
        }

        .signature-name {
            font-size: 12px;
            margin-top: 5px;
        }
    </style>
</head>

<body>
    <div class="logo">
        @php
            $userutl = url('/public/assets/images/favicon.png');
        @endphp
        <img src="{{ $userutl }}" height="100px" width="100px" />
    </div>
    <div class="title">
        <div>
            <strong>FINANCE MANAGEMENT SYSTEM</strong>
            <br>
            <span class="subtitle">HAMDARD UNIVERSITY</span>
            <br>
            <span class="subtitle">Head Of Transport</span>
        </div>
    </div>
    <div class="title1" style="margin-top:30px">
        <div>
            @php
                $dateTime = new DateTime($data_list[0]->created_at);
                // Format date as desired (day-month-year)
                $formattedDate = $dateTime->format('d-M-Y');
                $date = date('y-m-d h:i:s');
            @endphp
            <span><strong>HOT No:</strong> {{ $data_list[0]->id }}</span>
            <span style="float:right;position:fixed"><strong>Date: </strong> {{ $formattedDate }}</span>
            <br>
        </div>
    </div>
    <div class="title1">
        <div>
            <span><strong>Company Code:</strong>{{ $data_list[0]->assign_company }}</span>
            <span style="float:right;position:fixed"><strong>Print-Date: </strong> {{ $date }}</span>
            <br>
        </div>
    </div>
    <div class="title1">
        <div>
            <span><strong>Head Of Transport Code:</strong> {{ $data_list[0]->head_of_transport_code }}</span>
            <span style="float:right;position:fixed"><strong>By: </strong> {{ $userprofile->emp_name }} -
                {{ $userprofile->emp_id }}</span>
            <br>
        </div>
    </div>
    <div class="title1">
        <div>
            <span><strong>Head Of Transport Title:</strong> {{ $data_list[0]->head_of_transport_title }}</span>
        </div>
    </div>

    <table class="table-container">
        <thead>
            <tr>
                <th>Sno</th>
                <th>Company</th>
                <th>Head Of Transport Code</th>
                <th>Head Of Transport Title</th>
            </tr>
        </thead>
        <tbody>

            @foreach ($data_list as $key => $item1)
                <tr>
                    <td>{{ ++$key }}</td>
                    <td>{{ $item1->assign_company }}</td>
                    <td>{{ $item1->head_of_transport_code }}</td>
                    <td>{{ $item1->head_of_transport_title }}</td>

                </tr>
            @endforeach
        </tbody>

    </table>
    <div class="signature-container">

        <div class="title2">
            <span>_________________ </span>
            <span style="margin-left:57px">_________________ </span>
            <span style="margin-left:57px">_________________</span>
        </div>

        <div class="title2">
            <span style="margin-left:40px">Prepaid by</span>
            <span style="margin-left:127px">Verified by</span>
            <span style="margin-left:120px">Approved by HOD</span>
        </div>

    </div>

</body>

</html>
