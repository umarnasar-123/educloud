@extends('layout.main')
@section('title', 'Remove Registered Courses')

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
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<style>
    :root {
        --primary: #4361ee;
        --primary-light: #4895ef;
        --secondary: #3f37c9;
        --accent: #f72585;
        --dark: #1a1a2e;
        --light: #f8f9fa;
        --success: #00c282;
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

    /* Main Card Styling */
    .main-card-modern {
        background: white;
        border-radius: 16px;
        box-shadow: var(--shadow-lg);
        overflow: hidden;
        margin-bottom: 30px;
        transition: var(--transition);
        border-left: 4px solid var(--primary);
        transform: translateY(0);
    }

    .main-card-modern:hover {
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

    .main-card-modern:hover .card-header-modern::before {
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

    .main-card-modern:hover .card-header-icon {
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

    /* Button Styling */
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

    .btn-danger-modern {
        background: linear-gradient(135deg, var(--danger) 0%, #c53030 100%);
    }

    .btn-danger-modern:hover {
        background: linear-gradient(135deg, #c53030 0%, var(--danger) 100%);
    }

    /* Student Profile Card */
    .profile-card {
        background: white;
        border-radius: 16px;
        box-shadow: var(--shadow-lg);
        overflow: hidden;
        margin-bottom: 30px;
        transition: var(--transition);
        border-left: 4px solid var(--success);
        transform: translateY(0);
    }

    .profile-card:hover {
        box-shadow: var(--shadow-xl);
        transform: translateY(-3px) scale(1.01);
    }

    .profile-header {
        background: linear-gradient(135deg, var(--success) 0%, #00a8cc 100%);
        color: white;
        padding: 25px;
        position: relative;
        overflow: hidden;
    }

    .profile-header::after {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 100%;
        height: 200%;
        background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.1), transparent);
        transform: rotate(45deg);
        animation: shimmer 3s ease-in-out infinite;
    }

    .profile-content {
        display: flex;
        align-items: center;
        gap: 20px;
        position: relative;
        z-index: 2;
    }

    .profile-image-container {
        position: relative;
    }

    .profile-image {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        border: 4px solid rgba(255, 255, 255, 0.3);
        object-fit: cover;
        transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
        filter: grayscale(0.2);
    }

    .profile-image:hover {
        transform: scale(1.1) rotate(5deg);
        border-color: rgba(255, 255, 255, 0.8);
        filter: grayscale(0);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
    }

    .profile-info {
        flex: 1;
    }

    .student-name {
        font-size: 1.8rem;
        font-weight: 600;
        margin: 0 0 8px 0;
        color: white;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        animation: slideInFromLeft 0.8s ease-out;
    }

    .student-details {
        font-size: 1rem;
        opacity: 0.9;
        margin: 0;
        line-height: 1.5;
        animation: slideInFromLeft 0.8s ease-out 0.2s both;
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
        background: linear-gradient(135deg, var(--success) 0%, #00a8cc 100%);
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

    /* Badge Styles */
    .badge-modern {
        padding: 6px 12px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.75rem;
        text-transform: uppercase;
    }

    .badge-offer {
        background: linear-gradient(135deg, var(--warning) 0%, #e67e22 100%);
        color: white;
        box-shadow: 0 2px 8px rgba(248, 150, 30, 0.3);
    }

    /* Checkbox Styles */
    .checkbox-modern {
        width: 18px;
        height: 18px;
        cursor: pointer;
        transition: all 0.3s ease;
        border-radius: 4px;
        accent-color: var(--primary);
    }

    .checkbox-modern:checked {
        transform: scale(1.1);
    }

    /* Modal Styles */
    .modal-modern .modal-content {
        border-radius: 16px;
        border: none;
        box-shadow: var(--shadow-xl);
        overflow: hidden;
    }

    .modal-modern .modal-header {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
        color: white;
        border-bottom: none;
        padding: 20px 25px;
    }

    .modal-modern .modal-title {
        font-weight: 600;
        font-size: 1.2rem;
    }

    .modal-modern .modal-body {
        padding: 25px;
    }

    .modal-modern .modal-footer {
        border-top: 1px solid #e9ecef;
        padding: 20px 25px;
    }

    /* Alert Styles */
    .alert-modern {
        border-radius: 12px;
        border: none;
        padding: 15px 20px;
        margin-bottom: 20px;
        animation: fadeInUp 0.6s ease-out;
    }

    .alert-success-modern {
        background: linear-gradient(135deg, var(--success) 0%, #00a8cc 100%);
        color: white;
        box-shadow: 0 4px 15px rgba(76, 201, 240, 0.3);
    }

    .alert-danger-modern {
        background: linear-gradient(135deg, var(--danger) 0%, #c53030 100%);
        color: white;
        box-shadow: 0 4px 15px rgba(239, 35, 60, 0.3);
    }

    /* No Records Styling */
    .no-records {
        text-align: center;
        padding: 60px 20px;
        background: #f8f9fa;
        border-radius: 12px;
        border: 2px dashed #e9ecef;
        color: var(--gray);
    }

    .no-records i {
        font-size: 64px;
        opacity: 0.5;
        margin-bottom: 15px;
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

    @keyframes slideInFromLeft {
        from {
            opacity: 0;
            transform: translateX(-30px);
        }

        to {
            opacity: 1;
            transform: translateX(0);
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

    @keyframes shimmer {
        0% {
            transform: rotate(45deg) translateX(-100%);
        }

        100% {
            transform: rotate(45deg) translateX(100%);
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

    /* Responsive Design */
    @media (max-width: 768px) {
        .profile-content {
            flex-direction: column;
            text-align: center;
        }

        .header-content {
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
        }

        .student-name {
            font-size: 1.4rem;
        }

        .table-responsive {
            font-size: 0.8rem;
        }
    }

    @media (max-width: 576px) {
        .modern-header {
            padding: 20px;
        }

        .card-body-modern {
            padding: 20px;
        }

        .profile-image {
            width: 100px;
            height: 100px;
        }
    }

    /* Stagger Animations */
    .stagger-animation>* {
        opacity: 0;
        animation: fadeInUp 0.6s ease-out forwards;
    }

    .stagger-animation>*:nth-child(1) {
        animation-delay: 0.1s;
    }

    .stagger-animation>*:nth-child(2) {
        animation-delay: 0.2s;
    }

    .stagger-animation>*:nth-child(3) {
        animation-delay: 0.3s;
    }

    .stagger-animation>*:nth-child(4) {
        animation-delay: 0.4s;
    }
</style>

@section('main')
    <div class="container-fluid py-4">
        <!-- Modern Header Section -->
        <div class="modern-header" data-aos="fade-down">
            <div class="header-content">
                <div class="page-title-section">
                    <h4>Remove Registered Courses</h4>
                    <p class="page-subtitle">Manage and remove student course registrations</p>
                </div>
                <div class="breadcrumb-section">
                    <nav class="modern-breadcrumb">
                        <a href="{{ route('dashboard') }}" class="breadcrumb-item">
                            <i class="material-icons-round">home</i>
                            <span>Home</span>
                        </a>
                        <span class="breadcrumb-separator">/</span>
                        <span class="breadcrumb-item active">Remove Courses</span>
                    </nav>
                </div>
            </div>
        </div>

        <!-- Search Card -->
        <div class="main-card-modern" data-aos="fade-up">
            <div class="card-header-modern">
                <div class="card-header-content">
                    <div class="card-header-icon">
                        <i class="material-icons-round">search</i>
                    </div>
                    <div>
                        <h3 class="card-title-modern">Search Student</h3>
                        <p class="card-subtitle-modern">Find student by ID to manage registered courses</p>
                    </div>
                </div>
            </div>

            <div class="card-body-modern">
                <form action="{{ url('studentcenter/remove/course_list') }}" method="GET">
                    <div class="row stagger-animation">
                        <div class="col-md-8">
                            <div class="form-group-modern">
                                <label for="search_student" class="form-label-modern">
                                    <i class="material-icons-round"
                                        style="font-size: 16px; vertical-align: middle;">person_search</i>
                                    Student ID
                                </label>
                                <input type="text" class="form-control-modern inquiry_id_check keyupupperinput"
                                    id="search_student" name="search_student" placeholder="Enter Student ID"
                                    value="{{ isset($student_id) ? $student_id : '' }}" autocomplete="off"
                                    pattern="^[0-9-( )]+$">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group-modern" style="margin-top: 32px;">
                                <button type="submit" name="submitbtn" value="submitbtn" class="btn-modern">
                                    <i class="material-icons-round">search</i>
                                    Search Student
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Student Profile Card -->
        @if ($data != null)
            <div class="profile-card" data-aos="fade-up" id="t_Body_title">
                <div class="profile-header">
                    <div class="profile-content">
                        <div class="profile-image-container">
                            @php
                                if (isset($student_id)) {
                                    $student_picture = DB::table('students_pictures')
                                        ->where('student_id', $student_id)
                                        ->first();
                                    $student_picture = fetchLowercaseResults($student_picture);
                                }
                            @endphp
                            @if (isset($student_picture))
                                <img src="data:image/png;base64,{{ chunk_split(base64_encode($student_picture->pic)) }}"
                                    class="profile-image" alt="Student Picture">
                            @else
                                <img class="profile-image"
                                    src="http://cms.hamdard.edu.pk:8080/apex/r/erasoft/700/files/static/v40/blankpic.png"
                                    alt="Student picture is missing">
                            @endif
                        </div>
                        <div class="profile-info">
                            <h1 class="student-name">
                                @if (isset($data->student_name))
                                    {{ $data->student_name }}
                                    @if ($data->gender == 'Male')
                                        S/O {{ $data->father_name }}
                                    @elseif($data->gender == 'Female')
                                        D/O {{ $data->father_name }}
                                    @endif
                                @endif
                            </h1>
                            <p class="student-details">
                                @php
                                    if (isset($data->class_code_id)) {
                                        $get_class_code_data = DB::table('main_class_codes')
                                            ->where('class_code_id', $data->class_code_id)
                                            ->first();
                                        $get_class_code_data = fetchLowercaseResults($get_class_code_data);

                                        if (isset($get_class_code_data)) {
                                            $class_code_id = $get_class_code_data->class_code_id;
                                            $class_code = $get_class_code_data->class_code;
                                            $semester_id = $get_class_code_data->semester_id;
                                            $project_id = $get_class_code_data->project_id;
                                        } else {
                                            $class_code = '';
                                            $semester_id = '';
                                            $class_code_id = '';
                                        }
                                        $get_semester = DB::table('semesters')
                                            ->where('semester_id', $semester_id)
                                            ->first();
                                        $get_semester = fetchLowercaseResults($get_semester);

                                        $get_project = DB::table('projects')->where('project_id', $project_id)->first();
                                        $get_project = fetchLowercaseResults($get_project);
                                    }
                                @endphp
                                <strong>{{ isset($class_code) ? $class_code : '' }}
                                    @if (isset($get_semester))
                                        ({{ $get_semester->semester_name }})
                                    @endif

                                    @php
                                        $get_faculty = DB::table('all_student_active_vl')
                                            ->where('student_id', $student_id)
                                            ->first();
                                        $get_faculty = fetchLowercaseResults($get_faculty);

                                        if (isset($get_faculty)) {
                                            $faculty_id = $get_faculty->faculty_id;
                                            $get_faculty_data = DB::table('faculties')
                                                ->where('faculty_id', $faculty_id)
                                                ->first();
                                            $get_faculty_data = fetchLowercaseResults($get_faculty_data);

                                            $faculty_name = $get_faculty_data->faculty;
                                        } else {
                                            $faculty_name = '';
                                        }
                                    @endphp

                                    - {{ isset($class_code_id) ? $class_code_id : '' }} -
                                    {{ isset($get_project->project) ? $get_project->project : '' }}
                                    - {{ $faculty_name }}
                                </strong><br>
                                {{ isset($data->admission_status) ? $data->admission_status : '' }}
                                ({{ isset($data->status) ? $data->status : '' }})
                                Hostel ({{ isset($data->hostel_status) ? $data->hostel_status : '' }}
                                {{ isset($data->hostel_dropped_date) ? date('d-M-Y', strtotime($data->hostel_dropped_date)) : '' }})
                                Transport ({{ isset($data->transport_status) ? $data->transport_status : '' }}
                                {{ isset($data->transport_dropped_date) ? date('d-M-Y', strtotime($data->transport_dropped_date)) : '' }})

                                @php
                                    // Fetch course offering info
                                    $course_offering_info = DB::table('course_offering')
                                        ->where('project_id', $data->project_id)
                                        ->where('program_id', $data->program_id)
                                        ->orderby('offer_id', 'desc')
                                        ->first();
                                    $course_offering_info = fetchLowercaseResults($course_offering_info);

                                    // Check if offer_type exists in freeze_semester_students table
                                    $offer_type_exists = DB::table('freeze_semester_students')
                                        ->where('offer_type', $course_offering_info->offer_type)
                                        ->where('student_id', $data->student_id)
                                        ->exists();
                                    $offer_type_exists = fetchLowercaseResults($offer_type_exists);

                                @endphp
                                @if ($offer_type_exists)
                                    <br><span
                                        style="color: white;font-weight: 600; background: var(--danger); padding: 2px 8px; border-radius: 4px;">
                                        Freeze: ({{ $course_offering_info->offer_type }})
                                    </span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- No Record Error Message -->
        @if (isset($show_all_view))
            @if ($show_all_view == false && $search_message == false)
                <div class="no-records" data-aos="fade-up">
                    <i class="material-icons-round">person_off</i>
                    <h4>Student Not Found</h4>
                    <p>Please check the student ID and try again.</p>
                </div>
            @endif
        @endif

        <!-- Alert Messages -->
        <div class="row">
            <div class="col-12">
                @if (session()->has('success'))
                    <div class="alert-modern alert-success-modern" data-aos="fade-down">
                        <i class="material-icons-round" style="vertical-align: middle; margin-right: 8px;">check_circle</i>
                        {{ session()->get('success') }}
                    </div>
                @endif

                @if (session()->has('errors'))
                    <div class="alert-modern alert-danger-modern" data-aos="fade-down">
                        <i class="material-icons-round" style="vertical-align: middle; margin-right: 8px;">error</i>
                        {{ session()->get('errors') }}
                    </div>
                @endif
            </div>
        </div>

        <!-- Registered Courses Card -->
        @if ($registered_courses != null)
        <div class="main-card-modern" data-aos="fade-up">
            <div class="card-header-modern">
                <div class="card-header-content">
                    <div class="card-header-icon">
                        <i class="material-icons-round">library_books</i>
                    </div>
                    <div>
                        <h3 class="card-title-modern">Registered Courses</h3>
                        <p class="card-subtitle-modern">Manage student course registrations</p>
                    </div>
                </div>
            </div>

            <div class="card-body-modern">
                <div class="table-responsive">
                    <table class="table-modern">
                        <thead>
                            <tr>
                                <th width="50">
                                    <input type="checkbox" id="select_all" class="checkbox-modern" />
                                </th>
                                <th>Offer Type</th>
                                <th>Offer No</th>
                                <th>Section</th>
                                <th>Course Title</th>
                                <th>Cr-Hrs</th>
                                <th>Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (!empty($registered_courses))
                                <?php
                                $all_sum = 0;
                                $all_cr = 0;
                                $sum = 0;
                                $cr = 0;
                                ?>
                                @foreach ($registered_courses as $class_schedules)
                                @php
                                    $offerNo = !empty($class_schedules->offer_no) 
                                        ? $class_schedules->offer_no 
                                        : rand(100000, 999999); // 6-digit random number
                                @endphp

                                    <tr id="tr_{{ $offerNo }}" data-aos="fade-up"
                                        data-aos-delay="{{ $loop->index * 50 }}">
                                        <td>
                                            <input type="checkbox" class="select_row checkbox-modern"
                                                value="{{ $offerNo }}" />
                                        </td>
                                        <td>{{ $class_schedules->offer_type }}</td>
                                        <td>
                                            <span class="badge-modern badge-offer">{{ $offerNo }}</span>
                                        </td>
                                        <td>{{ $class_schedules->section }}</td>
                                        <td>{{ $class_schedules->course }}</td>
                                        <?php
                                        $cr += $class_schedules->credit_hrs;
                                        $all_cr += $class_schedules->credit_hrs;
                                        ?>
                                        <td>{{ $class_schedules->credit_hrs }}</td>
                                        <?php
                                        $sum += $class_schedules->amount;
                                        $all_sum += $class_schedules->amount;
                                        ?>
                                        <td>{{ number_format($class_schedules->amount) }}</td>
                                    </tr>
                                @endforeach

                                <tr
                                    style="background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%); color: white;">
                                    <td colspan="5" style="text-align: right; font-weight: 600;">Total:</td>
                                    <td style="font-weight: 600;">{{ number_format($cr) }}</td>
                                    <td style="font-weight: 600;">{{ number_format($sum) }}</td>
                                </tr>
                            @else
                                <tr>
                                    <td colspan="7" class="no-records">
                                        <i class="material-icons-round">inbox</i>
                                        <h4>No Registered Courses</h4>
                                        <p>No registered course records found.</p>
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>

                <div class="mt-4" data-aos="fade-up">
                    <button type="button" class="btn-modern btn-danger-modern" data-toggle="modal"
                        data-target="#exampleModalCenter">
                        <i class="material-icons-round">delete</i>
                        Delete Selected Courses
                    </button>
                </div>
            </div>
        </div>
        @endif

        <!-- Delete History Card -->
        <div class="main-card-modern" data-aos="fade-up">
            <div class="card-header-modern">
                <div class="card-header-content">
                    <div class="card-header-icon">
                        <i class="material-icons-round">history</i>
                    </div>
                    <div>
                        <h3 class="card-title-modern">Course Delete History</h3>
                        <p class="card-subtitle-modern">Previously removed course registrations</p>
                    </div>
                </div>
            </div>

            <div class="card-body-modern">
                <div class="table-responsive">
                    <table class="table-modern">
                        <thead>
                            <tr>
                                <th>Offer Type</th>
                                <th>Offer No</th>
                                <th>Course Title</th>
                                <th>Credit Hrs</th>
                                <th>Deleted Reason</th>
                                <th>Deleted Date</th>
                                <th>Deleted User</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (!empty($registered_courses_delete_history))
                                @foreach ($registered_courses_delete_history as $item)
                                    <tr data-aos="fade-up" data-aos-delay="{{ $loop->index * 50 }}">
                                        <td>{{ $item->offer_type }}</td>
                                        <td>
                                            <span class="badge-modern badge-offer">{{ $item->offer_no }}</span>
                                        </td>
                                        <td>{{ $item->course_title }}</td>
                                        <td>{{ $item->credit_hrs }}</td>
                                        <td>{{ $item->delete_reason }}</td>
                                        <td>{{ date('d-F-Y H:i:s', strtotime($item->entry_date)) }}</td>
                                        <td>{{ $item->reg_by }}</td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="7" class="no-records">
                                        <i class="material-icons-round">inbox</i>
                                        <h4>No Delete History</h4>
                                        <p>No course deletion records found.</p>
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade modal-modern" id="exampleModalCenter" tabindex="-1" role="dialog"
        aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="material-icons-round" style="vertical-align: middle; margin-right: 8px;">delete</i>
                        Confirm Course Deletion
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group-modern">
                        <label for="delete_reason" class="form-label-modern">
                            <i class="material-icons-round"
                                style="font-size: 16px; vertical-align: middle;">description</i>
                            Delete Reason
                        </label>
                        <input type="text" id="delete_reason" class="form-control-modern"
                            placeholder="Please provide a reason for deletion">
                    </div>
                    <div id="offer_no_title" class="mt-3" style="color: var(--gray); font-size: 0.9rem;"></div>
                    <input type="hidden" id="offer_no" name="offer_no">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-modern" data-dismiss="modal">
                        <i class="material-icons-round">close</i>
                        Cancel
                    </button>
                    <button id="delete_checked" type="button" class="btn-modern btn-danger-modern">
                        <i class="material-icons-round">delete</i>
                        Delete Selected
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            // Initialize AOS
            AOS.init({
                duration: 800,
                easing: 'ease-in-out',
                once: true
            });

            // Select all checkboxes
            $('#select_all').on('change', function() {
                $('.select_row').prop('checked', this.checked);
            });

            // Delete selected rows
            $('#delete_checked').on('click', function() {
                let selected = [];
                $('.select_row:checked').each(function() {
                    selected.push($(this).val());
                });

                if (selected.length === 0) {
                    showToast('Please select at least one course to delete.', 'error');
                    return;
                }

                if ($('#delete_reason').val().trim() === '') {
                    showToast('Please fill in the delete reason before deleting the course(s).', 'error');
                    return;
                }

                // Show loading state
                const btn = $(this);
                const originalText = btn.html();
                btn.prop('disabled', true);
                btn.html('<i class="material-icons-round">hourglass_empty</i> Deleting...');

                $.ajax({
                    url: '/studentcenter/remove/registered_course',
                    type: 'GET',
                    data: {
                        offer_nos: selected,
                        delete_reason: $('#delete_reason').val(),
                        student_id: $('#search_student').val()
                    },
                    success: function(response) {
                        // Remove rows from the table with animation
                        selected.forEach(function(offer_no) {
                            $("#tr_" + offer_no).fadeOut(300, function() {
                                $(this).remove();
                            });
                        });

                        $('#exampleModalCenter').modal('hide');
                        showToast('Selected courses deleted successfully.', 'success');

                        // Reset modal
                        $('#delete_reason').val('');
                    },
                    error: function(xhr) {
                        showToast('An error occurred while deleting the selected courses.',
                            'error');
                    },
                    complete: function() {
                        btn.prop('disabled', false);
                        btn.html(originalText);
                    }
                });
            });

            // Toast notification function
            function showToast(message, type = 'info') {
                if (typeof toastr !== 'undefined') {
                    const config = {
                        closeButton: true,
                        progressBar: true,
                        positionClass: "toast-top-right",
                        timeOut: 5000
                    };

                    switch (type) {
                        case 'success':
                            toastr.success(message, 'Success', config);
                            break;
                        case 'error':
                            toastr.error(message, 'Error', config);
                            break;
                        case 'warning':
                            toastr.warning(message, 'Warning', config);
                            break;
                        default:
                            toastr.info(message, 'Information', config);
                    }
                } else {
                    alert(message);
                }
            }

            // Card hover effects
            $('.main-card-modern').hover(
                function() {
                    $(this).css('transform', 'translateY(-5px)');
                },
                function() {
                    $(this).css('transform', 'translateY(0)');
                }
            );
        });

        // Success alert function
        function showSuccessAlert() {
            const alert = document.getElementById('success-alert');
            if (alert) {
                alert.style.display = 'block';
                alert.style.opacity = '1';

                setTimeout(() => {
                    alert.style.opacity = '0';
                    setTimeout(() => {
                        alert.style.display = 'none';
                    }, 500);
                }, 5000);
            }
        }
    </script>
@endsection

@section('script')
    <!-- Your existing script includes remain the same -->
    <script src="{{ asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('/public/assets/node_modules/popper/popper.min.js') }}"></script>
    <script src="{{ asset('/public/assets/node_modules/bootstrap/dist/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/clockpicker/dist/jquery-clockpicker.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/icheck/icheck.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/icheck/icheck.init.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/moment/moment.js') }}"></script>
    <script
        src="{{ asset('public/assets/node_modules/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js') }}">
    </script>
    <script src="{{ asset('public/assets/node_modules/bootstrap-datepicker/bootstrap-datepicker.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/timepicker/bootstrap-timepicker.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/bootstrap-daterangepicker/daterangepicker.js') }}"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
@endsection
