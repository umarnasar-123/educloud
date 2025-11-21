<?php
$userinfo = Session::get('userinfo');
//dd($userinfo->faculty_id);

use Carbon\Carbon;
?>

@extends('layout.main')
@section('title', 'Add New Attendance')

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
        
        --shadow-sm: 0 1px 3px rgba(0,0,0,0.12), 0 1px 2px rgba(0,0,0,0.24);
        --shadow-md: 0 4px 6px rgba(0,0,0,0.1), 0 1px 3px rgba(0,0,0,0.08);
        --shadow-lg: 0 10px 25px rgba(0,0,0,0.1), 0 5px 10px rgba(0,0,0,0.05);
        --shadow-xl: 0 20px 40px rgba(0,0,0,0.15), 0 10px 10px rgba(0,0,0,0.05);
        
        --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        --transition-fast: all 0.15s ease-in-out;
    }

    /* Base Styles */
    body {
        background-color: #f5f7ff;
        font-family: 'Poppins', sans-serif;
        color: var(--dark);
    }

    /* Header Section */
    .attendance-header {
        background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        color: white;
        padding: 2rem;
        border-radius: 12px;
        margin-bottom: 2rem;
        box-shadow: var(--shadow-xl);
        position: relative;
        overflow: hidden;
        z-index: 1;
    }

    .attendance-header::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: linear-gradient(
            to bottom right,
            rgba(76, 201, 240, 0.1),
            rgba(67, 97, 238, 0.1),
            rgba(247, 37, 133, 0.1)
        );
        transform: rotate(45deg);
        z-index: -1;
        animation: gradientRotate 15s linear infinite;
    }

    @keyframes gradientRotate {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    .attendance-header h2 {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
        text-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .instruction-box {
        background: rgba(255,255,255,0.1);
        border-left: 4px solid var(--accent);
        padding: 1rem;
        border-radius: 4px;
        margin: 1rem 0;
    }

    /* Form Styles */
    .attendance-form {
        background: white;
        border-radius: 12px;
        padding: 2rem;
        box-shadow: var(--shadow-md);
        margin-bottom: 2rem;
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 600;
        color: var(--dark);
    }

    .form-control {
        width: 100%;
        padding: 0.8rem 1rem;
        border: 1px solid rgba(0,0,0,0.1);
        border-radius: 8px;
        font-size: 1rem;
        transition: var(--transition);
        padding: 0;
    }

    .form-control:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.2);
    }

    .btn {
        padding: 0.75rem 1.5rem;
        border-radius: 8px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-size: 0.85rem;
        transition: var(--transition);
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        border: none;
        cursor: pointer;
    }

    .btn-primary {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
        color: white;
        box-shadow: 0 4px 12px rgba(67, 97, 238, 0.3);
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(67, 97, 238, 0.4);
    }

    /* Table Styles */
    .attendance-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: var(--shadow-md);
    }

    .attendance-table thead th {
        background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        color: white;
        padding: 1rem;
        text-align: left;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 0.5px;
    }

    .attendance-table tbody tr {
        transition: var(--transition);
    }

    .attendance-table tbody tr:hover {
        background: rgba(67, 97, 238, 0.05);
    }

    .attendance-table td {
        padding: 1rem;
        border-bottom: 1px solid rgba(0,0,0,0.05);
    }

    .btn-outline-success {
        background: transparent;
        color: var(--success);
        border: 1px solid var(--success);
    }

    .btn-outline-success:hover {
        background: rgba(76, 201, 240, 0.1);
    }

    .btn-outline-danger {
        background: transparent;
        color: var(--danger);
        border: 1px solid var(--danger);
    }

    .btn-outline-danger:hover {
        background: rgba(239, 35, 60, 0.1);
    }

    /* Status Badges */
    .status-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    /* Animations */
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
    }

    .pulse-animation {
        animation: pulse 2s infinite;
    }

    /* Responsive Adjustments */
    @media (max-width: 768px) {
        .attendance-header {
            padding: 1.5rem;
        }
        
        .attendance-form {
            padding: 1.5rem;
        }
        
        .form-row {
            flex-direction: column;
        }
        
        .form-row .col-md-3, 
        .form-row .col-md-2 {
            width: 100%;
            margin-bottom: 1rem;
        }
    }
</style>

<div class="container-fluid py-4">
    <!-- Header Section -->
    <div class="attendance-header">
        <h2>{{ $course_title->course_title }}</h2>
        <div class="instruction-box">
            <p>To enter new attendance, select the attendance date, class/occurrence, and sessions/hours, then click "Record New Attendance".</p>
            <p>Click on an existing attendance date to view or modify previous attendance records.</p>
        </div>
    </div>

    <!-- Success/Error Messages -->
    <div class="row">
        <div class="col-12">
            @if (session()->has('success'))
                <div class="alert alert-success" style="border-left: 4px solid var(--success);">
                    <i class="fas fa-check-circle"></i> {{ session()->get('success') }}
                </div>
            @endif

            @if (session()->has('errors'))
                <div class="alert alert-danger" style="border-left: 4px solid var(--danger);">
                    <i class="fas fa-exclamation-circle"></i> {{ session()->get('errors') }}
                </div>
            @endif
        </div>
    </div>

    <!-- New Attendance Form -->
    <div class="attendance-form">
        <h4 style="color: var(--primary); margin-bottom: 1.5rem;">Enter New Attendance</h4>
        
        <form action="{{ route('record_attendace') }}" method="post" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="offer_no" value="{{ encrypt($course_title->offer_no) }}">
            <input type="hidden" name="offer_id" value="{{ encrypt($course_title->offer_id) }}">

            <div class="form-row" style="display: flex; flex-wrap: wrap; gap: 1rem;">
                <div class="col-md-3 form-group">
                    <label for="attendDate" class="form-label">Attendance Date</label>
                    <input type="date" id="attendDate" name="atten_date" class="form-control" required>
                    <div id="searchError" class="alert-danger"></div>
                </div>
                
                <div class="col-md-3 form-group">
                    <label for="occurance" class="form-label">Class / Occurrence</label>
                    <select class="form-control" required id="occurance" name="occurance">
                        <option value="">--- Choose Class/Occurrence ---</option>
                        <option value="1">Regular</option>
                        <option value="2">Regular1 / Makeup1</option>
                        <option value="3">Regular2 / Makeup2</option>
                        <option value="4">Regular3 / Makeup3</option>
                        <option value="5">Regular4 / Makeup4</option>
                    </select>
                </div>
                
                <div class="col-md-3 form-group">
                    <label for="sessions" class="form-label">Sessions</label>
                    <select class="form-control" required id="sessions" name="sessions">
                        <option value="">--- Choose Sessions ---</option>
                        <option value="1">1</option>
                        <option value="1.5">1.5</option>
                        <option value="2">2</option>
                        <option value="3">3</option>
                    </select>
                </div>

                @if ($userinfo->faculty_id == 5)
                    <div class="col-md-3 form-group">
                        <label for="room" class="form-label">Room</label>
                        <select class="form-control" required name="room">
                            <option value="">--- Choose Room ---</option>
                            @foreach ($room as $val)
                                <option value="{{ $val->room_id }}">{{ $val->class_name }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <div class="col-md-3 form-group" style="align-self: flex-end;">
                    <button id="submitBtn" type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Record New Attendance
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Existing Attendance Records -->
    <div class="attendance-form">
        <h4 style="color: var(--primary); margin-bottom: 1.5rem;">Already Entered Attendance</h4>
        
        <div class="table-responsive">
            <table class="attendance-table">
                <thead>
                    <tr>
                        <th>Attendance Date</th>
                        <th>Class / Occurrence</th>
                        <th>Occurrence Pass</th>
                        <th>Offer No</th>
                        <th>Sessions / Hours</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @php $hours = 0; @endphp
                    @if (count($result))
                        @foreach ($result as $key => $val)
                            <tr>
                                <td>{{ date('d M Y', strtotime($val->attendance_date)) }}</td>
                                <td>{{ $val->occurance }}</td>
                                <td>{{ $val->occurance_pass }}</td>
                                <td>{{ $val->offer_no }}</td>
                                @php $hours += $val->sessions; @endphp
                                <td>{{ $val->sessions }}</td>
                                <td>
                                    @if ($val->edit == null)
                                        <button class="btn btn-outline-danger">
                                            <i class="fas fa-lock"></i> Locked
                                        </button>
                                    @else
                                        <form method="get" action="{{ url('/edit/record/attendance/' . $val->offer_no . '/' . $val->attendance_date . '/' . $val->occurance_pass) }}">
                                            @csrf
                                            <input type="hidden" name="offer_no" value="{{ encrypt($val->offer_no) }}">
                                            <input type="hidden" name="atten_date" value="{{ $val->attendance_date }}">
                                            <input type="hidden" name="occurance" value="{{ $val->occurance_pass }}">
                                            <input type="hidden" name="emp_id" value="{{ $course_title->emp_id }}">
                                            <input type="hidden" name="session" value="{{ $val->sessions }}">
                                            <button type="submit" class="btn btn-outline-success">
                                                <i class="fas fa-edit"></i> Edit
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                        <tr style="font-weight: bold;">
                            <td colspan="4" style="text-align: right;">Total Hours:</td>
                            <td>{{ $hours }}</td>
                            <td></td>
                        </tr>
                    @else
                        <tr>
                            <td colspan="6" style="text-align: center;">No attendance records found</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection

@section('script')
    <!-- start - This is for export functionality only -->
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
    <!-- end - This is for export functionality only -->
    
    <script>
        $(document).ready(function() {
            // Initialize DataTable with modern styling
            $('.attendance-table').DataTable({
                responsive: true,
                dom: '<"top"f>rt<"bottom"lip><"clear">',
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search...",
                },
                initComplete: function() {
                    // Style the search input
                    $('.dataTables_filter input').addClass('form-control');
                    $('.dataTables_filter label').contents().filter(function() {
                        return this.nodeType === 3;
                    }).remove();
                }
            });

            // Set minimum date for attendance date field
            @if ($course_title->project_id == 5 || $course_title->project_id == 4 || $course_title->project_id == 9 || 
                 $course_title->semester_id == 1 || 
                 ($course_title->offer_type == 'Spring-2025' && $course_title->faculty_id == 4) ||
                 ($course_title->faculty_id == 6) || ($course_title->faculty_id == 7) || 
                 ($course_title->project_id == 1 && $course_title->faculty_id == 2) || 
                 ($course_title->project_id == 4 && $course_title->faculty_id == 4) || 
                 ($course_title->project_id == 1 && $course_title->faculty_id == 1) || 
                 ($course_title->project_id == 10 && $course_title->faculty_id == 1) || 
                 ($course_title->project_id == 7 && $course_title->faculty_id == 5) || 
                 ($course_title->faculty_id == 5) || 
                 ($course_title->project_id == 10 && $course_title->faculty_id == 2) ||
                 $empExists)
                var dtToday = new Date();
                var month = dtToday.getMonth() + 1;
                var day = dtToday.getDate();
                var year = dtToday.getFullYear();
                if (month < 10) month = '0' + month.toString();
                if (day < 10) day = '0' + day.toString();
                var maxDate = year + '-' + month + '-' + day;
            @else
                var dtToday = new Date();
                var month = dtToday.getMonth() + 1;
                var day = dtToday.getDate() - 3; // 3 days restriction
                var year = dtToday.getFullYear();
                if (month < 10) month = '0' + month.toString();
                if (day < 10) day = '0' + day.toString();
                var maxDate = year + '-' + month + '-' + day;
            @endif
            
            $('#attendDate').attr('min', maxDate);
        });
    </script>
@endsection