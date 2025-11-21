@extends('layout.main')
@section('title', 'Batch Wise Fee Package')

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
            border-radius: 12px;
            padding: 14px 18px;
            transition: var(--transition);
            font-size: 1rem;
            width: 100%;
            background: white;
            position: relative;
            font-family: 'Poppins', sans-serif;
        }

        .form-control-modern:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(67, 97, 238, 0.1);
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
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 10px;
            display: block;
            font-size: 1rem;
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
            border-radius: 16px;
            overflow: hidden;
            box-shadow: var(--shadow-lg);
            transition: var(--transition);
        }

        .table-modern:hover {
            box-shadow: var(--shadow-xl);
            transform: translateY(-2px);
        }

        .table-modern th {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
            padding: 18px 16px;
            font-weight: 600;
            text-align: left;
            font-size: 0.9rem;
            position: relative;
            overflow: hidden;
            border: none;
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
            padding: 16px;
            border-bottom: 1px solid #f0f2ff;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            border: none;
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
            text-transform: uppercase;
            transition: var(--transition);
        }

        .badge-success {
            background: linear-gradient(135deg, var(--success) 0%, #00a8cc 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(76, 201, 240, 0.3);
        }

        .badge-warning {
            background: linear-gradient(135deg, var(--warning) 0%, #e67e22 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(248, 150, 30, 0.3);
        }

        .badge-cyan {
            background: linear-gradient(135deg, var(--success) 0%, #00a8cc 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(76, 201, 240, 0.3);
        }

        /* Button Styles */
        .btn-modern {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            border: none;
            color: white;
            padding: 14px 32px;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            position: relative;
            overflow: hidden;
            font-family: 'Poppins', sans-serif;
            text-decoration: none;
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
            text-decoration: none;
            color: white;
        }

        .btn-modern:active {
            transform: translateY(-1px) scale(1);
        }

        /* Alert Styles */
        .alert-success {
            background: linear-gradient(135deg, var(--success) 0%, #00a8cc 100%);
            color: white;
            padding: 20px 25px;
            border-radius: 16px;
            margin: 20px 0;
            border: none;
            animation: bounceIn 0.6s ease-out;
            box-shadow: 0 4px 15px rgba(76, 201, 240, 0.3);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .alert-success i {
            font-size: 1.5rem;
        }

        /* Loader Styles */
        .loader-container2 {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(8px);
            z-index: 9999;
            align-items: center;
            justify-content: center;
        }

        .loader2 {
            width: 80px;
            height: 80px;
            border: 4px solid rgba(255, 255, 255, 0.3);
            border-top: 4px solid var(--primary);
            border-radius: 50%;
            animation: spin 1.5s linear infinite;
            box-shadow: 0 8px 32px rgba(67, 97, 238, 0.3);
        }

        .showloader {
            display: flex !important;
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

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }
            100% {
                transform: rotate(360deg);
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

            .table-modern {
                font-size: 0.8rem;
            }

            .table-modern th,
            .table-modern td {
                padding: 12px 8px;
            }
        }

        @media (max-width: 576px) {
            .page-title-section h4 {
                font-size: 1.4rem;
            }

            .btn-modern {
                padding: 12px 24px;
                font-size: 0.9rem;
            }

            .form-control-modern {
                padding: 12px 15px;
            }
        }

        /* Staggered Animations */
        .stagger-animation > * {
            opacity: 0;
            animation: fadeInUp 0.6s ease-out forwards;
        }

        .stagger-animation > *:nth-child(1) { animation-delay: 0.1s; }
        .stagger-animation > *:nth-child(2) { animation-delay: 0.2s; }
        .stagger-animation > *:nth-child(3) { animation-delay: 0.3s; }
        .stagger-animation > *:nth-child(4) { animation-delay: 0.4s; }
        .stagger-animation > *:nth-child(5) { animation-delay: 0.5s; }

        /* Link Styles */
        .table-link {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .table-link:hover {
            color: var(--secondary);
            transform: translateX(3px);
        }
    </style>

    <!-- Loader -->
    <div id="loader" class="loader-container2">
        <div class="loader2"></div>
    </div>

    <div class="container-fluid py-4">
        <!-- Modern Header Section -->
        <div class="modern-header" data-aos="fade-down">
            <div class="header-content">
                <div class="page-title-section">
                    <h4>Batch Wise Fee Package</h4>
                    <p class="page-subtitle">Search and manage fee packages by class code</p>
                </div>
                <div class="breadcrumb-section">
                    <nav class="modern-breadcrumb">
                        <a href="{{ route('dashboard') }}" class="breadcrumb-item">
                            <i class="material-icons-round">home</i>
                            <span>Home</span>
                        </a>
                        <span class="breadcrumb-separator">/</span>
                        <a href="#" class="breadcrumb-item">Accounts</a>
                        <span class="breadcrumb-separator">/</span>
                        <span class="breadcrumb-item active">Batch Wise Fee Package</span>
                    </nav>
                </div>
            </div>
        </div>

        <!-- Alert Messages -->
        <div class="row">
            <div class="col-12">
                @if (session()->has('status'))
                    <div class="alert-success" data-aos="fade-down">
                        <i class="material-icons-round">check_circle</i>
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
                        <h3 class="card-title-modern">Search Fee Packages</h3>
                        <p class="card-subtitle-modern">Find fee packages by Class Code ID</p>
                    </div>
                </div>
            </div>

            <div class="card-body-modern">
                <div class="row align-items-end stagger-animation">
                    <div class="col-md-8">
                        <div class="form-group-modern">
                            <label for="class_code_id" class="form-label-modern">
                                <i class="material-icons-round" style="vertical-align: middle; margin-right: 8px;">filter_list</i>
                                Search by Class Code ID
                            </label>
                            <input type="text" class="form-control-modern" name="class_code_id" id="class_code_id"
                                placeholder="Enter Class Code ID to search fee packages..." 
                                data-aos="fade-right" data-aos-delay="200">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group-modern" data-aos="fade-left" data-aos-delay="300">
                            <label class="form-label-modern" style="opacity: 0;">Action</label>
                            <button type="button" class="btn-modern w-100" id="search-btn">
                                <i class="material-icons-round">search</i>
                                Search Packages
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Results Card -->
        <div class="search-card" data-aos="fade-up" data-aos-delay="400">
            <div class="card-header-modern">
                <div class="card-header-content">
                    <div class="card-header-icon">
                        <i class="material-icons-round">receipt_long</i>
                    </div>
                    <div>
                        <h3 class="card-title-modern">Fee Package Results</h3>
                        <p class="card-subtitle-modern">View and manage batch fee packages</p>
                    </div>
                </div>
            </div>

            <div class="card-body-modern">
                <div class="table-responsive">
                    <table id="example23" class="table-modern" cellspacing="0" width="100%">
                        <thead>
                            <tr>
                                <th data-aos="fade-up" data-aos-delay="100">
                                    <div class="table-header-content">
                                        <i class="material-icons-round">fingerprint</i>
                                        ID
                                    </div>
                                </th>
                                <th data-aos="fade-up" data-aos-delay="150">
                                    <div class="table-header-content">
                                        <i class="material-icons-round">code</i>
                                        Class Code ID
                                    </div>
                                </th>
                                <th data-aos="fade-up" data-aos-delay="200">
                                    <div class="table-header-content">
                                        <i class="material-icons-round">school</i>
                                        Program
                                    </div>
                                </th>
                                <th data-aos="fade-up" data-aos-delay="250">
                                    <div class="table-header-content">
                                        <i class="material-icons-round">date_range</i>
                                        Semester
                                    </div>
                                </th>
                                <th data-aos="fade-up" data-aos-delay="300">
                                    <div class="table-header-content">
                                        <i class="material-icons-round">status</i>
                                        Status
                                    </div>
                                </th>
                                <th data-aos="fade-up" data-aos-delay="350">
                                    <div class="table-header-content">
                                        <i class="material-icons-round">business</i>
                                        Project
                                    </div>
                                </th>
                                <th data-aos="fade-up" data-aos-delay="400">
                                    <div class="table-header-content">
                                        <i class="material-icons-round">account_balance</i>
                                        Faculty
                                    </div>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Data will be populated dynamically -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('script')
    <script src="{{ asset('assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>

    <!-- Export functionality -->
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <script>
        $(document).ready(function() {
            // Initialize AOS
            AOS.init({
                duration: 800,
                easing: 'ease-in-out',
                once: true
            });

            // Initialize Toastr
            toastr.options = {
                "closeButton": true,
                "progressBar": true,
                "positionClass": "toast-top-right",
                "timeOut": "5000"
            };

            let typingTimer;
            let doneTypingInterval = 1000;

            // Initialize DataTable with enhanced styling
            var table = $('#example23').DataTable({
                dom: 'Bfrtip',
                order: [[0, 'desc']],
                responsive: true,
                language: {
                    emptyTable: '<div class="text-center py-4"><i class="material-icons-round text-gray" style="font-size: 48px;">inbox</i><h5 class="mt-2">No fee packages found</h5><p class="text-muted">Search for class codes to display fee packages</p></div>'
                },
                buttons: [
                    {
                        extend: 'csv',
                        className: 'btn-modern',
                        text: '<i class="material-icons-round">download</i> CSV'
                    },
                    {
                        extend: 'excel',
                        className: 'btn-modern',
                        text: '<i class="material-icons-round">download</i> Excel'
                    }
                ],
                initComplete: function() {
                    // Style export buttons
                    $('.dt-buttons .btn-modern').css({
                        'margin': '5px',
                        'padding': '10px 20px',
                        'font-size': '0.9rem'
                    });
                }
            });

            // Search functionality
            function performSearch() {
                var classcodeId = $('#class_code_id').val().trim();
                
                if (!classcodeId) {
                    toastr.warning('Please enter a Class Code ID to search');
                    return;
                }

                // Show loader
                $('#loader').addClass('showloader');

                $.ajax({
                    url: "{{ route('GetFeePackageRecords') }}",
                    method: 'POST',
                    data: {
                        class_code_id: classcodeId,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        $('#loader').removeClass('showloader');

                        if (response.status === 200 && response.fee_package_records.length > 0) {
                            table.clear();

                            response.fee_package_records.forEach(function(record, index) {
                                table.row.add([
                                    `<a href="/get-fee-package-records/details/${record.class_code_id}" target="_blank" class="table-link">
                                        <i class="material-icons-round" style="font-size: 16px;">open_in_new</i>
                                        <span class="badge-modern badge-cyan">${record.class_code_id}</span>
                                    </a>`,
                                    `<strong>${record.class_code || 'N/A'}</strong>`,
                                    record.program || 'N/A',
                                    record.semester_id || 'N/A',
                                    `<span class="badge-modern ${record.class_status === 'Completed' ? 'badge-success' : 'badge-warning'}">
                                        <i class="material-icons-round" style="font-size: 14px; vertical-align: middle;">
                                            ${record.class_status === 'Completed' ? 'check_circle' : 'pending'}
                                        </i>
                                        ${record.class_status}
                                    </span>`,
                                    record.project || 'N/A',
                                    record.faculty || 'N/A'
                                ]).draw();
                            });

                            // Add animation to new rows
                            setTimeout(() => {
                                $('.table-modern tbody tr').each(function(i) {
                                    $(this).attr('data-aos', 'fade-up');
                                    $(this).attr('data-aos-delay', i * 50);
                                });
                                AOS.refresh();
                            }, 100);

                            toastr.success(`Found ${response.fee_package_records.length} fee package(s)`);
                        } else {
                            table.clear().draw();
                            toastr.info('No fee packages found for the specified Class Code ID');
                        }
                    },
                    error: function(xhr, status, error) {
                        $('#loader').removeClass('showloader');
                        console.error('Search error:', error);
                        toastr.error('An error occurred while searching. Please try again.');
                    }
                });
            }

            // Search on button click
            $('#search-btn').on('click', function() {
                performSearch();
            });

            // Search on Enter key
            $('#class_code_id').on('keypress', function(e) {
                if (e.which === 13) {
                    performSearch();
                }
            });

            // Search on typing with delay
            $('#class_code_id').on('keyup', function() {
                clearTimeout(typingTimer);
                typingTimer = setTimeout(performSearch, doneTypingInterval);
            });

            // Clear timer on keydown
            $('#class_code_id').on('keydown', function() {
                clearTimeout(typingTimer);
            });

            // Add hover effects to table
            $('.table-modern').on('mouseenter', 'tbody tr', function() {
                $(this).css('transform', 'translateX(8px)');
            }).on('mouseleave', 'tbody tr', function() {
                $(this).css('transform', 'translateX(0)');
            });

            // Enhanced button hover effects
            $('.btn-modern').hover(
                function() {
                    $(this).css('transform', 'translateY(-3px) scale(1.02)');
                },
                function() {
                    $(this).css('transform', 'translateY(0) scale(1)');
                }
            );
        });
    </script>
@endsection