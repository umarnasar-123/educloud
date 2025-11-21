@extends('layout.main')
@section('title', 'Student Exam')

@section('main')
<!-- Google Fonts & Material Icons -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

<style>
    :root {
        --primary: #4361ee;
        --primary-light: #4895ef;
        --secondary: #3f37c9;
        --accent: #f72585;
        --success: #4cc9f0;
        --warning: #f8961e;
        --danger: #ef233c;
        --gray: #6c757d;
        --light: #f8f9fa;
        --dark: #1a1a2e;
        --shadow-md: 0 4px 6px rgba(0,0,0,0.1), 0 1px 3px rgba(0,0,0,0.08);
        --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
    }
    body {
        font-family: 'Poppins', sans-serif;
        background: #f5f7ff;
        color: var(--dark);
    }
    .exam-header {
        background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        color: white;
        padding: 2rem;
        border-radius: 12px;
        margin-bottom: 2rem;
        box-shadow: var(--shadow-md);
        position: relative;
        overflow: hidden;
        z-index: 1;
    }
    .exam-header h2 {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
        text-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    .exam-header h4 {
        font-weight: 400;
        opacity: 0.9;
        max-width: 800px;
    }
    .modern-tabs {
        display: flex;
        border-bottom: 1px solid rgba(0,0,0,0.1);
        margin-bottom: 2rem;
        position: relative;
        gap: 0.5rem;
        background: #f1f3fa;
        border-radius: 12px;
        padding: 0.5rem 0.5rem 0 0.5rem;
        box-shadow: 0 2px 8px rgba(67,97,238,0.04);
        flex-wrap: wrap;
    }
    .modern-tab-btn {
        background: none;
        border: none;
        outline: none;
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--gray);
        padding: 0.9rem 2.2rem;
        border-radius: 10px 10px 0 0;
        cursor: pointer;
        transition: var(--transition);
        position: relative;
        margin-bottom: -1px;
    }
    .modern-tab-btn.active, .modern-tab-btn:hover {
        background: linear-gradient(90deg, #4361ee 60%, #4cc9f0 100%);
        color: #fff;
        box-shadow: 0 4px 16px rgba(67,97,238,0.10);
        transform: translateY(-2px) scale(1.03);
        z-index: 2;
    }
    .modern-tab-content {
        display: none;
        animation: fadeIn 0.5s;
        background: #fff;
        border-radius: 0 0 12px 12px;
        box-shadow: 0 2px 8px rgba(67,97,238,0.04);
        padding: 2rem 1.5rem;
        margin-bottom: 2rem;
        min-width: 0;
    }
    .modern-tab-content.active {
        display: block;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .exam-card-row {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
        gap: 1.5rem;
    }
    .exam-card {
        background: white;
        border-radius: 14px;
        box-shadow: var(--shadow-md);
        padding: 1.5rem 1.2rem 1.2rem 1.2rem;
        display: flex;
        flex-direction: column;
        margin-bottom: 1.5rem;
        border-left: 4px solid var(--primary);
        transition: var(--transition);
        position: relative;
        min-height: 260px;
    }
    .exam-card:hover {
        transform: translateY(-5px) scale(1.01);
        box-shadow: var(--shadow-md), 0 8px 24px rgba(67,97,238,0.10);
    }
    .exam-card h3 {
        color: var(--primary);
        margin-bottom: 0.7rem;
        font-size: 1.15rem;
        font-weight: 700;
    }
    .exam-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
        margin-bottom: 0.7rem;
        font-size: 0.97rem;
    }
    .meta-item {
        display: flex;
        align-items: center;
        gap: 0.4rem;
        color: var(--gray);
    }
    .meta-item i, .meta-item .material-icons-round {
        color: var(--primary);
        font-size: 1.1rem;
    }
    .badge {
        display: inline-block;
        padding: 0.25rem 0.8rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        background: var(--primary);
        color: #fff;
        margin-right: 0.5rem;
    }
    .badge-success { background: var(--success); }
    .badge-warning { background: var(--warning); }
    .badge-danger { background: var(--danger); }
    .badge-accent { background: var(--accent); }
    .action-buttons {
        display: flex;
        flex-wrap: wrap;
        gap: 0.7rem;
        margin-top: auto;
        padding-top: 1rem;
        border-top: 1px solid rgba(0,0,0,0.05);
        justify-content: flex-start;
    }
    .modern-btn {
        background: linear-gradient(90deg, #4361ee 60%, #4cc9f0 100%);
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 0.6rem 1.2rem;
        font-weight: 600;
        font-size: 1rem;
        cursor: pointer;
        box-shadow: 0 2px 8px rgba(67,97,238,0.08);
        transition: var(--transition);
        margin: 0 0.1rem 0.5rem 0;
        display: flex;
        align-items: center;
        gap: 0.4rem;
        min-width: 120px;
        max-width: 100%;
        flex: 1 1 180px;
        justify-content: center;
        white-space: nowrap;
    }
    .modern-btn:last-child {
        margin-right: 0;
    }
    .modern-btn:hover {
        background: linear-gradient(90deg, #4cc9f0 60%, #4361ee 100%);
        color: #fff;
        transform: translateY(-2px) scale(1.04);
        box-shadow: 0 6px 20px rgba(67,97,238,0.12);
    }
    @media (max-width: 600px) {
        .action-buttons {
            flex-direction: column;
            align-items: stretch;
        }
        .modern-btn {
            width: 100%;
            min-width: 0;
            margin: 0 0 0.5rem 0;
        }
    }
    .modern-alert {
        border-radius: 8px;
        padding: 1rem 1.5rem;
        margin-bottom: 1.5rem;
        font-size: 1.1rem;
        font-weight: 500;
        box-shadow: 0 2px 8px rgba(67,97,238,0.04);
    }
    .modern-alert-success {
        background: linear-gradient(90deg, #e0ffe7 60%, #e9f0ff 100%);
        color: #00c282;
    }
    .modern-alert-danger {
        background: linear-gradient(90deg, #ffe0e0 60%, #f0e9ff 100%);
        color: #ef233c;
    }
    .modern-kyob {
        background: linear-gradient(90deg, #e0ffe7 60%, #e9f0ff 100%);
        border-radius: 12px;
        padding: 1.2rem 1.5rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 2px 8px rgba(67,97,238,0.04);
    }
    .modern-kyob h2 {
        color: #00c282;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }
    /* Responsive */
    @media (max-width: 992px) {
        .modern-tab-content, .exam-header { padding: 1.2rem 0.5rem; }
        .exam-card-row { grid-template-columns: 1fr 1fr; }
    }
    @media (max-width: 768px) {
        .exam-card-row { grid-template-columns: 1fr; }
        .modern-tabs { flex-direction: column; }
        .modern-tab-btn { width: 100%; text-align: left; }
    }
    @media (max-width: 576px) {
        .exam-header { padding: 1rem 0.2rem; }
        .modern-tab-content { padding: 1rem 0.2rem; }
        .exam-card { padding: 1rem 0.5rem; }
    }





     .modern-modal .modal-content {
            border: none;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            overflow: hidden;
            transform: translateY(20px);
            opacity: 0;
            transition: transform 0.4s ease, opacity 0.4s ease;
        }
        
        .modern-modal.show .modal-content {
            transform: translateY(0);
            opacity: 1;
        }
        
        .modern-modal .modal-header {
            /* background: linear-gradient(135deg, var(--success-bg) 0%, #00a37a 100%); */
            background-color: #3f3ccd;
            color: white;
            padding: 1.2rem 1.5rem;
            border-bottom: none;
            position: relative;
        }
        
        .modern-modal .modal-header::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, transparent 0%, rgba(255,255,255,0.5) 50%, transparent 100%);
        }
        
        .modern-modal .modal-title {
            font-weight: 700;
            font-size: 1.4rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .modern-modal .close {
            color: white;
            text-shadow: none;
            opacity: 0.8;
            transition: var(--transition);
            padding: 0;
            margin: 0;
        }
        
        .modern-modal .close:hover {
            opacity: 1;
            transform: rotate(90deg);
        }
        
        .modern-modal .modal-body {
            padding: 1.3rem;
        }
        
        .modern-modal .section-title {
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 1.2rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .modern-modal .stats-card {
            background: #f8fafc;
            border-radius: 10px;
            padding: 1.2rem;
            text-align: center;
            height: 100%;
            transition: var(--transition);
            border: 1px solid rgba(0,0,0,0.05);
            box-shadow: 0 2px 5px rgba(0,0,0,0.03);
        }
        
        .modern-modal .stats-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.07);
        }
        
        .modern-modal .stats-card h6 {
            color: var(--gray);
            font-size: 0.85rem;
            font-weight: 500;
            margin-bottom: 0.5rem;
        }
        
        .modern-modal .stats-card h4 {
            font-weight: 700;
            margin: 0;
        }
        
        .modern-modal .form-label {
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 0.7rem;
        }
        
        .modern-modal .select2-container--default .select2-selection--single {
            height: 46px;
            border: 1px solid #ced4da;
            border-radius: 8px;
            padding: 0.5rem 0.75rem;
            transition: var(--transition);
        }
        
        .modern-modal .select2-container--default .select2-selection--single:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.2rem rgba(67, 97, 238, 0.25);
        }
        
        .modern-modal .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 44px;
        }
        
        .modern-modal .submit-btn {
            /* background: linear-gradient(135deg, var(--success-bg) 0%, #00a37a 100%); */
            background-color: #00a37a;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 0.8rem;
            font-weight: 600;
            width: 100%;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            box-shadow: 0 4px 8px rgba(0, 194, 146, 0.3);
        }
        
        .modern-modal .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(0, 194, 146, 0.4);
        }
        
        .modern-modal .close-btn {
            background: #f8f9fa;
            color: var(--gray);
            border: 1px solid #e9ecef;
            border-radius: 8px;
            padding: 0.6rem 1.5rem;
            font-weight: 500;
            transition: var(--transition);
        }
        
        .modern-modal .close-btn:hover {
            background: #e9ecef;
            color: var(--dark);
        }
        
        .modern-modal .modal-footer {
            border-top: 1px solid rgba(0,0,0,0.08);
            padding: 1rem 1.8rem 1.8rem;
        }
        
        /* Animation for stats cards */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(15px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .modern-modal .stats-card {
            animation: fadeInUp 0.5s ease forwards;
        }
        
        .modern-modal .stats-card:nth-child(1) { animation-delay: 0.1s; }
        .modern-modal .stats-card:nth-child(2) { animation-delay: 0.2s; }
        .modern-modal .stats-card:nth-child(3) { animation-delay: 0.3s; }
        .modern-modal .stats-card:nth-child(4) { animation-delay: 0.4s; }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .modern-modal .modal-dialog {
                margin: 1rem;
            }
            
            .modern-modal .modal-body {
                padding: 1.2rem;
            }
            
            .modern-modal .stats-card {
                margin-bottom: 1rem;
            }
        }
</style>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        AOS.init({ duration: 800, easing: 'ease-in-out', once: true });
    });
    // Tab functionality
    function openTab(evt, tabName) {
        // Hide all tab content
        const tabContents = document.getElementsByClassName("modern-tab-content");
        for (let i = 0; i < tabContents.length; i++) {
            tabContents[i].classList.remove("active");
        }
        // Remove active class from all tab buttons
        const tabButtons = document.getElementsByClassName("modern-tab-btn");
        for (let i = 0; i < tabButtons.length; i++) {
            tabButtons[i].classList.remove("active");
        }
        // Show the current tab and add active class to the button
        document.getElementById(tabName).classList.add("active");
        evt.currentTarget.classList.add("active");
    }
</script>

<div class="container-fluid py-4">
    <div class="exam-header animate__animated animate__fadeInDown">
        <h2><span class="material-icons-round" style="vertical-align:middle; font-size:2.2rem;">assignment</span> Student Exam Management</h2>
        <h4>Record, manage, and print student exam results. Each course is shown as a card below. Click actions to add exams, print, or update result status.</h4>
    </div>
    <div class="row">
        <div class="col-md-8">
            <div class="modern-alert animate__animated animate__fadeInLeft" style="background:linear-gradient(90deg,#f8fafc 60%,#e9f0ff 100%);color:#800000;">
                Please click on the <span style="font-weight: 700; color: var(--primary)">Add</span> exam option to record examination. You cannot record exam if <span style="font-weight: 700; color: var(--primary)">Marks Set</span> not equal to <span style="font-weight: 700; color: var(--primary)">Total Marks</span>.<br>
                After completing all exams of the selected course you need to change Result Status to Completed one by clicking on Pending Status.<br>
                <span style="color: var(--danger)">Result Status once completed cannot be editable in future. Examination Department only accepts completed Result Sheet.</span>
            </div>
        </div>
        <div class="col-md-4">
            <div class="modern-kyob animate__animated animate__fadeInRight">
                @if (!empty($kube_pass))
                    <h2>KYOB CREDENTIALS</h2>
                    <div style="font-weight: 600;">
                        USERNAME : {{ isset($kube_pass[0]->emp_id) ? $kube_pass[0]->emp_id : 'N/A' }}<br>
                        PASSWORD : {{ isset($kube_pass[0]->password) ? $kube_pass[0]->password : 'N/A' }}<br>
                        FIRSTNAME : {{ isset($kube_pass[0]->firstname) ? $kube_pass[0]->firstname : 'N/A' }}<br>
                        LASTNAME : {{ isset($kube_pass[0]->lastname) ? $kube_pass[0]->lastname : 'N/A' }}<br>
                        EMAIL : {{ isset($kube_pass[0]->email) ? $kube_pass[0]->email : 'N/A' }}<br>
                        LINK : <a href="https://kyob.hamdard.edu.pk/login/index.php" target="_blank" style="color: var(--primary); text-decoration: underline;">KYOB LOGIN CLICK HERE</a>
                    </div>
                @else
                    <h2>KYOB CREDENTIALS</h2>
                    <div style="font-weight: 600; color: var(--danger);">Kindly contact examination department.</div>
                @endif
            </div>
        </div>
    </div>
    <div class="row mt-3">
        <div class="col-12">
            @if (session()->has('success'))
                <div class="modern-alert modern-alert-success animate__animated animate__fadeInDown">{{ session()->get('success') }}</div>
            @endif
            @if (session()->has('errors'))
                <div class="modern-alert modern-alert-danger animate__animated animate__fadeInDown">{{ session()->get('errors') }}</div>
            @endif
        </div>
    </div>
    <div class="modern-tabs animate__animated animate__fadeInUp">
        <button class="modern-tab-btn active" onclick="openTab(event, 'free_ledger_tab')">Current Schedule</button>
        <button class="modern-tab-btn" onclick="openTab(event, 'hostel_ledger_tab')">Previous Schedule</button>
        <button class="modern-tab-btn" onclick="openTab(event, 'qr_code')">QR Code</button>
    </div>
    <div id="free_ledger_tab" class="modern-tab-content active" data-aos="fade-up">
        <div class="exam-card-row">
            @if (count($current))
                @foreach ($current as $key => $val)
                <div class="exam-card animate__animated animate__fadeInUp" data-aos="fade-up" data-aos-delay="{{ $key * 50 }}">
                    <h3>{{ $val->course_title }} <span class="badge">{{ $val->offer_no }}</span></h3>
                    <div class="exam-meta">
                        <div class="meta-item"><i class="material-icons-round">category</i> {{ $val->offer_type }}</div>
                        <div class="meta-item"><i class="material-icons-round">school</i> {{ $val->program }}</div>
                        <div class="meta-item"><i class="material-icons-round">hourglass_empty</i> {{ $val->crhrs }} CrHrs</div>
                        <div class="meta-item"><i class="material-icons-round">code</i> {{ $val->course_id }}</div>
                        <div class="meta-item"><i class="material-icons-round">star</i> Total: {{ $val->total_marks }}</div>
                        <div class="meta-item"><i class="material-icons-round">check_circle</i> Set: {{ $val->marks_set }}</div>
                        <div class="meta-item"><i class="material-icons-round">comment</i> {{ $val->remarks ?? '-' }}</div>
                    </div>
                    <div class="exam-meta">
                        <div class="meta-item">
                            <span class="badge {{ $val->result_status == 'Pending' ? 'badge-warning' : 'badge-success' }}">{{ $val->result_status }}</span>
                        </div>
                        <div class="meta-item">
                            <span class="badge badge-accent">CQI: <a href="{{ url('/cqi/form/' . $val->course_id . '/' . $val->offer_no) }}" style="color:#fff;">{{ $val->cqi }}</a></span>
                        </div>
                    </div>
                    <div class="action-buttons">
                        @if ($val->result_status == 'Pending')
                            <form method="post" action="{{ route('assesment_types') }}" style="display:inline;">
                                @csrf
                                <input type="hidden" name="offer_no" value="{{ $val->offer_no }}">
                                <input type="hidden" name="course_id" value="{{ $val->course_id }}">
                                <button type="submit" class="modern-btn"><i class="material-icons-round">edit</i> Set Marks</button>
                            </form>
                        @else
                            <button class="modern-btn" style="background: #e9f0ff; color: var(--primary);"><i class="material-icons-round">done</i> {{ $val->marks_set }}</button>
                        @endif
                        @if (isset($val->add_exam) && $val->result_status == 'Pending')
                            <a href="{{ url('/add/student/exam/' . $val->offer_no) }}" target="_blank" class="modern-btn" style="background: var(--success); color: #fff;"><i class="material-icons-round">add</i> {{ $val->add_exam }}</a>
                        @endif
                        <button class="modern-btn print" data-offer="{{ $val->offer_no }}" data-course="{{ $val->course_id }}" data-offer-type="{{ $val->offer_type }}"><i class="material-icons-round">print</i> Print</button>
                        <a href="#" class="modern-btn result_status" data-offer="{{ $val->offer_no }}" data-course="{{ $val->course_id }}" data-offer-id="{{ $val->offer_id }}" result_status="{{ $val->result_status }}" marks_set="{{ $val->marks_set }}" marks_entered="{{ $val->marks_entered }}" title="{{ $val->result_status }}"><i class="material-icons-round">update</i> Status</a>
                    </div>
                </div>
                @endforeach
            @else
                <div class="modern-alert modern-alert-danger" style="width:100%;text-align:center;">No Data Found</div>
            @endif
        </div>
    </div>
    <div id="hostel_ledger_tab" class="modern-tab-content" data-aos="fade-up">
        <div class="row mb-3">
            <div class="col-md-6">
                @csrf
                <label for="offer_type" style="font-weight:600;">Offer Type</label>
                <div class="row">
                    <div class="form-group mb-0 col-md-8">
                        <select class="form-control" id="offer_type" name="offer_type" style="border-radius:8px;">
                            <option value="">--- Choose Offer Type---</option>
                            @foreach ($offer as $key => $resultt)
                                <option value="{{ $resultt->type1 }}">{{ $resultt->type1 }}</option>
                            @endforeach
                        </select>
                        <div id="searchError" class="modern-alert modern-alert-danger" style="display:none;"></div>
                    </div>
                    <div class="col-md-2 d-flex align-items-center">
                        <button type="button" class="modern-btn all_offering_btn">Submit</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="exam-card-row" id="previous-schedule-cards">
            <!-- Cards will be injected here by AJAX or server-side, similar to above -->
        </div>
        <div class="table-responsive animate__animated animate__fadeIn">
            <table id="example23" class="modern-table"></table>
        </div>
    </div>
    <div id="qr_code" class="modern-tab-content" data-aos="fade-up">
        <div class="modern-header" style="margin-bottom: 0.5rem;">
            <span class="material-icons-round" style="color: var(--accent);">qr_code_scanner</span>
            <h2 style="font-size: 1.3rem; color: var(--accent);">QR Code</h2>
        </div>
        <div style="display:flex; justify-content:center; align-items:center; min-height:200px;">
            <video id="preview" style="border-radius:12px; box-shadow:0 2px 8px rgba(67,97,238,0.08);"></video>
        </div>
    </div>
</div>

<!-- All modals and scripts remain unchanged below -->

    <!--Offer No Modal -->
    <div class="modal fade" id="offer_no_modal" tabindex="-1" role="dialog" aria-labelledby="offer_no_modalTitle"
        aria-hidden="true" style="margin-left: 390px;">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="offer_no_modalTitle">Refresh Same Course ID Exams Set</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div style="text-align:justify;color:maroon">
                        Note!<br>
                        If you have already entered exams activities for one of your course. So you can duplicate/copy
                        it to another course.<br>
                        For OBE course, the course Id must matched to duplicate/copy.<br><br><br>
                    </div>
                    <form action="{{ route('copy-exam-set') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <label for="">From Offer No</label>
                                <input type="text" class="form-control" name="from_offer_no" required>
                                <input type="hidden" id="dup_offer_no">
                                <input type="hidden" id="dup_course_id">
                            </div>
                            <div class="col-md-6" style="margin-top: 32px;">
                                <button type="submit" class="btn btn-clr">Copy My Exams Set</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!--Extra Transport Fee Package Modal -->
    <div class="modal fade" id="extrahostelfeepkgModal" tabindex="-1" role="dialog"
        aria-labelledby="extrahostelfeepkgModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="extrahostelfeepkgModalLabel">Student Extra Transport Fee Package</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">

                    <table class="t-Report-report tablestudentextrahostelfee"
                        aria-label="Student Extra Transport Fee Package">
                        <thead>
                            <tr>
                                <th abbr="Select Row" style="background:#000000;color:#FFFFFF;" class="t-Report-colHead"
                                    align="center" id="CHECK$01">
                                    <input type="checkbox" id="selectAll" name="selectAll" value="1">
                                </th>
                                <th style="background:#000000;color:#FFFFFF;" class="t-Report-colHead" align="left">
                                    Trans
                                    Date
                                </th>
                                <th style="background:#000000;color:#FFFFFF;" class="t-Report-colHead" align="left">
                                    Semester
                                </th>
                                <th style="background:#000000;color:#FFFFFF;" class="t-Report-colHead" align="left">
                                    Detail
                                    Account
                                </th>
                                <th style="background:#000000;color:#FFFFFF;" class="t-Report-colHead" align="left">
                                    Narration
                                </th>
                                <th style="background:#000000;color:#FFFFFF;" class="t-Report-colHead" align="left">
                                    Entry
                                    User
                                </th>
                                <th style="background:#000000;color:#FFFFFF;" class="t-Report-colHead" align="left">Dr
                                </th>
                                <th style="background:#000000;color:#FFFFFF;" class="t-Report-colHead" align="left">Cr
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>

                    <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%"
                        style="margin-top: 12px;">
                        <tbody>
                            <tr>
                                <td align="left">
                                    <button
                                        class="t-Button t-Button--icon t-Button--iconLeft t-Button--noUI t-Button--hot closebtn"
                                        type="button" id="B86153036916416235" data-dismiss="modal">
                                        <span class="t-Icon t-Icon--left fa fa-undo" aria-hidden="true"
                                            style="margin-right: 0.4rem;"></span>
                                        <span class="t-Button-label">Exit</span>
                                    </button>
                                </td>
                                <td align="right">
                                    <button
                                        class="t-Button t-Button--icon t-Button--iconLeft t-Button--noUI t-Button--danger t-Button--hot delete-row"
                                        type="button" id="B86151397895416232">
                                        <span class="t-Button-label"><span
                                                style="font-size: 11px;font-weight: bolder;">&#9587;</span>&nbsp;
                                            Delete</span>
                                    </button>
                                    <button class="t-Button t-Button--icon t-Button--iconLeft t-Button--noUI t-Button--hot"
                                        type="button" id="B86151813786416233"><span
                                            class="t-Icon t-Icon--left fa fa-save" aria-hidden="true"></span>
                                        <span class="t-Button-label">Apply Changes</span>
                                    </button>
                                    <button
                                        class="t-Button t-Button--icon t-Button--iconLeft t-Button--noUI t-Button--hot add-row"
                                        type="button" id="B86152265137416234">
                                        <span class="t-Icon t-Icon--left fa fa-plus-square" aria-hidden="true"></span>
                                        <span class="t-Button-label">Add Row</span>
                                    </button>

                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                {{-- <div class="modal-footer">
                        <button type="button" class="addrowbtn delete-row">Delete Checked Row</button>
                        <button type="button" class="addrowbtn add-row">Add Row</button>
                        <div style="margin-left: 890px;">
                        <button type="button" class="closebtn" data-dismiss="modal">Close</button>
                        <button type="button" class="applychangesbtn">Apply changes</button>
                    </div>
                </div> --}}
            </div>
        </div>
    </div>

    <!--Edit Package Modal -->
    <div class="modal fade" id="editpkgModal" tabindex="-1" role="dialog" aria-labelledby="editpkgModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editpkgModalLabel">Student Transport Package</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="t-Region-body">
                        <input type="hidden" id="P8671_V_STUDENT_ID" name="P8671_V_STUDENT_ID" value="3080-2022"><input
                            type="hidden" data-for="P8671_V_STUDENT_ID"
                            value="Ep5C9VslyRtO6GhU6afnnXNZtYnDDKoBKM7qu5IiP4Q0C7Fqgevl5clyiig-7Py0F2GyUw8Cr9zjyfhHVTmOGg">
                        <div class="container">
                            <div class="row">
                                <div class="col col-12 apex-col-auto">
                                    <div class="t-Form-fieldContainer rel-col t-Form-fieldContainer--stretchInputs apex-item-wrapper apex-item-wrapper--select-list "
                                        id="P8671_SEMESTER_ID_CONTAINER">
                                        <div class="t-Form-labelContainer col col-2">

                                        </div>
                                        <div class="t-Form-inputContainer col col-10">
                                            <div class="t-Form-itemWrapper">
                                                Semester/Class
                                                <select id="P8671_SEMESTER_ID" name="P8671_SEMESTER_ID"
                                                    class="selectlist apex-item-select" size="1">
                                                    <option value="" selected="selected">&nbsp;Select</option>
                                                    <option value="1">&nbsp;I</option>
                                                    <option value="2">&nbsp;II</option>
                                                    <option value="3">&nbsp;III</option>
                                                    <option value="4">&nbsp;IV</option>
                                                    <option value="5">&nbsp;V</option>
                                                    <option value="6">&nbsp;VI</option>
                                                    <option value="7">&nbsp;VII</option>
                                                    <option value="8">&nbsp;VIII</option>
                                                </select>

                                            </div>
                                            <span id="P8671_SEMESTER_ID_error_placeholder" class="a-Form-error"
                                                data-template-id="1577972988889392221_ET"></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="t-Report t-Report--stretch t-Report--staticRowColors t-Report--rowHighlight"
                            id="report_R162960042107363486" data-region-id="R162960042107363486"
                            style="margin-top: 9px;">
                            <div class="t-Report-wrap">
                                {{--                                <table class="t-Report-pagination" role="presentation"><tbody><tr><td></td></tr></tbody></table> --}}
                                <div class="t-Report-tableWrap">
                                    <table class="t-Report-report tablefeepkg" aria-label="Student Hostel Fee Package"
                                        style="width: 100%;">
                                        <thead>
                                            <tr>
                                                <th abbr="Select Row" style="background:#000000;color:#FFFFFF;"
                                                    class="t-Report-colHead" align="center" id="CHECK$01">
                                                    <input type="checkbox" id="selectAllfeepkg" name="selectAllfeepkg"
                                                        value="1" autocomplete="off">
                                                </th>
                                                <th style="background:#000000;color:#FFFFFF;" class="t-Report-colHead"
                                                    align="left" id="MONTH">Month
                                                </th>
                                                <th style="background:#000000;color:#FFFFFF;" class="t-Report-colHead"
                                                    align="left" id="FOR_MONTH">For Month
                                                </th>
                                                <th style="background:#000000;color:#FFFFFF;" class="t-Report-colHead"
                                                    align="left" id="TRANSACTION_ID">Trans ID
                                                </th>
                                                <th style="background:#000000;color:#FFFFFF;" class="t-Report-colHead"
                                                    align="left" id="SEMESTER_ID">Semester
                                                </th>
                                                <th style="background:#000000;color:#FFFFFF;" class="t-Report-colHead"
                                                    align="center" id="INSTALLMENT_NO">Sno
                                                </th>
                                                <th style="background:#000000;color:#FFFFFF;" class="t-Report-colHead"
                                                    align="left" id="DETAIL_ACCOUNT_ID">Detail Account
                                                </th>
                                                <th style="background:#000000;color:#FFFFFF;" class="t-Report-colHead"
                                                    align="right" id="AMOUNT">Amount
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                            <tr>
                                                <td class="t-Report-cell" align="center" headers="CHECK$01">
                                                    <input type="checkbox" name="record2" value="1"
                                                        class="u-TF-item u-TF-item--checkbox row-selector" id="f01_0001"
                                                        autocomplete="off" style="margin-left: -24px;">
                                                </td>
                                                <td class="t-Report-cell" headers="MONTH">
                                                    <input type="date" name="" id=""
                                                        style="width: 219px;">
                                                </td>
                                                <td class="t-Report-cell" headers="FOR_MONTH">
                                                    <input type="date" name="" id=""
                                                        style="width: 219px;">
                                                </td>
                                                <td class="t-Report-cell" headers="TRANSACTION_ID">&nbsp;</td>
                                                <td class="t-Report-cell" headers="SEMESTER_ID">
                                                    <select name="f04" class="u-TF-item u-TF-item--select "
                                                        id="f04_0001" autocomplete="off">
                                                        <option value="1" selected="selected">I</option>
                                                        <option value="2">II</option>
                                                        <option value="3">III</option>
                                                        <option value="4">IV</option>
                                                        <option value="5">V</option>
                                                        <option value="6">VI</option>
                                                        <option value="7">VII</option>
                                                        <option value="8">VIII</option>
                                                        <option value="50">Electives</option>
                                                    </select>
                                                </td>
                                                <td class="t-Report-cell" align="center" headers="INSTALLMENT_NO">
                                                    <input type="text" name="f05" size="2" maxlength="2000"
                                                        value="1" class="u-TF-item u-TF-item--text "
                                                        style="text-align:center;" id="f05_0001" autocomplete="off">
                                                </td>
                                                <td class="t-Report-cell" headers="DETAIL_ACCOUNT_ID">
                                                    <select name="f06" class="u-TF-item u-TF-item--select "
                                                        id="f06_0001" autocomplete="off">
                                                        <option value="" selected="selected">Select</option>
                                                        <option value="397">ELECTRICAL APPLIANCE FEE INCOME</option>
                                                        <option value="677">FEE RECEIVABLE - TRANSPORT</option>
                                                        <option value="574">HOSTEL DEPOSIT</option>
                                                        <option value="22">HOSTEL INCOME</option>
                                                        <option value="16">INSTALMENT PROCESSING FEE INCOME</option>
                                                        <option value="321">W.H.TAX EDUCATIONAL -236I</option>
                                                    </select>
                                                </td>
                                                <td class="t-Report-cell" align="right" headers="AMOUNT">
                                                    <input type="text" name="f07" size="8" maxlength="2000"
                                                        value="" class="u-TF-item u-TF-item--text "
                                                        style="text-align:right;" id="f07_0001"
                                                        autocomplete="off"><input type="hidden" id="fcs_0001"
                                                        name="fcs"
                                                        value="7A44B58B80A34FAA1E7EA4D5CC2C0853E52CB71DE7F444D84739DA545BBDEA4CD79F4BF3A7424AB4D86D23145EE02DB6EE7C6C1A76AEEB5D036B10E35E92A52C"
                                                        autocomplete="off"><input type="hidden" id="frowid_0001"
                                                        name="frowid" value="AAATBUAAHAAHafLABe"
                                                        autocomplete="off"><input type="hidden" id="fcud_0001"
                                                        name="fcud" value="U" autocomplete="off">
                                                </td>
                                            </tr>

                                            <tr>
                                                <td class="t-Report-cell" align="center" headers="CHECK$01"><b>Total</b>
                                                </td>
                                                <td class="t-Report-cell" headers="MONTH"><b>&nbsp;</b></td>
                                                <td class="t-Report-cell" headers="FOR_MONTH"><b>&nbsp;</b></td>
                                                <td class="t-Report-cell" headers="TRANSACTION_ID"><b>&nbsp;</b></td>
                                                <td class="t-Report-cell" headers="SEMESTER_ID"><b>&nbsp;</b></td>
                                                <td class="t-Report-cell" align="center" headers="INSTALLMENT_NO">
                                                    <b>&nbsp;</b>
                                                </td>
                                                <td class="t-Report-cell" headers="DETAIL_ACCOUNT_ID"><b>&nbsp;</b></td>
                                                <td class="t-Report-cell" align="right" headers="AMOUNT"><b></b></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%"
                            style="margin-top: 9px;">
                            <tbody>
                                <tr>
                                    <td align="left">
                                        <button
                                            class="t-Button t-Button--icon t-Button--iconLeft t-Button--noUI t-Button--hot closebtn"
                                            type="button" id="B86153036916416235" data-dismiss="modal">
                                            <span class="t-Icon t-Icon--left fa fa-undo" aria-hidden="true"
                                                style="margin-right: 0.4rem;"></span>
                                            <span class="t-Button-label">Exit</span>
                                        </button>
                                    </td>
                                    <td align="right">
                                        <button
                                            class="t-Button t-Button--icon t-Button--iconLeft t-Button--noUI t-Button--danger t-Button--hot delete-rowfeepkg"
                                            type="button" id="B86151397895416232">
                                            <span class="t-Button-label"><span
                                                    style="font-size: 11px;font-weight: bolder;">&#9587;</span>&nbsp;
                                                Delete</span>
                                        </button>
                                        <button
                                            class="t-Button t-Button--icon t-Button--iconLeft t-Button--noUI t-Button--hot"
                                            type="button" id="B86151813786416233"><span
                                                class="t-Icon t-Icon--left fa fa-save" aria-hidden="true"></span>
                                            <span class="t-Button-label">Apply Changes</span>
                                        </button>
                                        <button
                                            class="t-Button t-Button--icon t-Button--iconLeft t-Button--noUI t-Button--hot add-rowfeepkg"
                                            type="button" id="B86152265137416234">
                                            <span class="t-Icon t-Icon--left fa fa-plus-square" aria-hidden="true"></span>
                                            <span class="t-Button-label">Add Row</span>
                                        </button>
                                        {{-- <button class="t-Button t-Button--icon t-Button--iconLeft t-Button--noUI t-Button--hot" type="button" id="B86152611187416234">
                                        <span class="t-Icon t-Icon--left fa fa-plus-square" aria-hidden="true"></span>
                                        <span class="t-Button-label">Refresh From Batch</span>
                                    </button> --}}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="print-sheets" tabindex="-1" role="dialog" aria-labelledby="offer_no_modalTitle"
        aria-hidden="true" style="margin-left: 390px;">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title" style="font-weight: 700;">Printing Result Sheet</h3>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <ul style="list-style: none;font-weight: 700;font-size: 18px;">
                        <li><a id="nonObeSheet" target="_blank">1- Print Non OBE Sheet</a></li>
                        {{--                        <li><a id="nonObeSheetSummary" href="#" target="_blank">2- Print Non OBE Sheet Summary</a></li> --}}
                        <li><a id="ObeSheetA4" href="#" target="_blank">2- Print OBE Sheet A4 Size</a></li>
                        {{--                        <li><a id="ObeSheetLegal" href="#" target="_blank">4- Print OBE Sheet Legal Size</a></li> --}}
                        <li><a id="CqiForm" target="_blank">3- Print CQI Form</a></li>
                        <li><a id="CourseProfile" target="_blank">4- Print Course Profile</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade modern-modal" id="result_modal" tabindex="-1" aria-labelledby="resultModalLabel" aria-hidden="true">
           <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="resultModalLabel">
                        <i class="fas fa-tasks"></i>Completing Result Status
                    </h4>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <h5 class="section-title">
                        <i class="fas fa-pencil-alt"></i>Changing Pending Status
                    </h5>

                    <form action="{{ route('online-current-exam-result') }}" method="post">
                        @csrf

                        <div class="row g-3">
                            <div class="col-md-3">
                                <div class="stats-card">
                                    <h6>Marks Set</h6>
                                    <h4 class="text-primary" id="modal_marks_set">3</h4>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="stats-card">
                                    <h6>Marks Entered</h6>
                                    <h4 class="text-success" id="modal_mark_entered">85%</h4>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="stats-card">
                                    <h6>Result Status</h6>
                                    <h4 class="text-warning" id="modal_result_status">Pending</h4>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="stats-card">
                                    <h6>Offer No</h6>
                                    <h4 class="text-danger" id="model_offer_no">CS-101</h4>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-md-9">
                                <label for="emp" class="form-label">Submit Result To</label>
                                <select id="emp" name="hod" class="form-control custom-select select2 new-select2" required style="width: 100% !important;">
                                    <option value="">Choose Employee</option>
                                    <option value="001">John Smith - (001)</option>
                                    <option value="002">Sarah Johnson - (002)</option>
                                    <option value="003">Michael Brown - (003)</option>
                                    <option value="004">Emily Davis - (004)</option>
                                </select>
                            </div>

                            <div class="col-md-3 d-flex align-items-end">
                                <input type="hidden" name="model_course_id" id="model_course_id">
                                <input type="hidden" name="model_offer_id" id="model_offer_id">
                                <input type="hidden" name="model_offer_no_id" id="model_offer_no_id">
                                <button type="submit" class="submit-btn">
                                    <i class="fas fa-check-circle"></i> Submit Now
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="modal-footer">
                    <button type="button" class="close-btn" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Close
                    </button>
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

    <script src="{{ asset('public/assets/node_modules/inputmask/dist/min/jquery.inputmask.bundle.min.js') }}"></script>

    <script>
        $(document).ready(function() {
            // Jab modal open ho, tab Select2 ko initialize karo
            $('#result_modal').on('shown.bs.modal', function() {
                $('.new-select2').select2({
                    dropdownParent: $('#result_modal')
                });
            });
        });

        var form = $(".validation-wizard").show();

        $(".validation-wizard").steps({
            headerTag: "h6",
            bodyTag: "section",
            transitionEffect: "fade",
            titleTemplate: '<span class="step">#index#</span> #title#',
            labels: {
                finish: "Submit"
            },
            onStepChanging: function(event, currentIndex, newIndex) {
                return currentIndex > newIndex || !(3 === newIndex && Number($("#age-2").val()) < 18) && (
                    currentIndex < newIndex && (form.find(".body:eq(" + newIndex + ") label.error")
                        .remove(), form.find(".body:eq(" + newIndex + ") .error").removeClass("error")),
                    form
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
        })

        $("#searchBtn").click(function() {
            var searchInput = $("#search").val();

            if (searchInput.length > 2) {
                $("#searchEmpForm").submit();
            } else {
                $("#searchError").html('Type minimum 3 characters.');
            }
        });
    </script>

    <script>
        $('#free_ledger_tab').show();

        function openCity(evt, cityName) {
            var i, tabcontent, tablinks;
            tabcontent = document.getElementsByClassName("tabcontent");
            for (i = 0; i < tabcontent.length; i++) {
                tabcontent[i].style.display = "none";
            }
            tablinks = document.getElementsByClassName("tablinks");
            for (i = 0; i < tablinks.length; i++) {
                tablinks[i].className = tablinks[i].className.replace(" active2", "");
                tablinks[i].className = tablinks[i].className.replace(" active", "");
            }
            document.getElementById(cityName).style.display = "block";
            evt.currentTarget.className += " active";
        }
    </script>
    <script>
        // MAterial Date picker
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

        $(document).ready(function() {
            $('#example23').DataTable({
                responsive: true,
                dom: 'Bfrtip',
                paging: false,
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });

            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass(
                'btn btn-primary mr-1');
        });
    </script>

    <script>
        $(document).ready(function() {
            $('.offer_no_modal_open').click(function(e) {
                e.preventDefault();
                offer_no = $(this).attr('data-Offer_no');
                course_id = $(this).attr('data-course_id');
                $('#dup_offer_no').val(offer_no);
                $('#dup_course_id').val(course_id);
                $('#offer_no_modal').modal('show');
            });

            $('#emp').select2({
                width: '100%',
                templateResult: formatEmployee,
                templateSelection: formatSelectedEmployee
            });

            function formatEmployee(employee) {
                if (!employee.id) return employee.text;

                var designation = $(employee.element).data('designation') || 'N/A';
                var department = $(employee.element).data('department') || 'N/A';

                var departmentText = department !== 'N/A' ? ' - ' + department : '';

                var displayHtml = `
        <div class="employee-item">
            <strong>${employee.text}</strong><br>
            <small>${designation}${departmentText}</small>
        </div>
    `;

                return $(displayHtml);
            }

            function formatSelectedEmployee(employee) {
                if (!employee.id) return employee.text;
                return `${employee.text}`;
            }
        });

        $('.print').on('click', function() {

            var offer_no_print = $(this).attr('data-Offer');
            var course_id_print = $(this).attr('data-course');
            var offer_type_print = $(this).attr('data-offer-type');

            var nonObeSheet = '/print/non/obe/sheet/' + offer_no_print + '/' + course_id_print + '/' +
                offer_type_print;
            var CourseProfile = '/print/course/profile/' + offer_no_print + '/' + course_id_print + '/' +
                offer_type_print;
            var CqiForm = '/print/CQI/form/' + offer_no_print + '/' + course_id_print + '/' + offer_type_print;
            var ObeSheetA4 = '/print/obe/sheet/A4size/' + offer_no_print + '/' + course_id_print + '/' +
                offer_type_print;

            $("#nonObeSheet").attr('href', nonObeSheet);
            $("#CourseProfile").attr('href', CourseProfile);
            $("#CqiForm").attr('href', CqiForm);
            $("#ObeSheetA4").attr('href', ObeSheetA4);

            /*$("#nonObeSheet").attr({'data-Offer-no': offer_no_print, 'data-course-id': course_id_print, 'data-offer-type': offer_type_print});
            $("#nonObeSheetSummary").attr({'data-Offer-no': offer_no_print, 'data-course-id': course_id_print, 'data-offer-type': offer_type_print});
            $("#ObeSheetA4").attr({'data-Offer-no': offer_no_print, 'data-course-id': course_id_print, 'data-offer-type': offer_type_print});
            $("#ObeSheetLegal").attr({'data-Offer-no': offer_no_print, 'data-course-id': course_id_print, 'data-offer-type': offer_type_print});
            $("#CqiForm").attr({'data-Offer-no': offer_no_print, 'data-course-id': course_id_print, 'data-offer-type': offer_type_print});
            $("#CourseProfile").attr({'data-Offer-no': offer_no_print, 'data-course-id': course_id_print, 'data-offer-type': offer_type_print});*/

            $('#print-sheets').modal('show');
        });

        /*$('.printPrevious').on('click', function () {

            var offer_no_print = $(this).attr('data-Offer');
            var course_id_print = $(this).attr('data-course');
            var offer_type_print = $(this).attr('data-offer-type');

            var nonObeSheet = '/printPrevious/non/obe/sheet/' + offer_no_print + '/' + course_id_print + '/' + offer_type_print;
            var CourseProfile = '/printPrevious/course/profile/' + offer_no_print + '/' + course_id_print + '/' + offer_type_print;
            var CqiForm = '/printPrevious/CQI/form/' + offer_no_print + '/' + course_id_print + '/' + offer_type_print;
            var ObeSheetA4 = '/printPrevious/obe/sheet/A4size/' + offer_no_print + '/' + course_id_print + '/' + offer_type_print;

            $("#nonObeSheet").attr('href', nonObeSheet);
            $("#CourseProfile").attr('href', CourseProfile);
            $("#CqiForm").attr('href', CqiForm);
            $("#ObeSheetA4").attr('href', ObeSheetA4);

            $('#print-sheets').modal('show');
        });*/

        $('.result_status').on('click', function() {

            var offer_no = $(this).attr('data-offer');
            $('#model_offer_no').html(offer_no);
            $('#model_offer_no_id').val(offer_no);

            var course_id = $(this).attr('data-course');
            $('#model_course_id').val(course_id);

            var offer_id = $(this).attr('data-offer-id');
            $('#model_offer_id').val(offer_id);

            var result_status = $(this).attr('result_status');
            $('#modal_result_status').html(result_status);

            if (result_status == 'Submitted' || result_status == 'Posted') {
                $(".examStatus").html('');
            } else {
                $(".examStatus").html(
                    '<button type="submit" class="btn btn-warning waves-effect text-left">Submit Now</button>');
            }

            var marks_set = $(this).attr('marks_set');
            $('#modal_marks_set').html(marks_set);

            var marks_entered = $(this).attr('marks_entered');
            $('#modal_mark_entered').html(marks_entered);

            $.ajax({
                type: "POST",
                url: '{{ route('get-course-faculty') }}',
                data: {
                    offer_no: offer_no
                },
                success: function(response) {
                    $('#emp').val(response).trigger('change');
                }
            });

            $('#result_modal').modal('show');
        });

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $(".all_offering_btn").on('click', function() {

            var offer_type = $("#offer_type").val();

            if (offer_type == '') {
                alert('Please select Offer Type');
                return false;
            }

            $("#example23").html('<img src="{{ asset('/public/loading_icon/loading_icon.gif') }}" width="20%">');

            $.ajax({
                type: "POST",
                url: '{{ route('online-exam-result') }}',
                data: {
                    offer_type: offer_type
                },
                success: function(response) {
                    $("#example23").html(response);
                }
            });
        })

        function checkOfferNo(offer_no, course_id) {
            $('#dup_offer_no').val(offer_no);
            $('#dup_course_id').val(course_id);
            $('#offer_no_modal').modal('show');
        }

        function chechResultStatus(offer_no, course_id, offer_id, result_status, marks_set, marks_entered) {

            $('#model_offer_no').html(offer_no);
            $('#model_offer_no_id').val(offer_no);
            $('#model_course_id').val(course_id);
            $('#model_offer_id').val(offer_id);
            $('#modal_result_status').html(result_status);

            if (result_status == 'Submitted' || result_status == 'Posted') {
                $(".examStatus").html('');
            } else {
                $(".examStatus").html(
                    '<button type="submit" class="btn btn-warning waves-effect text-left">Submit Now</button>');
            }

            $('#modal_marks_set').html(marks_set);
            $('#modal_mark_entered').html(marks_entered);
            $('#result_modal').modal('show');
        }


        function printPrevious(offer_no, course_id, offer_type) {

            var offer_no_print = offer_no;
            var course_id_print = course_id;
            var offer_type_print = offer_type;

            /*var nonObeSheet = '/printPrevious/non/obe/sheet/' + offer_no_print + '/' + course_id_print + '/' + offer_type_print;
            var CourseProfile = '/printPrevious/course/profile/' + offer_no_print + '/' + course_id_print + '/' + offer_type_print;
            var CqiForm = '/printPrevious/CQI/form/' + offer_no_print + '/' + course_id_print + '/' + offer_type_print;
            var ObeSheetA4 = '/printPrevious/obe/sheet/A4size/' + offer_no_print + '/' + course_id_print + '/' + offer_type_print;*/

            var nonObeSheet = '/print/non/obe/sheet/' + offer_no_print + '/' + course_id_print + '/' + offer_type_print;
            var CourseProfile = '/print/course/profile/' + offer_no_print + '/' + course_id_print + '/' + offer_type_print;
            var CqiForm = '/print/CQI/form/' + offer_no_print + '/' + course_id_print + '/' + offer_type_print;
            var ObeSheetA4 = '/print/obe/sheet/A4size/' + offer_no_print + '/' + course_id_print + '/' + offer_type_print;

            $("#nonObeSheet").attr('href', nonObeSheet);
            $("#CourseProfile").attr('href', CourseProfile);
            $("#CqiForm").attr('href', CqiForm);
            $("#ObeSheetA4").attr('href', ObeSheetA4);

            $('#print-sheets').modal('show');
        }
    </script>


@endsection
