@extends('layout.main')
@section('title', 'Student All Registered Courses')

@section('main')
    @php
        // Database Queries with fetchLowercaseResults
        if (isset($student_id)) {
            $student_info = DB::table('students_enrollment_report')->where('student_id', $student_id)->first();
            $student_info = fetchLowercaseResults($student_info);
            
            if (isset($student_id)) {
                $student_picture = DB::table('students_pictures')
                    ->where('student_id', $student_id)
                    ->first();
                $student_picture = fetchLowercaseResults($student_picture);
            }
            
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

        /* Content Cards */
        .content-card {
            background: white;
            border-radius: 16px;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            margin-bottom: 30px;
            transition: var(--transition);
            border-left: 4px solid var(--primary);
            transform: translateY(0);
        }

        .content-card:hover {
            box-shadow: var(--shadow-xl);
            transform: translateY(-3px);
        }

        .content-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 20px 25px;
            position: relative;
            overflow: hidden;
        }

        .content-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.6s ease;
        }

        .content-card:hover .content-header::before {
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
            margin-bottom: 0;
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

        /* Badge Styles */
        .badge-modern {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.8rem;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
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

    
    </style>

    <div class="container-fluid py-4">
        <!-- Modern Header Section -->
        <div class="modern-header" data-aos="fade-down">
            <div class="header-content">
                <div class="page-title-section">
                    <h4>Student All Registered Courses</h4>
                    <p class="page-subtitle">Comprehensive view of student course registrations and academic records</p>
                </div>
                <div class="breadcrumb-section">
                    <nav class="modern-breadcrumb">
                        <a href="{{ route('dashboard') }}" class="breadcrumb-item">
                            <i class="material-icons-round">home</i>
                            <span>Home</span>
                        </a>
                        <span class="breadcrumb-separator">/</span>
                        <span class="breadcrumb-item active">Student All Registered Courses</span>
                    </nav>
                </div>
            </div>
        </div>

        <!-- Alert Messages -->
        <div class="row">
            <div class="col-12">
                @if (session()->has('success'))
                    <div class="alert alert-success" data-aos="fade-down">
                        <i class="material-icons-round" style="vertical-align: middle; margin-right: 8px;">check_circle</i>
                        {{ session()->get('success') }}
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
                        <p class="card-subtitle-modern">Find student by ID to view registered courses</p>
                    </div>
                </div>
            </div>

            <div class="card-body-modern">
                <form action="{{ route('studentcenter/registered/courses_view') }}" method="GET">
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
                                <strong>{{ isset($class_code) ? $class_code : '' }}
                                    @if (isset($get_semester))
                                        ({{ $get_semester->semester_name }})
                                    @endif
                                    - {{ isset($class_code_id) ? $class_code_id : '' }} -
                                    {{ isset($get_project->project) ? $get_project->project : '' }}
                                    - {{ $faculty_name ?? '' }}
                                </strong><br>
                                {{ isset($data->admission_status) ? $data->admission_status : '' }}
                                ({{ isset($data->status) ? $data->status : '' }})
                                Hostel ({{ isset($data->hostel_status) ? $data->hostel_status : '' }}
                                {{ isset($data->hostel_dropped_date) ? date('d-M-Y', strtotime($data->hostel_dropped_date)) : '' }})
                                Transport ({{ isset($data->transport_status) ? $data->transport_status : '' }}
                                {{ isset($data->transport_dropped_date) ? date('d-M-Y', strtotime($data->transport_dropped_date)) : '' }})
                                
                                @php
                                    // Fetch course offering info with fetchLowercaseResults
                                    $course_offering_info = DB::table('course_offering')
                                        ->where('project_id', $data->project_id)
                                        ->where('program_id', $data->program_id)
                                        ->orderby('offer_id', 'desc')
                                        ->first();
                                    $course_offering_info = fetchLowercaseResults($course_offering_info);

                                    // Check if offer_type exists in freeze_semester_students table with fetchLowercaseResults
                                    $offer_type_exists = DB::table('freeze_semester_students')
                                        ->where('offer_type', $course_offering_info->offer_type ?? '')
                                        ->where('student_id', $data->student_id)
                                        ->exists();
                                @endphp
                                @if ($offer_type_exists)
                                    <br><span style="color: white; font-weight: 600; background: var(--danger); padding: 2px 8px; border-radius: 4px;">
                                        Freeze: ({{ $course_offering_info->offer_type ?? '' }})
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

        <!-- All Registered Courses -->
        @if (isset($show_all_view) && $show_all_view == true)
            <div class="content-card profiledata" data-aos="fade-up">
                <div class="content-header">
                    <div class="card-header-content">
                        <div class="card-header-icon">
                            <i class="material-icons-round">library_books</i>
                        </div>
                        <div>
                            <h3 class="card-title-modern">All Registered Courses</h3>
                            <p class="card-subtitle-modern">Complete history of student course registrations</p>
                        </div>
                    </div>
                </div>

                <div class="card-body-modern">
                    <form action="{{ url('save_std_attendance') }}" method="POST">
                        @csrf
                        <div class="table-responsive">
                            @php
                                $cd = DB::select(
                                    "select DISTINCT base_offer_id,
                                    (select offer_type from course_offering where offer_id=a.base_offer_id) as Offer_type
                                    from STUDENT_COURSE_REGISTERATION a
                                    where student_id='" . $student_id . "'
                                    order by base_offer_id desc"
                                );
                                $cd = fetchLowercaseResults($cd);
                                $all_sum = 0;
                                $all_cr = 0;
                            @endphp

                            @foreach ($cd as $c)
                                <table class="table-modern mb-4">
                                    <thead>
                                        <tr>
                                            <th>Offer No</th>
                                            <th>Offer ID</th>
                                            <th>Course ID</th>
                                            <th>Course Title</th>
                                            <th>Cr-Hrs</th>
                                            <th>Teacher</th>
                                            <th>Amount</th>
                                            <th>Section</th>
                                            <th>Registration Date</th>
                                            <th>Reg type</th>
                                            <th>Reg By</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr class="bg-primary text-white">
                                            <td colspan="11">
                                                <span class="badge-modern">
                                                    <i class="material-icons-round" style="font-size: 16px; vertical-align: middle;">bookmark</i>
                                                    {{ $c->offer_type }}
                                                </span>
                                            </td>
                                        </tr>

                                        @php
                                            $offer_type = DB::select(
                                                "select
                                                course_id,
                                                offer_id,
                                                base_offer_id,
                                                (select offer_type from course_offering where offer_id=a.base_offer_id) as Offer_type,
                                                (select course_title from courses where course_id=a.course_id) course_title,
                                                (select credit_hrs from courses where course_id=a.course_id) CrHrs,
                                                (select emp_id from course_offering_detail where offer_no=a.offer_no) Emp_id,
                                                (select section from course_offering_detail where offer_no=a.offer_no) section,
                                                (select emp_name from employees where emp_id=(select emp_id from course_offering_detail where offer_no=a.offer_no)) LECTURER,
                                                offer_no,
                                                amount,
                                                reg_type,
                                                trans_date,
                                                entry_user
                                                from STUDENT_COURSE_REGISTERATION a
                                                where student_id='" . $student_id . "'
                                                and base_offer_id in (select offer_id from all_offerings)
                                                order by nvl(base_offer_id,0) desc,course_title"
                                            );
                                            $offer_type = fetchLowercaseResults($offer_type);
                                            $sum = 0;
                                            $cr = 0;
                                        @endphp

                                        @foreach ($offer_type as $class_schedules)
                                            @if ($class_schedules->offer_type == $c->offer_type)
                                                <tr title="{{ $class_schedules->offer_type }}">
                                                    <td>{{ $class_schedules->offer_no }}</td>
                                                    <td>{{ $class_schedules->offer_id }}</td>
                                                    <td>{{ $class_schedules->course_id }}</td>
                                                    <td>{{ $class_schedules->course_title }}</td>
                                                    @php
                                                        $cr += $class_schedules->crhrs;
                                                        $all_cr += $class_schedules->crhrs;
                                                    @endphp
                                                    <td>{{ $class_schedules->crhrs }}</td>
                                                    <td>{{ $class_schedules->lecturer }}</td>
                                                    @php
                                                        $sum += $class_schedules->amount;
                                                        $all_sum += $class_schedules->amount;
                                                    @endphp
                                                    <td>{{ $class_schedules->amount }}</td>
                                                    <td>{{ $class_schedules->section }}</td>
                                                    <td>{{ date('d-M-Y', strtotime($class_schedules->trans_date)) }}
                                                        ({{ date('H:i:s', strtotime($class_schedules->trans_date)) }})
                                                    </td>
                                                    <td>{{ $class_schedules->reg_type }}</td>
                                                    @php
                                                        $entryUserName = null;
                                                        if (is_numeric($class_schedules->entry_user)) {
                                                            $entryUser = DB::table('employees')
                                                                ->where('emp_id', $class_schedules->entry_user)
                                                                ->first();
                                                            $entryUser = fetchLowercaseResults($entryUser);
                                                            $entryUserName = $entryUser->emp_name ?? 'N/A';
                                                        } else {
                                                            $entryUserName = 'Self-registered by the student.';
                                                        }
                                                    @endphp
                                                    <td>{{ $entryUserName }}</td>
                                                </tr>
                                            @endif
                                        @endforeach
                                        <tr class="bg-cyan text-white">
                                            <td colspan="4" style="font-weight: 700; text-align: right;">Offer Total:</td>
                                            <td style="font-weight: 700;"><b>{{ number_format($cr) }}</b></td>
                                            <td></td>
                                            <td style="font-weight: 700;"><b>{{ number_format($sum) }}</b></td>
                                            <td colspan="4"></td>
                                        </tr>
                                    </tbody>
                                </table>
                            @endforeach

                            <!-- Grand Total -->
                            <table class="table-modern">
                                <tbody>
                                    <tr class="bg-dark text-white">
                                        <td colspan="4" style="font-weight: 700; text-align: right;">Grand Total:</td>
                                        <td style="font-weight: 700;"><b>{{ number_format($all_cr) }}</b></td>
                                        <td></td>
                                        <td style="font-weight: 700;"><b>{{ number_format($all_sum) }}</b></td>
                                        <td colspan="4"></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Account Ledger -->
            <div class="content-card profiledata" data-aos="fade-up">
                <div class="content-header">
                    <div class="card-header-content">
                        <div class="card-header-icon">
                            <i class="material-icons-round">account_balance</i>
                        </div>
                        <div>
                            <h3 class="card-title-modern">Account Ledger</h3>
                            <p class="card-subtitle-modern">Financial transaction history</p>
                        </div>
                    </div>
                </div>

                <div class="card-body-modern">
                    <div class="table-responsive">
                        <table class="table-modern">
                            <thead>
                                <tr>
                                    <th>Trans Date</th>
                                    <th>Trans ID</th>
                                    <th>Offer Type</th>
                                    <th>Semester</th>
                                    <th>Narration</th>
                                    <th>Account</th>
                                    <th>Dr</th>
                                    <th>Cr</th>
                                    <th>Balance</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($account_ledger as $al)
                                    <tr>
                                        <td>{{ date('d-M-y', strtotime($al->transaction_date)) }}</td>
                                        <td>{{ $al->transaction_id }}</td>
                                        <td>{{ $al->offer_type }}</td>
                                        <td>{{ $al->class }}</td>
                                        <td>{{ $al->narration }}</td>
                                        <td>{{ $al->account }}</td>
                                        <td>{{ $al->dr }}</td>
                                        <td>{{ $al->cr }}</td>
                                        <td>{{ $al->balance }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Batch Wise Approved Curriculum -->
            <div class="content-card profiledata" data-aos="fade-up">
                <div class="content-header">
                    <div class="card-header-content">
                        <div class="card-header-icon">
                            <i class="material-icons-round">school</i>
                        </div>
                        <div>
                            <h3 class="card-title-modern">Batch Wise Approved Curriculum</h3>
                            <p class="card-subtitle-modern">Complete course curriculum for the batch</p>
                        </div>
                    </div>
                </div>

                <div class="card-body-modern">
                    <div class="table-responsive">
                        <table class="table-modern">
                            <thead>
                                <tr>
                                    <th>Course ID</th>
                                    <th>Course Code</th>
                                    <th>Course Title</th>
                                    <th>CrHrs</th>
                                    <th>TMarks</th>
                                    <th>Prereq</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($batch_wise as $category => $courses)
                                    <tr class="bg-cyan text-white">
                                        <td colspan="6">
                                            <strong>
                                                @if (str_contains($category, '50'))
                                                    Electives
                                                @else
                                                    {{ $category }}
                                                @endif
                                            </strong>
                                        </td>
                                    </tr>
                                    @foreach ($courses as $course)
                                        <tr>
                                            <td>{{ $course->course_id }}</td>
                                            <td>{{ $course->course_code }}</td>
                                            <td>{{ $course->course_title }}</td>
                                            <td>{{ $course->credit_hrs }}</td>
                                            <td>{{ $course->total_marks }}</td>
                                            <td>{{ $course->prerequisites }}</td>
                                        </tr>
                                    @endforeach
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Batch Grade Criteria -->
            <div class="content-card profiledata" data-aos="fade-up">
                <div class="content-header">
                    <div class="card-header-content">
                        <div class="card-header-icon">
                            <i class="material-icons-round">grading</i>
                        </div>
                        <div>
                            <h3 class="card-title-modern">Batch Grade Criteria</h3>
                            <p class="card-subtitle-modern">Grading system and criteria</p>
                        </div>
                    </div>
                </div>

                <div class="card-body-modern">
                    <div class="table-responsive">
                        <table class="table-modern">
                            <thead>
                                <tr>
                                    <th>Min Grade</th>
                                    <th>Max Grade</th>
                                    <th>Grade</th>
                                    <th>GPA</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($batch_grade as $bg)
                                    <tr>
                                        <td>{{ $bg->min_grade }}</td>
                                        <td>{{ $bg->max_grade }}</td>
                                        <td>{{ $bg->grade }}</td>
                                        <td>{{ $bg->gpa }}</td>
                                    </tr>
                                @endforeach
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
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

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
                    document.querySelectorAll('.profiledata').forEach(function(el) {
                        el.style.display = 'block';
                    });
                });
            @endif
        @endif

        // Form validation and auto-hide alerts
        $(document).ready(function() {
            $(".alert-success").delay(4000).slideUp(300);
            $(".alert-danger").delay(4000).slideUp(300);

            // Initialize DataTable
            $('#example23').DataTable({
                responsive: true,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass(
                'btn btn-primary mr-1');

            // Date picker initialization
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