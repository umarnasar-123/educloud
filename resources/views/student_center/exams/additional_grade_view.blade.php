@extends('layout.main')
@section('title', 'Additional Grade Exam')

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

        .requiredstarcolor {
            color: var(--danger);
        }

        .buttondisabled {
            pointer-events: none;
            cursor: default;
            opacity: 0.6;
        }

        .profiledata,
        .t-Body-title {
            display: none;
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

        .btn-outline-modern {
            background: transparent;
            border: 2px solid var(--primary);
            color: var(--primary);
            padding: 10px 25px;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-outline-modern:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(67, 97, 238, 0.3);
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
        }

        .table-modern tbody tr {
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .table-modern tbody tr:hover {
            background: #f8f9ff;
            transform: translateX(8px);
            box-shadow: 0 4px 12px rgba(67, 97, 238, 0.1);
        }

        /* Section Cards */
        .section-card {
            background: white;
            border-radius: 16px;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            margin-bottom: 30px;
            transition: var(--transition);
        }

        .section-card:hover {
            box-shadow: var(--shadow-xl);
            transform: translateY(-3px);
        }

        .section-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
            color: white;
            padding: 20px 25px;
            position: relative;
            overflow: hidden;
        }

        .section-header-content {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .section-header-icon {
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .section-title {
            font-size: 1.3rem;
            font-weight: 600;
            margin: 0;
        }

        .section-subtitle {
            font-size: 0.9rem;
            opacity: 0.9;
            margin: 4px 0 0 0;
        }

        .section-body {
            padding: 25px;
        }

        /* Badge Styles */
        .badge-modern {
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.8rem;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .badge-primary-modern {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
        }

        .badge-warning-modern {
            background: linear-gradient(135deg, var(--warning) 0%, #f9c74f 100%);
            color: white;
        }

        .badge-danger-modern {
            background: linear-gradient(135deg, var(--danger) 0%, #c53030 100%);
            color: white;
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

        /* Summary Rows */
        .summary-row {
            background: linear-gradient(135deg, var(--success) 0%, #00a8cc 100%);
            color: white;
            font-weight: 700;
        }

        .total-row {
            background: linear-gradient(135deg, var(--dark) 0%, #2d3748 100%);
            color: white;
            font-weight: 700;
        }

        .semester-header {
            background: linear-gradient(135deg, #f8f9ff 0%, #e9ecef 100%);
            border-left: 4px solid var(--primary);
        }

        /* Edit Button */
        .btn-edit-modern {
            background: linear-gradient(135deg, #fb9678 0%, #f56565 100%);
            border: none;
            color: white;
            padding: 8px 20px;
            border-radius: 6px;
            font-weight: 500;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .btn-edit-modern:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(251, 150, 120, 0.4);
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

            .section-body {
                padding: 20px;
            }
        }
    </style>

    <div class="container-fluid py-4">
        <!-- Modern Header Section -->
        <div class="modern-header" data-aos="fade-down">
            <div class="header-content">
                <div class="page-title-section">
                    <h4>Additional Grade Exam</h4>
                    <p class="page-subtitle">Manage student additional grade exams excluded from SGPA & CGPA calculations</p>
                </div>
                <div class="breadcrumb-section">
                    <nav class="modern-breadcrumb">
                        <a href="{{ route('dashboard') }}" class="breadcrumb-item">
                            <i class="material-icons-round">home</i>
                            <span>Home</span>
                        </a>
                        <span class="breadcrumb-separator">/</span>
                        <a href="{{ route('additional-grade-list') }}" class="breadcrumb-item">
                            <span>Additional Grade Exam List</span>
                        </a>
                        <span class="breadcrumb-separator">/</span>
                        <span class="breadcrumb-item active">Additional Grade Exam</span>
                    </nav>
                </div>
            </div>
        </div>

        <!-- Info Card -->
        <div class="section-card" data-aos="fade-up">
            <div class="section-header">
                <div class="section-header-content">
                    <div class="section-header-icon">
                        <i class="material-icons-round">info</i>
                    </div>
                    <div>
                        <h3 class="section-title">Student Additional-Grade Exam</h3>
                        <p class="section-subtitle">Remove exams from SGPA & CGPA calculations while showing them in transcripts</p>
                    </div>
                </div>
            </div>
            <div class="section-body">
                <div class="alert alert-info" style="background: rgba(67, 97, 238, 0.1); border-left: 4px solid var(--primary); padding: 15px 20px; border-radius: 8px;">
                    <i class="material-icons-round" style="color: var(--primary); vertical-align: middle; margin-right: 10px;">lightbulb</i>
                    <span style="color: var(--dark);">
                        In certain situations where the student Pass or Fail Exam is going to be Additional one.
                        Additional-Grade exams will show in transcript with grade but not part of SGPA and CGPA calculation.
                    </span>
                </div>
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
                        <p class="card-subtitle-modern">Find student by ID to manage additional grade exams</p>
                    </div>
                </div>
            </div>

            <div class="card-body-modern">
                <form action="{{ route('additional-grade-list') }}" method="GET">
                    <div class="row align-items-end">
                        <div class="col-md-4">
                            <div class="form-group-modern">
                                <label class="form-label-modern">Student ID</label>
                                <input type="text" class="form-control-modern inquiry_id_check keyupupperinput"
                                    id="search_student" name="search_student" placeholder="Enter Student ID"
                                    value="{{ isset($student_id) ? $student_id : '' }}" autocomplete="off"
                                    pattern="^[0-9-( )]+$">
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
        @if ($data != null)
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
                    <i class="material-icons-round">person_off</i>
                    Student Not Found
                </div>
            @endif
        @endif

        <!-- Approved Batch Curriculum Section -->
        @if ($semester != null)
            <div class="section-card" data-aos="fade-up">
                <div class="section-header">
                    <div class="section-header-content">
                        <div class="section-header-icon">
                            <i class="material-icons-round">school</i>
                        </div>
                        <div>
                            <h3 class="section-title">Approved Batch Curriculum</h3>
                            <p class="section-subtitle">Complete semester-wise course details and grades</p>
                        </div>
                    </div>
                </div>
                <div class="section-body">
                    <div class="table-responsive">
                        <table class="table-modern">
                            @php
                                $all_tot_marks = 0;
                                $all_cr = 0;
                            @endphp

                            @foreach($semester as $val)
                                <thead>
                                    <tr>
                                        <th>Course ID</th>
                                        <th>Course Code</th>
                                        <th>Course Title</th>
                                        <th>Cr-Hrs</th>
                                        <th>Obtain Marks</th>
                                        <th>Total Marks</th>
                                        <th>Grade</th>
                                        <th>GPA</th>
                                        <th>Occurrence</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $count = 0;
                                        $tot_marks = 0;
                                        $cr = 0;
                                    @endphp

                                    <tr class="semester-header">
                                        <td colspan="10" style="padding: 20px;">
                                            <div class="badge-modern badge-primary-modern">
                                                <i class="material-icons-round">folder</i>
                                                <b>{{ $val->semester }}</b>
                                            </div>
                                        </td>
                                    </tr>

                                    @foreach($exams_list as $class_schedules)
                                        @if($class_schedules->semester == $val->semester)
                                            <tr>
                                                <td>{{ $class_schedules->course_id }}</td>
                                                <td>{{ $class_schedules->course_code }}</td>
                                                <td>{{ $class_schedules->course_title }}</td>
                                                @php
                                                    $cr += $class_schedules->credit_hrs;
                                                    $all_cr += $class_schedules->credit_hrs;
                                                @endphp
                                                <td style="font-weight: 600;">{{ $class_schedules->credit_hrs }}</td>
                                                @php
                                                    $tot_marks += $class_schedules->obtained_marks;
                                                    $all_tot_marks += $class_schedules->obtained_marks;
                                                @endphp
                                                <td style="font-weight: 600;">{{ $class_schedules->obtained_marks }}</td>
                                                <td>{{ $class_schedules->total_marks }}</td>
                                                <td>
                                                    <span class="badge-modern" style="background: rgba(76, 201, 240, 0.1); color: var(--success); padding: 4px 12px;">
                                                        {{ $class_schedules->grade }}
                                                    </span>
                                                </td>
                                                <td style="font-weight: 600;">{{ $class_schedules->gpa }}</td>
                                                <td>
                                                    <span class="badge-modern" style="background: rgba(248, 150, 30, 0.1); color: var(--warning); padding: 4px 12px;">
                                                        {{ $class_schedules->occurrence }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <form action="{{ url('studentcenter/studentexam/additional-grade-edit') }}" method="get">
                                                        @csrf
                                                        <input type="hidden" name="c_id" value="{{ $class_schedules->course_id }}">
                                                        <input type="hidden" name="c_code" value="{{ $class_schedules->course_code }}">
                                                        <input type="hidden" name="c_title" value="{{ $class_schedules->course_title }}">
                                                        <input type="hidden" name="t_marks" value="{{ $class_schedules->total_marks }}">
                                                        <input type="hidden" name="grade" value="{{ $class_schedules->grade }}">
                                                        <input type="hidden" name="gpa" value="{{ $class_schedules->gpa }}">
                                                        <input type="hidden" name="semester" value="{{ $val->semester }}">
                                                        <input type="hidden" name="cr_hrs" value="{{ $class_schedules->credit_hrs }}">
                                                        <input type="hidden" name="student_id" value="{{ $student_id }}">
                                                        <button type="submit" name="submit" class="btn-edit-modern">
                                                            <i class="material-icons-round" style="font-size: 14px; vertical-align: middle;">edit</i>
                                                            Edit
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach

                                    <tr class="summary-row">
                                        <td colspan="3" style="font-weight: 700;">Semester Total</td>
                                        <td style="font-weight: 700;">{{ number_format($cr) }}</td>
                                        <td style="font-weight: 700;">{{ $tot_marks }}</td>
                                        <td colspan="5"></td>
                                    </tr>
                                </tbody>
                            @endforeach

                            <tr class="total-row">
                                <td colspan="3" style="font-weight: 700;">GRAND TOTAL</td>
                                <td style="font-weight: 700;">{{ $all_cr }}</td>
                                <td style="font-weight: 700;">{{ $all_tot_marks }}</td>
                                <td colspan="5"></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        @endif

        <!-- Student Additional Grade Exams Section -->
        @if ($additional_grade != null)
            <div class="section-card" data-aos="fade-up">
                <div class="section-header">
                    <div class="section-header-content">
                        <div class="section-header-icon">
                            <i class="material-icons-round">assignment</i>
                        </div>
                        <div>
                            <h3 class="section-title">Student Additional Grade Exams</h3>
                            <p class="section-subtitle">Exams excluded from SGPA & CGPA calculations</p>
                        </div>
                    </div>
                </div>
                <div class="section-body">
                    <div class="table-responsive">
                        <table class="table-modern">
                            @php
                                $all_tot_marks = 0;
                                $all_cr = 0;
                            @endphp

                            <thead>
                                <tr>
                                    <th>Course ID</th>
                                    <th>Course Code</th>
                                    <th>Course Title</th>
                                    <th>Cr-Hrs</th>
                                    <th>Obtain Marks</th>
                                    <th>Total Marks</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $tot_marks = 0;
                                    $cr = 0;
                                @endphp

                                @foreach($additional_grade as $class_schedules)
                                    <tr>
                                        <td>{{ $class_schedules->course_id }}</td>
                                        <td>{{ $class_schedules->course_code }}</td>
                                        <td>{{ $class_schedules->course_title }}</td>
                                        @php
                                            $cr += $class_schedules->credit_hrs;
                                            $all_cr += $class_schedules->credit_hrs;
                                        @endphp
                                        <td style="font-weight: 600;">{{ $class_schedules->credit_hrs }}</td>
                                        @php
                                            $tot_marks += $class_schedules->obtained_marks;
                                            $all_tot_marks += $class_schedules->obtained_marks;
                                        @endphp
                                        <td style="font-weight: 600;">{{ $class_schedules->obtained_marks }}</td>
                                        <td>{{ $class_schedules->total_marks }}</td>
                                        <td>
                                            <form action="{{ url('studentcenter/studentexam/additional-grade-edit') }}" method="get">
                                                @csrf
                                                <input type="hidden" name="c_id" value="{{ $class_schedules->course_id }}">
                                                <input type="hidden" name="c_code" value="{{ $class_schedules->course_code }}">
                                                <input type="hidden" name="c_title" value="{{ $class_schedules->course_title }}">
                                                <input type="hidden" name="t_marks" value="{{ $class_schedules->total_marks }}">
                                                <input type="hidden" name="semester" value="{{ $val->semester ?? '' }}">
                                                <input type="hidden" name="cr_hrs" value="{{ $class_schedules->credit_hrs }}">
                                                <input type="hidden" name="student_id" value="{{ $student_id }}">
                                                <button type="submit" name="submit" class="btn-edit-modern">
                                                    <i class="material-icons-round" style="font-size: 14px; vertical-align: middle;">edit</i>
                                                    Edit
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach

                                <tr class="summary-row">
                                    <td colspan="3" style="font-weight: 700;">Total</td>
                                    <td style="font-weight: 700;">{{ number_format($cr) }}</td>
                                    <td style="font-weight: 700;">{{ $tot_marks }}</td>
                                    <td colspan="2"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection

@section('script')
    <!-- External Script Libraries -->
    <script src="{{ asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/sweetalert2/dist/sweetalert2.min.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <!-- Additional Scripts -->
    <script src="{{ asset('/public/assets/node_modules/popper/popper.min.js') }}"></script>
    <script src="{{ asset('/public/assets/node_modules/bootstrap/dist/js/bootstrap.min.js') }}"></script>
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

        // Show/hide profile data based on conditions
        @if (isset($show_all_view))
            @if ($show_all_view == true)
                document.addEventListener('DOMContentLoaded', function() {
                    document.querySelector('.t-Body-title').style.display = 'block';
                    document.querySelector('.profiledata').style.display = 'block';
                });
            @endif
        @endif

        // DataTable initialization
        $(document).ready(function() {
            $('.table-modern').DataTable({
                responsive: true,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                pageLength: 25,
                order: [],
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search courses...",
                    paginate: {
                        next: '<i class="material-icons-round">chevron_right</i>',
                        previous: '<i class="material-icons-round">chevron_left</i>'
                    }
                }
            });
        });

        // Additional existing JavaScript functions
        $(document).ready(function() {
            $('.singledate1').daterangepicker({
                singleDatePicker: true,
                showDropdowns: true,
                dateFormat: 'mm/dd/yy'
            });

            $('.singledate2').daterangepicker({
                singleDatePicker: true,
                showDropdowns: true
            });

            $('.clockpicker').clockpicker({
                donetext: 'Done',
            }).find('input').change(function() {
                console.log(this.value);
            });
        });
    </script>
@endsection
