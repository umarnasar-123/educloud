@extends('layout.main')
@section('title', 'Student Fee Accounts')

@section('main')
    @php
        use App\Models\User;
    @endphp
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

        .requiredstarcolor {
            color: var(--danger);
        }

        .buttondisabled {
            pointer-events: none;
            cursor: default;
            opacity: 0.6;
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

        /* Search Card */
        .search-card {
            background: white;
            border-radius: 16px;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            margin-bottom: 30px;
            transition: var(--transition);
            border-left: 4px solid var(--primary);
            transform: translateY(0);
        }

        .search-card:hover {
            box-shadow: var(--shadow-xl);
            transform: translateY(-3px);
        }

        .card-header-modern {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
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

        .search-card:hover .card-header-modern::before {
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

        .search-card:hover .card-header-icon {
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

        /* Modern Tabs */
        .tabs-modern {
            background: white;
            border-radius: 16px;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            margin-bottom: 30px;
            transition: var(--transition);
        }

        .tabs-modern:hover {
            box-shadow: var(--shadow-xl);
            transform: translateY(-2px);
        }

        .tab-header-modern {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 20px 25px;
            position: relative;
            overflow: hidden;
        }

        .tab-header-modern::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.6s ease;
        }

        .tabs-modern:hover .tab-header-modern::before {
            left: 100%;
        }

        .tab-navigation {
            display: flex;
            background: #f8f9fa;
            border-bottom: 1px solid #e9ecef;
            padding: 0 25px;
            position: relative;
        }

        .tab-button {
            background: transparent;
            border: none;
            padding: 15px 25px;
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--gray);
            cursor: pointer;
            transition: var(--transition);
            position: relative;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .tab-button:hover {
            color: var(--primary);
            background: rgba(67, 97, 238, 0.05);
        }

        .tab-button.active {
            color: var(--primary);
            font-weight: 600;
        }

        .tab-button.active::after {
            content: '';
            position: absolute;
            bottom: -1px;
            left: 0;
            width: 100%;
            height: 3px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
            border-radius: 3px 3px 0 0;
        }

        .tab-content-modern {
            padding: 30px;
            animation: fadeInUp 0.6s ease-out;
        }

        .tab-pane {
            display: none;
        }

        .tab-pane.active {
            display: block;
            animation: fadeInUp 0.6s ease-out;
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
        }

        .table-modern tbody tr {
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .table-modern tbody tr:hover {
            background: #f8f9ff;
            transform: translateX(8px);
            box-shadow: 0 4px 12px rgba(67, 97, 238, 0.1);
        }

        /* Modal Styles */
        .modal-modern .modal-content {
            border-radius: 16px;
            border: none;
            box-shadow: var(--shadow-xl);
            overflow: hidden;
        }

        .modal-modern .modal-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            border-bottom: none;
            padding: 20px 25px;
            position: relative;
            overflow: hidden;
            min-height: 70px !important;
        }

        .modal-modern .modal-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.6s ease;
        }

        .modal-modern .modal-header:hover::before {
            left: 100%;
        }

        .modal-modern .modal-title {
            font-weight: 600;
            font-size: 1.3rem;
        }

        .modal-modern .close {
            color: white;
            opacity: 0.8;
            transition: var(--transition);
        }

        .modal-modern .close:hover {
            opacity: 1;
            transform: rotate(90deg);
        }

        .modal-modern .modal-body {
            padding: 25px;
        }

        .modal-modern .modal-footer {
            border-top: 1px solid #e9ecef;
            padding: 20px 25px;
            background: #f8f9fa;
        }

        /* Action Buttons */
        .action-buttons-modern {
            display: flex;
            justify-content: flex-end;
            gap: 15px;
            padding: 20px 0;
        }

        .btn-outline-modern {
            background: transparent;
            border: 2px solid var(--gray);
            color: var(--gray);
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            display: inline-flex;
            align-items: center;
            gap: 8px;
            position: relative;
            overflow: hidden;
        }

        .btn-outline-modern::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(108, 117, 125, 0.2), transparent);
            transition: left 0.6s ease;
        }

        .btn-outline-modern:hover::before {
            left: 100%;
        }

        .btn-outline-modern:hover {
            background: var(--gray);
            color: white;
            transform: translateY(-2px) scale(1.05);
            box-shadow: 0 4px 15px rgba(108, 117, 125, 0.3);
            border-color: var(--gray);
        }

        .btn-danger-modern {
            background: linear-gradient(135deg, var(--danger) 0%, #c53030 100%);
            border: none;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .btn-danger-modern:hover {
            background: linear-gradient(135deg, #c53030 0%, var(--danger) 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(239, 35, 60, 0.3);
        }

        /* Error and Success Messages */
        .nostdrecord {
            background: linear-gradient(135deg, var(--danger) 0%, #c53030 100%);
            color: white;
            padding: 15px 20px;
            border-radius: 12px;
            margin: 20px 0;
            text-align: center;
            font-weight: 500;
            animation: shake 0.5s ease-in-out;
            box-shadow: 0 4px 15px rgba(239, 35, 60, 0.3);
        }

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

        /* Checkbox Styles */
        .largerCheckbox {
            width: 18px;
            height: 18px;
            cursor: pointer;
            transition: all 0.3s ease;
            border-radius: 4px;
        }

        .largerCheckbox:checked {
            background-color: var(--primary);
            border-color: var(--primary);
            transform: scale(1.1);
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

        /* Responsive Design */
        @media (max-width: 768px) {
            .tab-navigation {
                flex-direction: column;
                padding: 0;
            }

            .tab-button {
                padding: 12px 20px;
                justify-content: center;
            }

            .profile-content {
                flex-direction: column;
                text-align: center;
            }

            .header-content {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .action-buttons-modern {
                flex-direction: column;
            }

            .student-name {
                font-size: 1.4rem;
            }
        }

        @media (max-width: 576px) {
            .modern-header {
                padding: 20px;
            }

            .card-body-modern {
                padding: 20px;
            }

            .tab-content-modern {
                padding: 20px;
            }

            .modal-modern .modal-body {
                padding: 20px;
            }
        }

        /* Loading States */
        .loading {
            position: relative;
            overflow: hidden;
        }

        .loading::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.6), transparent);
            animation: loading 1.5s infinite;
        }

        @keyframes loading {
            0% {
                left: -100%;
            }

            100% {
                left: 100%;
            }
        }

        /* Special Styling for Financial Data */
        .financial-highlight {
            background: linear-gradient(135deg, #ffd700 0%, #ffed4e 100%);
            color: var(--dark);
            padding: 8px 12px;
            border-radius: 8px;
            font-weight: 600;
            text-align: center;
        }

        .positive-balance {
            color: var(--success);
            font-weight: 600;
        }

        .negative-balance {
            color: var(--danger);
            font-weight: 600;
        }

        .amount-cell {
            text-align: right;
            /* font-family: 'Courier New', monospace; */
            font-weight: 500;
        }

        .semester-break {
            background: linear-gradient(135deg, var(--primary-light) 0%, var(--primary) 100%);
            color: white;
            font-weight: 600;
            font-size: 1rem;
            padding: 12px 15px;
        }

        .t-Body-title {
            display: none;
            background: white;
            padding-top: 10px;
            padding-bottom: 2px;
            margin-top: 12px;
        }

        .profiledata {
            display: none;
        }

        .modal-dialog {
            margin-left: 323px !important;
        }
    </style>

    <div class="container-fluid py-4">
        <!-- Modern Header Section -->
        <div class="modern-header" data-aos="fade-down">
            <div class="header-content">
                <div class="page-title-section">
                    <h4>Student Fee Accounts</h4>
                    <p class="page-subtitle">Manage student fee accounts, view balances, and handle fee packages</p>
                </div>
                <div class="breadcrumb-section">
                    <nav class="modern-breadcrumb">
                        <a href="{{ route('dashboard') }}" class="breadcrumb-item">
                            <i class="material-icons-round">home</i>
                            <span>Home</span>
                        </a>
                        <span class="breadcrumb-separator">/</span>
                        <span class="breadcrumb-item active">Student Fee Accounts</span>
                    </nav>
                </div>
            </div>
        </div>

        <!-- Alert Messages -->
        <div class="row">
            <div class="col-12">
                @if (session()->has('status'))
                    <div class="alert alert-success" data-aos="fade-down">
                        <i class="material-icons-round" style="vertical-align: middle; margin-right: 8px;">check_circle</i>
                        {{ session()->get('status') }}
                    </div>
                @endif

                @if (session()->has('errors'))
                    <div class="alert alert-danger" data-aos="fade-down">
                        <i class="material-icons-round" style="vertical-align: middle; margin-right: 8px;">error</i>
                        {{ session()->get('errors') }}
                    </div>
                @endif
            </div>
        </div>

        <!-- Search Card -->
        <div class="search-card" data-aos="fade-up">
            <div class="card-header-modern">
                <div class="card-header-content">
                    <div class="card-header-icon">
                        <i class="material-icons-round">search</i>
                    </div>
                    <div>
                        <h3 class="card-title-modern">Search Student</h3>
                        <p class="card-subtitle-modern">Find student by ID to view and manage fee accounts</p>
                    </div>
                </div>
            </div>

            <div class="card-body-modern">
                <form action="{{ route('student-fee-account') }}" method="GET">
                    <div class="row align-items-end">
                        <div class="col-md-4">
                            <div class="form-group-modern">
                                <label class="form-label-modern">Student ID</label>
                                <input type="text"
                                    class="form-control-modern inquiry_id_check keyupupperinput get_search_std_id"
                                    id="search_student" name="search_student" placeholder="Enter Student ID"
                                    value="{{ isset($student_id) ? $student_id : '' }}" autocomplete="off" required>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" name="submitbtn" value="submitbtn" class="btn-modern">
                                <i class="material-icons-round">search</i>
                                Search
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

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
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- No Record Error Message -->
        @if (isset($show_all_view))
            @if ($show_all_view == false && $search_message == false)
                <div class="nostdrecord" data-aos="fade-up">
                    <i class="material-icons-round" style="vertical-align: middle; margin-right: 8px;">person_off</i>
                    Student Not Found
                </div>
            @endif
        @endif

        <!-- Main Tabs Content -->
        @if (isset($show_all_view) && $show_all_view == true)
            <div class="tabs-modern profiledata" data-aos="fade-up">
                <div class="tab-header-modern">
                    <div class="card-header-content">
                        <div class="card-header-icon">
                            <i class="material-icons-round">account_balance</i>
                        </div>
                        <div>
                            <h3 class="card-title-modern">Fee Account Management</h3>
                            <p class="card-subtitle-modern">Comprehensive fee account overview and management</p>
                        </div>
                    </div>
                </div>

                <!-- Tab Navigation -->
                <div class="tab-navigation">
                    <button class="tab-button active" onclick="openTab(event, 'curr_balance_tab')">
                        <i class="material-icons-round">account_balance_wallet</i>
                        Current Balance
                    </button>
                    <button class="tab-button" onclick="openTab(event, 'fee_ledger_tab')">
                        <i class="material-icons-round">receipt_long</i>
                        Fee Ledger
                    </button>
                    <button class="tab-button feepackage_tab_class" onclick="openTab(event, 'fee_pkg_tab')">
                        <i class="material-icons-round">assignment</i>
                        Fee Package
                    </button>
                    <button class="tab-button extrafeepackage_tab_class" onclick="openTab(event, 'extra_fee_pkg_tab')">
                        <i class="material-icons-round">add_circle</i>
                        Extra Fee Package
                    </button>
                </div>

                <!-- Tab Content -->
                <div class="tab-content-modern">
                    <!-- Current Balance Tab -->
                    <div id="curr_balance_tab" class="tab-pane active">
                        <h4 class="section-title">
                            <i class="material-icons-round">account_balance_wallet</i>
                            Current Balance Overview
                        </h4>
                        <div class="table-responsive">
                            <table class="table-modern">
                                <thead>
                                    <tr>
                                        <th class="t-Report-colHead" align="left">Description</th>
                                        <th class="t-Report-colHead" align="right">Balance</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        if (isset($student_id)) {
                                            // $std_balance_get = DB::select(
                                            //     "select 'Account Fee' as Description,nvl(sum(dr),0)-nvl(sum(cr),0) Balance from student_ledger where student_id='$student_id' and '$student_id' is not null",
                                            // );
                                            $std_balance_get = DB::select(
                                                "SELECT 
        'Account Fee' AS Description,
        IFNULL(SUM(dr), 0) - IFNULL(SUM(cr), 0) AS Balance 
    FROM 
        student_ledger 
    WHERE 
        student_id = ? 
        AND ? IS NOT NULL",
                                                [
                                                    $student_id, // Binds to the first '?' (WHERE student_id = ?)
                                                    $student_id, // Binds to the second '?' (AND ? IS NOT NULL)
                                                ],
                                            );
                                            $std_balance_get = fetchLowercaseResults($std_balance_get);
                                        }
                                    @endphp
                                    <tr>
                                        <td class="t-Report-cell">
                                            <i class="material-icons-round"
                                                style="vertical-align: middle; color: var(--primary); margin-right: 8px;">account_balance</i>
                                            {{ isset($std_balance_get[0]->description) ? $std_balance_get[0]->description : 'No Data' }}
                                        </td>
                                        <td
                                            class="t-Report-cell amount-cell {{ isset($std_balance_get[0]->balance) && $std_balance_get[0]->balance >= 0 ? 'positive-balance' : 'negative-balance' }}">
                                            {{ isset($std_balance_get[0]->balance) ? number_format($std_balance_get[0]->balance) : '0' }}
                                        </td>
                                    </tr>
                                    <tr style="background: #f8f9fa;">
                                        <td class="t-Report-cell" style="font-weight: 600;">
                                            <b>Total Balance</b>
                                        </td>
                                        <td class="t-Report-cell amount-cell" style="font-weight: 600;">
                                            <b
                                                class="{{ isset($std_balance_get[0]->balance) && $std_balance_get[0]->balance >= 0 ? 'positive-balance' : 'negative-balance' }}">
                                                {{ isset($std_balance_get[0]->balance) ? number_format($std_balance_get[0]->balance) : '0' }}
                                            </b>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Fee Ledger Tab -->
                    <div id="fee_ledger_tab" class="tab-pane">
                        <h4 class="section-title">
                            <i class="material-icons-round">receipt_long</i>
                            Fee Ledger Details
                        </h4>
                        <div class="table-responsive">
                            <table class="table-modern">
                                <thead>
                                    <tr>
                                        <th class="t-Report-colHead" align="left">TransDate</th>
                                        <th class="t-Report-colHead" align="left">TransID</th>
                                        <th class="t-Report-colHead" align="left">Voucher</th>
                                        <th class="t-Report-colHead" align="left">OfferType</th>
                                        <th class="t-Report-colHead" align="left">Semester</th>
                                        <th class="t-Report-colHead" align="left">Narration</th>
                                        <th class="t-Report-colHead" align="left">Account</th>
                                        <th class="t-Report-colHead" align="right">Dr</th>
                                        <th class="t-Report-colHead" align="right">Cr</th>
                                        <th class="t-Report-colHead" align="right">Balance</th>
                                    </tr>
                                </thead>
                                {{-- <tbody>
                                    @php
                                        if (isset($student_id)) {
                                            $fee_ledger_list = DB::select(
                                                "
                                            select
                                                transaction_date, transaction_id, voucher_type as type, narration,
                                                offer_type, semester_id,
                                                (select semester_name from semesters where semester_id = a.semester_id)
semester,
                                                detail_account_id,
                                                (select detail_account_title from detail_chart_of_accounts where detail_account_id = a.detail_account_id) as account,
                                                dr, cr,
                                                sum(nvl(dr, 0) - nvl(cr, 0)) over (
                                                    order by transaction_date asc, semester_id, transaction_id, detail_account_id, narration, offer_type, dr, cr
                                                ) as balance
                                            from student_ledger a
                                            where student_id = :student_id
                                            and offer_Type is null
                                            and :student_id is not null
                                            order by transaction_date asc
                                        ",
                                                ['student_id' => $student_id],
                                            );
$fee_ledger_list = fetchLowercaseResults($fee_ledger_list);

                                            $students_installment_v_list = DB::select(
                                                "
                                            select
                                                transaction_date, transaction_id, (select detail_account_title from detail_chart_of_accounts where detail_account_id = a.detail_account_id) as account,  (select semester_name from semesters where semester_id = a.semester_id) semester, '' as type, dr, cr, offer_type,narration
                                            from students_installment_v a
                                            where student_id = :student_id
                                            order by transaction_date asc
                                        ",
                                                ['student_id' => $student_id],
                                            );
$students_installment_v_list = fetchLowercaseResults($students_installment_v_list);

                                            $course_data_list = DB::select(
                                                "
                                            select
                                                trans_date as transaction_date, transaction_id, (select detail_account_title from detail_chart_of_accounts where detail_account_id = a.detail_account_id) as account,  (select semester_name from semesters where semester_id = a.semester_id) semester, 'RFV' as type, amount as dr, '' as cr,(select course_title from courses where course_id=a.course_id) as narration,
                                                (select offer_type from course_offering where offer_id = a.base_offer_id) as offer_type
                                            from student_course_registeration a
                                            where student_id = :student_id AND NVL(amount, 0) != 0
                                            order by trans_date asc
                                        ",
                                                ['student_id' => $student_id],
                                            );
$students_installment_v_list = fetchLowercaseResults($students_installment_v_list);


                                            $merged_data = collect($fee_ledger_list)
                                                ->merge($students_installment_v_list)
                                                ->merge($course_data_list)
                                                ->sortBy('transaction_date');
                                        } else {
                                            $merged_data = collect();
                                        }

                                        $dr_total = 0;
                                        $cr_total = 0;
                                        $running_balance = 0;
                                    @endphp

                                    @foreach ($merged_data as $data)
                                        <tr class="animate__animated animate__fadeInUp"
                                            style="animation-delay: {{ $loop->index * 0.05 }}s;">
                                            @php
                                                $debit = $data->dr ?? 0;
                                                $credit = $data->cr ?? 0;
                                                $dr_total += $debit;
                                                $cr_total += $credit;
                                                $running_balance += $debit - $credit;
                                            @endphp
                                            <td class="t-Report-cell">
                                                {{ isset($data->transaction_date) ? date('d-M-Y', strtotime($data->transaction_date)) : '-' }}
                                            </td>
                                            <td class="t-Report-cell">
                                                {{ $data->transaction_id ?? '-' }}
                                            </td>
                                            <td class="t-Report-cell">
                                                {{ $data->type ?? '-' }}
                                            </td>
                                            <td class="t-Report-cell">
                                                {{ $data->offer_type ?? '-' }}
                                            </td>
                                            <td class="t-Report-cell">
                                                {{ $data->semester ?? '-' }}
                                            </td>
                                            <td class="t-Report-cell">
                                                @php
                                                    $description = $data->narration;
                                                    if (str_contains($data->narration, '00:00:00')) {
                                                        if (
                                                            preg_match(
                                                                '/\d{4}-\d{2}-\d{2}/',
                                                                $data->narration,
                                                                $matches,
                                                            )
                                                        ) {
                                                            $formattedDate = \Carbon\Carbon::parse($matches[0])->format(
                                                                'd-M-Y',
                                                            );
                                                            $description = str_replace(
                                                                $matches[0] . ' 00:00:00',
                                                                $formattedDate,
                                                                $data->narration,
                                                            );
                                                        }
                                                    }
                                                @endphp
                                                {{ $description }}
                                            </td>
                                            <td class="t-Report-cell">
                                                {{ $data->account ?? '-' }}
                                            </td>
                                            <td class="t-Report-cell amount-cell">
                                                {{ number_format($data->dr) ?? 0 }}
                                            </td>
                                            <td class="t-Report-cell amount-cell">
                                                {{ number_format($data->cr) ?? 0 }}
                                            </td>
                                            <td
                                                class="t-Report-cell amount-cell {{ $running_balance >= 0 ? 'positive-balance' : 'negative-balance' }}">
                                                {{ number_format($running_balance) }}
                                            </td>
                                        </tr>
                                    @endforeach

                                    @if ($merged_data->count() > 0)
                                        <tr style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
                                            <td class="t-Report-cell" style="font-weight: 600;" colspan="7">
                                                Total:
                                            </td>
                                            <td class="t-Report-cell amount-cell" style="font-weight: 600;">
                                                {{ number_format($dr_total) }}
                                            </td>
                                            <td class="t-Report-cell amount-cell" style="font-weight: 600;">
                                                {{ number_format($cr_total) }}
                                            </td>
                                            <td class="t-Report-cell amount-cell" style="font-weight: 600;">
                                                {{ number_format($running_balance) }}
                                            </td>
                                        </tr>
                                    @else
                                        <tr>
                                            <td colspan="10" class="text-center"
                                                style="padding: 40px; color: var(--gray);">
                                                <i class="material-icons-round"
                                                    style="font-size: 48px; margin-bottom: 15px;">receipt</i>
                                                <p>No fee ledger records found</p>
                                            </td>
                                        </tr>
                                    @endif
                                </tbody> --}}

                                <tbody>
                                    @php
                                        if (isset($student_id)) {
                                            // ---------------- FIRST QUERY (student_ledger) ----------------
                                            $fee_ledger_list = DB::select(
                                                "
    SELECT
        transaction_date,
        transaction_id,
        voucher_type AS type,
        narration,
        offer_type,
        semester_id,
        (SELECT semester_name FROM semesters WHERE semester_id = a.semester_id)
AS semester,
        detail_account_id,
        (SELECT detail_account_title FROM detail_chart_of_accounts WHERE detail_account_id = a.detail_account_id) AS account,
        dr,
        cr,
        SUM(IFNULL(dr,0) - IFNULL(cr,0)) OVER (
            ORDER BY transaction_date ASC, semester_id, transaction_id, detail_account_id, narration, offer_type, dr, cr
        ) AS balance
    FROM student_ledger a
    WHERE student_id = :student_id
    AND offer_type IS NULL
    ORDER BY transaction_date ASC
",
                                                ['student_id' => $student_id],
                                            );

                                            $fee_ledger_list = fetchLowercaseResults($fee_ledger_list);

                                            // ---------------- SECOND QUERY (students_installment_v) ----------------
                                            $students_installment_v_list = DB::select(
                                                "
                SELECT
                    transaction_date,
                    transaction_id,
                    (SELECT detail_account_title FROM detail_chart_of_accounts WHERE detail_account_id = a.detail_account_id) AS account,
                    (SELECT semester_name FROM semesters WHERE semester_id = a.semester_id) AS semester,
                    '' AS type,
                    dr,
                    cr,
                    offer_type,
                    narration
                FROM students_installment_v a
                WHERE student_id = :student_id
                ORDER BY transaction_date ASC
            ",
                                                ['student_id' => $student_id],
                                            );

                                            $students_installment_v_list = fetchLowercaseResults(
                                                $students_installment_v_list,
                                            );

                                            // ---------------- THIRD QUERY (student_course_registration) ----------------
                                            $course_data_list = DB::select(
                                                "
                SELECT
                    trans_date AS transaction_date,
                    transaction_id,
                    (SELECT detail_account_title FROM detail_chart_of_accounts WHERE detail_account_id = a.detail_account_id) AS account,
                    (SELECT semester_name FROM semesters WHERE semester_id = a.semester_id) AS semester,
                    'RFV' AS type,
                    amount AS dr,
                    '' AS cr,
                    (SELECT course_title FROM courses WHERE course_id = a.course_id) AS narration,
                    (SELECT offer_type FROM course_offering WHERE offer_id = a.base_offer_id) AS offer_type
                FROM student_course_registeration a
                WHERE student_id = :student_id
                AND IFNULL(amount, 0) != 0
                ORDER BY trans_date ASC
            ",
                                                ['student_id' => $student_id],
                                            );

                                            $course_data_list = fetchLowercaseResults($course_data_list);

                                            // ---------------- MERGE ALL ----------------
                                            $merged_data = collect($fee_ledger_list)
                                                ->merge($students_installment_v_list)
                                                ->merge($course_data_list)
                                                ->sortBy('transaction_date');
                                        } else {
                                            $merged_data = collect();
                                        }

                                        $dr_total = 0;
                                        $cr_total = 0;
                                        $running_balance = 0;
                                    @endphp

                                    @foreach ($merged_data as $data)
                                        <tr class="animate__animated animate__fadeInUp"
                                            style="animation-delay: {{ $loop->index * 0.05 }}s;">

                                            @php
                                                $debit = floatval($data->dr);
                                                $credit = floatval($data->cr);

                                                $dr_total += $debit;
                                                $cr_total += $credit;
                                                $running_balance += $debit - $credit;
                                            @endphp

                                            <td class="t-Report-cell">
                                                {{ isset($data->transaction_date) ? date('d-M-Y', strtotime($data->transaction_date)) : '-' }}
                                            </td>
                                            <td class="t-Report-cell">{{ $data->transaction_id ?? '-' }}</td>
                                            <td class="t-Report-cell">{{ $data->type ?? '-' }}</td>
                                            <td class="t-Report-cell">{{ $data->offer_type ?? '-' }}</td>
                                            <td class="t-Report-cell">{{ $data->semester ?? '-' }}</td>

                                            <td class="t-Report-cell">
                                                @php
                                                    $description = $data->narration;
                                                    if (str_contains($data->narration, '00:00:00')) {
                                                        if (
                                                            preg_match(
                                                                '/\d{4}-\d{2}-\d{2}/',
                                                                $data->narration,
                                                                $matches,
                                                            )
                                                        ) {
                                                            $formattedDate = \Carbon\Carbon::parse($matches[0])->format(
                                                                'd-M-Y',
                                                            );
                                                            $description = str_replace(
                                                                $matches[0] . ' 00:00:00',
                                                                $formattedDate,
                                                                $data->narration,
                                                            );
                                                        }
                                                    }
                                                @endphp
                                                {{ $description }}
                                            </td>

                                            <td class="t-Report-cell">{{ $data->account ?? '-' }}</td>

                                            <td class="t-Report-cell amount-cell">{{ number_format($debit) }}</td>
                                            <td class="t-Report-cell amount-cell">{{ number_format($credit) }}</td>

                                            <td
                                                class="t-Report-cell amount-cell {{ $running_balance >= 0 ? 'positive-balance' : 'negative-balance' }}">
                                                {{ number_format($running_balance) }}
                                            </td>
                                        </tr>
                                    @endforeach

                                    @if ($merged_data->count() > 0)
                                        <tr style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
                                            <td class="t-Report-cell" colspan="7" style="font-weight: 600;">Total:
                                            </td>
                                            <td class="t-Report-cell amount-cell" style="font-weight: 600;">
                                                {{ number_format($dr_total) }}</td>
                                            <td class="t-Report-cell amount-cell" style="font-weight: 600;">
                                                {{ number_format($cr_total) }}</td>
                                            <td class="t-Report-cell amount-cell" style="font-weight: 600;">
                                                {{ number_format($running_balance) }}</td>
                                        </tr>
                                    @else
                                        <tr>
                                            <td colspan="10" class="text-center"
                                                style="padding:40px; color: var(--gray);">
                                                <i class="material-icons-round"
                                                    style="font-size:48px;margin-bottom:15px;">receipt</i>
                                                <p>No fee ledger records found</p>
                                            </td>
                                        </tr>
                                    @endif
                                </tbody>

                            </table>
                        </div>
                    </div>

                    <!-- Fee Package Tab -->
                    <div id="fee_pkg_tab" class="tab-pane">
                        <h4 class="section-title">
                            <i class="material-icons-round">assignment</i>
                            Fee Package Details
                        </h4>
                        <div class="table-responsive">
                            @php
                                if (isset($student_id)) {
                                    $fee_package_list = DB::table('student_semester_fee')
                                        ->where('student_id', $student_id)
                                        ->orderby('semester_id', 'ASC')
                                        ->get()
                                        ->unique('semester_id');
                                    $fee_package_list = fetchLowercaseResults($fee_package_list);
                                } else {
                                    $fee_package_list = [];
                                }
                                $grandtotal = 0;
                            @endphp

                            <table class="table-modern">
                                @forelse ($fee_package_list as $item)
                                    <tbody>
                                        <tr>
                                            <td colspan="4" class="semester-break">
                                                <i class="material-icons-round"
                                                    style="vertical-align: middle; margin-right: 8px;">school</i>
                                                @php
                                                    $get_semester_name = DB::table('semesters')
                                                        ->where('semester_id', $item->semester_id)
                                                        ->first();
                                                    $get_semester_name = fetchLowercaseResults($get_semester_name);

                                                @endphp
                                                {{ $get_semester_name->semester_name ?? 'Unknown Semester' }}
                                            </td>
                                        </tr>
                                    </tbody>
                                    <thead>
                                        <tr>
                                            <th class="t-Report-colHead" align="left">Inst. No</th>
                                            <th class="t-Report-colHead" align="left">Month</th>
                                            <th class="t-Report-colHead" align="left">Account</th>
                                            <th class="t-Report-colHead" align="right">Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $show_semester_fee = DB::table('student_semester_fee')
                                                ->where('student_id', $student_id)
                                                ->where('semester_id', $item->semester_id)
                                                ->orderby('installment_no', 'ASC')
                                                ->get();
                                            $show_semester_fee = fetchLowercaseResults($show_semester_fee);

                                            $amount_total = 0;

                                            if ($show_semester_fee->where('detail_account_id', 2)->isEmpty()) {
                                                // $course_data_list = DB::table('student_course_registeration')
                                                //     ->selectRaw('SUM(amount) AS total_amount')
                                                //     ->where('student_id', $student_id)
                                                //     ->where('semester_id', $item->semester_id)
                                                //     ->orderBy('trans_date', 'ASC')
                                                //     ->first();
                                                $course_data_list = DB::table('student_course_registeration')
                                                    ->selectRaw('SUM(amount) AS total_amount')
                                                    ->where('student_id', (string) $student_id)
                                                    ->where('semester_id', $item->semester_id)
                                                    ->first();

                                                $course_data_list = fetchLowercaseResults($course_data_list);
                                            } else {
                                                $course_data_list = [];
                                            }
                                        @endphp

                                        @forelse ($show_semester_fee as $data)
                                            <tr>
                                                <td class="t-Report-cell">
                                                    <span class="financial-highlight">{{ $data->installment_no }}</span>
                                                </td>
                                                <td class="t-Report-cell">
                                                    {{ date('d-M-y', strtotime($data->month)) }}
                                                </td>
                                                <td class="t-Report-cell">
                                                    @php
                                                        $get_account_name = DB::table('detail_chart_of_accounts')
                                                            ->where('detail_account_id', $data->detail_account_id)
                                                            ->first();
                                                        $get_account_name = fetchLowercaseResults($get_account_name);

                                                        $account_name = $get_account_name->detail_account_title ?? '';
                                                    @endphp
                                                    {{ $account_name }}
                                                </td>
                                                <td class="t-Report-cell amount-cell">
                                                    {{ number_format($data->amount) }}
                                                    @php
                                                        $amount_total += $data->amount;
                                                    @endphp
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center"
                                                    style="padding: 20px; color: var(--gray);">
                                                    No fee package details found for this semester
                                                </td>
                                            </tr>
                                        @endforelse

                                        @if (!empty($course_data_list) && $course_data_list->total_amount)
                                            <tr>
                                                <td class="t-Report-cell"></td>
                                                <td class="t-Report-cell"></td>
                                                <td class="t-Report-cell">TUITION FEE INCOME</td>
                                                <td class="t-Report-cell amount-cell">
                                                    {{ number_format($course_data_list->total_amount) }}
                                                    @php
                                                        $amount_total += $course_data_list->total_amount ?? 0;
                                                    @endphp
                                                </td>
                                            </tr>
                                        @endif

                                        <tr style="background: #f8f9fa;">
                                            <td class="t-Report-cell" colspan="3"
                                                style="font-weight: 600; text-align: right;">
                                                Semester Total:
                                            </td>
                                            <td class="t-Report-cell amount-cell" style="font-weight: 600;">
                                                {{ number_format($amount_total) }}
                                                @php
                                                    $grandtotal += $amount_total;
                                                @endphp
                                            </td>
                                        </tr>
                                    </tbody>
                                @empty
                                    <tbody>
                                        <tr>
                                            <td colspan="4" class="text-center"
                                                style="padding: 40px; color: var(--gray);">
                                                <i class="material-icons-round"
                                                    style="font-size: 48px; margin-bottom: 15px;">assignment</i>
                                                <p>No fee package records found</p>
                                            </td>
                                        </tr>
                                    </tbody>
                                @endforelse

                                @if ($fee_package_list->count() > 0)
                                    <tbody>
                                        <tr
                                            style="background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%); color: white;">
                                            <td class="t-Report-cell" colspan="3"
                                                style="font-weight: 600; text-align: right;">
                                                GRAND TOTAL:
                                            </td>
                                            <td class="t-Report-cell amount-cell" style="font-weight: 600;">
                                                {{ number_format($grandtotal) }}
                                            </td>
                                        </tr>
                                    </tbody>
                                @endif
                            </table>
                        </div>

                        @php

                            $userRights = User::userhaspermission(8651);
                        @endphp

                        @if ($userRights == true)
                            <div class="action-buttons-modern">
                                <button type="button" class="btn-modern" data-toggle="modal"
                                    data-target="#editpkgModal">
                                    <i class="material-icons-round">edit</i>
                                    Edit Package
                                </button>
                            </div>
                        @endif
                    </div>

                    <!-- Extra Fee Package Tab -->
                    <div id="extra_fee_pkg_tab" class="tab-pane">
                        <h4 class="section-title">
                            <i class="material-icons-round">add_circle</i>
                            Extra Fee Package
                        </h4>
                        <div class="table-responsive">
                            <table class="table-modern">
                                <thead>
                                    <tr>
                                        <th class="t-Report-colHead" align="left">Trans Date</th>
                                        <th class="t-Report-colHead" align="left">Semester</th>
                                        <th class="t-Report-colHead" align="left">Account</th>
                                        <th class="t-Report-colHead" align="left">Narration</th>
                                        <th class="t-Report-colHead" align="left">Entry By</th>
                                        <th class="t-Report-colHead" align="right">Dr</th>
                                        <th class="t-Report-colHead" align="right">Cr</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        if (isset($student_id)) {
                                            $extra_fee_pkg_list = DB::Select("select
                                        student_id,
                                        transaction_Date,
                                        semester_id,
                                        (select semester_name from semesters where semester_id=a.semester_id)
semester,
                                        detail_account_id,
                                        (select detail_account_title from detail_chart_of_accounts where detail_Account_id=a.detail_account_id) as Account,
                                        narration,
                                        dr,
                                        cr,
                                        entry_user,
                                        (select emp_name from employees where emp_id=a.entry_user) as Entry_by
                                        from STUDENT_EXTRA_FEE a
                                        where  student_id='$student_id'
                                        and '$student_id' is not null
                                        order by semester_id asc
                                        ");
                                            $extra_fee_pkg_list = fetchLowercaseResults($extra_fee_pkg_list);
                                        } else {
                                            $extra_fee_pkg_list = [];
                                        }
                                        $extra_fee_pkg_dr_total = 0;
                                        $extra_fee_pkg_cr_total = 0;
                                    @endphp

                                    @forelse ($extra_fee_pkg_list as $item)
                                        <tr>
                                            <td class="t-Report-cell">
                                                {{ date('d-M-y', strtotime($item->transaction_date)) }}
                                            </td>
                                            <td class="t-Report-cell">
                                                {{ $item->semester }}
                                            </td>
                                            <td class="t-Report-cell">
                                                {{ $item->account }}
                                            </td>
                                            <td class="t-Report-cell">
                                                {{ $item->narration }}
                                            </td>
                                            <td class="t-Report-cell">
                                                {{ $item->entry_by }}
                                            </td>
                                            <td class="t-Report-cell amount-cell">
                                                {{ $item->dr }}
                                                @php
                                                    $extra_fee_pkg_dr_total += $item->dr;
                                                @endphp
                                            </td>
                                            <td class="t-Report-cell amount-cell">
                                                {{ $item->cr }}
                                                @php
                                                    $extra_fee_pkg_cr_total += $item->cr;
                                                @endphp
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center"
                                                style="padding: 40px; color: var(--gray);">
                                                <i class="material-icons-round"
                                                    style="font-size: 48px; margin-bottom: 15px;">add_circle</i>
                                                <p>No extra fee package records found</p>
                                            </td>
                                        </tr>
                                    @endforelse

                                    @if ($extra_fee_pkg_list && count($extra_fee_pkg_list) > 0)
                                        <tr style="background: #f8f9fa;">
                                            <td class="t-Report-cell" style="font-weight: 600;" colspan="5">
                                                Total:
                                            </td>
                                            <td class="t-Report-cell amount-cell" style="font-weight: 600;">
                                                {{ $extra_fee_pkg_dr_total != 0 ? $extra_fee_pkg_dr_total : '' }}
                                            </td>
                                            <td class="t-Report-cell amount-cell" style="font-weight: 600;">
                                                {{ $extra_fee_pkg_cr_total != 0 ? $extra_fee_pkg_cr_total : '' }}
                                            </td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>

                        @php
                            $userRights = User::userhaspermission(8652);
                        @endphp

                        @if ($userRights == true)
                            <div class="action-buttons-modern">
                                <button type="button" class="btn-modern" data-toggle="modal"
                                    data-target="#extrahostelfeepkgModal">
                                    <i class="material-icons-round">add_circle</i>
                                    Add Extra Package
                                </button>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- Modals Section (Keep existing modal functionality with modern styling) -->

    <!-- Student Extra Fee Package Modal -->
    @php
        $userRights = User::userhaspermission(8652);
    @endphp

    @if ($userRights == true)
        <div class="modal fade modal-modern" id="extrahostelfeepkgModal" tabindex="-1" role="dialog"
            aria-labelledby="extrahostelfeepkgModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Student Extra Fee Package</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <!-- Keep existing modal form structure but apply modern styling -->
                        <form method="post" enctype="multipart/form-data"
                            action="{{ route('extrafee-pkg-modal-store') }}" id="extrafeepkgmodalsumbitform">
                            @csrf
                            @if (isset($student_id))
                                <input type="hidden" name="student_id" value="{{ $student_id }}">
                            @endif

                            <div class="table-responsive">
                                <table class="table-modern tablestudentextrahostelfee">
                                    <thead>
                                        <tr>
                                            <th class="t-Report-colHead" align="center">
                                                <input type="checkbox" id="selectAll" name="selectAll" value="1"
                                                    class="largerCheckbox">
                                            </th>
                                            <th class="t-Report-colHead" align="left">Trans Date</th>
                                            <th class="t-Report-colHead" align="left">Semester</th>
                                            <th class="t-Report-colHead" align="left">Detail Account</th>
                                            <th class="t-Report-colHead" align="left">Narration</th>
                                            <th class="t-Report-colHead" align="left">Entry User</th>
                                            <th class="t-Report-colHead" align="right">Dr</th>
                                            <th class="t-Report-colHead" align="right">Cr</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Keep existing PHP logic for data rendering -->
                                        @php
                                            if (isset($student_id)) {
                                                $extra_fee_pkg_list = DB::Select("select
                                            id as row_id,
                                            student_id,
                                            transaction_Date,
                                            semester_id,
                                            (select semester_name from semesters where semester_id=a.semester_id)
semester,
                                            detail_account_id,
                                            (select detail_account_title from detail_chart_of_accounts where detail_Account_id=a.detail_account_id) as Account,
                                            narration,
                                            dr,
                                            cr,
                                            entry_user,
                                            (select emp_name from employees where emp_id=a.entry_user) as Entry_by
                                            from STUDENT_EXTRA_FEE a
                                            where  student_id='$student_id'
                                            and '$student_id' is not null
                                            order by semester_id asc");
                                            } else {
                                                $extra_fee_pkg_list = [];
                                            }
                                            $extra_fee_pkg_list = fetchLowercaseResults($extra_fee_pkg_list);

                                            $extra_fee_pkg_dr_total = 0;
                                            $extra_fee_pkg_cr_total = 0;
                                        @endphp

                                        @forelse ($extra_fee_pkg_list as $item)
                                            <tr id="tr_{{ $item->row_id }}">
                                                <td class="t-Report-cell" align="center">
                                                    <input type="checkbox" name="record" value="1"
                                                        class="largerCheckbox" id="record"
                                                        data-id="{{ $item->row_id }}">
                                                </td>
                                                <td class="t-Report-cell">
                                                    <input type="date" class="form-control-modern"
                                                        name="transaction_date[]"
                                                        value="{{ date('Y-m-d', strtotime($item->transaction_date)) }}">
                                                </td>
                                                <td class="t-Report-cell">
                                                    {{ $item->semester }}
                                                    <input type="hidden" name="semester_id[]"
                                                        value="{{ $item->semester_id }}">
                                                </td>
                                                <td class="t-Report-cell">
                                                    @php
                                                        $detail_account_list = DB::select("select detail_account_title,detail_account_id
                                                    from detail_chart_of_accounts
                                                    where detail_account_id in (Select detail_account_id from accounts_accessible_in_fee)
                                                    order by detail_account_title");
                                                        $detail_account_list = fetchLowercaseResults(
                                                            $detail_account_list,
                                                        );

                                                    @endphp
                                                    <select name="detail_account_id[]" class="form-control-modern"
                                                        autocomplete="off">
                                                        <option value="" selected>Select</option>
                                                        @foreach ($detail_account_list as $data_list)
                                                            <option value="{{ $data_list->detail_account_id }}"
                                                                @if ($data_list->detail_account_id == $item->detail_account_id) selected @endif>
                                                                {{ $data_list->detail_account_title }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <input type="hidden" value="{{ $item->row_id }}"
                                                        name="cms_row_id[]">
                                                </td>
                                                <td class="t-Report-cell">
                                                    <input type="text" name="narration[]" maxlength="2000"
                                                        value="{{ $item->narration }}" class="form-control-modern"
                                                        autocomplete="off">
                                                </td>
                                                <td class="t-Report-cell">
                                                    {{ $item->entry_user }}
                                                    <input type="hidden" name="entry_user[]"
                                                        value="{{ $item->entry_user }}">
                                                    <input type="hidden" name="entry_date[]"
                                                        value="{{ isset($item->entry_date) ? $item->entry_date : '' }}">
                                                </td>
                                                <td class="t-Report-cell">
                                                    <input type="text" name="dr[]" maxlength="2000"
                                                        value="{{ $item->dr }}"
                                                        class="form-control-modern extra_fee_pkg_dr_onchange"
                                                        autocomplete="off" style="text-align: end;">
                                                    @php
                                                        $extra_fee_pkg_dr_total += $item->dr;
                                                    @endphp
                                                </td>
                                                <td class="t-Report-cell">
                                                    <input type="text" name="cr[]" maxlength="2000"
                                                        value="{{ $item->cr }}"
                                                        class="form-control-modern extra_fee_pkg_cr_onchange"
                                                        autocomplete="off" style="text-align: end;">
                                                    @php
                                                        $extra_fee_pkg_cr_total += $item->cr;
                                                    @endphp
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="8" class="text-center"
                                                    style="padding: 20px; color: var(--gray);">
                                                    No extra fee package records found
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </form>

                        <div class="action-buttons-modern">
                            <button class="btn-outline-modern" type="button" data-dismiss="modal">
                                <i class="material-icons-round">close</i>
                                Exit
                            </button>
                            <button class="btn-danger-modern delete-row" type="button"
                                data-url="{{ url('studentcenter/accounts/fee/extrafee-package/DeleteAll') }}">
                                <i class="material-icons-round">delete</i>
                                Delete
                            </button>
                            <button class="btn-modern" type="button" id="extrafeepkgmodalsumbitbtn">
                                <i class="material-icons-round">save</i>
                                Apply Changes
                            </button>
                            <button class="btn-modern add-row" type="button">
                                <i class="material-icons-round">add</i>
                                Add Row
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Edit Package Modal -->
    @php
        $userRights = User::userhaspermission(8651);
    @endphp
    @if ($userRights == true)
        <div class="modal fade modal-modern" id="editpkgModal" tabindex="-1" role="dialog"
            aria-labelledby="editpkgModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Student Fee Package</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <!-- Keep existing modal form structure but apply modern styling -->
                        <div class="form-group-modern" style="padding-bottom: 20px;">
                            <label class="form-label-modern">Semester/Class</label>
                            @php
                                if (isset($student_id)) {
                                    $std_semester_list = DB::select("select semester_name,semester_id
                                from semesters
                                where semester_id in (select semester_id from student_semester_fee where student_id='$student_id')
                                order by semester_id");

                                    $std_semester_list = fetchLowercaseResults($std_semester_list);
                                } else {
                                    $std_semester_list = [];
                                }
                            @endphp
                            <select id="P8671_SEMESTER_ID" name="P8671_SEMESTER_ID"
                                class="form-control-modern getsemesterfeeforeditpkg">
                                <option value="" selected>&nbsp;Select</option>
                                @foreach ($std_semester_list as $item)
                                    <option value="{{ $item->semester_id }}">
                                        &nbsp;{{ $item->semester_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <form action="{{ route('edit-pkg-modal-store') }}" id="editpkgmodalsumbitform" method="post"
                            enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="student_id" value="{{ isset($student_id) ? $student_id : '' }}">

                            <div class="table-responsive">
                                <table class="table-modern tablefeepkg">
                                    <thead>
                                        <tr>
                                            <th class="t-Report-colHead" align="center">
                                                <input type="checkbox" id="selectAllfeepkg" name="selectAllfeepkg"
                                                    value="1" class="largerCheckbox">
                                            </th>
                                            <th class="t-Report-colHead" align="left">Semester</th>
                                            <th class="t-Report-colHead" align="center">Sno</th>
                                            <th class="t-Report-colHead" align="left">Detail Account</th>
                                            <th class="t-Report-colHead" align="left">Date</th>
                                            <th class="t-Report-colHead" align="right">Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody class="editpkgtbody">

                                        @php
                                            if (isset($student_id)) {
                                                //     $fee_package_list_formodal = DB::select(
                                                //         'SELECT "STUDENT_SEMESTER_FEE".*
    // FROM "STUDENT_SEMESTER_FEE"
    // WHERE "STUDENT_ID" = :student_id
    // ORDER BY "SEMESTER_ID" ASC, "INSTALLMENT_NO" ASC',
                                                //         ['student_id' => $student_id],
                                                //     );
                                                $fee_package_list_formodal = DB::select(
                                                    'SELECT 
        student_semester_fee.*
    FROM 
        student_semester_fee
    WHERE 
        student_id = :student_id
    ORDER BY 
        semester_id ASC, installment_no ASC',
                                                    ['student_id' => $student_id],
                                                );
                                                $fee_package_list_formodal = fetchLowercaseResults(
                                                    $fee_package_list_formodal,
                                                );
                                            } else {
                                                $fee_package_list_formodal = [];
                                            }
                                            $editpkgtotal = 0;
                                        @endphp
                                        @forelse ($fee_package_list_formodal as $data)
                                            <tr sno="{{ $data->installment_no }}"
                                                last_semester_id="{{ $data->semester_id }}" id="tr_{{ $data->row_id }}">
                                                <td class="t-Report-cell" align="center">
                                                    <input type="checkbox" name="record2" value="1"
                                                        class="largerCheckbox row-selector"
                                                        data-id="{{ $data->row_id }}">
                                                </td>
                                                <td class="t-Report-cell">
                                                    <select name="semester_id[]" class="form-control-modern">
                                                        @foreach ($std_semester_list as $item)
                                                            <option value="{{ $item->semester_id }}"
                                                                @if ($data->semester_id == $item->semester_id) selected @endif>
                                                                &nbsp;{{ $item->semester_name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <input type="hidden" name="cms_row_id[]"
                                                        value="{{ isset($data->row_id) ? $data->row_id : '' }}">
                                                </td>
                                                <td class="t-Report-cell">
                                                    <input type="text" name="installment_no[]" maxlength="2000"
                                                        value="{{ $data->installment_no }}" class="form-control-modern"
                                                        style="text-align:center;" autocomplete="off">
                                                </td>
                                                <td class="t-Report-cell">
                                                    @php
                                                        $detail_account_list = DB::select("select detail_account_title,detail_account_id
                                                        from detail_chart_of_accounts
                                                        where detail_account_id in (Select detail_account_id from accounts_accessible_in_fee)
                                                        order by detail_account_title");
                                                        $detail_account_list = fetchLowercaseResults(
                                                            $detail_account_list,
                                                        );

                                                    @endphp
                                                    <select name="detail_account_id[]" class="form-control-modern">
                                                        @foreach ($detail_account_list as $item)
                                                            <option value="{{ $item->detail_account_id }}"
                                                                @if ($item->detail_account_id == $data->detail_account_id) selected @endif>
                                                                &nbsp;{{ $item->detail_account_title }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </td>
                                                <td class="t-Report-cell">
                                                    <input type="date" name="month[]" class="form-control-modern"
                                                        value="{{ date('Y-m-d', strtotime($data->month)) }}">
                                                </td>
                                                <td class="t-Report-cell">
                                                    <input type="text" name="amount[]" maxlength="2000"
                                                        value="{{ $data->amount }}"
                                                        class="form-control-modern editpkgamount"
                                                        style="text-align:right;" autocomplete="off">

                                                    <input type="hidden" name="entry_date[]"
                                                        value="{{ $data->entry_date }}">
                                                    <input type="hidden" name="entry_user[]"
                                                        value="{{ $data->entry_user }}">
                                                </td>
                                                @php
                                                    $editpkgtotal += $data->amount;
                                                @endphp
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center"
                                                    style="padding: 20px; color: var(--gray);">
                                                    No fee package records found
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </form>

                        <div class="action-buttons-modern">
                            <button class="btn-outline-modern" type="button" data-dismiss="modal">
                                <i class="material-icons-round">close</i>
                                Exit
                            </button>
                            <button class="btn-danger-modern delete-rowfeepkg" type="button">
                                <i class="material-icons-round">delete</i>
                                Delete
                            </button>
                            <button class="btn-modern" type="button" id="editpkgmodalsumbitbtn">
                                <i class="material-icons-round">save</i>
                                Apply Changes
                            </button>
                            <button class="btn-modern add-rowfeepkg" type="button">
                                <i class="material-icons-round">add</i>
                                Add Row
                            </button>
                            <a href="{{ url('studentcenter/accounts/fee/refresh/from/batch' . '/' . encrypt($student_id)) }}"
                                class="btn-modern">
                                <i class="material-icons-round">refresh</i>
                                Refresh From Batch
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

@endsection

@section('script')
    <!-- External Script Libraries -->
    <script src="{{ asset('public/assets/node_modules/wizard/jquery.steps.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/wizard/jquery.validate.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/sweetalert2/dist/sweetalert2.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/dropify/dist/js/dropify.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/inputmask/dist/min/jquery.inputmask.bundle.min.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>


    <script>
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true
        });

        // Tab functionality
        function openTab(evt, tabName) {
            var i, tabcontent, tablinks;

            // Hide all tab content
            tabcontent = document.getElementsByClassName("tab-pane");
            for (i = 0; i < tabcontent.length; i++) {
                tabcontent[i].classList.remove("active");
            }

            // Remove active class from all tab buttons
            tablinks = document.getElementsByClassName("tab-button");
            for (i = 0; i < tablinks.length; i++) {
                tablinks[i].classList.remove("active");
            }

            // Show the specific tab content and add active class to the button
            document.getElementById(tabName).classList.add("active");
            evt.currentTarget.classList.add("active");
        }

        // Show current balance tab by default
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('curr_balance_tab').classList.add('active');

            // Add animation to table rows
            const tableRows = document.querySelectorAll('.table-modern tbody tr');
            tableRows.forEach((row, index) => {
                row.style.animationDelay = `${index * 0.05}s`;
            });
        });
    </script>

    @if (isset($show_all_view))
        @if ($show_all_view == true)
            <script>
                $('.t-Body-title').show();
                $('.profiledata').show();
            </script>
        @endif
    @endif

    <script>
        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });


            // Basic
            $('.dropify').dropify();

            //Disable previous days
            var dtToday = new Date();
            var month = dtToday.getMonth() + 1;
            var day = dtToday.getDate();
            var year = dtToday.getFullYear();
            if (month < 10)
                month = '0' + month.toString();
            if (day < 10)
                day = '0' + day.toString();

            var maxDate = year + '-' + month + '-' + day;

            //alert(maxDate);
            $('#startDate').attr('min', maxDate);
            $('#endDate').attr('min', maxDate);
        });

        var form = $(".validation-wizard").show();

        $(".validation-wizard").steps({
            headerTag: "h6",
            bodyTag: "section",
            transitionEffect: "fade",
            titleTemplate: '<span class="step">#index#</span> #title#',
            labels: {
                finish: "Submit"
            },

            onStepChanging: function(event, currentIndex, newIndex) {
                return currentIndex > newIndex || !(3 === newIndex && Number($("#age-2").val()) < 18) && (
                    currentIndex < newIndex && (form.find(".body:eq(" + newIndex + ") label.error")
                        .remove(), form.find(".body:eq(" + newIndex + ") .error").removeClass("error")),
                    form
                    .validate().settings.ignore = ":disabled,:hidden", form.valid())
            },

            onFinishing: function(event, currentIndex) {
                return form.validate().settings.ignore = ":disabled", form.valid()
            },

            onFinished: function(event, currentIndex) {
                //Swal.fire("Form Submitted!", "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed lorem erat eleifend ex semper, lobortis purus sed.");
                $("#empForm").submit();
            }
        }), $(".validation-wizard").validate({
            ignore: "input[type=hidden]",
            errorClass: "text-danger",
            successClass: "text-success",
            highlight: function(element, errorClass) {
                $(element).removeClass(errorClass)
            },

            unhighlight: function(element, errorClass) {
                $(element).removeClass(errorClass)
            },

            errorPlacement: function(error, element) {
                error.insertAfter(element)
            },
            rules: {
                email: {
                    email: !0
                }
            }
        })

        $("#searchBtn").click(function() {
            var searchInput = $("#search").val();
            if (searchInput.length > 2) {
                $("#searchEmpForm").submit();
            } else {
                $("#searchError").html('Type minimum 3 characters.');
            }
        });
    </script>

    <script>
        $(document).ready(function() {

            $(".add-row").click(function() {
                var student_id = $('.get_search_std_id').val();
                $.ajax({
                    url: "{{ route('append-row-forextrafeepkg') }}",
                    type: "POST",
                    data: {
                        student_id: student_id,
                    },
                    success: function(data) {
                        let tbody = $(".tablestudentextrahostelfee tbody");
                        tbody.find("tr:not(:last)").remove(); // remove all except last row
                        tbody.find("tr:last").before(data.extrafee_append_row);

                    }
                })
            });

            // Find and remove selected table rows
            $(".delete-row").click(function() {
                // Trial
                var allVals = [];
                $(".tablestudentextrahostelfee tbody").find('input[name="record"]').each(function() {
                    if ($(this).is(":checked")) {
                        allVals.push($(this).attr('data-id'));
                    }
                });

                if (allVals.length <= 0) {
                    alert("Please select row.");
                } else {
                    var check = confirm("Are you sure you want to delete this row?");
                    if (check == true) {

                        var join_selected_values = allVals.join(",");
                        var student_id = $('#search_student').val();
                        $.ajax({
                            url: $(this).data('url'),
                            type: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            data: {
                                'ids': join_selected_values,
                                'student_id': student_id
                            },
                            success: function(data) {
                                if (data['success']) {
                                    $(".tablestudentextrahostelfee tbody").find(
                                        'input[name="record"]').each(function() {
                                        if ($(this).is(":checked")) {
                                            $(this).parents("tr").remove();
                                        }
                                    });
                                    var url =
                                        "{{ url('/studentcenter/accounts/fee') }}?search_student={{ $student_id }}&submitbtn=submitbtn&extra_fee_pkg_tab=1";
                                    window.location.href = url;

                                } else if (data['error']) {
                                    alert(data['error']);
                                } else {
                                    alert('Whoops Something went wrong!!');
                                }
                            },
                            error: function(data) {
                                alert(data.responseText);
                            }
                        });

                        $.each(allVals, function(index, value) {
                            $('.tablestudentextrahostelfee tbody').filter("[data-row-id='" + value +
                                "']").remove();
                        });
                    }
                }
            });
        });

        $(':checkbox[name=selectAll]').click(function() {
            $(':checkbox[name=record]').prop('checked', this.checked);
        });

        //Student Fee Package Edit Package
        $(document).ready(function() {
            $("#extrafeepkgmodalsumbitbtn").click(function() {
                $("#extrafeepkgmodalsumbitform").submit();
            });
            $(".add-rowfeepkg").click(function() {
                last_serial = $('.tablefeepkg .editpkgtbody tr').last().attr('sno');
                var student_id = $('.get_search_std_id').val();
                selected_semester_id = $('.getsemesterfeeforeditpkg').val();
                if (selected_semester_id.length === 0) {
                    selected_semester_id = $('.tablefeepkg .editpkgtbody tr').last().attr(
                        'last_semester_id');
                }
                $.ajax({
                    url: "{{ route('append-row-foreditpkg') }}",
                    type: "POST",
                    data: {
                        selected_semester_id: selected_semester_id,
                        student_id: student_id,
                        last_serial: last_serial,
                    },
                    success: function(data) {
                        $('.tablefeepkg .editpkgtbody').append(data.editpkg_append_row);
                    }
                })
            });

        $(".delete-rowfeepkg").click(function() {

    var allVals = [];
    $(".tablefeepkg .editpkgtbody")
        .find('input[name="record2"]').each(function() {
            if ($(this).is(":checked")) {
                allVals.push($(this).attr('data-id'));
            }
        });

    if (allVals.length <= 0) {
        Swal.fire({
            icon: "warning",
            title: "Please select a row!",
            confirmButtonColor: "#3085d6"
        });
        return false;
    }

    Swal.fire({
        title: "Are you sure?",
        text: "You want to delete selected row(s)?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes, delete it",
        cancelButtonText: "Cancel",
        confirmButtonColor: "#d33",
        cancelButtonColor: "#3085d6"
    }).then((result) => {

        if (result.isConfirmed) {

            var join_selected_values = allVals.join(",");
            var student_id = $('#search_student').val();

            $.ajax({
                url: "{{ url('studentcenter/accounts/fee/fee-package/DeleteAll') }}",
                type: "DELETE",
                processData: true,   // ✅ REQUIRED FIX
                contentType: "application/x-www-form-urlencoded; charset=UTF-8", // ✅ REQUIRED FIX
                headers: {
                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content")
                },
                data: {
                    ids: join_selected_values,
                    student_id: student_id
                },

                success: function(data) {

                    if (data.success) {

                        // Remove rows instantly (no reload)
                        $(".tablefeepkg .editpkgtbody").find('input[name="record2"]').each(function() {
                            if ($(this).is(":checked")) {
                                $(this).parents("tr").remove();
                            }
                        });

                        Swal.fire({
                            icon: "success",
                            title: "Deleted!",
                            text: "Record deleted successfully.",
                            confirmButtonColor: "#3085d6"
                        });

                    } else {
                        Swal.fire({
                            icon: "error",
                            title: "Error!",
                            text: data.error ?? "Something went wrong",
                            confirmButtonColor: "#3085d6"
                        });
                    }
                },

                error: function(data) {
                    Swal.fire({
                        icon: "error",
                        title: "Error!",
                        text: data.responseText,
                        confirmButtonColor: "#3085d6"
                    });
                }
            });
        }
    });

});


        });

        $(document).ready(function() {
            // When the "select all" checkbox is clicked
            $('#selectAllfeepkg').change(function() {
                // Set all checkboxes with the class "row-selector" to match the state of the "select all" checkbox
                $('.row-selector').prop('checked', $(this).prop('checked'));
            });
        });
    </script>

    <script>
        $('#curr_balance_tab').show();

        function openCity(evt, cityName) {
            var i, tabcontent, tablinks;
            tabcontent = document.getElementsByClassName("tabcontent");
            for (i = 0; i < tabcontent.length; i++) {
                tabcontent[i].style.display = "none";
            }

            tablinks = document.getElementsByClassName("tablinks");
            for (i = 0; i < tablinks.length; i++) {
                tablinks[i].className = tablinks[i].className.replace(" active2", "");
                tablinks[i].className = tablinks[i].className.replace(" active", "");
            }

            document.getElementById(cityName).style.display = "block";
            evt.currentTarget.className += " active";
        }
    </script>

    {{-- Edit Package START  --}}
    <script type="text/javascript">
        $("#editpkgmodalsumbitbtn").click(function() {
            $("#editpkgmodalsumbitform").submit();
        });

        // Get Semester Fee By Semester id Modal
        $('.getsemesterfeeforeditpkg').on('change', function(e) {
            var semester_id = $(this).val();
            var student_id = $('.get_search_std_id').val();
            // $('.semesteridvalshow').val(semester_id);
            // alert(status);
            $.ajax({
                url: "{{ route('get-semester-fee-by-semesterid-foreditpkg') }}",
                type: "POST",
                data: {
                    semester_id: semester_id,
                    student_id: student_id,
                },
                success: function(data) {
                    $('.tableeditpkg .editpkgtbody').empty();
                    //                     if (data.semesterfee_list == 0) {} else {
                    $('.tableeditpkg .editpkgtbody').html(data.semesterfee_list);
                    $('.editpkgtotal').text(data.total);
                    // $('.tableeditpkg tbody').empty();
                    // $('.tableeditpkg tbody').append(data.semesterfee_list);


                }
            })
        });
    </script>
    {{-- Edit Package END  --}}

    @if (isset($_GET['fee_package_tab']))
        <script>
            $(document).ready(function() {

                $('.tablinks').removeClass('active2');
                $('.feepackage_tab_class').addClass('active');
                $('#fee_pkg_tab').css("display", "block");
                $('#curr_balance_tab').css("display", "none");

            });
        </script>
    @endif

    @if (isset($_GET['extra_fee_pkg_tab']))
        <script>
            $(document).ready(function() {

                $('.tablinks').removeClass('active2');
                $('.extrafeepackage_tab_class').addClass('active');
                $('#extra_fee_pkg_tab').css("display", "block");
                $('#curr_balance_tab').css("display", "none");

            });
        </script>
    @endif

    <script>
        $(document).on("keydown keyup", ".extra_fee_pkg_dr_onchange", function() {
            calculateSum_dr_forextrafeepkg();
        });

        function calculateSum_dr_forextrafeepkg() {
            var sum = 0;
            //iterate through each textboxes and add the values
            $(".extra_fee_pkg_dr_onchange").each(function() {
                //add only if the value is number
                if (!isNaN(this.value) && this.value.length != 0) {
                    sum += parseFloat(this.value);
                    $(this).css("background-color", "#FEFFB0");
                } else if (this.value.length != 0) {
                    $(this).css("background-color", "red");
                }
            });

            $(".extra_fee_pkg_total_dr_onchange").text(sum);
        }

        $(document).on("keydown keyup", ".extra_fee_pkg_cr_onchange", function() {
            calculateSum_cr_forextrafeepkg();
        });

        function calculateSum_cr_forextrafeepkg() {
            var sum = 0;
            //iterate through each textboxes and add the values
            $(".extra_fee_pkg_cr_onchange").each(function() {
                //add only if the value is number
                if (!isNaN(this.value) && this.value.length != 0) {
                    sum += parseFloat(this.value);
                    $(this).css("background-color", "#FEFFB0");
                } else if (this.value.length != 0) {
                    $(this).css("background-color", "red");
                }
            });

            $(".extra_fee_pkg_total_cr_onchange").text(sum);
        }

        $(document).on("keydown keyup", ".editpkgamount", function() {
            calculateSum_editpkgamount();
        });

        function calculateSum_editpkgamount() {
            var sum = 0;
            //iterate through each textboxes and add the values
            $(".editpkgamount").each(function() {
                //add only if the value is number
                if (!isNaN(this.value) && this.value.length != 0) {
                    sum += parseFloat(this.value);
                    $(this).css("background-color", "#FEFFB0");
                } else if (this.value.length != 0) {
                    $(this).css("background-color", "red");
                }
            });
            $(".editpkgtotal").text(sum);
        }
    </script>
@endsection
