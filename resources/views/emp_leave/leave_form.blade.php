@extends('layout.main')
@section('title', 'Apply for Leave')

@section('main')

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

            /* Spacing */
            --spacing-xs: 0.25rem;
            --spacing-sm: 0.5rem;
            --spacing-md: 1rem;
            --spacing-lg: 1.5rem;
            --spacing-xl: 2rem;
            --spacing-xxl: 2.5rem;

            /* Border Radius */
            --border-radius-sm: 8px;
            --border-radius: 12px;
            --border-radius-lg: 16px;

        }

        /* Global Animations */
        @keyframes fadeIn {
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

        @keyframes slideInLeft {
            from {
                transform: translateX(-100px);
                opacity: 0;
            }

            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f7ff;
            color: var(--dark);
            line-height: 1.6;
        }


        .page-titles {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: var(--shadow-md);
        }

        .text-themecolor {
            color: var(--primary);
            font-weight: 700;
        }

        .breadcrumb-item a {
            color: var(--primary);
            text-decoration: none;
            transition: var(--transition);
        }

        .breadcrumb-item a:hover {
            color: var(--secondary);
            text-decoration: underline;
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: var(--shadow-md);
            transition: var(--transition);
            overflow: hidden;
            border-left: 4px solid var(--success-dark);
            border: 1px solid #4361ee !important;
            box-shadow: 0 0 5px #3f37c9 !important;
            border-radius: var(--border-radius) !important;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
        }

        .card-body {
            padding: 2rem;

        }

        .card-title {
            color: var(--success-dark);
            font-weight: 600;
            margin-bottom: 1.5rem;
            padding-bottom: 0.5rem;
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .alert {
            border-radius: 8px;
            border: none;
            padding: 1rem 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: var(--shadow-md);
        }

        .alert-danger {
            background: linear-gradient(90deg, #ffe0e0 60%, #f0e9ff 100%);
            color: var(--danger);
            border-left: 4px solid var(--danger);
        }

        .alert-success {
            background: linear-gradient(90deg, #e0ffe7 60%, #e9f0ff 100%);
            color: var(--success-dark);
            border-left: 4px solid var(--success-dark);
        }

        .form-label {
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 0.7rem;
        }

        .input-group {
            border-radius: 8px;
            overflow: hidden;
            transition: var(--transition);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .input-group:focus-within {
            box-shadow: 0 0 0 0.2rem rgba(67, 97, 238, 0.25);
            transform: translateY(-2px);
        }

        .input-group-text {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            border: none;
            padding: 0.75rem 1rem;
        }

        .form-control {
            transition: var(--transition);
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: none;
        }

        .password-toggle {
            background: #f8f9fa;
            border: 1px solid #ced4da;
            border-left: none;
            cursor: pointer;
            transition: var(--transition);
        }

        .password-toggle:hover {
            background: #e9ecef;
        }

        .password-strength {
            height: 5px;
            border-radius: 3px;
            margin-top: 0.5rem;
            background: #eee;
            overflow: hidden;
            position: relative;
        }

        .password-strength-bar {
            height: 100%;
            width: 0;
            border-radius: 3px;
            transition: var(--transition);
        }

        .password-requirements {
            background: #fff9e6;
            border-radius: 8px;
            padding: 1rem 1.5rem 1rem 2.5rem;
            margin-top: 1rem;
            border-left: 4px solid var(--warning);
            font-size: 0.9rem;
        }

        .password-requirements ul {
            margin-bottom: 0;
            list-style-type: none;
            padding-left: 0;
        }

        .password-requirements li {
            position: relative;
            margin-bottom: 0.4rem;
        }

        .password-requirements li:before {
            content: "•";
            color: var(--warning);
            font-weight: bold;
            position: absolute;
            left: -1.2rem;
        }

        .password-requirements li.requirement-met {
            color: var(--success-dark);
        }

        .password-requirements li.requirement-met:before {
            content: "✓";
            color: var(--success-dark);
        }

        .btn-clr {
            background: linear-gradient(135deg, var(--success-dark) 0%, #00a371 100%);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 0.8rem 1.5rem;
            font-weight: 600;
            transition: var(--transition);
            box-shadow: 0 4px 8px rgba(0, 194, 146, 0.3);
        }

        .btn-clr:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(0, 194, 146, 0.4);
        }

        .file-upload {
            position: relative;
            overflow: hidden;
            display: inline-block;
            width: 100%;
        }

        .file-upload-btn {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 0.8rem 1.5rem;
            font-weight: 600;
            transition: var(--transition);
            box-shadow: 0 4px 8px rgba(67, 97, 238, 0.3);
            width: 100%;
            text-align: center;
            cursor: pointer;
        }

        .file-upload-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(67, 97, 238, 0.4);
        }

        .file-upload-input {
            position: absolute;
            left: 0;
            top: 0;
            opacity: 0;
            width: 100%;
            height: 100%;
            cursor: pointer;
        }

        .file-name {
            margin-top: 0.5rem;
            font-size: 0.9rem;
            color: var(--gray);
        }

        /* Animations */
        .animate-fade-in {
            animation: fadeIn 0.6s ease forwards;
        }

        .animate-slide-up {
            animation: slideUp 0.6s ease forwards;
        }

        .animate-bounce-in {
            animation: bounceIn 0.6s ease forwards;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @keyframes slideUp {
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

        .delay-1 {
            animation-delay: 0.1s;
        }

        .delay-2 {
            animation-delay: 0.2s;
        }

        .delay-3 {
            animation-delay: 0.3s;
        }

        /* Validation styles */
        .is-invalid {
            border-color: var(--danger) !important;
        }

        .invalid-feedback {
            color: var(--danger);
            font-size: 0.85rem;
            margin-top: 0.25rem;
            display: block;
        }

        .validation-error {
            animation: shake 0.5s ease-in-out;
        }

        /* Dashboard Header */
        .dashboard-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: var(--spacing-xl);
            border-radius: var(--border-radius);
            margin-bottom: var(--spacing-xl);
            box-shadow: var(--shadow-xl);
            position: relative;
            overflow: hidden;
            z-index: 1;
        }

        .dashboard-header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(to bottom right,
                    rgba(76, 201, 240, 0.1),
                    rgba(67, 97, 238, 0.1),
                    rgba(247, 37, 133, 0.1));
            transform: rotate(45deg);
            z-index: -1;
            animation: gradientRotate 15s linear infinite;
        }
        .dashboard-header h1 {
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: var(--spacing-sm);
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .dashboard-header p {
            font-weight: 400;
            opacity: 0.9;
            max-width: 800px;
            font-size: 1.1rem;
            margin: 0;
        }


        @keyframes shake {

            0%,
            100% {
                transform: translateX(0);
            }

            25% {
                transform: translateX(-5px);
            }

            75% {
                transform: translateX(5px);
            }
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .card-body {
                padding: 1.5rem;
            }

            .page-titles {
                padding: 1rem;
            }
        }



        .modern-leave-card {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            margin-bottom: 24px;
        }

        .modern-leave-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
        }

        .card-header {
            display: flex;
            align-items: center;
            padding: 16px 24px;
            background: #4361ee;
            color: white;
        }

        .header-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 12px;
            background: rgba(255, 255, 255, 0.2);
            width: 36px;
            height: 36px;
            border-radius: 50%;
            transition: transform 0.3s ease;
        }

        .modern-leave-card:hover .header-icon {
            transform: rotate(15deg);
        }

        .card-header h3 {
            margin: 0;
            font-size: 1.25rem;
            font-weight: 500;
        }

        .spacer {
            flex-grow: 1;
        }

        .card-content {
            padding: 16px;
        }

        .leave-row {
            display: flex;
            align-items: center;
            padding: 12px 8px;
            border-radius: 8px;
            transition: all 0.2s ease;
            margin-bottom: 8px;
        }

        .leave-row:hover {
            background: rgba(67, 97, 238, 0.05);
        }

        .leave-type {
            display: flex;
            align-items: center;
            flex: 1;
            font-size: 17px;
            font-weight: 600;
            min-width: 180px;
        }

        .leave-type .material-icons {
            color: #4361ee;
            margin-right: 12px;
            font-size: 24px;
            transition: all 0.3s ease;
        }

        .leave-row:hover .leave-type .material-icons {
            color: #3a56d4;
            transform: scale(1.1);
        }

        .leave-stats {
            display: flex;
            gap: 12px;
        }

        .stat-box {
            display: flex;
            flex-direction: column;
            align-items: center;
            min-width: 175px;
            padding: 14px 12px;
            border-radius: 8px;
            background: rgba(0, 0, 0, 0.02);
            transition: all 0.3s ease;
        }

        .leave-row:hover .stat-box {
            background: rgba(67, 97, 238, 0.08);
        }

        .stat-box.highlight {
            background: rgba(76, 201, 240, 0.1);
        }

        .stat-box.warning {
            background: rgba(248, 150, 30, 0.1);
        }

        .stat-value {
            font-weight: 700;
            font-size: 1.1rem;
            color: #2b2d42;
        }

        .stat-box.highlight .stat-value {
            color: #4cc9f0;
        }

        .stat-box.warning .stat-value {
            color: #f8961e;
        }

        .stat-label {
            font-size: 1rem;
            color: #6c757d;
            margin-top: 2px;
            font-weight: 400;
        }

        /* Animation for rows */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .leave-row {
            animation: fadeInUp 0.5s ease-out forwards;
            opacity: 0;
        }

        .leave-row:nth-child(1) {
            animation-delay: 0.1s;
        }

        .leave-row:nth-child(2) {
            animation-delay: 0.2s;
        }

        .leave-row:nth-child(3) {
            animation-delay: 0.3s;
        }

        .leave-row:nth-child(4) {
            animation-delay: 0.4s;
        }

               .btn-success {
            background: linear-gradient(135deg, var(--success) 0%, #3aafd9 100%);
            border: none;
            border-radius: 8px;
            padding: 0.6rem 1.2rem;
            font-weight: 600;
            transition: var(--transition);
            box-shadow: 0 4px 8px rgba(76, 201, 240, 0.3);
        }

        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(76, 201, 240, 0.4);
        }
    </style>
    <?php
    $userinfo = Session::get('userinfo');

    $userid = $userinfo->emp_id;
    $user_name = $userinfo->emp_name;
    $gender = $userinfo->gender;
    //dd($userinfo);

    $age = new DateTime($userinfo->initial_joining_date);
    $now = new DateTime();
    $interval = $now->diff($age);
    //dd($interval);

    $sysdate = Carbon\Carbon::now();
    $current_date = $sysdate->format('d/m/Y');
    ?>
   <header class="dashboard-header" role="banner">
            <h1>Employee Leave Apply Form</h1>
            <p>Apply a new leave request. Select a category, specify dates, and provide a reason for your absence.</p>
        </header>
    <div class="row">
        <div class="col-md-12">

            @if (session()->has('status'))
                <div class="alert alert-success">
                    {{ session()->get('status') }}
                </div>
            @endif

            @if (session()->has('errors'))
                <div class="alert alert-danger">
                    {{ session()->get('errors') }}
                </div>
            @endif

            <!-- Stats Cards -->
            <div class="modern-leave-card" data-aos="zoom-in">
                <div class="card-header">
                    <h3>Leave Balances</h3>
                    <div class="spacer"></div>
                </div>

                <div class="card-content">
                    <div class="leave-row">
                        <div class="leave-type">
                            <span style="font-size: 17px;font-weight: 600;">Casual Leave</span>
                        </div>
                        <div class="leave-stats">
                            <div class="stat-box">
                                <span class="stat-value">{{ $total_casual_leaves }}</span>
                                <span class="stat-label">Total</span>
                            </div>
                            <div class="stat-box">
                                <span class="stat-value">{{ $emp_casual_leaves }}</span>
                                <span class="stat-label">Avail</span>
                            </div>
                            <div class="stat-box highlight">
                                <span class="stat-value">{{ $total_casual_leaves - $emp_casual_leaves }}</span>
                                <span class="stat-label">Balance</span>
                            </div>
                            <div class="stat-box warning">
                                <span class="stat-value">{{ $emp_pending_casual_leaves }}</span>
                                <span class="stat-label">Pending</span>
                            </div>
                        </div>
                    </div>

                    <div class="leave-row">
                        <div class="leave-type">
                            <span style="font-size: 17px;font-weight: 600;">Earned Leave</span>
                        </div>
                        <div class="leave-stats">
                            <div class="stat-box">
                                <span class="stat-value">{{ $total_earned_leaves }}</span>
                                <span class="stat-label">Total</span>
                            </div>
                            <div class="stat-box">
                                <span class="stat-value">{{ $emp_earned_leaves }}</span>
                                <span class="stat-label">Avail</span>
                            </div>
                            <div class="stat-box highlight">
                                <span class="stat-value">{{ $total_earned_leaves - $emp_earned_leaves }}</span>
                                <span class="stat-label">Balance</span>
                            </div>
                            <div class="stat-box warning">
                                <span class="stat-value">{{ $emp_pending_earned_leaves }}</span>
                                <span class="stat-label">Pending</span>
                            </div>
                        </div>
                    </div>

                    @if (
                        $user_profile->designation == 'Lecturer' ||
                            $user_profile->designation == 'Junior Lecturer' ||
                            $user_profile->designation == 'Senior Lecturer' ||
                            $user_profile->designation == 'Professor' ||
                            $user_profile->designation == 'Associate Professor' ||
                            $user_profile->designation == 'Assistant Professor')
                        <div class="leave-row">
                            <div class="leave-type">
                                <span class="material-icons"></span>
                                <span>Duty Leave</span>
                            </div>
                            <div class="leave-stats">
                                <div class="stat-box">
                                    <span class="stat-value">{{ $total_duty_leaves }}</span>
                                    <span class="stat-label">Total</span>
                                </div>
                                <div class="stat-box">
                                    <span class="stat-value">{{ $emp_duty_leaves }}</span>
                                    <span class="stat-label">Avail</span>
                                </div>
                                <div class="stat-box highlight">
                                    <span class="stat-value">{{ $total_duty_leaves - $emp_duty_leaves }}</span>
                                    <span class="stat-label">Balance</span>
                                </div>
                                <div class="stat-box warning">
                                    <span class="stat-value">{{ $emp_pending_duty_leaves }}</span>
                                    <span class="stat-label">Pending</span>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if ($total_compensatory_leaves > 0)
                        <div class="leave-row">
                            <div class="leave-type">
                                <span class="material-icons"></span>
                                <span>Compensatory</span>
                            </div>
                            <div class="leave-stats">
                                <div class="stat-box">
                                    <span class="stat-value">{{ $total_compensatory_leaves }}</span>
                                    <span class="stat-label">Total</span>
                                </div>
                                <div class="stat-box">
                                    <span class="stat-value">{{ $emp_compensatory_leaves }}</span>
                                    <span class="stat-label">Avail</span>
                                </div>
                                <div class="stat-box highlight">
                                    <span
                                        class="stat-value">{{ $total_compensatory_leaves - $emp_compensatory_leaves }}</span>
                                    <span class="stat-label">Balance</span>
                                </div>
                                <div class="stat-box warning">
                                    <span class="stat-value">{{ $emp_pending_compensatory_leaves }}</span>
                                    <span class="stat-label">Pending</span>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>



            <div class="modern-leave-card" data-aos="zoom-in">


                    <div class="card-header">
                        {{-- <div class="header-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" height="24" viewBox="0 -960 960 960" width="24">
                            <path
                                d="M200-200v-560h80v560h-80Zm160 0v-560h80v560h-80Zm160 0v-560h80v560h-80Zm160 0v-560h80v560h-80Z" />
                        </svg>
                    </div> --}}
                        <h3>Leave Apply Form</h3>
                        <div class="spacer"></div>
                    </div>
                    {{-- <h4 class="card-title">Leave Apply Form</h4> --}}
                    <!-- <h6 class="card-subtitle">Use default tab with class <code>customtab</code></h6> -->
                    <!-- Nav tabs -->
                    <!-- <ul class="nav nav-tabs customtab2" role="tablist">
                                    <li class="nav-item"> <a class="nav-link active" data-toggle="tab" href="#home7" role="tab" aria-selected="true"><span class="hidden-sm-up"><i class="ti-home"></i></span> <span class="hidden-xs-down">Single Leave Date</span></a> </li>
                                    <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#profile7" role="tab" aria-selected="false"><span class="hidden-sm-up"><i class="ti-user"></i></span> <span class="hidden-xs-down">Multiple Leave Dates</span></a> </li>
                                </ul> -->
                    <!-- Tab panes -->
                    <div class="tab-content">
                        <div class="tab-pane active" id="home7" role="tabpanel">
                            <div class="p-20">

                                <form class="form pt-3" method="post" enctype="multipart/form-data"
                                    action="{{ route('save-leave') }}">
                                    @CSRF
                                    <div class="row">

                                        <?php
                                        $casual_leaveB = $total_casual_leaves - $emp_casual_leaves;
                                        $earned_leaveB = $total_earned_leaves - $emp_earned_leaves;
                                        $compen_leaveB = $total_compensatory_leaves - $emp_compensatory_leaves;

                                        $emp_leaves = DB::table('employee_leaves_entitled')->select('*')->where('emp_id', $userid)->first();
                                        ?>

                                        {{-- <div class="col-md-4" >
                                            <div class="form-group">
                                                <!-- <label>Leave Type</label> -->
                                                <div class="input-group mb-3">

                                                    <div class="btn-group mt-3" data-toggle="buttons" role="group">
                                                        <label class="btn btn-outline btn-info btn-dark">
                                                            <div class="custom-control custom-radio">
                                                                <input type="radio" id="customRadio1" name="leave_type" value="Normal" class="custom-control-input" checked>
                                                                <label class="custom-control-label" for="customRadio1"> <i class="ti-check text-active" aria-hidden="true"></i> Normal Leave</label>
                                                            </div>
                                                        </label>
                                                        @if ($casual_leaveB != 0)
                                                            <label class="btn btn-outline btn-info btn-dark">
                                                                <div class="custom-control custom-radio">
                                                                    <input type="radio" id="customRadio2" name="leave_type" value="Short" class="custom-control-input">
                                                                    <label class="custom-control-label" for="customRadio2"> <i class="ti-check text-active" aria-hidden="true"></i> Short Leave</label>
                                                                </div>
                                                            </label>
                                                        @endif
                                                    </div>

                                                </div>
                                            </div>
                                        </div> --}}

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <!-- <label>Leave Type</label> -->
                                                <div class="input-group mb-3">

                                                    <div class="btn-group mt-3" data-toggle="buttons" role="group">
                                                        <label class="btn btn-outline btn-info btn-dark">
                                                            <div class="custom-control custom-radio">
                                                                <input type="radio" id="customRadio1" name="leave_type"
                                                                    value="Normal" class="custom-control-input" checked>
                                                                <label class="custom-control-label" for="customRadio1"> <i
                                                                        class="ti-check text-active"
                                                                        aria-hidden="true"></i> Normal Leave</label>
                                                            </div>
                                                        </label>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="control-label">Leave Category</label>
                                                <select id="leave_category" name="leave_category"
                                                    class="form-control custom-select" required>
                                                    <option value="">Choose a Category</option>
                                                    {{-- @foreach ($leave_category as $cat)
                                                    <option value="{{ $cat->leave_id }}">{{ $cat->leave_name }}</option>
                                                    @endforeach --}}

                                                    @if ($earned_leaveB == 0)
                                                        <option value="6" disabled>Earned Leave</option>
                                                    @else
                                                        <option value="6">Earned Leave</option>
                                                    @endif

                                                    @if ($casual_leaveB == 0)
                                                        <option value="8" disabled>Casual Leave</option>
                                                    @else
                                                        <option value="8">Casual Leave</option>
                                                    @endif

                                                    <option value="10">Without Pay</option>

                                                    {{--                                                    @if ($userprofile->designation == 'Lecturer' || $userprofile->designation == 'Junior Lecturer' || $userprofile->designation == 'Senior Lecturer' || $userprofile->designation == 'Professor' || $userprofile->designation == 'Associate Professor' || $userprofile->designation == 'Assistant Professor') --}}

                                                    {{--                                                    @if ($dutyBalance > $emp_pending_duty_leaves) --}}
                                                    @if (!empty($dutyBalance))
                                                        <option value="14">Official Duty</option>
                                                    @endif

                                                    @if ($compen_leaveB == 0)
                                                        <option value="17" disabled>Compensatory Leave</option>
                                                    @else
                                                        <option value="17">Compensatory Leave</option>
                                                    @endif

                                                    <?php
                                                    if($userinfo->gender=='Female' && $interval->y>=3 ){
                                                        ?>
                                                    <option value="2">Maternity Leave</option>
                                                    <?php
                                                    }
                                                    ?>

                                                    <?php
                                                    if($alreadyapp_hajj == 0){
                                                    if($interval->y>=5 ){
                                                        ?>
                                                    <option value="3">Hajj Leave(With Pay)</option>
                                                    <?php
                                                    }
                                                    }
                                                    ?>

                                                    <?php
                                                    if($alreadyapp_phd == 0){
                                                    if( $userinfo->category=="Teaching" && $userinfo->appointment_nature=="Confirm" && $interval->y>=3 ){
                                                        ?>
                                                    <option value="12">Study Leave PHD (With Pay)</option>
                                                    <?php
                                                    }
                                                    }
                                                    ?>

                                                    <?php
                                                    if($alreadyapp_master == 0){
                                                    if( $userinfo->category=="Teaching" && $userinfo->appointment_nature=="Confirm" && $interval->y>=3 ){
                                                        ?>
                                                    <option value="11">Study Leave Master's (With Pay)</option>
                                                    <?php
                                                    }
                                                    }
                                                    ?>

                                                    <?php
                                                    if( $userinfo->category=="Non Teaching" && $userinfo->appointment_nature=="Contract" || $userinfo->appointment_nature=="Probation" && $interval->y>=3 ){
                                                        ?>
                                                    <option value="1">Study Leave (Without Pay)</option>
                                                    <?php
                                                    }
                                                    ?>

                                                    <?php
                                                    if($emp_leaves->vacation == "Yes"){
                                                        ?>
                                                    <option value="16">Vacation</option>
                                                    <?php
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <label>Reason</label>
                                                <div class="input-group mb-3">

                                                    <input type="text" class="form-control" name="reason"
                                                        placeholder="Reason" aria-label="Reason"
                                                        aria-describedby="basic-addon11" required maxlength="100">
                                                </div>
                                            </div>
                                        </div>


                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Username</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="username"
                                                        placeholder="Username" aria-label="Username"
                                                        value="{{ $user_profile->emp_name }}"
                                                        aria-describedby="basic-addon11" readonly>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label>User ID</label>
                                                <div class="input-group mb-3">

                                                    <input type="text" class="form-control" name="user_id"
                                                        placeholder="User ID" aria-label="User ID"
                                                        value="{{ $user_profile->emp_id }}"
                                                        aria-describedby="basic-addon33" readonly>
                                                </div>
                                            </div>
                                            <div class="form-group d-none" id="journalnameinput">
                                                <label id="journalname">Official Duty Document</label>
                                                <input type="file" class="form-control" name="official_doc"
                                                    data-max-file-size="2M" accept="image/apng, image/jpeg">

                                            </div>
                                            {{-- <div class="form-group">
                                                <label>Time IN</label>
                                                <div class="input-group mb-3">
                                                    <input type="time" class="form-control" name="time_in" placeholder="Time IN" aria-label="Time IN" value="" aria-describedby="basic-addon33" readonly>
                                                </div>
                                            </div> --}}

                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1">Department</label>
                                                <div class="input-group mb-3">

                                                    <input type="text" class="form-control" name="department"
                                                        placeholder="Department" aria-label="Department"
                                                        value="{{ $department->department_name }}"
                                                        aria-describedby="basic-addon22" readonly>
                                                </div>
                                            </div>

                                            <div class="form-group" id="">
                                                <label>Days</label>
                                                <div class="input-group mb-3">

                                                    <input type="text" id="days" class="form-control"
                                                        name="days" placeholder="Days" aria-label="Days"
                                                        aria-describedby="basic-addon11" readonly>
                                                </div>
                                            </div>

                                            {{-- <div class="form-group">
                                                <label>Time OUT</label>
                                                <div class="input-group mb-3">
                                                    <input type="time" class="form-control" name="time_out" placeholder="Time OUT" aria-label="Time OUT" aria-describedby="basic-addon33" readonly>
                                                </div>
                                            </div> --}}
                                        </div>

                                        <div class="col-md-4">
                                            {{-- <div class="form-group" id="">
                                                <label>Reason</label>
                                                <div class="input-group mb-3">

                                                    <input type="text" class="form-control" name="reason" placeholder="Reason" aria-label="Reason" aria-describedby="basic-addon11" required>
                                                </div>
                                            </div> --}}

                                            <div class="form-group">
                                                <label for="exampleInputEmail1">Start Date</label>
                                                <div class="input-group mb-3">

                                                    <input type="date" id="startDate" class="form-control"
                                                        name="start_date" placeholder="Start Date"
                                                        aria-label="Start Date" aria-describedby="basic-addon22" required>
                                                </div>
                                            </div>

                                            <div class="form-group" id="eDate">
                                                <label for="exampleInputEmail1">End Date</label>
                                                <div class="input-group mb-3">

                                                    <input type="date" id="endDate" class="form-control"
                                                        name="end_date" placeholder="End Date" aria-label="End Date"
                                                        aria-describedby="basic-addon22">
                                                </div>
                                            </div>


                                        </div>

                                    </div>

                                    <button id="submitBtn" type="submit" class="btn btn-success d-lg-block m-l-1">Apply Leave</button>
                                </form>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>




@endsection


@section('script')
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            AOS.init({
                duration: 800,
                easing: 'ease-in-out',
                once: true
            });
        });
        $(document).ready(function() {

                    //Disable previous days
                    var dtToday = new Date();

                    var month = dtToday.getMonth() + 1;
                    var day = dtToday.getDate() - 4;
                    var year = dtToday.getFullYear();
                    if (month < 10) month = '0' + month.toString();
                    if (day < 10) day = '0' + day.toString();
                    var maxDate = year + '-' +
                        month + '-' +
                        day; //alert(maxDate); $('#startDate').attr('min', maxDate); $('#endDate').attr('min', maxDate);
                    $("#leave_category").on('change', function() {
                            if (this.value == "14") {
                                $('#journalnameinput').removeClass('d-none');
                                $("[name='official_doc' ]").attr('required', true);
                                $('input[name=official_doc]').val('');
                                $('input[name=start_date]').val('');
                            } else {
                                $('#journalnameinput').addClass('d-none');
                                $("[name='official_doc']
                                    ").removeAttr('required'); $('#start_date').removeClass('d-none'); $(" [name =
                                        'start_date'
                                    ]
                                    ").attr('required',true);
                                }
                            })
                    }); $("#endDate").on('change', function() {
                    var fromdate = $("#startDate").val();
                    var
                        todate = $("#endDate").val();
                    if ((fromdate == "")) {
                        alert("Please enter start date");
                        $('#endDate').val('');
                        return
                        false
                    }
                    var dt1 = new Date(fromdate);
                    var dt2 = new Date(todate);
                    var time_difference = dt2.getTime() - dt1.getTime();
                    var
                        result = time_difference / (1000 * 60 * 60 * 24) + 1;
                    if (result <= 0) {
                        alert('Please select proper dates.');
                        $("#startDate").val('');
                        $("#endDate").val('');
                        $("#days").val('');
                        return false;
                    }
                    $("#days").val(result);
                }); $("#startDate").on('change', function() {
                    var fromdate = $("#startDate").val();
                    var todate = $("#endDate").val();
                    if (
                        todate != "") {
                        if ((fromdate == "")) {
                            alert("Please enter start date");
                            $('#endDate').val('');
                            return false
                        }
                        var
                            dt1 = new Date(fromdate);
                        var dt2 = new Date(todate);
                        var time_difference = dt2.getTime() - dt1.getTime();
                        var
                            result = time_difference / (1000 * 60 * 60 * 24) + 1;
                        if (result <= 0) {
                            alert('Please select proper dates.');
                            $("#startDate").val('');
                            $("#endDate").val('');
                            $("#days").val('');
                            return false;
                        }
                        $("#days").val(result);
                    }
                }); $('input:radio[name="leave_type" ]').on('change', function() {
                    if ($(this).is(':checked') && $(this).val() == 'Normal') {
                        $("#eDate").show();
                        $('#leave_category').prop('selectedIndex', 0);
                    } else {
                        $("#eDate").hide();
                        $('#leave_category' + ' option[value="8"]').prop('selected', true);
                    }
                });
    </script>
@endsection
