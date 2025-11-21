@extends('layout.main')
@section('title', 'HR Qualification Subject List')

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

    /* Badge and ID Styles */
    .subject-id {
        background: rgba(67, 97, 238, 0.1);
        color: var(--primary);
        padding: 6px 12px;
        border-radius: 6px;
        font-weight: 600;
        font-size: 0.85rem;
        font-family: 'Roboto', monospace;
    }

    .subject-name {
        font-weight: 500;
        color: var(--dark);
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
        color: white;
        transform: translateY(-2px);
        box-shadow: var(--shadow-sm);
        text-decoration: none;
    }

    .btn-action i {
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

        .table-header-content {
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
        }

        .table-actions {
            width: 100%;
            justify-content: flex-start;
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
                <h4>HR Qualification Subject List</h4>
                <p class="page-subtitle">Manage and view all qualification subjects in the system</p>
            </div>
            <div class="breadcrumb-section">
                <nav class="modern-breadcrumb">
                    <a href="{{ route('hr-dashboard') }}" class="breadcrumb-item">
                        <i class="material-icons-round">dashboard</i>
                        <span>HR Dashboard</span>
                    </a>
                    <span class="breadcrumb-separator">/</span>
                    <span class="breadcrumb-item active">Qualification Subjects</span>
                </nav>
            </div>
        </div>
    </div>
{{-- @php
    $emp_qulification_subject = collect($emp_qulification_subject);
@endphp --}}
    <!-- Statistics Overview -->
    {{-- <div class="row mb-4" data-aos="fade-up">
        <div class="col-md-3">
            <div class="stats-card">
                <div class="stats-number">{{ $emp_qulification_subject->count() }}</div>
                <div class="stats-label">Total Subjects</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <div class="stats-number">{{ $emp_qulification_subject->unique('sub_id')->count() }}</div>
                <div class="stats-label">Unique Subjects</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <div class="stats-number">{{ $emp_qulification_subject->filter(function($item) { return strlen($item->sub_name) > 0; })->count() }}</div>
                <div class="stats-label">Active Subjects</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <div class="stats-number">{{ $emp_qulification_subject->count() }}</div>
                <div class="stats-label">Available Records</div>
            </div>
        </div>
    </div> --}}

    <!-- Table Container -->
    <div class="table-container" data-aos="fade-up">
        <div class="table-header">
            <div class="table-header-content">
                <div class="table-title-section">
                    <div class="table-icon">
                        <i class="material-icons-round">subject</i>
                    </div>
                    <div>
                        <h3 class="table-title">Qualification Subjects</h3>
                        <p class="table-subtitle">Complete list of all qualification subjects in the system</p>
                    </div>
                </div>
                <div class="table-actions">
                    <a href="{{ route('hr-settings-add-qualification-subject') }}" class="btn-modern">
                        <i class="material-icons-round">add_circle</i>
                        Add New Subject
                    </a>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table id="qualificationSubjectsTable" class="table table-hover" cellspacing="0" width="100%">
                <thead>
                    <tr>
                        <th>S.No</th>
                        <th>Qualification Subject ID</th>
                        <th>Qualification Subject Name</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($emp_qulification_subject as $key => $val)
                    <tr data-aos="fade-right" data-aos-delay="{{ $key * 50 }}">
                        <td>
                            <span class="subject-id">{{ $key + 1 }}</span>
                        </td>
                        <td>
                            <span class="subject-id">{{ $val->sub_id }}</span>
                        </td>
                        <td>
                            <span class="subject-name">{{ $val->sub_name }}</span>
                        </td>
                        <td>
                            <a href="{{ route('hr-settings-edit-qualification-subject') }}?id={{ base64_encode($val->sub_id) }}"
                               class="btn-action"
                               title="Edit Subject">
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
        $('#qualificationSubjectsTable').DataTable({
            responsive: true,
            dom: '<"top"lf>rt<"bottom"ip><"clear">',
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search subjects...",
                lengthMenu: "_MENU_ records per page",
                info: "Showing _START_ to _END_ of _TOTAL_ subjects",
                infoEmpty: "No subjects found",
                infoFiltered: "(filtered from _MAX_ total subjects)"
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
                $('.dataTables_filter input').addClass('form-control-modern');
            }
        });

        // Add hover effects to table rows
        const tableRows = document.querySelectorAll('#qualificationSubjectsTable tbody tr');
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
