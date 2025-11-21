@php
    if (config('database.default') === 'oracle') {
        $userinfo = Session::get('userinfo');
        $userid = $userinfo->emp_id;
        $user_name = $userinfo->emp_name;
        $emp_nature_id = $userinfo->appointment_nature_id;

        if (Auth::user()->admin_user == 'Y') {
            $module_list = DB::select("select responsibility,module_id from all_Rights
            where child_page_no is null and module_id is not null and module_id != 100 and module_id != 10000
            order by module_id");

            if ($module_list) {
                foreach ($module_list as $key => $menu) {
                    $get_submodule_list = DB::table('all_rights')
                        ->select('*')
                        ->where(['child_page_no' => $menu->module_id, 'description' => 'Sub Module'])
                        ->orderby('page_no', 'asc')
                        ->get();

                    $admin_menus[$key] = [
                        'menu' => $menu,
                        'submodules' => $get_submodule_list,
                    ];

                    if (isset($get_submodule_list)) {
                        foreach ($get_submodule_list as $subkey => $submenu) {
                            $get_permission_list = DB::select(
                                "select url,responsibility,page_no,'Add' as add_right
                            from all_rights a
                            where module_id='" .
                                    $menu->module_id .
                                    "'
                            and child_page_no='" .
                                    $submenu->page_no .
                                    "'
                            and main_screen_view_ums='Y'
                            or
                            module_id='" .
                                    $menu->module_id .
                                    "'
                            and child_page_no='" .
                                    $submenu->page_no .
                                    "'
                            and main_screen_view_ums='S'
                            order by child_page_no,page_no",
                            );

                            $admin_menus[$key]['submodules'][$subkey]->permissions = $get_permission_list;

                            if (isset($get_permission_list)) {
                                foreach ($get_permission_list as $pkey => $data) {
                                    $get_inner_list = DB::select(
                                        "select * from all_rights where main_screen_view_ums='Y' and child_page_no='" .
                                            $data->page_no .
                                            "' order by child_page_no,page_no",
                                    );
                                    $admin_menus[$key]['submodules'][$subkey]->permissions[$pkey]->inner_list = $get_inner_list;
                                }
                            }
                        }
                    }
                }
            }
        } else {
            $register_already_list1 = DB::select(
                "select
               ROWIDTOCHAR(rowid) as id,
                emp_id,
                entry_user,
                (select responsibility from all_rights where page_no=a.page_no)
responsibility,
                page_no,
                view_right,
                insert_right,
                update_right,
                delete_right,
                role_id
                from employee_rights a
                where emp_id='" .
                    Auth::user()->emp_id .
                    "'
                order by page_no",
            );

            $register_already_list2 = DB::select(
                "select
                  ROWIDTOCHAR(rowid) as id,
                emp_id,
                entry_user,
                (select responsibility from all_rights where page_no=a.page_no) responsibility,
                page_no,
                view_right,
                insert_right,
                update_right,
                delete_right,
                role_id,
                (select name from aclon_roles where id=a.role_id) role_name
                from aclon_role_rights a
                where role_id='" .
                    Auth::user()->role_id .
                    "'
                order by page_no",
            );

            $result1 = [];
            $result2 = [];

            foreach ($register_already_list1 as $key => $value) {
                $result1[] = $value->page_no;
            }

            foreach ($register_already_list2 as $key => $value) {
                $result2[] = $value->page_no;
            }

            $employee_rights_list = array_unique(array_merge($result1, $result2));

            $unique_numbers = [];
            foreach ($employee_rights_list as $key => $item) {
                $module_lists = DB::table('all_rights')->where('page_no', $item)->first();
                if ($module_lists) {
                    $data_array = (array) $module_lists;
                    $lowercase_result = [];
                    foreach ($data_array as $key => $value) {
                        $lowercase_result[strtolower($key)] = $value;
                    }
                    $module_list = (object) $lowercase_result;
                }
                if (isset($module_list)) {
                    if (!in_array($module_list->module_id, $unique_numbers)) {
                        $unique_numbers[] = $module_list->module_id;
                    }
                }
            }

            $get_final_menu_lists = DB::table('all_rights')
                ->whereIn('page_no', $unique_numbers)
                ->where('module_id', '!=', 100)
                ->whereNull('child_page_no')
                ->get();

            $employee_menus = [];
            foreach ($get_final_menu_lists as $mkey => $menu) {
                $unique_numbers = [];
                foreach ($employee_rights_list as $key => $item) {
                    $module_list = DB::table('all_rights')->where('page_no', $item)->first();
                    if (isset($module_list)) {
                        if (!in_array($module_list->child_page_no, $unique_numbers)) {
                            $unique_numbers[] = $module_list->child_page_no;
                        }
                    }
                }

                $get_submodule_list = DB::table('all_rights')
                    ->whereIn('page_no', $unique_numbers)
                    ->where('module_id', $menu->module_id)
                    ->orderby('page_no', 'asc')
                    ->get();

                $employee_menus[$mkey] = [
                    'menu' => $menu,
                    'submodules' => $get_submodule_list,
                ];

                if (isset($get_submodule_list)) {
                    foreach ($get_submodule_list as $skey => $submenu) {
                        $unique_numbers = [];
                        foreach ($employee_rights_list as $key => $item) {
                            $module_list = DB::table('all_rights')->where('page_no', $item)->first();
                            if (isset($module_list)) {
                                if (!in_array($module_list->page_no, $unique_numbers)) {
                                    $unique_numbers[] = $module_list->page_no;
                                }
                            }
                        }
                        $get_permission_list = DB::table('all_rights')
                            ->whereIn('page_no', $unique_numbers)
                            ->where('child_page_no', $submenu->page_no)
                            ->where('main_screen_view_ums', 'Y')
                            ->orderby('page_no', 'asc')
                            ->get();

                        $employee_menus[$mkey]['submodules'][$skey]->permissions = $get_permission_list;
                    }
                }
            }
        }
    } else {
        $userinfo = Session::get('userinfo');
        $userid = $userinfo->emp_id;
        $user_name = $userinfo->emp_name;
        $emp_nature_id = $userinfo->appointment_nature_id;

        if (Auth::user()->admin_user == 'Y') {
            $module_list = DB::select("select responsibility,module_id from all_rights
            where child_page_no is null and module_id is not null and module_id != 100 and module_id != 10000
            order by module_id");

            if ($module_list) {
                foreach ($module_list as $key => $menu) {
                    $get_submodule_list = DB::table('all_rights')
                        ->select('*')
                        ->where(['child_page_no' => $menu->module_id])
                        ->orderby('page_no', 'asc')
                        ->get();

                    $admin_menus[$key] = [
                        'menu' => $menu,
                        'submodules' => $get_submodule_list,
                    ];

                    if (isset($get_submodule_list)) {
                        foreach ($get_submodule_list as $subkey => $submenu) {
                            $get_permission_list = DB::select(
                                "select url,responsibility,page_no,'Add' as add_right
                            from all_rights a
                            where module_id='" .
                                    $menu->module_id .
                                    "'
                            and child_page_no='" .
                                    $submenu->page_no .
                                    "'
                            and main_screen_view_ums='Y'
                            or
                            module_id='" .
                                    $menu->module_id .
                                    "'
                            and child_page_no='" .
                                    $submenu->page_no .
                                    "'
                            and main_screen_view_ums='S'
                            order by child_page_no,page_no",
                            );

                            $admin_menus[$key]['submodules'][$subkey]->permissions = $get_permission_list;

                            if (isset($get_permission_list)) {
                                foreach ($get_permission_list as $pkey => $data) {
                                    $get_inner_list = DB::select(
                                        "select * from all_rights where main_screen_view_ums='Y' and child_page_no='" .
                                            $data->page_no .
                                            "' order by child_page_no,page_no",
                                    );
                                    $admin_menus[$key]['submodules'][$subkey]->permissions[
                                        $pkey
                                    ]->inner_list = $get_inner_list;
                                }
                            }
                        }
                    }
                }
            }
        } else {
            // Fetch employee rights
            $register_already_list1 = DB::select(
                "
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
    WHERE emp_id = '" .
                    Auth::user()->emp_id .
                    "'
    ORDER BY page_no
",
            );

            $register_already_list2 = DB::select(
                "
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
        role_id,
        (SELECT name FROM aclon_roles WHERE id = a.role_id) AS role_name
    FROM aclon_role_rights a
    WHERE role_id = '" .
                    Auth::user()->role_id .
                    "'
    ORDER BY page_no
",
            );

            // Convert results to lowercase keys if needed
            $register_already_list1 = fetchLowercaseResults($register_already_list1);
            $register_already_list2 = fetchLowercaseResults($register_already_list2);

            // Merge page_nos
            $result1 = array_column($register_already_list1, 'page_no');
            $result2 = array_column($register_already_list2, 'page_no');
            $employee_rights_list = array_unique(array_merge($result1, $result2));

            // Step 1: Get unique modules
            $unique_module_ids = [];
            foreach ($employee_rights_list as $page_no) {
                $module = DB::table('all_rights')->where('page_no', $page_no)->first();
                    $module = fetchLowercaseResults($module);

                if ($module && !in_array($module->module_id, $unique_module_ids)) {
                    $unique_module_ids[] = $module->module_id;
                }
            }

            // Step 2: Get final menus (modules)
            $get_final_menu_lists = DB::table('all_rights')
                ->whereIn('page_no', $unique_module_ids)
                ->where('module_id', '!=', 100)
                ->whereNull('child_page_no')
                ->get();
            $get_final_menu_lists = fetchLowercaseResults($get_final_menu_lists);

            // Step 3: Build employee menus
            $employee_menus = [];
            foreach ($get_final_menu_lists as $mkey => $menu) {
                // Get submodules for this module
                $submodule_page_nos = [];
                foreach ($employee_rights_list as $page_no) {
                    $row = DB::table('all_rights')->where('page_no', $page_no)->first();
                    $row = fetchLowercaseResults($row);

                    if ($row && $row->module_id == $menu->module_id && $row->child_page_no != null) {
                        if (!in_array($row->child_page_no, $submodule_page_nos)) {
                            $submodule_page_nos[] = $row->child_page_no;
                        }
                    }
                }

                $get_submodule_list = DB::table('all_rights')
                    ->whereIn('page_no', $submodule_page_nos)
                    ->where('module_id', $menu->module_id)
                    ->orderby('page_no', 'asc')
                    ->get();
                $get_submodule_list = fetchLowercaseResults($get_submodule_list);

                $employee_menus[$mkey] = [
                    'menu' => $menu,
                    'submodules' => $get_submodule_list,
                ];

                // Step 4: Get tabs for each submodule
                foreach ($get_submodule_list as $skey => $submenu) {
                    $tab_page_nos = [];
                    foreach ($employee_rights_list as $page_no) {
                        $row = DB::table('all_rights')->where('page_no', $page_no)->first();
                    $row = fetchLowercaseResults($row);

                        if (
                            $row &&
                            $row->child_page_no == $submenu->page_no &&
                            !in_array($row->page_no, $tab_page_nos)
                        ) {
                            $tab_page_nos[] = $row->page_no;
                        }
                    }
                    // dd($tab_page_nos,$submenu->page_no);
$get_permission_list = [];
                    // $get_permission_list = DB::table('all_rights')
                    //     ->whereIn('page_no', $tab_page_nos)
                    //     ->where('child_page_no', $submenu->page_no)
                    //     // ->where('main_screen_view_ums', 'Y')
                    //     ->orderby('page_no', 'asc')
                    //     ->get();

    //                           $get_permission_list = DB::table('all_rights')
    // ->whereIn('page_no', $tab_page_nos)
    // ->where('child_page_no', $submenu->page_no)
    // ->whereNotNull('url')
    // ->where('url', '!=', '')
    // ->orderBy('page_no', 'asc')
    // ->get();

                        $get_permission_list = DB::table('all_rights')
    ->whereIn('page_no', $tab_page_nos)
    ->where('child_page_no', $submenu->page_no)
    // ->where('in_up_del_applicable', 'Y')
    ->whereIn('main_screen_view_ums', ['Y','S','NULL',null,''])
    ->orderBy('page_no', 'asc')
    ->get();


                    $get_permission_list = fetchLowercaseResults($get_permission_list);

                    $employee_menus[$mkey]['submodules'][$skey]->permissions = $get_permission_list;
                }
            }
        }
    }
@endphp

<!-- Import Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<!-- Import Material Icons -->
<link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">
<!-- Import Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<!-- Import Animate.css -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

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

        --sidebar-width: 280px;
        --sidebar-collapsed-width: 80px;
        --header-height: 70px;
    }

    /* Layout Structure */
    body {
        padding-left: var(--sidebar-width);
        min-height: 100vh;
        transition: padding-left 0.3s ease;
    }

    /* Modern Sidebar Styles */
    .sidebar {
        position: fixed;
        top: 0;
        left: 0;
        bottom: 0;
        width: var(--sidebar-width);
        background: white;
        box-shadow: var(--shadow-md);
        z-index: 999;
        overflow-y: auto;
        transition: width 0.3s ease;
        border-right: 1px solid rgba(0, 0, 0, 0.05);
        padding-top: var(--header-height);
    }

    .sidebar-collapsed .sidebar {
        width: var(--sidebar-collapsed-width);
    }

    .sidebar-collapsed {
        padding-left: var(--sidebar-collapsed-width);
    }

    .sidebar-nav {
        padding: 15px 0;
        height: calc(100vh - var(--header-height));
        overflow-y: auto;
    }

    .navbar-toggler {
        border: none;
        padding: 12px 15px;
        margin-left: 10px;
        transition: var(--transition);
        display: none;
    }

    .navbar-toggler:focus {
        outline: none;
        box-shadow: none;
    }

    .navbar-toggler-icon {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba(67, 97, 238, 1)' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
    }

    .nav-item {
        position: relative;
        margin: 2px 0;
    }

    .nav-link {
        color: var(--dark) !important;
        font-family: 'Poppins', sans-serif;
        font-weight: 500;
        padding: 12px 20px !important;
        border-radius: 8px;
        transition: var(--transition);
        display: flex;
        align-items: center;
        font-size: 0.95rem;
        white-space: nowrap;
    }

    .nav-link:hover {
        background: rgba(67, 97, 238, 0.05);
        color: var(--primary) !important;
        transform: translateX(5px);
    }

    .nav-link i {
        margin-right: 10px;
        font-size: 1.1rem;
        color: var(--primary);
        transition: var(--transition);
        min-width: 24px;
        text-align: center;
    }

    .nav-link:hover i {
        color: var(--secondary);
    }

    .dropdown-toggle::after {
        margin-left: auto;
        transition: var(--transition);
    }

    .dropdown-menu {
        border: none;
        border-radius: 8px;
        box-shadow: var(--shadow-lg);
        padding: 5px 0;
        margin: 5px 0;
        border-left: 3px solid var(--primary);
        animation: fadeIn 0.2s ease-out forwards;
        opacity: 0;
        transform: translateY(10px);
    }

    @keyframes fadeIn {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .dropdown-item {
        padding: 10px 20px !important;
        color: var(--dark);
        font-weight: 500;
        font-size: 0.9rem;
        transition: var(--transition);
        position: relative;
        white-space: nowrap;
    }

    .dropdown-item:hover {
        background: rgba(67, 97, 238, 0.1);
        color: var(--primary);
        transform: translateX(5px);
    }

    .dropdown-item::before {
        content: "";
        position: absolute;
        left: 10px;
        top: 50%;
        transform: translateY(-50%);
        width: 5px;
        height: 5px;
        background: var(--primary);
        border-radius: 50%;
        opacity: 0;
        transition: var(--transition);
    }

    .dropdown-item:hover::before {
        opacity: 1;
        left: 15px;
    }

    .submenu {
        position: absolute;
        left: 100%;
        top: 0;
        min-width: 220px;
        z-index: 1000;
        display: none;
        box-shadow: var(--shadow-xl);
        border-left: none;
    }

    .submenu-left {
        right: 100%;
        left: auto;
    }

    .nav-item:hover>.dropdown-menu {
        display: block;
    }

    .dropdown-menu>li:hover>.submenu {
        display: block;
    }

    /* Scrollbar styling */
    .inner-inner-submenu {
        max-height: 300px;
        overflow-y: auto;
        scrollbar-width: thin;
        scrollbar-color: var(--primary) rgba(0, 0, 0, 0.05);
    }

    .inner-inner-submenu::-webkit-scrollbar {
        width: 6px;
    }

    .inner-inner-submenu::-webkit-scrollbar-track {
        background: rgba(0, 0, 0, 0.05);
        border-radius: 3px;
    }

    .inner-inner-submenu::-webkit-scrollbar-thumb {
        background-color: var(--primary);
        border-radius: 3px;
    }

    /* Collapsed Sidebar Styles */
    .sidebar-collapsed .sidebar-nav .nav-link span {
        display: none;
    }

    .sidebar-collapsed .sidebar-nav .dropdown-toggle::after {
        display: none;
    }

    .sidebar-collapsed .sidebar-nav .nav-link {
        justify-content: center;
        padding: 12px 0 !important;
    }

    .sidebar-collapsed .sidebar-nav .nav-link i {
        margin-right: 0;
    }

    /* Toggle Button */
    .sidebar-toggle {
        position: fixed;
        left: 10px;
        top: calc(var(--header-height) + 10px);
        z-index: 1000;
        background: white;
        border: none;
        border-radius: 50%;
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: var(--shadow-md);
        cursor: pointer;
        transition: var(--transition);
    }

    .sidebar-toggle:hover {
        background: var(--primary);
        color: white;
    }

    .sidebar-collapsed .sidebar-toggle {
        left: 50%;
        transform: translateX(-50%);
    }

    /* Responsive adjustments */
    @media (max-width: 1199px) {
        body {
            padding-left: 0;
        }

        .sidebar {
            transform: translateX(-100%);
            transition: transform 0.3s ease;
        }

        .sidebar-show .sidebar {
            transform: translateX(0);
        }

        .navbar-toggler {
            display: block;
        }

        .sidebar-toggle {
            display: none;
        }
    }

    @media (max-width: 991px) {
        .submenu {
            position: static;
            box-shadow: none;
            border-left: 3px solid var(--primary);
        }

        .dropdown-menu {
            margin-left: 15px;
        }
    }

    @media (max-width: 604px) {
        .smallscreenplbtn {
            display: block;
        }
    }
</style>

<!-- Sidebar Toggle Button -->
<button class="sidebar-toggle" id="sidebarToggle">
    <i class="fas fa-chevron-left"></i>
</button>

<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <div class="sidebar-nav">
        <ul class="navbar-nav">
            {{-- Home START --}}
            <li class="nav-item dropdown dropdown2">
                <a class="nav-link dropdown-toggle" href="javascript:void(0)" data-toggle="dropdown"
                    aria-expanded="false">
                    <i class="fas fa-home"></i> <span>Home</span>
                </a>
                <ul class="dropdown-menu dropdown-menu2">
                    <li><a class="dropdown-item" href="#">
                            <i class="fas fa-user"></i> Profile &raquo</a>
                        <ul class="submenu dropdown-menu dropdown-menu2">
                            <li><a class="dropdown-item" href="{{ route('my-profile') }}">Update Password</a></li>
                            <li><a class="dropdown-item" href="{{ route('edit-emp-profile') }}">View and Edit My
                                    Profile</a></li>
                        </ul>
                    </li>
                    <li><a class="dropdown-item" href="#">
                            <i class="fas fa-users"></i> Employee Accounts &raquo</a>
                        <ul class="submenu dropdown-menu dropdown-menu2">
                            <li><a class="dropdown-item" href="{{ route('leave-listing') }}">Employee Leave
                                    Management</a></li>
                        </ul>
                    </li>
                    <li><a class="dropdown-item" href="#">
                            <i class="fas fa-tools"></i> Utilities &raquo</a>
                        <ul class="submenu dropdown-menu dropdown-menu2">
                            @if ($emp_nature_id != 9)
                                <li><a class="dropdown-item" href="{{ route('appraisal-filled-list') }}">HR
                                        Appraisal</a></li>
                                <li><a class="dropdown-item" href="{{ route('hod-team-appraisal-list') }}">HR Appraisal
                                        Approval (Hod Approval)</a></li>
                            @endif
                            <li><a class="dropdown-item" href="{{ route('hr-policies-list') }}">HR Policies</a></li>
                            <li><a class="dropdown-item" href="{{ route('emp-payslip') }}">Payslip</a></li>
                            <li><a class="dropdown-item" href="{{ route('phone-ext') }}">Phone Book</a></li>
                            <li><a class="dropdown-item"
                                    href="{{ url('public/tax_certificate/' . $userid . '.pdf') }}">Tax
                                    Certificate</a></li>
                        </ul>
                    </li>
                    <li><a class="dropdown-item" href="#">
                            <i class="fas fa-comment-alt"></i> Complaint Management &raquo</a>
                        <ul class="submenu dropdown-menu dropdown-menu2">
                            <li>
                                <a class="dropdown-item" href="{{ route('complaint_list') }}">Employee Complaint
                                    List</a>
                                <a class="dropdown-item" href="{{ route('complaint_tickets_agent') }}">Student
                                    Complaint List</a>
                            </li>
                        </ul>
                    </li>
                    <li><a class="dropdown-item" href="#">
                            <i class="fas fa-clipboard-check"></i> Filling QEC Proforma &raquo</a>
                        <ul class="submenu dropdown-menu dropdown-menu2">
                            <li><a class="dropdown-item" href="{{ route('faculty-course-review') }}">Faculty Course
                                    Review</a></li>
                        </ul>
                    </li>
                    <li><a class="dropdown-item" href="#">
                            <i class="fas fa-sign-out-alt"></i> Resignation &raquo</a>
                        <ul class="submenu dropdown-menu dropdown-menu2">
                            <li><a class="dropdown-item" href="#">Resignation View</a></li>
                        </ul>
                    </li>
                    @if (auth()->user()->open_clearance)
                        <li><a class="dropdown-item" href="#">
                                <i class="fas fa-clipboard-list"></i> Employee Clearance &raquo</a>
                            <ul class="submenu dropdown-menu dropdown-menu2">
                                <li><a class="dropdown-item" href="{{ route('clearance.show') }}">Clearance List</a>
                                </li>
                            </ul>
                        </li>
                    @endif
                    <li><a class="dropdown-item" href="#">
                            <i class="fas fa-wifi"></i> WIFI Registration</a>
                        <ul class="submenu dropdown-menu dropdown-menu2">
                            <li><a class="dropdown-item" href="{{ route('wifi-registration') }}">WIFI Registration</a>
                            </li>
                        </ul>
                    </li>
                    <li><a class="dropdown-item" href="#">
                            <i class="fas fa-book"></i> Course Registration Request</a>
                        <ul class="submenu dropdown-menu dropdown-menu2">
                            <li><a class="dropdown-item" href="{{ route('emp-course-req-self-list') }}">Course
                                    Registration List</a></li>
                        </ul>
                    </li>
                    <li><a class="dropdown-item" href="#">
                            <i class="fas fa-file-alt"></i> Adamjee and Loan Form &raquo</a>
                        <ul class="submenu dropdown-menu dropdown-menu2">
                            <li><a class="dropdown-item" target="_blank"
                                    href="{{ url('/') }}/public/adamjee/adamjee-In-Patient-Claim-Form.pdf">Adamjee
                                    In-Patient Claim Form</a></li>
                            <li><a class="dropdown-item" target="_blank"
                                    href="{{ url('/') }}/public/adamjee/Adamjee_Status_Change_Form.pdf">Adamjee
                                    Status Change Form</a></li>
                            <li><a class="dropdown-item" target="_blank"
                                    href="{{ url('/') }}/public/adamjee/Employee_Loan_Form.pdf">Employee Loan
                                    Form</a></li>
                        </ul>
                    </li>
                    <li><a class="dropdown-item" href="#">
                            <i class="fas fa-calculator"></i> Accounts &raquo</a>
                        <ul class="submenu dropdown-menu dropdown-menu2">
                            <li><a class="dropdown-item" href="{{ route('loi-listing-remarks') }}">REMARKS FOR
                                    LOI</a></li>
                        </ul>
                    </li>
                    <li><a class="dropdown-item" href="#">
                            <i class="fas fa-flask"></i> Oric &raquo</a>
                        <ul class="submenu dropdown-menu dropdown-menu2">
                            <li><a class="dropdown-item" href="{{ route('general-oric-list') }}">Oric List</a></li>
                        </ul>
                    </li>
                    <li><a class="dropdown-item" href="#">
                            <i class="fas fa-heartbeat"></i> Family Details Insurance &raquo</a>
                        <ul class="submenu dropdown-menu dropdown-menu2">
                            <li><a class="dropdown-item" href="{{ route('family-details-list') }}">Family Details
                                    List</a></li>
                        </ul>
                    </li>
                    <li><a class="dropdown-item" href="#">
                            <i class="fas fa-file-medical"></i> ERB Forms &raquo</a>
                        <ul class="submenu dropdown-menu dropdown-menu2">
                            <li><a class="dropdown-item"
                                    href="{{ url('/') }}/public/erb_forms/HU-ERB_Human_Form_A.doc">HU-ERB Human
                                    Form A</a></li>
                            <li><a class="dropdown-item"
                                    href="{{ url('/') }}/public/erb_forms/HU-ERB_Human_Form_B.doc">HU-ERB Human
                                    Form B</a></li>
                            <li><a class="dropdown-item"
                                    href="{{ url('/') }}/public/erb_forms/HU-ERB_Human_Form_C.doc">HU-ERB Human
                                    Form C</a></li>
                            <li><a class="dropdown-item"
                                    href="{{ url('/') }}/public/erb_forms/Animal_Ethical_Form.doc">Animal Ethical
                                    Form</a></li>
                            <li><a class="dropdown-item"
                                    href="{{ url('/') }}/public/erb_forms/Appendix-For_Animal_Study_Protocol.pdf">Appendix-For_Animal_Study_Protocol</a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </li>
            {{-- Home END --}}

            @if (Auth::user()->admin_user == 'Y')
                @if (isset($admin_menus) && $admin_menus)
                    @foreach ($admin_menus as $key => $admin_menu)
                        <li class="nav-item dropdown dropdown2">
                            <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown"
                                aria-expanded="false">
                                <i class="fas fa-folder"></i> <span>{{ $admin_menu['menu']->responsibility }}</span>
                            </a>
                            @if (isset($admin_menu['submodules']))
                                <ul class="dropdown-menu dropdown-menu2">
                                    @foreach ($admin_menu['submodules'] as $submenu)
                                        <li><a class="dropdown-item" href="#">
                                                <i class="fas fa-folder-open"></i> {{ $submenu->responsibility }}
                                                &raquo</a>
                                            @if (isset($submenu->permissions))
                                                <ul
                                                    class="submenu dropdown-menu dropdown-menu2 @if ($key > 13) submenu-left @endif @if ($submenu->page_no == 10096 || $submenu->page_no == 10114 || $submenu->page_no == 10127) acc_dropdown @endif">
                                                    @foreach ($submenu->permissions as $data)
                                                        <li><a class="dropdown-item"
                                                                @if ($data->url != null) @if (Route::has($data->url)) href="{{ route($data->url) }}" @else href="javascript:void(0)" @endif
                                                                @endif>
                                                                <i class="fas fa-file-alt"></i>
                                                                {{ $data->responsibility }}
                                                                @if ($data->url == null)
                                                                    &raquo
                                                                @endif
                                                            </a>
                                                            @if ($data->url == null)
                                                                @if (isset($data->inner_list) && $data->inner_list)
                                                                    <ul
                                                                        class="submenu dropdown-menu dropdown-menu2 inner-inner-submenu">
                                                                        @foreach ($data->inner_list as $data2)
                                                                            <li><a class="dropdown-item"
                                                                                    @if ($data2->url != null) @if (Route::has($data2->url)) href="{{ route($data2->url) }}" @else href="javascript:void(0)" @endif
                                                                                    @endif>
                                                                                    <i class="fas fa-file"></i>
                                                                                    {{ $data2->responsibility }}</a>
                                                                            </li>
                                                                        @endforeach
                                                                    </ul>
                                                                @endif
                                                            @endif
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </li>
                    @endforeach
                @endif
            @else
                {{-- Employee Menu --}}
                @if (isset($employee_menus) && $employee_menus)
                    @foreach ($employee_menus as $menu)
                        <li class="nav-item dropdown dropdown2">
                            <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown"
                                aria-expanded="false">
                                <i class="fas fa-folder"></i> <span>{{ $menu['menu']->responsibility }}</span>
                            </a>

                            @if (isset($menu['submodules']))
                                <ul class="dropdown-menu dropdown-menu2">
                                    @foreach ($menu['submodules'] as $submenu)
                                        <li><a class="dropdown-item" href="#">
                                                <i class="fas fa-folder-open"></i> {{ $submenu->responsibility }}
                                                &raquo</a>
                                            @if (isset($submenu->permissions))
                                                <ul class="submenu dropdown-menu dropdown-menu2">
                                                    @foreach ($submenu->permissions as $data)
                                                        <li><a class="dropdown-item"
                                                                @if ($data->url != null) @if (Route::has($data->url)) href="{{ route($data->url) }}" @else href="#" @endif
                                                                @endif>
                                                                <i class="fas fa-file-alt"></i>
                                                                {{ $data->responsibility }}
                                                            </a></li>
                                                    @endforeach
                                                </ul>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </li>
                    @endforeach
                @endif
            @endif

            {{-- Logout START --}}
            <li class="nav-item dropdown2 smallscreenplbtn">
                <a class="nav-link" href="{{ route('my-profile') }}" aria-expanded="false">
                    <i class="fas fa-user"></i> <span>Profile</span>
                </a>
            </li>
            <li class="nav-item dropdown2 smallscreenplbtn">
                <a class="nav-link" href="{{ url('logout') }}" aria-expanded="false">
                    <i class="fas fa-sign-out-alt"></i> <span>Logout</span>
                </a>
            </li>
            {{-- Logout END --}}
        </ul>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Sidebar toggle functionality
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebar = document.getElementById('sidebar');
        const body = document.body;

        // Check for saved state in localStorage
        const isCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
        if (isCollapsed) {
            body.classList.add('sidebar-collapsed');
            sidebarToggle.innerHTML = '<i class="fas fa-chevron-right"></i>';
        }

        sidebarToggle.addEventListener('click', function() {
            body.classList.toggle('sidebar-collapsed');

            // Update the icon based on state
            if (body.classList.contains('sidebar-collapsed')) {
                sidebarToggle.innerHTML = '<i class="fas fa-chevron-right"></i>';
                localStorage.setItem('sidebarCollapsed', 'true');
            } else {
                sidebarToggle.innerHTML = '<i class="fas fa-chevron-left"></i>';
                localStorage.setItem('sidebarCollapsed', 'false');
            }
        });

        // Mobile menu toggle
        const mobileToggle = document.querySelector('[data-toggle="collapse"]');
        if (mobileToggle) {
            mobileToggle.addEventListener('click', function() {
                body.classList.toggle('sidebar-show');
            });
        }

        // Close dropdowns when clicking outside
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.dropdown') && !e.target.classList.contains('dropdown-toggle')) {
                const openDropdowns = document.querySelectorAll('.dropdown-menu.show');
                openDropdowns.forEach(dropdown => {
                    dropdown.classList.remove('show');
                });
            }
        });

        // Initialize dropdowns
        const dropdownToggles = document.querySelectorAll('.dropdown-toggle');
        dropdownToggles.forEach(toggle => {
            toggle.addEventListener('click', function(e) {
                e.preventDefault();
                const dropdownMenu = this.nextElementSibling;
                dropdownMenu.classList.toggle('show');

                // Close other dropdowns
                document.querySelectorAll('.dropdown-menu').forEach(menu => {
                    if (menu !== dropdownMenu) {
                        menu.classList.remove('show');
                    }
                });
            });
        });
    });
</script>
