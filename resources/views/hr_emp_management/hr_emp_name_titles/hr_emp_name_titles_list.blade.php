@extends('layout.main')
@section('title', 'HR Name Titles List')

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

    /* Data Table Card */
    .data-table-card {
        background: white;
        border-radius: 16px;
        box-shadow: var(--shadow-lg);
        overflow: hidden;
        margin-bottom: 30px;
        transition: var(--transition);
    }

    .data-table-card:hover {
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
        justify-content: space-between;
    }

    .card-title-section {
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
    .modern-table {
        width: 100%;
        border-collapse: collapse;
    }

    .modern-table thead th {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        color: var(--dark);
        font-weight: 600;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 15px 12px;
        border-bottom: 2px solid var(--primary);
        text-align: left;
    }

    .modern-table tbody tr {
        transition: var(--transition);
        border-bottom: 1px solid #f0f0f0;
    }

    .modern-table tbody tr:hover {
        background: rgba(67, 97, 238, 0.03);
        transform: translateX(5px);
    }

    .modern-table tbody td {
        padding: 12px;
        color: var(--dark);
        font-size: 0.9rem;
    }

    .modern-table tbody tr:last-child {
        border-bottom: none;
    }

    /* Status Badges */
    .id-badge {
        background: rgba(67, 97, 238, 0.1);
        color: var(--primary);
        padding: 4px 8px;
        border-radius: 6px;
        font-size: 0.8rem;
        font-weight: 600;
        display: inline-block;
    }

    .employee-count {
        background: rgba(76, 201, 240, 0.1);
        color: var(--success);
        padding: 4px 8px;
        border-radius: 6px;
        font-size: 0.8rem;
        font-weight: 600;
        display: inline-block;
    }

    .btn-action {
        background: rgba(67, 97, 238, 0.1);
        border: 1px solid var(--primary);
        color: var(--primary);
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 0.8rem;
        font-weight: 500;
        transition: var(--transition);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .btn-action:hover {
        background: var(--primary);
        color: white;
        transform: translateY(-1px);
    }

    /* Summary Row */
    .summary-row {
        background: linear-gradient(135deg, rgba(76, 201, 240, 0.1) 0%, rgba(67, 97, 238, 0.05) 100%) !important;
        font-weight: 600;
        border-top: 2px solid var(--success);
    }

    .summary-row td {
        padding: 15px 12px !important;
        font-size: 0.95rem !important;
    }

    .total-label {
        color: var(--success);
        background: rgba(76, 201, 240, 0.15);
        padding: 8px 12px;
        border-radius: 8px;
    }

    .total-value {
        color: var(--warning);
        background: rgba(248, 150, 30, 0.15);
        padding: 8px 12px;
        border-radius: 8px;
        font-weight: 700;
    }

    /* DataTables Customization */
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

    /* Responsive Design */
    @media (max-width: 768px) {
        .header-content {
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
        }

        .card-header-content {
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
        }

        .modern-table {
            font-size: 0.8rem;
        }

        .btn-action {
            padding: 4px 8px;
            font-size: 0.7rem;
        }
    }

    @media (max-width: 576px) {
        .modern-header {
            padding: 20px;
        }

        .card-title-modern {
            font-size: 1.2rem;
        }
    }
</style>

<div class="container-fluid py-4">
    <!-- Modern Header Section -->
    <div class="modern-header" data-aos="fade-down">
        <div class="header-content">
            <div class="page-title-section">
                <h4>HR Name Titles List</h4>
                <p class="page-subtitle">Manage and view all employee name titles in the system</p>
            </div>
            <div class="breadcrumb-section">
                <nav class="modern-breadcrumb">
                    <a href="{{ route('hr-dashboard') }}" class="breadcrumb-item">
                        <i class="material-icons-round">dashboard</i>
                        <span>HR Dashboard</span>
                    </a>
                    <span class="breadcrumb-separator">/</span>
                    <span class="breadcrumb-item active">Name Titles List</span>
                </nav>
                <a href="{{ route('hr-emp-management-title-add') }}" class="btn-modern">
                    <i class="material-icons-round">add_circle</i>
                    Add New Name Title
                </a>
            </div>
        </div>
    </div>

    <!-- Data Table Card -->
    <div class="data-table-card" data-aos="fade-up">
        <div class="card-header-modern">
            <div class="card-header-content">
                <div class="card-title-section">
                    <div class="card-header-icon">
                        <i class="material-icons-round">badge</i>
                    </div>
                    <div>
                        <h3 class="card-title-modern">Name Titles Management</h3>
                        <p class="card-subtitle-modern">Complete list of all name titles and associated employees</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-body-modern">
            <div class="table-responsive">
                <table id="nameTitlesTable" class="modern-table">
                    <thead>
                        <tr>
                            <th>S.No</th>
                            <th>Name Title ID</th>
                            <th>Name Title</th>
                            <th>Title Wise Employees</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $id_total = 0;
                        ?>
                        @foreach($emp_titles as $key => $val)
                            <?php
                            $id_total += $val->id;
                            ?>
                            <tr data-aos="fade-right" data-aos-delay="{{ $key * 50 }}">
                                <td>
                                    <span class="id-badge">{{ ++$key }}</span>
                                </td>
                                <td>
                                    <span class="id-badge">{{ $val->name_title_id }}</span>
                                </td>
                                <td>
                                    <strong>{{ $val->name_title }}</strong>
                                </td>
                                <td>
                                    <span class="employee-count">
                                        <i class="material-icons-round" style="font-size: 0.8rem; vertical-align: middle;">people</i>
                                        {{ $val->id }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('hr-emp-management-title-edit') }}?id={{ $val->name_title_id }}"
                                       class="btn-action"
                                       title="Edit Name Title">
                                        <i class="material-icons-round" style="font-size: 0.8rem;">edit</i>
                                        Update
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="summary-row">
                            <td colspan="3" class="text-end">
                                <span class="total-label">
                                    <i class="material-icons-round" style="font-size: 0.9rem; vertical-align: middle;">summarize</i>
                                    Total Active Employees
                                </span>
                            </td>
                            <td>
                                <span class="total-value">
                                    <i class="material-icons-round" style="font-size: 0.9rem; vertical-align: middle;">groups</i>
                                    {{ $id_total }}
                                </span>
                            </td>
                            <td></td>
                        </tr>
                    </tfoot>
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
        $('#nameTitlesTable').DataTable({
            responsive: true,
            dom: '<"top"lf>rt<"bottom"ip><"clear">',
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search name titles...",
                lengthMenu: "_MENU_ records per page",
                info: "Showing _START_ to _END_ of _TOTAL_ name titles",
                infoEmpty: "No name titles found",
                infoFiltered: "(filtered from _MAX_ total titles)"
            },
            pageLength: 25,
            order: [[0, 'asc']],
            columnDefs: [
                { responsivePriority: 1, targets: 0 },
                { responsivePriority: 2, targets: 1 },
                { responsivePriority: 3, targets: 2 },
                { responsivePriority: 4, targets: 3 },
                { responsivePriority: 5, targets: -1 }
            ],
            initComplete: function() {
                // Add custom styling after table initialization
                $('.dataTables_length select').addClass('form-select-modern');
                $('.dataTables_filter input').addClass('form-control-modern');
            }
        });

        // Add hover effects to table rows
        const tableRows = document.querySelectorAll('#nameTitlesTable tbody tr');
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
