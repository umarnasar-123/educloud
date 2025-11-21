<?php
// <?php
use Carbon\Carbon;
?>
@extends('layout.main')
@section('title', 'Classes Taught & Remaining Classes')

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
            --shadow-md: 0 4px 6px rgba(0, 0, 0, 0.1), 0 1px 3px rgba(0, 0, 0, 0.08);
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
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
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

        .table-responsive {
            border-radius: 12px;
            overflow: hidden;
            box-shadow: var(--shadow-md);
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

        .hours-cell {
            font-weight: 600;
            text-align: center;
        }

        .hours-taught {
            color: var(--success);
        }

        .hours-missing {
            color: var(--danger);
        }

        .hours-makeup {
            color: var(--warning);
        }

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

        .delay-4 {
            animation-delay: 0.4s;
        }

        /* Status indicators */
        .status-indicator {
            display: inline-block;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            margin-right: 8px;
        }

        .status-complete {
            background-color: var(--success);
        }

        .status-warning {
            background-color: var(--warning);
        }

        .status-danger {
            background-color: var(--danger);
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .card-body {
                padding: 1.5rem;
            }

            .page-titles {
                padding: 1rem;
            }

            .table thead th,
            .table tbody td {
                padding: 0.75rem;
                font-size: 0.9rem;
            }

            .table-responsive {
                overflow-x: auto;
            }
        }

        /* Loading animation */
        .loader {
            display: none;
            width: 50px;
            height: 50px;
            border: 5px solid rgba(76, 201, 240, 0.3);
            border-radius: 50%;
            border-top-color: var(--success);
            animation: spin 1s ease-in-out infinite;
            margin: 20px auto;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }
    </style>

    <div class="container-fluid py-4">

        <div class="row animate-fade-in">
            <div class="col-12">
                @if (session()->has('success'))
                    <div class="alert alert-success animate-slide-up">
                        <i class="fas fa-check-circle me-2"></i>{{ session()->get('success') }}
                    </div>
                @endif

                @if (session()->has('errors'))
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
                            <i class="fas fa-clock me-2" style="margin-right: 8px;"></i>Teacher Classes Sessions (Hours
                            Taught and Hours Remaining)
                        </h2>

                        <div class="info-text">
                            <i class="fas fa-info-circle me-2"></i>
                            Teacher must check this page on regular basis to find the statistics like hours taught and hours
                            remaining for each subject/course.<br>
                            The report given below will help the teacher to arrange the makeup classes if required.
                        </div>

                        <div class="loader" id="loader"></div>

                        <div class="table-responsive animate-slide-up delay-2">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Offer Type</th>
                                        <th>Offer No</th>
                                        <th>Course</th>
                                        <th>Credit Hours</th>
                                        <th>Contact Hrs</th>
                                        <th>Schedule Hours</th>
                                        <th>Taught Hours</th>
                                        <th>Makeup Hours</th>
                                        <th>Missing Hours</th>
                                    </tr>
                                </thead>
                                <tbody>
                                   

                                    @if (count($result))
                                        @foreach ($result as $key => $val)
                                            <tr class="animate-slide-up" style="animation-delay: {{ $key * 0.05 }}s">
                                                <td>
                                                    @if ($val->missing_hrs > 0)
                                                        <span class="status-indicator status-danger"></span>
                                                    @elseif($val->makeup_hrs > 0)
                                                        <span class="status-indicator status-warning"></span>
                                                    @else
                                                        <span class="status-indicator status-complete"></span>
                                                    @endif
                                                    {{ $val->offer_type }}
                                                </td>
                                                <td>{{ $val->offer_no }}</td>
                                                <td>{{ $val->course }}</td>
                                                <td class="hours-cell">{{ $val->credit_hrs }}</td>
                                                <td class="hours-cell">{{ $val->contact_hrs }}</td>
                                                <td class="hours-cell">{{ $val->schedule_hrs }}</td>
                                                <td class="hours-cell hours-taught">{{ $val->thought_hrs }}</td>
                                                <td class="hours-cell hours-makeup">{{ $val->makeup_hrs }}</td>
                                                <td class="hours-cell hours-missing">{{ $val->missing_hrs }}</td>
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="9" class="text-center py-4">
                                                <i class="fas fa-inbox fa-3x mb-3 text-muted"></i>
                                                <h5 class="text-muted">No Data Found</h5>
                                            </td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>

                     

                        @if (count($result))
                        <div class="row mt-4 animate-fade-in delay-3">
                            <div class="col-md-12">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <h5 class="card-title">
                                            <i class="fas fa-chart-pie me-2" style="margin-right: 8px;"></i>Summary Statistics
                                        </h5>
                                        <div class="row">
                                            <div class="col-md-3 text-center">
                                                <div class="p-3 rounded bg-success bg-opacity-10">
                                                    <h3 class="hours-taught mb-0">{{ array_sum(array_column($result, 'thought_hrs')) }}</h3>
                                                    <small class="text-muted">Total Taught Hours</small>
                                                </div>
                                            </div>
                                            <div class="col-md-3 text-center">
                                                <div class="p-3 rounded bg-warning bg-opacity-10">
                                                    <h3 class="hours-makeup mb-0">{{ array_sum(array_column($result, 'makeup_hrs')) }}</h3>
                                                    <small class="text-muted">Total Makeup Hours</small>
                                                </div>
                                            </div>
                                            <div class="col-md-3 text-center">
                                                <div class="p-3 rounded bg-danger bg-opacity-10">
                                                    <h3 class="hours-missing mb-0">{{ array_sum(array_column($result, 'missing_hrs')) }}</h3>
                                                    <small class="text-muted">Total Missing Hours</small>
                                                </div>
                                            </div>
                                            <div class="col-md-3 text-center">
                                                <div class="p-3 rounded bg-primary bg-opacity-10">
                                                    <h3 class="text-dark mb-0">{{ count($result) }}</h3>
                                                    <small class="text-muted">Total Courses</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
@section('script')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Your existing JavaScript code with modern enhancements
        $('#loader').hide();
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        function getDept() {
            $('#loader').show();
            $('#program').html('');
            let faculty_id = $('#faculty_id').val();

            $option = '<option selected disabled>-- Select Module --</option>';
            $.ajax({
                type: "POST",
                url: '{{ route('getexamdept') }}',
                data: {
                    faculty_id: faculty_id
                },
                success: function(response) {
                    $('#loader').hide();
                    var html = '';
                    $("#department").empty();
                    $("#department").append("<option value=''>- select -</option>");
                    $.each(response.response.data, function(i, v) {
                        $("#department").append("<option value='" + v.department_id + "'>" + v
                            .department_name + "</option>");
                    })
                }
            });
        }

        function getPrg() {
            $('#loader').show();
            $('#program').html('');
            let department = $('#department').val();
            $option = '<option selected disabled>-- Select Module --</option>';
            $.ajax({
                type: "POST",
                url: '{{ route('getexamprg') }}',
                data: {
                    department: department
                },
                success: function(response) {
                    $('#loader').hide();
                    var html = '';
                    $("#programs").empty();
                    $("#programs").append("<option value=''>- select -</option>");
                    $.each(response.response.data, function(i, v) {
                        $("#programs").append("<option value='" + v.program_id + "'>" + v
                            .program_short_name + "</option>");
                    })
                }
            });
        }

        function getFclty() {
            $('#loader').show();
            $('#programs').html('');
            let faculty_id = $('#programs').val();
            $option = '<option selected disabled>-- Select Module --</option>';
            $.ajax({
                type: "POST",
                url: '{{ route('getfacultyprg') }}',
                data: {
                    faculty_id: faculty_id
                },
                success: function(response) {
                    $('#loader').hide();
                    var html = '';
                    $("#programs").empty();
                    $("#programs").append("<option value=''>- select -</option>");
                    $.each(response.response.data, function(i, v) {
                        $("#programs").append("<option value='" + v.program_id + "'>" + v
                            .program_short_name + "</option>");
                    })
                }
            });
        }

        function getexambatch() {
            $('#loader').show();
            let program = $('#programs').val();
            let project_id = $('#project_id').val();
            $option = '<option selected disabled>-- Select Module --</option>';
            $.ajax({
                type: "POST",
                url: '{{ route('getexambatch') }}',
                data: {
                    program: program,
                    project_id: project_id
                },
                success: function(response) {
                    $('#loader').hide();
                    var html = '';
                    $("#batch").empty();
                    $("#batch").append("<option value=''>- select -</option>");
                    $.each(response.response.data, function(i, v) {
                        $("#batch").append("<option value='" + v.class_code_id + "'>" + v.class_code +
                            "</option>");
                    })
                }
            });
        }

        function getexamcourse() {
            $('#loader').show();
            let batch = $('#batch').val();
            $.ajax({
                type: "POST",
                url: '{{ route('getexamcourse') }}',
                data: {
                    batch: batch
                },
                success: function(response) {
                    $('#loader').hide();
                    var html = '';
                    $("#course").empty();
                    $("#course").append("<option value=''>- select -</option>");
                    $.each(response.response.data, function(i, v) {
                        $("#course").append("<option value='" + v.course_id + "'>" + v.course_title +
                            "</option>");
                    })
                }
            });
        }

        // Add hover effects to table rows
        $(document).ready(function() {
            $('.table tbody tr').hover(
                function() {
                    $(this).css('transform', 'translateX(5px)');
                },
                function() {
                    $(this).css('transform', 'translateX(0)');
                }
            );

            // Add animation to stats cards
            $('.bg-success, .bg-warning, .bg-danger, .bg-primary').hover(
                function() {
                    $(this).css('transform', 'scale(1.05)');
                },
                function() {
                    $(this).css('transform', 'scale(1)');
                }
            );
        });
    </script>
@endsection
