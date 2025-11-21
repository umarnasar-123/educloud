@extends('layout.main')
@section('title', 'Edit Student Concession')

@section('main')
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

        .requiredstarcolor {
            color: var(--danger);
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

        .profile-info {
            flex: 1;
        }

        .student-name {
            font-size: 1.8rem;
            font-weight: 600;
            margin: 0 0 8px 0;
            color: white;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .student-details {
            font-size: 1rem;
            opacity: 0.9;
            margin: 0;
            line-height: 1.5;
        }

        /* Concession Form Card */
        .concession-card {
            background: white;
            border-radius: 16px;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            margin-bottom: 30px;
            transition: var(--transition);
            border-left: 4px solid var(--warning);
        }

        .concession-card:hover {
            box-shadow: var(--shadow-xl);
            transform: translateY(-2px);
        }

        .card-header-modern {
            background: linear-gradient(135deg, var(--warning) 0%, #e67e22 100%);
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

        .concession-card:hover .card-header-modern::before {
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

        .concession-card:hover .card-header-icon {
            transform: rotate(10deg) scale(1.1);
            background: rgba(255, 255, 255, 0.3);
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

        /* Form Controls */
        .form-control-modern {
            border: 2px solid #e9ecef;
            border-radius: 8px;
            padding: 12px 15px;
            transition: var(--transition);
            font-size: 0.9rem;
            width: 100%;
            background: white;
        }

        .form-control-modern:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
            outline: none;
            transform: translateY(-2px);
        }

        .form-control-modern[readonly] {
            background-color: #f8f9fa;
            color: var(--gray);
            cursor: not-allowed;
        }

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

        .input-hint {
            font-size: 0.75rem;
            color: var(--gray);
            margin-top: 5px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        /* Buttons */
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
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(67, 97, 238, 0.3);
        }

        .btn-success-modern {
            background: linear-gradient(135deg, var(--success) 0%, #00a8cc 100%);
        }

        .btn-success-modern:hover {
            background: linear-gradient(135deg, #00a8cc 0%, var(--success) 100%);
        }

        .btn-info-modern {
            background: linear-gradient(135deg, var(--primary-light) 0%, #4cc9f0 100%);
        }

        .btn-info-modern:hover {
            background: linear-gradient(135deg, #4cc9f0 0%, var(--primary-light) 100%);
        }

        .btn-outline-modern {
            background: transparent;
            border: 2px solid var(--gray);
            color: var(--gray);
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 500;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-outline-modern:hover {
            background: var(--gray);
            color: white;
            transform: translateY(-2px);
        }

        /* Alert Styles */
        .alert-modern {
            background: linear-gradient(135deg, var(--primary-light) 0%, #4cc9f0 100%);
            color: white;
            padding: 15px 20px;
            border-radius: 12px;
            margin: 20px 0;
            border: none;
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: var(--shadow-sm);
        }

        .alert-modern.success {
            background: linear-gradient(135deg, var(--success) 0%, #00a8cc 100%);
        }

        .alert-modern.danger {
            background: linear-gradient(135deg, var(--danger) 0%, #c53030 100%);
        }

        /* Form Grid */
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }

        .form-grid-compact {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }

        /* Transaction Info */
        .transaction-info {
            background: linear-gradient(135deg, #f8f9ff 0%, #f0f2ff 100%);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 25px;
            border-left: 4px solid var(--primary);
        }

        .transaction-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }

        .detail-item {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .detail-label {
            font-size: 0.8rem;
            color: var(--gray);
            font-weight: 500;
        }

        .detail-value {
            font-size: 0.9rem;
            color: var(--dark);
            font-weight: 600;
        }

        /* Animations */
        @keyframes shimmer {
            0% {
                transform: rotate(45deg) translateX(-100%);
            }
            100% {
                transform: rotate(45deg) translateX(100%);
            }
        }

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

        /* Responsive */
        @media (max-width: 768px) {
            .form-grid,
            .form-grid-compact {
                grid-template-columns: 1fr;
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
        }
    </style>

    <div class="container-fluid py-4">
        <!-- Modern Header -->
        <div class="modern-header">
            <div class="header-content">
                <div class="page-title-section">
                    <h4>Edit Student Concession</h4>
                    <p class="page-subtitle">Update concession details for student</p>
                </div>
                <div class="breadcrumb-section">
                    <nav class="modern-breadcrumb">
                        <a href="{{ route('dashboard') }}" class="breadcrumb-item">
                            <i class="material-icons-round">home</i>
                            <span>Home</span>
                        </a>
                        <span class="breadcrumb-separator">/</span>
                        <a href="{{ url()->previous() }}" class="breadcrumb-item">Student Concession</a>
                        <span class="breadcrumb-separator">/</span>
                        <span class="breadcrumb-item active">Edit Concession</span>
                    </nav>
                </div>
            </div>
        </div>

        <!-- Alerts -->
        <div class="row">
            <div class="col-12">
                <div class="alert-modern">
                    <i class="material-icons-round">info</i>
                    Press "Unlock Fields" button if you want to enter Concession Percentage
                </div>

                @if (session()->has('status'))
                    <div class="alert-modern success">
                        <i class="material-icons-round">check_circle</i>
                        {{ session()->get('status') }}
                    </div>
                @endif

                @if (session()->has('errors'))
                    <div class="alert-modern danger">
                        <i class="material-icons-round">error</i>
                        {{ session()->get('errors') }}
                    </div>
                @endif
            </div>
        </div>

        <!-- Student Profile Information -->
        @php
            // Get student data for display
            $student_data = DB::table('students_enrollment')->where('student_id', $fee->student_id)->first();
$student_data = fetchLowercaseResults($student_data);

            if ($student_data) {
                $class_data = DB::table('main_class_codes')
                    ->where('class_code_id', $student_data->class_code_id)
                    ->first();
$class_data = fetchLowercaseResults($class_data);

                $semester_data = $class_data ? DB::table('semesters')->where('semester_id', $class_data->semester_id)->first() : null;
                $project_data = $class_data ? DB::table('projects')->where('project_id', $class_data->project_id)->first() : null;

$semester_data = fetchLowercaseResults($semester_data);
$project_data = fetchLowercaseResults($project_data);


            }
        @endphp

        @if($student_data)
        <div class="profile-card">
            <div class="profile-header">
                <div class="profile-content">
                    <div class="profile-info">
                        <h1 class="student-name">
                            {{ $student_data->student_name }}
                            @if ($student_data->gender == 'Male')
                                S/O {{ $student_data->father_name }}
                            @elseif($student_data->gender == 'Female')
                                D/O {{ $student_data->father_name }}
                            @endif
                        </h1>
                        <p class="student-details">
                            <strong>
                                {{ $class_data->class_code ?? 'N/A' }}
                                @if ($semester_data)
                                    ({{ $semester_data->semester_name }})
                                @endif
                                - {{ $class_data->class_code_id ?? 'N/A' }} -
                                {{ $project_data->project ?? 'N/A' }}
                            </strong><br>
                            {{ $student_data->admission_status ?? 'N/A' }}
                            ({{ $student_data->status ?? 'N/A' }})
                        </p>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Transaction Information -->
        <div class="transaction-info">
            <h5 style="margin-bottom: 15px; color: var(--dark); display: flex; align-items: center; gap: 8px;">
                <i class="material-icons-round">receipt</i>
                Transaction Information
            </h5>
            <div class="transaction-details">
                <div class="detail-item">
                    <span class="detail-label">Transaction ID</span>
                    <span class="detail-value">{{ $fee->transaction_id }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Student ID</span>
                    <span class="detail-value">{{ $fee->student_id }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Current CR Amount</span>
                    <span class="detail-value" style="color: var(--success);">₹{{ number_format($fee->cr) }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Semester</span>
                    <span class="detail-value">{{ $fee->semester_name ?? 'N/A' }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Concession Date</span>
                    <span class="detail-value">{{ date('d-M-Y', strtotime($fee->con_date)) }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Entry Date</span>
                    <span class="detail-value">{{ date('d-M-Y', strtotime($fee->entry_date)) }}</span>
                </div>
            </div>
        </div>

        <!-- Concession Form -->
        <div class="concession-card">
            <div class="card-header-modern">
                <div class="card-header-content">
                    <div class="card-header-icon">
                        <i class="material-icons-round">edit</i>
                    </div>
                    <div>
                        <h3 class="card-title-modern">Edit Concession Details</h3>
                        <p class="card-subtitle-modern">Update concession information and amounts</p>
                    </div>
                </div>
            </div>

            <div class="card-body-modern">
                <form action="{{ route('student_fees.update', $fee->transaction_id) }}" method="POST" id="concessionForm">
                    @csrf
                    
                    <input type="hidden" name="student_id" value="{{ $fee->student_id }}">

                    <!-- Basic Information -->
                    <div class="form-grid">
                        <div class="form-group-modern">
                            <label for="concession_date" class="form-label-modern">
                                Concession Date <span class="requiredstarcolor">*</span>
                            </label>
                            <input type="date" 
                                   id="concession_date" 
                                   name="concession_date" 
                                   value="{{ date('Y-m-d', strtotime($fee->con_date)) }}" 
                                   class="form-control-modern" 
                                   required>
                        </div>

                        <div class="form-group-modern">
                            <label for="narration" class="form-label-modern">
                                Narration <span class="requiredstarcolor">*</span>
                            </label>
                            <input type="text" 
                                   id="narration" 
                                   name="narration" 
                                   value="{{ $fee->narration }}" 
                                   class="form-control-modern" 
                                   required
                                   placeholder="Enter transaction narration">
                        </div>
                    </div>

                    @if ($fee->con_percent)
                        <!-- Percentage-based Concession -->
                        <input type="hidden" name="semester_id" value="{{ $fee->semester_id }}">

                        <div style="background: linear-gradient(135deg, #f0f9ff 0%, #e6f7ff 100%); padding: 20px; border-radius: 12px; margin-bottom: 25px; border-left: 4px solid var(--primary-light);">
                            <h5 style="color: var(--primary); margin-bottom: 20px; display: flex; align-items: center; gap: 8px;">
                                <i class="material-icons-round">calculate</i>
                                Concession Calculation
                            </h5>
                            
                            <div class="form-grid-compact">
                                <div class="form-group-modern">
                                    <label for="con_percent" class="form-label-modern">
                                        Concession % <span class="requiredstarcolor">*</span>
                                    </label>
                                    <input type="number" 
                                           id="con_percent" 
                                           name="con_percent" 
                                           value="{{ $fee->con_percent }}" 
                                           class="form-control-modern" 
                                           required
                                           min="0"
                                           max="100"
                                           step="0.01"
                                           placeholder="Enter %">
                                    <div class="input-hint">
                                        <i class="material-icons-round" style="font-size: 14px;">keyboard_return</i>
                                        Press Enter after entering percentage
                                    </div>
                                </div>

                                <div class="form-group-modern">
                                    <label for="tax" class="form-label-modern">Tax Amount</label>
                                    <input type="number" 
                                           id="tax" 
                                           name="tax" 
                                           value="{{ $fee->tax ?? '' }}" 
                                           class="form-control-modern" 
                                           readonly
                                           placeholder="Auto-calculated">
                                </div>

                                <div class="form-group-modern">
                                    <label for="tution_fee" class="form-label-modern">Tuition Fee</label>
                                    <input type="number" 
                                           id="tution_fee" 
                                           name="tution_fee" 
                                           value="{{ $fee->tution_fee ?? '' }}" 
                                           class="form-control-modern" 
                                           readonly
                                           placeholder="Auto-calculated">
                                </div>

                                <div class="form-group-modern">
                                    <label for="credit" class="form-label-modern">
                                        Credit Amount <span class="requiredstarcolor">*</span>
                                    </label>
                                    <input type="number" 
                                           id="credit" 
                                           name="credit" 
                                           value="{{ $fee->cr }}" 
                                           class="form-control-modern" 
                                           required
                                           readonly
                                           placeholder="Auto-calculated">
                                </div>

                                <div class="form-group-modern">
                                    <label for="tot_concession" class="form-label-modern">
                                        Total Concession <span class="requiredstarcolor">*</span>
                                    </label>
                                    <input type="number" 
                                           id="tot_concession" 
                                           name="tot_concession" 
                                           value="{{ $fee->tot_concession ?? '' }}" 
                                           class="form-control-modern" 
                                           required
                                           readonly
                                           placeholder="Auto-calculated">
                                </div>

                                <div class="form-group-modern" style="display: flex;align-items: center;margin-bottom: 32px;">
                                    <button type="button" id="resetBtn" class="btn-modern">
                                        <i class="material-icons-round">lock_open</i>
                                        Unlock Fields
                                    </button>
                                </div>
                            </div>
                        </div>
                    @else
                        <!-- Direct CR Amount -->
                        <div class="form-group-modern">
                            <label for="cr" class="form-label-modern">
                                CR Amount <span class="requiredstarcolor">*</span>
                            </label>
                            <input type="number" 
                                   id="cr" 
                                   name="cr" 
                                   value="{{ $fee->cr }}" 
                                   class="form-control-modern" 
                                   required
                                   min="0"
                                   step="0.01"
                                   placeholder="Enter CR amount">
                        </div>
                    @endif

                    <!-- Action Buttons -->
                    <div class="row" style="margin-top: 30px;">
                        <div class="col-md-6">
                            <a href="{{ url()->previous() }}" class="btn-outline-modern">
                                <i class="material-icons-round">arrow_back</i>
                                Back to List
                            </a>
                        </div>
                        <div class="col-md-6 text-right">
                            <button type="submit" class="btn-modern btn-success-modern">
                                <i class="material-icons-round">save</i>
                                Update Concession
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        @if (!empty($fee->con_percent))
            var studentLedgerData = @json($fee_ledger_list);
        @endif

        function parseDate(dateStr) {
            const dateOnly = dateStr.split(' ')[0];
            return new Date(dateOnly);
        }

        function isSameDate(date1, date2) {
            return date1.toDateString() === date2.toDateString();
        }

        function findLatestDR(concessionDate, semesterId, studentId) {
            const targetDate = parseDate(concessionDate);
            const filteredTransactions = studentLedgerData.filter(transaction => {
                const transactionDate = parseDate(transaction.transaction_date);
                return transaction.semester_id == semesterId &&
                    isSameDate(transactionDate, targetDate);
            });

            if (filteredTransactions.length === 0) return null;

            const transactionsWithDR = filteredTransactions.filter(t => t.dr > 0);
            if (transactionsWithDR.length === 0) return null;

            transactionsWithDR.sort((a, b) => {
                const dateA = parseDate(a.transaction_date);
                const dateB = parseDate(b.transaction_date);
                return dateB - dateA;
            });

            return parseFloat(transactionsWithDR[0].dr);
        }

        function calculateConcessionByPercentage(latestDR, conPer) {
            const credit = Math.round((latestDR * conPer) / 100);
            return parseFloat(credit);
        }

        function calculateTaxOnCR(cr, taxConcessionRate) {
            const tax = Math.round((cr * taxConcessionRate) / 100);
            return parseFloat(tax);
        }

        function setInputsReadonly() {
            const readonlyInputs = ['tax', 'tution_fee', 'credit', 'tot_concession', 'con_percent'];
            readonlyInputs.forEach(inputName => {
                const input = document.querySelector(`input[name="${inputName}"]`);
                if (input) {
                    input.setAttribute('readonly', 'true');
                    input.style.backgroundColor = '#f8f9fa';
                }
            });
        }

        function resetForm() {
            const readonlyInputNames = ['tax', 'tution_fee', 'credit', 'tot_concession'];
            readonlyInputNames.forEach(inputName => {
                const input = document.querySelector(`input[name="${inputName}"]`);
                if (input) {
                    input.removeAttribute('readonly');
                    input.value = '';
                    input.style.backgroundColor = '';
                }
            });
            
            const conPercentInput = document.querySelector('input[name="con_percent"]');
            if (conPercentInput) {
                conPercentInput.removeAttribute('readonly');
                conPercentInput.style.backgroundColor = '';
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            const conPercentInput = document.querySelector('input[name="con_percent"]');
            if (conPercentInput) {
                conPercentInput.addEventListener('keydown', function(e) {
                    if (e.key === 'Enter') {
                        e.preventDefault();

                        const concessionDate = document.querySelector('input[name="concession_date"]').value;
                        const semesterId = document.querySelector('input[name="semester_id"]').value;
                        const studentId = document.querySelector('input[name="student_id"]').value;
                        const conPer = document.querySelector('input[name="con_percent"]').value;
                        const taxConcessionRate = 5;

                        if (!concessionDate || !semesterId || !studentId || !conPer) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Missing Information',
                                text: 'Please fill in all the required fields',
                                confirmButtonColor: 'var(--primary)'
                            });
                            return;
                        }

                        const latestDR = findLatestDR(concessionDate, semesterId, studentId);

                        if (latestDR === null || latestDR === 0) {
                            Swal.fire({
                                icon: 'error',
                                title: 'No Data Found',
                                text: 'No transaction data found for the selected date',
                                confirmButtonColor: 'var(--primary)'
                            });
                            return;
                        }

                        if (conPer <= 0 || conPer > 100) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Invalid Percentage',
                                text: 'Please enter a valid percentage between 1 and 100',
                                confirmButtonColor: 'var(--primary)'
                            });
                            return;
                        }

                        const cr = calculateConcessionByPercentage(latestDR, conPer);
                        const tax = calculateTaxOnCR(cr, taxConcessionRate);
                        const totalConcession = tax + cr;

                        if (cr <= 0 || tax < 0 || totalConcession <= 0) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Calculation Error',
                                text: 'The calculated values are invalid',
                                confirmButtonColor: 'var(--primary)'
                            });
                            return;
                        }

                        document.querySelector('input[name="tution_fee"]').value = latestDR;
                        document.querySelector('input[name="credit"]').value = cr;
                        document.querySelector('input[name="tax"]').value = tax;
                        document.querySelector('input[name="tot_concession"]').value = totalConcession;

                        Swal.fire({
                            icon: 'success',
                            title: 'Calculation Complete',
                            text: 'Concession calculated successfully',
                            confirmButtonColor: 'var(--success)',
                            timer: 3000
                        });
                        
                        setInputsReadonly();
                    }
                });

                document.getElementById('resetBtn').addEventListener('click', function() {
                    resetForm();
                    Swal.fire({
                        icon: 'success',
                        title: 'Form Reset',
                        text: 'Fields are now editable',
                        confirmButtonColor: 'var(--success)',
                        timer: 2000
                    });
                });

                // Auto calculation on page load
                setTimeout(function() {
                    conPercentInput.focus();
                    const event = new KeyboardEvent('keydown', {
                        key: 'Enter',
                        keyCode: 13,
                        which: 13,
                        bubbles: true
                    });
                    conPercentInput.dispatchEvent(event);
                }, 500);
            }

            @if (!empty($fee->con_percent))
                setInputsReadonly();
            @endif
        });
    </script>
@endsection