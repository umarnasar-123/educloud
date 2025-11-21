@extends('layout.main')
@section('title', 'Import Question')
@section('style')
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
        --shadow-md: 0 4px 6px rgba(67,97,238,0.08), 0 1px 3px rgba(67,97,238,0.08);
        --shadow-lg: 0 10px 25px rgba(67,97,238,0.10), 0 5px 10px rgba(67,97,238,0.05);
        --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
    }
    body { background: #f5f7ff; }
    .modern-card {
        background: #fff;
        border-radius: 18px;
        box-shadow: var(--shadow-md);
        overflow: hidden;
        margin-bottom: 32px;
        transition: var(--transition);
        border: 1px solid rgba(67,97,238,0.08);
        animation: fadeIn 0.7s ease;
    }
    .modern-card-header {
        background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        color: #fff;
        padding: 28px 32px 18px 32px;
        border-radius: 18px 18px 0 0;
        box-shadow: 0 2px 8px rgba(67,97,238,0.08);
    }
    .modern-card-title {
        font-size: 2rem;
        font-weight: 700;
        margin: 0;
        letter-spacing: 1px;
    }
    .modern-card-body {
        padding: 32px;
    }
    .modern-input-group {
        margin-bottom: 28px;
        position: relative;
    }
    .modern-input-group label {
        font-weight: 600;
        color: var(--primary);
        margin-bottom: 8px;
        display: block;
        letter-spacing: 0.5px;
    }
    .modern-input, .modern-select, .modern-textarea {
        width: 100%;
        padding: 14px 16px;
        border-radius: 10px;
        border: 1.5px solid #e0e7ff;
        background: #f8faff;
        font-size: 1rem;
        color: var(--dark);
        box-shadow: 0 2px 8px rgba(67,97,238,0.03);
        transition: border 0.3s, box-shadow 0.3s;
    }
    .modern-input:focus, .modern-select:focus, .modern-textarea:focus {
        border: 1.5px solid var(--primary);
        box-shadow: 0 0 0 2px var(--primary-light);
        outline: none;
    }
    .modern-upload-area {
        border: 2px dashed var(--primary);
        border-radius: 12px;
        background: #f8faff;
        padding: 32px 20px;
        text-align: center;
        margin-bottom: 24px;
        transition: border 0.3s, box-shadow 0.3s;
    }
    .modern-upload-area input[type="file"] {
        display: none;
    }
    .modern-upload-label {
        display: inline-block;
        padding: 10px 24px;
        background: linear-gradient(90deg, var(--primary) 0%, var(--success) 100%);
        color: #fff;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        margin-bottom: 10px;
        transition: background 0.3s;
    }
    .modern-upload-label:hover {
        background: linear-gradient(90deg, var(--accent) 0%, var(--primary) 100%);
    }
    .modern-btn {
        background: linear-gradient(90deg, var(--primary) 0%, var(--success) 100%);
        color: #fff;
        border: none;
        border-radius: 10px;
        padding: 14px 38px;
        font-size: 1.1rem;
        font-weight: 700;
        box-shadow: 0 4px 16px rgba(67,97,238,0.13);
        cursor: pointer;
        transition: background 0.3s, transform 0.2s;
    }
    .modern-btn:hover {
        background: linear-gradient(90deg, var(--accent) 0%, var(--primary) 100%);
        transform: translateY(-2px) scale(1.03);
    }
    .select2-container--default .select2-selection--single {
        background: #f8faff;
        border: 1.5px solid #e0e7ff;
        border-radius: 10px;
        height: 48px;
        display: flex;
        align-items: center;
        font-size: 1rem;
        transition: border 0.3s, box-shadow 0.3s;
    }
    .select2-container--default .select2-selection--single:focus,
    .select2-container--default .select2-selection--single.select2-selection--focus {
        border: 1.5px solid var(--primary);
        box-shadow: 0 0 0 2px var(--primary-light);
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: var(--dark);
        line-height: 48px;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 48px;
    }
    .modern-info {
        color: var(--primary);
        font-size: 1rem;
        font-weight: 600;
        margin-top: 10px;
        margin-bottom: 35px;
    }
    .modern-error {
        color: var(--danger);
        font-size: 1rem;
        font-weight: 600;
        margin-top: 10px;
        margin-bottom: 35px;
    }
    @media (max-width: 768px) {
        .modern-card-body {
            padding: 18px;
        }
        .modern-card-header {
            padding: 18px 18px 10px 18px;
        }
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Card Styles */
    .card {
        border: none;
        border-radius: 15px;
        background: linear-gradient(145deg, #ffffff 0%, #f8f9fa 100%);
        box-shadow: 0 10px 30px rgba(0, 194, 130, 0.1);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        overflow: hidden;
        margin-bottom: 25px;
        position: relative;
        z-index: 1;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0, 194, 130, 0.2);
    }

    .card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 5px;
        background: linear-gradient(90deg, var(--primary), var(--secondary));
        z-index: 2;
    }

    .card-title {
        color: var(--dark);
        font-weight: 600;
        position: relative;
        padding-bottom: 10px;
    }

    .card-title::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 50px;
        height: 3px;
        background: var(--primary);
        border-radius: 3px;
    }

    /* Form Elements */
    .form-control, .select2-container--default .select2-selection--single {
        border: 1px solid #dfe6e9;
        border-radius: 8px;
        padding: 12px 15px;
        height: auto;
        transition: all 0.3s ease;
        background-color: rgba(255, 255, 255, 0.8);
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
    }

    .form-control:focus, .select2-container--default.select2-container--focus .select2-selection--single {
        border-color: var(--primary);
        box-shadow: 0 0 0 0.2rem rgba(0, 194, 130, 0.25);
        background-color: white;
        transform: translateY(-2px);
    }

    .input-group-text {
        background-color: var(--primary);
        color: white;
        border: none;
        border-radius: 8px 0 0 8px !important;
    }

    /* Buttons */
    .btn-clr {
        background: linear-gradient(45deg, var(--primary), var(--primary-dark));
        color: white;
        border: none;
        border-radius: 8px;
        padding: 12px 25px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(0, 194, 130, 0.3);
        position: relative;
        overflow: hidden;
    }

    .btn-clr:hover {
        color: white;
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0, 194, 130, 0.4);
    }

    .btn-clr::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        transition: 0.5s;
    }

    .btn-clr:hover::before {
        left: 100%;
    }

    /* Course Info Display */
    .course-info-card {
        background: linear-gradient(135deg, rgba(108, 92, 231, 0.1) 0%, rgba(0, 194, 130, 0.1) 100%);
        border-left: 4px solid var(--primary);
        border-radius: 8px;
        padding: 20px;
        transition: all 0.3s ease;
    }

    .course-info-card:hover {
        transform: translateX(5px);
        box-shadow: 5px 5px 15px rgba(0, 0, 0, 0.1);
    }
</style>
@endsection
@section('main')
<div class="container-fluid py-4">
    <div class="modern-card" data-aos="fade-up">
        <div class="modern-card-header">
            <h2 class="modern-card-title">@yield('title')</h2>
        </div>
        <div class="modern-card-body">
            @if (session('errors'))
                <div class="modern-error">
                    <ul>
                        @foreach (session('errors') as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @if ($errors->any())
                <div class="modern-error">
                    <strong>Error(s) occurred:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @if (session('success'))
                <div class="modern-info">
                    {{ session('success') }}
                </div>
            @endif
            @php
                $offer_no_by_info = DB::table('active_offerings')->where('offer_no', $offer_no)->first();
            @endphp
            <div class="col-lg-12">
            <div class="card floating">
                <div class="card-body">
                    <h4 class="card-title mb-4"><i class="fas fa-info-circle mr-2"></i>Course Information</h4>

                    @if($offer_no_by_info)
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="course-info-card">
                                    <i class="fas fa-book mr-2"></i><strong>Course Title:</strong> {{ $offer_no_by_info->course_title }}
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="course-info-card">
                                    <i class="fas fa-hashtag mr-2"></i><strong>Offer No:</strong> {{ $offer_no_by_info->offer_no }}
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle mr-2"></i> Course information not found for the given Offer No.
                        </div>
                    @endif
                </div>
            </div>
        </div>
            <div class="modern-card" data-aos="fade-up">
                <div class="modern-card-body">
                    <h4 class="modern-card-title">How to Upload Question</h4>
                    <div class="row d-flex justify-content-center align-items-center" style="min-height: 20vh;">
                        <div class="col-md-12 text-center">
                            <div style="border: 5px solid #007BFF; border-radius: 10px; padding: 10px; display: inline-block;">
                                <video width="100%" style="max-width: 900px; border-radius: 10px;" controls autoplay muted>
                                    <source src="{{ asset('public/assets/demo-video/q-bank-import-demo.mp4') }}" type="video/mp4">
                                </video>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modern-card" data-aos="fade-up">
                <div class="modern-card-body">
                    <h4 class="modern-card-title">Import Questions</h4>
                    <form class="form pt-3" method="POST" action="{{ route('f-questions-import-upload-fest') }}" enctype="multipart/form-data">
                        @CSRF
                        <input type="hidden" name="by_info" value="{{ base64_encode($offer_no) }}">
                        @if (isset($offer_no_by_info) && $offer_no_by_info->program_id == '15')
                            <div class="modern-input-group text-end">
                                <a class="modern-btn modern-btn-warning" href="{{ asset('public/assets/dental_sample_qb_question_file.xlsx') }}" download>Download Dental Sample File For Question Import</a>
                            </div>
                        @else
                            <div class="modern-input-group text-end">
                                <a class="modern-btn modern-btn-warning" href="{{ asset('public/assets/sample_qb_question_file.xlsx') }}" download>Download Sample File For Question Import</a>
                            </div>
                        @endif
                        <input type="hidden" name="obe_implementation" value="{{ $program_by_ob_implement_n_or_y->obe_implementation }}">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="row">
                                    @if (isset($offer_no_by_info) && $offer_no_by_info->program_id == '15')
                                    @else
                                        <div class="col-md-4 modern-input-group">
                                            <label>Mid/Final Term</label>
                                            <select class="modern-select select2" name="term_type" required>
                                                <option selected disabled value="">Select Mid Or Final</option>
                                                <option value="mid_Term">MID TERM</option>
                                                <option value="final_term">FINAL TERM</option>
                                            </select>
                                        </div>
                                    @endif
                                    <div class="col-md-4 modern-input-group">
                                        <label>Difficulty Index</label>
                                        <select class="modern-select select2" name="difficulty_index" required>
                                            <option selected disabled value="">Select Difficulty Index</option>
                                            <option value="Easy">Easy</option>
                                            <option value="Hard">Hard</option>
                                            <option value="Moderate">Moderate</option>
                                        </select>
                                    </div>
                                    @if ($program_by_ob_implement_n_or_y->obe_implementation == 'Y')
                                        <div class="col-md-4 modern-input-group">
                                            <label>CLO</label>
                                            @if (count($get_clo_plo_by_offer) > 0)
                                                <select class="modern-select select2" name="Q_CLO_COLUMN" required>
                                                    <option selected disabled value="">Select CLO</option>
                                                    @foreach ($get_clo_plo_by_offer as $item)
                                                        @php
                                                            $poFields = [];
                                                            for ($i = 1; $i <= 15; $i++) {
                                                                $poField = 'po' . $i . 'domainid';
                                                                if ($item->$poField !== null) {
                                                                    $poFields[] = $item->$poField;
                                                                }
                                                            }
                                                            $poFieldString = implode(', ', $poFields);
                                                        @endphp
                                                        @if (!empty($poFieldString))
                                                            <option value="{{ $item->co_id }}|{{ $poFieldString }}">{{ $item->co_id }} - {{ $poFieldString }}</option>
                                                        @endif
                                                    @endforeach
                                                </select>
                                                @if ($errors->first('Q_CLO_COLUMN'))
                                                    <div class="modern-error">Please Select CLO</div>
                                                @endif
                                            @else
                                                <div class="modern-error">CLO is not mapping</div>
                                            @endif
                                        </div>
                                    @endif
                                    @if ($program_by_ob_implement_n_or_y->obe_implementation == 'N' && count($get_topics_with_offer_no_course) > 0)
                                        <div class="col-md-4 modern-input-group">
                                            <label>Topic</label>
                                            <select class="modern-select select2" name="topic_name" required>
                                                <option selected disabled value="">Select Topic </option>
                                                @foreach ($get_topics_with_offer_no_course as $item)
                                                    <option value="{{ $item->topic_id }}">Course Code: {{ $item->topic_course_code }} -- Course Title: {{ $item->course_title }} -- Topic: {{ $item->topic_name }}</option>
                                                @endforeach
                                            </select>
                                            @if ($errors->first('topic_name'))<div class="modern-error">Please Select Topic</div>@endif
                                        </div>
                                    @endif
                                    @if (
                                        $program_by_ob_implement_n_or_y->obe_implementation == 'N' &&
                                            count($get_dental_topic_with_offer_no) > 0 &&
                                            $offer_no_by_info->program_id == '15')
                                        <div class="col-md-6 modern-input-group">
                                            <label style="opacity: 0">Topic</label>
                                            <a class="modern-btn modern-btn-warning float-right" href="{{ route('dental-topic-code-with-offer-no', ['offer_no' => base64_encode($offer_no_by_info->offer_no)]) }}" target="_blank" rel="noopener noreferrer">Please click me and get topic code</a>
                                        </div>
                                        @if ($errors->first('topic_name'))<div class="modern-error">Please Select Topic</div>@endif
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="modern-upload-area" data-aos="fade-up">
                            <label class="modern-upload-label" for="question_excel_upload">Select .xlsx File to Import</label>
                            <input type="file" id="question_excel_upload" name="file" required accept=".xlsx" />
                            <div class="modern-error" id="error-message"></div>
                        </div>
                        <button type="submit" class="modern-btn float-right">{{ isset($offer_no_by_info->offer_no) ? 'Submit for Offer #' . $offer_no_by_info->offer_no : 'Submit' }}</button>
                    </form>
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
        AOS.init({ duration: 800, easing: 'ease-in-out', once: true });
    });
    document.getElementById('question_excel_upload').addEventListener('change', function(event) {
        const file = event.target.files[0];
        const errorMessage = document.getElementById('error-message');
        const allowedExtensions = /(\.xlsx)$/i;
        if (file && !allowedExtensions.exec(file.name)) {
            errorMessage.textContent = 'Only accept .xlsx format file';
            event.target.value = '';
        } else {
            errorMessage.textContent = '';
        }
    });
</script>
@endsection
