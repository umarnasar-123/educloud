@extends('layout.main')
@section('title', 'New Student Enrollment')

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

        .actions.clearfix {
            display: none !important;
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

        /* Wizard Steps - Modern Design */
        .wizard-modern {
            background: white;
            border-radius: 16px;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            margin-bottom: 30px;
            transition: var(--transition);
            transform: translateY(0);
        }

        .wizard-modern:hover {
            box-shadow: var(--shadow-xl);
            transform: translateY(-2px);
        }

        .wizard-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 20px 25px;
            position: relative;
            overflow: hidden;
        }

        .wizard-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, transparent 30%, rgba(255, 255, 255, 0.1) 50%, transparent 70%);
            transform: translateX(-100%);
            transition: transform 0.6s ease;
        }

        .wizard-modern:hover .wizard-header::before {
            transform: translateX(100%);
        }

        .wizard-steps {
            display: flex;
            justify-content: space-between;
            padding: 30px;
            background: #f8f9fa;
            border-bottom: 1px solid #e9ecef;
            position: relative;
        }

        .step-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            flex: 1;
            position: relative;
            cursor: pointer;
            transition: var(--transition);
        }

        .step-item:hover {
            transform: translateY(-5px);
        }

        .step-number {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: white;
            border: 3px solid #e9ecef;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            color: var(--gray);
            margin-bottom: 10px;
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            z-index: 2;
            position: relative;
            overflow: hidden;
        }

        .step-number::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
            transition: left 0.6s ease;
        }

        .step-item:hover .step-number::before {
            left: 100%;
        }

        .step-item.active .step-number {
            background: var(--primary);
            border-color: var(--primary);
            color: white;
            transform: scale(1.15);
            box-shadow: 0 6px 20px rgba(67, 97, 238, 0.4);
        }

        .step-item.done .step-number {
            background: var(--success);
            border-color: var(--success);
            color: white;
            transform: scale(1.1);
        }

        .step-label {
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--gray);
            text-align: center;
            transition: all 0.3s ease;
            padding: 4px 8px;
            border-radius: 6px;
        }

        .step-item.active .step-label {
            color: var(--primary);
            font-weight: 600;
            background: rgba(67, 97, 238, 0.1);
            transform: scale(1.05);
        }

        .step-item.done .step-label {
            color: var(--success);
            background: rgba(76, 201, 240, 0.1);
        }

        .step-connector {
            position: absolute;
            top: 25px;
            left: 50%;
            right: -50%;
            height: 3px;
            background: #e9ecef;
            z-index: 1;
            transition: all 0.4s ease;
        }

        .step-item.done .step-connector {
            background: var(--success);
            box-shadow: 0 2px 8px rgba(76, 201, 240, 0.3);
        }

        /* Form Sections */
        .form-section {
            padding: 30px;
            animation: fadeInUp 0.6s ease-out;
            display: none;
        }

        .form-section.active {
            display: block;
            animation: fadeInUp 0.6s ease-out;
        }

        .section-title {
            font-size: 1.3rem;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f2ff;
            display: flex;
            align-items: center;
            gap: 10px;
            position: relative;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 60px;
            height: 2px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
            border-radius: 2px;
        }

        .section-title i {
            color: var(--primary);
            font-size: 1.5rem;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }

        .form-group-modern {
            margin-bottom: 20px;
            position: relative;
            animation: slideInUp 0.5s ease-out;
        }

        .form-label-modern {
            font-weight: 500;
            color: var(--dark);
            margin-bottom: 8px;
            display: block;
            font-size: 0.9rem;
            transition: var(--transition);
        }

        .form-group-modern:focus-within .form-label-modern {
            color: var(--primary);
            transform: translateX(5px);
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            justify-content: flex-end;
            gap: 15px;
            padding: 20px 30px;
            background: #f8f9fa;
            border-top: 1px solid #e9ecef;
            position: relative;
            overflow: hidden;
        }

        .action-buttons::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, var(--primary), var(--accent), var(--success));
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.6s ease;
        }

        .wizard-modern:hover .action-buttons::before {
            transform: scaleX(1);
        }

        .btn-outline-modern {
            background: transparent;
            border: 2px solid var(--gray);
            color: var(--gray);
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            display: flex;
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

        /* Error and Success Messages */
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

        .animate-pulse {
            animation: pulse 2s infinite;
        }

        /* Form Validation Styles */
        .error-message {
            color: var(--danger);
            font-size: 0.8rem;
            margin-top: 5px;
            display: flex;
            align-items: center;
            gap: 5px;
            animation: shake 0.3s ease-in-out;
        }

        .error-message i {
            font-size: 0.8rem;
        }

        .form-control-modern.error {
            border-color: var(--danger);
            background: rgba(239, 35, 60, 0.05);
            animation: shake 0.3s ease-in-out;
        }

        .form-control-modern.valid {
            border-color: var(--success);
            background: rgba(76, 201, 240, 0.05);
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

        /* Responsive Design */
        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .wizard-steps {
                flex-direction: column;
                gap: 20px;
            }

            .step-item {
                flex-direction: row;
                gap: 15px;
                justify-content: flex-start;
            }

            .step-connector {
                display: none;
            }

            .header-content {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .action-buttons {
                flex-direction: column;
            }
        }

        /* Staggered Animations */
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

        /* Custom Select Styles */
        .custom-select {
            appearance: none;
            background-image: url("data:image/svg+xml;charset=US-ASCII,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 4 5'><path fill='%236c757d' d='M2 0L0 2h4zm0 5L0 3h4z'/></svg>");
            background-repeat: no-repeat;
            background-position: right 0.75rem center;
            background-size: 16px 12px;
        }
    </style>

    <div class="container-fluid py-4">
        <!-- Modern Header Section -->
        <div class="modern-header" data-aos="fade-down">
            <div class="header-content">
                <div class="page-title-section">
                    <h4>New Student Enrollment</h4>
                    <p class="page-subtitle">Complete the enrollment process for new students</p>
                </div>
                <div class="breadcrumb-section">
                    <nav class="modern-breadcrumb">
                        <a href="{{ route('dashboard') }}" class="breadcrumb-item">
                            <i class="material-icons-round">home</i>
                            <span>Home</span>
                        </a>
                        <span class="breadcrumb-separator">/</span>
                        <span class="breadcrumb-item active">New Student Enrollment</span>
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
                        <h3 class="card-title-modern">Student Information</h3>
                        <p class="card-subtitle-modern">Search inquiry and select program details</p>
                    </div>
                </div>
            </div>

            <div class="card-body-modern">
                <div class="row align-items-end stagger-animation">
                    <div class="col-md-3">
                        <div class="form-group-modern">
                            <label class="form-label-modern">Search Inquiry ID</label>
                            <form action="{{ url('studentcenter/profile/create') }}" method="GET">
                                <input type="text" class="form-control-modern inquiry_id_check keyupupperinput"
                                    id="search" name="search" required
                                    value="{{ isset($search_iquiry_id) ? $search_iquiry_id : '' }}"
                                    placeholder="Enter Inquiry ID">
                            </form>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group-modern">
                            <label class="form-label-modern">Year <span class="requiredstarcolor">*</span></label>
                            <input type="text" class="form-control-modern required year_check keyupupperinput"
                                id="year" name="year" value="{{ date('Y') }}">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group-modern">
                            <label class="form-label-modern">Student ID</label>
                            <input type="text" class="form-control-modern std_id_check" disabled
                                placeholder="Auto-generated">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group-modern">
                            <label class="form-label-modern">Status</label>
                            <div class="viewonlystyle" style="color: var(--success); font-weight: 600;">
                                Active
                            </div>
                        </div>
                    </div>

                    @if (isset($_GET['search']) && $_GET['search'])
                        @php
                            $emp_id = Auth::user()->emp_id;
                            $projects_list = DB::select('select project,project_id from projects order by project_id');
                            $inquiry_data = DB::table('admission_inquiry')
                                ->where('inquiry_id', $_GET['search'])
                                ->first();
                        @endphp
                    @else
                        @php
                            $emp_id = Auth::user()->emp_id;
                            $projects_list = DB::select('select project,project_id from projects order by project_id');
                        @endphp
                    @endif

                    <div class="col-md-3">
                        <div class="form-group-modern">
                            <label class="form-label-modern">Project</label>
                            <select class="form-control-modern project_check onchangeupperinput getprogrambyprojectid"
                                id="search" name="search">
                                <option value="">Select Project</option>
                                @foreach ($projects_list as $item)
                                    <option value="{{ $item->project_id }}">{{ $item->project }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group-modern">
                            <label class="form-label-modern">Program</label>
                            <select class="form-control-modern program_check onchangeupperinput getsemesterclassbyprogramid"
                                id="search2" name="search2">
                                <option value="" selected>Select Program</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group-modern">
                            <label class="form-label-modern">Semester/Class</label>
                            <select
                                class="form-control-modern semester_class_check onchangeupperinput getclasscodebysemesterclassid"
                                id="search3" name="search">
                                <option value="" selected>Select Semester</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group-modern">
                            <label class="form-label-modern">Class Code <span class="requiredstarcolor">*</span></label>
                            <select class="form-control-modern required class_code_check onchangeupperinput showclasscodes"
                                id="search4" name="search">
                                <option value="" selected>Select Class Code</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Wizard Form -->
        <div class="wizard-modern" data-aos="fade-up">
            <div class="wizard-header">
                <div class="card-header-content">
                    <div class="card-header-icon">
                        <i class="material-icons-round">school</i>
                    </div>
                    <div>
                        <h3 class="card-title-modern">Student Enrollment Wizard</h3>
                        <p class="card-subtitle-modern">Complete all steps to enroll new student</p>
                    </div>
                </div>
            </div>

            <!-- Wizard Steps Navigation -->
            <div class="wizard-steps">
                <div class="step-item active" data-step="1">
                    <div class="step-number">1</div>
                    <div class="step-label">General Info</div>
                    <div class="step-connector"></div>
                </div>
                <div class="step-item" data-step="2">
                    <div class="step-number">2</div>
                    <div class="step-label">Other Info</div>
                    <div class="step-connector"></div>
                </div>
                <div class="step-item" data-step="3">
                    <div class="step-number">3</div>
                    <div class="step-label">Guardian Info</div>
                    <div class="step-connector"></div>
                </div>
                <div class="step-item" data-step="4">
                    <div class="step-number">4</div>
                    <div class="step-label">Admission Status</div>
                    <div class="step-connector"></div>
                </div>
                <div class="step-item" data-step="5">
                    <div class="step-number">5</div>
                    <div class="step-label">Academic Detail</div>
                    <div class="step-connector"></div>
                </div>
                <div class="step-item" data-step="6">
                    <div class="step-number">6</div>
                    <div class="step-label">Student Fee Package</div>
                    <div class="step-connector"></div>
                </div>
                <div class="step-item" data-step="7">
                    <div class="step-number">7</div>
                    <div class="step-label">Today Enrolled Students</div>
                    {{-- <div class="step-connector"></div> --}}
                </div>
            </div>

            <form action="{{ route('profile-store') }}" id="empForm" class="validation-wizard wizard-circle"
                method="post" enctype="multipart/form-data">
                @csrf

                <!-- Step 1: General Information -->
                <div class="form-section active" id="step-1">
                    <h4 class="section-title">
                        <i class="material-icons-round">person</i>
                        General Information
                    </h4>
                    <div class="row stagger-animation">
                        <div class="col-md-6">
                            <div class="form-group-modern">
                                <label for="student_name" class="form-label-modern">Student Name <span
                                        class="requiredstarcolor">*</span></label>
                                <input type="text" class="form-control-modern required check_validation_upper_inputs"
                                    id="student_name" name="student_name"
                                    value="{{ isset($data->student_name) ? $data->student_name : '' }}"
                                    placeholder="Enter student full name">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group-modern">
                                <label for="father_name" class="form-label-modern">Father Name <span
                                        class="requiredstarcolor">*</span></label>
                                <input type="text" class="form-control-modern required check_validation_upper_inputs"
                                    id="father_name" name="father_name"
                                    value="{{ isset($data->father_name) ? $data->father_name : '' }}"
                                    placeholder="Enter father's name">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group-modern">
                                <label for="admission_date" class="form-label-modern">Admission Date <span
                                        class="requiredstarcolor">*</span></label>
                                <input type="date" class="form-control-modern required check_validation_upper_inputs"
                                    id="admission_date" name="admission_date" value="{{ date('Y-m-d') }}">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group-modern">
                                <label for="dob" class="form-label-modern">Date of Birth</label>
                                <input type="date" class="form-control-modern check_validation_upper_inputs"
                                    id="dob" name="dob"
                                    value="{{ isset($data->dob) ? date('Y-m-d', strtotime($data->dob)) : '' }}">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group-modern">
                                <label for="gender" class="form-label-modern">Gender <span
                                        class="requiredstarcolor">*</span></label>
                                <select name="gender" id="gender"
                                    class="form-control-modern required check_validation_upper_inputs">
                                    <option value="">Select Gender</option>
                                    <option value="Male" @if (isset($data->gender) && $data->gender == 'Male') selected @endif>Male</option>
                                    <option value="Female" @if (isset($data->gender) && $data->gender == 'Female') selected @endif>Female
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group-modern">
                                <label for="reg_no" class="form-label-modern">Enrollment No</label>
                                <input type="text" class="form-control-modern check_validation_upper_inputs"
                                    id="reg_no" name="reg_no" placeholder="Auto-generated">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group-modern">
                                <label for="gr_no" class="form-label-modern">GR No</label>
                                <input type="text" class="form-control-modern check_validation_upper_inputs"
                                    id="gr_no" name="gr_no" placeholder="Enter GR number">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group-modern">
                                <label for="student_passport_no" class="form-label-modern">Student Passport No</label>
                                <input type="text" class="form-control-modern check_validation_upper_inputs"
                                    id="student_passport_no" name="student_passport_no" placeholder="Passport number">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group-modern">
                                <label for="office_phone_no" class="form-label-modern">Office Phone No</label>
                                <input type="text" class="form-control-modern check_validation_upper_inputs"
                                    id="office_phone_no" name="office_phone_no" placeholder="Office phone">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group-modern">
                                <label for="house_phone_no" class="form-label-modern">House Phone No</label>
                                <input type="text" class="form-control-modern check_validation_upper_inputs"
                                    id="house_phone_no" name="house_phone_no"
                                    value="{{ isset($data->house_phone_no) ? $data->house_phone_no : '' }}"
                                    placeholder="House phone">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group-modern">
                                <label for="fax_no" class="form-label-modern">Fax No</label>
                                <input type="text" class="form-control-modern check_validation_upper_inputs"
                                    id="fax_no" name="fax_no" placeholder="Fax number">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group-modern">
                                <label for="student_cell_no" class="form-label-modern">Student Cell No <span
                                        class="requiredstarcolor">*</span></label>
                                <input type="text" class="form-control-modern required check_validation_upper_inputs"
                                    id="student_cell_no" name="student_cell_no"
                                    value="{{ isset($data->student_cell_no) ? $data->student_cell_no : '' }}"
                                    placeholder="03XX-XXXXXXX">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group-modern">
                                <label for="student_nic" class="form-label-modern">Student NIC</label>
                                <input type="text" class="form-control-modern check_validation_upper_inputs"
                                    id="student_nic" name="student_nic" maxlength="16"
                                    value="{{ isset($data->student_nic) ? $data->student_nic : '' }}"
                                    placeholder="XXXXX-XXXXXXX-X">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group-modern">
                                <label for="student_email" class="form-label-modern">Student Email</label>
                                <input type="email" class="form-control-modern check_validation_upper_inputs"
                                    id="student_email" name="student_email"
                                    value="{{ isset($data->student_email) ? $data->student_email : '' }}"
                                    placeholder="student@email.com">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group-modern">
                                <label for="father_cell_no" class="form-label-modern">Father Cell No</label>
                                <input type="text" class="form-control-modern check_validation_upper_inputs"
                                    id="father_cell_no" name="father_cell_no"
                                    value="{{ isset($data->father_cell_no) ? $data->father_cell_no : '' }}"
                                    placeholder="03XX-XXXXXXX">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group-modern">
                                <label for="father_nic" class="form-label-modern">Father NIC</label>
                                <input type="text" class="form-control-modern check_validation_upper_inputs"
                                    id="father_nic" name="father_nic" maxlength="16"
                                    value="{{ isset($data->father_nic) ? $data->father_nic : '' }}"
                                    placeholder="XXXXX-XXXXXXX-X">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group-modern">
                                <label for="father_email" class="form-label-modern">Father Email</label>
                                <input type="email" class="form-control-modern check_validation_upper_inputs"
                                    id="father_email" name="father_email"
                                    value="{{ isset($data->father_email) ? $data->father_email : '' }}"
                                    placeholder="father@email.com">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group-modern">
                                <label for="permanent_address" class="form-label-modern">Permanent Address <span
                                        class="requiredstarcolor">*</span></label>
                                <input type="text" class="form-control-modern check_validation_upper_inputs required"
                                    id="permanent_address" name="permanent_address"
                                    value="{{ isset($data->permanent_address) ? $data->permanent_address : '' }}"
                                    placeholder="Complete permanent address">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group-modern">
                                <label for="current_address" class="form-label-modern">Current Address</label>
                                <input type="text" class="form-control-modern check_validation_upper_inputs"
                                    id="current_address" name="current_address"
                                    value="{{ isset($data->current_address) ? $data->current_address : '' }}"
                                    placeholder="Current residential address">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group-modern">
                                <label for="reference" class="form-label-modern">Reference</label>
                                <input type="text" class="form-control-modern check_validation_upper_inputs"
                                    id="reference" name="reference" placeholder="Reference information">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group-modern">
                                <label class="form-label-modern">Entry by</label>
                                @php
                                    $userprofile = session()->get('userinfo');
                                    $cur_userid = $userprofile->emp_id;
                                    $cur_username = $userprofile->emp_name;
                                @endphp
                                <div class="viewonlystyle" style="color: var(--primary); font-weight: 500;">
                                    {{ $cur_username }}
                                </div>
                                <input type="hidden" name="entry_user" value="{{ $cur_userid }}">
                                <input type="hidden" name="entry_date" value="{{ date('Y-m-d') }}">
                            </div>
                        </div>

                        <!-- Hidden Fields -->
                        <input type="hidden" id="inquiry_id_data_show" name="inquiry_id">
                        <input type="hidden" id="year_data_show" name="year" value="{{ date('Y') }}">
                        <input type="hidden" id="project_data_show" name="PROJECT_ID">
                        <input type="hidden" id="program_data_show" name="">
                        <input type="hidden" id="semester_class_data_show" name="">
                        <input type="hidden" id="class_code_data_show" name="class_code_id">
                        <input type="hidden" name="status" value="Active">
                    </div>
                </div>

                <!-- Step 2: Other Information -->
                <div class="form-section" id="step-2">
                    <h4 class="section-title">
                        <i class="material-icons-round">more_horiz</i>
                        Other Information
                    </h4>
                    <div class="row stagger-animation">
                        <div class="col-md-2">
                            <div class="form-group-modern">
                                <label for="religion" class="form-label-modern">Religion<span
                                        class="requiredstarcolor">*</span></label>
                                <select name="religion" id="religion" class="form-control-modern">
                                    <option value="Muslim" @if (isset($data->religion) && $data->religion == 'Muslim') selected @endif>Muslim
                                    </option>
                                    <option value="Christian" @if (isset($data->religion) && $data->religion == 'Christian') selected @endif>Christian
                                    </option>
                                    <option value="Hindu" @if (isset($data->religion) && $data->religion == 'Hindu') selected @endif>Hindu</option>
                                    <option value="Non Muslim" @if (isset($data->religion) && $data->religion == 'Non Muslim') selected @endif>Non Muslim
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group-modern">
                                <label for="disability" class="form-label-modern">Disability</label>
                                <select id="disability" name="disability" class="form-control-modern">
                                    <option value="No">No</option>
                                    <option value="Yes">Yes</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group-modern">
                                <label for="blood_group_id" class="form-label-modern">Blood Group</label>
                                <select name="blood_group_id" id="blood_group_id" class="form-control-modern">
                                    <option value="">Select Blood Group</option>
                                    <option value="1">A+</option>
                                    <option value="2">A-</option>
                                    <option value="3">O+</option>
                                    <option value="4">O-</option>
                                    <option value="5">B+</option>
                                    <option value="6">B-</option>
                                    <option value="7">AB+</option>
                                    <option value="8">AB-</option>
                                    <option value="9">N/A</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group-modern">
                                <label for="marital_status" class="form-label-modern">Marital Status</label>
                                <select class="form-control-modern" id="marital_status" name="marital_status">
                                    <option value="Single" selected>Single</option>
                                    <option value="Married">Married</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group-modern">
                                <label for="domicile_id" class="form-label-modern">Domicile</label>
                                <select class="form-control-modern" id="domicile_id" name="domicile_id">
                                    <option value="">Select Domicile</option>
                                    <!-- Domicile options will be populated dynamically -->
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group-modern">
                                <label for="zone_city_id" class="form-label-modern">Zone/City</label>
                                <select class="form-control-modern" id="zone_city_id" name="zone_city_id">
                                    <option value="">Select Zone/City</option>
                                    <!-- Zone/City options will be populated dynamically -->
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group-modern">
                                <label for="nationality" class="form-label-modern">Nationality</label>
                                @php
                                    $country_list = DB::table('nationality')->get();
                                @endphp
                                <select class="form-control-modern" id="nationality" name="nationality">
                                    <option value="Pakistani">Pakistani</option>
                                    @foreach ($country_list as $item)
                                        <option value="{{ $item->nationality }}">{{ $item->nationality }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group-modern">
                                <label for="specialization_id" class="form-label-modern">Specialization</label>
                                <select class="form-control-modern" id="specialization_id" name="specialization_id">
                                    <option value="">Select Specialization</option>
                                    <option value="5">Power Systems</option>
                                    <option value="4">Software Engineering</option>
                                    <option value="1">Marketing</option>
                                    <option value="2">Finance</option>
                                    <option value="3">HRM</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group-modern">
                                <label for="section" class="form-label-modern">Section</label>
                                <select class="form-control-modern" id="section" name="section">
                                    <option value="">Select Section</option>
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="C">C</option>
                                    <option value="D">D</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group-modern">
                                <label for="roll_no" class="form-label-modern">Roll No / Seat No</label>
                                <input type="text" name="roll_no" id="roll_no" class="form-control-modern"
                                    placeholder="Roll number">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group-modern">
                                <label for="father_occupation" class="form-label-modern">Father Occupation</label>
                                <input type="text" name="father_occupation" id="father_occupation"
                                    class="form-control-modern" placeholder="Father's occupation">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group-modern">
                                <label for="father_workplace" class="form-label-modern">Father Work Place</label>
                                <input type="text" name="father_workplace" id="father_workplace"
                                    class="form-control-modern" placeholder="Father's workplace">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Step 3: Guardian Information -->
                <div class="form-section" id="step-3">
                    <h4 class="section-title">
                        <i class="material-icons-round">family_restroom</i>
                        Guardian Information
                    </h4>
                    <div class="row stagger-animation">
                        <div class="col-md-3">
                            <div class="form-group-modern">
                                <label for="guardian_name" class="form-label-modern">Guardian Name</label>
                                <input type="text" name="guardian_name" id="guardian_name"
                                    class="form-control-modern" placeholder="Guardian full name">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group-modern">
                                <label for="relation_with_guardian" class="form-label-modern">Relation With
                                    Guardian</label>
                                <input type="text" name="relation_with_guardian" id="relation_with_guardian"
                                    class="form-control-modern" placeholder="Relationship with student">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group-modern">
                                <label for="guardian_cell_no" class="form-label-modern">Guardian Cell No</label>
                                <input type="text" class="form-control-modern" id="guardian_cell_no"
                                    name="guardian_cell_no" placeholder="03XX-XXXXXXX">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group-modern">
                                <label for="guardian_email" class="form-label-modern">Guardian Email</label>
                                <input type="email" class="form-control-modern" id="guardian_email"
                                    name="guardian_email" placeholder="guardian@email.com">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group-modern">
                                <label for="guardian_nic" class="form-label-modern">Guardian NIC</label>
                                <input type="text" class="form-control-modern" id="guardian_nic" name="guardian_nic"
                                    maxlength="16" placeholder="XXXXX-XXXXXXX-X">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Step 4: Admission Status -->
                <div class="form-section" id="step-4">
                    <h4 class="section-title">
                        <i class="material-icons-round">school</i>
                        Admission Status
                    </h4>
                    <div class="row stagger-animation">
                        <div class="col-md-2">
                            <div class="form-group-modern">
                                <label for="admission_type" class="form-label-modern">Admission Type</label>
                                <select class="form-control-modern" id="admission_type" name="admission_type">
                                    <option value="Merit" selected="selected">Merit</option>
                                    <option value="Self Finance">Self Finance</option>
                                    <option value="Sponsor">Sponsor</option>
                                    <option value="Donation">Donation</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group-modern">
                                <label for="admission_status" class="form-label-modern">Admission Status</label>
                                <select class="form-control-modern" id="admission_status" name="admission_status">
                                    <option value="Confirmed" selected="selected">Confirmed</option>
                                    <option value="Provisional">Provisional</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group-modern">
                                <label for="academic_status" class="form-label-modern">Academic Status</label>
                                <select class="form-control-modern" id="academic_status" name="academic_status">
                                    <option value="Regular" selected="selected">Regular</option>
                                    <option value="Repeater">Repeater</option>
                                    <option value="Hold">Hold</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group-modern">
                                <label for="country_status" class="form-label-modern">Country Status</label>
                                <select class="form-control-modern" id="country_status" name="country_status">
                                    <option value="Pakistan" selected="selected">Pakistan</option>
                                    <option value="Foreign">Foreign</option>
                                    <option value="Saudi">Saudi</option>
                                    <option value="Saudi-SF">Saudi-SF</option>
                                    <option value="Afghan">Afghan</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-1">
                            <div class="form-group-modern">
                                <label for="ledger_currency" class="form-label-modern">Currency</label>
                                <select class="form-control-modern" id="ledger_currency" name="ledger_currency">
                                    <option value="Rs" selected="selected">Rs</option>
                                    <option value="$">$</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group-modern">
                                <label for="entry_test_per" class="form-label-modern">Entry Test Percentage</label>
                                <input type="text" class="form-control-modern" id="entry_test_per"
                                    name="entry_test_per" placeholder="Test percentage">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group-modern">
                                <label for="entry_test_date" class="form-label-modern">Entry Test Date</label>
                                <input type="date" class="form-control-modern" id="entry_test_date"
                                    name="entry_test_date">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Step 5: Academic Detail -->
                <div class="form-section" id="step-5">
                    <h4 class="section-title">
                        <i class="material-icons-round">library_books</i>
                        Academic Details
                    </h4>
                    <div class="row stagger-animation">
                        <div class="col-md-12">
                            <div class="no-data-message" style="text-align: center; padding: 40px; color: var(--gray);">
                                <i class="material-icons-round" style="font-size: 64px; margin-bottom: 15px;">school</i>
                                <h4>Academic Details</h4>
                                <p>Academic details will be managed separately after enrollment</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Step 6: Student Fee Package -->
                <div class="form-section" id="step-6">
                    <h4 class="section-title">
                        <i class="material-icons-round">payments</i>
                        Student Fee Package
                    </h4>
                    <div class="row stagger-animation">
                        <div class="col-md-12">
                            <div class="no-data-message" style="text-align: center; padding: 40px; color: var(--gray);">
                                <i class="material-icons-round"
                                    style="font-size: 64px; margin-bottom: 15px;">receipt_long</i>
                                <h4>Fee Package Information</h4>
                                <p>Fee package will be assigned after student enrollment</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Step 7: Today Enrolled Students -->
                <div class="form-section" id="step-7">
                    <h4 class="section-title">
                        <i class="material-icons-round">groups</i>
                        Today's Enrolled Students
                    </h4>
                    <div class="row stagger-animation">
                        <div class="col-md-12">
                            @if (!$today_enroll_std->isEmpty())
                                <div class="table-responsive-modern">
                                    <table class="table-modern">
                                        <thead>
                                            <tr>
                                                <th>Student Id</th>
                                                <th>Student Name</th>
                                                <th>Father Name</th>
                                                <th>Class Code</th>
                                                <th>Program</th>
                                                <th>Project</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($today_enroll_std as $item)
                                                <tr class="academic-row">
                                                    <td>{{ $item->student_id }}</td>
                                                    <td><strong>{{ $item->student_name }}</strong></td>
                                                    <td>{{ $item->father_name }}</td>
                                                    <td>
                                                        {{-- @php
                                                            $get_std_program_project_class_code = DB::table(
                                                                'students_enrollment_report',
                                                            )
                                                                ->where('student_id', $item->student_id)
                                                                ->first();
                                                        @endphp --}}
                                                        {{ $item->class_code ?? 'N/A' }}
                                                    </td>
                                                    <td>{{ $item->program_short_name ?? 'N/A' }}
                                                    </td>
                                                    <td>{{ $item->project ?? 'N/A' }}</td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="6"
                                                        style="text-align: center; padding: 40px; color: var(--gray);">
                                                        No students enrolled today
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="no-data-message"
                                    style="text-align: center; padding: 40px; color: var(--gray);">
                                    <i class="material-icons-round"
                                        style="font-size: 64px; margin-bottom: 15px;">group</i>
                                    <h4>No Enrollments Today</h4>
                                    <p>You have not enrolled any students today</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="action-buttons">
                    <button type="button" class="btn-outline-modern" id="prev-btn">
                        <i class="material-icons-round">arrow_back</i>
                        Previous
                    </button>
                    <button type="button" class="btn-outline-modern" id="next-btn">
                        Next
                        <i class="material-icons-round">arrow_forward</i>
                    </button>
                    <button type="submit" class="btn-modern">
                        <i class="material-icons-round">save</i>
                        Complete Enrollment
                    </button>
                </div>
            </form>
        </div>
    </div>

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
        // Initialize when DOM is fully loaded
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize AOS
            AOS.init({
                duration: 800,
                easing: 'ease-in-out',
                once: true
            });

            // Enhanced form control interactions
            const formControls = document.querySelectorAll('.form-control-modern');
            formControls.forEach(control => {
                control.addEventListener('focus', function() {
                    this.parentElement.classList.add('focused');
                });

                control.addEventListener('blur', function() {
                    this.parentElement.classList.remove('focused');
                });
            });

            // Card hover effects
            const cards = document.querySelectorAll('.search-card, .wizard-modern');
            cards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-5px) scale(1.01)';
                });

                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0) scale(1)';
                });
            });

            // Enhanced form validation
            const form = document.getElementById('empForm');
            if (form) {
                form.addEventListener('submit', function(e) {
                    const requiredFields = form.querySelectorAll('[required]');
                    let isValid = true;

                    requiredFields.forEach(field => {
                        if (!field.value.trim()) {
                            isValid = false;
                            field.classList.add('error');

                            // Add shake animation for invalid fields
                            field.classList.add('animate__animated', 'animate__headShake');
                            setTimeout(() => {
                                field.classList.remove('animate__animated',
                                    'animate__headShake');
                            }, 1000);
                        } else {
                            field.classList.remove('error');
                            field.classList.add('valid');
                        }
                    });

                    if (!isValid) {
                        e.preventDefault();

                        // Show error message with animation
                        const errorDiv = document.createElement('div');
                        errorDiv.className = 'alert-danger';
                        errorDiv.innerHTML =
                            '<i class="material-icons-round" style="vertical-align: middle; margin-right: 8px;">error</i> Please fill in all required fields.';
                        errorDiv.style.animation = 'shake 0.5s ease-in-out';

                        form.prepend(errorDiv);
                        setTimeout(() => {
                            if (errorDiv.parentNode) {
                                errorDiv.remove();
                            }
                        }, 5000);
                    }
                });
            }

            // // Custom Wizard Navigation System
            // let currentStep = 1;
            // const totalSteps = 7;

            // /**
            //  * Show specific step in the wizard
            //  * @param {number} step - Step number to show (1-7)
            //  */
            // function showStep(step) {
            //     // Hide all form sections
            //     document.querySelectorAll('.form-section').forEach(section => {
            //         section.style.display = 'none';
            //         section.classList.remove('active');
            //     });

            //     // Show current step with smooth animation
            //     const currentSection = document.getElementById(`step-${step}`);
            //     if (currentSection) {
            //         currentSection.style.display = 'block';
            //         setTimeout(() => {
            //             currentSection.classList.add('active');
            //         }, 50);
            //     }

            //     // Update step indicators visual state
            //     document.querySelectorAll('.step-item').forEach((item, index) => {
            //         item.classList.remove('active', 'done');
            //         if (index + 1 < step) {
            //             item.classList.add('done');
            //         } else if (index + 1 === step) {
            //             item.classList.add('active');
            //         }
            //     });

            //     // Update navigation button visibility
            //     const prevBtn = document.getElementById('prev-btn');
            //     const nextBtn = document.getElementById('next-btn');

            //     if (prevBtn) prevBtn.style.display = step === 1 ? 'none' : 'flex';
            //     if (nextBtn) nextBtn.style.display = step === totalSteps ? 'none' : 'flex';
            // }

            // // Navigation event listeners
            // const nextBtn = document.getElementById('next-btn');
            // const prevBtn = document.getElementById('prev-btn');

            // if (nextBtn) {
            //     nextBtn.addEventListener('click', function() {
            //         if (currentStep < totalSteps) {
            //             currentStep++;
            //             showStep(currentStep);
            //         }
            //     });
            // }

            // if (prevBtn) {
            //     prevBtn.addEventListener('click', function() {
            //         if (currentStep > 1) {
            //             currentStep--;
            //             showStep(currentStep);
            //         }
            //     });
            // }

            // // Step click navigation
            // document.querySelectorAll('.step-item').forEach((item, index) => {
            //     item.addEventListener('click', function() {
            //         currentStep = index + 1;
            //         showStep(currentStep);
            //     });
            // });

            // // Initialize first step
            // showStep(1);


        });

        // jQuery Document Ready Function
        $(document).ready(function() {

            setTimeout(function() {
                $('.alert, .alert-success, .alert-danger, .alert-warning, .alert-info')
                    .slideUp(600, function() { // 600ms = smooth slide duration
                        $(this).remove();
                    });
            }, 20000);
            // Initialize wizard steps
            // $(".steps ul li:not(:first-child)").removeClass("disabled");
            // $(".steps ul li:not(:first-child)").addClass("done");

            // Initialize input masks
            $(".international-inputmask").inputmask("+9(999)999-9999");

            // Initialize dropify file inputs
            $('.dropify').dropify();

            // Date validation - disable previous days
            var dtToday = new Date();
            var month = dtToday.getMonth() + 1;
            var day = dtToday.getDate();
            var year = dtToday.getFullYear();

            if (month < 10) month = '0' + month.toString();
            if (day < 10) day = '0' + day.toString();

            var maxDate = year + '-' + month + '-' + day;
            $('#startDate').attr('min', maxDate);
            $('#endDate').attr('min', maxDate);

            // CSRF token setup for AJAX requests
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // Form validation and wizard initialization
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
                    return currentIndex > newIndex || !(3 === newIndex && Number($("#age-2").val()) <
                        18) && (
                        currentIndex < newIndex && (form.find(".body:eq(" + newIndex +
                                ") label.error")
                            .remove(), form.find(".body:eq(" + newIndex + ") .error").removeClass(
                                "error")),
                        form.validate().settings.ignore = ":disabled,:hidden", form.valid())
                },
                onFinishing: function(event, currentIndex) {
                    return form.validate().settings.ignore = ":disabled", form.valid()
                },
                onFinished: function(event, currentIndex) {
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
            });





            // AJAX functionality for dynamic dropdowns
            $('.getprogrambyprojectid').on('change', function(e) {
                var project_id = $(this).val();
                $.ajax({
                    url: "{{ route('get-program-by-projectid') }}",
                    type: "POST",
                    data: {
                        project_id: project_id
                    },
                    success: function(data) {
                        $('.getsemesterclassbyprogramid').empty().append(
                            '<option value="">Select Program</option>');
                        $('.getclasscodebysemesterclassid').empty().append(
                            '<option value="">Select Semester</option>');
                        $('.showclasscodes').empty().append(
                            '<option value="">Select Class Code</option>');

                        $.each(data.programs_list, function(index, programs) {
                            $('.getsemesterclassbyprogramid').append('<option value="' +
                                programs.program_id + '">' + programs
                                .program_short_name + '</option>');
                        });
                    },
                    error: function(xhr, status, error) {
                        console.error('Error loading programs:', error);
                    }
                });
            });

            // Get Semester Class By programid
            $('.getsemesterclassbyprogramid').on('change', function(e) {
                var program_id = $(this).val();
                var project_id = $('.getprogrambyprojectid').val();

                $.ajax({
                    url: "{{ route('get-semesterclass-by-programid') }}",
                    type: "POST",
                    data: {
                        project_id: project_id,
                        program_id: program_id
                    },
                    success: function(data) {
                        $('.getclasscodebysemesterclassid').empty().append(
                            '<option value="">Select Semester</option>');
                        $('.showclasscodes').empty().append(
                            '<option value="">Select Class Code</option>');

                        $.each(data.semesters_list, function(index, semesters) {
                            $('.getclasscodebysemesterclassid').append(
                                '<option value="' + semesters.semester_id + '">' +
                                semesters.semester_name + '</option>');
                        });
                    },
                    error: function(xhr, status, error) {
                        console.error('Error loading semesters:', error);
                    }
                });
            });

            // Get Class Code By SemesterClass
            $('.getclasscodebysemesterclassid').on('change', function(e) {
                var project_id = $('.getprogrambyprojectid').val();
                var program_id = $('.getsemesterclassbyprogramid').val();
                var semester_id = $(this).val();

                $.ajax({
                    url: "{{ route('get-classcode-by-semesterclass') }}",
                    type: "POST",
                    data: {
                        project_id: project_id,
                        program_id: program_id,
                        semester_id: semester_id
                    },
                    success: function(data) {
                        $('.showclasscodes').empty().append(
                            '<option value="">Select Class Code</option>');

                        $.each(data.classcodes_list, function(index, classcodes) {
                            $('.showclasscodes').append('<option value="' + classcodes
                                .class_code_id + '">' + classcodes.class_code +
                                '</option>');
                        });
                    },
                    error: function(xhr, status, error) {
                        console.error('Error loading class codes:', error);
                    }
                });
            });

            // Form validation for required fields
            $('.keyupupperinput, .onchangeupperinput').on('input change', function() {
                validateRequiredFields();
            });

            function validateRequiredFields() {

                const year = $('.year_check').val();
                const project = $('.project_check').val();
                const program = $('.program_check').val();
                const semester = $('.semester_class_check').val();
                const classCode = $('.class_code_check').val();
                const inquiry = $('.inquiry_id_check').val();

                const isValid = year && project && program && semester && classCode && inquiry;

                // if (isValid) {
                //     $('.check_validation_upper_inputs').prop('disabled', false);
                //     $('.actions ul li a').removeClass('buttondisabled');
                // } else {
                //     $('.check_validation_upper_inputs').prop('disabled', true);
                //     $('.actions ul li a').addClass('buttondisabled');
                // }
            }

            // Initialize validation on page load
            validateRequiredFields();


            let currentStep = 1;
            const totalSteps = $(".form-section").length;

            // Function to show a step
            function showStep(step) {
                $(".form-section").hide().removeClass("active");
                $("#step-" + step).fadeIn(300).addClass("active");

                // Toggle buttons
                $("#prev-btn").toggle(step > 1);
                $("#next-btn").toggle(step < totalSteps);

                // 🔥 Update the step indicator
                updateWizardSteps(step);
            }

            // === Highlight Active Step in the Wizard Header ===
            function updateWizardSteps(step) {
                $(".wizard-steps .step-item").removeClass("active done"); // Reset all

                $(".wizard-steps .step-item").each(function(index) {
                    let stepIndex = index + 1;
                    if (stepIndex < step) {
                        $(this).addClass("done"); // previous steps marked as done
                    } else if (stepIndex === step) {
                        $(this).addClass("active"); // current step active
                    }
                });
            }

            // Initialize first step
            showStep(currentStep);

            // Next button click
            $("#next-btn").click(function() {
                if (currentStep < totalSteps) {
                    currentStep++;
                    showStep(currentStep);
                }
            });

            // Previous button click
            $("#prev-btn").click(function() {
                if (currentStep > 1) {
                    currentStep--;
                    showStep(currentStep);
                }
            });
        });
    </script>

    <script>
        $('.class_code_check').change(function(e) {
            e.preventDefault();
            var class_code_data = $(this).val();
            $('#class_code_data_show').val(class_code_data);
        });

        $('.validation-wizard').on('click', 'a[href="#finish"]', function(event) {
            event.preventDefault(); // Prevent the default anchor behavior

            var inquiry_id_data = $('.inquiry_id_check').val();
            $('#inquiry_id_data_show').val(inquiry_id_data);

            var year_data = $('.year_check').val();
            $('#year_data_show').val(year_data);

            var project_data = $('.project_check').val();
            $('#project_data_show').val(project_data);

            var program_data = $('.program_check').val();
            $('#program_data_show').val(program_data);

            var semester_class_data = $('.semester_class_check').val();
            $('#semester_class_data_show').val(semester_class_data);

            var class_code_data = $('.class_code_check').val();
            $('#class_code_data_show').val(class_code_data);

            if (!$('.year_check').val() || !$('.program_check')
                .val() || !$('.project_check').val() || !$('.semester_class_check').val() || !$(
                    '.class_code_check').val() || !$(
                    '.inquiry_id_check').val()) {
                alert(
                    'Please provide the following required information: Student Project, Program, Semester/Class, and Class Code. We cannot proceed with your request until all required fields are provided. Thank you.'
                );
                return false;
            } else {
                var submitButton = $(this); // Save reference to the submit button
                submitButton.text('Processing...').addClass('disabled').css('pointer-events', 'none');
                $(this).closest('form').submit(); // Submit the form
            }

        });
    </script>

@endsection
