@extends('layout.main')
@section('title', 'Student Complete Removal')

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
            --info: #4cc9f0;
            --info-light: #56cfe1;
            --dark: #1a1a2e;
            --light: #f8f9fa;
            --success: #4cc9f0;
            --warning: #f8961e;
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
            color: var(--accent);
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
            background: linear-gradient(135deg, var(--primary) 0%, var(--info) 100%);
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
            background: linear-gradient(135deg, var(--primary) 0%, var(--info) 100%);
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
            border-left: 4px solid var(--info);
            transform: translateY(0);
        }

        .search-card:hover {
            box-shadow: var(--shadow-xl);
            transform: translateY(-3px);
        }

        .card-header-modern {
            background: linear-gradient(135deg, var(--info) 0%, var(--primary) 100%);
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
            pointer-events: none;
        }

        .form-control-modern.myinputone {
            pointer-events: inherit;
        }

        .form-control-modern:focus {
            border-color: var(--info);
            box-shadow: 0 0 0 3px rgba(76, 201, 240, 0.1);
            outline: none;
            transform: translateY(-2px);
            background: linear-gradient(white, white) padding-box,
                linear-gradient(135deg, var(--info), var(--primary)) border-box;
            border: 2px solid transparent;
        }

        .form-control-modern:hover {
            border-color: var(--info-light);
            transform: translateY(-1px);
        }

        .btn-modern {
            background: linear-gradient(135deg, var(--primary) 0%, var(--info) 100%);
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

        .btn-info-modern {
            background: linear-gradient(135deg, var(--info) 0%, var(--primary-light) 100%);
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

        .btn-info-modern::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.6s ease;
        }

        .btn-info-modern:hover::before {
            left: 100%;
        }

        .btn-info-modern:hover {
            background: linear-gradient(135deg, var(--primary-light) 0%, var(--info) 100%);
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 8px 25px rgba(76, 201, 240, 0.3);
        }

        /* Student Profile Card */
        .profile-card {
            background: white;
            border-radius: 16px;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            margin-bottom: 30px;
            transition: var(--transition);
            border-left: 4px solid var(--info);
            transform: translateY(0);
            display: none;
        }

        .profile-card:hover {
            box-shadow: var(--shadow-xl);
            transform: translateY(-3px) scale(1.01);
        }

        .profile-header {
            background: linear-gradient(135deg, var(--info) 0%, var(--primary) 100%);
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
            display: none;
        }

        .wizard-modern:hover {
            box-shadow: var(--shadow-xl);
            transform: translateY(-2px);
        }

        .wizard-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--info) 100%);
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
            background: var(--info);
            border-color: var(--info);
            color: white;
            transform: scale(1.15);
            box-shadow: 0 6px 20px rgba(76, 201, 240, 0.4);
        }

        .step-item.done .step-number {
            background: var(--primary);
            border-color: var(--primary);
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
            color: var(--info);
            font-weight: 600;
            background: rgba(76, 201, 240, 0.1);
            transform: scale(1.05);
        }

        .step-item.done .step-label {
            color: var(--primary);
            background: rgba(67, 97, 238, 0.1);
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
            background: var(--primary);
            box-shadow: 0 2px 8px rgba(67, 97, 238, 0.3);
        }

        /* Form Sections */
        .form-section {
            padding: 30px;
            animation: fadeInUp 0.6s ease-out;
            display: none;
        }

        .actions.clearfix {
            display: none !important;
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
            background: linear-gradient(90deg, var(--info), var(--primary));
            border-radius: 2px;
        }

        .section-title i {
            color: var(--info);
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
            color: var(--info);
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
            border-color: var(--info-light);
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
            background: linear-gradient(135deg, var(--info) 0%, var(--primary) 100%);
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
            background: #f0f8ff;
            transform: translateX(8px);
            box-shadow: 0 4px 12px rgba(76, 201, 240, 0.1);
        }

        /* Action Buttons */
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
            background: linear-gradient(90deg, var(--info), var(--primary), var(--secondary));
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
            background: linear-gradient(135deg, var(--info) 0%, var(--primary) 100%);
            color: white;
            padding: 15px 20px;
            border-radius: 12px;
            margin: 20px 0;
            text-align: center;
            font-weight: 500;
            animation: shake 0.5s ease-in-out;
            box-shadow: 0 4px 15px rgba(76, 201, 240, 0.3);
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
            background: linear-gradient(135deg, #f8961e 0%, #e67e22 100%);
            color: white;
            padding: 15px 20px;
            border-radius: 12px;
            margin: 20px 0;
            border: none;
            animation: pulse 0.6s ease-out;
            box-shadow: 0 4px 15px rgba(248, 150, 30, 0.3);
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

        /* Staggered Animations */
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

        /* Info Message */
        .info-message {
            background: linear-gradient(135deg, var(--info) 0%, var(--primary-light) 100%);
            color: white;
            padding: 20px;
            border-radius: 12px;
            margin: 20px 0;
            border-left: 6px solid var(--primary);
            animation: slideInFromLeft 0.6s ease-out;
        }

        .info-message i {
            font-size: 1.5rem;
            margin-right: 10px;
            vertical-align: middle;
        }

        /* Academic Table Enhancements */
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

        .year-badge {
            background: linear-gradient(135deg, var(--info) 0%, var(--primary-light) 100%);
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.8rem;
            box-shadow: 0 2px 8px rgba(76, 201, 240, 0.3);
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
            color: var(--info);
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
            color: var(--info);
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
            color: var(--info);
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
            color: #ef233c;
            border: 1px solid rgba(239, 35, 60, 0.3);
        }

        .percentage.na,
        .gpa-score.na {
            background: rgba(108, 117, 125, 0.1);
            color: var(--gray);
            border: 1px solid rgba(108, 117, 125, 0.2);
        }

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

        /* Warning Message */
        .warning-message {
            background: linear-gradient(135deg, var(--warning) 0%, #e67e22 100%);
            color: white;
            padding: 20px;
            border-radius: 12px;
            margin: 20px 0;
            border-left: 6px solid var(--warning);
            animation: pulse 2s infinite;
        }

        .warning-message i {
            font-size: 1.5rem;
            margin-right: 10px;
            vertical-align: middle;
        }
    </style>

    <div class="container-fluid py-4">
        <!-- Modern Header Section -->
        <div class="modern-header" data-aos="fade-down">
            <div class="header-content">
                <div class="page-title-section">
                    <h4>Student Complete Removal</h4>
                    <p class="page-subtitle">Permanently remove student profile and all related data</p>
                </div>
                <div class="breadcrumb-section">
                    <nav class="modern-breadcrumb">
                        <a href="{{ route('dashboard') }}" class="breadcrumb-item">
                            <i class="material-icons-round">home</i>
                            <span>Home</span>
                        </a>
                        <span class="breadcrumb-separator">/</span>
                        <span class="breadcrumb-item active">Student Complete Removal</span>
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

        <!-- Warning Message -->
        <div class="warning-message" data-aos="fade-up">
            <i class="material-icons-round">warning</i>
            <strong>Important:</strong> You cannot delete student profile if any foreign key reference is available like
            student Picture, Courses, Fee etc. You need to remove the references first then delete the student profile.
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
                        <p class="card-subtitle-modern">Find student by ID to remove profile</p>
                    </div>
                </div>
            </div>

            <div class="card-body-modern">
                <form action="{{ route('student-complete-profile-removal') }}" method="GET">
                    <div class="row align-items-end stagger-animation">
                        <div class="col-md-4">
                            <div class="form-group-modern">
                                <label class="form-label-modern">Search Student by ID</label>
                                <input type="text"
                                    class="form-control-modern inquiry_id_check keyupupperinput myinputone"
                                    id="search_student" name="search_student" placeholder="Enter Student ID"
                                    value="{{ isset($student_id) ? $student_id : '' }}" autocomplete="off" required>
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

        <!-- Main Wizard Form -->
        @if (isset($show_all_view) && $show_all_view == true)
            <div class="wizard-modern profiledata" data-aos="fade-up">
                <div class="wizard-header">
                    <div class="card-header-content">
                        <div class="card-header-icon">
                            <i class="material-icons-round">delete_forever</i>
                        </div>
                        <div>
                            <h3 class="card-title-modern">Student Profile Removal</h3>
                            <p class="card-subtitle-modern">Review student information before permanent removal</p>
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
                        {{-- <div class="step-connector"></div> --}}
                    </div>
                </div>

                <!-- Form Content -->
                <form action="{{ route('student-complete-profile-removal-store') }}" id="empForm"
                    class="validation-wizard wizard-circle" method="post" enctype="multipart/form-data">
                    @csrf
                    @if (isset($student_id))
                        <input type="hidden" name="student_id" value="{{ base64_encode($student_id) }}">
                    @endif

                    <!-- Step 1: General Information -->
                    <div class="form-section active" id="step-1">
                        <h4 class="section-title">
                            <i class="material-icons-round">person</i>
                            General Information
                        </h4>
                        <div class="row stagger-animation">
                            <div class="col-md-6">
                                <div class="form-group-modern">
                                    <label class="form-label-modern">Student Name <span
                                            class="requiredstarcolor">*</span></label>
                                    <input type="text"
                                        class="form-control-modern required check_validation_upper_inputs"
                                        id="student_name" name="student_name"
                                        value="{{ isset($data->student_name) ? $data->student_name : '' }}" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group-modern">
                                    <label class="form-label-modern">Father Name <span
                                            class="requiredstarcolor">*</span></label>
                                    <input type="text"
                                        class="form-control-modern required check_validation_upper_inputs"
                                        id="father_name" name="father_name"
                                        value="{{ isset($data->father_name) ? $data->father_name : '' }}" readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group-modern">
                                    <label class="form-label-modern">Admission Date <span
                                            class="requiredstarcolor">*</span></label>
                                    <input type="date"
                                        class="form-control-modern required check_validation_upper_inputs"
                                        id="admission_date" name="admission_date"
                                        value="{{ isset($data->admission_date) ? date('Y-m-d', strtotime($data->admission_date)) : '' }}"
                                        readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group-modern">
                                    <label class="form-label-modern">Date of Birth</label>
                                    <input type="date" class="form-control-modern check_validation_upper_inputs"
                                        id="dob" name="dob"
                                        value="{{ isset($data->dob) ? date('Y-m-d', strtotime($data->dob)) : '' }}"
                                        readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group-modern">
                                    <label class="form-label-modern">Gender <span
                                            class="requiredstarcolor">*</span></label>
                                    <select name="gender" id="gender"
                                        class="form-control-modern required check_validation_upper_inputs" disabled>
                                        <option value="">Select Gender</option>
                                        <option value="Male" @if (isset($data->gender) && $data->gender == 'Male') selected @endif>Male
                                        </option>
                                        <option value="Female" @if (isset($data->gender) && $data->gender == 'Female') selected @endif>Female
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group-modern">
                                    <label class="form-label-modern">Enrollment No</label>
                                    <input type="text" class="form-control-modern check_validation_upper_inputs"
                                        id="reg_no" name="reg_no"
                                        value="{{ isset($data->reg_no) ? $data->reg_no : '' }}" readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group-modern">
                                    <label class="form-label-modern">GR No</label>
                                    <input type="text" class="form-control-modern check_validation_upper_inputs"
                                        id="gr_no" name="gr_no"
                                        value="{{ isset($data->gr_no) ? $data->gr_no : '' }}" readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group-modern">
                                    <label class="form-label-modern">Student Passport No</label>
                                    <input type="text" class="form-control-modern check_validation_upper_inputs"
                                        id="student_passport_no" name="student_passport_no"
                                        value="{{ isset($data->student_passport_no) ? $data->student_passport_no : '' }}"
                                        readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group-modern">
                                    <label class="form-label-modern">Office Phone No</label>
                                    <input type="text" class="form-control-modern check_validation_upper_inputs"
                                        id="office_phone_no" name="office_phone_no"
                                        value="{{ isset($data->office_phone_no) ? $data->office_phone_no : '' }}"
                                        readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group-modern">
                                    <label class="form-label-modern">House Phone No</label>
                                    <input type="text" class="form-control-modern check_validation_upper_inputs"
                                        id="house_phone_no" name="house_phone_no"
                                        value="{{ isset($data->house_phone_no) ? $data->house_phone_no : '' }}" readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group-modern">
                                    <label class="form-label-modern">Fax No</label>
                                    <input type="text" class="form-control-modern check_validation_upper_inputs"
                                        id="fax_no" name="fax_no"
                                        value="{{ isset($data->fax_no) ? $data->fax_no : '' }}" readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group-modern">
                                    <label class="form-label-modern">Student Cell No <span
                                            class="requiredstarcolor">*</span></label>
                                    <input type="text"
                                        class="form-control-modern required check_validation_upper_inputs"
                                        id="student_cell_no" name="student_cell_no"
                                        value="{{ isset($data->student_cell_no) ? $data->student_cell_no : '' }}"
                                        readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group-modern">
                                    <label class="form-label-modern">Student NIC</label>
                                    <input type="text" class="form-control-modern check_validation_upper_inputs"
                                        id="student_nic" name="student_nic"
                                        value="{{ isset($data->student_nic) ? $data->student_nic : '' }}" readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group-modern">
                                    <label class="form-label-modern">Student Email</label>
                                    <input type="text" class="form-control-modern check_validation_upper_inputs"
                                        id="student_email" name="student_email"
                                        value="{{ isset($data->student_email) ? $data->student_email : '' }}" readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group-modern">
                                    <label class="form-label-modern">Father Cell No</label>
                                    <input type="text" class="form-control-modern check_validation_upper_inputs"
                                        id="father_cell_no" name="father_cell_no"
                                        value="{{ isset($data->father_cell_no) ? $data->father_cell_no : '' }}" readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group-modern">
                                    <label class="form-label-modern">Father NIC</label>
                                    <input type="text" class="form-control-modern check_validation_upper_inputs"
                                        id="father_nic" name="father_nic"
                                        value="{{ isset($data->father_nic) ? $data->father_nic : '' }}" readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group-modern">
                                    <label class="form-label-modern">Father Email</label>
                                    <input type="text" class="form-control-modern check_validation_upper_inputs"
                                        id="father_email" name="father_email"
                                        value="{{ isset($data->father_email) ? $data->father_email : '' }}" readonly>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group-modern">
                                    <label class="form-label-modern">Permanent Address <span
                                            class="requiredstarcolor">*</span></label>
                                    <input type="text"
                                        class="form-control-modern check_validation_upper_inputs required"
                                        id="permanent_address" name="permanent_address"
                                        value="{{ isset($data->permanent_address) ? $data->permanent_address : '' }}"
                                        readonly>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group-modern">
                                    <label class="form-label-modern">Current Address</label>
                                    <input type="text" class="form-control-modern check_validation_upper_inputs"
                                        id="current_address" name="current_address"
                                        value="{{ isset($data->current_address) ? $data->current_address : '' }}"
                                        readonly>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group-modern">
                                    <label class="form-label-modern">Reference</label>
                                    <input type="text" class="form-control-modern check_validation_upper_inputs"
                                        id="reference" name="reference"
                                        value="{{ isset($data->reference) ? $data->reference : '' }}" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group-modern">
                                    <label class="form-label-modern">Entry by</label>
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
                        </div>
                    </div>

                    <!-- Step 2: Other Information -->
                    <div class="form-section" id="step-2">
                        <h4 class="section-title">
                            <i class="material-icons-round">more_horiz</i>
                            Other Information
                        </h4>
                        <div class="row stagger-animation">
                            <div class="col-md-4">
                                <div class="form-group-modern">
                                    <label class="form-label-modern">Religion<span
                                            class="requiredstarcolor">*</span></label>
                                    <select name="religion" id="religion" class="form-control-modern" disabled>
                                        <option value="Muslim" @if (isset($data->religion) && $data->religion == 'Muslim') selected @endif>Muslim
                                        </option>
                                        <option value="Christian" @if (isset($data->religion) && $data->religion == 'Christian') selected @endif>
                                            Christian</option>
                                        <option value="Hindu" @if (isset($data->religion) && $data->religion == 'Hindu') selected @endif>Hindu
                                        </option>
                                        <option value="Non Muslim" @if (isset($data->religion) && $data->religion == 'Non Muslim') selected @endif>Non
                                            Muslim</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group-modern">
                                    <label class="form-label-modern">Disability</label>
                                    <select id="disability" name="disability" class="form-control-modern" disabled>
                                        <option value="No" @if (isset($data->disability) && $data->disability == 'No') selected @endif>No
                                        </option>
                                        <option value="Yes" @if (isset($data->disability) && $data->disability == 'Yes') selected @endif>Yes
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group-modern">
                                    <label class="form-label-modern">Blood Group</label>
                                    <select name="blood_group_id" id="blood_group_id" class="form-control-modern"
                                        disabled>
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
                            <div class="col-md-4">
                                <div class="form-group-modern">
                                    <label class="form-label-modern">Marital Status</label>
                                    <select class="form-control-modern" id="marital_status" name="marital_status"
                                        disabled>
                                        <option value="Single" @if (isset($data->marital_status) && $data->marital_status == 'Single') selected @endif>Single
                                        </option>
                                        <option value="Married" @if (isset($data->marital_status) && $data->marital_status == 'Married') selected @endif>Married
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group-modern">
                                    <label class="form-label-modern">Domicile</label>
                                    <select class="form-control-modern" id="domicile_id" name="domicile_id" disabled>
                                        <option value="">Select Domicile</option>
                                        <!-- Domicile options will be populated dynamically -->
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group-modern">
                                    <label class="form-label-modern">Zone/City</label>
                                    <select class="form-control-modern" id="zone_city_id" name="zone_city_id" disabled>
                                        <option value="">Select Zone/City</option>
                                        <!-- Zone/City options will be populated dynamically -->
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group-modern">
                                    <label class="form-label-modern">Nationality</label>
                                    @php
                                        $country_list = DB::table('nationality')->get();
$country_list = fetchLowercaseResults($country_list);

                                    @endphp
                                    <select class="form-control-modern" id="nationality" name="nationality" disabled>
                                        <option value="">Select</option>
                                        @foreach ($country_list as $item)
                                            <option value="{{ $item->nationality }}"
                                                @if (isset($data->nationality) && $data->nationality == $item->nationality) selected @endif>
                                                {{ $item->nationality }}</option>
                                        @endforeach
                                        @if (isset($data->nationality) && $data->nationality == 'Pakistan')
                                            <option value="Pakistan" selected>Pakistan</option>
                                        @endif
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group-modern">
                                    <label class="form-label-modern">Specialization</label>
                                    <select class="form-control-modern" id="specialization_id" name="specialization_id"
                                        disabled>
                                        <option value="">Select</option>
                                        <option value="5" @if (isset($data->specialization_id) && $data->specialization_id == '5') selected @endif>Power
                                            Systems</option>
                                        <option value="4" @if (isset($data->specialization_id) && $data->specialization_id == '4') selected @endif>Software
                                            Engineering</option>
                                        <option value="1" @if (isset($data->specialization_id) && $data->specialization_id == '1') selected @endif>
                                            Marketing</option>
                                        <option value="2" @if (isset($data->specialization_id) && $data->specialization_id == '2') selected @endif>Finance
                                        </option>
                                        <option value="3" @if (isset($data->specialization_id) && $data->specialization_id == '3') selected @endif>HRM
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group-modern">
                                    <label class="form-label-modern">Section</label>
                                    <select class="form-control-modern" id="section" name="section" disabled>
                                        <option value="">Select</option>
                                        <option value="A" @if (isset($data->section) && $data->section == 'A') selected @endif>A
                                        </option>
                                        <option value="B" @if (isset($data->section) && $data->section == 'B') selected @endif>B
                                        </option>
                                        <option value="C" @if (isset($data->section) && $data->section == 'C') selected @endif>C
                                        </option>
                                        <option value="D" @if (isset($data->section) && $data->section == 'D') selected @endif>D
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group-modern">
                                    <label class="form-label-modern">Roll No / Seat No</label>
                                    <input type="text" name="roll_no" id="roll_no" class="form-control-modern"
                                        value="{{ isset($data->roll_no) ? $data->roll_no : '' }}" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group-modern">
                                    <label class="form-label-modern">Father Occupation</label>
                                    <input type="text" name="father_occupation" id="father_occupation"
                                        value="{{ isset($data->father_occupation) ? $data->father_occupation : '' }}"
                                        class="form-control-modern" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group-modern">
                                    <label class="form-label-modern">Father Work Place</label>
                                    <input type="text" name="father_workplace" id="father_workplace"
                                        value="{{ isset($data->father_workplace) ? $data->father_workplace : '' }}"
                                        class="form-control-modern" readonly>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Step 3: Guardian Information -->
                    <div class="form-section" id="step-3">
                        <h4 class="section-title">
                            <i class="material-icons-round">family_restroom</i>
                            Guardian Information
                        </h4>
                        <div class="row stagger-animation">
                            <div class="col-md-4">
                                <div class="form-group-modern">
                                    <label class="form-label-modern">Guardian Name</label>
                                    <input type="text" name="guardian_name" id="guardian_name"
                                        value="{{ isset($data->guardian_name) ? $data->guardian_name : '' }}"
                                        class="form-control-modern" readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group-modern">
                                    <label class="form-label-modern">Relation With Guardian</label>
                                    <input type="text" name="relation_with_guardian" id="relation_with_guardian"
                                        value="{{ isset($data->relation_with_guardian) ? $data->relation_with_guardian : '' }}"
                                        class="form-control-modern" readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group-modern">
                                    <label class="form-label-modern">Filer / Non Filer</label>
                                    <select id="filer_non_filer" name="filer_non_filer" class="form-control-modern"
                                        disabled>
                                        <option value="ATL" @if (isset($data->filer_non_filer) && $data->filer_non_filer == 'ATL') selected @endif>ATL
                                        </option>
                                        <option value="Non ATL" @if (isset($data->filer_non_filer) && $data->filer_non_filer == 'Non ATL') selected @endif>Non ATL
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group-modern">
                                    <label class="form-label-modern">Guardian Cell No</label>
                                    <input type="text" class="form-control-modern" id="guardian_cell_no"
                                        value="{{ isset($data->guardian_cell_no) ? $data->guardian_cell_no : '' }}"
                                        name="guardian_cell_no" readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group-modern">
                                    <label class="form-label-modern">Guardian Email</label>
                                    <input type="text" class="form-control-modern" id="guardian_email"
                                        value="{{ isset($data->guardian_email) ? $data->guardian_email : '' }}"
                                        name="guardian_email" readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group-modern">
                                    <label class="form-label-modern">Guardian NIC</label>
                                    <input type="text" class="form-control-modern" id="guardian_nic"
                                        value="{{ isset($data->guardian_nic) ? $data->guardian_nic : '' }}"
                                        name="guardian_nic" readonly>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Step 4: Admission Status -->
                    <div class="form-section" id="step-4">
                        <h4 class="section-title">
                            <i class="material-icons-round">school</i>
                            Admission Status
                        </h4>
                        <div class="row stagger-animation">
                            <div class="col-md-4">
                                <div class="form-group-modern">
                                    <label class="form-label-modern">Admission Type</label>
                                    <select class="form-control-modern" id="admission_type" name="admission_type"
                                        disabled>
                                        <option value="Merit" @if (isset($data->admission_type) && $data->admission_type == 'Merit') selected @endif>Merit
                                        </option>
                                        <option value="Self Finance" @if (isset($data->admission_type) && $data->admission_type == 'Self Finance') selected @endif>
                                            Self Finance</option>
                                        <option value="Sponsor" @if (isset($data->admission_type) && $data->admission_type == 'Sponsor') selected @endif>Sponsor
                                        </option>
                                        <option value="Donation" @if (isset($data->admission_type) && $data->admission_type == 'Donation') selected @endif>
                                            Donation</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group-modern">
                                    <label class="form-label-modern">Admission Status</label>
                                    <select class="form-control-modern" id="admission_status" name="admission_status"
                                        disabled>
                                        <option value="Confirmed" @if (isset($data->admission_status) && $data->admission_status == 'Confirmed') selected @endif>
                                            Confirmed</option>
                                        <option value="Provisional" @if (isset($data->admission_status) && $data->admission_status == 'Provisional') selected @endif>
                                            Provisional</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group-modern">
                                    <label class="form-label-modern">Academic Status</label>
                                    <select class="form-control-modern" id="academic_status" name="academic_status"
                                        disabled>
                                        <option value="Regular" @if (isset($data->academic_status) && $data->academic_status == 'Regular') selected @endif>Regular
                                        </option>
                                        <option value="Repeater" @if (isset($data->academic_status) && $data->academic_status == 'Repeater') selected @endif>
                                            Repeater</option>
                                        <option value="Hold" @if (isset($data->academic_status) && $data->academic_status == 'Hold') selected @endif>Hold
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group-modern">
                                    <label class="form-label-modern">Country Status</label>
                                    <select class="form-control-modern" id="country_status" name="country_status"
                                        disabled>
                                        <option value="Pakistan" @if (isset($data->country_status) && $data->country_status == 'Pakistan') selected @endif>
                                            Pakistan</option>
                                        <option value="Foreign" @if (isset($data->country_status) && $data->country_status == 'Foreign') selected @endif>Foreign
                                        </option>
                                        <option value="Saudi" @if (isset($data->country_status) && $data->country_status == 'Saudi') selected @endif>Saudi
                                        </option>
                                        <option value="Saudi-SF" @if (isset($data->country_status) && $data->country_status == 'Saudi-SF') selected @endif>
                                            Saudi-SF</option>
                                        <option value="Afghan" @if (isset($data->country_status) && $data->country_status == 'Afghan') selected @endif>Afghan
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group-modern">
                                    <label class="form-label-modern">Ledger Currency</label>
                                    <select class="form-control-modern" id="ledger_currency" name="ledger_currency"
                                        disabled>
                                        <option value="Rs" @if (isset($data->ledger_currency) && $data->ledger_currency == 'Rs') selected @endif>Rs
                                        </option>
                                        <option value="$" @if (isset($data->ledger_currency) && $data->ledger_currency == "$") selected @endif>$
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group-modern">
                                    <label class="form-label-modern">Entry Test Percentage</label>
                                    <input type="text" class="form-control-modern" id="entry_test_per"
                                        value="{{ isset($data->entry_test_per) ? $data->entry_test_per : '' }}"
                                        name="entry_test_per" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group-modern">
                                    <label class="form-label-modern">Entry Test Date</label>
                                    <input type="date" class="form-control-modern" id="entry_test_date"
                                        value="{{ isset($data->entry_test_date) ? date('Y-m-d', strtotime($data->entry_test_date)) : '' }}"
                                        name="entry_test_date" readonly>
                                </div>
                            </div>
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
                                <div class="table-responsive-modern">
                                    <table class="table-modern">
                                        <thead>
                                            <tr>
                                                <th>Sno</th>
                                                <th>Qualification</th>
                                                <th>Specialization</th>
                                                <th>Institute</th>
                                                <th>Board/University</th>
                                                <th>Exam Rollno</th>
                                                <th>Passing Year</th>
                                                <th>Annual Supply</th>
                                                <th>Obtained Marks</th>
                                                <th>Total Marks</th>
                                                <th>%age</th>
                                                <th>GPA</th>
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
$student_academic_details_list = fetchLowercaseResults($student_academic_details_list);

                                                } else {
                                                    $student_academic_details_list = [];
                                                }
                                            @endphp

                                            @forelse ($student_academic_details_list as $key=>$item)
                                                <tr class="academic-row">
                                                    <td>{{ $item->sno }}</td>
                                                    <td>
                                                        @php
                                                            if (isset($item->eligibility_id)) {
                                                                $get_eligibility_data = DB::table(
                                                                    'eligibility_crieteria',
                                                                )
                                                                    ->where('eligibility_id', $item->eligibility_id)
                                                                    ->first();
$get_eligibility_data = fetchLowercaseResults($get_eligibility_data);

                                                                $eligibility = $get_eligibility_data->eligibility;
                                                            } else {
                                                                $eligibility = '';
                                                            }
                                                        @endphp
                                                        <strong>{{ $eligibility }}</strong>
                                                    </td>
                                                    <td>{{ $item->specialization }}</td>
                                                    <td>{{ $item->institute }}</td>
                                                    <td>{{ $item->board }}</td>
                                                    <td><code>{{ $item->exam_rollno }}</code></td>
                                                    <td align="center">
                                                        <span class="year-badge">{{ $item->passing_year }}</span>
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="supply-status {{ strtolower($item->annual_supply) }}">
                                                            {{ $item->annual_supply }}
                                                        </span>
                                                    </td>
                                                    <td align="right">
                                                        <span class="marks-obtained">{{ $item->obtained_marks }}</span>
                                                    </td>
                                                    <td align="right">
                                                        <span class="marks-total">{{ $item->total_marks }}</span>
                                                    </td>
                                                    <td align="right">
                                                        @php
                                                            $std_per =
                                                                $item->obtained_marks != 0 && $item->total_marks != 0
                                                                    ? ($item->obtained_marks / $item->total_marks) * 100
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
                                                    </td>
                                                    <td align="right">
                                                        @if ($item->gpa)
                                                            <span
                                                                class="gpa-score {{ $item->gpa >= 3.0 ? 'high' : ($item->gpa >= 2.0 ? 'medium' : 'low') }}">
                                                                {{ $item->gpa }}
                                                            </span>
                                                        @else
                                                            <span class="gpa-score na">-</span>
                                                        @endif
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
                        </div>
                    </div>

                    {{-- <!-- Step 6: Student Scanned Documents -->
                    <div class="form-section" id="step-6">
                        <h4 class="section-title">
                            <i class="material-icons-round">attachment</i>
                            Student Scanned Documents
                        </h4>
                        <div class="row stagger-animation">
                            <div class="col-md-12">
                                <div class="form-group-modern">
                                    <div class="upload-section-modern">
                                        <div class="upload-info">
                                            <i class="material-icons-round"
                                                style="color: var(--primary); margin-right: 8px;">info</i>
                                            <span style="font-size: 14px; color: var(--gray);">
                                                <strong>Attachment Instructions:</strong>
                                            </span>
                                        </div>
                                        <ul class="upload-instructions">
                                            <li>Allowed only files with extension (jpg, pdf, jpeg)</li>
                                            <li>You can select files from different folders</li>
                                        </ul>
                                        <div class="file-upload-modern">
                                            <input type="file" name="student_documents[]" id="student_documents"
                                                multiple accept="image/*, application/pdf" class="file-input-modern"
                                                disabled>
                                            <label for="student_documents" class="file-label-modern">
                                                <i class="material-icons-round">cloud_upload</i>
                                                <span>Choose Documents</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Existing Documents Display -->
                            <div class="col-md-12">
                                <div class="form-group-modern">
                                    <label class="form-label-modern">Existing Documents</label>
                                    @if (isset($data->attachments))
                                        @php
                                            $attachments = json_decode($data->attachments);
                                        @endphp
                                        <div class="attachments-container view-mode">
                                            <div class="attachments-header">
                                                <h5 style="margin: 0 0 15px 0; color: var(--dark); font-size: 1rem;">
                                                    <i class="material-icons-round"
                                                        style="vertical-align: middle; color: var(--primary);">attachment</i>
                                                    Student Documents ({{ count($attachments) }})
                                                </h5>
                                            </div>
                                            <div class="attachments-grid">
                                                @foreach ($attachments as $index => $item)
                                                    @php
                                                        $extension = explode('.', $item);
                                                        $isPdf = strcmp($extension[1], 'pdf') !== 0 ? false : true;
                                                    @endphp
                                                    <div class="attachment-card view-only">
                                                        <div class="attachment-preview">
                                                            <a href="{{ url('/') . '/public/students/university/' . $student_id . '/' . $item }}"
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
                                            <p style="color: var(--gray); margin: 10px 0 0 0;">No documents found</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div> --}}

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
                        <button type="submit" class="btn-modern deletebtnsubmit">
                            <i class="material-icons-round">delete_forever</i>
                            Delete Student
                        </button>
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
    <script src="https://unkg.com/aos@2.3.1/dist/aos.js"></script>

    <!-- Show/Hide Profile Data Based on View Conditions -->
    @if (isset($show_all_view) && $show_all_view == true)
        <script>
            $(document).ready(function() {
                $('.profile-card').show();
                $('.wizard-modern').show();
            });
        </script>
    @endif

    <!-- Auto-click Academic Detail Tab if Requested -->
    @if (isset($_GET['academic_detail_tab']))
        <script>
            $(document).ready(function() {
                setTimeout(function() {
                    showStep(5); // Show academic detail step
                }, 500);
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
            const totalSteps = 5;

            /**
             * Show specific step in the wizard
             * @param {number} step - Step number to show (1-5)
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

            // Enhanced search functionality with visual feedback
            const searchBtn = document.querySelector('button[type="submit"]');
            if (searchBtn) {
                searchBtn.addEventListener('click', function() {
                    const searchValue = document.getElementById('search_student').value;
                    if (searchValue.length > 0) {
                        this.classList.add('animate-pulse');
                        setTimeout(() => {
                            this.classList.remove('animate-pulse');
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

            // Delete button confirmation
            const deleteBtn = document.querySelector('.deletebtnsubmit');
            if (deleteBtn) {
                deleteBtn.addEventListener('click', function(e) {
                    e.preventDefault();

                    Swal.fire({
                        title: 'Are you sure?',
                        text: "You are about to permanently delete this student profile. This action cannot be undone!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#ef233c',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Yes, delete it!',
                        cancelButtonText: 'Cancel',
                        background: 'white',
                        backdrop: 'rgba(0,0,0,0.4)'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            document.getElementById('empForm').submit();
                        }
                    });
                });
            }

            // Auto-hide alerts
            setTimeout(function() {
                const alerts = document.querySelectorAll('.alert-success, .alert-danger');
                alerts.forEach(alert => {
                    alert.style.opacity = '0';
                    alert.style.transition = 'opacity 0.6s ease';
                    setTimeout(() => {
                        if (alert.parentNode) {
                            alert.remove();
                        }
                    }, 600);
                });
            }, 5000);
        });

        // jQuery Document Ready Function
        $(document).ready(function() {
            // Initialize wizard steps
            $(".steps ul li:not(:first-child)").removeClass("disabled");
            $(".steps ul li:not(:first-child)").addClass("done");

            // Initialize input masks
            $(".international-inputmask").inputmask("+9(999)999-9999");

            // Initialize dropify file inputs
            $('.dropify').dropify();

            // Form validation and wizard initialization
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

            setTimeout(function() {
                $('.alert, .alert-success, .alert-danger, .alert-warning, .alert-info')
                    .slideUp(600, function() { // 600ms = smooth slide duration
                        $(this).remove();
                    });
            }, 20000);

            // Auto-hide success alerts
            $(".alert-success").delay(2000).slideUp(300);
        });
    </script>
@endsection
