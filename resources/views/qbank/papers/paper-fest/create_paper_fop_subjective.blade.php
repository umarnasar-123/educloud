@extends('layout.main')
@section('title', 'Subjective Create paper F')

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
    </style>
@endsection
@section('main')

    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Subjective Create paper</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active">Subjective Create paper</li>
                </ol>
            </div>
        </div>
    </div>
    @php

    @endphp

         <div class="alert alert-info" role="alert">
        <h3 class="font-weight-bold" style="color: red;">Important Notes:</h3>
        <ol  style="color: red;">
            <li>
                Before setting up the paper, please go to the <strong>View Questions</strong>
                section to review your <strong>meta data</strong>, ensuring the paper is
                configured correctly.
            </li>

            <li>
                For <strong>Mid Term</strong> or <strong>Final Term</strong> questions,
                please select at least one. If questions are needed from both,
                kindly select both options.
            </li>
            <li>
                If you encounter an issue where the <strong>Number of Questions</strong>
                column is empty after saving, please contact the <strong>System Department</strong>.
            </li>


        </ol>
    </div>
      {{-- ============================== insight  question --}}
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
                    <p class="card-title pr-3"> {{ strtoupper('Hard :') }} {{ $result_mid->hard_count ?? 0 }} </p>
                    <p class="card-title pr-3"> {{ strtoupper('Moderate :') }} {{ $result_mid->moderate_count ?? 0 }} </p>
                    <p class="card-title pr-3"> {{ strtoupper('Easy :') }} {{ $result_mid->easy_count ?? 0 }} </p>
                    <p class="card-title pr-3"> {{ strtoupper('Total :') }} {{ $result_mid->total_count ?? 0 }} </p>
                </div>
            </div>
        </div>

        <div class="col mb-2">
            <div class="card custom-card new">
                <div class="card-body d-flex w-100">
                    <p class="card-title pr-3">{{ strtoupper('New :') }} {{ $result_mid->status_new_count ?? 0 }}</p>
                    <p class="card-title pr-3">{{ strtoupper('Reverted :') }}
                        {{ $result_mid->status_reverted_count ?? 0 }}</p>
                    <p class="card-title pr-3">{{ strtoupper('Approved :') }}
                        {{ $result_mid->status_approved_count ?? 0 }}</p>
                </div>
            </div>
        </div>

        <div class="col mb-2">
            <div class="card custom-card">
                <div class="card-body">
                    @if (isset($result_CLO_count_mid) && count($result_CLO_count_mid) > 0)
                        @foreach ($result_CLO_count_mid as $val)
                            <p class="card-title"> {{ $val->q_clo_column ?? 'No CLO' }} {{ $val->count ?? 0 }}</p>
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
                            $topic_name = DB::table('qb_fop_course_with_topics')
                                ->where('id', $val->topic_name)
                                ->first();
                            ?>
                            <p class="card-title pr-3"> {{ $topic_name->topic_name ?? 'No Topic' }} {{ $val->count ?? 0 }}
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
                    <p class="card-title pr-3"> {{ strtoupper('Hard :') }} {{ $result_final->hard_count ?? 0 }} </p>
                    <p class="card-title pr-3"> {{ strtoupper('Moderate :') }} {{ $result_final->moderate_count ?? 0 }}
                    </p>
                    <p class="card-title pr-3"> {{ strtoupper('Easy :') }} {{ $result_final->easy_count ?? 0 }} </p>
                    <p class="card-title pr-3"> {{ strtoupper('Total :') }} {{ $result_final->total_count ?? 0 }} </p>
                </div>
            </div>
        </div>

        <div class="col mb-2">
            <div class="card custom-card new">
                <div class="card-body d-flex w-100">
                    <p class="card-title pr-3">{{ strtoupper('New :') }} {{ $result_final->status_new_count ?? 0 }}</p>
                    <p class="card-title pr-3">{{ strtoupper('Reverted :') }}
                        {{ $result_final->status_reverted_count ?? 0 }}</p>
                    <p class="card-title pr-3">{{ strtoupper('Approved :') }}
                        {{ $result_final->status_approved_count ?? 0 }}</p>
                </div>
            </div>
        </div>

        <div class="col mb-2">
            <div class="card custom-card">
                <div class="card-body">
                    @if (isset($result_CLO_count_final) && count($result_CLO_count_final) > 0)
                        @foreach ($result_CLO_count_final as $val)
                            <p class="card-title"> {{ $val->q_clo_column ?? 'No CLO' }} {{ $val->count ?? 0 }}</p>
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
                    @if (isset($result_topic_name_count_final) && count($result_topic_name_count_final) > 0)
                        @foreach ($result_topic_name_count_final as $val)
                            <?php
                            $topic_name = DB::table('qb_fop_course_with_topics')
                                ->where('id', $val->topic_name)
                                ->first();
                            ?>
                            <p class="card-title pr-3"> {{ $topic_name->topic_name ?? 'No Topic' }} {{ $val->count ?? 0 }}
                            </p>
                        @endforeach
                    @else
                        <p class="card-title">{{ 'No Topic' }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- ============================== insight  question --}}
    <div class="row">
    <div class="row">
        <div class="col-lg-12 ">

            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Subjective Create paper</h4>
                    <form id="createPaperForm" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="offer_no" id="offer_no" value="{{ base64_encode($offer_no) }}">


                        <div class="row form-row" id="row-0">
                            @if (!empty($get_topics))
                                @foreach ($get_topics as $get_topic)
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Topic Name:</label>
                                            <input type="text" name="topic_name[]" value="{{ $get_topic->topic_name }}"
                                                class="form-control" readonly>
                                        </div>
                                    </div>
                                    <input type="hidden" name="topicIds[]" value="{{ $get_topic->id }}">
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Questions</label>
                                            <input type="number" name="number_question[]" required min="0"
                                                class="form-control question-count" value="0"
                                                placeholder="Enter Number of question" maxlength="3">
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>

                        <!-- Paper Duration and Marks Calculation -->
                        <h3 class="mb-4">Select Paper Term Type:</h3>
                        <div class="form-row">
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="selectedTerm" id="finalTerm"
                                        value="final" required>
                                    <label class="form-check-label" for="finalTerm">
                                        Final Term
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="selectedTerm" id="midTerm"
                                        value="mid" required>
                                    <label class="form-check-label" for="midTerm">
                                        Mid Term
                                    </label>
                                </div>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <p>

                                        <br>
                                        1. If you want questions from both, please select both.
                                        <br>
                                        2. If you want from only one, then select only that one.
                                    </p>

                                    <label>Mid/Final Term</label>
                                    <div class="input-group mb-3">
                                        <!-- Added `[]` in the name attribute for multiple selection -->
                                        <select class="form-control custom-select select2" id="term_type" name="term_type[]"
                                            required multiple style="width: 423.833px;padding: 20px">
                                            <option disabled value="">Select Mid Or Final</option>
                                            <option value="mid_Term">MID TERM</option>
                                            <option value="final_term">FINAL TERM</option>
                                        </select>
                                    </div>
                                </div>
                                <!-- Error Handling -->
                                @if ($errors->first('term_type'))
                                    <div class="text-danger">
                                        {{ $errors->first('term_type') }}
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="row form-row" id="row-1">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Paper Durations</label>
                                    <input type="number" name="paper_time" required min="0" step="any"
                                        placeholder="Enter minutes" maxlength="3"
                                        class="form-control paper-time-class row-total" value="" required>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Total Marks</label>
                                    <input type="number" name="total_marks" step="any" class="form-control row-total"
                                        required value="">
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Total Questions</label>
                                    <input type="number" name="overAllQuestions" step="any"
                                        class="form-control row-total" readonly value="">
                                </div>
                            </div>
                        </div>


                        <div class="row form-row" id="row-0">
                            <div class="col-md-1">
                                <button type="button" class="btn btn-info mt-3" id="saveData">Save</button>
                            </div>

                        </div>
                        <div class="row form-row" id="loadingIndicator" style="display: none;">
                            <span class="spinner-border spinner-border-sm"></span> Saving...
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

            function updateMarks() {
                var totalQuestions = 0;
                var totalMarks = parseFloat($('[name="total_marks"]').val()) ||
                    0; // Get total marks entered by the user
                var marksPerQuestion = 0;

                // Loop through each question count input to calculate the total questions
                $('.question-count').each(function() {
                    totalQuestions += parseInt($(this).val()) || 0; // Add value or 0 if it's empty
                });

                // If there are questions, calculate per question marks
                if (totalQuestions > 0 && totalMarks > 0) {
                    marksPerQuestion = totalMarks / totalQuestions; // Divide total marks by total questions
                }

                // Update the fields with calculated values
                $('[name="marks_per_question"]').val(marksPerQuestion.toFixed(2)); // Set marks per question
                $('[name="overAllQuestions"]').val(totalQuestions.toFixed(0)); // Set overall total
            }

            // Trigger updateMarks when the number of questions changes or when total marks change
            $('.question-count, [name="total_marks"]').on('input', function() {
                updateMarks();
            });

            // Initial call to set the values if the page is loaded with pre-existing values
            updateMarks();

            // Save data via AJAX
            // Save data via AJAX

            $('#saveData').on('click', function() {
                var marksQuestion = $('[name="total_marks"]').val();
                var paperTimeVal = $('.paper-time-class').val();
                let isValid = true;

                const selectedTerm = document.querySelector('input[name="selectedTerm"]:checked');
                if (!selectedTerm) {
                    $('#loadingIndicator').hide();
                    $('#saveData').prop('disabled', false);
                    Swal.fire({
                        icon: 'error',
                        title: 'No Radio Button Selected',
                        text: 'Please select TERM TYPE!',
                        confirmButtonText: 'OK'
                    });
                    return false;
                }

                const termTypeSelect = document.getElementById('term_type');
                const selectedTerms = Array.from(termTypeSelect.selectedOptions).map(option => option
                .value);
                if (selectedTerms.length === 0) {
                    $('#loadingIndicator').hide();
                    $('#saveData').prop('disabled', false);
                    Swal.fire({
                        icon: 'error',
                        title: 'No Selection',
                        text: 'Please select at least one: Mid, Final, or both terms!',
                        confirmButtonText: 'OK'
                    });
                    return false;
                }

                // ✅ Validate number_question[]: at least one should be > 0
                const questionCounts = document.querySelectorAll('.question-count');
                const anyNonZero = Array.from(questionCounts).some(input => parseInt(input.value) > 0);

                if (!anyNonZero) {
                    $('#loadingIndicator').hide();
                    $('#saveData').prop('disabled', false);
                    Swal.fire({
                        icon: 'error',
                        title: 'No Questions Entered',
                        text: 'Please enter at least one question count greater than zero!',
                        confirmButtonText: 'OK'
                    });
                    return false;
                }

                if (marksQuestion === null || marksQuestion === '' || marksQuestion == 0 ||
                    paperTimeVal === null || paperTimeVal === '' || paperTimeVal == 0) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: 'Marks and Duration cannot be empty Or Zero!',
                        confirmButtonText: 'OK'
                    });
                } else {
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
                            const formData = $('#createPaperForm').serialize();
                            $('#saveData').prop('disabled', true);
                            $('#loadingIndicator').show();

                            $.ajax({
                                url: "{{ route('f-questions-paper-create-post-fop-subjective') }}",
                                method: 'POST',
                                data: formData,
                                success: function(response) {
                                    $('#loadingIndicator').hide();
                                    $('#saveData').prop('disabled', false);

                                    Swal.fire(
                                        'Saved!',
                                        'Data has been successfully saved.',
                                        'success'
                                    ).then((result) => {
                                        if (result.isConfirmed) {
                                            window.location.href =
                                                "{{ route('f-questions-paper-list-fop-subjective', ['offer_no' => '__offer_no__']) }}"
                                                .replace('__offer_no__',
                                                    response.offer_no);
                                        }
                                    });

                                    $('#createPaperForm')[0].reset();
                                    $('#dynamicRows').empty();
                                    rowIndex = 1;
                                    updateTotalQuestions();
                                },
                                error: function(xhr, status, error) {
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
                }
            });


            // $('#saveData').on('click', function() {
            //     var marksQuestion = $('[name="total_marks"]').val();
            //     var paperTimeVal = $('.paper-time-class').val();

            //      let isValid = true;
            //      const selectedTerm = document.querySelector('input[name="selectedTerm"]:checked')


            //         if (!selectedTerm) {
            //             $('#loadingIndicator').hide();
            //             $('#saveData').prop('disabled', false);
            //             // Show SweetAlert2 error if no option is selected
            //             isValid = false;
            //             // Show warning for this row
            //             Swal.fire({
            //                 icon: 'error',
            //                 title: 'No Radio Button Select',
            //                 text: 'Please select TERM TYPE!',
            //                 confirmButtonText: 'OK'
            //             });
            //             return false; // Exit the loop early
            //         }

            //             const termTypeSelect = document.getElementById('term_type');
            //             const selectedTerms = Array.from(termTypeSelect.selectedOptions).map(option => option.value);

            //             if (selectedTerms.length === 0) {
            //                 $('#loadingIndicator').hide();
            //                 $('#saveData').prop('disabled', false);
            //                 Swal.fire({
            //                     icon: 'error',
            //                     title: 'No Selection',
            //                     text: 'Please select at least one: Mid, Final, or both terms!',
            //                     confirmButtonText: 'OK'
            //                 });
            //                 return false;
            //             }

            //     if (marksQuestion === null || marksQuestion === '' || marksQuestion == 0 || paperTimeVal ===
            //         null || paperTimeVal === '' || paperTimeVal == 0) {
            //         Swal.fire({
            //             icon: 'error',
            //             title: 'Oops...',
            //             text: 'Marks and Duration cannot be empty Or Zero!',
            //             confirmButtonText: 'OK'
            //         });
            //     } else {
            //         Swal.fire({
            //             title: 'Are you sure?',
            //             text: 'Please confirm, because this data cannot be reverted or updated. Do you want to save it?',
            //             icon: 'warning',
            //             showCancelButton: true,
            //             confirmButtonColor: '#3085d6',
            //             cancelButtonColor: '#d33',
            //             confirmButtonText: 'Yes, save it!'
            //         }).then((result) => {
            //             if (result.isConfirmed) {
            //                 const formData = $('#createPaperForm')
            //                     .serialize(); // Serialize form data

            //                 // Disable the save button and show loading indicator
            //                 $('#saveData').prop('disabled', true);
            //                 $('#loadingIndicator').show();

            //                 $.ajax({
            //                     url: "{{ route('f-questions-paper-create-post-fop-subjective') }}",
            //                     method: 'POST',
            //                     data: formData,
            //                     success: function(response) {
            //                         // Hide loading indicator and re-enable the button
            //                         console.log(response.status, 'oper');

            //                         $('#loadingIndicator').hide();
            //                         $('#saveData').prop('disabled', false);

            //                         Swal.fire(
            //                             'Saved!',
            //                             'Data has been successfully saved.',
            //                             'success'
            //                         ).then((result) => {
            //                             if (result.isConfirmed) {
            //                                 window.location.href =
            //                                     "{{ route('f-questions-paper-list-fop-subjective', ['offer_no' => '__offer_no__']) }}"
            //                                     .replace('__offer_no__',
            //                                         response.offer_no);
            //                             }
            //                         });

            //                         $('#createPaperForm')[0].reset();
            //                         $('#dynamicRows').empty();
            //                         rowIndex = 1;
            //                         updateTotalQuestions();
            //                     },
            //                     error: function(xhr, status, error) {
            //                         console.log('check status');
            //                         if (xhr?.status == 422) {
            //                             $('#loadingIndicator').hide();
            //                             $('#saveData').prop('disabled', false);

            //                             Swal.fire(
            //                                 'Warning!',
            //                                 xhr?.responseJSON?.error,
            //                                 'error'
            //                             );
            //                         } else {
            //                             $('#loadingIndicator').hide();
            //                             $('#saveData').prop('disabled', false);

            //                             Swal.fire(
            //                                 'Error!',
            //                                 'There was an issue saving the data. Please try again.',
            //                                 'error'
            //                             );
            //                             console.log(xhr.responseText);
            //                         }
            //                         // Hide loading indicator and re-enable the button

            //                     }
            //                 });
            //             }
            //         });
            //     }
            // });




        });
    </script>

@endsection
