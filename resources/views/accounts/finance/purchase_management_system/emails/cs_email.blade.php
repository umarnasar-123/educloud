<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comparative Statement Notification</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        .container {
            width: 100%;
            max-width: 700px;
            margin: 30px auto;
            padding: 20px;
            background-color: #f4f4f4;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
        }
        .header {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #007bff;
        }
        .header img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            margin-right: 20px;
        }
        .title-bar {
            flex-grow: 1;
            text-align: center;
            /* background-color: #007bff; */
            /* color: #ffffff; */
            color: #333;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            position: relative;
        }
        .title-bar::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 10px;
            /* background-color: #0056b3; */
            border-radius: 10px 10px 0 0;
        }
        .title-bar strong {
            display: block;
            font-size: 24px;
            font-weight: bold;
        }
        .title-bar .subtitle {
            font-size: 18px;
            font-weight: 300;
            margin: 5px 0;
        }
        .title-bar .sub-subtitle {
            font-size: 16px;
            font-weight: 300;
        }
        h1 {
            color: #333;
            font-size: 22px;
            margin: 20px 0;
            text-align: center;
        }
        p {
            color: #555;
            font-size: 16px;
            line-height: 1.6;
            margin: 10px 0;
        }
        .footer {
            margin-top: 20px;
            padding: 10px;
            font-size: 14px;
            color: #777;
            text-align: center;
            border-top: 1px solid #ddd;
        }
        .footer a {
            color: #007bff;
            text-decoration: none;
        }
        .footer a:hover {
            text-decoration: underline;
        }
        .logo_div{
            margin-top: 25px;
        }
        .logo{
            /* text-align: center; */
            flex-grow: 1 !important;
            position: absolute !important;
            /* background: #ffffff !important; */
            /* top: 0 ;
            left: 0;
            width: 100%;
            height: 10px; */
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo_div">
                <img src="http://ums.hamdard.edu.pk/public/assets/images/favicon.png" class="logo" alt="Company Logo">
            </div>
            <div class="title-bar">
                <strong>PURCHASE MANAGEMENT SYSTEM</strong>
                <span class="subtitle">Hamdard University</span><br>
                <span class="sub-subtitle">Comparative Statement</span>
            </div>
        </div>
        <h1>Action Required: Comparative Statement No: {{ $cs_no }}</h1>
        <p>Dear {{ $recipient_name }},</p>
        <p>This is to inform you that a Comparative Statement (CS) No: {{ $cs_no }} has been prepared by {{ $preparer_name }} (Employee ID: {{ $preparer_id }}).</p>
        <p>You are required to take further action on this Comparative Statement.</p>
        <p>Please ensure that the necessary steps are completed promptly.</p>
        <p>Thank you for your attention to this matter.</p>
        <p>Best regards,</p>
        <p>Purchase Management System<br>
        Hamdard University</p>
        <div class="footer">
            <p>If you have any questions, please contact us at <a href="mailto:dr.purchase@hamdard.edu.pk">dr.purchase@hamdard.edu.pk</a>.</p>
        </div>
    </div>
</body>
</html>
