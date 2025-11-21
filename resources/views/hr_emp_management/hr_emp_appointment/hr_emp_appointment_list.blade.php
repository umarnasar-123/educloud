@extends('layout.main')
@section('title', 'HR Appointment Titles List')

@section('main')
<!-- Import Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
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

        --shadow-sm: 0 1px 3px rgba(0,0,0,0.12), 0 1px 2px rgba(0,0,0,0.24);
        --shadow-md: 0 4px 6px rgba(0,0,0,0.1), 0 1px 3px rgba(0,0,0,0.08);
        --shadow-lg: 0 10px 25px rgba(0,0,0,0.1), 0 5px 10px rgba(0,0,0,0.05);
        --shadow-xl: 0 20px 40px rgba(0,0,0,0.15), 0 10px 10px rgba(0,0,0,0.05);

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

    /* Data Table Container */
    .data-table-container {
        background: white;
        border-radius: 16px;
        box-shadow: var(--shadow-lg);
        overflow: hidden;
        margin-bottom: 30px;
        transition: var(--transition);
    }

    .data-table-container:hover {
        box-shadow: var(--shadow-xl);
    }

    .table-header-modern {
        background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        color: white;
        padding: 20px 25px;
        position: relative;
    }

    .table-header-content {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .table-header-icon {
        width: 40px;
        height: 40px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .table-header-icon i {
        font-size: 20px;
        color: white;
    }

    .table-title-modern {
        font-size: 1.4rem;
        font-weight: 600;
        margin: 0;
    }

    .table-subtitle-modern {
        font-size: 0.9rem;
        opacity: 0.9;
        margin: 4px 0 0 0;
    }

    .table-body-modern {
        padding: 0;
    }

    /* Modern DataTable Styles */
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
        transition: var(--transition);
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
        transition: var(--transition);
    }

    .dataTables_wrapper table.dataTable tbody tr {
        transition: var(--transition);
    }

    .dataTables_wrapper table.dataTable tbody tr:hover {
        background: rgba(67, 97, 238, 0.03);
        transform: translateX(5px);
    }

    .dataTables_wrapper table.dataTable tbody tr:hover td {
        background: transparent;
    }

    .appointment-id {
        background: rgba(67, 97, 238, 0.1);
        color: var(--primary);
        padding: 4px 8px;
        border-radius: 6px;
        font-weight: 600;
        font-size: 0.85rem;
        display: inline-block;
    }

    .appointment-name {
        font-weight: 500;
        color: var(--dark);
    }

    .action-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: var(--success);
        color: white;
        padding: 6px 12px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 0.85rem;
        font-weight: 500;
        transition: var(--transition);
        border: none;
    }

    .action-btn:hover {
        background: var(--primary);
        transform: translateY(-2px);
        box-shadow: var(--shadow-sm);
        color: white;
        text-decoration: none;
    }

    .action-btn i {
        font-size: 0.9rem;
    }

    /* Badge Styles */
    .badge-modern {
        padding: 4px 8px;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
    }

    .badge-primary { background: var(--primary); color: white; }
    .badge-success { background: var(--success); color: white; }

    /* Animation Classes */
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes slideIn {
        from { opacity: 0; transform: translateX(-20px); }
        to { opacity: 1; transform: translateX(0); }
    }

    .animate-fade-in {
        animation: fadeIn 0.6s ease-out;
    }

    .animate-slide-in {
        animation: slideIn 0.6s ease-out;
    }

    /* Statistics Card */
    .stats-card {
        background: white;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: var(--shadow-sm);
        border-left: 4px solid var(--success);
    }

    .stats-number {
        font-size: 2rem;
        font-weight: 700;
        color: var(--primary);
        margin-bottom: 5px;
    }

    .stats-label {
        font-size: 0.9rem;
        color: var(--gray);
        font-weight: 500;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .header-content {
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
        }

        .btn-modern {
            width: 100%;
            justify-content: center;
        }

        .dataTables_wrapper .dataTables_filter,
        .dataTables_wrapper .dataTables_length {
            padding: 15px 20px 10px 20px;
        }
    }

    @media (max-width: 576px) {
        .modern-header {
            padding: 20px;
        }

        .table-header-modern {
            padding: 15px 20px;
        }

        .table-title-modern {
            font-size: 1.2rem;
        }
    }
</style>

<div class="container-fluid py-4">
    <!-- Modern Header Section -->
    <div class="modern-header" data-aos="fade-down">
        <div class="header-content">
            <div class="page-title-section">
                <h4>HR Appointment Titles List</h4>
                <p class="page-subtitle">Manage and view all appointment titles in the system</p>
            </div>
            <div class="breadcrumb-section">
                <nav class="modern-breadcrumb">
                    <a href="{{ route('hr-dashboard') }}" class="breadcrumb-item">
                        <i class="material-icons-round">dashboard</i>
                        <span>HR Dashboard</span>
                    </a>
                    <span class="breadcrumb-separator">/</span>
                    <span class="breadcrumb-item active">Appointment Titles</span>
                </nav>
                {{-- <a href="{{ route('hr-emp-management-title-add') }}" class="btn-modern">
                    <i class="material-icons-round">add_circle</i>
                    Add New Appointment Title
                </a> --}}
            </div>
        </div>
    </div>
@php
    $emp_appointment_nature = collect($emp_appointment_nature);
@endphp
    <!-- Statistics Overview -->
    <div class="row" data-aos="fade-up">
        <div class="col-md-3">
            <div class="stats-card">
                <div class="stats-number">{{ $emp_appointment_nature->count() }}</div>
                <div class="stats-label">Total Appointment Titles</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <div class="stats-number">{{ $emp_appointment_nature->unique('appointment_nature_id')->count() }}</div>
                <div class="stats-label">Unique Titles</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <div class="stats-number">{{ $emp_appointment_nature->count() }}</div>
                <div class="stats-label">Active Titles</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <div class="stats-number">0</div>
                <div class="stats-label">Recently Added</div>
            </div>
        </div>
    </div>

    <!-- Data Table Section -->
    <div class="data-table-container" data-aos="fade-up">
        <div class="table-header-modern">
            <div class="table-header-content">
                <div class="table-header-icon">
                    <i class="material-icons-round">list_alt</i>
                </div>
                <div>
                    <h3 class="table-title-modern">Appointment Titles List</h3>
                    <p class="table-subtitle-modern">Complete list of all appointment titles with management options</p>
                </div>
            </div>
        </div>

        <div class="table-body-modern">
            <div class="table-responsive">
                <table id="appointmentTitlesTable" class="display nowrap table table-hover" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th>S.No</th>
                            <th>Appointment Nature ID</th>
                            <th>Appointment Nature</th>
                            {{-- <th>Actions</th> --}}
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($emp_appointment_nature as $key => $val)
                        <tr data-aos="fade-right" data-aos-delay="{{ $key * 50 }}">
                            <td>
                                <span class="badge-modern badge-primary">{{ ++$key }}</span>
                            </td>
                            <td>
                                <span class="appointment-id">{{ $val->appointment_nature_id }}</span>
                            </td>
                            <td>
                                <span class="appointment-name">{{ $val->appointment_nature }}</span>
                            </td>
                            {{-- <td>
                                <a href="{{ route('hr-emp-management-title-edit') }}?id={{ $val->appointment_nature_id }}"
                                   class="action-btn"
                                   title="Update Appointment Title">
                                    <i class="material-icons-round">edit</i>
                                    Update
                                </a>
                            </td> --}}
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
        $('#appointmentTitlesTable').DataTable({
            responsive: true,
            dom: '<"top"lf>rt<"bottom"ip><"clear">',
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search appointment titles...",
                lengthMenu: "_MENU_ records per page",
                info: "Showing _START_ to _END_ of _TOTAL_ appointment titles",
                infoEmpty: "No appointment titles found",
                infoFiltered: "(filtered from _MAX_ total titles)"
            },
            pageLength: 25,
            order: [[0, 'asc']],
            columnDefs: [
                { responsivePriority: 1, targets: 0 },
                { responsivePriority: 2, targets: 1 },
                { responsivePriority: 3, targets: 2 },
                { responsivePriority: 4, targets: 3 }
            ],
            initComplete: function() {
                // Add custom styling after table initialization
                this.api().columns().every(function() {
                    var column = this;
                    // Add any additional column-specific functionality here
                });
            }
        });

        // Add hover effects to table rows
        const tableRows = document.querySelectorAll('#appointmentTitlesTable tbody tr');
        tableRows.forEach(row => {
            row.addEventListener('mouseenter', function() {
                this.style.transform = 'translateX(8px)';
            });

            row.addEventListener('mouseleave', function() {
                this.style.transform = 'translateX(0)';
            });
        });

        // Enhanced search functionality
        const searchInput = document.querySelector('.dataTables_filter input');
        if (searchInput) {
            searchInput.addEventListener('focus', function() {
                this.parentElement.style.transform = 'translateY(-2px)';
            });

            searchInput.addEventListener('blur', function() {
                this.parentElement.style.transform = 'translateY(0)';
            });
        }
    });
</script>
@endsection

@section('script')
<script src="{{ asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>
@endsection
