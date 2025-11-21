@extends('layout.main')
@section('title', 'Issuing General Voucher')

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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <style>
        :root {
            --primary: #4361ee;
            --primary-light: #4895ef;
            --secondary: #3f37c9;
            --accent: #f72585;
            --dark: #1a1a2e;
            --light: #f8f9fa;
            --success: #00c282;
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
            background: linear-gradient(135deg, var(--success) 0%, var(--primary) 100%);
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
            color: var(--success);
            background: rgba(0, 194, 130, 0.1);
            transform: translateX(5px);
        }

        .breadcrumb-separator {
            color: var(--gray);
            font-size: 0.8rem;
            transition: var(--transition);
        }

        .breadcrumb-item.active {
            color: var(--success);
            font-weight: 500;
            background: rgba(0, 194, 130, 0.1);
        }

        /* Main Card Styling */
        .main-card-modern {
            background: white;
            border-radius: 16px;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            margin-bottom: 30px;
            transition: var(--transition);
            border-left: 4px solid var(--success);
            transform: translateY(0);
        }

        .main-card-modern:hover {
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

        .main-card-modern:hover .card-header-modern::before {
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

        .main-card-modern:hover .card-header-icon {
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
            border-color: var(--success);
            box-shadow: 0 0 0 3px rgba(0, 194, 130, 0.1);
            outline: none;
            transform: translateY(-2px);
            background: linear-gradient(white, white) padding-box,
                linear-gradient(135deg, var(--success), var(--primary)) border-box;
            border: 2px solid transparent;
        }

        .form-control-modern:hover {
            border-color: var(--success);
            transform: translateY(-1px);
        }

        .form-label-modern {
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 8px;
            display: block;
            font-size: 0.9rem;
            transition: var(--transition);
        }

        .form-group-modern {
            margin-bottom: 20px;
            position: relative;
            animation: slideInUp 0.5s ease-out;
        }

        .form-group-modern:focus-within .form-label-modern {
            color: var(--success);
            transform: translateX(5px);
        }

        /* Button Styling */
        .btn-modern {
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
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
            background: linear-gradient(135deg, #00a8cc 0%, var(--success) 100%);
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 8px 25px rgba(0, 194, 130, 0.3);
        }

        .btn-modern:active {
            transform: translateY(-1px) scale(1);
        }

        .btn-outline-modern {
            background: transparent;
            border: 2px solid var(--success);
            color: var(--success);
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

        .btn-outline-modern:hover {
            background: var(--success);
            color: white;
            transform: translateY(-2px) scale(1.05);
            box-shadow: 0 4px 15px rgba(0, 194, 130, 0.3);
        }

        /* Info Section */
        .info-section-modern {
            background: rgba(0, 194, 130, 0.1);
            border-left: 4px solid var(--success);
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 25px;
            animation: slideInFromLeft 0.6s ease-out;
        }

        /* Table Styling */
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
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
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
            box-shadow: 0 4px 12px rgba(0, 194, 130, 0.1);
        }

        /* Student Search Styling */
        .student-search-container {
            position: relative;
        }

        .student-search-preview {
            background: #f8f9fa;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            padding: 12px 15px;
            font-weight: 600;
            color: var(--success);
            min-height: 46px;
            display: flex;
            align-items: center;
            transition: var(--transition);
            margin-top: 10px;
        }

        .student-search-preview:hover {
            border-color: var(--success);
            background: white;
            transform: translateY(-1px);
        }

        /* Date Input Group */
        .input-group-modern {
            position: relative;
        }

        .input-group-modern .form-control-modern {
            padding-right: 40px;
        }

        .date-icon {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--success);
            pointer-events: none;
            z-index: 5;
        }

        /* Amount Total Styling */
        .amount-total {
            font-weight: 600;
            font-size: 1.2rem;
            color: var(--success);
            background: rgba(0, 194, 130, 0.1);
            padding: 10px 15px;
            border-radius: 8px;
            border-left: 4px solid var(--success);
        }

        /* Alert Styling */
        .alert-success-modern {
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
            color: white;
            padding: 15px 20px;
            border-radius: 12px;
            margin: 20px 0;
            border: none;
            animation: bounceIn 0.6s ease-out;
            box-shadow: 0 4px 15px rgba(0, 194, 130, 0.3);
        }

        .alert-danger-modern {
            background: linear-gradient(135deg, var(--danger) 0%, #c53030 100%);
            color: white;
            padding: 15px 20px;
            border-radius: 12px;
            margin: 20px 0;
            border: none;
            animation: shake 0.6s ease-out;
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
            0%, 100% { transform: translateX(0); }
            10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
            20%, 40%, 60%, 80% { transform: translateX(5px); }
        }

        /* Select2 Customization */
        .select2-container--default .select2-selection--single {
            border: 2px solid #e9ecef;
            border-radius: 8px;
            padding: 8px 12px;
            height: auto;
            transition: var(--transition);
        }

        .select2-container--default .select2-selection--single:focus {
            border-color: var(--success);
            box-shadow: 0 0 0 3px rgba(0, 194, 130, 0.1);
            outline: none;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 100%;
            right: 8px;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .modern-header {
                padding: 20px;
            }

            .header-content {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .card-body-modern {
                padding: 20px;
            }

            .page-title-section h4 {
                font-size: 1.4rem;
            }
        }

        @media (max-width: 576px) {
            .modern-header {
                padding: 15px;
            }

            .card-body-modern {
                padding: 15px;
            }
        }

        /* Stagger Animation */
        .stagger-animation > * {
            opacity: 0;
            animation: fadeInUp 0.6s ease-out forwards;
        }

        .stagger-animation > *:nth-child(1) { animation-delay: 0.1s; }
        .stagger-animation > *:nth-child(2) { animation-delay: 0.2s; }
        .stagger-animation > *:nth-child(3) { animation-delay: 0.3s; }
        .stagger-animation > *:nth-child(4) { animation-delay: 0.4s; }
        .stagger-animation > *:nth-child(5) { animation-delay: 0.5s; }
    </style>

    <div class="container-fluid py-4">
        <!-- Modern Header Section -->
        <div class="modern-header" data-aos="fade-down">
            <div class="header-content">
                <div class="page-title-section">
                    <h4>Issuing General Voucher</h4>
                    <p class="page-subtitle">Issue bank vouchers for general student payments</p>
                </div>
                <div class="breadcrumb-section">
                    <nav class="modern-breadcrumb">
                        <a href="{{ route('dashboard') }}" class="breadcrumb-item">
                            <i class="material-icons-round">home</i>
                            <span>Home</span>
                        </a>
                        <span class="breadcrumb-separator">/</span>
                        <span class="breadcrumb-item active">Issuing General Voucher</span>
                    </nav>
                </div>
            </div>
        </div>

        <!-- Alert Messages -->
        <div class="row">
            <div class="col-12">
                @if (session()->has('status'))
                    <div class="alert-success-modern" data-aos="fade-down">
                        <i class="material-icons-round" style="vertical-align: middle; margin-right: 8px;">check_circle</i>
                        {{ session()->get('status') }}
                    </div>
                @endif

                @if (session()->has('errors'))
                    <div class="alert-danger-modern" data-aos="fade-down">
                        <i class="material-icons-round" style="vertical-align: middle; margin-right: 8px;">error</i>
                        {{ session()->get('errors') }}
                    </div>
                @endif
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="main-card-modern" data-aos="fade-up">
                    <div class="card-header-modern">
                        <div class="card-header-content">
                            <div class="card-header-icon">
                                <i class="material-icons-round">receipt_long</i>
                            </div>
                            <div>
                                <h3 class="card-title-modern">General Voucher Management</h3>
                                <p class="card-subtitle-modern">Issue bank vouchers for verification fees, degree fees, and other general payments</p>
                            </div>
                        </div>
                    </div>

                    <div class="card-body-modern">
                        <!-- Info Section -->
                        <div class="info-section-modern" data-aos="fade-up">
                            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 8px;">
                                <i class="material-icons-round" style="color: var(--success);">info</i>
                                <strong style="color: var(--dark);">Important Information</strong>
                            </div>
                            <p style="margin: 0; color: var(--gray); font-size: 0.9rem;">
                                This page is used to issue a bank voucher to student against his/her general amount which is not part of any ledger.
                                Like Verification Fee, Degree Fee etc.
                            </p>
                        </div>

                        <div class="row">
                            <!-- Voucher Form Section -->
                            <div class="col-md-6">
                                <div class="t-Region t-Region--hiddenOverflow t-Form--slimPadding t-Form--stretchInputs">
                                    <div class="t-Region-bodyWrap">
                                        <form action="{{ route('general-voucher-store') }}" method="post">
                                            @csrf
                                            <div class="t-Region-body">
                                                <div class="container stagger-animation">
                                                    <!-- Project Selection -->
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="form-group-modern">
                                                                <label class="form-label-modern">
                                                                    <i class="material-icons-round" style="font-size: 16px; vertical-align: middle;">business</i>
                                                                    Project <span class="requiredstarcolor">*</span>
                                                                </label>
                                                                <select class="form-control-modern" onchange="getBank();" required id="project_id" name="project_id">
                                                                    <option value="">--- Choose ---</option>
                                                                    @foreach ($project_id as $key => $project)
                                                                        <option value="{{ $project->project_id }}">
                                                                            {{ $project->project }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Faculty Selection -->
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="form-group-modern">
                                                                <label class="form-label-modern">
                                                                    <i class="material-icons-round" style="font-size: 16px; vertical-align: middle;">school</i>
                                                                    Faculty
                                                                </label>
                                                                <select id="faculty_id" name="faculty_id" class="form-control-modern" size="1" onchange="getDept();">
                                                                    <option value="" selected="selected"></option>
                                                                    @foreach ($faculty_id as $faculty_ids)
                                                                        <option value="{{ $faculty_ids->faculty_id }}">
                                                                            {{ $faculty_ids->faculty }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                                <div id="searchError" class="alert-danger"></div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Department Selection -->
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="form-group-modern">
                                                                <label class="form-label-modern">
                                                                    <i class="material-icons-round" style="font-size: 16px; vertical-align: middle;">corporate_fare</i>
                                                                    Department
                                                                </label>
                                                                <select id="department" name="department" class="form-control-modern" size="1">
                                                                    <option value="" selected="selected"></option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Bank Selection -->
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="form-group-modern">
                                                                <label class="form-label-modern">
                                                                    <i class="material-icons-round" style="font-size: 16px; vertical-align: middle;">account_balance</i>
                                                                    Bank ID
                                                                </label>
                                                                <select id="bank_id" name="bank_id" class="form-control-modern">
                                                                    <option value="" selected="selected"></option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Payment Method -->
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="form-group-modern">
                                                                <label class="form-label-modern">
                                                                    <i class="material-icons-round" style="font-size: 16px; vertical-align: middle;">payment</i>
                                                                    Payment Method
                                                                </label>
                                                                <select id="payment_method" name="payment_method" class="form-control-modern" size="1">
                                                                    <option value="Voucher" selected="selected">Voucher</option>
                                                                    <option value="Cash">Cash</option>
                                                                    <option value="Pay Order">Pay Order</option>
                                                                    <option value="Cheque">Cheque</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Instrument Details -->
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="form-group-modern">
                                                                <label class="form-label-modern">
                                                                    <i class="material-icons-round" style="font-size: 16px; vertical-align: middle;">description</i>
                                                                    Instrument No
                                                                </label>
                                                                <input type="text" id="instrument_no" name="instrument_no" class="form-control-modern" value="" size="25" maxlength="4000">
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Bank Name -->
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="form-group-modern">
                                                                <label class="form-label-modern">
                                                                    <i class="material-icons-round" style="font-size: 16px; vertical-align: middle;">account_balance_wallet</i>
                                                                    Bank
                                                                </label>
                                                                <input type="text" id="instrument_bank" name="instrument_bank" class="form-control-modern" value="" size="10" maxlength="4000">
                                                                <div id="searchError" class="alert-danger"></div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Date Selection -->
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="form-group-modern">
                                                                <label class="form-label-modern">
                                                                    <i class="material-icons-round" style="font-size: 16px; vertical-align: middle;">event</i>
                                                                    Issue Date
                                                                </label>
                                                                <div class="input-group-modern">
                                                                    <input type="text" name="issue_date" id="check_month_range_to" class="form-control-modern date-input" value="{{ date('d-M-y') }}">
                                                                    <i class="material-icons-round date-icon">calendar_today</i>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-6">
                                                            <div class="form-group-modern">
                                                                <label class="form-label-modern">
                                                                    <i class="material-icons-round" style="font-size: 16px; vertical-align: middle;">event_available</i>
                                                                    Due Date
                                                                </label>
                                                                <div class="input-group-modern">
                                                                    <input type="text" name="due_date" id="check_month_range_from" class="form-control-modern date-input" value="{{ date('d-M-y', strtotime('+7 days')) }}">
                                                                    <i class="material-icons-round date-icon">calendar_today</i>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Student Search - CRITICAL: Preserved exactly as original -->
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="form-group-modern">
                                                                <label class="form-label-modern">
                                                                    <i class="material-icons-round" style="font-size: 16px; vertical-align: middle;">person_search</i>
                                                                    Student ID <span class="requiredstarcolor">*</span>
                                                                </label>
                                                                <div class="student-search-container">
                                                                    <input type="text" id="student_search" class="form-control-modern" placeholder="Search for a student">
                                                                    <input type="hidden" id="selected_student_id" name="student_id">
                                                                    <input type="text" id="selected_student" name="search_student_id" class="student-search-preview" placeholder="Selected student details will appear here" readonly>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- General Remarks -->
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="form-group-modern">
                                                                <label class="form-label-modern">
                                                                    <i class="material-icons-round" style="font-size: 16px; vertical-align: middle;">notes</i>
                                                                    General Remarks
                                                                </label>
                                                                <input type="text" id="general_remark" name="general_remark" class="form-control-modern">
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Account Details Table -->
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="form-group-modern">
                                                                <label class="form-label-modern">
                                                                    <i class="material-icons-round" style="font-size: 16px; vertical-align: middle;">list_alt</i>
                                                                    Account Details
                                                                </label>
                                                                <table id="tblSaleInvoice" class="table-modern" style="text-align: center;">
                                                                    <thead>
                                                                        <tr align="center">
                                                                            <td style="width: 300px;font-weight: 700;">Account</td>
                                                                            <td style="width: 120px;font-weight: 700;">Amount</td>
                                                                            <td style="width: 100px;font-weight: 700;">Actions</td>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        <tr id="grid_row_1" data-row_id="1">
                                                                            <td>
                                                                                <select class="form-control-modern" required id="account_1" name="student_detail[1][account]">
                                                                                    <option value="" selected="selected"></option>
                                                                                    @foreach ($account as $accounts)
                                                                                        <option value="{{ $accounts->detail_account_id }}">
                                                                                            {{ $accounts->detail_account_title }}
                                                                                        </option>
                                                                                    @endforeach
                                                                                </select>
                                                                            </td>
                                                                            <td>
                                                                                <input style="min-width: 100px;" type="number" class="form-control-modern fpDecimal amount-input" name="student_detail[1][amount]" id="amount_1" value="" />
                                                                            </td>
                                                                            <td>
                                                                                <a onclick="removeRow(this);" title="Remove" class="btn-outline-modern" href="javascript:void(0);" style="font-size: 12px; padding: 6px 12px;">
                                                                                    <i class="material-icons-round" style="font-size: 14px;">delete</i>
                                                                                    Remove
                                                                                </a>
                                                                            </td>
                                                                        </tr>
                                                                    </tbody>
                                                                    <tfoot>
                                                                        <tr>
                                                                            <td colspan="2" style="text-align: right; font-weight: 600;">Total Amount:</td>
                                                                            <td style="text-align: left;">
                                                                                <span class="amount-total" id="total-amount">0</span>
                                                                            </td>
                                                                        </tr>
                                                                    </tfoot>
                                                                </table>
                                                                <div style="margin-top: 10px;">
                                                                    <a id="btnAddGrid" class="btn-modern" href="javascript:void(0);" style="font-size: 14px; padding: 8px 16px;">
                                                                        <i class="material-icons-round" style="font-size: 16px;">add_circle</i>
                                                                        Add Row
                                                                    </a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Submit Button -->
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="form-group-modern" style="text-align: right; margin-top: 25px;">
                                                                <button type="submit" name="submit" class="btn-modern generatebtn" style="padding: 12px 30px;">
                                                                    <i class="material-icons-round" style="font-size: 18px;">receipt_long</i>
                                                                    Generate Voucher
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <!-- Voucher History Section -->
                            <div class="col-md-6">
                                <div class="main-card-modern" data-aos="fade-up" data-aos-delay="200">
                                    <div class="card-header-modern">
                                        <div class="card-header-content">
                                            <div class="card-header-icon">
                                                <i class="material-icons-round">history</i>
                                            </div>
                                            <div>
                                                <h3 class="card-title-modern">Voucher History</h3>
                                                <p class="card-subtitle-modern">Your issued bank vouchers history</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body-modern">
                                        <form action="{{ route('general-voucher-list') }}" method="get">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="form-group-modern">
                                                        <label class="form-label-modern">
                                                            <i class="material-icons-round" style="font-size: 16px; vertical-align: middle;">search</i>
                                                            Search Vouchers
                                                        </label>
                                                        <div class="input-group-modern">
                                                            <input type="text" class="form-control-modern" name="searchstudents" pattern="^[0-9-( )]+$" id="searchstudents" value="{{ isset($std_id) ? $std_id : '' }}" placeholder="Search by Student ID / Voucher No / Instrument No">
                                                            <i class="material-icons-round date-icon">search</i>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>

                                        <div class="row mt-4">
                                            <div class="col-md-12">
                                                <div class="table-responsive">
                                                    <table id="example23" class="table-modern display nowrap table-hover table-striped table-bordered" cellspacing="0" width="100%">
                                                        <thead>
                                                            <tr class="bg-success text-white">
                                                                <th>Print</th>
                                                                <th>Voucher No</th>
                                                                <th>Status</th>
                                                                <th>Payment Method</th>
                                                                <th>Student ID</th>
                                                                <th>Issue Date</th>
                                                                <th>Due Date</th>
                                                                <th>Amount</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach ($voucher_list as $key => $val)
                                                                <tr>
                                                                    <td>
                                                                        <a href="{{ url('/studentcenter/vouchers') . '/' . encrypt($val->voucher_no) }}/General" class="btn-outline-modern" target="_blank" style="font-size: 12px; padding: 6px 12px;">
                                                                            <i class="material-icons-round" style="font-size: 14px;">print</i>
                                                                            Print
                                                                        </a>
                                                                    </td>
                                                                    <td>{{ $val->voucher_no }}</td>
                                                                    <td>
                                                                        <span style="padding: 4px 8px; border-radius: 12px; font-size: 0.75rem; font-weight: 500;
                                                                            background: {{ $val->status == 'Active' ? 'rgba(0, 194, 130, 0.1)' : 'rgba(239, 35, 60, 0.1)' }};
                                                                            color: {{ $val->status == 'Active' ? 'var(--success)' : 'var(--danger)' }};">
                                                                            {{ $val->status }}
                                                                        </span>
                                                                    </td>
                                                                    <td>{{ $val->payment_method }}</td>
                                                                    <td><strong>{{ $val->student_id }}</strong></td>
                                                                    <td>{{ date('d-F-Y', strtotime($val->issue_date)) }}</td>
                                                                    <td>{{ date('d-F-Y', strtotime($val->due_date)) }}</td>
                                                                    <td>
                                                                        <strong style="color: var(--success);">{{ $val->amount }}</strong>
                                                                    </td>
                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="{{ asset('public/assets/node_modules/wizard/jquery.steps.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/wizard/jquery.validate.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/sweetalert2/dist/sweetalert2.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/dropify/dist/js/dropify.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/inputmask/dist/min/jquery.inputmask.bundle.min.js') }}"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
    <script type="text/javascript" src="js/jquery-1.8.3.js"></script>
    <script type="text/javascript" src="js/jquery-ui-1.9.2.custom.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <script>
        // Initialize AOS
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true
        });

        $(document).ready(function() {
            // Student Search Functionality - PRESERVED EXACTLY AS ORIGINAL
            function formatStudent(student) {
                if (student.loading) {
                    return student.text;
                }
                return `${student.id} (${student.text})`;
            }

            $('#student_search').select2({
                ajax: {
                    url: '{{ route('general-voucher-getStudents') }}',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            search: params.term, // search term
                            page: params.page || 1
                        };
                    },
                    processResults: function(data, params) {
                        params.page = params.page || 1;

                        return {
                            results: $.map(data.data, function(item) {
                                return {
                                    id: item.student_id,
                                    text: item.student_name
                                };
                            }),
                            pagination: {
                                more: data.next_page_url ? true : false
                            }
                        };
                    },
                    cache: true
                },
                placeholder: 'Search for a student',
                minimumInputLength: 1,
                templateResult: formatStudent,
                templateSelection: formatStudent,
                escapeMarkup: function(markup) {
                    return markup;
                } // let our custom formatter work
            }).on('select2:select', function(e) {
                var data = e.params.data;
                // Update the hidden input with the selected student ID
                $('#selected_student_id').val(data.id);
                // Update the readonly input with selected student details
                $('#selected_student').val(`${data.id} (${data.text})`);
            });

            // Date picker initialization
            $("#check_month_range_to").datepicker({
                dateFormat: "d-M-y",
                changeMonth: true,
                changeYear: true,
            });

            $("#check_month_range_from").datepicker({
                dateFormat: "d-M-y",
                changeMonth: true,
                changeYear: true,
            });

            // Enhanced card hover effects
            $('.main-card-modern').hover(
                function() {
                    $(this).css('transform', 'translateY(-5px)');
                },
                function() {
                    $(this).css('transform', 'translateY(0)');
                }
            );
        });

        // AJAX setup and functions - PRESERVED EXACTLY AS ORIGINAL
        $('#loader').hide();
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        function getDept() {
            $('#program').html('');
            let faculty_id = $('#faculty_id').val();

            $option = '<option selected disabled>-- Select Module --</option>';
            $.ajax({
                type: "POST",
                url: '{{ route('getexamdept') }}',
                data: {
                    faculty_id: faculty_id
                },
                success: function(response) {
                    $('#loader').hide();
                    var html = '';
                    $("#department").empty();
                    $("#department").append("<option value=''>- select -</option>");
                    $.each(response.response.data, function(i, v) {
                        $("#department").append("<option value='" + v.department_id + "'>" + v
                            .department_name + "</option>");
                    })
                }
            });
        }

        function getBank() {
            $('#program').html('');
            let project_id = $('#project_id').val();

            $.ajax({
                type: "POST",
                url: '{{ route('getbank') }}',
                data: {
                    project_id: project_id
                },
                success: function(response) {
                    $('#loader').hide();
                    var html = '';
                    $("#bank_id").empty();
                    $.each(response.response.data, function(i, v) {
                        $("#bank_id").append("<option value='" + v.detail_account_id + "'>" + v
                            .detail_account_title + "</option>");
                    })
                }
            });
        }

        // Table row management - PRESERVED EXACTLY AS ORIGINAL
        var $grid_row = jQuery('#tbl_posts >tbody >tr').length + 2;

        $(document).ready(function() {
            function addGridRow() {
                let $html = '';
                $html += '<tr id="grid_row_' + $grid_row + '" data-row_id="' + $grid_row + '">';
                $html += '<td style="min-width: 150px;">';
                $html += '<div class="">';
                $html += '<select style="min-width: 150px;" onchange="GetFee(this);" class="form-control-modern" id="account_' + $grid_row + '" data-row_id="' + $grid_row + '" name="student_detail[' + $grid_row + '][account]">';
                $html += '<option></option>';
                @foreach ($account as $accounts)
                    $html += '<option value="{{ $accounts->detail_account_id }}">{{ $accounts->detail_account_title }}</option>';
                @endforeach
                $html += '</select>';
                $html += '</div>';
                $html += '</td>';
                $html += '<td>';
                $html += '<input style="min-width: 100px;" type="number" class="form-control-modern fpDecimal amount-input" name="student_detail[' + $grid_row + '][amount]" id="amount_' + $grid_row + '" value="" />';
                $html += '</td>';
                $html += '<td><a onclick="removeRow(this);" title="Remove" class="btn-outline-modern" href="javascript:void(0);" style="font-size: 12px; padding: 6px 12px;">Remove</a></td>';
                $html += '</tr>';
                $('#tblSaleInvoice tbody').append($html);
                $grid_row++;
            }

            // Add two rows on page load
            addGridRow();
            addGridRow();

            // Add a row on button click
            $(document).on('click', '#btnAddGrid', function() {
                addGridRow();
            });
        });

        function removeRow($obj) {
            var $row_id = $($obj).parent().parent().data('row_id');
            $('#grid_row_' + $row_id).remove();
        }

        // Amount calculation - PRESERVED EXACTLY AS ORIGINAL
        document.addEventListener('input', function(event) {
            if (event.target.classList.contains('amount-input')) {
                updateTotal();
            }
        });

        function updateTotal() {
            let total = 0;
            const inputs = document.querySelectorAll('.amount-input');

            inputs.forEach(input => {
                const value = parseFloat(input.value);
                if (!isNaN(value)) {
                    total += value;
                }
            });

            document.getElementById('total-amount').textContent = total;
        }
    </script>
@endsection
