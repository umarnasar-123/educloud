@extends('layout.main')
@section('title', 'HR Update Blood Group')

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
        border-left: 4px solid var(--danger);
    }

    .form-card:hover {
        box-shadow: var(--shadow-xl);
        transform: translateY(-2px);
    }

    .card-header-modern {
        background: linear-gradient(135deg, var(--danger) 0%, #d90429 100%);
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
        text-transform: uppercase;
    }

    .form-control-modern:focus {
        border-color: var(--danger);
        box-shadow: 0 0 0 3px rgba(239, 35, 60, 0.1);
        outline: none;
    }

    .form-control-modern:read-only {
        background-color: #f8f9fa;
        border-color: #e9ecef;
        color: var(--gray);
    }

    .input-group-icon {
        position: absolute;
        left: 0;
        top: 0;
        height: 100%;
        display: flex;
        align-items: center;
        padding: 0 15px;
        color: var(--danger);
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
        background: var(--danger);
        border: 2px solid var(--danger);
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
        background: #d90429;
        border-color: #d90429;
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
        color: white;
    }

    .btn-modern i {
        font-size: 1.1rem;
    }

    /* Blood Group Specific Styles */
    .blood-group-preview {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-top: 10px;
        padding: 15px;
        background: rgba(239, 35, 60, 0.05);
        border-radius: 8px;
        border-left: 4px solid var(--danger);
    }

    .blood-group-badge {
        width: 60px;
        height: 60px;
        background: var(--danger);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        font-weight: 700;
        box-shadow: var(--shadow-md);
    }

    .blood-group-info {
        flex: 1;
    }

    .blood-group-label {
        font-weight: 600;
        color: var(--dark);
        margin-bottom: 5px;
    }

    .blood-group-description {
        font-size: 0.8rem;
        color: var(--gray);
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

    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
    }

    .animate-fade-in {
        animation: fadeIn 0.6s ease-out;
    }

    .animate-pulse {
        animation: pulse 2s infinite;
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

        .blood-group-preview {
            flex-direction: column;
            text-align: center;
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
                <h4>HR Update Blood Group</h4>
                <p class="page-subtitle">Update blood group information in the system</p>
            </div>
            <div class="breadcrumb-section">
                <nav class="modern-breadcrumb">
                    <a href="{{ route('hr-dashboard') }}" class="breadcrumb-item">
                        <i class="material-icons-round">dashboard</i>
                        <span>HR Dashboard</span>
                    </a>
                    <span class="breadcrumb-separator">/</span>
                    <a href="{{ route('hr-settings-list-blood-group') }}" class="breadcrumb-item">
                        <i class="material-icons-round">bloodtype</i>
                        <span>HR Blood Group List</span>
                    </a>
                    <span class="breadcrumb-separator">/</span>
                    <span class="breadcrumb-item active">Update Blood Group</span>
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
                            <i class="material-icons-round">bloodtype</i>
                        </div>
                        <div>
                            <h3 class="card-title-modern">Update Blood Group</h3>
                            <p class="card-subtitle-modern">Modify blood group information</p>
                        </div>
                    </div>
                </div>

                <div class="card-body-modern">
                    <!-- Blood Group Preview -->
                    <div class="blood-group-preview" data-aos="fade-up" data-aos-delay="100">
                        <div class="blood-group-badge animate-pulse">
                            {{ $edit_data->blood_group }}
                        </div>
                        <div class="blood-group-info">
                            <div class="blood-group-label">Current Blood Group</div>
                            <div class="blood-group-description">This blood group will be updated with new information</div>
                        </div>
                    </div>

                    <form class="form-modern" method="POST" action="{{ route('hr-settings-update-blood-post') }}">
                        @CSRF

                        <div class="form-grid">
                            <!-- Blood Group ID Field -->
                            <div class="form-group-modern" data-aos="fade-right" data-aos-delay="200">
                                <label class="form-label-modern">
                                    <i class="material-icons-round" style="font-size: 1.1rem; margin-right: 5px;">badge</i>
                                    Blood Group ID
                                </label>
                                <div class="input-group-modern">
                                    <div class="input-group-icon">
                                        <i class="material-icons-round">fingerprint</i>
                                    </div>
                                    <input type="text"
                                           name="blood_grp_id"
                                           value="{{ $edit_data->blood_group_id }}"
                                           readonly
                                           required
                                           class="form-control-modern"
                                           placeholder="Blood Group ID"
                                           aria-label="Blood Group ID">
                                </div>
                                @if($errors->first('blood_grp_id'))
                                    <div class="error-message">
                                        <i class="material-icons-round">error</i>
                                        {{ $errors->first('blood_grp_id') }}
                                    </div>
                                @endif
                            </div>

                            <!-- Blood Group Name Field -->
                            <div class="form-group-modern" data-aos="fade-right" data-aos-delay="300">
                                <label class="form-label-modern">
                                    <i class="material-icons-round" style="font-size: 1.1rem; margin-right: 5px;">healing</i>
                                    Blood Group Name
                                </label>
                                <div class="input-group-modern">
                                    <div class="input-group-icon">
                                        <i class="material-icons-round">bloodtype</i>
                                    </div>
                                    <input type="text"
                                           name="blood_grp_name"
                                           value="{{ $edit_data->blood_group }}"
                                           minlength="1"
                                           maxlength="3"
                                           required
                                           class="form-control-modern"
                                           placeholder="Enter blood group (e.g., A+, B-, O+)"
                                           aria-label="Blood Group Name"
                                           id="bloodGroupName"
                                           oninput="updateBloodGroupPreview(this.value)">
                                </div>
                                <div class="char-count" id="bloodGroupNameCount">{{ strlen($edit_data->blood_group) }}/3 characters</div>
                                @if($errors->first('blood_grp_name'))
                                    <div class="error-message">
                                        <i class="material-icons-round">error</i>
                                        {{ $errors->first('blood_grp_name') }}
                                    </div>
                                @endif
                            </div>

                            <!-- Submit Button -->
                            <div class="form-group-modern" data-aos="fade-up" data-aos-delay="400">
                                <button type="submit" class="btn-modern">
                                    <i class="material-icons-round">update</i>
                                    Update Blood Group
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
        const bloodGroupNameInput = document.getElementById('bloodGroupName');
        const bloodGroupNameCount = document.getElementById('bloodGroupNameCount');

        function updateCharCount(input, countElement) {
            const length = input.value.length;
            const maxLength = input.getAttribute('maxlength');

            countElement.textContent = `${length}/${maxLength} characters`;

            // Update color based on character count
            if (length >= maxLength - 1) {
                countElement.className = 'char-count warning';
            } else if (length >= maxLength) {
                countElement.className = 'char-count danger';
            } else {
                countElement.className = 'char-count';
            }
        }

        // Update blood group preview
        function updateBloodGroupPreview(value) {
            const badge = document.querySelector('.blood-group-badge');
            if (badge && value) {
                badge.textContent = value.toUpperCase();
                badge.classList.add('animate__animated', 'animate__pulse');
                setTimeout(() => {
                    badge.classList.remove('animate__animated', 'animate__pulse');
                }, 500);
            }
        }

        // Add event listeners for character count
        if (bloodGroupNameInput) {
            bloodGroupNameInput.addEventListener('input', function() {
                updateCharCount(this, bloodGroupNameCount);
                // Auto-uppercase the input
                this.value = this.value.toUpperCase();
            });
            // Initialize count on page load
            updateCharCount(bloodGroupNameInput, bloodGroupNameCount);
        }

        // Form validation enhancement
        const form = document.querySelector('.form-modern');
        if (form) {
            form.addEventListener('submit', function(e) {
                const inputs = form.querySelectorAll('input[required]');
                let isValid = true;

                inputs.forEach(input => {
                    if (!input.value.trim()) {
                        isValid = false;
                        input.style.borderColor = 'var(--danger)';
                    } else {
                        input.style.borderColor = '';
                    }
                });

                // Validate blood group format (basic validation)
                const bloodGroupInput = document.getElementById('bloodGroupName');
                if (bloodGroupInput && bloodGroupInput.value.trim()) {
                    const bloodGroup = bloodGroupInput.value.trim();
                    const bloodGroupPattern = /^(A|B|AB|O)[+-]$/i;
                    if (!bloodGroupPattern.test(bloodGroup)) {
                        isValid = false;
                        bloodGroupInput.style.borderColor = 'var(--danger)';
                        // Show custom error message
                        if (!document.getElementById('bloodGroupFormatError')) {
                            const errorDiv = document.createElement('div');
                            errorDiv.id = 'bloodGroupFormatError';
                            errorDiv.className = 'error-message';
                            errorDiv.innerHTML = '<i class="material-icons-round">error</i> Please enter a valid blood group (e.g., A+, B-, O+, AB-)';
                            bloodGroupInput.parentNode.appendChild(errorDiv);
                        }
                    } else {
                        // Remove format error if it exists
                        const formatError = document.getElementById('bloodGroupFormatError');
                        if (formatError) {
                            formatError.remove();
                        }
                    }
                }

                if (!isValid) {
                    e.preventDefault();
                    // Add shake animation to invalid fields
                    inputs.forEach(input => {
                        if (!input.value.trim()) {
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
        const formControls = document.querySelectorAll('.form-control-modern');
        formControls.forEach(control => {
            control.addEventListener('focus', function() {
                this.parentElement.style.transform = 'translateY(-2px)';
            });

            control.addEventListener('blur', function() {
                this.parentElement.style.transform = '';
            });
        });
    });
</script>
@endsection
