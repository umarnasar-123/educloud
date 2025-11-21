<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>PCV</title>
    <style>
        .page-break {
            page-break-after: always;
        }
    </style>
</head>
<body>


<table border="1" cellspacing="0" cellpadding="0">

    @for($a = 1; $a <= 45; $a++)
    <tr>
        @for($x = 1; $x <= 72; $x++)
        <td>Column {{$x}}</td>
        @endfor
    </tr>
    @endfor
</table>

<div class="page-break"></div>




</body>
</html>
