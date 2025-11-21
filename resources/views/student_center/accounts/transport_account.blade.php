@extends('layout.main')
@section('title', 'Student Transport Accounts')

@section('main')
    @php
        use App\Models\User;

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

        /* Transport Accounts Card */
        .transport-card {
            background: white;
            border-radius: 16px;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            margin-bottom: 30px;
            transition: var(--transition);
            border-left: 4px solid var(--primary);
            transform: translateY(0);
        }

        .transport-card:hover {
            box-shadow: var(--shadow-xl);
            transform: translateY(-3px);
        }

        .transport-header {
            /* background: linear-gradient(135deg, var(--accent) 0%, #b5179e 100%); */
            background: linear-gradient(155deg, var(--primary) 0%, var(--accent) 100%);

            color: white;
            padding: 25px;
            position: relative;
            overflow: hidden;
        }

        .transport-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.6s ease;
        }

        .transport-card:hover .transport-header::before {
            left: 100%;
        }

        .transport-content {
            padding: 30px;
        }

        /* Modern Tabs */
        .modern-tabs {
            background: white;
            border-radius: 12px;
            box-shadow: var(--shadow-sm);
            overflow: hidden;
            margin-bottom: 25px;
        }

        .tabs-header {
            display: flex;
            background: #f8f9fa;
            border-bottom: 1px solid #e9ecef;
            position: relative;
        }

        .tab-button {
            background: transparent;
            border: none;
            padding: 15px 25px;
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--gray);
            cursor: pointer;
            transition: var(--transition);
            position: relative;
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
        }

        .tab-button.active::after {
            content: '';
            position: absolute;
            bottom: -1px;
            left: 0;
            width: 100%;
            height: 3px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
        }

        .tab-content {
            display: none;
            padding: 25px;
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
            font-weight: 500;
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
        .action-buttons-modern {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 20px;
        }

        .btn-action-modern {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
            border: none;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .btn-action-modern::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.6s ease;
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }



        .btn-action-modern:hover::before {
            left: 100%;
        }

        .btn-edit {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
        }

        .btn-edit:hover {
            background: linear-gradient(135deg, var(--secondary) 0%, var(--primary) 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(67, 97, 238, 0.3);
        }

        .btn-danger-modern {
            background: linear-gradient(135deg, var(--danger) 0%, #c53030 100%);
            color: white;
        }

        .btn-danger-modern:hover {
            background: linear-gradient(135deg, #c53030 0%, var(--danger) 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(239, 35, 60, 0.3);
        }

        /* Modal Styles */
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
            max-height: 70vh;
            overflow-y: auto;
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

            .tabs-header {
                flex-direction: column;
            }

            .tab-button {
                padding: 12px 20px;
            }
        }

        @media (max-width: 576px) {
            .modern-header {
                padding: 20px;
            }

            .card-body-modern {
                padding: 20px;
            }

            .transport-content {
                padding: 20px;
            }
        }



        /* Hide elements initially */
        /* .t-Body-title {
                                                display: none;
                                            }

                                            .profiledata {
                                                display: none;
                                            } */
    </style>

    <div class="container-fluid py-4">
        <!-- Modern Header Section -->
        <div class="modern-header" data-aos="fade-down">
            <div class="header-content">
                <div class="page-title-section">
                    <h4>Student Transport Accounts</h4>
                    <p class="page-subtitle">Manage student transport accounts and fee packages</p>
                </div>
                <div class="breadcrumb-section">
                    <nav class="modern-breadcrumb">
                        <a href="{{ route('dashboard') }}" class="breadcrumb-item">
                            <i class="material-icons-round">home</i>
                            <span>Home</span>
                        </a>
                        <span class="breadcrumb-separator">/</span>
                        <span class="breadcrumb-item active">Student Transport Accounts</span>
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
                        <p class="card-subtitle-modern">Find student by ID to manage transport accounts</p>
                    </div>
                </div>
            </div>

            <div class="card-body-modern">
                <form action="{{ route('student-transport-account') }}" method="GET">
                    <div class="row align-items-end">
                        <div class="col-md-4">
                            <div class="form-group-modern">
                                <label class="form-label-modern">Student ID</label>
                                <input type="text" class="form-control-modern inquiry_id_check keyupupperinput"
                                    id="search_student" name="search_student" placeholder="Enter Student ID"
                                    value="{{ isset($student_id) ? $student_id : '' }}" autocomplete="off">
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

        <!-- Transport Accounts Card -->
        @if (isset($show_all_view) && $show_all_view == true)
            <div class="transport-card profiledata" data-aos="fade-up">
                <div class="transport-header">
                    <div class="card-header-content">
                        <div class="card-header-icon">
                            <i class="material-icons-round">directions_bus</i>
                        </div>
                        <div>
                            <h3 class="card-title-modern">Student Transport Accounts</h3>
                            <p class="card-subtitle-modern">Manage transport fees, packages, and ledger information</p>
                        </div>
                    </div>
                </div>

                <div class="transport-content">
                    <div class="modern-tabs">
                        <div class="tabs-header">
                            <button class="tab-button active" onclick="openTab(event, 'pending_balances_tab')">

                                Pending Balances
                            </button>
                            <button class="tab-button" onclick="openTab(event, 'fee_ledger_tab')">
                                <i class="material-icons-round">receipt_long</i>
                                Transport Ledger
                            </button>
                            <button class="tab-button" onclick="openTab(event, 'fee_pkg_tab')">
                                <i class="material-icons-round">assignment</i>
                                Transport Fee Package
                            </button>
                            <button class="tab-button" onclick="openTab(event, 'extra_fee_pkg_tab')">
                                <i class="material-icons-round">add_circle</i>
                                Extra Transport Fee Package
                            </button>
                        </div>



                        <!-- Pending Balances Tab -->
                        <div id="pending_balances_tab" class="tab-content active">
                            <h4 class="section-title" style="margin-bottom: 20px;">
                                <i class="material-icons-round">account_balance</i>
                                Pending Balance
                            </h4>

                            <div class="table-responsive">
                                <table class="table-modern" aria-label="Current Balance">
                                    <thead>
                                        <tr>
                                            <th class="t-Report-colHead" align="left" id="DESCRIPTION">Account</th>
                                            <th class="t-Report-colHead" align="right" id="BALANCE">Balance</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            if (isset($student_id)) {
                                                $pb = DB::select("select detail_account_id,
                                                (select detail_account_title from detail_chart_of_accounts
                                                where detail_account_id=a.detail_account_id)
account,
                                                nvl(sum(dr),0)-nvl(sum(cr),0) as balance
                                                from student_transport_ledger a
                                                where student_id='$student_id'
                                                and '$student_id' is not null
                                                group by detail_account_id
                                                order by  detail_account_id");
                                            } else {
                                                $pb = [];
                                            }

                                            $pb = fetchLowercaseResults($pb);

                                            $pending_balance_total = 0;
                                        @endphp

                                        @foreach ($pb as $row)
                                            <tr>
                                                <td class="t-Report-cell" headers="DESCRIPTION">
                                                    {{ isset($row->account) ? $row->account : '' }}
                                                </td>
                                                <td class="t-Report-cell" align="right" headers="BALANCE">
                                                    {{ isset($row->balance) ? number_format($row->balance) : '' }}

                                                    @php
                                                        $pending_balance_total += $row->balance;
                                                    @endphp
                                                </td>
                                            </tr>
                                        @endforeach

                                        <tr style="background: rgba(67, 97, 238, 0.05);">
                                            <td class="t-Report-cell" style="font-weight: 600;">
                                                <b>Total</b>
                                            </td>
                                            <td class="t-Report-cell" style="font-weight: 600;text-align: end">
                                                <b>{{ isset($pending_balance_total) ? number_format($pending_balance_total) : '' }}</b>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Transport Ledger Tab -->
                        <div id="fee_ledger_tab" class="tab-content">
                            <h4 class="section-title" style="margin-bottom: 20px;">
                                <i class="material-icons-round">receipt_long</i>
                                Transport Ledger
                            </h4>

                            <div class="table-responsive">
                                <table class="table-modern" aria-label="Fee Ledger">
                                    <thead>
                                        <tr>
                                            <th class="t-Report-colHead" align="left" id="TRANSACTION_DATE">TransDate
                                            </th>
                                            <th class="t-Report-colHead" align="left" id="TRANSACTION_ID">TransID</th>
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
                                                $fee_ledger_list = DB::select("select
                                                transaction_Date,transaction_id,narration,
                                                semester_id,
                                                (select semester_name from semesters where semester_id=a.semester_id)
as class,
                                                detail_account_id,
                                                (select detail_account_title from detail_chart_of_accounts
                                                where detail_account_id=a.detail_account_id) as account,
                                                dr,
                                                cr,
                                                sum(nvl(dr,0)-nvl(cr,0)) over (order by transaction_date,transaction_id,semester_id,detail_account_id,narration,dr,cr) as balance
                                                from student_transport_ledger a
                                                where student_id='$student_id'
                                                and '$student_id' is not null
                                                order by transaction_Date,transaction_id,semester_id,detail_account_id,narration,dr,cr");
                                            } else {
                                                $fee_ledger_list = [];
                                            }

                                            $fee_ledger_list = fetchLowercaseResults($fee_ledger_list);

                                            $dr_total = 0;
                                            $cr_total = 0;
                                        @endphp

                                        @forelse ($fee_ledger_list as $item)
                                            <tr>
                                                <td class="t-Report-cell" headers="TRANSACTION_DATE">
                                                    {{ date('d-M-y', strtotime($item->transaction_date)) }}
                                                </td>
                                                <td class="t-Report-cell" headers="TRANSACTION_ID">
                                                    {{ $item->transaction_id }}</td>

                                                <td class="t-Report-cell" headers="NARRATION">
                                                    @php
                                                        $entry['description'] = $item->narration; // Default assignment

                                                        if (str_contains($item->narration, '00:00:00')) {
                                                            // Extract the date portion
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
                                                                // Replace the date with the formatted date
                                                                $entry['description'] = str_replace(
                                                                    $matches[0] . ' 00:00:00',
                                                                    $formattedDate,
                                                                    $item->narration,
                                                                );
                                                            }
                                                        }
                                                    @endphp
                                                    {{ $entry['description'] }}</td>
                                                <td class="t-Report-cell" headers="ACCOUNT">
                                                    {{ $item->account }}
                                                </td>
                                                <td class="t-Report-cell" align="right" headers="DR">
                                                    {{ number_format($item->dr) }}
                                                    @php
                                                        $dr_total += $item->dr;
                                                        $cr_total += $item->cr;
                                                    @endphp
                                                </td>
                                                <td class="t-Report-cell" align="right" headers="CR">
                                                    {{ number_format($item->cr) }}
                                                </td>
                                                <td class="t-Report-cell" align="right" headers="BALANCE">
                                                    {{ number_format($item->balance) }}</td>
                                            </tr>
                                        @empty
                                        @endforelse
                                        <tr style="background: rgba(67, 97, 238, 0.05);">
                                            <td class="t-Report-cell" style="font-weight: 600;">Total:</td>
                                            <td class="t-Report-cell"></td>
                                            <td class="t-Report-cell"></td>
                                            <td class="t-Report-cell"></td>
                                            <td class="t-Report-cell" style="font-weight: 600;text-align: end;">
                                                {{ number_format($dr_total) }}</td>
                                            <td class="t-Report-cell" style="font-weight: 600;text-align: end;">
                                                {{ number_format($cr_total) }}</td>
                                            <td class="t-Report-cell"></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Transport Fee Package Tab -->
                        <div id="fee_pkg_tab" class="tab-content">
                            <h4 class="section-title" style="margin-bottom: 20px;">
                                <i class="material-icons-round">assignment</i>
                                Transport Fee Package
                            </h4>

                            <div class="table-responsive">
                                <table class="table-modern" aria-label="Fee Package">
                                    <thead>
                                        <tr>
                                            <th class="t-Report-colHead" align="left" id="INSTALLMENT_NO_000">Month
                                            </th>
                                            <th class="t-Report-colHead" align="left" id="MONTH_000">For Month</th>
                                            <th class="t-Report-colHead" align="left" id="ACCOUNT_000">Semester</th>
                                            <th class="t-Report-colHead" align="left" id="ACCOUNT_000">Account</th>
                                            <th class="t-Report-colHead" align="right" id="AMOUNT_000">Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $show_semester_fee = DB::select("select
                                            SEMESTER_ID,
                                            (select semester_name from semesters where semester_id=a.semester_id)
as semester,
                                            INSTALLMENT_NO,
                                            MONTH,
                                            for_month,
                                            detail_account_id,
                                            (select detail_account_title from detail_chart_of_accounts where detail_account_id=a.detail_account_id) as Account,
                                            Amount
                                            from STUDENT_TRANSPORT_FEE a
                                            where  student_id='$student_id'
                                            and '$student_id' is not null
                                            order by month,installment_no,semester");
                                            $amount_total = 0;

                                            $show_semester_fee = fetchLowercaseResults($show_semester_fee);
                                        @endphp
                                        @forelse ($show_semester_fee as $data)
                                            <tr>
                                                <td class="t-Report-cell" headers="INSTALLMENT_NO_000">
                                                    {{ date('d-M-y', strtotime($data->month)) }}
                                                </td>
                                                <td class="t-Report-cell" headers="MONTH_000">
                                                    {{ date('d-M-y', strtotime($data->for_month)) }}
                                                </td>
                                                <td class="t-Report-cell" headers="ACCOUNT_000">
                                                    {{ $data->semester }}</td>
                                                <td class="t-Report-cell" headers="ACCOUNT_000">
                                                    {{ $data->account }}
                                                </td>
                                                <td class="t-Report-cell" align="right" headers="AMOUNT_000">
                                                    {{ number_format($data->amount) }}
                                                    @php
                                                        $amount_total += $data->amount;
                                                    @endphp
                                                </td>
                                            </tr>
                                        @empty
                                        @endforelse
                                        <tr style="background: rgba(67, 97, 238, 0.05);">
                                            <td class="t-Report-cell" headers="INSTALLMENT_NO_000">
                                                <b></b>
                                            </td>
                                            <td class="t-Report-cell" headers="MONTH_000">
                                                <b>&nbsp;</b>
                                            </td>
                                            <td class="t-Report-cell" headers="ACCOUNT_000">
                                                <b>&nbsp;</b>
                                            </td>
                                            <td class="t-Report-cell" headers="ACCOUNT_000">
                                                <b>&nbsp;</b>
                                            </td>
                                            <td class="t-Report-cell" align="right" headers="AMOUNT_000"
                                                style="font-weight: 600;">
                                                <b>{{ number_format($amount_total) }}</b>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            @php
                                $userRights = User::userhaspermission(8681);
                            @endphp
                            @if ($userRights == true)
                                <div class="action-buttons-modern"> <button type="button" class="btn-action-modern"
                                        data-toggle="modal" data-target="#editpkgModal"> <i
                                            class="material-icons-round">edit</i>Edit Package</button> </div>
                            @endif
                        </div>

                        <!-- Extra Transport Fee Package Tab -->
                        <div id="extra_fee_pkg_tab" class="tab-content">
                            <h4 class="section-title" style="margin-bottom: 20px;">
                                <i class="material-icons-round">add_circle</i>
                                Extra Transport Fee Package
                            </h4>

                            <div class="table-responsive">
                                <table class="table-modern" aria-label="Extra Transport Fee Package"
                                    style="width: 100%;">
                                    <thead>
                                        <tr>
                                            <th class="t-Report-colHead" align="left" id="TRANSACTION_DATE">Trans Date
                                            </th>
                                            <th class="t-Report-colHead" align="left" id="SEMESTER">Semester</th>
                                            <th class="t-Report-colHead" align="left" id="ACCOUNT">Account</th>
                                            <th class="t-Report-colHead" align="left" id="NARRATION">Narration</th>
                                            <th class="t-Report-colHead" align="left" id="ENTRY_BY">Entry By</th>
                                            <th class="t-Report-colHead" align="right" id="DR">Dr</th>
                                            <th class="t-Report-colHead" align="right" id="CR">Cr</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            if (isset($student_id)) {
                                                $pb = DB::select("select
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
                                                from STUDENT_EXTRA_TRANSPORT_FEE a
                                                where  student_id='$student_id'
                                                and '$student_id' is not null
                                                order by transaction_Date desc");
                                            }

                                            $pb = fetchLowercaseResults($pb);
                                        @endphp

                                        @foreach ($pb as $row)
                                            <tr>
                                                <td class="t-Report-cell" headers="TRANSACTION_DATE">
                                                    {{ isset($row->transaction_date) ? date('d-M-y', strtotime($row->transaction_date)) : '' }}
                                                </td>
                                                <td class="t-Report-cell" headers="SEMESTER">
                                                    {{ isset($row->semester) ? $row->semester : '' }}
                                                </td>
                                                <td class="t-Report-cell" headers="ACCOUNT">
                                                    {{ isset($row->account) ? $row->account : '' }}
                                                </td>
                                                <td class="t-Report-cell" headers="NARRATION">
                                                    {{ isset($row->narration) ? $row->narration : '' }}
                                                </td>
                                                <td class="t-Report-cell" headers="ENTRY_BY">
                                                    {{ isset($row->entry_by) ? $row->entry_by : '' }}
                                                </td>
                                                <td class="t-Report-cell" align="right" headers="DR">
                                                    {{ isset($row->dr) ? $row->dr : '' }}
                                                </td>
                                                <td class="t-Report-cell" align="right" headers="CR">
                                                    {{ isset($row->cr) ? $row->cr : '' }}
                                                </td>
                                            </tr>
                                        @endforeach

                                        <tr style="background: rgba(67, 97, 238, 0.05);">
                                            <td class="t-Report-cell" headers="TRANSACTION_DATE"
                                                style="font-weight: 600;">
                                                <b>Total</b>
                                            </td>
                                            <td class="t-Report-cell" headers="SEMESTER"><b>&nbsp;</b></td>
                                            <td class="t-Report-cell" headers="ACCOUNT"><b>&nbsp;</b></td>
                                            <td class="t-Report-cell" headers="NARRATION"><b>&nbsp;</b></td>
                                            <td class="t-Report-cell" headers="ENTRY_BY"><b>&nbsp;</b></td>
                                            <td class="t-Report-cell" align="right" headers="DR"><b></b></td>
                                            <td class="t-Report-cell" align="right" headers="CR"><b></b></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            @php
                                $userRights = User::userhaspermission(8682);
                            @endphp
                            @if ($userRights == true)
                                <div class="action-buttons-modern">
                                    <button type="button" class="btn-action-modern btn-edit" data-toggle="modal"
                                        data-target="#extrahostelfeepkgModal">
                                        <i class="material-icons-round">add_circle</i>
                                        Extra Fee Package
                                    </button>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- Modals (preserved from original code with modern styling) -->
    <!--Extra Transport Fee Package Modal -->
    <div class="modal fade" id="extrahostelfeepkgModal" tabindex="-1" role="dialog"
        aria-labelledby="extrahostelfeepkgModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content modal-content-modern">
                <div class="modal-header modal-header-modern">
                    <h5 class="modal-title" id="extrahostelfeepkgModalLabel">
                        <i class="material-icons-round" style="vertical-align: middle; margin-right: 8px;">add_circle</i>
                        Student Extra Transport Fee Package
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"
                        style="color: white;">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body modal-body-modern">
                    <!-- Original modal content preserved -->
                    <table class="t-Report-report tablestudentextrahostelfee"
                        aria-label="Student Extra Hostel Fee Package">
                        <thead>
                            <tr>
                                <th abbr="Select Row" style="background:#343a40;color:white;" class="t-Report-colHead"
                                    align="center" id="CHECK$01">
                                    {{-- <input type="checkbox" id="selectAll" name="selectAll" value="1"> --}}
                                </th>
                                <th style="background:#343a40;color:white;" class="t-Report-colHead" align="left">Trans
                                    Date</th>
                                <th style="background:#343a40;color:white;" class="t-Report-colHead" align="left">
                                    Semester</th>
                                <th style="background:#343a40;color:white;" class="t-Report-colHead" align="left">
                                    Detail Account</th>
                                <th style="background:#343a40;color:white;" class="t-Report-colHead" align="left">
                                    Narration</th>
                                <th style="background:#343a40;color:white;" class="t-Report-colHead" align="right">Dr
                                </th>
                                <th style="background:#343a40;color:white;" class="t-Report-colHead" align="right">Cr
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $fee_package_list_formodal = [];

                                // $detail_account_list=DB::table('detail_chart_of_accounts')->where('account_status','Active')->get();
                                $detail_account_list_extra = DB::select("select detail_account_title,detail_account_id
                                    from detail_chart_of_accounts
                                    where detail_account_id in (Select detail_account_id from accounts_accessible_in_fee)
                                    or detail_account_id in (select detail_account_id from coa_heads where MAIN_ACCOUNT_TYPE='Revenue' and sub_account_id<>9)
                                    order by detail_account_title");
                                $detail_account_list_extra = fetchLowercaseResults($detail_account_list_extra);

                                if (isset($student_id)) {
                                    $detail_account_list_extra = DB::table('student_extra_transport_fee')
                                        ->selectRaw(
                                            'cms_id, semester_id, detail_account_id, transaction_date, dr,cr,narration',
                                        )
                                        ->where('student_id', $student_id)
                                        ->orderBy('transaction_date', 'ASC')
                                        ->get();
                                    $detail_account_list_extra = fetchLowercaseResults($detail_account_list_extra);

                                    $std_semester_list = DB::select("select semester_name,semester_id
                            from semesters
                            where semester_id in (select semester_id from student_semester_fee where student_id='$student_id')
                            order by semester_id");
                                    $std_semester_list = fetchLowercaseResults($std_semester_list);
                                } else {
                                    $fee_package_list_formodal = [];
                                    $std_semester_list = [];
                                    $detail_account_list_extra = [];
                                }

                            @endphp
                            @forelse ($fee_package_list_formodal as $data)
                                <tr>
                                    <td class="t-Report-cell" align="center" headers="CHECK$01">
                                        <input type="checkbox" name="record55" value="{{ $data->cms_id }}"
                                            class="u-TF-item u-TF-item--checkbox row-selector" id="f01_0001"
                                            autocomplete="off" style="margin-left: -45px;">
                                    </td>
                                    <td class="t-Report-cell" headers="FOR_MONTH">

                                        <input type="hidden" value="{{ $data->cms_id }}" name="cms_row_id[]">

                                        <input type="date" name="transaction_date[]" id=""
                                            value="{{ date('Y-m-d', strtotime($data->transaction_date)) }}"
                                            style="width: 219px;">
                                    </td>
                                    <td class="t-Report-cell" headers="SEMESTER_ID">
                                        <select name="semester_id[]" class="u-TF-item u-TF-item--select"
                                            style="width: 54px;" id="f04_0001" autocomplete="off">
                                            @foreach ($std_semester_list as $item)
                                                <option value="{{ $item->semester_id }}"
                                                    @if ($data->semester_id == $item->semester_id) selected @endif>
                                                    &nbsp;{{ $item->semester_name }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td class="t-Report-cell" headers="DETAIL_ACCOUNT_ID">

                                        <select name="detail_account_id[]" class="u-TF-item u-TF-item--select"
                                            id="f06_0001" autocomplete="off">
                                            @forelse ($detail_account_list_extra as $item)
                                                <option value="{{ $item->detail_account_id }}"
                                                    @if ($item->detail_account_id == $data->detail_account_id) selected @endif>
                                                    &nbsp;{{ $item->detail_account_title }}</option>

                                            @empty
                                            @endforelse
                                        </select>
                                    </td>
                                    <td class="t-Report-cell" align="center" headers="INSTALLMENT_NO"
                                        style="text-align:left;">
                                        <input type="text" name="narration[]" size="2" maxlength="2000"
                                            value="{{ $data->narration }}" class="u-TF-item u-TF-item--text "
                                            style="width: 296px;" autocomplete="off">
                                    </td>


                                    <td class="t-Report-cell" style="text-align: right;" headers="AMOUNT">
                                        <input type="text" name="dr[]" size="8" maxlength="2000"
                                            value="{{ $data->dr }}" class="u-TF-item u-TF-item--text "
                                            style="text-align:right;" id="f07_0001" autocomplete="off">
                                    </td>

                                    <td class="t-Report-cell" style="text-align: right;" headers="AMOUNT">
                                        <input type="text" name="cr[]" size="8" maxlength="2000"
                                            value="{{ $data->cr }}" class="u-TF-item u-TF-item--text "
                                            style="text-align:right;" id="f07_0001" autocomplete="off">
                                    </td>

                                </tr>
                            @empty
                            @endforelse

                            <tr>
                                <td class="t-Report-cell" align="center" headers="CHECK$01">
                                    <b>Total</b>
                                </td>
                                <td class="t-Report-cell" headers="TRANSACTION_ID"><b>&nbsp;</b></td>
                                <td class="t-Report-cell" headers="SEMESTER_ID"><b>&nbsp;</b></td>
                                <td class="t-Report-cell" align="center" headers="INSTALLMENT_NO">
                                    <b>&nbsp;</b>
                                </td>
                                <td class="t-Report-cell" headers="DETAIL_ACCOUNT_ID"><b>&nbsp;</b>
                                </td>
                                <td class="t-Report-cell" align="right" headers="AMOUNT"><b></b>
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%"
                        style="margin-top: 12px;">
                        <tbody>
                            <tr>
                                <td align="left">
                                    <button class="btn-action-modern btn-danger-modern" type="button"
                                        id="B86153036916416235" data-dismiss="modal">
                                        <i class="material-icons-round">close</i>
                                        Exit
                                    </button>
                                </td>
                                <td align="right">
                                    <button class="btn-action-modern btn-danger-modern delete-rowfeepkgextra"
                                        type="button" id="delete-rowfeepkgextra">
                                        <i class="material-icons-round">delete</i>
                                        Delete
                                    </button>
                                    <button class="btn-action-modern btn-edit" type="button" id="applyChangesBtn_2">
                                        <i class="material-icons-round">save</i>
                                        Apply Changes
                                    </button>
                                    <button class="btn-action-modern btn-edit add-row" type="button"
                                        id="B86152265137416234">
                                        <i class="material-icons-round">add</i>
                                        Add Row
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!--Edit Package Modal -->
    @php
        $userRights = User::userhaspermission(8681);
    @endphp
    @if ($userRights == true)
        <div class="modal fade" id="editpkgModal" tabindex="-1" role="dialog" aria-labelledby="editpkgModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content modal-content-modern">
                    <div class="modal-header modal-header-modern">
                        <h5 class="modal-title" id="editpkgModalLabel">
                            <i class="material-icons-round" style="vertical-align: middle; margin-right: 8px;">edit</i>
                            Student Transport Package
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"
                            style="color: white;">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body modal-body-modern">
                        <!-- Original modal content preserved -->
                        <div class="t-Region-body">
                            @php
                                if (isset($student_id)) {
                                    $std_semester_list = DB::select("select semester_name,semester_id
                            from semesters
                            where semester_id in (select semester_id from student_semester_fee where student_id='$student_id')
                            order by semester_id");

                                    $std_semester_list = fetchLowercaseResults($std_semester_list);
                                } else {
                                    $std_semester_list = [];
                                }
                            @endphp

                            <div class="table-responsive">
                                <table class="table-modern tablefeepkg" aria-label="Student Hostel Fee Package"
                                    style="width: 100%;">
                                    <thead>
                                        <tr>
                                            <th abbr="Select Row" class="t-Report-colHead" align="center"
                                                id="CHECK$01">
                                                <input type="checkbox" id="selectAllfeepkg" name="selectAllfeepkg"
                                                    value="1" autocomplete="off">
                                            </th>
                                            <th class="t-Report-colHead" align="left" id="SEMESTER_ID">Semester</th>
                                            <th class="t-Report-colHead" align="center" id="INSTALLMENT_NO">Sno</th>
                                            <th class="t-Report-colHead" align="left" id="DETAIL_ACCOUNT_ID">Detail
                                                Account</th>
                                            <th class="t-Report-colHead" align="left" id="FOR_MONTH">Date</th>
                                            <th class="t-Report-colHead" align="right" id="AMOUNT">Amount</th>
                                        </tr>
                                    </thead>
                                    <input type="hidden" name="semester_id" class="semesteridvalshow">
                                    <tbody>

                                        @php
                                            if (isset($student_id)) {
                                                $fee_package_list_formodal = DB::table('student_transport_fee')
                                                    ->selectRaw(
                                                        'cms_id, semester_id, installment_no, detail_account_id, month, amount',
                                                    )
                                                    ->where('student_id', $student_id)
                                                    ->orderBy('month', 'ASC')
                                                    ->get();

                                                $fee_package_list_formodal = fetchLowercaseResults(
                                                    $fee_package_list_formodal,
                                                );
                                            } else {
                                                $fee_package_list_formodal = [];
                                            }
                                        @endphp
                                        @forelse ($fee_package_list_formodal as $data)
                                            <tr>
                                                <td class="t-Report-cell" align="center" headers="CHECK$01">
                                                    <input type="checkbox" name="record2" value="{{ $data->cms_id }}"
                                                        class="u-TF-item u-TF-item--checkbox row-selector" id="f01_0001"
                                                        autocomplete="off" style="margin-left: -45px;">
                                                </td>
                                                <td class="t-Report-cell" headers="SEMESTER_ID">
                                                    <select name="semester_id[]" class="u-TF-item u-TF-item--select"
                                                        style="width: 54px;" id="f04_0001" autocomplete="off">
                                                        @foreach ($std_semester_list as $item)
                                                            <option value="{{ $item->semester_id }}"
                                                                @if ($data->semester_id == $item->semester_id) selected @endif>
                                                                &nbsp;{{ $item->semester_name }}</option>
                                                        @endforeach
                                                    </select>

                                                    <input type="hidden" value="{{ $data->cms_id }}"
                                                        name="cms_row_id[]">
                                                </td>
                                                <td class="t-Report-cell" align="center" headers="INSTALLMENT_NO">
                                                    <input type="text" name="installment_no[]" size="2"
                                                        maxlength="2000" value="{{ $data->installment_no }}"
                                                        class="u-TF-item u-TF-item--text " style="text-align:center;"
                                                        id="f05_0001" autocomplete="off">
                                                </td>
                                                <td class="t-Report-cell" headers="DETAIL_ACCOUNT_ID">
                                                  
                                                    <select name="detail_account_id[]" class="u-TF-item u-TF-item--select"
                                                        id="f06_0001" autocomplete="off">
                                                        @foreach ($detail_account_list as $item)
                                                            <option value="{{ $item->detail_account_id }}"
                                                                @if ($item->detail_account_id == $data->detail_account_id) selected @endif>
                                                                &nbsp;{{ $item->detail_account_title }}</option>
                                                        @endforeach
                                                    </select>
                                                </td>
                                                <td class="t-Report-cell" headers="FOR_MONTH">
                                                    <input type="date" name="month[]" id=""
                                                        value="{{ date('Y-m-d', strtotime($data->month)) }}"
                                                        style="width: 219px;">
                                                </td>
                                                <td class="t-Report-cell" align="right" headers="AMOUNT">
                                                    <input type="text" name="amount[]" size="8"
                                                        maxlength="2000" value="{{ $data->amount }}"
                                                        class="u-TF-item u-TF-item--text " style="text-align:right;"
                                                        id="f07_0001" autocomplete="off">
                                                </td>
                                            </tr>
                                        @empty
                                        @endforelse

                                        <tr style="background: rgba(67, 97, 238, 0.05);">
                                            <td class="t-Report-cell" align="center" headers="CHECK$01">
                                                <b>Total</b>
                                            </td>
                                            <td class="t-Report-cell" headers="TRANSACTION_ID"><b>&nbsp;</b></td>
                                            <td class="t-Report-cell" headers="SEMESTER_ID"><b>&nbsp;</b></td>
                                            <td class="t-Report-cell" align="center" headers="INSTALLMENT_NO">
                                                <b>&nbsp;</b>
                                            </td>
                                            <td class="t-Report-cell" headers="DETAIL_ACCOUNT_ID"><b>&nbsp;</b>
                                            </td>
                                            <td class="t-Report-cell" align="right" headers="AMOUNT"><b></b>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="action-buttons-modern" style="margin-top: 20px;">
                                <button class="btn-action-modern btn-danger-modern" type="button"
                                    id="B86153036916416235" data-dismiss="modal">
                                    <i class="material-icons-round">close</i>
                                    Exit
                                </button>
                                <button class="btn-action-modern btn-danger-modern delete-rowfeepkg" type="button"
                                    id="B86151397895416232">
                                    <i class="material-icons-round">delete</i>
                                    Delete
                                </button>
                                <button class="btn-action-modern btn-edit" type="button" id="applyChangesBtn">
                                    <i class="material-icons-round">save</i>
                                    Apply Changes
                                </button>
                                <button class="btn-action-modern btn-edit add-rowfeepkg" type="button"
                                    id="B86152265137416234">
                                    <i class="material-icons-round">add</i>
                                    Add Row
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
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
        function openTab(evt, tabName) {
            const clickedBtn = evt.target.closest(".tab-button");
            if (!clickedBtn) return;

            document.querySelectorAll(".tab-content").forEach((tab) => {
                tab.classList.remove("active");
            });

            document.querySelectorAll(".tab-button").forEach((btn) => {
                btn.classList.remove("active");
            });

            document.getElementById(tabName).classList.add("active");
            clickedBtn.classList.add("active");
        }

        // Initialize when DOM is fully loaded
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize AOS (Animate On Scroll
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
            const cards = document.querySelectorAll('.search-card, .profile-card, .transport-card');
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
                    this.style.transform = 'translateX(8px)';
                });

                row.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateX(0)';
                });
            });

            // Action button hover effects
            const actionButtons = document.querySelectorAll('.btn-action-modern');
            actionButtons.forEach(button => {
                button.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-2px)';
                });

                button.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });
        });

        @if (isset($show_all_view))
            @if ($show_all_view == true)
                $(document).ready(function() {
                    $('.t-Body-title').show();
                    $('.profiledata').show();
                });
            @endif
        @endif

        $(document).ready(function() {

            const semesterListss = @json($std_semester_list ?? []);
            const detailAccountListss = @json($detail_account_list ?? []);
            const semesterList = @json($std_semester_list);
            const detailaccextraList = @json($detail_account_list);


            $(".add-row").click(function() {
                var add = '<tr>';
                add +=
                    '<td class="t-Report-cell" align="center" headers="CHECK$01"><input type="checkbox" name="record55" style="margin-left: -19px;"></td>';
                add +=
                    '<td class="t-Report-cell" headers="TRANSACTION_DATE"><input type="date" name="transaction_date[]" value="<?php echo date('Y-m-d'); ?>" id="transaction_date" style="width: 219px;"></td>';
                add += '<td class="t-Report-cell" headers="SEMESTER_ID">';
                add +=
                    '<select name="semester_id[]" class="u-TF-item u-TF-item--select " id="f04_0001" autocomplete="off" style="width: 54px;">';

                // Dynamically populate the semester dropdown
                semesterList.forEach(function(semester) {
                    add += '<option value="' + semester.semester_id + '">' + semester
                        .semester_name + '</option>';
                });

                add += '</select>';
                add += '</td>';

                add += '<td class="t-Report-cell" headers="DETAIL_ACCOUNT_ID">';
                add +=
                    '<select name="detail_account_id[]" class="u-TF-item u-TF-item--select " id="f04_0001" autocomplete="off">';

                // Dynamically populate the semester dropdown
                detailaccextraList.forEach(function(dtlacc) {
                    add += '<option value="' + dtlacc.detail_account_id + '">' + dtlacc
                        .detail_account_title + '</option>';
                });

                add += '</select>';
                add += '</td>';
                add += '<td class="t-Report-cell" headers="NARRATION" style="text-align:left;">';
                add +=
                    ' <input type="text" name="narration[]" size="25" maxlength="2000" style="width: 296px;" id="f04_0001" autocomplete="off">';
                add += '</td>';
                add +=
                    '<td class="t-Report-cell" align="right" headers="DR"><input type="text" name="dr[]" size="5" maxlength="2000" value="" id="f05_0001" autocomplete="off"></td>';
                add += '<td class="t-Report-cell" align="right" headers="CR">';
                add +=
                    '<input type="text" name="cr[]" size="5" maxlength="2000" value="" id="f06_0001" autocomplete="off">';
                add += '</td>';
                add += '</tr>';
                $(".tablestudentextrahostelfee tbody").find("tr:last").before(add);
            });

            // Find and remove selected table rows
            $(".delete-row").click(function() {
                $(".tablestudentextrahostelfee tbody").find('input[name="record"]').each(function() {
                    if ($(this).is(":checked")) {
                        $(this).parents("tr").remove();
                    }
                });
            });

            $(':checkbox[name=selectAll]').click(function() {
                $(':checkbox[name=record]').prop('checked', this.checked);
            });

            /* -----------------------------
               ADD NEW ROW – Transport Fee
            ------------------------------*/
            $(".add-rowfeepkg").click(function() {

                let semesterOptions = "";
                semesterListss.forEach(s => {
                    semesterOptions +=
                        `<option value="${s.semester_id}">${s.semester_name}</option>`;
                });

                let detailOptions = "";
                detailAccountListss.forEach(s => {
                    detailOptions +=
                        `<option value="${s.detail_account_id}">${s.detail_account_title}</option>`;
                });

                const newRow = `
        <tr>
            <td align="center">
                <input type="checkbox" name="record2" class="row-selector" style="margin-left:-45px;">
            </td>

            <td>
                <select name="semester_id[]" class="u-TF-item u-TF-item--select" style="width:54px;">
                    ${semesterOptions}
                </select>
                <input type="hidden" name="cms_row_id[]" value="">
            </td>

            <td align="center">
                <input type="text" name="installment_no[]" class="u-TF-item u-TF-item--text" value="1" style="text-align:center;">
            </td>

            <td>
                <select name="detail_account_id[]" class="u-TF-item u-TF-item--select">
                    ${detailOptions}
                </select>
            </td>

            <td>
                <input type="date" name="month[]" value="{{ date('Y-m-d') }}" style="width:219px;">
            </td>

            <td align="right">
                <input type="text" name="amount[]" class="u-TF-item u-TF-item--text" style="text-align:right;">
            </td>
        </tr>
        `;

                $(".tablefeepkg tbody tr:last").before(newRow);
            });

            /* -----------------------------
                DELETE SELECTED ROWS
            ------------------------------*/
            $(".delete-rowfeepkg").click(function() {

                let idsToDelete = [];

                $(".tablefeepkg tbody input[name='record2']:checked").each(function() {
                    const rowId = $(this).val();
                    if (rowId !== "1" && rowId !== "") idsToDelete.push(rowId); // 1 = new rows
                });

                if ($(".tablefeepkg tbody input[name='record2']:checked").length === 0) {
                    alert("Please select at least one row.");
                    return;
                }

                if (!confirm("Are you sure you want to delete selected rows?")) {
                    return;
                }

                // Only delete from DB if ID exists
                if (idsToDelete.length > 0) {
                    $.ajax({
                        url: "/studentcenter/accounts/transport/delete/fee",
                        type: "POST",
                        data: {
                            _token: $('meta[name="csrf-token"]').attr('content'),
                            ids: idsToDelete
                        },
                        success: function() {
                            $(".tablefeepkg tbody input[name='record2']:checked")
                                .closest("tr").remove();

                            alert("Deleted Successfully");
                        },
                        error: function() {
                            alert("Error deleting records.");
                        }
                    });
                } else {
                    // Only remove (new) rows from UI
                    $(".tablefeepkg tbody input[name='record2']:checked")
                        .closest("tr").remove();
                }

            });

            /* --------------------------------
                SELECT ALL CHECKBOX
            --------------------------------*/
            $("#selectAllfeepkg").change(function() {
                $("input[name='record2']").prop("checked", this.checked);
            });

            /* -----------------------------
                APPLY CHANGES – UPDATE ALL
            ------------------------------*/
            $("#applyChangesBtn").click(function() {

                const student_id = $("#search_student").val();
                let data = [];

                $(".tablefeepkg tbody tr").each(function() {

                    // ignore total row (last row)
                    if ($(this).find("td").length < 6) return;

                    const semesterId = $(this).find('select[name="semester_id[]"]').val();
                    const installmentNo = $(this).find('input[name="installment_no[]"]').val();
                    const detailAccountId = $(this).find('select[name="detail_account_id[]"]')
                        .val();
                    const month = $(this).find('input[name="month[]"]').val();
                    const amount = $(this).find('input[name="amount[]"]').val();
                    const cmsRowId = $(this).find('input[name="cms_row_id[]"]').val() ?? "";

                    if (!semesterId || !detailAccountId || !month || !amount) {
                        return; // skip invalid rows
                    }

                    data.push({
                        semester_id: semesterId,
                        installment_no: installmentNo,
                        detail_account_id: detailAccountId,
                        month: month,
                        amount: amount,
                        cms_row_id: cmsRowId
                    });
                });

                $.ajax({
                    url: '{{ route('student-transport-account-update-fee') }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        student_id: student_id,
                        feeData: data
                    },
                    success: function(response) {
                        alert("Updated Successfully");
                        location.reload();
                    },
                    error: function() {
                        alert("Error saving data.");
                    }
                });

            });

            $('#pending_balances_tab').show();



            $("#editpkgsubmitbtn").click(function() {
                $("#editpkgsubmitform").submit();
            });

            // Get Semester Fee By Semester id Modal
            $('.getsemesterfeeforeditpkg').on('change', function(e) {
                var semester_id = $(this).val();
                $('.semesteridvalshow').val(semester_id);
                // alert(status);
                $.ajax({
                    url: "{{ route('get-semester-fee-by-semesterid-foreditpkg') }}",
                    type: "POST",
                    data: {
                        semester_id: semester_id,
                    },
                    success: function(data) {
                        // $('.substatusfilterlist').empty();
                        // $('.substatusfilterlist').append('<option value="">Select</option>');
                        $('.tablefeepkg tbody').empty();
                        if (data.substatus_list == 0) {

                        } else {
                            var add = '';
                            $.each(data.semesterfee_list, function(index, substatus) {
                                add += '<tr>';
                                add +=
                                    '<td class="t-Report-cell" align="center" headers="CHECK$01">';
                                add +=
                                    '<input type="checkbox" name="record2" value="1" class="u-TF-item u-TF-item--checkbox row-selector" id="f01_0001" autocomplete="off" style="margin-left: -23px;">';
                                add += '</td>';
                                add +=
                                    '<td class="t-Report-cell" align="center" headers="INSTALLMENT_NO" style="text-align: left;">' +
                                    substatus.status + '</td>';
                                add +=
                                    '<td class="t-Report-cell" align="center" headers="INSTALLMENT_NO" style="text-align: left;">';
                                add +=
                                    ' <input type="text" name="sub_status[]" class="u-TF-item u-TF-item--text" style="width: 543px;" id="sub_status" autocomplete="off" value="' +
                                    substatus.sub_status + '" >';
                                add += '</td>';
                                add += '</tr>';
                            })
                            $('.tablefeepkg tbody').append(add);
                        }
                    }
                })
            });

            $('#applyChangesBtn_2').click(function() {
                let data = [];
                student_id = $('#search_student').val();
                $('table.tablestudentextrahostelfee tbody tr').each(function() {
                    const row = $(this);

                    // if (row.find('input[type="checkbox"]').is(':checked')) { // Process only selected rows
                    const semesterId = row.find('select[name="semester_id[]"]').val();
                    const dr = row.find('input[name="dr[]"]').val();
                    const cr = row.find('input[name="cr[]"]').val();
                    const detailAccountId = row.find(
                        'select[name="detail_account_id[]"]').val();
                    const transaction_date = row.find(
                        'input[name="transaction_date[]"]').val();
                    const narration = row.find('input[name="narration[]"]').val();
                    const cms_row_id = row.find('input[name="cms_row_id[]"]').val();

                    data.push({
                        semester_id: semesterId,
                        detail_account_id: detailAccountId,
                        transaction_date: transaction_date,
                        narration: narration,
                        dr: dr,
                        cr: cr,
                        cms_row_id: cms_row_id
                    });
                    // }
                });

                // Send AJAX request
                $.ajax({
                    url: '{{ route('student-transport-account-update-fee-extra') }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        feeData: data,
                        student_id: student_id
                    },
                    success: function(response) {
                        if (response.status === 'error') {
                            alert(response.message);
                        } else {
                            alert('Updated Successfully');
                            location.reload();
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('AJAX Error: ', error);
                        alert('An unexpected error occurred. Please try again.');
                    }
                });
            });

            $(".delete-rowfeepkgextra").click(function() {
                let idsToDelete = [];

                // Collect all checked record IDs
                $(".tablestudentextrahostelfee tbody").find('input[name="record55"]').each(function() {
                    if ($(this).is(":checked")) {
                        idsToDelete.push($(this).val()); // Collect the cms_id
                    }
                });

                if (idsToDelete.length > 0) {
                    // Confirm deletion
                    if (!confirm("Are you sure you want to delete the selected records?")) {
                        return; // Exit if not confirmed
                    }

                    // AJAX request to delete the records
                    $.ajax({
                        url: "/studentcenter/accounts/transport/delete/fee/extra", // Update with your route
                        type: "POST",
                        data: {
                            _token: $('meta[name="csrf-token"]').attr('content'), // CSRF token
                            ids: idsToDelete, // Pass the IDs to delete
                        },
                        success: function(response) {
                            // Remove the rows from the table
                            $(".tablestudentextrahostelfee tbody").find(
                                'input[name="record55"]').each(function() {
                                if ($(this).is(":checked")) {
                                    $(this).parents("tr").remove();
                                }
                            });
                            alert('Deleted Successfully'); // Success message
                            location.reload(); // Reload the page

                        },
                        error: function() {
                            alert("Error deleting records. Please try again.");
                        }
                    });
                } else {
                    alert("Please select at least one record to delete.");
                }
            });

            $(':checkbox[name=selectAllfeepkg]').click(function() {
                $(':checkbox[name=record55]').prop('checked', this.checked);
            });



            // Toast notifications for better user feedback
            function showToast(message, type = 'success') {
                toastr.options = {
                    "closeButton": true,
                    "debug": false,
                    "newestOnTop": true,
                    "progressBar": true,
                    "positionClass": "toast-top-right",
                    "preventDuplicates": false,
                    "onclick": null,
                    "showDuration": "300",
                    "hideDuration": "1000",
                    "timeOut": "5000",
                    "extendedTimeOut": "1000",
                    "showEasing": "swing",
                    "hideEasing": "linear",
                    "showMethod": "fadeIn",
                    "hideMethod": "fadeOut"
                };

                if (type === 'success') {
                    toastr.success(message);
                } else if (type === 'error') {
                    toastr.error(message);
                } else if (type === 'warning') {
                    toastr.warning(message);
                } else {
                    toastr.info(message);
                }
            }

        });
    </script>
@endsection
