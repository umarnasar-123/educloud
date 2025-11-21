@extends('layout.main')
@section('title', 'Q-Bank Offern No List')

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
        
        --shadow-sm: 0 1px 3px rgba(0,0,0,0.12), 0 1px 2px rgba(0,0,0,0.24);
        --shadow-md: 0 4px 6px rgba(0,0,0,0.1), 0 1px 3px rgba(0,0,0,0.08);
        --shadow-lg: 0 10px 25px rgba(0,0,0,0.1), 0 5px 10px rgba(0,0,0,0.05);
        --shadow-xl: 0 20px 40px rgba(0,0,0,0.15), 0 10px 10px rgba(0,0,0,0.05);
        
        --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        --transition-fast: all 0.15s ease-in-out;
    }

    /* Header Section */
    .questions-header {
        background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        color: white;
        padding: 2rem;
        border-radius: 12px;
        margin-bottom: 2rem;
        box-shadow: var(--shadow-xl);
        position: relative;
        overflow: hidden;
        z-index: 1;
    }
    

    .questions-header::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: linear-gradient(
            to bottom right,
            rgba(76, 201, 240, 0.1),
            rgba(67, 97, 238, 0.1),
            rgba(247, 37, 133, 0.1)
        );
        transform: rotate(45deg);
        z-index: -1;
        animation: gradientRotate 15s linear infinite;
    }

    @keyframes gradientRotate {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    .questions-header h2 {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
        text-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .questions-header h4 {
        font-weight: 400;
        opacity: 0.9;
        max-width: 800px;
    }

    /* Question Cards */
    .question-card {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        box-shadow: var(--shadow-md);
        transition: var(--transition);
        border-left: 4px solid var(--primary);
        position: relative;
        overflow: hidden;
    }

    .question-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-lg);
    }

    .question-card::after {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, rgba(67, 97, 238, 0.05) 0%, rgba(76, 201, 240, 0.05) 100%);
        z-index: -1;
    }

    .question-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 1rem;
        position: relative;
    }

    .question-title {
        font-size: 1.25rem;
        font-weight: 600;
        color: var(--primary);
        flex: 1;
    }

    .question-badge {
        background: var(--primary);
        color: white;
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        margin-left: 1rem;
    }

    .question-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
        margin-bottom: 1rem;
    }

    .meta-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.9rem;
        color: var(--gray);
    }

    .meta-item i {
        color: var(--primary);
    }

    .question-stats {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 1rem;
    }

    .stat-pill {
        background: rgba(76, 201, 240, 0.1);
        color: var(--success);
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .stat-pill.warning {
        background: rgba(248, 150, 30, 0.1);
        color: var(--warning);
    }

    .action-buttons {
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem;
        margin-top: 1rem;
    }

    .btn {
        padding: 0.75rem 1.25rem;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.85rem;
        transition: var(--transition);
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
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

    .btn-success {
        background: linear-gradient(135deg, var(--success) 0%, #3a56d4 100%);
        color: white;
    }

    .btn-warning {
        background: linear-gradient(135deg, var(--warning) 0%, #b5179e 100%);
        color: white;
    }

    .btn-danger {
        background: linear-gradient(135deg, var(--danger) 0%, #f72585 100%);
        color: white;
    }

    /* Animations */
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
    }

    .pulse-animation {
        animation: pulse 2s infinite;
    }

    /* Success/Error Messages */
    .success-message {
        background: rgba(76, 201, 240, 0.1);
        border-left: 4px solid var(--success);
        padding: 1rem;
        border-radius: 4px;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 1rem;
        animation: slideIn 0.5s ease-out;
    }

    .error-message {
        background: rgba(239, 35, 60, 0.1);
        border-left: 4px solid var(--danger);
        padding: 1rem;
        border-radius: 4px;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 1rem;
        animation: shake 0.5s ease-out;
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

    /* Responsive Adjustments */
    @media (max-width: 768px) {
        .question-header {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .question-badge {
            margin-left: 0;
            margin-top: 0.5rem;
        }
        
        .action-buttons {
            flex-direction: column;
        }
        
        .btn {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<div class="container-fluid py-4">
    <!-- Header Section -->
    <div class="questions-header">
        <h2>Q-Bank Question Management</h2>
        <h4>Create, view, and manage questions for your courses. This feature is available to authorized faculty members only.</h4>
    </div>

    <!-- Success/Error Messages -->
    @if (session()->has('success'))
        <div class="success-message">
            <i class="fas fa-check-circle" style="color: var(--success); font-size: 1.5rem;"></i>
            <div>{{ session()->get('success') }}</div>
        </div>
    @endif

    @if (session()->has('errors'))
        <div class="error-message">
            <i class="fas fa-exclamation-circle" style="color: var(--danger); font-size: 1.5rem;"></i>
            <div>{{ session()->get('errors') }}</div>
        </div>
    @endif

    <!-- Question Cards Grid -->
    <div class="row">
        @foreach ($offer_no_informations as $key => $item)
            @php
                $count = $questionCounts[$item->course_id] ?? 0;
                $canGeneratePaper = $count >= 30;
                $isExceptionUser = false; // Add your exception logic here
            @endphp

            <div class="col-md-6 col-lg-4 mb-4">
                <div class="question-card" data-aos="fade-up" data-aos-delay="{{ $key * 50 }}">
                    <div class="question-header">
                        <h3 class="question-title">{{ $item->course_title }}</h3>
                        <span class="question-badge">{{ $item->offer_no }}</span>
                    </div>
                    
                    <div class="question-meta">
                        <div class="meta-item">
                            <i class="fas fa-user-tie"></i>
                            <span>{{ $item->teacher }}</span>
                        </div>
                        <div class="meta-item">
                            <i class="fas fa-graduation-cap"></i>
                            <span>{{ $item->program_short_name }}</span>
                        </div>
                        <div class="meta-item">
                            <i class="fas fa-university"></i>
                            <span>{{ $item->faculty_short_name }}</span>
                        </div>
                        <div class="meta-item">
                            <i class="fas fa-tag"></i>
                            <span>{{ $item->offer_type }}</span>
                        </div>
                    </div>
                    
                    <div class="question-stats">
                        <span class="stat-pill {{ $canGeneratePaper ? '' : 'warning' }}">
                            <i class="fas fa-question-circle"></i>
                            {{ $count }} Questions
                        </span>
                        <span class="stat-pill">
                            <i class="fas fa-calendar-alt"></i>
                            Sem: {{ $item->semester_name }}
                        </span>
                    </div>

                    <div class="action-buttons">
                        <!-- Add Question Button -->
                        <a target="_blank" href="{{ url('/f-question/create/' . base64_encode($item->offer_no)) }}" 
                           class="btn btn-primary">
                            <i class="fas fa-plus-circle"></i> Add Question
                        </a>
                        
                        <!-- View Questions Button -->
                        <a target="_blank" href="{{ url('/f-questions/list/by/t/' . base64_encode($item->offer_no)) }}" 
                           class="btn btn-outline">
                            <i class="fas fa-eye"></i> View All
                        </a>
                        
                        <!-- Import Questions Button (Conditional) -->
                        @if ($item->faculty_id != 4 || $isExceptionUser)
                            <a target="_blank" href="{{ url('/f-question/import/f/' . base64_encode($item->offer_no)) }}" 
                               class="btn btn-success">
                                <i class="fas fa-file-import"></i> Import
                            </a>
                        @endif
                        
                        <!-- Objective Paper Button (Conditional) -->
                        @if ($canGeneratePaper)
                            @if (($switch_On_Or_Off && in_array($item->faculty_id, [1, 2, 6, 7, 3, 5]) && !in_array($item->program_id, [15])) || 
                                 ($switch_On_Or_Off && in_array($item->program_id, [15])))
                                <a target="_blank" href="{{ url('/f-question/paper/list/p/' . base64_encode($item->offer_no)) }}" 
                                   class="btn btn-danger">
                                    <i class="fas fa-file-alt"></i> Paper List
                                </a>
                            @endif
                        @else
                            <button class="btn btn-danger objective-paper-btn" 
                                    data-offer_no="{{ $item->offer_no }}"
                                    style="cursor: not-allowed; opacity: 0.7;">
                                <i class="fas fa-file-alt"></i> Paper List
                            </button>
                        @endif
                        
                        <!-- Subjective Questions Button (Conditional) -->
                        @if ($switch_On_Or_Off && $item->faculty_id == 4)
                            <a target="_blank" href="{{ url('/f-questions/subjective/list/by/t/' . base64_encode($item->offer_no)) }}" 
                               class="btn btn-warning">
                                <i class="fas fa-pen-fancy"></i> Subjective
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

<!-- AOS Animation Library -->
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    // Initialize AOS animations
    AOS.init({
        duration: 800,
        easing: 'ease-in-out',
        once: true
    });

    // Objective paper button click handler
    document.querySelectorAll('.objective-paper-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const offerNo = this.getAttribute('data-offer_no');
            
            Swal.fire({
                title: 'Minimum Questions Required!',
                text: 'You need at least 30 questions to generate a paper for this course',
                icon: 'warning',
                confirmButtonText: 'Okay',
                customClass: {
                    popup: 'swal-custom-popup',
                    confirmButton: 'swal-custom-button'
                }
            });
        });
    });

    // Add hover effect to cards
    document.querySelectorAll('.question-card').forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px)';
            this.style.boxShadow = '0 10px 25px rgba(0, 0, 0, 0.1)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = '';
            this.style.boxShadow = '';
        });
    });
</script>

@endsection