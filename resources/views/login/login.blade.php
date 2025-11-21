<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="EDU Cloud - Next Generation Academic Management System">
    <meta name="author" content="EDU Cloud">
    <link rel="icon" type="image/svg+xml"
        href="data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 120 120' fill='none'><defs><radialGradient id='cloudGlowLogin' cx='50%' cy='50%' r='60%'><stop offset='0%' stop-color='%234cc9f0' stop-opacity='0.7'/><stop offset='100%' stop-color='%234361ee' stop-opacity='0.2'/></radialGradient><linearGradient id='cloudMainLogin' x1='0' y1='0' x2='120' y2='120' gradientUnits='userSpaceOnUse'><stop stop-color='%234cc9f0'/><stop offset='1' stop-color='%234361ee'/></linearGradient><linearGradient id='cloudAccentLogin' x1='0' y1='60' x2='120' y2='60' gradientUnits='userSpaceOnUse'><stop stop-color='%23f72585'/><stop offset='1' stop-color='%234cc9f0'/></linearGradient></defs><ellipse cx='60' cy='70' rx='48' ry='28' fill='url(%23cloudGlowLogin)'/><path d='M30 80 Q20 60 40 55 Q35 35 60 35 Q80 25 90 50 Q110 50 105 75 Q120 80 100 90 Q90 110 60 100 Q40 110 30 90 Q10 90 30 80 Z' fill='url(%23cloudMainLogin)' stroke='url(%23cloudAccentLogin)' stroke-width='2.5'/><text x='68' y='75' text-anchor='middle' font-family='Orbitron, Arial, sans-serif' font-size='22' font-weight='900' fill='%23fff' letter-spacing='2'>EDU</text><text x='68' y='98' text-anchor='middle' font-family='Orbitron, Arial, sans-serif' font-size='14' font-weight='700' fill='%234cc9f0' letter-spacing='1'>Cloud</text></svg>">

    <title>EDU Cloud Portal</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=Orbitron:wght@700;900&family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Animation Libraries -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

    <!-- Custom CSS -->
    <style>
        :root {
            --primary: #4361ee;
            --primary-light: #4895ef;
            --secondary: #3f37c9;
            --accent: #f72585;
            --dark: #1a1a2e;
            --light: #f8f9fa;
            --success: #4cc9f0;
            --warning: #f8961e;
            --danger: #ef233c;
            --gray: #6c757d;

            --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.12), 0 1px 2px rgba(0, 0, 0, 0.24);
            --shadow-md: 0 4px 6px rgba(0, 0, 0, 0.1), 0 1px 3px rgba(0, 0, 0, 0.08);
            --shadow-lg: 0 10px 25px rgba(0, 0, 0, 0.1), 0 5px 10px rgba(0, 0, 0, 0.05);
            --shadow-xl: 0 20px 40px rgba(0, 0, 0, 0.15), 0 10px 10px rgba(0, 0, 0, 0.05);

            --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            --transition-fast: all 0.15s ease-in-out;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, var(--dark) 0%, var(--secondary) 100%);
            color: white;
            min-height: 100vh;
            overflow-x: hidden;
            line-height: 1.6;
        }

        /* ==================== SPLASH SCREEN ==================== */
        .splash-screen {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, var(--dark) 0%, var(--secondary) 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            transition: all 0.8s cubic-bezier(0.645, 0.045, 0.355, 1);
        }

        .splash-content {
            text-align: center;
            position: relative;
            z-index: 2;
        }

        .splash-logo-container {
            width: 180px;
            height: 180px;
            margin: 0 auto 30px;
            perspective: 1000px;
        }

        .edu-cloud-logo {
            width: 100%;
            height: 100%;
            animation: float 3s ease-in-out infinite;
            filter: drop-shadow(0 0 25px rgba(67, 97, 238, 0.6));
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0) rotateY(0deg);
            }

            50% {
                transform: translateY(-20px) rotateY(10deg);
            }
        }

        .splash-loader {
            width: 250px;
            height: 6px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 6px;
            overflow: hidden;
            margin: 30px auto;
            box-shadow: 0 0 15px rgba(67, 97, 238, 0.3);
        }

        .splash-loader-bar {
            height: 100%;
            width: 0%;
            background: linear-gradient(90deg,
                    rgba(67, 97, 238, 0) 0%,
                    var(--primary) 20%,
                    var(--success) 50%,
                    var(--primary) 80%,
                    rgba(67, 97, 238, 0) 100%);
            animation: loading 2.5s cubic-bezier(0.785, 0.135, 0.15, 0.86) forwards;
        }

        .splash-progress {
            color: white;
            font-size: 14px;
            font-weight: 500;
            text-shadow: 0 0 10px rgba(67, 97, 238, 0.7);
        }

        .splash-brand {
            color: white;
            font-size: 24px;
            font-weight: 600;
            letter-spacing: 2px;
            margin-top: 30px;
            text-transform: uppercase;
            font-family: 'Orbitron', sans-serif;
            text-shadow: 0 0 15px rgba(67, 97, 238, 0.7);
        }

        .splash-brand::after {
            content: '';
            display: block;
            width: 50px;
            height: 3px;
            background: linear-gradient(90deg, #4361ee, #4cc9f0);
            margin: 10px auto 0;
            border-radius: 3px;
        }

        .splash-tagline {
            color: rgba(255, 255, 255, 0.7);
            font-size: 14px;
            margin-top: 15px;
            max-width: 300px;
        }

        /* Particle background */
        .particles {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 1;
        }

        .particle {
            position: absolute;
            width: 2px;
            height: 2px;
            background: white;
            border-radius: 50%;
            opacity: 0;
            animation: particle-move 10s linear infinite;
        }

        @keyframes particle-move {
            0% {
                transform: translateY(100vh) scale(0.5);
                opacity: 0;
            }

            10% {
                opacity: 0.8;
            }

            90% {
                opacity: 0.8;
            }

            100% {
                transform: translateY(-100px) scale(1.2);
                opacity: 0;
            }
        }

        @keyframes loading {
            0% {
                width: 0%;
                left: 0;
            }

            50% {
                width: 100%;
                left: 0;
            }

            100% {
                width: 0%;
                left: 100%;
            }
        }

        /* ==================== LOGIN CONTAINER ==================== */
        .login-container {
            display: none;
            min-height: 100vh;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            position: relative;
            overflow: hidden;
        }

        .login-bg-text {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 13vw;
            font-weight: 900;
            color: rgba(255, 255, 255, 0.03);
            font-family: 'Orbitron', sans-serif;
            letter-spacing: 0.5rem;
            white-space: nowrap;
            z-index: 0;
            pointer-events: none;
            user-select: none;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border-radius: 20px;
            padding: 2.5rem;
            width: 100%;
            max-width: 450px;
            box-shadow: 0 25px 45px rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.1);
            position: relative;
            z-index: 2;
            overflow: hidden;
            transition: all 0.3s ease;
            zoom: 80%;
        }

        .login-card::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(to bottom right,
                    rgba(76, 201, 240, 0.1),
                    rgba(67, 97, 238, 0.1),
                    rgba(247, 37, 133, 0.1));
            transform: rotate(45deg);
            z-index: -1;
            animation: gradientRotate 15s linear infinite;
        }

        @keyframes gradientRotate {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .login-header {
            text-align: center;
            margin-bottom: 2rem;
            position: relative;
        }

        .login-logo {
            width: 80px;
            height: 80px;
            margin: 0 auto 1rem;
            animation: pulse 2s infinite alternate;
        }

        @keyframes pulse {
            0% {
                transform: scale(1);
                filter: drop-shadow(0 0 15px rgba(76, 201, 240, 0.5));
            }

            100% {
                transform: scale(1.05);
                filter: drop-shadow(0 0 25px rgba(76, 201, 240, 0.8));
            }
        }

        .login-title {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            color: white;
            font-family: 'Orbitron', sans-serif;
            letter-spacing: 0.1rem;
            background: linear-gradient(90deg, #4cc9f0, #4361ee);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .login-subtitle {
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.7);
        }

        .form-group {
            margin-bottom: 1.5rem;
            position: relative;
        }

        .form-control {
            width: 100%;
            padding: 0.8rem 1rem;
            border: none;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.9);
            font-size: 1rem;
            color: var(--dark);
            transition: all 0.3s ease;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .form-control:focus {
            outline: none;
            background: white;
            box-shadow: 0 0 0 2px var(--primary-light), 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .form-label {
            position: absolute;
            left: 1rem;
            top: 0.8rem;
            color: var(--gray);
            transition: all 0.3s ease;
            pointer-events: none;
        }

        .form-control:focus+.form-label,
        .form-control:not(:placeholder-shown)+.form-label {
            top: -0.8rem;
            left: 0.8rem;
            font-size: 0.8rem;
            background: var(--primary);
            color: white;
            padding: 0 0.5rem;
            border-radius: 10px;
        }

        .btn {
            display: inline-block;
            padding: 0.8rem 1.5rem;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 600;
            text-align: center;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
        }

        .btn-primary {
            background: linear-gradient(90deg, var(--primary), var(--primary-light));
            color: white;
            box-shadow: 0 5px 15px rgba(67, 97, 238, 0.4);
        }

        .btn-primary:hover {
            background: linear-gradient(90deg, var(--primary-light), var(--primary));
            box-shadow: 0 8px 20px rgba(67, 97, 238, 0.6);
            transform: translateY(-2px);
        }

        .btn-block {
            display: block;
            width: 100%;
        }

        .login-footer {
            margin-top: 1.5rem;
            text-align: center;
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.7);
        }

        .login-footer a {
            color: var(--success);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .login-footer a:hover {
            color: white;
            text-decoration: underline;
        }

        /* Modern CAPTCHA Styles */
        .modern-captcha-container {
            background: rgba(255, 255, 255, 0.08);
            border-radius: 12px;
            padding: 1rem;
            border: 1px solid rgba(76, 201, 240, 0.2);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .modern-captcha-container:hover {
            border-color: rgba(76, 201, 240, 0.4);
            box-shadow: 0 6px 25px rgba(0, 0, 0, 0.15);
        }

        .captcha-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.8rem;
        }

        .captcha-label {
            font-size: 0.9rem;
            font-weight: 600;
            color: #4cc9f0;
            letter-spacing: 0.5px;
        }

        .captcha-refresh-btn {
            background: rgba(76, 201, 240, 0.1);
            border: none;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            color: #4cc9f0;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            transition: all 0.3s ease;
        }

        .captcha-refresh-btn:hover {
            background: rgba(76, 201, 240, 0.2);
            transform: rotate(90deg);
        }

        .captcha-refresh-btn .tooltip {
            position: absolute;
            top: -30px;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(0, 0, 0, 0.7);
            color: white;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.7rem;
            opacity: 0;
            visibility: hidden;
            transition: all 0.2s ease;
            white-space: nowrap;
        }

        .captcha-refresh-btn:hover .tooltip {
            opacity: 1;
            visibility: visible;
            top: -35px;
        }

        .captcha-display {
            position: relative;
            background: rgba(0, 0, 0, 0.2);
            border-radius: 8px;
            overflow: hidden;
            margin-bottom: 1rem;
            height: 75px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .captcha-image {
            margin-top: -15px;
            max-height: 100%;
            filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.2));
            transition: all 0.3s ease;
        }

        .captcha-display:hover .captcha-image {
            transform: scale(1.02);
        }

        .captcha-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg,
                    rgba(67, 97, 238, 0.1) 0%,
                    rgba(76, 201, 240, 0.1) 100%);
        }

        .captcha-hint {
            position: absolute;
            /* bottom: 0 !important; */
            margin-bottom: -60px;
            left: 0;
            width: 100%;
            background: rgba(0, 0, 0, 0.5);
            color: white;
            font-size: 0.7rem;
            text-align: center;
            padding: 4px;
        }

        .captcha-input-group {
            display: flex;
            gap: 0.5rem;
        }

        .modern-captcha-input {
            flex: 1;
            background: rgba(255, 255, 255, 0.9);
            border: 1px solid rgba(76, 201, 240, 0.3);
            border-radius: 8px;
            padding: 0.75rem 1rem;
            font-size: 1rem;
            color: #2b2d42;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .modern-captcha-input:focus {
            outline: none;
            border-color: #4cc9f0;
            box-shadow: 0 0 0 2px rgba(76, 201, 240, 0.3);
        }

        .captcha-calc-btn {
            background: rgba(76, 201, 240, 0.1);
            border: 1px solid rgba(76, 201, 240, 0.3);
            border-radius: 8px;
            width: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #4cc9f0;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .captcha-calc-btn:hover {
            background: rgba(76, 201, 240, 0.2);
            transform: translateY(-2px);
        }

        .captcha-status {
            margin-top: 0.5rem;
            padding: 0.5rem;
            border-radius: 6px;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.85rem;
            animation: fadeIn 0.3s ease;
        }

        .captcha-status.error {
            background: rgba(239, 35, 60, 0.1);
            color: #ef233c;
            border-left: 3px solid #ef233c;
        }

        .captcha-status.success {
            background: rgba(76, 201, 240, 0.1);
            color: #4cc9f0;
            border-left: 3px solid #4cc9f0;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-5px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Animation for refresh */
        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .refreshing {
            animation: spin 0.5s linear infinite;
        }

        @keyframes shake {

            0%,
            100% {
                transform: translateX(0);
            }

            20%,
            60% {
                transform: translateX(-5px);
            }

            40%,
            80% {
                transform: translateX(5px);
            }
        }

        .calculator-modal {
            display: flex !important;
            position: fixed;
            z-index: 1050;
            left: 0;
            top: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(30, 34, 90, 0.45);
            justify-content: center;
            align-items: center;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s;
        }

        .calculator-modal.show {
            display: flex !important;
            opacity: 1;
            visibility: visible;
        }

        .calculator-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(18px);
            border-radius: 20px;
            width: 90%;
            max-width: 320px;
            box-shadow: 0 15px 35px rgba(67, 97, 238, 0.18);
            overflow: hidden;
            transform: translateY(20px);
            transition: all 0.3s ease;
            border: 1.5px solid rgba(76, 201, 240, 0.18);
        }

        .calculator-modal.show .calculator-container {
            transform: translateY(0);
        }

        .calculator-header {
            background: linear-gradient(90deg, var(--primary), var(--primary-light));
            color: white;
            padding: 1rem;
            text-align: center;
            font-weight: 600;
            font-size: 1.2rem;
            letter-spacing: 1px;
        }

        .calculator-display {
            padding: 1rem;
            background: #f8f9fa;
            text-align: right;
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--dark);
            border-bottom: 1px solid #eee;
        }

        .calculator-buttons {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1px;
            background: #ddd;
        }

        .calc-btn {
            padding: 1rem;
            border: none;
            background: white;
            font-size: 1.2rem;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .calc-btn:hover {
            background: #f0f0f0;
        }

        .calc-btn.operator {
            background: #f0f0f0;
            color: var(--primary);
            font-weight: 600;
        }

        .calc-btn.operator:hover {
            background: #e0e0e0;
        }

        .calc-btn.equals {
            background: var(--primary);
            color: white;
            grid-column: span 2;
        }

        .calc-btn.equals:hover {
            background: var(--primary-light);
        }

        .calc-btn.clear {
            color: var(--danger);
        }

        .calculator-close-btn {
            position: absolute;
            top: 12px;
            right: 18px;
            background: transparent;
            border: none;
            font-size: 2rem;
            color: #4361ee;
            cursor: pointer;
            z-index: 10;
            line-height: 1;
            transition: color 0.2s;
            color: #f72585;
        }

        .calculator-close-btn:hover {
            color: #d3005f;
        }

        .calculator-container {
            position: relative;
            /* Needed for absolute close button */
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .login-container {
                padding: 1rem;
            }

            .login-card {
                padding: 1.5rem;
                max-width: 100%;
            }

            .login-logo {
                width: 60px;
                height: 60px;
            }

            .login-title {
                font-size: 1.5rem;
            }

            .login-bg-text {
                font-size: 15vw;
            }
        }

        @media (max-width: 480px) {
            .login-container {
                padding: 0.5rem;
            }

            .login-card {
                padding: 1.5rem 1rem;
            }

            .captcha-container {
                flex-direction: column;
                align-items: flex-start;
            }

            .captcha-image {
                margin-bottom: 0.5rem;
            }

            .calculator-container {
                width: 95%;
            }
        }

        .skip-splash #splashScreen {
            display: none !important;
        }

        .skip-splash #loginContainer {
            display: flex !important;
            opacity: 1 !important;
            visibility: visible !important;
        }
    </style>
</head>

<body>


    <!-- Splash Screen -->
    <div class="splash-screen" id="splashScreen">
        <div class="particles" id="particles"></div>
        <div class="splash-content">
            <div class="splash-logo-container">
                <svg class="edu-cloud-logo" viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <radialGradient id="cloudGlow" cx="50%" cy="50%" r="60%">
                            <stop offset="0%" stop-color="#4cc9f0" stop-opacity="0.7" />
                            <stop offset="100%" stop-color="#4361ee" stop-opacity="0.2" />
                        </radialGradient>
                        <linearGradient id="cloudMain" x1="0" y1="0" x2="120" y2="120"
                            gradientUnits="userSpaceOnUse">
                            <stop stop-color="#4cc9f0" />
                            <stop offset="1" stop-color="#4361ee" />
                        </linearGradient>
                        <linearGradient id="cloudAccent" x1="0" y1="60" x2="120" y2="60"
                            gradientUnits="userSpaceOnUse">
                            <stop stop-color="#f72585" />
                            <stop offset="1" stop-color="#4cc9f0" />
                        </linearGradient>
                    </defs>
                    <ellipse cx="60" cy="70" rx="48" ry="28" fill="url(#cloudGlow)" />
                    <path
                        d="M30 80 Q20 60 40 55 Q35 35 60 35 Q80 25 90 50 Q110 50 105 75 Q120 80 100 90 Q90 110 60 100 Q40 110 30 90 Q10 90 30 80 Z"
                        fill="url(#cloudMain)" stroke="url(#cloudAccent)" stroke-width="2.5" />
                    <text x="67" y="75" text-anchor="middle" font-family="Orbitron, Arial, sans-serif" font-size="22"
                        font-weight="900" fill="#fff" letter-spacing="2">EDU</text>
                    <text x="67" y="98" text-anchor="middle" font-family="Orbitron, Arial, sans-serif" font-size="14"
                        font-weight="700" fill="#4cc9f0" letter-spacing="1">Cloud</text>
                </svg>
            </div>
            <div class="splash-loader">
                <div class="splash-loader-bar"></div>
            </div>
            <div class="splash-progress" id="splashProgress">0%</div>
            <h2 class="splash-brand">EDU Cloud</h2>
            <p class="splash-tagline">Next Generation Academic Management System</p>
        </div>
    </div>
    <!-- Login Container -->
    <div class="login-container" id="loginContainer">
        <div class="login-bg-text">EDU CLOUD</div>

        <div class="login-card animate__animated animate__fadeIn">
            <div class="login-header">
                <svg class="login-logo" viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <radialGradient id="cloudGlowLogin" cx="50%" cy="50%" r="60%">
                            <stop offset="0%" stop-color="#4cc9f0" stop-opacity="0.7" />
                            <stop offset="100%" stop-color="#4361ee" stop-opacity="0.2" />
                        </radialGradient>
                        <linearGradient id="cloudMainLogin" x1="0" y1="0" x2="120"
                            y2="120" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#4cc9f0" />
                            <stop offset="1" stop-color="#4361ee" />
                        </linearGradient>
                        <linearGradient id="cloudAccentLogin" x1="0" y1="60" x2="120"
                            y2="60" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#f72585" />
                            <stop offset="1" stop-color="#4cc9f0" />
                        </linearGradient>
                    </defs>
                    <ellipse cx="60" cy="70" rx="48" ry="28"
                        fill="url(#cloudGlowLogin)" />
                    <path
                        d="M30 80 Q20 60 40 55 Q35 35 60 35 Q80 25 90 50 Q110 50 105 75 Q120 80 100 90 Q90 110 60 100 Q40 110 30 90 Q10 90 30 80 Z"
                        fill="url(#cloudMainLogin)" stroke="url(#cloudAccentLogin)" stroke-width="2.5" />
                    <text x="60" y="75" text-anchor="middle" font-family="Orbitron, Arial, sans-serif" font-size="22"
                        font-weight="900" fill="#fff" letter-spacing="2">EDU</text>
                    <text x="60" y="98" text-anchor="middle" font-family="Orbitron, Arial, sans-serif" font-size="14"
                        font-weight="700" fill="#4cc9f0" letter-spacing="1">Cloud</text>
                </svg>
                <h1 class="login-title">Welcome Back</h1>
                <p class="login-subtitle">Sign in to your EDU Cloud account</p>
            </div>

            <form method="post" action="{{ route('attempt_Login') }}" id="loginform">
                @CSRF
                <div class="form-group">
                    <input class="form-control" name="emp_id" id="emp_id" type="number" required
                        placeholder=" " autocomplete="off">
                    <label class="form-label">Employee ID</label>
                </div>

                <div class="form-group">
                    <input class="form-control" name="password" id="pass_id" type="password" required
                        placeholder=" ">
                    <label class="form-label">Password</label>
                    <div class="show-password" style="margin-top: 5px;">
                        <input type="checkbox" id="showPassToggle" style="accent-color: #4cc9f0; margin-right: 5px;">
                        <label for="showPassToggle" style="color: rgba(255,255,255,0.7); font-size: 0.9rem;">Show
                            password</label>
                    </div>
                </div>

                <div class="form-group">
                    <div class="modern-captcha-container">
                        <!-- CAPTCHA Header -->
                        <div class="captcha-header">
                            <span class="captcha-label">Security Verification</span>
                            <button type="button" class="captcha-refresh-btn" onclick="refreshCaptcha()"
                                title="Refresh CAPTCHA">
                                <i class="fas fa-sync-alt"></i>
                                <span class="tooltip">Refresh</span>
                            </button>
                        </div>

                        <!-- CAPTCHA Display -->
                        <div class="captcha-display">
                            <div class="captcha-overlay"></div>
                            <img id="captcha_image" src="{{ $base64 }}" alt="CAPTCHA Image"
                                class="captcha-image">
                            <div class="captcha-hint">Solve the equation to continue</div>
                        </div>

                        <!-- Input Field -->
                        <div class="captcha-input-group">
                            <input class="modern-captcha-input" type="text" id="captcha" name="captcha"
                                placeholder="Enter answer" required autocomplete="off">
                            <button class="captcha-calc-btn" type="button" data-bs-toggle="modal"
                                data-bs-target="#calculatorModal">
                                <i class="fas fa-calculator"></i>
                            </button>
                        </div>

                        <!-- Status Message -->
                        <div id="captcha_notice" class="captcha-status d-none">
                            <i class="fas fa-exclamation-circle"></i>
                            <span class="status-message"></span>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <div class="remember-me" style="margin-bottom: 15px;">
                        <input type="checkbox" id="rememberMe" style="accent-color: #4361ee; margin-right: 5px;">
                        <label for="rememberMe" style="color: rgba(255,255,255,0.7); font-size: 0.9rem;">Remember
                            me</label>
                    </div>
                </div>

                <div class="form-group">
                    <button id="verify_button" class="btn btn-primary btn-block" type="button">
                        <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"
                            id="verify_spinner"></span>
                        <span id="verify_text">Verify Credentials</span>
                    </button>
                </div>

                <div class="input-group mb-3" style="display: none;">
                    <input type="text" class="form-control" name="otp_code" id="input_otpcode"
                        placeholder="Enter code received in email!" aria-label="" aria-describedby="basic-addon1">
                    <div class="input-group-append">
                        <button class="btn btn-primary" type="button" id="otp_code">Generate Code!</button>
                    </div>
                </div>

                <div class="form-group" style="display: none;">
                    <button id="login_main" class="btn btn-primary btn-block" type="submit">Log In</button>
                </div>

                <div class="login-footer">
                    <a href="#" id="forgotPassword">Forgot password?</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Calculator Modal -->
    <div class="calculator-modal" id="calculatorModal">
        <div class="calculator-container">
            <button class="calculator-close-btn" type="button" aria-label="Close"
                onclick="closeCalculatorModal()">&times;</button>
            <div class="calculator-header">
                <i class="fas fa-calculator"></i> Calculator
            </div>
            <div class="calculator-display" id="calc-display">0</div>
            <div class="calculator-buttons">
                <button class="calc-btn clear" onclick="clearCalc()">C</button>
                <button class="calc-btn operator" onclick="press('(')">(</button>
                <button class="calc-btn operator" onclick="press(')')">)</button>
                <button class="calc-btn operator" onclick="press('/')">÷</button>

                <button class="calc-btn" onclick="press('7')">7</button>
                <button class="calc-btn" onclick="press('8')">8</button>
                <button class="calc-btn" onclick="press('9')">9</button>
                <button class="calc-btn operator" onclick="press('*')">×</button>

                <button class="calc-btn" onclick="press('4')">4</button>
                <button class="calc-btn" onclick="press('5')">5</button>
                <button class="calc-btn" onclick="press('6')">6</button>
                <button class="calc-btn operator" onclick="press('-')">−</button>

                <button class="calc-btn" onclick="press('1')">1</button>
                <button class="calc-btn" onclick="press('2')">2</button>
                <button class="calc-btn" onclick="press('3')">3</button>
                <button class="calc-btn operator" onclick="press('+')">+</button>

                <button class="calc-btn" onclick="press('0')">0</button>
                <button class="calc-btn" onclick="press('.')">.</button>
                <button class="calc-btn equals" onclick="calculate()">=</button>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="{{ asset('public/assets/node_modules/jquery/jquery-3.2.1.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


    <script type="text/javascript">
        document.querySelector('.captcha-calc-btn').addEventListener('click', function() {
            document.getElementById('calculatorModal').classList.add('show');
            expression = '';
            document.getElementById('calc-display').textContent = '0';
        });
        // Splash screen animation
        document.addEventListener('DOMContentLoaded', function() {
            // Create particles

            // Immediately show login form if skipping splash
            document.getElementById('loginContainer').style.display = 'flex';

            const particlesContainer = document.getElementById('particles');
            for (let i = 0; i < 50; i++) {
                const particle = document.createElement('div');
                particle.classList.add('particle');
                particle.style.left = `${Math.random() * 100}%`;
                particle.style.width = `${Math.random() * 3 + 1}px`;
                particle.style.height = particle.style.width;
                particle.style.animationDelay = `${Math.random() * 10}s`;
                particle.style.animationDuration = `${Math.random() * 10 + 5}s`;
                particlesContainer.appendChild(particle);
            }

            // Animate loader
            let progress = 0;
            const bar = document.querySelector('.splash-loader-bar');
            const progressText = document.getElementById('splashProgress');
            const splashScreen = document.getElementById('splashScreen');
            const loginContainer = document.getElementById('loginContainer');

            function animateLoader() {
                progress += Math.random() * 10 + 5;
                if (progress > 100) progress = 100;
                bar.style.width = progress + '%';
                progressText.textContent = Math.floor(progress) + '%';

                if (progress < 100) {
                    setTimeout(animateLoader, 150);
                } else {
                    setTimeout(() => {
                        splashScreen.style.opacity = '0';
                        splashScreen.style.visibility = 'hidden';
                        loginContainer.style.display = 'flex';
                    }, 500);
                }
            }

            animateLoader();
        });

        function refreshCaptcha() {
            const refreshBtn = document.querySelector('.captcha-refresh-btn i');
            refreshBtn.classList.add('refreshing');

            $.get('/refresh-captcha', function(data) {
                $('#captcha_image').attr('src', data.image);
                refreshBtn.classList.remove('refreshing');

                // Show status message
                const notice = $('#captcha_notice');
                notice.removeClass('d-none').addClass('success')
                    .find('.status-message').text('CAPTCHA refreshed. Please solve again.');

                setTimeout(() => {
                    notice.addClass('d-none').removeClass('success');
                }, 3000);
            });
        }

        // Add error styling when CAPTCHA is wrong
        function showCaptchaError(message) {
            const notice = $('#captcha_notice');
            notice.removeClass('d-none').addClass('error')
                .find('.status-message').text(message);

            // Add shake animation to the container
            const container = $('.modern-captcha-container');
            container.css('animation', 'shake 0.5s');
            setTimeout(() => {
                container.css('animation', '');
            }, 500);
        }


        let expression = '';

        // Clear on modal show
        $('#calculatorModal').on('show.bs.modal', function() {
            expression = '';
            $('#calc-display').text('0');
        });

        function press(val) {
            expression += val;
            document.getElementById('calc-display').textContent = expression || '0';
        }

        function calculate() {
            try {
                const result = eval(expression);
                document.getElementById('calc-display').textContent = result;
                expression = '' + result;
                document.getElementById('captcha').value = result;
            } catch {
                document.getElementById('calc-display').textContent = "Error";
                document.getElementById("captcha").value = '';
                expression = '';
            }
        }

        function clearCalc() {
            expression = '';
            document.getElementById('calc-display').textContent = '0';
            document.getElementById("captcha").value = '';
        }

        // ✅ Keyboard Support ONLY when modal is visible
        document.addEventListener('keydown', function(event) {
            const modalOpen = $('#calculatorModal').hasClass('show');
            if (!modalOpen) return; // Stop if modal is not open

            const key = event.key;

            // Allow digits and operators
            if (/[\d+\-*/.]/.test(key)) {
                event.preventDefault();
                press(key);
            }

            // Enter = calculate
            if (key === 'Enter') {
                event.preventDefault();
                calculate();
            }

            // Backspace = remove last character
            if (key === 'Backspace') {
                event.preventDefault();
                expression = expression.slice(0, -1);
                document.getElementById('calc-display').value = expression;
            }

            // Escape = clear
            if (key === 'Escape') {
                clearCalc();
            }
        });

        // Show password toggle
        document.getElementById('showPassToggle').addEventListener('change', function() {
            const passInput = document.getElementById('pass_id');
            passInput.type = this.checked ? 'text' : 'password';
        });

        // Forgot password
        document.getElementById('forgotPassword').addEventListener('click', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Password Recovery',
                text: 'Please contact EDU Cloud support at support@educloud.com for password recovery assistance.',
                icon: 'info',
                confirmButtonText: 'OK',
                customClass: {
                    popup: 'swal-custom-popup',
                    confirmButton: 'swal-custom-button'
                }
            });
        });

        function closeCalculatorModal() {
            document.getElementById('calculatorModal').classList.remove('show');
        }

        // Your existing splash screen JavaScript
        document.addEventListener('DOMContentLoaded', function() {
            // Create particles with dashboard color scheme
            const particlesContainer = document.getElementById('particles');
            const connectionsContainer = document.getElementById('connections');
            const particleCount = 40;

            const colors = [
                'rgba(67, 97, 238, 0.8)', // primary
                'rgba(76, 201, 240, 0.8)', // success
                'rgba(248, 150, 30, 0.8)', // warning
                'rgba(247, 37, 133, 0.8)' // accent
            ];

            const particles = [];

            // Create particles
            for (let i = 0; i < particleCount; i++) {
                const particle = document.createElement('div');
                const size = Math.random() * 8 + 4;
                const duration = Math.random() * 6 + 4;
                const delay = Math.random() * 5;
                const color = colors[Math.floor(Math.random() * colors.length)];

                particle.style.position = 'absolute';
                particle.style.width = `${size}px`;
                particle.style.height = `${size}px`;
                particle.style.background = color;
                particle.style.borderRadius = '50%';
                particle.style.left = `${Math.random() * 100}%`;
                particle.style.top = `${Math.random() * 100}%`;
                particle.style.opacity = '0';
                particle.style.boxShadow = `0 0 ${size * 2}px ${color}`;
                particle.style.animation = `particle-move ${duration}s linear infinite`;
                particle.style.animationDelay = `${delay}s`;
                particle.style.zIndex = '1';

                particlesContainer.appendChild(particle);
                particles.push({
                    element: particle,
                    x: Math.random() * 100,
                    y: Math.random() * 100
                });
            }

            function drawConnections() {
                if (!connectionsContainer) return;

                connectionsContainer.innerHTML = '';

                for (let i = 0; i < particles.length; i++) {
                    for (let j = i + 1; j < particles.length; j++) {
                        const p1 = particles[i];
                        const p2 = particles[j];

                        const dx = p1.x - p2.x;
                        const dy = p1.y - p2.y;
                        const distance = Math.sqrt(dx * dx + dy * dy);

                        if (distance < 20) {
                            const line = document.createElement('div');
                            line.style.position = 'absolute';
                            line.style.left = `${p1.x}%`;
                            line.style.top = `${p1.y}%`;
                            line.style.width = `${distance}%`;
                            line.style.height = '1px';
                            line.style.background = `linear-gradient(90deg,
                    rgba(67, 97, 238, ${1 - distance / 20}),
                    rgba(76, 201, 240, ${1 - distance / 20}))`;
                            line.style.transformOrigin = '0 0';
                            line.style.transform = `rotate(${Math.atan2(dy, dx)}rad)`;
                            line.style.zIndex = '0';

                            connectionsContainer.appendChild(line);
                        }
                    }
                }

                requestAnimationFrame(drawConnections);
            }

            // Update particle positions for connections
            function updateParticles() {
                particles.forEach(p => {
                    p.x = (p.x + (Math.random() * 0.4 - 0.2)) % 100;
                    p.y = (p.y + (Math.random() * 0.4 - 0.2)) % 100;
                    p.element.style.left = `${p.x}%`;
                    p.element.style.top = `${p.y}%`;
                });

                requestAnimationFrame(updateParticles);
            }

            // Start animations
            drawConnections();
            updateParticles();

            // Simulate loading progress
            let progress = 0;
            // const progressText = document.getElementById('progressText');
            const progressBar = document.querySelector('.splash-loader-bar');
            const progressInterval = setInterval(() => {
                progress += Math.random() * 5 + 1;
                if (progress > 100) progress = 100;
                // progressText.textContent = `${Math.floor(progress)}%`;

                // Change gradient based on progress
                const hue = 200 + (progress * 0.6); // Blue to cyan
                progressBar.style.background = `linear-gradient(90deg,
            rgba(67, 97, 238, 0) 0%,
            hsla(${hue}, 80%, 60%, 0.8) 50%,
            rgba(67, 97, 238, 0) 100%)`;

                if (progress >= 100) {
                    clearInterval(progressInterval);
                    document.body.classList.add('splash-complete');

                    // Remove splash screen after transition
                    setTimeout(() => {
                        const splash = document.getElementById('splashScreen');
                        if (splash) splash.remove();
                    }, 800);
                }
            }, 150);

            // Ensure splash screen hides even if loading is stuck
            setTimeout(() => {
                if (!document.body.classList.contains('splash-complete')) {
                    progress = 100;
                    // progressText.textContent = '100%';
                    document.body.classList.add('splash-complete');
                    setTimeout(() => {
                        const splash = document.getElementById('splashScreen');
                        if (splash) splash.remove();
                    }, 800);
                }
            }, 5000);
        });


        // let expression = '';

        // // Clear on modal show
        // $('#calculatorModal').on('show.bs.modal', function() {
        //     expression = '';
        //     $('#calc-display').val('');
        // });

        // function press(val) {
        //     expression += val;
        //     document.getElementById('calc-display').value = expression;
        // }

        // function calculate() {
        //     try {
        //         const result = eval(expression);
        //         document.getElementById('calc-display').value = result;
        //         expression = '' + result;
        //         document.getElementById('captcha').value = result;
        //     } catch {
        //         document.getElementById('calc-display').value = "Error";
        //         document.getElementById("captcha").value = '';
        //         expression = '';
        //     }
        // }

        // function clearCalc() {
        //     expression = '';
        //     document.getElementById('calc-display').value = '';
        //     document.getElementById("captcha").value = '';
        // }

        // // ✅ Keyboard Support ONLY when modal is visible
        // document.addEventListener('keydown', function(event) {
        //     const modalOpen = $('#calculatorModal').hasClass('show');
        //     if (!modalOpen) return; // Stop if modal is not open

        //     const key = event.key;

        //     // Allow digits and operators
        //     if (/[\d+\-*/.]/.test(key)) {
        //         event.preventDefault();
        //         press(key);
        //     }

        //     // Enter = calculate
        //     if (key === 'Enter') {
        //         event.preventDefault();
        //         calculate();
        //     }

        //     // Backspace = remove last character
        //     if (key === 'Backspace') {
        //         event.preventDefault();
        //         expression = expression.slice(0, -1);
        //         document.getElementById('calc-display').value = expression;
        //     }

        //     // Escape = clear
        //     if (key === 'Escape') {
        //         clearCalc();
        //     }
        // });

        function refreshCaptcha() {
            $.get('/refresh-captcha', function(data) {
                $('#captcha_image').attr('src', data.image);

                // Message show karo
                $('#captcha_notice')
                    .text('Captcha Image has been refreshed, please solve it again.')
                    .removeClass('d-none'); // in case hidden
            });
        }


        $(function() {
            $(".preloader").fadeOut();
        });

        $(function() {
            $('[data-toggle="tooltip"]').tooltip()
        });

        $('#to-recover').on("click", function() {
            $("#loginform").slideUp();
            $("#recoverform").fadeIn();


        });

        document.getElementById("loginform").addEventListener("keydown", function(event) {
            if (event.key === "Enter") {
                event.preventDefault(); // Stop form submission
            }
        });

        // ==============================================================
        // Login and Recover Password
        // ==============================================================

        function myFunction() {
            var x = document.getElementById("myInput");
            if (x.type === "password") {
                x.type = "text";
            } else {
                x.type = "password";
            }
        }

        $('#loginform').on('keydown', function(event) {
            if (event.key === 'Enter') {
                event.preventDefault(); // form submit rok dega
                return false;
            }
        });


        $('#verify_button').on('click', function() {
            // Show spinner and disable button
            $('#verify_spinner').removeClass('d-none');
            $('#verify_text').text('Verifying...');
            $('#verify_button').attr('disabled', true);

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var emp_id = $("#emp_id").val();
            var emp_pass = $("#pass_id").val();
            var captcha = $("#captcha").val();

            $.ajax({
                url: "{{ route('verify_Login') }}",
                type: "POST",
                data: {
                    emp_id: emp_id,
                    password: emp_pass,
                    captcha: captcha,
                },
                success: function(data) {


                    if (data == 'N') {

                        // refreshCaptcha();
                        // $("#verify_check_msg").html('Invalid Credentials!').show();
                        // setTimeout(() => $("#verify_check_msg").fadeOut(), 3000);
                        // setTimeout(function() {
                        //     $('#captcha_notice').addClass('d-none').text('');
                        // }, 8000);
                        // setTimeout(function() {
                        //     $("#captcha").val('');
                        //     $('#verify_spinner').addClass('d-none');
                        //     $('#verify_text').text('Verify');
                        //     $('#verify_button').attr('disabled', false);
                        // }, 3000);
                        refreshCaptcha();
                        Swal.fire({
                            title: 'Login Failed',
                            text: '⚠️ Incorrect UMS ID or Password. Please try again.',
                            icon: 'error',
                            showConfirmButton: true,
                            confirmButtonText: 'Close',
                            customClass: {
                                popup: 'swal-custom-popup',
                                title: 'swal-custom-title',
                                confirmButton: 'swal-custom-button'
                            },
                            buttonsStyling: false,
                            allowOutsideClick: false,
                            allowEscapeKey: false,
                            showCloseButton: true
                        }).then(() => {
                            // ✅ Jab Close ya X click karein tab chalega
                            $("#captcha").val('');
                            $('#verify_spinner').addClass('d-none');
                            $('#verify_text').text('Verify');
                            $('#verify_button').attr('disabled', false);
                        });

                        setTimeout(function() {
                            $('#captcha_notice').addClass('d-none').text('');
                        }, 5000);

                    } else if (data == 'login') {
                        window.location.reload();

                        $('#verify_spinner').removeClass('d-none');
                        $('#verify_text').text('Verifying...');
                        $('#verify_button').attr('disabled', true);
                    } else if (data == 'blocked') {
                        $("#captcha").val('');
                        $("#verify_check_msg").html(
                            'Too many failed login attempts. Your account has been temporarily locked for security reasons. Please try again after 24 hours or contact System Department if you need immediate assistance'
                        ).show();
                        $("#verify_button").hide();
                    } else {
                        $("#captcha").val('');
                        $("#verify_check_msg").hide();
                        $("#verify_button").hide();
                        $("#otp_code").show();
                    }
                },
                // error: function(xhr) {
                //     // Hide spinner

                //     setTimeout(function() {
                //         $('#verify_spinner').addClass('d-none');
                //         $('#verify_text').text('Verify');
                //         $('#verify_button').attr('disabled', false);
                //     }, 3000);

                //     if (xhr.status === 422) {

                //         refreshCaptcha();
                //         setTimeout(function() {
                //             $('#captcha_notice').addClass('d-none').text('');
                //         }, 8000);
                //         let errors = xhr.responseJSON.errors;

                //         if (errors.emp_id) {
                //             $("#verify_check_msg").html(errors.emp_id[0]).show();
                //             setTimeout(() => {
                //                 $("#verify_check_msg").fadeOut();
                //                 $("#captcha").val('');
                //             }, 3000);

                //         }

                //         if (errors.password) {
                //             $("#verify_check_msg").html(errors.password[0]).show();
                //             setTimeout(() => {
                //                 $("#verify_check_msg").fadeOut();
                //                 $("#captcha").val('');
                //             }, 3000);

                //         }

                //         if (errors.captcha) {
                //             $("#verify_check_msg").html(errors.captcha[0]).show();
                //             setTimeout(() => {
                //                 $("#verify_check_msg").fadeOut();
                //                 $("#captcha").val('');
                //             }, 3000);

                //         }
                //     }
                // }
                error: function(xhr) {
                    // Hide spinner after delay
                    // setTimeout(function() {
                    //     $('#verify_spinner').addClass('d-none');
                    //     $('#verify_text').text('Verify');
                    //     $('#verify_button').attr('disabled', false);
                    // }, 3000);

                    if (xhr.status === 422) {
                        refreshCaptcha();

                        setTimeout(function() {
                            $('#captcha_notice').addClass('d-none').text('');
                        }, 8000);

                        let errors = xhr.responseJSON.errors;
                        let errorMessage = '';

                        if (errors.emp_id) {
                            errorMessage += errors.emp_id[0] + '<br>';
                        }
                        if (errors.password) {
                            errorMessage += errors.password[0] + '<br>';
                        }
                        if (errors.captcha) {
                            errorMessage += errors.captcha[0] + '<br>';
                        }

                        if (errorMessage !== '') {
                            Swal.fire({
                                title: 'Validation Error',
                                html: errorMessage,
                                icon: 'error',
                                showConfirmButton: true,
                                confirmButtonText: 'Close',
                                customClass: {
                                    popup: 'swal-custom-popup',
                                    title: 'swal-custom-title',
                                    confirmButton: 'swal-custom-button'
                                },
                                buttonsStyling: false,
                                allowOutsideClick: false,
                                allowEscapeKey: false,
                                showCloseButton: true
                            }).then(() => {
                                // 👉 Close button click hone ke baad chalega
                                $("#captcha").val('');
                                $('#verify_spinner').addClass('d-none');
                                $('#verify_text').text('Verify');
                                $('#verify_button').attr('disabled', false);
                                // 👇 Yahan koi button enable/disable bhi karna ho to kar sakte ho
                                // $('#submitBtn').prop('disabled', false);
                            });
                        }
                    }

                }

            });
        });


        // $(document).on('keydown', function(event) {
        //     if (event.key === "Enter") {
        //         $.ajaxSetup({
        //             headers: {
        //                 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        //             }
        //         });
        //         var emp_id = $("#emp_id").val();
        //         var emp_pass = $("#pass_id").val();

        //         $.ajax({
        //             url: "{{ route('verify_Login') }}",
        //             type: "POST",
        //             data: {
        //                 emp_id: emp_id,
        //                 password: emp_pass,
        //                 captcha: captcha
        //             },
        //             success: function(data) {


        //                 if (data == 'N') {
        //                     $("#captcha_input").val('');
        //                     refreshCaptcha();
        //                     $("#verify_check_msg").html('Invalid Credentials!').show();
        //                     setTimeout(() => $("#verify_check_msg").fadeOut(), 3000);

        //                     setTimeout(function() {
        //                         $('#verify_spinner').addClass('d-none');
        //                         $('#verify_text').text('Verify');
        //                         $('#verify_button').attr('disabled', false);
        //                     }, 3000);
        //                 } else if (data == 'login') {
        //                     window.location.reload();

        //                     $('#verify_spinner').removeClass('d-none');
        //                     $('#verify_text').text('Verifying...');
        //                     $('#verify_button').attr('disabled', true);
        //                 } else if (data == 'blocked') {
        //                     $("#verify_check_msg").html(
        //                         'Too many failed login attempts. Your account has been temporarily locked for security reasons. Please try again after 24 hours or contact System Department if you need immediate assistance'
        //                     ).show();
        //                     $("#verify_button").hide();
        //                 } else {
        //                     $("#verify_check_msg").hide();
        //                     $("#verify_button").hide();
        //                     $("#otp_code").show();
        //                 }
        //             },
        //             error: function(xhr) {
        //                 // Hide spinner

        //                 setTimeout(function() {
        //                     $('#verify_spinner').addClass('d-none');
        //                     $('#verify_text').text('Verify');
        //                     $('#verify_button').attr('disabled', false);
        //                 }, 3000);

        //                 if (xhr.status === 422) {
        //                     $("#captcha_input").val('');
        //                     refreshCaptcha();
        //                     let errors = xhr.responseJSON.errors;

        //                     if (errors.emp_id) {
        //                         $("#verify_check_msg").html(errors.emp_id[0]).show();
        //                         setTimeout(() => $("#verify_check_msg").fadeOut(), 3000);
        //                     }

        //                     if (errors.password) {
        //                         $("#verify_check_msg").html(errors.password[0]).show();
        //                         setTimeout(() => $("#verify_check_msg").fadeOut(), 3000);
        //                     }

        //                     if (errors.captcha) {
        //                         $("#verify_check_msg").html(errors.captcha[0]).show();
        //                         setTimeout(() => $("#verify_check_msg").fadeOut(), 3000);
        //                     }
        //                 }
        //             }
        //         });
        //     }
        // });


        $('#otp_code').on('click', function() {
            var emp_id = $("#emp_id").val();

            if (emp_id == '') {

                alert('Input your UMS ID');
                document.getElementById('otp_code').disabled = false;
                return false;
            } else {
                document.getElementById('otp_code').disabled = true;
                // Disable the button after 30 seconds
                setTimeout(function() {

                    document.getElementById('otp_code').disabled = false;
                }, 30000); // 30000 milliseconds = 30 seconds
                swal({
                    title: "Email Sent",
                    text: "Check your email !",
                    icon: "success",
                    buttons: true,
                    dangerMode: false,
                })
                $("#input_otpcode").show();
                $("#login_main").show();
                $("#pass_id").show();
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                {{-- $("#report").html('<p style="text-align: center"><img src="{{asset('/public/loading_icon/Loading_2.gif')}}" width="50" ></p>'); --}}
                $.ajax({
                    url: "{{ route('otp-code') }}",
                    type: "POST",
                    data: {
                        emp_id: emp_id
                    },
                    success: function(data) {
                        $("#report").html(data.resultCurrent);
                    }
                });
            }
        });
    </script>
</body>

</html>
