@extends('layout.main')
@section('title', 'Student Hostel Management')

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

        /* Hostel Management Card */
        .hostel-management-card {
            background: white;
            border-radius: 16px;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            margin-bottom: 30px;
            transition: var(--transition);
            border-left: 4px solid var(--secondary);
            transform: translateY(0);
        }

        .hostel-management-card:hover {
            box-shadow: var(--shadow-xl);
            transform: translateY(-3px);
        }

        .hostel-header {
            /* background: linear-gradient(135deg, var(--warning) 0%, #e67e22 100%); */
            background: linear-gradient(135deg, var(--secondary) 0%, var(--primary) 100%);
            color: white;
            padding: 25px;
            position: relative;
            overflow: hidden;
        }

        .hostel-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.6s ease;
        }

        .hostel-management-card:hover .hostel-header::before {
            left: 100%;
        }

        .hostel-content {
            padding: 30px;
        }

        /* Tabs Modern Styling */
        .tabs-modern {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            margin-bottom: 25px;
        }

        .tab-header-modern {
            display: flex;
            background: #f8f9fa;
            border-bottom: 1px solid #e9ecef;
            overflow-x: auto;
        }

        .tab-button-modern {
            background: transparent;
            border: none;
            padding: 15px 25px;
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

        .tab-button-modern:hover {
            color: var(--primary);
            background: rgba(67, 97, 238, 0.05);
        }

        .tab-button-modern.active {
            color: var(--primary);
            background: white;
            font-weight: 600;
        }

        .tab-button-modern.active::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
            border-radius: 3px 3px 0 0;
        }

        .tab-content-modern {
            display: none;
            padding: 25px;
            animation: fadeInUp 0.5s ease-out;
        }

        .tab-content-modern.active {
            display: block;
        }

        /* Form Sections */
        .form-section-modern {
            margin-bottom: 25px;
        }

        .section-title-modern {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f0f2ff;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-title-modern i {
            color: var(--primary);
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

        /* Modern Modal Styling */
        .modal-modern .modal-content {
            border: none;
            border-radius: 20px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
            overflow: hidden;
            transform: translateY(50px);
            opacity: 0;
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .modal-modern.show .modal-content {
            transform: translateY(0);
            opacity: 1;
        }

        .modal-modern .modal-header {
            min-height: 110px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            border: none;
            padding: 25px 30px;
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
            transition: left 0.8s ease;
        }

        .modal-modern:hover .modal-header::before {
            left: 100%;
        }

        .modal-header-content {
            display: flex;
            align-items: center;
            gap: 15px;
            position: relative;
            z-index: 2;
        }

        .modal-header-icon {
            width: 50px;
            height: 50px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .modal-modern:hover .modal-header-icon {
            transform: rotate(10deg) scale(1.1);
            background: rgba(255, 255, 255, 0.3);
        }

        .modal-header-icon i {
            font-size: 24px;
            color: white;
        }

        .modal-title {
            font-size: 1.4rem;
            font-weight: 600;
            margin: 0;
            color: white;
        }

        .modal-subtitle {
            font-size: 0.9rem;
            opacity: 0.9;
            margin: 4px 0 0 0;
            color: rgba(255, 255, 255, 0.8);
        }

        .modal-modern .close {
            color: white;
            opacity: 0.8;
            transition: all 0.3s ease;
            position: relative;
            z-index: 2;
            padding: 0;
            margin: 0;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.1);
        }

        .modal-modern .close:hover {
            opacity: 1;
            background: rgba(255, 255, 255, 0.2);
            transform: scale(1.1);
        }

        .close-icon {
            font-size: 1.5rem;
            font-weight: 300;
            line-height: 1;
        }

        .modal-modern .modal-body {
            padding: 30px;
            background: #f8f9ff;
        }

        .modal-form {
            animation: fadeInUp 0.6s ease-out 0.2s both;
        }

        .form-section {
            background: white;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            border: 1px solid #f0f2ff;
            transition: all 0.3s ease;
        }

        .form-section:hover {
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            transform: translateY(-2px);
        }

        .section-title-sm {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f2ff;
        }

        .section-title-sm i {
            color: var(--primary);
            font-size: 1.2rem;
        }

        .form-grid.compact {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }

        .form-group-modern.full-width {
            grid-column: 1 / -1;
        }

        .form-control-modern-sm {
            border: 2px solid #e9ecef;
            border-radius: 6px;
            padding: 8px 12px;
            font-size: 0.85rem;
            transition: all 0.3s ease;
            width: 100%;
        }

        .form-control-modern-sm:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
            transform: translateY(-1px);
        }

        .table-section {
            background: white;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            border: 1px solid #f0f2ff;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .table-actions {
            display: flex;
            gap: 10px;
        }

        .btn-sm {
            padding: 8px 16px;
            font-size: 0.8rem;
        }

        .table-modern {
            margin-bottom: 0;
        }

        .table-row-animate {
            transition: all 0.3s ease;
        }

        .table-row-animate:hover {
            transform: translateX(5px);
            background: #f8f9ff !important;
        }

        .no-data {
            color: var(--gray);
            padding: 40px 20px !important;
        }

        .no-data i {
            font-size: 48px;
            margin-bottom: 10px;
            opacity: 0.5;
        }

        .table-footer {
            background: rgba(76, 201, 240, 0.1) !important;
            font-weight: 600;
        }

        .modal-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 25px;
            border-top: 1px solid #e9ecef;
            margin-top: 25px;
        }

        .action-group-left,
        .action-group-right {
            display: flex;
            gap: 12px;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .modal-modern .modal-dialog {
                margin: 20px;
            }

            .modal-header-content {
                flex-direction: column;
                text-align: center;
                gap: 10px;
            }

            .form-grid.compact {
                grid-template-columns: 1fr;
            }

            .section-header {
                flex-direction: column;
                gap: 15px;
                align-items: stretch;
            }

            .modal-actions {
                flex-direction: column;
                gap: 15px;
            }

            .action-group-left,
            .action-group-right {
                width: 100%;
                justify-content: center;
            }
        }

        /* Animation Keyframes */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Checkbox Styling */
        input[type="checkbox"] {
            width: 18px;
            height: 18px;
            cursor: pointer;
            border-radius: 4px;
            border: 2px solid #ddd;
            transition: all 0.3s ease;
        }

        input[type="checkbox"]:checked {
            background-color: var(--primary);
            border-color: var(--primary);
        }

        /* Custom Scrollbar for Modal */
        .modal-body::-webkit-scrollbar {
            width: 6px;
        }

        .modal-body::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 3px;
        }

        .modal-body::-webkit-scrollbar-thumb {
            background: var(--primary-light);
            border-radius: 3px;
        }

        .modal-body::-webkit-scrollbar-thumb:hover {
            background: var(--primary);
        }


        /* Action Buttons */
        .action-buttons {
            display: flex;
            justify-content: flex-end;
            gap: 15px;
            padding: 20px 0;
        }

        .btn-outline-modern {
            background: transparent;
            border: 2px solid var(--gray);
            color: var(--gray);
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            display: inline-flex;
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

        /* Alert Messages */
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

        /* No Record Error Message */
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

        /* Responsive Design */
        @media (max-width: 768px) {
            .form-grid {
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

            .tab-header-modern {
                flex-direction: column;
            }

            .tab-button-modern {
                justify-content: center;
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

            .hostel-content {
                padding: 20px;
            }

            .tab-content-modern {
                padding: 15px;
            }
        }

        /* Hide elements initially */
        .t-Body-title {
            display: none;
        }

        .profiledata {
            display: none;
        }
    </style>

    <style>
        /* Modern Modal Styling */
        .modal-modern {
            background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(8px);
            animation: modalFadeIn 0.3s ease-out;
        }

        .modal-modern-dialog {
            max-width: 95%;
            margin: 2rem auto;
        }

        .modal-content-modern {
            background: white;
            border-radius: 16px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15), 0 10px 10px rgba(0, 0, 0, 0.05);
            border: none;
            overflow: hidden;
            transform: translateY(-20px);
            opacity: 0;
            animation: modalSlideIn 0.4s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
        }

        .modal-header-modern {
            background: linear-gradient(135deg, #4361ee 0%, #3f37c9 100%);
            color: white;
            padding: 20px 25px;
            border-bottom: none;
            position: relative;
            overflow: hidden;
        }

        .modal-header-modern::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.6s ease;
        }

        .modal-content-modern:hover .modal-header-modern::before {
            left: 100%;
        }

        /* Add this CSS */
        #ajax-loader {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(255, 255, 255, 0.7);
            z-index: 1050;
            justify-content: center;
            align-items: center;
        }

        #ajax-loader i {
            font-size: 2rem;
            color: #007bff;
        }

        .modal-title-modern {
            font-size: 1.3rem;
            font-weight: 600;
            margin: 0;
            color: white;
        }

        .close-modal-btn {
            background: none;
            border: none;
            color: white;
            font-size: 1.5rem;
            opacity: 0.8;
            transition: all 0.3s ease;
            padding: 0;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
        }

        .close-modal-btn:hover {
            opacity: 1;
            background: rgba(255, 255, 255, 0.2);
            transform: rotate(90deg);
        }

        .modal-body-modern {
            padding: 25px;
            max-height: 70vh;
            overflow-y: auto;
            background: #f8f9fa;
        }

        /* Modal Table Styling */
        .modal-table-modern {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1), 0 1px 3px rgba(0, 0, 0, 0.08);
            margin-bottom: 20px;
        }

        .modal-table-modern th {
            background: linear-gradient(135deg, #4361ee 0%, #4895ef 100%);
            color: white;
            padding: 15px 12px;
            font-weight: 600;
            text-align: left;
            font-size: 0.9rem;
            position: relative;
            overflow: hidden;
        }

        .modal-table-modern th::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.6s ease;
        }

        .modal-table-modern:hover th::before {
            left: 100%;
        }

        .modal-table-modern td {
            padding: 12px;
            border-bottom: 1px solid #f0f2ff;
            font-size: 0.85rem;
            transition: all 0.3s ease;
        }

        .modal-table-modern tbody tr {
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .modal-table-modern tbody tr:hover {
            background: #f8f9ff;
            transform: translateX(5px);
            box-shadow: 0 4px 12px rgba(67, 97, 238, 0.1);
        }

        /* Modal Form Controls */
        .modal-input-modern {
            border: 2px solid #e9ecef;
            border-radius: 8px;
            padding: 10px 12px;
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            font-size: 0.9rem;
            width: 100%;
            background: white;
        }

        .modal-input-modern:focus {
            border-color: #4361ee;
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
            outline: none;
            transform: translateY(-2px);
            background: linear-gradient(white, white) padding-box,
                linear-gradient(135deg, #4361ee, #f72585) border-box;
            border: 2px solid transparent;
        }

        .modal-input-modern:hover {
            border-color: #4895ef;
            transform: translateY(-1px);
        }

        .modal-select-modern {
            border: 2px solid #e9ecef;
            border-radius: 8px;
            padding: 10px 12px;
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            font-size: 0.9rem;
            width: 100%;
            background: white;
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%236c757d' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 12px center;
            background-size: 16px;
        }

        .modal-select-modern:focus {
            border-color: #4361ee;
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
            outline: none;
            transform: translateY(-2px);
        }

        .modal-checkbox {
            width: 18px;
            height: 18px;
            cursor: pointer;
            transition: all 0.3s ease;
            border-radius: 4px;
            accent-color: #4361ee;
        }

        .modal-checkbox:checked {
            transform: scale(1.1);
        }

        /* Modal Buttons */
        .modal-btn-primary {
            background: linear-gradient(135deg, #4361ee 0%, #4895ef 100%);
            border: none;
            color: white;
            padding: 12px 24px;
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

        .modal-btn-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.6s ease;
        }

        .modal-btn-primary:hover::before {
            left: 100%;
        }

        .modal-btn-primary:hover {
            background: linear-gradient(135deg, #3f37c9 0%, #4361ee 100%);
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 8px 25px rgba(67, 97, 238, 0.3);
        }

        .modal-btn-secondary {
            background: transparent;
            border: 2px solid #6c757d;
            color: #6c757d;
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
        }

        .modal-btn-secondary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(108, 117, 125, 0.2), transparent);
            transition: left 0.6s ease;
        }

        .modal-btn-secondary:hover::before {
            left: 100%;
        }

        .modal-btn-secondary:hover {
            background: #6c757d;
            color: white;
            transform: translateY(-2px) scale(1.05);
            box-shadow: 0 4px 15px rgba(108, 117, 125, 0.3);
            border-color: #6c757d;
        }

        .modal-btn-danger {
            background: transparent;
            border: 2px solid #ef233c;
            color: #ef233c;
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
        }

        .modal-btn-danger::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(239, 35, 60, 0.2), transparent);
            transition: left 0.6s ease;
        }

        .modal-btn-danger:hover::before {
            left: 100%;
        }

        .modal-btn-danger:hover {
            background: #ef233c;
            color: white;
            transform: translateY(-2px) scale(1.05);
            box-shadow: 0 4px 15px rgba(239, 35, 60, 0.3);
            border-color: #ef233c;
        }

        /* Animations */
        @keyframes modalFadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @keyframes modalSlideIn {
            from {
                transform: translateY(-20px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .modal-modern-dialog {
                max-width: 95%;
                margin: 1rem auto;
            }

            .modal-body-modern {
                padding: 15px;
            }

            .modal-table-modern {
                font-size: 0.8rem;
            }

            .modal-table-modern th,
            .modal-table-modern td {
                padding: 8px 6px;
            }

            .modal-btn-primary,
            .modal-btn-secondary,
            .modal-btn-danger {
                padding: 8px 16px;
                font-size: 0.9rem;
            }
        }

        @media (max-width: 576px) {
            .modal-modern-dialog {
                max-width: 98%;
                margin: 0.5rem auto;
            }

            .modal-header-modern {
                padding: 15px 20px;
            }

            .modal-title-modern {
                font-size: 1.1rem;
            }

            .modal-body-modern {
                padding: 10px;
            }
        }
    </style>

    <div class="container-fluid py-4">
        <!-- Modern Header Section -->
        <div class="modern-header" data-aos="fade-down">
            <div class="header-content">
                <div class="page-title-section">
                    <h4>Student Hostel Management</h4>
                    <p class="page-subtitle">Enroll/Activate/Deactivate Student in Hostel and manage related services</p>
                </div>
                <div class="breadcrumb-section">
                    <nav class="modern-breadcrumb">
                        <a href="{{ route('dashboard') }}" class="breadcrumb-item">
                            <i class="material-icons-round">home</i>
                            <span>Home</span>
                        </a>
                        <span class="breadcrumb-separator">/</span>
                        <span class="breadcrumb-item active">Student Hostel Management</span>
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
                        <p class="card-subtitle-modern">Find student by ID to manage hostel services</p>
                    </div>
                </div>
            </div>

            <div class="card-body-modern">
                <form action="{{ route('student-hostelmanagement') }}" method="GET">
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

        <!-- Hostel Management Card -->
        @if (isset($show_all_view) && $show_all_view == true)
            <div class="hostel-management-card profiledata" data-aos="fade-up">
                <div class="hostel-header">
                    <div class="card-header-content">
                        <div class="card-header-icon">
                            <i class="material-icons-round">apartment</i>
                        </div>
                        <div>
                            <h3 class="card-title-modern">Student Hostel Management</h3>
                            <p class="card-subtitle-modern">Manage student hostel enrollment, fees, and related services</p>
                        </div>
                    </div>
                </div>

                <div class="hostel-content">
                    <div class="tabs-modern">
                        <div class="tab-header-modern">
                            <button class="tab-button-modern active" data-tab="hostel_general_info_tab">
                                <i class="material-icons-round">info</i>
                                Hostel General Info
                            </button>
                            <button class="tab-button-modern" data-tab="fee_ledger_tab">
                                <i class="material-icons-round">receipt</i>
                                Hostel Ledger
                            </button>
                            <button class="tab-button-modern" data-tab="fee_pkg_tab">
                                <i class="material-icons-round">account_balance_wallet</i>
                                Hostel Fee Package
                            </button>
                            <button class="tab-button-modern" data-tab="extra_fee_pkg_tab">
                                <i class="material-icons-round">add_circle</i>
                                Extra Hostel Fee Package
                            </button>
                            <button class="tab-button-modern" data-tab="voucher_history_tab">
                                <i class="material-icons-round">history</i>
                                Vouchers History
                            </button>
                        </div>

                        <!-- Hostel General Info Tab -->
                        <div id="hostel_general_info_tab" class="tab-content-modern active">
                            <form action="{{ route('student-hostelmanagement-store') }}" method="post"
                                enctype="multipart/form-data">
                                @csrf
                                @if (isset($student_id))
                                    <input type="hidden" name="student_id" value="{{ base64_encode($student_id) }}">
                                @endif

                                <div class="section-title-modern">
                                    <i class="material-icons-round">apartment</i>
                                    Hostel General Information
                                </div>

                                <div class="form-grid">
                                    <div class="form-group-modern">
                                        <label for="hostel_project_id" class="form-label-modern">Hostel Project</label>
                                        @php
                                            $userprofile = session()->get('userinfo');
                                            $project_list = DB::select(
                                                "select project,project_id
                                                from projects
                                                order by project_id",
                                            );
                                            $project_list = fetchLowercaseResults($project_list);

                                        @endphp
                                        <select name="hostel_project_id" id="hostel_project_id"
                                            class="form-control-modern">
                                            <option value="">Select Project</option>
                                            @forelse ($project_list as $item)
                                                <option value="{{ $item->project_id }}"
                                                    @if (isset($data->hostel_project_id)) @if ($item->project_id == $data->hostel_project_id) selected @endif
                                                    @endif>{{ $item->project }}</option>
                                            @empty
                                            @endforelse
                                        </select>
                                    </div>

                                    <div class="form-group-modern">
                                        <label for="hostel_id" class="form-label-modern">Hostel</label>
                                        @php
                                            $hostel_list = DB::select(
                                                'select hostel_name,hostel_id from hostel order by hostel_id',
                                            );
                                            $hostel_list = fetchLowercaseResults($hostel_list);

                                        @endphp
                                        <select name="hostel_id" id="hostel_id"
                                            class="form-control-modern getroomnobyhostelid">
                                            <option value="">Select Hostel</option>
                                            @forelse ($hostel_list as $item)
                                                <option value="{{ $item->hostel_id }}"
                                                    @if (isset($data->hostel_id)) @if ($item->hostel_id == $data->hostel_id) selected @endif
                                                    @endif>{{ $item->hostel_name }}</option>
                                            @empty
                                            @endforelse
                                        </select>
                                    </div>

                                    <div class="form-group-modern">
                                        <label for="hostel_room_no" class="form-label-modern">Room No</label>
                                        @php
                                            if (isset($data->hostel_id)) {
                                                $room_no_list = DB::table('hostel_rooms')
                                                    ->where('hostel_id', $data->hostel_id)
                                                    ->orderby('room_no', 'ASC')
                                                    ->get();
                                            } else {
                                                $room_no_list = [];
                                            }
                                            $room_no_list = fetchLowercaseResults($room_no_list);

                                        @endphp
                                        <select name="hostel_room_no" id="hostel_room_no"
                                            class="form-control-modern roomnodatalist">
                                            <option value="">Select Room</option>
                                            @forelse ($room_no_list as $item)
                                                <option value="{{ $item->room_no }}"
                                                    @if (isset($data->hostel_room_no)) @if ($item->room_no == $data->hostel_room_no) selected @endif
                                                    @endif>{{ $item->room_no }}</option>
                                            @empty
                                            @endforelse
                                        </select>
                                    </div>

                                    <div class="form-group-modern">
                                        <label for="hostel_admission_date" class="form-label-modern">Hostel Admission
                                            Date</label>
                                        <input type="date" class="form-control-modern" id="hostel_admission_date"
                                            name="hostel_admission_date"
                                            value="{{ isset($data->hostel_admission_date) ? date('Y-m-d', strtotime($data->hostel_admission_date)) : '' }}">
                                    </div>

                                    <div class="form-group-modern">
                                        <label for="hostel_dropped_date" class="form-label-modern">Hostel Dropped
                                            Date</label>
                                        <input type="date" class="form-control-modern" id="hostel_dropped_date"
                                            name="hostel_dropped_date"
                                            value="{{ isset($data->hostel_dropped_date) ? date('Y-m-d', strtotime($data->hostel_dropped_date)) : '' }}">
                                    </div>

                                    <div class="form-group-modern">
                                        <label for="hostel_status" class="form-label-modern">Status</label>
                                        <select name="hostel_status" id="hostel_status" class="form-control-modern">
                                            <option value="">Select Status</option>
                                            <option value="Active"
                                                @if (isset($data->hostel_status)) @if ($data->hostel_status == 'Active') selected @endif
                                                @endif>Active</option>
                                            <option value="Left"
                                                @if (isset($data->hostel_status)) @if ($data->hostel_status == 'Left') selected @endif
                                                @endif>Left</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group-modern">
                                    <label for="hostel_dropped_reason" class="form-label-modern">Hostel Dropped
                                        Reason</label>
                                    <input type="text" class="form-control-modern" id="hostel_dropped_reason"
                                        name="hostel_dropped_reason"
                                        value="{{ isset($data->hostel_dropped_reason) ? $data->hostel_dropped_reason : '' }}">
                                </div>

                                <div class="action-buttons">
                                    <button type="submit" class="btn-modern">
                                        <i class="material-icons-round">save</i>
                                        Apply Changes
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- Hostel Ledger Tab -->
                        <div id="fee_ledger_tab" class="tab-content-modern">
                            <div class="section-title-modern">
                                <i class="material-icons-round">receipt</i>
                                Hostel Ledger
                            </div>

                            <div class="table-responsive">
                                <table class="table-modern" aria-label="Hostel Ledger">
                                    <thead>
                                        <tr>
                                            <th align="left">TransDate</th>
                                            <th align="left">TransID</th>
                                            <th align="left">Narration</th>
                                            <th align="left">Account</th>
                                            <th align="right">Dr</th>
                                            <th align="right">Cr</th>
                                            <th align="right">Balance</th>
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
                                                    from student_hostel_ledger a
                                                    where student_id='$student_id'
                                                    and '$student_id' is not null
                                                    order by transaction_Date,transaction_id,semester_id,detail_account_id,narration,dr,cr
                                                    ");
                                            } else {
                                                $fee_ledger_list = [];
                                            }
                                            $fee_ledger_list = fetchLowercaseResults($fee_ledger_list);

                                            $dr_total = 0;
                                            $cr_total = 0;
                                        @endphp

                                        @forelse ($fee_ledger_list as $item)
                                            <tr>
                                                <td>{{ date('d-M-y', strtotime($item->transaction_date)) }}</td>
                                                <td>{{ $item->transaction_id }}</td>
                                                <td>{{ $item->narration }}</td>
                                                <td>{{ $item->account }}</td>
                                                <td align="right">{{ number_format($item->dr) }}</td>
                                                <td align="right">{{ number_format($item->cr) }}</td>
                                                <td align="right">{{ number_format($item->balance) }}</td>
                                                @php
                                                    $dr_total += $item->dr;
                                                    $cr_total += $item->cr;
                                                @endphp
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" align="center"
                                                    style="padding: 20px; color: var(--gray);">
                                                    <i class="material-icons-round"
                                                        style="font-size: 48px; margin-bottom: 10px;">receipt</i>
                                                    <p>No ledger records found</p>
                                                </td>
                                            </tr>
                                        @endforelse
                                        @if (count($fee_ledger_list) > 0)
                                            <tr style="background: #f8f9fa; font-weight: 600;">
                                                <td>Total:</td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td align="right">{{ number_format($dr_total) }}</td>
                                                <td align="right">{{ number_format($cr_total) }}</td>
                                                <td></td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Hostel Fee Package Tab -->
                        <div id="fee_pkg_tab" class="tab-content-modern">
                            <div class="section-title-modern">
                                <i class="material-icons-round">account_balance_wallet</i>
                                Hostel Fee Package
                            </div>

                            <div class="table-responsive">
                                <table class="table-modern" aria-label="Hostel Fee Package">
                                    <thead>
                                        <tr>
                                            <th align="left">Month</th>
                                            <th align="left">For Month</th>
                                            <th align="left">Semester</th>
                                            <th align="left">Account</th>
                                            <th align="right">Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            if (isset($student_id)) {
                                                $fee_package_list = DB::select("select
                                                    SEMESTER_ID,
                                                    (select semester_name from semesters where semester_id=a.semester_id)
as semester,
                                                    INSTALLMENT_NO,
                                                    MONTH,
                                                    for_month,
                                                    remarks,
                                                    detail_account_id,
                                                    (select detail_account_title from detail_chart_of_accounts where detail_account_id=a.detail_account_id) as Account,
                                                    Amount
                                                    from STUDENT_HOSTEL_FEE a
                                                    where  student_id='$student_id'
                                                    and '$student_id' is not null
                                                    order by month,installment_no,semester_id");
                                            } else {
                                                $fee_package_list = [];
                                            }
                                            $grandtotal = 0;

                                            $fee_package_list = fetchLowercaseResults($fee_package_list);
                                        @endphp

                                        @forelse ($fee_package_list as $item)
                                            <tr>
                                                <td>{{ isset($item->month) ? date('d-M-y', strtotime($item->month)) : '' }}
                                                </td>
                                                <td>{{ isset($item->for_month) ? date('d-M-y', strtotime($item->for_month)) : '' }}
                                                </td>
                                                <td>{{ $item->semester }}</td>
                                                <td>{{ $item->account }}</td>
                                                <td align="right">{{ number_format($item->amount) }}</td>
                                                @php
                                                    $grandtotal += $item->amount;
                                                @endphp
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" align="center"
                                                    style="padding: 20px; color: var(--gray);">
                                                    <i class="material-icons-round"
                                                        style="font-size: 48px; margin-bottom: 10px;">account_balance_wallet</i>
                                                    <p>No fee package records found</p>
                                                </td>
                                            </tr>
                                        @endforelse
                                        @if (count($fee_package_list) > 0)
                                            <tr style="background: #f8f9fa; font-weight: 600;">
                                                <td><b>Total</b></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td align="right"><b>{{ number_format($grandtotal) }}</b></td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>

                            <div class="action-buttons">
                                <button type="button" class="btn-outline-modern" data-toggle="modal"
                                    data-target="#editpkgModal">
                                    <i class="material-icons-round">edit</i>
                                    Edit Package
                                </button>
                            </div>
                        </div>

                        <!-- Extra Hostel Fee Package Tab -->
                        <div id="extra_fee_pkg_tab" class="tab-content-modern">
                            <div class="section-title-modern">
                                <i class="material-icons-round">add_circle</i>
                                Extra Hostel Fee Package
                            </div>

                            <div class="table-responsive">
                                <table class="table-modern" aria-label="Extra Hostel Fee Package">
                                    <thead>
                                        <tr>
                                            <th align="left">Trans Date</th>
                                            <th align="left">Semester</th>
                                            <th align="left">Account</th>
                                            <th align="left">Narration</th>
                                            <th align="left">Entry By</th>
                                            <th align="right">Dr</th>
                                            <th align="right">Cr</th>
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
                                                    from STUDENT_EXTRA_HOSTEL_FEE a
                                                    where  student_id='$student_id'
                                                    and '$student_id' is not null
                                                    order by transaction_Date desc");
                                            } else {
                                                $pb = [];
                                            }
                                            $Total = 0;

                                            $pb = fetchLowercaseResults($pb);
                                        @endphp

                                        @foreach ($pb as $row)
                                            <tr>
                                                <td>{{ isset($row->transaction_date) ? date('d-M-y', strtotime($row->transaction_date)) : '' }}
                                                </td>
                                                <td>{{ isset($row->semester) ? $row->semester : '' }}</td>
                                                <td>{{ isset($row->account) ? $row->account : '' }}</td>
                                                <td>{{ isset($row->narration) ? $row->narration : '' }}</td>
                                                <td>{{ isset($row->entry_by) ? $row->entry_by : '' }}</td>
                                                <td align="right">{{ isset($row->dr) ? $row->dr : '' }}</td>
                                                <td align="right">{{ isset($row->cr) ? $row->cr : '' }}</td>
                                                @php
                                                    $Total += $row->dr;
                                                @endphp
                                            </tr>
                                        @endforeach
                                        @if (count($pb) > 0)
                                            <tr style="background: #f8f9fa; font-weight: 600;">
                                                <td><b>Total</b></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td align="right"><b>{{ $Total }}</b></td>
                                                <td></td>
                                            </tr>
                                        @else
                                            <tr>
                                                <td colspan="7" align="center"
                                                    style="padding: 20px; color: var(--gray);">
                                                    <i class="material-icons-round"
                                                        style="font-size: 48px; margin-bottom: 10px;">add_circle</i>
                                                    <p>No extra fee package records found</p>
                                                </td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>

                            <div class="action-buttons">
                                <button type="button" class="btn-outline-modern" data-toggle="modal"
                                    data-target="#extrahostelfeepkgModal">
                                    <i class="material-icons-round">add_circle</i>
                                    Add Extra Package
                                </button>
                            </div>
                        </div>

                        <!-- Vouchers History Tab -->
                        <div id="voucher_history_tab" class="tab-content-modern">
                            <div class="section-title-modern">
                                <i class="material-icons-round">history</i>
                                Vouchers History
                            </div>

                            <div class="table-responsive">
                                <table class="table-modern" aria-label="Vouchers History">
                                    <thead>
                                        <tr>
                                            <th align="left">Entry Date</th>
                                            <th align="left">Payment Method</th>
                                            <th align="left">Status</th>
                                            <th align="left">Entry By</th>
                                            <th align="left">S.No</th>
                                            <th align="left">Issue Date</th>
                                            <th align="left">Due Date</th>
                                            <th align="left">Account</th>
                                            <th align="right">Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            if (isset($student_id)) {
                                                $voucher_history = DB::select("SELECT VOUCHER_NO
                                                    from student_bank_voucher_detail
                                                    where student_id='$student_id'
                                                    and ledger_type='Hostel Related'
                                                    and '$student_id' is not null
                                                    group by VOUCHER_NO
                                                    order by voucher_no asc");
                                            } else {
                                                $voucher_history = [];
                                            }
                                            $grandTotal = 0;

                                            $voucher_history = fetchLowercaseResults($voucher_history);

                                        @endphp

                                        @foreach ($voucher_history as $item)
                                            @php
                                                $record = DB::select("SELECT ENTRY_DATE,VOUCHER_NO,SNO,BANK_ID,ISSUE_DATE,DUE_DATE,status,
                                                    DETAIL_ACCOUNT_ID,Payment_method,
                                                    (select detail_account_title from detail_chart_of_accounts where detail_account_id=a.detail_account_id)
as Account,
                                                    AMOUNT,
                                                    (select emp_name from employees where emp_id=a.entry_user) as Entry_By,
                                                    Payment_Method
                                                    from student_bank_voucher_detail a
                                                    where student_id='$student_id'
                                                    and ledger_type='Hostel Related'
                                                    and voucher_no='$item->voucher_no'
                                                    and '$student_id' is not null
                                                    order by to_Date(entry_Date) desc,voucher_no desc,sno");
                                                $record = fetchLowercaseResults($record);

                                                $amountTotal = 0;
                                            @endphp

                                            <tr style="background: #e3f2fd;">
                                                <td colspan="9" style="font-weight: 600; color: var(--primary);">
                                                    <i class="material-icons-round"
                                                        style="vertical-align: middle; margin-right: 8px;">receipt_long</i>
                                                    Voucher No: {{ $item->voucher_no }}
                                                </td>
                                            </tr>

                                            @foreach ($record as $row)
                                                @if ($item->voucher_no == $row->voucher_no)
                                                    <tr>
                                                        <td>{{ date('d-M-y', strtotime($row->entry_date)) }}</td>
                                                        <td>{{ $row->payment_method }}</td>
                                                        <td>{{ $row->status }}</td>
                                                        <td>{{ $row->entry_by }}</td>
                                                        <td>{{ $row->sno }}</td>
                                                        <td>{{ date('d-M-y', strtotime($row->issue_date)) }}</td>
                                                        <td>{{ date('d-M-y', strtotime($row->due_date)) }}</td>
                                                        <td>{{ $row->account }}</td>
                                                        <td align="right">{{ number_format($row->amount) }}</td>
                                                        @php
                                                            $amountTotal += $row->amount;
                                                        @endphp
                                                    </tr>
                                                @endif
                                            @endforeach

                                            <tr style="background: #f1f8e9;">
                                                <td colspan="8" align="right" style="font-weight: 600;">Subtotal:
                                                </td>
                                                <td align="right" style="font-weight: 600;">
                                                    {{ number_format($amountTotal) }}</td>
                                                @php
                                                    $grandTotal += $amountTotal;
                                                @endphp
                                            </tr>
                                        @endforeach

                                        @if (count($voucher_history) > 0)
                                            <tr style="background: #e8f5e8; font-weight: 600;">
                                                <td colspan="8" align="right">Grand Total:</td>
                                                <td align="right">{{ number_format($grandTotal) }}</td>
                                            </tr>
                                        @else
                                            <tr>
                                                <td colspan="9" align="center"
                                                    style="padding: 20px; color: var(--gray);">
                                                    <i class="material-icons-round"
                                                        style="font-size: 48px; margin-bottom: 10px;">history</i>
                                                    <p>No voucher history records found</p>
                                                </td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!--Extra Hostel Fee Package Modal -->
    <div class="modal fade modal-modern" id="extrahostelfeepkgModal" tabindex="-1" role="dialog"
        aria-labelledby="extrahostelfeepkgModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <!-- Modal Header with Gradient Background -->
                <div class="modal-header">
                    <div class="modal-header-content">
                        <div class="modal-header-icon">
                            <i class="material-icons-round">add_card</i>
                        </div>
                        <div>
                            <h5 class="modal-title" id="extrahostelfeepkgModalLabel">Student Extra Hostel Fee Package</h5>
                            <p class="modal-subtitle">Add extra fee package for student hostel</p>
                        </div>
                    </div>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span class="close-icon" aria-hidden="true">&times;</span>
                    </button>
                </div>

                <!-- Modal Body -->
                <div class="modal-body">
                    <form id="extraFeeForm" method="POST">
                        @csrf
                        <input type="hidden" name="std_id" value="{{ $student_id }}">

                        <div class="form-section">
                            <h6 class="section-title-sm">
                                <i class="material-icons-round">receipt</i>
                                Fee Package Details
                            </h6>

                            <div class="form-grid compact">
                                <div class="form-group-modern">
                                    <label for="transaction_date" class="form-label-modern">Transaction Date</label>
                                    <input type="date" class="form-control-modern" name="transaction_date"
                                        id="transaction_date" required>
                                </div>

                                <div class="form-group-modern">
                                    <label for="semester" class="form-label-modern">Semester</label>
                                    <select class="form-control-modern" id="semester" name="semester" required>
                                        @foreach ($semester as $class)
                                            <?php
                                            $semester_name = DB::select("select semester_name,semester_id from semesters where semester_name='" . $class->semester . "'");
                                            ?>
                                            @foreach ($semester_name as $key => $semesters)
                                                <option value="{{ $semesters->semester_id }}">
                                                    {{ $semesters->semester_name }}
                                                </option>
                                            @endforeach
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group-modern">
                                    <label for="detail_account_id" class="form-label-modern">Detail Account</label>
                                    <select name="detail_account_id" class="form-control-modern" id="detail_account_id"
                                        required>
                                        @foreach ($detail_account_id as $class)
                                            <option value="{{ $class->detail_account_id }}">
                                                {{ $class->detail_account_title }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group-modern">
                                    <label for="entry_user" class="form-label-modern">Entry User</label>
                                    <input type="text" class="form-control-modern" name="entry_user"
                                        value="{{ $emp_id->emp_id }}" readonly>
                                </div>

                                <div class="form-group-modern">
                                    <label for="dr" class="form-label-modern">Debit Amount</label>
                                    <input type="text" class="form-control-modern" name="dr" id="dr"
                                        placeholder="0.00">
                                </div>

                                <div class="form-group-modern">
                                    <label for="cr" class="form-label-modern">Credit Amount</label>
                                    <input type="text" class="form-control-modern" name="cr" id="cr"
                                        placeholder="0.00">
                                </div>
                            </div>

                            <div class="form-group-modern full-width">
                                <label for="narration" class="form-label-modern">Narration</label>
                                <input type="text" class="form-control-modern" name="narration" id="narration"
                                    placeholder="Enter narration details" maxlength="2000">
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="modal-actions">
                            <button type="button" class="btn-outline-modern" data-dismiss="modal">
                                <i class="material-icons-round">close</i> Cancel
                            </button>
                            <button type="submit" class="btn-modern">
                                <i class="material-icons-round">save</i> Apply Changes
                            </button>
                        </div>

                        <!-- Loader -->
                        <div id="loader" style="display:none;text-align:center;margin-top:10px;">
                            <span class="spinner-border text-primary" role="status"></span>
                            <small>Processing...</small>
                        </div>
                    </form>
                </div>


            </div>
        </div>
    </div>
    </div>

    <!--Edit Package Modal -->
    <div class="modal fade modal-modern" id="editpkgModal" tabindex="-1" role="dialog"
        aria-labelledby="editpkgModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <!-- Modal Header with Gradient Background -->
                <div class="modal-header">
                    <div class="modal-header-content">
                        <div class="modal-header-icon">
                            <i class="material-icons-round">edit</i>
                        </div>
                        <div>
                            <h5 class="modal-title" id="editpkgModalLabel">Student Fee Package Management</h5>
                            <p class="modal-subtitle">Edit and manage student fee package details</p>
                        </div>
                    </div>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span class="close-icon" aria-hidden="true">&times;</span>
                    </button>
                </div>

                <!-- Modal Body -->
                <div class="modal-body">
                    <div class="modal-form">
                        <!-- Semester Selection -->
                        <div class="form-section">
                            <div class="form-group-modern">
                                <label for="P8671_SEMESTER_ID" class="form-label-modern">
                                    <i class="material-icons-round">school</i>
                                    Semester/Class
                                </label>
                                @php
                                    if (isset($student_id)) {
                                        $std_semester_list = DB::select("select semester_name,semester_id
                                        from semesters
                                        where semester_id in (select semester_id from student_semester_fee where student_id='$student_id')
                                        order by semester_id");
                                    } else {
                                        $std_semester_list = [];
                                    }
                                @endphp
                                <select id="P8671_SEMESTER_ID" name="P8671_SEMESTER_ID"
                                    class="form-control-modern getsemesterfeeforeditpkg">
                                    <option value="">Select Semester</option>
                                    @foreach ($std_semester_list as $item)
                                        <option value="{{ $item->semester_id }}">
                                            {{ $item->semester_name }}
                                        </option>
                                    @endforeach
                                </select>
                                <input type="hidden" name="semester_id" class="semesteridvalshow">
                            </div>
                        </div>

                        <!-- Fee Package Table -->
                        <div class="table-section">
                            <div class="section-header">
                                <h6 class="section-title-sm">
                                    <i class="material-icons-round">table_chart</i>
                                    Fee Package Details
                                </h6>
                                <div class="table-actions">
                                    <button type="button" class="btn-outline-modern btn-sm add-rowfeepkg"
                                        id="B86152265137416234">
                                        <i class="material-icons-round">add</i>
                                        Add Row
                                    </button>
                                    <button type="button" class="btn-outline-modern btn-sm delete-rowfeepkg"
                                        id="B86151397895416232">
                                        <i class="material-icons-round">delete</i>
                                        Delete Selected
                                    </button>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table-modern tablefeepkg tableeditpkg"
                                    aria-label="Student Hostel Fee Package">
                                    <thead>
                                        <tr>
                                            <th width="50" class="text-center">
                                                <input type="checkbox" id="selectAllfeepkg" name="selectAllfeepkg"
                                                    value="1">
                                            </th>
                                            <th>Semester</th>
                                            <th class="text-center">Sno</th>
                                            <th>Detail Account</th>
                                            <th>Date</th>
                                            <th class="text-right">Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            if (isset($student_id)) {
                                                $fee_package_list_formodal = DB::table('student_semester_fee')
                                                    ->where('student_id', $student_id)
                                                    ->orderby('semester_id', 'ASC')
                                                    ->orderby('installment_no', 'ASC')
                                                    ->get();
                                            } else {
                                                $fee_package_list_formodal = [];
                                            }
                                        @endphp

                                        @forelse ($fee_package_list_formodal as $data)
                                            <tr class="table-row-animate">
                                                <td class="text-center">
                                                    <input type="checkbox" name="record2" value="1"
                                                        class="row-selector" id="f01_0001">
                                                </td>
                                                <td>
                                                    <select name="f04" class="form-control-modern-sm" id="f04_0001">
                                                        @foreach ($std_semester_list as $item)
                                                            <option value="{{ $item->semester_id }}"
                                                                @if ($data->semester_id == $item->semester_id) selected @endif>
                                                                {{ $item->semester_name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </td>
                                                <td class="text-center">
                                                    <input type="text" name="f05" maxlength="2000"
                                                        value="{{ $data->installment_no }}"
                                                        class="form-control-modern-sm text-center" id="f05_0001">
                                                </td>
                                                <td>
                                                    @php
                                                        $detail_account_list = DB::select("select detail_account_title,detail_account_id
                                                        from detail_chart_of_accounts
                                                        where detail_account_id in (Select detail_account_id from accounts_access_in_hostel)
                                                        order by detail_account_title");
                                                    @endphp
                                                    <select name="f06" class="form-control-modern-sm" id="f06_0001">
                                                        @foreach ($detail_account_list as $item)
                                                            <option value="{{ $item->detail_account_id }}"
                                                                @if ($item->detail_account_id == $data->detail_account_id) selected @endif>
                                                                {{ $item->detail_account_title }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </td>
                                                <td>
                                                    <input type="date" class="form-control-modern-sm"
                                                        value="{{ date('Y-m-d', strtotime($data->month)) }}">
                                                </td>
                                                <td class="text-right">
                                                    <input type="text" name="f07" maxlength="2000"
                                                        value="{{ $data->amount }}"
                                                        class="form-control-modern-sm text-right" id="f07_0001">
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center py-4 no-data">
                                                    <i class="material-icons-round">info</i>
                                                    <p>No fee package data available</p>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                    @if (count($fee_package_list_formodal) > 0)
                                        <tfoot>
                                            <tr class="table-footer">
                                                <td colspan="5" class="text-right"><strong>Total:</strong></td>
                                                <td class="text-right"><strong>-</strong></td>
                                            </tr>
                                        </tfoot>
                                    @endif
                                </table>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="modal-actions">
                            <div class="action-group-left">
                                <button type="button" class="btn-outline-modern closebtn" id="B86153036916416235"
                                    data-dismiss="modal">
                                    <i class="material-icons-round">arrow_back</i>
                                    Exit
                                </button>
                            </div>
                            <div class="action-group-right">
                                <button type="button" class="btn-outline-modern" id="B86152611187416234">
                                    <i class="material-icons-round">refresh</i>
                                    Refresh From Batch
                                </button>
                                <button type="button" class="btn-modern" id="B86151813786416233">
                                    <i class="material-icons-round">save</i>
                                    Apply Changes
                                </button>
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('public/assets/node_modules/sweetalert2/dist/sweetalert2.min.js') }}"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- <script src="{{ asset('public/assets/node_modules/inputmask/dist/min/jquery.inputmask.bundle.min.js') }}"></script> --}}
    @if (isset($show_all_view))
        @if ($show_all_view == true)
            <script>
                $('.t-Body-title').show();
                $('.profiledata').show();
            </script>
        @endif
    @endif
    <script>
        // function openEditPackageModal() {
        //     $('#editpkgModal1').modal('show');
        // }
        document.addEventListener('DOMContentLoaded', function() {
            // Enhance modal show/hide animations
            $('.modal-modern').on('show.bs.modal', function(e) {
                $(this).find('.modal-content').css({
                    'transform': 'translateY(50px)',
                    'opacity': '0'
                });
            });

            $('.modal-modern').on('shown.bs.modal', function(e) {
                $(this).find('.modal-content').css({
                    'transform': 'translateY(0)',
                    'opacity': '1'
                });
            });

            // Form control enhancements
            $('.modal-modern .form-control-modern, .modal-modern .form-control-modern-sm').on('focus', function() {
                $(this).parent().addClass('focused');
            }).on('blur', function() {
                $(this).parent().removeClass('focused');
            });

            // Checkbox functionality
            $('#selectAllfeepkg').on('change', function() {
                $('.row-selector').prop('checked', this.checked);
            });

            // Add smooth transitions to table rows
            $('.table-row-animate').hover(
                function() {
                    $(this).css('transform', 'translateX(8px)');
                },
                function() {
                    $(this).css('transform', 'translateX(0)');
                }
            );
        });
        // Initialize when DOM is fully loaded
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize AOS (Animate On Scroll)
            AOS.init({
                duration: 800,
                easing: 'ease-in-out',
                once: true
            });



            // Tab functionality
            const tabButtons = document.querySelectorAll('.tab-button-modern');
            const tabContents = document.querySelectorAll('.tab-content-modern');

            tabButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const tabId = this.getAttribute('data-tab');

                    // Remove active class from all buttons and contents
                    tabButtons.forEach(btn => btn.classList.remove('active'));
                    tabContents.forEach(content => content.classList.remove('active'));

                    // Add active class to current button and content
                    this.classList.add('active');
                    document.getElementById(tabId).classList.add('active');
                });
            });

            // Enhanced search functionality with visual feedback
            const searchBtn = document.querySelector('.btn-modern[type="submit"]');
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
            const cards = document.querySelectorAll('.search-card, .profile-card, .hostel-management-card');
            cards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-5px) scale(1.01)';
                });

                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0) scale(1)';
                });
            });

            // Modal animation
            // const modals = document.querySelectorAll('.modal-modern');
            // modals.forEach(modal => {
            //     modal.addEventListener('show.bs.modal', function() {
            //         const modalContent = this.querySelector('.modal-content-modern');
            //         modalContent.style.transform = 'translateY(-20px)';
            //         modalContent.style.opacity = '0';

            //         setTimeout(() => {
            //             modalContent.style.transform = 'translateY(0)';
            //             modalContent.style.opacity = '1';
            //         }, 100);
            //     });
            // });
        });











        $(document).ready(function() {



            $('#extraFeeForm').on('submit', function(e) {
                e.preventDefault();

                let form = $(this);
                let url = "{{ url('studentcenter/vouchers/add-hostel-extra-fee-package') }}";
                let formData = form.serialize();

                // Show loader and disable submit
                $('#loader').show();
                form.find('button[type="submit"]').prop('disabled', true);

                $.ajax({
                    url: url,
                    type: 'POST',
                    data: formData,
                    success: function(response) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            text: 'Fee package added successfully.',
                            timer: 2500,
                            showConfirmButton: false
                        });

                        // Reset form
                        form.trigger('reset');

                        // Close modal after short delay
                        setTimeout(function() {
                            $('.modal').modal('hide');
                        }, 1500);
                    },
                    error: function(xhr) {
                        let message = "Something went wrong! Please try again.";
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            message = xhr.responseJSON.message;
                        }

                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: message,
                        });
                    },
                    complete: function() {
                        $('#loader').hide();
                        form.find('button[type="submit"]').prop('disabled', false);
                    }
                });
            });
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
                return currentIndex > newIndex || !(3 === newIndex && Number($("#age-2").val()) < 18) && (
                    currentIndex < newIndex && (form.find(".body:eq(" + newIndex + ") label.error")
                        .remove(), form.find(".body:eq(" + newIndex + ") .error").removeClass("error")),
                    form
                    .validate().settings.ignore = ":disabled,:hidden", form.valid())
            },
            onFinishing: function(event, currentIndex) {
                return form.validate().settings.ignore = ":disabled", form.valid()
            },
            onFinished: function(event, currentIndex) {
                //Swal.fire("Form Submitted!", "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed lorem erat eleifend ex semper, lobortis purus sed.");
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
        })

        $("#searchBtn").click(function() {
            var searchInput = $("#search").val();

            if (searchInput.length > 2) {
                $("#searchEmpForm").submit();
            } else {
                $("#searchError").html('Type minimum 3 characters.');
            }
        });
    </script>

    <script>
        $(document).ready(function() {

            $(".add-row").click(function() {
                var add = '<tr>';
                add +=
                    '<td class="t-Report-cell" align="center" headers="CHECK$01"><input type="checkbox" name="record" style="margin-left: -19px;"></td>';
                add +=
                    '<td class="t-Report-cell" headers="TRANSACTION_DATE"><input type="date" name="transaction_date" id="transaction_date" style="width: 219px;"></td>';
                add += '<td class="t-Report-cell" headers="SEMESTER">I</td>';
                add +=
                    '<td class="t-Report-cell" headers="DETAIL_ACCOUNT_ID"><select name="f03" id="f03_0001" autocomplete="off"><option value="" selected>Select</option>';
                add += '<option value="648">ADMISSION CONCESSION</option>';
                add += '<option value="337">ADMISSION FEE INCOME</option>';
                add += '<option value="2179">AMORTIZATION OF GOVERNMENT GRANT ON LOAN</option>';
                add += '<option value="339">ANNUAL CHARGES INCOME</option>';
                add += '<option value="401">ATTESTATION FEE INCOME</option>';
                add += '<option value="29">BAGH &amp; CFH INCOME</option>';
                add += '<option value="24">BANK PROFIT INTEREST INCOME</option>';
                add += '<option value="373">BENCH FEE INCOME</option>';
                add += '<option value="642">BROTHER SISTER CONCESSION</option>';
                add += '<option value="10">CERTIFICATE FEE INCOME</option>';
                add += '<option value="9">CLEARANCE FEE INCOME</option>';
                add += '<option value="375">COMPREHENSIVE EXAM FEE INCOME</option>';
                add += '<option value="36">CONFERENCE &amp; SEMINARS INCOME</option>';
                add += '<option value="395">CONSTITUENT CONTRIBUTION - PTC</option>';
                add += '<option value="396">CONSTITUENT CONTRIBUTION - SYNTHETIC</option>';
                add += '<option value="40">CONSTITUENT CONTRIBUTION - UIT INCOME</option>';
                add += '<option value="161">CONSULTANCY EXECUTIVE CLINICS</option>';
                add += '<option value="13">CONVOCATION INCOME</option>';
                add += '<option value="32">COURIER INCOME</option>';
                add += '<option value="575">DEGREE FEE INCOME</option>';
                add += '<option value="1017">DISCOUNTING INCOME LTR &amp; SD</option>';
                add += '<option value="402">DISCOUNTING LONG - TERM LOAN</option>';
                add += '<option value="399">DISCOUNTS ON STUDENT FACILITATION INCOME</option>';
                add += '<option value="376">DISSERTATION EVALUATION INCOME</option>';
                add += '<option value="1963">DIVIDEND INCOME</option>';
                add += '<option value="961">DROPOUT INCOME</option>';
                add += '<option value="397">ELECTRICAL APPLIANCE FEE INCOME</option>';
                add += '<option value="671">EMERGENCY TRANSPORT FEE INCOME</option>';
                add += '<option value="645">EMPLOYEE CHILD CONCESSION - HAMDARD GROUP</option>';
                add += '<option value="644">EMPLOYEE CHILD CONCESSION - HAMDARD UNIVERSITY</option>';
                add += '<option value="647">EMPLOYEE CONCESSION - HAMDARD GROUP</option>';
                add += '<option value="646">EMPLOYEE CONCESSION - HAMDARD UNIVERSITY</option>';
                add += '<option value="7">ENROLLMENT &amp; REGISTRATION INCOME</option>';
                add += '<option value="627">ENROLLMENT FEE DUPLICATE INCOME</option>';
                add += '<option value="626">EXAM FEE OTHER INCOME</option>';
                add += '<option value="47">EXAMINATION CHARGE EXPENSE </option>';
                add += '<option value="12">EXAMINATION CHARGE INCOME</option>';
                add += '<option value="403">EXCHANGE GAIN INCOME</option>';
                add += '<option value="6">FEE CONCESSIONS</option>';
                add += '<option value="5">FEE INCOME REFUNDS</option>';
                add += '<option value="822">FEE INCOME-NICT</option>';
                add += '<option value="1054">FEE TRANSFER &amp; ADDITIONS</option>';
                add += '<option value="1105">FINE FEE INCOME</option>';
                add += '<option value="2166">GAIN ON MODIFICATION</option>';
                add += '<option value="377">GEC EVALUATION FEE FOR 5 MEETINGS INCOME</option>';
                add +=
                    '<option value="650">GRANT CONCESSION</option><option value="26">GRANTS FROM HFP INCOME</option>';
                add += '<option value="27">GRANTS OTHER SOURCES INCOME</option>';
                add += '<option value="34">HAMDARD DENTAL HOSPITAL INCOME</option>';
                add += '<option value="641">HARDSHIP CONCESSION</option>';
                add += '<option value="371">HOSPITAL ATTACHMENT INCOME</option>';
                add += '<option value="574">HOSTEL DEPOSIT</option>';
                add += '<option value="22">HOSTEL INCOME</option>';
                add += '<option value="820">HOSTEL INCOME-NICT</option>';
                add += '<option value="643">HUSBAND WIFE CONCESSION</option>';
                add += '<option value="824">INCOME AGAINST DEFERRED GRANT</option>';
                add += '<option value="955">INCOME FROM MINERAL WATER</option>';
                add += '<option value="1471">INCOME FROM SPORTS ACTIVITIES</option>';
                add += '<option value="2323">INCOME FROM SPORTS ACTIVITIES</option>';
                add += '<option value="823">INCOME FROM TRADING INVESTMENT</option>';
                add += '<option value="16">INSTALMENT PROCESSING FEE INCOME</option>';
                add +=
                    '<option value="639">MERIT AWARD CONCESSION</option><option value="20">MISC INCOME FROM STUDENTS</option><option value="394">MISCELLANEOUS INCOME</option><option value="28">NICT SCHOLARSHIP &amp; GRANT</option><option value="38">OPD CHARGES - SHIFA UL MULK INCOME</option><option value="31">OPD HU GENERAL HOSPITAL INCOME</option><option value="651">OTHER CONCESSION</option><option value="11">PHOTOGRAPHY INCOME</option><option value="1102">PRIVILEGED PACKAGE CONCESSION</option><option value="825">PROFIT / LOSS ON SHARES CAPITAL</option><option value="653">PROFIT INCOME FROM ENDOWMENT FUND</option><option value="37">PROFIT ON DISPOSAL OF FIXED ASSETS</option><option value="230">PROVISION FOR FEE RECEIVABLE</option><option value="393">RENT INCOME</option><option value="39">RESEARCH PROJECT INCOME</option><option value="23">SALE OF PROSPECTUS INCOME</option><option value="35">SALES OF BOOKS &amp; JOURNAL INCOME</option><option value="1101">SCHOLAR PACKAGE CONCESSION</option><option value="640">SCHOLARSHIP CONCESSION</option><option value="573">SECURITY DEPOSIT</option><option value="649">SELF FINANCE CONCESSION</option><option value="25">SELF FINANCE INCOME</option><option value="14">SEMESTER CONTRIBUTION INCOME</option><option value="3">STUDENT FACILITATION INCOME</option><option value="1848">STUDENTS MEDICAL EXAMINATION RECEIPTS</option><option value="340">SUPERVISION FEE INCOME</option><option value="865">TDR PROFIT INTEREST INCOME</option><option value="372">TEACHING PRACTISE</option><option value="374">THESIS EXAMINATION &amp; VIVA INCOME</option><option value="389">THESIS SUPERVISION INCOME</option><option value="8">TRAINING OR WORKSHOP - INCOME</option><option value="15">TRANSCRIPTION FEE INCOME</option><option value="398">TRANSPORTATION FEE INCOME</option><option value="821">TRANSPORTATION INCOME-NICT</option><option value="2">TUITION FEE INCOME</option><option value="826">UNREALIZE GAIN OR LOSS</option><option value="1825">UNWINDING OF FINANCIAL ASSET INTEREST INCOME</option><option value="1192">VC QUOTA CONCESSION</option><option value="400">VERIFICATION FEE INCOME</option><option value="321">W.H.TAX EDUCATIONAL -236I</option>';
                add += '</select>';
                add += '</td>';
                add += '<td class="t-Report-cell" headers="NARRATION">';
                add +=
                    ' <input type="text" name="f04" size="25" maxlength="2000" value="" id="f04_0001" autocomplete="off">';
                add += '</td>';
                add += '<td class="t-Report-cell" headers="ENTRY_USER">1005211</td>';
                add +=
                    '<td class="t-Report-cell" align="right" headers="DR"><input type="text" name="f05" size="5" maxlength="2000" value="" id="f05_0001" autocomplete="off"></td>';
                add += '<td class="t-Report-cell" align="right" headers="CR">';
                add +=
                    '<input type="text" name="f06" size="5" maxlength="2000" value="" id="f06_0001" autocomplete="off">';
                add += '</td>';
                add += '</tr>';
                $(".tablestudentextrahostelfee tbody").find("tr:last").before(add);
            });

            // Find and remove selected table rows
            $(".delete-row").click(function() {
                $(".tablestudentextrahostelfee tbody").find('input[name="record"]').each(function() {
                    if ($(this).is(":checked")) {
                        $(this).parents("tr").remove();
                    }
                });
            });
        });

        $(':checkbox[name=selectAll]').click(function() {
            $(':checkbox[name=record]').prop('checked', this.checked);
        });

        //Student Fee Package Edit Package
        $(document).ready(function() {

            $(".add-rowfeepkg").click(function() {

                var add = '<tr>';
                add += '<td class="t-Report-cell" align="center" headers="CHECK$01">';
                add +=
                    '<input type="checkbox" name="record2" value="1" class=" row-selector" id="f01_0001" autocomplete="off" style="margin-left: -45px;">';
                add += '</td>';
                add += '<td class="t-Report-cell" headers="SEMESTER_ID">';
                add +=
                    ' <select name="f04" class="form-control-modern-sm" id="f04_0001" autocomplete="off"><option value="1" selected="selected">I</option><option value="2">II</option><option value="3">III</option><option value="4">IV</option><option value="5">V</option><option value="6">VI</option><option value="7">VII</option><option value="8">VIII</option><option value="50">Electives</option></select>';
                add += '</td>';
                add += '<td class="t-Report-cell" align="center" headers="INSTALLMENT_NO">';
                add +=
                    ' <input type="text" name="f05" size="2" maxlength="2000" value="1" class="form-control-modern-sm text-center" style="text-align:center;" id="f05_0001" autocomplete="off">';
                add += ' </td>';
                add += '<td class="t-Report-cell" headers="DETAIL_ACCOUNT_ID">';
                add +=
                    ' <select name="f06" class="form-control-modern-sm" id="f06_0001" autocomplete="off"><option value="" selected="selected">Select</option><option value="397">ELECTRICAL APPLIANCE FEE INCOME</option><option value="677">FEE RECEIVABLE - TRANSPORT</option><option value="574">HOSTEL DEPOSIT</option><option value="22">HOSTEL INCOME</option><option value="16">INSTALMENT PROCESSING FEE INCOME</option><option value="321">W.H.TAX EDUCATIONAL -236I</option></select>';
                add += '</td>';
                add += '<td class="t-Report-cell" headers="FOR_MONTH">';
                add +=
                    '<input type="date" class="form-control-modern-sm" name="" id="" style="width: 219px;">';
                add += '</td>';
                add += ' <td class="t-Report-cell" align="right" headers="AMOUNT">';
                add +=
                    '<input type="text" name="f07" size="8" maxlength="2000" value="" class="form-control-modern-sm text-right" style="text-align:right;" id="f07_0001" autocomplete="off"><input type="hidden" id="fcs_0001" name="fcs" value="7A44B58B80A34FAA1E7EA4D5CC2C0853E52CB71DE7F444D84739DA545BBDEA4CD79F4BF3A7424AB4D86D23145EE02DB6EE7C6C1A76AEEB5D036B10E35E92A52C" autocomplete="off"><input type="hidden" id="frowid_0001" name="frowid" value="AAATBUAAHAAHafLABe" autocomplete="off"><input type="hidden" id="fcud_0001" name="fcud" value="U" autocomplete="off">';
                add += '</td>';
                add += '</tr>';
                $(".tablefeepkg tbody").find("tr:last").before(add);
            });

            // Find and remove selected table rows
            $(".delete-rowfeepkg").click(function() {
                $(".tablefeepkg tbody").find('input[name="record2"]').each(function() {
                    if ($(this).is(":checked")) {
                        $(this).parents("tr").remove();
                    }
                });
            });
        });

        $(':checkbox[name=selectAllfeepkg]').click(function() {
            $(':checkbox[name=record2]').prop('checked', this.checked);
        });
    </script>
    <script>
        $('#hostel_general_info_tab').show();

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

    {{-- Edit Package START  --}}
    <script>
        $("#editpkgsubmitbtn").click(function() {
            $("#editpkgsubmitform").submit();
        });

        // Get Semester Fee By Semester id Modal
        $('.getsemesterfeeforeditpkg').on('change', function(e) {
            var semester_id = $(this).val();
            $('.semesteridvalshow').val(semester_id);
            var _token = $('meta[name="csrf-token"]').attr('content');

            // alert(status);
            $.ajax({
                url: "{{ route('get-semester-fee-by-semesterid-foreditpkg') }}",
                type: "POST",
                data: {
                    _token: _token,
                    semester_id: semester_id,
                },
                success: function(data) {
                    // $('.substatusfilterlist').empty();
                    // $('.substatusfilterlist').append('<option value="">Select</option>');
                    $('.tableeditpkg tbody').empty();
                    if (data.substatus_list == 0) {

                    } else {
                        var add = '';
                        $.each(data.semesterfee_list, function(index, substatus) {
                            add += '<tr>';
                            add +=
                                '<td class="t-Report-cell" align="center" headers="CHECK$01">';
                            add +=
                                '<input type="checkbox" name="record2" value="1" class="u-TF-item u-TF-item--checkbox row-selector" id="f01_0001" autocomplete="off" style="margin-left: -23px;">';
                            add += '</td>';
                            add +=
                                '<td class="t-Report-cell" align="center" headers="INSTALLMENT_NO" style="text-align: left;">' +
                                substatus.status + '</td>';
                            add +=
                                ' <td class="t-Report-cell" align="center" headers="INSTALLMENT_NO" style="text-align: left;">';
                            add +=
                                ' <input type="text" name="sub_status[]" class="u-TF-item u-TF-item--text" style="width: 543px;" id="sub_status" autocomplete="off" value="' +
                                substatus.sub_status + '" >';
                            add += '</td>';
                            add += '</tr>';
                        })
                        $('.tableeditpkg tbody').append(add);
                    }
                }
            })
        });
    </script>
    {{-- Edit Package END  --}}

    <script>
        $(document).ready(function() {
            //Get Get room no by hostelid

            $('.getroomnobyhostelid').on('change', function(e) {
                var hostel_id = $(this).val();
                $.ajax({
                    url: "{{ route('get-roomno-by-hostelid') }}",
                    type: "GET",
                    data: {
                        hostel_id: hostel_id
                    },
                    success: function(data) {
                        $('.roomnodatalist').empty();
                        $('.roomnodatalist').append('<option value="">Select</option>');
                        $.each(data.room_list, function(index, room) {
                            $('.roomnodatalist').append('<option value="' + room
                                .room_no + '">' + room.room_no + '</option>');
                        })
                    }
                })
            });
        });
    </script>

@endsection
