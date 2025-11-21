@extends('layout.main')
@section('title', 'HR All Designations')

@section('main')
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

            --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            --transition-fast: all 0.15s ease-in-out;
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

        .add-designation-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            background: var(--primary);
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            transition: var(--transition);
            border: 2px solid var(--primary);
        }

        .add-designation-btn:hover {
            background: var(--secondary);
            border-color: var(--secondary);
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
            color: white;
        }

        .add-designation-btn i {
            font-size: 1.1rem;
        }

        /* Designations Table Card */
        .designations-card {
            background: white;
            border-radius: 16px;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            margin-bottom: 30px;
            transition: var(--transition);
        }

        .designations-card:hover {
            box-shadow: var(--shadow-xl);
        }

        .card-header-modern {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 20px 25px;
            position: relative;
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
        }

        .card-header-icon i {
            font-size: 20px;
            color: white;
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
            padding: 0;
        }

        /* Modern Table Styles */
        .table-modern {
            width: 100%;
            border-collapse: collapse;
        }

        .table-modern thead {
            background: #f8f9fa;
        }

        .table-modern thead th {
            padding: 15px 12px;
            font-weight: 600;
            color: var(--dark);
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #e9ecef;
            text-align: left;
        }

        .table-modern tbody td {
            padding: 12px;
            border-bottom: 1px solid #f0f0f0;
            vertical-align: middle;
            transition: var(--transition);
        }

        .table-modern tbody tr {
            transition: var(--transition);
        }

        .table-modern tbody tr:hover {
            background: rgba(67, 97, 238, 0.03);
            transform: translateX(5px);
        }

        .table-modern tbody tr:last-child td {
            border-bottom: none;
        }

        /* Designation ID Badge */
        .designation-id {
            background: rgba(67, 97, 238, 0.1);
            color: var(--primary);
            padding: 4px 8px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.85rem;
            font-family: 'Roboto', monospace;
        }

        /* Designation Type Badge */
        .designation-type-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
            text-transform: capitalize;
        }

    

        .designation-type-badge {
            background: rgba(67, 97, 238, 0.1);
            color: var(--primary);
        }

        /* Update Button */
        .update-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: var(--primary);
            color: white;
            padding: 6px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 500;
            transition: var(--transition);
            border: 1px solid var(--primary);
        }

        .update-btn:hover {
            background: var(--secondary);
            border-color: var(--secondary);
            transform: translateY(-2px);
            box-shadow: var(--shadow-sm);
            color: white;
        }

        .update-btn i {
            font-size: 0.9rem;
        }

        /* Date Styling */
        .date-cell {
            font-family: 'Roboto', monospace;
            font-size: 0.85rem;
            color: var(--gray);
        }

        /* DataTable Customization */
        .dataTables_wrapper {
            padding: 25px !important;
        }

        .dataTables_wrapper .dataTables_filter {
            margin-bottom: 20px;
        }

        .dataTables_wrapper .dataTables_filter input {
            border: 2px solid #e9ecef;
            border-radius: 8px;
            padding: 8px 12px;
            transition: var(--transition);
        }

        .dataTables_wrapper .dataTables_filter input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
        }

        .dataTables_wrapper .dataTables_length {
            margin-bottom: 20px;
        }

        .dataTables_wrapper .dataTables_length select {
            border: 2px solid #e9ecef;
            border-radius: 8px;
            padding: 6px 12px;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button {
            border: 1px solid #e9ecef !important;
            border-radius: 6px !important;
            margin: 0 2px !important;
            transition: var(--transition) !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: var(--primary) !important;
            border-color: var(--primary) !important;
            color: white !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background: var(--primary-light) !important;
            border-color: var(--primary-light) !important;
            color: white !important;
        }

        /* Statistics Cards */
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
            border-left: 4px solid var(--primary);
        }

        .stat-card:hover {
            transform: translateY(-3px);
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

        /* Animation Classes */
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

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .animate-fade-in {
            animation: fadeIn 0.6s ease-out;
        }

        .animate-slide-in {
            animation: slideIn 0.6s ease-out;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .stats-container {
                grid-template-columns: 1fr 1fr;
            }

            .table-modern {
                font-size: 0.9rem;
            }

            .table-modern thead th,
            .table-modern tbody td {
                padding: 8px 6px;
            }
        }

        @media (max-width: 576px) {
            .modern-header {
                padding: 20px;
            }

            .stats-container {
                grid-template-columns: 1fr;
            }

            .card-header-modern {
                padding: 15px 20px;
            }

            .dataTables_wrapper {
                padding: 15px !important;
            }
        }
    </style>

    <div class="container-fluid py-4">
        <!-- Modern Header Section -->
        <div class="modern-header" data-aos="fade-down">
            <div class="header-content">
                <div class="page-title-section">
                    <h4>HR All Designations</h4>
                    <p class="page-subtitle">Comprehensive list of all employee designations and their types</p>
                </div>
                <div class="breadcrumb-section">
                    <nav class="modern-breadcrumb">
                        <a href="{{ route('hr-dashboard') }}" class="breadcrumb-item">
                            <i class="material-icons-round">dashboard</i>
                            <span>HR Dashboard</span>
                        </a>
                        <span class="breadcrumb-separator">/</span>
                        <span class="breadcrumb-item active">All Designations</span>
                    </nav>
                    <a href="{{ route('hr-settings-add-desig') }}" class="add-designation-btn">
                        <i class="material-icons-round">add_circle</i>
                        Add New Designation
                    </a>
                </div>
            </div>
        </div>
        <!-- Statistics Cards -->
        @php
            // Check if $designation is an array and convert it to a Collection if necessary
            if (is_array($designation)) {
                $designation = collect($designation);
            }
        @endphp

        <div class="stats-container" data-aos="fade-up">
            <div class="stat-card">
                {{-- Now safe to use count() --}}
                <div class="stat-number">{{ $designation->count() }}</div>
                <div class="stat-label">Total Designations</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">{{ $designation->unique('designation_type')->count() }}</div>
                <div class="stat-label">Designation Types</div>
            </div>
            <div class="stat-card">
                {{-- 💡 Important: Use a case-insensitive check to avoid counting issues --}}
                <div class="stat-number">
                    {{ $designation->filter(function ($item) {
                            return strtolower($item->designation_type) === 'permanent';
                        })->count() }}
                </div>
                <div class="stat-label">Permanent</div>
            </div>
            <div class="stat-card">
                {{-- Case-insensitive check for contractual --}}
                <div class="stat-number">
                    {{ $designation->filter(function ($item) {
                            return strtolower($item->designation_type) === 'contractual';
                        })->count() }}
                </div>
                <div class="stat-label">Contractual</div>
            </div>
        </div>
        <!-- Designations Table Card -->
        <div class="designations-card" data-aos="fade-up">
            <div class="card-header-modern">
                <div class="card-header-content">
                    <div class="card-header-icon">
                        <i class="material-icons-round">badge</i>
                    </div>
                    <div>
                        <h3 class="card-title-modern">Designations List</h3>
                        <p class="card-subtitle-modern">Complete directory of all employee designations</p>
                    </div>
                </div>
            </div>

            <div class="card-body-modern">
                <div class="table-responsive">
                    <table id="designationsTable" class="table-modern">
                        <thead>
                            <tr>
                                <th>S.No</th>
                                <th>Designation ID</th>
                                <th>Designation</th>
                                <th>Designation Type</th>
                                <th>Created Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($designation as $key => $val)
                                <tr data-aos="fade-right" data-aos-delay="{{ $key * 50 }}">
                                    <td>
                                        <strong>{{ ++$key }}</strong>
                                    </td>
                                    <td>
                                        <span class="designation-id">{{ $val->designation_id }}</span>
                                    </td>
                                    <td>
                                        <strong>{{ $val->designation }}</strong>
                                    </td>
                                    <td>
                                        {{-- @php
                                            $lowerType = strtolower($val->designation_type);
                                            $typeClass = 'regular'; // Set the default value first

                                            switch ($lowerType) {
                                                case 'permanent':
                                                    $typeClass = 'permanent';
                                                    break;
                                                case 'adoc':
                                                    $typeClass = 'permanent';
                                                    break;
                                                case 'contractual':
                                                    $typeClass = 'contractual';
                                                    break;
                                                case 'temporary':
                                                    $typeClass = 'temporary';
                                                    break;
                                                case 'regular':
                                                    $typeClass = 'regular';
                                                    break;
                                                default:
                                                    $typeClass = 'regular'; // Default case
                                                    break;
                                            }
                                        @endphp --}}
                                        <span class="designation-type-badge">
                                            {{ $val->designation_type }}
                                        </span>
                                    </td>
                                    <td class="date-cell">
                                        {{ $val->created_date }}
                                    </td>
                                    <td>
                                        <a href="{{ route('hr-settings-edit-desig') }}?id={{ base64_encode($val->designation_id) }}"
                                            class="update-btn" title="Edit Designation">
                                            <i class="material-icons-round">edit</i>
                                            Update
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Initialize AOS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            AOS.init({
                duration: 800,
                easing: 'ease-in-out',
                once: true
            });

            // Initialize DataTable with enhanced options
            $('#designationsTable').DataTable({
                responsive: true,
                dom: '<"top"lf>rt<"bottom"ip><"clear">',
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search designations...",
                    lengthMenu: "_MENU_ records per page",
                    info: "Showing _START_ to _END_ of _TOTAL_ designations",
                    infoEmpty: "No designations found",
                    infoFiltered: "(filtered from _MAX_ total designations)"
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
                    },
                    {
                        responsivePriority: 5,
                        targets: -1
                    }
                ]
            });
        });
    </script>
@endsection

@section('script')
    <script src="{{ asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>
@endsection
