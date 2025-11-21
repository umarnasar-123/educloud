<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>HR Appraisal for staff ( Teaching )</title>
    <style>
        /* Add your styles here */
        body {
            font-family: Arial, sans-serif;
        }

        .logo {
            position: absolute;
            margin-left: 10px;
        }

        .title {
            display: flex;
            flex-direction: row;
            align-items: center;
            justify-content: center;
        }

        .title div {
            text-align: center;
            display: flex;
            flex-direction: column;
            margin-top: 15px;
        }

        .title strong {
            font-weight: 700;
        }

        .title1 {
            display: flex;
            justify-content: space-between;
            margin-top: 10px;
            font-size: 12px;
        }

        .title2 {
            justify-content: center;
            align-items: center;
            text-align: center;
            margin-top: 20px;
        }

        .subtitle {
            font-weight: 300;
            font-size: 12px;
        }

        .sub-subtitle {
            font-weight: 300;
            font-size: 13px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            align-items: center;
            justify-content: center;
            margin-left: 5px;
            margin-top: 10px;
            font-size: 12px;
        }

        .info-grid div {
            text-align: left;
            margin-top: 15px;
            font-size: 12px;
        }

        .info-grid div:last-child {
            margin-top: 25px;
            font-size: 12px;
        }

        .table-container {
            overflow: hidden;
            text-align: left;
            width: 100%;
            font-size: 10px;
            margin-top: 15px;
            margin-left: 2px;
            margin-right: 2px;
            /* margin-bottom: 100px; */
        }

        .table-container th {
            border: 1px solid black;
            padding: 5px;
            font-size: 10px;
        }

        .table-container td {
            border: 1px solid black;
            padding: 5px;
            font-size: 10px;
        }

        .table-container tfoot th {
            border: 2px solid black;
            font-size: 10px;
        }

        .signature-container {
            display: flex;
            flex-direction: row;
            margin-top: 100px;
            margin-left: 20px;
            margin-right: 20px;
        }

        .signature {
            text-align: center;
            width: 30%;
        }

        .signature-name {
            margin-top: 5px;
        }

        .remarks {
            margin-top: 20px;
            font-size: 10px;
        }

        .remarks-p {
            border: 1px solid #000;
            padding: 10px;
            font-size: 10px;
            margin-top: 5px;
        }

        .title-signature {
            display: table;
            width: 100%;
        }

        .title-item {

            display: table-cell;
            /* border: 1px solid #000; */
            padding: 10px;
        }

        .footer {

            position: absolute;
            /* Fix the footer position */
            bottom: 0;
            /* Position at the bottom */
            left: 0;
            /* Align with left edge */
            margin: 20px;

        }

        /* .border {
            border: 1px solid #000;
        } */
    </style>
</head>


<body>
    <div class="logo">
        @php
            $userutl = 'https://ums.hamdard.edu.pk/public/assets/images/favicon.png';
            $headers = @get_headers($userutl);
            if (!$headers || strpos($headers[0], '404') !== false) {
                $userutl = 'http://localhost/public/assets/images/favicon.png';
            }

            $semesters = [
                '1. Spring Semester' => $spring_sem,
                '2. Summer Semester' => $summer_sem,
                '3. Fall Semester' => $fall_sem,
            ];

        @endphp

        <img src="{{ $userutl }}" height="100px" width="100px" />
    </div>

    <div class="title">
        <div class="title-bar">
            <strong>HAMDARD UNIVERSITY</strong>
            <br>
            <span class="subtitle"> Performance Appraisal Report(PAR) : Staff (Teaching)</span>
            <br>
            <span class="subtitle">Reporting Year ({{ $emp->appraisal_year }})</span>
            <br>
            <span class="subtitle">Appraisal Type ({{ ucfirst($emp->appraisal_type) }})</span>
            <br>
            <span class="subtitle">__________________</span>
        </div>

        <div class="border">

        </div>
    </div>
    <div class="title">
        <h3 style="text-align: center">
            Part I:Personal Data, Employee Self-Assessment <br>
            (Job Description and Targets of Reporting Period)
        </h3>
    </div>

    <div style="text-align: left; font-size: 13px;">
        <div class="row">
            <div style="margin-top: 30px">
                <strong> Employee ID: </strong><span>{{ strtoupper($emp->emp_id) }}</span>

                <strong> Name: </strong><span>{{ strtoupper($emp->emp_name) }}</span>

            </div>

            <div style="margin-top: 10px">
                <strong> Post (s) held during the reporting period:
                </strong><span>{{ strtoupper($emp->position) }}</span>
            </div>
            <div style="margin-top: 10px">
                <strong> Date of Employment:
                </strong><span>{{ \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $emp->appointment_date)->format('j-M-Y') }}</span>
            </div>
            <div style="margin-top: 10px">
                <strong> Nature of Appointment: </strong><span>{{ strtoupper($emp->nature_of_employment) }}</span>
            </div>
            <div style="margin-top: 10px">
                <strong> Department/Section: </strong><span>{{ strtoupper($emp->department) }}</span>
            </div>
            <div style="margin-top: 10px">
                <strong> Grade : </strong><span>{{ strtoupper($emp->pay_grade) }}</span>

                <strong> Payscale : </strong><span>{{ strtoupper($emp->payscale) }}</span>
            </div>

            <div style="margin-top: 10px">
                <strong> Submission date :
                </strong><span>{{ \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $emp->sub_date)->format('j-M-Y') }}</span>
            </div>
        </div>
    </div>

    <div class="title">
        <h4 style="text-align: left;margin-top:40px">
            1. Training received during the reporting period
        </h4>
    </div>
    <table class="table-container">
        <thead>
            <tr>
                <th>Course/Training Details</th>
                <th>Name of the Institute & its location</th>
                <th>From Date</th>
                <th>Till Date</th>
            </tr>
        </thead>
        <tbody>
            @if (count($training) > 0)
                @foreach ($training as $item)
                    <tr>
                        <td>{{ $item->course_details }}</td>
                        <td>{{ $item->institute_name }}</td>
                        <!-- <td>{{ $item->from_date }}</td>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <td>{{ $item->to_date }}</td> -->
                        @if ($item->from_date)
                            <td>{{ \Carbon\Carbon::parse($item->from_date)->format('j-M-Y') }}</td>
                        @else
                            <td>N/A</td>
                        @endif

                        @if ($item->to_date)
                            <td>{{ \Carbon\Carbon::parse($item->to_date)->format('j-M-Y') }}</td>
                        @else
                            <td>N/A</td>
                        @endif
                    </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="5">No data found</td>

                </tr>
            @endif

        </tbody>
    </table>
    <div class="">
        <h6 style="text-align: left; margin-top: 40px">
            Resume:

            @if ($questions_details->faculty_resume)
                <span style="color: #28a745; font-weight: bold;"> Uploaded</span>
            @else
                <span style="color: red;">Not Uploaded</span>
            @endif
        </h6>
        <!-- <input class="form-control" type="text" name="faculty_resume" value="{{ $questions_details->faculty_resume }}" -->
        >
    </div>
    <div class="title">
        <h4 style="text-align: left;">
            2. Target(Completion actual performance against targets during the report period)
        </h4>
    </div>
    <table class="table-container">
        <thead>
            <tr>
                <th>Targets</th>
                <th>Target Domain</th>
                <th>Target Weightage</th>
                <th>Target Completion Date</th>
                <th>Reason for short all</th>
            </tr>
        </thead>
        <tbody>
            @if (count($target) > 0)
                @foreach ($target as $item)
                    <tr>
                        <td>{{ $item->target_title }}</td>
                        <td>{{ $item->target_domain }}</td>
                        <td>{{ $item->target_weightage }}</td>

                        @if ($item->target_completion)
                            <td>{{ \Carbon\Carbon::parse($item->target_completion)->format('j-M-Y') }}</td>
                        @else
                            <td>N/A</td>
                        @endif
                        <td>{{ $item->target_reason }}</td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="5">No data found</td>

                </tr>
            @endif

        </tbody>
    </table>
    <!-- <div class="table-responsive form-group col-md-12" style="margin-top: 2rem;"> -->
    <table class="table-container" style="width: 100%;">
        <tr>
            <th style="background:#000"></th>
            <th style="text-align: center;background:#000;color: white;" colspan="">
                Fixed Weightage(A)</th>
            <th style="text-align: center;background: #000;color: white;" colspan="">
                Adjustable Weightage(B)</th>
            <th style="text-align: center;background: #000;color: white;" colspan="">
                Total A + B</th>
        </tr>
        <tbody>
            <tr>
                <td>Teaching</td>
                <td>{{ $questions_details->teaching_fixed_weightage ?? '0' }}%</td>
                <td>{{ $questions_details->teaching_adjustable_weightage ?? '0' }}%</td>
                <td>{{ $questions_details->teaching_fixed_weightage + $questions_details->teaching_adjustable_weightage }}%
                </td>
            </tr>
            <tr>
                <td>Research</td>
                <td>{{ $questions_details->research_fixed_weightage ?? '0' }}%</td>
                <td>{{ $questions_details->research_adjustable_weightage ?? '0' }}%</td>
                <td>{{ $questions_details->research_fixed_weightage + $questions_details->research_adjustable_weightage ?? '0' }}%
                </td>
                </td>
            </tr>
            <tr>
                <td>Professional Services</td>
                <td>{{ $questions_details->professional_services_fixed_weightage ?? '0' }}%</td>
                <td>{{ $questions_details->professional_services_adjustable_weightage ?? '0' }}%</td>
                <td>{{ $questions_details->professional_services_fixed_weightage + $questions_details->professional_services_adjustable_weightage ?? '0' }}%
            </tr>
            <tr>
                <td>Total</td>
                <td>40%</td>
                <td>
                    <div class="" name="adjustable_weightage_total" id="adjustable_weightage_total_id">60%</div>
                </td>
                <td>
                    <div class="" name="total_weightage_total" id="total_weightage_total_id">100%</div>
                </td>
            </tr>
        </tbody>
    </table>
    <!-- </div> -->
    <div class="title">
        <h4 style="text-align: left;">
            3. Job Description(Set out in order of importance,key responsibilities assigned/performed)
        </h4>
    </div>
    <table style="width: 50%" class="table-container">
        <thead>
            <tr>
                <th>Job Description</th>

            </tr>
        </thead>
        <tbody>
            @if (count($job) > 0)
                @foreach ($job as $item)
                    <tr>
                        <td>{{ $item->targets_job_description }}</td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="4">No data found</td>

                </tr>
            @endif

        </tbody>
    </table>

    <div class="title">
        <h3 style="text-align: center">
            Part III: Teaching
        </h3>
    </div>
    <div class="row">
        <div class="col-md-3">
            <p>Have you been given teaching assignment during the reporting period?</p>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <input type="radio" class="check" id="flat-radio-1" name="r" value="yes" data-radio="iradio_flat-red" {{ (isset($questions_details->r) && $questions_details->r == 'yes') ? 'checked' : null }}>
                <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                <input type="radio" class="check" id="flat-radio-2" name="r" data-radio="iradio_flat-red" value="no" {{ (isset($questions_details->r) && $questions_details->r == 'no') ? 'checked' : null }}>
                <label for="flat-radio-2">No</label>
            </div>

        </div>
    </div>
    @foreach ($semesters as $title => $data)
        <div class="title">
            <h4 style="text-align: left;">{{ $title }}</h4>
        </div>
        <table class="table-container">
            <thead>
                <tr>
                    <th>course_code</th>
                    <th>course_title</th>
                    <th>cr_hrs</th>
                    <th>course_level</th>
                    <th>no_of_students</th>
                    <th>no_of_sections</th>
                    <th>no_of_lectures</th>
                    <th>no_of_labs</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data as $item)
                    <tr>
                        <td>{{ $item->course_code }}</td>
                        <td>{{ $item->course_title }}</td>
                        <td>{{ $item->cr_hrs }}</td>
                        <td>{{ $item->course_level }}</td>
                        <td>{{ $item->no_of_students }}</td>
                        <td>{{ $item->no_of_sections }}</td>
                        <td>{{ $item->no_of_lectures }}</td>
                        <td>{{ $item->no_of_labs }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8">No data found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    @endforeach
    <div class="title">
        <h4 style="text-align: left;">
            Course Relevance
        </h4>
    </div>
    <div class="row">
        <div class="col-md-6">
            <p>Have the course(s) been within your area of interest & expertise?</p>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <input type="radio" class="check" id="flat-radio-1" name="r1" value="yes" data-radio="iradio_flat-red"
                    {{ (isset($questions_details->r1) && $questions_details->r1 == 'yes') ? 'checked' : null }}>
                <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                <input type="radio" class="check" id="flat-radio-2" name="r1" data-radio="iradio_flat-red" value="no" {{ (isset($questions_details->r1) && $questions_details->r1 == 'no') ? 'checked' : null }}>
                <label for="flat-radio-2">No</label>
            </div>

        </div>
    </div>
    <p>If 'No' please give the reason for choosing the course</p>
    <textarea rows="3" cols="165" name="r1_no_reason">{{ $questions_details->r1_no_reason }}</textarea>
    <div class="row">
        <br>
        <label><b>1.2. &nbsp; Lab Work and Tutorials:</b></label>
        <br>
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-5">Do you conduct lab work?</div>
            <div class="col-md-2"></div>
            <div class="col-md-4">
                <div class="form-group">
                    <input type="radio" class="check" id="flat-radio-1" name="r2" value="yes"
                        data-radio="iradio_flat-red" {{ (isset($questions_details->r2) && $questions_details->r2 == 'yes') ? 'checked' : null }}>
                    <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                    <input type="radio" class="check" id="flat-radio-2" name="r2" value="no"
                        data-radio="iradio_flat-red" {{ (isset($questions_details->r2) && $questions_details->r2 == 'no') ? 'checked' : null }}>
                    <label for="flat-radio-2">No</label>&nbsp;
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-6"><label>If 'No', specify reasons</label>
                <input type="text" class="form-control col-md-4" name="r2_no_reason"
                    value="{{ $questions_details->r2_no_reason }}" style="height: 20px;">
            </div>
        </div>
    </div>
    <div class="row" STYLE="margin-top: 2rem;">
        <div class="col-md-1"></div>
        <div class="col-md-5">Do you conduct tutorials?</div>
        <div class="col-md-2"></div>
        <div class="col-md-4">
            <div class="form-group">
                <input type="radio" class="check" id="flat-radio-1" name="r3" value="yes" data-radio="iradio_flat-red"
                    {{ (isset($questions_details->r3) && $questions_details->r3 == 'yes') ? 'checked' : null }}>
                <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                <input type="radio" class="check" id="flat-radio-2" name="r3" value="no" data-radio="iradio_flat-red" {{ (isset($questions_details->r3) && $questions_details->r3 == 'no') ? 'checked' : null }}>
                <label for="flat-radio-2">No</label>&nbsp;
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-2"></div>
        <div class="col-md-7"><label>a. &nbsp; If 'Yes',how many?</label>
            <input type="text" class="form-control col-md-2" name="r3_yes_reason" style="height: 20px;"
                value="{{ $questions_details->r3_yes_reason }}">
        </div>
    </div>
    <div class="row" style="margin-top: 1rem;">
        <div class="col-md-2"></div>
        <div class="col-md-5">
            <label>b. &nbsp; How the tutorials have been helpful in solving the
                problems of weak students
                &nbsp;&nbsp;&nbsp;&nbsp; and improving the quality of education?
            </label>
        </div>
    </div>
    <div class="row" style="margin-top: 1rem;">
        <div class="col-md-1"></div>
        <div class="form-group">
            <textarea rows="3" cols="200" name="r3_text_area">{{ $questions_details->r3_text_area  }}</textarea>
        </div>
    </div>
    <div class="row">
        {{-- <div class="col-md-1"></div>--}}
        <div class="col-md-6">Do you moderate discussions in class session or during out-of-class learning
            session?</div>
        <div class="col-md-2"></div>
        <div class="col-md-4">
            <div class="form-group">
                <input type="radio" class="check" id="flat-radio-1" name="r65" value="yes" data-radio="iradio_flat-red"
                    {{ (isset($questions_details->r65) && $questions_details->r65 == 'yes') ? 'checked' : null }}>
                <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                <input type="radio" class="check" id="flat-radio-2" name="r65" value="no" data-radio="iradio_flat-red"
                    {{ (isset($questions_details->r65) && $questions_details->r65 == 'no') ? 'checked' : null }}>
                <label for="flat-radio-2">No</label>&nbsp;
            </div>
        </div>
    </div>
    <br />
    <label><b>1.3. &nbsp;Course Project/Final Year Project (FYP):</b></label>
    <div class="row">
        <div class="col-md-1"></div>
        <div class="col-md-5">Do you assign course project and ask for project report relevant to the
            subjects you taught to the students?</div>
        <div class="col-md-2"></div>
        <div class="col-md-4">
            <div class="form-group">
                <input type="radio" class="check" id="flat-radio-1" name="r4" value="yes" data-radio="iradio_flat-red"
                    {{ (isset($questions_details->r4) && $questions_details->r4 == 'yes') ? 'checked' : null }}>
                <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                <input type="radio" class="check" id="flat-radio-2" name="r4" value="no" data-radio="iradio_flat-red" {{ (isset($questions_details->r4) && $questions_details->r4 == 'no') ? 'checked' : null }}>
                <label for="flat-radio-2">No</label>&nbsp;
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-1"></div>
        <div class="col-md-11">
            <label>If 'Yes', how many?</label>
            <input type="text" class="form-control col-md-2" name="r4_yes_reason"
                value="{{ $questions_details->r4_yes_reason }}" style="height: 20px;">
            <label>(Attach a course-wise list of projects assigned)</label>
        </div>
    </div>
    <div class="row" style="margin-top:1rem;">
        <div class="col-md-1"></div>
        <div class="col-md-5">Did you supervise any Final Year Project(FYP)?</div>
        <div class="col-md-2"></div>
        <div class="col-md-4">
            <div class="form-group">
                <input type="radio" class="check" id="flat-radio-1" name="r5" value="yes" data-radio="iradio_flat-red"
                    {{ (isset($questions_details->r5) && $questions_details->r5 == 'yes') ? 'checked' : null }}>
                <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                <input type="radio" class="check" id="flat-radio-2" name="r5" value="no" data-radio="iradio_flat-red" {{ (isset($questions_details->r5) && $questions_details->r5 == 'no') ? 'checked' : null }}>
                <label for="flat-radio-2">No</label>&nbsp;
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-1"></div>
        <div class="col-md-11 d-flex align-items-center mb-2">
            <label>If 'Yes', how many?</label>
            <input class="form-control col-md-2" type="text" name="r5_yes_reason"
                value="{{ $questions_details->r5_yes_reason }}" style="height: 20px;">
            <label>Attach list of projects supervised </label>

        </div>
    </div>
    <br />
    <label><b>1.4. &nbsp;Quality of:tests/examinations/lab work: </b></label>
    <div class="row" style="margin-top:1rem;">
        <div class="col-md-1"></div>
        <div class="col-md-5">Do you design your tests/examinations/lab work according to Course Objectives
            and Course Learning Outcomes(CLOs)?</div>
        <div class="col-md-2"></div>
        <div class="col-md-4">
            <div class="form-group">
                <input type="radio" class="check" id="flat-radio-1" name="r6" value="yes" data-radio="iradio_flat-red"
                    {{ (isset($questions_details->r6) && $questions_details->r6 == 'yes') ? 'checked' : null }}>
                <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                <input type="radio" class="check" id="flat-radio-2" name="r6" value="no" data-radio="iradio_flat-red" {{ (isset($questions_details->r6) && $questions_details->r6 == 'no') ? 'checked' : null }}>
                <label for="flat-radio-2">No</label>&nbsp;
            </div>
        </div>
    </div>
    <br />
    <div class="row">
        <div class="col-md-1"></div>
        <div class="col-md-11">
            <label>If 'Yes', </label>
            <input class="form-control col-md-2" type="text" name="r6_yes_reason"
                value="{{ $questions_details->r6_yes_reason }}" style="height: 20px;">
            <label>please(Attach of a test as evidence)</label>
        </div>
    </div>
    <br />
    <div class="row">
        <div class="col-md-1"></div>
        <div class="col-md-11">
            <label>If 'No', please specify reasons </label>
            <input class="form-control col-md-4" type="text" name="r6_no_reason"
                value="{{ $questions_details->r6_no_reason }}" style="height: 20px;">
        </div>
    </div>
    <br />
    <label><b>1.5. &nbsp;Assessment of Students'learning:</b></label>
    <div class="row">
        <br />
        <div class="col-md-1"></div>
        <div class="col-md-5">Do you grade students tests by the given time and share results with your
            students?</div>
        <div class="col-md-2"></div>
        <div class="col-md-4">
            <div class="form-group">
                <input type="radio" class="check" id="flat-radio-1" name="r7" value="yes" data-radio="iradio_flat-red"
                    {{ (isset($questions_details->r7) && $questions_details->r7 == 'yes') ? 'checked' : null }}>
                <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                <input type="radio" class="check" id="flat-radio-2" name="r7" value="no" data-radio="iradio_flat-red" {{ (isset($questions_details->r7) && $questions_details->r7 == 'no') ? 'checked' : null }}>
                <label for="flat-radio-2">No</label>&nbsp;
            </div>
        </div>
    </div>
    <br />
    <label><b>2. &nbsp; Teaching Effectiveness</b></label>
    <p>(For attribute to be asessed, please refer to Para 18 of 'Instructions for filling-up PAR')</p>
    <div class="row">
        <div class="col-md-1"></div>
        <div class="col-md-3">Is quality of teaching your primary concern?</div>
        <div class="col-md-4"></div>
        <div class="col-md-4">
            <div class="form-group">
                <input type="radio" class="check" id="flat-radio-1" name="r8" value="yes" data-radio="iradio_flat-red"
                    {{ (isset($questions_details->r8) && $questions_details->r8 == 'yes') ? 'checked' : null }}>
                <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                <input type="radio" class="check" id="flat-radio-2" name="r8" value="no" data-radio="iradio_flat-red" {{ (isset($questions_details->r8) && $questions_details->r8 == 'no') ? 'checked' : null }}>
                <label for="flat-radio-2">No</label>&nbsp;
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-1"></div>
        <div class="col-md-11">
            <label>If 'Yes', what method did you adopt to improve it further?</label>
            <input class="form-control col-md-4" type="text" name="r8_yes_reason"
                value="{{ $questions_details->r8_yes_reason }}" style="height: 20px;">
        </div>
    </div>
    <label><b>3. &nbsp; Course Management:</b></label>
    <div class="row">
        <div class="col-md-1"></div>
        <div class="col-md-4">
            <label><b>Course Sheets/Reports</b></label>
        </div>
    </div>
    <div class="row">
        <div class="col-md-2"></div>
        <div class="col-md-4"><label><b>a. &nbsp; Course Information Sheet(CIS)/Lecture Plan</b></label></div>
    </div>
    <div class="row">
        <div class="col-md-2"></div>
        <div class="col-md-4">
            <label>Do you distribute Course Information sheet(CIS)/Lecture Plan
                (in the first session) to your students?</label>
        </div>
        <div class="col-md-2"></div>
        <div class="col-md-4">
            <div class="form-group">
                <input type="radio" class="check" id="flat-radio-1" name="r9" value="yes" data-radio="iradio_flat-red"
                    {{ (isset($questions_details->r9) && $questions_details->r9 == 'yes') ? 'checked' : null }}>
                <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                <input type="radio" class="check" id="flat-radio-2" name="r9" value="no" data-radio="iradio_flat-red" {{ (isset($questions_details->r9) && $questions_details->r9 == 'no') ? 'checked' : null }}>
                <label for="flat-radio-2">No</label>&nbsp;
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-2"></div>
        <div class="col-md-8">
            <p>If 'Yes',(Attach copy of CIS/Lecture Plan of taught courses as evidence)</p>
            <h6 style="text-align: left; margin-top: 10px border 1px solid #000;">
                CIS/Lecture Plan:

                @if ($questions_details->r9_file)
                    <span style="color: #28a745; font-weight: bold;"> Uploaded</span>
                @else
                    <span style="color: red;">Not Uploaded</span>
                @endif
            </h6>
        </div>
    </div>
    <div class="row">
        <div class="col-md-2"></div>
        <div class="col-md-4"><label><b>b. &nbsp; Course Progress Monitoring Sheet (CPMS)</b></label></div>
    </div>
    <div class="row">
        <div class="col-md-2"></div>
        <div class="col-md-4"><label>Do you maintain Course Progress Monitoring sheet (CPMS) as per your given
                format?</label></div>
        <div class="col-md-2"></div>
        <div class="col-md-3">
            <div class="form-group">
                <input type="radio" class="check" id="flat-radio-1" name="r10" value="yes" data-radio="iradio_flat-red"
                    {{ (isset($questions_details->r10) && $questions_details->r10 == 'yes') ? 'checked' : null }}>
                <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                <input type="radio" class="check" id="flat-radio-2" name="r10" value="no" data-radio="iradio_flat-red"
                    {{ (isset($questions_details->r10) && $questions_details->r10 == 'no') ? 'checked' : null }}>
                <label for="flat-radio-2">No</label>&nbsp;
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-2"></div>
        <div class="col-md-8">
            <label>If 'Yes', (Attach copy of CPMS of taught courses as evidence)</label>
            <!-- <input type="file" class="form-control col-md-4" id="cis" name="r10_file" accept=".pdf,.doc,.docx"> -->
            <h6 style="text-align: left; margin-top: 10px border 1px solid #000;">
                Taught Courses:

                @if ($questions_details->r10_file)
                    <span style="color: #28a745; font-weight: bold;"> Uploaded</span>
                @else
                    <span style="color: red;">Not Uploaded</span>
                @endif
            </h6>
        </div>
    </div>
    </section>
    {{-- Step 7--}}

    <section>
        <!-- <h3 style="text-align: center;margin-top:2rem;font-style: italic;"><b>Part III: Teaching</b></h3>
        <center style="margin-top: 1rem;">(To be filled-in by the faculty)</center> -->
        <div class="row" style="margin-top:1rem;">
            <div class="col-md-2"></div>
            <div class="col-md-4"><label><b>
                        c. &nbsp; End of Course Review Report
                    </b></label></div>
        </div>
        <div class="row" style="margin-top:1rem;">
            <div class="col-md-2"></div>
            <div class="col-md-4">Do you submit End of Course Review Report for taught courses?</div>
            <div class="col-md-2"></div>
            <div class="col-md-4">
                <div class="form-group">
                    <input type="radio" class="check" id="flat-radio-1" name="r11" value="yes"
                        data-radio="iradio_flat-red" {{ (isset($questions_details->r11) && $questions_details->r11 == 'yes') ? 'checked' : null }}>
                    <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                    <input type="radio" class="check" id="flat-radio-2" name="r11" value="no"
                        data-radio="iradio_flat-red" {{ (isset($questions_details->r11) && $questions_details->r11 == 'no') ? 'checked' : null }}>
                    <label for="flat-radio-2">No</label>&nbsp;
                </div>
            </div>
        </div>
        <div class="row" style="margin-top:1rem;">
            <div class="col-md-2"></div>
            <div class="col-md-8">
                <label>
                    If 'Yes', (Attach copy of End of Course Review Report(s) as evidence)
                </label>
                <!-- <input type="file" class="form-control col-md-4" id="cis" name="r11_file" accept=".pdf,.doc,.docx"> -->
                <h6 style="text-align: left; margin-top: 10px border 1px solid #000;">
                    End of Course Review Report(s):
                    @if ($questions_details->r11_file)
                        <span style="color: #28a745; font-weight: bold;"> Uploaded</span>
                    @else
                        <span style="color: red;">Not Uploaded</span>
                    @endif
                </h6>
            </div>
        </div>
        <label style="margin-top:1rem;"><b>3.2. &nbsp; Use of Teaching Aids</b></label>
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-4"><label>
                    Have you been using teaching aids in the taught course(s)?
                </label></div>
            <div class="col-md-3"></div>
            <div class="col-md-4">
                <div class="form-group">
                    <input type="radio" class="check" id="flat-radio-1" name="r12" value="yes"
                        data-radio="iradio_flat-red" {{ (isset($questions_details->r12) && $questions_details->r12 == 'yes') ? 'checked' : null }}>
                    <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                    <input type="radio" class="check" id="flat-radio-2" name="r12" value="no"
                        data-radio="iradio_flat-red" {{ (isset($questions_details->r12) && $questions_details->r12 == 'no') ? 'checked' : null }}>
                    <label for="flat-radio-2">No</label>&nbsp;
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-11"><label>If 'No', give reasons</label>
                <input type="text" class="form-control col-md-4" name="r12_no_reason"
                    value="{{ $questions_details->r12_no_reason }}" style="height: 20px;">
            </div>
        </div>
        <div class="row" style="margin-top:1rem;">
            <div class="col-md-1"></div>
            <div class="col-md-11">
                <label>If 'Yes', what type?</label>
                <input class="form-control col-md-4" type="text" name="r12_yes_reason"
                    value="{{ $questions_details->r12_yes_reason }}" style="height: 20px;">
            </div>
        </div>
        <label style="margin-top:1rem;"><b>3.3. &nbsp; Student Feedback</b></label>
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-4"><label>Do you have a mechanism to get feedback of students' learning during
                    lecturing?</label></div>
            <div class="col-md-3"></div>
            <div class="col-md-4">
                <div class="form-group">
                    <input type="radio" class="check" id="flat-radio-1" name="r13" value="yes"
                        data-radio="iradio_flat-red" {{ (isset($questions_details->r13) && $questions_details->r13 == 'yes') ? 'checked' : null }}>
                    <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                    <input type="radio" class="check" id="flat-radio-2" name="r13" value="no"
                        data-radio="iradio_flat-red" {{ (isset($questions_details->r13) && $questions_details->r13 == 'no') ? 'checked' : null }}>
                    <label for="flat-radio-2">No</label>&nbsp;
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-11"><label>If 'Yes', please eleborate? </label>
                <input class="form-control col-md-4" type="text" name="r13_yes_reason"
                    value="{{ $questions_details->r13_yes_reason }}" style="height: 20px;">
            </div>
        </div>
        <label style="margin-top:1rem;"><b>3.4. &nbsp; Course-Teacher Evaluation</b></label>
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-5">Was the students' Feedback of Course-Teacher evaluation communicated to you?
            </div>
            <div class="col-md-2"></div>
            <div class="col-md-4">
                <div class="form-group">
                    <input type="radio" class="check" id="flat-radio-1" name="r14" value="yes"
                        data-radio="iradio_flat-red" {{ (isset($questions_details->r14) && $questions_details->r14 == 'yes') ? 'checked' : null }}>
                    <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                    <input type="radio" class="check" id="flat-radio-2" name="r14" value="no"
                        data-radio="iradio_flat-red" {{ (isset($questions_details->r14) && $questions_details->r14 == 'no') ? 'checked' : null }}>
                    <label for="flat-radio-2">No</label>&nbsp;
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-5">
                <label>If 'Yes',what was students' Feedback of Course-Teacher evaluation, in your case?</label>
            </div>
        </div>
        <div class="row">
            <div class="col-md-1"></div>
            <textarea rows="5" cols="137" name="r14_yes_reason">{{ $questions_details->r14_yes_reason }}</textarea>
        </div>
        <hr>
        <label style="margin-top:1rem;"><b>3.5. &nbsp; Review/Update of Taught Course(s)</b></label>
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-4"><label>Did you update (Course Objectives, CLOs and Course Contents)
                    of any of the courses taught during the reporting period?</label></div>
            <div class="col-md-3"></div>
            <div class="col-md-4">
                <div class="form-group">
                    <input type="radio" class="check" id="flat-radio-1" name="r15" value="yes"
                        data-radio="iradio_flat-red" {{ (isset($questions_details->r15) && $questions_details->r15 == 'yes') ? 'checked' : null }}>
                    <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                    <input type="radio" class="check" id="flat-radio-2" name="r15" value="no"
                        data-radio="iradio_flat-red" {{ (isset($questions_details->r15) && $questions_details->r15 == 'no') ? 'checked' : null }}>
                    <label for="flat-radio-2">No</label>&nbsp;
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-11"><label>If 'Yes', how many?</label>
                <label>(plase attach evidence)</label>
                <!-- <input type="file" class="form-control col-md-4" id="cis" name="r15_file" accept=".pdf,.doc,.docx"> -->
                <h6 style="text-align: left; margin-top: 10px border 1px solid #000;">
                    Taught Courses:
                    @if ($questions_details->r15_file)
                        <span style="color: #28a745; font-weight: bold;"> Uploaded</span>
                    @else
                        <span style="color: red;">Not Uploaded</span>
                    @endif
                </h6>
            </div>
        </div>
        <label style="margin-top:1rem;"><b>4. &nbsp; Faculty-Group and Faculty-Indivisual Student Interaction:
            </b></label>
        <br>
        <label>(For attributes to be assessed, please refer to Para 18 of 'Instructions for
            filling-up-PAR')</label><br>
        <label style="margin-top:2rem;"><b>5. &nbsp; Academic Descipline:</b></label>
        <br><label>(For attribute to be assessed,please refer to Para 18 of 'Instructions for filling-up PAR'
            )</label>


        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-4"><label>Do you consider yourself as a part of a disciplined team?</label></div>
            <div class="col-md-3"></div>
            <div class="col-md-4">
                <div class="form-group">
                    <input type="radio" class="check" id="flat-radio-1" name="r16" value="yes"
                        data-radio="iradio_flat-red" {{ (isset($questions_details->r16) && $questions_details->r16 == 'yes') ? 'checked' : null }}>
                    <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                    <input type="radio" class="check" id="flat-radio-2" name="r16" value="no"
                        data-radio="iradio_flat-red" {{ (isset($questions_details->r16) && $questions_details->r16 == 'no') ? 'checked' : null }}>
                    <label for="flat-radio-2">No</label>&nbsp;
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-4"><label>Do you take your classess regularly and examine students at designated
                    inetrvals?</label></div>
            <div class="col-md-3"></div>
            <div class="col-md-4">
                <div class="form-group">
                    <input type="radio" class="check" id="flat-radio-1" name="r17" value="yes"
                        data-radio="iradio_flat-red" {{ (isset($questions_details->r17) && $questions_details->r17 == 'yes') ? 'checked' : null }}>
                    <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                    <input type="radio" class="check" id="flat-radio-2" name="r17" value="no"
                        data-radio="iradio_flat-red" {{ (isset($questions_details->r17) && $questions_details->r17 == 'no') ? 'checked' : null }}>
                    <label for="flat-radio-2">No</label>&nbsp;
                </div>
            </div>
        </div>
        <div class="row">
            {{-- <div class="col-md-1"></div>--}}
            <div class="col-md-5"><label>Have you faced difficulties in the execution of your role as a
                    teacher?</label></div>
            <div class="col-md-3"></div>
            <div class="col-md-4">
                <div class="form-group">
                    <input type="radio" class="check" id="flat-radio-1" name="r18" value="yes"
                        data-radio="iradio_flat-red" {{ (isset($questions_details->r18) && $questions_details->r18 == 'yes') ? 'checked' : null }}>
                    <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                    <input type="radio" class="check" id="flat-radio-2" name="r18" value="no"
                        data-radio="iradio_flat-red" {{ (isset($questions_details->r18) && $questions_details->r18 == 'no') ? 'checked' : null }}>
                    <label for="flat-radio-2">No</label>&nbsp;
                </div>
            </div>
        </div>
        <label>If 'Yes', please elaborate</label><br>
        <textarea rows="5" cols="165" name="r18_yes_reason">{{ $questions_details->r18_yes_reason }}</textarea>
        <!-- <div class="row" style="margin-top: 1rem;">
            <div class="col-md-1"></div>
            <label>Date</label>
            <div class="col-md-2">
                <div class="form-group">
                    {{-- <label for="wfirstName2">Institute : </label>--}}
                    <input type="date" class="form-control " id="" name="date_sub" disabled
                        value="{{date('Y-m-d', time())}}">
                </div>
            </div>
        </div> -->
    </section>
    {{-- Step 8--}}

    <section>
        <h3 style="text-align: center;margin-top:2rem;font-style: italic;"><b>Part IV: Research</b></h3>
        <!-- <center style="margin-top: 1rem;">(To be filled-in by the faculty)</center> -->
        <h3 style="margin-top:1rem;">Research Interests</h3>
        <br><label>What are your research interests? Specify:</label>
        <br> <textarea rows="4" cols="180"
            name="research_interests">{{ $questions_details->research_interests }}</textarea><br>
        <label style="margin-top:1rem;"><b>1. &nbsp;Research Work:</b></label>
        <br> <label>(Attach documentary evidence of your research work during reporting period)</label><br>
        <label><b>1.1. &nbsp; Sponsored Research/Unsponsored Research</b></label>
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-5"><label>Have you undertaken any sponsored research and development project(s)
                    as an indivisual during the reporting period?</label></div>
            <div class="col-md-2"></div>
            <div class="col-md-4">
                <div class="form-group">
                    <input type="radio" class="check" id="flat-radio-1" name="r20" value="yes"
                        data-radio="iradio_flat-red" {{ (isset($questions_details->r20) && $questions_details->r20 == 'yes') ? 'checked' : null }}>
                    <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                    <input type="radio" class="check" id="flat-radio-2" name="r20" value="no"
                        data-radio="iradio_flat-red" {{ (isset($questions_details->r20) && $questions_details->r20 == 'no') ? 'checked' : null }}>
                    <label for="flat-radio-2">No</label>&nbsp;
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-11"><label>If 'Yes', indicate area of R & D:</label>
                <input class="form-control col-md-3" type="text" name="r20_yes_reason"
                    value="{{ $questions_details->r20_yes_reason }}" style="height: 20px;">
            </div>
        </div>
        <div class="row" style="margin-top:1rem;">
            <div class="col-md-1"></div>
            <div class="col-md-5"><label>Have you undertaken any unsponsored research work
                    as an indivisual during the reporting period?</label></div>
            <div class="col-md-2"></div>
            <div class="col-md-4">
                <div class="form-group">
                    <input type="radio" class="check" id="flat-radio-1" name="r21" value="yes"
                        data-radio="iradio_flat-red" {{ (isset($questions_details->r21) && $questions_details->r21 == 'yes') ? 'checked' : null }}>
                    <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                    <input type="radio" class="check" id="flat-radio-2" name="r21" value="no"
                        data-radio="iradio_flat-red" {{ (isset($questions_details->r21) && $questions_details->r21 == 'no') ? 'checked' : null }}>
                    <label for="flat-radio-2">No</label>&nbsp;
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-11"><label>If 'Yes', indicate area of reasearch work:</label>
                <input class="form-control col-md-3" type="text" name="r21_yes_reason"
                    value="{{ $questions_details->r21_yes_reason }}" style="height: 20px;">
            </div>
        </div>
        <label><b>1.2. &nbsp; Presentation of research findings</b></label>
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-4"><label>Have you presented any research findings during the reporting
                    period?</label></div>
            <div class="col-md-3"></div>
            <div class="col-md-4">
                <div class="form-group">
                    <input type="radio" class="check" id="flat-radio-1" name="r22" value="yes"
                        data-radio="iradio_flat-red" {{ (isset($questions_details->r22) && $questions_details->r22 == 'yes') ? 'checked' : null }}>
                    <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                    <input type="radio" class="check" id="flat-radio-2" name="r22" value="no"
                        data-radio="iradio_flat-red" {{ (isset($questions_details->r22) && $questions_details->r22 == 'no') ? 'checked' : null }}>
                    <label for="flat-radio-2">No</label>&nbsp;
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-11"><label>If 'Yes', please specify when and where:</label>
                <input class="form-control col-md-4" type="text" name="r22_yes_reason"
                    value="{{ $questions_details->r22_yes_reason }}" style="height: 20px;">
            </div>
        </div>
        <label><b>1.3. &nbsp; Research Grant and Completion Status</b></label>
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-5"><label>Do you receive any research grant (internal/external) during the
                    reporting period?</label></div>
            <div class="col-md-2"></div>
            <div class="col-md-4">
                <div class="form-group">
                    <input type="radio" class="check" id="flat-radio-1" name="r23" value="yes"
                        data-radio="iradio_flat-red" {{ (isset($questions_details->r23) && $questions_details->r23 == 'yes') ? 'checked' : null }}>
                    <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                    <input type="radio" class="check" id="flat-radio-2" name="r23" value="no"
                        data-radio="iradio_flat-red" {{ (isset($questions_details->r23) && $questions_details->r23 == 'no') ? 'checked' : null }}>
                    <label for="flat-radio-2">No</label>&nbsp;
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-11"><label>If 'Yes', specify the amount received:</label>
                <input class="form-control col-md-3" type="text" name="r23_yes_reason"
                    value="{{ $questions_details->r23_yes_reason }}" style="height: 20px;">
            </div>
        </div>
        <div class="row" style="margin-top:1rem;">
            <div class="col-md-1"></div>
            <div class="col-md-5"><label>What is the completion status of the project and status of spending the
                    grant?</label>
            </div>
            <input class="form-control col-md-3" type="text" name="r23_status_text"
                value="{{ $questions_details->r23_status_text }}" style="height: 20px;">
        </div>
        <label><b>1.4. &nbsp; Registered Patents/Technologies/Creative Work</b></label>
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-5"><label>Do you have any Registered Patents/technologies/Creative Work?</label>
            </div>
            <div class="col-md-2"></div>
            <div class="col-md-4">
                <div class="form-group">
                    <input type="radio" class="check" id="flat-radio-1" name="r24" value="yes"
                        data-radio="iradio_flat-red" {{ (isset($questions_details->r24) && $questions_details->r24 == 'yes') ? 'checked' : null }}>
                    <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                    <input type="radio" class="check" id="flat-radio-2" name="r24" value="no"
                        data-radio="iradio_flat-red" {{ (isset($questions_details->r24) && $questions_details->r24 == 'no') ? 'checked' : null }}>
                    <label for="flat-radio-2">No</label>&nbsp;
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-11"><label>If 'Yes',please provide details</label>
                <input class="form-control col-md-3" type="text" name="r24_yes_reason"
                    value="{{ $questions_details->r24_yes_reason }}" style="height: 20px;">
            </div>
        </div>
        <label><b>2. &nbsp; Quality of Research (Impact and Social Relevance):</b></label><br>
        <label><b>2.1. &nbsp; Contribution of Research</b></label><br>
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-5"><label>Have you contributes to the knowledge base or conducted empirical study
                    (confirmatory or exploration) or carried out applied research?</label></div>
            <div class="col-md-2"></div>
            <div class="col-md-4">
                <div class="form-group">
                    <input type="radio" class="check" id="flat-radio-1" name="r25" value="yes"
                        data-radio="iradio_flat-red" {{ (isset($questions_details->r25) && $questions_details->r25 == 'yes') ? 'checked' : null }}>
                    <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                    <input type="radio" class="check" id="flat-radio-2" name="r25" value="no"
                        data-radio="iradio_flat-red" {{ (isset($questions_details->r25) && $questions_details->r25 == 'no') ? 'checked' : null }}>
                    <label for="flat-radio-2">No</label>&nbsp;
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-11"><label>If 'Yes', specify impact of research on either the discipline or
                    practice or both:</label>
                <input class="form-control col-md-3" type="text" name="r25_yes_reason"
                    value="{{ $questions_details->r25_yes_reason }}" style="height: 20px;">
            </div>
        </div>
    </section>

    {{-- Step 9--}}
    <section>

        <label><b>2.2. &nbsp; Relevance/Imoact of research</b></label>
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-4"><label>Is your research work relevant to social needs?</label></div>
            <div class="col-md-3"></div>
            <div class="col-md-4">
                <div class="form-group">
                    <input type="radio" class="check" id="flat-radio-1" name="r26" value="yes"
                        data-radio="iradio_flat-red" {{ (isset($questions_details->r26) && $questions_details->r26 == 'yes') ? 'checked' : null }}>
                    <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                    <input type="radio" class="check" id="flat-radio-2" name="r26" value="no"
                        data-radio="iradio_flat-red" {{ (isset($questions_details->r26) && $questions_details->r26 == 'no') ? 'checked' : null }}>
                    <label for="flat-radio-2">No</label>&nbsp;
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-11">
                <label>If 'Yes', specify the social Impact of your research
                    work</label>
            </div>
        </div>
        <div class="row">
            <div class="col-md-1"></div>
            <textarea rows="4" cols="150" name="r26_yes_reason">{{ $questions_details->r26_yes_reason }}</textarea>
        </div>

        <br>
        <hr>
        <div class="row">
            <div class="col-md-1"></div>
            <label>Citations of research work (during reporting period, attach documentary
                evidence):</label>

        </div>
        <div class="row" style="margin-top:1rem;">
            <div class="col-md-1"></div>
            <div class="col-md-11">
                <label>Total citations</label>
                <input class="form-control col-md-1" type="text" name="research_citations_total"
                    value="{{ $questions_details->research_citations_total }}" style="height: 20px;">
            </div>
        </div>
        <div class="row" style="margin-top:1rem;">
            <div class="col-md-1"></div>
            <div class="col-md-11">
                <label>Citations per article</label>
                <input class="form-control col-md-1" type="text" name="research_citation_per_article"
                    value="{{ $questions_details->research_citation_per_article }}" style="height: 20px;">
            </div>
        </div>
        <label style="margin-top:1rem;">
            <b>2.3. &nbsp; Publishing Research in Impact Factor Journals</b>
        </label>
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-5"><label>Did you publish your research work in any ISI indexed Impact Factor journal or
                    HEC recognized 'W' category journals?</label></div>
            <div class="col-md-2"></div>
            <div class="col-md-4">
                <div class="form-group">
                    <input type="radio" class="check" id="flat-radio-1" name="r27" value="yes"
                        data-radio="iradio_flat-red" {{ (isset($questions_details->r27) && $questions_details->r27 == 'yes') ? 'checked' : null }}>
                    <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                    <input type="radio" class="check" id="flat-radio-2" name="r27" value="no"
                        data-radio="iradio_flat-red" {{ (isset($questions_details->r27) && $questions_details->r27 == 'no') ? 'checked' : null }}>
                    <label for="flat-radio-2">No</label>&nbsp;
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-1"></div>
            <label>If 'Yes', please specify details:</label>
        </div>
        <div class="row">
            <div class="col-md-1"></div>
            <textarea rows="5" cols="157" name="r27_yes_reason">{{ $questions_details->r27_yes_reason }}</textarea>
        </div>

        <label style="margin-top:1rem;"><b>2.4. &nbsp; Publishing Research in HEC recognized
                Journals</b></label>
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-5"><label>Did you publish your research work in any HEC recognized scholarly refereed
                    journals('X' category)? If 'Yes', please specify details: </label></div>
            <div class="col-md-2"></div>
            <div class="col-md-4">
                <div class="form-group">
                    <input type="radio" class="check" id="flat-radio-1" name="r28" value="yes"
                        data-radio="iradio_flat-red" {{ (isset($questions_details->r28) && $questions_details->r28 == 'yes') ? 'checked' : null }}>
                    <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                    <input type="radio" class="check" id="flat-radio-2" name="r28" value="no"
                        data-radio="iradio_flat-red" {{ (isset($questions_details->r28) && $questions_details->r28 == 'no') ? 'checked' : null }}>
                    <label for="flat-radio-2">No</label>&nbsp;
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-5"><label>Did you publish your research work in any HEC recognized('Y' category)Journals?
                </label></div>
            <div class="col-md-2"></div>
            <div class="col-md-4">
                <div class="form-group">
                    <input type="radio" class="check" id="flat-radio-1" name="r29" value="yes"
                        data-radio="iradio_flat-red" {{ (isset($questions_details->r29) && $questions_details->r29 == 'yes') ? 'checked' : null }}>
                    <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                    <input type="radio" class="check" id="flat-radio-2" name="r29" value="no"
                        data-radio="iradio_flat-red" {{ (isset($questions_details->r29) && $questions_details->r29 == 'no') ? 'checked' : null }}>
                    <label for="flat-radio-2">No</label>&nbsp;
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-1"></div>
            <label>If 'Yes', please specify details:(applicable to Social Sciences only)</label>
        </div>
        <div class="row">
            <div class="col-md-1"></div>
            <textarea rows="5" cols="157" name="r29_yes_reason">{{ $questions_details->r29_yes_reason }}</textarea>
        </div>
        <label style="margin-top:1rem;"><b>2.5. &nbsp; Authored Research:</b></label>
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-5"><label>Do you have any authored research?</label></div>
            <div class="col-md-2"></div>
            <div class="col-md-4">
                <div class="form-group">
                    <input type="radio" class="check" id="flat-radio-1" name="r30" value="yes"
                        data-radio="iradio_flat-red" {{ (isset($questions_details->r30) && $questions_details->r30 == 'yes') ? 'checked' : null }}>
                    <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                    <input type="radio" class="check" id="flat-radio-2" name="r30" value="no"
                        data-radio="iradio_flat-red" {{ (isset($questions_details->r30) && $questions_details->r30 == 'no') ? 'checked' : null }}>
                    <label for="flat-radio-2">No</label>&nbsp;
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-1"></div>
            <label>If 'Yes', please specify details:</label>
        </div>
        <div class="row">
            <div class="col-md-1"></div>
            <textarea rows="5" cols="157" name="r30_yes_reason">{{ $questions_details->r30_yes_reason }}</textarea>
        </div>
        <label style="margin-top:1rem;"><b>3. &nbsp; Quantum of Research</b></label><br>
        <label>(During Reporting Period)</label>
        <div class="row" style="margin-top:1rem;">
            <div class="col-md-1"></div>
            <div class="col-md-11">
                <label>3.1. &nbsp; No.of journal publications</label>
                <input class="form-control col-md-1" type="text" name="total_journal_publications"
                    value="{{ $questions_details->total_journal_publications }}" style="height: 20px;">
            </div>
        </div>
        <div class="row" style="margin-top:1rem;">
            <div class="col-md-1"></div>
            <div class="col-md-11">
                <label>3.2. &nbsp; No.of conference papers/articles</label>
                <input class="form-control col-md-1" type="text" name="total_conference_papers"
                    value="{{ $questions_details->total_conference_papers }}" style="height: 20px;">
            </div>
        </div>
        <div class="row" style="margin-top:1rem;">
            <div class="col-md-1"></div>
            <div class="col-md-11">
                <label>3.3. &nbsp; No.of authored books/book chapters</label>
                <input class="form-control col-md-1" type="text" name="total_authored_books"
                    value="{{ $questions_details->total_authored_books }}" style="height: 20px;">
            </div>
        </div>
        <div class="row" style="margin-top:1rem;">
            <div class="col-md-1"></div>
            <div class="col-md-11">
                <label>3.4. &nbsp; No.of Surveys of academic importance</label>
                <input class="form-control col-md-1" type="text" name="total_academic_surveys"
                    value="{{ $questions_details->total_academic_surveys }}" style="height: 20px;">
            </div>
        </div>
        <div class="row" style="margin-top:1rem;">
            <div class="col-md-1"></div>
            <div class="col-md-11">
                <label>3.5. &nbsp; No.of travel grants won</label>
                <input class="form-control col-md-1" type="text" name="total_no_travel_grants"
                    value="{{ $questions_details->total_no_travel_grants }}" style="height: 20px;">
            </div>
        </div>
        <div class="row" style="margin-top:1rem;">
            <div class="col-md-1"></div>
            <div class="col-md-11">
                <label>3.6. &nbsp; No.of research articles In-progress </label>
                <input class="form-control col-md-1" type="text" name="total_no_research_articles_in_progress"
                    value="{{ $questions_details->total_no_research_articles_in_progress }}" style="height: 20px;">
            </div>
        </div>
    </section>

    {{-- Step 10 --}}
    <section>
        <!-- <h3 style="text-align: center;margin-top:2rem;font-style: italic;"><b>Part IV: Research</b></h3>
        <center style="margin-top: 1rem;">(To be filled-in by the faculty)</center> -->
        <label style="margin-top:1rem;"><b>Supervision of Research: </b></label><br>
        <label>(During Reporting Period)</label>
        <br><label style="margin-top:1rem;"><b>4.1. &nbsp; Doctoral/Masters Research
                Supervision</b></label>
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-4"><label>Have you Supervised any Doctoral/Masters level
                    research?</label></div>
            <div class="col-md-3"></div>
            <div class="col-md-4">
                <div class="form-group">
                    <input type="radio" class="check" id="flat-radio-1" name="r31" value="yes"
                        data-radio="iradio_flat-red" {{ (isset($questions_details->r31) && $questions_details->r31 == 'yes') ? 'checked' : null }}>
                    <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                    <input type="radio" class="check" id="flat-radio-2" name="r31" value="no"
                        data-radio="iradio_flat-red" {{ (isset($questions_details->r31) && $questions_details->r31 == 'no') ? 'checked' : null }}>
                    <label for="flat-radio-2">No</label>&nbsp;
                </div>
            </div>
        </div>
        <label>If 'Yes',please specify details:</label>
        <div class="row">
            <div class="col-md-1"></div>
            <textarea rows="7" cols="160" name="r31_yes_reason">{{ $questions_details->r31_yes_reason }}</textarea>

        </div>
        <div class="row" style="margin-top:1rem;">
            <div class="col-md-1"></div>
            <div class="col-md-11">
                <label><b>Results obtained:</b></label>
                {{-- <div class="form-group ">--}}
                    <input type="radio" class="check " id="flat-radio-1" name="r32" value="Completed"
                        data-radio="iradio_flat-red" {{ (isset($questions_details->r32) && $questions_details->r32 == 'Completed') ? 'checked' : null }}>
                    <label for="flat-radio-1">Completed</label>&nbsp;&nbsp;&nbsp;
                    <input type="radio" class="check " id="flat-radio-2" name="r32" value="In-progress"
                        data-radio="iradio_flat-red" {{ (isset($questions_details->r32) && $questions_details->r32 == 'In-progress') ? 'checked' : null }}>
                    <label for="flat-radio-2">In-progress</label>&nbsp;
                    {{--
                </div>--}}
            </div>
        </div>
        <div class="row" style="margin-top:1rem;">
            <div class="col-md-1"></div>
            <div class="col-md-11">
                <label><b>No of students supervised:</b></label>
                <input type="radio" class="check " id="flat-radio-1" name="r33" value="Doctoral"
                    data-radio="iradio_flat-red" {{ (isset($questions_details->r33) && $questions_details->r33 == 'Doctoral') ? 'checked' : null }}>
                <label for="flat-radio-1">Doctoral</label>&nbsp;&nbsp;&nbsp;
                <input type="radio" class="check " id="flat-radio-2" name="r33" value="Masters"
                    data-radio="iradio_flat-red" {{ (isset($questions_details->r33) && $questions_details->r33 == 'Masters') ? 'checked' : null }}>
                <label for="flat-radio-2">Masters</label>&nbsp;
            </div>
        </div>
        <label style="margin-top:1rem;"><b>4.2. &nbsp; Graduate/Post-graduate research projects
            </b></label>
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-5"><label>Have you successfully completed/supervised
                    graduate/post-graduate level
                    research projects?</label></div>
            <div class="col-md-2"></div>
            <div class="col-md-4"><input type="radio" class="check " id="flat-radio-1" name="r34" value="yes"
                    data-radio="iradio_flat-red" {{ (isset($questions_details->r34) && $questions_details->r34 == 'yes') ? 'checked' : null }}>
                <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                <input type="radio" class="check " id="flat-radio-2" name="r34" value="no" data-radio="iradio_flat-red"
                    {{ (isset($questions_details->r34) && $questions_details->r34 == 'no') ? 'checked' : null }}>
                <label for="flat-radio-2">No</label>&nbsp;
            </div>
        </div>
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-11">
                <label>If 'Yes', please provide details:</label>
                <input class="form-control col-md-3" type="text" name="r34_yes_reason"
                    value="{{ $questions_details->r34_yes_reason }}" style="height: 20px;">
            </div>
        </div>
        <label style="margin-top:1rem;"><b>4.3. &nbsp; Review/Evaluation of scholarly research
                work</b></label>
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-4"><label>Did you review or evaluate any scholary research work?</label>
            </div>
            <div class="col-md-3"></div>
            <div class="col-md-4">
                <input type="radio" class="check " id="flat-radio-1" name="r35" value="yes" data-radio="iradio_flat-red"
                    {{ (isset($questions_details->r35) && $questions_details->r35 == 'yes') ? 'checked' : null }}>
                <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                <input type="radio" class="check " id="flat-radio-2" name="r35" value="no" data-radio="iradio_flat-red"
                    {{ (isset($questions_details->r35) && $questions_details->r35 == 'no') ? 'checked' : null }}>
                <label for="flat-radio-2">No</label>&nbsp;
            </div>
        </div>
        <div class="row">
            <div class="col-md-1"></div>
            <label>If 'Yes', please specify details:</label>
        </div>
        <div class="row">
            <div class="col-md-1"></div>
            <textarea rows="4" cols="163" name="r35_yes_reason">{{ $questions_details->r35_yes_reason }}</textarea>
        </div>
        <hr>
        <label><b>5.1. &nbsp; Creation/Modification of instructional modules and pedagogies:</b></label>
        <!-- <br><label>5.1. &nbsp; Creation/Modification of instructional module(s)</label> -->
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-4"><label>Have you created/modified any intructional module?</label>
            </div>
            <div class="col-md-3"></div>
            <div class="col-md-4">
                <input type="radio" class="check " id="flat-radio-1" name="r36" value="yes" data-radio="iradio_flat-red"
                    {{ (isset($questions_details->r36) && $questions_details->r36 == 'yes') ? 'checked' : null }}>
                <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                <input type="radio" class="check " id="flat-radio-2" name="r36" value="no" data-radio="iradio_flat-red"
                    {{ (isset($questions_details->r36) && $questions_details->r36 == 'no') ? 'checked' : null }}>
                <label for="flat-radio-2">No</label>&nbsp;
            </div>
        </div>
        <div class="row">
            <div class="col-md-1"></div>
            <label>If 'Yes', please specify details:</label>
        </div>
        <div class="row">
            <div class="col-md-1"></div>
            <textarea rows="4" cols="163" name="r36_yes_reason">{{ $questions_details->r36_yes_reason }}</textarea>
        </div>
        <div class="row" style="margin-top:1rem;">
            <div class="col-md-5"> <label>Have you faced difficulties in the execution of your role as a
                    researcher?</label>
            </div>
            <div class="col-md-3"></div>
            <div class="col-md-4">
                <input type="radio" class="check " id="flat-radio-1" name="r37" value="yes" data-radio="iradio_flat-red"
                    {{ (isset($questions_details->r37) && $questions_details->r37 == 'yes') ? 'checked' : null }}>
                <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                <input type="radio" class="check " id="flat-radio-2" name="r37" value="no" data-radio="iradio_flat-red"
                    {{ (isset($questions_details->r37) && $questions_details->r37 == 'no') ? 'checked' : null }}>
                <label for="flat-radio-2">No</label>&nbsp;
            </div>
        </div>


        <div class="row">
            <div class="col-md-12"><label>If 'Yes', please elaborate</label></div>
        </div>
        <textarea rows="7" cols="180" name="r37_yes_reason">{{ $questions_details->r37_yes_reason }}</textarea>
    </section>

    {{-- Step 11--}}
    <section>

        <label><b>Advisory:</b></label><br>
        <label>(During Reporting Period)</label>
        <label><b>1.1. Student Counseling/Mentoring</b></label>
        <div class="row" style="margin-top:1rem;">
            <div class="col-md-1"></div>
            <div class="col-md-4"><label>Do you conduct student counseling/mentoring sessions?</label>
            </div>
            <div class="col-md-3"></div>
            <div class="col-md-4">
                <input type="radio" class="check " id="flat-radio-1" name="r38" value="yes" data-radio="iradio_flat-red"
                    {{ (isset($questions_details->r38) && $questions_details->r38 == 'yes') ? 'checked' : null }}>
                <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                <input type="radio" class="check " id="flat-radio-2" name="r38" value="no" data-radio="iradio_flat-red"
                    {{ (isset($questions_details->r38) && $questions_details->r38 == 'no') ? 'checked' : null }}>
                <label for="flat-radio-2">No</label>&nbsp;
            </div>
        </div>
        {{--
        </div>--}}
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-11"><label>If 'Yes', how often</label>
                <input class="form-control col-md-3" type="text" name="r38_yes_reason"
                    value="{{ $questions_details->r38_yes_reason }}" style="height: 20px;">
            </div>
        </div>
        <div class="row" style="margin-top:1rem;">
            <div class="col-md-1"></div>
            <div class="col-md-4"><label>Where you able to achieve the objectives set for counseling/mentoring
                    session?</label>
            </div>
            <div class="col-md-3"></div>
            <div class="col-md-4">
                <input type="radio" class="check " id="flat-radio-1" name="r39" value="yes" data-radio="iradio_flat-red"
                    {{ (isset($questions_details->r39) && $questions_details->r39 == 'yes') ? 'checked' : null }}>
                <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                <input type="radio" class="check " id="flat-radio-2" name="r39" value="no" data-radio="iradio_flat-red"
                    {{ (isset($questions_details->r39) && $questions_details->r39 == 'no') ? 'checked' : null }}>
                <label for="flat-radio-2">No</label>&nbsp;
            </div>
        </div>
        {{--
        </div>--}}
        <div class="row" style="margin-top:1rem;">
            <div class="col-md-1"></div>
            <div class="col-md-11"><label>If 'No', please specify reasons</label>
                <input class="form-control col-md-4" type="text" name="r39_no_reason"
                    value="{{ $questions_details->r39_no_reason }}" style="height: 20px;">
            </div>
        </div>
        <hr>
        <label style="margin-top:1rem;"><b>1.2. &nbsp; Faculty Advisory</b></label>
        <div class="row" style="margin-top:1rem;">
            <div class="col-md-1"></div>
            <label>Did you work with student groups as a faculty advisor?</label>
            <!-- &nbsp;&nbsp;&nbsp;<label>Group Strength</label>&nbsp;
                                                                                                                                <input class="form-control col-md-1" type="text"> -->
            <div class="col-md-2"></div>
            <div class="col-md-3"> <input type="radio" class="check " id="flat-radio-1" name="r40" value="yes39"
                    data-radio="iradio_flat-red" {{ (isset($questions_details->r40) && $questions_details->r40 == 'yes') ? 'checked' : null }}>
                <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                <input type="radio" class="check " id="flat-radio-2" name="r40" value="no" data-radio="iradio_flat-red"
                    {{ (isset($questions_details->r40) && $questions_details->r40 == 'no') ? 'checked' : null }}>
                <label for="flat-radio-2">No</label>&nbsp;
            </div>
        </div>

        <div class="row" style="margin-top:1rem;">
            <div class="col-md-1"></div>
            <div class="col-md-11"><label>If 'Yes', please specify need/purpose/outcome</label>
                <input class="form-control col-md-3" type="text" name="r40_yes_reason"
                    value="{{ $questions_details->r40_yes_reason }}" style="height: 20px;">
            </div>
        </div>
        <hr>
        <label><b>2. &nbsp; Community Service:</b></label><br>
        <label>During Reporting Period</label>
        <br><label style="margin-top:1rem;"><b>2.1. &nbsp; Volunteering Services</b></label>
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-4"><label>Have you served on any of the community service commitee or Advisory
                    Board?</label>
            </div>
            <div class="col-md-3"></div>
            <div class="col-md-4">
                <input type="radio" class="check " id="flat-radio-1" name="r41" value="yes" data-radio="iradio_flat-red"
                    {{ (isset($questions_details->r41) && $questions_details->r41 == 'yes') ? 'checked' : null }}>
                <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                <input type="radio" class="check " id="flat-radio-2" name="r41" value="no" data-radio="iradio_flat-red"
                    {{ (isset($questions_details->r41) && $questions_details->r41 == 'no') ? 'checked' : null }}>
                <label for="flat-radio-2">No</label>&nbsp;
            </div>
        </div>
        <div class="row">
            <div class="col-md-1"></div>
            <label>If 'Yes', please list them and indicate the nature of work involved</label>
        </div>
        <div class="row">
            <div class="col-md-1"></div>
            <textarea rows="4" cols="165" name="r41_yes_reason">{{ $questions_details->r41_yes_reason }}</textarea>
        </div>
        <hr>
        <label><b>2.2. &nbsp; Contribution as member Commitee or Board</b></label>
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-5"><label>Do you have any contribution as a member of a commitee or Board
                    at local/national/international level?</label></div>
            <div class="col-md-2"></div>
            <div class="col-md-3">

                <input type="radio" class="check " id="flat-radio-1" name="r42" value="yes" data-radio="iradio_flat-red"
                    {{ (isset($questions_details->r42) && $questions_details->r42 == 'yes') ? 'checked' : null }}>
                <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                <input type="radio" class="check " id="flat-radio-2" name="r42" value="no" data-radio="iradio_flat-red"
                    {{ (isset($questions_details->r42) && $questions_details->r42 == 'no') ? 'checked' : null }}>
                <label for="flat-radio-2">No</label>&nbsp;
            </div>
        </div>
        <div class="row">
            <div class="col-md-1"></div>
            <label>If 'Yes', please indicate the nature of contribution:(with dates and forum) </label>
        </div>

        <div class="row">
            <div class="col-md-1"></div>
            <textarea rows="4" cols="165" name="r42_yes_reason">{{ $questions_details->r42_yes_reason }}</textarea>
        </div>
        <hr>
        <label><b>2.3. &nbsp; Community Surveys/Chairing/Participation in Community Projects</b></label>
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-4">Have you chaired or participated in a community project or conducted a community
                survey?
            </div>
            <div class="col-md-3"></div>
            <div class="col-md-4">

                <input type="radio" class="check " id="flat-radio-1" name="r43" value="yes" data-radio="iradio_flat-red"
                    {{ (isset($questions_details->r43) && $questions_details->r43 == 'yes') ? 'checked' : null }}>
                <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                <input type="radio" class="check " id="flat-radio-2" name="r43" value="no" data-radio="iradio_flat-red"
                    {{ (isset($questions_details->r43) && $questions_details->r43 == 'no') ? 'checked' : null }}>
                <label for="flat-radio-2">No</label>&nbsp;
            </div>
        </div>
        {{-- </div>--}}
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-11">
                <label>If 'Yes', please specify details </label>
                <input class="form-control col-md-4" type="text" name="r43_yes_reason"
                    value="{{ $questions_details->r43_yes_reason }}" style="height: 20px;">
            </div>
        </div>
        <hr>
        <label><b>2.4. &nbsp; Conduct of Short Courses</b></label>
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-5"><label>Did you conduct any short course during Summer in continuing
                    education program for industry/Govt.employees?</label></div>
            <div class="col-md-2"></div>
            <div class="col-md-4">
                <input type="radio" class="check " id="flat-radio-1" name="r44" value="yes" data-radio="iradio_flat-red"
                    {{ (isset($questions_details->r44) && $questions_details->r44 == 'yes') ? 'checked' : null }}>
                <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                <input type="radio" class="check " id="flat-radio-2" name="r44" value="no" data-radio="iradio_flat-red"
                    {{ (isset($questions_details->r44) && $questions_details->r44 == 'no') ? 'checked' : null }}>
                <label for="flat-radio-2">No</label>&nbsp;
            </div>
        </div>
        {{-- </div>--}}
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-11"><label>If 'Yes', please mention purpose and outcome</label>
                <input class="form-control col-md-3" type="text" name="r44_yes_reason"
                    value="{{ $questions_details->r44_yes_reason }}" style="height: 20px;">
            </div>
        </div>
        <hr>
    </section>

    {{-- Step 12--}}

    <section>
        <h3 style="text-align: center;margin-top:2rem;font-style: italic;"><b>Part V: Professional Services</b></h3>
        <!-- <center style="margin-top: 1rem;">(To be filled-in by the faculty)</center> -->
        <label style="margin-top:1rem;"><b>3. &nbsp; Consultancy Engagements:</b></label><br>
        <label>(During Reporting Period)</label>
        <br> <label><b>3.1. &nbsp; Earning/Supervising Industry Projects</b></label>
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-4"><label>Did you earn/supervise any industry project or received any professional
                    assignment from the industry?</label></div>
            <div class="col-md-3"></div>
            <div class="col-md-4">
                <input type="radio" class="check " id="flat-radio-1" name="r45" value="yes" data-radio="iradio_flat-red"
                    {{ (isset($questions_details->r45) && $questions_details->r45 == 'yes') ? 'checked' : null }}>
                <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                <input type="radio" class="check " id="flat-radio-2" name="r45" value="no" data-radio="iradio_flat-red"
                    {{ (isset($questions_details->r45) && $questions_details->r45 == 'no') ? 'checked' : null }}>
                <label for="flat-radio-2">No</label>&nbsp;
            </div>
        </div>

        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-11">
                <label>If 'Yes', provide details</label>
                <input class="form-control col-md-4" type="text" name="r45_yes_reason"
                    value="{{ $questions_details->r45_yes_reason }}" style="height: 20px;">
            </div>
        </div>
        <hr>
        <label style="margin-top:1rem;"><b>3.2. &nbsp; University-Industry Linkage through ORIC</b></label>
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-5"><label>Did you establish any university-industry linkage in your capacity as faculty?
                </label></div>
            <div class="col-md-2"></div>
            <div class="col-md-4">

                <input type="radio" class="check " id="flat-radio-1" name="r46" value="yes" data-radio="iradio_flat-red"
                    {{ (isset($questions_details->r46) && $questions_details->r46 == 'yes') ? 'checked' : null }}>
                <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                <input type="radio" class="check " id="flat-radio-2" name="r46" value="no" data-radio="iradio_flat-red"
                    {{ (isset($questions_details->r46) && $questions_details->r46 == 'no') ? 'checked' : null }}>
                <label for="flat-radio-2">No</label>&nbsp;
            </div>
        </div>
        {{-- </div>--}}
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-11"><label>If 'Yes', please provide details</label>
                <input class="form-control col-md-3" type=" text" name="r46_yes_reason"
                    value="{{ $questions_details->r46_yes_reason }}" style="height: 20px;">
            </div>
        </div>
        <hr>

        <label style="margin-top:1rem;"><b>3.3. &nbsp; Collaboration/Partnership</b></label>
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-5"><label>Do you have any Collaboration/Partnership/Exchange program with
                    National/International HEIs?</label></div>
            <div class="col-md-2"></div>
            <div class="col-md-4">

                <input type="radio" class="check " id="flat-radio-1" name="r47" value="yes" data-radio="iradio_flat-red"
                    {{ (isset($questions_details->r47) && $questions_details->r47 == 'yes') ? 'checked' : null }}>
                <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                <input type="radio" class="check " id="flat-radio-2" name="r47" value="no" data-radio="iradio_flat-red"
                    {{ (isset($questions_details->r47) && $questions_details->r47 == 'no') ? 'checked' : null }}>
                <label for="flat-radio-2">No</label>&nbsp;
            </div>
        </div>
        {{-- </div>--}}
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-11"><label>If 'Yes', please provide details</label>
                <input class="form-control col-md-3" type=" text" name="r47_yes_reason"
                    value="{{ $questions_details->r47_yes_reason }}" style="height: 20px;">
            </div>
        </div>
        <hr>
        <label><b>4. &nbsp; Conferences, Seminars, Symposia, Workshops, Exhibitions, Guest Speaker
                Session:</b></label><br>
        <label>(During Reporting Period)</label>
        <br><label><b>4.1. &nbsp; Conferences, Seminar, Symposia, workshops, Exhibitions</b></label> <br>
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-6"><label>Have you organized or managed or participated in any
                    conference/seminar/symposia/
                    workshop/exhibition?
                </label></div>
            <div class="col-md-1"></div>
            <div class="col-md-4">

                <input type="radio" class="check " id="flat-radio-1" name="r48" value="yes" data-radio="iradio_flat-red"
                    {{ (isset($questions_details->r48) && $questions_details->r48 == 'yes') ? 'checked' : null }}>
                <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                <input type="radio" class="check " id="flat-radio-2" name="r48" value="no" data-radio="iradio_flat-red"
                    {{ (isset($questions_details->r48) && $questions_details->r48 == 'no') ? 'checked' : null }}>
                <label for="flat-radio-2">No</label>&nbsp;
            </div>
        </div>
        {{-- </div>--}}
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-4"><label>
                    If 'Yes', please provide details:
                </label></div>
        </div>
        <div class="row" style="margin-top:1rem;">
            <div class="col-md-2"></div>
            <div class="col-md-10">
                <label>1) &nbsp; Conferences</label>
                <input class="form-control col-md-4" type="text" name="r48_conferences"
                    value="{{ $questions_details->r48_conferences }}" style="height: 20px;">
            </div>
        </div>


        <div class="row" style="margin-top:1rem;">
            <div class="col-md-2"></div>
            <div class="col-md-10">
                <label>2) &nbsp; Symposia</label>
                <input class="form-control col-md-4" type="text" name="r48_symposia"
                    value="{{ $questions_details->r48_symposia }}" style="height: 20px;">
            </div>
        </div>



        <div class="row" style="margin-top:1rem;">
            <div class="col-md-2"></div>
            <div class="col-md-10">
                <label>3) &nbsp; Seminars</label>
                <input class="form-control col-md-4" type="text" name="r48_seminars"
                    value="{{ $questions_details->r48_seminars }}" style="height: 20px;">
            </div>
        </div>


        <div class="row" style="margin-top:1rem;">
            <div class="col-md-2"></div>
            <div class="col-md-10">
                <label>4) &nbsp; Workshops</label>
                <input class="form-control col-md-4" type="text" name="r48_workshops"
                    value="{{ $questions_details->r48_workshops }}" style="height: 20px;">
            </div>
        </div>


        <div class="row" style="margin-top:1rem;">
            <div class="col-md-2"></div>
            <div class="col-md-10">
                <label>5) &nbsp; Exhibitions</label>
                <input class="form-control col-md-4" type="text" name="r48_exhibitions"
                    value="{{ $questions_details->r48_exhibitions }}" style="height: 20px;">
            </div>
        </div>
        <label style="margin-top:1rem"><b>4.2. Invitation for Chairmanship</b></label>
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-5"><label>Have you received an invitation to act as a chairperson of a session
                    in a conference?(Please attach a copy)</label></div>
            <div class="col-md-2"></div>
            <div class="col-md-4">

                <input type="radio" class="check " id="flat-radio-1" name="r49" value="yes" data-radio="iradio_flat-red"
                    {{ (isset($questions_details->r49) && $questions_details->r49 == 'yes') ? 'checked' : null }}>
                <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                <input type="radio" class="check " id="flat-radio-2" name="r49" value="no" data-radio="iradio_flat-red"
                    {{ (isset($questions_details->r49) && $questions_details->r49 == 'no') ? 'checked' : null }}>
                <label for="flat-radio-2">No</label>&nbsp;
            </div>
        </div>
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-11"><label>If 'Yes', please attach evidence</label>
                <input class="form-control col-md-3" type="file" name="r49_file">
            </div>
        </div>
        {{-- </div>--}}
        <label style="margin-top:1rem;"><b>4.3. &nbsp; Conduct of Guest Speaker Session/Invitation as Guest Speaker
            </b></label>

        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-5"><label>Have you conducted a Guest Speaker Session?</label></div>
            <div class="col-md-2"></div>
            <div class="col-md-4">

                <input type="radio" class="check " id="flat-radio-1" name="r50" value="yes" data-radio="iradio_flat-red"
                    {{ (isset($questions_details->r50) && $questions_details->r50 == 'yes') ? 'checked' : null }}>
                <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                <input type="radio" class="check " id="flat-radio-2" name="r50" value="no" data-radio="iradio_flat-red"
                    {{ (isset($questions_details->r50) && $questions_details->r50 == 'no') ? 'checked' : null }}>
                <label for="flat-radio-2">No</label>&nbsp;
            </div>
        </div>
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-11"><label>If 'Yes', please provide details</label>
                <input class="form-control col-md-3" type="text" name="r50_yes_reason"
                    value="{{ $questions_details->r50_yes_reason }}" style="height: 20px;">
            </div>
        </div>
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-4"><label>Have you received an invitation as Guest Speaker?</label></div>
            <div class="col-md-3"></div>
            <div class="col-md-4">

                <input type="radio" class="check " id="flat-radio-1" name="r51" value="yes" data-radio="iradio_flat-red"
                    {{ (isset($questions_details->r51) && $questions_details->r51 == 'yes') ? 'checked' : null }}>
                <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                <input type="radio" class="check " id="flat-radio-2" name="r51" value="no" data-radio="iradio_flat-red"
                    {{ (isset($questions_details->r51) && $questions_details->r51 == 'no') ? 'checked' : null }}>
                <label for="flat-radio-2">No</label>&nbsp;
            </div>
        </div>

        {{-- </div>--}}
        {{-- </div>--}}
        <div class="row">
            <div class="col-md-1"></div>
            <labe>If 'Yes', (Please attach a copy)</labe>
            <input class="form-control col-md-3" type="file" name="r51_file">
        </div>
    </section>

    {{-- Step 13--}}

    <section>

        <h3 style="text-align: center;margin-top:2rem;font-style: italic;"><b>Part V: Professional Services</b></h3>
        <!-- <center style="margin-top: 1rem;">(To be filled-in by the faculty)</center> -->
        <label><b>5. &nbsp; Part-time Administrative Appoinments/Services:</b></label><br>
        <br><label>(During Reporting Period)</label> <br>


        <label style="margin-top:1rem;"><b>5.1. &nbsp; Membership of Departments Commitee (s)</b></label>
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-5"><label>Are you a member or chairperson of any Departmental Faculty Commitee
                    (s)?</label>
            </div>
            <div class="col-md-2"></div>
            <div class="col-md-4">

                <input type="radio" class="check " id="flat-radio-1" name="r52" value="yes" data-radio="iradio_flat-red"
                    {{ (isset($questions_details->r52) && $questions_details->r52 == 'yes') ? 'checked' : null }}>
                <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                <input type="radio" class="check " id="flat-radio-2" name="r52" value="no" data-radio="iradio_flat-red"
                    {{ (isset($questions_details->r52) && $questions_details->r52 == 'no') ? 'checked' : null }}>
                <label for="flat-radio-2">No</label>&nbsp;
            </div>
        </div>
        {{-- </div>--}}
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-"><label>If 'Yes', mention name of the commitee(s) and describe your role?</label>
            </div>
        </div>

        <div class="row">
            <div class="col-md-1"></div><br> <br><textarea maxlength="2500" rows="4" cols="160"
                name="r52_yes_reason">{{ $questions_details->r52_yes_reason }}</textarea>
        </div>
        <hr>


        <label style="margin-top:1rem;"><b>5.2. &nbsp; New Ideas/Resolution of Academic Issues</b></label>
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-5"><label>Did you come forward with any new idea/proposal for organizational
                    development/resolution of academic
                    issues?</label></div>
            <div class="col-md-2"></div>
            <div class="col-md-4">

                <input type="radio" class="check " id="flat-radio-1" name="r53" value="yes" data-radio="iradio_flat-red"
                    {{ (isset($questions_details->r53) && $questions_details->r53 == 'yes') ? 'checked' : null }}>
                <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                <input type="radio" class="check " id="flat-radio-2" name="r53" value="no" data-radio="iradio_flat-red"
                    {{ (isset($questions_details->r53) && $questions_details->r53 == 'no') ? 'checked' : null }}>
                <label for="flat-radio-2">No</label>&nbsp;
            </div>
        </div>

        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-11"><label>If 'Yes', describe briefly:</label>
                <input class="form-control col-md-4" type="text" name="r53_yes_reason"
                    value="{{ $questions_details->r53_yes_reason }}" style="height: 20px;">
            </div>
        </div>
        <hr>
        <label><b>5.3. &nbsp; Contribution to Success of the Department/Faculty</b></label>
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-5"><label>Have you contributed to the success of your Department/Faculty? </label></div>
            <div class="col-md-2"></div>
            <div class="col-md-4">

                <input type="radio" class="check " id="flat-radio-1" name="r54" value="yes" data-radio="iradio_flat-red"
                    {{ (isset($questions_details->r54) && $questions_details->r54 == 'yes') ? 'checked' : null }}>
                <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                <input type="radio" class="check " id="flat-radio-2" name="r54" value="no" data-radio="iradio_flat-red"
                    {{ (isset($questions_details->r54) && $questions_details->r54 == 'no') ? 'checked' : null }}>
                <label for="flat-radio-2">No</label>&nbsp;
            </div>
        </div>

        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-11">
                <label>If 'Yes', how? Provide brief description</label>
                <input class="form-control col-md-4" type="text" name="r54_yes_reason"
                    value="{{ $questions_details->r54_yes_reason }}" style="height: 20px;">
            </div>
        </div>
        <hr>

        <label><b>5.4. &nbsp; Extra-Curricular/Co-Curricular Activities</b></label>
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-5"><label>Have you been assigned responsibilities to look after
                    extra-curricular/co-curricular activities? </label></div>
            <div class="col-md-2"></div>
            <div class="col-md-4">

                <input type="radio" class="check " id="flat-radio-1" name="r55" value="yes" data-radio="iradio_flat-red"
                    {{ (isset($questions_details->r55) && $questions_details->r55 == 'yes') ? 'checked' : null }}>
                <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                <input type="radio" class="check " id="flat-radio-2" name="r55" value="no" data-radio="iradio_flat-red"
                    {{ (isset($questions_details->r55) && $questions_details->r55 == 'no') ? 'checked' : null }}>
                <label for="flat-radio-2">No</label>&nbsp;
            </div>
        </div>

        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-11">
                <label>If 'Yes', how? describe them briefly: </label>
                <input class="form-control col-md-4" type="text" name="r55_yes_reason"
                    value="{{ $questions_details->r55_yes_reason }}" style="height: 20px;">
            </div>
        </div>
        <hr>


        <label><b>5.5. &nbsp; Field Trip/Invigilation Duties</b></label>
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-5"><label>Have you been assigned responsibilities to conduct field trips/perform
                    invigilation
                    duties? </label></div>
            <div class="col-md-2"></div>
            <div class="col-md-4">

                <input type="radio" class="check " id="flat-radio-1" name="r56" value="yes" data-radio="iradio_flat-red"
                    {{ (isset($questions_details->r56) && $questions_details->r56 == 'yes') ? 'checked' : null }}>
                <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                <input type="radio" class="check " id="flat-radio-2" name="r56" value="no" data-radio="iradio_flat-red"
                    {{ (isset($questions_details->r56) && $questions_details->r56 == 'no') ? 'checked' : null }}>
                <label for="flat-radio-2">No</label>&nbsp;
            </div>
        </div>

        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-11">
                <label>If 'Yes', how? describe them briefly: </label>
                <input class="form-control col-md-4" type="text" name="r56_yes_reason"
                    value="{{ $questions_details->r56_yes_reason }}" style="height: 20px;">
            </div>
        </div>
        <hr>


        <label><b>5.6. &nbsp; Membership of Professional Body/Society</b></label>
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-5"><label>Are you a member of any professional body/society? </label></div>
            <div class="col-md-2"></div>
            <div class="col-md-4">

                <input type="radio" class="check " id="flat-radio-1" name="r57" value="yes" data-radio="iradio_flat-red"
                    {{ (isset($questions_details->r57) && $questions_details->r57 == 'yes') ? 'checked' : null }}>
                <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                <input type="radio" class="check " id="flat-radio-2" name="r57" value="no" data-radio="iradio_flat-red"
                    {{ (isset($questions_details->r57) && $questions_details->r57 == 'no') ? 'checked' : null }}>
                <label for="flat-radio-2">No</label>&nbsp;
            </div>
        </div>

        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-11">
                <label>If 'Yes', provide details: </label>
                <!-- <input class="form-control col-md-4" type="text" name="r57_yes_reason"> -->
            </div>

        </div>

        <div class="row">
            <div class="col-md-1"></div>
            <span style="color:red"> maximum characters limit is 2500</span> <br><textarea maxlength="2500" rows="4"
                cols="160" name="r57_yes_reason">{{ $questions_details->r57_yes_reason }}</textarea>
        </div>
        <!-- <label style="margin-top:1rem;">Have you faced difficulties in the execution of your role in professional
                                                                                                                                                                                                                                                                                                                                                                                                                                                                        services?</label> <br>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <label>If 'Yes', please elaborate</label> -->
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-5"><label>Have you faced difficulties in the execution of your role in professional
                    services? </label></div>
            <div class="col-md-2"></div>
            <div class="col-md-4">

                <input type="radio" class="check " id="flat-radio-1" name="r58" value="yes" data-radio="iradio_flat-red"
                    {{ (isset($questions_details->r58) && $questions_details->r58 == 'yes') ? 'checked' : null }}>
                <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                <input type="radio" class="check " id="flat-radio-2" name="r58" value="no" data-radio="iradio_flat-red"
                    {{ (isset($questions_details->r58) && $questions_details->r58 == 'no') ? 'checked' : null }}>
                <label for="flat-radio-2">No</label>&nbsp;
            </div>
        </div>
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-11">
                <br><label>If 'Yes', provide details: </label>
                <!-- <input class="form-control col-md-4" type="text" name="r57_yes_reason"> -->
            </div>

        </div>
        <span style="color:red"> maximum characters limit is 2500</span> <br><textarea maxlength="2500" rows="4"
            cols="160" name="r58_yes_reason">{{ $questions_details->r58_yes_reason }}</textarea>
        <hr>

    </section>
</body>

</html>