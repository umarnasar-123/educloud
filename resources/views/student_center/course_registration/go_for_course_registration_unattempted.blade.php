@extends('layout.main')
@section('title', 'Student Unattempted Course Registration')

@section('main')
    <!-- Import Google Fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Roboto:wght@300;400;500;700&display=swap"
        rel="stylesheet">
    <!-- Import Material Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">
    <!-- Import Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <!-- Import AOS (Animate On Scroll) -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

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

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f7ff;
            color: var(--dark);
            line-height: 1.6;
        }

        /* Modern Header */
        .modern-header {
            background: white;
            border-radius: 16px;
            box-shadow: var(--shadow-lg);
            padding: 25px 30px;
            margin-bottom: 30px;
            position: relative;
            overflow: hidden;
            transform: translateY(0);
            transition: var(--transition);
        }

        .modern-header:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-xl);
        }

        .modern-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 6px;
            height: 100%;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            transform: scaleY(0);
            transform-origin: top;
            transition: transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .modern-header:hover::before {
            transform: scaleY(1);
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: relative;
            z-index: 2;
        }

        .page-title-section h4 {
            font-size: 1.8rem;
            font-weight: 600;
            color: var(--dark);
            margin: 0 0 8px 0;
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .page-subtitle {
            color: var(--gray);
            font-size: 1rem;
            margin: 0;
            opacity: 0;
            animation: fadeInUp 0.6s ease-out 0.2s forwards;
        }

        .modern-breadcrumb {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.9rem;
        }

        .breadcrumb-item {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--gray);
            text-decoration: none;
            transition: var(--transition);
            padding: 8px 12px;
            border-radius: 8px;
        }

        .breadcrumb-item:hover {
            color: var(--primary);
            background: rgba(67, 97, 238, 0.1);
            transform: translateX(5px);
        }

        .breadcrumb-separator {
            color: var(--gray);
            font-size: 0.8rem;
            transition: var(--transition);
        }

        .breadcrumb-item.active {
            color: var(--primary);
            font-weight: 500;
            background: rgba(67, 97, 238, 0.1);
        }

        /* Main Card Styling */
        .main-card-modern {
            background: white;
            border-radius: 16px;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            margin-bottom: 30px;
            transition: var(--transition);
            border-left: 4px solid var(--primary);
            transform: translateY(0);
        }

        .main-card-modern:hover {
            box-shadow: var(--shadow-xl);
            transform: translateY(-3px);
        }

        .card-header-modern {
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%) !important;
            color: white;
            padding: 20px 25px;
            position: relative;
            overflow: hidden;
        }

        .card-header-modern::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.6s ease;
        }

        .main-card-modern:hover .card-header-modern::before {
            left: 100%;
        }

        .card-header-content {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .card-header-icon {
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
        }

        .main-card-modern:hover .card-header-icon {
            transform: rotate(10deg) scale(1.1);
            background: rgba(255, 255, 255, 0.3);
        }

        .card-header-icon i {
            font-size: 20px;
            color: white;
            transition: var(--transition);
        }

        .card-title-modern {
            font-size: 1.4rem;
            font-weight: 600;
            margin: 0;
        }

        .card-subtitle-modern {
            font-size: 0.9rem;
            opacity: 0.9;
            margin: 4px 0 0 0;
        }

        .card-body-modern {
            padding: 30px;
        }

        /* Form Controls */
        .form-control-modern {
            border: 2px solid #e9ecef;
            border-radius: 8px;
            padding: 12px 15px;
            transition: var(--transition);
            font-size: 0.9rem;
            width: 100%;
            background: white;
            position: relative;
        }

        .form-control-modern:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
            outline: none;
            transform: translateY(-2px);
            background: linear-gradient(white, white) padding-box,
                linear-gradient(135deg, var(--primary), var(--accent)) border-box;
            border: 2px solid transparent;
        }

        .form-control-modern:hover {
            border-color: var(--primary-light);
            transform: translateY(-1px);
        }

        .form-label-modern {
            font-weight: 500;
            color: var(--dark);
            margin-bottom: 8px;
            display: block;
            font-size: 0.9rem;
            transition: var(--transition);
        }

        .form-group-modern {
            margin-bottom: 20px;
            position: relative;
            animation: slideInUp 0.5s ease-out;
        }

        /* Button Styling */
        .btn-modern {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            border: none;
            color: white;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            position: relative;
            overflow: hidden;
        }

        .btn-modern::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.6s ease;
        }

        .btn-modern:hover::before {
            left: 100%;
        }

        .btn-modern:hover {
            background: linear-gradient(135deg, var(--secondary) 0%, var(--primary) 100%);
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 8px 25px rgba(67, 97, 238, 0.3);
        }

        .btn-modern:active {
            transform: translateY(-1px) scale(1);
        }

        .btn-danger-modern {
            background: linear-gradient(135deg, var(--danger) 0%, #c53030 100%);
        }

        .btn-danger-modern:hover {
            background: linear-gradient(135deg, #c53030 0%, var(--danger) 100%);
        }

        .btn-success-modern {
            background: linear-gradient(135deg, var(--success) 0%, #00a8cc 100%);
        }

        .btn-success-modern:hover {
            background: linear-gradient(135deg, #00a8cc 0%, var(--success) 100%);
        }

        /* Student Profile Card */
        .profile-card {
            background: white;
            border-radius: 16px;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            margin-bottom: 30px;
            transition: var(--transition);
            border-left: 4px solid var(--success);
            transform: translateY(0);
        }

        .profile-card:hover {
            box-shadow: var(--shadow-xl);
            transform: translateY(-3px) scale(1.01);
        }

        .profile-header {
            background: linear-gradient(135deg, var(--success) 0%, #00a8cc 100%);
            color: white;
            padding: 25px;
            position: relative;
            overflow: hidden;
        }

        .profile-header::after {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            transform: rotate(45deg);
            animation: shimmer 3s ease-in-out infinite;
        }

        .profile-content {
            display: flex;
            align-items: center;
            gap: 20px;
            position: relative;
            z-index: 2;
        }

        .profile-image-container {
            position: relative;
        }

        .profile-image {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            border: 4px solid rgba(255, 255, 255, 0.3);
            object-fit: cover;
            transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
            filter: grayscale(0.2);
        }

        .profile-image:hover {
            transform: scale(1.1) rotate(5deg);
            border-color: rgba(255, 255, 255, 0.8);
            filter: grayscale(0);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        }

        .profile-info {
            flex: 1;
        }

        .student-name {
            font-size: 1.8rem;
            font-weight: 600;
            margin: 0 0 8px 0;
            color: white;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            animation: slideInFromLeft 0.8s ease-out;
        }

        .student-details {
            font-size: 1rem;
            opacity: 0.9;
            margin: 0;
            line-height: 1.5;
            animation: slideInFromLeft 0.8s ease-out 0.2s both;
        }

        /* Table Styles */
        .table-modern {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
        }

        .table-modern:hover {
            box-shadow: var(--shadow-md);
            transform: translateY(-2px);
        }

        .table-modern th {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
            padding: 15px 12px;
            font-weight: 600;
            text-align: left;
            font-size: 0.9rem;
            position: relative;
            overflow: hidden;
        }

        .table-modern th::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.6s ease;
        }

        .table-modern:hover th::before {
            left: 100%;
        }

        .table-modern td {
            padding: 12px;
            border-bottom: 1px solid #f0f2ff;
            font-size: 0.85rem;
            transition: all 0.3s ease;
            font-weight: 700;
            font-size: 16px !important;
        }

        .table-modern tbody tr {
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .table-modern tbody tr:hover {
            background: #f8f9ff;
            transform: translateX(8px);
            box-shadow: 0 4px 12px rgba(67, 97, 238, 0.1);
        }

        /* Badge Styles */
        .badge-modern {
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.75rem;
            text-transform: uppercase;
        }

        .badge-info-modern {
            background: rgba(67, 97, 238, 0.1);
            color: var(--primary);
            border: 1px solid rgba(67, 97, 238, 0.3);
        }

        .badge-warning-modern {
            background: rgba(248, 150, 30, 0.1);
            color: var(--warning);
            border: 1px solid rgba(248, 150, 30, 0.3);
        }

        /* Best Seller Badge */
        .bestSellerRgt {
            float: left;
            color: #fff;
            background: #f5821e;
            font-size: 10px;
            padding: 4px 20px 4px 8px;
            margin-top: 0px;
            position: relative;
            border-radius: 4px;
            font-weight: 600;
        }

        .bestSellerRgt:after {
            content: '';
            width: 0;
            height: 0;
            top: 0;
            position: absolute;
            right: 0;
            border-right: 13px solid #fff;
            border-top: 13px solid transparent;
            border-bottom: 13px solid transparent;
        }

        /* Alert Messages */
        .alert-success {
            background: linear-gradient(135deg, var(--success) 0%, #00a8cc 100%);
            color: white;
            padding: 15px 20px;
            border-radius: 12px;
            margin: 20px 0;
            border: none;
            animation: bounceIn 0.6s ease-out;
            box-shadow: 0 4px 15px rgba(76, 201, 240, 0.3);
        }

        .alert-danger {
            background: linear-gradient(135deg, var(--danger) 0%, #c53030 100%);
            color: white;
            padding: 15px 20px;
            border-radius: 12px;
            margin: 20px 0;
            border: none;
            animation: pulse 0.6s ease-out;
            box-shadow: 0 4px 15px rgba(239, 35, 60, 0.3);
        }

        /* Modal Styles */
        .modal-modern {
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1050;
            display: none;
            width: 100%;
            height: 100%;
            overflow: hidden;
            outline: 0;
            background: rgba(0, 0, 0, 0.5);
            animation: fadeIn 0.3s ease-out;
        }

        .modal-content-modern {
            background: white;
            border-radius: 16px;
            box-shadow: var(--shadow-xl);
            border: none;
            transition: var(--transition);
        }

        .modal-content-modern:hover {
            box-shadow: 0 10px 30px rgba(0, 194, 146, 0.3);
            transform: translateY(-5px);
        }

        .modal-header-modern {
            background: linear-gradient(135deg, var(--success) 0%, #00a8cc 100%);
            color: white;
            border-radius: 16px 16px 0 0;
            padding: 20px 25px;
            border: none;
        }

        .modal-title-modern {
            font-size: 1.3rem;
            font-weight: 600;
            margin: 0;
        }

        .close-modern {
            color: white;
            background: #16365c;
            border: none;
            font-size: 28px;
            font-weight: bold;
            width: 34px;
            height: 35px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
        }

        .close-modern:hover {
            background: var(--danger);
            transform: rotate(90deg);
        }

        /* Status Messages */
        .heading-blue {
            padding: 15px 20px;
            margin-bottom: 20px;
            color: white;
            font-size: 1.1rem;
            font-weight: 600;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            border-radius: 12px;
            box-shadow: var(--shadow-md);
            animation: slideInFromLeft 0.6s ease-out;
        }

        .myheadingclass {
            font-weight: 600;
            color: white;
        }

        .nostdrecord {
            background: linear-gradient(135deg, var(--danger) 0%, #c53030 100%);
            color: white;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            font-weight: 500;
            animation: shake 0.5s ease-in-out;
            box-shadow: 0 4px 15px rgba(239, 35, 60, 0.3);
            margin: 20px 0;
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideInFromLeft {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes bounceIn {
            0% {
                opacity: 0;
                transform: scale(0.3);
            }

            50% {
                opacity: 1;
                transform: scale(1.05);
            }

            70% {
                transform: scale(0.9);
            }

            100% {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes shake {

            0%,
            100% {
                transform: translateX(0);
            }

            10%,
            30%,
            50%,
            70%,
            90% {
                transform: translateX(-5px);
            }

            20%,
            40%,
            60%,
            80% {
                transform: translateX(5px);
            }
        }

        @keyframes pulse {
            0% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.05);
            }

            100% {
                transform: scale(1);
            }
        }

        @keyframes shimmer {
            0% {
                transform: rotate(45deg) translateX(-100%);
            }

            100% {
                transform: rotate(45deg) translateX(100%);
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        /* X-Ray Animation */
        .c-xray {
            color: var(--primary);
            position: relative;
            display: inline-flex;
        }

        .c-xray:before {
            content: attr(data-value);
            color: white;
            background-color: var(--primary);
            text-align: center;
            position: absolute;
            height: 100%;
            width: 100%;
            left: 0;
            top: 0;
            animation: xRay 2s ease-in-out forwards infinite;
        }

        @keyframes xRay {
            0% {
                clip-path: polygon(0 0, 0 100%, 0 100%, 0 0);
            }

            50% {
                clip-path: polygon(100% 0, 100% 100%, 0 100%, 0 0);
            }

            100% {
                clip-path: polygon(100% 0, 100% 100%, 100% 100%, 100% 0);
            }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .profile-content {
                flex-direction: column;
                text-align: center;
            }

            .student-name {
                font-size: 1.4rem;
            }

            .header-content {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .table-responsive {
                overflow-x: auto;
            }
        }

        @media (max-width: 576px) {
            .modern-header {
                padding: 20px;
            }

            .card-body-modern {
                padding: 20px;
            }

            .profile-header {
                padding: 20px;
            }

            .profile-image {
                width: 100px;
                height: 100px;
            }
        }

        /* Stagger Animation */
        .stagger-animation>* {
            opacity: 0;
            animation: fadeInUp 0.6s ease-out forwards;
        }

        .stagger-animation>*:nth-child(1) {
            animation-delay: 0.1s;
        }

        .stagger-animation>*:nth-child(2) {
            animation-delay: 0.2s;
        }

        .stagger-animation>*:nth-child(3) {
            animation-delay: 0.3s;
        }

        .stagger-animation>*:nth-child(4) {
            animation-delay: 0.4s;
        }

        .stagger-animation>*:nth-child(5) {
            animation-delay: 0.5s;
        }

        /* Tab Styles */
        .tab-modern {
            background: white;
            border-radius: 12px;
            box-shadow: var(--shadow-sm);
            overflow: hidden;
            margin-bottom: 20px;
        }

        .tab-header-modern {
            display: flex;
            background: #f8f9fa;
            border-bottom: 1px solid #e9ecef;
        }

        .tab-btn-modern {
            flex: 1;
            background: none;
            border: none;
            padding: 15px 20px;
            font-weight: 500;
            color: var(--gray);
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .tab-btn-modern:hover {
            background: rgba(67, 97, 238, 0.1);
            color: var(--primary);
        }

        .tab-btn-modern.active {
            background: var(--primary);
            color: white;
            box-shadow: 0 2px 8px rgba(67, 97, 238, 0.3);
        }

        .tab-content-modern {
            display: none;
            padding: 20px;
            animation: fadeIn 0.3s ease-out;
        }

        .tab-content-modern.active {
            display: block;
        }
    </style>

    <div class="container-fluid py-4">
        <!-- Modern Header Section -->
        <div class="modern-header" data-aos="fade-down">
            <div class="header-content">
                <div class="page-title-section">
                    <h4>Student Unattempted Course Registration</h4>
                    <p class="page-subtitle">Manage and register unattempted courses for students</p>
                </div>
                <div class="breadcrumb-section">
                    <nav class="modern-breadcrumb">
                        <a href="{{ route('dashboard') }}" class="breadcrumb-item">
                            <i class="material-icons-round">home</i>
                            <span>Home</span>
                        </a>
                        <span class="breadcrumb-separator">/</span>
                        <span class="breadcrumb-item active">Unattempted Course Registration</span>
                    </nav>
                </div>
            </div>
        </div>

        <!-- Alert Messages -->
        <div class="row">
            <div class="col-12">
                @if (session()->has('success_message'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert" data-aos="fade-down">
                        <i class="material-icons-round" style="vertical-align: middle; margin-right: 8px;">check_circle</i>
                        {{ session()->get('success_message') }}
                        <button type="button" class="close-modern" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                @if (session()->has('error_message'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert" data-aos="fade-down">
                        <i class="material-icons-round" style="vertical-align: middle; margin-right: 8px;">error</i>
                        {{ session()->get('error_message') }}
                        <button type="button" class="close-modern" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                @if (session()->has('error_message2'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert" data-aos="fade-down">
                        <i class="material-icons-round" style="vertical-align: middle; margin-right: 8px;">error</i>
                        {{ session()->get('error_message2') }}
                        <button type="button" class="close-modern" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif
            </div>
        </div>

        <!-- Search Card -->
        <div class="main-card-modern" data-aos="fade-up">
            <div class="card-header-modern">
                <div class="card-header-content">
                    <div class="card-header-icon">
                        <i class="material-icons-round">search</i>
                    </div>
                    <div>
                        <h3 class="card-title-modern">Search Student</h3>
                        <p class="card-subtitle-modern">Find student by ID to manage course registration</p>
                    </div>
                </div>
            </div>

            <div class="card-body-modern">
                <form action="{{ route('/studentcenter/course/registration/unattempted') }}" method="GET">
                    <div class="row stagger-animation">
                        <div class="col-md-4">
                            <div class="form-group-modern">
                                <label for="search_student" class="form-label-modern">
                                    <i class="material-icons-round"
                                        style="font-size: 16px; vertical-align: middle;">person_search</i>
                                    Student ID
                                </label>
                                <input type="text"
                                    class="form-control-modern inquiry_id_check keyupupperinput get_search_std_id"
                                    id="search_student" name="search_student" placeholder="Enter Student ID"
                                    value="{{ isset($student_id) ? $student_id : '' }}" autocomplete="off" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group-modern" style="margin-top: 32px;">
                                <button type="submit" name="submitbtn" value="submitbtn" class="btn-modern">
                                    <i class="material-icons-round">search</i>
                                    Search Student
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        @if (isset($show_all_view) && $show_all_view == true)
            @php
                // GET Student Info
                $std_info = DB::table('students_enrollment_report')->where('student_id', $student_id)->first();
                $std_info = fetchLowercaseResults($std_info);

                // GET Course Offereing Detail
                $course_offering_info = DB::table('course_offering')
                    ->where('project_id', $std_info->project_id)
                    ->where('program_id', $std_info->program_id)
                    ->orderby('offer_id', 'desc')
                    ->first();
                $course_offering_info = fetchLowercaseResults($course_offering_info);

                $get_mapping_id = DB::table('programs')->where('program_id', $std_info->program_id)->first();
                $get_mapping_id = fetchLowercaseResults($get_mapping_id);

                // Trial
                $course_registeration_div_show = true;
                if (isset($course_offering_info)) {
                    $start_time = \Carbon\Carbon::now();
                    $finish_time = \Carbon\Carbon::parse($course_offering_info->reg_end_date);
                    $v_days = $start_time->diffInDays($finish_time, false) + 2;
                }

                // Permission and status checks
                $userprofile = session()->get('std_info');
                $check_status = DB::select(
                    "select project_id,faculty_id,semester_id,department_id,program_id,class_status,class_code_id,reg_no
                    from students_enrollment_report where student_id='" .
                        $student_id .
                        "' and status='Active'",
                );
                $check_status = fetchLowercaseResults($check_status);

                if ($check_status != null) {
                    // Additional status checks remain the same...
                    $check_status2 = DB::select(
                        "select batch_enrollment_Date,semester_id from main_class_codes where class_code_id='" .
                            $check_status[0]->class_code_id .
                            "'",
                    );
                    $check_status2 = fetchLowercaseResults($check_status2);

                    $check_status3 = DB::select(
                        "select program_type,max_duration_in_years from programs where program_id='" .
                            $check_status[0]->program_id .
                            "'",
                    );
                    $check_status3 = fetchLowercaseResults($check_status3);

                    $check_status4 = DB::select(
                        "select max(offer_id) as offer_id from course_offering where project_id='" .
                            $check_status[0]->project_id .
                            "' and program_id='" .
                            $check_status[0]->program_id .
                            "'",
                    );
                    $check_status4 = fetchLowercaseResults($check_status4);

                    $check_status5 = DB::select(
                        "select reg_start_date from course_offering where offer_id='" .
                            $check_status4[0]->offer_id .
                            "'",
                    );
                    $check_status5 = fetchLowercaseResults($check_status5);

                    //find batch_enrollment_Date & max_duration_in_years diff start
                    $month1 = date('m');
                    $month2 = date('m', strtotime($check_status2[0]->batch_enrollment_date));
                    $year2 = date('Y');
                    $year1 = date('Y', strtotime($check_status2[0]->batch_enrollment_date));
                    $diff = ($year2 - $year1) * 12 + ($month2 - $month1);
                    $diff_year = $diff / 12;
                    $round_diff_year = round($diff_year, 2);
                    $degree_duration_expired_message = '';
                    if ($round_diff_year > $check_status3[0]->max_duration_in_years) {
                        $degree_duration_expired_message =
                            'Your degree duration expired. Course Registration is not allowed';
                    }

                    //find batch_enrollment_Date & max_duration_in_years diff end

                    // Balance Chk start
                    // Trial
                    $dummy2 = DB::table('student_course_registeration')
                        ->where('student_id', $student_id)
                        ->orderby('transaction_id', 'desc')
                        ->first();
                    $dummy2 = fetchLowercaseResults($dummy2);

                    $course_data_list = DB::table('student_course_registeration')
                        ->select(DB::raw('SUM(amount) AS amount'))
                        ->where('student_id', $student_id)
                        ->where('base_offer_id', '!=', $course_offering_info->offer_id)
                        ->get();

                    $course_data_list = fetchLowercaseResults($course_data_list);

                    $dummyloop = DB::select(
                        "select
                        transaction_Date,transaction_id,narration,
                        semester_id,
                        offer_Type,
                        (select semester_name from semesters where semester_id=a.semester_id) as class,
                        detail_account_id,
                        (select detail_account_title from detail_chart_of_accounts
                        where detail_account_id=a.detail_account_id) as account,
                        dr,
                        cr,
                        sum(nvl(CASE WHEN transaction_date < '" .
                            date('Y-m' . '-01') .
                            "' THEN dr ELSE 0 END,0)-nvl(cr,0)) over (order by
                        semester_id,transaction_id,detail_account_id,narration,dr,cr) as balance
                        from student_ledger a
                        where student_id='" .
                            $student_id .
                            "' and offer_Type is null
                        order by transaction_Date,semester_id,transaction_id,detail_account_id,narration,dr,cr",
                    );
                    $dummyloop = fetchLowercaseResults($dummyloop);

                    $dr_total = 0;
                    $cr_total = 0;
                    foreach ($dummyloop as $key => $value) {
                        if ($value->semester_id != $check_status[0]->semester_id) {
                            $dr_total += $value->dr;
                        }
                        $cr_total += $value->cr;
                    }

                    $installment_v_due_payment = DB::select(
                        "select nvl(sum(dr),0)-nvl(sum(cr),0) as installment_due_payment from students_installment_v where student_id='" .
                            $student_id .
                            "'",
                    );
                    $installment_v_due_payment = fetchLowercaseResults($installment_v_due_payment);

                    $fee_due_payment =
                        $dr_total -
                        $cr_total +
                        $course_data_list[0]->amount +
                        $installment_v_due_payment[0]->installment_due_payment;

                    // OLD START
                    $hostel_due_payment = DB::select(
                        "select NVL(SUM(CASE WHEN transaction_date < '" .
                            date('Y-m' . '-01') .
                            "' THEN dr ELSE 0 END), 0)-NVL(SUM(cr), 0) as hostel_due_payment from student_hostel_ledger where student_id='" .
                            $student_id .
                            "'",
                    );
                    $hostel_due_payment = fetchLowercaseResults($hostel_due_payment);

                    $transport_due_payment = DB::select(
                        "select NVL(SUM(CASE WHEN transaction_date < '" .
                            date('Y-m' . '-01') .
                            "' THEN dr ELSE 0 END), 0)-NVL(SUM(cr), 0) as transport_due_payment from student_transport_ledger where student_id='" .
                            $student_id .
                            "'",
                    );
                    $transport_due_payment = fetchLowercaseResults($transport_due_payment);
                    // OLD END

                    $balance_message = '';
                    if (
                        $fee_due_payment > 0 ||
                        $hostel_due_payment[0]->hostel_due_payment > 0 ||
                        $transport_due_payment[0]->transport_due_payment > 0
                    ) {
                        $balance_message =
                            "You have outstanding balance. Course Registration is not allowed. Fee='" .
                            $fee_due_payment .
                            "' Hostel='" .
                            $hostel_due_payment[0]->hostel_due_payment .
                            "' Transport='" .
                            $transport_due_payment[0]->transport_due_payment .
                            "'";
                    }
                    // NEW WORK **END**

                    // Balance Chk end

                    // Reg No Chk start
                    $reg_message = '';
                    if ($check_status[0]->reg_no == null) {
                        $reg_message = 'You have no Registration No assigned yet. Course Registration is not allowed.';
                    }
                    // Reg No Chk end

                    // CGPA Chk start
                    $cgpa_check1 = DB::select(
                        "select max(cgpa) as v_cgpa from cgpa_students_excluding_f where student_id='" .
                            $student_id .
                            "'",
                    );
                    $cgpa_check1 = fetchLowercaseResults($cgpa_check1);

                    $cgpa_message = '';
                    if ($cgpa_check1[0]->v_cgpa != null) {
                        $cgpa_check2 = DB::select(
                            "select max(project_id) as v_limit_project_id,max(faculty_id) as v_limit_faculty_id,max(cgpa_less_than) as v_limit_cgpa
                    from cgpa_reg_limits
                    where project_id='" .
                                $check_status[0]->project_id .
                                "' and faculty_id='" .
                                $check_status[0]->faculty_id .
                                "'",
                        );
                        $cgpa_check2 = fetchLowercaseResults($cgpa_check2);

                        if (
                            $check_status[0]->project_id == $cgpa_check2[0]->v_limit_project_id &&
                            $check_status[0]->faculty_id == $cgpa_check2[0]->v_limit_faculty_id &&
                            $cgpa_check1[0]->v_cgpa < $cgpa_check2[0]->v_limit_cgpa
                        ) {
                            $cgpa_message =
                                "Your CGPA is less than '" .
                                $cgpa_check2[0]->v_limit_cgpa .
                                "'. Course Registration is not allowed.";
                        }
                    }
                    // CGPA Chk end

                    // Deficiency courses start
                    $deficiency_check1 = DB::select(
                        "select count(*) as v_total_courses from class_code_semester_courses where class_code_id='" .
                            $check_status[0]->class_code_id .
                            "' and semester_id<='" .
                            $check_status2[0]->semester_id .
                            "' and semester_id<>50",
                    );
                    $deficiency_check1 = fetchLowercaseResults($deficiency_check1);

                    $deficiency_check2 = DB::select(
                        "select count(*) as v_pass_courses from students_pass_exams where student_id='" .
                            $student_id .
                            "' and course_id in (select course_id from class_code_semester_courses where class_code_id='" .
                            $check_status[0]->class_code_id .
                            "' and semester_id<='" .
                            $check_status2[0]->semester_id .
                            "' and semester_id<>50)",
                    );
                    $deficiency_check2 = fetchLowercaseResults($deficiency_check2);

                    $v_deficiency_courses =
                        ($deficiency_check1[0]->v_total_courses == null ? 0 : $deficiency_check1[0]->v_total_courses) -
                        ($deficiency_check2[0]->v_pass_courses == null ? 0 : $deficiency_check2[0]->v_pass_courses);

                    $deficiency_message = '';
                    if ($v_deficiency_courses >= 4) {
                        $deficiency_message =
                            "You are having '" .
                            $v_deficiency_courses .
                            "' deficiency courses you will be unable to register new courses.";
                    }
                    // Deficiency courses end

                    // **other condition end**

                    // STOP Islamabad Campus START
                    if ($check_status[0]->project_id == 4) {
                        $course_registeration_div_show = false;
                    }
                    // STOP Islamabad Campus START
                }

                // Check if any restriction messages exist and disable registration
                if (
                    (isset($degree_duration_expired_message) && !empty($degree_duration_expired_message)) ||
                    (isset($balance_message) && !empty($balance_message)) ||
                    (isset($reg_message) && !empty($reg_message)) ||
                    (isset($cgpa_message) && !empty($cgpa_message)) ||
                    (isset($deficiency_message) && !empty($deficiency_message))
                ) {
                    $course_registeration_div_show = false;
                }
            @endphp
        @endif
        <!-- Student Profile Card -->
        @if (isset($show_all_view) && $show_all_view == true)
            <div class="profile-card" data-aos="fade-up" id="t_Body_title">
                <div class="profile-header">
                    <div class="profile-content">
                        <div class="profile-image-container">
                            @php
                                if (isset($student_id)) {
                                    $student_picture = DB::table('students_pictures')
                                        ->where('student_id', $student_id)
                                        ->first();
                                    $student_picture = fetchLowercaseResults($student_picture);
                                }
                            @endphp
                            @if (isset($student_picture))
                                <img src="data:image/png;base64,{{ chunk_split(base64_encode($student_picture->pic)) }}"
                                    class="profile-image" alt="Student Picture">
                            @else
                                <img class="profile-image"
                                    src="http://cms.hamdard.edu.pk:8080/apex/r/erasoft/700/files/static/v40/blankpic.png"
                                    alt="Student picture is missing">
                            @endif
                        </div>
                        <div class="profile-info">
                            <h1 class="student-name">
                                @if (isset($data->student_name))
                                    {{ $data->student_name }}
                                    @if ($data->gender == 'Male')
                                        S/O {{ $data->father_name }}
                                    @elseif($data->gender == 'Female')
                                        D/O {{ $data->father_name }}
                                    @endif
                                @endif
                            </h1>
                            <p class="student-details">
                                @php
                                    if (isset($data->class_code_id)) {
                                        $get_class_code_data = DB::table('main_class_codes')
                                            ->where('class_code_id', $data->class_code_id)
                                            ->first();
                                        $get_class_code_data = fetchLowercaseResults($get_class_code_data);

                                        if (isset($get_class_code_data)) {
                                            $class_code_id = $get_class_code_data->class_code_id;
                                            $class_code = $get_class_code_data->class_code;
                                            $semester_id = $get_class_code_data->semester_id;
                                            $project_id = $get_class_code_data->project_id;
                                        } else {
                                            $class_code = '';
                                            $semester_id = '';
                                            $class_code_id = '';
                                        }
                                        $get_semester = DB::table('semesters')
                                            ->where('semester_id', $semester_id)
                                            ->first();
                                        $get_semester = fetchLowercaseResults($get_semester);

                                        $get_project = DB::table('projects')->where('project_id', $project_id)->first();
                                        $get_project = fetchLowercaseResults($get_project);
                                    }
                                @endphp
                                <strong>{{ isset($class_code) ? $class_code : '' }}
                                    @if (isset($get_semester))
                                        ({{ $get_semester->semester_name }})
                                    @endif

                                    @php
                                        $get_faculty = DB::table('all_student_active_vl')
                                            ->where('student_id', $student_id)
                                            ->first();
                                        $get_faculty = fetchLowercaseResults($get_faculty);

                                        if (isset($get_faculty)) {
                                            $faculty_id = $get_faculty->faculty_id;
                                            $get_faculty_data = DB::table('faculties')
                                                ->where('faculty_id', $faculty_id)
                                                ->first();
                                            $get_faculty_data = fetchLowercaseResults($get_faculty_data);

                                            $faculty_name = $get_faculty_data->faculty;
                                        } else {
                                            $faculty_name = '';
                                        }
                                    @endphp

                                    - {{ isset($class_code_id) ? $class_code_id : '' }} -
                                    {{ isset($get_project->project) ? $get_project->project : '' }}
                                    - {{ $faculty_name }}
                                </strong><br>
                                {{ isset($data->admission_status) ? $data->admission_status : '' }}
                                ({{ isset($data->status) ? $data->status : '' }})
                                Hostel ({{ isset($data->hostel_status) ? $data->hostel_status : '' }}
                                {{ isset($data->hostel_dropped_date) ? date('d-M-Y', strtotime($data->hostel_dropped_date)) : '' }})
                                Transport ({{ isset($data->transport_status) ? $data->transport_status : '' }}
                                {{ isset($data->transport_dropped_date) ? date('d-M-Y', strtotime($data->transport_dropped_date)) : '' }})

                                @php
                                    // Fetch course offering info
                                    $course_offering_info = DB::table('course_offering')
                                        ->where('project_id', $data->project_id)
                                        ->where('program_id', $data->program_id)
                                        ->orderby('offer_id', 'desc')
                                        ->first();
                                    $course_offering_info = fetchLowercaseResults($course_offering_info);

                                    // Check if offer_type exists in freeze_semester_students table
                                    $offer_type_exists = DB::table('freeze_semester_students')
                                        ->where('offer_type', $course_offering_info->offer_type)
                                        ->where('student_id', $data->student_id)
                                        ->exists();
                                @endphp
                                @if ($offer_type_exists)
                                    <br><span style="color: #ffeb3b;font-weight: 600;">Freeze:
                                        ({{ $course_offering_info->offer_type }})</span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- No Record Error Message -->
        @if (isset($show_all_view) && isset($student_id))
            @if ($show_all_view == false )
                <div class="nostdrecord" data-aos="fade-up">
                    <i class="material-icons-round" style="vertical-align: middle; margin-right: 8px;">person_off</i>
                    Student Not Found
                </div>
            @endif
        @endif

        @if ($show_all_view == true)
            <!-- Display restriction messages if any -->
            @if (isset($degree_duration_expired_message) && !empty($degree_duration_expired_message))
                <div class="alert alert-danger alert-dismissible fade show" role="alert" data-aos="fade-down">
                    <i class="material-icons-round" style="vertical-align: middle; margin-right: 8px;">error</i>
                    {{ $degree_duration_expired_message }}
                    <button type="button" class="close-modern" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            @if (isset($balance_message) && !empty($balance_message))
                <div class="alert alert-danger alert-dismissible fade show" role="alert" data-aos="fade-down">
                    <i class="material-icons-round" style="vertical-align: middle; margin-right: 8px;">error</i>
                    {{ $balance_message }}
                    <button type="button" class="close-modern" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            @if (isset($reg_message) && !empty($reg_message))
                <div class="alert alert-danger alert-dismissible fade show" role="alert" data-aos="fade-down">
                    <i class="material-icons-round" style="vertical-align: middle; margin-right: 8px;">error</i>
                    {{ $reg_message }}
                    <button type="button" class="close-modern" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            @if (isset($cgpa_message) && !empty($cgpa_message))
                <div class="alert alert-danger alert-dismissible fade show" role="alert" data-aos="fade-down">
                    <i class="material-icons-round" style="vertical-align: middle; margin-right: 8px;">error</i>
                    {{ $cgpa_message }}
                    <button type="button" class="close-modern" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            @if (isset($deficiency_message) && !empty($deficiency_message))
                <div class="alert alert-danger alert-dismissible fade show" role="alert" data-aos="fade-down">
                    <i class="material-icons-round" style="vertical-align: middle; margin-right: 8px;">error</i>
                    {{ $deficiency_message }}
                    <button type="button" class="close-modern" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif
        @endif
  @if ($show_all_view == true)
        <!-- Registration Status Card -->
        <div class="main-card-modern" data-aos="fade-up">
            <div class="card-body-modern">
                <div class="row">
                    <div class="col-md-8">
                        <div class="heading-blue">
                            @if (isset($course_offering_info->reg_start_date))
                                @if (date('Y-m-d', strtotime($course_offering_info->reg_start_date)) > date('Y-m-d'))
                                    @php
                                        $start_time = \Carbon\Carbon::now();
                                        $finish_time = \Carbon\Carbon::parse($course_offering_info->reg_start_date);
                                        $v_days = $start_time->diffInDays($finish_time, false);
                                    @endphp
                                    <i class="material-icons-round"
                                        style="vertical-align: middle; margin-right: 8px;">schedule</i>
                                    COURSES REGISTRATION WILL START SOON
                                    '{{ $v_days }}' Days to go for New Courses Registration
                                @else
                                    @if ($v_days > 0)
                                        <i class="material-icons-round"
                                            style="vertical-align: middle; margin-right: 8px;">lock_open</i>
                                        COURSES REGISTRATION IS OPEN
                                        '{{ $v_days }}' Days Left to Register New Courses
                                    @else
                                        <i class="material-icons-round"
                                            style="vertical-align: middle; margin-right: 8px;">lock</i>
                                        <span style="font-size: 20px;">Sorry! Course Registration is Closed.</span>
                                    @endif
                                @endif
                            @endif
                        </div>
                    </div>
                    <div class="col-md-4 text-right">
                        <button class="btn-modern btn-success-modern" data-toggle="modal"
                            data-target="#course_reg_help_modal">
                            <i class="material-icons-round">help</i>
                            Registration Help / Guidelines
                        </button>
                    </div>
                </div>

                <!-- Offer Information -->
                <div class="row mt-4 stagger-animation">
                    <div class="col-md-4">
                        <div class="form-group">
                            <span class="badge-modern badge-info-modern">
                                <i class="material-icons-round" style="font-size: 14px; vertical-align: middle;">badge</i>
                                Offer ID =
                                {{ isset($course_offering_info->offer_id) ? $course_offering_info->offer_id : '' }}
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <span class="badge-modern badge-info-modern">
                                <i class="material-icons-round"
                                    style="font-size: 14px; vertical-align: middle;">category</i>
                                Offer Type =
                                {{ isset($course_offering_info->offer_type) ? $course_offering_info->offer_type : '' }}
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">

                        <span class="badge-modern badge-info-modern">
                            <i class="material-icons-round" style="font-size: 14px; vertical-align: middle;">map</i>
                            Mapping ID = {{ $get_mapping_id->mapping_id }}
                        </span>
                    </div>
                </div>
            </div>
        </div>


        <!-- Courses Section -->
        <div class="main-card-modern" data-aos="fade-up">
            <div class="card-body-modern">
                <div class="row">
                    <!-- Registered Courses -->
                    <div class="@if ($course_registeration_div_show == true) col-md-6 @else col-md-12 @endif">
                        <h4 class="card-title-modern">
                            <i class="material-icons-round" style="vertical-align: middle;">bookmark_added</i>
                            Your Registered Courses
                        </h4>
                        <form action="{{ url('/go/course/registration/delete') }}" method="POST">
                            @csrf
                            <input type="hidden" name="student_id_5" value="{{ encrypt($student_id) }}">

                            <div class="row mb-3">
                                <div class="col-md-3">
                                    @if ($course_registeration_div_show == true)
                                        <button type="submit" class="btn-modern btn-danger-modern">
                                            <i class="material-icons-round">delete</i>
                                            Delete Selected
                                        </button>
                                    @endif
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table-modern">
                                    <thead>
                                        <tr>
                                            @if ($course_registeration_div_show == true)
                                                <th width="50">
                                                    <input type="checkbox" id="selectAllregister_course"
                                                        name="selectAllregister_course" class="largerCheckbox">
                                                </th>
                                            @else
                                                <th width="50"></th>
                                            @endif
                                            <th>Course Title</th>
                                            <th>CrHrs</th>
                                            <th>Section</th>
                                            <th>Timetable</th>
                                            <th>Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            if (isset($course_offering_info)) {
                                                $std_register_courses = DB::select(
                                                    "
    SELECT
        a.student_id,
        a.offer_no,
        a.offer_id,
        a.course_id,
        a.trans_date,
        (SELECT course_title
         FROM courses
         WHERE course_id = (
             SELECT course_id
             FROM course_offering_detail
             WHERE offer_no = a.offer_no
         ))
AS course_title,
        (SELECT CAST(credit_hrs AS DECIMAL(10,2))
         FROM courses
         WHERE course_id = (
             SELECT course_id
             FROM course_offering_detail
             WHERE offer_no = a.offer_no
         )) AS crhrs,
        (SELECT section
         FROM course_offering_detail
         WHERE offer_no = a.offer_no) AS section,
        (SELECT semester_name
         FROM semesters
         WHERE semester_id = a.semester_id) AS semester,
        (SELECT emp_name
         FROM employees
         WHERE emp_id = (
             SELECT emp_id
             FROM course_offering_detail
             WHERE offer_no = a.offer_no
         )) AS lecturar,
        (SELECT GROUP_CONCAT(CONCAT(LEFT(day,3),'(',session_ids,')') ORDER BY day SEPARATOR ', ')
         FROM course_offering_timetable
         WHERE offer_no = a.offer_no) AS timetable,
        a.detail_account_id,
        a.amount,
        a.status,
        (SELECT COUNT(*)
         FROM student_attendance
         WHERE offer_no = a.offer_no
           AND student_id = a.student_id) AS att,
        (SELECT COUNT(*)
         FROM students_exams
         WHERE offer_no = a.offer_no
           AND student_id = a.student_id) AS exam
    FROM student_course_registeration a
    WHERE a.student_id = ?
      AND a.offer_no IN (
          SELECT offer_no
          FROM course_offering_detail
          WHERE base_offer_id = ?
      )
    ORDER BY course_title
",
                                                    [$student_id, $course_offering_info->offer_id],
                                                );
                                                $std_register_courses = fetchLowercaseResults($std_register_courses);
                                            } else {
                                                $std_register_courses = [];
                                            }

                                            $credit_h_total = 0;
                                            $amount_total = 0;
                                        @endphp

                                        @forelse ($std_register_courses as $key=>$item)
                                            <tr class="animate__animated animate__fadeInUp"
                                                style="animation-delay: {{ $key * 0.1 }}s">
                                                @if ($course_registeration_div_show == true && $item->att <= 0 && $item->exam <= 0)
                                                    <td>
                                                        <label>
                                                            <input type="checkbox" name="checked_offer_no[]"
                                                                class="record2 largerCheckbox"
                                                                value="{{ $item->offer_no }}">
                                                        </label>
                                                        <input type="hidden" name="course_id[]"
                                                            value="{{ $item->course_id }}">
                                                        <input type="hidden" name="offer_id[]"
                                                            value="{{ $item->offer_id }}">
                                                        <input type="hidden" name="offer_no[]"
                                                            value="{{ $item->offer_no }}">
                                                    </td>
                                                @else
                                                    <td></td>
                                                @endif
                                                <td>
                                                    <strong>{{ $item->course_title }}</strong>
                                                </td>
                                                <td>{{ $item->crhrs }}</td>
                                                <td>
                                                    <span
                                                        class="badge-modern badge-warning-modern">{{ $item->section }}</span>
                                                </td>
                                                <td>{{ $item->timetable }}</td>
                                                <td>
                                                    <strong>{{ number_format($item->amount) }}</strong>
                                                </td>
                                                @php
                                                    $credit_h_total += $item->crhrs;
                                                    $amount_total += $item->amount;
                                                @endphp
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center py-4">
                                                    <i class="material-icons-round"
                                                        style="font-size: 48px; color: var(--gray); opacity: 0.5;">bookmark_border</i>
                                                    <p class="mt-2" style="color: var(--gray);">You have not
                                                        registered any courses yet</p>
                                                </td>
                                            </tr>
                                        @endforelse

                                        @if (count($std_register_courses) > 0)
                                            <tr style="background: rgba(76, 201, 240, 0.1); font-weight: 600">
                                                @if ($course_registeration_div_show == true)
                                                    <td></td>
                                                @else
                                                    <td></td>
                                                @endif
                                                <td><strong>Total</strong></td>
                                                <td><strong>{{ $credit_h_total }}</strong></td>
                                                <td></td>
                                                <td></td>
                                                <td><strong>{{ number_format($amount_total) }}</strong></td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </form>
                    </div>

                    <!-- Course Registration Tabs -->
                    @if ($course_registeration_div_show == true)
                        <div class="col-md-6">
                            @php
                                $result_tab = DB::table('course_offering')
                                    ->selectRaw('summer_reg_restriction, TRIM(SUBSTR(offer_type, 1, 6)) as offer_type')
                                    ->where('offer_id', $course_offering_info->offer_id)
                                    ->first();
                                $result_tab = fetchLowercaseResults($result_tab);

                                $tab_v_found = $result_tab->summer_reg_restriction;
                                $tab_v_offer_type = $result_tab->offer_type;
                                $show_tab = true;
                                if ($tab_v_found == 2 && $tab_v_offer_type == 'Summer') {
                                    $show_tab = false;
                                }
                            @endphp

                            @if ($show_tab)
                                <div class="tab-modern" data-aos="fade-up">
                                    <div class="tab-header-modern">
                                        <button class="tab-btn-modern active" onclick="openTab(event, 'unattempted')">
                                            <i class="material-icons-round">bookmark_add</i>
                                            Unattempted Courses
                                        </button>
                                        <button class="tab-btn-modern" onclick="openTab(event, 'failure')">
                                            <i class="material-icons-round">autorenew</i>
                                            Failure Courses
                                        </button>
                                        <button class="tab-btn-modern" onclick="openTab(event, 'mapping')">
                                            <i class="material-icons-round">swap_horiz</i>
                                            Mapping Courses
                                        </button>
                                    </div>

                                    <form action="{{ url('/go/course/registration/store') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="top_base_offer_id"
                                            value="{{ isset($course_offering_info->offer_id) ? encrypt($course_offering_info->offer_id) : encrypt('') }}">
                                        <input type="hidden" name="student_id_1" value="{{ encrypt($student_id) }}">

                                        <div class="row mb-4">
                                            <div class="col-md-8">
                                                <h4 class="card-title-modern">
                                                    <i class="material-icons-round"
                                                        style="vertical-align: middle;">bookmark_add</i>
                                                    Unattempted Courses
                                                </h4>

                                            </div>
                                            <div class="col-md-4 text-right">
                                                <button type="submit" class="btn-modern btn-success-modern">
                                                    <i class="material-icons-round">add_circle</i>
                                                    Register Selected Courses
                                                </button>
                                            </div>
                                        </div>

                                        <!-- Unattempted Tab -->
                                        <div id="unattempted" class="tab-content-modern active">
                                            <h4 class="card-title-modern">
                                                <i class="material-icons-round"
                                                    style="vertical-align: middle;">bookmark_add</i>
                                                Unattempted Courses
                                            </h4>
                                            <hr>
                                            <div class="table-responsive">
                                                <table class="table-modern">
                                                    <thead>
                                                        <tr>
                                                            <th width="50"></th>
                                                            <th>Course</th>
                                                            <th>CrHrs</th>
                                                            <th>Teacher</th>
                                                            <th>Section</th>
                                                            <th>Timetable</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @php

                                                            $unattempted_course_reg_list = DB::select(
                                                                "
    SELECT
        (SELECT program_short_name
         FROM programs
         WHERE program_id = (SELECT program_id FROM course_offering WHERE offer_id = a.offer_id))
AS type,

        (SELECT mapping_id
         FROM programs
         WHERE program_id = (SELECT program_id FROM course_offering WHERE offer_id = a.offer_id)
        ) AS mapping_id,

        c.course_title,

        CONCAT('<input type=\"checkbox\" name=\"p1\" value=\"', a.offer_no, '\">') AS select_offerno,

        a.offer_id,
        a.offer_no,
        a.emp_id,
        a.course_id,
        a.max_capacity,
        a.section,

        (SELECT semester_name FROM semesters WHERE semester_id = a.semester_id) AS Semester,

        IFNULL(a.max_capacity,0) -
        IFNULL((SELECT COUNT(*) FROM student_course_registeration WHERE offer_no = a.offer_no),0) AS Rseats,

        c.credit_hrs AS CrHrs,

        (
            SELECT CONCAT(UCASE(LEFT(emp_name,1)), LCASE(SUBSTRING(emp_name,2)))
            FROM employees
            WHERE emp_id = a.emp_id
        ) AS Lecturer,

        GROUP_CONCAT(CONCAT(LEFT(b.day,3), '(', b.session_ids, ')') SEPARATOR ',') AS TimeTable

    FROM course_offering_detail a
    JOIN course_offering_timetable b ON a.offer_no = b.offer_no
    JOIN courses c ON a.course_id = c.course_id

    WHERE a.offer_id = '" .
                                                                    $course_offering_info->offer_id .
                                                                    "'

      AND a.offer_no NOT IN (
            SELECT offer_no
            FROM student_course_registeration
            WHERE student_id = '" .
                                                                    $student_id .
                                                                    "'
      )

      AND a.course_id NOT IN (
            SELECT course_id
            FROM student_course_reg_report
            WHERE student_id = '" .
                                                                    $student_id .
                                                                    "'
              AND base_offer_id = '" .
                                                                    $course_offering_info->offer_id .
                                                                    "'
      )

      AND (c.course_title,c.credit_hrs,c.total_marks) NOT IN (
            SELECT course_title,credit_hrs,total_marks
            FROM student_course_reg_report
            WHERE student_id = '" .
                                                                    $student_id .
                                                                    "'
              AND base_offer_id = '" .
                                                                    $course_offering_info->offer_id .
                                                                    "'
      )

      AND IFNULL(a.max_capacity,0) -
          IFNULL((SELECT COUNT(*) FROM student_course_registeration WHERE offer_no=a.offer_no),0) >= 1

      AND (c.course_title,c.credit_hrs,c.total_marks) IN (
            SELECT courses.course_title, courses.credit_hrs, courses.total_marks
            FROM class_code_semester_courses
            JOIN courses ON class_code_semester_courses.course_id = courses.course_id
            WHERE class_code_id = '" .
                                                                    $std_info->class_code_id .
                                                                    "'
              AND courses.course_id NOT IN (
                    SELECT course_id
                    FROM students_exams
                    WHERE student_id='" .
                                                                    $student_id .
                                                                    "'
                      AND course_id IS NOT NULL
              )
              AND (
                    class_code_semester_courses.semester_id <
                    (SELECT semester_id FROM main_class_codes WHERE class_code_id = '" .
                                                                    $std_info->class_code_id .
                                                                    "')

                    OR a.semester_id <
                    (SELECT semester_id FROM main_class_codes WHERE class_code_id = '" .
                                                                    $std_info->class_code_id .
                                                                    "')
              )
      )

    GROUP BY
        a.offer_id, a.offer_no, a.emp_id, a.course_id, c.course_title,
        c.credit_hrs, a.max_capacity, a.semester_id, a.section

    ORDER BY
        CASE WHEN a.offer_id = '" .
                                                                    $course_offering_info->offer_id .
                                                                    "' THEN 0 ELSE a.offer_id END,
        a.section,
        c.course_title
",
                                                            );

                                                            $unattempted_course_reg_list = fetchLowercaseResults(
                                                                $unattempted_course_reg_list,
                                                            );
                                                        @endphp

                                                        @if ($unattempted_course_reg_list != null)
                                                            @forelse ($unattempted_course_reg_list as $key=>$item)
                                                                @php
                                                                    $check_class_code_batch_plan = DB::table(
                                                                        'class_code_semester_courses as a',
                                                                    )
                                                                        ->leftJoin(
                                                                            'COURSE_PREREQUISITE as b',
                                                                            'a.course_id',
                                                                            '=',
                                                                            'b.course_id',
                                                                        )
                                                                        ->where(
                                                                            'a.class_code_id',
                                                                            $std_info->class_code_id,
                                                                        )
                                                                        ->where('a.course_id', $item->course_id)
                                                                        ->groupBy('a.course_id')
                                                                        ->exists();
                                                                @endphp

                                                                @if ($check_class_code_batch_plan)
                                                                    <tr class="animate__animated animate__fadeInRight"
                                                                        style="animation-delay: {{ $key * 0.1 }}s">
                                                                        <td>
                                                                            <label>
                                                                                <input type="checkbox"
                                                                                    name="checked_offer_no[]"
                                                                                    value="{{ encrypt($item->offer_no) }}"
                                                                                    class="largerCheckbox">
                                                                            </label>
                                                                            <input type="hidden" name="course_id[]"
                                                                                value="{{ encrypt($item->course_id) }}">
                                                                            <input type="hidden" name="offer_id[]"
                                                                                value="{{ encrypt($item->offer_id) }}">
                                                                        </td>
                                                                        <td>
                                                                            <div class="bestSellerRgt">
                                                                                {{ $item->type }}
                                                                            </div>
                                                                            <br>
                                                                            <strong>{{ $item->course_title }}</strong>
                                                                            <span class="badge-modern badge-info-modern"
                                                                                style="margin-top: 5px; display: inline-block;">
                                                                                {{ $item->offer_no }}
                                                                                ({{ $item->course_id }},{{ $item->semester }})
                                                                            </span>
                                                                        </td>
                                                                        <td><strong>{{ $item->crhrs }}</strong></td>
                                                                        <td>{{ $item->lecturer }}</td>
                                                                        <td>
                                                                            <span
                                                                                class="badge-modern badge-warning-modern">{{ $item->section }}</span>
                                                                        </td>
                                                                        <td>
                                                                            @php
                                                                                $get_timetable_data = DB::table(
                                                                                    'course_offering_timetable',
                                                                                )
                                                                                    ->where('offer_no', $item->offer_no)
                                                                                    ->get();
                                                                                $get_timetable_data = fetchLowercaseResults(
                                                                                    $get_timetable_data,
                                                                                );
                                                                            @endphp
                                                                            @foreach ($get_timetable_data as $data)
                                                                                {{ date('D', strtotime($data->day)) }}
                                                                                ({{ $data->session_ids }})
                                                                                @if (!$loop->last)
                                                                                    ,
                                                                                @endif
                                                                            @endforeach
                                                                        </td>
                                                                    </tr>
                                                                @endif
                                                            @empty
                                                                <tr>
                                                                    <td colspan="6" class="text-center py-4">
                                                                        <i class="material-icons-round"
                                                                            style="font-size: 48px; color: var(--gray); opacity: 0.5;">search_off</i>
                                                                        <p class="mt-2" style="color: var(--gray);">No
                                                                            unattempted courses found for your account</p>
                                                                    </td>
                                                                </tr>
                                                            @endforelse
                                                        @else
                                                            <tr>
                                                                <td colspan="6" class="text-center py-4">
                                                                    <i class="material-icons-round"
                                                                        style="font-size: 48px; color: var(--gray); opacity: 0.5;">search_off</i>
                                                                    <p class="mt-2" style="color: var(--gray);">No
                                                                        unattempted courses found for your account</p>
                                                                </td>
                                                            </tr>
                                                        @endif
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>

                                        <!-- Failure Courses Tab -->
                                        <div id="failure" class="tab-content-modern">
                                            <h4 class="card-title-modern">
                                                <i class="material-icons-round"
                                                    style="vertical-align: middle;">autorenew</i>
                                                Failure Courses
                                            </h4>
                                            <hr>
                                            <div class="table-responsive">
                                                <table class="table-modern">
                                                    <thead>
                                                        <tr>
                                                            <th width="50"></th>
                                                            <th>Course</th>
                                                            <th>CrHrs</th>
                                                            <th>Teacher</th>
                                                            <th>Section</th>
                                                            <th>Timetable</th>
                                                            <th>Previous Grade</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @php
                                                            //                                                             $failure_courses = DB::select(
                                                            //                                                                 "SELECT
//                                                         c.course_id,
//                                                         c.course_title,
//                                                         c.credit_hrs AS credit_hours,
//                                                         e.emp_name AS teacher_name,
//                                                         cod.section,
//                                                         (SELECT GROUP_CONCAT(CONCAT(LEFT(cot.day,3), '(', cot.session_ids, ')') SEPARATOR ', ')
//                                                          FROM course_offering_timetable cot
//                                                          WHERE cot.offer_no = cod.offer_no)
// AS schedule,
//                                                         (SELECT grade FROM students_exams
//                                                          WHERE student_id = ? AND course_id = c.course_id
//                                                          ORDER BY exam_date DESC LIMIT 1) AS previous_grade,
//                                                         cod.offer_no,
//                                                         cod.offer_id
//                                                     FROM courses c
//                                                     JOIN course_offering_detail cod ON c.course_id = cod.course_id
//                                                     JOIN employees e ON cod.emp_id = e.emp_id
//                                                     WHERE cod.offer_id = ?
//                                                     AND c.course_id IN (
//                                                         SELECT course_id FROM students_exams
//                                                         WHERE student_id = ? AND grade IN ('F', 'D')
//                                                     )
//                                                     AND cod.offer_no NOT IN (
//                                                         SELECT offer_no FROM student_course_registeration
//                                                         WHERE student_id = ?
//                                                     )
//                                                     GROUP BY c.course_id, cod.offer_no
//                                                     ORDER BY c.course_title",
                                                            //                                                                 [
                                                            //                                                                     $student_id,
                                                            //                                                                     $course_offering_info->offer_id,
                                                            //                                                                     $student_id,
                                                            //                                                                     $student_id,
                                                            //                                                                 ],
                                                            //                                                             );
                                                            $failure_courses = DB::select(
                                                                "SELECT DISTINCT
        c.course_id,
        c.course_title,
        c.credit_hrs AS credit_hours,
        e.emp_name AS teacher_name,
        cod.section,
        (SELECT GROUP_CONCAT(CONCAT(LEFT(cot.day,3), '(', cot.session_ids, ')') SEPARATOR ', ')
         FROM course_offering_timetable cot
         WHERE cot.offer_no = cod.offer_no)
AS schedule,
        (SELECT grade FROM students_exams
         WHERE student_id = ? AND course_id = c.course_id
         ORDER BY exam_date DESC LIMIT 1) AS previous_grade,
        cod.offer_no,
        cod.offer_id
    FROM courses c
    JOIN course_offering_detail cod ON c.course_id = cod.course_id
    JOIN employees e ON cod.emp_id = e.emp_id
    WHERE cod.offer_id = ?
    AND c.course_id IN (
        SELECT course_id FROM students_exams
        WHERE student_id = ? AND grade IN ('F', 'D')
    )
    AND cod.offer_no NOT IN (
        SELECT offer_no FROM student_course_registeration
        WHERE student_id = ?
    )
    ORDER BY c.course_title",
                                                                [
                                                                    $student_id,
                                                                    $course_offering_info->offer_id,
                                                                    $student_id,
                                                                    $student_id,
                                                                ],
                                                            );

                                                            $failure_courses = fetchLowercaseResults($failure_courses);
                                                        @endphp


                                                        @forelse($failure_courses as $course)
                                                            <tr>
                                                                <td>
                                                                    <input type="checkbox" name="failure_courses[]"
                                                                        value="{{ encrypt($course->offer_no) }}"
                                                                        class="largerCheckbox">
                                                                    <input type="hidden" name="failure_course_id[]"
                                                                        value="{{ encrypt($course->course_id) }}">
                                                                    <input type="hidden" name="failure_offer_id[]"
                                                                        value="{{ encrypt($course->offer_id) }}">
                                                                </td>
                                                                <td>
                                                                    <strong>{{ $course->course_title }}</strong>
                                                                    <span class="badge-modern badge-danger-modern"
                                                                        style="margin-top: 5px; display: inline-block;">
                                                                        {{ $course->offer_no }}
                                                                    </span>
                                                                </td>
                                                                <td>{{ $course->credit_hours }}</td>
                                                                <td>{{ $course->teacher_name }}</td>
                                                                <td>
                                                                    <span
                                                                        class="badge-modern badge-warning-modern">{{ $course->section }}</span>
                                                                </td>
                                                                <td>{{ $course->schedule }}</td>
                                                                <td>
                                                                    <span
                                                                        class="badge-modern badge-danger-modern">{{ $course->previous_grade ?? 'N/A' }}</span>
                                                                </td>
                                                            </tr>
                                                        @empty
                                                            <tr>
                                                                <td colspan="7" class="text-center py-4">
                                                                    <i class="material-icons-round"
                                                                        style="font-size: 48px; color: var(--gray); opacity: 0.5;">mood</i>
                                                                    <p class="mt-2" style="color: var(--gray);">No
                                                                        failure courses found</p>
                                                                </td>
                                                            </tr>
                                                        @endforelse
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>

                                        <!-- Mapping Courses Tab -->
                                        <div id="mapping" class="tab-content-modern">
                                            <h4 class="card-title-modern">
                                                <i class="material-icons-round"
                                                    style="vertical-align: middle;">swap_horiz</i>
                                                Mapping Courses
                                            </h4>
                                            <hr>
                                            <div class="table-responsive">
                                                <table class="table-modern">
                                                    <thead>
                                                        <tr>
                                                            <th width="50"></th>
                                                            <th>Course</th>
                                                            <th>CrHrs</th>
                                                            <th>Teacher</th>
                                                            <th>Section</th>
                                                            <th>Timetable</th>
                                                            <th>Program</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @php
                                                            $mapping_courses = DB::select(
                                                                "SELECT
        c.course_id,
        c.course_title,
        c.credit_hrs AS credit_hours,
        e.emp_name AS teacher_name,
        cod.section,
        (SELECT GROUP_CONCAT(CONCAT(LEFT(cot.day, 3), '(', cot.session_ids, ')') SEPARATOR ', ')
            FROM course_offering_timetable cot
            WHERE cot.offer_no = cod.offer_no)
AS schedule,
        p.program_short_name AS program_name,
        cod.offer_no,
        cod.offer_id,
        co.offer_type
    FROM courses c
    JOIN course_offering_detail cod ON c.course_id = cod.course_id
    JOIN course_offering co ON cod.offer_id = co.offer_id
    JOIN programs p ON co.program_id = p.program_id
    JOIN employees e ON cod.emp_id = e.emp_id
    WHERE co.offer_id = ?
    AND p.program_id != ?
    AND cod.offer_no NOT IN (
        SELECT offer_no FROM student_course_registeration
        WHERE student_id = ?
    )
    AND c.course_id IN (
        SELECT course_id FROM program_course_mapping
        WHERE program_id = ?
        AND status = 'Active'
    )
    GROUP BY c.course_id, cod.offer_no, c.course_title, c.credit_hrs, e.emp_name, cod.section, p.program_short_name, cod.offer_id, co.offer_type
    ORDER BY p.program_short_name, c.course_title",
                                                                [
                                                                    $course_offering_info->offer_id,
                                                                    $std_info->program_id,
                                                                    $student_id,
                                                                    $std_info->program_id,
                                                                ],
                                                            );

                                                            $mapping_courses = fetchLowercaseResults($mapping_courses);
                                                        @endphp


                                                        @forelse($mapping_courses as $course)
                                                            <tr>
                                                                <td>
                                                                    <input type="checkbox" name="mapping_courses[]"
                                                                        value="{{ encrypt($course->offer_no) }}"
                                                                        class="largerCheckbox">
                                                                    <input type="hidden" name="mapping_course_id[]"
                                                                        value="{{ encrypt($course->course_id) }}">
                                                                    <input type="hidden" name="mapping_offer_id[]"
                                                                        value="{{ encrypt($course->offer_id) }}">
                                                                </td>
                                                                <td>
                                                                    <strong>{{ $course->course_title }}</strong>
                                                                    <span class="badge-modern badge-info-modern"
                                                                        style="margin-top: 5px; display: inline-block;">
                                                                        {{ $course->offer_no }}
                                                                    </span>
                                                                </td>
                                                                <td>{{ $course->credit_hours }}</td>
                                                                <td>{{ $course->teacher_name }}</td>
                                                                <td>
                                                                    <span
                                                                        class="badge-modern badge-warning-modern">{{ $course->section }}</span>
                                                                </td>
                                                                <td>{{ $course->schedule }}</td>
                                                                <td>
                                                                    <span
                                                                        class="badge-modern badge-success-modern">{{ $course->program_name }}</span>
                                                                </td>
                                                            </tr>
                                                        @empty
                                                            <tr>
                                                                <td colspan="7" class="text-center py-4">
                                                                    <i class="material-icons-round"
                                                                        style="font-size: 48px; color: var(--gray); opacity: 0.5;">swap_horiz</i>
                                                                    <p class="mt-2" style="color: var(--gray);">No
                                                                        mapping courses available</p>
                                                                </td>
                                                            </tr>
                                                        @endforelse
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            @else
                                <!-- If tabs are disabled, show only unattempted courses -->
                                <div class="tab">
                                    <form action="{{ url('/go/course/registration/store') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="top_base_offer_id"
                                            value="{{ isset($course_offering_info->offer_id) ? encrypt($course_offering_info->offer_id) : encrypt('') }}">
                                        <input type="hidden" name="student_id_1" value="{{ encrypt($student_id) }}">

                                        <div class="row mb-4">
                                            <div class="col-md-8">
                                                <h4 class="card-title-modern">
                                                    <i class="material-icons-round"
                                                        style="vertical-align: middle;">bookmark_add</i>
                                                    Unattempted Courses
                                                </h4>
                                            </div>
                                            <div class="col-md-4 text-right">
                                                <button type="submit" class="btn-modern btn-success-modern">
                                                    <i class="material-icons-round">add_circle</i>
                                                    Register Selected Courses
                                                </button>
                                            </div>
                                        </div>

                                        <!-- Show only unattempted courses table here -->
                                        <div class="table-responsive">
                                            <table class="table-modern">
                                                <thead>
                                                    <tr>
                                                        <th width="50"></th>
                                                        <th>Course</th>
                                                        <th>CrHrs</th>
                                                        <th>Teacher</th>
                                                        <th>Section</th>
                                                        <th>Timetable</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <!-- Include the unattempted courses table from above -->
                                                    @if ($unattempted_course_reg_list != null)
                                                        @forelse ($unattempted_course_reg_list as $key=>$item)
                                                            @php
                                                                $check_class_code_batch_plan = DB::table(
                                                                    'class_code_semester_courses as a',
                                                                )
                                                                    ->leftJoin(
                                                                        'COURSE_PREREQUISITE as b',
                                                                        'a.course_id',
                                                                        '=',
                                                                        'b.course_id',
                                                                    )
                                                                    ->where('a.class_code_id', $std_info->class_code_id)
                                                                    ->where('a.course_id', $item->course_id)
                                                                    ->groupBy('a.course_id')
                                                                    ->exists();
                                                            @endphp

                                                            @if ($check_class_code_batch_plan)
                                                                <tr class="animate__animated animate__fadeInRight"
                                                                    style="animation-delay: {{ $key * 0.1 }}s">
                                                                    <td>
                                                                        <label>
                                                                            <input type="checkbox"
                                                                                name="checked_offer_no[]"
                                                                                value="{{ encrypt($item->offer_no) }}"
                                                                                class="largerCheckbox">
                                                                        </label>
                                                                        <input type="hidden" name="course_id[]"
                                                                            value="{{ encrypt($item->course_id) }}">
                                                                        <input type="hidden" name="offer_id[]"
                                                                            value="{{ encrypt($item->offer_id) }}">
                                                                    </td>
                                                                    <td>
                                                                        <div class="bestSellerRgt">
                                                                            {{ $item->type }}
                                                                        </div>
                                                                        <br>
                                                                        <strong>{{ $item->course_title }}</strong>
                                                                        <span class="badge-modern badge-info-modern"
                                                                            style="margin-top: 5px; display: inline-block;">
                                                                            {{ $item->offer_no }}
                                                                            ({{ $item->course_id }},{{ $item->semester }})
                                                                        </span>
                                                                    </td>
                                                                    <td><strong>{{ $item->crhrs }}</strong></td>
                                                                    <td>{{ $item->lecturer }}</td>
                                                                    <td>
                                                                        <span
                                                                            class="badge-modern badge-warning-modern">{{ $item->section }}</span>
                                                                    </td>
                                                                    <td>
                                                                        @php
                                                                            $get_timetable_data = DB::table(
                                                                                'course_offering_timetable',
                                                                            )
                                                                                ->where('offer_no', $item->offer_no)
                                                                                ->get();
                                                                            $get_timetable_data = fetchLowercaseResults(
                                                                                $get_timetable_data,
                                                                            );
                                                                        @endphp
                                                                        @foreach ($get_timetable_data as $data)
                                                                            {{ date('D', strtotime($data->day)) }}
                                                                            ({{ $data->session_ids }})
                                                                            @if (!$loop->last)
                                                                                ,
                                                                            @endif
                                                                        @endforeach
                                                                    </td>
                                                                </tr>
                                                            @endif
                                                        @empty
                                                            <tr>
                                                                <td colspan="6" class="text-center py-4">
                                                                    <i class="material-icons-round"
                                                                        style="font-size: 48px; color: var(--gray); opacity: 0.5;">search_off</i>
                                                                    <p class="mt-2" style="color: var(--gray);">No
                                                                        unattempted courses found for your account</p>
                                                                </td>
                                                            </tr>
                                                        @endforelse
                                                    @else
                                                        <tr>
                                                            <td colspan="6" class="text-center py-4">
                                                                <i class="material-icons-round"
                                                                    style="font-size: 48px; color: var(--gray); opacity: 0.5;">search_off</i>
                                                                <p class="mt-2" style="color: var(--gray);">No
                                                                    unattempted courses found for your account</p>
                                                            </td>
                                                        </tr>
                                                    @endif
                                                </tbody>
                                            </table>
                                        </div>
                                    </form>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>

@endif
    </div>

    <!-- Modal -->
    <div class="modal fade modal-modern" id="course_reg_help_modal" tabindex="-1" role="dialog"
        aria-labelledby="course_reg_help_modalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content-modern">
                <div class="modal-header-modern">
                    <h5 class="modal-title-modern text-center w-100">
                        <i class="material-icons-round"
                            style="vertical-align: middle; margin-right: 8px;">help_outline</i>
                        Student Course Registration Help / Guidelines
                    </h5>
                    <button type="button" class="close-modern" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div style="text-align:justify;color:var(--dark);font-size:15px; line-height: 1.8;">
                        <div class="stagger-animation">
                            <p><i class="material-icons-round"
                                    style="color: var(--success); vertical-align: middle;">check_circle</i> First 2-3 days
                                of registration will allows the students to register their regular new courses.</p>
                            <p><i class="material-icons-round"
                                    style="color: var(--success); vertical-align: middle;">check_circle</i> In first 2-3
                                days student cannot register failure courses.</p>
                            <p><i class="material-icons-round"
                                    style="color: var(--success); vertical-align: middle;">check_circle</i> In first 2-3
                                days the course mapping facility from other discipline will also be not available.</p>
                            <p><i class="material-icons-round"
                                    style="color: var(--success); vertical-align: middle;">check_circle</i> In first 2-3
                                days of registration regular pass students take benefit to register their new regular
                                courses on priority basis.</p>
                            <p><i class="material-icons-round"
                                    style="color: var(--success); vertical-align: middle;">check_circle</i> After 2-3 days
                                mapping and failure courses will show and every student can register courses on first come
                                first serve basis.</p>
                            <p><i class="material-icons-round"
                                    style="color: var(--warning); vertical-align: middle;">warning</i> Student having cgpa
                                less than specified limit cannot register courses online</p>
                            <p><i class="material-icons-round"
                                    style="color: var(--warning); vertical-align: middle;">warning</i> Student having cgpa
                                less than specified limit needs to contact his/her HOD for course registration.</p>
                            <p><i class="material-icons-round"
                                    style="color: var(--info); vertical-align: middle;">info</i> During add and drop period
                                student can only drop two courses.</p>
                            <p><i class="material-icons-round"
                                    style="color: var(--info); vertical-align: middle;">info</i> Student cannot register
                                course which Pre Requisite not yet clear.</p>
                            <p><i class="material-icons-round"
                                    style="color: var(--info); vertical-align: middle;">info</i> Student cannot register
                                courses in same days and time slot.</p>
                            <p><i class="material-icons-round"
                                    style="color: var(--info); vertical-align: middle;">info</i> Student cannot register
                                more credit hrs than the limit specified.</p>
                            <p><i class="material-icons-round"
                                    style="color: var(--danger); vertical-align: middle;">error</i> Student Cannot register
                                courses after registration end date.</p>
                            <p><i class="material-icons-round"
                                    style="color: var(--primary); vertical-align: middle;">touch_app</i> To Register
                                courses select the check boxes in front of each course and press the "Register Selected
                                Courses Now" button</p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-modern btn-success-modern" data-dismiss="modal">
                        <i class="material-icons-round">close</i>
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <script>
        // Initialize AOS
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true
        });

        // Tab functionality
        function openTab(evt, tabName) {
            var i, tabcontent, tablinks;

            // Hide all tab content
            tabcontent = document.getElementsByClassName("tab-content-modern");
            for (i = 0; i < tabcontent.length; i++) {
                tabcontent[i].style.display = "none";
                tabcontent[i].classList.remove("active");
            }

            // Remove active class from all tab buttons
            tablinks = document.getElementsByClassName("tab-btn-modern");
            for (i = 0; i < tablinks.length; i++) {
                tablinks[i].className = tablinks[i].className.replace(" active", "");
            }

            // Show the current tab and add active class
            document.getElementById(tabName).style.display = "block";
            document.getElementById(tabName).classList.add("active");
            evt.currentTarget.className += " active";
        }

        // Initialize first tab as active
        document.addEventListener('DOMContentLoaded', function() {
            const firstTab = document.querySelector('.tab-btn-modern');
            if (firstTab) {
                firstTab.click();
            }
        });

        $(document).ready(function() {
            // Checkbox functionality
            $(':checkbox[name=selectAllregister_course]').click(function() {
                $('.record2').prop('checked', this.checked);
            });

            // Card hover effects
            $('.main-card-modern, .profile-card').hover(
                function() {
                    $(this).css('transform', 'translateY(-5px)');
                },
                function() {
                    $(this).css('transform', 'translateY(0)');
                }
            );

            // Table row hover effects
            $('.table-modern tbody tr').hover(
                function() {
                    $(this).css('transform', 'translateX(8px)');
                    $(this).css('box-shadow', '0 4px 12px rgba(67, 97, 238, 0.1)');
                    $(this).css('background', '#f8f9ff');
                    $(this).css('transition', 'all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1)');
                    $(this).css('border-radius', '8px');
                    $(this).css('margin', '4px 0');
                    $(this).find('td').css('border-bottom', 'none');
                    $(this).next().find('td').css('border-top', 'none');
                    $(this).prev().find('td').css('border-bottom', 'none');
                },
                function() {
                    $(this).css('transform', 'translateX(0)');
                    $(this).css('box-shadow', 'none');
                    $(this).css('background', '');
                    $(this).css('border-radius', '0');
                    $(this).css('margin', '0');
                    $(this).find('td').css('border-bottom', '1px solid #f0f2ff');
                    $(this).next().find('td').css('border-top', '1px solid #f0f2ff');
                    $(this).prev().find('td').css('border-bottom', '1px solid #f0f2ff');
                }
            );

            // Modal animation
            $('#course_reg_help_modal').on('show.bs.modal', function() {
                $(this).find('.modal-content-modern').css('transform', 'scale(0.8)');
                setTimeout(() => {
                    $(this).find('.modal-content-modern').css('transform', 'scale(1)');
                }, 100);
            });

            // Auto-hide alerts
            setTimeout(function() {
                $('.alert').slideUp(600, function() {
                    $(this).remove();
                });
            }, 8000);

            // Add loading state to buttons
            $('form').on('submit', function() {
                const submitBtn = $(this).find('button[type="submit"]');
                if (submitBtn.length) {
                    submitBtn.prop('disabled', true);
                    submitBtn.html('<i class="material-icons-round">hourglass_empty</i> Processing...');
                    setTimeout(() => {
                        submitBtn.prop('disabled', false);
                        submitBtn.html('<i class="material-icons-round">check_circle</i> ' +
                            submitBtn.text().replace('Processing...', ''));
                    }, 2000);
                }
            });
        });

        // Enhanced checkbox styling
        document.addEventListener('DOMContentLoaded', function() {
            const checkboxes = document.querySelectorAll('.largerCheckbox');
            checkboxes.forEach(checkbox => {
                checkbox.addEventListener('change', function() {
                    if (this.checked) {
                        this.parentElement.style.transform = 'scale(1.1)';
                        setTimeout(() => {
                            this.parentElement.style.transform = 'scale(1)';
                        }, 200);
                    }
                });
            });
        });
    </script>
@endsection
