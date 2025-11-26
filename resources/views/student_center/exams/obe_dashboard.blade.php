@extends('layout.main')
@section('title', 'Student OBE Dashboard')

@section('main')
    @php
        // Database queries with fetchLowercaseResults
        if (isset($student_id)) {
            $student_info = DB::table('students_enrollment_report')->where('student_id', $student_id)->first();
            $student_info = fetchLowercaseResults($student_info);

            // Additional OBE related queries
            if (isset($student_id)) {
                $student_picture = DB::table('students_pictures')->where('student_id', $student_id)->first();
                $student_picture = fetchLowercaseResults($student_picture);
            }
        }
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

        /* Tab Styles */
        .tab-modern {
            background: white;
            border-radius: 16px;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            margin-bottom: 30px;
        }

        .tab-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
            padding: 0;
        }

        .tab-buttons {
            display: flex;
            gap: 0;
        }

        .tab-button {
            background: transparent;
            border: none;
            color: rgba(255, 255, 255, 0.8);
            padding: 20px 30px;
            font-weight: 500;
            transition: all 0.3s ease;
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
            width: auto;
            height: 3px;
            background: white;
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }

        .tab-button:hover {
            color: white;
            background: rgba(255, 255, 255, 0.1);
        }

        .tab-button.active {
            color: white;
            background: rgba(255, 255, 255, 0.15);
        }

        .tab-button.active::before {
            width: 100%;
        }

        .tab-content {
            padding: 0;
        }

        .tab-pane {
            display: none;
            padding: 30px;
            animation: fadeInUp 0.5s ease-out;
        }

        .tab-pane.active {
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
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.8rem;
            text-decoration: none;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 6px;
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

        /* Button Styles */

        .btn-circle-modern {
    border-radius: 50%;
    width: 130px;
    height: 50px;
    padding: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
    color: white;
    border: none;
    transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            box-shadow: 0 4px 15px rgba(67, 97, 238, 0.3);
}

        .btn-circle-modern:hover {
            transform: scale(1.1) rotate(5deg);
            box-shadow: 0 6px 20px rgba(67, 97, 238, 0.4);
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

        /* Section Headers */
        .section-header {
            background: linear-gradient(135deg, #2b2b2b 0%, #404040 100%);
            color: white;
            padding: 15px 20px;
            font-weight: 600;
            border-radius: 8px;
            margin: 20px 0;
        }

        /* Progress Bars */
        .progress-modern {
            height: 8px;
            background: #e9ecef;
            border-radius: 10px;
            overflow: hidden;
            margin: 10px 0;
        }

        .progress-bar-modern {
            height: 100%;
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
            border-radius: 10px;
            transition: width 0.6s ease;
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

            .tab-buttons {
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

            .tab-pane {
                padding: 20px;
            }
        }

        /* Modern Modal Styles */
        .modal-header-modern {
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
            color: white;
            padding: 25px 30px;
            position: relative;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: none;
        }

        .modal-header-content {
            display: flex;
            align-items: flex-start;
            gap: 15px;
            flex: 1;
        }

        .modal-header-icon {
            width: 50px;
            height: 50px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: 5px;
        }

        .modal-header-icon i {
            font-size: 24px;
            color: white;
        }

        .modal-title-modern {
            font-size: 1.4rem;
            font-weight: 600;
            margin: 0 0 5px 0;
            color: white;
        }

        .modal-subtitle {
            font-size: 0.9rem;
            opacity: 0.9;
            margin: 0;
            color: rgba(255, 255, 255, 0.9);
        }

        .close-modern {
            background: rgba(255, 255, 255, 0.2);
            border: none;
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
            margin-top: 5px;
        }

        .close-modern:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: rotate(90deg);
        }

        .modal-body-modern {
            padding: 0;
            max-height: 70vh;
            overflow-y: auto;
        }

        /* PLO Section Styles */
        .plo-section-modern {
            margin-bottom: 30px;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: var(--shadow-sm);
        }

        .plo-header-modern {
            background: linear-gradient(135deg, #2b2b2b 0%, #404040 100%);
            color: white;
            padding: 20px 25px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .plo-title {
            font-size: 1rem;
            font-weight: 600;
            margin: 0;
            color: white;
        }

        .plo-header-modern i {
            font-size: 20px;
            color: var(--success);
        }

        /* Detailed Table Styles */
        .table-detailed {
            margin: 0;
            border-radius: 0;
        }

        .table-detailed th {
            background: linear-gradient(135deg, var(--primary-light) 0%, var(--primary) 100%);
            padding: 15px 12px;
            font-size: 0.8rem;
            font-weight: 600;
            text-align: left;
        }

        .table-detailed td {
            padding: 12px;
            vertical-align: middle;
        }

        /* Badge Styles */
        .exam-badge {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
            padding: 6px 12px;
            border-radius: 15px;
            font-size: 0.75rem;
            font-weight: 500;
            display: inline-block;
        }

        .clo-badge {
            background: linear-gradient(135deg, var(--success) 0%, #00a8cc 100%);
            color: white;
            padding: 6px 12px;
            border-radius: 15px;
            font-size: 0.75rem;
            font-weight: 500;
            display: inline-block;
        }

        .bloom-badge {
            padding: 6px 12px;
            border-radius: 15px;
            font-size: 0.75rem;
            font-weight: 500;
            display: inline-block;
            color: white;
        }

        .bloom-remember {
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a52 100%);
        }

        .bloom-understand {
            background: linear-gradient(135deg, #4ecdc4 0%, #44a08d 100%);
        }

        .bloom-apply {
            background: linear-gradient(135deg, #45b7d1 0%, #96c93d 100%);
        }

        .bloom-analyze {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }

        .bloom-evaluate {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }

        .bloom-create {
            background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
            color: #333;
        }

        /* Progress Bar Styles */
        .progress-container {
            background: #f0f2ff;
            border-radius: 10px;
            height: 20px;
            position: relative;
            overflow: hidden;
        }

        .progress-container-large {
            background: var(--gray);
            border-radius: 15px;
            height: 30px;
            position: relative;
            overflow: hidden;
        }

        .progress-high {
            background: linear-gradient(135deg, #4cc9f0 0%, #00a8cc 100%);
        }

        .progress-medium {
            background: linear-gradient(135deg, #f8961e 0%, #f9c74f 100%);
        }

        .progress-low {
            background: linear-gradient(135deg, #ef233c 0%, #c53030 100%);
        }

        .progress-total {
            background: linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%);
        }

        .progress-overall {
            background: linear-gradient(135deg, #f72585 0%, #b5179e 100%);
        }

        .progress-text {
            position: absolute;
            right: 8px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 0.7rem;
            font-weight: 600;
            color: white;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.3);
        }

        .progress-text-large {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 0.9rem;
            font-weight: 600;
            color: white;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.3);
        }

        /* Section Total Row */
        .section-total-row {
            background: linear-gradient(135deg, #f8f9ff 0%, #e9ecef 100%);
            font-weight: 600;
        }

        .section-total-row td {
            border-top: 2px solid var(--primary);
        }

        /* Overall Summary */
        .overall-summary-modern {
            background: white;
            border-radius: 12px;
            padding: 25px;
            margin: 20px;
            box-shadow: var(--shadow-sm);
            border-left: 4px solid var(--accent);
        }

        .summary-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }

        .summary-header i {
            font-size: 24px;
            color: var(--accent);
        }

        .summary-header h6 {
            font-size: 1.1rem;
            font-weight: 600;
            margin: 0;
            color: var(--dark);
        }

        .summary-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }

        .stat-item {
            text-align: center;
            padding: 20px;
            background: linear-gradient(135deg, #f8f9ff 0%, #e9ecef 100%);
            border-radius: 10px;
            transition: var(--transition);
        }

        .stat-item:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-md);
        }

        .stat-value {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 5px;
        }

        .stat-label {
            font-size: 0.85rem;
            color: var(--gray);
            font-weight: 500;
        }

        .overall-progress {
            margin-top: 20px;
        }

        /* Activity Row Hover Effects */
        .activity-row {
            transition: var(--transition);
        }

        .activity-row:hover {
            background: #f8f9ff;
            transform: translateX(5px);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .modal-header-modern {
                padding: 20px;
                flex-direction: column;
                gap: 15px;
            }

            .modal-header-content {
                flex-direction: column;
                text-align: center;
            }

            .summary-stats {
                grid-template-columns: 1fr;
            }

            .table-detailed {
                font-size: 0.75rem;
            }

            .table-detailed th,
            .table-detailed td {
                padding: 8px 6px;
            }
        }

        @media (max-width: 576px) {
            .plo-header-modern {
                padding: 15px 20px;
            }

            .overall-summary-modern {
                margin: 10px;
                padding: 20px;
            }

            .stat-value {
                font-size: 1.4rem;
            }
        }
    </style>

    <div class="container-fluid py-4">
        <!-- Modern Header Section -->
        <div class="modern-header" data-aos="fade-down">
            <div class="header-content">
                <div class="page-title-section">
                    <h4>Student OBE Dashboard</h4>
                    <p class="page-subtitle">Monitor and analyze Outcome-Based Education progress and achievements</p>
                </div>
                <div class="breadcrumb-section">
                    <nav class="modern-breadcrumb">
                        <a href="{{ route('dashboard') }}" class="breadcrumb-item">
                            <i class="material-icons-round">home</i>
                            <span>Home</span>
                        </a>
                        <span class="breadcrumb-separator">/</span>
                        <span class="breadcrumb-item active">OBE Dashboard</span>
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
                        <p class="card-subtitle-modern">Find student by ID to view OBE dashboard</p>
                    </div>
                </div>
            </div>

            <div class="card-body-modern">
                <form action="{{ route('obe-dashboard-list') }}" method="GET" enctype="multipart/form-data">
                    @csrf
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

        <!-- OBE Dashboard Content -->
        @if (isset($show_all_view) && $show_all_view == true)
            <div class="profiledata" data-aos="fade-up">
                <div class="tab-modern">
                    <div class="tab-header">
                        <div class="tab-buttons">
                            <button class="tab-button active" data-tab="plo-summary">
                                <i class="material-icons-round">assessment</i>
                                PLO Attainment Summary
                            </button>
                            <button class="tab-button" data-tab="plo-semester">
                                <i class="material-icons-round">calendar_today</i>
                                PLO Attainment Semester Wise
                            </button>
                            <button class="tab-button" data-tab="plo-subject">
                                <i class="material-icons-round">subject</i>
                                PLO Attainment Subject Wise
                            </button>
                        </div>
                    </div>

                    <div class="tab-content">
                        <!-- PLO Summary Tab -->
                        <div class="tab-pane active" id="plo-summary">
                            <div class="card" style="border: none; box-shadow: none;">
                                <div class="card-body-modern" style="padding: 0;">
                                    <h4 class="card-title-modern" style="margin-bottom: 25px;">
                                        <i class="material-icons-round">summarize</i>
                                        Program Learning Outcomes (PLO) Attainment Summary
                                    </h4>

                                    @if ($summary != null)
                                        <div class="table-responsive">
                                            <table class="table-modern">
                                                <thead>
                                                    <tr>
                                                        <th>Program Learning Outcome (PLO)</th>
                                                        <th>Attainment Percentage</th>
                                                        <th>Progress</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($summary as $val)
                                                        <tr>
                                                            <td style="font-weight: 600; color: var(--primary);">
                                                                {{ $val->plo_outcomes }}
                                                            </td>
                                                            <td style="font-weight: 700; color: var(--success);">
                                                                {{ $val->plo_per }}%
                                                            </td>
                                                            <td style="width: 200px;">
                                                                <div class="progress-modern">
                                                                    <div class="progress-bar-modern"
                                                                        style="width: {{ $val->plo_per }}%;"></div>
                                                                </div>
                                                                <small
                                                                    style="color: var(--gray); text-align: center; display: block;">
                                                                    {{ $val->plo_per }}% Achieved
                                                                </small>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @else
                                        <div class="text-center py-5">
                                            <i class="material-icons-round"
                                                style="font-size: 64px; color: var(--gray); margin-bottom: 20px;">assessment</i>
                                            <h4 style="color: var(--gray); margin-bottom: 10px;">No PLO Data Available</h4>
                                            <p style="color: var(--gray);">No previous registered courses found against
                                                your account</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- PLO Semester Wise Tab -->
                        <div class="tab-pane" id="plo-semester">
                            <div class="card" style="border: none; box-shadow: none;">
                                <div class="card-body-modern" style="padding: 0;">
                                    <h4 class="card-title-modern" style="margin-bottom: 25px;">
                                        <i class="material-icons-round">calendar_view_month</i>
                                        PLO Attainment - Semester Wise Analysis
                                    </h4>

                                    @if ($plo_attainment_sem_wise != null)
                                        <div class="table-responsive">
                                            @foreach ($offer as $offers)
                                                <div class="section-header">
                                                    <i class="material-icons-round"
                                                        style="vertical-align: middle; margin-right: 8px;">school</i>
                                                    {{ $offers->offer_type }}
                                                </div>
                                                <table class="table-modern" style="margin-bottom: 30px;">
                                                    <thead>
                                                        <tr>
                                                            <th>Program Learning Outcome (PLO)</th>
                                                            <th>Attainment Percentage</th>
                                                            <th>Progress</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($plo_attainment_sem_wise as $val)
                                                            @if ($offers->offer_type == $val->offer_type)
                                                                <tr>
                                                                    <td style="font-weight: 600; color: var(--primary);">
                                                                        {{ $val->plo_outcomes }}
                                                                    </td>
                                                                    <td style="font-weight: 700; color: var(--success);">
                                                                        {{ $val->plo_per }}%
                                                                    </td>
                                                                    <td style="width: 200px;">
                                                                        <div class="progress-modern">
                                                                            <div class="progress-bar-modern"
                                                                                style="width: {{ $val->plo_per }}%;">
                                                                            </div>
                                                                        </div>
                                                                        <small
                                                                            style="color: var(--gray); text-align: center; display: block;">
                                                                            {{ $val->plo_per }}% Achieved
                                                                        </small>
                                                                    </td>
                                                                </tr>
                                                            @endif
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            @endforeach
                                        </div>
                                    @else
                                        <div class="text-center py-5">
                                            <i class="material-icons-round"
                                                style="font-size: 64px; color: var(--gray); margin-bottom: 20px;">calendar_today</i>
                                            <h4 style="color: var(--gray); margin-bottom: 10px;">No Semester Data Available
                                            </h4>
                                            <p style="color: var(--gray);">No previous registered courses found against
                                                your account</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- PLO Subject Wise Tab -->
                        <div class="tab-pane" id="plo-subject">
                            <div class="card" style="border: none; box-shadow: none;">
                                <div class="card-body-modern" style="padding: 0;">
                                    <h4 class="card-title-modern" style="margin-bottom: 25px;">
                                        <i class="material-icons-round">menu_book</i>
                                        PLO Attainment - Subject Wise Analysis
                                    </h4>

                                    @if ($subject_wise != null)
                                        <div class="table-responsive">
                                            @foreach ($offer as $offers)
                                                <div class="section-header">
                                                    <i class="material-icons-round"
                                                        style="vertical-align: middle; margin-right: 8px;">class</i>
                                                    {{ $offers->offer_type }}
                                                </div>
                                                <table class="table-modern" style="margin-bottom: 30px;">
                                                    <thead>
                                                        <tr>
                                                            <th>Course Title</th>
                                                            <th>Details</th>
                                                            <th>PLO-1</th>
                                                            <th>PLO-2</th>
                                                            <th>PLO-3</th>
                                                            <th>PLO-4</th>
                                                            <th>PLO-5</th>
                                                            <th>PLO-6</th>
                                                            <th>PLO-7</th>
                                                            <th>PLO-8</th>
                                                            <th>PLO-9</th>
                                                            <th>PLO-10</th>
                                                            <th>PLO-11</th>
                                                            <th>PLO-12</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($subject_wise as $val)
                                                            @if ($offers->offer_type == $val->offer_type)
                                                                <tr>
                                                                    <td style="font-weight: 600; color: var(--dark);">
                                                                        {{ $val->course_title }}
                                                                    </td>
                                                                    <td>
                                                                        <form
                                                                            action="{{ url('studentcenter/studentexam/obe-activity-wise') }}"
                                                                            method="get">
                                                                            <button type="submit" name="offer_no"
                                                                                value="{{ $val->offer_no }}"
                                                                                class="btn-circle-modern"
                                                                                title="View CLO & PLO Details">
                                                                                <i class="material-icons-round">visibility</i>  {{ substr($val->offer_no, -3) }}
                                                                            </button>
                                                                            <input type="hidden" name="student_id"
                                                                                value="{{ $student_id }}">
                                                                        </form>
                                                                    </td>
                                     
                                                                    <td
                                                                        style="text-align: center; font-weight: {{ $val->plo1 > 0 ? '700' : '400' }}; color: {{ $val->plo1 > 0 ? 'var(--success)' : 'var(--gray)' }};">
                                                                        {{ $val->plo1 }}
                                                                    </td>
                                                                    <td
                                                                        style="text-align: center; font-weight: {{ $val->plo2 > 0 ? '700' : '400' }}; color: {{ $val->plo2 > 0 ? 'var(--success)' : 'var(--gray)' }};">
                                                                        {{ $val->plo2 }}
                                                                    </td>
                                                                    <td
                                                                        style="text-align: center; font-weight: {{ $val->plo3 > 0 ? '700' : '400' }}; color: {{ $val->plo3 > 0 ? 'var(--success)' : 'var(--gray)' }};">
                                                                        {{ $val->plo3 }}
                                                                    </td>
                                                                    <td
                                                                        style="text-align: center; font-weight: {{ $val->plo4 > 0 ? '700' : '400' }}; color: {{ $val->plo4 > 0 ? 'var(--success)' : 'var(--gray)' }};">
                                                                        {{ $val->plo4 }}
                                                                    </td>
                                                                    <td
                                                                        style="text-align: center; font-weight: {{ $val->plo5 > 0 ? '700' : '400' }}; color: {{ $val->plo5 > 0 ? 'var(--success)' : 'var(--gray)' }};">
                                                                        {{ $val->plo5 }}
                                                                    </td>
                                                                    <td
                                                                        style="text-align: center; font-weight: {{ $val->plo6 > 0 ? '700' : '400' }}; color: {{ $val->plo6 > 0 ? 'var(--success)' : 'var(--gray)' }};">
                                                                        {{ $val->plo6 }}
                                                                    </td>
                                                                    <td
                                                                        style="text-align: center; font-weight: {{ $val->plo7 > 0 ? '700' : '400' }}; color: {{ $val->plo7 > 0 ? 'var(--success)' : 'var(--gray)' }};">
                                                                        {{ $val->plo7 }}
                                                                    </td>
                                                                    <td
                                                                        style="text-align: center; font-weight: {{ $val->plo8 > 0 ? '700' : '400' }}; color: {{ $val->plo8 > 0 ? 'var(--success)' : 'var(--gray)' }};">
                                                                        {{ $val->plo8 }}
                                                                    </td>
                                                                    <td
                                                                        style="text-align: center; font-weight: {{ $val->plo9 > 0 ? '700' : '400' }}; color: {{ $val->plo9 > 0 ? 'var(--success)' : 'var(--gray)' }};">
                                                                        {{ $val->plo9 }}
                                                                    </td>
                                                                    <td
                                                                        style="text-align: center; font-weight: {{ $val->plo10 > 0 ? '700' : '400' }}; color: {{ $val->plo10 > 0 ? 'var(--success)' : 'var(--gray)' }};">
                                                                        {{ $val->plo10 }}
                                                                    </td>
                                                                    <td
                                                                        style="text-align: center; font-weight: {{ $val->plo11 > 0 ? '700' : '400' }}; color: {{ $val->plo11 > 0 ? 'var(--success)' : 'var(--gray)' }};">
                                                                        {{ $val->plo11 }}
                                                                    </td>
                                                                    <td
                                                                        style="text-align: center; font-weight: {{ $val->plo12 > 0 ? '700' : '400' }}; color: {{ $val->plo12 > 0 ? 'var(--success)' : 'var(--gray)' }};">
                                                                        {{ $val->plo12 }}
                                                                    </td>
                                                                </tr>
                                                            @endif
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            @endforeach
                                        </div>
                                    @else
                                        <div class="text-center py-5">
                                            <i class="material-icons-round"
                                                style="font-size: 64px; color: var(--gray); margin-bottom: 20px;">menu_book</i>
                                            <h4 style="color: var(--gray); margin-bottom: 10px;">No Subject Data Available
                                            </h4>
                                            <p style="color: var(--gray);">No previous registered courses found against
                                                your account</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- Modal for CLO & PLO Details -->
    <div class="modal fade" id="AttendancedetailModal" tabindex="-1" role="dialog"
        aria-labelledby="obeDetailModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content" style="border-radius: 16px; overflow: hidden;">
                <div class="modal-header"
                    style="background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%); color: white;">
                    <h5 class="modal-title">
                        <i class="material-icons-round">analytics</i>
                        CLO & PLO Attainment - Activity Wise Details
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"
                        style="color: white;">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12">
                            <div class="table-responsive">
                                <table class="table-modern attendance_detail_body">
                                    <!-- AJAX content will be loaded here -->
                                </table>
                            </div>
                        </div>
                    </div>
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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <!-- Additional Scripts -->
    <script src="{{ asset('/public/assets/node_modules/popper/popper.min.js') }}"></script>
    <script src="{{ asset('/public/assets/node_modules/bootstrap/dist/js/bootstrap.min.js') }}"></script>

    <script>
        // Initialize AOS
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true
        });



        // Tab functionality
        document.addEventListener('DOMContentLoaded', function() {
            const tabButtons = document.querySelectorAll('.tab-button');
            const tabPanes = document.querySelectorAll('.tab-pane');

            tabButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const targetTab = this.getAttribute('data-tab');

                    // Remove active class from all buttons and panes
                    tabButtons.forEach(btn => btn.classList.remove('active'));
                    tabPanes.forEach(pane => pane.classList.remove('active'));

                    // Add active class to clicked button and target pane
                    this.classList.add('active');
                    document.getElementById(targetTab).classList.add('active');
                });
            });
        });

        // AJAX for OBE details modal
        $(document).ready(function() {

            $('.table-modern').each(function() {
                if ($(this).css('width') === '0px') {
                    $(this).css('width', ''); // Remove the inline width
                }
            });

            // Optional: If tables are added dynamically, check every second
            setInterval(function() {
                $('.table-modern').each(function() {
                    if ($(this).css('width') === '0px') {
                        $(this).css('width', '');
                    }
                });
            }, 1000);


            $('.btn-circle-modern').click(function(e) {
                e.preventDefault();

                var offer_no = $(this).val();
                var student_id = $('#search_student').val();
                var course_title = $(this).closest('tr').find('td:first').text();

                // Show loading state
                var $button = $(this);
                var originalHtml = $button.html();
                $button.html('<i class="material-icons-round">hourglass_empty</i>');
                $button.prop('disabled', true);

                $.ajax({
                    url: "{{ route('studentcenter-studentexam-obe-detail') }}",
                    type: "GET",
                    data: {
                        offer_no: offer_no,
                        student_id: student_id
                    },
                    success: function(data) {
                        $('.attendance_detail_body').empty().append(data.obe_detail_list);
                        $('#AttendancedetailModal').modal('show');

                        // Reinitialize AOS for new content
                        AOS.refresh();
                    },
                    error: function(xhr) {
                        console.error('Error fetching OBE details:', xhr);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Failed to load OBE details. Please try again.',
                            confirmButtonColor: '#4361ee'
                        });
                    },
                    complete: function() {
                        // Restore button state
                        $button.html(originalHtml);
                        $button.prop('disabled', false);
                    }
                });
            });

            // Enhanced modal show event
            $('#AttendancedetailModal').on('shown.bs.modal', function() {
                // Add smooth scrolling to modal content
                $('.modal-body-modern').scrollTop(0);

                // Add animation to progress bars
                $('.progress-bar-modern').each(function() {
                    var width = $(this).css('width');
                    $(this).css('width', '0');
                    setTimeout(() => {
                        $(this).css('width', width);
                    }, 300);
                });
            });
        });

        // DataTable initialization for better table experience
        $(document).ready(function() {
            $('.table-modern').DataTable({
                responsive: false,
                pageLength: 25,
                order: [],
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search records...",
                    paginate: {
                        next: '<i class="material-icons-round">chevron_right</i>',
                        previous: '<i class="material-icons-round">chevron_left</i>'
                    }
                },
                dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>' +
                    '<"row"<"col-sm-12"tr>>' +
                    '<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>'
            });
        });
    </script>
@endsection
