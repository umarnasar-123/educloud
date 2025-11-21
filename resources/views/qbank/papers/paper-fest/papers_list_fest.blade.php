@extends('layout.main')
@section('title', 'Paper Management')

<link
    href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Roboto:wght@300;400;500;700&display=swap"
    rel="stylesheet">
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
        --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.12), 0 1px 2px rgba(0, 0, 0, 0.24);
        --shadow-md: 0 4px 6px rgba(0, 0, 0, 0.1), 0 1px 3px rgba(0, 0, 0, 0.08);
        --shadow-lg: 0 10px 25px rgba(0, 0, 0, 0.1), 0 5px 10px rgba(0, 0, 0, 0.05);
        --shadow-xl: 0 20px 40px rgba(0, 0, 0, 0.15), 0 10px 10px rgba(0, 0, 0, 0.05);
        --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
    }

    body {
        font-family: 'Poppins', sans-serif;
        background-color: #f5f7ff;
        color: var(--dark);
        line-height: 1.6;
        margin: 0;
        padding: 0;
    }

    .container-fluid {
        padding: 20px;
    }


    /* Card styling */
    .modern-card {
        background: white;
        border-radius: 16px;
        box-shadow: var(--shadow-lg);
        overflow: hidden;
        transition: var(--transition);
        margin-bottom: 24px;
        border: none;
    }

    .modern-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-xl);
    }

    .card-header {
        background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        color: white;
        padding: 20px 25px;
        border-bottom: none;
        position: relative;
    }

    .card-header h4 {
        margin: 0;
        font-weight: 600;
        font-size: 1.5rem;
    }

    .card-body {
        padding: 25px;
    }

    /* Alert styling */
    .modern-alert {
        background: white;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 24px;
        box-shadow: var(--shadow-md);
        border-left: 4px solid var(--primary);
    }

    .modern-alert h3 {
        color: var(--primary);
        margin-top: 0;
        font-weight: 600;
    }

    .modern-alert ol {
        padding-left: 20px;
    }

    .modern-alert li {
        margin-bottom: 10px;
        color: var(--dark);
    }

    /* Button styling */


    .btn-modern {
        border-radius: 30px;
        padding: 10px 20px;
        font-weight: 500;
        transition: var(--transition);
        border: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-modern i {
        font-size: 18px;
    }

    .btn-primary-modern {
        background: var(--primary);
        color: white;
    }

    .btn-primary-modern:hover {
        background: var(--secondary);
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
        color: white;
    }

    .btn-dark-modern {
        background-color: #2b2428;
        color: #fff;
    }

    .btn-dark-modern:hover {
        background: #5a6268;
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
        color: white;
    }

    .btn-warning-modern {
        background: var(--warning);
        color: white;
    }

    .btn-warning-modern:hover {
        background: #e0861a;
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
        color: white;
    }

    .btn-success-modern {
        background: var(--success);
        color: white;
    }

    /* Badge styling */
    .badge-modern {
        border-radius: 20px;
        padding: 8px 15px;
        font-weight: 500;
    }

    .badge-success-modern {
        background: rgba(76, 201, 240, 0.15);
        color: var(--success);
    }

    .offer-badge {
        background: var(--primary);
        color: white;
        padding: 6px 15px;
        border-radius: 20px;
        font-weight: 600;
        position: relative;
        display: inline-block;
    }

    .offer-badge:after {
        content: '';
        width: 0;
        height: 0;
        position: absolute;
        right: -10px;
        top: 50%;
        transform: translateY(-50%);
        border-left: 10px solid var(--primary);
        border-top: 10px solid transparent;
        border-bottom: 10px solid transparent;
    }

    /* Table styling */
    .table-modern {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: var(--shadow-sm);
    }

    .table-modern thead {
        background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        color: white;
    }

    .table-modern th {
        padding: 15px;
        font-weight: 500;
        text-align: left;
    }

    .table-modern td {
        padding: 15px;
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        vertical-align: middle;
    }

    .table-modern tbody tr {
        transition: var(--transition);
        background: white;
    }

    .table-modern tbody tr:hover {
        background: #f8f9fa;
        transform: translateX(5px);
    }

    .table-modern tbody tr:last-child td {
        border-bottom: none;
    }

    /* Video section styling */
    .video-section {
        text-align: center;
        padding: 30px;
    }

    .video-section h2 {
        color: var(--primary);
        margin-bottom: 20px;
        font-weight: 600;
    }

    .video-container {
        border: 5px solid var(--primary);
        border-radius: 12px;
        padding: 10px;
        display: inline-block;
        background: white;
        box-shadow: var(--shadow-lg);
    }

    video {
        border-radius: 8px;
        max-width: 100%;
        height: auto;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .table-modern {
            display: block;
            overflow-x: auto;
        }

        .card-body {
            padding: 15px;
        }

        .btn-modern {
            padding: 8px 15px;
            font-size: 0.9rem;
        }
    }
</style>
@section('main')

    <div class="container-fluid">


        <!-- Alert section -->
        <div class="modern-alert" data-aos="fade-up">
            <h3><i class="material-icons-round">info</i> Important Notes:</h3>
            <ol>
                <li>Before setting up the paper, please go to the <strong>View Questions</strong> section to review your
                    <strong>meta data</strong>, ensuring the paper is configured correctly.
                </li>
                <li>Before providing the questions, ensure that the metadata for both Mid Term and Final Term is displayed
                    for review.</li>
                <li>If no questions are available in <strong>Hard</strong>, <strong>Moderate</strong>, or
                    <strong>Easy</strong> columns, ensure to keep as <strong>zero</strong> in those columns.
                </li>
                <li>Please make sure to select one option from the available radio buttons under <strong>'Select Paper Term
                        Type:'</strong> before proceeding.</li>
                <li>If you want to include questions from the <strong>Mid Term</strong> in the <strong>Final Term</strong>
                    paper, you can add a row to include Mid Term questions.</li>
                <li>If you encounter an issue where the <strong>Number of Questions</strong> column is empty after saving,
                    please contact the <strong>System Department</strong>.</li>
            </ol>
        </div>

        <!-- Setup Paper button -->
        <div class="text-right mb-4" data-aos="fade-left">
            @php
                $paperCountforDental = DB::table('qb_fest_paper')
                    ->where('qb_fest_paper.offer_no', $offer_no)
                    ->where('program_id', '15')
                    ->count();
            @endphp

            @if (count($getOffer_no_with_info) > 1)
                <a href="javascript:void(0)" disabled
                    onclick="showAlert('Paper has already been created. You cannot Setup it again.')"
                    class="btn btn-primary-modern" style="display: inline-flex;background-color: #2b2428;color: white;"
                    title="Button has been disabled because the paper has already been created">
                    <i class="material-icons-round" style="margin-top: -2px;">add_circle</i> Setup Paper
                </a>
            @elseif ($paperCountforDental > 0)
                <a href="javascript:void(0)" disabled
                    onclick="showAlert('Paper has already been created. You cannot Setup it again.')"
                    class="btn btn-primary-modern" style="display: inline-flex;background-color: #2b2428;color: white;"
                    title="Button has been disabled because the paper has already been created">
                    <i class="material-icons-round" style="margin-top: -2px;">add_circle</i> Setup Paper
                </a>
            @else
                <a href="javascript:void(0)"
                    onclick="confirmPaperCreation('{{ url('/f-question/paper/create/cp/' . base64_encode($offer_no)) }}')"
                    class="btn btn-primary-modern" style="display: inline-flex;background-color: #2b2428;color: white;">
                    <i class="material-icons-round" style="margin-top: -2px;">add_circle</i> Setup Paper
                </a>
            @endif
        </div>

        <!-- Paper List table -->
        <div class="modern-card" data-aos="fade-up">
            <div class="card-header">
                <h4><i class="material-icons-round">article</i> Paper List</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table-modern">
                        <thead>
                            <tr>
                                <th>S.No</th>
                                <th>Program</th>
                                <th>Faculty</th>
                                <th>Offer No</th>
                                <th>Course Title</th>
                                <th>Offer Type</th>
                                <th>No.Questions</th>
                                <th>Paper Term</th>
                                <th>Paper Duration</th>
                                <th>Created On</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($getOffer_no_with_info as $key => $item)
                                @php
                                    $questionHard = DB::table('qb_paper_questions_fest')
                                        ->where('qb_fest_paper_id', $item->id)
                                        ->where('difficulty_index', 'Hard')
                                        ->count();
                                    $questionModerate = DB::table('qb_paper_questions_fest')
                                        ->where('qb_fest_paper_id', $item->id)
                                        ->where('difficulty_index', 'Moderate')
                                        ->count();
                                    $questionEasy = DB::table('qb_paper_questions_fest')
                                        ->where('qb_fest_paper_id', $item->id)
                                        ->where('difficulty_index', 'Easy')
                                        ->count();
                                @endphp
                                <tr>
                                    <td>{{ ++$key }}</td>
                                    <td>{{ $item->programs_program_short_name }}</td>
                                    <td>{{ $item->faculties_faculty_short_name }}</td>
                                    <td><span class="offer-badge">{{ $item->offer_no }}</span></td>
                                    <td>{{ $item->courses_course_title }}</td>
                                    <td>{{ $item->offer_type }}</td>
                                    <td>
                                        <div>
                                            <span class="badge badge-modern"
                                                style="background: rgba(239, 35, 60, 0.15); color: var(--danger);">Hard:
                                                {{ $questionHard }}</span>
                                            <span class="badge badge-modern"
                                                style="background: rgba(248, 150, 30, 0.15); color: var(--warning);">Moderate:
                                                {{ $questionModerate }}</span>
                                            <span class="badge badge-modern"
                                                style="background: rgba(76, 201, 240, 0.15); color: var(--success);">Easy:
                                                {{ $questionEasy }}</span>
                                        </div>
                                    </td>
                                    <td><span class="badge badge-success-modern">{{ $item->paper_term ?? '' }}</span></td>
                                    <td>{{ isset($item->paper_time) ? $item->paper_time . ' minutes ' : '0 minutes' }}</td>
                                    <td>{{ \Carbon\Carbon::parse($item->created_at)->diffForHumans() }}</td>
                                    <td>
                                        <a href="javascript:void(0)" class="btn btn-success-modern btn-sm">
                                            <i class="material-icons-round">check_circle</i> Paper Setup Successfully
                                        </a>
                                        @php
                                            $program_by_ob_implement_n_or_y = DB::table('programs')
                                                ->select('obe_implementation')
                                                ->where('program_id', $item->program_id)
                                                ->first();
                                        @endphp
                                        @if (
                                            $item->faculty_id == '1' &&
                                                $item->q_view_status == '1' &&
                                                $item->offer_type == 'Fall-2024' &&
                                                $program_by_ob_implement_n_or_y->obe_implementation == 'Y')
                                            <br>
                                            <form id="dynamicForm_{{ $item->id }}" class="form pt-3" method="POST"
                                                action="" target="_blank">
                                                @csrf
                                                <input type="hidden" value="{{ base64_encode($item->id) }}"
                                                    name="paramerer_1">
                                                <input type="hidden" value="{{ base64_encode($item->offer_type) }}"
                                                    name="paramerer_2">
                                                <button type="button" data-row-id="{{ $item->id }}"
                                                    class="btn btn-warning-modern btn-sm viewButton">
                                                    <i class="material-icons-round">visibility</i> View
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Video section -->
        <div class="modern-card" data-aos="fade-up">
            <div class="card-header">
                <h4><i class="material-icons-round">ondemand_video</i> How To Paper Setup</h4>
            </div>
            <div class="card-body">
                <div class="video-section">
                    <div class="video-container">
                        <video width="1000" controls muted>
                            <source src="{{ asset('public/assets/demo-video/paper_setup_demo_new.mp4') }}"
                                type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    </div>
                </div>
            </div>
        </div>
    </div>


@endsection
@section('script')

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            AOS.init({
                duration: 800,
                easing: 'ease-in-out',
                once: true
            });

            // Add event listeners to all buttons with the class "viewButton"
            const buttons = document.querySelectorAll('.viewButton');
            buttons.forEach(function(button) {
                button.addEventListener('click', function() {
                    const randomString = generateRandomString(32);
                    const rowId = this.getAttribute('data-row-id');
                    const form = document.getElementById(`dynamicForm_${rowId}`);

                    if (form) {
                        const actionUrl = "{{ url('fest') }}/" + randomString;
                        form.action = actionUrl;
                        form.submit();
                    }
                });
            });
        });

        // Function to generate a random string
        function generateRandomString(length) {
            const characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
            let result = '';
            for (let i = 0; i < length; i++) {
                result += characters.charAt(Math.floor(Math.random() * characters.length));
            }
            return result;
        }

        // Show alert for disabled button
        function showAlert(message) {
            // Using a simple alert for demonstration
            alert(message);
        }

        // Confirmation alert for paper creation
        function confirmPaperCreation(url) {
            if (confirm('You can only create this paper once. Please proceed carefully. Are you sure?')) {
                window.location.href = url;
            }
        }
    </script>
@endsection
