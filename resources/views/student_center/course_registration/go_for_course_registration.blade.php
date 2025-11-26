@extends('layout.main')
@section('title', 'Student Course Registration')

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

        /* Main Card Styling */
        .main-card-modern {
            background: white;
            border-radius: 16px;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            margin-bottom: 30px;
            transition: var(--transition);
            border-left: 4px solid var(--primary);
            transform: translateY(0);
        }

        .main-card-modern:hover {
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

        .main-card-modern:hover .card-header-modern::before {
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

        .main-card-modern:hover .card-header-icon {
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

        .form-label-modern {
            font-weight: 500;
            color: var(--dark);
            margin-bottom: 8px;
            display: block;
            font-size: 0.9rem;
            transition: var(--transition);
        }

        .form-group-modern {
            margin-bottom: 20px;
            position: relative;
            animation: slideInUp 0.5s ease-out;
        }

        .form-group-modern:focus-within .form-label-modern {
            color: var(--primary);
            transform: translateX(5px);
        }

        /* Button Styling */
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
        }

        .btn-success-modern {
            background: linear-gradient(135deg, var(--success) 0%, #00a8cc 100%);
        }

        .btn-success-modern:hover {
            background: linear-gradient(135deg, #00a8cc 0%, var(--success) 100%);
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
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.75rem;
            text-transform: uppercase;
        }

        .badge-info-modern {
            background: rgba(67, 97, 238, 0.1);
            color: var(--primary);
            border: 1px solid rgba(67, 97, 238, 0.3);
        }

        .badge-warning-modern {
            background: rgba(248, 150, 30, 0.1);
            color: var(--warning);
            border: 1px solid rgba(248, 150, 30, 0.3);
        }

        .badge-danger-modern {
            background: rgba(239, 35, 60, 0.1);
            color: var(--danger);
            border: 1px solid rgba(239, 35, 60, 0.3);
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

        /* Modal Styles */
        .modal-modern {
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1050;
            display: none;
            width: 100%;
            height: 100%;
            overflow: hidden;
            outline: 0;
            background: rgba(0, 0, 0, 0.5);
            animation: fadeIn 0.3s ease-out;
        }

        .modal-content-modern {
            background: white;
            border-radius: 16px;
            box-shadow: var(--shadow-xl);
            border: none;
            animation: slideInDown 0.3s ease-out;
        }

        .modal-header-modern {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
            border-radius: 16px 16px 0 0;
            padding: 20px 25px;
            border: none;
        }

        .modal-title-modern {
            font-size: 1.3rem;
            font-weight: 600;
            margin: 0;
        }

        .close-modern {
            color: white;
            opacity: 0.8;
            transition: var(--transition);
            background: none;
            border: none;
            font-size: 1.5rem;
        }

        .close-modern:hover {
            opacity: 1;
            transform: rotate(90deg);
        }

        /* Best Seller Badge */
        .bestSellerRgt {
            float: left;
            color: #fff;
            background: var(--warning);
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
            0% {
                transform: rotate(45deg) translateX(-100%);
            }
            100% {
                transform: rotate(45deg) translateX(100%);
            }
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideInDown {
            from {
                opacity: 0;
                transform: translateY(-50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Status Indicators */
        .status-indicator {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 500;
            font-size: 0.8rem;
        }

        .status-open {
            background: rgba(76, 201, 240, 0.1);
            color: var(--success);
            border: 1px solid rgba(76, 201, 240, 0.3);
        }

        .status-closed {
            background: rgba(239, 35, 60, 0.1);
            color: var(--danger);
            border: 1px solid rgba(239, 35, 60, 0.3);
        }

        .status-upcoming {
            background: rgba(248, 150, 30, 0.1);
            color: var(--warning);
            border: 1px solid rgba(248, 150, 30, 0.3);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .modern-header {
                padding: 20px;
            }

            .header-content {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .card-body-modern {
                padding: 20px;
            }

            .profile-content {
                flex-direction: column;
                text-align: center;
            }

            .student-name {
                font-size: 1.4rem;
            }
        }

        @media (max-width: 576px) {
            .modern-header {
                padding: 15px;
            }

            .card-body-modern {
                padding: 15px;
            }

            .table-modern {
                font-size: 0.8rem;
            }
        }

        /* Checkbox Styling */
        .checkbox-modern {
            width: 18px;
            height: 18px;
            cursor: pointer;
            transition: all 0.3s ease;
            border-radius: 4px;
        }

        .checkbox-modern:checked {
            background-color: var(--primary);
            border-color: var(--primary);
            transform: scale(1.1);
        }

        /* Tab Content */
        .tabcontent-modern {
            display: none;
            padding: 20px;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            margin-top: 15px;
            animation: fadeInUp 0.5s ease-out;
        }

        .tabcontent-modern.active {
            display: block;
        }

        /* No Records Styling */
        .no-records {
            text-align: center;
            padding: 40px 20px;
            color: var(--gray);
            font-style: italic;
        }

        .no-records i {
            font-size: 48px;
            margin-bottom: 15px;
            opacity: 0.5;
        }
    </style>

    <div class="container-fluid py-4">
        <!-- Modern Header Section -->
        <div class="modern-header" data-aos="fade-down">
            <div class="header-content">
                <div class="page-title-section">
                    <h4>Student Course Registration</h4>
                    <p class="page-subtitle">Register and manage your academic courses for the semester</p>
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

        <!-- Search Card -->
        <div class="main-card-modern" data-aos="fade-up">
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
                <form action="{{ route('/studentcenter/course/registration') }}" method="GET">
                    <div class="row align-items-end">
                        <div class="col-md-4">
                            <div class="form-group-modern">
                                <label for="search_student" class="form-label-modern">
                                    <i class="material-icons-round" style="font-size: 16px; vertical-align: middle;">person_search</i>
                                    Student ID
                                </label>
                                <input type="text" class="form-control-modern inquiry_id_check keyupupperinput get_search_std_id"
                                    id="search_student" name="search_student" placeholder="Enter Student ID"
                                    value="{{ isset($student_id) ? $student_id : '' }}" autocomplete="off" required>
                                @if ($errors->first('search_student'))
                                    <div class="error-message" style="color: var(--danger); font-size: 0.8rem; margin-top: 5px;">
                                        <i class="material-icons-round" style="font-size: 0.8rem;">error</i>
                                        {{ $errors->first('search_student') }}
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" name="submitbtn" value="submitbtn" class="btn-modern" style="margin-top: 8px;">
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

        <!-- Alert Messages -->
        <div class="row">
            <div class="col-12">
                @if (session()->has('success_message'))
                    <div class="alert-success-modern" data-aos="fade-down">
                        <i class="material-icons-round" style="vertical-align: middle; margin-right: 8px;">check_circle</i>
                        {{ session()->get('success_message') }}
                        <button type="button" class="close-modern" data-dismiss="alert" aria-label="Close" style="float: right; background: none; border: none; color: white;">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                @if (session()->has('error_message'))
                    <div class="alert-danger-modern" data-aos="fade-down">
                        <i class="material-icons-round" style="vertical-align: middle; margin-right: 8px;">error</i>
                        {{ session()->get('error_message') }}
                        <button type="button" class="close-modern" data-dismiss="alert" aria-label="Close" style="float: right; background: none; border: none; color: white;">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                @if (session()->has('error_message2'))
                    <div class="alert-danger-modern" data-aos="fade-down">
                        <i class="material-icons-round" style="vertical-align: middle; margin-right: 8px;">error</i>
                        {{ session()->get('error_message2') }}
                        <button type="button" class="close-modern" data-dismiss="alert" aria-label="Close" style="float: right; background: none; border: none; color: white;">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif
            </div>
        </div>

        <!-- No Record Error Message -->
        @if (isset($show_all_view))
            @if ($show_all_view == false && $search_message == false)
                <div class="alert-danger-modern" data-aos="fade-up">
                    <i class="material-icons-round" style="vertical-align: middle; margin-right: 8px;">person_off</i>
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
                } else {
                    // $course_registeration_div_show = false;
                }
            @endphp

            <!-- Registration Status Card -->
            <div class="main-card-modern" data-aos="fade-up">
                <div class="card-body-modern">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="status-info" data-aos="fade-right">
                                @if (isset($course_offering_info->reg_start_date))
                                    @if (date('Y-m-d', strtotime($course_offering_info->reg_start_date)) > date('Y-m-d'))
                                        @php
                                            $start_time = \Carbon\Carbon::now();
                                            $finish_time = \Carbon\Carbon::parse($course_offering_info->reg_start_date);
                                            $v_days = $start_time->diffInDays($finish_time, false);
                                        @endphp
                                        <div class="status-indicator status-upcoming">
                                            <i class="material-icons-round">schedule</i>
                                            COURSES REGISTRATION WILL START SOON
                                            <strong>'{{ $v_days }}' Days to go for New Courses Registration</strong>
                                        </div>
                                    @else
                                        @if ($v_days > 0)
                                            <div class="status-indicator status-open">
                                                <i class="material-icons-round">check_circle</i>
                                                COURSES REGISTRATION IS OPEN
                                                <strong>'{{ $v_days }}' Days Left to Register New Courses</strong>
                                            </div>
                                        @else
                                            <div class="status-indicator status-closed">
                                                <i class="material-icons-round">cancel</i>
                                                <span style="font-size: 16px;">Sorry! Course Registration is Closed.</span>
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
                <!-- Registered Courses -->
                <div class="@if ($course_registeration_div_show == true) col-lg-6 @else col-lg-12 @endif" data-aos="fade-right">
                    <div class="main-card-modern">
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
                                            <button type="submit" class="btn-modern btn-danger-modern">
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
                                                    <th width="50">
                                                        <input type="checkbox" id="selectAllregister_course" class="checkbox-modern">
                                                    </th>
                                                @else
                                                    <th width="50"></th>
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
        a.student_id,
        a.offer_no,
        a.offer_id,
        a.course_id,
        a.trans_date,
        (SELECT course_title 
         FROM courses 
         WHERE course_id = (
             SELECT course_id 
             FROM course_offering_detail 
             WHERE offer_no = a.offer_no
         )) AS course_title,
        (SELECT CAST(credit_hrs AS DECIMAL(10,2)) 
         FROM courses 
         WHERE course_id = (
             SELECT course_id 
             FROM course_offering_detail 
             WHERE offer_no = a.offer_no
         )) AS crhrs,
        (SELECT section 
         FROM course_offering_detail 
         WHERE offer_no = a.offer_no) AS section,
        (SELECT semester_name 
         FROM semesters 
         WHERE semester_id = a.semester_id) AS semester,
        (SELECT emp_name 
         FROM employees 
         WHERE emp_id = (
             SELECT emp_id 
             FROM course_offering_detail 
             WHERE offer_no = a.offer_no
         )) AS lecturar,
        (SELECT GROUP_CONCAT(CONCAT(LEFT(day,3),'(',session_ids,')') ORDER BY day SEPARATOR ', ')
         FROM course_offering_timetable
         WHERE offer_no = a.offer_no) AS timetable,
        a.detail_account_id,
        a.amount,
        a.status,
        (SELECT COUNT(*) 
         FROM student_attendance 
         WHERE offer_no = a.offer_no 
           AND student_id = a.student_id) AS att,
        (SELECT COUNT(*) 
         FROM students_exams 
         WHERE offer_no = a.offer_no 
           AND student_id = a.student_id) AS exam
    FROM student_course_registeration a
    WHERE a.student_id = ?
      AND a.offer_no IN (
          SELECT offer_no 
          FROM course_offering_detail 
          WHERE base_offer_id = ?
      )
    ORDER BY course_title
", [$student_id, $course_offering_info->offer_id]);
$std_register_courses = fetchLowercaseResults($std_register_courses);

                                                    // $std_register_courses = DB::select(
                                                    //     "select
                                                    //     student_id,
                                                    //     offer_no,
                                                    //     offer_id,
                                                    //     course_id,
                                                    //     trans_date,
                                                    //     (select initcap(course_title) from courses where course_id=(select course_id from course_offering_detail where offer_no=a.offer_no))
                                                    //     course_title,
                                                    //     (select to_number(credit_hrs) from courses where course_id=(select course_id from course_offering_detail where offer_no=a.offer_no)) as crhrs,
                                                    //     (select section from course_offering_detail where offer_no=a.offer_no) as section,
                                                    //     (select semester_name from semesters where semester_id=a.semester_id) as semester,
                                                    //     (select initcap(emp_name) from employees where emp_id=(select emp_id from course_offering_detail where offer_no=a.offer_no)) lecturar,
                                                    //     (select rtrim (xmlagg (xmlelement (e, substr(day,1,3)||'('||session_ids||')' || ',')).extract ('//text()'), ',')
                                                    //      from course_offering_timetable where offer_no=a.offer_no) timetable,
                                                    //      detail_account_id,
                                                    //     amount,
                                                    //     status,
                                                    //     (select count(*) from student_attendance where offer_no=a.offer_no and student_id=a.student_id) att,
                                                    //     (select count(*) from students_exams where offer_no=a.offer_no and student_id=a.student_id) exam
                                                    //     from student_course_registeration a
                                                    //     where student_id='" .
                                                    //         $student_id .
                                                    //         "'
                                                    //     and offer_no in (select offer_no from course_offering_detail where base_offer_id='" .
                                                    //         $course_offering_info->offer_id .
                                                    //         "')
                                                    //     order by  course_title",
                                                    // );
                                                } else {
                                                    $std_register_courses = [];
                                                }
                                                
                                                $credit_h_total = 0;
                                                $amount_total = 0;
                                            @endphp

                                            @forelse ($std_register_courses as $key=>$item)
                                                <tr class="course-row" data-aos="fade-up" data-aos-delay="{{ $key * 50 }}">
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
                                                        <div class="course-info">
                                                            <strong>{{ $item->course_title }}</strong>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="badge-modern badge-info-modern">{{ $item->crhrs }}</span>
                                                    </td>
                                                    <td>{{ $item->section }}</td>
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
                                                    <td colspan="6" class="no-records">
                                                        <i class="material-icons-round">bookmark_border</i>
                                                        <p>You have not registered any courses yet</p>
                                                    </td>
                                                </tr>
                                            @endforelse

                                            @if ($std_register_courses)
                                                <tr class="total-row" style="background: rgba(67, 97, 238, 0.05); font-weight: 600">
                                                    @if ($course_registeration_div_show == true)
                                                        <td></td>
                                                    @else
                                                        <td></td>
                                                    @endif
                                                    <td><strong>Total</strong></td>
                                                    <td>
                                                        <span class="badge-modern badge-info-modern">{{ $credit_h_total != 0 ? $credit_h_total : '' }}</span>
                                                    </td>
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

                <!-- Available Courses -->
                @if ($course_registeration_div_show == true)
                    <div class="col-lg-6" data-aos="fade-left">
                        <div class="main-card-modern">
                            <div class="card-header-modern">
                                <div class="card-header-content">
                                    <div class="card-header-icon">
                                        <i class="material-icons-round">library_add</i>
                                    </div>
                                    <div>
                                        <h3 class="card-title-modern">Available Courses</h3>
                                        <p class="card-subtitle-modern">Register new courses for this semester</p>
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
                                            <button type="submit" class="btn-modern btn-success-modern">
                                                <i class="material-icons-round">add_circle</i>
                                                Register Selected Courses
                                            </button>
                                        </div>
                                    </div>

                                    <div class="tabcontent-modern active" id="new_course_reg">
                                        <h4 class="card-title" style="color: var(--dark); margin-bottom: 20px;">
                                            <i class="material-icons-round" style="vertical-align: middle; color: var(--success);">new_releases</i>
                                            New Courses
                                        </h4>
                                        
                                        <div class="table-responsive">
                                            <table class="table-modern">
                                                <thead>
                                                    <tr>
                                                        <th width="50"></th>
                                                        <th>Course</th>
                                                        <th>CrHrs</th>
                                                        <th>Teacher</th>
                                                        <th>Section</th>
                                                        <th>Timetable</th>
                                                    </tr>
                                                </thead>

                                                <tbody>
                                                    @php
                                                        // Trial
                                                        $v_project_id = $std_info->project_id;
                                                        $v_faculty_id = $std_info->faculty_id;
                                                        $v_mapping_id = $get_mapping_id->mapping_id;
                                                        $v_reg_start_date = date('Y-m-d', strtotime($course_offering_info->reg_start_date));
                                                        $v_offer_type = $course_offering_info->offer_type;

                                                        // Other Trial
                                                        // $mapping_offer_ids = DB::select(
                                                        //     " select offer_id from course_offering where project_id='" .
                                                        //         $v_project_id .
                                                        //         "'
                                                        //         and offer_type='" .
                                                        //         $v_offer_type .
                                                        //         "'
                                                        //         and program_id in (select program_id from programs
                                                        //                                         where faculty_id='" .
                                                        //         $v_faculty_id .
                                                        //         "'
                                                        //                                         and mapping_id='" .
                                                        //         $v_mapping_id .
                                                        //         "' and (to_date(sysdate)-to_date('" .
                                                        //         $v_reg_start_date .
                                                        //         "'))+1>2
                                                        //                                         )",
                                                        // );

                                                        $mapping_offer_ids = DB::table('course_offering')
                                                        ->select('offer_id')
                                                        ->where('project_id', $v_project_id)
                                                        ->where('offer_type', $v_offer_type)
                                                        ->whereIn('program_id', function($query) use ($v_faculty_id, $v_mapping_id, $v_reg_start_date) {
                                                            $query->select('program_id')
                                                                ->from('programs')
                                                                ->where('faculty_id', $v_faculty_id)
                                                                ->where('mapping_id', $v_mapping_id)
                                                                ->whereRaw('DATEDIFF(CURDATE(), ?) + 1 > 2', [$v_reg_start_date]);
                                                        })
                                                        ->get();
$mapping_offer_ids = fetchLowercaseResults($mapping_offer_ids);

                                                        // Other Trial

                                                        $v_mapping_offer_ids = '';
                                                        foreach ($mapping_offer_ids as $row) {
                                                            $v_mapping_offer_ids .= ',' . $row->offer_id;
                                                        }
                                                        $v_mapping_offer_ids = substr($v_mapping_offer_ids, 1);

        //                                                 $new_course_reg_list = DB::select(
        //                                                     "select
        //                                                     (select program_short_name from programs where program_id=(select program_id from course_offering where offer_id=a.offer_id))
        // as type,
        //                                                     course_title,
        //                                                     a.offer_id,
        //                                                     a.offer_no,
        //                                                     a.emp_id,
        //                                                     a.course_id,
        //                                                     a.max_capacity,
        //                                                     a.section,
        //                                                     (select semester_name from semesters where semester_id=a.semester_id) as Semester,
        //                                                     nvl(a.max_capacity,0)-nvl((select count(*) from student_course_Registeration where offer_no=a.offer_no),0) as Rseats,
        //                                                     credit_hrs as CrHrs,
        //                                                     (select initcap(emp_name) from employees where emp_id=a.emp_id) Lecturer,
        //                                                     rtrim (xmlagg (xmlelement (e, substr(day,1,3)||'('||session_ids||')' || ',')).extract ('//text()'), ',') TimeTable
        //                                                     from   course_offering_detail a,course_offering_timetable b,courses c
        //                                                     where a.offer_no=b.offer_no
        //                                                     and   a.course_id=c.course_id
        //                                                     and (offer_id='" .
        //                                                         $course_offering_info->offer_id .
        //                                                         "'
        //                                                             or (  '" .
        //                                                         $course_offering_info->offer_id .
        //                                                         "' is not null
        //                                                                 and offer_id  in (select regexp_substr('" .
        //                                                         $v_mapping_offer_ids .
        //                                                         "','[^,]+', 1, level) from dual connect by regexp_substr('" .
        //                                                         $v_mapping_offer_ids .
        //                                                         "', '[^,]+', 1, level) is not null )
        //                                                             )
        //                                                             )
        //                                                     and   a.offer_no not in (select offer_no from student_course_registeration where student_id='" .
        //                                                         $student_id .
        //                                                         "')
        //                                                     and   a.course_id not in (select course_id from student_course_reg_report where student_id='" .
        //                                                         $student_id .
        //                                                         "' and base_offer_id='" .
        //                                                         $course_offering_info->offer_id .
        //                                                         "')
        //                                                     and   (c.course_title,c.credit_hrs,c.total_marks) not in (select course_title,credit_hrs,total_marks from student_course_reg_report where student_id='" .
        //                                                         $student_id .
        //                                                         "'
        //                                                                                                             and base_offer_id='" .
        //                                                         $course_offering_info->offer_id .
        //                                                         "'
        //                                                                                                             )
        //                                                     and   nvl(a.max_capacity,0)-nvl((select count(*) from student_course_Registeration where offer_no=a.offer_no),0)>=1

        //                                                     and (
        //                                                         (c.course_title,c.credit_hrs,c.total_marks) in (select course_title,credit_hrs,total_marks from class_code_semester_courses csc,courses cs
        //                                                                                             where csc.course_id=cs.course_id
        //                                                                                             and csc.class_code_id='" .
        //                                                         $std_info->class_code_id .
        //                                                         "'
        //                                                                                             and ( csc.semester_id=(select semester_id from main_class_codes where class_code_id='" .
        //                                                         $std_info->class_code_id .
        //                                                         "')
                                                                        
        //                                                                                                 or (csc.semester_id in (50,51)
        //                                                                                                     and cs.course_title in (select course_title from courses,course_offering_detail
        //                                                                                                                                             where courses.course_id=course_offering_detail.course_id
        //                                                                                                                                             and (offer_id='" .
        //                                                         $course_offering_info->offer_id .
        //                                                         "'
        //                                                                                                                                             or (  '" .
        //                                                         $course_offering_info->offer_id .
        //                                                         "' is not null
        //                                                                                                                                             and offer_id  in (select regexp_substr('" .
        //                                                         $v_mapping_offer_ids .
        //                                                         "','[^,]+',
        //                                     1, level) from dual connect by regexp_substr('" .
        //                                                         $v_mapping_offer_ids .
        //                                                         "', '[^,]+', 1, level) is not null )))))                                            )
        //                                                                                             and cs.course_id not in (select course_id from students_exams where student_id='" .
        //                                                         $student_id .
        //                                                         "' and course_id is not null)
        //                                                             )
        //                                                         )
        //                                                     group by a.offer_id,a.offer_no,a.emp_id,a.course_id,c.course_title,c.credit_hrs,a.max_capacity,a.semester_id,a.section
        //                                                     order by decode(a.offer_id,'" .
        //                                                         $course_offering_info->offer_id .
        //                                                         "',0,a.offer_id),a.section,c.course_title",
        //                                                 );

        $new_course_reg_list = DB::select("
    SELECT
        (SELECT program_short_name 
         FROM programs 
         WHERE program_id = (SELECT program_id FROM course_offering WHERE offer_id = a.offer_id)
        ) AS type,
        c.course_title,
        a.offer_id,
        a.offer_no,
        a.emp_id,
        a.course_id,
        a.max_capacity,
        a.section,
        (SELECT semester_name FROM semesters WHERE semester_id = a.semester_id) AS Semester,
        IFNULL(a.max_capacity, 0) - IFNULL(
            (SELECT COUNT(*) FROM student_course_registeration WHERE offer_no = a.offer_no), 0
        ) AS Rseats,
        c.credit_hrs AS CrHrs,
        (SELECT emp_name FROM employees WHERE emp_id = a.emp_id) AS Lecturer,
        GROUP_CONCAT(CONCAT(LEFT(b.day,3),'(',b.session_ids,')') ORDER BY b.session_ids SEPARATOR ',') AS TimeTable
    FROM course_offering_detail a
    JOIN course_offering_timetable b ON a.offer_no = b.offer_no
    JOIN courses c ON a.course_id = c.course_id
    WHERE 
        (a.offer_id = '" . $course_offering_info->offer_id . "' 
        OR FIND_IN_SET(a.offer_id, '" . $v_mapping_offer_ids . "'))
        AND a.offer_no NOT IN (
            SELECT offer_no 
            FROM student_course_registeration 
            WHERE student_id = '" . $student_id . "'
        )
        AND a.course_id NOT IN (
            SELECT course_id 
            FROM student_course_reg_report 
            WHERE student_id = '" . $student_id . "' 
            AND base_offer_id = '" . $course_offering_info->offer_id . "'
        )
        AND (c.course_title, c.credit_hrs, c.total_marks) NOT IN (
            SELECT course_title, credit_hrs, total_marks
            FROM student_course_reg_report
            WHERE student_id = '" . $student_id . "'
            AND base_offer_id = '" . $course_offering_info->offer_id . "'
        )
        AND IFNULL(a.max_capacity, 0) - IFNULL(
            (SELECT COUNT(*) FROM student_course_registeration WHERE offer_no = a.offer_no), 0
        ) >= 1
        AND (
            (c.course_title, c.credit_hrs, c.total_marks) IN (
                SELECT cs.course_title, cs.credit_hrs, cs.total_marks
                FROM class_code_semester_courses csc
                JOIN courses cs ON csc.course_id = cs.course_id
                WHERE csc.class_code_id = '" . $std_info->class_code_id . "'
                  AND (
                        csc.semester_id = (SELECT semester_id FROM main_class_codes WHERE class_code_id = '" . $std_info->class_code_id . "')
                        OR (csc.semester_id IN (50,51)
                            AND cs.course_title IN (
                                SELECT co.course_title
                                FROM courses co
                                JOIN course_offering_detail cod ON co.course_id = cod.course_id
                                WHERE cod.offer_id = '" . $course_offering_info->offer_id . "'
                                OR FIND_IN_SET(cod.offer_id, '" . $v_mapping_offer_ids . "')
                            )
                        )
                    )
                  AND cs.course_id NOT IN (
                      SELECT course_id 
                      FROM students_exams 
                      WHERE student_id = '" . $student_id . "' AND course_id IS NOT NULL
                  )
            )
        )
    GROUP BY a.offer_id, a.offer_no, a.emp_id, a.course_id, c.course_title, c.credit_hrs, a.max_capacity, a.semester_id, a.section
    ORDER BY CASE WHEN a.offer_id = '" . $course_offering_info->offer_id . "' THEN 0 ELSE a.offer_id END, a.section, c.course_title
");
$new_course_reg_list = fetchLowercaseResults($new_course_reg_list);

                                                    @endphp

                                                    @forelse ($new_course_reg_list as $key=>$item)
                                                        @php
                                                            $check_class_code_batch_plan = DB::table('class_code_semester_courses as a')
                                                                ->leftJoin('COURSE_PREREQUISITE as b', 'a.course_id', '=', 'b.course_id')
                                                                ->where('a.class_code_id', $std_info->class_code_id)
                                                                ->where(function ($query) use ($std_info) {
                                                                    $query->where('a.semester_id', $std_info->semester_id)
                                                                          ->orWhere('a.semester_id', 50)->orWhere('a.semester_id', 51);
                                                                })
                                                                ->where('a.course_id', $item->course_id)
                                                                ->groupBy('a.semester_id', 'a.course_id')
                                                                ->exists();
$check_class_code_batch_plan = fetchLowercaseResults($check_class_code_batch_plan);

                                                        @endphp

                                                        @if ($check_class_code_batch_plan)
                                                            <tr class="available-course" data-aos="fade-up" data-aos-delay="{{ $key * 50 }}">
                                                                <td>
                                                                    <label>
                                                                        <input type="checkbox" name="checked_offer_no[]" class="checkbox-modern" value="{{ encrypt($item->offer_no) }}">
                                                                    </label>
                                                                    <input type="hidden" name="course_id[]" value="{{ encrypt($item->course_id) }}">
                                                                    <input type="hidden" name="offer_id[]" value="{{ encrypt($item->offer_id) }}">
                                                                </td>
                                                                <td>
                                                                    <div class="course-details">
                                                                        <div class="bestSellerRgt">{{ $item->type }}</div>
                                                                        <div class="course-title">
                                                                            <strong>{{ $item->course_title }}</strong>
                                                                        </div>
                                                                        <div class="course-meta">
                                                                            <span class="badge-modern badge-info-modern" style="font-size: 10px;">
                                                                                {{ $item->offer_no }} ({{ $item->course_id }},{{ $item->semester }})
                                                                            </span>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <span class="badge-modern badge-info-modern">{{ $item->crhrs }}</span>
                                                                </td>
                                                                <td>{{ $item->lecturer }}</td>
                                                                <td>{{ $item->section }}</td>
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
                                                        @endif
                                                    @empty
                                                        <tr>
                                                            <td colspan="6" class="no-records">
                                                                <i class="material-icons-round">search_off</i>
                                                                <p>No available courses found for registration</p>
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
            <div class="modal-content-modern">
                <div class="modal-header-modern">
                    <h5 class="modal-title-modern text-center w-100">
                        <i class="material-icons-round" style="vertical-align: middle; margin-right: 8px;">help_outline</i>
                        Student Course Registration Help & Guidelines
                    </h5>
                    <button type="button" class="close-modern" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" style="padding: 25px;">
                    <div class="guidelines-list">
                        @foreach ([
                            'First 2-3 days of registration will allows the students to register their regular new courses.',
                            'In first 2-3 days student cannot register failure courses.',
                            'In first 2-3 days the course mapping facility from other discipline will also be not available.',
                            'In first 2-3 days of registration regular pass students take benefit to register their new regular courses on priority basis.',
                            'After 2-3 days mapping and failure courses will show and every student can register courses on first come first serve basis.',
                            'Student having cgpa less than specified limit cannot register courses online',
                            'Student having cgpa less than specified limit needs to contact his/her HOD for course registration.',
                            'During add and drop period student can only drop two courses.',
                            'Student cannot register course which Pre Requisite not yet clear.',
                            'Student cannot register courses in same days and time slot.',
                            'Student cannot register more credit hrs than the limit specified.',
                            'Student Cannot register courses after registration end date.',
                            'To Register courses select the check boxes in front of each course and press the "Register Selected Courses Now" button'
                        ] as $index => $guideline)
                            <div class="guideline-item" data-aos="fade-up" data-aos-delay="{{ $index * 50 }}">
                                <div class="guideline-number">{{ sprintf('%02d', $index + 1) }}</div>
                                <div class="guideline-text">{{ $guideline }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="modal-footer" style="padding: 20px 25px; border-top: 1px solid #e9ecef;">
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

        $(document).ready(function() {
            // Checkbox functionality
            $(':checkbox[name=selectAllregister_course]').click(function() {
                $('.record2').prop('checked', this.checked);
            });

            // Table row hover effects
            $('.table-modern tbody tr').hover(
                function() {
                    $(this).css('transform', 'translateX(8px)');
                },
                function() {
                    $(this).css('transform', 'translateX(0)');
                }
            );

            // Card hover effects
            $('.main-card-modern, .profile-card').hover(
                function() {
                    $(this).css('transform', 'translateY(-5px)');
                },
                function() {
                    $(this).css('transform', 'translateY(0)');
                }
            );

            // Modal animation
            $('#course_reg_help_modal').on('show.bs.modal', function() {
                $(this).find('.modal-content-modern').addClass('animate__animated animate__bounceIn');
            });

            // Initialize DataTable if needed
            if ($('#example23').length) {
                $('#example23').DataTable({
                    responsive: true,
                    dom: 'Bfrtip',
                    buttons: [
                        'copy', 'csv', 'excel', 'pdf', 'print'
                    ]
                });
                $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
            }

            // Additional enhancements
            $('.clockpicker').clockpicker({
                donetext: 'Done',
            }).find('input').change(function() {
                console.log(this.value);
            });

            // Toast notifications for form submissions
            $('form').on('submit', function() {
                const form = $(this);
                if (form.attr('action').includes('delete')) {
                    toastr.info('Processing course deletion...');
                } else if (form.attr('action').includes('store')) {
                    toastr.info('Registering selected courses...');
                }
            });
        });

        // Enhanced checkbox functionality
        document.addEventListener('DOMContentLoaded', function() {
            const checkboxes = document.querySelectorAll('.checkbox-modern');
            checkboxes.forEach(checkbox => {
                checkbox.addEventListener('change', function() {
                    if (this.checked) {
                        this.parentElement.parentElement.parentElement.style.background = 'rgba(67, 97, 238, 0.05)';
                    } else {
                        this.parentElement.parentElement.parentElement.style.background = '';
                    }
                });
            });
        });
    </script>

    <style>
        .guidelines-list {
            max-height: 400px;
            overflow-y: auto;
            padding-right: 10px;
        }

        .guideline-item {
            display: flex;
            align-items: flex-start;
            gap: 15px;
            margin-bottom: 15px;
            padding: 12px;
            background: #f8f9fa;
            border-radius: 8px;
            transition: var(--transition);
        }

        .guideline-item:hover {
            background: #e9ecef;
            transform: translateX(5px);
        }

        .guideline-number {
            background: var(--primary);
            color: white;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 0.8rem;
            flex-shrink: 0;
        }

        .guideline-text {
            flex: 1;
            color: var(--dark);
            font-size: 0.9rem;
            line-height: 1.4;
        }

        .course-details {
            position: relative;
        }

        .course-title {
            margin-top: 5px;
        }

        .course-meta {
            margin-top: 5px;
        }

        .time-slot {
            display: inline-block;
            background: rgba(67, 97, 238, 0.1);
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 0.75rem;
            margin: 1px;
            color: var(--primary);
        }

        .timetable {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        /* Custom scrollbar for guidelines */
        .guidelines-list::-webkit-scrollbar {
            width: 6px;
        }

        .guidelines-list::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 3px;
        }

        .guidelines-list::-webkit-scrollbar-thumb {
            background: var(--primary);
            border-radius: 3px;
        }

        .guidelines-list::-webkit-scrollbar-thumb:hover {
            background: var(--secondary);
        }
    </style>
@endsection