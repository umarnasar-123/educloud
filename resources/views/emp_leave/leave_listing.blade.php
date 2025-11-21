@extends('layout.main')
@section('title', 'Leave Listing')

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

        .btn-success {
            background: linear-gradient(135deg, var(--success) 0%, #3aafd9 100%);
            border: none;
            border-radius: 8px;
            padding: 0.6rem 1.2rem;
            font-weight: 600;
            transition: var(--transition);
            box-shadow: 0 4px 8px rgba(76, 201, 240, 0.3);
        }

        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(76, 201, 240, 0.4);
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

        /* Table Styles */
        .table-responsive {
            border-radius: 12px;
            overflow: auto;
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

        /* Status Badges */
        .badge {
            padding: 0.5rem 0.8rem;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.8rem;
            display: inline-block;
            margin: 0.2rem 0;
        }

        .badge-pending {
            background: linear-gradient(135deg, var(--warning) 0%, #e57c04 100%);
            color: white;
        }

        .badge-approved {
            background: linear-gradient(135deg, var(--success) 0%, #3aafd9 100%);
            color: white;
        }

        .badge-rejected {
            background: linear-gradient(135deg, var(--danger) 0%, #d91a3a 100%);
            color: white;
        }

        .badge-default {
            background: #f8f9fa;
            color: var(--gray);
            border: 1px solid #dee2e6;
        }

        /* Approval Levels */
        .approval-level {
            text-align: center;
            min-width: 120px;
        }

        .approver-name {
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
            color: var(--dark);
        }

        .approval-date {
            font-size: 0.8rem;
            color: var(--gray);
            margin-top: 0.3rem;
        }

        /* File Link */
        .file-link {
            color: var(--primary);
            text-decoration: none;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .file-link:hover {
            color: var(--secondary);
            text-decoration: underline;
            transform: translateX(3px);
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
            background: var(--primary);
            border: none;
        }

        .dt-buttons .btn:hover {
            transform: translateY(-2px);
            background: var(--secondary);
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
                display: flex;
                flex-wrap: wrap;
            }

            .dt-buttons .btn {
                margin-bottom: 0.5rem;
                flex: 1;
                min-width: 120px;
            }

            .approval-level {
                min-width: 100px;
            }
        }

        /* Empty state */
        .no-leaves-message {
            text-align: center;
            padding: 3rem;
            color: var(--gray);
        }

        .no-leaves-message i {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: #dee2e6;
        }

        /* Leave ID styling */
        .leave-id {
            font-weight: 600;
            color: var(--primary);
        }

        /* Highlight current user's leaves */
        .current-user-leave {
            background-color: rgba(76, 201, 240, 0.05);
        }

        .current-user-leave:hover {
            background-color: rgba(76, 201, 240, 0.1);
        }

        i.fas.fa-copy.me-2 {
            margin-right: 7px !important;
        }

        i.fas.fa-file-csv.me-2 {
            margin-right: 7px !important;
        }

        i.fas.fa-file-excel.me-2 {
            margin-right: 7px !important;
        }

        i.fas.fa-file-pdf.me-2 {
            margin-right: 7px !important;
        }

        i.fas.fa-print.me-2 {
            margin-right: 7px !important;
        }

        i.fa.fa-plus-circle.me-2 {
            margin-right: 7px !important;
        }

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
    </style>



    <div class="container-fluid py-4">
        <header class="dashboard-header" role="banner">
            <h1>Employee Leave Lisiting</h1>
            <p>View the status and details of all your leave requests. Track approvals at each authorization level and
                access supporting documents.</p>
        </header>

        <div class="row animate-fade-in delay-1">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="card-title">
                            <h3 class="text-themecolor">
                                <i class="fas fa-calendar-alt me-2" style="margin-right: 8px"></i>Leave Listing
                            </h3>

                        </div>

                        <div class="table-responsive">
                            <table id="leaveListingTable" class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Leave ID</th>
                                        <th>Emp ID</th>
                                        <th>Start Date</th>
                                        <th>End Date</th>
                                        <th>Days</th>
                                        <th>Leave Type</th>
                                        <th>Category</th>
                                        <th>Reason</th>
                                        <th>Level 1</th>
                                        <th>Level 2</th>
                                        <th>Level 3</th>
                                        <th>Level 4</th>
                                        <th>Level 5</th>
                                        <th>Files</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $hr_leve_controller = new \App\Http\Controllers\HrAllLeavesController();
                                    ?>
                                    @foreach ($user_leaves as $row)
                                        <?php
                                        $level_1_auth = $hr_leve_controller->get_approval_authority($row->emp_id, 1);
                                        $level_2_auth = $hr_leve_controller->get_approval_authority($row->emp_id, 2);
                                        $level_3_auth = $hr_leve_controller->get_approval_authority($row->emp_id, 3);
                                        $level_4_auth = $hr_leve_controller->get_approval_authority($row->emp_id, 4);
                                        $level_5_auth = $hr_leve_controller->get_approval_authority($row->emp_id, 5);
                                        $level_6_auth = $hr_leve_controller->get_approval_authority($row->emp_id, 6);
                                        ?>
                                        <tr class="animate-slide-up" style="animation-delay: {{ $loop->index * 0.05 }}s">
                                            <td><span class="leave-id">#{{ $row->id }}</span></td>
                                            <td>{{ $row->emp_id }}</td>
                                            <td>{{ Carbon\Carbon::parse($row->start_date)->format('d-m-Y') }}</td>
                                            <td>{{ Carbon\Carbon::parse($row->end_date)->format('d-m-Y') }}</td>
                                            <td><strong>{{ $row->total_days }}</strong> day(s)</td>
                                            <td>{{ $row->leave_type }}</td>
                                            <td>{{ $row->leave_name }}</td>
                                            <td>{{ Str::limit($row->reason, 20) }}</td>

                                            <!-- Level 1 -->
                                            <td class="approval-level">
                                                @if ($level_1_auth != 'NA')
                                                    <div class="approver-name">
                                                        {{ $level_1_auth == 'Fatima' ? 'HR' : $level_1_auth }}
                                                    </div>
                                                    @if ($row->level1 == 'P')
                                                        <span class="badge badge-pending">Pending</span>
                                                    @elseif($row->level1 == 'A')
                                                        <span class="badge badge-approved">Approved</span>
                                                        <div class="approval-date">
                                                            on {{ date('d-M-Y', strtotime($row->level1_approval_date)) }}
                                                        </div>
                                                    @elseif($row->level1 == 'R')
                                                        <span class="badge badge-rejected">Rejected</span>
                                                    @endif
                                                @else
                                                    <span class="badge badge-default">N/A</span>
                                                @endif
                                            </td>

                                            <!-- Level 2 -->
                                            <td class="approval-level">
                                                @if ($level_2_auth != 'NA')
                                                    <div class="approver-name">
                                                        {{ $level_2_auth == 'Fatima' ? 'HR' : $level_2_auth }}
                                                    </div>
                                                    @if ($row->level2 == 'P')
                                                        <span class="badge badge-pending">Pending</span>
                                                    @elseif($row->level2 == 'A')
                                                        <span class="badge badge-approved">Approved</span>
                                                        <div class="approval-date">
                                                            on {{ date('d-M-Y', strtotime($row->level2_approval_date)) }}
                                                        </div>
                                                    @elseif($row->level2 == 'R')
                                                        <span class="badge badge-rejected">Rejected</span>
                                                    @endif
                                                @else
                                                    <span class="badge badge-default">N/A</span>
                                                @endif
                                            </td>

                                            <!-- Level 3 -->
                                            <td class="approval-level">
                                                @if ($level_3_auth != 'NA')
                                                    <div class="approver-name">
                                                        {{ $level_3_auth == 'Fatima' ? 'HR' : $level_3_auth }}
                                                    </div>
                                                    @if ($row->level3 == 'P')
                                                        <span class="badge badge-pending">Pending</span>
                                                    @elseif($row->level3 == 'A')
                                                        <span class="badge badge-approved">Approved</span>
                                                        <div class="approval-date">
                                                            on {{ date('d-M-Y', strtotime($row->level3_approval_date)) }}
                                                        </div>
                                                    @elseif($row->level3 == 'R')
                                                        <span class="badge badge-rejected">Rejected</span>
                                                    @endif
                                                @else
                                                    <span class="badge badge-default">N/A</span>
                                                @endif
                                            </td>

                                            <!-- Level 4 -->
                                            <td class="approval-level">
                                                @if ($level_4_auth != 'NA')
                                                    <div class="approver-name">
                                                        {{ $level_4_auth == 'Fatima' ? 'HR' : $level_4_auth }}
                                                    </div>
                                                    @if ($row->level4 == 'P')
                                                        <span class="badge badge-pending">Pending</span>
                                                    @elseif($row->level4 == 'A')
                                                        <span class="badge badge-approved">Approved</span>
                                                        <div class="approval-date">
                                                            on {{ date('d-M-Y', strtotime($row->level4_approval_date)) }}
                                                        </div>
                                                    @elseif($row->level4 == 'R')
                                                        <span class="badge badge-rejected">Rejected</span>
                                                    @endif
                                                @else
                                                    <span class="badge badge-default">N/A</span>
                                                @endif
                                            </td>

                                            <!-- Level 5 -->
                                            <td class="approval-level">
                                                @if ($level_5_auth != 'NA')
                                                    <div class="approver-name">
                                                        {{ $level_5_auth == 'Fatima' ? 'HR' : $level_5_auth }}
                                                    </div>
                                                    @if ($row->level5 == 'P')
                                                        <span class="badge badge-pending">Pending</span>
                                                    @elseif($row->level5 == 'A')
                                                        <span class="badge badge-approved">Approved</span>
                                                        <div class="approval-date">
                                                            on {{ date('d-M-Y', strtotime($row->level5_approval_date)) }}
                                                        </div>
                                                    @elseif($row->level5 == 'R')
                                                        <span class="badge badge-rejected">Rejected</span>
                                                    @endif
                                                @else
                                                    <span class="badge badge-default">N/A</span>
                                                @endif
                                            </td>

                                            <!-- Files -->
                                            <td>
                                                @if ($row->od_files != null)
                                                    <a href="{{ url('/') }}/public/official_duty_document/{{ $row->od_files }}"
                                                        target="_blank" class="file-link">
                                                        <i class="fas fa-file-alt"></i>
                                                        View File
                                                    </a>
                                                @else
                                                    -
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach

                                    @if (count($user_leaves) == 0)
                                        <tr>
                                            <td colspan="14" class="no-leaves-message">
                                                <i class="fas fa-inbox"></i>
                                                <h4>No Leave Records Found</h4>
                                                <p>You haven't applied for any leaves yet.</p>
                                                <a href="{{ route('add-leave') }}" class="btn btn-success mt-2">
                                                    <i class="fa fa-plus-circle me-2"></i> Apply for Leave
                                                </a>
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
            $('#leaveListingTable').DataTable({
                responsive: true,
                dom: 'Bfrtip',
                buttons: [{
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
                    searchPlaceholder: "Search leaves...",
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
                order: [
                    [0, 'desc']
                ], // Default sort by leave ID descending
                pageLength: 10,
                lengthMenu: [
                    [5, 10, 25, 50, -1],
                    [5, 10, 25, 50, "All"]
                ],
                columnDefs: [{
                        responsivePriority: 1,
                        targets: 0
                    }, // Leave ID
                    {
                        responsivePriority: 2,
                        targets: 1
                    }, // Emp ID
                    {
                        responsivePriority: 3,
                        targets: 2
                    }, // Start Date
                    {
                        responsivePriority: 4,
                        targets: 3
                    }, // End Date
                    {
                        responsivePriority: 5,
                        targets: 8
                    }, // Level 1
                    {
                        responsivePriority: 6,
                        targets: 9
                    }, // Level 2
                    {
                        responsivePriority: 7,
                        targets: -1
                    } // Files
                ]
            });

            $('.dt-buttons').append(
                '<a href="{{ route('add-leave') }}" class="btn btn-success"><i class="fa fa-plus-circle me-2"></i>Apply Leave</a>'
                );

            // Add hover effect to table rows
            $('#leaveListingTable tbody').on('mouseenter', 'tr', function() {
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
    </script>
@endsection
