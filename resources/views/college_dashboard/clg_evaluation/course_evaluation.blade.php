@extends('layout.collegeLayout')
@section('title', 'Course Evaluation')

@section('main')

    <style>
        .courseheadstyle{
            color: #03a9f3;
            font-size: 20px;
            font-weight: 700;
        }

        .lecturerheadstyle{
            color: #03a9f3;
            font-size: 20px;
            font-weight: 700;
        }
        .bestSellerRgt{
            float:left;
            color:#fff;
            background:#f5821e;
            /* padding:4px 30px 3px 10px; */
            /* margin-top:5px; */
            padding:0px 20px 0px 4px;
            margin-top:0px;
            position:relative;
        }
        .bestSellerRgt:after{
            content:'';
            width:0;
            height:0;
            top:0;
            position:absolute;
            right:0;
            border-right:13px solid #fff;
            border-top:13px solid transparent;
            border-bottom:13px solid transparent;
        }

    </style>

    <div class="container-fluid">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor">
                    Course Evaluation
                </h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Course Evaluation</li>
                    </ol>
                </div>
            </div>
        </div>

        @if(Session::has('error'))
            <div class="alert alert-danger">
                {{session()->get('error')}}
            </div>
        @endif
        @if (session()->has('message'))
            <div class="alert alert-success success-message">
                {{ session()->get('message') }}
            </div>
        @endif

        <div class="card">
            <div class="card-body">

                <form method="POST" action="{{route('college_course_evaluation_form_store')}}">
                <div class="row">
                    <div class="col-12">
                        <div class="card card-body">
                            <div class="row">
                                <div class="col-sm-4 nopadding">
                                    <div class="form-group">
                                        <select class="select2 custom-select form-control required" id="subject_name" name="subject_name" required>
                                            <option value="">--- Choose Subject ---</option>
                                            <option value="clg-isl-01">Islamiat</option>
                                            <option value="clg-acc-01">Accounting</option>
                                            <option value="clg-phy-01">Physics</option>
                                            <option value="clg-zoo-01">Zoology</option>
                                            <option value="clg-urdu-01">Urdu</option>
                                            <option value="clg-comm-01">Commerce</option>
                                            <option value="clg-che-01">Chemistry</option>
                                            <option value="clg-eng-01">English</option>
                                            <option value="clg-bot-01">Botany</option>
                                            <option value="clg-sci-01">Computer Science</option>
                                            <option value="clg-mat-01">Mathematics</option>

                                        </select>
                                    </div>
                                </div>

                                <div class="col-sm-4 nopadding">
                                    <h4>{{$userinfo->name}}</h4>
                                </div>

                                <div class="col-sm-4 nopadding">
                                    <h4><strong>GR NO:</strong> {{$userinfo->gr_no}}</h4>
                                </div>
                            </div>




                            <div class="row">
                            <div class="col-lg-12">
                                <div class="card">
                                    <div class="card-body">


                                        @php
                                            $userinfo = session()->get('userinfo');
                                            $course_eva_data = DB::table('clg_course_evaluation_done')
                                                ->where('gr_no', $userinfo->gr_no)
                                                ->first();
                                            $previous_answer = false;
                                            if (isset($course_eva_data)) {
                                                $previous_answer = true;


                                                $course_eva_data = DB::select(
                                                    "select
                                                ROWIDTOCHAR(rowid) as id,
                                                        gr_no,
                                                        subject_id,
                                                        EMP_ID,
                                                        type,
                                                        PARAMETER_ID,
                                                        PARAMETER,
                                                        PARAMETER_SNO,
                                                        category_Sno,
                                                        CATEGORY,
                                                        GIVEN_ANSWER,
                                                        GIVEN_ANSWER_BOX,
                                                        case when given_answer is not null then
                                                        'black'
                                                        else
                                                        'red'
                                                        end the_color
                                                        from clg_course_evaluation_done
                                                        where gr_no='" .$userinfo->gr_no ."'
                                                        order by category_Sno,parameter_sno"
                                                );
                                            } else {
                                                $previous_answer = false;
                                                $course_eva_data = DB::select("select
                                                parameter_id,
                                                PARAMETER_SNO,
                                                parameter,
                                                type,
                                                category_Sno,
                                                category
                                                from clg_course_eva_parameters
                                                order by category_Sno,parameter_sno");
                                            }
                                        @endphp
{{--                                        @if ($previous_answer == true)--}}
                                            {{--<form method="POST" action="">
                                                @csrf
                                                <div class="row">

                                                    <div class="col-md-2 offset-10 view_resume" style="text-align: end;margin-bottom: 7px;">
                                                        <a href="{{ url('/course/evaluation') }}" class="btn waves-effect waves-light btn-outline-danger">Exit</a>
                                                        <button type="submit" class="btn waves-effect waves-light btn-outline-info">Apply
                                                            Changes</button>
                                                    </div>
                                                </div>

                                                <div class="table-responsive mt-3">
                                                    <table class="table color-table primary-table">
                                                        <thead>
                                                        <tr>
                                                            <th>S.No</th>
                                                            <th>Evaluation Parameter</th>
                                                            <th>Your Answer</th>
                                                        </tr>
                                                        </thead>
                                                        <tbody>
                                                        @php
                                                            $sno=0;
                                                            $i = 2;
                                                        @endphp
                                                        @foreach ($course_eva_data as $key => $val)
                                                            <tr>
                                                                <input type="hidden" name="rec_id[{{ $key }}]"
                                                                       value="{{ $val->id }}">
                                                                <input type="hidden" name="studentId[{{ $key }}]"
                                                                       value="{{ $val->student_id }}">
                                                                <td>
                                                                    {{ ++$sno }}</td>
                                                                <td style="color:{{ $val->the_color }}">
                                                                    <div class="bestSellerRgt">{{ $val->category }}</div>
                                                                    <br>
                                                                    {{ $val->parameter }}
                                                                </td>
                                                                @if ($val->type=="Radio Button")
                                                                    <td>
                                                                        <label
                                                                            class="btn btn-secondary border-0 text-info font-weight-medium {{ isset($val->given_answer) ? ($val->given_answer == 5 ? 'active' : '') : '' }}">
                                                                            <div class="form-check">
                                                                                <input type="radio"
                                                                                       id="answer{{ $key }}{{ ++$i }}"
                                                                                       name="answer[{{ $key }}]"
                                                                                       class="with-gap material-inputs radio-col-red form-check-input"
                                                                                       value="5"
                                                                                    {{ isset($val->given_answer) ? ($val->given_answer == 5 ? 'checked' : '') : '' }}>
                                                                                <label class="form-check-label"
                                                                                       for="answer{{ $key }}{{ $i }}"><span
                                                                                        class="d-none d-md-none">3</span><span
                                                                                        class="d-md-block">Strongly Agree</span></label>
                                                                            </div>
                                                                        </label>
                                                                        <br>
                                                                        <label
                                                                            class="btn btn-secondary border-0 text-info font-weight-medium {{ isset($val->given_answer) ? ($val->given_answer == 4 ? 'active' : '') : '' }}">
                                                                            <div class="form-check">
                                                                                <input type="radio"
                                                                                       id="answer{{ $key }}{{ ++$i }}"
                                                                                       name="answer[{{ $key }}]"
                                                                                       class="with-gap material-inputs radio-col-red form-check-input"
                                                                                       value="4"
                                                                                    {{ isset($val->given_answer) ? ($val->given_answer == 4 ? 'checked' : '') : '' }}>
                                                                                <label class="form-check-label"
                                                                                       for="answer{{ $key }}{{ $i }}"><span
                                                                                        class="d-none d-md-none">3</span><span
                                                                                        class="d-md-block">Agree</span></label>
                                                                            </div>
                                                                        </label>
                                                                        <br>
                                                                        <label
                                                                            class="btn btn-secondary border-0 text-info font-weight-medium {{ isset($val->given_answer) ? ($val->given_answer == 3 ? 'active' : '') : '' }}">
                                                                            <div class="form-check">
                                                                                <input type="radio"
                                                                                       id="answer{{ $key }}{{ ++$i }}"
                                                                                       name="answer[{{ $key }}]"
                                                                                       class="with-gap material-inputs radio-col-red form-check-input"
                                                                                       value="3"
                                                                                    {{ isset($val->given_answer) ? ($val->given_answer == 3 ? 'checked' : '') : '' }}>
                                                                                <label class="form-check-label"
                                                                                       for="answer{{ $key }}{{ $i }}"><span
                                                                                        class="d-none d-md-none">3</span><span
                                                                                        class="d-md-block">Uncertain</span></label>
                                                                            </div>
                                                                        </label>
                                                                        <br>
                                                                        <label
                                                                            class="btn btn-secondary border-0 text-info font-weight-medium {{ isset($val->given_answer) ? ($val->given_answer == 2 ? 'active' : '') : '' }}">
                                                                            <div class="form-check">
                                                                                <input type="radio"
                                                                                       id="answer{{ $key }}{{ ++$i }}"
                                                                                       name="answer[{{ $key }}]"
                                                                                       class="with-gap material-inputs radio-col-red form-check-input"
                                                                                       value="2"
                                                                                    {{ isset($val->given_answer) ? ($val->given_answer == 2 ? 'checked' : '') : '' }}>
                                                                                <label class="form-check-label"
                                                                                       for="answer{{ $key }}{{ $i }}"><span
                                                                                        class="d-none d-md-none">3</span><span
                                                                                        class="d-md-block">Disagree</span></label>
                                                                            </div>
                                                                        </label>
                                                                        <br>
                                                                        <label style="width: 171px;"
                                                                               class="btn btn-secondary border-0 text-info font-weight-medium {{ isset($val->given_answer) ? ($val->given_answer == 1 ? 'active' : '') : '' }}">
                                                                            <div class="form-check">
                                                                                <input type="radio"
                                                                                       id="answer{{ $key }}{{ ++$i }}"
                                                                                       name="answer[{{ $key }}]"
                                                                                       class="with-gap material-inputs radio-col-red form-check-input"
                                                                                       value="1"
                                                                                    {{ isset($val->given_answer) ? ($val->given_answer == 1 ? 'checked' : '') : '' }}>
                                                                                <label class="form-check-label"
                                                                                       for="answer{{ $key }}{{ $i }}"><span
                                                                                        class="d-none d-md-none">3</span><span
                                                                                        class="d-md-block">Strongly Disagree</span></label>
                                                                            </div>
                                                                        </label>
                                                                    </td>
                                                                @else

                                                                    <td>
                                                        <textarea name="given_answer_box[{{ $key }}]" class="form-control" style="border: 1px solid #bec3c8;" placeholder="Enter your comments" rows="5" maxlength="250">
                                                            {{ isset($val->given_answer_box) ? $val->given_answer_box : '' }}
                                                        </textarea>

                                                                    </td>

                                                                @endif
                                                            </tr>
                                                        @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </form>--}}
{{--                                        @else--}}
{{--                                            <form method="POST" action="{{route('college_course_evaluation_form_store')}}">--}}
                                                @csrf


                                                <div class="table-responsive mt-3">
                                                    <table class="table color-table primary-table">
                                                        <thead>
                                                        <tr>
                                                            <th>S.No</th>
                                                            <th>Evaluation Parameter</th>
                                                            <th>Your Answer</th>
                                                        </tr>
                                                        </thead>
                                                        <tbody>
                                                        <input type="hidden" id="subject_id" name="subject_id">
                                                        @php
                                                            $sno=0;
                                                            $i = 2;
                                                        @endphp
                                                        @foreach ($course_eva_data as $key => $val)

                                                            <input type="hidden" name="course_id[{{ $key }}]"
                                                                   value="{{ isset($course_id) ? $course_id : '' }}">

                                                            <input type="hidden" name="type[{{ $key }}]"
                                                                   value="{{ isset($val->type) ? $val->type : '' }}">

                                                            <input type="hidden" name="course_title[{{ $key }}]"
                                                                   value="{{ isset($course_title) ? $course_title : '' }}">

                                                            <input type="hidden" name="emp_id[{{ $key }}]"
                                                                   value="{{ isset($emp_id) ? $emp_id : '' }}">

                                                            <input type="hidden" name="offer_no[{{ $key }}]"
                                                                   value="{{ isset($offer_no) ? $offer_no : '' }}">

                                                            <input type="hidden" name="offer_id[{{ $key }}]"
                                                                   value="{{ isset($offer_id) ? $offer_id : '' }}">


                                                            <input type="hidden" name="category[{{ $key }}]"
                                                                   value="{{ $val->category }}">
                                                            <input type="hidden" name="category_sno[{{ $key }}]"
                                                                   value="{{ $val->category_sno }}">
                                                            <input type="hidden" name="parameter_sno[{{ $key }}]"
                                                                   value="{{ $val->parameter_sno }}">
                                                            <input type="hidden" name="parameter_id[{{ $key }}]"
                                                                   value="{{ $val->parameter_id }}">
                                                            <input type="hidden" name="parameter[{{ $key }}]"
                                                                   value="{{ $val->parameter }}">

                                                            <tr>
                                                                <td>{{ ++$sno }}</td>
                                                                <td style="color: red;">
                                                                    <div class="bestSellerRgt">{{ $val->category }}</div>
                                                                    <br>
                                                                    {{ $val->parameter }}</td>
                                                                @if ($val->type=="Radio Button")
                                                                    <td>
                                                                        <label
                                                                            class="btn btn-secondary border-0 text-info font-weight-medium">
                                                                            <div class="form-check">
                                                                                <input type="radio"
                                                                                       id="answer{{ $key }}{{ ++$i }}"
                                                                                       name="answer[{{ $key }}]"
                                                                                       class="with-gap material-inputs radio-col-red form-check-input"
                                                                                       value="5" required>
                                                                                <label class="form-check-label"
                                                                                       for="answer{{ $key }}{{ $i }}"><span
                                                                                        class="d-none d-md-none">3</span><span
                                                                                        class="d-md-block">Strongly Agree</span></label>
                                                                            </div>
                                                                        </label>
                                                                        <br>
                                                                        <label
                                                                            class="btn btn-secondary border-0 text-info font-weight-medium">
                                                                            <div class="form-check">
                                                                                <input type="radio"
                                                                                       id="answer{{ $key }}{{ ++$i }}"
                                                                                       name="answer[{{ $key }}]"
                                                                                       class="with-gap material-inputs radio-col-red form-check-input"
                                                                                       value="4">
                                                                                <label class="form-check-label"
                                                                                       for="answer{{ $key }}{{ $i }}"><span
                                                                                        class="d-none d-md-none">3</span><span
                                                                                        class="d-md-block">Agree</span></label>
                                                                            </div>
                                                                        </label>
                                                                        <br>
                                                                        <label
                                                                            class="btn btn-secondary border-0 text-info font-weight-medium">
                                                                            <div class="form-check">
                                                                                <input type="radio"
                                                                                       id="answer{{ $key }}{{ ++$i }}"
                                                                                       name="answer[{{ $key }}]"
                                                                                       class="with-gap material-inputs radio-col-red form-check-input"
                                                                                       value="3">
                                                                                <label class="form-check-label"
                                                                                       for="answer{{ $key }}{{ $i }}"><span
                                                                                        class="d-none d-md-none">3</span><span
                                                                                        class="d-md-block">Uncertain</span></label>
                                                                            </div>
                                                                        </label>
                                                                        <br>
                                                                        <label
                                                                            class="btn btn-secondary border-0 text-info font-weight-medium">
                                                                            <div class="form-check">
                                                                                <input type="radio"
                                                                                       id="answer{{ $key }}{{ ++$i }}"
                                                                                       name="answer[{{ $key }}]"
                                                                                       class="with-gap material-inputs radio-col-red form-check-input"
                                                                                       value="2">
                                                                                <label class="form-check-label"
                                                                                       for="answer{{ $key }}{{ $i }}"><span
                                                                                        class="d-none d-md-none">3</span><span
                                                                                        class="d-md-block">Disagree</span></label>
                                                                            </div>
                                                                        </label>
                                                                        <br>
                                                                        <label
                                                                            class="btn btn-secondary border-0 text-info font-weight-medium" style="width: 171px;">
                                                                            <div class="form-check">
                                                                                <input type="radio"
                                                                                       id="answer{{ $key }}{{ ++$i }}"
                                                                                       name="answer[{{ $key }}]"
                                                                                       class="with-gap material-inputs radio-col-red form-check-input"
                                                                                       value="1">
                                                                                <label class="form-check-label"
                                                                                       for="answer{{ $key }}{{ $i }}"><span
                                                                                        class="d-none d-md-none">3</span><span
                                                                                        class="d-md-block">Strongly Disagree</span></label>
                                                                            </div>
                                                                        </label>
                                                                    </td>
                                                                @else
                                                                    <td>
                                                                        <textarea name="given_answer_box[{{ $key }}]" class="form-control" style="border: 1px solid #bec3c8;" placeholder="Enter your comments" rows="5" maxlength="250" required></textarea>
                                                                    </td>
                                                                @endif
                                                            </tr>

                                                        @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
{{--                                            </form>--}}
{{--                                        @endif--}}
                                    </div>
                                </div>
                            </div>
                        </div>


                            <div class="row">

                                <div class="col-md-2 offset-10 view_resume" style="text-align: end;margin-bottom: 7px;">

                                    <button type="submit" class="btn waves-effect waves-light btn-outline-info">Apply
                                        Changes</button>
                                </div>
                            </div>




                        </div>


                    </div>
                </div>
    </form>
            </div>
        </div>
    </div>
@endsection

@section('script')

    <script>
        $("#subject_name").on('change',function(){
            var subId = $(this).val();
            $("#subject_id").val(subId);
        })
    </script>

@endsection
