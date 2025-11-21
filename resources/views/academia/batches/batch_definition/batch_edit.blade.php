@extends('layout.main')
@section('title', 'Edit Batch Window')

@section('main')

    <style xmlns="http://www.w3.org/1999/html" xmlns="http://www.w3.org/1999/html">
        .loader-container2 {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 9999;
        }

        td {
            font-weight: 600;
            font-size: 14px;
        }

        .alert-primary {
            background-color: green;
            color: white;
            position: absolute !important;
            z-index: 1;
            right: 15px !important;
            top: 62px !important;
            border: 2px solid white !important;
            padding: 24px;
        }

        .loader2 {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            border: 4px solid #f3f3f3;
            border-top: 4px solid #3498db;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 2s linear infinite;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .modal-content {
            width: 154%;
        }

        /* Hide all elements except the printable table when printing */
        /* styles for printing */
        @media print {

            /* hide the print button when printing */
            /* #print-button {
                                                                                                                                            display: none;
                                                                                                                                        }

                                                                                                                                        #test {
                                                                                                                                            display: none;
                                                                                                                                        } */

            .printfuc_test {
                display: none;
            }

            #printable-table {
                display: block;
            }

            /* adjust any other styling for print layout */
            #text175 {
                display: none;
            }

            #text17456 {
                display: none;
            }
        }
    </style>

    <div id="loader" class="loader-container2">
        <div class="loader2"></div>
    </div>
    @if (session()->has('success'))
        <div class="alert alert-primary">
            {{ session()->get('success') }}
        </div>
    @endif

    <div class="container-fluid" style="background: white;margin-top: -10px;" id="text17456">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor" style="color: darkgreen;"><b> @yield('title')</b></h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('batch-definition-list') }}">Batches <Definition>
                                </Definition></a></li>
                        <li class="breadcrumb-item active"> @yield('title')</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <br>

    <div class="row" id="test">
        <div class="col-md-12">

            <div class="card">
                <div class="card-body">
                    <h6 style="text-justify: auto;font-weight: 600;color: #800000" class="printfuc_test">
                        This page is used to edit batch definition.
                    </h6>
                    <div class="row">
                        <div class="col-md-12 printfuc_test">
                            <form action="{{ route('update-class-code') }}" method="POST">
                                @csrf
                                <div class="row">

                                    {{-- <div class="col-md-4"> --}}
                                    {{-- <div class="form-group"> --}}
                                    {{-- <label for="" class="form-control-label">Degree Name</label> --}}
                                    {{-- <input type="text" class="form-control" name="degree_name" placeholder="Degree Name"> --}}
                                    {{-- </div> --}}
                                    {{-- </div> --}}
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="" class="form-control-label">Project</label>
                                            <select name="project_id" class="form-control select2" id="project_id">
                                                <option value="" selected disabled>Select Project</option>
                                                @foreach ($projects as $item)
                                                    <option value="{{ $item->project_id }}"
                                                        @if ($item->project_id == $data->project_id) selected @endif>
                                                        {{ $item->project }}</option>
                                                @endforeach
                                            </select>
                                            @if ($errors->has('project_id'))
                                                <span class="text-danger">{{ $errors->first('project_id') }}</span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="" class="form-control-label">Faculty</label>
                                            <select name="faculty_id" class="form-control select2" id="faculty_id"
                                                onchange="dept_prg(this.value)">
                                                <option value="" selected disabled>Select Facluty</option>
                                                @foreach ($faculties as $item)
                                                    <option value="{{ $item->faculty_id }}"
                                                        @if ($item->faculty_id == $f_id) selected @endif>
                                                        {{ $item->faculty }}</option>
                                                @endforeach
                                            </select>
                                            @if ($errors->has('faculty_id'))
                                                <span class="text-danger">{{ $errors->first('faculty_id') }}</span>
                                            @endif
                                        </div>
                                    </div>

                                    @php
                                        $department = DB::select('select * from departments order by 1');
                                    @endphp

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="" class="form-control-label">Department</label>
                                            <select name="dept_id" class="form-control select2" id="dept_id">
                                                <option value="" selected>Select Department</option>
                                                @foreach ($department as $item)
                                                    <option
                                                        {{ isset($d_id) && $d_id === $item->department_id ? 'selected' : '' }}
                                                        value="{{ $item->department_id }}">
                                                        {{ $item->department_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @if ($errors->has('dept_id'))
                                                <span class="text-danger">{{ $errors->first('dept_id') }}</span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="" class="form-control-label">Programs</label>
                                            <select name="program_id" class="form-control select2" id="program_id"
                                                onchange="getSem(this.value)">
                                                <option selected value="">Select Program</option>
                                                @foreach ($programs as $item)
                                                    <option
                                                        {{ isset($data->program_id) && $data->program_id === $item->program_id ? 'selected' : '' }}
                                                        value="{{ $item->program_id }}">
                                                        {{ $item->program_name . '--' . $item->program_short_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @if ($errors->has('program_id'))
                                                <span class="text-danger">{{ $errors->first('program_id') }}</span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="col-md-1">
                                        <div class="form-group">
                                            <label for="" class="form-control-label">Semesters</label>
                                            <select name="semester_id" class="form-control select2" id="semester_id">
                                                <option selected disabled value="">Select Semester</option>
                                                @foreach ($semester as $item)
                                                    <option value="{{ $item->semester_id }}"
                                                        {{ $data->semester_id == $item->semester_id ? 'selected' : '' }}>
                                                        {{ $item->semester_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @if ($errors->has('semester_id'))
                                                <span class="text-danger">{{ $errors->first('semester_id') }}</span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="col-md-1">
                                        <div class="form-group">
                                            <label for="" class="form-control-label">Year</label>
                                            <input type="text" class="form-control" name="YEARS" placeholder="Year"
                                                value="{{ $data->year }}">
                                            @if ($errors->has('YEARS'))
                                                <span class="text-danger">{{ $errors->first('YEARS') }}</span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="" class="form-control-label">Class Code</label>
                                            <input type="text" class="form-control" name="class_code"
                                                placeholder="Class Code" value="{{ $data->class_code }}">
                                            @if ($errors->has('CLASS_CODE'))
                                                <span class="text-danger">{{ $errors->first('CLASS_CODE') }}</span>
                                            @endif
                                            @if ($errors->has('match'))
                                                <span class="text-danger">{{ $errors->first('match') }}</span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="" class="form-control-label">Batch Enrollment
                                                Date</label>
                                            <input type="date" class="form-control" name="BATCH_ENROLLMENT_DATE"
                                                placeholder="BATCH ENROLLMENT DATE"
                                                value="{{ date('Y-m-d', strtotime($data->batch_enrollment_date)) }}">
                                            @if ($errors->has('BATCH_ENROLLMENT_DATE'))
                                                <span
                                                    class="text-danger">{{ $errors->first('BATCH_ENROLLMENT_DATE') }}</span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="" class="form-control-label">Budgeted Seats</label>
                                            <input type="text" class="form-control" name="BUDGETED_SEATS"
                                                placeholder="budgeted seats" value="{{ $data->budgeted_seats }}">
                                            @if ($errors->has('BUDGETED_SEATS'))
                                                <span class="text-danger">{{ $errors->first('BUDGETED_SEATS') }}</span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="col-md-1">
                                        <div class="form-group">
                                            <label for="" class="form-control-label">Credit Hours</label>
                                            <input type="text" class="form-control" name="CREDIT_HRS"
                                                placeholder="credit hours" value="{{ $data->credit_hrs }}">
                                            @if ($errors->has('CREDIT_HRS'))
                                                <span class="text-danger">{{ $errors->first('CREDIT_HRS') }}</span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="" class="form-control-label">Class Status</label>
                                            <select name="CLASS_STATUS" class="form-control select2" id="">
                                                <option selected disabled value="">Select Class Status</option>
                                                <option value="Running" @if ('Running' == $data->class_status) selected @endif>
                                                    Running</option>
                                                <option value="Completed"
                                                    @if ('Completed' == $data->class_status) selected @endif>Completed
                                                </option>
                                            </select>
                                            @if ($errors->has('CLASS_STATUS'))
                                                <span class="text-danger">{{ $errors->first('CLASS_STATUS') }}</span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="col-md-1">
                                        <div class="form-group">
                                            <label for="" class="form-control-label">Sessions</label>
                                            <select name="SESSIONS" class="form-control select2" id="">
                                                <option selected disabled value="">Select Sessions</option>
                                                <option value="Fall" @if ('Fall' == $data->sessions) selected @endif>
                                                    Fall
                                                </option>
                                                <option value="Spring" @if ('Spring' == $data->sessions) selected @endif>
                                                    Spring</option>
                                            </select>
                                            @if ($errors->has('SESSIONS'))
                                                <span class="text-danger">{{ $errors->first('SESSIONS') }}</span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="col-md-1">
                                        <div class="form-group">
                                            <label for="" class="form-control-label">Class Code Id</label>
                                            <input readonly class="form-control" name="class_code_id"
                                                placeholder="Class Code" value="{{ $data->class_code_id }}">
                                            @if ($errors->has('CLASS_CODE'))
                                                <span class="text-danger">{{ $errors->first('CLASS_CODE') }}</span>
                                            @endif
                                            @if ($errors->has('match'))
                                                <span class="text-danger">{{ $errors->first('match') }}</span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="col-md-12 text-right row">
                                        <a href="{{ route('batch-definition-list') }}" class="btn btn-dark mr-2 ml-auto">
                                            Exit
                                        </a>
                                        <button type="submit" class="btn btn-success mr-2">
                                            Apply changes
                                        </button>
                                    </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row-md-12" style="background-color: white;">
        <div class="card">
            <div class="card-body">
                {{-- <h4 class="card-title">Approved List</h4> --}}

                <ul class="nav nav-tabs customtab2" role="tablist" id="text175">
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="tab" href="#unregi_std_list" role="tab"
                            aria-selected="true"><span class="hidden-sm-up"></span> <span class="hidden-xs-down">
                                Batch Wise Approved Curriculum
                            </span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link " data-toggle="tab" href="#unregi_summary" role="tab"
                            aria-selected="false"><span class="hidden-sm-up"></span> <span class="hidden-xs-down">
                                Batch Grade Criteria
                            </span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link " data-toggle="tab" href="#fee_view" role="tab" aria-selected="false">
                            <span class="hidden-sm-up"></span> <span class="hidden-xs-down">
                                Batch Fee Package View
                            </span>
                        </a>
                    </li>
                </ul>

                <div class="tab-content">
                    <div class="tab-pane active " id="unregi_std_list" role="tabpanel">
                        <h3 class="p-t-10">
                            Batch Wise Approved Curriculum
                            <br>
                            ({{ $data->class_code }})
                        </h3>
                        <div class="col-md-2">
                            {{-- <button style="margin-left: 81.5rem;margin-bottom: 0.5rem;" type="button" id="export_button_faculty"
                        class="btn btn-success btn-sm">Export</button> --}}
                        </div>
                        <button style="color: white;" id="print-button" class="btn btn-primary printfuc_test">
                            Print Report
                        </button>
                        <button type="button" id="export_button_124" class="btn btn-success btn-clr printfuc_test">
                            Export Excel
                        </button>
                        <div class="table-responsive m-t-40" id="employee_data">
                            <table id=""
                                class="display nowrap table table-hover table-striped table-bordered color-table"
                                cellspacing="0" width="100%">
                                @foreach ($semester_listing as $projects)
                                    @php
                                        $sem_name = DB::select(
                                            "SELECT semester_id, semester_name FROM semesters WHERE semester_id = '" .
                                                $projects->semester_id .
                                                "'
                        ORDER BY semester_id ASC
                        ",
                                        );
                                    @endphp
                                    <thead>
                                        <tr style="color: #ffffff;background: #2b2b2b;font-weight: 500;">
                                            <td colspan="12">
                                                {{ isset($sem_name[0]->semester_name) ? $sem_name[0]->semester_name : '' }}
                                            </td>
                                        </tr>
                                    </thead>
                                    <thead>
                                        <tr>
                                            {{-- <th>Sem</th> --}}
                                            <th>Course ID</th>
                                            <th>Course Code</th>
                                            <th>Course Title</th>
                                            <th>CrHrs</th>
                                            <th>TMarks</th>
                                            <th>PPrereq</th>

                                        </tr>
                                    </thead>
                                    <tbody>

                                        @php
                                            $total = 0;
                                            $total_marks = 0;
                                        @endphp


                                        @foreach ($batch_wise as $fee_lists)
                                            @if ($projects->semester_id == $fee_lists->semester_id)
                                                {{-- <tr> --}}
                                                {{-- <td>{{$fee_lists->semester}}</td> --}}
                                                {{-- </tr> --}}
                                                <tr>
                                                    <td>{{ $fee_lists->course_id }}</td>
                                                    <td>{{ $fee_lists->course_code }}</td>
                                                    <td>{{ $fee_lists->course_title }}</td>
                                                    <td>{{ $fee_lists->credit_hrs }}</td>
                                                    <td>{{ $fee_lists->total_marks }}</td>
                                                    @php
                                                        $total += $fee_lists->credit_hrs;
                                                        $total_marks += $fee_lists->total_marks;
                                                    @endphp
                                                    <td>
                                                        @php
                                                            $get_course_pre_req = DB::table('COURSE_PREREQUISITE')
                                                                ->where(
                                                                    'COURSE_PREREQUISITE.course_id',
                                                                    $fee_lists->course_id,
                                                                ) // Filter condition
                                                                ->select('COURSE_PREREQUISITE.prerequisite_course_id')
                                                                ->distinct()
                                                                ->get();

                                                        @endphp

                                                        @foreach ($get_course_pre_req as $index => $item)
                                                            @php
                                                                $get_course_code = DB::table('courses')
                                                                    ->where(
                                                                        'courses.course_id',
                                                                        $item->prerequisite_course_id,
                                                                    ) // Filter condition
                                                                    ->select('courses.course_code')
                                                                    ->first();
                                                            @endphp
                                                            {{ $item->prerequisite_course_id }}
                                                            ({{ $get_course_code->course_code }})
                                                            @if ($index < count($get_course_pre_req) - 1)
                                                                ,
                                                            @endif
                                                        @endforeach

                                                    </td>
                                                </tr>
                                            @endif
                                        @endforeach

                                        <tr style="background-color: black;color:white;">
                                            <td>Total</td>
                                            <td></td>
                                            <td></td>
                                            <td>
                                                <stro>{{ $total }}</strong>
                                            </td>
                                            <td>
                                                <sn>{{ $total_marks }}</strong>
                                            </td>
                                            <td></td>
                                        </tr>
                                @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td style="background: #fb9678; color: white; ">
                                            Total Courses:</td>
                                        <td></td>
                                        <td></td>
                                        <td style="background: #fb9678;color: white; ">
                                            {{ count($batch_wise) }}</td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                </tfoot>
                            </table>

                            <div class="table-responsive">
                                <table class="table color-table primary-table">
                                    <thead>
                                        <tr style="color: #ffffff;background: #2b2b2b;font-weight: 500;">
                                            <td colspan="4">
                                                Batch Grade Criteria
                                            </td>
                                        </tr>
                                    </thead>

                                    <thead>
                                        <tr>
                                            <th>Min Grade</th>
                                            <th align="left">Max Grade</th>
                                            <th align="left">Grade</th>
                                            <th align="left">GPA</th>
                                        </tr>
                                    </thead>

                                    <tbody id="content1">
                                        @foreach ($batch_grade_criteria as $key => $row)
                                            <tr>
                                                <td align="left">{{ $row->min_grade }}</td>
                                                <td align="left">{{ $row->max_grade }}</td>
                                                <td align="left">{{ $row->grade }}</td>
                                                <td align="left">{{ $row->gpa }}</td>
                                                <td></td>
                                            </tr>
                                        @endforeach
                                    </tbody>

                                </table>
                            </div>
                        </div>

                        @if ($batch_wise == null)
                            <form action="{{ route('refresh-batch-courses') }}" method="POST">
                                @csrf
                                <h5 style="color:maroon;">You did not add courses to batch.</h5>
                                <h5 style="color:maroon;">Click the Refresh courses button to add Courses
                                </h5>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="card card-body">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="" class="form-control-label">Refresh Courses From
                                                        Batch ID</label>
                                                    <input type="number" class="form-control" name="bactch_course_id"
                                                        placeholder="Batch Code Id" required>
                                                    <input type="hidden" class="form-control" name="row_id"
                                                        value="{{ $row_id }}">
                                                    <input type="hidden" class="form-control" name="project_id"
                                                        value="{{ $data->project_id }}">
                                                    <input type="hidden" class="form-control" name="program_id"
                                                        value="{{ $data->program_id }}">
                                                    <input type="hidden" class="form-control" name="class_code_id"
                                                        value="{{ $data->class_code_id }}">
                                                    <br>
                                                    <br>
                                                    <button type="submit" class="btn btn-primary">Submit</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        @endif
                    </div>

                    <div class="tab-pane " id="unregi_summary" role="tabpanel">
                        <div class="p-t-10">
                            <h3>Batch Grade Criteria</h3>
                            <div class="table-responsive m-t-40">
                                {{-- <div class="col-md-3"> --}}
                                {{-- <button style="    margin-left: 76.5rem;margin-bottom: 0.5rem;" type="button"
                                class="modalbtnstyle btn btn-primary" data-toggle="modal"
                                data-target="#extrahostelfeepkgModal">
                                <i class="fa fa-plus-circle" aria-hidden="true"></i> Add New Grade
                            </button> --}}
                                {{--
                            </div> --}}
                                <div class="table-responsive">
                                    <table class="table color-table primary-table">
                                        <thead>
                                            <tr>
                                                {{-- <th><input type="checkbox" id="selectAllRows"></th> --}}
                                                <th>Min Grade</th>
                                                <th align="center">Max Grade</th>
                                                <th align="center">Grade</th>
                                                <th align="center">GPA</th>
                                                {{-- <th align="center" colspan="2">Action</th> --}}
                                            </tr>
                                        </thead>

                                        <tbody id="content1">
                                            {{-- <form method="POST" action="{{ route('delete-uadate-grade-criteria') }}">
                                            @csrf --}}
                                            {{-- <button style="margin-left: 0.5rem; margin-bottom: 0.5rem;" name="delete"
                                                class="btn btn-danger" type="submit" value="delete"
                                                onclick="return confirm('Are you sure you want to delete?')">Delete</button>
                                            <button style="margin-left: 0.5rem;margin-bottom: 0.5rem;"
                                                class="btn btn-primary" type="submit" name="update"
                                                value="update">Update
                                            </button> --}}
                                            @foreach ($batch_grade_criteria as $key => $row)
                                                <tr>
                                                    {{-- <form action="{{route('update-batch-grade')}}" method="post">
                                                @csrf --}}

                                                    {{-- <input type="hidden" name="rowid[]" value="{{ $row->id }}">
                                                    <input type="hidden" name="class_code" value="{{ $c_code }}">
                                                    <td><input type="checkbox"
                                                            name="selectedOfferNumberss[{{ $key }}]"
                                                            value="{{ $row->id }}"> --}}
                                                    </td>
                                                    <td align="center"><input type="text"
                                                            name="min_grade[{{ $key }}]" class="form-control"
                                                            value="{{ $row->min_grade }}" readonly>
                                                    </td>
                                                    <td align="center"><input type="text"
                                                            name="max_grade[{{ $key }}]" class="form-control"
                                                            value="{{ $row->max_grade }}" readonly>
                                                    </td>
                                                    <td align="center"><input type="text"
                                                            name="grade[{{ $key }}]" class="form-control"
                                                            value="{{ $row->grade }}" readonly></td>
                                                    <td align="center"><input type="text"
                                                            name="gpa[{{ $key }}]" class="form-control"
                                                            value="{{ $row->gpa }}" readonly></td>
                                                    {{-- <td><input name="submit" type="submit" class="btn btn-primary" value="Update"></td> --}}
                                                    <td>
                                                        {{-- <form action="{{route('delete-batch-grade-criteria')}}" method="get">
                                                        @csrf
                                                        <input name="c_c_id" type="hidden" value="{{$c_code}}">
                                                        <input name="submit" type="submit" class="btn btn-primary" value="Delete">
                                                        </form> --}}
                                                    </td>
                                                </tr>
                                            @endforeach
                                            {{-- </form> --}}

                                        </tbody>
                                    </table>
                                    <span style="color:red;font-size: 21px; font-weight: 600;">
                                        Total:
                                        {{ count($batch_grade_criteria) }}
                                    </span>
                                </div>

                                @if ($batch_grade_criteria == null)
                                    <form action="{{ route('refresh-grade-criteria') }}" method="POST">
                                        @csrf
                                        <h5 style="color:maroon;">You did not add grade Criteria to batch.</h5>
                                        <h5 style="color:maroon;">Click the Refresh Grades button to add Grade Criteria
                                        </h5>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="card card-body">
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label for="" class="form-control-label">Refresh
                                                                Grades
                                                                From Batch
                                                                ID</label>
                                                            <input type="text" class="form-control"
                                                                name="bactch_course_id" placeholder="Batch Code Id">
                                                            <input type="hidden" class="form-control" name="row_id"
                                                                value="{{ $row_id }}">
                                                            <input type="hidden" class="form-control" name="project_id"
                                                                value="{{ $data->project_id }}">
                                                            <input type="hidden" class="form-control" name="program_id"
                                                                value="{{ $data->program_id }}">
                                                            <input type="hidden" class="form-control"
                                                                name="class_code_id" value="{{ $data->class_code_id }}">
                                                            <br>
                                                            <br>
                                                            <button type="submit" class="btn btn-primary">Submit</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane " id="fee_view" role="tabpanel">
                        <div class="p-t-10">
                            <h3>Batch Fee Package View</h3>
                            <table id="example23"
                                class="display nowrap table table-hover table-striped table-bordered color-table"
                                cellspacing="0" width="100%">
                                @php
                                    $grand_total = 0;
                                @endphp
                                @foreach ($fee_semester as $projects)
                                    @php
                                        $sem_name = DB::select(
                                            "select semester_id,semester_name from semesters where semester_id
                        ='" .
                                                $projects->semester_id .
                                                "'",
                                        );
                                    @endphp

                                    <thead>
                                        <tr style="color: #ffffff;background: #2b2b2b;font-weight: 500;">
                                            <td colspan="12">
                                                {{ isset($sem_name[0]->semester_name) ? $sem_name[0]->semester_name : '' }}
                                            </td>
                                        </tr>
                                    </thead>
                                    <thead>
                                        <tr>
                                            {{-- <th>Semester</th> --}}
                                            <th>Class Code</th>
                                            <th>Inst. No</th>
                                            <th>Month</th>
                                            <th>Account Name</th>
                                            <th>Amount</th>
                                            <th>Per Course Fee</th>
                                            <th>Per Crhr Fee</th>

                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $total = 0;
                                        @endphp
                                        @foreach ($fee_list as $fee_lists)
                                            @if ($projects->semester_id == $fee_lists->semester_id)
                                                <tr>
                                                    {{-- <td>{{$fee_lists->semester}}</td> --}}
                                                    <td>{{ $fee_lists->class_code }}</td>
                                                    <td>{{ $fee_lists->installment_no }}</td>
                                                    <td>{{ date('d-M-Y', strtotime($fee_lists->month)) }}</td>
                                                    <td>{{ $fee_lists->account_name }}</td>
                                                    <td>{{ $fee_lists->amount }}</td>
                                                    @php
                                                        $total += $fee_lists->amount;
                                                    @endphp
                                                    <td>{{ $fee_lists->per_course_fee }}</td>
                                                    <td>{{ $fee_lists->per_crhr_fee }}</td>
                                                </tr>
                                            @endif
                                        @endforeach
                                        <tr>
                                            <td>Total</td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td><strong>{{ $total }}</strong></td>
                                            @php
                                                $grand_total += $total;
                                            @endphp
                                            <td></td>
                                            <td></td>
                                        </tr>
                                @endforeach
                                <tr>
                                    <td>Grand Total</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td><strong>{{ $grand_total }}</strong></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ************Qualification Model************************************************************ --}}
    <div class="modal fade" id="extrahostelfeepkgModal" tabindex="-1" role="dialog"
        aria-labelledby="extrahostelfeepkgModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="extrahostelfeepkgModalLabel"> Add New Grade</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{ url('add/batch/grade') }}" method='Post'>
                        @csrf
                        <div class="row">
                            <input type="hidden" name="class_code" value="{{ $c_code }}">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Min Grade</label>
                                    <input type="text" class="form-control" name="min_grade" value="0">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label> Max Grade</label>
                                    <input type="text" class="form-control" name="max_grade" value="0">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Grade</label>
                                    <input type="text" class="form-control" name="grade" value="F">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>GPA</label>
                                    <input type="text" class="form-control" name="gpa" value="0">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <input style="margin-top: 1.7rem;color: white;" type="submit"
                                    class="form-control btn btn-primary" name="" value="submit">
                            </div>
                        </div>
                    </form>
                </div>

                {{-- <div class="modal-footer">
                <button type="button" class="addrowbtn delete-row">Delete Checked Row</button>
                <button type="button" class="addrowbtn add-row">Add Row</button>
                <div style="margin-left: 890px;">
                    <button type="button" class="closebtn" data-dismiss="modal">Close</button>
                    <button type="button" class="applychangesbtn">Apply changes</button>
                    </div>
                    </div> --}}
            </div>
        </div>
    </div>
    {{-- ***************************************************************************** --}}
@endsection


@section('script')


    <script type="text/javascript" src="https://unpkg.com/xlsx@0.15.1/dist/xlsx.full.min.js"></script>
    <script src="{{ asset('/public/assets/node_modules/popper/popper.min.js') }}"></script>
    <script src="{{ asset('/public/assets/node_modules/bootstrap/dist/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/popper/popper.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/bootstrap/dist/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/clockpicker/dist/jquery-clockpicker.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/icheck/icheck.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/icheck/icheck.init.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/moment/moment.js') }}"></script>
    <script
        src="{{ asset('public/assets/node_modules/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js') }}">
    </script>
    <!-- Clock Plugin JavaScript -->
    <script src="{{ asset('public/assets/node_modules/clockpicker/dist/jquery-clockpicker.min.js') }}"></script>
    <!-- Date Picker Plugin JavaScript -->
    <script src="{{ asset('public/assets/node_modules/bootstrap-datepicker/bootstrap-datepicker.min.js') }}"></script>
    <!-- Date range Plugin JavaScript -->
    <script src="{{ asset('public/assets/node_modules/timepicker/bootstrap-timepicker.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/bootstrap-daterangepicker/daterangepicker.js') }}"></script>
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
    <!-- end - This is for export functionality only -->


    <script>
        $(document).ready(function() {
            // $(document).on("click", "#export_button_124", function () {
            //     $("#employee_data").tableExport({
            //         type: "excel",
            //         exportHiddenCells: false, // Ignore hidden elements
            //         headings: true, // Ensure headers are correct
            //         fileName: "Employee_Report"
            //     });
            // });

            const export_button = document.getElementById('export_button_124');

            export_button.addEventListener('click', () => {
                html_table_to_excel('xlsx');
            });


            function html_table_to_excel(type) {
                var data = document.getElementById('employee_data');

                var file = XLSX.utils.table_to_book(data, {
                    sheet: "sheet1"
                });

                XLSX.write(file, {
                    bookType: type,
                    bookSST: true,
                    type: 'base64'
                });

                XLSX.writeFile(file, 'Batch-Wise-Approved-Curriculum.' + type);
            }
        });
    </script>
    <script>
        if ($('.alert').length) {
            $('.alert').addClass('alert-show');

            setTimeout(function() {
                $('.alert').fadeOut().hide();
            }, 5000);
        }

        const csrfToken = document.head.querySelector("[name~=csrf-token][content]").content;

        let project_id = document.getElementById('project_id');
        let dept = document.getElementById('dept_id');
        let program = document.getElementById('program_id');
        let semester = document.getElementById('semester_id');

        function getDept(val) {

            let departments;
            fetch('{{ route('getDptList') }}', {
                    method: 'post',
                    body: JSON.stringify({
                        faculty_id: val
                    }),
                    headers: {
                        'Content-Type': 'application/json',
                        "X-CSRF-Token": csrfToken
                    }
                })
                .then(response => response.json())
                .then(data => {
                    departments = data
                    dept.innerHTML = ''
                    if (data.length === 0) {
                        let option = document.createElement('option');
                        option.value = '';
                        option.textContent = 'Select Department';
                        dept.appendChild(option);
                        let option = document.createElement('option');
                        option.value = '';
                        option.textContent = 'No Record Available';
                        dept.appendChild(option)
                    }

                }).then(() => {
                    let option = document.createElement('option');
                    option.value = '';
                    option.textContent = 'Select Department';
                    dept.appendChild(option);
                    departments.forEach((item) => {

                        let option = document.createElement('option');
                        option.value = item.department_id;
                        option.textContent = item.department_short_name;
                        dept.appendChild(option)
                    })
                })
                .catch(err => console.error(err));
        }

        function dept_prg(val) {
            getPrg(val);
            getDept(val);
        }

        function getPrg(val) {
            let programs;
            fetch('{{ route('getPrgList') }}', {
                    method: 'post',
                    body: JSON.stringify({
                        faculty_id: val,
                        project_id: Number(project_id.value)
                    }),
                    headers: {
                        'Content-Type': 'application/json',
                        "X-CSRF-Token": csrfToken
                    }
                })
                .then(response => response.json())
                .then(data => {
                    programs = data
                    program.innerHTML = ''
                    console.log(data)
                    if (data.length === 0) {
                        let option = document.createElement('option');
                        option.value = '';
                        option.textContent = 'No Record Available';
                        program.appendChild(option)
                    }
                }).then(() => {

                    let option = document.createElement('option');
                    option.value = '';
                    option.textContent = 'Select Program';
                    program.appendChild(option);
                    programs.forEach((item) => {

                        let option = document.createElement('option');
                        option.value = item.program_id;
                        option.textContent = item.program_name;
                        program.appendChild(option)
                    })
                })
                .catch(err => console.error(err));
        }

        function getSem(val) {

            let semesters;
            fetch('{{ route('getSemList') }}', {
                    method: 'post',
                    body: JSON.stringify({
                        program_id: val
                    }),
                    headers: {
                        'Content-Type': 'application/json',
                        "X-CSRF-Token": csrfToken
                    }
                })
                .then(response => response.json())
                .then(data => {
                    semester.innerHTML = ''

                    semesters = data

                    if (data.length === 0) {
                        let option = document.createElement('option');
                        option.value = '';
                        option.textContent = 'No Record Available';
                        semester.appendChild(option)
                    }

                }).then(() => {

                    semesters.forEach((item) => {

                        let option = document.createElement('option');
                        if (item.semester_id == <?= $data->semester_id ?>) {
                            option.selected = 'selected';
                        }
                        option.value = item.semester_id;
                        option.textContent = item.semester_name;
                        semester.appendChild(option)
                    })
                })
                .catch(err => console.error(err));
        }

        document.addEventListener("DOMContentLoaded", function() {
            const selectAllCheckbox = document.getElementById("selectAllRows");
            const rowCheckboxes = document.querySelectorAll("input[name^='selectedOfferNumberss']");

            selectAllCheckbox.addEventListener("change", function() {
                const isChecked = selectAllCheckbox.checked;

                rowCheckboxes.forEach(function(checkbox) {
                    checkbox.checked = isChecked;
                });
            });
        });

        getSem(document.getElementById('program_id').value);

        //
        // let ref_batch_input = document.getElementById('ref_batch_input');
        // ref_batch_input.disabled = 'disabled';
        let refresh_check_input = document.querySelectorAll(".refresh_check_input");

        let refresh_check = document.querySelectorAll("input[type='checkbox']");

        function disEnableCheck() {
            let mainParent = this.parentNode.parentNode;
            let childNode = mainParent.childNodes[3];
            let value = this.checked ? 1 : 0;
            value === 1 ? childNode.disabled = '' : childNode.disabled = 'disabled';
        }

        refresh_check.forEach((item, index) => {
            refresh_check_input[index].disabled = 'disabled';
            refresh_check[index].addEventListener("click", disEnableCheck);
        })

        document.getElementById('print-button').addEventListener('click', function() {
            window.print();
        });
    </script>


@endsection
