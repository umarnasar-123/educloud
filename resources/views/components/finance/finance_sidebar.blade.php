<aside class="left-sidebar">
    <style>
        .sidebar {
            background-color: #f4f4f4;
        }

        aside.left-sidebar {
            width: 45px;
            background-color: #e4e9ec !important ;
        }

        ul.menu {
            background: #333f4f;
            width: 45px;
            height: 200px;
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
            z-index: 1000;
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

        li a {
            text-transform: capitalize;
        }

        /* Responsive styles */
        .sidebar-toggle {
            display: none;
            background: #333f4f;
            color: white;
            border: none;
            padding: 10px;
            width: 100%;
            text-align: left;
            cursor: pointer;
        }

        .sidebar-toggle:hover {
            background: #2a3441;
        }

        .sidebar-toggle:after {
            content: '\25BC';
            float: right;
        }

        .sidebar-toggle.collapsed:after {
            content: '\25B6';
        }


    </style>

    <!-- Collapse button for mobile -->

    <?php
    $userinfo = Session::get('userinfo');
    $gender = $userinfo->gender;
    $user_id = $userinfo->emp_id;

    $ishod = Session::get('ishod');
    $report_to = Session::get('report_to');
    $has_budget_user = DB::table('annual_budget_employees')->where('emp_id', $user_id)->exists();
    $verticalMenuData = \App\Models\WebMenu::where('is_menu', 'Y')->whereNull('child_page_no')->with('submenu', 'submenu.subMenuModule', 'submenu.modulePermission')->orderBy('menu_order', 'ASC')->get();
    ?>

    <!-- Sidebar scroll-->
    <div class="scroll-sidebar ovr-hide">
        <!-- User Profile-->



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
                    <li>

                        <svg width="20px" height="20px" viewBox="0 0 24 24" fill="none"
                            xmlns="http://www.w3.org/2000/svg" stroke="#f2eded">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <path fill-rule="evenodd" clip-rule="evenodd"
                                    d="M7.90695 4.25572C7.57591 2.9589 6.39994 2 5 2C3.34315 2 2 3.34315 2 5C2 6.39994 2.9589 7.57591 4.25572 7.90695C4.25194 7.93744 4.25 7.96849 4.25 8V16C4.25 16.0315 4.25195 16.0626 4.25572 16.093C2.9589 16.4241 2 17.6001 2 19C2 20.6569 3.34315 22 5 22C6.39994 22 7.57591 21.0411 7.90695 19.7443C7.93744 19.7481 7.96849 19.75 8 19.75H16C16.0315 19.75 16.0626 19.7481 16.093 19.7443C16.4241 21.0411 17.6001 22 19 22C20.6569 22 22 20.6569 22 19C22 17.6001 21.0411 16.4241 19.7443 16.093C19.7481 16.0626 19.75 16.0315 19.75 16V8C19.75 7.96849 19.7481 7.93744 19.7443 7.90695C21.0411 7.57591 22 6.39994 22 5C22 3.34315 20.6569 2 19 2C17.6001 2 16.4241 2.9589 16.093 4.25572C16.0626 4.25195 16.0315 4.25 16 4.25H8C7.96849 4.25 7.93744 4.25194 7.90695 4.25572ZM5.74428 7.90695C5.74806 7.93744 5.75 7.96849 5.75 8L5.75 16C5.75 16.0315 5.74805 16.0626 5.74428 16.093C6.80311 16.3633 7.63667 17.1969 7.90695 18.2557C7.93744 18.2519 7.96849 18.25 8 18.25H16C16.0315 18.25 16.0626 18.2519 16.093 18.2557C16.3633 17.1969 17.1969 16.3633 18.2557 16.093C18.2519 16.0626 18.25 16.0315 18.25 16V8C18.25 7.96849 18.2519 7.93744 18.2557 7.90695C17.1969 7.63667 16.3633 6.80311 16.093 5.74428C16.0626 5.74805 16.0315 5.75 16 5.75H8C7.96849 5.75 7.93744 5.74806 7.90695 5.74429C7.63666 6.80311 6.80311 7.63667 5.74428 7.90695Z"
                                    fill="#ffffff"></path>
                            </g>
                        </svg>


                        <ul class="submenu">
                            <li>
                                <a href="#">STRUCTURES <span
                                        style="font-size: 14px; font-weight: 500;">&rsaquo;</span></a>
                                <ul class="submenu">
                                    <li>
                                        <a href="#">Organization Structures <span
                                                style="font-size: 14px; font-weight: 500;">&rsaquo;</span></a>
                                        <ul class="submenu">
                                            <li><a href="{{ url('companies/list') }}">Create Company Code</a></li>
                                            <li><a href="{{ url('acc/company/nature/list') }}">Create Company Nature</a>
                                            </li>
                                            <li><a href="{{ url('company/type/list') }}">Create Company Type</a></li>
                                            <li><a href="{{ url('acc/currency/list') }}">Create Currency</a></li>
                                            <li><a href="{{ url('acc/country/list') }}">Create Country</a></li>
                                            <li><a href="{{ url('acc/province/list') }}">Create Province or Estate</a>
                                            </li>
                                            <li><a href="{{ url('acc/city/list') }}">Create City</a></li>
                                            <li><a href="{{ url('list/ounit') }}">Create Operating Unit</a></li>
                                            <li><a href="{{ url('list/faculty') }}">Create Faculties & Business Area</a>
                                            </li>
                                            <li><a href="{{ url('list/institutes') }}">Create Institute</a></li>
                                            <li><a href="{{ url('company/list') }}">Create Company Profile</a></li>
                                            <li><a href="{{ url('acc/assignnorangegroupdeptacodec/list') }}">Assign
                                                    Coding / Number Range for Department Group</a></li>
                                            <li><a href="{{ url('dept/group/list') }}">Create Department Group</a></li>
                                            <li><a href="{{ url('acc/assignnorangedeptacodec/list') }}">Assign Coding /
                                                    Number Range for Department</a></li>
                                            <li><a href="{{ url('dept/list') }}">Create Department</a></li>
                                        </ul>
                                    </li>
                                    <!-- Other submenu items here -->
                                </ul>
                            </li>
                        </ul>
                    </li>


                    <li><a href="#"> <span class="menu-icon">💰</span><span
                                style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                        <ul class="submenu">
                            <li><a href="#">ACCOUNTING & FINANCE <span
                                        style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                <ul class="submenu">
                                    <li><a href="#">General Ledger Accounting <span
                                                style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                        <ul class="submenu">
                                            <li><a href="#">Maintain GL Master Data <span
                                                        style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                                <ul class="submenu">
                                                    <li><a href="#">Chart of Account <span
                                                                style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                                        <ul class="submenu">
                                                            <li><a href="{{ url('acc/headofaccount/list') }}">Create
                                                                    Head of
                                                                    Account</a></li>
                                                            <li><a href="{{ url('acc/groupaccounts/list') }}">Create
                                                                    Group of
                                                                    Account</a></li>
                                                            <li><a href="{{ url('acc/glaccounts/list') }}">Create GL
                                                                    Account</a></li>
                                                            <li><a href="{{ url('acc/subglaccounts/list') }}">Create
                                                                    Sub GL
                                                                    Account</a></li>
                                                        </ul>
                                                    </li>
                                                </ul>
                                            </li>
                                            <li><a href="#">Journal General <span
                                                        style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                                <ul class="submenu">
                                                    <li><a href="{{ url('/acc/manual/jv-bpv/create') }}">Manual
                                                            Transaction</a></li>
                                                    <li><a href="{{ url('acc/pettycash/journalvoucher/create') }}">Create
                                                            Journal Voucher</a></li>
                                                    <li><a href="{{ url('/acc/journalvoucher/approval') }}">Approval of
                                                            JV</a></li>

                                                    <li><a href="{{ url('PayrollJV') }}">Payroll Journal Voucher</a>
                                                    </li>
                                                    <li><a href="{{ url('/document/recieved') }}">Pending Requests</a>
                                                    </li>
                                                    <li><a href="{{ url('/paymentreport') }}">Payment Report</a></li>

                                                </ul>
                                            </li>
                                            <li><a href="#">MIS Reporting <span
                                                        style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                                <ul class="submenu">
                                                    <li><a href="#">General Ledger Reports <span
                                                                style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                                        <ul class="submenu">
                                                            <li><a href="{{ url('acc/reports/gl-reports') }}">General
                                                                    Ledger</a></li>
                                                            <li><a
                                                                    href="{{ url('acc/reports/financial/statements') }}">Trial
                                                                    Balance</a></li>
                                                        </ul>
                                                    </li>
                                                    <li><a href="#">Financial Reporting <span
                                                                style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                                        <ul class="submenu">
                                                            <li><a href="#">Financial Statement <span
                                                                        style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                                                <ul class="submenu">
                                                                    <li><a
                                                                            href="{{ url('acc/financial-reporting/income-statement/summarized-notes/report') }}">Income
                                                                            Statement</a></li>
                                                                    <li><a
                                                                            href="{{ url('acc/financial-reporting/balance-sheet/summarized-notes/report') }}">Balance
                                                                            Sheet</a></li>
                                                                    <li><a
                                                                            href="{{ url('acc/financial-reporting/income-statement/annexures-notes/report') }}">Income
                                                                            Statement Notes / Annexures</a></li>
                                                                    <li><a
                                                                            href="{{ url('acc/financial-reporting/balance-sheet/annexures-notes/report') }}">Balance
                                                                            Sheet Notes / Annexures</a></li>
                                                                </ul>
                                                            </li>
                                                        </ul>
                                                    </li>
                                                </ul>
                                            </li>
                                        </ul>
                                    </li>

                                    <li><a href="#">Account Payable <span
                                                style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                        <ul class="submenu">
                                            <li><a href="#">REFUND MASTER <span
                                                        style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                                <ul class="submenu">
                                                    <li><a href="{{ url('refund_types') }}">CREATE REFUND TYPE</a></li>
                                                    <li><a href="{{ url('refund_types_assign_subgl') }}">ASSIGN SUBGL
                                                            TO REFUND TYPE</a></li>
                                                    <li><a href="{{ url('student_refund_voucher') }}">STUDENT REFUND
                                                            JV</a></li>
                                                    <li><a href="{{ url('student_bank_voucher') }}">STUDENT REFUND
                                                            BPV</a></li>





                                                </ul>
                                            </li>
                                            <li><a href="#">Item Master <span
                                                        style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                                <ul class="submenu">
                                                    <li><a href="{{ url('acc/payable/headofitems/list') }}">CREATE
                                                            HEAD OF
                                                            ITEMS</a></li>
                                                    <li><a href="{{ url('acc/payable/headofitemstype/list') }}">CREATE
                                                            HEAD
                                                            OF ITEM TYPE</a></li>
                                                    <li><a href="{{ url('acc/payable/groupofitems/list') }}">CREATE
                                                            GROUP OF
                                                            ITEMS</a></li>
                                                    <li><a href="{{ url('acc/payable/items/list') }}">CREATE ITEMS</a>
                                                    </li>
                                                    <li><a href="{{ url('acc/payable/itemrequisition/listing') }}">
                                                            REQUESTS TO CREATE ITEMS</a></li>
                                                    <li><a href="{{ url('/acc/payable/itemsmappingforforms/list') }}">
                                                            ITEMS MAPPING FOR FORMS</a></li>


                                                </ul>
                                            </li>
                                            <li><a href="#">Vendor Master <span
                                                        style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                                <ul class="submenu">
                                                    <li><a href="{{ url('acc/vendor/createheadofvendor/list') }}">CREATE
                                                            HEAD
                                                            OF VENDOR</a></li>
                                                    <li><a href="{{ url('acc/vendor/creategroupofvendor/list') }}">CREATE
                                                            GROUP OF VENDOR</a></li>
                                                    <li><a href="{{ url('acc/vendor/createvendortype/list') }}">CREATE
                                                            VENDOR
                                                            TYPE</a></li>
                                                    <li><a
                                                            href="{{ url('acc/vendor/createbusinessclassofvendor/list') }}">CREATE
                                                            BUSINESS CLASS OF VENDOR</a></li>
                                                    {{-- <li><a href="#">REQUEST TO CREATE VENDORS</a></li> --}}
                                                    <li><a
                                                            href="{{ url('acc/vendor/createvendorsandprofile/list') }}">CREATE
                                                            VENDORS & PROFILE</a></li>
                                                    <li><a
                                                            href="{{ url('acc/vendor/activetaxpayerfbrincometax/create') }}">ACTIVE
                                                            TAXPAYER LIST OF FBR INCOME TAX</a></li>
                                                    <li><a href="{{ url('/upload/fbr/status') }}">FBR Active LIST
                                                            Upload</a>
                                                    </li>
                                                </ul>
                                            </li>
                                            <li><a href="{{ url('/createvendorinvoice') }}">Create Invoice</a></li>
                                            <li><a href="{{ url('/vendorinvocie/approval') }}">Approval of Invoice</a>
                                            </li>

                                            <li><a href="#">Create Payment</a></li>
                                            <li><a href="#">Account Payable Reports <span
                                                        style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                                <ul class="submenu">
                                                    <li><a
                                                            href="{{ url('acc/vendor/vendor-account-statement/report') }}">Vendor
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
                                                    <li><a href="{{ url('/acc/bankpayment/approval') }}">Approval of
                                                            BPV</a>
                                                    </li>
                                                    <li><a href="#">Bank Master <span
                                                                style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                                        <ul class="submenu">
                                                            <li><a href="{{ url('/form/bank/code') }}">CREATE BANK
                                                                    CODE</a>
                                                            </li>
                                                            <li><a href="{{ url('/form/bank-head-office') }}">CREATE
                                                                    BANK
                                                                    HEAD
                                                                    OFFICE</a></li>
                                                            <li><a href="{{ url('/form/bank-branch') }}">CREATE BANK
                                                                    BRANCH</a></li>
                                                            <li><a href="{{ url('/form/bank-account-status') }}">CREATE
                                                                    BANK
                                                                    ACCOUNT
                                                                    STATUS</a></li>
                                                            <li><a href="{{ url('/form/bank-nature') }}">CREATE BANK
                                                                    ACCOUNT
                                                                    NATURE</a></li>
                                                            <li><a href="{{ url('/form/bank-profile') }}">MAINTAIN
                                                                    BANK
                                                                    PROFILE</a>
                                                            </li>
                                                            <li><a href="{{ url('/form/bank-accounts') }}">MAINTAIN
                                                                    BANK
                                                                    ACCOUNTS</a>
                                                            </li>
                                                            <li><a href="{{ url('/form/bank-instrument/types') }}">CREATE
                                                                    BANK
                                                                    INSTRUMENT TYPE</a></li>
                                                            <li><a href="{{ url('/form/bank-instrument/lot') }}">MAINTAIN
                                                                    BANK
                                                                    INSTRUMENT LOTS</a></li>

                                                            <li><a
                                                                    href="{{ url('/form/bank-instrument/cancellation') }}">CREATE
                                                                    BANK
                                                                    INSTRUMENT CANCELLATION TYPE</a></li>
                                                            <li><a href="{{ url('/form/bank-instrument') }}">CREATE
                                                                    BANK
                                                                    INSTRUMENT</a></li>
                                                            <li><a
                                                                    href="{{ url('/acc/bank/bank-statement/report') }}">CREATE
                                                                    Bank
                                                                    Account Statement</a></li>
                                                            <li><a
                                                                    href="{{ url('/acc/bank/bank-reconciliation/manual/report') }}">BANK
                                                                    RECONCILIATION PROCESS FOR MANUAL RECONCILIATION</a>
                                                            </li>
                                                            <li><a
                                                                    href="{{ url('/acc/bank/bank-reconciliation/auto/report') }}">BANK
                                                                    RECONCILIATION PROCESS FOR AUTOMETIC
                                                                    RECONCILIATION</a></li>
                                                        </ul>
                                                    </li>
                                                    <li><a href="{{ url('/acc/assign/subglforvoucher') }}">Assign Sub
                                                            Gl for
                                                            Bank Payment</a></li>
                                                    <li><a href="{{ url('/acc/bankpayment/voucher') }}">Bank Payment
                                                            Voucher</a></li>


                                                    <li><a href="{{ url('/acc/bankpayment/uploadexcelform') }}">Upload
                                                            Payment Date Excel</a></li>

                                                    <li><a href="{{ url('/advance/apporval') }}">APPROVAL OF ADVANCE
                                                            PAYMENT</a></li>
                                                </ul>
                                            </li>
                                            <li><a href="#">Investment <span
                                                        style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                                <ul class="submenu">
                                                    <li><a href="{{ url('form/bank-investment') }}">CREATE INVESTMENT
                                                            CODE</a></li>
                                                    <li><a href="{{ url('form/bank-investment/type') }}">CREATE
                                                            INVESTMENT
                                                            TYPE</a></li>

                                                    <li><a href="{{ url('form/bank-investment/group') }}">CREATE
                                                            INVESTMENT
                                                            GROUP</a></li>
                                                    <li><a href="{{ url('form/bank-investment/group-class') }}">CREATE
                                                            INVESTMENT GROUP CLASS</a></li>
                                                    <li><a href="{{ url('form/bank-investment/item') }}">CREATE ITEM
                                                            OF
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
                                            <li><a href="{{ url('acc/headoftaxation/list') }}">CREATE HEAD OF
                                                    TAXATION</a>
                                            </li>
                                            <li><a href="{{ url('acc/typeoftaxation/list') }}">CREATE TYPE OF
                                                    TAXATION</a>
                                            </li>
                                            <li><a href="{{ url('/acc/taxnature/list') }}">CREATE NATURE OF
                                                    TAXATION</a></li>
                                            <li><a href="{{ url('acc/headoftaxsection/list') }}">CREATE HEAD OF
                                                    SECTION</a>
                                            </li>
                                            <li><a href="{{ url('/acc/taxsection/list') }}">CREATE SECTION OF
                                                    TAXATION</a>
                                            </li>
                                            <li><a href="{{ url('/acc/withholdingtaxrate/create') }}">CREATE TAX
                                                    RATE</a>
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
                                                    <li><a
                                                            href="{{ url('acc/pettycash/reimbursementadvice/create') }}">PETTY
                                                            CASH REIMBURSEMENT ADVICE</a></li>
                                                    <li><a href="{{ url('/acc/pettycash/approval') }}">APPROVAL OF
                                                            PETTY
                                                            CASH </a></li>
                                                    <li><a href="{{ url('acc/pettycash/register/create') }}">PETTY
                                                            CASH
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

                                                            <li><a
                                                                    href="{{ url('acc/proposedannualbudget/salaries/create') }}">Proposed
                                                                    Annual Budget Salaries Of Employees</a></li>
                                                            <li><a
                                                                    href="{{ url('acc/proposedannualbudget/vacant/create') }}">Proposed
                                                                    Annual Budget For New Hiring</a></li>

                                                            <li>
                                                                <a
                                                                    href="{{ url('acc/proposedannualbudget/other-emp/create') }}">Proposed
                                                                    Annual Budget For Other Employee
                                                                </a>
                                                            </li>
                                                            <li><a
                                                                    href="{{ url('acc/proposedannualbudget/create') }}">Annual
                                                                    Budget Capital & Other Expense</a></li>

                                                            <li>
                                                                <a
                                                                    href="{{ url('acc/proposedannualbudget/statement/create') }}">Proposed
                                                                    Annual Budget Statement Showing
                                                                </a>
                                                            </li>
                                                            <li><a
                                                                    href="{{ url('acc/proposedannualbudget/other-income/create') }}">Proposed
                                                                    Annual Budget For Other Income</a></li>
                                                            <li>
                                                                <a
                                                                    href="{{ url('acc/other-operating-income/report') }}">Proposed
                                                                    Annual Budget Other Operating Income Report
                                                                </a>
                                                            </li>

                                                            <li>
                                                                <a
                                                                    href="{{ url('acc/collectiondisbursements/report') }}">Collection
                                                                    Disbursements Report
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a
                                                                    href="{{ url('acc/collectiondisbursements/editheadwise/report') }}">Collection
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
                                                        </ul>
                                                    </li>
                                                    <li><a href="{{ url('acc/proposedannualbudget/draft/listing') }}">Draft
                                                            Annual
                                                            Budget</a></li>
                                                    <li><a href="{{ url('acc/approvedannualbudget/create') }}">Approved
                                                            Annual Budget</a></li>
                                                </ul>
                                            </li>
                                        </ul>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </li>

                    <li><a href="#"> <span class="menu-icon">🛒</span><span
                                style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                        <ul class="submenu">
                            <li><a href="#">PURCHASE MANAGEMENT <span
                                        style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                <ul class="submenu">
                                    {{-- <li><a href="#">CREATE MEASUREMENT OF UNIT</a></li> --}}
                                    <li><a href="#">LETTER OF INDENT <span
                                                style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                        <ul class="submenu">
                                            <li><a href="{{ url('letter/indent') }}">LETTER OF INDENT</a></li>

                                            <li><a href="{{ url('/letter/indent/approval/hod') }}">HOD APPROVAL OF
                                                    LETTER OF
                                                    INDENT</a></li>
                                            <li><a href="{{ url('/letter/indent/listing/remarks') }}">REMARKS FOR
                                                    LETTER OF
                                                    INDENT</a></li>
                                            <li><a href="{{ url('letter/indent/list') }}">ADMIN APPROVAL OF LETTER OF
                                                    INDENT</a></li>
                                            <li><a href="{{ url('/indent/close') }}">CLOSE OF LETTER OF INDENT</a>
                                            </li>

                                        </ul>
                                    </li>
                                    <li><a href="{{ url('requestforpurchase') }}">REQUEST FOR PURCHASE</a></li>
                                    <li><a href="{{ url('/requestforquotation') }}">REQUEST FOR QUOTATION</a></li>
                                    <li><a href="{{ url('vendor/quotation') }}">REQUEST FOR QUOTATION BY VENDOR</a>
                                    </li>
                                    <li><a href="{{ url('purchase/comparative/statement') }}">COMPARATIVE
                                            STATEMENT</a></li>
                                    <li><a href="{{ url('comparative/statement/approval') }}">COMPARATIVE STATEMENT
                                            APPROVAL</a></li>
                                    <li><a href="{{ url('/purchase_order') }}">PURCHASE ORDER</a></li>
                                    <li><a href="{{ url('createfinancialadvice') }}">CREATE FINANCIAL ADVICE</a></li>
                                    <li><a href="{{ url('/createmanualfinancialadvice') }}">CREATE MANUAL FINANCIAL
                                            ADVICE</a></li>
                                    <li><a href="{{ url('/manualfaapproval') }}"> MANUAL FINANCIAL ADVICE
                                            APPROVAL</a></li>

                                </ul>
                            </li>
                        </ul>
                    </li>

                    <li><a href="#"><span class="menu-icon">📦</span><span
                                style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                        <ul class="submenu">
                            <li><a href="#">INVENTORY MANAGEMENT <span
                                        style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                <ul class="submenu">
                                    <li><a href="#">INVENTORY MASTER DATA <span
                                                style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                        <ul class="submenu">
                                            <li><a href="{{ url('inventory/head') }}">CREATE HEAD OF INVENTORY</a>
                                            </li>
                                            <li><a href="{{ url('inventory/group') }}">CREATE GROUP OF INVENTORY</a>
                                            </li>
                                            <li><a href="{{ url('inventory/type') }}">CREATE INVENTORY TYPE</a></li>
                                        </ul>
                                    </li>
                                    <li><a href="{{ url('/letter/indent/store/list') }}">INDENT LISTING FOR STORE</a>
                                    </li>

                                    <li><a href="{{ url('goodsreceivednote') }}">CREATE GOODS RECEPT NOTE (GRN)</a>
                                    </li>
                                    <li><a href="{{ url('inventory/store/requisition') }}">STORE REQUISITION</a></li>
                                    <li><a href="{{ url('/acc/payable/itemrequisition/store/listing') }}"> ITEM
                                            REQUISITION</a></li>
                                    <li><a href="{{ url('inventory/item/issuance') }}">ITEM ISSUANCE</a></li>
                                </ul>
                            </li>

                        </ul>
                    </li>
                @else

@if ($has_budget_user)
<li><svg style="margin-left: 10px;
        margin-top: 30px;"
    width="20px" height="20px" fill="#ffffff" viewBox="0 0 32 32"
    xmlns="http://www.w3.org/2000/svg" stroke="#ffffff">
    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
    <g id="SVGRepo_iconCarrier">
        <g data-name="29. Cloud" id="_29._Cloud">
            <path
                d="M32,14a8,8,0,0,0-7.51-8A9,9,0,0,0,7.06,8H7A7,7,0,0,0,6,21.91V22a10,10,0,0,0,20,0c0-.09,0-.18,0-.26A8,8,0,0,0,32,14ZM16,30a8,8,0,1,1,7.94-8.95h0A7,7,0,0,1,24,22,8,8,0,0,1,16,30Zm9.73-10.27a10,10,0,0,0-19.51.19A5,5,0,0,1,7,10a4.39,4.39,0,0,1,.82.07,1.06,1.06,0,0,0,.82-.26A1.08,1.08,0,0,0,9,9,7,7,0,0,1,22.78,7.26,1,1,0,0,0,23.87,8H24a6,6,0,0,1,1.73,11.73Z">
            </path>
            <path
                d="M16,19h2a1,1,0,0,0,0-2H17a1,1,0,0,0-2,0v.18A3,3,0,0,0,16,23a1,1,0,0,1,0,2H14a1,1,0,0,0,0,2h1a1,1,0,0,0,2,0v-.18A3,3,0,0,0,16,21a1,1,0,0,1,0-2Z">
            </path>
        </g>
    </g>
</svg>
<ul class="submenu" style="
        margin-top: 25px;">
    <li><a href="#">ACCOUNTING & FINANCE <span
                style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
        <ul class="submenu">
            <li><a href="#">Banking & Investment <span
                        style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                <ul class="submenu">
            <li><a href="#">Budgeting <span
                        style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                <ul class="submenu">
                    <li><a href="#">Annual Budget <span
                                style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                        <ul class="submenu">
                            <li><a href="#">Proposed Annual Budget <span
                                        style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                <ul class="submenu">

                                    <li><a
                                            href="{{ url('acc/proposedannualbudget/salaries/create') }}">Proposed
                                            Annual Budget Salaries Of Employees</a></li>
                                    <li><a
                                            href="{{ url('acc/proposedannualbudget/vacant/create') }}">Proposed
                                            Annual Budget For New Hiring</a></li>

                                    <li>
                                        <a
                                            href="{{ url('acc/proposedannualbudget/other-emp/create') }}">Proposed
                                            Annual Budget For Other Employee
                                        </a>
                                    </li>
                                    <li><a
                                            href="{{ url('acc/proposedannualbudget/create') }}">Annual
                                            Budget Capital & Other Expense</a></li>

                                    <li>
                                        <a
                                            href="{{ url('acc/proposedannualbudget/statement/create') }}">Proposed
                                            Annual Budget Statement Showing
                                        </a>
                                    </li>
                                    <li><a
                                            href="{{ url('acc/proposedannualbudget/other-income/create') }}">Proposed
                                            Annual Budget For Other Income</a></li>
                                   

                                    <li>
                                        <a
                                            href="{{ url('acc/other-operating-income/report') }}">Proposed
                                            Annual Budget Other Operating Income Report
                                        </a>
                                    </li>

                                    <li>
                                        <a
                                            href="{{ url('acc/collectiondisbursements/report') }}">Collection
                                            Disbursements Report
                                        </a>
                                    </li>
                                    <li>
                                        <a
                                            href="{{ url('acc/collectiondisbursements/editheadwise/report') }}">Collection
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
                                </ul>
                            </li>
                            <li><a href="{{ url('acc/proposedannualbudget/draft/listing') }}">Draft
                                    Annual
                                    Budget</a></li>
                            <li><a href="{{ url('acc/approvedannualbudget/create') }}">Approved
                                    Annual Budget</a></li>
                        </ul>
                    </li>
                </ul>
            </li>
        </ul>
    </li>
</ul>
</li>
@else
    



                    <li><svg style="margin-left: 10px;
    margin-top: 15px;" width="20px" height="20px"
                            viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#f2eded">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <path fill-rule="evenodd" clip-rule="evenodd"
                                    d="M7.90695 4.25572C7.57591 2.9589 6.39994 2 5 2C3.34315 2 2 3.34315 2 5C2 6.39994 2.9589 7.57591 4.25572 7.90695C4.25194 7.93744 4.25 7.96849 4.25 8V16C4.25 16.0315 4.25195 16.0626 4.25572 16.093C2.9589 16.4241 2 17.6001 2 19C2 20.6569 3.34315 22 5 22C6.39994 22 7.57591 21.0411 7.90695 19.7443C7.93744 19.7481 7.96849 19.75 8 19.75H16C16.0315 19.75 16.0626 19.7481 16.093 19.7443C16.4241 21.0411 17.6001 22 19 22C20.6569 22 22 20.6569 22 19C22 17.6001 21.0411 16.4241 19.7443 16.093C19.7481 16.0626 19.75 16.0315 19.75 16V8C19.75 7.96849 19.7481 7.93744 19.7443 7.90695C21.0411 7.57591 22 6.39994 22 5C22 3.34315 20.6569 2 19 2C17.6001 2 16.4241 2.9589 16.093 4.25572C16.0626 4.25195 16.0315 4.25 16 4.25H8C7.96849 4.25 7.93744 4.25194 7.90695 4.25572ZM5.74428 7.90695C5.74806 7.93744 5.75 7.96849 5.75 8L5.75 16C5.75 16.0315 5.74805 16.0626 5.74428 16.093C6.80311 16.3633 7.63667 17.1969 7.90695 18.2557C7.93744 18.2519 7.96849 18.25 8 18.25H16C16.0315 18.25 16.0626 18.2519 16.093 18.2557C16.3633 17.1969 17.1969 16.3633 18.2557 16.093C18.2519 16.0626 18.25 16.0315 18.25 16V8C18.25 7.96849 18.2519 7.93744 18.2557 7.90695C17.1969 7.63667 16.3633 6.80311 16.093 5.74428C16.0626 5.74805 16.0315 5.75 16 5.75H8C7.96849 5.75 7.93744 5.74806 7.90695 5.74429C7.63666 6.80311 6.80311 7.63667 5.74428 7.90695Z"
                                    fill="#ffffff"></path>
                            </g>
                        </svg>

                        <ul class="submenu" style="
                                margin-top: 7px;">
                            <li><a href="#">STRUCTURES <span
                                        style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                <ul class="submenu">
                                    <li><a href="#">Organization Structures <span
                                                style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                        <ul class="submenu">
                                            <li><a href="{{ url('companies/list') }}">Create Company Code</a>
                                            </li>
                                            <li><a href="{{ url('acc/company/nature/list') }}">Create Company
                                                    Nature</a></li>
                                            <li><a href="{{ url('company/type/list') }}">Create Company
                                                    Type</a></li>
                                            <li><a href="{{ url('acc/currency/list') }}">Create Currency</a>
                                            </li>
                                            <li><a href="{{ url('acc/country/list') }}">Create Country</a>
                                            </li>
                                            <li><a href="{{ url('acc/province/list') }}">Create Province or
                                                    Estate</a></li>
                                            <li><a href="{{ url('acc/city/list') }}">Create City</a></li>
                                            <li><a href="{{ url('list/ounit') }}">Create Operating Unit</a>
                                            </li>
                                            <li><a href="{{ url('list/faculty') }}">Create Faculties &
                                                    Business Area</a></li>
                                            <li><a href="{{ url('list/institutes') }}">Create Institute</a>
                                            </li>
                                            <li><a href="{{ url('company/list') }}">Create Company
                                                    Profile</a></li>
                                            <li><a href="{{ url('acc/assignnorangegroupdeptacodec/list') }}">Assign
                                                    Coding /
                                                    Number Range for Department Group</a></li>
                                            <li><a href="{{ url('dept/group/list') }}">Create Department
                                                    Group</a></li>
                                            <li><a href="{{ url('acc/assignnorangedeptacodec/list') }}">Assign
                                                    Coding /
                                                    Number Range for Department</a></li>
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
                                    <li><a href="#">Reporting Structures <span
                                                style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                        <ul class="submenu">
                                            <li><a href="{{ url('acc/reportheadtitle/list') }}">Create Head
                                                    of Report
                                                    Title</a></li>
                                            <li><a href="{{ url('acc/reportclass/list') }}">Create Report
                                                    Class</a></li>
                                            <li><a href="{{ url('acc/particularsforreportclass/list') }}">Create
                                                    Particulars
                                                    for Report Class</a></li>
                                            <li><a href="{{ url('acc/assignparticularstoreportclass/list') }}">Assign
                                                    Particulars to Report Class</a></li>
                                        </ul>
                                    </li>
                                    <li><a href="#">Accounting Structures <span
                                                style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                        <ul class="submenu">
                                            <li><a href="{{ url('acc/head/chart/list') }}">Create Head of
                                                    Chart of Account
                                                    ID</a></li>
                                            <li><a href="{{ url('acc/chart/list') }}">Create Chart of Account
                                                    ID</a></li>
                                            <li><a href="{{ url('acc/assigntohead/list') }}">Assign Chart of
                                                    Account ID to
                                                    Head of Chart of Account ID</a></li>
                                            <li><a href="{{ url('acc/assigntocompany/list') }}">Assign Chart
                                                    of Account ID to
                                                    Company</a></li>
                                            {{-- <li><a href="{{ url('acc/headofaccount/list') }}">Create Head of Account</a>
                    </li> --}}
                                            {{-- <li><a href="">Assign Head of Account to Report Head & Report Class</a></li> --}}
                                            <li><a href="{{ url('acc/headofacctype/list') }}">Create Account
                                                    Type</a></li>
                                            {{-- <li><a href="">Assign Account Type to Head of Account & Head of Report & Report Class</a></li> --}}
                                            {{-- <li><a href="{{ url('acc/groupaccounts/list') }}">Create Group Accounts</a>
            </li> --}}
                                            <li><a href="{{ url('acc/assigngroupacctoacctype/list') }}">Assign
                                                    Group Accounts
                                                    to Account Type</a></li>
                                            <li><a href="{{ url('acc/glaccnature/list') }}">Create Nature of
                                                    GL Accounts</a>
                                            </li>
                                            <li><a href="{{ url('acc/subglaccautocodecreation/list') }}">Create
                                                    GL Accounts
                                                    Coding Range for Auto GL Code Creation</a></li>
                                            {{-- <li><a href="{{ url('acc/glaccounts/list') }}">Create GL Accounts</a></li> --}}
                                            <li><a href="{{ url('acc/assignglacctorchartacc/list') }}">Assign
                                                    GL Accounts to
                                                    Report & Chart of Account Structures</a></li>
                                        </ul>
                                    </li>
                                    <li><a href="#">Account Payable Structures <span
                                                style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                        <ul class="submenu">
                                            <li><a href="#">Account Payable Structures <span
                                                        style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                                <ul class="submenu">
                                                    <li><a
                                                            href="{{ url('acc/payable/assigncoderangetoheadofitems/list') }}">ASSIGN
                                                            CODE RANGE TO HEAD OF ITEMS TYPE</a></li>
                                                    <li><a
                                                            href="{{ url('acc/payable/assigncoderangetogroupofitems/list') }}">ASSIGN
                                                            CODE RANGE TO GROUP OF ITEMS</a></li>
                                                    <li><a
                                                            href="{{ url('acc/payable/assigncoderangetofixedassetsitems/list') }}">ASSIGN
                                                            CODE RANGE TO FIXED ASSETS ITEMS</a></li>
                                                    <li><a
                                                            href="{{ url('acc/payable/assigncoderangetooperatingitems/list') }}">ASSIGN
                                                            CODE RANGE TO OPERATING ITEMS</a></li>
                                                </ul>
                                            </li>
                                            <li><a href="#">Vendor Structure <span
                                                        style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                                <ul class="submenu">
                                                    <li><a
                                                            href="{{ url('acc/vendor/assigncoderangetovendors/list') }}">ASSIGN
                                                            CODE RANGE TO VENDORS</a></li>
                                                </ul>
                                            </li>
                                        </ul>
                                    </li>

                                    <li><a href="#">Utility Management Structure <span
                                                style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                        <ul class="submenu">
                                            <li><a href="{{ url('form/utility/head/code') }}">CREATE HEAD OF
                                                    UTILITY</a></li>
                                            <li><a href="{{ url('form/utility/group') }}">CREATE UTILITY
                                                    GROUP</a></li>
                                            <li><a href="{{ url('form/utility/type') }}">CREATE UTILITY
                                                    TYPE</a></li>
                                            <li><a href="{{ url('form/assign-item/vendor-account') }}">ASSIGN
                                                    ITEM & VENDOR
                                                    ACCOUNT TO UTILITY TYPE</a></li>
                                            <li><a href="{{ url('form/consumer/number') }}">CREATE CONSUMER
                                                    NUMBER</a></li>
                                            <li><a href="{{ url('form/assign-consumer/cost-center') }}">CREATE
                                                    ASSIGN
                                                    CONSUMBER NUMBER TO COST CENTER</a></li>
                                        </ul>
                                    </li>

                                </ul>
                            </li>
                        </ul>
                    </li>
                    <li><svg style="margin-left: 10px;
                                margin-top: 30px;"
                            width="20px" height="20px" fill="#ffffff" viewBox="0 0 32 32"
                            xmlns="http://www.w3.org/2000/svg" stroke="#ffffff">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <g data-name="29. Cloud" id="_29._Cloud">
                                    <path
                                        d="M32,14a8,8,0,0,0-7.51-8A9,9,0,0,0,7.06,8H7A7,7,0,0,0,6,21.91V22a10,10,0,0,0,20,0c0-.09,0-.18,0-.26A8,8,0,0,0,32,14ZM16,30a8,8,0,1,1,7.94-8.95h0A7,7,0,0,1,24,22,8,8,0,0,1,16,30Zm9.73-10.27a10,10,0,0,0-19.51.19A5,5,0,0,1,7,10a4.39,4.39,0,0,1,.82.07,1.06,1.06,0,0,0,.82-.26A1.08,1.08,0,0,0,9,9,7,7,0,0,1,22.78,7.26,1,1,0,0,0,23.87,8H24a6,6,0,0,1,1.73,11.73Z">
                                    </path>
                                    <path
                                        d="M16,19h2a1,1,0,0,0,0-2H17a1,1,0,0,0-2,0v.18A3,3,0,0,0,16,23a1,1,0,0,1,0,2H14a1,1,0,0,0,0,2h1a1,1,0,0,0,2,0v-.18A3,3,0,0,0,16,21a1,1,0,0,1,0-2Z">
                                    </path>
                                </g>
                            </g>
                        </svg>
                        <ul class="submenu" style="
                                margin-top: 25px;">
                            <li><a href="#">ACCOUNTING & FINANCE <span
                                        style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                <ul class="submenu">
                                    <li><a href="#">General Ledger Accounting <span
                                                style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                        <ul class="submenu">
                                            <li><a href="#">Maintain GL Master Data <span
                                                        style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                                <ul class="submenu">
                                                    <li><a href="#">Chart of Account <span
                                                                style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                                        <ul class="submenu">
                                                            <li><a href="{{ url('acc/headofaccount/list') }}">Create
                                                                    Head of
                                                                    Account</a></li>
                                                            <li><a href="{{ url('acc/groupaccounts/list') }}">Create
                                                                    Group of
                                                                    Account</a></li>
                                                            <li><a href="{{ url('acc/glaccounts/list') }}">Create
                                                                    GL
                                                                    Account</a></li>
                                                            <li><a href="{{ url('acc/subglaccounts/list') }}">Create
                                                                    Sub GL
                                                                    Account</a></li>
                                                        </ul>
                                                    </li>
                                                </ul>
                                            </li>
                                            <li><a href="#">Journal General <span
                                                        style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                                <ul class="submenu">
                                                    <li><a href="{{ url('/acc/manual/jv-bpv/create') }}">Manual
                                                            Transaction</a></li>
                                                    <li><a href="{{ url('acc/pettycash/journalvoucher/create') }}">Create
                                                            Journal Voucher</a></li>
                                                    <li><a href="{{ url('/acc/journalvoucher/approval') }}">Approval
                                                            of
                                                            JV</a></li>

                                                    <li><a href="{{ url('PayrollJV') }}">Payroll Journal
                                                            Voucher</a></li>
                                                    <li><a href="{{ url('/document/recieved') }}">Pending
                                                            Requests</a></li>
                                                    <li><a href="{{ url('/paymentreport') }}">Payment
                                                            Report</a></li>

                                                </ul>
                                            </li>
                                            <li><a href="#">MIS Reporting <span
                                                        style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                                <ul class="submenu">
                                                    <li><a href="#">General Ledger Reports <span
                                                                style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                                        <ul class="submenu">
                                                            <li><a href="{{ url('acc/reports/gl-reports') }}">General
                                                                    Ledger</a></li>
                                                            <li><a
                                                                    href="{{ url('acc/reports/financial/statements') }}">Trial
                                                                    Balance</a></li>
                                                        </ul>
                                                    </li>
                                                    <li><a href="#">Financial Reporting <span
                                                                style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                                        <ul class="submenu">
                                                            <li><a href="#">Financial Statement <span
                                                                        style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                                                <ul class="submenu">
                                                                    <li><a
                                                                            href="{{ url('acc/financial-reporting/income-statement/summarized-notes/report') }}">Income
                                                                            Statement</a></li>
                                                                    <li><a
                                                                            href="{{ url('acc/financial-reporting/balance-sheet/summarized-notes/report') }}">Balance
                                                                            Sheet</a></li>
                                                                    <li><a
                                                                            href="{{ url('acc/financial-reporting/income-statement/annexures-notes/report') }}">Income
                                                                            Statement Notes / Annexures</a></li>
                                                                    <li><a
                                                                            href="{{ url('acc/financial-reporting/balance-sheet/annexures-notes/report') }}">Balance
                                                                            Sheet Notes / Annexures</a></li>
                                                                </ul>
                                                            </li>
                                                        </ul>
                                                    </li>
                                                </ul>
                                            </li>
                                        </ul>
                                    </li>

                                    <li><a href="#">Account Payable <span
                                                style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                        <ul class="submenu">
                                            <li><a href="#">REFUND MASTER <span
                                                        style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                                <ul class="submenu">
                                                    <li><a href="{{ url('refund_types') }}">CREATE REFUND
                                                            TYPE</a></li>
                                                    <li><a href="{{ url('refund_types_assign_subgl') }}">ASSIGN
                                                            SUBGL TO REFUND TYPE</a></li>
                                                    <li><a href="{{ url('student_refund_voucher') }}">STUDENT
                                                            REFUND JV</a></li>
                                                    <li><a href="{{ url('student_bank_voucher') }}">STUDENT
                                                            REFUND BPV</a></li>





                                                </ul>
                                            </li>
                                            <li><a href="#">Item Master <span
                                                        style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                                <ul class="submenu">
                                                    <li><a href="{{ url('acc/payable/headofitems/list') }}">CREATE
                                                            HEAD OF
                                                            ITEMS</a></li>
                                                    <li><a href="{{ url('acc/payable/headofitemstype/list') }}">CREATE
                                                            HEAD
                                                            OF ITEM TYPE</a></li>
                                                    <li><a href="{{ url('acc/payable/groupofitems/list') }}">CREATE
                                                            GROUP OF
                                                            ITEMS</a></li>
                                                    <li><a href="{{ url('acc/payable/items/list') }}">CREATE
                                                            ITEMS</a></li>
                                                    <li><a href="{{ url('acc/payable/itemrequisition/listing') }}">
                                                            REQUESTS TO CREATE ITEMS</a></li>
                                                    <li><a
                                                            href="{{ url('/acc/payable/itemsmappingforforms/list') }}">
                                                            ITEMS MAPPING FOR FORMS</a></li>


                                                </ul>
                                            </li>
                                            <li><a href="#">Vendor Master <span
                                                        style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                                <ul class="submenu">
                                                    <li><a href="{{ url('acc/vendor/createheadofvendor/list') }}">CREATE
                                                            HEAD
                                                            OF VENDOR</a></li>
                                                    <li><a href="{{ url('acc/vendor/creategroupofvendor/list') }}">CREATE
                                                            GROUP OF VENDOR</a></li>
                                                    <li><a href="{{ url('acc/vendor/createvendortype/list') }}">CREATE
                                                            VENDOR
                                                            TYPE</a></li>
                                                    <li><a
                                                            href="{{ url('acc/vendor/createbusinessclassofvendor/list') }}">CREATE
                                                            BUSINESS CLASS OF VENDOR</a></li>
                                                    {{-- <li><a href="#">REQUEST TO CREATE VENDORS</a></li> --}}
                                                    <li><a
                                                            href="{{ url('acc/vendor/createvendorsandprofile/list') }}">CREATE
                                                            VENDORS & PROFILE</a></li>
                                                    <li><a
                                                            href="{{ url('acc/vendor/activetaxpayerfbrincometax/create') }}">ACTIVE
                                                            TAXPAYER LIST OF FBR INCOME TAX</a></li>
                                                    <li><a href="{{ url('/upload/fbr/status') }}">FBR Active
                                                            LIST Upload</a>
                                                    </li>
                                                </ul>
                                            </li>
                                            <li><a href="{{ url('/createvendorinvoice') }}">Create
                                                    Invoice</a></li>
                                            <li><a href="{{ url('/vendorinvocie/approval') }}">Approval of
                                                    Invoice</a></li>

                                            <li><a href="#">Create Payment</a></li>
                                            <li><a href="#">Account Payable Reports <span
                                                        style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                                <ul class="submenu">
                                                    <li><a
                                                            href="{{ url('acc/vendor/vendor-account-statement/report') }}">Vendor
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
                                                    <li><a href="{{ url('/acc/bankpayment/approval') }}">Approval
                                                            of BPV</a>
                                                    </li>
                                                    <li><a href="#">Bank Master <span
                                                                style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                                        <ul class="submenu">
                                                            <li><a href="{{ url('/form/bank/code') }}">CREATE
                                                                    BANK CODE</a>
                                                            </li>
                                                            <li><a href="{{ url('/form/bank-head-office') }}">CREATE
                                                                    BANK
                                                                    HEAD
                                                                    OFFICE</a></li>
                                                            <li><a href="{{ url('/form/bank-branch') }}">CREATE
                                                                    BANK
                                                                    BRANCH</a></li>
                                                            <li><a href="{{ url('/form/bank-account-status') }}">CREATE
                                                                    BANK
                                                                    ACCOUNT
                                                                    STATUS</a></li>
                                                            <li><a href="{{ url('/form/bank-nature') }}">CREATE
                                                                    BANK ACCOUNT
                                                                    NATURE</a></li>
                                                            <li><a href="{{ url('/form/bank-profile') }}">MAINTAIN
                                                                    BANK
                                                                    PROFILE</a>
                                                            </li>
                                                            <li><a href="{{ url('/form/bank-accounts') }}">MAINTAIN
                                                                    BANK
                                                                    ACCOUNTS</a>
                                                            </li>
                                                            <li><a href="{{ url('/form/bank-instrument/types') }}">CREATE
                                                                    BANK
                                                                    INSTRUMENT TYPE</a></li>
                                                            <li><a href="{{ url('/form/bank-instrument/lot') }}">MAINTAIN
                                                                    BANK
                                                                    INSTRUMENT LOTS</a></li>

                                                            <li><a
                                                                    href="{{ url('/form/bank-instrument/cancellation') }}">CREATE
                                                                    BANK
                                                                    INSTRUMENT CANCELLATION TYPE</a></li>
                                                            <li><a href="{{ url('/form/bank-instrument') }}">CREATE
                                                                    BANK
                                                                    INSTRUMENT</a></li>
                                                            <li><a
                                                                    href="{{ url('/acc/bank/bank-statement/report') }}">CREATE
                                                                    Bank
                                                                    Account Statement</a></li>
                                                            <li><a
                                                                    href="{{ url('/acc/bank/bank-reconciliation/manual/report') }}">BANK
                                                                    RECONCILIATION PROCESS FOR MANUAL
                                                                    RECONCILIATION</a></li>
                                                            <li><a
                                                                    href="{{ url('/acc/bank/bank-reconciliation/auto/report') }}">BANK
                                                                    RECONCILIATION PROCESS FOR AUTOMETIC
                                                                    RECONCILIATION</a></li>
                                                        </ul>
                                                    </li>
                                                    <li><a href="{{ url('/acc/assign/subglforvoucher') }}">Assign
                                                            Sub Gl for
                                                            Bank Payment</a></li>
                                                    <li><a href="{{ url('/acc/bankpayment/voucher') }}">Bank
                                                            Payment
                                                            Voucher</a></li>


                                                    <li><a href="{{ url('/acc/bankpayment/uploadexcelform') }}">Upload
                                                            Payment Date Excel</a></li>

                                                    <li><a href="{{ url('/advance/apporval') }}">APPROVAL OF
                                                            ADVANCE
                                                            PAYMENT</a></li>
                                                </ul>
                                            </li>
                                            <li><a href="#">Investment <span
                                                        style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                                <ul class="submenu">
                                                    <li><a href="{{ url('form/bank-investment') }}">CREATE
                                                            INVESTMENT
                                                            CODE</a></li>
                                                    <li><a href="{{ url('form/bank-investment/type') }}">CREATE
                                                            INVESTMENT
                                                            TYPE</a></li>

                                                    <li><a href="{{ url('form/bank-investment/group') }}">CREATE
                                                            INVESTMENT
                                                            GROUP</a></li>
                                                    <li><a href="{{ url('form/bank-investment/group-class') }}">CREATE
                                                            INVESTMENT GROUP CLASS</a></li>
                                                    <li><a href="{{ url('form/bank-investment/item') }}">CREATE
                                                            ITEM OF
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
                                            <li><a href="{{ url('acc/headoftaxation/list') }}">CREATE HEAD OF
                                                    TAXATION</a>
                                            </li>
                                            <li><a href="{{ url('acc/typeoftaxation/list') }}">CREATE TYPE OF
                                                    TAXATION</a>
                                            </li>
                                            <li><a href="{{ url('/acc/taxnature/list') }}">CREATE NATURE OF
                                                    TAXATION</a></li>
                                            <li><a href="{{ url('acc/headoftaxsection/list') }}">CREATE HEAD
                                                    OF SECTION</a>
                                            </li>
                                            <li><a href="{{ url('/acc/taxsection/list') }}">CREATE SECTION OF
                                                    TAXATION</a>
                                            </li>
                                            <li><a href="{{ url('/acc/withholdingtaxrate/create') }}">CREATE
                                                    TAX RATE</a>
                                            </li>
                                            <li><a
                                                    href="{{ url('/acc/assignwithholdingtaxratetosubglacc/create') }}">ASSIGN
                                                    SUB GL TO WTR</a></li>
                                        </ul>

                                    </li>

                                    <li><a href="#">Fund Management <span
                                                style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                        <ul class="submenu">
                                            <li><a href="#">Petty Cash <span
                                                        style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                                <ul class="submenu">
                                                    <li><a href="{{ url('acc/pettycash/voucher/create') }}">PETTY
                                                            CASH
                                                            VOUCHER</a></li>
                                                    <li><a
                                                            href="{{ url('acc/pettycash/reimbursementadvice/create') }}">PETTY
                                                            CASH REIMBURSEMENT ADVICE</a></li>
                                                    <li><a href="{{ url('/acc/pettycash/approval') }}">APPROVAL
                                                            OF PETTY
                                                            CASH </a></li>
                                                    <li><a href="{{ url('acc/pettycash/register/create') }}">PETTY
                                                            CASH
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

                                                            <li><a
                                                                    href="{{ url('acc/proposedannualbudget/salaries/create') }}">Proposed
                                                                    Annual Budget Salaries Of Employees</a></li>
                                                            <li><a
                                                                    href="{{ url('acc/proposedannualbudget/vacant/create') }}">Proposed
                                                                    Annual Budget For New Hiring</a></li>

                                                            <li>
                                                                <a
                                                                    href="{{ url('acc/proposedannualbudget/other-emp/create') }}">Proposed
                                                                    Annual Budget For Other Employee
                                                                </a>
                                                            </li>
                                                            <li><a
                                                                    href="{{ url('acc/proposedannualbudget/create') }}">Annual
                                                                    Budget Capital & Other Expense</a></li>

                                                            <li>
                                                                <a
                                                                    href="{{ url('acc/proposedannualbudget/statement/create') }}">Proposed
                                                                    Annual Budget Statement Showing
                                                                </a>
                                                            </li>
                                                            <li><a
                                                                    href="{{ url('acc/proposedannualbudget/other-income/create') }}">Proposed
                                                                    Annual Budget For Other Income</a></li>
                                                           

                                                            <li>
                                                                <a
                                                                    href="{{ url('acc/other-operating-income/report') }}">Proposed
                                                                    Annual Budget Other Operating Income Report
                                                                </a>
                                                            </li>

                                                            <li>
                                                                <a
                                                                    href="{{ url('acc/collectiondisbursements/report') }}">Collection
                                                                    Disbursements Report
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a
                                                                    href="{{ url('acc/collectiondisbursements/editheadwise/report') }}">Collection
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
                                                        </ul>
                                                    </li>
                                                    <li><a href="{{ url('acc/proposedannualbudget/draft/listing') }}">Draft
                                                            Annual
                                                            Budget</a></li>
                                                    <li><a href="{{ url('acc/approvedannualbudget/create') }}">Approved
                                                            Annual Budget</a></li>
                                                </ul>
                                            </li>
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
                    <li><svg fill="#ffffff" style="margin-left: 10px;
                        margin-top: 25px;"
                    width="20px" height="20px" version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 209.163 209.163" xml:space="preserve" stroke="#ffffff"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M155.214,60.485c-0.62,2.206-2.627,3.649-4.811,3.649c-0.447,0-0.902-0.061-1.355-0.188l-40.029-11.241 c-2.659-0.747-4.209-3.507-3.462-6.166c0.747-2.658,3.506-4.209,6.166-3.462l40.03,11.241 C154.41,55.066,155.961,57.826,155.214,60.485z M84.142,182.268c-7.415,0-13.448,6.033-13.448,13.448 c0,7.415,6.033,13.447,13.448,13.447c7.415,0,13.447-6.032,13.447-13.447C97.589,188.301,91.557,182.268,84.142,182.268z M165.761,182.268c-7.415,0-13.448,6.033-13.448,13.448c0,7.415,6.033,13.447,13.448,13.447c7.415,0,13.448-6.032,13.448-13.447 C179.208,188.301,173.176,182.268,165.761,182.268z M197.442,72.788l-12.996,71.041c-0.435,2.375-2.504,4.1-4.918,4.1H72.198 l2.76,13.012c0.686,3.233,3.583,5.58,6.888,5.58h90.751c2.761,0,5,2.239,5,5s-2.239,5-5,5H81.845c-7.999,0-15.01-5.68-16.67-13.505 l-4.024-18.97L34.382,35.294H16.639c-2.761,0-5-2.239-5-5c0-2.761,2.239-5,5-5H38.3c2.301,0,4.305,1.57,4.855,3.805l9.265,37.639 l29.969,0.032l13.687-48.737c0.001-0.002,0-0.003,0.001-0.005l4.038-14.376c0.747-2.658,3.507-4.21,6.166-3.462l72.448,20.344 c2.659,0.747,4.209,3.507,3.462,6.165c-0.62,2.207-2.627,3.649-4.811,3.65c-0.447,0-0.902-0.06-1.354-0.188l-1.106-0.311 l-1.294,4.608l1.106,0.31c2.658,0.747,4.208,3.507,3.462,6.166l-7.282,25.93l21.62,0.023c1.482,0.001,2.888,0.661,3.837,1.8 C197.315,69.828,197.709,71.329,197.442,72.788z M108.389,11.168l-1.294,4.608l56.9,15.979l1.294-4.608L108.389,11.168z M95.31,66.783l63.083,0.068l3.061-10.899c0.358-1.277,0.195-2.644-0.454-3.8c-0.649-1.157-1.731-2.007-3.008-2.366L109.13,36.065 c-1.276-0.359-2.643-0.196-3.8,0.454c-1.156,0.649-2.007,1.731-2.366,3.008L95.31,66.783z"></path> </g></svg>
                        <ul class="submenu" style="
                                margin-top: 20px;">
                            <li><a href="#">PURCHASE MANAGEMENT <span
                                        style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                <ul class="submenu">
                                    {{-- <li><a href="#">CREATE MEASUREMENT OF UNIT</a></li> --}}
                                    <li><a href="#">LETTER OF INDENT <span
                                                style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                        <ul class="submenu">
                                            <li><a href="{{ url('letter/indent') }}">LETTER OF INDENT</a>
                                            </li>

                                            <li><a href="{{ url('/letter/indent/approval/hod') }}">HOD
                                                    APPROVAL OF LETTER OF
                                                    INDENT</a></li>
                                            <li><a href="{{ url('/letter/indent/listing/remarks') }}">REMARKS
                                                    FOR LETTER OF
                                                    INDENT</a></li>
                                            <li><a href="{{ url('letter/indent/list') }}">ADMIN APPROVAL OF
                                                    LETTER OF
                                                    INDENT</a></li>
                                            <li><a href="{{ url('/indent/close') }}">CLOSE OF LETTER OF
                                                    INDENT</a></li>

                                        </ul>
                                    </li>
                                    <li><a href="{{ url('requestforpurchase') }}">REQUEST FOR PURCHASE</a>
                                    </li>
                                    <li><a href="{{ url('/requestforquotation') }}">REQUEST FOR QUOTATION</a>
                                    </li>
                                    <li><a href="{{ url('vendor/quotation') }}">REQUEST FOR QUOTATION BY
                                            VENDOR</a></li>
                                    <li><a href="{{ url('purchase/comparative/statement') }}">COMPARATIVE
                                            STATEMENT</a></li>
                                    <li><a href="{{ url('comparative/statement/approval') }}">COMPARATIVE
                                            STATEMENT
                                            APPROVAL</a></li>
                                    <li><a href="{{ url('/purchase_order') }}">PURCHASE ORDER</a></li>
                                    <li><a href="{{ url('createfinancialadvice') }}">CREATE FINANCIAL
                                            ADVICE</a></li>
                                    <li><a href="{{ url('/createmanualfinancialadvice') }}">CREATE MANUAL
                                            FINANCIAL ADVICE</a></li>
                                    <li><a href="{{ url('/manualfaapproval') }}"> MANUAL FINANCIAL ADVICE
                                            APPROVAL</a></li>

                                </ul>
                            </li>
                        </ul>
                    </li>

                    <li>
                        <svg style="margin-left: 10px;
                        margin-top: 25px;" width="22px" height="22px" viewBox="0 -0.5 25 25" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#fffafa"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M4.76942 9.13841C4.67576 9.5419 4.92693 9.94492 5.33041 10.0386C5.7339 10.1322 6.13692 9.88107 6.23058 9.47759L4.76942 9.13841ZM6.5 5V4.25C6.15112 4.25 5.84831 4.49057 5.76942 4.83041L6.5 5ZM12.5 5.75C12.9142 5.75 13.25 5.41421 13.25 5C13.25 4.58579 12.9142 4.25 12.5 4.25V5.75ZM6.25 9.308C6.25 8.89379 5.91421 8.558 5.5 8.558C5.08579 8.558 4.75 8.89379 4.75 9.308H6.25ZM5.5 19H4.75C4.75 19.4142 5.08579 19.75 5.5 19.75V19ZM19.5 19V19.75C19.9142 19.75 20.25 19.4142 20.25 19H19.5ZM20.25 9.308C20.25 8.89379 19.9142 8.558 19.5 8.558C19.0858 8.558 18.75 8.89379 18.75 9.308H20.25ZM5.5 8.558C5.08579 8.558 4.75 8.89379 4.75 9.308C4.75 9.72221 5.08579 10.058 5.5 10.058V8.558ZM12.5 10.058C12.9142 10.058 13.25 9.72221 13.25 9.308C13.25 8.89379 12.9142 8.558 12.5 8.558V10.058ZM12.5 4.25C12.0858 4.25 11.75 4.58579 11.75 5C11.75 5.41421 12.0858 5.75 12.5 5.75V4.25ZM18.5 5L19.2306 4.83041C19.1517 4.49057 18.8489 4.25 18.5 4.25V5ZM18.7694 9.47759C18.8631 9.88107 19.2661 10.1322 19.6696 10.0386C20.0731 9.94492 20.3242 9.5419 20.2306 9.13841L18.7694 9.47759ZM13.25 5C13.25 4.58579 12.9142 4.25 12.5 4.25C12.0858 4.25 11.75 4.58579 11.75 5H13.25ZM11.75 9.308C11.75 9.72221 12.0858 10.058 12.5 10.058C12.9142 10.058 13.25 9.72221 13.25 9.308H11.75ZM12.5 8.558C12.0858 8.558 11.75 8.89379 11.75 9.308C11.75 9.72221 12.0858 10.058 12.5 10.058V8.558ZM19.5 10.058C19.9142 10.058 20.25 9.72221 20.25 9.308C20.25 8.89379 19.9142 8.558 19.5 8.558V10.058ZM13.25 9.308C13.25 8.89379 12.9142 8.558 12.5 8.558C12.0858 8.558 11.75 8.89379 11.75 9.308H13.25ZM11.75 12C11.75 12.4142 12.0858 12.75 12.5 12.75C12.9142 12.75 13.25 12.4142 13.25 12H11.75ZM6.23058 9.47759L7.23058 5.16959L5.76942 4.83041L4.76942 9.13841L6.23058 9.47759ZM6.5 5.75H12.5V4.25H6.5V5.75ZM4.75 9.308V19H6.25V9.308H4.75ZM5.5 19.75H19.5V18.25H5.5V19.75ZM20.25 19V9.308H18.75V19H20.25ZM5.5 10.058H12.5V8.558H5.5V10.058ZM12.5 5.75H18.5V4.25H12.5V5.75ZM17.7694 5.16959L18.7694 9.47759L20.2306 9.13841L19.2306 4.83041L17.7694 5.16959ZM11.75 5V9.308H13.25V5H11.75ZM12.5 10.058H19.5V8.558H12.5V10.058ZM11.75 9.308V12H13.25V9.308H11.75Z" fill="#ffffff"></path> </g></svg>
                        <ul class="submenu" style="
                                margin-top: 20px;">
                            <li><a href="#">INVENTORY MANAGEMENT <span
                                        style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                <ul class="submenu">
                                    <li><a href="#">INVENTORY MASTER DATA <span
                                                style="font-size: 14px;font-weight: 500;">&rsaquo;</span></a>
                                        <ul class="submenu">
                                            <li><a href="{{ url('inventory/head') }}">CREATE HEAD OF
                                                    INVENTORY</a></li>
                                            <li><a href="{{ url('inventory/group') }}">CREATE GROUP OF
                                                    INVENTORY</a></li>
                                            <li><a href="{{ url('inventory/type') }}">CREATE INVENTORY
                                                    TYPE</a></li>
                                        </ul>
                                    </li>
                                    <li><a href="{{ url('/letter/indent/store/list') }}">INDENT LISTING FOR
                                            STORE</a></li>

                                    <li><a href="{{ url('goodsreceivednote') }}">CREATE GOODS RECEPT NOTE
                                            (GRN)</a></li>
                                    <li><a href="{{ url('inventory/store/requisition') }}">STORE
                                            REQUISITION</a></li>
                                    <li><a href="{{ url('/acc/payable/itemrequisition/store/listing') }}">
                                            ITEM
                                            REQUISITION</a></li>
                                    <li><a href="{{ url('inventory/item/issuance') }}">ITEM ISSUANCE</a></li>
                                </ul>
                            </li>
                @endif
                @endif

                {{-- Foreach menu item ends --}}

            </ul>
            </ul>
            </li>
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
