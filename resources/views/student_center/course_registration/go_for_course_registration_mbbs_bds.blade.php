@extends('layout.main')
@section('title', 'Student Course Registration MBBS & BDS')

@section('main')
    @php
        // Database Queries with fetchLowercaseResults
        if (isset($student_id)) {
            $student_info = DB::table('students_enrollment_report')->where('student_id', $student_id)->first();
            $student_info = fetchLowercaseResults($student_info);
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

        /* Course Cards */
        .course-card {
            background: white;
            border-radius: 16px;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            margin-bottom: 30px;
            transition: var(--transition);
            border-left: 4px solid var(--primary);
            transform: translateY(0);
        }

        .course-card:hover {
            box-shadow: var(--shadow-xl);
            transform: translateY(-3px);
        }

        .course-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 20px 25px;
            position: relative;
            overflow: hidden;
        }

        .course-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.6s ease;
        }

        .course-card:hover .course-header::before {
            left: 100%;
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

        /* Form Groups */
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

        /* Alert Messages */
        .alert-success-modern {
            background: linear-gradient(135deg, var(--success) 0%, #00a8cc 100%);
            color: white;
            padding: 15px 20px;
            border-radius: 12px;
            margin: 20px 0;
            border: none;
            animation: bounceIn 0.6s ease-out;
            box-shadow: 0 4px 15px rgba(76, 201, 240, 0.3);
        }

        .alert-danger-modern {
            background: linear-gradient(135deg, var(--danger) 0%, #c53030 100%);
            color: white;
            padding: 15px 20px;
            border-radius: 12px;
            margin: 20px 0;
            border: none;
            animation: pulse 0.6s ease-out;
            box-shadow: 0 4px 15px rgba(239, 35, 60, 0.3);
        }

        /* Badge Styles */
        .badge-modern {
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.8rem;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .badge-info-modern {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
        }

        .badge-success-modern {
            background: linear-gradient(135deg, var(--success) 0%, #00a8cc 100%);
            color: white;
        }

        .badge-warning-modern {
            background: linear-gradient(135deg, var(--warning) 0%, #f3722c 100%);
            color: white;
        }

        /* Status Indicators */
        .status-open {
            background: linear-gradient(135deg, var(--success) 0%, #00a8cc 100%);
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
            animation: pulse 2s infinite;
        }

        .status-closed {
            background: linear-gradient(135deg, var(--danger) 0%, #c53030 100%);
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
            display: inline-flex;
        }

        .status-soon {
            background: linear-gradient(135deg, var(--warning) 0%, #f3722c 100%);
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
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
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        @keyframes shimmer {
            0% { transform: rotate(45deg) translateX(-100%); }
            100% { transform: rotate(45deg) translateX(100%); }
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
        }

        .modal-modern .modal-body {
            padding: 25px;
            background: #f8f9fa;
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
        }

        @media (max-width: 576px) {
            .modern-header {
                padding: 20px;
            }

            .card-body-modern {
                padding: 20px;
            }
        }

        /* Custom Elements */
        .bestSellerRgt {
            background: linear-gradient(135deg, var(--accent) 0%, var(--primary) 100%);
            color: white;
            padding: 4px 12px;
            border-radius: 6px;
            font-size: 0.8rem;
            font-weight: 600;
            display: inline-block;
            margin-bottom: 8px;
        }

        .registration-info {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 20px;
            border-radius: 12px;
            margin: 20px 0;
            text-align: center;
            font-weight: 600;
        }
    </style>

    <div class="container-fluid py-4">
        <!-- Modern Header Section -->
        <div class="modern-header" data-aos="fade-down">
            <div class="header-content">
                <div class="page-title-section">
                    <h4>Student Course Registration</h4>
                    <p class="page-subtitle">MBBS & BDS - Manage your course registration and view registered courses</p>
                </div>
                <div class="breadcrumb-section">
                    <nav class="modern-breadcrumb">
                        <a href="{{ route('dashboard') }}" class="breadcrumb-item">
                            <i class="material-icons-round">home</i>
                            <span>Home</span>
                        </a>
                        <span class="breadcrumb-separator">/</span>
                        <span class="breadcrumb-item active">Course Registration</span>
                    </nav>
                </div>
            </div>
        </div>

        <!-- Alert Messages -->
        <div class="row">
            <div class="col-12">
                @if (session()->has('success_message'))
                    <div class="alert-success-modern" data-aos="fade-down">
                        <i class="material-icons-round" style="vertical-align: middle; margin-right: 8px;">check_circle</i>
                        {{ session()->get('success_message') }}
                    </div>
                @endif

                @if (session()->has('error_message'))
                    <div class="alert-danger-modern" data-aos="fade-down">
                        <i class="material-icons-round" style="vertical-align: middle; margin-right: 8px;">error</i>
                        {{ session()->get('error_message') }}
                    </div>
                @endif

                @if (session()->has('error_message2'))
                    <div class="alert-danger-modern" data-aos="fade-down">
                        <i class="material-icons-round" style="vertical-align: middle; margin-right: 8px;">error</i>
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
                        <p class="card-subtitle-modern">Find student by ID to manage course registration</p>
                    </div>
                </div>
            </div>

            <div class="card-body-modern">
                <form action="{{ route('studentcenter-course-registration-mbbs-bds') }}" method="GET">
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
                        <div class="col-md-3" style="margin-bottom: 20px;">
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
                                    $offer_type_exists = fetchLowercaseResults($offer_type_exists);
                                @endphp
                                @if ($offer_type_exists)
                                    <br> <span class="badge-warning-modern">
                                        <i class="material-icons-round" style="font-size: 14px;">ac_unit</i>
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
      @if (isset($show_all_view) && isset($student_id))
            @if ($show_all_view == false && $search_message == false)
                <div class="alert-danger-modern" data-aos="fade-up">
                    <i class="material-icons-round" style="vertical-align: middle; margin-right: 8px;">person_off</i>
                    Student Not Found
                </div>
            @endif
        @endif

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
                } else {
                    // $course_registeration_div_show = false;
                }

                // Get mapping ID
                $get_mapping_id = DB::table('programs')
                    ->where('program_id', $std_info->program_id)
                    ->first();
                $get_mapping_id = fetchLowercaseResults($get_mapping_id);
            @endphp

            <!-- Registration Status Card -->
            <div class="course-card" data-aos="fade-up">
                <div class="course-header">
                    <div class="card-header-content">
                        <div class="card-header-icon">
                            <i class="material-icons-round">event_available</i>
                        </div>
                        <div>
                            <h3 class="card-title-modern">Course Registration Status</h3>
                            <p class="card-subtitle-modern">Current registration period information</p>
                        </div>
                    </div>
                </div>
                <div class="card-body-modern">
                    <div class="row">
                        <div class="col-md-8">
                            @if (isset($course_offering_info->reg_start_date))
                                @if (date('Y-m-d', strtotime($course_offering_info->reg_start_date)) > date('Y-m-d'))
                                    @php
                                        $start_time = \Carbon\Carbon::now();
                                        $finish_time = \Carbon\Carbon::parse($course_offering_info->reg_start_date);
                                        $v_days = $start_time->diffInDays($finish_time, false);
                                    @endphp
                                    <div class="status-soon">
                                        <i class="material-icons-round">schedule</i>
                                        COURSES REGISTRATION WILL START SOON
                                        <br>
                                        <small>'{{ $v_days }}' Days to go for New Courses Registration</small>
                                    </div>
                                @else
                                    @if ($v_days > 0)
                                        <div class="status-open">
                                            <i class="material-icons-round">check_circle</i>
                                            COURSES REGISTRATION IS OPEN
                                            <br>
                                            <small>'{{ $v_days }}' Days Left to Register New Courses</small>
                                        </div>
                                    @else
                                        <div class="status-closed">
                                            <i class="material-icons-round">cancel</i>
                                            Sorry! Course Registration is Closed.
                                        </div>
                                    @endif
                                @endif
                            @endif
                        </div>
                        <div class="col-md-4 text-right">
                            <button class="btn-outline-modern" data-toggle="modal" data-target="#course_reg_help_modal">
                                <i class="material-icons-round">help</i>
                                Registration Guidelines
                            </button>
                        </div>
                    </div>

                       <div class="row mt-4" data-aos="fade-up">
                        <div class="col-md-4">
                            <div class="info-badge">
                                <span class="badge-modern badge-info-modern">
                                    <i class="material-icons-round" style="font-size: 14px; vertical-align: middle;">fingerprint</i>
                                    Offer ID: {{ isset($course_offering_info->offer_id) ? $course_offering_info->offer_id : '' }}
                                </span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="info-badge">
                                <span class="badge-modern badge-info-modern">
                                    <i class="material-icons-round" style="font-size: 14px; vertical-align: middle;">category</i>
                                    Offer Type: {{ isset($course_offering_info->offer_type) ? $course_offering_info->offer_type : '' }}
                                </span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            @php
                                $get_mapping_id = DB::table('programs')
                                    ->where('program_id', $std_info->program_id)
                                    ->first();
                                $get_mapping_id = fetchLowercaseResults($get_mapping_id);
                            @endphp
                            <div class="info-badge">
                                <span class="badge-modern badge-info-modern">
                                    <i class="material-icons-round" style="font-size: 14px; vertical-align: middle;">map</i>
                                    Mapping ID: {{ $get_mapping_id->mapping_id }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Courses Management Section -->
            <div class="row">
                <!-- Registered Courses Card -->
                <div class="@if ($course_registeration_div_show == true) col-lg-6 @else col-lg-12 @endif" data-aos="fade-up">
                    <div class="course-card">
                        <div class="course-header">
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
                                            <button type="submit" class="btn-modern" style="background: linear-gradient(135deg, var(--danger) 0%, #c53030 100%);">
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
                                                        <input type="checkbox" id="selectAllregister_course" name="selectAllregister_course">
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
                                                                <input type="checkbox" name="checked_offer_no[]" class="record2" value="{{ $item->offer_no }}">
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
                                                        <span class="badge-modern badge-info-modern">{{ $item->crhrs }}</span>
                                                    </td>
                                                    <td>
                                                        <span class="badge-info-modern">{{ $item->section }}</span>
                                                    </td>
                                                    <td>
                                                        <small>{{ $item->timetable }}</small>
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
                                                        <p class="mt-2" style="color: var(--gray);">You have not registered any courses yet</p>
                                                    </td>
                                                </tr>
                                            @endforelse

                                            @if(count($std_register_courses) > 0)
                                                <tr style="background: #f8f9fa; font-weight: 600;">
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

                <!-- New Course Registration Card -->
                @if ($course_registeration_div_show == true)
                    <div class="col-lg-6" data-aos="fade-up">
                        <div class="course-card">
                            <div class="course-header">
                                <div class="card-header-content">
                                    <div class="card-header-icon">
                                        <i class="material-icons-round">library_add</i>
                                    </div>
                                    <div>
                                        <h3 class="card-title-modern">Register New Courses</h3>
                                        <p class="card-subtitle-modern">Available courses for registration</p>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body-modern">
                                <form action="{{ url('/go/course/registration/store') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="top_base_offer_id" value="{{ isset($course_offering_info->offer_id) ? encrypt($course_offering_info->offer_id) : encrypt('') }}">
                                    <input type="hidden" name="student_id_1" value="{{ encrypt($student_id) }}">

                                    <div class="row mb-3">
                                        <div class="col-md-12 text-right">
                                            <button type="submit" class="btn-modern">
                                                <i class="material-icons-round">add_circle</i>
                                                Register Selected Courses
                                            </button>
                                        </div>
                                    </div>

                                    <div class="tabcontent br-n pn" id="new_course_reg" style="display: block;">
                                        <h5 class="mb-3" style="color: var(--primary);">
                                            <i class="material-icons-round">new_releases</i>
                                            Available Courses
                                        </h5>
                                        <div class="table-responsive">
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

                                                        $mapping_offer_ids = DB::select(
                                                            "SELECT offer_id
                                                             FROM course_offering
                                                             WHERE project_id = '" . $v_project_id . "'
                                                             AND offer_type = '" . $v_offer_type . "'
                                                             AND program_id IN (
                                                                    SELECT program_id
                                                                    FROM programs
                                                                    WHERE faculty_id = '" . $v_faculty_id . "'
                                                                    AND mapping_id = '" . $v_mapping_id . "'
                                                                    AND (DATEDIFF(NOW(), '" . $v_reg_start_date . "') + 1) > 2
                                                             )"
                                                        );
                                                        $mapping_offer_ids = fetchLowercaseResults($mapping_offer_ids);

                                                        $v_mapping_offer_ids = '';
                                                        foreach ($mapping_offer_ids as $row) {
                                                            $v_mapping_offer_ids .= ',' . $row->offer_id;
                                                        }
                                                        $v_mapping_offer_ids = substr($v_mapping_offer_ids, 1);

                                                        $new_course_reg_list = DB::select("
                                                            SELECT
                                                                (SELECT program_short_name FROM programs WHERE program_id = (SELECT program_id FROM course_offering WHERE offer_id = a.offer_id)) AS type,
                                                                course_title, a.offer_id, a.offer_no, a.emp_id, a.course_id, a.max_capacity, a.section,
                                                                (SELECT semester_name FROM semesters WHERE semester_id = a.semester_id) AS Semester,
                                                                IFNULL(a.max_capacity,0) - IFNULL((SELECT COUNT(*) FROM student_course_registeration WHERE offer_no = a.offer_no),0) AS Rseats,
                                                                credit_hrs AS CrHrs,
                                                                (SELECT emp_name FROM employees WHERE emp_id = a.emp_id) AS Lecturer
                                                            FROM course_offering_detail a
                                                            JOIN courses c ON a.course_id = c.course_id
                                                            WHERE
                                                                (
                                                                    a.offer_id = '$course_offering_info->offer_id'
                                                                    OR (
                                                                        '$course_offering_info->offer_id' IS NOT NULL
                                                                        AND a.offer_id IN (
                                                                            SELECT SUBSTRING_INDEX(SUBSTRING_INDEX('$v_mapping_offer_ids', ',', n.n), ',', -1)
                                                                            FROM numbers n
                                                                            WHERE n.n <= 1 + LENGTH('$v_mapping_offer_ids') - LENGTH(REPLACE('$v_mapping_offer_ids', ',', ''))
                                                                        )
                                                                    )
                                                                    OR a.offer_id IN (
                                                                        SELECT offer_id
                                                                        FROM course_offering
                                                                        WHERE project_id = '$std_info->project_id'
                                                                        AND program_id IN (SELECT program_id FROM programs WHERE faculty_id = '$std_info->faculty_id')
                                                                        AND offer_type = '$course_offering_info->offer_type'
                                                                        AND NOW() < activity_end_date
                                                                    )
                                                                )
                                                                AND a.offer_no NOT IN (SELECT offer_no FROM student_course_registeration WHERE student_id = '$student_id')
                                                                AND a.course_id NOT IN (SELECT course_id FROM student_course_reg_report WHERE student_id = '$student_id' AND base_offer_id = '$course_offering_info->offer_id')
                                                                AND (c.course_title, c.credit_hrs, c.total_marks) NOT IN (SELECT course_title, credit_hrs, total_marks FROM student_course_reg_report WHERE student_id = '$student_id' AND base_offer_id = '$course_offering_info->offer_id')
                                                                AND IFNULL(a.max_capacity,0) - IFNULL((SELECT COUNT(*) FROM student_course_registeration WHERE offer_no=a.offer_no),0) >= 1
                                                                AND (
                                                                    (c.course_title, c.credit_hrs, c.total_marks) IN (
                                                                        SELECT course_title, credit_hrs, total_marks
                                                                        FROM class_code_semester_courses csc
                                                                        JOIN courses cs ON csc.course_id = cs.course_id
                                                                        WHERE csc.class_code_id = '$std_info->class_code_id'
                                                                        AND (
                                                                            csc.semester_id = (SELECT semester_id FROM main_class_codes WHERE class_code_id='$std_info->class_code_id')
                                                                            OR (
                                                                                csc.semester_id = 50
                                                                                AND cs.course_title IN (
                                                                                    SELECT course_title
                                                                                    FROM courses
                                                                                    JOIN course_offering_detail ON courses.course_id = course_offering_detail.course_id
                                                                                    WHERE (
                                                                                        offer_id = '$course_offering_info->offer_id'
                                                                                        OR (
                                                                                            '$course_offering_info->offer_id' IS NOT NULL
                                                                                            AND offer_id IN (
                                                                                                SELECT SUBSTRING_INDEX(SUBSTRING_INDEX('$v_mapping_offer_ids', ',', n.n), ',', -1)
                                                                                                FROM numbers n
                                                                                                WHERE n.n <= 1 + LENGTH('$v_mapping_offer_ids') - LENGTH(REPLACE('$v_mapping_offer_ids', ',', ''))
                                                                                            )
                                                                                        )
                                                                                    )
                                                                                )
                                                                            )
                                                                        )
                                                                        AND cs.course_id NOT IN (SELECT course_id FROM students_exams WHERE student_id='$student_id' AND course_id IS NOT NULL)
                                                                    )
                                                                    OR (
                                                                        c.course_id IN (
                                                                            SELECT course_id
                                                                            FROM course_offering_detail
                                                                            WHERE offer_id = '$course_offering_info->offer_id'
                                                                            AND semester_id = (SELECT semester_id FROM main_class_codes WHERE class_code_id='$std_info->class_code_id')
                                                                            AND course_id IN (SELECT course_id FROM class_code_semester_courses WHERE class_code_id='$std_info->class_code_id')
                                                                        )
                                                                    )
                                                                )
                                                            GROUP BY
                                                                a.offer_id, a.offer_no, a.emp_id, a.course_id,
                                                                c.course_title, c.credit_hrs, a.max_capacity,
                                                                a.semester_id, a.section
                                                            ORDER BY
                                                                CASE WHEN a.offer_id = '$course_offering_info->offer_id' THEN 0 ELSE a.offer_id END,
                                                                a.section,
                                                                c.course_title
                                                        ");
                                                        $new_course_reg_list = fetchLowercaseResults($new_course_reg_list);
                                                    @endphp

                                                    @forelse ($new_course_reg_list as $key=>$item)
                                                        <tr>
                                                            <td>
                                                                <label>
                                                                    <input type="checkbox" name="checked_offer_no[]" value="{{ encrypt($item->offer_no) }}">
                                                                </label>
                                                                <input type="hidden" name="course_id[]" value="{{ encrypt($item->course_id) }}">
                                                                <input type="hidden" name="offer_id[]" value="{{ encrypt($item->offer_id) }}">
                                                            </td>
                                                            <td>
                                                                <div class="bestSellerRgt">{{ $item->type }}</div>
                                                                <strong>{{ $item->course_title }}</strong>
                                                                <br>
                                                                <small class="text-muted">
                                                                    {{ $item->offer_no }} ({{ $item->course_id }}, {{ $item->semester }})
                                                                </small>
                                                            </td>
                                                            <td>
                                                        <span class="badge-modern badge-info-modern">{{ $item->crhrs }}</span>
                                                    </td>
                                                            <td>
                                                                <small>{{ $item->lecturer }}</small>
                                                            </td>
                                                            <td>
                                                                <span class="badge-info-modern">{{ $item->section }}</span>
                                                            </td>
                                                           <td>
                                                            @php
                                                                $get_timetable_data = DB::table('course_offering_timetable')
                                                                    ->where('offer_no', $item->offer_no)
                                                                    ->get();
                                                                $get_timetable_data = fetchLowercaseResults($get_timetable_data);
                                                            @endphp
                                                            <div class="timetable">
                                                                @foreach ($get_timetable_data as $data)
                                                                    <span class="time-slot">{{ date('D', strtotime($data->day)) }} ({{ $data->session_ids }})</span>
                                                                @endforeach
                                                            </div>
                                                        </td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="6" class="text-center py-4">
                                                                <i class="material-icons-round" style="font-size: 48px; color: var(--gray);">search_off</i>
                                                                <p class="mt-2" style="color: var(--gray);">No available courses found for registration</p>
                                                            </td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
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
    <div class="modal fade modal-modern" id="course_reg_help_modal" tabindex="-1" role="dialog" aria-labelledby="course_reg_help_modalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="material-icons-round">help</i>
                        Student Course Registration Help & Guidelines
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: white;">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div style="text-align: justify; color: var(--dark); font-size: 14px; line-height: 1.8;">
                        <div class="mb-3">
                            <strong>01-</strong> First 2-3 days of registration will allows the students to register their regular new courses.
                        </div>
                        <div class="mb-3">
                            <strong>02-</strong> In first 2-3 days student cannot register failure courses.
                        </div>
                        <div class="mb-3">
                            <strong>03-</strong> In first 2-3 days the course mapping facility from other discipline will also be not available.
                        </div>
                        <div class="mb-3">
                            <strong>04-</strong> In first 2-3 days of registration regular pass students take benefit to register their new regular courses on priority basis.
                        </div>
                        <div class="mb-3">
                            <strong>05-</strong> After 2-3 days mapping and failure courses will show and every student can register courses on first come first serve basis.
                        </div>
                        <div class="mb-3">
                            <strong>06-</strong> Student having cgpa less than specified limit cannot register courses online.
                        </div>
                        <div class="mb-3">
                            <strong>07-</strong> Student having cgpa less than specified limit needs to contact his/her HOD for course registration.
                        </div>
                        <div class="mb-3">
                            <strong>08-</strong> During add and drop period student can only drop two courses.
                        </div>
                        <div class="mb-3">
                            <strong>09-</strong> Student cannot register course which Pre Requisite not yet clear.
                        </div>
                        <div class="mb-3">
                            <strong>10-</strong> Student cannot register courses in same days and time slot.
                        </div>
                        <div class="mb-3">
                            <strong>11-</strong> Student cannot register more credit hrs than the limit specified.
                        </div>
                        <div class="mb-3">
                            <strong>12-</strong> Student Cannot register courses after registration end date.
                        </div>
                        <div class="mb-3">
                            <strong>13-</strong> To Register courses select the check boxes in front of each course and press the "Register Selected Courses Now" button.
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-outline-modern" data-dismiss="modal">Close</button>
                </div>
            </div>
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
        // Initialize AOS
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true
        });

        // Tab functionality
        $('#class_schedules').show();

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

        // Select all functionality
        $(document).ready(function() {
            $(':checkbox[name=selectAllregister_course]').click(function() {
                $('.record2').prop('checked', this.checked);
            });
        });

        // Auto-hide alerts
        $(document).ready(function() {
            $(".alert-success-modern, .alert-danger-modern").delay(5000).slideUp(300);
        });
    </script>
@endsection
