<aside class="left-sidebar">
    <?php
    $userinfo = Session::get('userinfo');
    $gender = $userinfo->gender;
    $user_id = $userinfo->emp_id;

    $ishod = Session::get('ishod');
    $report_to = Session::get('report_to');
    //dd($report_to);
    $verticalMenuData = \App\Models\WebMenu::where('is_menu', 'Y')
        ->whereNull('child_page_no')
        ->with('submenu', 'submenu.subMenuModule', 'submenu.modulePermission')
        ->orderBy('menu_order', 'ASC')
        ->get();

    ?>

    <!-- Sidebar scroll-->
    <div class="scroll-sidebar">
        <!-- User Profile-->
        <div class="user-profile">
            <div class="user-pro-body">

                <div><img
                        src="{{ url('/public/profile_images/' . $user_id . '.jpg') ? url('/public/profile_images/' . $user_id . '.jpg') : asset('/public/profile_images/avatar.png') }}"
                        alt="user-img" class="img-circle"></div>
                <div class="dropdown">
                    <a href="javascript:void(0)" class="dropdown-toggle u-dropdown link hide-menu" data-toggle="dropdown"
                        role="button" aria-haspopup="true" aria-expanded="false">{{ $userinfo->emp_name }}<span
                            class="caret"></span></a>
                    <div class="dropdown-menu animated flipInY">

                        <a href="javascript:void(0)" class="dropdown-item"><i class="ti-user"></i> My Profile</a>
                        <div class="dropdown-divider"></div>
                        <a href="{{ route('logout') }}" class="dropdown-item"><i class="fa fa-power-off"></i> Logout</a>
                    </div>
                </div>
            </div>
        </div>
        <!-- Sidebar navigation-->
        <nav class="sidebar-nav">
            <ul id="sidebarnav">
                <li class="nav-small-cap">
                    <form action="{{ url('/finance/view/search/post') }}" method="GET">
                        <input type="text" class="form-control" name="code" placeholder="Search Transaction.."
                            style="background: #cfd7e9;" required>
                    </form>
                </li>
                {{-- Home START --}}
                <li class="right-side">
                    <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false">
                        <i class="ti-layout-media-right-alt"></i> <span class="hide-menu">Home </span> </a>
                    <ul aria-expanded="false" class="collapse">
                        <li class="ib-hr"><a href="#" class="has-arrow"> Profile </a>
                            <ul aria-expanded="false" class="collapse last_ul">
                                <li class="ib-hr last_li"><a href="{{ route('my-profile') }}">Update Password</a></li>
                                <li class="ib-hr last_li"><a href="{{ route('edit-emp-profile') }}">View and Edit My
                                        Profile</a></li>
                            </ul>
                        </li>
                        <li class="ib-hr"><a href="#" class="has-arrow"> Employee Accounts </a>
                            <ul aria-expanded="false" class="collapse last_ul">
                                <li class="ib-hr last_li"><a href="{{ route('leave-listing') }}">Employee Leave
                                        Managment</a></li>
                            </ul>
                        </li>
                        <li class="ib-hr"><a href="#" class="has-arrow"> Utilities </a>
                            <ul aria-expanded="false" class="collapse last_ul">
                                <li class="ib-hr last_li"><a href="{{ route('hr-policies-list') }}">HR Policies</a></li>
                                <li class="ib-hr last_li"><a href="{{ route('phone-ext') }}">Phone Book</a></li>
                            </ul>
                        </li>

                        <li class="ib-hr"><a href="#" class="has-arrow"> Complaint Management</a>
                            <ul aria-expanded="false" class="collapse last_ul">
                                <li class="ib-hr last_li"><a href="{{ route('complaint_list') }}">Complaint List</a>
                                </li>
                            </ul>
                        </li>

                        <li class="ib-hr"><a href="#" class="has-arrow"> Filling QEC Proforma</a>
                            <ul aria-expanded="false" class="collapse last_ul">
                                <li class="ib-hr last_li"><a href="{{ route('faculty-course-review') }}">Faculty Course
                                        Review</a></li>
                            </ul>
                        </li>
                    </ul>
                </li>
                {{-- Home END --}}
                {{-- Foreach menu item starts --}}
                @if (Auth::user()->admin_user == 'Y')
                    @php
                        $module_list = DB::select("select responsibility,module_id from all_Rights
             where child_page_no is null and module_id is not null and module_id != 100 and module_id != 10000
             order by module_id");
                    @endphp
                    @if ($module_list)
                        @foreach ($module_list as $key => $menu)
                            <li class="right-side">
                                <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)"
                                    aria-expanded="false">
                                    <i class="ti-layout-media-right-alt"></i>

                                    <span class="hide-menu">{{ $menu->responsibility }}</span>
                                </a>
                                @php
                                    $get_submodule_list = DB::table('all_rights')
                                        ->select('*')
                                        ->where(['child_page_no' => $menu->module_id, 'description' => 'Sub Module'])
                                        ->whereNotIn('page_no', [3001, 3002, 3003, 3005, 3009, 4800, 4801, 4802])
                                        ->orderby('sort_order', 'asc')
                                        ->get();

                                    // var_dump($get_submodule_list);

                                @endphp
                                @if (isset($get_submodule_list))
                                    <ul aria-expanded="false" class="collapse">
                                        @foreach ($get_submodule_list as $submenu)
                                            <li class="ib-hr">
                                                <a href="javascript:void(0)"
                                                    class="has-arrow">{{ $submenu->responsibility }}</a>
                                                @php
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
                                                    // var_dump($get_permission_list);
                                                    // $filtered_submodule_list = $get_permission_list->whereIn('child_page_no', [10096,10114,10127]);

                                            </li>
                            <li><a href="#">Account Payable <span
                                        style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                <ul class="submenu">
                                    <li><a href="#">Item Master <span
                                                style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                        <ul class="submenu">
                                            <li><a href="{{ url('acc/payable/headofitems/list') }}">CREATE HEAD OF
                                                    ITEMS</a></li>
                                            <li><a href="{{ url('acc/payable/headofitemstype/list') }}">CREATE HEAD OF
                                                    ITEM TYPE</a></li>
                                            <li><a href="{{ url('acc/payable/groupofitems/list') }}">CREATE GROUP OF
                                                    ITEMS</a></li>
                                            <li><a href="{{ url('acc/payable/items/list') }}">CREATE ITEMS</a></li>
                                            
                                            <li><a href="{{ url('acc/payable/itemrequisition/listing') }}"> REQUESTS TO CREATE ITEMS</a></li>
                                        </ul>
                                    </li>
                                    <li><a href="#">Vendor Master <span
                                                style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                        <ul class="submenu">
                                            <li><a href="{{ url('acc/vendor/createheadofvendor/list') }}">CREATE HEAD
                                                    OF VENDOR</a></li>
                                            <li><a href="{{ url('acc/vendor/creategroupofvendor/list') }}">CREATE
                                                    GROUP OF VENDOR</a></li>
                                            <li><a href="{{ url('acc/vendor/createvendortype/list') }}">CREATE VENDOR
                                                    TYPE</a></li>
                                            <li><a href="{{ url('acc/vendor/createbusinessclassofvendor/list') }}">CREATE
                                                    BUSINESS CLASS OF VENDOR</a></li>
                                            {{-- <li><a href="#">REQUEST TO CREATE VENDORS</a></li> --}}
                                            <li><a href="{{ url('acc/vendor/createvendorsandprofile/list') }}">CREATE
                                                    VENDORS & PROFILE</a></li>
                                            <li><a href="{{ url('acc/vendor/activetaxpayerfbrincometax/create') }}">ACTIVE
                                                    TAXPAYER LIST OF FBR INCOME TAX</a></li>
                                                    <li><a href="{{ url('/upload/fbr/status') }}">FBR Active LIST Upload</a></li>
                                        </ul>
                                    </li>
                                    <li><a href="{{ url('/createvendorinvoice') }}">Create Invoice</a></li>
                                    <li><a href="{{ url('/vendorinvocie/approval') }}">Approval of Invoice</a></li>

                                                            </li>
                                                        @endforeach


                            <li><a href="#">Banking & Investment <span
                                        style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                <ul class="submenu">
                                    <li><a href="#">Banking <span
                                                style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                        <ul class="submenu">
                                            <li><a href="{{ url('/acc/bankpayment/approval') }}">Approval of BPV</a></li>
                                            <li><a href="{{ url('/form/bank/code') }}">CREATE BANK CODE</a></li>
                                            <li><a href="{{ url('/form/bank-head-office') }}">CREATE BANK HEAD
                                                    OFFICE</a></li>
                                            <li><a href="{{ url('/form/bank-branch') }}">CREATE BANK BRANCH</a></li>
                                            <li><a href="{{ url('/form/bank-account-status') }}">CREATE BANK ACCOUNT
                                                    STATUS</a></li>
                                            <li><a href="{{ url('/form/bank-nature') }}">CREATE BANK ACCOUNT
                                                    NATURE</a></li>
                                            <li><a href="{{ url('/form/bank-profile') }}">MAINTAIN BANK PROFILE</a>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </li>
                        @endforeach
                        {{-- </ul> --}}
                    @endif
                @else
                    {{-- Home Start  --}}

                    {{-- <ul class="navbar-nav w-100 justify-content-left"> --}}
                    {{-- <li class="nav-item dropdown dropdown2">
        <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown"> Home </a>
        @php

            $data_submenu_list = DB::select("select *
from all_rights where module_id=100 and child_page_no=100 order by page_no");
        @endphp

        <ul class="dropdown-menu dropdown-menu2">
            @foreach ($data_submenu_list as $item)
                <li><a class="dropdown-item" href="#"> {{ $item->responsibility }} &raquo</a>
                    @php
                        $data_innermenu_list = DB::select(
                            "select *
                            from all_rights where module_id=100 and child_page_no='" .
                                $item->page_no .
                                "'",
                        );
                    @endphp

                    <ul class="submenu dropdown-menu dropdown-menu2">
                        @foreach ($data_innermenu_list as $data)
                            <li><a class="dropdown-item"
                                    @if ($data->url != null) href="{{ route($data->url) }}" @else href="#" @endif>
                                    {{ $data->responsibility }}
                                    &raquo</a></li>
                        @endforeach

                    </ul>

                </li>
            @endforeach
        </ul>
    </li> --}}
                    {{-- Home END  --}}
                    
                    {{-- Trial  --}}

                    @php

                        $register_already_list1 = DB::select(
                            "select
            ROWIDTOCHAR(rowid) as row_id,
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
            ROWIDTOCHAR(rowid) as row_id,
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
                        // $result1[]=100;

                        foreach ($register_already_list2 as $key => $value) {
                            $result2[] = $value->page_no;
                        }

                        $employee_rights_list = array_unique(array_merge($result1, $result2));

                        $unique_numbers = [];
                        foreach ($employee_rights_list as $key => $item) {
                            $module_list = DB::table('all_rights')
                                ->where('page_no', $item)
                                ->first();

                            if (!in_array($module_list->module_id, $unique_numbers)) {
                                $unique_numbers[] = $module_list->module_id;
                            }
                        }

                        $get_final_menu_list = DB::table('all_rights')
                            ->whereIn('page_no', $unique_numbers)
                            ->where('module_id', '!=', 100)
                            ->whereNull('child_page_no')
                            ->get();

                        // var_dump($unique_numbers);

                    @endphp
                    {{-- Trial  --}}

                    {{-- Employee Navbar  --}}


                    @foreach ($get_final_menu_list as $menu)
                        <li class="right-side">
                            <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)"
                                aria-expanded="false">
                                <i class="ti-layout-media-right-alt"></i>

                                <span class="hide-menu">{{ $menu->responsibility }}</span>
                            </a>

                            @php
                                // $get_submodule_list = DB::table('all_rights')->select('*')->where(['child_page_no'=>$menu->page_no,'description'=>'Sub Module'])->orderby('page_no','asc')->get();
                                // var_dump($get_submodule_list);
                                $unique_numbers = [];
                                foreach ($employee_rights_list as $key => $item) {
                                    $module_list = DB::table('all_rights')
                                        ->where('page_no', $item)
                                        ->first();
                                    // $module_list=DB::table('all_rights')->where('page_no',$item)->where('child_page_no',$menu->module_id)->where('description','Sub Module')->first();
                                    if (isset($module_list)) {
                                        if (!in_array($module_list->child_page_no, $unique_numbers)) {
                                            $unique_numbers[] = $module_list->child_page_no;
                                        }
                                    }
                                }
                                // var_dump($unique_numbers);

                                $get_submodule_list = DB::table('all_rights')
                                    ->whereIn('page_no', $unique_numbers)
                                    ->where('module_id', $menu->module_id)
                                    ->whereNotIn('page_no', [3001, 3002, 3003, 3005, 3009, 4800, 4801, 4802])
                                    ->orderby('sort_order', 'asc')
                                    ->get();
                                // var_dump($unique_numbers);
                                // var_dump($get_submodule_list);
                                // var_dump($menu->module_id);
                            @endphp
                            @if (isset($get_submodule_list))
                                <ul aria-expanded="false" class="collapse">
                                    @foreach ($get_submodule_list as $submenu)
                                        <li class="ib-hr">
                                            <a href="javascript:void(0)"
                                                class="has-arrow">{{ $submenu->responsibility }}</a>
                                            {{-- URL  --}}
                                            @php

                                                $unique_numbers = [];
                                                foreach ($employee_rights_list as $key => $item) {
                                                    $module_list = DB::table('all_rights')
                                                        ->where('page_no', $item)
                                                        ->first();

                                                    if (!in_array($module_list->page_no, $unique_numbers)) {
                                                        $unique_numbers[] = $module_list->page_no;
                                                    }
                                                }
                                                $get_permission_list = DB::table('all_rights')
                                                    ->whereIn('page_no', $unique_numbers)
                                                    ->where('child_page_no', $submenu->page_no)
                                                    ->where('main_screen_view_ums', 'Y')
                                                    ->orderby('page_no', 'asc')
                                                    ->get();

                                                //  $get_permission_list = DB::select("select url,responsibility,page_no,'Add' as add_right
// from all_rights a
// ---where module_id=:p9590_module_id
// where child_page_no='".$submenu->page_no."'
// and description is null
// order by child_page_no,page_no");

                                                // var_dump($get_permission_list);
                                                // and page_no not in (select page_no from aclon_role_rights where role_id='".$role_id."')

                                            @endphp
                                            @if (isset($get_permission_list))
                                                <ul aria-expanded="false" class="collapse last_ul">
                                                    @foreach ($get_permission_list as $data)
                                                        <li class="ib-hr last_li">
                                                            <a @if ($data->url != null) @if (Route::has($data->url)) href="{{ route($data->url) }}" @else href="#" @endif
                                                                @endif>
                                                                {{ $data->responsibility }}
                                                            </a>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            @endif
                                            {{-- URL  --}}
                                        </li>
                                    @endforeach
                                </ul>

                            </li>

                            <li><a href="#">Account Payable <span
                                        style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                <ul class="submenu">
                                    <li><a href="#">Item Master <span
                                                style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                        <ul class="submenu">
                                            <li><a href="{{ url('acc/payable/headofitems/list') }}">CREATE HEAD OF
                                                    ITEMS</a></li>
                                            <li><a href="{{ url('acc/payable/headofitemstype/list') }}">CREATE HEAD
                                                    OF ITEM TYPE</a></li>
                                            <li><a href="{{ url('acc/payable/groupofitems/list') }}">CREATE GROUP OF
                                                    ITEMS</a></li>
                                            <li><a href="{{ url('acc/payable/items/list') }}">CREATE ITEMS</a></li>
                                            <li><a href="{{ url('acc/payable/itemrequisition/listing') }}"> REQUESTS TO CREATE ITEMS</a></li>

                                        </ul>
                                    </li>
                                    <li><a href="#">Vendor Master <span
                                                style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                        <ul class="submenu">
                                            <li><a href="{{ url('acc/vendor/createheadofvendor/list') }}">CREATE HEAD
                                                    OF VENDOR</a></li>
                                            <li><a href="{{ url('acc/vendor/creategroupofvendor/list') }}">CREATE
                                                    GROUP OF VENDOR</a></li>
                                            <li><a href="{{ url('acc/vendor/createvendortype/list') }}">CREATE VENDOR
                                                    TYPE</a></li>
                                            <li><a href="{{ url('acc/vendor/createbusinessclassofvendor/list') }}">CREATE
                                                    BUSINESS CLASS OF VENDOR</a></li>
                                            {{-- <li><a href="#">REQUEST TO CREATE VENDORS</a></li> --}}
                                            <li><a href="{{ url('acc/vendor/createvendorsandprofile/list') }}">CREATE
                                                    VENDORS & PROFILE</a></li>
                                            <li><a href="{{ url('acc/vendor/activetaxpayerfbrincometax/create') }}">ACTIVE
                                                    TAXPAYER LIST OF FBR INCOME TAX</a></li>
                                                    <li><a href="{{ url('/upload/fbr/status') }}">FBR Active LIST Upload</a></li>
                                        </ul>
                                    </li>
                                    <li><a href="{{ url('/createvendorinvoice') }}">Create Invoice</a></li>
                                    <li><a href="{{ url('/vendorinvocie/approval') }}">Approval of Invoice</a></li>

                                    <li><a href="#">Create Payment</a></li>
                                    <li><a href="#">Account Payable Reports <span
                                                style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                        <ul class="submenu">
                                            <li><a href="{{ url('acc/vendor/vendor-account-statement/report') }}">Vendor
                                                    Statement line Item Report</a></li>
                                            <li><a href="{{ url('acc/vendor/vendor-balance/report') }}">Vendor
                                                    Balance Statement Report</a></li>
                                        </ul>
                                    </li>
                                </ul>
                            </li>

                            <li><a href="#">Banking & Investment <span
                                        style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                <ul class="submenu">
                                    <li><a href="#">Banking <span
                                                style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                        <ul class="submenu">
                                            <li><a href="{{ url('/acc/bankpayment/approval') }}">Approval of BPV</a></li>
                                            <li><a href="{{ url('/form/bank/code') }}">CREATE BANK CODE</a></li>
                                            <li><a href="{{ url('/form/bank-head-office') }}">CREATE BANK HEAD
                                                    OFFICE</a></li>
                                            <li><a href="{{ url('/form/bank-branch') }}">CREATE BANK BRANCH</a></li>
                                            <li><a href="{{ url('/form/bank-account-status') }}">CREATE BANK ACCOUNT
                                                    STATUS</a></li>
                                            <li><a href="{{ url('/form/bank-nature') }}">CREATE BANK ACCOUNT
                                                    NATURE</a></li>
                                            <li><a href="{{ url('/form/bank-profile') }}">MAINTAIN BANK PROFILE</a>
                                            </li>
                                            <li><a href="{{ url('/form/bank-accounts') }}">MAINTAIN BANK ACCOUNTS</a>
                                            </li>
                                            <li><a href="{{ url('/form/bank-instrument/types') }}">CREATE BANK
                                                    INSTRUMENT TYPE</a></li>
                                            <li><a href="{{ url('/form/bank-instrument/lot') }}">MAINTAIN BANK
                                                    INSTRUMENT LOTS</a></li>
                                                    <li><a href="{{ url('/advance/apporval') }}">APPROVAL OF ADVANCE PAYMENT</a></li>
                                            <li><a href="{{ url('/form/bank-instrument/cancellation') }}">CREATE BANK
                                                    INSTRUMENT CANCELLATION TYPE</a></li>
                                            <li><a href="{{ url('/form/bank-instrument') }}">CREATE BANK
                                                    INSTRUMENT</a></li>
                                            <li><a href="{{ url('/acc/bank/bank-statement/report') }}">CREATE Bank
                                                    Account Statement</a></li>
                                            <li><a href="{{ url('/acc/bank/bank-reconciliation/manual/report') }}">BANK
                                                    RECONCILIATION PROCESS FOR MANUAL RECONCILIATION</a></li>
                                            <li><a href="{{ url('/acc/bank/bank-reconciliation/auto/report') }}">BANK
                                                    RECONCILIATION PROCESS FOR AUTOMETIC RECONCILIATION</a></li>
                                            <li><a href="{{ url('/acc/assign/subglforvoucher') }}">Assign Sub Gl for
                                                    Bank Payment</a></li>
                                            <li><a href="{{ url('/acc/bankpayment/voucher') }}">Bank Payment
                                                    Voucher</a></li>
                                                   
                                                   
                                            <li><a href="{{ url('/acc/bankpayment/uploadexcelform') }}">Upload
                                                    Payment Date Excel</a></li>
                                        </ul>
                                    </li>
                                    <li><a href="#">Investment <span
                                                style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                        <ul class="submenu">
                                            <li><a href="{{ url('form/bank-investment') }}">CREATE INVESTMENT
                                                    CODE</a></li>
                                            <li><a href="{{ url('form/bank-investment/type') }}">CREATE INVESTMENT
                                                    TYPE</a></li>

                                            <li><a href="{{ url('form/bank-investment/group') }}">CREATE INVESTMENT
                                                    GROUP</a></li>
                                            <li><a href="{{ url('form/bank-investment/group-class') }}">CREATE
                                                    INVESTMENT GROUP CLASS</a></li>
                                            <li><a href="{{ url('form/bank-investment/item') }}">CREATE ITEM OF
                                                    INVESTMENT</a></li>



                                            {{-- <li><a href="#">CONVENTIONAL INVESTMENT PAYMENT</a></li> --}}
                                            {{-- <li><a href="#">MATURE CONVENTIONAL INVESTMENT ON / BEFORE MATURITY</a></li> --}}
                                        </ul>
                                    </li>
                                    {{-- <li><a href="#">Account Payable Reports <span style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                            <ul class="submenu">
                                                <li><a href="#">Vendor Statement line Item Report</a></li>
                                            </ul>
                                            </li> --}}
                                </ul>
                            </li>

                            <li><a href="#">Taxation Management <span
                                        style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>

                                <ul class="submenu">
                                    <li><a href="{{ url('acc/headoftaxation/list') }}">CREATE HEAD OF TAXATION</a>
                                    </li>
                                    <li><a href="{{ url('acc/typeoftaxation/list') }}">CREATE TYPE OF TAXATION</a>
                                    </li>
                                    <li><a href="{{ url('/acc/taxnature/list') }}">CREATE NATURE OF TAXATION</a></li>
                                    <li><a href="{{ url('acc/headoftaxsection/list') }}">CREATE HEAD OF SECTION</a>
                                    </li>
                                    <li><a href="{{ url('/acc/taxsection/list') }}">CREATE SECTION OF TAXATION</a>
                                    </li>
                                    <li><a href="{{ url('/acc/withholdingtaxrate/create') }}">CREATE TAX RATE</a>
                                    </li>
                                    <li><a href="{{ url('/acc/assignwithholdingtaxratetosubglacc/create') }}">ASSIGN
                                            SUB GL TO WTR</a></li>
                                </ul>


                            </li>


                            <li><a href="#">Fund Management <span
                                        style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                <ul class="submenu">
                                    <li><a href="#">Petty Cash <span
                                                style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                        <ul class="submenu">
                                            <li><a href="{{ url('acc/pettycash/voucher/create') }}">PETTY CASH
                                                    VOUCHER</a></li>
                                            <li><a href="{{ url('acc/pettycash/reimbursementadvice/create') }}">PETTY
                                                    CASH REIMBURSEMENT ADVICE</a></li>
                                                    <li><a href="{{ url('/acc/pettycash/approval') }}">APPROVAL OF PETTY
                                                        CASH </a></li>
                                            <li><a href="{{ url('acc/pettycash/register/create') }}">PETTY CASH
                                                    REGISTER</a></li>
                                        </ul>
                                    </li>
                                </ul>
                            </li>

                            <li><a href="#">Budgeting <span
                                        style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                <ul class="submenu">
                                    <li><a href="#">Annual Budget <span
                                                style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                        <ul class="submenu">
                                            <li><a href="#">Proposed Annual Budget <span
                                                        style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                                <ul class="submenu">
                                                    <li><a href="{{ url('acc/proposedannualbudget/create') }}">Proposed
                                                            Annual Budget</a></li>
                                                    <li><a
                                                            href="{{ url('acc/proposedannualbudget/salaries/create') }}">Proposed
                                                            Annual Budget Salaries Of Employees</a></li>
                                                    <li><a
                                                            href="{{ url('acc/proposedannualbudget/vacant/create') }}">Proposed
                                                            Annual Budget For Vacant Position</a></li>
                                                    <li><a
                                                            href="{{ url('acc/proposedannualbudget/other-income/create') }}">Proposed
                                                            Annual Budget For Other Income</a></li>
                                                    <li><a
                                                            href="{{ url('acc/proposedannualbudget/other-fee-income/create') }}">Proposed
                                                            Annual Budget For Other Fee Income</a></li>
                                                    <li><a
                                                            href="{{ url('acc/proposedannualbudget/exist-students/create') }}">Proposed
                                                            Annual Budget Of Existing Students & New Admission</a></li>
                                                    <li><a
                                                            href="{{ url('acc/proposedannualbudget/students-transport/create') }}">Proposed
                                                            Annual Budget For Students Transport Fee Income</a></li>

                                                    <li><a
                                                            href="{{ url('acc/proposedannualbudget/students-hostel/create') }}">Proposed
                                                            Annual Budget For Students Hostel Fee Income</a></li>
                                                    <li>
                                                        <a
                                                            href="{{ url('acc/proposedannualbudget/other-emp/create') }}">Proposed
                                                            Annual Budget For Other Employee
                                                        </a>
                                                    </li>

                                                    <li>
                                                        <a href="{{ url('acc/collectiondisbursements/report') }}">Collection
                                                            Disbursements Report
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="{{ url('acc/collectiondisbursements/editheadwise/report') }}">Collection
                                                            Disbursements Other Expense
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="{{ url('acc/budget-performance/create') }}">Budget
                                                            Performance Report
                                                        </a>
                                                    </li>

                                                    <li>
                                                        <a href="{{ url('acc/collection-upload/create') }}">Collection
                                                            Upload
                                                        </a>
                                                    </li>


                                                </ul>
                                            </li>
                                            <li><a href="{{ url('acc/draftannualbudget/create') }}">Draft Annual
                                                    Budget</a></li>
                                            <li><a href="{{ url('acc/approvedannualbudget/create') }}">Approved
                                                    Annual Budget</a></li>

                                        </ul>
                                    </li>
                                </ul>
                            </li>



                        </ul>
                    </li>
                    {{-- <li><a href="#">UTILITY MANAGEMENT <span style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                <ul class="submenu">
                                    <li><a href="#">UTILITY MANAGEMENT REPORTS <span style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                        <ul class="submenu">
                                            <li><a href="#">UTILITY LIST COST CENTER WISE</a></li>
                                            <li><a href="#">UTILITY REGISTER</a></li>
                                        </ul>
                                    </li>
                                </ul>
                            </li> --}}

                    <li><a href="#">PURCHASE MANAGEMENT <span
                                style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                        <ul class="submenu">
                            {{-- <li><a href="#">CREATE MEASUREMENT OF UNIT</a></li> --}}
                            <li><a href="#">LETTER OF INDENT <span
                                style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                        <ul class="submenu">
                            <li><a href="{{ url('letter/indent') }}">LETTER OF INDENT</a></li>

                            <li><a href="{{ url('/letter/indent/approval/hod') }}">HOD APPROVAL OF LETTER OF
                                INDENT</a></li>
                                <li><a href="{{ url('/letter/indent/listing/remarks') }}">REMARKS FOR LETTER OF INDENT</a></li>
                                <li><a href="{{ url('letter/indent/list') }}">ADMIN APPROVAL OF LETTER OF INDENT</a></li>

                        </ul>
                    </li>
                            <li><a href="{{ url('requestforpurchase') }}">REQUEST FOR PURCHASE</a></li>
                            <li><a href="{{ url('/requestforquotation') }}">REQUEST FOR QUOTATION</a></li>
                            <li><a href="{{ url('vendor/quotation') }}">REQUEST FOR QUOTATION BY VENDOR</a></li>
                            <li><a href="{{ url('purchase/comparative/statement') }}">COMPARATIVE STATEMENT</a></li>
                            <li><a href="{{ url('comparative/statement/approval') }}">COMPARATIVE STATEMENT
                                    APPROVAL</a></li>
                            <li><a href="{{ url('/purchase_order') }}">PURCHASE ORDER</a></li>
                            <li><a href="{{ url('createfinancialadvice') }}">CREATE FINANCIAL ADVICE</a></li>
                        </ul>
                    </li>

                    <li><a href="#">INVENTORY MANAGEMENT <span
                                style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                        <ul class="submenu">
                            <li><a href="#">INVENTORY MASTER DATA <span
                                        style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                <ul class="submenu">
                                    <li><a href="{{ url('inventory/head') }}">CREATE HEAD OF INVENTORY</a></li>
                                    <li><a href="{{ url('inventory/group') }}">CREATE GROUP OF INVENTORY</a></li>
                                    <li><a href="{{ url('inventory/type') }}">CREATE INVENTORY TYPE</a></li>
                                </ul>
                            </li>
                            <li><a href="{{ url('goodsreceivednote') }}">CREATE GOODS RECEPT NOTE (GRN)</a></li>
                            <li><a href="{{ url('inventory/store/requisition') }}">STORE REQUISITION</a></li>
                            <li><a href="{{ url('inventory/item/issuance') }}">ITEM ISSUANCE</a></li>
                        </ul>
                    </li>
                @endif

                {{-- Foreach menu item ends --}}

                <li> <a class="waves-effect waves-dark" href="{{ route('logout') }}" aria-expanded="false"><i
                            class="far fa-circle text-success"></i><span class="hide-menu">Log Out</span></a></li>
            </ul>
        </nav>
        <!-- End Sidebar navigation -->
    </div>
    <!-- End Sidebar scroll-->
</aside>
