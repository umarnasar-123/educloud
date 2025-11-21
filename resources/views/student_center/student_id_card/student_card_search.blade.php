@extends('layout.main')
@section('title', 'Student ID Card')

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
    <link href="https://cdn.datatables.net/2.1.8/css/dataTables.dataTables.css" rel="stylesheet">
    <link href=" https://cdn.datatables.net/fixedcolumns/5.0.4/css/fixedColumns.dataTables.css" rel="stylesheet">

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

        /* ID Card Styles */
        .id-card-container {
            background: white;
            border-radius: 16px;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            margin-bottom: 30px;
            transition: var(--transition);
            transform: translateY(0);
        }

        .id-card-container:hover {
            box-shadow: var(--shadow-xl);
            transform: translateY(-3px);
        }

        .id-card-header {
            background: linear-gradient(135deg, var(--success) 0%, #00a8cc 100%);
            color: white;
            padding: 20px 25px;
            position: relative;
            overflow: hidden;
        }

        .id-card-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.6s ease;
        }

        .id-card-container:hover .id-card-header::before {
            left: 100%;
        }

        .id-card-content {
            padding: 30px;
        }

        .id-card-preview {
            background: linear-gradient(135deg, #f8f9ff 0%, #f0f2ff 100%);
            border: 2px solid #e9ecef;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 25px;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .id-card-preview::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), var(--accent), var(--success));
        }

        .id-card-preview:hover {
            border-color: var(--primary-light);
            transform: translateY(-2px);
            box-shadow: var(--shadow-sm);
        }

        .student-image-container {
            position: relative;
            margin-bottom: 20px;
            text-align: center;
        }

        .student-image {
            width: 150px;
            height: 180px;
            border-radius: 8px;
            border: 3px solid var(--primary);
            object-fit: cover;
            transition: var(--transition);
            box-shadow: var(--shadow-md);
        }

        .student-image:hover {
            transform: scale(1.05);
            border-color: var(--accent);
            box-shadow: var(--shadow-lg);
        }

        .student-info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }

        .info-item {
            background: white;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            padding: 12px 15px;
            transition: var(--transition);
        }

        .info-item:hover {
            border-color: var(--primary-light);
            transform: translateY(-2px);
            box-shadow: var(--shadow-sm);
        }

        .info-label {
            font-size: 0.8rem;
            color: var(--gray);
            margin-bottom: 5px;
            font-weight: 500;
        }

        .info-value {
            font-size: 0.9rem;
            color: var(--dark);
            font-weight: 600;
        }

        .info-value.highlight {
            color: var(--primary);
        }

        .info-value.success {
            color: var(--success);
        }

        .info-value.danger {
            color: var(--danger);
        }

        /* Card Actions */
        .card-actions {
            display: flex;
            gap: 15px;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #e9ecef;
        }

        .btn-print {
            background: linear-gradient(135deg, var(--warning) 0%, #e67e22 100%);
            border: none;
            color: white;
            padding: 12px 25px;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            position: relative;
            overflow: hidden;
        }

        .btn-print::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.6s ease;
        }

        .btn-print:hover::before {
            left: 100%;
        }

        .btn-print:hover {
            background: linear-gradient(135deg, #e67e22 0%, var(--warning) 100%);
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 8px 25px rgba(248, 150, 30, 0.3);
            text-decoration: none;
            color: white;
        }

        /* Status Badges */
        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .status-active {
            background: rgba(76, 201, 240, 0.15);
            color: var(--success);
            border: 1px solid rgba(76, 201, 240, 0.3);
        }

        .status-inactive {
            background: rgba(239, 35, 60, 0.15);
            color: var(--danger);
            border: 1px solid rgba(239, 35, 60, 0.3);
        }

        .status-pending {
            background: rgba(248, 150, 30, 0.15);
            color: var(--warning);
            border: 1px solid rgba(248, 150, 30, 0.3);
        }

        /* Error and Success Messages */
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

        /* No Data State */
        .no-data-state {
            text-align: center;
            padding: 60px 20px;
            background: #f8f9fa;
            border-radius: 12px;
            border: 2px dashed #e9ecef;
            margin: 20px 0;
        }

        .no-data-icon {
            font-size: 64px;
            color: var(--gray);
            opacity: 0.5;
            margin-bottom: 15px;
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
            .student-info-grid {
                grid-template-columns: 1fr;
            }
            .card-actions {
                flex-direction: column;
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
            .id-card-content {
                padding: 20px;
            }
            .student-image {
                width: 120px;
                height: 150px;
            }
        }

        /* Loading State */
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

        /* Ensure that the demo table scrolls */
        th, td {
            white-space: nowrap;
        }

        th input {
            width: 90%;
        }
    </style>

    <div class="container-fluid py-4">
        <!-- Modern Header Section -->
        <div class="modern-header" data-aos="fade-down">
            <div class="header-content">
                <div class="page-title-section">
                    <h4>Student ID Card</h4>
                    <p class="page-subtitle">Issue student ID cards and manage card issuing history</p>
                </div>
                <div class="breadcrumb-section">
                    <nav class="modern-breadcrumb">
                        <a href="{{ route('dashboard') }}" class="breadcrumb-item">
                            <i class="material-icons-round">home</i>
                            <span>Home</span>
                        </a>
                        <span class="breadcrumb-separator">/</span>
                        <span class="breadcrumb-item active">Student ID Card</span>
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
                        <p class="card-subtitle-modern">Find student by ID to view and generate ID card</p>
                    </div>
                </div>
            </div>

            <div class="card-body-modern">
                <div class="row align-items-end">
                    <div class="col-md-6">
                        <div class="form-group-modern">
                            <label class="form-label-modern">Student ID</label>
                            <input type="text" class="form-control-modern" id="search_student_id" name="search_student" placeholder="Enter Student ID">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group-modern">
                            <button id="searchBtn" type="button" class="btn-modern">
                                <i class="material-icons-round">search</i>
                                Search Student
                            </button>
                        </div>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-md-12">
                        <div class="info-item" style="background: rgba(76, 201, 240, 0.1); border-color: rgba(76, 201, 240, 0.3);">
                            <div class="info-label">
                                <i class="material-icons-round" style="font-size: 16px; vertical-align: middle; margin-right: 5px;">info</i>
                                Instructions
                            </div>
                            <div class="info-value" style="font-size: 0.85rem; color: var(--gray);">
                                Enter student ID and press Search or press Enter key to find student details and generate ID card.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Student ID Card Display Area -->
        <div class="student_card_cshow" data-aos="fade-up">
            <!-- Content will be loaded dynamically via AJAX -->
            <div class="no-data-state">
                <i class="material-icons-round no-data-icon">badge</i>
                <h4 style="color: var(--gray); margin: 0 0 10px 0;">No Student Selected</h4>
                <p style="color: var(--gray); margin: 0;">Search for a student to display their ID card information.</p>
            </div>
        </div>
    </div>

@endsection

@section('script')
    <!-- External Script Libraries -->
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.js"></script>
    <script src="https://cdn.datatables.net/fixedcolumns/5.0.4/js/dataTables.fixedColumns.js"></script>
    <script src="{{ asset('public/assets/node_modules/sweetalert2/dist/sweetalert2.min.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


    <script>
        // Initialize when DOM is fully loaded
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize AOS (Animate On Scroll)
            AOS.init({
                duration: 800,
                easing: 'ease-in-out',
                once: true
            });

            // Enhanced search functionality with visual feedback
            const searchBtn = document.getElementById('searchBtn');
            const searchInput = document.getElementById('search_student_id');

            if (searchBtn) {
                searchBtn.addEventListener('click', function() {
                    const searchValue = searchInput.value.trim();
                    if (searchValue.length > 0) {
                        this.classList.add('animate-pulse');
                        performStudentSearch(searchValue);
                        setTimeout(() => {
                            this.classList.remove('animate-pulse');
                        }, 1000);
                    } else {
                        showToast('Please enter a student ID', 'warning');
                        searchInput.focus();
                    }
                });
            }

            // Enter key support for search
            if (searchInput) {
                searchInput.addEventListener('keydown', function(e) {
                    if (e.keyCode === 13) {
                        const searchValue = this.value.trim();
                        if (searchValue.length > 0) {
                            performStudentSearch(searchValue);
                        } else {
                            showToast('Please enter a student ID', 'warning');
                        }
                    }
                });
            }

            // Card hover effects
            const cards = document.querySelectorAll('.search-card, .id-card-container');
            cards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-5px) scale(1.01)';
                });

                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0) scale(1)';
                });
            });

            /**
             * Perform student search via AJAX
             * @param {string} searchValue - Student ID to search for
             */
            function performStudentSearch(searchValue) {
                const displayArea = document.querySelector('.student_card_cshow');
                
                // Show loading state
                displayArea.innerHTML = `
                    <div class="id-card-container loading">
                        <div class="id-card-content">
                            <div style="text-align: center; padding: 40px;">
                                <i class="material-icons-round" style="font-size: 48px; color: var(--primary); margin-bottom: 15px;">hourglass_empty</i>
                                <h4 style="color: var(--dark); margin: 0 0 10px 0;">Searching Student</h4>
                                <p style="color: var(--gray); margin: 0;">Please wait while we retrieve student information...</p>
                            </div>
                        </div>
                    </div>
                `;

                $.ajax({
                    url: "{{ route('student-search-name-code-id-card') }}",
                    type: "GET",
                    data: {
                        data: searchValue
                    },
                    success: function(response) {
                        displayArea.innerHTML = response;
                        
                        // Re-initialize animations for dynamically loaded content
                        AOS.refresh();
                        
                        // Add hover effects to new cards
                        const newCards = displayArea.querySelectorAll('.id-card-container, .info-item');
                        newCards.forEach(card => {
                            card.addEventListener('mouseenter', function() {
                                this.style.transform = 'translateY(-2px)';
                            });
                            card.addEventListener('mouseleave', function() {
                                this.style.transform = 'translateY(0)';
                            });
                        });
                    },
                    error: function(xhr, status, error) {
                        console.error('Search error:', error);
                        displayArea.innerHTML = `
                            <div class="id-card-container">
                                <div class="id-card-content">
                                    <div class="no-data-state">
                                        <i class="material-icons-round no-data-icon" style="color: var(--danger);">error</i>
                                        <h4 style="color: var(--danger); margin: 0 0 10px 0;">Search Failed</h4>
                                        <p style="color: var(--gray); margin: 0;">Unable to retrieve student information. Please try again.</p>
                                        <button class="btn-modern mt-3" onclick="retrySearch()">
                                            <i class="material-icons-round">refresh</i>
                                            Retry Search
                                        </button>
                                    </div>
                                </div>
                            </div>
                        `;
                        showToast('Error searching for student', 'error');
                    }
                });
            }

            /**
             * Show toast notification
             * @param {string} message - Message to display
             * @param {string} type - Type of toast (success, error, warning, info)
             */
            function showToast(message, type = 'info') {
                if (typeof toastr !== 'undefined') {
                    const config = {
                        closeButton: true,
                        progressBar: true,
                        positionClass: 'toast-top-right',
                        timeOut: 5000
                    };

                    switch (type) {
                        case 'success':
                            toastr.success(message, 'Success', config);
                            break;
                        case 'error':
                            toastr.error(message, 'Error', config);
                            break;
                        case 'warning':
                            toastr.warning(message, 'Warning', config);
                            break;
                        default:
                            toastr.info(message, 'Information', config);
                    }
                } else {
                    console.log(`${type.toUpperCase()}: ${message}`);
                }
            }

            // Global function for retry search
            window.retrySearch = function() {
                const searchValue = document.getElementById('search_student_id').value.trim();
                if (searchValue.length > 0) {
                    performStudentSearch(searchValue);
                } else {
                    showToast('Please enter a student ID first', 'warning');
                }
            };
        });

        // jQuery Document Ready Function
        $(document).ready(function() {
            // Auto-hide alerts
            setTimeout(function() {
                $('.alert, .alert-success, .alert-danger, .alert-warning, .alert-info')
                    .slideUp(600, function() {
                        $(this).remove();
                    });
            }, 20000);

            // Enhanced form validation
            $('#search_student_id').on('input', function() {
                const value = $(this).val().trim();
                if (value.length > 0) {
                    $(this).removeClass('error').addClass('valid');
                } else {
                    $(this).removeClass('valid');
                }
            });

            // Print card functionality (will be available after AJAX load)
            $(document).on('click', '#print_btn', function(e) {
                e.preventDefault();
                const printUrl = $(this).attr('href');
                
                if (printUrl) {
                    // Show print confirmation with animation
                    const printBtn = $(this);
                    const originalHTML = printBtn.html();
                    
                    printBtn.html('<i class="material-icons-round">print</i> Generating...');
                    printBtn.addClass('animate-pulse');
                    
                    setTimeout(() => {
                        window.open(printUrl, '_blank');
                        printBtn.html(originalHTML);
                        printBtn.removeClass('animate-pulse');
                    }, 1000);
                }
            });

            // RFID form submission (will be available after AJAX load)
            $(document).on('submit', '#rfidForm', function(e) {
                e.preventDefault();
                
                const form = $(this);
                const submitBtn = form.find('button[type="submit"]');
                const originalHTML = submitBtn.html();
                
                // Show loading state
                submitBtn.html('<i class="material-icons-round">hourglass_empty</i> Updating...');
                submitBtn.prop('disabled', true);
                
                // Simulate form submission (replace with actual AJAX call)
                setTimeout(() => {
                    submitBtn.html('<i class="material-icons-round">check_circle</i> Updated');
                    submitBtn.removeClass('btn-modern').addClass('btn-print');
                    
                    setTimeout(() => {
                        submitBtn.html(originalHTML);
                        submitBtn.prop('disabled', false);
                        submitBtn.removeClass('btn-print').addClass('btn-modern');
                    }, 2000);
                }, 1500);
            });

            // Enhanced image loading with error handling
            $(document).on('error', '.student-image', function() {
                $(this).attr('src', '{{ asset("public/assets/images/blank-profile.png") }}');
                $(this).css('opacity', '0.7');
            });

            // Add smooth scrolling to search results
            $(document).on('click', '#searchBtn, #search_student_id', function() {
                $('html, body').animate({
                    scrollTop: $('.student_card_cshow').offset().top - 100
                }, 800);
            });
        });

        // Global function for form test (from original code)
    function formTest() {
    var selectedStdId = $('#search_student_id').val();
    var rfid_num = $('#rfid_num').val();
    var issued_status = $('#issued_status').val();
    var duplicat_card_status = $('#duplicat_card_status').val();

    // SweetAlert2 confirmation dialog
    Swal.fire({
        title: 'Confirm Update',
        text: 'Are you sure you want to update the card status?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#4361ee',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, update it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            performStatusUpdate(selectedStdId, rfid_num, issued_status, duplicat_card_status);
        }
    });
}


        /**
         * Perform status update via AJAX
         */
        function performStatusUpdate(studentId, rfidNum, issuedStatus, duplicateStatus) {
            $.ajax({
                url: '{{ route('student-card-rfid-post') }}',
                type: 'POST',
                data: {
                    "_token": "{{ csrf_token() }}",
                    search_std_id: studentId,
                    rfid_num: rfidNum,
                    issued_status: issuedStatus,
                    duplicat_card_status: duplicateStatus
                },
                success: function(data) {
                    // Show success message
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            title: 'Success!',
                            text: 'Card status updated successfully',
                            icon: 'success',
                            confirmButtonColor: '#4361ee'
                        });
                    } else {
                        alert('Status updated successfully!');
                    }
                    
                    // Refresh the student card display
                    const searchValue = document.getElementById('search_student_id').value;
                    if (searchValue) {
                        document.getElementById('searchBtn').click();
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Update error:', error);
                    
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            title: 'Error!',
                            text: 'Failed to update card status',
                            icon: 'error',
                            confirmButtonColor: '#ef233c'
                        });
                    } else {
                        alert('Error updating status!');
                    }
                }
            });
        }
    </script>
@endsection