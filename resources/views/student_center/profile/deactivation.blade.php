@extends('layout.main')
@section('title', 'Student Deactivation')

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

        .btn-warning-modern {
            background: linear-gradient(135deg, var(--warning) 0%, #e67e22 100%);
        }

        .btn-warning-modern:hover {
            background: linear-gradient(135deg, #e67e22 0%, var(--warning) 100%);
        }

        /* Action Section */
        .action-section {
            background: white;
            border-radius: 16px;
            box-shadow: var(--shadow-lg);
            padding: 30px;
            margin-bottom: 30px;
            transition: var(--transition);
            border-left: 4px solid var(--primary);
        }

        .action-section:hover {
            box-shadow: var(--shadow-xl);
            transform: translateY(-2px);
        }

        .section-title-modern {
            font-size: 1.3rem;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f2ff;
            display: flex;
            align-items: center;
            gap: 10px;
            position: relative;
        }

        .section-title-modern::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 60px;
            height: 2px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
            border-radius: 2px;
        }

        .section-title-modern i {
            color: var(--primary);
            font-size: 1.5rem;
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

        /* History Section */
        .history-section {
            background: white;
            border-radius: 16px;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            margin-bottom: 30px;
            transition: var(--transition);
        }

        .history-section:hover {
            box-shadow: var(--shadow-xl);
            transform: translateY(-2px);
        }

        .history-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
            padding: 20px 25px;
            position: relative;
            overflow: hidden;
        }

        .history-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.6s ease;
        }

        .history-section:hover .history-header::before {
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

        /* Badge Styles */
        .badge-modern {
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.75rem;
            text-transform: uppercase;
        }

        .badge-success {
            background: rgba(76, 201, 240, 0.15);
            color: var(--success);
            border: 1px solid rgba(76, 201, 240, 0.3);
        }

        .badge-danger {
            background: rgba(239, 35, 60, 0.15);
            color: var(--danger);
            border: 1px solid rgba(239, 35, 60, 0.3);
        }

        .badge-warning {
            background: rgba(248, 150, 30, 0.15);
            color: var(--warning);
            border: 1px solid rgba(248, 150, 30, 0.3);
        }

        .badge-secondary {
            background: rgba(108, 117, 125, 0.15);
            color: var(--gray);
            border: 1px solid rgba(108, 117, 125, 0.3);
        }

        .badge-info {
            background: rgba(67, 97, 238, 0.15);
            color: var(--primary);
            border: 1px solid rgba(67, 97, 238, 0.3);
        }

        /* Modal Styles */
        .modal-modern {
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(5px);
        }

        .modal-content-modern {
            background: white;
            border-radius: 16px;
            box-shadow: var(--shadow-xl);
            border: none;
            overflow: hidden;
        }

        .modal-header-modern {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
            border-bottom: none;
            padding: 20px 25px;
            position: relative;
            overflow: hidden;
        }

        .modal-header-modern::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.6s ease;
        }

        .modal-content-modern:hover .modal-header-modern::before {
            left: 100%;
        }

        .modal-body-modern {
            padding: 25px;
        }

        /* Error and Success Messages */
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
        }

        /* Staggered Animations */
        .stagger-animation > * {
            opacity: 0;
            animation: fadeInUp 0.6s ease-out forwards;
        }
        .stagger-animation > *:nth-child(1) { animation-delay: 0.1s; }
        .stagger-animation > *:nth-child(2) { animation-delay: 0.2s; }
        .stagger-animation > *:nth-child(3) { animation-delay: 0.3s; }
        .stagger-animation > *:nth-child(4) { animation-delay: 0.4s; }
        .stagger-animation > *:nth-child(5) { animation-delay: 0.5s; }

        .profiledata,
        .t-Body-title,
        .hidethis {
            display: none;
        }

        .alstdc {
            font-weight: 600;
            font-size: 16px;
        }
    </style>

    <div class="container-fluid py-4">
        <!-- Modern Header Section -->
        <div class="modern-header" data-aos="fade-down">
            <div class="header-content">
                <div class="page-title-section">
                    <h4>Student Deactivation and Reactivation</h4>
                    <p class="page-subtitle">Manage student status changes with proper documentation</p>
                </div>
                <div class="breadcrumb-section">
                    <nav class="modern-breadcrumb">
                        <a href="{{ route('dashboard') }}" class="breadcrumb-item">
                            <i class="material-icons-round">home</i>
                            <span>Home</span>
                        </a>
                        <span class="breadcrumb-separator">/</span>
                        <span class="breadcrumb-item active">Student Deactivation</span>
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

                @if ($alumni_std_search_message != '')
                    <div class="alert alert-danger" data-aos="fade-down">
                        <i class="material-icons-round" style="vertical-align: middle; margin-right: 8px;">error</i>
                        <span class="alstdc">{{ $alumni_std_search_message }}</span>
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
                        <p class="card-subtitle-modern">Find student by ID to manage deactivation/reactivation</p>
                    </div>
                </div>
            </div>

            <div class="card-body-modern">
                <form action="{{ route('student-deactivation') }}" method="GET">
                    <div class="row align-items-end stagger-animation">
                        <div class="col-md-4">
                            <div class="form-group-modern">
                                <label class="form-label-modern">Student ID</label>
                                <input type="text" class="form-control-modern inquiry_id_check keyupupperinput"
                                    id="search_student" name="search_student" placeholder="Enter Student ID"
                                    value="{{ isset($student_id) ? $student_id : '' }}" autocomplete="off" required>
                            </div>
                        </div>
                        <div class="col-md-2" style="margin-bottom: 20px;">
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

        <!-- Status Management Section -->
        @if ($edit_std_status == true)
            <div class="action-section hidethis" data-aos="fade-up">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="section-title-modern">
                        <i class="material-icons-round">swap_vertical_circle</i>
                        Status Management
                    </h4>
                    <button class="btn-modern" type="button" data-toggle="modal" data-target="#addeditsubstatus">
                        <i class="material-icons-round">add_circle</i>
                        Add Sub Status
                    </button>
                </div>

                <form class="form pt-3" method="post" enctype="multipart/form-data" action="{{ route('student-deactivation-store') }}">
                    @csrf

                    @if (isset($student_id))
                        <input type="hidden" name="student_id" value="{{ base64_encode($student_id) }}">
                        <input type="hidden" name="class_code_id" value="{{ isset($data->class_code_id) ? $data->class_code_id : '' }}">
                    @endif

                    <div class="row stagger-animation">
                        <div class="col-md-3">
                            <div class="form-group-modern">
                                <label class="form-label-modern">Status <span class="requiredstarcolor">*</span></label>
                                @php
                                    $get_std_status_list = DB::table('student_status')->get();
$get_std_status_list = fetchLowercaseResults($get_std_status_list);

                                @endphp
                                <select name="status" id="status" class="form-control-modern getsubstatuslistbystatus" required>
                                    <option value="">Select Status</option>
                                    @foreach ($get_std_status_list as $item)
                                        <option value="{{ $item->status }}">{{ $item->status }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group-modern">
                                <label class="form-label-modern">Sub Status</label>
                                <select class="form-control-modern substatusfilterlist" id="sub_status" name="sub_status">
                                    @php
                                        if (isset($data->status)) {
                                            $sub_status_lists = DB::table('student_sub_status')
                                                ->where('status', $data->status)
                                                ->get();
$sub_status_lists = fetchLowercaseResults($sub_status_lists);

                                        } else {
                                            $sub_status_lists = [];
                                        }
                                    @endphp
                                    <option value="" selected>Select Sub Status</option>
                                    @if (isset($data->status))
                                        @foreach ($sub_status_lists as $item)
                                            <option value="{{ $item->sub_status }}">{{ $item->sub_status }}</option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group-modern">
                                <label class="form-label-modern">Dropped Date <span class="requiredstarcolor">*</span></label>
                                <input type="date" id="dropped_date" name="dropped_date" class="form-control-modern" value="{{ date('Y-m-d') }}" required>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group-modern">
                                <label class="form-label-modern">Deactivation Semester <span class="requiredstarcolor">*</span></label>
                                @php
                                    if (isset($data->class_code_id)) {
                                        $get_class_code = DB::table('main_class_codes')
                                            ->where('class_code_id', $data->class_code_id)
                                            ->first();
$get_class_code = fetchLowercaseResults($get_class_code);

                                        $semesters_list = DB::select(
                                            'select semester_name,semester_id from semesters
                                            where semester_id in (select semester_id from program_semesters
                                            where program_id in (select program_id from main_class_codes
                                            where class_code_id=' . $data->class_code_id . '))',
                                        );
$semesters_list = fetchLowercaseResults($semesters_list);

                                        foreach ($semesters_list as $key => $value) {
                                            $semester_arr[] = $value->semester_id;
                                        }
                                        $get_semester_list = DB::table('semesters')
                                            ->whereIn('semester_id', $semester_arr)
                                            ->get();
$get_semester_list = fetchLowercaseResults($get_semester_list);

                                    }
                                @endphp
                                <select name="deactivation_semester_id" id="deactivation_semester_id" class="form-control-modern" required>
                                    <option value="">Select Semester</option>
                                    @if (isset($get_semester_list))
                                        @foreach ($get_semester_list as $item)
                                            <option value="{{ $item->semester_id }}">{{ $item->semester_name }}</option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="form-group-modern">
                                <label class="form-label-modern">Dropped Reason <span class="requiredstarcolor">*</span></label>
                                <input type="text" id="dropped_reason" name="dropped_reason" class="form-control-modern" placeholder="Enter reason for status change" required>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="d-flex justify-content-end">
                                <button id="submitBtn" type="submit" value="submitbtn" class="btn-modern">
                                    <i class="material-icons-round">save</i>
                                    Apply Changes
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <!-- History Section -->
            <div class="history-section hidethis" data-aos="fade-up">
                <div class="history-header">
                    <div class="card-header-content">
                        <div class="card-header-icon">
                            <i class="material-icons-round">history</i>
                        </div>
                        <div>
                            <h3 class="card-title-modern">Previous Drop and Activate History</h3>
                            <p class="card-subtitle-modern">Complete history of student status changes</p>
                        </div>
                    </div>
                </div>

                <div class="card-body-modern">
                    @php
                        if (isset($student_id)) {
                            $std_deactivation_history_list = DB::table('std_drop_and_activate_history')
                                ->where('student_id', $student_id)
                                ->get();
$std_deactivation_history_list = fetchLowercaseResults($std_deactivation_history_list);

                        }
                    @endphp

                    <div class="table-responsive-modern">
                        <table class="table-modern" aria-label="Previous Drop and Activate History">
                            <thead>
                                <tr>
                                    <th>Student ID</th>
                                    <th>Class Code ID</th>
                                    <th>Class Code</th>
                                    <th>Status</th>
                                    <th>Trans Date</th>
                                    <th>Entry By</th>
                                    <th>Reason</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if (isset($std_deactivation_history_list))
                                    @forelse ($std_deactivation_history_list as $item)
                                        <tr class="academic-row">
                                            <td>{{ $item->student_id }}</td>
                                            <td>{{ $item->class_code_id }}</td>
                                            <td>
                                                @php
                                                    if (isset($item->class_code_id)) {
                                                        $get_class_code = DB::table('main_class_codes')
                                                            ->where('class_code_id', $item->class_code_id)
                                                            ->first();
$get_class_code = fetchLowercaseResults($get_class_code);

                                                        $class_code_name = $get_class_code->class_code ?? 'N/A';
                                                    } else {
                                                        $class_code_name = 'N/A';
                                                    }
                                                @endphp
                                                {{ $class_code_name }}
                                            </td>
                                            <td>
                                                @switch($item->status)
                                                    @case('Active')
                                                        <span class="badge-modern badge-success">{{ $item->status }}</span>
                                                    @break

                                                    @case('Left')
                                                        <span class="badge-modern badge-danger">{{ $item->status }}</span>
                                                    @break

                                                    @case('Cancelled')
                                                        <span class="badge-modern badge-warning">{{ $item->status }}</span>
                                                    @break

                                                    @case('Dropped')
                                                        <span class="badge-modern badge-secondary">{{ $item->status }}</span>
                                                    @break

                                                    @case('Passout')
                                                    @case('Alumni')
                                                        <span class="badge-modern badge-info">{{ $item->status }}</span>
                                                    @break

                                                    @default
                                                        <span class="badge-modern badge-secondary">Unknown</span>
                                                @endswitch
                                            </td>
                                            <td>{{ date('d-M-Y', strtotime($item->trans_date)) }}</td>
                                            <td>
                                                @php
                                                    if (isset($item->entry_user)) {
                                                        $get_emp_info = DB::table('employees')
                                                            ->where('emp_id', $item->entry_user)
                                                            ->first();
$get_emp_info = fetchLowercaseResults($get_emp_info);

                                                        $entry_emp_name = $get_emp_info->emp_name ?? 'N/A';
                                                    } else {
                                                        $entry_emp_name = 'N/A';
                                                    }
                                                @endphp
                                                {{ $entry_emp_name }}
                                            </td>
                                            <td>{{ $item->reason }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" style="text-align: center; padding: 40px; color: var(--gray);">
                                                <i class="material-icons-round" style="font-size: 48px; margin-bottom: 15px;">history</i>
                                                <h4>No History Found</h4>
                                                <p>No status change history available for this student</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- Add Sub Status Modal -->
    @if ($edit_std_status == true)
        <div class="modal fade modal-modern" id="addeditsubstatus" tabindex="-1" role="dialog" aria-labelledby="addeditsubstatusLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content modal-content-modern">
                    <div class="modal-header modal-header-modern">
                        <h5 class="modal-title" id="addeditsubstatusLabel">
                            <i class="material-icons-round" style="vertical-align: middle; margin-right: 8px;">add_circle</i>
                            Student Status & Sub Status Management
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: white;">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body modal-body-modern">
                        <div class="alert alert-info" style="margin-bottom: 20px;">
                            <i class="material-icons-round" style="vertical-align: middle; margin-right: 8px;">info</i>
                            This page is used to add student sub status.
                        </div>

                        <div class="form-group-modern">
                            <label class="form-label-modern">Select Status</label>
                            @php
                                $get_std_status_list = DB::table('student_status')->get();
$get_std_status_list = fetchLowercaseResults($get_std_status_list);

                            @endphp
                            <select name="check_status" id="check_status" class="form-control-modern getsubstatusforaddsubstatus">
                                <option value="">Select Status</option>
                                @foreach ($get_std_status_list as $item)
                                    <option value="{{ $item->status }}">{{ $item->status }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="table-section-modern" style="margin-top: 20px;">
                            <form id="substatussubmitform" method="post" enctype="multipart/form-data" action="{{ route('student-deactivation-substatus-store') }}">
                                @csrf
                                <input type="hidden" name="status" class="statusvalshow">

                                <div class="table-responsive-modern">
                                    <table class="table-modern tableaddsubstatus" aria-label="Student Sub Status Management">
                                        <thead>
                                            <tr>
                                                <th width="50" align="center">
                                                    <input type="checkbox" id="selectAllfeepkg" name="selectAllfeepkg" value="1" autocomplete="off">
                                                </th>
                                                <th>Status</th>
                                                <th>Sub Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- Dynamic content will be loaded here -->
                                        </tbody>
                                    </table>
                                </div>
                            </form>
                        </div>

                        <div class="action-buttons" style="display: none; margin-top: 20px; padding: 20px 0; border-top: 1px solid #e9ecef;">
                            <div class="d-flex justify-content-between align-items-center">
                                <button class="btn-modern btn-danger-modern delete-row" type="button">
                                    <i class="material-icons-round">delete</i>
                                    Delete Selected
                                </button>
                                <div>
                                    <button class="btn-modern btn-warning-modern mr-2" type="button" data-dismiss="modal">
                                        <i class="material-icons-round">close</i>
                                        Exit
                                    </button>
                                    <button class="btn-modern mr-2 add-row" type="button">
                                        <i class="material-icons-round">add</i>
                                        Add Row
                                    </button>
                                    <button class="btn-modern" type="button" id="substatussubmitbtn">
                                        <i class="material-icons-round">save</i>
                                        Apply Changes
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

@endsection

@section('script')
    <!-- External Script Libraries -->
    <script src="{{ asset('public/assets/node_modules/sweetalert2/dist/sweetalert2.min.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <script>
        // Initialize when DOM is fully loaded
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize AOS
            AOS.init({
                duration: 800,
                easing: 'ease-in-out',
                once: true
            });

            // Enhanced form control interactions
            const formControls = document.querySelectorAll('.form-control-modern');
            formControls.forEach(control => {
                control.addEventListener('focus', function() {
                    this.parentElement.classList.add('focused');
                });

                control.addEventListener('blur', function() {
                    this.parentElement.classList.remove('focused');
                });
            });

            // Card hover effects
            const cards = document.querySelectorAll('.search-card, .profile-card, .action-section, .history-section');
            cards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-5px) scale(1.01)';
                });

                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0) scale(1)';
                });
            });

            // Auto-hide alerts
            setTimeout(function() {
                const alerts = document.querySelectorAll('.alert-success, .alert-danger, .alert-info');
                alerts.forEach(alert => {
                    alert.style.opacity = '0';
                    alert.style.transition = 'opacity 0.6s ease';
                    setTimeout(() => {
                        if (alert.parentNode) {
                            alert.remove();
                        }
                    }, 600);
                });
            }, 5000);
        });

        // jQuery Document Ready Function
        $(document).ready(function() {
            $('.adddeleterowtable').hide();

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $("#substatussubmitbtn").click(function() {
                $("#substatussubmitform").submit();
            });

            // Get Sub Status By Status Modal
            $('.getsubstatusforaddsubstatus').on('change', function(e) {
                var status = $(this).val();
                $('.statusvalshow').val(status);

                $.ajax({
                    url: "{{ route('get-sub-status-by-status-foraddsubstatus') }}",
                    type: "POST",
                    data: {
                        status: status,
                    },
                    success: function(data) {
                        $('.tableaddsubstatus tbody').empty();
                        if (data.substatus_list == 0) {
                            $('.action-buttons').show();
                        } else {
                            var add = '';
                            $.each(data.substatus_list, function(index, substatus) {
                                add += '<tr class="academic-row">';
                                add += '<td align="center">';
                                add += '<input type="checkbox" name="record2" value="1" class="row-selector" autocomplete="off">';
                                add += '</td>';
                                add += '<td style="text-align: left;">' + substatus.status + '</td>';
                                add += '<td style="text-align: left;">';
                                add += '<input type="text" name="sub_status[]" class="form-control-modern" autocomplete="off" value="' + substatus.sub_status + '">';
                                add += '</td>';
                                add += '</tr>';
                            })
                            $('.tableaddsubstatus tbody').append(add);
                            $('.action-buttons').show();
                        }
                    }
                })
            });

            // Get Sub Status By Status
            $('.getsubstatuslistbystatus').on('change', function(e) {
                var status = $(this).val();
                $.ajax({
                    url: "{{ route('get-sub-status-by-status') }}",
                    type: "POST",
                    data: {
                        status: status,
                    },
                    success: function(data) {
                        $('.substatusfilterlist').empty();
                        $('.substatusfilterlist').append('<option value="">Select Sub Status</option>');
                        $.each(data.substatus_list, function(index, substatus) {
                            $('.substatusfilterlist').append('<option value="' + substatus.sub_status + '">' + substatus.sub_status + '</option>');
                        })
                    }
                })
            });

            //Student Status & Sub Status
            $(document).ready(function() {
                $(".alert-success").delay(2000).slideUp(300);

                $(".add-row").click(function() {
                    var status = $('.getsubstatusforaddsubstatus').val();
                    if (!status) {
                        alert('Please select a status first');
                        return;
                    }

                    var add = '<tr class="academic-row">';
                    add += '<td align="center">';
                    add += '<input type="checkbox" name="record2" value="1" class="row-selector" autocomplete="off">';
                    add += '</td>';
                    add += '<td style="text-align: left;">' + status + '</td>';
                    add += '<td style="text-align: left;">';
                    add += '<input type="text" name="sub_status[]" class="form-control-modern" autocomplete="off" placeholder="Enter sub status">';
                    add += '</td>';
                    add += '</tr>';
                    $(".tableaddsubstatus tbody").append(add);
                });

                // Find and remove selected table rows
                $(".delete-row").click(function() {
                    $(".tableaddsubstatus tbody").find('input[name="record2"]').each(function() {
                        if ($(this).is(":checked")) {
                            $(this).parents("tr").remove();
                        }
                    });
                });
            });

            $(':checkbox[name=selectAllfeepkg]').click(function() {
                $(':checkbox[name=record2]').prop('checked', this.checked);
            });

            // Show/hide sections based on search results
            @if (isset($show_all_view))
                @if ($show_all_view == true)
                    $('.t-Body-title').show();
                    $('.profiledata').show();
                    $('.hidethis').show();
                @endif
            @endif
        });
    </script>
@endsection
