@extends('layout.main')
@section('title', 'HR Employee Family Details & Insurance Data')

@section('main')
    <!-- Import Google Fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Roboto:wght@300;400;500;700&display=swap"
        rel="stylesheet">
    <!-- Import Material Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">
    <!-- Import Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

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

            --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.12), 0 1px 2px rgba(0, 0, 0, 0.24);
            --shadow-md: 0 4px 6px rgba(0, 0, 0, 0.1), 0 1px 3px rgba(0, 0, 0, 0.08);
            --shadow-lg: 0 10px 25px rgba(0, 0, 0, 0.1), 0 5px 10px rgba(0, 0, 0, 0.05);
            --shadow-xl: 0 20px 40px rgba(0, 0, 0, 0.15), 0 10px 10px rgba(0, 0, 0, 0.05);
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

        .breadcrumb-section {
            display: flex;
            align-items: center;
            gap: 15px;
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
            transition: color 0.3s ease;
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

        .stats-card {
            background: white;
            border-radius: 16px;
            box-shadow: var(--shadow-lg);
            padding: 25px;
            margin-bottom: 30px;
            transition: all 0.3s ease;
        }

        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-xl);
        }

        .stats-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }

        .stats-icon {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .stats-icon i {
            font-size: 24px;
            color: white;
        }

        .stats-title {
            font-size: 1.3rem;
            font-weight: 600;
            color: var(--dark);
            margin: 0;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .stat-item {
            text-align: center;
            padding: 20px;
            background: var(--light);
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .stat-item:hover {
            background: white;
            box-shadow: var(--shadow-md);
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 8px;
        }

        .stat-label {
            font-size: 0.9rem;
            color: var(--gray);
            font-weight: 500;
        }

        .modern-table-container {
            background: white;
            border-radius: 16px;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            margin-bottom: 30px;
        }

        .table-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
            padding: 20px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .table-title {
            font-size: 1.3rem;
            font-weight: 600;
            margin: 0;
        }

        .table-actions {
            display: flex;
            gap: 10px;
        }

        .export-btn {
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: white;
            padding: 8px 16px;
            border-radius: 8px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .export-btn:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-2px);
        }

        .dataTables_wrapper {
            padding: 0 !important;
        }

        .dataTables_wrapper .dataTables_filter {
            padding: 20px 25px 10px 25px;
        }

        .dataTables_wrapper .dataTables_filter input {
            border: 2px solid #e9ecef;
            border-radius: 8px;
            padding: 8px 12px;
            transition: all 0.3s ease;
        }

        .dataTables_wrapper .dataTables_filter input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
        }

        .dataTables_wrapper .dataTables_length {
            padding: 20px 25px 10px 25px;
        }

        .dataTables_wrapper table.dataTable {
            border: none !important;
            margin: 0 !important;
        }

        .dataTables_wrapper table.dataTable thead th {
            background: #f8f9fa;
            border-bottom: 2px solid #e9ecef;
            padding: 15px 12px;
            font-weight: 600;
            color: var(--dark);
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 0.5px;
        }

        .dataTables_wrapper table.dataTable tbody td {
            padding: 12px;
            border-bottom: 1px solid #f0f0f0;
            vertical-align: middle;
        }

        .dataTables_wrapper table.dataTable tbody tr {
            transition: all 0.3s ease;
        }

        .dataTables_wrapper table.dataTable tbody tr:hover {
            background: rgba(67, 97, 238, 0.03);
            transform: translateX(5px);
        }

        .employee-id {
            background: rgba(67, 97, 238, 0.1);
            color: var(--primary);
            padding: 4px 8px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.85rem;
        }

        .relation-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
            text-transform: capitalize;
        }

        .relation-badge.spouse {
            background: rgba(76, 201, 240, 0.1);
            color: #4cc9f0;
        }

        .relation-badge.child {
            background: rgba(247, 37, 133, 0.1);
            color: #f72585;
        }

        .relation-badge.parent {
            background: rgba(248, 150, 30, 0.1);
            color: #f8961e;
        }

        .relation-badge.sibling {
            background: rgba(67, 97, 238, 0.1);
            color: #4361ee;
        }

        .date-cell {
            font-family: 'Roboto', monospace;
            font-size: 0.85rem;
            color: var(--gray);
        }

        .dt-buttons {
            padding: 15px 25px !important;
        }

        .dt-buttons .btn {
            background: white !important;
            border: 2px solid #e9ecef !important;
            color: var(--dark) !important;
            border-radius: 8px !important;
            padding: 8px 16px !important;
            margin-right: 8px !important;
            transition: all 0.3s ease !important;
            font-weight: 500 !important;
        }

        .dt-buttons .btn:hover {
            background: var(--primary) !important;
            border-color: var(--primary) !important;
            color: white !important;
            transform: translateY(-2px);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .table-header {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }

            .table-actions {
                width: 100%;
                justify-content: flex-start;
            }
        }

        /* Animation classes */
        .animate-fade-in {
            animation: fadeIn 0.6s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>

    <div class="container-fluid py-4">
        <!-- Modern Header Section -->
        <div class="modern-header animate-fade-in">
            <div class="header-content">
                <div class="page-title-section">
                    <h4>HR Employee Family Details & Insurance Data</h4>
                    <p class="page-subtitle">Comprehensive view of employee family information and insurance coverage</p>
                </div>
                <div class="breadcrumb-section">
                    <nav class="modern-breadcrumb">
                        <a href="{{ route('dashboard') }}" class="breadcrumb-item">
                            <i class="material-icons-round">home</i>
                            <span>Home</span>
                        </a>
                        <span class="breadcrumb-separator">/</span>
                        <span class="breadcrumb-item active">Family Details</span>
                    </nav>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="stats-card animate-fade-in" data-aos="fade-up">
            <div class="stats-header">
                <div class="stats-icon">
                    <i class="material-icons-round">family_restroom</i>
                </div>
                <h3 class="stats-title">Family Members Overview</h3>
            </div>
            @php
                // Check if $hr_details is an array and convert it to a Collection if necessary
                if (is_array($hr_details)) {
                    $hr_details = collect($hr_details); // The global 'collect()' helper function
                }
            @endphp
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-number">{{ $hr_details->count() }}</div>
                    <div class="stat-label">Total Family Members</div>
                </div>
                <div class="stat-item">
                    {{-- This count is generally safe, as emp_id is usually consistent --}}
                    <div class="stat-number">{{ $hr_details->unique('emp_id')->count() }}</div>
                    <div class="stat-label">Employees Covered</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">
                        {{-- Case-insensitive check for children: child, son, daughter --}}
                        {{ $hr_details->filter(function ($item) {
                                $relation = strtolower($item->relation);
                                return in_array($relation, ['child', 'son', 'daughter']);
                            })->count() }}
                    </div>
                    <div class="stat-label">Children</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">
                        {{-- Case-insensitive check for spouse: spouse, wife, husband --}}
                        {{ $hr_details->filter(function ($item) {
                                $relation = strtolower($item->relation);
                                return in_array($relation, ['spouse', 'wife', 'husband']);
                            })->count() }}
                    </div>
                    <div class="stat-label">Spouses</div>
                </div>
            </div>
        </div>

        <!-- Data Table Section -->
        <div class="modern-table-container animate-fade-in" data-aos="fade-up">
            <div class="table-header">
                <h3 class="table-title">Employee Family Details</h3>
                <div class="table-actions">
                    <button class="export-btn" onclick="exportTable('excel')">
                        <i class="material-icons-round">download</i>
                        Export Data
                    </button>
                </div>
            </div>

            <div class="table-responsive">
                <table id="familyDetailsTable" class="display nowrap table table-hover" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th>S.NO</th>
                            <th>Employee ID</th>
                            <th>Name</th>
                            <th>Relation</th>
                            <th>Date of Birth</th>
                            <th>Created Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($hr_details as $key => $val)
                            <tr>
                                <td>{{ ++$key }}</td>
                                <td>
                                    <span class="employee-id">{{ $val->emp_id }}</span>
                                </td>
                                <td>
                                    <strong>{{ $val->name }}</strong>
                                </td>
                                <td>
                                    @php
                                        $lowerRelation = strtolower($val->relation);
                                        $relationClass = 'default'; // Set a default value

                                        switch ($lowerRelation) {
                                            case 'spouse':
                                            case 'wife':
                                            case 'husband':
                                                $relationClass = 'spouse';
                                                break;
                                            case 'child':
                                            case 'son':
                                            case 'daughter':
                                                $relationClass = 'child';
                                                break;
                                            case 'father':
                                            case 'mother':
                                                $relationClass = 'parent';
                                                break;
                                            case 'brother':
                                            case 'sister':
                                                $relationClass = 'sibling';
                                                break;
                                            default:
                                                $relationClass = 'spouse'; // Your original default was 'spouse'
                                                break;
                                        }
                                    @endphp
                                    <span class="relation-badge {{ $relationClass }}">
                                        {{ $val->relation }}
                                    </span>
                                </td>
                                <td class="date-cell">
                                    {{ date('d-M-Y', strtotime($val->dob)) }}
                                </td>
                                <td class="date-cell">
                                    {{ date('d-M-Y H:i:s A', strtotime($val->created_at)) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            AOS.init({
                duration: 800,
                easing: 'ease-in-out',
                once: true
            });

            // Initialize DataTable with enhanced options
            $('#familyDetailsTable').DataTable({
                responsive: true,
                dom: '<"top"lfB>rt<"bottom"ip><"clear">',
                buttons: [{
                        extend: 'copy',
                        className: 'btn btn-outline-primary',
                        text: '<i class="material-icons-round">content_copy</i> Copy'
                    },
                    {
                        extend: 'csv',
                        className: 'btn btn-outline-primary',
                        text: '<i class="material-icons-round">description</i> CSV'
                    },
                    {
                        extend: 'excel',
                        className: 'btn btn-outline-primary',
                        text: '<i class="material-icons-round">table_view</i> Excel'
                    },
                    {
                        extend: 'pdf',
                        className: 'btn btn-outline-primary',
                        text: '<i class="material-icons-round">picture_as_pdf</i> PDF'
                    },
                    {
                        extend: 'print',
                        className: 'btn btn-outline-primary',
                        text: '<i class="material-icons-round">print</i> Print'
                    }
                ],
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search family members...",
                    lengthMenu: "_MENU_ records per page",
                    info: "Showing _START_ to _END_ of _TOTAL_ family members",
                    infoEmpty: "No family members found",
                    infoFiltered: "(filtered from _MAX_ total members)"
                },
                pageLength: 25,
                order: [
                    [0, 'asc']
                ],
                columnDefs: [{
                        responsivePriority: 1,
                        targets: 0
                    },
                    {
                        responsivePriority: 2,
                        targets: 1
                    },
                    {
                        responsivePriority: 3,
                        targets: 2
                    },
                    {
                        responsivePriority: 4,
                        targets: 3
                    }
                ]
            });

            // Add custom styling to DataTable buttons
            $('.dt-buttons .btn').addClass('modern-btn');
        });

        function exportTable(format) {
            // Trigger the appropriate DataTable export
            const table = $('#familyDetailsTable').DataTable();
            switch (format) {
                case 'excel':
                    table.button('.buttons-excel').trigger();
                    break;
                case 'pdf':
                    table.button('.buttons-pdf').trigger();
                    break;
                case 'csv':
                    table.button('.buttons-csv').trigger();
                    break;
                default:
                    table.button('.buttons-excel').trigger();
            }
        }
    </script>
@endsection

@section('script')
    <script src="{{ asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>

    <!-- Export functionality -->
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
@endsection
