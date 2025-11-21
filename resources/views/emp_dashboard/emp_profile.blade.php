@extends('layout.main')
@section('title', 'Employee Registration')

@section('main')
    <?php
    //$emp_id=request('id');
    $emp_id = $emp->emp_id;
    //dd($emp_id);

    $date = \Carbon\Carbon::parse($emp->initial_joining_date);
    $now = \Carbon\Carbon::now();

    $diffDays = $date->diffInDays($now);
    $diffMonth = $date->diffInMonths($now);
    $diffYear = $date->diffInYears($now);
    ?>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<!-- Animate.css -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
<style>
    :root {
        /* Color System */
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
        --gray-light: #e9ecef;

        /* Spacing */
        --spacing-xs: 0.25rem;
        --spacing-sm: 0.5rem;
        --spacing-md: 1rem;
        --spacing-lg: 1.5rem;
        --spacing-xl: 2rem;
        --spacing-xxl: 2.5rem;

        /* Border Radius */
        --border-radius-sm: 8px;
        --border-radius: 12px;
        --border-radius-lg: 16px;

        /* Shadows */
        --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.12), 0 1px 2px rgba(0, 0, 0, 0.24);
        --shadow-md: 0 4px 6px rgba(0, 0, 0, 0.1), 0 1px 3px rgba(0, 0, 0, 0.08);
        --shadow-lg: 0 10px 25px rgba(0, 0, 0, 0.1), 0 5px 10px rgba(0, 0, 0, 0.05);
        --shadow-xl: 0 20px 40px rgba(0, 0, 0, 0.15), 0 10px 10px rgba(0, 0, 0, 0.05);

        /* Transitions */
        --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        --transition-fast: all 0.15s ease-in-out;
    }

    body {
        font-family: 'Poppins', sans-serif;
        background: #f5f7ff;
        color: var(--dark);
    }

    .page-titles {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        box-shadow: var(--shadow-md);
    }

    .text-themecolor {
        color: var(--primary);
        font-weight: 700;
    }

    .breadcrumb-item a {
        color: var(--primary);
        text-decoration: none;
        transition: var(--transition);
    }

    .breadcrumb-item a:hover {
        color: var(--secondary);
        text-decoration: underline;
    }

    .card {
        border: none;
        border-radius: 12px;
        box-shadow: var(--shadow-md);
        transition: var(--transition);
        overflow: hidden;
        border-left: 4px solid var(--success-dark);
        border: 1px solid #4361ee !important;
        box-shadow: 0 0 5px #3f37c9 !important;
        border-radius: var(--border-radius) !important;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
    }

    .card-body {
        padding: 2rem;

    }

    .card-title {
        color: var(--success-dark);
        font-weight: 600;
        margin-bottom: 1.5rem;
        padding-bottom: 0.5rem;
        border-bottom: 1px solid rgba(0, 0, 0, 0.1);
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .alert {
        border-radius: 8px;
        border: none;
        padding: 1rem 1.5rem;
        margin-bottom: 1.5rem;
        box-shadow: var(--shadow-md);
    }

    .alert-danger {
        background: linear-gradient(90deg, #ffe0e0 60%, #f0e9ff 100%);
        color: var(--danger);
        border-left: 4px solid var(--danger);
    }

    .alert-success {
        background: linear-gradient(90deg, #e0ffe7 60%, #e9f0ff 100%);
        color: var(--success-dark);
        border-left: 4px solid var(--success-dark);
    }

    .form-label {
        font-weight: 600;
        color: var(--dark);
        margin-bottom: 0.7rem;
    }

    .input-group {
        border-radius: 8px;
        overflow: hidden;
        transition: var(--transition);
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    }

    .input-group:focus-within {
        box-shadow: 0 0 0 0.2rem rgba(67, 97, 238, 0.25);
        transform: translateY(-2px);
    }

    .input-group-text {
        background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        color: white;
        border: none;
        padding: 0.75rem 1rem;
    }

    .form-control {
        border: 1px solid #ced4da;
        transition: var(--transition);
    }

    .form-control:focus {
        border-color: var(--primary);
        box-shadow: none;
    }

    .password-toggle {
        background: #f8f9fa;
        border: 1px solid #ced4da;
        border-left: none;
        cursor: pointer;
        transition: var(--transition);
    }

    .password-toggle:hover {
        background: #e9ecef;
    }

    .password-strength {
        height: 5px;
        border-radius: 3px;
        margin-top: 0.5rem;
        background: #eee;
        overflow: hidden;
        position: relative;
    }

    .password-strength-bar {
        height: 100%;
        width: 0;
        border-radius: 3px;
        transition: var(--transition);
    }

    .password-requirements {
        background: #fff9e6;
        border-radius: 8px;
        padding: 1rem 1.5rem 1rem 2.5rem;
        margin-top: 1rem;
        border-left: 4px solid var(--warning);
        font-size: 0.9rem;
    }

    .password-requirements ul {
        margin-bottom: 0;
        list-style-type: none;
        padding-left: 0;
    }

    .password-requirements li {
        position: relative;
        margin-bottom: 0.4rem;
    }

    .password-requirements li:before {
        content: "•";
        color: var(--warning);
        font-weight: bold;
        position: absolute;
        left: -1.2rem;
    }

    .password-requirements li.requirement-met {
        color: var(--success-dark);
    }

    .password-requirements li.requirement-met:before {
        content: "✓";
        color: var(--success-dark);
    }

    .btn-clr {
        background: linear-gradient(135deg, var(--success-dark) 0%, #00a371 100%);
        color: white;
        border: none;
        border-radius: 8px;
        padding: 0.8rem 1.5rem;
        font-weight: 600;
        transition: var(--transition);
        box-shadow: 0 4px 8px rgba(0, 194, 146, 0.3);
    }

    .btn-clr:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 12px rgba(0, 194, 146, 0.4);
    }

    .file-upload {
        position: relative;
        overflow: hidden;
        display: inline-block;
        width: 100%;
    }

    .file-upload-btn {
        background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        color: white;
        border: none;
        border-radius: 8px;
        padding: 0.8rem 1.5rem;
        font-weight: 600;
        transition: var(--transition);
        box-shadow: 0 4px 8px rgba(67, 97, 238, 0.3);
        width: 100%;
        text-align: center;
        cursor: pointer;
    }

    .file-upload-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 12px rgba(67, 97, 238, 0.4);
    }

    .file-upload-input {
        position: absolute;
        left: 0;
        top: 0;
        opacity: 0;
        width: 100%;
        height: 100%;
        cursor: pointer;
    }

    .file-name {
        margin-top: 0.5rem;
        font-size: 0.9rem;
        color: var(--gray);
    }

    /* Animations */
    .animate-fade-in {
        animation: fadeIn 0.6s ease forwards;
    }

    .animate-slide-up {
        animation: slideUp 0.6s ease forwards;
    }

    .animate-bounce-in {
        animation: bounceIn 0.6s ease forwards;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
        }

        to {
            opacity: 1;
        }
    }

    @keyframes slideUp {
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

    .delay-1 {
        animation-delay: 0.1s;
    }

    .delay-2 {
        animation-delay: 0.2s;
    }

    .delay-3 {
        animation-delay: 0.3s;
    }

    /* Validation styles */
    .is-invalid {
        border-color: var(--danger) !important;
    }

    .invalid-feedback {
        color: var(--danger);
        font-size: 0.85rem;
        margin-top: 0.25rem;
        display: block;
    }

    .validation-error {
        animation: shake 0.5s ease-in-out;
    }

    /* Dashboard Header */
    .dashboard-header {
        background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        color: white;
        padding: var(--spacing-xl);
        border-radius: var(--border-radius);
        margin-bottom: var(--spacing-xl);
        box-shadow: var(--shadow-xl);
        position: relative;
        overflow: hidden;
        z-index: 1;
    }

    .dashboard-header::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: linear-gradient(to bottom right,
                rgba(76, 201, 240, 0.1),
                rgba(67, 97, 238, 0.1),
                rgba(247, 37, 133, 0.1));
        transform: rotate(45deg);
        z-index: -1;
        animation: gradientRotate 15s linear infinite;
    }

    .dashboard-header h1 {
        font-size: 2.2rem;
        font-weight: 700;
        margin-bottom: var(--spacing-sm);
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .dashboard-header p {
        font-weight: 400;
        opacity: 0.9;
        max-width: 800px;
        font-size: 1.1rem;
        margin: 0;
    }


    @keyframes shake {

        0%,
        100% {
            transform: translateX(0);
        }

        25% {
            transform: translateX(-5px);
        }

        75% {
            transform: translateX(5px);
        }
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .card-body {
            padding: 1.5rem;
        }

        .page-titles {
            padding: 1rem;
        }
    }
</style>


     <header class="dashboard-header" role="banner">
            <h1>Employee Profile Update</h1>
            <p>This form is for maintaining your official professional profile. Review each section carefully to ensure your professional record is accurate and complete.</p>
        </header>

    <div class="row">
        {{-- <div class="col-4">
            <div class="card">
                <div class="card-body" style="background: #fb9678;height: 242px;">
                    <h4 class="card-title" style="font-weight: 700;">{{ $emp->emp_name }}({{$emp->emp_status}})</h4>
                    @if ($emp->father_name != null)<strong style="font-weight: 700;">Father Name:</strong> {{ $emp->father_name }}@endif <br>
                    @if ($emp->initial_joining_date != null)<strong style="font-weight: 700;">Initial Joining Date:</strong> {{ date('d-M-Y', strtotime($emp->initial_joining_date)) }} @endif<br>
                    @if ($emp->dob != null)<strong style="font-weight: 700;">DOB:</strong> {{ date('d-M-Y', strtotime($emp->dob)) }}@endif <br>
                    <strong style="font-weight: 700;">Service Period:</strong> Days: {{ $diffDays }} | Month: {{ $diffMonth }} | Year: {{ $diffYear }}<br>
                    <strong style="font-weight: 700;">Department:</strong> {{ $empDepartment->department_name }}<br>
                    <strong style="font-weight: 700;">Designation:</strong> {{ $empDesignation->designation }}<br>
                    <strong style="font-weight: 700;">Faculty:</strong> {{ $empFaculty->faculty }}<br>
                    <strong style="font-weight: 700;">Campus:</strong> {{ $empCampus->project }}<br>
                    <strong style="font-weight: 700;">Appointment nature:</strong> {{ $emp_appointment->appointment_nature }}
                </div>
            </div>
        </div>
        <div class="col-4">
            <div class="card">
                <div class="card-body" style="background: #ffdfd6;height: 242px;">
                    <h4 class="card-title">Search Employee</h4>

                    <form id="searchEmpForm" class="mt-4" method="post" action="{{route('search-emp')}}">
                        @csrf
                        <div class="form-group">
                            <input type="text" class="form-control" id="search" name="search" placeholder="Employee ID or Name" required>
                            <small id="emailHelp" class="form-text text-muted">Search Employee by name or by ID</small>
                            <div id="searchError" class="alert-danger"></div>
                        </div>
                        <button id="searchBtn" type="button" class="btn btn-dark">Search</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-4">
            <div class="card">
                <div class="card-body" style="background: #d4f0fc;height: 242px;">
                    @if (file_exists(public_path('hr_emp_official_image/' . $emp_id . '.jpg')))
                        <img src="{{asset('hr_emp_official_image/'.$emp_id.'.jpg')}}" width="25%">
                    @else
                        <img src="{{asset('hr_emp_official_image/avatar.png')}}" width="25%">
                    @endif

                    <div style="float: right;">
                        <form class="" method="post" action="{{route('print-emp-breakdown')}}" target="_blank">
                            @csrf
                            <input type="hidden" name="emp_id" value="{{$emp->emp_id}}">
                            <button type="submit" class="btn btn-dark"><i class="fas fa-address-card"></i> Salary Processing Report</button>
                        </form>
                        <br>
                        <form class="" method="post" action="{{route('activation-profile')}}" target="_blank" >
                            @csrf
                            <input type="hidden" name="emp_id" value="{{$emp->emp_id}}">
                            <button type="submit" class="btn btn-primary"><i class="fas fa-address-card"></i> Profile Activation Report</button>
                        </form>

                        @if (file_exists(public_path('hr_emp_official_image/avatar.png')))
                            <form class="mt-4" method="post" action="{{route('print-emp')}}" style="float:left;">
                                @csrf
                                <input type="hidden" name="emp_id" value="{{$emp->emp_id}}">
                                <button type="submit" class="btn btn-success"><i class="fas fa-address-card"></i> Print Profile</button>
                            </form>
                            <form class="mt-4" method="post" action="{{route('hec-emp')}}" style="float:left; padding-left:20px">
                                @csrf
                                <input type="hidden" name="emp_id" value="{{$emp->emp_id}}">
                                <button type="submit" class="btn btn-dark"><i class="fas fa-address-card"></i> Print HEC Profile</button>
                            </form>
                        @else
                            <h1 style="color: red;font-size: 20px;" >Image not found Please insert image! </h1>
                            <button class="btn btn-success"><i class="fas fa-address-card"></i> Print Profile</button>
                            <button class="btn btn-dark"><i class="fas fa-address-card"></i> Print HEC Profile</button>
                        @endif


                    </div>



                </div>
            </div>
        </div> --}}
        <div class="col-md-12">
            @if (session()->has('status'))
                <div class="alert alert-success">
                    {{ session()->get('status') }}
                </div>
            @endif

            @if (session()->has('errors'))
                <div class="alert alert-danger">
                    {{ session()->get('errors') }}
                </div>
            @endif

            @if (!empty($emp_id))
                <div class="ribbon-wrapper card text-center">
                    <div class="ribbon ribbon-default">Profile Status</div>
                    <p class="ribbon-content">
                        @if ($profile_status->profile_status == 'Locked')
                            <div id="lockedProfile">Your Profile has been Locked</div>
                        @else
                            <button id="lockProfile" class="btn waves-effect waves-light btn-info">I have successfully
                                verified and updated all information. Please lock</button>
                        @endif

                    </p>
                </div>
            @endif
            <div class="card wizard-content">
                <div class="card-body" style="background: #cfcfd6">
                    <form action="{{ route('update-emp-profile') }}" id="empForm" class="validation-wizard wizard-circle"
                        method="post" enctype="multipart/form-data">
                        <!-- Step 1 -->
                        @csrf()
                        <h6>Personal Information</h6>
                        <section>
                            <br>
                            <hr><br>
                            <div class="row">
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wlastName2"> Emp ID : </label>
                                        <p class="font-weight-bold">{{ $emp->emp_id }}</p>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wdate2">Machine ID : </label>
                                        <p class="font-weight-bold">{{ $emp->machine_id }}</p>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wlastName2"> Employee Name : </label>
                                        <p class="font-weight-bold">{{ $emp->emp_name }}</p>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wlastName2">
                                            @if ($emp->marital_status == 'Married' && $emp->gender == 'Female')
                                                Husband Name :
                                            @else
                                                Father Name :
                                            @endif
                                        </label>
                                        <p class="font-weight-bold">{{ $emp->father_name }}</p>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wdate2">Date of Birth : </label>
                                        <p class="font-weight-bold">{{ date('d-M-Y', strtotime($emp->dob)) }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="row">

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wphoneNumber2">Employe NIC : </label>
                                        <p class="font-weight-bold">{{ $emp->nic }}</p>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wemailAddress2"> NIC Expiry Date : </label>
                                        <input type="date" name="cnic_exp_date" class="form-control" id="wdate2"
                                            value="{{ date('Y-m-d', strtotime($emp->nic_expiry_date)) }}">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wlocation2">Religion : </label>
                                        <select class="custom-select form-control " id="religion" name="religion">
                                            <option value="">--- Choose ---</option>
                                            @if ($emp->religion == 'Islam')
                                                <option value="Islam" selected>Islam</option>
                                                <option value="Hinduism">Hinduism</option>
                                                <option value="Christianity">Christianity</option>
                                                <option value="Sikhism">Sikhism</option>
                                                <option value="Buddhism">Buddhism</option>
                                                <option value="Ahmadi">Ahmadi</option>
                                            @elseif($emp->religion == 'Hinduism')
                                                <option value="Islam">Islam</option>
                                                <option value="Hinduism" selected>Hinduism</option>
                                                <option value="Christianity">Christianity</option>
                                                <option value="Sikhism">Sikhism</option>
                                                <option value="Buddhism">Buddhism</option>
                                                <option value="Ahmadi">Ahmadi</option>
                                            @elseif($emp->religion == 'Christianity')
                                                <option value="Islam">Islam</option>
                                                <option value="Hinduism">Hinduism</option>
                                                <option value="Christianity" selected>Christianity</option>
                                                <option value="Sikhism">Sikhism</option>
                                                <option value="Buddhism">Buddhism</option>
                                                <option value="Ahmadi">Ahmadi</option>
                                            @elseif($emp->religion == 'Sikhism')
                                                <option value="Islam">Islam</option>
                                                <option value="Hinduism">Hinduism</option>
                                                <option value="Christianity">Christianity</option>
                                                <option value="Sikhism" selected>Sikhism</option>
                                                <option value="Buddhism">Buddhism</option>
                                                <option value="Ahmadi">Ahmadi</option>
                                            @elseif($emp->religion == 'Buddhism')
                                                <option value="Islam">Islam</option>
                                                <option value="Hinduism">Hinduism</option>
                                                <option value="Christianity">Christianity</option>
                                                <option value="Sikhism">Sikhism</option>
                                                <option value="Buddhism" selected>Buddhism</option>
                                                <option value="Ahmadi">Ahmadi</option>
                                            @elseif($emp->religion == 'Ahmadi')
                                                <option value="Islam">Islam</option>
                                                <option value="Hinduism">Hinduism</option>
                                                <option value="Christianity">Christianity</option>
                                                <option value="Sikhism">Sikhism</option>
                                                <option value="Buddhism">Buddhism</option>
                                                <option value="Ahmadi" selected>Ahmadi</option>
                                            @else
                                                <option value="Islam" selected>Islam</option>
                                                <option value="Hinduism">Hinduism</option>
                                                <option value="Christianity">Christianity</option>
                                                <option value="Sikhism">Sikhism</option>
                                                <option value="Buddhism">Buddhism</option>
                                                <option value="Ahmadi">Ahmadi</option>
                                            @endif

                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Gender : </label>
                                        <select class="custom-select form-control " id="" name="gender">
                                            <option value="">--- Choose ---</option>
                                            @if ($emp->gender == 'Male')
                                                <option value="Male" selected>Male</option>
                                                <option value="Female">Female</option>
                                            @elseif($emp->gender == 'Female')
                                                <option value="Male">Male</option>
                                                <option value="Female" selected>Female</option>
                                            @else
                                                <option value="Male">Male</option>
                                                <option value="Female">Female</option>
                                            @endif
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Marital Status : </label>
                                        <select class="custom-select form-control " id="" name="m_status">
                                            <option value="">--- Choose ---</option>
                                            @if ($emp->marital_status == 'Single')
                                                <option value="Single" selected>Single</option>
                                                <option value="Married">Married</option>
                                                <option value="Divorced">Divorced</option>
                                                <option value="Widow">Widow</option>
                                            @elseif($emp->marital_status == 'Married')
                                                <option value="Single">Single</option>
                                                <option value="Married" selected>Married</option>
                                                <option value="Divorced">Divorced</option>
                                                <option value="Widow">Widow</option>
                                            @elseif($emp->marital_status == 'Divorced')
                                                <option value="Single">Single</option>
                                                <option value="Married">Married</option>
                                                <option value="Divorced" selected>Divorced</option>
                                                <option value="Widow">Widow</option>
                                            @elseif($emp->marital_status == 'Widow')
                                                <option value="Single">Single</option>
                                                <option value="Married">Married</option>
                                                <option value="Divorced">Divorced</option>
                                                <option value="Widow" selected>Widow</option>
                                            @else
                                                <option value="Single">Single</option>
                                                <option value="Married">Married</option>
                                                <option value="Divorced">Divorced</option>
                                                <option value="Widow">Widow</option>
                                            @endif
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Blood Group ID : </label>
                                        <select class="custom-select form-control " id="" name="blood_group">
                                            <option value="">--- Choose ---</option>
                                            @foreach ($bGroup as $bg)
                                                <option value="{{ $bg->blood_group_id }}"
                                                    {{ $bg->blood_group_id == $emp->blood_group_id ? 'selected' : '' }}>
                                                    {{ $bg->blood_group }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>



                            </div>
                            <div class="row">
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wdate2">Employee Cell No : <span class="danger">*</span> </label>
                                        <input type="number" class="form-control required" id=""
                                            name="emp_cell_no" value="{{ $emp->cell_no }}">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wdate2">House Phone No : </label>
                                        <input type="number" class="form-control " id="" name="house_phone"
                                            value="{{ $emp->house_phone_no }}">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wdate2">Official Email : </label>
                                        <input type="email" class="form-control " id="" name="official_email"
                                            value="{{ $emp->official_email }}">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wdate2">Personal Email : </label>
                                        <input type="email" class="form-control " id="" name="personal_email"
                                            value="{{ $emp->personal_email }}">
                                    </div>
                                </div>

                            </div>


                            <div class="row">

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Province : </label>
                                        <select class="select2 custom-select form-control " id=""
                                            name="province">
                                            <option value="">--- Choose ---</option>
                                            @foreach ($province as $prov)
                                                <option value="{{ $prov->province_id }}"
                                                    {{ $prov->province_id == $emp->province_id ? 'selected' : '' }}>
                                                    {{ $prov->province }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2"> City : </label>
                                        <select class="select2 custom-select form-control " id=""
                                            name="city">
                                            <option value="">--- Choose ---</option>
                                            @foreach ($city as $ci)
                                                <option value="{{ $ci->city_id }}"
                                                    {{ $ci->city_id == $emp->city_id ? 'selected' : '' }}>
                                                    {{ $ci->city }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Nationality : </label>
                                        <select class="select2 custom-select form-control " id=""
                                            name="nationality">
                                            <option value="">--- Choose ---</option>
                                            @foreach ($nationality as $nat)
                                                <option value="{{ $nat->nationality_id }}"
                                                    {{ $nat->nationality_id == $emp->nationality_id ? 'selected' : '' }}>
                                                    {{ $nat->nationality }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="wdate2">Permanent Address : </label>
                                        <input type="text" class="form-control " id="" name="p_address"
                                            value="{{ $emp->permanent_address }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Current Address : </label>
                                        <input type="text" class="form-control " id="" name="c_address"
                                            value="{{ $emp->current_address }}">
                                    </div>
                                </div>
                            </div>

                        </section>

                        <!-- Step 2 -->
                        <h6>Campus Information</h6>
                        <section>
                            <br>
                            <hr><br>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2">Project / Campus : <span class="danger">*</span> </label>
                                        <select class="custom-select form-control required" id=""
                                            name="campus">
                                            <option value="">--- Choose ---</option>
                                            @foreach ($projects as $campus)
                                                <option value="{{ $campus->project_id }}"
                                                    {{ $campus->project_id == $emp->project_id ? 'selected' : '' }}>
                                                    {{ $campus->project }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2">Faculty : <span class="danger">*</span> </label>
                                        <select class="custom-select form-control required" id="faculty"
                                            name="faculty">
                                            <option value="">--- Choose ---</option>
                                            @foreach ($faculties as $fac)
                                                <option value="{{ $fac->faculty_id }}"
                                                    {{ $fac->faculty_id == $emp->faculty_id ? 'selected' : '' }}>
                                                    {{ $fac->faculty }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2">Institute : </label>
                                        <select class="custom-select form-control " id="institute_id"
                                            name="institute_id">
                                            <option value="">--- Choose ---</option>
                                            @foreach ($faculty_institute as $fi)
                                                <option value="{{ $fi->institute_id }}"
                                                    {{ $fi->institute_id == $emp->institute_id ? 'selected' : '' }}>
                                                    {{ $fi->institute_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2">Department : </label>
                                        <select class="custom-select form-control " id="" name="department">
                                            <option value="">--- Choose ---</option>
                                            @foreach ($departments as $depart)
                                                <option value="{{ $depart->department_id }}"
                                                    {{ $depart->department_id == $emp->department_id ? 'selected' : '' }}>
                                                    {{ $depart->department_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </section>

                        <!-- Step 3 -->
                        <h6>Designation Detail</h6>
                        <section>

                            <br>
                            <hr><br>

                            <table
                                class="table-responsive tablesaw table-striped table-hover table-bordered table no-wrap color-bordered-table inverse-bordered-table"
                                data-tablesaw-mode="columntoggle" style="font-size: 12px;">
                                <thead>
                                    <tr>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="persist"
                                            class="border">
                                            Designation</th>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4"
                                            class="border">Designation Type
                                        </th>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col
                                            data-tablesaw-priority="3" class="border">Project / Campus</th>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="2"
                                            class="border">Faculty
                                        </th>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="1"
                                            class="border">
                                            Department
                                        </th>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4"
                                            class="border">Joining
                                        </th>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4"
                                            class="border">Last Day
                                        </th>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4"
                                            class="border">Payscale
                                        </th>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4"
                                            class="border">Initial Status
                                        </th>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4"
                                            class="border">Current Status
                                        </th>
                                    </tr>
                                </thead>
                                <tbody id="otherDesignation">
                                    @foreach ($other_designation as $key => $value)
                                        <tr>
                                            <td id="desig_{{ $key }}" class="title">{{ $value->designation }}
                                            </td>
                                            <td id="dt_{{ $key }}">{{ $value->designation_type }}</td>
                                            <td id="p_{{ $key }}">{{ $value->project }}</td>
                                            <td id="f_{{ $key }}">{{ $value->faculty }}</td>
                                            <td id="dn_{{ $key }}">{{ $value->department_name }}</td>
                                            <td id="jd_{{ $key }}">
                                                {{ date('d-M-y', strtotime($value->joining_date)) }}</td>
                                            <td id="lwd_{{ $key }}">
                                                @if ($value->last_working_date != null)
                                                    {{ date('d-M-y', strtotime($value->last_working_date)) }}
                                                @endif
                                            </td>
                                            <td id="ps_{{ $key }}">{{ $value->payscale }}</td>
                                            <td id="is_{{ $key }}">{{ $value->initial_status }}</td>
                                            <td id="cs_{{ $key }}">{{ $value->current_status }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                        </section>

                        <!-- Step 4 -->
                        <h6>Qualification Detail</h6>
                        <section>
                            <br>
                            <hr><br>
                            <!-- Ajax Qualification Detail Creation Form -->
                            @if ($profile_status->profile_status != 'Locked')
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="card-header bg-info">
                                            <h4 class="mb-0 text-white">Add Qualification Detail</h4>
                                        </div>
                                    </div>
                                </div>
                                <input type="hidden" id="add_emp_qualification_emp_id" value="{{ $emp->emp_id }}">
                                <br>
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="wfirstName2">Institute : </label>
                                            <input type="text" class="form-control "
                                                id="add_emp_qualification_institute"
                                                name="add_emp_qualification_institute">
                                            <div id="add_emp_qualification_institute_msg" style="color:#ff0033"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="wfirstName2">Qualification : </label>
                                            <select class="custom-select form-control " id="add_emp_qualification"
                                                name="add_emp_qualification">
                                                <option value="">--- Choose ---</option>
                                                @foreach ($qualification as $qua)
                                                    <option value="{{ $qua->qualification_id }}">
                                                        {{ $qua->qualification }}</option>
                                                @endforeach
                                            </select>
                                            <div id="add_emp_qualification_msg" style="color:#ff0033"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="wfirstName2">Subject : </label>
                                            <select class="custom-select form-control " id="add_emp_qualification_subject"
                                                name="add_emp_qualification_subject">
                                                <option value="">--- Choose ---</option>
                                                @foreach ($subject as $sub)
                                                    <option value="{{ $sub->sub_id }}">{{ $sub->sub_name }}</option>
                                                @endforeach
                                            </select>
                                            <div id="add_emp_qualification_subject_msg" style="color:#ff0033"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="wfirstName2">Other Subject : </label>
                                            <input type="text" class="form-control "
                                                id="add_emp_qualification_other_subject"
                                                name="add_emp_qualification_other_subject">
                                            <div id="add_emp_qualification_other_subject_msg" style="color:#ff0033"></div>
                                        </div>
                                    </div>

                                </div>

                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="wfirstName2">Period : </label>
                                            <input type="text" class="form-control " id="add_emp_qualification_period"
                                                name="add_emp_qualification_period">
                                            <div id="add_emp_qualification_period_msg" style="color:#ff0033"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="wfirstName2">Total Years : </label>
                                            <input type="text" class="form-control "
                                                id="add_emp_qualification_total_year"
                                                name="add_emp_qualification_total_year">
                                            <div id="add_emp_qualification_total_year_msg" style="color:#ff0033"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="wfirstName2">GPA / %age : </label>
                                            <input type="text" class="form-control " id="add_emp_qualification_gpa"
                                                name="add_emp_qualification_gpa">
                                            <div id="add_emp_qualification_gpa_msg" style="color:#ff0033"></div>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <br>

                                            <input type="button" class="btn btn-lg btn-dark"
                                                id="add_emp_qualification_submit" name="addQualification"
                                                value="Add Qualification">

                                        </div>
                                    </div>
                                </div>
                            @endif
                            <!-- Ajax Qualification Detail Creation Form -->
                            <br>
                            <hr><br>

                            <table
                                class="tablesaw table-striped table-hover table-bordered table no-wrap color-bordered-table inverse-bordered-table"
                                data-tablesaw-mode="columntoggle" style="font-size: 12px;">
                                <thead>
                                    <tr>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="persist"
                                            class="border">
                                            Qualification</th>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4"
                                            class="border">Subject
                                        </th>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col
                                            data-tablesaw-priority="3" class="border">Institute</th>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="1"
                                            class="border">
                                            Period in Years
                                        </th>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4"
                                            class="border">Total Years
                                        </th>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4"
                                            class="border">GPA / %age
                                        </th>
                                    </tr>
                                </thead>
                                <tbody id="otherQualification">
                                    @foreach ($qualification_detail as $qd)
                                        <tr>
                                            <td class="title">{{ $qd->qualification }}</td>
                                            <td>{{ $qd->sub_name . ' ' . $qd->other_sub }}</td>
                                            <td>{{ $qd->institute }}</td>
                                            <td>{{ $qd->period }}</td>
                                            <td>{{ $qd->total_years }}</td>
                                            <td>{{ $qd->gpa_percentage }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                        </section>

                        <!-- Step 5 -->
                        <h6>Salary Information</h6>
                        <section>
                            <br>
                            <hr><br>
                            <!-- Ajax Qualification Detail Creation Form -->
                            <div class="row">
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Category : </label>
                                        <p class="font-weight-bold">{{ $emp->category }}</p>

                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Type : </label>
                                        <p class="font-weight-bold">{{ $emp->type }}</p>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Appointment Date : </label>
                                        <p class="font-weight-bold">
                                            {{ date('d-M-Y', strtotime($emp->initial_joining_date)) }}</p>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Grade : </label>
                                        <p class="font-weight-bold">{{ $emp->grade }}</p>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Payscale : </label>
                                        <p class="font-weight-bold">{{ $emp->payscale }}</p>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wdate2">Gross Salary : </label>
                                        <p class="font-weight-bold">{{ $emp->gross_salary }}</p>
                                    </div>
                                </div>
                            </div>


                            <!-- Ajax Qualification Detail Creation Form -->
                            <br>
                            <hr><br>
                            @if ($emp->category == 'Teaching' || $emp->category == 'Non Teaching')
                                <h4 class="card-title">Basic and Allowances</h4>
                                <table
                                    class="tablesaw table-striped table-hover table-bordered table no-wrap color-bordered-table inverse-bordered-table"
                                    data-tablesaw-mode="columntoggle" style="font-size: 12px;">
                                    <thead>
                                        <tr>
                                            <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="persist"
                                                class="border">
                                                Allowance
                                            </th>
                                            <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4"
                                                class="border">
                                                Issue Date
                                            </th>
                                            <th scope="col" data-tablesaw-sortable-col
                                                data-tablesaw-sortable-default-col data-tablesaw-priority="3"
                                                class="border">
                                                Amount
                                            </th>
                                            <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="1"
                                                class="border">
                                                Percentage
                                            </th>
                                            <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4"
                                                class="border">
                                                Net Amount
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody id="otherBasic">
                                        <tr>
                                            <td>BASIC SALARY</td>
                                            <td></td>
                                            <td>{{ isset($salary->basic_salary) ? number_format($salary->basic_salary, 2) : 0.0 }}
                                            </td>
                                            <td></td>
                                            <td>{{ isset($salary->basic_salary) ? number_format($salary->basic_salary, 2) : 0.0 }}
                                            </td>
                                        </tr>
                                        <?php $allowances = 0; ?>
                                        @foreach ($salary_allowance as $sa)
                                            <?php
                                            if (isset($salary->basic_salary)) {
                                                $allowances += ($salary->basic_salary / 100) * $sa->per;
                                            }
                                            ?>

                                            @if (($sa->allowance_name === 'NON PRACTICING' && $emp->faculty_id == 5) || $emp->faculty_id == 3)
                                                <tr>
                                                    <td>{{ $sa->allowance_name }}</td>
                                                    <td></td>
                                                    <td>{{ number_format($sa->amount, 2) }}</td>
                                                    <td>{{ $sa->per }}</td>
                                                    <td>
                                                        @if ($sa->amount == null)
                                                            {{ number_format(round(isset($salary->basic_salary) ? ($salary->basic_salary / 100) * $sa->per : ''), 2) }}
                                                        @else
                                                            {{ number_format(round($sa->amount), 2) }}
                                                        @endif
                                                    </td>
                                                </tr>
                                            @elseif($sa->allowance_name != 'NON PRACTICING')
                                                <tr>
                                                    <td>{{ $sa->allowance_name }}</td>
                                                    <td></td>
                                                    <td>{{ number_format($sa->amount, 2) }}</td>
                                                    <td>{{ $sa->per }}</td>
                                                    <td>
                                                        @if ($sa->amount == null)
                                                            {{ number_format(round(isset($salary->basic_salary) ? ($salary->basic_salary / 100) * $sa->per : ''), 2) }}
                                                        @else
                                                            {{ number_format(round($sa->amount), 2) }}
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endif
                                        @endforeach
                                        @if ($emp->name_title_id == 2 || $emp->name_title_id == 3 || $emp->name_title_id == 4 || $emp->name_title_id == 9)
                                            <tr>
                                                <td>PHD</td>
                                                <td></td>
                                                <td>{{ number_format($salary_allowance_phd->amount, 2) }}</td>
                                                <td></td>
                                                <td>{{ number_format($salary_allowance_phd->amount, 2) }}</td>
                                            </tr>
                                        @endif

                                        <tr>
                                            <td>OPPORTUNITY COST</td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td>{{ number_format($emp->gross_salary - $allowances - $salary->basic_salary, 2) }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="font-weight: 700;">Total</td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td style="font-weight: 700;">{{ number_format($emp->gross_salary, 2) }}
                                                {{--                                            @if ($emp->name_title_id == 2 || $emp->name_title_id == 3 || $emp->name_title_id == 4 || $emp->name_title_id == 9) --}}
                                                {{--                                                {{number_format($totalSalary+$salary->basic_salary+$salary_allowance_phd->amount,2)}} --}}
                                                {{--                                            @else --}}
                                                {{--                                                {{number_format($totalSalary+$salary->basic_salary,2)}} --}}
                                                {{--                                            @endif --}}
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>

                                <br>
                                <h4 class="card-title">Constant Allowances</h4>
                                <table
                                    class="tablesaw table-striped table-hover table-bordered table no-wrap color-bordered-table warning-bordered-table"
                                    data-tablesaw-mode="columntoggle" style="font-size: 12px;">
                                    <thead>
                                        <tr>
                                            <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="persist"
                                                class="border">
                                                Allowance
                                            </th>
                                            <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4"
                                                class="border">
                                                Issue Date
                                            </th>
                                            <th scope="col" data-tablesaw-sortable-col
                                                data-tablesaw-sortable-default-col data-tablesaw-priority="3"
                                                class="border">
                                                Amount
                                            </th>
                                            <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="1"
                                                class="border">
                                                Per
                                            </th>
                                            <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4"
                                                class="border">
                                                Net Amount
                                            </th>

                                        </tr>
                                    </thead>
                                    @foreach ($constant_allowance as $ca)
                                        <tr id="ca_{{ $ca->allowance_id }}">
                                            <td>{{ $ca->allowance_name }}</td>
                                            <td>{{ date('d-M-y', strtotime($ca->issue_date)) }}</td>
                                            <td>{{ number_format($ca->amount, 2) }}</td>
                                            <td>
                                                @if ($ca->per != null)
                                                    {{ $ca->per }}
                                                @endif
                                            </td>
                                            <td>{{ number_format($ca->net_amount, 2) }}</td>

                                        </tr>
                                    @endforeach
                                    <tbody id="otherConstant">
                                    </tbody>
                                    <tr>
                                        <td style="font-weight: 700;">Total</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td style="font-weight: 700;">{{ number_format($cAllowanceTotal, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <td style="font-weight: 700;">Grand Total</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td style="font-weight: 700;">
                                            {{ number_format($cAllowanceTotal + $emp->gross_salary, 2) }}</td>

                                    </tr>
                                </table>


                                <br>
                                <h4 class="card-title">Deductions</h4>
                                <table
                                    class="tablesaw table-striped table-hover table-bordered table no-wrap color-bordered-table danger-bordered-table"
                                    data-tablesaw-mode="columntoggle" style="font-size: 12px;">
                                    <thead>
                                        <tr>
                                            <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="persist"
                                                class="border">
                                                Deduction
                                            </th>
                                            <th scope="col" data-tablesaw-sortable-col
                                                data-tablesaw-sortable-default-col data-tablesaw-priority="3"
                                                class="border">
                                                Amount
                                            </th>
                                            <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="1"
                                                class="border">
                                                Per
                                            </th>
                                            <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4"
                                                class="border">
                                                Net Amount
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody id="otherDeduction">
                                        @foreach ($deduction as $deduct)
                                            <tr>
                                                <td>{{ $deduct->deduction_name }}</td>
                                                <td></td>
                                                <td>{{ $deduct->per }}</td>
                                                <td>{{ number_format(round($deduct->net_amount), 2) }}</td>
                                            </tr>
                                        @endforeach
                                        <tr>
                                            <td style="font-weight: 700;">Total</td>
                                            <td></td>
                                            <td></td>
                                            <td style="font-weight: 700;">{{ number_format(round($deductionTotal), 2) }}
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            @else
                                <h2 style="text-align: center">No Data Found</h2>
                            @endif

                        </section>

                        <!-- Step 6 -->
                        <h6>Experience Detail</h6>
                        <section>
                            <!-- Ajax Qualification Detail Creation Form -->
                            @if ($profile_status->profile_status != 'Locked')
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="card-header bg-info">
                                            <h4 class="mb-0 text-white">Add Experience Detail</h4>
                                        </div>
                                    </div>
                                </div>
                                <input type="hidden" id="add_emp_experience_emp_id" value="{{ $emp->emp_id }}">
                                <br>
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="wfirstName2">Institute / Organization : </label>
                                            <input type="text" class="form-control " id="add_emp_experience_institute"
                                                name="add_emp_experience_institute">
                                            <div id="add_emp_experience_institute_msg" style="color:#ff0033"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="wfirstName2">From Date : </label>
                                            <input type="date" class="form-control " id="add_emp_experience_from_date"
                                                name="add_emp_experience_from_date">
                                            <div id="add_emp_experience_from_date_msg" style="color:#ff0033"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="wfirstName2">To Date : </label>
                                            <input type="date" class="form-control " id="add_emp_experience_to_date"
                                                name="add_emp_experience_to_date">
                                            <div id="add_emp_experience_to_date_msg" style="color:#ff0033"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="wfirstName2">Nature Of Work : </label>
                                            <input type="text" class="form-control "
                                                id="add_emp_experience_nature_of_work"
                                                name="add_emp_experience_nature_of_work">
                                            <div id="add_emp_experience_nature_of_work_msg" style="color:#ff0033"></div>
                                        </div>
                                    </div>

                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="wfirstName2">Position Held : </label>
                                            <input type="text" class="form-control "
                                                id="add_emp_experience_position_held"
                                                name="add_emp_experience_position_held">
                                            <div id="add_emp_experience_position_held_msg" style="color:#ff0033"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-5">
                                        <div class="form-group">
                                            <label for="wfirstName2">Reason For Leaving : </label>
                                            <input type="text" class="form-control " id="add_emp_experience_reason"
                                                name="add_emp_experience_reason" maxlength="200">
                                            <div id="add_emp_experience_reason_msg" style="color:#ff0033"></div>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <br>

                                            <input type="button" class="btn btn-lg btn-dark"
                                                id="add_emp_experience_submit" name="addExperience"
                                                value="Add Experience">

                                        </div>
                                    </div>
                                </div>
                            @endif
                            <!-- Ajax Qualification Detail Creation Form -->
                            <br>
                            <hr><br>

                            <table
                                class="tablesaw table-striped table-hover table-bordered table no-wrap color-bordered-table inverse-bordered-table"
                                data-tablesaw-mode="columntoggle" style="font-size: 12px;">
                                <thead>
                                    <tr>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="persist"
                                            class="border">
                                            Institute</th>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4"
                                            class="border">From Date
                                        </th>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col
                                            data-tablesaw-priority="3" class="border">To Date</th>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="1"
                                            class="border">
                                            Nature Of Work
                                        </th>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4"
                                            class="border">Position Held
                                        </th>
                                    </tr>
                                </thead>
                                <tbody id="otherExperience">
                                    @foreach ($experience_detail as $ed)
                                        <tr>
                                            <td class="title">{{ $ed->institute }}</td>
                                            <td>{{ date('d-M-y', strtotime($ed->from_date)) }}</td>
                                            <td>
                                                @if ($ed->to_date != null)
                                                    {{ date('d-M-y', strtotime($ed->to_date)) }}
                                                @endif
                                            </td>
                                            <td>{{ $ed->nature_of_work }}</td>
                                            <td>{{ $ed->position_held }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                        </section>

                        <!-- Step 7 -->
                        <h6>Research & Publication</h6>
                        <section>
                            <!-- Ajax Qualification Detail Creation Form -->
                            @if ($profile_status->profile_status != 'Locked')
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="card-header bg-info">
                                            <h4 class="mb-0 text-white">Add Research & Publication</h4>
                                        </div>
                                    </div>
                                </div>
                                <input type="hidden" id="add_emp_research_emp_id" value="{{ $emp->emp_id }}">
                                <br>
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="wfirstName2">Title : </label>
                                            <input type="text" class="form-control " id="add_emp_research_title"
                                                name="add_emp_research_title">
                                            <div id="add_emp_research_title_msg" style="color:#ff0033"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="wfirstName2">Medium / Journal Name : </label>
                                            <input type="text" class="form-control " id="add_emp_research_medium"
                                                name="add_emp_research_medium">
                                            <div id="add_emp_research_medium_msg" style="color:#ff0033"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="wfirstName2">IL : </label>
                                            <select class="custom-select form-control " id="add_emp_research_il"
                                                name="add_emp_research_il">
                                                <option value="">--- Choose ---</option>
                                                <option value="International">International</option>
                                                <option value="Local">Local</option>
                                            </select>
                                            <div id="add_emp_research_il_msg" style="color:#ff0033"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="wfirstName2">HEC Recognized : </label>
                                            <select class="custom-select form-control " id="add_emp_research_hec"
                                                name="add_emp_research_hec">
                                                <option value="">--- Choose ---</option>
                                                <option value="Yes">Yes</option>
                                                <option value="No">No</option>
                                            </select>
                                            <div id="add_emp_research_hec_msg" style="color:#ff0033"></div>
                                        </div>
                                    </div>

                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="wfirstName2">Impact Factor : </label>
                                            <input type="text" class="form-control " id="add_emp_research_factor"
                                                name="add_emp_research_factor">
                                            <div id="add_emp_research_factor_msg" style="color:#ff0033"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-5">
                                        <div class="form-group">
                                            <label for="wfirstName2">Publish Date : </label>
                                            <input type="date" class="form-control " id="add_emp_research_date"
                                                name="add_emp_research_date">
                                            <div id="add_emp_research_date_msg" style="color:#ff0033"></div>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <br>

                                            <input type="button" class="btn btn-lg btn-dark"
                                                id="add_emp_research_submit" name="addResearch"
                                                value="Add Research & Publication">

                                        </div>
                                    </div>
                                </div>
                            @endif
                            <!-- Ajax Qualification Detail Creation Form -->
                            <br>
                            <hr><br>

                            <table
                                class="tablesaw table-striped table-hover table-bordered table no-wrap color-bordered-table inverse-bordered-table"
                                data-tablesaw-mode="columntoggle" style="font-size: 12px;">
                                <thead>
                                    <tr>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="persist"
                                            class="border">
                                            Title
                                        </th>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4"
                                            class="border">
                                            Medium / Journal Name
                                        </th>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col
                                            data-tablesaw-priority="3" class="border">
                                            IL
                                        </th>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="1"
                                            class="border">
                                            HEC Recognized
                                        </th>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4"
                                            class="border">
                                            Impact Factor
                                        </th>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4"
                                            class="border">
                                            Publish Date
                                        </th>
                                    </tr>
                                </thead>
                                <tbody id="otherResearch">
                                    @foreach ($research_detail as $rd)
                                        <tr>
                                            <td class="title">{{ $rd->title }}</td>
                                            <td>{{ $rd->medium_name }}</td>
                                            <td>{{ $rd->il }}</td>
                                            <td>{{ $rd->hec_recognized }}</td>
                                            <td>{{ $rd->impact_factor }}</td>
                                            <td>{{ date('d-M-y', strtotime($rd->publish_date)) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                        </section>

                        <!-- Step 8 -->
                        <h6>Honor and Awards</h6>
                        <section>
                            <!-- Ajax Qualification Detail Creation Form -->
                            @if ($profile_status->profile_status != 'Locked')
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="card-header bg-info">
                                            <h4 class="mb-0 text-white">Add Awards</h4>
                                        </div>
                                    </div>
                                </div>
                                <input type="hidden" id="add_emp_award_emp_id" value="{{ $emp->emp_id }}">
                                <br>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="wfirstName2">Title : </label>
                                            <input type="text" class="form-control " id="add_emp_award_title"
                                                name="add_emp_award_title">
                                            <div id="add_emp_award_title_msg" style="color:#ff0033"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="wfirstName2">Institute : </label>
                                            <input type="text" class="form-control " id="add_emp_award_institute"
                                                name="add_emp_award_institute">
                                            <div id="add_emp_award_institute_msg" style="color:#ff0033"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="wfirstName2">Date Awarded : </label>
                                            <input type="date" class="form-control " id="add_emp_award_date"
                                                name="add_emp_award_date">
                                            <div id="add_emp_award_date_msg" style="color:#ff0033"></div>
                                        </div>
                                    </div>

                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="wfirstName2">Valid Till : </label>
                                            <input type="date" class="form-control " id="add_emp_award_valid"
                                                name="add_emp_award_valid">
                                            <div id="add_emp_award_valid_msg" style="color:#ff0033"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <br>

                                            <input type="button" class="btn btn-lg btn-dark" id="add_emp_award_submit"
                                                name="addAward" value="Add Award">

                                        </div>
                                    </div>
                                    <div class="col-md-4"></div>
                                </div>
                            @endif
                            <!-- Ajax Qualification Detail Creation Form -->
                            <br>
                            <hr><br>

                            <table
                                class="tablesaw table-striped table-hover table-bordered table no-wrap color-bordered-table inverse-bordered-table"
                                data-tablesaw-mode="columntoggle" style="font-size: 12px;">
                                <thead>
                                    <tr>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="persist"
                                            class="border">
                                            Title
                                        </th>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4"
                                            class="border">
                                            Institute
                                        </th>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col
                                            data-tablesaw-priority="3" class="border">
                                            Date Awarded
                                        </th>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="1"
                                            class="border">
                                            Valid Till
                                        </th>
                                    </tr>
                                </thead>
                                <tbody id="otherAward">
                                    @foreach ($award_detail as $ad)
                                        <tr>
                                            <td class="title">{{ $ad->title }}</td>
                                            <td>{{ $ad->institute }}</td>
                                            <td>
                                                @if (!empty($ad->date_awarded))
                                                    {{ date('d-M-y', strtotime($ad->date_awarded)) }}
                                                @endif
                                            </td>
                                            <td>
                                                @if ($ad->valid_till != null)
                                                    {{ date('d-M-y', strtotime($ad->valid_till)) }}
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                        </section>

                        <!-- Step 9 -->
                        <h6>Memberships</h6>
                        <section>
                            <!-- Ajax Dependents Creation Form -->
                            @if ($profile_status->profile_status != 'Locked')
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="card-header bg-info">
                                            <h4 class="mb-0 text-white">Add Memberships</h4>
                                        </div>
                                    </div>
                                </div>
                                <input type="hidden" id="add_memberships_emp_id" value="{{ $emp->emp_id }}">
                                <br>
                                <div id="membership_00" class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="wfirstName2">Title : </label>
                                            <input type="text" class="form-control " id="add_memberships_title"
                                                name="add_memberships_title">
                                            <div id="add_memberships_title_msg" style="color:#ff0033"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="wfirstName2">Institute : </label>
                                            <input type="text" class="form-control " id="add_memberships_institute"
                                                name="add_memberships_institute">
                                            <div id="add_memberships_institute_msg" style="color:#ff0033"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="wfirstName2">Date Awarded : </label>
                                            <input type="date" class="form-control " id="add_memberships_date_awarded"
                                                name="add_memberships_date_awarded">
                                            <div id="add_memberships_date_awarded_msg" style="color:#ff0033"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="wfirstName2">Valid Till : </label>
                                            <input type="date" class="form-control " id="add_memberships_valid_till"
                                                name="add_memberships_valid_till">
                                            <div id="add_memberships_valid_till_msg" style="color:#ff0033"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <br>

                                            <input type="button" class="btn btn-lg btn-dark" id="add_memberships_submit"
                                                name="addMemberships" value="Add Memberships">

                                        </div>
                                    </div>
                                </div>
                            @endif
                            <!-- Ajax Qualification Detail Creation Form -->
                            <br>
                            <hr><br>

                            <table
                                class="tablesaw table-striped table-hover table-bordered table no-wrap color-bordered-table inverse-bordered-table"
                                data-tablesaw-mode="columntoggle" style="font-size: 12px;">
                                <thead>
                                    <tr>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4"
                                            class="border">
                                            Title
                                        </th>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col
                                            data-tablesaw-priority="3" class="border">
                                            Institute
                                        </th>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="1"
                                            class="border">
                                            Date Awarded
                                        </th>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="1"
                                            class="border">
                                            Valid Till
                                        </th>
                                    </tr>
                                </thead>
                                <tbody id="otherMembership">
                                    @foreach ($membership as $key => $ms)
                                        @php
                                            if ($ms->valid_till != null) {
                                                $ldate = date('d-M-y', strtotime($ms->valid_till));
                                            } else {
                                                $ldate = '';
                                            }
                                        @endphp

                                        <tr>
                                            <td id="mTitle_{{ $key }}" class="title">{{ $ms->title }}
                                            </td>
                                            <td id="mInstitute_{{ $key }}">{{ $ms->institute }}</td>
                                            <td id="mDawarded_{{ $key }}">
                                                {{ date('d-M-y', strtotime($ms->data_awarded)) }}</td>
                                            <td id="mValid_{{ $key }}">{{ $ldate }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                        </section>

                        <!-- Step 10 -->
                        <h6>Supervision of Graduate Students</h6>
                        <section>
                            <!-- Ajax Dependents Creation Form -->
                            @if ($profile_status->profile_status != 'Locked')
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="card-header bg-info">
                                            <h4 class="mb-0 text-white">Add Supervision</h4>
                                        </div>
                                    </div>
                                </div>
                                <input type="hidden" id="add_supervision_emp_id" value="{{ $emp->emp_id }}">
                                <br>
                                <div id="supervision_00" class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="wfirstName2">Title : </label>
                                            <input type="text" class="form-control " id="add_supervision_title"
                                                name="add_supervision_title">
                                            <div id="add_supervision_title_msg" style="color:#ff0033"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="wfirstName2">Institute : </label>
                                            <input type="text" class="form-control " id="add_supervision_institute"
                                                name="add_supervision_institute">
                                            <div id="add_supervision_institute_msg" style="color:#ff0033"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="wfirstName2">Date Supervised : </label>
                                            <input type="date" class="form-control "
                                                id="add_supervision_date_supervised"
                                                name="add_supervision_date_supervised">
                                            <div id="add_supervision_date_supervised_msg" style="color:#ff0033"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="wfirstName2">Type : </label>
                                            <input type="text" class="form-control " id="add_supervision_type"
                                                name="add_supervision_type">
                                            <div id="add_supervision_type_msg" style="color:#ff0033"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <br>

                                            <input type="button" class="btn btn-lg btn-dark" id="add_supervision_submit"
                                                name="addSupervision" value="Add Supervision">

                                        </div>
                                    </div>
                                </div>
                            @endif
                            <!-- Ajax Qualification Detail Creation Form -->
                            <br>
                            <hr><br>

                            <table
                                class="tablesaw table-striped table-hover table-bordered table no-wrap color-bordered-table inverse-bordered-table"
                                data-tablesaw-mode="columntoggle" style="font-size: 12px;">
                                <thead>
                                    <tr>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4"
                                            class="border">
                                            Title
                                        </th>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col
                                            data-tablesaw-priority="3" class="border">
                                            Institute
                                        </th>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="1"
                                            class="border">
                                            Date Supervised
                                        </th>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="1"
                                            class="border">
                                            Student Type
                                        </th>

                                    </tr>
                                </thead>
                                <tbody id="otherSupervision">
                                    @foreach ($supervision as $key => $ms)
                                        @php
                                            if ($ms->date_supervised != null) {
                                                $ldate = date('d-M-y', strtotime($ms->date_supervised));
                                            } else {
                                                $ldate = '';
                                            }
                                        @endphp

                                        <tr>
                                            <td id="sTitle_{{ $key }}" class="title">{{ $ms->title }}
                                            </td>
                                            <td id="sInstitute_{{ $key }}">{{ $ms->institute }}</td>
                                            <td id="sDsupervised_{{ $key }}">{{ $ldate }}</td>
                                            <td id="sStype_{{ $key }}">{{ $ms->student_type }}</td>

                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                        </section>

                        <!-- Step 11 -->
                        <h6>Service Activity</h6>
                        <section>
                            <!-- Ajax Dependents Creation Form -->
                            @if ($profile_status->profile_status != 'Locked')
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="card-header bg-info">
                                            <h4 class="mb-0 text-white">Add Activity</h4>
                                        </div>
                                    </div>
                                </div>
                                <input type="hidden" id="add_activity_emp_id" value="{{ $emp->emp_id }}">
                                <br>
                                <div id="activity_00" class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="wfirstName2">Title : </label>
                                            <input type="text" class="form-control " id="add_activity_title"
                                                name="add_activity_title">
                                            <div id="add_activity_title_msg" style="color:#ff0033"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="wfirstName2">Institute : </label>
                                            <input type="text" class="form-control " id="add_activity_institute"
                                                name="add_activity_institute">
                                            <div id="add_activity_institute_msg" style="color:#ff0033"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="wfirstName2">Start Date : </label>
                                            <input type="date" class="form-control " id="add_activity_start_date"
                                                name="add_activity_start_date">
                                            <div id="add_activity_start_date_msg" style="color:#ff0033"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="wfirstName2">End Date : </label>
                                            <input type="date" class="form-control " id="add_activity_end_date"
                                                name="add_activity_end_date">
                                            <div id="add_activity_end_date_msg" style="color:#ff0033"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <br>

                                            <input type="button" class="btn btn-lg btn-dark" id="add_activity_submit"
                                                name="addActivity" value="Add Activity">

                                        </div>
                                    </div>
                                </div>
                            @endif
                            <!-- Ajax Qualification Detail Creation Form -->
                            <br>
                            <hr><br>

                            <table
                                class="tablesaw table-striped table-hover table-bordered table no-wrap color-bordered-table inverse-bordered-table"
                                data-tablesaw-mode="columntoggle" style="font-size: 12px;">
                                <thead>
                                    <tr>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4"
                                            class="border">
                                            Title
                                        </th>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col
                                            data-tablesaw-priority="3" class="border">
                                            Institute
                                        </th>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="1"
                                            class="border">
                                            Start Date
                                        </th>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="1"
                                            class="border">
                                            End Date
                                        </th>
                                    </tr>
                                </thead>
                                <tbody id="otherActivity">
                                    @foreach ($activity as $key => $ms)
                                        @php
                                            if ($ms->start_date != null) {
                                                $ldate = date('d-M-y', strtotime($ms->start_date));
                                            } else {
                                                $ldate = '';
                                            }

                                            if ($ms->end_date != null) {
                                                $eDate = date('d-M-y', strtotime($ms->end_date));
                                            } else {
                                                $eDate = '';
                                            }
                                        @endphp

                                        <tr>
                                            <td id="aTitle_{{ $key }}" class="title">{{ $ms->title }}
                                            </td>
                                            <td id="aInstitute_{{ $key }}">{{ $ms->institute }}</td>
                                            <td id="aSdate_{{ $key }}">{{ $ldate }}</td>
                                            <td id="aEdate_{{ $key }}">{{ $eDate }}</td>

                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                        </section>

                        <!-- Step 12 -->
                        <h6>Statement of Research Interest</h6>
                        <section>
                            <!-- Ajax Dependents Creation Form -->
                            @if ($profile_status->profile_status != 'Locked')
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="card-header bg-info">
                                            <h4 class="mb-0 text-white">Add Interest</h4>
                                        </div>
                                    </div>
                                </div>
                                <input type="hidden" id="add_interest_emp_id" value="{{ $emp->emp_id }}">
                                <br>
                                <div id="interest_00" class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="wfirstName2">Para : </label>
                                            <input type="text" class="form-control " id="add_interest_para"
                                                name="add_interest_para">
                                            <div id="add_interest_para_msg" style="color:#ff0033"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <br>

                                            <input type="button" class="btn btn-lg btn-dark" id="add_interest_submit"
                                                name="addInterest" value="Add Interest">

                                        </div>
                                    </div>
                                </div>
                            @endif
                            <!-- Ajax Qualification Detail Creation Form -->
                            <br>
                            <hr><br>

                            <table
                                class="tablesaw table-striped table-hover table-bordered table no-wrap color-bordered-table inverse-bordered-table"
                                data-tablesaw-mode="columntoggle" style="font-size: 12px;">
                                <thead>
                                    <tr>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4"
                                            class="border">
                                            Para
                                        </th>

                                    </tr>
                                </thead>
                                <tbody id="otherInterest">
                                    @foreach ($interest as $key => $ms)
                                        <tr>
                                            <td id="iPara_{{ $key }}" class="title">{{ $ms->para }}
                                            </td>

                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                        </section>

                        <!-- Step 13 -->
                        <h6>Research grants and Contracts</h6>
                        <section>
                            <!-- Ajax Dependents Creation Form -->
                            @if ($profile_status->profile_status != 'Locked')
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="card-header bg-info">
                                            <h4 class="mb-0 text-white">Add Research grants and Contracts</h4>
                                        </div>
                                    </div>
                                </div>
                                <input type="hidden" id="add_rgc_emp_id" value="{{ $emp->emp_id }}">
                                <br>
                                <div id="rgc_00" class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="wfirstName2">Title : </label>
                                            <input type="text" class="form-control " id="add_rgc_title"
                                                name="add_rgc_title">
                                            <div id="add_rgc_title_msg" style="color:#ff0033"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="wfirstName2">Institute : </label>
                                            <input type="text" class="form-control " id="add_rgc_institute"
                                                name="add_rgc_institute">
                                            <div id="add_rgc_institute_msg" style="color:#ff0033"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="wfirstName2">Start Date : </label>
                                            <input type="date" class="form-control " id="add_rgc_start_date"
                                                name="add_rgc_start_date">
                                            <div id="add_rgc_start_date_msg" style="color:#ff0033"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="wfirstName2">Amount Awarded : </label>
                                            <input type="text" class="form-control " id="add_rgc_amount_awarded"
                                                name="add_rgc_amount_awarded">
                                            <div id="add_rgc_amount_awarded_msg" style="color:#ff0033"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <br>

                                            <input type="button" class="btn btn-lg btn-dark" id="add_rgc_submit"
                                                name="addRgc" value="Add Research">

                                        </div>
                                    </div>
                                </div>
                            @endif
                            <!-- Ajax Qualification Detail Creation Form -->
                            <br>
                            <hr><br>

                            <table
                                class="tablesaw table-striped table-hover table-bordered table no-wrap color-bordered-table inverse-bordered-table"
                                data-tablesaw-mode="columntoggle" style="font-size: 12px;">
                                <thead>
                                    <tr>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4"
                                            class="border">
                                            Title
                                        </th>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col
                                            data-tablesaw-priority="3" class="border">
                                            Institute
                                        </th>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="1"
                                            class="border">
                                            Start Date
                                        </th>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="1"
                                            class="border">
                                            Amount Awarded
                                        </th>
                                    </tr>
                                </thead>
                                <tbody id="otherRgc">
                                    @foreach ($rgc as $key => $ms)
                                        @php
                                            if ($ms->start_date != null) {
                                                $ldate = date('d-M-y', strtotime($ms->start_date));
                                            } else {
                                                $ldate = '';
                                            }
                                        @endphp

                                        <tr>
                                            <td id="rgcTitle_{{ $key }}" class="title">{{ $ms->title }}
                                            </td>
                                            <td id="rgcInstitute_{{ $key }}">{{ $ms->institute }}</td>
                                            <td id="rgcSdate_{{ $key }}">{{ $ldate }}</td>
                                            <td id="rgcAawarded_{{ $key }}">{{ $ms->amount_awarded }}</td>

                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                        </section>

                        <!-- Step 14 -->
                        <h6>Creative Accomplishments</h6>
                        <section>
                            <!-- Ajax Dependents Creation Form -->
                            @if ($profile_status->profile_status != 'Locked')
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="card-header bg-info">
                                            <h4 class="mb-0 text-white">Add Creative Accomplishments</h4>
                                        </div>
                                    </div>
                                </div>
                                <input type="hidden" id="add_accomplishments_emp_id" value="{{ $emp->emp_id }}">
                                <br>
                                <div id="accomplishments_00" class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="wfirstName2">Title : </label>
                                            <input type="text" class="form-control " id="add_accomplishments_title"
                                                name="add_accomplishments_title">
                                            <div id="add_accomplishments_title_msg" style="color:#ff0033"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="wfirstName2">Institute : </label>
                                            <input type="text" class="form-control "
                                                id="add_accomplishments_institute" name="add_accomplishments_institute">
                                            <div id="add_accomplishments_institute_msg" style="color:#ff0033"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="wfirstName2">Date of Accomplishments : </label>
                                            <input type="date" class="form-control " id="add_accomplishments_date"
                                                name="add_accomplishments_date">
                                            <div id="add_accomplishments_date_msg" style="color:#ff0033"></div>
                                        </div>
                                    </div>

                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <br>

                                            <input type="button" class="btn btn-lg btn-dark"
                                                id="add_accomplishments_submit" name="addAccomplishments"
                                                value="Add Accomplishments">

                                        </div>
                                    </div>
                                </div>
                            @endif
                            <!-- Ajax Qualification Detail Creation Form -->
                            <br>
                            <hr><br>

                            <table
                                class="tablesaw table-striped table-hover table-bordered table no-wrap color-bordered-table inverse-bordered-table"
                                data-tablesaw-mode="columntoggle" style="font-size: 12px;">
                                <thead>
                                    <tr>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4"
                                            class="border">
                                            Title
                                        </th>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col
                                            data-tablesaw-priority="3" class="border">
                                            Institute
                                        </th>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="1"
                                            class="border">
                                            Date of Accomplishments
                                        </th>

                                    </tr>
                                </thead>
                                <tbody id="otherAccomplishments">
                                    @foreach ($accomplishments as $key => $ms)
                                        @php
                                            if ($ms->date_of_accomplishment != null) {
                                                $ldate = date('d-M-y', strtotime($ms->date_of_accomplishment));
                                            } else {
                                                $ldate = '';
                                            }
                                        @endphp

                                        <tr>
                                            <td id="accomplishmentsTitle_{{ $key }}" class="title">
                                                {{ $ms->title }}</td>
                                            <td id="accomplishmentsInstitute_{{ $key }}">{{ $ms->institute }}
                                            </td>
                                            <td id="accomplishmentsDate_{{ $key }}">{{ $ldate }}</td>

                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                        </section>

                        <!-- Step 15 -->
                        <h6>Professional Presentations</h6>
                        <section>
                            <!-- Ajax Dependents Creation Form -->
                            @if ($profile_status->profile_status != 'Locked')
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="card-header bg-info">
                                            <h4 class="mb-0 text-white">Add Presentations</h4>
                                        </div>
                                    </div>
                                </div>
                                <input type="hidden" id="add_presentation_emp_id" value="{{ $emp->emp_id }}">
                                <br>
                                <div id="presentation_00" class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="wfirstName2">Title : </label>
                                            <input type="text" class="form-control " id="add_presentation_title"
                                                name="add_presentation_title">
                                            <div id="add_presentation_title_msg" style="color:#ff0033"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="wfirstName2">Institute : </label>
                                            <input type="text" class="form-control "
                                                id="add_presentation_institute" name="add_presentation_institute">
                                            <div id="add_presentation_institute_msg" style="color:#ff0033"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="wfirstName2">Date of Presentation : </label>
                                            <input type="date" class="form-control " id="add_presentation_date"
                                                name="add_presentation_date">
                                            <div id="add_presentation_date_msg" style="color:#ff0033"></div>
                                        </div>
                                    </div>

                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <br>

                                            <input type="button" class="btn btn-lg btn-dark"
                                                id="add_presentation_submit" name="addPresentation"
                                                value="Add Presentation">

                                        </div>
                                    </div>
                                </div>
                            @endif
                            <!-- Ajax Qualification Detail Creation Form -->
                            <br>
                            <hr><br>

                            <table
                                class="tablesaw table-striped table-hover table-bordered table no-wrap color-bordered-table inverse-bordered-table"
                                data-tablesaw-mode="columntoggle" style="font-size: 12px;">
                                <thead>
                                    <tr>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4"
                                            class="border">
                                            Title
                                        </th>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col
                                            data-tablesaw-priority="3" class="border">
                                            Institute
                                        </th>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="1"
                                            class="border">
                                            Date of Presentation
                                        </th>

                                    </tr>
                                </thead>
                                <tbody id="otherPresentation">
                                    @foreach ($presentation as $key => $ms)
                                        @php
                                            if ($ms->date_presented != null) {
                                                $ldate = date('d-M-y', strtotime($ms->date_presented));
                                            } else {
                                                $ldate = '';
                                            }
                                        @endphp

                                        <tr>
                                            <td id="presentationTitle_{{ $key }}" class="title">
                                                {{ $ms->title }}</td>
                                            <td id="presentationInstitute_{{ $key }}">{{ $ms->institute }}
                                            </td>
                                            <td id="presentationDate_{{ $key }}">{{ $ldate }}</td>

                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                        </section>

                        <!-- Step 16 -->
                        {{-- <h6>Upload Documents</h6>
                        <section>


                        </section> --}}

                        <!-- Step 17 -->
                        <h6>Dependents Detail</h6>
                        <section>
                            <!-- Ajax Dependents Creation Form -->
                            @if ($profile_status->profile_status != 'Locked')
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="card-header bg-info">
                                            <h4 class="mb-0 text-white">Add Dependent</h4>
                                        </div>
                                    </div>
                                </div>
                                <input type="hidden" id="add_emp_dependent_emp_id" value="{{ $emp->emp_id }}">
                                <br>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="wfirstName2">Name : </label>
                                            <input type="text" class="form-control " id="add_emp_dependent_name"
                                                name="add_emp_dependent_name">
                                            <div id="add_emp_dependent_name_msg" style="color:#ff0033"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="wfirstName2">DOB : </label>
                                            <input type="date" class="form-control " id="add_emp_dependent_dob"
                                                name="add_emp_dependent_dob">
                                            <div id="add_emp_dependent_dob_msg" style="color:#ff0033"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="wfirstName2">Gender : </label>
                                            <select class=" custom-select form-control " id="add_emp_dependent_gender"
                                                name="add_emp_dependent_gender">
                                                <option value="">--- Choose ---</option>
                                                <option value="Male">Male</option>
                                                <option value="Female">Female</option>
                                            </select>
                                            <div id="add_emp_dependent_gender_msg" style="color:#ff0033"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="wfirstName2">Relation : </label>
                                            <input type="text" class="form-control "
                                                id="add_emp_dependent_relation" name="add_emp_dependent_relation">
                                            <div id="add_emp_dependent_relation_msg" style="color:#ff0033"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <br>

                                            <input type="button" class="btn btn-lg btn-dark"
                                                id="add_emp_dependent_submit" name="addDependent"
                                                value="Add Dependent">

                                        </div>
                                    </div>
                                </div>
                            @endif

                            <!-- Ajax Qualification Detail Creation Form -->
                            <br>
                            <hr><br>

                            <table
                                class="tablesaw table-striped table-hover table-bordered table no-wrap color-bordered-table inverse-bordered-table"
                                data-tablesaw-mode="columntoggle" style="font-size: 12px;">
                                <thead>
                                    <tr>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4"
                                            class="border">
                                            Name
                                        </th>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col
                                            data-tablesaw-priority="3" class="border">
                                            DOB
                                        </th>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="1"
                                            class="border">
                                            Gender
                                        </th>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="1"
                                            class="border">
                                            Relation
                                        </th>
                                    </tr>
                                </thead>
                                <tbody id="otherDependent">
                                    @foreach ($emp_dependent as $ed)
                                        <tr>
                                            <td class="title">{{ $ed->dependent_name }}</td>
                                            <td>{{ date('d-M-y', strtotime($ed->dependent_dob)) }}</td>
                                            <td>{{ $ed->dependent_gender }}</td>
                                            <td>{{ $ed->dependent_relation }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                        </section>

                        <!-- Step 18 -->
                        <h6>Vaccination Detail</h6>
                        <section>
                            <!-- Ajax Dependents Creation Form -->
                            @if ($profile_status->profile_status != 'Locked')
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="card-header bg-info">
                                            <h4 class="mb-0 text-white">Add Vaccination</h4>
                                        </div>
                                    </div>
                                </div>
                                <input type="hidden" id="add_emp_dose_emp_id" value="{{ $emp->emp_id }}">
                                <br>
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="wfirstName2">Dose : </label>
                                            <select class=" custom-select form-control " id="add_emp_dose"
                                                name="add_emp_dose">
                                                <option value="">--- Choose ---</option>
                                                <option value="Dose #1">Dose #1</option>
                                                <option value="Dose #2">Dose #2</option>
                                                <option value="Booster #1">Booster #1</option>
                                                <option value="Booster #2">Booster #2</option>
                                            </select>
                                            <div id="add_emp_dose_msg" style="color:#ff0033"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="wfirstName2">Name : </label>
                                            <input type="text" class="form-control " id="add_emp_dose_name"
                                                name="add_emp_dose_name">
                                            <div id="add_emp_dose_name_msg" style="color:#ff0033"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="wfirstName2">Date : </label>
                                            <input type="date" class="form-control " id="add_emp_dose_date"
                                                name="add_emp_dose_date">
                                            <div id="add_emp_dose_date_msg" style="color:#ff0033"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <br>
                                            <input type="button" class="btn btn-lg btn-dark" id="add_emp_dose_submit"
                                                name="addVaccine" value="Add Vaccine">
                                        </div>
                                    </div>
                                </div>
                            @endif
                            <!-- Ajax Qualification Detail Creation Form -->
                            <br>
                            <hr><br>

                            <table
                                class="tablesaw table-striped table-hover table-bordered table no-wrap color-bordered-table inverse-bordered-table"
                                data-tablesaw-mode="columntoggle" style="font-size: 12px;">
                                <thead>
                                    <tr>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="4"
                                            class="border">
                                            Dose
                                        </th>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col
                                            data-tablesaw-priority="3" class="border">
                                            Name
                                        </th>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-priority="1"
                                            class="border">
                                            Date
                                        </th>
                                    </tr>
                                </thead>
                                <tbody id="otherVaccine">
                                    @foreach ($emp_vaccination as $ev)
                                        <tr>
                                            <td class="title">{{ $ev->emp_dose_no }}</td>
                                            <td>{{ $ev->emp_dose_name }}</td>
                                            <td>{{ date('d-M-y', strtotime($ev->emp_dose_date)) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                        </section>

                    </form>
                </div>
            </div>
        </div>

    </div>


@endsection


@section('script')
    <script src="{{ asset('public/assets/node_modules/wizard/jquery.steps.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/wizard/jquery.validate.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/sweetalert2/dist/sweetalert2.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/dropify/dist/js/dropify.min.js') }}"></script>


    <script>
        $(document).ready(function() {

            // Basic
            $('.dropify').dropify();

            //Disable previous days
            var dtToday = new Date();

            var month = dtToday.getMonth() + 1;
            var day = dtToday.getDate();
            var year = dtToday.getFullYear();
            if (month < 10)
                month = '0' + month.toString();
            if (day < 10)
                day = '0' + day.toString();

            var maxDate = year + '-' + month + '-' + day;

            //alert(maxDate);
            $('#startDate').attr('min', maxDate);
            $('#endDate').attr('min', maxDate);

        });

        var form = $(".validation-wizard").show();

        $(".validation-wizard").steps({
            headerTag: "h6",
            bodyTag: "section",
            transitionEffect: "fade",
            titleTemplate: '<span class="step">#index#</span> #title#',
            enableAllSteps: 'true',
            enableFinishButton: @if ($profile_status->profile_status == 'Locked')
                false
            @else
                true
            @endif ,
            labels: {
                finish: "Submit"
            },
            onStepChanging: function(event, currentIndex, newIndex) {
                return currentIndex > newIndex || !(3 === newIndex && Number($("#age-2").val()) < 18) && (
                    currentIndex < newIndex && (form.find(".body:eq(" + newIndex + ") label.error")
                    .remove(), form.find(".body:eq(" + newIndex + ") .error").removeClass("error")), form
                    .validate().settings.ignore = ":disabled,:hidden", form.valid())
            },
            onFinishing: function(event, currentIndex) {
                return form.validate().settings.ignore = ":disabled", form.valid()
            },
            onFinished: function(event, currentIndex) {
                //Swal.fire("Form Submitted!", "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed lorem erat eleifend ex semper, lobortis purus sed.");
                $("#empForm").submit();
            }
        }), $(".validation-wizard").validate({
            ignore: "input[type=hidden]",
            errorClass: "text-danger",
            successClass: "text-success",
            highlight: function(element, errorClass) {
                $(element).removeClass(errorClass)
            },
            unhighlight: function(element, errorClass) {
                $(element).removeClass(errorClass)
            },
            errorPlacement: function(error, element) {
                error.insertAfter(element)
            },
            rules: {
                email: {
                    email: !0
                }
            }
        });

        $("#designation_type").change(function() {
            var desigtype = $("#designation_type").val();
            var _token = $('meta[name="csrf-token"]').attr('content');

            $.ajax({
                url: "{{ route('get-desig') }}",
                type: "POST",
                data: {
                    _token: _token,
                    desigtype: desigtype
                },
                success: function(data) {
                    $("#desig").html(data);
                    //console.log(data);
                }
            });
        })

        //Add Employee Designation
        $("#add_emp_desig_submit").click(function() {

            var designation_type = $("#designation_type").val();
            var desig = $("#desig").val();
            var add_emp_desig_project = $("#add_emp_desig_project").val();
            var add_emp_desig_faculty = $("#add_emp_desig_faculty").val();
            var add_emp_desig_department = $("#add_emp_desig_department").val();
            var add_emp_desig_join_date = $("#add_emp_desig_join_date").val();
            var add_emp_desig_last_date = $("#add_emp_desig_last_date").val();
            var add_emp_desig_payscale = $("#add_emp_desig_payscale").val();
            var add_emp_desig_initial_status = $("#add_emp_desig_initial_status").val();
            var add_emp_desig_current_status = $("#add_emp_desig_current_status").val();
            var add_emp_desig_emp_id = $("#add_emp_desig_emp_id").val();

            var _token = $('meta[name="csrf-token"]').attr('content');


            if (designation_type == "") {
                $("#designation_type_msg").html('Select Designation type');
                return false;
            } else {
                $("#designation_type_msg").html('');
            }

            if (desig == "") {
                $("#desig_msg").html('Select Designation');
                return false;
            } else {
                $("#desig_msg").html('');
            }

            if (add_emp_desig_project == "") {
                $("#add_emp_desig_project_msg").html('Select Project / Campus');
                return false;
            } else {
                $("#add_emp_desig_project_msg").html('');
            }

            if (add_emp_desig_faculty == "") {
                $("#add_emp_desig_faculty_msg").html('Select Faculty');
                return false;
            } else {
                $("#add_emp_desig_faculty_msg").html('');
            }

            if (add_emp_desig_department == "") {
                $("#add_emp_desig_department_msg").html('Select Department');
                return false;
            } else {
                $("#add_emp_desig_department_msg").html('');
            }

            if (add_emp_desig_join_date == "") {
                $("#add_emp_desig_join_date_msg").html('Select Joining Date');
                return false;
            } else {
                $("#add_emp_desig_join_date_msg").html('');
            }

            if (add_emp_desig_payscale == "") {
                $("#add_emp_desig_payscale_msg").html('Insert Payscale');
                return false;
            } else {
                $("#add_emp_desig_payscale_msg").html('');
            }

            $('#add_emp_desig_submit').prop('disabled', true);

            $.ajax({
                url: "{{ route('add_emp_desig') }}",
                type: "POST",
                data: {
                    _token: _token,
                    designation_type: designation_type,
                    desig: desig,
                    add_emp_desig_project: add_emp_desig_project,
                    add_emp_desig_faculty: add_emp_desig_faculty,
                    add_emp_desig_department: add_emp_desig_department,
                    add_emp_desig_join_date: add_emp_desig_join_date,
                    add_emp_desig_last_date: add_emp_desig_last_date,
                    add_emp_desig_payscale: add_emp_desig_payscale,
                    add_emp_desig_initial_status: add_emp_desig_initial_status,
                    add_emp_desig_current_status: add_emp_desig_current_status,
                    add_emp_desig_emp_id: add_emp_desig_emp_id
                },
                success: function(data) {
                    $("#otherDesignation").html(data);

                    $("#designation_type").val('');
                    $("#desig").val('');
                    $("#add_emp_desig_project").val('');
                    $("#add_emp_desig_faculty").val('');
                    $("#add_emp_desig_department").val('');
                    $("#add_emp_desig_join_date").val('');
                    $("#add_emp_desig_last_date").val('');
                    $("#add_emp_desig_payscale").val('');
                    $("#add_emp_desig_initial_status").val('');
                    $("#add_emp_desig_current_status").val('');

                    $('#add_emp_desig_submit').prop('disabled', false);
                }
            });

        });
        //Add Employee Designation Ends

        //Add Employee Qualification
        $("#add_emp_qualification_submit").click(function() {

            var add_emp_qualification_emp_id = $("#add_emp_qualification_emp_id").val();
            var add_emp_qualification_institute = $("#add_emp_qualification_institute").val();
            var add_emp_qualification = $("#add_emp_qualification").val();
            var add_emp_qualification_subject = $("#add_emp_qualification_subject").val();
            var add_emp_qualification_other_subject = $("#add_emp_qualification_other_subject").val();
            var add_emp_qualification_period = $("#add_emp_qualification_period").val();
            var add_emp_qualification_total_year = $("#add_emp_qualification_total_year").val();
            var add_emp_qualification_gpa = $("#add_emp_qualification_gpa").val();

            var _token = $('meta[name="csrf-token"]').attr('content');


            if (add_emp_qualification_institute == "") {
                $("#add_emp_qualification_institute_msg").html('Input Institute Name');
                return false;
            } else {
                $("#add_emp_qualification_institute_msg").html('');
            }

            if (add_emp_qualification == "") {
                $("#add_emp_qualification_msg").html('Select Qualification');
                return false;
            } else {
                $("#add_emp_qualification_msg").html('');
            }

            if (add_emp_qualification_subject == "") {
                $("#add_emp_qualification_subject_msg").html('Select Subject');
                return false;
            } else {
                $("#add_emp_qualification_subject_msg").html('');
            }

            if (add_emp_qualification_period == "") {
                $("#add_emp_qualification_period_msg").html('Input Time Duration');
                return false;
            } else {
                $("#add_emp_qualification_period_msg").html('');
            }

            $('#add_emp_qualification_submit').prop('disabled', true);

            $.ajax({
                url: "{{ route('add_emp_qualification') }}",
                type: "POST",
                data: {
                    _token: _token,
                    add_emp_qualification_emp_id: add_emp_qualification_emp_id,
                    add_emp_qualification_institute: add_emp_qualification_institute,
                    add_emp_qualification: add_emp_qualification,
                    add_emp_qualification_subject: add_emp_qualification_subject,
                    add_emp_qualification_other_subject: add_emp_qualification_other_subject,
                    add_emp_qualification_period: add_emp_qualification_period,
                    add_emp_qualification_total_year: add_emp_qualification_total_year,
                    add_emp_qualification_gpa: add_emp_qualification_gpa
                },
                success: function(data) {
                    $("#otherQualification").html(data);

                    $("#add_emp_qualification_institute").val('');
                    $("#add_emp_qualification").val('');
                    $("#add_emp_qualification_subject").val('');
                    $("#add_emp_qualification_other_subject").val('');
                    $("#add_emp_qualification_period").val('');
                    $("#add_emp_qualification_total_year").val('');
                    $("#add_emp_qualification_gpa").val('');

                    $('#add_emp_qualification_submit').prop('disabled', false);
                }
            });

        });
        //Add Employee Qualification Ends

        //Add Employee Experience
        $("#add_emp_experience_submit").click(function() {

            var add_emp_experience_emp_id = $("#add_emp_experience_emp_id").val();
            var add_emp_experience_institute = $("#add_emp_experience_institute").val();
            var add_emp_experience_from_date = $("#add_emp_experience_from_date").val();
            var add_emp_experience_to_date = $("#add_emp_experience_to_date").val();
            var add_emp_experience_nature_of_work = $("#add_emp_experience_nature_of_work").val();
            var add_emp_experience_position_held = $("#add_emp_experience_position_held").val();
            var add_emp_experience_reason = $("#add_emp_experience_reason").val();


            var _token = $('meta[name="csrf-token"]').attr('content');


            if (add_emp_experience_institute == "") {
                $("#add_emp_experience_institute_msg").html('Input Institute / Organization Name');
                return false;
            } else {
                $("#add_emp_experience_institute_msg").html('');
            }

            if (add_emp_experience_from_date == "") {
                $("#add_emp_experience_from_date_msg").html('Select From Date');
                return false;
            } else {
                $("#add_emp_experience_from_date_msg").html('');
            }

            if (add_emp_experience_nature_of_work == "") {
                $("#add_emp_experience_nature_of_work_msg").html('Input Nature Of Work');
                return false;
            } else {
                $("#add_emp_experience_nature_of_work_msg").html('');
            }

            if (add_emp_experience_position_held == "") {
                $("#add_emp_experience_position_held_msg").html('Input Position Held');
                return false;
            } else {
                $("#add_emp_experience_position_held_msg").html('');
            }

            if (add_emp_experience_reason == "") {
                $("#add_emp_experience_reason_msg").html('Input Reason For Leaving');
                return false;
            } else {
                $("#add_emp_experience_reason_msg").html('');
            }

            $('#add_emp_experience_submit').prop('disabled', true);

            $.ajax({
                url: "{{ route('add_emp_experience') }}",
                type: "POST",
                data: {
                    _token: _token,
                    add_emp_experience_emp_id: add_emp_experience_emp_id,
                    add_emp_experience_institute: add_emp_experience_institute,
                    add_emp_experience_from_date: add_emp_experience_from_date,
                    add_emp_experience_to_date: add_emp_experience_to_date,
                    add_emp_experience_nature_of_work: add_emp_experience_nature_of_work,
                    add_emp_experience_position_held: add_emp_experience_position_held,
                    add_emp_experience_reason: add_emp_experience_reason
                },
                success: function(data) {
                    $("#otherExperience").html(data);

                    $("#add_emp_experience_institute").val('');
                    $("#add_emp_experience_from_date").val('');
                    $("#add_emp_experience_to_date").val('');
                    $("#add_emp_experience_nature_of_work").val('');
                    $("#add_emp_experience_position_held").val('');
                    $("#add_emp_experience_reason").val('');

                    $('#add_emp_experience_submit').prop('disabled', false);
                }
            });

        });
        //Add Employee Experience Ends

        //Add Employee Research
        $("#add_emp_research_submit").click(function() {

            var add_emp_research_emp_id = $("#add_emp_research_emp_id").val();
            var add_emp_research_title = $("#add_emp_research_title").val();
            var add_emp_research_medium = $("#add_emp_research_medium").val();
            var add_emp_research_il = $("#add_emp_research_il").val();
            var add_emp_research_hec = $("#add_emp_research_hec").val();
            var add_emp_research_factor = $("#add_emp_research_factor").val();
            var add_emp_research_date = $("#add_emp_research_date").val();


            var _token = $('meta[name="csrf-token"]').attr('content');


            if (add_emp_research_title == "") {
                $("#add_emp_research_title_msg").html('Input Title');
                return false;
            } else {
                $("#add_emp_research_title_msg").html('');
            }

            if (add_emp_research_medium == "") {
                $("#add_emp_research_medium_msg").html('Input Medium / Journal Name');
                return false;
            } else {
                $("#add_emp_research_medium_msg").html('');
            }

            if (add_emp_research_il == "") {
                $("#add_emp_research_il_msg").html('Select IL');
                return false;
            } else {
                $("#add_emp_research_il_msg").html('');
            }

            if (add_emp_research_hec == "") {
                $("#add_emp_research_hec_msg").html('Select HEC Recognized');
                return false;
            } else {
                $("#add_emp_research_hec_msg").html('');
            }

            if (add_emp_research_factor == "") {
                $("#add_emp_research_factor_msg").html('Input Impact Factor');
                return false;
            } else {
                $("#add_emp_research_factor_msg").html('');
            }

            if (add_emp_research_date == "") {
                $("#add_emp_research_date_msg").html('Select Publish Date');
                return false;
            } else {
                $("#add_emp_research_date_msg").html('');
            }

            $('#add_emp_research_submit').prop('disabled', true);

            $.ajax({
                url: "{{ route('add_emp_research') }}",
                type: "POST",
                data: {
                    _token: _token,
                    add_emp_research_emp_id: add_emp_research_emp_id,
                    add_emp_research_title: add_emp_research_title,
                    add_emp_research_medium: add_emp_research_medium,
                    add_emp_research_il: add_emp_research_il,
                    add_emp_research_hec: add_emp_research_hec,
                    add_emp_research_factor: add_emp_research_factor,
                    add_emp_research_date: add_emp_research_date
                },
                success: function(data) {
                    $("#otherResearch").html(data);

                    $("#add_emp_research_title").val('');
                    $("#add_emp_research_medium").val('');
                    $("#add_emp_research_il").val('');
                    $("#add_emp_research_hec").val('');
                    $("#add_emp_research_factor").val('');
                    $("#add_emp_research_date").val('');

                    $('#add_emp_research_submit').prop('disabled', false);
                }
            });

        });
        //Add Employee Research Ends

        //Add Employee Awards
        $("#add_emp_award_submit").click(function() {

            var add_emp_award_emp_id = $("#add_emp_award_emp_id").val();
            var add_emp_award_title = $("#add_emp_award_title").val();
            var add_emp_award_institute = $("#add_emp_award_institute").val();
            var add_emp_award_date = $("#add_emp_award_date").val();
            var add_emp_award_valid = $("#add_emp_award_valid").val();


            var _token = $('meta[name="csrf-token"]').attr('content');


            if (add_emp_award_title == "") {
                $("#add_emp_award_title_msg").html('Input Title');
                return false;
            } else {
                $("#add_emp_award_title_msg").html('');
            }

            if (add_emp_award_institute == "") {
                $("#add_emp_award_institute_msg").html('Input Institute Name');
                return false;
            } else {
                $("#add_emp_award_institute_msg").html('');
            }

            if (add_emp_award_date == "") {
                $("#add_emp_award_date_msg").html('Select awarded date');
                return false;
            } else {
                $("#add_emp_award_date_msg").html('');
            }


            $('#add_emp_award_submit').prop('disabled', true);

            $.ajax({
                url: "{{ route('add_emp_award') }}",
                type: "POST",
                data: {
                    _token: _token,
                    add_emp_award_emp_id: add_emp_award_emp_id,
                    add_emp_award_title: add_emp_award_title,
                    add_emp_award_institute: add_emp_award_institute,
                    add_emp_award_date: add_emp_award_date,
                    add_emp_award_valid: add_emp_award_valid
                },
                success: function(data) {
                    $("#otherAward").html(data);

                    $("#add_emp_award_title").val('');
                    $("#add_emp_award_institute").val('');
                    $("#add_emp_award_date").val('');
                    $("#add_emp_award_valid").val('');

                    $('#add_emp_award_submit').prop('disabled', false);
                }
            });

        });
        //Add Employee Awards Ends


        //Add Membership
        $("#add_memberships_submit").click(function() {

            var add_memberships_emp_id = $("#add_memberships_emp_id").val();
            var add_memberships_title = $("#add_memberships_title").val();
            var add_memberships_institute = $("#add_memberships_institute").val();
            var add_memberships_date_awarded = $("#add_memberships_date_awarded").val();
            var add_memberships_valid_till = $("#add_memberships_valid_till").val();


            var _token = $('meta[name="csrf-token"]').attr('content');


            if (add_memberships_title == "") {
                $("#add_memberships_title_msg").html('Input Title');
                return false;
            } else {
                $("#add_memberships_title_msg").html('');
            }

            if (add_memberships_institute == "") {
                $("#add_memberships_institute_msg").html('Input Institute Name');
                return false;
            } else {
                $("#add_memberships_institute_msg").html('');
            }

            if (add_memberships_date_awarded == "") {
                $("#add_memberships_date_awarded_msg").html('Select awarded date');
                return false;
            } else {
                $("#add_memberships_date_awarded_msg").html('');
            }


            $('#add_memberships_submit').prop('disabled', true);

            $.ajax({
                url: "{{ route('add_emp_membership') }}",
                type: "POST",
                data: {
                    _token: _token,
                    add_memberships_emp_id: add_memberships_emp_id,
                    add_memberships_title: add_memberships_title,
                    add_memberships_institute: add_memberships_institute,
                    add_memberships_date_awarded: add_memberships_date_awarded,
                    add_memberships_valid_till: add_memberships_valid_till
                },
                success: function(data) {
                    $("#otherMembership").html(data);

                    $("#add_memberships_title").val('');
                    $("#add_memberships_institute").val('');
                    $("#add_memberships_date_awarded").val('');
                    $("#add_memberships_valid_till").val('');

                    $('#add_memberships_submit').prop('disabled', false);
                }
            });

        });
        //Add Membership Ends


        //Add Supervision
        $("#add_supervision_submit").click(function() {

            var add_supervision_emp_id = $("#add_supervision_emp_id").val();
            var add_supervision_title = $("#add_supervision_title").val();
            var add_supervision_institute = $("#add_supervision_institute").val();
            var add_supervision_date_supervised = $("#add_supervision_date_supervised").val();
            var add_supervision_type = $("#add_supervision_type").val();


            var _token = $('meta[name="csrf-token"]').attr('content');


            if (add_supervision_title == "") {
                $("#add_supervision_title_msg").html('Input Title');
                return false;
            } else {
                $("#add_supervision_title_msg").html('');
            }

            if (add_supervision_institute == "") {
                $("#add_supervision_institute_msg").html('Input Institute Name');
                return false;
            } else {
                $("#add_supervision_institute_msg").html('');
            }

            if (add_supervision_date_supervised == "") {
                $("#add_supervision_date_supervised_msg").html('Select supervised date');
                return false;
            } else {
                $("#add_supervision_date_supervised_msg").html('');
            }

            if (add_supervision_type == "") {
                $("#add_supervision_type_msg").html('Input Type');
                return false;
            } else {
                $("#add_supervision_type_msg").html('');
            }


            $('#add_supervision_submit').prop('disabled', true);

            $.ajax({
                url: "{{ route('add_emp_supervision') }}",
                type: "POST",
                data: {
                    _token: _token,
                    add_supervision_title: add_supervision_title,
                    add_supervision_institute: add_supervision_institute,
                    add_supervision_date_supervised: add_supervision_date_supervised,
                    add_supervision_type: add_supervision_type,
                    add_supervision_emp_id: add_supervision_emp_id
                },
                success: function(data) {
                    $("#otherSupervision").html(data);

                    $("#add_supervision_title").val('');
                    $("#add_supervision_institute").val('');
                    $("#add_supervision_date_supervised").val('');
                    $("#add_supervision_type").val('');

                    $('#add_supervision_submit').prop('disabled', false);
                }
            });

        });
        //Add Supervision Ends


        //Add Activity
        $("#add_activity_submit").click(function() {

            var add_activity_emp_id = $("#add_activity_emp_id").val();
            var add_activity_title = $("#add_activity_title").val();
            var add_activity_institute = $("#add_activity_institute").val();
            var add_activity_start_date = $("#add_activity_start_date").val();
            var add_activity_end_date = $("#add_activity_end_date").val();


            var _token = $('meta[name="csrf-token"]').attr('content');


            if (add_activity_title == "") {
                $("#add_activity_title_msg").html('Input Title');
                return false;
            } else {
                $("#add_activity_title_msg").html('');
            }

            if (add_activity_institute == "") {
                $("#add_activity_institute_msg").html('Input Institute Name');
                return false;
            } else {
                $("#add_activity_institute_msg").html('');
            }

            if (add_activity_start_date == "") {
                $("#add_activity_start_date_msg").html('Select Start date');
                return false;
            } else {
                $("#add_activity_start_date_msg").html('');
            }

            $('#add_activity_submit').prop('disabled', true);

            $.ajax({
                url: "{{ route('add_emp_activity') }}",
                type: "POST",
                data: {
                    _token: _token,
                    add_activity_title: add_activity_title,
                    add_activity_institute: add_activity_institute,
                    add_activity_start_date: add_activity_start_date,
                    add_activity_end_date: add_activity_end_date,
                    add_activity_emp_id: add_activity_emp_id
                },
                success: function(data) {
                    $("#otherActivity").html(data);

                    $("#add_activity_title").val('');
                    $("#add_activity_institute").val('');
                    $("#add_activity_start_date").val('');
                    $("#add_activity_end_date").val('');

                    $('#add_activity_submit').prop('disabled', false);
                }
            });

        });
        //Add Activity Ends


        //Add Interest
        $("#add_interest_submit").click(function() {

            var add_interest_emp_id = $("#add_interest_emp_id").val();
            var add_interest_para = $("#add_interest_para").val();

            var _token = $('meta[name="csrf-token"]').attr('content');

            if (add_interest_para == "") {
                $("#add_interest_para_msg").html('Input Para');
                return false;
            } else {
                $("#add_interest_para_msg").html('');
            }


            $('#add_interest_submit').prop('disabled', true);

            $.ajax({
                url: "{{ route('add_emp_interest') }}",
                type: "POST",
                data: {
                    _token: _token,
                    add_interest_emp_id: add_interest_emp_id,
                    add_interest_para: add_interest_para
                },
                success: function(data) {

                    if (data != 'No Data') {
                        $("#otherInterest").html(data);

                        $("#add_interest_para").val('');

                        $('#add_interest_submit').prop('disabled', false);
                    } else {
                        $("#add_interest_para_msg").html('You are allowed to post only one interest');
                    }

                }
            });

        });
        //Add Interest Ends


        //Add Rgc
        $("#add_rgc_submit").click(function() {

            var add_rgc_emp_id = $("#add_rgc_emp_id").val();
            var add_rgc_title = $("#add_rgc_title").val();
            var add_rgc_institute = $("#add_rgc_institute").val();
            var add_rgc_start_date = $("#add_rgc_start_date").val();
            var add_rgc_amount_awarded = $("#add_rgc_amount_awarded").val();


            var _token = $('meta[name="csrf-token"]').attr('content');


            if (add_rgc_title == "") {
                $("#add_rgc_title_msg").html('Input Title');
                return false;
            } else {
                $("#add_rgc_title_msg").html('');
            }

            if (add_rgc_institute == "") {
                $("#add_rgc_institute_msg").html('Input Institute Name');
                return false;
            } else {
                $("#add_rgc_institute_msg").html('');
            }

            if (add_rgc_start_date == "") {
                $("#add_rgc_start_date_msg").html('Select Start date');
                return false;
            } else {
                $("#add_rgc_start_date_msg").html('');
            }

            if (add_rgc_amount_awarded == "") {
                $("#add_rgc_amount_awarded_msg").html('Select Start date');
                return false;
            } else {
                $("#add_rgc_amount_awarded_msg").html('');
            }

            $('#add_rgc_submit').prop('disabled', true);

            $.ajax({
                url: "{{ route('add_emp_rgc') }}",
                type: "POST",
                data: {
                    _token: _token,
                    add_rgc_title: add_rgc_title,
                    add_rgc_institute: add_rgc_institute,
                    add_rgc_start_date: add_rgc_start_date,
                    add_rgc_amount_awarded: add_rgc_amount_awarded,
                    add_rgc_emp_id: add_rgc_emp_id
                },
                success: function(data) {
                    $("#otherRgc").html(data);

                    $("#add_rgc_title").val('');
                    $("#add_rgc_institute").val('');
                    $("#add_rgc_start_date").val('');
                    $("#add_rgc_amount_awarded").val('');

                    $('#add_rgc_submit').prop('disabled', false);
                }
            });

        });
        //Add Rgc Ends


        //Add Creative Accomplishments
        $("#add_accomplishments_submit").click(function() {

            var add_accomplishments_emp_id = $("#add_accomplishments_emp_id").val();
            var add_accomplishments_title = $("#add_accomplishments_title").val();
            var add_accomplishments_institute = $("#add_accomplishments_institute").val();
            var add_accomplishments_date = $("#add_accomplishments_date").val();

            var _token = $('meta[name="csrf-token"]').attr('content');


            if (add_accomplishments_title == "") {
                $("#add_accomplishments_title_msg").html('Input Title');
                return false;
            } else {
                $("#add_accomplishments_title_msg").html('');
            }

            if (add_accomplishments_institute == "") {
                $("#add_accomplishments_institute_msg").html('Input Institute Name');
                return false;
            } else {
                $("#add_accomplishments_institute_msg").html('');
            }

            if (add_rgc_start_date == "") {
                $("#add_rgc_start_date_msg").html('Select Start date');
                return false;
            } else {
                $("#add_rgc_start_date_msg").html('');
            }

            if (add_accomplishments_date == "") {
                $("#add_accomplishments_date_msg").html('Select Accomplishment date');
                return false;
            } else {
                $("#add_accomplishments_date_msg").html('');
            }

            $('#add_accomplishments_submit').prop('disabled', true);

            $.ajax({
                url: "{{ route('add_emp_accomplishment') }}",
                type: "POST",
                data: {
                    _token: _token,
                    add_accomplishments_title: add_accomplishments_title,
                    add_accomplishments_institute: add_accomplishments_institute,
                    add_accomplishments_date: add_accomplishments_date,
                    add_accomplishments_emp_id: add_accomplishments_emp_id
                },
                success: function(data) {
                    $("#otherAccomplishments").html(data);

                    $("#add_accomplishments_title").val('');
                    $("#add_accomplishments_institute").val('');
                    $("#add_accomplishments_date").val('');

                    $('#add_accomplishments_submit').prop('disabled', false);
                }
            });

        });
        //Add Creative Accomplishments Ends


        //Add Presentations
        $("#add_presentation_submit").click(function() {

            var add_presentation_emp_id = $("#add_presentation_emp_id").val();
            var add_presentation_title = $("#add_presentation_title").val();
            var add_presentation_institute = $("#add_presentation_institute").val();
            var add_presentation_date = $("#add_presentation_date").val();

            var _token = $('meta[name="csrf-token"]').attr('content');


            if (add_presentation_title == "") {
                $("#add_presentation_title_msg").html('Input Title');
                return false;
            } else {
                $("#add_presentation_title_msg").html('');
            }

            if (add_presentation_institute == "") {
                $("#add_presentation_institute_msg").html('Input Institute Name');
                return false;
            } else {
                $("#add_presentation_institute_msg").html('');
            }

            if (add_presentation_date == "") {
                $("#add_presentation_date_msg").html('Select Start date');
                return false;
            } else {
                $("#add_presentation_date_msg").html('');
            }


            $('#add_presentation_submit').prop('disabled', true);

            $.ajax({
                url: "{{ route('add_emp_presentation') }}",
                type: "POST",
                data: {
                    _token: _token,
                    add_presentation_title: add_presentation_title,
                    add_presentation_institute: add_presentation_institute,
                    add_presentation_date: add_presentation_date,
                    add_presentation_emp_id: add_presentation_emp_id
                },
                success: function(data) {
                    $("#otherPresentation").html(data);

                    $("#add_presentation_title").val('');
                    $("#add_presentation_institute").val('');
                    $("#add_presentation_date").val('');

                    $('#add_presentation_submit').prop('disabled', false);
                }
            });

        });
        //Add Presentations Ends


        //Add Employee Constant Allowance
        $("#add_emp_constant_btn").click(function() {

            var add_emp_constant_date = $("#add_emp_constant_date").val();
            var add_emp_constant_allowance = $("#add_emp_constant_allowance").val();
            var add_emp_constant_amount = $("#add_emp_constant_amount").val();
            var add_emp_award_emp_id = $("#add_emp_award_emp_id").val();


            var _token = $('meta[name="csrf-token"]').attr('content');


            if (add_emp_constant_date == "") {
                $("#add_emp_constant_date_msg").html('Choose Date');
                return false;
            } else {
                $("#add_emp_constant_date_msg").html('');
            }

            if (add_emp_constant_allowance == "") {
                $("#add_emp_constant_allowance_msg").html('Choose Allowance Type');
                return false;
            } else {
                $("#add_emp_constant_allowance_msg").html('');
            }

            if (add_emp_constant_amount == "") {
                $("#add_emp_constant_amount_msg").html('Input amount');
                return false;
            } else {
                $("#add_emp_constant_amount_msg").html('');
            }


            $('#add_emp_constant_btn').prop('disabled', true);

            $.ajax({
                url: "{{ route('add_emp_allowance') }}",
                type: "POST",
                data: {
                    _token: _token,
                    add_emp_award_emp_id: add_emp_award_emp_id,
                    add_emp_constant_date: add_emp_constant_date,
                    add_emp_constant_allowance: add_emp_constant_allowance,
                    add_emp_constant_amount: add_emp_constant_amount
                },
                success: function(data) {
                    $("#otherConstant").html(data);

                    $("#add_emp_constant_date").val('');
                    $("#add_emp_constant_allowance").val('');
                    $("#add_emp_constant_amount").val('');

                    $('#add_emp_constant_btn').prop('disabled', false);
                }
            });

        });
        //Add Employee Constant Allowance

        //Add Employee Dependent
        $("#add_emp_dependent_submit").click(function() {

            var add_emp_dependent_emp_id = $("#add_emp_dependent_emp_id").val();
            var add_emp_dependent_name = $("#add_emp_dependent_name").val();
            var add_emp_dependent_dob = $("#add_emp_dependent_dob").val();
            var add_emp_dependent_gender = $("#add_emp_dependent_gender").val();
            var add_emp_dependent_relation = $("#add_emp_dependent_relation").val();


            var _token = $('meta[name="csrf-token"]').attr('content');


            if (add_emp_dependent_name == "") {
                $("#add_emp_dependent_name_msg").html('Input Dependent Name');
                return false;
            } else {
                $("#add_emp_dependent_name_msg").html('');
            }

            if (add_emp_dependent_dob == "") {
                $("#add_emp_dependent_dob_msg").html('Choose Dependent Date of Birth');
                return false;
            } else {
                $("#add_emp_dependent_dob_msg").html('');
            }

            if (add_emp_dependent_gender == "") {
                $("#add_emp_dependent_gender_msg").html('Choose Dependent Gender');
                return false;
            } else {
                $("#add_emp_dependent_gender_msg").html('');
            }

            if (add_emp_dependent_relation == "") {
                $("#add_emp_dependent_relation_msg").html('Input Relation with Dependent');
                return false;
            } else {
                $("#add_emp_dependent_relation_msg").html('');
            }

            $('#add_emp_dependent_submit').prop('disabled', true);

            $.ajax({
                url: "{{ route('add_emp_dependent') }}",
                type: "POST",
                data: {
                    _token: _token,
                    add_emp_dependent_emp_id: add_emp_dependent_emp_id,
                    add_emp_dependent_name: add_emp_dependent_name,
                    add_emp_dependent_dob: add_emp_dependent_dob,
                    add_emp_dependent_gender: add_emp_dependent_gender,
                    add_emp_dependent_relation: add_emp_dependent_relation
                },
                success: function(data) {
                    $("#otherDependent").html(data);

                    $("#add_emp_dependent_name").val('');
                    $("#add_emp_dependent_dob").val('');
                    $("#add_emp_dependent_gender").val('');
                    $("#add_emp_dependent_relation").val('');

                    $('#add_emp_dependent_submit').prop('disabled', false);
                }
            });

        });
        //Add Employee Dependent

        //Add Employee Vaccination
        $("#add_emp_dose_submit").click(function() {

            var add_emp_dose_emp_id = $("#add_emp_dose_emp_id").val();
            var add_emp_dose = $("#add_emp_dose").val();
            var add_emp_dose_name = $("#add_emp_dose_name").val();
            var add_emp_dose_date = $("#add_emp_dose_date").val();

            var _token = $('meta[name="csrf-token"]').attr('content');


            if (add_emp_dose == "") {
                $("#add_emp_dose_msg").html('Choose Dose Number');
                return false;
            } else {
                $("#add_emp_dose_msg").html('');
            }

            if (add_emp_dose_name == "") {
                $("#add_emp_dose_name_msg").html('Input Dose Name');
                return false;
            } else {
                $("#add_emp_dose_name_msg").html('');
            }

            if (add_emp_dose_date == "") {
                $("#add_emp_dose_date_msg").html('Input Vaccination Date');
                return false;
            } else {
                $("#add_emp_dose_date_msg").html('');
            }

            $('#add_emp_dose_submit').prop('disabled', true);

            $.ajax({
                url: "{{ route('add_emp_vaccine') }}",
                type: "POST",
                data: {
                    _token: _token,
                    add_emp_dose_emp_id: add_emp_dose_emp_id,
                    add_emp_dose: add_emp_dose,
                    add_emp_dose_name: add_emp_dose_name,
                    add_emp_dose_date: add_emp_dose_date
                },
                success: function(data) {
                    $("#otherVaccine").html(data);

                    $("#add_emp_dose").val('');
                    $("#add_emp_dose_name").val('');
                    $("#add_emp_dose_date").val('');

                    $('#add_emp_dose_submit').prop('disabled', false);
                }
            });

        });
        //Add Employee Vaccination

        $("#showAllowanceTable").click(function() {
            $("#allowanceTable").show();
        });

        $("#showDeductionTable").click(function() {
            $("#DeductionTable").show();
        });

        $("#searchBtn").click(function() {
            var searchInput = $("#search").val();

            if (searchInput.length > 2) {
                $("#searchEmpForm").submit();
            } else {
                $("#searchError").html('Type minimum 3 characters.');
            }
        });

        $("#faculty").change(function() {
            var faculty_id = $("#faculty").val();
            var _token = $('meta[name="csrf-token"]').attr('content');

            $.ajax({
                url: "{{ route('get_emp_institute') }}",
                type: "POST",
                data: {
                    _token: _token,
                    faculty_id: faculty_id
                },
                success: function(data) {
                    $("#institute_id").html(data);
                }
            });
        });

        function editOtherDesig(recId, designationId) {

            var jd_0 = $("#jd_" + recId).text();
            var lwd_0 = $("#lwd_" + recId).text();
            var ps_0 = $("#ps_" + recId).text();
            var is_0 = $("#is_" + recId).text();
            var cs_0 = $("#cs_" + recId).text();

            $("#desig_00").hide();
            $("#desig_01").hide();
            $("#desig_form_1").show();
            $("#desig_form_2").show();

            $("#desig_form_1").attr('data-designation-id', designationId);

            var mydate = new Date(jd_0);
            var month = ["01", "02", "03", "04", "05", "06",
                "07", "08", "09", "10", "11", "12"
            ][mydate.getMonth()];
            var date = ["01", "02", "03", "04", "05", "06",
                "07", "08", "09", "10", "11", "12", "13", "14", "15", "16", "17", "18",
                "19", "20", "21", "22", "23", "24", "25", "26", "27", "28", "29", "30", "31"
            ][mydate.getDate() - 1];
            var str = mydate.getFullYear() + '-' + month + '-' + date;



            //var add_emp_desig_join_date = document.getElementById("add_emp_desig_join_date").value = "2022-12-23";
            var update_emp_desig_join_date = document.getElementById("update_emp_desig_join_date").value = str;
            var update_emp_desig_last_date = $("#update_emp_desig_last_date").val(lwd_0);
            var update_emp_desig_payscale = $("#update_emp_desig_payscale").val(ps_0);
            var update_emp_desig_initial_status = $("#update_emp_desig_initial_status ").val(is_0);
            var update_emp_desig_current_status = $("#update_emp_desig_current_status").val(cs_0);

        }


        function editMembership(recId, membershipId) {

            var mTitle = $("#mTitle_" + recId).text();
            var mInstitute = $("#mInstitute_" + recId).text();
            var mDawarded = $("#mDawarded_" + recId).text();
            var mValid = $("#mValid_" + recId).text();

            $("#membership_00").hide();
            $("#membership_form_1").show();

            $("#membership_form_1").attr('data-membership-id', membershipId);

            var mydate = new Date(mDawarded);
            var month = ["01", "02", "03", "04", "05", "06",
                "07", "08", "09", "10", "11", "12"
            ][mydate.getMonth()];
            var date = ["01", "02", "03", "04", "05", "06",
                "07", "08", "09", "10", "11", "12", "13", "14", "15", "16", "17", "18",
                "19", "20", "21", "22", "23", "24", "25", "26", "27", "28", "29", "30", "31"
            ][mydate.getDate() - 1];
            var str = mydate.getFullYear() + '-' + month + '-' + date;


            //Valid Till
            var mydateValid = new Date(mValid);
            var monthValid = ["01", "02", "03", "04", "05", "06",
                "07", "08", "09", "10", "11", "12"
            ][mydateValid.getMonth()];
            var dateValid = ["01", "02", "03", "04", "05", "06",
                "07", "08", "09", "10", "11", "12", "13", "14", "15", "16", "17", "18",
                "19", "20", "21", "22", "23", "24", "25", "26", "27", "28", "29", "30", "31"
            ][mydateValid.getDate() - 1];
            var strValid = mydateValid.getFullYear() + '-' + monthValid + '-' + dateValid;



            //var add_emp_desig_join_date = document.getElementById("add_emp_desig_join_date").value = "2022-12-23";
            var update_mDawarded = document.getElementById("update_mDawarded").value = str;
            var update_mValid = $("#update_mValid").val(strValid);
            var update_mInstitute = $("#update_mInstitute").val(mInstitute);
            var update_mTitle = $("#update_mTitle").val(mTitle);

        }


        //Update Membership
        $("#update_mSubmit").click(function() {

            var update_mTitle = $("#update_mTitle").val();
            var update_mInstitute = $("#update_mInstitute").val();
            var update_mDawarded = $("#update_mDawarded").val();
            var update_mValid = $("#update_mValid").val();
            var add_memberships_emp_id = $("#add_memberships_emp_id").val();

            var ddi = $("#membership_form_1").attr('data-membership-id');

            var _token = $('meta[name="csrf-token"]').attr('content');


            $('#update_mSubmit').prop('disabled', true);

            $.ajax({
                url: "{{ route('update_emp_membership') }}",
                type: "POST",
                data: {
                    _token: _token,
                    update_mTitle: update_mTitle,
                    update_mInstitute: update_mInstitute,
                    update_mDawarded: update_mDawarded,
                    update_mValid: update_mValid,
                    add_memberships_emp_id: add_memberships_emp_id,
                    ddi: ddi
                },
                success: function(data) {
                    $("#otherMembership").html(data);

                    $('#update_mSubmit').prop('disabled', false);

                    $("#membership_00").show();
                    $("#membership_form_1").hide();

                }
            });

        });
        //Update Membership Ends


        //Update Employee Designation
        $("#update_emp_desig_submit").click(function() {

            var update_emp_desig_last_date = $("#update_emp_desig_last_date").val();
            var update_emp_desig_initial_status = $("#update_emp_desig_initial_status").val();
            var update_emp_desig_current_status = $("#update_emp_desig_current_status").val();
            var add_emp_desig_emp_id = $("#add_emp_desig_emp_id").val();

            var ddi = $("#desig_form_1").attr('data-designation-id');

            var _token = $('meta[name="csrf-token"]').attr('content');


            $('#update_emp_desig_submit').prop('disabled', true);

            $.ajax({
                url: "{{ route('update_emp_desig') }}",
                type: "POST",
                data: {
                    _token: _token,
                    update_emp_desig_last_date: update_emp_desig_last_date,
                    update_emp_desig_initial_status: update_emp_desig_initial_status,
                    update_emp_desig_current_status: update_emp_desig_current_status,
                    add_emp_desig_emp_id: add_emp_desig_emp_id,
                    ddi: ddi
                },
                success: function(data) {
                    $("#otherDesignation").html(data);

                    $('#update_emp_desig_submit').prop('disabled', false);

                    $("#desig_00").show();
                    $("#desig_01").show();
                    $("#desig_form_1").hide();
                    $("#desig_form_2").hide();

                }
            });

        });
        //Update Employee Designation Ends


        function editSupervision(recId, supervisionId) {

            var sTitle = $("#sTitle_" + recId).text();
            var sInstitute = $("#sInstitute_" + recId).text();
            var sDsupervised = $("#sDsupervised_" + recId).text();
            var sStype = $("#sStype_" + recId).text();

            $("#supervision_00").hide();
            $("#supervision_form_1").show();

            $("#supervision_form_1").attr('data-supervision-id', supervisionId);

            var mydate = new Date(sDsupervised);
            var month = ["01", "02", "03", "04", "05", "06",
                "07", "08", "09", "10", "11", "12"
            ][mydate.getMonth()];
            var date = ["01", "02", "03", "04", "05", "06",
                "07", "08", "09", "10", "11", "12", "13", "14", "15", "16", "17", "18",
                "19", "20", "21", "22", "23", "24", "25", "26", "27", "28", "29", "30", "31"
            ][mydate.getDate() - 1];
            var str = mydate.getFullYear() + '-' + month + '-' + date;


            //var add_emp_desig_join_date = document.getElementById("add_emp_desig_join_date").value = "2022-12-23";
            var update_sDsupervised = document.getElementById("update_sDsupervised").value = str;
            var update_sStype = $("#update_sStype").val(sStype);
            var update_sInstitute = $("#update_sInstitute").val(sInstitute);
            var update_sTitle = $("#update_sTitle").val(sTitle);

        }


        //Update Supervision
        $("#update_sSubmit").click(function() {

            var update_sTitle = $("#update_sTitle").val();
            var update_sInstitute = $("#update_sInstitute").val();
            var update_sDsupervised = $("#update_sDsupervised").val();
            var update_sStype = $("#update_sStype").val();
            var add_supervision_emp_id = $("#add_supervision_emp_id").val();

            var ddi = $("#supervision_form_1").attr('data-supervision-id');

            var _token = $('meta[name="csrf-token"]').attr('content');


            $('#update_sSubmit').prop('disabled', true);

            $.ajax({
                url: "{{ route('update_emp_supervision') }}",
                type: "POST",
                data: {
                    _token: _token,
                    update_sTitle: update_sTitle,
                    update_sInstitute: update_sInstitute,
                    update_sDsupervised: update_sDsupervised,
                    update_sStype: update_sStype,
                    add_supervision_emp_id: add_supervision_emp_id,
                    ddi: ddi
                },
                success: function(data) {
                    $("#otherSupervision").html(data);

                    $('#update_sSubmit').prop('disabled', false);

                    $("#supervision_00").show();
                    $("#supervision_form_1").hide();

                }
            });

        });
        //Update Supervision Ends



        function editActivity(recId, activityId) {

            var aTitle = $("#aTitle_" + recId).text();
            var aInstitute = $("#aInstitute_" + recId).text();
            var aSdate = $("#aSdate_" + recId).text();
            var aEdate = $("#aEdate_" + recId).text();

            $("#activity_00").hide();
            $("#activity_form_1").show();

            $("#activity_form_1").attr('data-activity-id', activityId);

            var mydate = new Date(aSdate);
            var month = ["01", "02", "03", "04", "05", "06",
                "07", "08", "09", "10", "11", "12"
            ][mydate.getMonth()];
            var date = ["01", "02", "03", "04", "05", "06",
                "07", "08", "09", "10", "11", "12", "13", "14", "15", "16", "17", "18",
                "19", "20", "21", "22", "23", "24", "25", "26", "27", "28", "29", "30", "31"
            ][mydate.getDate() - 1];
            var str = mydate.getFullYear() + '-' + month + '-' + date;


            var myEdate = new Date(aEdate);
            var Emonth = ["01", "02", "03", "04", "05", "06",
                "07", "08", "09", "10", "11", "12"
            ][myEdate.getMonth()];
            var Edate = ["01", "02", "03", "04", "05", "06",
                "07", "08", "09", "10", "11", "12", "13", "14", "15", "16", "17", "18",
                "19", "20", "21", "22", "23", "24", "25", "26", "27", "28", "29", "30", "31"
            ][myEdate.getDate() - 1];
            var Estr = myEdate.getFullYear() + '-' + Emonth + '-' + Edate;


            //var add_emp_desig_join_date = document.getElementById("add_emp_desig_join_date").value = "2022-12-23";
            var update_aSdate = document.getElementById("update_aSdate").value = str;
            var update_aEdate = document.getElementById("update_aEdate").value = Estr;
            var update_aInstitute = $("#update_aInstitute").val(aInstitute);
            var update_aTitle = $("#update_aTitle").val(aTitle);

        }


        //Update Activity
        $("#update_aSubmit").click(function() {

            var update_aTitle = $("#update_aTitle").val();
            var update_aInstitute = $("#update_aInstitute").val();
            var update_aSdate = $("#update_aSdate").val();
            var update_aEdate = $("#update_aEdate").val();
            var add_activity_emp_id = $("#add_activity_emp_id").val();

            var ddi = $("#activity_form_1").attr('data-activity-id');

            var _token = $('meta[name="csrf-token"]').attr('content');


            $('#update_aSubmit').prop('disabled', true);

            $.ajax({
                url: "{{ route('update_emp_activity') }}",
                type: "POST",
                data: {
                    _token: _token,
                    update_aTitle: update_aTitle,
                    update_aInstitute: update_aInstitute,
                    update_aSdate: update_aSdate,
                    update_aEdate: update_aEdate,
                    add_activity_emp_id: add_activity_emp_id,
                    ddi: ddi
                },
                success: function(data) {
                    $("#otherActivity").html(data);

                    $('#update_aSubmit').prop('disabled', false);

                    $("#activity_00").show();
                    $("#activity_form_1").hide();

                }
            });

        });
        //Update Activity Ends


        function editInterest(recId, interestId) {

            var iPara = $("#iPara_" + recId).text();

            $("#interest_00").hide();
            $("#interest_form_1").show();

            $("#interest_form_1").attr('data-interest-id', interestId);

            var update_iPara = $("#update_iPara").val(iPara);

        }


        //Update Interest
        $("#update_iSubmit").click(function() {

            var update_iPara = $("#update_iPara").val();
            var add_interest_emp_id = $("#add_interest_emp_id").val();

            var ddi = $("#interest_form_1").attr('data-interest-id');

            var _token = $('meta[name="csrf-token"]').attr('content');


            $('#update_iSubmit').prop('disabled', true);

            $.ajax({
                url: "{{ route('update_emp_interest') }}",
                type: "POST",
                data: {
                    _token: _token,
                    update_iPara: update_iPara,
                    add_interest_emp_id: add_interest_emp_id,
                    ddi: ddi
                },
                success: function(data) {
                    $("#otherInterest").html(data);

                    $('#update_iSubmit').prop('disabled', false);

                    $("#interest_00").show();
                    $("#interest_form_1").hide();

                }
            });

        });
        //Update Interest Ends


        function editRgc(recId, rgcId) {

            var rgcTitle = $("#rgcTitle_" + recId).text();
            var rgcInstitute = $("#rgcInstitute_" + recId).text();
            var rgcSdate = $("#rgcSdate_" + recId).text();
            var rgcAawarded = $("#rgcAawarded_" + recId).text();

            $("#rgc_00").hide();
            $("#rgc_form_1").show();

            $("#rgc_form_1").attr('data-rgc-id', rgcId);

            var mydate = new Date(rgcSdate);
            var month = ["01", "02", "03", "04", "05", "06",
                "07", "08", "09", "10", "11", "12"
            ][mydate.getMonth()];
            var date = ["01", "02", "03", "04", "05", "06",
                "07", "08", "09", "10", "11", "12", "13", "14", "15", "16", "17", "18",
                "19", "20", "21", "22", "23", "24", "25", "26", "27", "28", "29", "30", "31"
            ][mydate.getDate() - 1];
            var str = mydate.getFullYear() + '-' + month + '-' + date;


            //var add_emp_desig_join_date = document.getElementById("add_emp_desig_join_date").value = "2022-12-23";
            var update_rgcSdate = document.getElementById("update_rgcSdate").value = str;
            var update_rgcAawarded = $("#update_rgcAawarded").val(rgcAawarded);
            var update_rgcInstitute = $("#update_rgcInstitute").val(rgcInstitute);
            var update_rgcTitle = $("#update_rgcTitle").val(rgcTitle);

        }


        //Update Rgc
        $("#update_rgcSubmit").click(function() {

            var update_rgcTitle = $("#update_rgcTitle").val();
            var update_rgcInstitute = $("#update_rgcInstitute").val();
            var update_rgcSdate = $("#update_rgcSdate").val();
            var update_rgcAawarded = $("#update_rgcAawarded").val();
            var add_rgc_emp_id = $("#add_rgc_emp_id").val();

            var ddi = $("#rgc_form_1").attr('data-rgc-id');

            var _token = $('meta[name="csrf-token"]').attr('content');


            $('#update_rgcSubmit').prop('disabled', true);

            $.ajax({
                url: "{{ route('update_emp_rgc') }}",
                type: "POST",
                data: {
                    _token: _token,
                    update_rgcTitle: update_rgcTitle,
                    update_rgcInstitute: update_rgcInstitute,
                    update_rgcSdate: update_rgcSdate,
                    update_rgcAawarded: update_rgcAawarded,
                    add_rgc_emp_id: add_rgc_emp_id,
                    ddi: ddi
                },
                success: function(data) {
                    $("#otherRgc").html(data);

                    $('#update_rgcSubmit').prop('disabled', false);

                    $("#rgc_00").show();
                    $("#rgc_form_1").hide();

                }
            });

        });
        //Update Rgc Ends


        function editAccomplishments(recId, accId) {

            var accomplishmentsTitle = $("#accomplishmentsTitle_" + recId).text();
            var accomplishmentsInstitute = $("#accomplishmentsInstitute_" + recId).text();
            var accomplishmentsDate = $("#accomplishmentsDate_" + recId).text();

            $("#accomplishments_00").hide();
            $("#accomplishments_form_1").show();

            $("#accomplishments_form_1").attr('data-accomplishments-id', accId);

            var mydate = new Date(accomplishmentsDate);
            var month = ["01", "02", "03", "04", "05", "06",
                "07", "08", "09", "10", "11", "12"
            ][mydate.getMonth()];
            var date = ["01", "02", "03", "04", "05", "06",
                "07", "08", "09", "10", "11", "12", "13", "14", "15", "16", "17", "18",
                "19", "20", "21", "22", "23", "24", "25", "26", "27", "28", "29", "30", "31"
            ][mydate.getDate() - 1];
            var str = mydate.getFullYear() + '-' + month + '-' + date;


            //var add_emp_desig_join_date = document.getElementById("add_emp_desig_join_date").value = "2022-12-23";
            var update_accomplishmentsDate = document.getElementById("update_accomplishmentsDate").value = str;
            var update_accomplishmentsInstitute = $("#update_accomplishmentsInstitute").val(accomplishmentsInstitute);
            var update_accomplishmentsTitle = $("#update_accomplishmentsTitle").val(accomplishmentsTitle);

        }


        //Update Creative Accomplishments
        $("#update_accomplishmentsSubmit").click(function() {

            var update_accomplishmentsTitle = $("#update_accomplishmentsTitle").val();
            var update_accomplishmentsInstitute = $("#update_accomplishmentsInstitute").val();
            var update_accomplishmentsDate = $("#update_accomplishmentsDate").val();
            var add_accomplishments_emp_id = $("#add_accomplishments_emp_id").val();

            var ddi = $("#accomplishments_form_1").attr('data-accomplishments-id');

            var _token = $('meta[name="csrf-token"]').attr('content');


            $('#update_accomplishmentsSubmit').prop('disabled', true);

            $.ajax({
                url: "{{ route('update_emp_accomplishment') }}",
                type: "POST",
                data: {
                    _token: _token,
                    update_accomplishmentsTitle: update_accomplishmentsTitle,
                    update_accomplishmentsInstitute: update_accomplishmentsInstitute,
                    update_accomplishmentsDate: update_accomplishmentsDate,
                    add_accomplishments_emp_id: add_accomplishments_emp_id,
                    ddi: ddi
                },
                success: function(data) {
                    $("#otherAccomplishments").html(data);

                    $('#update_accomplishmentsSubmit').prop('disabled', false);

                    $("#accomplishments_00").show();
                    $("#accomplishments_form_1").hide();

                }
            });

        });
        //Update Creative Accomplishments Ends



        function editPresentation(recId, presentationId) {

            var presentationTitle = $("#presentationTitle_" + recId).text();
            var presentationInstitute = $("#presentationInstitute_" + recId).text();
            var presentationDate = $("#presentationDate_" + recId).text();

            $("#presentation_00").hide();
            $("#presentation_form_1").show();

            $("#presentation_form_1").attr('data-presentation-id', presentationId);

            var mydate = new Date(presentationDate);
            var month = ["01", "02", "03", "04", "05", "06",
                "07", "08", "09", "10", "11", "12"
            ][mydate.getMonth()];
            var date = ["01", "02", "03", "04", "05", "06",
                "07", "08", "09", "10", "11", "12", "13", "14", "15", "16", "17", "18",
                "19", "20", "21", "22", "23", "24", "25", "26", "27", "28", "29", "30", "31"
            ][mydate.getDate() - 1];
            var str = mydate.getFullYear() + '-' + month + '-' + date;


            //var add_emp_desig_join_date = document.getElementById("add_emp_desig_join_date").value = "2022-12-23";
            var update_presentationDate = document.getElementById("update_presentationDate").value = str;
            var update_presentationInstitute = $("#update_presentationInstitute").val(presentationInstitute);
            var update_presentationTitle = $("#update_presentationTitle").val(presentationTitle);

        }


        //Update Creative Accomplishments
        $("#update_presentationSubmit").click(function() {

            var update_presentationTitle = $("#update_presentationTitle").val();
            var update_presentationInstitute = $("#update_presentationInstitute").val();
            var update_presentationDate = $("#update_presentationDate").val();
            var add_presentation_emp_id = $("#add_presentation_emp_id").val();

            var ddi = $("#presentation_form_1").attr('data-presentation-id');

            var _token = $('meta[name="csrf-token"]').attr('content');


            $('#update_presentationSubmit').prop('disabled', true);

            $.ajax({
                url: "{{ route('update_emp_presentation') }}",
                type: "POST",
                data: {
                    _token: _token,
                    update_presentationTitle: update_presentationTitle,
                    update_presentationInstitute: update_presentationInstitute,
                    update_presentationDate: update_presentationDate,
                    add_presentation_emp_id: add_presentation_emp_id,
                    ddi: ddi
                },
                success: function(data) {
                    $("#otherPresentation").html(data);

                    $('#update_presentationSubmit').prop('disabled', false);

                    $("#presentation_00").show();
                    $("#presentation_form_1").hide();

                }
            });

        });
        //Update Creative Accomplishments Ends


        //Delete Constant Allowance
        function deleteAllowance(empId, aId) {
            var empId = empId;
            var aId = aId;
            var _token = $('meta[name="csrf-token"]').attr('content');

            $.ajax({
                url: "{{ route('delete-allowance') }}",
                type: "POST",
                data: {
                    _token: _token,
                    empId: empId,
                    aId: aId
                },
                success: function(data) {
                    alert('Allowance deleted successfully');
                }
            });
        }
        //Delete Constant Allowance


        //Add Deduction Allowance
        $("#add_emp_deduction_btn").click(function() {

            var add_emp_deduction = $("#add_emp_deduction").val();
            var add_emp_deduction_amount = $("#add_emp_deduction_amount").val();
            var add_emp_deduction_per = $("#add_emp_deduction_per").val();
            var add_emp_award_emp_id = $("#add_emp_award_emp_id").val();

            var _token = $('meta[name="csrf-token"]').attr('content');

            $.ajax({
                url: "{{ route('add_emp_deduction') }}",
                type: "POST",
                data: {
                    _token: _token,
                    add_emp_award_emp_id: add_emp_award_emp_id,
                    add_emp_deduction: add_emp_deduction,
                    add_emp_deduction_amount: add_emp_deduction_amount,
                    add_emp_deduction_per: add_emp_deduction_per
                },
                success: function(data) {
                    $("#otherDeduction").html(data);

                    $("#add_emp_deduction").val('');
                    $("#add_emp_deduction_amount").val('');
                    $("#add_emp_deduction_per").val('');

                }
            });

        });
        //Add Deduction Allowance

        //Delete Deduction Allowance
        function deleteDeduction(empId, dId) {
            var empId = empId;
            var dId = dId;
            var _token = $('meta[name="csrf-token"]').attr('content');

            $.ajax({
                url: "{{ route('delete-deduction') }}",
                type: "POST",
                data: {
                    _token: _token,
                    empId: empId,
                    dId: dId
                },
                success: function(data) {
                    alert('Deduction deleted successfully');
                }
            });
        }
        //Delete Deduction Allowance


        $("#lockProfile").on('click', function() {

            var _token = $('meta[name="csrf-token"]').attr('content');

            $.ajax({
                url: "{{ route('lock-emp-profile') }}",
                type: "POST",
                data: {
                    _token: _token
                },
                success: function(data) {
                    if (data == 'Profile updated successfully') {
                        $(".ribbon-content").html('Your Profile has been Locked');
                    }
                    location.reload(true);
                }
            });

        });
    </script>
@endsection
