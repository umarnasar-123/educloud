@extends('layout.main')
@section('title', 'HR Province List')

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

    /* Table Card */
    .table-card {
        background: white;
        border-radius: 16px;
        box-shadow: var(--shadow-lg);
        overflow: hidden;
        margin-bottom: 30px;
        transition: var(--transition);
        border-left: 4px solid var(--primary);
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
        justify-content: space-between;
        align-items: center;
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

    .card-actions {
        display: flex;
        gap: 10px;
    }

    .card-body-modern {
        padding: 0;
    }

    /* Table Styles */
    .modern-table-container {
        padding: 25px;
    }

    .dataTables_wrapper {
        padding: 0 !important;
    }

    .dataTables_wrapper .dataTables_filter {
        padding: 0 25px 15px 25px;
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
        padding: 0 25px 15px 25px;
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

    /* Badge Styles */
    .province-id {
        background: rgba(67, 97, 238, 0.1);
        color: var(--primary);
        padding: 6px 12px;
        border-radius: 6px;
        font-weight: 600;
        font-size: 0.85rem;
        display: inline-block;
    }

    .province-name {
        font-weight: 500;
        color: var(--dark);
    }

    /* Action Buttons */
    .btn-action {
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 0.8rem;
        font-weight: 500;
        text-decoration: none;
        transition: var(--transition);
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .btn-update {
        background: rgba(76, 201, 240, 0.1);
        color: var(--success);
        border: 1px solid rgba(76, 201, 240, 0.2);
    }

    .btn-update:hover {
        background: var(--success);
        color: white;
        transform: translateY(-2px);
        box-shadow: var(--shadow-sm);
    }

    /* Stats Cards */
    .stats-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 25px;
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

        .card-header-content {
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
        }

        .card-actions {
            width: 100%;
            justify-content: flex-start;
        }

        .stats-container {
            grid-template-columns: 1fr;
        }

        .modern-table-container {
            padding: 15px;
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
                <h4>HR Province List</h4>
                <p class="page-subtitle">Manage and view all provinces in the system</p>
            </div>
            <div class="breadcrumb-section">
                <nav class="modern-breadcrumb">
                    <a href="{{ route('hr-dashboard') }}" class="breadcrumb-item">
                        <i class="material-icons-round">dashboard</i>
                        <span>HR Dashboard</span>
                    </a>
                    <span class="breadcrumb-separator">/</span>
                    <span class="breadcrumb-item active">Province List</span>
                </nav>
                <a href="{{ route('hr-settings-add-provinces') }}" class="btn-modern">
                    <i class="material-icons-round">add_circle</i>
                    Add New Province
                </a>
            </div>
        </div>
    </div>
@php
    $province_list = collect($province_list);
@endphp
    <!-- Statistics Cards -->
    <div class="stats-container" data-aos="fade-up">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="material-icons-round">location_city</i>
            </div>
            <div class="stat-number">{{ $province_list->count() }}</div>
            <div class="stat-label">Total Provinces</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">
                <i class="material-icons-round">list_alt</i>
            </div>
            <div class="stat-number">{{ $province_list->count() }}</div>
            <div class="stat-label">Active Records</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">
                <i class="material-icons-round">update</i>
            </div>
            <div class="stat-number">{{ $province_list->count() }}</div>
            <div class="stat-label">Available for Update</div>
        </div>
    </div>

    <!-- Table Card -->
    <div class="table-card" data-aos="fade-up">
        <div class="card-header-modern">
            <div class="card-header-content">
                <div class="card-title-section">
                    <div class="card-header-icon">
                        <i class="material-icons-round">list_alt</i>
                    </div>
                    <div>
                        <h3 class="card-title-modern">Province Management</h3>
                        <p class="card-subtitle-modern">Complete list of all provinces with management options</p>
                    </div>
                </div>
                <div class="card-actions">
                    <a href="{{ route('hr-settings-add-provinces') }}" class="btn-modern">
                        <i class="material-icons-round">add_circle</i>
                        Add Province
                    </a>
                </div>
            </div>
        </div>

        <div class="card-body-modern">
            <div class="modern-table-container">
                <table id="provinceTable" class="display nowrap table table-hover" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th>S.No</th>
                            <th>Province ID</th>
                            <th>Province Name</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($province_list as $key => $val)
                        <tr data-aos="fade-right" data-aos-delay="{{ $key * 50 }}">
                            <td>
                                <strong>{{ ++$key }}</strong>
                            </td>
                            <td>
                                <span class="province-id">{{ $val->province_id }}</span>
                            </td>
                            <td>
                                <span class="province-name">{{ $val->province }}</span>
                            </td>
                            <td>
                                <a href="{{ route('hr-settings-edit-provinces') }}?id={{ $val->province_id }}"
                                   class="btn-action btn-update"
                                   title="Update Province">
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
        $('#provinceTable').DataTable({
            responsive: true,
            dom: '<"top"lf>rt<"bottom"ip><"clear">',
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search provinces...",
                lengthMenu: "_MENU_ records per page",
                info: "Showing _START_ to _END_ of _TOTAL_ provinces",
                infoEmpty: "No provinces found",
                infoFiltered: "(filtered from _MAX_ total provinces)"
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
                $('.dataTables_length select').addClass('form-select-modern');
            }
        });

        // Add hover effects to table rows
        const tableRows = document.querySelectorAll('#provinceTable tbody tr');
        tableRows.forEach(row => {
            row.addEventListener('mouseenter', function() {
                this.style.transform = 'translateX(5px)';
            });

            row.addEventListener('mouseleave', function() {
                this.style.transform = '';
            });
        });

        // Enhanced search functionality
        const searchInput = document.querySelector('.dataTables_filter input');
        if (searchInput) {
            searchInput.addEventListener('focus', function() {
                this.parentElement.style.transform = 'translateY(-2px)';
            });

            searchInput.addEventListener('blur', function() {
                this.parentElement.style.transform = '';
            });
        }
    });
</script>
@endsection

@section('script')
<script src="{{ asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>
@endsection
