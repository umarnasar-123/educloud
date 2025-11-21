<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Scheduled Maintenance</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f9f9f9;
            color: #333;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            background: #fff;
            padding: 40px 30px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            max-width: 480px;
        }
        h1 {
            color: #d9534f;
            margin-bottom: 20px;
        }
        p {
            margin: 10px 0;
            font-size: 16px;
        }
        #countdown {
            font-size: 22px;
            font-weight: bold;
            color: #5bc0de;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Scheduled Maintenance</h1>
        <p>We apologize for the inconvenience, but this service is temporarily unavailable due to scheduled maintenance.</p>
        <p>We appreciate your patience and understanding.</p>
        <p>Please check back after the maintenance window.</p>
        <div id="countdown">Calculating time remaining...</div>
    </div>

    <script>
        function updateCountdown() {
            const now = new Date();
            let target = new Date();
            target.setHours(9, 0, 0, 0); // 9:00 AM today

            // If it's past 9 AM, set countdown to 9 AM the next day
            if (now.getHours() >= 9) {
                target.setDate(target.getDate() + 1);
            }

            const diff = target - now;
            const hours = Math.floor((diff / (1000 * 60 * 60)) % 24);
            const minutes = Math.floor((diff / (1000 * 60)) % 60);
            const seconds = Math.floor((diff / 1000) % 60);

            document.getElementById('countdown').textContent =
                `Time remaining: ${hours.toString().padStart(2, '0')}h `
                + `${minutes.toString().padStart(2, '0')}m `
                + `${seconds.toString().padStart(2, '0')}s`;
        }

        setInterval(updateCountdown, 1000);
        updateCountdown(); // initial call
    </script>
</body>
</html>
