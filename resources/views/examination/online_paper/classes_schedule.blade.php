<?php
// <?php
use Carbon\Carbon;
?>
@extends('layout.main')
@section('title','Classes Schedule')

@section('main')

  <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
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
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        
        .card-body {
            padding: 2rem;
        }
        
        .heading-main {
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid rgba(67, 97, 238, 0.2);
        }
        
        .info-text {
            color: #800000;
            margin-bottom: 1.5rem;
            line-height: 1.6;
            background: rgba(255, 0, 0, 0.05);
            padding: 1rem;
            border-radius: 8px;
            border-left: 4px solid #800000;
        }
        
        .section-title {
            font-weight: 700;
            color: var(--primary);
            margin: 1.5rem 0 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 1px solid rgba(0,0,0,0.1);
        }
        
        /* Modern Tabs */
        .modern-tabs {
            display: flex;
            border-bottom: 2px solid rgba(0,0,0,0.1);
            margin-bottom: 1.5rem;
            background: white;
            border-radius: 8px 8px 0 0;
            overflow: hidden;
        }
        
        .modern-tab {
            background: none;
            border: none;
            padding: 0.8rem 1.5rem;
            font-weight: 600;
            color: var(--gray);
            cursor: pointer;
            transition: var(--transition);
            position: relative;
        }
        
        .modern-tab.active {
            color: var(--primary);
        }
        
        .modern-tab.active::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--primary);
            border-radius: 3px 3px 0 0;
        }
        
        .modern-tab:hover {
            color: var(--primary);
            background: rgba(67, 97, 238, 0.05);
        }
        
        .tab-content {
            padding: 1.5rem 0;
        }
        
        /* Table Styles */
        .table-responsive {
            border-radius: 12px;
            overflow: hidden;
            box-shadow: var(--shadow-md);
            margin-bottom: 1.5rem;
        }
        
        .table {
            margin-bottom: 0;
            border-collapse: separate;
            border-spacing: 0;
        }
        
        .table thead th {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            border: none;
            padding: 1rem;
            font-weight: 600;
            position: sticky;
            top: 0;
        }
        
        .table tbody td {
            padding: 1rem;
            border-bottom: 1px solid #eee;
            transition: var(--transition);
            vertical-align: middle;
        }
        
        .table tbody tr {
            transition: var(--transition);
        }
        
        .table tbody tr:hover {
            background-color: rgba(67, 97, 238, 0.05);
        }
        
        .table tbody tr:hover td {
            border-color: var(--primary-light);
            transform: translateX(5px);
        }
        
        .btn-outline-success {
            border: 1px solid var(--success);
            color: var(--success);
            border-radius: 6px;
            padding: 0.5rem 1rem;
            font-weight: 500;
            transition: var(--transition);
        }
        
        .btn-outline-success:hover {
            background: var(--success);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(76, 201, 240, 0.3);
        }
        
        .no-data {
            text-align: center;
            padding: 2rem;
            color: var(--danger);
            font-weight: 600;
        }
        
        /* Alert Styles */
        .alert {
            border-radius: 8px;
            border: none;
            padding: 1rem 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: var(--shadow-md);
        }
        
        .alert-success {
            background: linear-gradient(90deg, #e0ffe7 60%, #e9f0ff 100%);
            color: #00c282;
        }
        
        .alert-danger {
            background: linear-gradient(90deg, #ffe0e0 60%, #f0e9ff 100%);
            color: #ef233c;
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
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes bounceIn {
            0% { opacity: 0; transform: scale(0.3); }
            50% { opacity: 1; transform: scale(1.05); }
            70% { transform: scale(0.9); }
            100% { opacity: 1; transform: scale(1); }
        }
        
        .delay-1 { animation-delay: 0.1s; }
        .delay-2 { animation-delay: 0.2s; }
        .delay-3 { animation-delay: 0.3s; }
        .delay-4 { animation-delay: 0.4s; }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .card-body {
                padding: 1.5rem;
            }
            
            .page-titles {
                padding: 1rem;
            }
            
            .modern-tabs {
                flex-wrap: wrap;
            }
            
            .modern-tab {
                flex: 1;
                min-width: 120px;
                text-align: center;
                padding: 0.6rem 0.8rem;
                font-size: 0.9rem;
            }
            
            .table thead th, 
            .table tbody td {
                padding: 0.75rem;
            }
            
            .btn-outline-success {
                padding: 0.4rem 0.8rem;
                font-size: 0.8rem;
            }
        }
    </style>
  <div class="container-fluid py-4">

        <div class="row animate-fade-in">
            <div class="col-12">
                @if(session()->has('success'))
                    <div class="alert alert-success animate-slide-up">
                        <i class="fas fa-check-circle me-2"></i>{{ session()->get('success') }}
                    </div>
                @endif

                @if(session()->has('errors'))
                    <div class="alert alert-danger animate-slide-up">
                        <i class="fas fa-exclamation-circle me-2"></i>{{ session()->get('errors') }}
                    </div>
                @endif
            </div>
        </div>

        <div class="row animate-fade-in delay-1">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h2 class="heading-main">
                            <i class="fas fa-calendar me-2" style="margin-right: 8px;"></i>Classes Schedule
                        </h2>
                        
                        <div class="info-text">
                            <i class="fas fa-info-circle me-2"></i>
                            Teacher can use this page to download Attendance Sheet, Student Attendance and Course Contents etc.
                        </div>

                        <div class="modern-tabs">
                            <button class="modern-tab active" onclick="openTab(event, 'current-data-tab')">Classes Schedule</button>
                            <button class="modern-tab" onclick="openTab(event, 'upcoming-markup-tab')">Upcoming Makeup Classes</button>
                        </div>

                        <div class="tab-content">
                            <!-- Current Data Tab -->
                            <div id="current-data-tab" class="tab-pane active animate-slide-up delay-2">
                                <h4 class="section-title">
                                    <i class="fas fa-calendar-day me-2"  style="margin-right: 8px;"></i>Current Date Schedule
                                </h4>

                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>Offer Type</th>
                                                <th>Day</th>
                                                <th>Class Date</th>
                                                <th>Time</th>
                                                <th>Offer No</th>
                                                <th>Course Title</th>
                                                <th>Room</th>
                                                <th>Type</th>
                                                <th>Print</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if (count($current_schedule))
                                                @foreach ($current_schedule as $key => $val)
                                                    <tr class="animate-slide-up" style="animation-delay: {{ $key * 0.05 }}s">
                                                        <td>{{ $val->offer_type }}</td>
                                                        <td>{{ $val->day }}</td>
                                                        <td>{{ date('d M Y', strtotime($val->class_date)) }}</td>
                                                        <td>{{ $val->time }}</td>
                                                        <td>{{ $val->offer_no }}</td>
                                                        <td>{{ $val->course_title }}</td>
                                                        <td>{{ $val->room }}</td>
                                                        <td>{{ $val->type }}</td>
                                                        <td>
                                                            <form method="POST" action="{{ route('show-attendance-student') }}" target="_blank">
                                                                @csrf
                                                                <input type="hidden" name="offer_type" value="{{ $val->offer_type }}">
                                                                <input type="hidden" name="class_date" value="{{ $val->class_date }}">
                                                                <input type="hidden" name="class_day" value="{{ $val->day }}">
                                                                <input type="hidden" name="time" value="{{ $val->time }}">
                                                                <input type="hidden" name="offer_no" value="{{ $val->offer_no }}">
                                                                <input type="hidden" name="course_title" value="{{ $val->course_title }}">
                                                                <input type="hidden" name="type" value="{{ $val->type }}">
                                                                <button type="submit" class="btn btn-outline-success">
                                                                    <i class="fas fa-print me-1"></i> Print
                                                                </button>
                                                            </form>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            @else
                                                <tr>
                                                    <td colspan="9" class="no-data">
                                                        <i class="fas fa-exclamation-circle me-2"></i>No Data Found
                                                    </td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>

                                <h4 class="section-title">
                                    <i class="fas fa-calendar-week me-2" style="margin-right: 8px;"></i>Weekly Schedule
                                </h4>

                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>Offer Type</th>
                                                <th>Day</th>
                                                <th>Time</th>
                                                <th>Course Title</th>
                                                <th>Offer No</th>
                                                <th>Room</th>
                                                <th>Print</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if (count($weekly_schedule))
                                                @foreach ($weekly_schedule as $key => $val)
                                                    <tr class="animate-slide-up" style="animation-delay: {{ $key * 0.05 }}s">
                                                        <td>{{ $val->offer_type }}</td>
                                                        <td>{{ $val->day }}</td>
                                                        <td>{{ $val->time }}</td>
                                                        <td>{{ $val->course_title }}</td>
                                                        <td>{{ $val->offer_no }}</td>
                                                        <td>{{ $val->room }}</td>
                                                        <td>
                                                            <form method="POST" action="{{ route('show-attendance-student-weekly') }}" target="_blank">
                                                                @csrf
                                                                <input type="hidden" name="offer_no" value="{{ $val->offer_no }}">
                                                                <button type="submit" class="btn btn-outline-success">
                                                                    <i class="fas fa-print me-1"></i> Print
                                                                </button>
                                                            </form>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            @else
                                                <tr>
                                                    <td colspan="7" class="no-data">
                                                        <i class="fas fa-exclamation-circle me-2" style="margin-right: 8px;"></i>No Data Found
                                                    </td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- Upcoming Makeup Classes Tab -->
                            <div id="upcoming-markup-tab" class="tab-pane animate-slide-up delay-2">


                                <h4 class="section-title">
                                    <i class="fas fa-calendar-day me-2" style="margin-right: 8px;"></i>Upcoming Makeup Classes
                                </h4>

                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>Offer Type</th>
                                                <th>Day</th>
                                                <th>Class Date</th>
                                                <th>Time</th>
                                                <th>Offer No</th>
                                                <th>Course Title</th>
                                                <th>Room</th>
                                                <th>Type</th>
                                                <th>Print</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if (count($up_comming_makeup_classes))
                                                @foreach ($up_comming_makeup_classes as $key => $val)
                                                    <tr class="animate-slide-up" style="animation-delay: {{ $key * 0.05 }}s">
                                                        <td>{{ $val->offer_type }}</td>
                                                        <td>{{ $val->day }}</td>
                                                        <td>{{ date('d M Y', strtotime($val->class_date)) }}</td>
                                                        <td>{{ $val->time }}</td>
                                                        <td>{{ $val->offer_no }}</td>
                                                        <td>{{ $val->course_title }}</td>
                                                        <td>{{ $val->room }}</td>
                                                        <td>{{ $val->type }}</td>
                                                        <td>
                                                            <form method="POST" action="{{ route('show-attendance-student') }}" target="_blank">
                                                                @csrf
                                                                <input type="hidden" name="offer_no" value="{{ $val->offer_no }}">
                                                                <button type="submit" class="btn btn-outline-success">
                                                                    <i class="fas fa-print me-1"></i> Print
                                                                </button>
                                                            </form>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            @else
                                                <tr>
                                                    <td colspan="9" class="no-data">
                                                        <i class="fas fa-exclamation-circle me-2" style="margin-right: 8px;"></i>Sorry! No current date schedule found
                                                    </td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')

   <!-- Bootstrap & jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Tab functionality
        function openTab(evt, tabName) {
            // Hide all tab content
            const tabPanes = document.querySelectorAll('.tab-pane');
            tabPanes.forEach(tab => tab.classList.remove('active'));
            
            // Remove active class from all tab buttons
            const tabButtons = document.querySelectorAll('.modern-tab');
            tabButtons.forEach(btn => btn.classList.remove('active'));
            
            // Show the current tab and add active class to the button
            document.getElementById(tabName).classList.add('active');
            evt.currentTarget.classList.add('active');
        }
        
        // Initialize the first tab as active
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelector('.modern-tab.active').click();
            
            // Add hover effect to table rows
            const tableRows = document.querySelectorAll('.table tbody tr');
            tableRows.forEach(row => {
                row.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateX(5px)';
                });
                row.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateX(0)';
                });
            });
            
            // Add animation to buttons
            const buttons = document.querySelectorAll('.btn');
            buttons.forEach(button => {
                button.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-2px)';
                });
                button.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });
        });
    </script>
@endsection
