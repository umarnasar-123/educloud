@extends('layout.main')
@section('title', 'Issuing Fee Voucher')

@section('main')
    @php
        // Database Queries
        if (isset($student_id)) {
            $student_info = DB::table('students_enrollment_report')->where('student_id', $student_id)->first();
            $student_info = fetchLowercaseResults($student_info);

            // Voucher related queries
            if ($voucher_no != null) {
                $std_voucher_data = DB::table('student_bank_voucher_detail')
                    ->where('student_id', $student_id)
                    ->where('voucher_no', $voucher_no)
                    ->first();
                $std_voucher_data = fetchLowercaseResults($std_voucher_data);

                $std_balances = DB::select(
                    "select id, student_id, bank_id, issue_date, due_date, entry_Date, sno,
                    a.detail_account_id, (select detail_account_title from detail_chart_of_accounts where detail_account_id=a.detail_account_id) as account,
                    amount, amount as amount_display
                    from student_bank_voucher_detail a
                    where student_id='" .
                        $student_id .
                        "'
                    and voucher_no='" .
                        $voucher_no .
                        "'
                    and '" .
                        $student_id .
                        "' is not null
                    order by sno asc",
                );
            } else {
                $std_balances = [];
            }
            $std_balances = fetchLowercaseResults($std_balances);

            // Pending balances
            $pb = DB::select("select nvl(sum(dr),0)-nvl(sum(cr),0) as balance
                from student_ledger a
                where student_id='$student_id'
                and '$student_id' is not null");
            $pb = fetchLowercaseResults($pb);

            // Fee Ledger Data
            if (!empty($student_id)) {
                $fee_ledger_list = DB::select(
                    "SELECT
                        transaction_date,
                        transaction_id,
                        voucher_type AS type,
                        narration,
                        offer_type,
                        semester_id,
                        (SELECT semester_name FROM semesters WHERE semester_id = a.semester_id)
AS semester,
                        detail_account_id,
                        (SELECT detail_account_title FROM detail_chart_of_accounts WHERE detail_account_id = a.detail_account_id) AS account,
                        dr,
                        cr,
                        SUM(IFNULL(dr,0) - IFNULL(cr,0)) OVER (
                            ORDER BY transaction_date ASC, semester_id, transaction_id, detail_account_id, narration, offer_type, dr, cr
                        ) AS balance
                    FROM student_ledger a
                    WHERE student_id = :student_id
                    AND offer_type IS NULL
                    ORDER BY transaction_date ASC",
                    ['student_id' => $student_id],
                );
                $fee_ledger_list = fetchLowercaseResults($fee_ledger_list);

                $students_installment_v_list = DB::select(
                    "SELECT
                        transaction_date,
                        transaction_id,
                        (SELECT detail_account_title FROM detail_chart_of_accounts WHERE detail_account_id = a.detail_account_id) AS account,
                        (SELECT semester_name FROM semesters WHERE semester_id = a.semester_id) AS semester,
                        '' AS type,
                        dr,
                        cr,
                        offer_type,
                        narration
                    FROM students_installment_v a
                    WHERE student_id = :student_id
                    ORDER BY transaction_date ASC",
                    ['student_id' => $student_id],
                );
                $students_installment_v_list = fetchLowercaseResults($students_installment_v_list);

                $course_data_list = DB::select(
                    "SELECT
                        trans_date AS transaction_date,
                        transaction_id,
                        (SELECT detail_account_title FROM detail_chart_of_accounts WHERE detail_account_id = a.detail_account_id) AS account,
                        (SELECT semester_name FROM semesters WHERE semester_id = a.semester_id) AS semester,
                        'RFV' AS type,
                        amount AS dr,
                        '' AS cr,
                        (SELECT course_title FROM courses WHERE course_id = a.course_id) AS narration,
                        (SELECT offer_type FROM course_offering WHERE offer_id = a.base_offer_id) AS offer_type
                    FROM student_course_registeration a
                    WHERE student_id = :student_id
                    AND IFNULL(amount, 0) != 0
                    ORDER BY trans_date ASC",
                    ['student_id' => $student_id],
                );
                $course_data_list = fetchLowercaseResults($course_data_list);

                $merged_data = collect($fee_ledger_list)
                    ->merge($students_installment_v_list)
                    ->merge($course_data_list)
                    ->sortBy('transaction_date');
            } else {
                $merged_data = collect();
            }

            // Voucher history
            $voucher_history = DB::select("SELECT VOUCHER_NO
                from student_bank_voucher_detail
                where student_id='$student_id'
                and ledger_type='Fee Related'
                and '$student_id' is not null
                group by VOUCHER_NO
                order by voucher_no asc");
            $voucher_history = fetchLowercaseResults($voucher_history);

            // Tax calculation data
            $get_to_from_date = DB::table('current_fiscal_year')->select('from_date', 'to_date')->first();
            $start = date('Y-m-d', strtotime($get_to_from_date->from_date ?? ''));
            $end = date('Y-m-d', strtotime($get_to_from_date->to_date ?? ''));

            $get_detail_acc_id_from_coa_heads = DB::table('coa_heads')->where('main_account_id', 5)->get();
            $detail_account_id_arr = [];
            foreach ($get_detail_acc_id_from_coa_heads as $value) {
                $detail_account_id_arr[] = $value->detail_account_id;
            }

            $get_dr_sum = DB::table('dr_Cr_transactions')
                ->where('student_id', $student_id)
                ->whereBetween('transaction_date', [$start, $end])
                ->whereIn('detail_account_id', $detail_account_id_arr)
                ->sum('dr');
            $get_cr_sum = DB::table('dr_Cr_transactions')
                ->where('student_id', $student_id)
                ->whereBetween('transaction_date', [$start, $end])
                ->whereIn('detail_account_id', $detail_account_id_arr)
                ->sum('cr');

            $payable_tax = $get_cr_sum > 500000 ? ($get_cr_sum * 3) / 100 : 0;
            $paid_tax = DB::table('dr_Cr_transactions')
                ->where('detail_account_id', '3111')
                ->where('student_id', $student_id)
                ->whereBetween('transaction_date', [$start, $end])
                ->sum('cr');
            $difference = $payable_tax - $paid_tax;
        }
    @endphp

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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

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

        .requiredstarcolor {
            color: var(--danger);
        }

        .buttondisabled {
            pointer-events: none;
            cursor: default;
            opacity: 0.6;
        }

        /* Modern Header */
        .modern-header {
            background: white;
            border-radius: 16px;
            box-shadow: var(--shadow-lg);
            padding: 25px 30px;
            margin-bottom: 30px;
            position: relative;
            overflow: hidden;
            transform: translateY(0);
            transition: var(--transition);
        }

        .modern-header:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-xl);
        }

        .modern-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 6px;
            height: 100%;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            transform: scaleY(0);
            transform-origin: top;
            transition: transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .modern-header:hover::before {
            transform: scaleY(1);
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
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .page-subtitle {
            color: var(--gray);
            font-size: 1rem;
            margin: 0;
            opacity: 0;
            animation: fadeInUp 0.6s ease-out 0.2s forwards;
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
            padding: 8px 12px;
            border-radius: 8px;
        }

        .breadcrumb-item:hover {
            color: var(--primary);
            background: rgba(67, 97, 238, 0.1);
            transform: translateX(5px);
        }

        .breadcrumb-separator {
            color: var(--gray);
            font-size: 0.8rem;
            transition: var(--transition);
        }

        .breadcrumb-item.active {
            color: var(--primary);
            font-weight: 500;
            background: rgba(67, 97, 238, 0.1);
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
            transform: translateY(0);
        }

        .search-card:hover {
            box-shadow: var(--shadow-xl);
            transform: translateY(-3px);
        }

        .card-header-modern {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 20px 25px;
            position: relative;
            overflow: hidden;
        }

        .card-header-modern::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.6s ease;
        }

        .search-card:hover .card-header-modern::before {
            left: 100%;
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
            transition: var(--transition);
        }

        .search-card:hover .card-header-icon {
            transform: rotate(10deg) scale(1.1);
            background: rgba(255, 255, 255, 0.3);
        }

        .card-header-icon i {
            font-size: 20px;
            color: white;
            transition: var(--transition);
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

        /* Form Controls */
        .form-control-modern {
            border: 2px solid #e9ecef;
            border-radius: 8px;
            padding: 12px 15px;
            transition: var(--transition);
            font-size: 0.9rem;
            width: 100%;
            background: white;
            position: relative;
        }

        .form-control-modern:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
            outline: none;
            transform: translateY(-2px);
            background: linear-gradient(white, white) padding-box,
                linear-gradient(135deg, var(--primary), var(--accent)) border-box;
            border: 2px solid transparent;
        }

        .form-control-modern:hover {
            border-color: var(--primary-light);
            transform: translateY(-1px);
        }

        .btn-modern {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            border: none;
            color: white;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            position: relative;
            overflow: hidden;
        }

        .btn-modern::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.6s ease;
        }

        .btn-modern:hover::before {
            left: 100%;
        }

        .btn-modern:hover {
            background: linear-gradient(135deg, var(--secondary) 0%, var(--primary) 100%);
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 8px 25px rgba(67, 97, 238, 0.3);
        }

        .btn-modern:active {
            transform: translateY(-1px) scale(1);
        }

        /* Student Profile Card */
        .profile-card {
            background: white;
            border-radius: 16px;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            margin-bottom: 30px;
            transition: var(--transition);
            border-left: 4px solid var(--success);
            transform: translateY(0);
        }

        .profile-card:hover {
            box-shadow: var(--shadow-xl);
            transform: translateY(-3px) scale(1.01);
        }

        .profile-header {
            background: linear-gradient(135deg, var(--success) 0%, #00a8cc 100%);
            color: white;
            padding: 25px;
            position: relative;
            overflow: hidden;
        }

        .profile-header::after {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            transform: rotate(45deg);
            animation: shimmer 3s ease-in-out infinite;
        }

        .profile-content {
            display: flex;
            align-items: center;
            gap: 20px;
            position: relative;
            z-index: 2;
        }

        .profile-image-container {
            position: relative;
        }

        .profile-image {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            border: 4px solid rgba(255, 255, 255, 0.3);
            object-fit: cover;
            transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
            filter: grayscale(0.2);
        }

        .profile-image:hover {
            transform: scale(1.1) rotate(5deg);
            border-color: rgba(255, 255, 255, 0.8);
            filter: grayscale(0);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        }

        .profile-info {
            flex: 1;
        }

        .student-name {
            font-size: 1.8rem;
            font-weight: 600;
            margin: 0 0 8px 0;
            color: white;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            animation: slideInFromLeft 0.8s ease-out;
        }

        .student-details {
            font-size: 1rem;
            opacity: 0.9;
            margin: 0;
            line-height: 1.5;
            animation: slideInFromLeft 0.8s ease-out 0.2s both;
        }

        /* Wizard Steps - Modern Design */
        .wizard-modern {
            background: white;
            border-radius: 16px;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            margin-bottom: 30px;
            transition: var(--transition);
            transform: translateY(0);
        }

        .wizard-modern:hover {
            box-shadow: var(--shadow-xl);
            transform: translateY(-2px);
        }

        .wizard-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 20px 25px;
            position: relative;
            overflow: hidden;
        }

        .wizard-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, transparent 30%, rgba(255, 255, 255, 0.1) 50%, transparent 70%);
            transform: translateX(-100%);
            transition: transform 0.6s ease;
        }

        .wizard-modern:hover .wizard-header::before {
            transform: translateX(100%);
        }

        .wizard-steps {
            display: flex;
            justify-content: space-between;
            padding: 30px;
            background: #f8f9fa;
            border-bottom: 1px solid #e9ecef;
            position: relative;
        }

        .step-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            flex: 1;
            position: relative;
            cursor: pointer;
            transition: var(--transition);
        }

        .step-item:hover {
            transform: translateY(-5px);
        }

        .step-number {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: white;
            border: 3px solid #e9ecef;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            color: var(--gray);
            margin-bottom: 10px;
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            z-index: 2;
            position: relative;
            overflow: hidden;
        }

        .step-number::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
            transition: left 0.6s ease;
        }

        .step-item:hover .step-number::before {
            left: 100%;
        }

        .step-item.active .step-number {
            background: var(--primary);
            border-color: var(--primary);
            color: white;
            transform: scale(1.15);
            box-shadow: 0 6px 20px rgba(67, 97, 238, 0.4);
        }

        .step-item.done .step-number {
            background: var(--success);
            border-color: var(--success);
            color: white;
            transform: scale(1.1);
        }

        .step-label {
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--gray);
            text-align: center;
            transition: all 0.3s ease;
            padding: 4px 8px;
            border-radius: 6px;
        }

        .step-item.active .step-label {
            color: var(--primary);
            font-weight: 600;
            background: rgba(67, 97, 238, 0.1);
            transform: scale(1.05);
        }

        .step-item.done .step-label {
            color: var(--success);
            background: rgba(76, 201, 240, 0.1);
        }

        .step-connector {
            position: absolute;
            top: 25px;
            left: 50%;
            right: -50%;
            height: 3px;
            background: #e9ecef;
            z-index: 1;
            transition: all 0.4s ease;
        }

        .step-item.done .step-connector {
            background: var(--success);
            box-shadow: 0 2px 8px rgba(76, 201, 240, 0.3);
        }

        /* Form Sections */
        .form-section {
            padding: 30px;
            animation: fadeInUp 0.6s ease-out;
            display: none;
        }

        .form-section.active {
            display: block;
            animation: fadeInUp 0.6s ease-out;
        }

        .section-title {
            font-size: 1.3rem;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f2ff;
            display: flex;
            align-items: center;
            gap: 10px;
            position: relative;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 60px;
            height: 2px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
            border-radius: 2px;
        }

        .section-title i {
            color: var(--primary);
            font-size: 1.5rem;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }

        .form-group-modern {
            margin-bottom: 20px;
            position: relative;
            animation: slideInUp 0.5s ease-out;
        }

        .form-label-modern {
            font-weight: 500;
            color: var(--dark);
            margin-bottom: 8px;
            display: block;
            font-size: 0.9rem;
            transition: var(--transition);
        }

        .form-group-modern:focus-within .form-label-modern {
            color: var(--primary);
            transform: translateX(5px);
        }

        .viewonlystyle {
            background: #f8f9fa;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            padding: 12px 15px;
            font-weight: 500;
            color: var(--dark);
            min-height: 46px;
            display: flex;
            align-items: center;
            transition: var(--transition);
        }

        .viewonlystyle:hover {
            border-color: var(--primary-light);
            background: white;
            transform: translateY(-1px);
        }

        /* Table Styles */
        .table-modern {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
        }

        .table-modern:hover {
            box-shadow: var(--shadow-md);
            transform: translateY(-2px);
        }

        .table-modern th {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
            padding: 15px 12px;
            font-weight: 600;
            text-align: left;
            font-size: 0.9rem;
            position: relative;
            overflow: hidden;
        }

        .table-modern th::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.6s ease;
        }

        .table-modern:hover th::before {
            left: 100%;
        }

        .table-modern td {
            padding: 12px;
            border-bottom: 1px solid #f0f2ff;
            font-size: 0.85rem;
            transition: all 0.3s ease;
        }

        .table-modern tbody tr {
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .table-modern tbody tr:hover {
            background: #f8f9ff;
            transform: translateX(8px);
            box-shadow: 0 4px 12px rgba(67, 97, 238, 0.1);
        }

        /* Action Buttons */
        .actions.clearfix {
            display: none !important;
        }

        .action-buttons {
            display: flex;
            justify-content: flex-end;
            gap: 15px;
            padding: 20px 30px;
            background: #f8f9fa;
            border-top: 1px solid #e9ecef;
            position: relative;
            overflow: hidden;
        }

        .action-buttons::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, var(--primary), var(--accent), var(--success));
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.6s ease;
        }

        .wizard-modern:hover .action-buttons::before {
            transform: scaleX(1);
        }

        .btn-outline-modern {
            background: transparent;
            border: 2px solid var(--gray);
            color: var(--gray);
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            display: flex;
            align-items: center;
            gap: 8px;
            position: relative;
            overflow: hidden;
        }

        .btn-outline-modern::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(108, 117, 125, 0.2), transparent);
            transition: left 0.6s ease;
        }

        .btn-outline-modern:hover::before {
            left: 100%;
        }

        .btn-outline-modern:hover {
            background: var(--gray);
            color: white;
            transform: translateY(-2px) scale(1.05);
            box-shadow: 0 4px 15px rgba(108, 117, 125, 0.3);
            border-color: var(--gray);
        }

        /* Error and Success Messages */
        .nostdrecord {
            background: linear-gradient(135deg, var(--danger) 0%, #c53030 100%);
            color: white;
            padding: 15px 20px;
            border-radius: 12px;
            margin: 20px 0;
            text-align: center;
            font-weight: 500;
            animation: shake 0.5s ease-in-out;
            box-shadow: 0 4px 15px rgba(239, 35, 60, 0.3);
        }

        .alert-success {
            background: linear-gradient(135deg, var(--success) 0%, #00a8cc 100%);
            color: white;
            padding: 15px 20px;
            border-radius: 12px;
            margin: 20px 0;
            border: none;
            animation: bounceIn 0.6s ease-out;
            box-shadow: 0 4px 15px rgba(76, 201, 240, 0.3);
        }

        .alert-danger {
            background: linear-gradient(135deg, var(--danger) 0%, #c53030 100%);
            color: white;
            padding: 15px 20px;
            border-radius: 12px;
            margin: 20px 0;
            border: none;
            animation: pulse 0.6s ease-out;
            box-shadow: 0 4px 15px rgba(239, 35, 60, 0.3);
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideInFromLeft {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes bounceIn {
            0% {
                opacity: 0;
                transform: scale(0.3);
            }

            50% {
                opacity: 1;
                transform: scale(1.05);
            }

            70% {
                transform: scale(0.9);
            }

            100% {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes shake {

            0%,
            100% {
                transform: translateX(0);
            }

            10%,
            30%,
            50%,
            70%,
            90% {
                transform: translateX(-5px);
            }

            20%,
            40%,
            60%,
            80% {
                transform: translateX(5px);
            }
        }

        @keyframes pulse {
            0% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.05);
            }

            100% {
                transform: scale(1);
            }
        }

        @keyframes shimmer {
            0% {
                transform: rotate(45deg) translateX(-100%);
            }

            100% {
                transform: rotate(45deg) translateX(100%);
            }
        }

        .animate-pulse {
            animation: pulse 2s infinite;
        }

        /* Voucher Specific Styles */
        .voucher-total-modern {
            background: linear-gradient(135deg, var(--success) 0%, #00a8cc 100%);
            color: white;
            font-weight: 700;
            font-size: 1.2rem;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            animation: pulse 2s infinite;
        }

        .balance-highlight {
            background: linear-gradient(135deg, var(--success) 0%, #00a8cc 100%);
            color: white;
            font-weight: 700;
            font-size: 1.1rem;
        }

        .fee-voucher-badge {
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
            text-decoration: none;
            transition: var(--transition);
            display: inline-block;
        }

        .fee-voucher-badge:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(67, 97, 238, 0.3);
            color: white;
            text-decoration: none;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .wizard-steps {
                flex-direction: column;
                gap: 20px;
            }

            .step-item {
                flex-direction: row;
                gap: 15px;
                justify-content: flex-start;
            }

            .step-connector {
                display: none;
            }

            .profile-content {
                flex-direction: column;
                text-align: center;
            }

            .header-content {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .action-buttons {
                flex-direction: column;
            }

            .student-name {
                font-size: 1.4rem;
            }
        }

        @media (max-width: 576px) {
            .modern-header {
                padding: 20px;
            }

            .card-body-modern {
                padding: 20px;
            }

            .form-section {
                padding: 20px;
            }

            .wizard-steps {
                padding: 20px;
            }

            .step-number {
                width: 40px;
                height: 40px;
                font-size: 0.9rem;
            }

            .step-label {
                font-size: 0.8rem;
            }
        }
    </style>

    <div class="container-fluid py-4">
        <!-- Modern Header Section -->
        <div class="modern-header" data-aos="fade-down">
            <div class="header-content">
                <div class="page-title-section">
                    <h4>Issuing Fee Voucher</h4>
                    <p class="page-subtitle">Manage student fee vouchers and financial records with ease</p>
                </div>
                <div class="breadcrumb-section">
                    <nav class="modern-breadcrumb">
                        <a href="{{ route('dashboard') }}" class="breadcrumb-item">
                            <i class="material-icons-round">home</i>
                            <span>Home</span>
                        </a>
                        <span class="breadcrumb-separator">/</span>
                        <span class="breadcrumb-item active">Issuing Fee Voucher</span>
                    </nav>
                </div>
            </div>
        </div>

        <!-- Alert Messages -->
        <div class="row">
            <div class="col-12">
                @if (session()->has('success'))
                    <div class="alert alert-success" data-aos="fade-down">
                        <i class="material-icons-round" style="vertical-align: middle; margin-right: 8px;">check_circle</i>
                        {{ session()->get('success') }}
                    </div>
                @endif

                @if (session()->has('errors'))
                    <div class="alert alert-danger" data-aos="fade-down">
                        <i class="material-icons-round" style="vertical-align: middle; margin-right: 8px;">error</i>
                        {{ session()->get('errors') }}
                    </div>
                @endif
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
                        <h3 class="card-title-modern">Search Student</h3>
                        <p class="card-subtitle-modern">Find student by ID to manage fee vouchers</p>
                    </div>
                </div>
            </div>

            <div class="card-body-modern">
                <form action="{{ route('issuing-fee-vouchers') }}" method="GET">
                    @csrf
                    <div class="row align-items-end">
                        <div class="col-md-4">
                            <div class="form-group-modern">
                                <label class="form-label-modern">Student ID</label>
                                <input type="text" class="form-control-modern inquiry_id_check keyupupperinput"
                                    id="search_student" name="search_student" placeholder="Enter Student ID"
                                    value="{{ isset($student_id) ? $student_id : '' }}" autocomplete="off">
                            </div>
                        </div>
                        <div class="col-md-3" style="margin-bottom: 20px;">
                            <button type="submit" name="submitbtn" value="submitbtn" class="btn-modern">
                                <i class="material-icons-round">search</i>
                                Search Student
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Student Profile Card -->
        @if (isset($show_all_view) && $show_all_view == true)
            <div class="profile-card" data-aos="fade-up" id="t_Body_title">
                <div class="profile-header">
                    <div class="profile-content">
                        <div class="profile-image-container">
                            @php
                                if (isset($student_id)) {
                                    $student_picture = DB::table('students_pictures')
                                        ->where('student_id', $student_id)
                                        ->first();
                                    $student_picture = fetchLowercaseResults($student_picture);
                                }
                            @endphp
                            @if (isset($student_picture))
                                <img src="data:image/png;base64,{{ chunk_split(base64_encode($student_picture->pic)) }}"
                                    class="profile-image" alt="Student Picture">
                            @else
                                <img class="profile-image"
                                    src="http://cms.hamdard.edu.pk:8080/apex/r/erasoft/700/files/static/v40/blankpic.png"
                                    alt="Student picture is missing">
                            @endif
                        </div>
                        <div class="profile-info">
                            <h1 class="student-name">
                                @if (isset($data->student_name))
                                    {{ $data->student_name }}
                                    @if ($data->gender == 'Male')
                                        S/O {{ $data->father_name }}
                                    @elseif($data->gender == 'Female')
                                        D/O {{ $data->father_name }}
                                    @endif
                                @endif
                            </h1>
                            <p class="student-details">
                                @php
                                    if (isset($data->class_code_id)) {
                                        $get_class_code_data = DB::table('main_class_codes')
                                            ->where('class_code_id', $data->class_code_id)
                                            ->first();
                                        $get_class_code_data = fetchLowercaseResults($get_class_code_data);

                                        if (isset($get_class_code_data)) {
                                            $class_code_id = $get_class_code_data->class_code_id;
                                            $class_code = $get_class_code_data->class_code;
                                            $semester_id = $get_class_code_data->semester_id;
                                            $project_id = $get_class_code_data->project_id;
                                        } else {
                                            $class_code = '';
                                            $semester_id = '';
                                            $class_code_id = '';
                                        }
                                        $get_semester = DB::table('semesters')
                                            ->where('semester_id', $semester_id)
                                            ->first();
                                        $get_semester = fetchLowercaseResults($get_semester);
                                       

                                        $get_project = DB::table('projects')->where('project_id', $project_id)->first();
                                        $get_project = fetchLowercaseResults($get_project);
                                    }
                                @endphp
                                <strong>{{ isset($class_code) ? $class_code : '' }}
                                    @if (isset($get_semester))
                                        ({{ $get_semester->semester_name }})
                                    @endif

                                    @php
                                        $get_faculty = DB::table('all_student_active_vl')
                                            ->where('student_id', $student_id)
                                            ->first();
                                        $get_faculty = fetchLowercaseResults($get_faculty);

                                        if (isset($get_faculty)) {
                                            $faculty_id = $get_faculty->faculty_id;
                                            $get_faculty_data = DB::table('faculties')
                                                ->where('faculty_id', $faculty_id)
                                                ->first();
                                            $get_faculty_data = fetchLowercaseResults($get_faculty_data);

                                            $faculty_name = $get_faculty_data->faculty;
                                        } else {
                                            $faculty_name = '';
                                        }
                                    @endphp

                                    - {{ isset($class_code_id) ? $class_code_id : '' }} -
                                    {{ isset($get_project->project) ? $get_project->project : '' }}
                                    - {{ $faculty_name }}
                                </strong><br>
                                {{ isset($data->admission_status) ? $data->admission_status : '' }}
                                ({{ isset($data->status) ? $data->status : '' }})
                                Hostel ({{ isset($data->hostel_status) ? $data->hostel_status : '' }}
                                {{ isset($data->hostel_dropped_date) ? date('d-M-Y', strtotime($data->hostel_dropped_date)) : '' }})
                                Transport ({{ isset($data->transport_status) ? $data->transport_status : '' }}
                                {{ isset($data->transport_dropped_date) ? date('d-M-Y', strtotime($data->transport_dropped_date)) : '' }})
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- No Record Error Message -->
        @if (isset($show_all_view))
            @if ($show_all_view == false && $search_message == false)
                <div class="nostdrecord" data-aos="fade-up">
                    <i class="material-icons-round" style="vertical-align: middle; margin-right: 8px;">person_off</i>
                    Student Not Found
                </div>
            @endif
        @endif

        <!-- Main Wizard Form -->
        @if (isset($show_all_view) && $show_all_view == true)
            <div class="wizard-modern profiledata" data-aos="fade-up">
                <div class="wizard-header">
                    <div class="card-header-content">
                        <div class="card-header-icon">
                            <i class="material-icons-round">receipt</i>
                        </div>
                        <div>
                            <h3 class="card-title-modern">Fee Voucher Management</h3>
                            <p class="card-subtitle-modern">Complete fee voucher management in organized sections</p>
                        </div>
                    </div>
                </div>

                <!-- Wizard Steps Navigation -->
                <div class="wizard-steps">
                    <div class="step-item active" data-step="1">
                        <div class="step-number">1</div>
                        <div class="step-label">Bank Voucher</div>
                        <div class="step-connector"></div>
                    </div>
                    <div class="step-item" data-step="2">
                        <div class="step-number">2</div>
                        <div class="step-label">Pending Balances</div>
                        <div class="step-connector"></div>
                    </div>
                    <div class="step-item" data-step="3">
                        <div class="step-number">3</div>
                        <div class="step-label">Fee Ledger</div>
                        <div class="step-connector"></div>
                    </div>
                    <div class="step-item" data-step="4">
                        <div class="step-number">4</div>
                        <div class="step-label">Vouchers History</div>
                    </div>
                </div>

                <!-- Form Content -->
                <div class="form-content">
                    <!-- Step 1: Bank Voucher -->
                    <div class="form-section active" id="step-1">
                        <h4 class="section-title">
                            <i class="material-icons-round">receipt</i>
                            Bank Voucher Management
                        </h4>

                        @if ($generate_voucher_btn == true)
                            <form action="{{ url('studentcenter/vouchers/issuing-std-fee-data') }}" method="get">
                                <div class="row">
                                    <div class="col-md-9"></div>
                                    <div class="col-md-3">
                                        <input type="hidden" name="student_id" value="{{ $student_id }}">
                                        <button type="submit" name="submit" class="btn-modern w-100">
                                            <i class="material-icons-round">add_circle</i>
                                            Generate Voucher
                                        </button>
                                    </div>
                                </div>
                            </form>

                            <div class="mt-3">
                                <button type="button" class="btn-modern" data-toggle="modal" data-target="#taxModal">
                                    <i class="material-icons-round">calculate</i>
                                    Calculate Tax
                                </button>
                            </div>
                        @else
                            <form action="{{ route('issuing-student-fee-voucher-apply-changes') }}" id="empForm"
                                method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="row">
                                    <div class="col-12">
                                        <div class="card-modern">
                                            <h5 class="card-title-modern">
                                                <i class="material-icons-round">payment</i>
                                                Generate Student Fee Voucher
                                            </h5>
                                            <p style="color: var(--accent);" class="card-subtitle">
                                                This page is used to issue a bank voucher to student against his/her
                                                outstanding fee. You can also issue a voucher in advance without any
                                                outstanding balance.
                                            </p>

                                            <div class="row mt-4">
                                                <div class="col-md-6 offset-6 text-right">
                                                    <a href="{{ url('/studentcenter/vouchers/issuing-fee-vouchers?_token=zbfMOTCNgwdkLOLaaBNSiaVt1uVO6WkahxqEwODS&search_student=' . $student_id . '&submitbtn=submitbtn') }}"
                                                        class="btn-outline-modern">
                                                        <i class="material-icons-round">exit_to_app</i>
                                                        Exit
                                                    </a>

                                                    @if ($voucher_generated == false)
                                                        <button type="submit" class="btn-modern"
                                                            value="generate voucher" name="generate voucher">
                                                            <i class="material-icons-round">save</i>
                                                            Apply Changes
                                                        </button>
                                                    @endif

                                                    @if ($voucher_generated == true && $voucher_no != null)
                                                        <a href="{{ url('/studentcenter/vouchers/' . encrypt($voucher_no) . '') }}/Fee"
                                                            class="btn-outline-modern" target="_blank">
                                                            <i class="material-icons-round">print</i>
                                                            Print Voucher
                                                        </a>
                                                    @endif
                                                </div>

                                                @if ($voucher_generated == false)
                                                    @php
                                                        $project_id = DB::select(
                                                            "select detail_account_title, detail_account_id
                                                                    from detail_chart_of_accounts
                                                                    where detail_account_id in (select bank_id from student_vouchers_banks where project_id='" .
                                                                ($student_info->project_id ?? '') .
                                                                "')",
                                                        );
                                                        $project_id = fetchLowercaseResults($project_id);
                                                    @endphp
                                                    <div class="col-md-6">
                                                        <div class="form-group-modern">
                                                            <label for="bank_id" class="form-label-modern">Bank</label>
                                                            <select class="form-control-modern" name="bank_id" required>
                                                                @foreach ($project_id as $project_ids)
                                                                    <option value="{{ $project_ids->detail_account_id }}">
                                                                        {{ $project_ids->detail_account_title }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <div class="form-group-modern">
                                                            <label class="form-label-modern">Voucher No</label>
                                                            @if ($voucher_no != null)
                                                                <div class="viewonlystyle">
                                                                    {{ $voucher_no }}
                                                                </div>
                                                            @endif
                                                        </div>
                                                    </div>

                                                    <div class="col-md-4">
                                                        <div class="form-group-modern">
                                                            <label for="payment_method" class="form-label-modern">Payment
                                                                Method</label>
                                                            <select class="form-control-modern" id="paymentMethod"
                                                                name="payment_method" required>
                                                                <option value="Voucher" selected>Voucher</option>
                                                                <option value="Cash">Cash</option>
                                                                <option value="Pay Order">Pay Order</option>
                                                                <option value="Cheque">Cheque</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-4" id="instrumentno">
                                                        <div class="form-group-modern">
                                                            <label id="instrumentno_" class="form-label-modern">Instrument
                                                                No</label>
                                                            <div class='input-group'>
                                                                <input type='text' class="form-control-modern"
                                                                    value="" name="instrument_no" id="" />
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-4">
                                                        <div class="form-group-modern">
                                                            <label class="form-label-modern">Instrument Bank</label>
                                                            <div class='input-group'>
                                                                <input type='text' class="form-control-modern"
                                                                    value="" name="instrument_bank"
                                                                    id="intrument_bank" />
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-12">
                                                        <div class="form-group-modern">
                                                            <label class="form-label-modern">General Remarks</label>
                                                            <div class='input-group'>
                                                                <input type='text' class="form-control-modern"
                                                                    value="" name="general_remarks" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                @else
                                                    @php
                                                        if ($voucher_no != null) {
                                                            $std_voucher_data = DB::table('student_bank_voucher_detail')
                                                                ->where('student_id', $student_id)
                                                                ->where('voucher_no', $voucher_no)
                                                                ->first();
                                                            $std_voucher_data = fetchLowercaseResults(
                                                                $std_voucher_data,
                                                            );
                                                        $project_id = DB::select(
                                                            "select detail_account_title, detail_account_id
                                                                    from detail_chart_of_accounts
                                                                    where detail_account_id in (select bank_id from student_vouchers_banks where project_id='" .
                                                                ($student_info->project_id ?? '') .
                                                                "')",
                                                        );
                                                        $project_id = fetchLowercaseResults($project_id);
                                                        }

                                                    @endphp

                                                    <div class="col-md-6">
                                                        <div class="form-group-modern">
                                                            <label for="bank_id" class="form-label-modern">Bank</label>
                                                            <select class="form-control-modern" name="bank_id" required>
                                                                @foreach ($project_id as $project_ids)
                                                                    <option value="{{ $project_ids->detail_account_id }}"
                                                                        @if (isset($std_voucher_data)) @if ($std_voucher_data->bank_id == $project_ids->detail_account_id) selected @endif
                                                                        @endif
                                                                        >{{ $project_ids->detail_account_title }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <div class="form-group-modern">
                                                            <label class="form-label-modern">Voucher No</label>
                                                            @if ($voucher_no != null)
                                                                <div class="viewonlystyle">
                                                                    {{ $voucher_no }}
                                                                </div>
                                                            @endif
                                                        </div>
                                                    </div>

                                                    <div class="col-md-4">
                                                        <div class="form-group-modern">
                                                            <label for="payment_method" class="form-label-modern">Payment
                                                                Method</label>
                                                            <select class="form-control-modern" id="paymentMethod"
                                                                name="payment_method" required>
                                                                <option value="Voucher"
                                                                    @if (isset($std_voucher_data)) @if ($std_voucher_data->payment_method == 'Voucher') selected @endif
                                                                    @endif>Voucher</option>
                                                                <option value="Cash"
                                                                    @if (isset($std_voucher_data)) @if ($std_voucher_data->payment_method == 'Cash') selected @endif
                                                                    @endif>Cash</option>
                                                                <option value="Pay Order"
                                                                    @if (isset($std_voucher_data)) @if ($std_voucher_data->payment_method == 'Pay Order') selected @endif
                                                                    @endif>Pay Order</option>
                                                                <option value="Cheque"
                                                                    @if (isset($std_voucher_data)) @if ($std_voucher_data->payment_method == 'Cheque') selected @endif
                                                                    @endif>Cheque</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-4" id="instrumentno">
                                                        <div class="form-group-modern">
                                                            <label id="instrumentno_" class="form-label-modern">Instrument
                                                                No</label>
                                                            <div class='input-group'>
                                                                <input type='text' class="form-control-modern"
                                                                    @if (isset($std_voucher_data)) value="{{ $std_voucher_data->instrument_no }}" @endif
                                                                    name="instrument_no" id="" disabled />
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-4">
                                                        <div class="form-group-modern">
                                                            <label class="form-label-modern">Instrument Bank</label>
                                                            <div class='input-group'>
                                                                <input type='text' class="form-control-modern"
                                                                    @if (isset($std_voucher_data)) value="{{ $std_voucher_data->instrument_bank }}" @endif
                                                                    name="instrument_bank" id="intrument_bank" disabled />
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-12">
                                                        <div class="form-group-modern">
                                                            <label class="form-label-modern">General Remarks</label>
                                                            <div class='input-group'>
                                                                <input type='text' class="form-control-modern"
                                                                    @if (isset($std_voucher_data)) value="{{ $std_voucher_data->general_remarks }}" @endif
                                                                    name="general_remarks" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif
                                            </div>

                                            <div class="row mt-4">
                                                @if ($voucher_generated == false)
                                                    <div class="col-md-4">
                                                        <div class="form-group-modern">
                                                            <label class="form-label-modern">Entry Date:</label>
                                                            <div class='input-group'>
                                                                <input type='date' class="form-control-modern"
                                                                    value="{{ date('Y-m-d') }}" readonly
                                                                    name="entry_date" />
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-4">
                                                        <div class="form-group-modern">
                                                            <label class="form-label-modern">Issued Date:</label>
                                                            <div class='input-group'>
                                                                <input type='date' class="form-control-modern"
                                                                    value="{{ date('Y-m-d') }}" name="issued_date" />
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-4">
                                                        <div class="form-group-modern">
                                                            <label class="form-label-modern">Due Date:</label>
                                                            <div class='input-group'>
                                                                @php
                                                                    $date = strtotime('+5 day');
                                                                @endphp
                                                                <input type='date' class="form-control-modern"
                                                                    value="{{ date('Y-m-d', $date) }}" name="due_date" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                @else
                                                    <div class="col-md-4">
                                                        <div class="form-group-modern">
                                                            <label class="form-label-modern">Entry Date:</label>
                                                            <div class='input-group'>
                                                                <input type='date' class="form-control-modern"
                                                                    @if (isset($std_voucher_data)) value="{{ date('Y-m-d', strtotime($std_voucher_data->entry_date)) }}" @endif
                                                                    readonly name="entry_date" />
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-4">
                                                        <div class="form-group-modern">
                                                            <label class="form-label-modern">Issued Date:</label>
                                                            <div class='input-group'>
                                                                <input type='date' class="form-control-modern"
                                                                    @if (isset($std_voucher_data)) value="{{ date('Y-m-d', strtotime($std_voucher_data->issue_date)) }}" @endif
                                                                    name="issued_date" />
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-4">
                                                        <div class="form-group-modern">
                                                            <label class="form-label-modern">Due Date:</label>
                                                            <div class='input-group'>
                                                                @php
                                                                    $date = strtotime('+7 day');
                                                                @endphp
                                                                <input type='date' class="form-control-modern"
                                                                    @if (isset($std_voucher_data)) value="{{ date('Y-m-d', strtotime($std_voucher_data->due_date)) }}" @endif
                                                                    name="due_date" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Voucher Details Table -->
                                <div class="row mt-4">
                                    <div class="col-md-12">
                                        <div class="card-modern">
                                            <h5 class="card-title-modern">
                                                <i class="material-icons-round">list_alt</i>
                                                Voucher Details
                                            </h5>
                                            <div class="table-responsive">
                                                <table class="table-modern">
                                                    <thead>
                                                        <tr>
                                                            <th style="width:20px;">S.No</th>
                                                            <th>Account</th>
                                                            <th>Balance</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @if ($voucher_no != null)
                                                            <input type="hidden" name="voucher_no"
                                                                value="{{ $voucher_no }}">
                                                        @endif

                                                        @forelse ($std_balances as $key=>$row)
                                                            <tr>
                                                                <input type="hidden" class="form-control"
                                                                    name="detail_account_id[]"
                                                                    value="{{ $row->detail_account_id }}">

                                                                <input type="hidden" class="form-control" name="sno_1[]"
                                                                    value="{{ $row->sno }}">

                                                                <td>{{ $row->sno }}</td>
                                                                <td>
                                                                    <input type="hidden" class="form-control"
                                                                        name="student_id" value="{{ $student_id }}">
                                                                    <input type="text" class="form-control-modern"
                                                                        readonly value="{{ $row->account }}">
                                                                </td>
                                                                <td>
                                                                    <input type="text"
                                                                        class="form-control-modern balance-input"
                                                                        name="balances[]" value="{{ $row->amount }}"
                                                                        @if ($voucher_generated == true && $voucher_no != null) readonly @endif>
                                                                </td>
                                                            </tr>
                                                        @empty
                                                            <tr>
                                                                <td colspan="3" class="text-center py-4">
                                                                    <i class="material-icons-round"
                                                                        style="font-size: 48px; color: var(--gray);">receipt</i>
                                                                    <p class="mt-2">No voucher details available</p>
                                                                </td>
                                                            </tr>
                                                        @endforelse
                                                    </tbody>
                                                    <tfoot>
                                                        <tr>
                                                            <td colspan="2" class="text-right"
                                                                style="font-weight: 600;">Total:</td>
                                                            <td class="voucher-total-modern" id="voucher-total"></td>
                                                        </tr>
                                                    </tfoot>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <input type="hidden" name="student_id" value="{{ $student_id }}">
                            </form>
                        @endif
                    </div>

                    <!-- Step 2: Pending Balances -->
                    <div class="form-section" id="step-2">
                        <h4 class="section-title">
                            <i class="material-icons-round">account_balance</i>
                            Pending Balances
                        </h4>
                        <div class="card-modern">
                            <div class="table-responsive">
                                <table class="table-modern">
                                    <thead>
                                        <tr>
                                            <th>Account</th>
                                            <th style="text-align: end;">Balance</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Fee</td>
                                            <td style="text-align: end; font-weight: 600;">
                                                {{ isset($pb[0]->balance) ? number_format($pb[0]->balance) : '0' }}
                                            </td>
                                        </tr>
                                        <tr class="balance-highlight">
                                            <td><strong>Total</strong></td>
                                            <td style="text-align: end;">
                                                <strong>{{ isset($pb[0]->balance) ? number_format($pb[0]->balance) : '0' }}</strong>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Step 3: Fee Ledger -->
                    <div class="form-section" id="step-3">
                        <h4 class="section-title">
                            <i class="material-icons-round">list_alt</i>
                            Fee Ledger
                        </h4>
                        <div class="card-modern">
                            <div class="table-responsive">
                                <table class="table-modern">
                                    <thead>
                                        <tr>
                                            <th>Trans Date</th>
                                            <th>Trans ID</th>
                                            <th>Voucher</th>
                                            <th>Offer Type</th>
                                            <th>Semester</th>
                                            <th>Narration</th>
                                            <th>Account</th>
                                            <th style="text-align: end;">Dr</th>
                                            <th style="text-align: end;">Cr</th>
                                            <th style="text-align: end;">Balance</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $dr_total = 0;
                                            $cr_total = 0;
                                            $running_balance = 0;
                                        @endphp
                                        @foreach ($merged_data as $data)
                                            @php
                                                $debit = floatval($data->dr);
                                                $credit = floatval($data->cr);
                                                $dr_total += $debit;
                                                $cr_total += $credit;
                                                $running_balance += $debit - $credit;
                                            @endphp
                                            <tr>
                                                <td>{{ isset($data->transaction_date) ? date('d-M-Y', strtotime($data->transaction_date)) : '-' }}
                                                </td>
                                                <td>{{ $data->transaction_id ?? '-' }}</td>
                                                <td>{{ $data->type ?? '-' }}</td>
                                                <td>{{ $data->offer_type ?? '-' }}</td>
                                                <td>{{ $data->semester ?? '-' }}</td>
                                                <td>
                                                    @php
                                                        $description = $data->narration;
                                                        if (str_contains($data->narration, '00:00:00')) {
                                                            if (
                                                                preg_match(
                                                                    '/\d{4}-\d{2}-\d{2}/',
                                                                    $data->narration,
                                                                    $matches,
                                                                )
                                                            ) {
                                                                $formattedDate = \Carbon\Carbon::parse(
                                                                    $matches[0],
                                                                )->format('d-M-Y');
                                                                $description = str_replace(
                                                                    $matches[0] . ' 00:00:00',
                                                                    $formattedDate,
                                                                    $data->narration,
                                                                );
                                                            }
                                                        }
                                                    @endphp
                                                    {{ $description }}
                                                </td>
                                                <td>{{ $data->account ?? '-' }}</td>
                                                <td style="text-align: end;">{{ number_format($debit) }}</td>
                                                <td style="text-align: end;">{{ number_format($credit) }}</td>
                                                <td
                                                    style="text-align: end; font-weight: 600; color: {{ $running_balance >= 0 ? 'var(--success)' : 'var(--danger)' }};">
                                                    {{ number_format($running_balance) }}
                                                </td>
                                            </tr>
                                        @endforeach
                                        @if ($merged_data->count() > 0)
                                            <tr class="balance-highlight">
                                                <td colspan="7"><strong>Total:</strong></td>
                                                <td style="text-align: end;">
                                                    <strong>{{ number_format($dr_total) }}</strong>
                                                </td>
                                                <td style="text-align: end;">
                                                    <strong>{{ number_format($cr_total) }}</strong>
                                                </td>
                                                <td style="text-align: end;">
                                                    <strong>{{ number_format($running_balance) }}</strong>
                                                </td>
                                            </tr>
                                        @else
                                            <tr>
                                                <td colspan="10" class="text-center py-4">
                                                    <i class="material-icons-round"
                                                        style="font-size: 48px; color: var(--gray);">receipt</i>
                                                    <p class="mt-2">No fee ledger records found</p>
                                                </td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Step 4: Vouchers History -->
                    <div class="form-section" id="step-4">
                        <h4 class="section-title">
                            <i class="material-icons-round">history</i>
                            Vouchers History
                        </h4>
                        <div class="card-modern">
                            <div class="table-responsive">
                                <table class="table-modern">
                                    <thead>
                                        <tr>
                                            <th>S.No</th>
                                            <th>Entry Date</th>
                                            <th>Account</th>
                                            <th style="text-align: end;">Amount</th>
                                            <th>Issue Date</th>
                                            <th>Due Date</th>
                                            <th>Entry By</th>
                                            <th>Payment Method</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($voucher_history as $item)
                                            @php
                                                $record = DB::select("SELECT ENTRY_DATE,VOUCHER_NO,SNO,ISSUE_DATE,DUE_DATE,status,
                                                    DETAIL_ACCOUNT_ID,PAYMENT_METHOD,
                                                    (select detail_account_title from detail_chart_of_accounts where detail_account_id=a.detail_account_id)
as Account,
                                                    AMOUNT,
                                                    (select emp_name from employees where emp_id=a.entry_user) as Entry_By,
                                                    Payment_Method
                                                    from student_bank_voucher_detail a
                                                    where student_id='$student_id'
                                                    and voucher_no = '$item->voucher_no'
                                                    order by entry_Date desc,voucher_no desc,sno");
                                                $record = fetchLowercaseResults($record);
                                                $amountTotal = 0;
                                            @endphp

                                            <tr style="background: rgba(0,0,0,0.05);">
                                                <td colspan="9" class="py-3">
                                                    <strong>
                                                        <a class="fee-voucher-badge"
                                                            href="{{ url('/studentcenter/vouchers/' . encrypt($item->voucher_no) . '') }}/Fee"
                                                            target="_blank">
                                                            <i class="material-icons-round"
                                                                style="vertical-align: middle; font-size: 16px;">receipt</i>
                                                            {{ $item->voucher_no }}
                                                        </a>
                                                    </strong>
                                                </td>
                                            </tr>

                                            @foreach ($record as $row)
                                                @if ($item->voucher_no == $row->voucher_no)
                                                    <tr>
                                                        <td>{{ $row->sno }}</td>
                                                        <td>{{ date('d-M-y', strtotime($row->entry_date)) }}</td>
                                                        <td>{{ $row->account }}</td>
                                                        <td style="text-align: end;">{{ number_format($row->amount) }}
                                                        </td>
                                                        @php $amountTotal += $row->amount; @endphp
                                                        <td>{{ date('d-M-y', strtotime($row->issue_date)) }}</td>
                                                        <td>{{ date('d-M-y', strtotime($row->due_date)) }}</td>
                                                        <td>{{ $row->entry_by }}</td>
                                                        <td>{{ $row->payment_method }}</td>
                                                        <td>
                                                            <span
                                                                class="badge-modern {{ $row->status == 'Pending' ? 'badge-warning-modern' : 'badge-success-modern' }}">
                                                                {{ $row->status }}
                                                            </span>
                                                        </td>
                                                    </tr>
                                                @endif
                                            @endforeach

                                            <tr class="balance-highlight">
                                                <td colspan="3"><strong>Voucher Total:</strong></td>
                                                <td style="text-align: end;">
                                                    <strong>{{ number_format($amountTotal) }}</strong>
                                                </td>
                                                <td colspan="5"></td>
                                            </tr>
                                        @endforeach

                                        @if (count($voucher_history) === 0)
                                            <tr>
                                                <td colspan="9" class="text-center py-4">
                                                    <i class="material-icons-round"
                                                        style="font-size: 48px; color: var(--gray);">history</i>
                                                    <p class="mt-2">No voucher history found</p>
                                                </td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="action-buttons">
                    <button type="button" class="btn-outline-modern" id="prev-btn">
                        <i class="material-icons-round">arrow_back</i>
                        Previous
                    </button>
                    <button type="button" class="btn-outline-modern" id="next-btn">
                        Next
                        <i class="material-icons-round">arrow_forward</i>
                    </button>
                </div>
            </div>
        @endif
    </div>

    <!-- Tax Modal -->
    <div class="modal fade" id="taxModal" tabindex="-1" role="dialog" aria-labelledby="taxModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header"
                    style="background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); color: white;">
                    <h5 class="modal-title">
                        <i class="material-icons-round" style="vertical-align: middle; margin-right: 8px;">calculate</i>
                        Calculate Tax
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"
                        style="color: white;">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="taxForm">
                        @csrf
                        <input type="hidden" name="student_id_tax" id="student_id_tax"
                            value="{{ isset($student_id) ? $student_id : '' }}">
                        <div class="form-group-modern">
                            <label for="total_amount" class="form-label-modern">Total Amount</label>
                            <input type="number" class="form-control-modern" id="total_amount" name="total_amount"
                                required>
                        </div>
                    </form>
                    <div id="result" class="mt-3"></div>

                    <div class="card-modern mt-4">
                        <h6 class="card-title-modern">
                            <i class="material-icons-round">summarize</i>
                            Tax Summary
                        </h6>
                        <div class="table-responsive">
                            <table class="table-modern">
                                <thead>
                                    <tr>
                                        <th>From Date</th>
                                        <th>To Date</th>
                                        <th style="text-align: end;">Dr</th>
                                        <th style="text-align: end;">Cr</th>
                                        <th style="text-align: end;">Payable Tax</th>
                                        <th style="text-align: end;">Paid Tax</th>
                                        <th style="text-align: end;">Difference</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>{{ isset($start) ? date('d-M-Y', strtotime($start)) : '' }}</td>
                                        <td>{{ isset($end) ? date('d-M-Y', strtotime($end)) : '' }}</td>
                                        <td style="text-align: end;">
                                            {{ isset($get_dr_sum) ? ($get_dr_sum != 0 ? number_format($get_dr_sum) : '') : '' }}
                                        </td>
                                        <td style="text-align: end;">
                                            {{ isset($get_cr_sum) ? ($get_cr_sum != 0 ? number_format($get_cr_sum) : '') : '' }}
                                        </td>
                                        <td style="text-align: end;">
                                            {{ isset($payable_tax) ? ($payable_tax != 0 ? $payable_tax : '') : '' }}</td>
                                        <td style="text-align: end;">
                                            {{ isset($paid_tax) ? ($paid_tax != 0 ? $paid_tax : '') : '' }}</td>
                                        <td
                                            style="text-align: end; font-weight: 600; color: {{ ($difference ?? 0) >= 0 ? 'var(--success)' : 'var(--danger)' }};">
                                            {{ isset($difference) ? ($difference != 0 ? $difference : '') : '' }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-outline-modern" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <!-- External Script Libraries -->
    <script src="{{ asset('public/assets/node_modules/wizard/jquery.steps.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/wizard/jquery.validate.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/sweetalert2/dist/sweetalert2.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/dropify/dist/js/dropify.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/inputmask/dist/min/jquery.inputmask.bundle.min.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <script>
        // Initialize AOS
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true
        });

        // Wizard Navigation System
        let currentStep = 1;
        const totalSteps = 4;

        function showStep(step) {
            // Hide all form sections
            document.querySelectorAll('.form-section').forEach(section => {
                section.style.display = 'none';
                section.classList.remove('active');
            });

            // Show current step
            const currentSection = document.getElementById(`step-${step}`);
            if (currentSection) {
                currentSection.style.display = 'block';
                setTimeout(() => {
                    currentSection.classList.add('active');
                }, 50);
            }

            // Update step indicators
            document.querySelectorAll('.step-item').forEach((item, index) => {
                item.classList.remove('active', 'done');
                if (index + 1 < step) {
                    item.classList.add('done');
                } else if (index + 1 === step) {
                    item.classList.add('active');
                }
            });

            // Update navigation buttons
            const prevBtn = document.getElementById('prev-btn');
            const nextBtn = document.getElementById('next-btn');

            if (prevBtn) prevBtn.style.display = step === 1 ? 'none' : 'flex';
            if (nextBtn) nextBtn.style.display = step === totalSteps ? 'none' : 'flex';
        }

        // Navigation event listeners
        document.getElementById('next-btn')?.addEventListener('click', function() {
            if (currentStep < totalSteps) {
                currentStep++;
                showStep(currentStep);
            }
        });

        document.getElementById('prev-btn')?.addEventListener('click', function() {
            if (currentStep > 1) {
                currentStep--;
                showStep(currentStep);
            }
        });

        // Step click navigation
        document.querySelectorAll('.step-item').forEach((item, index) => {
            item.addEventListener('click', function() {
                currentStep = index + 1;
                showStep(currentStep);
            });
        });

        // Initialize first step
        showStep(1);

        // Voucher total calculation
        $(document).ready(function() {
            function updateTotal() {
                let total = 0;
                $('.balance-input').each(function() {
                    const value = parseFloat($(this).val());
                    if (!isNaN(value)) {
                        total += value;
                    }
                });
                $('#voucher-total').text(total.toLocaleString());
            }

            $(document).on('input', '.balance-input', function() {
                updateTotal();
            });

            updateTotal();
        });

        // Tax calculation
        $(document).ready(function() {
            $('#total_amount').on('keypress', function(e) {
                if (e.which === 13) {
                    e.preventDefault();

                    const formData = {
                        _token: $('input[name="_token"]').val(),
                        student_id: $('#student_id_tax').val(),
                        total_amount: $('#total_amount').val()
                    };

                    $.ajax({
                        url: "{{ route('calculate.tax') }}",
                        method: "POST",
                        data: formData,
                        success: function(response) {
                            $('#result').html(`
                                <div class="alert alert-success">
                                    <i class="material-icons-round" style="vertical-align: middle; margin-right: 8px;">check_circle</i>
                                    <strong>Find Amount:</strong> ${response.find_amount} |
                                    <strong>Current Tax:</strong> ${response.current_tax}
                                </div>
                            `);
                        },
                        error: function(error) {
                            console.error(error);
                            $('#result').html(
                                '<div class="alert alert-danger">An error occurred. Please try again.</div>'
                            );
                        }
                    });
                }
            });
        });

        // Show/hide profile data based on conditions
        @if (isset($show_all_view))
            @if ($show_all_view == true)
                document.addEventListener('DOMContentLoaded', function() {
                    document.querySelector('.t-Body-title').style.display = 'block';
                    document.querySelector('.profiledata').style.display = 'block';
                });
            @endif
        @endif
    </script>
@endsection
