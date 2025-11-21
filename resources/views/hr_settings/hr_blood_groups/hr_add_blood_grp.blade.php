@extends('layout.main')
@section('title', 'HR Add New Blood Group')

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
        background: linear-gradient(135deg, #ff6b6b 0%, #ee5a52 100%);
        color: white;
        padding: 15px;
        border-radius: 8px;
        text-align: center;
        margin-bottom: 20px;
        transition: var(--transition);
    }

    .blood-group-preview:hover {
        transform: scale(1.02);
    }

    .blood-group-label {
        font-size: 0.8rem;
        opacity: 0.9;
        margin-bottom: 5px;
    }

    .blood-group-value {
        font-size: 2rem;
        font-weight: 700;
        text-shadow: 0 2px 4px rgba(0,0,0,0.3);
    }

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

    /* Common Blood Groups Hint */
    .blood-groups-hint {
        background: #f8f9fa;
        border: 1px solid #e9ecef;
        border-radius: 8px;
        padding: 15px;
        margin-top: 20px;
    }

    .hint-title {
        font-size: 0.9rem;
        font-weight: 600;
        color: var(--dark);
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .common-blood-groups {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .blood-group-tag {
        background: white;
        border: 1px solid #e9ecef;
        border-radius: 6px;
        padding: 4px 8px;
        font-size: 0.8rem;
        font-weight: 500;
        color: var(--danger);
        transition: var(--transition);
    }

    .blood-group-tag:hover {
        background: var(--danger);
        color: white;
        cursor: pointer;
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
                <h4>HR Add New Blood Group</h4>
                <p class="page-subtitle">Add new blood group types to the system</p>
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
                        <span>Blood Group List</span>
                    </a>
                    <span class="breadcrumb-separator">/</span>
                    <span class="breadcrumb-item active">Add New Blood Group</span>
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
                            <h3 class="card-title-modern">Add New Blood Group</h3>
                            <p class="card-subtitle-modern">Create a new blood group entry</p>
                        </div>
                    </div>
                </div>

                <div class="card-body-modern">
                    <!-- Blood Group Preview -->
                    <div class="blood-group-preview" id="bloodGroupPreview" data-aos="zoom-in">
                        <div class="blood-group-label">PREVIEW</div>
                        <div class="blood-group-value" id="previewValue">-</div>
                    </div>

                    <form class="form-modern" method="POST" action="{{ route('hr-settings-add-blood-post') }}">
                        @CSRF

                        <div class="form-group-modern" data-aos="fade-right" data-aos-delay="100">
                            <label class="form-label-modern">
                                <i class="material-icons-round" style="font-size: 1.1rem; margin-right: 5px;">fingerprint</i>
                                Blood Group ID
                            </label>
                            <div class="input-group-modern">
                                <div class="input-group-icon">
                                    <i class="material-icons-round">badge</i>
                                </div>
                                <input type="text"
                                       name="blood_grp_id"
                                       value="{{ $id }}"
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

                        <div class="form-group-modern" data-aos="fade-right" data-aos-delay="200">
                            <label class="form-label-modern">
                                <i class="material-icons-round" style="font-size: 1.1rem; margin-right: 5px;">healing</i>
                                Blood Group Name
                            </label>
                            <div class="input-group-modern">
                                <div class="input-group-icon">
                                    <i class="material-icons-round">water_drop</i>
                                </div>
                                <input type="text"
                                       name="blood_grp_name"
                                       minlength="1"
                                       maxlength="3"
                                       required
                                       class="form-control-modern"
                                       placeholder="e.g., A+, B-, O+"
                                       aria-label="Blood Group Name"
                                       id="bloodGroupName"
                                       oninput="updateBloodGroupPreview()">
                            </div>
                            <div class="char-count" id="bloodGroupNameCount">0/3 characters</div>
                            @if($errors->first('blood_grp_name'))
                                <div class="error-message">
                                    <i class="material-icons-round">error</i>
                                    {{ $errors->first('blood_grp_name') }}
                                </div>
                            @endif
                        </div>

                        <!-- Common Blood Groups Hint -->
                        <div class="blood-groups-hint" data-aos="fade-up" data-aos-delay="300">
                            <div class="hint-title">
                                <i class="material-icons-round" style="font-size: 1rem;">lightbulb</i>
                                Common Blood Groups
                            </div>
                            <div class="common-blood-groups">
                                <div class="blood-group-tag" onclick="fillBloodGroup('A+')">A+</div>
                                <div class="blood-group-tag" onclick="fillBloodGroup('A-')">A-</div>
                                <div class="blood-group-tag" onclick="fillBloodGroup('B+')">B+</div>
                                <div class="blood-group-tag" onclick="fillBloodGroup('B-')">B-</div>
                                <div class="blood-group-tag" onclick="fillBloodGroup('AB+')">AB+</div>
                                <div class="blood-group-tag" onclick="fillBloodGroup('AB-')">AB-</div>
                                <div class="blood-group-tag" onclick="fillBloodGroup('O+')">O+</div>
                                <div class="blood-group-tag" onclick="fillBloodGroup('O-')">O-</div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="form-group-modern" data-aos="fade-up" data-aos-delay="400">
                            <button type="submit" class="btn-modern">
                                <i class="material-icons-round">add_circle</i>
                                Add Blood Group
                            </button>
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

        // Blood group preview functionality
        function updateBloodGroupPreview() {
            const bloodGroupInput = document.getElementById('bloodGroupName');
            const previewValue = document.getElementById('previewValue');
            const bloodGroupPreview = document.getElementById('bloodGroupPreview');

            if (bloodGroupInput.value.trim() !== '') {
                previewValue.textContent = bloodGroupInput.value.toUpperCase();
                bloodGroupPreview.classList.add('animate-pulse');
                setTimeout(() => {
                    bloodGroupPreview.classList.remove('animate-pulse');
                }, 600);
            } else {
                previewValue.textContent = '-';
            }
        }

        // Fill blood group from common tags
        window.fillBloodGroup = function(bloodGroup) {
            const bloodGroupInput = document.getElementById('bloodGroupName');
            bloodGroupInput.value = bloodGroup;
            updateBloodGroupPreview();

            // Add focus and animation
            bloodGroupInput.focus();
            bloodGroupInput.classList.add('animate__animated', 'animate__pulse');
            setTimeout(() => {
                bloodGroupInput.classList.remove('animate__animated', 'animate__pulse');
            }, 1000);
        }

        // Character count functionality
        const bloodGroupNameInput = document.getElementById('bloodGroupName');
        const bloodGroupNameCount = document.getElementById('bloodGroupNameCount');

        function updateCharCount() {
            const length = bloodGroupNameInput.value.length;
            const maxLength = bloodGroupNameInput.getAttribute('maxlength');

            bloodGroupNameCount.textContent = `${length}/${maxLength} characters`;

            // Update color based on character count
            if (length >= maxLength) {
                bloodGroupNameCount.className = 'char-count danger';
            } else {
                bloodGroupNameCount.className = 'char-count';
            }
        }

        // Add event listeners
        if (bloodGroupNameInput) {
            bloodGroupNameInput.addEventListener('input', function() {
                updateCharCount();
                updateBloodGroupPreview();
            });
            // Initialize on page load
            updateCharCount();
            updateBloodGroupPreview();
        }

        // Form validation enhancement
        const form = document.querySelector('.form-modern');
        if (form) {
            form.addEventListener('submit', function(e) {
                const bloodGroupInput = document.getElementById('bloodGroupName');

                if (!bloodGroupInput.value.trim()) {
                    e.preventDefault();
                    bloodGroupInput.style.borderColor = 'var(--danger)';
                    bloodGroupInput.classList.add('animate__animated', 'animate__headShake');
                    setTimeout(() => {
                        bloodGroupInput.classList.remove('animate__animated', 'animate__headShake');
                    }, 1000);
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
