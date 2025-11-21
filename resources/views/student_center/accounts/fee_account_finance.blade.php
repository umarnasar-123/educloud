@extends('layout.main')
@section('title', 'Student Fee Accounts')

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

        /* Tabs Modern Styling */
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
            overflow-x: auto;
        }

        .tab-button {
            background: transparent;
            border: none;
            padding: 15px 25px;
            font-weight: 500;
            color: var(--gray);
            transition: var(--transition);
            cursor: pointer;
            position: relative;
            white-space: nowrap;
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
            background: white;
            border-bottom: 3px solid var(--primary);
        }

        .tab-button.active::after {
            content: '';
            position: absolute;
            bottom: -1px;
            left: 0;
            width: 100%;
            height: 3px;
            background: var(--primary);
            border-radius: 3px 3px 0 0;
        }

        .tab-content {
            display: none;
            padding: 25px;
            animation: fadeInUp 0.5s ease-out;
        }

        .tab-content.active {
            display: block;
        }

        /* Table Modern Styling */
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
            font-size: 0.85rem;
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

        /* Balance Card */
        .balance-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: var(--shadow-sm);
            border-left: 4px solid var(--success);
            transition: var(--transition);
        }

        .balance-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-md);
        }

        .balance-amount {
            font-size: 1.8rem;
            font-weight: 600;
            color: var(--success);
            margin: 10px 0;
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

        /* No Record Error Message */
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

        /* Modal Modern Styling */
        .modal-content-modern {
            border-radius: 16px;
            border: none;
            box-shadow: var(--shadow-xl);
            overflow: hidden;
        }

        .modal-header-modern {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            border-bottom: none;
            padding: 20px 25px;
        }

        .modal-body-modern {
            padding: 25px;
            background: #f8f9fa;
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

        .animate-pulse {
            animation: pulse 2s infinite;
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

            .tab-navigation {
                flex-direction: column;
            }

            .tab-button {
                padding: 12px 20px;
                justify-content: center;
            }
        }

        @media (max-width: 576px) {
            .modern-header {
                padding: 20px;
            }

            .card-body-modern {
                padding: 20px;
            }

            .tab-content {
                padding: 20px;
            }
        }

        /* Hide elements initially */
        .t-Body-title {
            display: none;
        }

        .profiledata {
            display: none;
        }

        /* Custom styles for fee tables */
        .fee-table-container {
            overflow-x: auto;
            border-radius: 12px;
            box-shadow: var(--shadow-sm);
        }

        .total-row {
            background: linear-gradient(135deg, rgba(67, 97, 238, 0.1) 0%, rgba(76, 201, 240, 0.1) 100%);
            font-weight: 600;
        }

        .semester-break {
            background: linear-gradient(135deg, rgba(67, 97, 238, 0.05) 0%, rgba(76, 201, 240, 0.05) 100%);
            font-weight: 600;
            color: var(--primary);
        }
    </style>

    <div class="container-fluid py-4">
        <!-- Modern Header Section -->
        <div class="modern-header" data-aos="fade-down">
            <div class="header-content">
                <div class="page-title-section">
                    <h4>Student Fee Accounts</h4>
                    <p class="page-subtitle">Manage and view student fee accounts information</p>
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
                        <p class="card-subtitle-modern">Find student by ID to view fee accounts</p>
                    </div>
                </div>
            </div>

            <div class="card-body-modern">
                <form action="{{ route('student-fee-account-finance') }}" method="GET">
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
                        <div class="col-md-2" style="margin-bottom: 20px">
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

        <!-- Fee Accounts Tabs -->
        @if (isset($show_all_view) && $show_all_view == true)
            <div class="tabs-modern profiledata" data-aos="fade-up">
                <div class="tab-header-modern">
                    <div class="card-header-content">
                        <div class="card-header-icon">
                            <i class="material-icons-round">account_balance</i>
                        </div>
                        <div>
                            <h3 class="card-title-modern">Fee Accounts Management</h3>
                            <p class="card-subtitle-modern">View and manage student fee information</p>
                        </div>
                    </div>
                </div>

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
                        <i class="material-icons-round">description</i>
                        Fee Package
                    </button>
                    <button class="tab-button extrafeepackage_tab_class" onclick="openTab(event, 'extra_fee_pkg_tab')">
                        <i class="material-icons-round">receipt</i>
                        Extra Fee Package
                    </button>
                </div>

                <!-- Current Balance Tab -->
                <div id="curr_balance_tab" class="tab-content active">
                    <div class="balance-card" data-aos="fade-up">
                        <h4 class="section-title" style="margin-bottom: 20px;">
                            <i class="material-icons-round">account_balance_wallet</i>
                            Current Balance Summary
                        </h4>

                        @php
                            if (isset($student_id)) {
                                $std_balance_get = DB::select(
                                    "select 'Account Fee' as Description,nvl(sum(dr),0)-nvl(sum(cr),0) Balance from student_ledger_datewise where student_id='$student_id' and '$student_id' is not null",
                                );
                                $std_balance_get = fetchLowercaseResults($std_balance_get);
                            }
                        @endphp

                        <div class="fee-table-container">
                            <table class="table-modern">
                                <thead>
                                    <tr>
                                        <th align="left">Description</th>
                                        <th align="right">Balance</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>{{ isset($std_balance_get[0]->description) ? $std_balance_get[0]->description : '' }}
                                        </td>
                                        <td align="right">
                                            {{ isset($std_balance_get[0]->balance) ? number_format($std_balance_get[0]->balance) : '' }}
                                        </td>
                                    </tr>
                                    <tr class="total-row">
                                        <td><b>Total</b></td>
                                        <td align="right">
                                            <b>{{ isset($std_balance_get[0]->balance) ? number_format($std_balance_get[0]->balance) : '' }}</b>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Fee Ledger Tab -->
                <div id="fee_ledger_tab" class="tab-content">
                    <h4 class="section-title" style="margin-bottom: 20px;">
                        <i class="material-icons-round">receipt_long</i>
                        Fee Ledger Details
                    </h4>

                    <div class="fee-table-container">
                        <table class="table-modern">
                            <thead>
                                <tr>
                                    <th>Trans Date</th>
                                    <th>Trans ID</th>
                                    <th>Voucher</th>
                                    <th>Offer Type</th>
                                    <th>Semester</th>
                                    <th>Narration</th>
                                    <th>Account</th>
                                    <th align="right">Dr</th>
                                    <th align="right">Cr</th>
                                    <th align="right">Balance</th>
                                </tr>
                            </thead>
                            <tbody>
                                {{-- @php
                                    if (isset($student_id)) {
                                        $fee_ledger_list = DB::select(
                                            "
                                        select 
                                            transaction_date, transaction_id, voucher_type as type, narration,
                                            offer_type, semester_id,
                                            (select semester_name from semesters where semester_id = a.semester_id) semester,
                                            detail_account_id,
                                            (select detail_account_title from detail_chart_of_accounts where detail_account_id = a.detail_account_id) as account,
                                            dr, cr,
                                            sum(nvl(dr, 0) - nvl(cr, 0)) over (
                                                order by transaction_date asc, semester_id, transaction_id, detail_account_id, narration, offer_type, dr, cr
                                            ) as balance
                                        from student_ledger_datewise a
                                        where student_id = :student_id
                                        and offer_Type is null
                                        and :student_id is not null
                                        order by transaction_date asc
                                    ",
                                            ['student_id' => $student_id],
                                        );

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
                                @endphp --}}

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


                                {{-- @foreach ($merged_data as $data)
                                    @php
                                        $debit = $data->dr ?? 0;
                                        $credit = $data->cr ?? 0;
                                        $dr_total += $debit;
                                        $cr_total += $credit;
                                        $running_balance += $debit - $credit;
                                    @endphp
                                    <tr>
                                        <td>{{ isset($data->transaction_date) ? date('d-M-Y', strtotime($data->transaction_date)) : '-' }}</td>
                                        <td>{{ $data->transaction_id ?? '-' }}</td>
                                        <td>{{ $data->type ?? '-' }}</td>
                                        <td>{{ $data->offer_type ?? '-' }}</td>
                                        <td>{{ $data->semester ?? '-' }}</td>
                                        <td>
                                            @php
                                                $description = $data->narration;
                                                if (str_contains($data->narration, '00:00:00')) {
                                                    if (preg_match('/\d{4}-\d{2}-\d{2}/', $data->narration, $matches)) {
                                                        $formattedDate = \Carbon\Carbon::parse($matches[0])->format('d-M-Y');
                                                        $description = str_replace($matches[0] . ' 00:00:00', $formattedDate, $data->narration);
                                                    }
                                                }
                                            @endphp
                                            {{ $description }}
                                        </td>
                                        <td>{{ $data->account ?? '-' }}</td>
                                        <td align="right">{{ number_format($data->dr) ?? 0 }}</td>
                                        <td align="right">{{ number_format($data->cr) ?? 0 }}</td>
                                        <td align="right">{{ number_format($running_balance) }}</td>
                                    </tr>
                                @endforeach --}}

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
                                                    if (preg_match('/\d{4}-\d{2}-\d{2}/', $data->narration, $matches)) {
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
                                        <td colspan="10" class="text-center" style="padding:40px; color: var(--gray);">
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
                <div id="fee_pkg_tab" class="tab-content">
                    <h4 class="section-title" style="margin-bottom: 20px;">
                        <i class="material-icons-round">description</i>
                        Fee Package Details
                    </h4>

                    @php
                        if (isset($student_id)) {
                            $fee_package_list = DB::table('student_semester_fee')
                                ->where('student_id', $student_id)
                                ->orderby('semester_id', 'ASC')
                                ->get()
                                ->unique('semester_id');
                        } else {
                            $fee_package_list = [];
                        }

                        $fee_package_list = fetchLowercaseResults($fee_package_list);

                        $grandtotal = 0;
                    @endphp

                    <div class="fee-table-container">
                        <table class="table-modern">
                            @forelse ($fee_package_list as $item)
                                <tbody>
                                    <tr class="semester-break">
                                        <td colspan="4">
                                            @php
                                                $get_semester_name = DB::table('semesters')
                                                    ->where('semester_id', $item->semester_id)
                                                    ->first();
                                                $get_semester_name = fetchLowercaseResults($get_semester_name);

                                            @endphp
                                            <i class="material-icons-round"
                                                style="vertical-align: middle; margin-right: 8px;">school</i>
                                            <b>{{ $get_semester_name->semester_name }}</b>
                                        </td>
                                    </tr>
                                </tbody>
                                <thead>
                                    <tr>
                                        <th>Inst. No</th>
                                        <th>Month</th>
                                        <th>Account</th>
                                        <th align="right">Amount</th>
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
                                        // dd($show_semester_fee);
                                        if ($show_semester_fee->where('detail_account_id', 2)->isEmpty()) {
                                            // $course_data_list = DB::table('student_course_registeration')
                                            //     ->selectRaw('SUM(amount) AS total_amount')
                                            //     ->where('student_id', $student_id)
                                            //     ->where('semester_id', $item->semester_id)
                                            //     ->orderBy('trans_date', 'ASC')
                                            //     ->first();

                                            $course_data_list = DB::table('student_course_registeration')
                                                ->selectRaw('SUM(amount) AS total_amount')
                                                ->where('student_id', $student_id) // Correctly quoted by query builder
                                                ->where('semester_id', $item->semester_id)
                                                ->first();

                                            $course_data_list = fetchLowercaseResults($course_data_list);
                                        } else {
                                            $course_data_list = [];
                                        }
                                    @endphp

                                    @forelse ($show_semester_fee as $data)
                                        <tr>
                                            <td>{{ $data->installment_no }}</td>
                                            <td>{{ date('d-M-y', strtotime($data->month)) }}</td>
                                            <td>
                                                @php
                                                    $get_account_name = DB::table('detail_chart_of_accounts')
                                                        ->where('detail_account_id', $data->detail_account_id)
                                                        ->first();
                                                    $get_account_name = fetchLowercaseResults($get_account_name);

                                                    $account_name = $get_account_name->detail_account_title ?? '';
                                                @endphp
                                                {{ $account_name }}
                                            </td>
                                            <td align="right">{{ number_format($data->amount) }}</td>
                                        </tr>
                                        @php
                                            $amount_total += $data->amount;
                                        @endphp
                                    @empty
                                    @endforelse

                                    @if (!empty($course_data_list))
                                        <tr>
                                            <td></td>
                                            <td></td>
                                            <td>TUITION FEE INCOME</td>
                                            <td align="right">{{ number_format($course_data_list->total_amount) }}</td>
                                        </tr>
                                        @php
                                            $amount_total += $course_data_list->total_amount ?? 0;
                                        @endphp
                                    @endif

                                    <tr class="total-row">
                                        <td colspan="3"><b>Semester Total</b></td>
                                        <td align="right"><b>{{ number_format($amount_total) }}</b></td>
                                    </tr>
                                </tbody>
                                @php
                                    $grandtotal += $amount_total;
                                @endphp
                            @empty
                                <tr>
                                    <td colspan="4" style="text-align: center; padding: 20px;">
                                        <i class="material-icons-round"
                                            style="font-size: 48px; color: var(--gray); opacity: 0.5;">receipt</i>
                                        <p style="color: var(--gray); margin: 10px 0 0 0;">No fee package data available
                                        </p>
                                    </td>
                                </tr>
                            @endforelse

                            @if (count($fee_package_list) > 0)
                                <tbody>
                                    <tr class="total-row"
                                        style="background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); color: white;">
                                        <td colspan="3"><b>Grand Total</b></td>
                                        <td align="right"><b>{{ number_format($grandtotal) }}</b></td>
                                    </tr>
                                </tbody>
                            @endif
                        </table>
                    </div>
                </div>

                <!-- Extra Fee Package Tab -->
                <div id="extra_fee_pkg_tab" class="tab-content">
                    <h4 class="section-title" style="margin-bottom: 20px;">
                        <i class="material-icons-round">receipt</i>
                        Extra Fee Package Details
                    </h4>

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
                                from student_extra_fee a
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

                    <div class="fee-table-container">
                        <table class="table-modern">
                            <thead>
                                <tr>
                                    <th>Trans Date</th>
                                    <th>Semester</th>
                                    <th>Account</th>
                                    <th>Narration</th>
                                    <th>Entry By</th>
                                    <th align="right">Dr</th>
                                    <th align="right">Cr</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($extra_fee_pkg_list as $item)
                                    <tr>
                                        <td>{{ date('d-M-y', strtotime($item->transaction_date)) }}</td>
                                        <td>{{ $item->semester }}</td>
                                        <td>{{ $item->account }}</td>
                                        <td>{{ $item->narration }}</td>
                                        <td>{{ $item->entry_by }}</td>
                                        <td align="right">{{ $item->dr }}</td>
                                        <td align="right">{{ $item->cr }}</td>
                                    </tr>
                                    @php
                                        $extra_fee_pkg_dr_total += $item->dr;
                                        $extra_fee_pkg_cr_total += $item->cr;
                                    @endphp
                                @empty
                                    <tr>
                                        <td colspan="7" style="text-align: center; padding: 20px;">
                                            <i class="material-icons-round"
                                                style="font-size: 48px; color: var(--gray); opacity: 0.5;">receipt</i>
                                            <p style="color: var(--gray); margin: 10px 0 0 0;">No extra fee package data
                                                available</p>
                                        </td>
                                    </tr>
                                @endforelse

                                @if (count($extra_fee_pkg_list) > 0)
                                    <tr class="total-row">
                                        <td colspan="5"><b>Total</b></td>
                                        <td align="right">
                                            <b>{{ $extra_fee_pkg_dr_total != 0 ? $extra_fee_pkg_dr_total : '' }}</b>
                                        </td>
                                        <td align="right">
                                            <b>{{ $extra_fee_pkg_cr_total != 0 ? $extra_fee_pkg_cr_total : '' }}</b>
                                        </td>
                                    </tr>
                                @endif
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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <script>
        // Initialize when DOM is fully loaded
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize AOS (Animate On Scroll)
            AOS.init({
                duration: 800,
                easing: 'ease-in-out',
                once: true
            });

            // Enhanced search functionality with visual feedback
            const searchBtn = document.querySelector('.btn-modern[type="submit"]');
            if (searchBtn) {
                searchBtn.addEventListener('click', function() {
                    const searchValue = document.getElementById('search_student').value;
                    if (searchValue.length > 0) {
                        this.classList.add('animate-pulse');
                        setTimeout(() => {
                            this.classList.remove('animate-pulse');
                        }, 1000);
                    }
                });
            }

            // Card hover effects
            const cards = document.querySelectorAll('.search-card, .profile-card, .tabs-modern');
            cards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-5px) scale(1.01)';
                });

                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0) scale(1)';
                });
            });

            // Table row hover effects
            const tableRows = document.querySelectorAll('.table-modern tbody tr');
            tableRows.forEach(row => {
                row.addEventListener('mouseenter', function() {
                    if (!this.classList.contains('total-row') && !this.classList.contains(
                            'semester-break')) {
                        this.style.transform = 'translateX(8px)';
                    }
                });

                row.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateX(0)';
                });
            });
        });

        // Tab functionality
        function openTab(evt, tabName) {
            var i, tabcontent, tablinks;

            // Hide all tab content
            tabcontent = document.getElementsByClassName("tab-content");
            for (i = 0; i < tabcontent.length; i++) {
                tabcontent[i].classList.remove("active");
            }

            // Remove active class from all tab buttons
            tablinks = document.getElementsByClassName("tab-button");
            for (i = 0; i < tablinks.length; i++) {
                tablinks[i].classList.remove("active");
            }

            // Show the current tab and add active class to the button
            document.getElementById(tabName).classList.add("active");
            evt.currentTarget.classList.add("active");
        }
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

            $(".international-inputmask").inputmask("+9(999)999-9999"),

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
                        $(".tablestudentextrahostelfee tbody").find("tr:last").before(data
                            .extrafee_append_row);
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

            // Find and remove selected table rows
            $(".delete-rowfeepkg").click(function() {

                // Trial
                var allVals = [];
                $(".tablefeepkg .editpkgtbody").find('input[name="record2"]').each(function() {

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
                                    $(".tablefeepkg .editpkgtbody").find(
                                        'input[name="record2"]').each(function() {
                                        if ($(this).is(":checked")) {
                                            $(this).parents("tr").remove();
                                        }
                                    });
                                    var url =
                                        "{{ url('/studentcenter/accounts/fee') }}?search_student={{ $student_id }}&submitbtn=submitbtn&fee_package_tab=1";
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
                            $('.tablefeepkg .editpkgtbody').filter("[data-row-id2='" + value + "']")
                                .remove();
                        });
                    }
                }

                // TRIAL
                // $(".tablefeepkg .editpkgtbody").find('input[name="record2"]').each(function() {
                //     if ($(this).is(":checked")) {
                //         $(this).parents("tr").remove();
                //     }
                // });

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
