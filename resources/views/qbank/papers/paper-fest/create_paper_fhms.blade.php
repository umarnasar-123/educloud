@extends('layout.main')
@section('title', 'Create paper')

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
            <h4 class="text-themecolor">Create paper</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active">Create paper</li>
                </ol>
            </div>
        </div>
    </div>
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
                    <h4 class="card-title">Create paper</h4>
                    <form action="{{ route('f-questions-delete-creatFHMS-post') }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        <div id="dynamicRows">
                            <div class="row form-row" id="row-0">



                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Mid/Final Term</label>
                                        <div class="input-group mb-3">
                                            <!-- Added `[]` in the name attribute for multiple selection -->
                                            <select class="form-control custom-select select2" id="term_type"
                                                name="term_type" required  style="width: 423.833px;padding: 20px">
                                                <option disabled value="" selected>Select Mid Or Final</option>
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
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Offer No</label>
                                    <div class="input-group mb-4">
                                        <select class="form-control custom-select select2" name="offer_no" required>
                                            <option value="" disabled selected>--Select offer No--</option>
                                            @foreach ($activePorgram as $clo)
                                                @php
                                                    $facultyGet = DB::table('faculties')
                                                        ->where('faculty_id', $clo->faculty_id)
                                                        ->first();
                                                @endphp
                                                <option value="{{ $clo->offer_no }}">Offer No; {{ $clo->offer_no }} &emsp;
                                                    Faculty: {{ $facultyGet->faculty_short_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>



                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Total Questions</label>
                                    <input type="number" step="any" name="number_of_question" required
                                        class="form-control question-count input-dynamic"
                                        placeholder="Enter Number of Questions" maxlength="3">
                                </div>
                            </div>

                        </div>

                        <button type="submit" class="btn btn-info mt-3">Save</button>

                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('script')

@endsection
