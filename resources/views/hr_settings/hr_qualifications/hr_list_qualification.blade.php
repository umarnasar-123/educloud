@extends('layout.main')
@section('title', 'HR Qualification List')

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

        .btn-modern {
            background: var(--primary);
            border: 2px solid var(--primary);
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 500;
            transition: var(--transition);
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .btn-modern:hover {
            background: var(--secondary);
            border-color: var(--secondary);
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
            color: white;
        }

        .btn-modern i {
            font-size: 1.1rem;
        }

        /* Table Card */
        .table-card {
            background: white;
            border-radius: 16px;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            margin-bottom: 30px;
            transition: var(--transition);
        }

        .table-card:hover {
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
        .modern-table-container {
            padding: 25px;
        }

        .dataTables_wrapper {
            padding: 0 !important;
        }

        .dataTables_wrapper .dataTables_filter {
            padding: 0 0 20px 0;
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
            padding: 0 0 20px 0;
        }

        .modern-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        .modern-table thead th {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
            padding: 15px 12px;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 0.5px;
            border: none;
            position: relative;
        }

        .modern-table thead th:first-child {
            border-radius: 8px 0 0 0;
        }

        .modern-table thead th:last-child {
            border-radius: 0 8px 0 0;
        }

        .modern-table tbody td {
            padding: 12px;
            border-bottom: 1px solid #f0f0f0;
            vertical-align: middle;
            transition: var(--transition);
        }

        .modern-table tbody tr {
            transition: var(--transition);
        }

        .modern-table tbody tr:hover {
            background: rgba(67, 97, 238, 0.03);
            transform: translateX(5px);
        }

        .modern-table tbody tr:last-child td {
            border-bottom: none;
        }

        /* Badge Styles */
        .qualification-id {
            background: rgba(67, 97, 238, 0.1);
            color: var(--primary);
            padding: 4px 8px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.85rem;
        }

        .priority-badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 600;
            text-align: center;
            display: inline-block;
            min-width: 30px;
        }

        .priority-high {
            background: rgba(239, 35, 60, 0.1);
            color: var(--danger);
        }

        .priority-medium {
            background: rgba(248, 150, 30, 0.1);
            color: var(--warning);
        }

        .priority-low {
            background: rgba(76, 201, 240, 0.1);
            color: var(--success);
        }

        .btn-action {
            background: rgba(67, 97, 238, 0.1);
            border: 1px solid rgba(67, 97, 238, 0.2);
            color: var(--primary);
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 0.8rem;
            font-weight: 500;
            text-decoration: none;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .btn-action:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-1px);
        }

        .btn-action i {
            font-size: 0.9rem;
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: var(--shadow-sm);
            border-left: 4px solid var(--primary);
            transition: var(--transition);
        }

        .stat-card:hover {
            transform: translateY(-2px);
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

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .modern-table-container {
                padding: 15px;
                overflow-x: auto;
            }

            .modern-table {
                min-width: 800px;
            }
        }

        @media (max-width: 576px) {
            .modern-header {
                padding: 20px;
            }

            .card-header-modern {
                padding: 15px 20px;
            }
        }
    </style>

    <div class="container-fluid py-4">
        <!-- Modern Header Section -->
        <div class="modern-header" data-aos="fade-down">
            <div class="header-content">
                <div class="page-title-section">
                    <h4>HR Qualification List</h4>
                    <p class="page-subtitle">Comprehensive list of all employee qualifications and certifications</p>
                </div>
                <div class="breadcrumb-section">
                    <nav class="modern-breadcrumb">
                        <a href="{{ route('hr-dashboard') }}" class="breadcrumb-item">
                            <i class="material-icons-round">dashboard</i>
                            <span>HR Dashboard</span>
                        </a>
                        <span class="breadcrumb-separator">/</span>
                        <span class="breadcrumb-item active">Qualifications</span>
                    </nav>
                    <a href="{{ route('hr-settings-add-qualification') }}" class="btn-modern">
                        <i class="material-icons-round">add_circle</i>
                        Add New Qualification
                    </a>
                </div>
            </div>
        </div>


        @php

            if (is_array($emp_qualification)) {
                $emp_qualification = collect($emp_qualification);
            }
        @endphp

    <div class="stats-grid" data-aos="fade-up">
    <div class="stat-card">
        {{-- Use Collection's count() method --}}
        <div class="stat-number">{{ $emp_qualification->count() }}</div>
        <div class="stat-label">Total Qualifications</div>
    </div>
    <div class="stat-card">
        {{-- Use Collection's unique() and count() methods --}}
        <div class="stat-number">{{ $emp_qualification->unique('qualification_type')->count() }}</div>
        <div class="stat-label">Qualification Types</div>
    </div>
    <div class="stat-card">
        {{-- Use Collection's max() method --}}
        <div class="stat-number">{{ $emp_qualification->max('years_of_education') }}</div>
        <div class="stat-label">Max Education Years</div>
    </div>
    <div class="stat-card">
        {{-- Use Collection's max() method --}}
        <div class="stat-number">{{ $emp_qualification->max('qualification_priority') }}</div>
        <div class="stat-label">Highest Priority Level</div>
    </div>
</div>

        <!-- Table Card -->
        <div class="table-card" data-aos="fade-up">
            <div class="card-header-modern">
                <div class="card-header-content">
                    <div class="card-header-icon">
                        <i class="material-icons-round">school</i>
                    </div>
                    <div>
                        <h3 class="card-title-modern">Qualifications Master List</h3>
                        <p class="card-subtitle-modern">Manage all qualification types and their properties</p>
                    </div>
                </div>
            </div>

            <div class="card-body-modern">
                <div class="modern-table-container">
                    <table id="qualificationsTable" class="modern-table display">
                        <thead>
                            <tr>
                                <th>S.No</th>
                                <th>Qualification ID</th>
                                <th>Qualification</th>
                                <th>Qualification Type</th>
                                <th>Years Of Education</th>
                                <th>Priority</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($emp_qualification as $key => $val)
                                <tr data-aos="fade-right" data-aos-delay="{{ $key * 50 }}">
                                    <td>
                                        <strong>{{ ++$key }}</strong>
                                    </td>
                                    <td>
                                        <span class="qualification-id">{{ $val->qualification_id }}</span>
                                    </td>
                                    <td>
                                        <strong>{{ $val->qualification }}</strong>
                                    </td>
                                    <td>
                                        <span style="text-transform: capitalize;">{{ $val->qualification_type }}</span>
                                    </td>
                                    <td>
                                        <span style="font-weight: 600; color: var(--primary);">
                                            {{ $val->years_of_education }}
                                        </span>
                                        <small style="color: var(--gray);">years</small>
                                    </td>
                                    <td>
                                        @php
                                            if ($val->qualification_priority >= 8) {
                                                $priorityClass = 'priority-high';
                                            } elseif ($val->qualification_priority >= 5) {
                                                $priorityClass = 'priority-medium';
                                            } else {
                                                $priorityClass = 'priority-low';
                                            }
                                        @endphp
                                        <span class="priority-badge {{ $priorityClass }}">
                                            {{ $val->qualification_priority }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('hr-settings-edit-qualification') }}?id={{ base64_encode($val->qualification_id) }}"
                                            class="btn-action" title="Edit Qualification">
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
            $('#qualificationsTable').DataTable({
                responsive: true,
                dom: '<"top"lf>rt<"bottom"ip><"clear">',
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search qualifications...",
                    lengthMenu: "_MENU_ records per page",
                    info: "Showing _START_ to _END_ of _TOTAL_ qualifications",
                    infoEmpty: "No qualifications found",
                    infoFiltered: "(filtered from _MAX_ total qualifications)"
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
                        targets: 2
                    },
                    {
                        responsivePriority: 3,
                        targets: 1
                    },
                    {
                        responsivePriority: 4,
                        targets: 3
                    },
                    {
                        responsivePriority: 5,
                        targets: 4
                    },
                    {
                        responsivePriority: 6,
                        targets: 5
                    },
                    {
                        responsivePriority: 7,
                        targets: -1
                    }
                ],
                initComplete: function() {
                    // Add custom styling to DataTable elements
                    $('.dataTables_length select').addClass('form-select-modern');
                    $('.dataTables_filter input').addClass('form-control-modern');
                }
            });

            // Add hover effects to table rows
            const tableRows = document.querySelectorAll('#qualificationsTable tbody tr');
            tableRows.forEach(row => {
                row.addEventListener('mouseenter', function() {
                    this.style.transition = 'var(--transition)';
                });
            });
        });
    </script>
@endsection

@section('script')
    <script src="{{ asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>
@endsection
