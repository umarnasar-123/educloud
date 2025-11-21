@extends('layout.main')
@section('title', 'Student Ledger')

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

        /* Ledger Card */
        .ledger-card {
            background: white;
            border-radius: 16px;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            margin-bottom: 30px;
            transition: var(--transition);
            border-left: 4px solid var(--primary);
            transform: translateY(0);
        }

        .ledger-card:hover {
            box-shadow: var(--shadow-xl);
            transform: translateY(-3px);
        }

        .ledger-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);

            color: white;
            padding: 25px;
            position: relative;
            overflow: hidden;
        }

        .ledger-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.6s ease;
        }

        .ledger-card:hover .ledger-header::before {
            left: 100%;
        }

        .ledger-content {
            padding: 30px;
        }

        /* Modern Tab System */
        .modern-tabs {
            background: white;
            border-radius: 16px;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            margin-bottom: 30px;
        }

        .tabs-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            padding: 0;
            position: relative;
            overflow: hidden;
        }

        .tabs-nav {
            display: flex;
            flex-wrap: wrap;
            gap: 0;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .tab-item {
            flex: 1;
            min-width: 0;
        }

        .tab-link {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 20px 15px;
            background: rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
            border: none;
            cursor: pointer;
            width: 100%;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .tab-link::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.6s ease;
        }

        .tab-link:hover::before {
            left: 100%;
        }

        .tab-link:hover {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            transform: translateY(-2px);
        }

        .tab-link.active {
            background: rgba(255, 255, 255, 0.25);
            color: white;
            box-shadow: 0 -3px 0 white inset;
        }

        .tab-link.active:hover {
            transform: none;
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

        /* Action Buttons */
        .modalbtnstyle,
        .addrowbtn,
        .applychangesbtn,
        .closebtn {
            background: linear-gradient(135deg, var(--success) 0%, #00a8cc 100%);
            border: none;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .modalbtnstyle:hover,
        .addrowbtn:hover,
        .applychangesbtn:hover,
        .closebtn:hover {
            background: linear-gradient(135deg, #00a8cc 0%, var(--success) 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(76, 201, 240, 0.3);
            text-decoration: none;
            color: white;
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

        /* Badge Styles */
        .badge-cyan {
            background: linear-gradient(135deg, var(--success) 0%, #00a8cc 100%);
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 500;
            font-size: 0.9rem;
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

            .tabs-nav {
                flex-direction: column;
            }

            .tab-item {
                flex: none;
            }

            .tab-link {
                padding: 15px 10px;
                font-size: 0.9rem;
            }
        }

        @media (max-width: 576px) {
            .modern-header {
                padding: 20px;
            }

            .card-body-modern {
                padding: 20px;
            }

            .ledger-content {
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
    </style>

    <div class="container-fluid py-4">
        <!-- Modern Header Section -->
        <div class="modern-header" data-aos="fade-down">
            <div class="header-content">
                <div class="page-title-section">
                    <h4>Student Ledger</h4>
                    <p class="page-subtitle">View and manage student financial records and transactions</p>
                </div>
                <div class="breadcrumb-section">
                    <nav class="modern-breadcrumb">
                        <a href="{{ route('dashboard') }}" class="breadcrumb-item">
                            <i class="material-icons-round">home</i>
                            <span>Home</span>
                        </a>
                        <span class="breadcrumb-separator">/</span>
                        <span class="breadcrumb-item active">Student Ledger</span>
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
                        <p class="card-subtitle-modern">Find student by ID to view ledger information</p>
                    </div>
                </div>
            </div>

            <div class="card-body-modern">
                <form action="{{ route('student-ledger-account') }}" method="GET">
                    <div class="row align-items-end">
                        <div class="col-md-4">
                            <div class="form-group-modern">
                                <label class="form-label-modern">Student ID</label>
                                <input type="text"
                                    class="form-control-modern inquiry_id_check keyupupperinput get_search_std_id"
                                    id="search_student" name="search_student" placeholder="Enter Student ID"
                                    value="{{ isset($student_id) ? $student_id : '' }}" autocomplete="off" required>
                                @if ($errors->first('search_student'))
                                    <div class="error-message"
                                        style="color: var(--danger); font-size: 0.8rem; margin-top: 5px;">
                                        {{ $errors->first('search_student') }}
                                    </div>
                                @endif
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

        <!-- Ledger Tabs Section -->
        @if (isset($show_all_view) && $show_all_view == true)
            <div class="modern-tabs profiledata" data-aos="fade-up">
                <div class="tabs-header">
                    <ul class="tabs-nav">
                        <li class="tab-item">
                            <button class="tab-link active" data-tab="combine_balance_tab">
                                <i class="material-icons-round">account_balance_wallet</i>
                                Combine Balance
                            </button>
                        </li>
                        <li class="tab-item">
                            <button class="tab-link" data-tab="fee_ledger_tab">
                                <i class="material-icons-round">receipt</i>
                                Fee Ledger
                            </button>
                        </li>
                        <li class="tab-item">
                            <button class="tab-link" data-tab="hostel_ledger_tab">
                                <i class="material-icons-round">apartment</i>
                                Hostel Ledger
                            </button>
                        </li>
                        <li class="tab-item">
                            <button class="tab-link" data-tab="transport_ledger_tab">
                                <i class="material-icons-round">directions_bus</i>
                                Transport Ledger
                            </button>
                        </li>
                        <li class="tab-item">
                            <button class="tab-link" data-tab="tax_info_tab">
                                <i class="material-icons-round">request_quote</i>
                                Tax Info
                            </button>
                        </li>
                        <li class="tab-item">
                            <button class="tab-link" data-tab="deposit_info_tab">
                                <i class="material-icons-round">security</i>
                                Deposit Info
                            </button>
                        </li>
                    </ul>
                </div>

                <!-- Tab Contents -->
                <div class="tabs-content">
                    <!-- Combine Balance Tab -->
                    <div id="combine_balance_tab" class="tab-content active">
                        <div class="ledger-card">
                            <div class="ledger-header">
                                <div class="card-header-content">
                                    <div class="card-header-icon">
                                        <i class="material-icons-round">account_balance_wallet</i>
                                    </div>
                                    <div>
                                        <h3 class="card-title-modern">Combine Balance</h3>
                                        <p class="card-subtitle-modern">Overall financial summary across all accounts</p>
                                    </div>
                                </div>
                            </div>
                            <div class="ledger-content">
                                <div class="table-responsive">
                                    <table class="table-modern" aria-label="Combine Balance">
                                        <thead>
                                            <tr>
                                                <th class="t-Report-colHead" align="left" id="DESCRIPTION">Description
                                                </th>
                                                <th class="t-Report-colHead" align="left" id="BALANCE">Balance</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                $total_balance = 0;
                                            @endphp
                                            @foreach ($comine_balance as $comine_balances)
                                                <tr>
                                                    <td class="t-Report-cell" style="font-weight: 600;">
                                                        {{ $comine_balances->description }}
                                                    </td>
                                                    <td class="t-Report-cell" style="font-weight: 600;">
                                                        {{ number_format($comine_balances->balance) }}
                                                        @php
                                                            $total_balance += $comine_balances->balance;
                                                        @endphp
                                                    </td>
                                                </tr>
                                            @endforeach
                                            <tr style="background: rgba(67, 97, 238, 0.05);">
                                                <td style="font-weight: 600;" class="t-Report-cell" align="left">Total
                                                </td>
                                                <td class="t-Report-cell" align="left" headers="BALANCE"
                                                    style="font-weight: 600;">
                                                    <b>{{ number_format($total_balance) }}</b>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Fee Ledger Tab -->
                    <div id="fee_ledger_tab" class="tab-content">
                        <div class="ledger-card">
                            <div class="ledger-header">
                                <div class="card-header-content">
                                    <div class="card-header-icon">
                                        <i class="material-icons-round">receipt</i>
                                    </div>
                                    <div>
                                        <h3 class="card-title-modern">Fee Ledger</h3>
                                        <p class="card-subtitle-modern">Detailed fee transactions and balances</p>
                                    </div>
                                </div>
                            </div>
                            <div class="ledger-content">
                                <div class="table-responsive">
                                    <table class="table-modern" aria-label="Fee Ledger">
                                        <thead>
                                            <tr>
                                                <th class="t-Report-colHead" align="left" id="TRANSACTION_DATE">
                                                    TransDate</th>
                                                <th class="t-Report-colHead" align="left" id="TRANSACTION_ID">TransID
                                                </th>
                                                <th class="t-Report-colHead" align="left" id="VOUCHER_TYPE"
                                                    style="width: 6%;">Voucher</th>
                                                <th class="t-Report-colHead" align="left" id="OFFER_TYPE"
                                                    style="width: 6%;">OfferType</th>
                                                <th class="t-Report-colHead" align="left" id="OFFER_TYPE"
                                                    style="width: 6%;">Semester</th>
                                                <th class="t-Report-colHead" align="left" id="NARRATION"
                                                    style="width: 19%;">Narration</th>
                                                <th class="t-Report-colHead" align="left" id="ACCOUNT"
                                                    style="width: 19%;">Account</th>
                                                <th class="t-Report-colHead" align="right" id="DR">Dr</th>
                                                <th class="t-Report-colHead" align="right" id="CR">Cr</th>
                                                <th class="t-Report-colHead" align="right" id="BALANCE">Balance</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                if (isset($student_id)) {
                                                    $fee_ledger_list = DB::select(
                                                        "
                                                                    select
                                                                        transaction_date,
                                                                        transaction_id,
                                                                        voucher_type as type,
                                                                        narration,
                                                                        offer_type,
                                                                        semester_id,
                                                                        (select semester_name from semesters where semester_id = a.semester_id)
as semester,
                                                                        detail_account_id,
                                                                        (select detail_account_title from detail_chart_of_accounts where detail_account_id = a.detail_account_id) as account,
                                                                        dr,
                                                                        cr,
                                                                        sum(nvl(dr, 0) - nvl(cr, 0)) over (
                                                                            order by transaction_date asc, semester_id, transaction_id, detail_account_id, narration, offer_type, dr, cr
                                                                        ) as balance
                                                                    from student_ledger a
                                                                    where student_id = :student_id
                                                                    and offer_type is null
                                                                    order by transaction_date asc
                                                                    ",
                                                        ['student_id' => $student_id],
                                                    );

                                                    $fee_ledger_list = fetchLowercaseResults($fee_ledger_list);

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
                                                    $students_installment_v_list = fetchLowercaseResults(
                                                        $students_installment_v_list,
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
                                                    $course_data_list = fetchLowercaseResults($course_data_list);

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


                                            @foreach ($merged_data as $data)
                                                <tr>
                                                    @php
                                                        // Ensure dr and cr are numeric
                                                        $debit = is_numeric($data->dr) ? $data->dr : 0;
                                                        $credit = is_numeric($data->cr) ? $data->cr : 0;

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
                                                    <td class="t-Report-cell">{{ $data->narration ?? '-' }}</td>
                                                    <td class="t-Report-cell">{{ $data->account ?? '-' }}</td>
                                                    <td class="t-Report-cell" style="text-align: right;">
                                                        {{ number_format($debit, 2) }}
                                                    </td>
                                                    <td class="t-Report-cell" style="text-align: right;">
                                                        {{ number_format($credit, 2) }}
                                                    </td>
                                                    <td class="t-Report-cell" style="text-align: right;">
                                                        {{ number_format($running_balance, 2) }}
                                                    </td>
                                                </tr>
                                            @endforeach

                                            <tr style="background: rgba(67, 97, 238, 0.05);">
                                                <td class="t-Report-cell" style="font-weight: 600;">Total:</td>
                                                <td class="t-Report-cell" colspan="6"></td>
                                                <td class="t-Report-cell" style="font-weight: 600;text-align: end;">
                                                    {{ number_format($dr_total, 2) }}
                                                </td>
                                                <td class="t-Report-cell" style="font-weight: 600;text-align: end;">
                                                    {{ number_format($cr_total, 2) }}
                                                </td>
                                                <td class="t-Report-cell" style="font-weight: 600;text-align: end;">
                                                    {{ number_format($running_balance, 2) }}
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                <div class="mt-4" style="display:flex; justify-content:flex-end; gap:15px;">
                                    @if (isset($student_id))
                                        <a href="{{ url('studentcenter/accounts/ledger/fee-ledger-pdf/' . encrypt($student_id)) }}"
                                            class="modalbtnstyle" target="_blank">
                                            <i class="material-icons-round">print</i> Print Fee Ledger
                                        </a>
                                        <a href="{{ url('studentcenter/accounts/ledger/fee-ledger-pdf/sd/' . encrypt($student_id)) }}"
                                            class="modalbtnstyle" target="_blank">
                                            <i class="material-icons-round">print</i> Print Fee Ledger With SD
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Hostel Ledger Tab -->
                    <div id="hostel_ledger_tab" class="tab-content">
                        <div class="ledger-card">
                            <div class="ledger-header">
                                <div class="card-header-content">
                                    <div class="card-header-icon">
                                        <i class="material-icons-round">apartment</i>
                                    </div>
                                    <div>
                                        <h3 class="card-title-modern">Hostel Ledger</h3>
                                        <p class="card-subtitle-modern">Hostel accommodation charges and payments</p>
                                    </div>
                                </div>
                            </div>
                            <div class="ledger-content">
                                <!-- Hostel ledger content remains the same as original -->
                                <div class="table-responsive">
                                    <table class="table-modern" aria-label="Hostel Ledger">
                                        <thead>
                                            <tr>
                                                <th class="t-Report-colHead" align="left" id="TRANSACTION_DATE">
                                                    TransDate</th>
                                                <th class="t-Report-colHead" align="left" id="TRANSACTION_ID">TransID
                                                </th>
                                                <th class="t-Report-colHead" align="left" id="VOUCHER_TYPE">Voucher
                                                </th>
                                                <th class="t-Report-colHead" align="left" id="NARRATION">Narration</th>
                                                <th class="t-Report-colHead" align="left" id="ACCOUNT">Account</th>
                                                <th class="t-Report-colHead" align="right" id="DR">Dr</th>
                                                <th class="t-Report-colHead" align="right" id="CR">Cr</th>
                                                <th class="t-Report-colHead" align="right" id="BALANCE">Balance</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                if (isset($student_id)) {
                                                    $fee_hostel_ledger_list = DB::select("select
                                                transaction_Date,transaction_id,voucher_type,narration,
                                                semester_id,
                                                (select semester_name from semesters where semester_id=a.semester_id)
as class,
                                                detail_account_id,
                                                (select detail_account_title from detail_chart_of_accounts
                                                where detail_account_id=a.detail_account_id) as account,
                                                dr,
                                                cr,
                                                sum(nvl(dr,0)-nvl(cr,0)) over (order by transaction_date,
                                                semester_id,transaction_id,detail_account_id,narration,dr,cr) as balance
                                                from student_hostel_ledger a
                                                where student_id='$student_id'
                                                and '$student_id' is not null
                                                order by transaction_Date,semester_id,transaction_id,detail_account_id,narration,dr,cr");
                                                } else {
                                                    $fee_hostel_ledger_list = [];
                                                }

                                                $fee_hostel_ledger_list = fetchLowercaseResults(
                                                    $fee_hostel_ledger_list,
                                                );

                                                $dr_hostel_total = 0;
                                                $cr_hostel_total = 0;
                                            @endphp

                                            @forelse ($fee_hostel_ledger_list as $item)
                                                <tr>
                                                    <td class="t-Report-cell" headers="TRANSACTION_DATE">
                                                        {{ date('d-M-y', strtotime($item->transaction_date)) }}
                                                    </td>
                                                    <td class="t-Report-cell" headers="TRANSACTION_ID">
                                                        {{ $item->transaction_id }}</td>
                                                    <td class="t-Report-cell" headers="VOUCHER_TYPE">
                                                        {{ $item->voucher_type }}</td>
                                                    <td class="t-Report-cell" headers="NARRATION">
                                                        @php
                                                            $entry['description'] = $item->narration;
                                                            if (str_contains($item->narration, '00:00:00')) {
                                                                if (
                                                                    preg_match(
                                                                        '/\d{4}-\d{2}-\d{2}/',
                                                                        $item->narration,
                                                                        $matches,
                                                                    )
                                                                ) {
                                                                    $formattedDate = \Carbon\Carbon::parse(
                                                                        $matches[0],
                                                                    )->format('d-M-Y');
                                                                    $entry['description'] = str_replace(
                                                                        $matches[0] . ' 00:00:00',
                                                                        $formattedDate,
                                                                        $item->narration,
                                                                    );
                                                                }
                                                            }
                                                        @endphp
                                                        {{ $entry['description'] }}
                                                    </td>
                                                    <td class="t-Report-cell" headers="ACCOUNT">{{ $item->account }}</td>
                                                    <td class="t-Report-cell" align="right" headers="DR">
                                                        {{ number_format($item->dr) }}
                                                        @php
                                                            $dr_hostel_total += $item->dr;
                                                            $cr_hostel_total += $item->cr;
                                                        @endphp
                                                    </td>
                                                    <td class="t-Report-cell" align="right" headers="CR">
                                                        {{ number_format($item->cr) }}</td>
                                                    <td class="t-Report-cell" align="right" headers="BALANCE">
                                                        {{ number_format($item->balance) }}</td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td class="t-Report-cell" colspan="8">No data found.</td>
                                                </tr>
                                            @endforelse

                                            <tr style="background: rgba(67, 97, 238, 0.05);">
                                                <td class="t-Report-cell" style="font-weight: 600;">Total:</td>
                                                <td class="t-Report-cell"></td>
                                                <td class="t-Report-cell"></td>
                                                <td class="t-Report-cell"></td>
                                                <td class="t-Report-cell"></td>
                                                <td class="t-Report-cell" style="font-weight: 600;text-align: end;">
                                                    {{ number_format($dr_hostel_total) }}</td>
                                                <td class="t-Report-cell" style="font-weight: 600;text-align: end;">
                                                    {{ number_format($cr_hostel_total) }}</td>
                                                <td class="t-Report-cell"></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                <div class="mt-4" style="display:flex; justify-content:flex-end; gap:15px;">
                                    @if (isset($student_id) && $dr_hostel_total != 0 && $cr_hostel_total != 0)
                                        <a href="{{ url('studentcenter/accounts/ledger/hostel/fee-ledger-pdf/' . encrypt($student_id)) }}"
                                            class="modalbtnstyle" target="_blank">
                                            <i class="material-icons-round">print</i> Print Hostel Ledger
                                        </a>
                                        <a href="{{ url('studentcenter/accounts/ledger/hostel/fee-ledger-pdf/sd/' . encrypt($student_id)) }}"
                                            class="modalbtnstyle" target="_blank">
                                            <i class="material-icons-round">print</i> Print Hostel Ledger With SD
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Transport Ledger Tab -->
                    <div id="transport_ledger_tab" class="tab-content">
                        <div class="ledger-card">
                            <div class="ledger-header">
                                <div class="card-header-content">
                                    <div class="card-header-icon">
                                        <i class="material-icons-round">directions_bus</i>
                                    </div>
                                    <div>
                                        <h3 class="card-title-modern">Transport Ledger</h3>
                                        <p class="card-subtitle-modern">Transportation charges and payments</p>
                                    </div>
                                </div>
                            </div>
                            <div class="ledger-content">
                                <!-- Transport ledger content remains the same as original -->
                                <div class="table-responsive">
                                    <table class="table-modern" aria-label="Transport Ledger">
                                        <thead>
                                            <tr>
                                                <th class="t-Report-colHead" align="left" id="TRANSACTION_DATE">
                                                    TransDate</th>
                                                <th class="t-Report-colHead" align="left" id="TRANSACTION_ID">TransID
                                                </th>
                                                <th class="t-Report-colHead" align="left" id="VOUCHER_TYPE">Voucher
                                                </th>
                                                <th class="t-Report-colHead" align="left" id="NARRATION">Narration</th>
                                                <th class="t-Report-colHead" align="left" id="ACCOUNT">Account</th>
                                                <th class="t-Report-colHead" align="right" id="DR">Dr</th>
                                                <th class="t-Report-colHead" align="right" id="CR">Cr</th>
                                                <th class="t-Report-colHead" align="right" id="BALANCE">Balance</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                if (isset($student_id)) {
                                                    $fee_transport_ledger_list = DB::select("select
                                            transaction_Date,transaction_id,voucher_type,narration,
                                            semester_id,
                                            (select semester_name from semesters where semester_id=a.semester_id)
as class,
                                            detail_account_id,
                                            (select detail_account_title from detail_chart_of_accounts
                                            where detail_account_id=a.detail_account_id) as account,
                                            dr,
                                            cr,
                                            sum(nvl(dr,0)-nvl(cr,0)) over (order by transaction_date,
                                            semester_id,transaction_id,detail_account_id,narration,dr,cr) as balance
                                            from student_transport_ledger a
                                            where student_id='$student_id'
                                            and '$student_id' is not null
                                            order by transaction_Date,semester_id,transaction_id,detail_account_id,narration,dr,cr");
                                                } else {
                                                    $fee_transport_ledger_list = [];
                                                }

                                                $fee_transport_ledger_list = fetchLowercaseResults(
                                                    $fee_transport_ledger_list,
                                                );

                                                $dr_transport_total = 0;
                                                $cr_transport_total = 0;
                                            @endphp

                                            @forelse ($fee_transport_ledger_list as $item)
                                                <tr>
                                                    <td class="t-Report-cell" headers="TRANSACTION_DATE">
                                                        {{ date('d-M-y', strtotime($item->transaction_date)) }}
                                                    </td>
                                                    <td class="t-Report-cell" headers="TRANSACTION_ID">
                                                        {{ $item->transaction_id }}</td>
                                                    <td class="t-Report-cell" headers="VOUCHER_TYPE">
                                                        {{ $item->voucher_type }}</td>
                                                    <td class="t-Report-cell" headers="NARRATION">
                                                        @php
                                                            $entry['description'] = $item->narration;
                                                            if (str_contains($item->narration, '00:00:00')) {
                                                                if (
                                                                    preg_match(
                                                                        '/\d{4}-\d{2}-\d{2}/',
                                                                        $item->narration,
                                                                        $matches,
                                                                    )
                                                                ) {
                                                                    $formattedDate = \Carbon\Carbon::parse(
                                                                        $matches[0],
                                                                    )->format('d-M-Y');
                                                                    $entry['description'] = str_replace(
                                                                        $matches[0] . ' 00:00:00',
                                                                        $formattedDate,
                                                                        $item->narration,
                                                                    );
                                                                }
                                                            }
                                                        @endphp
                                                        {{ $entry['description'] }}
                                                    </td>
                                                    <td class="t-Report-cell" headers="ACCOUNT">{{ $item->account }}</td>
                                                    <td class="t-Report-cell" align="right" headers="DR">
                                                        {{ number_format($item->dr) }}
                                                        @php
                                                            $dr_transport_total += $item->dr;
                                                            $cr_transport_total += $item->cr;
                                                        @endphp
                                                    </td>
                                                    <td class="t-Report-cell" align="right" headers="CR">
                                                        {{ number_format($item->cr) }}</td>
                                                    <td class="t-Report-cell" align="right" headers="BALANCE">
                                                        {{ number_format($item->balance) }}</td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td class="t-Report-cell" colspan="8">No Data Found.</td>
                                                </tr>
                                            @endforelse

                                            <tr style="background: rgba(67, 97, 238, 0.05);">
                                                <td class="t-Report-cell" style="font-weight: 600;">Total:</td>
                                                <td class="t-Report-cell"></td>
                                                <td class="t-Report-cell"></td>
                                                <td class="t-Report-cell"></td>
                                                <td class="t-Report-cell"></td>
                                                <td class="t-Report-cell" style="font-weight: 600;text-align: end;">
                                                    {{ number_format($dr_transport_total) }}</td>
                                                <td class="t-Report-cell" style="font-weight: 600;text-align: end;">
                                                    {{ number_format($cr_transport_total) }}</td>
                                                <td class="t-Report-cell"></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                <div class="mt-4" style="display:flex; justify-content:flex-end; gap:15px;">
                                    @if (isset($student_id) && $dr_transport_total != 0 && $cr_transport_total != 0)
                                        <a href="{{ url('studentcenter/accounts/ledger/transport/fee-ledger-pdf/' . encrypt($student_id)) }}"
                                            class="modalbtnstyle" target="_blank">
                                            <i class="material-icons-round">print</i> Print Transport Ledger
                                        </a>
                                        <a href="{{ url('studentcenter/accounts/ledger/transport/fee-ledger-pdf/' . encrypt($student_id)) }}"
                                            class="modalbtnstyle" target="_blank">
                                            <i class="material-icons-round">print</i> Print Transport Ledger(LS)
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tax Info Tab -->
                    <div id="tax_info_tab" class="tab-content">
                        <div class="ledger-card">
                            <div class="ledger-header">
                                <div class="card-header-content">
                                    <div class="card-header-icon">
                                        <i class="material-icons-round">request_quote</i>
                                    </div>
                                    <div>
                                        <h3 class="card-title-modern">Tax Information</h3>
                                        <p class="card-subtitle-modern">Tax summary and detailed ledger information</p>
                                    </div>
                                </div>
                            </div>
                            <div class="ledger-content">
                                <!-- Tax summary and ledger content remains the same as original -->
                                <div class="mb-4">
                                    <h4 class="badge-cyan d-inline-block px-3 py-2 mb-3">Tax Summary</h4>
                                    <div class="table-responsive">
                                        <table class="table-modern" aria-label="Tax Summary">
                                            <thead>
                                                <tr>
                                                    <th class="t-Report-colHead" align="left" id="FROM_DATE">From Date
                                                    </th>
                                                    <th class="t-Report-colHead" align="left" id="TO_DATE">To Date
                                                    </th>
                                                    <th class="t-Report-colHead" align="right" id="DR">Dr</th>
                                                    <th class="t-Report-colHead" align="right" id="CR">Cr</th>
                                                    <th class="t-Report-colHead" align="right" id="PAYABLE_TAX">Payable
                                                        Tax</th>
                                                    <th class="t-Report-colHead" align="right" id="PAID_TAX">Paid Tax
                                                    </th>
                                                    <th class="t-Report-colHead" align="right" id="DIFFERENCE">
                                                        Difference</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php
                                                    if (isset($student_id)) {
                                                        $get_to_from_date = DB::table('current_fiscal_year')
                                                            ->select('from_date', 'to_date')
                                                            ->first();
                                                        $get_to_from_date = fetchLowercaseResults($get_to_from_date);

                                                        $start = date('Y-m-d', strtotime($get_to_from_date->from_date));
                                                        $end = date('Y-m-d', strtotime($get_to_from_date->to_date));

                                                        $get_detail_acc_id_from_coa_heads = DB::table('coa_heads')
                                                            ->where('main_account_id', 5)
                                                            ->orwhere('detail_account_id', 3111)
                                                            ->get();

                                                        $get_detail_acc_id_from_coa_heads = fetchLowercaseResults(
                                                            $get_detail_acc_id_from_coa_heads,
                                                        );

                                                        foreach ($get_detail_acc_id_from_coa_heads as $key => $value) {
                                                            $detail_account_id_arr[] = $value->detail_account_id;
                                                        }

                                                        $get_dr_sum = DB::table('dr_Cr_transactions')
                                                            ->where('student_id', $student_id)
                                                            ->whereBetween('transaction_date', [$start, $end])
                                                            ->whereIn('detail_account_id', $detail_account_id_arr)
                                                            ->sum('dr');

                                                        $get_dr_sum = fetchLowercaseResults($get_dr_sum);

                                                        $get_cr_sum = DB::table('dr_Cr_transactions')
                                                            ->where('student_id', $student_id)
                                                            ->whereBetween('transaction_date', [$start, $end])
                                                            ->whereIn('detail_account_id', $detail_account_id_arr)
                                                            ->sum('cr');

                                                        $get_cr_sum = fetchLowercaseResults($get_cr_sum);

                                                        if ($get_cr_sum > 500000) {
                                                            $payable_tax = ($get_cr_sum * 3) / 100;
                                                        } else {
                                                            $payable_tax = 0;
                                                        }

                                                        $paid_tax = DB::table('dr_Cr_transactions')
                                                            ->where('detail_account_id', '3111')
                                                            ->where('student_id', $student_id)
                                                            ->whereBetween('transaction_date', [$start, $end])
                                                            ->sum('cr');

                                                        $paid_tax = fetchLowercaseResults($paid_tax);

                                                        $difference = $payable_tax - $paid_tax;
                                                    }
                                                @endphp
                                                <tr>
                                                    <td class="t-Report-cell" headers="FROM_DATE">
                                                        {{ isset($start) ? date('d-M-Y', strtotime($start)) : '' }}</td>
                                                    <td class="t-Report-cell" headers="TO_DATE">
                                                        {{ isset($end) ? date('d-M-Y', strtotime($end)) : '' }}</td>
                                                    <td class="t-Report-cell" align="right" headers="DR">
                                                        {{ isset($get_dr_sum) ? ($get_dr_sum != 0 ? number_format($get_dr_sum) : '') : '' }}
                                                    </td>
                                                    <td class="t-Report-cell" align="right" headers="CR">
                                                        {{ isset($get_cr_sum) ? ($get_cr_sum != 0 ? number_format($get_cr_sum) : '') : '' }}
                                                    </td>
                                                    <td class="t-Report-cell" align="right" headers="PAYABLE_TAX">
                                                        {{ isset($payable_tax) ? ($payable_tax != 0 ? $payable_tax : '') : '' }}
                                                    </td>
                                                    <td class="t-Report-cell" align="right" headers="PAID_TAX">
                                                        {{ isset($paid_tax) ? ($paid_tax != 0 ? $paid_tax : '') : '' }}
                                                    </td>
                                                    <td class="t-Report-cell" align="right" headers="DIFFERENCE">
                                                        {{ isset($difference) ? ($difference != 0 ? $difference : '') : '' }}
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <div>
                                    <h4 class="badge-cyan d-inline-block px-3 py-2 mb-3">Tax Ledger Wise</h4>
                                    <div class="table-responsive">
                                        <table class="table-modern" aria-label="Tax Ledger Wise">
                                            <thead>
                                                <tr>
                                                    <th class="t-Report-colHead" align="left" id="TRANSACTION_DATE">
                                                        Transaction Date</th>
                                                    <th class="t-Report-colHead" align="left" id="ISSUED_VOUCHER_NO">
                                                        Voucher No</th>
                                                    <th class="t-Report-colHead" align="left" id="TRANSACTION_ID">Trans
                                                        ID</th>
                                                    <th class="t-Report-colHead" align="left" id="LEDGER_TYPE">Ledger
                                                        Type</th>
                                                    <th class="t-Report-colHead" align="left" id="ACCOUNT">Account
                                                    </th>
                                                    <th class="t-Report-colHead" align="right" id="DR">Dr</th>
                                                    <th class="t-Report-colHead" align="right" id="CR">Cr</th>
                                                    <th class="t-Report-colHead" align="right" id="TAX_RECEIVED">Tax
                                                        Received</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php
                                                    if (isset($student_id)) {
                                                        $tax_ledger_wise = DB::table('dr_Cr_transactions')
                                                            ->select(
                                                                'detail_account_id',
                                                                'transaction_id',
                                                                'issued_voucher_no',
                                                                'transaction_date',
                                                                'ledger_type',
                                                                DB::raw('SUM(dr) AS dr'),
                                                                DB::raw('SUM(cr) AS cr'),
                                                            )
                                                            ->where('student_id', $student_id)
                                                            ->whereBetween('transaction_date', [$start, $end])
                                                            ->whereIn('detail_account_id', $detail_account_id_arr)
                                                            ->orderby('transaction_date')
                                                            ->groupby(
                                                                'detail_account_id',
                                                                'transaction_id',
                                                                'issued_voucher_no',
                                                                'transaction_date',
                                                                'ledger_type',
                                                            )
                                                            ->get();

                                                        $tax_ledger_wise = fetchLowercaseResults($tax_ledger_wise);
                                                    } else {
                                                        $tax_ledger_wise = [];
                                                    }

                                                    $dr_total_for_taxledger_wise = 0;
                                                    $cr_total_for_taxledger_wise = 0;
                                                    $taxrec_total_for_taxledger_wise = 0;
                                                @endphp

                                                @forelse ($tax_ledger_wise as $item)
                                                    <tr>
                                                        <td class="t-Report-cell" headers="TRANSACTION_DATE">
                                                            {{ isset($item->transaction_date) ? date('d-M-y', strtotime($item->transaction_date)) : '' }}
                                                        </td>
                                                        <td class="t-Report-cell" headers="ISSUED_VOUCHER_NO">
                                                            {{ isset($item->issued_voucher_no) ? $item->issued_voucher_no : '' }}
                                                        </td>
                                                        <td class="t-Report-cell" headers="TRANSACTION_ID">
                                                            {{ isset($item->transaction_id) ? $item->transaction_id : '' }}
                                                        </td>
                                                        <td class="t-Report-cell" headers="LEDGER_TYPE">
                                                            {{ isset($item->ledger_type) ? $item->ledger_type : '' }}</td>
                                                        <td class="t-Report-cell" headers="ACCOUNT">
                                                            @php
                                                                if (isset($item->detail_account_id)) {
                                                                    $get_std_account_data = DB::table(
                                                                        'detail_chart_of_accounts',
                                                                    )
                                                                        ->where(
                                                                            'detail_account_id',
                                                                            $item->detail_account_id,
                                                                        )
                                                                        ->first();
                                                                    $get_std_account_data = fetchLowercaseResults(
                                                                        $get_std_account_data,
                                                                    );

                                                                    $detail_account_title =
                                                                        $get_std_account_data->detail_account_title;
                                                                } else {
                                                                    $detail_account_title = '';
                                                                }
                                                            @endphp
                                                            {{ $detail_account_title }}
                                                        </td>
                                                        <td class="t-Report-cell" align="right" headers="DR">
                                                            @if (isset($item->detail_account_id))
                                                                @if ($item->detail_account_id != 3111)
                                                                    {{ number_format($item->dr) }}
                                                                @endif
                                                            @endif
                                                        </td>
                                                        <td class="t-Report-cell" align="right" headers="CR">
                                                            @if (isset($item->detail_account_id))
                                                                @if ($item->detail_account_id != 3111)
                                                                    {{ number_format($item->cr) }}
                                                                @endif
                                                            @endif
                                                            @php
                                                                $dr_total_for_taxledger_wise += $item->dr;
                                                                $cr_total_for_taxledger_wise += $item->cr;
                                                            @endphp
                                                        </td>
                                                        <td class="t-Report-cell" align="right" headers="TAX_RECEIVED">
                                                            @if (isset($item->detail_account_id))
                                                                @if ($item->detail_account_id == 3111)
                                                                    @if ($item->cr != 0)
                                                                        {{ number_format($item->cr) }}
                                                                    @endif
                                                                    @php $taxrec_total_for_taxledger_wise += $item->cr; @endphp
                                                                @endif
                                                            @endif

                                                            @if (isset($item->detail_account_id))
                                                                @if ($item->detail_account_id == 3111)
                                                                    @if ($item->dr != 0)
                                                                        -{{ number_format($item->dr) }}
                                                                    @endif
                                                                    @php $taxrec_total_for_taxledger_wise -= $item->dr; @endphp
                                                                @endif
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @empty
                                                @endforelse

                                                <tr style="background: rgba(67, 97, 238, 0.05);">
                                                    <td class="t-Report-cell" headers="TRANSACTION_DATE"
                                                        style="font-weight: 600"><b>Total</b></td>
                                                    <td class="t-Report-cell" headers="ISSUED_VOUCHER_NO"><b>&nbsp;</b>
                                                    </td>
                                                    <td class="t-Report-cell" headers="TRANSACTION_ID"><b>&nbsp;</b></td>
                                                    <td class="t-Report-cell" headers="LEDGER_TYPE"><b>&nbsp;</b></td>
                                                    <td class="t-Report-cell" headers="ACCOUNT"><b>&nbsp;</b></td>
                                                    <td class="t-Report-cell" align="right" headers="DR"
                                                        style="font-weight: 600">
                                                        <b>{{ $dr_total_for_taxledger_wise != 0 ? $dr_total_for_taxledger_wise : '' }}</b>
                                                    </td>
                                                    <td class="t-Report-cell" align="right" headers="CR"
                                                        style="font-weight: 600">
                                                        <b>{{ $cr_total_for_taxledger_wise != 0 ? $cr_total_for_taxledger_wise : '' }}</b>
                                                    </td>
                                                    <td class="t-Report-cell" align="right" headers="TAX_RECEIVED"
                                                        style="font-weight: 600">
                                                        <b>{{ $taxrec_total_for_taxledger_wise != 0 ? $taxrec_total_for_taxledger_wise : '' }}</b>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Deposit Info Tab -->
                    <div id="deposit_info_tab" class="tab-content">
                        <div class="ledger-card">
                            <div class="ledger-header">
                                <div class="card-header-content">
                                    <div class="card-header-icon">
                                        <i class="material-icons-round">security</i>
                                    </div>
                                    <div>
                                        <h3 class="card-title-modern">Deposit Information</h3>
                                        <p class="card-subtitle-modern">Security and hostel deposit details</p>
                                    </div>
                                </div>
                            </div>
                            <div class="ledger-content">
                                <!-- Security Deposit Section -->
                                <div class="mb-4">
                                    <h4 class="badge-cyan d-inline-block px-3 py-2 mb-3">Security Deposit</h4>
                                    <div class="table-responsive">
                                        <table class="table-modern" aria-label="Security Deposit">
                                            <thead>
                                                <tr>
                                                    <th class="t-Report-colHead" align="left" id="TRANSACTION_DATE">
                                                        TransDate</th>
                                                    <th class="t-Report-colHead" align="left" id="TRANSACTION_ID">CMS
                                                        TransID</th>
                                                    <th class="t-Report-colHead" align="left" id="VOUCHER_TYPE">Voucher
                                                    </th>
                                                    <th class="t-Report-colHead" align="left" id="ACCOUNT">Account
                                                    </th>
                                                    <th class="t-Report-colHead" align="left" id="NARRATION">Narration
                                                    </th>
                                                    <th class="t-Report-colHead" align="right" id="DR">Dr</th>
                                                    <th class="t-Report-colHead" align="right" id="CR">Cr</th>
                                                    <th class="t-Report-colHead" align="right" id="BALANCE">Balance
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php
                                                    if (isset($student_id)) {
                                                        $security_deposit_list = DB::select("select
                                                    transaction_Date,transaction_id ,voucher_type,narration,
                                                    detail_account_id,
                                                    (select detail_account_title from detail_chart_of_accounts where detail_account_id=a.detail_account_id)
as account,
                                                    dr,
                                                    cr,
                                                    sum(nvl(dr,0)-nvl(cr,0)) over (order by transaction_date,
                                                    transaction_id,detail_account_id,narration,dr,cr) as balance
                                                    from student_security_ledger a
                                                    where student_id='$student_id'
                                                    and '$student_id' is not null
                                                    and detail_account_id=573 and voucher_type!='PFV'
                                                    and ledger_type='Fee Related'
                                                    order by transaction_date");
                                                    } else {
                                                        $security_deposit_list = [];
                                                    }

                                                    $security_deposit_list = fetchLowercaseResults(
                                                        $security_deposit_list,
                                                    );

                                                    $dr_security_deposit_total = 0;
                                                    $cr_security_deposit_total = 0;
                                                @endphp

                                                @forelse ($security_deposit_list as $item)
                                                    <tr>
                                                        <td class="t-Report-cell" headers="TRANSACTION_DATE">
                                                            {{ date('d-M-y', strtotime($item->transaction_date)) }}
                                                        </td>
                                                        <td class="t-Report-cell" headers="TRANSACTION_ID">
                                                            {{ $item->transaction_id }}</td>
                                                        <td class="t-Report-cell" headers="VOUCHER_TYPE">
                                                            {{ $item->voucher_type }}</td>
                                                        <td class="t-Report-cell" headers="ACCOUNT">{{ $item->account }}
                                                        </td>
                                                        <td class="t-Report-cell" headers="NARRATION">
                                                            @php
                                                                $entry['description'] = $item->narration;
                                                                if (str_contains($item->narration, '00:00:00')) {
                                                                    if (
                                                                        preg_match(
                                                                            '/\d{4}-\d{2}-\d{2}/',
                                                                            $item->narration,
                                                                            $matches,
                                                                        )
                                                                    ) {
                                                                        $formattedDate = \Carbon\Carbon::parse(
                                                                            $matches[0],
                                                                        )->format('d-M-Y');
                                                                        $entry['description'] = str_replace(
                                                                            $matches[0] . ' 00:00:00',
                                                                            $formattedDate,
                                                                            $item->narration,
                                                                        );
                                                                    }
                                                                }
                                                            @endphp
                                                            {{ $entry['description'] }}
                                                        </td>
                                                        <td class="t-Report-cell" align="right" headers="DR">
                                                            {{ number_format($item->dr) }}
                                                            @php
                                                                $dr_security_deposit_total += $item->dr;
                                                                $cr_security_deposit_total += $item->cr;
                                                            @endphp
                                                        </td>
                                                        <td class="t-Report-cell" align="right" headers="CR">
                                                            {{ number_format($item->cr) }}</td>
                                                        <td class="t-Report-cell" align="right" headers="BALANCE">
                                                            {{ number_format($item->balance) }}</td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td class="t-Report-cell" colspan="8">No Data Found.</td>
                                                    </tr>
                                                @endforelse

                                                <tr style="background: rgba(67, 97, 238, 0.05);">
                                                    <td class="t-Report-cell" style="font-weight: 600;">Total:</td>
                                                    <td class="t-Report-cell"></td>
                                                    <td class="t-Report-cell"></td>
                                                    <td class="t-Report-cell"></td>
                                                    <td class="t-Report-cell"></td>
                                                    <td class="t-Report-cell" style="font-weight: 600;text-align: end;">
                                                        {{ number_format($dr_security_deposit_total) }}</td>
                                                    <td class="t-Report-cell" style="font-weight: 600;text-align: end;">
                                                        {{ number_format($cr_security_deposit_total) }}</td>
                                                    <td class="t-Report-cell"></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <!-- Hostel Deposit Section -->
                                <div>
                                    <h4 class="badge-cyan d-inline-block px-3 py-2 mb-3">Hostel Deposit</h4>
                                    <div class="table-responsive">
                                        <table class="table-modern" aria-label="Hostel Deposit">
                                            <thead>
                                                <tr>
                                                    <th class="t-Report-colHead" align="left" id="TRANSACTION_DATE">
                                                        TransDate</th>
                                                    <th class="t-Report-colHead" align="left" id="TRANSACTION_ID">UMS
                                                        TransID</th>
                                                    <th class="t-Report-colHead" align="left" id="TRANSACTION_ID">
                                                        TransID</th>
                                                    <th class="t-Report-colHead" align="left" id="VOUCHER_TYPE">Voucher
                                                    </th>
                                                    <th class="t-Report-colHead" align="left" id="ACCOUNT">Account
                                                    </th>
                                                    <th class="t-Report-colHead" align="left" id="NARRATION">Narration
                                                    </th>
                                                    <th class="t-Report-colHead" align="right" id="DR">Dr</th>
                                                    <th class="t-Report-colHead" align="right" id="CR">Cr</th>
                                                    <th class="t-Report-colHead" align="right" id="BALANCE">Balance
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php
                                                    if (isset($student_id)) {
                                                        $hostel_deposit_list = DB::select("select
                                                    transaction_Date,transaction_id,voucher_type,narration,
                                                    detail_account_id,
                                                    (select detail_account_title from detail_chart_of_accounts where detail_account_id=a.detail_account_id)
as account,
                                                    dr,
                                                    cr,
                                                    sum(nvl(dr,0)-nvl(cr,0)) over (order by transaction_date,
                                                    transaction_id,detail_account_id,narration,dr,cr) as balance
                                                    from student_security_ledger a
                                                    where student_id='$student_id'
                                                    and '$student_id' is not null
                                                    and detail_account_id=574 and voucher_type!='AHV' and voucher_type!='PHV' and voucher_type!='PFV'
                                                    and ledger_type='Hostel Related'
                                                    order by transaction_date");

                                                        $hostel_deposit_list = fetchLowercaseResults(
                                                            $hostel_deposit_list,
                                                        );

                                                        foreach ($hostel_deposit_list as $key => $value) {
                                                            $value->ums_transaction_id = DB::table('transactions')
                                                                ->where('transaction_id', $value->transaction_id)
                                                                ->pluck('ums_transaction_id')
                                                                ->first();
                                                        }
                                                    } else {
                                                        $hostel_deposit_list = [];
                                                    }
                                                    $dr_hostel_deposit_total = 0;
                                                    $cr_hostel_deposit_total = 0;
                                                @endphp

                                                @forelse ($hostel_deposit_list as $item)
                                                    <tr>
                                                        <td class="t-Report-cell" headers="TRANSACTION_DATE">
                                                            {{ date('d-M-y', strtotime($item->transaction_date)) }}
                                                        </td>
                                                        <td class="t-Report-cell" headers="TRANSACTION_ID">
                                                            {{ $item->ums_transaction_id }}</td>
                                                        <td class="t-Report-cell" headers="TRANSACTION_ID">
                                                            {{ $item->transaction_id }}</td>
                                                        <td class="t-Report-cell" headers="VOUCHER_TYPE">
                                                            {{ $item->voucher_type }}</td>
                                                        <td class="t-Report-cell" headers="ACCOUNT">{{ $item->account }}
                                                        </td>
                                                        <td class="t-Report-cell" headers="NARRATION">
                                                            @php
                                                                $entry['description'] = $item->narration;
                                                                if (str_contains($item->narration, '00:00:00')) {
                                                                    if (
                                                                        preg_match(
                                                                            '/\d{4}-\d{2}-\d{2}/',
                                                                            $item->narration,
                                                                            $matches,
                                                                        )
                                                                    ) {
                                                                        $formattedDate = \Carbon\Carbon::parse(
                                                                            $matches[0],
                                                                        )->format('d-M-Y');
                                                                        $entry['description'] = str_replace(
                                                                            $matches[0] . ' 00:00:00',
                                                                            $formattedDate,
                                                                            $item->narration,
                                                                        );
                                                                    }
                                                                }
                                                            @endphp
                                                            {{ $entry['description'] }}
                                                        </td>
                                                        <td class="t-Report-cell" align="right" headers="DR">
                                                            {{ number_format($item->dr) }}
                                                            @php
                                                                $dr_hostel_deposit_total += $item->dr;
                                                                $cr_hostel_deposit_total += $item->cr;
                                                            @endphp
                                                        </td>
                                                        <td class="t-Report-cell" align="right" headers="CR">
                                                            {{ number_format($item->cr) }}</td>
                                                        <td class="t-Report-cell" align="right" headers="BALANCE">
                                                            {{ number_format($item->balance) }}</td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td class="t-Report-cell" colspan="9">No Data Found.</td>
                                                    </tr>
                                                @endforelse

                                                <tr style="background: rgba(67, 97, 238, 0.05);">
                                                    <td class="t-Report-cell" style="font-weight: 600;">Total:</td>
                                                    <td class="t-Report-cell"></td>
                                                    <td class="t-Report-cell"></td>
                                                    <td class="t-Report-cell"></td>
                                                    <td class="t-Report-cell"></td>
                                                    <td class="t-Report-cell"></td>
                                                    <td class="t-Report-cell" style="font-weight: 600;text-align: end;">
                                                        {{ number_format($dr_hostel_deposit_total) }}</td>
                                                    <td class="t-Report-cell" style="font-weight: 600;text-align: end;">
                                                        {{ number_format($cr_hostel_deposit_total) }}</td>
                                                    <td class="t-Report-cell"></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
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
            const cards = document.querySelectorAll('.search-card, .profile-card, .ledger-card');
            cards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-5px) scale(1.01)';
                });

                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0) scale(1)';
                });
            });

            // Tab functionality
            const tabLinks = document.querySelectorAll('.tab-link');
            const tabContents = document.querySelectorAll('.tab-content');

            tabLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();

                    // Remove active class from all tabs
                    tabLinks.forEach(tab => tab.classList.remove('active'));
                    tabContents.forEach(content => content.classList.remove('active'));

                    // Add active class to clicked tab
                    this.classList.add('active');
                    const tabId = this.getAttribute('data-tab');
                    document.getElementById(tabId).classList.add('active');
                });
            });

            // Table row hover effects
            const tableRows = document.querySelectorAll('.table-modern tbody tr');
            tableRows.forEach(row => {
                row.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateX(8px)';
                });

                row.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateX(0)';
                });
            });
        });

        // Show/Hide Profile Data Based on View Conditions
        @if (isset($show_all_view))
            @if ($show_all_view == true)
                $(document).ready(function() {
                    $('.t-Body-title').show();
                    $('.profiledata').show();
                });
            @endif
        @endif
    </script>
@endsection
