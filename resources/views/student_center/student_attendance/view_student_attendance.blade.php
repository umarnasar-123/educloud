@extends('layout.main')
@section('title', 'View Student Attendance')

@section('main')
    @php
        // Database queries with fetchLowercaseResults
        if (isset($student_id)) {
            $student_info = DB::table('students_enrollment_report')->where('student_id', $student_id)->first();
            $student_info = fetchLowercaseResults($student_info);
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

        .attendance_show_std tr td:first-child {
            font-size: 0;
        }

        .attendance_show_std tr:nth-child(2) td:first-child {
            display: block;
            font-size: 15px !important;
        }

        .attendance_show_std tr:nth-child(1) td {
            font-size: 15px !important;
        }

        b {
            font-weight: 700;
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
            padding: 10px 20px;
            border-radius: 25px;
            font-weight: 600;
            font-size: 0.85rem;
            text-decoration: none;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin: 5px;
        }

        .badge-info-modern {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(67, 97, 238, 0.3);
        }

        .badge-warning-modern {
            background: linear-gradient(135deg, var(--warning) 0%, #f9c74f 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(248, 150, 30, 0.3);
        }

        .badge-danger-modern {
            background: linear-gradient(135deg, var(--danger) 0%, #c53030 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(239, 35, 60, 0.3);
        }

        .badge-modern:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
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

        /* Attendance Percentage Button */
        .attendance-percentage-btn {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.85rem;
            transition: all 0.3s ease;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .attendance-percentage-btn:hover {
            background: linear-gradient(135deg, var(--secondary) 0%, var(--primary) 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(67, 97, 238, 0.3);
        }

        /* Print Link */
        .print-link {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 6px;
            background: rgba(67, 97, 238, 0.1);
        }

        .print-link:hover {
            color: var(--secondary);
            background: rgba(67, 97, 238, 0.2);
            transform: translateY(-1px);
            text-decoration: none;
        }

        /* Modal Styles */
        .modal-modern .modal-content {
            border-radius: 16px;
            border: none;
            box-shadow: var(--shadow-xl);
        }

        .modal-modern .modal-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
            color: white;
            border-radius: 16px 16px 0 0;
            border-bottom: none;
            padding: 20px 25px;
        }

        .modal-modern .modal-title {
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .modal-modern .close {
            color: white;
            opacity: 0.9;
            text-shadow: none;
        }

        .modal-modern .close:hover {
            opacity: 1;
            color: white;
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

        /* Responsive Design */
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .modern-breadcrumb {
                flex-wrap: wrap;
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

            .badge-modern {
                padding: 8px 16px;
                font-size: 0.8rem;
            }
        }
    </style>

    <div class="container-fluid py-4">
        <!-- Modern Header Section -->
        <div class="modern-header" data-aos="fade-down">
            <div class="header-content">
                <div class="page-title-section">
                    <h4>View Student Attendance</h4>
                    <p class="page-subtitle">Track and monitor student attendance records with detailed analytics</p>
                </div>
                <div class="breadcrumb-section">
                    <nav class="modern-breadcrumb">
                        <a href="{{ route('dashboard') }}" class="breadcrumb-item">
                            <i class="material-icons-round">home</i>
                            <span>Home</span>
                        </a>
                        <span class="breadcrumb-separator">/</span>
                        <span class="breadcrumb-item active">View Attendance</span>
                    </nav>
                </div>
            </div>
        </div>

        <!-- Alert Messages -->
        <div class="row">
            <div class="col-12">
                @if (session()->has('success'))
                    <div class="alert-success-modern" data-aos="fade-down">
                        <i class="material-icons-round">check_circle</i>
                        {{ session()->get('success') }}
                    </div>
                @endif

                @if (session()->has('errors'))
                    <div class="alert-danger-modern" data-aos="fade-down">
                        <i class="material-icons-round">error</i>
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
                        <p class="card-subtitle-modern">Find student by ID to view attendance records</p>
                    </div>
                </div>
            </div>

            <div class="card-body-modern">
                <div class="info-section" style="margin-bottom: 25px;">
                    <p style="color: var(--accent); font-weight: 500; line-height: 1.6;">
                        <i class="material-icons-round" style="vertical-align: middle; font-size: 18px;">info</i>
                        This page is used to view and print student attendance. Click on the selected course attendance percentage to view Present or Absent detail day wise.
                    </p>
                </div>

                <form action="{{ url('studentcenter/studentattendance/list') }}" method="get">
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
                        <div class="col-md-3" style="margin-bottom: 20px;">
                            <button type="submit" name="submitbtn" value="submitbtn" class="btn-modern">
                                <i class="material-icons-round">search</i>
                                Search Student
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- No Record Error Message -->
        @if (isset($show_all_view))
            @if ($show_all_view == false && $search_message == false)
                <div class="nostdrecord" data-aos="fade-up">
                    <i class="material-icons-round">person_off</i>
                    Student Not Found
                </div>
            @endif
        @endif

        <!-- Attendance Records Section -->
        @if ($offer_type != null)
            <div class="card" style="border-radius: 16px; box-shadow: var(--shadow-lg); border: none; overflow: hidden;" data-aos="fade-up">
                <div class="card-header-modern">
                    <div class="card-header-content">
                        <div class="card-header-icon">
                            <i class="material-icons-round">calendar_today</i>
                        </div>
                        <div>
                            <h3 class="card-title-modern">Student Attendance Records</h3>
                            <p class="card-subtitle-modern">Complete attendance overview with semester-wise breakdown</p>
                        </div>
                    </div>
                </div>

                <div class="card-body-modern">
                    <div class="table-responsive">
                        <table class="table-modern attendance_show_std">
                            <?php
                            $all_tot_marks = 0;
                            $all_cr = 0;
                            ?>

                            @foreach ($offer_type as $val)
                                <thead>
                                    <tr>
                                        <th>Print</th>
                                        <th>Offer No</th>
                                        <th>Course Title</th>
                                        <th>Credit Hrs</th>
                                        <th>Teacher</th>
                                        <th>Attendance %</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <?php
                                    $count = 0;
                                    ?>
                                    <tr class="semester-header">
                                        @php
                                            $offer_type_get = DB::select(
                                                "select offer_type from course_offering where offer_id='" .
                                                    $val->base_offer_id .
                                                    "'",
                                            );
                                            $offer_type_get = fetchLowercaseResults($offer_type_get);
                                        @endphp
                                        <td colspan="6" style="padding: 20px;">
                                            <div style="display: flex; gap: 15px; flex-wrap: wrap; align-items: center;">
                                                <a class="badge-modern badge-info-modern">
                                                    <i class="material-icons-round" style="font-size: 16px;">local_offer</i>
                                                    <b>{{ $offer_type_get[0]->offer_type }}</b>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php $count++; ?>

                                    <?php
                                    $tot_marks = 0;
                                    $cr = 0;
                                    ?>

                                    @foreach ($attendance_list as $class_schedules)
                                        @if ($class_schedules->offer_type == $offer_type_get[0]->offer_type)
                                            <tr>
                                                <td>
                                                    <a href="{{ url('/studentcenter/attendance/view/pdf') . '/' . encrypt($student_id) . '/' . encrypt($class_schedules->base_offer_id) }}"
                                                        target="_blank" class="print-link">
                                                        <i class="material-icons-round" style="font-size: 16px;">print</i>
                                                        Print
                                                    </a>
                                                </td>
                                                <td style="font-weight: 600;">{{ $class_schedules->offer_no }}</td>
                                                <td>{{ $class_schedules->course_title }}</td>
                                                <?php
                                                $cr += $class_schedules->credit_hrs;
                                                $all_cr += $class_schedules->credit_hrs;
                                                ?>
                                                <td style="font-weight: 600;">{{ $class_schedules->credit_hrs }}</td>
                                                <td>{{ $class_schedules->lecturer }}</td>
                                                <td>
                                                    @if ($class_schedules->attend_percentage != null)
                                                        <button type="button"
                                                            class="attendance-percentage-btn attendance_detail_modal"
                                                            data-id="{{ $class_schedules->offer_no }}">
                                                            <i class="material-icons-round" style="font-size: 16px;">visibility</i>
                                                            {{ $class_schedules->attend_percentage }}%
                                                        </button>
                                                    @else
                                                        <span style="color: var(--gray); font-style: italic;">No data</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach
                                    <tr class="summary-row">
                                        <td colspan="3" style="font-weight: 700;">Semester Total</td>
                                        <td style="font-weight: 700;">{{ number_format($cr) }}</td>
                                        <td colspan="2"></td>
                                    </tr>
                            @endforeach
                            <tr class="total-row">
                                <td colspan="3" style="font-weight: 700;">GRAND TOTAL</td>
                                <td style="font-weight: 700;">{{ $all_cr }}</td>
                                <td colspan="2"></td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- Modern Modal -->
    <div class="modal fade modal-modern" id="AttendancedetailModal" tabindex="-1" role="dialog"
        aria-labelledby="AttendancedetailModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="AttendancedetailModalLabel">
                        <i class="material-icons-round">calendar_view_day</i>
                        Attendance Detail
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" style="max-height: 60vh; overflow-y: auto;">
                    <div class="table-responsive">
                        <table class="table-modern">
                            <thead>
                                <tr>
                                    <th>Entered By</th>
                                    <th>Date</th>
                                    <th>Day</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody class="attendance_detail_body">
                                <!-- Attendance details will be loaded here via AJAX -->
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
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
    <!-- External Script Libraries -->
    <script src="{{ asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/sweetalert2/dist/sweetalert2.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/dropify/dist/js/dropify.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/inputmask/dist/min/jquery.inputmask.bundle.min.js') }}"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <!-- Additional Scripts -->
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

    <script>
        // Initialize AOS
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true
        });

        // Attendance Detail Modal
        $(document).ready(function() {

            // Store original button text
            $('.attendance_detail_modal').each(function() {
                $(this).data('original-text', $(this).text());
            });

            $('.attendance_detail_modal').click(function(e) {
                e.preventDefault();

                var offer_no = $(this).attr('data-id');
                var student_id = $('#search_student').val();
                var button = $(this);

                // Loading state
                button.html('<i class="material-icons-round">hourglass_empty</i> Loading...')
                      .prop('disabled', true);

                $.ajax({
                    url: "{{ route('studentcenter-studentattendance-attendance-detail') }}",
                    type: "GET",
                    data: {
                        offer_no: offer_no,
                        student_id: student_id
                    },
                    success: function(data) {

                        $('.attendance_detail_body')
                            .empty()
                            .append(data.attendance_detail_append_row);

                        $('#AttendancedetailModal').modal('show');

                        // Restore button
                        button.html('<i class="material-icons-round">visibility</i> ' +
                            button.data('original-text'))
                            .prop('disabled', false);

                        // Modern Success Alert
                        Swal.fire({
                            icon: 'success',
                            title: 'Details Loaded!',
                            html: `
                                <div style="font-size:16px; margin-top:10px;">
                                    Attendance details loaded successfully.
                                </div>
                            `,
                            confirmButtonText: 'OK',
                            heightAuto: false
                        });
                    },
                    error: function(xhr) {

                        // Restore button
                        button.html('<i class="material-icons-round">visibility</i> ' +
                            button.data('original-text'))
                            .prop('disabled', false);

                        // FULL ERROR MESSAGE DISPLAY
                        let errorHtml = "";

                        if (xhr.responseJSON && xhr.responseJSON.errors) {
                            Object.values(xhr.responseJSON.errors).forEach(err => {
                                errorHtml += `<div>- ${err}</div>`;
                            });
                        } else {
                            errorHtml = xhr.responseJSON?.message ?? "Request failed. Please try again.";
                        }

                        // Modern Error Alert
                        Swal.fire({
                            icon: 'error',
                            title: 'Error Occurred!',
                            html: `
                                <div style="
                                    background:#ffe6e6;
                                    padding:12px;
                                    border-left:4px solid #d9534f;
                                    border-radius:4px;
                                    text-align:left;
                                    font-size:14px;
                                ">
                                    ${errorHtml}
                                </div>
                            `,
                            confirmButtonText: 'Close',
                            heightAuto: false
                        });
                    }
                });
            });

            // Initialize DataTable
            $('.table-modern').DataTable({
                responsive: true,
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

        });
    </script>
@endsection

