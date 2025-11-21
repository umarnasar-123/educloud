@extends('layout.main')
@section('title','Teaching HOD Appraisal')

@section('main')
    <?php

    $userinfo = Session::get('userinfo');
    $emp_id = $userinfo->emp_id;
    $emp_name = $userinfo->emp_name;
    $emp_dept = $userinfo->department_name;
    $emp_desg = $userinfo->designation;
    $emp_project = $userinfo->project;
    $faculty=$userinfo->faculty;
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
                    <form id="empForm" class="validation-wizard wizard-circle" action="{{route('oric-new-submission-post')}}" method="post" enctype="multipart/form-data">
                        <!-- Step 1 -->
                        @csrf()

                        <input type="hidden"  value="{{$emp_id}}" name="emp_id">
                        <h6>Part VI: Targets for the Next Year</h6>
                        <section>
                            <div class="container-fluid">
                                <h3 style="text-align: center;margin-top:2rem;font-style: italic;"><b>Part VI: Targets for the Next Year</b></h3>
                                <center style="margin-top: 1rem;">(To be filled-in by the faculty)</center>

                                {{--                             **************************************************************************--}}
                                <br>
                                <label><b>1. &nbsp; Targets</b></label>
                                <div class="table-responsive form-group col-md-12" style="margin-top: 2rem;">


                                    <table id="tblSaleInvoice" class="table table-striped table-bordered table-sm "
                                           style="text-align: center;">
                                        <thead>
                                        <tr>
                                            <th></th>
                                            <th><b>Targets</b></th>
                                            <th><b>Target Domain</b>(Teaching, Reasearch, Professional Services)</th>
                                            <th><b>Expected Completion Date</b></th>
{{--                                            <th></th>--}}
                                            <th><b>Target Weightage</b></th>

                                        </tr>
                                        <tr align="center">
                                            <td style="width: 3px;"><a id="btnAddGrid" title="Add"
                                                                       class="btn btn-xs btn-success"
                                                                       href="javascript:void(0);">Add</a></td>
                                            <td style="width: 120px;background-color: black;color: white;">1</td>
                                            <td style="width: 300px;background-color: black;color: white;">2</td>
                                            <td style="width: 120px;background-color: black;color: white;">3</td>
                                            <td style="width: 120px;background-color: black;color: white;">4</td>

                                            <td style="width: 3px;"><a id="btnAddGrid" title="Add"
                                                                       class="btn btn-xs btn-success" href="javascript:void(0);">
                                                    Add</a></td>
                                        </tr>

                                        </thead>
                                        <tbody>
                                        <tr id="grid_row_1" data-row_id="1">
                                            <td>
                                                <a onclick="removeRow(this);" title="Remove" style="height:30px"
                                                   class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a>
                                                {{--                                                                                     <a id="btnAddGrid" title="Add" style="height:30px" class="btn btn-xs btn-success" href="javascript:void(0);"><i data-feather="plus"></i></a> --}}
                                            </td>
                                            <td>
                                                <input style="min-width: 100px;" type="text"
                                                       class="form-control fpDecimal"
                                                       name="student_detail[1][targets]"
                                                       id="targets_1" value=""/>
                                            </td>
                                            <td>
                                                <input style="min-width: 300px;" type="text" class="form-control "
                                                       name="student_detail[1][target_domain]"
                                                       id="target-domain_1" pattern="[a-zA-Z'-'\s]*"/>
                                            </td>
                                            <td>
                                                <input style="min-width: 100px;" type="number"
                                                       class="form-control fpDecimal"
                                                       name="student_detail[1][target_weightage]"
                                                       id="target_weightage_1" value=""/>
                                            </td>
                                            <td>
                                                <input style="min-width: 100px;" type="number"
                                                       class="form-control fpDecimal"
                                                       name="student_detail[1][target_completion]"
                                                       id="target_completion_1" value=""/>
                                            </td>

                                            <td>
                                                <a onclick="removeRow(this);" title="Remove" style="height:30px"
                                                   class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a>
                                                <!-- <a id="btnAddGrid" title="Add" style="height:30px" class="btn btn-xs btn-success" href="javascript:void(0);"><i data-feather="plus"></i></a> -->
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="table-responsive form-group col-md-12" style="margin-top: 2rem;">
                                    <table border="1" class="col-md-12">
                                        <thead>
                                        <th style="text-align: center;background: #343a40;color: white;"></th>
                                        <th style="text-align: center;background: #343a40;color: white;" >Fixed Weightage(A)</th>
                                        <th style="text-align: center;background: #343a40;color: white;" >Adjustable Weightage(B)</th>
                                        <th style="text-align: center;background: #343a40;color: white;" >Total A+B</th>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td><b>Teaching</b></td>
                                            <td>20%</td>
                                            <td><input class="form-control" type="text"></td>
                                            <td><input class="form-control" type="text"></td>
                                        </tr>
                                        <tr>
                                            <td><b>Research</b></td>
                                            <td>10%</td>
                                            <td><input class="form-control" type="text"></td>
                                            <td><input class="form-control" type="text"></td>
                                        </tr>
                                        <tr>
                                            <td><b>Professional Services</b></td>
                                            <td>10%</td>
                                            <td><input class="form-control" type="text"></td>
                                            <td><input class="form-control" type="text"></td>
                                        </tr>
                                        <tr>
                                            <td><b>Total</b></td>
                                            <td>40%%</td>
{{--                                            <td><input class="form-control" type="text" value="100%"></td>--}}
                                        <td>60%</td>
                                            <td>100%</td>
                                        </tr>
                                                                           </tbody>
                                    </table>
                                </div>

                                {{--                         *****************************************************************************--}}
                            </div>
                            <label><b>2. &nbsp; Job Description</b>(key resposibilities assigned to be set out in order of importance)</label>
                            <div class="row"><div class="col-md-1"></div>
                            <textarea rows="7" cols="165"></textarea></div>
                            <div class="row" style="margin-top:1rem;">
                                <div class="col-md-7"><label>Date: &nbsp;</label>
                                <input class="form-control col-md-3" type="date"></div>
                            </div>
                        </section>
                        <!-- Step 2 -->
                        <h6>Part VII: Superior's Rating</h6>
                        <section>

                            {{--                            ***********************************************--}}
                            <h3 style="text-align: center;margin-top:1rem;font-style: italic;"><b>Part VII: Superior's Rating</b></h3>
                            <center style="margin-top: 1rem;">(To be completed by Reporting Authority)</center>
                            <label><b>Teaching*</b></label>
                            <div class="row">
                                <div class="col-md-10"></div>
                                <div class="col-md-2"><labe><b>&nbsp; Weightage</b></labe>
                                    <center style="margin-top: 1rem;">(To be filled-in by the faculty)</center></div>
                            </div>
                            <div class="table-responsive  col-md-12" style="margin-top:1rem;">
                                <table class="col-md-12"><thead>

                                    <th colspan="13"></th>

                                    <th style="width:38px;">E</th>
                                    <th style="width:38px;">G</th>
                                    <th style="width:38px;">S</th>
                                    <th style="width:38px;">U</th>
                                    </thead><tbody>
                                    <td colspan="13"></td>
                                    <td style="width:38px;">(8)</td>
                                    <td style="width:38px;">(6)</td>
                                    <td style="width:38px;">(4)</td>
                                    <td style="width:38px;">(2)</td></tbody></table>
                            </div>
                            <div class="table-responsive form-group col-md-12" style="margin-top: 2rem;">
                                <table border="1" class="col-md-12">
                                    <thead>

                                    </thead>
                                    <tbody>
                                    <tr>
                                        <td><b>Delivery of lectures</b></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                    </tr>
                                    <tr>
                                        <td><b>Ability to conduct lab work /tutorials/mederation of discussions**</b></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                    </tr>
                                    <tr>
                                        <td><b>Quality of course projects and their relevance to taught course***</b></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                    </tr>
                                    <tr>
                                        <td>Quality of tests/examinations and Quality of lab work</td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                    </tr>
                                    <tr>
                                        <td>Assessment of student's learning </td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                            <label><b>2. &nbsp; Teaching Effectiveness</b></label>
                            <div class="table-responsive  col-md-12" style="margin-top:1rem;">
                                <table class="col-md-12"><thead>

                                    <th colspan="13"></th>

                                    <th style="width:38px;">E</th>
                                    <th style="width:38px;">G</th>
                                    <th style="width:38px;">S</th>
                                    <th style="width:38px;">U</th>
                                    </thead><tbody>
                                    <td colspan="13"></td>
                                    <td style="width:38px;">(8)</td>
                                    <td style="width:38px;">(6)</td>
                                    <td style="width:38px;">(4)</td>
                                    <td style="width:38px;">(2)</td></tbody></table>
                            </div>
                            <div class="table-responsive form-group col-md-12" style="margin-top: 2rem;">
                                <table border="1" class="col-md-12">
                                    <thead>

                                    </thead>
                                    <tbody>
                                    <tr>
                                        <td><b>Organization ans Clarity</b></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                    </tr>
                                    <tr>
                                        <td>Dynamism and Enthusism</td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                    </tr>
                                    <tr>
                                        <td>Analytic/Synthetic Approach</td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                            <label><b>3. &nbsp; Course Management</b></label>
                            <div class="table-responsive  col-md-12" style="margin-top:1rem;">
                                <table class="col-md-12"><thead>

                                    <th colspan="13"></th>

                                    <th style="width:38px;">E</th>
                                    <th style="width:38px;">G</th>
                                    <th style="width:38px;">S</th>
                                    <th style="width:38px;">U</th>
                                    </thead><tbody>
                                    <td colspan="13"></td>
                                    <td style="width:38px;">(8)</td>
                                    <td style="width:38px;">(6)</td>
                                    <td style="width:38px;">(4)</td>
                                    <td style="width:38px;">(2)</td></tbody></table>
                            </div>
                            <div class="table-responsive form-group col-md-12" style="margin-top: 2rem;">
                                <table border="1" class="col-md-12">
                                    <thead>

                                    </thead>
                                    <tbody>
                                    <tr>
                                        <td><b>CIS/Lecture Plan,CPMS, and End of Course Review Report</b></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                    </tr>
                                    <tr>
                                        <td><b>Use of teaching aids</b></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                    </tr>
                                    <tr>
                                        <td>Feedback mechanism to know students'learning during lectures</td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                    </tr>
                                    <tr>
                                        <td>Course & Teacher evaluation</td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                    </tr>
                                    <tr>
                                        <td>Review/Update of taught course(s)</td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                            <label><b>4. &nbsp; Faculty-Group and Faculty-indivisual Students Interaction</b></label>
                            <div class="table-responsive  col-md-12" style="margin-top:1rem;">
                                <table class="col-md-12"><thead>

                                    <th colspan="13"></th>

                                    <th style="width:38px;">E</th>
                                    <th style="width:38px;">G</th>
                                    <th style="width:38px;">S</th>
                                    <th style="width:38px;">U</th>
                                    </thead><tbody>
                                    <td colspan="13"></td>
                                    <td style="width:38px;">(8)</td>
                                    <td style="width:38px;">(6)</td>
                                    <td style="width:38px;">(4)</td>
                                    <td style="width:38px;">(2)</td></tbody></table>
                            </div>
                            <div class="table-resposive col-md-12" style="margin-top:1rem;"><table  class="col-md-12" border="1">
                                    <thead></thead>
                                    <tbody>
                                    <tr>
                                    <td>Faculty-Group Interaction</td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>

                                    </tr>
                                    <tr>
                                        <td>Faculty Indivisual Student Inetraction</td>
                                    <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                    </tr>
                                    </tbody>
                                </table></div>
                            <label style="margin-top:1rem;"><b>5. &nbsp; Academic Discipline</b></label>
                            <div class="table-responsive  col-md-12" style="margin-top:1rem;">
                                <table class="col-md-12"><thead>

                                    <th colspan="13"></th>

                                    <th style="width:38px;">E</th>
                                    <th style="width:38px;">G</th>
                                    <th style="width:38px;">S</th>
                                    <th style="width:38px;">U</th>
                                    </thead><tbody>
                                    <td colspan="13"></td>
                                    <td style="width:38px;">(8)</td>
                                    <td style="width:38px;">(6)</td>
                                    <td style="width:38px;">(4)</td>
                                    <td style="width:38px;">(2)</td></tbody></table>
                            </div>
                            <div class="table-responsive form-group col-md-12" style="margin-top: 2rem;">
                                <table border="1" class="col-md-12">
                                    <thead>

                                    </thead>
                                    <tbody>
                                    <tr>
                                        <td>Punctuality</td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                    </tr>
                                    <tr>
                                        <td>Attitude to work</td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                    </tr>
                                    <tr>
                                        <td>Willingness to accept new assignments </td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                    </tr>
                                    <tr>
                                        <td>Resourcefulness</td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                    </tr>
                                    <tr>
                                        <td>Sense of responsibility and integrity:Professional & General</td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                            <label>*Before raining refer to definition and interpretation of terms used as given in 'Instruction for filling-up PAR'</label><br>
                            <label>**Clinicalfaculty og FHMS to be asseessed for Clinical/Ward Teaching</label>
                           <br> <label>***Clinical faculty of FHMS to be assesses for 'Procedures' done</label>
                        </section>
                        <!-- Step 3 -->
                        <h6>Part VII: Sperior's Rating</h6>
                        <section>

                            <h3 style="text-align: center;margin-top:2rem;font-style: italic;"><b>Part VIII: Superior's Rating</b></h3>
                            <center style="margin-top: 1rem;">(To be completed by reporting Authority)</center>
                            <label><b>Research*</b></label>
                            <div class="row">
                                <div class="col-md-8"></div>
                                <div class="col-md-2">(Drawn from Part II:Summary of Weightages)</div>
                                <div class="col-md-2"><labe><b>Weightage:</b></labe>
                                    {{--                                    <center style="margin-top: 1rem;">(To be filled-in by the faculty)</center></div>--}}
                                </div>
                            </div>
                        <label><b>1. &nbsp; Research Work</b></label>
                            <div class="table-responsive  col-md-12" style="margin-top:1rem;">
                                <table class="col-md-12"><thead>

                                    <th colspan="13"></th>

                                    <th style="width:38px;">E</th>
                                    <th style="width:38px;">G</th>
                                    <th style="width:38px;">S</th>
                                    <th style="width:38px;">U</th>
                                    </thead><tbody>
                                    <td colspan="13"></td>
                                    <td style="width:38px;">(8)</td>
                                    <td style="width:38px;">(6)</td>
                                    <td style="width:38px;">(4)</td>
                                    <td style="width:38px;">(2)</td></tbody></table>
                            </div>
                            <div class="table-responsive form-group col-md-12" style="margin-top: 2rem;">
                                <table border="1" class="col-md-12">
                                    <thead>

                                    </thead>
                                    <tbody>
                                    <tr>
                                        <td>Sponsored/Unsponsored resarch</td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                    </tr>
                                    <tr>
                                        <td>Presentation of research findings</td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                    </tr>
                                    <tr>
                                        <td>Research grants earned and their successful utilization</td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                    </tr>
                                    <tr>
                                        <td>Registered Patents/Technologies/Creative Work</td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                            <label><b>2. Quality of Research (Impact and Societal Relevance)</b></label>
                            <div class="table-responsive  col-md-12" style="margin-top:1rem;">
                                <table class="col-md-12"><thead>

                                    <th colspan="13"></th>

                                    <th style="width:38px;">E</th>
                                    <th style="width:38px;">G</th>
                                    <th style="width:38px;">S</th>
                                    <th style="width:38px;">U</th>
                                    </thead><tbody>
                                    <td colspan="13"></td>
                                    <td style="width:38px;">(8)</td>
                                    <td style="width:38px;">(6)</td>
                                    <td style="width:38px;">(4)</td>
                                    <td style="width:38px;">(2)</td></tbody></table>
                            </div>
                            <div class="table-responsive form-group col-md-12" style="margin-top: 2rem;">
                                <table border="1" class="col-md-12">
                                    <thead>

                                    </thead>
                                    <tbody>
                                    <tr>
                                        <td>Contribution and impact of research</td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                    </tr>
                                    <tr>
                                        <td>Relevance of research to societal needs Contribution</td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                    </tr>
                                    <tr>
                                        <td>Research published is ISI indexed Impact Factor journals</td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                    </tr>
                                    <tr>
                                        <td>Publications in HEC recognized (X & Y Cat) scholary refered journals</td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                    </tr>
                                    <tr>
                                        <td>Authored Research</td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                            <label><b>3. &nbsp; Quantum of Rsearch</b></label>
                            <div class="table-responsive  col-md-12" style="margin-top:1rem;">
                                <table class="col-md-12"><thead>

                                    <th colspan="13"></th>

                                    <th style="width:38px;">E</th>
                                    <th style="width:38px;">G</th>
                                    <th style="width:38px;">S</th>
                                    <th style="width:38px;">U</th>
                                    </thead><tbody>
                                    <td colspan="13"></td>
                                    <td style="width:38px;">(8)</td>
                                    <td style="width:38px;">(6)</td>
                                    <td style="width:38px;">(4)</td>
                                    <td style="width:38px;">(2)</td></tbody></table>
                            </div>
                            <div class="table-responsive form-group col-md-12" style="margin-top: 2rem;">
                                <table border="1" class="col-md-12">
                                    <thead>

                                    </thead>
                                    <tbody>
                                    <tr>
                                        <td>No. of Publication in scholary refred journals</td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                    </tr>
                                    <tr>
                                        <td>No. of Conference Papers/Articles</td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                    </tr>
                                    <tr>
                                        <td>No. of Authored bookss/Book chapters/Monograph/Compendium</td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                    </tr>
                                    <tr>
                                        <td>No. of Surveys of academic importance</td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                    </tr>
                                    <tr>
                                        <td>Number of travel grants won for presentation of papers abroad</td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                    </tr>
                                    <tr>
                                        <td>Research Work In-Progress</td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                            <label><b>4. &nbsp; Supervision of Research</b></label>
                            <div class="table-responsive  col-md-12" style="margin-top:1rem;">
                                <table class="col-md-12"><thead>

                                    <th colspan="13"></th>

                                    <th style="width:38px;">E</th>
                                    <th style="width:38px;">G</th>
                                    <th style="width:38px;">S</th>
                                    <th style="width:38px;">U</th>
                                    </thead><tbody>
                                    <td colspan="13"></td>
                                    <td style="width:38px;">(8)</td>
                                    <td style="width:38px;">(6)</td>
                                    <td style="width:38px;">(4)</td>
                                    <td style="width:38px;">(2)</td></tbody></table>
                            </div>
                            <div class="table-resposive col-md-12" style="margin-top:1rem;"><table  class="col-md-12" border="1">
                                    <thead></thead>
                                    <tbody>
                                    <tr>
                                        <td>Dotoral/Masters research supervision</td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>

                                    </tr>
                                    <tr>
                                        <td>Successful completion of graduate/post-graduate research projects</td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                    </tr>
                                    <tr>
                                        <td>Review/Evaluation of scholarly research work</td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                    </tr>
                                    </tbody>
                                </table></div>
                            <label style="margin-top:1rem;"><b>5. &nbsp; Creation/Modification of instructional module(s)</b></label>
                            <div class="table-responsive  col-md-12" style="margin-top:1rem;">
                                <table class="col-md-12"><thead>

                                    <th colspan="13"></th>

                                    <th style="width:38px;">E</th>
                                    <th style="width:38px;">G</th>
                                    <th style="width:38px;">S</th>
                                    <th style="width:38px;">U</th>
                                    </thead><tbody>
                                    <td colspan="13"></td>
                                    <td style="width:38px;">(8)</td>
                                    <td style="width:38px;">(6)</td>
                                    <td style="width:38px;">(4)</td>
                                    <td style="width:38px;">(2)</td></tbody></table>
                            </div>
                            <div class="table-resposive col-md-12" style="margin-top:1rem;"><table  class="col-md-12" border="1">
                                    <thead></thead>
                                    <tbody>
                                    <tr>
                                        <td>Creation/Modification of instructional module(s)</td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>

                                    </tr>
                                    <tr>
                                        <td>Creation/Modification of pedagogies</td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                    </tr>
                                    </tbody>
                                </table></div>
                            <label style="margin-top:1rem;">*Before rating refer to definition and interpretation of terms used
                            as given in 'Instructions for filling-up PAR'.</label>
                        </section>
                        <!-- Step 4 -->
                        <h6>Part VII: Superior's Rating</h6>
                        <section>
                            <h3 style="text-align: center;margin-top:2rem;font-style: italic;"><b>Part VIII: Superior's Rating</b></h3>
                            <center style="margin-top: 1rem;">(To be completed by reporting Authority)</center>
                            <label><b>Professional Services*</b></label>
                            <div class="row">
                                <div class="col-md-10"></div>
                                <div class="col-md-2"><labe><b>&nbsp; Weightage</b></labe>
                                    <center style="margin-top: 1rem;">(Drawn from Part II:Summary of Weightages)</center></div>
                            </div>
{{--                            </div>--}}
                            <label><b>1. &nbsp; Advisory</b></label>
                            <div class="table-responsive  col-md-12" style="margin-top:1rem;">
                                <table class="col-md-12"><thead>

                                    <th colspan="13"></th>

                                    <th style="width:38px;">E</th>
                                    <th style="width:38px;">G</th>
                                    <th style="width:38px;">S</th>
                                    <th style="width:38px;">U</th>
                                    </thead><tbody>
                                    <td colspan="13"></td>
                                    <td style="width:38px;">(8)</td>
                                    <td style="width:38px;">(6)</td>
                                    <td style="width:38px;">(4)</td>
                                    <td style="width:38px;">(2)</td></tbody></table>
                            </div>
                            <div class="table-resposive col-md-12" style="margin-top:1rem;"><table  class="col-md-12" border="1">
                                    <thead></thead>
                                    <tbody>
                                    <tr>
                                        <td>Student Counseling/Conduct of Mentoring Sessions</td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>

                                    </tr>
                                    <tr>
                                        <td>Workng with Student Groups as a Faculty Advisor</td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                    </tr>
                                    </tbody>
                                </table></div>
                            <label style="margin-top:1rem;"><b>2. &nbsp; Community Service</b></label>
                            <div class="table-responsive  col-md-12" style="margin-top:1rem;">
                                <table class="col-md-12"><thead>

                                    <th colspan="13"></th>

                                    <th style="width:38px;">E</th>
                                    <th style="width:38px;">G</th>
                                    <th style="width:38px;">S</th>
                                    <th style="width:38px;">U</th>
                                    </thead><tbody>
                                    <td colspan="13"></td>
                                    <td style="width:38px;">(8)</td>
                                    <td style="width:38px;">(6)</td>
                                    <td style="width:38px;">(4)</td>
                                    <td style="width:38px;">(2)</td></tbody></table>
                            </div>
                            <div class="table-resposive col-md-12" style="margin-top:1rem;"><table  class="col-md-12" border="1">
                                    <thead></thead>
                                    <tbody>
                                    <tr>
                                        <td>Volunteer Service</td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>

                                    </tr>
                                    <tr>
                                        <td>Contribution as member of a Commitee or Board</td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                    </tr>
                                    <tr>
                                        <td>Community Surveys/Chairing/Participation in Community Projects</td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                    </tr>
                                    <tr>
                                        <td>Conduct of Short Courses</td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                    </tr>
                                    </tbody>
                                </table></div>
                            <label style="margin-top:1rem;"><b>3. &nbsp; Consultancy Engagements</b></label>
                            <div class="table-responsive  col-md-12" style="margin-top:1rem;">
                                <table class="col-md-12"><thead>

                                    <th colspan="13"></th>

                                    <th style="width:38px;">E</th>
                                    <th style="width:38px;">G</th>
                                    <th style="width:38px;">S</th>
                                    <th style="width:38px;">U</th>
                                    </thead><tbody>
                                    <td colspan="13"></td>
                                    <td style="width:38px;">(8)</td>
                                    <td style="width:38px;">(6)</td>
                                    <td style="width:38px;">(4)</td>
                                    <td style="width:38px;">(2)</td></tbody></table>
                            </div>
                            <div class="table-resposive col-md-12" style="margin-top:1rem;"><table  class="col-md-12" border="1">
                                    <thead></thead>
                                    <tbody>
                                    <tr>
                                        <td>Earning/Supervision of Industry Projects</td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>

                                    </tr>
                                    <tr>
                                        <td>University-Industry linkages through ORIC</td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                    </tr>
                                    <tr>
                                        <td>Collaboration/Partnership/Exchange Program with HEIs</td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                    </tr>
                                    </tbody>
                                </table></div>
                            <label style="margin-top:1rem;"><b>4. &nbsp; Conference, Seminars, Symposia, Workshop, Exhibition, Guest Speaker Sessions</b></label>
                            <div class="table-responsive  col-md-12" style="margin-top:1rem;">
                                <table class="col-md-12"><thead>

                                    <th colspan="13"></th>

                                    <th style="width:38px;">E</th>
                                    <th style="width:38px;">G</th>
                                    <th style="width:38px;">S</th>
                                    <th style="width:38px;">U</th>
                                    </thead><tbody>
                                    <td colspan="13"></td>
                                    <td style="width:38px;">(8)</td>
                                    <td style="width:38px;">(6)</td>
                                    <td style="width:38px;">(4)</td>
                                    <td style="width:38px;">(2)</td></tbody></table>
                            </div>
                            <div class="table-resposive col-md-12" style="margin-top:1rem;"><table  class="col-md-12" border="1">
                                    <thead></thead>
                                    <tbody>
                                    <tr>
                                        <td>Conferences/Symposia/Workshops/Seminars/Exhibitions</td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>

                                    </tr>
                                    <tr>
                                        <td>Invitation to act as a chairperson of a conference session</td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                    </tr>
                                    <tr>
                                        <td>Conduct of Guest Speaker Session/Invitation as Guest Speaker</td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                    </tr>
                                    </tbody>
                                </table></div>
                            <label style="margin-top:1rem;"><b>5. &nbsp; Part-time Administrative Appoinments/Services</b></label>
                            <div class="table-responsive  col-md-12" style="margin-top:1rem;">
                                <table class="col-md-12"><thead>

                                    <th colspan="13"></th>

                                    <th style="width:38px;">E</th>
                                    <th style="width:38px;">G</th>
                                    <th style="width:38px;">S</th>
                                    <th style="width:38px;">U</th>
                                    </thead><tbody>
                                    <td colspan="13"></td>
                                    <td style="width:38px;">(8)</td>
                                    <td style="width:38px;">(6)</td>
                                    <td style="width:38px;">(4)</td>
                                    <td style="width:38px;">(2)</td></tbody></table>
                            </div>
                            <div class="table-resposive col-md-12" style="margin-top:1rem;"><table  class="col-md-12" border="1">
                                    <thead></thead>
                                    <tbody>
                                    <tr>
                                        <td>Membership of Departmental Commitee(s)</td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>

                                    </tr>
                                    <tr>
                                        <td>New ideas for organizational development/Resolution of issues</td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                    </tr>
                                    <tr>
                                        <td>Contribution to Success of the Department/Faculty</td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                    </tr>
                                    <tr>
                                        <td>Co-curricular/Extra-curricular activities</td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                    </tr>
                                    <tr>
                                        <td>Field Trips/Invigilation Duties</td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                    </tr>
                                    <tr>
                                        <td>Memberships in Professional Bodies/Socities </td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                    </tr>
                                    <tr>
                                        <td>Participation in short courses related to faculty development</td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                    </tr>
                                    <tr>
                                        <td>Disposal of Administrative Work</td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                        <td><input class="form-control" type="text"></td>
                                    </tr>
                                    </tbody>
                                </table></div>
                            <label style="margin-top:1rem;">* Before rating refer to definition and interpretation of terms used as given in 'Instructions for filling-up PAR'</label>
                        </section>
                        <!-- Step 5 -->
                        <h6>Part VII: Superior's Rating</h6>
                        <section><h3 style="text-align: center;margin-top:2rem;font-style: italic;"><b>Part VII: Superior's Rating</b></h3>
                            <center style="margin-top: 1rem;">(To be completed by Reporting Authority)</center>
                            <label><b>Pen Picture</b></label>
                            <div class="row">
                                <div class="col-md-1"></div>
                                <div class="col-md-11"><label><b>Pen Picture</b>(including the faculty's strength and weakness with focus on his professional
                                        work,emotional stablility to work under pressure,communication skills and personal effectiveness)</label></div>
                            </div>
                            <div class="row">
                                <div class="col-md-1"></div>
                                <div class="col-md-10">
                                    <textarea rows="9" cols="160"></textarea>
                                </div>
                            </div>
                            <label style="margin-top:1rem;"><b>Assessment Criteria:</b></label><br>
                            <label>Weightages as decided in Part II(Summary of Weightages) for Teaching,Research and Professional Services will be used
                            for calculating the Assessment Score.</label>
                            <label style="margin-top:1rem;"><b>Weighted Part Total Score:</b>&nbsp;(Part total x Weightage)</label>
                            <div class="row" style="margin-top:1rem;"><div class="col-md-1"></div><div class="col-md-11">
                                    <label>(a) &nbsp; Part VII[1-5](Teaching)</label>
                                    <input class="form-control col-md-2">
                                </div></div>
                            <div class="row" style="margin-top:1rem;"><div class="col-md-1"></div><div class="col-md-11">
                                    <label>(a) &nbsp; Part VII[1-5](Research)</label>
                                    <input class="form-control col-md-2">
                                </div></div>
                            <div class="row" style="margin-top:1rem;"><div class="col-md-1"></div><div class="col-md-11">
                                    <label>(a) &nbsp; Part VII[1-5](Professional Services)</label>
                                    <input class="form-control col-md-2">
                                </div></div>
                            <div class="row" style="margin-top:1rem;"><div class="col-md-11"><label><b>Total Weighted Score</b>&nbsp; (Sum of a,b and c)</label>
                                <input class="form-control col-md-2" type="text"></div></div>
                            <label><b>Overall Rating*</b></label>
                            <div class="row" style="margin-top:1rem;">
                                <div class="col-md-1"></div>
                                <div class="col-md-11">
                                    <label>Excellent</label>
                                    <input type="radio" class="check" id="flat-radio-1" name="e" value="5" data-radio="iradio_flat-red" checked></td>
                                    <label>Good</label>
                                    <input type="radio" class="check" id="flat-radio-2" name="e"  data-radio="iradio_flat-red">
                                    <label>Satisfactory</label>
                                    <input type="radio" class="check" id="flat-radio-2" name="e"  data-radio="iradio_flat-red">
                                    <label>Unsatisfactory</label>
                                    <input type="radio" class="check" id="flat-radio-2" name="e"  data-radio="iradio_flat-red">
                                </div>
                            </div>
                            <label>*(For overall rating assifnment, please see para 17 of instructions for filling up PAR)</label>
                            <div class="row" style="margin-top"><div class="col-md-11"><label><b>Fit for Promotion:</b></label>
                                    &nbsp; &nbsp; &nbsp;   <input type="radio" class="check col-md-2" id="flat-radio-2" name="ee"  data-radio="iradio_flat-red">
                                <label>(as per faculty promotion criteria in vogue)</label></div></div>
                            <div class="row" style="margin-top"><div class="col-md-11"><label><b>Recently Promoted:</b></label>
                                    <input type="radio" class="check col-md-2" id="flat-radio-2" name="re"  data-radio="iradio_flat-red">
                                    <label>(as per faculty promotion criteria in vogue)</label></div></div>
                            <div class="row" style="margin-top:1rem;"><div class="col-md-11"><label><b>Not Yet Fit Promotion but likely to become fit in due course of time</b></label>
                                    <input type="radio" class="check col-md-2" id="flat-radio-2" name="rr"  data-radio="iradio_flat-red">
                                </div></div>
                            <div class="row" style="margin-top:1rem;"><div class="col-md-11"><label><b>Further Promotion not possible, has reached ceiling</b></label>
                                    <input type="radio" class="check col-md-2" id="flat-radio-2" name="rr"  data-radio="iradio_flat-red">
                                </div></div>
                            <label><b>Recommendations for Awards/Rewards/Further Action</b></label>
                            <textarea rows="4" cols="165"></textarea>
                            <br><label><b>Reporting Authority</b></label>
                            <div class="row" style="margin-top:1rem;"><div class="col-md-11"><label>Name:</label><input class="form-control col-md-3" type="text"></div></div>
                            <div class="row" style="margin-top:1rem;"><div class="col-md-11"><label>Designation:</label><input class="form-control col-md-3" type="text"></div></div>
                            <div class="row" style="margin-top:1rem;"><div class="col-md-11"><label>Date:</label><input class="form-control col-md-3" type="date"></div></div>
                        </section>
                    </form>
                </div>
            </div>
        </div>

    </div>


@endsection


@section('script')
    <script src="{{ asset('public/assets/node_modules/wizard/jquery.steps.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/wizard/jquery.validate.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/sweetalert2/dist/sweetalert2.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/dropify/dist/js/dropify.min.js') }}"></script>
    <script src="{{asset('public/assets/node_modules/tinymce/tinymce.min.js')}}"></script>


    <script>

        $(document).ready(function() {

            // Basic
            $('.dropify').dropify();

            //Disable previous days
            var dtToday = new Date();

            var month = dtToday.getMonth() + 1;
            var day = dtToday.getDate();
            var year = dtToday.getFullYear();
            if(month < 10)
                month = '0' + month.toString();
            if(day < 10)
                day = '0' + day.toString();

            var maxDate = year + '-' + month + '-' + day;

            //alert(maxDate);
            $('#startDate').attr('min', maxDate);
            $('#endDate').attr('min', maxDate);

            $("#ResearchType").on('change',function() {

                if(this.value == "publication"){

                    var title_name='Publication';

                    $('#journalnameinput').removeClass('d-none');
                    $('#journalname').removeClass('d-none');
                    $("[name='journal_name']").attr('required',true);
                    $("[name='end_date']").attr('required',true);

                    $('#attachment').html('Attachment/Receipt for publication charges,first page of research paper,HJRS evidence  Proposal (Select multiple attachments):');

                    $('#start_date').addClass('d-none');
                    $("[name='start_date']").removeAttr('required');
                    $("[name='venue_name']").removeAttr('required');

                    $("[name='fund_request_amt']").attr('readonly',true);

                    $('input[name=journal_name]').val('');

                    $('input[name=start_date]').val('');

                    $('input[name=fund_request_amt]').val('');
                    $('input[name=title]').val('');

                    $('#example-publication').removeClass('d-none');
                    $('#publication_lable').removeClass('d-none');


                    $('#author').removeClass('d-none');

                    $('#publication_cat_amt').removeClass('d-none');
                    $('#pub_cate_amt_list').removeClass('d-none');
                    $('#pub_cate').removeClass('d-none');
                    $('#if_1_author').removeClass('d-none');
                    $('#end_date').removeClass('d-none');

                    $('#venue').addClass('d-none');

                    // $('#if_1_author').addClass('d-none');
                    $('#1_author').on('change',function (){
                        if(this.value == "1_author"){

                            $('#if_1_author').removeClass('d-none');

                        }else{

                            $('#if_1_author').addClass('d-none');

                            setTimeout(function(){ var pub_cat_amt_set = $('#pub_cat_amt_set').val();
                                $('#total_amt').val(pub_cat_amt_set); }, 500);

                        }

                    })

                    $("#if_1_author").on('keyup',function (){
                        var pub_cat_amt_set = $("#pub_cat_amt_set").val();
                        var amt2 = $("#amt2").val();

                        var NewValue = eval(pub_cat_amt_set) + eval(amt2) ;

                        $("#total_amt").val(NewValue);
                    });

                    $('#pub_cate_amt_list').on('change',function () {

                        var dataValue = $('option:selected', this).attr('data-value');
                        $("#typeCharacter").val(dataValue);

                        if(this.value == "15000"){
                            $('input[name=publication_cat_amt]').val('15000');


                        }else if (this.value == "30000"){
                            $('input[name=publication_cat_amt]').val('30000');

                        }else if (this.value == "50000"){
                            $('input[name=publication_cat_amt]').val('50000');

                        }else{
                            $('input[name=publication_cat_amt]').val('');

                        }

                        $('#1_author').on('change',function () {


                            $('input[name=fund_request_amt]').val('');


                        })

                        if($('#1_author').val() == "1_author") {

                            var amt1 = $('#pub_cat_amt_set').val();
                            var amt2 = $('#amt2').val();

                            var total_amt = eval(amt1) + eval(amt2);

                            $('#total_amt').val(total_amt);
                        }else {

                            var amt1 = $('#pub_cat_amt_set').val();

                            var total_amt = eval(amt1);
                            $('#total_amt').val(total_amt);
                        }


                    })


                }
                else if(this.value == "projects"){

                    var title_name='Projects';


                    $('#attachment').html('Attachment/Receipt for publication charges,first page of research paper,HJRS evidence  Proposal (Select multiple attachments):');
                    $('input[name=fund_request_amt]').val('');
                    $('input[name=title]').val('');
                    $('input[name=venue_name]').val('');
                    $('input[name=end_date]').val('');
                    $('input[name=journal_name]').val('');
                    $('#journalnameinput').addClass('d-none');
                    $("[name='journal_name']").removeAttr('required');
                    $("[name='venue_name']").removeAttr('required');
                    $("[name='publication_cat_amt']").removeAttr('required');
                    $("[name='end_date ']").attr('required',true);

                    $('#start_date').removeClass('d-none');
                    $('#end_date').removeClass('d-none');
                    $("[name='start_date']").attr('required',true);

                    $("[name='fund_request_amt']").removeAttr('readonly');

                    $('#example-publication').addClass('d-none');

                    $('#pub_cate').addClass('d-none');

                    $('#publication_cat_amt').addClass('d-none');

                    $('#if_1_author').addClass('d-none');
                    $('#pub_cate').addClass('d-none');

                    $('#author').addClass('d-none');

                    $('#venue').addClass('d-none');
                    $('#attachment').removeClass('d-none');



                }else if(this.value == "conference"){

                    var title_name='Conference Name:';
                    $('#attachment').html('Evidence (Receipt)');

                    $('#venue').removeClass('d-none');
                    $('#publication_lable').addClass('d-none');

                    $('#journalnameinput').addClass('d-none');
                    $('#journalname').addClass('d-none');
                    $('#end_date').addClass('d-none');
                    $('#start_date').removeClass('d-none');
                    $('#if_1_author').addClass('d-none');
                    $('#pub_cate').addClass('d-none');

                    $('#pub_cate_amt_list').addClass('d-none');
                    $('#publication_cat_amt').addClass('d-none');
                    $('#author').addClass('d-none');
                    $("[name='fund_request_amt']").attr('readonly',false);
                    $('input[name=fund_request_amt]').val('');
                    $('input[name=venue_name]').val('');
                    $('input[name=start_date]').val('');
                    $('input[name=title]').val('');
                    $('input[name=journal_name]').val('');
                    $('input[name=end_date]').val('');


                    $("[name='venue_name']").attr('required',true);
                    $("[name='publication_cat_amt']").removeAttr('required',true);
                    $("[name='end_date ']").removeAttr('required',true);

                }
                $('#title').html(title_name);

            })


        });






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
            onStepChanging: function (event, currentIndex, newIndex) {
                return currentIndex > newIndex || !(3 === newIndex && Number($("#age-2").val()) < 18) && (currentIndex < newIndex && (form.find(".body:eq(" + newIndex + ") label.error").remove(), form.find(".body:eq(" + newIndex + ") .error").removeClass("error")), form.validate().settings.ignore = ":disabled,:hidden", form.valid())
            },
            onFinishing: function (event, currentIndex) {
                return form.validate().settings.ignore = ":disabled", form.valid()
            },
            onFinished: function (event, currentIndex) {
                //Swal.fire("Form Submitted!", "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed lorem erat eleifend ex semper, lobortis purus sed.");
                $( "#empForm" ).submit();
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


        $(document).ready(function() {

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
        var $grid_row = size = jQuery('#tbl_posts >tbody >tr').length + 2;

        $(document).on('click', '#btnAddGrid', function () {
            $html = '';
            $html += '<tr id="grid_row_' + $grid_row + '" data-row_id="' + $grid_row + '">';
            $html += '<td><a onclick="removeRow(this);" title="Remove" class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a></td>';
            $html += '</td>';
            $html += '<td>';
            $html += '<input style="min-width: 100px;"  type="text" class="form-control fpDecimal" name="student_detail[' + $grid_row + '][targets]" id="targets_' + $grid_row + '" value="" />';
            $html += '</td>';
            $html += '<td>';
            $html += '<input type="text" style="min-width: 300px;" class="form-control" name="student_detail[' + $grid_row + '][target_domain]" id="target_domain_' + $grid_row + '"/>';
            $html += '</td>';
            $html += '<td>';
            $html += '<input  style="min-width: 100px;" type="number" class="form-control fPDecimal" name="student_detail[' + $grid_row + '][target_weightage]" id="target_weightage_' + $grid_row + '" value="" />';
            $html += '</td>';
            $html += '<td>';
            $html += '<input  style="min-width: 100px;" type="text" class="form-control fPDecimal" name="student_detail[' + $grid_row + '][target_completion]" id="target_completion_' + $grid_row + '" value="" />';
            $html += '</td>';

            $html += '<td><a onclick="removeRow(this);" title="Remove" class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a></td>';
            $html += '</tr>';

            $('#tblSaleInvoice tbody').append($html);
            setFieldFormat();
            $('#student_work_' + $grid_row).select2({width: 'resolve'});
            $grid_row++;
        });

        function removeRow($obj) {
            //console.log($obj);
            var $row_id = $($obj).parent().parent().data('row_id');
            $('#grid_row_' + $row_id).remove();
            // calculateTotal();
        }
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
            $html += '<input style="min-width: 100px;"  type="text" class="form-control fpDecimal" name="student_detail[' + $grid_row + '][targets]" id="targets_' + $grid_row + '" value="" />';
            $html += '</td>';
            $html += '<td>';
            $html += '<input type="text" style="min-width: 300px;" class="form-control" name="student_detail[' + $grid_row + '][resources]" id="resources_' + $grid_row + '"/>';
            $html += '</td>';
            $html += '<td>';
            $html += '<input  style="min-width: 100px;" type="number" class="form-control fPDecimal" name="student_detail[' + $grid_row + '][target_date]" id="target_date_' + $grid_row + '" value="" />';
            $html += '</td>';
            // $html += '<td>';
            // $html += '<input  style="min-width: 100px;" type="text" class="form-control fPDecimal" name="student_detail[' + $grid_row + '][from_month]" id="from_month_' + $grid_row + '" value="" />';
            // $html += '</td>';
            $html += '<td>';
            $html += '<input  style="min-width: 100px;" type="number" class="form-control fPDecimal" name="student_detail[' + $grid_row + '][work_center]" id="work_center_' + $grid_row + '" value="" />';
            $html += '</td>';
            $html += '<td>';
            $html += '<input  style="min-width: 100px;" type="number" class="form-control fPDecimal" name="student_detail[' + $grid_row + '][reason]" id="reason_' + $grid_row + '" value="" />';
            $html += '</td>';
            $html += '<td><a onclick="removeRow(this);" title="Remove" class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a></td>';
            $html += '</tr>';

            $('#tblSaleInvoice1 tbody').append($html);
            setFieldFormat();
            $('#student_work1_' + $grid_row).select2({width: 'resolve'});
            $grid_row++;
        });

        function removeRow($obj) {
            //console.log($obj);
            var $row_id = $($obj).parent().parent().data('row_id');
            $('#grid_row_' + $row_id).remove();
            // calculateTotal();
        }
    </script>
@endsection
