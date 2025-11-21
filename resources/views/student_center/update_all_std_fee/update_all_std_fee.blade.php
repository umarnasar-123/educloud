@extends('layout.main')
@section('title','Update All Student Fee Package')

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

        /* Form Card */
        .form-card {
            background: white;
            border-radius: 16px;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            margin-bottom: 30px;
            transition: var(--transition);
            border-left: 4px solid var(--primary);
            transform: translateY(0);
        }

        .form-card:hover {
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

        .form-card:hover .card-header-modern::before {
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

        .form-card:hover .card-header-icon {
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
            margin-bottom: 20px;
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

        .btn-success-modern {
            background: linear-gradient(135deg, var(--success) 0%, #00a8cc 100%);
        }

        .btn-success-modern:hover {
            background: linear-gradient(135deg, #00a8cc 0%, var(--success) 100%);
            box-shadow: 0 8px 25px rgba(76, 201, 240, 0.4);
        }

        /* Table Card */
        .table-card {
            background: white;
            border-radius: 16px;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            margin-bottom: 30px;
            transition: var(--transition);
            border-left: 4px solid var(--success);
            transform: translateY(0);
        }

        .table-card:hover {
            box-shadow: var(--shadow-xl);
            transform: translateY(-3px);
        }

        .table-header-modern {
            background: linear-gradient(135deg, var(--success) 0%, #00a8cc 100%);
            color: white;
            padding: 20px 25px;
            position: relative;
            overflow: hidden;
        }

        .table-header-modern::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.6s ease;
        }

        .table-card:hover .table-header-modern::before {
            left: 100%;
        }

        .table-container-modern {
            padding: 25px;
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

        /* Error Styling */
        label.error {
            color: var(--danger);
            font-size: 0.8rem;
            margin-top: 5px;
            display: flex;
            align-items: center;
            gap: 5px;
            animation: shake 0.3s ease-in-out;
        }

        .form-control-modern.error {
            border-color: var(--danger);
            background: rgba(239, 35, 60, 0.05);
            animation: shake 0.3s ease-in-out;
        }

        /* Loader */
        .loader-container2 {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 9999;
        }

        .loader2 {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            border: 4px solid #f3f3f3;
            border-top: 4px solid var(--primary);
            border-radius: 50%;
            width: 50px;
            height: 50px;
            animation: spin 2s linear infinite;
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

        @keyframes shake {
            0%, 100% {
                transform: translateX(0);
            }
            10%, 30%, 50%, 70%, 90% {
                transform: translateX(-5px);
            }
            20%, 40%, 60%, 80% {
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

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }
            100% {
                transform: rotate(360deg);
            }
        }

        /* Hide elements initially */
        .emp_list_tbl {
            display: none;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .card-body-modern {
                padding: 20px;
            }

            .table-container-modern {
                padding: 15px;
            }

            .table-modern {
                font-size: 0.8rem;
            }
        }

        @media (max-width: 576px) {
            .modern-header {
                padding: 20px;
            }

            .form-card {
                margin-bottom: 20px;
            }
        }

        /* Custom Select Styling */
        .select2-container--default .select2-selection--single {
            border: 2px solid #e9ecef;
            border-radius: 8px;
            padding: 8px 15px;
            height: auto;
            transition: var(--transition);
        }

        .select2-container--default .select2-selection--single:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
            outline: none;
        }

        .select2-container--default .select2-selection--single:hover {
            border-color: var(--primary-light);
        }

        /* Action Button Container */
        .action-container {
            padding: 20px 25px;
            background: #f8f9fa;
            border-top: 1px solid #e9ecef;
            position: relative;
            overflow: hidden;
        }

        .action-container::before {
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

        .table-card:hover .action-container::before {
            transform: scaleX(1);
        }
    </style>

    <div class="container-fluid py-4">
        <!-- Modern Header Section -->
        <div class="modern-header" data-aos="fade-down">
            <div class="header-content">
                <div class="page-title-section">
                    <h4>Update All Student Fee Package</h4>
                    <p class="page-subtitle">Bulk update fee packages for students by class and semester</p>
                </div>
                <div class="breadcrumb-section">
                    <nav class="modern-breadcrumb">
                        <a href="{{ route('dashboard') }}" class="breadcrumb-item">
                            <i class="material-icons-round">home</i>
                            <span>Home</span>
                        </a>
                        <span class="breadcrumb-separator">/</span>
                        <span class="breadcrumb-item active">Update All Student Fee Package</span>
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

        <!-- Loader -->
        <div id="loader" class="loader-container2">
            <div class="loader2"></div>
        </div>

        <!-- Form Card -->
        <div class="form-card" data-aos="fade-up">
            <div class="card-header-modern">
                <div class="card-header-content">
                    <div class="card-header-icon">
                        <i class="material-icons-round">account_balance_wallet</i>
                    </div>
                    <div>
                        <h3 class="card-title-modern">Fee Package Configuration</h3>
                        <p class="card-subtitle-modern">Select class and semesters to update fee packages</p>
                    </div>
                </div>
            </div>

            <div class="card-body-modern">
                <form class="form pt-3" id="stdformfeep" method="GET" enctype="multipart/form-data" action="">
                    <div class="row stagger-animation">
                        <div class="col-md-4">
                            <div class="form-group-modern">
                                <label for="class_code" class="form-label-modern">Select Class Code</label>
                                @php
                                    $get_class_code_list = DB::table('main_class_codes')
                                        ->join('semesters', 'main_class_codes.semester_id', '=', 'semesters.semester_id')
                                        ->select('main_class_codes.*','semesters.semester_name')
                                        ->orderby('main_class_codes.class_code_id','desc')->get();
                                    $get_class_code_list = fetchLowercaseResults($get_class_code_list);
                                @endphp
                                <select id="class_code" name="class_code" class="form-control-modern select2" required>
                                    <option value="">Choose Class Code</option>
                                    @foreach ($get_class_code_list as $clc)
                                        <option value="{{ $clc->class_code_id }}">{{ $clc->class_code }} ( Semester: {{ $clc->semester_name }} )</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group-modern">
                                <label for="semester_1" class="form-label-modern">Select Semester</label>
                                @php
                                    $get_semester_list = DB::table('semesters')->orderby('semester_id','asc')->get();
                                    $get_semester_list = fetchLowercaseResults($get_semester_list);
                                @endphp
                                <select id="semester_1" name="semester_1" class="form-control-modern" required>
                                    <option value="">Choose Semester</option>
                                    @foreach ($get_semester_list as $sm)
                                        <option value="{{ $sm->semester_id }}">{{ $sm->semester_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group-modern">
                                <label for="semester_2" class="form-label-modern">Select Semester (Optional)</label>
                                <select id="semester_2" name="semester_2" class="form-control-modern">
                                    <option value="">Choose Semester</option>
                                    @foreach ($get_semester_list as $sm)
                                        <option value="{{ $sm->semester_id }}">{{ $sm->semester_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="form-group-modern">
                                <label for="fee_per" class="form-label-modern">Percentage Increase</label>
                                <input class="form-control-modern" type="number" name="fee_per" id="fee_per" placeholder="Enter %">
                            </div>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-md-12">
                            <button id="submitBtn" type="button" class="btn-modern btn-success-modern">
                                <i class="material-icons-round">search</i>
                                Get Student List
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Results Table Card -->
        <div class="table-card emp_list_tbl" data-aos="fade-up">
            <div class="table-header-modern">
                <div class="card-header-content">
                    <div class="card-header-icon">
                        <i class="material-icons-round">groups</i>
                    </div>
                    <div>
                        <h3 class="card-title-modern">Student Fee Package Update Preview</h3>
                        <p class="card-subtitle-modern">Review fee changes before applying updates</p>
                    </div>
                </div>
            </div>

            <div class="table-container-modern">
                <div class="table-responsive">
                    <table id="studentTable" class="display nowrap table-modern" style="width:100%">
                        <thead>
                            <tr>
                                <th>Student ID</th>
                                <th>Student Name</th>
                                <th>Semester</th>
                                <th>Old Amount</th>
                                <th>New Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Data will be populated here -->
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="action-container">
                <div class="row">
                    <div class="col-md-2 offset-10 text-right" id="btnforupdatefeepkg">
                        <!-- Update button will be populated here -->
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('script')
<script src="{{ asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>

<!-- start - This is for export functionality only -->
<script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
<!-- end - This is for export functionality only -->

<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<script>
    $(document).ready(function () {
        // Initialize AOS
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true
        });

        // Initialize form validation
        $("#stdformfeep").validate({
            rules: {
                class_code: "required",
                semester_1: "required",
                fee_per: {
                    required: true,
                    number: true
                }
            },
            messages: {
                class_code: "Please select a class code",
                semester_1: "Please select a semester",
                fee_per: {
                    required: "Please enter a percentage",
                    number: "Please enter a valid number"
                }
            },
            errorPlacement: function (error, element) {
                error.appendTo(element.closest(".form-group-modern"));
            },
            submitHandler: function (form) {
                $("#loader").show();
                var class_code = $("#class_code").val();
                var semester_1 = $("#semester_1").val();
                var semester_2 = $("#semester_2").val();
                var fee_per = $("#fee_per").val();

                $.ajax({
                    url: "{{ route('update-all-std-fee-package-get-list') }}",
                    type: "GET",
                    data: {
                        class_code: class_code,
                        semester_1: semester_1,
                        semester_2: semester_2,
                        fee_per: fee_per
                    },
                    success: function (data) {
                        // Check if DataTable is already initialized
                        if ($.fn.DataTable.isDataTable('#studentTable')) {
                            // If DataTable is already initialized, destroy it
                            $('#studentTable').DataTable().destroy();
                        }
                        
                        // Initialize the DataTable with the received data
                        $('#studentTable').DataTable({
                            data: data.student_data,
                            columns: [
                                { 
                                    data: 'student_id',
                                    className: 'font-weight-bold'
                                },
                                { 
                                    data: 'student_name',
                                    className: 'text-primary'
                                },
                                { 
                                    data: 'semester_name',
                                    className: 'text-info'
                                },
                                { 
                                    data: 'old_semester_amount',
                                    className: 'text-danger',
                                    render: function(data) {
                                        return '₹' + data.toLocaleString();
                                    }
                                },
                                { 
                                    data: 'new_semester_amount',
                                    className: 'text-success font-weight-bold',
                                    render: function(data) {
                                        return '₹' + data.toLocaleString();
                                    }
                                },
                            ],
                            dom: 'Bfrtip',
                            lengthMenu: [10, 20, 40, -1],
                            pageLength: 10,
                            buttons: [
                                {
                                    extend: 'excel',
                                    className: 'btn-modern',
                                    text: '<i class="material-icons-round">download</i> Export Excel'
                                }
                            ],
                            language: {
                                search: "<i class='material-icons-round'>search</i>",
                                searchPlaceholder: "Search records..."
                            }
                        });

                        $("#loader").hide();
                        $(".emp_list_tbl").show();
                        $('#btnforupdatefeepkg').html(data.btnforupdatefeepkg);
                        
                        // Add modern styling to the update button
                        $('#btnforupdatefeepkg .btn-primary').addClass('btn-modern').html(
                            '<i class="material-icons-round">update</i> Update Fee Package'
                        );
                    },
                    error: function(xhr, status, error) {
                        $("#loader").hide();
                        toastr.error('Error loading student data: ' + error);
                    }
                });
            }
        });

        // Attach click event handler to the submit button
        $("#submitBtn").click(function () {
            $("#stdformfeep").submit();
        });

        // Card hover effects
        const cards = document.querySelectorAll('.form-card, .table-card');
        cards.forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-5px) scale(1.01)';
            });

            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0) scale(1)';
            });
        });

        // Form control focus effects
        $('.form-control-modern').focus(function() {
            $(this).parent().addClass('focused');
        }).blur(function() {
            $(this).parent().removeClass('focused');
        });
    });
</script>
@endsection