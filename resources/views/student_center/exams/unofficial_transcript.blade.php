@extends('layout.main')
@section('title', 'Unofficial Transcript')

@section('main')
    @php
        // Database queries with fetchLowercaseResults
        if (isset($student_id)) {
            $student_info = DB::table('students_enrollment_report')->where('student_id', $student_id)->first();
            $student_info = fetchLowercaseResults($student_info);

            // Additional queries with fetchLowercaseResults
            $semester1 = DB::select("SELECT DISTINCT semester_id, (SELECT semester_name FROM semesters WHERE semester_id = a.semester_id) as semester
                                   FROM students_pass_and_fail_exams a WHERE student_id = '" . $student_id . "'
                                   ORDER BY semester_id");
            $semester1 = fetchLowercaseResults($semester1);

            $cgpa_including = DB::select("SELECT label, value FROM student_cgpa_calculations WHERE student_id = '" . $student_id . "'");
            $cgpa_including = fetchLowercaseResults($cgpa_including);

            $cgpa = DB::select("SELECT semester_id, (SELECT semester_name FROM semesters WHERE semester_id = a.semester_id) as semester,
                              credit_hrs, semester_gpa FROM student_semester_gpa a WHERE student_id = '" . $student_id . "'");
            $cgpa = fetchLowercaseResults($cgpa);

            $grading_criteria = DB::select("SELECT min_grade, max_grade, grade, gpa FROM class_code_grade_crieteria
                                          WHERE class_code_id = (SELECT class_code_id FROM students_enrollment WHERE student_id = '" . $student_id . "')");
            $grading_criteria = fetchLowercaseResults($grading_criteria);

            $degree_completion_status = DB::select("SELECT alert_title, alert_desc, alert_action FROM student_degree_completion_status
                                                  WHERE student_id = '" . $student_id . "' ORDER BY alert_order");
            $degree_completion_status = fetchLowercaseResults($degree_completion_status);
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

        h4.section-title {
            color: var(--primary);
            margin-bottom: 25px;
            display: inline-flex;
            align-items: anchor-center;
            font-size: 20px;
            font-weight: 600;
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

        /* Tab System */
        .modern-tabs {
            background: white;
            border-radius: 16px;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            margin-bottom: 30px;
        }

        .tab-header-modern {
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
            color: white;
            padding: 20px 25px;
        }

        .tab-nav-modern {
            display: flex;
            gap: 10px;
            padding: 20px;
            background: #f8f9fa;
            border-bottom: 1px solid #e9ecef;
            flex-wrap: wrap;
        }

        .tab-button-modern {
            background: white;
            border: 2px solid #e9ecef;
            color: var(--gray);
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 500;
            transition: var(--transition);
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            position: relative;
            overflow: hidden;
        }

        .tab-button-modern::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(67, 97, 238, 0.1), transparent);
            transition: left 0.6s ease;
        }

        .tab-button-modern:hover::before {
            left: 100%;
        }

        .tab-button-modern:hover {
            border-color: var(--primary);
            color: var(--primary);
            transform: translateY(-2px);
        }

        .tab-button-modern.active {
            background: var(--primary);
            border-color: var(--primary);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(67, 97, 238, 0.3);
        }

        .tab-content-modern {
            padding: 30px;
            animation: fadeInUp 0.6s ease-out;
        }

        .tab-pane-modern {
            display: none;
        }

        .tab-pane-modern.active {
            display: block;
            animation: fadeInUp 0.6s ease-out;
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

        /* Card Styles */
        .stat-card-modern {
            background: white;
            border-radius: 16px;
            box-shadow: var(--shadow-lg);
            padding: 25px;
            text-align: center;
            transition: var(--transition);
            border-left: 4px solid var(--primary);
            position: relative;
            overflow: hidden;
        }

        .stat-card-modern:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-xl);
        }

        .stat-card-modern::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.4s ease;
        }

        .stat-card-modern:hover::before {
            transform: scaleX(1);
        }

        .stat-card-title {
            font-size: 1rem;
            font-weight: 600;
            color: var(--gray);
            margin-bottom: 15px;
        }

        .stat-card-value {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary);
            margin: 10px 0;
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

        /* Download Section */
        .download-card-modern {
            background: white;
            border-radius: 16px;
            box-shadow: var(--shadow-lg);
            padding: 30px;
            margin-bottom: 30px;
            transition: var(--transition);
            border-left: 4px solid var(--success);
        }

        .download-card-modern:hover {
            box-shadow: var(--shadow-xl);
            transform: translateY(-3px);
        }

        .download-link-modern {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
            padding: 15px 25px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition);
            margin: 10px 0;
        }

        .download-link-modern:hover {
            background: linear-gradient(135deg, var(--secondary) 0%, var(--primary) 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(67, 97, 238, 0.3);
            color: white;
            text-decoration: none;
        }

        /* Summary Rows */
        .summary-row {
            background: linear-gradient(135deg, var(--success) 0%, #00a8cc 100%);
            color: white;
            font-weight: 700;
        }

        .total-row {
            background: linear-gradient(135deg, var(--dark) 0%, #2d3748 100%);
            color: white;
            font-weight: 700;
        }

        .semester-header {
            background: linear-gradient(135deg, #f8f9ff 0%, #e9ecef 100%);
            border-left: 4px solid var(--primary);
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

            .tab-nav-modern {
                flex-direction: column;
            }

            .tab-button-modern {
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

            .stat-card-modern {
                padding: 20px;
            }

            .stat-card-value {
                font-size: 2rem;
            }
        }
    </style>

    <div class="container-fluid py-4">
        <!-- Modern Header Section -->
        <div class="modern-header" data-aos="fade-down">
            <div class="header-content">
                <div class="page-title-section">
                    <h4>Student Unofficial Transcript</h4>
                    <p class="page-subtitle">View and print comprehensive student academic records and transcripts</p>
                </div>
                <div class="breadcrumb-section">
                    <nav class="modern-breadcrumb">
                        <a href="{{ route('dashboard') }}" class="breadcrumb-item">
                            <i class="material-icons-round">home</i>
                            <span>Home</span>
                        </a>
                        <span class="breadcrumb-separator">/</span>
                        <span class="breadcrumb-item active">Unofficial Transcript</span>
                    </nav>
                </div>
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
                        <p class="card-subtitle-modern">Find student by ID to view unofficial transcript</p>
                    </div>
                </div>
            </div>

            <div class="card-body-modern">
                <form action="{{ route('unofficial-transcript-list') }}" method="GET">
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

        <!-- Student Profile Card -->
        @if ($data != null)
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
                    <i class="material-icons-round">person_off</i>
                    Student Not Found
                </div>
            @endif
        @endif

        <!-- Main Tabs Section -->
             @if ($data != null)
            <div class="profiledata" data-aos="fade-up">
                <div class="modern-tabs">
                    <div class="tab-header-modern">
                        <div class="card-header-content">
                            <div class="card-header-icon">
                                <i class="material-icons-round">school</i>
                            </div>
                            <div>
                                <h3 class="card-title-modern">Academic Transcript & Records</h3>
                                <p class="card-subtitle-modern">Comprehensive academic performance and transcript details</p>
                            </div>
                        </div>
                    </div>

                    <div class="tab-nav-modern">
                        <button class="tab-button-modern active" data-tab="unofficial-transcript">
                            <i class="material-icons-round">description</i>
                            Unofficial Transcript
                        </button>
                        <button class="tab-button-modern" data-tab="semester-gpa">
                            <i class="material-icons-round">bar_chart</i>
                            Semester GPA & CGPA
                        </button>
                        <button class="tab-button-modern" data-tab="assessment-detail">
                            <i class="material-icons-round">assignment</i>
                            Assessment Detail
                        </button>
                        <button class="tab-button-modern" data-tab="assessment-gpa">
                            <i class="material-icons-round">trending_up</i>
                            Assessment GPA
                        </button>
                        <button class="tab-button-modern" data-tab="curriculum">
                            <i class="material-icons-round">menu_book</i>
                            Curriculum
                        </button>
                        <button class="tab-button-modern" data-tab="printing-transcript">
                            <i class="material-icons-round">print</i>
                            Printing Transcript
                        </button>
                        <button class="tab-button-modern" data-tab="degree-completion">
                            <i class="material-icons-round">verified</i>
                            Degree Completion
                        </button>
                    </div>

                    <div class="tab-content-modern">
                        <!-- Tab 1: Unofficial Transcript -->
                        <div class="tab-pane-modern active" id="unofficial-transcript">
                            <h4 class="section-title" style="color: var(--primary); margin-bottom: 25px;">
                                <i class="material-icons-round">description</i>
                                Unofficial Transcript
                            </h4>
                            <div class="table-responsive">
                                <table class="table-modern">
                                    <tbody>
                                    <?php
                                    $tot_sem_cr = 0;
                                    $tot_sem_obt_marks = 0;
                                    $tot_sem_tot_marks = 0;
                                    ?>
                                    @foreach($semester1 as $sem)
                                        <tr class="semester-header">
                                            <td colspan="8" style="padding: 20px; font-weight: 700; font-size: 1.1rem;">
                                                <i class="material-icons-round" style="vertical-align: middle;">folder</i>
                                                {{ $sem->semester }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Course ID</th>
                                            <th>Course Code</th>
                                            <th>Course Title</th>
                                            <th>CrHrs</th>
                                            <th>Obt Marks</th>
                                            <th>Total Marks</th>
                                            <th>Grade</th>
                                            <th>GPA</th>
                                        </tr>
                                        <?php
                                        $ind_sem_cr = 0;
                                        $ind_sem_obt_marks = 0;
                                        $ind_sem_tot_marks = 0;
                                        ?>

                                        @php
                                            $unoffical_dmc = DB::select("SELECT
                                                semester_id,
                                                (SELECT semester_name FROM semesters WHERE semester_id=a.semester_id) as Semester,
                                                course_id,
                                                (SELECT course_code FROM courses WHERE course_id=a.course_id) course_Code,
                                                (SELECT course_title FROM courses WHERE course_id=a.course_id) course_title,
                                                (SELECT credit_hrs FROM courses WHERE course_id=a.course_id) credit_hrs,
                                                total_marks,
                                                obtained_marks,
                                                grade,
                                                gpa,
                                                gpa*(SELECT credit_hrs FROM courses WHERE course_id=a.course_id) Grade_Point
                                                FROM students_pass_and_fail_exams a
                                                WHERE a.student_id='".$student_id."' AND semester_id='".$sem->semester_id."'
                                                ORDER BY UPPER(course_title) DESC");
                                            $unoffical_dmc = fetchLowercaseResults($unoffical_dmc);
                                        @endphp

                                        @foreach($unoffical_dmc as $val)
                                            <tr>
                                                <td>{{ $val->course_id ?? '-' }}</td>
                                                <td>{{ $val->course_code ?? '-' }}</td>
                                                <td>{{ $val->course_title ?? '-' }}</td>
                                                <?php
                                                $ind_sem_cr += $val->credit_hrs;
                                                $tot_sem_cr += $val->credit_hrs;
                                                ?>
                                                <td style="font-weight: 600;">{{ $val->credit_hrs ?? '-' }}</td>
                                                <?php
                                                $ind_sem_obt_marks += $val->obtained_marks;
                                                $tot_sem_obt_marks += $val->obtained_marks;
                                                ?>
                                                <td>{{ $val->obtained_marks ?? '-' }}</td>
                                                <?php
                                                $ind_sem_tot_marks += $val->total_marks;
                                                $tot_sem_tot_marks += $val->total_marks;
                                                ?>
                                                <td>{{ $val->total_marks ?? '-' }}</td>
                                                <td>
                                                    <span class="badge-modern" style="background: rgba(67, 97, 238, 0.1); color: var(--primary); padding: 4px 12px; font-size: 0.75rem;">
                                                        {{ $val->grade ?? '-' }}
                                                    </span>
                                                </td>
                                                <td style="font-weight: 600;">{{ $val->gpa ?? '-' }}</td>
                                            </tr>
                                        @endforeach
                                        <tr class="summary-row">
                                            <td colspan="3" style="font-weight: 700;">Semester Total</td>
                                            <td style="font-weight: 700;">{{ $ind_sem_cr }}</td>
                                            <td style="font-weight: 700;">{{ $ind_sem_obt_marks }}</td>
                                            <td style="font-weight: 700;">{{ $ind_sem_tot_marks }}</td>
                                            <td colspan="2"></td>
                                        </tr>
                                    @endforeach
                                    <tr class="total-row">
                                        <td colspan="3" style="font-weight: 700;">Grand Total</td>
                                        <td style="font-weight: 700;">{{ $tot_sem_cr }}</td>
                                        <td style="font-weight: 700;">{{ $tot_sem_obt_marks }}</td>
                                        <td style="font-weight: 700;">{{ $tot_sem_tot_marks }}</td>
                                        <td colspan="2"></td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Tab 2: Semester GPA & CGPA -->
                        <div class="tab-pane-modern" id="semester-gpa">
                            <h4 class="section-title" style="color: var(--primary); margin-bottom: 25px;">
                                <i class="material-icons-round">bar_chart</i>
                                Semester GPA & CGPA
                            </h4>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="stat-card-modern">
                                        <div class="stat-card-title">
                                            <i class="material-icons-round">calculate</i>
                                            CGPA Including Fail Courses
                                        </div>
                                        <div class="stat-card-value">
                                            {{ isset($cgpa_including[0]->value) ? $cgpa_including[0]->value : '0.00' }}
                                        </div>
                                        <div style="color: var(--gray); font-size: 0.9rem;">
                                            Comprehensive GPA Calculation
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="stat-card-modern">
                                        <div class="stat-card-title">
                                            <i class="material-icons-round">calculate</i>
                                            CGPA Excluding Fail Courses
                                        </div>
                                        <div class="stat-card-value">
                                            {{ isset($cgpa_including[1]->value) ? $cgpa_including[1]->value : '0.00' }}
                                        </div>
                                        <div style="color: var(--gray); font-size: 0.9rem;">
                                            Performance GPA Calculation
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card" style="border-radius: 16px; box-shadow: var(--shadow-lg); border: none; margin-top: 30px;">
                                <div class="card-body">
                                    <h5 class="card-title" style="color: var(--primary);">
                                        <i class="material-icons-round">timeline</i>
                                        Semester Wise GPA
                                    </h5>
                                    <div class="table-responsive">
                                        <table class="table-modern">
                                            <thead>
                                                <tr>
                                                    <th>Semester</th>
                                                    <th>Credit Hrs</th>
                                                    <th>Semester GPA</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php $tot_cr = 0; ?>
                                                @foreach($cgpa as $class_schedules)
                                                    <tr>
                                                        <td>{{ $class_schedules->semester }}</td>
                                                        <?php $tot_cr += $class_schedules->credit_hrs; ?>
                                                        <td style="font-weight: 600;">{{ $class_schedules->credit_hrs }}</td>
                                                        <td style="font-weight: 600; color: var(--primary);">{{ $class_schedules->semester_gpa }}</td>
                                                    </tr>
                                                @endforeach
                                                <tr class="summary-row">
                                                    <td style="font-weight: 700;">Total</td>
                                                    <td style="font-weight: 700;">{{ $tot_cr }}</td>
                                                    <td></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Tab 3: Assessment Detail -->
                        <div class="tab-pane-modern" id="assessment-detail">
                            <h4 class="section-title" style="color: var(--primary); margin-bottom: 25px;">
                                <i class="material-icons-round">assignment</i>
                                Assessment Detail
                            </h4>
                            @php
                                $offer_types = DB::select("SELECT DISTINCT a.offer_type FROM students_exams_history a
                                                         WHERE a.student_id='" . $student_id . "'
                                                         AND offer_type NOT IN (SELECT offer_type FROM temporary_not_showing_result
                                                         WHERE (project_id,faculty_id) IN (SELECT project_id,faculty_id FROM students_enrollment_report
                                                         WHERE student_id='" . $student_id . "'))
                                                         ORDER BY a.offer_type ASC");
                                $offer_types = fetchLowercaseResults($offer_types);

                                $assessment_detail = DB::select("SELECT
                                    semester_id,
                                    a.offer_type,
                                    (SELECT semester_name FROM semesters WHERE semester_id=a.semester_id) as Semester,
                                    course_id,
                                    offer_no,
                                    (SELECT course_code FROM courses WHERE course_id=a.course_id) course_Code,
                                    (SELECT course_title FROM courses WHERE course_id=a.course_id) course_title,
                                    (SELECT credit_hrs FROM courses WHERE course_id=a.course_id) credit_hrs,
                                    total_marks,
                                    obtained_marks,
                                    grade,
                                    gpa,
                                    exam_date
                                    FROM students_exams_history a
                                    WHERE a.student_id='" . $student_id . "'
                                    AND offer_type NOT IN (SELECT offer_type FROM temporary_not_showing_result
                                    WHERE (project_id,faculty_id) IN (SELECT project_id,faculty_id FROM students_Enrollment_report
                                    WHERE student_id='" . $student_id . "'))");
                                $assessment_detail = fetchLowercaseResults($assessment_detail);
                            @endphp

                            <div class="table-responsive">
                                <table class="table-modern">
                                    <tbody>
                                    <?php
                                    $tot_cr = 0;
                                    $tot_obt_marks = 0;
                                    $tot_marks = 0;
                                    ?>
                                    @foreach($offer_types as $types)
                                        <tr class="semester-header">
                                            <td colspan="10" style="padding: 20px; font-weight: 700; font-size: 1.1rem;">
                                                <i class="material-icons-round" style="vertical-align: middle;">folder_open</i>
                                                {{ $types->offer_type }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Course ID</th>
                                            <th>Offer No</th>
                                            <th>Course Title</th>
                                            <th>Course Code</th>
                                            <th>CrHrs</th>
                                            <th>Exam Date</th>
                                            <th>Obt Marks</th>
                                            <th>Total Marks</th>
                                            <th>Grade</th>
                                            <th>GPA</th>
                                        </tr>
                                        <?php
                                        $indv_cr = 0;
                                        $indv_obt_marks = 0;
                                        $total_marks = 0;
                                        ?>
                                        @foreach($assessment_detail as $detail)
                                            @if($types->offer_type == $detail->offer_type)
                                                <tr>
                                                    <td>{{ $detail->course_id }}</td>
                                                    <td>{{ $detail->offer_no }}</td>
                                                    <td>{{ $detail->course_title }}</td>
                                                    <td>{{ $detail->course_code }}</td>
                                                    <?php $indv_cr += $detail->credit_hrs; $tot_cr += $detail->credit_hrs; ?>
                                                    <td style="font-weight: 600;">{{ $detail->credit_hrs }}</td>
                                                    <td>
                                                        <span style="font-weight: 500;">{{ date('d-M-y', strtotime($detail->exam_date)) }}</span>
                                                    </td>
                                                    <?php $indv_obt_marks += $detail->obtained_marks; $tot_obt_marks += $detail->obtained_marks; ?>
                                                    <td>{{ $detail->obtained_marks }}</td>
                                                    <?php $total_marks += $detail->total_marks; $tot_marks += $detail->total_marks; ?>
                                                    <td>{{ $detail->total_marks }}</td>
                                                    <td>
                                                        <span class="badge-modern" style="background: rgba(67, 97, 238, 0.1); color: var(--primary); padding: 4px 12px; font-size: 0.75rem;">
                                                            {{ $detail->grade }}
                                                        </span>
                                                    </td>
                                                    <td style="font-weight: 600;">{{ $detail->gpa }}</td>
                                                </tr>
                                            @endif
                                        @endforeach
                                        <tr class="summary-row">
                                            <td colspan="4" style="font-weight: 700;">Offer Type Total</td>
                                            <td style="font-weight: 700;">{{ $indv_cr }}</td>
                                            <td></td>
                                            <td style="font-weight: 700;">{{ $indv_obt_marks }}</td>
                                            <td style="font-weight: 700;">{{ $total_marks }}</td>
                                            <td colspan="2"></td>
                                        </tr>
                                    @endforeach
                                    <tr class="total-row">
                                        <td colspan="4" style="font-weight: 700;">Grand Total</td>
                                        <td style="font-weight: 700;">{{ $tot_cr }}</td>
                                        <td></td>
                                        <td style="font-weight: 700;">{{ $tot_obt_marks }}</td>
                                        <td style="font-weight: 700;">{{ $tot_marks }}</td>
                                        <td colspan="2"></td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Tab 4: Assessment GPA -->
                        <div class="tab-pane-modern" id="assessment-gpa">
                            <h4 class="section-title" style="color: var(--primary); margin-bottom: 25px;">
                                <i class="material-icons-round">trending_up</i>
                                Assessment GPA
                            </h4>
                            @php
                                $assm_gpa = DB::select("SELECT
                                    a.offer_type,
                                    no_of_subjects,
                                    no_of_credit_hrs,
                                    no_of_pass_subjects,
                                    GPA
                                    FROM students_offered_semester_gpa a
                                    WHERE a.student_id='" . $student_id . "'
                                    AND offer_type NOT IN (SELECT offer_type FROM temporary_not_showing_result
                                    WHERE (project_id,faculty_id) IN (SELECT project_id,faculty_id FROM students_Enrollment_report
                                    WHERE student_id='" . $student_id . "'))");
                                $assm_gpa = fetchLowercaseResults($assm_gpa);
                            @endphp

                            <div class="table-responsive">
                                <table class="table-modern">
                                    <thead>
                                        <tr>
                                            <th>Semester Offer Type</th>
                                            <th>No Of Subjects</th>
                                            <th>No Of Credit Hrs</th>
                                            <th>No Of Pass Subjects</th>
                                            <th>GPA</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $no_subj = 0;
                                        $no_cr = 0;
                                        $no_pass = 0;
                                        ?>
                                        @if($assm_gpa != null)
                                            @foreach($assm_gpa as $val)
                                                <tr>
                                                    <td>{{ $val->offer_type ?? '-' }}</td>
                                                    <?php $no_subj += $val->no_of_subjects; ?>
                                                    <td style="font-weight: 600;">{{ $val->no_of_subjects ?? '-' }}</td>
                                                    <?php $no_cr += $val->no_of_credit_hrs; ?>
                                                    <td style="font-weight: 600;">{{ $val->no_of_credit_hrs ?? '-' }}</td>
                                                    <?php $no_pass += $val->no_of_pass_subjects; ?>
                                                    <td style="font-weight: 600;">{{ $val->no_of_pass_subjects ?? '-' }}</td>
                                                    <td style="font-weight: 700; color: var(--primary);">{{ $val->gpa ?? '-' }}</td>
                                                </tr>
                                            @endforeach
                                        @endif
                                        <tr class="total-row">
                                            <td style="font-weight: 700;">Total</td>
                                            <td style="font-weight: 700;">{{ $no_subj ?? '0' }}</td>
                                            <td style="font-weight: 700;">{{ $no_cr ?? '0' }}</td>
                                            <td style="font-weight: 700;">{{ $no_pass ?? '0' }}</td>
                                            <td></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Tab 5: Curriculum -->
                        <div class="tab-pane-modern" id="curriculum">
                            <h4 class="section-title" style="color: var(--primary); margin-bottom: 25px;">
                                <i class="material-icons-round">menu_book</i>
                                Approved Batch Curriculum & Grading Criteria
                            </h4>

                            <!-- Curriculum Section -->
                            @php
                                $semester_list_for_approved_batch_c = DB::select("
                                    SELECT
                                        DISTINCT a.semester_id,
                                        (SELECT semester_name FROM semesters WHERE semester_id = a.semester_id) AS semester
                                    FROM class_code_semester_courses a
                                    LEFT JOIN course_prerequisite b
                                        ON a.course_id = b.course_id
                                    WHERE a.class_code_id = (
                                            SELECT class_code_id
                                            FROM students_enrollment
                                            WHERE student_id = '" . $student_id . "'
                                        )
                                    ORDER BY a.semester_id ASC
                                ");
                                $semester_list_for_approved_batch_c = fetchLowercaseResults($semester_list_for_approved_batch_c);
                                $crhr_total_subtotal = 0;
                            @endphp

                            <div class="card" style="border-radius: 16px; box-shadow: var(--shadow-lg); border: none; margin-bottom: 30px;">
                                <div class="card-body">
                                    <h5 class="card-title" style="color: var(--primary);">
                                        <i class="material-icons-round">library_books</i>
                                        Approved Batch Curriculum
                                    </h5>
                                    <div class="table-responsive">
                                        <table class="table-modern">
                                            @foreach ($semester_list_for_approved_batch_c as $item)
                                                <thead>
                                                    <tr class="semester-header">
                                                        <th colspan="6" style="padding: 20px; font-weight: 700; font-size: 1.1rem;">
                                                            <i class="material-icons-round" style="vertical-align: middle;">folder</i>
                                                            {{ $item->semester }}
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <thead>
                                                    <tr>
                                                        <th>Course ID</th>
                                                        <th>Course Code</th>
                                                        <th>Course Title</th>
                                                        <th>CrHrs</th>
                                                        <th>Total Marks</th>
                                                        <th>Prerequisite</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @php
                                                      $data_list_for_approved_batch_c = DB::select("
    SELECT
        a.semester_id,
        (SELECT semester_name FROM semesters WHERE semester_id = a.semester_id) AS Semester,
        a.course_id,
        (SELECT course_code FROM courses WHERE course_id = a.course_id) AS course_code,
        (SELECT course_title FROM courses WHERE course_id = a.course_id) AS course_title,
        (SELECT credit_hrs FROM courses WHERE course_id = a.course_id) AS credit_hrs,
        (SELECT total_marks FROM courses WHERE course_id = a.course_id) AS total_marks,

        -- MySQL equivalent of Oracle XMLAGG
        GROUP_CONCAT(b.prerequisite_course_id ORDER BY b.prerequisite_course_id SEPARATOR ',') AS prereq

    FROM class_code_semester_courses a
    LEFT JOIN course_prerequisite b
        ON a.course_id = b.course_id

    WHERE a.semester_id = '" . $item->semester_id . "'
      AND a.class_code_id = (
            SELECT class_code_id
            FROM students_enrollment
            WHERE student_id = '" . $student_id . "'
      )

    GROUP BY a.semester_id, a.course_id
    ORDER BY course_title ASC
");

                                                        $data_list_for_approved_batch_c = fetchLowercaseResults($data_list_for_approved_batch_c);

                                                        $crhr_total = 0;
                                                    @endphp
                                                    @foreach($data_list_for_approved_batch_c as $data)
                                                        <tr>
                                                            <td>{{ $data->course_id }}</td>
                                                            <td>{{ $data->course_code }}</td>
                                                            <td>{{ $data->course_title }}</td>
                                                            <td style="font-weight: 600;">{{ $data->credit_hrs }}</td>
                                                            <td>{{ $data->total_marks }}</td>
                                                            <td>{{ $data->prereq }}</td>
                                                            @php
                                                                $crhr_total += $data->credit_hrs;
                                                                $crhr_total_subtotal += $data->credit_hrs;
                                                            @endphp
                                                        </tr>
                                                    @endforeach
                                                    <tr class="summary-row">
                                                        <td colspan="3" style="font-weight: 700;">Semester Total</td>
                                                        <td style="font-weight: 700;">{{ $crhr_total }}</td>
                                                        <td colspan="2"></td>
                                                    </tr>
                                                </tbody>
                                            @endforeach
                                            <tr class="total-row">
                                                <td colspan="3" style="font-weight: 700;">Grand Total</td>
                                                <td style="font-weight: 700;">{{ $crhr_total_subtotal }}</td>
                                                <td colspan="2"></td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- Grading Criteria Section -->
                            <div class="card" style="border-radius: 16px; box-shadow: var(--shadow-lg); border: none;">
                                <div class="card-body">
                                    <h5 class="card-title" style="color: var(--primary);">
                                        <i class="material-icons-round">grading</i>
                                        Grading Criteria
                                    </h5>
                                    <div class="table-responsive">
                                        <table class="table-modern">
                                            <thead>
                                                <tr>
                                                    <th>Minimum Marks</th>
                                                    <th>Maximum Marks</th>
                                                    <th>Grade</th>
                                                    <th>GPA</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($grading_criteria as $class_schedules)
                                                    <tr>
                                                        <td>{{ $class_schedules->min_grade }}</td>
                                                        <td>{{ $class_schedules->max_grade }}</td>
                                                        <td>
                                                            <span class="badge-modern" style="background: rgba(67, 97, 238, 0.1); color: var(--primary); padding: 4px 12px; font-size: 0.75rem;">
                                                                {{ $class_schedules->grade }}
                                                            </span>
                                                        </td>
                                                        <td style="font-weight: 600; color: var(--primary);">{{ $class_schedules->gpa }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Tab 6: Printing Transcript -->
                        <div class="tab-pane-modern" id="printing-transcript">
                            <h4 class="section-title" style="color: var(--primary); margin-bottom: 25px;">
                                <i class="material-icons-round">print</i>
                                Printing Transcript
                            </h4>
                            <div class="download-card-modern">
                                <div class="row">
                                    <div class="col-md-6">
                                        <a href="{{ url('/studentcenter/studentexam/unofficial-transcript-report-pdf') }}/{{ $student_id }}"
                                           target="_blank" class="download-link-modern">
                                            <i class="material-icons-round">download</i>
                                            Download Unofficial Transcript
                                        </a>
                                        <p style="color: var(--gray); margin-top: 10px; font-size: 0.9rem;">
                                            Student Unofficial Transcript where GPA and CGPA is calculated and not including your previous fail exams that was cleared or improved later on.
                                        </p>
                                    </div>
                                    <div class="col-md-6">
                                        <a href="{{ url('/studentcenter/studentexam/exam-assessment-report-pdf') }}/{{ $student_id }}"
                                           target="_blank" class="download-link-modern">
                                            <i class="material-icons-round">download</i>
                                            Download Exam Assessment Report
                                        </a>
                                        <p style="color: var(--gray); margin-top: 10px; font-size: 0.9rem;">
                                            Complete History of Exams given by the student, either Pass, Fail or Repeated etc.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Tab 7: Degree Completion -->
                        <div class="tab-pane-modern" id="degree-completion">
                            <h4 class="section-title" style="color: var(--primary); margin-bottom: 25px;">
                                <i class="material-icons-round">verified</i>
                                Degree Completion Status
                            </h4>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="stat-card-modern">
                                        <div class="stat-card-title">
                                            <i class="material-icons-round">check_circle</i>
                                            {{ isset($degree_completion_status[0]->alert_title) ? $degree_completion_status[0]->alert_title : 'Status 1' }}
                                        </div>
                                        <div style="color: var(--gray); font-size: 0.9rem; margin: 15px 0;">
                                            {{ isset($degree_completion_status[0]->alert_desc) ? $degree_completion_status[0]->alert_desc : 'No description available' }}
                                        </div>
                                        <div style="color: var(--primary); font-weight: 600; font-size: 1rem;">
                                            {{ isset($degree_completion_status[0]->alert_action) ? $degree_completion_status[0]->alert_action : 'No action required' }}
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="stat-card-modern">
                                        <div class="stat-card-title">
                                            <i class="material-icons-round">warning</i>
                                            {{ isset($degree_completion_status[1]->alert_title) ? $degree_completion_status[1]->alert_title : 'Status 2' }}
                                        </div>
                                        <div style="color: var(--gray); font-size: 0.9rem; margin: 15px 0;">
                                            {{ isset($degree_completion_status[1]->alert_desc) ? $degree_completion_status[1]->alert_desc : 'No description available' }}
                                        </div>
                                        <div style="color: var(--primary); font-weight: 600; font-size: 1rem;">
                                            {{ isset($degree_completion_status[1]->alert_action) ? $degree_completion_status[1]->alert_action : 'No action required' }}
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="stat-card-modern">
                                        <div class="stat-card-title">
                                            <i class="material-icons-round">info</i>
                                            {{ isset($degree_completion_status[2]->alert_title) ? $degree_completion_status[2]->alert_title : 'Status 3' }}
                                        </div>
                                        <div style="color: var(--gray); font-size: 0.9rem; margin: 15px 0;">
                                            {{ isset($degree_completion_status[2]->alert_desc) ? $degree_completion_status[2]->alert_desc : 'No description available' }}
                                        </div>
                                        <div style="color: var(--primary); font-weight: 600; font-size: 1rem;">
                                            {{ isset($degree_completion_status[2]->alert_action) ? $degree_completion_status[2]->alert_action : 'No action required' }}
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
    <!-- External Script Libraries -->
    <script src="{{ asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/sweetalert2/dist/sweetalert2.min.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <!-- Additional Scripts -->
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>

    <script>
        // Initialize AOS
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true
        });

        // Modern Tab System
        document.addEventListener('DOMContentLoaded', function() {
            const tabButtons = document.querySelectorAll('.tab-button-modern');
            const tabPanes = document.querySelectorAll('.tab-pane-modern');

            tabButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const targetTab = this.getAttribute('data-tab');

                    // Remove active class from all buttons and panes
                    tabButtons.forEach(btn => btn.classList.remove('active'));
                    tabPanes.forEach(pane => pane.classList.remove('active'));

                    // Add active class to current button and target pane
                    this.classList.add('active');
                    document.getElementById(targetTab).classList.add('active');
                });
            });

            // Initialize DataTables
            $('.table-modern').DataTable({
                responsive: true,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                pageLength: 25,
                order: [],
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search records...",
                    paginate: {
                        next: '<i class="material-icons-round">chevron_right</i>',
                        previous: '<i class="material-icons-round">chevron_left</i>'
                    }
                }
            });

            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn-modern mr-1');
        });


        // Legacy tab function for compatibility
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
@endsection
