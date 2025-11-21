@extends('layout.main')
@section('title', 'HOD Appraisal')

@section('main')
    <?php

    $userinfo = Session::get('userinfo');
    $emp_id = $userinfo->emp_id;
    $emp_name = $userinfo->emp_name;
    $emp_dept = $userinfo->department_name;
    $emp_desg = $userinfo->designation;
    $emp_project = $userinfo->project;
    $faculty = $userinfo->faculty;
    //dd($userinfo);




    //$date = \Carbon\Carbon::parse($emp->initial_joining_date);
    $now = \Carbon\Carbon::now();

    //    $diffDays = $date->diffInDays($now);
    //    $diffMonth = $date->diffInMonths($now);
    //    $diffYear = $date->diffInYears($now);
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        ?>

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">HOD Appraisal</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>

                    <li class="breadcrumb-item active">HOD Appraisal</li>

                </ol>
            </div>
        </div>
    </div>

    <div class="row">

        <div class="col-md-12">
            @if(session()->has('status'))
                <div class="alert alert-success">
                    {{ session()->get('status') }}
                </div>
            @endif

            @if(session()->has('errors'))
                <div class="alert alert-danger">
                    {{ session()->get('errors') }}
                </div>
            @endif
            <div class="card wizard-content">
                <div class="card-body" style="background: #f8f9fa;">
                    <form id="empForm" class="validation-wizard wizard-circle" action="{{route('hod-appraisal-post')}}"
                        method="post" enctype="multipart/form-data">
                        @csrf()
                        <!-- Step 1 -->
                        <h6>Part III: Assesment by Superior and Next Superior's Rating</h6>
                        <section>
                            <div class="row" style="margin-top: 1rem;">
                                <div class="col-md-3"></div>
                                <div class="col-md-6" style="text-align: center;margin-top: 1rem;">
                                    <h3><b>Competence Assesment Sheet</b><br>
                                        (To be completed by Reporting Authority)</h3>
                                </div>
                            </div>
                            <input type="text" name="ha_id" value="{{ $appraisal_emp->id }}" hidden />
                            <!-- <input style="min-width: 100px;" type="text" class="form-control" required
                                                                                                                                                                                                                                                                    name=" agreed_targets[1][target]" id="agreed_targets_1" value="" /> -->
                            <div class="row" style="margin-top: 1rem;">
                                <div class="col-md-3"></div>
                                <div class="col-md-6" style="text-align: center;margin-top: 1rem;">
                                    <h5><b>Employee Evaluated:<input type="text" required name="Employee Evaluated"
                                                class="form-control col-md-4" readonly disabled
                                                value="{{ $appraisal_emp->emp_name . '(' . $appraisal_emp->emp_id . ')' }}" /></b><br>
                                    </h5>
                                </div>
                            </div>
                            {{-- **************************GUIDELINES**************************--}}
                            <div class="table-responsive form-group col-md-12" style="margin-top: 2rem;">
                                <table border="1" class="col-md-12">
                                    <thead>
                                        <th style="text-align: center;background: #343a40;color: white;" colspan="2">
                                            Guildelines</th>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>NA = Not Applicable (See Appendix 'E')</td>
                                            <td><b>Normalized Score & Performance Grade:</b></td>
                                        </tr>
                                        <tr>
                                            <td>1 = Needs Work</td>
                                            <td>
                                                <38 &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Unsatisfactory</td>
                                        </tr>
                                        <tr>
                                            <td>2 = Marginal</td>
                                            <td>38 - 63 &nbsp;&nbsp; Borderline</td>
                                        </tr>
                                        <tr>
                                            <td>3 = Meets Requirements</td>
                                            <td>64-89 &nbsp;&nbsp;&nbsp;&nbsp; Average</td>
                                        </tr>
                                        <tr>
                                            <td>4 = Exceeds Requirements</td>
                                            <td>90 - 115 &nbsp;&nbsp; Good</td>
                                        </tr>
                                        <tr>
                                            <td>5 = Exceptional</td>
                                            <td>>115 &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Excellent </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            {{-- ************************LEADERSHIP***********************************************--}}
                            <div class="table-responsive form-group col-md-12" style="margin-top: 2rem;">
                                <table border="1" class="col-md-12">
                                    <thead>
                                        <tr>
                                            <th style="text-align: center;background: #343a40;color: white;" colspan="7">
                                                Leadership</th>
                                        </tr>
                                        <tr>
                                            <th></th>
                                            <th>NA</th>
                                            <th>(5)=Exceptional</th>
                                            <th>(4)=Exceeds Requirements</th>
                                            <th>(3)=Meets Requirements</th>
                                            <th>(2)=Marginal</th>
                                            <th>(1)=Needs Work</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <label for="flat-radio-1">Leading by example</label>
                                            </td>

                                            <td style="text-align: center;"><input type="radio" class="check v price1"
                                                    name="q1" value="0" data-radio="iradio_flat-red" checked></td>
                                            <td style="text-align: center;"><input type="radio" class="check v price1"
                                                    id="flat-radio-2" name="q1" value="5" data-radio="iradio_flat-red"></td>
                                            <td style="text-align: center;"><input type="radio" class="check v price1"
                                                    id="flat-radio-3" name="q1" value="4" data-radio="iradio_flat-red"></td>
                                            <td style="text-align: center;"><input type="radio" class="check v price1"
                                                    id="flat-radio-4" name="q1" value="3" data-radio="iradio_flat-red"></td>
                                            <td style="text-align: center;"><input type="radio" class="check v price1"
                                                    id="flat-radio-5" name="q1" value="2" data-radio="iradio_flat-red"></td>
                                            <td style="text-align: center;"><input type="radio" class="check v price1"
                                                    id="flat-radio-6" name="q1" value="1" data-radio="iradio_flat-red"></td>
                                        </tr>

                                        <tr>
                                            <td>Solution oriented</td>

                                            <td style="text-align: center;"><input type="radio" class="check v price1"
                                                    name="q2" value="0" data-radio="iradio_flat-red" checked></td>
                                            <td style="text-align: center;"><input type="radio" class="check v price1"
                                                    id="flat-radio-2" name="q2" value="5" data-radio="iradio_flat-red"></td>
                                            <td style="text-align: center;"><input type="radio" class="check v price1"
                                                    id="flat-radio-2" name="q2" value="4" data-radio="iradio_flat-red"></td>
                                            <td style="text-align: center;"><input type="radio" class="check v price1"
                                                    id="flat-radio-2" name="q2" value="3" data-radio="iradio_flat-red"></td>
                                            <td style="text-align: center;"><input type="radio" class="check v price1"
                                                    id="flat-radio-2" name="q2" value="2" data-radio="iradio_flat-red"></td>
                                            <td style="text-align: center;"><input type="radio" class="check v price1"
                                                    id="flat-radio-2" name="q2" value="1" data-radio="iradio_flat-red"></td>

                                        </tr>
                                        <tr>
                                            <td>Bringing out the best in team members</td>
                                            <td style="text-align: center;"><input type="radio" class="check" name="q3"
                                                    value="0" data-radio="iradio_flat-red" checked></td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q3" value="5" data-radio="iradio_flat-red"></td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q3" value="4" data-radio="iradio_flat-red"></td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q3" value="3" data-radio="iradio_flat-red"></td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q3" value="2" data-radio="iradio_flat-red"></td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q3" value="1" data-radio="iradio_flat-red"></td>
                                        </tr>
                                        <tr>
                                            <td>Providing necessary resources</td>

                                            <td style="text-align: center;"><input type="radio" class="check" name="q4"
                                                    value="0" data-radio="iradio_flat-red" checked></td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q4" value="5" data-radio="iradio_flat-red"></td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q4" value="4" data-radio="iradio_flat-red"></td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q4" value="3" data-radio="iradio_flat-red"></td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q4" value="2" data-radio="iradio_flat-red"></td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q4" value="1" data-radio="iradio_flat-red"></td>

                                        </tr>
                                        <tr>
                                            <td>Self_reliance</td>
                                            <td style="text-align: center;"><input type="radio" class="check" name="q5"
                                                    value="0" data-radio="iradio_flat-red" checked></td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q5" value="5" data-radio="iradio_flat-red"></td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q5" value="4" data-radio="iradio_flat-red"></td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q5" value="3" data-radio="iradio_flat-red"></td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q5" value="2" data-radio="iradio_flat-red"></td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q5" value="1" data-radio="iradio_flat-red"></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            {{--
                            *****************************PRODUCTIVITY************************************************--}}
                            <div class="table-responsive form-group col-md-12" style="margin-top: 2rem;">
                                <table border="1" class="col-md-12">
                                    <thead>
                                        <tr>
                                            <th style="text-align: center;background: #343a40;color: white;" colspan="7">
                                                Productivity</th>
                                        </tr>
                                        <tr>
                                            <th></th>
                                            <th>NA</th>
                                            <th>(5)=Exceptional</th>
                                            <th>(4)=Exceeds Requirements</th>
                                            <th>(3)=Meets Requirements</th>
                                            <th>(2)=Marginal</th>
                                            <th>(1)=Needs Work</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                        <tr>
                                            <td><label for="flat-radio-1">Task Completion</label></td>
                                            <td style="text-align: center;"><input type="radio" class="check" name="q6"
                                                    value="0" data-radio="iradio_flat-red" checked></td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q6" value="5" data-radio="iradio_flat-red"></td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q6" value="4" data-radio="iradio_flat-red"></td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q6" value="3" data-radio="iradio_flat-red"></td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q6" value="2" data-radio="iradio_flat-red"></td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q6" value="1" data-radio="iradio_flat-red"></td>
                                        </tr>
                                        <tr>
                                            <td>Efficiency</td>

                                            <td style="text-align: center;"><input type="radio" class="check" name="q7"
                                                    value="0" data-radio="iradio_flat-red" checked></td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q7" value="5" data-radio="iradio_flat-red"></td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q7" value="4" data-radio="iradio_flat-red"></td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q7" value="3" data-radio="iradio_flat-red"></td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q7" value="2" data-radio="iradio_flat-red"></td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q7" value="1" data-radio="iradio_flat-red"></td>

                                        </tr>
                                        <tr>
                                            <td>Costs Management</td>
                                            <td style="text-align: center;"><input type="radio" class="check" name="q8"
                                                    value="0" data-radio="iradio_flat-red" checked></td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q8" value="5" data-radio="iradio_flat-red"></td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q8" value="4" data-radio="iradio_flat-red"></td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q8" value="3" data-radio="iradio_flat-red"></td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q8" value="2" data-radio="iradio_flat-red"></td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q8" value="1" data-radio="iradio_flat-red"></td>
                                        </tr>
                                        <tr>
                                            <td>Realistic Target Setting</td>
                                            <td style="text-align: center;"><input type="radio" class="check" name="q9"
                                                    value="0" data-radio="iradio_flat-red" checked></td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q9" value="5" data-radio="iradio_flat-red"></td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q9" value="4" data-radio="iradio_flat-red"></td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q9" value="3" data-radio="iradio_flat-red"></td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q9" value="2" data-radio="iradio_flat-red"></td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q9" value="1" data-radio="iradio_flat-red"></td>

                                        </tr>
                                        <tr>
                                            <td>Resourcefulness</td>
                                            <td style="text-align: center;"><input type="radio" class="check" name="q10"
                                                    value="0" data-radio="iradio_flat-red" checked></td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q10" value="5" data-radio="iradio_flat-red">
                                            </td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q10" value="4" data-radio="iradio_flat-red">
                                            </td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q10" value="3" data-radio="iradio_flat-red">
                                            </td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q10" value="2" data-radio="iradio_flat-red">
                                            </td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q10" value="1" data-radio="iradio_flat-red">
                                            </td>
                                        </tr>

                                    </tbody>
                                </table>
                            </div>
                            {{--
                            *********************RELATIONSHIPS********************************************************--}}
                            <div class="table-responsive form-group col-md-12" style="margin-top: 2rem;">
                                <table border="1" class="col-md-12">
                                    <thead>
                                        <tr>
                                            <th style="text-align: center;background: #343a40;color: white;" colspan="7">
                                                Relationships</th>
                                        </tr>
                                        <tr>
                                            <th></th>
                                            <th>NA</th>
                                            <th>(5)=Exceptional</th>
                                            <th>(4)=Exceeds Requirements</th>
                                            <th>(3)=Meets Requirements</th>
                                            <th>(2)=Marginal</th>
                                            <th>(1)=Needs Work</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                        <tr>
                                            <td><label for="flat-radio-1">Professional Relationship</label></td>

                                            <td style="text-align: center;"><input type="radio" class="check" name="q11"
                                                    value="0" data-radio="iradio_flat-red" checked></td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q11" value="5" data-radio="iradio_flat-red">
                                            </td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q11" value="4" data-radio="iradio_flat-red">
                                            </td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q11" value="3" data-radio="iradio_flat-red">
                                            </td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q11" value="2" data-radio="iradio_flat-red">
                                            </td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q11" value="1" data-radio="iradio_flat-red">
                                            </td>

                                        </tr>
                                        <tr>
                                            <td>Cooperation and Tact</td>


                                            <td style="text-align: center;"><input type="radio" class="check" name="q12"
                                                    value="0" data-radio="iradio_flat-red" checked></td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q12" value="5" data-radio="iradio_flat-red">
                                            </td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q12" value="4" data-radio="iradio_flat-red">
                                            </td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q12" value="3" data-radio="iradio_flat-red">
                                            </td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q12" value="2" data-radio="iradio_flat-red">
                                            </td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q12" value="1" data-radio="iradio_flat-red">
                                            </td>


                                        </tr>
                                        <tr>
                                            <td>Ability to advise</td>

                                            <td style="text-align: center;"><input type="radio" class="check" name="q13"
                                                    value="0" data-radio="iradio_flat-red" checked></td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q13" value="5" data-radio="iradio_flat-red">
                                            </td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q13" value="4" data-radio="iradio_flat-red">
                                            </td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q13" value="3" data-radio="iradio_flat-red">
                                            </td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q13" value="2" data-radio="iradio_flat-red">
                                            </td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q13" value="1" data-radio="iradio_flat-red">
                                            </td>

                                        </tr>
                                        <tr>
                                            <td>Fostering loyalty</td>


                                            <td style="text-align: center;"><input type="radio" class="check" name="q14"
                                                    value="0" data-radio="iradio_flat-red" checked></td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q14" value="5" data-radio="iradio_flat-red">
                                            </td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q14" value="4" data-radio="iradio_flat-red">
                                            </td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q14" value="3" data-radio="iradio_flat-red">
                                            </td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q14" value="2" data-radio="iradio_flat-red">
                                            </td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q14" value="1" data-radio="iradio_flat-red">
                                            </td>

                                        </tr>
                                        <tr>
                                            <td>Attitude</td>

                                            <td style="text-align: center;"><input type="radio" class="check" name="q15"
                                                    value="0" data-radio="iradio_flat-red" checked></td>
                                            <td style="text-align: center;"> <input type="radio" class="check"
                                                    id="flat-radio-2" name="q15" value="5" data-radio="iradio_flat-red">
                                            </td>
                                            <td style="text-align: center;"> <input type="radio" class="check"
                                                    id="flat-radio-2" name="q15" value="4" data-radio="iradio_flat-red">
                                            </td>
                                            <td style="text-align: center;"> <input type="radio" class="check"
                                                    id="flat-radio-2" name="q15" value="3" data-radio="iradio_flat-red">
                                            </td>
                                            <td style="text-align: center;"> <input type="radio" class="check"
                                                    id="flat-radio-2" name="q15" value="2" data-radio="iradio_flat-red">
                                            </td>
                                            <td style="text-align: center;"> <input type="radio" class="check"
                                                    id="flat-radio-2" name="q15" value="1" data-radio="iradio_flat-red">
                                            </td>


                                        </tr>

                                    </tbody>
                                </table>
                            </div>
                            {{--
                            ***************************COMMUNICATIONS**************************************************--}}
                            <div class="table-responsive form-group col-md-12" style="margin-top: 2rem;">
                                <table border="1" class="col-md-12">
                                    <thead>
                                        <tr>
                                            <th style="text-align: center;background: #343a40;color: white;" colspan="7">
                                                Communication</th>
                                        </tr>
                                        <tr>
                                            <th></th>
                                            <th>NA</th>
                                            <th>(5)=Exceptional</th>
                                            <th>(4)=Exceeds Requirements</th>
                                            <th>(3)=Meets Requirements</th>
                                            <th>(2)=Marginal</th>
                                            <th>(1)=Needs Work</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                        <tr>
                                            <td><label for="flat-radio-1">Processing of received information</label></td>
                                            <td style="text-align: center;"><input type="radio" class="check" name="q16"
                                                    value="0" data-radio="iradio_flat-red" checked></td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q16" value="5" data-radio="iradio_flat-red">
                                            </td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q16" value="4" data-radio="iradio_flat-red">
                                            </td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q16" value="3" data-radio="iradio_flat-red">
                                            </td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q16" value="2" data-radio="iradio_flat-red">
                                            </td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q16" value="1" data-radio="iradio_flat-red">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Listening to others</td>

                                            <td style="text-align: center;"><input type="radio" class="check" name="q17"
                                                    value="0" data-radio="iradio_flat-red" checked></td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q17" value="5" data-radio="iradio_flat-red">
                                            </td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q17" value="4" data-radio="iradio_flat-red">
                                            </td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q17" value="3" data-radio="iradio_flat-red">
                                            </td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q17" value="2" data-radio="iradio_flat-red">
                                            </td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q17" value="1" data-radio="iradio_flat-red">
                                            </td>

                                        </tr>
                                        <tr>
                                            <td>Verbal and Written Skills</td>
                                            <td style="text-align: center;"><input type="radio" class="check" name="q18"
                                                    value="0" data-radio="iradio_flat-red" checked></td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q18" value="5" data-radio="iradio_flat-red">
                                            </td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q18" value="4" data-radio="iradio_flat-red">
                                            </td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q18" value="3" data-radio="iradio_flat-red">
                                            </td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q18" value="2" data-radio="iradio_flat-red">
                                            </td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q18" value="1" data-radio="iradio_flat-red">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Interpersonal Skills</td>

                                            <td style="text-align: center;"><input type="radio" class="check" name="q19"
                                                    value="0" data-radio="iradio_flat-red" checked></td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q19" value="5" data-radio="iradio_flat-red">
                                            </td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q19" value="4" data-radio="iradio_flat-red">
                                            </td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q19" value="3" data-radio="iradio_flat-red">
                                            </td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q19" value="2" data-radio="iradio_flat-red">
                                            </td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q19" value="1" data-radio="iradio_flat-red">
                                            </td>

                                        </tr>
                                        <tr>

                                            <td>Telephone and E-mail etiquette</td>
                                            <td style="text-align: center;"><input type="radio" class="check" name="q20"
                                                    value="0" data-radio="iradio_flat-red" checked></td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q20" value="5" data-radio="iradio_flat-red">
                                            </td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q20" value="4" data-radio="iradio_flat-red">
                                            </td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q20" value="3" data-radio="iradio_flat-red">
                                            </td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q20" value="2" data-radio="iradio_flat-red">
                                            </td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q20" value="1" data-radio="iradio_flat-red">
                                            </td>

                                        </tr>

                                    </tbody>
                                </table>
                            </div>
                            {{-- ***************************PERSONAL
                            DEVELOPMENT****************************************************--}}
                            <div class="table-responsive form-group col-md-12" style="margin-top: 2rem;">
                                <table border="1" class="col-md-12">
                                    <thead>
                                        <tr>
                                            <th style="text-align: center;background: #343a40;color: white;" colspan="7">
                                                Personal Development</th>
                                        </tr>
                                        <tr>
                                            <th></th>
                                            <th>NA</th>
                                            <th>(5)=Exceptional</th>
                                            <th>(4)=Exceeds Requirements</th>
                                            <th>(3)=Meets Requirements</th>
                                            <th>(2)=Marginal</th>
                                            <th>(1)=Needs Work</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                        <tr>
                                            <td><label for="flat-radio-1">Professional Ability</label></td>
                                            <td style="text-align: center;"><input type="radio" class="check" name="q21"
                                                    value="0" data-radio="iradio_flat-red" checked></td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q21" value="5" data-radio="iradio_flat-red">
                                            </td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q21" value="4" data-radio="iradio_flat-red">
                                            </td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q21" value="3" data-radio="iradio_flat-red">
                                            </td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q21" value="2" data-radio="iradio_flat-red">
                                            </td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q21" value="1" data-radio="iradio_flat-red">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Personal Attributes</td>

                                            <td style="text-align: center;"><input type="radio" class="check" name="q22"
                                                    value="0" data-radio="iradio_flat-red" checked></td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q22" value="5" data-radio="iradio_flat-red">
                                            </td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q22" value="4" data-radio="iradio_flat-red">
                                            </td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q22" value="3" data-radio="iradio_flat-red">
                                            </td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q22" value="2" data-radio="iradio_flat-red">
                                            </td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q22" value="1" data-radio="iradio_flat-red">
                                            </td>

                                        </tr>
                                        <tr>
                                            <td>Integrity</td>
                                            <td style="text-align: center;"><input type="radio" class="check" name="q23"
                                                    value="0" data-radio="iradio_flat-red" checked></td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q23" value="5" data-radio="iradio_flat-red">
                                            </td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q23" value="4" data-radio="iradio_flat-red">
                                            </td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q23" value="3" data-radio="iradio_flat-red">
                                            </td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q23" value="2" data-radio="iradio_flat-red">
                                            </td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q23" value="1" data-radio="iradio_flat-red">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Discipline</td>

                                            <td style="text-align: center;"><input type="radio" class="check" name="q24"
                                                    value="0" data-radio="iradio_flat-red" checked></td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q24" value="5" data-radio="iradio_flat-red">
                                            </td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q24" value="4" data-radio="iradio_flat-red">
                                            </td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q24" value="3" data-radio="iradio_flat-red">
                                            </td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q24" value="2" data-radio="iradio_flat-red">
                                            </td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q24" value="1" data-radio="iradio_flat-red">
                                            </td>

                                        </tr>
                                        <tr>

                                            <td>Self-development</td>
                                            <td style="text-align: center;"><input type="radio" class="check" name="q25"
                                                    value="0" data-radio="iradio_flat-red" checked></td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q25" value="5" data-radio="iradio_flat-red">
                                            </td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q25" value="4" data-radio="iradio_flat-red">
                                            </td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q25" value="3" data-radio="iradio_flat-red">
                                            </td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q25" value="2" data-radio="iradio_flat-red">
                                            </td>
                                            <td style="text-align: center;"><input type="radio" class="check"
                                                    id="flat-radio-2" name="q25" value="1" data-radio="iradio_flat-red">
                                            </td>

                                        </tr>

                                    </tbody>
                                </table>
                            </div>

                            <div class="table-responsive form-group col-md-12" style="margin-top: 2rem;">
                                <table>
                                    <thead></thead>
                                    <tbody>
                                        {{-- <tr>--}}
                                            {{-- <td>Sub-Totals:</td>--}}
                                            {{-- <td><input type="text" class="form-control"></td>--}}
                                            {{-- <td><input type="text" class="form-control"></td>--}}
                                            {{-- <td><input type="text" class="form-control"></td>--}}
                                            {{-- <td><input type="text" class="form-control"></td>--}}
                                            {{-- <td><input type="text" class="form-control"></td>--}}
                                            {{-- </tr>--}}
                                        <tr>
                                            <div class="form-group col-md-12 ">
                                                <td><label>Grand Total</label>
                                                    <input type="text" required name="grand_totals" readonly
                                                        class="form-control col-md-4 grandTotal">
                                                    <label>out of</label>
                                                    <input type="text" required readonly name="out_of" value=125
                                                        class="form-control col-md-4">
                                                    <label>(No. of applicable components/factors X 5)</label>
                                                </td>
                                            </div>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="form-group col-md-12 "><label>Normalized Score</label>
                                                    <input type="text" required name="normalized_scores" readonly
                                                        class="form-control col-md-4">
                                                    <label>out of 125</label>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </section>
                        <!-- Step 2 -->
                        <h6>Appraisal</h6>
                        <section>
                            <div class="row">
                                <p>Personality and Character Traits: (Analysis by the Reporting Authority) *</p>
                                <textarea style="margin-top: 1rem;" rows="7" cols="200" required
                                    name="personality_traits"></textarea>
                            </div>

                            <div class="row">
                                <div class="table-responsive form-group col-md-12" style="margin-top: 2rem;">
                                    <table border="1" class="col-md-12">
                                        <thead>
                                            <th style="text-align: center;background: #343a40;color: white;" colspan="3">
                                                Performance Pen Picture
                                                (for deployment(s) during reporting period) y the reporting authority</th>
                                        </thead>
                                        <tbody>
                                            <tr style="text-align: center;">
                                                <td>Performance Exceeds Expectations</td>
                                                <td>Performance up to Expectations</td>
                                                <td>Performance below Expectations</td>
                                            </tr>
                                            <tr style="text-align: center;">
                                                <td><input type="radio" required class="check" id="flat-radio-2"
                                                        name="performance_pen_picture" value="exceeds"
                                                        data-radio="iradio_flat-red" checked></td>
                                                <td><input type="radio" class="check" id="flat-radio-2"
                                                        name="performance_pen_picture" value="upto"
                                                        data-radio="iradio_flat-red"></td>
                                                <td><input type="radio" class="check" id="flat-radio-2"
                                                        name="performance_pen_picture" value="below"
                                                        data-radio="iradio_flat-red"></td>
                                            </tr>

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="table-responsive form-group col-md-12" style="margin-top: 2rem;">


                                <table id="tblSaleInvoice3" class="table table-striped table-bordered table-sm "
                                    style="text-align: center;">
                                    <thead>
                                        <tr align="center">
                                            <td style="width: 3px;"><a id="btnAddGrid3" title="Add"
                                                    class="btn btn-xs btn-success" href="javascript:void(0);">Add</a></td>

                                            <td>
                                                <!-- <div class="form-group col-md-6"></div> -->
                                                Agreed Targets for the next year
                                            </td>
                                            <td>Target Completion Date</td>

                                            <td style="width: 3px;"><a id="btnAddGrid3" title="Add"
                                                    class="btn btn-xs btn-success" href="javascript:void(0);">
                                                    Add</a></td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr id="grid_row_1" data-row_id="1">
                                            <td>
                                                <!-- <a onclick="removeRow3(this);" title="Remove" style="height:30px"
                                                                                                                                                class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a> -->
                                            </td>

                                            <td>
                                                <input style="min-width: 100px;" type="text" class="form-control" required
                                                    name=" agreed_targets[1][target]" id="agreed_targets_1" value="" />
                                            </td>
                                            <td>
                                                <input style="min-width: 100px;" type="date" required class="form-control"
                                                    name="agreed_targets[1][target_dates]" id="target_dates_1" value="" />
                                            </td>

                                            <td>
                                                <!-- <a onclick="removeRow3(this);" title="Remove" style="height:30px"
                                                                                                                                                class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a> -->

                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="row">
                                <div class="table-responsive form-group col-md-12" style="margin-top: 2rem;">
                                    <table border="1" class="col-md-12">
                                        <thead>
                                            {{-- <th style="text-align: center;background: #343a40;color: white;"
                                                colspan="3">Perfromance Pen Picture--}}
                                                {{-- (for deployment(s) during reporting period) y the reporting authority
                                            </th>--}}
                                        </thead>
                                        <tbody>
                                            {{-- <tr style="text-align: center;">--}}
                                                {{-- <td>Performance Exceeds Expectations</td>--}}
                                                {{-- <td>Performance up to Expectations</td>--}}
                                                {{-- <td>Performance below Expectations</td>--}}
                                                {{-- </tr>--}}
                                            {{-- <tr style="text-align: center;">--}}
                                                <td>
                                                    <ol>
                                                        <li> To be completed by the Reporting Authority
                                                        </li>
                                                        <li> Mention the performance evidence where employee exceptionally
                                                            well
                                                        </li>
                                                        <li> Identify the areas where employee could not deliver as per
                                                            expectations
                                                        </li>
                                                        <li> The goals and target dates must be agreed with the employee
                                                            incorporating employee feedback and comfort.
                                                        </li>
                                                        <li> Targets are to be SMART:S=Specific, M=Measurable,
                                                            A=Achievable,R=Realistic,T=Time Bound
                                                        </li>
                                                    </ol>
                                                    {{--
                                            </tr>--}}
                                            </td>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <hr style="opacity:100%;color: black;">
                            <div class="row">
                                <div class="form-group col-md-8">
                                    <label>Final Performance Grade:</label>
                                    <input type="text" name="performance_grade" readonly class="form-control col-md-4">
                                </div>
                            </div>

                            <div class="row">
                                <div class="table-responsive form-group col-md-12" style="margin-top: 2rem;">
                                    <table border="1" class="col-md-12">
                                        <tbody>
                                            <tr style="text-align: center;">
                                                <td>Fit for Promotion</td>
                                                <td>Recently Promoted</td>
                                                <td>Not Yet Fit for Promotion but likely to become fit in due course of time
                                                </td>
                                                <td>Further Promotion not possible, has reached ceiling</td>
                                            </tr>
                                            <tr style="text-align: center;">
                                                <td><input type="radio" required class="check" id="flat-radio-2"
                                                        name="promotion_criteria" value="fit_pro"
                                                        data-radio="iradio_flat-red" checked>
                                                </td>
                                                <td><input type="radio" class="check" id="flat-radio-2"
                                                        name="promotion_criteria" value="recently_pro"
                                                        data-radio="iradio_flat-red"></td>
                                                <td><input type="radio" class="check" id="flat-radio-2"
                                                        name="promotion_criteria" value="not_yet"
                                                        data-radio="iradio_flat-red"></td>
                                                <td><input type="radio" class="check" id="flat-radio-2"
                                                        name="promotion_criteria" value="not_possible"
                                                        data-radio="iradio_flat-red"></td>
                                            </tr>

                                        </tbody>
                                    </table>
                                </div>
                            </div>


                            <div class="row">
                                <div class="form-group col-md-8">
                                    <label>Recommendations for Awards/Rewards/Further Action *</label>
                                    {{-- <input type="text" class="form-control col-md-4">--}}
                                    <textarea rows="5" maxlength="255" required name="recommendations_for"
                                        cols="200"></textarea>
                                </div>
                            </div>
                            <div class="row">
                                <p>Certified that employee has been briefed about his/her overall performance (Strengths and
                                    Areas of Improvement) </p>
                            </div>
                            <div class="row">
                                <p><b>Reporting Authority</b></p>
                            </div>
                            <div class="row">
                                <div class="form-group col-md-8">
                                    <label>Name:</label>
                                    <input type="text" required name="reporting_authority" class="form-control col-md-4"
                                        readonly value="{{ $emp_name  }}">
                                </div>
                            </div>
                            <!-- <div class="row">
                                                                                                                                                                                                                                <div class="form-group col-md-8">
                                                                                                                                                                                                                                    <label>Name:</label> -->
                            <input type="text" required hidden name="reporting_authority_id" class="form-control col-md-4"
                                readonly value="{{ $emp_id  }}">
                            <!-- </div>
                                                                                                                                                                                                                            </div> -->
                            <div class="row">
                                <div class="form-group col-md-8">
                                    <label>Designation:</label>
                                    <input type="text" required name="reporting_authority_desig"
                                        class="form-control col-md-4" readonly value="{{ $emp_desg }}">
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-md-4">
                                    <label>Date:</label>
                                    <input type="date" readonly name="emp_date" class="form-control col-md-4 "
                                        value="{{date('Y-m-d', time())}}">
                                </div>
                            </div>
                        </section>

                    </form>
                </div>
            </div>
        </div>

    </div>


@endsection


@section('script')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="{{ asset('public/assets/node_modules/wizard/jquery.steps.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/wizard/jquery.validate.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/sweetalert2/dist/sweetalert2.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/dropify/dist/js/dropify.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/tinymce/tinymce.min.js') }}"></script>

    <script>
        $(document).ready(function () {
            function calculateTotals() {
                let total = 0;
                let applicableComponents = 0;
                $('input[type=radio]:checked').each(function () {
                    const value = parseFloat($(this).val()) || 0;

                    total += value;
                    if (value > 0) applicableComponents++;
                });


                const outOf = applicableComponents * 5;


                $('input[name="grand_totals"]').val(total);
                // $('input[name="out_of"]').val(outOf);


                let normalizedScore = 0;
                if (outOf > 0) {
                    normalizedScore = (total / 125) * 125;
                    normalizedScore = Math.round(normalizedScore * 100) / 100;
                }
                $('input[name="normalized_scores"]').val(normalizedScore);
                let performanceGrade = '';
                if (normalizedScore < 38) {
                    performanceGrade = 'Unsatisfactory';
                } else if (normalizedScore <= 63) {
                    performanceGrade = 'Borderline';
                } else if (normalizedScore <= 89) {
                    performanceGrade = 'Average';
                } else if (normalizedScore <= 115) {
                    performanceGrade = 'Good';
                } else {
                    performanceGrade = 'Excellent';
                }
                $('input[name="performance_grade"]').val(performanceGrade);
            }


            $('input[type=radio]').change(calculateTotals);


            calculateTotals();
        });
    </script>
    <script>

        var form = $(".validation-wizard").show();

        $(".validation-wizard").steps({
            headerTag: "h6",
            bodyTag: "section",
            transitionEffect: "fade",
            titleTemplate: '<span class="step">#index#</span> #title#',
            enableAllSteps: 'true',
            labels: {
                finish: "Submit"
            },
            // onStepChanging: function (event, currentIndex, newIndex) {
            //     return currentIndex > newIndex || !(3 === newIndex && Number($("#age-2").val()) < 18) && (
            //         currentIndex < newIndex && (form.find(".body:eq(" + newIndex + ") label.error")
            //             .remove(), form.find(".body:eq(" + newIndex + ") .error").removeClass("error")), form
            //                 .validate().settings.ignore = ":disabled,:hidden", form.valid())
            // },
            onStepChanging: function (event, currentIndex, newIndex) {
                // Allow going back without checks
                if (currentIndex > newIndex) {
                    return true;
                }

                // Prevent moving to step 3 if age < 18
                if (newIndex === 3 && Number($("#age-2").val()) < 18) {
                    return false;
                }

                // Remove previous errors in the new step
                form.find(".body:eq(" + newIndex + ") label.error").remove();
                form.find(".body:eq(" + newIndex + ") .error").removeClass("error");

                // Check if any radio button group has a selected value of 0
                //var isZeroSelected = false;

                //form.find('.body:eq(' + currentIndex + ') input[type="radio"]:checked').each(function () {
                //  if ($(this).val() == "0") {
                //    isZeroSelected = true;
                //  return false; // break loop
                //}
                //});

                //if (isZeroSelected) {
                //  alert("Please make sure no option with value 0 is selected.");
                //  return false;
                //}

                // Validate form ignoring disabled and hidden fields
                form.validate().settings.ignore = ":disabled,:hidden";
                return form.valid();
            },
            onFinishing: function (event, currentIndex) {
                return form.validate().settings.ignore = ":disabled", form.valid()
            },
            onFinished: function (event, currentIndex) {
                $("#empForm").submit();
            }
        }), $(".validation-wizard").validate({
            ignore: "input[type=hidden]",
            errorClass: "text-danger",
            successClass: "text-success",
            highlight: function (element, errorClass) {
                $(element).removeClass(errorClass)
            },
            unhighlight: function (element, errorClass) {
                $(element).removeClass(errorClass)
            },
            errorPlacement: function (error, element) {
                error.insertAfter(element)
            },
            rules: {
                email: {
                    email: !0
                }
            }
        });


        $(document).ready(function () {

            if ($("#mymce").length > 0) {
                tinymce.init({
                    selector: "textarea#mymce",
                    theme: "modern",
                    height: 300,
                    plugins: [
                        "advlist autolink link image lists charmap print preview hr anchor pagebreak spellchecker",
                        "searchreplace wordcount visualblocks visualchars code fullscreen insertdatetime media nonbreaking",
                        "save table contextmenu directionality emoticons template paste textcolor"
                    ],
                    toolbar: "insertfile undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | l      ink image | print preview media fullpage | forecolor backcolor emoticons",

                });
            }
        });
    </script>
    <script>



    </script>
    {{--****************************************************************--}}
    <script>
        var $grid_row = size = jQuery('#tbl_posts1 >tbody >tr').length + 2;


        $(document).on('click', '#btnAddGrid1', function () {
            $html = '';
            $html += '<tr id="grid_row_' + $grid_row + '" data-row_id="' + $grid_row + '">';
            $html += '<td><a onclick="removeRow(this);" title="Remove" class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a></td>';
            $html += '</td>';
            $html += '<td>';
            $html += '<input style="min-width: 100px;" required type="text" class="form-control" name="target[' + $grid_row + '][targets]" id="targets_' + $grid_row + '" value="" />';
            $html += '</td>';
            $html += '<td>';
            $html += '<input style="min-width: 100px;" required  type="date" class="form-control" name="target[' + $grid_row + '][completion]" id="completion_' + $grid_row + '" value="" />';
            $html += '</td>';
            $html += '<td>';
            $html += '<input type="text" style="min-width: 300px;" required class="form-control" name="target[' + $grid_row + '][strength]" id="strength_' + $grid_row + '"/>';
            $html += '</td>';
            $html += '<td>';
            $html += '<input  style="min-width: 100px;" required type="text" class="form-control" name="target[' + $grid_row + '][imrovement]" id="imrovement_' + $grid_row + '" value="" />';
            $html += '</td>';
            $html += '<td>';
            $html += '<input  style="min-width: 100px;" required type="text" class="form-control" name="target[' + $grid_row + '][commitment]" id="commitment_' + $grid_row + '" value="" />';
            $html += '</td>';
            $html += '<td>';
            $html += '<input  style="min-width: 100px;" required type="text" class="form-control " name="target[' + $grid_row + '][training]" id="training_' + $grid_row + '" value="" />';
            $html += '</td>';
            $html += '<td><a onclick="removeRow(this);" title="Remove" class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a></td>';
            $html += '</tr>';

            $('#tblSaleInvoice1 tbody').append($html);
            setFieldFormat();
            $('#student_work1_' + $grid_row).select2({ width: 'resolve' });
            $grid_row++;
        });

        function removeRow($obj) {
            //console.log($obj);
            var $row_id = $($obj).parent().parent().data('row_id');
            $('#grid_row_' + $row_id).remove();
            // calculateTotal();
        }



        var $grid_row2 = size = jQuery('#tbl_posts1 >tbody >tr').length + 2;
        $(document).on('click', '#btnAddGrid2', function () {
            $html = '';
            $html += '<tr id="grid_row2_' + $grid_row2 + '" data-row_id="' + $grid_row2 + '">';
            $html += '<td><a onclick="removeRow1(this);" title="Remove" class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a></td>';
            $html += '</td>';
            $html += '<td>';
            $html += '<input style="min-width: 100px;" required type="text" class="form-control" name="job[' + $grid_row2 + '][description]" id="description_' + $grid_row2 + '" value="" />';
            $html += '</td>';
            $html += '<td><a onclick="removeRow1(this);" title="Remove" class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a></td>';
            $html += '</tr>';

            $html += '</tr>';

            $('#tblSaleInvoice2 tbody').append($html);
            setFieldFormat();
            $('#student_work1_' + $grid_row2).select2({ width: 'resolve' });
            $grid_row2++;
        });
        function removeRow1($obj) {
            // console.log($obj);
            var $row_id = $($obj).parent().parent().data('row_id');
            $('#grid_row2_' + $row_id).remove();
            // calculateTotal();
        }




        var $grid_row3 = size = jQuery('#tbl_posts1 >tbody >tr').length + 2;
        $(document).on('click', '#btnAddGrid3', function () {
            $html = '';
            $html += '<tr id="grid_row2_' + $grid_row2 + '" data-row_id="' + $grid_row2 + '">';
            $html += '<td><a onclick="removeRow1(this);" title="Remove" class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a></td>';
            $html += '</td>';
            $html += '<td>';
            $html += '<input style="min-width: 100px;" required type="text" class="form-control" name="agreed_targets[' + $grid_row3 + '][target]" id="description_' + $grid_row3 + '" value="" />';
            $html += '</td>';

            $html += '<td>';
            $html += '<input style="min-width: 100px;" required type="date" class="form-control" name="agreed_targets[' + $grid_row3 + '][target_dates]" id="description_' + $grid_row3 + '" value="" />';
            $html += '</td>';
            $html += '<td><a onclick="removeRow1(this);" title="Remove" class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a></td>';
            $html += '</tr>';

            $html += '</tr>';

            $('#tblSaleInvoice3 tbody').append($html);
            setFieldFormat();
            $('#student_work1_' + $grid_row2).select2({ width: 'resolve' });
            $grid_row2++;
        });
        function removeRow3($obj) {
            // console.log($obj);
            var $row_id = $($obj).parent().parent().data('row_id');
            $('#grid_row3_' + $row_id).remove();
            // calculateTotal();
        }






        $(document).ready(function () {

            /* Assign click handler inside document.ready: */
            $(".v").click(function () {

                //alert($(this).val());

                /* Cache selectors that are used over and over: */
                var $this = $(this);

                var $grandTotalContainer = parseInt($(".grandTotal"));

                /* Call parseInt with radix parameter: */
                var grandTotal = parseInt($grandTotalContainer.val());
                var price = parseInt($this.val())
                alert(price);
                var siblingAmounts = 0;
                var name = $this.attr("name");

                /* Find prices of items in the same "group": */
                $("input[name='" + name + "']")
                    .each(function () {
                        siblingAmounts += parseInt(price);
                    });

                $this.toggleClass("active");
                $("input[name='" + name + "']").not($this).removeClass("active");

                if ($this.hasClass("active")) {
                    grandTotal -= parseInt(siblingAmounts);
                    grandTotal += parseInt(price);
                }
                else {
                    grandTotal -= parseInt(price);
                }
                $grandTotalContainer.val(grandTotal);
            });
        });




    </script>
    <script>
        $('#yourFormId').on('submit', function (e) {
            var selectedValue = $('input[name="q1"]:checked').val();

            if (selectedValue == "0") {
                e.preventDefault(); // stop form submission
                alert("Please select a value between 1 and 5 for 'Leading by example'.");
            }
        });
    </script>
@endsection