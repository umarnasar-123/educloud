@extends('layout.main')
@section('title', 'Time Report')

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

        /* Search Card */
        .search-card {
            background: white;
            border-radius: 16px;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            margin-bottom: 30px;
            transition: var(--transition);
            border-left: 4px solid var(--primary);
        }

        .search-card:hover {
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
            padding: 30px;
        }

        /* Form Styles */
        .form-group-modern {
            margin-bottom: 25px;
        }

        .form-label-modern {
            font-weight: 500;
            color: var(--dark);
            margin-bottom: 8px;
            display: block;
            font-size: 0.9rem;
        }

        .input-group-modern {
            position: relative;
            transition: var(--transition);
        }

        .input-group-modern:focus-within {
            transform: translateY(-2px);
        }

        .form-control-modern,
        .form-select-modern {
            border: 2px solid #e9ecef;
            border-radius: 8px;
            padding: 12px 15px;
            transition: var(--transition);
            font-size: 0.9rem;
            width: 100%;
        }

        .form-control-modern:focus,
        .form-select-modern:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
            outline: none;
        }

        .input-group-append-modern {
            position: absolute;
            right: 0;
            top: 0;
            height: 100%;
            display: flex;
            align-items: center;
            padding: 0 15px;
            background: transparent;
            border: none;
        }

        .input-group-append-modern .input-group-text {
            background: transparent;
            border: none;
            color: var(--primary);
            font-size: 1.1rem;
        }

        .btn-modern {
            background: var(--primary);
            border: 2px solid var(--primary);
            color: white;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 500;
            transition: var(--transition);
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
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

        /* Grid System */
        .grid-modern {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }

        /* Results Table */
        .results-card {
            background: white;
            border-radius: 16px;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            margin-bottom: 30px;
            transition: var(--transition);
        }

        .results-card:hover {
            box-shadow: var(--shadow-xl);
        }

        .results-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 20px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .results-title {
            font-size: 1.4rem;
            font-weight: 600;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .results-count {
            background: rgba(255, 255, 255, 0.2);
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 500;
        }

        /* Modern Table */
        .modern-table-container {
            padding: 0;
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
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            border-bottom: none;
            padding: 15px 12px;
            font-weight: 600;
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

        .employee-id {
            background: rgba(67, 97, 238, 0.1);
            color: var(--primary);
            padding: 4px 8px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.85rem;
        }

        .time-cell {
            font-family: 'Roboto', monospace;
            font-weight: 500;
            color: var(--dark);
        }

        .hours-cell {
            font-weight: 600;
            text-align: center;
        }

        .hours-cell.positive {
            color: var(--success);
        }

        .hours-cell.warning {
            color: var(--warning);
        }

        .hours-cell.danger {
            color: var(--danger);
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
            transition: var(--transition) !important;
            font-weight: 500 !important;
        }

        .dt-buttons .btn:hover {
            background: var(--primary) !important;
            border-color: var(--primary) !important;
            color: white !important;
            transform: translateY(-2px);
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

        .animate-fade-in {
            animation: fadeIn 0.6s ease-out;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .grid-modern {
                grid-template-columns: 1fr;
            }

            .header-content {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .card-body-modern {
                padding: 20px;
            }

            .btn-modern {
                width: 100%;
                justify-content: center;
            }

            .results-header {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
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
                    <h4>Time Report</h4>
                    <p class="page-subtitle">Comprehensive employee time tracking and attendance analysis</p>
                </div>
                <div class="breadcrumb-section">
                    <nav class="modern-breadcrumb">
                        <a href="{{ route('dashboard') }}" class="breadcrumb-item">
                            <i class="material-icons-round">home</i>
                            <span>Home</span>
                        </a>
                        <span class="breadcrumb-separator">/</span>
                        <span class="breadcrumb-item active">Time Report</span>
                    </nav>
                </div>
            </div>
        </div>

        <!-- Search Card -->
        <div class="search-card" data-aos="fade-up">
            <div class="card-header-modern">
                <div class="card-header-content">
                    <div class="card-header-icon">
                        <i class="material-icons-round">search</i>
                    </div>
                    <div>
                        <h3 class="card-title-modern">Employee Time Search</h3>
                        <p class="card-subtitle-modern">Filter time records by date range and organizational criteria</p>
                    </div>
                </div>
            </div>

            <div class="card-body-modern">
                <form method="POST" action="{{ url('/time/search') }}">
                    @csrf

                    <!-- Date Range Section -->
                    <div class="grid-modern">
                        <div class="form-group-modern" data-aos="fade-right" data-aos-delay="100">
                            <label class="form-label-modern">
                                <i class="material-icons-round" style="font-size: 1.1rem; margin-right: 5px;">date_range</i>
                                Start Date
                            </label>
                            <div class="input-group-modern">
                                <input type="text" class="form-control-modern singledate1" name="start_date"
                                    placeholder="Select start date" value="{{ request('start_date') }}" />
                                <div class="input-group-append-modern">
                                    <span class="input-group-text">
                                        <i class="material-icons-round">calendar_today</i>
                                    </span>
                                </div>
                            </div>
                            @if ($errors->first('leave_start'))
                                <div class="text-danger" style="font-size: 0.8rem; margin-top: 5px;">
                                    <i class="material-icons-round"
                                        style="font-size: 0.8rem; vertical-align: middle;">error</i>
                                    {{ $errors->first('leave_start') }}
                                </div>
                            @endif
                        </div>

                        <div class="form-group-modern" data-aos="fade-right" data-aos-delay="200">
                            <label class="form-label-modern">
                                <i class="material-icons-round" style="font-size: 1.1rem; margin-right: 5px;">event</i>
                                End Date
                            </label>
                            <div class="input-group-modern">
                                <input type="text" class="form-control-modern singledate2" name="end_date"
                                    placeholder="Select end date" value="{{ request('end_date') }}" />
                                <div class="input-group-append-modern">
                                    <span class="input-group-text">
                                        <i class="material-icons-round">calendar_today</i>
                                    </span>
                                </div>
                            </div>
                            @if ($errors->first('leave_end'))
                                <div class="text-danger" style="font-size: 0.8rem; margin-top: 5px;">
                                    <i class="material-icons-round"
                                        style="font-size: 0.8rem; vertical-align: middle;">error</i>
                                    {{ $errors->first('leave_end') }}
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Filter Options Section -->
                    <div class="grid-modern">
                        <div class="form-group-modern" data-aos="fade-up" data-aos-delay="100">
                            <label class="form-label-modern">
                                <i class="material-icons-round" style="font-size: 1.1rem; margin-right: 5px;">business</i>
                                Project
                            </label>
                            <select id="project" name="project" class="form-select-modern select2">
                                <option value="">Choose Project</option>
                                @foreach ($project as $p)
                                    <option value="{{ $p->project_id }}"
                                        {{ $p->project_id == request('project') ? 'selected' : '' }}>
                                        {{ $p->project }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group-modern" data-aos="fade-up" data-aos-delay="200">
                            <label class="form-label-modern">
                                <i class="material-icons-round" style="font-size: 1.1rem; margin-right: 5px;">school</i>
                                Faculty
                            </label>
                            <select id="faculty" name="faculty" class="form-select-modern select2">
                                <option value="">Choose Faculty</option>
                                @foreach ($faculty as $f)
                                    <option value="{{ $f->faculty_id }}"
                                        {{ $f->faculty_id == request('faculty') ? 'selected' : '' }}>
                                        {{ $f->faculty }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group-modern" data-aos="fade-up" data-aos-delay="300">
                            <label class="form-label-modern">
                                <i class="material-icons-round"
                                    style="font-size: 1.1rem; margin-right: 5px;">corporate_fare</i>
                                Institute
                            </label>
                            <select id="institute" name="institute" class="form-select-modern select2">
                                <option value="">Choose Institute</option>
                                @foreach ($institute as $i)
                                    <option value="{{ $i->institute_code }}"
                                        {{ $i->institute_code == request('institute') ? 'selected' : '' }}>
                                        {{ $i->institute_code }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group-modern" data-aos="fade-up" data-aos-delay="400">
                            <label class="form-label-modern">
                                <i class="material-icons-round"
                                    style="font-size: 1.1rem; margin-right: 5px;">account_balance</i>
                                Department
                            </label>
                            <select id="department" name="department" class="form-select-modern select2">
                                <option value="">Choose Department</option>
                                @foreach ($departments as $d)
                                    <option value="{{ $d->department_id }}"
                                        {{ $d->department_id == request('department') ? 'selected' : '' }}>
                                        {{ $d->department_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="form-group-modern" data-aos="fade-up" data-aos-delay="500">
                        <button type="submit" class="btn-modern">
                            <i class="material-icons-round">search</i>
                            Search Time Records
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Results Section -->
        @if (isset($query) && count($query) > 0)
            <div class="results-card" data-aos="fade-up">
                <div class="results-header">
                    <h3 class="results-title">
                        <i class="material-icons-round">assessment</i>
                        Time Report Results
                    </h3>
                    <div class="results-count">
                        {{ count($query) }} Records Found
                    </div>
                </div>

                <div class="modern-table-container">
                    <div class="table-responsive">
                        <table id="timeReportTable" class="display nowrap table table-hover" cellspacing="0"
                            width="100%">
                            <thead>
                                <tr>
                                    <th>Emp ID</th>
                                    <th>Emp Name</th>
                                    <th>Attend Date</th>
                                    <th>Time-In</th>
                                    <th>Time-Out</th>
                                    <th>Current Time-In</th>
                                    <th>Current Time-Out</th>
                                    <th>Hours Worked</th>
                                    <th>Hours Within Limit</th>
                                    <th>Hours After Time-Out</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($query as $row)
                                    <tr>
                                        <td>
                                            <span class="employee-id">{{ $row->emp_id }}</span>
                                        </td>
                                        <td>
                                            <strong>{{ $row->emp_name }}</strong>
                                        </td>
                                        <td class="time-cell">
                                            {{ date('d-M-y', strtotime($row->attend_date)) }}
                                        </td>
                                        <td class="time-cell">
                                            {{ $row->time_in }}
                                        </td>
                                        <td class="time-cell">
                                            {{ $row->time_out }}
                                        </td>
                                        <td class="time-cell">
                                            {{ $row->current_time_in }}
                                        </td>
                                        <td class="time-cell">
                                            {{ $row->current_time_out }}
                                        </td>
                                        <td class="hours-cell {{ $row->hours_worked > 8 ? 'warning' : 'positive' }}">
                                            {{ $row->hours_worked }}
                                        </td>
                                        <td class="hours-cell positive">
                                            {{ $row->hours_within_time_limit }}
                                        </td>
                                        <td
                                            class="hours-cell {{ $row->hours_after_time_out > 0 ? 'danger' : 'positive' }}">
                                            {{ $row->hours_after_time_out }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @elseif(request()->isMethod('post'))
            <div class="results-card" data-aos="fade-up">
                <div class="card-body-modern text-center">
                    <i class="material-icons-round"
                        style="font-size: 4rem; color: var(--gray); margin-bottom: 20px;">search_off</i>
                    <h4 style="color: var(--gray); margin-bottom: 10px;">No Records Found</h4>
                    <p style="color: var(--gray);">Try adjusting your search criteria to find time records.</p>
                </div>
            </div>
        @endif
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

            // Initialize date pickers
            $('.singledate1').daterangepicker({
                singleDatePicker: true,
                showDropdowns: true,
                locale: {
                    format: 'DD-MM-YYYY'
                },
                opens: 'right',
                drops: 'down'
            });

            $('.singledate2').daterangepicker({
                singleDatePicker: true,
                showDropdowns: true,
                locale: {
                    format: 'DD-MM-YYYY'
                },
                opens: 'right',
                drops: 'down'
            });

            // Initialize Select2
            $('.select2').select2({
                width: '100%',
                placeholder: function() {
                    $(this).data('placeholder');
                },
                allowClear: true
            });

            // Initialize DataTable with enhanced options
            $('#timeReportTable').DataTable({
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
                    searchPlaceholder: "Search time records...",
                    lengthMenu: "_MENU_ records per page",
                    info: "Showing _START_ to _END_ of _TOTAL_ time records",
                    infoEmpty: "No time records found",
                    infoFiltered: "(filtered from _MAX_ total records)"
                },
                pageLength: 25,
                order: [
                    [2, 'desc']
                ]
            });
        });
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
