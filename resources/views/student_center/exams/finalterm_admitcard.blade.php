@extends('layout.main')
@section('title', 'Issuing Final Term Admit Card')

@section('main')
    @php
        // Database queries with fetchLowercaseResults
        if (isset($student_id)) {
            $student_info = DB::table('students_enrollment_report')->where('student_id', $student_id)->first();
            $student_info = fetchLowercaseResults($student_info);

            $student_picture = DB::table('students_pictures')->where('student_id', $student_id)->first();
            $student_picture = fetchLowercaseResults($student_picture);

            if (isset($data->class_code_id)) {
                $get_class_code_data = DB::table('main_class_codes')
                    ->where('class_code_id', $data->class_code_id)
                    ->first();
                $get_class_code_data = fetchLowercaseResults($get_class_code_data);

                if (isset($get_class_code_data)) {
                    $semester_id = $get_class_code_data->semester_id;
                    $project_id = $get_class_code_data->project_id;

                    $get_semester = DB::table('semesters')->where('semester_id', $semester_id)->first();
                    $get_semester = fetchLowercaseResults($get_semester);

                    $get_project = DB::table('projects')->where('project_id', $project_id)->first();
                    $get_project = fetchLowercaseResults($get_project);
                }
            }

            $get_faculty = DB::table('all_student_active_vl')->where('student_id', $student_id)->first();
            $get_faculty = fetchLowercaseResults($get_faculty);

            if (isset($get_faculty)) {
                $get_faculty_data = DB::table('faculties')->where('faculty_id', $get_faculty->faculty_id)->first();
                $get_faculty_data = fetchLowercaseResults($get_faculty_data);
            }
        }

        use App\Models\User;
        $userRights1 = User::userhaspermission(8941);
        $userRights2 = User::userhaspermission(8942);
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

        h4.card-title {
            color: var(--primary);
            margin-bottom: 25px;
            display: inline-flex;
            align-items: center;
            font-weight: 600;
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
            background: linear-gradient(135deg, var(--success) 0%, var(--success) 100%);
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

        /* Requirements Card */
        .requirements-card {
            background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%);
            border: 2px solid #ffd43b;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 30px;
            position: relative;
            overflow: hidden;
        }

        .requirements-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: linear-gradient(135deg, var(--warning) 0%, #f9c74f 100%);
        }

        .requirements-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: #856404;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .requirement-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 12px;
            color: #856404;
            font-weight: 500;
        }

        .requirement-item i {
            color: var(--warning);
            font-size: 1.1rem;
            margin-top: 2px;
        }

        .dues-badge {
            background: linear-gradient(135deg, var(--danger) 0%, #c53030 100%);
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.9rem;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-left: 10px;
            box-shadow: 0 4px 15px rgba(239, 35, 60, 0.3);
        }

        /* Tab Styles */
        .modern-tabs {
            background: white;
            border-radius: 16px;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            margin-bottom: 30px;
        }

        .tab-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            padding: 0;
            display: flex;
            flex-wrap: wrap;
            border-bottom: none;
        }

        .tab-button {
            background: transparent;
            border: none;
            color: rgba(255, 255, 255, 0.8);
            padding: 20px 30px;
            font-size: 1rem;
            font-weight: 500;
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
            cursor: pointer;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .tab-button::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 3px;
            background: white;
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }

        .tab-button:hover {
            color: white;
            background: rgba(255, 255, 255, 0.1);
            transform: translateY(-2px);
        }

        .tab-button.active {
            color: white;
            background: rgba(255, 255, 255, 0.2);
        }

        .tab-button.active::before {
            width: 100%;
        }

        .tab-content {
            display: none;
            padding: 30px;
            animation: fadeInUp 0.5s ease-out;
        }

        .tab-content.active {
            display: block;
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

        /* Badge Styles */
        .badge-modern {
            padding: 6px 12px;
            border-radius: 15px;
            font-weight: 600;
            font-size: 0.75rem;
            text-decoration: none;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .badge-success-modern {
            background: linear-gradient(135deg, var(--success) 0%, #00a8cc 100%);
            color: white;
            box-shadow: 0 2px 8px rgba(76, 201, 240, 0.3);
        }

        .badge-primary-modern {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
            box-shadow: 0 2px 8px rgba(67, 97, 238, 0.3);
        }

        .badge-danger-modern {
            background: linear-gradient(135deg, var(--danger) 0%, #c53030 100%);
            color: white;
            box-shadow: 0 2px 8px rgba(239, 35, 60, 0.3);
        }

        .badge-modern:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        /* Semester Header */
        .semester-header {
            background: linear-gradient(135deg, var(--success) 0%, #00a8cc 100%);
            color: white;
            font-weight: 600;
            font-size: 1rem;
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

        /* No Data Message */
        .no-data-message {
            text-align: center;
            padding: 40px 20px;
            color: var(--gray);
            background: #f8f9fa;
            border-radius: 12px;
            margin: 20px 0;
        }

        .no-data-message i {
            font-size: 48px;
            margin-bottom: 15px;
            color: var(--gray);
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

            .tab-header {
                flex-direction: column;
            }

            .tab-button {
                padding: 15px 20px;
                justify-content: center;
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

            .requirements-card {
                padding: 15px;
            }
        }
    </style>

    <div class="container-fluid py-4">
        <!-- Modern Header Section -->
        <div class="modern-header" data-aos="fade-down">
            <div class="header-content">
                <div class="page-title-section">
                    <h4>Issuing Final Term Admit Card</h4>
                    <p class="page-subtitle">Manage final term examination admit cards for students</p>
                </div>
                <div class="breadcrumb-section">
                    <nav class="modern-breadcrumb">
                        <a href="{{ route('dashboard') }}" class="breadcrumb-item">
                            <i class="material-icons-round">home</i>
                            <span>Home</span>
                        </a>
                        <span class="breadcrumb-separator">/</span>
                        <span class="breadcrumb-item active">Final Term Admit Card</span>
                    </nav>
                </div>
            </div>
        </div>

        <!-- Alert Messages -->
        <div class="row">
            <div class="col-12">
                @if (session()->has('status'))
                    <div class="alert-success-modern" data-aos="fade-down">
                        <i class="material-icons-round">check_circle</i>
                        {{ session()->get('status') }}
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
                        <p class="card-subtitle-modern">Find student by ID to manage final term admit cards</p>
                    </div>
                </div>
            </div>

            <div class="card-body-modern">
                <form action="{{ route('finalterm-admitcard') }}" method="GET">
                    <div class="row align-items-end">
                        <div class="col-md-4">
                            <div class="form-group-modern">
                                <label class="form-label-modern">Student ID</label>
                                <input type="text"
                                    class="form-control-modern inquiry_id_check keyupupperinput get_search_std_id"
                                    id="search_student" name="search_student" placeholder="Enter Student ID"
                                    value="{{ isset($student_id) ? $student_id : '' }}" autocomplete="off" required>
                                @if ($errors->first('search_student'))
                                    <small class="text-danger">{{ $errors->first('search_student') }}</small>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-3">
                            <button type="submit" name="submitbtn" value="submitbtn" class="btn-modern">
                                <i class="material-icons-round">search</i>
                                Search Student
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Requirements Card -->
        @if (isset($student_id))
            <div class="requirements-card" data-aos="fade-up">
                <div class="requirements-title">
                    <i class="material-icons-round">info</i>
                    Admit Card Issuance Requirements
                </div>
                <div class="requirement-item">
                    <i class="material-icons-round">check_circle</i>
                    <span>Student dues are cleared</span>
                    <span class="dues-badge">
                        <i class="material-icons-round">account_balance_wallet</i>
                        Current Dues: {{ number_format($balance_total) }}
                    </span>
                </div>
                <div class="requirement-item">
                    <i class="material-icons-round">check_circle</i>
                    <span>Midterm exam is already announced and timetable is scheduled</span>
                </div>
                <div class="requirement-item">
                    <i class="material-icons-round">check_circle</i>
                    <span>Student has filled Course & Teacher evaluation forms</span>
                </div>
            </div>
        @endif

        <!-- Student Profile Card -->
        @if (isset($data) && $data != null)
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
                                <strong>
                                    {{ isset($get_class_code_data->class_code) ? $get_class_code_data->class_code : '' }}
                                    @if (isset($get_semester))
                                        ({{ $get_semester->semester_name }})
                                    @endif
                                    -
                                    {{ isset($get_class_code_data->class_code_id) ? $get_class_code_data->class_code_id : '' }}
                                    -
                                    {{ isset($get_project->project) ? $get_project->project : '' }}
                                    - {{ isset($get_faculty_data->faculty) ? $get_faculty_data->faculty : '' }}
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

        <!-- Main Content Tabs -->
        @if (isset($show_all_view) && $show_all_view == true)
            <div class="profiledata" data-aos="fade-up">
                <div class="modern-tabs">
                    <div class="tab-header">
                        @if ($userRights1 == true || $userRights2 == true)
                            <button class="tab-button active" onclick="openTab(event, 'finalterm_admitcard_tab')">
                                <i class="material-icons-round">assignment_turned_in</i>
                                Issuing Finalterm Admit Card
                            </button>
                        @endif

                        @if ($userRights1 == true)
                            <button class="tab-button" onclick="openTab(event, 'finalterm_admitcard_withbalance_tab')">
                                <i class="material-icons-round">account_balance_wallet</i>
                                Admit Card With Balance
                            </button>
                        @endif

                        @if ($userRights2 == true)
                            <button class="tab-button" onclick="openTab(event, 'cancel_finalterm_admitcard_tab')">
                                <i class="material-icons-round">cancel</i>
                                Cancel Admit Card
                            </button>
                        @endif
                    </div>

                    <!-- Tab 1: Issuing Finalterm Admit Card -->
                    @if ($userRights1 == true || $userRights2 == true)
                        <div id="finalterm_admitcard_tab" class="tab-content active">
                            <h4 class="card-title" style="color: var(--primary); margin-bottom: 25px;">
                                <i class="material-icons-round">assignment_turned_in</i>
                                Issuing Finalterm Admit Card
                            </h4>
                            <hr style="margin-bottom: 30px;">

                            @if ($final != null)
                                <div class="table-responsive">
                                    <table class="table-modern">
                                        @foreach ($offer as $offers)
                                            <thead>
                                                <tr class="semester-header">
                                                    <td colspan="12" style="padding: 15px 20px;">
                                                        <i class="material-icons-round"
                                                            style="vertical-align: middle; margin-right: 8px;">school</i>
                                                        {{ $offers->offer_type }}
                                                    </td>
                                                </tr>
                                            </thead>
                                            <thead>
                                                <tr>
                                                    <th>Exam ID</th>
                                                    <th>Course Title</th>
                                                    <th>TE</th>
                                                    <th>CE</th>
                                                    <th>Exam Day</th>
                                                    <th>Exam Time</th>
                                                    <th>Exam Date</th>
                                                    <th>Room</th>
                                                    <th>Final</th>
                                                    <th>Issue</th>
                                                    <th>Issue By</th>
                                                    <th>Print</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                @foreach ($final as $val)
                                                    @if ($offers->offer_type == $val->offer_type)
                                                        <tr>
                                                            <td>
                                                                <span class="badge-modern badge-success-modern">
                                                                    {{ $val->exam_id }}
                                                                </span>
                                                            </td>
                                                            <td style="font-weight: 500;">{{ $val->course_title }}</td>
                                                            <td>{{ $val->te }}</td>
                                                            <td>{{ $val->ce }}</td>
                                                            <td>{{ $val->exam_day }}</td>
                                                            <td>{{ $val->exam_time }}</td>
                                                            <td style="font-weight: 500;">
                                                                {{ isset($val->exam_date) ? date('d-M-Y', strtotime($val->exam_date)) : '-' }}
                                                            </td>
                                                            <td>{{ $val->exam_room }}</td>
                                                            <td>{{ $val->final }}</td>
                                                            <td>
                                                                @if ($val->issue != null)
                                                                    <a class="badge-modern badge-primary-modern"
                                                                        href="{{ url('/studentcenter/studentexam/finalterm-admitcard/issue') . '/' . encrypt($val->base_offer_id) . '/' . encrypt($student_id) }}">
                                                                        <i class="material-icons-round"
                                                                            style="font-size: 14px;">send</i>
                                                                        {{ $val->issue }}
                                                                    </a>
                                                                @endif
                                                            </td>
                                                            <td>{{ $val->final_admitcard_user }}</td>
                                                            <td>
                                                                @if ($val->prints != null)
                                                                    <a class="badge-modern badge-success-modern"
                                                                        href="{{ url('/studentcenter/studentexam/finalterm/admitcart/pdf') . '/' . encrypt($val->base_offer_id) . '/' . encrypt($val->exam_id) . '/' . encrypt($student_id) }}"
                                                                        target="_blank">
                                                                        <i class="material-icons-round"
                                                                            style="font-size: 14px;">print</i>
                                                                        {{ $val->prints }}
                                                                    </a>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    @endif
                                                @endforeach
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="no-data-message">
                                    <i class="material-icons-round">assignment_late</i>
                                    <h4>No Registered Courses Found</h4>
                                    <p>Sorry! No previous registered courses found against your account</p>
                                </div>
                            @endif
                        </div>
                    @endif

                    <!-- Tab 2: Issuing Finalterm Admit Card With Balance -->
                    @if ($userRights1 == true)
                        <div id="finalterm_admitcard_withbalance_tab" class="tab-content">
                            <h4 class="card-title" style="color: var(--primary); margin-bottom: 25px;">
                                <i class="material-icons-round">account_balance_wallet</i>
                                Issuing Finalterm Admit Card With Balance
                            </h4>
                            <hr style="margin-bottom: 30px;">

                            @if ($final_with_balance != null)
                                <div class="table-responsive">
                                    <table class="table-modern">
                                        @foreach ($offer as $offers)
                                            <thead>
                                                <tr class="semester-header">
                                                    <td colspan="12" style="padding: 15px 20px;">
                                                        <i class="material-icons-round"
                                                            style="vertical-align: middle; margin-right: 8px;">school</i>
                                                        {{ $offers->offer_type }}
                                                    </td>
                                                </tr>
                                            </thead>
                                            <thead>
                                                <tr>
                                                    <th>Exam ID</th>
                                                    <th>Course Title</th>
                                                    <th>TE</th>
                                                    <th>CE</th>
                                                    <th>Exam Day</th>
                                                    <th>Exam Time</th>
                                                    <th>Exam Date</th>
                                                    <th>Room</th>
                                                    <th>Final</th>
                                                    <th>Issue</th>
                                                    <th>Issue By</th>
                                                    <th>Print</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                @foreach ($final_with_balance as $val)
                                                    @if ($offers->offer_type == $val->offer_type)
                                                        <tr>
                                                            <td>
                                                                <span class="badge-modern badge-success-modern">
                                                                    {{ $val->exam_id }}
                                                                </span>
                                                            </td>
                                                            <td style="font-weight: 500;">{{ $val->course_title }}</td>
                                                            <td>{{ $val->te }}</td>
                                                            <td>{{ $val->ce }}</td>
                                                            <td>{{ $val->exam_day }}</td>
                                                            <td>{{ $val->exam_time }}</td>
                                                            <td style="font-weight: 500;">
                                                                {{ isset($val->exam_date) ? date('d-M-Y', strtotime($val->exam_date)) : '-' }}
                                                            </td>
                                                            <td>{{ $val->exam_room }}</td>
                                                            <td>{{ $val->final }}</td>
                                                            <td>
                                                                @if ($val->issue != null)
                                                                    <a class="badge-modern badge-primary-modern"
                                                                        href="{{ url('/studentcenter/studentexam/finalterm-admitcard/issue') . '/' . encrypt($val->base_offer_id) . '/' . encrypt($student_id) }}">
                                                                        <i class="material-icons-round"
                                                                            style="font-size: 14px;">send</i>
                                                                        {{ $val->issue }}
                                                                    </a>
                                                                @endif
                                                            </td>
                                                            <td>{{ $val->final_admitcard_user }}</td>
                                                            <td>
                                                                @if ($val->prints != null)
                                                                    <a class="badge-modern badge-success-modern"
                                                                        href="{{ url('/studentcenter/studentexam/finalterm/admitcart/pdf') . '/' . encrypt($val->base_offer_id) . '/' . encrypt($val->exam_id) . '/' . encrypt($student_id) }}"
                                                                        target="_blank">
                                                                        <i class="material-icons-round"
                                                                            style="font-size: 14px;">print</i>
                                                                        {{ $val->prints }}
                                                                    </a>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    @endif
                                                @endforeach
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="no-data-message">
                                    <i class="material-icons-round">assignment_late</i>
                                    <h4>No Registered Courses Found</h4>
                                    <p>Sorry! No previous registered courses found against your account</p>
                                </div>
                            @endif
                        </div>
                    @endif

                    <!-- Tab 3: Cancel Issued Finalterm Admit Card -->
                    @if ($userRights2 == true)
                        <div id="cancel_finalterm_admitcard_tab" class="tab-content">
                            <h4 class="card-title" style="color: var(--primary); margin-bottom: 25px;">
                                <i class="material-icons-round">cancel</i>
                                Cancel Issued Finalterm Admit Card
                            </h4>
                            <hr style="margin-bottom: 30px;">

                            @if ($final_cancel != null)
                                <div class="table-responsive">
                                    <table class="table-modern">
                                        @foreach ($offer as $offers)
                                            <thead>
                                                <tr class="semester-header">
                                                    <td colspan="11" style="padding: 15px 20px;">
                                                        <i class="material-icons-round"
                                                            style="vertical-align: middle; margin-right: 8px;">school</i>
                                                        {{ $offers->offer_type }}
                                                    </td>
                                                </tr>
                                            </thead>
                                            <thead>
                                                <tr>
                                                    <th>Exam ID</th>
                                                    <th>Course Title</th>
                                                    <th>TE</th>
                                                    <th>CE</th>
                                                    <th>Exam Day</th>
                                                    <th>Exam Time</th>
                                                    <th>Exam Date</th>
                                                    <th>Room</th>
                                                    <th>Final</th>
                                                    <th>Issue By</th>
                                                    <th>Cancel</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                @foreach ($final_cancel as $val)
                                                    @if ($offers->offer_type == $val->offer_type)
                                                        <tr>
                                                            <td>
                                                                <span class="badge-modern badge-success-modern">
                                                                    {{ $val->exam_id }}
                                                                </span>
                                                            </td>
                                                            <td style="font-weight: 500;">{{ $val->course_title }}</td>
                                                            <td>{{ $val->te }}</td>
                                                            <td>{{ $val->ce }}</td>
                                                            <td>{{ $val->exam_day }}</td>
                                                            <td>{{ $val->exam_time }}</td>
                                                            <td style="font-weight: 500;">
                                                                {{ isset($val->exam_date) ? date('d-M-Y', strtotime($val->exam_date)) : '-' }}
                                                            </td>
                                                            <td>{{ $val->exam_room }}</td>
                                                            <td>{{ $val->final }}</td>
                                                            <td>{{ $val->final_admitcard_user }}</td>
                                                            <td>
                                                                @if ($val->cancel != null)
                                                                    <a class="badge-modern badge-danger-modern"
                                                                        href="{{ url('/studentcenter/studentexam/finalterm-admitcard/cancel') . '/' . encrypt($val->base_offer_id) . '/' . encrypt($student_id) }}">
                                                                        <i class="material-icons-round"
                                                                            style="font-size: 14px;">block</i>
                                                                        {{ $val->cancel }}
                                                                    </a>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    @endif
                                                @endforeach
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="no-data-message">
                                    <i class="material-icons-round">assignment_late</i>
                                    <h4>No Registered Courses Found</h4>
                                    <p>Sorry! No previous registered courses found against your account</p>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        @endif
    </div>
@endsection

@section('script')
    <!-- External Script Libraries -->
    <script src="{{ asset('public/assets/node_modules/sweetalert2/dist/sweetalert2.min.js') }}"></script>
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
                    document.querySelector('.profiledata').style.display = 'block';
                });
            @endif
        @endif

        // Tab functionality
        function openTab(evt, tabName) {
            var i, tabcontent, tabbuttons;

            // Hide all tab content
            tabcontent = document.getElementsByClassName("tab-content");
            for (i = 0; i < tabcontent.length; i++) {
                tabcontent[i].classList.remove("active");
            }

            // Remove active class from all tab buttons
            tabbuttons = document.getElementsByClassName("tab-button");
            for (i = 0; i < tabbuttons.length; i++) {
                tabbuttons[i].classList.remove("active");
            }

            // Show the current tab and add active class to the button
            document.getElementById(tabName).classList.add("active");
            evt.currentTarget.classList.add("active");
        }

        // Show first tab by default
        document.addEventListener('DOMContentLoaded', function() {
            const firstTab = document.querySelector('.tab-button');
            if (firstTab) {
                firstTab.click();
            }
        });

        // Enhanced search functionality
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('search_student');
            if (searchInput) {
                searchInput.addEventListener('keypress', function(e) {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        this.form.submit();
                    }
                });
            }
        });

        // Print functionality enhancement
        function printAdmitCard(url) {
            window.open(url, '_blank', 'width=800,height=600');
        }
    </script>
@endsection
