<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $title ?? 'Error' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f0f4f8;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .error-container {
            max-width: 700px;
            margin: 100px auto;
            padding: 50px;
            background-color: #ffffff;
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
            text-align: center;
            animation: fadeIn 1s ease-in-out;
        }

        .emoji {
            font-size: 64px;
            margin-bottom: 20px;
            display: inline-block;
            animation: bounce 1.5s infinite;
            transition: transform 0.3s;
        }

        .emoji:hover {
            transform: scale(1.2);
        }

        .error-title {
            font-size: 28px;
            font-weight: 700;
            color: #dc3545;
        }

        .error-message {
            font-size: 16px;
            margin-top: 12px;
            color: #6c757d;
        }

        .btn-back {
            margin-top: 30px;
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <div class="error-container">
        <div class="emoji">{{ $emoji ?? '⚠️' }}</div>
        <div class="error-title">{{ $title ?? 'Error Occurred' }}</div>
        <div class="error-message">
            {{ $message ?? 'Something went wrong. Please try again later.' }}
        </div>
        <a href="{{ $back_url ?? url()->previous() }}" class="btn btn-outline-primary btn-back">← Go Back</a>
    </div>
</body>
</html>
