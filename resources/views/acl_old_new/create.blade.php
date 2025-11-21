@extends('layout.main')
@section('title', 'Assign Rights to Users')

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
    <!-- Toastr CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <!-- DataTables CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.6/css/jquery.dataTables.min.css">
    <!-- DataTables Buttons CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.1.0/css/buttons.dataTables.min.css">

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

        /* Alert Styles */
        .alert-modern {
            border-radius: 12px;
            border: none;
            box-shadow: var(--shadow-sm);
            padding: 15px 20px;
            margin-bottom: 20px;
            border-left: 4px solid;
        }

        .alert-modern.success {
            background: rgba(76, 201, 240, 0.1);
            border-left-color: var(--success);
            color: var(--dark);
        }

        .alert-modern.danger {
            background: rgba(239, 35, 60, 0.1);
            border-left-color: var(--danger);
            color: var(--dark);
        }

        /* Search Card */
        .search-card {
            background: white;
            border-radius: 16px;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            margin-bottom: 30px;
            border-left: 4px solid var(--primary);
            transition: var(--transition);
        }

        .search-card:hover {
            box-shadow: var(--shadow-xl);
            transform: translateY(-2px);
        }

        .card-header-modern {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 20px 25px;
        }

        .card-title-modern {
            font-size: 1.4rem;
            font-weight: 600;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card-body-modern {
            padding: 25px;
        }

        /* Form Styles */
        .form-group-modern {
            margin-bottom: 20px;
        }

        .form-label-modern {
            font-weight: 500;
            color: var(--dark);
            margin-bottom: 8px;
            display: block;
            font-size: 0.9rem;
        }

        .select2-modern {
            width: 100% !important;
        }

        .select2-modern .select2-selection {
            border: 2px solid #e9ecef;
            border-radius: 8px;
            padding: 8px;
            transition: var(--transition);
            height: auto;
        }

        .select2-modern .select2-selection:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
        }

        .employee-option {
            padding: 8px 12px;
            border-bottom: 1px solid #f0f0f0;
        }

        .employee-option:last-child {
            border-bottom: none;
        }

        .employee-name {
            font-weight: 600;
            color: var(--dark);
            font-size: 0.95rem;
        }

        .employee-details {
            font-size: 0.85rem;
            color: var(--gray);
            margin-top: 2px;
        }

        .btn-modern {
            background: var(--primary);
            border: 2px solid var(--primary);
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 500;
            transition: var(--transition);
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

        .btn-modern-success {
            background: var(--success);
            border-color: var(--success);
        }

        .btn-modern-success:hover {
            background: #3ab8d9;
            border-color: #3ab8d9;
        }

        .btn-modern-danger {
            background: var(--danger);
            border-color: var(--danger);
        }

        .btn-modern-danger:hover {
            background: #d9213a;
            border-color: #d9213a;
        }

        /* Profile Display */
        .profile-display {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: var(--shadow-sm);
            border-left: 4px solid var(--success);
        }

        .profile-header {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 15px;
        }

        .profile-image {
            width: 80px;
            height: 80px;
            border-radius: 12px;
            border: 3px solid var(--primary);
            object-fit: cover;
        }

        .profile-info h3 {
            margin: 0 0 5px 0;
            font-size: 1.4rem;
            font-weight: 600;
            color: var(--success);
        }

        .profile-info .emp-id {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--primary);
            margin-bottom: 5px;
        }

        .profile-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 10px;
            font-size: 0.9rem;
        }

        .detail-item {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--dark);
        }

        .detail-item i {
            color: var(--primary);
            font-size: 1rem;
        }

        /* Rights Sections */
        .rights-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            margin-top: 30px;
        }

        @media (max-width: 992px) {
            .rights-container {
                grid-template-columns: 1fr;
            }
        }

        .rights-card {
            background: white;
            border-radius: 16px;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            transition: var(--transition);
            border-left: 4px solid var(--primary);
        }

        .rights-card:hover {
            box-shadow: var(--shadow-xl);
            transform: translateY(-2px);
        }

        .rights-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 18px 25px;
        }

        .rights-title {
            font-size: 1.2rem;
            font-weight: 600;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .rights-body {
            padding: 25px;
        }

        /* Table Styles */
        .table-modern {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        .table-modern thead {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
        }

        .table-modern th {
            padding: 12px 15px;
            text-align: left;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .table-modern tbody tr {
            border-bottom: 1px solid #e9ecef;
            transition: var(--transition);
        }

        .table-modern tbody tr:hover {
            background: rgba(67, 97, 238, 0.03);
        }

        .table-modern td {
            padding: 12px 15px;
            vertical-align: middle;
        }

        /* Checkbox Styles */
        .checkbox-modern {
            width: 18px;
            height: 18px;
            accent-color: var(--primary);
            cursor: pointer;
        }

        /* Module Selection */
        .module-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }

        @media (max-width: 768px) {
            .module-grid {
                grid-template-columns: 1fr;
            }
        }

        .form-control-modern {
            border: 2px solid #e9ecef;
            border-radius: 8px;
            padding: 10px 12px;
            transition: var(--transition);
            width: 100%;
        }

        .form-control-modern:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
            outline: none;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 12px;
            justify-content: flex-end;
            margin-top: 20px;
        }

        /* Modal Styles */
        .modal-modern .modal-content {
            border-radius: 16px;
            border: none;
            box-shadow: var(--shadow-xl);
        }

        .modal-modern .modal-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            border-radius: 16px 16px 0 0;
            padding: 20px 25px;
            border-bottom: none;
        }

        .modal-modern .modal-title {
            font-weight: 600;
            font-size: 1.3rem;
        }

        .modal-modern .close {
            color: white;
            opacity: 0.8;
        }

        .modal-modern .close:hover {
            opacity: 1;
            color: white;
        }

        /* Search in Modal */
        .search-modern {
            position: relative;
            margin-bottom: 20px;
        }

        .search-modern input {
            padding: 12px 15px 12px 45px;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            width: 100%;
            transition: var(--transition);
        }

        .search-modern input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
            outline: none;
        }

        .search-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--primary);
        }

        /* Loader */
        #loader {
            display: none;
            text-align: center;
            padding: 20px;
        }

        .spinner-modern {
            width: 40px;
            height: 40px;
            border: 4px solid #f3f3f3;
            border-top: 4px solid var(--primary);
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto 10px;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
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
            .header-content {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .action-buttons {
                flex-direction: column;
            }

            .profile-header {
                flex-direction: column;
                text-align: center;
            }

            .table-modern {
                font-size: 0.85rem;
            }
        }

        @media (max-width: 576px) {
            .modern-header {
                padding: 20px;
            }

            .card-body-modern {
                padding: 20px;
            }

            .rights-body {
                padding: 20px;
            }
        }
    </style>

    <div class="container-fluid py-4">
        <!-- Modern Header Section -->
        <div class="modern-header" style="margin-top: 60px;" data-aos="fade-down">
            <div class="header-content">
                <div class="page-title-section">
                    <h4>Assign Rights to Users</h4>
                    <p class="page-subtitle">Manage user permissions and access rights across the system</p>
                </div>
                <div class="breadcrumb-section">
                    <nav class="modern-breadcrumb">
                        <a href="{{ route('dashboard') }}" class="breadcrumb-item">
                            <i class="material-icons-round">home</i>
                            <span>Dashboard</span>
                        </a>
                        <span class="breadcrumb-separator">/</span>
                        <span class="breadcrumb-item active">Assign Rights</span>
                    </nav>
                </div>
            </div>
        </div>

        <!-- Alert Messages -->
        <div class="row">
            <div class="col-12">
                @if (session()->has('status'))
                    <div class="alert-modern success animate-fade-in">
                        <i class="material-icons-round" style="vertical-align: middle; margin-right: 8px;">check_circle</i>
                        {{ session()->get('status') }}
                    </div>
                @endif

                @if (session()->has('errors'))
                    <div class="alert-modern danger animate-fade-in">
                        <i class="material-icons-round" style="vertical-align: middle; margin-right: 8px;">error</i>
                        {{ session()->get('errors') }}
                    </div>
                @endif
            </div>
        </div>

        <!-- Employee Search Card -->
        <div class="search-card" data-aos="fade-up">
            <div class="card-header-modern">
                <h3 class="card-title-modern">
                    <i class="material-icons-round">person_search</i>
                    Select Employee
                </h3>
            </div>
            <div class="card-body-modern">
                <form method="GET" action="{{ route('acl-oldnew-assign-rights-to-user-create') }}" id="permission_form">
                    <input type="hidden" name="submitbtn" value="1">
                    <input type="hidden" id="employeeIdInput" name="emp_id">

                    <div class="row align-items-end">
                        <div class="col-md-8">
                            <div class="form-group-modern">
                                <label class="form-label-modern">
                                    <i class="material-icons-round" style="font-size: 1.1rem; margin-right: 5px;">badge</i>
                                    Select Employee
                                </label>
                                <select name="emp_id" id="emp_id" class="select2-modern" required>
                                    <option value="" selected disabled>Choose Employee</option>
                                    @foreach ($emp as $employee)
                                        <option value="{{ $employee->emp_id }}"
                                            @if (request('emp_id') == $employee->emp_id) selected @endif
                                            data-designation="{{ $employee->designation }}"
                                            data-department="{{ $employee->department_name }}">
                                            {{ $employee->emp_name }} - ({{ $employee->emp_id }})
                                        </option>
                                    @endforeach
                                </select>
                                <small class="form-text text-muted">Select an employee to manage their access rights</small>
                            </div>
                        </div>
                        <div class="col-md-4" style="margin-bottom: 20px;">
                            <button type="submit" class="btn-modern" id="search_employee" style="margin-bottom: 20px;">
                                <i class="material-icons-round">search</i>
                                Search Employee
                            </button>
                            {{-- <button type="submit" class="btn-modern btn-modern-success" style="margin-bottom: 20px;">
                                <i class="material-icons-round">manage_accounts</i>
                                Manage Rights
                            </button> --}}
                        </div>
                    </div>
                </form>
                @php
                    $employee = DB::table('employees as e')
                        ->select('e.*', 'a.designation', 'd.department_name', 'f.faculty_short_name', 'p.project')
                        ->leftJoin('emp_designation as a', 'a.designation_id', '=', 'e.designation_id')
                        ->leftJoin('departments as d', 'd.department_id', '=', 'e.department_id')
                        ->leftJoin('faculties as f', 'f.faculty_id', '=', 'd.faculty_id')
                        ->leftJoin('projects as p', 'p.project_id', '=', 'e.project_id')
                        ->where('e.emp_id', request('emp_id'))
                        ->where('e.emp_status', 'Active')
                        ->first();
                @endphp
                <!-- Profile Display -->
                <div class="profiledata" id="profileDisplay">
                    @if ($employee)
                        <div class="profile-display animate-fade-in">
                            <div class="profile-header">
                                <img class="profile-image"
                                    src="{{ file_exists(public_path('profile_images/' . $employee->emp_id . '.jpg')) ? url('public/profile_images/' . $employee->emp_id . '.jpg') : url('public/profile_images/dummy.jpg') }}"
                                    alt="Profile Picture">

                                <div class="profile-info">
                                    <h3>{{ $employee->emp_name ?? '' }} {{ $e_status }}</h3>
                                    <div class="emp-id">{{ $employee->emp_id }}</div>
                                    <div class="profile-details">
                                        <div class="detail-item">
                                            <i class="material-icons-round">work</i>
                                            <span>{{ $employee->designation ?? 'N/A' }}</span>
                                        </div>
                                        <div class="detail-item">
                                            <i class="material-icons-round">business</i>
                                            <span>{{ $employee->project ?? 'N/A' }}</span>
                                        </div>
                                        <div class="detail-item">
                                            <i class="material-icons-round">school</i>
                                            <span>{{ $employee->faculty_short_name ?? 'N/A' }}</span>
                                        </div>
                                        <div class="detail-item">
                                            <i class="material-icons-round">account_tree</i>
                                            <span>{{ $employee->department_name ?? 'N/A' }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                </div>
            </div>
        </div>
@if($show_all_view == true)
        <!-- Rights Management Section -->
        <div class="profiledata" id="rightsManagement">
            <div class="rights-container">
                <!-- Assigned Rights Card -->
                <div class="rights-card" data-aos="fade-right">
                    <div class="rights-header">
                        <h4 class="rights-title">
                            <i class="material-icons-round">verified</i>
                            Assigned Rights
                        </h4>
                    </div>
                    <div class="rights-body">
                        <div class="action-buttons">
                            <button class="btn-modern btn-modern-danger" id="delete-selected">
                                <i class="material-icons-round">delete</i>
                                Delete Selected
                            </button>
                            {{-- <button class="btn-modern btn-modern-success" id="submitButton">
                                <i class="material-icons-round">save</i>
                                Apply Changes
                            </button> --}}
                        </div>

                        <table class="table-modern">
                            <thead>
                                <tr>
                                    <th><input type="checkbox" id="checkedAll" class="checkbox-modern"></th>
                                    <th>Right</th>
                                    <th>Role</th>
                                    {{-- <th>Insert</th>
                                    <th>Update</th>
                                    <th>Delete</th> --}}
                                </tr>
                            </thead>
                            <tbody class="already_assign_tbody">
                                @php
                                    $userprofile = session()->get('userinfo');
                                    if ($emp_id != '') {

                                        if (config('database.default') === 'oracle') {
 $register_already_list = DB::select("
                                            SELECT
                                                 ROWIDTOCHAR(rowid) as id,
                                                emp_id,
                                                entry_user,
                                                (SELECT responsibility FROM all_rights WHERE page_no = a.page_no) AS responsibility,
                                                page_no,
                                                view_right,
                                                insert_right,
                                                update_right,
                                                delete_right,
                                                role_id
                                            FROM employee_rights a
                                            WHERE emp_id = ?
                                            ORDER BY page_no
                                        ", [$emp_id]);
                                        }else{
 $register_already_list = DB::select("
                                            SELECT
                                                id,
                                                emp_id,
                                                entry_user,
                                                (SELECT responsibility FROM all_rights WHERE page_no = a.page_no) AS responsibility,
                                                page_no,
                                                view_right,
                                                insert_right,
                                                update_right,
                                                delete_right,
                                                role_id
                                            FROM employee_rights a
                                            WHERE emp_id = ?
                                            ORDER BY page_no
                                        ", [$emp_id]);
                                        }


                                    } else {
                                        $register_already_list = [];
                                    }
                                @endphp
                                @forelse ($register_already_list as $item)
                                    <tr>
                                        <td>
                                            <input type="checkbox" class="checkbox-modern delete-checkbox checkSingle"
                                                value="{{ $item->page_no }}">
                                        </td>
                                        <td style="font-weight: 500;">{{ $item->responsibility }}</td>
                                        <td><span class="badge"
                                                style="background: var(--primary); color: white; padding: 4px 8px; border-radius: 6px;">{{ $item->role_id }}</span>
                                        </td>
                                        {{-- <td>
                                            <input type="checkbox" class="checkbox-modern insertcheckbox"
                                                name="insert_right[]" @if ($item->insert_right == 'Y') checked @endif
                                                value="Y">
                                        </td>
                                        <td>
                                            <input type="checkbox" class="checkbox-modern updatecheckbox"
                                                name="update_right[]" @if ($item->update_right == 'Y') checked @endif
                                                value="Y">
                                        </td>
                                        <td>
                                            <input type="checkbox" class="checkbox-modern deletecheckbox"
                                                name="delete_right[]" @if ($item->delete_right == 'Y') checked @endif
                                                value="Y">
                                        </td> --}}
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center"
                                            style="padding: 30px; color: var(--gray);">
                                            <i class="material-icons-round"
                                                style="font-size: 3rem; margin-bottom: 10px;">inbox</i>
                                            <br>No rights assigned yet
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Available Rights Card -->
                <div class="rights-card" data-aos="fade-left">
                    <div class="rights-header">
                        <h4 class="rights-title">
                            <i class="material-icons-round">add_circle</i>
                            Available Rights
                        </h4>
                    </div>
                    <div class="rights-body">
                        <div class="module-grid">
                            <div class="form-group-modern">
                                <label class="form-label-modern">Module</label>
                                <select class="form-control-modern select2" name="module_id" id="module_id" required>
                                    <option value="">Select Module</option>
                                    @php
                                        $module_list = DB::select("select responsibility,module_id from all_rights
                                        where child_page_no is null and module_id is not null
                                        order by module_id");
                                    @endphp
                                    @forelse ($module_list as $item)
                                        <option value="{{ $item->module_id }}">{{ $item->responsibility }}</option>
                                    @empty
                                    @endforelse
                                </select>
                            </div>
                            <div class="form-group-modern">
                                <label class="form-label-modern">Sub Module</label>
                                <select class="form-control-modern select2" name="sub_module_id" id="sub_module_id" required>
                                    <option value="">Select Sub Module</option>
                                </select>
                            </div>
                        </div>

                        <table class="table-modern">
                            <thead>
                                <tr>
                                    <th>Add Right</th>
                                    <th>Responsibility</th>
                                </tr>
                            </thead>
                            <tbody id="permission_tbody">
                                <tr>
                                    <td colspan="2" class="text-center" style="padding: 30px; color: var(--gray);">
                                        <i class="material-icons-round"
                                            style="font-size: 3rem; margin-bottom: 10px;">category</i>
                                        <br>Select a module to view available rights
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif
    <!-- Employee Search Modal -->
    <div class="modal fade modal-modern" id="employeeSearchModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">
                        <i class="material-icons-round">search</i>
                        Search Employee
                    </h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div id="loader">
                        <div class="spinner-modern"></div>
                        <p>Loading employee data...</p>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="search-modern">
                                <i class="material-icons-round search-icon">search</i>
                                <input type="text" id="searchInput" placeholder="Search by name or employee ID...">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <select class="form-control-modern" id="statusDropdown">
                                <option value="" selected>All Status</option>
                                <option value="Active">Active</option>
                                <option value="Left">Left</option>
                                <option value="Release">Release</option>
                                <option value="Resign">Resign</option>
                                <option value="Terminated">Terminated</option>
                                <option value="Death">Death</option>
                                <option value="Retire">Retire</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button class="btn-modern" id="refreshModalContent" style="width: 100%;">
                                <i class="material-icons-round">refresh</i>
                                Refresh
                            </button>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table id="employeeTable" class="display" style="width:100%">
                            <thead>
                                <tr>
                                    <th>Picture</th>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Father Name</th>
                                    <th>Status</th>
                                    <th>Designation</th>
                                    <th>Project</th>
                                    <th>Faculty</th>
                                    <th>Department</th>
                                    <th>Web Access</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Initialize AOS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Toastr -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            AOS.init({
                duration: 800,
                easing: 'ease-in-out',
                once: true
            });

            // Your existing JavaScript functionality would be integrated here
            // All the original jQuery code would be maintained

            // Show profile and rights management when employee is selected
            @if (isset($show_all_view) && $show_all_view == true)
                document.getElementById('profileDisplay').style.display = 'block';
                document.getElementById('rightsManagement').style.display = 'block';
            @endif
        });
    </script>

    <!-- Include your existing script files and JavaScript -->
    @section('script')
        <script src="{{ asset('public/assets/node_modules/wizard/jquery.steps.min.js') }}"></script>
        <script src="{{ asset('public/assets/node_modules/wizard/jquery.validate.min.js') }}"></script>
        <script src="{{ asset('public/assets/node_modules/sweetalert2/dist/sweetalert2.min.js') }}"></script>
        <script src="{{ asset('public/assets/node_modules/dropify/dist/js/dropify.min.js') }}"></script>
        <script src="{{ asset('public/assets/node_modules/inputmask/dist/min/jquery.inputmask.bundle.min.js') }}"></script>

        <!-- DataTables JS -->
        <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.6/js/jquery.dataTables.min.js">
        </script>
        <!-- DataTables Buttons JS -->
        <script type="text/javascript" charset="utf8"
            src="https://cdn.datatables.net/buttons/2.1.0/js/dataTables.buttons.min.js"></script>
        <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js">
        </script>
        <script type="text/javascript" charset="utf8"
            src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
        <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js">
        </script>
        <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.1.0/js/buttons.html5.min.js">
        </script>
        <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.1.0/js/buttons.print.min.js">
        </script>
        <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.1.0/js/buttons.colVis.min.js">
        </script>

        <!-- Your existing JavaScript code would be integrated here -->
        <script>
            // All your existing jQuery code would be maintained here
            $(document).ready(function() {

                $('#emp_id').select2({
                    width: '100%',
                    templateResult: formatEmployee,
                    templateSelection: formatEmployeeSelection
                });

                function formatEmployee(employee) {
                    if (!employee.id) {
                        return employee.text;
                    }

                    var designation = $(employee.element).data('designation') || '';
                    var department = $(employee.element).data('department') || '';

                    var designationText = designation ? designation + ' - ' : '';
                    var departmentText = department ? department : '';

                    var $employee = $(
                        '<div class="employee-item">' +
                        '<strong>' + employee.text + '</strong><br>' +
                        '<span>' + designationText + departmentText + '</span>' +
                        '</div>'
                    );

                    return $employee;
                }


                function formatEmployeeSelection(employee) {
                    if (!employee.id) {
                        return employee.text;
                    }
                    return employee.text;
                }


                var dataTable = $('#employeeTable').DataTable({
                    columns: [{
                            data: 'image',
                            render: function(data, type, row) {
                                if (type === 'display') {
                                    return data;
                                }
                                return data;
                            }
                        },
                        {
                            data: 'emp_id',
                            render: function(data, type, row) {
                                if (type === 'display') {
                                    return '<button class="btn btn-outline-success" onclick="submitFormWithEmployeeID(' +
                                        data + ')">' + data + '</button>';
                                }
                                return data;
                            }
                        },
                        {
                            data: 'emp_name'
                        },
                        {
                            data: 'father_name'
                        },
                        {
                            data: 'emp_status'
                        },
                        {
                            data: 'designation'
                        },
                        {
                            data: 'project'
                        },
                        {
                            data: 'faculty_short_name'
                        },
                        {
                            data: 'department_name'
                        },
                        {
                            data: 'web_access'
                        }

                    ],
                    dom: 'Blfrtip',
                    buttons: [{
                        extend: 'collection',
                        text: 'Actions',
                        buttons: ['copy', 'csv', 'excel', 'pdf', 'print', 'colvis']
                    }]
                });

                $('#searchInput').on('keyup', function(e) {
                    if (e.key === 'Enter') {
                        var searchValue = $('#searchInput').val();
                        var selectedStatus = $('#statusDropdown').val();
                        if (searchValue.trim() === '') {
                            swal({
                                title: "Please enter a search term !",
                                icon: "info",
                                timer: 1100
                            });
                        } else {
                            showLoader();
                            emp_search_function(searchValue, selectedStatus);
                        }
                    }
                });

                $('#statusDropdown').change(function(e) {
                    e.preventDefault();
                    var searchValue = $('#searchInput').val();
                    var selectedStatus = $('#statusDropdown').val();
                    showLoader(); // Show loader while fetching data
                    emp_search_function(searchValue, selectedStatus);
                });

                function showLoader() {
                    $('#loader').show();
                }

                function hideLoader() {
                    $('#loader').hide();
                }

                function emp_search_function(searchValue, selectedStatus) {
                    var searchValue = searchValue;
                    var selectedStatus = selectedStatus;

                    $.ajax({
                        url: "{{ route('emp-search-modal') }}",
                        method: "GET",
                        data: {
                            search_emp: searchValue,
                            emp_status: selectedStatus,
                        },
                        success: function(data) {
                            hideLoader();
                            if (data.length === 0) {
                                swal({
                                    title: " Oops!",
                                    text: " Employee Not Found ",
                                    icon: "warning",
                                    timer: 1100

                                });
                                dataTable.clear().draw();
                            } else {
                                dataTable.clear().rows.add(data).draw();
                                $('#searchCount').text(data.length + ' - Entries Found');
                            }

                        },
                        error: function(xhr, status, error) {
                            swal({
                                title: " Oops!",
                                text: " Employee Not Found ! Enter Search Term",
                                icon: "error",
                            });
                            console.error(xhr.responseText);
                            hideLoader();
                        }
                    });
                };

                $('#reportButton').click(function() {
                    showLoader();
                    fetchEmployees();
                });

                function fetchEmployees() {
                    $.ajax({
                        url: "{{ route('get-dept-emp') }}",
                        method: "GET",
                        success: function(data) {
                            hideLoader();
                            if (data.length === 0) {
                                swal({
                                    title: " Oops!",
                                    text: " Employee Not Found ",
                                    icon: "warning",
                                    timer: 1100

                                });
                                dataTable.clear().draw();
                            } else {
                                dataTable.clear().rows.add(data).draw();
                                $('#searchCount').text(data.length + ' - Entries Found');
                            }
                        },
                        error: function(xhr, status, error) {
                            swal({
                                title: " Oops!",
                                text: " Employee Not Found !",
                                icon: "error",
                            });
                            console.error(xhr.responseText);
                            hideLoader();
                        }
                    });
                }

                $('#refreshModalContent').click(function() {
                    $('#searchInput').val('');
                    $('#statusDropdown').val('');
                    dataTable.clear().draw();
                    $('#searchCount').text('');

                });
                $('#employeeTable').on('click', 'button', function() {
                    var empId = $(this).text();
                    submitFormWithId(empId);
                });

                function submitFormWithId(empId) {
                    // $('#permission_form input[name="emp_id"]').val(empId);
                    $('#emp_id').val(empId).trigger('change');
                    $('#permission_form').submit();
                    $('#modal-xl').modal('hide');
                }

                $('#search_employee').click(function(e) {
                    e.preventDefault();

                    var searchButton = document.getElementById('search_employee');
                    var empIdInput = document.getElementById('emp_id');
                    var empId = empIdInput.value.trim();

                    if (empId === '') {

                        $('#modal-xl').modal('show');
                    } else {

                        $('#permission_form').submit();
                    }
                });
            });
        </script>

        @if (isset($show_all_view))
            @if ($show_all_view == true)
                <script>
                    $('.profiledata').show();
                </script>
            @endif
        @endif

        <script>
            $("#module_id").change(function(e) {
                e.preventDefault();

                var module_id = $(this).val();
                $.ajax({
                    url: "{{ url('/acl/oldnew/assign-rights-to-user/create/getdata') }}",
                    method: "GET",
                    data: {
                        'module_id': module_id,
                    },
                    success: function(data) {
                        $("#sub_module_id").html(data.response.sub_module_dropdown);
                        $("#permission_tbody").empty();
                    }
                });
            })

            $("#sub_module_id").change(function(e) {
                e.preventDefault();

                var page_no = $(this).val();
                var emp_id = $('#emp_id').val();

                $.ajax({
                    url: "{{ url('/acl/oldnew/assign-rights-to-user/create/getdata/forpermisson') }}",
                    method: "GET",
                    data: {
                        'page_no': page_no,
                        'emp_id': emp_id,
                    },
                    success: function(data) {
                        $("#permission_tbody").html(data.response.permission_dropdown);

                    }
                });
            })

            $(document).on('click', '.assignpermission', function() {
                var emp_id = $(this).attr('data-empid');
                var page_no = $(this).attr('data-pageno');
                var button = $(this);
                var row = button.closest('tr');
                $.ajax({
                    url: "{{ url('/acl/oldnew/assign-rights-to-user/store') }}",
                    type: "GET",
                    data: {
                        'page_no': page_no,
                        'emp_id': emp_id,
                    },
                    success: function(response) {
                        if (response.success) {
                            // Slide up and remove the row
                            row.slideUp('slow', function() {
                                row.remove();

                                // Append the item row to the table body
                                $('.already_assign_tbody').empty();
                                $('.already_assign_tbody').append(response.itemRow);

                                // Show toastr success message
                                toastr.options = {
                                    "showDuration": "300",
                                    "hideDuration": "6000",
                                    "timeOut": "9000",
                                }
                                toastr.success('Added successfully.');
                            });
                        }
                        if (response.error) {
                            toastr.options = {
                                "showDuration": "300",
                                "hideDuration": "6000",
                                "timeOut": "9000",
                            }
                            toastr.error(
                                'Page number not provided. Please provide a valid page number before assigning rights.'
                            );
                        }
                    }
                });
            });

            $('#delete-selected').click(function() {
                var emp_id = $('#emp_id').val();
                var selectedItems = [];
                $('.delete-checkbox:checked').each(function() {
                    selectedItems.push($(this).val());
                });
                // Perform AJAX request to delete the selected items
                $.ajax({
                    url: "{{ url('/acl/oldnew/assign-rights-to-user/delete') }}",
                    type: "GET",
                    data: {
                        'selectedItems': selectedItems,
                        'emp_id': emp_id,
                    },
                    success: function(response) {
                        if (response.success) {
                            // Perform any necessary actions on success
                            // (e.g., remove the deleted items from the UI)
                            toastr.options = {
                                "showDuration": "300",
                                "hideDuration": "6000",
                                "timeOut": "9000",
                            }
                            toastr.error('Deleted Successfully.');
                            $('.delete-checkbox:checked').closest('tr').remove();
                            $('#sub_module_id').empty();
                            $('#sub_module_id').append('<option value="">Select Sub Module</option>');
                            $('#module_id').empty();
                            $('#module_id').html(response.module_list);
                            // $('#module_id').append('<option value="" selected>Select Module</option>');
                            $('#permission_tbody').empty();
                        }
                        if (response.error) {
                            toastr.options = {
                                "showDuration": "300",
                                "hideDuration": "6000",
                                "timeOut": "9000",
                            }
                            toastr.error(
                                'Page number not provided. Please provide a valid page number before delete rights.'
                            );
                        }
                    }
                });
            });

            $(document).ready(function() {
                $("#checkedAll").change(function() {
                    if (this.checked) {
                        $(".checkSingle").each(function() {
                            this.checked = true;
                        });
                    } else {
                        $(".checkSingle").each(function() {
                            this.checked = false;
                        });
                    }
                });

                $(".checkSingle").click(function() {
                    if ($(this).is(":checked")) {
                        var isAllChecked = 0;

                        $(".checkSingle").each(function() {
                            if (!this.checked)
                                isAllChecked = 1;
                        });

                        if (isAllChecked == 0) {
                            $("#checkedAll").prop("checked", true);
                        }
                    } else {
                        $("#checkedAll").prop("checked", false);
                    }
                });
            });
        </script>

        <script>
            $(document).ready(function() {
                $('#submitButton').on('click', function(e) {
                    e.preventDefault(); // Prevent the default form submission

                    var emp_id = $('#emp_id').val();

                    var insertitem = [];
                    $('.insertcheckbox').each(function() {
                        if ($(this).is(':checked')) {
                            insertitem.push($(this).val());
                        } else {
                            insertitem.push('null');
                        }
                    });

                    var updateitem = [];
                    $('.updatecheckbox').each(function() {
                        if ($(this).is(':checked')) {
                            updateitem.push($(this).val());
                        } else {
                            updateitem.push('null');
                        }
                    });

                    var deleteitem = [];
                    $('.deletecheckbox').each(function() {
                        if ($(this).is(':checked')) {
                            deleteitem.push($(this).val());
                        } else {
                            deleteitem.push('null');
                        }
                    });

                    var pagenoitem = [];
                    $('.pagenocheckbox').each(function() {
                        pagenoitem.push($(this).val());
                    });

                    $.ajax({
                        url: "{{ url('/acl/oldnew/assign-rights-to-user/update-checkboxes') }}",
                        type: "GET",
                        data: {
                            'insertitem': insertitem,
                            'updateitem': updateitem,
                            'deleteitem': deleteitem,
                            'pagenoitem': pagenoitem,
                            'emp_id': emp_id,
                        },
                        success: function(response) {
                            if (response.success) {
                                // Perform any necessary actions on success
                                // (e.g., remove the deleted items from the UI)
                                toastr.options = {
                                    "showDuration": "300",
                                    "hideDuration": "6000",
                                    "timeOut": "9000",
                                }
                                toastr.success('Updated Successfully.');
                            }
                            if (response.error) {
                                toastr.options = {
                                    "showDuration": "300",
                                    "hideDuration": "6000",
                                    "timeOut": "9000",
                                }
                                toastr.error(
                                    'Page number not provided. Please provide a valid page number before Update rights.'
                                );
                            }
                        }
                    });
                });
            });
        </script>

    @endsection
