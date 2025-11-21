<?php
// <?php
use Carbon\Carbon;
?>
@extends('layout.main')
@section('title','Exam Schedule')

@section('main')

  <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap5.min.css">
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
            color: var(--dark);
            margin: 1.5rem 0;
            padding-bottom: 0.5rem;
            border-bottom: 1px solid rgba(0,0,0,0.1);
        }

        /* Table Styles */
        .table-responsive {
            border-radius: 12px;
            overflow: hidden;
            box-shadow: var(--shadow-md);
        }

        .table {
            margin-bottom: 0;
            border-collapse: separate;
            border-spacing: 0;
            width: 100%;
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

        /* DataTables Customization */
        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter,
        .dataTables_wrapper .dataTables_info,
        .dataTables_wrapper .dataTables_processing,
        .dataTables_wrapper .dataTables_paginate {
            color: var(--gray);
            padding: 1rem;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button {
            border-radius: 6px;
            margin: 0 0.2rem;
            transition: var(--transition);
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background: var(--primary);
            color: white !important;
            border: 1px solid var(--primary);
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: var(--primary);
            color: white !important;
            border: 1px solid var(--primary);
        }

        /* Button Styles */
        .dt-buttons .btn {
            border-radius: 8px;
            padding: 0.5rem 1rem;
            font-weight: 600;
            transition: var(--transition);
            margin-right: 0.5rem;
        }

        .btn-secondary{
            background-color: var(--success) !important;
        }

        .dt-buttons .btn:hover {
            transform: translateY(-2px);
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
            }

            .dataTables_wrapper .dt-buttons {
                margin-bottom: 1rem;
            }

            .dt-buttons .btn {
                margin-bottom: 0.5rem;
            }
        }

        /* No Data Message */
        .no-data-message {
            text-align: center;
            padding: 2rem;
            color: var(--gray);
            font-style: italic;
        }

        /* Status Badges */
        .badge {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 600;
        }

        .badge-primary {
            background: var(--primary);
            color: white;
        }

        .badge-success {
            background: var(--success);
            color: white;
        }

        .badge-warning {
            background: var(--warning);
            color: white;
        }
    </style>
</head>
<body>
    <div class="container-fluid py-4">
        <div class="row page-titles animate-slide-up">
            <div class="col-md-6 align-self-center">
                <h4 class="text-themecolor">
                    <i class="fas fa-calendar-alt me-2"></i>Exam Schedule
                </h4>
            </div>
            <div class="col-md-6 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                        <li class="breadcrumb-item active">Exam Schedule</li>
                    </ol>
                </div>
            </div>
        </div>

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
                            <i class="fas fa-calendar-day me-2"></i>Exam Schedule
                        </h2>

                        <div class="info-text">
                            <i class="fas fa-info-circle me-2"></i>
                            Mid or Final term examination schedule.
                        </div>

                        <h4 class="section-title">
                            <i class="fas fa-list-alt me-2"></i>Active Offerings Exam Schedule
                        </h4>

                        <div class="table-responsive animate-slide-up delay-2">
                            <table id="examScheduleTable" class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Offer No</th>
                                        <th>Course Title</th>
                                        <th>Day</th>
                                        <th>Exam Date</th>
                                        <th>Exam Time</th>
                                        <th>Offer Type</th>
                                        <th>Lecturer</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if (count($exam_schedule))
                                        @foreach ($exam_schedule as $key => $val)
                                            <tr class="animate-slide-up" style="animation-delay: {{ $key * 0.05 }}s">
                                                <td><span class="badge badge-primary">{{ $val->offer_no }}</span></td>
                                                <td>{{ $val->course_title }}</td>
                                                <td>{{ $val->day }}</td>
                                                <td>{{ date('d M Y', strtotime($val->exam_date)) }}</td>
                                                <td><span class="badge badge-success">{{ $val->exam_time }}</span></td>
                                                <td><span class="badge badge-warning">{{ $val->offer_type }}</span></td>
                                                <td>{{ $val->lecturer }}</td>
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="7" class="no-data-message">
                                                <i class="fas fa-inbox fa-2x mb-3"></i>
                                                <h4>No Exam Schedule Found</h4>
                                                <p>There are no exams scheduled at this time.</p>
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


@endsection
@section('script')

  <!-- Bootstrap & jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>

    <script>
        $(document).ready(function() {
            // Initialize DataTable with export functionality
            $('#examScheduleTable').DataTable({
                responsive: true,
                dom: 'Bfrtip',
                buttons: [
                    {
                        extend: 'copy',
                        className: 'btn btn-primary',
                        text: '<i class="fas fa-copy me-2"></i>Copy'
                    },
                    {
                        extend: 'csv',
                        className: 'btn btn-primary',
                        text: '<i class="fas fa-file-csv me-2"></i>CSV'
                    },
                    {
                        extend: 'excel',
                        className: 'btn btn-primary',
                        text: '<i class="fas fa-file-excel me-2"></i>Excel'
                    },
                    {
                        extend: 'pdf',
                        className: 'btn btn-primary',
                        text: '<i class="fas fa-file-pdf me-2"></i>PDF'
                    },
                    {
                        extend: 'print',
                        className: 'btn btn-primary',
                        text: '<i class="fas fa-print me-2"></i>Print'
                    }
                ],
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search exam schedule...",
                    lengthMenu: "Show _MENU_ entries",
                    info: "Showing _START_ to _END_ of _TOTAL_ entries",
                    infoEmpty: "Showing 0 to 0 of 0 entries",
                    infoFiltered: "(filtered from _MAX_ total entries)",
                    zeroRecords: "No matching records found",
                    paginate: {
                        first: "First",
                        last: "Last",
                        next: "Next",
                        previous: "Previous"
                    }
                },
                order: [[3, 'asc']], // Default sort by exam date
                pageLength: 10,
                lengthMenu: [[5, 10, 25, 50, -1], [5, 10, 25, 50, "All"]]
            });

            // Add hover effect to table rows
            $('#examScheduleTable tbody').on('mouseenter', 'tr', function() {
                $(this).css('transform', 'translateX(5px)');
            }).on('mouseleave', 'tr', function() {
                $(this).css('transform', 'translateX(0)');
            });

            // Style export buttons
            $('.dt-buttons .btn').hover(
                function() {
                    $(this).css('transform', 'translateY(-2px)');
                },
                function() {
                    $(this).css('transform', 'translateY(0)');
                }
            );
        });

        // Your existing JavaScript functions with modern enhancements
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        function getDept() {
            $('#program').html('');
            let faculty_id = $('#faculty_id').val();

            $.ajax({
                type: "POST",
                url: '{{route('getexamdept')}}',
                data: {faculty_id: faculty_id},
                success: function (response) {
                    $("#department").empty();
                    $("#department").append("<option value=''>- select -</option>");
                    $.each(response.response.data, function (i, v) {
                        $("#department").append("<option value='"+v.department_id+"'>"+v.department_name+"</option>");
                    })
                }
            });
        }

        function getPrg() {
            $('#program').html('');
            let department = $('#department').val();

            $.ajax({
                type: "POST",
                url: '{{route('getexamprg')}}',
                data: {department: department},
                success: function (response) {
                    $("#programs").empty();
                    $("#programs").append("<option value=''>- select -</option>");
                    $.each(response.response.data, function (i, v) {
                        $("#programs").append("<option value='"+v.program_id+"'>"+v.program_short_name+"</option>");
                    })
                }
            });
        }

        function getFclty() {
            $('#programs').html('');
            let faculty_id = $('#programs').val();

            $.ajax({
                type: "POST",
                url: '{{route('getfacultyprg')}}',
                data: {faculty_id: faculty_id},
                success: function (response) {
                    $("#programs").empty();
                    $("#programs").append("<option value=''>- select -</option>");
                    $.each(response.response.data, function (i, v) {
                        $("#programs").append("<option value='"+v.program_id+"'>"+v.program_short_name+"</option>");
                    })
                }
            });
        }

        function getexambatch() {
            let program = $('#programs').val();
            let project_id = $('#project_id').val();

            $.ajax({
                type: "POST",
                url: '{{route('getexambatch')}}',
                data: {program: program, project_id: project_id},
                success: function (response) {
                    $("#batch").empty();
                    $("#batch").append("<option value=''>- select -</option>");
                    $.each(response.response.data, function (i, v) {
                        $("#batch").append("<option value='"+v.class_code_id+"'>"+v.class_code+"</option>");
                    })
                }
            });
        }

        function getexamcourse() {
            let batch = $('#batch').val();

            $.ajax({
                type: "POST",
                url: '{{route('getexamcourse')}}',
                data: {batch: batch},
                success: function (response) {
                    $("#course").empty();
                    $("#course").append("<option value=''>- select -</option>");
                    $.each(response.response.data, function (i, v) {
                        $("#course").append("<option value='"+v.course_id+"'>"+v.course_title+"</option>");
                    })
                }
            });
        }


        function GetAmount($obj) {
            // console.log($obj.getAttribute('data-row_id'))
            // var row_id = $obj.getAttribute('data-row_id');
            var treatment_id  =$obj.value;
            console.log(treatment_id)
            $.ajax({
                type: "POST",
                url: '{{route("get_treatment_amount")}}',
                headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                data: {treatment_id:treatment_id},
                success: function (response) {
                    $("#sel_user").empty();
                    $("#sel_user").append("<option value='0'>- select -</option>");
                    $.each(response.response.data, function (i,v) {
                        console.log(v);
                        console.log('Testing');
                        console.log(v.treatment_id);
                        $("#sel_user").append("<option value='Regular' data-num="+v.regular_rate+" >Regular Rate "+v.regular_rate+"</option>");
                        $("#sel_user").append("<option value='Executive' data-num="+v.executive_rate+">Executive Rate "+v.executive_rate+"</option>");
                        $("#sel_user").append("<option value='Fast Track' data-num="+v.fast_track_rate+">Fast Track Rate "+v.fast_track_rate+"</option>");
                        // $('#amount').val(v.regular_rate);
                        $('#rate').val(v.regular_rate);
                        $('#ratees').val(v.regular_rate);
                        $('#exeec').val(v.executive_rate);
                        $('#fasst').val(v.fasst);
                        // $('#rate').val(v.regular_rate);
                        $('#exec').val(v.fast_track_rate);
                        $('#fast').val(v.fast_track_rate);
                        // calculateRowTotal();

                    })

                    console.log(response.response.data.regular_rate);
                    console.log(response.response);
                }
            });
        }

        function calculateRateType($obj) {
            var amount = parseInt($('#ratees').val());
            // var percentage = parseInt($('#percentages_' ).val());
            console.log(amount);
            // var amounts =(amount * percentage)/100;
            // var total=amount - amounts;
            // var total_amount = parseFloat(total);
            $('#amount').val(amount);
            // $('#net').val(amount);
            // calculateTotal()
        }
        function calculateExecutiveRateType($obj) {
            var amount = parseInt($('#exeec').val());
            // var percentage = parseInt($('#percentages_' ).val());
            console.log(amount);
            // var amounts =(amount * percentage)/100;
            // var total=amount - amounts;
            // var total_amount = parseFloat(total);
            $('#amount').val(amount);
            // $('#net').val(amount);
            // calculateTotal()
        }
        function calculateFatRateType($obj) {
            var amount = parseInt($('#fasst').val());
            // var percentage = parseInt($('#percentages_' ).val());
            // console.log(amount);
            // var amounts =(amount * percentage)/100;
            // var total=amount - amounts;
            // var total_amount = parseFloat(total);
            $('#amount').val(amount);
            // $('#net').val(amount);
            // calculateTotal()
        }

        function calculateRowTotal($obj) {
            var amount = parseInt($('#t_amount').val());
            var percentage = parseInt($('#discount' ).val());
            var paid = parseInt($('#paid').val());
            console.log(paid);
            var amounts =(amount * percentage)/100;
            var total = amount - amounts;
            var remainings = total - paid;
            console.log(remainings);
            var total_amount = parseFloat(remainings);
            var t_amount= parseFloat(total);
            $('#net').val(t_amount);
            $('#balance').val(total_amount);
            // calculateTotal()

        }

        function calculateFatRateType($obj) {
            var amount = parseInt($('#fasst').val());
            // var percentage = parseInt($('#percentages_' ).val());
            // console.log(amount);
            // var amounts =(amount * percentage)/100;
            // var total=amount - amounts;
            // var total_amount = parseFloat(total);
            $('#amount').val(amount);

            // calculateTotal()
        }

        function calculateTotalAmount($obj) {
            var amount = parseInt($('#amount').val());
            var qty = parseInt($('#qty' ).val());
            // var paid = parseInt($('#paid').val());
            console.log(paid);
            var amounts =(amount * qty);
            // var total = amount - amounts;
            // var remainings = total - paid;
            // console.log(amounts);
            var total_amount = parseFloat(amounts);
            $('#t_amount').val(total_amount);
            // calculateTotal()
            // $('#net').val(total_amount);
        }

    </script>
@endsection
