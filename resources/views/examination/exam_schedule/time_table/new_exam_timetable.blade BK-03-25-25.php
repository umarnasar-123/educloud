@extends('layout.main')
@section('title', 'Add / Edit Exam Timetable Header')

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
                    <h4 class="card-title">Create Course</h4>
                    {{-- <h5 class="card-subtitle">made with bootstrap elements</h5> --}}

                    <button onclick="window.history.back()" class="btn btn-clrs btn-sm">Back</button>
                    <form class="form pt-3" method="POST" action="{{ route('add-time-table-header') }}">
                        @CSRF

                        <input type="hidden" name="offer_type_id" class="btn btn-primary btn-sm"
                            value="{{ $searchOfferType }}">
                        <input type="hidden" name="project_id" class="btn btn-primary btn-sm"
                            value="{{ $searchProjectTerm }}">
                        <input type="hidden" name="faculty_id" class="btn btn-primary btn-sm"
                            value="{{ $searchFacultyTerm }}">
                        <input type="hidden" name="entry_date" value="{{ \Carbon\Carbon::now()->format('d-M-y') }}">
                        <input type="hidden" name="entry_user" value="{{ auth()->user()->emp_id }}">

                        <div class="row">

                            <div class="col-md-1">
                                <div class="form-group">
                                    <label>Exam ID</label>
                                    <div class="input-group mb-3">
                                        <input type="text" name="exam_id" value="{{ $examid }}" readonly required
                                            class="form-control" placeholder="">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Exam Name</label>
                                    <div class="input-group mb-3">
                                        <input type="text" name="exam_name" minlength="" maxlength="" required
                                            class="form-control" placeholder="">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group">

                                    <label>Mid_Final</label>
                                    <div class="">
                                        <select class="form-control custom-select" name="mid_final" required>
                                            <option value="">Select</option>
                                            <option value="Final Term">Final Term</option>
                                            <option value="Mid Term">Mid Term</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Offer Id</label>
                                    <div class="input-group mb-3">
                                        <input type="text" id="" class="form-control" required name="offer_ids"
                                            placeholder="" />
                                        {{-- <div id="suggesstion-box"></div> --}}
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>No of Sessions</label>
                                    <div class="input-group mb-3">
                                        <input type="text" name="no_of_session" id="intTextBox1" required
                                            class="form-control" placeholder="">
                                        {{-- <span class="validity"></span> --}}
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-1">
                                <div class="form-group">
                                    <label>Total Seats</label>
                                    <div class="input-group mb-3">
                                        <input type="text" name="total_seats" id="intTextBox2" required
                                            class="form-control" placeholder="">
                                        {{-- <span class="validity"></span> --}}
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Include Lab Courses</label>
                                    <div class="input-group mb-3">
                                        <select class="form-control custom-select" name="include_lab_courses" required
                                            id="include_lab_courses">
                                            <option selected value="Y">Yes</option>
                                            <option value="N">No</option>
                                        </select>
                                        {{-- <input readonly type="text" name="include_lab_courses" id="intTextBox3" required
                                            class="form-control" placeholder="Include Lab Courses" value="No"> --}}
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Status For Student</label>
                                    <div class="input-group mb-3">
                                        <select class="form-control custom-select" name="status_for_student" required>
                                            <option selected value="Hide">Hide</option>
                                            <option value="Show">Show</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <button type="submit" class="btn btn-success mr-2">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('script')


@endsection
