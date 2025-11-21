<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Exam Attendance Sheet With Picture</title>
    <style>
        /* Add your styles here */
        * {
            margin: 4px;
            padding: 4px;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            padding: 0 !important;

        }

        .logo {
            position: absolute;
            margin-left: -17px;
            margin-top: -24px;
        }

        .logo img {
            height: 90px;
            width: 100px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #e1e1e2;
        }

        /* .header {
            text-align: left;
            font-size: 20px;
            font-weight: bold;
        } */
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
            bottom: 0;
            left: 0;
            width: 100%;
            text-align: center;
            font-size: 12px;
        }

        .border {
            border-bottom: 1px solid black;
            width: 98%;
            margin-top: -17px;

            /* margin-bottom: -20px; */
        }

        /* .dashed-border {
  border-bottom: 1px dashed black;
  width: 98%;
  position: fixed;

  /* border-image: repeating-linear-gradient(90deg, black 0, black 2px) 1; */
        }

        */
    </style>

</head>

<body>



    {!! $section !!}




</body>

</html>
