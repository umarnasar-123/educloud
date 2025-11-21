@extends('layout.main')
@section('title', 'Create Paper')

@section('style')
    <style>
        input.form-control.question-count {
            height: 43px !important;
        }

        input.form-control.row-total {
            height: 43px !important;
        }

        button.btn.btn-danger.mt-7.remove-row {
            height: 38px;
            margin-top: 31px !important;
        }

        /* Styling for the selected options in Select2 dropdown */
        .select2-container--default .select2-results__option--selected {
            background-color: #007bff;
            /* Blue background for selected */
            color: white;
            /* White text for better visibility */
        }

        /* Highlight for the hovered option */
        .select2-container--default .select2-results__option--highlighted[aria-selected] {
            background-color: #0056b3;
            /* Darker blue for hover */
            color: white;
        }

        /* Placeholder styling */
        .select2-container--default .select2-selection__placeholder {
            color: #107fdf;
            /* Gray for placeholder */
        }

        .select2-container--default .select2-selection--multiple .select2-selection__choice {
            background: #fcfcfc;
            color: #fdfdfd;
            font-size: 15px;
            font-weight: 600;
            border-color: #2c2c2c;
        }

        .select2-container--default .select2-selection--multiple .select2-selection__clear {
            cursor: pointer;
            float: right;
            color: #dd0c0c;
            font-size: 25px;
            font-weight: bold;
            margin-top: 5px;
            margin-right: 20px;
        }

        .select2-container--default .select2-selection--multiple .select2-selection__choice {
            background-color: #03a9f3;
            border: 1px solid #343a40;
            border-radius: 10px;
            cursor: default;
            float: left;
            margin-right: 15px;
            margin-top: 5px;
            padding: 6px 15px;
        }

        .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
            color: #dd0c0c;
            cursor: pointer;
            display: inline-block;
            font-weight: bold;
            font-size: 25px;
            margin-right: 2px;
            margin-top: -7px
        }

        .custom-card {
            border-radius: 10px;
            border: 1px solid #e0e0e0;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .custom-card:hover {
            transform: scale(1.02);
            box-shadow: 0px 5px 15px rgba(0, 0, 0, 0.2);
        }

        .card-title {
            font-size: 1.25rem;
            font-weight: 600;
        }

        .custom-card {
            border-radius: 8px;
            border: 1px solid #ddd;
            transition: all 0.3s ease-in-out;
        }

        .custom-card:hover {
            transform: translateY(-5px);
            box-shadow: 0px 5px 20px rgba(0, 0, 0, 0.1);
        }

        h2.display-5 {
            font-weight: bold;
            letter-spacing: 1px;
        }

        .card {
            border: 1px solid #00c282;
            font: message-box;
            box-shadow: 0 0 5px #00c282;
        }

        .badge-primary {
            color: #212529;
            background-color: #fb9678;
        }
    </style>

@endsection
@section('main')

    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">@yield('title')</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active">@yield('title')</li>
                </ol>
            </div>
        </div>
    </div>
    <div class="alert alert-info" role="alert">
        <h3 class="font-weight-bold" style="color: red;">Important Notes:</h3>
        <ol style="color: red;">
            <li>
                Before setting up the paper, please go to the <strong>View Questions</strong>
                section to review your <strong>meta data</strong>, ensuring the paper is
                configured correctly.
            </li>
            <li>
                Before providing the questions, ensure that the metadata for both Mid Term and Final Term is displayed for
                review. This will help in confirming the term-specific details before proceeding with the questions.
            </li>
            <li>
                If no questions are available in <strong>Hard</strong>, <strong>Moderate</strong>,
                or <strong>Easy</strong> columns, ensure to keep as <strong>zero</strong>
                in those columns.
            </li>
            <li>
                Please make sure to select one option from the available radio buttons under<strong> 'Select Paper Term
                    Type:'</strong> before proceeding.
            </li>
            <li>
                If you want to include questions from the <strong>Mid Term</strong> in the <strong>Final Term</strong>
                paper, you can add a row to include Mid Term questions. Similarly, if you want to use questions from only
                one term (either <strong>Mid Term or Final Term </strong>), you can select that term for any row, whether
                it's a single row or multiple rows, based on your preference.
            </li>
            <li>
                If you encounter an issue where the <strong>Number of Questions</strong>
                column is empty after saving, please contact the <strong>System Department</strong>.
            </li>

        </ol>
    </div>
    {{-- ============================== insight  question --}}

    @php
        $offer_info_for_dental = DB::table('active_offerings')
            ->where(['offer_no' => $offer_no])
            ->first();
        // dd($offer_info_for_dental);
        $resultsDentalAnnuals = DB::table('QB_DENTAL_COURSE_WITH_TOPICS as d')
            ->join('QB_QUESTIONS_FEST as q', 'd.ID', '=', 'q.topic_name')
            ->where('q.PROGRAM_ID', 15)
            ->where(['q.offer_no' => $offer_no])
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

    @if ($offer_info_for_dental->program_id == '15')

        <div class="container mt-1">
            <div class="row justify-content-center">
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header bg-info text-white text-center">
                            <h3 class="mb-0">Annual Term Meta Data</h3>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <div class="row">

            <div class="col-md-8 mb-6">
                <div class="card custom-card">
                    <div class="card-body d-flex w-100">
                        <!-- Dynamic Data -->
                        @foreach ($resultsDentalAnnuals as $result)
                            <div class="col mb-2">
                                <div class="card custom-card">
                                    <div class="card-body">
                                        <h5 class="mb-3">{{ $result->topic_name }}</h5>
                                        <p class="mb-2"><strong>Hard Count:</strong> {{ $result->hard_count }}</p>
                                        <p class="mb-2"><strong>Moderate Count:</strong> {{ $result->moderate_count }}</p>
                                        <p class="mb-0"><strong>Easy Count:</strong> {{ $result->easy_count }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-6">
                <div class="card custom-card new">
                    <div class="card-body d-flex w-100">
                        <p class="card-title pr-3"></p>
                        <p class="card-title pr-3"></p>
                        <p class="card-title pr-3"></p>
                        <div class="col mb-2">
                            <div class="card custom-card">
                                <div class="card-body d-flex w-100 justify-content-between align-items-center">
                                    <p class="mb-0">{{ strtoupper('New :') }} <span
                                            class="text-info">{{ $result_Annual->status_new_count ?? 0 }}</span></p>
                                    <p class="mb-0">{{ strtoupper('Reverted :') }} <span
                                            class="text-danger">{{ $result_Annual->status_reverted_count ?? 0 }}</span></p>
                                    <p class="mb-0">{{ strtoupper('Approved :') }} <span
                                            class="text-success">{{ $result_Annual->status_approved_count ?? 0 }}</span></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="container mt-1">
            <div class="row justify-content-center">
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header bg-success text-white text-center">
                            <h3 class="mb-0">Mid Term Meta Data</h3>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <div class="row row-cols-1 row-cols-md-3">

            <div class="col mb-2">
                <div class="card custom-card">
                    <div class="card-body d-flex w-100">
                        <p class="card-title pr-3"> {{ strtoupper('Hard :') }} <span
                                class="badge badge-primary">{{ $result_mid->hard_count ?? 0 }}</span></p>
                        <p class="card-title pr-3"> {{ strtoupper('Moderate :') }} <span
                                class="badge badge-primary">{{ $result_mid->moderate_count ?? 0 }}</span>
                        </p>
                        <p class="card-title pr-3"> {{ strtoupper('Easy :') }} <span
                                class="badge badge-primary">{{ $result_mid->easy_count ?? 0 }}</span></p>
                        <p class="card-title pr-3"> {{ strtoupper('Total :') }} <span
                                class="badge badge-primary">{{ $result_mid->total_count ?? 0 }}</span></p>
                    </div>
                </div>
            </div>

            <div class="col mb-2">
                <div class="card custom-card new">
                    <div class="card-body d-flex w-100">
                        <p class="card-title pr-3">{{ strtoupper('New :') }} <span
                                class="badge badge-primary">{{ $result_mid->status_new_count ?? 0 }}</span></p>
                        <p class="card-title pr-3">{{ strtoupper('Reverted :') }} <span
                                class="badge badge-primary">{{ $result_mid->status_reverted_count ?? 0 }}</span>
                        </p>
                        <p class="card-title pr-3">{{ strtoupper('Approved :') }} <span
                                class="badge badge-primary">{{ $result_mid->status_approved_count ?? 0 }}</span>
                        </p>
                    </div>
                </div>
            </div>

            <div class="col mb-2">
                <div class="card custom-card">
                    <div class="card-body">
                        @if (isset($result_CLO_count_mid) && count($result_CLO_count_mid) > 0)
                            @foreach ($result_CLO_count_mid as $val)
                                <p class="card-title"> {{ $val->q_clo_column ?? 'No CLO' }} <span
                                        class="badge badge-primary">{{ $val->count ?? 0 }}</span></p>
                            @endforeach
                        @else
                            <p class="card-title">{{ 'No CLO' }}</p>
                        @endif
                    </div>
                </div>
            </div>

        </div>

        <div class="row row-cols-1 row-cols-md-1">
            <div class="col mb-2">
                <div class="card custom-card">
                    <div class="card-body d-flex w-100">
                        @if (isset($result_topic_name_count_mid) && count($result_topic_name_count_mid) > 0)
                            @foreach ($result_topic_name_count_mid as $val)
                                <?php
                                $topic_name = DB::table('qb_fop_course_with_topics')->where('id', $val->topic_name)->first();
                                ?>
                                <p class="card-title pr-3"> {{ $topic_name->topic_name ?? 'No Topic' }} <span
                                        class=""badge badge-primary>{{ $val->count ?? 0 }}</span>
                                </p>
                            @endforeach
                        @else
                            <p class="card-title">{{ 'No Topic' }}</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="container mt-1">
            <div class="row justify-content-center">
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header bg-info text-white text-center">
                            <h3 class="mb-0">FInal Term Meta Data</h3>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <div class="row row-cols-1 row-cols-md-3">
            <div class="col mb-2">
                <div class="card custom-card">
                    <div class="card-body d-flex w-100">
                        <p class="card-title pr-3"> {{ strtoupper('Hard :') }} <span
                                class="badge badge-primary">{{ $result_final->hard_count ?? 0 }}</span> </p>
                        <p class="card-title pr-3"> {{ strtoupper('Moderate :') }} <span
                                class="badge badge-primary">{{ $result_final->moderate_count ?? 0 }}</span>
                        </p>
                        <p class="card-title pr-3"> {{ strtoupper('Easy :') }} <span
                                class="badge badge-primary">{{ $result_final->easy_count ?? 0 }}</span> </p>
                        <p class="card-title pr-3"> {{ strtoupper('Total :') }} <span
                                class="badge badge-primary">{{ $result_final->total_count ?? 0 }}</span>
                        </p>
                    </div>
                </div>
            </div>

            <div class="col mb-2">
                <div class="card custom-card new">
                    <div class="card-body d-flex w-100">
                        <p class="card-title pr-3">{{ strtoupper('New :') }} <span
                                class="badge badge-primary">{{ $result_final->status_new_count ?? 0 }}</span>
                        </p>
                        <p class="card-title pr-3">{{ strtoupper('Reverted :') }} <span
                                class="badge badge-primary">{{ $result_final->status_reverted_count ?? 0 }}</span>
                        </p>
                        <p class="card-title pr-3">{{ strtoupper('Approved :') }} <span
                                class="badge badge-primary">{{ $result_final->status_approved_count ?? 0 }}</span>
                        </p>
                    </div>
                </div>
            </div>

            <div class="col mb-2">
                <div class="card custom-card">
                    <div class="card-body">
                        @if (isset($result_CLO_count_final) && count($result_CLO_count_final) > 0)
                            @foreach ($result_CLO_count_final as $val)
                                <p class="card-title"> {{ $val->q_clo_column ?? 'No CLO' }} <span
                                        class="badge badge-primary">{{ $val->count ?? 0 }}</span></p>
                            @endforeach
                        @else
                            <p class="card-title">{{ 'No CLO' }}</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- <div class="row row-cols-1 row-cols-md-3 g-3">
        <!-- Loop through dynamic data -->
        @foreach ($resultsDentalAnnuals as $result)
        <div class="col">
            <div class="card custom-card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title mb-3 text-primary">{{ $result->topic_name }}</h5>
                    <p class="mb-1">
                        <strong>Hard Count:</strong> <span class="text-danger">{{ $result->hard_count }}</span>
                    </p>
                    <p class="mb-1">
                        <strong>Moderate Count:</strong> <span class="text-warning">{{ $result->moderate_count }}</span>
                    </p>
                    <p>
                        <strong>Easy Count:</strong> <span class="text-success">{{ $result->easy_count }}</span>
                    </p>
                </div>
            </div>
        </div>
        @endforeach

        <!-- Summary card -->
        <div class="col">
            <div class="card custom-card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title mb-3 text-uppercase text-primary">Summary</h5>
                    <p class="mb-1">
                        <strong>New:</strong> <span class="text-info">{{ $result_Annual->status_new_count ?? 0 }}</span>
                    </p>
                    <p class="mb-1">
                        <strong>Reverted:</strong> <span class="text-danger">{{ $result_Annual->status_reverted_count ?? 0 }}</span>
                    </p>
                    <p>
                        <strong>Approved:</strong> <span class="text-success">{{ $result_Annual->status_approved_count ?? 0 }}</span>
                    </p>
                </div>
            </div>
        </div>
    </div> --}}

    @endif
    {{-- ============================== insight  question --}}
    @php
        $clo_array = [
            'CLO-1',
            'CLO-2',
            'CLO-3',
            'CLO-4',
            'CLO-5',
            'CLO-6',
            'CLO-7',
            'CLO-8',
            'CLO-9',
            'CLO-10',
            'CLO-11',
            'CLO-12',
            'CLO-13',
            'CLO-14',
            'CLO-15',
        ];

        $difficulty_index = ['Hard', 'Moderate', 'Easy'];
    @endphp
    <div class="row">
        <div class="col-lg-12 ">

            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">@yield('title')</h4>

                    <form id="createPaperForm" method="POST" class="form pt-3" enctype="multipart/form-data">
                        @csrf

                        <div id="dynamicRows">
                            @if ($offer_info_for_dental->program_id == '15')
                                <input type="hidden" name="get_detal_program" id="get_detal_program"
                                    value="{{ $offer_info_for_dental->program_id }}">
                            @else
                                <h3 class="mb-4">Select Paper Term Type:</h3>
                                <div class="form-row">
                                    <div class="col-md-6">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="selectedTerm"
                                                id="finalTerm" value="final" required>
                                            <label class="form-check-label" for="finalTerm">
                                                Final Term
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="selectedTerm"
                                                id="midTerm" value="mid" required>
                                            <label class="form-check-label" for="midTerm">
                                                Mid Term
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <br>
                            @endif

                            <div class="row form-row" id="row-0">

                                @if ($program_by_ob_implement_n_or_y == 'Y')
                                    <div class="col">
                                        <div class="form-group">
                                            <label>CLO</label>
                                            <div class="input-group mb-3">
                                                <select class="form-control custom-select select2" name="clo[]"
                                                    required>
                                                    <option value="" disabled selected>---- Select CLO ----</option>
                                                    @foreach ($clo_array as $clo)
                                                        <option value="{{ $clo }}">{{ $clo }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                @if ($offer_info_for_dental->program_id == '15')
                                    <div class="col">
                                        <div class="form-group">
                                            <label>Topic</label>
                                            <div class="input-group mb-3">
                                                <select class="form-control dental_topic custom-select select2"
                                                    name="topic[]" required>
                                                    <option value="" disabled selected>---- Select Topic ----
                                                    </option>
                                                    @foreach ($get_dental_topics as $val)
                                                        <option value="{{ $val->topic_id }}">
                                                            {{ 'Topic Code: ' . ($val->topic_id ?? 'N/A') . 'Topic: ' . ($val->topic_name ?? 'N/A') . ' Title: ' . ($val->course_title ?? 'N/A') . ' Code: ' . ($val->topic_course_code ?? 'N/A') }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <input type="hidden" name="offer_no" id="offer_no"
                                    value="{{ base64_encode($offer_no) }}">
                                <input type="hidden" name="program_by_ob_implement_n_or_y"
                                    id="program_by_ob_implement_n_or_y" value="{{ $program_by_ob_implement_n_or_y }}">

                                <div class="col">
                                    <div class="form-group">
                                        <label>Difficulty</label>
                                        <div class="input-group mb-3">
                                            <div class="input-group mb-3">
                                                <input type="text" name="difficulty_index_1[]" disabled step="any"
                                                    class="form-control " readonly value="Hard">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col">
                                    <div class="form-group">
                                        <label>
                                            {{ $offer_info_for_dental->program_id == '15' ? 'Number Of Question' : 'Marks' }}</label>
                                        <input type="number" name="mark_1[]" required min="0" value="0"
                                            class="form-control question-count input-dynamic"
                                            placeholder="{{ $offer_info_for_dental->program_id == '15' ? 'Enter No Of Question' : 'Enter Marks' }}"
                                            maxlength="3">
                                    </div>
                                </div>

                                <div class="col">
                                    <div class="form-group">
                                        <label>Difficulty</label>
                                        <div class="input-group mb-3">
                                            <input type="text" name="difficulty_index_2[]" disabled step="any"
                                                class="form-control " readonly value="Moderate">
                                        </div>
                                    </div>
                                </div>

                                <div class="col">
                                    <div class="form-group">
                                        <label>
                                            {{ $offer_info_for_dental->program_id == '15' ? 'Number Of Question' : 'Marks' }}</label>
                                        <input type="number" name="mark_2[]" required min="0" value="0"
                                            class="form-control question-count input-dynamic"
                                            placeholder="{{ $offer_info_for_dental->program_id == '15' ? 'Enter No Of Question' : 'Enter Marks' }}"
                                            maxlength="3">
                                    </div>
                                </div>

                                <div class="col">
                                    <div class="form-group">
                                        <label>Difficulty</label>
                                        <div class="input-group mb-3">
                                            <input type="text" name="difficulty_index_3[]" disabled step="any"
                                                class="form-control " readonly value="Easy">
                                        </div>
                                    </div>
                                </div>

                                <div class="col">
                                    <div class="form-group">
                                        <label>
                                            {{ $offer_info_for_dental->program_id == '15' ? 'Number Of Question' : 'Marks' }}</label>
                                        <input type="number" name="mark_3[]" required min="0" value="0"
                                            class="form-control question-count" input-dynamic
                                            placeholder="{{ $offer_info_for_dental->program_id == '15' ? 'Enter No Of Question' : 'Enter Marks' }}"
                                            maxlength="3">
                                    </div>
                                </div>

                                <div class="col">
                                    <div class="form-group">
                                        <label>Paper Durations</label>
                                        <input type="number" name="paper_time" required min="0" step="any"
                                            placeholder="Enter minutes" maxlength="3" class="form-control input-dynamic"
                                            value="" onfocus="this.value = this.value || 90;" required>
                                    </div>
                                </div>

                                @if ($offer_info_for_dental->program_id == '15')
                                @else
                                    <div class="col">
                                        <div class="form-group">
                                            <label>Mid Or Final</label>
                                            <div class="input-group mb-3">
                                                <select class="form-control custom-select select2 midfinal term_type"
                                                    id="term_type" name="term_type[]" required
                                                    style="width: 423.833px;padding: 20px">
                                                    <option selected disabled value="">Select Mid Or Final</option>
                                                    <option value="mid_Term">MID TERM</option>
                                                    <option value="final_term">FINAL TERM</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <div class="col">
                                    <div class="form-group">
                                        <label>Total</label>
                                        <input type="number" name="clo_row_total_marks[]" step="any" value="60"
                                            class="form-control row-total" readonly value="">
                                    </div>
                                </div>

                            </div>
                        </div>

                        <button type="button" class="btn btn-primary mt-3" id="addRow">Add Row</button>
                        <button type="button" class="btn btn-info mt-3" id="saveData">Save</button>

                        <div class="row form-row" id="loadingIndicator" style="display: none;">
                            <span class="spinner-border spinner-border-sm"></span>
                            Saving ...
                        </div>

                        <div class="mt-3">
                            <h5>{{ $offer_info_for_dental->program_id == '15' ? 'Over All Total Question' : 'Over All Total Marks' }}
                                : <span style="font-size: 16px;font-weight: 600;" class="badge badge-success"
                                    id="totalQuestions">0</span></h5>
                            <input type="hidden" name="cloTotalQuestions" class="totalQuestions" value="">
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>

@endsection

@section('script')
    <script>
        $(document).ready(function() {
            let rowIndex = 1; // To keep track of the number of rows
            const maxRows = 100; // Maximum number of rows allowed

            let program_by_ob_implement_n_or_y = $('#program_by_ob_implement_n_or_y').val();
            let get_detal_program = $('#get_detal_program').val();

            function updateRowTotal(row) {
                let rowTotal = 0;
                $(row).find('.question-count').each(function() {
                    const value = parseFloat($(this).val()) || 0;
                    rowTotal += value;
                });
                const truncatedTotal = Math.trunc(rowTotal * 100) / 100;
                $(row).find('.row-total').val(truncatedTotal.toFixed(2));
            }

            function updateTotalQuestions() {
                let total = 0;
                $('.question-count').each(function() {
                    const value = parseFloat($(this).val()) || 0;
                    total += value;
                });
                // Display total without rounding
                const truncatedTotal = Math.trunc(total * 100) / 100;
                $('#totalQuestions').text(truncatedTotal.toFixed(2)); // Show total with two decimal places
                $('.totalQuestions').val(truncatedTotal.toFixed(2));
            }

            // Add row functionality

            $(document).on('click', '#addRow', function() {
                let program_by_ob_implement_n_or_y = $('#program_by_ob_implement_n_or_y').val();
                $('.dental_topic').select2();

                if (rowIndex >= maxRows) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops!',
                        text: 'Maximum of 100 rows allowed.'
                    });
                    return;
                }

                let cloDropdown = '';
                let detal_topics_list = '';
                let everyrowFinalAndMidTerm = '';

                if (program_by_ob_implement_n_or_y == 'Y') {
                    cloDropdown = `
                            <div class="col-md-1">
                                <div class="form-group">
                                    <label>CLO</label>
                                    <div class="input-group mb-3">
                                        <select class="form-control custom-select select2" name="clo[]" required>
                                            <option value="" disabled selected>--Select CLO--</option>
                                            @foreach ($clo_array as $clo)
                                                <option value="{{ $clo }}">{{ $clo }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        `;
                }

                if (get_detal_program == '15') {
                    detal_topics_list = `
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Topic</label>
                                    <div class="input-group mb-3">
                                        <select class="form-control custom-select dental_topic select2" name="topic[]" required>
                                            <option value="" disabled selected>--Select Topic--</option>
                                             @foreach ($get_dental_topics as $val)
                                                            <option value="{{ $val->topic_id }}">{{ 'Topic: ' . ($val->topic_name ?? 'N/A') . ' Title: ' . ($val->course_title ?? 'N/A') . ' Code: ' . ($val->topic_course_code ?? 'N/A') }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        `;
                }

                if (get_detal_program == '15') {
                    // No actions for '15'
                } else {
                    everyrowFinalAndMidTerm = `
                        <div class="col-md-1">
                            <div class="form-group">
                                <label>Mid Or Final</label>
                                <div class="input-group mb-3">
                                    <select class="form-control custom-select select2 midfinal term_type" name="term_type[]" required>
                                        <option selected value="">Select Mid Or Final</option>
                                        <option value="mid_Term">MID TERM</option>
                                        <option value="final_term">FINAL TERM</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    `;
                }

                const newRow = `
                    <div class="row form-row" id="row-${rowIndex}">
                                                ${cloDropdown}
                                                ${detal_topics_list}

                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label>Difficulty</label>
                                                    <div class="input-group mb-3">
                                                        <input type="text" name="difficulty_index_1[]"  disabled step="any"
                                                            class="form-control " readonly value="Hard">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-1">
                                                <div class="form-group">
                                                    <label> {{ $offer_info_for_dental->program_id == '15' ? 'Number Of Question' : 'Marks' }}</label>
                                                    <input type="number" name="mark_1[]" required min="0" value="0"
                                                        class="form-control question-count input-dynamic"  placeholder="{{ $offer_info_for_dental->program_id == '15' ? 'Enter No Of Question' : 'Enter Marks' }}"  maxlength="3"   >
                                                </div>
                                            </div>

                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label>Difficulty</label>
                                                    <div class="input-group mb-3">

                                                        <input type="text" name="difficulty_index_2[]"  disabled step="any"
                                                            class="form-control " readonly value="Moderate">

                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-1">
                                                <div class="form-group">
                                                        <label> {{ $offer_info_for_dental->program_id == '15' ? 'Number Of Question' : 'Marks' }}</label>
                                                    <input type="number" name="mark_2[]" required min="0" value="0"
                                                        class="form-control question-count input-dynamic"  placeholder="{{ $offer_info_for_dental->program_id == '15' ? 'Enter No Of Question' : 'Enter Marks' }}"  maxlength="3"   >
                                                </div>
                                            </div>

                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label>Difficulty</label>
                                                    <div class="input-group mb-3">
                                                            <input type="text" name="difficulty_index_3[]"  disabled step="any"
                                                            class="form-control " readonly value="Easy">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-1">
                                                <div class="form-group">
                                                        <label> {{ $offer_info_for_dental->program_id == '15' ? 'Number Of Question' : 'Marks' }}</label>
                                                    <input type="number" name="mark_3[]" required min="0" value="0"
                                                        class="form-control question-count input-dynamic"  placeholder="{{ $offer_info_for_dental->program_id == '15' ? 'Enter No Of Question' : 'Enter Marks' }}"  maxlength="3"   >
                                                </div>
                                            </div>

                                              ${everyrowFinalAndMidTerm}

                                            <div class="col-md-1">
                                                <div class="form-group">
                                                    <label>Total</label>
                                                    <input type="number" name="clo_row_total_marks[]"  step="any" class="form-control row-total" readonly value="">
                                                </div>
                                            </div>

                        <div class="col-md-1">
                            <div class="form-group">
                                <button type="button" class="btn btn-danger mt-7 remove-row" style="margin-top: 30px;">Remove</button>
                            </div>
                        </div>

                    </div>`;

                $('#dynamicRows').append(newRow);
                $('#dynamicRows .dental_topic:last').select2()

                // Disable the selected options in all existing rows for the new row
                // $('#dynamicRows .form-row select[name="clo[]"]').each(function() {
                //     const selectedValue = $(this).val();
                //     if (selectedValue) {
                //         $(`#dynamicRows .form-row:last-child select[name="clo[]"] option[value="${selectedValue}"]`)
                //             .prop('disabled', true);
                //     }
                // });

                rowIndex++;
                updateTotalQuestions();

            });

            // Remove row functionality
            $(document).on('click', '.remove-row', function() {
                const row = $(this).closest('.form-row');
                row.remove();
                rowIndex--;
                updateTotalQuestions();
            });

            // Update total questions on input
            // $(document).on('input', '.question-count', function() {
            //     updateTotalQuestions();
            // });

            // Update total for individual rows on input
            $(document).on('input', '.question-count', function() {
                const row = $(this).closest('.form-row');
                updateRowTotal(row); // Update the total for this row
                updateTotalQuestions(); // Update overall total
            });

            $('#saveData').on('click', function() {
                // Get selected options from Select2 dropdown
                var isValid = true; // Flag to track if all rows are valid

                // Loop through each row and check the selection
                $('#dynamicRows .row').each(function() {
                    // Get selected option for each row (assuming each row has its own dropdown)
                    var selectedOptions = $(this).find('.term_type')
                        .val(); // Adjust the class selector if necessary

                    // Check if neither MID nor FINAL is selected for this row
                    if (get_detal_program == '15') {

                    } else {
                        if (!selectedOptions || selectedOptions.length === 0) {
                            $('#loadingIndicator').hide();
                            $('#saveData').prop('disabled', false);
                            // Set isValid to false if this row is invalid
                            isValid = false;
                            // Show warning for this row
                            Swal.fire({
                                icon: 'error',
                                title: 'No Selection',
                                text: 'Please select either MID or FINAL TERM for each row before saving!',
                                confirmButtonText: 'OK'
                            });
                            return false; // Exit the loop early
                        }
                    }
                });

                const selectedTerm = document.querySelector('input[name="selectedTerm"]:checked')
                if (get_detal_program == '15') {

                } else {
                    if (!selectedTerm) {
                        $('#loadingIndicator').hide();
                        $('#saveData').prop('disabled', false);
                        // Show SweetAlert2 error if no option is selected
                        isValid = false;
                        // Show warning for this row
                        Swal.fire({
                            icon: 'error',
                            title: 'No Selection',
                            text: 'Please select TERM TYPE!',
                            confirmButtonText: 'OK'
                        });
                        return false; // Exit the loop early
                    }
                }

                if (!isValid) {
                    return; // Stop further execution if any row is invalid
                }

                // If any row is invalid, stop the form submission

                // If validation passes, show confirmation alert
                Swal.fire({
                    title: 'Are you sure?',
                    text: 'Please confirm, because this data cannot be reverted or updated. Do you want to save it?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, save it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        const formData = $('#createPaperForm').serialize(); // Serialize form data

                        $('#saveData').prop('disabled', true);
                        $('#loadingIndicator').show();

                        $.ajax({
                            url: "{{ route('f-questions-paper-create-post-fest') }}", // Adjust the route as necessary
                            method: 'POST',
                            data: formData,
                            success: function(response) {
                                // Assuming the server returns a success response
                                $('#loadingIndicator').hide();
                                $('#saveData').prop('disabled', false);

                                Swal.fire(
                                    'Saved!',
                                    'Data has been successfully saved.',
                                    'success'
                                ).then((result) => {
                                    if (result.isConfirmed) {
                                        // Redirect to a specific route after success
                                        window.location.href =
                                            "{{ route('f-questions-paper-list-fest', ['offer_no' => '__offer_no__']) }}"
                                            .replace('__offer_no__', response
                                                .offer_no);
                                    }
                                });

                                // Reset form and dynamic rows
                                $('#createPaperForm')[0].reset();
                                $('#dynamicRows').empty(); // Clear all the rows
                                rowIndex = 1; // Reset the row index
                                updateTotalQuestions(); // Reset total questions
                            },
                            error: function(xhr, status, error) {
                                // Handle any errors that may occur
                                if (xhr?.status == 422) {
                                    $('#loadingIndicator').hide();
                                    $('#saveData').prop('disabled', false);
                                    Swal.fire(
                                        'Error!',
                                        `Validation Error: ${xhr?.responseJSON?.error}`,
                                        'error'
                                    );
                                } else {
                                    $('#loadingIndicator').hide();
                                    $('#saveData').prop('disabled', false);
                                    Swal.fire(
                                        'Error!',
                                        'There was an issue saving the data. Please try again.',
                                        'error'
                                    );
                                }
                            }
                        });
                    }
                });
            });
        });
    </script>

    <script>
        var inputs = document.querySelectorAll('.input-dynamic');

        inputs.forEach(function(input) {
            input.addEventListener('input', function() {
                if (this.value.length > this.maxLength) {
                    // Agar maxlength se zyada characters hoon, tooltip ke liye title set karein
                    this.title = "Input exceeds maximum length of " + this.maxLength + " characters!";
                    this.value = this.value.slice(0, this.maxLength); // Extra characters remove karein
                } else {
                    // Agar valid input ho, tooltip hata dein
                    this.title = "";
                }
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            $('.select2').select2({
                placeholder: "Select CLO", // Placeholder text
                allowClear: true // Allows user to clear selection
            });
            $('.midfinal').select2({
                placeholder: "Select Mid Or Final", // Placeholder text
                allowClear: true // Allows user to clear selection
            });
            $('.dental_topic').select2({
                placeholder: "Select Topics", // Placeholder text
                allowClear: true // Allows user to clear selection
            });
        });
    </script>

@endsection
