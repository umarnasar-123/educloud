@extends('layout.main')
@section('title', 'HR Update City')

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
        padding: 12px 15px 12px 45px;
        transition: var(--transition);
        font-size: 0.9rem;
        width: 100%;
        background-color: white;
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%234361ee' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 15px center;
        background-size: 16px;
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

    /* Helper Text */
    .helper-text {
        font-size: 0.8rem;
        color: var(--gray);
        margin-top: 5px;
        font-style: italic;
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

    /* Province Badge */
    .province-badge {
        background: rgba(67, 97, 238, 0.1);
        color: var(--primary);
        padding: 4px 8px;
        border-radius: 6px;
        font-size: 0.8rem;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        margin-left: 8px;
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
    }

    @media (max-width: 576px) {
        .modern-header {
            padding: 20px;
        }

        .card-title-modern {
            font-size: 1.2rem;
        }

        .form-control-modern,
        .form-select-modern {
            padding: 12px 15px 12px 40px;
        }
    }
</style>

<div class="container-fluid py-4">
    <!-- Modern Header Section -->
    <div class="modern-header" data-aos="fade-down">
        <div class="header-content">
            <div class="page-title-section">
                <h4>HR Update City</h4>
                <p class="page-subtitle">Update city information and province association</p>
            </div>
            <div class="breadcrumb-section">
                <nav class="modern-breadcrumb">
                    <a href="{{ route('hr-dashboard') }}" class="breadcrumb-item">
                        <i class="material-icons-round">dashboard</i>
                        <span>HR Dashboard</span>
                    </a>
                    <span class="breadcrumb-separator">/</span>
                    <a href="{{ route('hr-settings-list-cities') }}" class="breadcrumb-item">
                        <i class="material-icons-round">location_city</i>
                        <span>HR Cities List</span>
                    </a>
                    <span class="breadcrumb-separator">/</span>
                    <span class="breadcrumb-item active">Update City</span>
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
                            <i class="material-icons-round">location_city</i>
                        </div>
                        <div>
                            <h3 class="card-title-modern">Update City Information</h3>
                            <p class="card-subtitle-modern">Modify city details and province association</p>
                        </div>
                    </div>
                </div>

                <div class="card-body-modern">
                    <form class="form-modern" method="POST" action="{{ route('hr-settings-update-city-post') }}">
                        @CSRF

                        <div class="form-grid">
                            <!-- City ID Field -->
                            <div class="form-group-modern" data-aos="fade-right" data-aos-delay="100">
                                <label class="form-label-modern">
                                    <i class="material-icons-round" style="font-size: 1.1rem; margin-right: 5px;">badge</i>
                                    City ID
                                </label>
                                <div class="input-group-modern">
                                    <div class="input-group-icon">
                                        <i class="material-icons-round">fingerprint</i>
                                    </div>
                                    <input type="text"
                                           name="city_id"
                                           value="{{ $edit_data->city_id }}"
                                           readonly
                                           required
                                           class="form-control-modern"
                                           placeholder="City ID"
                                           aria-label="City ID">
                                </div>
                                @if($errors->first('city_id'))
                                    <div class="error-message">
                                        <i class="material-icons-round">error</i>
                                        {{ $errors->first('city_id') }}
                                    </div>
                                @endif
                            </div>

                            <!-- City Name Field -->
                            <div class="form-group-modern" data-aos="fade-right" data-aos-delay="150">
                                <label class="form-label-modern">
                                    <i class="material-icons-round" style="font-size: 1.1rem; margin-right: 5px;">place</i>
                                    City Name
                                </label>
                                <div class="input-group-modern">
                                    <div class="input-group-icon">
                                        <i class="material-icons-round">location_city</i>
                                    </div>
                                    <input type="text"
                                           name="city_name"
                                           value="{{ $edit_data->city }}"
                                           minlength="1"
                                           maxlength="30"
                                           required
                                           class="form-control-modern"
                                           placeholder="Enter city name"
                                           aria-label="City Name"
                                           id="cityName">
                                </div>
                                <div class="char-count" id="cityNameCount">{{ strlen($edit_data->city) }}/30 characters</div>
                                @if($errors->first('city_name'))
                                    <div class="error-message">
                                        <i class="material-icons-round">error</i>
                                        {{ $errors->first('city_name') }}
                                    </div>
                                @endif
                            </div>

                            <!-- Province Selection -->
                            <div class="form-group-modern" data-aos="fade-right" data-aos-delay="200">
                                <label class="form-label-modern">
                                    <i class="material-icons-round" style="font-size: 1.1rem; margin-right: 5px;">map</i>
                                    Province Name
                                    <span class="province-badge">
                                        <i class="material-icons-round" style="font-size: 0.8rem;">public</i>
                                        Required
                                    </span>
                                </label>
                                <div class="input-group-modern">
                                    <div class="input-group-icon">
                                        <i class="material-icons-round">flag</i>
                                    </div>
                                    <select class="form-select-modern" name="province_id" required>
                                        <option value="">Select Province</option>
                                        @foreach($province_name as $key => $val)
                                            <option value="{{ $val->province_id }}"
                                                    {{ $edit_data->province_id == $val->province_id ? 'selected' : '' }}
                                                    data-province="{{ $val->province }}">
                                                {{ $val->province }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="helper-text">Select the province where this city is located</div>
                                @if($errors->first('province_id'))
                                    <div class="error-message">
                                        <i class="material-icons-round">error</i>
                                        {{ $errors->first('province_id') }}
                                    </div>
                                @endif
                            </div>

                            <!-- Current Selection Preview -->
                            <div class="form-group-modern" data-aos="fade-up" data-aos-delay="250">
                                <div style="background: rgba(67, 97, 238, 0.05); padding: 15px; border-radius: 8px; border-left: 4px solid var(--primary);">
                                    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 8px;">
                                        <i class="material-icons-round" style="color: var(--primary); font-size: 1.1rem;">info</i>
                                        <strong style="color: var(--dark);">Current Selection</strong>
                                    </div>
                                    <div style="color: var(--gray); font-size: 0.9rem;">
                                        <div><strong>City:</strong> {{ $edit_data->city }}</div>
                                        <div><strong>City ID:</strong> {{ $edit_data->city_id }}</div>
                                        <div>
                                            <strong>Current Province:</strong>
                                            @foreach($province_name as $province)
                                                @if($province->province_id == $edit_data->province_id)
                                                    {{ $province->province }}
                                                @endif
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <div class="form-group-modern" data-aos="fade-up" data-aos-delay="300">
                                <button type="submit" class="btn-modern">
                                    <i class="material-icons-round">update</i>
                                    Update City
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
        const cityNameInput = document.getElementById('cityName');
        const cityNameCount = document.getElementById('cityNameCount');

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
        if (cityNameInput) {
            cityNameInput.addEventListener('input', function() {
                updateCharCount(this, cityNameCount);
            });
            // Initialize count on page load
            updateCharCount(cityNameInput, cityNameCount);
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
                        if ((!input.value.trim() && input.type !== 'select-one') || (input.type === 'select-one' && !input.value)) {
                            input.classList.add('animate__animated', 'animate__headShake');
                            setTimeout(() => {
                                input.classList.remove('animate__animated', 'animate__headShake');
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

        // Enhanced select styling and behavior
        const provinceSelect = document.querySelector('select[name="province_id"]');
        if (provinceSelect) {
            provinceSelect.addEventListener('change', function() {
                if (this.value) {
                    this.style.borderColor = 'var(--primary)';
                    // Update the current selection preview
                    const selectedOption = this.options[this.selectedIndex];
                    const provinceName = selectedOption.getAttribute('data-province');

                    // You could update the preview dynamically here if needed
                } else {
                    this.style.borderColor = '#e9ecef';
                }
            });
        }

        // Auto-focus on city name field for better UX
        if (cityNameInput) {
            setTimeout(() => {
                cityNameInput.focus();
            }, 500);
        }
    });
</script>
@endsection
