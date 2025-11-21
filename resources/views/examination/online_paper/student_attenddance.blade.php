@extends('layout.main')
@section('title', 'Student Attendance Management')

@section('main')
    <!-- In a production environment, this CSS would be in an external file -->
    <style>
        /* ===== VARIABLES & RESET ===== */
        :root {
            /* Color System */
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
            --gray-light: #e9ecef;

            /* Spacing */
            --spacing-xs: 0.25rem;
            --spacing-sm: 0.5rem;
            --spacing-md: 1rem;
            --spacing-lg: 1.5rem;
            --spacing-xl: 2rem;
            --spacing-xxl: 2.5rem;

            /* Border Radius */
            --border-radius-sm: 8px;
            --border-radius: 12px;
            --border-radius-lg: 16px;

            /* Shadows */
            --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.12), 0 1px 2px rgba(0, 0, 0, 0.24);
            --shadow-md: 0 4px 6px rgba(0, 0, 0, 0.1), 0 1px 3px rgba(0, 0, 0, 0.08);
            --shadow-lg: 0 10px 25px rgba(0, 0, 0, 0.1), 0 5px 10px rgba(0, 0, 0, 0.05);
            --shadow-xl: 0 20px 40px rgba(0, 0, 0, 0.15), 0 10px 10px rgba(0, 0, 0, 0.05);

            /* Transitions */
            --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            --transition-fast: all 0.15s ease-in-out;
        }

        /* Base Styles */
        .attendance-dashboard {
            background-color: #f5f7ff;
            font-family: 'Poppins', sans-serif;
            color: var(--dark);
            line-height: 1.6;
            padding: var(--spacing-xl) 0;
        }

        /* Utility Classes */
        .sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
        }

        .text-center { text-align: center; }
        .text-right { text-align: right; }

        .flex { display: flex; }
        .items-center { align-items: center; }
        .justify-between { justify-content: space-between; }

        .grid { display: grid; }
        .gap-md { gap: var(--spacing-md); }
        .gap-lg { gap: var(--spacing-lg); }

        .mb-sm { margin-bottom: var(--spacing-sm); }
        .mb-md { margin-bottom: var(--spacing-md); }
        .mb-lg { margin-bottom: var(--spacing-lg); }
        .mb-xl { margin-bottom: var(--spacing-xl); }
        .mb-xxl { margin-bottom: var(--spacing-xxl); }

        /* ===== COMPONENT STYLES ===== */

        /* Dashboard Header */
        .dashboard-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: var(--spacing-xl);
            border-radius: var(--border-radius);
            margin-bottom: var(--spacing-xl);
            box-shadow: var(--shadow-xl);
            position: relative;
            overflow: hidden;
            z-index: 1;
        }

        .dashboard-header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(to bottom right,
                    rgba(76, 201, 240, 0.1),
                    rgba(67, 97, 238, 0.1),
                    rgba(247, 37, 133, 0.1));
            transform: rotate(45deg);
            z-index: -1;
            animation: gradientRotate 15s linear infinite;
        }

        .dashboard-header h1 {
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: var(--spacing-sm);
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .dashboard-header p {
            font-weight: 400;
            opacity: 0.9;
            max-width: 800px;
            font-size: 1.1rem;
            margin: 0;
        }

        /* Summary Cards */
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: var(--spacing-lg);
            margin-bottom: var(--spacing-xl);
        }

        .summary-card {
            background: white;
            border-radius: var(--border-radius);
            padding: var(--spacing-lg);
            box-shadow: var(--shadow-md);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .summary-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 6px;
            height: 100%;
            background: var(--primary);
            z-index: 1;
        }

        .summary-card:nth-child(2)::before { background: var(--success); }
        .summary-card:nth-child(3)::before { background: var(--warning); }
        .summary-card:nth-child(4)::before { background: var(--accent); }

        .summary-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }

        .summary-title {
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--gray);
            margin-bottom: var(--spacing-sm);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .summary-value {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: var(--spacing-xs);
        }

        .summary-subtext {
            font-size: 0.85rem;
            color: var(--gray);
            display: flex;
            align-items: center;
            gap: var(--spacing-sm);
        }

        .summary-subtext i {
            font-size: 0.9rem;
        }

        /* Statistics Section */
        .stats-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: var(--spacing-lg);
            margin-bottom: var(--spacing-xl);
        }

        .stats-card {
            background: white;
            border-radius: var(--border-radius);
            padding: var(--spacing-lg);
            box-shadow: var(--shadow-md);
            position: relative;
            overflow: hidden;
        }

        .stats-card h3 {
            font-size: 1.25rem;
            margin-bottom: var(--spacing-lg);
            color: var(--dark);
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            padding-bottom: var(--spacing-md);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: var(--spacing-md);
        }

        .stat-item {
            text-align: center;
            padding: var(--spacing-md);
            border-radius: var(--border-radius-sm);
            background: rgba(67, 97, 238, 0.05);
            transition: var(--transition);
        }

        .stat-item:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-sm);
        }

        .stat-value {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: var(--spacing-xs);
        }

        .stat-label {
            font-size: 0.85rem;
            color: var(--gray);
            text-transform: uppercase;
            font-weight: 600;
        }

        .stat-item:nth-child(1) .stat-value { color: var(--primary); }
        .stat-item:nth-child(2) .stat-value { color: var(--success); }
        .stat-item:nth-child(3) .stat-value { color: var(--danger); }
        .stat-item:nth-child(4) .stat-value { color: var(--warning); }

        .chart-container {
            height: 300px;
            position: relative;
        }

        /* Tabs Navigation */
        .attendance-tabs {
            display: flex;
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
            margin-bottom: var(--spacing-xl);
            position: relative;
        }

        .tab-btn {
            padding: var(--spacing-md) var(--spacing-xl);
            font-weight: 600;
            color: var(--gray);
            background: none;
            border: none;
            cursor: pointer;
            position: relative;
            transition: var(--transition);
        }

        .tab-btn:hover {
            color: var(--primary);
        }

        .tab-btn.active {
            color: var(--primary);
        }

        .tab-btn.active::after {
            content: '';
            position: absolute;
            bottom: -1px;
            left: 0;
            width: 100%;
            height: 3px;
            background: var(--primary);
        }

        /* Tab Content */
        .tab-content {
            display: none;
            animation: fadeIn 0.5s ease-out;
        }

        .tab-content.active {
            display: block;
        }

        /* Schedule Cards */
        .card-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: var(--spacing-lg);
        }

        .schedule-card {
            background: white;
            border-radius: var(--border-radius);
            padding: var(--spacing-lg);
            box-shadow: var(--shadow-md);
            transition: var(--transition);
            border-left: 4px solid var(--primary);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .schedule-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }

        .schedule-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: var(--spacing-md);
        }

        .schedule-card h3 {
            color: var(--primary);
            margin-bottom: var(--spacing-md);
            font-size: 1.25rem;
            margin: 0;
            flex: 1;
        }

        .offer-type-badge {
            color: white;
            padding: var(--spacing-xs) var(--spacing-md);
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            background: var(--primary);
        }

        .schedule-meta {
            display: flex;
            flex-wrap: wrap;
            gap: var(--spacing-md);
            margin-bottom: var(--spacing-md);
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: var(--spacing-sm);
            font-size: 0.9rem;
            color: var(--gray);
            background: rgba(67, 97, 238, 0.05);
            padding: var(--spacing-sm) var(--spacing-md);
            border-radius: 20px;
        }

        .meta-item i {
            color: var(--primary);
        }

        .action-buttons {
            display: flex;
            gap: var(--spacing-md);
            margin-top: auto;
            padding-top: var(--spacing-md);
            border-top: 1px solid rgba(0, 0, 0, 0.05);
        }

        /* Buttons */
        .btn {
            padding: 0.75rem 1.5rem;
            border-radius: var(--border-radius-sm);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 0.85rem;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: var(--spacing-sm);
            border: none;
            cursor: pointer;
            text-decoration: none;
            justify-content: center;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(67, 97, 238, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(67, 97, 238, 0.4);
        }

        .btn-outline {
            background: white;
            color: var(--primary);
            border: 1px solid var(--primary);
        }

        .btn-outline:hover {
            background: rgba(67, 97, 238, 0.05);
        }

        /* Status Badges */
        .status-badge {
            display: inline-flex;
            align-items: center;
            padding: var(--spacing-xs) var(--spacing-md);
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .status-present {
            background: rgba(76, 201, 240, 0.1);
            color: var(--success);
        }

        .status-absent {
            background: rgba(239, 35, 60, 0.1);
            color: var(--danger);
        }

        /* Messages */
        .message {
            padding: var(--spacing-md);
            border-radius: 4px;
            margin-bottom: var(--spacing-lg);
            display: flex;
            align-items: center;
            gap: var(--spacing-md);
        }

        .success-message {
            background: rgba(76, 201, 240, 0.1);
            border-left: 4px solid var(--success);
            animation: slideIn 0.5s ease-out;
        }

        .error-message {
            background: rgba(239, 35, 60, 0.1);
            border-left: 4px solid var(--danger);
            animation: shake 0.5s ease-out;
        }

        /* Instruction Box */
        .instruction-box {
            background: rgba(255, 255, 255, 0.1);
            border: 0.1px solid #f72585;
            border-left: 6px solid #f72585;
            padding: var(--spacing-lg);
            border-radius: var(--border-radius-sm);
            margin: var(--spacing-lg) 0;
            display: flex;
            align-items: center;
            gap: var(--spacing-md);
        }

        .instruction-box i {
            color: var(--accent);
            min-width: 20px;
            font-size: 1.2rem;
        }

        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: var(--spacing-md);
        }

        .chart-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--dark);
        }

        /* Course Summary */
        .course-summary-section {
            margin-bottom: var(--spacing-xxl);
        }

        .section-title {
            font-size: 1.5rem;
            margin-bottom: var(--spacing-lg);
            color: var(--dark);
            font-weight: 600;
        }

        .course-card {
            background: white;
            border-radius: var(--border-radius);
            padding: var(--spacing-lg);
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
            border-left: 4px solid var(--primary);
        }

        .course-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-md);
        }

        .course-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: var(--spacing-md);
        }

        .course-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--dark);
            margin: 0;
            flex: 1;
        }

        .offer-no {
            font-size: 0.85rem;
            background: #f0f4ff;
            color: var(--primary);
            padding: var(--spacing-xs) var(--spacing-md);
            border-radius: 20px;
            font-weight: 500;
        }

        .course-meta {
            display: flex;
            gap: var(--spacing-md);
            margin-bottom: var(--spacing-lg);
            font-size: 0.9rem;
        }

        .offer-type {
            background: #e8f4ff;
            color: var(--primary-light);
            padding: var(--spacing-xs) var(--spacing-md);
            border-radius: 20px;
        }

        .classes {
            color: var(--gray);
            display: flex;
            align-items: center;
        }

        .attendance-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: var(--spacing-md);
            margin-bottom: var(--spacing-lg);
        }

        .stat {
            text-align: center;
            padding: var(--spacing-md);
            border-radius: var(--border-radius-sm);
            background: var(--gray-light);
        }

        .label {
            display: block;
            font-size: 0.8rem;
            color: var(--gray);
            margin-bottom: var(--spacing-xs);
        }

        .value {
            font-size: 1.25rem;
            font-weight: 700;
        }

        .value.present { color: var(--success); }
        .value.absent { color: var(--danger); }
        .value.late { color: var(--warning); }

        .attendance-percentage {
            display: flex;
            align-items: center;
            gap: var(--spacing-md);
        }

        .progress-bar {
            flex: 1;
            height: 8px;
            background: var(--gray-light);
            border-radius: 4px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--success), var(--primary));
            border-radius: 4px;
        }

        .percentage-value {
            font-weight: 700;
            color: var(--dark);
            min-width: 60px;
            text-align: right;
        }

        /* ===== ANIMATIONS ===== */
        @keyframes gradientRotate {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateX(-20px); }
            to { opacity: 1; transform: translateX(0); }
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            20%, 60% { transform: translateX(-5px); }
            40%, 80% { transform: translateX(5px); }
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        .pulse-animation {
            animation: pulse 2s infinite;
        }

        /* ===== RESPONSIVE DESIGN ===== */
        @media (max-width: 1200px) {
            .stats-container {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 992px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .dashboard-header h1 {
                font-size: 1.8rem;
            }
        }

        @media (max-width: 768px) {
            .attendance-tabs {
                flex-direction: column;
            }

            .tab-btn {
                width: 100%;
                text-align: left;
            }

            .schedule-meta {
                flex-direction: column;
            }

            .action-buttons {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }

            .summary-grid {
                grid-template-columns: 1fr 1fr;
            }

            .chart-header {
                flex-direction: column;
                align-items: flex-start;
                gap: var(--spacing-sm);
            }
        }

        @media (max-width: 576px) {
            .summary-grid {
                grid-template-columns: 1fr;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .attendance-stats {
                grid-template-columns: 1fr;
            }

            .dashboard-header {
                padding: var(--spacing-lg);
            }

            .dashboard-header h1 {
                font-size: 1.5rem;
            }

            .card-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="container-fluid attendance-dashboard">
        <!-- Dashboard Header -->
        <header class="dashboard-header" role="banner">
            <h1>Student Attendance Management</h1>
            <p>Track and manage student attendance records with our intuitive system. Click on any class below to mark attendance.</p>
        </header>

        <!-- Summary Cards -->
        <div class="summary-grid">
            <article class="summary-card">
                <h2 class="summary-title">Total Classes</h2>
                <div class="summary-value">{{ $summary->total_classes ?? 0 }}</div>
                <div class="summary-subtext">
                    <i class="fas fa-chalkboard-teacher" aria-hidden="true"></i>
                    <span>This semester</span>
                </div>
            </article>

            <article class="summary-card">
                <h2 class="summary-title">Attendance Rate</h2>
                <div class="summary-value">
                    {{ $summary->total_marked > 0 ? round(($summary->total_present / $summary->total_marked) * 100, 2) : 0 }}%
                </div>
                <div class="summary-subtext">
                    <i class="fas fa-chart-line" aria-hidden="true"></i>
                    <span>Student attendance average</span>
                </div>
            </article>

            <article class="summary-card">
                <h2 class="summary-title">Pending Actions</h2>
                <div class="summary-value">{{ $pending_actions }}</div>
                <div class="summary-subtext">
                    <i class="fas fa-exclamation-circle" aria-hidden="true"></i>
                    <span>Attendance records to review</span>
                </div>
            </article>

            <article class="summary-card">
                <h2 class="summary-title">Total Hours</h2>
                <div class="summary-value">{{ $total_hours }} hrs</div>
                <div class="summary-subtext">
                    <i class="fas fa-clock" aria-hidden="true"></i>
                    <span>Completed this semester</span>
                </div>
            </article>
        </div>

        <!-- Statistics Section -->
        <section class="stats-container">
            <div class="stats-card">
                <h3>Attendance Statistics</h3>
                <div class="stats-grid">
                    <div class="stat-item">
                        <div class="stat-value">{{ $summary->total_marked }}</div>
                        <div class="stat-label">Overall</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-value">{{ $summary->total_present }}</div>
                        <div class="stat-label">Present</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-value">{{ $summary->total_absent }}</div>
                        <div class="stat-label">Absent</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-value">{{ $summary->total_late }}</div>
                        <div class="stat-label">Late</div>
                    </div>
                </div>
            </div>

            <div class="stats-card">
                <div class="chart-header">
                    <h3>Attendance Trends</h3>
                    <div class="summary-subtext">
                        <i class="fas fa-calendar-alt" aria-hidden="true"></i>
                        <span>Last 6 Weeks</span>
                    </div>
                </div>
                <div class="chart-container">
                    <canvas id="attendanceChart" aria-label="Attendance trends over the last 6 weeks" role="img"></canvas>
                </div>
            </div>

            <!-- Course-wise Attendance Chart -->
            <div class="stats-card">
                <div class="chart-header">
                    <h3>Course-wise Attendance</h3>
                    <div class="summary-subtext">
                        <i class="fas fa-book" aria-hidden="true"></i>
                        <span>Attendance by course</span>
                    </div>
                </div>
                <div class="chart-container">
                    <canvas id="courseAttendanceChart" aria-label="Course-wise attendance percentages" role="img"></canvas>
                </div>
            </div>
        </section>

        <!-- Success/Error Messages -->
        @if (session()->has('success'))
            <div class="message success-message" role="alert">
                <i class="fas fa-check-circle" style="color: var(--success); font-size: 1.5rem;" aria-hidden="true"></i>
                <div>{{ session()->get('success') }}</div>
            </div>
        @endif

        @if (session()->has('errors'))
            <div class="message error-message" role="alert">
                <i class="fas fa-exclamation-circle" style="color: var(--danger); font-size: 1.5rem;" aria-hidden="true"></i>
                <div>{{ session()->get('errors') }}</div>
            </div>
        @endif

        <!-- Tabs Navigation -->
        <nav class="attendance-tabs" aria-label="Attendance schedule tabs">
            <button class="tab-btn active" id="current-schedule-tab" onclick="openTab(event, 'current-schedule')" aria-selected="true" aria-controls="current-schedule">
                Current Schedule
            </button>
            <button class="tab-btn" id="allowed-schedule-tab" onclick="openTab(event, 'allowed-schedule')" aria-selected="false" aria-controls="allowed-schedule">
                Allowed Schedule
            </button>
        </nav>

        <!-- Current Schedule Tab -->
        <section id="current-schedule" class="tab-content active" role="tabpanel" aria-labelledby="current-schedule-tab">
            <div class="instruction-box">
                <i class="fas fa-info-circle" aria-hidden="true"></i>
                <span>You have only 24 hours to edit student's attendance after the class session</span>
            </div>

            <div class="card-grid">
                @foreach ($current_schedule as $current_schedules)
                    <article class="schedule-card">
                        <div class="schedule-header">
                            <h3>{{ $current_schedules->course_title }}</h3>
                            <div class="offer-type-badge">
                                {{ $current_schedules->offer_type ?? 'Regular' }}
                            </div>
                        </div>

                        <div class="schedule-meta">
                            <div class="meta-item">
                                <i class="fas fa-barcode" aria-hidden="true"></i>
                                <span>{{ $current_schedules->offer_no }}</span>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-graduation-cap" aria-hidden="true"></i>
                                <span>{{ $current_schedules->program }}</span>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-clock" aria-hidden="true"></i>
                                <span>{{ $current_schedules->time }}</span>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-calendar-day" aria-hidden="true"></i>
                                <span>{{ $current_schedules->day }}</span>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-credit-card" aria-hidden="true"></i>
                                <span>{{ $current_schedules->crhrs }} Credit Hours</span>
                            </div>
                        </div>

                        <div class="action-buttons">
                            <form method="GET" action="{{ route('enter_attendace') }}" target="_blank">
                                @csrf
                                <input type="hidden" name="offer_no" value="{{ $current_schedules->offer_no }}">
                                <input type="hidden" name="emp_id" value="{{ $current_schedules->emp_id }}">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-user-edit" aria-hidden="true"></i> Mark Attendance
                                </button>
                            </form>

                            <form method="POST" action="{{ route('std-att-absent-present') }}" target="_blank">
                                @csrf
                                <input type="hidden" name="offer_no" value="{{ $current_schedules->offer_no }}">
                                <input type="hidden" name="emp_id" value="{{ $current_schedules->emp_id }}">
                                <button type="submit" class="btn btn-outline">
                                    <i class="fas fa-print" aria-hidden="true"></i> Print Sheet
                                </button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

        <!-- Allowed Schedule Tab -->
        <section id="allowed-schedule" class="tab-content" role="tabpanel" aria-labelledby="allowed-schedule-tab">
            <div class="card-grid">
                @foreach ($result as $results)
                    <article class="schedule-card">
                        <div class="schedule-header">
                            <h3>{{ $results->course_title }}</h3>
                            <div class="offer-type-badge">
                                {{ $results->offer_type }}
                            </div>
                        </div>

                        <div class="schedule-meta">
                            <div class="meta-item">
                                <i class="fas fa-id-card" aria-hidden="true"></i>
                                <span>Offer ID: {{ $results->offer_id }}</span>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-barcode" aria-hidden="true"></i>
                                <span>{{ $results->offer_no }}</span>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-user-tie" aria-hidden="true"></i>
                                <span>{{ $results->teacher }}</span>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-graduation-cap" aria-hidden="true"></i>
                                <span>{{ $results->program }}</span>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-credit-card" aria-hidden="true"></i>
                                <span>{{ $results->crhrs ?? '--' }} CrHrs</span>
                            </div>
                        </div>

                        <div class="action-buttons">
                            <form method="POST" action="{{ route('std-att-absent-present') }}" target="_blank">
                                @csrf
                                <input type="hidden" name="offer_no" value="{{ $results->offer_no }}">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-print" aria-hidden="true"></i> Print Sheet
                                </button>
                            </form>

                            <button class="btn btn-outline view-analytics-btn" data-offer="{{ $results->offer_no }}">
                                <i class="fas fa-chart-line" aria-hidden="true"></i> View Analytics
                            </button>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    </div>

  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Initialize all functionality when DOM is loaded
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize charts
        initAttendanceChart();
        initCourseAttendanceChart();

        // Set up tab functionality
        setupTabs();

        // Set up analytics buttons
        setupAnalyticsButtons();
    });

    // Initialize attendance trend chart
    function initAttendanceChart() {
        const ctx = document.getElementById('attendanceChart').getContext('2d');
        if (!ctx) return;

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: {!! json_encode(array_map(fn($x) => 'Week ' . $x->week_no, $attendanceChart)) !!},
                datasets: [{
                    label: 'Attendance Rate',
                    data: {!! json_encode(array_map(fn($x) => $x->percentage, $attendanceChart)) !!},
                    borderColor: '#4361ee',
                    backgroundColor: 'rgba(67, 97, 238, 0.1)',
                    borderWidth: 3,
                    pointBackgroundColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                    pointHoverRadius: 7,
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: 'rgba(26, 26, 46, 0.9)',
                        titleFont: {
                            family: 'Poppins, sans-serif',
                            size: 14
                        },
                        bodyFont: {
                            family: 'Poppins, sans-serif',
                            size: 13
                        },
                        padding: 12,
                        cornerRadius: 8,
                        displayColors: false,
                        callbacks: {
                            label: function(context) {
                                return `Attendance: ${context.parsed.y}%`;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100,
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        },
                        ticks: {
                            font: {
                                family: 'Poppins, sans-serif'
                            },
                            callback: function(value) {
                                return value + '%';
                            }
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            font: {
                                family: 'Poppins, sans-serif'
                            }
                        }
                    }
                },
                animation: {
                    duration: 2000,
                    easing: 'easeOutQuart'
                }
            }
        });
    }

    // Initialize course attendance chart
    function initCourseAttendanceChart() {
        const courseCtx = document.getElementById('courseAttendanceChart');
        if (!courseCtx) return;

        // Extract course data from PHP
        const courseData = {!! json_encode($courseWiseSummary) !!};
        const courseLabels = courseData.map(course => course.course_title);
        const attendancePercentages = courseData.map(course => course.attendance_percentage);

        // Create gradient for bars
        const gradient = courseCtx.getContext('2d').createLinearGradient(0, 0, 0, 300);
        gradient.addColorStop(0, 'rgba(67, 97, 238, 0.8)');
        gradient.addColorStop(1, 'rgba(76, 201, 240, 0.6)');

        new Chart(courseCtx, {
            type: 'bar',
            data: {
                labels: courseLabels,
                datasets: [{
                    label: 'Attendance Percentage',
                    data: attendancePercentages,
                    backgroundColor: gradient,
                    borderColor: 'rgba(67, 97, 238, 1)',
                    borderWidth: 1,
                    borderRadius: 6,
                    maxBarThickness: 40
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: 'rgba(26, 26, 46, 0.9)',
                        titleFont: {
                            family: 'Poppins, sans-serif',
                            size: 14
                        },
                        bodyFont: {
                            family: 'Poppins, sans-serif',
                            size: 13
                        },
                        padding: 12,
                        cornerRadius: 8,
                        displayColors: false,
                        callbacks: {
                            title: function(tooltipItems) {
                                const course = courseData[tooltipItems[0].dataIndex];
                                return course.course_title;
                            },
                            label: function(context) {
                                const course = courseData[context.dataIndex];
                                return [
                                    `Offer: ${course.offer_no}`,
                                    `Type: ${course.offer_type}`,
                                    `Classes: ${course.total_classes}`,
                                    `Present: ${course.total_present} | Absent: ${course.total_absent} | Late: ${course.total_late}`,
                                    `Attendance: ${course.attendance_percentage}%`
                                ];
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100,
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        },
                        ticks: {
                            font: {
                                family: 'Poppins, sans-serif'
                            },
                            callback: function(value) {
                                return value + '%';
                            }
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            font: {
                                family: 'Poppins, sans-serif',
                                size: 11
                            },
                            maxRotation: 45,
                            minRotation: 45,
                            autoSkip: true,
                            maxTicksLimit: 10
                        }
                    }
                },
                animation: {
                    duration: 1500,
                    easing: 'easeOutQuart'
                }
            }
        });
    }

    // Set up tab functionality
    function setupTabs() {
        // Show the first tab by default
        const defaultTab = document.querySelector('.tab-content.active') ||
                          document.querySelector('.tab-content');
        const defaultTabBtn = document.querySelector('.tab-btn.active') ||
                             document.querySelector('.tab-btn');

        if (defaultTab && defaultTabBtn) {
            defaultTab.style.display = 'block';
            defaultTabBtn.classList.add('active');
        }

        // Add click event to all tab buttons
        const tabButtons = document.querySelectorAll('.tab-btn');
        tabButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                openTab(e, this.getAttribute('data-tab') || this.getAttribute('onclick').match(/'([^']+)'/)[1]);
            });
        });
    }

    // Tab functionality
    function openTab(evt, tabName) {
        // Hide all tab content
        const tabContents = document.querySelectorAll(".tab-content");
        tabContents.forEach(tab => {
            tab.style.display = 'none';
            tab.classList.remove("active");
        });

        // Remove active class from all tab buttons
        const tabButtons = document.querySelectorAll(".tab-btn");
        tabButtons.forEach(btn => {
            btn.classList.remove("active");
        });

        // Show the current tab and add active class to the button
        const currentTab = document.getElementById(tabName);
        if (currentTab) {
            currentTab.style.display = 'block';
            currentTab.classList.add("active");
        }

        if (evt && evt.currentTarget) {
            evt.currentTarget.classList.add("active");
        } else {
            // Find the button that corresponds to this tab and activate it
            const correspondingBtn = document.querySelector(`[data-tab="${tabName}"], [onclick*="${tabName}"]`);
            if (correspondingBtn) {
                correspondingBtn.classList.add("active");
            }
        }

        // Trigger a resize event to ensure charts render correctly
        window.dispatchEvent(new Event('resize'));
    }

    // Set up analytics buttons
    function setupAnalyticsButtons() {
        document.querySelectorAll('.view-analytics-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const offerNo = this.getAttribute('data-offer');
                showCourseAnalytics(offerNo);
            });
        });
    }

    // Show course analytics (placeholder for actual implementation)
    function showCourseAnalytics(offerNo) {
        // In a real application, this would fetch data and show a modal or navigate to a detail page
        console.log(`Showing analytics for course offer: ${offerNo}`);

        // Example implementation with a simple modal
        const modalHtml = `
            <div class="analytics-modal" style="
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0,0,0,0.5);
                display: flex;
                justify-content: center;
                align-items: center;
                z-index: 1000;
            ">
                <div style="
                    background: white;
                    padding: 20px;
                    border-radius: 12px;
                    width: 80%;
                    max-width: 600px;
                    max-height: 80vh;
                    overflow-y: auto;
                ">
                    <h2>Analytics for Course: ${offerNo}</h2>
                    <p>Detailed analytics would be shown here in a real application.</p>
                    <p>This might include:</p>
                    <ul>
                        <li>Attendance trends over time</li>
                        <li>Student participation statistics</li>
                        <li>Comparison with other courses</li>
                        <li>Predictive analytics</li>
                    </ul>
                    <button onclick="this.closest('.analytics-modal').remove()" style="
                        padding: 10px 20px;
                        background: #4361ee;
                        color: white;
                        border: none;
                        border-radius: 6px;
                        cursor: pointer;
                    ">Close</button>
                </div>
            </div>
        `;

        // Add the modal to the page
        document.body.insertAdjacentHTML('beforeend', modalHtml);
    }

    // Handle form submissions with loading states
    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', function(e) {
            const button = this.querySelector('button[type="submit"]');
            if (button) {
                // Add loading state
                const originalText = button.innerHTML;
                button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
                button.disabled = true;

                // Revert after 5 seconds (in case of error)
                setTimeout(() => {
                    button.innerHTML = originalText;
                    button.disabled = false;
                }, 5000);
            }
        });
    });

    // Add print functionality for better user experience
    function printAttendanceSheet(offerNo, empId = null) {
        // In a real application, this would open a print-optimized page
        console.log(`Printing attendance sheet for offer: ${offerNo}, employee: ${empId}`);
        window.open(`/print-attendance/${offerNo}${empId ? '/' + empId : ''}`, '_blank');
    }

    // Make functions available globally (for onclick attributes in HTML)
    window.openTab = openTab;
    window.printAttendanceSheet = printAttendanceSheet;
</script>

@endsection
