@extends('layout.main')
@section('title', 'HR Nationality List')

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
        display: flex;
        justify-content: space-between;
        align-items: center;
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
    }

    .dataTables_wrapper table.dataTable tbody tr:hover td {
        transform: translateX(5px);
    }

    /* Badge Styles */
    .id-badge {
        background: rgba(67, 97, 238, 0.1);
        color: var(--primary);
        padding: 6px 12px;
        border-radius: 6px;
        font-weight: 600;
        font-size: 0.85rem;
        display: inline-block;
    }

    .action-btn {
        background: rgba(76, 201, 240, 0.1);
        color: var(--success);
        border: 1px solid rgba(76, 201, 240, 0.2);
        padding: 6px 12px;
        border-radius: 6px;
        font-weight: 500;
        font-size: 0.8rem;
        text-decoration: none;
        transition: var(--transition);
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .action-btn:hover {
        background: var(--success);
        color: white;
        transform: translateY(-2px);
        box-shadow: var(--shadow-sm);
    }

    .action-btn i {
        font-size: 0.9rem;
    }

    /* Stats Cards */
    .stats-card {
        background: white;
        border-radius: 12px;
        padding: 20px;
        box-shadow: var(--shadow-sm);
        border-left: 4px solid var(--primary);
        transition: var(--transition);
    }

    .stats-card:hover {
        transform: translateY(-3px);
        box-shadow: var(--shadow-md);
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

        .table-header {
            flex-direction: column;
            gap: 15px;
            align-items: flex-start;
        }

        .stats-grid {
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
                <h4>HR Nationality List</h4>
                <p class="page-subtitle">Manage and view all nationality records in the system</p>
            </div>
            <div class="breadcrumb-section">
                <nav class="modern-breadcrumb">
                    <a href="{{ route('hr-dashboard') }}" class="breadcrumb-item">
                        <i class="material-icons-round">dashboard</i>
                        <span>HR Dashboard</span>
                    </a>
                    <span class="breadcrumb-separator">/</span>
                    <span class="breadcrumb-item active">Nationality List</span>
                </nav>
                <a href="{{ route('hr-settings-add-nationality') }}" class="btn-modern">
                    <i class="material-icons-round">add_circle</i>
                    Add New Nationality
                </a>
            </div>
        </div>
    </div>
@php
    $nationality_list = collect($nationality_list);
@endphp
    <!-- Statistics Overview -->
    {{-- <div class="row mb-4" data-aos="fade-up">
        <div class="col-md-3">
            <div class="stats-card">
                <div class="stats-number">{{ $nationality_list->count() }}</div>
                <div class="stats-label">Total Nationalities</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <div class="stats-number">{{ $nationality_list->unique('nationality_id')->count() }}</div>
                <div class="stats-label">Unique IDs</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <div class="stats-number">{{ $nationality_list->count() }}</div>
                <div class="stats-label">Active Records</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <div class="stats-number">{{ $nationality_list->count() }}</div>
                <div class="stats-label">Total Entries</div>
            </div>
        </div>
    </div> --}}

    <!-- Table Container -->
    <div class="table-container" data-aos="fade-up">
        <div class="table-header">
            <div class="table-title-section">
                <div class="table-icon">
                    <i class="material-icons-round">flag</i>
                </div>
                <div>
                    <h3 class="table-title">Nationality Records</h3>
                    <p class="table-subtitle">Complete list of all nationalities in the system</p>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table id="nationalityTable" class="display nowrap table table-hover" cellspacing="0" width="100%">
                <thead>
                    <tr>
                        <th>S.No</th>
                        <th>Nationality ID</th>
                        <th>Nationality Name</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($nationality_list as $key => $val)
                    <tr data-aos="fade-right" data-aos-delay="{{ $key * 50 }}">
                        <td>
                            <span class="id-badge">{{ ++$key }}</span>
                        </td>
                        <td>
                            <span class="id-badge">{{ $val->nationality_id }}</span>
                        </td>
                        <td>
                            <strong>{{ $val->nationality }}</strong>
                        </td>
                        <td>
                            <a href="{{ route('hr-settings-edit-qualification-subject') }}?id={{ $val->nationality_id }}"
                               class="action-btn"
                               title="Update Nationality">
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
        $('#nationalityTable').DataTable({
            responsive: true,
            dom: '<"top"lf>rt<"bottom"ip><"clear">',
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search nationalities...",
                lengthMenu: "_MENU_ records per page",
                info: "Showing _START_ to _END_ of _TOTAL_ nationalities",
                infoEmpty: "No nationalities found",
                infoFiltered: "(filtered from _MAX_ total nationalities)",
                zeroRecords: "No matching nationalities found"
            },
            pageLength: 25,
            order: [[0, 'asc']],
            columnDefs: [
                { responsivePriority: 1, targets: 0 },
                { responsivePriority: 2, targets: 2 },
                { responsivePriority: 3, targets: 1 },
                { responsivePriority: 4, targets: 3 }
            ],
            initComplete: function() {
                // Add custom styling to DataTable elements
                $('.dataTables_length select').addClass('form-select-modern');
                $('.dataTables_filter input').addClass('form-control-modern');
            }
        });

        // Add hover effects to table rows
        const tableRows = document.querySelectorAll('#nationalityTable tbody tr');
        tableRows.forEach(row => {
            row.addEventListener('mouseenter', function() {
                this.style.transition = 'var(--transition)';
            });
        });

        // Add loading animation
        const table = $('#nationalityTable').DataTable();
        table.on('processing.dt', function(e, settings, processing) {
            if (processing) {
                $('#nationalityTable').addClass('processing');
            } else {
                $('#nationalityTable').removeClass('processing');
            }
        });
    });
</script>
@endsection

@section('script')
<script src="{{ asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>
@endsection
