@extends('layout.main')
@section('title', 'Student I-Grade Course Registration')

@section('main')
    @php
        // Database queries with fetchLowercaseResults
        if (isset($student_id)) {
            $student_info = DB::table('students_enrollment_report')->where('student_id', $student_id)->first();
            $student_info = fetchLowercaseResults($student_info);
            
            if (isset($student_id)) {
                $student_picture = DB::table('students_pictures')->where('student_id', $student_id)->first();
                $student_picture = fetchLowercaseResults($student_picture);
            }
        }
    @endphp

    <!-- Import Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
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
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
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
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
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

        .btn-danger-modern {
            background: linear-gradient(135deg, var(--danger) 0%, #c53030 100%);
        }

        .btn-danger-modern:hover {
            background: linear-gradient(135deg, #c53030 0%, var(--danger) 100%);
            box-shadow: 0 8px 25px rgba(239, 35, 60, 0.3);
        }

        .btn-success-modern {
            background: linear-gradient(135deg, var(--success) 0%, #00a8cc 100%);
        }

        .btn-success-modern:hover {
            background: linear-gradient(135deg, #00a8cc 0%, var(--success) 100%);
            box-shadow: 0 8px 25px rgba(76, 201, 240, 0.3);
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
            font-weight: 500;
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
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.8rem;
            text-decoration: none;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .badge-info-modern {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(67, 97, 238, 0.3);
        }

        .badge-warning-modern {
            background: linear-gradient(135deg, var(--warning) 0%, #f9c74f 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(248, 150, 30, 0.3);
        }

        .badge-danger-modern {
            background: linear-gradient(135deg, var(--danger) 0%, #c53030 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(239, 35, 60, 0.3);
        }

        .badge-success-modern {
            background: linear-gradient(135deg, var(--success) 0%, #00a8cc 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(76, 201, 240, 0.3);
        }

        .badge-modern:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
        }

        /* Alert Messages */
        .nostdrecord {
            background: linear-gradient(135deg, var(--danger) 0%, #c53030 100%);
            color: white;
            padding: 20px;
            border-radius: 12px;
            margin: 20px 0;
            text-align: center;
            font-weight: 500;
            animation: shake 0.5s ease-in-out;
            box-shadow: 0 4px 15px rgba(239, 35, 60, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .alert-success-modern {
            background: linear-gradient(135deg, var(--success) 0%, #00a8cc 100%);
            color: white;
            padding: 20px;
            border-radius: 12px;
            margin: 20px 0;
            border: none;
            animation: bounceIn 0.6s ease-out;
            box-shadow: 0 4px 15px rgba(76, 201, 240, 0.3);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-danger-modern {
            background: linear-gradient(135deg, var(--danger) 0%, #c53030 100%);
            color: white;
            padding: 20px;
            border-radius: 12px;
            margin: 20px 0;
            border: none;
            animation: pulse 0.6s ease-out;
            box-shadow: 0 4px 15px rgba(239, 35, 60, 0.3);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Status Indicators */
        .status-indicator {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .status-open {
            background: linear-gradient(135deg, var(--success) 0%, #00a8cc 100%);
            color: white;
        }

        .status-closed {
            background: linear-gradient(135deg, var(--danger) 0%, #c53030 100%);
            color: white;
        }

        .status-soon {
            background: linear-gradient(135deg, var(--warning) 0%, #f9c74f 100%);
            color: white;
        }

        /* Course Type Badge */
        .course-type-badge {
            background: linear-gradient(135deg, #f5821e 0%, #ffa94d 100%);
            color: white;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 0.7rem;
            font-weight: 600;
            position: relative;
            display: inline-block;
            margin-bottom: 5px;
        }

        .course-type-badge::after {
            content: '';
            width: 0;
            height: 0;
            top: 0;
            position: absolute;
            right: 0;
            border-right: 8px solid white;
            border-top: 8px solid transparent;
            border-bottom: 8px solid transparent;
        }

        /* Modal Styles */
        .modal-modern {
            border-radius: 16px;
            overflow: hidden;
            border: none;
        }

        .modal-header-modern {
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
            color: white;
            padding: 20px 25px;
            border-bottom: none;
        }

        .modal-title-modern {
            font-size: 1.3rem;
            font-weight: 600;
            margin: 0;
        }

        .modal-body-modern {
            padding: 25px;
            background: #f8f9fa;
        }

        .modal-footer-modern {
            background: white;
            border-top: 1px solid #e9ecef;
            padding: 20px 25px;
        }

        .close-modern {
            color: white;
            opacity: 0.8;
            transition: var(--transition);
            background: rgba(0, 0, 0, 0.2);
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .close-modern:hover {
            opacity: 1;
            transform: rotate(90deg);
            background: rgba(0, 0, 0, 0.3);
        }

        /* Checkbox Styles */
        .checkbox-modern {
            width: 18px;
            height: 18px;
            border-radius: 4px;
            border: 2px solid #dee2e6;
            cursor: pointer;
            transition: var(--transition);
        }

        .checkbox-modern:checked {
            background: var(--primary);
            border-color: var(--primary);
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
            0%, 100% {
                transform: translateX(0);
            }
            10%, 30%, 50%, 70%, 90% {
                transform: translateX(-5px);
            }
            20%, 40%, 60%, 80% {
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

        /* Registration Status */
        .registration-status {
            background: white;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: var(--shadow-sm);
            border-left: 4px solid var(--primary);
        }

        .status-message {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 10px;
            color: var(--dark);
        }

        .status-details {
            color: var(--gray);
            font-size: 0.9rem;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .profile-content {
                flex-direction: column;
                text-align: center;
            }

            .header-content {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .student-name {
                font-size: 1.4rem;
            }

            .modern-breadcrumb {
                flex-wrap: wrap;
            }

            .table-modern {
                font-size: 0.8rem;
            }

            .table-modern th,
            .table-modern td {
                padding: 8px 6px;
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
                width: 80px;
                height: 80px;
            }

            .badge-modern {
                padding: 6px 12px;
                font-size: 0.7rem;
            }
        }
    </style>

    <div class="container-fluid py-4">
        <!-- Modern Header Section -->
        <div class="modern-header" data-aos="fade-down">
            <div class="header-content">
                <div class="page-title-section">
                    <h4>Student I-Grade Course Registration</h4>
                    <p class="page-subtitle">Manage incomplete grade course registrations with ease</p>
                </div>
                <div class="breadcrumb-section">
                    <nav class="modern-breadcrumb">
                        <a href="{{ route('dashboard') }}" class="breadcrumb-item">
                            <i class="material-icons-round">home</i>
                            <span>Home</span>
                        </a>
                        <span class="breadcrumb-separator">/</span>
                        <span class="breadcrumb-item active">I-Grade Registration</span>
                    </nav>
                </div>
            </div>
        </div>

        <!-- Alert Messages -->
        <div class="row">
            <div class="col-12">
                @if (session()->has('success_message'))
                    <div class="alert-success-modern" data-aos="fade-down">
                        <i class="material-icons-round">check_circle</i>
                        {{ session()->get('success_message') }}
                    </div>
                @endif

                @if (session()->has('error_message'))
                    <div class="alert-danger-modern" data-aos="fade-down">
                        <i class="material-icons-round">error</i>
                        {{ session()->get('error_message') }}
                    </div>
                @endif

                @if (session()->has('error_message2'))
                    <div class="alert-danger-modern" data-aos="fade-down">
                        <i class="material-icons-round">warning</i>
                        {{ session()->get('error_message2') }}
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
                        <p class="card-subtitle-modern">Find student by ID to manage I-Grade course registration</p>
                    </div>
                </div>
            </div>

            <div class="card-body-modern">
                <form action="{{ route('/studentcenter/course/registration/igrade') }}" method="GET">
                    <div class="row align-items-end">
                        <div class="col-md-4">
                            <div class="form-group-modern">
                                <label class="form-label-modern">Student ID</label>
                                <input type="text" class="form-control-modern inquiry_id_check keyupupperinput get_search_std_id"
                                    id="search_student" name="search_student" placeholder="Enter Student ID"
                                    value="{{ isset($student_id) ? $student_id : '' }}" autocomplete="off" required>
                                @if ($errors->first('search_student'))
                                    <small class="text-danger">{{ $errors->first('search_student') }}</small>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-3" >
                            <button type="submit" name="submitbtn" value="submitbtn" class="btn-modern">
                                <i class="material-icons-round">search</i>
                                Search Student
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Student Profile Card -->
        @if ($show_all_view == true)
            <div class="profile-card" data-aos="fade-up" id="t_Body_title">
                <div class="profile-header">
                    <div class="profile-content">
                        <div class="profile-image-container">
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
                                    {{ $data->student_name }} S/D O {{ $data->father_name }}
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
                                @if($offer_type_exists)
                                    <br><span style="color: #ffeb3b; font-weight: 600; background: rgba(0,0,0,0.3); padding: 4px 12px; border-radius: 20px; display: inline-block; margin-top: 8px;">
                                        <i class="material-icons-round" style="font-size: 16px; vertical-align: middle;">pause_circle</i>
                                        Freeze: ({{ $course_offering_info->offer_type }})
                                    </span>
                                @endif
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
                    <i class="material-icons-round">person_off</i>
                    Student Not Found
                </div>
            @endif
        @endif

        <!-- Main Content -->
        @if ($show_all_view == true)
            @php
                // GET Student Info
                $std_info = DB::table('students_enrollment_report')
                    ->where('student_id', $student_id)
                    ->first();
                $std_info = fetchLowercaseResults($std_info);
                
                // GET Course Offering Detail
                $course_offering_info = DB::table('course_offering')
                    ->where('project_id', $std_info->project_id)
                    ->where('program_id', $std_info->program_id)
                    ->orderby('offer_id', 'desc')
                    ->first();
                $course_offering_info = fetchLowercaseResults($course_offering_info);
                
                // Trial
                $course_registeration_div_show = true;
                if (isset($course_offering_info)) {
                    $start_time = \Carbon\Carbon::now();
                    $finish_time = \Carbon\Carbon::parse($course_offering_info->reg_end_date);
                    $v_days = $start_time->diffInDays($finish_time, false) + 2;
                }

                $get_mapping_id = DB::table('programs')
                    ->where('program_id', $std_info->program_id)
                    ->first();
                $get_mapping_id = fetchLowercaseResults($get_mapping_id);
            @endphp

            <!-- Registration Status Card -->
            <div class="search-card"  data-aos="fade-up">
                <div class="card-header-modern">
                    <div class="card-header-content">
                        <div class="card-header-icon">
                            <i class="material-icons-round">event_available</i>
                        </div>
                        <div>
                            <h3 class="card-title-modern">Registration Status</h3>
                            <p class="card-subtitle-modern">Current course registration period information</p>
                        </div>
                    </div>
                </div>
                <div class="card-body-modern">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="registration-status">
                                @if (isset($course_offering_info->reg_start_date))
                                    @if (date('Y-m-d', strtotime($course_offering_info->reg_start_date)) > date('Y-m-d'))
                                        @php
                                            $start_time = \Carbon\Carbon::now();
                                            $finish_time = \Carbon\Carbon::parse($course_offering_info->reg_start_date);
                                            $v_days = $start_time->diffInDays($finish_time, false);
                                        @endphp
                                        <div class="status-message">
                                            <span class="status-indicator status-soon">
                                                <i class="material-icons-round">schedule</i>
                                                COURSES REGISTRATION WILL START SOON
                                            </span>
                                        </div>
                                        <div class="status-details">
                                            '{{ $v_days }}' Days to go for New Courses Registration
                                        </div>
                                    @else
                                        @if ($v_days > 0)
                                            <div class="status-message">
                                                <span class="status-indicator status-open">
                                                    <i class="material-icons-round">check_circle</i>
                                                    COURSES REGISTRATION IS OPEN
                                                </span>
                                            </div>
                                            <div class="status-details">
                                                '{{ $v_days }}' Days Left to Register New Courses
                                            </div>
                                        @else
                                            <div class="status-message">
                                                <span class="status-indicator status-closed">
                                                    <i class="material-icons-round">block</i>
                                                    COURSE REGISTRATION CLOSED
                                                </span>
                                            </div>
                                            <div class="status-details">
                                                Sorry! Course Registration is Closed.
                                            </div>
                                        @endif
                                    @endif
                                @endif
                            </div>
                        </div>
                        <div class="col-md-4 text-right">
                            <button class="btn-modern" data-toggle="modal" data-target="#course_reg_help_modal">
                                <i class="material-icons-round">help</i>
                                Registration Guidelines
                            </button>
                        </div>
                    </div>

                    <!-- Offer Information -->
                    <div class="row mt-4">
                        <div class="col-md-4">
                            <span class="badge-modern badge-info-modern">
                                <i class="material-icons-round">local_offer</i>
                                Offer ID: {{ isset($course_offering_info->offer_id) ? $course_offering_info->offer_id : 'N/A' }}
                            </span>
                        </div>
                        <div class="col-md-4">
                            <span class="badge-modern badge-info-modern">
                                <i class="material-icons-round">category</i>
                                Offer Type: {{ isset($course_offering_info->offer_type) ? $course_offering_info->offer_type : 'N/A' }}
                            </span>
                        </div>
                        <div class="col-md-4">
                            <span class="badge-modern badge-info-modern">
                                <i class="material-icons-round">map</i>
                                Mapping ID: {{ $get_mapping_id->mapping_id ?? 'N/A' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Courses Section -->
            <div class="row" data-aos="fade-up">
                <!-- Registered Courses -->
                <div class="@if ($course_registeration_div_show == true) col-lg-6 @else col-12 @endif mb-4">
                    <div class="search-card" style="border-radius: 16px; box-shadow: var(--shadow-lg); border: none; height: 100%;">
                        <div class="card-header-modern">
                            <div class="card-header-content">
                                <div class="card-header-icon">
                                    <i class="material-icons-round">bookmark_added</i>
                                </div>
                                <div>
                                    <h3 class="card-title-modern">Your Registered Courses</h3>
                                    <p class="card-subtitle-modern">Currently enrolled courses for this semester</p>
                                </div>
                            </div>
                        </div>
                        <div class="card-body-modern">
                            <form action="{{ url('/go/course/registration/delete') }}" method="POST">
                                @csrf
                                <input type="hidden" name="student_id_5" value="{{ encrypt($student_id) }}">

                                @if ($course_registeration_div_show == true)
                                    <div class="row mb-3">
                                        <div class="col-md-12 text-right">
                                            <button type="submit" class="btn-danger-modern btn-modern">
                                                <i class="material-icons-round">delete</i>
                                                Delete Selected Courses
                                            </button>
                                        </div>
                                    </div>
                                @endif

                                <div class="table-responsive">
                                    <table class="table-modern">
                                        <thead>
                                            <tr>
                                                @if ($course_registeration_div_show == true)
                                                    <th style="width: 50px;">
                                                        <input type="checkbox" id="selectAllregister_course" name="selectAllregister_course" class="checkbox-modern">
                                                    </th>
                                                @else
                                                    <th style="width: 50px;"></th>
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
                                                    $std_register_courses = DB::select("
                                                        SELECT
                                                            student_id,
                                                            offer_no,
                                                            offer_id,
                                                            course_id,
                                                            trans_date,
                                                            (SELECT course_title FROM courses WHERE course_id = (SELECT course_id FROM course_offering_detail WHERE offer_no = a.offer_no)) AS course_title,
                                                            (SELECT credit_hrs FROM courses WHERE course_id = (SELECT course_id FROM course_offering_detail WHERE offer_no = a.offer_no)) AS crhrs,
                                                            (SELECT section FROM course_offering_detail WHERE offer_no = a.offer_no) AS section,
                                                            (SELECT semester_name FROM semesters WHERE semester_id = a.semester_id) AS semester,
                                                            (SELECT CONCAT(UCASE(LEFT(emp_name,1)), LCASE(SUBSTRING(emp_name,2))) FROM employees WHERE emp_id = (SELECT emp_id FROM course_offering_detail WHERE offer_no = a.offer_no)) AS lecturar,
                                                            (SELECT GROUP_CONCAT(CONCAT(LEFT(day,3), '(', session_ids, ')') SEPARATOR ',') FROM course_offering_timetable WHERE offer_no = a.offer_no) AS timetable,
                                                            detail_account_id,
                                                            amount,
                                                            status,
                                                            (SELECT COUNT(*) FROM student_attendance WHERE offer_no = a.offer_no AND student_id = a.student_id) AS att,
                                                            (SELECT COUNT(*) FROM students_exams WHERE offer_no = a.offer_no AND student_id = a.student_id) AS exam
                                                        FROM student_course_registeration a
                                                        WHERE student_id = '$student_id'
                                                        AND offer_no IN (SELECT offer_no FROM course_offering_detail WHERE base_offer_id = '$course_offering_info->offer_id')
                                                        ORDER BY course_title
                                                    ");
                                                    $std_register_courses = fetchLowercaseResults($std_register_courses);
                                                } else {
                                                    $std_register_courses = [];
                                                }
                                                
                                                $credit_h_total = 0;
                                                $amount_total = 0;
                                            @endphp

                                            @forelse ($std_register_courses as $key=>$item)
                                                <tr>
                                                    @if ($course_registeration_div_show == true && $item->att <= 0 && $item->exam <= 0)
                                                        <td>
                                                            <label>
                                                                <input type="checkbox" name="checked_offer_no[]" class="record2 checkbox-modern" value="{{ $item->offer_no }}">
                                                            </label>
                                                            <input type="hidden" name="course_id[]" value="{{ $item->course_id }}">
                                                            <input type="hidden" name="offer_id[]" value="{{ $item->offer_id }}">
                                                            <input type="hidden" name="offer_no[]" value="{{ $item->offer_no }}">
                                                        </td>
                                                    @else
                                                        <td></td>
                                                    @endif
                                                    <td>
                                                        <strong>{{ $item->course_title }}</strong>
                                                    </td>
                                                    <td>
                                                        <span class="badge-modern" style="background: rgba(67, 97, 238, 0.1); color: var(--primary); padding: 4px 8px;">
                                                            {{ $item->crhrs }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <span class="badge-modern" style="background: rgba(76, 201, 240, 0.1); color: var(--success); padding: 4px 8px;">
                                                            {{ $item->section }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <small style="color: var(--gray);">{{ $item->timetable }}</small>
                                                    </td>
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
                                                        <i class="material-icons-round" style="font-size: 48px; color: var(--gray);">bookmark_border</i>
                                                        <p class="mt-2">You have not registered any courses yet</p>
                                                    </td>
                                                </tr>
                                            @endforelse

                                            @if($std_register_courses)
                                                <tr style="background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%); color: white;">
                                                    @if ($course_registeration_div_show == true)
                                                        <td></td>
                                                    @else
                                                        <td></td>
                                                    @endif
                                                    <td><strong>Total</strong></td>
                                                    <td><strong>{{ $credit_h_total != 0 ? $credit_h_total : '' }}</strong></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td><strong>{{ $amount_total != 0 ? number_format($amount_total) : '' }}</strong></td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- New Courses Registration -->
                @if ($course_registeration_div_show == true)
                    <div class="col-lg-6 mb-4">
                        <div class="search-card" style="border-radius: 16px; box-shadow: var(--shadow-lg); border: none; height: 100%;">
                            <div class="card-header-modern">
                                <div class="card-header-content">
                                    <div class="card-header-icon">
                                        <i class="material-icons-round">add_circle</i>
                                    </div>
                                    <div>
                                        <h3 class="card-title-modern">Available I-Grade Courses</h3>
                                        <p class="card-subtitle-modern">Register new courses for incomplete grades</p>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body-modern">
                                <form action="{{ url('/go/course/registration/store/igrade') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="top_base_offer_id" value="{{ isset($course_offering_info->offer_id) ? encrypt($course_offering_info->offer_id) : encrypt('') }}">
                                    <input type="hidden" name="student_id_1" value="{{ encrypt($student_id) }}">

                                    <div class="row mb-3">
                                        <div class="col-md-12 text-right">
                                            <button type="submit" class="btn-success-modern btn-modern">
                                                <i class="material-icons-round">how_to_reg</i>
                                                Register Selected Courses
                                            </button>
                                        </div>
                                    </div>

                                    <div class="table-responsive" style="max-height: 500px; overflow-y: auto;">
                                        <table class="table-modern">
                                            <thead>
                                                <tr>
                                                    <th style="width: 50px;"></th>
                                                    <th>Course</th>
                                                    <th>CrHrs</th>
                                                    <th>Teacher</th>
                                                    <th>Section</th>
                                                    <th>Timetable</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php
                                                    $v_project_id = $std_info->project_id;
                                                    $v_faculty_id = $std_info->faculty_id;
                                                    $v_mapping_id = $get_mapping_id->mapping_id;
                                                    $v_reg_start_date = date('Y-m-d', strtotime($course_offering_info->reg_start_date));
                                                    $v_offer_type = $course_offering_info->offer_type;

                                                    $mapping_offer_ids = DB::select("
                                                        SELECT offer_id 
                                                        FROM course_offering 
                                                        WHERE project_id = '" . $v_project_id . "'
                                                        AND offer_type = '" . $v_offer_type . "'
                                                        AND program_id IN (
                                                            SELECT program_id 
                                                            FROM programs
                                                            WHERE faculty_id = '" . $v_faculty_id . "'
                                                            AND mapping_id = '" . $v_mapping_id . "'
                                                            AND (DATEDIFF(NOW(), '" . $v_reg_start_date . "') + 1) > 2
                                                        )
                                                    ");
                                                    $mapping_offer_ids = fetchLowercaseResults($mapping_offer_ids);

                                                    $v_mapping_offer_ids = '';
                                                    foreach ($mapping_offer_ids as $row) {
                                                        $v_mapping_offer_ids .= ',' . $row->offer_id;
                                                    }
                                                    $v_mapping_offer_ids = substr($v_mapping_offer_ids, 1);

                                                    $new_course_reg_list = DB::table('course_offering_detail as a')
                                                        ->select([
                                                            DB::raw('(SELECT program_short_name FROM programs WHERE program_id = (SELECT program_id FROM course_offering WHERE offer_id = a.offer_id)) AS type'),
                                                            'c.course_title',
                                                            'a.offer_id',
                                                            'a.offer_no',
                                                            'a.emp_id',
                                                            'a.course_id',
                                                            'a.max_capacity',
                                                            'a.section',
                                                            DB::raw('(SELECT semester_name FROM semesters WHERE semester_id = a.semester_id) AS Semester'),
                                                            DB::raw('(IFNULL(a.max_capacity, 0) - IFNULL((SELECT COUNT(*) FROM student_course_registeration WHERE offer_no = a.offer_no), 0)) AS Rseats'),
                                                            'c.credit_hrs AS CrHrs',
                                                            DB::raw('(SELECT CONCAT(UCASE(LEFT(emp_name, 1)), LCASE(SUBSTRING(emp_name, 2))) FROM employees WHERE emp_id = a.emp_id) AS Lecturer'),
                                                            DB::raw("GROUP_CONCAT(CONCAT(LEFT(day,3), '(', session_ids, ')') SEPARATOR ',') AS TimeTable"),
                                                        ])
                                                        ->join('course_offering_timetable as b', 'a.offer_no', '=', 'b.offer_no')
                                                        ->join('courses as c', 'a.course_id', '=', 'c.course_id')
                                                        ->where('a.offer_id', $course_offering_info->offer_id)
                                                        ->whereNotIn('a.offer_no', function ($query) use ($student_id) {
                                                            $query->select('offer_no')
                                                                ->from('student_course_registeration')
                                                                ->where('student_id', $student_id);
                                                        })
                                                        ->whereNotIn('a.course_id', function ($query) use ($student_id, $course_offering_info) {
                                                            $query->select('course_id')
                                                                ->from('student_course_reg_report')
                                                                ->where('student_id', $student_id)
                                                                ->where('base_offer_id', $course_offering_info->offer_id);
                                                        })
                                                        ->whereRaw("
                                                            NOT EXISTS (
                                                                SELECT 1
                                                                FROM student_course_reg_report scrr
                                                                WHERE scrr.student_id = ?
                                                                AND scrr.base_offer_id = ?
                                                                AND scrr.course_title = c.course_title
                                                                AND scrr.credit_hrs = c.credit_hrs
                                                                AND scrr.total_marks = c.total_marks
                                                            )
                                                        ", [$student_id, $course_offering_info->offer_id])
                                                        ->whereRaw(
                                                            'IFNULL(a.max_capacity, 0) - IFNULL((SELECT COUNT(*) FROM student_course_registeration WHERE offer_no = a.offer_no), 0) >= 1'
                                                        )
                                                        ->whereIn('c.course_id', function ($query) use ($student_id) {
                                                            $query->select('course_id')
                                                                ->from('students_exams')
                                                                ->where('student_id', $student_id)
                                                                ->whereNotNull('course_id')
                                                                ->where('other_grade', 'I');
                                                        })
                                                        ->groupBy(
                                                            'a.offer_id',
                                                            'a.offer_no',
                                                            'a.emp_id',
                                                            'a.course_id',
                                                            'c.course_title',
                                                            'c.credit_hrs',
                                                            'a.max_capacity',
                                                            'a.semester_id',
                                                            'a.section'
                                                        )
                                                        ->orderByRaw("
                                                            CASE WHEN a.offer_id = '{$course_offering_info->offer_id}' THEN 0 ELSE a.offer_id END,
                                                            a.section,
                                                            c.course_title
                                                        ")
                                                        ->get();
                                                    $new_course_reg_list = fetchLowercaseResults($new_course_reg_list);
                                                @endphp

                                                @forelse ($new_course_reg_list as $key=>$item)
                                                    @php
                                                        $check_class_code_batch_plan = DB::table('class_code_semester_courses as a')
                                                            ->leftJoin('COURSE_PREREQUISITE as b', 'a.course_id', '=', 'b.course_id')
                                                            ->where('a.class_code_id', $std_info->class_code_id)
                                                            ->where('a.course_id', $item->course_id)
                                                            ->groupBy('a.semester_id', 'a.course_id')
                                                            ->exists();
                                                    @endphp

                                                    @if ($check_class_code_batch_plan)
                                                        <tr>
                                                            <td>
                                                                <label>
                                                                    <input type="checkbox" name="checked_offer_no[]" class="checkbox-modern" value="{{ encrypt($item->offer_no) }}">
                                                                </label>
                                                                <input type="hidden" name="course_id[]" value="{{ encrypt($item->course_id) }}">
                                                                <input type="hidden" name="offer_id[]" value="{{ encrypt($item->offer_id) }}">
                                                            </td>
                                                            <td>
                                                                <div class="course-type-badge">{{ $item->type }}</div>
                                                                <strong>{{ $item->course_title }}</strong>
                                                                <br>
                                                                <small class="text-muted">
                                                                    {{ $item->offer_no }} ({{ $item->course_id }}, {{ $item->semester }})
                                                                </small>
                                                            </td>
                                                            <td>
                                                                <span class="badge-modern" style="background: rgba(67, 97, 238, 0.1); color: var(--primary); padding: 4px 8px;">
                                                                    {{ $item->crhrs }}
                                                                </span>
                                                            </td>
                                                            <td>{{ $item->lecturer }}</td>
                                                            <td>
                                                                <span class="badge-modern" style="background: rgba(76, 201, 240, 0.1); color: var(--success); padding: 4px 8px;">
                                                                    {{ $item->section }}
                                                                </span>
                                                            </td>
                                                            <td>
                                                                <small style="color: var(--gray);">
                                                                    @php
                                                                        $get_timetable_data = DB::table('course_offering_timetable')
                                                                            ->where('offer_no', $item->offer_no)
                                                                            ->get();
                                                                        $get_timetable_data = fetchLowercaseResults($get_timetable_data);
                                                                    @endphp
                                                                    @foreach ($get_timetable_data as $data)
                                                                        {{ date('D', strtotime($data->day)) }}({{ $data->session_ids }})
                                                                        @if(!$loop->last), @endif
                                                                    @endforeach
                                                                </small>
                                                            </td>
                                                        </tr>
                                                    @endif
                                                @empty
                                                    <tr>
                                                        <td colspan="6" class="text-center py-4">
                                                            <i class="material-icons-round" style="font-size: 48px; color: var(--gray);">search_off</i>
                                                            <p class="mt-2">No available I-Grade courses found for registration</p>
                                                        </td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        @endif
    </div>

    <!-- Modal -->
    <div class="modal fade" id="course_reg_help_modal" tabindex="-1" role="dialog" aria-labelledby="course_reg_help_modalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content modal-modern">
                <div class="modal-header-modern">
                    <h5 class="modal-title-modern text-center w-100">
                        <i class="material-icons-round" style="vertical-align: middle; margin-right: 8px;">help</i>
                        Student Course Registration Help / Guidelines
                    </h5>
                    <button type="button" class="close close-modern" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body-modern">
                    <div style="text-align:justify; color: var(--dark); font-size: 14px; line-height: 1.6;">
                        <div class="mb-3">
                            <strong>I-Grade Course Registration Guidelines:</strong>
                        </div>
                        <ol style="padding-left: 20px;">
                            <li class="mb-2">I-Grade courses are specifically for students who have incomplete grades from previous semesters.</li>
                            <li class="mb-2">You can only register for courses where you have an 'I' (Incomplete) grade.</li>
                            <li class="mb-2">Registration is subject to seat availability in the desired sections.</li>
                            <li class="mb-2">Ensure there are no timetable conflicts with your currently registered courses.</li>
                            <li class="mb-2">I-Grade course registration follows the same deadlines as regular course registration.</li>
                            <li class="mb-2">You must clear all outstanding dues before registering for I-Grade courses.</li>
                            <li class="mb-2">Contact your academic advisor if you face any issues during registration.</li>
                            <li class="mb-2">To register courses, select the checkboxes and click "Register Selected Courses".</li>
                        </ol>
                    </div>
                </div>
                <div class="modal-footer-modern">
                    <button type="button" class="btn-modern" data-dismiss="modal">
                        <i class="material-icons-round">close</i>
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <!-- External Script Libraries -->
    <script src="{{ asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/sweetalert2/dist/sweetalert2.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/dropify/dist/js/dropify.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/inputmask/dist/min/jquery.inputmask.bundle.min.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <!-- Additional Scripts -->
    <script src="{{ asset('/public/assets/node_modules/popper/popper.min.js') }}"></script>
    <script src="{{ asset('/public/assets/node_modules/bootstrap/dist/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/clockpicker/dist/jquery-clockpicker.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/icheck/icheck.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/icheck/icheck.init.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/moment/moment.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/bootstrap-datepicker/bootstrap-datepicker.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/timepicker/bootstrap-timepicker.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/bootstrap-daterangepicker/daterangepicker.js') }}"></script>

    <script>
        // Initialize AOS
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true
        });

        // Checkbox functionality
        $(document).ready(function() {
            $(':checkbox[name=selectAllregister_course]').click(function() {
                $('.record2').prop('checked', this.checked);
            });
        });

        // Tab functionality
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

        // Show class schedules by default
        document.addEventListener('DOMContentLoaded', function() {
            $('#class_schedules').show();
        });
    </script>
@endsection