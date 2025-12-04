<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Professional Student ID Card</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .id-card-container {
            width: 350px;
            height: 520px;
            background: linear-gradient(135deg, #00416a, #799fbb);
            border-radius: 20px;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            color: white;
            position: relative;
        }

        .id-card-header {
            background-color: rgba(255, 255, 255, 0.15);
            padding: 20px;
            text-align: center;
            backdrop-filter: blur(10px);
        }

        .university-name {
            font-size: 1.4em;
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: 5px;
        }

        .university-motto {
            font-size: 0.75em;
            opacity: 0.9;
            font-weight: 300;
        }

        .id-card-body {
            padding: 25px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .student-photo-container {
            width: 120px;
            height: 140px;
            border: 4px solid white;
            border-radius: 10px;
            margin-bottom: 20px;
            background-color: #e0e0e0; /* Placeholder color */
            display: flex;
            align-items: center;
            justify-content: center;
            color: #666;
            font-size: 0.8em;
            overflow: hidden;
        }
        .student-photo {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .student-info {
            width: 100%;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding-bottom: 8px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            font-size: 0.9em;
        }

        .info-label {
            font-weight: 600;
            color: #d1e8ff;
            flex: 1;
        }

        .info-value {
            font-weight: 400;
            flex: 2;
            text-align: right;
        }

        .id-card-footer {
            background-color: rgba(0, 0, 0, 0.2);
            padding: 15px;
            text-align: center;
            position: absolute;
            bottom: 0;
            width: 100%;
            font-size: 0.7em;
            font-weight: 300;
        }

        .barcode {
            margin-top: 10px;
            height: 40px;
            background-color: #333; /* Simulated barcode */
            width: 80%;
            margin-left: auto;
            margin-right: auto;
            border-radius: 4px;
        }

        .logo {
            position: absolute;
            top: 20px;
            right: 20px;
            width: 50px;
            height: 50px;
            background-color: rgba(255,255,255,0.9);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: #00416a;
            font-size: 0.8em;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="id-card-container">
        <div class="logo">HU<br>Logo</div>
        <div class="id-card-header">
            <div class="university-name">HAMDARD UNIVERSITY</div>
            <div class="university-motto">In Pursuit of Excellence</div>
        </div>
        <div class="id-card-body">
            <div class="student-photo-container">
                <!-- <img src="student-picture.jpg" alt="Student Photo" class="student-photo"> -->
                Student Photo
            </div>
            <div class="student-info">
                <div class="info-row">
                    <span class="info-label">Name:</span>
                    <span class="info-value">Syed Sami Ur Rahman</span>
                </div>
                <div class="info-row">
                    <span class="info-label">F.Name:</span>
                    <span class="info-value">Muhammad Matiur Rahman</span>
                </div>
                <div class="info-row">
                    <span class="info-label">SP ID:</span>
                    <span class="info-value">2886-2022</span>
                </div>
                <div class="info-row">
                    <span class="info-label">PNIC:</span>
                    <span class="info-value">42101-2412599-7</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Program:</span>
                    <span class="info-value">MSCS (SE)</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Cell:</span>
                    <span class="info-value">0321-8714974</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Address:</span>
                    <span class="info-value">H.No L-68, 7-D2, N. Karachi</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Blood Gr:</span>
                    <span class="info-value">---</span>
                </div>
            </div>
            <div class="barcode"></div>
        </div>
        <div class="id-card-footer">
            Registrar Contact: +92-21-111-111-111 | In Case of Lost & Found, contact Registrar Office.
        </div>
    </div>
</body>
</html>
