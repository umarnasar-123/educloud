@extends('layout.main')
@section('title', 'Add Manual Exam Entry')

@section('main')
    @php
        use Carbon\Carbon;
        
        // Database queries with fetchLowercaseResults
        if (isset($student_id)) {
            $student_info = DB::table('students_enrollment_report')->where('student_id', $student_id)->first();
            $student_info = fetchLowercaseResults($student_info);
            
            $student_picture = DB::table('students_pictures')->where('student_id', $student_id)->first();
            $student_picture = fetchLowercaseResults($student_picture);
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

        .form-control-modern:read-only {
            background-color: #f8f9fa;
            color: var(--gray);
            border-color: #e9ecef;
        }

        .form-control-modern:read-only:focus {
            transform: none;
            box-shadow: none;
            border: 2px solid #e9ecef;
            background: #f8f9fa;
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

        .btn-outline-modern:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(67, 97, 238, 0.3);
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

        /* Exam Form Card */
        .exam-form-card {
            background: white;
            border-radius: 16px;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            margin-bottom: 30px;
            transition: var(--transition);
            border-left: 4px solid var(--primary);
        }

        .exam-form-card:hover {
            box-shadow: var(--shadow-xl);
            transform: translateY(-3px);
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

        .custom-select-modern {
            border: 2px solid #e9ecef;
            border-radius: 8px;
            padding: 12px 15px;
            transition: var(--transition);
            font-size: 0.9rem;
            width: 100%;
            background: white url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3e%3c/svg%3e") no-repeat right 12px center;
            background-size: 16px 12px;
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
        }

        .custom-select-modern:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
            outline: none;
            transform: translateY(-2px);
        }

        .custom-select-modern:hover {
            border-color: var(--primary-light);
            transform: translateY(-1px);
        }

        /* Input Group */
        .input-group-modern {
            position: relative;
            display: flex;
            flex-wrap: wrap;
            align-items: stretch;
            width: 100%;
        }

        .input-group-modern .form-control-modern {
            position: relative;
            flex: 1 1 auto;
            width: 1%;
            min-width: 0;
        }

        .input-group-modern-append {
            margin-left: -2px;
        }

        .input-group-text-modern {
            display: flex;
            align-items: center;
            padding: 12px 15px;
            font-size: 0.9rem;
            font-weight: 400;
            line-height: 1.6;
            color: var(--gray);
            text-align: center;
            white-space: nowrap;
            background-color: #f8f9fa;
            border: 2px solid #e9ecef;
            border-left: none;
            border-radius: 0 8px 8px 0;
            transition: var(--transition);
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

        /* Info Box */
        .info-box-modern {
            background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%);
            border: 1px solid #ffecb5;
            border-radius: 12px;
            padding: 20px;
            margin: 20px 0;
            border-left: 4px solid var(--warning);
        }

        .info-box-modern p {
            margin: 0;
            color: #856404;
            font-size: 0.9rem;
            line-height: 1.5;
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

            .form-grid {
                grid-template-columns: 1fr;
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

            .btn-modern {
                padding: 10px 20px;
                font-size: 0.9rem;
            }
        }

        /* Form Grid */
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }
    </style>

    <div class="container-fluid py-4">
        <!-- Modern Header Section -->
        <div class="modern-header" data-aos="fade-down">
            <div class="header-content">
                <div class="page-title-section">
                    <h4>Add Manual Exam Entry</h4>
                    <p class="page-subtitle">Manage student exam entries and marks manually</p>
                </div>
                <div class="breadcrumb-section">
                    <nav class="modern-breadcrumb">
                        <a href="{{ route('dashboard') }}" class="breadcrumb-item">
                            <i class="material-icons-round">home</i>
                            <span>Home</span>
                        </a>
                        <span class="breadcrumb-separator">/</span>
                        <a href="{{ route('manual-exam-list') }}" class="breadcrumb-item">
                            <span>Marksheet</span>
                        </a>
                        <span class="breadcrumb-separator">/</span>
                        <span class="breadcrumb-item active">Add Manual Exam Entry</span>
                    </nav>
                </div>
            </div>
        </div>

        <!-- Alert Messages -->
        <div class="row">
            <div class="col-12">
                @if(session()->has('success'))
                    <div class="alert-success-modern" data-aos="fade-down">
                        <i class="material-icons-round">check_circle</i>
                        {{ session()->get('success') }}
                    </div>
                @endif

                @if(session()->has('errors'))
                    <div class="alert-danger-modern" data-aos="fade-down">
                        <i class="material-icons-round">error</i>
                        {{ session()->get('errors') }}
                    </div>
                @endif
            </div>
        </div>

        <!-- Student Profile Card -->
        @if($data != null)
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

                                        $get_project = DB::table('projects')
                                            ->where('project_id', $project_id)
                                            ->first();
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

        <!-- Manual Exam Entry Form -->
        <div class="exam-form-card" data-aos="fade-up">
            <div class="card-header-modern">
                <div class="card-header-content">
                    <div class="card-header-icon">
                        <i class="material-icons-round">assignment</i>
                    </div>
                    <div>
                        <h3 class="card-title-modern">Manual Exam Entry</h3>
                        <p class="card-subtitle-modern">Add student exam marks without Offer No</p>
                    </div>
                </div>
            </div>

            <div class="card-body-modern">
                <!-- Info Box -->
                <div class="info-box-modern" data-aos="fade-up">
                    <p>
                        <i class="material-icons-round" style="vertical-align: middle; margin-right: 8px;">info</i>
                        This page is used to add student marks without Offer No. You cannot update or delete previous records.
                        Recent entry in one day time period is available for updation and deletion.
                    </p>
                </div>

                <form action="{{ url('studentcenter/studentexam/store-manual-exam') }}" method="POST" data-aos="fade-up">
                    @csrf
                    <input type="hidden" name="student_id" value="{{ $student_id }}">
                    
                    <?php $today_date = Carbon::now(); ?>

                    <div class="form-grid">
                        <!-- Course Title -->
                        <div class="form-group-modern">
                            <label class="form-label-modern">Course Title <span class="requiredstarcolor">*</span></label>
                            <select class="custom-select-modern" name="course_title" required>
                                <option value="">--- Choose Course ---</option>
                                @foreach($course_title as $class)
                                    <option value="{{ $class->course_id }}">{{ $class->course_title }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Offer No -->
                        <div class="form-group-modern">
                            <label class="form-label-modern">Offer No</label>
                            <input type="text" class="form-control-modern" readonly name="offer_no" value="">
                        </div>

                        <!-- Offer Type -->
                        <div class="form-group-modern">
                            <label class="form-label-modern">Offer Type</label>
                            <input type="text" class="form-control-modern" readonly name="offer_type" value="">
                        </div>

                        <!-- Semester -->
                        <div class="form-group-modern">
                            <label class="form-label-modern">Semester <span class="requiredstarcolor">*</span></label>
                            <select class="custom-select-modern" name="semester_id" required>
                                <option value="">--- Choose Semester ---</option>
                                @foreach($semester as $class)
                                    <option value="{{ $class->semester_id }}">{{ $class->semester_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Entry Date -->
                        <div class="form-group-modern">
                            <label class="form-label-modern">Entry Date</label>
                            <input type="text" class="form-control-modern" readonly name="entry_date" value="{{ \Carbon\Carbon::parse($today_date)->format('j F, Y') }}">
                        </div>

                        <!-- Exam Date -->
                        <div class="form-group-modern">
                            <label class="form-label-modern">Exam Date</label>
                            <div class="input-group-modern">
                                <input type="text" class="form-control-modern singledate1" name="exam_date" value="{{ \Carbon\Carbon::parse($today_date)->format('j F, Y') }}">
                                <div class="input-group-modern-append">
                                    <span class="input-group-text-modern">
                                        <i class="material-icons-round">calendar_today</i>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Entry User -->
                        <div class="form-group-modern">
                            <label class="form-label-modern">Entry User</label>
                            <input type="text" class="form-control-modern" readonly name="entry_user" value="{{ $emp_id }}">
                        </div>

                        <!-- Obtain Marks -->
                        <div class="form-group-modern">
                            <label class="form-label-modern">Obtain Marks</label>
                            <input type="text" class="form-control-modern" name="obtain_marks" value="" placeholder="Enter obtained marks">
                        </div>

                        <!-- Total Marks -->
                        <div class="form-group-modern">
                            <label class="form-label-modern">Total Marks</label>
                            <input type="text" class="form-control-modern" name="total_marks" value="" placeholder="Enter total marks">
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="form-group-modern" style="margin-top: 30px;">
                        <button type="submit" name="submitbtn" value="submitbtn" class="btn-modern">
                            <i class="material-icons-round">add_circle</i>
                            Add New Exam Entry
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <!-- External Script Libraries -->
    <script src="{{ asset('public/assets/node_modules/sweetalert2/dist/sweetalert2.min.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <!-- Additional Scripts -->
    <script src="{{ asset('/public/assets/node_modules/popper/popper.min.js') }}"></script>
    <script src="{{ asset('/public/assets/node_modules/bootstrap/dist/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/moment/moment.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/bootstrap-daterangepicker/daterangepicker.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/bootstrap-datepicker/bootstrap-datepicker.min.js') }}"></script>

    <script>
        // Initialize AOS
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true
        });

        // Date picker initialization
        $(document).ready(function() {
            $('.singledate1').daterangepicker({
                singleDatePicker: true,
                showDropdowns: true,
                autoUpdateInput: true,
                locale: {
                    format: 'DD MMMM, YYYY'
                }
            });

            // Form validation and enhancement
            $('form').on('submit', function(e) {
                let isValid = true;
                
                // Validate required fields
                $(this).find('select[required], input[required]').each(function() {
                    if (!$(this).val()) {
                        isValid = false;
                        $(this).addClass('error');
                        toastr.error('Please fill all required fields');
                    } else {
                        $(this).removeClass('error');
                    }
                });

                if (!isValid) {
                    e.preventDefault();
                    return false;
                }

                // Show loading state
                $('button[type="submit"]').html('<i class="material-icons-round">hourglass_empty</i> Adding Exam...');
                $('button[type="submit"]').prop('disabled', true);
            });

            // Real-time form validation
            $('select[required], input[required]').on('change keyup', function() {
                if ($(this).val()) {
                    $(this).removeClass('error');
                    $(this).addClass('success');
                } else {
                    $(this).removeClass('success');
                }
            });

            // Enhance select elements
            $('.custom-select-modern').each(function() {
                $(this).wrap('<div class="select-wrapper"></div>');
            });
        });

        // Additional functionality for manual exam entry
        document.addEventListener('DOMContentLoaded', function() {
            // Auto-calculate percentage if both marks are entered
            const obtainMarksInput = document.querySelector('input[name="obtain_marks"]');
            const totalMarksInput = document.querySelector('input[name="total_marks"]');

            function calculatePercentage() {
                const obtainMarks = parseFloat(obtainMarksInput.value);
                const totalMarks = parseFloat(totalMarksInput.value);
                
                if (obtainMarks && totalMarks && totalMarks > 0) {
                    const percentage = (obtainMarks / totalMarks) * 100;
                    // You can display this somewhere or use it for validation
                    console.log('Percentage:', percentage.toFixed(2) + '%');
                }
            }

            if (obtainMarksInput && totalMarksInput) {
                obtainMarksInput.addEventListener('input', calculatePercentage);
                totalMarksInput.addEventListener('input', calculatePercentage);
            }

            // Show/hide profile data based on conditions
            @if (isset($show_all_view))
                @if ($show_all_view == true)
                    document.querySelector('.t-Body-title').style.display = 'block';
                @endif
            @endif
        });
    </script>
@endsection