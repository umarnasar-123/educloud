@extends('layout.main')
@section('title','Batches Grade Criteria')

@section('main')
    <style>
        body {
            zoom: 80%;
        }
        .paginate_css {
            background: #efa690;
            color: white;
            padding: 0px 20px;
            font-size: 20px;
            border: unset;
            border-radius: 5px;
        }
        .pagination_div {
            float: right;
            padding: 15px;
            border: 1px solid #bb7c7c;
            border-radius: 10px;
            margin: 0px 30px 30px;
        }
    </style>
    <div class="container-fluid" style="background: white;margin-top: -10px;">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor" style="color: darkgreen;" ><b>Batches Grade Criteria</b></h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Batches Grade Criteria</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <br>
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">

                    <h4 class="card-title heading-blue">Batches Grade Criteria</h4>
                    {{--                    <h6 style="color: maroon;"  class="card-subtitle">This page is used to define new batch / class code. Every new batch need approved curriculum, grade criteria and Credit Hrs Limit etc.--}}
                    {{--                        <br>Fee package is also integral part of class codes other wise default fee package will not apply on student during students Enrollment.</h6>--}}
                    {{-- <div class="table-responsive m-t-40"> --}}

                    @php
                        $class_code_ids = \Illuminate\Support\Facades\DB::table('main_class_codes')->select('class_code_id')->get();
                        $class_code = \Illuminate\Support\Facades\DB::table('main_class_codes')->select('class_code')->get();
                        $program_short_name = \Illuminate\Support\Facades\DB::table('main_class_codes')
                                    ->join('programs', 'programs.program_id', '=', 'main_class_codes.program_id')
                                    ->select('main_class_codes.program_id', 'programs.program_id as pr_id', 'programs.program_short_name')
                                        ->distinct()
                                    ->get();
                        $semester_name = \Illuminate\Support\Facades\DB::table('main_class_codes')
                                    ->join('semesters', 'semesters.semester_id', '=', 'main_class_codes.semester_id')
                                    ->select('main_class_codes.semester_id', 'semesters.semester_id as sem_id', 'semesters.semester_name')
                                        ->distinct()
                                    ->get();
                        $cr = \Illuminate\Support\Facades\DB::table('main_class_codes')
                                    ->select('CREDIT_HRS')
                                        ->distinct()->orderBy('CREDIT_HRS', 'asc')
                                    ->get();
                           $projects = \Illuminate\Support\Facades\DB::table('main_class_codes')
                                    ->join('projects', 'projects.project_id', '=', 'main_class_codes.project_id')
                                    ->select('main_class_codes.project_id', 'projects.project_id as proj_id', 'projects.project_short_name')
                                    ->distinct()
                                    ->get();
                            $faculties = \Illuminate\Support\Facades\DB::table('faculties')
                                            ->where('faculty_short_name', 'not like', '%Admin%')
                                            ->get();
                                    $years = \Illuminate\Support\Facades\DB::table('main_class_codes')
                                    ->select('year')
                                    ->distinct()
                                    ->get();
                       //dd($projects);

                    @endphp
                    <div class="table-responsive" id="faculty_wise">
                        <table id=""
                               class="display nowrap table table-hover table-striped table-bordered"
                               cellspacing="0" width="100%">
                            {{--                            <button style="margin-bottom: 0.5rem;" type="button" id="export_button_faculty" class="btn btn-success btn-sm">Export</button>--}}
                            <thead class="thead-dark">
                            <tr>
                                <th>
                                    <select class="form-control select2" name="class_code_id" id="class_code_id" onchange="updateQueryParam('class_code_id', this.value)">
                                        <option value="">ID</option>
                                        @foreach($class_code_ids as $item)
                                            <option value="{{$item->class_code_id}}" {{isset($_GET['class_code_id']) && $_GET['class_code_id'] == $item->class_code_id ? 'selected': '' }}>{{$item->class_code_id}}</option>
                                        @endforeach
                                    </select>
                                </th>
                                <th>
                                    <select class="form-control select2" name="class_code" id="" onchange="updateQueryParam('class_code', this.value)">
                                        <option value="">Class Code</option>
                                        @foreach($class_code as $item)
                                            <option value="{{$item->class_code}}" {{isset($_GET['class_code']) && $_GET['class_code'] == $item->class_code ? 'selected': '' }}>{{$item->class_code}}</option>
                                        @endforeach
                                    </select>
                                </th>
                                <th>
                                    <select class="form-control select2" name="program_short_name" id="" onchange="updateQueryParam('program_short_name', this.value)">
                                        <option value="">Program</option>
                                        @foreach($program_short_name as $item)
                                            <option value="{{$item->program_short_name}}" {{isset($_GET['program_short_name']) && $_GET['program_short_name'] == $item->program_short_name ? 'selected': '' }}>{{$item->program_short_name}}</option>
                                        @endforeach
                                    </select>
                                </th>
                                <th> <select class="form-control select2" name="semester_id" id="" onchange="updateQueryParam('semester_id', this.value)">
                                        <option value="">Semester</option>
                                        @foreach($semester_name as $item)
                                            <option value="{{$item->semester_id}}" {{isset($_GET['semester_id']) && $_GET['semester_id'] == $item->semester_id ? 'selected': '' }}>{{$item->semester_name}}</option>
                                        @endforeach
                                    </select>
                                </th>
                                <th>
                                    <select class="form-control select2" name="credit_hr" id="" onchange="updateQueryParam('credit_hr', this.value)">
                                        <option value="-1"  {{isset($_GET['credit_hrs']) && $_GET['credit_hrs'] == -1 ? 'selected': '' }}>Cr Hr</option>
                                        @foreach($cr as $item)
                                            <option value="{{$item->credit_hrs}}" {{isset($_GET['credit_hrs']) && $_GET['credit_hrs'] == $item->credit_hrs ? 'selected': '' }}>{{$item->credit_hrs}}</option>
                                        @endforeach
                                    </select>
                                </th>
                                <th>
                                    <select class="form-control select2" name="project_id" id="" onchange="updateQueryParam('project_id', this.value)">
                                        <option value="">Project</option>
                                        @foreach($projects as $item)
                                            <option value="{{$item->project_id}}" {{isset($_GET['project_id']) && $_GET['project_id'] == $item->project_id ? 'selected': '' }}>{{$item->project_short_name}}</option>
                                        @endforeach
                                    </select>
                                </th>
                                <th>
                                    <select class="form-control select2" name="faculty_id" id="" onchange="updateQueryParam('faculty_id', this.value)">
                                        <option value="">Faculty</option>
                                        @foreach($faculties as $item)
                                            <option value="{{$item->faculty_id}}" {{isset($_GET['faculty_id']) && $_GET['faculty_id'] == $item->faculty_id ? 'selected': '' }}>{{$item->faculty_short_name}}</option>
                                        @endforeach
                                    </select>
                                </th>
                                <th>
                                    <select class="form-control select2" name="year" id="" onchange="updateQueryParam('year', this.value)">
                                        <option value="">Year</option>
                                        @foreach($years as $item)
                                            <option value="{{$item->year}}" {{isset($_GET['year']) && $_GET['year'] == $item->year ? 'selected': '' }}>{{$item->year}}</option>
                                        @endforeach
                                    </select>
                                </th>
                                <th>
                                    <select class="form-control select2" name="sessions" id="" onchange="updateQueryParam('sessions',this.value)">
                                        <option value="">Sessions</option>
                                        <option value="Fall" {{isset($_GET['sessions']) && $_GET['sessions'] == 'Fall' ? 'selected': '' }}>Fall</option>
                                        <option value="Spring" {{isset($_GET['sessions']) && $_GET['sessions'] == 'Spring' ? 'selected': '' }}>Spring</option>
                                    </select>
                                </th>
                                <th>
                                    <select class="form-control select2" name="program_type" id="" onchange="updateQueryParam('program_type',this.value)">
                                        <option value="">Prog Type</option>
                                        <option value="Undergraduate" {{isset($_GET['program_type']) && $_GET['program_type'] == 'Undergraduate' ? 'selected': '' }}>Undergraduate</option>
                                        <option value="Graduate" {{isset($_GET['program_type']) && $_GET['program_type'] == 'Graduate' ? 'selected': '' }}>Graduate</option>
                                        <option value="Post-Graduate" {{isset($_GET['program_type']) && $_GET['program_type'] == 'Spring' ? 'selected': '' }}>Post-Graduate</option>
                                    </select>
                                </th>
                                <th>
                                    <select class="form-control select2" name="class_status" id="" onchange="updateQueryParam('class_status',this.value)">
                                        <option value="">Status</option>
                                        <option value="Running" {{isset($_GET['class_status']) && $_GET['class_status'] == 'Running' ? 'selected': '' }}>Running</option>
                                        <option value="Completed" {{isset($_GET['class_status']) && $_GET['class_status'] == 'Completed' ? 'selected': '' }}>Completed</option>
                                    </select>
                                </th>
                                <th>Action</th>
                            </tr>
                            </thead>
                            <tbody>

                            @foreach($batches as $item)

                                <tr>
                                    <td>{{$item->class_code_id}}</td>
                                    <td>{{$item->class_code}}</td>
                                    <td>{{$item->program_short_name}}</td>

                                    {{-- <td>{{isset($sem_name[0]->semester_name) ? $sem_name[0]->semester_name : ''}}</td> --}}
                                    <td>
                                        {{$item->semester_name}}
                                    </td>
                                    <td>{{$item->credit_hrs}}</td>
                                    <td>{{$item->project_short_name}}</td>
                                    <td>{{$item->faculty_short_name}}</td>
                                    <td>{{$item->year}}</td>
                                    <td>{{$item->sessions}}</td>
                                    <td>{{$item->program_type}}</td>
                                    <td>{{$item->class_status}}</td>
                                    <td>
                                        <a href="{{route('batch-grade-edit', $item->class_code_id)}}" class="btn btn-sm btn-primary">Edit</a>
                                    </td>

                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="pagination_div">
                            @php
                                $lastPage = $batches->lastPage();
                                $currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
                                $range = 5; // Number of pages before and after the current page
                                $startPage = max(1, $currentPage - $range);
                                $endPage = min($lastPage, $currentPage + $range);
                            @endphp

                            @for ($i = 1; $i <= $lastPage; $i++)
                                @if ($i === 1 || $i === $lastPage || ($i >= $startPage && $i <= $endPage))
                                    <button
                                        {{ $i === $currentPage ? 'disabled' : '' }}
                                        style="{{ $i === $currentPage ? 'background: #e87350;' : '' }}"
                                        class="paginate_css" href="{{ route('batch-definition-list') }}?page={{ $i }}"
                                        onclick="paginateLinks({{ $i }})">
                                        {{ $i }}
                                    </button>
                                @elseif ($i === $startPage - 1 || $i === $endPage + 1)
                                    <span style="font-size: 30px">. . .</span>
                                @endif
                            @endfor
                        </div>



                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
@section('script')
    <script>

        function paginateLinks(e) {
            // alert(e)

            let selectedValue = e;
            if (selectedValue !== null) {
                // Get the current URL
                var currentUrl = new URL(window.location.href);

                // Check if the parameter already exists in the URL
                if (currentUrl.searchParams.has('page')) {
                    // If it exists, update its value
                    currentUrl.searchParams.set('page', selectedValue);
                } else {
                    // If it doesn't exist, add it
                    currentUrl.searchParams.append('page', selectedValue);
                }

                // Get the updated URL and navigate to it
                let newUrl = currentUrl.toString();
                window.location.href = newUrl;
            }

        }
        function updateQueryParam(paramName, selectedValue) {
            if (selectedValue !== null) {
                // Get the current URL
                var currentUrl = new URL(window.location.href);

                // Set the specified parameter to the selected value
                currentUrl.searchParams.set(paramName, selectedValue);

                // Get the updated URL and navigate to it
                var newUrl = currentUrl.toString();
                window.location.href = newUrl;
            }
        }
        // document.getElementById('class_code_id').addEventListener('change', function () {
        //     var selectedValue = this.value;
        //     if (selectedValue) {
        //         // Modify the URL with the selected value
        //         var currentUrl = window.location.href;
        //         console.log(currentUrl)
        //         var newUrl = currentUrl + '?class_code_id=' + selectedValue;
        //         window.location.href = newUrl;
        //     }
        // });
        {{--function searchBatch() {--}}
        {{--    $.ajaxSetup({--}}
        {{--        headers: { 'X-CSRF-Token' : $('meta[name=_token]').attr('content') }--}}
        {{--    });--}}
        {{--    jQuery.ajax({--}}
        {{--        url:'{{route('batch-definition-list')}}',--}}
        {{--        type: 'GET',--}}
        {{--        data: {--}}
        {{--            name: groupName,--}}
        {{--            colour: "red"--}}
        {{--        },--}}
        {{--        success: function( data ){--}}

        {{--            console.log(data);--}}
        {{--        },--}}
        {{--        error: function (xhr, b, c) {--}}
        {{--            console.log("xhr=" + xhr + " b=" + b + " c=" + c);--}}
        {{--        }--}}
        {{--    });--}}
        {{--}--}}
    </script>
    <style>
        .select2-selection__rendered {
            font-size: 12px;
        }
        td {
            font-weight: 400;
        }
    </style>

@endsection
