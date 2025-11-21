@extends('layout.main')
@section('title', 'HR Add New Qualification')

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

        /* Form Card */
        .form-card {
            background: white;
            border-radius: 16px;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            margin-bottom: 30px;
            transition: var(--transition);
            border-left: 4px solid var(--primary);
        }

        .form-card:hover {
            box-shadow: var(--shadow-xl);
            transform: translateY(-2px);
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
            position: relative;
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

        .form-control-modern {
            border: 2px solid #e9ecef;
            border-radius: 8px;
            padding: 12px 15px 12px 45px;
            transition: var(--transition);
            font-size: 0.9rem;
            width: 100%;
        }

        .form-control-modern:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
            outline: none;
        }

        .form-control-modern:read-only {
            background-color: #f8f9fa;
            border-color: #e9ecef;
            color: var(--gray);
        }

        .form-select-modern {
            border: 2px solid #e9ecef;
            border-radius: 8px;
            padding: 12px 15px;
            transition: var(--transition);
            font-size: 0.9rem;
            width: 100%;
            background-color: white;
        }

        .form-select-modern:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
            outline: none;
        }

        .input-group-icon {
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            display: flex;
            align-items: center;
            padding: 0 15px;
            color: var(--primary);
            z-index: 2;
        }

        .input-group-icon i {
            font-size: 1.1rem;
        }

        .error-message {
            color: var(--danger);
            font-size: 0.8rem;
            margin-top: 5px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .error-message i {
            font-size: 0.8rem;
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

        /* Form Grid */
        .form-grid {
            display: grid;
            gap: 25px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        /* Animation Classes */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .animate-fade-in {
            animation: fadeIn 0.6s ease-out;
        }

        .animate-slide-in {
            animation: slideIn 0.6s ease-out;
        }

        /* Character Count */
        .char-count {
            font-size: 0.75rem;
            color: var(--gray);
            text-align: right;
            margin-top: 5px;
        }

        .char-count.warning {
            color: var(--warning);
        }

        .char-count.danger {
            color: var(--danger);
        }

        /* Select Helper Text */
        .select-helper {
            font-size: 0.75rem;
            color: var(--success);
            margin-top: 5px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .select-helper i {
            font-size: 0.8rem;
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

            .btn-modern {
                width: 100%;
                justify-content: center;
            }

            .form-row {
                grid-template-columns: 1fr;
                gap: 15px;
            }
        }

        @media (max-width: 576px) {
            .modern-header {
                padding: 20px;
            }

            .card-title-modern {
                font-size: 1.2rem;
            }

            .form-control-modern {
                padding: 12px 15px 12px 40px;
            }
        }
    </style>

    <div class="container-fluid py-4">
        <!-- Modern Header Section -->
        <div class="modern-header" data-aos="fade-down">
            <div class="header-content">
                <div class="page-title-section">
                    <h4>HR Add New Qualification</h4>
                    <p class="page-subtitle">Create new qualification entries for employee education records</p>
                </div>
                <div class="breadcrumb-section">
                    <nav class="modern-breadcrumb">
                        <a href="{{ route('hr-dashboard') }}" class="breadcrumb-item">
                            <i class="material-icons-round">dashboard</i>
                            <span>HR Dashboard</span>
                        </a>
                        <span class="breadcrumb-separator">/</span>
                        <a href="{{ route('hr-settings-list-qualification') }}" class="breadcrumb-item">
                            <i class="material-icons-round">list_alt</i>
                            <span>HR Qualification Group List</span>
                        </a>
                        <span class="breadcrumb-separator">/</span>
                        <span class="breadcrumb-item active">Add New Qualification Group</span>
                    </nav>
                </div>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <!-- Form Card -->
                <div class="form-card" data-aos="fade-up">
                    <div class="card-header-modern">
                        <div class="card-header-content">
                            <div class="card-header-icon">
                                <i class="material-icons-round">school</i>
                            </div>
                            <div>
                                <h3 class="card-title-modern">Add New Qualification</h3>
                                <p class="card-subtitle-modern">Create a new qualification with educational details</p>
                            </div>
                        </div>
                    </div>

                    <div class="card-body-modern">
                        <form class="form-modern" method="POST" action="{{ route('hr-settings-add-qualification-post') }}">
                            @CSRF

                            <div class="form-grid">
                                <!-- Qualification ID Field -->
                                <div class="form-group-modern" data-aos="fade-right" data-aos-delay="100">
                                    <label class="form-label-modern">
                                        <i class="material-icons-round"
                                            style="font-size: 1.1rem; margin-right: 5px;">badge</i>
                                        Qualification ID
                                    </label>
                                    <div class="input-group-modern">
                                        <div class="input-group-icon">
                                            <i class="material-icons-round">fingerprint</i>
                                        </div>
                                        <input type="text" name="qualification_id" value="{{ $id }}" readonly
                                            required class="form-control-modern" placeholder="Qualification ID"
                                            aria-label="Qualification ID">
                                    </div>
                                    @if ($errors->first('qualification_id'))
                                        <div class="error-message">
                                            <i class="material-icons-round">error</i>
                                            {{ $errors->first('qualification_id') }}
                                        </div>
                                    @endif
                                </div>

                                <!-- Qualification Name Field -->
                                <div class="form-group-modern" data-aos="fade-right" data-aos-delay="200">
                                    <label class="form-label-modern">
                                        <i class="material-icons-round"
                                            style="font-size: 1.1rem; margin-right: 5px;">title</i>
                                        Qualification Name
                                    </label>
                                    <div class="input-group-modern">
                                        <div class="input-group-icon">
                                            <i class="material-icons-round">menu_book</i>
                                        </div>
                                        <input type="text" name="qualification_name" minlength="1" maxlength="30"
                                            required class="form-control-modern" placeholder="Enter qualification name"
                                            aria-label="Qualification Name" id="qualificationName">
                                    </div>
                                    <div class="char-count" id="qualificationNameCount">0/30 characters</div>
                                    @if ($errors->first('qualification_name'))
                                        <div class="error-message">
                                            <i class="material-icons-round">error</i>
                                            {{ $errors->first('qualification_name') }}
                                        </div>
                                    @endif
                                </div>

                                <!-- Qualification Type Field -->
                                <div class="form-group-modern" data-aos="fade-right" data-aos-delay="300">
                                    <label class="form-label-modern">
                                        <i class="material-icons-round"
                                            style="font-size: 1.1rem; margin-right: 5px;">category</i>
                                        Qualification Type
                                    </label>
                                    <div class="input-group-modern">
                                        <div class="input-group-icon">
                                            <i class="material-icons-round">class</i>
                                        </div>
                                        <input type="text" name="qualification_type" minlength="1" maxlength="30"
                                            required class="form-control-modern" placeholder="Enter qualification type"
                                            aria-label="Qualification Type" id="qualificationType">
                                    </div>
                                    <div class="char-count" id="qualificationTypeCount">0/30 characters</div>
                                    @if ($errors->first('qualification_type'))
                                        <div class="error-message">
                                            <i class="material-icons-round">error</i>
                                            {{ $errors->first('qualification_type') }}
                                        </div>
                                    @endif
                                </div>

                                <!-- Years of Education and Priority Row -->
                                <div class="form-row" data-aos="fade-up" data-aos-delay="400">
                                    <!-- Years of Education -->
                                    <div class="form-group-modern">
                                        <label class="form-label-modern">
                                            <i class="material-icons-round"
                                                style="font-size: 1.1rem; margin-right: 5px;">schedule</i>
                                            Years of Education
                                        </label>
                                        <select class="form-select-modern" name="years_of_edu" required>
                                            <option value="">Select Years</option>
                                            @for ($i = 1; $i <= 18; $i++)
                                                <option value="{{ $i }}">{{ $i }}
                                                    Year{{ $i > 1 ? 's' : '' }}</option>
                                            @endfor
                                        </select>
                                        <div class="select-helper">
                                            <i class="material-icons-round">info</i>
                                            Select years of education
                                        </div>
                                        @if ($errors->first('years_of_edu'))
                                            <div class="error-message">
                                                <i class="material-icons-round">error</i>
                                                {{ $errors->first('years_of_edu') }}
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Qualification Priority -->
                                    <div class="form-group-modern">
                                        <label class="form-label-modern">
                                            <i class="material-icons-round"
                                                style="font-size: 1.1rem; margin-right: 5px;">priority_high</i>
                                            Qualification Priority
                                        </label>
                                        <select class="form-select-modern" name="qualification_priority" required>
                                            <option value="">Select Priority</option>
                                            @for ($i = 1; $i <= 10; $i++)
                                                <option value="{{ $i }}">Priority {{ $i }}</option>
                                            @endfor
                                        </select>
                                        <div class="select-helper">
                                            <i class="material-icons-round">info</i>
                                            Select qualification priority
                                        </div>
                                        @if ($errors->first('qualification_priority'))
                                            <div class="error-message">
                                                <i class="material-icons-round">error</i>
                                                {{ $errors->first('qualification_priority') }}
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <!-- Submit Button -->
                                <div class="form-group-modern" data-aos="fade-up" data-aos-delay="500">
                                    <button type="submit" class="btn-modern">
                                        <i class="material-icons-round">add_circle</i>
                                        Create Qualification
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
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

            // Character count functionality
            const qualificationNameInput = document.getElementById('qualificationName');
            const qualificationTypeInput = document.getElementById('qualificationType');
            const qualificationNameCount = document.getElementById('qualificationNameCount');
            const qualificationTypeCount = document.getElementById('qualificationTypeCount');

            function updateCharCount(input, countElement) {
                const length = input.value.length;
                const maxLength = input.getAttribute('maxlength');

                countElement.textContent = `${length}/${maxLength} characters`;

                // Update color based on character count
                if (length >= maxLength - 5) {
                    countElement.className = 'char-count warning';
                } else if (length >= maxLength) {
                    countElement.className = 'char-count danger';
                } else {
                    countElement.className = 'char-count';
                }
            }

            // Add event listeners for character count
            if (qualificationNameInput) {
                qualificationNameInput.addEventListener('input', function() {
                    updateCharCount(this, qualificationNameCount);
                });
                // Initialize count on page load
                updateCharCount(qualificationNameInput, qualificationNameCount);
            }

            if (qualificationTypeInput) {
                qualificationTypeInput.addEventListener('input', function() {
                    updateCharCount(this, qualificationTypeCount);
                });
                // Initialize count on page load
                updateCharCount(qualificationTypeInput, qualificationTypeCount);
            }

            // Form validation enhancement
            const form = document.querySelector('.form-modern');
            if (form) {
                form.addEventListener('submit', function(e) {
                    const inputs = form.querySelectorAll('input[required], select[required]');
                    let isValid = true;

                    inputs.forEach(input => {
                        if (!input.value.trim() && input.type !== 'select-one') {
                            isValid = false;
                            input.style.borderColor = 'var(--danger)';
                        } else if (input.type === 'select-one' && !input.value) {
                            isValid = false;
                            input.style.borderColor = 'var(--danger)';
                        } else {
                            input.style.borderColor = '';
                        }
                    });

                    if (!isValid) {
                        e.preventDefault();
                        // Add shake animation to invalid fields
                        inputs.forEach(input => {
                            if ((!input.value.trim() && input.type !== 'select-one') ||
                                (input.type === 'select-one' && !input.value)) {
                                input.classList.add('animate__animated', 'animate__headShake');
                                setTimeout(() => {
                                    input.classList.remove('animate__animated',
                                        'animate__headShake');
                                }, 1000);
                            }
                        });
                    }
                });
            }

            // Add focus effects to form elements
            const formControls = document.querySelectorAll('.form-control-modern, .form-select-modern');
            formControls.forEach(control => {
                control.addEventListener('focus', function() {
                    this.parentElement.style.transform = 'translateY(-2px)';
                });

                control.addEventListener('blur', function() {
                    this.parentElement.style.transform = '';
                });
            });

            // Enhance select elements
            const selectElements = document.querySelectorAll('.form-select-modern');
            selectElements.forEach(select => {
                select.addEventListener('change', function() {
                    if (this.value) {
                        this.style.borderColor = 'var(--success)';
                    } else {
                        this.style.borderColor = '';
                    }
                });
            });
        });
    </script>
@endsection
