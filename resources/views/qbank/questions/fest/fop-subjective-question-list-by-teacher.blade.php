@extends('layout.main')
@section('title', 'Questions Subjective List')

<style>
    .card {
        border: 1px solid #00c282;
        font: message-box;
        box-shadow: 0 0 5px #00c282;
    }

    .offerBadge {
        /* float: left !important; */
        color: #fff !important;
        background: #f5821e !important;
        /* padding:4px 30px 3px 10px; */
        /* margin-top:5px; */
        padding: 0px 20px 0px 4px !important;
        margin-top: 0px !important;
        position: relative !important;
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

    table thead {
        background: #00c282;
        color: #fff;
        font-weight: 600;
    }

    .termBadge {
        /* float: left !important; */
        color: #fff !important;
        background: #00b8ff !important;
        padding: 5px 20px 5px 5px !important;
        margin-top: 0px !important;
        position: relative !important;
    }

    .termBadge:after {
        content: '';
        width: 0;
        height: 0;
        top: 0;
        position: absolute;
        right: 0;
        border-right: 10px solid #fff;
        border-top: 14px solid transparent;
        border-bottom: 12px solid transparent;
    }
</style>

@section('script')
    <style>

    </style>

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Questions List By this Offer No <span class="offerBadge">{{ $offerno }}</span>
                {{ $data[0]->program_short_name ?? '' }}
                {{ $data[0]->faculty_short_name ?? '' }}

                {{ $data[0]->course_title ?? '' }} Teacher : <span
                    class="badge badge-success">{{ $data[0]->emp_name ?? '' }}</span></h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <a target="_blank" href="{{ url('/f-question/create/f/subjective/' . base64_encode($offerno)) }}"
                        class="btn btn-outline-info"><i class="fa fa-plus-circle"> </i> &nbsp;&nbsp; Add Question</a>
                    &nbsp;&nbsp;
                    <a target="_blank" href="{{ url('/f-question/import/subjective/f/' . base64_encode($offerno)) }}"
                        class="btn btn-outline-success"> <i class="fa fa-plus-circle"> </i> &nbsp;&nbsp; Import Question</a>
                    &nbsp;&nbsp;
                    <a target="_blank" href="{{ url('/f-question/paper/list/subjective/f/' . base64_encode($offerno)) }}"
                        class="btn btn-outline-warning"><i class="fa fa-plus-circle"> </i> &nbsp;&nbsp; Subjective Paper
                        List</a>

                    &nbsp;&nbsp;
                    <a type="button" href="javascript:viod(0)" id="delete-selected"
                        class="btn btn-outline-danger"><i class="fa fa-minus-circle"></i>&nbsp;&nbsp;Delete
                        Selected</a>
                    {{-- <a type="button" id="delete-selected" class="btn btn-danger m-l-15"><i class="fa fa-plus-circle"></i>&nbsp;&nbsp;Archive Selected</a> --}}
                </ol>
            </div>
        </div>
    </div>

     {{-- ============================== insight  question --}}

    @php
        $offer_info_for_dental = DB::table('active_offerings')
            ->where(['offer_no' => $offerno])
            ->first();
        // dd($offer_info_for_dental);
        $resultsDentalAnnuals = DB::table('QB_DENTAL_COURSE_WITH_TOPICS as d')
            ->join('QB_QUESTIONS_FOP_SUBJECTIVES as q', 'd.ID', '=', 'q.topic_name')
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

        <div class="row  ">

            <div class="col-md-8 mb-6">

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

            <div class="col-md-4 mb-6">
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
                        <p class="card-title pr-3"> {{ strtoupper('Hard :') }}
                            <span class="badge badge-primary">{{ $result_mid->hard_count ?? 0 }} </span>
                        </p>
                        <p class="card-title pr-3"> {{ strtoupper('Moderate :') }}
                            <span class="badge badge-primary">{{ $result_mid->moderate_count ?? 0 }} </span>
                        </p>
                        <p class="card-title pr-3"> {{ strtoupper('Easy :') }}
                            <span class="badge badge-primary">{{ $result_mid->easy_count ?? 0 }} </span>
                        </p>
                        <p class="card-title pr-3"> {{ strtoupper('Total :') }}
                            <span class="badge badge-primary">{{ $result_mid->total_count ?? 0 }} </span>
                        </p>
                    </div>
                </div>
            </div>

            <div class="col mb-2">
                <div class="card custom-card new">
                    <div class="card-body d-flex w-100">
                        <p class="card-title pr-3">{{ strtoupper('New :') }}
                            <span class="badge badge-primary">{{ $result_mid->status_new_count ?? 0 }} </span>
                        </p>
                        <p class="card-title pr-3">{{ strtoupper('Reverted :') }}
                            <span class="badge badge-primary">{{ $result_mid->status_reverted_count ?? 0 }} </span>
                        </p>
                        <p class="card-title pr-3">{{ strtoupper('Approved :') }}
                            <span class="badge badge-primary">{{ $result_mid->status_approved_count ?? 0 }} </span>
                        </p>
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
                                $topic_name = DB::table('qb_fop_course_with_topics')->where('id', $val->topic_name)->first();
                                ?>
                                <p class="card-title pr-3"> {{ $topic_name->topic_name ?? 'No Topic' }}
                                    {{ $val->count ?? 0 }}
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
                        <p class="card-title pr-3"> {{ strtoupper('Hard :') }}
                            <span class="badge badge-primary">{{ $result_final->hard_count ?? 0 }} </span>
                        </p>
                        <p class="card-title pr-3"> {{ strtoupper('Moderate :') }}
                            <span class="badge badge-primary">{{ $result_final->moderate_count ?? 0 }} </span>
                        </p>
                        <p class="card-title pr-3"> {{ strtoupper('Easy :') }}
                            <span class="badge badge-primary">{{ $result_final->easy_count ?? 0 }} </span>
                        </p>
                        <p class="card-title pr-3"> {{ strtoupper('Total :') }}
                            <span class="badge badge-primary">{{ $result_final->total_count ?? 0 }} </span>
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
                        <p class="card-title pr-3">{{ strtoupper('Reverted :') }}
                            <span class="badge badge-primary">{{ $result_final->status_reverted_count ?? 0 }}</span>
                        </p>
                        <p class="card-title pr-3">{{ strtoupper('Approved :') }}
                            <span class="badge badge-primary">{{ $result_final->status_approved_count ?? 0 }}</span>
                        </p>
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

        {{-- <div class="row row-cols-1 row-cols-md-1">
            <div class="col mb-2">
                <div class="card custom-card">
                    <div class="card-body d-flex w-100">
                        @if (isset($result_topic_name_count_final) && count($result_topic_name_count_final) > 0)
                            @foreach ($result_topic_name_count_final as $val)
                                <?php
                                $topic_name = DB::table('qb_fop_course_with_topics')->where('id', $val->topic_name)->first();
                                ?>
                                <p class="card-title pr-3"> {{ $topic_name->topic_name ?? 'No Topic' }}
                                    {{ $val->count ?? 0 }}
                                </p>
                            @endforeach
                        @else
                            <p class="card-title">{{ 'No Topic' }}</p>
                        @endif
                    </div>
                </div>
            </div>
        </div> --}}
        @if ($offer_info_for_dental->faculty_id == 4)
            <div class="row row-cols-1 row-cols-md-1">
                <div class="col mb-2">
                    <div class="card custom-card shadow-sm">
                        <div class="card-body d-flex flex-wrap">
                            @if (isset($result_topic_name_count_final) && count($result_topic_name_count_final) > 0)
                                @php
                                    $topicIds = $result_topic_name_count_final->pluck('topic_name')->toArray();
                                    $topics = DB::table('qb_fop_course_with_topics')
                                        ->whereIn('id', $topicIds)
                                        ->pluck('topic_name', 'id');
                                @endphp
                                @foreach ($result_topic_name_count_final as $val)
                                    <p class="card-title pr-3 mb-2">
                                        {{ $topics[$val->topic_name] ?? 'No Topic' }}:
                                        <span class="badge badge-primary">{{ $val->count ?? 0 }}</span>
                                    </p>
                                @endforeach
                            @else
                                <p class="card-title text-muted">No Topic</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endif



    @endif
    {{-- ============================== insight  question --}}

    <div class="card">
        <div class="card-body">
            {{-- <ol style="text-justify: auto;font-weight: 600;color: #800000"> --}}
            {{-- <li>This page is used to define Courses, its Prerequisite, Course Outlines, Course Learning Outcomes and CLO to PLO Mapping.</li> --}}
            {{-- <li>Every Faculty has their own Courses mapped to Faculty Programs.</li> --}}
            {{-- </ol> --}}
            {{-- <h4 class="card-title">Courses List</h4> --}}
            <div class="table-responsive">

                @php
                    $offer_info_for_dental = DB::table('active_offerings')
            ->where(['offer_no' => $offerno])
            ->first();
                @endphp
                @if ( $offer_info_for_dental->faculty_id ==4)

                @php

                    $secret = DB::table('safaculty_eds')->where('faculty_id', $offer_info_for_dental->faculty_id)->first();
                @endphp

                <table id="example23" class="display  table table-hover table-bordered" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th></th>
                            <th>S.No</th>
                            <th>Question & Options</th>
                            <th>
                                {{ isset($data[0]) && $data[0]->faculty_id == '4' ? 'Topic' : 'ClO-PLO/None-OB' }}
                            </th>
                            {{--
                            @if (isset($data[0]) && $data[0]->faculty_id == '4' && isset($data[0]->fop_paper_type))
                                <th>Paper Type</th>
                            @endif --}}
                            @if (isset($data[0]) && $data[0]->faculty_id != '4')
                                <th>Q-Marks</th>
                            @endif
                            <th>Difficulty</th>
                            <th>Mid/Final Term</th>
                            <th>Status</th>
                            @if ($data->contains('status', 'Reverted') || $data->contains('status', 'New'))
                                <th>Action</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>


                        @if($expiredCount > 0)
                            <div class="alert alert-info"  style="color: rgb(255, 0, 0); background-color: rgba(135, 231, 231, 0.584); text-align: center;">
                                <h3 style="text-transform: uppercase;font-weight: bold;">
                                The time for these {{ $expiredCount }}  questions has expired, which is why they have been hidden.
                                </h3>
                            </div>
                        @endif
                        @if (isset($data))
                            @foreach ($data as $key => $item)
                            @if(!$item->is_expired)
                                <tr>
                                    @php
                                        // Calculate the time difference for 'New' status
                                        if ($item->status == 'New') {
                                            $created = \Carbon\Carbon::parse($item->created_at);
                                            $currentTime_New = \Carbon\Carbon::now();
                                            $timeElapsed_New = $currentTime_New->diffInSeconds($created);
                                            $totalSecondsRemaining_New_Edit = max(3600 - $timeElapsed_New, 0); // 24 hours = 86400 seconds
                                        }
                                    @endphp
                                    <th>
                                        @if ($item->status == 'New' && $totalSecondsRemaining_New_Edit > 0)
                                            <input type="checkbox" class="question-checkbox delete-checkbox"
                                                value="{{ $item->id }}">

                                            <span id="counter-New-{{ $item->id }}"
                                                data-seconds="{{ $totalSecondsRemaining_New_Edit }}">
                                                ({{ floor($totalSecondsRemaining_New_Edit / 3600) }}h
                                                {{ floor(($totalSecondsRemaining_New_Edit % 3600) / 60) }}m
                                                {{ $totalSecondsRemaining_New_Edit % 60 }}s)
                                            </span>
                                        @endif

                                    </th>
                                    <td>{{ ++$key }}</td>

                                    <input type="hidden" class="q-class" value="{{ $item->id }}" name="">

                                    <td>

                                            {!! \App\Helpers\NotificationHelper::customEcrypto($item->question , $secret->faculty_no) ?? '' !!}

                                        @if (isset($item->imagename))
                                            <img src="{{ url('public/qbank/fest_image_upload_subjective/' . $item->imagename) }}"
                                                alt="Image" class="img-fluid img-thumbnail"
                                                style="max-width: 30%; max-height:30%;">
                                        @endif
                                    </td>

                                    <td>{{ isset($item->q_clo_column)
                                        ? $item->q_clo_column . ' & ' . $item->q_plo_column
                                        : ($item->faculty_id == '4'
                                            ? $item->topic_course_code . ' - ' . $item->topic_course_name
                                            : $item->none_ob) }}
                                    </td>
                                    {{-- @if ($item->faculty_id == '4')
                                <td>

                                    {{ $item->fop_paper_type ?? null }}
                                </td>
                                @endif --}}
                                    @if (isset($data[0]) && $data[0]->faculty_id != '4')
                                        <td>{{ $item->q_marks ?? 'N/A' }}</td>
                                    @endif

                                    <td>{{ $item->difficulty_index ?? 'N/A' }}</td>
                                    <td class="text-nowrap">
                                        <span class="termBadge">
                                            {{ $item->q_type_term ?? 'N/A' }}
                                        </span>
                                    </td>

                                    <td>
                                        <span
                                            class=" {{ $item->status == 'Approved' ? 'btn btn-success' : ($item->status == 'New' ? 'btn btn-success' : ($item->status == 'Reverted' ? 'btn btn-danger' : '')) }} ">{{ strtoupper($item->status) ?? '' }}</span>
                                    </td>

                                    @if ($item->status == 'Reverted')
                                        @php
                                            // Calculate the time difference between the current time and edit_time
                                            $editTime = \Carbon\Carbon::parse($item->edit_time);
                                            $currentTime = \Carbon\Carbon::now();
                                            $timeElapsed = $currentTime->diffInSeconds($editTime);
                                            $totalSecondsRemaining = max(3600 - $timeElapsed, 0); // 24 hours = 86400 seconds
                                        @endphp

                                        @if ($totalSecondsRemaining > 0)
                                            <td class="text-nowrap" style="text-align: center">
                                                <a target="_blank" class="btn btn-primary btn-md" style="font-size: 14px"
                                                    href="{{ route('f-questions-edit-subjective-fop', base64_encode($item->id)) }}">Edit

                                                    <span style="color: #000; font-weight: 600;"
                                                        id="counter-{{ $item->id }}"
                                                        data-seconds="{{ $totalSecondsRemaining }}"></span>
                                                </a>
                                                <br>
                                            </td>
                                        @else
                                            <td>
                                                <span>Time Expired</span>
                                            </td>
                                        @endif
                                    @endif

                                    @if ($item->status == 'New')
                                        @php
                                            // Calculate the time difference between the current time and edit_time
                                            $created = \Carbon\Carbon::parse($item->created_at);
                                            $currentTime_New = \Carbon\Carbon::now();
                                            $timeElapsed_New = $currentTime_New->diffInSeconds($created);
                                            $totalSecondsRemaining_New = max(3600 - $timeElapsed_New, 0); // 24 hours = 86400 seconds
                                        @endphp

                                        @if ($totalSecondsRemaining_New > 0)
                                            <td class="text-wrap" style="text-align: center">
                                                <a target="_blank" class="btn btn-primary btn-md" style="font-size: 14px"
                                                    href="{{ route('f-questions-edit-subjective-fop', base64_encode($item->id)) }}">Edit
                                                    <span style="color: #000; font-weight: 600;"
                                                        id="counter-Edit-{{ $item->id }}"
                                                        data-seconds="{{ $totalSecondsRemaining_New }}"></span>
                                                </a>
                                                <br>
                                                <br>
                                                <a class="btn btn-danger btn-md delete-fest-btn"
                                                    data-id="{{ $item->id }}" style="font-size: 14px;"
                                                    href="javascript:void(0)">Delete
                                                    <span style="color: #000; font-weight: 600;"
                                                        id="counter-Delete-{{ $item->id }}"
                                                        data-seconds="{{ $totalSecondsRemaining_New }}"></span>
                                                </a>
                                                <br>
                                            </td>
                                        @else
                                            <td>
                                                <span>Time Expired</span>
                                            </td>
                                        @endif
                                    @endif
                                </tr>
                            @endif
                            @endforeach
                        @endif
                    </tbody>
                </table>
                 @endif
            </div>
        </div>
    </div>

@endsection
@section('script')

    <script src="{{ asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>

    <!-- start - This is for export functionality only -->
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            function updateCountdownNew(id, seconds) {
                const counterElementEdit = document.getElementById('counter-Edit-' + id);
                const counterElementDelete = document.getElementById('counter-Delete-' + id);
                if (!counterElementEdit || !counterElementDelete) return;

                const hours = Math.floor(seconds / 3600);
                const minutes = Math.floor((seconds % 3600) / 60);
                const remainingSeconds = seconds % 60;

                if (seconds > 0) {
                    // Countdown show karo
                    counterElementEdit.textContent = '(' + hours + 'h ' + minutes + 'm ' + remainingSeconds + 's)';
                    counterElementDelete.textContent = '(' + hours + 'h ' + minutes + 'm ' + remainingSeconds +
                        's)';
                } else {
                    // Time khatam hone par
                    counterElementEdit.textContent = 'Time Expired';
                    counterElementDelete.textContent = 'Time Expired';

                    // Hide the checkbox if time has expired
                    const checkbox = document.querySelector(`.question-checkbox[value="${id}"]`);
                    if (checkbox) {
                        checkbox.parentElement.style.display = 'none'; // Hide the checkbox
                    }
                }
            }

            document.querySelectorAll('span[id^="counter-Edit-"]').forEach(function(element) {
                const id = element.getAttribute('id').split('-')[2]; // 2nd part of the id (Edit-X)
                let seconds = parseInt(element.getAttribute('data-seconds'), 10); // Ensure integer parsing

                if (!isNaN(seconds) && seconds > 0) {
                    // Set countdown
                    setInterval(function() {
                        if (seconds > 0) {
                            seconds--;
                            updateCountdownNew(id, seconds);
                        }
                    }, 1000); // Update har second mein
                } else {
                    console.error('Invalid seconds for countdown');
                }
            });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            function updateCountdown(id, seconds) {
                const counterElement = document.getElementById('counter-' + id);
                if (!counterElement) return;

                // Calculate hours, minutes, and seconds from the remaining total seconds
                const hours = Math.floor(seconds / 3600);
                const minutes = Math.floor((seconds % 3600) / 60);
                const remainingSeconds = seconds % 60;

                if (seconds > 0) {
                    // Display countdown
                    counterElement.textContent = '(' + hours + ' :' + minutes + ' : ' + remainingSeconds + ')';
                } else {
                    // Time is up
                    counterElement.textContent = 'Time Expired';
                }
            }

            // Get all countdown spans and initialize timers
            document.querySelectorAll('span[id^="counter-"]').forEach(function(element) {
                const id = element.getAttribute('id').split('-')[1];
                let seconds = parseInt(element.getAttribute('data-seconds'));

                // Start the countdown timer
                setInterval(function() {
                    if (seconds > 0) {
                        seconds--;
                        updateCountdown(id, seconds);
                    }
                }, 1000); // Update every second
            });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            function updateCountdownNew(id, seconds) {
                const counterElement = document.getElementById('counter-New-' + id);
                if (!counterElement) return;

                const hours = Math.floor(seconds / 3600);
                const minutes = Math.floor((seconds % 3600) / 60);
                const remainingSeconds = seconds % 60;

                if (seconds > 0) {
                    // Agar seconds positive hain toh countdown show karo
                    counterElement.textContent = '(' + hours + 'h ' + minutes + 'm ' + remainingSeconds + 's)';
                } else {
                    // Time khatam hone par
                    counterElement.textContent = 'Time Expired';
                }
            }

            document.querySelectorAll('span[id^="counter-New-"]').forEach(function(element) {
                const id = element.getAttribute('id').split('-')[2]; // 2nd part of the id (New-X)
                let seconds = parseInt(element.getAttribute('data-seconds-New'),
                    10); // Ensure integer parsing

                if (!isNaN(seconds) && seconds > 0) {
                    // Set countdown
                    setInterval(function() {
                        if (seconds > 0) {
                            seconds--;
                            updateCountdownNew(id, seconds);
                        }
                    }, 1000); // Update har second mein
                } else {
                    console.error('Invalid seconds for countdown');
                }
            });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            function updateCountdown(id, seconds, action) {
                const counterElement = document.getElementById('counter-' + action + '-' + id);
                if (!counterElement) return;

                const hours = Math.floor(seconds / 3600);
                const minutes = Math.floor((seconds % 3600) / 60);
                const remainingSeconds = seconds % 60;

                if (seconds > 0) {
                    counterElement.textContent = '(' + hours + 'h ' + minutes + 'm ' + remainingSeconds + 's)';
                } else {
                    counterElement.textContent = 'Time Expired';
                }
            }

            document.querySelectorAll('span[id^="counter-"]').forEach(function(element) {
                const id = element.getAttribute('id').split('-')[2]; // Extract the id
                let seconds = parseInt(element.getAttribute('data-seconds'),
                    10); // Use the same attribute for both

                if (!isNaN(seconds) && seconds > 0) {
                    const action = element.getAttribute('id').split('-')[
                        1]; // Extract whether it's Edit or Delete
                    setInterval(function() {
                        if (seconds > 0) {
                            seconds--;
                            updateCountdown(id, seconds,
                                action); // Pass the action (Edit or Delete)
                        }
                    }, 1000);
                } else {
                    console.error('Invalid seconds for countdown');
                }
            });
        });
    </script>

    <script>
        $(document).ready(function() {

            $('#example23').DataTable({

                dom: 'Bfrtip',
                order: [
                    [0, 'asc']
                ],
                responsive: false,
                paging: false,
                scrollX: true,
                buttons: [

                ]
            });

            $('#top-scroll').on('scroll', function() {
                $('#example_wrapper .dataTables_scrollBody').scrollLeft($(this).scrollLeft());
            });

            // multiple delete option

            $('#select-all').on('click', function() {
                $('.delete-checkbox').prop('checked', this.checked);
            });

            // multiple selected delete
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
                        confirmButtonText: 'Yes, archive it!'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $.ajax({
                                url: '{{ route('f-questions-multiple-delete-subjective-fop') }}',
                                method: 'POST',
                                data: {
                                    ids: selectedIds,
                                    _token: '{{ csrf_token() }}'
                                },
                                success: function(response) {
                                    Swal.fire(
                                        'Archived!',
                                        'SSelected questions have been archived.',
                                        'success'
                                    ).then(() => {
                                        location
                                            .reload(); // Reload the page to reflect the changes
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
        });
        // $('#myTable').DataTable({
        //     responsive: true
        // });
    </script>

    {{-- delete ajax --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Delete button click event
            document.querySelectorAll('.delete-fest-btn').forEach(function(button) {
                button.addEventListener('click', function() {
                    const id = this.getAttribute('data-id'); // Get the item ID

                    // SweetAlert confirmation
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
                            // AJAX call to delete
                            $.ajax({
                                url: "{{ route('f-questions-delete-subjective-fop') }}",
                                method: 'POST',
                                data: {
                                    _token: '{{ csrf_token() }}', // Add CSRF token
                                    id: id // Pass the item ID
                                },
                                success: function(response) {
                                    Swal.fire(
                                        'Deleted!',
                                        'Your file has been deleted.',
                                        'success'
                                    ).then(() => {
                                        // Page reload after successful deletion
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
            });
        });
    </script>

@endsection
