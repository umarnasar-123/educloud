@extends('layout.main')
@section('title', 'Attendance Report')

@section('main')
    @php
        // Database queries with fetchLowercaseResults
        if (isset($semesters)) {
            $semesters = fetchLowercaseResults($semesters);
        }
    @endphp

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

        .form-label-modern {
            font-weight: 500;
            color: var(--dark);
            margin-bottom: 8px;
            display: block;
            font-size: 0.9rem;
            transition: var(--transition);
        }

        .form-group-modern {
            margin-bottom: 25px;
            position: relative;
            animation: slideInUp 0.5s ease-out;
        }

        .form-group-modern:focus-within .form-label-modern {
            color: var(--primary);
            transform: translateX(5px);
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

        .btn-modern:disabled {
            background: var(--gray);
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .btn-modern:disabled:hover {
            background: var(--gray);
            transform: none;
            box-shadow: none;
        }

        /* Progress Bar Styles */
        .progress-modern {
            height: 12px;
            border-radius: 10px;
            background: #e9ecef;
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            margin: 20px 0;
        }

        .progress-bar-modern {
            height: 100%;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
            transition: width 0.6s ease;
            position: relative;
            overflow: hidden;
        }

        .progress-bar-modern::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
            animation: shimmer 2s infinite;
        }

        /* Warning Text */
        .warning-text {
            color: var(--danger);
            font-weight: 500;
            padding: 12px 16px;
            background: rgba(239, 35, 60, 0.1);
            border-radius: 8px;
            border-left: 4px solid var(--danger);
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 20px 0;
            animation: pulse 2s infinite;
        }

        /* Info Card */
        .info-card {
            background: linear-gradient(135deg, #f8f9ff 0%, #e9ecef 100%);
            border-radius: 12px;
            padding: 20px;
            margin: 20px 0;
            border-left: 4px solid var(--primary);
        }

        .info-card p {
            margin: 0;
            color: var(--dark);
            font-weight: 500;
        }

        /* Loader */
        .loader-modern {
            display: none;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            border: 8px solid #f3f3f3;
            border-top: 8px solid var(--primary);
            border-radius: 50%;
            width: 80px;
            height: 80px;
            animation: spin 1.5s linear infinite;
            z-index: 9999;
            box-shadow: var(--shadow-lg);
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

        @keyframes spin {
            0% { transform: translate(-50%, -50%) rotate(0deg); }
            100% { transform: translate(-50%, -50%) rotate(360deg); }
        }

        @keyframes shimmer {
            0% { left: -100%; }
            100% { left: 100%; }
        }

        @keyframes pulse {
            0% { opacity: 1; }
            50% { opacity: 0.7; }
            100% { opacity: 1; }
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

        /* Form Grid */
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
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
        }

        .alert-danger-modern {
            background: linear-gradient(135deg, var(--danger) 0%, #c53030 100%);
            color: white;
            padding: 20px;
            border-radius: 12px;
            margin: 20px 0;
            border: none;
            animation: pulse 0.6s ease-out;
            box-shadow: 0 4px 15px rgba(239, 35, 60, 0.3);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .modern-breadcrumb {
                flex-wrap: wrap;
            }

            .card-body-modern {
                padding: 20px;
            }
        }

        @media (max-width: 576px) {
            .modern-header {
                padding: 20px;
            }

            .card-header-modern {
                padding: 15px 20px;
            }

            .btn-modern {
                padding: 10px 20px;
                font-size: 0.9rem;
            }
        }
    </style>

    <div class="container-fluid py-4">
        <!-- Modern Header Section -->
        <div class="modern-header" data-aos="fade-down">
            <div class="header-content">
                <div class="page-title-section">
                    <h4>Attendance Report</h4>
                    <p class="page-subtitle">Generate comprehensive attendance reports and export data</p>
                </div>
                <div class="breadcrumb-section">
                    <nav class="modern-breadcrumb">
                        <a href="{{ route('dashboard') }}" class="breadcrumb-item">
                            <i class="material-icons-round">home</i>
                            <span>Home</span>
                        </a>
                        <span class="breadcrumb-separator">/</span>
                        <span class="breadcrumb-item active">Attendance Report</span>
                    </nav>
                </div>
            </div>
        </div>

        <!-- Alert Messages -->
        <div class="row">
            <div class="col-12">
                @if (session()->has('success'))
                    <div class="alert-success-modern" data-aos="fade-down">
                        <i class="material-icons-round">check_circle</i>
                        {{ session()->get('success') }}
                    </div>
                @endif

                @if (session()->has('errors'))
                    <div class="alert-danger-modern" data-aos="fade-down">
                        <i class="material-icons-round">error</i>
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
                        <h3 class="card-title-modern">Attendance Search</h3>
                        <p class="card-subtitle-modern">Generate detailed attendance reports by date range and semester</p>
                    </div>
                </div>
            </div>

            <div class="card-body-modern">
                <!-- Info Card -->
                <div class="info-card" data-aos="fade-up">
                    <p>
                        <i class="material-icons-round" style="color: var(--primary); vertical-align: middle;">info</i>
                        Use this page to search and export comprehensive attendance records for analysis and reporting.
                    </p>
                </div>

                <form id="attendanceForm" action="{{ route('attendance.export') }}" method="POST" data-aos="fade-up">
                    @csrf

                    <div class="form-grid">
                        <div class="form-group-modern">
                            <label for="from_date" class="form-label-modern">
                                <i class="material-icons-round" style="font-size: 18px; vertical-align: middle;">date_range</i>
                                From Date
                            </label>
                            <input type="date" name="from_date" class="form-control-modern" required>
                        </div>

                        <div class="form-group-modern">
                            <label for="to_date" class="form-label-modern">
                                <i class="material-icons-round" style="font-size: 18px; vertical-align: middle;">date_range</i>
                                To Date
                            </label>
                            <input type="date" name="to_date" class="form-control-modern" required>
                        </div>

                        <div class="form-group-modern">
                            <label for="semester_id" class="form-label-modern">
                                <i class="material-icons-round" style="font-size: 18px; vertical-align: middle;">school</i>
                                Academic Year
                            </label>
                            <select name="semester_id" class="form-control-modern" required>
                                <option value="">Select Academic Year</option>
                                @foreach($semesters as $semester)
                                    <option value="{{ $semester->semester_id }}">{{ $semester->semester_name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Warning Text -->
                    <div class="warning-text" data-aos="fade-up">
                        <i class="material-icons-round">warning</i>
                        Export process may take 45 to 90 seconds to complete. Please be patient during download.
                    </div>

                    <!-- Submit Button -->
                    <div class="form-group-modern" data-aos="fade-up">
                        <button class="btn-modern" type="submit" id="exportBtn">
                            <i class="material-icons-round">download</i>
                            Export Attendance Report
                        </button>
                    </div>
                </form>

                <!-- Progress Container -->
                <div id="progressContainer" style="display:none;" data-aos="fade-up">
                    <div class="form-group-modern">
                        <label class="form-label-modern">Export Progress</label>
                        <div class="progress-modern">
                            <div id="progressBar" class="progress-bar-modern" role="progressbar" style="width: 0%;"></div>
                        </div>
                        <div style="text-align: center; margin-top: 10px; font-weight: 500; color: var(--primary);">
                            <span id="progressText">0%</span>
                        </div>
                    </div>

                    <div style="text-align: center; color: var(--gray); font-size: 0.9rem; margin-top: 15px;">
                        <i class="material-icons-round" style="font-size: 16px; vertical-align: middle;">info</i>
                        Preparing your report. Please don't close this window...
                    </div>
                </div>

                <!-- Success Message -->
                <div id="successMessage" style="display: none;" class="alert-success-modern" data-aos="fade-up">
                    <i class="material-icons-round">check_circle</i>
                    Report generated successfully! Your download will start automatically.
                </div>
            </div>
        </div>

        <!-- Modern Loader -->
        <div class="loader-modern" id="modernLoader"></div>
    </div>
@endsection

@section('script')
    <!-- External Script Libraries -->
    <script src="{{ asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/sweetalert2/dist/sweetalert2.min.js') }}"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <!-- Additional Scripts -->
    <script src="{{ asset('/public/assets/node_modules/popper/popper.min.js') }}"></script>
    <script src="{{ asset('/public/assets/node_modules/bootstrap/dist/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/clockpicker/dist/jquery-clockpicker.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/icheck/icheck.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/icheck/icheck.init.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/moment/moment.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/bootstrap-datepicker/bootstrap-datepicker.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/timepicker/bootstrap-timepicker.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/bootstrap-daterangepicker/daterangepicker.js') }}"></script>

    <!-- DataTables Extensions -->
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
    <script src="https://cdn.datatables.net/searchbuilder/1.6.0/js/dataTables.searchBuilder.min.js"></script>
    <script src="https://cdn.datatables.net/datetime/1.5.1/js/dataTables.dateTime.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.colVis.min.js"></script>
    <script src="https://cdn.datatables.net/searchpanes/2.3.3/js/dataTables.searchPanes.js"></script>
    <script src="https://cdn.datatables.net/searchbuilder/1.8.1/js/dataTables.searchBuilder.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/searchpanes/2.2.0/js/dataTables.searchPanes.min.js"></script>
    <script src="https://cdn.datatables.net/select/2.1.0/js/select.dataTables.js"></script>

    <script>
        // Initialize AOS
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true
        });

        // Form submission with enhanced progress tracking
        document.getElementById('attendanceForm').addEventListener('submit', function(event) {
            event.preventDefault();

            const formData = new FormData(this);
            const progressContainer = document.getElementById('progressContainer');
            const progressBar = document.getElementById('progressBar');
            const progressText = document.getElementById('progressText');
            const exportBtn = document.getElementById('exportBtn');
            const loader = document.getElementById('modernLoader');
            const successMessage = document.getElementById('successMessage');

            // Show progress and loader
            progressContainer.style.display = 'block';
            loader.style.display = 'block';
            exportBtn.disabled = true;
            exportBtn.innerHTML = '<i class="material-icons-round">hourglass_empty</i> Processing...';
            successMessage.style.display = 'none';

            // Reset progress
            progressBar.style.width = '0%';
            progressText.textContent = '0%';

            // Simulate progress updates
            let progress = 0;
            const progressInterval = setInterval(() => {
                if (progress < 90) {
                    progress += Math.random() * 10;
                    if (progress > 90) progress = 90;

                    progressBar.style.width = progress + '%';
                    progressText.textContent = Math.round(progress) + '%';
                }
            }, 800);

            // Make the actual API request
            fetch(this.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => {
                clearInterval(progressInterval);

                if (response.ok) {
                    // Complete the progress
                    progressBar.style.width = '100%';
                    progressText.textContent = '100%';

                    return response.blob();
                }
                throw new Error('Network response was not ok.');
            })
            .then(blob => {
                // Hide loader and show success
                loader.style.display = 'none';
                successMessage.style.display = 'block';

                // Create download link
                const url = window.URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = 'attendance_report_' + new Date().toISOString().split('T')[0] + '.xlsx';
                document.body.appendChild(a);
                a.click();
                document.body.removeChild(a);
                window.URL.revokeObjectURL(url);

                // Reset form after successful download
                setTimeout(() => {
                    progressContainer.style.display = 'none';
                    exportBtn.disabled = false;
                    exportBtn.innerHTML = '<i class="material-icons-round">download</i> Export Attendance Report';
                    successMessage.style.display = 'none';
                }, 3000);

                // ✅ Modern Success Alert
                Swal.fire({
                    icon: 'success',
                    title: 'Report Generated!',
                    html: `<div style="font-size:16px;">Attendance report has been generated successfully.</div>`,
                    confirmButtonText: 'OK',
                    heightAuto: false
                });

            })
            .catch(error => {
                console.error('Error:', error);
                clearInterval(progressInterval);

                loader.style.display = 'none';
                progressContainer.style.display = 'none';
                exportBtn.disabled = false;
                exportBtn.innerHTML = '<i class="material-icons-round">download</i> Export Attendance Report';

                // ✅ Modern Error Alert
                Swal.fire({
                    icon: 'error',
                    title: 'Export Failed!',
                    html: `<div style="
                            background:#ffe6e6;
                            padding:12px;
                            border-left:4px solid #d9534f;
                            border-radius:4px;
                            text-align:left;
                            font-size:14px;
                        ">
                        There was an error generating the report. Please try again.
                    </div>`,
                    confirmButtonText: 'Close',
                    heightAuto: false
                });
            });
        });

        // Date validation
        document.addEventListener('DOMContentLoaded', function() {
            const fromDateInput = document.querySelector('input[name="from_date"]');
            const toDateInput = document.querySelector('input[name="to_date"]');

            const today = new Date().toISOString().split('T')[0];
            toDateInput.value = today;

            const thirtyDaysAgo = new Date();
            thirtyDaysAgo.setDate(thirtyDaysAgo.getDate() - 30);
            fromDateInput.value = thirtyDaysAgo.toISOString().split('T')[0];

            fromDateInput.addEventListener('change', function() {
                if (toDateInput.value && this.value > toDateInput.value) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Date Validation',
                        html: 'From date cannot be after To date.',
                        confirmButtonText: 'OK',
                        heightAuto: false
                    });
                    this.value = toDateInput.value;
                }
            });

            toDateInput.addEventListener('change', function() {
                if (fromDateInput.value && this.value < fromDateInput.value) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Date Validation',
                        html: 'To date cannot be before From date.',
                        confirmButtonText: 'OK',
                        heightAuto: false
                    });
                    this.value = fromDateInput.value;
                }
            });
        });

        // Additional initialization for date pickers if needed
        $(document).ready(function() {
            $('.singledate1').daterangepicker({
                singleDatePicker: true,
                showDropdowns: true,
                dateFormat: 'mm/dd/yy'
            });

            $('.singledate2').daterangepicker({
                singleDatePicker: true,
                showDropdowns: true
            });
        });
    </script>
@endsection

