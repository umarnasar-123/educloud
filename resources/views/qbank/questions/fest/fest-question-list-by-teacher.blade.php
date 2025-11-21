@extends('layout.main')
@section('title', 'Questions Management Approval')
@section('main')

 <!-- Import Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <!-- Import Material Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">
    <!-- Import Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Import Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <!-- Import AOS (Animate On Scroll) -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- Bootstrap CSS -->
    {{-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"> --}}
    <!-- DataTables CSS -->
    <link href="https://cdn.datatables.net/1.13.5/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/buttons/2.4.0/css/buttons.bootstrap5.min.css" rel="stylesheet">

    <style>
        :root {
            --primary: #4361ee;
            --primary-light: #4895ef;
            --secondary: #3f37c9;
            --accent: #f72585;
            --success: #4cc9f0;
            --warning: #f8961e;
            --danger: #ef233c;
            --dark: #1a1a2e;
            --light: #f8f9fa;
            --gray: #6c757d;

            --border-radius: 16px;
            --border-radius-sm: 12px;

            --shadow-sm: 0 1px 3px rgba(0,0,0,0.12), 0 1px 2px rgba(0,0,0,0.24);
            --shadow-md: 0 4px 6px rgba(0,0,0,0.1), 0 1px 3px rgba(0,0,0,0.08);
            --shadow-lg: 0 10px 25px rgba(0,0,0,0.1), 0 5px 10px rgba(0,0,0,0.05);
            --shadow-xl: 0 20px 40px rgba(0,0,0,0.15), 0 10px 10px rgba(0,0,0,0.05);

            --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f7ff;
            color: var(--dark);
            line-height: 1.6;
        }

        /* Dashboard Header */
        .dashboard-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 2rem;
            border-radius: var(--border-radius);
            margin-bottom: 2rem;
            box-shadow: var(--shadow-xl);
            position: relative;
            overflow: hidden;
        }

        .dashboard-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 200%;
            background: rgba(255, 255, 255, 0.1);
            transform: rotate(30deg);
        }

        .dashboard-header h1 {
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .dashboard-header p {
            font-weight: 400;
            opacity: 0.9;
            margin-bottom: 0;
        }

        /* Cards */
        .custom-card {
            transition: var(--transition);
            border: none;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-md);
            margin-bottom: 1.5rem;
            overflow: hidden;
        }

        .custom-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }

        .card-header {
            font-weight: 600;
            border-bottom: none;
            /* background: linear-gradient(to right, #f8f9fa, #fff); */
            padding: 1rem 1.5rem;
        }

        .card-body {
            padding: 1.5rem;
        }

        /* Badges */
        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.85rem;
        }

        .badge-new {
            background: rgba(76, 201, 240, 0.15);
            color: var(--success);
        }

        .badge-approved {
            background: rgba(52, 191, 163, 0.15);
            color: #34bfa3;
        }

        .badge-reverted {
            background: rgba(239, 35, 60, 0.15);
            color: var(--danger);
        }

        .term-badge {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        /* Buttons */
        .btn-action {
            padding: 0.5rem 1rem;
            border-radius: var(--border-radius-sm);
            font-weight: 600;
            font-size: 0.85rem;
            transition: var(--transition);
            border: none;
        }

        .btn-edit {
            background: var(--primary);
            color: white;
        }

        .btn-edit:hover {
            background: var(--secondary);
            transform: translateY(-2px);
            color: white;
        }

        .btn-delete {
            background: var(--danger);
            color: white;
        }

        .btn-delete:hover {
            background: #c81a36;
            transform: translateY(-2px);
            color: white;
        }

        /* Table */
        .table-container {
            background: white;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--shadow-md);
        }

        .table thead th {
            background: var(--primary);
            color: white;
            font-weight: 600;
            border: none;
            padding: 1rem;
        }

        .table tbody td {
            padding: 1rem;
            vertical-align: middle;
        }

        .table-hover tbody tr:hover {
            background-color: rgba(67, 97, 238, 0.05);
        }

        /* Countdown timer */
        .countdown {
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--danger);
            background: rgba(239, 35, 60, 0.1);
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
        }

        /* Alert */
        .custom-alert {
            border-left: 4px solid var(--warning);
            border-radius: 8px;
            background: rgba(248, 150, 30, 0.1);
            padding: 1rem;
        }

        /* Progress bars */
        .progress {
            height: 8px;
            border-radius: 4px;
        }

        .progress-bar {
            border-radius: 4px;
        }

        /* Section titles */
        .section-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid rgba(0, 0, 0, 0.05);
        }

        /* Image modal */
        .img-thumbnail {
            border-radius: var(--border-radius-sm);
            transition: var(--transition);
            cursor: pointer;
        }

        .img-thumbnail:hover {
            transform: scale(1.05);
            box-shadow: var(--shadow-md);
        }

        /* Stats Cards */
        .stat-card {
            background: white;
            border-radius: var(--border-radius);
            padding: 1.5rem;
            text-align: center;
            box-shadow: var(--shadow-md);
            transition: var(--transition);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            font-size: 1.5rem;
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .stat-label {
            font-size: 0.9rem;
            color: var(--gray);
        }

        /* Option styling */
        .option {
            padding: 0.5rem;
            margin-bottom: 0.25rem;
            border-radius: 4px;
            background: #f8f9fa;
        }

        .option.correct {
            background: rgba(52, 191, 163, 0.15);
            border-left: 3px solid #34bfa3;
        }

        .option-label {
            font-weight: 600;
            margin-right: 0.5rem;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .dashboard-header h1 {
                font-size: 1.8rem;
            }

            .stat-value {
                font-size: 1.5rem;
            }
        }

        /* Animation */
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        .pulse {
            animation: pulse 2s infinite;
        }

        /* Custom checkbox */
        .form-check-input {
            width: 1.2em;
            height: 1.2em;
            margin-top: 0.15em;
        }

        /* DataTable customization */
        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter,
        .dataTables_wrapper .dataTables_info,
        .dataTables_wrapper .dataTables_paginate {
            padding: 1rem;
        }

        /* Button group styling */
        .dt-buttons {
            margin-bottom: 1rem;
            padding: 0 1rem;
        }

        /* Difficulty badges */
        .badge-hard {
            background: rgba(239, 35, 60, 0.15);
            color: var(--danger);
        }

        .badge-moderate {
            background: rgba(248, 150, 30, 0.15);
            color: var(--warning);
        }

        .badge-easy {
            background: rgba(52, 191, 163, 0.15);
            color: #34bfa3;
        }
    </style>

     @php
        $offer_info_for_dental = DB::table('active_offerings')
            ->where(['offer_no' => $offerno])
            ->first();
            $secret = DB::table('safaculty_eds')->where('faculty_id', $offer_info_for_dental->faculty_id)->first();

        // dd($offer_info_for_dental);
        $resultsDentalAnnuals = DB::table('QB_DENTAL_COURSE_WITH_TOPICS as d')
            ->join('QB_QUESTIONS_FEST as q', 'd.ID', '=', 'q.topic_name')
            ->where('q.PROGRAM_ID', 15)
            ->where('q.offer_no', $offerno)
            ->select(
                'd.topic_name',
                'd.COURSE_CODE',
                DB::raw("SUM(CASE WHEN q.DIFFICULTY_INDEX = 'Hard' THEN 1 ELSE 0 END) as hard_count"),
                DB::raw("SUM(CASE WHEN q.DIFFICULTY_INDEX = 'Moderate' THEN 1 ELSE 0 END) as moderate_count"),
                DB::raw("SUM(CASE WHEN q.DIFFICULTY_INDEX = 'Easy' THEN 1 ELSE 0 END) as easy_count"),
            )
            ->groupBy('d.topic_name', 'd.COURSE_CODE')
            ->orderBy('d.topic_name')
            ->get();

    @endphp

   <div class="container-fluid py-4">
        <!-- Dashboard Header -->
        <div class="dashboard-header" data-aos="fade-down">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <div>
                    <h1>Questions Management Approval</h1>
                    <p>
                        Offer No: <span class="badge bg-light text-dark">{{ $offerno }}</span> |
                        {{ $data[0]->program_short_name ?? '' }}
                        {{ $data[0]->faculty_short_name ?? '' }}
                        {{ $data[0]->course_title ?? '' }} |
                        Teacher: <span class="badge bg-light text-dark">{{ $data[0]->emp_name ?? '' }}</span>
                    </p>
                </div>
                <button type="button" id="delete-selected" class="btn btn-danger">
                    <i class="fas fa-trash-alt me-2"></i> Delete Selected
                </button>
            </div>
        </div>

        <!-- Alert for expired questions -->
        @if ($expiredCount > 0)
        <div class="alert custom-alert alert-warning mb-4" data-aos="fade-up">
            <div class="d-flex align-items-center">
                <i class="fas fa-exclamation-triangle me-3 fs-4"></i>
                <div>
                    <h5 class="alert-heading mb-1">Time Expired</h5>
                    <p class="mb-0">The time for {{ $expiredCount }} questions has expired, which is why they have been hidden.</p>
                </div>
            </div>
        </div>
        @endif

        <!-- Stats Overview -->
        <div class="row mb-4" data-aos="fade-up">
            <div class="col-md-6 col-lg-3 mb-3">
                <div class="stat-card">
                    <div class="stat-icon bg-primary">
                        <i class="fas fa-question-circle text-white"></i>
                    </div>
                    <div class="stat-value text-primary">{{ $result_mid->total_count + $result_final->total_count ?? 0 }}</div>
                    <div class="stat-label">Total Questions</div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3 mb-3">
                <div class="stat-card">
                    <div class="stat-icon bg-success">
                        <i class="fas fa-check-circle text-white"></i>
                    </div>
                    <div class="stat-value text-success">{{ ($result_mid->status_approved_count ?? 0) + ($result_final->status_approved_count ?? 0) }}</div>
                    <div class="stat-label">Approved</div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3 mb-3">
                <div class="stat-card">
                    <div class="stat-icon bg-warning">
                        <i class="fas fa-clock text-white"></i>
                    </div>
                    <div class="stat-value text-warning">{{ ($result_mid->status_new_count ?? 0) + ($result_final->status_new_count ?? 0) }}</div>
                    <div class="stat-label">Pending</div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3 mb-3">
                <div class="stat-card">
                    <div class="stat-icon bg-danger">
                        <i class="fas fa-undo-alt text-white"></i>
                    </div>
                    <div class="stat-value text-danger">{{ ($result_mid->status_reverted_count ?? 0) + ($result_final->status_reverted_count ?? 0) }}</div>
                    <div class="stat-label">Reverted</div>
                </div>
            </div>
        </div>

        <!-- Term Statistics -->
        <div class="row mb-4">
            <!-- Mid Term Stats -->
            <div class="col-lg-6 mb-4" data-aos="fade-right">
                <div class="custom-card card h-100">
                    <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Mid Term Statistics</h5>
                        <span class="badge bg-light text-dark">{{ $result_mid->total_count ?? 0 }} Questions</span>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-4 text-center">
                                <div class="p-3 bg-light rounded">
                                    <h4 class="text-primary mb-0">{{ $result_mid->hard_count ?? 0 }}</h4>
                                    <small class="text-muted">Hard</small>
                                </div>
                            </div>
                            <div class="col-4 text-center">
                                <div class="p-3 bg-light rounded">
                                    <h4 class="text-primary mb-0">{{ $result_mid->moderate_count ?? 0 }}</h4>
                                    <small class="text-muted">Moderate</small>
                                </div>
                            </div>
                            <div class="col-4 text-center">
                                <div class="p-3 bg-light rounded">
                                    <h4 class="text-primary mb-0">{{ $result_mid->easy_count ?? 0 }}</h4>
                                    <small class="text-muted">Easy</small>
                                </div>
                            </div>
                        </div>

                        <h6 class="section-title">Status Breakdown</h6>
                        <div class="d-flex justify-content-between mb-2">
                            <span>New</span>
                            <span class="fw-bold">{{ $result_mid->status_new_count ?? 0 }}</span>
                        </div>
                        <div class="progress mb-3">
                            <div class="progress-bar bg-info" style="width: {{ ($result_mid->status_new_count/$result_mid->total_count)*100 ?? 0 }}%"></div>
                        </div>

                        <div class="d-flex justify-content-between mb-2">
                            <span>Approved</span>
                            <span class="fw-bold">{{ $result_mid->status_approved_count ?? 0 }}</span>
                        </div>
                        <div class="progress mb-3">
                            <div class="progress-bar bg-success" style="width: {{ ($result_mid->status_approved_count/$result_mid->total_count)*100 ?? 0 }}%"></div>
                        </div>

                        <div class="d-flex justify-content-between mb-2">
                            <span>Reverted</span>
                            <span class="fw-bold">{{ $result_mid->status_reverted_count ?? 0 }}</span>
                        </div>
                        <div class="progress mb-3">
                            <div class="progress-bar bg-danger" style="width: {{ ($result_mid->status_reverted_count/$result_mid->total_count)*100 ?? 0 }}%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Final Term Stats -->
            <div class="col-lg-6 mb-4" data-aos="fade-left">
                <div class="custom-card card h-100">
                    <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Final Term Statistics</h5>
                        <span class="badge bg-light text-dark">{{ $result_final->total_count ?? 0 }} Questions</span>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-4 text-center">
                                <div class="p-3 bg-light rounded">
                                    <h4 class="text-primary mb-0">{{ $result_final->hard_count ?? 0 }}</h4>
                                    <small class="text-muted">Hard</small>
                                </div>
                            </div>
                            <div class="col-4 text-center">
                                <div class="p-3 bg-light rounded">
                                    <h4 class="text-primary mb-0">{{ $result_final->moderate_count ?? 0 }}</h4>
                                    <small class="text-muted">Moderate</small>
                                </div>
                            </div>
                            <div class="col-4 text-center">
                                <div class="p-3 bg-light rounded">
                                    <h4 class="text-primary mb-0">{{ $result_final->easy_count ?? 0 }}</h4>
                                    <small class="text-muted">Easy</small>
                                </div>
                            </div>
                        </div>

                        <h6 class="section-title">Status Breakdown</h6>
                        <div class="d-flex justify-content-between mb-2">
                            <span>New</span>
                            <span class="fw-bold">{{ $result_final->status_new_count ?? 0 }}</span>
                        </div>
                        <div class="progress mb-3">
                            <div class="progress-bar bg-info" style="width: {{ ($result_final->status_new_count/$result_final->total_count)*100 ?? 0 }}%"></div>
                        </div>

                        <div class="d-flex justify-content-between mb-2">
                            <span>Approved</span>
                            <span class="fw-bold">{{ $result_final->status_approved_count ?? 0 }}</span>
                        </div>
                        <div class="progress mb-3">
                            <div class="progress-bar bg-success" style="width: {{ ($result_final->status_approved_count/$result_final->total_count)*100 ?? 0 }}%"></div>
                        </div>

                        <div class="d-flex justify-content-between mb-2">
                            <span>Reverted</span>
                            <span class="fw-bold">{{ $result_final->status_reverted_count ?? 0 }}</span>
                        </div>
                        <div class="progress mb-3">
                            <div class="progress-bar bg-danger" style="width: {{ ($result_final->status_reverted_count/$result_final->total_count)*100 ?? 0 }}%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Questions Table -->
        {{-- <div class="custom-card" data-aos="fade-up">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Questions List</h5>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="select-all">
                    <label class="form-check-label" for="select-all">Select All</label>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-container">
                    <table id="questions-table" class="table table-hover table-bordered" cellspacing="0" width="100%">
                        <thead>
                            <tr>
                                <th width="30px"></th>
                                <th>S.No</th>
                                <th>Question & Options</th>
                                @if (isset($data[0]) && $data[0]->program_id == '15')
                                    <th>Book Reference</th>
                                @endif
                                <th>{{ isset($data[0]) && $data[0]->program_id == '15' ? 'Topic' : (isset($data[0]) && $data[0]->faculty_id == '4' ? 'Topic' : 'ClO-PLO/None-OB') }}</th>
                                @if ((isset($data[0]) && $data[0]->faculty_id == '4') || (isset($data[0]) && $data[0]->program_id == '15'))
                                @else
                                    <th>Q-Marks</th>
                                @endif
                                @if (isset($data[0]) && $data[0]->program_id == '15')
                                    <th>Cognitive Level</th>
                                @endif
                                <th>Difficulty</th>
                                @if (isset($data[0]) && $data[0]->program_id == '15')
                                    <th>Importance</th>
                                @endif
                                @if (isset($data[0]) && $data[0]->program_id == '15')
                                @else
                                    <th>Mid/Final Term</th>
                                @endif
                                <th>Status</th>
                                @if ($data->contains('status', 'Reverted') || $data->contains('status', 'New'))
                                    <th>Action</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data as $key => $item)
                                @if (!$item->is_expired)
                                    <tr>
                                        <td>
                                            @if ($item->status == 'New')
                                                <input type="checkbox" class="form-check-input question-checkbox delete-checkbox" value="{{ $item->id }}">
                                            @endif
                                        </td>
                                        <td>{{ ++$key }}</td>
                                        <td>
                                            <div class="question-text mb-2">
                                                <strong>{{ \App\Helpers\NotificationHelper::customEcrypto($item->question, $secret->faculty_no) ?? '' }}</strong>
                                            </div>

                                            @if (isset($item->imagename))
                                                <div class="mb-2">
                                                    <img src="{{ url('public/qbank/fest_image_upload/' . $item->imagename) }}"
                                                         alt="Question Image"
                                                         class="img-thumbnail"
                                                         style="max-width: 150px; cursor: pointer;"
                                                         onclick="showImageModal('{{ url('public/qbank/fest_image_upload/' . $item->imagename) }}')">
                                                </div>
                                            @endif

                                            <div class="options-container">
                                                <div class="option {{ $item->optionstatus1 == 1 ? 'correct' : '' }}">
                                                    <span class="option-label">A:</span> {{ $item->answeroption1 }}
                                                </div>
                                                <div class="option {{ $item->optionstatus2 == 1 ? 'correct' : '' }}">
                                                    <span class="option-label">B:</span> {{ $item->answeroption2 }}
                                                </div>
                                                <div class="option {{ $item->optionstatus3 == 1 ? 'correct' : '' }}">
                                                    <span class="option-label">C:</span> {{ $item->answeroption3 }}
                                                </div>
                                                <div class="option {{ $item->optionstatus4 == 1 ? 'correct' : '' }}">
                                                    <span class="option-label">D:</span> {{ $item->answeroption4 }}
                                                </div>
                                                @if($item->answeroption5)
                                                <div class="option {{ $item->optionstatus5 == 1 ? 'correct' : '' }}">
                                                    <span class="option-label">E:</span> {{ $item->answeroption5 }}
                                                </div>
                                                @endif
                                            </div>
                                        </td>

                                        @if (isset($item) && $item->program_id == '15')
                                            <td>{{ $item->book_reference ?? 'N/A' }}</td>
                                        @endif

                                        <td>{{ isset($item) && $item->program_id == '15'
                                            ? $item->dental_course_title . ': ' . $item->dental_topic_course_name
                                            : (isset($item->q_clo_column)
                                                ? $item->q_clo_column . ' & ' . $item->q_plo_column
                                                : ($item->faculty_id == '4'
                                                    ? $item->topic_course_code . ' - ' . $item->topic_course_name
                                                    : $item->none_ob)) }}
                                        </td>

                                        @if ((isset($data[0]) && $data[0]->faculty_id == '4') || (isset($data[0]) && $data[0]->program_id == '15'))
                                        @else
                                            <td>{{ $item->q_marks ?? 'N/A' }}</td>
                                        @endif

                                        @if (isset($item) && $item->program_id == '15')
                                            <td>{{ $item->coginitive_level ?? 'N/A' }}</td>
                                        @endif

                                        <td>
                                            <span class="badge status-badge
                                                @if($item->difficulty_index == 'Hard') badge-hard
                                                @elseif($item->difficulty_index == 'Moderate') badge-moderate
                                                @elseif($item->difficulty_index == 'Easy') badge-easy
                                                @endif">
                                                {{ $item->difficulty_index ?? 'N/A' }}
                                            </span>
                                        </td>

                                        @if (isset($data[0]) && $data[0]->program_id == '15')
                                            <td>{{ $item->importance ?? 'N/A' }}</td>
                                        @else
                                            <td>
                                                <span class="term-badge">{{ $item->q_type_term ?? 'N/A' }}</span>
                                            </td>
                                        @endif

                                        <td>
                                            <span class="status-badge
                                                @if($item->status == 'Approved') badge-approved
                                                @elseif($item->status == 'New') badge-new
                                                @elseif($item->status == 'Reverted') badge-reverted
                                                @endif">
                                                {{ strtoupper($item->status) ?? '' }}
                                            </span>
                                        </td>

                                        @if ($item->status == 'Reverted' || $item->status == 'New')
                                            <td class="text-nowrap text-center">
                                                @php
                                                    if ($item->status == 'Reverted') {
                                                        $editTime = \Carbon\Carbon::parse($item->edit_time);
                                                        $currentTime = \Carbon\Carbon::now();
                                                        $timeElapsed = $currentTime->diffInSeconds($editTime);
                                                        $totalSecondsRemaining = max(600 - $timeElapsed, 0);
                                                    } else {
                                                        $created = \Carbon\Carbon::parse($item->created_at);
                                                        $currentTime_New = \Carbon\Carbon::now();
                                                        $timeElapsed_New = $currentTime_New->diffInSeconds($created);
                                                        $totalSecondsRemaining = max(600 - $timeElapsed_New, 0);
                                                    }
                                                @endphp

                                                @if ($totalSecondsRemaining > 0)
                                                    <a target="_blank" class="btn btn-action btn-edit mb-1"
                                                       href="{{ route('f-questions-edit-fest', base64_encode($item->id)) }}">
                                                        <i class="fas fa-edit me-1"></i> Edit
                                                    </a>
                                                    <br>
                                                    @if ($item->status == 'New')
                                                    <a class="btn btn-action btn-delete delete-fest-btn"
                                                       data-id="{{ $item->id }}" href="javascript:void(0)">
                                                        <i class="fas fa-trash-alt me-1"></i> Delete
                                                    </a>
                                                    @endif
                                                    <div class="countdown mt-1" id="counter-{{ $item->id }}"
                                                         data-seconds="{{ $totalSecondsRemaining }}">
                                                        {{ floor($totalSecondsRemaining / 600) }}h
                                                        {{ floor(($totalSecondsRemaining % 600) / 60) }}m
                                                        {{ $totalSecondsRemaining % 60 }}s
                                                    </div>
                                                @else
                                                    <span class="text-muted">Time Expired</span>
                                                @endif
                                            </td>
                                        @endif
                                    </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div> --}}
    </div>

    <!-- Image Modal -->
    <div class="modal fade" id="imageModal" tabindex="-1" role="dialog" aria-labelledby="imageModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="imageModalLabel">Image Preview</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <img id="modalImage" src="" alt="Image" class="img-fluid" style="max-width: 100%; height: auto;">
                </div>
            </div>
        </div>
    </div>


@endsection
@section('script')

 <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.5/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.0/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.0/js/buttons.bootstrap5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.0/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.0/js/buttons.print.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

      <script>
        // Initialize AOS
        document.addEventListener('DOMContentLoaded', function() {
            AOS.init({
                duration: 800,
                easing: 'ease-in-out',
                once: true
            });
        });

        $(document).ready(function() {
            // Initialize DataTable
            $('#questions-table').DataTable({
                dom: 'Bfrtip',
                responsive: true,
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                order: [[1, 'asc']],
                pageLength: 10,
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search questions..."
                }
            });

            // Select all functionality
            $('#select-all').on('click', function() {
                $('.delete-checkbox').prop('checked', this.checked);
            });

            // Multiple delete functionality
            $('#delete-selected').on('click', function() {
                var selectedIds = [];
                $('.delete-checkbox:checked').each(function() {
                    selectedIds.push($(this).val());
                });

                if (selectedIds.length > 0) {
                    Swal.fire({
                        title: 'Are you sure?',
                        text: "You won't be able to revert this!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Yes, delete them!'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $.ajax({
                                url: '{{ route('f-questions-multiple-delete-fest') }}',
                                method: 'POST',
                                data: {
                                    ids: selectedIds,
                                    _token: '{{ csrf_token() }}'
                                },
                                success: function(response) {
                                    Swal.fire(
                                        'Deleted!',
                                        'Selected questions have been deleted.',
                                        'success'
                                    ).then(() => {
                                        location.reload();
                                    });
                                },
                                error: function(xhr, status, error) {
                                    Swal.fire(
                                        'Error!',
                                        'An error occurred while deleting the questions.',
                                        'error'
                                    );
                                }
                            });
                        }
                    });
                } else {
                    Swal.fire(
                        'No Selection',
                        'Please select at least one question to delete.',
                        'warning'
                    );
                }
            });


            // Individual delete functionality
            $('.delete-fest-btn').on('click', function() {
                const id = $(this).data('id');

                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: "{{ route('f-questions-delete-fest') }}",
                            method: 'POST',
                            data: {
                                _token: '{{ csrf_token() }}',
                                id: id
                            },
                            success: function(response) {
                                Swal.fire(
                                    'Deleted!',
                                    'Your question has been deleted.',
                                    'success'
                                ).then(() => {
                                    window.location.reload();
                                });
                            },
                            error: function(xhr) {
                                Swal.fire(
                                    'Error!',
                                    'Something went wrong.',
                                    'error'
                                );
                            }
                        });
                    }
                });
            });

            // Countdown timers
            function updateCountdowns() {
                $('.countdown').each(function() {
                    let seconds = parseInt($(this).data('seconds'), 10);

                    if (seconds > 0) {
                        seconds--;
                        $(this).data('seconds', seconds);

                        const hours = Math.floor(seconds / 600);
                        const minutes = Math.floor((seconds % 600) / 60);
                        const remainingSeconds = seconds % 60;

                        $(this).text(`${hours}h ${minutes}m ${remainingSeconds}s`);
                    } else {
                        $(this).text('Time Expired');
                        $(this).closest('td').find('.btn-action').prop('disabled', true).addClass('disabled');
                    }
                });
            }

            // Update countdowns every second
            setInterval(updateCountdowns, 1000);
        });

        // Image modal function
        function showImageModal(imageUrl) {
            $('#modalImage').attr('src', imageUrl);
            $('#imageModal').modal('show');
        }
    </script>

@endsection
