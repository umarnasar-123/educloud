<!DOCTYPE html>
<html>
<head>
    <title>{{ $title }}</title>
</head>
<body>
    <h1></h1>
    <img src="{{ public_path('qbank/fest_image_upload/' . $image_path->question_image_upload) }}" alt="{{ $image_path->question_image_upload }}" width="500">

</body>
</html>
