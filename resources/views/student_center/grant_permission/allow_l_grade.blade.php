@extends('layout.main')
@section('title', 'Allow I-Grade To Student')

@section('main')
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

        /* Courses Section */
        .courses-section {
            margin-top: 30px;
        }

        .section-header-modern {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
            padding: 20px 25px;
            border-radius: 12px 12px 0 0;
            position: relative;
            overflow: hidden;
        }

        .section-header-modern::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.6s ease;
        }

        .courses-card:hover .section-header-modern::before {
            left: 100%;
        }

        .section-title-modern {
            font-size: 1.3rem;
            font-weight: 600;
            margin: 0;
            color: white;
        }

        .courses-card {
            background: white;
            border-radius: 12px;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            margin-bottom: 30px;
            transition: var(--transition);
        }

        .courses-card:hover {
            box-shadow: var(--shadow-xl);
            transform: translateY(-2px);
        }

        /* Table Styles */
        .table-modern {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 0 0 12px 12px;
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
        }

        .table-modern:hover {
            box-shadow: var(--shadow-md);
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

        .course-action-btn {
            background: linear-gradient(135deg, #fb9678 0%, #e74c3c 100%);
            border: none;
            color: white;
            padding: 8px 16px;
            border-radius: 6px;
            font-weight: 500;
            transition: all 0.3s ease;
            cursor: pointer;
            width: 100%;
        }

        .course-action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(251, 150, 120, 0.3);
        }

        .delete-btn {
            background: linear-gradient(135deg, var(--danger) 0%, #c53030 100%);
        }

        .delete-btn:hover {
            box-shadow: 0 4px 12px rgba(239, 35, 60, 0.3);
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
        }

        /* Stagger Animations */
        .stagger-animation > * {
            opacity: 0;
            animation: fadeInUp 0.6s ease-out forwards;
        }

        .stagger-animation > *:nth-child(1) { animation-delay: 0.1s; }
        .stagger-animation > *:nth-child(2) { animation-delay: 0.2s; }
        .stagger-animation > *:nth-child(3) { animation-delay: 0.3s; }
    </style>

    <div class="container-fluid py-4">
        <!-- Modern Header Section -->
        <div class="modern-header" data-aos="fade-down">
            <div class="header-content">
                <div class="page-title-section">
                    <h4>Allow I-Grade To Student</h4>
                    <p class="page-subtitle">Grant I-Grade permissions for student courses</p>
                </div>
                <div class="breadcrumb-section">
                    <nav class="modern-breadcrumb">
                        <a href="{{ route('dashboard') }}" class="breadcrumb-item">
                            <i class="material-icons-round">home</i>
                            <span>Home</span>
                        </a>
                        <span class="breadcrumb-separator">/</span>
                        <span class="breadcrumb-item active">Allow I-Grade</span>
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
                        <p class="card-subtitle-modern">Find student by ID to manage I-Grade permissions</p>
                    </div>
                </div>
            </div>

            <div class="card-body-modern">
                <form action="{{ route('student-grantpermission-allow_i_grade_list') }}" method="GET">
                    <div class="row align-items-end stagger-animation">
                        <div class="col-md-4">
                            <div class="form-group-modern">
                                <label class="form-label-modern">Student ID</label>
                                <input type="text" class="form-control-modern inquiry_id_check keyupupperinput"
                                       id="search_student" name="search_student" placeholder="Enter Student ID"
                                       value="{{ isset($student_id) ? $student_id : '' }}" autocomplete="off" pattern="^[0-9-( )]+$">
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

                <!-- Info Section -->
                <div class="row mt-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="col-md-12">
                        <div style="background: rgba(76, 201, 240, 0.1); border-left: 4px solid var(--success); padding: 15px 20px; border-radius: 8px;">
                            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 8px;">
                                <i class="material-icons-round" style="color: var(--success);">info</i>
                                <strong style="color: var(--dark);">About I-Grade</strong>
                            </div>
                            <p style="margin: 0; color: var(--gray); font-size: 0.9rem;">
                                This page is used to allow I-Grade to student in certain courses. I-Grade indicates incomplete coursework that needs to be completed.
                            </p>
                        </div>
                    </div>
                </div>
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

        <!-- Courses Sections -->
        @if($data != null)
            <div class="courses-section">
                <div class="row" data-aos="fade-up">
                    <!-- Current Courses Without I-Grade -->
                    <div class="col-md-6">
                        <div class="courses-card">
                            <div class="section-header-modern">
                                <div class="card-header-content">
                                    <div class="card-header-icon">
                                        <i class="material-icons-round">assignment</i>
                                    </div>
                                    <div>
                                        <h3 class="section-title-modern">Current Courses Without I-Grade</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="table-responsive">
                                @if($without_igrade_course != null)
                                    <table class="table-modern">
                                        <thead>
                                            <tr>
                                                <th>Offer No</th>
                                                <th>Course Title</th>
                                                <th>Posting Status</th>
                                                <th>Attend %age</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($without_igrade_course as $val)
                                                <tr data-aos="fade-up" data-aos-delay="{{ $loop->index * 50 }}">
                                                    <form action="{{ url('studentcenter/grantpermission/allow_i_grade_add') }}/{{ $val->offer_no }}" method="post">
                                                        @csrf
                                                        <input type="hidden" name="student_id" value="{{ $val->student_id }}">
                                                        <input type="hidden" name="offer_type" value="{{ $val->offer_type }}">
                                                        <td>
                                                            <input type="submit" class="course-action-btn" name="offer_no1" value="{{ $val->offer_no }}">
                                                        </td>
                                                        <input type="hidden" name="offer_no" value="{{ $val->offer_no }}">
                                                        <td>{{ $val->course_title }}</td>
                                                        <td>{{ $val->posting_status }}</td>
                                                        <td>{{ $val->attend_percentage }}</td>
                                                        <td>
                                                            <button type="submit" class="btn-modern" style="padding: 8px 16px;">
                                                                <i class="material-icons-round">add</i>
                                                                Allow I-Grade
                                                            </button>
                                                        </td>
                                                    </form>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                @else
                                    <div style="padding: 30px; text-align: center; color: var(--gray);">
                                        <i class="material-icons-round" style="font-size: 48px; margin-bottom: 15px;">assignment</i>
                                        <h5>No Courses Available</h5>
                                        <p>All courses already have I-Grade assigned or no courses found.</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Already Assigned I-Grade -->
                    <div class="col-md-6">
                        <div class="courses-card">
                            <div class="section-header-modern">
                                <div class="card-header-content">
                                    <div class="card-header-icon">
                                        <i class="material-icons-round">check_circle</i>
                                    </div>
                                    <div>
                                        <h3 class="section-title-modern">Assigned I-Grade Courses</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="table-responsive">
                                @if($assigned_i_grade != null)
                                    <table class="table-modern">
                                        <thead>
                                            <tr>
                                                <th>Student ID</th>
                                                <th>Offer No</th>
                                                <th>Offer Type</th>
                                                <th>Course Title</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($assigned_i_grade as $val)
                                                <tr data-aos="fade-up" data-aos-delay="{{ $loop->index * 50 }}">
                                                    <form action="{{ url('studentcenter/grantpermission/allow_i_grade_delete') }}" method="get">
                                                        @csrf
                                                        <td>{{ $val->student_id }}</td>
                                                        <td>{{ $val->offer_no }}</td>
                                                        <td>{{ $val->offer_type }}</td>
                                                        <td>{{ $val->course_title }}</td>
                                                        <input type="hidden" name="offer_no" value="{{ $val->offer_no }}">
                                                        <input type="hidden" name="student_id" value="{{ $val->student_id }}">
                                                        <td>
                                                            <button type="submit" class="course-action-btn delete-btn">
                                                                <i class="material-icons-round">delete</i>
                                                                Remove
                                                            </button>
                                                        </td>
                                                    </form>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                @else
                                    <div style="padding: 30px; text-align: center; color: var(--gray);">
                                        <i class="material-icons-round" style="font-size: 48px; margin-bottom: 15px;">check_circle</i>
                                        <h5>No I-Grade Assigned</h5>
                                        <p>No I-Grade has been assigned to any courses yet.</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection

@section('script')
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

        $(document).ready(function() {
            // Show/hide profile data based on view conditions
            @if (isset($show_all_view))
                @if ($show_all_view == true)
                    $('.t-Body-title').show();
                    $('.profiledata').show();
                @endif
            @endif

            // Initialize wizard steps styling
            $(".steps ul li:not(:first-child)").removeClass("disabled");
            $(".steps ul li:not(:first-child)").addClass("done");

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

            // Enhanced form submission with confirmation
            $('form').on('submit', function(e) {
                const $submitBtn = $(this).find('button[type="submit"], input[type="submit"]');
                
                if ($submitBtn.hasClass('course-action-btn') || $submitBtn.hasClass('delete-btn')) {
                    const action = $submitBtn.hasClass('delete-btn') ? 'remove' : 'assign';
                    const confirmed = confirm(`Are you sure you want to ${action} I-Grade for this course?`);
                    
                    if (!confirmed) {
                        e.preventDefault();
                        return;
                    }

                    // Add loading state
                    $submitBtn.prop('disabled', true);
                    const originalText = $submitBtn.html();
                    $submitBtn.html('<i class="material-icons-round">hourglass_empty</i> Processing...');

                    // Reset after 3 seconds if still processing
                    setTimeout(() => {
                        $submitBtn.prop('disabled', false);
                        $submitBtn.html(originalText);
                    }, 3000);
                }
            });

            // Auto-click Academic Detail Tab if requested
            @if (isset($_GET['academic_detail_tab']))
                $("#empForm-t-4").click();
            @endif

            // Card hover effects
            $('.search-card, .profile-card, .courses-card').hover(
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
                },
                function() {
                    $(this).css('transform', 'translateX(0)');
                }
            );

            // Auto-hide alerts after delay
            $(".alert-success, .alert-danger").delay(5000).slideUp(300);

            // Search button enhancement
            $("#searchBtn").click(function() {
                var searchInput = $("#search").val();

                if (searchInput.length > 2) {
                    $("#searchEmpForm").submit();
                } else {
                    $("#searchError").html('Type minimum 3 characters.');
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
                        $('.getsemesterclassbyprogramid').empty().append('<option value="">Select</option>');
                        $('.getclasscodebysemesterclassid').empty().append('<option value="">Select</option>');
                        $('.showclasscodes').empty().append('<option value="">Select</option>');

                        $.each(data.programs_list, function(index, programs) {
                            $('.getsemesterclassbyprogramid').append('<option value="' + programs.program_id + '">' + programs.program_short_name + '</option>');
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
                        $('.getclasscodebysemesterclassid').empty().append('<option value="">Select</option>');
                        $('.showclasscodes').empty().append('<option value="">Select</option>');

                        $.each(data.semesters_list, function(index, semesters) {
                            $('.getclasscodebysemesterclassid').append('<option value="' + semesters.semester_id + '">' + semesters.semester_name + '</option>');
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
                        $('.showclasscodes').empty().append('<option value="">Select</option>');

                        $.each(data.classcodes_list, function(index, classcodes) {
                            $('.showclasscodes').append('<option value="' + classcodes.class_code_id + '">' + classcodes.class_code + '</option>');
                        });
                    },
                    error: function(xhr, status, error) {
                        console.error('Error loading class codes:', error);
                    }
                });
            });
        });
    </script>
@endsection