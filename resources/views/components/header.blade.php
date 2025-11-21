<?php
$userinfo = Session::get('userinfo');

$userid = $userinfo->emp_id;
$user_name = $userinfo->emp_name;
//dd($user_name=$userinfo->emp_name);
?>
<!-- Add this to your <head> -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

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

        --header-height: 70px;
        --header-bg: #ffffff;
        --header-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);

        --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        --transition-fast: all 0.15s ease-in-out;
    }

    /* Modern Header Base */
    .erp-header {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        height: var(--header-height);
        background: var(--header-bg);
        box-shadow: var(--header-shadow);
        z-index: 1000;
        display: flex;
        align-items: center;
        padding: 0 2rem;
        transition: var(--transition);
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
    }

    .erp-header:hover {
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
    }

    /* Logo Design */
    .header-logo {
        display: flex;
        align-items: center;
        margin-right: 3rem;
        transition: var(--transition);
    }

    .logo-icon {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 12px;
        transition: var(--transition);
    }

    .logo-icon i {
        color: white;
        font-size: 1.5rem;
    }

    .logo-text {
        font-size: 1.5rem;
        font-weight: 700;
        background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        transition: var(--transition);
    }

    .header-logo:hover {
        transform: translateX(5px);
    }

    .header-logo:hover .logo-icon {
        transform: rotate(15deg) scale(1.1);
        box-shadow: 0 5px 15px rgba(67, 97, 238, 0.4);
    }

    /* Navigation */
    .header-nav {
        display: flex;
        align-items: center;
        flex-grow: 1;
    }

    .nav-item {
        margin-right: 1.5rem;
        position: relative;
    }

    .nav-link {
        color: var(--dark);
        font-weight: 500;
        padding: 0.5rem 1rem;
        border-radius: 8px;
        transition: var(--transition);
        display: flex;
        align-items: center;
    }

    .nav-link i {
        margin-right: 8px;
        font-size: 1.1rem;
        transition: var(--transition);
    }

    .nav-link:hover {
        color: var(--primary);
        background: rgba(67, 97, 238, 0.05);
        transform: translateY(-2px);
    }

    .nav-link:hover i {
        transform: scale(1.2);
    }

    .dashboard-btn {
        background: var(--primary);
        color: white;
        padding: 0.75rem 1.5rem;
        border-radius: 8px;
        font-weight: 500;
        transition: var(--transition);
        display: flex;
        align-items: center;
        box-shadow: var(--shadow-sm);
    }

    .dashboard-btn:hover {
        background: var(--secondary);
        transform: translateY(-3px);
        box-shadow: var(--shadow-md);
    }

    .dashboard-btn i {
        margin-right: 8px;
    }

    /* Right Side Controls */
    .header-controls {
        display: flex;
        align-items: center;
        margin-left: auto;
    }

    .notification-bell {
        position: relative;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(67, 97, 238, 0.1);
        border-radius: 50%;
        margin-right: 1rem;
        transition: var(--transition);
        cursor: pointer;
    }

    .notification-bell:hover {
        background: rgba(67, 97, 238, 0.2);
        animation: ring 0.5s ease-in-out;
    }

    @keyframes ring {
        0% {
            transform: rotate(0deg);
        }

        25% {
            transform: rotate(15deg);
        }

        50% {
            transform: rotate(-10deg);
        }

        75% {
            transform: rotate(5deg);
        }

        100% {
            transform: rotate(0deg);
        }
    }

    .notification-badge {
        position: absolute;
        top: -5px;
        right: -5px;
        background: var(--accent);
        color: white;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.7rem;
        font-weight: bold;
        box-shadow: 0 0 10px rgba(247, 37, 133, 0.3);
        animation: pulse 1.5s infinite;
    }

    @keyframes pulse {
        0% {
            transform: scale(1);
        }

        50% {
            transform: scale(1.1);
        }

        100% {
            transform: scale(1);
        }
    }

    /* User Profile */
    .user-profile {
        display: flex;
        align-items: center;
        padding: 0.25rem 0.5rem 0.25rem 1rem;
        border-radius: 30px;
        background: rgba(67, 97, 238, 0.1);
        transition: var(--transition);
        cursor: pointer;
    }

    .user-profile:hover {
        background: rgba(67, 97, 238, 0.2);
        transform: translateY(-2px);
    }

    .user-avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid rgba(67, 97, 238, 0.2);
        margin-left: 0.5rem;
        transition: var(--transition);
    }

    .user-profile:hover .user-avatar {
        border-color: var(--primary);
        transform: scale(1.05);
    }

    .user-name {
        font-weight: 500;
        margin-right: 0.5rem;
        transition: var(--transition);
    }

    .user-profile:hover .user-name {
        color: var(--primary);
    }

    .dropdown-arrow {
        transition: var(--transition);
    }

    .user-profile:hover .dropdown-arrow {
        transform: rotate(180deg);
        color: var(--primary);
    }

    /* Dropdown Menu */
    .dropdown-menu {
        border: none;
        border-radius: 12px;
        box-shadow: var(--shadow-xl);
        padding: 0.5rem 0;
        min-width: 200px;
        transform-origin: top right;
        animation: fadeIn 0.2s ease-out forwards;
        border: 1px solid rgba(0, 0, 0, 0.05);
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .dropdown-item {
        padding: 0.75rem 1.5rem;
        font-weight: 500;
        transition: var(--transition);
        display: flex;
        align-items: center;
    }

    .dropdown-item i {
        margin-right: 10px;
        color: var(--primary);
        width: 20px;
        text-align: center;
    }

    .dropdown-item:hover {
        background: rgba(67, 97, 238, 0.05);
        color: var(--primary);
        padding-left: 1.75rem;
    }

    /* Responsive Adjustments */
    @media (max-width: 992px) {
        .header-nav {
            display: none;
        }

        .header-logo {
            margin-right: auto;
        }

        .dashboard-btn {
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
        }

        .user-name {
            display: none;
        }
    }


    .toast {
        position: absolute;
        top: 25px;
        right: 30px;
        border-radius: 12px;
        background: #fff;
        padding: 20px 35px 20px 25px;
        box-shadow: 0 6px 20px -5px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        transform: translateX(calc(100% + 30px));
        transition: all 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.35);
        z-index: 9999;
    }

    .toast.active {
        transform: translateX(0%);
        z-index: 9999;
        opacity: 1;
    }

    .toast .toast-content {
        display: flex;
        align-items: center;
    }

    .toast-content .check {
        display: flex;
        align-items: center;
        justify-content: center;
        height: 35px;
        min-width: 35px;
        background-color: #04aa6d;
        color: #fff;
        font-size: 20px;
        border-radius: 50%;
    }

    .toast-content .message {
        display: flex;
        flex-direction: column;
        margin: 0 20px;
    }

    .message .text {
        font-size: 16px;
        font-weight: 400;
        color: #666666;
    }

    .message .text.text-1 {
        font-weight: 600;
        color: #333;
    }

    .toast .close {
        position: absolute;
        top: 10px;
        right: 15px;
        padding: 5px;
        cursor: pointer;
        opacity: 0.7;
    }

    .toast .close:hover {
        opacity: 1;
    }

    .toast .progress {
        position: absolute;
        bottom: 0;
        left: 0;
        height: 3px;
        width: 100%;

    }

    .toast .progress:before {
        content: "";
        position: absolute;
        bottom: 0;
        right: 0;
        height: 100%;
        width: 100%;
        background-color: #04aa6d;
    }

    .progress.active:before {
        animation: progress 5s linear forwards;
    }

    @keyframes progress {
        100% {
            right: 100%;
        }
    }

    .toast.active~button {
        pointer-events: none;
    }

    .animated-bell {
        display: inline-block !important;
        transition: transform 0.2s ease-in-out !important;
    }

    @keyframes ring {
        0% {
            transform: rotate(0deg) !important;
        }

        25% {
            transform: rotate(15deg) !important;
        }

        50% {
            transform: rotate(-10deg) !important;
        }

        75% {
            transform: rotate(5deg) !important;
        }

        100% {
            transform: rotate(0deg) !important;
        }
    }

    .notif-icon {
        position: relative !important;
        display: inline-block !important;
        font-size: 20px !important;
        color: #ffffff !important;
        transition: color 0.3s ease !important;
        cursor: pointer !important;
    }

    .notif-icon:hover {
        color: #f6ff00 !important;
        animation: ring 0.5s ease-in-out infinite !important;
    }

    .notif-badge {
        position: absolute !important;
        top: 0px !important;
        right: -13px !important;
        background-color: #f44336 !important;
        color: white !important;
        border-radius: 50% !important;
        width: 20px !important;
        height: 20px !important;
        font-size: 13px !important;
        text-align: center !important;
        line-height: 20px !important;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.3) !important;
        padding: 0 !important;
        transition: transform 0.2s ease !important;
    }

    .notif-badge:hover {
        transform: scale(1.2) !important;
    }

    .notif-dropdown {
        width: 320px !important;
        font-family: 'Arial', sans-serif !important;
        margin: 0 !important;
        padding: 0 !important;
        background-color: #cdcdcd !important;
        border-radius: 8px !important;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2) !important;
        background-color: #ffffff !important;
        z-index: 1000 !important;
        padding: 15px !important;
        transition: opacity 0.3s ease !important, transform 0.3s ease !important;
        opacity: 0 !important;
        transform: translateY(-10px) !important;
    }

    .notif-dropdown.show {
        opacity: 1 !important;
        transform: translateY(0) !important;
    }

    .notif-title {
        font-weight: bold !important;
        font-size: 18px !important;
        color: #333 !important;
        margin-bottom: 10px !important;
        text-align: center !important;
        border-bottom: 3px solid #b4b4b4 !important;
        padding-bottom: 5px !important;
    }

    .notif-item {
        padding: 12px;
        border-radius: 4px;
        background-color: #89ff896e;
        border-left: 5px solid #00da00;
        transition: background-color 0.3s ease, transform 0.3s ease;
        margin-bottom: 8px;
        position: relative;
    }

    .notif-item::before {
        content: "";
        position: absolute;
        top: 10px;
        left: -10px;
        width: 0;
        height: 0;
        border-top: 10px solid transparent;
        border-bottom: 10px solid transparent;
        border-right: 10px solid #ccffcc;
    }


    .notif-item-light-blue {
        background-color: #e0f7fa;
        border-left: 5px solid #007bff;
        position: relative;
        padding-left: 15px;
        transition: background-color 0.3s ease, transform 0.3s ease, box-shadow 0.3s ease;
    }

    .notif-item-light-blue::before {
        content: "";
        position: absolute;
        top: 10px;
        left: -10px;
        width: 0;
        height: 0;
        border-top: 10px solid transparent;
        border-bottom: 10px solid transparent;
        border-right: 10px solid #e0f7fa;
    }

    .notif-item-light-blue:hover {
        background-color: #b2ebf2;
        transform: scale(1.02);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .notif-item-light-blue:hover::before {
        border-right-color: #b2ebf2;
    }

    .notif-item-light-blue:hover {
        background-color: #b2ebf2 !important;
        transform: scale(1.02) !important;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1) !important;
    }



    .notif-item:hover {
        background-color: #98ff98;
        transform: scale(1.03);
    }


    .notif-item strong {
        display: block;
        color: #000;
    }

    .notif-item p {
        max-height: 50px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        transition: max-height 0.3s ease;
    }

    .notif-item.expanded p {
        max-height: 1000px;
        white-space: normal;
    }

    .notif-item small {
        display: block !important;
        color: #888 !important;
        font-size: 12px !important;
    }

    .notif-footer {
        text-align: center !important;
        margin-top: 15px !important;
    }

    .notif-item .full-message {
        display: none;
        white-space: normal;
        word-wrap: break-word;
        max-width: 100%;
        transition: max-height 0.5s ease;
    }


    .notif-footer a {
        text-decoration: none !important;
        color: #007bff !important;
        font-weight: bold !important;
        transition: color 0.2s !important;
    }

    .nav-link {
        text-decoration: none !important;
    }

    .notif-footer a:hover {
        color: #0056b3 !important;
        text-decoration: underline !important;
    }

    .close-notif-btn {
        background: none !important;
        border: none !important;
        font-size: 20px !important;
        color: #333 !important;
        position: absolute !important;
        right: 10px !important;
        top: 10px !important;
        cursor: pointer !important;
    }

    .close-notif-btn:hover {
        color: #f44336 !important;
    }

    .notif-item .notif-message {
        display: inline-block;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 250px;
        max-height: 20px;
        transition: max-height 0.5s ease;
    }

    .notif-item .read-more {
        color: #007bff;
        cursor: pointer;
        font-weight: bold;
        margin-top: 5px;
    }

    .notif-item .read-more:hover {
        text-decoration: underline;
    }

    .notification-wrapper {
        padding: 20px;
        background-color: #f9f9f9;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        max-width: 400px;
        margin: 0 auto;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .notification-wrapper:hover {
        transform: scale(1.02);
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
    }

    .notification-loader {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 20px;
        background-color: #f9f9f9;
        border-radius: 8px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        max-width: 300px;
        margin: 0 auto;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .notification-loader:hover {
        transform: scale(1.02);
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
    }

    .loader-spinner {
        border: 4px solid #f3f3f3;
        border-top: 4px solid #3498db;
        border-radius: 50%;
        width: 50px;
        height: 50px;
        animation: spin 1s linear infinite;
        margin-bottom: 10px;
    }

    .loader-text {
        font-size: 1.2rem;
        color: #555;
        font-weight: 500;
    }

    @keyframes spin {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }

    .notification-empty {
        padding: 17px;
        background-color: #f1f1f1;
        border-radius: 8px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        max-width: 400px;
        margin: 0 auto;
        display: flex;
        flex-direction: column;
        align-items: center;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .notification-empty:hover {
        transform: scale(1.02);
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
    }

    .empty-icon {
        font-size: 3rem;
        color: #ccc;
        margin-bottom: 10px;
    }

    .empty-text {
        font-size: 1.2rem;
        color: #777;
        font-weight: 500;
    }

    .error-notification {
        padding: 20px;
        background-color: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
        border-radius: 8px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        max-width: 400px;
        margin: 20px auto;
        text-align: center;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .error-notification:hover {
        transform: scale(1.02);
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
    }

    .error-icon {
        font-size: 3rem;
        color: #c82333;
        margin-bottom: 10px;
    }

    .error-text {
        font-size: 1.2rem;
        font-weight: 500;
    }

    .retry-button {
        margin-top: 15px;
        padding: 10px 20px;
        font-size: 1rem;
        color: #fff;
        background-color: #3498db;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        transition: background-color 0.3s ease, transform 0.3s ease;
    }

    .retry-button:hover {
        background-color: #2980b9;
        transform: scale(1.05);
    }

/* Logo container */
.header-logo {
    display: flex;
    align-items: center;
    /* gap: 10px; */
}

/* SVG logo styling */
.header-logo svg {
    transition: all 0.3s ease;
    filter: drop-shadow(0 0 10px rgba(67, 97, 238, 0.3));
    transform-origin: center;
}

/* Logo hover effects */
.header-logo:hover svg {
    transform: scale(1.1) rotate(2deg);
    filter: drop-shadow(0 0 15px rgba(67, 97, 238, 0.5));
}

/* Text styling */
.logo-text {
    font-size: 28px;
    font-weight: 700;
    background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    letter-spacing: 1px;
    transition: all 0.3s ease;
}

/* Header height adjustment */  
.erp-header {
    height: 65px; /* Increased from 70px to accommodate larger logo */
    padding: 0 2.5rem; /* Slightly more padding */
}

@media (max-width: 768px) {
    .header-logo svg {
        width: 50px;
        height: 50px;
    }
    .logo-text {
        font-size: 1.6rem;
    }
    .erp-header {
        height: 55px;
        padding: 0 1.5rem;
    }
}
    /* Toast Notification (keep your existing toast styles) */
</style>

<!-- Modern Header HTML -->
<header class="erp-header">
    <!-- EDU Cloud Logo -->
<a href="{{ route('dashboard') }}" class="header-logo" style="align-items: center;">
    <div class="logo-icon" style="background: transparent; margin-right: 15px; width: 60px; height: 60px;">
        <svg width="60" height="60" viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg" style="margin-bottom: 6px;">
            <defs>
                <linearGradient id="cloudMainLogin" x1="0" y1="0" x2="120" y2="120" gradientUnits="userSpaceOnUse">
                    <stop stop-color="#4cc9f0"/>
                    <stop offset="1" stop-color="#4361ee"/>
                </linearGradient>
                <linearGradient id="cloudAccentLogin" x1="0" y1="60" x2="120" y2="60" gradientUnits="userSpaceOnUse">
                    <stop stop-color="#f72585"/>
                    <stop offset="1" stop-color="#4cc9f0"/>
                </linearGradient>
            </defs>
            <path d="M30 80 Q20 60 40 55 Q35 35 60 35 Q80 25 90 50 Q110 50 105 75 Q120 80 100 90 Q90 110 60 100 Q40 110 30 90 Q10 90 30 80 Z" 
                  fill="url(#cloudMainLogin)" 
                  stroke="url(#cloudAccentLogin)" 
                  stroke-width="2.5"/>
            <text x="67" y="75" text-anchor="middle" font-family="Orbitron, Arial, sans-serif" font-size="22" font-weight="900" fill="#fff" letter-spacing="2">EDU</text>
            <text x="67" y="98" text-anchor="middle" font-family="Orbitron, Arial, sans-serif" font-size="14" font-weight="700" fill="#4cc9f0" letter-spacing="1">Cloud</text>
        </svg>
    </div>
    <span class="logo-text">EDU Cloud</span>
</a>

    <!-- Main Navigation -->
    <nav class="header-nav">
        <div class="nav-item">
            <a href="{{ route('dashboard') }}" class="dashboard-btn">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
        </div>

        @if (Auth::user()->admin_user == 'Y')
        <div class="nav-item">
            <a href="#" class="nav-link" id="get_right_aclon">
                <i class="ti-unlock"></i>
                <span>Rights</span>
            </a>
        </div>
        @endif
    </nav>

    <!-- Right Side Controls -->
    <div class="header-controls">
        <!-- Notification Bell -->
        <div class="notification-bell" id="event_notification">
            <a class="nav-link dropdown-toggle" style="padding-right: 18px;" id="event_notification" href="#"
                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <div class="notif-icon">
                    <i class="fas fa-bell animated-bell"></i>
                    <span class="notification-badge" id="notificationCount">0</span>
                </div>
            </a>
            <div class="notif-dropdown overflow-auto dropdown-menu dropdown-menu-right mailbox animated bounceInDown"
                id="notificationDropdown">
                <div class="notif-title">
                    Notifications
                    <button class="close-notif-btn" aria-label="Close">&times;</button>
                </div>
                <div id="notificationContent"></div>
                <div class="notif-footer">
                    <a class="nav-link text-center link" href="{{ route('all-notification') }}">
                        <strong>Check all notifications</strong> <i class="fa fa-angle-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- User Profile -->
        <div class="user-profile dropdown-toggle">
            <span class="user-name">{{ $user_name }}</span>
            {{-- <span class="user-name">John David Smith</span> --}}

            <img class="user-avatar"
                src="{{ file_exists(public_path('profile_images/' . $userid . '.jpg')) ? url('public/profile_images/' . $userid . '.jpg') : url('public/profile_images/dummy.jpg') }}"
                alt="User Avatar">
            <i class="fas fa-angle-down dropdown-arrow"></i>
        </div>

    </div>
</header>

<!-- Keep your existing toast notification HTML -->
<div class="toast">
    <div class="toast-content">
        <i class="fas fa-bell animated-bell" style="font-size: 34px;color:#008000"></i>
        <div class="message">
            <span class="text text-1">Success</span>
            <span class="text text-2">NEW NOTIFICATION</span>
        </div>
    </div>
    <i class="fa-solid fa-xmark close"></i>
    <div class="progress active"></div>
</div>

<!-- Initialize AOS -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Load Pusher -->
<script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>

<meta name="csrf-token" content="{{ csrf_token() }}">
<script>
    document.addEventListener('DOMContentLoaded', function() {
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true
        });

        // Keep all your existing JavaScript/jQuery code
        // It will work with this new design without modifications
    });
    $(document).ready(function() {
        $('#notificationCount').hide();
        fetchNotifications();

        // Make sure to replace 'your-app-key' and 'your-cluster' with your actual values.
        Pusher.logToConsole = true;


        var pusher = new Pusher('c015a2464eaad6bce5e1', {
            cluster: 'ap2'
        });
        var employeeId = {{ auth()->id() }};
        var channel = pusher.subscribe('employee.' + employeeId);

        channel.bind('UserNotification', function(data) {
            toast = document.querySelector(".toast");
            closeIcon = document.querySelector(".close");
            progress = document.querySelector(".progress");

            toast.classList.add("active");
            progress.classList.add("active");
            // $('.text-2').html(data.message)
            timer1 = setTimeout(() => {
                toast.classList.remove("active");
            }, 9000); //1s = 1000 milliseconds

            timer2 = setTimeout(() => {
                progress.classList.remove("active");
            }, 10000);
            count = $('#notificationCount').html('')
            $('#notificationCount').html(parseInt(count) + 1)
            $('#notificationCount').css('display', 'block')
            // alert('New notification: ' + data.message); // Display the notification message
        });

        $('#event_notification').on('click', function(e) {
            e.preventDefault();

            var dropdown = $('#notificationDropdown');
            dropdown.toggleClass('show');

            $('#notificationContent').html(`
               <div class="notification-wrapper">
                    <div class="notification-loader text-center">
                        <div class="loader-spinner"></div>
                        <p class="loader-text">Loading notifications...</p>
                    </div>
               </div>`);

            $.ajax({
                url: '{{ route('get-notifications') }}',
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    $('#notificationContent').empty();
                    if (data.length === 0) {
                        $('#notificationContent').html(`
                        <div class="notification-wrapper">
                            <div class="notification-empty text-center">
                                <i class="fas fa-bell-slash empty-icon"></i>
                                <p class="empty-text">No notifications available</p>
                            </div>
                        </div>`);

                        $('#notificationCount').hide();
                    } else {
                        let notificationList = data.map(notification => {
                            let timeAgo = getTimeAgo(notification.created_at);
                            let exactTime = new Date(notification.created_at)
                                .toLocaleString();
                            let truncatedMessage = truncateText(notification
                                .notification_message, 50);
                            let showReadMore = notification.notification_message
                                .length > 50;

                            let notifClass = notification.is_action == 0 ||
                                notification.is_action == null ?
                                'notif-item-light-blue' : '';

                            return `
                            <div class="notif-item ${notifClass}" data-id="${notification.id}" data-is-action="${notification.is_action}">
                                <strong><b style="color: #007900;">${notification.title}</b></strong>
                                <p class="notif-message">${truncatedMessage}</p>
                                <p class="full-message" style="display: none;">${notification.notification_message}</p>
                                ${showReadMore ? '<span class="read-more">Read More</span>' : ''}
                                <small>${timeAgo}&nbsp;|&nbsp;${exactTime}</small>
                            </div>`;
                        }).join('');

                        $('#notificationContent').html(notificationList);

                        const unreadNotifications = data.filter(notification => notification
                            .read_at === null);
                        if (unreadNotifications.length > 0) {
                            markAllAsRead(unreadNotifications.map(n => n.id));
                            $('#notificationCount').text(unreadNotifications.length).show();
                        } else {
                            $('#notificationCount').hide();
                        }
                    }
                },
                error: function() {
                    $('#notificationContent').html(
                        '<div class="notification-wrapper">' +
                        '<div class="error-notification">' +
                        '<div class="error-icon">&#10060;</div>' +
                        // Optional error icon (using a cross symbol)
                        '<div class="error-text">Error loading notifications</div>' +
                        '</div>' +
                        '</div>'
                    );


                }
            });
        });

        $(document).on('click', '.read-more', function() {
            var $notifItem = $(this).closest('.notif-item');
            var $readMoreText = $(this);

            $notifItem.toggleClass('expanded');

            var isExpanded = $notifItem.hasClass('expanded');
            $notifItem.find('.notif-message').toggle(!isExpanded);
            $notifItem.find('.full-message').toggle(isExpanded);

            $readMoreText.text(isExpanded ? 'Read Less' : 'Read More');
        });


        function truncateText(text, maxLength) {
            if (text.length > maxLength) {
                return text.substring(0, maxLength) + '....';
            }
            return text;
        }

        function getTimeAgo(createdAt) {
            let createdTime = new Date(createdAt);
            let currentTime = new Date();
            let timeDifference = Math.floor((currentTime - createdTime) / 1000);

            if (timeDifference < 60) {
                return `${timeDifference}s`;
            } else if (timeDifference < 3600) {
                let minutes = Math.floor(timeDifference / 60);
                return `${minutes}m`;
            } else if (timeDifference < 86400) {
                let hours = Math.floor(timeDifference / 3600);
                let minutes = Math.floor((timeDifference % 3600) / 60);
                return `${hours}:${minutes < 10 ? '' : ''}${minutes}h`;
            } else if (timeDifference < 604800) {
                let days = Math.floor(timeDifference / 86400);
                return `${days}${days > 1 ? '' : ''}d`;
            } else if (timeDifference < 2592000) {
                let weeks = Math.floor(timeDifference / 604800);
                return `${weeks}${weeks > 1 ? '' : ''} w`;
            } else {
                let years = Math.floor(timeDifference / 31536000);
                return `${years}${years > 1 ? '' : ''} y`;
            }
        }


        $(document).on('click', function(e) {
            if (!$(e.target).closest('#event_notification').length) {
                $('#notificationDropdown').removeClass('show');
            }
        });

        $(document).on('click', '.close-notif-btn', function(e) {
            $('#notificationDropdown').removeClass('show');
        });

        function markAllAsRead(notificationIds) {
            $.ajax({
                url: '/mark-all-notifications-as-read',
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    ids: notificationIds
                },
                success: function(response) {
                    fetchNotifications();
                    $('#notificationCount').hide();

                },
                error: function(error) {
                    console.error('Error marking notifications as read:', error);
                }
            });
        }

        $(document).on('click', '.notif-item', function() {
            const notificationId = $(this).data('id');
            const isAction = $(this).data('is-action');

            if (isAction === 1) return;

            $(this).removeClass('notif-item-light-blue');

            setAction(notificationId);
        });

        function setAction(notificationId) {
            var url = '/set-notification-action';
            $.ajax({
                url: url,
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    id: notificationId
                },
                success: function(response) {
                    fetchNotifications();
                },
                error: function(error) {
                    console.error('Error setting notification action:', error);
                    alert('Failed to set notification action. Please try again.');
                }
            });
        }


        function fetchNotifications() {
            $.ajax({
                url: '{{ route('get-notifications') }}',
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    if (data.length > 0) {
                        const unreadNotifications = data.filter(notification => notification
                            .read_at === null);

                        if (unreadNotifications.length > 0) {
                            $('#notificationCount').text(unreadNotifications.length).show();
                        } else {
                            $('#notificationCount').hide();
                        }
                    } else {
                        $('#notificationCount').hide();
                    }
                },
                error: function(error) {
                    console.error('Error fetching notifications:', error);
                }
            });
        }
    });
</script>
