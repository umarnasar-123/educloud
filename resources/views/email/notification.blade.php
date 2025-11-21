<!-- resources/views/emails/notification.blade.php -->
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Notification</title>
    <style>
        /* Add any custom styles here */
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; }
        .container { padding: 20px; }
        .footer { margin-top: 20px; font-size: 0.9em; color: #666; }
    </style>
</head>
<body>
    <div class="container">
        <p>Dear {{ $employeeName }},</p>
        <p>{{$body}}</p>
        <p>Thank you,</p>
        <p>Automatic Email from UMS</p>
        <div class="footer">
            <p>If you have any questions, please contact System Department.</p>
        </div>
    </div>
</body>
</html>
