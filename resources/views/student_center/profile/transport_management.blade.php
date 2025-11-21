@extends('layout.main')
@section('title', 'Student Transport Management')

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

        /* Tab Navigation */
        .tab-modern {
            background: white;
            border-radius: 16px;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            margin-bottom: 30px;
            transition: var(--transition);
        }

        .tab-modern:hover {
            box-shadow: var(--shadow-xl);
            transform: translateY(-2px);
        }

        .tab-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 20px 25px;
            position: relative;
            overflow: hidden;
        }

        .tab-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.6s ease;
        }

        .tab-modern:hover .tab-header::before {
            left: 100%;
        }

        .tab-buttons {
            display: flex;
            background: #f8f9fa;
            border-bottom: 1px solid #e9ecef;
            overflow-x: auto;
        }

        .tab-button {
            background: transparent;
            border: none;
            padding: 15px 20px;
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--gray);
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
            position: relative;
            white-space: nowrap;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .tab-button:hover {
            color: var(--primary);
            background: rgba(67, 97, 238, 0.05);
            transform: translateY(-2px);
        }

        .tab-button.active {
            color: var(--primary);
            background: white;
            border-bottom: 3px solid var(--primary);
            font-weight: 600;
        }

        .tab-button.active::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
        }

        .tab-content {
            display: none;
            padding: 30px;
            animation: fadeInUp 0.6s ease-out;
        }

        .tab-content.active {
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

        /* Form Sections */
        .form-section {
            padding: 25px;
            animation: fadeInUp 0.6s ease-out;
        }

        .section-title {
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

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 60px;
            height: 2px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
            border-radius: 2px;
        }

        .section-title i {
            color: var(--primary);
            font-size: 1.5rem;
        }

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

        /* Error and Success Messages */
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
            position: relative;
            overflow: hidden;
        }

        .modal-modern .modal-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.6s ease;
        }

        .modal-modern:hover .modal-header::before {
            left: 100%;
        }

        .modal-modern .modal-title {
            font-weight: 600;
            font-size: 1.3rem;
        }

        .modal-modern .close {
            color: white;
            opacity: 0.8;
            transition: var(--transition);
        }

        .modal-modern .close:hover {
            opacity: 1;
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
            .form-grid {
                grid-template-columns: 1fr;
            }
            .tab-buttons {
                flex-direction: column;
            }
            .tab-button {
                justify-content: center;
            }
            .profile-content {
                flex-direction: column;
                text-align: center;
            }
            .header-content {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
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
            .student-name {
                font-size: 1.4rem;
            }
        }

        /* Badge Styles */
        .badge-modern {
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.75rem;
            text-transform: uppercase;
        }

        .badge-cyan {
            background: rgba(76, 201, 240, 0.15);
            color: var(--success);
            border: 1px solid rgba(76, 201, 240, 0.3);
        }

        /* Action Buttons */
        .action-buttons-modern {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
            margin-top: 20px;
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
    </style>

    <div class="container-fluid py-4">
        <!-- Modern Header Section -->
        <div class="modern-header" data-aos="fade-down">
            <div class="header-content">
                <div class="page-title-section">
                    <h4>Student Transport Management</h4>
                    <p class="page-subtitle">Enroll, activate, deactivate students in transport and manage transport packages</p>
                </div>
                <div class="breadcrumb-section">
                    <nav class="modern-breadcrumb">
                        <a href="{{ route('dashboard') }}" class="breadcrumb-item">
                            <i class="material-icons-round">home</i>
                            <span>Home</span>
                        </a>
                        <span class="breadcrumb-separator">/</span>
                        <span class="breadcrumb-item active">Student Transport Management</span>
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
                        <p class="card-subtitle-modern">Find student by ID to manage transport</p>
                    </div>
                </div>
            </div>

            <div class="card-body-modern">
                <form action="{{ route('student-transportmanagement') }}" method="GET">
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

        <!-- Main Transport Management Tabs -->
        @if (isset($show_all_view) && $show_all_view == true)
            <div class="tab-modern profiledata" data-aos="fade-up">
                <div class="tab-header">
                    <div class="card-header-content">
                        <div class="card-header-icon">
                            <i class="material-icons-round">directions_bus</i>
                        </div>
                        <div>
                            <h3 class="card-title-modern">Transport Management</h3>
                            <p class="card-subtitle-modern">Manage student transport enrollment and packages</p>
                        </div>
                    </div>
                </div>

                <div class="tab-buttons">
                    <button class="tab-button active" onclick="openTab(event, 'transport_general_info_tab')">
                        <i class="material-icons-round">pending_actions</i>
                        Pending Balances
                    </button>
                    <button class="tab-button" onclick="openTab(event, 'fee_ledger_tab')">
                        <i class="material-icons-round">receipt_long</i>
                        Transport Ledger
                    </button>
                    <button class="tab-button" onclick="openTab(event, 'fee_pkg_tab')">
                        <i class="material-icons-round">payments</i>
                        Transport Fee Package
                    </button>
                    <button class="tab-button" onclick="openTab(event, 'extra_fee_pkg_tab')">
                        <i class="material-icons-round">add_card</i>
                        Extra Transport Fee Package
                    </button>
                    <button class="tab-button" onclick="openTab(event, 'voucher_history_tab')">
                        <i class="material-icons-round">history</i>
                        Vouchers History
                    </button>
                </div>

                <!-- Transport General Info Tab -->
                <div id="transport_general_info_tab" class="tab-content active">
                    <h4 class="section-title">
                        <i class="material-icons-round">settings</i>
                        Transport Enrollment Settings
                    </h4>
                    <form action="{{ route('student-transportmanagement-store') }}" method="post" enctype="multipart/form-data">
                        @csrf
                        @if (isset($student_id))
                            <input type="hidden" name="student_id" value="{{ base64_encode($student_id) }}">
                        @endif

                        <div class="form-grid">
                            <div class="form-group-modern">
                                <label for="transport_project_id" class="form-label-modern">Transport Project</label>
                                @php
                                    $userprofile = session()->get('userinfo');
                                    $project_list = DB::select(
                                        "select project,project_id from projects order by project_id",
                                    );

$project_list = fetchLowercaseResults($project_list);

                                @endphp
                                <select name="transport_project_id" id="transport_project_id" class="form-control-modern">
                                    <option value="">Select</option>
                                    @forelse ($project_list as $item)
                                        <option value="{{ $item->project_id }}"
                                            @if (isset($data->transport_project_id) && $item->project_id == $data->transport_project_id) selected @endif>
                                            {{ $item->project }}
                                        </option>
                                    @empty
                                    @endforelse
                                </select>
                            </div>

                            <div class="form-group-modern">
                                <label for="transport_id" class="form-label-modern">Transport</label>
                                @php
                                    $transport_list = DB::select(
                                        'select transport_name,transport_id from transports order by transport_name',
                                    );

$transport_list = fetchLowercaseResults($transport_list);

                                @endphp
                                <select name="transport_id" id="transport_id" class="form-control-modern getroomnobyhostelid">
                                    <option value="">Select</option>
                                    @forelse ($transport_list as $item)
                                        <option value="{{ $item->transport_id }}"
                                            @if (isset($data->transport_id) && $item->transport_id == $data->transport_id) selected @endif>
                                            {{ $item->transport_name }}
                                        </option>
                                    @empty
                                    @endforelse
                                </select>
                            </div>

                            <div class="form-group-modern">
                                <label for="transport_station_id" class="form-label-modern">Transport Station</label>
                                @php
                                    if (isset($data->transport_id)) {
                                        $transport_station_list = DB::select("select transport_station,transport_station_id
                                            from transport_station
                                            order by transport_station");
                                    } else {
                                        $transport_station_list = [];
                                    }

$transport_station_list = fetchLowercaseResults($transport_station_list);

                                @endphp
                                <select name="transport_station_id" id="transport_station_id" class="form-control-modern roomnodatalist">
                                    <option value="">Select</option>
                                    @forelse ($transport_station_list as $item)
                                        <option value="{{ $item->transport_station_id }}"
                                            @if (isset($data->transport_station_id) && $item->transport_station_id == $data->transport_station_id) selected @endif>
                                            {{ $item->transport_station }}
                                        </option>
                                    @empty
                                    @endforelse
                                </select>
                            </div>

                            <div class="form-group-modern">
                                <label for="transport_admission_date" class="form-label-modern">Transport Admission Date</label>
                                <input type="date" class="form-control-modern" id="transport_admission_date"
                                    name="transport_admission_date"
                                    value="{{ isset($data->transport_admission_date) ? date('Y-m-d', strtotime($data->transport_admission_date)) : '' }}">
                            </div>

                            <div class="form-group-modern">
                                <label for="transport_dropped_date" class="form-label-modern">Transport Dropped Date</label>
                                <input type="date" class="form-control-modern" id="transport_dropped_date"
                                    name="transport_dropped_date"
                                    value="{{ isset($data->transport_dropped_date) ? date('Y-m-d', strtotime($data->transport_dropped_date)) : '' }}">
                            </div>

                            <div class="form-group-modern">
                                <label for="transport_status" class="form-label-modern">Status</label>
                                <select name="transport_status" id="transport_status" class="form-control-modern">
                                    <option value="">Select</option>
                                    <option value="Active"
                                        @if (isset($data->transport_status) && $data->transport_status == 'Active') selected @endif>
                                        Active
                                    </option>
                                    <option value="Left"
                                        @if (isset($data->transport_status) && $data->transport_status == 'Left') selected @endif>
                                        Left
                                    </option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group-modern">
                            <label for="transport_dropped_reason" class="form-label-modern">Transport Dropped Reason</label>
                            <input type="text" class="form-control-modern" id="transport_dropped_reason"
                                name="transport_dropped_reason"
                                value="{{ isset($data->transport_dropped_reason) ? $data->transport_dropped_reason : '' }}">
                        </div>

                        <div class="action-buttons-modern">
                            <button type="submit" class="btn-modern">
                                <i class="material-icons-round">save</i>
                                Apply Changes
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Transport Ledger Tab -->
                <div id="fee_ledger_tab" class="tab-content">
                    <h4 class="section-title">
                        <i class="material-icons-round">receipt_long</i>
                        Transport Ledger
                    </h4>
                    <div class="table-responsive">
                        <table class="table-modern">
                            <thead>
                                <tr>
                                    <th>Trans Date</th>
                                    <th>Trans ID</th>
                                    <th>Narration</th>
                                    <th>Account</th>
                                    <th style="text-align: end">Dr</th>
                                    <th style="text-align: end">Cr</th>
                                    <th style="text-align: end">Balance</th>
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
                                    <tr class="academic-row">
                                        <td>{{ date('d-M-y', strtotime($item->transaction_date)) }}</td>
                                        <td>{{ $item->transaction_id }}</td>
                                        <td>{{ $item->narration }}</td>
                                        <td>{{ $item->account }}</td>
                                        <td style="text-align: end">{{ number_format($item->dr) }}</td>
                                        <td style="text-align: end">{{ number_format($item->cr) }}</td>
                                        <td style="text-align: end">{{ number_format($item->balance) }}</td>
                                        @php
                                            $dr_total += $item->dr;
                                            $cr_total += $item->cr;
                                        @endphp
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4">
                                            <i class="material-icons-round" style="font-size: 48px; color: var(--gray); opacity: 0.5;">receipt</i>
                                            <p style="color: var(--gray); margin: 10px 0 0 0;">No transport ledger records found</p>
                                        </td>
                                    </tr>
                                @endforelse

                                @if(count($fee_ledger_list) > 0)
                                    <tr style="background: rgba(76, 201, 240, 0.1); font-weight: 600;">
                                        <td colspan="4">Total:</td>
                                        <td style="text-align: end">{{ number_format($dr_total) }}</td>
                                        <td style="text-align: end">{{ number_format($cr_total) }}</td>
                                        <td></td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Transport Fee Package Tab -->
                <div id="fee_pkg_tab" class="tab-content">
                    <h4 class="section-title">
                        <i class="material-icons-round">payments</i>
                        Transport Fee Package
                    </h4>
                    <div class="table-responsive">
                        <table class="table-modern">
                            <thead>
                                <tr>
                                    <th>Month</th>
                                    <th>For Month</th>
                                    <th>Semester</th>
                                    <th>Account</th>
                                    <th style="text-align: end">Amount</th>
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

$show_semester_fee = fetchLowercaseResults($show_semester_fee);

                                    $amount_total = 0;
                                @endphp
                                @forelse ($show_semester_fee as $data)
                                    <tr class="academic-row">
                                        <td>{{ date('d-M-y', strtotime($data->month)) }}</td>
                                        <td>{{ date('d-M-y', strtotime($data->for_month)) }}</td>
                                        <td>{{ $data->semester }}</td>
                                        <td>{{ $data->account }}</td>
                                        <td style="text-align: end">{{ number_format($data->amount) }}</td>
                                        @php
                                            $amount_total += $data->amount;
                                        @endphp
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4">
                                            <i class="material-icons-round" style="font-size: 48px; color: var(--gray); opacity: 0.5;">payments</i>
                                            <p style="color: var(--gray); margin: 10px 0 0 0;">No transport fee package found</p>
                                        </td>
                                    </tr>
                                @endforelse

                                @if(count($show_semester_fee) > 0)
                                    <tr style="background: rgba(76, 201, 240, 0.1); font-weight: 600;">
                                        <td colspan="4">Total:</td>
                                        <td style="text-align: end">{{ number_format($amount_total) }}</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>

                    <div class="action-buttons-modern">
                        <button type="button" class="btn-modern" data-toggle="modal" data-target="#editpkgModal">
                            <i class="material-icons-round">edit</i>
                            Edit Package
                        </button>
                    </div>
                </div>

                <!-- Extra Transport Fee Package Tab -->
                <div id="extra_fee_pkg_tab" class="tab-content">
                    <h4 class="section-title">
                        <i class="material-icons-round">add_card</i>
                        Extra Transport Fee Package
                    </h4>
                    <div class="table-responsive">
                        <table class="table-modern">
                            <thead>
                                <tr>
                                    <th>Trans Date</th>
                                    <th>Semester</th>
                                    <th>Account</th>
                                    <th>Narration</th>
                                    <th>Entry By</th>
                                    <th style="text-align: end">Dr</th>
                                    <th style="text-align: end">Cr</th>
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
                                    } else {
                                        $pb = [];
                                    }
$pb = fetchLowercaseResults($pb);

                                @endphp

                                @forelse ($pb as $row)
                                    <tr class="academic-row">
                                        <td>{{ isset($row->transaction_date) ? date('d-M-y', strtotime($row->transaction_date)) : '' }}</td>
                                        <td>{{ isset($row->semester) ? $row->semester : '' }}</td>
                                        <td>{{ isset($row->account) ? $row->account : '' }}</td>
                                        <td>{{ isset($row->narration) ? $row->narration : '' }}</td>
                                        <td>{{ isset($row->entry_by) ? $row->entry_by : '' }}</td>
                                        <td style="text-align: end">{{ isset($row->dr) ? $row->dr : '' }}</td>
                                        <td style="text-align: end">{{ isset($row->cr) ? $row->cr : '' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4">
                                            <i class="material-icons-round" style="font-size: 48px; color: var(--gray); opacity: 0.5;">add_card</i>
                                            <p style="color: var(--gray); margin: 10px 0 0 0;">No extra transport fee package found</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="action-buttons-modern">
                        <form action="{{ url('studentcenter/vouchers/extra-transport-package-view') }}" method="GET">
                            @csrf
                            <input type="hidden" name="student_id" value="{{ $student_id }}">
                            <button type="submit" class="btn-modern" value="generate voucher" name="extra_package">
                                <i class="material-icons-round">add_circle</i>
                                Add Extra Package
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Vouchers History Tab -->
                <div id="voucher_history_tab" class="tab-content">
                    <h4 class="section-title">
                        <i class="material-icons-round">history</i>
                        Vouchers History
                    </h4>
                    <div class="table-responsive">
                        <table class="table-modern">
                            <thead>
                                <tr>
                                    <th>Entry Date</th>
                                    <th>Payment Method</th>
                                    <th>Status</th>
                                    <th>Entry By</th>
                                    <th>S.No</th>
                                    <th>Issue Date</th>
                                    <th>Due Date</th>
                                    <th>Account</th>
                                    <th style="text-align: end">Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    if (isset($student_id)) {
                                        $voucher_history = DB::select("SELECT VOUCHER_NO
                                            from student_bank_voucher_detail a
                                            where student_id='$student_id'
                                            and ledger_type='Transport Related'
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
                                            DETAIL_ACCOUNT_ID,PAYMENT_METHOD,
                                            (select detail_account_title from detail_chart_of_accounts where detail_account_id=a.detail_account_id)
                                            as Account,
                                            AMOUNT,
                                            (select emp_name from employees where emp_id=a.entry_user) as Entry_By,
                                            Payment_Method
                                            from student_bank_voucher_detail a
                                            where student_id='$student_id'
                                            and voucher_no = '$item->voucher_no'
                                            order by to_Date(entry_Date) desc,voucher_no desc,sno");
$record = fetchLowercaseResults($record);

                                        $amountTotal = 0;
                                    @endphp

                                    <tr style="background: rgba(67, 97, 238, 0.05);">
                                        <td colspan="9">
                                            <span class="badge-modern badge-cyan">
                                                <i class="material-icons-round" style="font-size: 14px; vertical-align: middle;">receipt</i>
                                                <b>{{ $item->voucher_no }}</b>
                                            </span>
                                        </td>
                                    </tr>

                                    @foreach ($record as $row)
                                        @if ($item->voucher_no == $row->voucher_no)
                                            <tr class="academic-row">
                                                <td>{{ date('d-M-y', strtotime($row->entry_date)) }}</td>
                                                <td>{{ $row->payment_method }}</td>
                                                <td>{{ $row->status }}</td>
                                                <td>{{ $row->entry_by }}</td>
                                                <td>{{ $row->sno }}</td>
                                                <td>{{ date('d-M-y', strtotime($row->issue_date)) }}</td>
                                                <td>{{ date('d-M-y', strtotime($row->due_date)) }}</td>
                                                <td>{{ $row->account }}</td>
                                                <td style="text-align: end">{{ number_format($row->amount) }}</td>
                                                @php
                                                    $amountTotal += $row->amount;
                                                @endphp
                                            </tr>
                                        @endif
                                    @endforeach

                                    <tr style="background: rgba(76, 201, 240, 0.1); font-weight: 600;">
                                        <td colspan="8">Subtotal for {{ $item->voucher_no }}:</td>
                                        <td style="text-align: end">{{ number_format($amountTotal) }}</td>
                                        @php
                                            $grandTotal += $amountTotal;
                                        @endphp
                                    </tr>
                                @endforeach

                                @if(count($voucher_history) > 0)
                                    <tr style="background: rgba(67, 97, 238, 0.1); font-weight: 600;">
                                        <td colspan="8">Grand Total:</td>
                                        <td style="text-align: end">{{ number_format($grandTotal) }}</td>
                                    </tr>
                                @else
                                    <tr>
                                        <td colspan="9" class="text-center py-4">
                                            <i class="material-icons-round" style="font-size: 48px; color: var(--gray); opacity: 0.5;">history</i>
                                            <p style="color: var(--gray); margin: 10px 0 0 0;">No voucher history found</p>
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

    <!-- Edit Package Modal -->
    <div class="modal fade modal-modern" id="editpkgModal" tabindex="-1" role="dialog" aria-labelledby="editpkgModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Student Transport Fee Package</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group-modern">
                        <label class="form-label-modern">Semester/Class</label>
                        @php
                            if (isset($student_id)) {
                                $std_semester_list = DB::select("select semester_name,semester_id
                                    from semesters
                                    where semester_id in (select semester_id from student_semester_fee where student_id='$student_id')
                                    order by semester_id");
                            } else {
                                $std_semester_list = [];
                            }
$std_semester_list = fetchLowercaseResults($std_semester_list);

                        @endphp
                        <select id="P8671_SEMESTER_ID" name="P8671_SEMESTER_ID" class="form-control-modern getsemesterfeeforeditpkg">
                            <option value="">Select</option>
                            @foreach ($std_semester_list as $item)
                                <option value="{{ $item->semester_id }}">{{ $item->semester_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="table-responsive mt-3">
                        <table class="table-modern tablefeepkg tableeditpkg">
                            <thead>
                                <tr>
                                    <th style="width: 50px;">
                                        <input type="checkbox" id="selectAllfeepkg" name="selectAllfeepkg" value="1">
                                    </th>
                                    <th>Semester</th>
                                    <th>Sno</th>
                                    <th>Detail Account</th>
                                    <th>Date</th>
                                    <th style="text-align: end">Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Dynamic content will be loaded here -->
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-outline-modern" data-dismiss="modal">
                        <i class="material-icons-round">close</i>
                        Close
                    </button>
                    <button type="button" class="btn-modern">
                        <i class="material-icons-round">save</i>
                        Apply Changes
                    </button>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('script')
    <!-- External Script Libraries -->
    <script src="{{ asset('public/assets/node_modules/wizard/jquery.steps.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/wizard/jquery.validate.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/sweetalert2/dist/sweetalert2.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/dropify/dist/js/dropify.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/inputmask/dist/min/jquery.inputmask.bundle.min.js') }}"></script>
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

            // Tab functionality
            function openTab(evt, tabName) {
                var i, tabcontent, tabbuttons;

                // Hide all tab content
                tabcontent = document.getElementsByClassName("tab-content");
                for (i = 0; i < tabcontent.length; i++) {
                    tabcontent[i].classList.remove("active");
                }

                // Remove active class from all tab buttons
                tabbuttons = document.getElementsByClassName("tab-button");
                for (i = 0; i < tabbuttons.length; i++) {
                    tabbuttons[i].classList.remove("active");
                }

                // Show the current tab and add active class to the button
                document.getElementById(tabName).classList.add("active");
                evt.currentTarget.classList.add("active");
            }

            // Add click event listeners to tab buttons
            document.querySelectorAll('.tab-button').forEach(button => {
                button.addEventListener('click', function(e) {
                    openTab(e, this.getAttribute('onclick').split("'")[1]);
                });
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
            const cards = document.querySelectorAll('.search-card, .profile-card, .tab-modern');
            cards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-5px) scale(1.01)';
                });

                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0) scale(1)';
                });
            });

            // Table row hover effects
            const tableRows = document.querySelectorAll('.academic-row');
            tableRows.forEach(row => {
                row.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateX(8px)';
                });

                row.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateX(0)';
                });
            });

            // Auto-hide alerts
            setTimeout(function() {
                $('.alert, .alert-success, .alert-danger, .alert-warning, .alert-info')
                    .slideUp(600, function() {
                        $(this).remove();
                    });
            }, 20000);
        });

        // jQuery Document Ready Function
        $(document).ready(function() {
            // Show/hide profile data based on view conditions
            @if (isset($show_all_view) && $show_all_view == true)
                $('.t-Body-title').show();
                $('.profiledata').show();
            @endif

            // Initialize input masks
            $(".international-inputmask").inputmask("+9(999)999-9999");

            // Initialize dropify file inputs
            $('.dropify').dropify();

            // Date validation - disable previous days
            var dtToday = new Date();
            var month = dtToday.getMonth() + 1;
            var day = dtToday.getDate();
            var year = dtToday.getFullYear();

            if (month < 10) month = '0' + month.toString();
            if (day < 10) day = '0' + day.toString();

            var maxDate = year + '-' + month + '-' + day;
            $('#startDate').attr('min', maxDate);
            $('#endDate').attr('min', maxDate);

            // Edit Package functionality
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
                            // Handle no data case
                        } else {
                            var add = '';
                            $.each(data.semesterfee_list, function(index, substatus) {
                                add += '<tr>';
                                add += '<td class="t-Report-cell" align="center" headers="CHECK$01">';
                                add += '<input type="checkbox" name="record2" value="1" class="row-selector">';
                                add += '</td>';
                                add += '<td class="t-Report-cell" align="center" headers="INSTALLMENT_NO" style="text-align: left;">' + substatus.status + '</td>';
                                add += '<td class="t-Report-cell" align="center" headers="INSTALLMENT_NO" style="text-align: left;">';
                                add += '<input type="text" name="sub_status[]" class="form-control-modern" style="width: 100%;" value="' + substatus.sub_status + '">';
                                add += '</td>';
                                add += '</tr>';
                            });
                            $('.tableeditpkg tbody').append(add);
                        }
                    }
                });
            });

            // Checkbox functionality for bulk operations
            $("#selectAllfeepkg").change(function() {
                $("input[name='record2']").prop('checked', this.checked);
            });
        });
    </script>
@endsection
