@extends('layout.main')
@section('title', 'Employee Time Detail')

@section('main')
<!-- Import Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
<!-- Import Material Icons -->
<link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">
<!-- Import Animate.css -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
<!-- Import AOS (Animate On Scroll) -->
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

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

        --shadow-sm: 0 1px 3px rgba(0,0,0,0.12), 0 1px 2px rgba(0,0,0,0.24);
        --shadow-md: 0 4px 6px rgba(0,0,0,0.1), 0 1px 3px rgba(0,0,0,0.08);
        --shadow-lg: 0 10px 25px rgba(0,0,0,0.1), 0 5px 10px rgba(0,0,0,0.05);
        --shadow-xl: 0 20px 40px rgba(0,0,0,0.15), 0 10px 10px rgba(0,0,0,0.05);

        --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        --transition-fast: all 0.15s ease-in-out;
    }

    body {
        font-family: 'Poppins', sans-serif;
        background-color: #f5f7ff;
        color: var(--dark);
        line-height: 1.6;
    }

    .modern-header {
        background: white;
        border-radius: 16px;
        box-shadow: var(--shadow-lg);
        padding: 25px 30px;
        margin-bottom: 30px;
        position: relative;
        overflow: hidden;
    }

    .modern-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 6px;
        height: 100%;
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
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
    }

    .page-subtitle {
        color: var(--gray);
        font-size: 1rem;
        margin: 0;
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
    }

    .breadcrumb-item:hover {
        color: var(--primary);
    }

    .breadcrumb-separator {
        color: var(--gray);
        font-size: 0.8rem;
    }

    .breadcrumb-item.active {
        color: var(--primary);
        font-weight: 500;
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
    }

    .search-card:hover {
        box-shadow: var(--shadow-xl);
    }

    .card-header-modern {
        background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        color: white;
        padding: 20px 25px;
        position: relative;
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

    /* Form Styles */
    .form-group-modern {
        margin-bottom: 25px;
    }

    .form-label-modern {
        font-weight: 500;
        color: var(--dark);
        margin-bottom: 8px;
        display: block;
        font-size: 0.9rem;
    }

    .input-group-modern {
        position: relative;
        transition: var(--transition);
    }

    .input-group-modern:focus-within {
        transform: translateY(-2px);
    }

    .form-control-modern,
    .form-select-modern {
        border: 2px solid #e9ecef;
        border-radius: 8px;
        padding: 12px 15px;
        transition: var(--transition);
        font-size: 0.9rem;
        width: 100%;
    }

    .form-control-modern:focus,
    .form-select-modern:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
        outline: none;
    }

    .input-group-append-modern {
        position: absolute;
        right: 0;
        top: 0;
        height: 100%;
        display: flex;
        align-items: center;
        padding: 0 15px;
        background: transparent;
        border: none;
    }

    .input-group-append-modern .input-group-text {
        background: transparent;
        border: none;
        color: var(--primary);
        font-size: 1.1rem;
    }

    .btn-modern {
        background: var(--primary);
        border: 2px solid var(--primary);
        color: white;
        padding: 12px 30px;
        border-radius: 8px;
        font-weight: 500;
        transition: var(--transition);
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-modern:hover {
        background: var(--secondary);
        border-color: var(--secondary);
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
        color: white;
    }

    .btn-modern i {
        font-size: 1.1rem;
    }

    /* Grid System */
    .grid-modern {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-bottom: 25px;
    }

    /* Animation Classes */
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes slideIn {
        from { opacity: 0; transform: translateX(-20px); }
        to { opacity: 1; transform: translateX(0); }
    }

    .animate-fade-in {
        animation: fadeIn 0.6s ease-out;
    }

    .animate-slide-in {
        animation: slideIn 0.6s ease-out;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .grid-modern {
            grid-template-columns: 1fr;
        }

        .header-content {
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
        }

        .card-body-modern {
            padding: 20px;
        }

        .btn-modern {
            width: 100%;
            justify-content: center;
        }
    }

    @media (max-width: 576px) {
        .modern-header {
            padding: 20px;
        }

        .card-title-modern {
            font-size: 1.2rem;
        }
    }

    /* Select2 Customization */
    .select2-container--default .select2-selection--single {
        border: 2px solid #e9ecef;
        border-radius: 8px;
        padding: 8px;
        height: auto;
        transition: var(--transition);
    }

    .select2-container--default.select2-container--focus .select2-selection--single {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 100%;
        right: 8px;
    }

    /* Date Picker Customization */
    .daterangepicker {
        border-radius: 12px;
        box-shadow: var(--shadow-xl);
        border: none;
    }

    .daterangepicker .calendar-table {
        border: none;
    }

    .daterangepicker td.active,
    .daterangepicker td.active:hover {
        background-color: var(--primary);
    }

    .daterangepicker .ranges li.active {
        background-color: var(--primary);
    }
</style>

<div class="container-fluid py-4">
    <!-- Modern Header Section -->
    <div class="modern-header" data-aos="fade-down">
        <div class="header-content">
            <div class="page-title-section">
                <h4>Employee Time Detail</h4>
                <p class="page-subtitle">Search and analyze employee attendance and time records</p>
            </div>
            <div class="breadcrumb-section">
                <nav class="modern-breadcrumb">
                    <a href="{{ route('dashboard') }}" class="breadcrumb-item">
                        <i class="material-icons-round">home</i>
                        <span>Dashboard</span>
                    </a>
                    <span class="breadcrumb-separator">/</span>
                    <span class="breadcrumb-item active">Employee Time Detail</span>
                </nav>
            </div>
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
                    <h3 class="card-title-modern">Employee Time Search</h3>
                    <p class="card-subtitle-modern">Filter employee time records by various criteria</p>
                </div>
            </div>
        </div>

        <div class="card-body-modern">
            <form method="POST" target="_blank" action="{{ url('/individual/attendance/time/search') }}">
                @csrf

                <!-- Date Range Section -->
                <div class="grid-modern">
                    <div class="form-group-modern" data-aos="fade-right" data-aos-delay="100">
                        <label class="form-label-modern">
                            <i class="material-icons-round" style="font-size: 1.1rem; margin-right: 5px;">date_range</i>
                            Start Date
                        </label>
                        <div class="input-group-modern">
                            <input type="text" class="form-control-modern singledate1" name="start_date" placeholder="Select start date" />
                            <div class="input-group-append-modern">
                                <span class="input-group-text">
                                    <i class="material-icons-round">calendar_today</i>
                                </span>
                            </div>
                        </div>
                        @if ($errors->first('leave_start'))
                            <div class="text-danger" style="font-size: 0.8rem; margin-top: 5px;">
                                <i class="material-icons-round" style="font-size: 0.8rem; vertical-align: middle;">error</i>
                                {{ $errors->first('leave_start') }}
                            </div>
                        @endif
                    </div>

                    <div class="form-group-modern" data-aos="fade-right" data-aos-delay="200">
                        <label class="form-label-modern">
                            <i class="material-icons-round" style="font-size: 1.1rem; margin-right: 5px;">event</i>
                            End Date
                        </label>
                        <div class="input-group-modern">
                            <input type="text" class="form-control-modern singledate2" name="end_date" placeholder="Select end date" />
                            <div class="input-group-append-modern">
                                <span class="input-group-text">
                                    <i class="material-icons-round">calendar_today</i>
                                </span>
                            </div>
                        </div>
                        @if ($errors->first('leave_end'))
                            <div class="text-danger" style="font-size: 0.8rem; margin-top: 5px;">
                                <i class="material-icons-round" style="font-size: 0.8rem; vertical-align: middle;">error</i>
                                {{ $errors->first('leave_end') }}
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Filter Options Section -->
                <div class="grid-modern">
                    <div class="form-group-modern" data-aos="fade-up" data-aos-delay="100">
                        <label class="form-label-modern">
                            <i class="material-icons-round" style="font-size: 1.1rem; margin-right: 5px;">business</i>
                            Project
                        </label>
                        <select id="project" name="project" class="form-select-modern select2">
                            <option value="">Choose Project</option>
                            @foreach ($project as $p)
                                <option value="{{ $p->project_id }}">{{ $p->project }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group-modern" data-aos="fade-up" data-aos-delay="200">
                        <label class="form-label-modern">
                            <i class="material-icons-round" style="font-size: 1.1rem; margin-right: 5px;">school</i>
                            Faculty
                        </label>
                        <select id="faculty" name="faculty" class="form-select-modern select2">
                            <option value="">Choose Faculty</option>
                            @foreach ($faculty as $f)
                                <option value="{{ $f->faculty_id }}">{{ $f->faculty }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group-modern" data-aos="fade-up" data-aos-delay="300">
                        <label class="form-label-modern">
                            <i class="material-icons-round" style="font-size: 1.1rem; margin-right: 5px;">corporate_fare</i>
                            Institute
                        </label>
                        <select id="institute" name="institute" class="form-select-modern select2">
                            <option value="">Choose Institute</option>
                            @foreach ($institute as $i)
                                <option value="{{ $i->institute_code }}">{{ $i->institute_code }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group-modern" data-aos="fade-up" data-aos-delay="400">
                        <label class="form-label-modern">
                            <i class="material-icons-round" style="font-size: 1.1rem; margin-right: 5px;">account_balance</i>
                            Department
                        </label>
                        <select id="department" name="department" class="form-select-modern select2">
                            <option value="">Choose Department</option>
                            @foreach ($departments as $d)
                                <option value="{{ $d->department_id }}">{{ $d->department_name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="form-group-modern" data-aos="fade-up" data-aos-delay="500">
                    <button type="submit" class="btn-modern">
                        <i class="material-icons-round">search</i>
                        Search Time Records
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Initialize AOS -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true
        });

        // Initialize date pickers with modern styling
        $('.singledate1').daterangepicker({
            singleDatePicker: true,
            showDropdowns: true,
            locale: {
                format: 'DD-MM-YYYY'
            },
            opens: 'right',
            drops: 'down'
        });

        $('.singledate2').daterangepicker({
            singleDatePicker: true,
            showDropdowns: true,
            locale: {
                format: 'DD-MM-YYYY'
            },
            opens: 'right',
            drops: 'down'
        });

        // Initialize Select2 with modern styling
        $('.select2').select2({
            width: '100%',
            placeholder: function() {
                $(this).data('placeholder');
            },
            allowClear: true
        });

        // Add focus effects to form elements
        $('.form-control-modern, .form-select-modern').on('focus', function() {
            $(this).parent().addClass('focused');
        }).on('blur', function() {
            $(this).parent().removeClass('focused');
        });
    });
</script>
@endsection

@section('script')
<script src="{{ asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('/public/assets/node_modules/popper/popper.min.js') }}"></script>
<script src="{{ asset('/public/assets/node_modules/bootstrap/dist/js/bootstrap.min.js') }}"></script>

<script src="{{ asset('public/assets/node_modules/popper/popper.min.js') }}"></script>
<script src="{{ asset('public/assets/node_modules/bootstrap/dist/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('public/assets/node_modules/clockpicker/dist/jquery-clockpicker.min.js') }}"></script>

<script src="{{ asset('public/assets/node_modules/icheck/icheck.min.js') }}"></script>
<script src="{{ asset('public/assets/node_modules/icheck/icheck.init.js') }}"></script>

<script src="{{ asset('public/assets/node_modules/moment/moment.js') }}"></script>
<script src="{{ asset('public/assets/node_modules/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js') }}"></script>

<script src="{{ asset('public/assets/node_modules/clockpicker/dist/jquery-clockpicker.min.js') }}"></script>
<script src="{{ asset('public/assets/node_modules/bootstrap-datepicker/bootstrap-datepicker.min.js') }}"></script>
<script src="{{ asset('public/assets/node_modules/timepicker/bootstrap-timepicker.min.js') }}"></script>
<script src="{{ asset('public/assets/node_modules/bootstrap-daterangepicker/daterangepicker.js') }}"></script>

<script>
    // Material Date picker initialization
    $('#mdate').bootstrapMaterialDatePicker({
        weekStart: 0,
        time: false
    });

    $('#date-format').bootstrapMaterialDatePicker({
        format: 'dddd DD MMMM YYYY - HH:mm'
    });

    $('#min-date').bootstrapMaterialDatePicker({
        format: 'DD/MM/YYYY HH:mm',
        minDate: new Date()
    });

    // Clock picker initialization
    $('.clockpicker').clockpicker({
        donetext: 'Done',
    }).find('input').change(function() {
        console.log(this.value);
    });
</script>
@endsection
