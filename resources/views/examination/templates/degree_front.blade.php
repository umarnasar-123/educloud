<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Degree Front</title>
    <style>

        @font-face {
            font-family: 'Comic Sans MS';
            font-weight: bold;
            font-style: normal;
            src: url('{{ storage_path('font_degree/comic.ttf') }}') format('TrueTypeUnicode');
        }

/*
       body, html {
            font-family: 'Comic Sans MS';
            font-weight: bold;
        }*/

       .waqar {
            font-family: 'Comic Sans MS';
            font-weight: bold;
        }

    </style>
</head>

<body>

{!! $tbl !!}

</body>

</html>
