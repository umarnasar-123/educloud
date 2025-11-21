@extends('layout.main')
@section('title', 'HR Blood Group List')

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

    /* Table Container */
    .table-container {
        background: white;
        border-radius: 16px;
        box-shadow: var(--shadow-lg);
        overflow: hidden;
        margin-bottom: 30px;
        transition: var(--transition);
    }

    .table-container:hover {
        box-shadow: var(--shadow-xl);
    }

    .table-header {
        background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        color: white;
        padding: 20px 25px;
        position: relative;
    }

    .table-header-content {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .table-title-section {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .table-icon {
        width: 40px;
        height: 40px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .table-icon i {
        font-size: 20px;
        color: white;
    }

    .table-title {
        font-size: 1.4rem;
        font-weight: 600;
        margin: 0;
    }

    .table-subtitle {
        font-size: 0.9rem;
        opacity: 0.9;
        margin: 4px 0 0 0;
    }

    .table-actions {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    /* DataTable Styles */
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

    /* Blood Group Badge */
    .blood-group-badge {
        background: rgba(239, 35, 60, 0.1);
        color: var(--danger);
        padding: 6px 12px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.85rem;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .blood-group-badge::before {
        content: '🩸';
        font-size: 0.9rem;
    }

    .id-badge {
        background: rgba(67, 97, 238, 0.1);
        color: var(--primary);
        padding: 4px 8px;
        border-radius: 6px;
        font-weight: 600;
        font-size: 0.8rem;
        font-family: 'Roboto', monospace;
    }

    .btn-action {
        background: rgba(76, 201, 240, 0.1);
        border: 2px solid transparent;
        color: var(--success);
        padding: 6px 12px;
        border-radius: 6px;
        font-weight: 500;
        font-size: 0.8rem;
        transition: var(--transition);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .btn-action:hover {
        background: var(--success);
        border-color: var(--success);
        color: white;
        transform: translateY(-2px);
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
        box-shadow: var(--shadow-sm);
        border-left: 4px solid var(--primary);
        transition: var(--transition);
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: var(--shadow-md);
    }

    .stat-icon {
        width: 50px;
        height: 50px;
        background: rgba(67, 97, 238, 0.1);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 15px;
    }

    .stat-icon i {
        font-size: 24px;
        color: var(--primary);
    }

    .stat-number {
        font-size: 2rem;
        font-weight: 700;
        color: var(--primary);
        margin-bottom: 5px;
    }

    .stat-label {
        font-size: 0.9rem;
        color: var(--gray);
        font-weight: 500;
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

        .table-header-content {
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
        }

        .table-actions {
            width: 100%;
            justify-content: flex-start;
        }

        .stats-container {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 576px) {
        .modern-header {
            padding: 20px;
        }

        .table-header {
            padding: 15px 20px;
        }
    }
</style>

<div class="container-fluid py-4">
    <!-- Modern Header Section -->
    <div class="modern-header" data-aos="fade-down">
        <div class="header-content">
            <div class="page-title-section">
                <h4>HR Blood Group List</h4>
                <p class="page-subtitle">Manage and view all blood group records in the system</p>
            </div>
            <div class="breadcrumb-section">
                <nav class="modern-breadcrumb">
                    <a href="{{ route('hr-dashboard') }}" class="breadcrumb-item">
                        <i class="material-icons-round">dashboard</i>
                        <span>HR Dashboard</span>
                    </a>
                    <span class="breadcrumb-separator">/</span>
                    <span class="breadcrumb-item active">Blood Group List</span>
                </nav>
                <a href="{{ route('hr-settings-add-blood-grp') }}" class="btn-modern">
                    <i class="material-icons-round">add_circle</i>
                    Add New Blood Group
                </a>
            </div>
        </div>
    </div>
@php
    $blood_grp_list = collect($blood_grp_list);
@endphp
    <!-- Statistics Section -->
    <div class="stats-container" data-aos="fade-up">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="material-icons-round">bloodtype</i>
            </div>
            <div class="stat-number">{{ $blood_grp_list->count() }}</div>
            <div class="stat-label">Total Blood Groups</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">
                <i class="material-icons-round">inventory</i>
            </div>
            <div class="stat-number">{{ $blood_grp_list->unique('blood_group')->count() }}</div>
            <div class="stat-label">Unique Groups</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">
                <i class="material-icons-round">update</i>
            </div>
            <div class="stat-number">{{ $blood_grp_list->count() }}</div>
            <div class="stat-label">Active Records</div>
        </div>
    </div>

    <!-- Table Container -->
    <div class="table-container" data-aos="fade-up">
        <div class="table-header">
            <div class="table-header-content">
                <div class="table-title-section">
                    <div class="table-icon">
                        <i class="material-icons-round">bloodtype</i>
                    </div>
                    <div>
                        <h3 class="table-title">Blood Group Records</h3>
                        <p class="table-subtitle">Complete list of all blood groups in the system</p>
                    </div>
                </div>
                <div class="table-actions">
                    <span class="text-white-50">Total: {{ $blood_grp_list->count() }} records</span>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table id="bloodGroupTable" class="display nowrap table table-hover" cellspacing="0" width="100%">
                <thead>
                    <tr>
                        <th>S.No</th>
                        <th>Blood Group ID</th>
                        <th>Blood Group</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($blood_grp_list as $key => $val)
                    <tr data-aos="fade-right" data-aos-delay="{{ $key * 50 }}">
                        <td>
                            <span class="id-badge">{{ ++$key }}</span>
                        </td>
                        <td>
                            <span class="id-badge">{{ $val->blood_group_id }}</span>
                        </td>
                        <td>
                            <span class="blood-group-badge">{{ $val->blood_group }}</span>
                        </td>
                        <td>
                            <a href="{{ route('hr-settings-edit-blood') }}?id={{ $val->blood_group_id }}"
                               class="btn-action"
                               title="Edit Blood Group">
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
        $('#bloodGroupTable').DataTable({
            responsive: true,
            dom: '<"top"lf>rt<"bottom"ip><"clear">',
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search blood groups...",
                lengthMenu: "_MENU_ records per page",
                info: "Showing _START_ to _END_ of _TOTAL_ blood groups",
                infoEmpty: "No blood groups found",
                infoFiltered: "(filtered from _MAX_ total groups)"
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
                // Add custom styling to DataTable elements
                $('.dataTables_length select').addClass('form-select-modern');
                $('.dataTables_filter input').addClass('form-control-modern');
            }
        });

        // Add hover effects to table rows
        const tableRows = document.querySelectorAll('#bloodGroupTable tbody tr');
        tableRows.forEach(row => {
            row.addEventListener('mouseenter', function() {
                this.style.transform = 'translateX(5px)';
            });
            row.addEventListener('mouseleave', function() {
                this.style.transform = 'translateX(0)';
            });
        });
    });
</script>
@endsection

@section('script')
<script src="{{ asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>
@endsection
