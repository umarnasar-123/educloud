@extends('layout.main')
@section('title', 'Edit Exam Timetable Header')

@section('main')
    <style>
        /*.frmSearch {*/
        /*    border: 1px solid #a8d4b1;*/
        /*    !*background-color: #c6f7d0;*!*/
        /*    margin: 2px 0px;*/
        /*    padding: 40px;*/
        /*    border-radius: 4px;*/
        /*}*/

        .card {
            border: 1px solid #00c282;
            font: message-box;
            box-shadow: 0 0 5px #00c282;
        }

        .offerBadge {
            float: left !important;
            color: #fff !important;
            background: #f5821e !important;
            padding: 4px 20px 4px 4px !important;
            margin-top: 0px !important;
            position: relative !important;
            font-size: 14px;
        }

        .offerBadge:after {
            content: '';
            width: 0;
            height: 0;
            top: 0;
            position: absolute;
            right: 0;
            border-right: 13px solid #fff;
            border-top: 13px solid transparent;
            border-bottom: 13px solid transparent;
        }

        #country-list {
            float: left;
            list-style: none;
            margin-top: -3px;
            padding: 0;
            width: 390px;
            position: absolute;
            z-index: 99 !important;
            overflow-y: scroll;
            height: 200px;
        }

        #country-list li {
            padding: 10px;
            background: #f0f0f0;
            border-bottom: #bbb9b9 1px solid;
        }

        #country-list li:hover {
            background: #ece3d2;
            cursor: pointer;
        }

        #search-box {
            padding: 10px;
            border: #a8d4b1 1px solid;
            border-radius: 4px;
        }
    </style>

    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="container-fluid" style="background: white;margin-top: -10px;">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor" style="color: darkgreen;"><b>@yield('title')</b></h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        {{--                        <li class="breadcrumb-item"><a href="{{ url('/timetable/result?offer='.$searchOfferType.'&project='.$searchProjectTerm.'&faculty='.$searchFacultyTerm.'&submit=Search') }}">Timetable List</a></li> --}}
                        <li class="breadcrumb-item"><a href="{{ route('time-table-generate') }}">Timetable List</a></li>
                        <li class="breadcrumb-item active">@yield('title')</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row" style="margin-top: 2rem;">
        <div class="col-12">
            @if (session()->has('success'))
                <div class="alert alert-success">
                    {{ session()->get('success') }}
                </div>
            @endif

            @if (session()->has('errors'))
                <div class="alert alert-danger">
                    {{ session()->get('errors') }}
                </div>
            @endif
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12 ">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Edit Course</h4>
                    {{-- <h5 class="card-subtitle">made with bootstrap elements</h5> --}}
                    <button onclick="window.history.back()" class="btn btn-clrs btn-sm">Back</button>

                    <form class="form pt-3" method="POST" action="{{ route('update-time-table-header') }}">
                        @CSRF
                        @foreach ($edit_record as $edit_records)
                            <input type="hidden" name="offer_type_id" class="btn btn-primary btn-sm"
                                value="{{ isset($edit_records->offer_type) ? $edit_records->offer_type : '' }}">
                            <input type="hidden" name="project_id" class="btn btn-primary btn-sm"
                                value="{{ isset($edit_records->project_id) ? $edit_records->project_id : '' }}">
                            <input type="hidden" name="faculty_id" class="btn btn-primary btn-sm"
                                value="{{ isset($edit_records->faculty_id) ? $edit_records->faculty_id : '' }}">

                            <div class="row">

                                <div class="col-md-1">
                                    <div class="form-group">
                                        <label>Exam ID</label>
                                        <div class="input-group mb-3">
                                            <input type="text" name="exam_id"
                                                value="{{ isset($edit_records->exam_id) ? $edit_records->exam_id : '' }}"
                                                readonly required class="form-control" placeholder="">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Exam Name</label>
                                        <div class="input-group mb-3">
                                            <input type="text" name="exam_name" minlength="" maxlength="" required
                                                class="form-control" placeholder=""
                                                value="{{ isset($edit_records->exam_type) ? $edit_records->exam_type : '' }}">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>Mid_Final</label>
                                        <div class="">
                                            <select class="form-control custom-select" name="mid_final" required>
                                                <option value="Final Term"
                                                    @if (isset($edit_records->mid_final)) @if ($edit_records->mid_final == 'Final Term') selected @endif
                                                    @endif>Final Term</option>
                                                <option value="Mid Term"
                                                    @if (isset($edit_records->mid_final)) @if ($edit_records->mid_final == 'Mid Term') selected @endif
                                                    @endif>Mid Term</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label>Offer Ids</label>
                                        <div class="input-group mb-3">
                                            <input readonly type="text" class="form-control" required name="offer_ids"
                                                value="{{ isset($edit_records->offer_ids) ? $edit_records->offer_ids : '' }}" />
                                            {{-- <div id="suggesstion-box"></div> --}}
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>No of Sessions</label>
                                        <div class="input-group mb-3">
                                            <input type="text" name="no_of_sessions" id="intTextBox1" required
                                                class="form-control" placeholder=""
                                                value="{{ isset($edit_records->no_of_sessions) ? $edit_records->no_of_sessions : '' }}">
                                            {{-- <span class="validity"></span> --}}
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-1">
                                    <div class="form-group">
                                        <label>Total Seats</label>
                                        <div class="input-group mb-3">
                                            <input type="text" name="total_seats" id="intTextBox2" required
                                                class="form-control"
                                                placeholder=""value="{{ isset($edit_records->total_seats) ? $edit_records->total_seats : '' }}">
                                            {{-- <span class="validity"></span> --}}
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>Include Lab Courses </label>
                                        <div class="input-group mb-3">
                                            <input readonly type="text" name="include_lab_courses" id="intTextBox3"
                                                required class="form-control" placeholder=""
                                                value="{{ isset($edit_records->include_lab_courses) ? $edit_records->include_lab_courses : 'No' }}">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group">

                                        <label>Status For Student</label>
                                        <div class="input-group mb-3">
                                            <select class="form-control custom-select" name="status_for_student" required>
                                                {{-- <option value="">Select</option> --}}
                                                <option value="Hide"
                                                    @if (isset($edit_records->status_for_student)) @if ($edit_records->status_for_student == 'Hide') selected @endif
                                                    @endif>Hide</option>
                                                <option value="Show"
                                                    @if (isset($edit_records->status_for_student)) @if ($edit_records->status_for_student == 'Show') selected @endif
                                                    @endif>Show</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <button style="margin-top:1.7rem;" type="submit"
                                        class="btn btn-success mr-2">Submit</button>
                                </div>

                            </div>
                        @endforeach
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('script')

@endsection
