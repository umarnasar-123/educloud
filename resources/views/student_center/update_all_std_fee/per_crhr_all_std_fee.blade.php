@extends('layout.main')
@section('title','Per Crhr All Student Fee Package')

@section('main')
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

    .form-control-modern {
        border: 2px solid #e9ecef;
        border-radius: 8px;
        /* padding: 12px 15px; */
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

    .loader-container2 {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
        z-index: 9999;
        backdrop-filter: blur(5px);
    }

    .loader2 {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        border: 4px solid rgba(243, 243, 243, 0.3);
        border-top: 4px solid var(--primary);
        border-radius: 50%;
        width: 50px;
        height: 50px;
        animation: spin 1.5s linear infinite;
        box-shadow: 0 0 20px rgba(67, 97, 238, 0.3);
    }

    @keyframes spin {
        0% {
            transform: translate(-50%, -50%) rotate(0deg);
        }
        100% {
            transform: translate(-50%, -50%) rotate(360deg);
        }
    }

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

    .stagger-animation > * {
        opacity: 0;
        animation: fadeInUp 0.6s ease-out forwards;
    }

    .stagger-animation > *:nth-child(1) {
        animation-delay: 0.1s;
    }

    .stagger-animation > *:nth-child(2) {
        animation-delay: 0.2s;
    }

    .stagger-animation > *:nth-child(3) {
        animation-delay: 0.3s;
    }

    .stagger-animation > *:nth-child(4) {
        animation-delay: 0.4s;
    }

    .stagger-animation > *:nth-child(5) {
        animation-delay: 0.5s;
    }

    label.error {
        color: var(--danger);
        font-size: 12px;
        margin-top: 5px;
        display: flex;
        align-items: center;
        gap: 5px;
        animation: shake 0.3s ease-in-out;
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

    .emp_list_tbl {
        display: none;
    }

    @media (max-width: 768px) {
        .form-grid {
            grid-template-columns: 1fr;
        }

        .header-content {
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
        }

        .modern-header {
            padding: 20px;
        }

        .card-body-modern {
            padding: 20px;
        }
    }

    @media (max-width: 576px) {
        .page-title-section h4 {
            font-size: 1.4rem;
        }

        .card-title-modern {
            font-size: 1.2rem;
        }
    }
</style>

<!-- Import Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
<!-- Import Material Icons -->
<link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">
<!-- Import Animate.css -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
<!-- Import AOS (Animate On Scroll) -->
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

<div id="loader" class="loader-container2">
    <div class="loader2"></div>
</div>

<div class="container-fluid py-4">
    <!-- Modern Header Section -->
    <div class="modern-header" data-aos="fade-down">
        <div class="header-content">
            <div class="page-title-section">
                <h4>Per Crhr/Per Paper All Student Fee Update</h4>
                <p class="page-subtitle">Update fee packages for all students in selected class</p>
            </div>
            <div class="breadcrumb-section">
                <nav class="modern-breadcrumb">
                    <a href="{{ route('dashboard') }}" class="breadcrumb-item">
                        <i class="material-icons-round">home</i>
                        <span>Home</span>
                    </a>
                    <span class="breadcrumb-separator">/</span>
                    <span class="breadcrumb-item active">Per Crhr/Per Paper Fee Update</span>
                </nav>
            </div>
        </div>
    </div>

    <!-- Alert Messages -->
    <div class="row">
        <div class="col-12">
            @if(session()->has('status'))
                <div class="alert alert-success" data-aos="fade-down">
                    <i class="material-icons-round" style="vertical-align: middle; margin-right: 8px;">check_circle</i>
                    {{ session()->get('status') }}
                </div>
            @endif

            @if(session()->has('errors'))
                <div class="alert alert-danger" data-aos="fade-down">
                    <i class="material-icons-round" style="vertical-align: middle; margin-right: 8px;">error</i>
                    {{ session()->get('errors') }}
                </div>
            @endif
        </div>
    </div>

    <!-- Form Card -->
    <div class="form-card" data-aos="fade-up">
        <div class="card-header-modern">
            <div class="card-header-content">
                <div class="card-header-icon">
                    <i class="material-icons-round">payments</i>
                </div>
                <div>
                    <h3 class="card-title-modern">Fee Package Update</h3>
                    <p class="card-subtitle-modern">Set per credit hour or per paper fee for all students</p>
                </div>
            </div>
        </div>

        <div class="card-body-modern">
            <form action="{{ url('updateallstd/fee-package/per-crhr-update') }}" class="form pt-3" method="get" enctype="multipart/form-data">
                <div class="form-grid stagger-animation">
                    <!-- Class Code Selection -->
                    <div class="form-group-modern">
                        <label for="class_code" class="form-label-modern">Select Class Code</label>
                        @php
                            $emp_id = Auth::user()->emp_id;
                            $get_class_code_list = DB::table('main_class_codes')
                                ->where('class_status', 'Running')
                                ->orderby('main_class_codes.class_code_id', 'desc')
                                ->get();

                            $get_class_code_list = fetchLowercaseResults($get_class_code_list);
                        @endphp
                        <select id="class_code" name="class_code" class="form-control-modern custom-select select2" required>
                            <option value="">Choose Class Code</option>
                            @foreach ($get_class_code_list as $clc)
                                @php
                                    $get_per_crhr_fee = DB::table('class_code_semester_fee')
                                        ->where('class_code_id', $clc->class_code_id)
                                        ->where('crhr_flag', 'Y')
                                        ->where('per_crhr_fee', '!=', null)
                                        ->where('semester_id', 1)
                                        ->first();

                                    $get_per_crhr_fee = fetchLowercaseResults($get_per_crhr_fee);
                                    
                                    if (!empty($get_per_crhr_fee)) {
                                        $per_crhr_fee = $get_per_crhr_fee->per_crhr_fee;
                                    } else {
                                        $per_crhr_fee = "";
                                    }
                                @endphp
                                <option value="{{ $clc->class_code_id }}">
                                    {{ $clc->class_code }} 
                                    <span style="color: var(--success); font-weight: 600;">
                                        (Per Crhr Fee: <b>{{ $per_crhr_fee ?: 'Not Set' }}</b>)
                                    </span>
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Offer Type Selection -->
                    <div class="form-group-modern">
                        <label for="offer_type_1" class="form-label-modern">Select Offer Type</label>
                        @php
                            $offer_type = DB::select('select year a, year b from offer_types order by substr(year,-4) desc, sno');
                            $offer_type = fetchLowercaseResults($offer_type);
                        @endphp
                        <select id="offer_type_1" name="offer_type_1" class="form-control-modern custom-select" required>
                            <option value="">Choose Offer Type</option>
                            @foreach ($offer_type as $ot)
                                <option value="{{ $ot->a }}">{{ $ot->a }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Amount Input -->
                    <div class="form-group-modern">
                        <label for="per_crhr_fee" class="form-label-modern">Enter Amount</label>
                        <input class="form-control-modern" type="number" name="per_crhr_fee" id="per_crhr_fee" placeholder="Enter fee amount">
                    </div>

                    <!-- Type Selection -->
                    <div class="form-group-modern">
                        <label for="req_type_1" class="form-label-modern">Fee Type</label>
                        <select id="req_type_1" name="req_type_1" class="form-control-modern custom-select" required>
                            <option value="1">Per Crhr</option>
                            <option value="2">Per Paper</option>
                        </select>
                    </div>
                </div>

                <div class="form-group-modern" style="margin-top: 25px;">
                    <button id="submitBtn" type="submit" class="btn-modern">
                        <i class="material-icons-round">update</i>
                        Update Fee Package
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- External Scripts -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<script>
    // Initialize when DOM is fully loaded
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize AOS (Animate On Scroll)
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true
        });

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

        // Form submission with loading animation
        const form = document.querySelector('.form');
        const submitBtn = document.getElementById('submitBtn');
        const loader = document.getElementById('loader');

        if (form && submitBtn) {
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
                            field.classList.remove('animate__animated', 'animate__headShake');
                        }, 1000);
                    } else {
                        field.classList.remove('error');
                        field.classList.add('valid');
                    }
                });

                if (isValid) {
                    // Show loader
                    if (loader) {
                        loader.style.display = 'block';
                    }
                    
                    // Disable submit button and show loading state
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<i class="material-icons-round">hourglass_empty</i> Updating...';
                    
                    // Allow form to submit normally
                    return true;
                } else {
                    e.preventDefault();
                    
                    // Show error message with animation
                    const errorDiv = document.createElement('div');
                    errorDiv.className = 'alert-danger';
                    errorDiv.innerHTML = '<i class="material-icons-round" style="vertical-align: middle; margin-right: 8px;">error</i> Please fill in all required fields.';
                    errorDiv.style.animation = 'shake 0.5s ease-in-out';

                    form.prepend(errorDiv);
                    setTimeout(() => {
                        if (errorDiv.parentNode) {
                            errorDiv.remove();
                        }
                    }, 5000);
                    
                    return false;
                }
            });
        }

        // Card hover effects
        const cards = document.querySelectorAll('.form-card');
        cards.forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-5px) scale(1.01)';
            });

            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0) scale(1)';
            });
        });

        // Auto-hide alerts after 5 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert-success, .alert-danger');
            alerts.forEach(alert => {
                alert.style.opacity = '0';
                alert.style.transition = 'opacity 0.5s ease';
                setTimeout(() => {
                    if (alert.parentNode) {
                        alert.remove();
                    }
                }, 500);
            });
        }, 5000);
    });

    // jQuery Document Ready Function
    $(document).ready(function() {
        // Initialize Select2 if available
        if ($.fn.select2) {
            $('.select2').select2({
                theme: 'bootstrap4',
                width: '100%'
            });
        }

        // Show loader on AJAX requests if any
        $(document).ajaxStart(function() {
            $('#loader').show();
        }).ajaxStop(function() {
            $('#loader').hide();
        });
    });
</script>

@endsection