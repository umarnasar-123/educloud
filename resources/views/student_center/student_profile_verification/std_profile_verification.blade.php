@extends('layout.main')
@section('title', 'Student Profile Verification List')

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

        /* Alert Messages */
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
            display: none;
        }

        /* Main Card */
        .main-card {
            background: white;
            border-radius: 16px;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            margin-bottom: 30px;
            transition: var(--transition);
            border-left: 4px solid var(--primary);
            transform: translateY(0);
        }

        .main-card:hover {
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

        .main-card:hover .card-header-modern::before {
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

        .main-card:hover .card-header-icon {
            transform: rotate(10deg) scale(1.1);
            background: rgba(255, 255, 255, 0.3);
        }

        .card-header-icon i {
            font-size: 20px;
            color: white;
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

        .badge-primary-modern {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(67, 97, 238, 0.3);
        }

        .badge-success-modern {
            background: linear-gradient(135deg, var(--success) 0%, #00a8cc 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(76, 201, 240, 0.3);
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

        /* Faculty Badge */
        .faculty-badge {
            background: linear-gradient(135deg, var(--warning) 0%, #f9c74f 100%);
            color: white;
            padding: 8px 20px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.8rem;
            position: relative;
            display: inline-block;
            box-shadow: 0 4px 15px rgba(248, 150, 30, 0.3);
        }

        .faculty-badge::after {
            content: '';
            position: absolute;
            top: 50%;
            right: 10px;
            transform: translateY(-50%);
            width: 0;
            height: 0;
            border-left: 6px solid white;
            border-top: 4px solid transparent;
            border-bottom: 4px solid transparent;
        }

        /* Status Labels */
        .status-label {
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-pending {
            background: linear-gradient(135deg, var(--warning) 0%, #f9c74f 100%);
            color: white;
        }

        .status-approved {
            background: linear-gradient(135deg, var(--success) 0%, #00a8cc 100%);
            color: white;
        }

        /* Button Styles */
        .btn-modern {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            border: none;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            position: relative;
            overflow: hidden;
            font-size: 0.85rem;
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

        .btn-success-modern {
            background: linear-gradient(135deg, var(--success) 0%, #00a8cc 100%);
        }

        .btn-success-modern:hover {
            background: linear-gradient(135deg, #00a8cc 0%, var(--success) 100%);
        }

        .btn-warning-modern {
            background: linear-gradient(135deg, var(--warning) 0%, #f9c74f 100%);
        }

        .btn-warning-modern:hover {
            background: linear-gradient(135deg, #f9c74f 0%, var(--warning) 100%);
        }

        .btn-disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none !important;
        }

        .btn-disabled:hover {
            transform: none !important;
        }

        /* Attachment Styles */
        .attachment-container {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .attachment-item {
            position: relative;
            transition: var(--transition);
        }

        .attachment-item:hover {
            transform: translateY(-3px);
        }

        .attachment-icon {
            width: 50px;
            height: 50px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            transition: var(--transition);
        }

        .attachment-pdf {
            background: linear-gradient(135deg, var(--danger) 0%, #c53030 100%);
        }

        .attachment-image {
            background: linear-gradient(135deg, var(--success) 0%, #00a8cc 100%);
        }

        .attachment-tooltip {
            position: absolute;
            bottom: 100%;
            left: 50%;
            transform: translateX(-50%);
            background: var(--dark);
            color: white;
            padding: 5px 10px;
            border-radius: 6px;
            font-size: 0.75rem;
            white-space: nowrap;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            z-index: 1000;
        }

        .attachment-item:hover .attachment-tooltip {
            opacity: 1;
            visibility: visible;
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

            .attachment-container {
                justify-content: center;
            }
        }

        @media (max-width: 576px) {
            .modern-header {
                padding: 20px;
            }

            .card-body-modern {
                padding: 20px;
            }

            .btn-modern {
                padding: 8px 16px;
                font-size: 0.8rem;
            }

            .badge-modern {
                padding: 6px 12px;
                font-size: 0.75rem;
            }
        }
    </style>

    <div class="container-fluid py-4">
        <!-- Modern Header Section -->
        <div class="modern-header" data-aos="fade-down">
            <div class="header-content">
                <div class="page-title-section">
                    <h4>Student Profile Verification</h4>
                    <p class="page-subtitle">Verify and approve student profiles for enrollment</p>
                </div>
                <div class="breadcrumb-section">
                    <nav class="modern-breadcrumb">
                        <a href="{{ route('dashboard') }}" class="breadcrumb-item">
                            <i class="material-icons-round">home</i>
                            <span>Home</span>
                        </a>
                        <span class="breadcrumb-separator">/</span>
                        <span class="breadcrumb-item active">Profile Verification</span>
                    </nav>
                </div>
            </div>
        </div>

        <!-- Success Message Alert -->
        <div class="alert-success-modern" id="message_alert">
            <i class="material-icons-round">check_circle</i>
            <span id="message_text"></span>
        </div>

        <!-- Main Content Card -->
        <div class="main-card" data-aos="fade-up">
            <div class="card-header-modern">
                <div class="card-header-content">
                    <div class="card-header-icon">
                        <i class="material-icons-round">verified_user</i>
                    </div>
                    <div>
                        <h3 class="card-title-modern">Student Profile Verification List</h3>
                        <p class="card-subtitle-modern">Pending student profiles awaiting verification and approval</p>
                    </div>
                </div>
            </div>

            <div class="card-body-modern">
                <div class="table-responsive">
                    <table class="table-modern" id="verification-table">
                        <thead>
                            <tr>
                                <th>S.No</th>
                                <th style="min-width: 132px;">Student ID</th>
                                <th>Student Name</th>
                                <th>Father Name</th>
                                <th>CNIC</th>
                                <th>Program</th>
                                <th>Faculty</th>
                                <th>Attachments</th>
                                <th>Faculty Status</th>
                                <th>Faculty Verification</th>
                                <th>Academics Status</th>
                                <th>Academics Verification</th>
                                <th>Create Enrollment</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($std_data as $row => $val)
                                <tr>
                                    <td>{{ ++$row }}</td>
                                    <td>
                                        <span class="badge-modern badge-primary-modern">
                                            <i class="material-icons-round" style="font-size: 14px;">badge</i>
                                            {{ $val->student_id }}
                                        </span>
                                    </td>
                                    <td style="font-weight: 600; color: var(--dark);">{{ $val->student_name }}</td>
                                    <td>{{ $val->father_name }}</td>
                                    <td>{{ isset($val->student_nic) ? $val->student_nic : '-' }}</td>
                                    <td>{{ $val->program_short_name }}</td>
                                    <td>
                                        <span class="faculty-badge">
                                            {{ $val->faculty_short_name }}
                                        </span>
                                    </td>
                                    <td>
                                        @php
                                            if (isset($val->student_id)) {
                                                $std_attachments_get = DB::table('students_enrollment')
                                                    ->where('student_id', $val->student_id)
                                                    ->first();
                                                $std_attachments_get = fetchLowercaseResults($std_attachments_get);
                                            }
                                        @endphp

                                        @if (isset($std_attachments_get->attachments) && isset($std_attachments_get))
                                            @php
                                                $attachments = json_decode($std_attachments_get->attachments);
                                            @endphp

                                            <div class="attachment-container">
                                                @foreach ($attachments as $item)
                                                    @php
                                                        $extension = explode('.', $item);
                                                    @endphp

                                                    <div class="attachment-item">
                                                        @if (strcmp($extension[1], 'pdf') !== 0)
                                                            <a href="{{ url('/') . '/public/students/university/' . $val->student_id . '/' . $item }}"
                                                                target="_blank" class="attachment-icon attachment-image">
                                                                <i class="material-icons-round">image</i>
                                                            </a>
                                                        @else
                                                            <a href="{{ url('/') . '/public/students/university/' . $val->student_id . '/' . $item }}"
                                                                target="_blank" class="attachment-icon attachment-pdf">
                                                                <i class="material-icons-round">picture_as_pdf</i>
                                                            </a>
                                                        @endif
                                                        <div class="attachment-tooltip">
                                                            {{ $item }}
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @else
                                            <span style="color: var(--gray); font-style: italic;">No attachments</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($val->faculty_status == 'Pending')
                                            <span id="status_{{ $val->student_id }}" class="status-label status-pending">
                                                <i class="material-icons-round"
                                                    style="font-size: 14px; vertical-align: middle;">schedule</i>
                                                {{ $val->faculty_status }}
                                            </span>
                                        @else
                                            <span class="status-label status-approved">
                                                <i class="material-icons-round"
                                                    style="font-size: 14px; vertical-align: middle;">check_circle</i>
                                                {{ $val->faculty_status }}
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        @if ($dept != 'Academic')
                                            @if ($val->faculty_status == 'Pending')
                                                <button id="{{ $val->student_id }}"
                                                    onclick="std_verify_fun('{{ $val->student_id }}')"
                                                    class="btn-modern btn-warning-modern">
                                                    <i class="material-icons-round" style="font-size: 16px;">verified</i>
                                                    Verify
                                                </button>
                                            @else
                                                <button class="btn-modern btn-success-modern btn-disabled">
                                                    <i class="material-icons-round"
                                                        style="font-size: 16px;">check_circle</i>
                                                    Verified
                                                </button>
                                            @endif
                                        @else
                                            <span style="color: var(--gray); font-style: italic;">N/A</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($val->acad_status == 'Pending')
                                            <span id="ad_status_{{ $val->student_id }}"
                                                class="status-label status-pending">
                                                <i class="material-icons-round"
                                                    style="font-size: 14px; vertical-align: middle;">schedule</i>
                                                {{ $val->acad_status }}
                                            </span>
                                        @else
                                            <span class="status-label status-approved">
                                                <i class="material-icons-round"
                                                    style="font-size: 14px; vertical-align: middle;">check_circle</i>
                                                {{ $val->acad_status }}
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        @if ($dept == 'Academic')
                                            @if ($val->acad_status == 'Pending')
                                                <button id="ad_{{ $val->student_id }}"
                                                    onclick="std_verify_acad_fun('{{ $val->student_id }}')"
                                                    class="btn-modern btn-warning-modern">
                                                    <i class="material-icons-round" style="font-size: 16px;">verified</i>
                                                    Verify
                                                </button>
                                            @else
                                                <button class="btn-modern btn-success-modern btn-disabled">
                                                    <i class="material-icons-round"
                                                        style="font-size: 16px;">check_circle</i>
                                                    Verified
                                                </button>
                                            @endif
                                        @else
                                            <span style="color: var(--gray); font-style: italic;">N/A</span>
                                        @endif
                                    </td>
                                    <td>
                                        <button class="btn-modern">
                                            <i class="material-icons-round" style="font-size: 16px;">person_add</i>
                                            Create Enrollment
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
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

        // DataTable initialization
        $(document).ready(function() {
            $('#verification-table').DataTable({
                responsive: false,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                pageLength: 25,
                order: [],
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search students...",
                    paginate: {
                        next: '<i class="material-icons-round">chevron_right</i>',
                        previous: '<i class="material-icons-round">chevron_left</i>'
                    }
                }
            });

            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass(
                'btn-modern mr-1');
        });

        // CSRF Token Setup
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // Faculty Verification Function
        function std_verify_fun(student_id) {
            const button = $("#" + student_id);
            const statusSpan = $("#status_" + student_id);

            // Show loading state
            button.html('<i class="material-icons-round">hourglass_empty</i> Verifying...');
            button.prop("disabled", true);

            $.ajax({
                url: "{{ route('std-profile-verify_faculty_status') }}",
                type: "POST",
                data: {
                    student_id: student_id
                },
                success: function(data) {
                    if (data.message == "Status update successfully !") {
                        // Update button
                        button.html('<i class="material-icons-round">check_circle</i> Verified');
                        button.removeClass('btn-warning-modern');
                        button.addClass('btn-success-modern btn-disabled');

                        // Update status
                        statusSpan.html(
                            '<i class="material-icons-round" style="font-size: 14px; vertical-align: middle;">check_circle</i> Approved'
                            );
                        statusSpan.removeClass('status-pending');
                        statusSpan.addClass('status-approved');

                        // Show success message
                        showSuccessMessage(data.message);
                    }
                },
                error: function(xhr, status, error) {
                    // Reset button on error
                    button.html('<i class="material-icons-round">verified</i> Verify');
                    button.prop("disabled", false);

                    // Show error message
                    showErrorMessage("Verification failed. Please try again.");
                }
            });
        }

        // Academic Verification Function
        function std_verify_acad_fun(student_id) {
            const button = $("#ad_" + student_id);
            const statusSpan = $("#ad_status_" + student_id);

            // Show loading state
            button.html('<i class="material-icons-round">hourglass_empty</i> Verifying...');
            button.prop("disabled", true);

            $.ajax({
                url: "{{ route('std-profile-verify_acad_status') }}",
                type: "POST",
                data: {
                    student_id: student_id
                },
                success: function(data) {
                    if (data.message == "Status update successfully !") {
                        // Update button
                        button.html('<i class="material-icons-round">check_circle</i> Verified');
                        button.removeClass('btn-warning-modern');
                        button.addClass('btn-success-modern btn-disabled');

                        // Update status
                        statusSpan.html(
                            '<i class="material-icons-round" style="font-size: 14px; vertical-align: middle;">check_circle</i> Approved'
                            );
                        statusSpan.removeClass('status-pending');
                        statusSpan.addClass('status-approved');

                        // Show success message
                        showSuccessMessage(data.message);
                    }
                },
                error: function(xhr, status, error) {
                    // Reset button on error
                    button.html('<i class="material-icons-round">verified</i> Verify');
                    button.prop("disabled", false);

                    // Show error message
                    showErrorMessage("Verification failed. Please try again.");
                }
            });
        }

        // Show Success Message
        function showSuccessMessage(message) {
            const alert = $("#message_alert");
            const messageText = $("#message_text");

            messageText.text(message);
            alert.fadeIn(300);

            setTimeout(function() {
                alert.fadeOut(300);
            }, 5000);
        }

        // Show Error Message (using Toastr)
        function showErrorMessage(message) {
            toastr.error(message, 'Error', {
                closeButton: true,
                progressBar: true,
                positionClass: "toast-top-right",
                timeOut: 5000
            });
        }

        $(document).ready(function() {

            $('.table-modern').each(function() {
                if ($(this).css('width')) {
                    $(this).css('width', '');
                }
            });

            setInterval(function() {
                $('.table-modern').each(function() {
                    if ($(this).css('width')) {
                        $(this).css('width', '');
                    }
                });
            }, 1000);

            $('.table-modern tbody tr').hover(
                function() {
                    $(this).css('transform', 'translateX(8px)');
                },
                function() {
                    $(this).css('transform', 'translateX(0)');
                }
            );
        });
    </script>
@endsection
