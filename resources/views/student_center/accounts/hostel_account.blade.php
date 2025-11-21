@extends('layout.main')
@section('title', 'Student Hostel Accounts')

@section('main')
    @php
        use App\Models\User;
    @endphp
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

        /* Modern Tabs */
        .modern-tabs {
            background: white;
            border-radius: 16px;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            margin-bottom: 30px;
        }

        .tab-header {
        background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            padding: 0;
            position: relative;
            overflow: hidden;
        }

        .tab-buttons {
            display: flex;
            gap: 0;
            position: relative;
        }

        .tab-button {
            background: transparent;
            border: none;
            color: rgba(255, 255, 255, 0.8);
            padding: 18px 30px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .tab-button::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 3px;
            background: var(--accent);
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
            background: rgba(255, 255, 255, 0.15);
        }

        .tab-button.active::before {
            width: 100%;
        }

        .tab-content {
            display: none;
            padding: 30px;
            animation: fadeInUp 0.6s ease-out;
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

        /* Modal Styles */
        .modal-modern .modal-content {
            border-radius: 16px;
            border: none;
            box-shadow: var(--shadow-xl);
            overflow: hidden;
        }

        .modal-modern .modal-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            border-bottom: none;
            padding: 20px 25px;
        }

        .modal-modern .modal-title {
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .modal-modern .close {
            color: white;
            opacity: 0.8;
            transition: var(--transition);
        }

        .modal-modern .close:hover {
            opacity: 1;
            transform: rotate(90deg);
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

        /* Section Headers */
        .section-header-modern {
            background: linear-gradient(135deg, var(--success) 0%, #00a8cc 100%);
            color: white;
            padding: 20px 25px;
            border-radius: 12px 12px 0 0;
            margin-bottom: 0;
        }

        .section-title-modern {
            font-size: 1.3rem;
            font-weight: 600;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .profile-content {
                flex-direction: column;
                text-align: center;
            }

            .tab-buttons {
                flex-direction: column;
            }

            .tab-button {
                padding: 15px 20px;
                justify-content: center;
            }

            .modern-header {
                padding: 20px;
            }

            .student-name {
                font-size: 1.4rem;
            }
        }

        /* Action Buttons */
        .action-buttons-modern {
            display: flex;
            gap: 15px;
            padding: 20px;
            background: #f8f9fa;
            border-top: 1px solid #e9ecef;
            justify-content: flex-end;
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
        }

        .btn-outline-modern:hover {
            background: var(--gray);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(108, 117, 125, 0.3);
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
    </style>

    <div class="container-fluid py-4">
        <!-- Modern Header Section -->
        <div class="modern-header" data-aos="fade-down">
            <div class="header-content">
                <div class="page-title-section">
                    <h4>Student Hostel Accounts</h4>
                    <p class="page-subtitle">Manage student hostel accounts, balances, and fee packages</p>
                </div>
                <div class="breadcrumb-section">
                    <nav class="modern-breadcrumb">
                        <a href="{{ route('dashboard') }}" class="breadcrumb-item">
                            <i class="material-icons-round">home</i>
                            <span>Home</span>
                        </a>
                        <span class="breadcrumb-separator">/</span>
                        <span class="breadcrumb-item active">Student Hostel Accounts</span>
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
                        <p class="card-subtitle-modern">Find student by ID to view hostel accounts</p>
                    </div>
                </div>
            </div>

            <div class="card-body-modern">
                <form action="{{ route('student-hostel-account') }}" method="GET">
                    <div class="row align-items-end">
                        <div class="col-md-4">
                            <div class="form-group-modern">
                                <label class="form-label-modern">Student ID</label>
                                <input type="text" class="form-control-modern inquiry_id_check keyupupperinput"
                                    id="search_student" name="search_student" placeholder="Enter Student ID"
                                    value="{{ isset($student_id) ? $student_id : '' }}" autocomplete="off">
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

        <!-- Main Content -->
        @if (isset($show_all_view) && $show_all_view == true)
            <div class="modern-tabs profiledata" data-aos="fade-up">
                <div class="tab-header">
                    <div class="tab-buttons">
                        <button class="tab-button active" onclick="openTab(event, 'pending_balances_tab')">
                            <i class="material-icons-round">account_balance_wallet</i>
                            Pending Balances
                        </button>
                        <button class="tab-button" onclick="openTab(event, 'fee_ledger_tab')">
                            <i class="material-icons-round">receipt_long</i>
                            Hostel Ledger
                        </button>
                        <button class="tab-button" onclick="openTab(event, 'fee_pkg_tab')">
                            <i class="material-icons-round">assignment</i>
                            Hostel Fee Package
                        </button>
                        <button class="tab-button" onclick="openTab(event, 'extra_fee_pkg_tab')">
                            <i class="material-icons-round">add_circle</i>
                            Extra Hostel Fee
                        </button>
                        <button class="tab-button" onclick="openTab(event, 'voucher_history_tab')">
                            <i class="material-icons-round">history</i>
                            Vouchers History
                        </button>
                    </div>
                </div>

                <!-- Tab Contents -->
                <div id="pending_balances_tab" class="tab-content active">
                    <div class="section-header-modern">
                        <h2 class="section-title-modern">
                            <i class="material-icons-round">account_balance_wallet</i>
                            Pending Balance
                        </h2>
                    </div>
                    <div class="table-responsive">
                        <table class="table-modern">
                            <thead>
                                <tr>
                                    <th class="t-Report-colHead" align="left">Account</th>
                                    <th class="t-Report-colHead" align="right">Balance</th>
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
                                              from student_hostel_ledger a
                                             where student_id='$student_id'
                                            and '$student_id' is not null
                                             group by detail_account_id
                                            order by  detail_account_id");
                                        $pb = fetchLowercaseResults($pb);
                                    } else {
                                        $pb = [];
                                    }
                                    $pending_balance_total = 0;
                                @endphp

                                @foreach ($pb as $row)
                                    <tr>
                                        <td class="t-Report-cell">
                                            <i class="material-icons-round"
                                                style="color: var(--primary); margin-right: 8px;">account_balance</i>
                                            {{ isset($row->account) ? $row->account : '' }}
                                        </td>
                                        <td class="t-Report-cell" align="right"
                                            style="font-weight: 600; color: var(--danger);">
                                            {{ isset($row->balance) ? number_format($row->balance) : '' }}
                                            @php
                                                $pending_balance_total += $row->balance;
                                            @endphp
                                        </td>
                                    </tr>
                                @endforeach

                                <tr style="background: #f8f9fa;">
                                    <td class="t-Report-cell" style="font-weight: 600;">
                                        <b>Total</b>
                                    </td>
                                    <td class="t-Report-cell"
                                        style="font-weight: 600; text-align: end; color: var(--danger);">
                                        <b>{{ isset($pending_balance_total) ? number_format($pending_balance_total) : '' }}</b>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Other tab contents remain the same structure with modern styling -->
                <div id="fee_ledger_tab" class="tab-content">
                    <div class="section-header-modern">
                        <h2 class="section-title-modern">
                            <i class="material-icons-round">receipt_long</i>
                            Hostel Ledger
                        </h2>
                    </div>
                    <div class="table-responsive">
                        <table class="table-modern">
                            <thead>
                                <tr>
                                    <th class="t-Report-colHead">Trans Date</th>
                                    <th class="t-Report-colHead">Trans ID</th>
                                    <th class="t-Report-colHead">Narration</th>
                                    <th class="t-Report-colHead">Account</th>
                                    <th class="t-Report-colHead" align="right">Dr</th>
                                    <th class="t-Report-colHead" align="right">Cr</th>
                                    <th class="t-Report-colHead" align="right">Balance</th>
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
                                            from student_hostel_ledger a
                                            where student_id='$student_id'
                                            and '$student_id' is not null
                                            order by transaction_Date,transaction_id,semester_id,detail_account_id,narration,dr,cr");

                                        $fee_ledger_list = fetchLowercaseResults($fee_ledger_list);
                                    } else {
                                        $fee_ledger_list = [];
                                    }
                                    $dr_total = 0;
                                    $cr_total = 0;
                                @endphp

                                @forelse ($fee_ledger_list as $item)
                                    <tr>
                                        <td class="t-Report-cell">
                                            {{ date('d-M-y', strtotime($item->transaction_date)) }}
                                        </td>
                                        <td class="t-Report-cell">
                                            <code
                                                style="background: rgba(67, 97, 238, 0.1); padding: 4px 8px; border-radius: 4px;">
                                                {{ $item->transaction_id }}
                                            </code>
                                        </td>
                                        <td class="t-Report-cell">
                                            @php
                                                $entry['description'] = $item->narration;
                                                if (str_contains($item->narration, '00:00:00')) {
                                                    if (preg_match('/\d{4}-\d{2}-\d{2}/', $item->narration, $matches)) {
                                                        $formattedDate = \Carbon\Carbon::parse($matches[0])->format(
                                                            'd-M-Y',
                                                        );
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
                                        <td class="t-Report-cell">
                                            <span style="color: var(--primary); font-weight: 500;">
                                                {{ $item->account }}
                                            </span>
                                        </td>
                                        <td class="t-Report-cell" align="right"
                                            style="color: var(--danger); font-weight: 500;">
                                            {{ number_format($item->dr) }}
                                        </td>
                                        <td class="t-Report-cell" align="right"
                                            style="color: var(--success); font-weight: 500;">
                                            {{ number_format($item->cr) }}
                                        </td>
                                        <td class="t-Report-cell" align="right" style="font-weight: 600;">
                                            {{ number_format($item->balance) }}
                                        </td>
                                    </tr>
                                    @php
                                        $dr_total += $item->dr;
                                        $cr_total += $item->cr;
                                    @endphp
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center"
                                            style="padding: 40px; color: var(--gray);">
                                            <i class="material-icons-round"
                                                style="font-size: 48px; margin-bottom: 10px;">receipt</i>
                                            <p>No ledger records found</p>
                                        </td>
                                    </tr>
                                @endforelse

                                @if (count($fee_ledger_list) > 0)
                                    <tr style="background: #f8f9fa;">
                                        <td class="t-Report-cell" style="font-weight: 600;">Total:</td>
                                        <td class="t-Report-cell"></td>
                                        <td class="t-Report-cell"></td>
                                        <td class="t-Report-cell"></td>
                                        <td class="t-Report-cell"
                                            style="font-weight: 600; text-align: end; color: var(--danger);">
                                            {{ number_format($dr_total) }}
                                        </td>
                                        <td class="t-Report-cell"
                                            style="font-weight: 600; text-align: end; color: var(--success);">
                                            {{ number_format($cr_total) }}
                                        </td>
                                        <td class="t-Report-cell"></td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Continue with other tabs in similar fashion -->
                <!-- Fee Package Tab -->
                <div id="fee_pkg_tab" class="tab-content">
                    <div class="section-header-modern">
                        <h2 class="section-title-modern">
                            <i class="material-icons-round">assignment</i>
                            Hostel Fee Package
                        </h2>
                    </div>
                    <div class="table-responsive">
                        <table class="table-modern">
                            <thead>
                                <tr>
                                    <th class="t-Report-colHead">Month</th>
                                    <th class="t-Report-colHead">For Month</th>
                                    <th class="t-Report-colHead">Semester</th>
                                    <th class="t-Report-colHead">Account</th>
                                    <th class="t-Report-colHead" align="right">Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    if (isset($student_id)) {
                                        $fee_package_list = DB::select("select
                                            SEMESTER_ID,
                                            (select semester_name from semesters where semester_id=a.semester_id)
as semester,
                                            INSTALLMENT_NO,
                                            MONTH,
                                            for_month,
                                            remarks,
                                            detail_account_id,
                                            (select detail_account_title from detail_chart_of_accounts where detail_account_id=a.detail_account_id) as Account,
                                            Amount
                                            from STUDENT_HOSTEL_FEE a
                                            where  student_id='$student_id'
                                            and '$student_id' is not null
                                            order by month,installment_no,semester_id");

                                        $fee_package_list = fetchLowercaseResults($fee_package_list);
                                    } else {
                                        $fee_package_list = [];
                                    }
                                    $grandtotal = 0;
                                @endphp

                                @forelse ($fee_package_list as $item)
                                    <tr>
                                        <td class="t-Report-cell">
                                            {{ isset($item->month) ? date('d-M-y', strtotime($item->month)) : '' }}
                                        </td>
                                        <td class="t-Report-cell">
                                            {{ isset($item->for_month) ? date('d-M-y', strtotime($item->for_month)) : '' }}
                                        </td>
                                        <td class="t-Report-cell">
                                            <span class="badge"
                                                style="background: rgba(67, 97, 238, 0.1); color: var(--primary); padding: 4px 8px; border-radius: 12px;">
                                                {{ $item->semester }}
                                            </span>
                                        </td>
                                        <td class="t-Report-cell">
                                            {{ $item->account }}
                                        </td>
                                        <td class="t-Report-cell" align="right"
                                            style="font-weight: 600; color: var(--dark);">
                                            {{ number_format($item->amount) }}
                                        </td>
                                    </tr>
                                    @php
                                        $grandtotal += $item->amount;
                                    @endphp
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center"
                                            style="padding: 40px; color: var(--gray);">
                                            <i class="material-icons-round"
                                                style="font-size: 48px; margin-bottom: 10px;">assignment</i>
                                            <p>No fee package records found</p>
                                        </td>
                                    </tr>
                                @endforelse

                                @if (count($fee_package_list) > 0)
                                    <tr style="background: #f8f9fa;">
                                        <td class="t-Report-cell" style="font-weight: 600;">
                                            <b>Total</b>
                                        </td>
                                        <td class="t-Report-cell"><b>&nbsp;</b></td>
                                        <td class="t-Report-cell"><b>&nbsp;</b></td>
                                        <td class="t-Report-cell"><b>&nbsp;</b></td>
                                        <td class="t-Report-cell" align="right"
                                            style="font-weight: 600; color: var(--primary);">
                                            <b>{{ number_format($grandtotal) }}</b>
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>

                    @php

                        $userRights = User::userhaspermission(8671);
                    @endphp
                    @if ($userRights == true)
                        <div class="action-buttons-modern">
                            <button type="button" class="btn-modern" data-toggle="modal" data-target="#editpkgModal">
                                <i class="material-icons-round">edit</i>
                                Edit Package
                            </button>
                        </div>
                    @endif
                </div>

                <!-- Extra Fee Package Tab -->
                <div id="extra_fee_pkg_tab" class="tab-content">
                    <div class="section-header-modern">
                        <h2 class="section-title-modern">
                            <i class="material-icons-round">add_circle</i>
                            Extra Hostel Fee Package
                        </h2>
                    </div>
                    <div class="table-responsive">
                        <table class="table-modern">
                            <thead>
                                <tr>
                                    <th class="t-Report-colHead">Trans Date</th>
                                    <th class="t-Report-colHead">Semester</th>
                                    <th class="t-Report-colHead">Account</th>
                                    <th class="t-Report-colHead">Narration</th>
                                    <th class="t-Report-colHead">Entry By</th>
                                    <th class="t-Report-colHead" align="right">Dr</th>
                                    <th class="t-Report-colHead" align="right">Cr</th>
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
                                            from student_extra_hostel_fee a
                                            where  student_id='$student_id'
                                            and '$student_id' is not null
                                            order by transaction_Date desc");
                                    }
                                    $pb = fetchLowercaseResults($pb);

                                    $Total = 0;
                                @endphp

                                @foreach ($pb as $row)
                                    <tr>
                                        <td class="t-Report-cell">
                                            {{ isset($row->transaction_date) ? date('d-M-y', strtotime($row->transaction_date)) : '' }}
                                        </td>
                                        <td class="t-Report-cell">
                                            <span class="badge"
                                                style="background: rgba(248, 150, 30, 0.1); color: var(--warning); padding: 4px 8px; border-radius: 12px;">
                                                {{ isset($row->semester) ? $row->semester : '' }}
                                            </span>
                                        </td>
                                        <td class="t-Report-cell">
                                            {{ isset($row->account) ? $row->account : '' }}
                                        </td>
                                        <td class="t-Report-cell">
                                            {{ isset($row->narration) ? $row->narration : '' }}
                                        </td>
                                        <td class="t-Report-cell">
                                            <small
                                                style="color: var(--gray);">{{ isset($row->entry_by) ? $row->entry_by : '' }}</small>
                                        </td>
                                        <td class="t-Report-cell" align="right"
                                            style="color: var(--danger); font-weight: 500;">
                                            {{ isset($row->dr) ? $row->dr : '' }}
                                        </td>
                                        <td class="t-Report-cell" align="right"
                                            style="color: var(--success); font-weight: 500;">
                                            {{ isset($row->cr) ? $row->cr : '' }}
                                        </td>
                                    </tr>
                                    @php
                                        $Total += $row->dr;
                                    @endphp
                                @endforeach

                                @if (isset($pb) && count($pb) > 0)
                                    <tr style="background: #f8f9fa;">
                                        <td class="t-Report-cell" style="font-weight: 600;">
                                            <b>Total</b>
                                        </td>
                                        <td class="t-Report-cell"><b>&nbsp;</b></td>
                                        <td class="t-Report-cell"><b>&nbsp;</b></td>
                                        <td class="t-Report-cell"><b>&nbsp;</b></td>
                                        <td class="t-Report-cell"><b>&nbsp;</b></td>
                                        <td class="t-Report-cell" align="right"
                                            style="font-weight: 600; color: var(--danger);">
                                            <b>{{ $Total }}</b>
                                        </td>
                                        <td class="t-Report-cell" align="right"><b></b></td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>

                    @php
                        $userRights = User::userhaspermission(8672);
                    @endphp
                    @if ($userRights == true)
                        <div class="action-buttons-modern">
                            <button type="button" class="btn-modern" data-toggle="modal"
                                data-target="#extrahostelfeepkgModal">
                                <i class="material-icons-round">add_circle</i>
                                Add Extra Package
                            </button>
                        </div>
                    @endif
                </div>

                <!-- Voucher History Tab -->
                <div id="voucher_history_tab" class="tab-content">
                    <div class="section-header-modern">
                        <h2 class="section-title-modern">
                            <i class="material-icons-round">history</i>
                            Vouchers History
                        </h2>
                    </div>
                    <div class="table-responsive">
                        <table class="table-modern">
                            <thead>
                                <tr>
                                    <th class="t-Report-colHead">Entry Date</th>
                                    <th class="t-Report-colHead">Payment Method</th>
                                    <th class="t-Report-colHead">Status</th>
                                    <th class="t-Report-colHead">Entry By</th>
                                    <th class="t-Report-colHead">SNO</th>
                                    <th class="t-Report-colHead">Issue Date</th>
                                    <th class="t-Report-colHead">Due Date</th>
                                    <th class="t-Report-colHead">Account</th>
                                    <th class="t-Report-colHead" align="right">Amount</th>
                                </tr>
                            </thead>
                            {{-- <tbody>
                                @php
                                    if (isset($student_id)) {
                                        $voucher_history = DB::select("SELECT VOUCHER_NO
                                            from student_bank_voucher_detail
                                            where student_id='$student_id'
                                            and ledger_type='Hostel Related'
                                            and '$student_id' is not null
                                            group by VOUCHER_NO
                                            order by voucher_no asc");
                                    } else {
                                        $voucher_history = [];
                                    }

                                    $voucher_history = fetchLowercaseResults($voucher_history);

                                    $grandTotal = 0;
                                @endphp

                                @foreach ($voucher_history as $item)
                                    @php
                                        $record = DB::select("SELECT ENTRY_DATE,VOUCHER_NO,SNO,BANK_ID,ISSUE_DATE,DUE_DATE,status,
                                            DETAIL_ACCOUNT_ID,Payment_method,
                                            (select detail_account_title from detail_chart_of_accounts where detail_account_id=a.detail_account_id)
as Account,
                                            AMOUNT,
                                            (select emp_name from employees where emp_id=a.entry_user) as Entry_By,
                                            Payment_Method
                                            from student_bank_voucher_detail a
                                            where student_id='$student_id'
                                            and ledger_type='Hostel Related'
                                            and voucher_no='$item->voucher_no'
                                            and '$student_id' is not null
                                            order by to_Date(entry_Date) desc,voucher_no desc,sno");
                                        $record = fetchLowercaseResults($record);

                                        $amountTotal = 0;
                                    @endphp

                                    <tr style="background: rgba(67, 97, 238, 0.05);">
                                        <td colspan="9" style="padding: 15px;">
                                            <div style="display: flex; align-items: center; gap: 10px;">
                                                <i class="material-icons-round" style="color: var(--primary);">receipt</i>
                                                <span style="color: var(--primary); font-weight: 600; font-size: 1.1rem;">
                                                    Voucher: {{ $item->voucher_no }}
                                                </span>
                                            </div>
                                        </td>
                                    </tr>

                                    @foreach ($record as $row)
                                        @if ($item->voucher_no == $row->voucher_no)
                                            <tr>
                                                <td class="t-Report-cell">
                                                    {{ date('d-M-y', strtotime($row->entry_date)) }}
                                                </td>
                                                <td class="t-Report-cell">
                                                    {{ $row->payment_method }}
                                                </td>
                                                <td class="t-Report-cell">
                                                    <span class="badge"
                                                        style="background: rgba(76, 201, 240, 0.1); color: var(--success); padding: 4px 8px; border-radius: 12px;">
                                                        {{ $row->status }}
                                                    </span>
                                                </td>
                                                <td class="t-Report-cell">
                                                    <small>{{ $row->entry_by }}</small>
                                                </td>
                                                <td class="t-Report-cell">
                                                    {{ $row->sno }}
                                                </td>
                                                <td class="t-Report-cell">
                                                    {{ date('d-M-y', strtotime($row->issue_date)) }}
                                                </td>
                                                <td class="t-Report-cell">
                                                    {{ date('d-M-y', strtotime($row->due_date)) }}
                                                </td>
                                                <td class="t-Report-cell">
                                                    {{ $row->account }}
                                                </td>
                                                <td class="t-Report-cell" align="right" style="font-weight: 600;">
                                                    {{ number_format($row->amount) }}
                                                </td>
                                            </tr>
                                            @php
                                                $amountTotal += $row->amount;
                                            @endphp
                                        @endif
                                    @endforeach

                                    <tr style="background: #f8f9fa;">
                                        <td colspan="8" class="t-Report-cell"
                                            style="text-align: right; font-weight: 600;">
                                            Subtotal:
                                        </td>
                                        <td class="t-Report-cell" align="right"
                                            style="font-weight: 600; color: var(--primary);">
                                            <strong>{{ number_format($amountTotal) }}</strong>
                                        </td>
                                    </tr>
                                    @php
                                        $grandTotal += $amountTotal;
                                    @endphp
                                @endforeach

                                @if (count($voucher_history) > 0)
                                    <tr style="background: rgba(67, 97, 238, 0.1);">
                                        <td colspan="8" class="t-Report-cell"
                                            style="text-align: right; font-weight: 600;">
                                            Grand Total:
                                        </td>
                                        <td class="t-Report-cell" align="right"
                                            style="font-weight: 600; color: var(--primary); font-size: 1.1rem;">
                                            <strong>{{ number_format($grandTotal) }}</strong>
                                        </td>
                                    </tr>
                                @endif
                            </tbody> --}}

                            <tbody>
    @php
        if (isset($student_id)) {
            $voucher_history = DB::select("SELECT VOUCHER_NO
                from student_bank_voucher_detail
                where student_id='$student_id'
                and ledger_type='Hostel Related'
                and '$student_id' is not null
                group by VOUCHER_NO
                order by voucher_no asc");
        } else {
            $voucher_history = [];
        }

        $voucher_history = fetchLowercaseResults($voucher_history);

        $grandTotal = 0;
    @endphp

    @if(count($voucher_history) > 0)
        @foreach ($voucher_history as $item)
            @php
                $record = DB::select("SELECT ENTRY_DATE,VOUCHER_NO,SNO,BANK_ID,ISSUE_DATE,DUE_DATE,status,
                    DETAIL_ACCOUNT_ID,Payment_method,
                    (select detail_account_title from detail_chart_of_accounts where detail_account_id=a.detail_account_id)
as Account,
                    AMOUNT,
                    (select emp_name from employees where emp_id=a.entry_user) as Entry_By,
                    Payment_Method
                    from student_bank_voucher_detail a
                    where student_id='$student_id'
                    and ledger_type='Hostel Related'
                    and voucher_no='$item->voucher_no'
                    and '$student_id' is not null
                    order by to_Date(entry_Date) desc,voucher_no desc,sno");
                $record = fetchLowercaseResults($record);

                $amountTotal = 0;
            @endphp

            <tr style="background: rgba(67, 97, 238, 0.05);">
                <td colspan="9" style="padding: 15px;">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <i class="material-icons-round" style="color: var(--primary);">receipt</i>
                        <span style="color: var(--primary); font-weight: 600; font-size: 1.1rem;">
                            Voucher: {{ $item->voucher_no }}
                        </span>
                    </div>
                </td>
            </tr>

            @foreach ($record as $row)
                @if ($item->voucher_no == $row->voucher_no)
                    <tr>
                        <td class="t-Report-cell">
                            {{ date('d-M-y', strtotime($row->entry_date)) }}
                        </td>
                        <td class="t-Report-cell">
                            {{ $row->payment_method }}
                        </td>
                        <td class="t-Report-cell">
                            <span class="badge"
                                style="background: rgba(76, 201, 240, 0.1); color: var(--success); padding: 4px 8px; border-radius: 12px;">
                                {{ $row->status }}
                            </span>
                        </td>
                        <td class="t-Report-cell">
                            <small>{{ $row->entry_by }}</small>
                        </td>
                        <td class="t-Report-cell">
                            {{ $row->sno }}
                        </td>
                        <td class="t-Report-cell">
                            {{ date('d-M-y', strtotime($row->issue_date)) }}
                        </td>
                        <td class="t-Report-cell">
                            {{ date('d-M-y', strtotime($row->due_date)) }}
                        </td>
                        <td class="t-Report-cell">
                            {{ $row->account }}
                        </td>
                        <td class="t-Report-cell" align="right" style="font-weight: 600;">
                            {{ number_format($row->amount) }}
                        </td>
                    </tr>
                    @php
                        $amountTotal += $row->amount;
                    @endphp
                @endif
            @endforeach

            <tr style="background: #f8f9fa;">
                <td colspan="8" class="t-Report-cell"
                    style="text-align: right; font-weight: 600;">
                    Subtotal:
                </td>
                <td class="t-Report-cell" align="right"
                    style="font-weight: 600; color: var(--primary);">
                    <strong>{{ number_format($amountTotal) }}</strong>
                </td>
            </tr>
            @php
                $grandTotal += $amountTotal;
            @endphp
        @endforeach

        <tr style="background: rgba(67, 97, 238, 0.1);">
            <td colspan="8" class="t-Report-cell"
                style="text-align: right; font-weight: 600;">
                Grand Total:
            </td>
            <td class="t-Report-cell" align="right"
                style="font-weight: 600; color: var(--primary); font-size: 1.1rem;">
                <strong>{{ number_format($grandTotal) }}</strong>
            </td>
        </tr>
    @else
        <!-- Empty State -->
        <tr>
            <td colspan="9" class="text-center py-5" style="background: #f8f9fa; border-radius: 8px;">
                <div class="empty-state-container" style="max-width: 400px; margin: 0 auto;">
                    <div class="empty-state-icon" style="margin-bottom: 20px;">
                        <i class="material-icons-round" style="font-size: 64px; color: var(--gray); opacity: 0.5;">receipt_long</i>
                    </div>
                    <h3 style="color: var(--dark); margin-bottom: 10px; font-weight: 500;">
                        No Voucher History Found
                    </h3>
                    <p style="color: var(--gray); margin-bottom: 20px; line-height: 1.5;">
                        No voucher records are available for this student in the hostel ledger.
                        Vouchers will appear here once they are generated for hostel-related transactions.
                    </p>
                    <div class="empty-state-actions" style="display: flex; gap: 10px; justify-content: center;">
                        <button class="btn-modern" onclick="location.reload()" style="padding: 8px 16px;">
                            <i class="material-icons-round">refresh</i>
                            Refresh
                        </button>
                        <button class="btn-outline-modern" onclick="showHelp()" style="padding: 8px 16px;">
                            <i class="material-icons-round">help</i>
                            Get Help
                        </button>
                    </div>
                </div>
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

    <!-- Modals remain the same but with modern styling -->
    <!--Extra Hostel Fee Package Modal -->
    @php
        $userRights = User::userhaspermission(8672);
    @endphp
   @if ($userRights == true)
<div class="modal fade modal-modern" id="extrahostelfeepkgModal" tabindex="-1" role="dialog"
    aria-labelledby="extrahostelfeepkgModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">

            <!-- HEADER -->
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="material-icons-round">add_circle</i>
                    Student Extra Hostel Fee Package
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <!-- BODY -->
            <div class="modal-body">

                <div class="table-responsive">
                    <table class="table-modern tablestudentextrahostelfee" aria-label="Student Extra Hostel Fee Package">
                        <thead>
                            <tr>
                                <th abbr="Select Row" class="t-Report-colHead" align="center" width="50">
                                    <input type="checkbox" id="selectAllExtra" name="selectAllExtra" class="largerCheckbox">
                                </th>
                                <th class="t-Report-colHead">Trans Date</th>
                                <th class="t-Report-colHead">Semester</th>
                                <th class="t-Report-colHead">Detail Account</th>
                                <th class="t-Report-colHead">Narration</th>
                                <th class="t-Report-colHead" align="right">Dr</th>
                                <th class="t-Report-colHead" align="right">Cr</th>
                            </tr>
                        </thead>

                        <tbody>
                            @php
                                $detail_account_list_extra = DB::select("
                                    select detail_account_title, detail_account_id
                                    from detail_chart_of_accounts
                                    where detail_account_id in (select detail_account_id from accounts_accessible_in_fee)
                                    or detail_account_id in (
                                        select detail_account_id
                                        from coa_heads
                                        where MAIN_ACCOUNT_TYPE='Revenue' and sub_account_id<>9
                                    )
                                    order by detail_account_title
                                ");

                                $detail_account_list_extra = fetchLowercaseResults($detail_account_list_extra);

                                if (isset($student_id)) {
                                    $fee_package_list_formodal = DB::table('student_extra_hostel_fee')
                                        ->selectRaw('cms_id, semester_id, detail_account_id, transaction_date, dr, cr, narration')
                                        ->where('student_id', $student_id)
                                        ->orderBy('transaction_date', 'ASC')
                                        ->get();

                                    $fee_package_list_formodal = fetchLowercaseResults($fee_package_list_formodal);

                                    $std_semester_list = DB::select("
                                        select semester_name, semester_id
                                        from semesters
                                        where semester_id in (
                                            select semester_id
                                            from student_semester_fee
                                            where student_id='$student_id'
                                        )
                                        order by semester_id
                                    ");

                                    $std_semester_list = fetchLowercaseResults($std_semester_list);
                                } else {
                                    $fee_package_list_formodal = [];
                                    $std_semester_list = [];
                                    $detail_account_list_extra = [];
                                }
                            @endphp

                            @forelse ($fee_package_list_formodal as $data)
                                <tr>
                                    <td class="t-Report-cell" align="center">
                                        <input type="checkbox" name="record55" value="{{ $data->cms_id }}"
                                            class="largerCheckbox row-selector">
                                    </td>

                                    <td class="t-Report-cell">
                                        <input type="hidden" value="{{ $data->cms_id }}" name="cms_row_id[]">
                                        <input type="date" name="transaction_date[]" class="form-control-modern"
                                            value="{{ date('Y-m-d', strtotime($data->transaction_date)) }}">
                                    </td>

                                    <td class="t-Report-cell">
                                        <select name="semester_id[]" class="form-control-modern">
                                            @foreach ($std_semester_list as $item)
                                                <option value="{{ $item->semester_id }}"
                                                    @if ($data->semester_id == $item->semester_id) selected @endif>
                                                    {{ $item->semester_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>

                                    <td class="t-Report-cell">
                                        <select name="detail_account_id[]" class="form-control-modern">
                                            @foreach ($detail_account_list_extra as $item)
                                                <option value="{{ $item->detail_account_id }}"
                                                    @if ($item->detail_account_id == $data->detail_account_id) selected @endif>
                                                    {{ $item->detail_account_title }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>

                                    <td class="t-Report-cell">
                                        <input type="text" name="narration[]" class="form-control-modern"
                                            value="{{ $data->narration }}">
                                    </td>

                                    <td class="t-Report-cell">
                                        <input type="text" name="dr[]" class="form-control-modern text-right"
                                            value="{{ $data->dr }}">
                                    </td>

                                    <td class="t-Report-cell">
                                        <input type="text" name="cr[]" class="form-control-modern text-right"
                                            value="{{ $data->cr }}">
                                    </td>
                                </tr>
                            @empty
                            @endforelse

                        </tbody>
                    </table>
                </div>

                <!-- ACTION BUTTONS -->
                <div class="action-buttons-modern">

                    <button class="btn-outline-modern" type="button" data-dismiss="modal">
                        <i class="material-icons-round">close</i>
                        Exit
                    </button>

                    <button class="btn-outline-modern btn-danger" type="button" id="delete-rowfeepkgextra">
                        <i class="material-icons-round">delete</i>
                        Delete
                    </button>

                    <button class="btn-modern" type="button" id="applyChangesBtn_2">
                        <i class="material-icons-round">save</i>
                        Apply Changes
                    </button>

                    <button class="btn-modern" type="button" id="addRowExtra">
                        <i class="material-icons-round">add</i>
                        Add Row
                    </button>

                </div>

            </div>

        </div>
    </div>
</div>
@endif


    <!-- Edit Package Modal -->
    @php
        $userRights = User::userhaspermission(8671);
    @endphp
    @if ($userRights == true)
        <div class="modal fade modal-modern" id="editpkgModal" tabindex="-1" role="dialog"
            aria-labelledby="editpkgModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="material-icons-round">edit</i>
                            Student Hostel Package
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="table-responsive">
                            <table class="table-modern tablefeepkg">
                                <thead>
                                    <tr>
                                        <th abbr="Select Row" class="t-Report-colHead" align="center" width="50">
                                            <input type="checkbox" id="selectAllfeepkg" name="selectAllfeepkg"
                                                class="largerCheckbox">
                                        </th>
                                        <th class="t-Report-colHead">Semester</th>
                                        <th class="t-Report-colHead" align="center">Sno</th>
                                        <th class="t-Report-colHead">Detail Account</th>
                                        <th class="t-Report-colHead">Date</th>
                                        <th class="t-Report-colHead" align="right">Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        if (isset($student_id)) {
                                            $fee_package_list_formodal = DB::table('student_hostel_fee')
                                                ->selectRaw(
                                                    'cms_id, semester_id, installment_no, detail_account_id, month, amount',
                                                )
                                                ->where('student_id', $student_id)
                                                ->orderBy('month', 'ASC')
                                                ->get();
                                        } else {
                                            $fee_package_list_formodal = [];
                                        }

                                        $fee_package_list_formodal = fetchLowercaseResults($fee_package_list_formodal);

                                    @endphp
                                    @forelse ($fee_package_list_formodal as $data)
                                        <tr>
                                            <td class="t-Report-cell" align="center">
                                                <input type="checkbox" name="record2" value="{{ $data->cms_id }}"
                                                    class="largerCheckbox row-selector">
                                            </td>
                                            <td class="t-Report-cell">
                                                <select name="semester_id[]" class="form-control-modern">
                                                    @foreach ($std_semester_list as $item)
                                                        <option value="{{ $item->semester_id }}"
                                                            @if ($data->semester_id == $item->semester_id) selected @endif>
                                                            {{ $item->semester_name }}</option>
                                                    @endforeach
                                                </select>
                                                <input type="hidden" value="{{ $data->cms_id }}" name="cms_row_id[]">
                                            </td>
                                            <td class="t-Report-cell">
                                                <input type="text" name="installment_no[]"
                                                    class="form-control-modern text-center"
                                                    value="{{ $data->installment_no }}">
                                            </td>
                                            <td class="t-Report-cell">

                                                <select name="detail_account_id[]" class="form-control-modern">
                                                    @foreach ($detail_account_list as $item)
                                                        <option value="{{ $item->detail_account_id }}"
                                                            @if ($item->detail_account_id == $data->detail_account_id) selected @endif>
                                                            {{ $item->detail_account_title }}</option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td class="t-Report-cell">
                                                <input type="date" name="month[]" class="form-control-modern"
                                                    value="{{ date('Y-m-d', strtotime($data->month)) }}">
                                            </td>
                                            <td class="t-Report-cell">
                                                <input type="text" name="amount[]"
                                                    class="form-control-modern text-right" value="{{ $data->amount }}">
                                            </td>
                                        </tr>
                                    @empty
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="action-buttons-modern">
                            <button class="btn-outline-modern" type="button" data-dismiss="modal">
                                <i class="material-icons-round">close</i>
                                Exit
                            </button>
                            <button class="btn-outline-modern btn-danger" type="button" id="delete-rowfeepkg">
                                <i class="material-icons-round">delete</i>
                                Delete
                            </button>
                            <button class="btn-modern" type="button" id="applyChangesBtn">
                                <i class="material-icons-round">save</i>
                                Apply Changes
                            </button>
                            <button class="btn-modern" type="button" id="addRowfeepkg">
                                <i class="material-icons-round">add</i>
                                Add Row
                            </button>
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

    <!-- AOS Animation -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    @if (isset($show_all_view))
        @if ($show_all_view == true)
            <script>
                $(document).ready(function() {
                    $('.t-Body-title').show();
                    $('.profiledata').show();
                });
            </script>
        @endif
    @endif

    <script>
        // Initialize AOS animations
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true
        });

        window.openTab = function(evt, tabName) {
            // Hide all tab content
            const tabcontent = document.getElementsByClassName("tab-content");
            for (let i = 0; i < tabcontent.length; i++) {
                tabcontent[i].classList.remove("active");
            }

            // Remove 'active' class from all tab buttons
            const tabbuttons = document.getElementsByClassName("tab-button");
            for (let i = 0; i < tabbuttons.length; i++) {
                tabbuttons[i].classList.remove("active");
            }

            // Show the selected tab
            document.getElementById(tabName).classList.add("active");
            evt.currentTarget.classList.add("active");
        };


        $(document).ready(function() {


            const semesterListss = @json($std_semester_list);
            const detailAccountListss = @json($detail_account_list);

            // Initialize first tab
            document.getElementById('pending_balances_tab').classList.add('active');
            document.querySelector('.tab-button').classList.add('active');

            // Add row functionality for extra fee package (Modern)
            $("#addRowExtra").click(function() {
                const semesterList = <?php echo json_encode($std_semester_list); ?>;
                const detailaccextraList = <?php echo json_encode($detail_account_list_extra); ?>;

                var add = '<tr>';
                add +=
                    '<td class="t-Report-cell" align="center"><input type="checkbox" name="record55" class="largerCheckbox"></td>';
                add +=
                    '<td class="t-Report-cell"><input type="date" name="transaction_date[]" class="form-control-modern" value="<?php echo date('Y-m-d'); ?>"></td>';
                add +=
                    '<td class="t-Report-cell"><select name="semester_id[]" class="form-control-modern">';
                semesterList.forEach(function(semester) {
                    add += '<option value="' + semester.semester_id + '">' + semester
                        .semester_name + '</option>';
                });
                add += '</select></td>';
                add +=
                    '<td class="t-Report-cell"><select name="detail_account_id[]" class="form-control-modern">';
                detailaccextraList.forEach(function(dtlacc) {
                    add += '<option value="' + dtlacc.detail_account_id + '">' + dtlacc
                        .detail_account_title + '</option>';
                });
                add += '</select></td>';
                add +=
                    '<td class="t-Report-cell"><input type="text" name="narration[]" class="form-control-modern"></td>';
                add +=
                    '<td class="t-Report-cell"><input type="text" name="dr[]" class="form-control-modern text-right"></td>';
                add +=
                    '<td class="t-Report-cell"><input type="text" name="cr[]" class="form-control-modern text-right"></td>';
                add += '</tr>';
                $(".tablestudentextrahostelfee tbody").append(add);
            });

            // Enhanced Add row functionality for transport fee package (Modern)
            $("#addRowfeepkg").click(function() {




                // Create new row with modern styling and animations
                var add = '<tr class="new-row animate__animated animate__fadeIn">';

                // Checkbox column
                add += '<td class="t-Report-cell" align="center">';
                add += '<input type="checkbox" name="record2" class="largerCheckbox modern-checkbox">';
                add += '</td>';

                // Semester dropdown
                add += '<td class="t-Report-cell">';
                add += '<select name="semester_id[]" class="form-control-modern modern-select">';
                add += '<option value="">Select Semester</option>';
                semesterListss.forEach(function(semester) {
                    add += '<option value="' + semester.semester_id + '">' + semester
                        .semester_name + '</option>';
                });
                add += '</select>';
                add += '</td>';

                // Installment number
                add += '<td class="t-Report-cell">';
                add +=
                    '<input type="text" name="installment_no[]" class="form-control-modern text-center modern-input" value="1" placeholder="S.No">';
                add += '</td>';

                // Detail Account dropdown
                add += '<td class="t-Report-cell">';
                add += '<select name="detail_account_id[]" class="form-control-modern modern-select">';
                add += '<option value="">Select Account</option>';
                detailAccountListss.forEach(function(account) {
                    add += '<option value="' + account.detail_account_id + '">' + account
                        .detail_account_title + '</option>';
                });
                add += '</select>';
                add += '</td>';

                // Date input
                add += '<td class="t-Report-cell">';
                add +=
                    '<input type="date" name="month[]" class="form-control-modern modern-date" value="<?php echo date('Y-m-d'); ?>">';
                add += '</td>';

                // Amount input
                add += '<td class="t-Report-cell">';
                add +=
                    '<input type="text" name="amount[]" class="form-control-modern text-right modern-input amount-input" placeholder="0.00">';
                add += '</td>';
                add += '</tr>';

                $(".tablefeepkg tbody").append(add);

                initializeNewRowElements();

                showRowAddFeedback();
            });

            // Initialize elements in the new row
            function initializeNewRowElements() {
                const $newRow = $(".tablefeepkg tbody tr:last");

                // Add hover effect to the new row
                $newRow.hover(
                    function() {
                        $(this).addClass('row-hover');
                    },
                    function() {
                        $(this).removeClass('row-hover');
                    }
                );

                // Initialize modern select styling
                $newRow.find('.modern-select').each(function() {
                    $(this).wrap('<div class="select-wrapper"></div>');
                });

                // Add focus effects to inputs
                $newRow.find('.modern-input, .modern-date').on('focus', function() {
                    $(this).parent().addClass('input-focused');
                }).on('blur', function() {
                    $(this).parent().removeClass('input-focused');
                });

                // Add amount formatting
                $newRow.find('.amount-input').on('blur', function() {
                    formatAmount($(this));
                });

             
            }

            // Show feedback when row is added
            function showRowAddFeedback() {
                // Create and show a subtle notification
                const $feedback = $('<div class="row-add-feedback">New row added successfully</div>');
                $('modal-body').append($feedback);

                // Animate the feedback
                $feedback.fadeIn(300).delay(2000).fadeOut(300, function() {
                    $(this).remove();
                });

                // Optional: Scroll to the new row
                const $newRow = $(".tablefeepkg tbody tr:last");
                $('html, body').animate({
                    scrollTop: $newRow.offset().top - 100
                }, 500);
            }

            // Format amount input
            function formatAmount($input) {
                let value = $input.val().replace(/[^\d.]/g, '');
                if (value) {
                    value = parseFloat(value).toFixed(2);
                    $input.val(value);
                }
            }

            // Enhanced CSS for the new functionality
            const enhancedStyles = `
<style>
    .new-row {
        background: linear-gradient(135deg, rgba(67, 97, 238, 0.05) 0%, rgba(76, 201, 240, 0.05) 100%) !important;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .row-hover {
        background: linear-gradient(135deg, rgba(67, 97, 238, 0.1) 0%, rgba(76, 201, 240, 0.1) 100%) !important;
        transform: translateX(8px);
        box-shadow: 0 4px 12px rgba(67, 97, 238, 0.15);
    }
    
    .row-valid {
        border-left: 4px solid #4cc9f0;
    }
    
    .row-invalid {
        border-left: 4px solid #ef233c;
    }
    
    .modern-checkbox {
        width: 18px;
        height: 18px;
        cursor: pointer;
        border-radius: 4px;
        border: 2px solid #e9ecef;
        transition: all 0.3s ease;
    }
    
    .modern-checkbox:checked {
        background-color: #4361ee;
        border-color: #4361ee;
    }
    
    .modern-select {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3e%3c/svg%3e");
        background-position: right 0.5rem center;
        background-repeat: no-repeat;
        background-size: 1.5em 1.5em;
        padding-right: 2.5rem;
    }
    
    .select-wrapper {
        position: relative;
    }
    
    .input-focused {
        box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
        border-radius: 8px;
    }
    
    .row-add-feedback {
        position: fixed;
        top: 20px;
        right: 20px;
        background: linear-gradient(135deg, #4cc9f0 0%, #4895ef 100%);
        color: white;
        padding: 12px 20px;
        border-radius: 8px;
        box-shadow: 0 4px 15px rgba(76, 201, 240, 0.3);
        z-index: 10000;
        font-weight: 500;
        display: none;
    }
    
    .validation-errors {
        background: linear-gradient(135deg, rgba(239, 35, 60, 0.1) 0%, rgba(197, 48, 48, 0.1) 100%);
        border: 1px solid rgba(239, 35, 60, 0.2);
        border-radius: 8px;
        padding: 10px 15px;
        margin: 5px 0;
        animation: slideDown 0.3s ease-out;
    }
    
    .error-message {
        display: block;
        color: #ef233c;
        font-size: 0.8rem;
        margin: 2px 0;
    }
    
    .amount-input {
        font-weight: 600;
        color: #1a1a2e;
    }
    
    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .animate__animated {
        animation-duration: 0.5s;
    }
    
    .animate__fadeIn {
        animation-name: fadeIn;
    }
    
    @keyframes fadeIn {
        from {
            opacity: 0;
        }
        to {
            opacity: 1;
        }
    }
</style>
`;

            // Select all functionality
            $('#selectAllExtra').click(function() {
                $('.tablestudentextrahostelfee .largerCheckbox').prop('checked', this.checked);
            });

            $('#selectAllfeepkg').click(function() {
                $('.tablefeepkg .largerCheckbox').prop('checked', this.checked);
            });

            // Legacy add row functionality for extra fee package (keeping for compatibility)
            const semesterList = <?php echo json_encode($std_semester_list); ?>;
            const detailaccextraList = <?php echo json_encode($detail_account_list_extra); ?>;

            $(".add-row").click(function() {
                var add = '<tr>';
                add +=
                    '<td class="t-Report-cell" align="center" headers="CHECK$01"><input type="checkbox" name="record55" style="margin-left: -19px;"></td>';
                add +=
                    '<td class="t-Report-cell" headers="TRANSACTION_DATE"><input type="date" name="transaction_date[]" id="transaction_date" value="<?php echo date('Y-m-d'); ?>" style="width: 219px;"></td>';
                add += '<td class="t-Report-cell" headers="SEMESTER_ID">';
                add +=
                    '<select name="semester_id[]" class="u-TF-item u-TF-item--select " id="f04_0001" autocomplete="off" style="width: 54px;">';
                semesterList.forEach(function(semester) {
                    add += '<option value="' + semester.semester_id + '">' + semester
                        .semester_name + '</option>';
                });
                add += '</select>';
                add += '</td>';
                add += '<td class="t-Report-cell" headers="DETAIL_ACCOUNT_ID">';
                add +=
                    '<select name="detail_account_id[]" class="u-TF-item u-TF-item--select " id="f04_0001" autocomplete="off">';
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

            // Legacy delete row functionality
            $(".delete-row").click(function() {
                $(".tablestudentextrahostelfee tbody").find('input[name="record"]').each(function() {
                    if ($(this).is(":checked")) {
                        $(this).parents("tr").remove();
                    }
                });
            });

            // Legacy select all functionality
            $(':checkbox[name=selectAll]').click(function() {
                $(':checkbox[name=record]').prop('checked', this.checked);
            });

            // Apply changes for fee package
            $('#applyChangesBtn').click(function() {
                let data = [];
                student_id = $('#search_student').val();
                $('table.tablefeepkg tbody tr').each(function() {
                    const row = $(this);
                    const semesterId = row.find('select[name="semester_id[]"]').val();
                    const installmentNo = row.find('input[name="installment_no[]"]').val();
                    const detailAccountId = row.find('select[name="detail_account_id[]"]').val();
                    const month = row.find('input[name="month[]"]').val();
                    const amount = row.find('input[name="amount[]"]').val();
                    const cms_row_id = row.find('input[name="cms_row_id[]"]').val();

                    data.push({
                        semester_id: semesterId,
                        installment_no: installmentNo,
                        detail_account_id: detailAccountId,
                        month: month,
                        amount: amount,
                        cms_row_id: cms_row_id
                    });
                });

                // Send AJAX request
                $.ajax({
                    url: '{{ route('student-hostel-account-update-fee') }}',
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

            // Apply changes for extra fee package
            $('#applyChangesBtn_2').click(function() {
                let data = [];
                student_id = $('#search_student').val();
                $('table.tablestudentextrahostelfee tbody tr').each(function() {
                    const row = $(this);
                    const semesterId = row.find('select[name="semester_id[]"]').val();
                    const dr = row.find('input[name="dr[]"]').val();
                    const cr = row.find('input[name="cr[]"]').val();
                    const detailAccountId = row.find('select[name="detail_account_id[]"]').val();
                    const transaction_date = row.find('input[name="transaction_date[]"]').val();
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
                });

                // Send AJAX request
                $.ajax({
                    url: '{{ route('student-hostel-account-update-fee-extra') }}',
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

            // Delete fee package rows
            $(".delete-rowfeepkg").click(function() {
                let idsToDelete = [];

                // Collect all checked record IDs
                $(".tablefeepkg tbody").find('input[name="record2"]').each(function() {
                    if ($(this).is(":checked")) {
                        idsToDelete.push($(this).val());
                    }
                });

                if (idsToDelete.length > 0) {
                    if (!confirm("Are you sure you want to delete the selected records?")) {
                        return;
                    }

                    // AJAX request to delete the records
                    $.ajax({
                        url: "/studentcenter/accounts/hostel/delete/fee",
                        type: "POST",
                        data: {
                            _token: $('meta[name="csrf-token"]').attr('content'),
                            ids: idsToDelete,
                        },
                        success: function(response) {
                            $(".tablefeepkg tbody").find('input[name="record2"]').each(
                                function() {
                                    if ($(this).is(":checked")) {
                                        $(this).parents("tr").remove();
                                    }
                                });
                            alert('Hostel package Deleted successfully.');
                            location.reload();
                        },
                        error: function() {
                            alert("Error deleting records. Please try again.");
                        }
                    });
                } else {
                    alert("Please select at least one record to delete.");
                }
            });

            // Delete extra fee package rows
            $(".delete-rowfeepkgextra").click(function() {
                let idsToDelete = [];

                // Collect all checked record IDs
                $(".tablestudentextrahostelfee tbody").find('input[name="record55"]').each(function() {
                    if ($(this).is(":checked")) {
                        idsToDelete.push($(this).val());
                    }
                });

                if (idsToDelete.length > 0) {
                    if (!confirm("Are you sure you want to delete the selected records?")) {
                        return;
                    }

                    // AJAX request to delete the records
                    $.ajax({
                        url: "/studentcenter/accounts/hostel/delete/fee/extra",
                        type: "POST",
                        data: {
                            _token: $('meta[name="csrf-token"]').attr('content'),
                            ids: idsToDelete,
                        },
                        success: function(response) {
                            $(".tablestudentextrahostelfee tbody").find(
                                'input[name="record55"]').each(function() {
                                if ($(this).is(":checked")) {
                                    $(this).parents("tr").remove();
                                }
                            });
                            alert('Deleted Successfully');
                            location.reload();
                        },
                        error: function() {
                            alert("Error deleting records. Please try again.");
                        }
                    });
                } else {
                    alert("Please select at least one record to delete.");
                }
            });
        });

        // Legacy fee package add row functionality
        const semesterList = <?php echo json_encode($std_semester_list); ?>;

        $(".add-rowfeepkg").click(function() {
            var add = '<tr>';
            add += '<td class="t-Report-cell" align="center" headers="CHECK$01">';
            add +=
                '<input type="checkbox" name="record2" value="1" class="u-TF-item u-TF-item--checkbox row-selector" id="f01_0001" autocomplete="off" style="margin-left: -45px;">';
            add += '</td>';
            add += '<td class="t-Report-cell" headers="SEMESTER_ID">';
            add +=
                '<select name="semester_id[]" class="u-TF-item u-TF-item--select " id="f04_0001" autocomplete="off" style="width: 54px;">';
            semesterList.forEach(function(semester) {
                add += '<option value="' + semester.semester_id + '">' + semester.semester_name +
                    '</option>';
            });
            add += '</select>';
            add += '</td>';
            add += '<td class="t-Report-cell" align="center" headers="INSTALLMENT_NO">';
            add +=
                ' <input type="text" name="installment_no[]" size="2" maxlength="2000" value="1" class="u-TF-item u-TF-item--text " style="text-align:center;" id="f05_0001" autocomplete="off">';
            add += ' </td>';
            add += '<td class="t-Report-cell" headers="DETAIL_ACCOUNT_ID">';
            add +=
                ' <select name="detail_account_id[]" class="u-TF-item u-TF-item--select " id="f06_0001" autocomplete="off"><option value="" selected="selected">Select</option><option value="397">ELECTRICAL APPLIANCE FEE INCOME</option><option value="677">FEE RECEIVABLE - TRANSPORT</option><option value="574">HOSTEL DEPOSIT</option><option value="22">HOSTEL INCOME</option><option value="16">INSTALMENT PROCESSING FEE INCOME</option><option value="321">W.H.TAX EDUCATIONAL -236I</option></select>';
            add += '</td>';
            add += '<td class="t-Report-cell" headers="FOR_MONTH">';
            add += '<input type="date" name="month[]" value="<?php echo date('Y-m-d'); ?>" style="width: 219px;">';
            add += '</td>';
            add += ' <td class="t-Report-cell" align="right" headers="AMOUNT">';
            add +=
                '<input type="text" name="amount[]" size="8" maxlength="2000" value="" class="u-TF-item u-TF-item--text " style="text-align:right;" id="f07_0001" autocomplete="off"><input type="hidden" id="fcs_0001" name="fcs" value="7A44B58B80A34FAA1E7EA4D5CC2C0853E52CB71DE7F444D84739DA545BBDEA4CD79F4BF3A7424AB4D86D23145EE02DB6EE7C6C1A76AEEB5D036B10E35E92A52C" autocomplete="off"><input type="hidden" id="frowid_0001" name="frowid" value="AAATBUAAHAAHafLABe" autocomplete="off"><input type="hidden" id="fcud_0001" name="fcud" value="U" autocomplete="off">';
            add += '</td>';
            add += '</tr>';
            $(".tablefeepkg tbody").find("tr:last").before(add);
        });

        // Legacy select all functionality
        $(':checkbox[name=selectAllfeepkg]').click(function() {
            $(':checkbox[name=record2]').prop('checked', this.checked);
        });

        // Legacy tab functionality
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

        // Form submission
        $("#editpkgsubmitbtn").click(function() {
            $("#editpkgsubmitform").submit();
        });

        // Get Semester Fee By Semester id Modal
        $('.getsemesterfeeforeditpkg').on('change', function(e) {
            var semester_id = $(this).val();
            $('.semesteridvalshow').val(semester_id);

            $.ajax({
                url: "{{ route('get-semester-fee-by-semesterid-foreditpkg') }}",
                type: "POST",
                data: {
                    semester_id: semester_id,
                },
                success: function(data) {
                    $('.tableeditpkg tbody').empty();
                    if (data.substatus_list == 0) {
                        // Handle empty case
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
                                ' <td class="t-Report-cell" align="center" headers="INSTALLMENT_NO" style="text-align: left;">';
                            add +=
                                ' <input type="text" name="sub_status[]" class="u-TF-item u-TF-item--text" style="width: 543px;" id="sub_status" autocomplete="off" value="' +
                                substatus.sub_status + '" >';
                            add += '</td>';
                            add += '</tr>';
                        })
                        $('.tableeditpkg tbody').append(add);
                    }
                }
            })
        });

        // Legacy select all functionality
        $(':checkbox[name=selectAllfeepkg]').click(function() {
            $(':checkbox[name=record55]').prop('checked', this.checked);
        });
    </script>
@endsection
