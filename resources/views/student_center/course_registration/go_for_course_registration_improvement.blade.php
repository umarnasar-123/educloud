@extends('layout.main')
@section('title', 'Student Improvement Course Registration')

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

        .btn-success-modern {
            background: linear-gradient(135deg, var(--success) 0%, #00a8cc 100%);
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

        .btn-success-modern:hover {
            background: linear-gradient(135deg, #00a8cc 0%, var(--success) 100%);
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 8px 25px rgba(76, 201, 240, 0.3);
        }

        .btn-danger-modern {
            background: linear-gradient(135deg, var(--danger) 0%, #c53030 100%);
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

        .btn-danger-modern:hover {
            background: linear-gradient(135deg, #c53030 0%, var(--danger) 100%);
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 8px 25px rgba(239, 35, 60, 0.3);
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

        /* Status Badges */
        .status-badge {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.8rem;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .status-badge-info {
            background: linear-gradient(135deg, var(--success) 0%, #00a8cc 100%);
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

        /* Best Seller Tag */
        .bestSellerRgt {
            float: left;
            color: #fff;
            background: var(--primary);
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
            border-right: 8px solid white;
            border-top: 8px solid transparent;
            border-bottom: 8px solid transparent;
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
            0%, 100% { transform: translateX(0); }
            10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
            20%, 40%, 60%, 80% { transform: translateX(5px); }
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

        .t-Body-title {
            display: none;
        }
    </style>

    <div class="container-fluid py-4">
        <!-- Modern Header Section -->
        <div class="modern-header" data-aos="fade-down">
            <div class="header-content">
                <div class="page-title-section">
                    <h4>Student Improvement Course Registration</h4>
                    <p class="page-subtitle">Manage improvement course registration for students</p>
                </div>
                <div class="breadcrumb-section">
                    <nav class="modern-breadcrumb">
                        <a href="{{ route('dashboard') }}" class="breadcrumb-item">
                            <i class="material-icons-round">home</i>
                            <span>Home</span>
                        </a>
                        <span class="breadcrumb-separator">/</span>
                        <span class="breadcrumb-item active">Student Improvement Course Registration</span>
                    </nav>
                </div>
            </div>
        </div>

        <!-- Alert Messages -->
        <div class="row">
            <div class="col-12">
                @if (session()->has('success_message'))
                    <div class="alert alert-success" data-aos="fade-down">
                        <i class="material-icons-round" style="vertical-align: middle; margin-right: 8px;">check_circle</i>
                        {{ session()->get('success_message') }}
                    </div>
                @endif

                @if (session()->has('error_message'))
                    <div class="alert alert-danger" data-aos="fade-down">
                        <i class="material-icons-round" style="vertical-align: middle; margin-right: 8px;">error</i>
                        {{ session()->get('error_message') }}
                    </div>
                @endif

                @if (session()->has('error_message2'))
                    <div class="alert alert-danger" data-aos="fade-down">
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
                        <p class="card-subtitle-modern">Find student by ID to manage improvement course registration</p>
                    </div>
                </div>
            </div>

            <div class="card-body-modern">
                <form action="{{ route('/studentcenter/course/registration/improvement') }}" method="GET">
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
                                <strong>{{ isset($class_code) ? $class_code : '' }}
                                    @if (isset($get_semester))
                                        ({{ $get_semester->semester_name }})
                                    @endif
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
                                @if($offer_type_exists)
                                    <br><span style="color: white; background: var(--danger); padding: 2px 8px; border-radius: 4px; font-weight: 600;">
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
                }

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
                            <h3 class="card-title-modern">Registration Status</h3>
                            <p class="card-subtitle-modern">Current course registration information</p>
                        </div>
                    </div>
                </div>
                <div class="card-body-modern">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="status-info">
                                @if (isset($course_offering_info->reg_start_date))
                                    @if (date('Y-m-d', strtotime($course_offering_info->reg_start_date)) > date('Y-m-d'))
                                        @php
                                            $start_time = \Carbon\Carbon::now();
                                            $finish_time = \Carbon\Carbon::parse($course_offering_info->reg_start_date);
                                            $v_days = $start_time->diffInDays($finish_time, false);
                                        @endphp
                                        <div class="status-badge status-badge-info">
                                            <i class="material-icons-round">schedule</i>
                                            COURSES REGISTRATION WILL START SOON
                                        </div>
                                        <p class="mt-2" style="color: var(--dark); font-weight: 500;">
                                            '{{ $v_days }}' Days to go for New Courses Registration
                                        </p>
                                    @else
                                        @if ($v_days > 0)
                                            <div class="status-badge status-badge-info">
                                                <i class="material-icons-round">check_circle</i>
                                                COURSES REGISTRATION IS OPEN
                                            </div>
                                            <p class="mt-2" style="color: var(--dark); font-weight: 500;">
                                                '{{ $v_days }}' Days Left to Register New Courses
                                            </p>
                                        @else
                                            <div class="status-badge" style="background: linear-gradient(135deg, var(--danger) 0%, #c53030 100%);">
                                                <i class="material-icons-round">block</i>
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

                    <div class="row mt-4">
                        <div class="col-md-4">
                            <div class="status-badge">
                                <i class="material-icons-round">receipt</i>
                                Offer ID = {{ isset($course_offering_info->offer_id) ? $course_offering_info->offer_id : '' }}
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="status-badge">
                                <i class="material-icons-round">category</i>
                                Offer Type = {{ isset($course_offering_info->offer_type) ? $course_offering_info->offer_type : '' }}
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="status-badge">
                                <i class="material-icons-round">map</i>
                                Mapping ID = {{ $get_mapping_id->mapping_id }}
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
                                    <p class="card-subtitle-modern">Currently enrolled courses for improvement</p>
                                </div>
                            </div>
                        </div>
                        <div class="card-body-modern">
                            <form action="{{ url('/go/course/registration/delete') }}" method="POST">
                                @csrf
                                <input type="hidden" name="student_id_5" value="{{ encrypt($student_id) }}">

                                <div class="row mb-3">
                                    <div class="col-md-12">
                                        @if ($course_registeration_div_show == true)
                                            <button type="submit" class="btn-danger-modern">
                                                <i class="material-icons-round">delete</i>
                                                Delete Selected Courses
                                            </button>
                                        @endif
                                    </div>
                                </div>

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
                                                    $std_register_courses = DB::select(
                                                        "SELECT
                                                            a.student_id,
                                                            a.offer_no,
                                                            a.offer_id,
                                                            a.course_id,
                                                            a.trans_date,
                                                            (SELECT course_title FROM courses WHERE course_id = (SELECT course_id FROM course_offering_detail WHERE offer_no = a.offer_no)) AS course_title,
                                                            (SELECT CAST(credit_hrs AS DECIMAL(10,2)) FROM courses WHERE course_id = (SELECT course_id FROM course_offering_detail WHERE offer_no = a.offer_no)) AS crhrs,
                                                            (SELECT section FROM course_offering_detail WHERE offer_no = a.offer_no) AS section,
                                                            (SELECT semester_name FROM semesters WHERE semester_id = a.semester_id) AS semester,
                                                            (SELECT emp_name FROM employees WHERE emp_id = (SELECT emp_id FROM course_offering_detail WHERE offer_no = a.offer_no)) AS lecturar,
                                                            (SELECT GROUP_CONCAT(CONCAT(LEFT(day,3),'(',session_ids,')') ORDER BY day SEPARATOR ', ') FROM course_offering_timetable WHERE offer_no = a.offer_no) AS timetable,
                                                            a.detail_account_id,
                                                            a.amount,
                                                            a.status,
                                                            (SELECT COUNT(*) FROM student_attendance WHERE offer_no = a.offer_no AND student_id = a.student_id) AS att,
                                                            (SELECT COUNT(*) FROM students_exams WHERE offer_no = a.offer_no AND student_id = a.student_id) AS exam
                                                        FROM student_course_registeration a
                                                        WHERE a.student_id = ?
                                                          AND a.offer_no IN (SELECT offer_no FROM course_offering_detail WHERE base_offer_id = ?)
                                                        ORDER BY course_title",
                                                        [$student_id, $course_offering_info->offer_id]
                                                    );
                                                    $std_register_courses = fetchLowercaseResults($std_register_courses);
                                                } else {
                                                    $std_register_courses = [];
                                                }

                                                $credit_h_total = 0;
                                                $amount_total = 0;
                                            @endphp

                                            @forelse ($std_register_courses as $key => $item)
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
                                                    <td>{{ $item->course_title }}</td>
                                                    <td>{{ $item->crhrs }}</td>
                                                    <td>{{ $item->section }}</td>
                                                    <td>{{ $item->timetable }}</td>
                                                    <td>{{ number_format($item->amount) }}</td>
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

                @if ($course_registeration_div_show == true)
                    <!-- Available Improvement Courses Card -->
                    <div class="col-lg-6" data-aos="fade-up">
                        <div class="course-card">
                            <div class="course-header">
                                <div class="card-header-content">
                                    <div class="card-header-icon">
                                        <i class="material-icons-round">school</i>
                                    </div>
                                    <div>
                                        <h3 class="card-title-modern">Available Improvement Courses</h3>
                                        <p class="card-subtitle-modern">Register new courses for improvement</p>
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
                                            <button type="submit" class="btn-success-modern">
                                                <i class="material-icons-round">add_circle</i>
                                                Register Selected Courses Now
                                            </button>
                                        </div>
                                    </div>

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
                                                    $improvement_course_reg_list = DB::select(
    "SELECT
        (SELECT program_short_name FROM programs WHERE program_id = (SELECT program_id FROM course_offering WHERE offer_id = a.offer_id)) AS type,
        course_title,
        a.offer_id,
        a.offer_no,
        a.emp_id,
        a.course_id,
        a.max_capacity,
        a.section,
        (SELECT semester_name FROM semesters WHERE semester_id = a.semester_id) AS Semester,
        IFNULL(a.max_capacity,0) - IFNULL((SELECT COUNT(*) FROM student_course_registeration WHERE offer_no = a.offer_no),0) AS Rseats,
        credit_hrs AS CrHrs,
        (SELECT CONCAT(UCASE(LEFT(emp_name,1)), SUBSTRING(emp_name,2)) FROM employees WHERE emp_id = a.emp_id) AS Lecturer
    FROM course_offering_detail a, course_offering_timetable b, courses c
    WHERE a.course_id = c.course_id
        AND a.offer_id = '".$course_offering_info->offer_id."'
        AND a.offer_no NOT IN (SELECT offer_no FROM student_course_registeration WHERE student_id = '".$student_id."')
        AND a.course_id NOT IN (SELECT course_id FROM student_course_reg_report WHERE student_id = '".$student_id."' AND base_offer_id = '".$course_offering_info->offer_id."')
        AND (c.course_title, c.credit_hrs, c.total_marks) NOT IN (SELECT course_title, credit_hrs, total_marks FROM student_course_reg_report WHERE student_id = '".$student_id."' AND base_offer_id = '".$course_offering_info->offer_id."')
        AND IFNULL(a.max_capacity,0) - IFNULL((SELECT COUNT(*) FROM student_course_registeration WHERE offer_no = a.offer_no),0) >= 1
        AND (c.course_title, c.credit_hrs, c.total_marks) IN (
            SELECT course_title, credit_hrs, total_marks
            FROM class_code_semester_courses, courses
            WHERE class_code_semester_courses.course_id = courses.course_id
                AND class_code_id = '".$std_info->class_code_id."'
                AND courses.course_id IN (
                    SELECT course_id FROM students_pass_exams WHERE student_id = '".$student_id."' AND grade IN ('D-', 'D', 'D', 'D+', 'C-', 'C', 'C+') AND course_id IS NOT NULL
                )
        )
    GROUP BY a.offer_id, a.offer_no, a.emp_id, a.course_id, c.course_title, c.credit_hrs, a.max_capacity, a.semester_id, a.section
    ORDER BY CASE WHEN a.offer_id = '".$course_offering_info->offer_id."' THEN 0 ELSE a.offer_id END, a.section, c.course_title"
);
                                                    $improvement_course_reg_list = fetchLowercaseResults($improvement_course_reg_list);
                                                @endphp

                                                @if ($improvement_course_reg_list != null)
                                                    @foreach ($improvement_course_reg_list as $key => $item)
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
                                                                        <input type="checkbox" name="checked_offer_no[]" value="{{ encrypt($item->offer_no) }}">
                                                                    </label>
                                                                    <input type="hidden" name="course_id[]" value="{{ encrypt($item->course_id) }}">
                                                                    <input type="hidden" name="offer_id[]" value="{{ encrypt($item->offer_id) }}">
                                                                </td>
                                                                <td>
                                                                    <div class="bestSellerRgt">{{ $item->type }}</div>
                                                                    <br>
                                                                    {{ $item->course_title }}
                                                                    <span class="status-badge" style="font-size: 0.7rem; padding: 4px 8px; margin-top: 4px;">
                                                                        {{ $item->offer_no }} ({{ $item->course_id }},{{ $item->semester }})
                                                                    </span>
                                                                </td>
                                                                <td>{{ $item->crhrs }}</td>
                                                                <td>{{ $item->lecturer }}</td>
                                                                <td>{{ $item->section }}</td>
                                                                <td>
                                                                    @php
                                                                        $get_timetable_data = DB::table('course_offering_timetable')
                                                                            ->where('offer_no', $item->offer_no)
                                                                            ->get();
                                                                        $get_timetable_data = fetchLowercaseResults($get_timetable_data);
                                                                    @endphp
                                                                    @foreach ($get_timetable_data as $data)
                                                                        {{ date('D', strtotime($data->day)) }} ({{ $data->session_ids }})
                                                                        @if (!$loop->last), @endif
                                                                    @endforeach
                                                                </td>
                                                            </tr>
                                                        @endif
                                                    @endforeach
                                                @else
                                                    <tr>
                                                        <td colspan="6" class="text-center py-4">
                                                            <i class="material-icons-round" style="font-size: 48px; color: var(--gray);">search_off</i>
                                                            <p class="mt-2" style="color: var(--gray);">No improvement courses available for registration</p>
                                                        </td>
                                                    </tr>
                                                @endif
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
            <div class="modal-content" style="border-radius: 16px; overflow: hidden;">
                <div class="modal-header" style="background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); color: white; border: none;">
                    <h5 class="modal-title">
                        <i class="material-icons-round" style="vertical-align: middle; margin-right: 8px;">help</i>
                        Student Course Registration Help / Guidelines
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: white;">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div style="text-align: justify; color: var(--dark); font-size: 14px; line-height: 1.6;">
                        <div class="guideline-item mb-3">
                            <strong>01-</strong> First 2-3 days of registration will allows the students to register their regular new courses.
                        </div>
                        <div class="guideline-item mb-3">
                            <strong>02-</strong> In first 2-3 days student cannot register failure courses.
                        </div>
                        <div class="guideline-item mb-3">
                            <strong>03-</strong> In first 2-3 days the course mapping facility from other discipline will also be not available.
                        </div>
                        <div class="guideline-item mb-3">
                            <strong>04-</strong> In first 2-3 days of registration regular pass students take benefit to register their new regular courses on priority basis.
                        </div>
                        <div class="guideline-item mb-3">
                            <strong>05-</strong> After 2-3 days mapping and failure courses will show and every student can register courses on first come first serve basis.
                        </div>
                        <div class="guideline-item mb-3">
                            <strong>06-</strong> Student having cgpa less than specified limit cannot register courses online.
                        </div>
                        <div class="guideline-item mb-3">
                            <strong>07-</strong> Student having cgpa less than specified limit needs to contact his/her HOD for course registration.
                        </div>
                        <div class="guideline-item mb-3">
                            <strong>08-</strong> During add and drop period student can only drop two courses.
                        </div>
                        <div class="guideline-item mb-3">
                            <strong>09-</strong> Student cannot register course which Pre Requisite not yet clear.
                        </div>
                        <div class="guideline-item mb-3">
                            <strong>10-</strong> Student cannot register courses in same days and time slot.
                        </div>
                        <div class="guideline-item mb-3">
                            <strong>11-</strong> Student cannot register more credit hrs than the limit specified.
                        </div>
                        <div class="guideline-item mb-3">
                            <strong>12-</strong> Student Cannot register courses after registration end date.
                        </div>
                        <div class="guideline-item">
                            <strong>13-</strong> To Register courses select the check boxes in front of each course and press the "Register Selected Courses Now" button.
                        </div>
                    </div>
                </div>
                <div class="modal-footer" style="border: none;">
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

        // Checkbox functionality
        $(document).ready(function() {
            $(':checkbox[name=selectAllregister_course]').click(function() {
                $('.record2').prop('checked', this.checked);
            });
        });

        // Auto-hide alerts
        $(document).ready(function() {
            $(".alert-success").delay(4000).slideUp(300);
            $(".alert-danger").delay(4000).slideUp(300);
        });
    </script>
@endsection