@extends('layout.main')
@section('title', 'Student Profile')

@section('main')
    @php
        use App\Models\User;
        $userRights_edit_enrolment_no = User::userhaspermission(10085);
        $std_attach_userRights = null;
        $showButton = null;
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

        /* Wizard Steps - Modern Design */
        .wizard-modern {
            background: white;
            border-radius: 16px;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            margin-bottom: 30px;
            transition: var(--transition);
            transform: translateY(0);
        }

        .wizard-modern:hover {
            box-shadow: var(--shadow-xl);
            transform: translateY(-2px);
        }

        .wizard-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 20px 25px;
            position: relative;
            overflow: hidden;
        }

        .wizard-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, transparent 30%, rgba(255, 255, 255, 0.1) 50%, transparent 70%);
            transform: translateX(-100%);
            transition: transform 0.6s ease;
        }

        .wizard-modern:hover .wizard-header::before {
            transform: translateX(100%);
        }

        .wizard-steps {
            display: flex;
            justify-content: space-between;
            padding: 30px;
            background: #f8f9fa;
            border-bottom: 1px solid #e9ecef;
            position: relative;
        }

        .step-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            flex: 1;
            position: relative;
            cursor: pointer;
            transition: var(--transition);
        }

        .step-item:hover {
            transform: translateY(-5px);
        }

        .step-number {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: white;
            border: 3px solid #e9ecef;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            color: var(--gray);
            margin-bottom: 10px;
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            z-index: 2;
            position: relative;
            overflow: hidden;
        }

        .step-number::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
            transition: left 0.6s ease;
        }

        .step-item:hover .step-number::before {
            left: 100%;
        }

        .step-item.active .step-number {
            background: var(--primary);
            border-color: var(--primary);
            color: white;
            transform: scale(1.15);
            box-shadow: 0 6px 20px rgba(67, 97, 238, 0.4);
        }

        .step-item.done .step-number {
            background: var(--success);
            border-color: var(--success);
            color: white;
            transform: scale(1.1);
        }

        .step-label {
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--gray);
            text-align: center;
            transition: all 0.3s ease;
            padding: 4px 8px;
            border-radius: 6px;
        }

        .step-item.active .step-label {
            color: var(--primary);
            font-weight: 600;
            background: rgba(67, 97, 238, 0.1);
            transform: scale(1.05);
        }

        .step-item.done .step-label {
            color: var(--success);
            background: rgba(76, 201, 240, 0.1);
        }

        .step-connector {
            position: absolute;
            top: 25px;
            left: 50%;
            right: -50%;
            height: 3px;
            background: #e9ecef;
            z-index: 1;
            transition: all 0.4s ease;
        }

        .step-item.done .step-connector {
            background: var(--success);
            box-shadow: 0 2px 8px rgba(76, 201, 240, 0.3);
        }

        /* Form Sections */
        .form-section {
            padding: 30px;
            animation: fadeInUp 0.6s ease-out;
            display: none;
        }

        .form-section.active {
            display: block;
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

        .viewonlystyle {
            background: #f8f9fa;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            padding: 12px 15px;
            font-weight: 500;
            color: var(--dark);
            min-height: 46px;
            display: flex;
            align-items: center;
            transition: var(--transition);
        }

        .viewonlystyle:hover {
            border-color: var(--primary-light);
            background: white;
            transform: translateY(-1px);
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

        .actions.clearfix {
            display: none !important;
        }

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

        .wizard-modern:hover .action-buttons::before {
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

        .animate-pulse {
            animation: pulse 2s infinite;
        }

        /* Form Validation Styles */
        .error-message {
            color: var(--danger);
            font-size: 0.8rem;
            margin-top: 5px;
            display: flex;
            align-items: center;
            gap: 5px;
            animation: shake 0.3s ease-in-out;
        }

        .error-message i {
            font-size: 0.8rem;
        }

        .form-control-modern.error {
            border-color: var(--danger);
            background: rgba(239, 35, 60, 0.05);
            animation: shake 0.3s ease-in-out;
        }

        .form-control-modern.valid {
            border-color: var(--success);
            background: rgba(76, 201, 240, 0.05);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .wizard-steps {
                flex-direction: column;
                gap: 20px;
            }

            .step-item {
                flex-direction: row;
                gap: 15px;
                justify-content: flex-start;
            }

            .step-connector {
                display: none;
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

            .form-section {
                padding: 20px;
            }

            .wizard-steps {
                padding: 20px;
            }

            .step-number {
                width: 40px;
                height: 40px;
                font-size: 0.9rem;
            }

            .step-label {
                font-size: 0.8rem;
            }
        }

        /* Loading States */
        .loading {
            position: relative;
            overflow: hidden;
        }

        .loading::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.6), transparent);
            animation: loading 1.5s infinite;
        }

        @keyframes loading {
            0% {
                left: -100%;
            }

            100% {
                left: 100%;
            }
        }

        /* Hover Effects */
        .hover-lift {
            transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .hover-lift:hover {
            transform: translateY(-5px);
        }

        .hover-glow {
            transition: box-shadow 0.3s ease;
        }

        .hover-glow:hover {
            box-shadow: 0 8px 25px rgba(67, 97, 238, 0.15);
        }

        /* Custom Select Styles */
        .custom-select {
            appearance: none;
            background-image: url("data:image/svg+xml;charset=US-ASCII,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 4 5'><path fill='%236c757d' d='M2 0L0 2h4zm0 5L0 3h4z'/></svg>");
            background-repeat: no-repeat;
            background-position: right 0.75rem center;
            background-size: 16px 12px;
        }

        /* Focus States */
        .focus-scale:focus {
            transform: scale(1.02);
        }

        /* Transition Delays for Staggered Animations */
        .stagger-animation>* {
            opacity: 0;
            animation: fadeInUp 0.6s ease-out forwards;
        }

        .stagger-animation>*:nth-child(1) {
            animation-delay: 0.1s;
        }

        .stagger-animation>*:nth-child(2) {
            animation-delay: 0.2s;
        }

        .stagger-animation>*:nth-child(3) {
            animation-delay: 0.3s;
        }

        .stagger-animation>*:nth-child(4) {
            animation-delay: 0.4s;
        }

        .stagger-animation>*:nth-child(5) {
            animation-delay: 0.5s;
        }


        /* Upload Section Styles */
        .upload-section-modern {
            background: #f8f9fa;
            border: 2px dashed #e9ecef;
            border-radius: 12px;
            padding: 20px;
            transition: var(--transition);
        }

        .upload-section-modern:hover {
            border-color: var(--primary);
            background: rgba(67, 97, 238, 0.05);
        }

        .upload-info {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
        }

        .upload-instructions {
            margin: 0 0 15px 0;
            padding-left: 20px;
            color: var(--gray);
            font-size: 0.85rem;
        }

        .upload-instructions li {
            margin-bottom: 5px;
        }

        /* File Upload Styles */
        .file-upload-modern {
            position: relative;
            overflow: hidden;
        }

        .file-input-modern {
            position: absolute;
            left: -9999px;
            opacity: 0;
        }

        .file-label-modern {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--primary);
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            cursor: pointer;
            transition: var(--transition);
            font-weight: 500;
        }

        .file-label-modern:hover {
            background: var(--secondary);
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        /* Attachments Styles */
        .attachments-container {
            background: white;
            border: 1px solid #e9ecef;
            border-radius: 12px;
            padding: 20px;
        }

        .attachments-container.view-mode {
            background: #f8f9fa;
        }

        .attachments-header {
            border-bottom: 1px solid #e9ecef;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }

        .attachments-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 15px;
        }

        .attachment-card {
            background: white;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            padding: 15px;
            text-align: center;
            transition: var(--transition);
        }

        .attachment-card.view-only {
            background: #f8f9fa;
        }

        .attachment-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-sm);
            border-color: var(--primary-light);
        }

        .attachment-preview {
            margin-bottom: 10px;
        }

        .attachment-link {
            text-decoration: none;
            transition: var(--transition);
        }

        .attachment-link:hover {
            transform: scale(1.1);
        }

        .attachment-info {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .attachment-name {
            font-size: 0.8rem;
            font-weight: 500;
            color: var(--dark);
            word-break: break-all;
        }

        .attachment-type {
            font-size: 0.75rem;
            color: var(--gray);
            background: #f8f9fa;
            padding: 2px 6px;
            border-radius: 4px;
            display: inline-block;
        }

        .no-attachments {
            text-align: center;
            padding: 30px;
            background: #f8f9fa;
            border-radius: 8px;
            border: 2px dashed #e9ecef;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .attachments-grid {
                grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
                gap: 10px;
            }

            .upload-section-modern {
                padding: 15px;
            }

            .file-label-modern {
                padding: 10px 15px;
                font-size: 0.9rem;
            }
        }

        @media (max-width: 576px) {
            .attachments-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .attachment-card {
                padding: 10px;
            }
        }


        /* Academic Section Modern Styling */
        .academic-section-modern {
            background: white;
            border-radius: 16px;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            margin-bottom: 30px;
            transition: var(--transition);
        }

        .academic-section-modern:hover {
            box-shadow: var(--shadow-xl);
            transform: translateY(-2px);
        }

        .section-header-modern {
            background: linear-gradient(135deg, var(--success) 0%, #00a8cc 100%);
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

        .academic-section-modern:hover .section-header-modern::before {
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

        .academic-section-modern:hover .section-header-icon {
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

        /* Table Container */
        .table-container-modern {
            padding: 25px;
        }

        .table-responsive-modern {
            overflow-x: auto;
            border-radius: 12px;
            box-shadow: var(--shadow-sm);
        }

        /* Table Header Styling */
        .table-modern th {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
            padding: 16px 12px;
            font-weight: 600;
            text-align: left;
            font-size: 0.85rem;
            position: relative;
            overflow: hidden;
            white-space: nowrap;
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

        .table-header-content {
            display: flex;
            align-items: center;
            gap: 8px;
            justify-content: flex-start;
        }

        .table-header-content i {
            font-size: 16px;
            opacity: 0.9;
        }

        /* Table Body Styling */
        .table-modern td {
            padding: 14px 12px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            font-size: 0.85rem;
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
            vertical-align: middle;
        }

        .academic-row {
            transition: all 0.3s ease;
        }

        .academic-row:hover {
            background: linear-gradient(90deg, rgba(67, 97, 238, 0.05) 0%, rgba(76, 201, 240, 0.05) 100%);
            transform: translateX(8px);
            box-shadow: 0 4px 15px rgba(67, 97, 238, 0.1);
        }

        .cell-content {
            display: flex;
            align-items: center;
            min-height: 24px;
        }

        /* Special Styling for Cells */
        .serial-number {
            background: var(--primary);
            color: white;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 0.8rem;
        }

        .roll-number {
            background: rgba(67, 97, 238, 0.1);
            color: var(--primary);
            padding: 4px 8px;
            border-radius: 6px;
            font-family: 'Courier New', monospace;
            font-weight: 600;
            font-size: 0.8rem;
        }

        .year-badge {
            background: linear-gradient(135deg, var(--warning) 0%, #e67e22 100%);
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.8rem;
            box-shadow: 0 2px 8px rgba(248, 150, 30, 0.3);
        }

        .supply-status {
            padding: 4px 10px;
            border-radius: 12px;
            font-weight: 500;
            font-size: 0.8rem;
            text-transform: uppercase;
        }

        .supply-status.annual {
            background: rgba(76, 201, 240, 0.1);
            color: var(--success);
            border: 1px solid rgba(76, 201, 240, 0.3);
        }

        .supply-status.supply {
            background: rgba(248, 150, 30, 0.1);
            color: var(--warning);
            border: 1px solid rgba(248, 150, 30, 0.3);
        }

        .marks-obtained,
        .marks-total {
            font-weight: 600;
            font-size: 0.9rem;
        }

        .marks-obtained {
            color: var(--success);
        }

        .marks-total {
            color: var(--gray);
        }

        .percentage,
        .gpa-score {
            padding: 6px 10px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.85rem;
            min-width: 60px;
            text-align: center;
            display: inline-block;
        }

        .percentage.high,
        .gpa-score.high {
            background: rgba(76, 201, 240, 0.15);
            color: var(--success);
            border: 1px solid rgba(76, 201, 240, 0.3);
        }

        .percentage.medium,
        .gpa-score.medium {
            background: rgba(248, 150, 30, 0.15);
            color: var(--warning);
            border: 1px solid rgba(248, 150, 30, 0.3);
        }

        .percentage.low,
        .gpa-score.low {
            background: rgba(239, 35, 60, 0.15);
            color: var(--danger);
            border: 1px solid rgba(239, 35, 60, 0.3);
        }

        .percentage.na,
        .gpa-score.na {
            background: rgba(108, 117, 125, 0.1);
            color: var(--gray);
            border: 1px solid rgba(108, 117, 125, 0.2);
        }

        /* No Records Styling */
        .no-records-cell {
            padding: 60px 20px !important;
            text-align: center;
            background: #f8f9fa;
        }

        .no-records-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 15px;
            color: var(--gray);
        }

        .no-records-content i {
            font-size: 64px;
            opacity: 0.5;
            margin-bottom: 10px;
        }

        .no-records-content h4 {
            font-size: 1.2rem;
            font-weight: 600;
            margin: 0;
            color: var(--dark);
        }

        .no-records-content p {
            margin: 0;
            font-size: 0.9rem;
            opacity: 0.7;
        }

        /* Action Buttons */
        .academic-actions-modern {
            padding: 20px 25px;
            background: #f8f9fa;
            border-top: 1px solid #e9ecef;
        }

        .action-buttons-group {
            display: flex;
            gap: 15px;
            align-items: center;
            flex-wrap: wrap;
        }

        .academic-action-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 20px;
            border-radius: 8px;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
            position: relative;
            overflow: hidden;
        }

        .academic-action-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.6s ease;
        }

        .academic-action-btn:hover::before {
            left: 100%;
        }

        /* Responsive Design */
        @media (max-width: 1200px) {
            .table-responsive-modern {
                font-size: 0.8rem;
            }

            .table-modern th,
            .table-modern td {
                padding: 12px 8px;
            }
        }

        @media (max-width: 768px) {
            .table-container-modern {
                padding: 15px;
            }

            .table-responsive-modern {
                border-radius: 8px;
            }

            .action-buttons-group {
                flex-direction: column;
                align-items: stretch;
            }

            .academic-action-btn {
                justify-content: center;
            }

            .section-header-content {
                flex-direction: column;
                text-align: center;
                gap: 10px;
            }
        }

        @media (max-width: 576px) {
            .table-modern {
                min-width: 800px;
            }

            .academic-actions-modern {
                padding: 15px;
            }

            .section-header-modern {
                padding: 15px 20px;
            }
        }

        /* Animation for table rows */
        @keyframes slideInRow {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .academic-row {
            animation: slideInRow 0.5s ease-out forwards;
            opacity: 0;
        }

        .academic-row:nth-child(1) {
            animation-delay: 0.1s;
        }

        .academic-row:nth-child(2) {
            animation-delay: 0.2s;
        }

        .academic-row:nth-child(3) {
            animation-delay: 0.3s;
        }

        .academic-row:nth-child(4) {
            animation-delay: 0.4s;
        }

        .academic-row:nth-child(5) {
            animation-delay: 0.5s;
        }


        /* Upload Section Styles */
        .upload-section-modern {
            background: #f8f9ff;
            border: 2px dashed var(--primary-light);
            border-radius: 12px;
            padding: 25px;
            transition: var(--transition);
        }

        .upload-section-modern:hover {
            border-color: var(--primary);
            background: #f0f2ff;
        }

        .upload-instructions {
            background: white;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
            border-left: 4px solid var(--success);
        }

        .instruction-header {
            margin-bottom: 10px;
        }

        .instruction-list {
            margin: 0;
            padding-left: 20px;
        }

        .instruction-item {
            margin-bottom: 8px;
            color: var(--dark);
        }

        .file-upload-area {
            position: relative;
            border: 2px dashed #e9ecef;
            border-radius: 8px;
            padding: 30px;
            text-align: center;
            transition: var(--transition);
            cursor: pointer;
        }

        .file-upload-area:hover {
            border-color: var(--primary);
            background: rgba(67, 97, 238, 0.05);
        }

        .file-upload-area.dragover {
            border-color: var(--success);
            background: rgba(76, 201, 240, 0.1);
        }

        .file-input-modern {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
        }

        .upload-placeholder {
            pointer-events: none;
        }

        .file-preview-container {
            margin-top: 20px;
        }

        .file-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .file-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: white;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            padding: 12px 15px;
            transition: var(--transition);
        }

        .file-item:hover {
            border-color: var(--primary-light);
            box-shadow: var(--shadow-sm);
        }

        .file-info-preview {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .file-icon {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
            background: var(--primary-light);
            color: white;
        }

        .file-details {
            flex: 1;
        }

        .file-name-preview {
            font-weight: 500;
            color: var(--dark);
            margin-bottom: 2px;
        }

        .file-size-preview {
            font-size: 0.8rem;
            color: var(--gray);
        }

        .file-remove {
            background: none;
            border: none;
            color: var(--danger);
            cursor: pointer;
            padding: 5px;
            border-radius: 4px;
            transition: var(--transition);
        }

        .file-remove:hover {
            background: rgba(239, 35, 60, 0.1);
        }

        /* Documents Table Styles */
        .existing-documents-section {
            margin-top: 30px;
        }

        .section-subtitle {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f0f2ff;
        }

        .table-actions {
            margin-bottom: 15px;
        }

        .documents-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: var(--shadow-sm);
        }

        .documents-table th {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
            padding: 15px 12px;
            font-weight: 600;
            text-align: left;
            font-size: 0.9rem;
        }

        .documents-table td {
            padding: 15px 12px;
            border-bottom: 1px solid #f0f2ff;
            vertical-align: middle;
        }

        .documents-table tbody tr {
            transition: var(--transition);
        }

        .documents-table tbody tr:hover {
            background: #f8f9ff;
        }

        .document-preview {
            display: flex;
            justify-content: center;
        }

        .pdf-preview,
        .image-preview {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 60px;
            height: 60px;
            border-radius: 8px;
            background: #f8f9fa;
            transition: var(--transition);
        }

        .image-preview:hover {
            transform: scale(1.05);
        }

        .preview-image {
            max-width: 100%;
            max-height: 100%;
            border-radius: 6px;
            object-fit: cover;
        }

        .file-type-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .badge-pdf {
            background: rgba(239, 35, 60, 0.1);
            color: var(--danger);
        }

        .badge-image {
            background: rgba(67, 97, 238, 0.1);
            color: var(--primary);
        }

        .action-buttons {
            display: flex;
            gap: 8px;
        }

        .btn-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            border: none;
            border-radius: 6px;
            color: white;
            text-decoration: none;
            transition: var(--transition);
            cursor: pointer;
        }

        .btn-view {
            background: var(--primary);
        }

        .btn-view:hover {
            background: var(--secondary);
            transform: translateY(-2px);
        }

        .btn-download {
            background: var(--success);
        }

        .btn-download:hover {
            background: #00a8cc;
            transform: translateY(-2px);
        }

        .btn-delete-single {
            background: var(--danger);
        }

        .btn-delete-single:hover {
            background: #c53030;
            transform: translateY(-2px);
        }

        .btn-danger {
            background: linear-gradient(135deg, var(--danger) 0%, #c53030 100%);
        }

        .btn-danger:hover {
            background: linear-gradient(135deg, #c53030 0%, var(--danger) 100%);
        }

        /* No Documents/No Permission Messages */
        .no-permission-message,
        .no-documents-message {
            text-align: center;
            padding: 40px 20px;
            background: #f8f9fa;
            border-radius: 12px;
            border: 2px dashed #e9ecef;
        }

        .text-center {
            text-align: center;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .documents-table {
                font-size: 0.8rem;
            }

            .documents-table th,
            .documents-table td {
                padding: 10px 8px;
            }

            .action-buttons {
                flex-direction: column;
                gap: 5px;
            }

            .btn-action {
                width: 32px;
                height: 32px;
            }

            .upload-section-modern {
                padding: 15px;
            }

            .file-upload-area {
                padding: 20px;
            }
        }

        @media (max-width: 576px) {
            .documents-table {
                display: block;
                overflow-x: auto;
            }

            .file-info {
                min-width: 150px;
            }
        }
    </style>

    <div class="container-fluid py-4">
        <!-- Modern Header Section -->
        <div class="modern-header" data-aos="fade-down">
            <div class="header-content">
                <div class="page-title-section">
                    <h4>Student Profile</h4>
                    <p class="page-subtitle">Edit student profile using General Info Updation and Crucial Info Updation
                        Rights</p>
                </div>
                <div class="breadcrumb-section">
                    <nav class="modern-breadcrumb">
                        <a href="{{ route('dashboard') }}" class="breadcrumb-item">
                            <i class="material-icons-round">home</i>
                            <span>Home</span>
                        </a>
                        <span class="breadcrumb-separator">/</span>
                        <span class="breadcrumb-item active">Student Profile</span>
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
                        <p class="card-subtitle-modern">Find student by ID to view and edit profile</p>
                    </div>
                </div>
            </div>

            <div class="card-body-modern">
                <form action="{{ route('profile-view') }}" method="GET" id="std_main_search">
                    <input type="hidden" value="submitbtn" name="submitbtn">
                    <div class="row align-items-end">
                        <div class="col-md-4">
                            <div class="form-group-modern">
                                <label class="form-label-modern">Student ID</label>
                                <input type="text" class="form-control-modern inquiry_id_check keyupupperinput"
                                    id="search_student" name="search_student" placeholder="Enter Student ID"
                                    value="{{ isset($student_id) ? $student_id : '' }}" autocomplete="off">
                            </div>
                        </div>
                        <div class="col-md-2" style="margin-bottom: 20px">
                            <button type="button" class="btn-modern" id="btn_search_name_2">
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

        <!-- Main Wizard Form -->
        @if (isset($show_all_view) && $show_all_view == true)
            <div class="wizard-modern profiledata" data-aos="fade-up">
                <div class="wizard-header">
                    <div class="card-header-content">
                        <div class="card-header-icon">
                            <i class="material-icons-round">person</i>
                        </div>
                        <div>
                            <h3 class="card-title-modern">Student Profile Management</h3>
                            <p class="card-subtitle-modern">Complete student information in organized sections</p>
                        </div>
                    </div>
                </div>

                <!-- Wizard Steps Navigation -->
                <div class="wizard-steps">
                    <div class="step-item active" data-step="1">
                        <div class="step-number">1</div>
                        <div class="step-label">General Info</div>
                        <div class="step-connector"></div>
                    </div>
                    <div class="step-item" data-step="2">
                        <div class="step-number">2</div>
                        <div class="step-label">Other Info</div>
                        <div class="step-connector"></div>
                    </div>
                    <div class="step-item" data-step="3">
                        <div class="step-number">3</div>
                        <div class="step-label">Guardian Info</div>
                        <div class="step-connector"></div>
                    </div>
                    <div class="step-item" data-step="4">
                        <div class="step-number">4</div>
                        <div class="step-label">Admission Status</div>
                        <div class="step-connector"></div>
                    </div>
                    <div class="step-item" data-step="5">
                        <div class="step-number">5</div>
                        <div class="step-label">Academic Detail</div>
                        <div class="step-connector"></div>
                    </div>
                    <div class="step-item" data-step="6">
                        <div class="step-number">6</div>
                        <div class="step-label">Documents</div>
                    </div>
                </div>

                <!-- Form Content -->
                <form action="{{ route('profile-update') }}" id="empForm" class="validation-wizard wizard-circle"
                    method="post" enctype="multipart/form-data">
                    @csrf

                    @if (isset($student_id))
                        <input type="hidden" name="student_id" value="{{ base64_encode($student_id) }}">
                    @endif

                    @php
                        // Permission Check
                        $userprofile = session()->get('userinfo');
                        $generalinfo_acl = DB::select(
                            "select count(*) as v_found from employee_rights where page_no in (8511) and emp_id='" .
                                $userprofile->emp_id .
                                "'",
                        );
                        $generalinfo_acl_role = DB::select(
                            "select count(*) as v_found from aclon_role_rights where page_no in (8511) and role_id='" .
                                Auth::user()->role_id .
                                "'",
                        );
                        $generalinfo_acl_admin = DB::select(
                            "select admin_user as v_admin_user  from employees where emp_id='" .
                                $userprofile->emp_id .
                                "'",
                        );
                        $generalinfo_acl = fetchLowercaseResults($generalinfo_acl);
                        $generalinfo_acl_role = fetchLowercaseResults($generalinfo_acl_role);
                        $generalinfo_acl_admin = fetchLowercaseResults($generalinfo_acl_admin);

                        if (
                            $generalinfo_acl_admin[0]->v_admin_user == 'Y' ||
                            $generalinfo_acl[0]->v_found >= 1 ||
                            $generalinfo_acl_role[0]->v_found >= 1
                        ) {
                            $generalinfo_rights = true;
                        } else {
                            $generalinfo_rights = false;
                        }

                        $updateallinfo_acl = DB::select(
                            "select count(*) as v_found from employee_rights where page_no in (8512) and emp_id='" .
                                $userprofile->emp_id .
                                "'",
                        );
                        $updateallinfo_acl_role = DB::select(
                            "select count(*) as v_found from aclon_role_rights where page_no in (8512) and role_id='" .
                                Auth::user()->role_id .
                                "'",
                        );
                        $updateallinfo_acl_admin = DB::select(
                            "select admin_user as v_admin_user  from employees where emp_id='" .
                                $userprofile->emp_id .
                                "'",
                        );
                        $updateallinfo_acl = fetchLowercaseResults($updateallinfo_acl);
                        $updateallinfo_acl_role = fetchLowercaseResults($updateallinfo_acl_role);
                        $updateallinfo_acl_admin = fetchLowercaseResults($updateallinfo_acl_admin);

                        if (
                            $updateallinfo_acl_admin[0]->v_admin_user == 'Y' ||
                            $updateallinfo_acl[0]->v_found >= 1 ||
                            $updateallinfo_acl_role[0]->v_found >= 1
                        ) {
                            $updateallinfo_rights = true;
                        } else {
                            $updateallinfo_rights = false;
                        }
                        // Permission Check
                    @endphp

                    <!-- Step 1: General Info -->
                    <div class="form-section active" id="step-1">
                        <h4 class="section-title">
                            <i class="material-icons-round">info</i>
                            General Information
                        </h4>
                        <div class="row stagger-animation">
                            <!-- Student Name -->
                            @if ($updateallinfo_rights == true && $generalinfo_rights == true && $edit_std_info == true)
                                <div class="col-md-6">
                                    <div class="form-group-modern">
                                        <label for="student_name" class="form-label-modern">Student Name<span
                                                class="requiredstarcolor">*</span></label>
                                        <input type="text"
                                            class="form-control-modern required check_validation_upper_inputs"
                                            id="student_name" name="student_name"
                                            value="{{ isset($data->student_name) ? $data->student_name : '' }}">
                                    </div>
                                </div>
                            @else
                                <div class="col-md-6">
                                    <div class="form-group-modern">
                                        <label class="form-label-modern">Student Name <span
                                                class="requiredstarcolor">*</span></label>
                                        <div class="viewonlystyle">
                                            {{ isset($data->student_name) ? $data->student_name : '' }}
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <!-- Father Name -->
                            @if ($updateallinfo_rights == true && $generalinfo_rights == true && $edit_std_info == true)
                                <div class="col-md-6">
                                    <div class="form-group-modern">
                                        <label for="father_name" class="form-label-modern">Father Name <span
                                                class="requiredstarcolor">*</span></label>
                                        <input type="text"
                                            class="form-control-modern required check_validation_upper_inputs"
                                            id="father_name" name="father_name"
                                            value="{{ isset($data->father_name) ? $data->father_name : '' }}">
                                    </div>
                                </div>
                            @else
                                <div class="col-md-6">
                                    <div class="form-group-modern">
                                        <label class="form-label-modern">Father Name <span
                                                class="requiredstarcolor">*</span></label>
                                        <div class="viewonlystyle">
                                            {{ isset($data->father_name) ? $data->father_name : '' }}
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <!-- Admission Date -->
                            @if ($generalinfo_rights == true && $edit_std_info == true)
                                <div class="col-md-3">
                                    <div class="form-group-modern">
                                        <label for="admission_date" class="form-label-modern">Admission Date <span
                                                class="requiredstarcolor">*</span></label>
                                        <input type="date" class="form-control-modern check_validation_upper_inputs"
                                            id="admission_date" name="admission_date"
                                            value="{{ isset($data->admission_date) ? date('Y-m-d', strtotime($data->admission_date)) : '' }}">
                                    </div>
                                </div>
                            @else
                                <div class="col-md-3">
                                    <div class="form-group-modern">
                                        <label class="form-label-modern">Admission Date <span
                                                class="requiredstarcolor">*</span></label>
                                        <div class="viewonlystyle">
                                            {{ isset($data->admission_date) ? date('Y-m-d', strtotime($data->admission_date)) : '' }}
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <!-- Date of Birth -->
                            @if ($generalinfo_rights == true && $edit_std_info == true)
                                <div class="col-md-3">
                                    <div class="form-group-modern">
                                        <label for="dob" class="form-label-modern">Date of Birth</label>
                                        <input type="date" class="form-control-modern check_validation_upper_inputs"
                                            id="dob" name="dob"
                                            value="{{ isset($data->dob) ? date('Y-m-d', strtotime($data->dob)) : '' }}">
                                    </div>
                                </div>
                            @else
                                <div class="col-md-3">
                                    <div class="form-group-modern">
                                        <label class="form-label-modern">Date of Birth</label>
                                        <div class="viewonlystyle">
                                            {{ isset($data->dob) ? date('Y-m-d', strtotime($data->dob)) : '' }}
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <!-- Gender -->
                            @if ($generalinfo_rights == true && $edit_std_info == true)
                                <div class="col-md-3">
                                    <div class="form-group-modern">
                                        <label for="gender" class="form-label-modern">Gender <span
                                                class="requiredstarcolor">*</span></label>
                                        <select name="gender" id="gender"
                                            class="form-control-modern required check_validation_upper_inputs">
                                            <option value="">Select Gender</option>
                                            <option value="Male" @if (isset($data->gender) && $data->gender == 'Male') selected @endif>Male
                                            </option>
                                            <option value="Female" @if (isset($data->gender) && $data->gender == 'Female') selected @endif>
                                                Female</option>
                                        </select>
                                    </div>
                                </div>
                            @else
                                <div class="col-md-3">
                                    <div class="form-group-modern">
                                        <label class="form-label-modern">Gender <span
                                                class="requiredstarcolor">*</span></label>
                                        <div class="viewonlystyle">
                                            {{ isset($data->gender) ? $data->gender : '' }}
                                        </div>
                                    </div>
                                </div>
                            @endif


                            @if ($userRights_edit_enrolment_no == true && $edit_std_info == true)
                                <div class="col-md-3">
                                    <div class="form-group-modern">
                                        <label for="reg_no" class="form-label-modern">Enrollment No</label>
                                        <input type="text" class="form-control-modern check_validation_upper_inputs"
                                            id="reg_no" name="reg_no"
                                            value="{{ isset($data->reg_no) ? $data->reg_no : '' }}">
                                    </div>
                                </div>
                            @else
                                <div class="col-md-3">
                                    <div class="form-group-modern">
                                        <label class="form-label-modern">Enrollment No</label>
                                        <div class="viewonlystyle">
                                            {{ isset($data->reg_no) ? $data->reg_no : '' }}
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <!-- Editable Fields Section -->
                            @if ($generalinfo_rights == true && $edit_std_info == true)
                                <!-- GR No -->
                                <div class="col-md-3">
                                    <div class="form-group-modern">
                                        <label for="gr_no" class="form-label-modern">GR No</label>
                                        <input type="text" class="form-control-modern check_validation_upper_inputs"
                                            id="gr_no" name="gr_no"
                                            value="{{ isset($data->gr_no) ? $data->gr_no : '' }}">
                                    </div>
                                </div>

                                <!-- Student Passport No -->
                                <div class="col-md-3">
                                    <div class="form-group-modern">
                                        <label for="student_passport_no" class="form-label-modern">Student Passport
                                            No</label>
                                        <input type="text" class="form-control-modern check_validation_upper_inputs"
                                            id="student_passport_no" name="student_passport_no"
                                            value="{{ isset($data->student_passport_no) ? $data->student_passport_no : '' }}">
                                    </div>
                                </div>

                                <!-- Office Phone No -->
                                <div class="col-md-3">
                                    <div class="form-group-modern">
                                        <label for="office_phone_no" class="form-label-modern">Office Phone No</label>
                                        <input type="text" class="form-control-modern check_validation_upper_inputs"
                                            id="office_phone_no" name="office_phone_no"
                                            value="{{ isset($data->office_phone_no) ? $data->office_phone_no : '' }}">
                                    </div>
                                </div>

                                <!-- House Phone No -->
                                <div class="col-md-3">
                                    <div class="form-group-modern">
                                        <label for="house_phone_no" class="form-label-modern">House Phone No</label>
                                        <input type="text" class="form-control-modern check_validation_upper_inputs"
                                            id="house_phone_no" name="house_phone_no"
                                            value="{{ isset($data->house_phone_no) ? $data->house_phone_no : '' }}">
                                    </div>
                                </div>

                                <!-- Fax No -->
                                <div class="col-md-3">
                                    <div class="form-group-modern">
                                        <label for="fax_no" class="form-label-modern">Fax No</label>
                                        <input type="text" class="form-control-modern check_validation_upper_inputs"
                                            id="fax_no" name="fax_no"
                                            value="{{ isset($data->fax_no) ? $data->fax_no : '' }}">
                                    </div>
                                </div>

                                <!-- Student Cell No -->
                                <div class="col-md-3">
                                    <div class="form-group-modern">
                                        <label for="student_cell_no" class="form-label-modern">Student Cell No <span
                                                class="requiredstarcolor">*</span></label>
                                        <input type="text"
                                            class="form-control-modern required check_validation_upper_inputs"
                                            id="student_cell_no" name="student_cell_no"
                                            value="{{ isset($data->student_cell_no) ? $data->student_cell_no : '' }}">
                                    </div>
                                </div>

                                <!-- Student NIC -->
                                <div class="col-md-3">
                                    <div class="form-group-modern">
                                        <label for="student_nic" class="form-label-modern">Student NIC</label>
                                        <input type="text" class="form-control-modern check_validation_upper_inputs"
                                            id="student_nic" name="student_nic"
                                            value="{{ isset($data->student_nic) ? $data->student_nic : '' }}"
                                            maxlength="16">
                                    </div>
                                </div>

                                <!-- Student Email -->
                                <div class="col-md-3">
                                    <div class="form-group-modern">
                                        <label for="student_email" class="form-label-modern">Student Email</label>
                                        <input type="email" class="form-control-modern check_validation_upper_inputs"
                                            id="student_email" name="student_email"
                                            value="{{ isset($data->student_email) ? $data->student_email : '' }}">
                                    </div>
                                </div>

                                <!-- Father Cell No -->
                                <div class="col-md-3">
                                    <div class="form-group-modern">
                                        <label for="father_cell_no" class="form-label-modern">Father Cell No</label>
                                        <input type="text" class="form-control-modern check_validation_upper_inputs"
                                            id="father_cell_no" name="father_cell_no"
                                            value="{{ isset($data->father_cell_no) ? $data->father_cell_no : '' }}">
                                    </div>
                                </div>

                                <!-- Father NIC -->
                                <div class="col-md-3">
                                    <div class="form-group-modern">
                                        <label for="father_nic" class="form-label-modern">Father NIC</label>
                                        <input type="text" class="form-control-modern check_validation_upper_inputs"
                                            id="father_nic" name="father_nic"
                                            value="{{ isset($data->father_nic) ? $data->father_nic : '' }}"
                                            maxlength="16">
                                    </div>
                                </div>

                                <!-- Father Email -->
                                <div class="col-md-3">
                                    <div class="form-group-modern">
                                        <label for="father_email" class="form-label-modern">Father Email</label>
                                        <input type="email" class="form-control-modern check_validation_upper_inputs"
                                            id="father_email" name="father_email"
                                            value="{{ isset($data->father_email) ? $data->father_email : '' }}">
                                    </div>
                                </div>

                                <!-- Permanent Address -->
                                <div class="col-md-6">
                                    <div class="form-group-modern">
                                        <label for="permanent_address" class="form-label-modern">Permanent Address <span
                                                class="requiredstarcolor">*</span></label>
                                        <input type="text"
                                            class="form-control-modern check_validation_upper_inputs required"
                                            id="permanent_address" name="permanent_address"
                                            value="{{ isset($data->permanent_address) ? $data->permanent_address : '' }}">
                                    </div>
                                </div>

                                <!-- Current Address -->
                                <div class="col-md-6">
                                    <div class="form-group-modern">
                                        <label for="current_address" class="form-label-modern">Current Address</label>
                                        <input type="text" class="form-control-modern check_validation_upper_inputs"
                                            id="current_address" name="current_address"
                                            value="{{ isset($data->current_address) ? $data->current_address : '' }}">
                                    </div>
                                </div>

                                <!-- Reference -->
                                <div class="col-md-6">
                                    <div class="form-group-modern">
                                        <label for="reference" class="form-label-modern">Reference</label>
                                        <input type="text" class="form-control-modern check_validation_upper_inputs"
                                            id="reference" name="reference"
                                            value="{{ isset($data->reference) ? $data->reference : '' }}">
                                    </div>
                                </div>

                                <!-- Entry By (Readonly) -->
                                <div class="col-md-6">
                                    <div class="form-group-modern">
                                        <label class="form-label-modern">Entry By</label>
                                        @php
                                            $userprofile = session()->get('userinfo');
                                            $cur_userid = $userprofile->emp_id;
                                            if (isset($data->entry_user)) {
                                                $get_emp_info = DB::table('employees')
                                                    ->where('emp_id', $data->entry_user)
                                                    ->first();

                                                $get_emp_info = fetchLowercaseResults($get_emp_info);
                                                $entry_emp_name = $get_emp_info->emp_name;
                                                $entry_emp_id = $get_emp_info->emp_id;
                                            } else {
                                                $entry_emp_name = '';
                                                $entry_emp_id = '';
                                            }
                                        @endphp
                                        <div class="viewonlystyle"
                                            style="color: var(--danger); background: rgba(239, 35, 60, 0.05);">
                                            {{ $entry_emp_id . ' (' . $entry_emp_name . ')' }}
                                        </div>
                                    </div>
                                </div>
                            @else
                                <!-- View Only Fields Section -->

                                <!-- GR No -->
                                <div class="col-md-3">
                                    <div class="form-group-modern">
                                        <label class="form-label-modern">GR No</label>
                                        <div class="viewonlystyle">
                                            {{ isset($data->gr_no) ? $data->gr_no : '' }}
                                        </div>
                                    </div>
                                </div>

                                <!-- Student Passport No -->
                                <div class="col-md-3">
                                    <div class="form-group-modern">
                                        <label class="form-label-modern">Student Passport No</label>
                                        <div class="viewonlystyle">
                                            {{ isset($data->student_passport_no) ? $data->student_passport_no : '' }}
                                        </div>
                                    </div>
                                </div>

                                <!-- Office Phone No -->
                                <div class="col-md-3">
                                    <div class="form-group-modern">
                                        <label class="form-label-modern">Office Phone No</label>
                                        <div class="viewonlystyle">
                                            {{ isset($data->office_phone_no) ? $data->office_phone_no : '' }}
                                        </div>
                                    </div>
                                </div>

                                <!-- House Phone No -->
                                <div class="col-md-3">
                                    <div class="form-group-modern">
                                        <label class="form-label-modern">House Phone No</label>
                                        <div class="viewonlystyle">
                                            {{ isset($data->house_phone_no) ? $data->house_phone_no : '' }}
                                        </div>
                                    </div>
                                </div>

                                <!-- Fax No -->
                                <div class="col-md-3">
                                    <div class="form-group-modern">
                                        <label class="form-label-modern">Fax No</label>
                                        <div class="viewonlystyle">
                                            {{ isset($data->fax_no) ? $data->fax_no : '' }}
                                        </div>
                                    </div>
                                </div>

                                <!-- Student Cell No -->
                                <div class="col-md-3">
                                    <div class="form-group-modern">
                                        <label class="form-label-modern">Student Cell No <span
                                                class="requiredstarcolor">*</span></label>
                                        <div class="viewonlystyle">
                                            {{ isset($data->student_cell_no) ? $data->student_cell_no : '' }}
                                        </div>
                                    </div>
                                </div>

                                <!-- Student NIC -->
                                <div class="col-md-3">
                                    <div class="form-group-modern">
                                        <label class="form-label-modern">Student NIC</label>
                                        <div class="viewonlystyle">
                                            {{ isset($data->student_nic) ? $data->student_nic : '' }}
                                        </div>
                                    </div>
                                </div>

                                <!-- Student Email -->
                                <div class="col-md-3">
                                    <div class="form-group-modern">
                                        <label class="form-label-modern">Student Email</label>
                                        <div class="viewonlystyle">
                                            {{ isset($data->student_email) ? $data->student_email : '' }}
                                        </div>
                                    </div>
                                </div>

                                <!-- Father Cell No -->
                                <div class="col-md-3">
                                    <div class="form-group-modern">
                                        <label class="form-label-modern">Father Cell No</label>
                                        <div class="viewonlystyle">
                                            {{ isset($data->father_cell_no) ? $data->father_cell_no : '' }}
                                        </div>
                                    </div>
                                </div>

                                <!-- Father NIC -->
                                <div class="col-md-3">
                                    <div class="form-group-modern">
                                        <label class="form-label-modern">Father NIC</label>
                                        <div class="viewonlystyle">
                                            {{ isset($data->father_nic) ? $data->father_nic : '' }}
                                        </div>
                                    </div>
                                </div>

                                <!-- Father Email -->
                                <div class="col-md-3">
                                    <div class="form-group-modern">
                                        <label class="form-label-modern">Father Email</label>
                                        <div class="viewonlystyle">
                                            {{ isset($data->father_email) ? $data->father_email : '' }}
                                        </div>
                                    </div>
                                </div>

                                <!-- Permanent Address -->
                                <div class="col-md-6">
                                    <div class="form-group-modern">
                                        <label class="form-label-modern">Permanent Address <span
                                                class="requiredstarcolor">*</span></label>
                                        <div class="viewonlystyle">
                                            {{ isset($data->permanent_address) ? $data->permanent_address : '' }}
                                        </div>
                                    </div>
                                </div>

                                <!-- Current Address -->
                                <div class="col-md-6">
                                    <div class="form-group-modern">
                                        <label class="form-label-modern">Current Address</label>
                                        <div class="viewonlystyle">
                                            {{ isset($data->current_address) ? $data->current_address : '' }}
                                        </div>
                                    </div>
                                </div>

                                <!-- Reference -->
                                <div class="col-md-6">
                                    <div class="form-group-modern">
                                        <label class="form-label-modern">Reference</label>
                                        <div class="viewonlystyle">
                                            {{ isset($data->reference) ? $data->reference : '' }}
                                        </div>
                                    </div>
                                </div>

                                <!-- Entry By (Readonly) -->
                                <div class="col-md-6">
                                    <div class="form-group-modern">
                                        <label class="form-label-modern">Entry By</label>
                                        @php
                                            $userprofile = session()->get('userinfo');
                                            $cur_userid = $userprofile->emp_id;
                                            if (isset($data->entry_user)) {
                                                $get_emp_info = DB::table('employees')
                                                    ->where('emp_id', $data->entry_user)
                                                    ->first();
                                                $get_emp_info = fetchLowercaseResults($get_emp_info);

                                                $entry_emp_name = $get_emp_info->emp_name;
                                                $entry_emp_id = $get_emp_info->emp_id;
                                            } else {
                                                $entry_emp_name = '';
                                                $entry_emp_id = '';
                                            }
                                        @endphp
                                        <div class="viewonlystyle"
                                            style="color: var(--danger); background: rgba(239, 35, 60, 0.05);">
                                            {{ $entry_emp_id . ' (' . $entry_emp_name . ')' }}
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Step 2: Other Info -->
                    <!-- Step 2: Other Info -->
                    <div class="form-section" id="step-2">
                        <h4 class="section-title">
                            <i class="material-icons-round">more_horiz</i>
                            Other Information
                        </h4>
                        <div class="row stagger-animation">
                            @if ($generalinfo_rights == true && $edit_std_info == true)
                                <!-- Religion -->
                                <div class="col-md-3">
                                    <div class="form-group-modern">
                                        <label for="religion" class="form-label-modern">Religion<span
                                                class="requiredstarcolor">*</span></label>
                                        <select name="religion" id="religion" class="form-control-modern">
                                            <option value="Muslim" @if (isset($data->religion) && $data->religion == 'Muslim') selected @endif>
                                                Muslim</option>
                                            <option value="Christian" @if (isset($data->religion) && $data->religion == 'Christian') selected @endif>
                                                Christian</option>
                                            <option value="Hindu" @if (isset($data->religion) && $data->religion == 'Hindu') selected @endif>Hindu
                                            </option>
                                            <option value="Non Muslim" @if (isset($data->religion) && $data->religion == 'Non Muslim') selected @endif>
                                                Non Muslim</option>
                                        </select>
                                    </div>
                                </div>

                                <!-- Disability -->
                                <div class="col-md-3">
                                    <div class="form-group-modern">
                                        <label for="disability" class="form-label-modern">Disability</label>
                                        <select id="disability" name="disability" class="form-control-modern">
                                            <option value="No" @if (isset($data->disability) && $data->disability == 'No') selected @endif>No
                                            </option>
                                            <option value="Yes" @if (isset($data->disability) && $data->disability == 'Yes') selected @endif>Yes
                                            </option>
                                        </select>
                                    </div>
                                </div>

                                <!-- Blood Group -->
                                <div class="col-md-3">
                                    <div class="form-group-modern">
                                        <label for="blood_group_id" class="form-label-modern">Blood Group</label>
                                        <select name="blood_group_id" id="blood_group_id" class="form-control-modern">
                                            <option value="">Select</option>
                                            <option value="1" @if (isset($data->blood_group_id) && $data->blood_group_id == '1') selected @endif>A+
                                            </option>
                                            <option value="2" @if (isset($data->blood_group_id) && $data->blood_group_id == '2') selected @endif>A-
                                            </option>
                                            <option value="3" @if (isset($data->blood_group_id) && $data->blood_group_id == '3') selected @endif>O+
                                            </option>
                                            <option value="4" @if (isset($data->blood_group_id) && $data->blood_group_id == '4') selected @endif>O-
                                            </option>
                                            <option value="5" @if (isset($data->blood_group_id) && $data->blood_group_id == '5') selected @endif>B+
                                            </option>
                                            <option value="6" @if (isset($data->blood_group_id) && $data->blood_group_id == '6') selected @endif>B-
                                            </option>
                                            <option value="7" @if (isset($data->blood_group_id) && $data->blood_group_id == '7') selected @endif>AB+
                                            </option>
                                            <option value="8" @if (isset($data->blood_group_id) && $data->blood_group_id == '8') selected @endif>AB-
                                            </option>
                                            <option value="9" @if (isset($data->blood_group_id) && $data->blood_group_id == '9') selected @endif>N/A
                                            </option>
                                        </select>
                                    </div>
                                </div>

                                <!-- Marital Status -->
                                <div class="col-md-3">
                                    <div class="form-group-modern">
                                        <label for="marital_status" class="form-label-modern">Marital Status</label>
                                        <select class="form-control-modern" id="marital_status" name="marital_status">
                                            <option value="Single" @if (isset($data->marital_status) && $data->marital_status == 'Single') selected @endif>
                                                Single</option>
                                            <option value="Married" @if (isset($data->marital_status) && $data->marital_status == 'Married') selected @endif>
                                                Married</option>
                                        </select>
                                    </div>
                                </div>

                                <!-- Domicile -->
                                {{-- <div class="col-md-3">
                                    <div class="form-group-modern">
                                        <label for="domicile_id" class="form-label-modern">Domicile</label>
                                        <select class="form-control-modern" id="domicile_id" name="domicile_id">
                                            <option value="">Select Domicile</option>
                                            <!-- Domicile options will be populated dynamically -->
                                            @php
                                                $domiciles = DB::table('domiciles')->get();
                                            @endphp
                                            @foreach ($domiciles as $domicile)
                                                <option value="{{ $domicile->domicile_id }}"
                                                    @if (isset($data->domicile_id) && $data->domicile_id == $domicile->domicile_id) selected @endif>
                                                    {{ $domicile->domicile_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div> --}}

                                <!-- Zone/City -->
                                {{-- <div class="col-md-3">
                                    <div class="form-group-modern">
                                        <label for="zone_city_id" class="form-label-modern">Zone/City</label>
                                        <select class="form-control-modern" id="zone_city_id" name="zone_city_id">
                                            <option value="">Select Zone/City</option>
                                            <!-- Zone/City options will be populated dynamically -->
                                            @php
                                                $zones = DB::table('zones')->get();
                                            @endphp
                                            @foreach ($zones as $zone)
                                                <option value="{{ $zone->zone_id }}"
                                                    @if (isset($data->zone_city_id) && $data->zone_city_id == $zone->zone_id) selected @endif>
                                                    {{ $zone->zone_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div> --}}

                                <!-- Nationality -->
                                <div class="col-md-3">
                                    <div class="form-group-modern">
                                        <label for="nationality" class="form-label-modern">Nationality</label>
                                        @php
                                            $country_list = DB::table('nationality')->get();
                                        @endphp
                                        <select class="form-control-modern" id="nationality" name="nationality">
                                            <option value="">Select</option>
                                            @foreach ($country_list as $item)
                                                <option value="{{ $item->nationality }}"
                                                    @if (isset($data->nationality) && $data->nationality == $item->nationality) selected @endif>
                                                    {{ $item->nationality }}
                                                </option>
                                            @endforeach

                                            @if (isset($data->nationality) && $data->nationality == 'Pakistan')
                                                <option value="Pakistan" selected>Pakistan</option>
                                            @endif
                                        </select>
                                    </div>
                                </div>

                                <!-- Specialization -->
                                <div class="col-md-3">
                                    <div class="form-group-modern">
                                        <label for="specialization_id" class="form-label-modern">Specialization</label>
                                        <select class="form-control-modern" id="specialization_id"
                                            name="specialization_id">
                                            <option value="">Select</option>
                                            <option value="5" @if (isset($data->specialization_id) && $data->specialization_id == '5') selected @endif>
                                                Power Systems</option>
                                            <option value="4" @if (isset($data->specialization_id) && $data->specialization_id == '4') selected @endif>
                                                Software Engineering</option>
                                            <option value="1" @if (isset($data->specialization_id) && $data->specialization_id == '1') selected @endif>
                                                Marketing</option>
                                            <option value="2" @if (isset($data->specialization_id) && $data->specialization_id == '2') selected @endif>
                                                Finance</option>
                                            <option value="3" @if (isset($data->specialization_id) && $data->specialization_id == '3') selected @endif>HRM
                                            </option>
                                        </select>
                                    </div>
                                </div>

                                <!-- Section -->
                                <div class="col-md-3">
                                    <div class="form-group-modern">
                                        <label for="section" class="form-label-modern">Section</label>
                                        <select class="form-control-modern" id="section" name="section">
                                            <option value="">Select</option>
                                            <option value="A" @if (isset($data->section) && $data->section == 'A') selected @endif>A
                                            </option>
                                            <option value="B" @if (isset($data->section) && $data->section == 'B') selected @endif>B
                                            </option>
                                            <option value="C" @if (isset($data->section) && $data->section == 'C') selected @endif>C
                                            </option>
                                            <option value="D" @if (isset($data->section) && $data->section == 'D') selected @endif>D
                                            </option>
                                            <option value="E" @if (isset($data->section) && $data->section == 'E') selected @endif>E
                                            </option>
                                            <option value="F" @if (isset($data->section) && $data->section == 'F') selected @endif>F
                                            </option>
                                            <option value="G" @if (isset($data->section) && $data->section == 'G') selected @endif>G
                                            </option>
                                            <option value="H" @if (isset($data->section) && $data->section == 'H') selected @endif>H
                                            </option>
                                            <option value="I" @if (isset($data->section) && $data->section == 'I') selected @endif>I
                                            </option>
                                            <option value="J" @if (isset($data->section) && $data->section == 'J') selected @endif>J
                                            </option>
                                            <option value="A1" @if (isset($data->section) && $data->section == 'A1') selected @endif>A1
                                            </option>
                                            <option value="A2" @if (isset($data->section) && $data->section == 'A2') selected @endif>A2
                                            </option>
                                            <option value="B1" @if (isset($data->section) && $data->section == 'B1') selected @endif>B1
                                            </option>
                                            <option value="B2" @if (isset($data->section) && $data->section == 'B2') selected @endif>B2
                                            </option>
                                            <option value="C1" @if (isset($data->section) && $data->section == 'C1') selected @endif>C1
                                            </option>
                                            <option value="C2" @if (isset($data->section) && $data->section == 'C2') selected @endif>C2
                                            </option>
                                            <option value="D1" @if (isset($data->section) && $data->section == 'D1') selected @endif>D1
                                            </option>
                                            <option value="D2" @if (isset($data->section) && $data->section == 'D2') selected @endif>D2
                                            </option>
                                        </select>
                                    </div>
                                </div>

                                <!-- Roll No / Seat No -->
                                <div class="col-md-3">
                                    <div class="form-group-modern">
                                        <label for="roll_no" class="form-label-modern">Roll No / Seat No</label>
                                        <input type="text" name="roll_no" id="roll_no" class="form-control-modern"
                                            value="{{ isset($data->roll_no) ? $data->roll_no : '' }}">
                                    </div>
                                </div>

                                <!-- Father Occupation -->
                                <div class="col-md-3">
                                    <div class="form-group-modern">
                                        <label for="father_occupation" class="form-label-modern">Father Occupation</label>
                                        <input type="text" name="father_occupation" id="father_occupation"
                                            value="{{ isset($data->father_occupation) ? $data->father_occupation : '' }}"
                                            class="form-control-modern">
                                    </div>
                                </div>

                                <!-- Father Work Place -->
                                <div class="col-md-6">
                                    <div class="form-group-modern">
                                        <label for="father_workplace" class="form-label-modern">Father Work Place</label>
                                        <input type="text" name="father_workplace" id="father_workplace"
                                            value="{{ isset($data->father_workplace) ? $data->father_workplace : '' }}"
                                            class="form-control-modern">
                                    </div>
                                </div>
                            @else
                                <!-- View Only Fields -->

                                <!-- Religion -->
                                <div class="col-md-3">
                                    <div class="form-group-modern">
                                        <label class="form-label-modern">Religion<span
                                                class="requiredstarcolor">*</span></label>
                                        <div class="viewonlystyle">
                                            {{ isset($data->religion) ? $data->religion : '' }}
                                        </div>
                                    </div>
                                </div>

                                <!-- Disability -->
                                <div class="col-md-3">
                                    <div class="form-group-modern">
                                        <label class="form-label-modern">Disability</label>
                                        <div class="viewonlystyle">
                                            {{ isset($data->disability) ? $data->disability : '' }}
                                        </div>
                                    </div>
                                </div>

                                <!-- Blood Group -->
                                <div class="col-md-3">
                                    <div class="form-group-modern">
                                        <label class="form-label-modern">Blood Group</label>
                                        <div class="viewonlystyle">
                                            @if (isset($data->blood_group_id))
                                                @switch($data->blood_group_id)
                                                    @case('1')
                                                        A+
                                                    @break

                                                    @case('2')
                                                        A-
                                                    @break

                                                    @case('3')
                                                        O+
                                                    @break

                                                    @case('4')
                                                        O-
                                                    @break

                                                    @case('5')
                                                        B+
                                                    @break

                                                    @case('6')
                                                        B-
                                                    @break

                                                    @case('7')
                                                        AB+
                                                    @break

                                                    @case('8')
                                                        AB-
                                                    @break

                                                    @case('9')
                                                        N/A
                                                    @break

                                                    @default
                                                        {{ $data->blood_group_id }}
                                                @endswitch
                                            @else
                                                Not specified
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <!-- Marital Status -->
                                <div class="col-md-3">
                                    <div class="form-group-modern">
                                        <label class="form-label-modern">Marital Status</label>
                                        <div class="viewonlystyle">
                                            {{ isset($data->marital_status) ? $data->marital_status : '' }}
                                        </div>
                                    </div>
                                </div>

                                <!-- Domicile -->
                                <div class="col-md-3">
                                    <div class="form-group-modern">
                                        <label class="form-label-modern">Domicile</label>
                                        <div class="viewonlystyle">
                                            @if (isset($data->domicile_id))
                                                @php
                                                    $domicile_name = DB::table('domiciles')
                                                        ->where('domicile_id', $data->domicile_id)
                                                        ->value('domicile_name');
                                                @endphp
                                                {{ $domicile_name ?: 'Not specified' }}
                                            @else
                                                Not specified
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <!-- Zone/City -->
                                <div class="col-md-3">
                                    <div class="form-group-modern">
                                        <label class="form-label-modern">Zone/City</label>
                                        <div class="viewonlystyle">
                                            @if (isset($data->zone_city_id))
                                                @php
                                                    $zone_name = DB::table('zones')
                                                        ->where('zone_id', $data->zone_city_id)
                                                        ->value('zone_name');
                                                @endphp
                                                {{ $zone_name ?: 'Not specified' }}
                                            @else
                                                Not specified
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <!-- Nationality -->
                                <div class="col-md-3">
                                    <div class="form-group-modern">
                                        <label class="form-label-modern">Nationality</label>
                                        <div class="viewonlystyle">
                                            {{ isset($data->nationality) ? $data->nationality : '' }}
                                        </div>
                                    </div>
                                </div>

                                <!-- Specialization -->
                                <div class="col-md-3">
                                    <div class="form-group-modern">
                                        <label class="form-label-modern">Specialization</label>
                                        <div class="viewonlystyle">
                                            @if (isset($data->specialization_id))
                                                @switch($data->specialization_id)
                                                    @case('5')
                                                        Power Systems
                                                    @break

                                                    @case('4')
                                                        Software Engineering
                                                    @break

                                                    @case('1')
                                                        Marketing
                                                    @break

                                                    @case('2')
                                                        Finance
                                                    @break

                                                    @case('3')
                                                        HRM
                                                    @break

                                                    @default
                                                        {{ $data->specialization_id }}
                                                @endswitch
                                            @else
                                                Not specified
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <!-- Section -->
                                <div class="col-md-3">
                                    <div class="form-group-modern">
                                        <label class="form-label-modern">Section</label>
                                        <div class="viewonlystyle">
                                            {{ isset($data->section) ? $data->section : '' }}
                                        </div>
                                    </div>
                                </div>

                                <!-- Roll No / Seat No -->
                                <div class="col-md-3">
                                    <div class="form-group-modern">
                                        <label class="form-label-modern">Roll No / Seat No</label>
                                        <div class="viewonlystyle">
                                            {{ isset($data->roll_no) ? $data->roll_no : '' }}
                                        </div>
                                    </div>
                                </div>

                                <!-- Father Occupation -->
                                <div class="col-md-3">
                                    <div class="form-group-modern">
                                        <label class="form-label-modern">Father Occupation</label>
                                        <div class="viewonlystyle">
                                            {{ isset($data->father_occupation) ? $data->father_occupation : '' }}
                                        </div>
                                    </div>
                                </div>

                                <!-- Father Work Place -->
                                <div class="col-md-6">
                                    <div class="form-group-modern">
                                        <label class="form-label-modern">Father Work Place</label>
                                        <div class="viewonlystyle">
                                            {{ isset($data->father_workplace) ? $data->father_workplace : '' }}
                                        </div>
                                    </div>
                                </div>

                            @endif
                        </div>
                    </div>

                    <!-- Step 3: Guardian Info -->
                    <!-- Step 3: Guardian Info -->
                    <div class="form-section" id="step-3">
                        <h4 class="section-title">
                            <i class="material-icons-round">family_restroom</i>
                            Guardian Information
                        </h4>
                        <div class="row stagger-animation">
                            @if ($generalinfo_rights == true && $edit_std_info == true)
                                <!-- Guardian Name -->
                                <div class="col-md-4">
                                    <div class="form-group-modern">
                                        <label for="guardian_name" class="form-label-modern">Guardian Name</label>
                                        <input type="text" class="form-control-modern" id="guardian_name"
                                            name="guardian_name"
                                            value="{{ isset($data->guardian_name) ? $data->guardian_name : '' }}">
                                    </div>
                                </div>

                                <!-- Relation with Guardian -->
                                <div class="col-md-4">
                                    <div class="form-group-modern">
                                        <label for="relation_with_guardian" class="form-label-modern">Relation With
                                            Guardian</label>
                                        <input type="text" class="form-control-modern" id="relation_with_guardian"
                                            name="relation_with_guardian"
                                            value="{{ isset($data->relation_with_guardian) ? $data->relation_with_guardian : '' }}">
                                    </div>
                                </div>

                                <!-- Filer / Non Filer -->
                                <div class="col-md-4">
                                    <div class="form-group-modern">
                                        <label for="filer_non_filer" class="form-label-modern">Filer / Non Filer</label>
                                        @php
                                            $get_filer_non_file_info = DB::table('students_enrollment')
                                                ->where('student_id', $data->student_id)
                                                ->first();
                                            $get_filer_non_file_info = fetchLowercaseResults($get_filer_non_file_info);

                                        @endphp
                                        <select id="filer_non_filer" name="filer_non_filer" class="form-control-modern">
                                            <option value="Non ATL"
                                                {{ isset($get_filer_non_file_info->filer_non_filer) && $get_filer_non_file_info->filer_non_filer == 'Non ATL' ? 'selected' : '' }}>
                                                Non ATL
                                            </option>
                                            <option value="ATL"
                                                {{ isset($get_filer_non_file_info->filer_non_filer) && $get_filer_non_file_info->filer_non_filer == 'ATL' ? 'selected' : '' }}>
                                                ATL
                                            </option>
                                            <option value="Inactive"
                                                {{ isset($get_filer_non_file_info->filer_non_filer) && $get_filer_non_file_info->filer_non_filer == 'Inactive' ? 'selected' : '' }}>
                                                Inactive
                                            </option>
                                        </select>
                                    </div>
                                </div>

                                <!-- Guardian Cell No -->
                                <div class="col-md-4">
                                    <div class="form-group-modern">
                                        <label for="guardian_cell_no" class="form-label-modern">Guardian Cell No</label>
                                        <input type="text" class="form-control-modern" id="guardian_cell_no"
                                            name="guardian_cell_no"
                                            value="{{ isset($data->guardian_cell_no) ? $data->guardian_cell_no : '' }}"
                                            maxlength="11">
                                    </div>
                                </div>

                                <!-- Guardian Email -->
                                <div class="col-md-4">
                                    <div class="form-group-modern">
                                        <label for="guardian_email" class="form-label-modern">Guardian Email</label>
                                        <input type="email" class="form-control-modern" id="guardian_email"
                                            name="guardian_email"
                                            value="{{ isset($data->guardian_email) ? $data->guardian_email : '' }}">
                                    </div>
                                </div>

                                <!-- Guardian NIC -->
                                <div class="col-md-4">
                                    <div class="form-group-modern">
                                        <label for="guardian_nic" class="form-label-modern">Guardian NIC</label>
                                        <input type="text" class="form-control-modern" id="guardian_nic"
                                            name="guardian_nic"
                                            value="{{ isset($data->guardian_nic) ? $data->guardian_nic : '' }}"
                                            maxlength="16">
                                    </div>
                                </div>

                                <!-- Tax Documents Upload -->
                                <div class="col-md-6">
                                    <div class="form-group-modern">
                                        <label class="form-label-modern">Tax Documents Upload</label>
                                        <div class="upload-section-modern">
                                            <div class="upload-info">
                                                <i class="material-icons-round"
                                                    style="color: var(--primary); margin-right: 8px;">info</i>
                                                <span style="font-size: 14px; color: var(--gray);">
                                                    <strong>Tax Attachment Instructions:</strong>
                                                </span>
                                            </div>
                                            <ul class="upload-instructions">
                                                <li>Allowed only files with extension (jpg, pdf, jpeg)</li>
                                            </ul>
                                            <div class="file-upload-modern">
                                                <input type="file" name="tax_student_documents[]" id="tax_documents"
                                                    multiple accept="image/*, application/pdf" class="file-input-modern">
                                                <label for="tax_documents" class="file-label-modern">
                                                    <i class="material-icons-round">cloud_upload</i>
                                                    <span>Choose Tax Documents</span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Existing Tax Attachments -->
                                <div class="col-md-6">
                                    <div class="form-group-modern">
                                        <label class="form-label-modern">Existing Tax Attachments</label>
                                        @php
                                            if (isset($data->student_id)) {
                                                $std_attachments_get = DB::table('students_enrollment')
                                                    ->where('student_id', $data->student_id)
                                                    ->first();
                                                $std_attachments_get = fetchLowercaseResults($std_attachments_get);
                                            }
                                        @endphp

                                        @if (isset($std_attachments_get->tax_attachments) && isset($std_attachments_get))
                                            @php
                                                $attachments_tax = json_decode($std_attachments_get->tax_attachments);
                                            @endphp

                                            <div class="attachments-container">
                                                <div class="attachments-header">
                                                    <h5 style="margin: 0 0 15px 0; color: var(--dark); font-size: 1rem;">
                                                        <i class="material-icons-round"
                                                            style="vertical-align: middle; color: var(--primary);">attachment</i>
                                                        Tax Attachments ({{ count($attachments_tax) }})
                                                    </h5>
                                                </div>

                                                <div class="attachments-grid">
                                                    @foreach ($attachments_tax as $index => $item)
                                                        @php
                                                            $extension = explode('.', $item);
                                                            $isPdf = strcmp($extension[1], 'pdf') !== 0 ? false : true;
                                                        @endphp

                                                        <div class="attachment-card">
                                                            <div class="attachment-preview">
                                                                <a href="{{ url('/') . '/public/students/university/tax/' . $student_id . '/' . $item }}"
                                                                    target="_blank" class="attachment-link">
                                                                    @if (!$isPdf)
                                                                        <i class='material-icons-round'
                                                                            style='font-size: 48px; color: var(--primary);'>image</i>
                                                                    @else
                                                                        <i class='material-icons-round'
                                                                            style='font-size: 48px; color: var(--danger);'>picture_as_pdf</i>
                                                                    @endif
                                                                </a>
                                                            </div>
                                                            <div class="attachment-info">
                                                                <span class="attachment-name">{{ $item }}</span>
                                                                <span
                                                                    class="attachment-type">{{ $isPdf ? 'PDF' : 'Image' }}</span>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @else
                                            <div class="no-attachments">
                                                <i class="material-icons-round"
                                                    style="font-size: 48px; color: var(--gray); opacity: 0.5;">folder_open</i>
                                                <p style="color: var(--gray); margin: 10px 0 0 0;">No tax attachments found
                                                </p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @else
                                <!-- View Only Mode -->

                                <!-- Guardian Name -->
                                <div class="col-md-4">
                                    <div class="form-group-modern">
                                        <label class="form-label-modern">Guardian Name</label>
                                        <div class="viewonlystyle">
                                            {{ isset($data->guardian_name) ? $data->guardian_name : '' }}
                                        </div>
                                    </div>
                                </div>

                                <!-- Relation with Guardian -->
                                <div class="col-md-4">
                                    <div class="form-group-modern">
                                        <label class="form-label-modern">Relation With Guardian</label>
                                        <div class="viewonlystyle">
                                            {{ isset($data->relation_with_guardian) ? $data->relation_with_guardian : '' }}
                                        </div>
                                    </div>
                                </div>

                                <!-- Filer / Non Filer -->
                                <div class="col-md-4">
                                    <div class="form-group-modern">
                                        <label class="form-label-modern">Filer / Non Filer</label>
                                        <div class="viewonlystyle">
                                            {{ isset($data->filer_non_filer) ? $data->filer_non_filer : '' }}
                                        </div>
                                    </div>
                                </div>

                                <!-- Guardian Cell No -->
                                <div class="col-md-4">
                                    <div class="form-group-modern">
                                        <label class="form-label-modern">Guardian Cell No</label>
                                        <div class="viewonlystyle">
                                            {{ isset($data->guardian_cell_no) ? $data->guardian_cell_no : '' }}
                                        </div>
                                    </div>
                                </div>

                                <!-- Guardian Email -->
                                <div class="col-md-4">
                                    <div class="form-group-modern">
                                        <label class="form-label-modern">Guardian Email</label>
                                        <div class="viewonlystyle">
                                            {{ isset($data->guardian_email) ? $data->guardian_email : '' }}
                                        </div>
                                    </div>
                                </div>

                                <!-- Guardian NIC -->
                                <div class="col-md-4">
                                    <div class="form-group-modern">
                                        <label class="form-label-modern">Guardian NIC</label>
                                        <div class="viewonlystyle">
                                            {{ isset($data->guardian_nic) ? $data->guardian_nic : '' }}
                                        </div>
                                    </div>
                                </div>

                                <!-- Tax Attachments Display -->
                                <div class="col-md-12">
                                    <div class="form-group-modern">
                                        <label class="form-label-modern">Tax Attachments</label>
                                        @php
                                            if (isset($data->student_id)) {
                                                $std_attachments_get = DB::table('students_enrollment')
                                                    ->where('student_id', $data->student_id)
                                                    ->first();
                                                $std_attachments_get = fetchLowercaseResults($std_attachments_get);
                                            }
                                        @endphp

                                        @if (isset($std_attachments_get->tax_attachments) && isset($std_attachments_get))
                                            @php
                                                $attachments_tax = json_decode($std_attachments_get->tax_attachments);
                                            @endphp

                                            <div class="attachments-container view-mode">
                                                <div class="attachments-header">
                                                    <h5 style="margin: 0 0 15px 0; color: var(--dark); font-size: 1rem;">
                                                        <i class="material-icons-round"
                                                            style="vertical-align: middle; color: var(--primary);">attachment</i>
                                                        Tax Attachments ({{ count($attachments_tax) }})
                                                    </h5>
                                                </div>

                                                <div class="attachments-grid">
                                                    @foreach ($attachments_tax as $index => $item)
                                                        @php
                                                            $extension = explode('.', $item);
                                                            $isPdf = strcmp($extension[1], 'pdf') !== 0 ? false : true;
                                                        @endphp

                                                        <div class="attachment-card view-only">
                                                            <div class="attachment-preview">
                                                                <a href="{{ url('/') . '/public/students/university/tax/' . $student_id . '/' . $item }}"
                                                                    target="_blank" class="attachment-link">
                                                                    @if (!$isPdf)
                                                                        <i class='material-icons-round'
                                                                            style='font-size: 48px; color: var(--primary);'>image</i>
                                                                    @else
                                                                        <i class='material-icons-round'
                                                                            style='font-size: 48px; color: var(--danger);'>picture_as_pdf</i>
                                                                    @endif
                                                                </a>
                                                            </div>
                                                            <div class="attachment-info">
                                                                <span class="attachment-name">{{ $item }}</span>
                                                                <span
                                                                    class="attachment-type">{{ $isPdf ? 'PDF' : 'Image' }}</span>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @else
                                            <div class="no-attachments">
                                                <i class="material-icons-round"
                                                    style="font-size: 48px; color: var(--gray); opacity: 0.5;">folder_open</i>
                                                <p style="color: var(--gray); margin: 10px 0 0 0;">No tax attachments found
                                                </p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Step 4: Admission Status -->
                    <!-- Step 4: Admission Status -->
                    <div class="form-section" id="step-4">
                        <h4 class="section-title">
                            <i class="material-icons-round">school</i>
                            Admission Status
                        </h4>
                        <div class="row stagger-animation">
                            @php
                                // Permission Check for Admission Status
                                $userprofile = session()->get('userinfo');
                                $admissionstatus_acl = DB::select(
                                    "select count(*) as v_found from employee_rights where page_no in (8514) and emp_id='" .
                                        $userprofile->emp_id .
                                        "'",
                                );
                                $admissionstatus_acl_role = DB::select(
                                    "select count(*) as v_found from aclon_role_rights where page_no in (8514) and role_id='" .
                                        Auth::user()->role_id .
                                        "'",
                                );
                                $admissionstatus_acl_admin = DB::select(
                                    "select admin_user as v_admin_user  from employees where emp_id='" .
                                        $userprofile->emp_id .
                                        "'",
                                );
                                $admissionstatus_acl = fetchLowercaseResults($admissionstatus_acl);
                                $admissionstatus_acl_role = fetchLowercaseResults($admissionstatus_acl_role);
                                $admissionstatus_acl_admin = fetchLowercaseResults($admissionstatus_acl_admin);

                                if (
                                    $admissionstatus_acl_admin[0]->v_admin_user == 'Y' ||
                                    $admissionstatus_acl[0]->v_found >= 1 ||
                                    $admissionstatus_acl_role[0]->v_found >= 1
                                ) {
                                    $admissionstatus_rights = true;
                                } else {
                                    $admissionstatus_rights = false;
                                }
                            @endphp

                            @if ($admissionstatus_rights == true && $edit_std_info == true)
                                <!-- Editable Admission Status Fields -->
                                <div class="col-md-4">
                                    <div class="form-group-modern">
                                        <label for="admission_type" class="form-label-modern">Admission Type</label>
                                        <select class="form-control-modern" id="admission_type" name="admission_type">
                                            <option value="Merit" @if (isset($data->admission_type) && $data->admission_type == 'Merit') selected @endif>
                                                Merit</option>
                                            <option value="Self Finance"
                                                @if (isset($data->admission_type) && $data->admission_type == 'Self Finance') selected @endif>Self Finance</option>
                                            <option value="Sponsor" @if (isset($data->admission_type) && $data->admission_type == 'Sponsor') selected @endif>
                                                Sponsor</option>
                                            <option value="Donation" @if (isset($data->admission_type) && $data->admission_type == 'Donation') selected @endif>
                                                Donation</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group-modern">
                                        <label for="admission_status" class="form-label-modern">Admission Status</label>
                                        <select class="form-control-modern" id="admission_status"
                                            name="admission_status">
                                            <option value="Confirmed" @if (isset($data->admission_status) && $data->admission_status == 'Confirmed') selected @endif>
                                                Confirmed</option>
                                            <option value="Provisional"
                                                @if (isset($data->admission_status) && $data->admission_status == 'Provisional') selected @endif>Provisional</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group-modern">
                                        <label for="academic_status" class="form-label-modern">Academic Status</label>
                                        <select class="form-control-modern" id="academic_status" name="academic_status">
                                            <option value="Regular" @if (isset($data->academic_status) && $data->academic_status == 'Regular') selected @endif>
                                                Regular</option>
                                            <option value="Repeater" @if (isset($data->academic_status) && $data->academic_status == 'Repeater') selected @endif>
                                                Repeater</option>
                                            <option value="Hold" @if (isset($data->academic_status) && $data->academic_status == 'Hold') selected @endif>Hold
                                            </option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group-modern">
                                        <label for="country_status" class="form-label-modern">Country Status</label>
                                        <select class="form-control-modern" id="country_status" name="country_status">
                                            <option value="Pakistan" @if (isset($data->country_status) && $data->country_status == 'Pakistan') selected @endif>
                                                Pakistan</option>
                                            <option value="Foreign" @if (isset($data->country_status) && $data->country_status == 'Foreign') selected @endif>
                                                Foreign</option>
                                            <option value="Saudi" @if (isset($data->country_status) && $data->country_status == 'Saudi') selected @endif>
                                                Saudi</option>
                                            <option value="Saudi-SF" @if (isset($data->country_status) && $data->country_status == 'Saudi-SF') selected @endif>
                                                Saudi-SF</option>
                                            <option value="Afghan" @if (isset($data->country_status) && $data->country_status == 'Afghan') selected @endif>
                                                Afghan</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group-modern">
                                        <label for="ledger_currency" class="form-label-modern">Ledger Currency</label>
                                        <select class="form-control-modern" id="ledger_currency" name="ledger_currency">
                                            <option value="Rs" @if (isset($data->ledger_currency) && $data->ledger_currency == 'Rs') selected @endif>Rs
                                            </option>
                                            <option value="$" @if (isset($data->ledger_currency) && $data->ledger_currency == '$') selected @endif>$
                                            </option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group-modern">
                                        <label for="entry_test_per" class="form-label-modern">Entry Test
                                            Percentage</label>
                                        <input type="text" class="form-control-modern" id="entry_test_per"
                                            name="entry_test_per"
                                            value="{{ isset($data->entry_test_per) ? $data->entry_test_per : '' }}">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group-modern">
                                        <label for="entry_test_date" class="form-label-modern">Entry Test Date</label>
                                        <input type="date" class="form-control-modern" id="entry_test_date"
                                            name="entry_test_date"
                                            value="{{ isset($data->entry_test_date) ? date('Y-m-d', strtotime($data->entry_test_date)) : '' }}">
                                    </div>
                                </div>
                            @else
                                <!-- View Only Admission Status Fields -->
                                <div class="col-md-4">
                                    <div class="form-group-modern">
                                        <label class="form-label-modern">Admission Type</label>
                                        <div class="viewonlystyle">
                                            {{ isset($data->admission_type) ? $data->admission_type : '' }}
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group-modern">
                                        <label class="form-label-modern">Admission Status</label>
                                        <div class="viewonlystyle">
                                            {{ isset($data->admission_status) ? $data->admission_status : '' }}
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group-modern">
                                        <label class="form-label-modern">Academic Status</label>
                                        <div class="viewonlystyle">
                                            {{ isset($data->academic_status) ? $data->academic_status : '' }}
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group-modern">
                                        <label class="form-label-modern">Country Status</label>
                                        <div class="viewonlystyle">
                                            {{ isset($data->country_status) ? $data->country_status : '' }}
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group-modern">
                                        <label class="form-label-modern">Ledger Currency</label>
                                        <div class="viewonlystyle">
                                            {{ isset($data->ledger_currency) ? $data->ledger_currency : '' }}
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group-modern">
                                        <label class="form-label-modern">Entry Test Percentage</label>
                                        <div class="viewonlystyle">
                                            {{ isset($data->entry_test_per) ? $data->entry_test_per : '' }}
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group-modern">
                                        <label class="form-label-modern">Entry Test Date</label>
                                        <div class="viewonlystyle">
                                            {{ isset($data->entry_test_date) ? date('Y-m-d', strtotime($data->entry_test_date)) : '' }}
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Step 5: Academic Detail -->
                    <div class="form-section" id="step-5">
                        <h4 class="section-title">
                            <i class="material-icons-round">library_books</i>
                            Academic Details
                        </h4>
                        <div class="row stagger-animation">
                            <div class="col-md-12">
                                <div class="academic-section-modern">
                                    <div class="section-header-modern">
                                        <div class="section-header-content">
                                            <div class="section-header-icon">
                                                <i class="material-icons-round">school</i>
                                            </div>
                                            <div>
                                                <h3 class="section-title-modern">Academic History</h3>
                                                <p class="section-subtitle-modern">Student's educational background and
                                                    qualifications</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="table-container-modern">
                                        <div class="table-responsive-modern">
                                            <table class="table-modern" aria-label="Academic Detail">
                                                <thead>
                                                    <tr>
                                                        <th class="t-Report-colHead" align="left" id="SNO">
                                                            <div class="table-header-content">
                                                                <i class="material-icons-round">format_list_numbered</i>
                                                                Sno
                                                            </div>
                                                        </th>
                                                        <th class="t-Report-colHead" align="left" id="QUALIFICATION">
                                                            <div class="table-header-content">
                                                                <i class="material-icons-round">menu_book</i>
                                                                Qualification
                                                            </div>
                                                        </th>
                                                        <th class="t-Report-colHead" align="left" id="SPECIALIZATION">
                                                            <div class="table-header-content">
                                                                <i class="material-icons-round">category</i>
                                                                Specialization
                                                            </div>
                                                        </th>
                                                        <th class="t-Report-colHead" align="left" id="INSTITUTE">
                                                            <div class="table-header-content">
                                                                <i class="material-icons-round">account_balance</i>
                                                                Institute
                                                            </div>
                                                        </th>
                                                        <th class="t-Report-colHead" align="left" id="BOARD">
                                                            <div class="table-header-content">
                                                                <i class="material-icons-round">business</i>
                                                                Board/University
                                                            </div>
                                                        </th>
                                                        <th class="t-Report-colHead" align="left" id="EXAM_ROLLNO">
                                                            <div class="table-header-content">
                                                                <i class="material-icons-round">badge</i>
                                                                Exam Rollno
                                                            </div>
                                                        </th>
                                                        <th class="t-Report-colHead" align="center" id="PASSING_YEAR">
                                                            <div class="table-header-content">
                                                                <i class="material-icons-round">calendar_today</i>
                                                                Passing Year
                                                            </div>
                                                        </th>
                                                        <th class="t-Report-colHead" align="left" id="ANNUAL_SUPPLY">
                                                            <div class="table-header-content">
                                                                <i class="material-icons-round">autorenew</i>
                                                                Annual Supply
                                                            </div>
                                                        </th>
                                                        <th class="t-Report-colHead" align="right" id="OBTAINED_MARKS">
                                                            <div class="table-header-content">
                                                                <i class="material-icons-round">score</i>
                                                                Obtained Marks
                                                            </div>
                                                        </th>
                                                        <th class="t-Report-colHead" align="center" id="TOTAL_MARKS">
                                                            <div class="table-header-content">
                                                                <i class="material-icons-round">summarize</i>
                                                                Total Marks
                                                            </div>
                                                        </th>
                                                        <th class="t-Report-colHead" align="right" id="PER">
                                                            <div class="table-header-content">
                                                                <i class="material-icons-round">percent</i>
                                                                %age
                                                            </div>
                                                        </th>
                                                        <th class="t-Report-colHead" align="right" id="GPA">
                                                            <div class="table-header-content">
                                                                <i class="material-icons-round">grade</i>
                                                                GPA
                                                            </div>
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @php
                                                        if (isset($student_id)) {
                                                            $student_academic_details_list = DB::table(
                                                                'student_academic_detail',
                                                            )
                                                                ->where('student_id', $student_id)
                                                                ->orderby('sno', 'asc')
                                                                ->get();
                                                            $student_academic_details_list = fetchLowercaseResults(
                                                                $student_academic_details_list,
                                                            );
                                                        } else {
                                                            $student_academic_details_list = [];
                                                        }
                                                    @endphp

                                                    @forelse ($student_academic_details_list as $key=>$item)
                                                        <tr class="academic-row" data-aos="fade-up"
                                                            data-aos-delay="{{ $key * 50 }}">
                                                            <td class="t-Report-cell" headers="SNO">
                                                                <div class="cell-content">
                                                                    <span
                                                                        class="serial-number">{{ $item->sno }}</span>
                                                                </div>
                                                            </td>
                                                            <td class="t-Report-cell" headers="QUALIFICATION">
                                                                <div class="cell-content">
                                                                    @php
                                                                        if (isset($item->eligibility_id)) {
                                                                            $get_eligibility_data = DB::table(
                                                                                'eligibility_crieteria',
                                                                            )
                                                                                ->where(
                                                                                    'eligibility_id',
                                                                                    $item->eligibility_id,
                                                                                )
                                                                                ->first();
                                                                            $get_eligibility_data = fetchLowercaseResults(
                                                                                $get_eligibility_data,
                                                                            );

                                                                            $eligibility =
                                                                                $get_eligibility_data->eligibility;
                                                                        } else {
                                                                            $eligibility = '';
                                                                        }
                                                                    @endphp
                                                                    <strong>{{ $eligibility }}</strong>
                                                                </div>
                                                            </td>
                                                            <td class="t-Report-cell" headers="SPECIALIZATION">
                                                                <div class="cell-content">
                                                                    {{ $item->specialization }}
                                                                </div>
                                                            </td>
                                                            <td class="t-Report-cell" headers="INSTITUTE">
                                                                <div class="cell-content">
                                                                    {{ $item->institute }}
                                                                </div>
                                                            </td>
                                                            <td class="t-Report-cell" headers="BOARD">
                                                                <div class="cell-content">
                                                                    {{ $item->board }}
                                                                </div>
                                                            </td>
                                                            <td class="t-Report-cell" headers="EXAM_ROLLNO">
                                                                <div class="cell-content">
                                                                    <code
                                                                        class="roll-number">{{ $item->exam_rollno }}</code>
                                                                </div>
                                                            </td>
                                                            <td class="t-Report-cell" align="center"
                                                                headers="PASSING_YEAR">
                                                                <div class="cell-content">
                                                                    <span
                                                                        class="year-badge">{{ $item->passing_year }}</span>
                                                                </div>
                                                            </td>
                                                            <td class="t-Report-cell" headers="ANNUAL_SUPPLY">
                                                                <div class="cell-content">
                                                                    <span
                                                                        class="supply-status {{ strtolower($item->annual_supply) }}">
                                                                        {{ $item->annual_supply }}
                                                                    </span>
                                                                </div>
                                                            </td>
                                                            <td class="t-Report-cell" align="right"
                                                                headers="OBTAINED_MARKS">
                                                                <div class="cell-content">
                                                                    <span
                                                                        class="marks-obtained">{{ $item->obtained_marks }}</span>
                                                                </div>
                                                            </td>
                                                            <td class="t-Report-cell" align="right"
                                                                headers="TOTAL_MARKS">
                                                                <div class="cell-content">
                                                                    <span
                                                                        class="marks-total">{{ $item->total_marks }}</span>
                                                                </div>
                                                            </td>
                                                            <td class="t-Report-cell" align="right" headers="PER">
                                                                <div class="cell-content">
                                                                    @php
                                                                        $std_per =
                                                                            $item->obtained_marks != 0 &&
                                                                            $item->total_marks != 0
                                                                                ? ($item->obtained_marks /
                                                                                        $item->total_marks) *
                                                                                    100
                                                                                : null;
                                                                    @endphp
                                                                    @if ($std_per != 0)
                                                                        <span
                                                                            class="percentage {{ $std_per >= 60 ? 'high' : ($std_per >= 40 ? 'medium' : 'low') }}">
                                                                            {{ number_format($std_per, 2) }}%
                                                                        </span>
                                                                    @else
                                                                        <span class="percentage na">N/A</span>
                                                                    @endif
                                                                </div>
                                                            </td>
                                                            <td class="t-Report-cell" align="right" headers="GPA">
                                                                <div class="cell-content">
                                                                    @if ($item->gpa)
                                                                        <span
                                                                            class="gpa-score {{ $item->gpa >= 3.0 ? 'high' : ($item->gpa >= 2.0 ? 'medium' : 'low') }}">
                                                                            {{ $item->gpa }}
                                                                        </span>
                                                                    @else
                                                                        <span class="gpa-score na">-</span>
                                                                    @endif
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="12" class="no-records-cell">
                                                                <div class="no-records-content">
                                                                    <i class="material-icons-round">inbox</i>
                                                                    <h4>No Academic Records Found</h4>
                                                                    <p>No academic details available for this student.</p>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                    <!-- Action Buttons -->
                                    <div class="academic-actions-modern">
                                        @if (isset($student_id))
                                            @php
                                                $userprofile = session()->get('userinfo');
                                                $academic_acl = DB::select(
                                                    "select count(*) as v_found from employee_rights where page_no in (8512,8513) and emp_id='" .
                                                        $userprofile->emp_id .
                                                        "'",
                                                );
                                                $academic_acl_role = DB::select(
                                                    "select count(*) as v_found from aclon_role_rights where page_no in (8512,8513) and role_id='" .
                                                        Auth::user()->role_id .
                                                        "'",
                                                );
                                                $academic_acl_admin = DB::select(
                                                    "select admin_user as v_admin_user  from employees where emp_id='" .
                                                        $userprofile->emp_id .
                                                        "'",
                                                );
                                                $academic_acl = fetchLowercaseResults($academic_acl);
                                                $academic_acl_role = fetchLowercaseResults($academic_acl_role);
                                                $academic_acl_admin = fetchLowercaseResults($academic_acl_admin);

                                                if (
                                                    $academic_acl_admin[0]->v_admin_user == 'Y' ||
                                                    $academic_acl[0]->v_found >= 1 ||
                                                    $academic_acl_role[0]->v_found >= 1
                                                ) {
                                                    $academic_rights = true;
                                                } else {
                                                    $academic_rights = false;
                                                }
                                            @endphp

                                            @if ($academic_rights == true && $edit_std_info == true)
                                                <div class="action-buttons-group">
                                                    <a href="{{ route('student-academic-details') }}?id={{ base64_encode($student_id) }}"
                                                        class="btn-modern academic-action-btn">
                                                        <i class="material-icons-round">add_circle</i>
                                                        Add / Edit Academic Detail
                                                    </a>

                                                    @if (count($student_academic_details_list) > 0)
                                                        <button type="button"
                                                            class="btn-outline-modern academic-action-btn"
                                                            id="print-academic-records">
                                                            <i class="material-icons-round">print</i>
                                                            Print Records
                                                        </button>

                                                        <button type="button"
                                                            class="btn-outline-modern academic-action-btn"
                                                            id="export-academic-data">
                                                            <i class="material-icons-round">download</i>
                                                            Export Data
                                                        </button>
                                                    @endif
                                                </div>
                                            @endif
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Step 6: Documents -->
                    <!-- Step 6: Documents -->
                    <div class="form-section" id="step-6">
                        <h4 class="section-title">
                            <i class="material-icons-round">attachment</i>
                            Student Documents
                        </h4>
                        <div class="row stagger-animation">
                            <!-- Degree Title Selection -->
                            @php
                                $std_degree_userRights = User::userhaspermission(10144);
                            @endphp
                            @if ($std_degree_userRights == true && $edit_std_info == true)
                                <div class="col-md-4">
                                    <div class="form-group-modern">
                                        <label for="degree_title_id" class="form-label-modern">Select Degree
                                            Title</label>
                                        @php
                                            if (isset($data->student_id)) {
                                                $std_degree_get = DB::table('students_enrollment')
                                                    ->where('student_id', $data->student_id)
                                                    ->first();
                                                $std_degree_get = fetchLowercaseResults($std_degree_get);

                                                $degree_list = DB::table('degree_title')
                                                    ->where('faculty_id', $data->faculty_id)
                                                    ->orderby('id', 'asc')
                                                    ->get();
                                                $degree_list = fetchLowercaseResults($degree_list);
                                            } else {
                                                $degree_list = [];
                                            }
                                        @endphp
                                        <select class="form-control-modern" id="degree_title_id"
                                            name="degree_title_id">
                                            <option value="">Select Degree</option>
                                            @foreach ($degree_list as $item)
                                                <option value="{{ $item->id }}"
                                                    @if (isset($std_degree_get->degree_title_id) && $std_degree_get->degree_title_id == $item->id) selected @endif>
                                                    {{ $item->degree_title }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-8"></div>
                            @endif

                            <!-- Document Upload Section -->
                            <div class="col-md-8">
                                <div class="form-group-modern">
                                    @php
                                        $std_degree_add_userRights = User::userhaspermission(10148);
                                    @endphp
                                    @if ($std_degree_add_userRights == true && $edit_std_info == true)
                                        <div class="upload-section-modern">
                                            <label class="form-label-modern">
                                                <i class="material-icons-round"
                                                    style="vertical-align: middle; margin-right: 8px;">cloud_upload</i>
                                                Upload Student Documents
                                            </label>
                                            <div class="upload-instructions">
                                                <div class="instruction-header">
                                                    <span style="color: var(--primary); font-weight: bold;">Attachment
                                                        Instructions:</span>
                                                </div>
                                                <ul class="instruction-list">
                                                    <li class="instruction-item">
                                                        <i class="material-icons-round"
                                                            style="font-size: 16px; color: var(--success); vertical-align: middle;">check_circle</i>
                                                        Allowed file types: JPG, PDF, JPEG
                                                    </li>
                                                    <li class="instruction-item">
                                                        <i class="material-icons-round"
                                                            style="font-size: 16px; color: var(--success); vertical-align: middle;">check_circle</i>
                                                        You can select multiple files from different folders
                                                    </li>
                                                    <li class="instruction-item">
                                                        <i class="material-icons-round"
                                                            style="font-size: 16px; color: var(--success); vertical-align: middle;">check_circle</i>
                                                        Maximum file size: 10MB per file
                                                    </li>
                                                </ul>
                                            </div>

                                            <div class="file-upload-area">
                                                <input type="file" name="student_documents[]"
                                                    id="student_documents" multiple accept="image/*, application/pdf"
                                                    class="file-input-modern">
                                                <div class="upload-placeholder">
                                                    <i class="material-icons-round"
                                                        style="font-size: 48px; color: var(--primary); margin-bottom: 10px;">cloud_upload</i>
                                                    <p style="margin: 0; color: var(--gray);">Click to browse or drag and
                                                        drop files here</p>
                                                    <small style="color: var(--gray);">Supports: JPG, JPEG, PDF</small>
                                                </div>
                                            </div>

                                            <div id="file-preview" class="file-preview-container"
                                                style="display: none;">
                                                <h6 style="margin: 15px 0 10px 0; color: var(--dark);">Selected Files:
                                                </h6>
                                                <div id="file-list" class="file-list"></div>
                                            </div>
                                        </div>
                                    @else
                                        <div class="no-permission-message">
                                            <i class="material-icons-round"
                                                style="font-size: 48px; color: var(--gray); margin-bottom: 10px;">lock</i>
                                            <p style="color: var(--gray); margin: 0;">You don't have permission to upload
                                                documents</p>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Existing Documents Section -->
                            <div class="col-md-12">
                                <div class="existing-documents-section">
                                    <h5 class="section-subtitle">
                                        <i class="material-icons-round" style="vertical-align: middle;">folder</i>
                                        Existing Documents
                                    </h5>

                                    @php
                                        $attachments = [];

                                        if (isset($data->student_id)) {
                                            $std_attachments_get = DB::table('students_enrollment')
                                                ->where('student_id', $data->student_id)
                                                ->first();

                                            $std_attachments_get = fetchLowercaseResults($std_attachments_get);
                                        }
                                    @endphp

                                    @if (isset($std_attachments_get->attachments) && isset($std_attachments_get))
                                        @php
                                            $decoded = json_decode($std_attachments_get->attachments, true);

                                            // Ensure it's an array
                                            if (is_array($decoded)) {
                                                $attachments = $decoded;
                                            }
                                            // $std_attach_userRights = User::userhaspermission(10143);
                                        @endphp

                                        <div class="documents-table-container">
                                            {{-- @if ($std_attach_userRights == true && $edit_std_info == true) --}}
                                            <div class="table-actions">
                                                <button type="button" class="btn-modern btn-danger"
                                                    id="delete-selected" style="display: none;">
                                                    <i class="material-icons-round">delete</i>
                                                    Delete Selected
                                                </button>
                                            </div>
                                            {{-- @endif --}}

                                            <div class="table-responsive">
                                                <table class="documents-table">
                                                    <thead>
                                                        <tr>
                                                            {{-- @if ($std_attach_userRights == true && $edit_std_info == true) --}}
                                                            <th width="50" class="text-center">
                                                                <input type="checkbox" id="checkedAll"
                                                                    class="largerCheckbox">
                                                            </th>
                                                            {{-- @endif --}}
                                                            <th>Document Preview</th>
                                                            <th>File Name</th>
                                                            <th>File Type</th>
                                                            <th>Actions</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($attachments as $item)
                                                            @php
                                                                $extension = pathinfo($item, PATHINFO_EXTENSION);
                                                                $isPdf = strtolower($extension) === 'pdf';
                                                                $fileUrl =
                                                                    url('/') .
                                                                    '/public/students/university/' .
                                                                    $student_id .
                                                                    '/' .
                                                                    $item;
                                                            @endphp
                                                            <tr class="document-row">
                                                                {{-- @if ($std_attach_userRights == true && $edit_std_info == true) --}}
                                                                <td class="text-center">
                                                                    <input type="checkbox"
                                                                        class="delete-checkbox checkSingle largerCheckbox"
                                                                        value="{{ $item }}">
                                                                </td>
                                                                {{-- @endif --}}
                                                                <td>
                                                                    <div class="document-preview">
                                                                        @if ($isPdf)
                                                                            <div class="pdf-preview">
                                                                                <i class="material-icons-round"
                                                                                    style="font-size: 48px; color: var(--danger);">picture_as_pdf</i>
                                                                            </div>
                                                                        @else
                                                                            <div class="image-preview">
                                                                                <img src="{{ $fileUrl }}"
                                                                                    alt="Document Preview"
                                                                                    class="preview-image"
                                                                                    onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                                                                <div class="image-placeholder"
                                                                                    style="display: none;">
                                                                                    <i class="material-icons-round"
                                                                                        style="font-size: 48px; color: var(--primary);">image</i>
                                                                                </div>
                                                                            </div>
                                                                        @endif
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <div class="file-info">
                                                                        <div class="file-name">{{ $item }}</div>
                                                                        <div class="file-size"
                                                                            style="color: var(--gray); font-size: 0.8rem;">
                                                                            {{-- You can add file size here if available --}}
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <span
                                                                        class="file-type-badge {{ $isPdf ? 'badge-pdf' : 'badge-image' }}">
                                                                        {{ $isPdf ? 'PDF' : 'IMAGE' }}
                                                                    </span>
                                                                </td>
                                                                <td>
                                                                    <div class="action-buttons">
                                                                        <a href="{{ $fileUrl }}" target="_blank"
                                                                            class="btn-action btn-view"
                                                                            title="View Document">
                                                                            <i class="material-icons-round">visibility</i>
                                                                        </a>
                                                                        <a href="{{ $fileUrl }}" download
                                                                            class="btn-action btn-download"
                                                                            title="Download Document">
                                                                            <i class="material-icons-round">download</i>
                                                                        </a>
                                                                        {{-- @if ($std_attach_userRights == true && $edit_std_info == true) --}}
                                                                        <button type="button"
                                                                            class="btn-action btn-delete-single"
                                                                            data-filename="{{ $item }}"
                                                                            title="Delete Document">
                                                                            <i class="material-icons-round">delete</i>
                                                                        </button>
                                                                        {{-- @endif --}}
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>

                                            @if (count($attachments) === 0)
                                                <div class="no-documents-message">
                                                    <i class="material-icons-round"
                                                        style="font-size: 64px; color: var(--gray); margin-bottom: 15px;">folder_open</i>
                                                    <h5 style="color: var(--gray); margin: 0 0 10px 0;">No Documents Found
                                                    </h5>
                                                    <p style="color: var(--gray); margin: 0;">Upload documents using the
                                                        form above.</p>
                                                </div>
                                            @endif
                                        </div>
                                    @else
                                        <div class="no-documents-message">
                                            <i class="material-icons-round"
                                                style="font-size: 64px; color: var(--gray); margin-bottom: 15px;">folder_open</i>
                                            <h5 style="color: var(--gray); margin: 0 0 10px 0;">No Documents Available
                                            </h5>
                                            <p style="color: var(--gray); margin: 0;">No documents have been uploaded for
                                                this student yet.</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="action-buttons">
                        <button type="button" class="btn-outline-modern" id="prev-btn">
                            <i class="material-icons-round">arrow_back</i>
                            Previous
                        </button>
                        <button type="button" class="btn-outline-modern" id="next-btn">
                            Next
                            <i class="material-icons-round">arrow_forward</i>
                        </button>
                        @php
                            $conditions = [
                                $updateallinfo_rights && $generalinfo_rights && $edit_std_info,
                                $generalinfo_rights && $edit_std_info,
                                $userRights_edit_enrolment_no && $edit_std_info,
                                $admissionstatus_rights && $edit_std_info,
                                $std_degree_userRights && $edit_std_info,
                                $std_degree_add_userRights && $edit_std_info,
                                $std_attach_userRights && $edit_std_info,
                            ];
                            $showButton = in_array(true, $conditions);
                        @endphp
                        @if ($showButton)
                            <button type="submit" class="btn-modern profiledatasubmit">
                                <i class="material-icons-round">save</i>
                                Apply Changes
                            </button>
                        @endif
                    </div>
                </form>
            </div>
        @endif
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

    <!-- Conditional Scripts Based on User Permissions -->
    @if ($showButton)
        <script>
            $(document).ready(function() {
                $('.profiledatasubmit').show();
            });
        </script>
    @else
        <script>
            $(document).ready(function() {
                $('.profiledatasubmit').hide();
                $('[href="#finish"]').hide();
            });
        </script>
    @endif

    <!-- Show/Hide Profile Data Based on View Conditions -->
    @if (isset($show_all_view) && $show_all_view == true)
        <script>
            $(document).ready(function() {
                $('.t-Body-title').show();
                $('.profiledata').show();
            });
        </script>
    @endif

    <!-- Auto-click Academic Detail Tab if Requested -->
    @if (isset($_GET['academic_detail_tab']))
        <script>
            $(document).ready(function() {
                $("#empForm-t-4").click();
            });
        </script>
    @endif

    <!-- Main JavaScript Functionality -->
    <script>
        // Initialize when DOM is fully loaded
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize AOS (Animate On Scroll)
            AOS.init({
                duration: 800,
                easing: 'ease-in-out',
                once: true
            });

            // Custom Wizard Navigation System
            let currentStep = 1;
            const totalSteps = 6;

            /**
             * Show specific step in the wizard
             * @param {number} step - Step number to show (1-6)
             */
            function showStep(step) {
                // Hide all form sections
                document.querySelectorAll('.form-section').forEach(section => {
                    section.style.display = 'none';
                    section.classList.remove('active');
                });

                // Show current step with smooth animation
                const currentSection = document.getElementById(`step-${step}`);
                if (currentSection) {
                    currentSection.style.display = 'block';
                    setTimeout(() => {
                        currentSection.classList.add('active');
                    }, 50);
                }

                // Update step indicators visual state
                document.querySelectorAll('.step-item').forEach((item, index) => {
                    item.classList.remove('active', 'done');
                    if (index + 1 < step) {
                        item.classList.add('done');
                    } else if (index + 1 === step) {
                        item.classList.add('active');
                    }
                });

                // Update navigation button visibility
                const prevBtn = document.getElementById('prev-btn');
                const nextBtn = document.getElementById('next-btn');

                if (prevBtn) prevBtn.style.display = step === 1 ? 'none' : 'flex';
                if (nextBtn) nextBtn.style.display = step === totalSteps ? 'none' : 'flex';
            }

            // Navigation event listeners
            const nextBtn = document.getElementById('next-btn');
            const prevBtn = document.getElementById('prev-btn');

            if (nextBtn) {
                nextBtn.addEventListener('click', function() {
                    if (currentStep < totalSteps) {
                        currentStep++;
                        showStep(currentStep);
                    }
                });
            }

            if (prevBtn) {
                prevBtn.addEventListener('click', function() {
                    if (currentStep > 1) {
                        currentStep--;
                        showStep(currentStep);
                    }
                });
            }

            // Step click navigation
            document.querySelectorAll('.step-item').forEach((item, index) => {
                item.addEventListener('click', function() {
                    currentStep = index + 1;
                    showStep(currentStep);
                });
            });

            // Initialize first step
            showStep(1);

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

            // Enhanced search functionality with visual feedback
            const searchBtn = document.getElementById('btn_search_name_2');
            if (searchBtn) {
                searchBtn.addEventListener('click', function() {
                    const searchValue = document.getElementById('search_student').value;
                    if (searchValue.length > 0) {
                        this.classList.add('animate-pulse');
                        setTimeout(() => {
                            this.classList.remove('animate-pulse');
                            document.getElementById('std_main_search').submit();
                        }, 1000);
                    }
                });
            }

            // Card hover effects
            const cards = document.querySelectorAll('.search-card, .profile-card, .wizard-modern');
            cards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-5px) scale(1.01)';
                });

                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0) scale(1)';
                });
            });

            // Enhanced form validation
            const form = document.getElementById('empForm');
            if (form) {
                form.addEventListener('submit', function(e) {
                    const requiredFields = form.querySelectorAll('[required]');
                    let isValid = true;

                    requiredFields.forEach(field => {
                        if (!field.value.trim()) {
                            isValid = false;
                            field.classList.add('error');

                            // Add shake animation for invalid fields
                            field.classList.add('animate__animated', 'animate__headShake');
                            setTimeout(() => {
                                field.classList.remove('animate__animated',
                                    'animate__headShake');
                            }, 1000);
                        } else {
                            field.classList.remove('error');
                            field.classList.add('valid');
                        }
                    });

                    if (!isValid) {
                        e.preventDefault();

                        // Show error message with animation
                        const errorDiv = document.createElement('div');
                        errorDiv.className = 'alert-danger';
                        errorDiv.innerHTML =
                            '<i class="material-icons-round" style="vertical-align: middle; margin-right: 8px;">error</i> Please fill in all required fields.';
                        errorDiv.style.animation = 'shake 0.5s ease-in-out';

                        form.prepend(errorDiv);
                        setTimeout(() => {
                            if (errorDiv.parentNode) {
                                errorDiv.remove();
                            }
                        }, 5000);
                    }
                });
            }

            // Checkbox functionality for bulk operations
            const checkedAll = document.getElementById('checkedAll');
            if (checkedAll) {
                checkedAll.addEventListener('change', function() {
                    const checkboxes = document.querySelectorAll('.checkSingle');
                    checkboxes.forEach(checkbox => {
                        checkbox.checked = this.checked;
                    });
                });
            }

            // Delete selected functionality
            const deleteSelected = document.getElementById('delete-selected');
            if (deleteSelected) {
                deleteSelected.addEventListener('click', function() {
                    const selectedItems = [];
                    document.querySelectorAll('.delete-checkbox:checked').forEach(checkbox => {
                        selectedItems.push(checkbox.value);
                    });

                    if (selectedItems.length > 0) {
                        console.log('Deleting items:', selectedItems);
                        // AJAX deletion logic will be handled in jQuery section
                    }
                });
            }

            // File upload enhancement
            const fileInput = document.getElementById('tax_documents');
            const fileLabel = document.querySelector('.file-label-modern');

            if (fileInput && fileLabel) {
                fileInput.addEventListener('change', function() {
                    if (this.files.length > 0) {
                        const fileCount = this.files.length;
                        const fileText = fileCount === 1 ? '1 file selected' :
                            `${fileCount} files selected`;
                        fileLabel.innerHTML =
                            `<i class="material-icons-round">check_circle</i><span>${fileText}</span>`;
                        fileLabel.style.background = 'var(--success)';
                    } else {
                        fileLabel.innerHTML =
                            `<i class="material-icons-round">cloud_upload</i><span>Choose Tax Documents</span>`;
                        fileLabel.style.background = 'var(--primary)';
                    }
                });
            }

            // Attachment card hover effects
            const attachmentCards = document.querySelectorAll('.attachment-card');
            attachmentCards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-3px)';
                    this.style.boxShadow = 'var(--shadow-sm)';
                });

                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                    this.style.boxShadow = 'none';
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
        });

        // File upload and document management functionality
        document.addEventListener('DOMContentLoaded', function() {
            // File upload preview functionality
            const fileInput = document.getElementById('student_documents');
            const filePreview = document.getElementById('file-preview');
            const fileList = document.getElementById('file-list');
            const uploadArea = document.querySelector('.file-upload-area');

            if (fileInput && uploadArea) {
                // Drag and drop functionality
                ['dragover', 'dragleave', 'drop'].forEach(eventName => {
                    uploadArea.addEventListener(eventName, function(e) {
                        e.preventDefault();
                        if (eventName === 'dragover') {
                            this.classList.add('dragover');
                        } else if (eventName === 'dragleave' || eventName === 'drop') {
                            this.classList.remove('dragover');
                        }

                        if (eventName === 'drop') {
                            fileInput.files = e.dataTransfer.files;
                            updateFilePreview();
                        }
                    });
                });

                // File input change event
                fileInput.addEventListener('change', updateFilePreview);

                function updateFilePreview() {
                    if (!fileList) return;

                    fileList.innerHTML = '';

                    if (fileInput.files.length > 0) {
                        if (filePreview) filePreview.style.display = 'block';

                        Array.from(fileInput.files).forEach((file, index) => {
                            const fileItem = document.createElement('div');
                            fileItem.className = 'file-item';

                            const fileSize = (file.size / (1024 * 1024)).toFixed(2) + ' MB';
                            const isImage = file.type.startsWith('image/');
                            const isPDF = file.type === 'application/pdf';

                            fileItem.innerHTML = `
                                <div class="file-info-preview">
                                    <div class="file-icon">
                                        <i class="material-icons-round">
                                            ${isImage ? 'image' : isPDF ? 'picture_as_pdf' : 'insert_drive_file'}
                                        </i>
                                    </div>
                                    <div class="file-details">
                                        <div class="file-name-preview">${file.name}</div>
                                        <div class="file-size-preview">${fileSize}</div>
                                    </div>
                                </div>
                                <button type="button" class="file-remove" data-index="${index}">
                                    <i class="material-icons-round">close</i>
                                </button>
                            `;

                            fileList.appendChild(fileItem);
                        });

                        // Add remove file functionality
                        document.querySelectorAll('.file-remove').forEach(button => {
                            button.addEventListener('click', function() {
                                const index = parseInt(this.getAttribute('data-index'));
                                removeFileFromInput(index);
                            });
                        });
                    } else {
                        if (filePreview) filePreview.style.display = 'none';
                    }
                }

                function removeFileFromInput(index) {
                    const dt = new DataTransfer();
                    const files = Array.from(fileInput.files);

                    files.forEach((file, i) => {
                        if (i !== index) {
                            dt.items.add(file);
                        }
                    });

                    fileInput.files = dt.files;
                    updateFilePreview();
                }
            }

            // Enhanced checkbox functionality for document management
            const checkedAll = document.getElementById('checkedAll');
            if (checkedAll) {
                checkedAll.addEventListener('change', function() {
                    const checkboxes = document.querySelectorAll('.checkSingle');
                    checkboxes.forEach(checkbox => {
                        checkbox.checked = this.checked;
                    });
                    updateDeleteButton();
                });

                // Individual checkbox change handlers
                document.querySelectorAll('.checkSingle').forEach(checkbox => {
                    checkbox.addEventListener('change', function() {
                        updateDeleteButton();
                        updateSelectAllCheckbox();
                    });
                });

                function updateDeleteButton() {
                    const deleteBtn = document.getElementById('delete-selected');
                    if (!deleteBtn) return;

                    const checkedCount = document.querySelectorAll('.checkSingle:checked').length;

                    if (checkedCount > 0) {
                        deleteBtn.style.display = 'inline-flex';
                        deleteBtn.innerHTML =
                            `<i class="material-icons-round">delete</i> Delete Selected (${checkedCount})`;
                    } else {
                        deleteBtn.style.display = 'none';
                    }
                }

                function updateSelectAllCheckbox() {
                    const checkboxes = document.querySelectorAll('.checkSingle');
                    const checkedCount = document.querySelectorAll('.checkSingle:checked').length;

                    if (checkedCount === 0) {
                        checkedAll.checked = false;
                        checkedAll.indeterminate = false;
                    } else if (checkedCount === checkboxes.length) {
                        checkedAll.checked = true;
                        checkedAll.indeterminate = false;
                    } else {
                        checkedAll.checked = false;
                        checkedAll.indeterminate = true;
                    }
                }

                // Initialize on load
                updateDeleteButton();
            }

            // Single document deletion
            document.querySelectorAll('.btn-delete-single').forEach(button => {
                button.addEventListener('click', function() {
                    const filename = this.getAttribute('data-filename');
                    if (filename && confirm(`Are you sure you want to delete "${filename}"?`)) {
                        deleteSingleDocument(filename, this.closest('.document-row'));
                    }
                });
            });

            // Bulk document deletion
            const deleteSelectedBtn = document.getElementById('delete-selected');
            if (deleteSelectedBtn) {
                deleteSelectedBtn.addEventListener('click', function() {
                    const selectedItems = [];
                    document.querySelectorAll('.delete-checkbox:checked').forEach(checkbox => {
                        selectedItems.push(checkbox.value);
                    });

                    if (selectedItems.length > 0 && confirm(
                            `Are you sure you want to delete ${selectedItems.length} selected document(s)?`
                        )) {
                        deleteSelectedDocuments(selectedItems);
                    }
                });
            }

            /**
             * Delete single document
             * @param {string} filename - Name of file to delete
             * @param {HTMLElement} rowElement - Table row element
             */
            function deleteSingleDocument(filename, rowElement) {
                const deleteBtn = rowElement.querySelector('.btn-delete-single');
                const originalHTML = deleteBtn.innerHTML;
                deleteBtn.innerHTML = '<i class="material-icons-round">hourglass_empty</i>';
                deleteBtn.disabled = true;

                performDeletionRequest([filename], function(success) {
                    if (success) {
                        rowElement.style.opacity = '0';
                        setTimeout(() => {
                            rowElement.remove();
                            showToast('Document deleted successfully', 'success');
                            checkEmptyTable();
                        }, 300);
                    } else {
                        deleteBtn.innerHTML = originalHTML;
                        deleteBtn.disabled = false;
                        showToast('Failed to delete document', 'error');
                    }
                });
            }

            /**
             * Delete multiple selected documents
             * @param {Array} selectedItems - Array of filenames to delete
             */
            function deleteSelectedDocuments(selectedItems) {
                const deleteBtn = document.getElementById('delete-selected');
                const originalHTML = deleteBtn.innerHTML;
                deleteBtn.innerHTML = '<i class="material-icons-round">hourglass_empty</i> Deleting...';
                deleteBtn.disabled = true;

                performDeletionRequest(selectedItems, function(success) {
                    if (success) {
                        selectedItems.forEach(filename => {
                            const checkbox = document.querySelector(
                                `.delete-checkbox[value="${filename}"]`);
                            if (checkbox) {
                                const row = checkbox.closest('.document-row');
                                row.style.opacity = '0';
                                setTimeout(() => {
                                    if (row.parentNode) {
                                        row.remove();
                                    }
                                }, 300);
                            }
                        });

                        setTimeout(() => {
                            showToast('Selected documents deleted successfully', 'success');
                            checkEmptyTable();
                            updateDeleteButton();
                        }, 500);
                    } else {
                        deleteBtn.innerHTML = originalHTML;
                        deleteBtn.disabled = false;
                        showToast('Failed to delete documents', 'error');
                    }
                });
            }

            /**
             * Perform AJAX deletion request
             * @param {Array} selectedItems - Items to delete
             * @param {Function} callback - Callback function
             */
            function performDeletionRequest(selectedItems, callback) {
                const student_id = document.getElementById('search_student')?.value || '{{ $student_id ?? '' }}';

                // Use jQuery AJAX for consistency with existing code
                $.ajax({
                    url: "{{ url('/studentcenter/profile/delete/attachments') }}",
                    type: "GET",
                    data: {
                        'selectedItems': selectedItems,
                        'student_id': student_id,
                    },
                    success: function(response) {
                        callback(response.success);
                    },
                    error: function() {
                        callback(false);
                    }
                });
            }

            /**
             * Check if documents table is empty and show message
             */
            function checkEmptyTable() {
                const tableBody = document.querySelector('.documents-table tbody');
                if (tableBody) {
                    const rows = tableBody.querySelectorAll('.document-row');
                    const noDocsMessage = document.querySelector('.no-documents-message');

                    if (rows.length === 0 && noDocsMessage) {
                        noDocsMessage.style.display = 'block';
                    }
                }
            }

            /**
             * Show toast notification
             * @param {string} message - Message to display
             * @param {string} type - Type of toast (success, error, etc.)
             */
            function showToast(message, type) {
                if (typeof toastr !== 'undefined') {
                    toastr[type](message);
                } else {
                    console.log(`${type.toUpperCase()}: ${message}`);
                }
            }
        });

        // jQuery Document Ready Function
        $(document).ready(function() {

            setTimeout(function() {
                $('.alert, .alert-success, .alert-danger, .alert-warning, .alert-info')
                    .slideUp(600, function() { // 600ms = smooth slide duration
                        $(this).remove();
                    });
            }, 20000);

            // Initialize DataTable with export buttons
            $('#example23').DataTable({
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });

            // Style DataTable buttons
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass(
                'btn btn-primary mr-1');

            // Initialize wizard steps styling
            $(".steps ul li:not(:first-child)").removeClass("disabled");
            $(".steps ul li:not(:first-child)").addClass("done");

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

            // CSRF token setup for AJAX requests
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // Initialize the main wizard functionality
            var form = $(".validation-wizard").show();

            $(".validation-wizard").steps({
                headerTag: "h6",
                bodyTag: "section",
                transitionEffect: "fade",
                titleTemplate: '<span class="step">#index#</span> #title#',
                labels: {
                    finish: "Submit"
                },
                onStepChanging: function(event, currentIndex, newIndex) {
                    return currentIndex > newIndex || !(3 === newIndex && Number($("#age-2").val()) <
                        18) && (
                        currentIndex < newIndex && (form.find(".body:eq(" + newIndex +
                                ") label.error")
                            .remove(), form.find(".body:eq(" + newIndex + ") .error").removeClass(
                                "error")),
                        form.validate().settings.ignore = ":disabled,:hidden", form.valid())
                },
                onFinishing: function(event, currentIndex) {
                    return form.validate().settings.ignore = ":disabled", form.valid()
                },
                onFinished: function(event, currentIndex) {
                    $("#empForm").submit();
                }
            }), $(".validation-wizard").validate({
                ignore: "input[type=hidden]",
                errorClass: "text-danger",
                successClass: "text-success",
                highlight: function(element, errorClass) {
                    $(element).removeClass(errorClass)
                },
                unhighlight: function(element, errorClass) {
                    $(element).removeClass(errorClass)
                },
                errorPlacement: function(error, element) {
                    error.insertAfter(element)
                },
                rules: {
                    email: {
                        email: !0
                    }
                }
            });

            // AJAX functionality for dynamic dropdowns
            $('.getprogrambyprojectid').on('change', function(e) {
                var project_id = $(this).val();
                $.ajax({
                    url: "{{ route('get-program-by-projectid') }}",
                    type: "POST",
                    data: {
                        project_id: project_id
                    },
                    success: function(data) {
                        $('.getsemesterclassbyprogramid').empty().append(
                            '<option value="">Select</option>');
                        $('.getclasscodebysemesterclassid').empty().append(
                            '<option value="">Select</option>');
                        $('.showclasscodes').empty().append('<option value="">Select</option>');

                        $.each(data.programs_list, function(index, programs) {
                            $('.getsemesterclassbyprogramid').append('<option value="' +
                                programs.program_id + '">' + programs
                                .program_short_name + '</option>');
                        });
                    },
                    error: function(xhr, status, error) {
                        console.error('Error loading programs:', error);
                    }
                });
            });

            // Get Semester Class By programid
            $('.getsemesterclassbyprogramid').on('change', function(e) {
                var program_id = $(this).val();
                var project_id = $('.getprogrambyprojectid').val();

                $.ajax({
                    url: "{{ route('get-semesterclass-by-programid') }}",
                    type: "POST",
                    data: {
                        project_id: project_id,
                        program_id: program_id
                    },
                    success: function(data) {
                        $('.getclasscodebysemesterclassid').empty().append(
                            '<option value="">Select</option>');
                        $('.showclasscodes').empty().append('<option value="">Select</option>');

                        $.each(data.semesters_list, function(index, semesters) {
                            $('.getclasscodebysemesterclassid').append(
                                '<option value="' + semesters.semester_id + '">' +
                                semesters.semester_name + '</option>');
                        });
                    },
                    error: function(xhr, status, error) {
                        console.error('Error loading semesters:', error);
                    }
                });
            });

            // Get Class Code By SemesterClass
            $('.getclasscodebysemesterclassid').on('change', function(e) {
                var project_id = $('.getprogrambyprojectid').val();
                var program_id = $('.getsemesterclassbyprogramid').val();
                var semester_id = $(this).val();

                $.ajax({
                    url: "{{ route('get-classcode-by-semesterclass') }}",
                    type: "POST",
                    data: {
                        project_id: project_id,
                        program_id: program_id,
                        semester_id: semester_id
                    },
                    success: function(data) {
                        $('.showclasscodes').empty().append('<option value="">Select</option>');

                        $.each(data.classcodes_list, function(index, classcodes) {
                            $('.showclasscodes').append('<option value="' + classcodes
                                .class_code_id + '">' + classcodes.class_code +
                                '</option>');
                        });
                    },
                    error: function(xhr, status, error) {
                        console.error('Error loading class codes:', error);
                    }
                });
            });

            // Checkbox functionality for bulk operations
            $("#checkedAll").change(function() {
                if (this.checked) {
                    $(".checkSingle").each(function() {
                        this.checked = true;
                    });
                } else {
                    $(".checkSingle").each(function() {
                        this.checked = false;
                    });
                }
            });

            $(".checkSingle").click(function() {
                if ($(this).is(":checked")) {
                    var isAllChecked = 0;

                    $(".checkSingle").each(function() {
                        if (!this.checked) isAllChecked = 1;
                    });

                    if (isAllChecked == 0) {
                        $("#checkedAll").prop("checked", true);
                    }
                } else {
                    $("#checkedAll").prop("checked", false);
                }
            });

            // Delete selected documents with AJAX
            $('#delete-selected').click(function() {
                var student_id = $('#search_student').val();
                var selectedItems = [];

                $('.delete-checkbox:checked').each(function() {
                    selectedItems.push($(this).val());
                });

                if (selectedItems.length > 0) {
                    $.ajax({
                        url: "{{ url('/studentcenter/profile/delete/attachments') }}",
                        type: "GET",
                        data: {
                            'selectedItems': selectedItems,
                            'student_id': student_id,
                        },
                        success: function(response) {
                            if (response.success) {
                                toastr.options = {
                                    "showDuration": "300",
                                    "hideDuration": "6000",
                                    "timeOut": "9000",
                                };
                                toastr.success('Deleted Successfully.');
                                $('.delete-checkbox:checked').closest('tr').remove();
                            }
                            if (response.error) {
                                toastr.options = {
                                    "showDuration": "300",
                                    "hideDuration": "6000",
                                    "timeOut": "9000",
                                };
                                toastr.error(
                                    'First, check the attachment, and then press the delete button.'
                                );
                            }
                        },
                        error: function(xhr, status, error) {
                            toastr.error('Error deleting documents: ' + error);
                        }
                    });
                }
            });

            // Profile data submit handler
            $(".profiledatasubmit").click(function(e) {
                e.preventDefault();
                $("#empForm").submit();
            });

            // Clear session functionality
            $("#clearSession").click(function(e) {
                e.preventDefault();

                $.ajax({
                    url: "{{ route('session-filter-clear') }}",
                    type: "POST",
                    success: function(response) {
                        if (response.success) {
                            setTimeout(function() {
                                window.location.reload();
                            }, 2000);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error clearing session:', error);
                    }
                });
            });

            let currentStep = 1;
            const totalSteps = $(".form-section").length;

            // Function to show a step
            function showStep(step) {
                $(".form-section").hide().removeClass("active");
                $("#step-" + step).fadeIn(300).addClass("active");

                // Toggle buttons
                $("#prev-btn").toggle(step > 1);
                $("#next-btn").toggle(step < totalSteps);

                // 🔥 Update the step indicator
                updateWizardSteps(step);
            }

            // === Highlight Active Step in the Wizard Header ===
            function updateWizardSteps(step) {
                $(".wizard-steps .step-item").removeClass("active done"); // Reset all

                $(".wizard-steps .step-item").each(function(index) {
                    let stepIndex = index + 1;
                    if (stepIndex < step) {
                        $(this).addClass("done"); // previous steps marked as done
                    } else if (stepIndex === step) {
                        $(this).addClass("active"); // current step active
                    }
                });
            }

            // Initialize first step
            showStep(currentStep);

            // Next button click
            $("#next-btn").click(function() {
                if (currentStep < totalSteps) {
                    currentStep++;
                    showStep(currentStep);
                }
            });

            // Previous button click
            $("#prev-btn").click(function() {
                if (currentStep > 1) {
                    currentStep--;
                    showStep(currentStep);
                }
            });
        });
    </script>
@endsection
