@extends('layout.main')
@section('title', 'Student Concession')

@section('main')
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

        /* Concession Form Styles */
        .concession-form-modern {
            background: white;
            border-radius: 16px;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            margin-bottom: 30px;
            transition: var(--transition);
        }

        .concession-form-modern:hover {
            box-shadow: var(--shadow-xl);
            transform: translateY(-2px);
        }

        .form-section-modern {
            padding: 30px;
            animation: fadeInUp 0.6s ease-out;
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

        .form-grid-compact {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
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

        .input-hint-modern {
            font-size: 0.75rem;
            color: var(--gray);
            margin-top: 4px;
            display: flex;
            align-items: center;
            gap: 4px;
            transition: var(--transition);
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

        /* Alert Styles */
        .alert-modern {
            background: linear-gradient(135deg, var(--success) 0%, #00a8cc 100%);
            color: white;
            padding: 15px 20px;
            border-radius: 12px;
            margin: 20px 0;
            border: none;
            animation: bounceIn 0.6s ease-out;
            box-shadow: 0 4px 15px rgba(76, 201, 240, 0.3);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-modern.danger {
            background: linear-gradient(135deg, var(--danger) 0%, #c53030 100%);
            box-shadow: 0 4px 15px rgba(239, 35, 60, 0.3);
        }

        .alert-modern.warning {
            background: linear-gradient(135deg, var(--warning) 0%, #e67e22 100%);
            box-shadow: 0 4px 15px rgba(248, 150, 30, 0.3);
        }

        /* No Records Styling */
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
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        /* Card Layouts */
        .card-modern {
            background: white;
            border-radius: 16px;
            box-shadow: var(--shadow-lg);
            padding: 25px;
            margin-bottom: 25px;
            transition: var(--transition);
            border-left: 4px solid var(--primary-light);
        }

        .card-modern:hover {
            box-shadow: var(--shadow-xl);
            transform: translateY(-3px);
        }

        .card-title-modern {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--light);
            /* margin-bottom: 20px; */
            display: flex;
            align-items: center;
            gap: 10px;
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
            .form-grid-compact {
                grid-template-columns: 1fr;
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

            .student-name {
                font-size: 1.4rem;
            }

            .card-body-modern {
                padding: 20px;
            }
        }

        @media (max-width: 576px) {
            .modern-header {
                padding: 20px;
            }

            .form-section-modern {
                padding: 20px;
            }

            .table-modern {
                font-size: 0.8rem;
            }
        }

        /* Special Styling for Amounts */
        .amount-positive {
            color: var(--success);
            font-weight: 600;
        }

        .amount-negative {
            color: var(--danger);
            font-weight: 600;
        }

        .amount-cell {
            text-align: right;
            font-family: 'Courier New', monospace;
            font-weight: 600;
        }

        /* Button Variants */
        .btn-outline-modern {
            background: transparent;
            border: 2px solid var(--primary);
            color: var(--primary);
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-outline-modern:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(67, 97, 238, 0.3);
        }

        .btn-success-modern {
            background: linear-gradient(135deg, var(--success) 0%, #00a8cc 100%);
            border: none;
            color: white;
            display: inline-flex;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .btn-success-modern:hover {
            background: linear-gradient(135deg, #00a8cc 0%, var(--success) 100%);
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(76, 201, 240, 0.3);
        }

        /* Empty State Styles */
        .empty-state-modern {
            text-align: center;
            padding: 60px 40px;
            background: linear-gradient(135deg, #f8f9ff 0%, #f0f2ff 100%);
            border-radius: 16px;
            margin: 20px 0;
            border: 2px dashed #e0e7ff;
            transition: var(--transition);
        }

        .empty-state-modern:hover {
            border-color: var(--primary-light);
            background: linear-gradient(135deg, #f0f2ff 0%, #e8ebff 100%);
            transform: translateY(-2px);
        }

        .empty-state-icon {
            margin-bottom: 25px;
        }

        .empty-state-icon i {
            font-size: 80px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            opacity: 0.8;
        }

        .empty-state-content h3 {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 12px;
            background: linear-gradient(135deg, var(--dark) 0%, var(--gray) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .empty-state-content p {
            color: var(--gray);
            font-size: 1rem;
            line-height: 1.6;
            margin-bottom: 30px;
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
        }

        .empty-state-actions {
            display: flex;
            justify-content: center;
            gap: 30px;
            flex-wrap: wrap;
        }

        .action-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            padding: 20px;
            background: white;
            border-radius: 12px;
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
            min-width: 140px;
        }

        .action-item:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-md);
        }

        .action-item i {
            font-size: 32px;
            color: var(--primary);
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .action-item span {
            font-size: 0.85rem;
            color: var(--dark);
            font-weight: 500;
            text-align: center;
            line-height: 1.4;
        }

        /* Responsive empty state */
        @media (max-width: 768px) {
            .empty-state-modern {
                padding: 40px 20px;
            }

            .empty-state-actions {
                flex-direction: column;
                gap: 15px;
                align-items: center;
            }

            .action-item {
                flex-direction: row;
                min-width: auto;
                width: 100%;
                max-width: 300px;
                justify-content: flex-start;
                padding: 15px 20px;
            }

            .action-item i {
                font-size: 24px;
            }

            .empty-state-icon i {
                font-size: 60px;
            }

            .empty-state-content h3 {
                font-size: 1.3rem;
            }

            .empty-state-content p {
                font-size: 0.9rem;
            }
        }

        @media (max-width: 576px) {
            .empty-state-modern {
                padding: 30px 15px;
            }

            .empty-state-icon i {
                font-size: 50px;
            }

            .empty-state-content h3 {
                font-size: 1.2rem;
            }
        }
    </style>

    <div class="container-fluid py-4">
        <!-- Modern Header Section -->
        <div class="modern-header" data-aos="fade-down">
            <div class="header-content">
                <div class="page-title-section">
                    <h4>Student Concession</h4>
                    <p class="page-subtitle">Manage student fee concessions and financial adjustments</p>
                </div>
                <div class="breadcrumb-section">
                    <nav class="modern-breadcrumb">
                        <a href="{{ route('dashboard') }}" class="breadcrumb-item">
                            <i class="material-icons-round">home</i>
                            <span>Home</span>
                        </a>
                        <span class="breadcrumb-separator">/</span>
                        <span class="breadcrumb-item active">Student Concession</span>
                    </nav>
                </div>
            </div>
        </div>

        <!-- Alert Messages -->
        <div class="row">
            <div class="col-12">
                @if (session()->has('status'))
                    <div class="alert-modern" data-aos="fade-down">
                        <i class="material-icons-round">check_circle</i>
                        {{ session()->get('status') }}
                    </div>
                @endif

                @if (session()->has('errors'))
                    <div class="alert-modern danger" data-aos="fade-down">
                        <i class="material-icons-round">error</i>
                        {{ session()->get('errors') }}
                    </div>
                @endif

                @if (session()->has('success'))
                    <div class="alert-modern" data-aos="fade-down">
                        <i class="material-icons-round">check_circle</i>
                        {{ session()->get('success') }}
                    </div>
                @endif

                @if (session()->has('error'))
                    <div class="alert-modern danger" data-aos="fade-down">
                        <i class="material-icons-round">error</i>
                        {{ session()->get('error') }}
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
                        <p class="card-subtitle-modern">Find student by ID to manage concessions</p>
                    </div>
                </div>
            </div>

            <div class="card-body-modern">
                <form action="{{ route('student-concession-fee') }}" method="GET">
                    <div class="row align-items-end">
                        <div class="col-md-4">
                            <div class="form-group-modern">
                                <label class="form-label-modern">Student ID</label>
                                <input type="text"
                                    class="form-control-modern inquiry_id_check keyupupperinput get_search_std_id"
                                    id="search_student" name="search_student" placeholder="Enter Student ID"
                                    value="{{ isset($student_id) ? $student_id : '' }}" autocomplete="off" required>
                            </div>
                        </div>
                        <div class="col-md-2" style="margin-bottom: 20px;gap: 6px;">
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
                    <i class="material-icons-round">person_off</i>
                    Student Not Found
                </div>
            @endif
        @endif

        <!-- Main Concession Form -->
        @if (isset($show_all_view) && $show_all_view == true)
            <div class="concession-form-modern profiledata" data-aos="fade-up">
                <div class="form-section-modern">
                    <h4 class="section-title-modern">
                        <i class="material-icons-round">discount</i>
                        Concession Management
                    </h4>

                    <form class="form pt-3" method="POST" action="{{ route('student_fees.store') }}">
                        @csrf

                        <input type="hidden" name="conc_std_id" value="{{ isset($student_id) ? $student_id : '' }}">
                        <input type="hidden" name="std_due_payment"
                            value="{{ isset($std_due_payment) ? $std_due_payment : '' }}">

                        <!-- Concession Details Row -->
                        <div class="card-modern">
                            <h5 class="card-title-modern">
                                <i class="material-icons-round">receipt</i>
                                Concession Details
                            </h5>
                            <div class="form-grid-compact">
                                <div class="form-group-modern">
                                    <label class="form-label-modern">Concession Date</label>
                                    <input type="date" class="form-control-modern" name="concession_date"
                                        value="{{ date('Y-m-d') }}" required>
                                    <div class="input-hint-modern">
                                        <i class="material-icons-round" style="font-size: 14px;">info</i>
                                        Select concession date
                                    </div>
                                </div>

                                <div class="form-group-modern">
                                    <label class="form-label-modern">Offer Type</label>
                                    <select name="offer_type" class="form-control-modern" required>
                                        @foreach ($sessions as $session)
                                            <option value="{{ $session->type1 }}">{{ $session->type2 }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group-modern">
                                    <label class="form-label-modern">Semester</label>
                                    <select class="form-control-modern" name="semester_id">
                                        @foreach ($semesters as $semester)
                                            <option value="{{ $semester->semester_id }}">{{ $semester->semester_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group-modern">
                                    <label class="form-label-modern">Con %</label>
                                    <input type="number" class="form-control-modern" name="con_percent">
                                    <div class="input-hint-modern">
                                        <i class="material-icons-round" style="font-size: 14px;">keyboard_return</i>
                                        Press Enter after entering percentage
                                    </div>
                                </div>

                                <div class="form-group-modern">
                                    <label class="form-label-modern">Tax Amount</label>
                                    <input type="number" class="form-control-modern" name="tax">
                                </div>

                                <div class="form-group-modern">
                                    <label class="form-label-modern">Tution Fee</label>
                                    <input type="number" class="form-control-modern" name="tution_fee">
                                </div>

                                <div class="form-group-modern">
                                    <label class="form-label-modern">Credit</label>
                                    <input type="number" class="form-control-modern" name="credit">
                                </div>

                                <div class="form-group-modern">
                                    <label class="form-label-modern">Total Concession</label>
                                    <input type="number" class="form-control-modern" name="tot_concession">
                                </div>

                                <div class="form-group-modern" style="display: flex; align-items: end;">
                                    <button class="btn-outline-modern" type="button" id="resetBtn">
                                        <i class="material-icons-round">lock_open</i>
                                        Unlock Fields
                                    </button>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group-modern">
                                        <label class="form-label-modern">Narration</label>
                                        <input type="text" class="form-control-modern" name="narration" required>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group-modern">
                                        <label class="form-label-modern">Tax Code</label>
                                        <select class="form-control-modern select2" name="tax_account_code" required>
                                            <option value="">Select Tax Code</option>
                                            <?php
                                            $selectedTaxId = 321;
                                            foreach ($taxAccounts as $tax) {
                                                $selected = $tax->id == $selectedTaxId ? 'selected' : '';
                                                echo "<option value='{$tax->id}' {$selected}>{$tax->title}</option>";
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Concession Type & Siblings Section -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card-modern">
                                    <h5 class="card-title-modern">
                                        <i class="material-icons-round">category</i>
                                        Concession Type
                                    </h5>
                                    <div class="form-group-modern">
                                        <label class="form-label-modern">Concession Type</label>
                                        <select name="concession_type_id" class="form-control-modern select2">
                                            @foreach ($accounts_list as $account)
                                                <option value="{{ $account->r }}">{{ $account->d }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group-modern">
                                        <label class="form-label-modern">Group</label>
                                        <select name="group_id" class="form-control-modern">
                                            <option value="">Select Group</option>
                                            @foreach ($groups_list as $group)
                                                <option value="{{ $group->r }}">{{ $group->d }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="card-modern">
                                    <h5 class="card-title-modern">
                                        <i class="material-icons-round">family_restroom</i>
                                        Siblings / Parents
                                    </h5>
                                    <div class="form-group-modern">
                                        <label class="form-label-modern">Employee ID</label>
                                        <select class="form-control-modern select2" name="employees_id"
                                            id="employees_id">
                                            <option value="">Select Employee</option>
                                            @foreach ($emp as $tax)
                                                <option value="{{ $tax->emp_id }}">{{ $tax->emp_name }} -
                                                    ({{ $tax->emp_id }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group-modern">
                                        <label class="form-label-modern">Siblings ID</label>
                                        <select class="form-control-modern select2" name="sibling_id" id="sibling_id">
                                            <option value="">Select Siblings</option>
                                            @foreach ($std as $tax)
                                                <option value="{{ $tax->student_id }}">{{ $tax->student_name }} -
                                                    ({{ $tax->student_id }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="row">
                            <div class="col-md-12 text-right">
                                <button type="submit" class="btn-success-modern">
                                    <i class="material-icons-round">save</i>
                                    Submit Concession
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Concession History -->
            <div class="card-modern" data-aos="fade-up">
                <h4 class="card-title-modern">
                    <i class="material-icons-round">history</i>
                    Student Concession History
                </h4>
                <div class="table-responsive">
                    <table class="table-modern" aria-label="Student Concession History">
                        <thead>
                            <tr>
                                <th>Tran. ID</th>
                                <th>Sem</th>
                                <th>Con Date</th>
                                <th>Entry Date</th>
                                <th>Tuition Fee</th>
                                <th>Con %</th>
                                <th>Con/Tax Amount</th>
                                <th>Account Title</th>
                                <th>Concession Name</th>
                                <th>Hamdard Group</th>
                                <th>Narration</th>
                                <th>Sibling Id</th>
                                <th>Emp Id</th>
                                <th>Employees Name</th>
                                <th>Entry User</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($concession_list as $fee)
                                <tr class="animate__animated animate__fadeInUp"
                                    style="animation-delay: {{ $loop->index * 0.05 }}s;">
                                    <td>{{ $fee->transaction_id }}</td>
                                    <td>{{ $fee->semester_id }}</td>
                                    <td>{{ isset($fee->con_date) ? date('d-M-Y', strtotime($fee->con_date)) : '-' }}</td>
                                    <td>{{ isset($fee->entry_date) ? date('d-M-Y', strtotime($fee->entry_date)) : '-' }}
                                    </td>
                                    <td class="amount-cell">{{ number_format($fee->tuition_fee) }}</td>
                                    <td>{{ $fee->con_percent ?? 'N/A' }}</td>
                                    <td class="amount-cell">{{ number_format($fee->cr) }}</td>
                                    <td>{{ $fee->account_title }}</td>
                                    <td>{{ $fee->concession_name ?? 'N/A' }}</td>
                                    <td>{{ $fee->hamdard_group ?? 'N/A' }}</td>
                                    <td>{{ $fee->narration ?? 'N/A' }}</td>
                                    <td>{{ $fee->sibling_id ?? 'N/A' }}</td>
                                    <td>{{ $fee->employees_id ?? 'N/A' }}</td>
                                    <td>{{ $fee->employees_name ?? 'N/A' }}</td>
                                    <td>{{ $fee->entry_user ?? 'N/A' }}</td>
                                    <td style="display: flex; gap: 5px;">
                                        @if (!empty($fee->narration))
                                            <a href="{{ route('student_fees.edit', ['transaction_id' => $fee->transaction_id, 'student_id' => $fee->student_id]) }}"
                                                class="btn-outline-modern btn-sm" target="_blank">
                                                <i class="material-icons-round" style="font-size: 14px;">edit</i>
                                                Edit
                                            </a>
                                            <a href="{{ route('student_fees.destroy', ['transaction_id' => $fee->transaction_id, 'student_id' => $fee->student_id]) }}"
                                                onclick="return confirm('Are you sure you want to delete this record?');"
                                                class="btn-outline-modern btn-sm"
                                                style="border-color: var(--danger); color: var(--danger);">
                                                <i class="material-icons-round" style="font-size: 14px;">delete</i>
                                                Delete
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="16">
                                        <div class="empty-state-modern" data-aos="fade-up">
                                            <div class="empty-state-icon">
                                                <i class="material-icons-round">receipt_long</i>
                                            </div>
                                            <div class="empty-state-content">
                                                <h3>No Concession History Found</h3>
                                                <p>This student doesn't have any concession records yet. Start by creating a
                                                    new concession entry above.</p>
                                                <div class="empty-state-actions">
                                                    <div class="action-item">
                                                        <i class="material-icons-round">add_circle</i>
                                                        <span>Fill out the concession form</span>
                                                    </div>
                                                    <div class="action-item">
                                                        <i class="material-icons-round">calculate</i>
                                                        <span>Enter concession percentage</span>
                                                    </div>
                                                    <div class="action-item">
                                                        <i class="material-icons-round">save</i>
                                                        <span>Submit to create record</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Fee Ledger -->
            <div class="card-modern" data-aos="fade-up">
                <h4 class="card-title-modern">
                    <i class="material-icons-round">account_balance_wallet</i>
                    Fee Ledger
                </h4>
                <div class="table-responsive">
                    <table class="table-modern" aria-label="Fee Ledger">
                        <thead>
                            <tr>
                                <th>TransDate</th>
                                <th>TransID</th>
                                <th>Voucher</th>
                                <th>OfferType</th>
                                <th>Semester</th>
                                <th>Narration</th>
                                <th>Account</th>
                                <th align="right">Dr</th>
                                <th align="right">Cr</th>
                                <th align="right">Balance</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $dr_total = 0;
                                $cr_total = 0;
                                $running_balance = 0;
                            @endphp

                            @foreach ($merged_data as $data)
                                <tr class="animate__animated animate__fadeInUp"
                                    style="animation-delay: {{ $loop->index * 0.05 }}s;">
                                    @php
                                        $debit = floatval($data->dr);
                                        $credit = floatval($data->cr);
                                        $dr_total += $debit;
                                        $cr_total += $credit;
                                        $running_balance += $debit - $credit;
                                    @endphp

                                    <td>{{ isset($data->transaction_date) ? date('d-M-Y', strtotime($data->transaction_date)) : '-' }}
                                    </td>
                                    <td>{{ $data->transaction_id ?? '-' }}</td>
                                    <td>{{ $data->type ?? '-' }}</td>
                                    <td>{{ $data->offer_type ?? '-' }}</td>
                                    <td>{{ $data->semester ?? '-' }}</td>
                                    <td>
                                        @php
                                            $description = $data->narration;
                                            if (str_contains($data->narration, '00:00:00')) {
                                                if (preg_match('/\d{4}-\d{2}-\d{2}/', $data->narration, $matches)) {
                                                    $formattedDate = \Carbon\Carbon::parse($matches[0])->format(
                                                        'd-M-Y',
                                                    );
                                                    $description = str_replace(
                                                        $matches[0] . ' 00:00:00',
                                                        $formattedDate,
                                                        $data->narration,
                                                    );
                                                }
                                            }
                                        @endphp
                                        {{ $description }}
                                    </td>
                                    <td>{{ $data->account ?? '-' }}</td>
                                    <td class="amount-cell">{{ number_format($debit) }}</td>
                                    <td class="amount-cell">{{ number_format($credit) }}</td>
                                    <td
                                        class="amount-cell {{ $running_balance >= 0 ? 'amount-positive' : 'amount-negative' }}">
                                        {{ number_format($running_balance) }}
                                    </td>
                                </tr>
                            @endforeach

                            @if ($merged_data->count() > 0)
                                <tr style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
                                    <td colspan="7" style="font-weight: 600;">Total:</td>
                                    <td class="amount-cell" style="font-weight: 600;">{{ number_format($dr_total) }}</td>
                                    <td class="amount-cell" style="font-weight: 600;">{{ number_format($cr_total) }}</td>
                                    <td class="amount-cell" style="font-weight: 600;">
                                        {{ number_format($running_balance) }}</td>
                                </tr>
                            @else
                                <tr>
                                    <td colspan="10" class="text-center" style="padding:40px; color: var(--gray);">
                                        <i class="material-icons-round"
                                            style="font-size:48px;margin-bottom:15px;">receipt</i>
                                        <p>No fee ledger records found</p>
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>
@endsection

@section('script')
    <!-- jQuery first, then other scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
    <!-- Your existing scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

    <script src="{{ asset('public/assets/node_modules/wizard/jquery.steps.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/wizard/jquery.validate.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/sweetalert2/dist/sweetalert2.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/dropify/dist/js/dropify.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>

    @if (isset($show_all_view))
        @if ($show_all_view == true)
            <script>
                $('.t-Body-title').show();
                $('.profiledata').show();
            </script>
        @endif
    @endif

    <script>
        // var studentLedgerData = null;

        @if (isset($show_all_view))
            @if ($show_all_view == true)
                var studentLedgerData = @json($fee_ledger_list);
            @endif
        @endif
        function formatDisplayDate(dateTimeStr) {
            return dateTimeStr.split(' ')[0];
        }

        // Convert date to comparable format (date only)
        function parseDate(dateStr) {
            // Extract only the date portion (YYYY-MM-DD)
            const dateOnly = dateStr.split(' ')[0];
            return new Date(dateOnly);
        }

        // Compare dates without time
        function isSameDate(date1, date2) {
            return date1.toDateString() === date2.toDateString();
        }

        function findLatestDR(concessionDate, semesterId, studentId) {
            const targetDate = parseDate(concessionDate);
            const filteredTransactions = studentLedgerData.filter(transaction => {
                const transactionDate = parseDate(transaction.transaction_date);

                return transaction.semester_id == semesterId &&
                    isSameDate(transactionDate, targetDate);
            });

            if (filteredTransactions.length === 0) return null;

            // Find transactions with DR values
            const transactionsWithDR = filteredTransactions.filter(t => t.dr > 0);
            if (transactionsWithDR.length === 0) return null;

            // Sort by date descending to get the latest
            transactionsWithDR.sort((a, b) => {
                const dateA = parseDate(a.transaction_date);
                const dateB = parseDate(b.transaction_date);
                return dateB - dateA;
            });

            return parseFloat(transactionsWithDR[0].dr);
        }

        function calculateConcessionByPercentage(latestDR, conPer) {
            const credit = Math.round((latestDR * conPer) / 100);
            return parseFloat(credit);
        }

        function calculateTaxOnCR(cr, taxConcessionRate) {
            const tax = Math.round((cr * taxConcessionRate) / 100);
            return parseFloat(tax);
        }

        // Function to set inputs as readonly
        function setInputsReadonly() {
            document.querySelectorAll('input:not([readonly]):not([type="hidden"]):not(#resetBtn):not([name="narration"])')
                .forEach(input => {
                    input.setAttribute('readonly', 'true');
                });
        }

        // Function to reset the form
        function resetForm() {
            document.querySelectorAll('input[readonly]').forEach(input => {
                input.removeAttribute('readonly');
                input.value = '';
            });
            document.querySelector('select[name="semester_id"]').value = '';
            document.querySelector('input[name="concession_date"]').value = '';
            document.querySelector('input[name="con_percent"]').value = '';
        }

        // Initialize when page loads
        document.addEventListener('DOMContentLoaded', function() {
            // Add event listener to con_percent input
            const conPercentInput = document.querySelector('input[name="con_percent"]');
            conPercentInput.addEventListener('keydown', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();

                    // Get form values
                    const concessionDate = document.querySelector('input[name="concession_date"]').value;
                    const semesterId = document.querySelector('select[name="semester_id"]').value;
                    const studentId = document.querySelector('input[name="conc_std_id"]').value;
                    const conPer = document.querySelector('input[name="con_percent"]').value;
                    const taxConcessionRate = 5;

                    // Validate inputs
                    if (!concessionDate || !semesterId || !studentId || !conPer) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Missing Information',
                            text: 'Please fill in all the required fields: Student ID, Semester and Concession Date',
                        });
                        return;
                    }

                    // Find the latest DR value
                    const latestDR = findLatestDR(concessionDate, semesterId, studentId);

                    // Check if valid DR value was found
                    if (latestDR === null || latestDR === 0) {
                        Swal.fire({
                            icon: 'error',
                            title: 'No Data Found',
                            text: 'No transaction data found for the selected semester and date. Please check your inputs and try again.',
                        });
                        return;
                    }

                    // Check if concession percentage is valid
                    if (conPer <= 0 || conPer > 100) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Invalid Percentage',
                            text: 'Please enter a valid concession percentage between 1 and 100.',
                        });
                        return;
                    }

                    // Calculate values
                    const cr = calculateConcessionByPercentage(latestDR, conPer);
                    const tax = calculateTaxOnCR(cr, taxConcessionRate);
                    const totalConcession = tax + cr;

                    // Check if calculated values are valid
                    if (cr <= 0 || tax < 0 || totalConcession <= 0) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Calculation Error',
                            text: 'The calculated values are invalid. Please check your inputs.',
                        });
                        return;
                    }

                    // Set values in inputs
                    document.querySelector('input[name="tution_fee"]').value = latestDR;
                    document.querySelector('input[name="credit"]').value = cr;
                    document.querySelector('input[name="tax"]').value = tax;
                    document.querySelector('input[name="tot_concession"]').value = totalConcession;

                    // Set inputs as readonly

                    // Show success message
                    Swal.fire({
                        icon: 'success',
                        title: 'Calculation Complete',
                        text: 'The concession has been calculated successfully. All fields are now locked.',

                    });
                    setInputsReadonly();

                }
            });

            // Add event listener to reset button
            document.getElementById('resetBtn').addEventListener('click', function() {
                resetForm();
                Swal.fire({
                    icon: 'success',
                    title: 'Form Reset',
                    text: 'All fields have been reset and are now editable.',
                });
            });
        });

        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $('.select2').select2({
                placeholder: "Please select an option",
                allowClear: true
            });

            $(".check_month_range_to").datepicker({
                dateFormat: "d-M-y",
                changeMonth: true, // Allow month selection
                changeYear: true, // Allow year selection
            });

            $(".international-inputmask").inputmask("+9(999)999-9999"),
                // Basic
                $('.dropify').dropify();

            //Disable previous days
            var dtToday = new Date();
            var month = dtToday.getMonth() + 1;
            var day = dtToday.getDate();
            var year = dtToday.getFullYear();
            if (month < 10)
                month = '0' + month.toString();
            if (day < 10)
                day = '0' + day.toString();

            var maxDate = year + '-' + month + '-' + day;

            //alert(maxDate);
            $('#startDate').attr('min', maxDate);
            $('#endDate').attr('min', maxDate);
        });
    </script>
@endsection
