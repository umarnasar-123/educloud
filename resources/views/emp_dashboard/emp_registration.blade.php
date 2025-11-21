@extends('layout.main')
@section('title', 'Employee Registration')

@section('main')
<!-- Import Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
<!-- Import Material Icons -->
<link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">
<!-- Import Animate.css -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
<!-- Import AOS (Animate On Scroll) -->
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<!-- SweetAlert2 CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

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

    /* Alert Styles */
    .alert-modern {
        border-radius: 12px;
        border: none;
        box-shadow: var(--shadow-sm);
        padding: 15px 20px;
        margin-bottom: 20px;
    }

    .alert-modern.success {
        background: rgba(76, 201, 240, 0.1);
        border-left: 4px solid var(--success);
        color: var(--dark);
    }

    .alert-modern.danger {
        background: rgba(239, 35, 60, 0.1);
        border-left: 4px solid var(--danger);
        color: var(--dark);
    }

    /* Wizard Container */
    .wizard-container {
        background: white;
        border-radius: 16px;
        box-shadow: var(--shadow-lg);
        overflow: hidden;
        margin-bottom: 30px;
    }

    .wizard-header {
        background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        color: white;
        padding: 25px 30px;
        position: relative;
    }

    .wizard-title {
        display: flex;
        align-items: center;
        gap: 12px;
        margin: 0;
    }

    .wizard-title i {
        font-size: 24px;
    }

    .wizard-title h3 {
        margin: 0;
        font-size: 1.5rem;
        font-weight: 600;
    }

    .wizard-body {
        padding: 30px;
        background: rgba(67, 97, 238, 0.02);
    }

    /* Steps Wizard */
    .wizard-steps {
        display: flex;
        justify-content: space-between;
        margin-bottom: 30px;
        position: relative;
    }

    .wizard-steps::before {
        content: '';
        position: absolute;
        top: 20px;
        left: 0;
        right: 0;
        height: 2px;
        background: #e9ecef;
        z-index: 1;
    }

    .step {
        display: flex;
        flex-direction: column;
        align-items: center;
        position: relative;
        z-index: 2;
        flex: 1;
    }

    .step-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: white;
        border: 2px solid #e9ecef;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 8px;
        transition: var(--transition);
    }

    .step.active .step-icon {
        background: var(--primary);
        border-color: var(--primary);
        color: white;
    }

    .step.completed .step-icon {
        background: var(--success);
        border-color: var(--success);
        color: white;
    }

    .step-label {
        font-size: 0.85rem;
        font-weight: 500;
        color: var(--gray);
        text-align: center;
    }

    .step.active .step-label {
        color: var(--primary);
        font-weight: 600;
    }

    /* Form Sections */
    .form-section {
        display: none;
        animation: fadeIn 0.5s ease-in-out;
    }

    .form-section.active {
        display: block;
    }

    .section-title {
        font-size: 1.3rem;
        font-weight: 600;
        color: var(--dark);
        margin-bottom: 25px;
        padding-bottom: 15px;
        border-bottom: 2px solid rgba(67, 97, 238, 0.1);
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .section-title i {
        color: var(--primary);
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

    .required::after {
        content: " *";
        color: var(--danger);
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

    .form-control-modern:read-only {
        background-color: #f8f9fa;
        color: var(--gray);
    }

    .input-group-modern {
        position: relative;
    }

    .input-group-icon {
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--primary);
    }

    /* Checkbox and Radio Styles */
    .checkbox-modern {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 10px;
    }

    .checkbox-modern input[type="checkbox"] {
        width: 18px;
        height: 18px;
        accent-color: var(--primary);
    }

    /* Wizard Navigation */
    .wizard-navigation {
        display: flex;
        justify-content: space-between;
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid #e9ecef;
    }

    .btn-wizard {
        padding: 12px 25px;
        border-radius: 8px;
        font-weight: 500;
        transition: var(--transition);
        display: flex;
        align-items: center;
        gap: 8px;
        border: 2px solid transparent;
    }

    .btn-prev {
        background: white;
        border-color: var(--gray);
        color: var(--gray);
    }

    .btn-prev:hover {
        background: var(--gray);
        color: white;
    }

    .btn-next,
    .btn-submit {
        background: var(--primary);
        color: white;
    }

    .btn-next:hover,
    .btn-submit:hover {
        background: var(--secondary);
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
    }

    .btn-submit {
        background: var(--success);
    }

    .btn-submit:hover {
        background: #3ab8d9;
    }

    /* Grid System */
    .form-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-bottom: 25px;
    }

    /* File Upload */
    .file-upload-modern {
        border: 2px dashed #e9ecef;
        border-radius: 8px;
        padding: 20px;
        text-align: center;
        transition: var(--transition);
        cursor: pointer;
    }

    .file-upload-modern:hover {
        border-color: var(--primary);
        background: rgba(67, 97, 238, 0.02);
    }

    .file-upload-icon {
        font-size: 2rem;
        color: var(--primary);
        margin-bottom: 10px;
    }

    /* Loader */
    .loader {
        display: none;
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        border: 4px solid #f3f3f3;
        border-top: 4px solid var(--primary);
        border-radius: 50%;
        width: 50px;
        height: 50px;
        animation: spin 1s linear infinite;
        z-index: 9999;
    }

    @keyframes spin {
        0% { transform: translate(-50%, -50%) rotate(0deg); }
        100% { transform: translate(-50%, -50%) rotate(360deg); }
    }

    /* Animation Classes */
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .animate-fade-in {
        animation: fadeIn 0.6s ease-out;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .form-grid {
            grid-template-columns: 1fr;
        }

        .wizard-steps {
            flex-direction: column;
            gap: 15px;
        }

        .wizard-steps::before {
            display: none;
        }

        .step {
            flex-direction: row;
            gap: 15px;
        }

        .step-icon {
            margin-bottom: 0;
        }

        .header-content {
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
        }

        .wizard-navigation {
            flex-direction: column;
            gap: 10px;
        }

        .btn-wizard {
            width: 100%;
            justify-content: center;
        }
    }

    @media (max-width: 576px) {
        .modern-header {
            padding: 20px;
        }

        .wizard-body {
            padding: 20px;
        }

        .section-title {
            font-size: 1.1rem;
        }
    }
</style>

<div class="container-fluid py-4">
    <!-- Modern Header Section -->
    <div class="modern-header" data-aos="fade-down">
        <div class="header-content">
            <div class="page-title-section">
                <h4>New Employee Enrollment</h4>
                <p class="page-subtitle">Complete the multi-step form to register a new employee</p>
            </div>
            <div class="breadcrumb-section">
                <nav class="modern-breadcrumb">
                    <a href="{{ route('dashboard') }}" class="breadcrumb-item">
                        <i class="material-icons-round">home</i>
                        <span>Home</span>
                    </a>
                    <span class="breadcrumb-separator">/</span>
                    <span class="breadcrumb-item active">New Employee Enrollment</span>
                </nav>
            </div>
        </div>
    </div>

    <!-- Alert Messages -->
    <div class="row">
        <div class="col-12">
            @if (session()->has('status'))
                <div class="alert-modern success animate-fade-in">
                    <i class="material-icons-round" style="vertical-align: middle; margin-right: 8px;">check_circle</i>
                    {{ session()->get('status') }}
                </div>
            @endif

            @if (session()->has('errors'))
                <div class="alert-modern danger animate-fade-in">
                    <i class="material-icons-round" style="vertical-align: middle; margin-right: 8px;">error</i>
                    {{ session()->get('errors') }}
                </div>
            @endif
        </div>
    </div>

    <!-- Wizard Container -->
    <div class="wizard-container" data-aos="fade-up">
        <div class="wizard-header">
            <div class="wizard-title">
                <i class="material-icons-round">person_add</i>
                <h3>Employee Registration Wizard</h3>
            </div>
        </div>

        <div class="wizard-body">
            <!-- Progress Steps -->
            <div class="wizard-steps">
                <div class="step active" data-step="1">
                    <div class="step-icon">
                        <i class="material-icons-round">person</i>
                    </div>
                    <span class="step-label">Personal Info</span>
                </div>
                <div class="step" data-step="2">
                    <div class="step-icon">
                        <i class="material-icons-round">business</i>
                    </div>
                    <span class="step-label">Employment Info</span>
                </div>
                <div class="step" data-step="3">
                    <div class="step-icon">
                        <i class="material-icons-round">school</i>
                    </div>
                    <span class="step-label">Campus & Qualification</span>
                </div>
            </div>

            <!-- Loader -->
            <div class="loader"></div>

            <!-- Registration Form -->
            <form action="{{ route('save-emp') }}" id="empForm" method="post" enctype="multipart/form-data">
                @csrf()
                <input type="hidden" id="password" name="password">

                <!-- Step 1: Personal Information -->
                <div class="form-section active" id="step-1">
                    <h4 class="section-title">
                        <i class="material-icons-round">person</i>
                        Personal Information
                    </h4>

                    <!-- Employee ID & Basic Info -->
                    <div class="form-grid">
                        <div class="form-group-modern">
                            <label class="form-label-modern required">Employee ID</label>
                            <input type="text" class="form-control-modern" name="emp_id" readonly>
                        </div>
                        <div class="form-group-modern">
                            <label class="form-label-modern required">Machine ID</label>
                            <input type="text" class="form-control-modern" name="machine_id" readonly>
                        </div>
                        <div class="form-group-modern">
                            <label class="form-label-modern required">Name Title</label>
                            <select class="form-select-modern" id="nameTitle" name="name_title" required>
                                <option value="">--- Choose ---</option>
                                @foreach ($nTitle as $nt)
                                    <option value="{{ $nt->name_title_id }}">{{ $nt->name_title }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Name Information -->
                    <div class="form-grid">
                        <div class="form-group-modern">
                            <label class="form-label-modern required">Employee Name</label>
                            <input type="text" class="form-control-modern" minlength="1" maxlength="40" name="emp_name" required>
                        </div>
                        <div class="form-group-modern">
                            <label class="form-label-modern required" id="fatherNameLabel">
                                <span id="f_name">Father Name</span>
                            </label>
                            <input type="text" class="form-control-modern" minlength="1" maxlength="40" id="fatherName" name="fatherName" required>
                        </div>
                    </div>

                    <!-- Personal Details -->
                    <div class="form-grid">
                        <div class="form-group-modern">
                            <label class="form-label-modern required">Date of Birth</label>
                            <input type="date" name="dob" class="form-control-modern" required>
                        </div>
                        <div class="form-group-modern">
                            <label class="form-label-modern required">Employee NIC</label>
                            <input type="text" name="emp_cnic" minlength="1" maxlength="15" class="form-control-modern" required>
                        </div>
                        <div class="form-group-modern">
                            <label class="form-label-modern">NIC Lifetime</label>
                            <div class="checkbox-modern">
                                <input type="checkbox" name="nic_life_time" id="nic_life_time">
                                <label for="nic_life_time">Yes</label>
                            </div>
                        </div>
                        <div class="form-group-modern">
                            <label class="form-label-modern">NIC Expiry Date</label>
                            <input type="date" name="cnic_exp_date" class="form-control-modern">
                        </div>
                    </div>

                    <!-- Religion & Personal Info -->
                    <div class="form-grid">
                        <div class="form-group-modern">
                            <label class="form-label-modern">Religion</label>
                            <select class="form-select-modern" id="religion" name="religion">
                                <option value="">--- Choose ---</option>
                                <option value="Islam" selected>Islam</option>
                                <option value="Hinduism">Hinduism</option>
                                <option value="Christianity">Christianity</option>
                                <option value="Sikhism">Sikhism</option>
                                <option value="Buddhism">Buddhism</option>
                                <option value="Ahmadi">Ahmadi</option>
                            </select>
                        </div>
                        <div class="form-group-modern">
                            <label class="form-label-modern required">Gender</label>
                            <select class="form-select-modern" id="gender" name="gender" required>
                                <option value="">-Choose-</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                            </select>
                        </div>
                        <div class="form-group-modern">
                            <label class="form-label-modern required">Marital Status</label>
                            <select class="form-select-modern" id="m_status" name="m_status" required>
                                <option value="">-Choose-</option>
                                <option value="Single">Single</option>
                                <option value="Married">Married</option>
                                <option value="Divorced">Divorced</option>
                                <option value="Widow">Widow</option>
                            </select>
                        </div>
                        <div class="form-group-modern">
                            <label class="form-label-modern">Blood Group</label>
                            <select class="form-select-modern" name="blood_group">
                                <option value="">-Choose-</option>
                                @foreach ($bGroup as $bg)
                                    <option value="{{ $bg->blood_group_id }}">{{ $bg->blood_group }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Medical & Contact Info -->
                    <div class="form-grid">
                        <div class="form-group-modern">
                            <label class="form-label-modern">Medical Plan</label>
                            <select class="form-select-modern" id="medical_policy" name="medical_policy">
                                <option value="">-Choose-</option>
                                <option value="Plan A">Plan A</option>
                                <option value="Plan B">Plan B</option>
                                <option value="Plan C">Plan C</option>
                            </select>
                        </div>
                        <div class="form-group-modern">
                            <label class="form-label-modern required">Employee Status</label>
                            <select class="form-select-modern" name="emp_status" required>
                                <option value="">-Choose-</option>
                                <option value="Active" selected>Active</option>
                                <option value="Resign">Resign</option>
                                <option value="Left">Left</option>
                                <option value="Release">Release</option>
                                <option value="Retire">Retire</option>
                                <option value="Terminated">Terminated</option>
                                <option value="Death">Death</option>
                            </select>
                        </div>
                        <div class="form-group-modern">
                            <label class="form-label-modern required">Employee Cell No</label>
                            <input type="number" class="form-control-modern" minlength="1" maxlength="11" name="emp_cell_no" required>
                        </div>
                        <div class="form-group-modern">
                            <label class="form-label-modern">House Phone No</label>
                            <input type="number" class="form-control-modern" minlength="1" maxlength="11" name="house_phone">
                        </div>
                    </div>

                    <!-- Email Addresses -->
                    <div class="form-grid">
                        <div class="form-group-modern">
                            <label class="form-label-modern">Official Email</label>
                            <input type="email" class="form-control-modern" name="official_email">
                        </div>
                        <div class="form-group-modern">
                            <label class="form-label-modern">Personal Email</label>
                            <input type="email" class="form-control-modern" name="personal_email">
                        </div>
                    </div>

                    <!-- Address Information -->
                    <div class="form-grid">
                        <div class="form-group-modern">
                            <label class="form-label-modern">Permanent Address</label>
                            <input type="text" class="form-control-modern" name="p_address">
                        </div>
                        <div class="form-group-modern">
                            <label class="form-label-modern required">Current Address</label>
                            <input type="text" class="form-control-modern" name="c_address" required>
                        </div>
                    </div>

                    <!-- Profile Picture -->
                    <div class="form-group-modern">
                        <label class="form-label-modern">Profile Picture</label>
                        <div class="file-upload-modern">
                            <div class="file-upload-icon">
                                <i class="material-icons-round">cloud_upload</i>
                            </div>
                            <p>Click to upload or drag and drop</p>
                            <small>Maximum file size: 2MB</small>
                            <input type="file" name="emp_picture" class="d-none" id="emp_picture" data-max-file-size="2M">
                        </div>
                    </div>
                </div>

                <!-- Step 2: Employment Information -->
                <div class="form-section" id="step-2">
                    <h4 class="section-title">
                        <i class="material-icons-round">work</i>
                        Employment Information
                    </h4>

                    <!-- Appointment Dates -->
                    <div class="form-grid">
                        <div class="form-group-modern">
                            <label class="form-label-modern required">Appointment Date</label>
                            <input type="date" class="form-control-modern" name="appointment_date" required>
                        </div>
                        <div class="form-group-modern">
                            <label class="form-label-modern">Confirmation Date</label>
                            <input type="date" class="form-control-modern" name="confirmation_date">
                        </div>
                        <div class="form-group-modern">
                            <label class="form-label-modern required">Working Status</label>
                            <select class="form-select-modern" name="working_status" required>
                                <option value="">--- Choose ---</option>
                                <option value="Working" selected>Working</option>
                                <option value="Not Working">Not Working</option>
                            </select>
                        </div>
                    </div>

                    <!-- Interest Options -->
                    <div class="form-grid">
                        <div class="form-group-modern">
                            <label class="form-label-modern">Interest Bearing</label>
                            <div class="checkbox-modern">
                                <input type="checkbox" name="interest_bearing" id="interest_bearing">
                                <label for="interest_bearing">Yes</label>
                            </div>
                        </div>
                        <div class="form-group-modern">
                            <label class="form-label-modern">Non-Interest Bearing</label>
                            <div class="checkbox-modern">
                                <input type="checkbox" name="non_interest_bearing" id="non_interest_bearing">
                                <label for="non_interest_bearing">Yes</label>
                            </div>
                        </div>
                    </div>

                    <!-- Department & Designation -->
                    <div class="form-grid">
                        <div class="form-group-modern">
                            <label class="form-label-modern required">Department</label>
                            <select class="form-select-modern select2" id="dept" name="dept" required>
                                <option value="">--- Choose ---</option>
                                @foreach ($departments as $depart)
                                    <option value="{{ $depart->old_departments_id1 }}">
                                        {{ $depart->department_name }} ( {{ $depart->faculty_code }} )
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group-modern">
                            <label class="form-label-modern required">Designation</label>
                            <select class="form-select-modern select2" name="designation_id" required>
                                <option value="">--- Choose ---</option>
                                @foreach ($designation as $desig)
                                    <option value="{{ $desig->designation_id }}">{{ $desig->designation }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group-modern">
                            <label class="form-label-modern required">HOD</label>
                            <select class="form-select-modern select2" name="hod" required>
                                <option value="">--- Choose ---</option>
                                @foreach ($employees as $emp)
                                    <option value="{{ $emp->emp_id }}">{{ $emp->emp_name }} - ({{ $emp->emp_id }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Location Information -->
                    <div class="form-grid">
                        <div class="form-group-modern">
                            <label class="form-label-modern required">Province</label>
                            <select class="form-select-modern select2" id="province" name="province" required>
                                <option value="">--- Choose ---</option>
                                @foreach ($province as $prov)
                                    <option value="{{ $prov->province_id }}">{{ $prov->province }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group-modern">
                            <label class="form-label-modern required">City</label>
                            <select class="form-select-modern select2" id="city" name="city" required>
                                <option value="">--- Choose City ---</option>
                            </select>
                        </div>
                        <div class="form-group-modern">
                            <label class="form-label-modern required">Nationality</label>
                            <select class="form-select-modern select2" name="nationality" required>
                                <option value="">--- Choose ---</option>
                                @foreach ($nationality as $nat)
                                    <option value="{{ $nat->nationality_id }}">{{ $nat->nationality }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Employment Category -->
                    <div class="form-grid">
                        <div class="form-group-modern">
                            <label class="form-label-modern required">Category</label>
                            <select class="form-select-modern" name="category" required>
                                <option value="">--- Choose ---</option>
                                @foreach ($category as $cat => $key)
                                    <option value="{{ $cat }}">{{ $key }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group-modern">
                            <label class="form-label-modern required">Type</label>
                            <select class="form-select-modern" name="type" required>
                                <option value="">--- Choose ---</option>
                                <option value="Fulltime">Fulltime</option>
                                <option value="Visiting">Visiting</option>
                            </select>
                        </div>
                        <div class="form-group-modern">
                            <label class="form-label-modern required">Appointment Nature</label>
                            <select class="form-select-modern" name="appointment_nature_id" required>
                                <option value="">--- Choose ---</option>
                                @foreach ($appointment_nature as $an)
                                    <option value="{{ $an->appointment_nature_id }}">{{ $an->appointment_nature }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Joining Dates -->
                    <div class="form-grid">
                        <div class="form-group-modern">
                            <label class="form-label-modern required">Initial Joining Date</label>
                            <input type="date" class="form-control-modern" name="initial_joining_date" required>
                        </div>
                        <div class="form-group-modern">
                            <label class="form-label-modern">From Date</label>
                            <input type="date" class="form-control-modern" name="from_date">
                        </div>
                        <div class="form-group-modern">
                            <label class="form-label-modern">To Date</label>
                            <input type="date" class="form-control-modern" name="to_date">
                        </div>
                    </div>

                    <!-- Salary Information -->
                    <div class="form-grid">
                        <div class="form-group-modern">
                            <label class="form-label-modern required">Grade</label>
                            <select class="form-select-modern" name="grade" required>
                                <option value="">--- Choose ---</option>
                                @for ($i = 1; $i <= 9; $i++)
                                    <option value="{{ $i }}">{{ $i }}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="form-group-modern">
                            <label class="form-label-modern required">Payscale</label>
                            <select class="form-select-modern" name="payscale" required>
                                <option value="">--- Choose ---</option>
                                @for ($b = 1; $b <= 40; $b++)
                                    <option value="{{ $b }}">{{ $b }}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="form-group-modern">
                            <label class="form-label-modern required">Salary</label>
                            <input type="number" class="form-control-modern" name="gross_salary" required>
                        </div>
                    </div>
                </div>

                <!-- Step 3: Campus & Qualification -->
                <div class="form-section" id="step-3">
                    <h4 class="section-title">
                        <i class="material-icons-round">business</i>
                        Campus Information
                    </h4>

                    <div class="form-grid">
                        <div class="form-group-modern">
                            <label class="form-label-modern">Institute</label>
                            <select class="form-select-modern select2" id="institute_id" name="institute_id">
                                <option value="">--- Choose ---</option>
                                @php
                                    $institute = DB::table('acc_institute')->orderBy('institute_name', 'ASC')->get();
                                @endphp
                                @foreach ($institute as $i)
                                    <option value="{{ $i->institute_code }}">{{ $i->institute_name }} ({{ $i->institute_code }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group-modern">
                            <label class="form-label-modern required">Project / Campus</label>
                            <select class="form-select-modern select2" id="project" name="campus" required>
                                <option value="">--- Choose ---</option>
                            </select>
                        </div>
                        <div class="form-group-modern">
                            <label class="form-label-modern required">Faculty</label>
                            <select class="form-select-modern select2" id="faculties" name="faculty" required>
                                <option value="">--- Choose ---</option>
                            </select>
                        </div>
                        <div class="form-group-modern">
                            <label class="form-label-modern">Department</label>
                            <select class="form-select-modern select2" id="department" name="department">
                                <option value="">--- Choose Dept ---</option>
                            </select>
                        </div>
                    </div>

                    <h4 class="section-title" style="margin-top: 40px;">
                        <i class="material-icons-round">school</i>
                        Last Qualification
                    </h4>

                    <div class="form-grid">
                        <div class="form-group-modern">
                            <label class="form-label-modern">Qualification</label>
                            <select class="form-select-modern" name="qualification">
                                <option value="">--- Choose ---</option>
                                @foreach ($qualification as $qua)
                                    <option value="{{ $qua->qualification_id }}">{{ $qua->qualification }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group-modern">
                            <label class="form-label-modern">Subject</label>
                            <select class="form-select-modern" name="subject">
                                <option value="">--- Choose ---</option>
                                @foreach ($subject as $sub)
                                    <option value="{{ $sub->sub_id }}">{{ $sub->sub_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group-modern">
                            <label class="form-label-modern">Institute</label>
                            <input type="text" class="form-control-modern" name="institute">
                        </div>
                        <div class="form-group-modern">
                            <label class="form-label-modern">GPA / Percentage</label>
                            <input type="text" class="form-control-modern" minlength="1" maxlength="4" name="gpa">
                        </div>
                    </div>
                </div>

                <!-- Wizard Navigation -->
                <div class="wizard-navigation">
                    <button type="button" class="btn-wizard btn-prev" id="prevBtn" style="display: none;">
                        <i class="material-icons-round">arrow_back</i>
                        Previous
                    </button>
                    <button type="button" class="btn-wizard btn-next" id="nextBtn">
                        Next
                        <i class="material-icons-round">arrow_forward</i>
                    </button>
                    <button type="submit" class="btn-wizard btn-submit" id="submitBtn" style="display: none;">
                        <i class="material-icons-round">check</i>
                        Submit Registration
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Initialize AOS -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true
        });

        // Wizard functionality
        let currentStep = 1;
        const totalSteps = 3;

        function showStep(step) {
            // Hide all sections
            document.querySelectorAll('.form-section').forEach(section => {
                section.classList.remove('active');
            });

            // Show current section
            document.getElementById(`step-${step}`).classList.add('active');

            // Update steps
            document.querySelectorAll('.step').forEach((stepEl, index) => {
                if (index + 1 < step) {
                    stepEl.classList.add('completed');
                    stepEl.classList.remove('active');
                } else if (index + 1 === step) {
                    stepEl.classList.add('active');
                    stepEl.classList.remove('completed');
                } else {
                    stepEl.classList.remove('active', 'completed');
                }
            });

            // Update navigation buttons
            document.getElementById('prevBtn').style.display = step === 1 ? 'none' : 'flex';
            document.getElementById('nextBtn').style.display = step === totalSteps ? 'none' : 'flex';
            document.getElementById('submitBtn').style.display = step === totalSteps ? 'flex' : 'none';
        }

        // Navigation event listeners
        document.getElementById('nextBtn').addEventListener('click', function() {
            if (validateStep(currentStep)) {
                currentStep++;
                showStep(currentStep);
            }
        });

        document.getElementById('prevBtn').addEventListener('click', function() {
            currentStep--;
            showStep(currentStep);
        });

        // Step validation
        function validateStep(step) {
            const currentSection = document.getElementById(`step-${step}`);
            const requiredFields = currentSection.querySelectorAll('[required]');
            let isValid = true;

            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    isValid = false;
                    field.style.borderColor = 'var(--danger)';

                    // Add shake animation
                    field.classList.add('animate__animated', 'animate__headShake');
                    setTimeout(() => {
                        field.classList.remove('animate__animated', 'animate__headShake');
                    }, 1000);
                } else {
                    field.style.borderColor = '';
                }
            });

            if (!isValid) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Required Fields',
                    text: 'Please fill all required fields before proceeding.',
                    confirmButtonColor: 'var(--primary)'
                });
            }

            return isValid;
        }

        // File upload functionality
        const fileUpload = document.querySelector('.file-upload-modern');
        const fileInput = document.getElementById('emp_picture');

        fileUpload.addEventListener('click', function() {
            fileInput.click();
        });

        fileInput.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                const fileName = this.files[0].name;
                fileUpload.innerHTML = `
                    <div class="file-upload-icon">
                        <i class="material-icons-round">check_circle</i>
                    </div>
                    <p>${fileName}</p>
                    <small>File selected successfully</small>
                `;
            }
        });

        // Initialize the wizard
        showStep(currentStep);

        // Generate password on page load
        generateAndSetPassword();
    });

    // Password generation function
    function generateAndSetPassword() {
        let password = generatePassword();
        document.getElementById('password').value = password;
    }

    function generatePassword() {
        const lowerCaseChars = "abcdefghijklmnopqrstuvwxyz";
        const upperCaseChars = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
        const numbers = "0123456789";
        const specialChars = "@#$%&*";

        let password = "";

        password += getRandomPassword(lowerCaseChars, 3);
        password += getRandomPassword(upperCaseChars, 3);
        password += getRandomPassword(numbers, 2);
        password += getRandomPassword(specialChars, 2);

        return shufflePassword(password);
    }

    function getRandomPassword(charset, count) {
        let chars = "";
        for (let i = 0; i < count; i++) {
            const randomIndex = Math.floor(Math.random() * charset.length);
            chars += charset[randomIndex];
        }
        return chars;
    }

    function shufflePassword(str) {
        const arr = str.split('');
        for (let i = arr.length - 1; i > 0; i--) {
            const j = Math.floor(Math.random() * (i + 1));
            [arr[i], arr[j]] = [arr[j], arr[i]];
        }
        return arr.join('');
    }
</script>

<!-- Include your existing script files -->
@section('script')
<script src="{{ asset('public/assets/node_modules/wizard/jquery.steps.min.js') }}"></script>
<script src="{{ asset('public/assets/node_modules/wizard/jquery.validate.min.js') }}"></script>
<script src="{{ asset('public/assets/node_modules/sweetalert2/dist/sweetalert2.min.js') }}"></script>
<script src="{{ asset('public/assets/node_modules/dropify/dist/js/dropify.min.js') }}"></script>
<script src="{{ asset('public/assets/node_modules/inputmask/dist/min/jquery.inputmask.bundle.min.js') }}"></script>

<script>
    $(document).ready(function() {
        // Your existing jQuery functionality
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // Existing AJAX calls and event handlers
        $("#m_status").change(function() {
            var m_status = $("#m_status").val();
            var gender = $("#gender").val();

            if ((m_status == 'Married' || m_status == 'Widow') && gender == 'Female') {
                $("#f_name").html('Husband Name');
            } else if (gender == 'Male') {
                $("#f_name").html('Father Name');
            } else {
                $("#f_name").html('Father Name');
            }
        });

        $("#gender").change(function() {
            var m_status = $("#m_status").val();
            var gender = $("#gender").val();

            if ((m_status == 'Married' || m_status == 'Widow') && gender == 'Female') {
                $("#f_name").html('Husband Name');
            } else if (gender == 'Male') {
                $("#f_name").html('Father Name');
            } else {
                $("#f_name").html('Father Name');
            }
        });

        $("#province").change(function() {
            var province_id = $("#province").val();
            var _token = $('meta[name="csrf-token"]').attr('content');

            $.ajax({
                url: "{{ route('get_emp_city') }}",
                type: "POST",
                data: {
                    _token: _token,
                    province_id: province_id
                },
                success: function(data) {
                    $("#city").html(data);
                }
            });
        });

        // Institute change handler
        $('#institute_id').change(function() {
            $.ajax({
                url: '{{ route('getProjectAndFaculty') }}',
                type: 'POST',
                data: {
                    ins_code: $('#institute_id').val(),
                },
                beforeSend: function() {
                    $('.loader').show();
                },
                complete: function() {
                    $('.loader').hide();
                },
                success: function(response) {
                    $('#project').empty();
                    $('#faculties').empty();
                    $('#department').empty();

                    $.each(response.projects, function(index, item) {
                        let selected = '';
                        if (response.project_id == item.project_code) {
                            selected = 'selected';
                        }
                        $('#project').append('<option value="' + item.old_id + '" ' + selected + '>' + item.project_name + ' (' + item.project_code + ')</option>');
                    });

                    $.each(response.faculties, function(index, item) {
                        let selected = '';
                        if (response.faculty_id == item.faculty_code) {
                            selected = 'selected';
                        }
                        $('#faculties').append('<option value="' + item.old_faculty_id1 + '" ' + selected + '>' + item.faculty_name + ' (' + item.faculty_code + ')</option>');
                    });

                    $('#department').append('<option value="" selected>Select</option>');
                    $.each(response.departments, function(index, item) {
                        $('#department').append('<option value="' + item.old_departments_id1 + '">' + item.department_name + '</option>');
                    });
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                }
            });
        });

        // Initialize Select2
        $('.select2').select2({
            width: '100%',
            placeholder: 'Select an option',
            allowClear: true
        });
    });
</script>
@endsection
@endsection
