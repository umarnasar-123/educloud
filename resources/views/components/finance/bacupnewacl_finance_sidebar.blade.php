<aside class="left-sidebar">
    <style>
        .sidebar {
            width: 250px;
            background-color: #f4f4f4;
        }

        ul.menu {
            background: #333f4f;
            width: 220px;
        }

        ul.menu li a {
            color: #fff;
        }

        ul.submenu {
            width: max-content;
            background: #333f4f;
            padding: 0;
            list-style: none;

        }

        .menu {
            list-style: none;
            padding: 0;
        }

        .menu li {
            position: relative;
        }

        .menu li a {
            display: block;
            padding: 10px;
            color: #333;
            text-decoration: none;
        }

        .submenu {
            display: none;
            position: absolute;
            left: 100%;
            top: 0;
            background-color: #fff;
            border-left: 1px solid #ccc;
        }

        .menu li:hover>.submenu {
            display: block;
        }

        .submenu li {
            border-bottom: 1px solid #ccc;
        }

        .submenu li:last-child {
            border-bottom: none;
        }

        .submenu .submenu {
            display: none;
            position: absolute;
            left: 100%;
            top: 0;
        }

        .submenu li:hover>.submenu {
            display: block;
            top: 0;
            left: 100%;
        }
        .ovr-hide {
    overflow: unset !important;
}
    </style>
    <?php
    $userinfo = Session::get('userinfo');
    $gender = $userinfo->gender;
    $user_id = $userinfo->emp_id;

    $ishod = Session::get('ishod');
    $report_to = Session::get('report_to');

    $verticalMenuData = \App\Models\WebMenu::where('is_menu', 'Y')->whereNull('child_page_no')->with('submenu', 'submenu.subMenuModule', 'submenu.modulePermission')->orderBy('menu_order', 'ASC')->get();
    ?>

    <!-- Sidebar scroll-->
    <div class="scroll-sidebar ovr-hide">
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

        {{-- <style>
            .ps {
                overflow: auto !important;
                padding-right: 5px;
                border: 0.062em solid #999;
                background-color: #fff;
                scrollbar-color: #333f4f #ebeff3;
            }

            .sidebar-nav ul li a {
                padding: 8px 20px 8px 10px !important;
            }

            li.ib-hr.last_li.active>a {
                background-color: #3a825f !important;
                color: #fff !important;
            }

            a.has-arrow.waves-effect.waves-dark.active {
                background-color: #3a825f !important;
                /* color: #333f4f !important; */
                border: 2px solid #333f4f;
            }
        </style> --}}

        <!-- Sidebar navigation-->

        <div class="sidebar">
            <ul class="menu">
               
                {{-- Home END --}}
                {{-- Foreach menu item starts --}}
                @if (Auth::user()->admin_user == 'Y')
                     

                @php
            //             $module_list = DB::select("select responsibility,module_id from all_rights
            //  where child_page_no is null and module_id is not null and module_id =3000
            //  order by module_id");
            $module_list = DB::table('all_rights')
                                        ->select('*')
                                        ->where(['module_id' => '3000', 'description' => 'Sub Module'])
                                        ->whereNotIn('page_no', [3001, 3002, 3003, 3005, 3009, 4800, 4801, 4802])
                                        ->orderby('sort_order', 'asc')
                                        ->get();
                    @endphp
                    @if ($module_list)
                        @foreach ($module_list as $key => $menu)
                            <li>
                                <a href="javascript:void(0)">
                                   {{ $menu->responsibility }} <span style="font-size: 14px;font-weight: 500;">&rsaquo;</span>
                                </a>
                                @php
                                    $get_submodule_list = DB::table('all_rights')
                                        ->select('*')
                                        ->where(['child_page_no' => $menu->page_no])
                                        // ->whereNotIn('page_no', [3001, 3002, 3003, 3005, 3009, 4800, 4801, 4802])
                                        ->orderby('sort_order', 'asc')
                                        ->get();

                                    // var_dump($get_submodule_list);

                                @endphp
                                @if (isset($get_submodule_list))
                                    <ul class="submenu">
                                        @foreach ($get_submodule_list as $submenu)
                                            <li>
                                                <a href="javascript:void(0)">{{ $submenu->responsibility }} <span style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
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

                                                    // and page_no not in (select page_no from aclon_role_rights where role_id='".$role_id."')
                                                @endphp
                                                @if (isset($get_permission_list))
                                                    <ul class="submenu">
                                                        @foreach ($get_permission_list as $data)
                                                            <li>
                    <a @if ($data->url != null) @if (Route::has($data->url)) href="{{ route($data->url) }}" @else href="javascript:void(0)" @endif
                    @else href="javascript:void(0)" @endif>{{ $data->responsibility }} @if ($data->url == null)<span style="font-size: 14px;font-weight: 500;">&rsaquo;</span> @endif</a>
                                                                {{-- Test  --}}
                                                                @php
                                                                    $get_inner_list = DB::select("select * from all_rights where main_screen_view_ums='Y' and child_page_no='" . $data->page_no . "' order by child_page_no,page_no");
                                                                @endphp
                                                                @if ($data->url == null)
                                                                    @if ($get_inner_list)
                                                                        <ul class="submenu">
                                                                            @foreach ($get_inner_list as $data2)

                                                                            @if ($data2->url != null)
                                                                            <li>
                                                                                <a @if ($data2->url != null) @if (Route::has($data2->url)) href="{{ route($data2->url) }}" @else href="javascript:void(0)" @endif
                                                                                    @endif>{{ $data2->responsibility }} </a>
                                                                            </li>
                                                                                
                                                                            @else
                                                                                <li><a href="javascript:void(0)">{{ $data2->responsibility }} {{ $data2->page_no }} @if ($data2->url == null)<span style="font-size: 14px;font-weight: 500;">&rsaquo;</span> @endif</a>
                                                                                <ul class="submenu">

                                                                                    @php
                                                                    $get_inner_list_2 = DB::select("select * from all_rights where main_screen_view_ums='Y' and child_page_no='" . $data2->page_no . "' order by child_page_no,page_no");
                                                                                    @endphp

                                                                                    @foreach ($get_inner_list_2 as $data3)
                                                                                    @if ($data3->url != null)
                                                                                    <li>
                                                                                        <a @if ($data3->url != null) @if (Route::has($data3->url)) href="{{ route($data3->url) }}" @else href="javascript:void(0)" @endif
                                                                                            @endif>{{ $data3->responsibility }}</a>
                                                                                    </li>
                                                                                        
                                                                                    @else  
                                                                                    <li><a href="javascript:void(0)">{{ $data3->responsibility }} @if ($data3->url == null)<span style="font-size: 14px;font-weight: 500;">&rsaquo;</span> @endif</a>
                                                                                        <ul class="submenu">
                                                                                            @php
                                                                    $get_inner_list_3 = DB::select("select * from all_rights where main_screen_view_ums='Y' and child_page_no='" . $data3->page_no . "' order by child_page_no,page_no");
                                                                                    @endphp

                                                                                    @foreach ($get_inner_list_3 as $data4)
                                                                                    @if ($data4->url != null)
                                                                                    <li>
                                                                                        <a @if ($data4->url != null) @if (Route::has($data4->url)) href="{{ route($data4->url) }}" @else href="javascript:void(0)" @endif
                                                                                            @endif>{{ $data4->responsibility }} </a>
                                                                                    </li>
                                                                                   @endif
                                                                                    @endforeach
                                                                                            </ul>
                                                                                    </li>
                                                                                    @endif
                                                                                    @endforeach
                                                                                </ul>
                                                                                </li>
                                                                            @endif
                                                                            @endforeach
                                                                        </ul>
                                                                    @endif
                                                                @endif
                                                                {{-- Test  --}}

                                                            </li>
                                                        @endforeach

                                                    </ul>
                                                @endif
                                                {{-- URL  --}}
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </li>
                        @endforeach
                        {{-- </ul> --}}
                    @endif

                <li><a href="#">STRUCTURES <span style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                <ul class="submenu">
                    <li><a href="#">Organization Structures <span style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                    <ul class="submenu">
                        <li><a href="{{ url('companies/list') }}">Create Company Code</a></li>
                        <li><a href="{{ url('acc/company/nature/list') }}">Create Company Nature</a></li>
                        <li><a href="{{ url('company/type/list') }}">Create Company Type</a></li>
                        <li><a href="{{ url('acc/currency/list') }}">Create Currency</a></li>
                        <li><a href="{{ url('acc/country/list') }}">Create Country</a></li>
                        <li><a href="{{ url('acc/province/list') }}">Create Province or Estate</a></li>
                        <li><a href="{{ url('acc/city/list') }}">Create City</a></li>
                        <li><a href="{{ url('list/ounit') }}">Create Operating Unit</a></li>
                        <li><a href="{{ url('list/faculty') }}">Create Faculties & Business Area</a></li>
                        <li><a href="{{ url('list/institutes') }}">Create Institute</a></li>
                        <li><a href="{{ url('company/list') }}">Create Company Profile</a></li>
                        <li><a href="{{ url('acc/assignnorangegroupdeptacodec/list') }}">Assign Coding / Number Range for Department Group</a></li>`
                        <li><a href="{{ url('dept/group/list') }}">Create Department Group</a></li>
                        <li><a href="{{ url('acc/assignnorangedeptacodec/list') }}">Assign Coding / Number Range for Department</a></li>
                        <li><a href="{{ url('dept/list') }}">Create Department</a></li>
                    </ul>
                    </li>
                    <li><a href="#">Master Data Structures <span style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                        <ul class="submenu">
                            <li><a href="{{ url('program/list') }}">Create Program / Profit Centre</a></li>
                            {{-- <li><a href="#">Assign Coding / Number Range for Head of Program / Profit Center</a></li>
                            <li><a href="#">Create Head of Program / Profit Centre</a></li>
                            <li><a href="#">Assign Coding / Number Range for Group of Program / Profit Center</a></li>
                            <li><a href="#">Create Group of Program / Profit Centre</a></li>
                            <li><a href="#">Assign Coding / Number Range for Program / Profit Center</a></li>
                            <li><a href="#">Assign Coding / Number Range for Head of Products / Items</a></li>
                            <li><a href="#">Create Head of Products / Items</a></li>
                            <li><a href="#">Assign Coding / Number Range for Group of Products / Items</a></li>
                            <li><a href="#">Create Group of Products / Items</a></li>
                            <li><a href="#">Assign Coding / Number Range for Products / Items</a></li> --}}
                            <li><a href="{{ url('acc/payable/items/list') }}">Create Products / Items</a></li>
                        </ul>
                        </li>
                        <li><a href="#">Reporting Structures <span style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                            <ul class="submenu">
                                <li><a href="{{ url('acc/reportheadtitle/list') }}">Create Head of Report Title</a></li>
                                <li><a href="{{ url('acc/reportclass/list') }}">Create Report Class</a></li>
                                <li><a href="{{ url('acc/particularsforreportclass/list') }}">Create Particulars for Report Class</a></li>
                                <li><a href="{{ url('acc/assignparticularstoreportclass/list') }}">Assign Particulars to Report Class</a></li>
                            </ul>
                        </li>
                        <li><a href="#">Accounting Structures <span style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                            <ul class="submenu">
                                <li><a href="{{ url('acc/head/chart/list') }}">Create Head of Chart of Account ID</a></li>
                                <li><a href="{{ url('acc/chart/list') }}">Create Chart of Account ID</a></li>
                                <li><a href="{{ url('acc/assigntohead/list') }}">Assign Chart of Account ID to Head of Chart of Account ID</a></li>
                                <li><a href="{{ url('acc/assigntocompany/list') }}">Assign Chart of Account ID to Company</a></li>
                                {{-- <li><a href="{{ url('acc/headofaccount/list') }}">Create Head of Account</a></li> --}}
                                {{-- <li><a href="">Assign Head of Account to Report Head & Report Class</a></li> --}}
                                <li><a href="{{ url('acc/headofacctype/list') }}">Create Account Type</a></li>
                                {{-- <li><a href="">Assign Account Type to Head of Account & Head of Report & Report Class</a></li> --}}
                                {{-- <li><a href="{{ url('acc/groupaccounts/list') }}">Create Group Accounts</a></li> --}}
                                <li><a href="{{ url('acc/assigngroupacctoacctype/list') }}">Assign Group Accounts to Account Type</a></li>
                                <li><a href="{{ url('acc/glaccnature/list') }}">Create Nature of GL Accounts</a></li>
                                <li><a href="{{ url('acc/subglaccautocodecreation/list') }}">Create GL Accounts Coding Range for Auto GL Code Creation</a></li>
                                {{-- <li><a href="{{ url('acc/glaccounts/list') }}">Create GL Accounts</a></li> --}}
                                <li><a href="{{ url('acc/assignglacctorchartacc/list') }}">Assign GL Accounts to Report & Chart of Account Structures</a></li>
                            </ul>
                        </li>
                        <li><a href="#">Account Payable Structures <span style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                            <ul class="submenu">
                                <li><a href="#">Account Payable Structures <span style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                <ul class="submenu">
                                    <li><a href="{{ url('acc/payable/assigncoderangetoheadofitems/list') }}">ASSIGN CODE RANGE TO HEAD OF ITEMS TYPE</a></li>
                                    <li><a href="{{ url('acc/payable/assigncoderangetogroupofitems/list') }}">ASSIGN CODE RANGE TO GROUP OF ITEMS</a></li>
                                    <li><a href="{{ url('acc/payable/assigncoderangetofixedassetsitems/list') }}">ASSIGN CODE RANGE TO FIXED ASSETS ITEMS</a></li>
                                    <li><a href="{{ url('acc/payable/assigncoderangetooperatingitems/list') }}">ASSIGN CODE RANGE TO OPERATING ITEMS</a></li>
                                </ul>
                                </li>
                                <li><a href="#">Vendor Structure <span style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                    <ul class="submenu">
                                        <li><a href="{{ url('acc/vendor/assigncoderangetovendors/list') }}">ASSIGN CODE RANGE TO VENDORS</a></li>
                                    </ul>
                                    </li>
                            </ul>
                        </li>

                        <li><a href="#">Utility Management Structure <span style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                            <ul class="submenu">
                                    <li><a href="{{ url('form/utility/head/code') }}">CREATE HEAD OF UTILITY</a></li>
                                    <li><a href="{{ url('form/utility/group') }}">CREATE UTILITY GROUP</a></li>
                                    <li><a href="{{ url('form/utility/type') }}">CREATE UTILITY TYPE</a></li>
                                    <li><a href="{{ url('form/assign-item/vendor-account') }}">ASSIGN ITEM AND VENDOR ACCOUNT TO UTILITY TYPE</a></li>
                                    <li><a href="{{ url('form/consumer/number') }}">CREATE CONSUMER NUMBER</a></li>
                                    <li><a href="{{ url('form/assign-consumer/cost-center') }}">CREATE ASSIGN CONSUMBER NUMBER TO COST CENTER</a></li>
                            </ul>
                        </li>

                </ul>
                </li>
                
                    <li><a href="#">ACCOUNTING AND FINANCE <span style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                        <ul class="submenu">
                            <li><a href="#">General Ledger Accounting <span style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                        <ul class="submenu">
                            <li><a href="#">Maintain GL Master Data <span style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                <ul class="submenu">
                                    <li><a href="#">Chart of Account <span style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                        <ul class="submenu">
                                            <li><a href="{{ url('acc/headofaccount/list') }}">Create Head of Account</a></li>
                                            <li><a href="{{ url('acc/groupaccounts/list') }}">Create Group of Account</a></li>
                                            <li><a href="{{ url('acc/glaccounts/list') }}">Create GL Account</a></li>
                                            <li><a href="{{ url('acc/subglaccounts/list') }}">Create Sub GL Account</a></li>
                                        </ul>
                                    </li>
                                </ul>
                            </li>
                            <li><a href="#">Journal General <span style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                <ul class="submenu">
                                <li><a href="{{ url('acc/pettycash/journalvoucher/create') }}">Create Journal Voucher</a></li>
                                <li><a href="{{ url('PayrollJV') }}">Payroll Journal Voucher</a></li>
                                </ul>
                            </li>
                            <li><a href="#">MIS Reporting <span style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                <ul class="submenu">
                                    <li><a href="#">General Ledger Reports <span style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                        <ul class="submenu">
                                            <li><a href="{{ url('acc/reports/gl-reports') }}">General Ledger</a></li>
                                            <li><a href="{{ url('acc/reports/financial/statements') }}">Trial Balance</a></li>
                                        </ul>
                                    </li>
                                    <li><a href="#">Financial Reporting <span style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                        <ul class="submenu">
                                            <li><a href="#">Financial Statement <span style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                                <ul class="submenu">
                                                    <li><a href="{{ url('acc/financial-reporting/income-statement/summarized-notes/report') }}">Income Statement</a></li>
                                                    <li><a href="{{ url('acc/financial-reporting/balance-sheet/summarized-notes/report') }}">Balance Sheet</a></li>
                                                    <li><a href="{{ url('acc/financial-reporting/income-statement/annexures-notes/report') }}">Income Statement Notes / Annexures</a></li>
                                                    <li><a href="{{ url('acc/financial-reporting/balance-sheet/annexures-notes/report') }}">Balance Sheet Notes / Annexures</a></li>
                                                </ul>
                                            </li>
                                        </ul>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </li>

                    <li><a href="#">Account Payable <span style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                    <ul class="submenu">
                        <li><a href="#">Item Master <span style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                        <ul class="submenu">
                            <li><a href="{{ url('acc/payable/headofitems/list') }}">CREATE HEAD OF ITEMS</a></li>
                            <li><a href="{{ url('acc/payable/headofitemstype/list') }}">CREATE HEAD OF ITEM TYPE</a></li>
                            <li><a href="{{ url('acc/payable/groupofitems/list') }}">CREATE GROUP OF ITEMS</a></li>
                            <li><a href="{{ url('acc/payable/items/list') }}">CREATE ITEMS</a></li>
                        </ul>
                        </li>
                        <li><a href="#">Vendor Master <span style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                            <ul class="submenu">
                                <li><a href="{{ url('acc/vendor/createheadofvendor/list') }}">CREATE HEAD OF VENDOR</a></li>
                                <li><a href="{{ url('acc/vendor/creategroupofvendor/list') }}">CREATE GROUP OF VENDOR</a></li>
                                <li><a href="{{ url('acc/vendor/createvendortype/list') }}">CREATE VENDOR TYPE</a></li>
                                <li><a href="{{ url('acc/vendor/createbusinessclassofvendor/list') }}">CREATE BUSINESS CLASS OF VENDOR</a></li>
                                {{-- <li><a href="#">REQUEST TO CREATE VENDORS</a></li> --}}
                                <li><a href="{{ url('acc/vendor/createvendorsandprofile/list') }}">CREATE VENDORS & PROFILE</a></li>
                                <li><a href="{{ url('acc/vendor/activetaxpayerfbrincometax/create') }}">ACTIVE TAXPAYER LIST OF FBR INCOME TAX</a></li>
                            </ul>
                            </li>
                            <li><a href="#">Create Invoice</a></li>
                            <li><a href="#">Create Payment</a></li>
                            <li><a href="#">Account Payable Reports <span style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                <ul class="submenu">
                                    <li><a href="{{ url('acc/vendor/vendor-account-statement/report') }}">Vendor Statement line Item Report</a></li>
                                    <li><a href="{{ url('acc/vendor/vendor-balance/report') }}">Vendor Balance Statement Report</a></li>
                                </ul>
                                </li>
                    </ul>
                    </li>

                    <li><a href="#">Banking & Investment <span style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                        <ul class="submenu">
                            <li><a href="#">Banking <span style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                            <ul class="submenu">
                                <li><a href="{{ url('/form/bank/code') }}">CREATE BANK CODE</a></li>
                                <li><a href="{{ url('/form/bank-head-office') }}">CREATE BANK HEAD OFFICE</a></li>
                                <li><a href="{{ url('/form/bank-branch') }}">CREATE BANK BRANCH</a></li>
                                <li><a href="{{ url('/form/bank-account-status') }}">CREATE BANK ACCOUNT STATUS</a></li>
                                <li><a href="{{ url('/form/bank-nature') }}">CREATE BANK ACCOUNT NATURE</a></li>
                                <li><a href="{{ url('/form/bank-profile') }}">MAINTAIN BANK PROFILE</a></li>
                                <li><a href="{{ url('/form/bank-accounts') }}">MAINTAIN BANK ACCOUNTS</a></li>
                                <li><a href="{{ url('/form/bank-instrument/types') }}">CREATE BANK INSTRUMENT TYPE</a></li>
                                <li><a href="{{ url('/form/bank-instrument/lot') }}">MAINTAIN BANK INSTRUMENT LOTS</a></li>
                                <li><a href="{{ url('/form/bank-instrument/cancellation') }}">CREATE BANK INSTRUMENT CANCELLATION TYPE</a></li>
                                <li><a href="{{ url('/form/bank-instrument') }}">CREATE BANK INSTRUMENT</a></li>
                                <li><a href="{{ url('/acc/bank/bank-statement/report') }}">CREATE Bank Account Statement</a></li>
                                <li><a href="{{ url('/acc/bank/bank-reconciliation/manual/report') }}">BANK RECONCILIATION PROCESS FOR MANUAL RECONCILIATION</a></li>
                                <li><a href="{{ url('/acc/bank/bank-reconciliation/auto/report') }}">BANK RECONCILIATION PROCESS FOR AUTOMETIC RECONCILIATION</a></li>
                                <li><a href="{{ url('/acc/assign/subglforvoucher') }}">Assign Sub Gl for Bank Payment</a></li>
                                <li><a href="{{ url('/acc/bankpayment/voucher') }}">Bank Payment Voucher</a></li>
                                <li><a href="{{ url('/acc/bankpayment/uploadexcelform') }}">Upload Payment Date Excel</a></li>
                            </ul>
                            </li>
                            <li><a href="#">Investment <span style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                <ul class="submenu">
                                    <li><a href="{{ url('form/bank-investment') }}">CREATE INVESTMENT CODE</a></li>
                                    <li><a href="{{ url('form/bank-investment/type') }}">CREATE INVESTMENT TYPE</a></li>
                                    <li><a href="{{ url('form/bank-investment/group') }}">CREATE INVESTMENT GROUP</a></li>
                                    <li><a href="{{ url('form/bank-investment/group-class') }}">CREATE INVESTMENT GROUP CLASS</a></li>
                                    <li><a href="{{ url('form/bank-investment/item') }}">CREATE ITEM OF INVESTMENT</a></li>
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

                        <li><a href="#">Taxation Management <span style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                            <ul class="submenu">
                                <li><a href="{{ url('acc/headoftaxation/list') }}">CREATE HEAD OF TAXATION</a></li>
                                <li><a href="{{ url('acc/typeoftaxation/list') }}">CREATE TYPE OF TAXATION</a></li>
                                <li><a href="{{ url('/acc/taxnature/list') }}">CREATE NATURE OF TAXATION</a></li>
                                <li><a href="{{ url('/acc/taxsection/list') }}">CREATE SECTION OF TAXATION</a></li>
                                <li><a href="{{ url('/acc/withholdingtaxrate/create') }}">CREATE TAX RATE</a></li>
                                <li><a href="{{ url('/acc/assignwithholdingtaxratetosubglacc/create') }}">ASSIGN SUB GL TO WTR</a></li>
                            </ul>
                            </li>


                        <li><a href="#">Fund Management <span style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                            <ul class="submenu">
                                <li><a href="#">Petty Cash <span style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                <ul class="submenu">
                                    <li><a href="{{ url('acc/pettycash/voucher/create') }}">PETTY CASH VOUCHER</a></li>
                                    <li><a href="{{ url('acc/pettycash/reimbursementadvice/create') }}">PETTY CASH REIMBURSEMENT ADVICE</a></li>
                                    <li><a href="{{ url('acc/pettycash/register/create') }}">PETTY CASH REGISTER</a></li>
                                </ul>
                                </li>
                            </ul>
                        </li>

                        <li><a href="#">Budgeting <span style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                            <ul class="submenu">
                                <li><a href="#">Annual Budget <span style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                <ul class="submenu">
                                    <li><a href="{{ url('acc/proposedannualbudget/create') }}">Proposed Annual Budget</a></li>
                                    <li><a href="{{ url('acc/draftannualbudget/create') }}">Draft Annual Budget</a></li>
                                    <li><a href="{{ url('acc/approvedannualbudget/create') }}">Approved Annual Budget</a></li>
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

                    <li><a href="#">PURCHASE MANAGEMENT <span style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                        <ul class="submenu">
                            {{-- <li><a href="#">CREATE MEASUREMENT OF UNIT</a></li> --}}
                            <li><a href="{{ url('letter/indent') }}">LETTER OF INDENT</a></li>
                            <li><a href="{{ url('requestforpurchase') }}">REQUEST FOR PURCHASE</a></li>
                            <li><a href="{{ url('createfinancialadvice') }}">CREATE FINANCIAL ADVICE / REQUEST FOR PAYMENT</a></li>
                        </ul>
                    </li>

                    <li><a href="#">INVENTORY MANAGEMENT <span style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                        <ul class="submenu">
                            <li><a href="#">INVENTORY MASTER DATA <span style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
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
                        $unique_page_numbers = [];
                        $unique_childpage_numbers = [];
                        $unique_childpage2_numbers = [];
                        $unique_childpage3_numbers = [];
                        $unique_childpage4_numbers = [];
                        $unique_childpage5_numbers = [];
                        $unique_childpage6_numbers = [];
                        foreach ($employee_rights_list as $key => $item) {
                            $module_list = DB::table('all_rights')
                                ->where('page_no', $item)
                                ->first();

                                if (!in_array($module_list->child_page_no, $unique_childpage_numbers)) {
                                $unique_childpage_numbers[] = $module_list->child_page_no;
                            }

                            if (!in_array($module_list->module_id, $unique_numbers)) {
                                $unique_numbers[] = $module_list->module_id;
                            }
                            if (!in_array($module_list->page_no, $unique_page_numbers)) {
                                $unique_page_numbers[] = $module_list->page_no;
                            }

                            if (!in_array($module_list->child_page_no_2, $unique_childpage2_numbers)) {
                                $unique_childpage2_numbers[] = $module_list->child_page_no_2;
                            }

                            if (!in_array($module_list->child_page_no_3, $unique_childpage3_numbers)) {
                                $unique_childpage3_numbers[] = $module_list->child_page_no_3;
                            }

                            if (!in_array($module_list->child_page_no_4, $unique_childpage4_numbers)) {
                                $unique_childpage4_numbers[] = $module_list->child_page_no_4;
                            }

                            if (!in_array($module_list->child_page_no_5, $unique_childpage5_numbers)) {
                                $unique_childpage5_numbers[] = $module_list->child_page_no_5;
                            }
                            if (!in_array($module_list->child_page_no_6, $unique_childpage6_numbers)) {
                                $unique_childpage6_numbers[] = $module_list->child_page_no_6;
                            }
                        }

                        // $get_final_menu_list = DB::table('all_rights')
                        //     ->whereIn('page_no', $unique_numbers)
                        //     ->where('module_id', '!=', 100)
                        //     ->whereNull('child_page_no')
                        //     ->get();

                        // var_dump($unique_numbers);

                    @endphp
                    @php
                    $module_list = DB::table('all_rights')
                                                ->select('*')
                                                // ->where(['module_id' => '3500'])
                                                ->whereIn('page_no', $unique_childpage2_numbers)
                                                // ->whereIn('page_no', $unique_page_numbers)
                                                ->whereNotIn('page_no', [3001, 3002, 3003, 3005, 3009, 4800, 4801, 4802])
                                                ->orderby('sort_order', 'asc')
                                                ->get();
                            @endphp
                            @if ($module_list)
                                @foreach ($module_list as $key => $menu)
                                    <li>
                                        <a href="javascript:void(0)">
                                           {{ $menu->responsibility }} {{ $menu->page_no }} {{ var_dump($unique_childpage3_numbers) }} <span style="font-size: 14px;font-weight: 500;">&rsaquo;</span>
                                        </a>
                                        @php

                                            $get_submodule_list = DB::table('all_rights')
                                                ->select('*')
                                                // ->where('page_no', $menu->page_no)
                                                ->where('child_page_no_2', $menu->page_no)
                                                // ->where('child_page_no_2','!=',null)
                                                // ->whereIn('child_page_no', $unique_childpage3_numbers)
                                                ->orderby('sort_order', 'asc')
                                                ->get();
        
                                            // var_dump($get_submodule_list);
        
                                        @endphp
                                        @if (isset($get_submodule_list))
                                            <ul class="submenu">
                                                @foreach ($get_submodule_list as $submenu)
                                                    <li>
                                                        <a href="javascript:void(0)">{{ $submenu->responsibility }} {{ $submenu->page_no }}<span style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                                        @php
                                                            $get_permission_list = DB::table('all_rights')
                                                ->select('*')
                                                ->where('main_screen_view_ums', 'Y')
                                                ->where('child_page_no_3', $submenu->page_no)
                                                // ->whereIn('page_no', $unique_childpage4_numbers)
                                                // ->whereIn('page_no', $unique_page_numbers)
                                                ->orderby('sort_order', 'asc')
                                                ->get();
                                                          
                                                            
                                                            // $filtered_submodule_list = $get_permission_list->whereIn('child_page_no', [10096,10114,10127]);
        
                                                            // and page_no not in (select page_no from aclon_role_rights where role_id='".$role_id."')
                                                        @endphp
                                                        @if (isset($get_permission_list))
                                                            <ul class="submenu">
                                                                @foreach ($get_permission_list as $data)
                                                                    <li>
                            <a @if ($data->url != null) @if (Route::has($data->url) && in_array($data->page_no, $unique_page_numbers)) href="{{ route($data->url) }}" @else href="javascript:void(0)" @endif
                            @else href="javascript:void(0)" @endif>{{ $data->responsibility }} @if ($data->url == null)<span style="font-size: 14px;font-weight: 500;">&rsaquo;</span> @endif</a>
                                                                        {{-- Test  --}}
                                                                        @php
                                                                $get_inner_list = DB::table('all_rights')
                                                            ->select('*')
                                                            ->where('main_screen_view_ums', 'Y')
                                                            ->whereIn('page_no', $unique_childpage5_numbers)
                                                            ->orWhere(function($query) use ($unique_childpage5_numbers) {
                                                                $query->whereIn('child_page_no', $unique_childpage5_numbers)
                                                                    ->whereNotNull('url');
                                                            })
                                                            ->orderby('sort_order', 'asc')
                                                            ->get();
                                                                        var_dump($unique_childpage5_numbers);
                                                                            
                                                                        @endphp
                                                                        {{-- 1  --}}
                                                                       
                                                                        @if ($data->url == null)
                                                                            @if ($get_inner_list)
                                                                                <ul class="submenu">
                                                                                    @foreach ($get_inner_list as $data2)
                                                                                    {{-- 2  --}}
                                                                                    {{-- && in_array($data2->page_no, $unique_page_numbers) --}}
                                                                                    @if ($data2->url != null  && in_array($data2->page_no, $unique_page_numbers))
                                                                                    <li>
                                                                                        <a @if ($data2->url != null) @if (Route::has($data2->url)) href="{{ route($data2->url) }}" @else href="javascript:void(0)" @endif
                                                                                            @endif>{{ $data2->responsibility }} </a>
                                                                                    </li>
                                                                                        
                                                                                    @else
                                                                                        <li><a href="javascript:void(0)">{{ $data2->responsibility }} @if ($data2->url == null)<span style="font-size: 14px;font-weight: 500;">&rsaquo;</span> @endif</a>
                                                                                        <ul class="submenu">
        
                                                                                            @php
                                                                            $get_inner_list_2 = DB::table('all_rights')
                                                                        ->select('*')
                                                                        ->where('main_screen_view_ums', 'Y')
                                                                        ->whereIn('page_no', $unique_childpage6_numbers)
                                                                        ->orderby('sort_order', 'asc')
                                                                        ->get();
                                                                                            @endphp
        
                                                                                            @foreach ($get_inner_list_2 as $data3)

                                                                                            {{-- 3 --}}
                                                                                            @if ($data3->url != null  && in_array($data3->page_no, $unique_page_numbers))
                                                                                            <li>
                                                                                                <a @if ($data3->url != null) @if (Route::has($data3->url)) href="{{ route($data3->url) }}" @else href="javascript:void(0)" @endif
                                                                                                    @endif>{{ $data3->responsibility }} </a>
                                                                                            </li>
                                                                                                
                                                                                            @else 
                                                                                            <li> 
                                                                                            
                                                                                            <a href="javascript:void(0)">{{ $data3->responsibility }} @if ($data3->url == null)<span style="font-size: 14px;font-weight: 500;">&rsaquo;</span> @endif</a>
                                                                                            
                                                                                            <ul class="submenu">
                                                                                                @php
                                                                        $get_inner_list_3 = DB::table('all_rights')
                                                                        ->select('*')
                                                                        ->where('main_screen_view_ums', 'Y')
                                                                        ->where('child_page_no', $data3->page_no)
                                                                        ->orderby('sort_order', 'asc')
                                                                        ->get();
                                                                                                
                                                                        
                                                                                        @endphp
    
                                                                                        @foreach ($get_inner_list_3 as $data4)

                                                                                        {{-- 4  --}}
                                                                                        @if ($data4->url != null  && in_array($data4->page_no, $unique_page_numbers))
                                                                                        <li>
                                                                                            <a @if ($data4->url != null) @if (Route::has($data4->url)) href="{{ route($data4->url) }}" @else href="javascript:void(0)" @endif
                                                                                                @endif>{{ $data4->responsibility }} </a>
                                                                                        </li>
                                                                                        
                                                                                       @endif
                                                                                        @endforeach
                                                                                                </ul>
                                                                                            </li>
                                                                                            @endif
                                                                                            @endforeach
                                                                                        </ul>
                                                                                        </li>
                                                                                    @endif
                                                                                    @endforeach
                                                                                </ul>
                                                                            @endif
                                                                        @endif
                                                                        {{-- Test  --}}
        
                                                                    </li>
                                                                @endforeach
        
                                                            </ul>
                                                        @endif
                                                        {{-- URL  --}}
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @endif
                                    </li>
                                @endforeach
                                {{-- </ul> --}}
                            @endif



                    <li><a href="#">STRUCTURES <span style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                        <ul class="submenu">
                            <li><a href="#">Organization Structures <span style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                            <ul class="submenu">
                                <li><a href="{{ url('companies/list') }}">Create Company Code</a></li>
                                <li><a href="{{ url('acc/company/nature/list') }}">Create Company Nature</a></li>
                                <li><a href="{{ url('company/type/list') }}">Create Company Type</a></li>
                                <li><a href="{{ url('acc/currency/list') }}">Create Currency</a></li>
                                <li><a href="{{ url('acc/country/list') }}">Create Country</a></li>
                                <li><a href="{{ url('acc/province/list') }}">Create Province or Estate</a></li>
                                <li><a href="{{ url('acc/city/list') }}">Create City</a></li>
                                <li><a href="{{ url('list/ounit') }}">Create Operating Unit</a></li>
                                <li><a href="{{ url('list/faculty') }}">Create Faculties & Business Area</a></li>
                                <li><a href="{{ url('list/institutes') }}">Create Institute</a></li>
                                <li><a href="{{ url('company/list') }}">Create Company Profile</a></li>
                                <li><a href="{{ url('acc/assignnorangegroupdeptacodec/list') }}">Assign Coding / Number Range for Department Group</a></li>
                                <li><a href="{{ url('dept/group/list') }}">Create Department Group</a></li>
                                <li><a href="{{ url('acc/assignnorangedeptacodec/list') }}">Assign Coding / Number Range for Department</a></li>
                                <li><a href="{{ url('dept/list') }}">Create Department</a></li>
                            </ul>
                            </li>
                            {{-- <li><a href="#">Master Data Structures <span style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                <ul class="submenu">
                                    <li><a href="#">Assign Coding / Number Range for Head of Program / Profit Center</a></li>
                                    <li><a href="#">Create Head of Program / Profit Centre</a></li>
                                    <li><a href="#">Assign Coding / Number Range for Group of Program / Profit Center</a></li>
                                    <li><a href="#">Create Group of Program / Profit Centre</a></li>
                                    <li><a href="#">Assign Coding / Number Range for Program / Profit Center</a></li>
                                    <li><a href="#">Create Program / Profit Centre</a></li>
                                    <li><a href="#">Assign Coding / Number Range for Head of Products / Items</a></li>
                                    <li><a href="#">Create Head of Products / Items</a></li>
                                    <li><a href="#">Assign Coding / Number Range for Group of Products / Items</a></li>
                                    <li><a href="#">Create Group of Products / Items</a></li>
                                    <li><a href="#">Assign Coding / Number Range for Products / Items</a></li>
                                    <li><a href="#">Create Products / Items</a></li>
                                </ul>
                                </li> --}}
                                <li><a href="#">Reporting Structures <span style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                    <ul class="submenu">
                                        <li><a href="{{ url('acc/reportheadtitle/list') }}">Create Head of Report Title</a></li>
                                        <li><a href="{{ url('acc/reportclass/list') }}">Create Report Class</a></li>
                                        <li><a href="{{ url('acc/particularsforreportclass/list') }}">Create Particulars for Report Class</a></li>
                                        <li><a href="{{ url('acc/assignparticularstoreportclass/list') }}">Assign Particulars to Report Class</a></li>
                                    </ul>
                                </li>
                                <li><a href="#">Accounting Structures <span style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                    <ul class="submenu">
                                        <li><a href="{{ url('acc/head/chart/list') }}">Create Head of Chart of Account ID</a></li>
                                        <li><a href="{{ url('acc/chart/list') }}">Create Chart of Account ID</a></li>
                                        <li><a href="{{ url('acc/assigntohead/list') }}">Assign Chart of Account ID to Head of Chart of Account ID</a></li>
                                        <li><a href="{{ url('acc/assigntocompany/list') }}">Assign Chart of Account ID to Company</a></li>
                                        {{-- <li><a href="{{ url('acc/headofaccount/list') }}">Create Head of Account</a></li> --}}
                                        {{-- <li><a href="">Assign Head of Account to Report Head & Report Class</a></li> --}}
                                        <li><a href="{{ url('acc/headofacctype/list') }}">Create Account Type</a></li>
                                        {{-- <li><a href="">Assign Account Type to Head of Account & Head of Report & Report Class</a></li> --}}
                                        {{-- <li><a href="{{ url('acc/groupaccounts/list') }}">Create Group Accounts</a></li> --}}
                                        <li><a href="{{ url('acc/assigngroupacctoacctype/list') }}">Assign Group Accounts to Account Type</a></li>
                                        <li><a href="{{ url('acc/glaccnature/list') }}">Create Nature of GL Accounts</a></li>
                                        <li><a href="{{ url('acc/subglaccautocodecreation/list') }}">Create GL Accounts Coding Range for Auto GL Code Creation</a></li>
                                        {{-- <li><a href="{{ url('acc/glaccounts/list') }}">Create GL Accounts</a></li> --}}
                                        <li><a href="{{ url('acc/assignglacctorchartacc/list') }}">Assign GL Accounts to Report & Chart of Account Structures</a></li>
                                    </ul>
                                </li>
                                <li><a href="#">Account Payable Structures <span style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                    <ul class="submenu">
                                        <li><a href="#">Account Payable Structures <span style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                        <ul class="submenu">
                                            <li><a href="{{ url('acc/payable/assigncoderangetoheadofitems/list') }}">ASSIGN CODE RANGE TO HEAD OF ITEMS TYPE</a></li>
                                            <li><a href="{{ url('acc/payable/assigncoderangetogroupofitems/list') }}">ASSIGN CODE RANGE TO GROUP OF ITEMS</a></li>
                                            <li><a href="{{ url('acc/payable/assigncoderangetofixedassetsitems/list') }}">ASSIGN CODE RANGE TO FIXED ASSETS ITEMS</a></li>
                                            <li><a href="{{ url('acc/payable/assigncoderangetooperatingitems/list') }}">ASSIGN CODE RANGE TO OPERATING ITEMS</a></li>
                                        </ul>
                                        </li>
                                        <li><a href="#">Vendor Structure <span style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                            <ul class="submenu">
                                                <li><a href="{{ url('acc/vendor/assigncoderangetovendors/list') }}">ASSIGN CODE RANGE TO VENDORS</a></li>
                                            </ul>
                                            </li>
                                    </ul>
                                </li>
        
                                <li><a href="#">Utility Management Structure <span style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                    <ul class="submenu">
                                            <li><a href="{{ url('form/utility/head/code') }}">CREATE HEAD OF UTILITY</a></li>
                                            <li><a href="{{ url('form/utility/group') }}">CREATE UTILITY GROUP</a></li>
                                            <li><a href="{{ url('form/utility/type') }}">CREATE UTILITY TYPE</a></li>
                                            <li><a href="{{ url('form/assign-item/vendor-account') }}">ASSIGN ITEM AND VENDOR ACCOUNT TO UTILITY TYPE</a></li>
                                            <li><a href="{{ url('form/consumer/number') }}">CREATE CONSUMER NUMBER</a></li>
                                            <li><a href="{{ url('form/assign-consumer/cost-center') }}">CREATE ASSIGN CONSUMBER NUMBER TO COST CENTER</a></li>
                                    </ul>
                                </li>
        
                        </ul>
                        </li>
                        
                            <li><a href="#">ACCOUNTING AND FINANCE <span style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                <ul class="submenu">
                                    <li><a href="#">General Ledger Accounting <span style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                <ul class="submenu">
                                    <li><a href="#">Maintain GL Master Data <span style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                        <ul class="submenu">
                                            <li><a href="#">Chart of Account <span style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                                <ul class="submenu">
                                                    <li><a href="{{ url('acc/headofaccount/list') }}">Create Head of Account</a></li>
                                                    <li><a href="{{ url('acc/groupaccounts/list') }}">Create Group of Account</a></li>
                                                    <li><a href="{{ url('acc/glaccounts/list') }}">Create GL Account</a></li>
                                                    <li><a href="{{ url('acc/subglaccounts/list') }}">Create Sub GL Account</a></li>
                                                </ul>
                                            </li>
                                        </ul>
                                    </li>
                                    <li><a href="#">Journal General <span style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                        <ul class="submenu">
                                        <li><a href="{{ url('acc/pettycash/journalvoucher/create') }}">Create Journal Voucher</a></li>
                                        <li><a href="{{ url('PayrollJV') }}">Payroll Journal Voucher</a></li>    
                                    </ul>
                                    </li>
                                    <li><a href="#">MIS Reporting <span style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                        <ul class="submenu">
                                            <li><a href="#">General Ledger Reports <span style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                                <ul class="submenu">
                                                    <li><a href="{{ url('acc/reports/gl-reports') }}">General Ledger</a></li>
                                                    <li><a href="{{ url('acc/reports/financial/statements') }}">Trial Balance</a></li>
                                                </ul>
                                            </li>
                                            <li><a href="#">Financial Reporting <span style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                                <ul class="submenu">
                                                    <li><a href="#">Financial Statement <span style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                                        <ul class="submenu">
                                                            <li><a href="{{ url('acc/financial-reporting/income-statement/summarized-notes/report') }}">Income Statement</a></li>
                                                            <li><a href="{{ url('acc/financial-reporting/balance-sheet/summarized-notes/report') }}">Balance Sheet</a></li>
                                                            <li><a href="{{ url('acc/financial-reporting/income-statement/annexures-notes/report') }}">Income Statement Notes / Annexures</a></li>
                                                            <li><a href="{{ url('acc/financial-reporting/balance-sheet/annexures-notes/report') }}">Balance Sheet Notes / Annexures</a></li>
                                                        </ul>
                                                    </li>
                                                </ul>
                                            </li>
                                        </ul>
                                    </li>
                                </ul>
                            </li>
        
                            <li><a href="#">Account Payable <span style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                            <ul class="submenu">
                                <li><a href="#">Item Master <span style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                <ul class="submenu">
                                    <li><a href="{{ url('acc/payable/headofitems/list') }}">CREATE HEAD OF ITEMS</a></li>
                                    <li><a href="{{ url('acc/payable/headofitemstype/list') }}">CREATE HEAD OF ITEM TYPE</a></li>
                                    <li><a href="{{ url('acc/payable/groupofitems/list') }}">CREATE GROUP OF ITEMS</a></li>
                                    <li><a href="{{ url('acc/payable/items/list') }}">CREATE ITEMS</a></li>
                                </ul>
                                </li>
                                <li><a href="#">Vendor Master <span style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                    <ul class="submenu">
                                        <li><a href="{{ url('acc/vendor/createheadofvendor/list') }}">CREATE HEAD OF VENDOR</a></li>
                                        <li><a href="{{ url('acc/vendor/creategroupofvendor/list') }}">CREATE GROUP OF VENDOR</a></li>
                                        <li><a href="{{ url('acc/vendor/createvendortype/list') }}">CREATE VENDOR TYPE</a></li>
                                        <li><a href="{{ url('acc/vendor/createbusinessclassofvendor/list') }}">CREATE BUSINESS CLASS OF VENDOR</a></li>
                                        {{-- <li><a href="#">REQUEST TO CREATE VENDORS</a></li> --}}
                                        <li><a href="{{ url('acc/vendor/createvendorsandprofile/list') }}">CREATE VENDORS & PROFILE</a></li>
                                        <li><a href="{{ url('acc/vendor/activetaxpayerfbrincometax/create') }}">ACTIVE TAXPAYER LIST OF FBR INCOME TAX</a></li>
                                    </ul>
                                    </li>
                                    <li><a href="#">Create Invoice</a></li>
                                    <li><a href="#">Create Payment</a></li>
                                    <li><a href="#">Account Payable Reports <span style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                        <ul class="submenu">
                                            <li><a href="{{ url('acc/vendor/vendor-account-statement/report') }}">Vendor Statement line Item Report</a></li>
                                            <li><a href="{{ url('acc/vendor/vendor-balance/report') }}">Vendor Balance Statement Report</a></li>
                                        </ul>
                                        </li>
                            </ul>
                            </li>
        
                            <li><a href="#">Banking & Investment <span style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                <ul class="submenu">
                                    <li><a href="#">Banking <span style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                    <ul class="submenu">
                                        <li><a href="{{ url('/form/bank/code') }}">CREATE BANK CODE</a></li>
                                        <li><a href="{{ url('/form/bank-head-office') }}">CREATE BANK HEAD OFFICE</a></li>
                                        <li><a href="{{ url('/form/bank-branch') }}">CREATE BANK BRANCH</a></li>
                                        <li><a href="{{ url('/form/bank-account-status') }}">CREATE BANK ACCOUNT STATUS</a></li>
                                        <li><a href="{{ url('/form/bank-nature') }}">CREATE BANK ACCOUNT NATURE</a></li>
                                        <li><a href="{{ url('/form/bank-profile') }}">MAINTAIN BANK PROFILE</a></li>
                                        <li><a href="{{ url('/form/bank-accounts') }}">MAINTAIN BANK ACCOUNTS</a></li>
                                        <li><a href="{{ url('/form/bank-instrument/types') }}">CREATE BANK INSTRUMENT TYPE</a></li>
                                        <li><a href="{{ url('/form/bank-instrument/lot') }}">MAINTAIN BANK INSTRUMENT LOTS</a></li>
                                        <li><a href="{{ url('/form/bank-instrument/cancellation') }}">CREATE BANK INSTRUMENT CANCELLATION TYPE</a></li>
                                        <li><a href="{{ url('/form/bank-instrument') }}">CREATE BANK INSTRUMENT</a></li>
                                        <li><a href="{{ url('/acc/bank/bank-statement/report') }}">CREATE Bank Account Statement</a></li>
                                        <li><a href="{{ url('/acc/bank/bank-reconciliation/manual/report') }}">BANK RECONCILIATION PROCESS FOR MANUAL RECONCILIATION</a></li>
                                        <li><a href="{{ url('/acc/bank/bank-reconciliation/auto/report') }}">BANK RECONCILIATION PROCESS FOR AUTOMETIC RECONCILIATION</a></li>
                                        <li><a href="{{ url('/acc/assign/subglforvoucher') }}">Assign Sub Gl for Bank Payment</a></li>
                                        <li><a href="{{ url('/acc/bankpayment/voucher') }}">Bank Payment Voucher</a></li>
                                        <li><a href="{{ url('/acc/bankpayment/uploadexcelform') }}">Upload Payment Date Excel</a></li>
                                    </ul>
                                    </li>
                                    <li><a href="#">Investment <span style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                        <ul class="submenu">
                                            <li><a href="{{ url('form/bank-investment') }}">CREATE INVESTMENT CODE</a></li>
                                            <li><a href="{{ url('form/bank-investment/type') }}">CREATE INVESTMENT TYPE</a></li>
                                            
                                            <li><a href="{{ url('form/bank-investment/group') }}">CREATE INVESTMENT GROUP</a></li>
                                            <li><a href="{{ url('form/bank-investment/group-class') }}">CREATE INVESTMENT GROUP CLASS</a></li>
                                            <li><a href="{{ url('form/bank-investment/item') }}">CREATE ITEM OF INVESTMENT</a></li>
                                           
                                           
                                           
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
        
                                <li><a href="#">Taxation Management <span style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                               
                                    <ul class="submenu">
                                    <li><a href="{{ url('acc/headoftaxation/list') }}">CREATE HEAD OF TAXATION</a></li>
                                    <li><a href="{{ url('acc/typeoftaxation/list') }}">CREATE TYPE OF TAXATION</a></li>
                                    <li><a href="{{ url('/acc/taxnature/list') }}">CREATE NATURE OF TAXATION</a></li>
                                    <li><a href="{{ url('/acc/taxsection/list') }}">CREATE SECTION OF TAXATION</a></li>
                                    <li><a href="{{ url('/acc/withholdingtaxrate/create') }}">CREATE TAX RATE</a></li>
                                    <li><a href="{{ url('/acc/assignwithholdingtaxratetosubglacc/create') }}">ASSIGN SUB GL TO WTR</a></li>
                                </ul>


                                </li>
        
        
                                <li><a href="#">Fund Management <span style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                    <ul class="submenu">
                                        <li><a href="#">Petty Cash <span style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                        <ul class="submenu">
                                            <li><a href="{{ url('acc/pettycash/voucher/create') }}">PETTY CASH VOUCHER</a></li>
                                            <li><a href="{{ url('acc/pettycash/reimbursementadvice/create') }}">PETTY CASH REIMBURSEMENT ADVICE</a></li>
                                            <li><a href="{{ url('acc/pettycash/register/create') }}">PETTY CASH REGISTER</a></li>
                                        </ul>
                                        </li>
                                    </ul>
                                </li>
        
                                <li><a href="#">Budgeting <span style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                    <ul class="submenu">
                                        <li><a href="#">Annual Budget <span style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                        <ul class="submenu">
                                            <li><a href="{{ url('acc/proposedannualbudget/create') }}">Proposed Annual Budget</a></li>
                                            <li><a href="{{ url('acc/draftannualbudget/create') }}">Draft Annual Budget</a></li>
                                            <li><a href="{{ url('acc/approvedannualbudget/create') }}">Approved Annual Budget</a></li>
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
        
                            <li><a href="#">PURCHASE MANAGEMENT <span style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                <ul class="submenu">
                                    {{-- <li><a href="#">CREATE MEASUREMENT OF UNIT</a></li> --}}
                                    <li><a href="{{ url('letter/indent') }}">LETTER OF INDENT</a></li>
                                    <li><a href="{{ url('requestforpurchase') }}">REQUEST FOR PURCHASE</a></li>
                                    <li><a href="{{ url('createfinancialadvice') }}">CREATE FINANCIAL ADVICE / REQUEST FOR PAYMENT</a></li>
                                </ul>
                            </li>
        
                            <li><a href="#">INVENTORY MANAGEMENT <span style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                <ul class="submenu">
                                    <li><a href="#">INVENTORY MASTER DATA <span style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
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
               

            </ul>
        <!-- End Sidebar navigation -->
    </div>
    </div>
    <!-- End Sidebar scroll-->
</aside>


<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script>
    jQuery(document).ready(function() {
        jQuery('ul.menu li a').text(function(_, text) {
   return text.charAt(0).toUpperCase() + text.slice(1).toLowerCase();
});
        // console.log(window.location.href);
        // if (window.location.href == 'http://localhost:8080/companies/list')

        // {
        //     $('.sub_module').addClass('active');
        // }

        // console.log("ready!");
        // const sidebarNav = jQuery("#sidebarnav");
        // const links = sidebarNav.find("a");

        // const activeLink = sidebarNav.find(".active");
        // console.log(activeLink);

        // setTimeout(function() {
        //     console.log('hand bahia')
        //     jQuery(activeLink).click();
        // }, 5000);

    });
</script>
