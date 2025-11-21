@extends('layout.main')
@section('title', 'Student Receivable Reports')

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
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">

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
            --teal: #00C292;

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
            background: linear-gradient(135deg, var(--accent) 0%, var(--primary-light) 100%);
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
            /* background: linear-gradient(135deg, var(--teal) 0%, var(--accent) 100%); */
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
            /* background: linear-gradient(135deg, var(--teal) 0%, var(--primary) 100%); */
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
            box-shadow: 0 0 0 3px rgba(0, 194, 146, 0.1);
            outline: none;
            transform: translateY(-2px);
            background: linear-gradient(white, white) padding-box,
                        linear-gradient(135deg, var(--primary), var(--accent)) border-box;
            border: 2px solid transparent;
        }

        .form-control-modern:hover {
            border-color: var(--accent);
            transform: translateY(-1px);
        }

        .btn-modern {
            /* background: linear-gradient(135deg, var(--teal) 0%, var(--primary) 100%); */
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
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);

            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 8px 25px rgba(0, 194, 146, 0.3);
        }

        .btn-modern:active {
            transform: translateY(-1px) scale(1);
        }

        /* Form Grid */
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
            color: var(--accent);
            transform: translateX(5px);
        }

        /* Date Picker Styles */
        .date-picker-container {
            position: relative;
        }

        .date-picker-icon {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--primary);
            pointer-events: none;
        }

        /* Select2 Customization */
        .select2-container--default .select2-selection--single {
            border: 2px solid #e9ecef;
            border-radius: 8px;
            padding: 8px 15px;
            height: auto;
            transition: var(--transition);
        }

        .select2-container--default .select2-selection--single:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(0, 194, 146, 0.1);
        }

        .select2-container--default .select2-selection--single:hover {
            border-color: var(--primary);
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

        @keyframes shimmer {
            0% {
                transform: rotate(45deg) translateX(-100%);
            }
            100% {
                transform: rotate(45deg) translateX(100%);
            }
        }

        /* Loader Styles */
        .loader-container2 {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.9);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            opacity: 0;
            visibility: hidden;
            transition: var(--transition);
        }

        .loader-container2.active {
            opacity: 1;
            visibility: visible;
        }

        .loader2 {
            width: 50px;
            height: 50px;
            border: 4px solid #f3f3f3;
            border-top: 4px solid var(--primary);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .modern-header {
                padding: 20px;
            }

            .card-body-modern {
                padding: 20px;
            }

            .header-content {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
        }

        @media (max-width: 576px) {
            .modern-header {
                padding: 15px;
            }

            .card-body-modern {
                padding: 15px;
            }

            .btn-modern {
                padding: 10px 20px;
                font-size: 0.9rem;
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
        .stagger-animation > *:nth-child(6) { animation-delay: 0.6s; }
        .stagger-animation > *:nth-child(7) { animation-delay: 0.7s; }
        .stagger-animation > *:nth-child(8) { animation-delay: 0.8s; }

        /* Form Section Border Animation */
        .form-section-border {
            position: relative;
            border-radius: 16px;
            padding: 25px;
            background: white;
            box-shadow: var(--shadow-lg);
            transition: var(--transition);
            overflow: hidden;
        }

        .form-section-border::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--secondary), var(--primary), var(--accent));
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.6s ease;
        }

        .form-section-border:hover::before {
            transform: scaleX(1);
        }

        .form-section-border:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-xl);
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
                    <h4>Student Receivable Reports</h4>
                    <p class="page-subtitle">Generate comprehensive student receivable reports with advanced filtering options</p>
                </div>
                <div class="breadcrumb-section">
                    <nav class="modern-breadcrumb">
                        <a href="{{ route('dashboard') }}" class="breadcrumb-item">
                            <i class="material-icons-round">home</i>
                            <span>Home</span>
                        </a>
                        <span class="breadcrumb-separator">/</span>
                        <span class="breadcrumb-item">Accounts</span>
                        <span class="breadcrumb-separator">/</span>
                        <span class="breadcrumb-item active">Student Receivable Reports</span>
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
                        <i class="material-icons-round">analytics</i>
                    </div>
                    <div>
                        <h3 class="card-title-modern">Report Parameters</h3>
                        <p class="card-subtitle-modern">Configure filters to generate customized receivable reports</p>
                    </div>
                </div>
            </div>

            <div class="card-body-modern">
                <form method="GET" action="{{ route('studentReceivableReportspdf') }}" class="form pt-3" id="reportForm">
                    <input type="hidden" name="v_exchange_rate" value="100">
                    <input type="hidden" name="v_currency" value="All">

                    <div class="form-section-border">
                        <div class="row stagger-animation">
                            <!-- Date Range -->
                            <div class="col-md-2">
                                <div class="form-group-modern">
                                    <label for="from_date" class="form-label-modern">
                                        <i class="material-icons-round" style="font-size: 16px; vertical-align: middle;">calendar_today</i>
                                        From Date
                                    </label>
                                    <div class="date-picker-container">
                                        <input type="text" class="form-control-modern date" name="v_from_date"
                                            value="{{ $from_date != '' ? date('d-M-y', strtotime($from_date)) : date('d-M-y') }}"
                                            required>
                                        <i class="material-icons-round date-picker-icon">event</i>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group-modern">
                                    <label for="to_date" class="form-label-modern">
                                        <i class="material-icons-round" style="font-size: 16px; vertical-align: middle;">event</i>
                                        To Date
                                    </label>
                                    <div class="date-picker-container">
                                        <input type="text" class="form-control-modern date" name="v_to_date"
                                            value="{{ $to_date != '' ? date('d-M-y', strtotime($to_date)) : date('d-M-y') }}"
                                            required>
                                        <i class="material-icons-round date-picker-icon">event</i>
                                    </div>
                                </div>
                            </div>

                            <!-- Offering Type -->
                            <div class="col-md-2">
                                <div class="form-group-modern">
                                    <label for="offer_btn" class="form-label-modern">
                                        <i class="material-icons-round" style="font-size: 16px; vertical-align: middle;">school</i>
                                        Offering Type
                                    </label>
                                    <select class="form-control-modern select2" id="offer_btn" name="offer">
                                        <option value="">--- Select Offering Type ---</option>
                                        @foreach ($offer_type as $offer)
                                            <option value="{{ $offer->type1 }}"
                                                @if ($searchOfferType == $offer->type1) selected @endif>
                                                {{ $offer->type1 }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>

                            <!-- Project -->
                            <div class="col-md-3">
                                <div class="form-group-modern">
                                    <label for="project_id" class="form-label-modern">
                                        <i class="material-icons-round" style="font-size: 16px; vertical-align: middle;">business</i>
                                        Project
                                    </label>
                                    <select class="form-control-modern select2" required name="v_project_id" id="project_id">
                                        <option value="">--- Select Project ---</option>
                                        @foreach ($project as $projects)
                                            <option value="{{ $projects->project_id }}"
                                                @if ($searchProjectTerm == $projects->project_id) selected @endif>
                                                {{ $projects->project }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- Faculty -->
                            <div class="col-md-3">
                                <div class="form-group-modern">
                                    <label for="v_faculty_id" class="form-label-modern">
                                        <i class="material-icons-round" style="font-size: 16px; vertical-align: middle;">account_balance</i>
                                        Faculty
                                    </label>
                                    <select class="form-control-modern select2" required name="v_faculty_id" 
                                            onchange="getPrograms();" id="v_faculty_id">
                                        <option value="">--- Select Faculty ---</option>
                                        @foreach ($faculty as $faculty)
                                            <option value="{{ $faculty->faculty_id }}"
                                                @if ($searchFacultyTerm == $faculty->faculty_id) selected @endif>
                                                {{ $faculty->faculty }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- Program -->
                            <div class="col-md-2">
                                <div class="form-group-modern">
                                    <label for="program" class="form-label-modern">
                                        <i class="material-icons-round" style="font-size: 16px; vertical-align: middle;">menu_book</i>
                                        Program
                                    </label>
                                    <select class="form-control-modern select2" name="v_program_id" 
                                            onchange="getClassCode();" id="program">
                                        <option value="">--- Select Program ---</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Class Code -->
                            <div class="col-md-3">
                                <div class="form-group-modern">
                                    <label for="v_class_code" class="form-label-modern">
                                        <i class="material-icons-round" style="font-size: 16px; vertical-align: middle;">class</i>
                                        Class Code
                                    </label>
                                    <select class="form-control-modern select2" name="v_class_code" id="v_class_code">
                                        <option value="">--- Select Class Code ---</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Student Status -->
                            <div class="col-md-3">
                                <div class="form-group-modern">
                                    <label for="v_student_status" class="form-label-modern">
                                        <i class="material-icons-round" style="font-size: 16px; vertical-align: middle;">person</i>
                                        Student Status
                                    </label>
                                    <select class="form-control-modern select2" required name="v_student_status" id="v_student_status">
                                        <option value="All">All</option>
                                        <option value="Active" selected="selected">Active Only</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <div class="col-md-2 mt-4">
                                <div class="form-group-modern">
                                    <button type="submit" id="save" name="submitbtn" value="1" class="btn-modern">
                                        <i class="material-icons-round">play_arrow</i>
                                        Generate Report
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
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
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <script>
        // Initialize AOS
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true
        });

        function getPrograms() {
            $('#program').html('');
            let offer_btn = $('#offer_btn').val();
            let project_id = $('#project_id').val();
            let faculty_id = $('#v_faculty_id').val();

            $option = '<option selected disabled>-- Select Module --</option>';
            $.ajax({
                type: "POST",
                url: '{{ route('getstdprogram') }}',
                data: {
                    _token: "{{ csrf_token() }}",
                    offer_btn: offer_btn,
                    project_id: project_id,
                    faculty_id: faculty_id
                },
                beforeSend: function() {
                    $('#loader').addClass('active');
                },
                success: function(response) {
                    var html = '';
                    $("#program").empty();
                    $("#program").append("<option value=''>-- Select Program ---</option>");
                    $.each(response.response.data, function(i, v) {
                        $("#program").append("<option value='" + v.program_id + "'>" + v.program_name + "</option>");
                    });
                },
                complete: function() {
                    $('#loader').removeClass('active');
                }
            });
        }

        function getClassCode() {
            $('#v_class_code').html('');
            let project_id = $('#project_id').val();
            let faculty_id = $('#v_faculty_id').val();
            let program_id = $('#program').val();

            let $option = '<option selected disabled>-- Select Module --</option>';
            $.ajax({
                type: "POST",
                url: '{{ route('getstdclasscode') }}',
                data: {
                    _token: "{{ csrf_token() }}",
                    project_id: project_id,
                    faculty_id: faculty_id,
                    program_id: program_id
                },
                beforeSend: function() {
                    $('#loader').addClass('active');
                },
                success: function(response) {
                    $("#v_class_code").empty().append("<option value=''>-- Select Class Code ---</option>");
                    $.each(response.response.data, function(i, v) {
                        $("#v_class_code").append("<option value='" + v.class_code + "'>" + v.class_code + "</option>");
                    });
                },
                complete: function() {
                    $('#loader').removeClass('active');
                }
            });
        }

        $(document).ready(function() {
            // Initialize date pickers with enhanced styling
            $(".date").datepicker({
                dateFormat: "dd-M-yy",
                changeMonth: true,
                changeYear: true,
                beforeShow: function(input, inst) {
                    $(inst.dpDiv).addClass('modern-datepicker');
                }
            });

            // Form submission with loading animation
            $('#reportForm').submit(function(e) {
                $('#loader').addClass('active');
                
                // Simulate loading for demo (remove in production)
                setTimeout(() => {
                    $('#loader').removeClass('active');
                }, 2000);
            });

            // Enhanced select2 initialization
            $('.select2').select2({
                width: '100%',
                theme: 'bootstrap4',
                placeholder: function() {
                    $(this).data('placeholder');
                }
            });

            // Add hover effects to form elements
            $('.form-control-modern').hover(
                function() {
                    $(this).addClass('hover-glow');
                },
                function() {
                    $(this).removeClass('hover-glow');
                }
            );

            // Toastr configuration
            toastr.options = {
                "closeButton": true,
                "progressBar": true,
                "positionClass": "toast-top-right",
                "timeOut": "5000"
            };

            // Auto-hide alerts
            setTimeout(function() {
                $('.alert').slideUp(600, function() {
                    $(this).remove();
                });
            }, 8000);
        });
    </script>
@endsection