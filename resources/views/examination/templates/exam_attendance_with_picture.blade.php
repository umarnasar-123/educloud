<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Attendance Sheet With Picture</title>
    <style>
        /* Add your styles here */
        body {
            font-family: Arial, sans-serif;

        }

        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        .header {
            text-align: center;
            font-size: 20px;
            font-weight: bold;
        }
        .info {
            display: grid;
            grid-template-columns: auto auto;
            gap: 10px;
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .info div {
            display: flex;
            flex-direction: column;
        }
        .student-img {
            width: 60px;
            height: auto;
        }

        .footer {
            position: absolute;
            /* Fix the footer position */
            bottom: 4%;
            /* Position at the bottom */
            left: 0;

        }
    </style>

</head>
<body>



{!! $section !!}




</body>
</html>
