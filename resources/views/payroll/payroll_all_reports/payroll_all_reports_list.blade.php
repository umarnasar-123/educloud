@extends('layout.main')
@section('title', 'Payroll All Reports List')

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

    /* Reports Dashboard */
    .reports-dashboard {
        background: white;
        border-radius: 16px;
        box-shadow: var(--shadow-lg);
        overflow: hidden;
        margin-bottom: 30px;
        transition: var(--transition);
    }

    .reports-dashboard:hover {
        box-shadow: var(--shadow-xl);
    }

    .dashboard-header {
        background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        color: white;
        padding: 20px 25px;
        position: relative;
    }

    .dashboard-title {
        display: flex;
        align-items: center;
        gap: 12px;
        margin: 0;
    }

    .dashboard-title i {
        font-size: 24px;
    }

    .dashboard-title h3 {
        margin: 0;
        font-size: 1.4rem;
        font-weight: 600;
    }

    .reports-container {
        padding: 30px;
    }

    .reports-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 20px;
    }

    .report-card {
        background: white;
        border-radius: 12px;
        padding: 25px;
        text-decoration: none;
        color: var(--dark);
        box-shadow: var(--shadow-sm);
        border: 2px solid transparent;
        transition: var(--transition);
        position: relative;
        overflow: hidden;
    }

    .report-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-xl);
        border-color: var(--primary);
        color: var(--dark);
    }

    .report-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--primary) 0%, var(--accent) 100%);
        transform: scaleX(0);
        transform-origin: left;
        transition: var(--transition);
    }

    .report-card:hover::before {
        transform: scaleX(1);
    }

    .report-icon {
        width: 50px;
        height: 50px;
        background: rgba(67, 97, 238, 0.1);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 15px;
        transition: var(--transition);
    }

    .report-card:hover .report-icon {
        background: var(--primary);
        transform: rotate(5deg) scale(1.1);
    }

    .report-icon i {
        font-size: 24px;
        color: var(--primary);
        transition: var(--transition);
    }

    .report-card:hover .report-icon i {
        color: white;
    }

    .report-title {
        font-size: 1.1rem;
        font-weight: 600;
        margin: 0 0 8px 0;
        line-height: 1.4;
    }

    .report-description {
        font-size: 0.85rem;
        color: var(--gray);
        margin: 0;
        line-height: 1.5;
    }

    .report-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        background: var(--primary);
        color: white;
        padding: 4px 8px;
        border-radius: 6px;
        font-size: 0.7rem;
        font-weight: 600;
        text-transform: uppercase;
    }

    /* Category Sections */
    .category-section {
        margin-bottom: 40px;
    }

    .category-section:last-child {
        margin-bottom: 0;
    }

    .category-header {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        padding: 15px 20px;
        border-radius: 12px;
        margin-bottom: 20px;
        border-left: 4px solid var(--primary);
    }

    .category-title {
        font-size: 1.2rem;
        font-weight: 600;
        color: var(--dark);
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .category-title i {
        color: var(--primary);
    }

    /* Modal Styles */
    .modern-modal .modal-content {
        border: none;
        border-radius: 16px;
        box-shadow: var(--shadow-xl);
        border-left: 4px solid var(--primary);
    }

    .modern-modal .modal-header {
        background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        color: white;
        border-radius: 16px 16px 0 0;
        padding: 20px 25px;
        border-bottom: none;
    }

    .modern-modal .modal-title {
        font-weight: 600;
        font-size: 1.3rem;
    }

    .modern-modal .close {
        color: white;
        opacity: 0.8;
        text-shadow: none;
        transition: var(--transition);
    }

    .modern-modal .close:hover {
        opacity: 1;
        color: white;
        transform: scale(1.1);
    }

    .modern-modal .modal-body {
        padding: 25px;
    }

    .modern-modal .form-group {
        margin-bottom: 20px;
    }

    .modern-modal .form-label {
        font-weight: 500;
        color: var(--dark);
        margin-bottom: 8px;
    }

    .modern-modal .form-control,
    .modern-modal .form-select {
        border: 2px solid #e9ecef;
        border-radius: 8px;
        padding: 10px 12px;
        transition: var(--transition);
    }

    .modern-modal .form-control:focus,
    .modern-modal .form-select:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
    }

    .modern-modal .modal-footer {
        border-top: 1px solid #e9ecef;
        padding: 20px 25px;
        border-radius: 0 0 16px 16px;
    }

    .btn-modern {
        background: var(--primary);
        border: 2px solid var(--primary);
        color: white;
        padding: 10px 20px;
        border-radius: 8px;
        font-weight: 500;
        transition: var(--transition);
    }

    .btn-modern:hover {
        background: var(--secondary);
        border-color: var(--secondary);
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
        color: white;
    }

    .btn-modern-outline {
        background: transparent;
        border: 2px solid #6c757d;
        color: #6c757d;
        padding: 10px 20px;
        border-radius: 8px;
        font-weight: 500;
        transition: var(--transition);
    }

    .btn-modern-outline:hover {
        background: #6c757d;
        border-color: #6c757d;
        color: white;
        transform: translateY(-2px);
    }

    /* Badge Variants */
    .badge-primary { background: var(--primary); }
    .badge-success { background: var(--success); }
    .badge-warning { background: var(--warning); }
    .badge-danger { background: var(--danger); }
    .badge-accent { background: var(--accent); }

    /* Animation Classes */
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes slideUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .animate-fade-in {
        animation: fadeIn 0.6s ease-out;
    }

    .animate-slide-up {
        animation: slideUp 0.6s ease-out;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .reports-grid {
            grid-template-columns: 1fr;
        }

        .header-content {
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
        }

        .modern-modal .modal-dialog {
            margin: 20px;
        }

        .reports-container {
            padding: 20px;
        }
    }

    @media (max-width: 576px) {
        .modern-header {
            padding: 20px;
        }

        .report-card {
            padding: 20px;
        }
    }
</style>

<div class="container-fluid py-4">
    <!-- Modern Header Section -->
    <div class="modern-header" data-aos="fade-down">
        <div class="header-content">
            <div class="page-title-section">
                <h4>Payroll All Reports List</h4>
                <p class="page-subtitle">Comprehensive payroll reports and analytics dashboard</p>
            </div>
            <div class="breadcrumb-section">
                <nav class="modern-breadcrumb">
                    <a href="{{ route('dashboard') }}" class="breadcrumb-item">
                        <i class="material-icons-round">home</i>
                        <span>Dashboard</span>
                    </a>
                    <span class="breadcrumb-separator">/</span>
                    <span class="breadcrumb-item active">Payroll Reports</span>
                </nav>
            </div>
        </div>
    </div>

    <!-- Reports Dashboard -->
    <div class="reports-dashboard" data-aos="fade-up">
        <div class="dashboard-header">
            <div class="dashboard-title">
                <i class="material-icons-round">assessment</i>
                <h3>HR Advance, Loan & PF Adjustment Reports</h3>
            </div>
        </div>

        <div class="reports-container">
            <!-- Salary & History Reports -->
            <div class="category-section" data-aos="fade-right">
                <div class="category-header">
                    <h4 class="category-title">
                        <i class="material-icons-round">history</i>
                        Salary History & Individual Reports
                    </h4>
                </div>
                <div class="reports-grid">
                    <a href="#" class="report-card" data-toggle="modal" data-target="#history-sal-indvisiual-emp-responsive-modal">
                        <div class="report-icon">
                            <i class="material-icons-round">person_search</i>
                        </div>
                        <h4 class="report-title">History of Salary (Individual Employee)</h4>
                        <p class="report-description">Detailed salary history for specific employees with comprehensive breakdown</p>
                        <span class="report-badge badge-primary">Individual</span>
                    </a>

                    <div class="report-card">
                        <div class="report-icon">
                            <i class="material-icons-round">payments</i>
                        </div>
                        <h4 class="report-title">Schedule of Income Tax (Annual)</h4>
                        <p class="report-description">Annual income tax schedule and calculations for all employees</p>
                        <span class="report-badge badge-success">Tax</span>
                    </div>

                    <div class="report-card">
                        <div class="report-icon">
                            <i class="material-icons-round">calendar_today</i>
                        </div>
                        <h4 class="report-title">Payroll of the Current Month</h4>
                        <p class="report-description">Current month payroll summary and detailed breakdown</p>
                        <span class="report-badge badge-primary">Monthly</span>
                    </div>

                    <a href="#" class="report-card" data-toggle="modal" data-target="#adv-sal-pf-responsive-modal">
                        <div class="report-icon">
                            <i class="material-icons-round">account_balance</i>
                        </div>
                        <h4 class="report-title">Advance Salary, PF and Askari Details</h4>
                        <p class="report-description">Comprehensive details of advance salary, provident fund and Askari accounts</p>
                        <span class="report-badge badge-warning">Financial</span>
                    </a>
                </div>
            </div>

            <!-- Banking & Payment Reports -->
            <div class="category-section" data-aos="fade-left">
                <div class="category-header">
                    <h4 class="category-title">
                        <i class="material-icons-round">account_balance</i>
                        Banking & Payment Reports
                    </h4>
                </div>
                <div class="reports-grid">
                    <a href="#" class="report-card" data-toggle="modal" data-target="#adv-sal-guaranter-details-responsive-modal">
                        <div class="report-icon">
                            <i class="material-icons-round">groups</i>
                        </div>
                        <h4 class="report-title">Advance Salary Guaranter Details</h4>
                        <p class="report-description">Complete details of guaranters for advance salary approvals</p>
                        <span class="report-badge badge-success">Security</span>
                    </a>

                    <a href="#" class="report-card" data-toggle="modal" data-target="#bank-list-responsive-modal">
                        <div class="report-icon">
                            <i class="material-icons-round">list_alt</i>
                        </div>
                        <h4 class="report-title">Bank List of PLS and Current Account</h4>
                        <p class="report-description">Complete listing of all PLS and current bank accounts</p>
                        <span class="report-badge badge-primary">Banking</span>
                    </a>

                    <a href="#" class="report-card" data-toggle="modal" data-target="#responsive-modal">
                        <div class="report-icon">
                            <i class="material-icons-round">local_atm</i>
                        </div>
                        <h4 class="report-title">Cash List (Faculty Wise)</h4>
                        <p class="report-description">Faculty-wise cash payment listings and distributions</p>
                        <span class="report-badge badge-accent">Cash</span>
                    </a>

                    <a href="#" class="report-card" data-toggle="modal" data-target="#cheque_responsive-modal">
                        <div class="report-icon">
                            <i class="material-icons-round">receipt_long</i>
                        </div>
                        <h4 class="report-title">Cheque List</h4>
                        <p class="report-description">Complete cheque listing and payment details</p>
                        <span class="report-badge badge-primary">Cheque</span>
                    </a>
                </div>
            </div>

            <!-- Tax & Compliance Reports -->
            <div class="category-section" data-aos="fade-right">
                <div class="category-header">
                    <h4 class="category-title">
                        <i class="material-icons-round">receipt</i>
                        Tax & Compliance Reports
                    </h4>
                </div>
                <div class="reports-grid">
                    <a href="#" class="report-card" data-toggle="modal" data-target="#detail_grosspay_incomeTax_responsive-modal">
                        <div class="report-icon">
                            <i class="material-icons-round">calculate</i>
                        </div>
                        <h4 class="report-title">Detail of Gross Pay & Income Tax</h4>
                        <p class="report-description">Comprehensive gross pay calculations and income tax details</p>
                        <span class="report-badge badge-danger">Tax</span>
                    </a>

                    <a href="#" class="report-card" data-toggle="modal" data-target="#detail_emoluments_incomeTax_ded_responsive-modal">
                        <div class="report-icon">
                            <i class="material-icons-round">account_tree</i>
                        </div>
                        <h4 class="report-title">Detail of Emoluments and Tax Deducted</h4>
                        <p class="report-description">Employee emoluments breakdown and tax deduction details</p>
                        <span class="report-badge badge-warning">Emoluments</span>
                    </a>

                    <a href="#" class="report-card" data-toggle="modal" data-target="#incomeTax_list_responsive-modal">
                        <div class="report-icon">
                            <i class="material-icons-round">format_list_bulleted</i>
                        </div>
                        <h4 class="report-title">Income Tax List</h4>
                        <p class="report-description">Complete income tax listing for all employees</p>
                        <span class="report-badge badge-danger">Tax List</span>
                    </a>

                    <a href="#" class="report-card" data-toggle="modal" data-target="#history-Ind-emp-responsive-modal">
                        <div class="report-icon">
                            <i class="material-icons-round">timeline</i>
                        </div>
                        <h4 class="report-title">History of Individual Employee</h4>
                        <p class="report-description">Complete employment history and timeline for individual employees</p>
                        <span class="report-badge badge-success">History</span>
                    </a>
                </div>
            </div>

            <!-- Additional Reports -->
            <div class="category-section" data-aos="fade-left">
                <div class="category-header">
                    <h4 class="category-title">
                        <i class="material-icons-round">summarize</i>
                        Additional Payroll Reports
                    </h4>
                </div>
                <div class="reports-grid">
                    <div class="report-card">
                        <div class="report-icon">
                            <i class="material-icons-round">location_city</i>
                        </div>
                        <h4 class="report-title">Cheque List Islamabad</h4>
                        <p class="report-description">Islamabad-specific cheque listings and distributions</p>
                        <span class="report-badge badge-primary">Regional</span>
                    </div>

                    <div class="report-card">
                        <div class="report-icon">
                            <i class="material-icons-round">school</i>
                        </div>
                        <h4 class="report-title">Payslip Faculty Wise</h4>
                        <p class="report-description">Faculty-wise payslip generation and distribution</p>
                        <span class="report-badge badge-success">Payslip</span>
                    </div>

                    <div class="report-card">
                        <div class="report-icon">
                            <i class="material-icons-round">person</i>
                        </div>
                        <h4 class="report-title">Payslip (Individual Employee)</h4>
                        <p class="report-description">Individual employee payslip details and breakdown</p>
                        <span class="report-badge badge-primary">Individual</span>
                    </div>

                    <div class="report-card">
                        <div class="report-icon">
                            <i class="material-icons-round">health_and_safety</i>
                        </div>
                        <h4 class="report-title">Detail of Health Insurance</h4>
                        <p class="report-description">Health insurance coverage details for all employees</p>
                        <span class="report-badge badge-success">Insurance</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modals with Dashboard Color Theme -->
<!-- Cash List Modal -->
<div id="responsive-modal" class="modal fade modern-modal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('cash_list_report') }}" method="post">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Cash List Report</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Payroll Date</label>
                        <select name="pdate" class="form-select required">
                            @foreach ($pdate as $val)
                                <option value="{{ date('d-m-Y', strtotime($val->payroll_date)) }}">
                                    {{ date('d-m-Y', strtotime($val->payroll_date)) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Faculty</label>
                        <select name="faculty_code" class="form-select required">
                            @foreach ($faculty_code as $val)
                                <option value="{{ $val->faculty_code }}">{{ $val->faculty_code }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-modern-outline" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-modern">Run Report</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Cheque List Modal -->
<div id="cheque_responsive-modal" class="modal fade modern-modal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('cheque_list_report') }}" method="post">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Cheque List Report</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Payroll Date</label>
                        <select name="pdate" class="form-select required">
                            @foreach ($pdate as $val)
                                <option value="{{ date('d-m-Y', strtotime($val->payroll_date)) }}">
                                    {{ date('d-m-Y', strtotime($val->payroll_date)) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-modern-outline" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-modern">Run Report</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Bank List Modal -->
<div id="bank-list-responsive-modal" class="modal fade modern-modal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('bank_list_report') }}" method="post">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Bank List Report</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Payroll Date</label>
                        <select name="pdate" class="form-select required">
                            @foreach ($pdate as $val)
                                <option value="{{ date('d-m-Y', strtotime($val->payroll_date)) }}">
                                    {{ date('d-m-Y', strtotime($val->payroll_date)) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Account Category</label>
                        <select name="acc_cat" class="form-select required">
                            <option value="CURRENT">CURRENT</option>
                            <option value="CASH">CASH</option>
                            <option value="PLS">PLS</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Bank Name</label>
                        <select name="bank_name" class="form-select required">
                            @foreach ($bank_name as $val)
                                <option value="{{ $val->bank_name }}">{{ $val->bank_name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-modern-outline" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-modern">Run Report</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Include all other modals with the same styling -->
<!-- ADV SALARY PF Modal -->
<div id="adv-sal-pf-responsive-modal" class="modal fade modern-modal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('adv_sal_pf_report') }}" method="post">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Advance Salary, PF and Askari Details</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">UPTO Date</label>
                        <select name="pdate" class="form-select required">
                            @foreach ($pdate as $val)
                                <option value="{{ date('d-m-Y', strtotime($val->payroll_date)) }}">
                                    {{ date('d-m-Y', strtotime($val->payroll_date)) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Type</label>
                        <select name="adj_type" class="form-select required">
                            <option value="Advance_Salary">Advance Salary</option>
                            <option value="Provident_Fund">Provident Fund</option>
                            <option value="USL_Loan">USL Loan</option>
                            <option value="Other_Loan">Other Loan</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-modern-outline" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-modern">Run Report</button>
                </div>
            </div>
        </form>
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

        // Enhanced modal interactions
        $('.modern-modal').on('show.bs.modal', function() {
            $(this).find('.modal-content').addClass('animate__animated animate__fadeInUp');
        });

        $('.modern-modal').on('hidden.bs.modal', function() {
            $(this).find('.modal-content').removeClass('animate__animated animate__fadeInUp');
        });
    });
</script>
@endsection

@section('script')
<script src="{{ asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>
@endsection
