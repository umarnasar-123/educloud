@extends('layout.main')
@section('title', 'Batch Wise Fee Package Details')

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
            --dark-blue: #16365c;
            --teal: #00C292;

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

        /* Modern Cards */
        .modern-card {
            background: white;
            border-radius: 16px;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            margin-bottom: 30px;
            transition: var(--transition);
            transform: translateY(0);
        }

        .modern-card:hover {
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

        .modern-card:hover .card-header-modern::before {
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

        .modern-card:hover .card-header-icon {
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

        /* Upload Section */
        .upload-section-modern {
            background: #f8f9ff;
            border: 2px dashed var(--primary-light);
            border-radius: 12px;
            padding: 25px;
            transition: var(--transition);
        }

        .upload-section-modern:hover {
            border-color: var(--primary);
            background: #f0f2ff;
        }

        .file-upload-modern {
            position: relative;
            overflow: hidden;
        }

        .file-input-modern {
            position: absolute;
            left: -9999px;
            opacity: 0;
        }

        .file-label-modern {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--primary);
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            cursor: pointer;
            transition: var(--transition);
            font-weight: 500;
        }

        .file-label-modern:hover {
            background: var(--secondary);
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        /* Attachments Styles */
        .attachments-container {
            background: white;
            border: 1px solid #e9ecef;
            border-radius: 12px;
            padding: 20px;
        }

        .attachments-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 15px;
        }

        .attachment-card {
            background: white;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            padding: 15px;
            text-align: center;
            transition: var(--transition);
        }

        .attachment-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-sm);
            border-color: var(--primary-light);
        }

        .attachment-preview {
            margin-bottom: 10px;
        }

        .attachment-link {
            text-decoration: none;
            transition: var(--transition);
        }

        .attachment-link:hover {
            transform: scale(1.1);
        }

        .attachment-info {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .attachment-name {
            font-size: 0.8rem;
            font-weight: 500;
            color: var(--dark);
            word-break: break-all;
        }

        .attachment-type {
            font-size: 0.75rem;
            color: var(--gray);
            background: #f8f9fa;
            padding: 2px 6px;
            border-radius: 4px;
            display: inline-block;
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

        /* Form Controls */
        .form-control-modern {
            border: 2px solid #e9ecef;
            border-radius: 8px;
            padding: 8px 12px;
            transition: var(--transition);
            font-size: 0.85rem;
            width: 100%;
            background: white;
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

        /* Buttons */
        .btn-modern {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            border: none;
            color: white;
            padding: 10px 20px;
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

        .btn-success-modern {
            background: linear-gradient(135deg, var(--success) 0%, #00a8cc 100%);
        }

        .btn-success-modern:hover {
            background: linear-gradient(135deg, #00a8cc 0%, var(--success) 100%);
        }

        .btn-danger-modern {
            background: linear-gradient(135deg, var(--danger) 0%, #c53030 100%);
        }

        .btn-danger-modern:hover {
            background: linear-gradient(135deg, #c53030 0%, var(--danger) 100%);
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            justify-content: flex-start;
            gap: 15px;
            padding: 20px 0;
            position: relative;
            overflow: hidden;
        }

        /* Loading Animation */
        .showloader {
            display: block !important;
        }

        .loader-container2 {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 9999;
        }

        .loader2 {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            border: 10px solid #f3f3f3;
            border-top: 10px solid var(--primary);
            border-radius: 50%;
            width: 80px;
            height: 80px;
            animation: spin 2s linear infinite;
            box-shadow: 0 5px 10px rgba(67, 97, 238, 0.3);
            transition: 2s;
        }

        @keyframes spin {
            0% {
                transform: translate(-50%, -50%) rotate(0deg);
            }

            100% {
                transform: translate(-50%, -50%) rotate(360deg);
            }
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

        /* Alert Styles */
        .alert-modern {
            border-radius: 12px;
            border: none;
            padding: 15px 20px;
            margin-bottom: 20px;
            animation: fadeInUp 0.6s ease-out;
            box-shadow: var(--shadow-sm);
        }

        .alert-success-modern {
            background: linear-gradient(135deg, var(--success) 0%, #00a8cc 100%);
            color: white;
        }

        .alert-danger-modern {
            background: linear-gradient(135deg, var(--danger) 0%, #c53030 100%);
            color: white;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .modern-header {
                padding: 20px;
            }

            .card-body-modern {
                padding: 20px;
            }

            .action-buttons {
                flex-direction: column;
                align-items: stretch;
            }

            .attachments-grid {
                grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
                gap: 10px;
            }

            .table-responsive-modern {
                font-size: 0.8rem;
            }
        }

        @media (max-width: 576px) {
            .modern-header {
                padding: 15px;
            }

            .card-body-modern {
                padding: 15px;
            }

            .attachments-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .attachment-card {
                padding: 10px;
            }
        }

        /* Checkbox Styles */
        .largerCheckbox {
            width: 18px;
            height: 18px;
            cursor: pointer;
            transition: all 0.3s ease;
            border-radius: 4px;
        }

        .largerCheckbox:checked {
            background-color: var(--primary);
            border-color: var(--primary);
            transform: scale(1.1);
        }

        /* Table Footer */
        .table-footer-modern {
            background: linear-gradient(135deg, var(--dark-blue) 0%, #1a1a2e 100%);
            color: white;
            font-weight: 600;
        }

        .table-footer-modern td {
            border: none !important;
            padding: 15px 12px;
        }

        /* Text Utilities */
        .text-nowrap {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
    </style>

    <!-- Loading Animation -->
    <div id="loader" class="loader-container2">
        <div class="loader2"></div>
    </div>

    <!-- Modern Header Section -->
    <div class="modern-header" data-aos="fade-down">
        <div class="header-content">
            <div class="page-title-section">
                <h4>Batch Wise Fee Package Details</h4>
                <p class="page-subtitle">Manage fee packages and attachments for student batches</p>
            </div>
            <div class="breadcrumb-section">
                <nav class="modern-breadcrumb">
                    <a href="#" class="breadcrumb-item">
                        <i class="material-icons-round">home</i>
                        <span>Accounts</span>
                    </a>
                    <span class="breadcrumb-separator">/</span>
                    <span class="breadcrumb-item active">Batch Wise Fee Package Details</span>
                </nav>
            </div>
        </div>
    </div>

    <!-- Alert Messages -->
    <div class="row">
        <div class="col-12">
            @if (session()->has('status'))
                <div class="alert-modern alert-success-modern" data-aos="fade-down">
                    <i class="material-icons-round" style="vertical-align: middle; margin-right: 8px;">check_circle</i>
                    {{ session()->get('status') }}
                </div>
            @endif

            @if (session()->has('errors'))
                <div class="alert-modern alert-danger-modern" data-aos="fade-down">
                    <i class="material-icons-round" style="vertical-align: middle; margin-right: 8px;">error</i>
                    {{ session()->get('errors') }}
                </div>
            @endif
        </div>
    </div>

    <!-- Upload Fee Package Attachment Card -->
    <div class="modern-card" data-aos="fade-up">
        <div class="card-header-modern">
            <div class="card-header-content">
                <div class="card-header-icon">
                    <i class="material-icons-round">cloud_upload</i>
                </div>
                <div>
                    <h3 class="card-title-modern">Upload Fee Package Attachment</h3>
                    <p class="card-subtitle-modern">Attach fee package documents for this batch</p>
                </div>
            </div>
        </div>

        <div class="card-body-modern">
            @if (session()->has('status_2'))
                <div class="alert-modern alert-success-modern">
                    <i class="material-icons-round" style="vertical-align: middle; margin-right: 8px;">check_circle</i>
                    {{ session()->get('status_2') }}
                </div>
            @endif

            <div class="row">
                <div class="col-md-6">
                    <div class="upload-section-modern">
                        <form action="{{ route('submit-fee-package-attachment') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="class_code_id" value="{{ $classCodeId }}">
                            
                            <div class="file-upload-modern">
                                <input type="file" name="class_code_file[]" multiple 
                                       accept="image/png, image/jpeg, application/pdf" 
                                       class="file-input-modern" id="file-upload">
                                <label for="file-upload" class="file-label-modern">
                                    <i class="material-icons-round">cloud_upload</i>
                                    <span>Choose Fee Package Files</span>
                                </label>
                            </div>
                            
                            <button type="submit" class="btn-modern mt-3">
                                <i class="material-icons-round">send</i>
                                Submit Attachment
                            </button>
                        </form>
                    </div>
                </div>

                <div class="col-md-6">
                    @php
                        if (isset($classCodeId)) {
                            $std_attachments_get = DB::table('CLASS_CODE_ATTACHMENT')
                                ->where('class_code_id', $classCodeId)
                                ->first();
                        }
                    @endphp

                    @if (isset($std_attachments_get->class_code_file) && isset($std_attachments_get))
                        @php
                            $attachments = json_decode($std_attachments_get->class_code_file);
                        @endphp
                        
                        <div class="attachments-container">
                            <h5 class="mb-3" style="color: var(--dark);">
                                <i class="material-icons-round" style="vertical-align: middle;">attachment</i>
                                Existing Attachments ({{ count($attachments) }})
                            </h5>
                            
                            <div class="attachments-grid">
                                @foreach ($attachments as $item)
                                    @php
                                        $extension = explode('.', $item);
                                        $isPdf = strcmp($extension[1], 'pdf') !== 0 ? false : true;
                                    @endphp
                                    
                                    <div class="attachment-card">
                                        <div class="attachment-preview">
                                            <a href="{{ url('/') . '/public/students/batches/'. $item }}" 
                                               target="_blank" class="attachment-link">
                                                @if (!$isPdf)
                                                    <i class='material-icons-round' 
                                                       style='font-size: 48px; color: var(--primary);'>image</i>
                                                @else
                                                    <i class='material-icons-round' 
                                                       style='font-size: 48px; color: var(--danger);'>picture_as_pdf</i>
                                                @endif
                                            </a>
                                        </div>
                                        <div class="attachment-info">
                                            <span class="attachment-name">{{ $item }}</span>
                                            <span class="attachment-type">{{ $isPdf ? 'PDF' : 'IMAGE' }}</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <div class="no-attachments text-center py-5">
                            <i class="material-icons-round" 
                               style="font-size: 64px; color: var(--gray); opacity: 0.5;">folder_open</i>
                            <p style="color: var(--gray); margin: 15px 0 0 0;">No attachments found</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Fee Package Details Card -->
    <div class="modern-card" data-aos="fade-up">
        <div class="card-header-modern">
            <div class="card-header-content">
                <div class="card-header-icon">
                    <i class="material-icons-round">receipt_long</i>
                </div>
                <div>
                    <h3 class="card-title-modern">Fee Package Details</h3>
                    <p class="card-subtitle-modern">Manage installment details and fee structure</p>
                </div>
            </div>
        </div>

        <div class="card-body-modern">
            <div class="table-responsive">
                <table class="table-modern">
                    <thead>
                        <tr>
                            <th style="width: 45px;" class="text-nowrap text-center">
                                <input type="checkbox" id="select-all" class="largerCheckbox">
                            </th>
                            <th class="text-nowrap">Semester</th>
                            <th class="text-nowrap">Inst No.</th>
                            <th class="text-nowrap">Month</th>
                            <th class="text-nowrap">Detail Account</th>
                            <th class="text-nowrap">Amount</th>
                            <th class="text-nowrap">Per Course Fee</th>
                            <th class="text-nowrap">Per CrHr Fee</th>
                            <th class="text-nowrap">Tution Fee</th>
                            <th class="text-nowrap">Semester Charges</th>
                            <th class="text-nowrap">Exam Fee</th>
                            <th class="text-nowrap">CrHr Flag</th>
                        </tr>
                    </thead>
                    
                    @php
                        $total_amount = 0;
                        $total_course_fee = 0;
                        $total_crhr_fee = 0;
                        $total_tution_fee = 0;
                    @endphp

                    <tbody id="transaction-body">
                        @foreach ($package_details_by_id as $key => $value)
                            <tr data-rowid="{{ $value->id }}" data-aos="fade-up" data-aos-delay="{{ $key * 50 }}">
                                <td class="text-center">
                                    <input type="checkbox" class="row-checkbox largerCheckbox">
                                </td>
                                <td style="display: none;">
                                    <input type="hidden" name="class_code_id[]" value="{{ $value->class_code_id }}">
                                    <input type="hidden" name="row_id[]" value="{{ $value->id }}">
                                </td>
                                <td>
                                    <select class="form-control-modern text-nowrap" name="semester_id[]">
                                        @foreach ($semesters as $semester)
                                            <option value="{{ $semester->semester_id }}"
                                                {{ $semester->semester_id == $value->semester_id ? 'selected' : '' }}>
                                                {{ $semester->semester_id }} - {{ $semester->semester_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>
                                <td>
                                    <input class="form-control-modern text-nowrap" type="text" 
                                           name="installment_no[]" value="{{ $value->installment_no }}">
                                </td>
                                <td>
                                    <input class="form-control-modern text-nowrap fee_package_month" 
                                           type="text" name="month[]"
                                           value="{{ date('d-M-y', strtotime($value->month)) }}">
                                </td>
                                <td>
                                    <select class="form-control-modern text-nowrap w-100" name="detail_account_id[]">
                                        @foreach ($accounts as $account)
                                            <option value="{{ $account->detail_account_id }}"
                                                {{ $account->detail_account_id == $value->detail_account_id ? 'selected' : '' }}>
                                                {{ $account->detail_account_id }} - {{ $account->detail_account_title }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>
                                {{-- <td>
                                    <input class="form-control-modern text-nowrap total-amount" 
                                           type="text" name="amount[]" value="{{ $value->amount }}">
                                </td>
                                <td>
                                    <input class="form-control-modern text-nowrap total-course-fee" 
                                           type="text" name="per_course_fee[]" value="{{ $value->per_course_fee }}">
                                </td>
                                <td>
                                    <input class="form-control-modern text-nowrap total-crhr-fee" 
                                           type="text" name="per_crhr_fee[]" value="{{ $value->per_crhr_fee }}">
                                </td>
                                <td>
                                    <input class="form-control-modern text-nowrap total-tution-fee" 
                                           type="text" name="tution_fee[]" value="{{ $value->tuition_fee }}">
                                </td> --}}

                                <td>
    <input class="form-control-modern text-nowrap total-amount" 
           type="text" name="amount[]" 
           value="{{ is_numeric($value->amount) ? rtrim(rtrim(number_format($value->amount, 2, '.', ''), '0'), '.') : $value->amount }}">
</td>
<td>
    <input class="form-control-modern text-nowrap total-course-fee" 
           type="text" name="per_course_fee[]" 
           value="{{ is_numeric($value->per_course_fee) ? rtrim(rtrim(number_format($value->per_course_fee, 2, '.', ''), '0'), '.') : $value->per_course_fee }}">
</td>
<td>
    <input class="form-control-modern text-nowrap total-crhr-fee" 
           type="text" name="per_crhr_fee[]" 
           value="{{ is_numeric($value->per_crhr_fee) ? rtrim(rtrim(number_format($value->per_crhr_fee, 2, '.', ''), '0'), '.') : $value->per_crhr_fee }}">
</td>
<td>
    <input class="form-control-modern text-nowrap total-tution-fee" 
           type="text" name="tution_fee[]" 
           value="{{ is_numeric($value->tuition_fee) ? number_format($value->tuition_fee, 2, '.', '') : '0.00' }}">
</td>



                                <td>
                                    <input class="form-control-modern text-nowrap" type="number" 
                                           name="semester_charges[]" value="{{ $value->semester_charges }}">
                                </td>
                                <td>
                                    <input class="form-control-modern text-nowrap" type="number" 
                                           name="exam_fee[]" value="{{ $value->exam_fee }}">
                                </td>
                                <td>
                                    <select class="form-control-modern text-nowrap" name="crhr_flag[]">
                                        <option value="Y" {{ $value->crhr_flag == 'Y' ? 'selected' : '' }}>Yes</option>
                                        <option value="N" {{ $value->crhr_flag == 'N' ? 'selected' : '' }}>No</option>
                                        <option value="" {{ $value->crhr_flag == '' ? 'selected' : '' }}>Select Yes / No</option>
                                    </select>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    
                    <tfoot class="table-footer-modern">
                        <tr>
                            <td>Total</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td id="total-amount">{{ $total_amount }}</td>
                            <td id="total-course-fee">{{ $total_course_fee }}</td>
                            <td id="total-crhr-fee">{{ $total_crhr_fee }}</td>
                            <td id="total-tution-fee">{{ $total_tution_fee }}</td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <!-- Action Buttons -->
            <div class="action-buttons">
                <button type="button" class="btn-modern btn-success-modern" id="add-row">
                    <i class="material-icons-round">add_circle</i>
                    Add Row
                </button>
                <button type="button" class="btn-modern btn-danger-modern" id="remove-rows">
                    <i class="material-icons-round">delete</i>
                    Remove Selected Rows
                </button>
                <button type="button" class="btn-modern" id="submit-fee-package">
                    <i class="material-icons-round">save</i>
                    Submit Changes
                </button>
            </div>
        </div>
    </div>

@endsection

@section('script')
    <script src="{{ asset('assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <script>
        // Initialize AOS (Animate On Scroll)
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true
        });

        $(document).ready(function() {
            const maxRows = 50;

            // Function to Calculate Totals
            function calculateTotals() {
                let totalAmount = 0;
                let totalCourseFee = 0;
                let totalCrHrFee = 0;
                let totalTutionFee = 0;

                $('#transaction-body .total-amount').each(function() {
                    totalAmount += parseFloat($(this).val()) || 0;
                });
                $('#transaction-body .total-course-fee').each(function() {
                    totalCourseFee += parseFloat($(this).val()) || 0;
                });
                $('#transaction-body .total-crhr-fee').each(function() {
                    totalCrHrFee += parseFloat($(this).val()) || 0;
                });
                $('#transaction-body .total-tution-fee').each(function() {
                    totalTutionFee += parseFloat($(this).val()) || 0;
                });

                $('#total-amount').text(totalAmount.toFixed(2));
                $('#total-course-fee').text(totalCourseFee.toFixed(2));
                $('#total-crhr-fee').text(totalCrHrFee.toFixed(2));
                $('#total-tution-fee').text(totalTutionFee.toFixed(2));
            }

            // Add row button click event
            $('#add-row').on('click', function() {
                const rowCount = $('#transaction-body tr').length;

                if (rowCount >= maxRows) {
                    Swal.fire('Error', 'You cannot add more than 50 rows.', 'error');
                    return;
                }

                const lastRow = $('#transaction-body tr:last');
                console.log('Last Row:', lastRow.html());

                // Exclude checkboxes from the check
                const isRowFilled = lastRow.find('input:not([type="checkbox"]), textarea').toArray().some(
                    function(input) {
                        const value = $(input).val().trim();
                        console.log('Field value:', value);
                        return value !== '';
                    });

                console.log('Is Row Filled:', isRowFilled);

                if (!isRowFilled) {
                    Swal.fire('Error',
                        'Please fill in at least one field in the last row before adding a new one.',
                        'error');
                    return;
                }

                const newRow = `
                    <tr data-rowid="" data-aos="fade-up"> 
                        <td class="text-center">
                            <input type="checkbox" class="row-checkbox largerCheckbox">
                        </td>
                        <td style="display: none;">
                            <input type="hidden" name="class_code_id[]" id="class_code_id"
                                value="{{ $value->class_code_id }}">
                            <input type="hidden" name="row_id[]" id="row_id"
                                value="{{ $value->id }}">
                        </td>
                        <td>
                            <select class="form-control-modern text-nowrap" name="semester_id[]">
                                <option value="" disabled selected>Select Semester</option>
                                @foreach ($semesters as $semester)
                                    @if (!is_null($semester->semester_id) && !is_null($semester->semester_name))
                                        <option value="{{ $semester->semester_id }}">
                                            {{ $semester->semester_id }} - {{ $semester->semester_name }}
                                        </option>
                                    @endif
                                @endforeach
                            </select>
                        </td>
                        <td>
                            <input class="form-control-modern text-nowrap" type="text" name="installment_no[]" value="">
                        </td>
                        <td>
                            <input class="form-control-modern text-nowrap fee_package_month hasDatepicker" type="text" name="month[]">
                        </td>
                        <td>
                            <select class="form-control-modern text-nowrap w-100" name="detail_account_id[]">
                                <option value="" disabled selected>Select Detail Account</option>
                                @foreach ($accounts as $account)
                                    @if (!is_null($account->detail_account_id) && !is_null($account->detail_account_title))
                                        <option value="{{ $account->detail_account_id }}">
                                             {{ $account->detail_account_id }} - {{ $account->detail_account_title }}
                                        </option>
                                    @endif
                                @endforeach
                            </select>
                        </td>
                        <td>
                            <input class="form-control-modern text-nowrap total-amount" type="text" name="amount[]" value="">
                        </td>
                        <td>
                            <input class="form-control-modern text-nowrap total-course-fee" type="text" name="per_course_fee[]" value="">
                        </td>
                        <td>
                            <input class="form-control-modern text-nowrap total-crhr-fee" type="text" name="per_crhr_fee[]" value="">
                        </td>
                        <td>
                            <input class="form-control-modern text-nowrap total-tution-fee" type="text" name="tution_fee[]" value="">
                        </td>
                         <td>
                            <input class="form-control-modern text-nowrap" type="number" name="semester_charges[]" value="">
                        </td>
                        <td>
                            <input class="form-control-modern text-nowrap" type="number" name="exam_fee[]" value="">
                        </td>
                        <td>
                            <select class="form-control-modern text-nowrap" name="crhr_flag[]">
                                <option value="Y">Yes</option>
                                <option value="N">No</option>
                                <option value="" selected>Select Yes / No</option>
                            </select>
                        </td>
                    </tr>
                `;

                $('#transaction-body').append(newRow);

                // Reinitialize datepicker for new row
                $(".fee_package_month").datepicker({
                    dateFormat: "dd-M-y",
                    changeMonth: true,
                    changeYear: true,
                    yearRange: "1900:2100"
                });

                // Recalculate totals
                calculateTotals();
            });

            // Remove rows button click event
            $('#remove-rows').on('click', function() {
                const selectedRows = $('#transaction-body .row-checkbox:checked').closest('tr');
                const rowIds = selectedRows.map(function() {
                    return $(this).data('rowid');
                }).get();

                if (rowIds.length === 0) {
                    Swal.fire('Error', 'No rows selected to remove.', 'error');
                    return;
                }

                Swal.fire({
                    title: 'Are you sure?',
                    text: 'Do you want to remove the selected rows?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, remove them!',
                    cancelButtonText: 'No, keep them',
                    confirmButtonColor: '#ef233c'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Send the AJAX request to the server.
                        $.ajax({
                            url: '{{ route('deleteFeePackageRecordsRows') }}',
                            method: 'POST',
                            data: {
                                rowIds: rowIds,
                                _token: $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function(response) {
                                if (response.success) {
                                    selectedRows.fadeOut(300, function() {
                                        $(this).remove();
                                        calculateTotals();
                                    });
                                    Swal.fire('Removed!',
                                        'Selected rows have been removed.',
                                        'success');
                                } else {
                                    Swal.fire('Error', response.message ||
                                        'An error occurred.', 'error');
                                }
                            },
                            error: function() {
                                Swal.fire('Error',
                                    'Failed to remove rows. Please try again.',
                                    'error');
                            }
                        });
                    }
                });
            });

            // Select all checkboxes
            $('#select-all').on('change', function() {
                $('.row-checkbox').prop('checked', this.checked);
            });

            // Recalculate totals when fields changed
            $('#transaction-body').on('input', '.total-amount,.total-course-fee,.total-crhr-fee,.total-tution-fee',
                function() {
                    calculateTotals();
                });

            // Initial calculation of totals
            calculateTotals();

            // Submit fee package
            $('#submit-fee-package').click(function() {
                // Collect data from each row
                var feePackageDetails = [];

                $('#transaction-body tr').each(function() {
                    var row = $(this);
                    var rowData = {
                        class_code_id: row.find('input[name="class_code_id[]"]').val(),
                        row_id: row.find('input[name="row_id[]"]').val(),
                        semester_id: row.find('select[name="semester_id[]"]').val(),
                        installment_no: row.find('input[name="installment_no[]"]').val(),
                        month: row.find('input[name="month[]"]').val(),
                        detail_account_id: row.find('select[name="detail_account_id[]"]').val(),
                        amount: row.find('input[name="amount[]"]').val(),
                        per_course_fee: row.find('input[name="per_course_fee[]"]').val(),
                        per_crhr_fee: row.find('input[name="per_crhr_fee[]"]').val(),
                        tution_fee: row.find('input[name="tution_fee[]"]').val(),
                        semester_charges: row.find('input[name="semester_charges[]"]').val(),
                        exam_fee: row.find('input[name="exam_fee[]"]').val(),
                        crhr_flag: row.find('select[name="crhr_flag[]"]').val()
                    };
                    feePackageDetails.push(rowData);
                });

                // Show SweetAlert for confirmation
                Swal.fire({
                    title: 'Are you sure you want to update?',
                    text: 'This will update the Fee Package Details.',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, Update It!',
                    cancelButtonText: 'Cancel',
                    confirmButtonColor: '#4361ee'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Show loader
                        $('#loader').addClass('showloader');
                        
                        // If user confirms, submit the data via AJAX
                        $.ajax({
                            url: '{{ route('submitFeePackageRecords') }}',
                            type: 'POST',
                            data: {
                                _token: "{{ csrf_token() }}",
                                fee_package_details: feePackageDetails
                            },
                            success: function(response) {
                                // Hide loader
                                $('#loader').removeClass('showloader');
                                
                                // Show success SweetAlert after successful submission
                                Swal.fire(
                                    'Updated!',
                                    'Your Fee Package Details have been updated successfully.',
                                    'success'
                                );
                            },
                            error: function(xhr, status, error) {
                                // Hide loader
                                $('#loader').removeClass('showloader');
                                
                                // Show error SweetAlert if something goes wrong
                                Swal.fire(
                                    'Error!',
                                    'There was an error updating the Fee Package Details.',
                                    'error'
                                );
                            }
                        });
                    }
                });
            });

            // Initialize datepicker
            $(".fee_package_month").datepicker({
                dateFormat: "dd-M-y",
                changeMonth: true,
                changeYear: true,
                yearRange: "1900:2100"
            });

            // File upload styling
            $('#file-upload').on('change', function() {
                const fileCount = $(this)[0].files.length;
                const fileText = fileCount === 1 ? '1 file selected' : `${fileCount} files selected`;
                $('.file-label-modern span').text(fileText);
                
                if (fileCount > 0) {
                    $('.file-label-modern').css('background', 'var(--success)');
                } else {
                    $('.file-label-modern').css('background', 'var(--primary)');
                }
            });
        });
    </script>
@endsection