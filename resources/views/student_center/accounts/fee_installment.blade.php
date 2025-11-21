@extends('layout.main')
@section('title', 'Student Installment')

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
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.6/css/jquery.dataTables.min.css">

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

        /* Installment Section */
        .installment-section {
            background: white;
            border-radius: 16px;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            margin-bottom: 30px;
            transition: var(--transition);
        }

        .installment-section:hover {
            box-shadow: var(--shadow-xl);
            transform: translateY(-2px);
        }

        .section-header-modern {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 20px 25px;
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

        .installment-section:hover .section-header-modern::before {
            left: 100%;
        }

        .section-header-content {
            display: flex;
            align-items: center;
            gap: 15px;
            position: relative;
            z-index: 2;
        }

        .section-header-icon {
            width: 50px;
            height: 50px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
        }

        .installment-section:hover .section-header-icon {
            transform: rotate(10deg) scale(1.1);
            background: rgba(255, 255, 255, 0.3);
        }

        .section-header-icon i {
            font-size: 24px;
            color: white;
        }

        .section-title-modern {
            font-size: 1.4rem;
            font-weight: 600;
            margin: 0;
            color: white;
        }

        .section-subtitle-modern {
            font-size: 0.9rem;
            opacity: 0.9;
            margin: 4px 0 0 0;
            color: rgba(255, 255, 255, 0.8);
        }

        /* Dues Badge */
        .dues-badge {
            background: linear-gradient(135deg, var(--danger) 0%, #c53030 100%);
            color: white;
            padding: 15px 20px;
            border-radius: 12px;
            font-size: 1.5rem;
            font-weight: 600;
            text-align: center;
            box-shadow: 0 4px 15px rgba(239, 35, 60, 0.3);
            animation: pulse 2s infinite;
            margin-bottom: 20px;
        }

        /* Form Grid */
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 25px;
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
        .action-buttons {
            display: flex;
            justify-content: flex-end;
            gap: 15px;
            padding: 20px 30px;
            background: #f8f9fa;
            border-top: 1px solid #e9ecef;
            position: relative;
            overflow: hidden;
        }

        .action-buttons::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, var(--primary), var(--accent), var(--success));
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.6s ease;
        }

        .installment-section:hover .action-buttons::before {
            transform: scaleX(1);
        }

        .btn-outline-modern {
            background: transparent;
            border: 2px solid var(--gray);
            color: var(--gray);
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            display: flex;
            align-items: center;
            gap: 8px;
            position: relative;
            overflow: hidden;
        }

        .btn-outline-modern::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(108, 117, 125, 0.2), transparent);
            transition: left 0.6s ease;
        }

        .btn-outline-modern:hover::before {
            left: 100%;
        }

        .btn-outline-modern:hover {
            background: var(--gray);
            color: white;
            transform: translateY(-2px) scale(1.05);
            box-shadow: 0 4px 15px rgba(108, 117, 125, 0.3);
            border-color: var(--gray);
        }

        /* Checkbox Styles */
        .largerCheckbox {
            width: 18px;
            height: 18px;
            cursor: pointer;
            transition: all 0.3s ease;
            border-radius: 4px;
        }

        .largerCheckbox:checked {
            background-color: var(--primary);
            border-color: var(--primary);
            transform: scale(1.1);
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

        /* Alert Styles */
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

        /* No Records */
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

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
            20%, 40%, 60%, 80% { transform: translateX(5px); }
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

        /* Responsive Design */
        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
            .profile-content {
                flex-direction: column;
                text-align: center;
            }
            .action-buttons {
                flex-direction: column;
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
                    <h4>Student Installment Management</h4>
                    <p class="page-subtitle">Manage student fee installments and payment schedules</p>
                </div>
                <div class="breadcrumb-section">
                    <nav class="modern-breadcrumb">
                        <a href="{{ route('dashboard') }}" class="breadcrumb-item">
                            <i class="material-icons-round">home</i>
                            <span>Home</span>
                        </a>
                        <span class="breadcrumb-separator">/</span>
                        <span class="breadcrumb-item active">Student Installment</span>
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
                        <p class="card-subtitle-modern">Find student by ID to manage installments</p>
                    </div>
                </div>
            </div>

            <div class="card-body-modern">
                <form action="{{ route('fee-installment') }}" method="GET">
                    <div class="row align-items-end">
                        <div class="col-md-4">
                            <div class="form-group-modern">
                                <label class="form-label-modern">Student ID</label>
                                <input type="text" class="form-control-modern inquiry_id_check keyupupperinput get_search_std_id"
                                    id="search_student" name="search_student" placeholder="Enter Student ID"
                                    value="{{ isset($student_id) ? $student_id : '' }}" autocomplete="off" required>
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
                                    {{ $data->student_name }} S/D O {{ $data->father_name }}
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
                    <i class="material-icons-round" style="vertical-align: middle; margin-right: 8px;">person_off</i>
                    Student Not Found
                </div>
            @endif
        @endif

        <!-- Main Installment Content -->
        @if (isset($show_all_view) && $show_all_view == true)
            <div class="profiledata">
                <div class="row">
                    <div class="col-12">
                        <!-- Installment Management Section -->
                        <div class="installment-section" data-aos="fade-up">
                            <div class="section-header-modern">
                                <div class="section-header-content">
                                    <div class="section-header-icon">
                                        <i class="material-icons-round">payments</i>
                                    </div>
                                    <div>
                                        <h3 class="section-title-modern">Fee Installment Management</h3>
                                        <p class="section-subtitle-modern">Manage student fee payments and installment schedules</p>
                                    </div>
                                </div>
                            </div>

                            <div class="p-4">
                                @php
                                    $std_info = DB::table('students_enrollment_report')
                                        ->where('student_id', $student_id)
                                        ->first();
                                    $std_info = fetchLowercaseResults($std_info);
                                @endphp

                                @if (session()->has('success'))
                                    <div class="alert alert-success" data-aos="fade-down">
                                        <i class="material-icons-round" style="vertical-align: middle; margin-right: 8px;">check_circle</i>
                                        {{ session()->get('success') }}
                                    </div>
                                @endif

                                @if (session()->has('error'))
                                    <div class="alert alert-danger" data-aos="fade-down">
                                        <i class="material-icons-round" style="vertical-align: middle; margin-right: 8px;">error</i>
                                        {{ session()->get('error') }}
                                    </div>
                                @endif

                                <div id="message"></div>

                                <div class="row">
                                    <!-- Apply Installment Form -->
                                    <div class="col-lg-6">
                                        <div class="installment-section" style="margin-bottom: 0;">
                                            <div class="section-header-modern">
                                                <div class="section-header-content">
                                                    <div class="section-header-icon">
                                                        <i class="material-icons-round">add_circle</i>
                                                    </div>
                                                    <div>
                                                        <h3 class="section-title-modern">Apply New Installment</h3>
                                                        <p class="section-subtitle-modern">Create new installment plan for student</p>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="p-4">
                                                <form id="installmentForm_post" class="form pt-3" method="POST"
                                                    action="{{ route('fee-installment-post') }}">
                                                    @csrf
                                                    @php
                                                        $due_payment = DB::select(
                                                            "select nvl(sum(dr),0)-nvl(sum(cr),0) as v_dues from student_ledger where student_id='" .
                                                                $student_id .
                                                                "'",
                                                        );
                                                        $due_payment = fetchLowercaseResults($due_payment);
                                                        if (isset($due_payment[0])) {
                                                            $std_due_payment = $due_payment[0]->v_dues;
                                                        } else {
                                                            $std_due_payment = '';
                                                        }
                                                    @endphp
                                                    <input type="hidden" name="inst_std_id"
                                                        value="{{ isset($student_id) ? $student_id : '' }}">
                                                    <input type="hidden" name="std_due_payment"
                                                        value="{{ isset($std_due_payment) ? $std_due_payment : '' }}">

                                                    <div class="dues-badge">
                                                        <i class="material-icons-round" style="vertical-align: middle; margin-right: 8px;">account_balance_wallet</i>
                                                        Student Dues: <span id="balance_amt">{{ $std_due_payment }}</span>
                                                    </div>

                                                    <div class="form-grid">
                                                        <div class="form-group-modern">
                                                            <label class="form-label-modern">Amount <span class="requiredstarcolor">*</span></label>
                                                            <input type="text" class="form-control-modern" name="installment_amount" required>
                                                        </div>

                                                        <div class="form-group-modern">
                                                            <label class="form-label-modern">No. of Installments</label>
                                                            <select class="form-control-modern" name="total_installment">
                                                                <option value="1">1 Installment</option>
                                                                <option value="2">2 Installments</option>
                                                                <option value="3">3 Installments</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="form-group-modern">
                                                        <label class="form-label-modern">Remarks</label>
                                                        <textarea name="remarks" class="form-control-modern" cols="30" rows="4" placeholder="Enter any additional remarks..."></textarea>
                                                    </div>

                                                    <button type="submit" class="btn-modern" style="background: linear-gradient(135deg, var(--success) 0%, #00a8cc 100%);">
                                                        <i class="material-icons-round">save</i>
                                                        Submit Installment
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Installment History -->
                                    <div class="col-lg-6">
                                        <div class="installment-section" style="margin-bottom: 0;">
                                            <div class="section-header-modern">
                                                <div class="section-header-content">
                                                    <div class="section-header-icon">
                                                        <i class="material-icons-round">history</i>
                                                    </div>
                                                    <div>
                                                        <h3 class="section-title-modern">Installment History</h3>
                                                        <p class="section-subtitle-modern">View and manage existing installments</p>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="p-4">
                                                <form id="installmentForm">
                                                    @csrf
                                                    <input type="hidden" name="inst_std_id" value="{{ $student_id }}">

                                                    <div class="action-buttons" style="padding: 0 0 20px 0; background: transparent; border: none;">
                                                        <button type="button" id="updateButton" class="btn-outline-modern">
                                                            <i class="material-icons-round">update</i>
                                                            Update Selected
                                                        </button>
                                                        <button type="button" id="deleteButton" class="btn-outline-modern" style="border-color: var(--danger); color: var(--danger);">
                                                            <i class="material-icons-round">delete</i>
                                                            Delete Selected
                                                        </button>
                                                    </div>

                                                    <div class="table-responsive">
                                                        <table class="table-modern">
                                                            <thead>
                                                                <tr>
                                                                    <th width="50" class="text-center">
                                                                        <input type="checkbox" id="checkedAll" class="largerCheckbox">
                                                                    </th>
                                                                    <th>S.No</th>
                                                                    <th>Offer Type</th>
                                                                    <th>Installment Date</th>
                                                                    <th>Narration</th>
                                                                    <th>Amount</th>
                                                                    <th>Created By</th>
                                                                    <th>Status</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody class="installment_listbody">
                                                                @forelse ($installment_list as $key => $val)
                                                                    <tr data-installment-id="{{ $val->installment_id }}" data-aos="fade-up" data-aos-delay="{{ $key * 50 }}">
                                                                        <td class="text-center">
                                                                            <input type="checkbox" name="installment_ids[]" value="{{ $val->installment_id }}" class="largerCheckbox">
                                                                        </td>
                                                                        <td>{{ ++$key }}</td>
                                                                        <td>
                                                                            <span class="badge" style="background: rgba(67, 97, 238, 0.1); color: var(--primary); padding: 4px 8px; border-radius: 6px;">
                                                                                {{ $val->offer_type }}
                                                                            </span>
                                                                        </td>
                                                                        <td>
                                                                            <input type="hidden" name="installment_id[]" value="{{ $val->installment_id }}">
                                                                            <div class="input-group">
                                                                                <input type="text" name="installment_date[]" class="form-control-modern installment-date"
                                                                                    value="{{ $val->installment_date != null ? date('d-M-y', strtotime($val->installment_date)) : date('d-M-y') }}">
                                                                                <div class="input-group-append">
                                                                                    <span class="input-group-text" style="background: var(--primary); color: white; border: none;">
                                                                                        <i class="material-icons-round">calendar_today</i>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td>{{ $val->narration }}</td>
                                                                        <td>
                                                                            <input type="number" name="amount[]" value="{{ $val->amount }}" class="form-control-modern">
                                                                        </td>
                                                                        <td>
                                                                            @php
                                                                                $emp_name = DB::table('employees')
                                                                                    ->where('emp_id', $val->created_by)
                                                                                    ->first();
                                                                                $emp_name = fetchLowercaseResults($emp_name);
                                                                            @endphp
                                                                            {{ isset($emp_name->emp_name) ? $emp_name->emp_name : '' }}
                                                                        </td>
                                                                        <td>
                                                                            <select name="enable_flag[]" class="form-control-modern">
                                                                                <option value="Y" @if ($val->enable_flag == 'Y') selected @endif>
                                                                                    <span style="color: var(--success);">Active</span>
                                                                                </option>
                                                                                <option value="N" @if ($val->enable_flag == 'N') selected @endif>
                                                                                    <span style="color: var(--danger);">Inactive</span>
                                                                                </option>
                                                                            </select>
                                                                        </td>
                                                                    </tr>
                                                                @empty
                                                                    <tr>
                                                                        <td colspan="8" class="text-center" style="padding: 40px;">
                                                                            <i class="material-icons-round" style="font-size: 48px; color: var(--gray); opacity: 0.5;">receipt</i>
                                                                            <p style="color: var(--gray); margin: 10px 0 0 0;">No installment records found</p>
                                                                        </td>
                                                                    </tr>
                                                                @endforelse
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="{{ asset('public/assets/node_modules/wizard/jquery.steps.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/wizard/jquery.validate.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/sweetalert2/dist/sweetalert2.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/dropify/dist/js/dropify.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/inputmask/dist/min/jquery.inputmask.bundle.min.js') }}"></script>
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <script>
        // Initialize AOS
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true
        });

        $(document).ready(function() {
            // Initialize datepicker
            $(".installment-date").datepicker({
                dateFormat: "d-M-y",
                changeMonth: true,
                changeYear: true,
            });

            // Installment form submission
            $('#installmentForm_post').on('submit', function(e) {
                e.preventDefault();

                $.ajax({
                    url: $(this).attr('action'),
                    type: 'POST',
                    data: $(this).serialize(),
                    success: function(response) {
                        if (response.status == true) {
                            $('#installmentForm_post')[0].reset();
                            $('#balance_amt').text(response.std_due_payment);
                            fetchInstallmentHistory();
                            toastr.options = {
                                "showDuration": "300",
                                "hideDuration": "6000",
                                "timeOut": "9000",
                            }
                            toastr.success('Installment added successfully.');
                        } else {
                            toastr.error('Error: ' + response.message);
                        }
                    },
                    error: function(xhr, status, error) {
                        toastr.error('An error occurred: ' + error);
                    }
                });
            });

            // Fetch installment history
            function fetchInstallmentHistory() {
                std_id = $('#search_student').val();
                $.ajax({
                    url: '{{ route('fetch-installment-history') }}',
                    type: 'GET',
                    data: {
                        inst_std_id: std_id
                    },
                    success: function(data) {
                        $('.installment_listbody').html(data);
                        $(".installment-date").datepicker({
                            dateFormat: "d-M-y",
                            changeMonth: true,
                            changeYear: true,
                        });
                    },
                    error: function(xhr, status, error) {
                        toastr.error('An error occurred while fetching history: ' + error);
                    }
                });
            }

            // Delete selected installments
            $('#deleteButton').click(function() {
                if (confirm("Are you sure you want to delete selected installments?")) {
                    $.ajax({
                        url: '{{ route('students_installment.update_delete') }}',
                        type: 'POST',
                        data: $('#installmentForm').serialize() + '&action=delete',
                        success: function(response) {
                            $('#balance_amt').text(response.std_due_payment);
                            toastr.options = {
                                "showDuration": "300",
                                "hideDuration": "6000",
                                "timeOut": "9000",
                            }
                            toastr.error('Installments deleted successfully.');
                            $('input[name="installment_ids[]"]:checked').each(function() {
                                $(this).closest('tr').fadeOut();
                            });
                        },
                        error: function(xhr) {
                            toastr.error('An error occurred while deleting.');
                        }
                    });
                }
            });

            // Update installments
            $('#updateButton').click(function() {
                $.ajax({
                    url: '{{ route('students_installment.update_delete') }}',
                    type: 'POST',
                    data: $('#installmentForm').serialize() + '&action=update',
                    success: function(response) {
                        $('#balance_amt').text(response.std_due_payment);
                        toastr.options = {
                            "showDuration": "300",
                            "hideDuration": "6000",
                            "timeOut": "9000",
                        }
                        toastr.success('Installments updated successfully.');
                    },
                    error: function(xhr) {
                        toastr.error('An error occurred while updating.');
                    }
                });
            });

            // Checkbox functionality
            $("#checkedAll").change(function() {
                $(".largerCheckbox").prop('checked', this.checked);
            });

            $(".largerCheckbox").click(function() {
                if (!this.checked) {
                    $("#checkedAll").prop("checked", false);
                }
            });

            // Show/hide profile data based on view conditions
            @if (isset($show_all_view))
                @if ($show_all_view == true)
                    $('.t-Body-title').show();
                    $('.profiledata').show();
                @endif
            @endif
        });
    </script>
@endsection